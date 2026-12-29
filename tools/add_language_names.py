#!/usr/bin/env python3

"""
Add the new languages to the array of the names of the languages.

Every language file of the wiki holds an array with the name of every
language of the wiki in the language of the file. The script adds the
languages that the file does not know yet (the names are the names of the
languages in the language of the file) and keeps the order of the array.

Usage:

	python3 tools/add_language_names.py
"""

import re
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SRC = ROOT / 'src'

# The order of the names of the languages in the array.
ORDER = [
	'af', 'ar', 'az', 'be', 'bg', 'bn', 'ca', 'cs', 'da', 'de', 'el', 'en',
	'es', 'et', 'eu', 'fa', 'fi', 'fr', 'ga', 'gl', 'hi', 'hr', 'hu', 'id',
	'is', 'it', 'ja', 'ka', 'kk', 'km', 'kn', 'ko', 'ku', 'lt', 'lv', 'mg',
	'mk', 'ml', 'mr', 'ms', 'nl', 'no', 'pl', 'pt', 'pt-br', 'ro', 'ru', 'si',
	'sk', 'sl', 'sq', 'sv', 'sw', 'ta', 'te', 'th', 'tr', 'uk', 'uz', 'vi',
	'zh', 'zh-tw',
]

# The names of the languages in every language of the wiki.
NAMES = {
	'ar': {
		'be': 'البيلاروسية', 'bn': 'البنغالية', 'ga': 'الأيرلندية',
		'ka': 'الجورجية', 'kk': 'الكازاخية', 'sk': 'السلوفاكية',
		'sl': 'السلوفينية', 'sw': 'السواحيلية',
	},
	'bg': {
		'be': 'Беларуски', 'bn': 'Бенгали', 'ga': 'Ирландски',
		'ka': 'Грузински', 'kk': 'Казашки', 'sk': 'Словашки',
		'sl': 'Словенешки', 'sw': 'Суахили',
	},
	'bn': {
		'be': 'বেলারুশীয়', 'bn': 'বাংলা', 'ga': 'আইরিশ',
		'ka': 'জর্জিয়ান', 'kk': 'কাজাখ', 'sk': 'স্লোভাকীয়',
		'sl': 'স্লোভেনীয়', 'sw': 'সোয়াহিলী',
	},
	'cs': {
		'be': 'běloruský', 'bn': 'bengálština', 'ga': 'irština',
		'ka': 'gruzínský', 'kk': 'kazašský', 'sk': 'slovenský',
		'sl': 'slovinský', 'sw': 'swahilština',
	},
	'da': {
		'be': 'hviderussisk', 'bn': 'bengali', 'ga': 'irsk',
		'ka': 'georgisk', 'kk': 'kasakhisk', 'sk': 'slovakisk',
		'sl': 'slovenskisk', 'sw': 'swahili',
	},
	'de': {
		'be': 'Weißrussisch', 'bn': 'Bengalisch', 'ga': 'Irisch',
		'ka': 'Georgisch', 'kk': 'Kasachisch', 'sk': 'Slowakisch',
		'sl': 'Slowenisch', 'sw': 'Suaheli',
	},
	'el': {
		'be': 'Λευκορωσία', 'bn': 'Μπενγκαλικά', 'ga': 'Ιρλανδικά',
		'ka': 'Γεωργία', 'kk': 'Καζακστάν', 'sk': 'Σλοβακία',
		'sl': 'Σλοβενία', 'sw': 'Σουαχίλι',
	},
	'en': {
		'be': 'Belarusian', 'bn': 'Bengali', 'ga': 'Irish',
		'ka': 'Georgian', 'kk': 'Kazakh', 'sk': 'Slovak',
		'sl': 'Slovenian', 'sw': 'Swahili',
	},
	'es': {
		'be': 'bielorruso', 'bn': 'bengalí', 'ga': 'irlandés',
		'ka': 'georgiano', 'kk': 'kazajo', 'sk': 'eslovaco',
		'sl': 'esloveno', 'sw': 'suajili',
	},
	'et': {
		'be': 'valgevene', 'bn': 'bengali', 'ga': 'iiri',
		'ka': 'gruusia', 'kk': 'kasahhi', 'sk': 'slovaki',
		'sl': 'slaavi', 'sw': 'swahili',
	},
	'fa': {
		'be': 'بلاروسی', 'bn': 'بنگالی', 'ga': 'ایرلندی',
		'ka': 'گرجی', 'kk': 'قزاقستانی', 'sk': 'اسلواکی',
		'sl': 'اسلوونیایی', 'sw': 'سواحیلی',
	},
	'fi': {
		'be': 'valkovenä', 'bn': 'bengali', 'ga': 'iiri',
		'ka': 'georgialainen', 'kk': 'kazakki', 'sk': 'slovakki',
		'sl': 'slovenialainen', 'sw': 'swahili',
	},
	'fr': {
		'be': 'biélorusse', 'bn': 'bengali', 'ga': 'irlandais',
		'ka': 'géorgien', 'kk': 'kazakh', 'sk': 'slovaque',
		'sl': 'slovène', 'sw': 'swahili',
	},
	'ga': {
		'be': 'Béalarusach', 'bn': 'Beangála', 'ga': 'Gaeilge',
		'ka': 'Georgia', 'kk': 'Kazachstán', 'sk': 'Slovákach',
		'sl': 'Slóvenach', 'sw': 'Swáili',
	},
	'hi': {
		'be': 'बेलारूशी', 'bn': 'बंगाली', 'ga': 'आयरिश',
		'ka': 'जॉर्जियन', 'kk': 'कज़ाख', 'sk': 'स्लोवाक',
		'sl': 'स्लोवेनियन', 'sw': 'स्वाहिली',
	},
	'hr': {
		'be': 'Bjelorusija', 'bn': 'Bengalski', 'ga': 'Irski',
		'ka': 'Gruzija', 'kk': 'Kazahstan', 'sk': 'Slovačka',
		'sl': 'Slovenija', 'sw': 'swahili',
	},
	'hu': {
		'be': 'fehérorosz', 'bn': 'bengáli', 'ga': 'ír',
		'ka': 'grüz', 'kk': 'kazah', 'sk': 'szlovák',
		'sl': 'szlovén', 'sw': 'szuahéli',
	},
	'id': {
		'be': 'Belarus', 'bn': 'Bengali', 'ga': 'Irlandia',
		'ka': 'Georgia', 'kk': 'Kazakh', 'sk': 'Slovakia',
		'sl': 'Slovenia', 'sw': 'Swahili',
	},
	'it': {
		'be': 'bielorusso', 'bn': 'bengalese', 'ga': 'irlandese',
		'ka': 'georgiano', 'kk': 'kazako', 'sk': 'slovacco',
		'sl': 'sloveno', 'sw': 'swahili',
	},
	'ja': {
		'be': 'ベラルーシ語', 'bn': 'ベンガル語', 'ga': 'アイルランド語',
		'ka': 'ジョージア語', 'kk': 'カザフ語', 'sk': 'スロバキア語',
		'sl': 'スロベニア語', 'sw': 'スワヒリ語',
	},
	'ko': {
		'be': '벨라루스어', 'bn': '벵골어', 'ga': '아일랜드어',
		'ka': '조지아어', 'kk': '카자흐어', 'sk': '슬로바키아어',
		'sl': '슬로베니아어', 'sw': '스와힐리어',
	},
	'nl': {
		'be': 'Wit-Russisch', 'bn': 'Bengali', 'ga': 'Iers',
		'ka': 'Georgisch', 'kk': 'Kazaks', 'sk': 'Slowaaks',
		'sl': 'Sloveens', 'sw': 'Swahili',
	},
	'no': {
		'be': 'Hvitrusland', 'bn': 'bengali', 'ga': 'irsk',
		'ka': 'Georgisk', 'kk': 'Kasakhisk', 'sk': 'Slovakisk',
		'sl': 'Slovenskisk', 'sw': 'swahili',
	},
	'pl': {
		'be': 'białoruski', 'bn': 'bengalski', 'ga': 'irlandzki',
		'ka': 'gruziński', 'kk': 'kazachski', 'sk': 'słowacki',
		'sl': 'słoweński', 'sw': 'suahili',
	},
	'pt': {
		'be': 'bielorrusso', 'bn': 'bengali', 'ga': 'irlandês',
		'ka': 'georgiano', 'kk': 'cazaco', 'sk': 'eslovaco',
		'sl': 'esloveno', 'sw': 'suaíli',
	},
	'pt-br': {
		'be': 'bielorrusso', 'bn': 'bengali', 'ga': 'irlandês',
		'ka': 'georgiano', 'kk': 'cazaco', 'sk': 'eslovaco',
		'sl': 'esloveno', 'sw': 'suaíli',
	},
	'ro': {
		'be': 'Belarusiană', 'bn': 'bengaleză', 'ga': 'irlandeză',
		'ka': 'Georgiază', 'kk': 'Kazahstană', 'sk': 'Slovacă',
		'sl': 'Slovenă', 'sw': 'swahili',
	},
	'ru': {
		'be': 'белорусский', 'bn': 'бенгальский', 'ga': 'ирландский',
		'ka': 'грузинский', 'kk': 'казахский', 'sk': 'словацкий',
		'sl': 'словенский', 'sw': 'суахили',
	},
	'sv': {
		'be': 'Vitrysk', 'bn': 'bengali', 'ga': 'irländsk',
		'ka': 'Georgisk', 'kk': 'Kazakisk', 'sk': 'Slovakisk',
		'sl': 'Slovenskisk', 'sw': 'swahili',
	},
	'sw': {
		'be': 'Belarusian', 'bn': 'Kibengali', 'ga': 'Kiairish',
		'ka': 'Kijiji', 'kk': 'Kazaki', 'sk': 'Slovaki',
		'sl': 'Sloveni', 'sw': 'Kiswahili',
	},
	'ta': {
		'be': 'பெலாரஷ்', 'bn': 'பெங்காலி', 'ga': 'அயர்லாந்து',
		'ka': 'ஜார்ஜியா', 'kk': 'கஜக்', 'sk': 'ஸ்லோவாக்',
		'sl': 'ஸ்ளோவேனியா', 'sw': 'ஸ்வாஹிலி',
	},
	'th': {
		'be': 'เบลารุซ', 'bn': 'เบงกาลี', 'ga': 'ไอริช',
		'ka': 'จอร์เจีย', 'kk': 'คาซัก', 'sk': 'สโลวัก',
		'sl': 'สโลเวเนีย', 'sw': 'สวาฮิลี',
	},
	'tr': {
		'be': 'Belarusçe', 'bn': 'Bengalce', 'ga': 'İrlandaca',
		'ka': 'Gürcüce', 'kk': 'Kazakça', 'sk': 'Slovakça',
		'sl': 'Slovence', 'sw': 'Svahili',
	},
	'uk': {
		'be': 'Білоруська', 'bn': 'Бенгальська', 'ga': 'Ірландська',
		'ka': 'Грузинська', 'kk': 'Казахська', 'sk': 'Словацька',
		'sl': 'Словенська', 'sw': 'Суахілі',
	},
	'vi': {
		'be': 'Belarus', 'bn': 'Bengali', 'ga': 'Ireland',
		'ka': 'Georgia', 'kk': 'Kazakhstan', 'sk': 'Slovakia',
		'sl': 'Slovenia', 'sw': 'Swahili',
	},
	'zh': {
		'be': '白俄罗斯语', 'bn': '孟加拉语', 'ga': '爱尔兰语',
		'ka': '格鲁吉亚语', 'kk': '哈萨克语', 'sk': '斯洛伐克语',
		'sl': '斯洛文尼亚语', 'sw': '斯瓦希里语',
	},
	'zh-tw': {
		'be': '白羅斯語', 'bn': '孟加拉語', 'ga': '愛爾蘭語',
		'ka': '格魯吉亞語', 'kk': '哈薩克語', 'sk': '斯洛伐克語',
		'sl': '斯洛維尼亞語', 'sw': '斯瓦希里語',
	},
	# The languages that the wiki speaks now.
	'be': {
		'be': 'Беларуская', 'bn': 'Бенгалі', 'ga': 'Ірландская',
		'ka': 'Грузінская', 'kk': 'Казахская', 'sk': 'Словацкая',
		'sl': 'Славенская', 'sw': 'Суахілі',
	},
	'ka': {
		'be': 'ბელორუსი', 'bn': 'ბენგალი', 'ga': 'ირლანდია',
		'ka': 'ქართული', 'kk': 'ყაზახი', 'sk': 'სლოვაკია',
		'sl': 'სლოვენია', 'sw': 'სუაჰილი',
	},
	'kk': {
		'be': 'Беларусь', 'bn': 'Бенгал', 'ga': 'Ирландия',
		'ka': 'Грузия', 'kk': 'Қазақ тілі', 'sk': 'Словакия',
		'sl': 'Словения', 'sw': 'Суахили',
	},
	'sk': {
		'be': 'Bielorusko', 'bn': 'Bengálčina', 'ga': 'Írsko',
		'ka': 'Gruzínsko', 'kk': 'Kazachstan', 'sk': 'Slovenčina',
		'sl': 'Slovenija', 'sw': 'Swahili',
	},
	'sl': {
		'be': 'Belorusija', 'bn': 'Bengalščina', 'ga': 'Irlanda',
		'ka': 'Gruzija', 'kk': 'Kazahstan', 'sk': 'Slovaška',
		'sl': 'Slovenščina', 'sw': 'Swahili',
	},
}

