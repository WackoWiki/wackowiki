# Formatter package boundary

The wiki formatter classes are reusable, host-independent components.
WackoWiki owns their host integration; the formatter classes do not know the
engine, the request, the database, the session or the ACLs. This boundary is
proven by a standalone PHPUnit configuration, not inferred from file placement,
and it follows the same model as the Markdown conversion package
(`docs/markdown-package.md`).

The formatter is a multi-pass pipeline, not a single entry point. Each pass
takes a host contract and returns a string; the WackoWiki adapter wires the
passes and the engine together.

```
PreFormatter  ->  WackoFormatter  ->  Typografica  ->  Paragrafica  ->  PostWacko
```

## Reusable API

| Component | Entry point | Contract |
| --- | --- | --- |
| `FormatterContext` | constructor | The explicit configuration flags and render state (`page_id`, `new_comment`, `noautolinks`, `method`, `section_tag`, `preview`). |
| `WackoFormatter` | `format(string $text): string` | The wiki-markup parser; owns the multi-pass pipeline that used to live in `src/formatter/wacko.php`. |
| `Typografica` | `correct(string $text): string` | The typography pass; takes the base path as a string and its options by reference. |
| `Paragrafica` | `correct(string $text): string` | Paragraph structuring and the table of contents; exposes `toc` after the pass. |
| `PreFormatter` | `precallback(array $matches): string` | Macro resolution before the parser (`PRE_REGEX`). |
| `PostWacko` | `format(?string $text, bool $strip_marker): string` | Resolves the link and action markers left by the parser. |
| `FormatterText` | `html()` / `text()` | The package-owned escaping and scalar-text helpers. |

The host contracts are `FormatterHost`, `ParagraficaHost`, `PreFormatterHost`
and `PostWackoHost`. They carry the operations the formatters must not perform
themselves: syntax patterns, highlighting and safe HTML, link and media
markers, the heading and section counters, the footnote label, the page
identity, link resolution, the user and date macros, action execution and the
diff-view action whitelist.

## Package-owned dependencies

The formatter classes read nothing from a host's globals or constants. The
values that once came from the wiki are owned by the package or supplied by the
host:

- `FormatterText::html()` and `FormatterText::text()` replace `Ut::html()` and
  `Ut::text()`; they keep the same UTF-8 HTML5 escaping contract.
- `Paragrafica::TOC_INCLUDE` (`99999`) and `Paragrafica::TOC_PARAGRAPH`
  (`77777`) replace the `IS_INCLUDE` and `IS_PARAGRAPH` constants. The values
  are the contract shared with the WackoWiki table of contents.
- `current_time()` on the host contracts replaces the ambient `time()` call for
  the temporary page id and the date macros.
- `diff_actions()` on `PostWackoHost` replaces the `ACTION4DIFF` constant.

A formatter class holds no `Wacko` reference, no `Ut::` call, no superglobal
and none of the wiki constants. A source guard pins this for every package
class.

## WackoWiki adapter

`WackoFormatterHost` implements all four host contracts. It snapshots the
engine configuration and render state into a `FormatterContext`, forwards the
host callbacks to `Wacko`, and keeps the heading and section counters on the
engine because the actions of the wiki read them after the body is compiled.
`src/config/autoload.conf` registers every package class without changing its
public name. The `src/formatter/*.php` scripts construct the host and the
context and return the result; `Wacko::_format()` keeps its fast path for the
packaged `post_wacko` wrapper, whose SHA-256 the core pins.

Dynamic action execution and the `post_wacko` marker resolution stay WackoWiki
integration concerns behind `PostWackoHost`; they are not part of the package.

## Shared formatter corpus

`tests/unit/fixtures/wacko-formatter-corpus.json` is the formatter twin of the
Markdown conversion corpus: a shared fixture of Wacko markup and the parser HTML
it must produce.

The expected outputs were produced by the engine-backed parser path - the same
one `WackoFormatterTest` and `FormatterBlockquoteTest` use - so they are
engine-verified rather than hand-written. The package gate runs every case
through `WackoFormatter` with the fake host, which proves the package reproduces
the wiki rendering across the whole matrix without loading the wiki.

The corpus covers the parser contract: inline formatting, the wiki, bracket,
parenthesis, URL, mail, interwiki and file links, headings and their anchors,
escaped and protected regions, the raw-HTML policy, colors, separators, quoted
lines, unordered and ordered lists (nested levels and markup inside items),
tables (several rows, markup inside cells and both closing forms), balanced and
nested block quotations, malformed quotes, and the `word:colon` target shapes.
A case may carry a `context` object that overrides the `FormatterContext`
flags, for example `allow_rawhtml` or `disable_wikilinks`.

Not in the corpus yet, because they depend on host callbacks the reference host
renders differently or on passes beyond the parser: the highlight and safe-html
formatters, footnotes, media and the `post_wacko`/`paragrafica` interactions.
They are the natural next extensions and stay covered by the wiki's own tests
until then.

To extend the corpus, run a new source through the engine-backed parser path
(`src/formatter/wacko.php` with a page id of 42 and the method `show`) and
record the source, the context overrides and the returned HTML.

## Independent verification

Run:

```sh
src/vendor/bin/phpunit -c phpunit-formatter.xml.dist
```

`tests/formatter-package/bootstrap.php` loads only the eleven package class
files. It does not load the WackoWiki test bootstrap or the engine. The package
gate has **79 tests / 272 assertions**: the boot leaves `Wacko`, `Ut` and
`WackoFormatterHost` unloaded and the wiki constants undefined; a source guard
scans every package class for engine, utility, superglobal and constant
dependencies; the autoloader registration is checked without loading it; the
escaping contract of `FormatterText` and the table-of-contents markers of
`Paragrafica` are pinned; the full pipeline runs end to end with a fake host
and matches the expected markup and table of contents; the host clock and the
diff-view action whitelist are exercised through the host; and the shared
corpus runs its 69 engine-verified cases through the parser with a fake host,
each one also asserting that `Wacko` stays unloaded.

The main WackoWiki suite and the engine-backed formatter tests still run
independently. The package suite is an additional gate, not a replacement.

## Extraction decision

The boundary is ready to evaluate for a separate Composer repository, but no
split is made here. A future package should first receive its own repository,
release and documentation; WackoWiki can then consume that release through
Composer while keeping `WackoFormatterHost`, the `src/formatter/*.php` scripts
and the current class names as its compatibility surface. The Markdown package
(`docs/markdown-package.md`) is the reference for how that extraction is staged.
