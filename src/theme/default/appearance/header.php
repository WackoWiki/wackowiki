<?php
/*
 Default theme.
 Common header file.
*/

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The fragment runs in the scope of the engine of the wiki.
 *
 * @var Wacko                      $this
 * @var \Templatest\TemplatestUser $tpl
 */

// The settings of the panels of the visitor: the settings of the visitor
// when the visitor is a registered user, the settings of the wiki for a
// guest. The visitor changes their own settings in the tab of the
// navigation of their settings.
$user			= $this->get_user();

$rails			= Ut::integer(($user['sticky_rails'] ?? $this->db->sticky_rails ?? 0));
$rail_mode		= Ut::integer(($user['sticky_rail_mode'] ?? $this->db->sticky_rail_mode ?? 0));
$toc			= Ut::integer(($user['sticky_toc'] ?? $this->db->sticky_toc ?? 1));
$tree			= Ut::integer(($user['sticky_tree'] ?? $this->db->sticky_tree ?? 1));
$toc_neighbours	= Ut::integer(($user['sticky_toc_neighbours'] ?? $this->db->sticky_toc_neighbours ?? 5));
$toc_comments	= Ut::integer(($user['sticky_toc_comments'] ?? $this->db->sticky_toc_comments ?? 1));
$tree_parent	= Ut::integer(($user['sticky_tree_parent'] ?? $this->db->sticky_tree_parent ?? 1));
$tree_siblings	= Ut::integer(($user['sticky_tree_siblings'] ?? $this->db->sticky_tree_siblings ?? 1));
$tree_children	= Ut::integer(($user['sticky_tree_children'] ?? $this->db->sticky_tree_children ?? 1));
$tree_ancestors	= Ut::integer(($user['sticky_tree_ancestors'] ?? $this->db->sticky_tree_ancestors ?? 0));

// The settings of the table of contents: the script of the browser reads
// them from the attributes of the body.
$tpl->tocNeighbours	= $toc_neighbours;
$tpl->tocMin		= $this->db->get_int('sticky_toc_min', 2);
$tpl->tocComments	= $toc_comments;

// The width of the panels: a setting of the wiki, the style of the theme
// reads it from the attribute of the body.
$tpl->railWidth		= $this->db->get_int('sticky_rail_width', 220);

if ($this->method == 'show'
	&& $rails
	&& $this->page
	&& empty($this->page['comment_on_id']))
{
	// the mode of the rails: 0 = automatic, 1 = outside, 2 = inside
	if ($rail_mode === 0)
	{
		// automatic: the rails outside the column of the content when the
		// page is boxed, the rails inside the column when the visitor wants
		// a wide screen
		$rail_mode = (!empty($user['widescreen_mode']) || !empty($this->db->widescreen)) ? 2 : 1;
	}

	// The classes of the body: the mode of the layout and the panels that
	// the visitor wants to see. The template places the panels inside the
	// column of the content, the style of the theme gives them their place.
	$rail_classes = [$rail_mode === 2 ? 'ww-rails-inside' : 'ww-rails-outside'];

	// the style of the rails: the theme loads it in one place only
	$this->add_html('header',
		'<link rel="stylesheet" href="' . $this->db->theme_url . 'css/sticky-rails.css">'
	);

	// the tree of the pages: the tree is drawn by the server
	if ($tree)
	{
		$rail_classes[] = 'ww-rails-tree';

		$tpl->stickyTree = $this->action('stickytree', [
			'parent'	=> $tree_parent,
			'siblings'	=> $tree_siblings,
			'children'	=> $tree_children,
			'ancestors'	=> $tree_ancestors,
			// the depth of the tree is a setting of the wiki, it is not a
			// setting of the visitor
			'depth'		=> $this->db->get_int('sticky_tree_depth', 1),
			'title'		=> 1,
			'nomark'	=> 1,
		]);
	}

	// the table of contents: the table is drawn by the server, the script
	// of the browser only adds the active state to it
	if ($toc)
	{
		$rail_classes[] = 'ww-rails-toc';

		$this->add_html('header',
			'<link rel="stylesheet" href="' . $this->db->theme_url . 'css/sticky-toc.css">'
		);
		$this->add_html('header',
			'<script defer src="' . $this->db->base_path . 'js/components/sticky-toc.js"></script>'
		);

		$tpl->stickyToc = $this->action('stickytoc', [
			'from'		=> 'h2',
			'to'		=> 'h6',
			// the table is shown when the page has at least this many
			// headings: the setting is one of the wiki
			'min'		=> $this->db->get_int('sticky_toc_min', 2),
			// the button that opens the table on a small screen: the
			// server draws it, the script of the browser binds it
			'toggle'	=> 1,
		]);
	}

	$tpl->railsClass = implode(' ', $rail_classes);
}

// the common header of the themes: it reads the additions of the head
require Ut::file_path(THEME_DIR, '_common/_header.php');

