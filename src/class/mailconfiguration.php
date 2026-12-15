<?php

/**
 * The configuration the mailer needs, without an engine or visitor session.
 *
 * @property string $base_url
 * @property int $enable_email
 * @property string $language
 */
interface MailConfiguration
{
	public function __get(string $name): mixed;

	public function get_string(string $key, string $default = ''): string;

	public function get_int(string $key, int $default = 0): int;
}
