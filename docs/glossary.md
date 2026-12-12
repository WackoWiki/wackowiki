# Glossary of WackoWiki

This glossary names the terms that have a **special meaning inside WackoWiki**.
A term that is not listed here means what it means in English.

The terms are the vocabulary of the source code, of the administration panel and
of this documentation. When a change, a bug report or a release note uses one
of them, it means exactly what is written here.

Every term names the place in the code that owns it, so that a reader can go
from the word to the behaviour.

---

## 1. Pages and their names

### Page

The unit of content of a wiki: a named document with a body, a history, rights
and attachments. A page is a row of the table `page`.

The body of a page is stored twice: `page.body` holds the markup as the visitor
typed it, `page.body_r` holds the rendered HTML.

### Page tag

The **name of a page** — the last part of its address. `HomePage` in
`/HomePage`, `Sandbox` in `/Sandbox/Sandbox`.

The tag is the identity of a page: it is the key of the page, it is the name of
its file in the global storage, and it is what the rights, the links and the
feeds refer to. The tag of a page never begins with a slash.

A tag may hold a handler: `HomePage/_edit` is the *edit handler* of the page
`HomePage`, not a page whose name is `HomePage/_edit`.

*In the code:* the column `page.tag`, the method
`Wacko::parse_page_handler()`, the method `Wacko::sanitize_new_page_tag()`.

*Do not confuse with:* the **page title** (the headline) and the **address** of
the page (the tag plus the query string).

### Page title

The **headline** of a page — the optional text that the theme writes above the
body. The title is stored in the column `page.title` and is empty for most
pages.

A title is a text, a tag is a name: the title may be changed freely, the tag is
the identity of the page.

*In the code:* the column `page.title`, the method `Wacko::get_page_title()`.

### Page name

The text that a visitor sees as the name of a page. Depending on the context it
is the **page tag** (the identity) or the **page title** (the headline). When a
document needs the unambiguous word, it says *page tag* or *page title*.

### Cluster

The **namespace** of a wiki: a page and the pages below it. The pages of a
cluster share a common prefix of their tag, separated by a slash.

`News` is the root of the cluster, `News/2026` and `News/2026/January` are
below it. The pages of a cluster inherit their rights from the root of the
cluster when they have none of their own.

*In the code:* the method `Wacko::pages_of_cluster()` (the pages of a name and
the pages below it); the action `tree` (`src/action/tree.php`) draws the tree
of a cluster; the configuration keys `news_cluster` and `forum_topics` name
the clusters of the wiki.

*Do not confuse with:* the **tree of the pages** (the parent relation of every
page, not only of the pages of a cluster).

### Page handler

A **method of a page** — an operation that the visitor asks for on a page:
editing it, showing its attachments, its history, its rights, the difference
between two of its versions.

A handler is written behind the tag of the page: `/HomePage/_edit`,
`/HomePage/_attachments`, `/HomePage/_revisions`. The part behind the
underscore is the name of the handler; the file that implements it lives in
`src/handler/page/`.

The handler of a page that names no handler is `page` — the ordinary view.

*In the code:* `Wacko::parse_page_handler()` splits the name of the request
into the tag, the handler and the rest; `Wacko::method()` includes the file of
the handler; the configuration key `standard_handlers` lists the handlers that
the wiki knows (the list that the router of the addresses uses).

*Do not confuse with:* an **action** — an action is not bound to a page.

### Comment

A page that **comments on another page**. A comment is a page whose column
`page.comment_on_id` names the page it comments. It has its own tag, its own
history and its own rights, but it is shown inside the page it comments.

The rights of a comment follow the rights of the page it comments: a comment
is never more readable than its parent page.

*In the code:* the column `page.comment_on_id`, the method
`Wacko::get_parent_of_comment()`.

### System page

A page that the wiki maintains itself: the page of the user, the page of a
forum, the page of the tools. A system page is a page whose owner is the
**system account** `System` — the column `page.owner_id` holds the id of the
system user. The lists that the visitor reads can hide them (`pageindex`,
`tree`, `mostpopular`).

