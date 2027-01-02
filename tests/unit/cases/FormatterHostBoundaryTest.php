<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * A formatter host that stands in for the wiki engine.
 *
 * The parser receives its patterns, links, highlighting, safe HTML, section
 * counters and footnote label through this host. The test proves that the
 * parser runs with no Wacko instance and records every callback it makes.
 */
final class FormatterHostBoundaryTestHost implements FormatterHost
{
	/** @var list<array{formatter: string, text: string, options: array<int|string, mixed>}> */
	public array $format_calls = [];

	/** @var list<array{tag: string, text: string, track: bool, media_url: int}> */
	public array $pre_link_calls = [];

	public int $header_number = 0;
	public int $section_number = 0;

	/** @var list<string> */
	public array $translated = [];

	public string $footnote_label = 'Footnotes';

	/**
	 * @return array<string, string>
	 */
	public function patterns(): array
	{
		return [
			'ALPHANUM'		=> '[\p{L}\p{M}\p{Nd}\_\-\/]',
			'ALPHANUM_P'	=> '\p{L}\p{M}\p{Nd}\_\-\/',
			'AUDIO'			=> 'm4a|mka|mp3|ogg|opus',
			'BITMAP'		=> 'avif|gif|jp(?:eg|e|g)|jxl|png|svg|webp',
			'DRAWING'		=> 'svg',
			'LOWER'			=> '[\p{Ll}\/]',
			'UPPER'			=> '[\p{Lu}]',
			'UPPERNUM'		=> '[\p{Lu}\p{Nd}]',
			'URI'			=> '[[:alnum:]\-\.\_\~\:\/\?\#\[\]\%\@\!\$\&\'\(\)\*\+\,\;\=]',
			'VIDEO'			=> 'av1|mkv|mp4|ogv|webm',
		];
	}

	/**
	 * @param array<int|string, mixed> $options
	 */
	public function format(string $text, string $formatter, array $options = []): string
	{
		$this->format_calls[] = [
			'formatter'	=> $formatter,
			'text'		=> $text,
			'options'	=> $options,
		];

		if ($formatter === 'safehtml')
		{
			return Ut::html($text);
		}

		return '<pre class="' . Ut::html($formatter) . '">' . Ut::html($text) . '</pre>';
	}

	public function pre_link(string $tag, string $text = '', bool $track = true, int $media_url = 0): string
	{
		$this->pre_link_calls[] = [
			'tag'		=> $tag,
			'text'		=> $text,
			'track'		=> $track,
			'media_url'	=> $media_url,
		];

		if ($media_url === 2)
		{
			return '<ignore><!--link:begin-->' . $tag . ' ==' . $text . '<!--link:end--></ignore>';
		}

		return '<!--link:begin-->' . $tag . ' ==' . $text . '<!--link:end-->';
	}

	public function translate(string $key): string
	{
		$this->translated[] = $key;

		return $key === 'Footnotes' ? $this->footnote_label : $key;
	}

	public function next_header_number(): int
	{
		return ++$this->header_number;
	}

	public function next_section_number(): int
	{
		return ++$this->section_number;
	}

	public function current_time(): int
	{
		return 1767225600;
	}
}

final class FormatterHostBoundaryParagraficaHost implements ParagraficaHost
{
	/** @var list<string> */
	public array $unwrapped = [];

	public function __construct(private string $page = '42')
	{
	}

	public function page_id(): string
	{
		return $this->page;
	}

	public function unwrap_link(string $tag): string
	{
		$this->unwrapped[] = $tag;

		return 'resolved(' . $tag . ')';
	}

	public function current_time(): int
	{
		return 1767225600;
	}
}

final class FormatterHostBoundaryPreFormatterHost implements PreFormatterHost
{
	/** @var list<string> */
	public array $calls = [];

	public function __construct(
		private bool $legacy = false,
		private string $user = 'TestUser',
		private string $date = '01.01.2026 12:00',
	) {
	}