# The names of the languages that the wiki speaks now (the second wave:
# Uzbek, Azerbaijani, Kannada, Malay, Malayalam, Sinhalese, Telugu,
# Marathi and Malagasy) in every language of the wiki.
MORE_NAMES = {
	'ar': {
		'uz': 'أوزبكستانية',
		'az': 'الأذربيجانية',
		'kn': 'الكندية',
		'ms': 'الملايوية',
		'ml': 'المالايالامية',
		'si': 'السينهالينية',
		'te': 'التيلوغية',
		'mr': 'الماراثية',
		'mg': 'المالاغاشية',
	},
	'az': {
		'uz': 'Özbəkca',
		'az': 'Azərbaycanca',
		'kn': 'Kannadaca',
		'ms': 'Malayca',
		'ml': 'Malayalamca',
		'si': 'Sinhalca',
		'te': 'Telugca',
		'mr': 'Maratca',
		'mg': 'Malagasyca',
	},
	'be': {
		'uz': 'Узбекская',
		'az': 'Азербайджанская',
		'kn': 'Каннада',
		'ms': 'Малайская',
		'ml': 'Малаяламская',
		'si': 'Сінгалская',
		'te': 'Тэлугу',
		'mr': 'Маратхі',
		'mg': 'Малагасійская',
	},
	'bg': {
		'uz': 'Узбекски',
		'az': 'Азербайджански',
		'kn': 'Каннада',
		'ms': 'Малайски',
		'ml': 'Малаяламски',
		'si': 'Сингалски',
		'te': 'Телугу',
		'mr': 'Маратхи',
		'mg': 'Малагасийски',
	},
	'bn': {
		'uz': 'উজবেক',
		'az': 'আজারবাইজান',
		'kn': 'কন্নড়',
		'ms': 'মালয়',
		'ml': 'মালয়ালম',
		'si': 'সিংহলী',
		'te': 'তেলুগু',
		'mr': 'মারাঠি',
		'mg': 'মালাগাসি',
	},
	'cs': {
		'uz': 'uzbekština',
		'az': 'azerbajdžanština',
		'kn': 'Kannada',
		'ms': 'malajština',
		'ml': 'malayalamština',
		'si': 'sinhalština',
		'te': 'Telugu',
		'mr': 'Marathi',
		'mg': 'Malagasy',
	},
	'da': {
		'uz': 'usbekisk',
		'az': 'aserbajdzisk',
		'kn': 'kannada',
		'ms': 'malajisk',
		'ml': 'malayalam',
		'si': 'singalesisk',
		'te': 'telugu',
		'mr': 'marathi',
		'mg': 'malagasy',
	},
	'de': {
		'uz': 'Usbekisch',
		'az': 'Aserbaidschanisch',
		'kn': 'Kannada',
		'ms': 'Malaiisch',
		'ml': 'Malayalam',
		'si': 'Singhalesisch',
		'te': 'Telugu',
		'mr': 'Marathi',
		'mg': 'Malagasy',
	},
	'el': {
		'uz': 'Ουζμπεκικά',
		'az': 'Αζερμπαϊτζιανά',
		'kn': 'Καννάτα',
		'ms': 'Μαλαγιά',
		'ml': 'Μαλαγιάλαμ',
		'si': 'Σινχαλέζικα',
		'te': 'Τελούγκου',
		'mr': 'Μαραθί',
		'mg': 'Μαλαγάσι',
	},
	'en': {
		'uz': 'Uzbek',
		'az': 'Azerbaijani',
		'kn': 'Kannada',
		'ms': 'Malay',
		'ml': 'Malayalam',
		'si': 'Sinhalese',
		'te': 'Telugu',
		'mr': 'Marathi',
		'mg': 'Malagasy',
	},
	'es': {
		'uz': 'uzbeko',
		'az': 'azerbaiyano',
		'kn': 'kannada',
		'ms': 'malayo',
		'ml': 'malayalam',
		'si': 'sinhala',
		'te': 'telugu',
		'mr': 'marati',
		'mg': 'malagasy',
	},
	'et': {
		'uz': 'usbeki',
		'az': 'aserbaidžaani',
		'kn': 'kannada',
		'ms': 'malai',
		'ml': 'malayalami',
		'si': 'sinhala',
		'te': 'telugu',
		'mr': 'marathi',
		'mg': 'malagasi',
	},
	'fa': {
		'uz': 'ازبکی',
		'az': 'آذربایجانی',
		'kn': 'کنادی',
		'ms': 'ملایی',
		'ml': 'ملایالمی',
		'si': 'سینهالی',
		'te': 'تلوگو',
		'mr': 'مارathi',
		'mg': 'ملاگاسی',
	},
	'fi': {
		'uz': 'uzbekki',
		'az': 'azerbaidžani',
		'kn': 'kannada',
		'ms': 'malai',
		'ml': 'malajalam',
		'si': 'sinhala',
		'te': 'telugu',
		'mr': 'marathi',
		'mg': 'malagasy',
	},
	'fr': {
		'uz': 'Ouzbek',
		'az': 'Azéri',
		'kn': 'Kannada',
		'ms': 'Malais',
		'ml': 'Malayalam',
		'si': 'Singhalais',
		'te': 'Telugu',
		'mr': 'Marathi',
		'mg': 'Malgache',
	},
	'ga': {
		'uz': 'Uzbécis',
		'az': 'Aiséiris',
		'kn': 'Cannada',
		'ms': 'Malaí',
		'ml': 'Malaíalam',
		'si': 'Siáilís',
		'te': 'Teileagú',
		'mr': 'Maráthí',
		'mg': 'Malagáis',
	},
	'hi': {
		'uz': 'उज़्बेक',
		'az': 'अज़रबैजानी',
		'kn': 'कन्नड़',
		'ms': 'मलय',
		'ml': 'मलयालम',
		'si': 'सिंहली',
		'te': 'तेलुगु',
		'mr': 'मराठी',
		'mg': 'मलागासी',
	},
	'hr': {
		'uz': 'Uzbečki',
		'az': 'Azerbajdžanski',
		'kn': 'Kannada',
		'ms': 'Malajski',
		'ml': 'Malayalam',
		'si': 'Sinhala',
		'te': 'Telugu',
		'mr': 'Marathi',
		'mg': 'Malagasi',
	},
	'hu': {
		'uz': 'üzbég',
		'az': 'azeri',
		'kn': 'kannada',
		'ms': 'maláj',
		'ml': 'malayalam',
		'si': 'sinhala',
		'te': 'telugu',
		'mr': 'marathi',
		'mg': 'malagasy',
	},
	'id': {
		'uz': 'Uzbek',
		'az': 'Azerbaijan',
		'kn': 'Kannada',
		'ms': 'Melayu',
		'ml': 'Melayalam',
		'si': 'Sinhala',
		'te': 'Telugu',
		'mr': 'Marathi',
		'mg': 'Malagasy',
	},
	'it': {
		'uz': 'uzbeko',
		'az': 'azero',
		'kn': 'kannada',
		'ms': 'malese',
		'ml': 'malayalam',
		'si': 'singalese',
		'te': 'telugu',
		'mr': 'marathi',
		'mg': 'malgache',
	},
	'ja': {
		'uz': 'ウズベク語',
		'az': 'アゼルバイジャン語',
		'kn': 'カンナダ語',
		'ms': 'マレー語',
		'ml': 'マラヤーラム語',
		'si': 'シンハラ語',
		'te': 'テルグ語',
		'mr': 'マラーティー語',
		'mg': 'マラガシー語',
	},
	'ka': {
		'uz': 'უზბეკური',
		'az': 'აზერბაიჯანური',
		'kn': 'ქანადა',
		'ms': 'მალაიური',
		'ml': 'მალაიალამი',
		'si': 'სინჰალური',
		'te': 'ტელუგუ',
		'mr': 'მარათი',
		'mg': 'მალაგაში',
	},
	'kk': {
		'uz': 'Өзбек тілі',
		'az': 'Азербайжан тілі',
		'kn': 'Каннада тілі',
		'ms': 'Малай тілі',
		'ml': 'Малаялам тілі',
		'si': 'Сингал тілі',
		'te': 'Телугу тілі',
		'mr': 'Маратхи тілі',
		'mg': 'Малагаси тілі',
	},
	'kn': {
		'uz': 'ಉಜ್ಬೆಕ್',
		'az': 'ಅಜರ್ಬೈಜಾನ್',
		'kn': 'ಕನ್ನಡ',
		'ms': 'ಮಲಾಯ್',
		'ml': 'ಮಲಯಾಳಂ',
		'si': 'ಸಿಂಹಳ',
		'te': 'తెలుగు',
		'mr': 'ಮರಾಠಿ',
		'mg': 'ಮಲಗಾಶಿ',
	},
	'ko': {
		'uz': '우즈베크어',
		'az': '아제르바이잔어',
		'kn': '칸나다어',
		'ms': '말레이어',
		'ml': '말라얄람어',
		'si': '신할라어',
		'te': '텔루구어',
		'mr': '마라티어',
		'mg': '말라가시어',
	},
	'mg': {
		'uz': 'Ozbek',
		'az': 'Azerbaidjanina',
		'kn': 'Kannada',
		'ms': 'Malay',
		'ml': 'Malayalam',
		'si': 'Sinhala',
		'te': 'Telugu',
		'mr': 'Marathi',
		'mg': 'Malagasy',
	},
	'ml': {
		'uz': 'ഉസ്ബെക്ക്',
		'az': 'അസർബൈജാനി',
		'kn': 'കന്നഡ',
		'ms': 'മലയം',
		'ml': 'മലയാളം',
		'si': 'സിംഹളം',
		'te': 'തെലുഗു',
		'mr': 'മറാഠി',
		'mg': 'മലാഗാസി',
	},
	'mr': {
		'uz': 'उझबेक',
		'az': 'अझरबैजानी',
		'kn': 'कन्नड़',
		'ms': 'मलय',
		'ml': 'मलयाळम',
		'si': 'सिंहली',
		'te': 'तेलुगू',
		'mr': 'मराठी',
		'mg': 'मलागासी',
	},
	'ms': {
		'uz': 'Uzbekistan',
		'az': 'Azerbaijan',
		'kn': 'Kannada',
		'ms': 'Bahasa Melayu',
		'ml': 'Malayalam',
		'si': 'Sinhala',
		'te': 'Telugu',
		'mr': 'Marathi',
		'mg': 'Malagasy',
	},
	'nl': {
		'uz': 'Oezbeeks',
		'az': 'Azerbeidzjaans',
		'kn': 'Kannada',
		'ms': 'Maleis',
		'ml': 'Malayalam',
		'si': 'Sinhala',
		'te': 'Telugu',
		'mr': 'Marathi',
		'mg': 'Malagasy',
	},
	'no': {
		'uz': 'uzbekisk',
		'az': 'aserbajdzisk',
		'kn': 'kannada',
		'ms': 'malayisk',
		'ml': 'malayalam',
		'si': 'singalisk',
		'te': 'telugu',
		'mr': 'marathi',
		'mg': 'malagasy',
	},
	'pl': {
		'uz': 'uzbecki',
		'az': 'azerbejdżański',
		'kn': 'kannada',
		'ms': 'malajski',
		'ml': 'malayalam',
		'si': 'syngaleski',
		'te': 'telugu',
		'mr': 'marathi',
		'mg': 'malgacki',
	},
	'pt': {
		'uz': 'uzbeque',
		'az': 'azerbaijano',
		'kn': 'kannada',
		'ms': 'malaio',
		'ml': 'malayalam',
		'si': 'cingalês',
		'te': 'telugu',
		'mr': 'marati',
		'mg': 'malagaxe',
	},
	'pt-br': {
		'uz': 'uzbeque',
		'az': 'azerbaijano',
		'kn': 'kannada',
		'ms': 'malaio',
		'ml': 'malayalam',
		'si': 'cingalês',
		'te': 'telugu',
		'mr': 'marati',
		'mg': 'malagaxe',
	},
	'ro': {
		'uz': 'uzbecă',
		'az': 'azeră',
		'kn': 'kannada',
		'ms': 'malayeză',
		'ml': 'malayalam',
		'si': 'singaleză',
		'te': 'telugu',
		'mr': 'marathi',
		'mg': 'malgașă',
	},
	'ru': {
		'uz': 'узбекский',
		'az': 'азербайджанский',
		'kn': 'каннада',
		'ms': 'малайский',
		'ml': 'малаяламский',
		'si': 'сингальский',
		'te': 'телугу',
		'mr': 'маратхи',
		'mg': 'малагасийский',
	},
	'si': {
		'uz': 'උස්බෙක්',
		'az': 'අසර්බයිජානි',
		'kn': 'කන්නඩ',
		'ms': 'මැලේ',
		'ml': 'මලයාලම්',
		'si': 'සිංහල',
		'te': 'දෙලුගු',
		'mr': 'මරාථි',
		'mg': 'මැලැගාසි',
	},
	'sk': {
		'uz': 'Uzbekština',
		'az': 'Azerbajdžančina',
		'kn': 'Kannada',
		'ms': 'Malajčina',
		'ml': 'Malayalamčina',
		'si': 'Sinhalčina',
		'te': 'Telugčina',
		'mr': 'Maráthčina',
		'mg': 'Madagaskárčina',
	},
	'sl': {
		'uz': 'Uzbekovski',
		'az': 'Azerbajdžanski',
		'kn': 'Kannada',
		'ms': 'Malajski',
		'ml': 'Malayalam',
		'si': 'Sinhala',
		'te': 'Telugu',
		'mr': 'Marathi',
		'mg': 'Malagasi',
	},
	'sv': {
		'uz': 'uzbekiska',
		'az': 'Azerbajdzjanska',
		'kn': 'kannada',
		'ms': 'malaysiska',
		'ml': 'malayalam',
		'si': 'singhaliska',
		'te': 'telugu',
		'mr': 'marathi',
		'mg': 'malagasy',
	},
	'sw': {
		'uz': 'Kiuzbeki',
		'az': 'Kiazerbaijani',
		'kn': 'Kikannada',
		'ms': 'Kimalay',
		'ml': 'Kimalayalam',
		'si': 'Kisinhala',
		'te': 'Kitelugu',
		'mr': 'Kimarathi',
		'mg': 'Kimalagasi',
	},
	'ta': {
		'uz': 'உஸ்பேக்',
		'az': 'அஜர்பைஜானி',
		'kn': 'கன்னடா',
		'ms': 'மலாய்',
		'ml': 'மலையாளம்',
		'si': 'சிங்களம்',
		'te': 'தெலுங்கு',
		'mr': 'மராத்தி',
		'mg': 'மலகசி',
	},
	'te': {
		'uz': 'ఉజబెక్',
		'az': 'అజర్బైజాన్',
		'kn': 'కన్నడ',
		'ms': 'మలయ్',
		'ml': 'మలయాళం',
		'si': 'సింహళ',
		'te': 'తెలుగు',
		'mr': 'మరాఠి',
		'mg': 'మలాగాసి',
	},
	'th': {
		'uz': 'อุซเบก',
		'az': 'อาเซอร์ไบจัน',
		'kn': 'กันนาดา',
		'ms': 'มลายู',
		'ml': 'มลายาลัม',
		'si': 'สิงหล',
		'te': 'เตลูกู',
		'mr': 'มราฐี',
		'mg': 'มาลากาซี',
	},
	'tr': {
		'uz': 'Özbekçe',
		'az': 'Azerbaycanca',
		'kn': 'Kannada',
		'ms': 'Malayca',
		'ml': 'Malayalamca',
		'si': 'Sinhalaca',
		'te': 'Telugu',
		'mr': 'Maratça',
		'mg': 'Malagasyca',
	},
	'uk': {
		'uz': 'Узбецька',
		'az': 'Азербайджанська',
		'kn': 'Каннада',
		'ms': 'Малайська',
		'ml': 'Малаяламська',
		'si': 'Сінгальська',
		'te': 'Телугу',
		'mr': 'Маратхі',
		'mg': 'Малагасійська',
	},
	'uz': {
		'uz': 'Oʻzbekcha',
		'az': 'Ozarbayjoncha',
		'kn': 'Kannadacha',
		'ms': 'Malaycha',
		'ml': 'Malayalamcha',
		'si': 'Singalcha',
		'te': 'Telugcha',
		'mr': 'Marathcha',
		'mg': 'Malagasycha',
	},
	'vi': {
		'uz': 'Tiếng Uzbek',
		'az': 'Tiếng Azerbaijan',
		'kn': 'Tiếng Kannada',
		'ms': 'Tiếng Mã Lay',
		'ml': 'Tiếng Malayalam',
		'si': 'Tiếng Sinhala',
		'te': 'Tiếng Telugu',
		'mr': 'Tiếng Marathi',
		'mg': 'Tiếng Malagasy',
	},
	'zh': {
		'uz': '乌兹别克语',
		'az': '阿塞拜疆语',
		'kn': '卡纳达语',
		'ms': '马来语',
		'ml': '马拉雅拉姆语',
		'si': '僧伽罗语',
		'te': '泰卢固语',
		'mr': '马拉地语',
		'mg': '马达加斯加语',
	},
	'zh-tw': {
		'uz': '烏茲別克語',
		'az': '亞塞拜然語',
		'kn': '卡納達語',
		'ms': '馬來語',
		'ml': '馬拉雅拉姆語',
		'si': '僧伽羅語',
		'te': '泰盧固語',
		'mr': '馬拉地語',
		'mg': '馬達加斯加語',
	},
}