*In the code:* the configuration key `system_user_id`, the account `System` in
the table `user`.

### Wanted page

A page that a visitor has asked for but that does not exist yet. The core
remembers the wanted pages in its cache (`wanted_cache`) so that the page can
be created with the rights that it will have, and so that a link to it can be
rendered as a link to a page that does not exist.

*In the code:* the method `Wacko::cache_wanted_page()`.

---

## 2. The tree of the pages

### Parent page

The page whose tag is the tag of the page **without its last part**. The
parent of `News/2026/January` is `News/2026`, the parent of `News` is nothing
(the root of the wiki is virtual).

The parent relation is owned by the core: it is set when a page is created,
when a page is renamed and when a page is removed for good. The relation is
repaired by the maintenance panel and by the routine of the upgrade.

*In the code:* the column `page.parent_id`, the methods
`Wacko::get_parent_id()`, `Wacko::inconsistent_parents()` and
`Wacko::set_page_parents()`.

### Depth

The number of the parts of the tag of a page. `HomePage` has the depth 1,
`News/2026` has the depth 2. The depth of the tree of a wiki counts the levels
**below** its root: the pages of the wiki are the first level.

*In the code:* the column `page.depth`, the method `Wacko::get_page_depth()`.

### Breadcrumbs

The **path of the parents** of a page, from the root of the wiki down to the
page. The breadcrumb of `News/2026/January` is `News / 2026 / January`.

*In the code:* the method `Wacko::get_page_path()`.

---

## 3. Rights, roles and accounts

### ACL (access control list)

The **rights of a page**: for every privilege a list of the users and of the
groups that hold it. The privileges of a page are `read`, `write`, `comment`,
`create` and `upload`.

The rights of a page that has none of its own are the rights of the root of
its cluster.

*In the code:* the table `acl` (the columns `page_id`, `privilege`, `list`),
the method `Wacko::load_acl()`, the method `Wacko::has_access()`.

### Privilege

One right of the ACL: `read`, `write`, `comment`, `create`, `upload`.

*Do not confuse with:* the **right of a user** — the rights that a named user
holds. The rights of a user are the rights of that user: the administrator of
the wiki does not lend their rights to the watchers, the owner of a page does
not own the pages of the other users.

### Owner

The user who **owns** a page — the user in whose namespace the page lives and
who may change its rights and rename it. The owner is not the user who wrote
the last version.

*In the code:* the column `page.owner_id`, the method
`Wacko::is_owner_by_name()`.

### Moderator

The user who **moderates** a forum — the user who may rename or remove the
topics of a forum and who is told about the new topics.

*In the code:* the method `Wacko::is_moderator()`.

### Watcher

A user who **watches** a page: the wiki tells them about the changes of the
page and about its comments. A watch needs the right to read of the user whose
watch it is.

*In the code:* the table `watch`, the method `Wacko::set_watch()`.

### Group

A set of users that the wiki can name in a list of rights. The members of a
group are held in the configuration of the wiki, separated by the literal two
characters `\n`.

*In the code:* the tables `usergroup` and `usergroup_member`, the method
`Wacko::replace_aliases()`.

### Alias

A name that stands for a group in a list of rights. The expansion of an alias
stops at an alias that holds itself: the core keeps the name of the group
instead of expanding it for ever.

*In the code:* the configuration key `aliases`, the method
`Wacko::replace_aliases()`.

### Administrator

The member of the group `Administrators` — the user who may reach the
administration panel and the modules of the wiki. The administrator of the
wiki is **not** the superuser of the database: the panel has its own password
(the *recovery password* of the configuration).

*In the code:* the method `Wacko::is_admin()`, the method
`Wacko::is_admin_by_name()`.

### Guest

A visitor who is not logged in. The guest is nobody (`false`), not a user with
an empty name.

*In the code:* the method `Wacko::authenticate()`.

---

## 4. The parts of the wiki

### Core

The class `Wacko` (`src/class/wacko.php`) — the engine of the wiki. It owns the
pages, the revisions, the comments, the files, the rights, the caches, the
addresses and the messages. Everything else is a fragment that runs in its
scope.

