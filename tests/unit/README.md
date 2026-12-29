# Unit tests

These are PHPUnit 13 unit tests for self-contained WackoWiki classes. A unit
test needs no database, no HTTP request and no live wiki cache, it only
exercises the behaviour of one class.

The suite uses the Composer development dependencies from `src/vendor` and
bootstraps through `tests/bootstrap.php`.

Run the unit suite from the repository root:

```bash
src/vendor/bin/phpunit --testsuite unit
```

Run one test class or method with PHPUnit's normal filters:

```bash
src/vendor/bin/phpunit --filter UtTest
src/vendor/bin/phpunit tests/unit/cases/UtTest.php
```

The cases use an isolated per-process directory under the system temporary
directory. Set `WACKO_TEST_TMP` to choose a different writable directory.

The classes of the wiki are exercised through the stubs in `support/`:
`unit_test_database`, `unit_test_http` and `unit_test_session` answer the
small part of the database and the HTTP interface that the tested methods
use, and the trait `CreatesWackoEngine` builds an engine that is backed by
them.

The stub of the session follows the production: the data of the visitor lives
in the entries of the array (`ArrayObject::ARRAY_AS_PROPS`), the profile of the
visitor is not an entry of the session when nobody is logged in, and the read
of an entry that is not there warns. A stub that hid the warning would hide
the defect of the core with it.

The stub of the web server has no files of the cache of the pages: the tests
tell it how many files are stale (`$stale_files`), it remembers the pages that
the core invalidated one by one (`$invalidated_pages`), and it remembers that
the whole cache was invalidated (`$all_invalidated`). It holds the catalogue
of the languages of the visitor (`$languages`): every catalogue of the wiki
knows every language of the wiki now, the core asks the stub for the name
of a language (`language_name()`).

The stub of the database follows the production of the settings: it holds the
values of the configuration of the wiki and it answers with `get_int()` and
`get_string()` the number and the text of a key, with the default of the call
when the key is not there. The code of the wiki reads the configuration with
these helpers, the stub answers like the production does.

The mailer of the wiki is exercised through the double in `support/Mail.php`
(`EmailProbe`): the tests must not send a mail to the world outside, the
double sets the mailer up and lets the test look at it, and it can make the
mailer fail so that the test sees what the wiki does with the failure of the
mail server.

The store of the sessions in the files is exercised through the double in
`support/SessionStore.php` (`SessionFileStoreProbe`): the double plays the
race that the garbage collector of the store makes with the request of the
visitor — it removes the file of the session, or the directory that holds it,
while the store opens it.

The database of the fixture (`support/FixtureDatabase.php`) answers the low
level surface of the data layer of the wiki the same way the production does:
the callers that work below the level of the rows (the tool of the bad
behaviour of the panel) work with the fixture too.

The translation of the message sets is guarded by the test of the catalogue
(`cases/MessageCatalogueTest.php`): it reads the five message sets of the wiki
(the message set of the wiki, the message set of the administration panel, the
message set of the browser and the two message sets of the installer) in the
62 languages of the wiki and holds

- the English text of a message of a language against the English text of the
  message,
- the symbols of the units against the symbols of the English message set,
- the texts of the repairs of the wrong translations against the texts of the
  repairs,
- the line breaks of the messages against the line breaks themselves — a
  message that holds the marks of a line break shows them in the interface,
- the scheme of every language against the English catalogue of the names and
  against the catalogue of the endonyms of the installer — the scheme holds
  the English name of the language and the endonym (the name of the language
  in the language itself),
- the names of the languages of every language file against the names of the
  English file — every language of the wiki has to be known by every language,
- the files of the message sets against the array of the names of the
  languages — every language of the catalogue has to have every message set.

The rules of the translation live in `fixtures/translation_exceptions.json`
(the technical values, the keys whose text is the same in every language and
the keys that hold the English text in a language on purpose), the repairs live
in `fixtures/translation_corrections.json` (the text of every repair and the
text that was there before it). The counter of the placeholders
(`tools/scan_untranslated.py`) reads the same file of the exceptions.

A language that the wiki does not speak yet is added with the tools of the
translation: `tools/clone_language_files.py` copies the English files of the
five message sets into the files of the language,
`tools/add_language_names.py` adds the name of the language to the array of
the names of the languages of every language file and
`tools/dump_message_set.py` writes the batch of the texts that the translator
translates.

Add a new case below `cases/` with the suffix `Test.php`; it is picked up by
the `unit` test suite automatically.
