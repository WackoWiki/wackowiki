# WackoWiki Formatting Workflow

## Overview

The WackoWiki text formatting system is a multi-stage pipeline that transforms raw wiki markup into rendered HTML. Understanding the order and purpose of each stage is critical to properly extending or debugging the formatter.

The complete workflow consists of **5 primary stages**. Syntax highlighting is
invoked for code containers while the Wacko stage protects them; it is not a
separate pass over the completed document.

```
User Input
    ↓
[1] PRE_WACKO - Macro Resolution
    ↓
[2] WACKO FORMATTER - Wiki Markup Parsing (including code highlighters)
    ↓
[3] TYPOGRAFICA - Typography Enhancement
    ↓
[4] PARAGRAFICA - Paragraph Structuring
    ↓
[5] POST_WACKO - Link & Action Resolution
    ↓
Final HTML Output
```

The formatter classes run without the wiki - they take host contracts (and an
explicit base path for typography) instead of the engine, and a standalone gate
runs the parser against a shared corpus of Wacko markup with `Wacko` unloaded.
The package boundary, the host contracts and the corpus are documented in
[formatter-package.md](formatter-package.md).

---

## Stage 1: Pre-Wacko (Macro Resolution)

**File:** `src/formatter/pre_wacko.php`  
**Class:** `src/formatter/class/pre_wacko.php` → `PreFormatter`

### Purpose
The Pre-Wacko stage processes user-defined macros and preserves special formatting markers before the main wiki parsing begins. This stage acts as a preprocessing layer that resolves temporal and user-specific macros.

### Input
Raw text containing wiki markup with embedded macros, formatter markers, and escaped text.

### Output
Text with macros expanded, but formatter markers and escaped text preserved for later stages.

### Processing Details

The `PreFormatter` class uses regex patterns to identify and process four types of constructs:

#### 1. **Formatter Text Preservation** (`` ` ` ... ` ` ``)
- Backtick-enclosed text (`` `code` ``) is preserved but remains wrapped
- These sections bypass most transformations in later stages
- Example: `` `some code` `` → `` `some code` `` (unchanged)

#### 2. **Formatter Text Preservation** (`%%...%%`)
- Percent-enclosed text is preserved but remains wrapped
- Used for literal text that shouldn't be processed
- Example: `%%literal text%%` → `%%literal text%%` (unchanged)

#### 3. **Escaped Text** (`""...""`)
- Double-quote-enclosed text is preserved from markup parsing
- Allows users to include wiki syntax literally
- Example: `""((link))""` → `""((link))""` (treated as literal)

#### 4. **User Macros** (Special `::`sequences)
- `::::::` → Expands to `((user:username username)):`
- `::::: ` → Expands to `((user:username username))`
- `::@::` → Expands to `((user:username username)) YYYY-MM-DD HH:MM:SS`
- `::+::` → Expands to current date/time in configured format

### Workflow

```php
// 1. Instantiate PreFormatter with the formatter host
$parser = new PreFormatter(new WackoFormatterHost($this));

// 2. Apply regex to find all macro/marker patterns
$text = preg_replace_callback($parser->PRE_REGEX, [&$parser, 'precallback'], $text);

// 3. precallback() processes each match:
//    - Identifies the type of construct (formatter, escaped, macro)
//    - Expands macros or preserves markers
//    - Returns the processed construct
```

### Key Points
- **Non-destructive:** Original markers remain to guide subsequent stages
- **Context-aware:** Can access user information and system configuration
- **Regex-based:** Single-pass processing with callback evaluation
- **Ordering:** Must run FIRST to establish preserved sections before wiki markup parsing

---

## Stage 2: Wacko Formatter (Wiki Markup Parsing)

**File:** `src/formatter/wiki.php`  
**Class:** `src/formatter/class/wackoformatter.php` → `WackoFormatter`

### Purpose
The main formatting engine that parses WackoWiki markup syntax and converts it to intermediate HTML. This stage handles:
- Wiki syntax (bold, italic, headers, etc.)
- Links and references
- Lists and indentation
- Tables
- Code blocks and special blocks

