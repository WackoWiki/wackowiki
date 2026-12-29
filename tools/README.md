# Development tools

The tools in this directory are used while the wiki is developed. They are
not part of a production installation: they are autoloaded through the
`autoload-dev` section of `composer.json`, so a deployment that runs
`composer install --no-dev` never loads them.

```
tools/
├── MemTrace.php             the memory instrumentation (class, PSR-4)
├── LanguageFileChecker.php  the checker of the message sets (class, PSR-4)
├── mem-trace.php            the global functions of the instrumentation
├── build_fragments_baseline.py  the baseline of the fragments of the analyser
├── phpstan_report.py        the report of the findings of the analyser
├── scan_reach.py            the scan of the reach of the test suite
├── scan_camel_case.php      the camel case names of the test tree
├── snake_case_tests.py      the collision check and the conversion of the names
├── check_admin_palette.py   the palette of the admin panel against the repository
├── check_editor_markup.mjs  the check of the markup helpers of the WikiEdit
├── check_markup_conversion.mjs  the supported cases of the Markdown/Wacko corpus
├── scan_untranslated.py     the counter of the placeholders of the message sets
├── dump_pending.py          the list of the pending messages of every language
├── dump_translated.py       the messages that the translation has translated
├── dump_corrections.py      the repairs of the wrong translations
├── dump_key.py              the value of a key of a message set in every language
├── dump_keys.py             the values of a list of keys in every language
├── dump_values.py           the values of a message set of a language
├── dump_message_set.py      the values of a message set as a batch of translations
├── build_corrections_fixture.py  the file of the fixtures of the repairs
├── apply_translations.py    the writer of a batch of translations
├── check_translation_batch.py     the check of a batch of translations
├── clone_language_files.py  the files of the message sets of a new language
├── add_language_names.py    the names of the languages in every language
├── merge_translation_exceptions.py  the exceptions of the translation into the file of the fixtures
├── verify_translation_fixes.py    the verification of the fixes of the translation
├── bin/
│   ├── check-lang-files.php the checker of the message sets (program)
│   └── mem-profile.php      the profiler that reads the log file
└── README.md                this file
```

## What belongs here

| Location | Use it for | Example |
| --- | --- | --- |
| `tools/` | Code that is **called from within the wiki**, e.g. a measurement or a helper that the application uses while it is developed. | `mem_trace('edit: before body')` |
| `tools/bin/` | Standalone programs that are **run by hand** and read the data of a tool. | `php tools/bin/mem-profile.php` |
| `scripts/` | One-off tasks that are run by hand and do not belong to the application, e.g. a migration or a seed script. | *(not used yet)* |
| `bin/` | Executable entry points that are part of the published package. | *(not used yet)* |

The rule of thumb: if the wiki code calls it, it is a tool and it lives in
`tools/`; if a developer starts it from the shell, it is a program and it
lives in `tools/bin/` (or `scripts/` when it has nothing to do with the
tools).

The classes of `tools/` are autoloaded with PSR-4:

```json
"autoload-dev" : {
	"psr-4" : {
		"WackoWiki\\Tools\\" : "tools/"
	},
	"files" : [ "tools/mem-trace.php" ]
}
```

After changing `composer.json` run `composer dump-autoload`, otherwise the
new files are not known to the autoloader.

## The memory instrumentation

### What it does

`mem_trace()` writes one JSON line per measurement into a log file. Every
line holds the memory usage of the request at that point, so the profiler can
show where the memory was allocated and how much of it a single place costs.

| Field | Meaning |
| --- | --- |
| `req` | The identifier of the request, so the events of one request can be grouped |
| `pid` | The process that served the request |
| `seq` | The number of the event inside the request |
| `ts` | The time of the event |
| `uri` | The requested URI |
| `label` | The place in the code that was measured |
| `stage` | The phase of the request, e.g. `render` or `cache` |
| `used` | The memory that is in use (without the allocator overhead) |
| `real` | The memory that is reserved by the allocator |
| `peak` | The peak memory of the request |
| `buf` | The size of the output buffer |

