<?php

/**
 * Structured notification metadata used by a digest composer.
 */
final readonly class MailEvent
{
	/**
	 * @param list<string> $arguments Positional arguments of the message template.
	 */
	public function __construct(
		public string $template,
		public string $actor,
		public string $title,
		public string $link,
		public string $details,
		public int $occurred_at,
		public int $page_id = 0,
		public int $object_id = 0,
		public int $revision_id = 0,
		public array $arguments = [],
	) {
		if (!preg_match('/^[A-Za-z][A-Za-z0-9_]*$/', $template))
		{
			throw new InvalidArgumentException('The mail event template is invalid.');
		}

		if ($occurred_at < 0 || $page_id < 0 || $object_id < 0 || $revision_id < 0)
		{
			throw new InvalidArgumentException('The mail event time and object ids cannot be negative.');
		}

	}

	/**
	 * @return array<string, mixed>
	 */
	public function to_array(): array
	{
		return [
			'template' => $this->template,
			'actor' => $this->actor,
			'title' => $this->title,
			'link' => $this->link,
			'details' => $this->details,
			'occurred_at' => $this->occurred_at,
			'page_id' => $this->page_id,
			'object_id' => $this->object_id,
			'revision_id' => $this->revision_id,
			'arguments' => $this->arguments,
		];
	}

	/**
	 * @param array<string, mixed> $event
	 */
	public static function from_array(array $event): self
	{
		$arguments = [];
		$raw_arguments = $event['arguments'] ?? [];

		if (is_array($raw_arguments))
		{
			foreach ($raw_arguments as $argument)
			{
				$arguments[] = Ut::text($argument);
			}
		}

		return new self(
			template: Ut::text($event['template'] ?? null),
			actor: Ut::text($event['actor'] ?? null),
			title: Ut::text($event['title'] ?? null),
			link: Ut::text($event['link'] ?? null),
			details: Ut::text($event['details'] ?? null),
			occurred_at: Ut::integer($event['occurred_at'] ?? null),
			page_id: Ut::integer($event['page_id'] ?? null),
			object_id: Ut::integer($event['object_id'] ?? null),
			revision_id: Ut::integer($event['revision_id'] ?? null),
			arguments: $arguments,
		);
	}
}