The core is the only place where a rule of the wiki is written down. A handler
or an action that needs a rule asks the core, it does not read the database on
its own.

### Action

A **subroutine of the wiki** that the visitor can call from the body of a page
with `{{name}}` — the list of the changes, the search, the table of contents,
the tree of the pages, the tags.

An action lives in `src/action/<name>.php`. It is not bound to a page: it
answers a question about the wiki. Its parameters are written behind the name
and are addressed by name: `{{search phrase="wiki"}}`.

*In the code:* the method `Wacko::action()` includes the file of the action
and hands the parameters over to it; the formatter of the wiki
(`src/formatter/class/post_wacko.php`) calls the action when it renders the
body of a page.

*Do not confuse with:* a **page handler** — a handler is bound to a page, an
action is not.

### Handler

The **implementation of a page handler** — the file in `src/handler/page/`
that answers the request of the visitor for one operation on one page.

The column `page.handler` names the **set** of the handlers that a page uses;
its default is `page`, the only set of the distribution. A file whose name
begins with an underscore (`_comments.php`, `_files.php`) is an internal
include of the handler beside it and is not a handler of its own.

*Do not confuse with:* the **page handler** (the operation itself, written
behind the tag of the page).

### Formatter

A **text filter** that turns the markup of a page into HTML. A formatter is
called with `%%(name)%%` and lives in `src/formatter/<name>.php`.

There are two families:

* the **inner formatters** (`wacko`, `typografica`, `paragrafica`, `wiki`,
  `cleanwacko`, `latex`, `html2mail`, `post_wacko`, `pre_wacko`, `safehtml`,
  `source`, `wordprocessor`), which are part of the pipeline of every page;
* the **highlighters** (`src/formatter/highlight/`), which colour the code of a
  block.

A formatter of the distribution returns its result; the core does not read it
out of the output buffer.

*In the code:* the method `Wacko::_format()` includes the file of the
formatter; the class `WackoFormatter` (`src/formatter/class/`) is the parser of
the markup.

*Do not confuse with:* the **template** — a formatter turns the markup into
HTML, a template turns the data of the wiki into HTML.

### Template

