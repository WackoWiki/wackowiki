# The Actions of WackoWiki

An **action** is a subroutine of the wiki which the visitor can call from the
body of a page with `{{name}}`: the list of the changes, the search, the
table of contents, the tree of the pages, the tags.

An action is not bound to a page: it answers a question about the wiki.

The vocabulary of the wiki is in the [glossary](../../docs/glossary.md).

---

## What is in here

| Path | What it is |
|---|---|
| `src/action/<name>.php` | the action itself |
| `src/action/template/<name>.tpl` | the template of the action (its *companion*) |
| `src/action/lang/help.<lang>.php` | the translated help texts of the actions (the array `$help`) |

The files of this folder are the actions of the distribution:

**The pages of the wiki**

| Action | What it shows |
|---|---|
| `pageindex.php` | the complete directory of the pages |
| `tree.php` | the tree of the pages |
| `stickytree.php` | the tree of the pages beside the content |
| `toc.php` | the table of contents of a page |
| `stickytoc.php` | the table of contents beside the content |
| `navigation.php` | the navigation between the chapters of a book |
| `menu.php` | the bookmarks of the visitor |
| `include.php` | the content of another page in the body of the page |
| `paragraphs.php` | the numbering of the paragraphs |
| `pagebreak.php` | a page break in the text |
| `editsection.php` | the link which edits one section of a page |
| `edit.php` | the link to the editor of a page |
| `anchor.php` | an anchor that a page can link to |
| `hashid.php` | the permanent address of a page or of its current version |
| `redirect.php` | the redirect to another page |
| `comment.php` | the link to the comments of a page |

**The search and the lists**

| Action | What it shows |
|---|---|
| `search.php` | the pages which hold a phrase |
| `changes.php` | the most recent changes |
| `whatsnew.php` | the new, the changed and the removed pages, the files and the comments |
| `deleted.php` | the removed pages and the removed comments |
| `wanted.php` | the pages that do not exist yet and are linked to |
| `orphaned.php` | the pages that nothing links to |
| `interwikilist.php` | the addresses of the other wikis |
| `authors.php` | the authors of a page and of its versions |
| `lastedited.php` | the last editor of a page |
| `hits.php` | the number of the visits of a page |
| `mostpopular.php` | the most visited pages |
| `mostcommented.php` | the most commented pages |

**The files and the pictures**

| Action | What it shows |
|---|---|
| `files.php` | the files of the wiki |
| `upload.php` | the upload of a file into the global or into the local space |
| `filelinks.php` | the files that a page uses |
| `gallery.php` | the gallery of the pictures |
| `randomimage.php` | a random picture |
| `license.php` | the license of a page or of a file |

**The comments, the categories and the tags**

| Action | What it shows |
|---|---|
| `comments.php` | the last comments of the wiki |
| `commented.php` | the pages that were commented recently |
| `categories.php` | the categories of a page or of a file |
| `category.php` | the pages of a category |
| `tagcloud.php` | the tags of the wiki, by their weight |

**The links of a page**

| Action | What it shows |
|---|---|
| `backlinks.php` | the pages that link to this page |
| `pagelinks.php` | the pages that this page links to |

**The accounts**

| Action | What it shows |
|---|---|
| `login.php` | the login of the visitor (and the logout: `login.php?action=logout`) |
| `registration.php` | the registration of a visitor |
| `changepassword.php` | the change of the password and the forgotten password |
| `usersettings.php` | the settings of the account |
| `users.php` | the list of the registered users |
| `usergroups.php`, `groups.php` | the groups and their members |
| `userpages.php` | the pages of a user |
| `mypages.php` | the pages of the visitor |
| `mygroups.php` | the groups of the visitor |
| `mywatches.php` | the pages that the visitor watches |
| `mychanges.php` | the pages that the visitor has changed |
| `mychangeswatches.php` | the changes of the pages that the visitor watches |
| `watchers.php` | the watchers of a page |

**The forums, the news and the feeds**

| Action | What it shows |
|---|---|
| `forums.php` | the forums |
| `topics.php` | the topics of a forum |
| `news.php` | the news of a cluster |
| `blog.php` | the blog of a cluster |
| `calendar.php` | the calendar of a month |
| `feed.php` | the feed of the wiki (RSS and Atom) |
| `randompage.php` | a random page |
| `randomphrase.php` | a random line of a page |

**The tools of the administrator**

| Action | What it shows |
|---|---|
| `admincache.php` | the cache of the wiki |
| `admin_recovery.php` | the hash of a new password of recovery |
| `admin_replace.php` | the replacement of a text in all the pages |
| `adminupdate.php` | the routines of the upgrade |
| `import.php` | the import of an XML file into a cluster |
| `embed.php` | the embedding of an external application (a PDF, a video) |
| `help.php` | the help of the actions |

---

## How it works

### The call

The body of a page calls an action with its name between two pairs of braces:

```
{{changes}}
{{search phrase="wiki"}}
{{pageindex page="News" max=50}}
```

The parameters are addressed by their name. The value of a parameter without
`=` is `1`, a quoted value keeps its spaces.

The core reads the call out of the markup in the formatter
(`src/formatter/class/post_wacko.php`), hands the name and the parameters over
to `Wacko::action()` and the action includes its file:

```php
// src/class/wacko.php
function action(string $action, array $params = [], bool $link_tracking = false): string
{
	$action	= preg_replace('/[^' . self::PATTERN['ACTION'] . ']/u', '', $action) ?? '';
	$action	= mb_strtolower(trim($action));

	$result = $this->include_buffered($action . '.php', $error, $params, ACTION_DIR);
	...
}
```

The name of the action is lower cased and every character which is not allowed
in a name is removed before the file is looked up.

### The parameters

The parameters of the call arrive as **local variables** in the scope of the
action, because the core extracts them into the scope of the fragment. The
action declares its defaults with `??=`:

```php
// set defaults
$date		??= $_GET['date'] ?? '';
$help		??= 0;
$max		??= null;
$page		??= '';
```

An action reads `$_GET` when it needs a parameter of a link that it builds
(the pagination, the filters of the list). The parameter of the call wins over
the query: `??=` assigns the query only when the call has not named the
parameter.

### The structure of an action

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

$info = <<<EOD
Description:
	Displays a list of the most recent changes in any cluster.

Usage:
	{{changes}}

Options:
	[page="Cluster"]
	[date="YYYY-MM-DD"]
	[max=Number]
	[title=1]
	[noxml=1]
EOD;

// set defaults
$help	??= 0;
$max	??= null;
$page	??= '';

if ($help)
{
	$tpl->help	= $this->help($info, 'changes');
	return;
}

// ... the work of the action ...

$tpl->some_value = $some_value;
```

The parts:

* **The guard** — a file which is read from outside of the wiki stops the
  request.
* **The docblock** — it declares the scope of the fragment (`$this` is the
  engine, `$tpl` is the template). The static analyser of the wiki reads it.
* **`$info`** — the help of the action: the description, the usage and the
  options. The visitor reads it with `{{changes help=1}}`.
* **The defaults** — every parameter of the call gets its default.
* **The help** — when the visitor asks for the help, the action hands the
  text over to the action `help` and returns.
* **The work** — the action asks the core, it does not read the database on
  its own.
* **The values** — the action pushes its values into the template (`$tpl`).

### The help of an action

The visitor reads the help of an action with `{{changes help=1}}`. The text is
the `$info` of the action — unless the language of the visitor has a
translation of it.

The translated help texts live in `src/action/lang/help.<lang>.php`: an array
`$help` whose key is the name of the action and whose value is the text of the
help in that language:

```php
<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$help = [

	'changes' =>
<<<EOD
Beschreibung:
	Zeigt die Liste der letzten Änderungen in jedem Cluster.

Verwendung:
	{{changes}}
EOD,

];
```

The action `help` (`src/action/help.php`) reads the file of the language of the
visitor and falls back to the text of the action itself when the language does
not know the action.

### The template of an action

The **companion** of an action is the template of the same name in the
directory `template/` beside it:

| The action | Its template |
|---|---|
| `src/action/changes.php` | `src/action/template/changes.tpl` |

The template holds the HTML of the action and the placeholders of the values
which the action pushes into it:

```
[ === main === ]
	[ ' help ' ]
	[ ' message ' ]
	[ '' pagination '' ]
	<ul class="ul-list">
		[= page _ =
			<li><strong>[ ' day ' ]</strong>
				<ul class="hl-line">
					[= l _ =
						<li><span class="dt">[ ' revisions ' ]</span> — [ ' page ' ]</li>
					=]
				</ul>
			</li>
		=]
	</ul>
```

The templates of the wiki are written for the engine
[Templatest](../../docs/templatest-documentation.md).

---

## Writing an action of your own

### 1. The file

Put the action into `src/action/<name>.php`. The name has to be alphanumeric
and lower case.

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

$info = <<<EOD
Description:
	Shows the pages of the wiki which are watched by the most visitors.

Usage:
	{{mywatchers}}

Options:
	[max=Number]
EOD;

// set defaults
$help	??= 0;
$max	??= 10;

if ($help)
{
	$tpl->help	= $this->help($info, 'mywatchers');
	return;
}

// the action asks the core
$watchers = $this->load_watchers((int) $max);

foreach ($watchers as $watcher)
{
	$tpl->watcher_name	= $watcher['user_name'];
	$tpl->watcher_count	= $watcher['count'];
}
```

### 2. The template

Put the template into `src/action/template/<name>.tpl`:

```
[ === main === ]
	[ ' help ' ]
	<ul>
		[= watcher _ =
			<li>[ ' watcher_name | e ' ] — [ ' watcher_count ' ]</li>
		=]
	</ul>
```

### 3. The call

```
{{mywatchers max=20}}
```

The action is now part of the wiki. The list of the actions of the wiki is
not maintained in a file: the core looks the file up when the visitor calls
the action.

---

## Conventions

* **The tabs indent the code, the braces stand alone** (Allman).
* **The names of the functions, of the variables and of the objects are
  `snake_case`.**
* **An action does not read the request for its own parameters** — the
  parameters of the call arrive in the scope.
* **An action asks the core** for the pages, for the rights and for the
  counters; it does not read the database on its own.
* **The messages of the action** live in the message set of the wiki
  (`src/lang/wacko.<lang>.php`); they are read with `$this->_t()`.

---

## See also

* [`docs/glossary.md`](../../docs/glossary.md) — the terms of the wiki.
* [`docs/templatest-documentation.md`](../../docs/templatest-documentation.md)
  — the engine of the templates of the wiki.
* [`src/handler/README.md`](../handler/README.md) — the handlers of the pages.
* The user documentation of the wiki: <https://wackowiki.org/doc/Doc/English/Actions>
