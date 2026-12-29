#!/usr/bin/env python3

"""
Verification of the fixes of the stage 14 of the plan of the tests.

The stage 14 is the stage of the static analysis: the analyser of PHP reaches
the code that the tests do not reach. Every fix of the stage is therefore
guarded by the analyser itself: the script takes every fix one after the
other, undoes it in the working tree, runs the analyser and expects it to
report the defect again. A fix whose defect is not reported any more guards
nothing.

A few fixes are not defects of the analyser but defects of the design: they
are guarded by a test of the suite. The script undoes them in the same way
and expects the test of the fix to fail.

The files of the working tree are restored in every case, also when the
analyser fails in an unexpected way.

Eight fixes of the stage have been superseded by the stage 16 and are not in
the list any more: the ids of the objects of the feed, the ids of the pages
that have changed, the ids of the pages of the feed of the comments, the ids
of the pages of the candidates of the feed, the ids of the comments that are
removed, the text of the complexity of a password, the configuration of the
wiki and the number of a placeholder. The analyser of the stage 16 knows that
the loop of a list runs at least once (the list is empty only outside of the
loop) and that the types of the values are known: it does not report these
defects any more. The script of the stage 16 guards the types.

Usage:

	python3 tests/verify_fixes_stage14.py
"""

import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

PHPSTAN = ROOT / 'src' / 'vendor' / 'bin' / 'phpstan'
PHPUNIT = ROOT / 'src' / 'vendor' / 'bin' / 'phpunit'

