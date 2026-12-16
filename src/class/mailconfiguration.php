<?php

/**
 * The configuration the mailer needs, without an engine or visitor session.
 *
 * @property array<string, string> $aliases
 * @property string $base_url
 * @property string $default_read_acl
 * @property string $email_subject_prefix
 * @property int $enable_email
 * @property array<string, list<int>> $groups
 * @property string $language
 * @property string $site_name
 */
interface MailConfiguration
{
	public function __get(string $name): mixed;

	public function get_string(string $key, string $default = ''): string;

	public function get_int(string $key, int $default = 0): int;
}
