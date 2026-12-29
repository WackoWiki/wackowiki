# WackoWiki tests

The expansion of the suite is planned in [PLAN.md](PLAN.md): the stages, the
order and the rules every test has to follow.

The test suite is split into two PHPUnit 13 suites:

| Suite | Directory | Purpose |
| --- | --- | --- |
| `unit` | `tests/unit/cases` | Self-contained classes and a wiki of the fixture: no live database, no HTTP request, no live wiki cache. |
| `regression` | `tests/regression/cases` | Regression checks for the response-memory work, see `tests/regression/README.md`. |

Both suites share `tests/bootstrap.php`, which defines the WackoWiki constants,
loads the Composer autoloader from `src/vendor` and loads `src/class/ut.php`.

## Running the tests

Run everything from the repository root:

```bash
composer test
```

Or invoke PHPUnit directly:

```bash
src/vendor/bin/phpunit
```

Run a single suite, class or method:

```bash
src/vendor/bin/phpunit --testsuite unit
src/vendor/bin/phpunit --testsuite regression
src/vendor/bin/phpunit --filter UtTest
src/vendor/bin/phpunit tests/unit/cases/UtTest.php
```

The suite reads every message set of the wiki and of the administration panel
(the message sets hold more than a hundred thousand lines): the process of the
tests needs more memory than the default of the command line of PHP (128 MB).
The bootstrap of the tests raises the limit to 512 MB
(`tests/bootstrap.php`).

## Live PostgreSQL integration tests

The unit and regression suites above need no live database. PostgreSQL has a
separate integration suite in `tests/integration`, with its own
`phpunit-integration.xml.dist`; it is not discovered by the default command.
Set an explicit DSN and credentials for a disposable database named
`wacko_test` (or `wacko_test_<worker>`), then run:

```bash
export WACKO_TEST_PGSQL_DSN='pgsql:host=127.0.0.1;port=5432;dbname=wacko_test'
export WACKO_TEST_PGSQL_USER='wacko_test'
export WACKO_TEST_PGSQL_PASSWORD='test-password'
composer test:integration
```

The harness refuses every other database name and resets the `public` schema
between tests. There is no localhost fallback and no optional skip when the
integration configuration is broken. See [PostgreSQL support](../docs/postgresql.md)
for server, ICU and backup-client requirements.

## The static analysis and the CI

The tests reach the code that somebody thought to call. The analyser of PHP
reaches all of it. The analyser is a development dependency of the wiki
(`phpstan/phpstan`), its configuration lives in the root of the repository:

| File | Purpose |
| --- | --- |
| `phpstan.neon.dist` | The analysis of the whole code of the wiki (`src`) and of the community folder (`community`), level 8. |
| `phpstan-baseline.neon` | The findings that are known and not fixed yet, the count of the new findings is always zero. The baseline is empty. |
| `phpstan-baseline-fragments.neon` | The findings of the fragments of the wiki (the actions, the handlers, the modules of the administration, the pages of the installer, the templates of the theme) and of the fragments of the community folder. The baseline is empty. |
| `phpstan-baseline-free.neon` | The same parameters without the baselines: the run that measures the findings of the wiki. |
| `phpstan-bootstrap.php` | The constants that the wiki defines in its own bootstrap (`WACKO_STARTED`). |

The analyser stands in the `src` directory, the working directory of the wiki:
the paths of the wiki (the constants, the configuration of the installer) are
relative to it. The script `composer phpstan` does that:

```bash
composer phpstan
```

The fragments of the wiki are not units of their own: they are parts of a
method of the core of the wiki and they use the variables of the scope that
includes them. Every fragment declares its scope in a docblock of the file
(the engine of the wiki, the template of the page, the configuration of the
installer), the docblock stands in the head of the file, before or after the
guard (`if (!defined('IN_WACKO')) { exit; }`). The script
`tools/build_fragments_baseline.py` writes the baseline of the fragments with
the run that has no baseline:

```bash
python3 tools/build_fragments_baseline.py
```

The message sets of the wiki (the wiki, the administration panel and the
installer) are checked by a script of its own: a message set that does not
parse and a key that is written twice are invisible to the runtime of the
wiki until a message is looked up.

```bash
composer lint-lang
php tools/bin/check-lang-files.php
```

The checker lives in `tools/LanguageFileChecker.php`, the tests of the checker
are `tests/unit/cases/LanguageFileTest.php`.

