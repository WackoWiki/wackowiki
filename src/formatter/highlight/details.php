<?php

/**
 * The fragment runs in the scope of the engine of the wiki.
 *
 * @var Wacko                      $this
 * @var \Templatest\TemplatestUser $tpl
 * @var string                    $text
 * @var array<string, mixed>      $options
 */

if (!defined('IN_WACKO'))
{
	exit;
}

/*
	%%(details
		[title="Title"]
		[open=0|1]
		)
	content
	%%
*/

// defaults
$options['title']	??= null;
$options['open']	??= 0;

$options['tpl'] = true;

$title	= $options['title'] ?? $this->_t('ShowHideDetails');
$open	= $options['open'] ? ' open' : '';

$tpl->open		= $open;
$tpl->s_title	= $title;
$tpl->include	= include Ut::file_path(FORMATTER_DIR, 'wiki.php');