	public function legacy_inline_code(): bool
	{
		$this->calls[] = 'legacy_inline_code';

		return $this->legacy;
	}

	public function name_date_macro(): string
	{
		$this->calls[] = 'name_date_macro';

		return '%s (%s)';
	}

	public function user_name(): string
	{
		$this->calls[] = 'user_name';

		return $this->user;
	}

	public function date_time_pattern(): string
	{
		$this->calls[] = 'date_time_pattern';

		return 'dd.MM.y HH:mm';
	}

	public function format_date(int $time, string $pattern): string
	{
		$this->calls[] = 'format_date:' . $pattern;
		$this->calls[] = 'format_date_time:' . $time;

		return $this->date;
	}

	public function current_time(): int
	{
		return 1767225600;
	}
}

final class FormatterHostBoundaryPostWackoHost implements PostWackoHost
{
	/** @var list<array<string, mixed>> */
	public array $calls = [];

	public function link(
		string $tag,
		string $method = '',
		string $text = '',
		string $title = '',
		bool $track = true,
		bool $safe = false,
		bool $anchor_link = true,
		bool $meta_direct = true
	): string {
		$this->calls[] = [
			'kind'			=> 'link',
			'tag'			=> $tag,
			'method'		=> $method,
			'text'			=> $text,
			'title'			=> $title,
			'track'			=> $track,
			'safe'			=> $safe,
			'anchor_link'	=> $anchor_link,
			'meta_direct'	=> $meta_direct,
		];

		return '<a href="' . $tag . '">' . ($text !== '' ? $text : $tag) . '</a>';
	}

	public function action(string $action, array $params = [], bool $link_tracking = false): string
	{
		$this->calls[] = [
			'kind'			=> 'action',
			'action'		=> $action,
			'params'		=> $params,
			'link_tracking'	=> $link_tracking,
		];

		return '<span class="action">' . $action . ':' . implode(',', array_keys($params)) . '</span>';
	}

	/**
	 * @return list<string>
	 */
	public function diff_actions(): array
	{
		return ['anchor', 'toc', 'p'];
	}
}

final class FormatterHostBoundaryTest extends UnitTestCase
{
	use CreatesWackoEngine;
	use RunsFormatters;

	public static function formatter_parity_cases(): iterable
	{
		yield 'inline markup' => ['**bold** and //italic//'];
		yield 'links' => ['WikiLink and [[Page|label text]]'];
		yield 'urls' => ['http://example.com/page.'];
		yield 'headings' => ["== One ==\n\n== Two =="];
		yield 'escaped regions' => ["\"\"**not bold**\"\"\n\n##**code**##"];
		yield 'nested quotes' => ['<[outer <[inner]> outer]>'];
		yield 'media' => ['file:pic.png'];
		yield 'table' => ["#||\n|| one || two ||\n|#"];
		yield 'list' => ["* one\n* two"];
	}

	#[DataProvider('formatter_parity_cases')]
	public function test_formatter_renders_without_engine_like_the_wiki(string $source): void
	{
		$engine = $this->create_engine();
		$engine->page	= ['page_id' => 42, 'tag' => 'TestPage'];
		$engine->method	= 'show';
		$expected		= $engine->format($source, 'wacko');

		$host	= new FormatterHostBoundaryTestHost();
		$parser	= new WackoFormatter($host, new FormatterContext(
			disable_safehtml: true,
			page_id: 42,
			method: 'show',
		));

		self::assertSame($expected, $parser->format($source));
	}

