#!/usr/bin/env python3

"""
Verification of the fixes of the stage 12 of the plan of the tests.

The script takes every fix of the stage one after the other, undoes it in
the working tree, runs the test that guards it and expects the test to fail.
A fix whose test still passes guards nothing.

The files of the working tree are restored in every case, also when the
test fails in an unexpected way.

Two fixes of the stage have been superseded by the stage 16 and are not in
the list any more: "the breadcrumbs of the links do not warn when there is no
page of the request" and "the links are preloaded outside of a page of the
request". They guarded the name of the page of the request against null: the
stage 16 gives the name of the page of the request the type of a text
(`Wacko::$tag`), the defect that they guarded cannot happen any more. The
script of the stage 16 guards the type.

Two fixes of the stage have been changed by the stages 16 and 17: the script
knows the code of the wiki as it is now (the trail of the visitor compares
the page of the request with the page of the trail once, the loop of the
pages that are gone repairs the parents of the children beside the counters
of the pages).

Usage:

	python3 tests/verify_fixes_stage12.py
"""

import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

PHPUNIT = ROOT / 'src' / 'vendor' / 'bin' / 'phpunit'

FIXES = [
	{
		'name': 'the core forgets the copy of the page that it has changed',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t\t// The core has changed the page: the cached copy of the page\n"
				"\t\t\t\t// is stale.\n"
				"\t\t\t\t$this->clear_page_cache((int) $page_id);\n\n",
		'broken': "",
		'test': 'CorePageTest::test_page_is_loaded_with_its_new_body_after_save',
	},
	{
		'name': 'the core forgets the copy of the page that it has removed',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The page is gone: the core must not serve the copy that it has\n\t\t// cached, the name of the page or the owner of the page any more.\n\t\t$this->clear_page_cache((int) $page_id, (string) ($page['tag'] ?? ''));\n\t\tunset($this->owner_id_cache[$page_id]);\n\n",
		'broken': '\t\t// The page is gone: the core must not serve the copy that it has\n\t\t// cached, the name of the page or the owner of the page any more.\n\t\tunset($this->owner_id_cache[$page_id]);\n\n',
		'test': 'CorePageTest::test_removed_page_is_not_loaded_any_more',
	},
	{
		'name': 'the core forgets that the page that it has created was wanted',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t// The page exists now: the core must not remember that the page\n"
				"\t\t\t// was wanted (that it did not exist).\n"
				"\t\t\t$this->clear_cache_wanted_page($tag);\n"
				"\t\t\t$this->clear_cache_wanted_page('', $page_id);\n\n",
		'broken': "",
		'test': 'CorePageTest::test_page_that_core_has_just_created_is_loaded',
	},
	{
		'name': 'the core forgets that the page that it has restored was wanted',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t$this->clear_cache_wanted_page('', $page_id);\n\n\t\tif ($tag !== '')\n\t\t{\n\t\t\t$this->clear_cache_wanted_page($tag);\n\t\t}\n\n",
		'broken': "\t\t$this->clear_cache_wanted_page('', $page_id);\n\n",
		'test': 'CorePageTest::test_restored_page_is_loaded_again',
	},
	{
		'name': 'the core forgets the old name of the page that it has renamed',
		'file': 'src/class/wacko.php',
		'fixed': '\t\t\t$this->clear_page_cache((int) $page_id, $tag);\n\t\t\t$this->page_tag_cache[(int) $page_id] = $new_tag;\n\t\t\t$this->page_id_cache[$new_tag] = (int) $page_id;\n',
		'broken': '\t\t\t$this->page_tag_cache[(int) $page_id] = $new_tag;\n\t\t\t$this->page_id_cache[$new_tag] = (int) $page_id;\n',
		'test': 'CorePageTest::test_old_name_of_renamed_page_is_gone',
	},
	{
		'name': 'the rights of a new page come from the root of its cluster',
		'file': 'src/class/wacko.php',
		'pairs': [
			(
				"function get_acl_defaults(?string $user_name, int $comment_on_id, string $tag = ''): array",
				"function get_acl_defaults(?string $user_name, int $comment_on_id): array",
			),
			(
				"\t\t// The page that is created belongs to the cluster of its name.\n"
				"\t\t$cluster\t= $tag !== ''\n"
				"\t\t\t? $tag\n"
				"\t\t\t: (string) ($this->context[$this->current_context] ?? '');\n\n"
				"\t\tif (mb_strstr($cluster, '/') && !$comment_on_id)",
				"\t\tif (mb_strstr($this->context[$this->current_context], '/') && !$comment_on_id)",
			),
			(
				"'$1', $cluster) ?? '';",
				"'$1', $this->context[$this->current_context]) ?? '';",
			),
			(
				"$acl = $this->get_acl_defaults($user_name, $comment_on_id, $tag);",
				"$acl = $this->get_acl_defaults($user_name, $comment_on_id);",
			),
		],
		'test': 'CorePageTest::test_new_page_of_a_cluster_gets_rights_of_root_of_cluster',
	},
	{
		'name': 'the core does not warn when it works outside of a page request',
		'file': 'src/class/wacko.php',
		'pairs': [
			(
				"\t\t\t// The core may work outside of a page request: there is no\n"
				"\t\t\t// current page then.\n"
				"\t\t\treturn (int) ($this->page['parent_id'] ?? 0);",
				"\t\t\treturn $this->page['parent_id'];",
			),
			(
				"\t\t\t// The core may work outside of a page request: there is no\n"
				"\t\t\t// current page then.\n"
				"\t\t\treturn (int) ($this->page['depth'] ?? 0);",
				"\t\t\treturn $this->page['depth'];",
			),
		],
		'test': 'AdminUserTest::test_a_new_user_is_created',
	},
	{
		'name': 'the notification of the watchers shows the page that has changed',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t// The diff of the notification belongs to the page that has\n"
				"\t\t\t// changed. The core may save a page that is not the page of the\n"
				"\t\t\t// request, so the context of the request is replaced while the\n"
				"\t\t\t// diff is built and restored afterwards.\n"
				"\t\t\t$current_page\t\t= $this->page;\n"
				"\t\t\t$current_tag\t\t= $this->tag;\n"
				"\t\t\t$current_hide\t\t= $this->hide_revisions;\n"
				"\t\t\t$changed_page\t\t= $this->load_page('', $page_id, null, LOAD_NOCACHE, LOAD_ALL, true);\n\n"
				"\t\t\tif ($changed_page)\n"
				"\t\t\t{\n"
				"\t\t\t\t$this->page = $changed_page;\n"
				"\t\t\t\t$this->tag = $changed_page['tag'];\n"
				"\t\t\t\t$this->hide_revisions = false;\n"
				"\t\t\t}\n\n"
				"\t\t\ttry {\n"
				"\t\t\t\t$diff = $this->method('diff');\n"
				"\t\t\t\t$diff = $this->format($diff, 'html2mail');\n"
				"\t\t\t}\n"
				"\t\t\tfinally {\n"
				"\t\t\t\t$this->page = $current_page;\n"
				"\t\t\t\t$this->tag = $current_tag;\n"
				"\t\t\t\t$this->hide_revisions = $current_hide;\n"
				"\t\t\t}\n",
		'broken': "\t\t\t$diff\t\t\t\t\t= $this->method('diff');\n"
				"\t\t\t$diff\t\t\t\t\t= $this->format($diff, 'html2mail');\n",
		'test': 'CorePageTest::test_core_does_not_send_visitor_away_when_it_saves_a_page',
	},
	{
		'name': 'the feed of the wiki knows the page that has been saved',
		'file': 'src/class/wacko.php',
		'pairs': [
			(
				"function write_feeds(bool $mute, int $comment_on_id, string $tag = ''): void",
				"function write_feeds(bool $mute, int $comment_on_id): void",
			),
			(
				"if (mb_substr($tag, 0, mb_strlen($this->db->news_cluster . '/')) == $this->db->news_cluster . '/')",
				"if (mb_substr($this->tag, 0, mb_strlen($this->db->news_cluster . '/')) == $this->db->news_cluster . '/')",
			),
			(
				"$this->write_feeds($mute, $comment_on_id, $tag);",
				"$this->write_feeds($mute, $comment_on_id);",
			),
		],
		'test': 'CorePageHelperTest::test_feed_of_news_knows_page_that_has_been_saved',
	},
	{
		'name': 'the cache of the web server knows the page that has been saved',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t$invalidate_tag = $comment_on_id\n\t\t\t? (string) ($this->get_page_tag($comment_on_id) ?? '')\n\t\t\t: (string) $tag;\n",
		'broken': "\t\t$invalidate_tag = $comment_on_id\n\t\t\t? (string) ($this->get_page_tag($comment_on_id) ?? '')\n\t\t\t: (string) $this->tag;\n",
		'test': 'CorePageTest::test_cache_of_saved_page_is_invalidated',
	},
	{
		'name': 'the handler of the editor does not put a text into the cache of the pages',
		'file': 'src/handler/page/edit.php',
		'fixed': "\t\t\t\t$this->update_link_table((int) $this->page['page_id'], $body_r);\n\n"
				"\t\t\t\t// forward to show handler",
		'broken': "\t\t\t\t$this->update_link_table((int) $this->page['page_id'], $body_r);\n\n"
				"\t\t\t\t$this->page_cache[$this->page['page_id']]\t= '';\n\n"
				"\t\t\t\t// forward to show handler",
		'test': 'HandlerEditTest::test_page_is_loaded_after_edit_handler_has_saved_it',
	},
	{
		'name': 'the depth of a page is the number of the parts of its name',
		'file': 'tests/unit/support/FixtureDatabase.php',
		'fixed': "\t\t\t// The depth of a page is the number of the parts of its name,\n"
				"\t\t\t// the same way as the core counts them.\n"
				"\t\t\t$depth = count(explode('/', $tag));\n"
				"\t\t\t$parent = 0;\n\n"
				"\t\t\tif ($depth > 1) {",
		'broken': "\t\t\t$depth = substr_count($tag, '/');\n"
				"\t\t\t$parent = 0;\n\n"
				"\t\t\tif ($depth > 0) {",
		'test': 'CorePageTest::test_depth_of_page_of_request_is_number_of_parts_of_its_name',
	},
	#
	# The slice 12b: the revisions and the history
	#
	{
		'name': 'the core does not return a half-built page for a version that does not exist',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t\t\t// The version does not exist (or it is deleted): the\n"
				"\t\t\t\t\t// caller gets nothing, not a half-built page.\n"
				"\t\t\t\t\tif ($revision)\n"
				"\t\t\t\t\t{\n"
				"\t\t\t\t\t\t$revision['owner_id'] = $owner_id;\n"
				"\t\t\t\t\t}\n\n"
				"\t\t\t\t\t$page = $revision;",
		'broken': "\t\t\t\t\t$page['owner_id'] = $owner_id;",
		'test': 'CoreRevisionTest::test_version_that_does_not_exist_is_not_read',
	},
	{
		'name': 'the core does not forget the page because its version does not exist',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t// The page itself may exist while the version that the caller\n"
				"\t\t\t// asks for does not: the core must not remember the page as\n"
				"\t\t\t// wanted, the page is there.\n"
				"\t\t\tif (!$revision_id || !$this->_load_page($tag, $page_id ?? 0, null, $cache, LOAD_META, $deleted))\n"
				"\t\t\t{\n"
				"\t\t\t\t($page_id\n"
				"\t\t\t\t\t? $this->cache_wanted_page('', $page_id)\n"
				"\t\t\t\t\t: $this->cache_wanted_page($tag)\n"
				"\t\t\t\t);\n"
				"\t\t\t}",
		'broken': "\t\t\t($page_id\n"
				"\t\t\t\t? $this->cache_wanted_page('', $page_id)\n"
				"\t\t\t\t: $this->cache_wanted_page($tag)\n"
				"\t\t\t);",
		'test': 'CoreRevisionTest::test_page_is_still_there_after_a_version_that_does_not_exist_was_asked_for',
	},
	{
		'name': 'the core knows that a version that does not exist is not removed',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The version that is removed: the core needs to know it to update\n"
				"\t\t// the counters of the page and of the user that wrote it.\n"
				"\t\t$revision = $this->db->load_single(\n"
				"\t\t\t'SELECT user_id FROM ' . $this->prefix . 'revision ' .\n"
				"\t\t\t'WHERE page_id = ' . (int) $page_id . ' ' .\n"
				"\t\t\t\t'AND revision_id = ' . (int) $revision_id . ' ' .\n"
				"\t\t\t'LIMIT 1'\n"
				"\t\t);\n\n"
				"\t\tif (!$revision)\n"
				"\t\t{\n"
				"\t\t\treturn false;\n"
				"\t\t}\n\n"
				"\t\tif ($this->db->store_deleted_pages && !$dontkeep)",
		'broken': "\t\tif ($this->db->store_deleted_pages && !$dontkeep)",
		'test': 'CoreRevisionTest::test_version_that_does_not_exist_is_not_removed',
	},
	{
		'name': 'the counter of the versions knows that a version is removed',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The counter of the versions must know that the version is gone.\n"
				"\t\t$this->update_revisions_count((int) $page_id, (int) ($revision['user_id'] ?? 0));",
		'broken': "",
		'test': 'CoreRevisionTest::test_counter_of_versions_of_page_is_updated_when_a_version_is_removed',
	},
	{
		'name': 'the counters of the versions know that the versions of a page are removed',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The versions that are removed: the core needs to know them to\n"
				"\t\t// update the counters of their pages and of their users.\n"
				"\t\t$versions = $this->db->load_all(\n"
				"\t\t\t'SELECT DISTINCT page_id, user_id ' .\n"
				"\t\t\t'FROM ' . $this->prefix . 'revision ' .\n"
				"\t\t\t'WHERE tag = ' . $this->db->q($tag) . ' ' .\n"
				"\t\t\t\t($cluster === true\n"
				"\t\t\t\t\t? 'OR tag LIKE ' . $this->db->q($tag . '/%') . ' '\n"
				"\t\t\t\t\t: '')\n"
				"\t\t);\n\n",
		'broken': "",
		'test': 'CoreRevisionTest::test_counter_of_versions_of_page_is_updated_when_they_are_removed',
	},
	{
		'name': 'the core knows that a version that does not exist is not restored',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The version that is restored: the core needs to know it to update\n"
				"\t\t// the counters of the page and of the user that wrote it.\n"
				"\t\t$revision = $this->db->load_single(\n"
				"\t\t\t'SELECT user_id FROM ' . $this->prefix . 'revision ' .\n"
				"\t\t\t'WHERE page_id = ' . (int) $page_id . ' ' .\n"
				"\t\t\t\t'AND revision_id = ' . (int) $revision_id . ' ' .\n"
				"\t\t\t'LIMIT 1'\n"
				"\t\t);\n\n"
				"\t\tif (!$revision)\n"
				"\t\t{\n"
				"\t\t\treturn false;\n"
				"\t\t}\n\n"
				"\t\t$this->db->sql_query(",
		'broken': "\t\t$this->db->sql_query(\n"
				"\t\t\t'UPDATE ' . $this->prefix . 'revision SET ' .\n"
				"\t\t\t\t'deleted\t= 0 ' .\n"
				"\t\t\t'WHERE page_id = ' . (int) $page_id . ' ' .\n"
				"\t\t\t\t'AND revision_id = ' . (int) $revision_id . ' ' .\n"
				"\t\t\t$this->db->limit());",
		'test': 'CoreRevisionTest::test_version_that_does_not_exist_is_not_restored',
	},
	{
		'name': 'the counter of the versions knows that a version is restored',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The counter of the versions must know that the version is there.\n"
				"\t\t$this->update_revisions_count((int) $page_id, (int) ($revision['user_id'] ?? 0));",
		'broken': "",
		'test': 'CoreRevisionTest::test_counter_of_versions_of_page_is_updated_when_a_version_is_restored',
	},
	{
		'name': 'the counter of the versions knows the user that wrote the version',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// Update user statistics for revisions made: the version belongs to\n"
				"\t\t// the user that has written the page before, not to the user that\n"
				"\t\t// has changed it now.\n"
				"\t\t$this->update_revisions_count($page['page_id'], (int) ($page['user_id'] ?? 0));",
		'broken': "\t\t// update user statistics for revisions made\n"
				"\t\t$user = $this->get_user();\n"
				"\t\t$this->update_revisions_count($page['page_id'], $user['user_id'] ?? null);",
		'test': 'CoreRevisionTest::test_counter_of_versions_of_author_is_updated_when_page_is_saved',
	},
	{
		'name': 'the handler of the removal does not touch a version that does not exist',
		'file': 'src/handler/page/remove.php',
		'fixed': "\t\t// The version does not exist (or it is deleted): there is nothing\n"
				"\t\t// to remove, the visitor goes back to the page.\n"
				"\t\tif (!$revision)\n"
				"\t\t{\n"
				"\t\t\t$this->http->redirect($this->href());\n"
				"\t\t}\n",
		'broken': "",
		'test': 'HandlerEditTest::test_remove_handler_of_a_version_that_does_not_exist_refuses',
	},
	{
		'name': 'the resynchronization counts the versions of the user that wrote them',
		'file': 'src/admin/module/maint_resync.php',
		'fixed': "\t\t\t\t\t\tFROM (SELECT r.user_id AS user_id, COUNT(r.page_id) AS n\n"
				"\t\t\t\t\t\t\tFROM ' . $prefix . 'revision AS r\n"
				"\t\t\t\t\t\t\tWHERE r.deleted <> 1\n"
				"\t\t\t\t\t\t\tGROUP BY r.user_id) AS s\n",
		'broken': "\t\t\t\t\t\tFROM (SELECT r.owner_id AS user_id, COUNT(r.page_id) AS n\n"
				"\t\t\t\t\t\t\tFROM ' . $prefix . 'revision AS r\n"
				"\t\t\t\t\t\t\tWHERE r.comment_on_id = 0\n"
				"\t\t\t\t\t\t\tGROUP BY r.owner_id) AS s\n",
		'test': 'AdminMaintenanceTest::test_number_of_versions_of_user_is_counted_by_resync',
	},
	#
	# The slice 12c: the comments and their rights
	#
	{
		'name': 'the core answers that a page that does not exist has no comments',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The comments of a page that does not exist: there are none.\n"
				"\t\tif (!$page_id)\n"
				"\t\t{\n"
				"\t\t\treturn null;\n"
				"\t\t}\n\n",
		'broken': "",
		'test': 'CoreCommentTest::test_comments_of_a_page_that_does_not_exist_are_not_loaded',
	},
	{
		'name': 'the list of the comments keeps its order between two requests',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t'ORDER BY p.created ' . ($sort ? 'DESC, p.page_id DESC' : ', p.page_id') . ' ' .\n",
		'broken': "\t\t\t'ORDER BY p.created ' .\n"
				"\t\t\t\t($sort\n"
				"\t\t\t\t\t? 'DESC '\n"
				"\t\t\t\t\t: '') .\n",
		'test': 'CoreCommentTest::test_comments_are_sorted_from_newest_to_oldest',
	},
	{
		'name': 'the core updates the counter of the comments of the user',
		'file': 'src/class/wacko.php',
		'pairs': [
			[
				"\t\t\t$this->update_comments_count($comment_on_id, $owner_id, true);\n",
				"\t\t\t$this->update_comments_count($comment_on_id, null, true);\n",
			],
			[
				"\t\t// update user comments count\n"
						"\t\tif ($user_id)\n"
						"\t\t{\n"
						"\t\t\t$this->db->sql_query(\n"
						"\t\t\t\t'UPDATE ' . $this->prefix . 'user SET ' .\n"
						"\t\t\t\t\t'total_comments = ' . (int) $this->count_comments(null, $user_id) . ' ' .\n"
						"\t\t\t\t'WHERE user_id = ' . (int) $user_id . ' ' .\n"
						"\t\t\t\t$this->db->limit());\n"
						"\t\t}\n",
				"\t\t// update user comments count\n"
						"\t\t$this->db->sql_query(\n"
						"\t\t\t'UPDATE ' . $this->prefix . 'user SET ' .\n"
						"\t\t\t\t'total_comments = ' . (int) $this->count_comments(null, $user_id) . ' ' .\n"
						"\t\t\t'WHERE user_id = ' . (int) $user_id . ' ' .\n"
						"\t\t\t$this->db->limit());\n",
			],
		],
		'test': 'CoreCommentTest::test_removed_comment_is_not_counted_any_more',
	},
	{
		'name': 'the core updates the counters of the comments of the users whose comments it removes',
		'file': 'src/class/wacko.php',
		'pairs': [
			[
				"\t\t\t$this->update_comments_count($comment_on_id, $owner_id, true);\n",
				"\t\t\t$this->update_comments_count($comment_on_id, null, true);\n",
			],
			[
"\t\t\t// The users whose comments are removed: the counters of their\n"
				"\t\t\t// comments must know that the comments are gone.\n"
				"\t\t\t$owners = [];\n"
				"\t\t\t$page_ids = [];\n\n"
				"\t\t\tforeach ($comments as $comment)\n"
				"\t\t\t{\n"
				"\t\t\t\t$page_ids[] = (int) $comment['page_id'];\n"
				"\t\t\t\t$owners[(int) $comment['owner_id']] = true;\n"
				"\t\t\t\t$this->remove_page((int) $comment['page_id'], $dontkeep);\n"
				"\t\t\t}\n\n"
				"\t\t\t$this->delete_acls($page_ids, $dontkeep);\n\n"
				"\t\t\tforeach (array_keys($owners) as $owner_id)\n"
				"\t\t\t{\n"
				"\t\t\t\t$this->update_comments_count(0, $owner_id);\n"
				"\t\t\t}\n",
"\t\t\tforeach ($comments as $comment)\n"
				"\t\t\t{\n"
				"\t\t\t\t$page_ids[] = (int) $comment['page_id'];\n"
				"\t\t\t\t$this->remove_page((int) $comment['page_id'], $dontkeep);\n"
				"\t\t\t}\n\n"
				"\t\t\t$this->delete_acls($page_ids, $dontkeep);\n",
			],
		],
		'test': 'CoreCommentTest::test_removed_comments_are_not_counted_any_more',
	},
	{
		'name': 'the core forgets the rights of the page that it has written',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The rights of the page have changed: the core must not serve the\n"
				"\t\t// rights that it has read before the change.\n"
				"\t\t$this->clear_acl_cache((int) $page_id, (string) $privilege);\n",
		'broken': "",
		'test': 'CoreCommentTest::test_rights_that_are_written_are_not_served_from_cache',
	},
	{
		'name': 'the core forgets the rights of the page that it has removed',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The rights of the pages are gone: the core must not serve the\n"
				"\t\t// rights that it has read before the removal.\n"
				"\t\tforeach ($pages as $page)\n"
				"\t\t{\n"
				"\t\t\t$this->clear_acl_cache((int) $page['page_id']);\n"
				"\t\t}\n",
		'broken': "",
		'test': 'CoreCommentTest::test_rights_that_are_removed_are_not_served_from_cache',
	},
	{
		'name': 'the core reads the rights of the page from the table when the caller asks for it',
		'file': 'src/class/wacko.php',
		'fixed': "\t\tif ($use_cache)\n"
				"\t\t{\n"
				"\t\t\tif ($cached_acl = $this->get_cached_acl($page_id, $privilege, $use_defaults, $use_parent))\n"
				"\t\t\t{\n"
				"\t\t\t\t$acl = $cached_acl;\n"
				"\t\t\t}\n"
				"\t\t}\n",
		'broken': "\t\tif ($use_cache || !$use_cache)\n"
				"\t\t{\n"
				"\t\t\tif ($cached_acl = $this->get_cached_acl($page_id, $privilege, $use_defaults, $use_parent))\n"
				"\t\t\t{\n"
				"\t\t\t\t$acl = $cached_acl;\n"
				"\t\t\t}\n"
				"\t\t}\n",
		'test': 'CoreCommentTest::test_rights_of_page_are_not_served_from_cache_when_caller_asks_for_them',
	},
	{
		'name': 'the right to write a page is not the right of its parent',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t\tif ($use_parent && ($parent_id = $this->get_parent_id($tag)))\n",
		'broken': "\t\t\t\tif ($parent_id = $this->get_parent_id($tag))\n",
		'test': 'CoreCommentTest::test_rights_of_page_are_not_rights_of_its_parent_when_caller_asks_for_it',
	},
	{
		'name': 'the page of the request does not decide the rights of the page that is to be created',
		'file': 'src/class/wacko.php',
		'pairs': [
			[
				"\t\tif (!($page_id = (int) $page_id))\n"
						"\t\t{\n"
						"\t\t\t// A page that is to be created has no page of its own yet: the\n"
						"\t\t\t// rights of the cluster of its name are its rights, not the\n"
						"\t\t\t// rights of the page of the request.\n"
						"\t\t\tif (!$new_tag && isset($this->page['page_id']))\n"
						"\t\t\t{\n"
						"\t\t\t\t$page_id = (int) $this->page['page_id'];\n"
						"\t\t\t}\n"
						"\t\t}\n",
				"\t\tif (!($page_id = (int) $page_id))\n"
						"\t\t{\n"
						"\t\t\t$page_id = (int) ($this->page['page_id'] ?? 0);\n"
						"\t\t}\n",
			],
			[
				"\t\t\t&& ($this->is_admin_by_name($user_name)\n"
						"\t\t\t\t|| (!$new_tag && $this->is_owner_by_name($page_id, $user_name))))\n",
				"\t\t\t&& ($this->is_admin() || (!$new_tag && $this->is_owner($page_id))))\n",
			],
		],
		'test': 'CoreCommentTest::test_owner_of_page_of_request_may_not_create_every_page',
	},
	{
		'name': 'the core counts the page of the comment in the order of the list',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t\t? '(created > ' . $this->db->q($created) . ' ' .\n",
		'broken': "\t\t\t\t? 'created >= ' . $this->db->q($created) . ' ' .\n",
		'test': 'CoreCommentTest::test_page_of_comment_is_counted_from_newest_comment_when_visitor_wants_it',
	},
	{
		'name': 'the handler of the removal does not count the comments of the user itself',
		'file': 'src/handler/page/remove.php',
		'fixed': "\t\t// The counters of the users are the business of the core: it knows\n"
				"\t\t// which pages and which comments are gone.\n",
		'broken': "\t\t// update user statistics\n"
				"\t\tif ($owner_id = $this->page['owner_id'])\n"
				"\t\t{\n"
				"\t\t\t$this->db->sql_query(\n"
				"\t\t\t\t'UPDATE ' . $this->prefix . 'user ' .\n"
				"\t\t\t($comment_on_id\n"
				"\t\t\t\t? 'SET total_comments\t= total_comments\t- 1 '\n"
				"\t\t\t\t: 'SET total_pages\t\t= total_pages\t\t- 1 '\n"
				"\t\t\t) .\n"
				"\t\t\t\t'WHERE user_id = ' . (int) $owner_id . ' ' .\n"
				"\t\t\t\t$this->db->limit());\n"
				"\t\t}\n",
		'test': 'HandlerEditTest::test_remove_handler_updates_counters_of_owner',
	},
	{
		'name': 'the members of the groups of the fixture are separated as the production separates them',
		'file': 'tests/unit/support/FixtureDatabase.php',
		'fixed': "\t\t\t'Users'\t\t=> 'TestUser\\nSecondUser',\n",
		'broken': "\t\t\t'Users'\t\t=> \"TestUser\\nSecondUser\",\n",
		'test': 'ActionUserPagesTest::test_groups_of_profile_of_user_are_listed',
	},
	{
		'name': 'the comments of the fixture may only be read',
		'file': 'tests/unit/support/FixtureDatabase.php',
		'fixed': "\t\t\t\tif ($comment && $privilege !== 'read') {\n"
				"\t\t\t\t\t// The comment may only be read.\n"
				"\t\t\t\t\t$list = '';\n"
				"\t\t\t\t}\n\n",
		'broken': "",
		'test': 'CoreCommentTest::test_rights_of_comment_of_fixture_are_rights_of_production',
	},

	{
		'name': 'the core does not read the request when it looks for the right to upload',
		'file': 'src/class/wacko.php',
		'fixed': "					&& (   $this->has_access('upload')\n"
				"						&& $this->has_access('write')\n"
				"						&& $this->has_access('read')\n"
				"						|| $this->is_owner()\n"
				"						|| $this->is_admin() );",
		'broken': "					&& (   $this->has_access('upload')\n"
				"						&& $this->has_access('write')\n"
				"						&& $this->has_access('read')\n"
				"						|| $this->is_owner()\n"
				"						|| $this->is_admin() )\n"
				"						|| (isset($_POST['upload_to']) && $_POST['upload_to'] == 'global' // for action -> upload handler\n"
				"					);",
		'test': 'CoreFileTest::test_request_does_not_grant_right_to_upload',
	},
	{
		'name': 'the handler of the upload asks for the right of the global space',
		'file': 'src/handler/page/upload.php',
		'fixed': "$is_global_upload	= isset($_POST['upload_to']) && $_POST['upload_to'] == 'global';\n"
				"$can_upload		= $is_global_upload\n"
				"	? $this->can_upload(true)\n"
				"	: $this->can_upload();",
		'broken': "$can_upload		= $this->can_upload();",
		'test': 'HandlerFileTest::test_upload_handler_of_global_space_of_a_user_with_right_accepts_request',
	},
	{
		'name': 'the notification of an upload names the file',
		'file': 'src/class/wacko.php',
		'fixed': "		$body[]		= $file_name . \"\\n\" . ($page_id ? $tag : $this->_t('UploadGlobal'));",
		'broken': "		$body[]		= $file_name . \"\\n\" . $page_id? $tag : $this->_t('UploadGlobal');",
		'test': 'CoreFileTest::test_notification_of_upload_names_file',
	},
	{
		'name': 'the core knows that a file that does not exist is not removed',
		'file': 'src/class/wacko.php',
		'fixed': "		// The file is not there: the core must not remove what does not\n"
				"		// exist.\n"
				"		if (!$file)\n"
				"		{\n"
				"			return false;\n"
				"		}\n"
				"",
		'broken': "",
		'test': 'CoreFileTest::test_core_knows_that_a_file_that_does_not_exist_is_not_removed',
	},
	{
		'name': 'the core forgets the copy of a file that it has removed',
		'file': 'src/class/wacko.php',
		'fixed': "		// The file is gone: the core must not serve the copy that it has\n"
				"		// cached any more.\n"
				"		$this->clear_file_cache((int) $file['page_id'], (string) $file['file_name']);\n"
				"",
		'broken': "",
		'test': 'CoreFileTest::test_removed_file_is_not_in_record_any_more',
	},
	{
		'name': 'the removal of the files of a page updates the counters of their owners',
		'file': 'src/class/wacko.php',
		'pairs': [
			(
				"			// The users whose files are removed: the core needs to know them\n"
					"			// to update the counters of the files that they have.\n"
					"			$user_ids = [];\n"
					"\n"
					"			foreach ($files as $file)\n"
					"			{\n"
					"				$user_ids[(int) $file['user_id']] = (int) $file['user_id'];\n"
					"			}\n"
					"",
				"",
			),
			(
				"			// The counters of the users whose files are gone.\n"
					"			foreach ($user_ids as $user_id)\n"
					"			{\n"
					"				$this->update_files_count(0, $user_id);\n"
					"			}\n"
					"",
				"",
			),
		],
		'test': 'CoreFileTest::test_counter_of_files_of_user_is_updated_when_files_of_page_are_removed',
	},
	{
		'name': 'the core knows that a file that does not exist is not restored',
		'file': 'src/class/wacko.php',
		'fixed': "		// The file is not there: the core must not restore what does not\n"
				"		// exist.\n"
				"		if (!$file)\n"
				"		{\n"
				"			return false;\n"
				"		}\n"
				"",
		'broken': "",
		'test': 'CoreFileTest::test_core_knows_that_a_file_that_does_not_exist_is_not_restored',
	},
	{
		'name': 'the restoring of a file updates the counters of the page and of the user',
		'file': 'src/class/wacko.php',
		'fixed': "		// The counters of the page and of the user that has the file.\n"
				"		$this->update_files_count((int) $file['page_id'], (int) $file['user_id']);\n"
				"",
		'broken': "",
		'test': 'CoreFileTest::test_counter_of_files_is_updated_when_file_is_restored',
	},
	{
		'name': 'the restoring of the files of a page updates the counters of the page and of the users',
		'file': 'src/class/wacko.php',
		'fixed': "		// The counter of the files of the page.\n"
				"		$this->update_files_count((int) $page_id, 0);\n"
				"\n"
				"		foreach ($files as $file)\n"
				"		{\n"
				"			// The counter of the files of the user that has the file.\n"
				"			$this->update_files_count(0, (int) $file['user_id']);\n"
				"\n"
				"			// The file is back: the core must not serve the copy that it\n"
				"			// has cached (the copy of a file that has been removed).\n"
				"			$this->clear_file_cache((int) $page_id, (string) $file['file_name']);\n"
				"		}\n"
				"",
		'broken': "",
		'test': 'CoreFileTest::test_counter_of_files_is_updated_when_files_of_page_are_restored',
	},
	{
		'name': 'the core writes the record of a file and updates the counters',
		'file': 'src/class/wacko.php',
		'fixed': "		// The counters of the page and of the user that has the file now.\n"
				"		$this->update_files_count($page_id, $user_id);\n"
				"",
		'broken': "",
		'test': 'CoreFileTest::test_counter_of_files_is_updated_when_file_is_written',
	},
	{
		'name': 'the core updates the counter of the owner of a file that another user replaces',
		'file': 'src/class/wacko.php',
		'fixed': "		// The user that had the file before loses it.\n"
				"		if ($old_file && (int) $old_file['user_id'] !== $user_id)\n"
				"		{\n"
				"			$this->update_files_count(0, (int) $old_file['user_id']);\n"
				"		}\n"
				"",
		'broken': "",
		'test': 'CoreFileTest::test_counter_of_owner_of_file_is_updated_when_another_user_replaces_it',
	},
	{
		'name': "the index of the wiki of the tests follows the pages",
		'file': 'tests/unit/support/FixtureDatabase.php',
		'fixed': 				"		// The triggers of the production keep the index of the pages up to\n"
				"		// date: the fixture creates them as well, the search of the wiki\n"
				"		// looks into the index of the pages.\n"
				"		foreach ($create_trigger ?? [] as $trigger) {\n"
				"			$this->link->exec($trigger);\n"
				"		}\n",
		'broken': "",
		'test': 'CoreSearchTest::test_index_of_wiki_holds_pages',
	},
	{
		'name': "the core forgets the copy of the page that it has kept out of the index",
		'file': 'src/class/wacko.php',
		'fixed': 				"		// The core has changed the page: the cached copy of the page is\n"
				"		// stale, the core must not serve it any more.\n"
				"		$this->clear_page_cache($page_id);\n",
		'broken': "",
		'test': 'CoreSearchTest::test_copy_of_page_is_forgotten_when_page_is_kept_out_of_index',
	},
	{
		'name': "the core forgets the categories of the page that it has shown before",
		'file': 'src/class/wacko.php',
		'fixed': 				"			// The categories of the page that the core has shown before are\n"
				"			// stale: the core must not name them for the page that it shows\n"
				"			// now.\n"
				"			unset($this->categories[OBJECT_PAGE]);\n"
				"\n",
		'broken': "",
		'test': 'CoreSearchTest::test_keywords_of_page_do_not_hold_categories_of_other_page',
	},
	{
		'name': "the search groups the conditions of the phrase",
		'file': 'src/action/search.php',
		'fixed': 				"					'OR lower(a.keywords) LIKE lower('		. $this->db->q('%' . $phrase . '%') . ') ' .\n"
				"					'OR f.rowid IS NOT NULL ' .\n"
				"					') '\n",
		'broken': 				"					'OR lower(a.keywords) LIKE lower('		. $this->db->q('%' . $phrase . '%') . ')) ' .\n"
				"					'OR f.rowid IS NOT NULL '\n",
		'test': 'CoreSearchTest::test_search_of_cluster_finds_only_pages_of_cluster',
	},
	{
		'name': "the full text search does not find the deleted comments",
		'file': 'src/action/search.php',
		'fixed': 				"			($deleted\n"
				"				? ''\n"
				"				: 'AND a.deleted <> 1 ' .\n"
				"					($tag\n"
				"						? 'AND (b.page_id IS NULL OR b.deleted <> 1) '\n"
				"						: '')) .\n",
		'broken': 				"			($deleted\n"
				"				? ''\n"
				"				: ($tag\n"
				"					? 'AND (a.deleted <> 1 OR b.deleted <> 1) '\n"
				"					: 'AND a.deleted <> 1 ')) .\n",
		'test': 'CoreSearchTest::test_search_does_not_find_removed_comment',
	},
	{
		'name': "the search of the topics does not find the deleted comments",
		'file': 'src/action/search.php',
		'fixed': 				"		($deleted\n"
				"			? ''\n"
				"			: 'AND a.deleted <> 1 ' .\n"
				"				($tag\n"
				"					? 'AND (b.page_id IS NULL OR b.deleted <> 1) '\n"
				"					: ''));\n",
		'broken': 				"		($deleted\n"
				"			? ''\n"
				"			: ($tag\n"
				"				? 'AND (a.deleted <> 1 OR b.deleted <> 1) '\n"
				"				: 'AND a.deleted <> 1 '));\n",
		'test': 'CoreSearchTest::test_search_of_topics_does_not_find_removed_comment',
	},
	{
		'name': "the search of the topics of a cluster does not die with the error of the database",
		'file': 'src/action/search.php',
		'fixed': 				"a.page_size, a.comments,\n",
		'broken': 				"a.page_size, comments,\n",
		'test': 'CoreSearchTest::test_search_of_topics_of_cluster_works',
	},
	{
		'name': "the core loads the categories of every type of the object",
		'file': 'src/class/wacko.php',
		'fixed': 				"			($type_id\n"
				"				? 'AND ca.object_type_id = ' . (int) $type_id . ' '\n"
				"				: ''),\n",
		'broken': 				"			($type_id\n"
				"				? 'AND ca.object_type_id = ' . (int) $type_id . ' '\n"
				"				: 'AND ca.object_type_id = ' . (int) $type_id . ' '),\n",
		'test': 'CoreCategoryTest::test_core_loads_categories_of_every_type_of_object',
	},
	{
		'name': "the core replaces the cache of the categories of an object",
		'file': 'src/class/wacko.php',
		'fixed': 				"			foreach ($loaded as $object_id => $categories_of_object)\n"
				"			{\n"
				"				foreach ($categories_of_object as $type => $categories_of_type)\n"
				"				{\n"
				"					// The core must not keep the categories that it has\n"
				"					// loaded before: the cache of the object is replaced,\n"
				"					// not appended to.\n"
				"					$this->category_cache[$object_id][$type] = $categories_of_type;\n"
				"				}\n"
				"			}\n",
		'broken': 				"			foreach ($loaded as $object_id => $categories_of_object)\n"
				"			{\n"
				"				foreach ($categories_of_object as $type => $categories_of_type)\n"
				"				{\n"
				"					$this->category_cache[$object_id][$type][] = $categories_of_type;\n"
				"				}\n"
				"			}\n",
		'test': 'CoreCategoryTest::test_core_loads_categories_of_pages_only_once',
	},
	{
		'name': "the count of the categories does not count the pages that have been removed",
		'file': 'src/class/wacko.php',
		'fixed': 				"					'INNER JOIN ' . $this->prefix . 'page p ON (kp.object_id = p.page_id) ' .\n"
				"				'WHERE k.category_lang = ' . $this->db->q($lang) . ' ' .\n"
				"					'AND	kp.category_id		= k.category_id ' .\n"
				"					'AND	kp.object_type_id	= 1 ' .\n"
				"					'AND p.deleted <> 1 ' .\n",
		'broken': 				"					'INNER JOIN ' . $this->prefix . 'page p ON (kp.object_id = p.page_id) ' .\n"
				"				'WHERE k.category_lang = ' . $this->db->q($lang) . ' ' .\n"
				"					'AND	kp.category_id		= k.category_id ' .\n"
				"					'AND	kp.object_type_id	= 1 ' .\n",
		'test': 'CoreCategoryTest::test_core_does_not_count_removed_pages_of_category',
	},
	{
		'name': "the removal of the categories of a page keeps the categories of the files",
		'file': 'src/class/wacko.php',
		'fixed': 				"			'WHERE object_type_id = 1 ' .\n"
				"				'AND object_id IN (' .\n",
		'broken': 				"			'WHERE object_id IN (' .\n",
		'test': 'CoreCategoryTest::test_core_keeps_categories_of_file_with_same_id_of_page',
	},
	{
		'name': "the module of the users removes the categories of the pages of the user",
		'file': 'src/admin/module/user_users.php',
		'fixed': 				"			$engine->remove_page_categories			($user_space, true);\n",
		'broken': 				"			$engine->remove_category_assignments	($user_space, true);\n",
		'test': 'AdminUserTest::test_categories_of_pages_of_user_are_removed',
	},
	{
		'name': "the action of the categories does not overwrite the type of the object",
		'file': 'src/action/category.php',
		'fixed': 				"			(($tag && $type_id == OBJECT_PAGE)\n",
		'broken': 				"			(($tag && $type_id = OBJECT_PAGE)\n",
		'test': 'CoreCategoryTest::test_action_of_categories_keeps_type_of_object',
	},
	{
		'name': "the action of the categories does not read the language of a page that is not there",
		'file': 'src/action/category.php',
		'fixed': 				"$lang		??= (string) ($this->page['page_lang'] ?? $this->page_lang);\n",
		'broken': 				"$lang		??= (string) ($this->page['page_lang'] ?? '');\n",
		'test': 'CoreCategoryTest::test_action_of_categories_without_a_page_of_request',
	},
	{
		'name': "the path of the page of the request is the path of the page",
		'file': 'src/class/wacko.php',
		'fixed': 				"	function get_page_path(?string $tag = null, bool $titles = false, string $separator = '/', bool $linking = true, bool $root_page = false): string\n"
				"	{\n"
				"		$tag		??= $this->tag;\n",
		'broken': 				"	function get_page_path($tag = '', $titles = false, $separator = '/', $linking = true, $root_page = false): string\n"
				"	{\n"
				"		$tag		??= $this->tag;\n",
		'test': 'CoreTreeTest::test_path_of_page_of_request_holds_parts_of_its_name',
	},
	{
		'name': "the path of the page is empty without a page of the request",
		'file': 'src/class/wacko.php',
		'fixed': 				"		if (!$tag)\n"
				"		{\n"
				"			// The core may work outside of a page request: there is no\n"
				"			// page then and the path of the page is empty.\n"
				"			return '';\n"
				"		}\n"
				"\n",
		'broken': "",
		'test': 'CoreTreeTest::test_path_of_page_is_empty_without_a_page',
	},
	{
		'name': "the path of another page does not depend on the page of the request",
		'file': 'src/class/wacko.php',
		'fixed': 				"		if ($this->db->root_page == $tag)\n",
		'broken': 				"		if ($this->db->root_page == $this->tag)\n",
		'test': 'CoreTreeTest::test_path_of_another_page_does_not_depend_on_page_of_request',
	},
	{
		'name': "the parents of the path of the page are linked with their full name",
		'file': 'src/class/wacko.php',
		'fixed': 				"					$item = $this->link('/' . $link, '', $item);\n",
		'broken': 				"					$item = $this->link($link, '', $item);\n",
		'test': 'CoreTreeTest::test_path_of_page_links_parent_pages',
	},
	{
		'name': "the core tells the depth of the page of the request",
		'file': 'src/class/wacko.php',
		'fixed': 				"	function get_page_depth(?string $tag = null): int\n",
		'broken': 				"	function get_page_depth($tag): int\n",
		'test': 'CoreTreeTest::test_depth_of_page_of_request',
	},
	{
		'name': "the title of the page does not warn outside of a page request",
		'file': 'src/class/wacko.php',
		'pairs': [
			(
								"	function get_page_title(string $tag = '', int $page_id = 0): string\n"
				"	{\n"
				"		$tag	= mb_trim($tag, '/');\n"
				"		$title	= null;\n",
								"	function get_page_title($tag = '', $page_id = 0): string\n"
				"	{\n"
				"		$tag = mb_trim($tag, '/');\n",
			),
			(
								"				?: $this->create_title_from_tag(($tag ?: ((string) $this->tag)));\n",
								"				?: $this->create_title_from_tag(($tag ?: $this->tag));\n",
			),
			(
								"	function create_title_from_tag(string $tag): string\n"
				"	{\n"
				"		// The name of the page is the last part of its name: the pages\n"
				"		// of the wiki have no slash in their name.\n"
				"		$position	= mb_strrpos($tag, '/');\n"
				"\n"
				"		return $this->add_spaces_title(mb_trim(mb_substr($tag, $position === false ? 0 : $position), '/'));\n"
				"	}\n",
								"	function create_title_from_tag($tag): string\n"
				"	{\n"
				"		return $this->add_spaces_title(mb_trim(mb_substr($tag, mb_strrpos($tag, '/')), '/'));\n"
				"	}\n",
			),
		],
		'test': 'CoreTreeTest::test_title_of_page_without_a_page_of_request',
	},
	{
		'name': "the depth of the tree of the wiki is the depth of the tree of a cluster",
		'file': 'src/action/tree.php',
		'fixed': 				"		// The root of the wiki is a virtual root: the pages of the wiki\n"
				"		// are the first level of the tree. The root of a cluster is a\n"
				"		// page of the wiki: the pages below it are the first level of\n"
				"		// the tree.\n"
				"		$max_level = mb_substr_count($root, '/') + $depth - ($tag ? 0 : 1);\n",
		'broken': 				"		$max_level = mb_substr_count($root, '/') + $depth;\n",
		'test': 'CoreTreeTest::test_depth_of_tree_limits_pages',
	},
	{
		'name': "the names of the pages of the tree keep their first character",
		'file': 'src/action/tree.php',
		'fixed': 				"				// displaying only the last word of tag OR title\n"
				"				$position	= mb_strrpos($page['tag'], '/');\n"
				"				$link_text	= ($title == 0)\n"
				"					? ($position === false ? $page['tag'] : mb_substr($page['tag'], $position + 1))\n"
				"					: $page['title'];\n",
		'broken': 				"				// displaying only the last word of tag OR title\n"
				"				$link_text = ($title == 0)\n"
				"					? mb_substr($page['tag'], mb_strrpos($page['tag'], '/') + 1)\n"
				"					: $page['title'];\n",
		'test': 'CoreTreeTest::test_tree_of_wiki_holds_names_of_pages',
	},
	{
		'name': "the cluster of the parent of the page of the request is the cluster of the page",
		'file': 'src/handler/page/new.php',
		'fixed': 				"	// The cluster of the parent of the page: the pages of the wiki are\n"
				"	// the root of the wiki, they have no cluster of their own.\n"
				"	$position	= mb_strrpos((string) $this->tag, '/');\n"
				"	$cluster	= $position === false ? '' : mb_substr($this->tag, 0, $position + 1);\n"
				"\n"
				"	$prefix = match ($option)\n"
				"	{\n"
				"		1		=> $this->tag . '/',\n"
				"		2		=> $cluster,\n"
				"		default	=> '',\n"
				"	};\n",
		'broken': 				"	$prefix = match ($option)\n"
				"	{\n"
				"		1		=> $this->tag . '/',\n"
				"		2		=> mb_substr($this->tag, 0, mb_strrpos($this->tag, '/') + 1),\n"
				"		default	=> '',\n"
				"	};\n",
		'test': 'HandlerEditTest::test_new_handler_creates_page_of_root_cluster',
	},



	{
		'name': 'the core counts the comments of the author of the comment that it removes',
		'file': 'src/class/wacko.php',
		'fixed': "\t\tif ($comment_on_id)\n"
				"\t\t{\n"
				"\t\t\t// The page is a comment: the counter of the comments of the page\n"
				"\t\t\t// that it comments and the counter of the comments of its author\n"
				"\t\t\t// must know about it.\n"
				"\t\t\t$this->update_comments_count($comment_on_id, $owner_id, true);\n"
				"\t\t}\n",
		'broken': "\t\tif ($comment_on_id)\n"
				"\t\t{\n"
				"\t\t\t// The page is a comment: the counter of the comments of the page\n"
				"\t\t\t// that it comments and the counter of the comments of its author\n"
				"\t\t\t// must know about it.\n"
				"\t\t}\n",
		'test': 'CoreCounterTest::test_counter_of_comments_of_user_is_updated_when_comment_is_removed',
	},
	{
		'name': 'the core counts the pages of the owner of the page that it removes',
		'file': 'src/class/wacko.php',
		'fixed': "\t\telse\n"
				"\t\t{\n"
				"\t\t\t// The page is a page: the counter of the pages of its owner must\n"
				"\t\t\t// know about it.\n"
				"\t\t\t$this->update_pages_count($owner_id);\n"
				"\t\t}\n",
		'broken': "\t\telse\n"
				"\t\t{\n"
				"\t\t\t// The page is a page: the counter of the pages of its owner must\n"
				"\t\t\t// know about it.\n"
				"\t\t}\n",
		'test': 'CoreCounterTest::test_counter_of_pages_of_user_is_updated_when_page_is_removed',
	},
	{
		'name': 'the core counts the pages of the owner of the page that it restores',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The counters of the page and of its owner must know that the page\n"
				"\t\t// is back: the core owns the counters.\n"
				"\t\tif ($page)\n"
				"\t\t{\n"
				"\t\t\t$this->update_counters_of_page($page, (int) ($page['comment_on_id'] ?? 0));\n"
				"\t\t}\n",
		'broken': "",
		'test': 'CoreCounterTest::test_counter_of_pages_of_user_is_updated_when_page_is_restored',
	},
	{
		'name': 'the core counts the pages of the owners of the page that changes its owner',
		'file': 'src/class/wacko.php',
		'fixed': "\t\tif ((int) ($page['comment_on_id'] ?? 0))\n"
				"\t\t{\n"
				"\t\t\t// The page is a comment: the counters of the comments of the old\n"
				"\t\t\t// owner and of the new owner must know about it.\n"
				"\t\t\tif ($old_owner_id)\n"
				"\t\t\t{\n"
				"\t\t\t\t$this->update_comments_count(0, $old_owner_id);\n"
				"\t\t\t}\n\n"
				"\t\t\t$this->update_comments_count(0, $user_id);\n"
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\t// The page is a page: the counters of the pages of the old owner\n"
				"\t\t\t// and of the new owner must know about it.\n"
				"\t\t\tif ($old_owner_id)\n"
				"\t\t\t{\n"
				"\t\t\t\t$this->update_pages_count($old_owner_id);\n"
				"\t\t\t}\n\n"
				"\t\t\t$this->update_pages_count($user_id);\n"
				"\t\t}\n",
		'broken': "",
		'test': 'CoreCounterTest::test_counter_of_pages_of_old_owner_is_updated_when_owner_changes',
	},
	{
		'name': 'the core counts the pages and the versions that it destroys',
		'file': 'src/class/wacko.php',
		'fixed': "\t\tforeach ($gone as $page)\n"
				"\t\t{\n"
				"\t\t\t$this->update_counters_of_page($page, (int) ($page['comment_on_id'] ?? 0));\n"
				"\n"
				"\t\t\t// The pages that are below the page that is gone: they know that\n"
				"\t\t\t// their parent is not there any more.\n"
				"\t\t\t$this->set_page_parents((string) ($page['tag'] ?? ''));\n"
				"\t\t}\n\n"
				"\t\tforeach ($versions as $version)\n"
				"\t\t{\n"
				"\t\t\t$this->update_revisions_count(0, (int) ($version['user_id'] ?? 0));\n"
				"\t\t}\n",
		# The broken code counts no page: the counters of the users stay
		# what they were. The repair of the parents of the children (the
		# stage 17) stays where it is.
		'broken': "\t\tforeach ($gone as $page)\n"
				"\t\t{\n"
				"\n"
				"\t\t\t// The pages that are below the page that is gone: they know that\n"
				"\t\t\t// their parent is not there any more.\n"
				"\t\t\t$this->set_page_parents((string) ($page['tag'] ?? ''));\n"
				"\t\t}\n\n"
				"\t\tforeach ($versions as $version)\n"
				"\t\t{\n"
				"\t\t\t$this->update_revisions_count(0, (int) ($version['user_id'] ?? 0));\n"
				"\t\t}\n",
		'test': 'CoreCounterTest::test_counter_of_pages_of_user_is_updated_when_page_is_destroyed',
	},
	{
		'name': 'the core does not break when it destroys no page',
		'file': 'src/class/wacko.php',
		'fixed': "\t\tif (!$pages)\n"
				"\t\t{\n"
				"\t\t\treturn;\n"
				"\t\t}\n\n"
				"\t\t$rev        = array_flip($this->page_id_cache);\n"
				"\t\t$page_ids   = [];\n",
		'broken': "\t\t$rev\t= array_flip($this->page_id_cache);\n",
		'test': 'CoreCounterTest::test_core_does_not_break_when_it_destroys_no_page',
	},
	{
		'name': 'the handler of the rights does not count the pages of the owners',
		'file': 'src/handler/page/permissions.php',
		'fixed': "\t\t\t// The core changes the owner of the page and counts the pages of\n"
				"\t\t\t// the old owner and of the new owner again.\n"
				"\t\t\t$this->set_page_owner((int) $page_id, (int) $new_owner_id);\n\n",
		'broken': "\t\t\t// update user statistics\n"
				"\t\t\t$this->db->sql_query(\n"
				"\t\t\t\t'UPDATE ' . $prefix . 'user SET ' .\n"
				"\t\t\t\t\t'total_pages\t= total_pages - 1 ' .\n"
				"\t\t\t\t'WHERE user_id\t\t= ' . (int) $old_owner_id . ' ' .\n"
				"\t\t\t\t$this->db->limit());\n\n"
				"\t\t\t$this->db->sql_query(\n"
				"\t\t\t\t'UPDATE ' . $prefix . 'user SET ' .\n"
				"\t\t\t\t\t'total_pages\t= total_pages + 1 ' .\n"
				"\t\t\t\t'WHERE user_id\t\t= ' . (int) $new_owner_id . ' ' .\n"
				"\t\t\t\t$this->db->limit());\n\n"
				"\t\t\t// set new owner\n"
				"\t\t\t$this->db->sql_query(\n"
				"\t\t\t\t'UPDATE ' . $prefix . 'page SET ' .\n"
				"\t\t\t\t\t'owner_id\t\t= ' . (int) $new_owner_id . ' ' .\n"
				"\t\t\t\t'WHERE page_id\t\t= ' . (int) $page_id . ' ' .\n"
				"\t\t\t\t$this->db->limit());\n\n",
		'test': 'HandlerEditTest::test_permissions_handler_updates_counters_of_owners',
	},
	{
		'name': 'the resynchronization counts the versions of the user as the core counts them',
		'file': 'src/admin/module/maint_resync.php',
		'fixed': "\t\t\t\t\t\tFROM (SELECT r.user_id AS user_id, COUNT(r.page_id) AS n\n"
				"\t\t\t\t\t\t\tFROM ' . $prefix . 'revision AS r\n"
				"\t\t\t\t\t\t\tWHERE r.deleted <> 1\n"
				"\t\t\t\t\t\t\tGROUP BY r.user_id) AS s\n",
		'broken': "\t\t\t\t\t\tFROM (SELECT r.user_id AS user_id, COUNT(r.page_id) AS n\n"
				"\t\t\t\t\t\t\tFROM ' . $prefix . 'revision AS r\n"
				"\t\t\t\t\t\t\tWHERE r.comment_on_id = 0\n"
				"\t\t\t\t\t\t\tGROUP BY r.user_id) AS s\n",
		'test': 'AdminMaintenanceTest::test_resynchronization_sets_counters_of_users_to_numbers_of_core',
	},
	{
		'name': 'the resynchronization does not count the files and the versions that are gone',
		'file': 'src/admin/module/maint_resync.php',
		'fixed': "\t\t\t\t\t\t\tWHERE f.page_id <> 0\n"
				"\t\t\t\t\t\t\tAND f.deleted <> 1\n",
		'broken': "\t\t\t\t\t\t\tWHERE f.page_id <> 0\n",
		'test': 'AdminMaintenanceTest::test_resynchronization_sets_counters_of_pages_to_numbers_of_core',
	},
	{
		'name': 'the core forgets the name of the page that it has changed',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The name of the page is not known any more: the core must not\n\t\t// serve the name of a page that it has changed.\n\t\t$cached_tag = $this->page_tag_cache[$page_id] ?? '';\n\n\t\tunset($this->page_tag_cache[$page_id]);\n\n\t\tif ($tag === '')\n\t\t{\n\t\t\t$tag = $cached_tag;\n\t\t}\n\n\t\tif ($tag !== '')\n\t\t{\n\t\t\tunset($this->page_id_cache[$tag]);\n\t\t}\n",
		'broken': "\t\tif ($tag !== '')\n\t\t{\n\t\t\tunset($this->page_id_cache[$tag]);\n\t\t}\n",
		'test': 'CoreCacheTest::test_core_forgets_name_of_page_that_it_has_removed',
	},
	{
		'name': 'the core forgets the page that was wanted under the new name of the page',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t// The page that was wanted under its new name is there now: the\n\t\t\t// core must not remember that the page did not exist.\n\t\t\t$this->clear_cache_wanted_page($new_tag);\n\t\t\t$this->clear_cache_wanted_page('', (int) $page_id);\n\n",
		'broken': '',
		'test': 'CoreCacheTest::test_core_forgets_page_that_was_wanted_under_new_name',
	},
	{
		'name': 'the core invalidates the published cache of the page that it has renamed',
		'file': 'src/class/wacko.php',
		'fixed': '\t\t\t// The published cache of the old and of the new name of the page\n\t\t\t// is stale.\n\t\t\t$this->invalidate_published_cache($tag);\n\t\t\t$this->invalidate_published_cache($new_tag);\n',
		'broken': '',
		'test': 'CoreCacheTest::test_cache_of_web_server_is_invalidated_when_page_is_renamed',
	},
	{
		'name': 'the core invalidates the published cache of the page that it has removed',
		'file': 'src/class/wacko.php',
		'fixed': '\t\t$this->invalidate_published_cache($published_tag);\n\n',
		'broken': '',
		'test': 'CoreCacheTest::test_cache_of_web_server_is_invalidated_when_page_is_removed',
	},
	{
		'name': 'the core invalidates the published cache of the page that it has restored',
		'file': 'src/class/wacko.php',
		'fixed': '\t\t// The published cache of the page is stale.\n\t\t$this->invalidate_published_cache($tag);\n',
		'broken': '',
		'test': 'CoreCacheTest::test_cache_of_web_server_is_invalidated_when_page_is_restored',
	},
	{
		'name': 'the core forgets the owner of the page whose owner has changed',
		'file': 'src/class/wacko.php',
		'fixed': '\t\t// The owner of the page has changed: the core must not serve the old\n\t\t// owner of the page any more.\n\t\tunset($this->owner_id_cache[$page_id]);\n',
		'broken': '',
		'test': 'CoreCacheTest::test_core_forgets_owner_of_page_whose_owner_has_changed',
	},
	{
		'name': 'the core publishes the validator of the page through the response layer',
		'file': 'src/class/wacko.php',
		'fixed': '\t\t$this->http->last_modified($timestamp);\n\n',
		'broken': '',
		'test': 'CoreCacheTest::test_core_publishes_validator_of_page_through_response_layer',
	},
	{
		'name': 'the time of the page is the time of the wiki',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t$timestamp = $this->sql2time($this->page['modified']) + 120;\n",
		'broken': "\t\t$timestamp = strtotime($this->page['modified']) + 120;\n",
		'test': 'CoreCacheTest::test_validator_of_page_is_time_of_page_in_timezone_of_wiki',
	},
	{
		'name': 'the core does not write the header of the validator itself',
		'file': 'src/class/wacko.php',
		'fixed': '\t\tif (!$user)\n\t\t{\n\t\t\t// The visitor that is not logged in gets the validator of the page:\n\t\t\t// the answer of the server may come from the cache of the browser.\n\t\t\t$this->publish_page_validator();\n\t\t}\n',
		'broken': "\t\tif (!$user && isset($this->page['modified']))\n\t\t{\n\t\t\theader('Last-Modified: ' . Ut::http_date(strtotime($this->page['modified']) + 120));\n\t\t}\n",
		'test': 'CoreCacheTest::test_core_does_not_write_headers_of_answer_itself',
	},
	{
		'name': 'the page that was removed and is saved again comes back',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t// The page was removed and is saved again: the page comes back.\n\t\t\tif (!empty($old_page['deleted']))\n\t\t\t{\n\t\t\t\t$this->restore_page((int) $page_id);\n\t\t\t}\n\n",
		'broken': '',
		'test': 'CoreCacheTest::test_core_creates_page_when_name_was_used_before',
	},
	{
		'name': 'the core does not stop the expansion of an alias that holds itself',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// the group holds itself: the core keeps the name of the group\n"
				"\t\tif (isset($seen[$name]))\n"
				"\t\t{\n"
				"\t\t\treturn $line;\n"
				"\t\t}\n",
		'broken': '',
		'test': 'CoreAliasTest::test_core_does_not_expand_an_alias_that_holds_itself',
	},
	{
		'name': 'the core does not tell the visitor on which page of the comments the comment is',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t$parent_tag = $this->get_page_tag((int) $p['comment_on_id']);\n"
				"\n"
				"\t\t\tif ($parent_tag)\n"
				"\t\t\t{\n"
				"\t\t\t\t$comment_page = $this->get_comment_page((int) $p['comment_on_id'], (string) $p['created'], (int) $p['page_id']);\n"
				"\n"
				"\t\t\t\t$this->http->redirect(\n"
				"\t\t\t\t\t$this->href('', $parent_tag, ['show_comments' => 1, 'p' => $comment_page], false, (string) $p['tag'])\n"
				"\t\t\t\t);\n"
				"\t\t\t}\n"
				"\t\t\telse\n"
				"\t\t\t{\n"
				"\t\t\t\t// The page that the comment comments is gone: the visitor must\n"
				"\t\t\t\t// not be sent back to the comment.\n"
				"\t\t\t\t$this->show_must_go_on();\n"
				"\t\t\t}\n",
		'broken': "\t\t\t// show main page for comment\n"
				"\t\t\t$this->http->redirect($this->href('', $this->get_page_tag($p['comment_on_id']), ['show_comments' => 1], false, $p['tag']));\n",
		'test': 'CoreRedirectTest::test_visitor_sees_comment_that_visitor_asked_for',
	},
	{
		'name': 'the core changes the name of the page twice',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t$this->sess->sticky_goback = (string) $this->tag;\n",
		'broken': "\t\t\t$this->sess->sticky_goback = $this->underscore_url($this->tag);\n",
		'test': 'CoreRedirectTest::test_name_of_page_is_not_changed_twice',
	},
	{
		'name': 'the handler of the restore passes the parameters of the address',
		'file': 'src/handler/page/restore.php',
		'fixed': "$param = [];\n",
		'broken': "$param = null;\n",
		'test': 'HandlerEditTest::test_restore_handler_of_a_user_that_is_no_admin_keeps_page_deleted',
	},
	{
		'name': 'the core does not warn when it asks for the id of the page of the request outside of a page request',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t// The core is asked for the id of the page of the request outside\n"
				"\t\t\t// of a page request as well (the menu of the wiki, the actions):\n"
				"\t\t\t// there is no page of the request then.\n"
				"\t\t\treturn (int) ($this->page['page_id'] ?? 0);",
		'broken': "\t\t\treturn (int) $this->page['page_id'];",
		'test': 'CoreLinkTest::test_link_to_a_file_outside_of_a_page_of_request_does_not_warn',
	},
	{
		'name': 'the core does not warn when it unwraps the link to the page of the request outside of a page request',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t// The core is asked for a link outside of a page request as well:\n"
				"\t\t\t// there is no context of the page then.\n"
				"\t\t\treturn $this->context[$this->current_context] ?? '';",
		'broken': "\t\t\treturn $this->context[$this->current_context];",
		'test': 'CoreLinkTest::test_link_to_page_of_request_outside_of_a_context_does_not_warn',
	},
	{
		'name': 'the core does not warn when it unwraps the link to a child of the page outside of a page request',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t$root\t\t= $this->context[$this->current_context] ?? '';\n"
				"\t\t\t$new_tag\t= $matches[1];",
		'broken': "\t\t\t$root\t\t= $this->context[$this->current_context];\n"
				"\t\t\t$new_tag\t= $matches[1];",
		'test': 'CoreLinkTest::test_link_to_a_child_of_page_outside_of_a_context_does_not_warn',
	},
	{
		'name': 'the core resolves the relative link to the root of the wiki',
		'file': 'src/class/wacko.php',
		'fixed': "\t\tif (preg_match('/^\\.\\/(.*)$/u', $tag, $matches))\t\t\t// './tag'\n"
				"\t\t{\n"
				"\t\t\t$root\t\t= '';\n"
				"\t\t\t$new_tag\t= $matches[1];\n"
				"\t\t}",
		'broken': "\t\tif (preg_match('/^\\.\\/(.*)$/u', $tag, $matches))\t\t\t// './tag'\n"
				"\t\t{\n"
				"\t\t\t$root\t\t= '';\n"
				"\t\t}",
		'test': 'CoreUrlTest::test_name_of_a_relative_link_to_root_of_wiki_is_resolved',
	},
	{
		'name': 'the link to the file of another page does not read the page of the request blindly',
		'file': 'src/class/wacko.php',
		'fixed': "|| ($file_data['file_id'] && (($this->page['owner_id'] ?? 0) == $this->get_user_id()))",
		'broken': "|| ($file_data['file_id'] && ($this->page['owner_id'] == $this->get_user_id()))",
		'test': 'CoreLinkTest::test_link_to_a_file_of_another_page_outside_of_a_page_of_request_does_not_warn',
	},
	{
		'name': 'the link to a user without a name does not warn',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t// user link -> user:UserName\n"
				"\t\t\t$parts\t= explode('/', $matches[2] ?? '');",
		'broken': "\t\t\t// user link -> user:UserName\n"
				"\t\t\t$parts\t= explode('/', $matches[2]);",
		'test': 'CoreLinkTest::test_link_to_a_user_without_a_name_does_not_warn',
	},
	{
		'name': 'the link to a group without a name does not warn',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t// group link -> group:UserGroup\n"
				"\t\t\t$parts\t= explode('/', $matches[2] ?? '');",
		'broken': "\t\t\t// group link -> group:UserGroup\n"
				"\t\t\t$parts\t= explode('/', $matches[2]);",
		'test': 'CoreLinkTest::test_link_to_a_group_without_a_name_does_not_warn',
	},
	{
		'name': 'the link to a global file in the panel of the administration does not read a context that is not there',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t\t// prevents that tag is set as 'admin.php' in href()\n"
				"\t\t\t\t$page_tag\t= $this->db->ap_mode ? ($this->context[$this->current_context] ?? '') : '';",
		'broken': "\t\t\t\t$page_tag\t= $this->db->ap_mode ? $this->context[$this->current_context] : ''; // prevents that tag is set as 'admin.php' in href()",
		'test': 'CoreLinkTest::test_link_to_a_global_file_in_admin_panel_without_a_context_does_not_warn',
	},
	{
		'name': 'the address of a page does not warn outside of a page request',
		'file': 'src/class/wacko.php',
		'pairs': [
			(
				"\t\t\t// The core may work outside of a page request: there is no page\n"
				"\t\t\t// of the request then.\n"
				"\t\t\t$tag = (string) $this->tag;",
				"\t\t\t$tag = $this->tag;",
			),
			(
				"\t\t// The core may work outside of a page request: there is no name of\n"
				"\t\t// the page then.\n"
				"\t\t$tag = (string) $tag;\n\n",
				"",
			),
		],
		'test': 'CoreUrlTest::test_address_without_a_name_does_not_warn',
	},
	{
		'name': 'the numbers of the links are not there when the visitor does not want them',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// the visitor does not want the numbers of the links\n"
				"\t\treturn null;\n"
				"\t}",
		'broken': "\t}",
		'test': 'CoreLinkTest::test_link_is_not_numbered_when_visitor_does_not_want_numbers',
	},
	{
		'name': 'the address of an unknown wiki is empty',
		'file': 'src/class/wacko.php',
		'fixed': "\n\t\t// the wiki of the interwiki is not known\n"
				"\t\treturn null;\n"
				"\t}",
		'broken': "\n\t}",
		'test': 'CoreUrlTest::test_address_of_an_unknown_wiki_is_empty',
	},
	{
		'name': 'the name of the page of a link to a handler has no leading slash',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t\t// the name of a page of the wiki never starts with a slash\n"
				"\t\t\t\t'tag'     => trim($m[1] ?? '', '/'),\n"
				"\t\t\t\t'handler' => $m[2] ?? null,\n"
				"\t\t\t\t'extra'   => trim($m[3] ?? '', '/')",
		'broken': "\t\t\t\t'tag'     => rtrim($m[1] ?? '', '/'),\n"
				"\t\t\t\t'handler' => $m[2] ?? null,\n"
				"\t\t\t\t'extra'   => $m[3] ?? ''",
		'test': 'CoreUrlTest::test_handler_of_name_of_a_page_is_found',
	},
	{
		'name': 'the links of a page that was not saved are not forgotten',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The body of the page was not rendered: the core does not know the\n"
				"\t\t// links of the page and must not forget the links that it knows.\n"
				"\t\tif ($body_r === null)\n"
				"\t\t{\n"
				"\t\t\treturn;\n"
				"\t\t}\n\n",
		'broken': "",
		'test': 'CoreLinkTrackingTest::test_links_of_page_are_not_forgotten_when_body_was_not_rendered',
	},
	{
		'name': 'the links of a page follow the page that has been renamed',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t// The links that point to the page must know the new name of the\n"
				"\t\t\t// page: the pages that link to the page are the referrers of the\n"
				"\t\t\t// page. The links that were written while the page did not exist\n"
				"\t\t\t// hold its old name only.\n"
				"\t\t\t$this->db->sql_query(\n"
				"\t\t\t\t'UPDATE ' . $this->prefix . 'page_link SET ' .\n"
				"\t\t\t\t\t'to_tag\t\t= ' . $this->db->q($new_tag) . ' ' .\n"
				"\t\t\t\t'WHERE to_page_id = ' . (int) $page_id . ' ' .\n"
				"\t\t\t\t\t'OR to_tag = ' . $this->db->q($tag)\n"
				"\t\t\t);\n",
		'broken': "",
		'test': 'CoreLinkTrackingTest::test_referrers_of_renamed_page_are_found',
	},
	{
		'name': 'the links of a page follow the page that has been created',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t// The links that point to the name of the page lead to the page\n"
				"\t\t\t// now: the core owns the tables of the links and must know the id\n"
				"\t\t\t// of the page that they point to.\n"
				"\t\t\t$this->db->sql_query(\n"
				"\t\t\t\t'UPDATE ' . $this->prefix . 'page_link SET ' .\n"
				"\t\t\t\t\t'to_page_id\t= ' . (int) $page_id . ' ' .\n"
				"\t\t\t\t'WHERE to_page_id = 0 ' .\n"
				"\t\t\t\t\t'AND to_tag\t\t= ' . $this->db->q($tag)\n"
				"\t\t\t);\n",
		'broken': "",
		'test': 'CoreLinkTrackingTest::test_link_of_a_page_that_is_created_later_is_found',
	},
	{
		'name': 'the watch of a user needs the right to read of that user',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t$user_name = $this->get_user_name_by_id($user_id);\n\n"
				"\t\tif (!$user_name)\n"
				"\t\t{\n"
				"\t\t\treturn;\n"
				"\t\t}\n\n"
				"\t\tif ($this->has_access('read', $page_id, $user_name))\n",
		'broken': "\t\tif ($this->has_access('read', $page_id))\n",
		'test': 'CoreNotifyTest::test_a_user_may_not_watch_a_page_that_they_may_not_read',
	},
	{
		'name': 'the rights of another user are the rights of that user',
		'file': 'src/class/wacko.php',
		'fixed': "\t\tif (!in_array($user_name, ['', GUEST])\n"
				"\t\t\t&& ($this->is_admin_by_name($user_name)\n"
				"\t\t\t\t|| (!$new_tag && $this->is_owner_by_name($page_id, $user_name))))\n",
		'broken': "\t\tif (!in_array($user_name, ['', GUEST])\n"
				"\t\t\t&& ($this->is_admin() || (!$new_tag && $this->is_owner($page_id))))\n",
		'test': 'CoreNotifyTest::test_watcher_is_not_notified_when_visitor_is_an_administrator',
	},
	{
		'name': 'the pending notification belongs to the watch of the page that has changed',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t\t\t\t$this->set_watch_pending($user['user_id'], $object_id);\n",
		'broken': "\t\t\t\t\t\t$this->set_watch_pending($user['user_id'], $comment_on_id);\n",
		'test': 'CoreNotifyTest::test_watcher_is_not_notified_twice_while_notification_is_pending',
	},
	{
		'name': 'the link of the comment in the notification is a link',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t\t\t\t\t$this->href('', $this->get_page_tag($comment_on_id), [], false, '', true, true, true) . \"\\n\\n\" .\n",
		'broken': "\t\t\t\t\t\t\t$this->href('', $this->get_page_tag($comment_on_id), null, null, null, null, true, true) . \"\\n\\n\" .\n",
		'test': 'CoreNotifyTest::test_watcher_is_notified_about_comment_of_page',
	},
	{
		'name': 'the review reads the page of the call, not the page of the request',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The page that is reviewed is the page of the call, not the page of\n"
				"\t\t// the request.\n"
				"\t\t$page = $this->load_page('', $page_id, null, LOAD_CACHE, LOAD_META);\n\n"
				"\t\tif (!$page)\n"
				"\t\t{\n"
				"\t\t\treturn false;\n"
				"\t\t}\n\n"
				"\t\t$reviewed = !$page['reviewed'];\n",
		'broken': "\t\t$reviewed = !$this->page['reviewed'];\n",
		'test': 'CoreNotifyTest::test_review_of_page_is_set',
	},
	{
		'name': 'the wiki does not send a mail when the mail of the wiki is off',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The wiki does not send a mail when the mail of the wiki is off.\n"
				"\t\tif (!$this->db->enable_email)\n"
				"\t\t{\n"
				"\t\t\treturn;\n"
				"\t\t}\n\n",
		'broken': "",
		'test': 'CoreNotifyTest::test_wiki_does_not_send_a_mail_when_mail_of_wiki_is_off',
	},
	{
		'name': 'the right to create a page comes from the cluster of its name',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t|| (!$page_id && $this->has_access('create', '', $user_name, true, $tag))\n",
		'broken': "\t\t\t|| (!$page_id && $this->has_access('create', '', $user_name, '', $tag))\n",
		'test': 'CorePageTest::test_page_is_not_saved_when_visitor_may_not_create_it_in_cluster_of_its_name',
	},
	{
		'name': 'the core writes the page that it is asked to write, not the page of the request',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t$can_write\t= ($page_id && $this->has_access('write', $page_id))\n",
		'broken': "\t\t$can_write\t= ($this->page && $this->has_access('write', $page_id))\n",
		'test': 'CorePageTest::test_page_is_not_saved_when_visitor_may_not_create_it_in_cluster_of_its_name',
	},
	{
		'name': 'a comment is never more readable than the page it comments',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// A comment is never more readable than the page it comments: the\n"
				"\t\t// rights of a comment are a copy of the rights of the page at the\n"
				"\t\t// time the comment was written. A page that is made private takes\n"
				"\t\t// its comments with it.\n"
				"\t\tif ($follow_comments && $privilege == 'read' && $page_id && !$new_tag)\n"
				"\t\t{\n"
				"\t\t\t$comment_on_id = $this->get_parent_of_comment($page_id);\n\n"
				"\t\t\tif ($comment_on_id && !$this->has_access('read', $comment_on_id, $user_name, $use_parent, '', false))\n"
				"\t\t\t{\n"
				"\t\t\t\treturn false;\n"
				"\t\t\t}\n"
				"\t\t}\n\n",
		'broken': "",
		'test': 'CoreCommentTest::test_comment_is_not_more_readable_than_page_it_comments',
	},
	#
	# The slice 12m: the language, the menus, the referrers, the forms, the
	# thumbnails, the maintenance and the notifications of the core.
	#
	{
		'name': 'the trail of the visitor holds the page that they visit',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t\t$trail[]\t\t\t\t\t= [$page_id, $this->page['tag'], $this->page['title']];\n",
		'broken': "\t\t\t\t$trail[-1]\t\t\t\t\t= [$page_id, $this->page['tag'], $this->page['title']];\n",
		'test': 'CoreMenuTest::test_trail_of_visitor_holds_pages_that_they_visit',
	},
	{
		'name': 'the trail of the visitor is built when it is empty',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t\t// this is about navigation, remove double entries\n\t\t\t\t$trail = [];\n\n",
		'broken': "\t\t\t\t// this is about navigation, remove double entries\n",
		'test': 'CoreMenuTest::test_trail_of_visitor_is_built_when_it_is_empty',
	},
	{
		'name': 'the trail of a visitor that has visited nothing is empty',
		'file': 'src/class/wacko.php',
		'pairs': [
			(
				"\t\t// The visitor has not visited a page yet: the trail is empty, not\n"
				"\t\t// missing.\n"
				"\t\treturn '';\n"
				"\t}",
				"\t}",
			),
			(
				"\t\t\t// The page of the request is the last page of the trail: the\n"
				"\t\t\t// core may answer without a page of the request.\n"
				"\t\t\t$page_id\t= (int) ($this->page['page_id'] ?? 0);\n",
				"",
			),
			(
				"\t\t\t\t\t\t&& (\t$page_id != $link[0]\n\t\t\t\t\t\t\t|| $this->method != 'show'))\n",
				"\t\t\t\t\t\t&& (\t$this->page['page_id'] != $link[0]\n\t\t\t\t\t\t\t|| $this->method != 'show'))\n",
			),
		],
		'test': 'CoreMenuTest::test_trail_of_a_visitor_that_has_visited_nothing_is_empty',
	},
	{
		'name': 'the trail of the visitor does not need a page of the request',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The trail of the visitor is the trail of the page of the request:\n"
				"\t\t// the core has no trail without a page.\n"
				"\t\tif (!$size || !isset($this->page['page_id']))\n"
				"\t\t{\n"
				"\t\t\treturn;\n"
				"\t\t}\n\n",
		'broken': "",
		'test': 'CoreMenuTest::test_trail_of_a_visitor_that_has_visited_nothing_is_empty',
	},
	{
		'name': 'the list of the ids of the wiki is never empty',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The list of the ids is never empty: a query with an empty list\n"
				"\t\t// (\"IN ()\") is a syntax error in MySQL, the request of the wiki\n"
				"\t\t// would end with the error of the database. The id 0 does not\n"
				"\t\t// exist, the list of no id matches no row and excludes no row.\n"
				"\t\tif (!$ids_string)\n"
				"\t\t{\n"
				"\t\t\treturn '0';\n"
				"\t\t}\n\n",
		'broken': "",
		'test': 'CoreReferrerTest::test_list_of_ids_of_wiki_is_never_empty',
	},
	{
		'name': 'the select of the license has the name that the caller asks for',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t$out .= '<select id=\"' . $name . '\" name=\"' . $name . '\">' . \"\\n\";\n",
		'broken': "\t\t$out .= '<select id=\"license\" name=\"license\">' . \"\\n\";\n",
		'test': 'CoreFormTest::test_select_of_license_of_wiki_has_name_that_caller_asks_for',
	},
	{
		'name': 'the form of the file asks for the field of the license of the template',
		'file': 'src/handler/page/filemeta.php',
		'fixed': "\t\t\t$tpl->license\t= $this->show_select_license('license', $file_license, false);\n",
		'broken': "\t\t\t$tpl->license\t= $this->show_select_license('file_license', $file_license, false);\n",
		'test': 'HandlerFileTest::test_file_meta_handler_shows_form_of_properties',
	},
	{
		'name': 'the height of the thumbnail is a whole number',
		'file': 'src/class/wacko.php',
		'fixed': "\t\treturn [\n\t\t\tintval(ceil($new_width)),\n\t\t\t$max_height\n\t\t];",
		'broken': "\t\treturn [\n\t\t\tceil($new_width),\n\t\t\tceil($max_height)\n\t\t];",
		'test': 'CoreThumbnailTest::test_height_of_thumbnail_is_calculated',
	},
	{
		'name': 'the size of the picture is a whole number',
		'file': 'src/class/wacko.php',
		'pairs': [
			(
				"\t\t\t$width\t= intval(round(($max_height * $width) / $height));\n"
				"\t\t\t$height\t= $max_height;",
				"\t\t\t$width\t= round(($max_height * $width) / $height);\n"
				"\t\t\t$height\t= $max_height;",
			),
			(
				"\t\t\t$height\t= intval(round(($max_width * $height) / $width));\n"
				"\t\t\t$width\t= $max_width;",
				"\t\t\t$height\t= round(($max_width * $height) / $width);\n"
				"\t\t\t$width\t= $max_width;",
			),
		],
		'test': 'CoreThumbnailTest::test_size_of_picture_is_calculated_from_width',
	},
	{
		'name': 'the private message of the wiki has the address of the answer',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t\t\t\t\t['profile'\t=> $this->get_user_name(),\n\t\t\t\t\t\t\t'ref'\t\t=> Ut::http64_encode(gzdeflate($msg_id . '@@' . $subject, 9)),\n\t\t\t\t\t\t\t'#'\t\t\t=> 'contacts'],\n\t\t\t\t\t\t\tfalse, '', false, true, true)) . \"\\n\\n\";\n",
		'broken': "\t\t\t\t\t\t\t['profile'\t=> $this->get_user_name(),\n\t\t\t\t\t\t\t'ref'\t\t=> Ut::http64_encode(gzdeflate($msg_id . '@@' . $subject, 9)),\n\t\t\t\t\t\t\t'#'\t\t\t=> 'contacts'],\n\t\t\t\t\t\t\tnull, null, null, true, true)) . \"\\n\\n\";\n",
		'test': 'CoreNotifyTest::test_receiver_of_private_message_is_notified',
	},
	{
		'name': 'the copy of the private message of the wiki has the address of the answer',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t\t\t\t\t['profile'\t=> $to['user_name'],\n\t\t\t\t\t\t\t'ref'\t\t=> Ut::http64_encode(gzdeflate($msg_id . '@@' . $subject, 9)),\n\t\t\t\t\t\t\t'#'\t\t\t=> 'contacts'],\n\t\t\t\t\t\t\tfalse, '', false, true, true)) . \"\\n\\n\";\n",
		'broken': "\t\t\t\t\t\t\t['profile'\t=> $to['user_name'],\n\t\t\t\t\t\t\t'ref'\t\t=> Ut::http64_encode(gzdeflate($msg_id . '@@' . $subject, 9)),\n\t\t\t\t\t\t\t'#'\t\t\t=> 'contacts'],\n\t\t\t\t\t\t\tnull, null, null, true, true)) . \"\\n\\n\";\n",
		'test': 'CoreNotifyTest::test_sender_of_private_message_gets_a_copy',
	},
	{
		'name': 'the message of the system does not end the request when the audience is unknown',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t\t// The audience of the message is not known: the message is\n"
				"\t\t\t\t// shown to everybody, the request of the wiki must not end\n"
				"\t\t\t\t// with the error of the language of the wiki.\n"
				"\t\t\t\tdefault => true,\n",
		'broken': "",
		'test': 'CoreMessageTest::test_message_of_system_is_not_known_when_audience_is_unknown',
	},
	{
		'name': 'the access mode of a private page is private',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The names of the users are not case-sensitive: the list of the\n"
				"\t\t// rights of a page holds the names as they were written, the\n"
				"\t\t// rights of a visitor are the rights of their name.\n"
				"\t\t$acl_lower\t\t= array_map('mb_strtolower', $acl);\n\n"
				"\t\t$is_personal\t= $user_name !== ''\n"
				"\t\t\t&& count($acl) === 1\n"
				"\t\t\t&& in_array(mb_strtolower($user_name), $acl_lower);",
		'broken': "\t\t$is_personal\t= $user_name !== ''\n"
				"\t\t\t&& count($acl) === 1\n"
				"\t\t\t&& in_array(mb_strtolower($user_name), $acl);",
		'test': 'CoreMessageTest::test_access_mode_of_a_private_page_is_private',
	},
	{
		'name': 'the list of the rights of a page holds the name of the visitor once',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t\t// The names of the users are not case-sensitive: the list\n"
				"\t\t\t\t// of the rights of a page must not hold the name of the\n"
				"\t\t\t\t// visitor twice.\n"
				"\t\t\t\t$names = array_map('mb_strtolower', $acl);\n\n"
				"\t\t\t\tif (!in_array($user_name, $names))\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t$this->acl['list']\t.= (!empty($this->acl['list']) ? \"\\n\" : '') . $user_name;\n"
				"\t\t\t\t}\n",
		'broken': "\t\t\t\t$this->acl['list']\t.= (!empty($this->acl['list']) ? \"\\n\" : '') . $user_name;\n",
		'test': 'CoreMessageTest::test_access_mode_of_a_private_page_is_private',
	},
	{
		'name': 'the seed of the wiki is the key of the codes of the wiki',
		'file': 'tests/unit/support/FixtureDatabase.php',
		'fixed': "\t\t// The production hashes the seed of the wiki when it reads the\n"
				"\t\t// configuration of the wiki (src/class/settings.php): the hash is\n"
				"\t\t// the key of the codes of the wiki (the confirmation of an address,\n"
				"\t\t// the renewal of a password).\n"
				"\t\t$this->config['system_seed_hash'] = hash('sha1', (string) ($this->config['system_seed'] ?? ''));\n\n",
		'broken': "",
		'test': 'CoreNotifyTest::test_address_of_visitor_is_confirmed',
	},
	{
		'name': "the section that the body does not have is nothing",
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The body does not have the section that the caller asks for: the\n\t\t// core must not build a section that does not exist. The caller\n\t\t// (the handler of the edit) reads the level of the section, it would\n\t\t// read a field that is not there.\n\t\tif (!isset($p[$section_id]))\n\t\t{\n\t\t\treturn null;\n\t\t}\n",
		'broken': "",
		'test': "CoreFormatTest::test_section_that_does_not_exist_is_nothing",
	},
	{
		'name': "the section that the body does not have is not replaced",
		'file': 'src/class/wacko.php',
		'fixed': "\t\t$sections = $this->extract_sections(\n\t\t\t$body,\n\t\t\t$section_id,\n\t\t\t'replace',\n\t\t\t$new_section);\n\n\t\tif ($sections === null)\n\t\t{\n\t\t\t// The body does not have the section: the body stays as it is.\n\t\t\treturn $body;\n\t\t}\n\n\t\treturn $this->merge_sections($sections);\n",
		'broken': "\t\treturn $this->merge_sections(\n\t\t\t$this->extract_sections(\n\t\t\t\t$body,\n\t\t\t\t$section_id,\n\t\t\t\t'replace',\n\t\t\t\t$new_section)\n\t\t\t);\n",
		'test': "CoreFormatTest::test_section_that_does_not_exist_is_not_replaced",
	},
	{
		'name': "the table of the contents of the page that does not exist is empty",
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t// The page of the table of the contents does not exist: the table\n\t\t\t// is empty. The core must not read the page that is not there.\n\t\t\t$this->tocs[$tag] = [];\n\n\t\t\treturn [];\n",
		'broken': "",
		'test': "CoreTocTest::test_table_of_page_that_does_not_exist_is_empty",
	},
	{
		'name': "the table of the contents is built outside of a page of the request",
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t// The core may build the table of the contents outside of a page\n\t\t\t// of the request: there is no name of the page then.\n\t\t\t$_link = (($this->page['tag'] ?? '') != $page['tag']) ? $this->href('', $page['tag']) : '';\n",
		'broken': "\t\t\t$_link = ($this->page['tag'] != $page['tag']) ? $this->href('', $page['tag']) : '';\n",
		'test': "CoreTocTest::test_table_of_page_is_built_outside_of_a_page_of_request",
	},
	{
		'name': "the table of the contents may be missing",
		'file': 'src/class/wacko.php',
		'fixed': "\t\tforeach ((array) $this->post_wacko_toc as $v)\n",
		'broken': "\t\tforeach ($this->post_wacko_toc as $v)\n",
		'test': "CoreTocTest::test_body_is_not_changed_when_table_is_not_there",
	},
	{
		'name': "the style of the paragraphs that the wiki does not know is the style of the wiki",
		'file': 'src/class/wacko.php',
		'fixed': "\t\t$style_name = (string) ($this->post_wacko_action['p'] ?? 'before');\n\n\t\tif (!isset($this->paragrafica_styles[$style_name]))\n\t\t{\n\t\t\t// The style of the paragraphs is the one of the wiki: the visitor\n\t\t\t// must not be able to break the page with a style that the wiki\n\t\t\t// does not know.\n\t\t\t$style_name\t= 'before';\n\n\t\t\tif (is_array($this->post_wacko_action))\n\t\t\t{\n\t\t\t\t$this->post_wacko_action['p'] = $style_name;\n\t\t\t}\n\t\t}\n\n\t\t$style = $this->paragrafica_styles[$style_name];\n",
		'broken': "\t\tif (!($style = $this->paragrafica_styles[$this->post_wacko_action['p']]))\n\t\t{\n\t\t\t$this->post_wacko_action['p'] = 'before';\n\t\t\t$style = $this->paragrafica_styles['before'];\n\t\t}\n",
		'test': "CoreTocTest::test_style_of_paragraphs_that_wiki_does_not_know_is_style_of_wiki",
	},
	{
		'name': "the paragraph that the table of the contents does not know has no number",
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The paragraph that the table of the contents does not know has no\n\t\t// number: the core must not end the request with an error.\n\t\t$number\t= $this->post_wacko_toc_hash[$matches[2]][66] ?? null;\n\n\t\t$link\t= '<a href=\"#' . $matches[2] . '\">' .\n\t\t\t\t\t($number === null\n\t\t\t\t\t\t? ''\n\t\t\t\t\t\t: mb_str_pad(Ut::text($number), $len, '0', STR_PAD_LEFT)\n\t\t\t\t\t) .\n\t\t\t\t  '</a>';\n",
		'broken': "\t\t$link\t= '<a href=\"#' . $matches[2] . '\">' .\n\t\t\t\t\tmb_str_pad(Ut::text($this->post_wacko_toc_hash[$matches[2]][66]), $len, '0', STR_PAD_LEFT) .\n\t\t\t\t  '</a>';\n",
		'test': "CoreTocTest::test_paragraph_that_table_does_not_know_has_no_number",
	},
	{
		'name': "the domain of the address that the wiki does not check has no answer",
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The wiki names no domain: the domain of the address was not\n\t\t// checked, the core has no answer.\n\t\treturn null;\n",
		'broken': "",
		'test': "CoreAccountTest::test_address_without_domains_is_not_checked",
	},
	{
		'name': "the visitor that is not logged in is nobody",
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\tif (!($this->auth_user = $this->get_user() ?: false))\n",
		'broken': "\t\t\tif (!($this->auth_user = $this->get_user()))\n",
		'test': "CoreAccountTest::test_guest_is_not_authenticated",
	},
	{
		'name': "the row of the user without the setting of the session does not warn the wiki",
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The row of the user may not hold the setting of the session (the\n\t\t// wiki reads it with a join that may find nothing): the core must\n\t\t// not warn about a key that is not there.\n\t\t$session_days\t= (($user['session_length'] ?? 0) > 0) ? $user['session_length'] : $this->db->session_length;\n",
		'broken': "\t\t$session_days\t= ($user['session_length'] > 0) ? $user['session_length'] : $this->db->session_length;\n",
		'test': "CoreAccountTest::test_token_is_created",
	},
	{
		'name': "the settings of the guest are read without a warning",
		'file': 'src/class/wacko.php',
		# Nobody is logged in: the session holds no profile of a visitor. The
		# core reads the profile of the visitor without a warning then, the
		# guest of the wiki has no settings of their own.
		'fixed': "\t\t$profile = $guest ? ($this->sess->guest_profile ?? null) : ($this->sess->user_profile ?? null);\n",
		'broken': "\t\t$profile = $guest ? $this->sess->guest_profile : $this->sess->user_profile;\n",
		'test': "CoreAccountTest::test_settings_of_guest_are_nothing",
	},
	{
		'name': "the response layer invalidates the whole cache of the pages",
		'file': 'src/class/http.php',
		# The look of the wiki is in every answer of the cache of the web
		# server: the files of that cache are touched with a time in the past,
		# the server of the wiki does not serve them any more.
		'fixed': "\tpublic function invalidate_all(): int\n\t{\n\t\t$n = 0;\n\n\t\tif ($this->db->cache)\n\t\t{\n\t\t\t$past = time() - $this->db->cache_ttl - 1;\n\n\t\t\tforeach (Ut::file_glob(CACHE_PAGE_DIR, '*') as $file)\n\t\t\t{\n\t\t\t\tif (@touch($file, $past))\n\t\t\t\t{\n\t\t\t\t\t++$n;\n\t\t\t\t}\n\t\t\t}\n\t\t}\n\n\t\treturn $n;\n\t}\n",
		'broken': "\tpublic function invalidate_all(): int\n\t{\n\t\treturn 0;\n\t}\n",
		'test': "HttpTest::test_whole_cache_of_pages_is_invalidated",
	},
	{
		'name': "the core invalidates the whole cache of the web server",
		'file': 'src/class/wacko.php',
		# The look of the wiki (the theme, the color scheme, the panels of
		# the sticky rail) is in every answer of the cache of the web server:
		# the core invalidates all of them when the look of the wiki changes.
		'fixed': "\tfunction invalidate_published_cache_all(): int\n\t{\n\t\tif (!$this->db->cache)\n\t\t{\n\t\t\treturn 0;\n\t\t}\n\n\t\treturn $this->http->invalidate_all();\n\t}\n",
		'broken': "\tfunction invalidate_published_cache_all(): int\n\t{\n\t\treturn 0;\n\t}\n",
		'test': "CorePageHelperTest::test_whole_cache_of_web_server_is_invalidated",
	},
	{
		'name': "the core finds the user that the caller names by their name in any case",
		'file': 'src/class/wacko.php',
		'fixed': "\tprivate function resolve_user(string $user_name = ''): array\n\t{\n\t\t$user_id\t= 0;\n\n\t\tif ($user_name && $user_name != GUEST)\n\t\t{\n\t\t\t// The name of a user is not case-sensitive: the core finds the\n\t\t\t// user by their name in any case.\n\t\t\t$user_id\t= $this->get_user_id_by_name($user_name);\n\t\t}\n\n\t\tif ($user_id)\n\t\t{\n\t\t\t// The page belongs to the user that the caller names.\n\t\t\t$user_name\t= $this->get_user_name_by_id($user_id);\n\t\t\t$registered\t= true;\n\t\t}\n\t\telse if ($this->get_user_name())\n\t\t{\n\t\t\t// The page belongs to the visitor: the name that the caller\n\t\t\t// names does not belong to a user of the wiki.\n\t\t\t$user_name\t= $this->get_user_name();\n\t\t\t$user_id\t= $this->get_user_id();\n\t\t\t$registered\t= true;\n\t\t}\n\t\telse\n\t\t{\n\t\t\t// The page belongs to nobody: the visitor is a guest.\n\t\t\t$user_id\t= 0;\n\t\t\t$registered\t= false;\n\t\t\t$user_name\t= GUEST;\n\t\t}\n\n\t\treturn [\n\t\t\t'user_id'\t\t=> $user_id,\n\t\t\t'owner_id'\t\t=> $user_id,\n\t\t\t'registered'\t=> $registered,\n\t\t\t'user_name'\t\t=> $user_name,\n\t\t];\n\t}\n",
		'broken': "\tprivate function resolve_user(string $user_name = ''): array\n\t{\n\t\tif ($user_name && $user_name != GUEST)\n\t\t{\n\t\t\t$user_id\t= $this->get_user_id($user_name);\n\t\t\t$owner_id\t= $user_id;\n\t\t\t$registered\t= true;\n\t\t}\n\t\telse if ($this->get_user_name())\n\t\t{\n\t\t\t$user_name\t= $this->get_user_name();\n\t\t\t$user_id\t= $this->get_user_id();\n\t\t\t$owner_id\t= $user_id;\n\t\t\t$registered\t= true;\n\t\t}\n\t\telse\n\t\t{\n\t\t\t$user_id\t= 0;\n\t\t\t$owner_id\t= 0;\n\t\t\t$registered\t= false;\n\t\t\t$user_name\t= GUEST;\n\t\t}\n\n\t\treturn [\n\t\t\t'user_id'\t\t=> $user_id,\n\t\t\t'owner_id'\t\t=> $owner_id,\n\t\t\t'registered'\t=> $registered,\n\t\t\t'user_name'\t\t=> $user_name,\n\t\t];\n\t}\n",
		'test': "CorePageHelperTest::test_page_is_written_by_user_that_caller_names_in_another_case",
	},
	{
		'name': "the page belongs to the visitor when the name that the caller names is unknown",
		'file': 'src/class/wacko.php',
		'fixed': "\tprivate function resolve_user(string $user_name = ''): array\n\t{\n\t\t$user_id\t= 0;\n\n\t\tif ($user_name && $user_name != GUEST)\n\t\t{\n\t\t\t// The name of a user is not case-sensitive: the core finds the\n\t\t\t// user by their name in any case.\n\t\t\t$user_id\t= $this->get_user_id_by_name($user_name);\n\t\t}\n\n\t\tif ($user_id)\n\t\t{\n\t\t\t// The page belongs to the user that the caller names.\n\t\t\t$user_name\t= $this->get_user_name_by_id($user_id);\n\t\t\t$registered\t= true;\n\t\t}\n\t\telse if ($this->get_user_name())\n\t\t{\n\t\t\t// The page belongs to the visitor: the name that the caller\n\t\t\t// names does not belong to a user of the wiki.\n\t\t\t$user_name\t= $this->get_user_name();\n\t\t\t$user_id\t= $this->get_user_id();\n\t\t\t$registered\t= true;\n\t\t}\n\t\telse\n\t\t{\n\t\t\t// The page belongs to nobody: the visitor is a guest.\n\t\t\t$user_id\t= 0;\n\t\t\t$registered\t= false;\n\t\t\t$user_name\t= GUEST;\n\t\t}\n\n\t\treturn [\n\t\t\t'user_id'\t\t=> $user_id,\n\t\t\t'owner_id'\t\t=> $user_id,\n\t\t\t'registered'\t=> $registered,\n\t\t\t'user_name'\t\t=> $user_name,\n\t\t];\n\t}\n",
		'broken': "\tprivate function resolve_user(string $user_name = ''): array\n\t{\n\t\tif ($user_name && $user_name != GUEST)\n\t\t{\n\t\t\t$user_id\t= $this->get_user_id($user_name);\n\t\t\t$owner_id\t= $user_id;\n\t\t\t$registered\t= true;\n\t\t}\n\t\telse if ($this->get_user_name())\n\t\t{\n\t\t\t$user_name\t= $this->get_user_name();\n\t\t\t$user_id\t= $this->get_user_id();\n\t\t\t$owner_id\t= $user_id;\n\t\t\t$registered\t= true;\n\t\t}\n\t\telse\n\t\t{\n\t\t\t$user_id\t= 0;\n\t\t\t$owner_id\t= 0;\n\t\t\t$registered\t= false;\n\t\t\t$user_name\t= GUEST;\n\t\t}\n\n\t\treturn [\n\t\t\t'user_id'\t\t=> $user_id,\n\t\t\t'owner_id'\t\t=> $owner_id,\n\t\t\t'registered'\t=> $registered,\n\t\t\t'user_name'\t\t=> $user_name,\n\t\t];\n\t}\n",
		'test': "CorePageHelperTest::test_page_is_written_by_visitor_when_name_is_unknown",
	},
	{
		'name': "a size that is not a number has no factor",
		'file': 'src/class/wacko.php',
		'fixed': "\t\tif (!is_numeric($size))\n\t\t{\n\t\t\t// The size is not a number: the core has no factor for it (the\n\t\t\t// sibling factor_multiples() answers with the size itself).\n\t\t\treturn 0;\n\t\t}\n\n\t\t$count\t= 9;\n",
		'broken': "\t\t$count\t= 9;\n",
		'test': "CorePageHelperTest::test_size_that_is_not_a_number_has_no_factor",
	},
	{
		'name': "the core answers with the list of the pages that have changed",
		'file': 'src/class/wacko.php',
		'fixed': "\t\t$pages = $this->db->load_all(\n\t\t'SELECT p.page_id, p.owner_id, p.user_id, p.tag, p.title, p.created, p.modified, p.edit_note, p.minor_edit,\n\t\t\t\tp.reviewed, p.latest, p.handler, p.comment_on_id, p.page_lang, p.page_size, r1.page_size as parent_size, r1.revision_id, u.user_name ' .\n\t\t$selector .\n\t\t'ORDER BY p.modified DESC ' .\n\t\t$pagination['limit'], true);\n\n\t\tif ($pages)\n\t\t{\n\t\t\t$page_ids = [];\n\n\t\t\tforeach ($pages as $page)\n\t\t\t{\n\t\t\t\t$this->cache_page($page, true);\n\t\t\t\t$page_ids[]\t= $page['page_id'];\n\t\t\t}\n\n\t\t\t$this->preload_acl($page_ids);\n\t\t}\n\n\t\t// The core answers with the list of the pages that have changed and\n\t\t// with the pagination, also when the list is empty.\n\t\treturn [$pages, $pagination];\n\t}\n",
		'broken': "\t\tif ($pages = $this->db->load_all(\n\t\t'SELECT p.page_id, p.owner_id, p.user_id, p.tag, p.title, p.created, p.modified, p.edit_note, p.minor_edit,\n\t\t\t\tp.reviewed, p.latest, p.handler, p.comment_on_id, p.page_lang, p.page_size, r1.page_size as parent_size, r1.revision_id, u.user_name ' .\n\t\t$selector .\n\t\t'ORDER BY p.modified DESC ' .\n\t\t$pagination['limit'], true))\n\t\t{\n\t\t\tforeach ($pages as $page)\n\t\t\t{\n\t\t\t\t$this->cache_page($page, true);\n\t\t\t\t$page_ids[]\t= $page['page_id'];\n\t\t\t}\n\n\t\t\t$this->preload_acl($page_ids);\n\n\t\t\treturn [$pages, $pagination];\n\t\t}\n\t}\n",
		'test': "CorePageHelperTest::test_pages_that_have_not_changed_are_known",
	},
	{
		'name': "the core knows the name of a language that the catalogue of the visitor does not know",
		'file': "src/class/wacko.php",
		'fixed': "\t\t$names = $this->_t_set('LanguageArray');\n\n\t\tif (!isset($names[$language]))\n\t\t{\n\t\t\t$names = $this->_t_set('LanguageArray', 'en');\n\t\t}\n\n\t\treturn $names[$language] ?? $language;\n",
		'broken': "\t\t$names = $this->_t_set('LanguageArray');\n\n\t\treturn $names[$language] ?? $language;\n",
		'test': "CoreLanguageTest::test_name_of_a_language_that_catalogue_of_visitor_does_not_know_is_name_of_english",
	},
	{
		'name': "the list of the languages of the wiki shows the name of every language",
		'file': "src/class/wacko.php",
		'pairs': [
			(
				"\t\t$langs\t\t= $this->db->multilanguage\n\t\t\t\t\t\t? $this->http->available_languages()\n\t\t\t\t\t\t: [$this->db->language];\n",
				"\t\t$languages\t= $this->_t_set('LanguageArray');\n\t\t$langs\t\t= $this->db->multilanguage\n\t\t\t\t\t\t? $this->http->available_languages()\n\t\t\t\t\t\t: [$this->db->language];\n",
			),
			(
				"$this->language_name($_lang)",
				"$languages[$_lang]",
			),
		],
		'test': "CoreLanguageTest::test_list_of_languages_of_wiki_shows_name_of_every_language",
	},
	{
		'name': "the core refuses a name of a page that is too long",
		'file': "src/class/wacko.php",
		'fixed': "\t\t// The name of the page is too long: the page is not created.\n\t\tif ($error = $this->check_page_tag_length($tag))\n\t\t{\n\t\t\treturn $error;\n\t\t}\n\n",
		'broken': "",
		'test': "PageNameTest::test_sanitize_new_page_tag_rejects_a_name_that_is_too_long",
	},
	{
		'name': "the core knows the limit of the length of a name of a page",
		'file': "src/class/wacko.php",
		'fixed': "\t\t$length = mb_strlen($tag);\n\t\t$limit = $this->db->get_int('max_tag_length_hard', 800);\n\n\t\tif ($limit > 0 && $length > $limit)\n",
		'broken': "\t\t$length = mb_strlen($tag);\n\t\t$limit = $this->db->get_int('max_tag_length_hard', 800);\n\n\t\tif (false && $length > $limit)\n",
		'test': "PageNameTest::test_sanitize_new_page_tag_rejects_a_name_that_is_too_long",
	},
	{
		'name': "the core warns about a name of a page that is too long",
		'file': "src/class/wacko.php",
		'fixed': "\t\tif ($limit > 0 && $length > $limit)\n\t\t{\n\t\t\treturn Ut::perc_replace($this->_t('PageTagTooLong'), $limit, $length);\n\t\t}\n\n",
		'broken': "",
		'test': "PageNameTest::test_name_of_a_page_that_is_too_long_is_warned_about",
	},
	{
		'name': "the core warns about an address of a page that is too long",
		'file': "src/class/wacko.php",
		'fixed': "\t\tif ($reserve > 0 && $url_length > $reserve)\n\t\t{\n\t\t\treturn Ut::perc_replace($this->_t('PageTagUrlTooLong'), $reserve, $url_length);\n\t\t}\n\n",
		'broken': "",
		'test': "PageNameTest::test_address_of_a_page_that_is_too_long_is_warned_about",
	},
	{
		'name': "the mailer of the wiki does not wait for the mail server for ever",
		'file': "src/class/email.php",
		'fixed': "\t\t\t\t// The mail server must not hold the request of the visitor:\n"
				"\t\t\t\t// the connection to the server is given a short time to\n"
				"\t\t\t\t// answer. A server that does not answer must not stall the\n"
				"\t\t\t\t// page of the visitor.\n"
				"\t\t\t\t$mail->Timeout = $this->timeout;\n",
		'broken': "",
		'test': "EmailTest::test_mailer_waits_for_mail_server_only_for_a_while",
	},
	{
		'name': "the failure of the mail server does not become a part of the page",
		'file': "src/class/email.php",
		'fixed': "\t\t\t// The mail server could not be reached: the request of the visitor\n"
				"\t\t\t// goes on, the error goes into the log of the server. The error\n"
				"\t\t\t// message of the mailer must not become a part of the page.\n"
				"\t\t\terror_log('[Mail] Unable to send the mail: ' . $e->getMessage());\n",
		'broken': "\t\t\techo $e->errorMessage(); // Pretty error messages from PHPMailer\n",
		'test': "EmailTest::test_failure_of_mail_server_does_not_become_a_part_of_page",
	},
]


