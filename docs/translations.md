# Translations of WackoWiki

This document describes how the texts of the wiki are translated: where they
live, how the code and the templates read them, how a new language is added
and what a translator has to watch out for.

The vocabulary of the document is the [glossary](glossary.md): a **message** is
a text of the interface, a **message set** is the list of the messages of a
language.

---

## 1. The five message sets

A language of the wiki has **five** message sets. Every one of them is a file
that holds an array; the name of the file holds the code of the language.

| Message set | File | Holds |
|---|---|---|
| the wiki | `src/lang/wacko.<lang>.php` | the texts of the pages, the actions, the handlers and of the core |
| the administration panel | `src/admin/lang/ap.<lang>.php` | the texts of the panel and of its modules |
| the browser | `src/js/lang/wikiedit.<lang>.js` | the texts of the WikiEdit, the editor of the browser |
| the installer | `src/setup/lang/installer.<lang>.php` | the texts of the setup of the wiki |
| the inserts | `src/setup/lang/inserts.<lang>.php` | the bodies of the system pages that the installer creates |

The code of a language is the key of its file: `wacko.de.php` is German,
`wacko.pt-br.php` is Brazilian Portuguese, `wacko.zh-tw.php` is the Chinese of
Taiwan.

The language of the wiki is chosen with the configuration key `language`. The
language of the visitor is chosen in his user settings.

### The order in which the sets are merged

The core reads the sets of a language in this order and merges them into one
list (`Wacko::load_translation()`):

1. `src/lang/wacko.<lang>.php` — the messages of the wiki
2. `src/lang/wacko.all.php` — the messages that every language shares
3. `src/lang/custom.<lang>.php` — the messages of the site (not distributed)
4. `src/admin/lang/ap.<lang>.php` — **or** the messages of the theme
   (`src/theme/<theme>/lang/theme.<lang>.php` and `theme.all.php`)

The set that comes later wins. A site that wants to change one text of the
wiki writes it into `src/lang/custom.<lang>.php` — the file is not
distributed, so the change survives an update.

The administration panel and the theme do not live together: the panel has its
own message set, the theme has its own. Which one is read depends on the
configuration key `ap_mode`.

---

## 2. How the code reads a message

### `_t()` — a text

```php
$text = $this->_t('SaveButton');
```

`_t()` answers with a **text**. The second argument is the language: the
language of the visitor when it is empty, `SYSTEM_LANG` for the language of
the system.

```php
$this->_t('LogAdminLogout', SYSTEM_LANG);   // the log is always in the system language
```

`_t()` answers with an **empty string** when the wiki knows no message of that
name. It never answers with `null` and it never dies.

### `_t_set()` — a list

Some entries of a message set are lists themselves: the list of the licences,
the list of the ways of showing a difference, the list of the names of the
languages, the categories of the menu of the administration panel.

```php
$licenses  = $this->_t_set('LicenseArray');   // the names of the licences
$license_ids = $this->_t_set('LicenseIds');    // the keys of the licences
$diff_modes  = $this->_t_set('DiffMode');      // the ways of showing a difference
```

`_t_set()` answers with an **empty array** when the wiki knows no message set
of that name.

> **The decision belongs to the method, not to the call site.** Use `_t()` for
> a text and `_t_set()` for a list. The call sites do not cast any more: a
> cast of the wrong kind hides the mistake until the value is used.

### `format_t()` — a text with the markup of the wiki

```php
$notice = $this->format_t('PageRestored');
```

`format_t()` reads a message and renders the markup of the wiki in it (the
bold text, the links). It is used for the messages that the core shows to the
visitor in a notice.

### `language_name()` — the name of a language

```php
$name = $this->language_name('de');   // "German" / "Deutsch" / the code
```

The name comes from the catalogue of the language of the visitor, from the
catalogue of English when the catalogue of the visitor does not know the
language, and from the code of the language when no catalogue knows it.

> **The call sites do not read the catalogue themselves.** An action or a
> module of the panel asks the core for the name of a language; it does not
> open `src/lang/wacko.<lang>.php` itself.

### The placeholders `%1`, `%2`, …

A message may hold placeholders: `%1` is the first value, `%2` the second one.
The values are filled with `Ut::perc_replace()`:

