# The Handlers of WackoWiki

A **handler** answers the request of the visitor for one operation on one
page: editing it, showing its attachments, its history, its rights, the
difference between two of its versions.

The visitor asks for a handler behind the tag of the page:

```
/HomePage            the page itself (the handler `show`)
/HomePage/_edit      the editor of the page
/HomePage/_revisions the history of the page
/HomePage/_permissions the rights of the page
```

The vocabulary of the wiki is in the [glossary](../../docs/glossary.md).

---

## What is in here

| Path | What it is |
|---|---|
| `src/handler/page/<name>.php` | the handler itself |
| `src/handler/page/template/<name>.tpl` | the template of the handler (its *companion*) |
| `src/handler/page/_<name>.php` | an internal include of the handler beside it, not a handler of its own |

The handlers of the distribution:

| Handler | What it does |
|---|---|
| `show.php` | the page itself: the body, the comments, the files |
| `edit.php` | the editor of the body of the page |
| `new.php` | the form of a new page |
| `addcomment.php` | the form of a comment |
| `revisions.php`, `revisions.xml.php` | the history of the page |
| `diff.php` | the difference between two versions |
| `attachments.php`, `file.php`, `filemeta.php`, `upload.php` | the files of the page |
| `permissions.php` | the rights of the page |
| `remove.php`, `restore.php`, `rename.php`, `clone.php`, `claim.php` | the life of the page |
| `properties.php` | the properties of the page (the language, the keywords, the description) |
| `watch.php`, `watchers.php` | the watch of the page |
| `categories.php` | the categories of the page |
| `referrers.php`, `referrers_sites.php` | the visitors who came to the page |
| `moderate.php` | the moderation of a topic of a forum |
| `review.php` | the review of a page |
| `source.php` | the markup of the page as it was typed |
| `latex.php`, `print.php`, `wordprocessor.php` | the exports of the page |
| `purge.php` | the purge of the cache of the page |
| `csrf.php` | the token of a form |

---

## How it works

### The address of a handler

The name of a handler stands behind the tag of the page, behind an
underscore. The core splits the name of the request into three parts:

```php
// src/class/wacko.php
function parse_page_handler(string $tag): array
{
	$prefix = '_';
	$pattern = '/^(.*?)\/' . preg_quote($prefix, '/') . '(' . $this->db->standard_handlers . ')(?:\/(.*))?$/ui';

	if (preg_match($pattern, '/' . $tag . '/', $m)) {
		return [
			'tag'     => trim($m[1] ?? '', '/'),
			'handler' => $m[2] ?? null,
			'extra'   => trim($m[3] ?? '', '/')
		];
	}

	return ['tag' => trim($tag, '/'), 'handler' => null, 'extra' => ''];
}
```

The list of the handlers that the wiki knows is the configuration key
`standard_handlers`. A request for a handler which is not in the list is not
a handler request at all — it is the name of a page.

The **router** of the addresses (`src/config/router.conf`) knows the handlers
as well: it builds the list of them out of the files of this folder and gives
the name of the handler to the request.

```nginx
# the rules of the router, in short
`^(|{page=**}/)_{method}(/.*?)?$`ii	method:tolower=$3
											method==file session=2
											_ok!
```

### The call

The core includes the file of the handler and wraps its answer in the div of
the handler:

```php
// src/class/wacko.php
function method(string $method): string
{
	if (!($handler = $this->page['handler'] ?? null))
	{
		$handler = 'page';
	}

	$method_location	= Ut::file_path($handler, $method . '.php');
	$result				= $this->include_buffered($method_location, $error, '', HANDLER_DIR);
	...
}
```

The column `page.handler` names the **set** of the handlers that the page
uses; its default is `page`, the only set of the distribution. A handler
which wants to answer without the div of the handler returns its answer with
the marker `ADD_NO_DIV` (`*`) in front of it.

### The structure of a handler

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
 * @var \Templatest\TemplatestUser $tpl
 */

// the rights of the page decide what the handler answers
if (!$this->has_access('read'))
{
	$this->http->status(403);
	$tpl->n_message = $this->show_message($this->_t('PermissionDenied'), 'error', false);
	return;
}

