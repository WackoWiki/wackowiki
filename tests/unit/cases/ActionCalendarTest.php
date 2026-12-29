<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the action of the calendar.
 *
 * The calendar shows a month of the wiki. The test names the month that it
 * wants to see: a test must not depend on the day of the year.
 */
final class ActionCalendarTest extends ActionTestCase
{
	public function test_calendar_shows_month_that_is_asked_for(): void
	{
		$output = $this->request('calendar', ['year' => 2024, 'month' => 1, 'highlight' => 1]);

		self::assertStringContainsString('<table class="calendar">', $output);
		self::assertStringContainsString('January' . NBSP . '2024', $output);
	}

	public function test_calendar_shows_days_of_month(): void
	{
		$output = $this->request('calendar', ['year' => 2024, 'month' => 1, 'highlight' => 20]);

		// The first of January 2024 was a Monday, the last a Tuesday.
		self::assertStringContainsString('<td>1</td>', $output);
		self::assertStringContainsString('<td>31</td>', $output);
		self::assertStringContainsString('<td>30</td>', $output);
	}

	public function test_calendar_marks_day_that_is_highlighted(): void
	{
		$output = $this->request('calendar', ['year' => 2024, 'month' => 1, 'highlight' => 15]);

		self::assertStringContainsString('<span class="calendar-hl">15</span>', $output);
		self::assertStringNotContainsString('<span class="calendar-hl">14</span>', $output);
	}

	public function test_calendar_of_another_month_shows_its_own_days(): void
	{
		$output = $this->request('calendar', ['year' => 2024, 'month' => 2, 'highlight' => 1]);

		self::assertStringContainsString('February' . NBSP . '2024', $output);
		self::assertStringContainsString('<td>29</td>', $output);
		self::assertStringNotContainsString('<td>30</td>', $output);
	}

	public function test_calendar_can_show_several_months(): void
	{
		$output = $this->request('calendar', ['year' => 2024, 'month' => 1, 'range' => 2, 'highlight' => 1]);

		self::assertStringContainsString('January' . NBSP . '2024', $output);
		self::assertStringContainsString('February' . NBSP . '2024', $output);
	}

	public function test_calendar_names_days_of_week(): void
	{
		$output = $this->request('calendar', ['year' => 2024, 'month' => 1, 'highlight' => 1]);

		self::assertStringContainsString('<th abbr="Mo">Mo</th>', $output);
		self::assertStringContainsString('<th abbr="Su">Su</th>', $output);
	}
}