### How to use it

1. Install the development dependencies, they contain the autoloader of the
   tools:

   ```bash
   composer install
   ```

2. Choose the file the measurements are written to. The environment variable
   `WACKO_MEM_TRACE_LOG` is the simplest way, the constant of the same name
   wins over it:

   ```bash
   export WACKO_MEM_TRACE_LOG=/tmp/wacko-mem-trace.jsonl
   ```

   Without a configuration the file `/tmp/wacko-mem-trace.jsonl` is used.

3. Measure the places you are interested in. The call is a single line and
   works everywhere in the wiki code:

   ```php
   mem_trace('edit: before body');
   mem_trace('edit: after body', 'render');
   ```

   `mem_budget('edit: before body', 8.0)` reports a request that uses more
   than the given number of megabytes in the error log, without writing a
   log file.

4. Read the log with the profiler:

   ```bash
   php tools/bin/mem-profile.php /tmp/wacko-mem-trace.jsonl
   ```

   The profiler prints the requests grouped by their kind (page, asset, api,
   file), the requests with the largest single allocation and the requests
   that are over the budget. A single request is inspected with its
   identifier:

   ```bash
   php tools/bin/mem-profile.php /tmp/wacko-mem-trace.jsonl --req=12345
   ```

   The budget of the report is changed with `--budget=2.0` (megabytes).

5. Remove the measurements again. They are a development aid and must not
   stay in the code of a release. A leftover call is harmless in a
   development installation, because the functions are always defined there;
   `src/class/init.php` defines an empty fallback for a production
   installation without the development dependencies.

### Notes

- The log file is written with `LOCK_EX`, so several workers may write into
  the same file. The events of one request belong to the same `req` value.
- The end of a request is reported as the event `shutdown: end of request`.
  It is written only when the request has at least one measurement, so a
  request without measurements leaves no file behind.
- The instrumentation measures the memory of the process, not of a single
  object. Release the memory of a large structure (`$body = null;`) and
  measure again to see the effect.

### The instrumentation and the budget of the suite

The instrumentation of this directory is the instrument of the development.
The **budget of the memory** is a test of the suite
(`tests/unit/cases/MemoryBudgetTest.php`): it measures the memory of a
request of the wiki of the fixture in a process of its own
(`tests/unit/support/MemoryProcess.php`) and compares it with the
measurement of the last release (`tests/baselines/memory.json`).

The two belong together but they answer different questions:

| The instrument | The question |
| --- | --- |
| `mem_trace()` | *Where* did the memory of this request go? |
| `MemoryBudgetTest` | *How much* memory does a request of the wiki need? |

The instrument needs a call in the code of the wiki and it is removed again
before a release; the budget needs no call at all: it measures the wiki from
the outside and it runs on every commit.

The figure that the panel of the diagnostics shows is the high-water mark of
the allocator of PHP (`memory_get_peak_usage(true)`): it is not the memory
that the request holds at the same time. The panel names the figures and it
shows the memory of the request above the boot of the wiki.

## The checker of the message sets

### What it does

A message set is a PHP file that holds an array of messages. Two defects of
such a file are invisible to the runtime of the wiki until a message is looked
up:

- a file that does not parse: the wiki loads it and dies with a parse error,
  the message set of the language is simply not there;
- a key that is written twice: the second value wins, the first one is lost
  without a trace.

`LanguageFileChecker` reads the files with the parser of PHP
(`nikic/php-parser`, a development dependency) and reports both. It reads the
message sets of the wiki (`src/lang`), of the administration panel
(`src/admin/lang`) and of the installer (`src/setup/lang`).

### How to use it

```bash
composer lint-lang                          # the script of composer.json
php tools/bin/check-lang-files.php          # the program itself
php tools/bin/check-lang-files.php <dir>    # the message sets of another wiki
```

