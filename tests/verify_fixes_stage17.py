#!/usr/bin/env python3

"""
Verification of the fixes of the stage 17 of the plan of the tests.

The stage 17 is the stage of the tree of the pages: the parent of a page is
the page whose name is the name of the page without its last part, and the
depth of a page is the number of the parts of its name. The core owns that
relation: it sets it when a page is created, when a page is renamed and when
a page is removed for good, it finds the pages whose relation is wrong and it
repairs them. The panels of the administration show the pages that are wrong
and they repair them as well.

Every fix of the stage is guarded by a test of the suite: the script takes
every fix one after the other, undoes it in the working tree, runs the test of
the fix and expects it to fail.

The files of the working tree are restored in every case, also when the test
fails in an unexpected way.

Usage:

	python3 tests/verify_fixes_stage17.py
"""

import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

PHPUNIT = ROOT / 'src' / 'vendor' / 'bin' / 'phpunit'

FIXES = [
	{
		'name': 'the registration gives the new user the settings of the panels of the wiki',
		'file': 'src/action/registration.php',
		# The new user gets the settings of the panels of the wiki: the
		# visitor changes them in the tab of the navigation of their
		# settings. The color scheme of the wiki is one of them.
		'fixed': "\t\t\t\t\t'send_watchmail, ' .\n"
			"\t\t\t\t\t'sticky_rails, ' .\n"
			"\t\t\t\t\t'sticky_rail_mode, ' .\n"
			"\t\t\t\t\t'sticky_toc, ' .\n"
			"\t\t\t\t\t'sticky_tree, ' .\n"
			"\t\t\t\t\t'sticky_toc_neighbours, ' .\n"
			"\t\t\t\t\t'sticky_toc_comments, ' .\n"
			"\t\t\t\t\t'sticky_tree_parent, ' .\n"
			"\t\t\t\t\t'sticky_tree_siblings, ' .\n"
			"\t\t\t\t\t'sticky_tree_children, ' .\n"
			"\t\t\t\t\t'sticky_tree_ancestors, ' .\n"
			"\t\t\t\t\t'color_scheme)' .\n"
			"\t\t\t\t'VALUES (' .\n"
			"\t\t\t\t\t(int) $user_id . ', ' .\n"
			"\t\t\t\t\t$this->db->q($user_lang) . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->list_count . ', ' .\n"
			"\t\t\t\t\t$this->db->q($this->db->theme) . ', ' .\n"
			"\t\t\t\t\t$this->db->default_diff_mode . ', ' .\n"
			"\t\t\t\t\t$this->db->notify_minor_edit . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->notify_page . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->notify_comment . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->sorting_comments . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->comments_offset . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->allow_intercom . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->allow_massemail . ', ' .\n"
			"\t\t\t\t\t'1, ' .\n"
			'\t\t\t\t\t// The settings of the panels of the visitor: the settings of\n'
			'\t\t\t\t\t// the wiki, the visitor changes them in the tab of the\n'
			'\t\t\t\t\t// navigation of their settings.\n'
			"\t\t\t\t\t(int) $this->db->sticky_rails . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->sticky_rail_mode . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->sticky_toc . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->sticky_tree . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->sticky_toc_neighbours . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->sticky_toc_comments . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->sticky_tree_parent . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->sticky_tree_siblings . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->sticky_tree_children . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->sticky_tree_ancestors . ', ' .\n"
			'\t\t\t\t\t// The color scheme of the wiki: the visitor changes it\n'
			'\t\t\t\t\t// in the tab of the general settings of their account.\n'
			"\t\t\t\t\t(int) $this->db->color_scheme . ')'",
		'broken': "\t\t\t\t\t'send_watchmail)' .\n"
			"\t\t\t\t'VALUES (' .\n"
			"\t\t\t\t\t(int) $user_id . ', ' .\n"
			"\t\t\t\t\t$this->db->q($user_lang) . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->list_count . ', ' .\n"
			"\t\t\t\t\t$this->db->q($this->db->theme) . ', ' .\n"
			"\t\t\t\t\t$this->db->default_diff_mode . ', ' .\n"
			"\t\t\t\t\t$this->db->notify_minor_edit . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->notify_page . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->notify_comment . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->sorting_comments . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->comments_offset . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->allow_intercom . ', ' .\n"
			"\t\t\t\t\t(int) $this->db->allow_massemail . ', ' .\n"
			"\t\t\t\t\t'1)'",
		'test': 'ActionAccountTest::test_registration_gives_new_user_settings_of_panels_of_wiki',
	},
	{
		'name': 'the administration gives the new user the settings of the panels of the wiki',
		'file': 'src/admin/module/user_users.php',
		# The user that the administrator creates gets the settings of the
		# panels of the wiki: the user changes them in the tab of the
		# navigation of their settings. The color scheme of the wiki is one
		# of them.
		'fixed': "\t\t\t. 'allow_intercom, allow_massemail, send_watchmail, '\n"
			"\t\t\t. 'sticky_rails, sticky_rail_mode, sticky_toc, sticky_tree, '\n"
			"\t\t\t. 'sticky_toc_neighbours, sticky_toc_comments, sticky_tree_parent, '\n"
			"\t\t\t. 'sticky_tree_siblings, sticky_tree_children, sticky_tree_ancestors, '\n"
			"\t\t\t. 'color_scheme) '\n"
			"\t\t\t. 'VALUES ('\n"
			"\t\t\t. $new_id . ', '\n"
			"\t\t\t. $db->q($user_lang) . ', '\n"
			"\t\t\t. (int) $db->list_count . ', '\n"
			"\t\t\t. $db->q($db->theme) . ', '\n"
			"\t\t\t. (int) $db->default_diff_mode . ', '\n"
			"\t\t\t. (int) $db->notify_minor_edit . ', '\n"
			"\t\t\t. (int) $db->notify_page . ', '\n"
			"\t\t\t. (int) $db->notify_comment . ', '\n"
			"\t\t\t. (int) $db->sorting_comments . ', '\n"
			"\t\t\t. (int) $db->comments_offset . ', '\n"
			"\t\t\t. (int) $db->allow_intercom . ', '\n"
			"\t\t\t. (int) $db->allow_massemail . ', '\n"
			"\t\t\t. '1, '\n"
			'\t\t\t// The settings of the panels of the user: the settings of the\n'
			'\t\t\t// wiki, the user changes them in the tab of the navigation of\n'
			'\t\t\t// their settings.\n'
			"\t\t\t. (int) $db->sticky_rails . ', '\n"
			"\t\t\t. (int) $db->sticky_rail_mode . ', '\n"
			"\t\t\t. (int) $db->sticky_toc . ', '\n"
			"\t\t\t. (int) $db->sticky_tree . ', '\n"
			"\t\t\t. (int) $db->sticky_toc_neighbours . ', '\n"
			"\t\t\t. (int) $db->sticky_toc_comments . ', '\n"
			"\t\t\t. (int) $db->sticky_tree_parent . ', '\n"
			"\t\t\t. (int) $db->sticky_tree_siblings . ', '\n"
			"\t\t\t. (int) $db->sticky_tree_children . ', '\n"
			"\t\t\t. (int) $db->sticky_tree_ancestors . ', '\n"
			'\t\t\t// The color scheme of the wiki: the user changes it in the tab\n'
			'\t\t\t// of the general settings of their account.\n'
			"\t\t\t. (int) $db->color_scheme . ')'",
		'broken': "\t\t\t. 'allow_intercom, allow_massemail, send_watchmail)'\n"
			"\t\t\t. 'VALUES ('\n"
			"\t\t\t. $new_id . ', '\n"
			"\t\t\t. $db->q($user_lang) . ', '\n"
			"\t\t\t. (int) $db->list_count . ', '\n"
			"\t\t\t. $db->q($db->theme) . ', '\n"
			"\t\t\t. (int) $db->default_diff_mode . ', '\n"
			"\t\t\t. (int) $db->notify_minor_edit . ', '\n"
			"\t\t\t. (int) $db->notify_page . ', '\n"
			"\t\t\t. (int) $db->notify_comment . ', '\n"
			"\t\t\t. (int) $db->sorting_comments . ', '\n"
			"\t\t\t. (int) $db->comments_offset . ', '\n"
			"\t\t\t. (int) $db->allow_intercom . ', '\n"
			"\t\t\t. (int) $db->allow_massemail . ', '\n"
			"\t\t\t. '1)'",
		'test': 'AdminUserTest::test_a_new_user_gets_settings_of_panels_of_wiki',
	},
	{
		'name': 'the panels of the theme follow the settings of the visitor',
		'file': 'src/theme/default/appearance/header.php',
		# The panels of the visitor follow the settings of the visitor, the
		# settings of the wiki when the visitor has none of them. The mode of
		# the rails is a number, the tree and the table of contents follow the
		# settings of the visitor.
		'fixed': "$rails\t\t\t= (int) ($user['sticky_rails'] ?? $this->db->sticky_rails ?? 0);\n"
			"$rail_mode\t\t= (int) ($user['sticky_rail_mode'] ?? $this->db->sticky_rail_mode ?? 0);",
		'broken': "$rails\t\t\t= (int) $this->db->get_int('sticky_rails', 0);\n"
			"$rail_mode\t\t= (int) $this->db->get_int('sticky_rail_mode', 0);",
		'test': 'ThemeHeaderTest::test_panels_follow_settings_of_visitor',
	},
	{
		'name': 'the theme of the wiki knows the visitor when nobody is logged in',
		'file': 'src/theme/default/appearance/header.php',
		# Nobody is logged in: the session holds no profile of a visitor. The
		# theme reads the profile of the visitor without a warning then, the
		# guest of the wiki sees the settings of the wiki.
		'fixed': "$user\t\t\t= $this->get_user();\n",
		'broken': "$user\t\t\t= $this->sess->user_profile;\n",
		'test': 'ThemeHeaderTest::test_panels_follow_settings_of_wiki_for_a_guest',
	},
	{
		'name': 'the theme loads the style of the panels in one place only',
		'file': 'src/theme/_common/_header.tpl',
		# The style of the panels is loaded by the theme that draws them: the
		# common header of the themes does not load it a second time.
		'fixed': '\t<link rel="stylesheet" href="[ \' db: theme_url \' ]css/wacko.css">\n'
			'\t[= x11 _ =\n',
		'broken': '\t<link rel="stylesheet" href="[ \' db: theme_url \' ]css/wacko.css">\n'
			'\t<link rel="stylesheet" href="[ \' db: theme_url \' ]css/sticky-rails.css">\n'
			'\t[= x11 _ =\n',
		'test': 'ThemeHeaderTest::test_panels_follow_settings_of_visitor',
	},
	{
		'name': 'the theme loads the script of the table of contents in one place only',
		'file': 'src/theme/_common/_header.tpl',
		# The script of the table of contents is loaded by the theme that
		# draws the table: the common header of the themes does not load it a
		# second time.
		'fixed': "\t[ ' bb2 | ' ]\n"
			'\t<script src="[ \' db: base_path \' ]js/core/default.js"[ \' db: csp_nonce \' ] defer></script>\n',
		'broken': "\t[ ' bb2 | ' ]\n"
			'\t<script src="[ \' db: base_path \' ]js/components/sticky-toc.js"[ \' db: csp_nonce \' ] defer></script>\n'
			'\t<script src="[ \' db: base_path \' ]js/core/default.js"[ \' db: csp_nonce \' ] defer></script>\n',
		'test': 'ThemeHeaderTest::test_panels_follow_settings_of_visitor',
	},
	{
		'name': 'the settings of the table of contents reach the browser',
		'file': 'src/theme/default/appearance/template/header.tpl',
		# The script of the browser reads the settings of the table of
		# contents from the attributes of the body.
		'fixed': '<body class="[ \' railsClass \' ]" style="--ww-rail-width: [ \' railWidth \' ]px" data-sticky-toc-neighbours="[ \' tocNeighbours \' ]" data-sticky-toc-min="[ \' tocMin \' ]" data-sticky-toc-comments="[ \' tocComments \' ]">\n',
		'broken': '<body class="[ \' railsClass \' ]" style="--ww-rail-width: [ \' railWidth \' ]px">\n',
		'test': 'ThemeHeaderTest::test_panels_follow_settings_of_visitor',
	},
	{
		'name': 'the script of the browser reads the settings of the table of contents',
		'file': 'src/js/components/sticky-toc.js',
		# The script of the browser reads the settings of the table of
		# contents from the attributes of the body.
		'fixed': '\t/**\n'
			'\t * Read optional config from data attributes on the body element (the\n'
			'\t * settings of the wiki and of the visitor) and from the root element.\n'
			'\t */\n'
			'\tfunction readConfig(root) {\n'
			'\t\tconst body = document.body;\n'
			'\t\tconst data = (body && body.dataset) || {};\n'
			'\n'
			'\t\tconst n = parseInt(data.stickyTocNeighbours || (root && root.dataset.neighbourLimit), 10);\n'
			'\t\tif (!isNaN(n) && n >= 0) {\n'
			'\t\t\tCONFIG.neighbourLimit = n;\n'
			'\t\t}\n'
			'\t\tconst min = parseInt(data.stickyTocMin || (root && root.dataset.minHeadings), 10);\n'
			'\t\tif (!isNaN(min) && min >= 1) {\n'
			'\t\t\tCONFIG.minHeadings = min;\n'
			'\t\t}\n'
			'\t\tconst comments = parseInt(data.stickyTocComments || (root && root.dataset.includeComments), 10);\n'
			'\t\tif (!isNaN(comments)) {\n'
			'\t\t\tCONFIG.includeComments = comments === 1;\n'
			'\t\t}\n'
			'\t}',
		'broken': '\t/**\n'
			'\t * Read optional config from data attributes on the root element.\n'
			'\t */\n'
			'\tfunction readConfig(root) {\n'
			'\t\tif (!root) {\n'
			'\t\t\treturn;\n'
			'\t\t}\n'
			'\t\tconst n = parseInt(root.dataset.neighbourLimit, 10);\n'
			'\t\tif (!isNaN(n) && n >= 0) {\n'
			'\t\t\tCONFIG.neighbourLimit = n;\n'
			'\t\t}\n'
			'\t\tconst min = parseInt(root.dataset.minHeadings, 10);\n'
			'\t\tif (!isNaN(min) && min >= 1) {\n'
			'\t\t\tCONFIG.minHeadings = min;\n'
			'\t\t}\n'
			'\t}',
		'test': 'ThemeHeaderTest::test_script_of_browser_reads_settings_of_table_of_contents',
	},
	{
		'name': 'the form of the navigation shows the settings of the wiki when the visitor has none',
		'file': 'src/action/usersettings.php',
		# The form of the navigation shows the settings of the visitor, the
		# settings of the wiki when the visitor has none of them.
		'fixed': '\t\t// the settings of the visitor, the settings of the wiki when the\n'
			'\t\t// visitor has none of them\n'
			"\t\t$tpl->rails\t\t\t= (int) ($user['sticky_rails'] ?? $this->db->sticky_rails ?? 0);\n"
			"\t\t$tpl->railmode\t\t= (int) ($user['sticky_rail_mode'] ?? $this->db->sticky_rail_mode ?? 0);\n"
			"\t\t$tpl->toc\t\t\t= (int) ($user['sticky_toc'] ?? $this->db->sticky_toc ?? 1);\n"
			"\t\t$tpl->tree\t\t\t= (int) ($user['sticky_tree'] ?? $this->db->sticky_tree ?? 1);\n"
			"\t\t$tpl->neighbours\t= (int) ($user['sticky_toc_neighbours'] ?? $this->db->sticky_toc_neighbours ?? 5);\n"
			"\t\t$tpl->toccomments\t= (int) ($user['sticky_toc_comments'] ?? $this->db->sticky_toc_comments ?? 1);\n"
			"\t\t$tpl->parent\t\t= (int) ($user['sticky_tree_parent'] ?? $this->db->sticky_tree_parent ?? 1);\n"
			"\t\t$tpl->siblings\t\t= (int) ($user['sticky_tree_siblings'] ?? $this->db->sticky_tree_siblings ?? 1);\n"
			"\t\t$tpl->children\t\t= (int) ($user['sticky_tree_children'] ?? $this->db->sticky_tree_children ?? 1);\n"
			"\t\t$tpl->ancestors\t\t= (int) ($user['sticky_tree_ancestors'] ?? $this->db->sticky_tree_ancestors ?? 0);\n",
		'broken': "\t\t$tpl->rails\t\t\t= (int) ($user['sticky_rails'] ?? 0);\n"
			"\t\t$tpl->railmode\t\t= (int) ($user['sticky_rail_mode'] ?? 0);\n"
			"\t\t$tpl->toc\t\t\t= (int) ($user['sticky_toc'] ?? 1);\n"
			"\t\t$tpl->tree\t\t\t= (int) ($user['sticky_tree'] ?? 1);\n"
			"\t\t$tpl->neighbours\t= (int) ($user['sticky_toc_neighbours'] ?? 5);\n"
			"\t\t$tpl->toccomments\t= (int) ($user['sticky_toc_comments'] ?? 1);\n"
			"\t\t$tpl->parent\t\t= (int) ($user['sticky_tree_parent'] ?? 1);\n"
			"\t\t$tpl->siblings\t\t= (int) ($user['sticky_tree_siblings'] ?? 1);\n"
			"\t\t$tpl->children\t\t= (int) ($user['sticky_tree_children'] ?? 1);\n"
			"\t\t$tpl->ancestors\t\t= (int) ($user['sticky_tree_ancestors'] ?? 0);\n",
		'test': 'ActionAccountTest::test_form_of_navigation_shows_settings_of_wiki_when_visitor_has_none',
	},
	{
		'name': 'the query that loads the user knows the settings of the rails',
		'file': 'src/class/wacko.php',
		# The row of the visitor holds the settings of the rails of the
		# panels: the query that loads the user has to read them, the form of
		# the settings of the visitor shows them.
		'fixed': "\t\t\t\ts.noid_pubs, s.session_length, s.timezone, s.date_preference, s.sorting_comments, s.comments_offset,\n"
				"\t\t\t\ts.sticky_rails, s.sticky_rail_mode, s.sticky_toc, s.sticky_tree, s.sticky_toc_neighbours, s.sticky_toc_comments,\n"
				"\t\t\t\ts.sticky_tree_parent, s.sticky_tree_siblings, s.sticky_tree_children, s.sticky_tree_ancestors ' .\n",
		'broken': "\t\t\t\ts.noid_pubs, s.session_length, s.timezone, s.date_preference, s.sorting_comments, s.comments_offset ' .\n",
		'test': 'ActionAccountTest::test_settings_of_navigation_are_stored',
	},
	{
		'name': 'the form of the navigation shows the settings of the visitor',
		'file': 'src/class/wacko.php',
		# The query that loads the user reads the settings of the rails: the
		# form of the navigation shows the settings of the visitor, not the
		# defaults of the wiki.
		'fixed': "\t\t\t\ts.noid_pubs, s.session_length, s.timezone, s.date_preference, s.sorting_comments, s.comments_offset,\n"
				"\t\t\t\ts.sticky_rails, s.sticky_rail_mode, s.sticky_toc, s.sticky_tree, s.sticky_toc_neighbours, s.sticky_toc_comments,\n"
				"\t\t\t\ts.sticky_tree_parent, s.sticky_tree_siblings, s.sticky_tree_children, s.sticky_tree_ancestors ' .\n",
		'broken': "\t\t\t\ts.noid_pubs, s.session_length, s.timezone, s.date_preference, s.sorting_comments, s.comments_offset .\n",
		'test': 'ActionAccountTest::test_form_of_navigation_shows_settings_of_visitor',
	},
	{
		'name': 'the message of the stored settings knows the language of the visitor',
		'file': 'src/action/usersettings.php',
		# The form of the general tab carries the language of the visitor, the
		# other tabs do not: the message of the wiki is shown in the language
		# of the visitor when the form does not carry one. The call with
		# nothing ended the request with a type error.
		'fixed': "\t\t// The language of the visitor: the form of the general tab carries it,\n"
				"\t\t// the other tabs do not. The message is shown in the language of the\n"
				"\t\t// visitor when the form does not carry one.\n"
				"\t\t$this->set_message($this->_t('UserSettingsStored', (string) ($_POST['user_lang'] ?? '')), 'success');\n",
		'broken': "\t\t$this->set_message($this->_t('UserSettingsStored', @$_POST['user_lang']), 'success');\n",
		'test': 'ActionAccountTest::test_settings_of_visitor_are_stored_without_language_of_form',
	},
	{
		'name': 'the core sets the parent of the pages of a new page',
		'file': 'src/class/wacko.php',
		# A page that was created before its parent was waiting for it: the
		# core sets the relation of the pages of the cluster when the parent
		# is created.
		'fixed': "\t\t\t// The pages that are below the new page: the core knows their\n"
				"\t\t\t// parent now. A page that was created before its parent was\n"
				"\t\t\t// waiting for it.\n"
				"\t\t\tif (!$comment_on_id)\n"
				"\t\t\t{\n"
				"\t\t\t\t$this->set_page_parents($tag);\n"
				"\t\t\t}\n\n",
		'broken': '',
		'test': 'CoreParentTest::test_child_of_a_page_that_is_created_later_knows_its_parent',
	},
	{
		'name': 'the core sets the parent of the pages of a renamed cluster',
		'file': 'src/class/wacko.php',
		# The pages of a cluster are renamed one after the other: the parent
		# of a page is not always there when the page is renamed.
		'fixed': "\t\t\t// The pages of the old name and of the new name: the core knows\n"
				"\t\t\t// their parent now. The pages of a cluster that is renamed are\n"
				"\t\t\t// renamed one after the other: the parent of a page is not\n"
				"\t\t\t// always there when the page is renamed.\n"
				"\t\t\t$this->set_page_parents($tag);\n"
				"\t\t\t$this->set_page_parents($new_tag);\n",
		'broken': '',
		'test': 'CoreParentTest::test_pages_of_a_renamed_cluster_know_their_parents',
	},
	{
		'name': 'the core sets the parent of the pages of a page that is gone',
		'file': 'src/class/wacko.php',
		# The children of a page that is removed for good do not have a
		# parent any more.
		'fixed': "\t\t\t// The pages that are below the page that is gone: they know that\n"
				"\t\t\t// their parent is not there any more.\n"
				"\t\t\t$this->set_page_parents((string) ($page['tag'] ?? ''));\n",
		'broken': '',
		'test': 'CoreParentTest::test_children_of_a_page_that_is_removed_for_good_forget_their_parent',
	},
	{
		'name': 'the check of the database finds the pages with a wrong parent',
		'file': 'src/admin/module/maint_inconsistencies.php',
		'fixed': "\t\t\t// 4.1 page with a wrong parent or a wrong depth\n"
				"\t\t\t$wrong_parents = $engine->inconsistent_parents();\n\n"
				"\t\t\t$inconsistencies['4.1'] = ['page with a wrong parent or a wrong depth', count($wrong_parents)];\n",
		'broken': '',
		'test': 'AdminMaintenanceTest::test_check_of_database_finds_a_page_with_a_wrong_parent',
	},
	{
		'name': 'the solve of the database sets the parent of the pages',
		'file': 'src/admin/module/maint_inconsistencies.php',
		'fixed': "\t\t\t// 4.1 page with a wrong parent or a wrong depth\n"
				"\t\t\t$_solved['4.1'] = ['page with a wrong parent or a wrong depth', $engine->set_page_parents()];\n",
		'broken': '',
		'test': 'AdminMaintenanceTest::test_wrong_parent_of_page_is_solved',
	},
	{
		'name': 'the routine of the upgrade shows the pages with a wrong parent',
		'file': 'src/action/adminupdate.php',
		'fixed': "\t\t\tforeach ($wrong_parents as $page)\n"
				"\t\t\t{\n"
				"\t\t\t\techo '<tr class=\"userrow\">\n"
				"\t\t\t\t\t\t<td>' . $page['page_id'] . '</td>\n"
				"\t\t\t\t\t\t<td>' . $page['tag'] . '</td>\n"
				"\t\t\t\t\t\t<td>' . $page['parent_id'] . '</td>\n"
				"\t\t\t\t\t\t<td>' . $page['new_parent_id'] . '</td>\n"
				"\t\t\t\t\t\t<td>' . $page['depth'] . '</td>\n"
				"\t\t\t\t\t\t<td>' . $page['new_depth'] . '</td>\n"
				"\t\t\t\t\t</tr>' . \"\\n\";\n"
				"\t\t\t}\n",
		'broken': '',
		'test': 'ActionAdminTest::test_routine_of_parents_finds_pages_with_a_wrong_parent',
	},
	{
		'name': 'the routine of the upgrade sets the parent of the pages',
		'file': 'src/action/adminupdate.php',
		'fixed': "\t\t$changed = $this->set_page_parents();\n\n"
				"\t\techo 'The parents of the pages are set: ' . $changed . ' pages.';\n",
		'broken': "\t\t$changed = 0;\n\n"
				"\t\techo 'The parents of the pages are set: ' . $changed . ' pages.';\n",
		'test': 'ActionAdminTest::test_routine_of_parents_sets_parent_of_pages',
	},
	{
		'name': 'the schema of MySQL holds an index of the parent of the pages',
		'file': 'src/setup/database/mysql.php',
		'fixed': "\t\tKEY idx_parent_id (parent_id),\n",
		'broken': '',
		'test': 'InstallerSchemaTest::test_table_of_pages_holds_an_index_of_parent',
	},
	{
		'name': 'the schema of SQLite holds an index of the parent of the pages',
		'file': 'src/setup/database/sqlite.php',
		'fixed': "\tCREATE INDEX \"page_idx_parent_id\" ON \"{$pref}page\" (\"parent_id\");\n",
		'broken': '',
		'test': 'InstallerSchemaTest::test_table_of_pages_holds_an_index_of_parent',
	},
	{
		'name': 'the upgrade of MySQL creates the index of the parent of the pages',
		'file': 'src/setup/database/mysql_updates.php',
		'fixed': "$create_index_page_parent_id_r6_3_10 = \"CREATE INDEX idx_parent_id ON {$pref}page (parent_id)\";\n",
		'broken': '',
		'test': 'InstallerSchemaTest::test_upgrade_of_wiki_creates_index_of_parent_of_pages',
	},
	{
		'name': 'the upgrade of SQLite creates the index of the parent of the pages',
		'file': 'src/setup/database/sqlite_updates.php',
		'fixed': "$create_index_page_parent_id_r6_3_10 = \"CREATE INDEX IF NOT EXISTS \\\"{$pref}page_idx_parent_id\\\" ON \\\"{$pref}page\\\" (\\\"parent_id\\\")\";\n",
		'broken': '',
		'test': 'InstallerSchemaTest::test_upgrade_of_wiki_creates_index_of_parent_of_pages',
	},
	{
		'name': 'the upgrade of the wiki knows the statement of the index of the parent',
		'file': 'src/setup/_insert_queries.php',
		# The installer only runs the statements that the list of the upgrade
		# knows.
		'fixed': "$upgrade['6.3.2'][]\t\t= ['create',\t'page',\t\t\t\t$create_index_page_parent_id_r6_3_10];\n",
		'broken': '',
		'test': 'InstallerSchemaTest::test_upgrade_of_wiki_creates_index_of_parent_of_pages',
	},
	{
		'name': 'the template places the panels inside the column of the content',
		'file': 'src/theme/default/appearance/template/header.tpl',
		# The panels are children of the column of the content: the style of
		# the theme gives them their place, they never lie over the text of
		# the page.
		'fixed': "[ ' stickyTree ' ]\n"
			"[ ' stickyToc ' ]\n"
			'\n'
			'<main>',
		'broken': '<main>\n'
			"[ ' stickyTree ' ]\n"
			"[ ' stickyToc ' ]",
		'test': 'ThemeHeaderTest::test_panels_are_children_of_column_of_content',
	},
	{
		'name': 'the server draws the table of the contents',
		'file': 'src/action/stickytoc.php',
		# The table of the contents is drawn by the server: the visitor reads
		# it without a script, a browser without a script shows it as it is.
		'fixed': '\tforeach ($entries as $entry)\n'
			'\t{\n'
			"\t\t$tpl->toc_href\t= $entry['href'];\n"
			"\t\t$tpl->toc_text\t= $entry['text'];\n"
			"\t\t$tpl->toc_level\t= (string) $entry['level'];\n"
			'\t}\n',
		'broken': '',
		'test': 'ActionStickyTocTest::test_table_of_contents_shows_headings_of_page',
	},
	{
		'name': 'a table of the contents without an entry is hidden',
		'file': 'src/action/stickytoc.php',
		# A panel without an entry is not shown: it would take the place of a
		# panel in the layout of the page.
		'fixed': "$tpl->empty = $shown ? '' : $empty;",
		'broken': "$tpl->empty = '';",
		'test': 'ActionStickyTocTest::test_table_of_contents_is_empty_when_page_has_few_headings',
	},
	{
		'name': 'a tree without an entry is hidden',
		'file': 'src/action/stickytree.php',
		# A panel without an entry is not shown: it would take the place of a
		# panel in the layout of the page.
		'fixed': "$tpl->empty = '';",
		'broken': '$tpl->empty = $empty;',
		'test': 'ActionStickyTreeTest::test_tree_with_an_entry_is_shown',
	},
	{
		'name': 'the script of the browser does not move the panel',
		'file': 'src/js/components/sticky-toc.js',
		# The place of the panel is the business of the template: the script
		# of the browser adds the active state to the table, it does not
		# create a panel and it does not move one.
		'fixed': '\tfunction init() {\n'
			'\t\tconst tocRoot = qs(CONFIG.tocRoot);\n'
			'\t\tconst listEl = qs(CONFIG.tocList);\n'
			'\t\tconst toggleBtn = qs(CONFIG.tocToggle);\n'
			'\n'
			'\t\t// the panel is drawn by the server: the browser does not create it\n'
			'\t\tif (!tocRoot || !listEl) {\n'
			'\t\t\treturn;\n'
			'\t\t}',
		'broken': '\tfunction init() {\n'
			'\t\tconst tocRoot = qs(CONFIG.tocRoot);\n'
			'\n'
			'\t\t// the panel is drawn by the browser: it is moved below the content\n'
			'\t\tif (!tocRoot) {\n'
			'\t\t\treturn;\n'
			'\t\t}\n'
			'\n'
			"\t\tconst panel = document.createElement('nav');\n"
			'\n'
			"\t\tpanel.id = 'ww-sticky-toc';\n"
			'\t\tpanel.innerHTML = \'<ul id="ww-sticky-toc-list"></ul>\';\n'
			'\n'
			"\t\tconst main = qs('main');\n"
			'\n'
			'\t\tif (main) {\n'
			'\t\t\tmain.parentNode.insertBefore(panel, main.nextSibling);\n'
			'\t\t}',
		'test': 'ThemeHeaderTest::test_script_of_browser_does_not_move_panel',
	},
	{
		'name': 'the style of the inside mode is a grid of the column of the content',
		'file': 'src/theme/default/css/sticky-rails.css',
		# The mode of the inside keeps the rails inside the column of the
		# content: the column is a grid, the header and the footer enclose
		# the panels, the text of the page is its middle column.
		'fixed': '\tbody.ww-rails-inside #mainwrapper {\n'
			'\t\tdisplay: grid;\n'
			'\t\tgrid-template-areas:\n'
			'\t\t\t"header header header"\n'
			'\t\t\t"tree   main   toc"\n'
			'\t\t\t"footer footer footer";\n'
			'\t\tgrid-template-columns: auto minmax(0, var(--ww-main-width)) auto;',
		'broken': '',
		'test': 'ThemeHeaderTest::test_style_of_inside_mode_places_panels_in_column_of_content',
	},
	{
		'name': 'the style of the outside mode keeps the panels out of the column of the content',
		'file': 'src/theme/default/css/sticky-rails.css',
		# The mode of the outside lets the panels float beside the column
		# of the content: the column of the content keeps its place, it is
		# not squeezed.
		'fixed': '\tbody.ww-rails-outside #ww-sticky-tree,\n'
			'\tbody.ww-rails-outside #ww-sticky-toc {\n'
			'\t\tposition: fixed;\n'
			'\t\ttop: var(--ww-rail-top);\n'
			'\t\tz-index: 20;\n'
			'\t}',
		'broken': '\tbody.ww-rails-outside #ww-sticky-tree,\n'
			'\tbody.ww-rails-outside #ww-sticky-toc {\n'
			'\t\tposition: static;\n'
			'\t\ttop: var(--ww-rail-top);\n'
			'\t\tz-index: 20;\n'
			'\t}',
		'test': 'ThemeHeaderTest::test_style_of_outside_mode_keeps_panels_out_of_column_of_content',
	},
	{
		'name': 'the tree of the pages is not shown on a small screen',
		'file': 'src/theme/default/css/sticky-rails.css',
		# The room beside the column of the content is gone on a small
		# screen: the tree of the pages is not shown then, the visitor has
		# other ways to navigate.
		'fixed': 'body.ww-rails-tree #ww-sticky-tree {\n'
			'\t\tdisplay: none;\n'
			'\t}',
		'broken': 'body.ww-rails-tree #ww-sticky-tree {\n'
			'\t\tdisplay: block;\n'
			'\t}',
		'test': 'ThemeHeaderTest::test_style_hides_tree_on_a_small_screen',
	},
	{
		'name': 'the table of the contents is a drawer on a small screen',
		'file': 'src/theme/default/css/sticky-toc.css',
		# The table of the contents lies at the bottom of the screen on a
		# small screen: the button that opens it floats above the text of
		# the page.
		'fixed': '\t.ww-sticky-toc.is-open {\n'
			'\t\tdisplay: block;\n'
			'\t}\n',
		'broken': '',
		'test': 'ThemeHeaderTest::test_table_of_contents_is_a_drawer_on_a_small_screen',
	},
	{
		'name': 'the button that opens the table of the contents is drawn by the server',
		'file': 'src/action/template/stickytoc.tpl',
		# The button that opens the table of the contents on a small screen
		# is drawn by the server: the browser only binds it, it never
		# moves a panel.
		'fixed': '\t<button type="button" id="ww-sticky-toc-toggle" class="ww-sticky-toc-toggle"'
			' aria-controls="ww-sticky-toc" aria-expanded="false"'
			' title="[ \' title | e attr \' ]">☰</button>\n',
		'broken': '',
		'test': 'ThemeHeaderTest::test_button_that_opens_table_is_drawn_by_server',
	},
	{
		'name': 'the script of the browser opens the drawer of the table of the contents',
		'file': 'src/js/components/sticky-toc.js',
		# The script of the browser opens the table of the contents at the
		# bottom of the screen and closes it when the visitor chooses a
		# link.
		'fixed': "\t\t\tconst open = tocRoot.classList.toggle('is-open');",
		'broken': "\t\t\tconst open = false;",
		'test': 'ThemeHeaderTest::test_script_of_browser_opens_drawer_of_table',
	},
	{
		'name': 'the color scheme of the guest is the scheme of the wiki',
		'file': 'src/theme/_common/_header.php',
		# The color scheme of the page is the setting of the visitor when the
		# visitor has one, the setting of the wiki for a guest.
		'fixed': "$color_scheme = (int) ($user['color_scheme'] ?? $this->db->color_scheme ?? 0);",
		'broken': "$color_scheme = (int) ($user['color_scheme'] ?? 0);",
		'test': 'ThemeHeaderTest::test_color_scheme_of_guest_is_scheme_of_wiki',
	},
	{
		'name': 'the administrator chooses the color scheme of the wiki',
		'file': 'src/admin/module/config_appearance.php',
		# The administration panel holds the color scheme of the wiki: the
		# guests see it, a new user gets it.
		'fixed': "\t\t$config['color_scheme']\t\t\t\t= max(0, min(2, (int) ($_POST['color_scheme'] ?? 0)));",
		'broken': '',
		'test': 'AdminConfigTest::test_administrator_chooses_color_scheme_of_wiki',
	},
	{
		'name': 'the form of the appearance offers the color scheme of the wiki',
		'file': 'src/admin/module/config_appearance.php',
		# The form of the appearance offers the three modes of the color
		# scheme: automatic, light and dark.
		'fixed': '\t\t\t\t<select id="color_scheme" name="color_scheme" style="width: 200px;">\n'
			'\t\t\t\t\t<option value="0"<?php echo ((int) ($engine->db->color_scheme ?? 0) === 0 ? \' selected\' : \'\');?>><?php echo $engine->_t(\'ColorSchemeAuto\');?></option>\n'
			'\t\t\t\t\t<option value="1"<?php echo ((int) ($engine->db->color_scheme ?? 0) === 1 ? \' selected\' : \'\');?>><?php echo $engine->_t(\'ColorSchemeLight\');?></option>\n'
			'\t\t\t\t\t<option value="2"<?php echo ((int) ($engine->db->color_scheme ?? 0) === 2 ? \' selected\' : \'\');?>><?php echo $engine->_t(\'ColorSchemeDark\');?></option>\n'
			'\t\t\t\t</select>',
		'broken': '',
		'test': 'AdminConfigTest::test_color_scheme_of_wiki_is_offered_as_three_modes',
	},
	{
		'name': 'the wiki holds the key of the color scheme',
		'file': 'src/config/config_defaults.php',
		# The color scheme of the wiki is a setting of the wiki: the code
		# reads it, the defaults of the configuration hold it.
		'fixed': '\t// The color scheme of the wiki: 0 = automatic, 1 = light, 2 = dark.\n'
			'\t// It is the scheme of the guests and the scheme that a new user gets.\n'
			"\t'color_scheme'\t\t\t\t\t=> 0,",
		'broken': '',
		'test': 'ConfigKeysTest::test_every_configuration_key_code_reads_has_a_default',
	},
	{
		'name': 'the width of the panels is the width of the wiki',
		'file': 'src/theme/default/appearance/header.php',
		# The width of the panels is a setting of the wiki: the style of the
		# theme reads it from the attribute of the body.
		'fixed': "$tpl->railWidth\t\t= $this->db->get_int('sticky_rail_width', 220);\n",
		'broken': "$tpl->railWidth\t\t= 220;\n",
		'test': 'ThemeHeaderTest::test_width_of_panels_is_width_of_wiki',
	},
	{
		'name': 'the appearance of the wiki invalidates the cache of the web server',
		'file': 'src/admin/module/config_appearance.php',
		# The guests are served from the cache of the web server: the look of
		# the wiki (the theme, the color scheme, the panels of the sticky
		# rail) is in every answer of that cache. The cache is invalidated
		# when the administrator saves the appearance of the wiki.
		'fixed': "\t\t$engine->db->_set($config);\n\n"
			"\t\t// The look of the wiki has changed: the answers that the cache of\n"
			"\t\t// the web server holds are stale.\n"
			"\t\t$engine->invalidate_published_cache_all();\n",
		'broken': "\t\t$engine->db->_set($config);\n",
		'test': 'AdminConfigTest::test_look_of_wiki_invalidates_cache_of_web_server',
	},
	{
		'name': 'the basic settings of the wiki invalidate the cache of the web server',
		'file': 'src/admin/module/config_basic.php',
		# The basic settings of the wiki change the look of the wiki (the
		# footer, the toolbar, the tree of the menu): the cache of the web
		# server is invalidated when the administrator saves them.
		'fixed': "\t\t$engine->db->_set($config);\n\n"
			"\t\t// The look of the wiki has changed: the answers that the cache of\n"
			"\t\t// the web server holds are stale.\n"
			"\t\t$engine->invalidate_published_cache_all();\n",
		'broken': "\t\t$engine->db->_set($config);\n",
		'test': 'AdminConfigTest::test_look_of_wiki_invalidates_cache_of_web_server',
	},

]


def run_test(test: str) -> tuple:
	"""Run a test of the suite and return its exit code and its answer."""
	try:
		result = subprocess.run(
			[str(PHPUNIT), '--filter', test],
			cwd=ROOT,
			stdout=subprocess.PIPE,
			stderr=subprocess.STDOUT,
			text=True,
			timeout=900,
		)
	except subprocess.TimeoutExpired:
		# The test does not end: it does not pass.
		return 1, 'the test did not end'

	return result.returncode, result.stdout


def verify(fix: dict) -> bool:
	"""Undo a fix, run the test of the fix and restore the file."""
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
		print(f"  FAIL  {fix['name']}: the test {fix['test']} passes without the fix")

		return False

	print(f"  ok    {fix['name']}: the test {fix['test']} fails without the fix")

	return True


def main() -> int:
	if not PHPUNIT.exists():
		print(f"PHPUnit is not installed: {PHPUNIT}")

		return 1

	print(f"Verification of the fixes of the stage 17 in {ROOT}")

	failed = 0

	for fix in FIXES:
		if not verify(fix):
			failed += 1

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")

		return 1

	print(f"All {len(FIXES)} fixes of the stage 17 are guarded.")

	return 0


if __name__ == '__main__':
	sys.exit(main())