	public function test_host_receives_safe_html_highlight_media_and_footnote_callbacks(): void
	{
		$host	= new FormatterHostBoundaryTestHost();
		$host->footnote_label = 'Notes';
		$parser	= new WackoFormatter($host, new FormatterContext(
			allow_rawhtml: true,
			disable_safehtml: false,
			page_id: 42,
			method: 'show',
		));

		$output = $parser->format("<#<b>raw</b>#>\n\n%%code%%\n\nfile:pic.png?caption\n\n[[^ note]]");

		self::assertStringContainsString('<!--notypo-->&lt;b&gt;raw&lt;/b&gt;<!--/notypo-->', $output);
		self::assertStringContainsString('<pre class="highlight/code">code</pre>', $output);
		self::assertStringContainsString('<ignore><!--link:begin-->file:pic.png?caption ==<!--link:end--></ignore>', $output);
		self::assertStringContainsString('<span>Notes</span>', $output);

		self::assertSame(
			[
				['formatter' => 'safehtml', 'text' => '<b>raw</b>', 'options' => []],
				['formatter' => 'highlight/code', 'text' => 'code', 'options' => []],
			],
			$host->format_calls
		);

		self::assertContains(
			['tag' => 'file:pic.png?caption', 'text' => '', 'track' => true, 'media_url' => 2],
			$host->pre_link_calls
		);
		self::assertSame(['Footnotes'], $host->translated);
	}

	public function test_section_editing_uses_context_and_host_counters(): void
	{
		$host	= new FormatterHostBoundaryTestHost();
		$parser	= new WackoFormatter($host, new FormatterContext(
			section_edit: true,
			page_id: 42,
			method: 'show',
			section_tag: 'Page',
		));

		$output = $parser->format("== First ==\n\n=== Second ===");

		self::assertStringContainsString('id="h42-1"', $output);
		self::assertStringContainsString('id="h42-2"', $output);
		self::assertStringContainsString('editsection page=/Page section=1', $output);
		self::assertSame(2, $host->header_number);
		self::assertSame(1, $host->section_number);
	}

	public function test_preview_context_disables_section_edit_links(): void
	{
		$host	= new FormatterHostBoundaryTestHost();
		$parser	= new WackoFormatter($host, new FormatterContext(
			section_edit: true,
			page_id: 42,
			method: 'show',
			section_tag: 'Page',
			preview: true,
		));

		$output = $parser->format('=== Second ===');

		self::assertStringNotContainsString('editsection', $output);
		self::assertSame(0, $host->section_number);
	}

	public function test_wacko_host_supplies_engine_context_and_counters(): void
	{
		$engine = $this->create_engine([
			'allow_rawhtml'				=> true,
			'disable_safehtml'			=> false,
			'disable_bracketslinks'		=> true,
			'disable_wikilinks'			=> true,
			'allow_x11colors'			=> true,
			'section_edit'				=> true,
			'ap_mode'					=> true,
			'legacy_inline_code'		=> true,
		]);
		$engine->page				= ['page_id' => 7, 'tag' => 'Comment1', 'comment_on_id' => 2];
		$engine->formatter_page_id	= 42;
		$engine->method				= 'addcomment';
		$engine->new_comment		= true;
		$engine->noautolinks		= true;
		$engine->header_count		= 0;
		$engine->section_count		= 0;

		$host	= new WackoFormatterHost($engine);
		$context = $host->context();

		self::assertSame(42, $context->page_id);
		self::assertTrue($context->allow_rawhtml);
		self::assertFalse($context->disable_safehtml);
		self::assertTrue($context->disable_bracketslinks);
		self::assertTrue($context->disable_wikilinks);
		self::assertTrue($context->allow_x11colors);
		self::assertTrue($context->section_edit);
		self::assertTrue($context->ap_mode);
		self::assertTrue($context->new_comment);
		self::assertTrue($context->noautolinks);
		self::assertSame('addcomment', $context->method);
		self::assertSame('Comment1', $context->section_tag);
		self::assertFalse($context->preview);

		$engine->formatter_page_id	= null;
		$engine->section_tag		= 'Explicit';
		$fallback					= $host->context();

		self::assertSame(7, $fallback->page_id);
		self::assertSame('Explicit', $fallback->section_tag);
		self::assertSame(Wacko::PATTERN, $host->patterns());
		self::assertSame('7', $host->page_id());
		self::assertSame('Child', $host->unwrap_link('./Child'));
		self::assertTrue($host->legacy_inline_code());
		self::assertSame('%s (%s)', $host->name_date_macro());
		self::assertSame('dd.MM.y HH:mm', $host->date_time_pattern());
		self::assertSame(Ut::text($engine->get_user_name()), $host->user_name());
		self::assertSame($engine->date_format(0, 'dd.MM.y'), $host->format_date(0, 'dd.MM.y'));
		self::assertSame(1, $host->next_header_number());
		self::assertSame(2, $host->next_header_number());
		self::assertSame(1, $host->next_section_number());
		self::assertSame(2, $engine->header_count);
		self::assertSame(1, $engine->section_count);
		self::assertSame($engine->_t('Footnotes'), $host->translate('Footnotes'));
		self::assertSame(explode(', ', ACTION4DIFF), $host->diff_actions());
		self::assertIsInt($host->current_time());

		$_POST['preview'] = '1';

		try
		{
			self::assertTrue($host->context()->preview);
		}
		finally
		{
			unset($_POST['preview']);
		}
	}

