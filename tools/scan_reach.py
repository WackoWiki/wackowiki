#!/usr/bin/env python3
"""
The scan of the reach of the test suite over the code base.

It reports the parts of the code that no test of the tree mentions:

- the methods of the core (`src/class/wacko.php`),
- the files of the actions, of the handlers, of the modules of the
  administration and of the formatters,
- the methods of the other classes of `src/class`.
"""

import io
import os
import re
import sys

REPO = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

if len(sys.argv) > 1:
    REPO = sys.argv[1]


def read(path):
    with io.open(path, encoding='utf-8', errors='replace') as handle:
        return handle.read()


def tree(root, suffixes=('.php', '.py')):
    texts = []

    for base, dirs, files in os.walk(root):
        for name in files:
            if name.endswith(suffixes):
                texts.append(read(os.path.join(base, name)))

    return '\n'.join(texts)


def methods_of(path):
    source = read(path)
    found = []

    for match in re.finditer(
        r'^\t(?:public |private |protected |static |final |abstract )*function\s+(&?\w+)\s*\(',
        source, re.M
    ):
        found.append(match.group(1))

    return sorted(set(found))


def mentioned(blob, name):
    return bool(re.search(r'(?:->|::)' + re.escape(name) + r'\s*\(', blob))


def main():
    tests = tree(os.path.join(REPO, 'tests'))

    print('=' * 78)
    print('the core: src/class/wacko.php')
    print('=' * 78)

    core = methods_of(os.path.join(REPO, 'src/class/wacko.php'))
    missing = [name for name in core if not mentioned(tests, name)]

    print('%d methods, %d mentioned by the tests, %d not mentioned' % (
        len(core), len(core) - len(missing), len(missing)
    ))
    print()

    for index in range(0, len(missing), 4):
        print('\t'.join(name.ljust(38) for name in missing[index:index + 4]))

    print()
    print('=' * 78)
    print('the other classes of src/class')
    print('=' * 78)

    for name in sorted(os.listdir(os.path.join(REPO, 'src/class'))):
        if not name.endswith('.php') or name == 'wacko.php':
            continue

        path = os.path.join(REPO, 'src/class', name)
        class_methods = methods_of(path)

        if not class_methods:
            continue

        absent = [method for method in class_methods if not mentioned(tests, method)]

        if absent:
            print('%-28s %d methods, %d not mentioned: %s' % (
                name, len(class_methods), len(absent), ', '.join(absent)
            ))

    print()
    print('=' * 78)
    print('the files of the layers')
    print('=' * 78)

    for layer, pattern in [
        ('action', 'src/action/*.php'),
        ('handler', 'src/handler/page/*.php'),
        ('admin/module', 'src/admin/module/*.php'),
        ('formatter', 'src/formatter/*.php'),
        ('lib', 'src/lib/*/*.php'),
    ]:
        import glob

        files = sorted(glob.glob(os.path.join(REPO, pattern)))
        absent = []

        for path in files:
            base = os.path.basename(path)

            if base.startswith('_'):
                continue

            # the tests reach a file by its name: as the name of a request
            # ('show'), as the name of a module ('config_basic') or as the
            # name of a file that they include ('wacko.php')
            if ("'" + base[:-4] + "'") not in tests and base not in tests:
                absent.append(base)

        print('%-14s %3d files, %d not mentioned: %s' % (
            layer, len(files), len(absent), ', '.join(absent)
        ))

    return 0


if __name__ == '__main__':
    raise SystemExit(main())
