#!/usr/bin/env python3

"""
Verification of the fixes of stage 18 (PostgreSQL support).

Every entry undoes one production fix, runs its guarding test and expects that
test to fail. The working tree is restored after every check. Never run this
script at the same time as PHPUnit: it deliberately breaks one file at a time.
"""

import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
PHPUNIT = ROOT / 'src' / 'vendor' / 'bin' / 'phpunit'

FIXES = [
	{
		'name': 'the PDO connection uses UTC on PostgreSQL',
		'file': 'src/class/dbpdo.php',
		'fixed': '\t\t\t\t$this->dblink->exec("SET TIME ZONE \'UTC\'");\n',
		'broken': '',
		'test': 'DbDriversTest::test_driver_of_pdo_connects_and_configures_postgresql',
	},
	{
		'name': 'the PostgreSQL DSN carries the TLS mode',
		'file': 'src/class/dbpdo.php',
		'fixed': "\t\t\t\t\t\t\t(in_array($config->db_sslmode ?? '', ['disable', 'allow', 'prefer', 'require', 'verify-ca', 'verify-full'], true)\n"
			"\t\t\t\t\t\t\t\t? ';sslmode=' . $config->db_sslmode\n"
			"\t\t\t\t\t\t\t\t: ''),",
		'broken': '',
		'test': 'DbDriversTest::test_driver_of_pdo_connects_and_configures_postgresql',
	},
	{
		'name': 'PostgreSQL values use standard-conforming string escaping',
		'file': 'src/class/dbpdo.php',
		'fixed': "'pgsql'\t\t\t=> Ut::escape_pgsql((string) $string),",
		'broken': "'pgsql'\t\t\t=> Ut::escape_mysql((string) $string),",
		'test': 'DbDriversTest::test_driver_of_pdo_connects_and_configures_postgresql',
	},
	{
		'name': 'the UTC timestamp of PostgreSQL has no time zone',
		'file': 'src/class/dbal.php',
		'fixed': '\'pgsql\'\t\t\t\t\t=> "(CURRENT_TIMESTAMP AT TIME ZONE \'UTC\')",',
		'broken': '\'pgsql\'\t\t\t\t\t=> "UTC_TIMESTAMP()",',
		'test': 'DbalTest::test_driver_of_pdo_builds_sql_of_postgresql',
	},
	{
		'name': 'PostgreSQL subtracts an interval with make_interval',
		'file': 'src/class/dbal.php',
		'fixed': 'return "((CURRENT_TIMESTAMP AT TIME ZONE \'UTC\') - make_interval({$unit} => " . $value . \'))\';',
		'broken': 'return "DATE_SUB(UTC_TIMESTAMP(), INTERVAL " . $value . \')\';',
		'test': 'DbalTest::test_driver_of_pdo_builds_sql_of_postgresql',
	},
	{
		'name': 'regular expressions use the PostgreSQL operators',
		'file': 'src/class/dbal.php',
		'fixed': "? ($case_sensitive ? '~' : '~*')",
		'broken': "? 'REGEXP'",
		'test': 'DbalTest::test_driver_of_pdo_builds_sql_of_postgresql',
	},
	{
		'name': 'PostgreSQL uses the Unicode case- and accent-insensitive collation',
		'file': 'src/class/dbal.php',
		'fixed': "'pgsql'\t\t\t\t\t=> 'wacko_unicode_ci_ai',",
		'broken': "'pgsql'\t\t\t\t\t=> 'utf8mb4_unicode_520_ci',",
		'test': 'DbalTest::test_driver_of_pdo_builds_sql_of_postgresql',
	},
	{
		'name': 'pagination is LIMIT followed by OFFSET',
		'file': 'src/class/wacko.php',
		'fixed': '$pagination[\'limit\']\t= "LIMIT $perpage OFFSET {$pagination[\'offset\']}";',
		'broken': '$pagination[\'limit\']\t= "LIMIT {$pagination[\'offset\']}, $perpage";',
		'test': 'CoreSearchTest::test_pagination_of_many_results_has_pages',
	},
	{
		'name': 'session BYTEA values are written as hexadecimal bytes',
		'file': 'src/class/sessiondbalstore.php',
		'fixed': "? 'decode(' . $this->db->q(bin2hex($text)) . \", 'hex')\"",
		'broken': '? $this->db->q($text)',
		'test': 'SessionDbalStoreTest::test_session_of_postgresql_is_written_with_an_upsert_and_hexadecimal_bytes',
	},
	{
		'name': 'database sessions use PostgreSQL advisory locks',
		'file': 'src/class/sessiondbalstore.php',
		'fixed': "$this->db->load_single('SELECT pg_try_advisory_lock(' . $lock . ') AS q')",
		'broken': "$this->db->load_single('SELECT GET_LOCK(' . $lock . ', 60) AS q')",
		'test': 'SessionDbalStoreTest::test_lock_of_postgresql_is_held_once_and_released',
	},
	{
		'name': 'the installer returns the result of every statement',
		'file': 'src/setup/common.php',
		'fixed': "\treturn $ok;\n}\n\nfunction test_mysqli",
		'broken': "}\n\nfunction test_mysqli",
		'test': 'InstallerDatabaseTest::test_database_of_a_new_wiki_has_tables_of_wiki',
	},
	{
		'name': 'the configuration seed uses a PostgreSQL upsert',
		'file': 'src/setup/_insert_config.php',
		'fixed': "['sqlite', 'sqlite_pdo', 'pgsql']",
		'broken': "['sqlite', 'sqlite_pdo']",
		'test': 'InstallerTest::test_postgres_configuration_seed_uses_an_upsert',
	},
	{
		'name': 'the PostgreSQL schema owns its native full-text index',
		'file': 'src/setup/database/pgsql.php',
		'fixed': "to_tsvector('simple', coalesce(title, '') || ' ' || coalesce(body, ''))",
		'broken': "to_tsvector('english', title)",
		'test': 'InstallerSchemaTest::test_postgresql_has_an_expression_gin_index_and_no_fts_table',
	},
	{
		'name': 'the PostgreSQL collation is nondeterministic ICU',
		'file': 'src/setup/database/pgsql.php',
		'fixed': "\t\tlocale = 'und-u-ks-level1',\n\t\tdeterministic = false",
		'broken': "\t\tlocale = 'und-u-ks-level1',\n\t\tdeterministic = true",
		'test': 'InstallerSchemaTest::test_postgresql_creates_and_verifies_icu_collation',
	},
	{
		'name': 'an empty backup cluster has no empty IN list',
		'file': 'src/admin/common/database.php',
		'fixed': "$ids = $page_ids ? implode(', ', $page_ids) : '0';",
		'broken': "$ids = implode(', ', $page_ids);",
		'test': 'AdminDatabaseTest::test_an_empty_postgres_cluster_uses_no_empty_in_list',
	},
	{
		'name': 'a full restore recreates the required collation',
		'file': 'src/admin/common/database.php',
		'fixed': "\t\tadmin_postgresql_ensure_collation($engine);\n",
		'broken': '',
		'test': 'AdminDatabaseTest::test_postgres_full_restore_cleans_only_objects_of_archive',
	},
	{
		'name': 'the backup catalog includes the word table',
		'file': 'src/admin/common/database.php',
		'fixed': "\t\t$prefix . 'word' => [\n"
			"\t\t\t'name'\t=> $prefix . 'word',\n"
			"\t\t\t'where'\t=> false,\n"
			"\t\t\t'order'\t=> 'word_id',\n"
			"\t\t\t'limit'\t=> 1000\n"
			"\t\t]",
		'broken': '',
		'test': 'AdminDatabaseTest::test_module_shows_form_of_backup',
	},
	{
		'name': 'the community scheduler uses a PostgreSQL upsert',
		'file': 'community/action/scheduler.php',
		'fixed': '$sql .= "ON CONFLICT (user_id, date) DO UPDATE SET\n\t\t\tschedule = EXCLUDED.schedule";',
		'broken': '$sql .= "ON DUPLICATE KEY UPDATE schedule = VALUES(schedule)";',
		'test': 'CommunityPostgreSqlTest::test_scheduler_upsert_uses_postgres_conflict_target',
	},
	{
		'name': 'a full restore selects its target database explicitly',
		'file': 'src/admin/common/database.php',
		'fixed': "\t\t\t\t'--dbname=' . (string) $engine->db->db_name,\n",
		'broken': '',
		'test': 'AdminDatabaseTest::test_postgres_full_restore_cleans_only_objects_of_archive',
	},
]