The suite runs on every commit: the workflow `.github/workflows/ci.yml` runs
the checker of the message sets, the analyser and the suite itself on every
push and on every pull request.

## Isolation

The unit suite writes only into a disposable directory below the system
temporary directory and removes it when the test finishes. Set
`WACKO_TEST_TMP` to choose a different writable directory. No test writes to
the wiki cache, the XML feed directory or a live database.

## The wiki of the tests

The actions of the wiki need a wiki to ask their questions to.
`tests/unit/support/FixtureDatabase.php` holds the schema of the production
(SQLite, from `src/setup/database/sqlite.php`) and the rows of the fixture in
the memory of the process. The harness
`tests/unit/support/ActionTestCase.php` runs an action against it and hands
the body of the answer, the redirects and the messages of the visitor to the
test. The wiki of the fixture lives in the memory of the process: a test
cannot change the wiki of the developer.

The handlers of the pages work on the same wiki. The harness
`tests/unit/support/PageHandlerTestCase.php` runs a handler against the
fixture and hands the body of the answer, the redirects, the statuses, the
JSON answers and the messages of the visitor to the test.

The modules of the administration panel work on the same wiki. The harness
`tests/unit/support/AdminModuleTestCase.php` owns the panel context (the
module, the tag of the panel and the context of the wiki) and the trait
`tests/unit/support/RunsAdminModules.php` runs a module of the panel. The
screen of a module is chosen with `$_GET['setting']`, the harness reads the
form that the screen shows (`form_values()`) and sends it back with the
parameters of the screen.

The core of the wiki works on the same wiki. The harness
`tests/unit/support/CoreTestCase.php` owns the engine of the wiki and the
visitor of the request; the test calls the methods of the core and reads the
rows of the wiki of the fixture (`page_row()`, `page_id()`, `revisions()`,
`acls()`, `rights_of()`, `log()`) back. The core was written for the request
of a page: the methods that write a page must not depend on the page of the
request, because the core saves the pages of the moderation, of the clone and
of the users as well.

The core of the wiki has a guard of its own: `CoreCoverageTest` reads the
methods of `src/class/wacko.php` and the names that the test tree mentions. A
method that no test mentions is a method that the suite does not know: the
guard holds the list of these methods (the baseline) and breaks when the list
and the tree do not agree any more. The baseline is the work list of the
slices of the stage 12.

The action of the feed is the only one that needs a library of its own. The
library writes its cache only when the address of the feed has a scheme, so
the directory of the cache cannot be seen in the answer of the action:
`tests/unit/support/FeedProcess.php` runs the action in a process of its own
with a stub of the library that records what the action tells it.

The memory of a request cannot be measured from the outside: the counters of
PHP are the counters of the process. The harness
`tests/unit/support/MemoryProcess.php` runs a request of the fixture wiki in
a process of its own (`opcache.enable_cli=0`, so the measurement does not
depend on the environment of the machine) and reads the numbers of the
memory out of a file. The measurement has two parts: the *boot* (the wiki of
the fixture is built: the classes are compiled and declared, the database is
seeded) and the *request* (the page is rendered, the handler runs, the
action runs). The budget of the wiki is the memory that the request needs
*above* the boot: the boot is the price of every request of the wiki and the
growth is the price of the request. The kinds of the request are `page`,
`page_body` (a page whose body is 256 KiB), `handler` and `action`.

The end-to-end path walks through the wiki as a visitor does. The harness
`tests/unit/support/EndToEndTestCase.php` is the browser of the test: it holds
the request of the visitor (`$_GET`, `$_POST`, `$_REQUEST`), it hands the
request to the engine (the engine checks the token of the form, loads the page
of the request, sets the page, the menu, the settings and the watch of the
visitor and runs the handler) and it keeps the answer (the body of the page,
the redirects, the messages and the status). The test reads the forms of the
answer (`form_fields()`) and sends them back with the fields that it fills in,
the way the browser of the visitor does.

## What is covered

