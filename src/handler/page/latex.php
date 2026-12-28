<?php

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The fragment runs in the scope of the engine of the wiki.
 *
 * @var Wacko                      $this
 */

// redirect to show method if page don't exist
if (!$this->page)
{
	$this->http->redirect($this->href());
}

if ($this->has_access('read'))
{
	if (!$this->page)
	{
		echo $this->_t('DoesNotExists') . ' ' .
			Ut::perc_replace($this->_t('PromptCreate'), $this->href('edit', '', '', true));
	}
	else
	{
		// comment header?
		if ($this->page['comment_on_id'])
		{
			$comment_on = $this->load_page('', Ut::integer($this->page['comment_on_id']), null, null, LOAD_META) ?? [];
			$message = $this->msg_is_comment_on(
				Ut::text($comment_on['tag'] ?? ''),
				Ut::text($comment_on['title'] ?? ''),
				Ut::text($this->page['user_name'] ?? ''),
				Ut::text($this->page['modified'] ?? ''));
			$this->show_message($message, 'comment-info');
		}

		if (!$this->page['latest'])
		{
			echo '<div class="revision-info">' .
				Ut::perc_replace($this->_t('RevisionHint'), $this->href(), $this->tag, $this->sql_time_format(Ut::text($this->page['modified'] ?? '')), $this->user_link(Ut::nullable_text($this->page['user_name'] ?? null), true, false)) .
				'</div>';
		}

		// display page
		$this->context[++$this->current_context] = $this->tag;

		$data = $this->format(Ut::text($this->page['body'] ?? ''), 'latex');

		echo '<pre class="code">' . $data . '</pre>';

		$this->current_context--;
	}
}
else
{
	$this->http->redirect($this->href());
}