### Input
Text from Pre-Wacko stage (with macros expanded and markers preserved).

### Output
Intermediate HTML with:
- Processed wiki markup converted to HTML tags
- Links wrapped in `<!--link:begin-->...<!--link:end-->` markers for later processing
- Actions wrapped in `<!--action:begin-->...<!--action:end-->` markers
- Formatter markers (`<!--markup:1:...-->`) inserted for later stages
- Typography-safe markers (`<!--notypo-->...<!--/notypo-->`) protecting code sections

### Processing Details

The `WackoFormatter` class is the most complex component. It:

1. **Recognizes tokens with regular expressions** and callback dispatch
2. **Builds intermediate HTML and marker regions**, not a document AST
3. **Maintains explicit rendering state** for lists, tables, quotations and footnotes
4. **Handles nesting** of elements (lists within lists, emphasis within links, etc.)
5. **Preserves marked sections** (formatter text, escaped text, code blocks)

### Key Features

- **Smart link handling:** Links are not immediately converted; they're wrapped in markers for Post-Wacko stage
- **Action processing:** Wiki actions (like `{{include}}`, `{{toc}}`, etc.) are also marked for Post-Wacko
- **Nested formatting:** Properly handles bold within italics, lists within tables, etc.
- **Context preservation:** Maintains state about what's inside code blocks, quotes, etc.

### Example Transformations

```
**bold** → <strong>bold</strong>
//italic// → <em>italic</em>
== Header == → <h1>Header</h1>
[[link]] → <!--link:begin-->link==link<!--link:end-->
{{action}} → <!--action:begin-->action<!--action:end-->
```

### Workflow

```php
// In wiki.php
$text = $this->format($text, 'wacko');

// This calls WackoFormatter which:
// 1. Parses entire wiki markup into HTML
// 2. Wraps links and actions in special markers
// 3. Preserves typography-sensitive sections
// 4. Returns intermediate HTML ready for next stage
```

### Key Points
- **Central to the system:** Most of the formatting logic resides here
- **Marker-based approach:** Uses HTML comments to mark regions for later processing
- **Stateful:** Maintains parsing context as it traverses the document
- **Extensible:** Custom wiki syntax can be added by extending the formatter

---

## Stage 3: Typografica (Typography Enhancement)

**File:** `src/formatter/class/typografica.php`  
**Class:** `Typografica`

### Purpose
Enhance typography and readability of text within HTML. This stage processes already-parsed HTML to apply language-specific typography rules and improve spacing/punctuation.

### Input
Intermediate HTML from WackoFormatter stage.

### Output
HTML with typography improvements applied:
- Smart quotes (language-specific)
- Proper dashes (em-dash, en-dash, hyphen)
- Non-breaking spaces between short words and prepositions
- Special characters (©, ®, ™, etc.)
- Phone number formatting with no-break wrapping

### Processing Details

The `Typografica::correct()` method applies 10 transformation phases:

#### Phase -2: Preserve Ignored Regions
- Identifies `<!--notypo-->...<!--/notypo-->` regions
- Replaces them with temporary markers
- Stores original content for later restoration
- Purpose: Prevents typography rules from affecting code/literal text

#### Phase -1: HTML Tag Stripping (Optional)
- If `settings['html']` enabled, escapes `&` to `&amp;`
- Allows safer text processing

#### Phase 0: HTML Tag Preservation
- Removes all HTML tags and stores them temporarily
- Replaces with marker `{:typo:markup:1:}`
- Purpose: Prevents typography rules from breaking tag syntax
- Handles complex cases: nested tags, attributes with `>`, wiki markers

#### Phase 1: Spacing Corrections
- Moves commas before spaces: ` ,` → `,`
- Moves punctuation before spaces: ` .?!` → `.?!`
- Language: Supports Unicode letter classes (`\p{L}`)

#### Phase 2: Special Character Replacements
Depending on settings:

| Pattern | Replacement | Code Point |
|---------|-------------|-----------|
| `"` (inches) | `"` | U+0022 |
| `'` (apostrophe) | `'` | U+2019 (configurable) |
| `"..."` (English) | `"..."` | U+201C/U+201D |
| `"..."` (angle) | `«...»` | U+00AB/U+00BB |
| ` - ` (en-dash) | ` – ` | U+2013 |
| ` -- ` (em-dash) | ` — ` | U+2014 |
| `(c)` | `©` | U+00A9 |
| `(r)` | `®` | U+00AE |
| `(tm)` | `™` | U+2122 |
| `(p)` | `§` | U+00A7 |
| `+-` | `±` | U+00B1 |
| `^C` / `^F` / `^K` | `°C` / `°F` / `°K` | U+00B0 |

#### Phase 3: Short Word Spacing
- Applies non-breaking spaces (`\u{00A0}` NBSP) between:
  - Short words (1-3 characters) and following words
  - Prepositions and following words (language-specific)
- Prevents orphaned prepositions at line breaks
- Supports Russian abbreviations: `рис.`, `табл.`, `см.`, `им.`, `ул.`, `пер.`, `кв.`, `офис`, `оф.`, `г.`

#### Phase 4: Hyphenated Word Wrapping
- Wraps hyphenated words: `word-word-word` → `<nobr>word-word-word</nobr>`
- Prevents line breaks within compound words
- Later converted to `<span class="nobr">` (unless `de_nobr` disabled)

#### Phase 5: Macro Processing
- Replaces `[--]` with spacer image (single indent)
- Replaces `[---]` with spacer image (double indent)

#### Phase ∞: Tag Restoration
- Restores preserved HTML tags from Phase 0

#### Phase ∞+1: Ignored Region Restoration
- Restores original content from ignored regions

### Workflow

```php
$options ??= []; // the secondary pass of _format() passes no options
$typo = new Typografica(Ut::text($this->db->base_path), $options);
$text = $typo->correct($text);
```

### Key Points
- **Non-HTML-destructive:** Carefully preserves tag syntax while transforming content
- **Language-aware:** Settings vary based on language (`$options['lang']`)
- **Configurable:** Each rule can be enabled/disabled via settings array
- **Regex-intensive:** Uses complex regex with Unicode support
- **Runs AFTER wiki parsing:** Works on already-formed HTML

---

## Stage 4: Paragrafica (Paragraph Structuring)

**File:** `src/formatter/paragrafica.php`  
**Class:** `src/formatter/class/paragrafica.php` → `Paragrafica`

### Purpose
Insert semantic `<p>` tags around text blocks that lack explicit block-level markup. Converts loose text and `<br>` sequences into proper paragraphs while respecting already-structured block elements.

### Input
HTML from Typografica stage (with proper typography but possibly lacking paragraph tags).

### Output
HTML with:
- Auto-generated `<p id="pXXXXX-N" class="auto">` tags around text blocks
- Proper nesting preserved (no `<p>` inside block elements)
- Table-of-contents (TOC) entries extracted

### Processing Details

The `Paragrafica::correct()` method uses a sophisticated "terminator" system with special markers:

#### Marker System

| Marker | Purpose |
|--------|---------|
| `<:t->` | Start paragraph zone (left terminator) |
| `<:-t>` | End paragraph zone (right terminator) |
| `<:::>` | Wronginator: indicates problematic nesting (table cells, list items) |
| `<:-:>` | Ultimate wronginator: never insert paragraphs here |

#### Processing Steps

**Step -2: Preserve Ignored Regions**
- Stores `<!--notypo-->...<!--/notypo-->` content
- Replaces with marker `{:typo:markup:3:}`

**Step -1: Remove Prefix**
- Cleans up typography markers from previous stages

**Step 1: Insert Terminators**
- Scans for block-level HTML elements using regex patterns
- Inserts `<:t->` before and `<:-t>` after each block element
- Special handling for problematic elements:
  - `<td>`, `<dd>`, `<dt>`, `<li>` get "wronginator" markers (`<:::>`)
  - `<:-:>` markers prevent paragraph insertion completely