| Area | Test |
| --- | --- |
| Foundation: the wiki of the tests | `tests/unit/cases/FoundationTest.php` |
| Utility layer (`Ut`) | `tests/unit/cases/UtTest.php` |
| UTF-8 string helpers | `tests/unit/cases/MbExtendsTest.php` |
| Cookie prefix | `tests/unit/cases/CookiePrefixTest.php` |
| Message catalogue | `tests/unit/cases/MessageCatalogueTest.php` |
| Message sets: the syntax and the duplicate keys | `tests/unit/cases/LanguageFileTest.php` |
| Classes of the wiki | `tests/unit/cases/ClassLoadTest.php` |
| Installer helpers | `tests/unit/cases/InstallerTest.php` |
| Message catalogue of the installer | `tests/unit/cases/InstallerMessagesTest.php` |
| Schema of the installer | `tests/unit/cases/InstallerSchemaTest.php` |
| Pages of a new wiki | `tests/unit/cases/InstallerPagesTest.php` |
| State machine of the installer | `tests/unit/cases/InstallerStateTest.php` |
| Configuration file of the installer | `tests/unit/cases/InstallerConfigTest.php` |
| Requirements of the server | `tests/unit/cases/InstallerRequirementsTest.php` |
| Installation of the database | `tests/unit/cases/InstallerDatabaseTest.php` |
| Pages of the configuration of the installer | `tests/unit/cases/InstallerConfigPagesTest.php` |
| Data layer (`Dbal`) | `tests/unit/cases/DbalTest.php` |
| Drivers of the database | `tests/unit/cases/DbDriversTest.php` |
| Settings of the wiki | `tests/unit/cases/SettingsTest.php` |
| Cache of the configuration | `tests/unit/cases/SettingsCacheTest.php` |
| Keys of the configuration | `tests/unit/cases/ConfigKeysTest.php` |
| Response layer (`Http`) | `tests/unit/cases/HttpTest.php` |
| Status codes of the response | `tests/unit/cases/HttpStatusTest.php` |
| Session of the visitor | `tests/unit/cases/SessionTest.php` |
| Store of the sessions in the files | `tests/unit/cases/SessionFileStoreTest.php` |
| Store of the sessions in the database | `tests/unit/cases/SessionDbalStoreTest.php` |
| Page and user names | `tests/unit/cases/PageNameTest.php` |
| Wiki markup rendering | `tests/unit/cases/WackoFormatterTest.php` |
| Markup of the wiki | `tests/unit/cases/WikiFormatterTest.php` |
| Typography of the wiki | `tests/unit/cases/TypograficaTest.php` |
| Paragraphs of a page | `tests/unit/cases/ParagraficaTest.php` |
| Excerpt of a page | `tests/unit/cases/CleanWackoTest.php` |
| LaTeX export of a page | `tests/unit/cases/LatexFormatterTest.php` |
| Text of an email | `tests/unit/cases/Html2MailTest.php` |
| Mailer of the wiki | `tests/unit/cases/EmailTest.php` |
| Safe HTML | `tests/unit/cases/SafeHtmlTest.php` |
| Source of a page | `tests/unit/cases/SourceFormatterTest.php` |
| Page for a word processor | `tests/unit/cases/WordProcessorTest.php` |
| Blocks of the wiki | `tests/unit/cases/HighlightFormatterTest.php` |
| Macros of a page | `tests/unit/cases/PreWackoFormatterTest.php` |
| Links and actions of a page | `tests/unit/cases/PostProcessorTest.php` |
| Context of the formatter | `tests/unit/cases/FormatterContextTest.php` |
| Actions: the search and the tags | `tests/unit/cases/ActionSearchTest.php` |
| Actions: the links and the related pages | `tests/unit/cases/ActionLinksTest.php` |
| Actions: the pages of the user | `tests/unit/cases/ActionUserPagesTest.php` |
| Actions: the files | `tests/unit/cases/ActionFilesTest.php` |
| Actions: the calendar | `tests/unit/cases/ActionCalendarTest.php` |
| Actions: the news and the forum | `tests/unit/cases/ActionNewsTest.php` |
| Actions: the feeds | `tests/unit/cases/ActionFeedTest.php` |
| Actions: the account of the visitor | `tests/unit/cases/ActionAccountTest.php` |
| Actions: the comments | `tests/unit/cases/ActionCommentTest.php` |
| Actions: the administration | `tests/unit/cases/ActionAdminTest.php` |
| Actions: the page and the wiki | `tests/unit/cases/ActionMiscTest.php` |
| Reach of the actions | `tests/unit/cases/ActionCoverageTest.php` |
| Handlers: the page | `tests/unit/cases/HandlerShowTest.php` |
| Handlers: the text of the page | `tests/unit/cases/HandlerSourceTest.php` |
| Handlers: the history of the page | `tests/unit/cases/HandlerHistoryTest.php` |
| Handlers: the life of the page | `tests/unit/cases/HandlerEditTest.php` |
| Handlers: the comments | `tests/unit/cases/HandlerCommentTest.php` |
| Handlers: the files | `tests/unit/cases/HandlerFileTest.php` |
| Handlers: the pages without a body | `tests/unit/cases/HandlerMiscTest.php` |
| Reach of the handlers | `tests/unit/cases/HandlerCoverageTest.php` |
| Admin: the users and the groups | `tests/unit/cases/AdminUserTest.php` |
| Admin: the log and the system | `tests/unit/cases/AdminSystemTest.php` |
| Admin: the configuration | `tests/unit/cases/AdminConfigTest.php` |
| Admin: the content of the wiki | `tests/unit/cases/AdminContentTest.php` |
| Admin: the database | `tests/unit/cases/AdminDatabaseTest.php` |
| Admin: the maintenance | `tests/unit/cases/AdminMaintenanceTest.php` |
| Admin: the bad behaviour | `tests/unit/cases/AdminBadBehaviourTest.php` |
| Reach of the modules of the administration | `tests/unit/cases/AdminCoverageTest.php` |
| Core: the life of a page | `tests/unit/cases/CorePageTest.php` |
| Core: the revisions and the history | `tests/unit/cases/CoreRevisionTest.php` |
| Core: the comments and their rights | `tests/unit/cases/CoreCommentTest.php` |
| Core: the attachments and the uploads | `tests/unit/cases/CoreFileTest.php` |
| Core: the search and the index | `tests/unit/cases/CoreSearchTest.php` |
| Core: the tags and the categories | `tests/unit/cases/CoreCategoryTest.php` |
| Core: the navigation tree and the breadcrumbs | `tests/unit/cases/CoreTreeTest.php` |
| Core: the statistics and the counters | `tests/unit/cases/CoreCounterTest.php` |
| Core: the cache, the publication and the validators | `tests/unit/cases/CoreCacheTest.php` |
| Core: the aliases of the groups | `tests/unit/cases/CoreAliasTest.php` |
| Core: the redirects | `tests/unit/cases/CoreRedirectTest.php` |
| Core: the links and their addresses | `tests/unit/cases/CoreLinkTest.php` |
| Core: the tables of the links | `tests/unit/cases/CoreLinkTrackingTest.php` |
| Core: the addresses of the links | `tests/unit/cases/CoreUrlTest.php` |
| Core: the notifications, the watchers and the mail | `tests/unit/cases/CoreNotifyTest.php` |
| Core: the language, the dates and the numbers | `tests/unit/cases/CoreLanguageTest.php` |
| Core: the menus and the trail of the visitor | `tests/unit/cases/CoreMenuTest.php` |
| Core: the referrers of the pages | `tests/unit/cases/CoreReferrerTest.php` |
| Core: the forms and the passwords | `tests/unit/cases/CoreFormTest.php` |
| Core: the thumbnails of the pictures | `tests/unit/cases/CoreThumbnailTest.php` |
| Core: the maintenance of the wiki | `tests/unit/cases/CoreMaintenanceTest.php` |
| Core: the messages of the visitor | `tests/unit/cases/CoreMessageTest.php` |
| Core: the rendering of the body | `tests/unit/cases/CoreFormatTest.php` |
| Core: the table of the contents | `tests/unit/cases/CoreTocTest.php` |
| Core: the additions of the answer | `tests/unit/cases/CoreHtmlTest.php` |
| Core: the accounts of the visitors | `tests/unit/cases/CoreAccountTest.php` |
| Core: the helpers of the core | `tests/unit/cases/CorePageHelperTest.php` |
| Core: the tree of the pages | `tests/unit/cases/CoreParentTest.php` |
| Theme: the panels of the visitor | `tests/unit/cases/ThemeHeaderTest.php` |
| Core: the reach of the methods of the core | `tests/unit/cases/CoreCoverageTest.php` |
| End-to-end path | `tests/unit/cases/EndToEndTest.php` |
| Request routing | `tests/unit/cases/UriRouterTest.php` |
| Rules of the router | `tests/unit/cases/RouterConfigTest.php` |
| Access control | `tests/unit/cases/AccessControlTest.php` |
| HTTP response path | `tests/regression/cases` |
| Memory: the budget of a request | `tests/unit/cases/MemoryBudgetTest.php` |
| Memory: the copies of the render path | `tests/unit/cases/RenderMemoryTest.php` |
| Memory: the panel of the diagnostics | `tests/unit/cases/DiagTest.php` |