```php
$this->set_message(
    Ut::perc_replace(
        $this->_t('NameTooShort'),
        $this->_t('UnitCharacter'),
        $this->db->username_chars_min
    ),
    'error'
);
```

**The number of the placeholder is the offset of the value.** The first value
is `%1`, not `%0`.

A message whose placeholders do not match its call site is a defect: the
visitor sees the raw `%4` or misses a value.

---

## 3. How a template reads a message

The templates of the wiki are written for the engine
[Templatest](templatest-documentation.md). A message is read in two ways.

### As a pull action — the whole text is the message

```
<button type="submit" class="btn btn-primary">[ ' _t: SaveButton ' ]</button>
```

### As a filter — a value is a message

```
<span>[ ' page_title | _t ' ]</span>
```

### The messages with placeholders in a template

A template has no `Ut::perc_replace()`. A message with a placeholder is filled
in PHP and pushed into the template as a variable:

```php
// src/action/foo.php
$tpl->notice = Ut::perc_replace($this->_t('SomeMessage'), $this->href('edit'));
```

```
[ ' notice ' ]
```

### The language of the messages of a template

The messages of a template are read in the language of the visitor at the
moment the template is rendered. A template that belongs to the **system** (the
log, the panel) uses `SYSTEM_LANG`.

---

## 4. The scheme of a language

Every message set of the wiki of a language begins with the key
`lang_scheme`. It is the header of the language:

```php
'lang_scheme'	=> [
    'name'		=> 'English',      // the name in English
    'endonym'	=> 'English',      // the name in the language itself
    'code'		=> 'en',           // the code of the language
    'dir'		=> 'ltr',          // the direction of the writing: ltr or rtl
    'locale'	=> 'en_US',        // the locale of the dates and of the numbers
],
```

* The **English name** is the name that everybody can read — the fonts of
  English are everywhere.
* The **endonym** is the name that the visitor of the language recognises:
  *Deutsch*, *Ελληνικά*, *日本語*. It is the name that the list of the
  languages shows in the language of the visitor.

The catalogue of the English names is the `LanguageArray` of
`src/lang/wacko.en.php`; the catalogue of the endonyms is the `LanguageArray`
of `src/setup/lang/installer.all.php`.

**Every** catalogue of the wiki knows **every** language of the wiki: the
`LanguageArray` of every language file names all of them, in the language of
the file. The two variants of the Chinese (`zh` and `zh-tw`) have names of
their own in every language, so that the visitor can tell them apart.

---

## 5. How a new language is added

### 1. The files

The tool creates the five files of the language from the English ones and
writes the scheme of the language into them:

```sh
python3 tools/clone_language_files.py be ka kk sk sl
```

The values of the messages stay English: the translator replaces them.

### 2. The names of the languages

Every language file of the wiki holds a `LanguageArray` with the name of every
language of the wiki **in the language of the file**. The tool adds the
languages that a file does not know yet and keeps the order of the array:

```sh
python3 tools/add_language_names.py
```

The endonyms go into `src/setup/lang/installer.all.php`.

### 3. The translation

```sh
# the texts of the message sets as a JSON file that the translator works with
python3 tools/dump_message_set.py

# the placeholders that are still English
python3 tools/scan_untranslated.py --count
python3 tools/dump_pending.py

# write a batch of translations into the files
python3 tools/apply_translations.py translations.json

# check that a batch landed on the right keys
python3 tools/check_translation_batch.py translations.json
```

### 4. The guards

```sh
composer lint-lang                       # the files parse, no key is written twice
src/vendor/bin/phpunit --filter MessageCatalogueTest
```

The guards of the catalogue are:

| Test | What it holds |
|---|---|
| `test_messages_are_translated_in_every_language()` | no English text is left in a message set (the exceptions of the file of the fixtures are allowed) |
| `test_symbols_of_units_are_same_in_every_language()` | the symbols of the units are the tokens of the standard in every language |
| `test_repairs_of_translations_are_still_there()` | the texts that were repaired are still the repaired ones |
| `test_messages_do_not_hold_marks_of_a_line_break()` | a message holds a real line break, not the two characters `\n` and `\t` |
| `test_scheme_of_every_language_holds_english_name_and_endonym()` | the scheme of every language holds the English name and the endonym |