The program prints one line per defect:

```
/lang/wacko.en.php:42: the key "alpha" is written twice (the first one is on line 17)
```

and ends with the exit code 1 when it found something.

### Notes

- Every array of a file is a level of its own: the same key in two arrays of
  the same file is not a duplicate, the second array replaces the first one
  as a whole.
- A key that is built at runtime cannot be checked, the checker leaves it
  alone instead of reporting a false defect.
- The tests of the checker are `tests/unit/cases/LanguageFileTest.php`: they
  read every message set of the wiki and they prove with synthetic files that
  the checker finds a duplicate key, a duplicate key in a nested array and a
  file that does not parse.
- The checker is a step of the workflow of the CI of the wiki
  (`.github/workflows/ci.yml`).

## The translation of the message sets

### What it does

The wiki has five message sets: the message set of the wiki (`src/lang`), the
message set of the administration panel (`src/admin/lang`), the message set of
the browser (`src/js/lang`) and the two message sets of the installer
(`src/setup/lang`). Every one of them holds the same text in 62 languages of
the wiki. A text that is still English is a visitor that reads English.

The tools of this directory count the texts that are still English, list the
repairs of the texts that another machine has translated wrongly and write
the translations into the files of the languages.

### How to use it

```bash
python3 tools/scan_untranslated.py --count            # the counter of the placeholders
python3 tools/scan_untranslated.py --set wacko --show  # the list of the placeholders
python3 tools/dump_pending.py /tmp/pending             # the pending messages of every language
python3 tools/dump_corrections.py                      # the repairs of the wrong translations
python3 tools/build_corrections_fixture.py             # the file of the fixtures of the repairs
python3 tools/verify_translation_fixes.py              # the verification of the fixes
```

A batch of translations is a JSON file that names the file of the language and
the text of every message:

```json
{
	"wacko.de.php": {
		"FeedMulti": "Mehrfach-Feed"
	}
}
```

`python3 tools/apply_translations.py /tmp/tr/batch.json` writes the texts into
the files of the languages. A key of a nested array is named with a dot
(`LicenseArray.7`), an array of the file is written as an array of the texts.
`python3 tools/check_translation_batch.py /tmp/tr/batch.json` reads the file
of the language again and reports the values that did not land on the key of
the batch: a key of the batch that is not in the file is an error of the
batch.

### A new language

A language that the wiki does not speak yet needs five files (one for every
message set). The scripts of this directory do the work that does not depend
on the language:

```bash
# the files of the message sets of the language, copied from the English ones
python3 tools/clone_language_files.py sk

# the names of the languages in every language of the wiki
python3 tools/add_language_names.py

# the batch of the translations: the English texts of every message
python3 tools/dump_message_set.py --lang sk --out /tmp/wacko-tr/sk
```

The translator replaces the English texts of the batch with the texts of the
language and writes them into the files with
`python3 tools/apply_translations.py`.

The name of the language in the array of the names of the languages
(`LanguageArray`) has to be in every language file of the wiki: the script
`add_language_names.py` adds the names that a file does not know yet. The
array of the English file is the reference: it names every language of the
wiki.

The **scheme of the language** (`lang_scheme` of the file of the wiki of the
language) holds the English name of the language (`name`), the name of the
language in the language itself (`endonym`), its code, the direction of its
text and its locale. The English name is the name of the English catalogue
(the `LanguageArray` of `src/lang/wacko.en.php`), the endonym is the name of
the catalogue of the installer (the `LanguageArray` of
`src/setup/lang/installer.all.php`).

The script holds the names of the languages in four tables: `NAMES` (the names
of the languages of the first wave — Belarusian, Bengali, Irish, Georgian,
Kazakh, Slovak, Slovenian and Swahili), `MORE_NAMES` (the names of the
second wave — Uzbek, Azerbaijani, Kannada, Malay, Malayalam, Sinhalese,
Telugu, Marathi and Malagasy), `THIRD_NAMES` (the names of the third wave
— Afrikaans, Catalan and Galician) and `FOURTH_NAMES` (the names of the fourth
wave — Albanian, Lithuanian, Latvian, Macedonian, Icelandic, Basque, Khmer
and Kurdish). A language that is added to the wiki needs an entry in them and a
code in `ORDER`.

