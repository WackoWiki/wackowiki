<?php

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

// The handler declares the two helpers of the rename in the global scope.
// The file is included by every request, a process that answers more than
// one request must not declare the functions twice. The declaration stands
// before the body of the handler: the body calls the helpers.
if (!function_exists('recursive_move'))
{
	/**
	 * The move of the pages of a cluster.
	 *
	 * @param Wacko	$engine	The engine of the wiki.
	 * @param string|null	$root		The name of the cluster.
	 * @param string		$new_root	The new name of the cluster.
	 * @param \Templatest\TemplatestUser	$log	The log of the rename.
	 */
	function recursive_move(Wacko &$engine, ?string $root, string $new_root, \Templatest\TemplatestUser $log): void
	{
		$new_root	= mb_trim($new_root, '/');

		if ($root == '/')
		{
			exit; // who and where did intend to move root???
		}

		// FIXME: missing $owner_id -> rename_global_acl || owner
		$_root		= (string) $root;
		$pages		= $engine->db->load_all(
						'SELECT page_id, tag, page_lang ' .
						'FROM ' . $engine->prefix . 'page ' .
						'WHERE (tag LIKE ' . $engine->db->q($_root . '/%') . ' ' .
							'OR tag = ' . $engine->db->q($_root) . ') ' .
						'AND comment_on_id = 0');

		foreach ($pages as $page)
		{
			$log->log_n_h	= $page['tag'];

			// $new_tag = str_replace( $root, $new_root, $page['tag'] );
			$new_tag = (string) preg_replace('/' . preg_quote($_root, '/') . '/', preg_quote($new_root), Ut::text($page['tag']), 1);

			// FIXME: preg_quote is not universally suitable for escaping the replacement string. A single . will become \. and the preg_replace call will not undo the escaping.
			$new_tag = stripslashes($new_tag);

			move($engine, $page, $new_tag, $log);
		}
	}
}

if (!function_exists('move'))
{
	/**
	 * The move of a page.
	 *
	 * @param Wacko					$engine	The engine of the wiki.
	 * @param array<string, mixed>	$old_page	The row of the page that is moved.
	 * @param string					$new_tag	The new name of the page.
	 * @param \Templatest\TemplatestUser	$log	The log of the rename.
	 */
	function move(Wacko &$engine, array $old_page, string $new_tag, \Templatest\TemplatestUser $log): void
	{
		$user		= $engine->get_user();
		$user_id	= $engine->get_user_id();
		// The name of the page that is moved: the row of the page holds
		// the name as a text.
		$old_tag	= Ut::text($old_page['tag']);

		if ($engine->check_acl(Ut::text(($user['user_name'] ?? '')), $engine->db->rename_global_acl)
		|| $engine->get_page_owner_id(Ut::integer($old_page['page_id'])) == $user_id)
		{
			if (!preg_match('/^([' . $engine::PATTERN['TAG_P'] . ']+)$/u', $new_tag))
			{
				$log->log_n_l_message = $engine->_t('InvalidWikiName');
			}
			else if ($error = $engine->check_page_tag_length($new_tag))
			{
				// The name of the page is too long: the page keeps its
				// name.
				$log->log_n_l_message = $error;
			}
			else if ($old_tag == $new_tag)
			{
				$log->log_n_l_message = Ut::perc_replace($engine->_t('AlreadyNamed'), '<strong>' . $engine->link($new_tag) . '</strong>');
			}
			else
			{
				if ($engine->load_page($new_tag, 0, null, LOAD_CACHE, LOAD_META))
				{
					$log->log_n_l_message = Ut::perc_replace($engine->_t('AlreadyExists'), '<strong>' . $engine->link($new_tag) . '</strong>');
				}
				else
				{
					// rename page
					$need_redirect = @$_POST['redirect'] == 'on';

					if (!$need_redirect)
					{
						if ($engine->remove_referrers($old_tag))
						{
							$log->log_n_l_message = $engine->_t('ReferrersRemoved');
						}
					}

					if ($engine->rename_page($old_tag, $new_tag))
					{
						$log->log_n_l_message = $engine->_t('PageRenamed');
					}

					// The core forgets the name of the old page itself.

					$engine->clear_cache_wanted_page($new_tag);

					if ($need_redirect)
					{
						$engine->cache_wanted_page($old_tag);

						if ($engine->save_page($old_tag, '{{redirect page="/' . $new_tag . '"}}', '', $engine->_t('RedirectedTo') . ' ' . $new_tag))
						{
							$log->log_n_l_message = Ut::perc_replace($engine->_t('RedirectCreated'), $engine->link('/' . $old_tag));
							// TODO: clone and set ACLs for non-public pages
							$engine->set_noindex($engine->get_page_id($old_tag));
						}

						$engine->clear_cache_wanted_page($old_tag);
					}

					$log->log_n_l_message = $engine->_t('NewNameOfPage') . $engine->link('/' . $new_tag);

					// log event
					$engine->log(3, Ut::perc_replace($engine->_t('LogRenamedPage', SYSTEM_LANG), $old_tag, $new_tag) .
						($need_redirect? $engine->_t('LogRenamedPage2', SYSTEM_LANG) : ''));
				}
			}
		}
	}
}

$this->ensure_page();

$tpl->page = $this->compose_link_to_page($this->tag, '', '');

