<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * A formatter host that stands in for the wiki without loading it.
 */
final class FormatterPackageTestHost implements FormatterHost, ParagraficaHost, PreFormatterHost, PostWackoHost
{
	/** @var list<string> */
	public array $calls = [];

	/** @var list<array{formatter: string, text: string, options: array<int|string, mixed>}> */
	public array $format_calls = [];

	public int $header_number = 0;
	public int $section_number = 0;
	public string $page_id = '42';

	/**
	 * @return array<string, string>
	 */
	public function patterns(): array
	{
		return [
			'USER_NAME'		=> '[\p{L}\p{Nd}\.\-]+',
			'USER_NAME_P'	=> '\p{L}\p{Nd}\.\-',
			'TAG'			=> '[\p{L}\p{M}\p{Nd}\.\-\/]',
			'TAG_P'			=> '\p{L}\p{M}\p{Nd}\.\-\/',
			'ACTION'		=> '\p{Latin}\d\_\-',
			'FORMATTER'		=> '\p{Latin}\d\_\-\/',
			'ALPHA'			=> '[\p{L}\_\-\/]',
			'ALPHANUM'		=> '[\p{L}\p{M}\p{Nd}\_\-\/]',
			'ALPHANUM_P'	=> '\p{L}\p{M}\p{Nd}\_\-\/',
			'LOWER'			=> '[\p{Ll}\/]',
			'UPPER'			=> '[\p{Lu}]',
			'UPPERNUM'		=> '[\p{Lu}\p{Nd}]',
			'URI'			=> '[[:alnum:]\-\.\_\~\:\/\?\#\[\]\%\@\!\$\&\'\(\)\*\+\,\;\=]',
			'AUDIO'			=> 'm4a|mka|mp3|ogg|opus',
			'BITMAP'		=> 'avif|gif|jp(?:eg|e|g)|jxl|png|svg|webp',
			'DRAWING'		=> 'svg',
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
			return FormatterText::html($text);
		}

		return '<pre class="' . FormatterText::html($formatter) . '">' . FormatterText::html($text) . '</pre>';
	}

	public function pre_link(string $tag, string $text = '', bool $track = true, int $media_url = 0): string
	{
		if ($media_url === 2)
		{
			return '<ignore><!--link:begin-->' . $tag . ' ==' . $text . '<!--link:end--></ignore>';
		}

		return '<!--link:begin-->' . $tag . ' ==' . $text . '<!--link:end-->';
	}

	public function translate(string $key): string
	{
		return $key === 'Footnotes' ? 'Footnotes' : $key;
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
		$this->calls[] = 'current_time';

		return 1767225600;
	}

	public function page_id(): string
	{
		return $this->page_id;
	}

	public function unwrap_link(string $tag): string
	{
		return 'resolved(' . $tag . ')';
	}

	public function legacy_inline_code(): bool
	{
		return false;
	}

	public function name_date_macro(): string
	{
		return '%s (%s)';
	}

	public function user_name(): string
	{
		return 'TestUser';
	}

	public function date_time_pattern(): string
	{
		return 'dd.MM.y';
	}

	public function format_date(int $time, string $pattern): string
	{
		$this->calls[] = 'format_date:' . $time;

		return '01.01.2026';
	}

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
		return '<a href="' . $tag . '">' . ($text !== '' ? $text : $tag) . '</a>';
	}

	public function action(string $action, array $params = [], bool $link_tracking = false): string
	{
		$this->calls[] = 'action:' . $action;

		return '<span class="action">' . $action . ':' . implode(',', array_keys($params)) . '</span>';
	}

	/**
	 * @return list<string>
	 */
	public function diff_actions(): array
	{
		return ['anchor', 'toc'];
	}
}

/**
 * Independent package contract of the formatter classes without WackoWiki.
 */
final class FormatterPackageTest extends TestCase
{
	private const PACKAGE_FILES = [
		'formattertext.php',
		'formattercontext.php',
		'formatterhost.php',
		'paragraficahost.php',
		'preformatterhost.php',
		'postwackohost.php',
		'wackoformatter.php',
		'paragrafica.php',
		'pre_wacko.php',
		'post_wacko.php',
		'typografica.php',
	];