	public function test_formatter_has_no_engine_type_dependency(): void
	{
		$constructor = new ReflectionMethod(WackoFormatter::class, '__construct');
		$parameters = $constructor->getParameters();

		self::assertCount(2, $parameters);

		$host_type = $parameters[0]->getType();
		$context_type = $parameters[1]->getType();

		self::assertInstanceOf(ReflectionNamedType::class, $host_type);
		self::assertInstanceOf(ReflectionNamedType::class, $context_type);
		self::assertSame(FormatterHost::class, $host_type->getName());
		self::assertSame(FormatterContext::class, $context_type->getName());

		$source = (string) file_get_contents(dirname(__DIR__, 3) . '/src/formatter/class/wackoformatter.php');

		self::assertStringNotContainsString('$this->object', $source);
		self::assertStringNotContainsString('$wacko', $source);
		self::assertDoesNotMatchRegularExpression('/\bWacko\s+\$/', $source);

		$adapter = (string) file_get_contents(dirname(__DIR__, 3) . '/src/formatter/class/wackoformatterhost.php');

		self::assertStringContainsString('final class WackoFormatterHost implements FormatterHost', $adapter);
	}

	public function test_paragrafica_runs_with_explicit_host_and_matches_the_wiki(): void
	{
		$engine = $this->create_engine();
		$engine->page = ['page_id' => 42, 'tag' => 'TestPage'];
		$expected = $this->run_formatter($engine, 'paragrafica', 'first<br><br>second');

		$host = new FormatterHostBoundaryParagraficaHost('42');
		$para = new Paragrafica($host);

		self::assertSame($expected, $para->correct('first<br><br>second'));
		self::assertSame(['(p)', '(p)'], array_column($para->toc, 1));
	}

	public function test_paragrafica_toc_resolves_included_page_through_host(): void
	{
		$host = new FormatterHostBoundaryParagraficaHost('42');
		$para = new Paragrafica($host);

		$para->correct('<!--action:begin-->include page="../Child"<!--action:end-->');

		self::assertSame(['../Child'], $host->unwrapped);
		self::assertContains(
			['resolved(../Child)', '(include)', (string) IS_INCLUDE],
			$para->toc
		);
	}

	public function test_typografica_uses_explicit_base_path_without_engine(): void
	{
		$options = [];
		$typo = new Typografica('/wiki/', $options);
		$options['lang'] = 'en';
		$typo->settings['dashglue'] = false;

		$output = $typo->correct("He said \"hello\" [--]");

		self::assertStringContainsString('src="/wiki/image/spacer.png"', $output);
		self::assertStringContainsString("He\u{00A0}said “hello”", $output);
	}

	public function test_typografica_matches_the_wiki_with_an_explicit_base_path(): void
	{
		$engine = $this->create_engine();
		$engine->page = ['page_id' => 42, 'tag' => 'TestPage', 'page_lang' => 'en'];
		$engine->user_lang = 'en';
		$expected = $this->run_formatter($engine, 'typografica', "He said \"hello\" [--]");

		$options = [];
		$typo = new Typografica('/', $options);
		$options['lang'] = 'en';
		$typo->settings['dashglue'] = false;

		self::assertSame($expected, $typo->correct("He said \"hello\" [--]"));
	}