def run_test(test: str) -> tuple:
	try:
		result = subprocess.run(
			[str(PHPUNIT), '--filter', test], cwd=ROOT,
			stdout=subprocess.PIPE, stderr=subprocess.STDOUT,
			text=True, timeout=900,
		)
	except subprocess.TimeoutExpired:
		return 1, 'the test did not end'

	return result.returncode, result.stdout


def verify(fix: dict) -> bool:
	path = ROOT / fix['file']
	original = path.read_text(encoding='utf-8')

	if fix['fixed'] not in original:
		print(f"  SKIP  {fix['name']}: the fix is not in {fix['file']}")
		return False

	path.write_text(original.replace(fix['fixed'], fix['broken'], 1), encoding='utf-8')

	try:
		code, output = run_test(fix['test'])
	finally:
		path.write_text(original, encoding='utf-8')

	if code == 0:
		print(f"  FAIL  {fix['name']}: {fix['test']} passes without the fix")
		return False

	print(f"  ok    {fix['name']}: {fix['test']} fails without the fix")
	return True


def main() -> int:
	if not PHPUNIT.exists():
		print(f"PHPUnit is not installed: {PHPUNIT}")
		return 1

	print(f"Verification of the fixes of stage 18 in {ROOT}")
	failed = sum(not verify(fix) for fix in FIXES)

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")
		return 1

	print(f"All {len(FIXES)} fixes of stage 18 are guarded.")
	return 0


if __name__ == '__main__':
	sys.exit(main())
