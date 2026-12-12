# Templatest in WackoWiki: the Template Engine of the Wiki

> **This is the WackoWiki edition of the documentation of the engine.** The
> syntax, the semantics and the API are the ones of the engine
> [Templatest](https://github.com/WackoWiki/templatest); the examples and the
> explanations are the ones of WackoWiki: the templates of the wiki, the pull
> actions and the filters that the core registers, the rules that a template
> of the wiki has to follow.
>
> The neutral documentation of the engine — the one that describes the
> engine as a general purpose template engine, without the wiki around it —
> lives in the repository of the engine and is linked at the
> [end of this document](#the-original-documentation-of-the-engine).

## Table of Contents

1. [Introduction](#introduction)
2. [Architecture Overview](#architecture-overview)
3. [Core Concepts](#core-concepts)
4. [Template Syntax](#template-syntax)
5. [Patterns and Variables](#patterns-and-variables)
6. [Tag System](#tag-system)
7. [Filters and Processing](#filters-and-processing)
8. [Advanced Features](#advanced-features)
9. [Developer Guide](#developer-guide)
10. [Examples](#examples)

* [Performance Considerations](#performance-considerations)
* [Troubleshooting](#troubleshooting)
* [Summary](#summary)

### In detail

* Introduction
  * [Key Characteristics](#key-characteristics)
  * [The Templates of WackoWiki](#the-templates-of-wackowiki)
* Architecture Overview
  * [Class Hierarchy](#class-hierarchy)
  * [Processing Pipeline](#processing-pipeline)
  * [Glossary](#glossary)
* Core Concepts
  * [1. Patterns](#1-patterns)
  * [2. Variables](#2-variables)
  * [3. Subpatterns](#3-subpatterns)
  * [4. Pull Actions](#4-pull-actions)
* Template Syntax
  * [Quick Reference](#quick-reference)
  * [Tag Structure](#tag-structure)
  * [Quote Levels](#quote-levels)
  * [Comments](#comments)
  * [Directives (Outside Patterns)](#directives-outside-patterns)
  * [Text Rules](#text-rules)
* Patterns and Variables
  * [Pattern Definition](#pattern-definition)
  * [Variable Assignment](#variable-assignment)
  * [Block vs. Inline Usage](#block-vs-inline-usage)
  * [Nested Pattern Usage (Subpatterns)](#nested-pattern-usage-subpatterns)
  * [Context Navigation](#context-navigation)
* Tag System
  * [Tag Components](#tag-components)
  * [Primary Actions](#primary-actions)
  * [Pipe System](#pipe-system)
* Filters and Processing
  * [Filter Execution](#filter-execution)
  * [Built-in Filters](#built-in-filters)
  * [Escaping](#escaping)
  * [Custom Filters](#custom-filters)
* Advanced Features
  * [1. Static Optimization](#1-static-optimization)
  * [2. Auto-Indentation](#2-auto-indentation)
  * [3. Caching](#3-caching)
  * [4. Conditional Defaults](#4-conditional-defaults)
  * [5. Pattern Cloning](#5-pattern-cloning)
* Developer Guide
  * [How the Wiki Loads a Template](#how-the-wiki-loads-a-template)
  * [The Companion Template](#the-companion-template)
  * [Setting Data](#setting-data)
  * [The Pull Actions of the Wiki](#the-pull-actions-of-the-wiki)
  * [The Filters of the Wiki](#the-filters-of-the-wiki)
  * [Adding a Pull Action or a Filter of Your Own](#adding-a-pull-action-or-a-filter-of-your-own)
  * [Character Encoding](#character-encoding)
  * [Rendering](#rendering)
  * [Error Handling](#error-handling)
* [API Reference](#api-reference)
* Examples
  * [Example 1: The Header of a Page](#example-1-the-header-of-a-page)
  * [Example 2: A Form with the Token of the Wiki](#example-2-a-form-with-the-token-of-the-wiki)
  * [Example 3: A List with the Filters of the Wiki](#example-3-a-list-with-the-filters-of-the-wiki)
  * [Example 4: The Messages of the Wiki](#example-4-the-messages-of-the-wiki)
  * [Example 5: The Repeating Rows of a List](#example-5-the-repeating-rows-of-a-list)
  * [Example 6: The Includes and the Escaping](#example-6-the-includes-and-the-escaping)
* Performance Considerations
  * [Caching](#caching)
  * [Static Optimization](#static-optimization)
  * [Large Templates](#large-templates)
  * [Measured](#measured)
* Troubleshooting
  * [The Index of the Messages of the Engine](#the-index-of-the-messages-of-the-engine)
  * [Template Not Found](#template-not-found)
  * [No Main Template Found](#no-main-template-found)
  * [Invalid Tag](#invalid-tag)
  * [Unknown Filter](#unknown-filter)
  * [Too Deep Template Inclusion](#too-deep-template-inclusion)
  * [Pattern Redefinition](#pattern-redefinition)
  * [Variable Undeclared](#variable-undeclared)
  * [Nothing To Set](#nothing-to-set)
  * [Unknown Pull](#unknown-pull)
  * [The Template of an Action Is Not Found](#the-template-of-an-action-is-not-found)
  * [The Underscore in a Name](#the-underscore-in-a-name)
  * [The Token of the Form Is Missing](#the-token-of-the-form-is-missing)
  * [The Message of the Wiki Is Empty](#the-message-of-the-wiki-is-empty)
  * [The Text of the Page Is Not Escaped](#the-text-of-the-page-is-not-escaped)
* [Summary](#summary)
* [The Original Documentation of the Engine](#the-original-documentation-of-the-engine)

---

## Introduction

**Templatest** is the compiled template engine of WackoWiki. It combines:

- **Push-style architecture** with pull methods (for the CSRF token, the
  messages, the addresses of the pages)
- **Lazy evaluation** and topologically-ordered compilation
- **Incremental building** freed from traditional von Neumann applicative constraints
- **Efficient caching** with automatic cache invalidation

The engine prioritizes performance through compilation-time optimization while
maintaining flexibility for runtime customization.

### Key Characteristics

- **Compile-time focused**: Templates are parsed, compiled, and cached for optimal performance
- **Modular filter system**: Extensible filtering pipeline with escape handling
- **Static analysis**: Identifies and optimizes static content at compile time
- **Push/Pull duality**: Supports both data pushing (pull functions) and variable setting
- **Hierarchical processing**: Nested pattern support with automatic indentation
- **No escaping by default**: Values are inserted verbatim unless the template asks for
  escaping (`.escape` directive or `| escape` filter). The default escape mode is `raw`.

### The Templates of WackoWiki

A **template** of the wiki is a `.tpl` file that the engine compiles. It holds
the HTML of a part of the answer and the placeholders of the values that the
core pushes into it.

The templates of the wiki live in three families:

| Family | Directory | The template of |
|---|---|---|
| the actions | `src/action/template/<name>.tpl` | the action `src/action/<name>.php` |
| the handlers | `src/handler/page/template/<name>.tpl` | the handler `src/handler/page/<name>.php` |
| the theme | `src/theme/<theme>/appearance/template/<name>.tpl` | the fragment `src/theme/<theme>/appearance/<name>.php` |

A template is the **companion** of the file of the same name: when the core
includes `src/action/search.php`, it looks for `src/action/template/search.tpl`
and renders it. The companion is optional — a fragment without a companion
writes its HTML itself.

The rules that a template of the wiki has to follow:

- **The names are alphanumeric.** A pattern and a variable are `[a-z][a-z\d]*`.
  The underscore separates the segments of a path in the PHP API, it is not a
  part of a name.
- **The template holds no logic.** The core asks the database, the action asks
  the core, and the template lays the answer out. A template which needs a
  value that the core does not push asks for it in the PHP file beside it.
- **The values are escaped by the template, not by the core.** The default
  escape mode is `raw`: `[ ' title | e ' ]` for a text, `[ ' body | raw ' ]` for
  a fragment of HTML that the core has built itself.
- **The file uses the LF line ending.** A `\r` in the line of a pattern header
  makes the header unrecognized and the file has no main pattern.

The [glossary](glossary.md) of the wiki names the terms of the wiki (the page
tag, the cluster, the handler, the action); the [glossary of the
engine](#glossary) below names the terms of the template engine.

---

## Architecture Overview

### Class Hierarchy

`Templatest` is a standalone compiler and factory, it is not part of the inheritance
chain. The chain of the renderable classes is:

```
TemplatestEscaper           context aware escaping (html, js, css, url, attr)
    ↑
TemplatestFilters           the filter pipeline, the built-in filters
    ↑
TemplatestSetter            writes processed values into the chunks of a pattern
    ↑
TemplatestUser              public API and rendering
```

Two more classes are independent of that chain:

```
Templatest                  compiler and factory, all methods are static
Helper                      standalone utilities (paths, serialization, conversions)
```

### Processing Pipeline

```
Template File
     ↓
[Parsing]                 Templatest::parse_file()
     ↓
[Definition Extraction]   Templatest::inline_definitions()
     ↓
[Compilation]             Templatest::compile()
     ↓
[Setup Directives]        .escape and .patch are applied
     ↓
[Static Optimization]     Templatest::inline_static_subs()
     ↓
[Default Application]     Templatest::inline_defaults()
     ↓
[Caching]                 the compiled store is written as JSON into the cache directory
     ↓
[In-Memory Cache]         the compiled store is kept in a static array for the process
     ↓
TemplatestUser Instance (Ready for use)
```

The `Templatest::` methods of the pipeline are internal, they are not part of the
public API. The public methods of the compiler are `read()`, `compute_prefix()`,
`sanitize()` and `reset_state()`, they are listed in the
[API Reference](#api-reference).

The compiled store is an array with the keys `main`, `file`, `files`, `version`,
`setup` and `patterns`. The name of the main pattern is stored in `store['main']`,
the patterns themselves are stored by name in `store['patterns']`. A pattern holds
its `file`, `line`, `prefix`, `chunks` and, depending on its content, the lists
`var`, `sub` and `pull` as well as the flags `static`, `escape`, `sets` and `set`.

`Templatest::CODE_VERSION` is the version of that layout. A cache file whose version
does not match is discarded silently and rewritten.

### Glossary

The terms of the template engine which are used throughout this document:

| Term | Meaning |
|---|---|
| **tag** | A bracketed, quoted placeholder inside a pattern: `[ ' name ' ]`. |
| **variable** | A tag which names a value of the pattern, e.g. `[ ' name ' ]`. |
| **pull** | A tag whose first word ends with a colon, e.g. `[ ' csrf: ' ]`. The value is produced by a callback at render time. |
| **subpattern** | A tag which names another pattern of the file, e.g. `[ ' header ' ]`. |
| **pattern** | A named block of a template: `[ ==== name ==== ]`. The first pattern of the file which is read is the **main pattern**. |
| **store** | The compiled template: an array with the keys `main`, `file`, `files`, `version`, `setup` and `patterns`. It is the input of the renderer. |
| **chunk** | One piece of the text of a pattern. The static text and the placeholders of the tags alternate; the placeholders are empty strings until they are filled. |
| **prefix** | The number of characters of the common indentation of a pattern. It is used to indent the value of a block tag. |
| **slot** | The place of a tag in a pattern. Every tag has a slot, the slots are numbered in the order of the tags. |
| **instance** | A concrete copy of a pattern. A pattern is instantiated when the first value of it is set. |
| **commit** | The finalization of an instance: it is rendered and appended to the slot of its parent. A repeated setting of the same variable commits the instance and creates a new one. |
| **pipe** | The list of the filters of a tag: `[ ' name \| upper \| default "x" ' ]`. The output of a filter is the input of the next one. |
| **block tag** | A tag which is alone on its line. The value is indented like the tag and gets a trailing newline. |
| **inline tag** | A tag which is surrounded by text. The value is inserted as it is, its newlines are removed. |
| **static** | A pattern without variables and without pulls. It is rendered once at compile time and inlined into its parent. |
| **companion** | The template of the file of the same name, in the directory `template/` beside it. See [The Companion Template](#the-companion-template). |

The terms of the wiki itself — the page tag, the cluster, the handler, the
action — are named in the [glossary of the wiki](glossary.md).

---

## Core Concepts

### 1. Patterns

**Patterns** are named template blocks that serve as reusable components. They're the
fundamental building unit of Templatest.

```
[ ==== patternname ==== ]
    template content here
[ ==== otherpattern ==== ]
    other content
```

- **Main pattern**: The first pattern of a file. Its name is stored in `store['main']`,
  it is the pattern which is rendered by default. The first pattern of an *included*
  file is never the main pattern, only the first pattern of the file which is read.
- **Named patterns**: Can be called by name as subpatterns or variables
- **Anonymous patterns**: Temporary patterns with autogenerated names (when using `_` as
  name, see [Nested Pattern Usage](#nested-pattern-usage-subpatterns))

The name of a pattern must be alphanumeric and must start with a letter
(`[a-z][a-z\d]*`, case-insensitive). **An underscore is not allowed** in a pattern
name, `[ ==== my_pattern ==== ]` is not a pattern definition at all — it stays plain
text and the file has no main pattern.

The number of equal signs is free, `[ ==== name ==== ]`, `[ === name === ]` and
`[ == name == ]` are equivalent.

### 2. Variables

**Variables** are placeholders within patterns that receive data at runtime.

```
[ ==== mypattern ==== ]
Hello, [ ' name ' ]!
```

Variables are:
- Marked with quotes: `[ ' varname ' ]`
- Assigned data through the `set()` method
- Subject to filtering and escaping
- Can use dot notation for array access: `[ ' user.profile.name ' ]`

The name of a variable must be alphanumeric and must start with a letter, exactly
like the name of a pattern. **An underscore is not allowed** in a variable name
either: `[ ' item_text ' ]` is not a variable, it is an invalid tag and the template
cannot be compiled. Underscores separate the segments of a *path* in the PHP API,
they are not part of a name inside a template.

### 3. Subpatterns

**Subpatterns** are pattern references within other patterns, enabling composition.

```
[ ==== layout ==== ]
<div class="header">[ ' header ' ]</div>
<div class="content">[ ' content ' ]</div>

[ ==== header ==== ]
This is the header of the page
```

A tag which names an existing pattern calls that pattern. The call gets the name of
the first word of the tag, so `[ ' header ' ]` is the subpattern `header` of
`layout` and its variables are addressed with the path `header`:

```php
$tpl->set('header', ['title' => 'Welcome']);
```

A pattern call may also be given a name of its own, the second word of the tag is
the pattern which is called:

```
[ ==== main ==== ]
[ ' left column ' ][ ' right column ' ]

[ ==== column ==== ]
[ ' text ' ]
```

```php
$tpl->left_text  = 'left';
$tpl->right_text = 'right';
```

The path of a variable of a subpattern is the name of the subpattern and the name of
the variable, separated by an underscore: `left_text` is the variable `text` of the
subpattern `left`.

### 4. Pull Actions

**Pull functions** are runtime callbacks for dynamic content generation (CSRF tokens,
internationalization, etc.).

```
[ ==== form ==== ]
<form>
    [ ' csrf: ' ]
    [ ' form_fields: ' ]
</form>
```

Format: `[ ' actionname: args ' ]` — the first word of the tag ends with a colon,
the remaining words of the same pipe segment are the arguments of the call.

The name of a pull is matched by `\w+`, so it **may** contain an underscore —
`form_fields:` is a valid pull, in contrast to a variable or a pattern.

---

## Template Syntax

### Quick Reference

The whole syntax on one page:

```
[ ==== name ==== ]                     a pattern, the first one of the file is the main pattern
[ ' name ' ]                           a variable
[ ' name | filter arg ' ]              a variable with a filter pipe
[ ' name patternname ' ]               a call of another pattern, assigned to a variable
[ ' action: arg ' ]                    a pull action
[= name = ... =]                       an inline subpattern
[= name _ = ... =]                     an anonymous inline subpattern
```

```
.escape html                            the escape mode of all patterns
.escape js name                         overrides the escape mode of one pattern
.patch name var "value"                 a fixed value of a variable
.include path/to/file.tpl               another template file
```

The rules which are the most often violated:

* The delimiter of a tag is a **single quote**, one or more of them: `[ ' x ' ]`,
  `[ '' x '' ]` and `[ ''' x ''' ]` are the same tag. The number of the quotes has to
  be the same on both sides, otherwise the text stays literal.
* The name of a pattern and the name of a variable are alphanumeric and start with a
  letter: `[a-z][a-z\d]*`. **An underscore is not allowed** in either of them.
* The underscore separates the segments of a path in the PHP API, e.g. `user_name`.
* The first word of a tag decides what the tag is: a word which ends with a colon is
  a pull, a word which names a pattern of the file is a pattern call, everything else
  is a variable.

### Tag Structure

Tags use a quoted-content pattern with optional pipes:

```
[ ' name | filter1 arg1 | filter2 arg1 arg2 ' ]
```

### Quote Levels

The number of quotes in front of and behind the content has to be the same, but it
does **not** select the kind of the tag — the content does:

```
[ ' content ' ]     - one single quote (standard)
[ '' content '' ]   - two single quotes
[ ''' content ''' ] - three single quotes
```

The delimiter is always the **single quote** character, only the number of them is
free. All three address the same variable. A tag with a mismatched number of quotes
(`[ ' content '' ]`) is not a tag at all, it stays literal text. The same is true
for a tag which uses the double quote as the delimiter (`[ " content " ]`), it is
literal text as well.

### Comments

A whole line is a comment when it contains a comment marker behind the equal signs:

```
[ ==== // this is a comment ==== ]
[ ==== # this is also a comment ==== ]
```

Inside a tag, `#` or `//` starts a comment and everything from there on is ignored:

```
[ ' body | upper # shout it ' ]
```

### Directives (Outside Patterns)

Directives appear before any pattern definition, at the top of a file:

#### `.escape` - Set default escaping mode

```
.escape html              # Apply HTML escaping to all patterns
.escape js mypattern      # Apply JavaScript escaping only to mypattern
```

Valid modes:
- `raw` - No escaping (the default)
- `html` - HTML entity escaping
- `js` - JavaScript string escaping
- `css` - CSS escaping
- `url` - URL encoding
- `html_attr` or `attr` - HTML attribute escaping

A directive without a pattern name sets the mode of **all** patterns. A directive with
a pattern name only *overrides* the mode of that pattern, and only if the pattern has
a mode already — which is the case when a global `.escape` directive precedes it:

```
.escape html              # all patterns: html
.escape js mypattern      # mypattern: js, all other patterns: html
```

A `.escape js mypattern` on its own has no effect, because no pattern has a mode yet.

The mode of a pattern is applied to the values of its **variables** and to the
output of its **pulls**. The output of a subpattern is never escaped again — it is
inserted into the slot of the parent as it is. The variables and the pulls of the
subpattern itself are escaped with the mode of the subpattern.

#### `.patch` - Set default values

```
.patch mypattern varname defaultvalue
```

The value is a single word, quote it when it contains spaces:

```
.patch main title "Hello World"
```

A patched variable is filled at compile time. An explicit `set()` of the same
variable overwrites the patched value, and a patched value wins over the `default`
filter of the variable.

#### `.include` - Include external templates

```
.include path/to/template.tpl
```

The path is relative to the directory of the file which contains the directive. The
patterns of the included file are merged into the patterns of the including file.

Maximum inclusion depth: **4 levels** — a fifth level of nested includes fails with
`too deep template inclusion`. A circular include ends with the same error, the
engine does not detect it separately.

### Text Rules

**The line endings of the file.** The file is read line by line, the lines end with
`\n`. A `\r` in the body of a pattern is removed, but a `\r` in the line of a
pattern header makes the header unrecognized: a file with CRLF line endings has
**no main pattern** and cannot be compiled. Convert the template files to LF.

**The control characters.** `\r`, the vertical tab (`\x0B`) and the null byte (`\0`)
are removed from every line of a template and from every value which is rendered.

**The end of a pattern.** The trailing newlines of a pattern are not part of it: a
pattern whose text ends with an empty line does not render that empty line.

**The arguments of a filter.** An argument which contains a space has to be quoted.
A double quoted argument understands the C escape sequences (`\t`, `\n`, `\"`, …), a
single quoted argument understands only `\\` and `\'`. Because the tag itself is
delimited by single quotes, a single quoted argument terminates the tag — use double
quotes. A `|` inside a quoted argument is literal.

**The name of a variable.** The name is alphanumeric and starts with a letter, an
underscore makes the tag invalid. The underscore is the separator of the segments of
a path in the PHP API, e.g. `$tpl->set('user_name', …)` addresses the variable `name`
of the subpattern `user`.

**The dot notation.** The sugar splits the name of the tag at the **first** dot only,
the rest of the path is read by the `index` filter: `[ ' user.profile.name ' ]`
becomes `[ ' user | .profile.name ' ]`. The sugar applies to a variable only — when
the first word names a pattern of the file, the tag is a pattern call and the dot
becomes part of the name of the pattern.

**The `raw` filter.** `| raw` is the same as `| escape raw`: it switches the escaping
off for this value, even when the pattern has another escape mode.

**The `default` filter.** The default is written into the placeholder when the
template is compiled, but only when the filter has **exactly one** argument. With
more than one argument nothing is pre-filled and the filter behaves like a runtime
filter — and since `set()` ignores `null` and `false`, the default never takes
effect in that case.

**An unknown filter** leaves the value unchanged and triggers a warning.

**A filter which returns `null` or `false`** discards the value and **aborts the
rest of the pipe** — the filters behind it are not applied and the placeholder stays
as it is.

---

## Patterns and Variables

### Pattern Definition

Patterns are defined with equals signs, the number of the signs is cosmetic:

```
[ ==== main ==== ]              # Main pattern
[ === section === ]             # Section header (not used for separation)
[ == subsection == ]            # Subsection (flexible)
```

All are equivalent. The pattern name must:
- Start with a letter (a-z, A-Z)
- Contain only alphanumeric characters
- Be unique within the template file

A pattern which is defined twice **replaces** the former definition silently. Only an
inline subpattern which is defined twice with the same name is an error
(`attempt of redefining pattern`).

### Variable Assignment

Variables are declared and referenced with quotes:

```
Template Definition:
    [ ' username ' ]
    [ ' user.email ' ]
    [ ' status | default "pending" ' ]

PHP Usage:
    $tpl->set('username', 'John');
    $tpl->set('user', ['email' => 'john@example.com']);
    $tpl->set('status', null);  // ignored, the default of the filter is used
```

`false` and `null` are ignored by `set()`, a `true` value instantiates a subpattern
without assigning anything to it.

A pattern comes to life with the first value which is set, a template whose only
variable is set to `null` renders an empty string.

### Block vs. Inline Usage

Templatest automatically detects usage context:

**Block Usage** (tag alone on line with optional indentation):

```
<div class="content">
    [ ' message ' ]
</div>
```

Result: Automatic indentation applied

```html
<div class="content">
    Rendered content here
</div>
```

The indentation of the tag is the indentation which is applied to every line of the
value, and the value gets a trailing newline. A value which starts with a newline
produces an empty first line.

**Inline Usage** (tag within line content):

```
<p>Hello [ ' name ' ]!</p>
```

Result: No indentation, whitespace trimmed

```html
<p>Hello John!</p>
```

In an inline tag the newlines of the value are removed, a whitespace span which
contains a newline is replaced by a single space.

### Nested Pattern Usage (Subpatterns)

Reference patterns within patterns:

```
[ ==== main ==== ]
[ ' header ' ]
<p>[ ' content ' ]</p>

[ ==== header ==== ]
<h1>[ ' title ' ]</h1>
```

Usage:
```php
$page = Templatest::read('template.tpl');
$page->set('header', ['title' => 'Welcome']);  // Header pattern
$page->set('content', 'Page content');          // Page pattern var
```

A subpattern may also be defined inside a pattern:

```
[ ==== main ==== ]
<ul>
[= row _ =
	<li>[ ' title ' ]</li>
=]
</ul>
```

* The definition starts with `[= name =` or `[= name _ =` — the opening line has **no**
  closing bracket — and it is closed by a line which contains `=]`.
* Without the trailing underscore the definition becomes a pattern of its own, which is
  named `name` and is inserted at the place of the definition.
* With the trailing underscore the definition is anonymous, it is inserted as the
  subpattern `name` and is only reachable through that name.
* The body of the definition is indented by one tab, the indentation is removed again
  when the subpattern is rendered.

An opening line **with** a closing bracket, e.g. `[= name =]`, is a plain pattern
header, just like `[ === name === ]`.

```
[ ==== main ==== ]
[ ''' row ''' ]

[ ==== row ==== ]
<li>[ ' title ' ]</li>
```

### Context Navigation

For complex hierarchies, use context helpers:

```php
$tpl = Templatest::read('template.tpl');

$tpl->enter('user_');           // Enter user context
$tpl->name = 'John';            // Sets user_name
$tpl->profile = 'Developer';    // Sets user_profile
$tpl->leave();                  // Exit context

// Equivalent to:
$tpl->set('user_name', 'John');
$tpl->set('user_profile', 'Developer');
```

The context is a plain **prefix**, it is not separated by an underscore — the
underscore has to be part of the prefix (`enter('user_')`). The prefix is applied to
the magic property syntax (`__set()`, `__get()`), **not** to `set()`: a call of
`set('name', ...)` always addresses the top level of the pattern.

The template has to contain the matching subpattern, e.g. `[= user _ = ... =]`, the
path `user_name` addresses the variable `name` of the subpattern `user`.

`enter()` returns the depth of the context which has been left, `leave($to)` pops the
stack until that depth is reached.

---

## Tag System

### Tag Components

A complete tag has the structure:

```
[ ' name | filter1 args | filter2 args ' ]
```

### Primary Actions

The kinds are tried in exactly this order: a **pull** first, then a **pattern
call**, then a **variable**. A tag whose first word names an existing pattern calls
that pattern, even if the name would also be a valid variable name — and a tag whose
first word ends with a colon is always a pull, even if a pattern of that name
exists.

#### 1. Pull Action

```
[ ' action: arg1 arg2 ' ]
```

Registers a callback that will be invoked during rendering.

#### 2. Pattern Reference

```
[ ' patternname ' ]          # Call pattern with its own variables
[ ' varname patternname ' ]  # Assign pattern to variable
```

#### 3. Variable Reference

```
[ ' varname ' ]
[ ' varname | filter1 | filter2 ' ]
```

#### 4. Dot Notation (Sugar)

```
[ ' user.name ' ]  →  [ ' user | .name ' ]
```

Automatically converted to index filter application. The path may have several
segments, `[ ' user.profile.name ' ]` reads the key `name` of the key `profile` of
the array which was assigned to `user`. The sugar splits the name at the first dot
only, the rest of the path is read by the `index` filter. It applies to a variable
only — when the first word names a pattern of the file, the tag is a pattern call
and the dot becomes part of the name of the pattern.

### Pipe System

Pipes connect filters in sequence:

```
[ ' value | filter1 arg1 | filter2 arg2 | filter3 ' ]
```

Each filter's output becomes the next filter's input.

---

## Filters and Processing

### Filter Execution

Filters are applied in order during the `assign()` phase:

```
1. Input value
2. Apply filter1(value, arg1) → intermediate
3. Apply filter2(intermediate, arg2) → result
4. Apply filter3(result) → final
5. Apply default escaping (only if the last filter is not `escape` or `e`, the value is
   not the output of a subpattern and the escape mode of the pattern is not `raw`)
6. Return final value
```

A filter which returns `null` or `false` discards the value and aborts the rest of
the pipe — the filters behind it are not applied and the placeholder stays empty.

### Built-in Filters

The engine ships with 31 filters. In the tables below the value comes first and the
arguments of the filter follow — the same order as in the pipe of a tag and as in
the signature of the method. The examples are the measured output of the engine.

#### String Transformation

| Filter | Arguments | Behavior | Example |
|---|---|---|---|
| `lower` | – | lowercases the value | `lower("ÄBC")` → `äbc` |
| `upper` | – | uppercases the value | `upper("äbc")` → `ÄBC` |
| `trim` | `$character_mask` = `" \t\n\r\0\x0B"` | removes the characters of the mask from both ends | `trim("  x  ")` → `x` |
| `replace` | `$search, $replace, …` | replaces every pair of arguments, the pairs are applied in order | `replace("abc", "a", "1", "b", "2")` → `12c` |
| `regex` | `$re, $to, $limit = -1, $strict = false` | `preg_replace()` | `regex("abc", "/b/", "X")` → `aXc` |

`filter_regex()` returns `null` when the pattern does not match and `$strict` is
`true`, the value is discarded then and the rest of the pipe is not executed. A
broken pattern triggers a warning.

#### Formatting

| Filter | Arguments | Behavior | Example |
|---|---|---|---|
| `format` | `$fmt` | `sprintf($fmt, $value)` — the format string is the argument of the filter | `format("John", "%s")` → `John` |
| `date` | `$fmt` | `date($fmt, $value)`, the value is a unix timestamp | `date(1700000000, "Y-m-d")` → `2023-11-14` |
| `number` | `$decimals = 0, $dec_point = ",", $thousands_sep = "."` | `number_format()` | `number(1234.5678)` → `1.235` |
| `join` | `$glue = ""` | `implode()` of the value | `join(["a", "b"], "-")` → `a-b` |
| `stringify` | – | a readable representation of any value | `stringify(["a" => 1])` → `['a' => 1]` |

The value is a single argument of `sprintf()`, so the format string must not ask
for more than one placeholder — otherwise `sprintf()` raises an
`ArgumentCountError`.

#### HTML/Content

| Filter | Arguments | Behavior | Example |
|---|---|---|---|
| `nl2br` | – | wraps every paragraph in `<p>`, single newlines inside a paragraph become `<br>` | `nl2br("one\ntwo\n\nthree")` → `<p>one<br>\ntwo</p>\n\n<p>three</p>` |
| `spaceless` | – | collapses the whitespace between the HTML tags, `<pre>` and `<textarea>` are preserved | `spaceless("<div>\n  <p>x</p>\n</div>")` → `<div> <p>x</p> </div>` |
| `striptags` | `$allowable_tags = ""` | `strip_tags()` | `striptags("<b>x</b>", "<b>")` → `<b>x</b>` |
| `truncate` | `$limit, $ellipsis = "..."` | shortens the value at a word boundary | `truncate("The quick brown fox jumps", 10)` → `The quick...` |

#### Data Processing

| Filter | Arguments | Behavior | Example |
|---|---|---|---|
| `index` | `$path` | reads a nested value by a dotted path | `index(["a" => ["b" => "c"]], "a.b")` → `c` |
| `split` | `$delimiter, $limit = PHP_INT_MAX` | `explode()`, an empty delimiter splits the value into chunks of `$limit` characters | `split("a,b,c", ",")` → `["a", "b", "c"]` |
| `json_encode` | `…$options` | `json_encode()`, the options are the names of the `JSON_*` constants | `json_encode(["a" => 1], "pretty_print")` → `{\n    "a": 1\n}` |
| `json_decode` | – | `json_decode()` into an array | `json_decode("{\"a\":1}")` → `["a" => 1]` |
| `list` | `…$items` | picks the item at the index, the **last** item for an index out of range | `list(1, "a", "b", "c")` → `b` |
| `default` | `$default` | the default when the value is `null` or `false` | `default(null, "x")` → `x` |
| `void` | – | discards the value | `void("x")` → *(empty)* |

An unknown key of the path makes `index` return `null`, the value is discarded then.

#### URL/Encoding

| Filter | Arguments | Behavior | Example |
|---|---|---|---|
| `escape` (alias `e`) | `$mode = "html"` | escapes the value, the modes are listed below | `escape("<b>", "html")` → `&lt;b&gt;` |
| `url_encode` | – | `rawurlencode()`, an array becomes a query string | `url_encode("a b&c")` → `a%20b%26c` |

#### Utility

| Filter | Arguments | Behavior | Example |
|---|---|---|---|
| `check` | `$on` | the attributes of a checkbox | `check(1, 1)` → ` value="1" checked ` |
| `checkbox` | – | the `checked` attribute | `checkbox(1)` → ` checked ` |
| `select` | `$on` | the `selected` attribute | `select("a", "a")` → ` selected ` |
| `enclose` | `$pref = "", $post = ""` | surrounds the value | `enclose("x", "<", ">")` → `<x>` |
| `sp2nbsp` | – | replaces every second space of a run of spaces with `&nbsp;` | `sp2nbsp("a b  c")` → `a b&nbsp;c` |
| `dbg` | – | writes the value into the file `DEBUG` in the working directory and returns it unchanged | |
| `pre` | – | switches the automatic indentation off for the rest of the rendering | |

The attributes of `check`, `checkbox` and `select` contain a leading and a trailing
space, so that they can be written directly into a tag.

`filter_dbg()` writes the value into a file named `DEBUG` in the working directory
and returns the value unchanged. `filter_pre()` switches the automatic indentation
off — for the rest of the rendering, not only for its own value. The value of such
a tag is not indented and it gets no trailing newline.

### Escaping

#### Default Escaping

Values are escaped according to the escape mode of their pattern:

```
.escape html      # HTML escaping for all patterns
.escape js        # JavaScript escaping for all patterns
```

At runtime a value can be escaped explicitly:

```
[ ' body | escape html ' ]
```

The default mode is `raw`, nothing is escaped unless the template asks for it.

#### Escape Modes

| Mode | Behavior | Example |
|---|---|---|
| `html` | `htmlspecialchars()`, the entities of HTML5 | `escape("<b>", "html")` → `&lt;b&gt;` |
| `js` | escapes every character which is not alphanumeric with a hexadecimal escape | `escape("a\"b", "js")` → `a\x22b` |
| `css` | escapes every character with a hexadecimal escape | `escape("#id {", "css")` → `\23 id\20 \7B ` |
| `url` | `rawurlencode()` | `escape("a b", "url")` → `a%20b` |
| `html_attr`, `attr` | comprehensive HTML attribute safety | `escape("a b", "attr")` → `a&#x20;b` |
| `raw` | no escaping (use with caution) | `escape("<b>", "raw")` → `<b>` |

The mode `raw` is the default of the engine, the escaping happens only when the
template asks for it. An unknown mode triggers a warning and leaves the value
unchanged.

### Custom Filters

Register custom filter functions:

```php
$tpl = Templatest::read('template.tpl');

// Add a custom filter
$tpl->filter('customfilter', function($value, $arg1, $arg2) {
    // Process and return value
    return $value;
});
```

Now usable in templates:

```
[ ' myvar | customfilter arg1 arg2 ' ]
```

A filter which is not known triggers a warning and leaves the value unchanged.

---

## Advanced Features

### 1. Static Optimization

Templatest identifies static content at compile time and optimizes it:

```
Pattern with a static subpattern:
    [ ==== main ==== ]
    [ ' box ' ]
    [ ' footer ' ]

    [ ==== box ==== ]
    <div>[ ' content ' ]</div>

    [ ==== footer ==== ]
    <footer>© 2026</footer>   ← Static (no variables, no pulls)

Optimization:
    - the footer pattern is marked as static
    - it is inlined into the parent pattern during compilation
    - a pattern which has no variables and no pulls left becomes static itself
    - reduces rendering overhead
```

A static pattern is rendered as a single chunk, it is not walked at runtime.

### 2. Auto-Indentation

Block-level variables automatically inherit parent indentation:

```
Template:
    <ul>
        [ ' items ' ]
    </ul>

Setting:
    $tpl->set('items', "<li>Item 1</li>\n<li>Item 2</li>");

Result:
    <ul>
        <li>Item 1</li>
        <li>Item 2</li>
    </ul>
```

The indentation of the tag is applied to each line of the value, whitespace-only
lines become empty lines.

### 3. Caching

Templates are automatically cached for performance:

```php
// Cache operations
$tpl = Templatest::read('template.tpl', '/path/to/cache/dir');

// Cache features:
// - the compiled template is stored as JSON
// - automatically invalidated if the source or an included file changes
// - write-bit control: a cache file without write bits is neither read nor written
// - CODE_VERSION check prevents version mismatch
```

Cache file naming:
```
/path/to/template.tpl  →  @path@to@template.tpl (slashes converted to @)
```

The cache file is written with the permissions `0640`. A cache file which was written
by another version of the engine or whose content is damaged is discarded silently,
the template is compiled again and the file is rewritten.

The compiled template is also kept in memory for the lifetime of the process, a
second `read()` of the same file does not compile it again.

### 4. Conditional Defaults

The `default` filter with static assignment:

```
Template:
    [ ' status | default "pending" ' ]

Setting with null:
    $tpl->set('status', null);    // the default is used
    $tpl->set('status', false);   // the default is used
    $tpl->set('status', 'active'); // Uses "active"
```

The default is written into the placeholder when the template is compiled, so it is
already there when the pattern is rendered. `null` and `false` are ignored by
`set()`, the value of the placeholder stays the default.

### 5. Pattern Cloning

Access different patterns through magic methods:

```php
$main_tpl = Templatest::read('template.tpl');  // Main pattern
$header = $main_tpl->header();                  // Clone with header pattern
$footer = $main_tpl->footer();                  // Clone with footer pattern

// Each is independently renderable
$header->set('title', 'Welcome');
$footer->set('year', 2026);

echo $header;
echo $footer;
```

A clone shares the pulls and the user filters of the original template. The name of
an unknown pattern is an error (`instantiating unknown pattern`).

A clone of a pattern with variables renders an empty string until a value of it is
set, a clone of a static pattern is rendered at once.

---

## Developer Guide

### How the Wiki Loads a Template

The wiki never calls `Templatest::read()` itself: the core loads a fragment
together with its companion template through `Wacko::include_buffered()`.

```php
// src/class/wacko.php
$returned = include $__pathname;          // the fragment, in the scope of the engine
$output   = (string) $tpl;                // the companion template, rendered
```

The method does five things:

1. It builds the path of the fragment (`Ut::file_path()`), so that the
   fragment runs with the working directory of the wiki (`src/`).
2. It looks for the **companion template** (see below) and compiles it with
   `Templatest::read($__tpl, CACHE_TEMPLATE_DIR)`.
3. It registers the **pull actions** and the **filters** of the wiki on that
   template.
4. It includes the fragment in the scope of the engine (`$this` is the engine,
   `$tpl` is the template).
5. It returns the result: the rendered template, the string that the fragment
   returned, or the text that the fragment wrote.

A fragment of the wiki is therefore written like this:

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

// the values of the template are pushed into it
$tpl->title = $this->page['title'] ?? $this->tag;
```

The docblock is not decoration: the static analyser of the wiki reads it to
know which variables the fragment has in its scope. Every fragment of the
distribution declares its scope that way.

### The Companion Template

The companion of a fragment is the template of the same name in the directory
`template/` beside it:

| The fragment | Its companion |
|---|---|
| `src/action/search.php` | `src/action/template/search.tpl` |
| `src/handler/page/edit.php` | `src/handler/page/template/edit.tpl` |
| `src/theme/default/appearance/header.php` | `src/theme/default/appearance/template/header.tpl` |

The rule is a convention of the core, not a rule of the engine: the wiki
looks for the companion of every fragment that it includes. A fragment
without a companion is fine — it writes its HTML itself.

A companion may **not** write anything: the core warns when a fragment writes
something of its own *and* has a companion
(`templated <file> also produce echo-output`).

### Setting Data

```php
// a simple variable
$tpl->title = 'HomePage';

// a map for a subpattern
$tpl->user = ['name' => 'TestUser', 'email' => 'test@example.test'];

// a path with more than one segment
$tpl->set('user', 'name', 'TestUser');
$tpl->set(['user', 'email'], 'test@example.test');

// a pull of the wiki
$tpl->notice = Ut::perc_replace($this->_t('PageRestored'), $this->href('show'));
```

The magic property syntax and `set()` are the same. The segments of a path
are the names of the subpatterns and of the variable, the template has to
contain a matching subpattern, e.g. `[= user _ = ... =]`. A path segment is
never an underscore separated name, the underscore is the separator of the
segments.

Setting a variable which is already set commits the pattern and instantiates a
new one, this is how repeating rows are produced:

```php
$tpl->row_title = 'first';
$tpl->row_title = 'second';   // renders the row pattern twice
```

Two different variables of the same pattern belong to the same instance, only
the repeated setting of the *same* variable creates a new one.

### The Pull Actions of the Wiki

A **pull** is a function which the template calls while it is rendered. The
core registers five of them for every template of the wiki:

| Pull | What it answers | Example |
|---|---|---|
| `_t` | the message of the wiki in the language of the visitor | `[ ' _t: SaveButton ' ]` |
| `db` | a key of the configuration of the wiki | `[ ' db: site_name ' ]` |
| `format_t` | a message of the wiki with the markup of the wiki rendered | `[ ' format_t: PageRestored ' ]` |
| `href` | the address of a method of the page of the request | `[ ' href: edit ' ]` |
| `csrf` | the token of a form and the name of its action | `[ ' csrf: save ' ]` |

```php
// src/class/wacko.php — the registrations of the wiki
$tpl->pull('_t',      function ($block, $loc, $str)                       { return $this->_t($str); });
$tpl->pull('db',      function ($block, $loc, $str)                       { return $this->db[$str]; });
$tpl->pull('format_t',function ($block, $loc, $str)                       { return $this->format_t($str); });
$tpl->pull('href',    function ($block, $loc, $method = '', $param = '')  { return $this->href($method, '', $param); });
$tpl->pull('csrf',    function ($block, $loc, $action)                    { ... });
```

The `csrf` pull returns two hidden fields — the token and the name of the
action — and it tells the response layer that the answer must not be cached:
a page with a token in it is a page of a visitor.

### The Filters of the Wiki

A **filter** transforms a value inside the template. The core registers three
of them for every template of the wiki:

| Filter | What it does | Example |
|---|---|---|
| `_t` | reads the value as the name of a message | `[ ' page_title \| _t ' ]` |
| `hide_page` | turns the address of a page into a hidden field (for the forms of the method `GET`) | `[ ' url \| hide_page ' ]` |
| `number_format` | formats a number in the locale of the visitor | `[ ' size \| number_format 2 ' ]` |
| `time_format` | formats the time of the database in the locale of the visitor | `[ ' modified \| time_format ' ]` |

The filters of the engine (the built-in ones and the ones of the
[TemplatestFilters](https://github.com/WackoWiki/templatest) class) are
available as well — see [Built-in Filters](#built-in-filters).

### Adding a Pull Action or a Filter of Your Own

A pull or a filter of your own belongs to the fragment that needs it, not to
the core: the core does not know the state of an extension.

```php
// src/action/myaction.php
$tpl->pull('myvalue', function ($block, $loc, $name = '') {
	return $this->_t('SomeMessage') . ': ' . $name;
});

$tpl->filter('myfilter', function ($value, $suffix = '!') {
	return $value . $suffix;
});
```

```html
<!-- src/action/template/myaction.tpl -->
[ ' myvalue: "answer" ' ]
[ ' some_text | myfilter "?" ' ]
```

A pull which is not registered is a fatal error at render time
(`using unknown pull <id>`), a filter which is not registered is a warning
(`unknown filter <name>`) and the value stays empty.

### Character Encoding

```php
// Get current encoding
$encoding = $tpl->get_encoding();
```

The encoding of the engine is UTF-8, there is no setter for it. The escaper uses
`iconv` or `mbstring` for the conversion of non UTF-8 strings, one of them has to be
installed if such a string is escaped.

The wiki itself is UTF-8 everywhere: the body of a page, the messages and the
names of the files. The database holds UTF-8, the collation of the database
decides the order of the pages.

### Rendering

```php
// Direct rendering (uses __toString)
echo $tpl;

// Explicit render
echo (string) $tpl;

// Get as string
$html = $tpl->__toString();
```

A pattern comes to life when the first value is set, so a template which consists of
pull actions only renders an empty string until a variable of it is set.

### Error Handling

Two kinds of problems are reported:

* **Fatal problems** throw a `Templatest\Exception\RuntimeException` (it extends
  `\RuntimeException`, so existing catch blocks keep working):
  * `templatest: template file <file> not found in <file>`
  * `templatest: no main template found in <file>`
  * `templatest: too deep template inclusion in <file>`
  * `templatest: invalid tag '<tag>' at <file>:<line> in <file>`
  * `templatest: attempt of redefining pattern <name> at <file>:<line> in <file>`
  * `using unknown pull <id>: at <file>:<line>`
  * `instantiating unknown pattern <name> from file <file>`
* **Recoverable problems** trigger a warning of the category `E_USER_WARNING` and the
  rendering continues. The warnings of the filters and of the directives point at the
  template, the warnings of the API point at the caller:
  * `unknown filter <name> at <template>:<line>`
  * `invalid escape mode <mode> at <template>:<line>`
  * `invalid json_encode option <option> at <template>:<line>`
  * `regex <pattern> failed at <template>:<line>`
  * `unknown pattern <name> at <template>:<line>`
  * `unknown variable <name> at <template>:<line>`
  * `template set: \`<path>' variable undeclared at <caller>:<line>`
  * `template set: \`<path>' variable trailed by <args> at <caller>:<line>`
  * `value expected to be string, not <value> at <caller>:<line>`
  * `nothing to set in pattern <pattern> at <caller>:<line>`

The warnings do not contain the word "templatest", an error handler has to look at
the message itself. The engine suppresses some internal diagnostics with `@`, a
handler which is installed with `set_error_handler()` should respect
`error_reporting()` to skip them:

```php
// Configure error handler
set_error_handler(function($errno, $errstr) {
    if ($errno === E_USER_WARNING && (error_reporting() & $errno)) {
        // Handle template error
        error_log($errstr);
    }
});
```

The suite of the wiki treats a warning as a failure: `phpunit.xml.dist` sets
`failOnWarning`, so a template which triggers a warning breaks the build.

---

### API Reference

The public API of the engine. `Templatest` is a standalone compiler and factory,
the renderable classes form the chain `TemplatestEscaper` → `TemplatestFilters` →
`TemplatestSetter` → `TemplatestUser`. A `TemplatestUser` instance has therefore
every method of the three classes below it.

#### `Templatest` — compiler and factory

| Method | Description |
|---|---|
| `read(string $filename, ?string $cache_dir = null): TemplatestUser` | Compiles the file (or loads it from the cache) and returns an instance of the main pattern. |
| `compute_prefix(string $text): int` | The number of characters of the common indentation of the text. |
| `sanitize(string $line): string` | Removes `\r`, `\x0B` and `\0` from a line. |
| `reset_state(): void` | Drops the in-memory cache and every other static state. It is meant for the isolation of tests. |
| `CODE_VERSION` | The version of the layout of the compiled store, `9`. A cache file with another version is discarded. |

#### `TemplatestUser` — the public API of a template

| Method | Description |
|---|---|
| `set(mixed ...$args): void` | Sets the values, see [Setting Data](#setting-data). |
| `__set(string $name, mixed $value): void` | `$tpl->name = $value`, the name is prefixed with the context of `enter()`. |
| `__get(string $name): int` | The number of the instances of a path, e.g. `$tpl->row`. |
| `__invoke(mixed ...$args): void` | `$tpl('name', 'value')`, the same as `set()`. |
| `pull(string $id, callable $func): void` | Registers a pull handler. |
| `filter(string $id, callable $func): void` | Registers a user filter. |
| `set_filters(array $list): void` | Registers a list of user filters. |
| `get_filters(): array` | The filters which have been registered by the user. |
| `get_user_filters(): array` | The same as `get_filters()`. |
| `call_filter(string $name, mixed $value, array $args = []): mixed` | Applies a filter to a value. |
| `enter(string $base): int` | Enters a context, the prefix is prepended to every name of `__set()` and `__get()`. |
| `leave(?int $to = null): void` | Leaves the current context. |
| `__call(string $name, array $args): TemplatestUser` | Clones the template with the pattern of that name, e.g. `$tpl->header()`. |
| `__toString(): string` | Renders the template. |

#### `TemplatestSetter` — writes the values into the chunks

| Method | Description |
|---|---|
| `assign(array $tpl, array $sub, mixed $text, ?int $prefix0 = null, int\|bool $static = false): void` | Processes a value and writes it into the chunk of a tag. |
| `render(array $tpl, array $sub, mixed $text, ?int $prefix0 = null): ?string` | Processes a value the same way and returns it instead of writing it. |
| `patch(string $pat_name, string $var_name, string $value, string $loc): void` | Writes a fixed value into a variable of a pattern. |
| `ESCAPER` | The default escape mode, `raw`. |

#### `TemplatestFilters` — the filter pipeline

| Method | Description |
|---|---|
| `filter(string $id, callable $func): void` | Registers a user filter. |
| `set_filters(array $list): void` | Registers a list of user filters. |
| `get_filters(): array` | The filters which have been registered by the user. |
| `get_user_filters(): array` | The same as `get_filters()`. |
| `call_filter(string $name, mixed $value, array $args = []): mixed` | Applies a filter to a value, an unknown filter warns and returns the value unchanged. |

The built-in filters are the methods `filter_*` of the class, they are listed in
[Built-in Filters](#built-in-filters).

#### `TemplatestEscaper` — the escaping

| Method | Description |
|---|---|
| `get_encoding(): string` | The encoding of the engine, `utf-8`. |
| `escape_html(mixed $string): string` | Escapes for HTML. |
| `escape_html_attr(mixed $string): string` | Escapes for an HTML attribute. |
| `escape_js(mixed $string): string` | Escapes for a JavaScript string. |
| `escape_css(mixed $string): string` | Escapes for a CSS declaration. |
| `escape_url(mixed $string): string` | Escapes for an URL. |

#### `Helper` — the utilities

| Method | Description |
|---|---|
| `join_path(mixed ...$args): string\|false` | Joins the parts of a path. |
| `serialize_data(mixed $data, int $options = 0): string` | Serializes the compiled store as JSON. |
| `unserialize_data(string $text): mixed` | Reads a compiled store back. |
| `is_empty(mixed $val): bool` | Whether the value is empty. |
| `stringify(mixed $x, int $compact = 0, int $full = 1): string\|false` | A readable representation of a value. |
| `to_int(mixed $value): int` | Converts a value into an integer without a notice. |
| `to_float(mixed $value): float` | Converts a value into a float without a notice. |
| `to_text(mixed $value): string` | Converts a value into a string without a notice. |
| `qencode(string $name, string $value): string` | Encodes a key/value pair for a query string. |
| `random_token(int $length = 10, int $token_complexity = 2): string` | A random token. |
| `str_rand(int $min, int $max): int` | A random integer of a range. |
| `http64_encode(mixed $data): string` | Encodes data for a URL. |
| `dbg(mixed ...$args): void` | Writes the arguments into the file `DEBUG`. |
| `callee(string $class_filter): string` | The location of the caller, it is used for the warnings of the API. |

---

## Examples

The examples below are taken from the templates of the wiki. They show the
engine as it is used in WackoWiki: the pulls of the core, the filters of the
core, the escaping per value and the companion template.

### Example 1: The Header of a Page

The head of every page of the wiki is drawn by the theme. The template of the
theme holds the patterns of the head, the core pushes the values into it.

**Template File** (`src/theme/_common/_header.tpl`):
```
[ === HtmlHead === ]
<!DOCTYPE html>
<html
	dir="[ ' dir ' ]"
	lang="[ ' lang ' ]"
	data-theme="[ ' mode ' ]"
	[= user _ =
		data-zenmode="[ ' zenmode ' ]"
	=]
	>
<head>
	<meta charset="utf-8">
	<title>[ ' title | e ' ][ ' tag ' ][ ' method | enclose " (" ")" ' ] - [ ' db: site_name | e ' ]</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	[= norobots _ =
		<meta name="robots" content="noindex, nofollow">
	=]
	<link rel="stylesheet" href="[ ' db: theme_url ' ]css/default.css">
</head>
```

**PHP Code** (`src/theme/_common/_header.php`):
```php
$tpl->lang		= $this->page_lang;
$tpl->dir		= $this->get_direction($this->page_lang);

!Ut::is_empty($tpl->title = @$this->page['title']) || $tpl->tag = $this->add_spaces($this->tag);
$this->method == 'show' || $tpl->method = $this->method;

$tpl->norobots = (
		   $this->method != 'show'
		|| $this->db->noindex
		|| !$this->page
		|| !$this->page['latest']
		|| $this->page['noindex']);
```

**Output**:
```html
<!DOCTYPE html>
<html dir="ltr" lang="en" data-theme="auto">
<head>
	<meta charset="utf-8">
	<title>HomePage - WackoWiki</title>
	...
</head>
```

Three things are worth noticing:

* The **`db:` pull** reads a key of the configuration of the wiki
  (`site_name`, `theme_url`, `base_path`). The template does not know the
  configuration, it asks for the values it needs.
* The **`| e` filter** escapes the value for HTML. The wiki escapes every
  value which comes from the visitor; the `| e` filter is the counterpart of
  `Ut::html()` in PHP.
* The **conditional pattern** `[= user _ = … =]` is rendered only when the
  value `user` is set. The head of the page of a guest does not carry the
  attributes of the head of the page of a visitor.

### Example 2: A Form with the Token of the Wiki

Every form of the wiki carries the token of the form. The token is created by
the pull `csrf` while the template is rendered.

**Template File** (`src/handler/page/template/show.tpl`):
```
[= reedit _ =
	<form action="[ ' href ' ]" method="post" name="edit_revision">
		[ ' csrf: edit_revision ' ]
		<input type="hidden" name="previous" value="[ ' modified ' ]">
		<input type="hidden" name="id" value="[ ' pageid ' ]">
		<button type="submit" class="btn btn-primary">[ ' _t: ReEditOldRevision ' ]</button>
	</form>
=]
```

**PHP Code** (`src/class/wacko.php` — the pull of the core):
```php
$tpl->pull('csrf',
	function ($block, $loc, $action)
	{
		// do not cache pages with nonces!
		$this->http->no_cache(false);

		// we enforce a minimum value of 30 seconds
		$nonce = $this->sess->create_nonce($action, max(30, $this->db->form_token_time));

		return
			'<input type="hidden" name="_nonce" value="' . $nonce . '">' . "\n" .
			'<input type="hidden" name="_action" value="' . $action . '">' . "\n";
	});
```

**Output**:
```html
<form action="/HomePage/_edit" method="post" name="edit_revision">
	<input type="hidden" name="_nonce" value="a1b2c3d4e5">
	<input type="hidden" name="_action" value="edit_revision">
	<input type="hidden" name="previous" value="2026-12-12 10:15:00">
	<input type="hidden" name="id" value="2">
	<button type="submit" class="btn btn-primary">Re-edit old revision</button>
</form>
```

The pull returns HTML, so the tag which calls it must not be escaped: the
value of the pull is inserted as it is. The pull also tells the response layer
that the answer must not be cached — a page with a token in it belongs to a
visitor.

### Example 3: A List with the Filters of the Wiki

The list of the versions of a page is drawn with the filters of the core: the
time of the database is formatted in the locale of the visitor, the note of the
change is put into brackets.

**Template File** (`src/handler/page/template/show.tpl`):
```
[= r _ =
	<a href="[ ' href ' ]" [ ' class ' ]>
		<span><strong>[ ' version ' ]</strong></span>
		[ ' modified | time_format ' ]
		[ ' username ' ]
		[ ' editnote | enclose " [" "]" ' ]
	</a>
=]
```

**PHP Code** (`src/class/wacko.php` — the filters of the core):
```php
$tpl->filter('number_format',	function ($value, $decimal = 0)		{ return $this->number_format($value, $decimal); });
$tpl->filter('time_format',		function ($value)					{ return $this->sql_time_format($value); });
```

**Output**:
```html
<a href="/HomePage/_diff">
	<span><strong>3</strong></span>
	12-12-2026 10:15:00
	TestUser
	[ fixed the typo ]
</a>
```

The `time_format` filter reads the time of the database (UTC) and writes it
in the format of the language of the visitor. The `enclose` filter is a
filter of the engine: it puts the value between two strings.

### Example 4: The Messages of the Wiki

The texts of the interface are the messages of the wiki. A template reads a
message with the pull `_t` (the whole text is the message) or with the filter
`_t` (a value is the name of a message).

**Template File**:
```
<button type="submit" class="btn btn-primary">[ ' _t: SaveButton ' ]</button>
<span class="page-title">[ ' page_title | _t ' ]</span>
```

**PHP Code** (`src/class/wacko.php`):
```php
$tpl->pull('_t',	function ($block, $loc, $str)	{ return $this->_t($str); });
$tpl->filter('_t',	function ($str)				{ return $this->_t($str); });
```

**Output**:
```html
<button type="submit" class="btn btn-primary">Save</button>
<span class="page-title">HomePage</span>
```

A message with a placeholder is filled in PHP and pushed into the template as
a value:

```php
$tpl->notice = Ut::perc_replace($this->_t('PageRestored'), $this->href('show'));
```

```html
<div class="msg notice">[ ' notice ' ]</div>
```

The messages of the **system** — the log of the wiki, the notices of the
administration panel — are read with the constant `SYSTEM_LANG`:

```php
$engine->log(1, $engine->_t('LogAdminLogout', SYSTEM_LANG));
```

The whole subject of the translations is in
[`docs/translations.md`](translations.md).

### Example 5: The Repeating Rows of a List

A row which repeats itself is an inline subpattern with a variable. The
subpattern is committed and a new instance is created whenever the same
variable is set again.

**Template File**:
```
[ === main === ]
<ul>
[= row _ =
	<li>[ ' title ' ] — [ ' body ' ]</li>
=]
</ul>
```

**PHP Code**:
```php
$tpl->row_title = 'first';
$tpl->row_body  = 'the first body';
$tpl->row_title = 'second';
$tpl->row_body  = 'the second body';
```

**Output**:
```html
<ul>
<li>first — the first body</li>
<li>second — the second body</li>
</ul>
```

The number of the instances is available through the property of the path:

```php
echo $tpl->row;   // 2
```

The property is `0` before the first value is set. Two different variables of the
same pattern belong to the same instance, only the repeated setting of the *same*
variable creates a new one.

### Example 6: The Includes and the Escaping

The patterns of an included file are merged into the patterns of the including
file.

**Template File** (`src/handler/page/template/show.tpl`):
```
.include _files.tpl
.include _comments.tpl

[ === main === ]
	<article id="page-show">
		[ ' data | pre ' ]
	</article>
```

The included file holds the panel of the files and the panel of the comments
of the page; the patterns of it are the patterns of the including file.

**Template File** (`src/theme/default/appearance/template/header.tpl`):
```
.include ../../../_common/_header.tpl

[ === DefaultHead === ]
[ ''' h HtmlHead ''' ]
<body class="[ ' railsClass ' ]">
```

The path of the directive is relative to the directory of the file which
contains it. The theme of the distribution includes the head of the wiki,
which is shared by every theme (`src/theme/_common/_header.tpl`).

The wiki does not use the directive `.escape`: it escapes every value with
the filter `| e` (or with `| e attr` for an attribute). The default escape
mode of the engine is `raw`, a value which is not escaped is inserted as it
is — that is what a fragment of HTML which the core has built itself needs:

```html
<section id="section-content" class="page dbclick">
	[ ' data | pre ' ]
</section>
```

The body of the page is HTML which the core has rendered, it is inserted
as it is. The title of the page is a text of the visitor, it is escaped:

```html
<h1>[ ' title | e ' ]</h1>
```

---

## Performance Considerations

The facts below were measured on the corpus of the 105 templates of the WackoWiki
distribution with PHP 8.5 on a Linux workstation. They are not guarantees, they
describe the behavior of this version.

### Caching

- **Always enable caching** in production: `Templatest::read($path, $cache_dir)`
- Cache invalidation is automatic when the source files change
- Disable caching per-file: remove the write bits of the **cache file**, e.g.
  `chmod 0440 <cache_dir>/@path@to@template.tpl`
- The compiled store is kept in memory for the lifetime of the process, a second
  `read()` of the same file does not compile it again

### Static Optimization

The engine automatically optimizes:
- Static patterns are inlined
- Non-dynamic content is compiled into chunks
- Reduces runtime interpretation

### Large Templates

- Break templates into included files (max 4 levels)
- Use patterns for reusable components
- Profile with `filter_dbg` if needed

### Measured

| Measurement | Value |
|---|---|
| Rendering of a table with 10 000 rows | ~135 ms, linear in the number of the rows |
| Compiled store of the 105 WackoWiki templates | ~500 KiB as JSON |
| Compilation of the same corpus | ~2.9 % slower than the original engine |
| Rendering of the same corpus | ~3.5 % faster than the original engine |
| Peak memory of a rendering | unchanged by the optimizations of this version |

The rendering of the rows is linear: the value of a repeated variable is appended to
the chunk of its slot in place, the string is not copied again for every row.

---

## Troubleshooting

### The Index of the Messages of the Engine

| Message | Kind | Cause | Section |
|---|---|---|---|
| `templatest: template file <file> not found in <file>` | error | the file does not exist or is not readable | [Template Not Found](#template-not-found) |
| `templatest: no main template found in <file>` | error | the file has no valid pattern, the first one is the main pattern | [No Main Template Found](#no-main-template-found) |
| `templatest: too deep template inclusion in <file>` | error | more than 4 levels of nested includes | [Too Deep Template Inclusion](#too-deep-template-inclusion) |
| `templatest: invalid tag '<tag>' at <file>:<line> in <file>` | error | the name of the tag is neither a variable nor a pull | [Invalid Tag](#invalid-tag) |
| `templatest: attempt of redefining pattern <name> at <file>:<line> in <file>` | error | an inline subpattern is defined twice | [Pattern Redefinition](#pattern-redefinition) |
| `using unknown pull <id>: at <file>:<line>` | error | a pull of the template has no handler | [Unknown Pull](#unknown-pull) |
| `instantiating unknown pattern <name> from file <file>` | error | a clone of a pattern which does not exist | [Pattern Cloning](#5-pattern-cloning) |
| `unknown filter <name> at <file>:<line>` | warning | the filter is not registered | [Unknown Filter](#unknown-filter) |
| `invalid escape mode <mode> at <file>:<line>` | warning | the mode of the `escape` filter is unknown | [Escape Modes](#escape-modes) |
| `invalid json_encode option <option> at <file>:<line>` | warning | the option is not a `JSON_*` constant | [Data Processing](#data-processing) |
| `regex <pattern> failed at <file>:<line>` | warning | the pattern of the `regex` filter is broken | [String Transformation](#string-transformation) |
| `unknown pattern <name> at <file>:<line>` | warning | the `.patch` directive names a pattern which does not exist | [`.patch`](#patch---set-default-values) |
| `unknown variable <name> at <file>:<line>` | warning | the `.patch` directive names a variable which does not exist | [`.patch`](#patch---set-default-values) |
| `template set: \`<path>' variable undeclared at <file>:<line>` | warning | the path does not address a variable | [Variable Undeclared](#variable-undeclared) |
| `template set: \`<path>' variable trailed by <args> at <file>:<line>` | warning | the path has more segments than the variable has | [Setting Data](#setting-data) |
| `value expected to be string, not <value> at <file>:<line>` | warning | the value is an array or an object without `__toString()` | [Setting Data](#setting-data) |
| `nothing to set in pattern <pattern> at <file>:<line>` | warning | the pattern is static, it has no variables | [Nothing To Set](#nothing-to-set) |
| `templated <file> also produce echo-output` | warning | the fragment writes something of its own and has a companion template | [The Companion Template](#the-companion-template) |

The errors are thrown as a `Templatest\Exception\RuntimeException`, the warnings are
triggered with `E_USER_WARNING`.

### Template Not Found

```
Error: templatest: template file /path/to/template.tpl not found in /path/to/template.tpl
```

**Solution**: Verify file path and readable permissions

### No Main Template Found

```
Error: templatest: no main template found in /path/to/template.tpl
```

**Solution**: Define at least one pattern with `[ ==== name ==== ]`. The name of a
pattern must be alphanumeric, an underscore makes the line plain text.

### Invalid Tag

```
Error: templatest: invalid tag 'item_text' at /path/to/template.tpl:15 in /path/to/template.tpl
```

**Solution**: The name of a variable must be alphanumeric and must start with a
letter. Underscores are not allowed inside a template, they separate the segments of
a path in the PHP API.

### Unknown Filter

```
Warning: unknown filter myfilter at /path/to/template.tpl:15
```

**Solution**: Register filter with `$tpl->filter('myfilter', $callback)`

### Too Deep Template Inclusion

```
Error: templatest: too deep template inclusion in /path/to/template.tpl
```

**Solution**: Maximum inclusion depth is 4 levels. Reorganize template includes.

### Pattern Redefinition

```
Error: templatest: attempt of redefining pattern name at /path/to/template.tpl:10 in /path/to/template.tpl
```

**Solution**: The name of an inline subpattern must be unique within the file. A
pattern of the file which is defined twice is replaced silently, only an inline
subpattern is an error.

### Variable Undeclared

```
Warning: template set: `user' variable undeclared at /path/to/application.php:295
```

**Solution**: The path does not address a variable of the pattern. The path segments
are separated by an underscore, a variable of a subpattern is addressed with the name
of the subpattern as the first segment.

### Nothing To Set

```
Warning: nothing to set in pattern main at /path/to/application.php:295
```

**Solution**: The pattern is static, it has no variables at all. There is nothing to
set in it.

### Unknown Pull

```
Error: using unknown pull csrf: at /path/to/template.tpl:15
```

**Solution**: Register the pull function with `$tpl->pull('csrf', $callback)` before
the template is rendered. The core registers the pulls of the wiki for every
template that it loads.

### The Template of an Action Is Not Found

The companion of a fragment is the template of the same name in the directory
`template/` beside it. An action which writes its HTML itself has no
companion, and nothing is wrong. An action which pushes values into `$tpl`
and has no companion loses them: the values are never rendered.

**Solution**: Put the template into `src/action/template/<name>.tpl` beside
`src/action/<name>.php`. The name of the file has to be the name of the
fragment, exactly.

### The Underscore in a Name

The underscore is not a part of the name of a pattern and not a part of the
name of a variable: it is the separator of the segments of a path in the PHP
API.

```html
<!-- wrong: the tag is literal text -->
[ ' page_title ' ]

<!-- right -->
[ ' pagetitle ' ]
```

```php
// right: the underscore separates the segments of the path
$tpl->set('page', 'title', 'HomePage');
```

A template of the wiki which needs a name with two words uses a pattern for
the parts (`[= page _ = … =]`) and addresses the parts with the path.

### The Token of the Form Is Missing

A form of the wiki without the token of the form is not processed: the core
answers with the page of the error of the token. The token comes from the pull
`csrf`:

```html
<form action="[ ' href ' ]" method="post">
	[ ' csrf: save ' ]
	...
</form>
```

**Solution**: Check that the form calls the pull `csrf` with the name of the
action, and that the name of the action is the one that the handler of the
request expects.

### The Message of the Wiki Is Empty

`_t()` answers with an empty string when the wiki knows no message of that
name. The reason is nearly always a typo in the name of the message, or a
message which was not added to the message set of the language.

**Solution**: Check the name of the message against `src/lang/wacko.en.php`.
The name of a message is the contract between the code and the catalogue: a
message which is renamed in the English file has to be renamed in every
language file in the same commit.

### The Text of the Page Is Not Escaped

The default escape mode of the engine is `raw`: a value which is not escaped
is inserted as it is. A value which comes from the visitor has to be escaped.

**Solution**: Use the filter `| e` for a text and `| e attr` for an attribute.
The body of the page (`[ ' data | pre ' ]`) is HTML which the core has
rendered — it is inserted as it is on purpose.

---

## Summary

Templatest is the compiled template engine of WackoWiki. The rules below are the
ones which are violated the most often — they are the reason for most of the
questions about the engine.

1. **Names are alphanumeric.** A pattern and a variable are `[a-z][a-z\d]*`. An
   underscore is not allowed in either of them, `h1_text` is an invalid tag and
   `simple_header` is not a pattern. The underscore separates the segments of a
   path in the PHP API, e.g. `$tpl->set('user_name', …)`.
2. **The quotes have to match.** The delimiter of a tag is the single quote, one or
   more of them. A tag with a mismatched number of quotes and a tag which uses the
   double quote as the delimiter stay literal text.
3. **The default escape mode is `raw`.** Nothing is escaped unless the template asks
   for it: `.escape html` for a pattern or `| escape html` for a value. The wiki
   escapes per value instead: `| e` for a text, `| e attr` for an attribute.
4. **A pattern comes to life with the first value which is set.** A template which
   consists of pull actions only renders an empty string until a variable of it is
   set.
5. **A repeated setting of the same variable creates a new instance.** This is the
   mechanism of the repeating rows. Two different variables of the same pattern
   belong to the same instance.
6. **The first word of a tag decides what the tag is.** A word which ends with a
   colon is a pull, a word which names a pattern of the file is a pattern call,
   everything else is a variable.
7. **A filter which returns `null` or `false` aborts the pipe.** The filters behind
   it are not applied and the placeholder stays empty.
8. **The maximum depth of the nested includes is 4.** A fifth level fails with
   `too deep template inclusion`.
9. **A map at the top level is not supported by `set()`.** The map has to be the
   value of a path: `$tpl->set('user', ['name' => 'John'])`.
10. **The template files have to use the LF line ending.** A `\r` in the line of a
    pattern header makes the header unrecognized and the file has no main pattern.
11. **The companion of a fragment is the template of the same name** in the
    directory `template/` beside it. A fragment which pushes values into `$tpl`
    needs one, a fragment which writes its HTML itself needs none.
12. **A fragment and its companion do not both write.** The core warns when a
    fragment writes something of its own and has a companion template.

---

## The Original Documentation of the Engine

This document is the WackoWiki edition of the documentation of the engine. The
neutral document — the one that describes the engine as a general purpose
template engine, with examples that do not belong to a wiki — lives in the
repository of the engine:

* **[Templatest — Technical Documentation](https://github.com/WackoWiki/templatest/blob/main/docs/TEMPLATEST_DOCUMENTATION.md)**
  — the original document, the reference of the engine itself.
* **[Templatest — README](https://github.com/WackoWiki/templatest/blob/main/README.md)**
  — the quick reference: the syntax, the directives, the API.
* **[Templatest on Packagist](https://packagist.org/packages/wackowiki/templatest)**
  — the package and its releases.

The two documents describe the same engine and the same syntax. This one
describes the engine **inside WackoWiki**: the templates of the wiki, the pull
actions and the filters which the core registers, the rules which a template
of the wiki has to follow.

The other documents of the wiki:

* [`docs/glossary.md`](glossary.md) — the terms of the wiki (the page tag, the
  cluster, the handler, the action, the theme).
* [`docs/translations.md`](translations.md) — the message sets, the pulls of the
  messages, the work of a new language.