	public function test_typografica_live_pass_accepts_missing_formatter_options(): void
	{
		$engine = $this->create_engine(['typografica' => true]);
		$engine->page = ['page_id' => 42, 'tag' => 'TestPage', 'page_lang' => 'en'];
		$engine->user_lang = 'en';

		$output = $engine->format('He said "hello"', 'wacko');

		self::assertStringContainsString('“hello”', $output);
	}

	public function test_preformatter_resolves_macros_through_host(): void
	{
		$host = new FormatterHostBoundaryPreFormatterHost();
		$parser = new PreFormatter($host);

		$source = ":::: and :::::\n::@::\n::+::\n##code##\n**bold**";
		$output = preg_replace_callback($parser->PRE_REGEX, [$parser, 'precallback'], $source);

		self::assertSame(
			"((user:TestUser TestUser)) and ((user:TestUser TestUser)):\n" .
			"((user:TestUser TestUser)) (01.01.2026 12:00)\n" .
			"01.01.2026 12:00\n##code##\n**bold**",
			$output
		);
		self::assertContains('legacy_inline_code', $host->calls);
		self::assertContains('user_name', $host->calls);
		self::assertContains('name_date_macro', $host->calls);
		self::assertContains('format_date:dd.MM.y HH:mm', $host->calls);
		self::assertSame(
			['format_date_time:1767225600', 'format_date_time:1767225600'],
			array_values(array_filter(
				$host->calls,
				static fn (string $call): bool => str_starts_with($call, 'format_date_time:')
			))
		);
	}

	public function test_post_wacko_resolves_links_and_actions_through_host(): void
	{
		$host = new FormatterHostBoundaryPostWackoHost();
		$options = ['strip_marker' => true];
		$parser = new PostWacko($host, $options);

		$output = $parser->format(
			'<!--link:begin-->Target Page==Label<!--link:end--> ' .
			'<!--action:begin-->demo count=2 name="A B"<!--action:end-->',
			true
		);

		self::assertStringContainsString('<a href="Target%20Page">Label</a>', $output);
		self::assertStringContainsString('<span class="action">demo:count,name</span>', $output);
		self::assertSame(
			[
				[
					'kind'			=> 'link',
					'tag'			=> 'Target%20Page',
					'method'		=> '',
					'text'			=> 'Label',
					'title'			=> '',
					'track'			=> true,
					'safe'			=> true,
					'anchor_link'	=> true,
					'meta_direct'	=> true,
				],
				[
					'kind'			=> 'action',
					'action'		=> 'demo',
					'params'		=> ['count' => '2', 'name' => 'A B'],
					'link_tracking'	=> false,
				],
			],
			$host->calls
		);
	}

	public function test_post_wacko_reads_diff_actions_from_host(): void
	{
		$host = new FormatterHostBoundaryPostWackoHost();
		$options = ['diff' => true];
		$parser = new PostWacko($host, $options);

		$output = $parser->format('<!--action:begin-->p x=1<!--action:end-->', false);

		self::assertSame('<span class="action">p:x</span>', $output);
		self::assertSame(
			[[
				'kind'			=> 'action',
				'action'		=> 'p',
				'params'		=> ['x' => '1'],
				'link_tracking'	=> false,
			]],
			$host->calls
		);
	}

	public function test_paragrafica_uses_host_clock_for_a_new_page(): void
	{
		$host = new FormatterHostBoundaryParagraficaHost('');
		$para = new Paragrafica($host);
		$page_id = substr(hash('crc32', '1767225600'), 0, 5);

		self::assertStringContainsString(
			'<p id="p' . $page_id . '-1" class="auto">text</p>',
			$para->correct('text')
		);
	}