The file of a new language is a copy of the English one: its array of the
names of the languages holds the names of English. The table
`NEW_CATALOGUES` holds the names of **every** language of the wiki in the
language of the new catalogue — the script replaces the names of English with
them. The catalogue of the installer holds the names of the languages in the
language itself (the endonyms): the table `INSTALLER_NAMES` holds them.

A word that is the same in the language and in English is an exception of the
rules of the translation: the translator writes the exceptions of the language
into a JSON file of the format of the file of the fixtures and the script
`python3 tools/merge_translation_exceptions.py /tmp/wacko-tr/sk/exceptions.json`
writes them into `tests/unit/fixtures/translation_exceptions.json`.

### Notes

- The **rules of the translation** live in
  `tests/unit/fixtures/translation_exceptions.json`: the technical values
  (`HTML`, `Ctrl`, the symbols of the units, the values of the headers of the
  HTTP), the keys whose text is the same in every language by their nature and
  the keys that hold the English text in a language on purpose. The counter of
  the placeholders and the test of the catalogue (`MessageCatalogueTest`) read
  the same file.
- The **repairs of the wrong translations** live in
  `tests/unit/fixtures/translation_corrections.json`: the file holds the text
  of every repair and the text that was there before it. The test of the
  catalogue holds the texts of the repairs, the script of the verification of
  the stage 16 puts the old texts back into the files of the languages.
- A message that holds the marks of a line break (`\n` and `\t` as two
  characters) shows them in the interface instead of the line break itself:
  the guard is
  `MessageCatalogueTest::test_messages_do_not_hold_marks_of_a_line_break()`, the
  file of the browser holds the marks of a line break as the escape of the
  language of the browser, that escape is a line break when the file is read.
- The counter of the placeholders counts the texts that are English, it does
  not see a text that another machine has translated wrongly: those texts are
  found by reading them. A text that holds the characters of a foreign script
  is such a text: the scanner of the scripts of the languages finds them.

## The baseline of the fragments of the analyser

### What it does

The fragments of the wiki (the actions, the handlers, the modules of the
administration, the pages of the installer, the templates of the theme) and
the fragments of the community folder (the actions, the handlers and the
formatters of the extensions) are not units of their own: they are parts of
a method of the core of the wiki and they use the variables of the scope that
includes them. The analyser reads every file on its own, it does not know the
scope of the fragment.

Every fragment of the wiki declares its scope in a docblock of the file (the
engine of the wiki, the template of the page, the configuration of the
installer), the analyser knows the scope then. The script writes the
baseline of the findings that are left: one entry for every family of the
findings and every directory of the fragments, with the count of the
findings of the family. The analyser checks the count: a new finding of the
family (or a finding that is gone) breaks the analysis.

### How to use it

```bash
python3 tools/build_fragments_baseline.py
```

The script runs the analyser with the config `phpstan-baseline-free.neon`
(the parameters of the wiki without the baselines) and writes the file
`phpstan-baseline-fragments.neon` in the root of the repository.

### Notes

- The baseline of the wiki is **empty**: every finding of the analyser is
  fixed, a finding that is not fixed is not parked, it is a defect of the
  wiki. The script is the tool that measures the findings, not a tool that
  hides them.
- The script runs the analyser in the `src` directory: the paths of the wiki
  are relative to the working directory of the wiki.

## The report of the findings of the analyser

`phpstan_report.py` runs the analyser with the config
`phpstan-baseline-free.neon` (the parameters of the wiki without the
baselines) and prints the findings of every file, grouped by the file and by
the family of the finding:

