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

/*
 * scheduler action:
 * https://wackowiki.org/doc/Dev/PatchesHacks/Scheduler
 * modify the script for your needs, please contribute your improvements
 *
 * {{scheduler mode="[day|month|default]"]}}
 *
 * requires scheduler table in MySQL-Database
 * uses 2022-01-01 format
 */

$prefix = $this->prefix;

$create_table = function() use ($prefix): void
{
	$this->db->sql_query(
		"CREATE TABLE IF NOT EXISTS {$prefix}scheduler (
			scheduler_id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
			user_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
			date VARCHAR(10) NOT NULL DEFAULT '',
			schedule TEXT,
		PRIMARY KEY (scheduler_id),
		KEY idx_user_id (user_id),
		KEY idx_date (date),
		UNIQUE KEY idx_time (user_id, date)
	);");
};

// FIXME: leading zero patch
$zero_prefix = function(int|string $string): string
{
	$number = (int) $string;

	return
		(in_array($number, range(1, 9), true)
			? '0'
			: '') .
		$number;
};

$weekdays = function(string $pattern = 'EEEE'): array
{
	$formatter = new IntlDateFormatter(
		$this->get_user()['user_lang'] ?? $this->lang['locale'] ?? 'en',
		IntlDateFormatter::NONE,
		IntlDateFormatter::NONE,
		'UTC',
		IntlDateFormatter::GREGORIAN,
		$pattern
	);

	return array_map(
		function(int $dow) use ($formatter): string {
			return (string) $formatter->format((int) strtotime('next Sunday +' . $dow . ' days'));
		},
		[2, 3, 4, 5, 6, 7, 1] #range(1, 7)
	);
};

$months = function(string $pattern = 'MMMM'): array
{
	$formatter = IntlDateFormatter::create(
		$this->get_user()['user_lang'] ?? $this->lang['locale'] ?? 'en',
		IntlDateFormatter::LONG,
		IntlDateFormatter::NONE,
		'UTC',
		IntlDateFormatter::GREGORIAN,
		$pattern
	);

	// the formatter could not be built: the wiki has no name of the locale
	if ($formatter === null)
	{
		return [];
	}

	return array_map(
		function(int $m) use ($formatter): string {
			return (string) $formatter->format((int) mktime(0, 0, 0, $m, 2, 1970));
		},
		range(1, 12)
	);
};

// get the last day of the month
$get_last_day_of_month	= function (int $mon, int $year): int
{
	$tday = 28;

	for (; $tday <= 31; $tday++)
	{
		$tdate = getdate((int) mktime(0, 0, 0, $mon, $tday, $year));

		if ($tdate['mon'] != $mon)
		{
			break;
		}
	}

	$tday--;
	return $tday;
};

$mode_month		= 'month';
$mode_day		= 'day';
$mode_default	= 'default';
$mod_selector	= 'mode';
$today_date		= date('Y-m-d', time());

$mode			= is_string($_GET[$mod_selector] ?? null) ? $_GET[$mod_selector] : $mode_default;
$date			= is_string($_GET['date'] ?? null) ? $_GET['date'] : date('Y-m-d', time());

if ($date && !$this->validate_date($date))
{
	$date = date('Y-m-d', time());
}

[$year, $month, $day] = array_map('intval', explode('-', $date));

// check for table
# $create_table();

// navigation
$tabs	= [
	'default'	=> 'SchedMonthlyView',
	'day'		=> 'SchedDailyView',
	'week'		=> 'SchedWeeklyView',
	'month'		=> 'SchedMonthlyCalendar',
];

if (!array_key_exists($mode, $tabs))
{
	$mode = $mode_default;
}

// print navigation
$tpl->tabs		= $this->tab_menu($tabs, $mode, '', ['date' => $date], $mod_selector);
$tpl->mode		= $this->_t($tabs[$mode]);

$tpl->style_n	= true;

// $month_name = $month;
$last_day		= $get_last_day_of_month($month, $year);
$tmp_date		= getdate((int) mktime(0, 0, 0, $month, 1, $year));
#$month_name	= $tmp_date['month'];
$firstw_day		= (int) $tmp_date['wday'];

$month_loc		= $months();
$month_name		= $month_loc[$month - 1] ?? '';

$display_date	= $day . '. ' . $month_name . ' ' . $year . ':';

$user_name		= $this->get_user_name() ?? '';
$user_id		= $this->get_user_id();

$schedule		= is_string($_POST['schedule'] ?? null) ? $_POST['schedule'] : '';

