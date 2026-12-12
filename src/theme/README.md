# The Themes of WackoWiki

A **theme** is the appearance of the wiki: the HTML of the page, the
stylesheets, the icons and the messages of the menu.

A theme does not contain the logic of the wiki: it lays out what the core
gives it.

The vocabulary of the wiki is in the [glossary](../../docs/glossary.md).

---

## What is in here

| Path | What it is |
|---|---|
| `src/theme/_common/` | the parts which every theme shares: the head of the document, the stylesheet of the X11 colors, the style sheet of the site map |
| `src/theme/default/` | the theme of the distribution |
| `src/theme/<name>/appearance/` | the fragments of the theme |
| `src/theme/<name>/appearance/template/` | the templates of the fragments (their *companions*) |
| `src/theme/<name>/css/` | the stylesheets of the theme |
| `src/theme/<name>/icon/` | the icons of the theme (`light/`, `dark/`, the favicon) |
| `src/theme/<name>/lang/` | the messages of the theme (`theme.<lang>.php`, `theme.all.php`) |

The folders of the theme `default`:

| Path | What it is |
|---|---|
| `appearance/header.php`, `footer.php` | the head and the foot of a page |
| `appearance/headerprint.php`, `footerprint.php` | the head and the foot of the print view |
| `appearance/headerwordprocessor.php`, `footerwordprocessor.php` | the head and the foot of the export for a word processor |
| `appearance/template/header.tpl`, `footer.tpl`, … | the templates of the fragments |
| `css/default.css` | the styles of the elements of the wiki |
| `css/wacko.css` | the styles of the markup of the wiki |
| `css/sticky-rails.css`, `css/sticky-toc.css` | the panels beside the content |
| `css/print.css`, `css/diff.css`, `css/wikiedit.css`, `css/wordprocessor.css` | the styles of the special views |
| `icon/light/`, `icon/dark/` | the icons of the light and of the dark scheme |
| `lang/theme.en.php` | the messages of the menu of the theme |
| `README.md` | the documentation of the theme |

---

## How it works

### The choice of the theme

The configuration key `theme` names the theme of the wiki. The key
`allow_themes` limits the themes which the visitor may choose, the key
`allow_themes_per_page` lets the visitor choose the theme for one page.

A directory is a theme when it holds `appearance/header.php`:

```php
// src/class/wacko.php
foreach (Ut::file_glob(THEME_DIR, '*/appearance/header.php') as $file)
{
	$theme	= substr($file, strlen(THEME_DIR) + 1);
	...
}
```

The core reads the theme of the request and writes its address into the
configuration (`theme_url`), so that the templates and the stylesheets know
where they live.

### The fragments of a theme

The core asks the theme for the head and for the foot of the answer:

```php
// src/class/wacko.php
function theme_template(string $section, string $mod = ''): string
{
	$theme_path		= Ut::file_path(THEME_DIR, $this->db->theme, 'appearance');
	$error			= $this->_t('ThemeCorrupt') . ': ' . $this->db->theme;

	return $this->include_buffered($section . $mod . '.php', $error, '', $theme_path) ?: '';
}
```

The **mode** of the page decides which file is read:

| The mode | The files |
|---|---|
| the ordinary page | `appearance/header.php`, `appearance/footer.php` |
| the print view (`/HomePage/_print`) | `appearance/headerprint.php`, `appearance/footerprint.php` |
| the export for a word processor | `appearance/headerwordprocessor.php`, `appearance/footerwordprocessor.php` |

The answer of a page is the head, the body of the handler and the foot:

```php
// src/class/wacko.php
$header = $this->theme_template('header', $mode);
$footer = $this->theme_template('footer', $mode);

echo $header;
echo $data;
echo $footer;
```

### The template of a fragment

The **companion** of a fragment is the template of the same name in the
directory `template/` beside it:

| The fragment | Its template |
|---|---|
| `src/theme/default/appearance/header.php` | `src/theme/default/appearance/template/header.tpl` |

The template holds the HTML and the placeholders of the values which the
fragment pushes into it:

```
[ === DefaultHead === ]
[ ''' h HtmlHead ''' ]
<body class="[ ' railsClass ' ]">
```

The templates of the wiki are written for the engine
[Templatest](../../docs/templatest-documentation.md).

### The shared parts

