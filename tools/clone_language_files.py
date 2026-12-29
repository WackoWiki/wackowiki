#!/usr/bin/env python3

"""
Create the files of the message sets of a new language from the English ones.

The script copies the English file of every message set into the file of the
language and writes the settings of the language (the English name, the
endonym, the code, the direction of the text and the locale) into it. The
values of the messages stay English: the translator replaces them.

Usage:

	python3 tools/clone_language_files.py be ka kk sk sl
"""

import re
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SRC = ROOT / 'src'

# The settings of the languages: the English name of the language, the name of
# the language in the language itself (the endonym), the locale and the format
# of the dates.
LANGUAGES = {
	'be': {
		'english': 'Belarusian',
		'name': 'Беларуская',
		'locale': 'be_BY',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'ka': {
		'english': 'Georgian',
		'name': 'ქართული',
		'locale': 'ka_GE',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'kk': {
		'english': 'Kazakh',
		'name': 'Қазақ тілі',
		'locale': 'kk_KZ',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'sk': {
		'english': 'Slovak',
		'name': 'Slovenčina',
		'locale': 'sk_SK',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'sl': {
		'english': 'Slovenian',
		'name': 'Slovenščina',
		'locale': 'sl_SI',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'uz': {
		'english': 'Uzbek',
		'name': 'Oʻzbekcha',
		'locale': 'uz_UZ',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'az': {
		'english': 'Azerbaijani',
		'name': 'Azərbaycanca',
		'locale': 'az_AZ',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'kn': {
		'english': 'Kannada',
		'name': 'ಕನ್ನಡ',
		'locale': 'kn_IN',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'ms': {
		'english': 'Malay',
		'name': 'Bahasa Melayu',
		'locale': 'ms_MY',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'ml': {
		'english': 'Malayalam',
		'name': 'മലയാളം',
		'locale': 'ml_IN',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'si': {
		'english': 'Sinhalese',
		'name': 'සිංහල',
		'locale': 'si_LK',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'te': {
		'english': 'Telugu',
		'name': 'తెలుగు',
		'locale': 'te_IN',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'mr': {
		'english': 'Marathi',
		'name': 'मराठी',
		'locale': 'mr_IN',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'mg': {
		'english': 'Malagasy',
		'name': 'Malagasy',
		'locale': 'mg_MG',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'af': {
		'english': 'Afrikaans',
		'name': 'Afrikaans',
		'locale': 'af_ZA',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'ca': {
		'english': 'Catalan',
		'name': 'Català',
		'locale': 'ca_ES',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'gl': {
		'english': 'Galician',
		'name': 'Galego',
		'locale': 'gl_ES',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'sq': {
		'english': 'Albanian',
		'name': 'Shqip',
		'locale': 'sq_AL',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'lt': {
		'english': 'Lithuanian',
		'name': 'Lietuvių',
		'locale': 'lt_LT',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'lv': {
		'english': 'Latvian',
		'name': 'Latviešu',
		'locale': 'lv_LV',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'mk': {
		'english': 'Macedonian',
		'name': 'Македонски',
		'locale': 'mk_MK',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'is': {
		'english': 'Icelandic',
		'name': 'Íslenska',
		'locale': 'is_IS',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'eu': {
		'english': 'Basque',
		'name': 'Euskara',
		'locale': 'eu_ES',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'km': {
		'english': 'Khmer',
		'name': 'ខ្មែរ',
		'locale': 'km_KH',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
	'ku': {
		'english': 'Kurdish',
		'name': 'Kurdî',
		'locale': 'ku_TR',
		'dir': 'ltr',
		'date': 'dd.MM.y',
	},
}


def set_value(text: str, key: str, value: str) -> str:
	"""The value of a key of a message set, whatever the space around it."""
	return re.sub(
		r"('" + re.escape(key) + r"'\s*=>\s*)'[^']*'",
		lambda match: match.group(1) + "'" + value + "'",
		text,
		count=1,
	)


def wacko_file(lang: str) -> None:
	"""The message set of the wiki in the language."""
	settings = LANGUAGES[lang]
	text = (SRC / 'lang/wacko.en.php').read_text(encoding='utf-8')

	text = set_value(text, 'name', settings['english'])
	text = set_value(text, 'endonym', settings['name'])
	text = set_value(text, 'code', lang)
	text = set_value(text, 'locale', settings['locale'])
	text = set_value(text, 'dir', settings['dir'])

	# The format of the dates: the English file holds the three formats, the
	# file of the language holds the one of the language.
	text = re.sub(
		r"'date_formats'\t => \[\n(?:.*\n)*?\t\],",
		"'date_formats'\t => [\n"
		+ f"\t\t'default'\t=> '{settings['date']}',\n"
		+ f"\t\t'dmy'\t\t=> '{settings['date']}',\n"
		+ "\t\t'mdy'\t\t=> 'MM/dd/y',\n"
		+ "\t],",
		text,
		count=1,
	)

	(SRC / f'lang/wacko.{lang}.php').write_text(text, encoding='utf-8')


def ap_file(lang: str) -> None:
	"""The message set of the administration panel in the language."""
	text = (SRC / 'admin/lang/ap.en.php').read_text(encoding='utf-8')

	(SRC / f'admin/lang/ap.{lang}.php').write_text(text, encoding='utf-8')


def js_file(lang: str) -> None:
	"""The message set of the browser in the language."""
	text = (SRC / 'js/lang/wikiedit.en.js').read_text(encoding='utf-8')

	(SRC / f'js/lang/wikiedit.{lang}.js').write_text(text, encoding='utf-8')


def inserts_file(lang: str) -> None:
	"""The message set of the pages of a new wiki in the language."""
	text = (SRC / 'setup/lang/inserts.en.php').read_text(encoding='utf-8')
	text = set_value(text, 'lang', lang)

	(SRC / f'setup/lang/inserts.{lang}.php').write_text(text, encoding='utf-8')


def installer_file(lang: str) -> None:
	"""The message set of the installer in the language."""
	settings = LANGUAGES[lang]
	text = (SRC / 'setup/lang/installer.en.php').read_text(encoding='utf-8')

	text = set_value(text, 'LangISO', lang)
	text = set_value(text, 'LangLocale', settings['locale'])
	text = set_value(text, 'LangName', settings['name'])
	text = set_value(text, 'LangDir', settings['dir'])

	(SRC / f'setup/lang/installer.{lang}.php').write_text(text, encoding='utf-8')


def main() -> int:
	args = sys.argv[1:]

	if not args:
		print('Usage: python3 tools/clone_language_files.py <language> ...')

		return 1

	for lang in args:
		if lang not in LANGUAGES:
			print(f'{lang}: unknown language')

			return 1

		wacko_file(lang)
		ap_file(lang)
		js_file(lang)
		inserts_file(lang)
		installer_file(lang)

		print(f'{lang}: 5 files created')

	return 0


if __name__ == '__main__':
	sys.exit(main())