	public function test_wacko_formatter_uses_host_clock_for_a_new_page(): void
	{
		$host = new FormatterHostBoundaryTestHost();
		$parser = new WackoFormatter($host, new FormatterContext(
			disable_safehtml: true,
			page_id: null,
			method: 'show',
		));
		$page_id = substr(hash('crc32', '1767225600'), 0, 5);

		self::assertStringContainsString(
			'<h2 id="h' . $page_id . '-1"',
			$parser->format('=== Heading ===')
		);
	}

	public function test_package_formatter_classes_use_no_ambient_wiki_dependencies(): void
	{
		foreach (
			[
				'formattertext.php',
				'wackoformatter.php',
				'paragrafica.php',
				'pre_wacko.php',
				'post_wacko.php',
				'typografica.php',
			] as $file
		) {
			$source = (string) file_get_contents(dirname(__DIR__, 3) . '/src/formatter/class/' . $file);

			self::assertDoesNotMatchRegularExpression('/\bWacko\b/', $source, $file);
			self::assertStringNotContainsString('Ut::', $source, $file);
			self::assertDoesNotMatchRegularExpression('/(?<!current_)\btime\s*\(/', $source, $file);
			self::assertDoesNotMatchRegularExpression('/\$_(GET|POST|REQUEST|SERVER|SESSION|COOKIE|FILES|ENV)\b/', $source, $file);
			self::assertStringNotContainsString('ACTION4DIFF', $source, $file);
			self::assertStringNotContainsString('IS_INCLUDE', $source, $file);
			self::assertStringNotContainsString('IS_PARAGRAPH', $source, $file);
			self::assertStringNotContainsString('HTML_ENTITIES_CHARSET', $source, $file);
		}
	}

	public function test_remaining_formatters_have_no_engine_type_dependency(): void
	{
		$para_params = (new ReflectionMethod(Paragrafica::class, '__construct'))->getParameters();
		self::assertCount(1, $para_params);
		self::assertSame(ParagraficaHost::class, (string) $para_params[0]->getType());

		$pre_params = (new ReflectionMethod(PreFormatter::class, '__construct'))->getParameters();
		self::assertCount(1, $pre_params);
		self::assertSame(PreFormatterHost::class, (string) $pre_params[0]->getType());

		$post_params = (new ReflectionMethod(PostWacko::class, '__construct'))->getParameters();
		self::assertCount(2, $post_params);
		self::assertSame(PostWackoHost::class, (string) $post_params[0]->getType());
		self::assertSame('array', (string) $post_params[1]->getType());
		self::assertTrue($post_params[1]->isPassedByReference());

		$typo_params = (new ReflectionMethod(Typografica::class, '__construct'))->getParameters();
		self::assertCount(2, $typo_params);
		self::assertSame('string', (string) $typo_params[0]->getType());
		self::assertSame('array', (string) $typo_params[1]->getType());
		self::assertTrue($typo_params[1]->isPassedByReference());

		foreach (['paragrafica.php', 'pre_wacko.php', 'post_wacko.php', 'typografica.php'] as $file)
		{
			$source = (string) file_get_contents(dirname(__DIR__, 3) . '/src/formatter/class/' . $file);

			self::assertDoesNotMatchRegularExpression('/\bWacko\b/', $source, $file);
		}

		$interfaces = class_implements(WackoFormatterHost::class);

		foreach ([FormatterHost::class, ParagraficaHost::class, PostWackoHost::class, PreFormatterHost::class] as $interface)
		{
			self::assertContains($interface, $interfaces);
		}
	}

	public function test_post_wacko_script_matches_canonical_hash(): void
	{
		$hash = hash_file('sha256', dirname(__DIR__, 3) . '/src/formatter/post_wacko.php');
		$constant = (new ReflectionClass(Wacko::class))->getReflectionConstant('POST_WACKO_FORMATTER_SHA256');

		self::assertInstanceOf(ReflectionClassConstant::class, $constant);
		self::assertSame($constant->getValue(), $hash);
	}
}
