#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Profile of the memory usage of the wiki requests.
 *
 * The profiler reads the log file of the instrumentation (tools/mem-trace.php)
 * and reports the memory usage of every request, grouped by the kind of the
 * request, together with the place where the memory was allocated.
 *
 * usage: php tools/bin/mem-profile.php [/tmp/wacko-mem-trace.jsonl] [--req=ID] [--budget=1.5]
 */

$file		= $argv[1] ?? '/tmp/wacko-mem-trace.jsonl';
$budget		= 1.5;
$filter		= '';

foreach (array_slice($argv, 2) as $argument)
{
	if (preg_match('/^--req=(.+)$/', $argument, $match))
	{
		$filter = $match[1];
	}

	if (preg_match('/^--budget=(.+)$/', $argument, $match))
	{
		$budget = (float) $match[1];
	}
}

if (!is_file($file))
{
	fwrite(STDERR, 'mem-profile: no such log file: ' . $file . "\n");
	fwrite(STDERR, "mem-profile: collect a log first, see tools/README.md\n");

	exit(1);
}

$requests = [];

foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line)
{
	$event = json_decode($line, true);

	if (!is_array($event) || !isset($event['req'], $event['label']))
	{
		continue;
	}

	if ($filter !== '' && $event['req'] !== $filter)
	{
		continue;
	}

	$requests[$event['req']][] = $event;
}

foreach ($requests as &$events)
{
	usort($events, static fn($a, $b) => $a['seq'] <=> $b['seq']);
}

unset($events);

$MB = 1048576;

/* ---- per-request profile ---- */
$rows = [];

foreach ($requests as $request => $events)
{
	$kind = $events[0]['kind'] ?? '';
	$uri  = $events[0]['uri']  ?? '';

	if ($kind === '')
	{
		$kind = str_contains($uri, '_file?get=') ? 'file'
			: (preg_match('/\.(css|js|svg|png|jpe?g|gif|ico|webp|avif|woff2?)(\?|$)/i', $uri) ? 'asset'
			: (str_contains($uri, '_autocomplete=') || str_contains($uri, '_csrf') ? 'api' : 'page'));
	}

	$first = $events[0];
	$last  = $events[count($events) - 1];

	// biggest single delta inside the request
	$worst = ['label' => '', 'delta' => 0];
	$previous = null;

	foreach ($events as $event)
	{
		if ($previous !== null)
		{
			$delta = $event['used'] - $previous['used'];

			if ($delta > $worst['delta'])
			{
				$worst = ['label' => $event['label'], 'delta' => $delta];
			}
		}

		$previous = $event;
	}

	$rows[] = [
		'req'     => $request,
		'kind'    => $kind,
		'uri'     => $uri,
		'base'    => $first['used'],
		'final'   => $last['used'],
		'peak'    => max(array_column($events, 'peak')),
		'real'    => max(array_column($events, 'real')),
		'ms'      => ($last['ts'] - $first['ts']) * 1000,
		'worst'   => $worst['label'],
		'worstd'  => $worst['delta'],
	];
}

/* ---- summary by kind ---- */
$byKind = [];

foreach ($rows as $row)
{
	$kind = $row['kind'];
	$sum  = $byKind[$kind] ?? ['n' => 0, 'base' => 0, 'final' => 0, 'peak' => 0, 'real' => 0, 'ms' => 0];

	$sum['n']++;
	$sum['base']  += $row['base'];
	$sum['final'] += $row['final'];
	$sum['peak']   = max($sum['peak'], $row['peak']);
	$sum['real']   = max($sum['real'], $row['real']);
	$sum['ms']    += $row['ms'];

	$byKind[$kind] = $sum;
}

printf("\n=== by kind ===\n");
printf("%-8s %4s %10s %10s %10s %10s %10s\n",
	'kind', 'n', 'avg_base', 'avg_final', 'max_peak', 'max_real', 'avg_ms');

foreach ($byKind as $kind => $sum)
{
	printf("%-8s %4d %10.3f %10.3f %10.3f %10.3f %10.2f\n",
		$kind, $sum['n'],
		$sum['base'] / $sum['n'] / $MB,
		$sum['final'] / $sum['n'] / $MB,
		$sum['peak'] / $MB,
		$sum['real'] / $MB,
		$sum['ms'] / $sum['n']);
}

/* ---- top single deltas ---- */
usort($rows, static fn($a, $b) => $b['worstd'] <=> $a['worstd']);

printf("\n=== top single allocations ===\n");
printf("%-8s %-26s %10s %10s %10s %8s  %s\n",
	'kind', 'where', 'd_used', 'final', 'peak', 'ms', 'uri');

$shown = 0;

foreach ($rows as $row)
{
	if ($shown++ >= 15)
	{
		break;
	}

	printf("%-8s %-26s %10.3f %10.3f %10.3f %8.2f  %s\n",
		$row['kind'], $row['worst'], $row['worstd'] / $MB,
		$row['final'] / $MB, $row['peak'] / $MB, $row['ms'],
		substr($row['uri'], 0, 70));
}

/* ---- budget violations ---- */
$overBudget = array_filter($rows, static fn($row) => $row['final'] / $MB > $budget);

if ($overBudget)
{
	printf("\n=== over budget (%.2f MB live) : %d requests ===\n", $budget, count($overBudget));

	foreach ($overBudget as $row)
	{
		printf("  %-8s %8.3f MB  peak %8.3f  %s\n",
			$row['kind'], $row['final'] / $MB, $row['peak'] / $MB, substr($row['uri'], 0, 80));
	}
}