# The names of the languages of the third wave in every language of the wiki.
THIRD_NAMES = {
	'ar': {'af': 'الأفريكانية', 'ca': 'الكتالانية', 'gl': 'الجليقية'},
	'az': {'af': 'Afrikaans', 'ca': 'Katalan', 'gl': 'Qalışca'},
	'be': {'af': 'афрыканская', 'ca': 'каталанская', 'gl': 'галіцкая'},
	'bg': {'af': 'африкански', 'ca': 'каталонски', 'gl': 'галицки'},
	'bn': {'af': 'আফ্রিকানস', 'ca': 'কাতালান', 'gl': 'গ্যালিসিয়ান'},
	'ca': {'af': 'Afrikaans', 'ca': 'català', 'gl': 'gallec'},
	'cs': {'af': 'afrikánština', 'ca': 'katalánština', 'gl': 'galicijština'},
	'da': {'af': 'afrikansk', 'ca': 'katalansk', 'gl': 'galicisk'},
	'de': {'af': 'Afrikaans', 'ca': 'Katalanisch', 'gl': 'Galicisch'},
	'el': {'af': 'αφρικανικά', 'ca': 'καταλανικά', 'gl': 'γαλικιανά'},
	'en': {'af': 'Afrikaans', 'ca': 'Catalan', 'gl': 'Galician'},
	'es': {'af': 'afrikáans', 'ca': 'catalán', 'gl': 'gallego'},
	'et': {'af': 'afrikaans', 'ca': 'katalaani', 'gl': 'galitsia'},
	'fa': {'af': 'آفریکایی', 'ca': 'کاتالانی', 'gl': 'گالیسیایی'},
	'fi': {'af': 'afrikaansi', 'ca': 'katalaani', 'gl': 'galicia'},
	'fr': {'af': 'afrikaans', 'ca': 'catalan', 'gl': 'galicien'},
	'ga': {'af': 'Afriacáis', 'ca': 'Cataláin', 'gl': 'Gailligh'},
	'gl': {'af': 'africano', 'ca': 'catalán', 'gl': 'galego'},
	'hi': {'af': 'अफ्रीकी', 'ca': 'कैटलन', 'gl': 'गैलिसियन'},
	'hr': {'af': 'afrički', 'ca': 'katalonski', 'gl': 'galicijski'},
	'hu': {'af': 'afrikaans', 'ca': 'katalán', 'gl': 'galíciai'},
	'id': {'af': 'Afrikaans', 'ca': 'Katalan', 'gl': 'Galisia'},
	'it': {'af': 'afrikaans', 'ca': 'catalano', 'gl': 'galiziano'},
	'ja': {'af': 'アフリカーン語', 'ca': 'カタラン語', 'gl': 'ガリシア語'},
	'ka': {'af': 'აფრიკული', 'ca': 'კატალონური', 'gl': 'გალიციელი'},
	'kk': {'af': 'Африкалық', 'ca': 'Каталан', 'gl': 'Галисия'},
	'kn': {'af': 'ಆಫ್ರಿಕನ್', 'ca': 'ಕ್ಯಾಟಲನ್', 'gl': 'ಗ್ಯಾಲಿಸಿಯನ್'},
	'ko': {'af': '아프리칸어', 'ca': '카탈루냐어', 'gl': '갈리시아어'},
	'mg': {'af': 'afrikanina', 'ca': 'katalanina', 'gl': 'galitsiana'},
	'ml': {'af': 'ആഫ്രിക്കൻ', 'ca': 'കാറ്റലോണിയ', 'gl': 'ഗാലിഷ്യൻ'},
	'mr': {'af': 'अफ्रीकी', 'ca': 'कॅटलॅन', 'gl': 'गॅलिशियन'},
	'ms': {'af': 'Afrikaans', 'ca': 'Catalan', 'gl': 'Galician'},
	'nl': {'af': 'Afrikaans', 'ca': 'Catalaans', 'gl': 'Galicisch'},
	'no': {'af': 'afrikansk', 'ca': 'katalansk', 'gl': 'galisisk'},
	'pl': {'af': 'afrykański', 'ca': 'kataloński', 'gl': 'galicyjski'},
	'pt': {'af': 'afriquês', 'ca': 'catalão', 'gl': 'galego'},
	'pt-br': {'af': 'afriquês', 'ca': 'catalão', 'gl': 'galego'},
	'ro': {'af': 'afrikaans', 'ca': 'catalană', 'gl': 'galiciană'},
	'ru': {'af': 'африкаанс', 'ca': 'каталанский', 'gl': 'галисийский'},
	'si': {'af': 'අෆ්‍රිකානු', 'ca': 'කටාලන්', 'gl': 'ගැලිසියනු'},
	'sk': {'af': 'afrikánčina', 'ca': 'katalánčina', 'gl': 'galicijčina'},
	'sl': {'af': 'afriški', 'ca': 'katalonski', 'gl': 'galiciščina'},
	'sv': {'af': 'afrikanska', 'ca': 'katalanska', 'gl': 'galiciska'},
	'sw': {'af': 'Kij Afrika', 'ca': 'Kataloni', 'gl': 'Galisi'},
	'ta': {'af': 'ஆப்பிரிக்கா', 'ca': 'காடலன்', 'gl': 'காலிசியன்'},
	'te': {'af': 'ఆఫ్రికాన్', 'ca': 'కాటలన్', 'gl': 'గాలిషియన్'},
	'th': {'af': 'แอฟริกัน', 'ca': 'คาตาลาน', 'gl': 'กาลิเชีย'},
	'tr': {'af': 'Afrikalıca', 'ca': 'Katalanca', 'gl': 'Galiçece'},
	'uk': {'af': 'африкаанс', 'ca': 'каталонська', 'gl': 'галісійська'},
	'uz': {'af': 'afrikans', 'ca': 'katalan', 'gl': 'galitsian'},
	'vi': {'af': 'Nam Phi', 'ca': 'Tiếng Catalan', 'gl': 'Tiếng Galician'},
	'zh': {'af': '南非荷兰语', 'ca': '加泰罗尼亚语', 'gl': '加利西亚语'},
	'zh-tw': {'af': '南非荷蘭語', 'ca': '加泰隆語', 'gl': '加利西亞語'},
}