// user lang dir
if ($this->get_direction($this->page_lang) != $this->user_lang_dir)
{
	$tpl->dir				= ' dir="' . $this->user_lang_dir . '"';
}

// site logo and title
if ($this->db->site_logo && $this->db->logo_display >= 1)
{
	$tpl->site_logo			= true;
	$tpl->site_logo_path	= $this->db->base_path . Ut::file_path(IMAGE_DIR, $this->db->site_logo);
}

if (   $this->db->logo_display == 0
	|| $this->db->logo_display == 2
	#|| (!$this->db->site_logo && $this->db->logo_display >= 1)
)
{
	$tpl->site_title		= true;
}

if (    @$this->page['tag'] !== $this->db->root_page
	|| (@$this->page['tag']  == $this->db->root_page && $this->method != 'show'))
{
	$tpl->site_link			= true;
	$tpl->site_clink		= true;
}

// if user is logged in, shows 'UserName'
if ($logged_in = $this->get_user())
{
	$tpl->enter('uare_');
	$user_name				= $this->get_user_name() ?? '';
	$tpl->link				= $this->link($this->db->users_page . '/' . $user_name, '', $user_name);
	$tpl->account			= $this->compose_link_to_page($this->db->account_page, '', $this->_t('AccountText'), $this->_t('AccountTip'));
	$tpl->logout			= $this->href('', $this->db->login_page, ['action' => 'logout']);

	if ($this->is_admin())
	{
		$tpl->ap_link	= $this->href('', 'admin.php', [], false, '', false);
	}

	$tpl->leave(); // uare_
}
// else shows login's controls
else
{
	// show register / login link
	$tpl->login_link		= $this->compose_link_to_page($this->db->login_page, '', $this->_t('LoginLink'), '');

	if ($this->db->allow_registration)
	{
		$tpl->login_reg_link = $this->compose_link_to_page($this->db->registration_page, '', $this->_t('RegistrationLink'));
	}
}

$max_items	= $logged_in ? $logged_in['menu_items'] : $this->db->menu_items;
$i			= 0;

$tpl->enter('menu_');

foreach ((array) $this->get_menu() as $menu_item)
{
	if ($i++ == $max_items)
	{
		// start dropdown menu for bookmarks over max_items
		$tpl->leave(); // menu_
		$tpl->enter('dropmenu_menu_');
	}

	$tpl->commit = true;

	if (isset($this->page['page_id']) && $this->page['page_id'] == $menu_item[0])
	{
		$tpl->active_item	= $menu_item[1];
	}
	else
	{
		$tpl->item_link		= $this->format(Ut::text($menu_item[2]), 'post_wacko');
	}
}

$tpl->leave(); // menu_ / dropmenu_menu_

if ($logged_in)
{
	// determines what it should show: "add to menu" or "remove from menu" icon
	if (isset($this->page['page_id']) && !in_array($this->page['page_id'], (array) $this->get_menu_links()))
	{
		$tpl->addmark_href		= $this->href('', '', ['addbookmark' => 1]);
	}
	else if (!$this->get_menu_default())
	{
		$tpl->removemark_href	= $this->href('', '', ['removebookmark' => 1]);
	}
}

// defining tabs constructor
//	$image =
//		0 text only,
//		1 image only,
//		2 image and text
$echo_tab = function (
	string $method,
	string $hint,
	string $title,
	int $image,
	string $tab_class = '',
	string $access_key = '',
	?string $attr = null,
	array|string|null $params = null
) use (&$tpl): void
{
	$tpl->class = $tab_class ?: ('m-' . Ut::text($method));

	if ($this->method === $method)
	{
		$tpl->active = ' active';
		$tpl->enter('in_');
	}
	else
	{
		$tpl->enter('out_');
		$tpl->method	= ($method == 'show' ? $this->href() : $this->href(Ut::text($method), '', $params));
		$tpl->hint		= $this->_t(Ut::text($hint));
		$tpl->attr		= $attr;

		if ($access_key !== '')
		{
			$tpl->key = $access_key;
		}
	}

	$image == 1 || $tpl->t_title	= $this->_t(Ut::text($title));
	$image == 0 || $tpl->t_im_title	= $this->_t(Ut::text($title));
	$tpl->leave(); // in_ / out_
};

$tpl->enter('tab_');

$echo_tab('show', 'ShowTip', 'ShowText', 1, '', 'v');

