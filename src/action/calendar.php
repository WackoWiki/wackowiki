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

/* stylesheet parameters:
	.calendar			(table container class)
	.calendar-month		(month heading format)
	.calendar th		(day of week headings)
	.calendar td
	.calendar-hl		(highlight)
*/

$info = <<<EOD
Description:
	Displays a monthly calendar.

Usage:
	{{calendar}}

Options:
	[year=2012|2013...]
		year to display
	[month=1|2|...]
		month to display
	[highlight=today|1|2|...]
		date to highlight
	[daywidth=3]
		length of weekday name
	[range=1|2|...]
		number of month displayed starting with "month to display" parameter
	[firstday=0|1]
		week starts on: 0 - Sunday, 1 - Monday
EOD;

// set defaults
$days			??= '';
$daywidth		??= '';
$firstday		??= 1;
$help			??= 0;
$highlight		??= 'today';
$month			??= '';
$range			??= 1;
$year			??= '';

if ($help)
{
	$tpl->help	= $this->help($info, 'calendar');
	return;
}

$time			= time();
$current_year	= (int) date('Y', $time);
$current_month	= (int) date('n', $time);
$current_day	= (int) date('j', $time);
$year = is_int($year) ? $year : (is_numeric($year) ? (int) $year : $current_year);
$month = is_int($month) ? $month : (is_numeric($month) ? (int) $month : $current_month);
$range = is_int($range) ? $range : (is_numeric($range) ? (int) $range : 1);
$firstday = is_int($firstday) ? $firstday : (is_numeric($firstday) ? (int) $firstday : 1);
$daywidth = is_int($daywidth) ? $daywidth : (is_numeric($daywidth) ? (int) $daywidth : 0);
$highlight = Ut::text($highlight);

if (!$year)
{
	$year = $current_year;
}

if (!$month)
{
	$month = $current_month;
}

// TODO: missing context -> year, month
if ($highlight == 'today')
{
	$days = [$current_day => [null, null, (string) $current_day]];
}
else if ($highlight)
{
	$hdays = [];

	foreach (explode(',', $highlight) as $hl)
	{
		$hl = trim($hl);
		$day = is_numeric($hl) ? (int) $hl : 0;

		if ($day)
		{
			$hdays[$day] = [null, null, $hl];
		}
	}

	$days = $hdays;
}

$days = is_array($days) ? $days : [];

if (!$daywidth)
{
	$daywidth = 2;
}

if (($range > 1) && ($month > 1))
{
	$_range = $range + $month - 1;
}
else if (($range == 1) || ($month > 1))
{
	$_range = $month;
}
else
{
	$_range = $range;
}

$generate_calendar = function (int $year, int $month, array $days = [], int $day_name_length = 3, ?string $month_href = null, int $first_day = 0, array $pn = []) use (&$tpl)
{
	$first_of_month = gmmktime(0, 0, 0, $month, 1, $year) ?: 0;
	// remember that mktime will automatically correct if invalid dates are entered
	// for instance, mktime(0,0,0,12,32,1997) will be the date for Jan 1, 1998
	// this provides a built-in "rounding" feature to generate_calendar()

	$day_names = []; // generate all the day names according to the current locale

	$day_pattern = ($day_name_length == 2
		? 'cccccc'	// cccccc - 2-letter textual day name
		: 'ccc');	// ccc    - 3-letter textual day name, see https://unicode-org.github.io/icu/userguide/format_parse/datetime/

	for ($n = 0, $t = (3 + $first_day) * DAYSECS; $n < 7; $n++, $t += DAYSECS) // January 4, 1970 was a Sunday
	{
		$day_names[$n] = mb_ucfirst($this->date_format($t, $day_pattern));
	}

	[$year, $month_name]	= explode(',', $this->date_format($first_of_month, 'yyyy,LLLL'));
	$weekday				= date('w', $first_of_month);

	$weekday	= ($weekday + 7 - $first_day) % 7; // adjust for $first_day
	$title		= Ut::html(mb_ucfirst($month_name)) . NBSP . $year;
	// begin calendar

	// TODO: fix navigation array handling
	$prev = is_string($pn[0] ?? null) ? $pn[0] : '';
	$pl = is_string($pn[1] ?? null) ? $pn[1] : '';
	$next = is_string($pn[0] ?? null) ? $pn[0] : '';
	$nl = is_string($pn[1] ?? null) ? $pn[1] : ''; // previous and next links, if applicable

	if ($prev)
	{
		$tpl->p_text	= ($pl ? '<a href="' . Ut::html($pl) . '">' . $prev . '</a>' : $prev);
		$tpl->p_class	= 'calendar-prev';
	}

	if ($next)
	{
		$tpl->n_text	= ($nl ? '<a href="' . Ut::html($nl) . '">' . $next . '</a>' : $next);
		$tpl->n_class	= 'calendar-next';
	}

	$tpl->title		= ($month_href ? '<a href="' . Ut::html($month_href) . '">' . $title . '</a>' : $title);
	$tpl->href		= $month_href;

	if ($day_name_length)
	{
		// if the day names should be shown ($day_name_length > 0)
		// if day_name_length is > 3, the full name of the day will be printed
		foreach ($day_names as $d)
		{
			$tpl->h_abbr	= $d;
			$tpl->h_day		= $day_name_length < 4 ? mb_substr($d, 0, $day_name_length) : $d;
		}
	}

	if ($weekday > 0)
	{
		$tpl->first_colspan	= $weekday; // initial 'empty' days
	}

	$tpl->enter('d_');

	for ($day = 1, $days_in_month = (int) gmdate('t', $first_of_month); $day <= $days_in_month; $day++, $weekday++)
	{
		$day_data = $days[$day] ?? null;

		if (is_array($day_data))
		{
			$link = is_string($day_data[0] ?? null) ? $day_data[0] : '';
			$class = is_string($day_data[1] ?? null) ? $day_data[1] : '';
			$content_value = $day_data[2] ?? null;
			$content = is_string($content_value)
				? $content_value
				: (is_int($content_value) ? (string) $content_value : '');

			if (is_null($content_value))
			{
				$content = (string) $day;
			}

			$tpl->class		= $class	? ' class="' . Ut::html($class) . '"' : '';
			$content		= $link		? '<a href="' . Ut::html($link) . '">' . $content . '</a>' : $content;
			$tpl->content	= '<span class="calendar-hl">' . $content . '</span>';
		}
		else
		{
			$tpl->content = $day;
		}

		if ($weekday == 7)
		{
			$weekday	= 0; // start a new week
			$tpl->next	= true;
		}
	}

	$tpl->leave();	//	d_

	if ($weekday != 7)
	{
		$tpl->last_colspan	= (7 - $weekday); // remaining 'empty' days
	}
};

$save	= $this->set_language($this->user_lang, true);
$n		= 1;

for ($month; $month <= $_range; $month++)
{
	$tpl->enter('m_month_');

	// set highlight context. The day "today" belongs to the month of the
	// calendar of the visitor, a day that the visitor names belongs to
	// the month that the calendar shows.
	$_days = ($highlight == 'today' && ($month != $current_month || $year != $current_year))
				? []
				: $days;

	$generate_calendar($year, $month, $_days, $daywidth, null, $firstday, []);

	if ($n % 3 == 0 && $month < $_range)
	{
		$tpl->next = true;
	}

	$tpl->leave();	//	m_month_
	$n++;
}

$this->set_language($save, true);
