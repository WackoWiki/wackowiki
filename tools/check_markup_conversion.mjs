// tools/check_markup_conversion.mjs
//
// Runs the supported cases of the shared Wacko/Markdown corpus. Pending cases
// are explicit requirements for the conversion workstream; they are not treated
// as proof that the current approximate converter is correct.
//
// Usage:
//   node tools/check_markup_conversion.mjs
//   node tools/check_markup_conversion.mjs --list-pending

import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { dirname, resolve } from 'node:path';
import { wackoToMarkdown, markdownToWacko } from '../src/js/editor/features/markup-conversion.js';

const ROOT = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const corpus = JSON.parse(readFileSync(
  resolve(ROOT, 'tests/unit/fixtures/markdown-wacko-conversion.json'),
  'utf8'
));
const listPending = process.argv.includes('--list-pending');
const pending = [];
let failed = 0;
let passed = 0;

function check(id, direction, actual, expected) {
  if (actual === expected) {
    passed++;
    console.log(`  ok    ${id}: ${direction}`);
    return;
  }

  failed++;
  console.log(`  FAIL  ${id}: ${direction}`);
  console.log(`        expected ${JSON.stringify(expected)}`);
  console.log(`        actual   ${JSON.stringify(actual)}`);
}

for (const testCase of corpus.cases) {
  if (testCase.javascript.wacko_to_markdown === 'supported') {
    check(testCase.id, 'Wacko → Markdown', wackoToMarkdown(testCase.wacko), testCase.clean_markdown);
  } else {
    pending.push(`${testCase.id}: Wacko → Markdown`);
  }

  if (testCase.javascript.markdown_to_wacko === 'supported') {
    if (testCase.wacko_import.status !== 'convert') {
      failed++;
      console.log(`  FAIL  ${testCase.id}: a rejected import cannot be supported`);
      continue;
    }

    check(testCase.id, 'Markdown → Wacko', markdownToWacko(testCase.markdown), testCase.wacko_import.expected);
  } else {
    pending.push(`${testCase.id}: Markdown → Wacko`);
  }
}

if (passed === 0) {
  failed++;
  console.log('  FAIL  no supported conversion case was executed');
}

if (pending.length === 0) {
  failed++;
  console.log('  FAIL  the conceptual gap inventory is empty');
}

if (listPending) {
  console.log('\nPending conversion requirements:');
  for (const item of pending) console.log(`  - ${item}`);
}

console.log(`\n${passed} supported checks passed; ${pending.length} requirements are pending.`);
console.log(failed ? `${failed} checks failed.` : 'All supported conversion checks passed.');
process.exit(failed ? 1 : 0);