**Step 2: Clean Up Whitespace**
- Removes empty terminator pairs: `<:t->\s*<:-t>` → deleted
- Swaps `<:t->` before `<br>` tags to prevent orphaned breaks

**Step 3: Generate Paragraph Tags**
- Splits text on `<:t->` markers
- Between `<:t->` and `<:-t>`, inserts `<p id="pID-COUNT" class="auto">...</p>`
- Assigns unique IDs based on page ID and counter
- Only inserts `<p>` if content exists and not flagged with wronginator

#### Example Transformation

```html
Before:
Text without paragraph
<table>
  <tr><td>In table</td></tr>
</table>
More text

After:
<p id="p12345-1" class="auto">Text without paragraph</p>
<table>
  <tr><td>In table</td></tr>
</table>
<p id="p12345-2" class="auto">More text</p>
```

### TOC (Table of Contents) Extraction

After paragraph insertion, `Paragrafica` builds a TOC by:

1. Finding all `<h1>...<h6>` headers with IDs
2. Extracting header depth from tag name
3. Finding all auto-generated `<p>` tags with IDs
4. Identifying included pages via `{{include page="..."}}` actions
5. Storing in `$para->toc` array for later use

### Workflow

```php
$para = new Paragrafica(new WackoFormatterHost($this));
$result = $para->correct($text);
$this->set_toc_array($para->toc);  // Store TOC for later
```

### Key Points
- **Selective insertion:** Only adds `<p>` where needed
- **ID generation:** Creates unique IDs combining page ID and paragraph count
- **TOC building:** Extracts document structure simultaneously
- **Complex logic:** Terminator system prevents common paragraph nesting errors
- **Runs AFTER typography:** Works on fully-enhanced HTML

---

## Embedded stage: Highlighter (Syntax Highlighting)

**Files:** `src/formatter/class/wackoformatter.php` and
`src/formatter/highlight/`

**Purpose:** Render the contents of a code container with the selected code
formatter, highlighter and optional wrapper.

This is not an independent pass over HTML produced by Paragrafica.
`WackoFormatter::wacko_preprocess()` recognizes a fenced container and calls
the host's `format()` callback with `highlight/<formatter>` and, when requested,
`highlight/wrapper_<name>`. The resulting HTML is protected as an escaped
region before the main Wacko callback pass resumes.

The language and options come from the opening container, for example
`%%(hl php wrapper=box) … %%`. Without a formatter name, `code` is used. The
`disable_formatters` configuration disables recognition of these containers.

---

## Stage 5: Post-Wacko (Link & Action Resolution)

**File:** `src/formatter/post_wacko.php`  
**Class:** `src/formatter/class/post_wacko.php` → `PostWacko`

### Purpose
Process dynamically-deferred links and actions. By the time we reach this stage, the document is structurally complete; now we resolve references that depend on:
- Database lookups (page existence, user info)
- Permission checks
- Dynamic content generation (includes, tables of contents, etc.)

### Input
HTML from previous stages containing:
- `<!--link:begin-->URL==DESCRIPTION<!--link:end-->` markers
- `<!--imglink:begin-->IMAGE==URL<!--imglink:end-->` markers
- `<!--action:begin-->ACTION_NAME PARAMS<!--action:end-->` markers

### Output
Final HTML with:
- Links converted to actual `<a href="...">` tags
- Images wrapped in appropriate `<img>` tags
- Actions executed and replaced with generated content
- Optional formatter markers stripped (if requested)

### Processing Details

The `PostWacko::postcallback()` method handles three types of constructs:

#### 1. Forced Links
**Marker Format:** `<!--link:begin-->URL==DESCRIPTION<!--link:end-->`

**Processing:**
- Extracts URL and description
- URL-encodes spaces → `%20`
- Cleans description (removes formatter markup)
- Calls `$host->link()` to generate proper `<a>` tag
- Returns generated link HTML

**Example:**
```
<!--link:begin-->http://example.com==Click here<!--link:end-->
↓
<a href="http://example.com">Click here</a>
```