A **`.tpl` file** that the engine [Templatest](https://github.com/WackoWiki/templatest)
compiles. A template holds the HTML of a part of the answer and the variables
that the engine pushes into it.

There are three families of templates:

* the templates of the **actions** (`src/action/template/<name>.tpl`),
* the templates of the **theme** (`src/theme/<theme>/appearance/template/`),
* the templates of the **handlers** (`src/handler/page/template/`).

The templates of the actions and of the handlers are the *companion* of the
file of the same name: when `src/action/foo.php` is included and
`src/action/template/foo.tpl` exists, the template is the template of the
action.

*In the code:* the method `Wacko::include_buffered()` loads the template and
registers the pull actions and the filters of the wiki.

### Theme

The **appearance of the wiki**: the HTML of the page, the stylesheets, the
icons and the messages of the menu. A theme lives in `src/theme/<name>/` and
is chosen with the configuration key `theme`.

The theme does not contain the logic of the wiki: it lays out what the core
gives it. The theme of the distribution is `default`.

*In the code:* the method `Wacko::theme_template()` reads the template of the
header and of the footer; `src/theme/_common/` holds the parts that every
theme shares.

*Do not confuse with:* the **template** — a theme is the whole appearance, a
template is one file of it.

### WikiEdit

The **editor of the browser** — the JavaScript that turns a textarea into the
editor of the wiki: the toolbar, the auto-completion, the drag and drop of the
files, the state of the draft.

It lives in `src/js/editor/` and is loaded by the handler of the edit. Its
messages live in `src/js/lang/wikiedit.<lang>.js`.

*In the code:* `src/js/editor/wikiedit.js`, `src/js/editor/features/` (the
features of the editor), `src/js/editor/toolbar/` (the toolbar).

*Do not confuse with:* the **editor** of the wiki — the handler `edit` of the
page is the server side, WikiEdit is the browser side.

### Administration panel

The **separate interface of the administrator** — `admin.php` with its own
password, its own session and its own stylesheets. It is not a part of the
theme and it does not load the stylesheets of the theme.

The panel is built from **modules** (`src/admin/module/`), each of them a
screen of the panel that is reached with `admin.php?mode=<name>`.

*In the code:* `src/admin/admin.php` builds the menu and includes the module
of the request; the palette of the panel lives in `src/admin/style/backend.css`.

### Module

A **screen of the administration panel** — `src/admin/module/<name>.php`. A
module registers itself in the menu of the panel with its name, its category
and its order.

*Do not confuse with:* an **action** — an action is called from the body of a
page, a module is a screen of the panel.

### Installer

The **setup of the wiki** — `src/setup/`. It writes the configuration, creates
the database, fills it with the system pages and asks for the language of the
wiki. The installer has its own catalogue of messages.

*In the code:* the class `Installer` (`src/class/installer.php`), the files of
`src/setup/`.

---

## 5. The text of a page

### Markup

The **syntax of a page** — the characters that the visitor types and that the
formatter turns into HTML: `**bold**`, `//italic//`, `__underline__`,
`##code##`, `%%…%%`, `((link))`, `{{action}}`, `==heading==`.

### Two character rule

The rule of the markup: almost every formatting is opened and closed by the
**same character twice** — `**`, `//`, `__`, `##`, `%%`, `^^`, `??`, `++`,
`--`. `{{` opens an action, `((` opens a link.

### Literal region

A part of the text whose content is **not** markup: the content of an inline
code (`##…##`), the content of a code block (`%%…%%` or `` ``…`` ``) and the
content of a text wrapper (`""…""`). A literal region is protected: the
markup inside it is shown as it was typed.

### Section

A **part of a page between two headings**. The sections of the body are the
headings of the second level and of the deeper levels; the first level belongs
to the text that comes before the first section.

*In the code:* the method `Wacko::get_section()`, the column
`page.body_toc`.

### Table of contents

The **list of the sections** of a page with their numbers. The table of
contents is built by the server, it works without JavaScript, and the script of
the browser only marks the entry that the visitor reads.

*In the code:* the action `stickytoc`, the action `toc`.

### Revision

A **stored version** of the body of a page. The current version lives in the
row of the page (`page.version_id`), the versions that are not the current one
any more live in the table `revision`.

*In the code:* the methods `Wacko::save_revision()`,
`Wacko::load_revisions()`, `Wacko::remove_revision()`,
`Wacko::restore_revision()`.

*Do not confuse with:* the **edit note** — the summary of the change.

---

## 6. Files, feeds and the cache

### File (attachment)

A **file that is attached to a page** — an image, a document, an archive. A
file lives either in the **global space** (shared by the whole wiki) or in the
**local space** of its page.

*In the code:* the table `file`, the methods `Wacko::save_file()`,
`Wacko::remove_file()`, `Wacko::load_file_links()`.

### Link tracking

The **table of the links** of the wiki: which page links to which page, which
file is used by which page. The table answers *backlinks*, *pagelinks* and
*filelinks*, and it is updated when a page is saved or renamed.

*In the code:* the tables `page_link` and `file_link`, the methods
`Wacko::write_link_table()` and `Wacko::update_link_table()`.

### Published cache

The **cache of the web server**: the HTML of a page that the server writes to
the disk so that the next visitor gets it without rendering it again. The core
invalidates it when the page changes and when the look of the wiki changes.

*In the code:* the class `Http`, the method
`Wacko::invalidate_published_cache()`.

### Feed

An **XML document** that the wiki writes for the readers: the changes, the
comments, the revisions, the site map.

*In the code:* the class `Feed` (`src/class/feed.php`).

---

## 7. The visitor and the settings

### Visitor

The person who reads the wiki. The visitor is either a **user** (logged in) or
a **guest**.

### User setting

The **row of the settings of a user** — the preferences that belong to the
visitor alone: the language, the theme, the width of the screen, the settings
of the sticky rails, the colour scheme.

The configuration of the wiki is the default of the guests and of the visitors
who never changed the setting; the row of the user is their own choice.

*In the code:* the table `user_setting`, the method
`Wacko::get_user_setting()`.

### Colour scheme

The **light or dark appearance** of the wiki: `auto` (the browser decides),
`light` or `dark`. The core owns it: the setting of the visitor when the
visitor has one, the setting of the wiki otherwise. The theme and the
administration panel both read it and write it into the attribute `data-theme`
of the document.

*In the code:* the method `Wacko::color_scheme()`, the configuration key
`color_scheme`, the column `user_setting.color_scheme`.

### Sticky rails

The **panels beside the content** of a page: the tree of the pages and the
table of contents. The mode of the rails is *automatic*, *outside* or
*inside*.

*In the code:* the actions `stickytree` and `stickytoc`, the stylesheet
`src/theme/default/css/sticky-rails.css`.

### Trail

The **list of the pages that a visitor has visited**. The trail is a list, not
a stack: the page that the visitor visits now is appended to it.

*In the code:* the methods `Wacko::set_user_trail()` and
`Wacko::get_user_trail()`.

---

## 8. The messages and the languages

### Message

A **text of the interface** — a button, a label, a sentence. The messages of a
language live in a **message set**.

*In the code:* the method `Wacko::_t()`.

### Message set

A **list of the messages of a language**. Some entries of a message set are
lists themselves (the licences, the categories of the menu, the names of the
languages); they are read with `Wacko::_t_set()`.

*In the code:* the method `Wacko::_t_set()`.

### Language scheme

The **header of a message set**: the name of the language in English, the
**endonym** (the name of the language in the language itself), the code of the
language, the direction of the writing and the locale.

*In the code:* the key `lang_scheme` of every message set of the wiki, the
method `Wacko::language_name()`.

### Endonym

The **name of a language in that language** — *Deutsch*, *Ελληνικά*, *日本語*.
The English name of a language is the name that everybody can read; the
endonym is the name that the visitor of the language recognises.

*In the code:* the key `endonym` of the message set of the wiki, the catalogue
of the endonyms in `src/setup/lang/installer.all.php`.

---

## 9. The development

### Message catalogue

The **set of the message sets of the wiki** — the file of the wiki
(`src/lang/wacko.<lang>.php`), the file of the administration panel
(`src/admin/lang/ap.<lang>.php`), the file of the browser
(`src/js/lang/wikiedit.<lang>.js`) and the two files of the installer
(`src/setup/lang/installer.<lang>.php` and `src/setup/lang/inserts.<lang>.php`).

There are five message sets per language.

### Pull action

A **function that the template calls while it is rendered** — the CSRF token
of a form, the address of a page, the message of the wiki in the language of
the visitor. The wiki registers its pull actions when it loads a template.

*In the code:* the method `Wacko::include_buffered()` registers `_t`, `db`,
`format_t`, `href` and `csrf`.

### Filter

A **transformation of a value** inside a template — `| e` escapes it for HTML,
`| upper` makes it upper case, `| number_format` formats it as a number.

*In the code:* the class `TemplatestFilters`.

### Seam

A **protected point of the code** that the tests can replace — the place where
the core sends the mail, the place where the answer of the server is written.
A seam is not a setting and not a configuration key: it is a method that the
core calls, so that a test can answer instead of it.

*In the code:* `Wacko::deliver_mail()`, the methods
`Http::ww_set_response_header()`.

---

## See also

* [`docs/translations.md`](translations.md) — the message sets, the functions
  that read them and the work of a new language.
* [`docs/templatest-documentation.md`](templatest-documentation.md) — the
  template engine that the templates of the wiki are written for.
* [`src/action/README.md`](../src/action/README.md) — the actions of the wiki.
* [`src/handler/README.md`](../src/handler/README.md) — the handlers of the
  pages.
* [`src/formatter/README.md`](../src/formatter/README.md) — the formatters of
  the text.
* [`src/theme/README.md`](../src/theme/README.md) — the themes of the wiki.