if (!$this->page)
{
	if ($this->has_access('create') || $this->is_admin())
	{
		$echo_tab('edit', 'EditTip', 'EditText', 1, '', 'e');
		$echo_tab('new', 'CreateNewPageTip', 'CreateNewPageText', 1, '', 'n');
	}
}
else
{
	$readable = $this->has_access('read');
	// to pass as $params in $echo_tab()
	$revision = isset($this->page['revision_id']) ? ['revision_id' => $this->page['revision_id']] : null;

	// edit or source tab
	if ($this->is_admin()
		|| ($this->forum
			? ($this->is_owner() || $this->is_moderator()) && Ut::integer($this->page['comments']) == 0
			: $this->has_access('write')))
	{
		$echo_tab('edit', 'EditTip', 'EditText', 1, '', 'e');
	}
	else if ($readable
		&& ((	$this->db->source_handler == 2 && $this->get_user())
		||		$this->db->source_handler == 1)
	)
	{
		$echo_tab('source', 'SourceTip', 'SourceText', 1, '', 'e', '', $revision);
	}

	if (!$this->page['revisions'])
	{
		// no revisions - nothing to show
		$this->hide_revisions = true;
	}

	// revisions tab
	if ($readable && !$this->hide_revisions)
	{
		$echo_tab('revisions', 'RevisionTip', 'RevisionText', 1, '', 'r');
	}

	// properties tab
	if (!$this->forum && ($this->is_owner()) || $this->is_admin())
	{
		$echo_tab('properties', 'PropertiesTip', 'PropertiesText', 1, '', 's');
	}

	// show more tab
	$tpl->leave(); // tab_
	$tpl->enter('droptab_tab_');

	// print tab
	if ($readable)
	{
		$echo_tab('print', 'PrintVersion', 'PrintText', 2, '', 'v', ' target="_blank" rel="noopener"', $revision);
	}

	// create tab
	if ($this->has_access('create') || $this->is_admin())
	{
		$echo_tab('new', 'CreateNewPageTip', 'CreateNewPageText', 2, '', 'n');
	}

	// clone tab
	if ($this->has_access('create') || $this->is_admin())
	{
		$echo_tab('clone', 'ClonePage', 'CloneText', 2, '', '');
	}

	// remove tab
	if ($this->is_admin()
		|| (!$this->db->remove_onlyadmins
			&& ($this->forum ? $this->is_owner() && Ut::integer($this->page['comments']) == 0 : $this->is_owner())))
	{
		$echo_tab('remove', 'DeleteTip', 'DeleteText', 2, '', '');
	}

	// rename tab
	if ($this->is_admin() || ($this->is_owner()
		&& (!$this->forum || $this->page['comments'])))
	{
		$echo_tab('rename', 'RenameTip', 'RenameText', 2, '', '');
	}

	// moderation tab
	if ($readable && ($this->is_moderator() || $this->is_admin()))
	{
		$echo_tab('moderate', 'ModerateTip', 'ModerateText', 2, '', 'm');
	}

	// permissions tab
	if (!$this->forum && ($this->is_owner() || $this->is_admin()))
	{
		$echo_tab('permissions', 'AclTip', 'AclText', 2, '', 'a');
	}

	// categories tab
	if ($this->is_owner() || $this->is_admin())
	{
		$echo_tab('categories', 'CategoriesTip', 'CategoriesText', 2, '', 'c');
	}

	// referrers tab
	if ($readable)
	{
		$echo_tab('referrers', 'ReferrersTip', 'ReferrersText', 2, '', 'l');
	}

	// watch tab
	if ($logged_in)
	{
		if ($this->is_watched)
		{
			$echo_tab('watch', 'RemoveWatch', 'UnwatchText', 2, 'watch-off', 'w');
		}
		else
		{
			$echo_tab('watch', 'SetWatch', 'WatchText', 2, 'watch-on', 'w');
		}
	}

	// review tab
	if (!$this->forum && $readable && $this->db->review && $this->is_reviewer())
	{
		if ($this->page['reviewed'])
		{
			$echo_tab('review', 'RemoveReview', 'Reviewed', 2, 'review2', 'z');
		}
		else
		{
			$echo_tab('review', 'SetReview', 'Review', 2, 'review1', 'z');
		}
	}

	// attachments tab
	if ($readable
		&& ((	$this->db->attachments_handler == 2 && $logged_in)
			||	$this->db->attachments_handler == 1))
	{
		$echo_tab('attachments', 'FilesTip', 'FilesText', 2, '', 'f');
	}

	// upload tab
	if ($this->can_upload())
	{
		$echo_tab('upload', 'UploadFiles', 'UploadFile', 2, '', 'u');
	}
}

$tpl->leave(); // droptab_tab_

$tpl->search		= $this->href('', $this->db->search_page);
$tpl->breadcrumbs	= $this->get_page_path(null, false, ' &gt; ', true, true);
# $tpl->usertrail	= $this->get_user_trail(true, ' &gt; ', true, $size = 8);

if (!isset($this->sess->php_version))
{
	if (version_compare(PHP_VERSION, PHP_MIN_VERSION) < 0)
	{
		$this->set_message($this->_t('ErrorMinPHPVersion'), 'error');
	}

	$this->sess->php_version = 1;
}

// here we show messages
foreach ($this->output_messages(false) as $message)
{
	$tpl->msg_one_data = $message;
}