`src/theme/_common/` holds the parts which every theme shares:

| File | What it is |
|---|---|
| `_header.php` | the head of the document: the charset, the title, the description, the stylesheets |
| `_header.tpl` | the template of the head of the document |
| `x11colors.css` | the colors of the X11 names (the syntax `!!(color)text!!`) |
| `sitemap.xsl` | the style sheet of the site map |

The theme of the distribution includes the head of the wiki:

```
.include ../../../_common/_header.tpl
```

### The messages of a theme

A theme has its own message set: `src/theme/<theme>/lang/theme.<lang>.php`
holds the array `$theme_translation` — the names of the entries of the menu of
the theme:

```php
<?php
$theme_translation = [
	'Eureka' => 'Εύρηκα',
];
```

The file `lang/theme.all.php` holds the messages which every language shares
**and** it may override the configuration of the wiki:

```php
<?php
// theme options ==============
$this->db->custom_menus				= 0;
$this->db->footer_inside			= 0;
$this->db->site_desc				= 'New Theme for WackoWiki';
// ============================

$theme_translation = [
	'EditIcon' => '...',
];
```

The file is read in the scope of the engine, so `$this->db->…` is the
configuration of the wiki. The theme of the distribution has no
`theme.all.php` — the file is optional.

### The colour scheme

The core owns the colour scheme of the wiki: `Wacko::color_scheme()` answers
with `auto`, `light` or `dark` — the setting of the visitor when the visitor
has one, the setting of the wiki otherwise. The theme writes it into the
attribute `data-theme` of the element of the document:

```
<html data-theme="[ ' mode ' ]">
```

The stylesheets of the theme speak of the scheme in two faces: the rules of the
attribute `data-theme` (the visitor who has chosen a scheme) and the rules of
the query `prefers-color-scheme` (the visitor who has chosen the automatic
mode). Every rule of the query needs a twin in the attribute.

---

## Writing a theme of your own

### 1. The folder

Copy the theme of the distribution and change the name of the folder, so that
an update of the wiki does not overwrite the changes:

```sh
cp -r src/theme/default src/theme/mytheme
```

### 2. The head of the document

The file `src/theme/mytheme/appearance/header.php` is what makes the folder a
theme. It is the head of the document and it includes the head of the wiki:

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

$tpl->theme_color	= $this->db->theme_color;
$tpl->my_style		= 'my own style';
```

The template beside it lays the head out:

```
[ === DefaultHead === ]
[ ''' h HtmlHead ''' ]
<body class="[ ' railsClass ' ]">
	<div id="my-style">[ ' my_style ' ]</div>
```

### 3. The styles and the icons

Put the stylesheets into `src/theme/mytheme/css/` and the icons into
`src/theme/mytheme/icon/`. The icons have a light and a dark variant: the
stylesheet of the theme asks for the one which belongs to the scheme of the
visitor.

```css
/* src/theme/mytheme/css/default.css */
.ico-search::before {
	content: url('./../icon/light/search.svg') " ";
}

[data-theme="dark"] .ico-search::before {
	content: url('./../icon/dark/search.svg') " ";
}
```

### 4. The choice of the theme

Set the theme in the configuration of the wiki:

```php
// src/config/config_defaults.php
'theme' => 'mytheme',
```

or let the visitor choose it:

```php
'allow_themes'			=> 'default,mytheme',
'allow_themes_per_page'	=> 1,
```

The administrator changes the theme in the panel of the administration (the
module `config_appearance`).

---

## Conventions

* **The tabs indent the code, the braces stand alone** (Allman).
* **The names of the functions, of the variables and of the objects are
  `snake_case`.**
* **A theme holds no logic.** The core asks the database, the action asks the
  core, and the theme lays the answer out.
* **A fragment and its companion do not both write.**
* **The stylesheets of the theme do not load the stylesheets of the
  administration panel** — the panel has its own palette (`--ap-*`).

---

## See also

* [`docs/glossary.md`](../../docs/glossary.md) — the terms of the wiki.
* [`docs/templatest-documentation.md`](../../docs/templatest-documentation.md)
  — the engine of the templates of the wiki.
* [`src/theme/default/README.md`](default/README.md) — the documentation of
  the theme of the distribution.
* The user documentation of the wiki: <https://wackowiki.org/doc/Doc/English/Themes>