# The names of the languages of the fourth wave in every language of the wiki.
FOURTH_NAMES = {
	'af': {'sq': 'Albanees', 'lt': 'Lituaans', 'lv': 'Letlands', 'mk': 'Makedonië', 'is': 'Ysland', 'eu': 'Baskies', 'km': 'Khmer', 'ku': 'Kurdis'},
	'ar': {'sq': 'الألبانية', 'lt': 'الليتوانية', 'lv': 'اللاتفية', 'mk': 'المقدونونية', 'is': 'الأيسلندية', 'eu': 'الباسكية', 'km': 'الخميرية', 'ku': 'الكردية'},
	'az': {'sq': 'Alban dili', 'lt': 'Litva dili', 'lv': 'Latviya dili', 'mk': 'Makedoniya dili', 'is': 'İsland dili', 'eu': 'Bask dili', 'km': 'Kxmer dili', 'ku': 'Kürd dili'},
	'be': {'sq': 'Албанская', 'lt': 'Літоўская', 'lv': 'Латвійская', 'mk': 'Македонская', 'is': 'Ісландская', 'eu': 'Баскская', 'km': 'Кхмерская', 'ku': 'Курдская'},
	'bg': {'sq': 'албански', 'lt': 'литовски', 'lv': 'латвийски', 'mk': 'македонски', 'is': 'исландски', 'eu': 'баски', 'km': 'кхмерски', 'ku': 'кюрдски'},
	'bn': {'sq': 'আলবানীয়', 'lt': 'লিথুয়ানীয়', 'lv': 'লাতভীয়', 'mk': 'ম্যাসিডোনীয়', 'is': 'আইসল্যান্ডীয়', 'eu': 'বাস্ক', 'km': 'খমের', 'ku': 'কুর্দি'},
	'ca': {'sq': 'Albanès', 'lt': 'Lituà', 'lv': 'Letó', 'mk': 'Macedoni', 'is': 'Islandès', 'eu': 'Basca', 'km': 'Khmer', 'ku': 'Curda'},
	'cs': {'sq': 'albánština', 'lt': 'litevština', 'lv': 'lotyšština', 'mk': 'makedonština', 'is': 'islandština', 'eu': 'baskerština', 'km': 'khmerská', 'ku': 'kurdština'},
	'da': {'sq': 'albansk', 'lt': 'litauisk', 'lv': 'latvisk', 'mk': 'makedonsk', 'is': 'islandsk', 'eu': 'baskisk', 'km': 'khmer', 'ku': 'kurdisk'},
	'de': {'sq': 'Albanisch', 'lt': 'Litauisch', 'lv': 'Lettisch', 'mk': 'Mazedonisch', 'is': 'Isländisch', 'eu': 'Baskisch', 'km': 'Khmer', 'ku': 'Kurdisch'},
	'el': {'sq': 'αλβανικά', 'lt': 'λιθουανιανά', 'lv': 'λατβιανά', 'mk': 'μακεδονικά', 'is': 'ισλανδικά', 'eu': 'βασκικά', 'km': 'χμερικά', 'ku': 'κουρδικά'},
	'en': {'sq': 'Albanian', 'lt': 'Lithuanian', 'lv': 'Latvian', 'mk': 'Macedonian', 'is': 'Icelandic', 'eu': 'Basque', 'km': 'Khmer', 'ku': 'Kurdish'},
	'es': {'sq': 'albanés', 'lt': 'lituano', 'lv': 'letón', 'mk': 'macedonio', 'is': 'islandés', 'eu': 'euskera', 'km': 'jemer', 'ku': 'curdo'},
	'et': {'sq': 'albaania', 'lt': 'leedu', 'lv': 'läti', 'mk': 'makedoonia', 'is': 'islandi', 'eu': 'baas', 'km': 'kambodža', 'ku': 'kurdi'},
	'fa': {'sq': 'آلبانی', 'lt': 'لیتوانیایی', 'lv': 'لتونی', 'mk': 'مکدونی', 'is': 'ایسلندی', 'eu': 'باسکی', 'km': 'خمری', 'ku': 'کردی'},
	'fi': {'sq': 'albania', 'lt': 'lietu', 'lv': 'latvia', 'mk': 'makedonia', 'is': 'islanti', 'eu': 'baski', 'km': 'khmer', 'ku': 'kurdi'},
	'fr': {'sq': 'albanais', 'lt': 'lithuanien', 'lv': 'letton', 'mk': 'macédonien', 'is': 'islandais', 'eu': 'basque', 'km': 'khmer', 'ku': 'kurde'},
	'ga': {'sq': 'Albáinis', 'lt': 'Lithuanais', 'lv': 'Latvianais', 'mk': 'Macedonais', 'is': 'Icelandais', 'eu': 'Basca', 'km': 'Khmer', 'ku': 'Curd'},
	'gl': {'sq': 'albanés', 'lt': 'lituano', 'lv': 'letón', 'mk': 'macedonio', 'is': 'islandés', 'eu': 'euskera', 'km': 'kmer', 'ku': 'curdo'},
	'hi': {'sq': 'अल्बानियाई', 'lt': 'लिथुआनियाई', 'lv': 'लातवियाई', 'mk': 'मैसेडोनियाई', 'is': 'आइसलैंडी', 'eu': 'बास्क', 'km': 'खमेर', 'ku': 'कुर्दी'},
	'hr': {'sq': 'Albanija', 'lt': 'Litvanija', 'lv': 'Latvija', 'mk': 'Makedonija', 'is': 'Island', 'eu': 'Baskija', 'km': 'Khmer', 'ku': 'Kurd'},
	'hu': {'sq': 'albán', 'lt': 'litván', 'lv': 'lett', 'mk': 'macedón', 'is': 'izlandi', 'eu': 'baszk', 'km': 'kemer', 'ku': 'kurd'},
	'id': {'sq': 'Albania', 'lt': 'Lituania', 'lv': 'Latvia', 'mk': 'Makedonia', 'is': 'Islandia', 'eu': 'Basque', 'km': 'Khmer', 'ku': 'Kurdi'},
	'it': {'sq': 'albanese', 'lt': 'lituano', 'lv': 'lettonico', 'mk': 'macedone', 'is': 'islandese', 'eu': 'basco', 'km': 'khmer', 'ku': 'curdo'},
	'ja': {'sq': 'アルバニア語', 'lt': 'リトアニア語', 'lv': 'ラトビア語', 'mk': 'マケドニア語', 'is': 'アイスランド語', 'eu': 'バスク語', 'km': 'クメール語', 'ku': 'クルド語'},
	'ka': {'sq': 'ალბანური', 'lt': 'ლიტუვური', 'lv': 'ლატვიური', 'mk': 'მაკედონური', 'is': 'ისლანდიური', 'eu': 'ბასკური', 'km': 'ქმერული', 'ku': 'ქურდური'},
	'kk': {'sq': 'Албания тілі', 'lt': 'Литва тілі', 'lv': 'Латвия тілі', 'mk': 'Македония тілі', 'is': 'Исландия тілі', 'eu': 'Баск тілі', 'km': 'Кхмер тілі', 'ku': 'Күрд тілі'},
	'kn': {'sq': 'ಅಲ್ಬೇನಿಯನ್', 'lt': 'ಲಿಥುವೇನಿಯನ್', 'lv': 'ಲಾಟ್ವಿಯನ್', 'mk': 'ಮ್ಯಾಸಿಡೋನಿಯನ್', 'is': 'ಐಸ್ಲ್ಯಾಂಡ್', 'eu': 'ಬಾಸ್ಕ್', 'km': 'ಖಮೇರ್', 'ku': 'ಕುರ್ದಿ'},
	'ko': {'sq': '알바니아어', 'lt': '리투아니아어', 'lv': '라트비아어', 'mk': '마케도니아어', 'is': '아이슬란드어', 'eu': '바스크어', 'km': '크메르어', 'ku': '쿠르드어'},
	'ku': {'sq': 'Albanî', 'lt': 'Litvanî', 'lv': 'Latvî', 'mk': 'Makedonî', 'is': 'Îslandî', 'eu': 'Euskî', 'km': 'Khmêrî', 'ku': 'Kurdî'},
	'lt': {'sq': 'albanų', 'lt': 'lietuvių', 'lv': 'latvių', 'mk': 'makedonų', 'is': 'islandų', 'eu': 'euskalų', 'km': 'khmerų', 'ku': 'kurdų'},
	'lv': {'sq': 'albāņu', 'lt': 'lietuviešu', 'lv': 'latviešu', 'mk': 'makedoniešu', 'is': 'īslandiešu', 'eu': 'basu', 'km': 'kmeru', 'ku': 'kurdu'},
	'mg': {'sq': 'Albanina', 'lt': 'Litovianina', 'lv': 'Latvianina', 'mk': 'Makedonianina', 'is': 'Islandiana', 'eu': 'Basqueina', 'km': 'Khmerina', 'ku': 'Kurdina'},
	'mk': {'sq': 'албански', 'lt': 'литовски', 'lv': 'латвиски', 'mk': 'македонски', 'is': 'исландски', 'eu': 'баски', 'km': 'кмерски', 'ku': 'курдски'},
	'ml': {'sq': 'അൽബേനിയൻ', 'lt': 'ലിത്വുവിയൻ', 'lv': 'ലാറ്റ്‌വിയൻ', 'mk': 'മാസിഡോണിയൻ', 'is': 'ഐസ്‌ലാൻഡ്', 'eu': 'ബാസ്ക്', 'km': 'ഖമർ', 'ku': 'കുർദി'},
	'mr': {'sq': 'अल्बेनियन', 'lt': 'लिथुएनियन', 'lv': 'लात्वियन', 'mk': 'मॅसेडोनियन', 'is': 'आइसलँड', 'eu': 'बास्क', 'km': 'खमेर', 'ku': 'कुर्दी'},
	'ms': {'sq': 'Albania', 'lt': 'Lithuania', 'lv': 'Latvia', 'mk': 'Makedonia', 'is': 'Islandia', 'eu': 'Basque', 'km': 'Khmer', 'ku': 'Kurdi'},
	'nl': {'sq': 'Albanees', 'lt': 'Litouws', 'lv': 'Letlands', 'mk': 'Macedoniërs', 'is': 'IJslands', 'eu': 'Baskisch', 'km': 'Khmer', 'ku': 'Koerdisch'},
	'no': {'sq': 'albansk', 'lt': 'litauisk', 'lv': 'latvisk', 'mk': 'makedonsk', 'is': 'islandsk', 'eu': 'baskisk', 'km': 'khmer', 'ku': 'kurdisk'},
	'pl': {'sq': 'albański', 'lt': 'litewski', 'lv': 'łotewski', 'mk': 'macedoński', 'is': 'islandzki', 'eu': 'baskijski', 'km': 'khmerski', 'ku': 'kurdyjski'},
	'pt': {'sq': 'albanês', 'lt': 'lituano', 'lv': 'letão', 'mk': 'macedónio', 'is': 'islandês', 'eu': 'euskera', 'km': 'jemer', 'ku': 'curdo'},
	'pt-br': {'sq': 'albanês', 'lt': 'lituano', 'lv': 'letão', 'mk': 'macedônio', 'is': 'islandês', 'eu': 'euskera', 'km': 'jemer', 'ku': 'curdo'},
	'ro': {'sq': 'albaneză', 'lt': 'lituaniană', 'lv': 'letonă', 'mk': 'macedoneană', 'is': 'islandeză', 'eu': 'bască', 'km': 'kmeră', 'ku': 'curdă'},
	'ru': {'sq': 'албанский', 'lt': 'литовский', 'lv': 'латышский', 'mk': 'македонский', 'is': 'исландский', 'eu': 'баскский', 'km': 'кхмерский', 'ku': 'курдский'},
	'si': {'sq': 'ඇල්බේනියානු', 'lt': 'ලිතුවියානු', 'lv': 'ලැට්වියානු', 'mk': 'මැකෙඩෝනියානු', 'is': 'ඊශ්ලන්ඩියානු', 'eu': 'බාස්කු', 'km': 'ක්මර්', 'ku': 'කුර්දි'},
	'sk': {'sq': 'albánčina', 'lt': 'litovčina', 'lv': 'lotyščina', 'mk': 'macedónčina', 'is': 'islandčina', 'eu': 'baskónčina', 'km': 'khmerská', 'ku': 'kurdčina'},
	'sl': {'sq': 'albanski', 'lt': 'litavski', 'lv': 'latvijski', 'mk': 'makedonski', 'is': 'islandski', 'eu': 'baskovski', 'km': 'khmerski', 'ku': 'kurdski'},
	'sq': {'sq': 'shqip', 'lt': 'lituanisht', 'lv': 'latvianisht', 'mk': 'maqedonisht', 'is': 'islandisht', 'eu': 'euskarisht', 'km': 'kmerisht', 'ku': 'kurdisht'},
	'sv': {'sq': 'albanska', 'lt': 'litauiska', 'lv': 'lettiska', 'mk': 'mazedoniska', 'is': 'isländska', 'eu': 'baskiska', 'km': 'khmeriska', 'ku': 'kurdiska'},
	'sw': {'sq': 'Albania', 'lt': 'Lithuania', 'lv': 'Latvia', 'mk': 'Makedonia', 'is': 'Islandia', 'eu': 'Basque', 'km': 'Khmere', 'ku': 'Kurdi'},
	'ta': {'sq': 'அல்பேனியன்', 'lt': 'லிதுவேனியன்', 'lv': 'லாத்வியன்', 'mk': 'மாசிடோனியன்', 'is': 'ஐஸ்லாந்து', 'eu': 'பாஸ்க்', 'km': 'கம்போடியா', 'ku': 'குர்தி'},
	'te': {'sq': 'అల్బేనియన్', 'lt': 'లిథువేనియన్', 'lv': 'లాత్వియన్', 'mk': 'మేసడోనియన్', 'is': 'ఐస్‌లాండ్', 'eu': 'బాస్క్', 'km': 'ఖమేర్', 'ku': 'కుర్దీ'},
	'th': {'sq': 'อัลบาเนีย', 'lt': 'ลิทัวเนีย', 'lv': 'ลัตเวีย', 'mk': 'มาซีโดเนีย', 'is': 'ไอซ์แลนด์', 'eu': 'บาสก์', 'km': 'เขมร', 'ku': 'เคอร์ด'},
	'tr': {'sq': 'Arnavutça', 'lt': 'Litvanyaca', 'lv': 'Latince', 'mk': 'Makedonca', 'is': 'İzlandaca', 'eu': 'Baskça', 'km': 'Kımerca', 'ku': 'Kürtçe'},
	'uk': {'sq': 'албанська', 'lt': 'литовська', 'lv': 'латвійська', 'mk': 'македонська', 'is': 'ісландська', 'eu': 'баскська', 'km': 'кхмерська', 'ku': 'курдська'},
	'uz': {'sq': 'Albancha', 'lt': 'Litovcha', 'lv': 'Latviyacha', 'mk': 'Makedoncha', 'is': 'Islandcha', 'eu': 'Baskcha', 'km': 'Kmercha', 'ku': 'Kurdcha'},
	'vi': {'sq': 'Tiếng Albania', 'lt': 'Tiếng Lithuania', 'lv': 'Tiếng Latvia', 'mk': 'Tiếng Macedonia', 'is': 'Tiếng Iceland', 'eu': 'Tiếng Basque', 'km': 'Tiếng Khmer', 'ku': 'Tiếng Kurdish'},
	'zh': {'sq': '阿尔巴尼亚语', 'lt': '立陶宛语', 'lv': '拉脱维亚语', 'mk': '马其顿语', 'is': '冰岛语', 'eu': '巴斯克语', 'km': '高棉语', 'ku': '库尔德语'},
	'zh-tw': {'sq': '阿爾巴尼亞語', 'lt': '立陶宛語', 'lv': '拉脫維亞語', 'mk': '馬其頓語', 'is': '冰島語', 'eu': '巴斯克語', 'km': '高棉語', 'ku': '庫爾德語'},
}

