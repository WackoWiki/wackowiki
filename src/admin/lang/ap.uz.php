<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$ap_translation = [

	'CategoryArray'		=> [
		'basics'		=> 'Asosiy funksiyalar',
		'preferences'	=> 'Sozlamalar',
		'content'		=> 'Mazmun',
		'users'			=> 'Foydalanuvchilar',
		'maintenance'	=> 'Texnik xizmat',
		'messages'		=> 'Xabarlar',
		'extension'		=> 'Qoʻshimcha',
		'database'		=> 'Maʼlumotlar bazasi',
	],

	// Admin panel
	'AdminPanel'				=> 'Boshqaruv paneli',
	'RecoveryMode'				=> 'Tiklash rejimi',
	'Authorization'				=> 'Avtorizatsiya',
	'AuthorizationTip'			=> 'Iltimos, boshqaruv parolini kiriting (brauzeringizda cookielarga ruxsat berilganini tekshiring).',
	'NoRecoveryPassword'		=> 'Boshqaruv paroli belgilanmagan!',
	'NoRecoveryPasswordTip'		=> 'Eslatma: Boshqaruv parolining yoʻqligi xavfsizlik uchun xavf! Parol xeshini konfiguratsiya fayliga kiriting va dasturni yana ishga tushiring.',

	'ApDevNologinBlocked'		=> 'Kirish bloklandi: admin.php da AP_DEV_NOLOGIN yoqilgan, lekin soʻrov localhost dan kelmagan (127.0.0.1, ::1 yoki localhost). Bu faqat ishlab chiqish uchun moʻljallangan bayroq va ishlab chiqarishda oʻchirilishi kerak. Kirishni tiklash uchun admin.php da <code>AP_DEV_NOLOGIN = 0</code> deb belgilang.',
	'ApDevNologinBlockedLog'	=> '!!! XAVFSIZLIK: %1 yoqilgan, lekin admin.php localhost boʻlmagan manzildan (%2) ochildi. Boshqaruv paneliga kirish bloklandi.',

	'ErrorLoadingModule'		=> 'Boshqaruv moduli %1 ni yuklashda xato: u mavjud emas.',

	'ApHomePage'				=> 'Bosh sahifa',
	'ApHomePageTip'				=> 'Bosh sahifani ochish, tizim boshqaruvidan chiqmaydi',
	'ApLogOut'					=> 'Chiqish',
	'ApLogOutTip'				=> 'Tizim boshqaruvidan chiqish',

	'TimeLeft'					=> 'Qolgan vaqt:  %1 daqiqa',
	'TimeLeftInfinity'			=> 'Qolgan vaqt:  %1 (ishlab chiqaruvchi rejimi)',
	'ApVersion'					=> 'versiya',

	'SiteOpen'					=> 'Ochish',
	'SiteOpened'				=> 'sayt ochildi',
	'SiteOpenedTip'				=> 'Sayt ochiq',
	'SiteClose'					=> 'Yopish',
	'SiteClosed'				=> 'sayt yopildi',
	'SiteClosedTip'				=> 'Sayt yopiq',

	'System'					=> 'Tizim',

	// Generic
	'Cancel'					=> 'Bekor qilish',
	'Add'						=> 'Qoʻshish',
	'Edit'						=> 'Tahrirlash',
	'Remove'					=> 'Olib tashlash',
	'Enabled'					=> 'Yoqilgan',
	'Disabled'					=> 'Oʻchirilgan',
	'None'						=> 'yoʻq',
	'Mandatory'					=> 'Majburiy',
	'Admin'						=> 'Administrator',
	'Min'						=> 'Eng kam',
	'Max'						=> 'Maks',

	'MiscellaneousSection'		=> 'Turli xilalar',
	'MainSection'				=> 'Umumiy sozlamalar',

	'DirNotWritable'			=> '%1 katalogi yoziladigan emas.',
	'FileNotWritable'			=> '%1 fayli yoziladigan emas.',

	/**
	 * AP MENU
	 *
	 *	'module_name'		=> [
	 *		'name'		=> 'Module name',
	 *		'title'		=> 'Module title',
	 *	],
	 */

	// Config Basic module
	'config_basic'		=> [
		'name'		=> 'Asosiy',
		'title'		=> 'Asosiy sozlamalar',
	],

	// Config Appearance module
	'config_appearance'		=> [
		'name'		=> 'Koʻrinish',
		'title'		=> 'Koʻrinish sozlamalari',
	],

	// Config Email module
	'config_email'		=> [
		'name'		=> 'Elektron pochta',
		'title'		=> 'Elektron pochta sozlamalari',
	],

	// Config Syndication module
	'config_syndication'		=> [
		'name'		=> 'Tarqatish',
		'title'		=> 'Tarqatish sozlamalari',
	],

	// Config Filter module
	'config_filter'		=> [
		'name'		=> 'Filtr',
		'title'		=> 'Filtr sozlamalari',
	],

	// Config Formatter module
	'config_formatter'		=> [
		'name'		=> 'Formatlashchi',
		'title'		=> 'Formatlash variantlari',
	],

	// Config Notifications module
	'config_notifications'		=> [
		'name'		=> 'Bildirishnomalar',
		'title'		=> 'Bildirishnomalar sozlamalari',
	],

	// Config Pages module
	'config_pages'		=> [
		'name'		=> 'Sahifalar',
		'title'		=> 'Sahifalar va sayt parametrlari',
	],

	// Config Permissions module
	'config_permissions'		=> [
		'name'		=> 'Ruxsatlar',
		'title'		=> 'Ruxsatlar sozlamalari',
	],

	// Config Security module
	'config_security'		=> [
		'name'		=> 'Xavfsizlik',
		'title'		=> 'Xavfsizlik tizimlari sozlamalari',
	],

	// Config System module
	'config_system'		=> [
		'name'		=> 'Tizim',
		'title'		=> 'Tizim variantlari',
	],

	// Config Upload module
	'config_upload'		=> [
		'name'		=> 'Yuklash',
		'title'		=> 'Biriktmalar sozlamalari',
	],

	// Deleted module
	'content_deleted'		=> [
		'name'		=> 'Oʻchirilgan',
		'title'		=> 'Yaqinda oʻchirilgan mazmun',
	],

	// Menu module
	'content_menu'		=> [
		'name'		=> 'Menyu',
		'title'		=> 'Standart menyu elementlarini qoʻshish, tahrirlash yoki olib tashlash',
	],

	// DB Backup module
	'db_backup'		=> [
		'name'		=> 'Zaxira nusxa',
		'title'		=> 'Maʼlumotlarning zaxira nusxasini olish',
	],

	// DB Repair module
	'db_repair'		=> [
		'name'		=> 'Taʼmirlash',
		'title'		=> 'Maʼlumotlar bazasini taʼmirlash va optimallashtirish',
	],

	// DB Restore module
	'db_restore'		=> [
		'name'		=> 'Tiklash',
		'title'		=> 'Zaxira nusxa maʼlumotlarini tiklash',
	],

	// Dashboard module
	'main'		=> [
		'name'		=> 'Asosiy menyu',
		'title'		=> 'WackoWiki boshqaruvi',
	],

	// Inconsistencies module
	'maint_inconsistencies'		=> [
		'name'		=> 'Mos kelmasliklar',
		'title'		=> 'Maʼlumotlar mos kelmasligini tuzatish',
	],

	// Data Synchronization module
	'maint_resync'		=> [
		'name'		=> 'Maʼlumotlarni sinxronlashtirish',
		'title'		=> 'Maʼlumotlarni sinxronlashtirish',
	],

	// Mass email module
	'massemail'		=> [
		'name'		=> 'Ommaviy pochta',
		'title'		=> 'Ommaviy pochta',
	],

	// System message module
	'messages'		=> [
		'name'		=> 'Tizim xabari',
		'title'		=> 'Tizim xabarlari',
	],

	// System Info module
	'system_info'		=> [
		'name'		=> 'Tizim maʼlumotlari',
		'title'		=> 'Tizim maʼlumotlari',
	],

	// System log module
	'system_log'		=> [
		'name'		=> 'Tizim jurnali',
		'title'		=> 'Tizim hodisalari jurnali',
	],

	// Statistics module
	'system_statistics'		=> [
		'name'		=> 'Statistika',
		'title'		=> 'Statistikani koʻrsatish',
	],

	// Bad Behaviour module
	'tool_badbehaviour'		=> [
		'name'		=> 'Yomon xulq',
		'title'		=> 'Yomon xulqni aniqlash',
	],

	// Registration Approval module
	'user_approve'		=> [
		'name'		=> 'Tasdiqlash',
		'title'		=> 'Foydalanuvchi roʻyxatdan oʻtishini tasdiqlash',
	],

	// Groups module
	'user_groups'		=> [
		'name'		=> 'Guruhlar',
		'title'		=> 'Guruhlarni boshqarish',
	],

	// User module
	'user_users'		=> [
		'name'		=> 'Foydalanuvchilar',
		'title'		=> 'Foydalanuvchilarni boshqarish',
	],

	// Main module
	'MainNote'					=> 'Eslatma: saytga kirishni texnik xizmat uchun vaqtincha toʻxtatish tavsiya etiladi.',

	'PurgeSessions'				=> 'Tozalash',
	'PurgeSessionsTip'			=> 'Barcha sessiyalarni tozalash',
	'PurgeSessionsConfirm'		=> 'Barcha sessiyalarni tozalashga ishonchingiz komilmi? Bu barcha foydalanuvchilarni tizimdan chiqaradi.',
	'PurgeSessionsExplain'		=> 'Barcha sessiyalarni tozalash. Bu auth_token jadvalini boʻshatish orqali barcha foydalanuvchilarni tizimdan chiqaradi.',
	'PurgeSessionsDone'			=> 'Sessiyalar muvaffaqiyatli tozalandi.',

	// Basic settings
	'BasicSettingsInfo'			=> '',
	'BasicSettingsUpdated'		=> 'Asosiy sozlamalar yangilandi',
	'LogBasicSettingsUpdated'	=> 'Asosiy sozlamalar yangilandi',

	'SiteName'					=> 'Sayt nomi:',
	'SiteNameInfo'				=> 'Bu saytning sarlavhasi. Brauzer sarlavhasida, mavzu sarlavhasida, elektron pochta bildirishnomasida va boshqa joylarda koʻrinadi.',
	'SiteDesc'					=> 'Sayt tavsifi:',
	'SiteDescInfo'				=> 'Sahifalar sarlavhasida koʻrinadigan sayt sarlavhasiga qoʻshimcha. Sayt bir necha soʻz bilan nima haqida ekanini tushuntiradi.',
	'AdminName'					=> 'Sayt administratori:',
	'AdminNameInfo'				=> 'Saytni umumiy qoʻllab-quvvatlash uchun masʼul shaxsning foydalanuvchi nomi. Bu nom kirish huquqlarini aniqlash uchun ishlatilmaydi, lekin saytning bosh administratori nomiga mos kelishi maqbul.',

	'LanguageSection'			=> 'Til',
	'DefaultLanguage'			=> 'Standart til:',
	'DefaultLanguageInfo'		=> 'Roʻyxatdan oʻtmagan mehmonlarga koʻrsatiladigan xabarlar tilini, shuningdek mahalliy sozlamalarni belgilaydi.',
	'MultiLanguage'				=> 'Koʻp tilli qoʻllab-quvvatlash:',
	'MultiLanguageInfo'			=> 'Sahifa boʻyicha tilni tanlash imkoniyatini yoqish.',
	'AllowedLanguages'			=> 'Ruxsat etilgan tillar:',
	'AllowedLanguagesInfo'		=> 'Faqat foydalanmoqchi boʻlgan tillarni tanlash tavsiya etiladi, aks holda barcha tillar tanlanadi.',

	'CommentSection'			=> 'Izohlar',
	'AllowComments'				=> 'Izohlarga ruxsat:',
	'AllowCommentsInfo'			=> 'Izohlarni faqat mehmonlar uchun yoki faqat roʻyxatdan oʻtgan foydalanuvchilar uchun yoqish, yoki butun saytda ularni oʻchirish.',
	'SortingComments'			=> 'Izohlarni saralash:',
	'SortingCommentsInfo'		=> 'Sahifa izohlarining koʻrsatilish tartibini oʻzgartiradi — eng soʻngi yoki eng eski izoh tepada boʻlishi mumkin.',
	'CommentsOffset'			=> 'Izohlar sahifasi:',
	'CommentsOffsetInfo'		=> 'Standart koʻrsatiladigan izohlar sahifasi',

	'ToolbarSection'			=> 'Asboblar paneli',
	'CommentsPanel'				=> 'Izohlar paneli:',
	'CommentsPanelInfo'			=> 'Sahifa pastida izohlarning standart koʻrinishi.',
	'FilePanel'					=> 'Fayllar paneli:',
	'FilePanelInfo'				=> 'Sahifa pastida biriktmalarning standart koʻrinishi.',
	'TagsPanel'					=> 'Teglar paneli:',
	'TagsPanelInfo'				=> 'Sahifa pastida teglar panelining standart koʻrinishi.',

	'NavigationSection'			=> 'Navigatsiya',
	'ShowPermalink'				=> 'Doimiy havolani koʻrsatish:',
	'ShowPermalinkInfo'			=> 'Sahifaning joriy versiyasiga doimiy havolaning standart koʻrinishi.',
	'TocPanel'					=> 'Mundarija paneli:',
	'TocPanelInfo'				=> 'Sahifa mundarijasi panelining standart koʻrinishi (shablonlar qoʻllab-quvvatlashi kerak boʻlishi mumkin).',
	'SectionsPanel'				=> 'Boʻlimlar paneli:',
	'SectionsPanelInfo'			=> 'Standart ravishda qoʻshni sahifalar panelini koʻrsatish (shablonlar qoʻllab-quvvatlashi kerak).',
	'DisplayingSections'		=> 'Boʻlimlarni koʻrsatish:',
	'DisplayingSectionsInfo'	=> 'Oldingi variantlar belgilangan boʻlsa, faqat sahifaning quyi sahifalarini (<em>past</em>), faqat qoʻshni sahifalarni (<em>tepa</em>), ikkalasini yoki boshqasini (<em>daraxt</em>) koʻrsatish.',
	'MenuItems'					=> 'Menyu elementlari:',
	'MenuItemsInfo'				=> 'Koʻrsatiladigan menyu elementlarining standart soni (shablonlar qoʻllab-quvvatlashi kerak boʻlishi mumkin).',

	'HandlerSection'			=> 'Amallar',
	'HideRevisions'				=> 'Versiyalarni yashirish:',
	'HideRevisionsInfo'			=> 'Sahifa versiyalarining standart koʻrinishi.',
	'AttachmentHandler'			=> 'Biriktmalar amalini yoqish:',
	'AttachmentHandlerInfo'		=> 'Biriktmalar amalini koʻrsatishga imkon beradi.',
	'SourceHandler'				=> 'Manba amalini yoqish:',
	'SourceHandlerInfo'			=> 'Manba amalini koʻrsatishga imkon beradi.',
	'ExportHandler'				=> 'XML eksport amalini yoqish:',
	'ExportHandlerInfo'			=> 'XML eksport amalini koʻrsatishga imkon beradi.',

	'DiffModeSection'			=> 'Farqlar rejimlari',
	'DefaultDiffModeSetting'	=> 'Standart farqlar rejimi:',
	'DefaultDiffModeSettingInfo'=> 'Oldindan tanlangan farqlar rejimi.',
	'AllowedDiffMode'			=> 'Ruxsat etilgan farqlar rejimlari:',
	'AllowedDiffModeInfo'		=> 'Faqat foydalanmoqchi boʻlgan farqlar rejimlarini tanlash tavsiya etiladi, aks holda barchasi tanlanadi.',
	'NotifyDiffMode'			=> 'Bildirishnoma farqlar rejimi:',
	'NotifyDiffModeInfo'		=> 'Elektron pochta matnidagi bildirishnomalarda ishlatiladigan farqlar rejimi.',

	'EditingSection'			=> 'Tahrirlash',
	'EditSummary'				=> 'Tahrirlash izohi:',
	'EditSummaryInfo'			=> 'Tahrirlash rejimida oʻzgarishlar izohini koʻrsatadi.',
	'MinorEdit'					=> 'Kichik tahrirlash:',
	'MinorEditInfo'				=> 'Tahrirlash rejimida kichik tahrirlash variantini yoqish.',
	'SectionEdit'				=> 'Boʻlim boʻyicha tahrirlash:',
	'SectionEditInfo'			=> 'Sahifaning faqat bir boʻlimini tahrirlashga imkon beradi.',
	'ReviewSettings'			=> 'Koʻrib chiqish:',
	'ReviewSettingsInfo'		=> 'Tahrirlash rejimida koʻrib chiqish variantini yoqish.',
	'PublishAnonymously'		=> 'Anonim eʼlon qilishga ruxsat:',
	'PublishAnonymouslyInfo'	=> 'Foydalanuvchilarga anonim ravishda eʼlon qilishga imkon berish (ismni yashirish uchun).',

	'DefaultRenameRedirect'		=> 'Qayta nomlashda qayta yoʻnaltirish yaratish:',
	'DefaultRenameRedirectInfo'	=> 'Standart ravishda qayta nomlanayotgan sahifaning eski manziliga qayta yoʻnaltirish qoʻyishni taklif qilish.',
	'StoreDeletedPages'			=> 'Oʻchirilgan sahifalarni saqlash:',
	'StoreDeletedPagesInfo'		=> 'Sahifa, izoh yoki faylni oʻchirganingizda, uni maxsus boʻlimda saqlash, u yerda maʼlum bir muddat davomida koʻrib chiqish va tiklash uchun mavjud boʻladi (quyida batafsil).',
	'KeepDeletedTime'			=> 'Oʻchirilgan sahifalarni saqlash muddati:',
	'KeepDeletedTimeInfo'		=> 'Kunlardagi muddat. Bu faqat oldingi variant bilan birga maʼno kasb etadi. Entitylar hech qachon oʻchirilmasligini taʼminlash uchun nol qiymatdan foydalaning (bu holda administrator "savat"ni qoʻlda tozalashi mumkin).',
	'PagesPurgeTime'			=> 'Sahifa versiyalarini saqlash muddati:',
	'PagesPurgeTimeInfo'		=> 'Berilgan kunlar soni doirasidagi eski versiyalarni avtomatik ravishda oʻchirish. Nol kirsangiz, eski versiyalar oʻchirilmaydi.',
	'EnableReferrers'			=> 'Havola beruvchilarni yoqish:',
	'EnableReferrersInfo'		=> 'Tashqi havola beruvchilarni yaratish va koʻrsatishga imkon beradi.',
	'ReferrersPurgeTime'		=> 'Havola beruvchilarni saqlash muddati:',
	'ReferrersPurgeTimeInfo'	=> 'Havola beruvchi tashqi sahifalar tarixini berilgan kunlar sonidan koʻp vaqt saqlamaslik. Havola beruvchilar hech qachon oʻchirilmasligini taʼminlash uchun nol qiymatdan foydalaning (lekin faol tashrif qilinadigan saytda bu maʼlumotlar bazasi toshib ketishiga olib kelishi mumkin).',
	'EnableCounters'			=> 'Tashrif hisoblagichlari:',
	'EnableCountersInfo'		=> 'Har bir sahifa uchun tashrif hisoblagichlarini yoqish va oddiy statistikani koʻrsatishga imkon beradi. Sahifa egasi koʻrishlari hisobga olinmaydi.',

	// Syndication settings
	'SyndicationSettingsInfo'		=> 'Saytning standart veb tarqatish sozlamalarini nazorat qilish.',
	'SyndicationSettingsUpdated'	=> 'Tarqatish sozlamalari yangilandi.',

	'FeedsSection'				=> 'Oqimlar',
	'EnableFeeds'				=> 'Oqimlarni yoqish:',
	'EnableFeedsInfo'			=> 'Butun viki uchun RSS oqimlarini yoqish yoki oʻchirish.',
	'XmlChangeLink'				=> 'Oʻzgarishlar oqimi havolasi rejimi:',
	'XmlChangeLinkInfo'			=> 'XML Oʻzgarishlar oqimi elementlari qaysi manzerga havola qilishini belgilaydi.',
	'XmlChangeLinkMode'			=> [
		'1'		=> 'farqlar koʻrinishi',
		'2'		=> 'tahrirlangan sahifa',
		'3'		=> 'versiyalar roʻyxati',
		'4'		=> 'joriy sahifa',
	],

	'XmlSitemap'				=> 'XML sayt xaritasi:',
	'XmlSitemapInfo'			=> 'xml katalogi ichida %1 nomli XML fayl yaratadi. Sayt xaritasining manzilini asosiy katalogingizdagi robots.txt faylga quyidagicha qoʻshishingiz mumkin:',
	'XmlSitemapGz'				=> 'XML sayt xaritasini siqish:',
	'XmlSitemapGzInfo'			=> 'Agar xohlasangiz, sayt xaritasi matn faylingizni gzip bilan siqib, kanal talabini kamaytirishingiz mumkin.',
	'XmlSitemapTime'			=> 'XML sayt xaritasini yaratish vaqti:',
	'XmlSitemapTimeInfo'		=> 'Sayt xaritasini berilgan kunlar soni ichida faqat bir marta yaratish. Har bir sahifa oʻzgarishida yaratish uchun nol qiymatni belgilang.',

	'SearchSection'				=> 'Qidiruv',
	'OpenSearch'				=> 'OpenSearch:',
	'OpenSearchInfo'			=> 'XML katalogida OpenSearch tavsiflash faylini yaratadi va HTML sarlavhasida qidiruv plaginining avtomatik topilishini yoqish.',
	'SearchEngineVisibility'	=> 'Qidiruv motorlarini bloklash (qidiruv motorlariga koʻrinuvchanlik):',
	'SearchEngineVisibilityInfo'=> 'Qidiruv motorlarini bloklash, lekin oddiy mehmonlarga ruxsat berish. Sahifa sozlamalarini bekor qiladi. <br>Qidiruv motorlarini bu saytni indekslashdan qaytarishga undash. Bu soʻrovni bajarish qidiruv motorlariga bogʻliq.',



	// Appearance settings
	'AppearanceSettingsInfo'	=> 'Saytning standart koʻrsatish sozlamalarini nazorat qilish.',
	'AppearanceSettingsUpdated'	=> 'Koʻrinish sozlamalari yangilandi.',

	'LogoOff'					=> 'Oʻchiq',
	'LogoOnly'					=> 'logo',
	'LogoAndTitle'				=> 'logo va sarlavha',

	'LogoSection'				=> 'Logo',
	'SiteLogo'					=> 'Sayt logosi:',
	'SiteLogoInfo'				=> 'Sizning logotingiz odatda ilovaning yuqori chap burchagida koʻrinadi. Maksimal hajm 2 MiB. Eng maqbul oʻlchamlar 255 piksel kenglik va 55 piksel balandlik.',
	'LogoDimensions'			=> 'Logo oʻlchamlari:',
	'LogoDimensionsInfo'		=> 'Koʻrsatilayotgan logoning kengligi va balandligi.',
	'LogoDisplayMode'			=> 'Logoni koʻrsatish rejimi:',
	'LogoDisplayModeInfo'		=> 'Logoning koʻrinishini belgilaydi. Standart — oʻchiq.',

	'FaviconSection'			=> 'Favicon',
	'SiteFavicon'				=> 'Sayt favikoni:',
	'SiteFaviconInfo'			=> 'Sizning qisqartma ikonkangiz, yaʼni favicon, koʻpchilik brauzerlarining manzil satrida, varaqlarida va xatchoʻplarida koʻrsatiladi. Bu mavzuingiz faviconini bekor qiladi.',
	'SiteFaviconTooBig'			=> 'Favicon 64 × 64 px dan katta.',
	'ThemeColor'				=> 'Manzil satri uchun mavzu rangi:',
	'ThemeColorInfo'			=> 'Brauzer har bir sahifaning manzil satri rangini berilgan CSS rangi boʻyicha belgilaydi.',
	'ColorScheme'				=> 'Rang sxemasi:',
	'ColorSchemeInfo'			=> 'Vikining rang sxemasi. Mehmonlar va yangi foydalanuvchilar bu sxemani koʻradi; roʻyxatdan oʻtgan foydalanuvchilar uni oʻz sozlamalarida oʻzgartirishi mumkin.',
	'ColorSchemeAuto'			=> 'Avtomatik (tizim)',
	'ColorSchemeLight'			=> 'Yorugʻ',
	'ColorSchemeDark'			=> 'Qorongʻi',

	'LayoutSection'				=> 'Joylashuv',
	'Theme'						=> 'Mavzu:',
	'ThemeInfo'					=> 'Sayt tomonidan odatda ishlatiladigan shablona dizayni.',
	'ResetUserTheme'			=> 'Barcha foydalanuvchi mavzularini tiklash:',
	'ResetUserThemeInfo'		=> 'Barcha foydalanuvchi mavzularini tiklaydi. Ogohlantirish: Bu amal foydalanuvchilar tomonidan tanlangan barcha mavzularni umumiy standart mavzuga qaytaradi.',
	'SetBackUserTheme'			=> 'Barcha foydalanuvchi mavzularini %1 mavzusiga qaytarish.',
	'ThemesAllowed'				=> 'Ruxsat etilgan mavzular:',
	'ThemesAllowedInfo'			=> 'Foydalanuvchi tanlay oladigan ruxsat etilgan mavzularni tanlang; aks holda barcha mavjud mavzular ruxsat etiladi.',
	'ThemesPerPage'				=> 'Sahifadagi mavzular:',
	'ThemesPerPageInfo'			=> 'Sahifa egari sahifa xususiyatlari orqali tanlaydigan, sahifaga xos mavzularga ruxsat berish.',


	'StickyRails'				=> 'Yon panelalar:',
	'StickyRailsInfo'			=> 'Saytning chapdagi sahifa daraxti va oʻngdagi mundarija uchun standart sozlamalar. Kirgan foydalanuvchilar buni Foydalanuvchi sozlamalari → Navigatsiya boʻlimida oʻzgartirishi mumkin.',

	'StickyRailMode'			=> 'Panel joylashuvi rejimi:',
	'StickyRailModeInfo'		=> 'Panellar asosiy kontent ustuni nisbati qanday joylashadi.',
	'StickyRailModeAuto'		=> 'Avtomatik',
	'StickyRailModeOutside'		=> 'Tashqarida',
	'StickyRailModeInside'		=> 'Ichida',

	'StickyRailWidth'			=> 'Panel kengligi:',
	'StickyRailWidthInfo'		=> 'Har bir yon panelning pikseldagi kengligi (butun sayt uchun; foydalanuvchi boʻyicha oʻzgartirib boʻlmaydi).',

	'StickyToc'					=> 'Mundarija:',
	'StickyTocInfo'				=> 'Oʻngdagi yopishgan mundarija uchun standart.',
	'StickyTocEnable'			=> 'Standart yoqilgan boʻlsin',
	'StickyTocComments'			=> 'Izohlardagi sarlavhalarni qoʻshish',
	'StickyTocNeighbours'		=> 'Koʻrinadigan qoʻni-nechilar:',
	'StickyTocNeighboursTip'	=> '(0 = hammasini koʻrsatish)',
	'StickyTocMin'				=> 'Koʻrsatishdan oldingi minimal sarlavhalar soni:',

	'StickyTree'				=> 'Sahifa daraxti:',
	'StickyTreeInfo'			=> 'Chapdagi yopishgan qoʻni-nechi daraxti uchun standart.',
	'StickyTreeEnable'			=> 'Standart yoqilgan boʻlsin',
	'StickyTreeParent'			=> 'Ota sahifani koʻrsatish',
	'StickyTreeSiblings'		=> 'Akobina sahifalarni koʻrsatish',
	'StickyTreeChildren'		=> 'Bolak sahifalarni koʻrsatish',
	'StickyTreeAncestors'		=> 'Ajdodlar yoʻlini koʻrsatish',
	'StickyTreeDepth'			=> 'Bolaklar chuqurligi:',

	// System settings
	'SystemSettingsInfo'		=> 'Saytni nozik sozlash uchun masʼul parametrlar guruhi. Ularning taʼsiriga ishonchingiz boʻlmasa, oʻzgartirmang.',
	'SystemSettingsUpdated'		=> 'Tizim sozlamalari yangilandi',

	'DebugModeSection'			=> 'Nosozliklarni tuzatish rejimi',
	'DebugMode'					=> 'Nosozliklarni tuzatish rejimi:',
	'DebugModeInfo'				=> 'Dasturning bajarilish vaqti haqidagi telemetriya maʼlumotlarini ajratib olish va chiqarish. Diqqat: toʻliq batafsil rejim ajratilgan xotiraga qoʻshimcha talablar qoʻyadi, ayniqsa maʼlumotlar bazasi zaxirasi va tiklash kabi resursga bogʻliq amallarda.',
	'DebugModes'	=> [
		'0'		=> 'nosozliklarni tuzatish oʻchirilgan',
		'1'		=> 'faqat umumiy bajarilish vaqti',
		'2'		=> 'toʻliq vaqt',
		'3'		=> 'toʻliq batafsil (DBMS, kesh va h.k.)',
	],
	'DebugSqlThreshold'			=> 'RDBMS unumdorligi chegarasi:',
	'DebugSqlThresholdInfo'		=> 'Batafsil nosozliklarni tuzatish rejimida faqat belgilangan sekunddan koʻp vaqt oladigan soʻrovlarni hisobga oling.',
	'DebugAdminOnly'			=> 'Yopiq diagnostika:',
	'DebugAdminOnlyInfo'		=> 'Dasturning (va DBMS) nosozlik maʼlumotlarini faqat administratorga koʻrsating.',

	'CachingSection'			=> 'Kesh sozlamalari',
	'Cache'						=> 'Tayyorlangan sahifalarni keshlash:',
	'CacheInfo'					=> 'Keyingi yukilishni tezlashtirish uchun tayyorlangan sahifalarni mahalliy keshga saqlang. Faqat roʻyxatdan oʻtmagan mehmonlar uchun amal qiladi.',
	'CacheTtl'					=> 'Keshlangan sahifalarning umriga:',
	'CacheTtlInfo'				=> 'Sahifalarni koʻrsatilgan sekunddan koʻp vaqtga keshlamang.',
	'CacheSql'					=> 'DBMS soʻrovlarini keshlash:',
	'CacheSqlInfo'				=> 'Baʼzi resursga bogʻliq SQL soʻrovlarining natijalarini mahalliy keshda saqlang.',
	'CacheSqlTtl'				=> 'Keshlangan SQL soʻrovlarining umriga:',
	'CacheSqlTtlInfo'			=> 'SQL soʻrovlarining natijalarini koʻrsatilgan sekunddan koʻp vaqtga keshlamang. 1200 dan katta qiymatlar tavsiya etilmaydi.',

	'LogSection'				=> 'Jurnal sozlamalari',
	'LogLevelUsage'				=> 'Jurnaldan foydalanish:',
	'LogLevelUsageInfo'			=> 'Jurnalda qayd etiladigan hodisalarning eng past ustuvorligi.',
	'LogThresholds'	=> [
		'0'		=> 'jurnal saqlanmasin',
		'1'		=> 'faqat kritik daraja',
		'2'		=> 'eng yuqori darajadan',
		'3'		=> 'yuqori darajadan',
		'4'		=> 'oʻrtacha',
		'5'		=> 'past darajadan',
		'6'		=> 'eng past daraja',
		'7'		=> 'hammasini yozish',
	],
	'LogDefaultShow'			=> 'Jurnal koʻrsatish rejimi:',
	'LogDefaultShowInfo'		=> 'Standart holda jurnalda koʻrsatiladigan hodisalarning eng past ustuvorligi.',
	'LogModes'	=> [
		'1'		=> 'faqat kritik daraja',
		'2'		=> 'eng yuqori darajadan',
		'3'		=> 'yuqori darajadan',
		'4'		=> 'oʻrtacha',
		'5'		=> 'past darajadan',
		'6'		=> 'eng past darajadan',
		'7'		=> 'hammasini koʻrsatish',
	],
	'LogPurgeTime'				=> 'Jurnarni saqlash muddati:',
	'LogPurgeTimeInfo'			=> 'Hodisa jurnalini koʻrsatilgan kunlar sonidan keyin olib tashlang.',

	'PrivacySection'			=> 'Maxfiylik',
	'AnonymizeIp'				=> 'Foydalanuvchilarning IP manzillarini anonimlashtirish:',
	'AnonymizeIpInfo'			=> 'IP manzillarini imkon boʻlgan joylarda anonimlashtiring (yaʼni sahifa, versiya yoki murojaatlar).',

	'ReverseProxySection'		=> 'Teskari proksi',
	'ReverseProxy'				=> 'Teskari proksidan foydalanish:',
	'ReverseProxyInfo'			=> 'Bu sozlamani yoqing, X-Forwarded-For sarlavhalarida saqlangan maʼlumotlarni tekshirish orqali masofaviy mijozning toʻgʻri IP manzilini aniqlash uchun. X-Forwarded-For sarlavhalari Squid yoki Pound kabi teskari proksi server orqali ulanayotgan mijoz tizimlarini aniqlashning standart usuli. Teskari proksi serverlar koʻp tashrif etiladigan saytlarning unumdorligini oshirish uchun tez-tez ishlatiladi va boshqa sayt keshlash, xavfsizlik yoki shifrlash foydalarini ham taqdim etishi mumkin. Agar bu WackoWiki oʻrnatmasi teskari proksi ortida ishlayotgan boʻlsa, toʻgʻri IP manzili maʼlumotlari WackoWiki sessiya boshqaruvi, jurnal, statistika va kirish boshqaruvi tizimlarida toʻgʻri qamrab olinishi uchun bu sozlamani yoqish kerak; agar bu sozlamaga ishonchingiz yoʻq boʻlsa, teskari proksingiz yoʻq boʻlsa yoki WackoWiki umumiy hosting muhitida ishlayotgan boʻlsa, bu sozlamani oʻchirib qoldiring.',
	'ReverseProxyHeader'		=> 'Teskari proksi sarlavhasi:',
	'ReverseProxyHeaderInfo'	=> "Proksi serveringiz mijoz IP manzilini X-Forwarded-For dan boshqa sarlavhada yuborayotgan boʻlsa, bu qiymatni oʻrnating.\n									 X-Forwarded-For sarlavhasi vergul bilan ajratilgan IP manzillari roʻyxati;\n									 faqat oxirgisi (eng chapdagi) ishlatiladi.",
	'ReverseProxyAddresses'		=> 'reverse_proxy IP manzillari massivini qabul qiladi:',
	'ReverseProxyAddressesInfo'	=> "Bu massivning har bir elementi sizning teskari proksilaringizdan birining IP manzilidir.\n									 Bu massivdan foydalanganda, WackoWiki X-Forwarded-For sarlavhalarida saqlangan maʼlumotga faqat\n									 shunda ishonadi: soʻrov veb serveringizga sizning teskari proksilaringizdan biridan kelganda,\n									 yaʼni masofaviy IP manzil shulardan biri boʻlsa.\n									 Aks holda mijoz X-Forwarded-For sarlavhalarini soxta qilib,\n									 toʻgʻridan-toʻgʻri veb serveringizga ulanishi mumkin.",

	'SessionSection'				=> 'Sessiya bilan ishlash',
	'SessionStorage'				=> 'Sessiyani saqlash:',
	'SessionStorageInfo'			=> 'Bu tanlov sessiya maʼlumotlarining qayerda saqlanishini belgilaydi. Standart ravishda fayl yoki maʼlumotlar bazasi saqlash tanlanadi.',
	'SessionModes'	=> [
		'1'		=> 'Fayl',
		'2'		=> 'Maʼlumotlar bazasi',
	],
	'SessionNotice'					=> 'Sessiya tugashini bildirishnoma:',
	'SessionNoticeInfo'				=> 'Sessiyaning tugash sababini koʻrsatadi.',
	'LoginNotice'					=> 'Kirish bildirishnoma:',
	'LoginNoticeInfo'				=> 'Kirish bildirishnomasini koʻrsatadi.',

	'RewriteMode'					=> '<code>mod_rewrite</code> dan foydalanish:',
	'RewriteModeInfo'				=> "Agar veb serveringiz bu imkoniyatni qoʻllab-quvvatlayotgan boʻlsa, sahifa manzillarini chiroyli koʻrsatish uchun yoqing.<br>\n						<span class=\"cite\">Bu qiymat HTTP_MOD_REWRITE yoqilgan boʻlsa, yoqilgan yoki yoqilmaganidan qatʼi nazar, ish vaqtida Settings klassi tomonidan qayta yozilishi mumkin.",

	// Permissions settings
	'PermissionsSettingsInfo'		=> 'Kirish nazorati va ruxsatlar uchun masʼul parametrlar.',
	'PermissionsSettingsUpdated'	=> 'Ruxsatlar sozlamalari yangilandi',

	'PermissionsSection'		=> 'Huquqlar va imtiyozlar',
	'ReadRights'				=> 'Oʻqish huquqi standarti:',
	'ReadRightsInfo'			=> 'Yaratilgan asosiy sahifalarga, shuningdek ota sahifa ACLari belgilanmaydigan sahifalarga beriladigan standart.',
	'WriteRights'				=> 'Yozish huquqi standarti:',
	'WriteRightsInfo'			=> 'Yaratilgan asosiy sahifalarga, shuningdek ota sahifa ACLari belgilanmaydigan sahifalarga beriladigan standart.',
	'CommentRights'				=> 'Izoh qoldirish huquqi standarti:',
	'CommentRightsInfo'			=> 'Yaratilgan asosiy sahifalarga, shuningdek ota sahifa ACLari belgilanmaydigan sahifalarga beriladigan standart.',
	'CreateRights'				=> 'Bolak sahifa yaratish huquqi standarti:',
	'CreateRightsInfo'			=> 'Yaratilgan bolak sahifalarga beriladigan standart.',
	'UploadRights'				=> 'Yuklash huquqi standarti:',
	'UploadRightsInfo'			=> 'Standart yuklash huquqi.',
	'RenameRights'				=> 'Global qayta nomlash huquqi:',
	'RenameRightsInfo'			=> 'Sahifalarni erkin qayta nomlash (koʻchirish) huquqlari roʻyxati.',

	'LockAcl'					=> 'Barcha ACL larni faqat oʻqishga kilitlash:',
	'LockAclInfo'				=> '<span class="cite">Barcha sahifalarning ACL sozlamalarini faqat oʻqishga qayta yozadi.</span><br>Bu loyiha tugaganida, xavfsizlik sabablaridan muharrirlikni vaqtincha yopish kerak boʻlganda yoki zaiflik yoki vulnerabellikka javoban favqulodda choralar koʻrilganda foydali boʻlishi mumkin.',
	'HideLocked'				=> 'Kirish mumkin boʻlmagan sahifalarni yashirish:',
	'HideLockedInfo'			=> 'Foydalanuvchi sahifani oʻqish huquqiga ega boʻlmasa, uni turli sahifa roʻyxatlarida yashiring (ammo matndagi havola koʻrinib turganda qoladi).',
	'RemoveOnlyAdmins'			=> 'Sahifalarni faqat administratorlar oʻchira oladi:',
	'RemoveOnlyAdminsInfo'		=> 'Administratorlardan tashqari barchaga sahifalarni oʻchirish huquqini bering. Birinchi cheklov oddiy sahifalarning egalariga qoʻllaniladi.',
	'OwnersRemoveComments'		=> 'Sahifa egalari izohlarni oʻchira oladi:',
	'OwnersRemoveCommentsInfo'	=> 'Sahifa egalariga oʻz sahifalaridagi izohlarni moderatsiya qilishga ruxsat bering.',
	'OwnersEditCategories'		=> 'Egalar sahifa kategoriyalarini tahrirlashi mumkin:',
	'OwnersEditCategoriesInfo'	=> 'Egalarga saytning sahifa kategoriya roʻyxatini oʻzgartirishga (soʻz qoʻshish, soʻz oʻchirish), sahifaga biriktirishga ruxsat bering.',
	'TermHumanModeration'		=> 'Inson moderatsiyasi muddati:',
	'TermHumanModerationInfo'	=> 'Moderatorlar izohlarni faqat ular shu kunlar sonisidan koʻp vaqt oldin yaratilgan boʻlsa tahrirlashi mumkin (bu cheklov mavzudagi oxirgi izohga qoʻllanmaydi).',

	'UserCanDeleteAccount'		=> 'Foydalanuvchilarga oʻz hisoblarini oʻchirishga ruxsat berish',

	// Security settings
	'SecuritySettingsInfo'		=> 'Platformaning umumiy xavfsizligi, xavfsizlik cheklovlari va qoʻshimcha xavfsizlik tizimlari uchun masʼul parametrlar.',
	'SecuritySettingsUpdated'	=> 'Xavfsizlik sozlamalari yangilandi',

	'AllowRegistration'			=> 'Onlayn roʻyxatdan oʻtish:',
	'AllowRegistrationInfo'		=> 'Foydalanuvchilarni roʻyxatdan oʻtkazishga ruxsat bering. Bu tanlovni oʻchirish erkin roʻyxatdan oʻtishga toʻsqinlik qiladi, ammo sayt administratori foydalanuvchilarni roʻyxatdan oʻtkazishda davom etadi.',
	'ApproveNewUser'			=> 'Yangi foydalanuvchilarni tasdiqlash:',
	'ApproveNewUserInfo'		=> 'Administratorlarga foydalanuvchilar roʻyxatdan oʻtgandan keyin ularni tasdiqlashga imkon beradi. Faqat tasdiqlangan foydalanuvchilar saytga kirishi mumkin boʻladi.',
	'PersistentCookies'			=> 'Doimiy cookie\'lar:',
	'PersistentCookiesInfo'		=> 'Doimiy cookie\'larga ruxsat bering.',
	'DisableWikiName'			=> 'WikiName ni oʻchirish:',
	'DisableWikiNameInfo'		=> 'Foydalanuvchilar uchun majburiy WikiName dan foydalanishni oʻchiring. Bu foydalanuvchilarning anʼanaviy taxalluslar bilan roʻyxatdan oʻtishiga imkon beradi (NameSurname kabi CamelCase shaklidagi nomlar majburiy emas).',
	'UsernameLength'			=> 'Foydalanuvchi nomining uzunligi:',
	'UsernameLengthInfo'		=> 'Foydalanuvchi nomlaridagi belgilar sonining minimal va maksimal qiymati.',

	'EmailSection'				=> 'Elektron pochta',
	'AllowEmailReuse'			=> 'Elektron pochta manzilini qayta ishlatishga ruxsat berish:',
	'AllowEmailReuseInfo'		=> 'Turli foydalanuvchilar bir xil elektron pochta manzili bilan roʻyxatdan oʻta oladi.',
	'EmailConfirmation'			=> 'Elektron pochmani tasdiqlashni majburlash:',
	'EmailConfirmationInfo'		=> 'Foydalanuvchi saytga kirishdan oldin oʻz elektron pochta manzilini tasdiqlashi talab qilinadi.',
	'AllowedEmailDomains'		=> 'Ruxsat etilgan elektron pochta domenlari:',
	'AllowedEmailDomainsInfo'	=> 'Vergul bilan ajratilgan elektron pochta domenlari, masalan <code>example.com, local.lan</code> va h.k. Koʻrsatilmasa, barcha elektron pochta domenlari ruxsat etiladi.',
	'ForbiddenEmailDomains'		=> 'Taqiqlangan elektron pochta domenlari:',
	'ForbiddenEmailDomainsInfo'	=> 'Vergul bilan ajratilgan taqiqlangan elektron pochta domenlari, masalan <code>example.com, local.lan</code> va h.k. Faqat ruxsat etilgan elektron pochta domenlari roʻyxati boʻsh boʻlganda taʼsir qiladi.',

	'CaptchaSection'			=> 'CAPTCHA',
	'EnableCaptcha'				=> 'Captcha ni yoqish:',
	'EnableCaptchaInfo'			=> 'Yoqilgan boʻlsa, quyidagi holatlarda yoki xavfsizlik chegarasiga yetilganda captcha koʻrsatiladi.',
	'CaptchaComment'			=> 'Yangi izoh:',
	'CaptchaCommentInfo'		=> 'Spam ga qarshi himoya sifatida roʻyxatdan oʻtmagan foydalanuvchilar izoh joylashtirilishidan oldin captcha ni toʻldirishi shart.',
	'CaptchaPage'				=> 'Yangi sahifa:',
	'CaptchaPageInfo'			=> 'Spam ga qarshi himoya sifatida roʻyxatdan oʻtmagan foydalanuvchilar yangi sahifa yaratishidan oldin captcha ni toʻldirishi shart.',
	'CaptchaEdit'				=> 'Sahifani tahrirlash:',
	'CaptchaEditInfo'			=> 'Spam ga qarshi himoya sifatida roʻyxatdan oʻtmagan foydalanuvchilar sahifalarni tahrirlashdan oldin captcha ni toʻldirishi shart.',
	'CaptchaRegistration'		=> 'Roʻyxatdan oʻtish:',
	'CaptchaRegistrationInfo'	=> 'Spam ga qarshi himoya sifatida roʻyxatdan oʻtmagan foydalanuvchilar roʻyxatdan oʻtishdan oldin captcha ni toʻldirishi shart.',

	'TlsSection'				=> 'TLS sozlamalari',
	'TlsConnection'				=> 'TLS ulanishi:',
	'TlsConnectionInfo'			=> 'TLS bilan himoyalangan ulanishdan foydalaning. <span class="cite">Serverda talab qilinadigan oldindan oʻrnatilgan TLS sertifikatini yoqing, aks holda administrativ panoga kirishingizni yoʻqotasiz!</span><br>Shuningdek, Cookie Secure Flag qoʻyilishi yoki yoʻqligini aniqlaydi: <code>secure</code> belgisi cookie\'lar faqat xavfsiz ulanishlar orqali yuborilishi kerakligini koʻrsatadi.',
	'TlsImplicit'				=> 'Majburiy TLS:',
	'TlsImplicitInfo'			=> 'Mijozni HTTP dan HTTPS ga majburan qayta ulash. Bu tanlov oʻchirilgan boʻlsa, mijoz ochiq HTTP kanali orqali saytni koʻrishi mumkin.',

	'HttpSecurityHeaders'		=> 'HTTP xavfsizlik sarlavhalari',
	'EnableSecurityHeaders'		=> 'Xavfsizlik sarlavhalarini yoqish:',
	'EnableSecurityHeadersinfo'	=> 'Xavfsizlik sarlavhalarini belgilang (kadr buzish, clickjacking/XSS/CSRF himoyasi). <br>CSP baʼzi holatlarda muammolar keltirishi mumkin (masalan, ishlab chiqish paytida), yoki tasdiqdan tashqarida joylashgan resurslardan (rasm yoki skript kabi) foydalanuvchi qoʻshimchalar bilan ishlaganda. <br>Content Security Policy ni oʻchirish xavfsizlik xavfi tugʻdiradi!',
	'Csp'						=> 'Kontent xavfsizlik siyosati (CSP):',
	'CspInfo'					=> 'CSP ni sozlash qaysi siyosatlarni qoʻllashni va soʻng ularni belgilab, Content-Security-Policy orqali siyosatingizni oʻrnatishni oʻz ichiga oladi.',
	'PolicyModes'	=> [
		'0'		=> 'oʻchirilgan',
		'1'		=> 'qatiy',
		'2'		=> 'maxsus',
	],
	'PermissionsPolicy'			=> 'Ruxsatlar siyosati:',
	'PermissionsPolicyInfo'		=> 'HTTP Permissions-Policy sarlavhasi brauzerning kuchli turli xususiyatlarini aniq yoqish yoki oʻchirish mexanizmini taqdim etadi.',
	'ReferrerPolicy'			=> 'Referrer siyosati:',
	'ReferrerPolicyInfo'		=> 'Referrer-Policy HTTP sarlavhasi Referer sarlavhasi bilan yuborilgan qaysi murojaat maʼlumotlari javobga kiritilishi kerakligini boshqaradi.',
	'ReferrerPolicyModes'	=> [
		'0'		=> '[off]',
		'1'		=> 'no-referrer',
		'2'		=> 'no-referrer-when-downgrade',
		'3'		=> 'same-origin',
		'4'		=> 'origin',
		'5'		=> 'strict-origin',
		'6'		=> 'origin-when-cross-origin',
		'7'		=> 'strict-origin-when-cross-origin',
		'8'		=> 'unsafe-url'],

	'UserPasswordSection'		=> 'Foydalanuvchi parollarining saqlanishi',
	'PwdMinChars'				=> 'Parolning minimal uzunligi:',
	'PwdMinCharsInfo'			=> 'Uzun parollar qisqa parollardan albatta xavfsizroq (masalan, 12 dan 16 belgigacha).<br>Parollar oʻrniga iboralar (passphrase) ishlatish tavsiya etiladi.',
	'AdminPwdMinChars'			=> 'Administrator parolining minimal uzunligi:',
	'AdminPwdMinCharsInfo'		=> 'Uzun parollar qisqa parollardan albatta xavfsizroq (masalan, 15 dan 20 belgigacha).<br>Parollar oʻrniga iboralar (passphrase) ishlatish tavsiya etiladi.',
	'PwdCharComplexity'			=> 'Parol talab qilinadigan murakkabligi:',
	'PwdCharClasses'	=> [
		'0'		=> 'tekshirilmaydi',
		'1'		=> 'har qanday harflar + raqamlar',
		'2'		=> 'katta va kichik harflar + raqamlar',
		'3'		=> 'katta va kichik harflar + raqamlar + belgilar',
	],
	'PwdUnlikeLogin'			=> 'Qoʻshimcha murakkablik:',
	'PwdUnlikes'	=> [
		'0'		=> 'tekshirilmaydi',
		'1'		=> 'parol login bilan bir xil emas',
		'2'		=> 'parol foydalanuvchi nomini oʻz ichiga olmaydi',
	],

	'LoginSection'				=> 'Kirish',
	'MaxLoginAttempts'			=> 'Har bir foydalanuvchi nomi uchun kirish urinishlarining maksimal soni:',
	'MaxLoginAttemptsInfo'		=> 'Spam botga qarshi vazifa ishga tushishidan oldin bitta hisobga ruxsat etiladigan kirish urinishlari soni. Turli foydalanuvchi hisoblari uchun spam botga qarshi vazifani ishga tushirmaslik uchun 0 ni kiriting.',
	'IpLoginLimitMax'			=> 'Har bir IP manzil uchun kirish urinishlarining maksimal soni:',
	'IpLoginLimitMaxInfo'		=> 'Spam botga qarshi vazifa ishga tushishidan oldin bitta IP manzildan ruxsat etiladigan kirish urinishlari chegarasi. IP manzillar spam botga qarshi vazifani ishga tushirmasligi uchun 0 ni kiriting.',

	'FormsSection'				=> 'Formalar',
	'FormTokenTime'				=> 'Formalarni yuborishning maksimal vaqti:',
	'FormTokenTimeInfo'			=> 'Foydalanuvchining formani yuborishga vaqti (sekundda).<br> Eʼtibor bering: sessiya muddati tugasa, bu sozlamadan qatʼi nazar forma yaroqsiz boʻlishi mumkin.',

	'SessionLength'				=> 'Sessiya cookie\'\'ining muddati:',
	'SessionLengthInfo'			=> 'Foydalanuvchi sessiyasi cookie\'\'ining umr muddati odatda (kunlarda).',
	'CommentDelay'				=> 'Izohlarga qarshi suv toʻkishi:',
	'CommentDelayInfo'			=> 'Yangi foydalanuvchi izohlarini joylashtirish orasidagi minimal kechikish (sekundda).',
	'IntercomDelay'				=> 'Shaxsiy muloqotlarga qarshi suv toʻkishi:',
	'IntercomDelayInfo'			=> 'Shaxsiy xabarlarni yuborish orasidagi minimal kechikish (sekundda).',
	'RegistrationDelay'			=> 'Roʻyxatdan oʻtish vaqti chegarasi:',
	'RegistrationDelayInfo'		=> 'Botlarni odamlardan ajratish uchun roʻyxatdan oʻtish shaklini toʻldirishning minimal vaqti chegarasi (sekundda).',

	// Formatter settings
	'FormatterSettingsInfo'		=> 'Saytni nozik sozlash uchun masʼul parametrlar guruhi. Ularning taʼsiriga ishonchingiz boʻlmasa, oʻzgartirmang.',
	'FormatterSettingsUpdated'	=> 'Formatlash sozlamalari yangilandi',

	'TextHandlerSection'		=> 'Matn boshqaruvchisi:',
	'Typografica'				=> 'Tipografik tahrirchi:',
	'TypograficaInfo'			=> 'Bu tanlovni oʻchirish izoh qoʻshish va sahifalarni saqlash amallarini tezlashtiradi.',
	'Paragrafica'				=> 'Paragrafika belgilari:',
	'ParagraficaInfo'			=> 'Oldingi tanlovga oʻxshash, ammo avtomatik mundarija (<code>{{toc}}</code>) ishlashdan chiqariladi.',
	'AllowRawhtml'				=> 'Global HTML qoʻllab-quvvatlash:',
	'AllowRawhtmlInfo'			=> 'Bu tanlov ochiq sayt uchun potensial jihatdan xavfsiz emas.',
	'SafeHtml'					=> 'HTML ni filtrlash:',
	'SafeHtmlInfo'				=> 'Xavfli HTML obyektlarining saqlanishining oldini oladi. HTML qoʻllab-quvvatlashga ega ochiq saytda filtrni oʻchirish <span class="underline">juda</span> nomutanosib!',

	'WackoFormatterSection'		=> 'Viki matn formati (Wacko formati)',
	'X11colors'					=> 'X11 ranglaridan foydalanish:',
	'X11colorsInfo'				=> '<code>??(rang) fon??</code> va <code>!!(rang) matn!!</code> uchun mavjud ranglarni kengaytiradi. Bu tanlovni oʻchirish izoh qoʻshish va sahifalarni saqlash amallarini tezlashtiradi.',
	'WikiLinks'					=> 'Viki havolalarini oʻchirish:',
	'WikiLinksInfo'				=> '<code>CamelCaseWords</code> uchun havola qoʻyishni oʻchiradi: CamelCase soʻzlaringiz endi yangi sahifaga toʻgʻridan-toʻgʻri havola qilinmaydi. Bu turli nomlar maydonlari/klasterlari boʻyicha ishlaganingizda foydali. Standart ravishda oʻchirilgan.',
	'BracketsLinks'				=> 'Qavsli havolalarni oʻchirish:',
	'BracketsLinksInfo'			=> '<code>[[havola]]</code> va <code>((havola))</code> sintaksisini oʻchiradi.',
	'Formatters'				=> 'Formatlash vositalarini oʻchirish:',
	'FormattersInfo'			=> 'Belgilash uchun ishlatiladigan <code>%%code%%</code> sintaksisini oʻchiradi.',
	'LegacyInlineCode'			=> 'Qator ichidagi kodni tahlil qilish',
	'LegacyInlineCodeInfo'		=> '<code>##code##</code> ichidagi viki markupini tahlil qilish (<span class="cite">eskirgan, olib tashlanadi</span>)',

	'DateFormatsSection'		=> 'Sana formatlari',
	'DateFormat'				=> 'Sana formati:',
	'DateFormatInfo'			=> '(kun, oy, yil)',
	'TimeFormat'				=> 'Vaqt formati:',
	'TimeFormatInfo'			=> '(soat, daqiqa)',
	'TimeFormatSeconds'			=> 'Aniq vaqt formati:',
	'TimeFormatSecondsInfo'		=> '(soat, daqiqa, soniya)',
	'NameDateMacro'				=> '<code>::@::</code> makrosining formati:',
	'NameDateMacroInfo'			=> '(ism, vaqt), masalan <code>UserName (17.11.2016 16:48)</code>',
	'Timezone'					=> 'Vaqt zonasi:',
	'TimezoneInfo'				=> 'Roʻyxatdan oʻtmagan foydalanuvchilar (mehmonlar) uchun vaqtlarni koʻrsatishda ishlatiladigan vaqt zonasi. Kirgan foydalanuvchilar oʻz vaqt zonasini foydalanuvchi sozlamalarida oʻzgartirishi mumkin.',
	'AmericanDate'				=> 'Amerika sana formati:',
	'AmericanDateInfo'			=> 'Ingliz tili uchun amerika sana formatini standart sifatida ishlatadi.',

	'Canonical'					=> 'Toʻliq kanonik URL lardan foydalanish:',
	'CanonicalInfo'				=> 'Barcha havolalar %1 shaklidagi mutlaq URL lar sifatida yaratiladi. Server ildiziga nisbatan %2 shaklidagi URL larni afzal koʻrish kerak.',
	'LinkTarget'				=> 'Tashqi havolalar qayerda ochiladi:',
	'LinkTargetInfo'			=> 'Har bir tashqi havola yangi brauzer oynasida ochiladi. Havola sintaksisiga <code>target="_blank"</code> qoʻshiladi.',
	'Noreferrer'				=> 'noreferrer:',
	'NoreferrerInfo'			=> 'Mijoz giperhavolaga bosgananda brauzer HTTP referer sarlavhasini yubormasligi talab qilinadi. Havola sintaksisiga <code>rel="noreferrer"</code> qoʻshiladi.',
	'Nofollow'					=> 'nofollow:',
	'NofollowInfo'				=> 'Qidiruv motorlariga havolalar maqsad sahifaning qidiruv motori indeksidagi reytingiga taʼsir qilmasligi kerakligini bildiradi. Havola sintaksisiga <code>rel="nofollow"</code> qoʻshiladi.',
	'UrlsUnderscores'			=> 'Manzillarni (URL) chiziqcha bilan ajratish:',
	'UrlsUnderscoresInfo'		=> 'Masalan, %1 bu tanlov bilan %2 ga aylanadi.',
	'ShowSpaces'				=> 'WikiName larda boʻshliqlarni koʻrsatish:',
	'ShowSpacesInfo'			=> 'WikiName larda boʻshliqlarni koʻrsatish, masalan, bu variant bilan <code>MyName</code> <code>My Name</code> koʻrinishida koʻrsatiladi.',
	'NumerateLinks'				=> 'Chop etish koʻrinishida havolalarni sanab oʻtish:',
	'NumerateLinksInfo'			=> 'Bu variant bilan chop etish koʻrinishining pastida barcha havolalar sanab oʻtiladi va roʻyxatlanadi.',
	'YouareHereText'			=> 'Oʻziga oʻz havolalarini vizual koʻrsatish va oʻchirish:',
	'YouareHereTextInfo'		=> 'Bir xil sahifaga olib boradigan havolalarni <code>&lt;b&gt;####&lt;/b&gt;</code> yordamida vizual koʻrsatish. Barcha oʻziga oʻz havolalari havola formatini yoʻqotadi, lekin qalin matn koʻrinishida koʻrsatiladi.',

	// Pages settings
	'PagesSettingsInfo'			=> 'Bu yerda vikida ishlatiladigan tizimning asosiy sahifalarini oʻrnatish yoki oʻzgartirish mumkin. Iltimos, bu yerdagi sozlamalaringizga muvofiq vikidagi tegishli sahifalarni yaratish yoki oʻzgartirishni unutmang.',
	'PagesSettingsUpdated'		=> 'Sozlamalar asosiy sahifalari yangilandi',

	'ListCount'					=> 'Roʻyxatdagi elementlar soni:',
	'ListCountInfo'				=> 'Mehmon uchun har bir roʻyxatda koʻrsatiladigan elementlar soni, shuningdek yangi foydalanuvchilar uchun standart qiymat.',

	'ForumSection'				=> 'Forum sozlamalari',
	'ForumCluster'				=> 'Forum klasteri:',
	'ForumClusterInfo'			=> 'Forum boʻlimi uchun ildiz klaster (amal %1).',
	'ForumTopics'				=> 'Sahifadagi mavzular soni:',
	'ForumTopicsInfo'			=> 'Forum boʻlimlarida roʻyxatning har bir sahifasida koʻrsatiladigan mavzular soni (amal %1).',
	'CommentsCount'				=> 'Sahifadagi izohlar soni:',
	'CommentsCountInfo'			=> 'Izohlar roʻyxatining har bir sahifasida koʻrsatiladigan izohlar soni. Bu saytdagi barcha izohlarga qoʻllanadi, faqat forunda yozilganlar emas.',

	'NewsSection'				=> 'Yangiliklar boʻlimi',
	'NewsCluster'				=> 'Yangiliklar klasteri:',
	'NewsClusterInfo'			=> 'Yangiliklar boʻlimi uchun ildiz klaster (amal %1).',
	'NewsStructure'				=> 'Yangiliklar klasteri tuzilmasi:',
	'NewsStructureInfo'			=> 'Maqolalarni ixtiyoriy ravishda yil/oy yoki hafta boʻyicha ichki klasterlarda saqlaydi (masalan <code>[cluster]/[year]/[month]</code>).',

	'LicenseSection'			=> 'Litsenziya',
	'DefaultLicense'			=> 'Standart litsenziya:',
	'DefaultLicenseInfo'		=> 'Mazmuni qaysi litsenziya ostida chiqarilishi mumkin.',
	'EnableLicense'				=> 'Litsenziyani yoqish:',
	'EnableLicenseInfo'			=> 'Litsenziya maʼlumotlarini koʻrsatish uchun yoqing.',
	'LicensePerPage'			=> 'Sahifa boʻyicha litsenziya:',
	'LicensePerPageInfo'		=> 'Sahifa egasi sahifa xususiyatlari orqali tanlaydigan, sahifa boʻyicha litsenziyani ruxsat berish.',

	'ServicePagesSection'		=> 'Xizmat sahifalari',
	'RootPage'					=> 'Bosh sahifa:',
	'RootPageInfo'				=> 'Asosiy sahifangizning tegi, foydalanuvchi saytingizga tashrif kelganda avtomatik ochiladi.',

	'PrivacyPage'				=> 'Maxfiylik siyosati:',
	'PrivacyPageInfo'			=> 'Saytning maxfiylik siyosati joylashgan sahifa.',

	'TermsPage'					=> 'Siyosat va qoidalar:',
	'TermsPageInfo'				=> 'Sayt qoidalari joylashgan sahifa.',

	'SearchPage'				=> 'Qidiruv:',
	'SearchPageInfo'			=> 'Qidiruv shakli joylashgan sahifa (amal %1).',
	'RegistrationPage'			=> 'Roʻyxatdan oʻtish:',
	'RegistrationPageInfo'		=> 'Yangi foydalanuvchilarni roʻyxatdan oʻtkazish sahifasi (amal %1).',
	'LoginPage'					=> 'Foydalanuvchi kirishi:',
	'LoginPageInfo'				=> 'Saytdagi kirish sahifasi (amal %1).',
	'SettingsPage'				=> 'Foydalanuvchi sozlamalari:',
	'SettingsPageInfo'			=> 'Foydalanuvchi profilini sozlash sahifasi (amal %1).',
	'PasswordPage'				=> 'Parolni oʻzgartirish:',
	'PasswordPageInfo'			=> 'Foydalanuvchi parolini oʻzgartirish / soʻrash shakli joylashgan sahifa (amal %1).',
	'UsersPage'					=> 'Foydalanuvchilar roʻyxati:',
	'UsersPageInfo'				=> 'Roʻyxatdan oʻtgan foydalanuvchilar roʻyxati joylashgan sahifa (amal %1).',
	'CategoryPage'				=> 'Kategoriya:',
	'CategoryPageInfo'			=> 'Kategoriyalangan sahifalar roʻyxati joylashgan sahifa (amal %1).',
	'GroupsPage'				=> 'Guruhlar:',
	'GroupsPageInfo'			=> 'Faol guruhlar roʻyxati joylashgan sahifa (amal %1).',
	'WhatsNewPage'				=> 'Yangi nimalar:',
	'WhatsNewPageInfo'			=> 'Yangi, oʻchirilgan yoki oʻzgarilgan sahifalar, yangi biriktmalar va izohlar roʻyxati joylashgan sahifa. (amal %1).',
	'ChangesPage'				=> 'Soʻnggi oʻzgarishlar:',
	'ChangesPageInfo'			=> 'Oxirgi oʻzgartirilgan sahifalar roʻyxati joylashgan sahifa (amal %1).',
	'CommentsPage'				=> 'Soʻnggi izohlar:',
	'CommentsPageInfo'			=> 'Sahifadagi soʻnggi izohlar roʻyxati joylashgan sahifa (amal %1).',
	'RemovalsPage'				=> 'Oʻchirilgan sahifalar:',
	'RemovalsPageInfo'			=> 'Yaqinda oʻchirilgan sahifalar roʻyxati joylashgan sahifa (amal %1).',
	'WantedPage'				=> 'Kerakli sahifalar:',
	'WantedPageInfo'			=> 'Mavjud boʻlmagan va havolada koʻrsatilgan sahifalar roʻyxati joylashgan sahifa (amal %1).',
	'OrphanedPage'				=> 'Yetim sahifalar:',
	'OrphanedPageInfo'			=> 'Mavjud boʻlgan, lekin boshqa hech bir sahifa bilan havolalar orqali bogʻlanmagan sahifalar roʻyxati joylashgan sahifa (amal %1).',
	'SandboxPage'				=> 'Sinov maydoni:',
	'SandboxPageInfo'			=> 'Foydalanuvchilar viki belgilarini mashq qila oladigan sahifa.',
	'HelpPage'					=> 'Yordam:',
	'HelpPageInfo'				=> 'Sayt vositalari bilan ishlash uchun hujjatlar boʻlimi.',
	'IndexPage'					=> 'Indeks:',
	'IndexPageInfo'				=> 'Barcha sahifalar roʻyxati joylashgan sahifa (amal %1).',
	'RandomPage'				=> 'Tasodifiy:',
	'RandomPageInfo'			=> 'Tasodifiy sahifani yuklaydi (amal %1).',


	// Notification settings
	'NotificationSettingsInfo'	=> 'Platforma bildirishnomalari parametrlari.',
	'NotificationSettingsUpdated'	=> 'Bildirishnoma sozlamalari yangilandi',

	'EmailNotification'			=> 'Elektron pochta orqali bildirishnoma:',
	'EmailNotificationInfo'		=> 'Elektron pochta orqali bildirishnomalarga ruxsat berish. Yoqish uchun Yoqilgan, oʻchirish uchun Oʻchirilgan qiymatini tanlang. Eʼtibor bering: bildirishnomalarni oʻchirish foydalanuvchining roʻyxatdan oʻtish jarayoni qismida yuboriladigan elektron pochtalarga taʼsir qilmaydi.',
	'Autosubscribe'				=> 'Avto obuna:',
	'AutosubscribeInfo'			=> 'Sahifa oʻzgarishlari haqida egasini avtomatik ravishda ogohlantirish.',

	'NotificationSection'		=> 'Foydalanuvchining standart bildirishnoma sozlamalari',
	'NotifyPageEdit'			=> 'Sahifa tahririni bildirish:',
	'NotifyPageEditInfo'		=> 'Kutilmoqda — foydalanuvchi sahifaga yana tashrif kelmaguncha elektron pochta bildirishnomasini faqat birinchi oʻzgarish uchun yuborish.',
	'NotifyMinorEdit'			=> 'Kichik tahrirni bildirish:',
	'NotifyMinorEditInfo'		=> 'Kichik tahrirlar uchun ham bildirishnoma yuborish.',
	'NotifyNewComment'			=> 'Yangi izohni bildirish:',
	'NotifyNewCommentInfo'		=> 'Kutilmoqda — foydalanuvchi sahifaga yana tashrif kelmaguncha elektron pochta bildirishnomasini faqat birinchi izoh uchun yuborish.',

	'NotifyUserAccount'			=> 'Yangi foydalanuvchi hisobini bildirish:',
	'NotifyUserAccountInfo'		=> 'Roʻyxatdan oʻtish shakli orqali yangi foydalanuvchi yaratilganda Administrator ogohlantiriladi.',
	'NotifyUpload'				=> 'Fayl yuklashni bildirish:',
	'NotifyUploadInfo'			=> 'Fayl yuklanganida Moderatorlar ogohlantiriladi.',

	'PersonalMessagesSection'	=> 'Shaxsiy xabarlar',
	'AllowIntercomDefault'		=> 'Shaxsiy xabarlarga ruxsat:',
	'AllowIntercomDefaultInfo'	=> 'Bu variantni yoqish boshqa foydalanuvchilarga qabul qiluvchining elektron pochta manzilini oshkor qilmasdan shaxsiy xabarlar yuborish imkonini beradi.',
	'AllowMassemailDefault'		=> 'Ommaviy elektron pochta:',
	'AllowMassemailDefaultInfo'	=> 'Xabarlarni faqat administratorlarga oʻzlariga elektron pochta orqali xabar yuborishga ruxsat bergan foydalanuvchilarga yuborish.',

	// Resync settings
	'Synchronize'				=> 'Sinxronlash',
	'UserStatsSynched'			=> 'Foydalanuvchi statistikasi sinxronlandi.',
	'PageStatsSynched'			=> 'Sahifa statistikasi sinxronlandi.',
	'FeedsUpdated'				=> 'RSS oqimlari yangilandi.',
	'SiteMapCreated'			=> 'Sayt xaritasining yangi versiyasi muvaffaqiyatli yaratildi.',
	'ParseNextBatch'			=> 'Keyingi sahifalar toʻplamini tahlil qilish:',
	'WikiLinksRestored'			=> 'Viki havolalari tiklandi.',

	'LogUserStatsSynched'		=> 'Foydalanuvchi statistikasi sinxronlandi',
	'LogPageStatsSynched'		=> 'Sahifa statistikasi sinxronlandi',
	'LogFeedsUpdated'			=> 'RSS oqimlari sinxronlandi',
	'LogPageBodySynched'		=> 'Sahifa matni va havolalari qayta tahlil qilindi',

	'UserStats'					=> 'Foydalanuvchi statistikasi',
	'UserStatsInfo'				=> 'Foydalanuvchi statistikasi (izohlar, egalikdagi sahifalar, versiyalar va fayllar soni) baʼzi holatlarda haqiqiy maʼlumotdan farq qilishi mumkin. <br>Bu amal statistikani maʼlumotlar bazasidagi haqiqiy maʼlumotga moslashtirish imkonini beradi.',
	'PageStats'					=> 'Sahifa statistikasi',
	'PageStatsInfo'				=> 'Sahifa statistikasi (izohlar, fayllar va versiyalar soni) baʼzi holatlarda haqiqiy maʼlumotdan farq qilishi mumkin. <br>Bu amal statistikani maʼlumotlar bazasidagi haqiqiy maʼlumotga moslashtirish imkonini beradi.',

	'AttachmentsInfo'			=> 'Maʼlumotlar bazasidagi barcha biriktmalar uchun fayl xeshini yangilash.',
	'AttachmentsSynched'		=> 'Barcha fayl biriktmalari qayta xeshlandi',
	'LogAttachmentsSynched'		=> 'Barcha fayl biriktmalari qayta xeshlandi',

	'Feeds'						=> 'Oqimlar',
	'FeedsInfo'					=> 'Sahifalarning maʼlumotlar bazasida toʻgʻridan-toʻgʻri tahrirlanishi holatida RSS oqimlarining mazmuni oʻzgarishlarni aks ettirmasligi mumkin. <br>Bu funksiya RSS kanallarini maʼlumotlar bazasining joriy holati bilan sinxronlaydi.',
	'XmlSiteMap'				=> 'XML sayt xaritasi',
	'XmlSiteMapInfo'			=> 'Bu funksiya XML sayt xaritasini maʼlumotlar bazasining joriy holati bilan sinxronlaydi.',
	'XmlSiteMapPeriod'			=> 'Davr %1 kun. Oxirgi yozilgan %2.',
	'XmlSiteMapView'			=> 'Sayt xaritasini yangi oynada koʻrsatish.',

	'ReparseBody'				=> 'Barcha sahifalarni qayta tahlil qilish',
	'ReparseBodyInfo'			=> 'Sahifalar jadvalidagi <code>body_r</code> maydonini boʻshatadi, shunda har bir sahifa keyingi koʻrsatilishida qayta chiziladi. Bu formatlashchini oʻzgartirganingiz yoki viki domeningizni oʻzgartirganingizda foydali boʻlishi mumkin.',
	'PreparsedBodyPurged'		=> 'Sahifalar jadvalidagi <code>body_r</code> maydoni boʻshatildi.',

	'WikiLinksResync'			=> 'Viki havolalari',
	'WikiLinksResyncInfo'		=> 'Sayt ichidagi barcha havolalarni qayta chizadi hamda <code>page_link</code> va <code>file_link</code> jadvallarining mazmunini buzilish yoki koʻchirilish holatida tiklaydi (bunga sezilarli vaqt sarflanishi mumkin).',
	'RecompilePage'				=> 'Barcha sahifalarni qayta kompilyatsiya qilish (juda qimmat)',
	'ResyncOptions'				=> 'Qoʻshimcha variantlar',
	'RecompilePageLimit'		=> 'Bir vaqtda tahlil qilinadigan sahifalar soni.',

	// Email settings
	'EmaiSettingsInfo'			=> 'Bu maʼlumot dvigatel foydalanuvchilaringizga elektron pochta yuborishda ishlatiladi. Koʻrsatgan elektron pochta manzilining toʻgʻri ekanligiga ishonch hosil qiling, chunki qaytarilgan yoki yetkazib boʻlmagan xabarlar shu manzilga yuborilishi mumkin. Agar hosting xizmati maslahatchisiningizda mahalliy (PHP asosidagi) elektron pochta xizmati boʻlmasa, xabarlarni SMTP orqali toʻgʻridan-toʻgʻri yuborishingiz mumkin. Buning uchun tegishli server manzili kerak (zarur boʻlsa hosting xizmatidan soʻrang). Agar server autentifikatsiya talab qilsa (faqat shunda), kerakli foydalanuvchi nomi, parol va autentifikatsiya usulini kiriting.',

	'EmailSettingsUpdated'		=> 'Elektron pochta sozlamalari yangilandi',

	'EmailFunctionName'			=> 'Elektron pochta funksiyasining nomi:',
	'EmailFunctionNameInfo'		=> 'PHP orqali xatlar yuborishda ishlatiladigan elektron pochta funksiyasi.',
	'UseSmtpInfo'				=> 'Xatni mahalliy pochta funksiyasi oʻrniga nomlangan server orqali yuborishni xohlashingiz yoki majbur boʻlsangiz, <code>SMTP</code> ni tanlang.',

	'EnableEmail'				=> 'Elektron pochtani yoqish:',
	'EnableEmailInfo'			=> 'Elektron pochta yuborishni yoqish.',

	'EmailIdentitySettings'		=> 'Saytning elektron pochta identifikatsiyalari',
	'FromEmailName'				=> 'Yuboruvchi nomi:',
	'FromEmailNameInfo'			=> 'Saytdan yuboriladigan barcha elektron pochta bildirishnomalarida <code>From:</code> sarlavhasi uchun ishlatiladigan yuboruvchi nomi.',
	'EmailSubjectPrefix'		=> 'Mavzu oldingi:',
	'EmailSubjectPrefixInfo'	=> 'Elektron pochta mavzusining alternativa oldingi, masalan <code>[Oldingi] Mavzu</code>. Belgilanmagan boʻlsa, standart oldingi Sayt nomi: %1 boʻladi.',

	'NoReplyEmail'				=> 'Javob berilmaydigan manzil:',
	'NoReplyEmailInfo'			=> 'Bu manzil, masalan <code>noreply@example.com</code>, saytdan yuboriladigan barcha elektron pochta bildirishnomalarining <code>From:</code> elektron pochta manzili maydonida koʻrinadi.',
	'AdminEmail'				=> 'Sayt egasining elektron pochta manzili:',
	'AdminEmailInfo'			=> 'Bu manzil yangi foydalanuvchilarni ogohlantirish kabi boshqaruv maqsadlarida ishlatiladi.',
	'AbuseEmail'				=> 'Elektron pochta suiisteʼmol xizmati:',
	'AbuseEmailInfo'			=> 'Shoshilinch masalalar uchun manzil: xorijiy elektron pochta bilan roʻyxatdan oʻtish va h.k. Bu sayt egasining elektron pochta manzili bilan bir xil boʻlishi mumkin.',

	'SendTestEmail'				=> 'Sinov elektron pochtasini yuborish',
	'SendTestEmailInfo'			=> 'Bu hisobingizda belgilangan manzilga sinov elektron pochtasini yuboradi.',
	'TestEmailSubject'			=> 'Vikingiz elektron pochta yuborish uchun toʻgʻri sozlangan',
	'TestEmailBody'				=> 'Agar bu elektron pochtani oldingiz boʻlsa, vikingiz elektron pochta yuborish uchun toʻgʻri sozlangan.',
	'TestEmailMessage'			=> 'Sinov elektron pochtasi yuborildi.<br>Agar uni olmagan boʻlsangiz, elektron pochta konfiguratsiya sozlamalaringizni tekshiring.',

	'SmtpSettings'				=> 'SMTP sozlamalari',
	'SmtpAutoTls'				=> 'Imkon boʻlsa TLS:',
	'SmtpAutoTlsInfo'			=> 'Server TLS shifrlashni taklif qilayotganini aniqlasa (serverga ulanganingizdan keyin), <code>SMTPSecure</code> uchun ulanish rejimini oʻrnatmagan boʻlsangiz ham shifrlashni avtomatik yoqadi.',
	'SmtpConnectionMode'		=> 'SMTP uchun ulanish rejimi:',
	'SmtpConnectionModeInfo'	=> 'Faqat foydalanuvchi nomi/parol talab qilinsa ishlatiladi. Qaysi usulni ishlatish kerakligiga ishonchingiz boʻlmasa, xizmat yuzasidan soʻrang.',
	'SmtpPassword'				=> 'SMTP paroli:',
	'SmtpPasswordInfo'			=> 'Parol faqat SMTP serveringiz talab qilsa kiritish.<br><em><strong>Ogohlantirish:</strong> Bu parol maʼlumotlar bazasida ochiq matn sifatida saqlanadi va maʼlumotlar bazasiga kirish huquqiga ega yoki bu konfiguratsiya sahifasini koʻra oladigan har kim uni koʻra oladi.</em>',
	'SmtpPort'					=> 'SMTP server porti:',
	'SmtpPortInfo'				=> 'SMTP serveringiz boshqa portda joylashganini ishonchingiz boʻlmasa, buni oʻzgartirmang. <br>(standart: 587 portda <code>tls</code> (yoki 25) va 465 portda <code>ssl</code>).',
	'SmtpServer'				=> 'SMTP server manzili:',
	'SmtpServerInfo'			=> 'Serveringiz ishlatadigan protokolni koʻrsatishingiz kerakligini unutmang. SSL ishlatyotgan boʻlsangiz, u <code>ssl://mail.example.com</code> boʻlishi kerak.',
	'SmtpUsername'				=> 'SMTP foydalanuvchi nomi:',
	'SmtpUsernameInfo'			=> 'Foydalanuvchi nomini faqat SMTP serveringiz talab qilsa kiritish.',

	// Upload settings
	'UploadSettingsInfo'		=> 'Bu yerda biriktmalar va ularga mos tegishli maxsus kategoriyalar uchun asosiy sozlamalarni yoza olasiz.',
	'UploadSettingsUpdated'		=> 'Yuklash sozlamalari yangilandi',

	'FileUploadsSection'		=> 'Fayl yuklash',
	'RegisteredUsers'			=> 'roʻyxatdan oʻtgan foydalanuvchilar',
	'RightToUpload'				=> 'Fayllarni yuklash huquqi:',
	'RightToUploadInfo'			=> '<code>admins</code> — faqat admins guruhiga aʼzo boʻlgan foydalanuvchilar fayl yuklay oladi. <code>1</code> — yuklash roʻyxatdan oʻtgan foydalanuvchilar uchun ochiq. <code>0</code> — yuklash oʻchirilgan.',
	'UploadMaxFilesize'			=> 'Maksimal fayl hajmi:',
	'UploadMaxFilesizeInfo'		=> 'Har bir faylning maksimal hajmi. Agar bu qiymat 0 boʻlsa, yuklanadigan faylning maksimal hajmi faqat PHP konfiguratsiyangiz bilan cheklangan.',
	'UploadQuota'				=> 'Biriktmalar uchun umumiy kvota:',
	'UploadQuotaInfo'			=> 'Butun viki uchun biriktmalarga ajratilgan maksimal disk maydoni, <code>0</code> cheksiz degani. %1 ishlatilgan.',
	'UploadQuotaUser'			=> 'Foydalanuvchi uchun saqlash kvotasi:',
	'UploadQuotaUserInfo'		=> 'Bitta foydalanuvchi yuklay oladigan saqlash kvotasiga cheklov, <code>0</code> cheksiz degani.',

	'FileTypes'					=> 'Fayl turlari',
	'UploadOnlyImages'			=> 'Faqat rasm yuklashga ruxsat berish:',
	'UploadOnlyImagesInfo'		=> 'Sahifada faqat rasm fayllarini yuklashga ruxsat berish.',
	'AllowedUploadExts'			=> 'Ruxsat etilgan fayl turlari:',
	'AllowedUploadExtsInfo'		=> 'Fayllarni yuklash uchun ruxsat etilgan kengaytmalar, vergul bilan ajratilgan (masalan <code>png, ogg, mp4</code>); aks holda barcha fayl kengaytmalariga ruxsat beriladi.<br>Saytningizning toʻgʻri ishlashi uchun zarur boʻlgan minimal kengaytmalar bilan ruxsat etilgan fayl kengaytmalarini cheklashingiz kerak.',
	'CheckMimetype'				=> 'MIME turini tekshirish:',
	'CheckMimetypeInfo'			=> 'Baʼzi brauzerlar yuklangan fayllar uchun notoʻgʻri MIME turini qabul qilishga majbur qilinishi mumkin. Bu variant shunday fayllarni rad etishni taʼminlaydi.',
	'SvgSanitizer'				=> 'SVG tozalovchi:',
	'SvgSanitizerInfo'			=> 'Bu SVG/XML zaifliklarining yuklanishini oldini olish uchun SVG fayllarni tozalashni yoqadi.',
	'TranslitFileName'			=> 'Fayl nomlarini transliteratsiya qilish:',
	'TranslitFileNameInfo'		=> 'Bu mumkin boʻlsa va Unicode belgilariga ehtiyoj boʻlmasa, fayl nomlarida faqat harf va raqamlarni qabul qilish juda tavsiya etiladi.',
	'TranslitCaseFolding'		=> 'Fayl nomlarini kichik harflarga oʻtkazish:',
	'TranslitCaseFoldingInfo'	=> 'Bu variant faqat transliteratsiya yoqiq holatida samarali.',

	'Thumbnails'				=> 'Kichik rasmlar',
	'CreateThumbnail'			=> 'Kichik rasm yaratish:',
	'CreateThumbnailInfo'		=> 'Barcha mumkin boʻlgan holatlarda kichik rasm yaratish.',
	'ImageQuality'				=> 'Rasm sifati profili:',
	'ImageQualityInfo'			=> 'Kichik rasmni masshtablashdagi sifat. Har bir kodek uchun bir xil taassurot natijasini beradigan qiymatlarni tanlaydigan profillar.',
	'MaxImageArea'				=> 'Maksimal rasm maydoni:',
	'MaxImageAreaInfo'			=> 'Manba rasmning maksimal piksellar soni. Bu rasm masshtablagichining dekompressiya qismi uchun xotira sarfini cheklaydi.<br><code>-1</code> — masshtablashga urinishdan oldin rasm oʻlchamini tekshirmaydi. <code>0</code> — qiymatni avtomatik aniqlaydi.',
	'MaxThumbWidth'				=> 'Kichik rasmning maksimal kengligi (pikselda):',
	'MaxThumbWidthInfo'			=> 'Yaratilgan kichik rasm bu yerda belgilangan kenglikdan oshmasligi kerak.',
	'MinThumbFilesize'			=> 'Kichik rasm faylining minimal hajmi:',
	'MinThumbFilesizeInfo'		=> 'Bu hajmdan kichik rasmlar uchun kichik rasm yaratilmasin.',
	'MaxImageWidth'				=> 'Sahifalarda rasm oʻlchami cheklovi:',
	'MaxImageWidthInfo'			=> 'Rasm sahifalarda egaluchi maksimal kenglik, aks holda masshtablangan kichik rasm yaratiladi.',

	// Deleted module
	'DeletedObjectsInfo'		=> "Oʻchirilgan sahifalar, versiyalar va fayllar roʻyxati.\n									Tegishli qatordagi <em>Olib tashlash</em> yoki <em>Tiklash</em> havolasini bosib, sahifalarni, versiyalarni yoki fayllarni maʼlumotlar bazasidan olib tashlash yoki tiklash mumkin.\n									(Ehtiyot boʻling, oʻchirish tasdigʻi soʻralmaydi!)",

	// Filter module
	'FilterSettingsInfo'		=> 'Vikingizda avtomatik ravishda censuralanadigan soʻzlar.',
	'FilterSettingsUpdated'		=> 'Spam filtri sozlamalari yangilandi',

	'WordCensoringSection'		=> 'Soʻzlarni censurash',
	'SPAMFilter'				=> 'Spam filtri:',
	'SPAMFilterInfo'			=> 'Spam filtrini yoqish',
	'WordList'					=> 'Soʻzlar roʻyxati:',
	'WordListInfo'				=> 'Qora roʻyxatga olinadigan soʻz yoki ibora <code>fragment</code> (har qatorga bittadan)',

	// Log module
	'LogFilterTip'				=> 'Hodisalarni mezon boʻyicha filtrlash:',
	'LogAdvancedFilter'			=> 'Ilgʻor filtr',
	'LogLevel'					=> 'Daraja',
	'LogLevelFilters'	=> [
		'1'		=> 'dan kam emas',
		'2'		=> 'dan yuqori emas',
		'3'		=> 'teng',
	],
	'LogDate'					=> 'Sana',
	'LogEvent'					=> 'Hodisa',
	'LogUsername'				=> 'Foydalanuvchi nomi',
	'LogLevels'	=> [
		'1'		=> 'jiddiy',
		'2'		=> 'eng yuqori',
		'3'		=> 'yuqori',
		'4'		=> 'oʻrta',
		'5'		=> 'past',
		'6'		=> 'eng past',
		'7'		=> 'diagnostika',
	],

	'LogCollapse'        => 'yopish',
	'LogExpand'          => 'ochish',
	'LogType'              => 'Turi',
	'LogSearch'            => 'Qidiruv',
	'LogSearchPlaceholder' => 'xabarlarni qidirish...',
	'LogUserId'            => 'Foydalanuvchi ID',
	'LogExactMatch'        => 'aniq moslik',
	'LogFrom'              => 'Qayerdan',
	'LogTo'                => 'Qayerga',
	'LogSupportKey'        => 'Yordam kaliti',
	'LogContext'           => 'Kontekst',
	'LogTarget'            => 'Nishon',
	'LogUserAgent'         => 'User-Agent',
	'LogReferer'           => 'Referer',
	'LogTotal'             => 'Jami',
	'LogFilteredBy'        => 'Filtr sharti',
	'LogClearFilter'       => 'Filtrni tozalash',
	'LogActions'           => 'Amallar',
	'LogDelete'            => 'Oʻchirish',
	'LogDeleteConfirm'     => 'Ushbu jurnal yozuvini oʻchirilsinmi?',
	'LogDeleteSelected'    => 'Tanlanganlarni oʻchirish',
	'LogBulkAction'        => '— guruh amali —',
	'LogApply'             => 'Qoʻllash',
	'LogExportCSV'         => 'CSV ga eksport qilish',
	'LogExportJSON'        => 'JSON ga eksport qilish',
	'LogPurged'            => 'Jurnal jadvali tozalandi.',
	'LogPurgedFiltered'     => 'Filtr boʻyicha %1 jurnal yozuvi oʻchirildi.',
	'LogDeleted'           => 'Jurnal yozuvi oʻchirildi.',
	'LogDeletedBulk'        => '%1 jurnal yozuvi oʻchirildi.',
	'LogPurgeSection'      => 'Buziluvchi amallar',
	'LogPurgeWarning'      => 'Joriy koʻrinishga mos %1 yozuv bor. Ehtiyot boʻling.',
	'LogPurgeConfirm'      => 'Jurnal yozuvlari doimiy oʻchirilishini tushunaman',
	'LogPurgeFiltered'     => 'Mos filtrni tozalash',
	'LogPurgeFilteredConfirm' => 'Joriy filtrga mos barcha yozuvlar oʻchirilsinmi? Buni qaytarib boʻlmaydi.',
	'LogPurgeAll'          => 'BUTUN jurnali tozalash',
	'LogPurgeAllConfirm'   => 'Maʼlumotlar bazasidagi HAR BIR jurnal yozuvi oʻchirilsinmi? Buni qaytarib boʻlmaydi.',
	'LogFindRelated'       => 'Oʻxshash yozuvlarni topish',
	'LogNoMatch'           => 'Joriy filtrga mos jurnal yozuvlari yoʻq.',

	'LogMarkAll'                => 'Bu sahifadagi barcha qatorlarni belgilash',
	'LogMarkNone'               => 'Barcha qatorlarning belgisini olib tashlash',
	'LogSelectRow'              => 'Qatorni tanlash',

	// Massemail module
	'MassemailInfo'				=> 'Bu yerda siz xabarni (1) barcha foydalanuvchilaringizga yoki (2) massa xatlarni olish yoqilgan maxsus guruhning barcha foydalanuvchilariga yubora olasiz. Xabar kiritilgan maʼmuriy elektron pochta manziliga yuboriladi, barcha qabul qiluvchilarga esa koʻrinmas nusxa (BCC) yuboriladi. Standart sozlamada bunday xabarda koʻpi bilan 20 qabul qiluvchi boʻladi. Qabul qiluvchilar 20 tadan koʻp boʻlsa, qoʻshimcha xabarlar yuboriladi. Katta guruhga xabar yuborayotgan boʻlsangiz, yuborilgandan keyin sabr qiling va sahifani oʻrtasida toʻxtatmang. Massa xabarni yuborish uzoq vaqt olishi normal holat. Skript tugagach sizga xabar beriladi.',
	'LogMassemail'				=> 'Guruh / foydalanuvchiga %1 ta massa xat yuborish ',
	'MassemailSend'				=> 'Massa xat yuborish',

	'NoEmailMessage'			=> 'Siz xabar kiritishingiz kerak.',
	'NoEmailSubject'			=> 'Siz xabaringiz uchun mavzu koʻrsatishingiz kerak.',
	'NoEmailRecipient'			=> 'Siz kamida bitta foydalanuvchi yoki foydalanuvchi guruhini koʻrsatishingiz kerak.',

	'MassemailSection'			=> 'Massa xat',
	'MessageSubject'			=> 'Mavzu:',
	'MessageSubjectInfo'		=> '',
	'YourMessage'				=> 'Xabaringiz:',
	'YourMessageInfo'			=> 'Iltimos, faqat oddiy matn kiritishingiz mumkin. Barcha markup yuborishdan oldin olib tashlanadi.',

	'NoUser'					=> 'Foydalanuvchi yoʻq',
	'NoUserGroup'				=> 'Foydalanuvchi guruhi yoʻq',

	'SendToGroup'				=> 'Guruhga yuborish:',
	'SendToUser'				=> 'Foydalanuvchiga yuborish:',
	'SendToUserInfo'			=> 'Faqat administratorlarga oʻzlari haqida xabar yuborishga ruxsat beradigan foydalanuvchilar massa xatlarni oladi. Bu tanlov ularning foydalanuvchi sozlamalarida Bildirishnomalar boʻlimida mavjud.',

	// System message module
	'SystemMessageInfo'			=> '',
	'SysMsgUpdated'				=> 'Tizim xabari yangilandi',

	'SysMsgSection'				=> 'Tizim xabari',
	'SysMsg'					=> 'Tizim xabari:',
	'SysMsgInfo'				=> 'Matningiz shu yerga',

	'SysMsgType'				=> 'Turi:',
	'SysMsgTypeInfo'			=> 'Xabar turi (CSS).',
	'SysMsgAudience'			=> 'Tomonidor:',
	'SysMsgAudienceInfo'		=> 'Tizim xabari kimlarga koʻrsatiladi.',
	'EnableSysMsg'				=> 'Tizim xabarini yoqish:',
	'EnableSysMsgInfo'			=> 'Tizim xabarini koʻrsatish.',

	// User approval module
	'ApproveNotExists'			=> 'Iltimos, Tugma orqali kamida bitta foydalanuvchini tanlang.',

	'LogUserApproved'			=> '##%1## foydalanuvchisi tasdiqlandi',
	'LogUserBlocked'			=> '##%1## foydalanuvchisi bloklandi',
	'LogUserDeleted'			=> '##%1## foydalanuvchisi maʼlumotlar bazasidan olib tashlandi',
	'LogUserCreated'			=> 'Yangi ##%1## foydalanuvchisi yaratildi',
	'LogUserUpdated'			=> '##%1## foydalanuvchisi yangilandi',
	'LogUserPasswordReset'		=> '##%1## foydalanuvchisining paroli muvaffaqiyatli tiklandi',

	'UserApproveInfo'			=> 'Yangi foydalanuvchilar saytga kirishdan oldin tasdiqlansin.',
	'Approve'					=> 'Tasdiqlash',
	'Deny'						=> 'Rad etish',
	'Pending'					=> 'Kutilmoqda',
	'Approved'					=> 'Tasdiqlangan',
	'Denied'					=> 'Rad etilgan',

	// DB Backup module
	'BackupStructure'			=> 'Tuzilma',
	'BackupData'				=> 'Maʼlumotlar',
	'BackupFolder'				=> 'Papkan',
	'BackupTable'				=> 'Jadval',
	'BackupCluster'				=> 'Klaster:',
	'BackupFiles'				=> 'Fayllar',
	'BackupNote'				=> 'Izoh:',
	'BackupSettings'			=> 'Kerakli zaxira sxemasini koʻrsating.<br>Ildiz klaster global fayllar zaxirasi va kesh fayllar zaxirasiga taʼsir qilmaydi (tanlansa, ular har doim toʻliq saqlanadi).<br><br><strong>Diqqat</strong>: Ildiz klaster koʻrsatilganda maʼlumotlar bazasidagi maʼlumotlarning yoʻqolishining oldini olish uchun ushbu zaxiradan olingan jadvallar qayta tuzilmadi — xuddi faqat jadval tuzilishini zaxiralab, maʼlumotlarni saqlamasdan zaxiralash kabi. Jadvallarni zaxira formatiga toʻliq oʻtkazish uchun klasterni koʻrsatmasdan <em>maʼlumotlar bazasining toʻliq zaxirasini (tuzilma va maʼlumotlar)</em> olishingiz kerak.',
	'BackupCompleted'			=> 'Zaxiralash va arxivlash yakunlandi.<br>Zaxira paketi fayllari %1 kichik papkasida saqlandi.<br>Uni yuklab olish uchun FTP dan foydalaning (nusxa olishda papka tuzilishi va fayl nomlarini saqlang).<br> Zaxira nusxasini tiklash yoki paketni olib tashlash uchun <a href="%2">Maʼlumotlar bazasini tiklash</a> boʻlimiga oʻting.',
	'LogSavedBackup'			=> '##%1## zaxira maʼlumotlar bazasi saqlandi',
	'Backup'					=> 'Zaxira nusxa',
	'CantReadFile'				=> '%1 faylini oʻqib boʻlmaydi.',

	// DB Restore module
	'RestoreInfo'				=> 'Topilgan zaxira paketlarining birortasini tiklashingiz yoki ularni serverdan olib tashlashingiz mumkin.',
	'ConfirmDbRestore'			=> '%1 zaxira nusxasini tiklamoqchimisiz?',
	'ConfirmDbRestoreInfo'		=> 'Iltimos, kutib turing, bu biroz vaqt oladi.',
	'RestoreWrongVersion'		=> 'WackoWiki versiyasi notoʻgʻri!',
	'DirectoryNotExecutable'	=> '%1 papkasi bajariladigan emas.',
	'BackupDelete'				=> '%1 zaxira nusxasini olib tashlamoqchimisiz?',
	'BackupDeleteInfo'			=> '',
	'RestoreOptions'			=> 'Qoʻshimcha tiklash imkoniyatlari:',
	'RestoreOptionsInfo'		=> '* <strong>Klaster zaxirasi</strong> tiklanishidan oldin maqsadli jadvallar oʻchirilmaydi (zaxirlanmagan klasterlardagi maʼlumotlarning yoʻqolishining oldini olish uchun). Shuning uchun tiklash jarayonida takrorlanuvchi yozuvlar paydo boʻladi. Odatiy rejimda ularning barchasi zaxira yozuvlari bilan almashtiriladi (SQL <code>REPLACE</code> ishlatiladi), lekin bu katakcha belgilangan boʻlsa, barcha takrorlar oʻtkazib yuboriladi (yozuvlarning joriy qiymatlari saqlanadi) va jadvalga faqat yangi kalitlarga ega yozuvlar qoʻshiladi (SQL <code>INSERT IGNORE</code>).<br><strong>Eʼtibor bering</strong>: Saytning toʻliq zaxirasi tiklanganda bu tanlovning ahamiyati yoʻq.<br><br>** Agar zaxira foydalanuvchi fayllarini (global va sahifaga xos, kesh fayllari va h.k.) oʻz ichiga olsa, odatiy rejimda ular mavjud fayllarni bir xil nomlar bilan almashtiradi va tiklanganda bir xil papkaga joylashtiriladi. Bu tanlov fayllarning joriy nusxalarini saqlash va zaxiradan faqat yangi fayllarni (serverda yoʻq boʻlgan) tiklashga imkon beradi.',
	'IgnoreDuplicatedKeysNr'	=> 'Takrorlangan jadval kalitlarini e\'tiborsiz qoldirish (almashtirmaslik)',
	'IgnoreSameFiles'			=> 'Bir xil fayllarni e\'tiborsiz qoldirish (qayta yozmaslik)',
	'NoBackupsAvailable'		=> 'Zaxira nusxalar mavjud emas.',
	'BackupEntireSite'			=> 'Butun sayt',
	'BackupRestored'			=> 'Zaxira nusxa tiklandi, hisobot quyida biriktirilgan. Ushbu zaxira paketini oʻchirish uchun bosing',
	'BackupRemoved'				=> 'Tanlangan zaxira nusxa muvaffaqiyatli olib tashlandi.',
	'LogRemovedBackup'			=> 'Maʼlumotlar bazasi zaxirasi ##%1## olib tashlandi',

	'DbEngineInvalid'			=> 'Maʼlumotlar bazasi dvigeli notoʻgʻri, %1 kutilgan edi',
	'RestoreStarted'			=> 'Tiklash boshlandi',
	'RestoreParameters'			=> 'Quyidagi parametrlar bilan',
	'IgnoreDuplicatedKeys'		=> 'Takrorlangan kalitlarni e\'tiborsiz qoldirish',
	'IgnoreDuplicatedFiles'		=> 'Takrorlangan fayllarni e\'tiborsiz qoldirish',
	'SavedCluster'				=> 'Klaster saqlandi',
	'DataProtection'			=> 'Maʼlumotlarni himoya qilish — %1 oʻtkazib yuborildi',
	'AssumeDropTable'			=> '%1 deb hisoblanadi',
	'RestoreSQLiteDatabase'		=> 'SQLite maʼlumotlar bazasi tiklanmoqda',
	'SQLiteDatabaseRestored'	=> 'Maʼlumotlar bazasi muvaffaqiyatli tiklandi:',
	'RestoreTableStructure'		=> 'Jadval tuzilishi tiklanmoqda',
	'RunSqlQueries'				=> 'SQL koʻrsatmalarini bajarish:',
	'CompletedSqlQueries'		=> 'Bajarildi. Koʻrsatmalar qayta ishlendi:',
	'NoTableStructure'			=> 'Jadvallar tuzilishi saqlanmagan — oʻtkazib yuborish',
	'RestoreRecords'			=> 'Jadvallar mazmunini tiklash',
	'ProcessTablesDump'			=> 'Faqat jadval dump\'larini yuklab qayta ishlash',
	'Instruction'				=> 'Koʻrsatma',
	'RestoredRecords'			=> 'yozuvlar:',
	'RecordsRestoreDone'		=> 'Bajarildi. Jami yozuvlar:',
	'SkippedRecords'			=> 'Maʼlumot saqlanmagan — oʻtkazib yuborish',
	'RestoringFiles'			=> 'Fayllar tiklanmoqda',
	'DecompressAndStore'		=> 'Papkanlarning mazmunini ochish va saqlash',
	'HomonymicFiles'			=> 'bir xil nomli fayllar',
	'RestoreSkip'				=> 'oʻtkazib yuborish',
	'RestoreReplace'			=> 'almashtirish',
	'RestoreFile'				=> 'Fayl:',
	'RestoredFiles'				=> 'tiklangan:',
	'SkippedFiles'				=> 'oʻtkazib yuborilgan:',
	'FileRestoreDone'			=> 'Bajarildi. Jami fayllar:',
	'FilesAll'					=> 'barchasi:',
	'SkipFiles'					=> 'Fayllar saqlanmagan — oʻtkazib yuborish',
	'RestoreDone'				=> 'TIKLASH YAKUNLANDI',

	'BackupCreationDate'		=> 'Yaratilgan sana',
	'BackupPackageContents'		=> 'Paketning mazmuni',
	'BackupRestore'				=> 'Tiklash',
	'BackupRemove'				=> 'Olib tashlash',
	'RestoreYes'				=> 'Ha',
	'RestoreNo'					=> 'Yoʻq',
	'LogDbRestored'				=> 'Maʼlumotlar bazasining ##%1## zaxira nusxasi tiklandi.',

	'BackupArchived'			=> '%1 zaxira nusxasi arxivlandi.',
	'BackupArchiveExists'		=> '%1 zaxira arxi allaqachon mavjud.',
	'LogBackupArchived'			=> '##%1## zaxira nusxasi arxivlandi.',

	// User module
	'UsersInfo'					=> 'Bu yerda siz foydalanuvchilarningiz maʼlumotlarini va baʼzi maxsus imkoniyatlarni oʻzgartirishingiz mumkin.',

	'UsersAdded'				=> 'Foydalanuvchi qoʻshildi',
	'UsersDeleteInfo'			=> 'Foydalanuvchini oʻchirish:',
	'EditButton'				=> 'Tahrirlash',
	'UsersAddNew'				=> 'Yangi foydalanuvchi qoʻshish',
	'UsersDelete'				=> '%1 foydalanuvchisini olib tashlamoqchimisiz?',
	'UsersDeleted'				=> '%1 foydalanuvchisi maʼlumotlar bazasidan oʻchirildi.',
	'UsersRename'				=> '%1 foydalanuvchisini qayta nomlash',
	'UsersRenameInfo'			=> '* Izoh: Oʻzgarish ushbu foydalanuvchiga biriktirilgan barcha sahifalarga taʼsir qiladi.',
	'UsersUpdated'				=> 'Foydalanuvchi muvaffaqiyatli yangilandi.',

	'UserIP'					=> 'IP',
	'UserSignuptime'			=> 'Roʻyxatdan oʻtgan vaqti',
	'UserActions'				=> 'Amallar',
	'NoMatchingUser'			=> 'Mezonlarga mos foydalanuvchilar yoʻq',

	'UserAccountNotify'			=> 'Foydalanuvchini ogohlantirish',
	'UserNotifySignup'			=> 'foydalanuvchini yangi hisob haqida xabardor qilish',
	'UserVerifyEmail'			=> 'elektron pochmani tasdiqlash tokenini oʻrnatish va tasdiqlash havolasini qoʻshish',
	'UserReVerifyEmail'			=> 'Elektron pochmani tasdiqlash tokenini qayta yuborish',

	// Groups module
	'GroupsInfo'				=> 'Bu paneldan siz barcha foydalanuvchi guruhlarini boshqarishingiz mumkin. Mavjud guruhlarni oʻchirishingiz, yaratishingiz va tahrirlashingiz mumkin. Bundan tashqari, guruh yetakchilarini tanlashingiz, guruhning ochiq/yashirin/yopiq holatini almashtirishingiz va guruh nomi hamda tavsifini belgilashingiz mumkin.',

	'LogMembersUpdated'			=> 'Foydalanuvchi guruhi aʼzolari yangilandi',
	'LogMemberAdded'			=> '##%1## aʼzo ##%2## guruhiga qoʻshildi',
	'LogMemberRemoved'			=> '##%1## aʼzo ##%2## guruhidan olib tashlandi',
	'LogGroupCreated'			=> 'Yangi ##%1## guruhi yaratildi',
	'LogGroupRenamed'			=> '##%1## guruhi ##%2## ga qayta nomlandi',
	'LogGroupRemoved'			=> '##%1## guruhi olib tashlandi',

	'GroupsMembersFor'			=> 'Guruh aʼzolari',
	'GroupsDescription'			=> 'Tavsif',
	'GroupsModerator'			=> 'Moderator',
	'GroupsOpen'				=> 'Ochiq',
	'GroupsActive'				=> 'Faol',
	'GroupsTip'					=> 'Guruhni tahrirlash uchun bosing',
	'GroupsUpdated'				=> 'Guruhlar yangilandi',
	'GroupsAlreadyExists'		=> 'Bu guruh allaqachon mavjud.',
	'GroupsAdded'				=> 'Guruh muvaffaqiyatli qoʻshildi.',
	'GroupsRenamed'				=> 'Guruh muvaffaqiyatli qayta nomlandi.',
	'GroupsDeleted'				=> '%1 guruhi va unga bogʻliq barcha sahifalar maʼlumotlar bazasidan oʻchirildi.',
	'GroupsAdd'					=> 'Yangi guruh qoʻshish',
	'GroupsRename'				=> '%1 guruhini qayta nomlash',
	'GroupsRenameInfo'			=> '* Izoh: Oʻzgarish ushbu guruhga biriktirilgan barcha sahifalarga taʼsir qiladi.',
	'GroupsDelete'				=> '%1 guruhini olib tashlamoqchimisiz?',
	'GroupsDeleteInfo'			=> '* Izoh: Oʻzgarish ushbu guruhga biriktirilgan barcha aʼzolarga taʼsir qiladi.',
	'GroupsIsSystem'			=> '%1 guruhi tizimga tegishli va uni olib tashlab boʻlmaydi.',
	'GroupsStoreButton'			=> 'Guruhlarni saqlash',
	'GroupsEditInfo'			=> 'Guruhlar roʻyxatini tahrirlash uchun radio tugmani tanlang.',

	'GroupAddMember'			=> 'Aʼzo qoʻshish',
	'GroupRemoveMember'			=> 'Aʼzoni olib tashlash',
	'GroupAddNew'				=> 'Guruh qoʻshish',
	'GroupEdit'					=> 'Guruhni tahrirlash',
	'GroupDelete'				=> 'Guruhni olib tashlash',

	'MembersAddNew'				=> 'Yangi aʼzo qoʻshish',
	'MembersAdded'				=> 'Guruhga yangi aʼzo muvaffaqiyatli qoʻshildi.',
	'MembersRemove'				=> '%1 aʼzosini olib tashlamoqchimisiz?',
	'MembersRemoved'			=> 'Aʼzo guruhdan olib tashlandi.',

	// Statistics module
	'DbStatSection'				=> 'Maʼlumotlar bazasi statistikasi',
	'DbTable'					=> 'Jadval',
	'DbRecords'					=> 'Yozuvlar',
	'DbSize'					=> 'Hajmi',
	'DbIndex'					=> 'Indeks',
	'DbTotal'					=> 'Jami',

	'FileStatSection'			=> 'Fayl tizimi statistikasi',
	'FileFolder'				=> 'Papkan',
	'FileFiles'					=> 'Fayllar',
	'FileSize'					=> 'Hajmi',
	'FileTotal'					=> 'Jami',

	// Sysinfo module
	'SysInfo'					=> 'Versiya maʼlumotlari:',
	'SysParameter'				=> 'Parametr',
	'SysValues'					=> 'Qiymatlar',

	'WackoVersion'				=> 'WackoWiki',
	'LastWackoUpdate'			=> 'Oxirgi yangilanish',
	'ServerOS'					=> 'OS',
	'ServerName'				=> 'Server nomi',
	'WebServer'					=> 'Veb server',
	'HttpProtocol'				=> 'HTTP protokoli',
	'DbVersion'					=> 'Maʼlumotlar bazasi',
	'SqlModesGlobal'			=> 'SQL rejimlari (global)',
	'SqlModesSession'			=> 'SQL rejimlari (sessiya)',
	'IcuVersion'				=> 'ICU',
	'PhpVersion'				=> 'PHP',
	'MemoryLimit'				=> 'Xotira',
	'UploadFilesizeMax'			=> 'Yuklash uchun maksimal fayl hajmi',
	'PostMaxSize'				=> 'POST uchun maksimal hajm',
	'MaxExecutionTime'			=> 'Maksimal bajarilish vaqti',
	'SessionPath'				=> 'Sessiya yoʻli',
	'PhpDefaultCharset'			=> 'PHP standart kodlash',
	'GZipCompression'			=> 'GZip siqish',
	'PhpExtensions'				=> 'PHP kengaytmalari',
	'ApacheModules'				=> 'Apache modullari',

	// DB repair module
	'DbRepairSection'			=> 'Maʼlumotlar bazasini tuzatish',
	'DbRepair'					=> 'Maʼlumotlar bazasini tuzatish',
	'DbRepairInfo'				=> 'Bu skript baʼzi umumiy maʼlumotlar bazasi muammolarini avtomatik ravishda izlab, ularni tuzata oladi. Tuzatish uzoq vaqt olishi mumkin, shuning uchun sabr qiling.',

	'DbOptimizeRepairSection'	=> 'Maʼlumotlar bazasini tuzatish va optimallashtirish',
	'DbOptimizeRepair'			=> 'Maʼlumotlar bazasini tuzatish va optimallashtirish',
	'DbOptimizeRepairInfo'		=> 'Bu skript maʼlumotlar bazasini optimallashtirishga ham urinib koʻradi. Bu baʼzi holatlarda unumdorlikni oshiradi. Maʼlumotlar bazasini tuzatish va optimallashtirish uzoq vaqt olishi mumkin va optimallashtirish paytida maʼlumotlar bazasi bloklanadi.',

	'TableOk'					=> '%1 jadvali toʻgʻri.',
	'TableNotOk'				=> '%1 jadvali toʻgʻri emas. Quyidagi xatoni bildiradi: %2. Bu skript jadvalni tuzatishga urinib koʻradi&hellip;',
	'TableRepaired'				=> '%1 jadvali muvaffaqiyatli tuzatildi.',
	'TableRepairFailed'			=> '%1 jadvalini tuzatishda xato. <br>Xato: %2',
	'TableAlreadyOptimized'		=> '%1 jadvali allaqachon optimallashtirilgan.',
	'TableOptimized'			=> '%1 jadvali muvaffaqiyatli optimallashtirildi.',
	'TableOptimizeFailed'		=> '%1 jadvalini optimallashtirishda xato. <br>Xato: %2',
	'TableNotRepaired'			=> 'Baʼzi maʼlumotlar bazasi muammolarini tuzatib boʻlmadi.',
	'RepairsComplete'			=> 'Tuzatishlar yakunlandi',

	// Inconsistencies module
	'InconsistenciesInfo'		=> 'Mos kelmasliklarni koʻrsatish va tuzatish, yoki yetim yozuvlarni yangi foydalanuvchi/qiymatga oʻtkazish.',
	'Inconsistencies'			=> 'Mos kelmasliklar',
	'CheckDatabase'				=> 'Maʼlumotlar bazasi',
	'CheckDatabaseInfo'			=> 'Maʼlumotlar bazasidagi yozuvlarning mos kelmasligini tekshiradi.',
	'CheckFiles'				=> 'Fayllar',
	'CheckFilesInfo'			=> 'Tashlab qoldirilgan fayllarni, yaʼni fayl jadvalida hech qanday havolasi qolmaydigan fayllarni tekshiradi.',
	'Records'					=> 'Yozuvlar',
	'InconsistenciesNone'		=> 'Maʼlumotlarning mos kelmasligi topilmadi.',
	'InconsistenciesDone'		=> 'Maʼlumotlarning mos kelmasligi hal qilindi.',
	'InconsistenciesRemoved'	=> 'Mos kelmasliklar olib tashlandi',
	'Check'						=> 'Tekshirish',
	'Solve'						=> 'Yechish',

	// Bad Behaviour module
	'BbInfo'					=> 'Keraksiz web murojaatlarni aniqlaydi va toʻxtatadi, avtomatik spam botlariga kirishni taqiqlaydi.<br>Qoʻshimcha maʼlumot uchun %1 bosh sahifasini koʻring.',
	'BbEnable'					=> 'Bad Behaviour ni yoqish:',
	'BbEnableInfo'				=> 'Boshqa barcha sozlamalarni konfiguratsiya katalogida %1 oʻzgartirish mumkin.',
	'BbStats'					=> 'Bad Behaviour oxirgi 7 kunda %1 ta murojaatni toʻxtatdi.',

	'BbSummary'					=> 'Umumiy maʼlumot',
	'BbLog'						=> 'Jurnal',
	'BbSettings'				=> 'Sozlamalar',
	'BbWhitelist'				=> 'Oq roʻyxat',

	// --> Log
	'BbHits'					=> 'Uraishlar',
	'BbRecordsFiltered'			=> 'Koʻrsatilmoqda %1 ta yozuv (jami %2 ta), filtr:',
	'BbStatus'					=> 'Holati',
	'BbBlocked'					=> 'Toʻxtatilgan',
	'BbPermitted'				=> 'Ruxsat etilgan',
	'BbIp'						=> 'IP',
	'BbGetPost'					=> 'GET/POST',
	'BbUri'						=> 'URI',
	'BbRecordsAll'				=> 'Barcha %1 ta yozuv koʻrsatilmoqda',
	'BbShow'					=> 'Koʻrsatish',
	'BbIpDateStatus'			=> 'IP/Sana/Holati',
	'BbHeaders'					=> 'Sarlavhalar',
	'BbEntity'					=> 'Subyekt',

	'BbSearchPlaceholder'        => 'UA, URI, IP, host, support_key, status boʻyicha qidirish…',
	'BbFilterAnyCategory'        => 'Har qanday kategoriya',
	'BbFilterAnyMethod'          => 'Har qanday usul',
	'BbFilterAnyStatus'          => 'Har qanday holat',
	'BbFilterBlockedOnly'        => 'Faqat toʻxtatilganlar',
	'BbFilterPermittedOnly'      => 'Faqat ruxsat etilganlar',
	'BbFilterApply'              => 'Qoʻllash',
	'BbFilterClear'              => 'Filtrlarni tozalash',
	'BbChipSearch'               => 'Qidiruv',
	'BbChipCategory'             => 'Kategoriya',
	'BbChipMethod'               => 'Usul',
	'BbChipStatus'               => 'Holati',
	'BbChipRemove'               => 'Bu filtrni olib tashlash',
	'BbFilterByCategory'         => 'Bu kategoriya boʻyicha filtrlash',
	'BbSearchBySupportKey'       => 'Bu yordam kaliti boʻyicha qidirish',

	// === Check flag (operator-marked records, exempt from autodelete) ===
	'BbFilterAnyCheck'         => 'Har qanday tekshiruv holati',
	'BbFilterCheckedOnly'      => 'Faqat tekshirilganlar',
	'BbFilterUncheckedOnly'    => 'Faqat tekshirilmaganlar',
	'BbChipCheck'              => 'Tekshiruv holati',
	'BbChecked'                => 'tekshirilgan',
	'BbUnchecked'              => 'tekshirilmagan',
	'BbActionCheck'            => 'tekshirish',
	'BbActionUncheck'          => 'tekshiruvdan chiqarish',
	'BbRowChecked'             => 'Jurnal yozuvi tekshirilgan deb belgilandi',
	'BbRowUnchecked'           => 'Jurnal yozuvi tekshiruvdan chiqarildi',
	'BbRowCheckedHint'         => 'Bu yozuv tekshirilgan — avtomatik tozalashdan istisno',
	'BbRowUncheckedHint'       => 'Bu yozuvni avtomatik tozalashdan saqlash uchun belgilang',
	'BbBulkCheckSelected'      => 'Tekshirilgan deb belgilash',
	'BbBulkUncheckSelected'    => 'Tekshirilgan belgisini olib tashlash',
	'BbBulkChecked'            => '%1 ta yozuv tekshirilgan deb belgilandi',
	'BbBulkUnchecked'          => '%1 ta yozuvning belgisi olib tashlandi',

	// --> Whitelist
	'BbOptionsSaved'			=> 'Variantlar saqlandi.',
	'BbWhitelistHint'			=> 'Notoʻgʻri oq roʻyxatga kiritish spamga olib keladi yoki Bad Behaviour ning butunlay ishlamay qolishiga sabab boʻladi! Toʻliq ishonchingiz komil boʻlmasa OQ ROʻYXATGA KIRITMANG.',
	'BbIpAddress'				=> 'IP manzil',
	'BbIpAddressInfo'			=> 'Oq roʻyxatga kiritiladigan IP manzillar yoki CIDR formatidagi manzil diapazonlari (har qatorga bittadan)',
	'BbUrl'						=> 'URL',
	'BbUrlInfo'					=> 'Veb sayt nomidan keyingi / dan boshlanadigan URL qismlari (har qatorga bittadan)',
	'BbUserAgent'				=> 'User-Agent',
	'BbUserAgentInfo'			=> 'Oq roʻyxatga kiritiladigan user agent satrlari (har qatorga bittadan)',

	// --> Settings
	'BbSettingsUpdated'			=> 'Bad Behaviour sozlamalari yangilandi',
	'BbLogRequest'				=> 'HTTP soʻrovini jurnalga yozish',
	'BbLogVerbose'				=> 'Batafsil',
	'BbLogNormal'				=> 'Normal (tavsiya etiladi)',
	'BbLogOff'					=> 'Jurnalga yozma (tavsiya etilmaydi)',
	'BbSecurity'				=> 'Xavfsizlik',
	'BbStrict'					=> 'Qatʼiy tekshiruv',
	'BbStrictInfo'				=> 'koʻproq spamni toʻxtatadi, lekin baʼzi odamlarni ham toʻxtatishi mumkin',
	'BbOffsiteForms'			=> 'Boshqa veb saytlardan shakl yuborishiga ruxsat berish',
	'BbOffsiteFormsInfo'		=> 'OpenID uchun zarur; qabul qilinadigan spamni koʻpaytiradi',
	'BbHttpbl'					=> 'http:BL',
	'BbHttpblInfo'				=> 'Bad Behaviour ning http:BL imkoniyatlaridan foydalanish uchun %1 boʻlishi kerak',
	'BbHttpblKey'				=> 'http:BL kirish kaliti',
	'BbHttpblThreat'			=> 'Minimal xavf darajasi (25 tavsiya etiladi)',
	'BbHttpblMaxage'			=> 'Maʼlumotning maksimal yoshi (30 tavsiya etiladi)',
	'BbReverseProxy'			=> 'Teskari proksi / Yuk yuklagich',
	'BbReverseProxyInfo'		=> 'Bad Behaviour ni teskari proksi, yuk yuklagich, HTTP tezlashtirgich, kontent keshi yoki shunga oʻxshash texnologiya orqasida ishlatayotgan boʻlsangiz, Teskari proksi variantini yoqing.<br>Agar serveringiz va ommaviy Internet orasida ikki yoki undan koʻp teskari proksi boʻlsa, proksi serverlaringizning, yuk yuklagichlarning va h.k. barcha IP manzil diapazonlarini (CIDR formatida) <em>koʻrsatishingiz</em> kerak. Aks holda Bad Behaviour mijozning haqiqiy IP manzilini aniqlay olmadi.<br>Shuningdek, teskari proksi serverlaringiz soʻrovni olgan Internet mijozi IP manzilini HTTP sarlavhasida oʻrnatishi kerak. Agar sarlavha koʻrsatmagan boʻlsangiz, %1 ishlatiladi. Koʻpchilik proksi serverlar allaqachon X-Forwarded-For ni qoʻllaydi, shunda faqat uni proksi serverlaringizda yoqilganini taʼminlash kifoya. Boshqa keng tarqalgan sarlavha nomlari orasida %2 va %3 ham bor.',
	'BbReverseProxyEnable'		=> 'Teskari proksini yoqish',
	'BbReverseProxyHeader'		=> 'Internet mijozlari IP manzilini oʻz ichiga oladigan sarlavha',
	'BbReverseProxyAddresses'	=> 'Proksi serverlaringiz uchun IP manzillar yoki CIDR formatidagi manzil diapazonlari (har qatorga bittadan)',

	'BbBehavioral'           => 'Xulq tahlili',
	'BbEnableBehavioral'     => 'Xulq tahlilini yoqish (tezlik anomalikallari, almashuvchi UA/IP)',
	'BbEnableBehavioralInfo' => 'Sessiya boʻyicha soʻrov usublarini kuzatib boradi. Yoqilgan holda saqlash xavfsiz.',
	'BbEnableFingerprinting' => 'TLS/HTTP/2 barmoq izini yoqish (JA3, H2, sarlavhalar tartibi)',
	'BbEnableFingerprintingInfo' => 'Faqat maʼlum yomon barmoq izlarini toʻxtatadi. enable_fingerprinting=true talab qiladi. Eski brauzerlar/proksilarda yolgʻon pozitivlarga olib kelishi mumkin.',
	'BbInspectJson'          => 'Hujumlarni aniqlash uchun JSON soʻrov tanalarini tekshirish',
	'BbInspectJsonInfo'      => 'OGOHLANTIRISH: AJAX/JSON API larni buzadi (viki belgilari, kod boʻlaklari yolgʻon pozitivlarni keltirib chiqaradi). OʻCHIRILGAN qoldiring.',
	'BbInspectMultipart'     => 'Hujumlarni aniqlash uchun multipart/form-data tanalarini tekshirish',
	'BbInspectMultipartInfo' => 'OGOHLANTIRISH: Fayl yuklashni buzadi. OʻCHIRILGAN qoldiring.',

	'BbEnableClientHints'      => 'Client Hints tekshiruvini yoqish',
	'BbEnableClientHintsInfo'  => 'Soxta brauzerlarni aniqlash uchun Sec-CH-UA sarlavhalarini User-Agent bilan solishtirish (Chrome 89+).',
	'BbEnableAgentic'          => 'Agentli xulqni aniqlashni yoqish',
	'BbEnableAgenticInfo'      => 'AI agent usublarini aniqlash: avval oʻylab keyin soʻrash, chiziqli boʻlmagan navigatsiya, aniq nishonga yurish.',
	'BbStrictSearchEngines'    => 'Qatʼiy qidiruv dvigatellari',
	'BbStrictSearchEnginesInfo' => 'Tasdiqlanmagan qidiruv dvigatellari botlariga (Googlebot, Bingbot, …) oʻtkazishdan oldin qatʼiyroq tekshiruvlar qoʻllaydi.',
	'BbEnableDynamicIp'        => 'Dinamik IP diapazonlarini olishni yoqish',
	'BbEnableDynamicIpInfo'    => 'Rasmiy IP diapazonlarini Google, Bing, OpenAI, Anthropic, Apple va h.k. dan oladi (24 soat kesh, 7 kunlik zaxira).',

	'BbAiCrawlers'           => 'AI crawlerlarini boshqarish',
	'BbBlockUnverifiedAi'    => 'Tasdiqlanmagan AI crawlerlarini toʻxtatish',
	'BbBlockUnverifiedAiInfo' => 'DNS/IP tekshiruvidan oʻtmagan AI crawlerlarini (soxta botlar) toʻxtatadi.',
	'BbStrictAi'             => 'Qatʼiy AI rejimi (tasdiqlangan boʻlsa ham ruxsat etilmagan AI ni toʻxtatadi)',
	'BbStrictAiInfo'         => 'Ruxsat etilgan roʻyxatda yoʻq BARCHA AI crawlerlarini, tasdiqlangan boʻlsa ham, toʻxtatadi.',
	'BbAllowedAiCrawlers'    => 'Ruxsat etilgan AI crawler tokenlari (har qatorga bittadan)',
	'BbAllowedAiCrawlersInfo' => 'Tokenlar: GPTBot, ClaudeBot, Google-Extended, PerplexityBot, Meta-ExternalAgent, Applebot-Extended, CCBot, ia_archiver',

	'BbDnsbl'                => 'DNSBL / http:BL',
	'BbDnsblEnabled'         => 'DNSBL tekshiruvlarini yoqish',
	'BbDnsblLists'           => 'DNSBL roʻyxatlari (har qatorga bittordan)',
	'BbDnsblListsInfo'       => 'Standart: zen.spamhaus.org, bl.spamcop.net',

	'BbRateLimits'           => 'Tezlikni cheklash',
	'BbRateLimitEnabled'     => 'Tezlikni cheklashni yoqish',
	'BbRateGlobalRequests'   => 'Oynada jami soʻrovlar',
	'BbRateGlobalWindow'     => 'Umumiy oyna (soniya)',
	'BbRatePerMinuteRequests'=> 'Daqiqadagi soʻrovlar',
	'BbRatePerMinuteWindow'  => 'Daqiqadagi oyna (soniya)',
	'BbRatePostRequests'     => 'Oynada POST soʻrovlar',
	'BbRatePostWindow'       => 'POST oynasi (soniya)',
	'BbRateLoginRequests'    => 'Oynada kirish soʻrovlari',
	'BbRateLoginWindow'      => 'Kirish oynasi (soniya)',

	'BbChallenge'            => 'Tekshiruv tizimi',
	'BbChallengeEnabled'     => 'Tekshiruvlarni yoqish',
	'BbChallengeProvider'    => 'Tekshiruv taqdimotchisi',
	'BbChallengeSiteKey'     => 'Sayt kaliti',
	'BbChallengeSecretKey'   => 'Maxfiy kalit',
	'BbRecaptchaMinScore'    => 'reCAPTCHA v3 minimal ball',

	'BbPerformance'          => 'Samaradorlik',
	'BbSkipExtensions'       => 'Kengaytmalarni tashlab ketish (har qatorga bittadan)',
	'BbSkipPaths'            => 'Yoʻl prefikslarini tashlab ketish (har qatorga bittandan)',

	'BbGeoip'                => 'GeoIP / ASN toʻxtatish',
	'BbGeoipEnabled'         => 'GeoIP qidiruvlarini yoqish',
	'BbGeoipDbPath'          => 'MaxMind DB manzili',
	'BbBlockedCountries'     => 'Toʻxtatilgan davlatlar (ISO kodi, har qatorga bittandan)',
	'BbBlockedAsns'          => 'Toʻxtatilgan ASNlar (har qatorga bittandan)',

	'BbBlockPage'                  => 'Bloklash sahifasi',
	'BbShowDetailedBlockPage'      => 'Batafsil bloklash sahifasini koʻrsatish',
	'BbShowDetailedBlockPageInfo'  => 'Bloklash sahifasida sababni, soʻrov URI sini va texnik yordam kalitini koʻrsatish. Ishlab chiqarish uchun tavsiya etiladi.',
	'BbShowContactInfo'            => 'Bloklash sahifasida aloqa maʼlumotlarini koʻrsatish',
	'BbShowContactInfoInfo'        => 'Bloklash sahifasida administrator elektron pochta manzilini koʻrsatish (faqat batafsil bloklash sahifasi yoqilgan boʻlsa taʼsir qiladi).',
	'BbSettingsSaveFailed'         => 'Bad Behaviour sozlamalarini saqlashda xato yuz berdi',

	// === Basic section ===
	'BbBasicSection'      => 'Asosiy sozlamalar',
	'BbAdvancedSection'   => 'Ilgʻor sozlamalar',
	'BbAdvancedHint'      => 'Koʻpchilik operatorlar bularni oʻzgartirishga hoʻjat qilmasligi kerak.',

	// === Basic knobs ===
	'BbPreset'            => 'Bot profili',
	'BbPresetInfo'        => 'Qaysi botlarni aniqlash. "minimal" (standart) eng tez; "full" eng toʻliq.',
	'BbStrictness'        => 'Bloklash yondashuvi',
	'BbStrictnessInfo'    => 'faqat kuzatib boradi, lekin hech narsani toʻxtatmaydi; normal tasdiqlangan hujumchilarni toʻxtatadi; qatʼiy hujumchilarni qatʼiy toʻxtatadi.',
	'BbLoggingMode'       => 'Jurnalga yozish',
	'BbLoggingModeInfo'   => 'Normal (tavsiya etiladi), Batafsil (har bir soʻrovni yozadi), Oʻchirilgan',
	'BbLogModeNormal'     => 'Normal',
	'BbLogModeVerbose'    => 'Batafsil',
	'BbLogModeOff'        => 'Oʻchirilgan',
	'BbBehindProxy'       => 'Sayt teskari proksi yoki CDN orqasida',
	'BbBehindProxyInfo'   => 'Cloudflare, AWS, GCP, Fastly va h.k. orqasida boʻlsa yoqing. Ilgʻor sozlamalarda proksi IP diapazonlarini qoʻshishingiz kerak — aks holda haqiqiy mijoz IP manzillarini aniqlab boʻlmaydi.',

	// === Advanced section headers ===
	'BbAdvCore'           => 'Asos',
	'BbAdvReverseProxy'   => 'Teskari proksi',
	'BbAdvAiCrawlers'     => 'AI crawlerlari',
	'BbAdvBotCategories'  => 'Bot kategoriyalari',
	'BbAdvDnsVerification'=> 'DNS tekshiruvi',
	'BbAdvRateLimits'     => 'Tezlikni cheklash',
	'BbAdvHeadDetection'  => 'HEAD soʻrovlarini aniqlash',
	'BbAdvAssetScraping'  => 'Resurslarni yigʻishni aniqlash',
	'BbAdvDynamicIp'      => 'Dinamik IP diapazonlari',
	'BbAdvOnDemandRefresh'=> 'Talab boʻyicha IP yangilash',
	'BbAdvHttpbl'         => 'Project Honeypot http:BL',
	'BbAdvDnsbl'          => 'DNSBL',
	'BbAdvChallenge'      => 'Tekshiruv / CAPTCHA',
	'BbAdvPerformance'    => 'Samaradorlik',
	'BbAdvGeoip'          => 'GeoIP / ASN toʻxtatish',
	'BbAdvFingerprints'   => 'TLS / HTTP/2 barmoq izlari',
	'BbAdvCustomRules'    => 'Maxsus qoidalar',
	'BbAdvBlockPage'      => 'Bloklash sahifasi',

	// === on_demand_ip_refresh cloud providers ===
	'BbCloudProviderAws'        => 'AWS',
	'BbCloudProviderCloudflare' => 'Cloudflare',
	'BbCloudProviderFastly'     => 'Fastly',
	'BbCloudProviderGcp'        => 'Google Cloud',
	'BbCloudProvidersInfo'      => 'Talab boʻyicha yangilashni maʼlum taqdimotchilarga cheklash. Boʻsh = toʻrtalasi.',

	// === Log retention ===
	'BbAdvLogRetention'              => 'Jurnal saqlash muddati',
	'BbLogRetentionEnabled'          => 'Jurnallarni avtomatik tozalashni yoqish',
	'BbLogRetentionEnabledInfo'      => 'Saqlash muddatidan eskigan jurnal qatorlarini davriy ravishda oʻchiradi. Cron ga kirish imkoniyati boʻlmagan saytlar uchun tavsiya etiladi.',
	'BbLogRetentionMaxAgeDays'       => 'Saqlash muddati (kun)',
	'BbLogRetentionMaxAgeDaysInfo'   => 'Bu yoshdan eskigan qatorlar oʻchiriladi. Standart: 7. Koʻp uchraydigan qiymatlar: 7, 14, 30, 90.',
	'BbLogRetentionMaxRows'          => 'Maksimal qatorlar soni (0 = cheksiz)',
	'BbLogRetentionMaxRowsInfo'      => 'Belgilansa, jadval hajmi bu oʻlchamdan oshsa, yoshidan qatʼiy nazar, eng eski qatorlar oʻchiriladi. Yuqori trafikli saytlar uchun foydali.',
	'BbLogRetentionProbability'       => 'Ehtimollik boʻluvchisi (1 dan N ta)',
	'BbLogRetentionProbabilityInfo'   => 'N ta soʻrovdan 1 tasi eskirish nazoratini tekshiradi. Katta = DB yukiga kamroq. Standart: 1000.',
	'BbLogRetentionMinInterval'      => 'Tozalashlar orasidagi minimal oraliq (soniya)',
	'BbLogRetentionMinIntervalInfo'  => 'Tozalash chastotasining qatʼiy chegarasi. Standart: 21600 (6 soat).',
	'BbLogRetentionLockTtl'          => 'Tozalash blokining TTL si (soniya)',
	'BbLogRetentionLockTtlInfo'      => 'Tozalash mutexi qancha vaqt ushlab turiladi. Standart: 600 (10 daqiqa).',

	// === misc new fields ===
	'BbDnsVerificationEnabled'  => 'DNS tekshiruvini yoqish',
	'BbDnsVerificationInfo'     => 'Bot daʼvolarini (masalan, Googlebot) teskari DNS lookup orqali tekshiradi. Soxta botlarni aniqlaydi.',
	'BbDnsTimeoutMs'            => 'DNS lookup vaqti tugashi (ms)',
	'BbDnsPositiveTtl'          => 'Ijobiy kesh TTL si (soniya)',
	'BbDnsNegativeTtl'          => 'Salbiy kesh TTL si (soniya)',
	'BbDnsRequireForward'       => 'Forward-confirm talab qilish (PTR + A yozuvi mosligi)',
	'BbDnsRequireForwardInfo'   => 'PTR ni soxtalashni aniqlaydi, lekin kechikish va IPv6 yolgʻon pozitiv xavfini keltiradi.',

	'BbHeadRefererExemptPaths'  => 'HEAD dan ozod boʻlgan yoʻllar (har qatorga bittandan)',
	'BbHeadRefererExemptInfo'   => 'HEAD soʻrovi Referer siz oqilona boʻlgan yoʻllar (masalan /api/, /wp-json/).',

	'BbAssetExtensionsLabel'    => 'Himoyalanadigan resurs kengaytmalari (har qatorga bittandan)',
	'BbAssetExtensionsInfo'     => 'Sahifa yuklanishisiz toʻgʻridan-toʻgʻri yigʻish uchun kuzatiladigan fayl turlari.',

	'BbOnDemandBotIds'          => 'Yangilanadigan bot IDlari (boʻsh = hammasi)',
	'BbOnDemandBotIdsInfo'      => 'Yangilashni maʼlum botlarga cheklash. Barcha qayd etilgan botlarni yangilash uchun boʻsh qoldiring.',
	'BbOnDemandProbability'     => 'Ehtimollik boʻluvchisi (1 dan N ta)',
	'BbOnDemandMinAge'          => 'Keshning minimal yoshi (soniya)',
	'BbOnDemandLockTtl'         => 'Blok TTL si (soniya)',
	'BbOnDemandCacheTtl'        => 'Kesh TTL si (soniya)',
	'BbOnDemandFeedTimeout'     => 'Oqimni olish vaqti tugashi (soniya)',

	'BbDynamicIpTtl'            => 'Kesh TTL si (soniya)',
	'BbDynamicIpFeeds'          => 'Yangilanadigan oqimlar (har qatorga bittandan)',

	// === Time-window selector / dashboards ===
	'BbLastSeen'             => 'Oxirgi marta koʻrilgan',
	'BbSeverity'             => 'Jiddiylik',
	'BbStatusBreakdown'      => 'Holatlar boʻyicha taqsimot',
	'BbBotBreakdown'         => 'Botlar boʻyicha taqsimot',
	'BbTopBlocked'           => 'Eng koʻp rad etilgan IP manzillari',
	'BbGeoSummary'           => 'Geografik umumiy maʼlumot',
	'BbCountry'              => 'Davlat',
	'BbAsn'                  => 'ASN',
	'BbVerifiedPct'          => 'Tasdiqlangan %',
	'BbNoData'               => 'Tanlangan oyna uchun maʼlumot yoʻq',
	'BbCategory'             => 'Kategoriya',
	'BbResponseTime'         => 'Javob vaqti',
	'BbDateCol'              => 'Vaqt / IP / Holati',
	'BbSelectRow'            => 'Qatorni tanlash',

	// === Active-filter chips ===
	'BbChipSlow'             => 'Faqat sekinlar',
	'BbChipDate'             => 'Sana diapazoni',
	'BbChipResolved'         => 'Hal qilingan',
	'BbChipStatusCode' => 'Holat kodi',
	'BbChipIp'         => 'IP',
	'BbChipUa'         => 'UA',
	'BbChipUri'        => 'URI',
	'BbChipJa3'        => 'JA3',
	'BbChipAsn'        => 'ASN',
	'BbChipCountry'    => 'Davlat',

	// === Manage view additions ===
	'BbViewHeaders'          => 'Sarlavhalarni koʻrish',
	'BbViewBody'             => 'Tanani koʻrish',
	'BbViewContentLabel'     => 'Mazmun',
	'BbViewModeFull'         => 'Toʻliq (doim koʻrsatiladi)',
	'BbViewModeTeaser'       => 'Qisqa (kengaytirish uchun bosing)',
	'BbViewModeHidden'       => 'Yashirin (soʻralganda koʻrsatiladi)',
	'BbHide'                 => 'yashirish',
	'BbChars'                => 'belgi',

	// === Custom rules ===
	'BbCustomRules'                => 'Maxsus qoidalar',
	'BbCustomRulesLabel'           => 'Maxsus qoidalar (har qatorga bittadan JSON obyekti)',
	'BbCustomRulesInfo'            => 'Har bir qator kalitlari boʻlgan JSON obyekti: type (ip|ua_regex|ua_contains|asn|country|header), value, action (allow|block|challenge|log) va id. Misol: {"type":"ua_regex","value":"/Googlebot/i","action":"log","id":"audit_googlebot"}',

	// === Body scan ===
	'BbBodyScanSkipFields'         => 'Tana skanidan chiqariladigan maydonlar',
	'BbBodyScanSkipFieldsInfo'     => 'Har qatorga bittadan maydon nomi. Roʻyxatga olingan maydonlar SQL/XSS tanasini tekshirishda chetlab oʻtiladi.',

	// === Advanced filters ===
	'BbAdvancedFilters'     => 'Ilgʻor filtrlar',
	'BbDateFrom'            => 'Qayerdan',
	'BbDateTo'              => 'Qayerga',
	'BbJa3'                 => 'JA3 xesh',
	'BbSlowOnly'            => 'Faqat sekin soʻrovlar (>1s)',

	// === Resolved workflow ===
	'BbResolvedActive'      => 'Faqat faollar',
	'BbResolvedOnly'        => 'Faqat hal qilinganlar',
	'BbResolvedAll'         => 'Faol + hal qilingan',
	'BbResolved'            => 'hal qilingan',
	'BbActionResolve'       => 'hal qilish',
	'BbActionUnresolve'     => 'hal qilishni bekor qilish',
	'BbRowResolved'         => 'Jurnal yozuvi hal qilingan deb belgilandi',
	'BbRowUnresolved'       => 'Jurnal yozuvi hal qilinmagan deb belgilandi',

	// === Bulk actions ===
	'BbBulkDeleteSelected'      => 'Tanlanganlarni oʻchirish',
	'BbBulkWhitelistSelected'   => 'IP larni oq roʻyxatga qoʻshish',
	'BbBulkResolveSelected'     => 'Hal qilingan deb belgilash',
	'BbBulkUnresolveSelected'   => 'Hal qilinmagan deb belgilash',
	'BbBulkHint'                => 'Avval qatorlarni belgilang, keyin amalni tanlang.',
	'BbNoItemsSelected'         => 'Band element tanlanmagan',
	'BbBulkDeleted'             => '%1 jurnal yozuvi oʻchirildi',
	'BbBulkWhitelisted'         => '%1 IP oq roʻyxatga qoʻshildi',
	'BbBulkResolved'            => '%1 yozuv hal qilingan deb belgilandi',
	'BbBulkUnresolved'          => '%1 yozuv hal qilinmagan deb belgilandi',
	'BbMarkAll'                 => 'Bu sahifadagi barcha qatorlarni belgilash',
	'BbMarkNone'                => 'Barcha qatorlarning belgisini olib tashlash',

	'BbBulkFailed'              => 'Tanlangan qatorlarni yangilab boʻlmadi. Maʼlumotlar bazasini tekshiring yoki qayta urinib koʻring.',
	'BbBulkWhitelistedNone'     => 'Yangi IP qoʻshilmadi — tanlangan barcha IP allaqachon oq roʻyxatda edi.',

	// === Verified badge ===
	'BbVerified'             => 'tasdiqlangan',
	'BbUnverified'           => 'tasdiqlanmagan',

	// === ResultCode enum mapping (BbStatus_<code>) ===
	'BbStatus_allowed'                    => 'Soʻrovga ruxsat berildi',
	'BbStatus_blocked.bot'                => 'Mashhur bot bloklandi',
	'BbStatus_blocked.ai_crawler'         => 'AI crawler bloklandi',
	'BbStatus_blocked.seo_crawler'        => 'SEO crawler bloklandi',
	'BbStatus_blocked.malicious_ua'       => 'Zararli User-Agent',
	'BbStatus_blocked.attack_pattern'     => 'Hujumat yuklamasi aniqlandi',
	'BbStatus_blocked.dnsbl'              => 'DNSBL mos kelishi',
	'BbStatus_blocked.httpbl'             => 'http:BL mos kelishi',
	'BbStatus_blocked.behavioral'         => 'Xulq boʻyicha gʻayrioddiylik',
	'BbStatus_blocked.fingerprint'        => 'Nosoz barmoq izi',
	'BbStatus_blocked.rate_limit'         => 'Rate limit oshib ketdi',
	'BbStatus_blocked.custom_rule'        => 'Maxsus qoida mos kelishi',
	'BbStatus_blocked.geoip'              => 'GeoIP bloklash',
	'BbStatus_blocked.residential_proxy'  => 'Uy proksi bloklandi',
	'BbStatus_challenge.required'         => 'Challenge talab qilindi',
	'BbStatus_challenge.failed'           => 'Challenge bajarilmadi',
	'BbStatus_error.internal'             => 'Ichki xato',
	'BbStatus_error.configuration'        => 'Sozlash xatosi',

	// === Time-window tabs ===
	'BbWindow24h' => 'Oxirgi 24 soat',
	'BbWindow7d'  => 'Oxirgi 7 kun',
	'BbWindow30d' => 'Oxirgi 30 kun',
	'BbWindowAll' => 'Barcha vaqt',

	// === Preset dropdown ===
	'BbPresetMinimal'        => 'Minimal (standart)',
	'BbPresetFull'           => 'Toʻliq',
	'BbPresetVerifiedOnly'   => 'Faqat tasdiqlangan',
	'BbPresetNoAi'           => 'AIsiz',
	'BbPresetNoSeo'          => 'SEOsiz',
	'BbPresetEuOnly'         => 'Faqat Yevropa Ittifoqi',
	'BbPresetHumanOnly'      => 'Faqat insonlar',
	'BbPresetCustom'         => 'Maxsus',

	// === Strictness dropdown ===
	'BbStrictnessMonitorOnly' => 'Faqat kuzatuv',
	'BbStrictnessNormal'      => 'Odatiy',
	'BbStrictnessStrict'      => 'Qatiy',

	// === Challenge provider dropdown ===
	'BbChallengeProviderBuiltin'   => 'Oʻrnatilgan (PoW)',
	'BbChallengeProviderHcaptcha'  => 'hCaptcha',
	'BbChallengeProviderRecaptcha' => 'reCAPTCHA v3',
	'BbChallengeProviderTurnstile' => 'Cloudflare Turnstile',

	// === Head Request Detection (newly translated form labels) ===
	'BbEnableHeadRequest'        => 'HEAD soʻrovini aniqlashni yoqish',
	'BbHeadRequireReferer'       => 'HEAD da Referer ni talab qilish',
	'BbHeadFloodThreshold'       => 'Suv toʻkishi chegarasi (sessiya boʻyicha)',
	'BbHeadProbeThreshold'       => 'Tekshiruv chegarasi (IP / 5 daqiqa boʻyicha)',

	// === Asset Scraping (newly translated form labels) ===
	'BbEnableAssetScraping'        => 'Resurs yigʻishini aniqlashni yoqish',
	'BbAssetNoRefererThreshold'    => 'Referer siz chegarasi (IP / soat boʻyicha)',
	'BbAssetOnlySessionThreshold'  => 'Faqat resurs sessiyasi chegarasi',
	'BbAssetPatternThreshold'      => 'Ketma-ketlik namunasi chegarasi (IP / 5 daqiqa boʻyicha)',

	// === Dynamic IP Ranges ===
	'BbEnableDynamicIpRanges' => 'Dinamik IP diapazonlarini yoqish',

	// === On-demand IP Refresh ===
	'BbEnableOnDemandRefresh'    => 'On-demand yangilashni yoqish',
	'BbOnDemandRefreshInfo'      => 'Soʻrovlar paytida IP diapazon keshini yangilash. Cron ga kirish imkoniyati boʻlmaganda ishlating.',
	'BbOnDemandBotIdsPlaceholder' => 'googlebot, gptbot, claude…',

	// === Fingerprint field labels ===
	'BbFpBadJa3'          => 'Nosoz JA3',
	'BbFpBadH2'           => 'Nosoz H2',
	'BbFpBotHeaderOrders' => 'Bot sarlavha tartiblari',
	'BbFpExpectedJa3'     => 'Kutilgan JA3',

	// === Bot category list titles + hint ===
	'BbListBlocked'   => 'Bloklangan',
	'BbListChallenge' => 'Tekshiruv (CAPTCHA)',
	'BbListLogOnly'   => 'Faqat jurnal (tekshiruvsiz)',
	'BbListAllowed'   => 'Aniqan ruxsat etilgan',
	'BbListHint'      => 'Ushbu roʻyxatdagi kategoriyalar kategoriya standartidan qatʼi nazar amalni oladi.',

	// === Bot category dropdown labels (manage filter) ===
	'BbCatSearchEngine'    => 'Qidiruv dvigeli',
	'BbCatAiCrawler'       => 'AI crawler',
	'BbCatSocialCrawler'   => 'Ijtimoiy crawler',
	'BbCatSeoCrawler'      => 'SEO crawler',
	'BbCatArchiveCrawler'  => 'Arxiv crawler',
	'BbCatMonitoring'      => 'Kuzatuv',
	'BbCatFeedReader'      => 'Feed oʻquvchi',
	'BbCatShoppingCrawler' => 'Xarid crawler',
	'BbCatCloudInfra'      => 'Bulut infratuzilmasi',
	'BbCatSecurityScanner' => 'Xavfsizlik skaneri',
	'BbCatResidentialProxy'=> 'Uy proksi',
	'BbCatMalicious'       => 'Zararli',
	'BbCatUnknown'         => 'Nomaʼlum',

	// === Placeholders ===
	'BbJa3Placeholder' => '32 belgili hash',

	// === Summary severity group labels ===
	'BbSevAttackPatterns' => 'Hujumat namunalari',
	'BbSevChallenges'     => 'Berilgan challengelar',
	'BbSevPermitted'      => 'Ruxsat etilgan',
	'BbSevErrors'         => 'Xatolar',

	// === Summary table column (was used but missing from set) ===
	'BbCategories' => 'Kategoriyalar',

	'BbResultBreakdown'    => 'Natija boʻyicha taqsimot',
	'BbBreakdownBlocked'   => 'Bloklangan',
	'BbBreakdownMonitored' => 'Kuzatilgan',
	'BbBreakdownAllowed'   => 'Ruxsat etilgan',
	'BbViewAllInLog'       => 'Jurnalda hammasini koʻrish',
	'BbAllowedHintVerbose' => 'Ruxsat etilgan trafik faqat batafsil jurnal yoqilgan holatda qayd etiladi. Nima oʻtayotganini koʻrish uchun Sozlamalarda logging_mode=verbose ni yoqing.',


// Mail queue operational messages
	'tool_mailqueue' => [
		'name' => 'Pochta navbati',
		'title' => 'Pochta navbati salomatligi',
	],
	'MailQueueCliHint' => 'Navbatni bo‘shatish uchun %1 cron yoki systemd orqali ishga tushiring. Sinxron yetkazishga qaytishdan oldin yangi navbatga qo‘yishni to‘xtating va navbatni bo‘shating.',
	'MailQueueAsync' => 'Asinxron yetkazish:',
	'MailQueueOldest' => 'Eng eski kutilayotgan xabar (UTC):',
	'MailQueueWorkers' => 'Ishchilar',
	'MailQueueNoWorkers' => 'Hali hech bir ishchi ishga tushgani haqida xabar bermagan. Navbat chuqurligi yetkazish sog‘lig‘ini isbotlamaydi.',
	'MailQueueWorker' => 'Ishchi',
	'MailQueueStopped' => 'To‘xtatilgan (UTC)',
	'MailQueueLastResult' => 'Oxirgi natija',
	'MailQueueRecent' => 'So‘nggi xabarlar',
	'MailQueueEmpty' => 'Navbat bo‘sh.',
	'MailQueueAttempts' => 'Urinishlar',
	'MailQueueErrorClass' => 'Xato turi',
	'MailQueueRetryNow' => 'Qayta navbatga qo‘yish',
	'MailQueueRetryDone' => 'Xabar qayta navbatga qo‘yildi. Ma’muriyat panelidan hech qanday xat yuborilmadi.',
	'MailQueueDeleteDone' => 'Yakuniy xabar metama’lumotlari o‘chirildi.',
	'MailQueueActionFailed' => 'Xabar holati o‘zgargan yoki amalga ruxsat yo‘q, shuning uchun navbat amali bajarilmadi.',
	'MailQueueEnable' => 'Chiquvchi xatlarni navbatga qo‘yish:',
	'MailQueueEnableInfo' => 'Chiquvchi xatlarni mehmon so‘rovi paytida yuborish o‘rniga CLI ishchisi uchun saqlang. Ushbu parametrni yoqishdan oldin ishchini ishga tushiring.',
	'TestEmailQueued' => 'Sinov xati navbatga qo‘yildi.<br>Uni yetkazish uchun pochta navbati ishchisini ishga tushiring.',
	'MassemailQueued' => 'Ommaviy xat navbatga qo‘yildi',
	'MailQueueDigestInterval' => 'Kuzatuv jamlanma oralig‘i soniyalarda (0 = darhol yetkazish):',
];
