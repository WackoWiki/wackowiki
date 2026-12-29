# The test suite of the wiki

The test suite of WackoWiki is the first test suite the wiki ever had. It holds
**2763 tests and 10688 assertions** in 141 unit test classes, plus the
regression suite, the Markdown package gate and the opt-in PostgreSQL
integration suite. It runs on PHPUnit 13 on PHP 8.4 and newer.

This document explains what the suite does and why it is built the way it is:
the ground rules, the fixture wiki, the harnesses of every layer, the
strictness policy, the guards that prove the fixes, and the tools around the
suite. The in-folder readmes (`tests/README.md`, `tests/regression/README.md`,
`tools/README.md`) are the quick references; this document is the long form.
It is written as plain Markdown so that it can also live on the wiki as a page
and be edited by its users — see [the feedback loop](#the-feedback-loop-with-the-wiki-documentation)
at the end.

## Why the wiki has a test suite

WackoWiki grew out of a legacy codebase: a core class of thousands of lines,
fragments that run in the scope of that core (the actions, the handlers, the
modules of the administration panel, the pages of the installer), three SQL
dialects, sixty-two languages and a community folder of extensions. Modernizing
that code without a net is guesswork. The suite is the net, and it is also an
executable specification:

- **Every pinned behaviour is a decision.** A test that names an address, a
  counter, a redirect or a message is a decision of the project written where
  it can be read and run. Changing the decision means changing the test on
  purpose, not breaking it by accident.
- **Every stage ends green.** The suite was expanded in stages: the lifecycle
  of a page first, then the revisions, the comments, the attachments, the
  search, the tags, the navigation, the counters, the caches, the redirects,
  the links, the mail, the language, the rendering, the accounts, the helpers —
  and then the end-to-end path, the memory budget, the static analysis and the
  dialects. Each stage ended with the whole suite green before the next began.
- **Every run is reproducible.** No test needs the network, a live database, a
  live wiki cache, the wall clock or unseeded random data. The suite runs the
  same on every machine and on every commit.
- **The schema is the production schema.** The fixture wiki is built from
  `src/setup/database/sqlite.php`, not from a test schema. A schema change
  breaks the tests on purpose, and that is the point.

## Ground rules

The suite works by a small set of rules. They are the rules of every change to
the tests:

1. **One stage at a time**, in order. Every stage ends green.
2. **Never weaken a test to match a bug.** If the test is right, the production
   code is wrong and gets fixed. If the test is wrong, the test is fixed — and
   the reason is written down.
3. **Fix obvious errors and legacy code right away** instead of writing a test
   that documents the bug.
4. **No network, no live database, no live wiki cache, no wall clock, no
   unseeded random data** in the tests. Everything is deterministic and
   self-contained.
5. **Every fix that the suite discovers gets an entry in the verification
   script of its stage** (see [the verification
   scripts](#the-verification-scripts-the-mutation-guards)): the script undoes
   the fix in the working tree, runs the guarding test and expects it to fail.

## The suites and their configurations

| Suite | Directory | Configuration | What it proves |
| --- | --- | --- | --- |
| `unit` | `tests/unit/cases` | `phpunit.xml.dist` | Self-contained classes and the wiki of the fixture: no live database, no HTTP request, no live wiki cache. |
| `regression` | `tests/regression/cases` | `phpunit.xml.dist` | The response-memory work: the formatters return their result, the include machinery keeps its legacy scope, the response layer behaves. |
| `markdown-package` | `tests/package` | `phpunit-markdown.xml.dist` | The Markdown package boundary: the converters run with the wiki unloaded. |
| `postgresql` | `tests/integration/cases` | `phpunit-integration.xml.dist` | The live PostgreSQL behaviour: triggers, events, backup and restore. Opt-in, see below. |

The first three run deterministically everywhere. The `unit` and `regression`
suites share `tests/bootstrap.php`, which defines the constants of the wiki,
loads the Composer autoloader and raises the memory limit of the test process
to 512 MB (the suite reads every message set of the wiki; the default of the
command line of PHP, 128 MB, is not enough).

Current scale:

| Suite | Tests | Assertions |
| --- | --- | --- |
| unit + regression | 2763 | 10688 |
| markdown-package | 81 | 167 |
| postgresql (opt-in) | 14 | 81 |

## The fixture wiki

The heart of the suite is the **fixture wiki** — a deterministic wiki built
from the production schema, seeded with rows every test can rely on.

`tests/unit/support/TestWiki.php` is the factory: it builds the database
(`FixtureDatabase`), the HTTP layer (`unit_test_http`) and the engine of the
wiki, and `dispose()` removes the wiki again (the connection of the database is
closed, the files of the attachments are removed).

`tests/unit/support/FixtureDatabase.php` creates the production schema of
`src/setup/database/sqlite.php` in an **in-memory** SQLite database (through
the `sqlite3` extension, so that `REGEXP` can be registered) and seeds
deterministic rows. The rows the tests lean on:

- **Pages**: `TestPage` (page id 2) was changed twice — its current version
  lives in the page row (`version_id` 3, `latest` 2) and version 1 lives in the
  revision table. Every other page has one revision. `News` (id 13) and
  `Forum` (id 14) are the cluster roots. `TestPage/SubPage` (id 3) links the
  fixture file so the tests of the cluster of a file work.
- **Users**: `TestUser` (id 2, owns and writes the pages), `System` (id 4, the
  system account with a real id), `PendingUser` (id 6, a pending registration
  with its `user_setting` row). The names of the users are not
  case-sensitive.
- **Comments**: `Comment1` (id 11, on page 2) and `Comment2` (id 15, on page
  3). A comment is never more readable than the page it comments.
- **Files**: `photo.png` (file id 1) of page 2, used by pages 2 and 3.
- **ACLs**: read `*`, write `$`, comment `$`, create `$`, upload empty; the
  topics of a forum get `create` empty and `write` the author; a comment may
  only be read.
- **Group aliases**: the members of a group are separated by the **literal two
  characters `\n`** — the way the production writes them.
- **Configuration**: read from `src/config/config_defaults.php`, so
  `store_deleted_pages` is 1 by default (removing a version or a comment marks
  it deleted rather than destroying it). The seed of the wiki (`system_seed`)
  is hashed when the configuration is read (`system_seed_hash`); the hash is
  the key of the codes of the wiki.

`FoundationTest` pins this contract: a change to the fixture that a test does
not expect fails the suite before the test itself can mislead.

## Disposable directories

No test writes into the repository. `tests/bootstrap.php` builds a set of
disposable directories for every process (per PID) and removes them after the
run: the configuration directory, the two upload directories, the cache
directories of the bad-behaviour library and of the feeds. The helper
`wacko_test_root($name)` names every one of them; the root is the environment
variable `WACKO_TEST_TMP` or the directory of the system temporary directory
when that variable is not set. The `HTTP_403` / `HTTP_404` constants point at
the SVG files of the wiki, so the error pages render from the repository.

The harnesses add their own isolation on top: `UnitTestCase` gives every test a
temporary root that is removed when the test finishes, and the process
harnesses (below) run their wiki in a subprocess with its own disposable
directory.

## The harnesses

The wiki has three kinds of code: the **classes** of the layer (`src/class`),
the **fragments** that run in the scope of the core (the actions, the handlers,
the modules of the administration panel, the pages of the installer, the
templates of the theme) and the **end-to-end request** of a visitor. Each kind
has a harness that gives the test the scope it needs.

### The in-process harnesses

| Harness | Use it for | What it gives the test |
| --- | --- | --- |
| `UnitTestCase` | Every unit test | The disposable temporary root; the base of all harnesses below. |
| `ActionTestCase` | The actions (`src/action`) | The engine with the fixture database and the HTTP stub; `request()`, `post()`, `show_page()`, `login_as()`, `redirects()`, `messages()`; the trait `RunsActions` runs an action with the working directory set to `src` and restores it. |
| `PageHandlerTestCase` | The page handlers (`src/handler/page`) | A handler is reached through `Wacko::method($name)`, the way the core reaches it; the trait `RunsHandlers` and `SourceDirectory` support the run; the superglobals are reset before and after every test. |
| `CoreTestCase` | The operations of the core | The engine plus helpers for the rows of the fixture (`page_row()`, `page_id()`, `revisions()`, `acls()`, `rights_of()`, `log()`); core operations must not depend on the ambient request context. |
| `AdminModuleTestCase` | The modules of the administration panel | The panel context (the module, the tag, the context chain), `form_values()` to parse a rendered form, `post()` with optional GET parameters; the redirects, the JSON responses and the terminations of the panel are caught instead of ending the test. |
| `EndToEndTestCase` | The whole path of a visitor | The browser of the test: it holds the request, hands it to the engine the way the production does and keeps the answer; `form_fields()` reads the forms of the answer so a test can fill them in and send them back — every form of the wiki carries the token of the form, a request without it is not processed. |
| `SetupTestCase` | The pages of the installer | The installer scope (`$config`, `$base_path`, the tables and the queries). |
| `RegressionTestCase` | The response-memory regression checks | The harness of `tests/regression`, with its own support files. |

The engine doubles live beside them: `CoreTestEngine` and `WackoEngine` remember
the mail instead of sending it, and `Mail`, `SessionStore`, `HttpResponse`,
`CssStyleSheet`, `MessageScanner`, `MessageVisitor`, `SimplePieStub` and
`LegacyIncludeEngine` support the layers that need a controlled stand-in.

### The process harnesses

Some things cannot run in the process of the test: the memory of the request
belongs to the process, the configuration harness must not pollute the engine
of the test, and the sidecars are processes of their own. These harnesses run a
fragment of the wiki in a subprocess and read its answer:

| Harness | Use it for |
| --- | --- |
| `MemoryProcess` | The memory budget: the request of the fixture wiki in a process of its own, with `opcache.enable_cli=0` so the measurement does not depend on the environment. |
| `SettingsProcess` | The settings harness: the actions `boot`, `sequence` and a `Settings` method name with JSON arguments. |
| `FormatterProcess` | The fallback of the formatters in a clean process. |
| `HttpProcess` | The HTTP layer in a subprocess. |
| `FeedProcess` | The feeds of the wiki in a subprocess. |
| `MailQueueProcess` | The bounded CLI of the mail queue. |
| `InstallerProcess` | The installer in a subprocess. |
| `AdminModuleProcess`, `AdminPanelProcess` | The modules and the panel of the administration in a subprocess. |
| `McpProcess` | The read-only MCP sidecar: the real stdio server in a disposable wiki, with `WACKO_MCP_SOURCE` isolating the site. |

### The traits

`RunsActions`, `RunsHandlers`, `RunsFormatters`, `RunsThemes` and
`RunsAdminModules` carry the mechanics of a run (the working directory, the
includes, the restoration of the scope); `SourceDirectory` names the source
directory of the wiki. A formatter script is tested by including it with the
engine bound as `$this`; a theme fragment runs with the directory of the
sources as the working directory.

## The strictness of the suite

`phpunit.xml.dist` (and the two other configurations) sets:

- `beStrictAboutOutputDuringTests` — a test that writes output without
  returning it fails;
- `failOnRisky`, `failOnWarning`, `failOnNotice`, `failOnDeprecation` — a
  deprecation or a warning makes PHPUnit exit 1 even when all the assertions
  pass;
- `failOnPhpunitDeprecation` — the deprecations of PHPUnit itself (the API of
  the runner that the test tree uses) fail the suite as well;
- `memory_limit` 512 MB in `tests/bootstrap.php`.

Diagnostics that are suppressed with `@` do **not** fail the suite — the wiki
suppresses the races it knows (a session file that the garbage collector
removed, a file that another process holds) on purpose.

The strictness is the policy of the project: a warning is a defect, and a
defect is fixed, not tolerated. The suite runs on PHPUnit 13, which requires
PHP 8.4 — the base version of the wiki.

## Determinism and the data rules

The suite has no wall clock and no unseeded random data:

- **The timestamps of the fixture are fixed** (the revisions of `TestPage` were
  written 2024-01-01 and 2024-01-02). A test that needs "now" controls it.
- **The randomness of the wiki is seeded**: the seed of the wiki
  (`hashid_seed` = `wacko-fixture-seed`) keys the codes of the wiki (the
  confirmation of an address, the renewal of a password), and the tests that
  need a token read it from the seed or from the row that was written.
- **The counters are absolute recounts**: `count_pages()`, `count_comments()`,
  `count_files()`, `count_revisions()` recount instead of incrementing, so the
  counters heal themselves and the tests compare against the recount.
- **The group aliases are the literal two characters `\n`**, because the
  production writes them that way; a test that splits them splits on them.
- **The versions of a page live where the production lives them**: the current
  version in the page row (`version_id`, `latest` = 2), the older versions in
  the revision table (`latest` = 0). `FoundationTest` pins this.

## The names and the style

The test tree is written in **snake case**: the test methods are
`test_snake_case` (PHPUnit requires the `test` prefix; the descriptive part is
snake_case, and the article `the` is omitted from the words of a name because
it adds no meaning), the assertions are static calls (`self::assert*()`, never
`$this->assert*()`), and one test class lives in one file named after the
class. The names that a framework or an interface mandates (`setUp()`,
`offsetGet()`, …) keep their mandated spelling.

The production code style stays the reference for the fixtures and the support
code: tabs, Allman braces, snake_case.

Two tools keep the rule alive (see `tools/README.md`):

```bash
php tools/scan_camel_case.php tests         # the camel case names of the test tree
python3 tools/snake_case_tests.py --check   # the names that would collide
python3 tools/snake_case_tests.py           # the conversion of the names
```

## The coverage guards

Four tests hold the list of the parts of the wiki that **no test mentions**:

- `CoreCoverageTest` — the methods of the core (`src/class/wacko.php`);
- `ActionCoverageTest`, `HandlerCoverageTest`, `AdminCoverageTest` — the files
  of the actions, of the handlers and of the modules of the administration.

The baseline of the core is **empty**: every method of the core is reached by
the test tree. A new method that no test reaches breaks the guard until the
test tree names it — the guard turns "not tested yet" into a failing build
instead of a silent gap. `tools/scan_reach.py` answers the same question from
the outside.

## The memory budget

The formatters of the wiki and the request of the wiki have a memory budget.
`MemoryBudgetTest` measures the memory of a request of the fixture wiki in a
process of its own (`MemoryProcess`, with the opcache of the CLI off) and
compares it with the measurement of the last release
(`tests/baselines/memory.json`, measured with the same harness):

- the **budget is the memory above the boot**: the boot (the classes are
  compiled, the database is seeded) is the price of every request, the growth
  above the boot is the price of the request;
- the kinds of the request are `page`, `page_body` (a body of 256 KiB),
  `handler` and `action`;
- a doubling of the memory use is visible in the comparison.

The figure of the panel of the diagnostics is the high-water mark of the
allocator of PHP (`memory_get_peak_usage(true)`); the panel names the figures
and shows the memory of the request above the boot of the wiki.

## The message sets and the translations

The suite reads **every message set of the wiki** — the message set of the
wiki, of the administration panel, of the browser and the two message sets of
the installer (250 files) — in **62 languages**:

- `LanguageFileTest` guards the checker of the message sets itself (a file that
  does not parse, a key that is written twice);
- `MessageCatalogueTest` proves that the messages are translated in every
  language, that the symbols of the units are the same in every language, that
  the repairs of the wrong translations are still there, that no message holds
  the marks of a line break, that the scheme of every language holds the
  English name and the endonym, and that every language names every other
  language;
- the rules of the translation live in
  `tests/unit/fixtures/translation_exceptions.json` and the repairs in
  `tests/unit/fixtures/translation_corrections.json`; the tools of the
  translation (`tools/scan_untranslated.py`, `tools/dump_pending.py`,
  `tools/apply_translations.py`, …) read the same files, so a rule written once
  is enforced by the suite and by the pipeline alike.

## The Markdown package gate

`phpunit-markdown.xml.dist` loads **only the two converter classes**
(`src/formatter/class/markdown.php` and
`src/formatter/class/markdown_import.php`) and the shared corpus — the wiki is
not loaded. The gate proves that the converters are a package of their own:
they can be reused without the engine, and nothing in the wiki can leak into
them.

The corpus (`tests/unit/fixtures/markdown-wacko-conversion.json`) is the shared
semantic contract between Wacko markup and CommonMark/GFM: the baseline, the
conversion decisions, the source in both directions and the expected outputs.
The supported cases must hold exactly; the pending cases are requirements of
the conversion work, not accepted behaviour. The JavaScript side of the corpus
runs with `node tools/check_markup_conversion.mjs`.

## The PostgreSQL integration suite

The live PostgreSQL suite is **separate from the deterministic suites and runs
only against an explicitly named disposable database**: the environment
variable `WACKO_TEST_PGSQL_DSN` must name it. Without the variable the suite
does not run — there is no live database in the default run, by design.

It covers what only a live server can prove: the trigger-generated page and
attachment events of the machine synchronization, the full backup and restore
(including the archive defect the suite exposed: the table triggers were
restored without their functions), and the behaviour of the driver, the
sessions and the extensions on PostgreSQL.

## The verification scripts

Every fix the suite discovers is guarded by a **mutation guard**: a script that
undoes the fix in the working tree, runs the test that guards it and expects
the test to **fail**. A fix without a guard is not a fix — the guard proves the
test can see the defect.

There are 31 scripts in `tests/`: `verify_fixes_regressions.py` (the general
regression guards) and one per stage (`verify_fixes_stage6.py` …
`verify_fixes_stage38.py`, plus `verify_fixes_stage16_community.py` for the
community folder). Every entry of a script names the fix, the file, the fixed
text, the broken text and the guarding test:

```python
{
    'name': 'the fuzzy user agent comparison stays bounded',
    'file': 'src/class/session.php',
    'fixed': 'private const USER_AGENT_FUZZY_LIMIT = 256;',
    'broken': 'private const USER_AGENT_FUZZY_LIMIT = 100000;',
    'test': 'SessionTest::test_long_near_user_agent_is_rejected_without_fuzzy_comparison',
},
```

Run one with `python3 tests/verify_fixes_regressions.py`. The script restores
the working tree when it finishes. **Never run a verification script and the
suite at the same time** — the script temporarily removes a fix, and the suite
would see a wiki without it.

## The development tools

`tools/` holds the instruments of the development; `tools/README.md` documents
every one of them. In short:

| Tool | What it does |
| --- | --- |
| `MemTrace.php`, `mem-trace.php`, `bin/mem-profile.php` | The memory instrumentation: where the memory of a request went. |
| `LanguageFileChecker.php`, `bin/check-lang-files.php` | The checker of the message sets (`composer lint-lang`). |
| `scan_untranslated.py`, `dump_*.py`, `apply_translations.py`, `check_translation_batch.py`, `clone_language_files.py`, `add_language_names.py`, `merge_translation_exceptions.py`, `verify_translation_fixes.py` | The pipeline of the translation of the message sets. |
| `scan_camel_case.php`, `snake_case_tests.py` | The names of the test tree. |
| `build_fragments_baseline.py`, `phpstan_report.py` | The analyser: the baseline of the fragments and the report of the findings. |
| `scan_reach.py` | The reach of the test suite: what is not tested yet. |
| `check_editor_markup.mjs`, `check_markup_conversion.mjs` | The JavaScript checks: the markup helpers of the editor and the conversion corpus. |
| `check_admin_palette.py` | The palette of the administration panel against the repository. |

The tools are autoloaded through the `autoload-dev` section of `composer.json`,
so a deployment that runs `composer install --no-dev` never loads them.

## Running the suite

```bash
composer test                                # the whole suite
src/vendor/bin/phpunit --filter <Name>       # one test or one class
src/vendor/bin/phpunit --testsuite unit      # only the unit suite
src/vendor/bin/phpunit -c phpunit-markdown.xml.dist  # the Markdown package gate
composer test:integration                    # the live PostgreSQL suite (WACKO_TEST_PGSQL_DSN)

python3 tests/verify_fixes_regressions.py    # the verification scripts
python3 tests/verify_fixes_stage<N>.py

composer phpstan                             # the static analysis
composer lint-lang                           # the checker of the message sets
node tools/check_editor_markup.mjs           # the markup helpers of the editor
node tools/check_markup_conversion.mjs       # the conversion corpus
```

The memory limit of the test process is raised by the bootstrap; nothing else
needs configuration. The suite is deterministic: two runs on the same commit
give the same answer.

## What the suite does not cover

Honesty about the gaps is part of the document:

- **No browser end-to-end run.** The JavaScript of the wiki (the editor, the
  sticky rail, the upload tab) is checked by the Node.js tools, not by a
  browser; the panels of the visitor are drawn by the server and the browser
  script never moves a panel.
- **The live PostgreSQL suite is opt-in.** A commit that touches the dialects
  without the disposable database does not prove the PostgreSQL path.
- **No CPU or time budget.** Only the memory budget is pinned; a slow request
  is not a failing build.
- **The community folder is analysed but not fully reached.** The coverage
  guards name the core, the actions, the handlers and the administration
  panel; the extensions of `community/` are held by the analyser and by the
  tests that exercise their fragments.
- **One known flake.** `McpProcessTest::test_unknown_user_is_rejected_before_protocol_input`
  occasionally fails under the load of the full suite (the sidecar reports a
  database error instead of rejecting the user cleanly) and passes on the
  rerun. It is documented here until it is fixed; a flaky test is a defect, not
  a feature.

## Adding a new test

The recipe, in order:

1. **Pick the harness.** A class of the layer → `CoreTestCase` or a plain
   `UnitTestCase`; an action → `ActionTestCase`; a page handler →
   `PageHandlerTestCase`; a module of the panel → `AdminModuleTestCase`; the
   whole request → `EndToEndTestCase`; something that needs its own process →
   the matching process harness.
2. **Use the fixture wiki**, never the live wiki, and never a database that
   outlives the test.
3. **Keep it deterministic**: fixed times, seeded tokens, no network.
4. **Name it well**: `test_what_the_test_proves`, snake case, one behaviour per
   test method.
5. **Assert with the static calls** (`self::assertSame`, …) and pin the
   contract, not the implementation: the address, the counter, the redirect,
   the message.
6. **Run the suite green** — the whole suite, not only the new test.
7. **If the test found a bug you fixed, add the guard**: an entry in the
   verification script that undoes the fix and expects the new test to fail.
8. **Document a user-visible behaviour** — in the docs of the feature, and here
   if the suite itself changed.

## The feedback loop with the wiki documentation

This document is deliberately written as plain Markdown — headings, tables,
lists and code fences, no wiki-specific markup — because it has a second life
planned for it:

1. The wiki imports Markdown conservatively (the importer of
   `src/formatter/class/markdown_import.php`): this document can be imported
   as a wiki page without loss, diagnostics included.
2. On the wiki, the page is editable by the users of the wiki — the people who
   run the wiki and meet the behaviour the suite pins are exactly the people
   who can correct it.
3. The wiki exports clean Markdown again (the `export.md` handler and the
   Markdown export of the pages), so an edit made on the wiki comes back to the
   repository as text a maintainer can review and back-port.

The round trip is the point: the repository holds the source of truth, the
wiki holds the living copy, and the tests hold the contract both of them must
respect. When an edit on the wiki changes a meaning the suite pins, the
back-port updates the test on purpose — and the decision stays visible, in the
test and in this document, instead of vanishing into a wiki revision.