<?php

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The fragment runs in the scope of the engine of the wiki.
 *
 * @var Wacko $this
 */

/**
 * Read one non-negative decimal request option without coercing arrays,
 * fractional values, signed values or overflowing integers.
 *
 * @return int|false The parsed integer, or false for invalid input.
 */
$integer_option = static function (mixed $value, int $default, int $minimum, int $maximum): int|false {
	if ($value === null)
	{
		return $default;
	}

	if ((!is_string($value) && !is_int($value)) || !ctype_digit((string) $value))
	{
		return false;
	}

	if (strlen((string) $value) > strlen((string) PHP_INT_MAX))
	{
		return false;
	}

	$number = (int) $value;

	return $number >= $minimum && $number <= $maximum ? $number : false;
};

$flag = static fn (mixed $value): bool => $value === 1 || $value === '1';
$exporter = new MachineExport($this);
$cluster = $flag($_GET['cluster'] ?? null);
$snapshot = $flag($_GET['snapshot'] ?? null);
$sync = $flag($_GET['sync'] ?? null);
$checkpoint = $flag($_GET['latest'] ?? null);
$search = $_GET['search'] ?? null;
$has_search = $search !== null;
$modes = count(array_filter([$cluster, $snapshot, $sync, $has_search]));

if ($modes > 1 || ($checkpoint && !$sync))
{
	$result = MachineExport::failure(400, 'invalid_request');
}
else if ($sync)
{
	$limit = $integer_option($_GET['limit'] ?? null, 50, 1, 100);
	$after = $integer_option($_GET['after'] ?? null, 0, 0, PHP_INT_MAX);
	$stream = $_GET['stream'] ?? null;

	if ($limit === false || $after === false)
	{
		$result = MachineExport::failure(400, 'invalid_pagination');
	}
	else if (!$checkpoint && (!is_string($stream) || !preg_match('/^[0-9a-f]{32}$/', $stream)))
	{
		$result = MachineExport::failure(400, 'invalid_cursor');
	}
	else
	{
		$result = $exporter->sync($after, $limit, $checkpoint, is_string($stream) ? $stream : null);
	}
}
else if ($has_search)
{
	$limit = $integer_option($_GET['limit'] ?? null, 50, 1, 100);
	$after = $integer_option($_GET['after'] ?? null, 0, 0, PHP_INT_MAX);
	$scope = $_GET['scope'] ?? 'all';

	if ($limit === false || $after === false)
	{
		$result = MachineExport::failure(400, 'invalid_pagination');
	}
	else if ((!is_string($search) && !is_int($search)) || !is_string($scope))
	{
		$result = MachineExport::failure(400, 'invalid_search');
	}
	else
	{
		$result = $exporter->search((string) $search, $scope, $this->tag, $limit, $after);
	}
}
else if ($cluster || $snapshot)
{
	$limit = $integer_option($_GET['limit'] ?? null, 50, 1, 100);
	$after = $integer_option($_GET['after'] ?? null, 0, 0, PHP_INT_MAX);
	$result = $limit === false || $after === false
		? MachineExport::failure(400, 'invalid_pagination')
		: ($snapshot
			? $exporter->snapshot($limit, $after)
			: $exporter->cluster($this->tag, $limit, $after));
}
else
{
	$revision_id = $integer_option($_GET['revision_id'] ?? null, 0, 1, PHP_INT_MAX);
	$result = $revision_id === false
		? MachineExport::failure(400, 'invalid_revision')
		: $exporter->page($this->tag, Ut::integer($this->page['page_id'] ?? 0), $revision_id ?: null);
}

$this->http->json_response(
	$result['document'],
	$result['status'],
	JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
);
$this->http->terminate();
