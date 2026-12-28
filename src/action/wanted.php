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

$info = <<<EOD
Description:
	Shows pages that do not yet exist and are linked to for some cluster.

	By default it is equal to the current page. To display it for all namespaces, use root page="/".

Usage:
	{{wanted}}

Options:
	[page="Cluster"]
	[max=Number]
EOD;

$load_wanted = function (string $cluster, ?int $limit): array
{
	$pagination	= $this->pagination(0, $limit);
	$wanted		= [];
	$pref		= $this->prefix;

	$selector =
		'SELECT DISTINCT l.to_tag AS wanted_tag ' .
			'FROM ' . $pref . 'page_link l ' .
				'LEFT JOIN ' . $pref . 'page p ON ' .
					'((l.to_tag = p.tag ' .
						'AND l.to_page_id <> 0)) ' .
			'WHERE ' .
				($cluster
					? 'l.to_tag LIKE ' . $this->db->q(Ut::text($cluster) . '/%') . ' AND '
					: '') .
				'p.tag is NULL GROUP BY wanted_tag ';

	// count pages
	$count = $this->db->load_single(
		'SELECT COUNT(*) AS n
		FROM ( ' . $selector . ') AS src'
		, true) ?? [];

	if ($count['n'])
	{
		$pagination = $this->pagination(Ut::integer($count['n']), $limit);

		$wanted = $this->db->load_all(
				$selector .
				'ORDER BY wanted_tag ASC ' .
				$pagination['limit']);
	}

	return [$wanted, $pagination];
};

// set defaults
$help	??= 0;
$page	??= '';
$max	??= null;

if ($help)
{
	$tpl->help	= $this->help($info, 'wanted');
	return;
}

$tag	= $this->unwrap_link(Ut::text($page));
$max	= $max !== null ? Ut::integer($max) : null;

if ($linking_to = $_GET['linking_to'] ?? '')
{
	$tpl->to_target = $this->link('/' . Ut::text($linking_to));

	$linked	= $this->load_pages_linking(Ut::text($linking_to), $tag);

	if ($linked)
	{
		[$pages, $pagination] = $linked;

		foreach ($pages as $page)
		{
			if (!$this->db->hide_locked || $this->has_access('read', Ut::integer($page['page_id'])))
			{
				$tpl->to_l_link = $this->link('/' . Ut::text($page['tag']), '', '/' . Ut::text($page['tag']));
			}
		}
	}
	else
	{
		$tpl->to_none = true;
	}
}
else
{
	[$pages, $pagination] = $load_wanted($tag, $max);

	if ($pages)
	{
		$tpl->enter('w_');
		$tpl->pagination_text	= $pagination['text'];
		$tpl->offset			= Ut::integer($pagination['offset']) + 1;

		$count = 0;

		foreach ($pages as $page)
		{
			$slash		= mb_strrpos(Ut::text($page['wanted_tag']), '/');
			$page_parent	= mb_substr(Ut::text($page['wanted_tag']), 0, $slash === false? 0 : $slash);
			$page_id_parent	= $this->get_page_id($page_parent);

			if (!$this->db->hide_locked || $this->has_access('read', $page_id_parent))
			{
				// update the referrer count for the WantedPage,
				// we need to take pages the user are not allowed to view out of the total
				$count = 0;

				$referrers	= $this->load_pages_linking(Ut::text($page['wanted_tag']), $tag);

				if ($referrers)
				{
					[$ref_pages, $pagination] = $referrers;

					foreach ($ref_pages as $ref_page)
					{
						if (!$this->db->hide_locked || $this->has_access('read', Ut::integer($ref_page['page_id'])))
						{
							$count++;
						}
					}
				}

				// If no pages are referring to the WantedPage
				// it means the referrers are all locked so don't show the link at all
				if ($count > 0)
				{
					$tpl->l_link	= $this->link('/' . Ut::text($page['wanted_tag']));
					$tpl->l_href	= $this->href('', '', ['linking_to' => $page['wanted_tag']]);
					$tpl->l_count	= $count;
				}
			}
		}

		$tpl->leave();

		if (!$count)
		{
			$tpl->none = true;
		}
	}
	else
	{
		$tpl->none = true;
	}
}