FIXES = [
	{
		'name': 'the timer of the query is read when the diagnostics are off',
		'file': 'src/class/dbal.php',
		'fixed': "\t\t// The timer of the query is only read when the diagnostics are on.\n"
				"\t\t$start = $this->debug >= 2 ? microtime(true) : 0;\n"
				"\n"
				"\t\t$result = $this->driver()->query($query);\n",
		'broken': "\t\tif ($this->debug >= 2)\n"
				"\t\t{\n"
				"\t\t\t$start = microtime(true);\n"
				"\t\t}\n"
				"\n"
				"\t\t$result = $this->db->query($query);\n",
		'finding': 'Cannot call method query() on DbInterface|null.',
	},
	{
		'name': 'the timer of the query that does not end the request is read when the diagnostics are off',
		'file': 'src/class/dbal.php',
		'fixed': "\t\t\t// The timer of the query is only read when the diagnostics are on.\n"
				"\t\t\t$start = $this->debug >= 2 ? microtime(true) : 0;\n"
				"\n"
				"\t\t\t$driver = $this->driver();\n"
				"\n"
				"\t\t\t$result = method_exists($driver, 'query_nonfatal')\n"
				"\t\t\t\t? $driver->query_nonfatal($query)\n"
				"\t\t\t\t: $driver->query($query);\n",
		'broken': "\t\t\tif ($this->debug >= 2)\n"
				"\t\t\t{\n"
				"\t\t\t\t$start = microtime(true);\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\t$result = method_exists($this->db, 'query_nonfatal')\n"
				"\t\t\t\t? $this->db->query_nonfatal($query)\n"
				"\t\t\t\t: $this->db->query($query);\n",
		'finding': 'Parameter #1 $object_or_class of function method_exists expects object|string, DbInterface|null given.',
	},
	{
		'name': 'the driver of MySQLi answers with the value of a function that has none',
		'file': 'src/class/dbmysqli.php',
		'fixed': "\t\t// The function of MySQLi does not answer with a value, the siblings\n"
				"\t\t// of the layer do not answer either.\n"
				"\t\tmysqli_free_result($results);\n",
		'broken': "\t\treturn mysqli_free_result($results);\n",
		'finding': 'mysqli_free_result',
	},
	{
		'name': 'the memory of the request is only read when the functions of the memory are there',
		'file': 'src/class/diag.php',
		'fixed': "\t\t\t\t// get memory usage\n"
				"\t\t\t\t//\n"
				"\t\t\t\t// The three figures answer three different questions and\n"
				"\t\t\t\t// they must not be mixed up:\n"
				"\t\t\t\t//\n"
				"\t\t\t\t// - The reserved memory is the high-water mark of the\n"
				"\t\t\t\t//   allocator of PHP: the memory that PHP has taken from the\n"
				"\t\t\t\t//   system and that it does not give back during the request.\n"
				"\t\t\t\t//   It moves in steps (2 MiB on a 64 bit system) and it is\n"
				"\t\t\t\t//   not a leak: it is the high-water mark, not the memory\n"
				"\t\t\t\t//   that the request holds at the same time.\n"
				"\t\t\t\t// - The peak of the memory that is used is the largest amount\n"
				"\t\t\t\t//   of memory that the program held at the same time.\n"
				"\t\t\t\t// - The current memory is the memory that the program holds\n"
				"\t\t\t\t//   now.\n"
				"\t\t\t\t$execmem\t\t= memory_get_peak_usage(true);\n"
				"\t\t\t\t$execmem_used\t= memory_get_peak_usage(false);\n"
				"\t\t\t\t$execmem_now\t= memory_get_usage(false);\n"
				"\t\t\t\t$execbuf\t\t= ob_get_length();\n",
		'broken': "\t\t\t\t// get memory usage\n"
				"\t\t\t\tif (function_exists('memory_get_peak_usage'))\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t$execmem\t\t= memory_get_peak_usage(true);\n"
				"\t\t\t\t\t$execmem_used\t= memory_get_peak_usage(false);\n"
				"\t\t\t\t\t$execmem_now\t= memory_get_usage(false);\n"
				"\t\t\t\t\t$execbuf\t\t= ob_get_length();\n"
				"\t\t\t\t}\n",
		'finding': 'Variable $execmem might not be defined.',
	},
	{
		'name': 'the debug console is reached through the class that holds it',
		'file': 'src/class/diag.php',
		'fixed': "\t\tself::dbg_console($engine, $config['debug'], !$http->is_cacheable_response());\n",
		'broken': "\t\tstatic::dbg_console($engine, $config['debug'], !$http->is_cacheable_response());\n",
		'finding': 'Unsafe call to private method Diag::dbg_console() through static::.',
	},
	{
		'name': 'the worker of the end of the request gets the objects of the request from the caller',
		'file': 'src/class/response_finalizer.php',
		'fixed': "\tpublic function finalize(): void\n"
				"\t{\n"
				"\t\t$complete = false;\n"
				"\n"
				"\t\ttry {\n"
				"\t\t\t// Preserve the historical diagnostic order: full disclosure first,\n"
				"\t\t\t// then the compact debug console.\n"
				"\t\t\tif ($this->engine !== null)\n"
				"\t\t\t{\n"
				"\t\t\t\tDiag::full_disclosure($this->db, $this->http, $this->engine, $this->cwd);\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\t// Full disclosure has rendered the SQL trace. The trace is no longer\n"
				"\t\t\t// needed and can retain substantial backtrace data.\n"
				"\t\t\tif (is_object($this->db) && isset($this->db->query_log))\n"
				"\t\t\t{\n"
				"\t\t\t\t$this->db->query_log = [];\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\t// Inject debug console data before the closing tags.\n"
				"\t\t\tif (!$this->http->is_xml_response())\n"
				"\t\t\t{\n"
				"\t\t\t\techo Diag::get_debug_console_html();\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\t$complete = true;\n"
				"\t\t}\n"
				"\t\tfinally {\n"
				"\t\t\ttry {\n"
				"\t\t\t\t// The cached and dynamic responses use the same document suffix.\n"
				"\t\t\t\t// A diagnostic failure must not turn a partial page into a valid\n"
				"\t\t\t\t// representation, so the suffix is added only after diagnostics\n"
				"\t\t\t\t// completed successfully.\n"
				"\t\t\t\tif ($complete && !$this->http->is_xml_response())\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\techo $this->http->document_end();\n"
				"\t\t\t\t}\n"
				"\n"
				"\t\t\t\tif ($complete)\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t// Publish the exact completed representation. Cache writes are\n"
				"\t\t\t\t\t// atomic and only anonymous cache-eligible responses are stored.\n"
				"\t\t\t\t\ttry {\n"
				"\t\t\t\t\t\t$this->http->store_cache();\n"
				"\t\t\t\t\t}\n"
				"\t\t\t\t\tcatch (Throwable $e) {\n"
				"\t\t\t\t\t\terror_log('[Cache] Unable to store the response cache: ' . $e->getMessage());\n"
				"\t\t\t\t\t}\n"
				"\t\t\t\t}\n"
				"\t\t\t}\n"
				"\t\t\tfinally {\n"
				"\t\t\t\t// The rendered page is complete. Release the engine and its\n"
				"\t\t\t\t// template/formatter graph before measuring and finalizing the\n"
				"\t\t\t\t// response so the request buffer is not accompanied by a second\n"
				"\t\t\t\t// retained representation.\n"
				"\t\t\t\t$this->engine = null;\n"
				"\t\t\t\tgc_collect_cycles();\n"
				"\n"
				"\t\t\t\t// Publish the validator for the completed response body and\n"
				"\t\t\t\t// negotiate its representation even if diagnostic rendering failed.\n"
				"\t\t\t\t$this->http->finalize_response();\n"
				"\t\t\t}\n"
				"\t\t}\n"
				"\t}\n"
				"}\n",
		'broken': "\tpublic function finalize(): void\n"
				"\t{\n"
				"\t\tglobal $db, $http, $engine;\n"
				"\n"
				"\t\t$complete = false;\n"
				"\n"
				"\t\ttry {\n"
				"\t\t\t// Preserve the historical diagnostic order: full disclosure first,\n"
				"\t\t\t// then the compact debug console.\n"
				"\t\t\tif ($engine !== null)\n"
				"\t\t\t{\n"
				"\t\t\t\tDiag::full_disclosure($db, $http, $engine, $this->cwd);\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\t// Full disclosure has rendered the SQL trace. The trace is no longer\n"
				"\t\t\t// needed and can retain substantial backtrace data.\n"
				"\t\t\tif (is_object($db) && isset($db->query_log))\n"
				"\t\t\t{\n"
				"\t\t\t\t$db->query_log = [];\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\t// Inject debug console data before the closing tags.\n"
				"\t\t\tif (!$http->is_xml_response())\n"
				"\t\t\t{\n"
				"\t\t\t\techo Diag::get_debug_console_html();\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\t$complete = true;\n"
				"\t\t}\n"
				"\t\tfinally {\n"
				"\t\t\ttry {\n"
				"\t\t\t\t// The cached and dynamic responses use the same document suffix.\n"
				"\t\t\t\t// A diagnostic failure must not turn a partial page into a valid\n"
				"\t\t\t\t// representation, so the suffix is added only after diagnostics\n"
				"\t\t\t\t// completed successfully.\n"
				"\t\t\t\tif ($complete && !$http->is_xml_response())\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\techo $http->document_end();\n"
				"\t\t\t\t}\n"
				"\n"
				"\t\t\t\tif ($complete)\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t// Publish the exact completed representation. Cache writes are\n"
				"\t\t\t\t\t// atomic and only anonymous cache-eligible responses are stored.\n"
				"\t\t\t\t\ttry {\n"
				"\t\t\t\t\t\t$http->store_cache();\n"
				"\t\t\t\t\t}\n"
				"\t\t\t\t\tcatch (Throwable $e) {\n"
				"\t\t\t\t\t\terror_log('[Cache] Unable to store the response cache: ' . $e->getMessage());\n"
				"\t\t\t\t\t}\n"
				"\t\t\t\t}\n"
				"\t\t\t}\n"
				"\t\t\tfinally {\n"
				"\t\t\t\t// The rendered page is complete. Release the engine and its\n"
				"\t\t\t\t// template/formatter graph before measuring and finalizing the\n"
				"\t\t\t\t// response so the request buffer is not accompanied by a second\n"
				"\t\t\t\t// retained representation.\n"
				"\t\t\t\t$engine = null;\n"
				"\t\t\t\tgc_collect_cycles();\n"
				"\n"
				"\t\t\t\t// Publish the validator for the completed response body and\n"
				"\t\t\t\t// negotiate its representation even if diagnostic rendering failed.\n"
				"\t\t\t\t$http->finalize_response();\n"
				"\t\t\t}\n"
				"\t\t}\n"
				"\t}\n"
				"}\n",
		'test': 'FinalizerTest::test_worker_uses_objects_that_caller_hands_over',
	},
	{
		'name': 'the diagnostics of the session are read as the data of the session',
		'file': 'src/class/http.php',
		'fixed': "\t\tif (isset($sess['saved_diag_log']))\n"
				"\t\t{\n"
				"\t\t\t// recover old dbg messages saved by self::redirect()\n"
				"\t\t\tDiag::$log = array_merge(self::diag_log($sess['saved_diag_log']), Diag::$log);\n"
				"\t\t}\n",
		'broken': "\t\tif (isset($sess->saved_diag_log))\n"
				"\t\t{\n"
				"\t\t\t// recover old dbg messages saved by self::redirect()\n"
				"\t\t\tDiag::$log = array_merge($sess->saved_diag_log, Diag::$log);\n"
				"\t\t}\n",
		'finding': 'Static method Http::diag_log() is unused.',
	},
	{
		'name': 'the index of a nonce is built by the class that holds the method',
		'file': 'src/class/session.php',
		'fixed': "\t\t$this->__nonces[self::nonce_index($action, $code)] = time() + ($expires ?: $this->cf_nonce_lifetime);\n",
		'broken': "\t\t$this->__nonces[static::nonce_index($action, $code)] = time() + ($expires ?: $this->cf_nonce_lifetime);\n",
		'finding': 'Unsafe call to private method Session::nonce_index() through static::.',
	},
	{
		'name': 'the index of a nonce is checked by the class that holds the method',
		'file': 'src/class/session.php',
		'fixed': "\t\t$index = self::nonce_index($action, $code);\n",
		'broken': "\t\t$index = static::nonce_index($action, $code);\n",
		'finding': 'Unsafe call to private method Session::nonce_index() through static::.',
	},
	{
		'name': 'the keys of the configuration of the wiki are known',
		'file': 'src/class/settings.php',
		'fixed': " * @property string\t$system_seed                   The seed of the wiki: the codes of the wiki are built with it.\n",
		'broken': "",
		'finding': 'Access to an undefined property Settings::$system_seed.',
	},
	{
		'name': 'the number of the ids of a hash is a number',
		'file': 'src/class/urirouter.php',
		'fixed': "\t\t\t\t\t\t\t\tif (($n = count($ids)) == (int) ($exp[1] ?? 0) + 1)\n",
		'broken': "\t\t\t\t\t\t\t\tif (($n = count($ids)) == $exp[1] + 1)\n",
		'finding': 'Binary operation "+" between string and 1 results in an error.',
	},
	{
		'name': 'the router gives up with a reason that is a text',
		'file': 'src/class/urirouter.php',
		'fixed': "\t/**\n"
				"\t * Give up: the router cannot work without a rule.\n"
				"\t *\n"
				"\t * @param string $str The reason of the failure.\n"
				"\t */\n"
				"\tprivate function aband(string $str): never\n",
		'broken': "\tprivate function aband($str)\n",
		'finding': 'Method UriRouter::aband() has no return type specified.',
	},
	{
		'name': 'the pages of a search are known before they are counted',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t$spages\t\t= [];\n"
				"\t\t$q_spages\t= [];\n"
				"\t\t$p_ids\t\t= [];\n",
		'broken': "\t\t$spages\t\t= [];\n"
				"\t\t$p_ids\t\t= [];\n",
		'finding': 'Variable $q_spages might not be defined.',
	},
	{
		'name': 'the source of a picture is not read twice',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t'src'\t\t=> $src,\n",
		'broken': "\t\t\t'src'\t\t=> $src ?? null,\n",
		'finding': 'Variable $src on left side of ?? always exists and is not nullable.',
	},
	{
		'name': 'the name of the page of the request is known',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t$unwrap_tag = '/' . $untag . '/';\n",
		'broken': "\t\t\t$unwrap_tag = '/' . ($untag ?? '') . '/';\n",
		'finding': 'Variable $untag on left side of ?? always exists and is not nullable.',
	},
	{
		'name': 'the path of the parent of a handler does not count a name that was never set',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t\t// Strip the handler part (works with leading _)\n"
				"\t\t\t\t$unwrap_tag = rtrim($unwrap_tag, '/');\n",
		'broken': "\t\t\t\t// Count how many extra levels we need to go up\n"
				"\t\t\t\t$_ptag ??= '';\n"
				"\t\t\t\t$co = mb_substr_count($_ptag, '/') - mb_substr_count($ptag, '/');\n"
				"\n"
				"\t\t\t\tfor ($i = 0; $i < $co; $i++)\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t$unwrap_tag = mb_substr($unwrap_tag, 0, mb_strrpos($unwrap_tag, '/'));\n"
				"\t\t\t\t}\n"
				"\n"
				"\t\t\t\t// Strip the handler part (works with leading _)\n"
				"\t\t\t\t$unwrap_tag = rtrim($unwrap_tag, '/');\n",
		'finding': '$_ptag',
	},
	{
		'name': 'the template of a link is known before it is used',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t$scale\t\t\t= '';\n"
				"\t\t$tpl\t\t\t= '';\n"
				"\t\t$video_link\t\t= false;\n",
		'broken': "\t\t$scale\t\t\t= '';\n"
				"\t\t$video_link\t\t= false;\n",
		'finding': 'Variable $tpl might not be defined.',
	},
	{
		'name': 'the sections of a body are known before they are read',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t$n = 0;\n"
				"\t\t$p = [];\t// the sections of the body\n"
				"\n"
				"\t\tforeach ($_body as $i => $value)\n",
		'broken': "\t\t$n = 0;\n"
				"\n"
				"\t\tforeach ($_body as $i => $value)\n",
		'finding': 'Variable $p might not be defined.',
	},
	{
		'name': 'the level of the section of the caller is known before it is compared',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t$__body = [];\n"
				"\n"
				"\t\t// The level of the section of the caller: the level of a section that\n"
				"\t\t// is deeper than the section of the caller is compared with it.\n"
				"\t\t$h_level = 0;\n"
				"\n"
				"\t\tforeach ($p as $sec => $value)\n",
		'broken': "\t\t$__body = [];\n"
				"\n"
				"\t\tforeach ($p as $sec => $value)\n",
		'finding': 'Variable $h_level might not be defined.',
	},
	{
		'name': 'the privileges of the pages that are read are known before they are quoted',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t$default_privileges\t= ['read', 'write', 'create', 'upload', 'comment'];\n"
				"\t\t\t$q_privilege\t\t\t= [];\n"
				"\n"
				"\t\t\tforeach ($privileges as $privilege)\n",
		'broken': "\t\t\t$default_privileges\t= ['read', 'write', 'create', 'upload', 'comment'];\n"
				"\n"
				"\t\t\tforeach ($privileges as $privilege)\n",
		'finding': 'Variable $q_privilege might not be defined.',
	},
	{
		'name': 'the name of the page of the access mode may be empty',
		'file': 'src/class/wacko.php',
		'fixed': "\tfunction show_access_mode(?int $page_id = null, ?string $tag = null, string $privilege = 'read'): string\n"
				"\t{\n"
				"\t\t$page_id\t??= $this->page['page_id']\t?? null;\n"
				"\t\t$tag\t\t??= $this->page['tag']\t\t?? '';\n",
		'broken': "\tfunction show_access_mode(?int $page_id = null, string $tag = '', string $privilege = 'read'): string\n"
				"\t{\n"
				"\t\t$page_id\t??= $this->page['page_id']\t?? null;\n"
				"\t\t$tag\t\t??= $this->page['tag']\t\t?? null;\n",
		'finding': 'Variable $tag on left side of ??= always exists and is not nullable.',
	},
	{
		'name': 'the table of the links of a page is empty when the page is done',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t// The link table of the page is done: the core does not track\n"
				"\t\t\t// the links any more (the property is empty, not undefined:\n"
				"\t\t\t// a class that extends the core may hook it).\n"
				"\t\t\t$this->linktable = null;\n",
		'broken': "\t\t\tunset($this->linktable);\n",
		'finding': 'linktable',
	},
	{
		'name': 'the message of an unknown name is nothing',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// NB: must return NULL if no translation available, it's API\n"
				"\t\treturn null;\n"
				"\t}\n",
		'broken': "\t\t// NB: must return NULL if no translation available, it's API\n"
				"\t}\n",
		'finding': 'return statement is missing',
	},
	{
		'name': 'the configuration of the wiki is not an array of a map',
		'file': 'src/class/wacko.php',
		'fixed': "\t/**\n"
				"\t * The engine of the wiki.\n"
				"\t *\n"
				"\t * @param Settings\t$config\tThe configuration of the wiki.\n"
				"\t * @param Http\t\t$http\t\tThe response layer of the wiki.\n"
				"\t */\n",
		'broken': "\t/**\n"
				"\t * The engine of the wiki.\n"
				"\t *\n"
				"\t * @param array\t\t$config\tThe configuration of the wiki.\n"
				"\t * @param Http\t\t$http\t\tThe response layer of the wiki.\n"
				"\t */\n",
		'finding': 'Cannot access property $table_prefix on array.',
	},
	{
		'name': 'the description of a file may be missing',
		'file': 'src/class/wacko.php',
		'fixed': "\t* @return array<string, mixed>|false\tThe description of the file, false when the file is not there\n",
		'broken': "\t* @return array File description array\n",
		'finding': 'Method Wacko::check_file_record() return type has no value type specified in iterable type array.',
	},
	{
		'name': 'the cache of a page is a flag and not a number',
		'file': 'src/class/wacko.php',
		'fixed': "\t* @param bool\t\t$cache\t\t\tIf LOAD_CACHE then tries to load page from cache, if LOAD_NOCACHE - then doesn't.\n"
				"\t* @param bool\t\t$metadata_only\tIf LOAD_ALL loads all page fields including page body, if LOAD_META - only page_meta fields.\n",
		'broken': "\t* @param int\t\t$cache\t\t\tIf LOAD_CACHE then tries to load page from cache, if LOAD_NOCACHE - then doesn't.\n"
				"\t* @param int\t\t$metadata_only\tIf LOAD_ALL loads all page fields including page body, if LOAD_META - only page_meta fields.\n",
		'finding': 'PHPDoc tag @param for parameter $cache with type int is incompatible with native type bool|null.',
	},
	{
		'name': 'the external links are read for a list of pages',
		'file': 'src/class/wacko.php',
		'fixed': "\t * @param list<int>|null\t$page_ids\tThe ids of the pages, null for all of them.\n",
		'broken': "\t * @param int\t$page_ids\tThe ids of the pages, null for all of them.\n",
		'finding': 'Method Wacko::load_external_links() has parameter $page_ids with no value type specified in iterable type array.',
	},
	{
		'name': 'the referrers are read for a list of pages',
		'file': 'src/class/wacko.php',
		'fixed': "\t* @param list<int>|null $page_ids\n",
		'broken': "\t* @param int $page_ids\n",
		'finding': 'Method Wacko::load_referrers() has parameter $page_ids with no value type specified in iterable type array.',
	},
	{
		'name': 'a small change of a page is a flag and not a number',
		'file': 'src/class/wacko.php',
		'fixed': "\t * @param bool\t\t$minor_edit\t\tminor edit\n",
		'broken': "\t * @param int\t\t$minor_edit\t\tminor edit\n",
		'finding': 'minor_edit',
	},
	{
		'name': 'the text of a WikiWord is always a text',
		'file': 'src/class/wacko.php',
		'fixed': "\t* @return\tstring\t\t\t\tText with Wiki Words\n",
		'broken': "\t* @return\tstring|null\t\t\tText with Wiki Words\n",
		'finding': 'PHPDoc tag @return with type string|null is not subtype of native type string.',
	},
	{
		'name': 'the replacement of a section is an array or nothing',
		'file': 'src/class/wacko.php',
		'fixed': "\tfunction extract_sections(string $body, int $section_id, string $mode, array|false $new_section = false): ?array\n",
		'broken': "\tfunction extract_sections(string $body, int $section_id, string $mode, array|false $new_section = ''): ?array\n",
		'finding': "Default value of the parameter #4 $new_section ('') of method Wacko::extract_sections() is incompatible with type array<string, mixed>|false.",
	},
	{
		'name': 'the name of the page of the menu is a text',
		'file': 'src/class/wacko.php',
		'fixed': "\t * @param string\t\t\t$tag\n",
		'broken': "\t * @param bool\t\t\t$tag\n",
		'finding': 'PHPDoc tag @param for parameter $tag with type bool is incompatible with native type string.',
	},
]