# The names of every language of the wiki in the languages of the third wave.
# The file of a new language is a copy of the English one: the names of
# the catalogue are the names of the language, not the names of English.
NEW_CATALOGUES = {
	'sq': {
		'af': 'afrikaans', 'ar': 'arabe', 'az': 'azerike', 'be': 'bieloruse', 'bg': 'bullgare', 'bn': 'bengale',
		'ca': 'katalane', 'cs': 'çeke', 'da': 'danake', 'de': 'gjermane', 'el': 'greke', 'en': 'anglishte',
		'es': 'spanjole', 'et': 'estone', 'eu': 'baske', 'fa': 'persiane', 'fi': 'finake', 'fr': 'franceze',
		'ga': 'irlandeze', 'gl': 'galiciane', 'hi': 'hindi', 'hr': 'kroate', 'hu': 'hungareze', 'id': 'indoneziane',
		'is': 'islandeze', 'it': 'italiane', 'ja': 'japoneze', 'ka': 'gjeorgjiane', 'kk': 'kazake', 'km': 'khmere',
		'kn': 'kanade', 'ko': 'koreane', 'ku': 'kurde', 'lt': 'lituaniane', 'lv': 'letone', 'mg': 'malagase',
		'mk': 'makedoniane', 'ml': 'malajalam', 'mr': 'marati', 'ms': 'malaj', 'nl': 'holandeze', 'no': 'norvegjeze',
		'pl': 'polake', 'pt': 'portugeze', 'pt-br': 'portugeze (Brazil)', 'ro': 'rumune', 'ru': 'ruse', 'si': 'sinhalese',
		'sk': 'slovake', 'sl': 'sllovene', 'sq': 'shqipe', 'sv': 'suedeze', 'sw': 'suahili', 'ta': 'tamile',
		'te': 'telugu', 'th': 'tajlandeze', 'tr': 'turke', 'uk': 'ukrainase', 'uz': 'uzbeqe', 'vi': 'vietnameze',
		'zh': 'kineze (e thjeshtuar)', 'zh-tw': 'kineze (tradicionale)',
	},
	'lt': {
		'af': 'Afrikaans', 'ar': 'Arabų', 'az': 'Azerbaidžiečių', 'be': 'Baltarusų', 'bg': 'Bulgarų', 'bn': 'Bengalų',
		'ca': 'Katalonų', 'cs': 'Čekų', 'da': 'Danų', 'de': 'Vokiečių', 'el': 'Graikų', 'en': 'Anglų',
		'es': 'Ispanų', 'et': 'Estų', 'eu': 'Euskara', 'fa': 'Persų', 'fi': 'Suomių', 'fr': 'Prancūzų',
		'ga': 'Airų', 'gl': 'Galicijų', 'hi': 'Hindi', 'hr': 'Kroatų', 'hu': 'Vengrių', 'id': 'Indonezų',
		'is': 'Íslenska', 'it': 'Italų', 'ja': 'Japonų', 'ka': 'Gruzinų', 'kk': 'Kazahų', 'km': 'ខ្មែរ',
		'kn': 'Kannadų', 'ko': 'Korėjiečių', 'ku': 'Kurdî', 'lt': 'Lietuvių', 'lv': 'Latviešu', 'mg': 'Malagų',
		'mk': 'Македонски', 'ml': 'Malajalių', 'mr': 'Maratų', 'ms': 'Malajų', 'nl': 'Olandų', 'no': 'Norvegų',
		'pl': 'Lenkų', 'pt': 'Portugalų', 'pt-br': 'Portugalų (Brazilija)', 'ro': 'Rumunų', 'ru': 'Rusų', 'si': 'Sinhalų',
		'sk': 'Slovakų', 'sl': 'Slovėnų', 'sq': 'Shqip', 'sv': 'Švedų', 'sw': 'Swahilių', 'ta': 'Tamilų',
		'te': 'Telugų', 'th': 'Tailų', 'tr': 'Turkų', 'uk': 'Ukrainiečių', 'uz': 'Uzbekų', 'vi': 'Vietnamiečių',
		'zh': 'Kinų (suprastinta)', 'zh-tw': 'Kinų (tradicinė)',
	},
	'lv': {
		'af': 'Afrikaans', 'ar': 'Arābu', 'az': 'Azerbaidžāņu', 'be': 'Baltiešu', 'bg': 'Bulgāru', 'bn': 'Bengāliešu',
		'ca': 'Katalāņu', 'cs': 'Čehu', 'da': 'Dāņu', 'de': 'Vācu', 'el': 'Grieķu', 'en': 'Angļu',
		'es': 'Spāņu', 'et': 'Igaunu', 'eu': 'Basku', 'fa': 'Persiešu', 'fi': 'Somu', 'fr': 'Francūžu',
		'ga': 'Īru', 'gl': 'Galīciešu', 'hi': 'Hindī', 'hr': 'Horvātu', 'hu': 'Ungāru', 'id': 'Indonēziešu',
		'is': 'Islandiešu', 'it': 'Itāļu', 'ja': 'Japāņu', 'ka': 'Gruzīnu', 'kk': 'Kazahu', 'km': 'Kmēru',
		'kn': 'Kannadu', 'ko': 'Korejiešu', 'ku': 'Kurdu', 'lt': 'Lietuviešu', 'lv': 'Latviešu', 'mg': 'Malagāšu',
		'mk': 'Macedoniešu', 'ml': 'Malayalamu', 'mr': 'Marātu', 'ms': 'Malajiešu', 'nl': 'Nīderlandiešu', 'no': 'Norvēģu',
		'pl': 'Polu', 'pt': 'Portugāliešu', 'pt-br': 'Portugāliešu (Brazīlija)', 'ro': 'Romāņu', 'ru': 'Krievu', 'si': 'Sināļu',
		'sk': 'Slovāku', 'sl': 'Slovēņu', 'sq': 'Albāņu', 'sv': 'Zviedru', 'sw': 'Svāhīlu', 'ta': 'Tamilu',
		'te': 'Telugu', 'th': 'Taiešu', 'tr': 'Turku', 'uk': 'Ukraiņu', 'uz': 'Uzbeku', 'vi': 'Vjetnāmiešu',
		'zh': 'Ķīniešu (vienkāršotā)', 'zh-tw': 'Ķīniešu (tradicionālā)',
	},
	'mk': {
		'af': 'Африканс', 'ar': 'Арапски', 'az': 'Азербејџански', 'be': 'Белоруски', 'bg': 'Бугарски', 'bn': 'Бенгалски',
		'ca': 'Каталански', 'cs': 'Чешки', 'da': 'Дански', 'de': 'Германски', 'el': 'Грчки', 'en': 'Англиски',
		'es': 'Шпански', 'et': 'Естонски', 'eu': 'Баски', 'fa': 'Персиски', 'fi': 'Фински', 'fr': 'Француски',
		'ga': 'Ирски', 'gl': 'Галициски', 'hi': 'Хинди', 'hr': 'Хрватски', 'hu': 'Унгарски', 'id': 'Индонезиски',
		'is': 'Исландски', 'it': 'Италијански', 'ja': 'Јапонски', 'ka': 'Грузиски', 'kk': 'Казахски', 'km': 'Кмерски',
		'kn': 'Каннада', 'ko': 'Корејски', 'ku': 'Курдски', 'lt': 'Литвански', 'lv': 'Латвиски', 'mg': 'Малагасиски',
		'mk': 'Македонски', 'ml': 'Малајаламски', 'mr': 'Марати', 'ms': 'Малајски', 'nl': 'Холандски', 'no': 'Норвешки',
		'pl': 'Полски', 'pt': 'Португалски', 'pt-br': 'Португалски (Бразил)', 'ro': 'Романски', 'ru': 'Руски', 'si': 'Сингалски',
		'sk': 'Словачки', 'sl': 'Словенечки', 'sq': 'Албански', 'sv': 'Шведски', 'sw': 'Свахили', 'ta': 'Тамилски',
		'te': 'Телугу', 'th': 'Тајски', 'tr': 'Турски', 'uk': 'Украински', 'uz': 'Узбекски', 'vi': 'Виетнамски',
		'zh': 'Кинески (Поедноставен)', 'zh-tw': 'Кинески (Традиционален)',
	},
	'is': {
		'af': 'Afrikaans', 'ar': 'Arabíska', 'az': 'Aserbaijanska', 'be': 'Hvítrussneska', 'bg': 'Búlganska', 'bn': 'Bengalska',
		'ca': 'Katalanska', 'cs': 'Tékkneska', 'da': 'Danska', 'de': 'Þýska', 'el': 'Gríska', 'en': 'Enska',
		'es': 'Spenska', 'et': 'Eistneska', 'eu': 'Euskara', 'fa': 'Persíska', 'fi': 'Finníska', 'fr': 'Franska',
		'ga': 'Írska', 'gl': 'Galíska', 'hi': 'Hindí', 'hr': 'Króatíska', 'hu': 'Ungverka', 'id': 'Indónesíska',
		'is': 'Íslenska', 'it': 'Ítalenska', 'ja': 'Japanska', 'ka': 'Georgíska', 'kk': 'Kasakhíska', 'km': 'ខ្មែរ',
		'kn': 'Kannada', 'ko': 'Kóreanska', 'ku': 'Kurdî', 'lt': 'Lietuvių', 'lv': 'Latviešu', 'mg': 'Malagíska',
		'mk': 'Македонски', 'ml': 'Malayalam', 'mr': 'Marathi', 'ms': 'Maláíska', 'nl': 'Hollenska', 'no': 'Norska',
		'pl': 'Pólska', 'pt': 'Portúgalska', 'pt-br': 'Portúgalska (Brasilía)', 'ro': 'Rúmenska', 'ru': 'Rússneska', 'si': 'Sinhalaíska',
		'sk': 'Slóvakíska', 'sl': 'Slovenska', 'sq': 'Shqip', 'sv': 'Svenska', 'sw': 'Súahílíska', 'ta': 'Tamil',
		'te': 'Telúgu', 'th': 'Thailandska', 'tr': 'Türkíska', 'uk': 'Úkrainska', 'uz': 'Úsbeka', 'vi': 'Víetnamska',
		'zh': 'Kínska (einfölduð)', 'zh-tw': 'Kínska (hefðbundna)',
	},
	'eu': {
		'af': 'Afrikaans', 'ar': 'Arabiera', 'az': 'Azerbaijanera', 'be': 'Bielorrusiera', 'bg': 'Bulgariera', 'bn': 'Bengalera',
		'ca': 'Katalana', 'cs': 'Txekiera', 'da': 'Daniera', 'de': 'Alemana', 'el': 'Greziera', 'en': 'Ingelesa',
		'es': 'Gaztelania', 'et': 'Estoniera', 'eu': 'Euskara', 'fa': 'Persiera', 'fi': 'Finlandiera', 'fr': 'Frantsesa',
		'ga': 'Irlandera', 'gl': 'Galiziera', 'hi': 'Hindi', 'hr': 'Kroaziera', 'hu': 'Hungariera', 'id': 'Indonesiera',
		'is': 'Islandiera', 'it': 'Italiera', 'ja': 'Japoniera', 'ka': 'Georgiera', 'kk': 'Kazakhera', 'km': 'Khmerera',
		'kn': 'Kannada', 'ko': 'Koreera', 'ku': 'Kurduera', 'lt': 'Lituaniera', 'lv': 'Letoniera', 'mg': 'Malgaxea',
		'mk': 'Mazedoniera', 'ml': 'Malayalama', 'mr': 'Marathiera', 'ms': 'Malaysiera', 'nl': 'Nederlandera', 'no': 'Norvegiera',
		'pl': 'Poloniera', 'pt': 'Portugesa', 'pt-br': 'Portugesa (Brasil)', 'ro': 'Errumaniera', 'ru': 'Errusiera', 'si': 'Sinhala',
		'sk': 'Eslovakiera', 'sl': 'Esloveniera', 'sq': 'Albaniera', 'sv': 'Suediera', 'sw': 'Swahilia', 'ta': 'Tamilera',
		'te': 'Teluguera', 'th': 'Thailandiera', 'tr': 'Turkiera', 'uk': 'Ukrainera', 'uz': 'Uzbekera', 'vi': 'Vietnamera',
		'zh': 'Txinera sinplifikatua', 'zh-tw': 'Txinera tradizionala',
	},
	'km': {
		'af': 'អាហ្វ្រិកាណ៍', 'ar': 'អារាបុ', 'az': 'អាសែរបៃហ្សាណី', 'be': 'បេលូរុស្សាណ៍', 'bg': 'បុលគារី', 'bn': 'បង្គេលី',
		'ca': 'កាតាលាណ', 'cs': 'ឆេក', 'da': 'ដានីស', 'de': 'អាឡិកា', 'el': 'ក្រីស', 'en': 'អង់គ្លេស',
		'es': 'អេស្ប៉ាណី', 'et': 'អេស្តូនី', 'eu': 'បាស្ក', 'fa': 'ពែរ្ស', 'fi': 'ហាំងមិន', 'fr': 'បារាង់កេ',
		'ga': 'អៀរលង់', 'gl': 'គាលឹមប្រាយាំ', 'hi': 'ហិណធី', 'hr': 'ហ្ក្រីយាត', 'hu': 'ហុងគ្រី', 'id': 'ឥន្ទោនេស៊ី',
		'is': 'ហាយ្លង្លង់', 'it': 'អៀតាលី', 'ja': 'ជាប់', 'ka': 'ហុកុបា', 'kk': 'កាហាស្ហ', 'km': 'ខ្មែរ',
		'kn': 'កន្ត្រណា', 'ko': 'កូរ៉េ', 'ku': 'គុរឌី', 'lt': 'លីធុយាណី', 'lv': 'លាតវី', 'mg': 'ម៉ាលាហ្គាស៊ី',
		'mk': 'ម៉ាកេដូនី', 'ml': 'ម៉ាលាយាលំ', 'mr': 'ម៉ារាថី', 'ms': 'ម៉ាឡេ', 'nl': 'ហ្វេឌ', 'no': 'នោ្វៀរ',
		'pl': 'ប៉ូលង់', 'pt': 'ពុទុគាល', 'pt-br': 'ពុទុគាល (ប្រាយ្សិល)', 'ro': 'រូម៉ានី', 'ru': 'រុស្សា', 'si': 'ស៊ីនហាលី',
		'sk': 'ស្លុវក', 'sl': 'ស្លូវ៉េនី', 'sq': 'អាល្ប៉ានី', 'sv': 'សុយុទ្ធ', 'sw': 'ស្វាហិលី', 'ta': 'តាមិល',
		'te': 'តេលិគុ', 'th': 'ថៃ', 'tr': 'ទូករី', 'uk': 'ឧក្រយែង', 'uz': 'ឧប់បេក', 'vi': 'វៀតណាម',
		'zh': 'ភាសាចាប់ស៉ារណ៍', 'zh-tw': 'ភាសាចាប់តុង',
	},
	'ku': {
		'af': 'Afrikaans', 'ar': 'Erebî', 'az': 'Azerî', 'be': 'Belarusî', 'bg': 'Bulgarî', 'bn': 'Bengalî',
		'ca': 'Katalan', 'cs': 'Çekî', 'da': 'Danî', 'de': 'Almanî', 'el': 'Yunanî', 'en': 'Îngilîzî',
		'es': 'Spanî', 'et': 'Estonî', 'eu': 'Baskî', 'fa': 'Farsî', 'fi': 'Fînî', 'fr': 'Fransî',
		'ga': 'Îrlandî', 'gl': 'Galîsî', 'hi': 'Hindî', 'hr': 'Kroatî', 'hu': 'Macarî', 'id': 'Îndonezî',
		'is': 'Îslandî', 'it': 'Îtalî', 'ja': 'Japonî', 'ka': 'Gürcî', 'kk': 'Qazaxî', 'km': 'Kêmêrî',
		'kn': 'Kannada', 'ko': 'Koreî', 'ku': 'Kurdî', 'lt': 'Lîtonî', 'lv': 'Latvî', 'mg': 'Malagasy',
		'mk': 'Makedonî', 'ml': 'Malayalam', 'mr': 'Marathî', 'ms': 'Malayî', 'nl': 'Hollandî', 'no': 'Norwêjî',
		'pl': 'Polonî', 'pt': 'Portûgalî', 'pt-br': 'Portûgalî (Brazil)', 'ro': 'Romî', 'ru': 'Rûsî', 'si': 'Sinhalî',
		'sk': 'Slovakî', 'sl': 'Slovenî', 'sq': 'Şîpanî', 'sv': 'Swêdî', 'sw': 'Swahîlî', 'ta': 'Tamil',
		'te': 'Telûgû', 'th': 'Tayî', 'tr': 'Tirkî', 'uk': 'Ûkranî', 'uz': 'Ûzbekî', 'vi': 'Vîetnamî',
		'zh': 'Çînî (Simplî)', 'zh-tw': 'Çînî (Tradisyonel)',
	},
}

