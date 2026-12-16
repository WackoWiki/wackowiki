<?php

require_once __DIR__ . '/mailmessage.php';
require_once __DIR__ . '/mailconfiguration.php';

/**
 * Compose one localized digest from structured, policy-approved events.
 */
final class MailDigestComposer
{
	public const MAX_EVENTS = 20;
	private const MAX_DETAILS = 4000;
	private const MAX_BODY = 60000;

	/** @var array<string, array<string, mixed>> */
	private array $languages = [];

	public function __construct(private MailConfiguration $db)
	{
	}

	/**
	 * @param non-empty-list<MailMessage> $events
	 */
	public function compose(array $events, MailMessage $recipient): MailMessage
	{
		usort($events, static function (MailMessage $a, MailMessage $b): int
		{
			$left = $a->event;
			$right = $b->event;

			return [$left?->occurred_at, $left?->object_id, $left?->revision_id]
				<=> [$right?->occurred_at, $right?->object_id, $right?->revision_id];
		});
		$locale = $recipient->locale ?? 'en';
		$prefix = '[' . ($this->db->email_subject_prefix ?: $this->db->site_name) . '] ';
		$body = $this->text('EmailHello', $locale) . $recipient->name_to . ",\n\n" .
			$this->text('DigestIntro', $locale) . "\n\n";
		$visible = array_slice($events, 0, self::MAX_EVENTS);
		$ids = [];

		foreach ($visible as $message)
		{
			$event = $message->event;

			if ($event === null)
			{
				throw new LogicException('A digest requires structured events.');
			}

			$ids[] = $event->object_id . ':' . $event->revision_id;
			$body .= $this->render_event($event, $locale);
		}

		$remaining = count($events) - count($visible);

		if ($remaining > 0)
		{
			$first_event = $visible[0]->event;

			if ($first_event === null)
			{
				throw new LogicException('A digest requires structured events.');
			}

			$body .= Ut::perc_replace($this->text('DigestMoreEvents', $locale), (string) $remaining, $first_event->link) . "\n\n";
		}

		$body = mb_strimwidth($body, 0, self::MAX_BODY, '…');
		$body .= "\n\n" . $this->text('EmailDoNotReply', $locale) . "\n\n" .
			$this->db->site_name . "\n" . $this->db->base_url;
		$digest_key = (string) $recipient->digest_key;
		$headers = $recipient->headers;

		if (!isset($headers['Message-ID']))
		{
			$headers['Message-ID'] = '<digest-' . hash('sha256', $digest_key . "\0" . implode(',', $ids)) . '@wacko>';
		}

		return new MailMessage(
			kind: $recipient->kind,
			email_to: $recipient->email_to,
			name_to: $recipient->name_to,
			subject: $prefix . $this->text('DigestTitle', $locale),
			body: $body,
			headers: $headers,
			email_from: $recipient->email_from,
			name_from: $recipient->name_from,
			recipient_user_id: $recipient->recipient_user_id,
			revision_id: max(array_map(static fn (MailMessage $message): int => $message->revision_id, $events)),
			locale: $recipient->locale,
			dedupe_key: 'digest:' . $digest_key . ':' . hash('sha256', implode(',', $ids)),
			available_at: min(array_map(static fn (MailMessage $message): ?int => $message->available_at, $events)),
			expires_at: max(array_map(static fn (MailMessage $message): ?int => $message->expires_at, $events)),
			context: [
				'digest_key' => $digest_key,
				'event_ids' => $ids,
			],
		);
	}

	private function render_event(MailEvent $event, string $locale): string
	{
		$template = $this->text($event->template, $locale);
		$summary = $event->arguments !== []
			? Ut::perc_replace($template, ...$event->arguments)
			: $event->actor . $template;
		$text = $summary . ' "' . $event->title . '"' . "\n" . $event->link . "\n";

		if ($event->details !== '')
		{
			$text .= "----------------------------------------------------------------------\n" .
				mb_strimwidth($event->details, 0, self::MAX_DETAILS, '…') . "\n" .
				"----------------------------------------------------------------------\n";
		}

		return $text . "\n";
	}

	private function text(string $key, string $locale): string
	{
		$locale = preg_match('/^[a-z0-9-]+$/', $locale) ? $locale : 'en';
		$language = $this->language($locale);

		return (string) ($language[$key] ?? $this->language('en')[$key] ?? $key);
	}

	/**
	 * @return array<string, mixed>
	 */
	private function language(string $locale): array
	{
		if (isset($this->languages[$locale]))
		{
			return $this->languages[$locale];
		}

		$file = dirname(__DIR__) . '/lang/wacko.' . $locale . '.php';

		if (!is_file($file))
		{
			$file = dirname(__DIR__) . '/lang/wacko.en.php';
		}

		$wacko_translation = [];
		require $file;
		$this->languages[$locale] = $wacko_translation;

		return $this->languages[$locale];
	}
}
