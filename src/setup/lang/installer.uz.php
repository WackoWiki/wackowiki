<?php
$lang = [

/*
   Language Settings
*/
'LangISO'		=> 'uz',
'LangLocale'	=> 'uz_UZ',
'LangName'		=> 'Oʻzbekcha',
'LangDir'		=> 'ltr',

/*
   Config Defaults

   localized page tags (no spaces)
*/
'ConfigDefaults'	=> [
	'category_page'		=> 'Kategoriya',
	'groups_page'		=> 'Guruhlar',
	'users_page'		=> 'Foydalanuvchilar',
	'tools_page'		=> 'Vositalar',

	'search_page'		=> 'Qidiruv',
	'login_page'		=> 'Kirish',
	'account_page'		=> 'Sozlamalar',
	'registration_page'	=> 'RoʻyxatdanOʻtish',
	'password_page'		=> 'Parol',

	'whatsnew_page'		=> 'YangiNimalar',
	'changes_page'		=> 'SoʻnggiOʻzgarishlar',
	'comments_page'		=> 'YaqindaIzohlanganlar',
	'index_page'		=> 'SahifalarRoʻyxati',

	'random_page'		=> 'TasodifiySahifa',
	#'help_page'			=> 'Help',
	#'terms_page'		=> 'Terms',
	#'privacy_page'		=> 'Privacy',
],

/*
   Generic Page Text
*/
'TitleInstallation'				=> 'WackoWiki oʻrnatilishi',
'TitleUpdate'					=> 'WackoWiki yangilanishi',
'Continue'						=> 'Davom etish',
'Back'							=> 'Orqaga',
'Recommended'					=> 'tavsiya etiladi',
'InvalidAction'					=> 'Notoʻgʻri amal',

/*
   Locking Check
 */
'LockAuthorization'				=> 'Avtorizatsiya',
'LockAuthorizationInfo'			=> 'Iltimos, %1 faylida saqlagan parolingizni kiriting.',
'LockPassword'					=> 'Parol:',
'LockLogin'						=> 'Kirish',
'LockPasswordInvalid'			=> 'Notoʻgʻri parol.',
'LockedTryLater'				=> 'Bu sayt hozir yangilanmoqda. Iltimos, keyinroq urinib koʻring.',
'EmptyAuthFile'					=> '%1 fayli topilmadi yoki boʻsh. Iltimos, faylni yarating va unga parol qoʻying.',


/*
   Language Selection Page
*/
'lang'							=> 'Til sozlamalari',
'PleaseUpgradeToR6'				=> 'Siz WackoWiki %1 ning eski versiyasidan foydalanayotgasiz. Ushbu WackoWiki versiyasiga yangilanish uchun avval oʻrnatishingizni %2 ga yangilashingiz kerak.',
'UpgradeFromWacko'				=> 'WackoWiki ga xush kelibsiz! Siz WackoWiki %1 dan %2 ga yangilayotgansiz. Keyingi bir necha sahifa sizga yangilanish jarayonini koʻrsatadi.',
'FreshInstall'					=> 'WackoWiki ga xush kelibsiz! Siz WackoWiki %1 ni oʻrnatmoqchisiz. Keyingi bir necha sahifa sizga oʻrnatish jarayonini koʻrsatadi.',
'PleaseBackup'					=> 'Iltimos, yangilanish jarayonini boshlashdan oldin maʼlumotlar bazasingizni, konfiguratsiya faylingizni va mahalliy oʻzgarishlar qoʻllangan barcha fayllarni <strong>zaxira nusxa</strong> qilib oling. Bu sizni katta muammolardan qutqaradi.',
'LangDesc'						=> 'Iltimos, oʻrnatish jarayoni uchun tilni tanlang. Bu til WackoWiki oʻrnatishingizning standart tili ham boʻladi.',

/*
   System Requirements Page
*/
'version-check'					=> 'Tizim talablari',
'PhpVersion'					=> 'PHP versiyasi',
'PhpDetected'					=> 'Aniqlangan PHP',
'ModRewrite'					=> 'Apache Rewrite kengaytmasi (ixtiyoriy)',
'ModRewriteInstalled'			=> 'Rewrite kengaytmasi (mod_rewrite) oʻrnatilganmi?',
'Database'						=> 'Maʼlumotlar bazasi',
'PhpExtensions'					=> 'PHP kengaytmalari',
'Permissions'					=> 'Ruxsatlar',
'ReadyToInstall'				=> 'Oʻrnatishga tayyarmisiz?',
'Requirements'					=> 'Serveringiz quyidagi talablarga javob berishi kerak.',
'OK'							=> 'OK',
'Problem'						=> 'Muammo',
'Example'						=> 'Misol',
'NotePhpExtensions'				=> '',
'ErrorPhpExtensions'			=> 'Sizning PHP oʻrnatishingizda WackoWiki uchun zarur boʻlgan koʻrsatilgan PHP kengaytmalari yoʻqligi koʻrinmoqda.',
'PcreWithoutUtf8'				=> 'PCRE UTF-8 qoʻllab-quvvatlash bilan kompilyatsiya qilinmagan.',
'NotePermissions'				=> 'Bu oʻrnatuvchi konfiguratsiya maʼlumotlarini WackoWiki katalogingizda joylashgan %1 fayliga yozishga urinadi. Buning ishlashi uchun veb-serverning bu faylga yozish huquqiga ega ekanini taʼminlang. Agar buni qila olmasangiz, faylni qoʻlda tahrirlashingiz kerak boʻladi (oʻrnatuvchi sizga qanday qilishni aytib beradi).<br><br>Tafsilotlar uchun <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> ga qarang.',
'ErrorPermissions'				=> 'Koʻrinib turganicha, oʻrnatuvchi WackoWiki ning toʻgʻri ishlashi uchun zarur boʻlgan fayl ruxsatlarini avtomatik ravishda oʻrnatolmadi. Oʻrnatish jarayonining keyingi bosqichida serveringizda zarur fayl ruxsatlarini qoʻlda sozlashga majbur boʻlasiz.',
'ErrorMinPhpVersion'			=> 'PHP versiyasi %1 dan katta boʻlishi kerak. Serveringizda eskiroq versiya ishlatilmoqda. WackoWiki toʻgʻri ishlashi uchun PHP ning yangiroq versiyasiga oʻtishingiz kerak.',
'Ready'							=> 'Tabriklaymiz, serveringiz WackoWiki ni ishlatishga qodir ekan. Keyingi bir necha sahifa sizni sozlamalar jarayonidan oʻtkazadi.',

/*
   Site Config Page
*/
'config-site'					=> 'Sayt sozlamalari',
'SiteName'						=> 'Viki nomi',
'SiteNameDesc'					=> 'Iltimos, viki saytingizning nomini kiriting.',
'SiteNameDefault'				=> 'MyWikiSite',
'HomePage'						=> 'Bosh sahifa',
'HomePageDesc'					=> 'Bosh sahifangizga qanday nom bermoqchimisiz? Bu — saytingizga kelganda mehmonlar koʻradigan standart sahifa boʻlishi kerak va u <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiName</a> shaklida boʻlishi kerak.',
'HomePageDefault'				=> 'BoshSahifa',
'MultiLang'						=> 'Koʻp tilli rejim',
'MultiLangDesc'					=> 'Koʻp tilli rejim bitta oʻrnatish ichida turli til sozlamalariga ega sahifalarga imkon beradi. Bu rejim yoqilganda, oʻrnatuvchi taqsimotdagi barcha tillar uchun dastlabki menyu elementlarini yaratadi.',
'AllowedLang'					=> 'Ruxsat etilgan tillar',
'AllowedLangDesc'				=> 'Faqat foydalanmoqchi boʻlgan tillarni tanlash tavsiya etiladi, aks holda barcha tillar tanlanadi.',
'AclMode'						=> 'Standart ruxsatlar sozlamalari',
'AclModeDesc'					=> '',
'PublicWiki'					=> 'Ommaviy viki (hammaga oʻqish, roʻyxatdan oʻtgan foydalanuvchilar uchun yozish va izoh qoldirish)',
'PrivateWiki'					=> 'Maxfiy viki (faqat roʻyxatdan oʻtgan foydalanuvchilar uchun oʻqish, yozish va izoh qoldirish)',
'Admin'							=> 'Administrator nomi',
'AdminDesc'						=> 'Administratorning foydalanuvchi nomini kiriting. Bu <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiName</a> shaklida boʻlishi kerak (masalan, <code>WikiAdmin</code>).',
'NameAlphanumOnly'				=> 'Foydalanuvchi nomi %1 va %2 ta belgi orasida boʻlishi hamda faqat harf va raqamlardan iborat boʻlishi kerak. Katta harflar ham mumkin.',
'NameCamelCaseOnly'				=> 'Foydalanuvchi nomi %1 va %2 ta belgi orasida boʻlishi hamda WikiName shaklida yozilishi kerak.',
'Password'						=> 'Administrator paroli',
'PasswordDesc'					=> 'Administrator uchun kamida %1 ta belgidan iborat parol tanlang.',
'PasswordConfirm'				=> 'Parolni qayta kiriting:',
'Mail'							=> 'Administratorning elektron pochta manzili',
'MailDesc'						=> 'Administratorning elektron pochta manzilini kiriting.',
'Base'							=> 'Asosiy URL',
'BaseDesc'						=> 'WackoWiki saytingizning asosiy URL manzili. Sahifa nomlari unga qoʻshiladi, shuning uchun mod_rewrite dan foydalansangiz manzil oldinga qaragan chiziq bilan tugashi kerak, yaʼni',
'Rewrite'						=> 'Rewrite rejimi',
'RewriteDesc'					=> 'WackoWiki ni URL qayta yozish bilan ishlatyotgan boʻlsangiz, rewrite rejimi yoqilishi kerak.',
'Enabled'						=> 'Yoqilgan:',
'ErrorAdminEmail'				=> 'Siz notoʻgʻri elektron pochta manzili kiritdingiz!',
'ErrorAdminPasswordMismatch'	=> 'Parollar mos kelmadi!.',
'ErrorAdminPasswordShort'		=> 'Administrator paroli juda qisqa! Minimal uzunligi %1 ta belgi.',
'ModRewriteStatusUnknown'		=> 'Oʻrnatuvchi mod_rewrite yoqilganini tekshira olmaydi. Bu, albatta, uni oʻchirilganligini bildirmaydi.',

/*
   Database Config Page
*/
'config-database'				=> 'Maʼlumotlar bazasi sozlamalari',
'DbDriver'						=> 'Drayver',
'DbDriverDesc'					=> 'Foydalanmoqchi boʻlgan maʼlumotlar bazasi drayveri.',
'DbSqlMode'						=> 'SQL rejimi',
'DbSqlModeDesc'					=> 'Foydalanmoqchi boʻlgan SQL rejimi.',
'DbVendor'						=> 'Yetkazib beruvchi',
'DbVendorDesc'					=> 'Foydalanayotgan maʼlumotlar bazasi yetkazib beruvchisi.',
'DbCharset'						=> 'Belgi kodi',
'DbCharsetDesc'					=> 'Foydalanmoqchi boʻlgan maʼlumotlar bazasi belgi kodi.',
'DbEngine'						=> 'Ishga tushiruvchi',
'DbEngineDesc'					=> 'Foydalanmoqchi boʻlgan maʼlumotlar bazasi ishga tushiruvchisi.',
'DbHost'						=> 'Xost',
'DbHostDesc'					=> 'Maʼlumotlar bazasi serveringiz ishlatadigan xost, odatda <code>127.0.0.1</code> yoki <code>localhost</code> (yaʼni WackoWiki saytingiz joylashgan bir xil mashina).',
'DbPort'						=> 'Port (ixtiyoriy)',
'DbPortDesc'					=> 'Maʼlumotlar bazasi serveriga ulanish uchun port raqami. Standart port raqamidan foydalanish uchun boʻsh qoldiring.',
'DbName'						=> 'Maʼlumotlar bazasi nomi',
'DbNameDesc'					=> 'WackoWiki foydalanishi kerak boʻlgan maʼlumotlar bazasi. Davom etishdan oldin bu maʼlumotlar bazasi allaqachon mavjud boʻlishi kerak!',
'DbNameSqliteDesc'				=> 'SQLite WackoWiki uchun foydalanadigan maʼlumotlar katalogi va fayl nomi.',
'DbNameSqliteHelp'				=> 'SQLite barcha maʼlumotlarni bitta faylda saqlaydi.<br><br>Siz kiritgan katalog oʻrnatish paytida veb-server tomonidan yozilishi kerak.<br><br>U veb orqali <strong>ochilmasligi</strong> kerak.<br><br>Oʻrnatuvchi uning yoniga <code>.htaccess</code> fayli yozadi, lekin bu amalga oshmasa, kimsadir xom maʼlumotlar bazasiga kirish huquqiga ega boʻlishi mumkin.<br>Bu ichiga foydalanuvchilarning xom maʼlumotlari (elektron pochta manzillari, parollearning xeshlari) hamda vikidagi himoyalangan sahifalar va boshqa cheklangan maʼlumotlar kiradi.<br><br>Maʼlumotlar bazasini butunlay boshqa joyga, masalan <code>/var/lib/wackowiki/yourwiki</code> ichiga joylashtirishni maslahat beramiz.',
'DbUser'						=> 'Foydalanuvchi nomi',
'DbUserDesc'					=> 'Maʼlumotlar bazasingizga ulanish uchun ishlatiladigan foydalanuvchi nomi.',
'DbPassword'					=> 'Parol',
'DbPasswordDesc'				=> 'Maʼlumotlar bazasingizga ulanish uchun ishlatiladigan foydalanuvchi paroli.',
'Prefix'						=> 'Jadval prefiksi',
'PrefixDesc'					=> 'WackoWiki ishlatadigan barcha jadvallar prefiksi. Bu bir xil maʼlumotlar bazasida bir nechta WackoWiki oʻrnatishini turli jadval prefikslarini sozlab (masalan, wacko_) amalga oshirishga imkon beradi.',
'ErrorNoDbDriverDetected'		=> 'Maʼlumotlar bazasi drayveri aniqlanmadi, iltimos, php.ini faylingizda mysqli yoki pdo_mysql kengaytmasidan birini yoqing.',
'ErrorNoDbDriverSelected'		=> 'Maʼlumotlar bazasi drayveri tanlanmagan, iltimos, roʻyxatdan birini tanlang.',
'DeleteTables'					=> 'Mavjud jadvallar oʻchirilsinmi?',
'DeleteTablesDesc'				=> 'DIQQAT! Agar bu variant tanlangan holda davom etsangiz, joriy barcha viki maʼlumotlari maʼlumotlar bazasingizdan oʻchiriladi. Bu qaytarib boʻlmaydi va maʼlumotlarni zaxira nusxadan qoʻlda tiklashingiz talab qilinadi.',
'ConfirmTableDeletion'			=> 'Joriy barcha viki jadvallarini oʻchirishga ishonchingiz komilmi?',

/*
   Database Installation Page
*/
'install-database'				=> 'Maʼlumotlar bazasi oʻrnatilishi',
'TestingConfiguration'			=> 'Sozlamalarni tekshirish',
'TestConnectionString'			=> 'Maʼlumotlar bazasi ulanish sozlamalari tekshirilmoqda',
'TestDatabaseExists'			=> 'Siz koʻrsatgan maʼlumotlar bazasi mavjudligi tekshirilmoqda',
'TestDatabaseVersion'			=> 'Maʼlumotlar bazasi minimal versiya talablari tekshirilmoqda',
'SqliteFileExtensionError'		=> 'Iltimos, quyidagi fayl kengaytmalaridan birini ishlating: db, sdb, sqlite.',
'SqliteParentUnwritableGroup'	=> 'Maʼlumotlar katalogini <code>%1</code> yaratib boʻlmaydi, chunki ota katalog <code>%2</code> veb-server tomonidan yoziladigan emas.<br><br>Oʻrnatuvchi veb-serveringiz qaysi foydalanuvchi sifatida ishlayotganini aniqladi.<br>Davom etish uchun <code>%3</code> katalogini unga yoziladigan qiling.<br>Unix/Linux tizimida quyidagini bajaring:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
'SqliteParentUnwritableNogroup'	=> 'Maʼlumotlar katalogini <code>%1</code> yaratib boʻlmaydi, chunki ota katalog <code>%2</code> veb-server tomonidan yoziladigan emas.<br><br>Oʻrnatuvchi veb-serveringiz qaysi foydalanuvchi sifatida ishlayotganini aniqlay olmadi.<br>Davom etish uchun <code>%3</code> katalogni unga (va boshqalarga ham!) umumiy yoziladigan qiling.<br>Unix/Linux tizimida quyidagini bajaring:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
'SqliteMkdirError'				=> 'Maʼlumotlar katalogini yaratishda xato <code>%1</code>.<br>Joylashuvni tekshirib, yana urinib koʻring.',
'SqliteDirUnwritable'			=> 'Katalogga <code>%1</code> yozib boʻlmaydi.<br>Ruxsatlarini oʻzgartiring, shunda veb-server unga yozishi mumkin boʻladi, va yana urinib koʻring.',
'SqliteReadonly'				=> '<code>%1</code> fayli yoziladigan emas.',
'SqliteCantCreateDb'			=> 'Maʼlumotlar bazasi faylini <code>%1</code> yaratib boʻlmadi.',
'InstallTables'					=> 'Jadvallar oʻrnatilmoqda',
'InstallAborted'				=> 'Kutilmagan xato tufayli oʻrnatish toʻxtatildi.',
'ErrorLogoFile'					=> 'Logo faylini %1 ni oʻqib boʻlmadi. Faylning mavjudligini va veb-server tomonidan oʻqilishi mumkinligini tekshiring. Maʼlumotlar bazasi oʻrnatishi rasm oʻlchamlari bilan davom etadi.',
'ErrorDbConnection'				=> 'Siz koʻrsatgan maʼlumotlar bazasi ulanish maʼlumotlarida muammo bor, iltimos, ortga qaytib ularning toʻgʻriligini tekshiring.',
'ErrorDatabaseVersion'			=> 'Maʼlumotlar bazasi versiyasi %1, lekin kamida %2 talab qilinadi.',
'To'							=> 'gacha',
'AlterTable'					=> '%1 jadval oʻzgartirilmoqda',
'InsertRecord'					=> '%1 jadvalga yozuv qoʻshilmoqda',
'RenameTable'					=> '%1 jadval qayta nomlanmoqda',
'UpdateTable'					=> '%1 jadval yangilanmoqda',
'InstallDefaultData'			=> 'Standart maʼlumotlar qoʻshilmoqda',
'InstallPagesBegin'				=> 'Standart sahifalar qoʻshilmoqda',
'InstallPagesEnd'				=> 'Standart sahifalar qoʻshish yakunlandi',
'InstallSystemAccount'			=> '<code>System</code> foydalanuvchisi qoʻshilmoqda',
'InstallDeletedAccount'			=> '<code>Deleted</code> foydalanuvchisi qoʻshilmoqda',
'InstallAdmin'					=> 'Administrator foydalanuvchisi qoʻshilmoqda',
'InstallAdminSetting'			=> 'Administrator foydalanuvchisi sozlamalari qoʻshilmoqda',
'InstallAdminGroup'				=> 'Administratorlar guruhi qoʻshilmoqda',
'InstallAdminGroupMember'		=> 'Administratorlar guruhiga aʼzo qoʻshilmoqda',
'InstallEverybodyGroup'			=> 'Hammasi guruhi qoʻshilmoqda',
'InstallModeratorGroup'			=> 'Moderatorlar guruhi qoʻshilmoqda',
'InstallReviewerGroup'			=> 'Koʻrib chiqovchilar guruhi qoʻshilmoqda',
'InstallLogoImage'				=> 'Logo rasmi qoʻshilmoqda',
'LogoImage'						=> 'Logo rasmi',
'InstallConfigValues'			=> 'Sozlama qiymatlari qoʻshilmoqda',
'ConfigValues'					=> 'Sozlama qiymatlari',
'ErrorInsertPage'				=> '%1 sahifani qoʻshishda xato',
'ErrorInsertPagePermission'		=> '%1 sahifa uchun ruxsatni belgilashda xato',
'ErrorInsertDefaultMenuItem'	=> '%1 sahifani standart menyu elementi sifatida belgilashda xato',
'ErrorPageAlreadyExists'		=> '%1 sahifasi allaqachon mavjud',
'ErrorAlterTable'				=> '%1 jadvalni oʻzgartirishda xato',
'ErrorInsertRecord'				=> '%1 jadvalga yozuv qoʻshishda xato',
'ErrorRenameTable'				=> '%1 jadvalni qayta nomlashda xato',
'ErrorUpdatingTable'			=> '%1 jadvalni yangilashda xato',
'CreatingTable'					=> '%1 jadval yaratilmoqda',
'CreatingIndex'					=> '%1 indeks yaratilmoqda',
'CreatingTrigger'				=> '%1 trigger yaratilmoqda',
'ErrorAlreadyExists'			=> '%1 allaqachon mavjud',
'ErrorCreatingTable'			=> '%1 jadvalni yaratishda xato, u allaqachon mavjudmi?',
'ErrorCreatingIndex'			=> '%1 indeksni yaratishda xato, u allaqachon mavjudmi?',
'ErrorCreatingTrigger'			=> '%1 triggerni yaratishda xato, u allaqachon mavjudmi?',
'DeletingTables'				=> 'Jadvallar oʻchirilmoqda',
'DeletingTablesEnd'				=> 'Jadvallar oʻchirish yakunlandi',
'ErrorDeletingTable'			=> '%1 jadvalni oʻchirishda xato. Eng ehtimoliy sabab — jadval mavjud emas, shu holda bu ogohlantirishni eʼtiborsiz qoldirishingiz mumkin.',
'DeletingTable'					=> '%1 jadval oʻchirilmoqda',
'NextStep'						=> 'Keyingi bosqichda oʻrnatuvchi yangilangan konfiguratsiya faylini, %1 ni, yozishga urinadi. Iltimos, veb-serverning faylga yozish huquqiga ega ekanini taʼminlang, aks holda uni qoʻlda tahrirlashingiz kerak boʻladi. Yana bir bor, <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> uchun qarang.',

/*
   Write Config Page
*/
'write-config'					=> 'Konfiguratsiya faylini yozish',
'FinalStep'						=> 'Oxirgi bosqich',
'Writing'						=> 'Konfiguratsiya fayli yozilmoqda',
'RemovingWritePrivilege'		=> 'Yozish huquqi olib tashlanmoqda',
'InstallationComplete'			=> 'Oʻrnatish yakunlandi',
'ThatsAll'						=> 'Hammasi shu! Endi siz <a href="%1">WackoWiki saytingizni koʻrishingiz</a> mumkin.',
'SecurityConsiderations'		=> 'Xavfsizlik masalalari',
'SecurityRisk'					=> 'Fayl yozilgandan keyin %1 ga yozish huquqini olib tashlash tavsiya etiladi. Fayl yoziladigan qolsa, bu xavfsizlik xavfi tugʻdirishi mumkin!<br>yaʼni %2',
'RemoveSetupDirectory'			=> 'Oʻrnatish jarayoni tugagandan keyin %1 katalogini oʻchirishingiz kerak.',
'ErrorGivePrivileges'			=> 'Konfiguratsiya fayli %1 ni yozib boʻlmadi. Veb-serveringizga WackoWiki katalogingizga yoki %1 nomli boʻsh faylga vaqtinchalik yozish huquqini berishingiz kerak<br>%2.<br><br> Keyinchalik yozish huquqini yana olib tashlashni unutmang, yaʼni, <br>%3.<br><br>',
'ErrorPrivilegesInstall'		=> 'Agar biror sabab bilan buni qila olmasangiz, quyidagi matnni yangi faylga nusxalab, uni WackoWiki katalogiga %1 sifatida saqlashingiz yoki yuklashingiz kerak. Shundan soʻng WackoWiki saytingiz ishlashi kerak. Agar ishlamasa, iltimos, <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> ga tashrif buyuring',
'ErrorPrivilegesUpgrade'		=> 'Shundan soʻng WackoWiki saytingiz ishlashi kerak. Agar ishlamasa, iltimos, <a href="https://wackowiki.org/doc/Doc/English/Upgrade" target="_blank">WackoWiki:Doc/English/Upgrade</a> ga tashrif buyuring',
'WrittenAt'						=> 'yozilgan vaqti ',
'DontChange'					=> 'wacko_version ni qoʻlda oʻzgartirmang!',
'ConfigDescription'				=> 'batafsil tushuntirish: https://wackowiki.org/doc/Doc/English/Configuration',
'TryAgain'						=> 'Yana urinib koʻring',

];