```bash
python3 tools/phpstan_report.py                  # the whole code of the wiki
python3 tools/phpstan_report.py action/ class/   # only these directories
```

The report holds every finding of the wiki, not only the findings that are
not parked in a baseline: it is the tool that measures the work of the
stages. The community folder (the extensions of the wiki) is a part of the
code of the wiki, the report holds its findings as well.

## The check of the markup helpers of the WikiEdit

### What it does

The editor of the wiki offers buttons that write the markup of the wiki into
the text of the page: bold, italic, underline, strike-through, small, the
headings, the lists and the two kinds of code (the inline code `##…##` and the
code block `%%…%%`).

The content of a code region is literal: it must not be changed by another
markup rule. The check proves that the buttons of the toolbar work on a
selection that holds an inline code span and that the content of a code
region stays as it was typed.

The script runs the helpers of the editor outside of the browser: the editor
is a small double of the textarea, the helpers are the ones of the wiki
(`src/js/editor/features/markup-helpers.js`). Node.js is enough, the editor
does not need to be built.

### How to use it

```bash
node tools/check_editor_markup.mjs
```

The script prints one line per check and ends with the exit code 1 when a
check failed. The path of the helpers may be given as an argument, the check
then runs against another version of the file:

```bash
node tools/check_editor_markup.mjs /tmp/old_editor/js/editor/features/markup-helpers.js
```

That is how the guard of a fix of the editor is proved: the old version of
the file fails the checks of the new behaviour.

## The Markdown/Wacko conversion corpus

`tests/unit/fixtures/markdown-wacko-conversion.json` is the shared semantic
contract for Wacko markup and CommonMark/GFM. It names the baseline, all 16
conversion decisions, the original source in both directions, expected clean
and conservative-import outputs, optional Wacko HTML, parser context and
machine-readable diagnostics.

Run the JavaScript checks with:

```bash
node tools/check_markup_conversion.mjs
node tools/check_markup_conversion.mjs --list-pending
```

The first command executes only cases marked `supported`. Pending cases are
requirements of the conversion workstream, not accepted current behavior. The
second command also lists those requirements. A supported case that changes
output is a hard failure; a pending case is not executed and cannot hide a
regression behind an expected bug. `MarkdownWackoConversionTest` validates the
same fixture and its current Wacko HTML baseline in PHPUnit.

The production clean-export API is `MarkdownConverter` in
`src/formatter/class/markdown.php`. It has no engine dependency and returns both
clean Markdown and the diagnostic stream. `MarkdownExportTest` executes every
applicable corpus case in PHP; `tests/verify_fixes_stage21.py` guards the
implementation behaviors when no other test run is active.

## The scan of the reach of the test suite

`scan_reach.py` reports the parts of the code that no test of the tree
mentions: the methods of the core (`src/class/wacko.php`), the files of the
actions, of the handlers, of the modules of the administration and of the
formatters, and the methods of the other classes of `src/class`.

```bash
python3 tools/scan_reach.py
```

The scan is the quick answer to the question "what is not tested yet": the
guard of the suite (`CoreCoverageTest`, `ActionCoverageTest`,
`HandlerCoverageTest`, `AdminCoverageTest`) holds the same list for the
parts that it knows.

## The names of the test tree

The test tree is written in snake case. Two tools keep the rule alive:

```bash
php tools/scan_camel_case.php tests         # the camel case names of the test tree
python3 tools/snake_case_tests.py --check   # the names that would collide
python3 tools/snake_case_tests.py           # the conversion of the names
```

The scanner uses the tokenizer of PHP, so the names that live inside a string
(the columns of a query for example) are not reported. The names that a
framework, an interface or the production code mandates keep their spelling.

## The palette of the admin panel

`check_admin_palette.py` compares the stylesheets of the admin panel with the
version of the repository: every declaration that held a colour must hold the
custom property of the palette of the panel that has the same value in the
light scheme, so the panel looks the same as before when the visitor has
chosen the light scheme.
