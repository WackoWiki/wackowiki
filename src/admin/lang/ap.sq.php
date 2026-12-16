<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$ap_translation = [

	'CategoryArray'		=> [
		'basics'		=> 'Funksione themelore',
		'preferences'	=> 'Preferencat',
		'content'		=> 'Përmbajtja',
		'users'			=> 'Përdoruesit',
		'maintenance'	=> 'Mirëmbajtja',
		'messages'		=> 'Mesazhet',
		'extension'		=> 'Shtesat',
		'database'		=> 'Baza e të dhënave',
	],

	// Admin panel
	'AdminPanel'				=> 'Paneli i Kontrollit të Administrimit',
	'RecoveryMode'				=> 'Mënyra e Rikuperimit',
	'Authorization'				=> 'Autorizimi',
	'AuthorizationTip'			=> 'Ju lutemi shkruani fjalëkalimin administrative (sigurohuni që cookies lejohen në shfletuesin tuaj).',
	'NoRecoveryPassword'		=> 'Fjalëkalimi administrative nuk është përcaktuar!',
	'NoRecoveryPasswordTip'		=> 'Shënim: Mungesa e fjalëkalimit administrative përbën kërcënim për sigurinë! Vendosni hash-in e fjalëkalimit tuaj në skedarin e konfigurimit dhe ekzekutoni programin përsëri.',

	'ApDevNologinBlocked'		=> 'Aksesi u bllokua: AP_DEV_NOLOGIN është aktivizuar në admin.php, por kërkesa nuk erdhi nga localhost (127.0.0.1, ::1 ose localhost). Ky është një flag vetëm për zhvillim dhe duhet çaktivizuar në prodhim. Vendosni <code>AP_DEV_NOLOGIN = 0</code> në admin.php për të rikuperuar aksesin.',
	'ApDevNologinBlockedLog'	=> '!!! SIGURIA: %1 është aktivizuar, por admin.php u aksesua nga një adresë jo-lokale (%2). Aksesi në panelin e administrimit u bllokua.',

	'ErrorLoadingModule'		=> 'Gabim gjatë ngarkimit të modulit të administrimit %1: nuk ekziston.',

	'ApHomePage'				=> 'Faqja kryesore',
	'ApHomePageTip'				=> 'Hap faqen kryesore; Ju nuk dilni nga administrimi i sistemit',
	'ApLogOut'					=> 'Dil',
	'ApLogOutTip'				=> 'Dil nga administrimi i sistemit',

	'TimeLeft'					=> 'Kohë e mbetur:  %1 minutë(a)',
	'TimeLeftInfinity'			=> 'Kohë e mbetur:  %1 (modaliteti i zhvilluesit)',
	'ApVersion'					=> 'versioni',

	'SiteOpen'					=> 'Hap',
	'SiteOpened'				=> 'faqja u hap',
	'SiteOpenedTip'				=> 'Faqja është e hapur',
	'SiteClose'					=> 'Mbyll',
	'SiteClosed'				=> 'faqja u mbyll',
	'SiteClosedTip'				=> 'Faqja është e mbyllur',

	'System'					=> 'Sistemi',

	// Generic
	'Cancel'					=> 'Anulo',
	'Add'						=> 'Shto',
	'Edit'						=> 'Ndrysho',
	'Remove'					=> 'Hiq',
	'Enabled'					=> 'Aktivizuar',
	'Disabled'					=> 'Çaktivizuar',
	'None'						=> 'asnjë',
	'Mandatory'					=> 'I detyrueshëm',
	'Admin'						=> 'Administrator',
	'Min'						=> 'Min',
	'Max'						=> 'Maks',

	'MiscellaneousSection'		=> 'Të tjera',
	'MainSection'				=> 'Opsione të përgjithshme',

	'DirNotWritable'			=> 'Direktoria %1 nuk është e shkruarshme.',
	'FileNotWritable'			=> 'Skedari %1 nuk është i shkruarshëm.',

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
		'name'		=> 'Bazike',
		'title'		=> 'Cilësimet bazike',
	],

	// Config Appearance module
	'config_appearance'		=> [
		'name'		=> 'Pamja',
		'title'		=> 'Cilësimet e pamjes',
	],

	// Config Email module
	'config_email'		=> [
		'name'		=> 'Email',
		'title'		=> 'Cilësimet e email-it',
	],

	// Config Syndication module
	'config_syndication'		=> [
		'name'		=> 'Sindikimi',
		'title'		=> 'Cilësimet e sindikimit',
	],

	// Config Filter module
	'config_filter'		=> [
		'name'		=> 'Filtri',
		'title'		=> 'Cilësimet e filtrit',
	],

	// Config Formatter module
	'config_formatter'		=> [
		'name'		=> 'Formatuesi',
		'title'		=> 'Opsionet e formatimit',
	],

	// Config Notifications module
	'config_notifications'		=> [
		'name'		=> 'Njoftimet',
		'title'		=> 'Cilësimet e njoftimeve',
	],

	// Config Pages module
	'config_pages'		=> [
		'name'		=> 'Faqet',
		'title'		=> 'Faqet dhe parametri e faqes',
	],

	// Config Permissions module
	'config_permissions'		=> [
		'name'		=> 'Lejet',
		'title'		=> 'Cilësimet e lejeve',
	],

	// Config Security module
	'config_security'		=> [
		'name'		=> 'Siguria',
		'title'		=> 'Cilësimet e nënsistemeve të sigurisë',
	],

	// Config System module
	'config_system'		=> [
		'name'		=> 'Sistemi',
		'title'		=> 'Opsionet e sistemit',
	],

	// Config Upload module
	'config_upload'		=> [
		'name'		=> 'Ngarkimi',
		'title'		=> 'Cilësimet e bashkëngjitjeve',
	],

	// Deleted module
	'content_deleted'		=> [
		'name'		=> 'Të fshira',
		'title'		=> 'Përmbajtja e fshirur së fundmi',
	],

	// Menu module
	'content_menu'		=> [
		'name'		=> 'Menuja',
		'title'		=> 'Shto, ndrysho ose hiq artikujt e menysë së parazgjedhur',
	],

	// DB Backup module
	'db_backup'		=> [
		'name'		=> 'Kopje rezerve',
		'title'		=> 'Ruajtja e kopjeve rezerve të të dhënave',
	],

	// DB Repair module
	'db_repair'		=> [
		'name'		=> 'Riparo',
		'title'		=> 'Riparimi dhe optimizimi i bazës së të dhënave',
	],

	// DB Restore module
	'db_restore'		=> [
		'name'		=> 'Rikthe',
		'title'		=> 'Rikthimi i të dhënave nga kopja rezerve',
	],

	// Dashboard module
	'main'		=> [
		'name'		=> 'Menuja kryesore',
		'title'		=> 'Administrimi i WackoWiki',
	],

	// Inconsistencies module
	'maint_inconsistencies'		=> [
		'name'		=> 'Mospërputhshmëritë',
		'title'		=> 'Rregullimi i mospërputhshmërive të të dhënave',
	],

	// Data Synchronization module
	'maint_resync'		=> [
		'name'		=> 'Sinkronizimi i të dhënave',
		'title'		=> 'Sinkronizimi i të dhënave',
	],

	// Mass email module
	'massemail'		=> [
		'name'		=> 'Email masiv',
		'title'		=> 'Email masiv',
	],

	// System message module
	'messages'		=> [
		'name'		=> 'Mesazhi i sistemit',
		'title'		=> 'Mesazhet e sistemit',
	],

	// System Info module
	'system_info'		=> [
		'name'		=> 'Informacioni i sistemit',
		'title'		=> 'Informacioni mbi sistemin',
	],

	// System log module
	'system_log'		=> [
		'name'		=> 'Regjistri i sistemit',
		'title'		=> 'Regjistri i ngjarjeve të sistemit',
	],

	// Statistics module
	'system_statistics'		=> [
		'name'		=> 'Statistikat',
		'title'		=> 'Shfaq statistikat',
	],

	// Bad Behaviour module
	'tool_badbehaviour'		=> [
		'name'		=> 'Bad Behaviour',
		'title'		=> 'Bad Behaviour',
	],

	// Registration Approval module
	'user_approve'		=> [
		'name'		=> 'Mirato',
		'title'		=> 'Miratimi i regjistrimit të përdoruesve',
	],

	// Groups module
	'user_groups'		=> [
		'name'		=> 'Grupet',
		'title'		=> 'Menaxhimi i grupeve',
	],

	// User module
	'user_users'		=> [
		'name'		=> 'Përdoruesit',
		'title'		=> 'Menaxhimi i përdoruesve',
	],

	// Main module
	'MainNote'					=> 'Shënim: Rekomandohet që aksesi në faqe të bllokohet përkohësisht gjatë mirëmbajtjes administrative.',

	'PurgeSessions'				=> 'Pastro',
	'PurgeSessionsTip'			=> 'Pastroni të gjitha sesionet',
	'PurgeSessionsConfirm'		=> 'Jeni të sigurt që dëshironi të pastroni të gjitha sesionet? Kjo do të dalë jashtë të gjithë përdoruesve.',
	'PurgeSessionsExplain'		=> 'Pastroni të gjitha sesionet. Kjo do të dalë jashtë të gjithë përdoruesve duke zbrazur tabelën auth_token.',
	'PurgeSessionsDone'			=> 'Sesionet u pastruan me sukses.',

	// Basic settings
	'BasicSettingsInfo'			=> '',
	'BasicSettingsUpdated'		=> 'Cilësimet bazike u përditësuan',
	'LogBasicSettingsUpdated'	=> 'Cilësimet bazike u përditësuan',

	'SiteName'					=> 'Emri i faqes:',
	'SiteNameInfo'				=> 'Titulli i kësaj faqeje. Shfaqet në titullin e shfletuesit, në krye të temës, në njoftimet me email etj.',
	'SiteDesc'					=> 'Përshkrimi i faqes:',
	'SiteDescInfo'				=> 'Shtesë ndaj titullit të faqes që shfaqet në krye të faqeve. Shpjegon me pak fjalë se për çfarë trajtohet kjo faqe.',
	'AdminName'					=> 'Administratori i faqes:',
	'AdminNameInfo'				=> 'Emri i përdoruesit përgjegjës për mbështetjen e përgjithshme të faqes. Ky emër nuk përdoret për të përcaktuar të drejtat e aksesit, por është e dëshirueshme të përputhet me emrin e administratorit kryesor të faqes.',

	'LanguageSection'			=> 'Gjuha',
	'DefaultLanguage'			=> 'Gjuha e parazgjedhur:',
	'DefaultLanguageInfo'		=> 'Përcakton gjuhën e mesazheve që shfaqen vizitorëve të paregjistruar, si dhe cilësimet e vendit.',
	'MultiLanguage'				=> 'Mbështetja për shumë gjuhë:',
	'MultiLanguageInfo'			=> 'Aktivizoni mundësinë për të zgjedhur një gjuhë për çdo faqe.',
	'AllowedLanguages'			=> 'Gjuhët e lejuara:',
	'AllowedLanguagesInfo'		=> 'Rekomandohet të zgjidhni vetëm grupin e gjuhëve që dëshironi të përdorni, përndryshe zgjidhen të gjitha gjuhët.',

	'CommentSection'			=> 'Komentet',
	'AllowComments'				=> 'Lejo komentet:',
	'AllowCommentsInfo'			=> 'Aktivizoni komentet për vizitorë ose përdorues të regjistruar, ose çaktivizoni krejt në të gjithë faqen.',
	'SortingComments'			=> 'Renditja e komenteve:',
	'SortingCommentsInfo'		=> 'Ndryshon renditjen në të shfaqen komentet e faqes, me komentin më të ri ose më të vjetër në krye.',
	'CommentsOffset'			=> 'Faqja e komenteve:',
	'CommentsOffsetInfo'		=> 'Faqja e komenteve që shfaqet si parazgjedhje',

	'ToolbarSection'			=> 'Shiriti i veglave',
	'CommentsPanel'				=> 'Paneli i komenteve:',
	'CommentsPanelInfo'			=> 'Shfaqja e parazgjedhur e komenteve në fund të faqes.',
	'FilePanel'					=> 'Paneli i skedarëve:',
	'FilePanelInfo'				=> 'Shfaqja e parazgjedhur e bashkëngjitjeve në fund të faqes.',
	'TagsPanel'					=> 'Paneli i etiketave:',
	'TagsPanelInfo'				=> 'Shfaqja e parazgjedhur e panelit të etiketave në fund të faqes.',

	'NavigationSection'			=> 'Navigimi',
	'ShowPermalink'				=> 'Shfaq lidhjen e përhershme:',
	'ShowPermalinkInfo'			=> 'Shfaqja e parazgjedhur e lidhjes së përhershme për versionin aktual të faqes.',
	'TocPanel'					=> 'Paneli i përmbajtjes:',
	'TocPanelInfo'				=> 'Shfaqja e parazgjedhur e panelit të përmbajtjes së një faqeje (mund të kërkojë mbështetje në shabllonat).',
	'SectionsPanel'				=> 'Paneli i seksioneve:',
	'SectionsPanelInfo'			=> 'Si parazgjedhje, shfaq panelin e faqeve të ngjashme (kërkon mbështetje në shabllonat).',
	'DisplayingSections'		=> 'Shfaqja e seksioneve:',
	'DisplayingSectionsInfo'	=> 'Kur opsionet e mësipërme janë të aktivizuara, nëse të shfaqen vetëm nënfaqet e faqes (<em>poshtë</em>), vetëm fqinjët (<em>lart</em>), të dyja, ose të tjera (<em>pemë</em>).',
	'MenuItems'					=> 'Artikujt e menysë:',
	'MenuItemsInfo'				=> 'Numri i parazgjedhur i artikujve të menysë që shfaqen (mund të kërkojë mbështetje në shabllonat).',

	'HandlerSection'			=> 'Trajtorët',
	'HideRevisions'				=> 'Fshih versionet:',
	'HideRevisionsInfo'			=> 'Shfaqja e parazgjedhur e versioneve të faqes.',
	'AttachmentHandler'			=> 'Aktivizoni trajtorin e bashkëngjitjeve:',
	'AttachmentHandlerInfo'		=> 'Lejon shfaqjen e trajtorit të bashkëngjitjeve.',
	'SourceHandler'				=> 'Aktivizoni trajtorin e burimit:',
	'SourceHandlerInfo'			=> 'Lejon shfaqjen e trajtorit të burimit.',
	'ExportHandler'				=> 'Aktivizoni trajtorin e eksportit XML:',
	'ExportHandlerInfo'			=> 'Lejon shfaqjen e trajtorit të eksportit XML.',

	'DiffModeSection'			=> 'Mënyrat e ndryshimeve',
	'DefaultDiffModeSetting'	=> 'Mënyra e parazgjedhur e ndryshimeve:',
	'DefaultDiffModeSettingInfo'=> 'Mënyra e ndryshimeve e përzgjedhur paraprakisht.',
	'AllowedDiffMode'			=> 'Mënyrat e lejuara të ndryshimeve:',
	'AllowedDiffModeInfo'		=> 'Rekomandohet të zgjidhni vetëm mënyrat e ndryshimeve që dëshironi të përdorni, përndryshe zgjidhen të gjitha mënyrat e ndryshimeve.',
	'NotifyDiffMode'			=> 'Mënyra e ndryshimeve në njoftime:',
	'NotifyDiffModeInfo'		=> 'Mënyra e ndryshimeve që përdoret për njoftimet në trupin e email-it.',

	'EditingSection'			=> 'Redaktimi',
	'EditSummary'				=> 'Përmbledhja e redaktimit:',
	'EditSummaryInfo'			=> 'Shfaq përmbledhjen e ndryshimit në modalitetin e redaktimit.',
	'MinorEdit'					=> 'Ndryshim i vogël:',
	'MinorEditInfo'				=> 'Aktivizon opsionin e ndryshimit të vogël në modalitetin e redaktimit.',
	'SectionEdit'				=> 'Redaktim seksioni:',
	'SectionEditInfo'			=> 'Aktivizon redaktimin vetëm të një seksioni të faqes.',
	'ReviewSettings'			=> 'Shqyrtimi:',
	'ReviewSettingsInfo'		=> 'Aktivizon opsionin e shqyrtimit në modalitetin e redaktimit.',
	'PublishAnonymously'		=> 'Lejo botimin anonim:',
	'PublishAnonymouslyInfo'	=> 'Lejo përdoruesit të botinë në mënyrë anonime (për të fshehur emrin).',

	'DefaultRenameRedirect'		=> 'Kur riemërohet, krijoni ridrejtim:',
	'DefaultRenameRedirectInfo'	=> 'Si parazgjedhje, ofroni mundësinë për të vendosur një ridrejtim te adresa e vjetër e faqes që po riemërohet.',
	'StoreDeletedPages'			=> 'Ruaj faqet e fshira:',
	'StoreDeletedPagesInfo'		=> 'Kur fshini një faqe, një koment ose një skedar, ruajeni në një seksion të veçantë, ku do të jetë i disponueshëm për shqyrtim dhe rikuperim për një periudhë të caktuar (siç përshkruhet më poshtë).',
	'KeepDeletedTime'			=> 'Koha e ruajtjes së faqeve të fshira:',
	'KeepDeletedTimeInfo'		=> 'Periudha në ditë. Ka kuptim vetëm me opsionin e mësipërm. Përdorni zero për të siguruar që objektet nuk fshihen kurrë (në këtë rast administratori mund t\'i pastrojë manualisht "karrikon").',
	'PagesPurgeTime'			=> 'Koha e ruajtjes së versioneve të faqeve:',
	'PagesPurgeTimeInfo'		=> 'Fshin automatikisht versionet e vjetra brenda numrit të dhënë të ditëve. Nëse vendosni zero, versionet e vjetra nuk do të hiqen.',
	'EnableReferrers'			=> 'Aktivizoni referuesit:',
	'EnableReferrersInfo'		=> 'Lejon krijimin dhe shfaqjen e referuesve të jashtëm.',
	'ReferrersPurgeTime'		=> 'Koha e ruajtjes së referuesve:',
	'ReferrersPurgeTimeInfo'	=> 'Mbani historikun e faqeve të jashtme referuese jo më gjatë se numri i dhënë i ditëve. Përdorni zero për të siguruar që referuesit nuk fshihen kurrë (por për një faqe të vizituar shpesh, kjo mund të çojë në mbyllje të bazës së të dhënave).',
	'EnableCounters'			=> 'Numëruesit e vizitimeve:',
	'EnableCountersInfo'		=> 'Lejon numëruesit e vizitimeve për çdo faqe dhe aktivizon shfaqjen e statistikave të thjeshta. Vizitat e pronarit të faqes nuk numërohen.',

	// Syndication settings
	'SyndicationSettingsInfo'		=> 'Kontrolloni cilësimet e parazgjedhura të sindikimit në internet për faqen tuaj.',
	'SyndicationSettingsUpdated'	=> 'Cilësimet e sindikimit u përditësuan.',

	'FeedsSection'				=> 'Burimet e lajmeve',
	'EnableFeeds'				=> 'Aktivizoni burimet e lajmeve:',
	'EnableFeedsInfo'			=> 'Ndez ose fik çdoherësit RSS për të gjithë wiki-n.',
	'XmlChangeLink'				=> 'Mënyra e lidhjes së burimit të lajmeve:',
	'XmlChangeLinkInfo'			=> 'Përcaklon ku lidhin artikujt e burimit XML Changes.',
	'XmlChangeLinkMode'			=> [
		'1'		=> 'pamja e ndryshimeve',
		'2'		=> 'faqja e rishikuar',
		'3'		=> 'lista e versioneve',
		'4'		=> 'faqja aktuale',
	],

	'XmlSitemap'				=> 'Hartë e faqes XML:',
	'XmlSitemapInfo'			=> 'Krijon një skedar XML me emrin %1 brenda dosjes xml. Ju mund të shtoni shtegun e hartës së faqes në skedarin robots.txt në direktorin tuaj bazë si më poshtë:',
	'XmlSitemapGz'				=> 'Kompresimi i hartës së faqes XML:',
	'XmlSitemapGzInfo'			=> 'Nëse dëshironi, mund ta kompresoni skedarin e tekstit të hartës së faqes me gzip për të zvogëluar kërkesën e gjerësi së bandës.',
	'XmlSitemapTime'			=> 'Koha e gjenerimit të hartës së faqes XML:',
	'XmlSitemapTimeInfo'		=> 'Gjeneron hartën e faqes vetëm një herë brenda numrit të dhënë të ditëve. Vendosni zero për të gjeneruar në çdo ndryshim faqeje.',

	'SearchSection'				=> 'Kërkimi',
	'OpenSearch'				=> 'OpenSearch:',
	'OpenSearchInfo'			=> 'Krijon skedarin e përshkrimit OpenSearch në dosjen XML dhe aktivizon zbulimin e plotësit të kërkimit në krye të HTML-së.',
	'SearchEngineVisibility'	=> 'Bllokoni motorët e kërkimit (dukshmëria për motorët e kërkimit):',
	'SearchEngineVisibilityInfo'=> 'Bllokoni motorët e kërkimit, por lejoni vizitorët e zakonshëm. Anashkalon cilësimet e faqes. <br>Ngurroni motorët e kërkimit të mos e indeksojnë këtë faqe. Është përgjegjësia e motorëve të kërkimit të respektojnë këtë kërkesë.',



	// Appearance settings
	'AppearanceSettingsInfo'	=> 'Kontrolloni cilësimet e parazgjedhura të shfaqjes për faqen tuaj.',
	'AppearanceSettingsUpdated'	=> 'Cilësimet e pamjes u përditësuan.',

	'LogoOff'					=> 'Fikur',
	'LogoOnly'					=> 'logo',
	'LogoAndTitle'				=> 'logo dhe titull',

	'LogoSection'				=> 'Logo',
	'SiteLogo'					=> 'Logot e faqes:',
	'SiteLogoInfo'				=> 'Logot tuaj zakonisht shfaqet në cepin e sipërm majtas të aplikacionit. Madhësia maksimale është 2 MiB. Përmasat optimale janë 255 pixelë gjerësi dhe 55 pixelë lartësi.',
	'LogoDimensions'			=> 'Përmasat e logot:',
	'LogoDimensionsInfo'		=> 'Gjerësia dhe lartësia e logot të shfaqur.',
	'LogoDisplayMode'			=> 'Mënyra e shfaqjes së logot:',
	'LogoDisplayModeInfo'		=> 'Përcaklon pamjen e logot. Parazgjedhja është e fikur.',

	'FaviconSection'			=> 'Favicon',
	'SiteFavicon'				=> 'Favicon-i i faqes:',
	'SiteFaviconInfo'			=> 'Ikona e shkurtër ose favicon-i shfaqet në shiritin e adresës, në skedat dhe në faqosjet e shumicës së shfletuesve. Kjo do ta mbivendosë favicon-in e temës suaj.',
	'SiteFaviconTooBig'			=> 'Favicon-i është më i madh se 64 × 64 px.',
	'ThemeColor'				=> 'Ngjyra e temës për shiritin e adresës:',
	'ThemeColorInfo'			=> 'Shfletuesi do të vendosë ngjyrën e shiritit të adresës të çdo faqeje sipas ngjyrës CSS të dhënë.',
	'ColorScheme'				=> 'Sema ngjyrash:',
	'ColorSchemeInfo'			=> 'Sema e ngjyrave e wiki-t. Vizitorët dhe përdoruesit e rinj shohin këtë semë; përdoruesit e regjistruar mund ta ndryshojnë në cilësimet e tyre.',
	'ColorSchemeAuto'			=> 'Automatike (sistemi)',
	'ColorSchemeLight'			=> 'E çelët',
	'ColorSchemeDark'			=> 'E errët',

	'LayoutSection'				=> 'Paraqitja',
	'Theme'						=> 'Tema:',
	'ThemeInfo'					=> 'Shablloni që faqja përdor si parazgjedhje.',
	'ResetUserTheme'			=> 'Rivendosni të gjitha temat e përdoruesve:',
	'ResetUserThemeInfo'		=> 'Rivendos të gjitha temat e përdoruesve. Kujdes: Kjo veprim do t\'i kthejë të gjitha temat e zgjedhura nga përdoruesit te tema globale e parazgjedhur.',
	'SetBackUserTheme'			=> 'Ktheni të gjitha temat e përdoruesve te tema %1.',
	'ThemesAllowed'				=> 'Temat e lejuara:',
	'ThemesAllowedInfo'			=> 'Zgjidhni temat e lejuara, të cilat mund t\'i zgjedhë përdoruesi; përndryse, të gjitha temat e disponueshme lejohen.',
	'ThemesPerPage'				=> 'Tema për faqe:',
	'ThemesPerPageInfo'			=> 'Lejo tema të ndryshme për çdo faqe, të cilën pronari i faqes mund ta zgjedhë përmes vetive të faqes.',


	'StickyRails'				=> 'Panelet anësore të ngjitura:',
	'StickyRailsInfo'			=> 'Parazgjedhja e faqes për pemën e faqeve në të majtë dhe përmbajtjen në të djathtë. Përdoruesit e kyçur mund ta ndryshojnë këtë te Cilësimet e përdoruesit → Navigimi.',

	'StickyRailMode'			=> 'Mënyra e paraqitjes së paneleve:',
	'StickyRailModeInfo'		=> 'Si qëndrojnë panelet në raport me kolonën kryesore të përmbajtjes.',
	'StickyRailModeAuto'		=> 'Automatike',
	'StickyRailModeOutside'		=> 'Jashtë',
	'StickyRailModeInside'		=> 'Brenda',

	'StickyRailWidth'			=> 'Gjerësia e panelit:',
	'StickyRailWidthInfo'		=> 'Gjerësia e secilit panel anësor në pixelë (për të gjithë faqen; nuk mund të ndryshohet për çdo përdorues).',

	'StickyToc'					=> 'Përmbajtja:',
	'StickyTocInfo'				=> 'Parazgjedhja për përmbajtjen e ngjitur në të djathtë.',
	'StickyTocEnable'			=> 'Aktivizo sipas parazgjedhjes',
	'StickyTocComments'			=> 'Përfshi titujt nga komentet',
	'StickyTocNeighbours'		=> 'Fqinjët e dukshëm:',
	'StickyTocNeighboursTip'	=> '(0 = shfaq të gjitha)',
	'StickyTocMin'				=> 'Tituj minimalë para shfaqjes:',

	'StickyTree'				=> 'Pemë e faqeve:',
	'StickyTreeInfo'			=> 'Parazgjedhja për pemën e fqinjëve të ngjitur në të majtë.',
	'StickyTreeEnable'			=> 'Aktivizo sipas parazgjedhjes',
	'StickyTreeParent'			=> 'Shfaq faqen prind',
	'StickyTreeSiblings'		=> 'Shfaq faqet vëllajë',
	'StickyTreeChildren'		=> 'Shfaq faqet fëmijë',
	'StickyTreeAncestors'		=> 'Shfaq shtegun e parave',
	'StickyTreeDepth'			=> 'Thellësia e fëmijëve:',

	// System settings
	'SystemSettingsInfo'		=> 'Grupi i parametrave përgjegjës për rregullimin e mirë të faqes. Mos i ndryshoni përveçse nëse jeni i sigurt për veprimet e tyre.',
	'SystemSettingsUpdated'		=> 'Cilësimet e sistemit u përditësuan',

	'DebugModeSection'			=> 'Mënyra e korrigjimit',
	'DebugMode'					=> 'Mënyra e korrigjimit:',
	'DebugModeInfo'				=> 'Nxjerr dhe shfaq të dhënat telemetrike rreth kohës së ekzekutimit të aplikacionit. Kujdes: Mënyra e detajeve të plota kërkon më shumë memorie të alokuar, veçanërisht për operacione intensive në burime, si kopje rezerve dhe rikuperim i bazës së të dhënave.',
	'DebugModes'	=> [
		'0'		=> 'korrigjimi është i fikur',
		'1'		=> 'vetëm koha totale e ekzekutimit',
		'2'		=> 'gjithë koha',
		'3'		=> 'detaje të plota (DBMS, cache etj.)',
	],
	'DebugSqlThreshold'			=> 'Prag i performancës së RDBMS:',
	'DebugSqlThresholdInfo'		=> 'Në mënyrën e korrigjimit të detajeve, raportoni vetëm kërkesat që zgjasin më shumë se numri i sekondeve të caktuar.',
	'DebugAdminOnly'			=> 'Diagnoza e mbyllur:',
	'DebugAdminOnlyInfo'		=> 'Shfaq të dhënat e korrigjimit të programit (dhe DBMS) vetëm për administratorin.',

	'CachingSection'			=> 'Opsionet e ruajtjes në cache',
	'Cache'						=> 'Ruaj faqet e renderuara në cache:',
	'CacheInfo'					=> 'Ruan faqet e renderuara në cache-në lokal për të shpejtuar nisjet e mëpasshme. Vlen vetëm për vizitorët e paregjistruar.',
	'CacheTtl'					=> 'Koha e jetës për faqet e ruajtura në cache:',
	'CacheTtlInfo'				=> 'Faqet ruhen në cache jo më shumë se numri i caktuar i sekondeve.',
	'CacheSql'					=> 'Ruaj kërkesat e DBMS:',
	'CacheSqlInfo'				=> 'Mban një cache lokal me rezultatet e kërkesave të caktuara SQL që lidhen me burimet.',
	'CacheSqlTtl'				=> 'Koha e jetës për kërkesat SQL të ruajtura në cache:',
	'CacheSqlTtlInfo'			=> 'Rezultatet e kërkesave SQL ruhen në cache jo më shumë se numri i caktuar i sekondeve. Vlerat mbi 1200 nuk janë të dëshirueshme.',

	'LogSection'				=> 'Cilësimet e regjistrit',
	'LogLevelUsage'				=> 'Përdorni regjistrimin:',
	'LogLevelUsageInfo'			=> 'Prioriteti minimal i ngjarjeve të regjistruara në regjistër.',
	'LogThresholds'	=> [
		'0'		=> 'mos mbaj regjistër',
		'1'		=> 'vetëm niveli kritik',
		'2'		=> 'nga niveli më i lartë',
		'3'		=> 'nga niveli i lartë',
		'4'		=> 'mesatarisht',
		'5'		=> 'nga niveli i ulët',
		'6'		=> 'niveli minimal',
		'7'		=> 'regjistro të gjitha',
	],
	'LogDefaultShow'			=> 'Mënyra e shfaqjes së regjistrit:',
	'LogDefaultShowInfo'		=> 'Ngjarjet me prioritetin minimal që shfaqen sipas parazgjedhjes në regjistër.',
	'LogModes'	=> [
		'1'		=> 'vetëm niveli kritik',
		'2'		=> 'nga niveli më i lartë',
		'3'		=> 'nga niveli i lartë',
		'4'		=> 'mesatarja',
		'5'		=> 'nga niveli i ulët',
		'6'		=> 'nga niveli minimal',
		'7'		=> 'shfaq të gjitha',
	],
	'LogPurgeTime'				=> 'Koha e ruajtjes së regjistrit:',
	'LogPurgeTimeInfo'			=> 'Hiq regjistrin e ngjarjeve pas numrit të caktuar të ditëve.',

	'PrivacySection'			=> 'Privatësia',
	'AnonymizeIp'				=> 'Anonimizo adresat IP të përdoruesve:',
	'AnonymizeIpInfo'			=> 'Anonimizon adresat IP ku është e zbatueshme (p.sh. faqja, versioni ose referuesit).',

	'ReverseProxySection'		=> 'Proxy i kundërt',
	'ReverseProxy'				=> 'Përdorni proxy të kundërt:',
	'ReverseProxyInfo'			=> 'Aktivizoni këtë caktim për të përcaktuar adresën e saktë IP të klientit të largët duke analizuar informacionin e ruajtur në kryetitujtë X-Forwarded-For. Kryetitujtë X-Forwarded-For janë një mekanizëm standard për identifikimin e sistemeve të klientit që lidhen përmes një serveri proxy të kundërt, si Squid ose Pound. Serverët proxy të kundërt përdoren shpesh për të përmirësuar performancën e faqeve me shumë vizita dhe mund të ofrojnë gjithashtu përfitime të tjera në ruajtje në cache, siguri ose enkriptim të faqes. Nëse ky instalim i WackoWiki funksionon pas një proxy të kundërt, kjo caktim duhet aktivizuar që informacioni i saktë i adresës IP të kapet në sistemet e menaxhimit të sesioneve, regjistrimit, statistikave dhe kontrolit të aksesit të WackoWiki; nëse nuk jeni i sigurt për këtë caktim, nuk keni proxy të kundërt, ose WackoWiki funksionon në një ambient hostimi të përbashkët, kjo caktim duhet mbetur i çaktivizuar.',
	'ReverseProxyHeader'		=> 'Kryetitulli i proxy-t të kundërt:',
	'ReverseProxyHeaderInfo'	=> "Vendosni këtë vlerë nëse serveri juaj proxy dërgon IP-në e klientit në një kryetitull\n									 të ndryshëm nga X-Forwarded-For. Kryetitulli \"X-Forwarded-For\" është një listë e ndarë me presje e adresave IP;\n									 do të përdoret vetëm e fundit (e majta).",
	'ReverseProxyAddresses'		=> 'reverse_proxy pranon një varg adresash IP:',
	'ReverseProxyAddressesInfo'	=> "Çdo element i këtij vargu është adresa IP e ndonjërit nga proxy-të tuaj të kundërt.\n									 Nëse përdorni këtë varg, WackoWiki do të besojë informacionin e ruajtur\n									 në kryetitujtë X-Forwarded-For vetëm nëse adresa IP e largimit është njëra\n									 nga këto, që do të thotë se kërkesa arrin në serverin web nga njëri\n									 nga proxy-të tuaj të kundërt. Përndryshe, klienti mund të lidhet\n									 drejtpërdrejt me serverin tuaj web duke falsifikuar kryetitujtë X-Forwarded-For.",

	'SessionSection'				=> 'Trajtimi i sesioneve',
	'SessionStorage'				=> 'Ruajtja e sesioneve:',
	'SessionStorageInfo'			=> 'Ky opsion përcakton ku ruhen të dhënat e sesionit. Si parazgjedhje, zgjedhet ruajtja e sesioneve në skedarë ose në bazën e të dhënave.',
	'SessionModes'	=> [
		'1'		=> 'Skedar',
		'2'		=> 'Bazë të dhënash',
	],
	'SessionNotice'					=> 'Njoftim përfundimit të sesionit:',
	'SessionNoticeInfo'				=> 'Tregon shkakun e përfundimit të sesionit.',
	'LoginNotice'					=> 'Njoftim i hyrjes:',
	'LoginNoticeInfo'				=> 'Shfaq njoftimin e hyrjes.',

	'RewriteMode'					=> 'Përdorni <code>mod_rewrite</code>:',
	'RewriteModeInfo'				=> "Nëse serveri juaj web e mbështet këtë funksion, aktivizoni për të \"bërë më të bukur\" adresat e faqeve.<br>\n										<span class=\"cite\">Vlera mund të mbivendoset nga klasa Settings në kohëzgjidhje, pavarësisht nëse është fikur, nëse HTTP_MOD_REWRITE është aktiv.",

	// Permissions settings
	'PermissionsSettingsInfo'		=> 'Parametrat përgjegjës për kontrollin e aksesit dhe lejet.',
	'PermissionsSettingsUpdated'	=> 'Cilësimet e lejeve u përditësuan',

	'PermissionsSection'		=> 'Të drejtat dhe privilegjet',
	'ReadRights'				=> 'Të drejtat e leximit sipas parazgjedhjes:',
	'ReadRightsInfo'			=> 'E dhëna si parazgjedhje faqeve të reja rrënjë, si dhe faqeve për të cilat nuk mund të përcaktohen lejet e prindit.',
	'WriteRights'				=> 'Të drejtat e shkrimit sipas parazgjedhjes:',
	'WriteRightsInfo'			=> 'E dhëna si parazgjedhje faqeve të reja rrënjë, si dhe faqeve për të cilat nuk mund të përcaktohen lejet e prindit.',
	'CommentRights'				=> 'Të drejtat e komenteve sipas parazgjedhjes:',
	'CommentRightsInfo'			=> 'E dhëna si parazgjedhje faqeve të reja rrënjë, si dhe faqeve për të cilat nuk mund të përcaktohen lejet e prindit.',
	'CreateRights'				=> 'Të drejtat e krijimit të nënfaqes sipas parazgjedhjes:',
	'CreateRightsInfo'			=> 'E dhëna si parazgjedhje nënfaqeve të reja.',
	'UploadRights'				=> 'Të drejtat e ngarkimit sipas parazgjedhjes:',
	'UploadRightsInfo'			=> 'Të drejtat e parazgjedhura të ngarkimit.',
	'RenameRights'				=> 'E drejta globale e riemërtimit:',
	'RenameRightsInfo'			=> 'Lista e lejeve për të riemëruar (lëvizur) lirisht faqet.',

	'LockAcl'					=> 'Kyçini të gjitha ACL-të vetëm për lexim:',
	'LockAclInfo'				=> '<span class="cite">Mbivendos cilësimet e ACL për të gjitha faqet me vetëm lexim.</span><br>Kjo mund të jetë e dobishme nëse një projekt është përfunduar, dëshironi të mbyllni redaktimin për një periudhë kohe për arsye sigurie, ose si përgjigje e menjëhershme ndaj një shfrytëzimi ose dobësie.',
	'HideLocked'				=> 'Fshihni faqet e paarritshme:',
	'HideLockedInfo'			=> 'Nëse përdoruesi nuk ka leje për të lexuar faqen, fshiheni atë në listat e ndryshme të faqeve (megjithatë lidhja e vendosur në tekst do të mbetet e dukshme).',
	'RemoveOnlyAdmins'			=> 'Vetëm administratorët mund të fshijnë faqet:',
	'RemoveOnlyAdminsInfo'		=> 'Ndaloni të gjithëve, përveç administratorëve, fshirjen e faqeve. E para limit zbatohet për pronarët e faqeve të zakonshme.',
	'OwnersRemoveComments'		=> 'Pronarët e faqeve mund të fshijnë komentet:',
	'OwnersRemoveCommentsInfo'	=> 'Lejo pronarët e faqeve të moderojnë komentet në faqet e tyre.',
	'OwnersEditCategories'		=> 'Pronarët mund të ndryshojnë kategoritë e faqeve:',
	'OwnersEditCategoriesInfo'	=> 'Lejo pronarët të modifikojnë listën e kategorive të faqeve të faqes suaj (shtojnë fjalë, heqin fjalë), të cilat i caktohen një faqeje.',
	'TermHumanModeration'		=> 'Skadimi i moderimit nga njerëzit:',
	'TermHumanModerationInfo'	=> 'Moderatorët mund të redaktojnë komentet vetëm nëse janë krijuar jo më shumë se kaq ditë më parë (kjo kufizim nuk zbatohet për komentin e fundit në temë).',

	'UserCanDeleteAccount'		=> 'Lejo përdoruesit të fshijnë llogaritë e tyre',

	// Security settings
	'SecuritySettingsInfo'		=> 'Parametrat përgjegjës për sigurinë e përgjithshme të platformës, kufizimet e sigurisë dhe nënsistemet shtesë të sigurisë.',
	'SecuritySettingsUpdated'	=> 'Cilësimet e sigurisë u përditësuan',

	'AllowRegistration'			=> 'Regjistroheni online:',
	'AllowRegistrationInfo'		=> 'Hapni regjistrimin e përdoruesve. Çaktivizimi i këtij opsioni do të parandalojë regjistrimin e lirë, megjithatë administratori i faqes do të mund të regjistrojë përdoruesit.',
	'ApproveNewUser'			=> 'Mirato përdoruesit e rinj:',
	'ApproveNewUserInfo'		=> 'Lejon administratorët të miratojnë përdoruesit pas regjistrimit. Vetëm përdoruesit e miratuar do të lejohen të hyjnë në faqe.',
	'PersistentCookies'			=> 'Cookies të përjetshme:',
	'PersistentCookiesInfo'		=> 'Lejo cookies të përjetshme.',
	'DisableWikiName'			=> 'Çaktivizoni WikiName:',
	'DisableWikiNameInfo'		=> 'Çaktivizoni përdorimin e detyrueshëm të WikiName për përdoruesit. Lejon regjistrimin e përdoruesve me nicknames tradicionale në vend të emrave të detyrueshëm në format CamelCase (p.sh. EmërMbiemër).',
	'UsernameLength'			=> 'Gjatësia e emrit të përdoruesit:',
	'UsernameLengthInfo'		=> 'Numri minimal dhe maksimal i karaktereve në emrat e përdoruesve.',

	'EmailSection'				=> 'Email',
	'AllowEmailReuse'			=> 'Lejo përdorimin e përsëritur të adresës së email-it:',
	'AllowEmailReuseInfo'		=> 'Përdorues të ndryshëm mund të regjistrohen me të njëjtën adresë email-i.',
	'EmailConfirmation'			=> 'Kërkoni konfirmimin e email-it:',
	'EmailConfirmationInfo'		=> 'Kërkon që përdoruesi të verifikojë adresën e tij të email-it para se të hyjë.',
	'AllowedEmailDomains'		=> 'Domenët e lejuar të email-it:',
	'AllowedEmailDomainsInfo'	=> 'Domenë email-i të ndarë me presje, p.sh. <code>example.com, local.lan</code> etj. Nëse nuk përcaktohen, lejohen të gjitha domenët e email-it.',
	'ForbiddenEmailDomains'		=> 'Domenët e ndaluar të email-it:',
	'ForbiddenEmailDomainsInfo'	=> 'Domenë email-i të ndaluar të ndarë me presje, p.sh. <code>example.com, local.lan</code> etj. Bën efekt vetëm nëse lista e domenëve të lejuara është bosh.',

	'CaptchaSection'			=> 'CAPTCHA',
	'EnableCaptcha'				=> 'Aktivizoni captcha:',
	'EnableCaptchaInfo'			=> 'Nëse aktivizohet, captcha do të shfaqet në rastet e mëposhtme, ose nëse arrihet një prag sigurie.',
	'CaptchaComment'			=> 'Komentar i ri:',
	'CaptchaCommentInfo'		=> 'Si mbrojtje kundrejt spam-it, përdoruesit e paregjistruar duhet të plotësojnë captcha para se komenti të publikohet.',
	'CaptchaPage'				=> 'Faqe e re:',
	'CaptchaPageInfo'			=> 'Si mbrojtje kundrejt spam-it, përdoruesit e paregjistruar duhet të plotësojnë captcha para se të krijohet një faqe e re.',
	'CaptchaEdit'				=> 'Redaktim faqeje:',
	'CaptchaEditInfo'			=> 'Si mbrojtje kundrejt spam-it, përdoruesit e paregjistruar duhet të plotësojnë captcha para se të redaktojnë faqet.',
	'CaptchaRegistration'		=> 'Regjistrimi:',
	'CaptchaRegistrationInfo'	=> 'Si mbrojtje kundrejt spam-it, përdoruesit e paregjistruar duhet të plotësojnë captcha para se të regjistrohen.',

	'TlsSection'				=> 'Cilësimet e TLS',
	'TlsConnection'				=> 'Lidhja TLS:',
	'TlsConnectionInfo'			=> 'Përdorni lidhje të siguruar me TLS. <span class="cite">Aktivizoni certifikatën e kërkuar TLS të instaluar mbi server, përndryshe do të humbni aksesin në panelin e administrimit!</span><br>Ndikon gjithashtu nëse caktohet Cookie Secure Flag: Flagu <code>secure</code> përcakton nëse cookies duhet të dërgohen vetëm mbi lidhje të sigurta.',
	'TlsImplicit'				=> 'TLS i detyrueshëm:',
	'TlsImplicitInfo'			=> 'Forcimi i rilidhjes së klientit nga HTTP në HTTPS. Me opsionin e çaktivizuar, klienti mund të shfletojë faqen përmes një kanali HTTP të hapur.',

	'HttpSecurityHeaders'		=> 'Kryetitujtë e sigurisë HTTP',
	'EnableSecurityHeaders'		=> 'Aktivizoni kryetitujtë e sigurisë:',
	'EnableSecurityHeadersinfo'	=> 'Caktoni kryetitujtë e sigurisë (frame busting, mbrojtje nga clickjacking/XSS/CSRF). <br>CSP mund të shkaktojë probleme në disa situata (p.sh. gjatë zhvillimit), ose kur përdorni shtojça që mbështesin burime të hostuara jashtë, si imazhe ose skripta. <br>Çaktivizimi i Content Security Policy është një rrezik sigurie!',
	'Csp'						=> 'Politika e sigurisë së përmbajtjes (CSP):',
	'CspInfo'					=> 'Caktimi i CSP kërkon vendosjen e politikave që dëshironi të zbatoni, pastaj konfigurimin e tyre dhe përdorimin e Content-Security-Policy për të vendosur politikën tuaj.',
	'PolicyModes'	=> [
		'0'		=> 'çaktivizuar',
		'1'		=> 'strikt',
		'2'		=> 'i personalizuar',
	],
	'PermissionsPolicy'			=> 'Politika e lejeve:',
	'PermissionsPolicyInfo'		=> 'Kryetitulli HTTP Permissions-Policy ofron një mekanizëm për të aktivizuar ose çaktivizuar shprehimisht funksione të ndryshme të fuqishme të shfletuesit.',
	'ReferrerPolicy'			=> 'Politika e referuesit:',
	'ReferrerPolicyInfo'		=> 'Kryetitulli HTTP Referrer-Policy përcaklon cilën informacion referuesi, i dërguar në kryetitullin Referer, duhet të përfshihet në përgjigjet.',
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

	'UserPasswordSection'		=> 'Ruajtja e fjalëkalimeve të përdoruesve',
	'PwdMinChars'				=> 'Gjatësia minimale e fjalëkalimit:',
	'PwdMinCharsInfo'			=> 'Fjalëkalimet më të gjata janë patjetër më të sigurta se ato më të shkurtra (p.sh. nga 12 në 16 karaktere).<br>Rekomandohet përdorimi i frazave fjalëkalimi në vend të fjalëkalimeve.',
	'AdminPwdMinChars'			=> 'Gjatësia minimale e fjalëkalimit të administratorit:',
	'AdminPwdMinCharsInfo'		=> 'Fjalëkalimet më të gjata janë patjetër më të sigurta se ato më të shkurtra (p.sh. nga 15 në 20 karaktere).<br>Rekomandohet përdorimi i frazave fjalëkalimi në vend të fjalëkalimeve.',
	'PwdCharComplexity'			=> 'Kompleksiteti i kërkuar i fjalëkalimit:',
	'PwdCharClasses'	=> [
		'0'		=> 'nuk testohet',
		'1'		=> 'shkronja të çdo lloji + numra',
		'2'		=> 'shkronja të mëdha dhe të vogla + numra',
		'3'		=> 'shkronja të mëdha dhe të vogla + numra + karaktere',
	],
	'PwdUnlikeLogin'			=> 'Komplikim shtesë:',
	'PwdUnlikes'	=> [
		'0'		=> 'nuk testohet',
		'1'		=> 'fjalëkalimi nuk është identik me hyrjen',
		'2'		=> 'fjalëkalimi nuk përmban emrin e përdoruesit',
	],

	'LoginSection'				=> 'Hyrja',
	'MaxLoginAttempts'			=> 'Numri maksimal i përpjekjeve të hyrjes për emër përdoruesi:',
	'MaxLoginAttemptsInfo'		=> 'Numri i përpjekjeve të hyrjes të lejuara për një llogari para se të aktivizohet detyra kundër bot-eve. Vendosni 0 për të penguar aktivizimin e detyrës kundër bot-eve për llogaritë e ndryshme të përdoruesve.',
	'IpLoginLimitMax'			=> 'Numri maksimal i përpjekjeve të hyrjes për adresë IP:',
	'IpLoginLimitMaxInfo'		=> 'Prag i përpjekjeve të hyrjes të lejuara nga një adresë IP para se të aktivizohet një detyrë kundër bot-eve. Vendosni 0 për të penguar aktivizimin e detyrës kundër bot-eve nga adresat IP.',

	'FormsSection'				=> 'Formularët',
	'FormTokenTime'				=> 'Koha maksimale për të dërguar formularët:',
	'FormTokenTimeInfo'			=> 'Koha që një përdorues ka për të dërguar një formular (në sekonde).<br> Vini re se një formular mund të bëhet i pavlefshëm nëse skad sesioni, pavarësisht këtij caktimi.',

	'SessionLength'				=> 'Skadimi i cookie-t së sesionit:',
	'SessionLengthInfo'			=> 'Kohëzgjatja e cookie-t së sesionit të përdoruesit sipas parazgjedhjes (në ditë).',
	'CommentDelay'				=> 'Mbrojtje kundër përfloodit për komentet:',
	'CommentDelayInfo'			=> 'Koha minimale midis publikimit të komenteve të reja të përdoruesve (në sekonde).',
	'IntercomDelay'				=> 'Mbrojtje kundër përfloodit për komunikimet personale:',
	'IntercomDelayInfo'			=> 'Koha minimale midis dërgimit të mesazheve private (në sekonde).',
	'RegistrationDelay'			=> 'Prag kohor për regjistrimin:',
	'RegistrationDelayInfo'		=> 'Pragu minimal kohor për plotësimin e formularit të regjistrimit për të dalluar robotët nga njerëzit (në sekonde).',

	// Formatter settings
	'FormatterSettingsInfo'		=> 'Grupi i parametrave përgjegjës për rregullimin e mirë të faqes. Mos i ndryshoni përveçse nëse jeni i sigurt për veprimet e tyre.',
	'FormatterSettingsUpdated'	=> 'Cilësimet e formatimit u përditësuan',

	'TextHandlerSection'		=> 'Trajtori i tekstit:',
	'Typografica'				=> 'Korrigjuesi tipografik:',
	'TypograficaInfo'			=> 'Çaktivizimi i këtij opsioni do të shpejtojë proceset e shtimit të komenteve dhe ruajtjes së faqeve.',
	'Paragrafica'				=> 'Shënimet Paragrafica:',
	'ParagraficaInfo'			=> 'Ngjashme me opsionin e mëparshëm, por do të çojë në çaktivizimin e përmbajtjes së vetmeautomatike të papërdorshme (<code>{{toc}}</code>).',
	'AllowRawhtml'				=> 'Mbështetja globale e HTML:',
	'AllowRawhtmlInfo'			=> 'Ky opsion mund të jetë i pasigurt për një faqe të hapur.',
	'SafeHtml'					=> 'Filtrimi i HTML:',
	'SafeHtmlInfo'				=> 'Parandalon ruajtjen e objekteve të rrezikshme HTML. Fikja e filtrit në një faqe të hapur me mbështetje HTML është <span class="underline">jashtëzakonisht</span> e padëshirueshme!',

	'WackoFormatterSection'		=> 'Formatuesi i tekstit Wiki (Wacko Formatter)',
	'X11colors'					=> 'Përdorimi i ngjyrave X11:',
	'X11colorsInfo'				=> 'Zgjeron ngjyrat e disponueshme për <code>??(color) background??</code> dhe <code>!!(color) text!!</code>Çaktivizimi i këtij opsioni shpejton proceset e shtimit të komenteve dhe ruajtjes së faqeve.',
	'WikiLinks'					=> 'Çaktivizoni lidhjet wiki:',
	'WikiLinksInfo'				=> 'Çaktivizon lidhjen për <code>CamelCaseWords</code>: Fjalët tuaja CamelCase nuk do të lidhen më drejtpërdrejt me një faqe të re. Kjo është e dobishme kur punoni me hapësira të ndryshme namespacing/cluster. Si parazgjedhje është i çaktivizuar.',
	'BracketsLinks'				=> 'Çaktivizoni lidhjet me kllapa:',
	'BracketsLinksInfo'			=> 'Çaktivizon sintaksën <code>[[link]]</code> dhe <code>((link))</code>.',
	'Formatters'				=> 'Çaktivizoni formatuesit:',
	'FormattersInfo'			=> 'Çaktivizon sintaksën <code>%%code%%</code>, e përdorur për theksuesit.',
	'LegacyInlineCode'			=> 'Analizoni kodin në vijë',
	'LegacyInlineCodeInfo'		=> 'Analizoni markimin wiki brenda <code>##code##</code> (<span class="cite">i vjetëruar, do të hiqet</span>)',

	'DateFormatsSection'		=> 'Formatet e datave',
	'DateFormat'				=> 'Formati i datës:',
	'DateFormatInfo'			=> '(ditë, muaj, vit)',
	'TimeFormat'				=> 'Formati i kohës:',
	'TimeFormatInfo'			=> '(orë, minutë)',
	'TimeFormatSeconds'			=> 'Formati i kohës së saktë:',
	'TimeFormatSecondsInfo'		=> '(orë, minuta, sekonda)',
	'NameDateMacro'				=> 'Formati i makros <code>::@::</code>:',
	'NameDateMacroInfo'			=> '(emër, kohë), p.sh. <code>UserName (17.11.2016 16:48)</code>',
	'Timezone'					=> 'Zona kohore:',
	'TimezoneInfo'				=> 'Zona kohore që përdoret për shfaqjen e kohëve për përdoruesit që nuk janë kyçur (vizitorët). Përdoruesit e kyçur mund ta ndryshojnë zonën kohore në cilësimet e tyre të përdoruesit.',
	'AmericanDate'				=> 'Data amerikane:',
	'AmericanDateInfo'			=> 'Përdor formatin amerikan të datës si parazgjedhje për anglishten.',

	'Canonical'					=> 'Përdorni URL-të plotësisht kanonike:',
	'CanonicalInfo'				=> 'Të gjitha lidhjet krijohen si URL absolute në formën %1. Duhen përparësuar URL-të relative ndaj rrënjës së serverit në formën %2.',
	'LinkTarget'				=> 'Ku hapen lidhjet e jashtme:',
	'LinkTargetInfo'			=> 'Hap çdo lidhje të jashtme në një dritare të re të shfletuesit. Shton <code>target="_blank"</code> te sintaksa e lidhjes.',
	'Noreferrer'				=> 'noreferrer:',
	'NoreferrerInfo'			=> 'Kërkon që shfletuesi të mos dërgojë një kryetitull HTTP referer nëse përdoruesi ndjek hiperlidhjen. Shton <code>rel="noreferrer"</code> te sintaksa e lidhjes.',
	'Nofollow'					=> 'nofollow:',
	'NofollowInfo'				=> 'I thotë motorëve të kërkimit se hiperlidhjet nuk duhet të ndikojnë renditjen e faqes së synimit në indeksin e motorit të kërkimit. Shton <code>rel="nofollow"</code> te sintaksa e lidhjes.',
	'UrlsUnderscores'			=> 'Formoni adresat (URL) me vija të nënvendosura:',
	'UrlsUnderscoresInfo'		=> 'Për shembull, %1 bëhet %2 me këtë opsion.',
	'ShowSpaces'				=> 'Shfaqni hapësirat në WikiName:',
	'ShowSpacesInfo'			=> 'Shfaqni hapësirat në WikiName, p.sh. <code>MyName</code> shfaqet si <code>My Name</code> me këtë opsion.',
	'NumerateLinks'				=> 'Numëroni lidhjet në pamjen e printimit:',
	'NumerateLinksInfo'			=> 'Numëron dhe liston të gjitha lidhjet në fund të pamjes së printimit me këtë opsion.',
	'YouareHereText'			=> 'Çaktivizoni dhe shfaqni lidhjet që referojnë vetveten:',
	'YouareHereTextInfo'		=> 'Shfaq lidhjet ndaj të njëjtës faqe, duke përdorur <code>&lt;b&gt;####&lt;/b&gt;</code>. Të gjitha lidhjet ndaj vetes humbasin formatimin e lidhjes, por shfaqen si tekst i trashë.',

	// Pages settings
	'PagesSettingsInfo'			=> 'Këtu mund të vendosni ose ndryshoni faqet bazë të sistemit që përdoren në Wiki. Ju lutemi sigurohuni që të mos harxoni të krijoni ose ndryshoni faqet përkatëse në Wiki sipas cilësimeve tuaja këtu.',
	'PagesSettingsUpdated'		=> 'Faqet bazë të cilësimeve u përditësuan',

	'ListCount'					=> 'Numri i artikujve për listë:',
	'ListCountInfo'				=> 'Numri i artikujve që shfaqen në çdo listë për vizitorët, ose si vlerë parazgjedhje për përdoruesit e rinj.',

	'ForumSection'				=> 'Opsionet e forumit',
	'ForumCluster'				=> 'Klasteri i forumit:',
	'ForumClusterInfo'			=> 'Klasteri rrënjë për seksionin e forumit (veprimi %1).',
	'ForumTopics'				=> 'Numri i temave për faqe:',
	'ForumTopicsInfo'			=> 'Numri i temave që shfaqen në çdo faqe të listës në seksionet e forumit (veprimi %1).',
	'CommentsCount'				=> 'Numri i komenteve për faqe:',
	'CommentsCountInfo'			=> 'Numri i komenteve që shfaqen në listën e komenteve të çdo faqeje. Kjo zbatohet për të gjitha komentet e faqes, jo vetëm ato të postuara në forum.',

	'NewsSection'				=> 'Seksioni i lajmeve',
	'NewsCluster'				=> 'Klasteri i lajmeve:',
	'NewsClusterInfo'			=> 'Klasteri rrënjë për seksionin e lajmeve (veprimi %1).',
	'NewsStructure'				=> 'Struktura e klasterit të lajmeve:',
	'NewsStructureInfo'			=> 'Ruan artikujt opsionalisht në nënklasterë sipas vitit/muajit ose javës (p.sh. <code>[cluster]/[year]/[month]</code>).',

	'LicenseSection'			=> 'Licenca',
	'DefaultLicense'			=> 'Licenca e parazgjedhur:',
	'DefaultLicenseInfo'		=> 'Nën çfarë licenceje mund të lëshohet përmbajtja juaj.',
	'EnableLicense'				=> 'Aktivizoni licencën:',
	'EnableLicenseInfo'			=> 'Aktivizoni për të shfaqur informacionin e licencës.',
	'LicensePerPage'			=> 'Licenca për faqe:',
	'LicensePerPageInfo'		=> 'Lejo licencën për faqe, të cilën pronari i faqes mund ta zgjedhë përmes vetive të faqes.',

	'ServicePagesSection'		=> 'Faqet e shërbimit',
	'RootPage'					=> 'Faqja kryesore:',
	'RootPageInfo'				=> 'Etiketa e faqes suaj kryesore, hapet automatikisht kur një përdorues viziton faqen tuaj.',

	'PrivacyPage'				=> 'Politika e privatësisë:',
	'PrivacyPageInfo'			=> 'Faqja me politikën e privatësisë të faqes.',

	'TermsPage'					=> 'Politikat dhe rregullat:',
	'TermsPageInfo'				=> 'Faqja me rregullat e faqes.',

	'SearchPage'				=> 'Kërkimi:',
	'SearchPageInfo'			=> 'Faqja me formularin e kërkimit (veprimi %1).',
	'RegistrationPage'			=> 'Regjistrimi:',
	'RegistrationPageInfo'		=> 'Faqja për regjistrimin e përdoruesve të rinj (veprimi %1).',
	'LoginPage'					=> 'Hyrja e përdoruesit:',
	'LoginPageInfo'				=> 'Faqja e hyrjes në faqe (veprimi %1).',
	'SettingsPage'				=> 'Cilësimet e përdoruesit:',
	'SettingsPageInfo'			=> 'Faqja për personalizimin e profilit të përdoruesit (veprimi %1).',
	'PasswordPage'				=> 'Ndryshimi i fjalëkalimit:',
	'PasswordPageInfo'			=> 'Faqja me një formular për të ndryshuar / kërkuar fjalëkalimin e përdoruesit (veprimi %1).',
	'UsersPage'					=> 'Lista e përdoruesve:',
	'UsersPageInfo'				=> 'Faqja me listën e përdoruesve të regjistruar (veprimi %1).',
	'CategoryPage'				=> 'Kategoria:',
	'CategoryPageInfo'			=> 'Faqja me listën e faqeve të kategorizuara (veprimi %1).',
	'GroupsPage'				=> 'Grupet:',
	'GroupsPageInfo'			=> 'Faqja me listën e grupeve pune (veprimi %1).',
	'WhatsNewPage'				=> 'Çfarë ka të re:',
	'WhatsNewPageInfo'			=> 'Faqja me listën e të gjitha faqeve të reja, të fshira ose të ndryshuara, bashkëngjitjeve të reja dhe komenteve. (veprimi %1).',
	'ChangesPage'				=> 'Ndryshimet e fundit:',
	'ChangesPageInfo'			=> 'Faqja me listën e faqeve të ndryshuara së fundmi (veprimi %1).',
	'CommentsPage'				=> 'Komentet e fundit:',
	'CommentsPageInfo'			=> 'Faqja me listën e komenteve të fundit në faqe (veprimi %1).',
	'RemovalsPage'				=> 'Faqet e fshira:',
	'RemovalsPageInfo'			=> 'Faqja me listën e faqeve të fshira së fundmi (veprimi %1).',
	'WantedPage'				=> 'Faqet e dëshirueshme:',
	'WantedPageInfo'			=> 'Faqja me listën e faqeve që mungojnë dhe janë të referuara (veprimi %1).',
	'OrphanedPage'				=> 'Faqet eJetëruara:',
	'OrphanedPageInfo'			=> 'Faqja me listën e faqeve ekzistuese që nuk lidhen me asnjë faqe tjetër (veprimi %1).',
	'SandboxPage'				=> 'Zona e stërvitjes:',
	'SandboxPageInfo'			=> 'Faqja ku përdoruesit mund të stërviten me aftësitë e tyre të markimit wiki.',
	'HelpPage'					=> 'Ndihma:',
	'HelpPageInfo'				=> 'Seksioni i dokumentacionit për përdorimin e veglave të faqes.',
	'IndexPage'					=> 'Indeksi:',
	'IndexPageInfo'				=> 'Faqja me listën e të gjitha faqeve (veprimi %1).',
	'RandomPage'				=> 'E rastësishme:',
	'RandomPageInfo'			=> 'Ngarkon një faqe të rastësishme (veprimi %1).',


	// Notification settings
	'NotificationSettingsInfo'	=> 'Parametrat për njoftimet e platformës.',
	'NotificationSettingsUpdated'	=> 'Cilësimet e njoftimeve u përditësuan',

	'EmailNotification'			=> 'Njoftim me email:',
	'EmailNotificationInfo'		=> 'Lejo njoftimet me email. Caktoni Aktivizuar për të aktivizuar njoftimet me email, Çaktivizuar për t\'i çaktivizuar. Shënim se çaktivizimi i njoftimeve me email nuk ka efekt mbi email-et gjeneruar si pjesë e procesit të regjistrimit të përdoruesit.',
	'Autosubscribe'				=> 'Abonimi automatik:',
	'AutosubscribeInfo'			=> 'Njoftoni automatikisht pronarin e faqes për ndryshimet.',

	'NotificationSection'		=> 'Cilësimet e parazgjedhura të njoftimeve të përdoruesit',
	'NotifyPageEdit'			=> 'Njoftoni për redaktimin e faqes:',
	'NotifyPageEditInfo'		=> 'Në pritje - Dërgoni njoftim me email vetëm për ndryshimin e parë derisa përdoruesi të vizitojë përsëri faqen.',
	'NotifyMinorEdit'			=> 'Njoftoni për ndryshimin e vogël:',
	'NotifyMinorEditInfo'		=> 'Dërgon njoftime edhe për ndryshimet e vogla.',
	'NotifyNewComment'			=> 'Njoftoni për komentin e ri:',
	'NotifyNewCommentInfo'		=> 'Në pritje - Dërgoni njoftim me email vetëm për komentin e parë derisa përdoruesi të vizitojë përsëri faqen.',

	'NotifyUserAccount'			=> 'Njoftoni për llogarinë e re të përdoruesit:',
	'NotifyUserAccountInfo'		=> 'Administratori do të njoftohet kur një përdorues i ri është krijuar duke përdorur formularin e regjistrimit.',
	'NotifyUpload'				=> 'Njoftoni për ngarkimin e skedarit:',
	'NotifyUploadInfo'			=> 'Moderatorët do të njoftohen kur një skedar është ngarkuar.',

	'PersonalMessagesSection'	=> 'Mesazhet personale',
	'AllowIntercomDefault'		=> 'Lejo mesazhet personale:',
	'AllowIntercomDefaultInfo'	=> 'Aktivizimi i këtij opsioni lejon përdoruesit e tjerë të dërgojnë mesazhe personale te adresa e email-it të marrësit pa e zbuluar adresën.',
	'AllowMassemailDefault'		=> 'Lejo email-in masiv:',
	'AllowMassemailDefaultInfo'	=> 'Dërgojuni mesazhe vetëm atyre përdoruesve që kanë lejuar administratorët t\'i kontaktojnë me email.',

	// Resync settings
	'Synchronize'				=> 'Sinkronizo',
	'UserStatsSynched'			=> 'Statistikat e përdoruesve u sinkronizuan.',
	'PageStatsSynched'			=> 'Statistikat e faqeve u sinkronizuan.',
	'FeedsUpdated'				=> 'Burimet e lajmeve RSS u përditësuan.',
	'SiteMapCreated'			=> 'Versioni i ri i hartës së faqes u krijua me sukses.',
	'ParseNextBatch'			=> 'Analizoni grupin tjetër të faqeve:',
	'WikiLinksRestored'			=> 'Lidhjet wiki u rikthyën.',

	'LogUserStatsSynched'		=> 'Statistikat e përdoruesve u sinkronizuan',
	'LogPageStatsSynched'		=> 'Statistikat e faqeve u sinkronizuan',
	'LogFeedsUpdated'			=> 'Burimet e lajmeve RSS u sinkronizuan',
	'LogPageBodySynched'		=> 'Trupi i faqes dhe lidhjet u analizuan përsëri',

	'UserStats'					=> 'Statistikat e përdoruesve',
	'UserStatsInfo'				=> 'Statistikat e përdoruesve (numri i komenteve, faqeve të zotëruara, versioneve dhe skedarëve) mund të ndryshojnë në disa situacione nga të dhënat reale. <br>Ky veprim lejon përditësimin e statistikave për t\'i përshtatur të dhënave reale të përmbajtura në bazën e të dhënave.',
	'PageStats'					=> 'Statistikat e faqeve',
	'PageStatsInfo'				=> 'Statistikat e faqeve (numri i komenteve, skedarëve dhe versioneve) mund të ndryshojnë në disa situacione nga të dhënat reale. <br>Ky veprim lejon përditësimin e statistikave për t\'i përshtatur të dhënave reale të përmbajtura në bazën e të dhënave.',

	'AttachmentsInfo'			=> 'Përditësoni hash-in e skedarit për të gjitha bashkëngjitjet në bazën e të dhënave.',
	'AttachmentsSynched'		=> 'U rillogarit hash-i i të gjitha bashkëngjitjeve të skedarëve',
	'LogAttachmentsSynched'		=> 'U rillogarit hash-i i të gjitha bashkëngjitjeve të skedarëve',

	'Feeds'						=> 'Burimet e lajmeve',
	'FeedsInfo'					=> 'Në rastin e redaktimit të drejtpërdrejt të faqeve në bazën e të dhënave, përmbajtja e burimeve RSS mund të mos pasqyrojë ndryshimet e bëra. <br>Ky funksion sinkronizon kanalet RSS me gjendjen aktuale të bazës së të dhënave.',
	'XmlSiteMap'				=> 'Hartë faqesh XML',
	'XmlSiteMapInfo'			=> 'Ky funksion sinkronizon hartën XML me gjendjen aktuale të bazës së të dhënave.',
	'XmlSiteMapPeriod'			=> 'Periudha %1 ditë. E shkruar për herë të fundit %2.',
	'XmlSiteMapView'			=> 'Shfaq hartën e faqeve në një dritare të re.',

	'ReparseBody'				=> 'Analizoni përsëri të gjitha faqet',
	'ReparseBodyInfo'			=> 'Zbraz <code>body_r</code> në tabelën e faqeve, që çdo faqe të renderizohet përsëri në shikimin tjetër të faqes. Kjo mund të jetë e dobishme nëse keni modifikuar formatuesin ose keni ndryshuar domenin e wiki-t tuaj.',
	'PreparsedBodyPurged'		=> 'Fusha <code>body_r</code> në tabelën e faqeve u zbraz.',

	'WikiLinksResync'			=> 'Lidhjet wiki',
	'WikiLinksResyncInfo'		=> 'Bën renderim të ri të të gjitha lidhjeve brenda faqes dhe rikthen përmbajtjen e tabelave <code>page_link</code> dhe <code>file_link</code> në rast dëmtimi ose zhvendosjeje (kjo mund të marrë kohë të konsiderueshme).',
	'RecompilePage'				=> 'Rikompilimi i të gjitha faqeve (shumë i shtrenjtë)',
	'ResyncOptions'				=> 'Opsione shtesë',
	'RecompilePageLimit'		=> 'Numri i faqeve për t\'u analizuar njëherësh.',

	// Email settings
	'EmaiSettingsInfo'			=> 'Ky informacion përdoret kur motori dërgon email-e përdoruesve tuaj. Ju lutemi sigurohuni që adresa e email-it që përcaktoni është e vlefshme, sepse çdo email i kthyer ose i pazbatueshëm ka gjasa t\'i dërgohet asaj adrese. Nëse ofruesi juaj i hostimit nuk ofron një shërbim të brendshëm email-i (të bazuar në PHP), mund t\'i dërgoni mesazhet drejtpërdrejt duke përdorur SMTP. Kjo kërkon adresën e një serveri të përshtatshëm (pyetni ofruesin tuaj nëse është e nevojshme). Nëse serveri kërkon autentikim (dhe vetëm nëse e kërkon), shkruani emrin e përdoruesit, fjalëkalimin dhe metodën e autentikimit të nevojshme.',

	'EmailSettingsUpdated'		=> 'Cilësimet e email-it u përditësuan',

	'EmailFunctionName'			=> 'Emri i funksionit të email-it:',
	'EmailFunctionNameInfo'		=> 'Funksioni i email-it i përdorur për dërgimin e postave përmes PHP.',
	'UseSmtpInfo'				=> 'Zgjidhni <code>SMTP</code> nëse dëshironi ose duhet të dërgoni email përmes një serveri të emërtuar në vend të funksionit lokal të postës.',

	'EnableEmail'				=> 'Aktivizoni email-et:',
	'EnableEmailInfo'			=> 'Aktivizoni dërgimin e email-eve.',

	'EmailIdentitySettings'		=> 'Identitetet e email-it të faqes',
	'FromEmailName'				=> 'Emri i dërguesit:',
	'FromEmailNameInfo'			=> 'Emri i dërguesit që përdoret për kryetitullin <code>From:</code> të të gjitha njoftimeve me email të dërguara nga faqja.',
	'EmailSubjectPrefix'		=> 'Prefiksi i subjektit:',
	'EmailSubjectPrefixInfo'	=> 'Prefiks alternativ i subjektit të email-it, p.sh. <code>[Prefiks] Subjekt</code>. Nëse nuk përcaktohet, prefiksi i parazgjedhur është Emri i faqes: %1.',

	'NoReplyEmail'				=> 'Adresa pa përgjigje:',
	'NoReplyEmailInfo'			=> 'Kjo adresë, p.sh. <code>noreply@example.com</code>, do të shfaqet në fushën e adresës <code>From:</code> të të gjitha njoftimeve me email të dërguara nga faqja.',
	'AdminEmail'				=> 'Email-i i pronarit të faqes:',
	'AdminEmailInfo'			=> 'Kjo adresë përdoret për qëllime administrative, si njoftimi i përdoruesve të rinj.',
	'AbuseEmail'				=> 'Email-i i shërbimit për abuzime:',
	'AbuseEmailInfo'			=> 'Adresa për kërkesa për çështje urgjente: regjistrim me email të huaj etj. Mund të jetë e njëjta si email-i i pronarit të faqes.',

	'SendTestEmail'				=> 'Dërgoni një email test',
	'SendTestEmailInfo'			=> 'Kjo do të dërgojë një email test te adresa e përcaktuar në llogarinë tuaj.',
	'TestEmailSubject'			=> 'Wiki juaj është konfiguruar saktësisht për të dërguar email-e',
	'TestEmailBody'				=> 'Nëse morët këtë email, wiki juaj është konfiguruar saktësisht për të dërguar email-e.',
	'TestEmailMessage'			=> 'Email-i test është dërguar.<br>Nëse nuk e merrni, ju lutemi kontrolloni cilësimet tuaja të konfigurimit të email-it.',

	'SmtpSettings'				=> 'Cilësimet e SMTP',
	'SmtpAutoTls'				=> 'TLS oportun:',
	'SmtpAutoTlsInfo'			=> 'Aktivizon automatikisht enkriptimin, nëse vëren se serveri reklamon enkriptim TLS (pasi të lidheni me serverin), edhe nëse nuk e keni caktuar modalitetin e lidhjes për <code>SMTPSecure</code>.',
	'SmtpConnectionMode'		=> 'Mënyra e lidhjes për SMTP:',
	'SmtpConnectionModeInfo'	=> 'Përdoret vetëm nëse kërkohet emër përdoruesi/fjalëkalim. Pyetni ofruesin tuaj nëse nuk jeni i sigurt se cilën metodë të përdorni.',
	'SmtpPassword'				=> 'Fjalëkalimi i SMTP:',
	'SmtpPasswordInfo'			=> 'Vendosni fjalëkalim vetëm nëse serveri juaj SMTP e kërkon.<br><em><strong>Kujdes:</strong> Ky fjalëkalim do të ruhet si tekst i hapur në bazën e të dhënave, i dukshëm për këdo që mund të hyjë në bazën tuaj të dhënave ose që mund të shohë këtë faqe cilësimesh.</em>',
	'SmtpPort'					=> 'Porta e serverit SMTP:',
	'SmtpPortInfo'				=> 'Ndryshoni këtë vetëm nëse e dini se serveri juaj SMTP është në një portë tjetër. <br>(parazgjedhja: <code>tls</code> në portën 587 (ose mundësisht 25) dhe <code>ssl</code> në portën 465).',
	'SmtpServer'				=> 'Adresa e serverit SMTP:',
	'SmtpServerInfo'			=> 'Vini re se duhet të siguroni protokolli që përdor serveri juaj. Nëse përdorni SSL, ky duhet të jetë <code>ssl://mail.example.com</code>.',
	'SmtpUsername'				=> 'Emri i përdoruesit SMTP:',
	'SmtpUsernameInfo'			=> 'Vendosni emër përdoruesi vetëm nëse serveri juaj SMTP e kërkon.',

	// Upload settings
	'UploadSettingsInfo'		=> 'Këtu mund ta konfiguroni cilësimet kryesore për bashkëngjitjet dhe kategoritë e veçanta të lidhura me to.',
	'UploadSettingsUpdated'		=> 'Cilësimet e ngarkimit u përditësuan',

	'FileUploadsSection'		=> 'Ngarkimi i skedarëve',
	'RegisteredUsers'			=> 'përdorues të regjistruar',
	'RightToUpload'				=> 'Lejet për ngarkimin e skedarëve:',
	'RightToUploadInfo'			=> '<code>admins</code> do të thotë se vetëm përdoruesit që i përkasin grupit admins mund të ngarkojnë skedarë. <code>1</code> do të thotë se ngarkimi është i hapur për përdoruesit e regjistruar. <code>0</code> do të thotë se ngarkimi është i çaktivizuar.',
	'UploadMaxFilesize'			=> 'Madhësia maksimale e skedarit:',
	'UploadMaxFilesizeInfo'		=> 'Madhësia maksimale e secilit skedar. Nëse kjo vlerë është 0, madhësia maksimale e ngarkueshme kufizohet vetëm nga konfigurimi juaj i PHP.',
	'UploadQuota'				=> 'Kota totale e bashkëngjitjeve:',
	'UploadQuotaInfo'			=> 'Hapësira maksimale e diskut e disponueshme për bashkëngjitjet për të gjithë wiki-n, me <code>0</code> që do të thotë i pakufizuar. %1 u përdor.',
	'UploadQuotaUser'			=> 'Kota e ruajtjes për përdorues:',
	'UploadQuotaUserInfo'		=> 'Kufizimi i kotës së ruajtjes që mund të ngarkohet nga një përdorues, me <code>0</code> që do të thotë i pakufizuar.',

	'FileTypes'					=> 'Llojet e skedarëve',
	'UploadOnlyImages'			=> 'Lejo vetëm ngarkimin e imazheve:',
	'UploadOnlyImagesInfo'		=> 'Lejo ngarkimin vetëm të skedarëve të imazheve në faqe.',
	'AllowedUploadExts'			=> 'Llojet e lejuara të skedarëve:',
	'AllowedUploadExtsInfo'		=> 'Shtesat e lejuara për ngarkimin e skedarëve, të ndara me presje (p.sh. <code>png, ogg, mp4</code>); përndryse, lejohen të gjitha shtesat e skedarëve.<br>Ju duhet të kufizoni shtesat e lejuara të skedarëve në minimumin e nevojshëm për funksionimin e duhur të faqes suaj.',
	'CheckMimetype'				=> 'Kontrolloni tipin MIME:',
	'CheckMimetypeInfo'			=> 'Disa shfletues mund të manipulohen për të supozuar një tip mimetype të gabuar për skedarët e ngarkuar. Ky opsion siguron se skedarë të tillë refuzohen.',
	'SvgSanitizer'				=> 'Pastruesi i SVG:',
	'SvgSanitizerInfo'			=> 'Aktivizon pastrimin e skedarëve SVG për të penguar ngarkimin e dobësive SVG/XML.',
	'TranslitFileName'			=> 'Transliteroni emrat e skedarëve:',
	'TranslitFileNameInfo'		=> 'Nëse është e zbatueshme dhe nuk ka nevojë për karaktere Unicode, rekomandohet shumë të pranohen vetëm karaktere alfanumerike në emrat e skedarëve.',
	'TranslitCaseFolding'		=> 'Konvertoni emrat e skedarëve në shkronja të vogla:',
	'TranslitCaseFoldingInfo'	=> 'Ky opsion është efektiv vetëm me transliterimin aktiv.',

	'Thumbnails'				=> 'Miniatyrat',
	'CreateThumbnail'			=> 'Krijoni miniaturë:',
	'CreateThumbnailInfo'		=> 'Krijoni një miniaturë në të gjitha situatat e mundshme.',
	'ImageQuality'				=> 'Cilësimi i cilësisë së imazhit:',
	'ImageQualityInfo'			=> 'Cilësia kur përmpësohet një miniaturë. Cilësimet e parazgjedhura që zgjedhin vlera për çdo kodek dhe prodhojnë një rezultat të ngjashëm perceptual.',
	'MaxImageArea'				=> 'Sipërfaqja maksimale e imazhit:',
	'MaxImageAreaInfo'			=> 'Numri maksimal i pikselëve që mund të ketë një imazh burimor. Kjo vendos një kufi për përdorimin e memories në anën e dekompresimit të përmpësësit të imazhit.<br><code>-1</code> do të thotë se nuk do të kontrollojë madhësinë e imazhit para se të provojë ta përmpësojë. <code>0</code> do të thotë se vlera do të përcaktohet automatikisht.',
	'MaxThumbWidth'				=> 'Gjerësia maksimale e miniaturës në pikselë:',
	'MaxThumbWidthInfo'			=> 'Një miniaturë e gjeneruar nuk do të kalojë gjerësinë e caktuar këtu.',
	'MinThumbFilesize'			=> 'Madhësia minimale e skedarit të miniaturës:',
	'MinThumbFilesizeInfo'		=> 'Mos krijoni miniaturë për imazhet më të vogla se kjo.',
	'MaxImageWidth'				=> 'Kufiri i madhësisë së imazhit në faqe:',
	'MaxImageWidthInfo'			=> 'Gjerësia maksimale që mund të ketë një imazh në faqe, përndryse gjenerohet një miniaturë e përmpësuar.',

	// Deleted module
	'DeletedObjectsInfo'		=> "Lista e faqeve, versioneve dhe skedarëve të fshira.\n									Hiqni ose riktheni faqet, versionet ose skedarët nga baza e të dhënave duke klikuar lidhjen <em>Hiq</em>\n									or <em>Rikthe</em> në rreshtin përkatës. (Kujdes, nuk kërkohet konfirmim për fshirje!)",

	// Filter module
	'FilterSettingsInfo'		=> 'Fjalët që do të censurohen automatikisht në Wiki-n tuaj.',
	'FilterSettingsUpdated'		=> 'Cilësimet e filtrit të spam-it u përditësuan',

	'WordCensoringSection'		=> 'Censurimi i fjalëve',
	'SPAMFilter'				=> 'Filtri i spam-it:',
	'SPAMFilterInfo'			=> 'Aktivizimi i filtrit të spam-it',
	'WordList'					=> 'Lista e fjalëve:',
	'WordListInfo'				=> 'Fjalë ose frazë <code>fragment</code> për t\'u bllokuar (një në çdo rresht)',

	// Log module
	'LogFilterTip'				=> 'Filtroni ngjarjet sipas kritereve:',
	'LogAdvancedFilter'			=> 'Filtër i avancuar',
	'LogLevel'					=> 'Niveli',
	'LogLevelFilters'	=> [
		'1'		=> 'jo më i vogël se',
		'2'		=> 'jo më i lartë se',
		'3'		=> 'baraz',
	],
	'LogDate'					=> 'Data',
	'LogEvent'					=> 'Ngjarja',
	'LogUsername'				=> 'Emri i përdoruesit',
	'LogLevels'	=> [
		'1'		=> 'kritik',
		'2'		=> 'më i lartë',
		'3'		=> 'i lartë',
		'4'		=> 'mesatar',
		'5'		=> 'i ulët',
		'6'		=> 'më i ulët',
		'7'		=> 'korrigjim',
	],

	'LogCollapse'        => 'palos',
	'LogExpand'          => 'zgjer',
	'LogType'              => 'Tipi',
	'LogSearch'            => 'Kërko',
	'LogSearchPlaceholder' => 'kërko mesazhe...',
	'LogUserId'            => 'ID-ja e përdoruesit',
	'LogExactMatch'        => 'përputhje e saktë',
	'LogFrom'              => 'Nga',
	'LogTo'                => 'Deri',
	'LogSupportKey'        => 'Çelësi i mbështetjes',
	'LogContext'           => 'Konteksti',
	'LogTarget'            => 'Objektivi',
	'LogUserAgent'         => 'Agjenti i përdoruesit',
	'LogReferer'           => 'Referer',
	'LogTotal'             => 'Totali',
	'LogFilteredBy'        => 'Filtruar sipas',
	'LogClearFilter'       => 'Pastro filtrin',
	'LogActions'           => 'Veprimet',
	'LogDelete'            => 'Fshij',
	'LogDeleteConfirm'     => 'Të fshihet ky regjistrim?',
	'LogDeleteSelected'    => 'Fshij të zgjedhurat',
	'LogBulkAction'        => '— veprim masiv —',
	'LogApply'             => 'Zbato',
	'LogExportCSV'         => 'Eksporto CSV',
	'LogExportJSON'        => 'Eksporto JSON',
	'LogPurged'            => 'Tabela e regjistrit u zbraz.',
	'LogPurgedFiltered'     => '%1 regjistrime u fshinë nga filtri.',
	'LogDeleted'           => 'Regjistrimi u fshi.',
	'LogDeletedBulk'        => '%1 regjistrime u fshinë.',
	'LogPurgeSection'      => 'Veprime shkatërruese',
	'LogPurgeWarning'      => 'Ka %1 regjistrime që përputhen me pamjen aktuale. Përdorni me kujdes.',
	'LogPurgeConfirm'      => 'Kuptoj se kjo do të fshijë përherënisht regjistrimet e logut',
	'LogPurgeFiltered'     => 'Pastro regjistrimet që përputhen me filtrin',
	'LogPurgeFilteredConfirm' => 'Të fshihen të gjitha regjistrimet që përputhen me filtrin aktual? Kjo nuk mund të kundërshtohet.',
	'LogPurgeAll'          => 'Pastro GJITHË regjistrin',
	'LogPurgeAllConfirm'   => 'Të fshihen TË GJITHA regjistrimet në bazën e të dhënave? Kjo nuk mund të kundërshtohet.',
	'LogFindRelated'       => 'Gjeni regjistrimet e lidhura',
	'LogNoMatch'           => 'Asnjë regjistrim nuk përputhet me filtrin aktual.',

	'LogMarkAll'                => 'Shënoni të gjitha rreshtat në këtë faqe',
	'LogMarkNone'               => 'Hiqni shenjën nga të gjitha rreshtat',
	'LogSelectRow'              => 'Zgjidhni rreshtin',

	// Massemail module
	'MassemailInfo'				=> 'Këtu mund të dërgoni një mesazh me email ose (1) të gjithë përdoruesve tuaj ose (2) të gjithë përdoruesve të një grupi të caktuar që kanë aktivizuar marrjen e email-eve masive. Një email do të dërgohet te adresa administrative e email-it të dhënë, me një kopje të fshehur (BCC) të dërguar të gjithë marrësve. Caktimi i parazgjedhur është të përfshihen maksimumi 20 marrës në një email të tillë. Nëse ka më shumë se 20 marrës, do të dërgohen email-e shtesë. Nëse po dërgoni email një grupi të madh njerëzish, ju lutemi keni durim pas dorëzimit dhe mos e ndërtoni faqen në gjysmë rrugës. Është normale që një email masiv të zgjasë shumë. Do të njoftoheni kur skripti të ketë përfunduar.',
	'LogMassemail'				=> 'Email masiv u dërgua %1 te grupi / përdoruesi ',
	'MassemailSend'				=> 'Dërgo email masiv',

	'NoEmailMessage'			=> 'Ju duhet të shkruani një mesazh.',
	'NoEmailSubject'			=> 'Ju duhet të përcaktoni një subjekt për mesazhin tuaj.',
	'NoEmailRecipient'			=> 'Ju duhet të përcaktoni të paktën një përdorues ose një grup përdoruesh.',

	'MassemailSection'			=> 'Email masiv',
	'MessageSubject'			=> 'Subjekti:',
	'MessageSubjectInfo'		=> '',
	'YourMessage'				=> 'Mesazhi juaj:',
	'YourMessageInfo'			=> 'Ju lutemi kini parasysh se mund të shkruani vetëm tekst të thjeshtë. Të gjitha shënimet do të hiqen para dërgimit.',

	'NoUser'					=> 'Asnjë përdorues',
	'NoUserGroup'				=> 'Asnjë grup përdoruesh',

	'SendToGroup'				=> 'Dërgo te grupi:',
	'SendToUser'				=> 'Dërgo te përdoruesi:',
	'SendToUserInfo'			=> 'Vetëm përdoruesit që lejojnë administratorët t\'i kontaktojnë me email do të marrin email-e masive. Ky opsion disponiblet në cilësimet e tyre të përdoruesit nën Njoftimet.',

	// System message module
	'SystemMessageInfo'			=> '',
	'SysMsgUpdated'				=> 'Mesazhi i sistemit u përditësua',

	'SysMsgSection'				=> 'Mesazhi i sistemit',
	'SysMsg'					=> 'Mesazhi i sistemit:',
	'SysMsgInfo'				=> 'Teksti juaj këtu',

	'SysMsgType'				=> 'Tipi:',
	'SysMsgTypeInfo'			=> 'Tipi i mesazhit (CSS).',
	'SysMsgAudience'			=> 'Audienca:',
	'SysMsgAudienceInfo'		=> 'Audienca të cilit i shfaqet mesazhi i sistemit.',
	'EnableSysMsg'				=> 'Aktivizoni mesazhin e sistemit:',
	'EnableSysMsgInfo'			=> 'Shfaq mesazhin e sistemit.',

	// User approval module
	'ApproveNotExists'			=> 'Ju lutemi zgjidhni të paktën një përdorues me butonin Cakto.',

	'LogUserApproved'			=> 'Përdoruesi ##%1## u miratua',
	'LogUserBlocked'			=> 'Përdoruesi ##%1## u bllokua',
	'LogUserDeleted'			=> 'Përdoruesi ##%1## u hoq nga baza e të dhënave',
	'LogUserCreated'			=> 'U krijua një përdorues i ri ##%1##',
	'LogUserUpdated'			=> 'U përditësua përdoruesi ##%1##',
	'LogUserPasswordReset'		=> 'Fjalëkalimi i përdoruesit ##%1## u rivendos me sukses',

	'UserApproveInfo'			=> 'Mirato përdoruesit e rinj përpara se të mund të hyjnë në faqe.',
	'Approve'					=> 'Mirato',
	'Deny'						=> 'Ridpto',
	'Pending'					=> 'Në pritje',
	'Approved'					=> 'Miratuar',
	'Denied'					=> 'Ridoptuar',

	// DB Backup module
	'BackupStructure'			=> 'Struktura',
	'BackupData'				=> 'Të dhënat',
	'BackupFolder'				=> 'Dosja',
	'BackupTable'				=> 'Tabela',
	'BackupCluster'				=> 'Klasteri:',
	'BackupFiles'				=> 'Skedarët',
	'BackupNote'				=> 'Shënim:',
	'BackupSettings'			=> 'Përcaktoni skemën e dëshiruar të kopjes rezerve.<br>Klasteri rrënjë nuk prek kopjen rezerve të skedarëve globale dhe të skedarëve të cache-it (nëse zgjedhet, ata ruhen gjithmonë të plotë).<br><br><strong>Kujdes</strong>: Për të shmangur humbjen e informacionit nga baza e të dhënave kur përcaktohet klasteri rrënjë, tabelat e kësaj kopje rezerve nuk do të restrukturohen, njësoj si kur bëhet kopje rezerve vetëm e strukturës së tabelave pa ruajtur të dhënat. Për një konvertim të plotë të tabelave në formatin e kopjes rezerve, duhet të bëni <em>kopjen rezerve të plotë të bazës së të dhënave (struktura dhe të dhënat) pa caktuar klasterin</em>.',
	'BackupCompleted'			=> 'Kopje rezerve dhe arshivim u përfunduan.<br>Skedarët e paketës së kopjes rezerve u ruajtën në nëndirektorin %1.<br>Për ta shkarkuar, përdorni FTP (ruani strukturën e direktorit dhe emrat e skedarëve kur kopjoni).<br> Për të rikuperuar një kopje rezerve ose për të hequr një paketë, shkoni te <a href="%2">Rikthe bazën e të dhënave</a>.',
	'LogSavedBackup'			=> 'U ruajt kopja rezerve e bazës së të dhënave ##%1##',
	'Backup'					=> 'Kopje rezerve',
	'CantReadFile'				=> 'S\'lexohet skedari %1.',

	// DB Restore module
	'RestoreInfo'				=> 'Ju mund të riktheni cilindo pakete të kopjeve rezerve të gjetura, ose t\'i hiqni ato nga serveri.',
	'ConfirmDbRestore'			=> 'Dëshironi të riktheni kopjen rezerve %1?',
	'ConfirmDbRestoreInfo'		=> 'Ju lutemi prisni, kjo mund të marrë pak kohë.',
	'RestoreWrongVersion'		=> 'Version i gabuar i WackoWiki!',
	'DirectoryNotExecutable'	=> 'Direktoria %1 nuk është e ekzekutueshme.',
	'BackupDelete'				=> 'Jeni të sigurt që dëshironi të hiqni kopjen rezerve %1?',
	'BackupDeleteInfo'			=> '',
	'RestoreOptions'			=> 'Opsione shtesë rikthimi:',
	'RestoreOptionsInfo'		=> '* Përpara rikthimit të <strong>kopjes rezerve të klasterit</strong>, tabelat e synuara nuk hiqen (për të penguar humbjen e informacionit nga klasterët që nuk janë ruajtur). Prandaj, gjatë procesit të rikuperimit do të ndodhin regjistrime të dyfishta. Në modalitetin normal, të gjitha ato zëvendësohen me regjistrimet nga kopja rezerve (duke përdorur SQL <code>REPLACE</code>), por nëse ky kuti është i kontrolluar, të gjitha duplikatat kapërtohen (vlerat aktuale të regjistrive mbahen), dhe vetëm regjistrimet me çelësa të rinj shtohen në tabelë (SQL <code>INSERT IGNORE</code>).<br><strong>Shënim</strong>: Kur rikthehet kopja rezerve e plotë e faqes, ky opsion nuk ka vlerë.<br><br>** Nëse kopja rezerve përmban skedarët e përdoruesve (globalë dhe ata për faqe, skedarët e cache-it etj.), në modalitetin normal ata zëvendësojnë skedarët ekzistues me emra të njëjtë dhe vendosen në të njëjtin direktori kur rikthehen. Ky opsion ju lejon të ruani kopjet aktuale të skedarëve dhe të riktheni nga kopja rezerve vetëm skedarët e rinj (që mungojnë në server).',
	'IgnoreDuplicatedKeysNr'	=> 'Shpërfillni çështjet e duplikuara të tabelës (mos i zëvendësoni)',
	'IgnoreSameFiles'			=> 'Shpërfillni skedarët e njëjtë (mos i mbishkruaj)',
	'NoBackupsAvailable'		=> 'Nuk ka kopje rezerve të disponueshme.',
	'BackupEntireSite'			=> 'E gjithë faqja',
	'BackupRestored'			=> 'Kopja rezerve u rikthy, një raport përmbledhës është bashkëngjitur më poshtë. Për ta fshirë këtë paketë backup, klikoni',
	'BackupRemoved'				=> 'Kopja rezerve e zgjedhur u hoq me sukses.',
	'LogRemovedBackup'			=> 'U hoq kopja rezerve e bazës së të dhënave ##%1##',

	'DbEngineInvalid'			=> 'Motor i pavlefshëm i bazës së të dhënave, pritej %1',
	'RestoreStarted'			=> 'Rikthimi u nisi',
	'RestoreParameters'			=> 'Duke përdorur parametrat',
	'IgnoreDuplicatedKeys'		=> 'Shpërfillni çështjet e duplikuara',
	'IgnoreDuplicatedFiles'		=> 'Shpërfillni skedarët e duplikuar',
	'SavedCluster'				=> 'Klasteri u ruajt',
	'DataProtection'			=> 'Mbrojtja e të dhënave - %1 u omitua',
	'AssumeDropTable'			=> 'Supozoni %1',
	'RestoreSQLiteDatabase'		=> 'Rikthimi i bazës së të dhënave SQLite',
	'SQLiteDatabaseRestored'	=> 'Baza e të dhënave u rikthy me sukses nga:',
	'RestoreTableStructure'		=> 'Rikthimi i strukturës së tabelës',
	'RunSqlQueries'				=> 'Kryeni udhëzimet SQL:',
	'CompletedSqlQueries'		=> 'Përfunduar. Udhëzimet e përpunuara:',
	'NoTableStructure'			=> 'Struktura e tabelave nuk u ruajt - kaloni',
	'RestoreRecords'			=> 'Riktheni përmbajtjen e tabelave',
	'ProcessTablesDump'			=> 'Vetëm shkarko dhe përpuno hedhjet e tabelave',
	'Instruction'				=> 'Udhëzim',
	'RestoredRecords'			=> 'regjistrime:',
	'RecordsRestoreDone'		=> 'Përfunduar. Regjistrimet totale:',
	'SkippedRecords'			=> 'Të dhënat nuk u ruajtën - kaloni',
	'RestoringFiles'			=> 'Rikthimi i skedarëve',
	'DecompressAndStore'		=> 'Dekompresoni dhe ruajni përmbajtjen e drejtoriive',
	'HomonymicFiles'			=> 'skedarë homonimë',
	'RestoreSkip'				=> 'kaloni',
	'RestoreReplace'			=> 'zëvendësoni',
	'RestoreFile'				=> 'Skedari:',
	'RestoredFiles'				=> 'rikthy:',
	'SkippedFiles'				=> 'u kaluan:',
	'FileRestoreDone'			=> 'Përfunduar. Skedarët totale:',
	'FilesAll'					=> 'të gjitha:',
	'SkipFiles'					=> 'Skedarët nuk ruhen - kaloni',
	'RestoreDone'				=> 'RIKTHIMI U PËRPLUA',

	'BackupCreationDate'		=> 'Data e krijimit',
	'BackupPackageContents'		=> 'Përmbajtja e paketës',
	'BackupRestore'				=> 'Rikthe',
	'BackupRemove'				=> 'Hiq',
	'RestoreYes'				=> 'Po',
	'RestoreNo'					=> 'Jo',
	'LogDbRestored'				=> 'Kopja rezerve ##%1## e bazës së të dhënave u rikthy.',

	'BackupArchived'			=> 'Kopja rezerve %1 u arshivua.',
	'BackupArchiveExists'		=> 'Arshivi i kopjes rezerve %1 ekziston tashmë.',
	'LogBackupArchived'			=> 'Kopja rezerve ##%1## u arshivua.',

	// User module
	'UsersInfo'					=> 'Këtu mund të ndryshoni informacionin e përdoruesve tuaj dhe disa opsione specifike.',

	'UsersAdded'				=> 'Përdoruesi u shtua',
	'UsersDeleteInfo'			=> 'Fshij përdoruesin:',
	'EditButton'				=> 'Ndrysho',
	'UsersAddNew'				=> 'Shto përdorues të ri',
	'UsersDelete'				=> 'Jeni të sigurt që dëshironi të hiqni përdoruesin %1?',
	'UsersDeleted'				=> 'Përdoruesi %1 u fshi nga baza e të dhënave.',
	'UsersRename'				=> 'Riemëroni përdoruesin %1 në',
	'UsersRenameInfo'			=> '* Shënim: Ndryshimi do të ndikojë të gjitha faqet që i caktohen atij përdoruesi.',
	'UsersUpdated'				=> 'Përdoruesi u përditësua me sukses.',

	'UserIP'					=> 'IP',
	'UserSignuptime'			=> 'Koha e regjistrimit',
	'UserActions'				=> 'Veprimet',
	'NoMatchingUser'			=> 'Asnjë përdorues nuk plotëson kriteret',

	'UserAccountNotify'			=> 'Njoftoni përdoruesin',
	'UserNotifySignup'			=> 'informoni përdoruesin për llogarinë e re',
	'UserVerifyEmail'			=> 'caktoni token-in e konfirmimit të email-it dhe shtoni lidhje për verifikimin e email-it',
	'UserReVerifyEmail'			=> 'Ridërgoni token-in e konfirmimit të email-it',

	// Groups module
	'GroupsInfo'				=> 'Nga ky panel mund t\'i administroni të gjitha grupet tuaja të përdoruesve. Mund të fshini, krijoni dhe ndryshoni grupet ekzistuese. Përveç kësaj, mund të zgjidhni udhëheqësit e grupeve, të ndryshoni gjendjen e grupit të hapur/të fshehur/të mbyllur dhe të caktoni emrin dhe përshkrimin e grupit.',

	'LogMembersUpdated'			=> 'U përditësuan anëtarët e grupit të përdoruesve',
	'LogMemberAdded'			=> 'U shtua anëtari ##%1## në grupin ##%2##',
	'LogMemberRemoved'			=> 'U hoq anëtari ##%1## nga grupi ##%2##',
	'LogGroupCreated'			=> 'U krijua një grup i ri ##%1##',
	'LogGroupRenamed'			=> 'Grupi ##%1## u riemërua në ##%2##',
	'LogGroupRemoved'			=> 'U hoq grupi ##%1##',

	'GroupsMembersFor'			=> 'Anëtarët për grupin',
	'GroupsDescription'			=> 'Përshkrimi',
	'GroupsModerator'			=> 'Moderatori',
	'GroupsOpen'				=> 'Hap',
	'GroupsActive'				=> 'Aktiv',
	'GroupsTip'					=> 'Klikoni për të edituar grupin',
	'GroupsUpdated'				=> 'Grupet u përditësuan',
	'GroupsAlreadyExists'		=> 'Ky grup ekziston tashmë.',
	'GroupsAdded'				=> 'Grupi u shtua me sukses.',
	'GroupsRenamed'				=> 'Grupi u riemërua me sukses.',
	'GroupsDeleted'				=> 'Grupi %1 dhe të gjitha faqet e lidhura me të u fshinë nga baza e të dhënave.',
	'GroupsAdd'					=> 'Shtoni një grup të ri',
	'GroupsRename'				=> 'Riemërtoni grupin %1 në',
	'GroupsRenameInfo'			=> '* Shënim: Ndryshimi do të prekë të gjitha faqet që i caktohen atij grupi.',
	'GroupsDelete'				=> 'Jeni të sigurt që doni ta hiqni grupin %1?',
	'GroupsDeleteInfo'			=> '* Shënim: Ndryshimi do të prekë të gjithë anëtarët që i caktohen atij grupi.',
	'GroupsIsSystem'			=> 'Grupi %1 i përket sistemit dhe nuk mund të hiqet.',
	'GroupsStoreButton'			=> 'Ruaj grupet',
	'GroupsEditInfo'			=> 'Për të edituar listën e grupeve zgjidhni butonin radial.',

	'GroupAddMember'			=> 'Shto anëtar',
	'GroupRemoveMember'			=> 'Hiq anëtarin',
	'GroupAddNew'				=> 'Shto grup',
	'GroupEdit'					=> 'Ndrysho grupin',
	'GroupDelete'				=> 'Hiq grupin',

	'MembersAddNew'				=> 'Shto anëtar të ri',
	'MembersAdded'				=> 'Anëtari i ri u shtua në grup me sukses.',
	'MembersRemove'				=> 'Jeni të sigurt që doni ta hiqni anëtarin %1?',
	'MembersRemoved'			=> 'Anëtari u hoq nga grupi.',

	// Statistics module
	'DbStatSection'				=> 'Statistikat e bazës së të dhënave',
	'DbTable'					=> 'Tabelë',
	'DbRecords'					=> 'Regjistra',
	'DbSize'					=> 'Madhësia',
	'DbIndex'					=> 'Indeksi',
	'DbTotal'					=> 'Gjithsej',

	'FileStatSection'			=> 'Statistikat e sistemit të skedarëve',
	'FileFolder'				=> 'Dosje',
	'FileFiles'					=> 'Skedarë',
	'FileSize'					=> 'Madhësia',
	'FileTotal'					=> 'Gjithsej',

	// Sysinfo module
	'SysInfo'					=> 'Informacioni i versionit:',
	'SysParameter'				=> 'Parametri',
	'SysValues'					=> 'Vlerët',

	'WackoVersion'				=> 'WackoWiki',
	'LastWackoUpdate'			=> 'Përditësimi i fundit',
	'ServerOS'					=> 'OS',
	'ServerName'				=> 'Emri i serverit',
	'WebServer'					=> 'Serveri web',
	'HttpProtocol'				=> 'Protokolli HTTP',
	'DbVersion'					=> 'Baza e të dhënave',
	'SqlModesGlobal'			=> 'Mënyrat SQL globale',
	'SqlModesSession'			=> 'Mënyrat SQL të sesionit',
	'IcuVersion'				=> 'ICU',
	'PhpVersion'				=> 'PHP',
	'MemoryLimit'				=> 'Memoria',
	'UploadFilesizeMax'			=> 'Madhësia maksimale e skedarit të ngarkuar',
	'PostMaxSize'				=> 'Madhësia maksimale e POST',
	'MaxExecutionTime'			=> 'Koha maksimale e ekzekutimit',
	'SessionPath'				=> 'Rruga e sesionit',
	'PhpDefaultCharset'			=> 'Seti i shkronjave parazgjedhës i PHP',
	'GZipCompression'			=> 'Kompresimi GZip',
	'PhpExtensions'				=> 'Zgjerimet e PHP',
	'ApacheModules'				=> 'Modulet e Apache',

	// DB repair module
	'DbRepairSection'			=> 'Riparoni bazën e të dhënave',
	'DbRepair'					=> 'Riparoni bazën e të dhënave',
	'DbRepairInfo'				=> 'Ky skript mund të kërkojë automatikisht disa probleme të zakonshme të bazës së të dhënave dhe t\'i riparojë. Riparimi mund të zgjasë pak, ndaj ju lutemi keni durim.',

	'DbOptimizeRepairSection'	=> 'Riparoni dhe optimizoni bazën e të dhënave',
	'DbOptimizeRepair'			=> 'Riparoni dhe optimizoni bazën e të dhënave',
	'DbOptimizeRepairInfo'		=> 'Ky skript mund të përpiqet gjithashtu të optimizojë bazën e të dhënave. Kjo përmirëson performancën në disa situata. Riparimi dhe optimizimi i bazës së të dhënave mund të zgjasë gjatë dhe baza e të dhënave do të bllokohet gjatë optimizimit.',

	'TableOk'					=> 'Tabela %1 është në gjendje të mirë.',
	'TableNotOk'				=> 'Tabela %1 nuk është në gjendje të mirë. Ajo raporton gabimin e mëposhtëm: %2. Ky skript do të përpiqet ta riparojë këtë tabelë&hellip;',
	'TableRepaired'				=> 'Tabela %1 u riparua me sukses.',
	'TableRepairFailed'			=> 'Riparimi i tabelës %1 dështoi. <br>Gabim: %2',
	'TableAlreadyOptimized'		=> 'Tabela %1 është e optimizuar tashmë.',
	'TableOptimized'			=> 'Tabela %1 u optimizua me sukses.',
	'TableOptimizeFailed'		=> 'Optimizimi i tabelës %1 dështoi. <br>Gabim: %2',
	'TableNotRepaired'			=> 'Disa probleme të bazës së të dhënave nuk mundën të riparoheshin.',
	'RepairsComplete'			=> 'Riparimet përfunduan',

	// Inconsistencies module
	'InconsistenciesInfo'		=> 'Shfaqni dhe rregulloni pasaktësitë, fshini ose caktoni regjistrat e boshërënta te një përdorues / vlerë të re.',
	'Inconsistencies'			=> 'Pasaktësitë',
	'CheckDatabase'				=> 'Baza e të dhënave',
	'CheckDatabaseInfo'			=> 'Kontrollon pasaktësitë e regjistrave në bazën e të dhënave.',
	'CheckFiles'				=> 'Skedarët',
	'CheckFilesInfo'			=> 'Kontrollon skedarët e braktisur, skedarët pa asnjë referencë të mbetur në tabelën e skedarëve.',
	'Records'					=> 'Regjistrat',
	'InconsistenciesNone'		=> 'Nuk u gjetën pasaktësi në të dhënat.',
	'InconsistenciesDone'		=> 'Pasaktësitë në të dhënat u zgjidhën.',
	'InconsistenciesRemoved'	=> 'U hoqën pasaktësitë',
	'Check'						=> 'Kontrollo',
	'Solve'						=> 'Zgjidh',

	// Bad Behaviour module
	'BbInfo'					=> 'Zbulon dhe bllokon qasjet e padëshirueshme në web, duke i mohuar qasjen spambotëve të automatizuar.<br>Për më shumë informacion, ju lutemi vizitoni faqenë kryesore %1.',
	'BbEnable'					=> 'Aktivizoni Bad Behaviour:',
	'BbEnableInfo'				=> 'Të gjitha cilësimet e tjera mund të ndryshohen në dosjen e konfigurimit %1.',
	'BbStats'					=> 'Bad Behaviour ka bllokuar %1 përpjekje qasjeje në 7 ditët e fundit.',

	'BbSummary'					=> 'Përmbledhje',
	'BbLog'						=> 'Regjistri',
	'BbSettings'				=> 'Cilësimet',
	'BbWhitelist'				=> 'Lista e lejuar',

	// --> Log
	'BbHits'					=> 'Përplasje',
	'BbRecordsFiltered'			=> 'Duke shfaqur %1 nga %2 regjistra të filtruar sipas',
	'BbStatus'					=> 'Gjendja',
	'BbBlocked'					=> 'E bllokuar',
	'BbPermitted'				=> 'E lejuar',
	'BbIp'						=> 'IP',
	'BbGetPost'					=> 'GET/POST',
	'BbUri'						=> 'URI',
	'BbRecordsAll'				=> 'Duke shfaqur të gjitha %1 regjistra',
	'BbShow'					=> 'Shfaq',
	'BbIpDateStatus'			=> 'IP/Data/Gjendja',
	'BbHeaders'					=> 'Kryetitujt',
	'BbEntity'					=> 'Entiteti',

	'BbSearchPlaceholder'        => 'Kërkoni UA, URI, IP, host, support_key, status…',
	'BbFilterAnyCategory'        => 'Çdo kategori',
	'BbFilterAnyMethod'          => 'Çdo metodë',
	'BbFilterAnyStatus'          => 'Çdo gjendje',
	'BbFilterBlockedOnly'        => 'Vetëm të bllokuara',
	'BbFilterPermittedOnly'      => 'Vetëm të lejuara',
	'BbFilterApply'              => 'Zbato',
	'BbFilterClear'              => 'Pastro filtrat',
	'BbChipSearch'               => 'Kërkim',
	'BbChipCategory'             => 'Kategoria',
	'BbChipMethod'               => 'Metoda',
	'BbChipStatus'               => 'Gjendja',
	'BbChipRemove'               => 'Hiqni këtë filtr',
	'BbFilterByCategory'         => 'Filtroni sipas kësaj kategorie',
	'BbSearchBySupportKey'       => 'Kërkoni për këtë çelës mbështetës',

	// === Check flag (operator-marked records, exempt from autodelete) ===
	'BbFilterAnyCheck'         => 'Çdo gjendje kontrolli',
	'BbFilterCheckedOnly'      => 'Vetëm të kontrolluara',
	'BbFilterUncheckedOnly'    => 'Vetëm të pakontrolluara',
	'BbChipCheck'              => 'Gjendja e kontrollit',
	'BbChecked'                => 'kontrolluar',
	'BbUnchecked'              => 'pakontrolluar',
	'BbActionCheck'            => 'kontrollo',
	'BbActionUncheck'          => 'hiq kontrollin',
	'BbRowChecked'             => 'Regjistri i logut u shënon si i kontrolluar',
	'BbRowUnchecked'           => 'Shenja e kontrollit u hoq nga regjistri i logut',
	'BbRowCheckedHint'         => 'Ky regjistër është i kontrolluar — përjashtohet nga pastrimi automatik',
	'BbRowUncheckedHint'       => 'Shënoni këtë regjistër që të ruhet gjatë pastrimit automatik',
	'BbBulkCheckSelected'      => 'Shënoni si të kontrolluara',
	'BbBulkUncheckSelected'    => 'Hiqni shenjën e kontrollit',
	'BbBulkChecked'            => 'U shënuan %1 rreshta si të kontrolluara',
	'BbBulkUnchecked'          => 'U hoq shenja e kontrollit nga %1 rreshta',

	// --> Whitelist
	'BbOptionsSaved'			=> 'Opsionet u ruajtuan.',
	'BbWhitelistHint'			=> 'Lejimi i papërshtatshëm në listën e lejuar JU BËN TË EKSPOZOHENI te spam-i ose e bën Bad Behaviour të mos funksionojë fare! MOS I LEJONI NË LISTËN E LEJUAR përveçse nëse jeni 100% I SIGURT se duhet.',
	'BbIpAddress'				=> 'Adresa IP',
	'BbIpAddressInfo'			=> 'Adresat IP ose intervalet e adresave në formatin CIDR për t\'u lejuar (një në rresht)',
	'BbUrl'						=> 'URL',
	'BbUrlInfo'					=> 'Fragmentet e URL që fillojnë me / pas emrit të hostit të faqes tuaj web (një në rresht)',
	'BbUserAgent'				=> 'User-Agent',
	'BbUserAgentInfo'			=> 'Vargjet e User-Agent për t\'u lejuar (një në rresht)',

	// --> Settings
	'BbSettingsUpdated'			=> 'Cilësimet e Bad Behaviour u përditësuan',
	'BbLogRequest'				=> 'Regjistrimi i kërkesës HTTP',
	'BbLogVerbose'				=> 'I detajuar',
	'BbLogNormal'				=> 'Normal (i rekomanduar)',
	'BbLogOff'					=> 'Mos regjistro (nuk rekomandohet)',
	'BbSecurity'				=> 'Siguria',
	'BbStrict'					=> 'Kontroll i rreptë',
	'BbStrictInfo'				=> 'bllokon më shumë spam por mund të bllokojë edhe njerëz',
	'BbOffsiteForms'			=> 'Lejoni dërgimin e formularëve nga faqe të tjera web',
	'BbOffsiteFormsInfo'		=> 'kërkohet për OpenID; rrit sasitë e spam-it të marrë',
	'BbHttpbl'					=> 'http:BL',
	'BbHttpblInfo'				=> 'Për të përdorur funksionet http:BL të Bad Behaviour duhet të keni një %1',
	'BbHttpblKey'				=> 'Çelësi i qasjes http:BL',
	'BbHttpblThreat'			=> 'Niveli minimal i kërcënimit (rekomandohet 25)',
	'BbHttpblMaxage'			=> 'Mosha maksimale e të dhënave (rekomandohet 30)',
	'BbReverseProxy'			=> 'Proxy i kundërt / Balancues i ngarkesës',
	'BbReverseProxyInfo'		=> 'Nëse e përdorni Bad Behaviour pas një proxy-i të kundërt, balancuesi të ngarkesës, përshpejtuesi HTTP, cache-it e përmbajtjes ose teknologji të ngjashme, aktivizoni opsionin Proxy i kundërt.<br>Nëse keni një zinxhir prej dy ose më shumë proxy-ve të kundërt midis serverit tuaj dhe internetit publik, duhet të specifikoni <em>të gjitha</em> intervalet e adresave IP (në formatin CIDR) të të gjitha serverave tuaj proxy, balancuesve etj. Përndryshe, Bad Behaviour mund të mos jetë në gjendje të përcaktojë adresën e vërtetë IP të klientit.<br>Perkëtimisht, serveret tuaj proxy të kundërt duhet të vendosin adresën IP të klientit të internetit nga e cila morën kërkesën në një kryetitull HTTP. Nëse nuk specifikoni një kryetitull, do të përdoret %1. Shumica e serverave proxy e mbështesin tashmë X-Forwarded-For dhe atëherë do të duhej vetëm të siguroheni se është aktivizuar në serveret tuaj proxy. Disa emra të tjerë kryetitujsh në përdorim të zakonshëm përfshijnë %2 dhe %3.',
	'BbReverseProxyEnable'		=> 'Aktivizoni proxy-in e kundërt',
	'BbReverseProxyHeader'		=> 'Kryetitulli që përmban adresën IP të klientëve të internetit',
	'BbReverseProxyAddresses'	=> 'Adresat IP ose intervalet e adresave në formatin CIDR për serveret tuaj proxy (një në rresht)',

	'BbBehavioral'           => 'Analiza e sjelljes',
	'BbEnableBehavioral'     => 'Aktivizoni analizën e sjelljes (anomali të shpejtësisë, UA/IP rrotulluese)',
	'BbEnableBehavioralInfo' => 'Ndjek modelet e kërkesave për çdo sesion. Është e sigurt ta mbani aktiv.',
	'BbEnableFingerprinting' => 'Aktivizoni gjurmëzimin TLS/HTTP/2 (JA3, H2, renditja e kryetitujve)',
	'BbEnableFingerprintingInfo' => 'Bllokon vetëm gjurmëzet e njohura të këqija. Kërkon enable_fingerprinting=true. Mund të shkaktojë rezultate të gabuara në shfletuesit/proxy-të e vjetër.',
	'BbInspectJson'          => 'Inspectoni trupat e kërkesave JSON për sulme',
	'BbInspectJsonInfo'      => 'KUJDES: Prish API-të AJAX/JSON (markimi wiki dhe copëzat e kodit shkaktojnë rezultate të gabuara). Mbajeni të fikur.',
	'BbInspectMultipart'     => 'Inspectoni trupat multipart/form-data për sulme',
	'BbInspectMultipartInfo' => 'KUJDES: Prish ngarkimin e skedarëve. Mbajeni të fikur.',

	'BbEnableClientHints'      => 'Aktivizoni verifikimin e Client Hints',
	'BbEnableClientHintsInfo'  => 'Verifikoni kryetitujt Sec-CH-UA kundrejt User-Agent për të zbuluar shfletuesit e maskuar (Chrome 89+).',
	'BbEnableAgentic'          => 'Aktivizoni zbulimin e sjelljes së agjentëve',
	'BbEnableAgenticInfo'      => 'Zbuloni modelet e agjentëve AI: mendo-pastaj-merr, navigim jo-linear, targetim i saktë.',
	'BbStrictSearchEngines'    => 'Kontroll i rreptë për motorët e kërkimit',
	'BbStrictSearchEnginesInfo' => 'Zbato kontrolle më të rrepta për robotët e motorëve të kërkimit të neverifikuar (Googlebot, Bingbot, …) përpara se t\'i lejoni të kalojnë.',
	'BbEnableDynamicIp'        => 'Aktivizoni marrjen e intervaleve dinamike të IP',
	'BbEnableDynamicIpInfo'    => 'Merrni intervalet zyrtare të IP nga Google, Bing, OpenAI, Anthropic, Apple etj. (ruajtur 24 orë, rezervë e vjetëruar 7 ditë).',

	'BbAiCrawlers'           => 'Kontrolli i robotëve AI',
	'BbBlockUnverifiedAi'    => 'Bllokoni robotët AI të neverifikuar',
	'BbBlockUnverifiedAiInfo' => 'Bllokon robotët AI që dështojnë në verifikimin DNS/IP (robotë të maskuar).',
	'BbStrictAi'             => 'Mënyra e rreptë AI (bllokon edhe AI të verifikuar por të palejuar)',
	'BbStrictAiInfo'         => 'Bllokon TË GJITHA robotët AI që nuk janë në listën e lejuar, edhe nëse janë të verifikuar.',
	'BbAllowedAiCrawlers'    => 'Tokenët e robotëve AI të lejuar (një në rresht)',
	'BbAllowedAiCrawlersInfo' => 'Tokenët: GPTBot, ClaudeBot, Google-Extended, PerplexityBot, Meta-ExternalAgent, Applebot-Extended, CCBot, ia_archiver',

	'BbDnsbl'                => 'DNSBL / http:BL',
	'BbDnsblEnabled'         => 'Aktivizoni kontrollet DNSBL',
	'BbDnsblLists'           => 'Listat DNSBL (një në rresht)',
	'BbDnsblListsInfo'       => 'Parazgjedhja: zen.spamhaus.org, bl.spamcop.net',

	'BbRateLimits'           => 'Kufizimi i shpejtësisë',
	'BbRateLimitEnabled'     => 'Aktivizoni kufizimin e shpejtësisë',
	'BbRateGlobalRequests'   => 'Kërkesa globale për dritar',
	'BbRateGlobalWindow'     => 'Dritari global (sekonda)',
	'BbRatePerMinuteRequests'=> 'Kërkesa për minutë',
	'BbRatePerMinuteWindow'  => 'Dritari për minutë (sekonda)',
	'BbRatePostRequests'     => 'Kërkesa POST për dritar',
	'BbRatePostWindow'       => 'Dritari POST (sekonda)',
	'BbRateLoginRequests'    => 'Kërkesa hyrjeje për dritar',
	'BbRateLoginWindow'      => 'Dritari i hyrjes (sekonda)',

	'BbChallenge'            => 'Sistemi i sfidës',
	'BbChallengeEnabled'     => 'Aktivizoni sfidat',
	'BbChallengeProvider'    => 'Ofruesi i sfidës',
	'BbChallengeSiteKey'     => 'Çelësi i faqes',
	'BbChallengeSecretKey'   => 'Çelësi sekret',
	'BbRecaptchaMinScore'    => 'rezultati minimal reCAPTCHA v3',

	'BbPerformance'          => 'Performanca',
	'BbSkipExtensions'       => 'Zgjerimet që u kapërcehen (një në rresht)',
	'BbSkipPaths'            => 'Paraprefixet e rrugëve që u kapërcehen (një në rresht)',

	'BbGeoip'                => 'Bllokimi GeoIP / ASN',
	'BbGeoipEnabled'         => 'Aktivizoni kërkimet GeoIP',
	'BbGeoipDbPath'          => 'Rruga e bazës së të dhënave MaxMind',
	'BbBlockedCountries'     => 'Vendet e bllokuara (kodet ISO, një në rresht)',
	'BbBlockedAsns'          => 'ASN-të e bllokuara (një në rresht)',

	'BbBlockPage'                  => 'Faqja e bllokimit',
	'BbShowDetailedBlockPage'      => 'Shfaqni faqenë e detajuar të bllokimit',
	'BbShowDetailedBlockPageInfo'  => 'Shfaqni arsyen, URI-në e kërkesës dhe çelësin teknik mbështetës në faqenë e bllokimit. Rekomandohet për prodhimin.',
	'BbShowContactInfo'            => 'Shfaqni informacionin e kontaktit në faqenë e bllokimit',
	'BbShowContactInfoInfo'        => 'Shfaqni email-in e administratorit në faqenë e bllokimit (ka efekt vetëm kur faqja e detajuar e bllokimit është aktive).',
	'BbSettingsSaveFailed'         => 'Ruajtja e cilësimeve të Bad Behaviour dështoi',

	// === Basic section ===
	'BbBasicSection'      => 'Cilësimet bazike',
	'BbAdvancedSection'   => 'Cilësimet e avancuara',
	'BbAdvancedHint'      => 'Shumica e operatorëve nuk duhet t\'i ndryshojnë këto.',

	// === Basic knobs ===
	'BbPreset'            => 'Parazgjedhja e robotëve',
	'BbPresetInfo'        => 'Cilët robote të njihen. "minimal" (parazgjedhja) është më e shpejtë; "full" është më e plotë.',
	'BbStrictness'        => 'Qëndrimi i bllokimit',
	'BbStrictnessInfo'    => 'Vetëm monitorimi regjistron por nuk bllokon asgjë; normali bllokon sulmuesit e verifikuar; i rrepti bllokon me ashpërsi.',
	'BbLoggingMode'       => 'Regjistrimi',
	'BbLoggingModeInfo'   => 'Normal (i rekomanduar), i detajuar (regjistron çdo kërkesë), i fikur',
	'BbLogModeNormal'     => 'Normal',
	'BbLogModeVerbose'    => 'I detajuar',
	'BbLogModeOff'        => 'I fikur',
	'BbBehindProxy'       => 'Faqja është pas një proxy-i të kundërt ose CDN',
	'BbBehindProxyInfo'   => 'Aktivizoni nëse faqja është pas Cloudflare, AWS, GCP, Fastly etj. Duhet të shtoni intervalet e IP-ve të proxy-ve te Avancuara — pa to, adresat e vërtetë IP të klientëve nuk mund të përcaktohen.',

	// === Advanced section headers ===
	'BbAdvCore'           => 'Bazë',
	'BbAdvReverseProxy'   => 'Proxy i kundërt',
	'BbAdvAiCrawlers'     => 'Robotët AI',
	'BbAdvBotCategories'  => 'Kategoritë e robotëve',
	'BbAdvDnsVerification'=> 'Verifikimi DNS',
	'BbAdvRateLimits'     => 'Kufizimi i shpejtësisë',
	'BbAdvHeadDetection'  => 'Zbulimi i kërkesave HEAD',
	'BbAdvAssetScraping'  => 'Zbulimi i gërmimit të aseteve',
	'BbAdvDynamicIp'      => 'Intervalet dinamike të IP',
	'BbAdvOnDemandRefresh'=> 'Përditësimi i IP-ve sipas kërkesës',
	'BbAdvHttpbl'         => 'Project Honeypot http:BL',
	'BbAdvDnsbl'          => 'DNSBL',
	'BbAdvChallenge'      => 'Sfida / CAPTCHA',
	'BbAdvPerformance'    => 'Performanca',
	'BbAdvGeoip'          => 'Bllokimi GeoIP / ASN',
	'BbAdvFingerprints'   => 'Gjurmëzet TLS / HTTP/2',
	'BbAdvCustomRules'    => 'Rregullat e veçanta',
	'BbAdvBlockPage'      => 'Faqja e bllokimit',

	// === on_demand_ip_refresh cloud providers ===
	'BbCloudProviderAws'        => 'AWS',
	'BbCloudProviderCloudflare' => 'Cloudflare',
	'BbCloudProviderFastly'     => 'Fastly',
	'BbCloudProviderGcp'        => 'Google Cloud',
	'BbCloudProvidersInfo'      => 'Kufizoni përditësimin sipas kërkesës te ofruesit e veçantë. Bosh = të katërt.',

	// === Log retention ===
	'BbAdvLogRetention'              => 'Ruajtja e logut',
	'BbLogRetentionEnabled'          => 'Aktivizoni pastrimin automatik të logut',
	'BbLogRetentionEnabledInfo'      => 'Fshini periodikisht rreshtat e logut më të vjetra se dritari i ruajtjes. Rekomandohet për faqet pa qasje te cron.',
	'BbLogRetentionMaxAgeDays'       => 'Dritari i ruajtjes (ditë)',
	'BbLogRetentionMaxAgeDaysInfo'   => 'Rreshtat më të vjetra se ky prag fshihen. Parazgjedhja: 7. Vlera të zakonshme: 7, 14, 30, 90.',
	'BbLogRetentionMaxRows'          => 'Numri maksimal i rreshtave (0 = pa kufi)',
	'BbLogRetentionMaxRowsInfo'      => 'Nëse caktohet, rreshtat më të vjetra fshihen sa herë tabela e kalon këtë madhësi, pavarësisht moshës. E dobishme për faqet me shumë trafik.',
	'BbLogRetentionProbability'       => 'Emërtuesi i probabilitetit (1 në N)',
	'BbLogRetentionProbabilityInfo'   => '1 në N kërkesa kontrollon pragun e vjetërisë. Më i lartë = më e vogël ngarkesa e bazës së të dhënave. Parazgjedhja: 1000.',
	'BbLogRetentionMinInterval'      => 'Intervali minimal midis pastrimeve (sekonda)',
	'BbLogRetentionMinIntervalInfo'  => 'Kufiri minimal i frekuencës së pastrimit. Parazgjedhja: 21600 (6 orë).',
	'BbLogRetentionLockTtl'          => 'TTL-ja e kyçjes së pastrimit (sekonda)',
	'BbLogRetentionLockTtlInfo'      => 'Sa gjatë mbahet mutex-i i pastrimit. Parazgjedhja: 600 (10 min).',

	// === misc new fields ===
	'BbDnsVerificationEnabled'  => 'Aktivizoni verifikimin DNS',
	'BbDnsVerificationInfo'     => 'Verifikoni pretendimet e robotëve (p.sh. Googlebot) me kërkim të kundërt DNS. Zbulon robotët e maskuar.',
	'BbDnsTimeoutMs'            => 'Koha e skadimit e kërkimit DNS (ms)',
	'BbDnsPositiveTtl'          => 'TTL-ja e cache-it pozitiv (sekonda)',
	'BbDnsNegativeTtl'          => 'TTL-ja e cache-it negativ (sekonda)',
	'BbDnsRequireForward'       => 'Kërkoni konfirmimin e përparshëm (përputhje e rekordit PTR + A)',
	'BbDnsRequireForwardInfo'   => 'Zbulon mashtrimin e PTR por shton vonesë dhe rrezik rezultatesh të gabuara me IPv6.',

	'BbHeadRefererExemptPaths'  => 'Rrugët e përjashtuara për HEAD (një në rresht)',
	'BbHeadRefererExemptInfo'   => 'Rrugët ku HEAD pa Referer është i ligjshëm (p.sh. /api/, /wp-json/).',

	'BbAssetExtensionsLabel'    => 'Zgjerimet e aseteve për t\'u mbrojtur (një në rresht)',
	'BbAssetExtensionsInfo'     => 'Llojet e skedarëve që monitorohen për gërmim të drejtpërdrejtë pa ngarkim faqesh.',

	'BbOnDemandBotIds'          => 'ID-të e robotëve për t\'u përditësuar (bosh = të gjithë)',
	'BbOnDemandBotIdsInfo'      => 'Kufizoni përditësimin te robotë të caktuar. Lëreni bosh për të përditësuar të gjithë robotët e regjistruar.',
	'BbOnDemandProbability'     => 'Emërtuesi i probabilitetit (1 në N)',
	'BbOnDemandMinAge'          => 'Mosha minimale e cache-it (sekonda)',
	'BbOnDemandLockTtl'         => 'TTL-ja e kyçjes (sekonda)',
	'BbOnDemandCacheTtl'        => 'TTL-ja e cache-it (sekonda)',
	'BbOnDemandFeedTimeout'     => 'Koha e skadimit e marrjes së feed-it (sekonda)',

	'BbDynamicIpTtl'            => 'TTL-ja e cache-it (sekonda)',
	'BbDynamicIpFeeds'          => 'Feed-et për t\'u përditësuar (një në rresht)',

	// === Time-window selector / dashboards ===
	'BbLastSeen'             => 'E parë së fundmi',
	'BbSeverity'             => 'Rëndësia',
	'BbStatusBreakdown'      => 'Ndarja sipas gjendjes',
	'BbBotBreakdown'         => 'Ndarja sipas robotëve',
	'BbTopBlocked'           => 'IP-të më të refuzuara',
	'BbGeoSummary'           => 'Përmbledhja gjeografike',
	'BbCountry'              => 'Vendi',
	'BbAsn'                  => 'ASN',
	'BbVerifiedPct'          => '% e verifikuar',
	'BbNoData'               => 'Nuk ka të dhëna për dritarin e zgjedhur',
	'BbCategory'             => 'Kategoria',
	'BbResponseTime'         => 'Koha e përgjigjes',
	'BbDateCol'              => 'Koha / IP / Gjendja',
	'BbSelectRow'            => 'Zgjidhni rreshtin',

	// === Active-filter chips ===
	'BbChipSlow'             => 'Vetëm të ngadaltë',
	'BbChipDate'             => 'Intervali i datave',
	'BbChipResolved'         => 'Të zgjidhura',
	'BbChipStatusCode' => 'Kodi i gjendjes',
	'BbChipIp'         => 'IP',
	'BbChipUa'         => 'UA',
	'BbChipUri'        => 'URI',
	'BbChipJa3'        => 'JA3',
	'BbChipAsn'        => 'ASN',
	'BbChipCountry'    => 'Vendi',

	// === Manage view additions ===
	'BbViewHeaders'          => 'Shfaqni kryetitujt',
	'BbViewBody'             => 'Shfaqni trupin',
	'BbViewContentLabel'     => 'Përmbajtja',
	'BbViewModeFull'         => 'I plotë (shfaqet gjithmonë)',
	'BbViewModeTeaser'       => 'Përmbledhës (klikoni për t\'u zgjeruar)',
	'BbViewModeHidden'       => 'I fshehur (shfaqet sipas kërkesës)',
	'BbHide'                 => 'fshih',
	'BbChars'                => 'shenja',

	// === Custom rules ===
	'BbCustomRules'                => 'Rregullat e veçanta',
	'BbCustomRulesLabel'           => 'Rregullat e veçanta (një objekt JSON në rresht)',
	'BbCustomRulesInfo'            => 'Çdo rresht është një objekt JSON me kyçet: type (ip|ua_regex|ua_contains|asn|country|header), value, action (allow|block|challenge|log) dhe id. Shembull: {"type":"ua_regex","value":"/Googlebot/i","action":"log","id":"audit_googlebot"}',

	// === Body scan ===
	'BbBodyScanSkipFields'         => 'Fushat që hidhen nga skanimi i trupit',
	'BbBodyScanSkipFieldsInfo'     => 'Një emër fusheje në rresht. Fushat e listuara hidhen gjatë inspektimit SQL/XSS të trupit.',

	// === Advanced filters ===
	'BbAdvancedFilters'     => 'Filtrat e avancuar',
	'BbDateFrom'            => 'Nga',
	'BbDateTo'              => 'Deri',
	'BbJa3'                 => 'Hash-i JA3',
	'BbSlowOnly'            => 'Vetëm kërkesa të ngadalta (>1s)',

	// === Resolved workflow ===
	'BbResolvedActive'      => 'Vetëm aktive',
	'BbResolvedOnly'        => 'Vetëm të zgjidhura',
	'BbResolvedAll'         => 'Aktive + të zgjidhura',
	'BbResolved'            => 'i zgjidhur',
	'BbActionResolve'       => 'zgjidh',
	'BbActionUnresolve'     => 'heq zgjidhjen',
	'BbRowResolved'         => 'Regjistri i logut u shënon si i zgjidhur',
	'BbRowUnresolved'       => 'Regjistri i logut u shënon si i pazgjidhur',

	// === Bulk actions ===
	'BbBulkDeleteSelected'      => 'Fshini të zgjedhurat',
	'BbBulkWhitelistSelected'   => 'Lejoni IP-të',
	'BbBulkResolveSelected'     => 'Shënoni si të zgjidhura',
	'BbBulkUnresolveSelected'   => 'Shënoni si të pazgjidhura',
	'BbBulkHint'                => 'Shënoni fillimisht rreshtat, pastaj klikoni një veprim.',
	'BbNoItemsSelected'         => 'Nuk është zgjedhur asnjë element',
	'BbBulkDeleted'             => 'U fshinë %1 regjistra logu',
	'BbBulkWhitelisted'         => 'U shtuan %1 IP në listën e lejuar',
	'BbBulkResolved'            => 'U shënuan %1 rreshta si të zgjidhura',
	'BbBulkUnresolved'          => 'U shënuan %1 rreshta si të pazgjidhura',
	'BbMarkAll'                 => 'Shënoni të gjitha rreshtat e kësaj faqeje',
	'BbMarkNone'                => 'Hiqni shenjën nga të gjitha rreshtat',

	'BbBulkFailed'              => 'Rreshtat e zgjedhur nuk mundën të përditësoheshin. Kontrolloni bazën e të dhënave ose provoni përsëri.',
	'BbBulkWhitelistedNone'     => 'Nuk u shtuan IP të reja — të gjitha IP-të e zgjedhura ishin tashmë në listën e lejuar.',

	// === Verified badge ===
	'BbVerified'             => 'e verifikuar',
	'BbUnverified'           => 'e neverifikuar',

	// === ResultCode enum mapping (BbStatus_<code>) ===
	'BbStatus_allowed'                    => 'Kërkesa u lejua',
	'BbStatus_blocked.bot'                => 'U bllokua një robot i njohur',
	'BbStatus_blocked.ai_crawler'         => 'U bllokua një robot AI',
	'BbStatus_blocked.seo_crawler'        => 'U bllokua një robot SEO',
	'BbStatus_blocked.malicious_ua'       => 'User-Agent i dëmshëm',
	'BbStatus_blocked.attack_pattern'     => 'U zbulua payload sulmi',
	'BbStatus_blocked.dnsbl'              => 'Përputhje DNSBL',
	'BbStatus_blocked.httpbl'             => 'Përputhje http:BL',
	'BbStatus_blocked.behavioral'         => 'Anomali e sjelljes',
	'BbStatus_blocked.fingerprint'        => 'Gjurmëzë e keqe',
	'BbStatus_blocked.rate_limit'         => 'U tejkalua kufiri i shpejtësisë',
	'BbStatus_blocked.custom_rule'        => 'Përputhje me rregull të veçantë',
	'BbStatus_blocked.geoip'              => 'Bllokim GeoIP',
	'BbStatus_blocked.residential_proxy'  => 'U bllokua një proxy banor',
	'BbStatus_challenge.required'         => 'Sfida është e detyrueshme',
	'BbStatus_challenge.failed'           => 'Sfida dështoi',
	'BbStatus_error.internal'             => 'Gabim i brendshëm',
	'BbStatus_error.configuration'        => 'Gabim i konfigurimit',

	// === Time-window tabs ===
	'BbWindow24h' => '24 orët e fundit',
	'BbWindow7d'  => '7 ditët e fundit',
	'BbWindow30d' => '30 ditët e fundit',
	'BbWindowAll' => 'Gjithë koha',

	// === Preset dropdown ===
	'BbPresetMinimal'        => 'Minimal (parazgjedhja)',
	'BbPresetFull'           => 'I plotë',
	'BbPresetVerifiedOnly'   => 'Vetëm të verifikuar',
	'BbPresetNoAi'           => 'Pa-AI',
	'BbPresetNoSeo'          => 'Pa-SEO',
	'BbPresetEuOnly'         => 'Vetëm-BE',
	'BbPresetHumanOnly'      => 'Vetëm njerëzor',
	'BbPresetCustom'         => 'I veçantë',

	// === Strictness dropdown ===
	'BbStrictnessMonitorOnly' => 'Vetëm monitorim',
	'BbStrictnessNormal'      => 'Normal',
	'BbStrictnessStrict'      => 'I rreptë',

	// === Challenge provider dropdown ===
	'BbChallengeProviderBuiltin'   => 'I integruar (PoW)',
	'BbChallengeProviderHcaptcha'  => 'hCaptcha',
	'BbChallengeProviderRecaptcha' => 'reCAPTCHA v3',
	'BbChallengeProviderTurnstile' => 'Cloudflare Turnstile',

	// === Head Request Detection (newly translated form labels) ===
	'BbEnableHeadRequest'        => 'Aktivizoni zbulimin e kërkesave HEAD',
	'BbHeadRequireReferer'       => 'Kërkoni Referer në HEAD',
	'BbHeadFloodThreshold'       => 'Prag për vërshkim (për sesion)',
	'BbHeadProbeThreshold'       => 'Prag për sondazh (për IP / 5min)',

	// === Asset Scraping (newly translated form labels) ===
	'BbEnableAssetScraping'        => 'Aktivizoni zbulimin e gërmimit të aseteve',
	'BbAssetNoRefererThreshold'    => 'Prag për mungesë refereri (për IP / orë)',
	'BbAssetOnlySessionThreshold'  => 'Prag për sesion vetëm me asete',
	'BbAssetPatternThreshold'      => 'Prag për model sekuencial (për IP / 5min)',

	// === Dynamic IP Ranges ===
	'BbEnableDynamicIpRanges' => 'Aktivizoni intervalet dinamike të IP',

	// === On-demand IP Refresh ===
	'BbEnableOnDemandRefresh'    => 'Aktivizoni përditësimin sipas kërkesës',
	'BbOnDemandRefreshInfo'      => 'Përditësoni cache-in e intervaleve IP gjatë kërkesave. Përdoreni kur nuk keni qasje te cron.',
	'BbOnDemandBotIdsPlaceholder' => 'googlebot, gptbot, claude…',

	// === Fingerprint field labels ===
	'BbFpBadJa3'          => 'JA3 i keq',
	'BbFpBadH2'           => 'H2 i keq',
	'BbFpBotHeaderOrders' => 'Renditjet e kryetitujve të robotëve',
	'BbFpExpectedJa3'     => 'JA3 e pritur',

	// === Bot category list titles + hint ===
	'BbListBlocked'   => 'E bllokuar',
	'BbListChallenge' => 'Sfida (CAPTCHA)',
	'BbListLogOnly'   => 'Vetëm regjistrim (pa zbatim)',
	'BbListAllowed'   => 'Lejuar shprehimisht',
	'BbListHint'      => 'Kategoritë në këtë listë marrin veprimin pavarësisht parazgjedhjes së kategorisë.',

	// === Bot category dropdown labels (manage filter) ===
	'BbCatSearchEngine'    => 'Motor kërkimi',
	'BbCatAiCrawler'       => 'Robot AI',
	'BbCatSocialCrawler'   => 'Robot social',
	'BbCatSeoCrawler'      => 'Robot SEO',
	'BbCatArchiveCrawler'  => 'Robot arkivi',
	'BbCatMonitoring'      => 'Monitorim',
	'BbCatFeedReader'      => 'Lexues feed-u',
	'BbCatShoppingCrawler' => 'Robot blerjesh',
	'BbCatCloudInfra'      => 'Infrastruktura cloud',
	'BbCatSecurityScanner' => 'Skanues sigurie',
	'BbCatResidentialProxy'=> 'Proxy banor',
	'BbCatMalicious'       => 'I dëmshëm',
	'BbCatUnknown'         => 'I panjohur',

	// === Placeholders ===
	'BbJa3Placeholder' => 'hash 32-karakterësh',

	// === Summary severity group labels ===
	'BbSevAttackPatterns' => 'Modelet e sulmeve',
	'BbSevChallenges'     => 'Sfidat e lëshuara',
	'BbSevPermitted'      => 'Të lejuara',
	'BbSevErrors'         => 'Gabime',

	// === Summary table column (was used but missing from set) ===
	'BbCategories' => 'Kategoritë',

	'BbResultBreakdown'    => 'Ndarja e rezultateve',
	'BbBreakdownBlocked'   => 'Të bllokuara',
	'BbBreakdownMonitored' => 'Të monitoruara',
	'BbBreakdownAllowed'   => 'Të lejuara',
	'BbViewAllInLog'       => 'Shfaqni të gjitha në log',
	'BbAllowedHintVerbose' => 'Trafiku i lejuar regjistrohet vetëm kur regjistrimi i detajuar është aktiv. Ndërtoni logging_mode=verbose te Cilësimet për të parë çfarë kalon.',