if (isset($_POST['save']))
{
	// added to delete the empty schedule
	$this->db->sql_query(
		"DELETE
		FROM {$prefix}scheduler
		WHERE schedule = ''");

	// insert / update
	$this->db->sql_query(
		"INSERT INTO {$prefix}scheduler (
			user_id,
			schedule,
			date
		)
		VALUES (" .
			(int) $user_id . ", " .
			$this->db->q($schedule) . ", " .
			$this->db->q($date) . "
		)
		ON DUPLICATE KEY UPDATE
			user_id		= VALUES(user_id),
			date		= VALUES(date),
			schedule	= VALUES(schedule)");
}
// end

// OUTPUT
$result = $this->db->load_single(
	"SELECT schedule
	FROM {$prefix}scheduler
	WHERE user_id	= '" . (int) $user_id . "'
		AND date	= " . $this->db->q($date) . "
	LIMIT 1");

$schedule	= (string) ($result['schedule'] ?? '');

// dates
$prev_day		= $year . '-' . $month . '-' . $zero_prefix((($day - 1) < 1) ? $last_day : $day - 1);
$next_day		= $year . '-' . $month . '-' . $zero_prefix((($day + 1) > $last_day) ? 1 : $day + 1);

$prev_week		= $year . '-' . $month . '-' . $zero_prefix((($day - 1) < 1) ? $last_day : $day - 7);
$next_week		= $year . '-' . $month . '-' . $zero_prefix((($day + 1) > $last_day) ? 1 : $day + 7);

$prev_month		= ((($month - 1) <  1) ? $year - 1 : $year) . '-' . $zero_prefix((($month - 1) <  1) ? 12 : $month - 1) . '-' . $day;
$next_month		= ((($month + 1) > 12) ? $year + 1 : $year) . '-' . $zero_prefix((($month + 1) > 12) ?  1 : $month + 1) . '-' . $day;

// href
$href_prev_day		= $this->href('', '', ['mode' => $mode, 'date' => $prev_day]);
$href_next_day		= $this->href('', '', ['mode' => $mode, 'date' => $next_day]);

$href_prev_week		= $this->href('', '', ['mode' => $mode, 'date' => $prev_week]);
$href_next_week		= $this->href('', '', ['mode' => $mode, 'date' => $next_week]);

$href_prev_month	= $this->href('', '', ['mode' => $mode, 'date' => $prev_month]);
$href_next_month	= $this->href('', '', ['mode' => $mode, 'date' => $next_month]);

if(!$user_id)
{
	$tpl->mustlogin = true;
}
else if ($mode == 'day')
{
	$tpl->enter('day_');
	$printout		= str_replace("\r", '', $schedule);
	$printout		= preg_replace("/(\n){1,}/", '</p><hr><p>', $printout) ?? $printout;
	$print_owner	= $user_name . ' ' . $this->_t('SchedLabel');

	$tpl->nav2_prevday	= $href_prev_day;
	$tpl->nav2_nextday	= $href_next_day;
	$tpl->nav2_label	= $print_owner . ' ' . $display_date;

	if ($this->get_user())
	{
		$tpl->tasks = $printout ?: $this->_t('SchedNoEntries');
	}

	$tpl->leave(); // day_
}
// TODO: add week mode & tab
else if ($mode == 'month')
{
	$tpl->enter('month_');

	// get what weekday the first is on

	$tpl->nav_prevmonth	= $href_prev_month;
	$tpl->nav_nextmonth	= $href_next_month;
	$tpl->nav_label		= $user_name . ' ' . $this->_t('SchedCalendarLabel') . ' ' . $month_name . ' ' . $year;

	foreach ($weekdays() as $weekday)
	{
		$tpl->n_weekday	= $weekday;
	}

	// shift one left circular, now we calculate with 1..7
	if ($firstw_day == 0)
	{
		$firstw_day = 7;
	}

	//$firstw_day = (($firstw_day + 7) % 7);
	$wday			= $firstw_day;
	$first_week		= true;
	$_day			= 1;

	// code to determine what data should be entered into each cell
	$results = $this->db->load_all(
		"SELECT date, schedule
		FROM {$prefix}scheduler
		WHERE user_id	= '" . (int) $user_id . "'
			AND date	>= " . $this->db->q($year . '-' . $month .     '-' . '01') . "
			AND date	<  " . $this->db->q($year . '-' . $zero_prefix($month + 1) . '-' . '01'));

	// the schedules of the days of the month: the name of the day and its text
	$schedule_map = [];

	foreach ($results as $record)
	{
		$schedule_map[(string) $record['date']] = (string) $record['schedule'];
	}

	$tpl->enter('d_');

	// loop through all the days of the month
	while ($_day <= $last_day)
	{
		// set up blank days for first week
		if ($first_week)
		{
			$tpl->first = true;

			// firstw_day contains the starting day of the current month
			for ($i = 1; $i < $firstw_day; $i++)
			{
				$tpl->first_b_n = true;
			}

			$first_week = false;
		}

		// check for event
		$_date		= $year . '-' . $month . '-' . $_day;

		if ($_date == $today_date)
		{
			$style1	= '<span class="cite"><b>';
			$style2	= '</b></span>';
			$token	= true;
		}
		else
		{
			$style1	= '';
			$style2	= '';
			$token	= false;
		}

		$day_output	= $schedule_map[$_date] ?? '';
		$day_output	= str_replace("\r", '', $day_output);
		// replace <some text>@...\n with <some text> \n
		#$day_output	= preg_replace("/(.*?\w+?.*?)@(.*?)\n+?/", "$1\n", $day_output); // fails: debug!
		// replace @...\n with nothing
		$day_output	= preg_replace("/(.*?)@(.*?)\n/", '', $day_output) ?? $day_output;
		$day_output	= preg_replace("/(.*?)@(.*)/", "$1", $day_output) ?? $day_output;
		// replace <newline> with <br>
		$day_output	= str_replace("\n", '<br>', $day_output);

		$printme	= '';

		if ($token)
		{
			#$printme = ' <a href="' . $this->href('', '', ['mode' => $mode_day, 'date' => $_date, '#' => 'entry-box']) . '"><small>[Print Day]</small></a>';
		}

		$tpl->href			= $this->href('', '', ['date' => $_date, '#' => 'entry-box']);
		#$tpl->href2			= $this->href('', '', ['mode' => $mode_month, 'date' => $_date, '#' => 'entry-box']);
		$tpl->day			= $style1 . $_day . $style2 ;
		$tpl->print			= $printme;
		$tpl->schedule		= $day_output;

		// nn Monday (0) start a new row
		if ($wday == 1)
		{
			$tpl->tr2 = true;
		}

		// Sunday -> next row
		if ($wday == 7)
		{
			$tpl->etr = true;
		}

		$wday = ($wday % 7) + 1;
		$_day++;
	}

	$tpl->leave(); // d_

	$tpl->nav2_prevday	= $href_prev_day;
	$tpl->nav2_nextday	= $href_next_day;
	$tpl->nav2_label	= $user_name . ' ' . $this->_t('SchedDayLabel') . ' ' . $display_date;

	$tpl->form_href		= $this->href('', '', ['mode' => $mode_month, 'date' => $date]);
	$tpl->form_schedule	= $schedule;
	$tpl->form_cols		= 90;
	$tpl->form_rows		= 10;

	$tpl->leave(); // month_
}
else if ($mode == 'default')
{
	$tpl->enter('default_');

	$tpl->nav_label		= $month_name . ' ' . $year;
	$tpl->nav_prevmonth	= $href_prev_month;
	$tpl->nav_nextmonth	= $href_next_month;

	foreach ($weekdays('EEEEEE') as $weekday)
	{
		$tpl->n_weekday	= $weekday;
	}

	// shift one left circular, now we calculate with 1..7
	if ($firstw_day == 0)
	{
		$firstw_day = 7;
	}

	$wday			= $firstw_day;
	$first_week		= true;
	$_day			= 1;

	$tpl->enter('d_');

	// loop through all the days of the month
	while ($_day <= $last_day)
	{
		// set up blank days for first week
		if ($first_week)
		{
			$tpl->first = true;

			for ($i = 1; $i < $firstw_day; $i++)
			{
				$tpl->first_b_n = true;
			}

			$first_week = false;
		}

		// check for event
		$_date		= $year . '-' . $month . '-' . $_day;

		if ($_date == $today_date)
		{
			$style1 = '<span class="cite"><b>';
			$style2 = '</b></span>';
		}
		else
		{
			$style1 = '';
			$style2 = '';
		}

		$tpl->href		= $this->href('', '', ['date' => $_date]);
		$tpl->day		= $style1 . $_day . $style2;

		// Sunday start week with <tr>
		if ($wday == 1)
		{
			$tpl->tr2	= true;
		}

		// Sunday week with </tr>
		if ($wday == 7)
		{
			$tpl->etr	= true;
		}

		$wday = ($wday % 7) + 1;
		$_day++;
	}

	$tpl->leave(); // d_

	$tpl->enter('f_');

	// title over textarea box
	$print_owner		= $user_name . ' ' . $this->_t('SchedLabel');

	$tpl->nav2_label	= $print_owner . ' ' . $display_date;
	$tpl->nav2_prevday	= $href_prev_day;
	$tpl->nav2_nextday	= $href_next_day;

	$tpl->form_href		= $this->href('', '', ['mode' => $mode_default, 'date' => $date]);
	$tpl->form_schedule	= $schedule;
	$tpl->form_cols		= 65;
	$tpl->form_rows		= 12;

	$tpl->leave(); // f_
	$tpl->leave(); // default_
}