def run_analyser(paths: list) -> tuple:
	"""Run the analyser of the wiki on the given files and return its exit code and its answer."""
	try:
		result = subprocess.run(
			[str(PHPSTAN), 'analyse', '-c', '../phpstan.neon.dist', '--no-progress',
			 '--error-format=raw', '--memory-limit=1G'] + paths,
			cwd=ROOT / 'src',
			stdout=subprocess.PIPE,
			stderr=subprocess.STDOUT,
			text=True,
			timeout=900,
		)
	except subprocess.TimeoutExpired:
		# The analyser does not end: it does not pass.
		return 1, 'the analyser did not end'

	return result.returncode, result.stdout


def run_test(test: str) -> tuple:
	"""Run a test of the suite and return its exit code and its answer."""
	try:
		result = subprocess.run(
			[str(PHPUNIT), '--filter', test],
			cwd=ROOT,
			stdout=subprocess.PIPE,
			stderr=subprocess.STDOUT,
			text=True,
			timeout=900,
		)
	except subprocess.TimeoutExpired:
		# The test does not end: it does not pass.
		return 1, 'the test did not end'

	return result.returncode, result.stdout


def replacements(fix: dict) -> list:
	"""The pairs of texts that undo the fix."""
	if 'pairs' in fix:
		return fix['pairs']

	return [(fix['fixed'], fix['broken'])]