#### 2. Image Links
**Marker Format:** `<!--imglink:begin-->LINK_TARGET==IMAGE_SOURCE<!--imglink:end-->`

**Processing:**
- Extracts link target and image source
- Calls `$host->link()` twice:
  - First on link target to get URL
  - Then on image source to get image tag
- Wraps image tag in `<a>` pointing to link target

**Example:**
```
<!--imglink:begin-->page.html==file:image.jpg<!--imglink:end-->
↓
<a href="page.html"><img src="/file/image.jpg" /></a>
```

#### 3. Actions
**Marker Format:** `<!--action:begin-->ACTION_NAME param1="value1" param2=value2<!--action:end-->`

**Processing:**
- Extracts action name and parameters
- Parses parameters (handles quoted values and unquoted values)
- Checks if action is in the diff-view whitelist (the host's `diff_actions()`)
- Calls `$host->action()` to execute the action
- Returns generated content (or placeholder if action not allowed)

**Parameter Parsing:**
```
{{include page="MyPage" notoc=1 limit=5}}
↓
$action = 'include'
$params = [
  0 => 'MyPage',       // positional
  'page' => 'MyPage',  // named
  1 => 1,              // positional
  'notoc' => 1,        // named
  2 => 5,              // positional
  'limit' => 5         // named
]
```

#### 4. Formatter Marker Stripping (Optional)
If `$options['strip_marker']` is true:
- Removes `<!--noinclude-->` / `<!--/noinclude-->` markers
- Removes `<!--notypo-->` / `<!--/notypo-->` markers
- Removes `<ignore>` / `</ignore>` tags

### Workflow

```php
// In wiki.php, if post_wacko processing requested
if (isset($options['post_wacko']))
{
    $options['strip_marker'] = true;
    return include Ut::file_path(FORMATTER_DIR, 'post_wacko.php');
}

// In post_wacko.php: the wrapper builds the parser and returns its result.
// PostWacko::format() resolves the link, image and action markers with
// postcallback() and strips the temporary markers when asked.
$options['strip_marker'] ??= false;
$parser = new PostWacko(new WackoFormatterHost($this), $options);
return $parser->format($text, (bool) $options['strip_marker']);
```

### Key Points
- **Deferred processing:** Links/actions not resolved until final stage
- **Database-dependent:** Requires access to page information and user permissions
- **Side-effect capable:** Actions can modify state or generate complex content
- **Safety checks:** Actions validated against whitelist
- **Optional:** Can be skipped if only static rendering needed (e.g., showing raw wiki syntax)

---

## Complete Flow Example

Let's trace a simple example through the entire pipeline:

### Input
```
== My Header ==

This is a **bold** paragraph with [[a link]].

{{include page="Template"}}
```

### After Pre-Wacko
```
== My Header ==

This is a **bold** paragraph with [[a link]].

{{include page="Template"}}
```
(unchanged; no macros or special markers)

### After Wacko Formatter
```
<h1 id="h12345-1" class="heading">My Header<a class="self-link" href="#h12345-1"></a></h1>

This is a <strong>bold</strong> paragraph with <!--link:begin-->a link==a link<!--link:end-->.

<!--action:begin-->include page="Template"<!--action:end-->
```

### After Typografica
```
<h1 id="h12345-1" class="heading">My Header<a class="self-link" href="#h12345-1"></a></h1>

This is a <strong>bold</strong> paragraph with <!--link:begin-->a link==a link<!--link:end-->.

<!--action:begin-->include page="Template"<!--action:end-->
```
(unchanged; no special typography rules triggered)

### After Paragrafica
```
<h1 id="h12345-1" class="heading">My Header<a class="self-link" href="#h12345-1"></a></h1>

<p id="p12345-1" class="auto">This is a <strong>bold</strong> paragraph with <!--link:begin-->a link==a link<!--link:end-->.</p>

<!--action:begin-->include page="Template"<!--action:end-->
```

### After Post-Wacko
```
<h1 id="h12345-1" class="heading">My Header<a class="self-link" href="#h12345-1"></a></h1>

<p id="p12345-1" class="auto">This is a <strong>bold</strong> paragraph with <a href="/a link" class="link">a link</a>.</p>

<div class="template-content">
  <!-- included template content here -->
</div>
```

---

## Architecture Decisions & Trade-offs

### Multi-Stage Design Benefits
1. **Separation of Concerns:** Each stage has a specific responsibility
2. **Debuggability:** Output of each stage can be inspected independently
3. **Extensibility:** New stages can be inserted or existing ones modified
4. **Reusability:** Stages can potentially be used in different contexts
5. **Performance:** Some stages can be cached independently

### Marker-Based Approach
- **Pro:** Defers complex decisions (link resolution, action execution) until final stage
- **Pro:** Allows clean separation between structural HTML generation and dynamic content
- **Con:** Creates temporary markers that must be carefully managed through multiple stages
- **Con:** Regex patterns must account for markers throughout the pipeline

### Preserved Sections Strategy
- **Pro:** Allows users to protect content from transformation (code, escaping)
- **Pro:** Each stage respects previous markers without conflict
- **Con:** Adds complexity to regex patterns
- **Con:** Requires careful coordination between stages

---

## Extending the Formatter

### Adding a Custom Formatter Stage

1. **Create a formatter script** in `src/formatter/` using the scope declaration
   and return-value contract documented in `src/formatter/README.md`.
2. **Call it through `Wacko::format()`** at the stage that owns the required
   input; do not insert a second global pipeline.
3. **Respect existing markers and literal regions** and return the result
   instead of echoing it.
4. **Add focused fixtures** for input, output, escaping and interactions with
   the neighboring stages.

### Modifying Wiki Syntax

- Edit `WackoFormatter` class to parse new wiki syntax
- Use `<!--marker:type:name-->` to defer processing if needed
- Or handle completely in `WackoFormatter` if no dynamic dependency

### Adding Typography Rules

- Extend `Typografica::replace_specials()` or `replace_macros()`
- Add new setting to `$settings` array
- Update regex patterns to handle new language/rule

---

## Performance Considerations

1. **Regex Complexity:** Most stages are regex-heavy; optimize patterns if processing large documents
2. **Caching:** Consider caching formatter output if documents are static
3. **Stage Skipping:** If not using certain features (actions, syntax highlighting), skip those stages
4. **Memory:** Large documents with many markers may consume significant memory

---

## Debugging Tips

1. **Inspect Returned Output:** Capture the string returned by each stage and
   compare it with the input of the next stage; do not add echo output to a
   formatter.
2. **Check Marker Integrity:** Ensure markers remain balanced and properly nested
3. **Test Individual Stages:** Create test input at each stage's interface
4. **Review Regex:** Use online regex testers to verify complex patterns
5. **Trace Callback Functions:** These are often where logic errors occur

---

## Summary Table

| Stage | Input | Output | Purpose | Key Class |
|-------|-------|--------|---------|-----------|
| 1. Pre-Wacko | Raw text + macros | Text + expanded macros | Resolve user macros | `PreFormatter` |
| 2. Wacko | Text + markup | Intermediate HTML | Parse wiki syntax | `WackoFormatter` |
| 3. Typografica | Intermediate HTML | Typographic HTML | Typography rules | `Typografica` |
| 4. Paragrafica | Typographic HTML | Structured HTML | Add `<p>` tags + TOC | `Paragrafica` |
| (embedded in Wacko) | Code container | Protected highlighted HTML | Render code/highlighter/wrapper | `WackoFormatter` + `highlight/` |
| 5. Post-Wacko | Marked HTML | Final HTML | Resolve links/actions | `PostWacko` |

---

## Syntax conversion

The semantic differences between Wacko markup and CommonMark/GFM, including
multiline emphasis, nested quotations and code containers, are documented in
[Markdown and WackoWiki syntax](markdown-wacko-syntax.md). That comparison is
the prerequisite for any server-side Markdown converter.