## What to test next

The pure helper layer (Stage 1), the message catalogue (Stage 2), the
installer (Stage 3), the data layer (Stage 4), the response layer (Stage 5),
the sessions (Stage 6), the configuration (Stage 7), the formatters
(Stage 8), the action layer (Stage 9), the layer of the handlers of the
pages (Stage 10), the layer of the modules of the administration
(Stage 11) and the core of the wiki (Stage 12) are done: the slice of
the life of a page (12a), the slice of the revisions and the history (12b), the
slice of the comments and their rights (12c), the slice of the attachments
and the uploads (12d), the slice of the search and the index (12e), the slice
of the tags and the categories (12f), the slice of the navigation tree and
the breadcrumbs (12g), the slice of the statistics and the counters (12h) and
the slice of the cache, the publication and the validators (12i) and the
slice of the aliases and the redirects (12j), the slice of the link
machinery and the link tracking (12k), the slice of the notifications, the
watchers and the mail (12l), the slice of the language, the dates, the
menus, the referrers, the forms, the thumbnails, the maintenance and the
messages (12m), the slice of the rendering: the formatter, the table of
the contents and the buffered include (12n), the slice of the accounts:
the authentication, the tokens and the addresses (12o) and the slice of the
helpers of the core: the pages, the caches and the links (12p). The guard of
the reach of the methods of the core
(`CoreCoverageTest`) holds the list of the methods that no test of the suite
mentions: the list is empty, every method of the core is reached. The
end-to-end path
(Stage 13) is done too: the
test walks through the wiki as a visitor does. The static analysis and the CI
(Stage 14) are done too: the analyser of PHP reaches the class layer of the
wiki (level 3 for the whole layer, level 5 for the parts that are clean), the
checker of the message sets finds the files that do not parse and the keys
that are written twice, and the workflow of the CI runs the checker, the
analyser and the suite on every commit. The memory budget (Stage 15) is done
too: the memory of a request of the fixture wiki is measured in a process of
its own, the budget is compared against the measurement of the last release
(the file `tests/baselines/memory.json`) and the panel of the diagnostics
names the figures of the memory and shows the memory of the request above
the boot of the wiki. The strict analysis of the whole wiki (Stage 16) is
done too: the analyser of PHP reaches the code of the wiki and the community
folder with the level 8, the baselines are empty. The tree of the pages
(Stage 17) is done too: the parent of a page is the page whose name is the
name of the page without its last part, the core owns that relation (it sets
it when a page is created, when a page is renamed and when a page is removed
for good, it finds the pages whose relation is wrong and it repairs them) and
the panel of the maintenance and the routine of the upgrade work with it. The
panels of the visitor (the tree and the table of contents of the sticky rail)
follow the settings of the visitor, the settings of the wiki when the visitor
has none of them (`tests/unit/cases/ThemeHeaderTest.php`). The panels are
drawn by the server and they are children of the column of the content: the
style of the theme gives them their place, the script of the browser never
moves one (a visitor without a script reads the table of the contents as it
is). The wiki holds a color scheme of its own: the guests see it, a new user
gets it. The look of the wiki is in every answer of the cache of the web
server: the core invalidates that cache when the administrator changes the
appearance of the wiki or its basic settings. The core knows the name of a
language (`language_name()`): every catalogue of the wiki knows every language
of the wiki now, the name comes from the catalogue of the visitor, from the
catalogue of English when the catalogue of the visitor does not know the
language. The core
knows the length of the name of a page (`check_page_tag_length()` and
`check_page_tag_length_warning()`): the wiki warns about a name that is longer
than the wiki recommends and refuses a name that is longer than the wiki
allows. The tab of JavaScript of the upload has its own option to overwrite a
file (`upload_overwrite_ajax`) and its own group of the radio buttons of the
place of the file (`upload_to_ajax`): the group of the classic tab would win
the checkedness of the radios. The message sets of the languages hold the
translations of the new messages in every language: the test of the catalogue
(`MessageCatalogueTest`) holds the English text of a message of a language
against the English text of the message.
The five message sets of the wiki (the message set of the wiki, the message
set of the administration panel, the message set of the browser and the two
message sets of the installer) are translated in the 62 languages of the wiki:
the test of the catalogue holds the English text of every message of a
language against the English text of the message, the symbols of the units
against the symbols of the English message set, the texts of the repairs of
the wrong translations against the texts of the repairs and the line breaks of
the messages against the line breaks themselves (the rules of the
translation live in `tests/unit/fixtures/translation_exceptions.json`, the
repairs in `tests/unit/fixtures/translation_corrections.json`).
The scheme of a language (`lang_scheme`) holds the English name of the language
and the endonym (the name of the language in the language itself): the test of
the catalogue holds the scheme of every language against the English catalogue
of the names and against the catalogue of the endonyms of the installer.
The wiki speaks twenty-eight more languages now (Belarusian, Bengali, Irish,
Georgian, Kazakh, Slovak, Slovenian and Swahili, and Uzbek, Azerbaijani,
Kannada, Malay, Malayalam, Sinhalese, Telugu, Marathi and Malagasy,
and Afrikaans, Catalan and
Galician, and Albanian, Lithuanian, Latvian, Macedonian, Icelandic, Basque,
Khmer and Kurdish): every language file of the wiki
names them in the
array of the names of the languages, so that the visitor can choose them in
every language, and every one of them has every message set. The
full plan of
the remaining work is in
[PLAN.md](PLAN.md); the next stage is:

1. **The god class** — `src/class/wacko.php` holds 12 034 lines and every
   request of the wiki declares all of them. The memory of the boot of the
   wiki is the price of that class: the class has to be split into classes
   that a request only loads when it needs them.

## The verification of the fixes

Every defect that a stage finds is fixed together with the test that found
it. The scripts `tests/verify_fixes_stage6.py`,
`tests/verify_fixes_stage8.py`,
`tests/verify_fixes_stage9.py`, `tests/verify_fixes_stage10.py`,
`tests/verify_fixes_stage11.py`, `tests/verify_fixes_stage12.py`,
`tests/verify_fixes_stage13.py`, `tests/verify_fixes_stage14.py`,
`tests/verify_fixes_stage15.py`, `tests/verify_fixes_stage16.py`,
`tests/verify_fixes_stage16_community.py` and `tests/verify_fixes_stage17.py`
prove
that for the stages 6, 8, 9, 10, 11, 12, 13, 14, 15, 16 and 17:
they undo every fix in the working tree, run the test that guards it and
expect the test to fail. The files are restored in every case.

The guard of the stage 14 is the analyser itself: the script undoes a fix,
runs the analyser and expects it to report the defect again. One fix of the
stage is a defect of the design and not a finding of the analyser — the
worker of the end of the request (`ResponseFinalizer`): it is guarded by the
test `FinalizerTest::test_worker_uses_objects_that_caller_hands_over`, the
script undoes the fix and expects the test to fail.