The rules of the translation live in the file of the fixtures of the test
suite: `tests/unit/fixtures/translation_exceptions.json` (the technical values,
the keys whose text is the same in every language) and
`tests/unit/fixtures/translation_corrections.json` (the texts that were
repaired, with the text that was there before).

---

## 6. What a translator has to watch out for

### The technical values stay as they are

A value that is a token of the standard is not translated: `AJAX`, `HTML`,
`CSS`, `IP`, `UTF-8`, `GET/POST`, the names of the products, the paths of the
files, the dates of the format `YYYY-MM-DD`. The list of the exceptions lives
in `tests/unit/fixtures/translation_exceptions.json`.

### The symbols of the units are the tokens of the standard

The unit of a size is `KiB`, `MiB`, `GiB` — not `KB`, `MB`, `GB`. The unit of
a time is `s`, `min`, `h`. The unit of a length is `px`. They are the same in
every language, because they are part of the standard and not of the language.

### The placeholders stay as they are

`%1`, `%2`, … belong to the message, not to the language. A translation that
drops a placeholder, that renumbers it or that adds one is wrong — the call
site of the message does not know about it.

### The line breaks are line breaks

A message that spans two lines holds a **real** line break (`\n` in the source
of the file), not the two characters `\n`. The interface shows the two
characters when the message holds them.

### The markup of the wiki stays as it is

A message may hold the markup of the wiki (`**bold**`, `((link))`), but the
markup is the markup of the wiki, not the HTML.

### The direction of the writing

A language that is written from the right to the left sets `'dir' => 'rtl'` in
its scheme. The theme reads the direction and writes it into the attribute
`dir` of the document.

### The locale

The locale decides the order of the parts of the date and the separator of the
thousands. It is the locale of the language (`de_DE`, `fr_FR`, `en_US`), not
the locale of the country of the server.

### The message that is a list stays a list

An entry that is a list in the English file stays a list in every language.
The keys of the list are the same in every language: the code reads them.

The list of the licences (`LicenseArray`, `LicenseIds`, `LicenseMeta`) is in
the message set of the wiki, the categories of the menu and the levels of the
log (`CategoryArray`, `LogLevels`) are in the message set of the administration
panel.

### The name of a message never changes

The key of a message is the contract between the code and the catalogue. A key
that is renamed in the English file must be renamed in every language file in
the same commit, and the call site of the message must be changed with it.

---

## 7. The messages of the system

Some messages are written in the **language of the system** and not in the
language of the visitor:

* the log of the wiki (`LogAdminLogout`, `LogFeedsUpdated`, …),
* the messages of the administration panel,
* the notices of the system.

They are read with the constant `SYSTEM_LANG`:

```php
$engine->log(1, $engine->_t('LogAdminLogout', SYSTEM_LANG));
```

The language of the system is the configuration key `language`.

---

## 8. The messages of a theme and of the panel

### The messages of a theme

A theme has its own message set: `src/theme/<theme>/lang/theme.<lang>.php`
and `src/theme/<theme>/lang/theme.all.php`. The file holds the array
`$theme_translation` — the names of the entries of the menu of the theme.

```php
<?php
$theme_translation = [
    'Eureka' => 'Εύρηκα',
];
```

### The messages of the administration panel

The panel has its own message set: `src/admin/lang/ap.<lang>.php`. The file
holds the array `$ap_translation`. The panel is read when the configuration key
`ap_mode` is on; the theme is read when it is off.

### The messages of the browser

The messages of the WikiEdit live in `src/js/lang/wikiedit.<lang>.js`. The file
assigns the object `lang`:

```js
lang = {
    Bold:		'Bold',
    Italic:		'Italic',
    // ...
};
```

---

## See also

* [`docs/glossary.md`](glossary.md) — the terms of the wiki.
* [`docs/templatest-documentation.md`](templatest-documentation.md) — the
  engine of the templates.
* The user documentation of the wiki: <https://wackowiki.org/doc/Doc/English>
* The [Templatest](https://github.com/WackoWiki/templatest) repository — the
  engine of the templates.