if ($user = $this->get_user())
{
	$user_name	= mb_strtolower($this->get_user_name() ?? '');
	$user_id	= $this->get_user_id();
	$registered	= true;
}
else
{
	$user_name	= GUEST;
	$registered	= false;
}

if ($registered
	&&
	($this->check_acl($user_name, $this->db->rename_global_acl)
		|| $this->get_page_owner_id(Ut::integer($this->page['page_id'] ?? 0)) == $user_id)
)
{
	if (!$this->page)
	{
		$tpl->message = $this->_t('DoesNotExists') . ' ' .
			Ut::perc_replace($this->_t('PromptCreate'), $this->href('edit', '', '', true));
	}
	else
	{
		if (@$_POST['_action'] === 'rename_page')
		{
			$log		= $tpl->massLog();

			if (!$log instanceof \Templatest\TemplatestUser)
			{
				throw new RuntimeException('The rename log template is not available.');
			}

			$new_tag	= $_POST['new_tag'] ?? '';
			$old_tag	= $this->page['tag'];

			// CamelCase each segment if it contains spaces
			if ($new_tag !== '')
			{
				$new_tag = mb_trim(Ut::text($new_tag), '/ ');   // clean outer slashes/spaces

				$parts = explode('/', $new_tag);
				foreach ($parts as &$part)
				{
					$part = mb_trim($part);   // clean each segment

					// Only uppercase when there are at least two words separated by space(s)
					if (preg_match('/^\w+( +\w+)+$/u', $part))
					{
						$part = utf8_ucwords($part);
					}
				}
				unset($part);

				$new_tag = implode('/', $parts);
			}

			$selected_subpages	= Ut::array($_POST['selected_subpages'] ?? []);
			$is_selective		= isset($_POST['selectiverename']) && !empty($selected_subpages);
			$is_mass			= isset($_POST['massrename']);

			// Only validate new root tag when we are actually moving the root page
			if (!$is_selective)
			{
				// full validation when moving the root page itself
				if ($error = $this->sanitize_new_page_tag($new_tag, $this->tag))
				{
					$this->set_message($error, 'error');
					$this->reload_me();
				}
			}
			else
			{
				// selective mode: allow empty (root) or existing cluster
				if ($new_tag !== '' && $new_tag !== $old_tag)
				{
					// basic format check only
					if (!preg_match('/^([' . $this::PATTERN['TAG_P'] . '\/]+)$/u', $new_tag))
					{
						$this->set_message($this->_t('InvalidWikiName'), 'error');
						$this->reload_me();
					}
				}
			}

			// The name of the page is long: the page is renamed, the
			// visitor gets a warning about the name and about the address
			// of the page.
			if ($warning = $this->check_page_tag_length_warning($new_tag))
			{
				$this->set_message($warning, 'note');
			}

			// rename single page
			if (empty($selected_subpages) && !$is_mass)
			{
				$log->mode      = $this->_t('RenamePage');
				$log->log_n_h   = $this->tag;

				move($this, $this->page, $new_tag, $log);
			}
			// massrename all sub-pages
			else if ($is_mass)
			{
				$log->mode		= $this->_t('MassRenaming');
				recursive_move($this, $this->tag, $new_tag, $log);
			}
			// selected sub-pages only
			else if ($is_selective)
			{
				$log->mode = $this->_t('SubpagesRenaming');

				foreach ($selected_subpages as $sub_tag)
				{
					if ($sub_page = $this->load_page(Ut::text($sub_tag), 0, null, LOAD_CACHE, LOAD_META))
					{
						$log->log_n_h = $sub_page['tag'];

 						if ($new_tag === '' || $new_tag === '/')
						{
							// move to root: keep only the last segment
							$new_sub_tag = mb_substr(Ut::text($sub_page['tag']), mb_strrpos(Ut::text($sub_page['tag']), '/') + 1);
						}
						else
						{
							// normal prefix replacement
							$new_sub_tag = (string) preg_replace(
								'/^' . preg_quote(Ut::text($old_tag), '/') . '/',
								preg_quote($new_tag, '/'),
								Ut::text($sub_page['tag']),
								1
							);
							$new_sub_tag = stripslashes($new_sub_tag);
						}

						move($this, $sub_page, $new_sub_tag, $log);
					}
				}
			}

			// The name of the page is in the feed of the changes: the feed
			// must know the new name of the page, the old name leads to a
			// page that does not exist any more.
			$this->write_feeds(false, 0, $new_tag);

			$this->db->invalidate_sql_cache();
			$this->update_sitemap();

			$this->set_message((string) $log, 'success');
			$this->http->redirect($this->href('', $new_tag));   // redirect to new parent
		}
		else
		{
			// form display
			if ($this->db->multilanguage)
			{
				$tpl->l_language	= $this->language_name($this->page_lang);
				$tpl->l_lang		= $this->page_lang;
			}

			$tpl->enter('f_');

			// show rename form
			$tpl->tag	= $this->tag;

			if ($this->db->default_rename_redirect)
			{
				$tpl->checked	= ' checked';
			}

			if ($this->check_acl($user_name, $this->db->rename_global_acl))
			{
				$tpl->global = true;
			}

			// show backlinks
			$tpl->backlinks	= $this->action('backlinks', ['nomark' => 0]);

			// show sub-pages
			$tpl->tree = $this->action('tree', [
				'depth'			=> 5,
				'select_mode'	=> true,
				'nomark'		=> 0
			]);

			$tpl->leave();	// f_
		}
	}
}
else
{
	$tpl->denied = true;
}