# The names of the languages in the installer: the installer shows the name
# of the language in the language itself.
INSTALLER_NAMES = {
	'be': 'Беларуская',
	'bn': 'বাংলা',
	'ga': 'Gaeilge',
	'ka': 'ქართული',
	'kk': 'Қазақ тілі',
	'sk': 'Slovenčina',
	'sl': 'Slovenščina',
	'sw': 'Kiswahili',
	'uz': 'Oʻzbekcha',
	'az': 'Azərbaycanca',
	'kn': 'ಕನ್ನಡ',
	'ms': 'Bahasa Melayu',
	'ml': 'മലയാളം',
	'si': 'සිංහල',
	'te': 'తెలుగు',
	'mr': 'मराठी',
	'mg': 'Malagasy',
	'af': 'Afrikaans',
	'ca': 'Català',
	'gl': 'Galego',
	'sq': 'Shqip',
	'lt': 'Lietuvių',
	'lv': 'Latviešu',
	'mk': 'Македонски',
	'is': 'Íslenska',
	'eu': 'Euskara',
	'km': 'ខ្មែរ',
	'ku': 'Kurdî',
}


def add_names(path: Path, language: str, names: dict, replace: bool = False) -> int:
	"""The names of the languages that the file does not know yet.

	The catalogue of a new language is a copy of the English one: its names
	are the names of the language, the English names are replaced.
	"""
	text = path.read_text(encoding='utf-8')
	match = re.search(r"('LanguageArray'\s*=>\s*\[)(.*?)(\n(\t*)\],)", text, re.DOTALL)

	if match is None:
		raise RuntimeError(f'{path}: the array of the names of the languages is not in the file')

	block = match.group(2)
	known = dict(re.findall(r"'([^']+)'\s*=>\s*'((?:[^'\\]|\\.)*)'", block))

	added = 0

	for code, name in names.items():
		if code in known:
			if not replace:
				continue

			if known[code] == name:
				continue

		known[code] = name
		added += 1

	# The entries of the array are aligned with the entries that are there.
	indent = '\t\t' if re.search(r'^\t\t\'[^\']+\'\s*=>', block, re.MULTILINE) else '\t'

	lines = []

	for code in ORDER:
		if code not in known:
			continue

		lines.append(f"{indent}'{code}' => '{known[code]}',")

	new_block = '\n' + '\n'.join(lines)
	text = text[:match.start(2)] + new_block + text[match.end(2):]
	path.write_text(text, encoding='utf-8')

	return added