def run_test(test: str) -> int:
	"""Run a single test and return the exit code of PHPUnit."""
	try:
		result = subprocess.run(
			[str(PHPUNIT), '--filter', test],
			cwd=ROOT,
			stdout=subprocess.PIPE,
			stderr=subprocess.STDOUT,
			text=True,
			timeout=120,
		)
	except subprocess.TimeoutExpired:
		# The test does not end: it does not pass.
		return 1

	return result.returncode


def replacements(fix: dict) -> list:
	"""The pairs of texts that undo the fix."""
	if 'pairs' in fix:
		return fix['pairs']

	return [(fix['fixed'], fix['broken'])]


def undo(original: str, fix: dict) -> str:
	"""Undo the fix in the text of the file."""
	for fixed, broken in replacements(fix):
		original = original.replace(fixed, broken, 1)

	return original


def verify(fix: dict) -> bool:
	"""Undo a fix, run its test and restore the file."""
	path = ROOT / fix['file']
	original = path.read_text(encoding='utf-8')

	for fixed, _ in replacements(fix):
		if fixed not in original:
			print(f"  SKIP  {fix['name']}: the fix is not in {fix['file']}")

			return False

	path.write_text(undo(original, fix), encoding='utf-8')

	try:
		code = run_test(fix['test'])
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

	print(f"Verification of the fixes of the stage 12 in {ROOT}")

	failed = 0

	for fix in FIXES:
		if not verify(fix):
			failed += 1

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded by their test.")

		return 1

	print(f"All {len(FIXES)} fixes of the stage 12 are guarded by their test.")

	return 0


if __name__ == '__main__':
	sys.exit(main())
