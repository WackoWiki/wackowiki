<?php

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The mail queue health screen runs in the scope of the administration panel.
 *
 * @var Wacko    $engine
 * @var Settings $db
 * @var Http     $http
 */

if (!isset($module) || !is_array($module))
{
	$module = [];
}

$module['tool_mailqueue'] = [
	'order' => 650,
	'cat' => 'maintenance',
	'status' => !RECOVERY_MODE,
];

function admin_tool_mailqueue(Wacko $engine, string $module): void
{
	$queue = new MailQueue($engine->db);
	$action = $_POST['_action'] ?? null;

	if (is_string($action) && in_array($action, ['mail_queue_retry', 'mail_queue_delete'], true))
	{
		$queue_id = Ut::integer($_POST['queue_id'] ?? 0);
		$ok = $action === 'mail_queue_retry'
			? $queue->retry($queue_id, $engine->mail_time())
			: $queue->delete_terminal($queue_id);
		$message = $ok
			? ($action === 'mail_queue_retry' ? 'MailQueueRetryDone' : 'MailQueueDeleteDone')
			: 'MailQueueActionFailed';
		$engine->log(2, 'Mail queue ' . $action . ': ' . $queue_id);
		$engine->set_message($engine->_t($message), $ok ? 'success' : 'error');
		$engine->http->redirect($engine->href());
	}

	$metrics = $queue->metrics();
	$names = [
		MailQueue::PENDING => 'pending',
		MailQueue::LEASED => 'leased',
		MailQueue::RETRY => 'retry',
		MailQueue::DEAD => 'dead',
		MailQueue::EXPIRED => 'expired',
		MailQueue::SUPPRESSED => 'suppressed',
	];
?>
	<h1><?php echo Ut::text($engine->_t_set($module)['title'] ?? ''); ?></h1>
	<p><?php echo Ut::perc_replace($engine->_t('MailQueueCliHint'), '<code>php src/cli/mail-queue.php --once --limit=50</code>'); ?></p>
	<table class="setting formation">
		<tr><th colspan="2"><?php echo $engine->_t('BbStatus'); ?></th></tr>
		<tr><td class="label"><strong><?php echo $engine->_t('MailQueueAsync'); ?></strong></td><td><?php echo $engine->_t($engine->db->mail_queue_enabled ? 'Enabled' : 'Disabled'); ?></td></tr>
		<tr><td class="label"><strong><?php echo $engine->_t('MailQueueOldest'); ?></strong></td><td><?php echo Ut::html($metrics['oldest_pending'] ?? '—'); ?></td></tr>
	<?php foreach ($names as $status => $name): ?>
		<tr><td class="label"><code><?php echo $name; ?></code></td><td><?php echo $metrics['counts'][$status] ?? 0; ?></td></tr>
	<?php endforeach; ?>
	</table>

	<h2><?php echo $engine->_t('MailQueueWorkers'); ?></h2>
	<?php if ($metrics['workers'] === []): ?>
		<p><?php echo $engine->_t('MailQueueNoWorkers'); ?></p>
	<?php else: ?>
		<table class="lined">
			<tr><th><?php echo $engine->_t('MailQueueWorker'); ?></th><th><?php echo $engine->_t('BbStatus'); ?></th><th><?php echo $engine->_t('BbLastSeen'); ?></th><th><?php echo $engine->_t('MailQueueStopped'); ?></th><th><?php echo $engine->_t('MailQueueLastResult'); ?></th></tr>
		<?php foreach ($metrics['workers'] as $worker): ?>
			<tr>
				<td><code><?php echo Ut::html($worker['worker_id']); ?></code><br><small><?php echo Ut::html($worker['host']) . ':' . Ut::integer($worker['pid'] ?? 0); ?></small></td>
				<td><code><?php echo MailQueue::worker_state($worker, $engine->mail_time(), $engine->db->get_int('mail_queue_lease_seconds', 120)); ?></code></td>
				<td><?php echo Ut::html($worker['heartbeat'] ?? '—'); ?></td>
				<td><?php echo Ut::html($worker['stopped'] ?? '—'); ?></td>
				<td><code><?php echo Ut::html($worker['last_result']); ?></code></td>
			</tr>
		<?php endforeach; ?>
		</table>
	<?php endif; ?>

	<h2><?php echo $engine->_t('MailQueueRecent'); ?></h2>
	<?php $recent = $queue->recent(); ?>
	<?php if ($recent === []): ?>
		<p><?php echo $engine->_t('MailQueueEmpty'); ?></p>
	<?php else: ?>
		<table class="lined">
			<tr><th>ID</th><th><?php echo $engine->_t('LogType'); ?></th><th><?php echo $engine->_t('BbStatus'); ?></th><th><?php echo $engine->_t('MailQueueAttempts'); ?></th><th><?php echo $engine->_t('MailQueueErrorClass'); ?></th><th><?php echo $engine->_t('LogActions'); ?></th></tr>
		<?php foreach ($recent as $row): ?>
			<tr>
				<td><?php echo Ut::integer($row['queue_id'] ?? 0); ?></td>
				<td><code><?php echo Ut::html($row['kind']); ?></code></td>
				<td><code><?php echo $names[Ut::integer($row['status'] ?? 0)] ?? 'unknown'; ?></code></td>
				<td><?php echo Ut::integer($row['attempts'] ?? 0); ?></td>
				<td><code><?php echo Ut::html($row['last_error_class'] ?? '—'); ?></code></td>
				<td>
				<?php if (Ut::integer($row['status'] ?? 0) === MailQueue::RETRY): ?>
					<?php echo $engine->form_open('mail_queue_retry'); ?>
					<input type="hidden" name="queue_id" value="<?php echo Ut::integer($row['queue_id'] ?? 0); ?>">
					<button type="submit"><?php echo $engine->_t('MailQueueRetryNow'); ?></button>
					<?php echo $engine->form_close(); ?>
				<?php elseif (in_array(Ut::integer($row['status'] ?? 0), [MailQueue::DEAD, MailQueue::EXPIRED, MailQueue::SUPPRESSED], true)): ?>
					<?php echo $engine->form_open('mail_queue_delete'); ?>
					<input type="hidden" name="queue_id" value="<?php echo Ut::integer($row['queue_id'] ?? 0); ?>">
					<button type="submit"><?php echo $engine->_t('PurgeSessions'); ?></button>
					<?php echo $engine->form_close(); ?>
				<?php endif; ?>
				</td>
			</tr>
		<?php endforeach; ?>
		</table>
	<?php endif; ?>
<?php
}
