# Memory regression tests

These are PHPUnit 13 regression checks for the response-memory work. The test
suite uses the Composer development dependencies from `src/vendor`.

Run the complete suite from the repository root:

```bash
composer test
```

You can also invoke PHPUnit directly:

```bash
src/vendor/bin/phpunit
```

Run the regression suite on its own:

```bash
src/vendor/bin/phpunit --testsuite regression
```

Run one test class or method with PHPUnit's normal filters:

```bash
src/vendor/bin/phpunit --filter CommentFeedTest
src/vendor/bin/phpunit tests/regression/cases/CommentFeedTest.php
```

The cases use an isolated per-process directory under the system temporary
directory and do not write to the wiki cache, XML feed directory, or live
database. Set `WACKO_TEST_TMP` to choose a different writable directory.

The Phiki equivalence case uses the runtime dependency in `src/vendor` when
it is installed. To test against a Composer install in another directory, set
`WACKO_VENDOR_DIR` to that directory's `vendor` directory; if neither is
available, that test is skipped.