	public function test_package_boots_without_wacko_or_wiki_helpers(): void
	{
		self::assertFalse(class_exists('Wacko', false));
		self::assertFalse(class_exists('Ut', false));
		self::assertFalse(class_exists('WackoFormatterHost', false));
		self::assertFalse(defined('IS_INCLUDE'));
		self::assertFalse(defined('IS_PARAGRAPH'));
		self::assertFalse(defined('ACTION4DIFF'));
		self::assertFalse(defined('HTML_ENTITIES_CHARSET'));
	}

	public function test_package_classes_do_not_read_wiki_globals_or_constants(): void
	{
		$root = dirname(__DIR__, 2) . '/src/formatter/class/';

		foreach (self::PACKAGE_FILES as $file)
		{
			$source = (string) file_get_contents($root . $file);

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

	public function test_package_classes_are_registered_in_the_wiki_autoloader(): void
	{
		$map = (string) file_get_contents(dirname(__DIR__, 2) . '/src/config/autoload.conf');

		foreach (self::PACKAGE_FILES as $file)
		{
			self::assertMatchesRegularExpression(
				'/^formatter\/class\/' . preg_quote($file, '/') . '\s+\w+$/m',
				$map,
				$file
			);
		}

		self::assertFalse(class_exists('Wacko', false));
	}

	public function test_formatter_text_keeps_the_html_escaping_contract(): void
	{
		self::assertSame('', FormatterText::html(''));
		self::assertSame('', FormatterText::html(null));
		self::assertSame('0', FormatterText::html('0'));
		self::assertSame('&lt;b&gt;&amp;&quot;&apos;&lt;/b&gt;', FormatterText::html('<b>&"\'</b>'));
		self::assertSame('&amp;amp;', FormatterText::html('&amp;'));
		self::assertSame('&amp;', FormatterText::html('&amp;', false));
		self::assertSame('text', FormatterText::text('text'));
		self::assertSame('12', FormatterText::text(12));
		self::assertSame('', FormatterText::text(['array']));
	}

	public function test_paragrafica_owns_the_legacy_toc_markers(): void
	{
		self::assertSame('99999', Paragrafica::TOC_INCLUDE);
		self::assertSame('77777', Paragrafica::TOC_PARAGRAPH);
	}

	public function test_full_pipeline_runs_with_a_fake_host(): void
	{
		$host = new FormatterPackageTestHost();
		$source = "Hi ::+:: \"quoted\"\n\n=== Heading ===\n\n**bold** with [[Page|label]] and {{demo count=2}}.\n\n%%code%%\n\n##x < y##\n\n\"\"**literal**\"\"";

		$pre = new PreFormatter($host);
		$text = preg_replace_callback($pre->PRE_REGEX, [$pre, 'precallback'], $source);
		self::assertIsString($text);

		$wacko = new WackoFormatter($host, new FormatterContext(
			disable_safehtml: true,
			page_id: 42,
			method: 'show',
			section_tag: 'Page',
		));
		$text = $wacko->format($text);

		$options = ['lang' => 'en'];
		$typo = new Typografica('/wiki/', $options);
		$typo->settings['dashglue'] = false;
		$text = $typo->correct($text);

		$para = new Paragrafica($host);
		$text = $para->correct($text);

		$post_options = [];
		$post = new PostWacko($host, $post_options);
		$text = $post->format($text, true);

		self::assertSame(
			"\n" .
			'<p id="p42-1" class="auto">Hi' . "\u{00A0}" . '01.01.2026 “quoted”</p>' . "\n" .
			'<h2 id="h42-1" class="heading"> Heading <a class="self-link" href="#h42-1"></a></h2>' . "\n" .
			"<br>\n" .
			"<p id=\"p42-2\" class=\"auto\">\n" .
			'<strong>bold</strong> with <a href="Page">label</a> and' . "\u{00A0}" . "</p>\n" .
			'<span class="action">demo:count</span>' . "\n" .
			'<p id="p42-3" class="auto">.</p>' . "\n" .
			"<br>\n" .
			'<pre class="highlight/code">code</pre><br>' . "\n" .
			"<p id=\"p42-4\" class=\"auto\">\n" .
			"<code>x &lt; y</code></p>\n" .
			"<br>\n" .
			"<p id=\"p42-5\" class=\"auto\">\n" .
			"**literal**</p>\n" .
			' ',
			$text
		);
		self::assertSame(
			[
				['p42-1', '(p)', '77777'],
				['h42-1', ' Heading ', '2'],
				['p42-2', '(p)', '77777'],
				['p42-3', '(p)', '77777'],
				['p42-4', '(p)', '77777'],
				['p42-5', '(p)', '77777'],
			],
			$para->toc
		);
		self::assertStringNotContainsString('<!--link:begin-->', $text);
		self::assertStringNotContainsString('<!--action:begin-->', $text);
		self::assertStringNotContainsString('<!--notypo-->', $text);
		self::assertContains('format_date:1767225600', $host->calls);
		self::assertContains('action:demo', $host->calls);
		self::assertContains(
			['formatter' => 'highlight/code', 'text' => 'code', 'options' => []],
			$host->format_calls
		);
	}

	public function test_wacko_formatter_uses_the_host_clock_for_a_new_page(): void
	{
		$host = new FormatterPackageTestHost();
		$parser = new WackoFormatter($host, new FormatterContext(
			disable_safehtml: true,
			page_id: null,
			method: 'show',
		));
		$output = $parser->format('=== Heading ===');
		$page_id = substr(hash('crc32', '1767225600'), 0, 5);

		self::assertStringContainsString('<h2 id="h' . $page_id . '-1"', $output);
		self::assertContains('current_time', $host->calls);
	}

	public function test_paragrafica_resolves_included_toc_entries_through_the_host(): void
	{
		$host = new FormatterPackageTestHost();
		$para = new Paragrafica($host);

		$para->correct('<!--action:begin-->include page="Other"<!--action:end-->');

		self::assertContains(
			['resolved(Other)', '(include)', '99999'],
			$para->toc
		);
	}

	public function test_post_wacko_reads_diff_actions_from_the_host(): void
	{
		$host = new FormatterPackageTestHost();
		$options = ['diff' => true];
		$parser = new PostWacko($host, $options);

		$output = $parser->format(
			'<!--action:begin-->anchor x=1<!--action:end--> ' .
			'<!--action:begin-->demo x=1<!--action:end-->',
			true
		);

		self::assertSame(
			'<span class="action">anchor:x</span> {{demo x=1}}',
			$output
		);
		self::assertSame(['action:anchor'], $host->calls);
	}

	public function test_paragrafica_uses_the_host_clock_for_an_unknown_page(): void
	{
		$host = new FormatterPackageTestHost();
		$host->page_id = '';
		$para = new Paragrafica($host);

		$output = $para->correct('text');
		$page_id = substr(hash('crc32', '1767225600'), 0, 5);

		self::assertStringContainsString('<p id="p' . $page_id . '-1" class="auto">text</p>', $output);
		self::assertContains('current_time', $host->calls);
	}

	public static function corpus_cases(): iterable
	{
		foreach (self::corpus()['cases'] as $case)
		{
			yield $case['id'] => [$case['id']];
		}
	}

	/**
	 * The shared formatter corpus runs through the parser with a fake host.
	 *
	 * The expected outputs were produced by the engine-backed parser path, so
	 * this gate also proves the fake host reproduces the wiki rendering for
	 * the whole matrix without loading the wiki.
	 */
	#[DataProvider('corpus_cases')]
	public function test_corpus_formats_without_wacko(string $id): void
	{
		$case			= self::corpus_case($id);
		$args			= array_merge(['page_id' => 42, 'method' => 'show'], $case['context']);
		$formatter	= new WackoFormatter(
			new FormatterPackageTestHost(),
			new FormatterContext(...$args)
		);

		self::assertSame($case['expected'], $formatter->format($case['source']), $id);
		self::assertFalse(class_exists('Wacko', false));
	}

	/**
	 * The shared formatter corpus.
	 *
	 * @return array<string, mixed>
	 */
	private static function corpus(): array
	{
		return json_decode(
			(string) file_get_contents(dirname(__DIR__, 2) . '/tests/unit/fixtures/wacko-formatter-corpus.json'),
			true,
			512,
			JSON_THROW_ON_ERROR
		);
	}

	/**
	 * @return array<string, mixed>
	 */
	private static function corpus_case(string $id): array
	{
		foreach (self::corpus()['cases'] as $case)
		{
			if ($case['id'] === $id)
			{
				return $case;
			}
		}

		throw new RuntimeException('Unknown corpus case: ' . $id);
	}
}