def findings(fix: dict) -> list:
	"""The texts that the answer of the analyser has to hold."""
	if isinstance(fix['finding'], list):
		return fix['finding']

	return [fix['finding']]


def paths_of(fix: dict) -> list:
	"""The files that the analyser has to read to find the defect of the fix."""
	if 'paths' in fix:
		return fix['paths']

	# The path of the file of the fix, relative to the directory of the
	# sources: the analyser stands in that directory.
	return [fix['file'][len('src/'):]]


def verify(fix: dict) -> bool:
	"""Undo a fix, run the analyser (or the test) and restore the file."""
	path = ROOT / fix['file']
	original = path.read_text(encoding='utf-8')
	pairs = replacements(fix)

	for fixed, _ in pairs:
		if fixed not in original:
			print(f"  SKIP  {fix['name']}: the fix is not in {fix['file']}")

			return False

	broken = original

	for fixed, undo in pairs:
		broken = broken.replace(fixed, undo, 1)

	path.write_text(broken, encoding='utf-8')

	try:
		if 'test' in fix:
			# The fix is guarded by a test of the suite: the test has to fail
			# without the fix.
			code, output = run_test(fix['test'])
			guard = f"the test {fix['test']}"
		else:
			code, output = run_analyser(paths_of(fix))
			guard = 'the analyser'
	finally:
		path.write_text(original, encoding='utf-8')

	if code == 0:
		print(f"  FAIL  {fix['name']}: {guard} passes without the fix")

		return False

	if 'test' not in fix:
		if not any(finding in output for finding in findings(fix)):
			print(f"  FAIL  {fix['name']}: the analyser does not report {findings(fix)}")
			print('        ' + output.replace('\n', '\n        ').rstrip())

			return False

		print(f"  ok    {fix['name']}: the analyser reports the defect without the fix")

		return True

	print(f"  ok    {fix['name']}: the test fails without the fix")

	return True


def main() -> int:
	if not PHPSTAN.exists():
		print(f"PHPStan is not installed: {PHPSTAN}")

		return 1

	print(f"Verification of the fixes of the stage 14 in {ROOT}")

	failed = 0

	for fix in FIXES:
		if not verify(fix):
			failed += 1

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")

		return 1

	print(f"All {len(FIXES)} fixes of the stage 14 are guarded.")

	return 0


if __name__ == '__main__':
	sys.exit(main())