def main() -> int:
	args = sys.argv[1:]

	languages = args if args else sorted(
		set(NAMES) | set(MORE_NAMES) | set(THIRD_NAMES) | set(FOURTH_NAMES)
		| set(NEW_CATALOGUES)
	)

	for language in languages:
		if language not in NAMES and language not in MORE_NAMES \
				and language not in THIRD_NAMES and language not in FOURTH_NAMES \
				and language not in NEW_CATALOGUES:
			print(f'{language}: unknown language')

			return 1

		path = SRC / f'lang/wacko.{language}.php'

		if not path.exists():
			print(f'{language}: no file')

			continue

		names = dict(NAMES.get(language, {}))
		names.update(MORE_NAMES.get(language, {}))
		names.update(THIRD_NAMES.get(language, {}))
		names.update(FOURTH_NAMES.get(language, {}))

		# The catalogue of a new language is a copy of the English one: the
		# names of the language replace the names of English.
		if language in NEW_CATALOGUES:
			names = dict(NEW_CATALOGUES[language])
			replace = True
		else:
			replace = False

		added = add_names(path, language, names, replace)

		print(f'{path}: {added} names added')

	# The installer holds the names of the languages in the language itself.
	path = SRC / 'setup/lang/installer.all.php'
	added = add_names(path, 'all', INSTALLER_NAMES)

	print(f'{path}: {added} names added')

	return 0


if __name__ == '__main__':
	sys.exit(main())