// Mail queue operational messages
	'tool_mailqueue' => [
		'name' => 'Radha e postës',
		'title' => 'Gjendja e radhës së postës',
	],
	'MailQueueCliHint' => 'Ekzekuto %1 nga cron ose systemd për të zbrazur radhën. Çaktivizo shtimin e mesazheve të reja në radhë dhe dërgo mesazhet e grumbulluara para se të kthehesh te dërgimi sinkron.',
	'MailQueueAsync' => 'Dërgim asinkron:',
	'MailQueueOldest' => 'Mesazhi më i vjetër në pritje (UTC):',
	'MailQueueWorkers' => 'Procese punëtore',
	'MailQueueNoWorkers' => 'Asnjë proces punëtor nuk ka raportuar ende një ekzekutim. Thellësia e radhës më vete nuk vërteton se dërgimi funksionon si duhet.',
	'MailQueueWorker' => 'Proces punëtor',
	'MailQueueStopped' => 'Ndalur (UTC)',
	'MailQueueLastResult' => 'Rezultati i fundit',
	'MailQueueRecent' => 'Mesazhet e fundit',
	'MailQueueEmpty' => 'Radha është bosh.',
	'MailQueueAttempts' => 'Përpjekjet',
	'MailQueueErrorClass' => 'Klasa e gabimit',
	'MailQueueRetryNow' => 'Rivendos në radhë',
	'MailQueueRetryDone' => 'Mesazhi u rivendos në radhë. Nuk u dërgua asnjë postë nga paneli i administrimit.',
	'MailQueueDeleteDone' => 'Metadatat e mesazhit në gjendje përfundimtare u fshinë.',
	'MailQueueActionFailed' => 'Veprimi i radhës dështoi sepse gjendja e mesazhit ndryshoi ose veprimi nuk lejohet.',
	'MailQueueEnable' => 'Vendos postën dalëse në radhë:',
	'MailQueueEnableInfo' => 'Ruaj postën dalëse për procesin punëtor CLI në vend që ta dërgosh atë gjatë kërkesës së vizitorit. Ekzekuto procesin punëtor para se të aktivizosh këtë mundësi.',
	'TestEmailQueued' => 'Posta testuese u vendos në radhë.<br>Ekzekuto procesin punëtor të radhës së postës për ta dërguar atë.',
	'MassemailQueued' => 'Posta masive u vendos në radhë',
	'MailQueueDigestInterval' => 'Intervali i përmbledhjes për vëzhguesit në sekonda (0 = dërgim i menjëhershëm):',
];