// ... the work of the handler ...

$tpl->some_value = $some_value;
```

The parts:

* **The guard** — a file which is read from outside of the wiki stops the
  request.
* **The docblock** — it declares the scope of the fragment (`$this` is the
  engine, `$tpl` is the template). The static analyser of the wiki reads it.
* **The rights** — a handler asks the core for the rights of the page
  (`$this->has_access()`) before it does its work.
* **The parameters** — a handler reads its parameters from `$_GET`, `$_POST`
  and `$_REQUEST`; it does not use `extract()` on the request.
* **The token** — a handler which changes something checks the token of the
  form (`$this->validate_post_token()`).
* **The values** — the handler pushes its values into the template (`$tpl`).

### The template of a handler

The **companion** of a handler is the template of the same name in the
directory `template/` beside it:

| The handler | Its template |
|---|---|
| `src/handler/page/show.php` | `src/handler/page/template/show.tpl` |

The template holds the HTML of the handler and the placeholders of the values
which the handler pushes into it:

```
[ === main === ]
	<article id="page-show">
		[ ' data | pre ' ]
	</article>
```

The templates of the wiki are written for the engine
[Templatest](../../docs/templatest-documentation.md).

### The internal includes

A file whose name begins with an underscore (`_comments.php`, `_files.php`,
`_autocomplete.php`) is an **internal include** of the handler beside it. It
is not a handler of its own: the visitor cannot ask for it, and the router
does not know it.

---

## Writing a handler of your own

### 1. The file

Put the handler into `src/handler/page/<name>.php`.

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
 * @var \Templatest\TemplatestUser $tpl
 */

// the visitor has to be logged in
if (!$this->is_the_visitor())
{
	$this->http->status(403);
	$tpl->n_message = $this->show_message($this->_t('PermissionDenied'), 'error', false);
	return;
}

// the pages which have changed recently
[$pages, $pagination] = $this->load_changed(20);

foreach ($pages as $page)
{
	$tpl->page_tag		= $page['tag'];
	$tpl->page_title	= $page['title'];
}
```

### 2. The template

Put the template into `src/handler/page/template/<name>.tpl`:

```
[ === main === ]
	<ul>
		[= page _ =
			<li><a href="[ ' db: base_path ' ][ ' page_tag ' ]">[ ' page_title | e ' ]</a></li>
		=]
	</ul>
```

### 3. The list of the handlers

The name of the handler has to be added to the configuration key
`standard_handlers`, so that the core recognizes the request as a handler
request and not as the name of a page:

```php
// src/config/config_defaults.php
'standard_handlers' => 'addcomment|attachments|categories|claim|clone|csrf|diff|edit|…|myhandler|…',
```

The router builds its list of the handlers out of the files of the folder on
its own — the file is enough for the address to work, the key of the
configuration is what tells the core that `/HomePage/_myhandler` is a handler
and not a page.

### 4. The link

Add the link to the menu of the page or to the actions of the page:

```php
$tpl->myhandler_href = $this->href('myhandler');
```

```html
<a href="[ ' myhandler_href ' ]">[ ' _t: MyHandlerTitle ' ]</a>
```

---

## Conventions

* **The tabs indent the code, the braces stand alone** (Allman).
* **The names of the functions, of the variables and of the objects are
  `snake_case`.**
* **A handler does not depend on the ambient request context** — it asks the
  core for the page of the request (`$this->page`) and for its rights.
* **A handler does not read the database on its own** — it asks the core.
* **The counters and the caches belong to the core** — a handler tells the
  core what has changed, it does not write into the caches itself.

---

## See also

* [`docs/glossary.md`](../../docs/glossary.md) — the terms of the wiki.
* [`docs/urirouter-documentation.md`](../../docs/urirouter-documentation.md)
  — the router of the addresses of the wiki.
* [`docs/templatest-documentation.md`](../../docs/templatest-documentation.md)
  — the engine of the templates of the wiki.
* [`src/action/README.md`](../action/README.md) — the actions of the wiki.
