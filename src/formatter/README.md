# The Formatters of WackoWiki

A **formatter** turns the markup of a page into HTML. The files of this folder
are the formatters of the wiki: the parser of the markup, the typography, the
paragraphs, the table of contents, the exports and the highlighters of the
code.

The vocabulary of the wiki is in the [glossary](../../docs/glossary.md).

---

## What is in here

| Path | What it is |
|---|---|
| `pre_wacko.php` | the pre-processing of the markup, before the body is compiled |
| `wacko.php` | the main parser of the markup of the wiki |
| `typografica.php` | the typography: the quotes, the dashes, the ellipses |
| `paragrafica.php` | the paragraphs and the table of contents |
| `post_wacko.php` | the post-processing: the links, the images, the actions |
| `wiki.php` | the whole pipeline in one call (used by the exports) |
| `latex.php` | the export of a page as LaTeX |
| `html2mail.php` | the body of a page as the text of a mail |
| `wordprocessor.php` | the export of a page for a word processor |
| `source.php` | the markup of a page as it was typed, with a button to copy it |
| `cleanwacko.php` | the plain text of a page: the markup removed |
| `safehtml.php` | the purification of a HTML fragment (the library `safehtml`) |
| `class/` | the parsers themselves: `wackoformatter.php`, `pre_wacko.php`, `post_wacko.php`, `typografica.php`, `paragrafica.php` |
| `highlight/` | the highlighters of the code: `code.php`, `php.php`, `chat.php`, `typografica.php`, `wrapper_*.php`, … |

---

## How it works

### The pipeline of the body

The body of a page goes through the formatters in this order:

```
the markup of the visitor
        ↓
[pre_wacko]      the pre-processing: the markers which are not markup
        ↓
[wacko]          the parser: the bold text, the headings, the tables, the links
        ↓
[typografica]    the typography (when the configuration key `typografica` is on)
        ↓
[paragrafica]    the paragraphs and the table of contents (when the key `paragrafica` is on)
        ↓
[post_wacko]     the links, the images, the actions
        ↓
the HTML of the page
```

The body is stored twice: `page.body` holds the markup as the visitor typed
it, `page.body_r` holds the HTML. The HTML is built when the page is saved,
the post-processing (`post_wacko`) runs when the page is shown — a link has
to know the rights of the visitor who reads the page.

### The contract of a formatter

A formatter is a PHP file which runs **in the scope of the engine of the
wiki**. It receives three values and it **returns** its result:

| The name | What it is |
|---|---|
| `$this` | the engine of the wiki (`Wacko`) |
| `$text` | the text to format |
| `$options` | the options of the call |

```php
<?php

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The fragment runs in the scope of the engine of the wiki.
 *
 * @var Wacko                      $this
 * @var string                    $text
 * @var array<string, mixed>      $options
 */

// ... the work ...

// The result is returned, it is not written into the output buffer of the
// engine: a string that is already in memory must not be copied a second
// time through the buffer.
return $text;
```

The rules:

* **The guard comes first.** A formatter which is read from outside of the
  wiki has to stop the request.
* **The docblock declares the scope.** The static analyser of the wiki reads
  it to know which variables the fragment has in its scope.
* **The result is returned.** The core does not read the formatter out of the
  output buffer any more: a string that is already in memory must not be
  copied a second time.
* **The text of the visitor is escaped by the formatter.** The formatter which
  builds HTML escapes what it inserts; `Ut::html()` is the helper of the wiki.

### The formatters of the body of a page

The name of a formatter of the body is a part of the markup:

```
%%(php)
echo 'Hello';
%%
```

The name between the parentheses is looked up in `src/formatter/highlight/`.
Without a name the highlighter `code` is used. The parameters of the
highlighter are written behind the name and are addressed by name:

```
%%(wrapper=box)the code%%
```

The configuration key `disable_formatters` turns the recognition of the
fences off: the text between `%%` and `%%` is then a literal text.

### The formatter of a page

The column `page.formatting` names the formatter of the page (the default is
`wacko`). The column is copied into the rows of the revisions, so that the
history of a page knows how its body was rendered.

---

## Writing a formatter of your own

### 1. The file

Put the formatter into `src/formatter/<name>.php`. The name has to be
alphanumeric and lower case — the core removes every other character from the
name of a formatter before it looks the file up.

```php
<?php

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The fragment runs in the scope of the engine of the wiki.
 *
 * @var Wacko                      $this
 * @var string                    $text
 * @var array<string, mixed>      $options
 */

// The formatter shouts the text.
return strtoupper($text);
```

### 2. The call

```php
// from an action, a handler or a module of the administration panel
$html = $this->format($text, 'shout');
```

`Wacko::format()` is the short way; `Wacko::_format()` is the method which
does the work. Both of them include the file of the formatter and hand the
result over.

### 3. A highlighter of your own

A highlighter is a formatter which lives in `src/formatter/highlight/` and
which is called from the body of a page:

```php
<?php

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The fragment runs in the scope of the engine of the wiki.
 *
 * @var Wacko                      $this
 * @var string                    $text
 * @var array<string, mixed>      $options
 */

return '<pre class="mycode">' . Ut::html($text) . '</pre>';
```

```
%%(mycode)
the code of the visitor
%%
```

The highlighter **must** escape the text: the text of the visitor is not
markup.

---

## Conventions

* **The tabs indent the code, the braces stand alone** (Allman).
* **The names of the functions, of the variables and of the objects are
  `snake_case`.**
* **A method which is touched gets the types of all of its arguments and of
  its return value at once.**
* **The escaping lives in `Ut::escape_mysql()` / `Ut::escape_sqlite()`** — and
  nowhere else.
* **A formatter does not write into the output buffer** — it returns its
  result.
* **A formatter does not read the request.** A formatter formats a text; it
  does not know who is asking.

---

## See also

* [`docs/glossary.md`](../../docs/glossary.md) — the terms of the wiki.
* [`docs/templatest-documentation.md`](../../docs/templatest-documentation.md)
  — the engine of the templates of the wiki.
* [The formatting workflow](../../docs/formatting-workflow.md) — the way of a
  page through the formatters.
* [Markdown and WackoWiki syntax](../../docs/markdown-wacko-syntax.md) — the
  semantic comparison required before Markdown conversion.
* The user documentation of the wiki: <https://wackowiki.org/doc/Doc/English/Formatting>
