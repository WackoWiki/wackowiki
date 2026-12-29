<?php

/**
 * Scan the test tree and report the names of the functions, the properties
 * and the variables that are written in camel case.
 *
 * The scanner uses the tokenizer of PHP, so the names that are written inside
 * a string are not reported. The identifiers of every file are reported as
 * well: they are needed to see whether a conversion would collide with a name
 * that already exists.
 *
 * Usage:
 *
 * 	php tools/scan_camel_case.php tests > /tmp/opencode_camel.json
 */

$root = $argv[1] ?? 'tests';

$files = [];

$directory = new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS);

foreach (new RecursiveIteratorIterator($directory) as $file) {
	if ($file->isFile() && $file->getExtension() === 'php') {
		$files[] = $file->getPathname();
	}
}

sort($files);

$functions = [];
$properties = [];
$accesses = [];
$variables = [];
$identifiers = [];

foreach ($files as $file) {
	$code = file_get_contents($file);
	$tokens = token_get_all($code);

	$count = count($tokens);
	$names = ['strings' => [], 'variables' => [], 'properties' => []];

	for ($i = 0; $i < $count; $i++) {
		$token = $tokens[$i];

		if (!is_array($token)) {
			continue;
		}

		// a function definition
		if ($token[0] === T_FUNCTION) {
			$j = $i + 1;

			while ($j < $count && is_array($tokens[$j]) && in_array($tokens[$j][0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)) {
				$j++;
			}

			if ($j < $count && is_array($tokens[$j]) && $tokens[$j][0] === T_STRING) {
				$functions[$tokens[$j][1]][] = $file . ':' . $tokens[$j][2];
			}
		}

		// a variable
		if ($token[0] === T_VARIABLE) {
			$variables[$token[1]][] = $file . ':' . $token[2];
			$names['variables'][$token[1]] = true;
		}

		// the name of a function, a class or a constant
		if ($token[0] === T_STRING) {
			$names['strings'][$token[1]] = true;

			// the name of a property
			for ($j = $i - 1; $j >= 0; $j--) {
				if (is_array($tokens[$j]) && in_array($tokens[$j][0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)) {
					continue;
				}

				if (is_array($tokens[$j]) && in_array($tokens[$j][0], [T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR], true)) {
					$accesses[$token[1]][] = $file . ':' . $token[2];
					$names['properties'][$token[1]] = true;
				}

				break;
			}
		}

		// a property declaration
		if (in_array($token[0], [T_PUBLIC, T_PROTECTED, T_PRIVATE, T_VAR], true)) {
			// the declaration of a property may be a typed property
			$j = $i + 1;

			while ($j < $count && is_array($tokens[$j]) && in_array($tokens[$j][0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT, T_STATIC, T_READONLY], true)) {
				$j++;
			}

			// the type of the property
			while ($j < $count && is_array($tokens[$j]) && in_array($tokens[$j][0], [T_STRING, T_ARRAY, T_NS_SEPARATOR, T_NAME_QUALIFIED], true)) {
				$j++;

				while ($j < $count && is_array($tokens[$j]) && $tokens[$j][0] === T_WHITESPACE) {
					$j++;
				}
			}

			if ($j < $count && is_array($tokens[$j]) && $tokens[$j][0] === T_VARIABLE) {
				$properties[$tokens[$j][1]][] = $file . ':' . $tokens[$j][2];
				$names['variables'][$tokens[$j][1]] = true;
			}
		}
	}

	$identifiers[$file] = $names;
}

echo json_encode([
	'functions' => $functions,
	'properties' => $properties,
	'accesses' => $accesses,
	'variables' => $variables,
	'identifiers' => $identifiers,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
