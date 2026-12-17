<?php

/**
 * Trigger definitions for the current-page machine synchronization stream.
 *
 * The installer hands the configuration to this file.
 *
 * @var array<string, mixed> $config
 * @var array<string, string>|null $create_trigger
 */

$pref = $config['table_prefix'] ?? null;

if (!is_string($pref))
{
	throw new RuntimeException('The machine event triggers need a string table prefix.');
}

$machine_event_triggers = [];
$machine_event_trigger_drops = [];
$page_changes = [
	'tag', 'title', 'page_lang', 'created', 'modified', 'version_id',
	'comment_on_id', 'body', 'description', 'keywords', 'deleted',
];
$file_changes = [
	'page_id', 'file_name', 'file_lang', 'file_description', 'file_size',
	'picture_w', 'picture_h', 'file_ext', 'mime_type', 'created', 'modified', 'deleted',
];

if (in_array($config['db_driver'], ['sqlite', 'sqlite_pdo'], true))
{
	$machine_event_triggers['machine_page_ai'] = <<<STR
		CREATE TRIGGER {$pref}machine_page_ai AFTER INSERT ON {$pref}page
		BEGIN
			INSERT INTO {$pref}machine_event (page_id, kind, tag, version_id, comment_on_id, created)
			VALUES (new.page_id, 'upsert', new.tag, new.version_id, new.comment_on_id, datetime('now'));
		END;
		STR;
	$machine_event_triggers['machine_page_ad'] = <<<STR
		CREATE TRIGGER {$pref}machine_page_ad AFTER DELETE ON {$pref}page
		BEGIN
			INSERT INTO {$pref}machine_event (page_id, kind, tag, version_id, comment_on_id, created)
			VALUES (old.page_id, 'delete', old.tag, old.version_id, old.comment_on_id, datetime('now'));
		END;
		STR;

	$page_changed = implode(' OR ', array_map(
		static fn (string $column): string => 'old.' . $column . ' IS NOT new.' . $column,
		$page_changes
	));
	$machine_event_triggers['machine_page_au'] = <<<STR
		CREATE TRIGGER {$pref}machine_page_au AFTER UPDATE ON {$pref}page
		BEGIN
			INSERT INTO {$pref}machine_event (page_id, kind, tag, version_id, comment_on_id, created)
			SELECT new.page_id,
				CASE WHEN new.deleted = 1 THEN 'delete' ELSE 'upsert' END,
				new.tag, new.version_id, new.comment_on_id, datetime('now')
			WHERE {$page_changed};
		END;
		STR;

	$machine_event_triggers['machine_file_ai'] = <<<STR
		CREATE TRIGGER {$pref}machine_file_ai AFTER INSERT ON {$pref}file
		BEGIN
			INSERT INTO {$pref}machine_event (page_id, kind, tag, version_id, comment_on_id, created)
			SELECT p.page_id, 'upsert', p.tag, p.version_id, p.comment_on_id, datetime('now')
			FROM {$pref}page p
			WHERE p.page_id = new.page_id AND p.deleted <> 1;
		END;
		STR;
	$machine_event_triggers['machine_file_ad'] = <<<STR
		CREATE TRIGGER {$pref}machine_file_ad AFTER DELETE ON {$pref}file
		BEGIN
			INSERT INTO {$pref}machine_event (page_id, kind, tag, version_id, comment_on_id, created)
			SELECT p.page_id, 'upsert', p.tag, p.version_id, p.comment_on_id, datetime('now')
			FROM {$pref}page p
			WHERE p.page_id = old.page_id AND p.deleted <> 1;
		END;
		STR;

	$file_changed = implode(' OR ', array_map(
		static fn (string $column): string => 'old.' . $column . ' IS NOT new.' . $column,
		$file_changes
	));
	$machine_event_triggers['machine_file_au'] = <<<STR
		CREATE TRIGGER {$pref}machine_file_au AFTER UPDATE ON {$pref}file
		BEGIN
			INSERT INTO {$pref}machine_event (page_id, kind, tag, version_id, comment_on_id, created)
			SELECT p.page_id, 'upsert', p.tag, p.version_id, p.comment_on_id, datetime('now')
			FROM {$pref}page p
			WHERE p.page_id = new.page_id AND p.deleted <> 1 AND ({$file_changed});
			INSERT INTO {$pref}machine_event (page_id, kind, tag, version_id, comment_on_id, created)
			SELECT p.page_id, 'upsert', p.tag, p.version_id, p.comment_on_id, datetime('now')
			FROM {$pref}page p
			WHERE p.page_id = old.page_id AND old.page_id IS NOT new.page_id AND p.deleted <> 1;
		END;
		STR;
}
else if ($config['db_driver'] === 'pgsql')
{
	$machine_event_triggers['machine_page_function'] = <<<STR
		CREATE OR REPLACE FUNCTION "{$pref}machine_page_event"() RETURNS trigger LANGUAGE plpgsql AS \$wacko\$
		BEGIN
			IF TG_OP = 'DELETE' THEN
				INSERT INTO "{$pref}machine_event" (page_id, kind, tag, version_id, comment_on_id, created)
				VALUES (OLD.page_id, 'delete', OLD.tag, OLD.version_id, OLD.comment_on_id, CURRENT_TIMESTAMP AT TIME ZONE 'UTC');
				RETURN OLD;
			END IF;
			IF TG_OP = 'INSERT' THEN
				INSERT INTO "{$pref}machine_event" (page_id, kind, tag, version_id, comment_on_id, created)
				VALUES (NEW.page_id, 'upsert', NEW.tag, NEW.version_id, NEW.comment_on_id, CURRENT_TIMESTAMP AT TIME ZONE 'UTC');
				RETURN NEW;
			END IF;
			IF OLD.tag IS DISTINCT FROM NEW.tag
				OR OLD.title IS DISTINCT FROM NEW.title
				OR OLD.page_lang IS DISTINCT FROM NEW.page_lang
				OR OLD.created IS DISTINCT FROM NEW.created
				OR OLD.modified IS DISTINCT FROM NEW.modified
				OR OLD.version_id IS DISTINCT FROM NEW.version_id
				OR OLD.comment_on_id IS DISTINCT FROM NEW.comment_on_id
				OR OLD.body IS DISTINCT FROM NEW.body
				OR OLD.description IS DISTINCT FROM NEW.description
				OR OLD.keywords IS DISTINCT FROM NEW.keywords
				OR OLD.deleted IS DISTINCT FROM NEW.deleted
			THEN
				INSERT INTO "{$pref}machine_event" (page_id, kind, tag, version_id, comment_on_id, created)
				VALUES (NEW.page_id,
					CASE WHEN NEW.deleted = 1 THEN 'delete' ELSE 'upsert' END,
					NEW.tag, NEW.version_id, NEW.comment_on_id, CURRENT_TIMESTAMP AT TIME ZONE 'UTC');
			END IF;
			RETURN NEW;
		END;
		\$wacko\$;
		STR;
	$machine_event_triggers['machine_file_function'] = <<<STR
		CREATE OR REPLACE FUNCTION "{$pref}machine_file_event"() RETURNS trigger LANGUAGE plpgsql AS \$wacko\$
		BEGIN
			IF TG_OP = 'DELETE' THEN
				INSERT INTO "{$pref}machine_event" (page_id, kind, tag, version_id, comment_on_id, created)
				SELECT p.page_id, 'upsert', p.tag, p.version_id, p.comment_on_id, CURRENT_TIMESTAMP AT TIME ZONE 'UTC'
				FROM "{$pref}page" p
				WHERE p.page_id = OLD.page_id AND p.deleted <> 1;
				RETURN OLD;
			END IF;
			IF TG_OP = 'UPDATE' AND OLD.page_id IS DISTINCT FROM NEW.page_id THEN
				INSERT INTO "{$pref}machine_event" (page_id, kind, tag, version_id, comment_on_id, created)
				SELECT p.page_id, 'upsert', p.tag, p.version_id, p.comment_on_id, CURRENT_TIMESTAMP AT TIME ZONE 'UTC'
				FROM "{$pref}page" p
				WHERE p.page_id = OLD.page_id AND p.deleted <> 1;
			END IF;
			IF TG_OP = 'INSERT' THEN
				INSERT INTO "{$pref}machine_event" (page_id, kind, tag, version_id, comment_on_id, created)
				SELECT p.page_id, 'upsert', p.tag, p.version_id, p.comment_on_id, CURRENT_TIMESTAMP AT TIME ZONE 'UTC'
				FROM "{$pref}page" p
				WHERE p.page_id = NEW.page_id AND p.deleted <> 1;
				RETURN NEW;
			END IF;
			IF TG_OP = 'UPDATE' AND (
				OLD.page_id IS DISTINCT FROM NEW.page_id
				OR OLD.file_name IS DISTINCT FROM NEW.file_name
				OR OLD.file_lang IS DISTINCT FROM NEW.file_lang
				OR OLD.file_description IS DISTINCT FROM NEW.file_description
				OR OLD.file_size IS DISTINCT FROM NEW.file_size
				OR OLD.picture_w IS DISTINCT FROM NEW.picture_w
				OR OLD.picture_h IS DISTINCT FROM NEW.picture_h
				OR OLD.file_ext IS DISTINCT FROM NEW.file_ext
				OR OLD.mime_type IS DISTINCT FROM NEW.mime_type
				OR OLD.created IS DISTINCT FROM NEW.created
				OR OLD.modified IS DISTINCT FROM NEW.modified
				OR OLD.deleted IS DISTINCT FROM NEW.deleted
			) THEN
				INSERT INTO "{$pref}machine_event" (page_id, kind, tag, version_id, comment_on_id, created)
				SELECT p.page_id, 'upsert', p.tag, p.version_id, p.comment_on_id, CURRENT_TIMESTAMP AT TIME ZONE 'UTC'
				FROM "{$pref}page" p
				WHERE p.page_id = NEW.page_id AND p.deleted <> 1;
			END IF;
			RETURN NEW;
		END;
		\$wacko\$;
		STR;

	foreach (['page', 'file'] as $object)
	{
		foreach (['ai' => 'INSERT', 'ad' => 'DELETE', 'au' => 'UPDATE'] as $suffix => $operation)
		{
			$name = 'machine_' . $object . '_' . $suffix;
			$machine_event_triggers[$name] =
				'CREATE OR REPLACE TRIGGER "' . $pref . $name . '" AFTER ' . $operation .
				' ON "' . $pref . $object . '" FOR EACH ROW EXECUTE FUNCTION "' .
				$pref . 'machine_' . $object . '_event"()';
		}
	}
}
else
{
	$machine_event_triggers['machine_page_ai'] =
		"CREATE TRIGGER {$pref}machine_page_ai AFTER INSERT ON {$pref}page FOR EACH ROW " .
		"INSERT INTO {$pref}machine_event (page_id, kind, tag, version_id, comment_on_id, created) " .
		"VALUES (NEW.page_id, 'upsert', NEW.tag, NEW.version_id, NEW.comment_on_id, UTC_TIMESTAMP())";
	$machine_event_triggers['machine_page_ad'] =
		"CREATE TRIGGER {$pref}machine_page_ad AFTER DELETE ON {$pref}page FOR EACH ROW " .
		"INSERT INTO {$pref}machine_event (page_id, kind, tag, version_id, comment_on_id, created) " .
		"VALUES (OLD.page_id, 'delete', OLD.tag, OLD.version_id, OLD.comment_on_id, UTC_TIMESTAMP())";

	$page_changed = implode(' OR ', array_map(
		static fn (string $column): string => 'NOT (OLD.' . $column . ' <=> NEW.' . $column . ')',
		$page_changes
	));
	$machine_event_triggers['machine_page_au'] =
		"CREATE TRIGGER {$pref}machine_page_au AFTER UPDATE ON {$pref}page FOR EACH ROW " .
		"INSERT INTO {$pref}machine_event (page_id, kind, tag, version_id, comment_on_id, created) " .
		"SELECT NEW.page_id, IF(NEW.deleted = 1, 'delete', 'upsert'), " .
			"NEW.tag, NEW.version_id, NEW.comment_on_id, UTC_TIMESTAMP() WHERE {$page_changed}";

	$machine_event_triggers['machine_file_ai'] =
		"CREATE TRIGGER {$pref}machine_file_ai AFTER INSERT ON {$pref}file FOR EACH ROW " .
		"INSERT INTO {$pref}machine_event (page_id, kind, tag, version_id, comment_on_id, created) " .
		"SELECT p.page_id, 'upsert', p.tag, p.version_id, p.comment_on_id, UTC_TIMESTAMP() " .
		"FROM {$pref}page p WHERE p.page_id = NEW.page_id AND p.deleted <> 1";
	$machine_event_triggers['machine_file_ad'] =
		"CREATE TRIGGER {$pref}machine_file_ad AFTER DELETE ON {$pref}file FOR EACH ROW " .
		"INSERT INTO {$pref}machine_event (page_id, kind, tag, version_id, comment_on_id, created) " .
		"SELECT p.page_id, 'upsert', p.tag, p.version_id, p.comment_on_id, UTC_TIMESTAMP() " .
		"FROM {$pref}page p WHERE p.page_id = OLD.page_id AND p.deleted <> 1";

	$file_changed = implode(' OR ', array_map(
		static fn (string $column): string => 'NOT (OLD.' . $column . ' <=> NEW.' . $column . ')',
		$file_changes
	));
	$machine_event_triggers['machine_file_au'] =
		"CREATE TRIGGER {$pref}machine_file_au AFTER UPDATE ON {$pref}file FOR EACH ROW " .
		"INSERT INTO {$pref}machine_event (page_id, kind, tag, version_id, comment_on_id, created) " .
		"SELECT p.page_id, 'upsert', p.tag, p.version_id, p.comment_on_id, UTC_TIMESTAMP() " .
		"FROM {$pref}page p WHERE p.page_id = NEW.page_id AND p.deleted <> 1 AND ({$file_changed}) " .
		"UNION ALL " .
		"SELECT p.page_id, 'upsert', p.tag, p.version_id, p.comment_on_id, UTC_TIMESTAMP() " .
		"FROM {$pref}page p WHERE p.page_id = OLD.page_id AND NOT (OLD.page_id <=> NEW.page_id) AND p.deleted <> 1";
}

if ($config['db_driver'] === 'pgsql')
{
	foreach (['page', 'file'] as $object)
	{
		foreach (['ai', 'ad', 'au'] as $suffix)
		{
			$name = 'machine_' . $object . '_' . $suffix;
			$machine_event_trigger_drops[$name] =
				'DROP TRIGGER IF EXISTS "' . $pref . $name . '" ON "' . $pref . $object . '"';
		}

		$machine_event_trigger_drops['machine_' . $object . '_function'] =
			'DROP FUNCTION IF EXISTS "' . $pref . 'machine_' . $object . '_event"()';
	}
}
else
{
	foreach (array_keys($machine_event_triggers) as $name)
	{
		$machine_event_trigger_drops[$name] = 'DROP TRIGGER IF EXISTS ' . $pref . $name;
	}
}

$create_trigger = array_merge($create_trigger ?? [], $machine_event_triggers);

/**
 * @return array{
 *	triggers: array<string, string>,
 *	drops: array<string, string>,
 *	create_trigger: array<string, string>
 * }
 */
return [
	'triggers' => $machine_event_triggers,
	'drops' => $machine_event_trigger_drops,
	'create_trigger' => $create_trigger,
];