The stage 16 works the same way: the analyser is the guard of the types of
the whole code of the wiki, the test is the guard of the defects of the
behaviour of the wiki. The translation of the message sets belongs to it as
well: the script puts the English texts of the messages of the five message
sets back into the files of the languages and the texts that were there before
the repairs of the wrong translations, and it expects the test of the
catalogue to fail. The fixes of the translation alone can be verified without
the analyser:

```bash
python3 tools/verify_translation_fixes.py
```

The community folder (the extensions of the wiki: the actions, the handlers,
the formatters, the classes and the scripts of the developers) is a part of
the code of the wiki: the analyser reaches it with the level 8 as well. Its
fixes are guarded by `tests/verify_fixes_stage16_community.py`: the script
undoes every fix of the folder in the working tree, runs the analyser on the
file of the fix and expects the analyser to report the defect again. A fix
that the analyser does not see (it infers the types of the closures of the
actions and it does not read the formatting of the code) is guarded by its
text: the script expects the fix to be in the working tree. A fix of the
behaviour of an extension is guarded by a test of the suite: the script
undoes the fix and expects the test to fail. The guard of a finding accepts
every wording that the script knows: the analyser words the same defect
differently from one version to the next (the types that it infers are more
precise).

```bash
python3 tests/verify_fixes_stage6.py
python3 tests/verify_fixes_stage8.py
python3 tests/verify_fixes_stage9.py
python3 tests/verify_fixes_stage10.py
python3 tests/verify_fixes_stage11.py
python3 tests/verify_fixes_stage12.py
python3 tests/verify_fixes_stage13.py
python3 tests/verify_fixes_stage14.py
python3 tests/verify_fixes_stage15.py
python3 tests/verify_fixes_stage16.py
python3 tests/verify_fixes_stage16_community.py
python3 tests/verify_fixes_stage17.py
```
