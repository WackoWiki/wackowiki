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

$exporter = new MachineExport($this);
$cluster = ($_GET['cluster'] ?? null) === 1 || ($_GET['cluster'] ?? null) === '1';

if ($cluster)
{
	$limit = $integer_option($_GET['limit'] ?? null, 50, 1, 100);
	$after = $integer_option($_GET['after'] ?? null, 0, 0, PHP_INT_MAX);
	$result = $limit === false || $after === false
		? MachineExport::failure(400, 'invalid_pagination')
		: $exporter->cluster($this->tag, $limit, $after);
}
else
{
	$revision_id = $integer_option($_GET['revision_id'] ?? null, 0, 1, PHP_INT_MAX);
	$result = $revision_id === false
		? MachineExport::failure(400, 'invalid_revision')
		: $exporter->page($this->tag, (int) ($this->page['page_id'] ?? 0), $revision_id ?: null);
}

$this->http->json_response(
	$result['document'],
	$result['status'],
	JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
);
$this->http->terminate();
