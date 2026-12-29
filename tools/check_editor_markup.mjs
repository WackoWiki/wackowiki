// tools/check_editor_markup.mjs
//
// Checks the markup helpers of the WikiEdit: the buttons of the toolbar
// must work on a selection that holds an inline code span (##…##), and the
// content of a code region must stay literal.
//
// The script runs the helpers of the editor outside of the browser: the
// editor is a small double of the textarea, the helpers are the ones of
// the wiki (src/js/editor/features/markup-helpers.js).
//
// Usage:
//
//	node tools/check_editor_markup.mjs
//	node tools/check_editor_markup.mjs <file>   the helpers of another version

import { fileURLToPath } from 'node:url';
import { dirname, resolve } from 'node:path';

// The logger of the editor asks the browser for its configuration.
globalThis.window = {
	WikiEditConfig: { debug: false },
	location: { search: '', hostname: 'example.org' },
};

const ROOT = resolve(dirname(fileURLToPath(import.meta.url)), '..');

const { setupMarkupHelpers } = await import(
	process.argv[2] || resolve(ROOT, 'src/js/editor/features/markup-helpers.js')
);

/**
 * The editor of the tests: a double of the textarea and of the methods of
 * the editor that the helpers of the markup use.
 *
 * @param {string}	text	The text of the textarea.
 * @param {number}	start	The start of the selection.
 * @param {number}	end	The end of the selection.
 *
 * @returns {object}	The editor.
 */
function make_editor(text, start, end) {
	const area = {
		value: text,
		selectionStart: start,
		selectionEnd: end,
		scrollTop: 0,
		focus() {},
		setSelectionRange(s, e) {
			this.selectionStart = s;
			this.selectionEnd = e;
		},
	};

	const editor = {
		area,
		begin: '##startpoint##',
		end: '##endpoint##',
		rbegin: /##startpoint##/,
		rend: /##endpoint##/,
		rendb: /^##endpoint##/,
		scroll: 0,
		setAreaContent(str) {
			this.area.value = str.replace(this.rbegin, '').replace(this.rend, '');
		},
		replaceContent(str) {
			this.area.value = str;
		},
	};

	setupMarkupHelpers(editor);

	return editor;
}

let failed = 0;

/**
 * Compares the text of the textarea with the text that is expected.
 *
 * @param {string}	name	The name of the check.
 * @param {string}	actual	The text of the textarea.
 * @param {string}	expected	The text that is expected.
 */
function check(name, actual, expected) {
	if (actual === expected) {
		console.log(`  ok    ${name}`);

		return;
	}

	failed++;
	console.log(`  FAIL  ${name}`);
	console.log(`        expected: ${JSON.stringify(expected)}`);
	console.log(`        actual:   ${JSON.stringify(actual)}`);
}

const inline = 'add warning about too long page ##tag##';

// The inline buttons work on a selection that holds an inline code span.
for (const [label, args, expected] of [
	['bold', ['**', '**'], `**${inline}**`],
	['italic', ['//', '//'], `//${inline}//`],
	['underline', ['__', '__'], `__${inline}__`],
	['strike', ['--', '--'], `--${inline}--`],
	['small', ['++', '++'], `++${inline}++`],
]) {
	const editor = make_editor(inline, 0, inline.length);
	editor.insTag(...args);
	check(`the ${label} button wraps the selection`, editor.area.value, expected);
}

// The code block button works on the same selection.
{
	const editor = make_editor(inline, 0, inline.length);
	editor.insCodeBlock();
	check('the code block button wraps the selection', editor.area.value,
		`%%\n${inline}\n%%`);
}

// The heading and the list buttons work on a line with an inline code span.
{
	const editor = make_editor(inline, 0, inline.length);
	editor.insTag('===', '===', 0, 1);
	check('the heading button works on a line with an inline code',
		editor.area.value, `===${inline}===`);
}

{
	const editor = make_editor(inline, 0, inline.length);
	editor.insTag('  * ', '', 0, 1, 1);
	check('the list button works on a line with an inline code',
		editor.area.value, `  * ${inline}`);
}

// The content of an inline code span stays literal.
{
	const editor = make_editor(inline, inline.indexOf('tag'), inline.indexOf('tag') + 3);
	editor.insTag('**', '**');
	check('the bold button does not touch the content of the inline code',
		editor.area.value, inline);
}

// A selection that crosses the border of an inline code span would change
// its content: nothing happens.
{
	const editor = make_editor(inline, inline.indexOf('page'), inline.indexOf('tag') + 3);
	editor.insTag('**', '**');
	check('the bold button does nothing when the selection crosses an inline code',
		editor.area.value, inline);
}

// The selection may be the inline code span itself: the span stays as it is.
{
	const editor = make_editor(inline, inline.indexOf('##'), inline.indexOf('##') + '##tag##'.length);
	editor.insTag('**', '**');
	check('the bold button marks up the inline code itself',
		editor.area.value, inline.replace('##tag##', '**##tag##**'));
}

// The content of a code block stays literal.
{
	const text = 'before\n%%\ncode\n%%\nafter';
	const editor = make_editor(text, text.indexOf('code'), text.indexOf('code') + 4);
	editor.insTag('**', '**');
	check('the bold button does not touch the content of the code block',
		editor.area.value, text);
}

// A selection that begins at the fence of a code block would lose its tag:
// the markup would not be balanced, so nothing happens.
{
	const text = 'before\n%%\ncode\n%%\nafter';
	const editor = make_editor(text, text.indexOf('%%'), text.length);
	editor.insTag('**', '**');
	check('the bold button does nothing when the selection begins at a fence',
		editor.area.value, text);
}

// A text without any code is not touched by the change.
{
	const editor = make_editor('plain text', 0, 10);
	editor.insTag('**', '**');
	check('the bold button wraps a plain selection', editor.area.value, '**plain text**');
}

// The inline code button keeps its own semantics.
{
	const editor = make_editor('text', 0, 4);
	editor.insCode();
	check('the code button wraps the selection', editor.area.value, '##text##');
}

// The inline code button removes the markup of a span again.
{
	const editor = make_editor(inline, inline.indexOf('tag'), inline.indexOf('tag') + 3);
	editor.insCode();
	check('the code button removes the markup of the inline code',
		editor.area.value, 'add warning about too long page tag');
}

// The inline code button wraps a span again with a longer delimiter.
{
	const editor = make_editor(inline, inline.indexOf('##'), inline.indexOf('##') + '##tag##'.length);
	editor.insCode();
	check('the code button wraps the inline code again',
		editor.area.value, 'add warning about too long page ### ##tag## ###');
}

// A cursor inside an inline code span: nothing happens.
{
	const editor = make_editor(inline, inline.indexOf('tag') + 1, inline.indexOf('tag') + 1);
	editor.insTag('**', '**');
	check('the bold button does nothing inside an inline code',
		editor.area.value, inline);
}

console.log(failed ? `\n${failed} checks failed.` : '\nAll checks passed.');

process.exit(failed ? 1 : 0);
