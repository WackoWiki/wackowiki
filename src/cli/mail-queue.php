#!/usr/bin/env php
<?php

if (PHP_SAPI !== 'cli')
{
	exit(1);
}

$source_directory = dirname(__DIR__);

require_once $source_directory . '/class/cli_bootstrap.php';

try
{
	CliBootstrap::initialize($source_directory);

	$argv = $_SERVER['argv'] ?? [];

	if (!is_array($argv))
	{
		throw new RuntimeException('The command-line arguments are not available.');
	}

	$arguments = [];

	foreach (array_slice($argv, 1) as $argument)
	{
		if (!is_string($argument))
		{
			throw new RuntimeException('The command-line arguments are not readable.');
		}

		$arguments[] = $argument;
	}

	try
	{
		$options = MailQueueApplication::options($arguments);
	}
	catch (InvalidArgumentException $error)
	{
		fwrite(STDERR, $error->getMessage() . "\n" . MailQueueApplication::usage());
		exit(2);
	}

	if ($options['help'])
	{
		echo MailQueueApplication::usage();
		exit(0);
	}

	$db = new Settings();
	$queue = new MailQueue($db);
	$transport = new EmailTransport($db);
	$policy = new WackoMailDispatchPolicy($db);
	$worker = new MailWorker(
		$queue,
		$transport,
		$policy,
		$db->get_int('mail_queue_max_attempts', 8),
		$db->get_int('mail_queue_lease_seconds', 120),
		new MailDigestComposer($db)
	);
	$host = gethostname() ?: 'unknown';
	$pid = getmypid();

	if ($pid === false)
	{
		throw new RuntimeException('The worker process id is not available.');
	}

	$owner = $host . ':' . $pid;
	$application = new MailQueueApplication(
		$worker,
		$owner,
		time(),
		$queue,
		$host,
		$pid,
		$db->get_int('mail_queue_batch_size', 50),
		$db->get_int('mail_queue_retention_days', 30)
	);
	if ($options['loop'])
	{
		if (!$options['explicit_interval'])
		{
			$options['interval'] = $db->get_int('mail_queue_loop_interval', 60);
		}

		$loop = new MailQueueLoop($application);
		$result = $loop->run($options);
	}
	else
	{
		$result = $application->run($options);
	}

	echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n";
	exit(0);
}
catch (Throwable $error)
{
	error_log('[Mail queue] ' . $error->getMessage());
	fwrite(STDERR, "The mail queue command failed; see the server error log.\n");
	exit(1);
}
