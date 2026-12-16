<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$ap_translation = [

	'CategoryArray'		=> [
		'basics'		=> 'Põhifunktsioonid',
		'preferences'	=> 'Eelistused',
		'content'		=> 'Sisu',
		'users'			=> 'Kasutajad',
		'maintenance'	=> 'Hooldamine',
		'messages'		=> 'Sõnumid',
		'extension'		=> 'Laiendused',
		'database'		=> 'Andmebaas',
	],

	// Admin panel
	'AdminPanel'				=> 'Administraatori juhtpaneel',
	'RecoveryMode'				=> 'Taasterežiim',
	'Authorization'				=> 'Autoriseerimine',
	'AuthorizationTip'			=> 'Sisestage administraatori parool (veenduge, et teie brauser lubaks ka küpsiseid).',
	'NoRecoveryPassword'		=> 'Administratiivset parooli ei ole määratud!',
	'NoRecoveryPasswordTip'		=> 'Märkus: administratiivse parooli puudumine on oht turvalisusele! Sisestage konfiguratsioonifaili oma parooli räsi ja käivitage programm uuesti.',

	'ApDevNologinBlocked'		=> 'Juurdepääs blokeeritud: admin.php failis on AP_DEV_NOLOGIN lubatud, kuid päring ei pärinenud localhostist (127.0.0.1, ::1 või localhost). See on ainult arendusrežiimi lipp ja see tuleb tootmises keelata. Juurdepääsu taastamiseks määrake admin.php failis <code>AP_DEV_NOLOGIN = 0</code>.',
	'ApDevNologinBlockedLog'	=> '!!! TURVALISUS: %1 on lubatud, kuid admin.php-le pöörduti mitte-localhost aadressilt (%2). Administraatori juhtpaneeli juurdepääs on blokeeritud.',

	'ErrorLoadingModule'		=> 'Administraatori mooduli %1 laadimisel tekkis viga: seda ei eksisteeri.',

	'ApHomePage'				=> 'Koduleht',
	'ApHomePageTip'				=> 'ava koduleht, administratsioonist ei lahku',
	'ApLogOut'					=> 'Logi välja',
	'ApLogOutTip'				=> 'lõpeta süsteemi administratsioon',

	'TimeLeft'					=> 'Aega alles: %1 minutit',
	'TimeLeftInfinity'			=> 'Aega alles: %1 (arendajarežiim)',
	'ApVersion'					=> 'versioon',

	'SiteOpen'					=> 'Ava',
	'SiteOpened'				=> 'site avatud',
	'SiteOpenedTip'				=> 'Sait on avatud',
	'SiteClose'					=> 'Sulge',
	'SiteClosed'				=> 'site suletud',
	'SiteClosedTip'				=> 'Sait on suletud',

	'System'					=> 'Süsteem',

	// Generic
	'Cancel'					=> 'Loobun',
	'Add'						=> 'Lisa',
	'Edit'						=> 'Muuda',
	'Remove'					=> 'Eemalda',
	'Enabled'					=> 'Lubatud',
	'Disabled'					=> 'Keelatud',
	'None'						=> 'pole',
	'Mandatory'					=> 'Kohustuslik',
	'Admin'						=> 'Administraator',
	'Min'						=> 'Min.',
	'Max'						=> 'Maks.',

	'MiscellaneousSection'		=> 'Varia',
	'MainSection'				=> 'Põhiparameetrid',

	'DirNotWritable'			=> 'Kaust %1 pole kirjutatav.',
	'FileNotWritable'			=> 'Fail %1 ei ole kirjutatav.',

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
		'name'		=> 'Põhiline',
		'title'		=> 'Põhiparameetrid',
	],

	// Config Appearance module
	'config_appearance'		=> [
		'name'		=> 'Välimus',
		'title'		=> 'Välimuse seaded',
	],

	// Config Email module
	'config_email'		=> [
		'name'		=> 'E-post',
		'title'		=> 'E-posti seaded',
	],

	// Config Syndication module
	'config_syndication'		=> [
		'name'		=> 'Sünditamine',
		'title'		=> 'Sünditamise seaded',
	],

	// Config Filter module
	'config_filter'		=> [
		'name'		=> 'Filtreeri',
		'title'		=> 'Filtri seaded',
	],

	// Config Formatter module
	'config_formatter'		=> [
		'name'		=> 'Vormindaja',
		'title'		=> 'Vormindamise valikud',
	],

	// Config Notifications module
	'config_notifications'		=> [
		'name'		=> 'Teated',
		'title'		=> 'Teavituste seaded',
	],

	// Config Pages module
	'config_pages'		=> [
		'name'		=> 'Leheküljed',
		'title'		=> 'Leheküljed ja parameetrid',
	],

	// Config Permissions module
	'config_permissions'		=> [
		'name'		=> 'Õigused',
		'title'		=> 'Õiguste seaded',
	],

	// Config Security module
	'config_security'		=> [
		'name'		=> 'Turvalisus',
		'title'		=> 'Turvalisuse alamsüsteemi seaded',
	],

	// Config System module
	'config_system'		=> [
		'name'		=> 'Süsteem',
		'title'		=> 'Süsteemi valikud',
	],

	// Config Upload module
	'config_upload'		=> [
		'name'		=> 'Üleslaadimine',
		'title'		=> 'Manuste seaded',
	],

	// Deleted module
	'content_deleted'		=> [
		'name'		=> 'Kustutatud',
		'title'		=> 'Äsja kustutatud sisu',
	],

	// Menu module
	'content_menu'		=> [
		'name'		=> 'Menüü',
		'title'		=> 'Lisa, muuda või eemalda vaikemenüü elemendid',
	],

	// DB Backup module
	'db_backup'		=> [
		'name'		=> 'Varukoopia',
		'title'		=> 'Andmete varukoopia tegemine',
	],

	// DB Repair module
	'db_repair'		=> [
		'name'		=> 'Paranda',
		'title'		=> 'Andmebaasi parandamine ja optimeerimine',
	],

	// DB Restore module
	'db_restore'		=> [
		'name'		=> 'Taasta',
		'title'		=> 'Varukoopia andmete taastamine',
	],

	// Dashboard module
	'main'		=> [
		'name'		=> 'Peamenüü',
		'title'		=> 'WackoWiki administratsioon',
	],

	// Inconsistencies module
	'maint_inconsistencies'		=> [
		'name'		=> 'Vastuolud',
		'title'		=> 'Andmete vastuolude parandamine',
	],

	// Data Synchronization module
	'maint_resync'		=> [
		'name'		=> 'Andmete sünkroonimine',
		'title'		=> 'Andmete sünkroonimine',
	],

	// Mass email module
	'massemail'		=> [
		'name'		=> 'Massimeil',
		'title'		=> 'Massimeil',
	],

	// System message module
	'messages'		=> [
		'name'		=> 'Süsteemiteade',
		'title'		=> 'Süsteemiteated',
	],

	// System Info module
	'system_info'		=> [
		'name'		=> 'Süsteemi info',
		'title'		=> 'Süsteemi informatsioon',
	],

	// System log module
	'system_log'		=> [
		'name'		=> 'Süsteemilog',
		'title'		=> 'Süsteemi sündmuste logi',
	],

	// Statistics module
	'system_statistics'		=> [
		'name'		=> 'Statistika',
		'title'		=> 'Statistika kuvamine',
	],

	// Bad Behaviour module
	'tool_badbehaviour'		=> [
		'name'		=> 'Halb käitumine',
		'title'		=> 'Halb käitumine',
	],

	// Registration Approval module
	'user_approve'		=> [
		'name'		=> 'Kiida heaks',
		'title'		=> 'Kasutaja registreerimise kinnitamine',
	],

	// Groups module
	'user_groups'		=> [
		'name'		=> 'Grupid',
		'title'		=> 'Gruppide haldus',
	],

	// User module
	'user_users'		=> [
		'name'		=> 'Kasutajad',
		'title'		=> 'Kasutajate haldus',
	],

	// Main module
	'MainNote'					=> 'Märkus: enne tehniliste tegevuste haldamist on soovitatav tugevalt blokeerida ligipääs saidile!',

	'PurgeSessions'				=> 'Puhasta',
	'PurgeSessionsTip'			=> 'Puhasta kõik seansid',
	'PurgeSessionsConfirm'		=> 'Kas soovite kindlasti kõik seansid puhastada? See logib kõik kasutajad välja.',
	'PurgeSessionsExplain'		=> 'Puhastab kõik seansid. See logib kõik kasutajad välja, tühjendades tabeli auth_token.',
	'PurgeSessionsDone'			=> 'Seansid on edukalt puhastatud.',

	// Basic settings
	'BasicSettingsInfo'			=> '',
	'BasicSettingsUpdated'		=> 'Põhiseaded on uuendatud',
	'LogBasicSettingsUpdated'	=> 'Põhiseaded on uuendatud',

	'SiteName'					=> 'Saidi nimi:',
	'SiteNameInfo'				=> 'Selle saidi pealkiri, kuvatakse brauseri pealkirjas, teema päises, e-posti teavituses jne.',
	'SiteDesc'					=> 'Saidi kirjeldus:',
	'SiteDescInfo'				=> 'Täiendab saidi pealkirja, mis kuvatakse lehekülgede päises, ning selgitab mõne sõnaga, millest see sait on.',
	'AdminName'					=> 'Saidi administraator:',
	'AdminNameInfo'				=> 'Kasutajanimi, kes vastab saidi üldise toetamise eest. Seda nime ei kasutata juurdepääsuligatude määramiseks, kuid on soovitav, et see vastaks saidi peamise administraatori nimele.',

	'LanguageSection'			=> 'Keel',
	'DefaultLanguage'			=> 'Vaikimisi keel:',
	'DefaultLanguageInfo'		=> 'Määrab registreerimata külaliste nähtavate sõnumite keele ning lokaadi seaded.',
	'MultiLanguage'				=> 'Mitmekeelsuse tugi:',
	'MultiLanguageInfo'			=> 'Võimaldab valida keele lehekülgede kaupa.',
	'AllowedLanguages'			=> 'Lubatud keeled:',
	'AllowedLanguagesInfo'		=> 'Soovitatav on valida ainult need keeled, mida soovite kasutada, muidu valitakse kõik keeled.',

	'CommentSection'			=> 'Kommentaarid',
	'AllowComments'				=> 'Luba kommentaarid:',
	'AllowCommentsInfo'			=> 'Luba kommentaarid ainult külalistele või registreeritud kasutajatele või keelusta need kogu saidil.',
	'SortingComments'			=> 'Kommentaaride sorteerimine:',
	'SortingCommentsInfo'		=> 'Muudab lehekülje kommentaaride esitamise järjekorda, kasutades ülaosas kas kõige uuemat või kõige vanemat kommentaari.',
	'CommentsOffset'			=> 'Kommentaaride leht:',
	'CommentsOffsetInfo'		=> 'Vaikimisi kuvatav kommentaaride leht',

	'ToolbarSection'			=> 'Tööriistariba',
	'CommentsPanel'				=> 'Kommentaaride paneel:',
	'CommentsPanelInfo'			=> 'Kommentaaride kuvamine lehekülje allosas vaikimisi.',
	'FilePanel'					=> 'Failide paneel:',
	'FilePanelInfo'				=> 'Manuste kuvamine lehekülje allosas vaikimisi.',
	'TagsPanel'					=> 'Siltide paneel:',
	'TagsPanelInfo'				=> 'Siltide paneeli kuvamine lehekülje allosas vaikimisi.',

	'NavigationSection'			=> 'Navigeerimine',
	'ShowPermalink'				=> 'Näita püsilinki:',
	'ShowPermalinkInfo'			=> 'Lehekülje praeguse versiooni püsilinki kuvamine vaikimisi.',
	'TocPanel'					=> 'Sisukorra paneel:',
	'TocPanelInfo'				=> 'Lehekülje sisukorra paneeli kuvamine vaikimisi (võib vajada tuge mallides).',
	'SectionsPanel'				=> 'Sektsioonide paneel:',
	'SectionsPanelInfo'			=> 'Naaberlehekülgede paneeli kuvamine vaikimisi (vajab tuge mallides).',
	'DisplayingSections'		=> 'Sektsioonide kuvamine:',
	'DisplayingSectionsInfo'	=> 'Kui eelmised valikud on seadistatud, siis kas kuvada ainult lehekülje alamleheküljed (<em>alumine</em>), ainult naaber (<em>ülemine</em>), mõlemad või muu (<em>puu</em>).',
	'MenuItems'					=> 'Menüü elemendid:',
	'MenuItemsInfo'				=> 'Kuvatavate menüüelementide arv vaikimisi (võib vajada tuge mallides).',

	'HandlerSection'			=> 'Käitlejad',
	'HideRevisions'				=> 'Peida redaktsioonid:',
	'HideRevisionsInfo'			=> 'Lehekülje redaktsioonide kuvamine vaikimisi.',
	'AttachmentHandler'			=> 'Luba manuste käitleja:',
	'AttachmentHandlerInfo'		=> 'Lubab manuste käitleja kuvamist.',
	'SourceHandler'				=> 'Luba lähtekoodi käitleja:',
	'SourceHandlerInfo'			=> 'Lubab lähtekoodi käitleja kuvamist.',
	'ExportHandler'				=> 'Luba XML ekspordi käitleja:',
	'ExportHandlerInfo'			=> 'Lubab XML ekspordi käitleja kuvamist.',

	'DiffModeSection'			=> 'Erinevusrežiimid',
	'DefaultDiffModeSetting'	=> 'Vaikimisi võrdlusrežiim:',
	'DefaultDiffModeSettingInfo'=> 'Eelnevalt valitud võrdlusrežiim.',
	'AllowedDiffMode'			=> 'Lubatud võrdlusrežiimid:',
	'AllowedDiffModeInfo'		=> 'Soovitatav on valida ainult need võrdlusrežiimid, mida soovite kasutada, muidu valitakse kõik võrdlusrežiimid.',
	'NotifyDiffMode'			=> 'Teavituste võrdlusrežiim:',
	'NotifyDiffModeInfo'		=> 'Võrdlusrežiim, mida kasutatakse teavituste jaoks e-kirja kehas.',

	'EditingSection'			=> 'Muutmine',
	'EditSummary'				=> 'Redigeerimise kokkuvõte:',
	'EditSummaryInfo'			=> 'Näitab muudatuste kokkuvõtet redigeerimisrežiimis.',
	'MinorEdit'					=> 'Pisimuudatus:',
	'MinorEditInfo'				=> 'Lubab redigeerimisrežiimis pisimuudatuse valiku.',
	'SectionEdit'				=> 'Sektsiooni redigeerimine:',
	'SectionEditInfo'			=> 'Võimaldab redigeerida ainult lehekülje üht osa.',
	'ReviewSettings'			=> 'Ülevaatus:',
	'ReviewSettingsInfo'		=> 'Lubab redigeerimisrežiimis ülevaatus valiku.',
	'PublishAnonymously'		=> 'Luba anonüümne avaldamine:',
	'PublishAnonymouslyInfo'	=> 'Luba kasutajatel avaldada eelistatult anonüümselt (nime varjamiseks).',

	'DefaultRenameRedirect'		=> 'Nime muutmisel lisa ümbersuunamine:',
	'DefaultRenameRedirectInfo'	=> 'Vaikimisi pakub nime muutmisel teha ümbersuunamise nime muudetava lehekülje vana aadressile.',
	'StoreDeletedPages'			=> 'Hoia kustutatud leheküljed:',
	'StoreDeletedPagesInfo'		=> 'Lehekülje, kommentaari või faili kustutamisel hoia see eriosas, kus see on mõnda aega saadaval ülevaatus ja taastamiseks (nagu allpool kirjeldatud).',
	'KeepDeletedTime'			=> 'Kustutatud lehekülgede säilitamise aeg:',
	'KeepDeletedTimeInfo'		=> 'Aeg päevades. Mõtestlik ainult eelmise valikuga. Null tähendab püsivat säilimist (sel juhul saab administraator "kärgi" käsitsi tühjendada).',
	'PagesPurgeTime'			=> 'Lehekülgede redaktsioonide säilitamise aeg:',
	'PagesPurgeTimeInfo'		=> 'Kustutab automaatselt vanemad versioonid etteantud päevade jooksul. Kui sisestada null, siis vanemaid versioone ei eemaldata.',
	'EnableReferrers'			=> 'Luba viitajad:',
	'EnableReferrersInfo'		=> 'Lubab väliste viitajate salvestamist ja kuvamist.',
	'ReferrersPurgeTime'		=> 'Viitajate säilitamise aeg:',
	'ReferrersPurgeTimeInfo'	=> 'Hoia välistele lehtedele viitamise ajalugu kauem kui etteantud arv päevi. Null tähendab igavest salvestust, kuid aktiivselt külastatud saidi korral võib see põhjustada andmebaasi ületäitumist.',
	'EnableCounters'			=> 'Klikkide loendurid:',
	'EnableCountersInfo'		=> 'Lubab lehekülgede klikkide loendureid ja lihtsate statistikate kuvamist. Lehekülje omaniku vaatamisi ei loeta.',

	// Syndication settings
	'SyndicationSettingsInfo'		=> 'Hallake oma saidi vaikimisi veebisünditamise seadeid.',
	'SyndicationSettingsUpdated'	=> 'Sünditamise seaded on uuendatud.',

	'FeedsSection'				=> 'Kanalid',
	'EnableFeeds'				=> 'Luba kanaleid:',
	'EnableFeedsInfo'			=> 'Lülitab kogu viki RSS-kanalid sisse või välja.',
	'XmlChangeLink'				=> 'Changes kanali linkimisrežiim:',
	'XmlChangeLinkInfo'			=> 'Määrab, kuhu XML Changes kanali elemendid linkivad.',
	'XmlChangeLinkMode'			=> [
		'1'		=> 'erinevuse vaade',
		'2'		=> 'muudetud lehekülg',
		'3'		=> 'redaktsioonide loend',
		'4'		=> 'praegune lehekülg',
	],

	'XmlSitemap'				=> 'XML saidikaart:',
	'XmlSitemapInfo'			=> 'Loob XML kaustas faili nimega %1. Saad sa lisada saidikaardi tee oma juurkaustas olevasse robots.txt faili järgmiselt:',
	'XmlSitemapGz'				=> 'XML saidikaardi tihendus:',
	'XmlSitemapGzInfo'			=> 'Soovi korral saad oma saidikaardi tekstifaili gzip abil tihendada, et vähendada ribalaiasuse vajadust.',
	'XmlSitemapTime'			=> 'XML saidikaardi loomise aeg:',
	'XmlSitemapTimeInfo'		=> 'Loob saidikaardi ainult üks kord etteantud päevade jooksul. Null tähendab loomist iga lehekülje muutmise korral.',

	'SearchSection'				=> 'Otsi',
	'OpenSearch'				=> 'OpenSearch:',
	'OpenSearchInfo'			=> 'Loob OpenSearchi kirjeldusfaili XML-kaustas ja lubab otsinguplugina automaatse avastamise HTML-pealkirjas.',
	'SearchEngineVisibility'	=> 'Blokeeri otsingumootorid (otsingumootori nähtavus):',
	'SearchEngineVisibilityInfo'=> 'Blokeeri otsingumootorid, kuid luba tavalisi külastajaid. Ületab lehekülje seaded. <br>Hoia otsingumootoreid eemale selle saidi indekseerimisest, otsingumootorite ülesanne on seda päringut austada.',

	// Appearance settings
	'AppearanceSettingsInfo'	=> 'Hallake oma saidi vaikimisi kuvamise seadeid.',
	'AppearanceSettingsUpdated'	=> 'Välimuse seaded on uuendatud.',

	'LogoOff'					=> 'Väljas',
	'LogoOnly'					=> 'logo',
	'LogoAndTitle'				=> 'logo ja pealkiri',

	'LogoSection'				=> 'Logo',
	'SiteLogo'					=> 'Saidi logo:',
	'SiteLogoInfo'				=> 'Sinu logo ilmub tavaliselt rakenduse ülemisse vasakusse nurka. Maksimaalne suurus on 2 MiB. Optimaalsed mõõtmed on 255 pikslit lai ja 55 pikslit kõrge.',
	'LogoDimensions'			=> 'Logo mõõtmed:',
	'LogoDimensionsInfo'		=> 'Kuvatava logo laius ja kõrgus.',
	'LogoDisplayMode'			=> 'Logo kuvamisrežiim:',
	'LogoDisplayModeInfo'		=> 'Määrab logo välimuse. Vaikimisi on väljas.',

	'FaviconSection'			=> 'Favicon',
	'SiteFavicon'				=> 'Saidi favicon:',
	'SiteFaviconInfo'			=> 'Sinu otsetee ikoon ehk favicon kuvatakse enamiku brauserite aadressiribas, vahekaartides ja järjeogutes. See ületab sinu teema faviconi.',
	'SiteFaviconTooBig'			=> 'Favicon on suurem kui 64 × 64 px.',
	'ThemeColor'				=> 'Aadressiriba teemavärv:',
	'ThemeColorInfo'			=> 'Brauser määrab iga lehe aadressiriba värvi vastavalt esitatud CSS-värvile.',
	'ColorScheme'				=> 'Värviskeem:',
	'ColorSchemeInfo'			=> 'Viki värviskeem. Külalised ja uued kasutajad näevad seda skeemi; registreeritud kasutajad saavad seda oma seadetes muuta.',
	'ColorSchemeAuto'			=> 'Automaatne (süsteem)',
	'ColorSchemeLight'			=> 'Hele',
	'ColorSchemeDark'			=> 'Tume',

	'LayoutSection'				=> 'Paigutus',
	'Theme'						=> 'Teema:',
	'ThemeInfo'					=> 'Mall, mida sait vaikimisi kasutab.',
	'ResetUserTheme'			=> 'Lähtusta kõik kasutajateemad:',
	'ResetUserThemeInfo'		=> 'Lähtustab kõik kasutajateemad. Hoiatus: see tegevus taastab kõik kasutajate valitud teemad üldiseks vaikimisi teemaks.',
	'SetBackUserTheme'			=> 'Taasta kõik kasutajateemad teemaks %1.',
	'ThemesAllowed'				=> 'Lubatud teemad:',
	'ThemesAllowedInfo'			=> 'Vali lubatud teemad, mida kasutaja saab valida, muidu on lubatud kõik saadaolevad teemad.',
	'ThemesPerPage'				=> 'Teemad lehekülje kohta:',
	'ThemesPerPageInfo'			=> 'Luba teemad lehekülje kohta, mida lehekülje omanik saab valida lehekülje omaduste kaudu.',


	'StickyRails'				=> 'Külgpaneelid:',
	'StickyRailsInfo'			=> 'Viki vaikimisi valik lehepuu jaoks vasakul ja sisukorra jaoks paremal. Sisse logitud kasutajad saavad seda muuta kohas Kasutaja seaded → Navigatsioon.',

	'StickyRailMode'			=> 'Paneelide paigutuse režiim:',
	'StickyRailModeInfo'		=> 'Kuidas paneelid paiknevad sisu põhikolooni suhtes.',
	'StickyRailModeAuto'		=> 'Automaatne',
	'StickyRailModeOutside'		=> 'Väljaspool',
	'StickyRailModeInside'		=> 'Seespool',

	'StickyRailWidth'			=> 'Paneelide laius:',
	'StickyRailWidthInfo'		=> 'Iga külgpaneeli laius pikslites (kogu vikile; ei saa kasutaja kohta muuta).',

	'StickyToc'					=> 'Sisukord:',
	'StickyTocInfo'				=> 'Vaikimisi valik fikseeritud sisukorrale paremal.',
	'StickyTocEnable'			=> 'Luba vaikimisi',
	'StickyTocComments'			=> 'Kaasa kommentaaride pealkirjad',
	'StickyTocNeighbours'		=> 'Nähtavad naabrid:',
	'StickyTocNeighboursTip'	=> '(0 = näita kõiki)',
	'StickyTocMin'				=> 'Vähim pealkirjade arv enne näitamist:',

	'StickyTree'				=> 'Lehtede puu:',
	'StickyTreeInfo'			=> 'Vaikimisi valik fikseeritud lehtede puule vasakul.',
	'StickyTreeEnable'			=> 'Luba vaikimisi',
	'StickyTreeParent'			=> 'Näita ülemist lehte',
	'StickyTreeSiblings'		=> 'Näita õde-lehti',
	'StickyTreeChildren'		=> 'Näita alamlehti',
	'StickyTreeAncestors'		=> 'Näita ülemiste lehtede polun',
	'StickyTreeDepth'			=> 'Alalehtede sügavus:',


	// System settings
	'SystemSettingsInfo'		=> 'Parameetrite rühm, mis vastab platvormi häälestamise eest. Ära muuda neid, kui sa pole nende toimetes kindel.',
	'SystemSettingsUpdated'		=> 'Süsteemi seaded on uuendatud',

	'DebugModeSection'			=> 'Silumisrežiim',
	'DebugMode'					=> 'Silumisrežiim:',
	'DebugModeInfo'				=> 'Telemeetriaandmete eraldamine ja väljastamine programmi tööaja kohta. Märkus: täieliku detailiga režiim esitab mälukasutusele märksa suuremaid nõudeid, eriti ressursinõudlikes toimingutes nagu andmebaasi varukoopia ja taastamine.',
	'DebugModes'	=> [
		'0'		=> 'silumine on väljas',
		'1'		=> 'ainult kogu täitmisaj aeg',
		'2'		=> 'täielik aeg',
		'3'		=> 'täielik detail (DBMS, vahemälu jne)',
	],
	'DebugSqlThreshold'			=> 'RDBMS jõudluse lävend:',
	'DebugSqlThresholdInfo'		=> 'Detailse silumisrežiimi korral kirjuta üles ainult päringud, mille võtmine võtab kauem kui etteantud arv sekundeid.',
	'DebugAdminOnly'			=> 'Suletud diagnoos:',
	'DebugAdminOnlyInfo'		=> 'Näita programmi (ja DBMS) silumisandmeid ainult administraatorile.',

	'CachingSection'			=> 'Vahemällu valikud',
	'Cache'						=> 'Vahemällu leheküljed:',
	'CacheInfo'					=> 'Salvesta renderdatud leheküljed kohalikku vahemällu, et kiirendada järgmist käivitumist. Kehtib ainult registreerimata külastajatele.',
	'CacheTtl'					=> 'Vahemällu lehekülgede eluiga:',
	'CacheTtlInfo'				=> 'Vahemälu leheküljed mitte kauem kui etteantud arv sekundeid.',
	'CacheSql'					=> 'Vahemälu DBMS päringud:',
	'CacheSqlInfo'				=> 'Hoia kohalikku vahemällu teatud ressursipõhiste SQL-päringute tulemustest.',
	'CacheSqlTtl'				=> 'Vahemällu SQL-päringute eluiga:',
	'CacheSqlTtlInfo'			=> 'SQL-päringute tulemusi vahemällus mitte kauem kui etteantud arv sekundeid. Väärtused üle 1200 ei ole soovitatavad.',

	'LogSection'				=> 'Logi seaded',
	'LogLevelUsage'				=> 'Logimise kasutamine:',
	'LogLevelUsageInfo'			=> 'Logi kirjutatavate sündmuste minimaalne prioriteet.',
	'LogThresholds'	=> [
		'0'		=> 'päevikut ei hoita',
		'1'		=> 'ainult kriitiline tase',
		'2'		=> 'kõrgeimast tasemest',
		'3'		=> 'kõrgest tasemest',
		'4'		=> 'keskmisest tasemest',
		'5'		=> 'madalamast tasemest',
		'6'		=> 'minimaalsest tasemest',
		'7'		=> 'kirjuta kõik',
	],
	'LogDefaultShow'			=> 'Logi kuvamisrežiim:',
	'LogDefaultShowInfo'		=> 'Logis vaikimisi kuvatavate sündmuste minimaalne prioriteet.',
	'LogModes'	=> [
		'1'		=> 'ainult kriitiline tase',
		'2'		=> 'kõrgeimast tasemest',
		'3'		=> 'kõrgest tasemest',
		'4'		=> 'keskmisest tasemest',
		'5'		=> 'madalamast tasemest',
		'6'		=> 'minimaalsest tasemest',
		'7'		=> 'näita kõiki',
	],
	'LogPurgeTime'				=> 'Logi säilitamise aeg:',
	'LogPurgeTimeInfo'			=> 'Eemalda sündmuste logi pärast etteantud arvu päevi.',

	'PrivacySection'			=> 'Privaatsus',
	'AnonymizeIp'				=> 'Anonimiseeri kasutajate IP-aadressid:',
	'AnonymizeIpInfo'			=> 'Anonimiseeri IP-aadressid, kus see on kohaldatav, näiteks lehekülje, redaktsiooni või viitajate puhul.',

	'ReverseProxySection'		=> 'Pöördproksi',
	'ReverseProxy'				=> 'Kasuta pöördproksit:',
	'ReverseProxyInfo'			=> 'Luba see seade, et määrata kliendi õige IP-aadress, uurides X-Forwarded-For päistes salvestatud teavet.
									 X-Forwarded-For päised on standardmehhanism kliendisüsteemide tuvastamiseks, mis ühenduvad pöördproksiserveri kaudu, näiteks Squid või Pound.
									 Pöördproksiservereid kasutatakse sageli tugevalt külastatud saitide jõudluse parandamiseks ning need võivad pakkuda ka muid eeliseid nagu saidi vahemällustamine,
									 turvalisus või krüpteerimine. Kui see WackoWiki paigutus töötab pöördproksi taga, tuleb see seade lubada, et WackoWiki seansi haldus,
									 logimise, statistika ja juurdepääsuhalduse süsteemides salvestataks õiged IP-aadressi andmed; kui sa pole selles seades kindel, sul ei ole pöördproksit
									 või WackoWiki töötab jagamiskeskkonnas, tuleb see seade jätta keelatuks.',
	'ReverseProxyHeader'		=> 'Pöördproksi päis:',
	'ReverseProxyHeaderInfo'	=> 'Määrake see väärtus, kui teie proxy-server saadab kliendi IP-aadressi muus päises
									 kui X-Forwarded-For. Pealkiri "X-Forwarded-For" on koma + tühikuga eraldatud IP-aadresside
									 nimekiri, millest kasutatakse ainult viimast (vasakpoolseimat).',
	'ReverseProxyAddresses'		=> 'reverse_proxy võtab vastu IP-aadresside massiivi:',
	'ReverseProxyAddressesInfo'	=> 'Selle massiivi iga element on ühe sinu pöördproksi IP-aadress. Selle massiivi täitmisel usaldab
									 WackoWiki X-Forwarded-For päistes salvestatud teavet ainult siis, kui Remote IP aadress on üks
									 neist, see tähendab, et päring jõuab veebiserveri ühest sinu pöördproksist. Vastasel korral
									 võiks klient ühenduda otse sinu veebiserveriga, petates X-Forwarded-For päiseid.',

	'SessionSection'				=> 'Seansi käsitlemine',
	'SessionStorage'				=> 'Seansi salvestamine:',
	'SessionStorageInfo'			=> 'See valik määrab, kuhu seansi andmed salvestatakse. Vaikimisi on valitud kas faili- või andmebaasipõhine seansside salvestamine.',
	'SessionModes'	=> [
		'1'		=> 'Fail',
		'2'		=> 'Andmebaas',
	],
	'SessionNotice'					=> 'Näita seansi lõpetamise põhjust:',
	'SessionNoticeInfo'				=> 'Näitab seansi lõpetamise põhjust.',
	'LoginNotice'					=> 'Sisselogimise teade:',
	'LoginNoticeInfo'				=> 'Kuvab sisselogimise teate.',

	'RewriteMode'					=> 'Kasuta <code>mod_rewrite</code>:',
	'RewriteModeInfo'				=> 'Kui sinu veebiserver toetab seda funktsiooni, lülita see sisse, et lehekülgede aadressid oleksid "ilusad".<br>
										<span class="cite">Väärtuse võib Settings-klass töö ajal üle kirjutada, sõltumata sellest kas see on välja lülitatud, kui HTTP_MOD_REWRITE on sisse lülitatud.',

	// Permissions settings
	'PermissionsSettingsInfo'		=> 'Juurdepääsukontrolli ja õiguste eest vastavad parameetrid.',
	'PermissionsSettingsUpdated'	=> 'Õiguste seaded on uuendatud',

	'PermissionsSection'		=> 'Õigused ja privilegeeriumid',
	'ReadRights'				=> 'Lugemisõigused vaikimisi:',
	'ReadRightsInfo'			=> 'Määratakse loodud juurilehekülgedele ning ka lehekülgedele, mille vanemlikke õigusi ei saa määrata.',
	'WriteRights'				=> 'Kirjutamisõigused vaikimisi:',
	'WriteRightsInfo'			=> 'Määratakse loodud juurilehekülgedele ning ka lehekülgedele, mille vanemlikke õigusi ei saa määrata.',
	'CommentRights'				=> 'Kommenteerimisõigused vaikimisi:',
	'CommentRightsInfo'			=> 'Määratakse loodud juurilehekülgedele ning ka lehekülgedele, mille vanemlikke õigusi ei saa määrata.',
	'CreateRights'				=> 'Alamlehekülje loomise õigused vaikimisi:',
	'CreateRightsInfo'			=> 'Määratakse loodud alamlehekülgedele.',
	'UploadRights'				=> 'Üleslaadimisõigused vaikimisi:',
	'UploadRightsInfo'			=> 'Vaikimisi määratud üleslaadimisõigused.',
	'RenameRights'				=> 'Ülemaailmne nime muutmise õigus:',
	'RenameRightsInfo'			=> 'Õiguste loend, mis annab vaba õiguse lehekülgede ümber nimetada (teisaldada).',

	'LockAcl'					=> 'Lukusta kõik ACL-id ainult lugemiseks:',
	'LockAclInfo'				=> '<span class="cite">Kirjutab üle kõigi lehekülgede ACL seaded ainult lugemiseks.</span><br>See võib olla kasulik, kui projekt on lõpetatud, kui soovid turvalisuse põhjusel ajutiselt muutmise sulgeda või hädaolukorra korral.',
	'HideLocked'				=> 'Peida ligipääsematud leheküljed:',
	'HideLockedInfo'			=> 'Kui kasutajal pole õigust lehekülge lugeda, peida see eri leheküljede loendites (kuid teksti pandud link on endiselt nähtav).',
	'RemoveOnlyAdmins'			=> 'Leheküljeid saavad kustutada ainult administraatorid:',
	'RemoveOnlyAdminsInfo'		=> 'Keela kõikidel peale administraatorite lehekülgede kustutamine. Esimene piirang kehtib tavaliste lehekülgede omanike kohta.',
	'OwnersRemoveComments'		=> 'Lehekülgede omanikud saavad kommentaare kustutada:',
	'OwnersRemoveCommentsInfo'	=> 'Luba lehekülgede omanikel oma lehekülgede kommentaare modereerida.',
	'OwnersEditCategories'		=> 'Omanikud saavad lehekülgede kategooriaid muuta:',
	'OwnersEditCategoriesInfo'	=> 'Luba omanikel muuta oma saidi lehekülgede kategooriate loendit (sõnade lisamine, sõnade kustutamine), mis määratakse leheküljele.',
	'TermHumanModeration'		=> 'Inimese modereerimise tähtaeg:',
	'TermHumanModerationInfo'	=> 'Moderaatorid saavad kommentaare redigeerida ainult siis, kui need on loodud ainult mitu päeva tagasi (see piirang ei kehti teema viimase kommentaari kohta).',

	'UserCanDeleteAccount'		=> 'Luba kasutajatel oma konto kustutada',

	// Security settings
	'SecuritySettingsInfo'		=> 'Parameetrid, mis vastavad platvormi üldise turvalisuse, ohutuspiirangute ja täiendavate turvalisuse alamsüsteemide eest.',
	'SecuritySettingsUpdated'	=> 'Turvalisuse seaded on uuendatud',

	'AllowRegistration'			=> 'Registreeru veebis:',
	'AllowRegistrationInfo'		=> 'Ava kasutaja registreerimine. Selle valiku keelamine takistab tasuta registreerimist, kuid saidi administraator saab teised kasutajad ise registreerida.',
	'ApproveNewUser'			=> 'Kiida heaks uued kasutajad:',
	'ApproveNewUserInfo'		=> 'Lubab administraatoritel kasutajad pärast registreerumist heaks kiita. Saidile saavad logida ainult heaks kiidetud kasutajad.',
	'PersistentCookies'			=> 'Püsiküpsised:',
	'PersistentCookiesInfo'		=> 'Luba püsiküpsised.',
	'DisableWikiName'			=> 'Keela WikiName:',
	'DisableWikiNameInfo'		=> 'Keela WikiName kohustuslik kasutamine. Lubab kasutajad registreeruda traditsiooniliste hüüdnimedega, mitte sunnitud NameSurname kujul.',
	'UsernameLength'			=> 'Kasutajanimi pikkus:',
	'UsernameLengthInfo'		=> 'Kasutajanimede minimaalne ja maksimaalne märkide arv.',

	'EmailSection'				=> 'E-post',
	'AllowEmailReuse'			=> 'Luba e-posti aadressi uuesti kasutada:',
	'AllowEmailReuseInfo'		=> 'Erinevad kasutajad saavad registreeruda sama e-posti aadressiga.',
	'EmailConfirmation'			=> 'Jõustada e-posti kinnitus:',
	'EmailConfirmationInfo'		=> 'Nõuab kasutajalt oma e-posti aadressi kinnitamist enne sisselogimist.',
	'AllowedEmailDomains'		=> 'Lubatud e-posti domeenid:',
	'AllowedEmailDomainsInfo'	=> 'Lubatud e-posti domeenid komadega eraldatud, nt <code>example.com, local.lan</code> jne, muidu on lubatud kõik e-posti domeenid.',
	'ForbiddenEmailDomains'		=> 'Keelatud e-posti domeenid:',
	'ForbiddenEmailDomainsInfo'	=> 'Keelatud e-posti domeenid komadega eraldatud, nt <code>example.com, local.lan</code> jne. (ainult siis, kui lubatud e-posti domeenide nimekiri on tühi)',

	'CaptchaSection'			=> 'CAPTCHA',
	'EnableCaptcha'				=> 'Luba CAPTCHA:',
	'EnableCaptchaInfo'			=> 'Kui lubatud, kuvatakse CAPTCHA järgmistel juhtudel või kui turvalisuse lävend on saavutatud.',
	'CaptchaComment'			=> 'Uus kommentaar:',
	'CaptchaCommentInfo'		=> 'Spami vastu kaitsmise meetmena peavad registreerimata kasutajad enne kommentaari postitamist lahendama CAPTCHA testi.',
	'CaptchaPage'				=> 'Uus leht:',
	'CaptchaPageInfo'			=> 'Spami vastu kaitsmise meetmena peavad registreerimata kasutajad enne uue lehekülje loomist lahendama CAPTCHA testi.',
	'CaptchaEdit'				=> 'Muuda lehte:',
	'CaptchaEditInfo'			=> 'Spami vastu kaitsmise meetmena peavad registreerimata kasutajad enne lehekülgede redigeerimist lahendama CAPTCHA testi.',
	'CaptchaRegistration'		=> 'Registreerimine:',
	'CaptchaRegistrationInfo'	=> 'Spami vastu kaitsmise meetmena peavad registreerimata kasutajad enne registreerumist lahendama CAPTCHA testi.',

	'TlsSection'				=> 'TLS seaded',
	'TlsConnection'				=> 'TLS-ühendus:',
	'TlsConnectionInfo'			=> 'Kasuta TLS-iga kaitstud ühendust. <span class="cite">Aktiveeri serveril vajalik eelnevalt paigaldatud TLS-sertifikaat, muidu kaotad juurdepääsu administraatori juhtpaneelile!</span><br>See määrab ka selle, kas Cookie Secure lipp on seadistatud; <code>secure</code> lipp määrab, kas küpsised tohivad saadetud olla ainult turvaliste ühenduste kaudu.',
	'TlsImplicit'				=> 'Kohustuslik TLS:',
	'TlsImplicitInfo'			=> 'Sunni kliendi uuesti ühenduma HTTP-st HTTPS-i. Kui valik on keelatud, saab klient saiti vaadata avatud HTTP kanali kaudu.',

	'HttpSecurityHeaders'		=> 'HTTP turvalisuspäised',
	'EnableSecurityHeaders'		=> 'Luba turvalisuspäiseid:',
	'EnableSecurityHeadersinfo'	=> 'Määra turvalisuspäised (raami lõhkumine, klikilõu XSS/CSRF kaitse). <br>CSP võib teatud olukordades põhjustada probleeme (nt arendamisel) või pluginate kasutamisel, mis sõltuvad väljastpoolt majutatud ressurssidest nagu pildid või skriptid. <br>Content Security Policy keelamine on turvalisusrisk!',
	'Csp'						=> 'Content-Security-Policy (CSP):',
	'CspInfo'					=> 'Content Security Policy seadistamine hõlmab otsustamist, milliseid poliitikaid sa soovid rakendada, ning nende seadistamist ja Content-Security-Policy kasutamist oma poliitika kehtestamiseks.',
	'PolicyModes'	=> [
		'0'		=> 'keelatud',
		'1'		=> 'range',
		'2'		=> 'kohandatud',
	],
	'PermissionsPolicy'			=> 'Permissions Policy:',
	'PermissionsPolicyInfo'		=> 'HTTP Permissions-Policy päis pakub mehhanismi erinevate võimsate brauserifunktsioonide selgeselt lubamiseks või keelamiseks.',
	'ReferrerPolicy'			=> 'Referrer Policy:',
	'ReferrerPolicyInfo'		=> 'Referrer-Policy HTTP päis määrab, milline viitaja teave, mis saadetakse Referer päises, tuleb päringutega kaasa lisada.',
	'ReferrerPolicyModes'	=> [
		'0'		=> '[väljas]',
		'1'		=> 'no-referrer',
		'2'		=> 'no-referrer-when-downgrade',
		'3'		=> 'same-origin',
		'4'		=> 'origin',
		'5'		=> 'strict-origin',
		'6'		=> 'origin-when-cross-origin',
		'7'		=> 'strict-origin-when-cross-origin',
		'8'		=> 'unsafe-url'
	],

	'UserPasswordSection'		=> 'Kasutajaparoolide säilimine',
	'PwdMinChars'				=> 'Parooli minimaalne pikkus:',
	'PwdMinCharsInfo'			=> 'Pikemad paroolid on tingimata turvalisemad kui lühemad paroolid (nt 12 kuni 16 märki).<br>Paroolide asemel paroolilausete kasutamine on soovitatav.',
	'AdminPwdMinChars'			=> 'Administraatoriparooli minimaalne pikkus:',
	'AdminPwdMinCharsInfo'		=> 'Pikemad paroolid on tingimata turvalisemad kui lühemad paroolid (nt 15 kuni 20 märki).<br>Paroolide asemel paroolilausete kasutamine on soovitatav.',
	'PwdCharComplexity'			=> 'Nõutav parooli keerukus:',
	'PwdCharClasses'	=> [
		'0'		=> 'testimata',
		'1'		=> 'suvalised tähed + numbrid',
		'2'		=> 'suurtäht ja väiketäht + numbrid',
		'3'		=> 'suurtäht ja väiketäht + numbrid + erimärgid',
	],
	'PwdUnlikeLogin'			=> 'Täiendav keerukus:',
	'PwdUnlikes'	=> [
		'0'		=> 'testimata',
		'1'		=> 'parool ei ole identne sisselogimisnimega',
		'2'		=> 'parool ei sisalda kasutajanimed',
	],

	'LoginSection'				=> 'Logi sisse',
	'MaxLoginAttempts'			=> 'Suurim sisselogimiskatsete arv kasutajanime kohta:',
	'MaxLoginAttemptsInfo'		=> 'Sisselogimiskatsete arv, mis on ühele kontole lubatud enne spamboti vastu meetme käivitumist. Sisestage 0, et spamboti vastu meetmete käivitumist eri kasutajakontode puhul takistada.',
	'IpLoginLimitMax'			=> 'Suurim sisselogimiskatsete arv IP-aadressi kohta:',
	'IpLoginLimitMaxInfo'		=> 'Sisselogimiskatsete lävend ühelt IP-aadressilt, mille järel käivitub spamboti vastu meede. Sisestage 0, et takistada spamboti vastu meetme käivitumist IP-aadresside poolt.',

	'FormsSection'				=> 'Vormid',
	'FormTokenTime'				=> 'Suurim aeg vormi esitamiseks:',
	'FormTokenTimeInfo'			=> 'Aeg, mille jooksul kasutaja peab vormi esitama (sekundites). <br> Pange tähele, et vorm võib seansi lõppedes kehtetuks muutuda, olenemata sellest sättest.',

	'SessionLength'				=> 'Sisselogimise küpsise kehtivus:',
	'SessionLengthInfo'			=> 'Kasutaja sisselogimise küpsise eluiga vaikimisi (päevades).',
	'CommentDelay'				=> 'Kommentaaride üleujutuse kaitse:',
	'CommentDelayInfo'			=> 'Uute kasutajate kommentaaride avaldamise minimaalne viivitus (sekundites).',
	'IntercomDelay'				=> 'Isiklike sõnumite üleujutuse kaitse:',
	'IntercomDelayInfo'				=> 'Privaatsete sõnumite saatmise minimaalne viivitus (sekundites).',
	'RegistrationDelay'			=> 'Registreerumise ajalävend:',
	'RegistrationDelayInfo'		=> 'Registreerimisvormi täitmise minimaalne ajalävend, et eristada botse inimestest (sekundites).',

	// Formatter settings
	'FormatterSettingsInfo'		=> 'Parameetrite rühm, mis vastab platvormi häälestamise eest. Ära muuda neid, kui sa pole nende toimetes kindel.',
	'FormatterSettingsUpdated'	=> 'Vormindamise seaded on uuendatud',

	'TextHandlerSection'		=> 'Tekstikäitleja:',
	'Typografica'				=> 'Typograafiline korrektor:',
	'TypograficaInfo'			=> 'Väljalülitamine kiirendab veidi kommentaaride lisamise ja leheküljete salvestamise protsessi.',
	'Paragrafica'				=> 'Paragrafica märgistused:',
	'ParagraficaInfo'			=> 'Sarnane eelmise valikuga, kuid põhjustab töövõimetu automaatse sisukorra väljalülitamise: <code>{{toc}}</code>.',
	'AllowRawhtml'				=> 'Ülemaailmne HTML tugi:',
	'AllowRawhtmlInfo'			=> 'See valik võib olla avatud saidi jaoks ohtlik.',
	'SafeHtml'					=> 'HTML filtreerimine:',
	'SafeHtmlInfo'				=> 'Takistab ohtlike HTML-objektide salvestamist. Filtreerimise väljalülitamine avatud saidil, kus HTML on lubatud, on <span class="underline">äärmiselt</span> ebasoovitav!',

	'WackoFormatterSection'		=> 'Viki tekstivormindaja (Wacko vormindaja)',
	'X11colors'					=> 'X11 värvide kasutamine:',
	'X11colorsInfo'				=> 'Laiendab saadaolevate värvide valikut koodide <code>??(color) background??</code> ja <code>!!(color) text!!</code> jaoks. Väljalülitamine kiirendab veidi kommentaaride lisamise ja lehekülgede salvestamise protsessi.',
	'WikiLinks'					=> 'Keela vikilingid:',
	'WikiLinksInfo'				=> 'Lülitab <code>CamelCaseWords</code> linkimise välja, teie CamelCase sõnad ei linki enam otse uuele lehele. See on kasulik, kui töötate erinevates nimeruumides või klastrites. Vaikimisi on see välja lülitatud.',
	'BracketsLinks'				=> 'Keela sulgudega lingid:',
	'BracketsLinksInfo'			=> 'Keelab <code>[[link]]</code> ja <code>((link))</code> süntaksi.',
	'Formatters'				=> 'Keela vormindajad:',
	'FormattersInfo'			=> 'Keelab <code>%%code%%</code> süntaksi, mida kasutatakse esiletõstjate jaoks.',
	'LegacyInlineCode'			=> 'Tõlgenda tekstisisest koodi',
	'LegacyInlineCodeInfo'		=> 'Tõlgendab viki märgistust <code>##code##</code> sees (<span class="cite">aegunud, eemaldatakse</span>)',

	'DateFormatsSection'		=> 'Kuupäeva vormingud',
	'DateFormat'				=> 'Kuupäeva vorming:',
	'DateFormatInfo'			=> '(päev, kuu, aasta)',
	'TimeFormat'				=> 'Kellaaja vorming:',
	'TimeFormatInfo'			=> '(tund, minut)',
	'TimeFormatSeconds'			=> 'Täpse kellaaja vorming:',
	'TimeFormatSecondsInfo'		=> '(tund, minut, sekund)',
	'NameDateMacro'				=> 'Makro <code>::@::</code> vorming:',
	'NameDateMacroInfo'			=> '(nimi, aeg), nt <code>UserName (17.11.2016 16:48)</code>',
	'Timezone'					=> 'Ajavöönd:',
	'TimezoneInfo'				=> 'Ajavöönd, mida kasutatakse kellaaegade kuvamiseks kasutajatele, kes ei ole sisse logitud (külalised). Sisselogitud kasutajad saavad oma ajavööndit muuta oma kasutaja seadetes.',
	'AmericanDate'				=> 'Ameerika kuupäev:',
	'AmericanDateInfo'			=> 'Kasutab inglise keele vaikimisi ameerika kuupäevavormingut.',

	'Canonical'					=> 'Kasuta täielikult kanoonilisi URL-e:',
	'CanonicalInfo'				=> 'Kõik lingid luuakse absoluutsete URL-idena kujul %1. Eelistada tuleks URL-e serveri juure suhtes vormis %2.',
	'LinkTarget'				=> 'Kust välislingid avanevad:',
	'LinkTargetInfo'			=> 'Avab iga välise lingi uues brauseriaknas. Lisab lingi süntaksile <code>target="_blank"</code>.',
	'Noreferrer'				=> 'noreferrer:',
	'NoreferrerInfo'			=> 'Nõuab, et brauser ei saadaks HTTP referer päist, kui kasutaja hüperlingile järgneb. Lisab lingi süntaksile <code>rel="noreferrer"</code>.',
	'Nofollow'					=> 'nofollow:',
	'NofollowInfo'				=> 'Juhendab mõnda otsingumootorit, et hüperlink ei tohiks mõjutada linkide sihtimist otsingumootorite registris. Lisab lingi süntaksisse <code>rel="nofollow"</code>.',
	'UrlsUnderscores'			=> 'Alakriipsudega vormi aadressid (URL-id):',
	'UrlsUnderscoresInfo'		=> 'Näiteks %1 muutub selle valikuga %2-ks.',
	'ShowSpaces'				=> 'Näita WikiNimedes tühikuid:',
	'ShowSpacesInfo'			=> 'Näitab WikiNimedes tühikuid, nt <code>MyName</code> kuvatakse selle valikuga kujul <code>My Name</code>.',
	'NumerateLinks'				=> 'Nummerda lingid prindivaates:',
	'NumerateLinksInfo'			=> 'Nummerdab ja loetleb selle valikuga kõik lingid prindivaate allosas.',
	'YouareHereText'			=> 'Keela ja visualiseeri ise viitavad lingid:',
	'YouareHereTextInfo'		=> 'Visualiseerib samale leheküljele viitavad lingid kujul <code>&lt;b&gt;####&lt;/b&gt;</code>, kõik ise viitavad lingid muutuvad mitte-lingideks, vaid paksuks tekstiks.',

	// Pages settings
	'PagesSettingsInfo'			=> 'Siin saad seadistada või muuta vikis kasutatavaid süsteemi baaslehti. Veenduge, et te ei unustaks viki vastavate lehtede loomist ega nende muutmist vastavalt oma seadetele siin.',
	'PagesSettingsUpdated'		=> 'Baaslehtede seaded on uuendatud',

	'ListCount'					=> 'Elementide arv loendis:',
	'ListCountInfo'				=> 'Elementide arv, mis kuvatakse igas loendis külalise jaoks või uute kasutajate vaikeväärtusena.',

	'ForumSection'				=> 'Forumi valikud',
	'ForumCluster'				=> 'Forumi klastr:',
	'ForumClusterInfo'			=> 'Forumi sektsiooni juurklastr (tegevus %1).',
	'ForumTopics'				=> 'Teemade arv leheküljel:',
	'ForumTopicsInfo'			=> 'Teemade arv, mis kuvatakse igal forumi sektsioonide loendi leheküljel (tegevus %1).',
	'CommentsCount'				=> 'Kommentaaride arv leheküljel:',
	'CommentsCountInfo'			=> 'Kommentaaride arv, mis kuvatakse igal lehekülje kommentaaride loendi leheküljel. See kehtib kõigi saidi kommentaaride kohta, mitte ainult foorumis postitatute kohta.',

	'NewsSection'				=> 'Uudiste sektsioon',
	'NewsCluster'				=> 'Uudiste klastr:',
	'NewsClusterInfo'			=> 'Uudiste sektsiooni juurklastr (tegevus %1).',
	'NewsStructure'				=> 'Uudiste klastri struktuur:',
	'NewsStructureInfo'			=> 'Salvestab artiklid soovi korral alamklastrites aasta/kuu või nädala kaupa (nt <code>[cluster]/[year]/[month]</code>).',

	'LicenseSection'			=> 'Litsentsid',
	'DefaultLicense'			=> 'Vaikimisi litsents:',
	'DefaultLicenseInfo'		=> 'Millise litsentsi alla sinu sisu avaldatakse.',
	'EnableLicense'				=> 'Luba litsentsi:',
	'EnableLicenseInfo'			=> 'Luba litsentsi teabe kuvamist.',
	'LicensePerPage'			=> 'Litsents lehekülje kohta:',
	'LicensePerPageInfo'		=> 'Luba litsents lehekülje kohta, mida lehekülje omanik saab valida lehekülje omaduste kaudu.',

	'ServicePagesSection'		=> 'Teenuselehed',
	'RootPage'					=> 'Koduleht:',
	'RootPageInfo'				=> 'Sinu põhilehe silt, avaneb automaatselt kui kasutaja sinu saidi külastab.',

	'PrivacyPage'				=> 'Andmekaitse:',
	'PrivacyPageInfo'			=> 'Lehekülg, mis sisaldab saidi privaatuspoliitikat.',

	'TermsPage'					=> 'Poliitikad ja eeskirjad:',
	'TermsPageInfo'				=> 'Lehekülg, mis sisaldab saidi reegleid.',

	'SearchPage'				=> 'Otsi:',
	'SearchPageInfo'			=> 'Lehekülg otsinguvormiga (tegevus %1).',
	'RegistrationPage'			=> 'Registreerimine:',
	'RegistrationPageInfo'		=> 'Lehekülg uue kasutaja registreerimiseks (tegevus %1).',
	'LoginPage'					=> 'Kasutaja sisselogimine:',
	'LoginPageInfo'				=> 'Sisselogimisleht saidel (tegevus %1).',
	'SettingsPage'				=> 'Kasutaja seaded:',
	'SettingsPageInfo'			=> 'Lehekülg kasutaja profiili kohandamiseks (tegevus %1).',
	'PasswordPage'				=> 'Muuda parooli:',
	'PasswordPageInfo'			=> 'Lehekülg vormiga kasutaja parooli muutmiseks / pärimiseks (tegevus %1).',
	'UsersPage'					=> 'Kasutajate loend:',
	'UsersPageInfo'				=> 'Lehekülg registreeritud kasutajate loendiga (tegevus %1).',
	'CategoryPage'				=> 'Kategooria:',
	'CategoryPageInfo'			=> 'Lehekülg kategooriatele määratud lehekülgede loendiga (tegevus %1).',
	'GroupsPage'				=> 'Grupid:',
	'GroupsPageInfo'			=> 'Lehekülg töötavate rühmade loendiga (tegevus %1).',
	'WhatsNewPage'				=> 'Mis on uut:',
	'WhatsNewPageInfo'			=> 'Lehekülg kõigi uute, kustutatud või muudetud lehekülgede, uute manuste ja kommentaaride loendiga. (tegevus %1).',
	'ChangesPage'				=> 'Viimased muudatused:',
	'ChangesPageInfo'			=> 'Lehekülg viimati muudetud lehekülgede loendiga (tegevus %1).',
	'CommentsPage'				=> 'Viimased kommentaarid:',
	'CommentsPageInfo'			=> 'Lehekülg lehekülje viimaste kommentaaride loendiga (tegevus %1).',
	'RemovalsPage'				=> 'Kustutatud leheküljed:',
	'RemovalsPageInfo'			=> 'Lehekülg hiljuti kustutatud lehekülgede loendiga (tegevus %1).',
	'WantedPage'				=> 'Otsitud leheküljed:',
	'WantedPageInfo'			=> 'Lehekülg viitamisel puuduvate lehekülgede loendiga (tegevus %1).',
	'OrphanedPage'				=> 'Orvud:',
	'OrphanedPageInfo'			=> 'Lehekülg olemasolevate lehekülgedega, mis pole ülejäänuga linkide kaudu seotud (tegevus %1).',
	'SandboxPage'				=> 'Liivakast:',
	'SandboxPageInfo'			=> 'Lehekülg, kus kasutajad saavad harjutada viki märgistuse kasutamist.',
	'HelpPage'					=> 'Abi:',
	'HelpPageInfo'				=> 'Dokumentatsiooniosa veebisaidi tööriistade kasutamiseks.',
	'IndexPage'					=> 'Indeks:',
	'IndexPageInfo'				=> 'Lehekülg koos kõigi lehtede loendiga (tegevus %1).',
	'RandomPage'				=> 'Juhuslik:',
	'RandomPageInfo'			=> 'Laadib juhusliku lehe (tegevus %1).',

	// Notification settings
	'NotificationSettingsInfo'	=> 'Platvormi teavituste parameetrid.',
	'NotificationSettingsUpdated'	=> 'Teavituste seaded on uuendatud',

	'EmailNotification'			=> 'E-posti teavitamine:',
	'EmailNotificationInfo'		=> 'Luba e-posti teavitamine. Määra lubatud, et lubada e-posti teavitused, keelatud, et need keelata. Märkus, et e-posti teavituste keelamine ei mõjuta kasutaja registreerumisprotsessi käigus tekkivaid e-kirju.',
	'Autosubscribe'				=> 'Automaatne tellimus:',
	'AutosubscribeInfo'				=> 'Automaatselt teavita lehekülje omanikut selle muudatustest.',

	'NotificationSection'		=> 'Vaikimisi kasutaja teavituse seaded',
	'NotifyPageEdit'			=> 'Teavita lehekülje muutmisest:',
	'NotifyPageEditInfo'		=> 'Ootel – saadetakse e-posti teavitus ainult esimese muutuse kohta, kuni kasutaja lehekülge uuesti ei külasta.',
	'NotifyMinorEdit'			=> 'Teavita pisimuudatusest:',
	'NotifyMinorEditInfo'		=> 'Saadab teavitusi ka pisimuudatuste kohta.',
	'NotifyNewComment'			=> 'Teavita uuest kommentaarist:',
	'NotifyNewCommentInfo'		=> 'Ootel – saadetakse e-posti teavitus ainult esimese kommentaari kohta, kuni kasutaja lehekülge uuesti ei külasta.',

	'NotifyUserAccount'			=> 'Teavita uuest kasutajakontost:',
	'NotifyUserAccountInfo'		=> 'Administraatorit teavitatakse, kui registreerimisvormi kaudu on loodud uus kasutaja.',
	'NotifyUpload'				=> 'Teavita faili üleslaadimisest:',
	'NotifyUploadInfo'			=> 'Moderaatoreid teavitatakse, kui fail on üles laaditud.',

	'PersonalMessagesSection'	=> 'Isiklikud sõnumid',
	'AllowIntercomDefault'		=> 'Luba isiklikud sõnumid:',
	'AllowIntercomDefaultInfo'	=> 'Selle valiku lubamine võimaldab teistel kasutajatel saada saaja e-posti aadressile isiklikke sõnumid aadressi avalikustamata.',
	'AllowMassemailDefault'		=> 'Luba massimeili:',
	'AllowMassemailDefaultInfo'	=> 'Saadab sõnumid ainult neile kasutajatele, kes on lubanud administraatoritel neile teavet meilida.',

	// Resync settings
	'Synchronize'				=> 'Sünkrooni',
	'UserStatsSynched'			=> 'Kasutajate statistika on sünkroonitud.',
	'PageStatsSynched'			=> 'Lehekülgede statistika on sünkroonitud.',
	'FeedsUpdated'				=> 'RSS-kanalid on uuendatud.',
	'SiteMapCreated'			=> 'Saidi kaardi uus versioon on edukalt loodud.',
	'ParseNextBatch'			=> 'Tõlgenda järgmine lehekülgede partii:',
	'WikiLinksRestored'			=> 'Vikilingid on taastatud.',

	'LogUserStatsSynched'		=> 'Kasutajate statistika on sünkroonitud',
	'LogPageStatsSynched'		=> 'Lehekülgede statistika on sünkroonitud',
	'LogFeedsUpdated'			=> 'RSS-kanalid on sünkroonitud',
	'LogPageBodySynched'		=> 'Lehekülje keha ja lingid on uuesti tõlgendatud',

	'UserStats'					=> 'Kasutajate statistika',
	'UserStatsInfo'				=> 'Kasutajate statistika (kommentaaride, omatud lehekülgede, redaktsioonide ja failide arv) võib mõnes olukorras tegelikust andmest erineda. <br>See tegevus võimaldab statistikat andmebaasis oleva tegeliku andmega kooskõlla viia.',
	'PageStats'					=> 'Lehekülje statistika',
	'PageStatsInfo'				=> 'Lehekülje statistika (kommentaaride, failide ja redaktsioonide arv) võib mõnes olukorras tegelikust andmest erineda. <br>See tegevus võimaldab statistikat andmebaasis oleva tegeliku andmega kooskõlla viia.',

	'AttachmentsInfo'			=> 'Uuendab kõigi andmebaasis olevate manuste faili räsi.',
	'AttachmentsSynched'		=> 'Kõik faili manused on uuesti üle vaadatud',
	'LogAttachmentsSynched'		=> 'Kõik faili manused on uuesti üle vaadatud',

	'Feeds'						=> 'Kanalid',
	'FeedsInfo'					=> 'Lehekülgede otsesel redigeerimisel andmebaasis ei pruugi RSS-kanalite sisu kajastada tehtud muudatusi. <br>See funktsioon sünkroonib RSS-kanalid andmebaasi praeguse olekuga.',
	'XmlSiteMap'				=> 'XML saidikaart',
	'XmlSiteMapInfo'			=> 'See funktsioon sünkroonib XML saidikaardi andmebaasi praeguse olekuga.',
	'XmlSiteMapPeriod'			=> 'Periood %1 päeva. Viimati kirjutatud %2.',
	'XmlSiteMapView'			=> 'Kuva saidikaart uues aknas.',

	'ReparseBody'				=> 'Tõlgenda kõik leheküljed uuesti',
	'ReparseBodyInfo'			=> 'Tühjendab lehekülgede tabelis välja <code>body_r</code>, nii et iga lehekülg renderdatakse järgmisel lehekülje vaatamisel uuesti. See võib olla kasulik, kui muudid vormindajat või muutsid oma viki domeeni.',
	'PreparsedBodyPurged'		=> 'Tühjendati lehekülgede tabeli väli <code>body_r</code>.',

	'WikiLinksResync'			=> 'Vikilingid',
	'WikiLinksResyncInfo'		=> 'Renderdab kõik saidisiseseid lingid uuesti ja taastab kahjustuse või ümberpaigutamise korral tabelite <code>page_link</code> ja <code>file_link</code> sisu (see võib võtta märgatava aja).',
	'RecompilePage'				=> 'Kõigi lehekülgede uuesti koostamine (väga kallis)',
	'ResyncOptions'				=> 'Täiendavad valikud',
	'RecompilePageLimit'		=> 'Korraga tõlgendatavate lehekülgede arv.',

	// Email settings
	'EmaiSettingsInfo'			=> 'Seda infot kasutatakse, kui foorum saadab e-kirja kasutajale. Palun ole kindel, et siinsisestatud e-postiaadress on kehtiv, kõik tagasipõrkuvad või kohaletoimetamata e-kirjad lähevad sinna. Kui su teenusepakkuja ei paku kohalikku (PHP põhist) e-posti teenust, võid saata sõnumeid otse läbi SMTP. See nõuab serveri aadressi (küsi pakkujalt, kui vaja). Kui server nõuab autentimist (ja vaid sellisel juhul) sisesta vajalik kasutajanimi, parool ja autentimismeetod.',

	'EmailSettingsUpdated'		=> 'E-posti seaded on uuendatud',

	'EmailFunctionName'			=> 'E-posti funktsiooni nimi:',
	'EmailFunctionNameInfo'		=> 'E-posti funktsioon, mis saadab kirju läbi PHP.',
	'UseSmtpInfo'				=> 'Vali <code>SMTP</code>, kui soovid või pead e-kirja saatma oma serverist viki e-posti funktsiooni asemel.',

	'EnableEmail'				=> 'Luba e-kirju:',
	'EnableEmailInfo'			=> 'Lubab e-kirjade saatmist.',

	'EmailIdentitySettings'		=> 'Veebisaidi e-kirja identiteedid',
	'FromEmailName'				=> 'Saatja nimi:',
	'FromEmailNameInfo'			=> 'Saatja nimi, mis on osa <code>From:</code> päisest kõigis saidist saadetavates e-posti teavitustes.',
	'EmailSubjectPrefix'		=> 'Teema eesliide:',
	'EmailSubjectPrefixInfo'	=> 'Alternatiivne e-posti teema eesliide, nt <code>[Eesliide] Teema</code>. Kui seda ei ole määratud, on vaikimisi eesliide Site Name: %1.',

	'NoReplyEmail'				=> 'Vastamata aadress:',
	'NoReplyEmailInfo'			=> 'See aadress, nt <code>noreply@example.com</code>, kuvatakse kõigi saidist saadetavate e-posti teavituste <code>From:</code> e-posti aadressi väljas.',
	'AdminEmail'				=> 'Saidi omaniku e-post:',
	'AdminEmailInfo'			=> 'Seda aadressi kasutatakse administratiivsetel eesmärkidel, näiteks uue kasutaja teavitamisel.',
	'AbuseEmail'				=> 'Kuritarvituse e-posti teenus:',
	'AbuseEmailInfo'				=> 'Kiiremate küsimuste aadress: registreerimine välise e-postiga jne. See võib kattuda eelmise aadressiga.',

	'SendTestEmail'				=> 'Saada testimiseks e-kiri',
	'SendTestEmailInfo'			=> 'See saadab testi e-kirja sinu kontos määratud aadressile.',
	'TestEmailSubject'			=> 'Sinu viki on õigesti seadistatud e-kirjade saatmiseks',
	'TestEmailBody'				=> 'Kui saad selle e-kirja, on sinu viki õigesti seadistatud e-kirjade saatmiseks.',
	'TestEmailMessage'			=> 'Testi e-kiri on saadetud.<br>Kui sa seda ei saa, siis palun kontrolli oma e-posti seadeid.',

	'SmtpSettings'				=> 'SMTP seaded',
	'SmtpAutoTls'				=> 'Võimaluslik TLS:',
	'SmtpAutoTlsInfo'			=> 'Lubab krüpteerimise automaatselt, kui märkab, et server pakub TLS krüpteerimist (pärast ühendust serveriga), ka siis kui sa pole <code>SMTPSecure</code> ühendusrežiimi määranud.',
	'SmtpConnectionMode'		=> 'SMTP ühendusrežiim:',
	'SmtpConnectionModeInfo'	=> 'Kasutatakse vaid siis, kui kasutajanimi/parool on nõutav. Küsi oma teenusepakkujalt, kui sa pole kindel, millist meetodit kasutada.',
	'SmtpPassword'				=> 'SMTP parool:',
	'SmtpPasswordInfo'			=> 'Sisesta parool vaid siis, kui SMTP server seda nõuab.<br><em><strong>HOIATUS:</strong> See parool salvestatakse lihttekstina andmebaasi ning on nähtav kõigile, kes pääsevad ligi sinu andmebaasile või saavad vaadata seda lehekülge.</em>',
	'SmtpPort'					=> 'SMTP serveri port:',
	'SmtpPortInfo'				=> 'Muuda seda vaid siis, kui tead, et SMTP server jookseb teisel pordil. <br>(vaikimisi: <code>tls</code> pordil 587 (või võimalik, et 25) ja <code>ssl</code> pordil 465)',
	'SmtpServer'				=> 'SMTP serveri aadress:',
	'SmtpServerInfo'			=> 'Pane tähele, et sa pead andma protokolli, mida kasutab sinu server. Kui kasutad SSL, siis see peab olema <code>ssl://mail.example.com</code>',
	'SmtpUsername'				=> 'SMTP kasutajanimi:',
	'SmtpUsernameInfo'			=> 'Sisesta kasutajanimi vaid siis, kui server seda nõuab.',

	// Upload settings
	'UploadSettingsInfo'		=> 'Siin saad muuta manuste põhiseadeid ja nendega seotud kategooriaid.',
	'UploadSettingsUpdated'		=> 'Üleslaadimise seaded on uuendatud',

	'FileUploadsSection'		=> 'Failide üleslaadimine',
	'RegisteredUsers'			=> 'registreeritud kasutajad',
	'RightToUpload'				=> 'Failide üleslaadimise õigus:',
	'RightToUploadInfo'			=> '<code>admins</code> tähendab, et faile saavad üles laadida ainult admins rühma kuuluvad kasutajad. <code>1</code> tähendab, et üleslaadimine on avatud registreeritud kasutajatele. <code>0</code> tähendab, et üleslaadimine on keelatud.',
	'UploadMaxFilesize'			=> 'Maksimaalne failisuurus:',
	'UploadMaxFilesizeInfo'		=> 'Maksimaalne failisuurus igale failile. 0 tähendab maksimumi puudumist.',
	'UploadQuota'				=> 'Manuseid lubatud:',
	'UploadQuotaInfo'			=> 'Maksimaalne kettaruum, mis on eraldatud terve viki manustele. <code>0</code> tähendab maksimumi puudumist. %1 kasutatud.',
	'UploadQuotaUser'			=> 'Salvestusmaht kasutaja kohta:',
	'UploadQuotaUserInfo'		=> 'Ühe kasutaja üleslaaditava salvestusmahu piirang, kus <code>0</code> tähendab piiramatut.',

	'FileTypes'					=> 'Failitüübid',
	'UploadOnlyImages'			=> 'Luba üles laadida ainult pilte:',
	'UploadOnlyImagesInfo'		=> 'Luba leheküljele üles laadida ainud pildifailide.',
	'AllowedUploadExts'			=> 'Lubatud failitüübid:',
	'AllowedUploadExtsInfo'		=> 'Lubatud laiendused failide üleslaadimiseks, komadega eraldatud nt <code>png, ogg, mp4</code>, muidu on lubatud kõik mitte keelatud faililaiendid.<br>Sa peaksid piirama üleslaaditavate failitüüpide lubatud failide nimekirja vajaliku miinimumini, mis on vajalik teie saidi sisu funktsionaalsuse jaoks.',
	'CheckMimetype'				=> 'Kontrolli MIME tüüpi:',
	'CheckMimetypeInfo'			=> 'Mõndasid veebilehitsejaid saab petta, eeldades, et tegu on vale MIME tüübiga. See valik kindlustab, et sellised failid keelatakse.',
	'SvgSanitizer'				=> 'SVG puhastaja:',
	'SvgSanitizerInfo'			=> 'See võimaldab üleslaaditud SVG-failide puhastamist, et vältida SVG/XML-i haavatavate failide üleslaadimist.',
	'TranslitFileName'			=> 'Failinimede translitereerimine:',
	'TranslitFileNameInfo'		=> 'Kui see on kohaldatav ja Unicode-märke ei ole vaja, on väga soovitatav aktsepteerida ainult tähtnumbrilisi märke.',
	'TranslitCaseFolding'		=> 'Konverteeri failinimed väikesteks tähtedeks:',
	'TranslitCaseFoldingInfo'	=> 'See valik toimib ainult aktiivse translitereerimise korral.',

	'Thumbnails'				=> 'Pisipildid',
	'CreateThumbnail'			=> 'Loo pisipilt:',
	'CreateThumbnailInfo'		=> 'Loo pisipilt igas võimalikus olukorras.',
	'ImageQuality'				=> 'Pildi kvaliteedi eelseade:',
	'ImageQualityInfo'			=> 'Kvaliteet pisipildi skaleerimisel. Eelseaded, mis valivad koodekite kohta väärtused, mis annavad võrreldava tulemustuse.',
	'MaxImageArea'				=> 'Maksimaalne pildi pindala:',
	'MaxImageAreaInfo'			=> 'Maksimaalne pikslite arv, mis allikapildil võib olla. See piirab mälukasutust pildi skaleerija dekompressiooni poolel. <br><code>-1</code> tähendab, et see ei kontrolli pildi suurust enne selle skaleerimise katsetamist. <code>0</code> tähendab, et see määrab selle väärtuse automaatselt.',
	'MaxThumbWidth'				=> 'Maksimaalne pisipildi laius pikslites:',
	'MaxThumbWidthInfo'			=> 'Loodud pisipilt ei ületa siin määratud laiust.',
	'MinThumbFilesize'			=> 'Minimaalne pisipildi failisuurus:',
	'MinThumbFilesizeInfo'		=> 'Ära loo pisipilti piltidele, mis on sellest väiksemad.',
	'MaxImageWidth'				=> 'Pildi suuruse piirang lehekülgedel:',
	'MaxImageWidthInfo'			=> 'Vastasel juhul genereeritakse väiksema suurusega pisipilt.',

	// Deleted module
	'DeletedObjectsInfo'		=> 'Eemaldatud lehekülgede, redaktsioonide ja failide loend.
									Eemalda või taasta leheküljed, redaktsioonid või failid andmebaasist, klõpsates vastavas reas lingi <em>Eemalda</em>
									või <em>Taasta</em>. (Ole ettevaatlik, kustutamise kinnitus ei küsita!)',

	// Filter module
	'FilterSettingsInfo'		=> 'Sõnad, mis automaatselt tsenseeritakse sinu vikis.',
	'FilterSettingsUpdated'		=> 'Spami filtri seaded on uuendatud',

	'WordCensoringSection'		=> 'Sõnade tsenseerimine',
	'SPAMFilter'				=> 'SPAM filter:',
	'SPAMFilterInfo'			=> 'SPAM filtri lubamine',
	'WordList'					=> 'Sõnaloend:',
	'WordListInfo'				=> 'Sõna või väljendi <code>fragment</code>, mis lisatakse musta nimekirja (üks rea kohta)',

	// Log module
	'LogFilterTip'				=> 'Filtreeri sündmusi kriteeriumide järgi:',
	'LogAdvancedFilter'			=> 'Täpsem filter',
	'LogLevel'					=> 'Tase',
	'LogLevelFilters'	=> [
		'1'		=> 'mitte vähem kui',
		'2'		=> 'mitte kõrgem kui',
		'3'		=> 'võrdne',
	],
	'LogDate'					=> 'Kuupäev',
	'LogEvent'					=> 'Sündmus',
	'LogUsername'				=> 'Kasutajanimi',
	'LogLevels'	=> [
		'1'		=> 'kriitiline',
		'2'		=> 'kõrgeim',
		'3'		=> 'kõrge',
		'4'		=> 'keskmine',
		'5'		=> 'madal',
		'6'		=> 'madalaim',
		'7'		=> 'silumine',
	],

	'LogCollapse'        => 'ahenda',
	'LogExpand'          => 'laienda',
	'LogType'              => 'Liik',
	'LogSearch'            => 'Otsi',
	'LogSearchPlaceholder' => 'otsi sõnumeid...',
	'LogUserId'            => 'Kasutaja ID',
	'LogExactMatch'        => 'täpne vaste',
	'LogFrom'              => 'Alates',
	'LogTo'                => 'Kuni',
	'LogSupportKey'        => 'Tugivõti',
	'LogContext'           => 'Kontekst',
	'LogTarget'            => 'Sihtmärk',
	'LogUserAgent'         => 'Kasutajaagent',
	'LogReferer'           => 'Viitaja',
	'LogTotal'             => 'Kokku',
	'LogFilteredBy'        => 'Filtreeritud',
	'LogClearFilter'       => 'Tühjenda filter',
	'LogActions'           => 'Tegevused',
	'LogDelete'            => 'Kustuta',
	'LogDeleteConfirm'     => 'Kas kustutada see logikirje?',
	'LogDeleteSelected'    => 'Kustuta valitud',
	'LogBulkAction'        => '— massitegevus —',
	'LogApply'             => 'Rakenda',
	'LogExportCSV'         => 'Ekspordi CSV',
	'LogExportJSON'        => 'Ekspordi JSON',
	'LogPurged'            => 'Logitabel tühjendatud.',
	'LogPurgedFiltered'     => 'Filtri järgi kustutati %1 logikirjet.',
	'LogDeleted'           => 'Logikirje kustutatud.',
	'LogDeletedBulk'        => 'Kustutati %1 logikirjet.',
	'LogPurgeSection'      => 'Lagundavad toimingud',
	'LogPurgeWarning'      => 'Praeguse vaatega sobib %1 kirjet. Kasuta ettevaatlikult.',
	'LogPurgeConfirm'      => 'Ma mõistan, et see kustutab logikirjed püsivalt',
	'LogPurgeFiltered'     => 'Puhasta sobiv filter',
	'LogPurgeFilteredConfirm' => 'Kas kustutada kõik praeguse filtriga sobivad kirjed? Seda ei saa tagasi võtta.',
	'LogPurgeAll'          => 'Puhasta KOGU logi',
	'LogPurgeAllConfirm'   => 'Kas kustutada IGIKÕIK logikirje andmebaasist? Seda ei saa tagasi võtta.',
	'LogFindRelated'       => 'Leia seotud kirjed',
	'LogNoMatch'           => 'Ükski logikirje ei vasta praegusele filtrile.',

	'LogMarkAll'                => 'Märgi kõik selle lehe read',
	'LogMarkNone'               => 'Tühista kõigi ridade märgistus',
	'LogSelectRow'              => 'Vali rida',

	// Massemail module
	'MassemailInfo'				=> 'Sellel leheküljel saad saata e-kirja kasutajatele või valitud rühmale, <strong>millel on valikus lubatud mass e-kiri vastu võtta</strong>. Pimekoopia saadetakse ka administraatori e-posti aadressile. Kui üritad saata kirja väga paljudele kasutajatele, siis ära lahku enne lehelt, kui skript on lõpetanud saatmise, sest saatmisega lähebki kaua aega.',
	'LogMassemail'				=> 'Massimeili saatmine %1 rühmale / kasutajale ',
	'MassemailSend'				=> 'Massimeili saatmine',

	'NoEmailMessage'			=> 'Sa pead sisestama ka sõnumi.',
	'NoEmailSubject'			=> 'Sa pead sisestama ka teema.',
	'NoEmailRecipient'			=> 'Sa pead määrama vähemalt ühe kasutaja või kasutajarühma.',

	'MassemailSection'			=> 'Massimeil',
	'MessageSubject'			=> 'Teema:',
	'MessageSubjectInfo'		=> '',
	'YourMessage'				=> 'Sinu sõnum:',
	'YourMessageInfo'			=> 'Sa võid sisestada ainult puhast teksti, kõik koodi märgistused eemaldatakse enne saatmist.',

	'NoUser'					=> 'Kasutajat ei ole',
	'NoUserGroup'				=> 'Kasutajarühma ei ole',

	'SendToGroup'				=> 'Saada rühmale:',
	'SendToUser'				=> 'Saada kasutajale:',
	'SendToUserInfo'			=> 'Saadab sõnumid ainult neile kasutajatele, kes on lubanud administraatoritel neile teavet meilida. See valik on saadaval nende kasutaja seadetes jaotise Teavitused all.',

	// System message module
	'SystemMessageInfo'			=> '',
	'SysMsgUpdated'				=> 'Süsteemiteade on uuendatud',

	'SysMsgSection'				=> 'Süsteemiteade',
	'SysMsg'					=> 'Süsteemiteade:',
	'SysMsgInfo'				=> 'Sinu tekst siia',

	'SysMsgType'				=> 'Liik:',
	'SysMsgTypeInfo'			=> 'Sõnumi tüüp (CSS).',
	'SysMsgAudience'			=> 'Sihtrühm:',
	'SysMsgAudienceInfo'		=> 'Sihtrühm, kellele süsteemiteadet näidatakse.',
	'EnableSysMsg'				=> 'Luba süsteemiteadet:',
	'EnableSysMsgInfo'			=> 'Näita süsteemiteadet.',

	// User approval module
	'ApproveNotExists'			=> 'Palun vali Set nupuga vähemalt üks kasutaja.',

	'LogUserApproved'			=> 'Kasutaja ##%1## heaks kiidetud',
	'LogUserBlocked'			=> 'Kasutaja ##%1## blokeeritud',
	'LogUserDeleted'			=> 'Kasutaja ##%1## eemaldatud andmebaasist',
	'LogUserCreated'			=> 'Loodi uus kasutaja ##%1##',
	'LogUserUpdated'			=> 'Kasutaja ##%1## uuendatud',
	'LogUserPasswordReset'		=> 'Kasutaja ##%1## parool edukalt lähtestatud',

	'UserApproveInfo'			=> 'Kiida uued kasutajad heaks enne, kui nad saavad saidile logida.',
	'Approve'					=> 'Kiida heaks',
	'Deny'						=> 'Keela',
	'Pending'					=> 'Ootel',
	'Approved'					=> 'Heaks kiidetud',
	'Denied'					=> 'Keelatud',

	// DB Backup module
	'BackupStructure'			=> 'Struktuur',
	'BackupData'				=> 'Andmed',
	'BackupFolder'				=> 'Kaust',
	'BackupTable'				=> 'Tabel',
	'BackupCluster'				=> 'Klastr:',
	'BackupFiles'				=> 'Failid',
	'BackupNote'				=> 'Meeldutus:',
	'BackupSettings'			=> 'Määra soovitud varukoopia skeem.<br>' .
	'Juurklastr ei mõjuta ülemaailmseid failide ega vahemällu failide varukoopiat (valitud korral salvestatakse need alati tervikuna).<br>' .  '<br>' .
	'<strong>Tähelepanu</strong>: Andmebaasist teavekaotuse vältimiseks juurklastri määramisel selle varukoopia tabelite struktuuri ei muudeta, ' .
	'sama nagu juhul, kui varukopiatakse ainult tabeli struktuur ilma andmeteta. Tabelite täielikuks teisendamiseks varukoopia vormingusse pead tegema <em>andmebaasi täieliku varukoopia (struktuur ja andmed) ilma klastrit määramata</em>.',
	'BackupCompleted'			=> 'Varukoopia tegemine ja arhiveerimine lõpetatud.<br>' .
	'Varukoopia pakendi failid salvestati alamkausta %1.<br>Selle allalaadimiseks kasuta FTP-d (sammude tehtud hoidke kaustade struktuur ja failinimed).<br> Varukoopia taastamiseks või pakendi eemaldamiseks mine <a href="%2">Taasta andmebaas</a> lehele.',
	'LogSavedBackup'			=> 'Varukoopia andmebaas salvestatud ##%1##',
	'Backup'					=> 'Varukoopia',
	'CantReadFile'				=> 'Faili %1 ei saa lugeda.',

	// DB Restore module
	'RestoreInfo'				=> 'Saad taastada mis tahes leitud varukoopia pakendi või selle serverist eemaldada.',
	'ConfirmDbRestore'			=> 'Kas soovite taastada varukoopia %1?',
	'ConfirmDbRestoreInfo'		=> 'Oodake, see võib võtta mõni minut.',
	'RestoreWrongVersion'		=> 'Vale WackoWiki versioon!',
	'DirectoryNotExecutable'	=> 'Kataloog %1 ei ole käivitatav.',
	'BackupDelete'				=> 'Kas soovite kindlasti %1 varukoopia eemaldada?',
	'BackupDeleteInfo'			=> '',
	'RestoreOptions'			=> 'Täiendavad taastamise valikud:',
	'RestoreOptionsInfo'		=> '* Enne <strong>klastri varukoopia</strong> taastamist siht tabelid ei kustutata (et vältida varukopiamata jäänud klastrite teabekadu). ' .
	'Seetõttu tekib taastamisprotsessis duplikaatseid kirjeid. ' .
	'Tavalises režiimis asendatakse need kõik varukoopia kirjega (SQL-instruktsiooniga <code>REPLACE</code>), ' .
	'aga kui see märkeruut on tähistatud, jäetakse kõik duplikaadid vahele (kirjete praegused väärtused säilivad) ' .
	'ja tabelisse lisatakse ainult uute võtmetega kirjed (SQL-instruktsiooniga <code>INSERT IGNORE</code>).<br>' .
	'<strong>Märkus</strong>: Kui taastatakse saidi täielik varukoopia, pole sellel valikul tähtsust.<br>' .
	'<br>' .
	'** Kui varukoopia sisaldab kasutaja faile (ülemaailmseid ja leheküljepõhiseid, vahemällu faile jne), ' .
	'siis tavalises režiimis asendavad need sama nimega olemasolevad failid ja paigutatakse taastamisel samasse kausta. ' .
	'See valik võimaldab failide praegused koopiad salvestada ja varukoopiast taastada ainult uued failid (serveril puuduvad).',
	'IgnoreDuplicatedKeysNr'	=> 'Eira duplikaatseid tabelivõtmeid (ei asendata)',
	'IgnoreSameFiles'			=> 'Eira samu faile (ei kirjuta üle)',
	'NoBackupsAvailable'		=> 'Varukoopiaid ei ole saadaval.',
	'BackupEntireSite'			=> 'Kogu sait',
	'BackupRestored'			=> 'Varukoopia on taastatud, kokkuvõtte aruanne on lisatud allpool. Selle varukoopia pakendi kustutamiseks klõpsa',
	'BackupRemoved'				=> 'Valitud varukoopia on edukalt eemaldatud.',
	'LogRemovedBackup'			=> 'Andmebaasi varukoopia ##%1## eemaldatud',

	'DbEngineInvalid'			=> 'Kehtetu andmebaasi mootor, oodatakse %1',
	'RestoreStarted'			=> 'Taastamine alustatud',
	'RestoreParameters'			=> 'Kasutatakse parameetreid',
	'IgnoreDuplicatedKeys'		=> 'Eira duplikaatseid võtmeid',
	'IgnoreDuplicatedFiles'		=> 'Eira duplikaatseid faile',
	'SavedCluster'				=> 'Salvestatud klastr',
	'DataProtection'			=> 'Andmekaitse – %1 jäetud välja',
	'AssumeDropTable'			=> 'Eelda %1',
	'RestoreSQLiteDatabase'		=> 'SQLite andmebaas taastatakse',
	'SQLiteDatabaseRestored'	=> 'Andmebaas taastati edukalt järgmisest asukohast:',
	'RestoreTableStructure'		=> 'Tabeli struktuur taastatakse',
	'RunSqlQueries'				=> 'Täida SQL-instruktsioonid:',
	'CompletedSqlQueries'		=> 'Lõpetatud. Töödeldud instruktsioonid:',
	'NoTableStructure'			=> 'Tabelite struktuuri ei salvestatud – jäta vahele',
	'RestoreRecords'			=> 'Taasta tabelite sisu',
	'ProcessTablesDump'			=> 'Ainult laadi alla ja töötle tabelite dump',
	'Instruction'				=> 'Instruktsioon',
	'RestoredRecords'			=> 'kirjed:',
	'RecordsRestoreDone'		=> 'Lõpetatud. Kirjeid kokku:',
	'SkippedRecords'			=> 'Andmeid ei salvestatud – jäta vahele',
	'RestoringFiles'			=> 'Faile taastatakse',
	'DecompressAndStore'		=> 'Pakk kaustade sisu lahti ja salvesta',
	'HomonymicFiles'			=> 'sama nimega failid',
	'RestoreSkip'				=> 'jäta vahele',
	'RestoreReplace'			=> 'asenda',
	'RestoreFile'				=> 'Fail:',
	'RestoredFiles'				=> 'taastatud:',
	'SkippedFiles'				=> 'jäetud vahele:',
	'FileRestoreDone'			=> 'Lõpetatud. Faile kokku:',
	'FilesAll'					=> 'kõik:',
	'SkipFiles'					=> 'Faile ei salvestata – jäta vahele',
	'RestoreDone'				=> 'TAASTAMINE LÕPETATUD',

	'BackupCreationDate'		=> 'Loomise kuupäev',
	'BackupPackageContents'		=> 'Paketi sisu',
	'BackupRestore'				=> 'Taasta',
	'BackupRemove'				=> 'Eemalda',
	'RestoreYes'				=> 'Jah',
	'RestoreNo'					=> 'Ei',
	'LogDbRestored'				=> 'Andmebaasi varukoopia ##%1## taastatud.',

	'BackupArchived'			=> 'Varukoopia %1 arhiveeritud.',
	'BackupArchiveExists'		=> 'Varukoopiaarhiiv %1 on juba olemas.',
	'LogBackupArchived'			=> 'Varukoopia ##%1## arhiveeritud.',

	// User module
	'UsersInfo'					=> 'Siin saad muuta oma kasutajate teavet ja teatud kindlaid valikuid.',

	'UsersAdded'				=> 'Kasutaja on lisatud',
	'UsersDeleteInfo'			=> 'Kasutaja kustutamine:',
	'EditButton'				=> 'Muuda',
	'UsersAddNew'				=> 'Lisa uus kasutaja',
	'UsersDelete'				=> 'Kas soovite kindlasti kasutaja %1 eemaldada?',
	'UsersDeleted'				=> 'Kasutaja %1 eemaldati andmebaasist.',
	'UsersRename'				=> 'Nimeta kasutaja %1 ümber kui',
	'UsersRenameInfo'			=> '* Märkus: muutus mõjutab kõiki lehekülgi, mis on sellele kasutajale määratud.',
	'UsersUpdated'				=> 'Kasutaja on edukalt uuendatud.',

	'UserIP'					=> 'IP',
	'UserSignuptime'			=> 'Registreerumise aeg',
	'UserActions'				=> 'Tegevused',
	'NoMatchingUser'			=> 'Kriteeriumidele vastavaid kasutajaid ei leidnud',

	'UserAccountNotify'			=> 'Teavita kasutajat',
	'UserNotifySignup'			=> 'teavita kasutajat uuest kontost',
	'UserVerifyEmail'			=> 'määra e-posti kinnitusmärk ja lisa link e-posti kinnitamiseks',
	'UserReVerifyEmail'			=> 'Saada e-posti kinnitusmärk uuesti',

	// Groups module
	'GroupsInfo'				=> 'Sellelt paneelilt saad hallata kõiki oma kasutajarühmi. Saad kustutada, luua ja muuda olemasolevaid rühmi. Lisaks saad valida rühmajuhid, lülitada rühma avatud/peidetud/suletud olekut ning määrata rühma nime ja kirjeldust.',

	'LogMembersUpdated'			=> 'Kasutajarühma liikmed uuendatud',
	'LogMemberAdded'			=> 'Liige ##%1## lisatud rühma ##%2##',
	'LogMemberRemoved'			=> 'Liige ##%1## eemaldatud rühmast ##%2##',
	'LogGroupCreated'			=> 'Loodi uus rühm ##%1##',
	'LogGroupRenamed'			=> 'Rühm ##%1## nimeta ümber ##%2##',
	'LogGroupRemoved'			=> 'Rühm ##%1## eemaldatud',

	'GroupsMembersFor'			=> 'Rühma liikmed',
	'GroupsDescription'			=> 'Kirjeldus',
	'GroupsModerator'			=> 'Moderaator',
	'GroupsOpen'				=> 'Ava',
	'GroupsActive'				=> 'Aktiivne',
	'GroupsTip'					=> 'Rühma muutmiseks klõpsa',
	'GroupsUpdated'				=> 'Rühmad on uuendatud',
	'GroupsAlreadyExists'		=> 'See rühm juba eksisteerib.',
	'GroupsAdded'				=> 'Rühm on edukalt lisatud.',
	'GroupsRenamed'				=> 'Rühm on edukalt ümber nimetatud.',
	'GroupsDeleted'				=> 'Rühm %1 eemaldati andmebaasist koos kõigi lehekülgedega.',
	'GroupsAdd'					=> 'Lisa uus rühm',
	'GroupsRename'				=> 'Nimeta rühm %1 ümber kui',
	'GroupsRenameInfo'			=> '* Märkus: muutus mõjutab kõiki lehekülgi, mis on sellele rühmale määratud.',
	'GroupsDelete'				=> 'Kas soovite kindlasti rühma %1 eemaldada?',
	'GroupsDeleteInfo'			=> '* Märkus: muutus mõjutab kõiki liikmeid, kes on sellele rühmale määratud.',
	'GroupsIsSystem'			=> 'Rühm %1 kuulub süsteemi ja seda ei saa eemaldada.',
	'GroupsStoreButton'			=> 'Salvesta rühmad',
	'GroupsEditInfo'			=> 'Rühmade loendi muutmiseks vali raadionupp.',

	'GroupAddMember'			=> 'Lisa liige',
	'GroupRemoveMember'			=> 'Eemalda liige',
	'GroupAddNew'				=> 'Lisa rühm',
	'GroupEdit'					=> 'Muuda rühma',
	'GroupDelete'				=> 'Eemalda rühm',

	'MembersAddNew'				=> 'Lisa uus liige',
	'MembersAdded'				=> 'Uus liige lisati rühma edukalt.',
	'MembersRemove'				=> 'Kas soovite kindlasti liikme %1 eemaldada?',
	'MembersRemoved'			=> 'Liige eemaldati rühmast.',

	// Statistics module
	'DbStatSection'				=> 'Andmebaasi statistika',
	'DbTable'					=> 'Tabel',
	'DbRecords'					=> 'Kirjed',
	'DbSize'					=> 'Suurus',
	'DbIndex'					=> 'Indeks',
	'DbTotal'					=> 'Kokku',

	'FileStatSection'			=> 'Failisüsteemi statistika',
	'FileFolder'				=> 'Kaust',
	'FileFiles'					=> 'Failid',
	'FileSize'					=> 'Suurus',
	'FileTotal'					=> 'Kokku',

	// Sysinfo module
	'SysInfo'					=> 'Versiooni informatsioon:',
	'SysParameter'				=> 'Parameeter',
	'SysValues'					=> 'Väärtused',

	'WackoVersion'				=> 'WackoWiki',
	'LastWackoUpdate'			=> 'Viimane uuendus',
	'ServerOS'					=> 'OS',
	'ServerName'				=> 'Serveri nimi',
	'WebServer'					=> 'Veebiserver',
	'HttpProtocol'				=> 'HTTP protokoll',
	'DbVersion'					=> 'Andmebaas',
	'SqlModesGlobal'			=> 'SQL režiimid üldised',
	'SqlModesSession'			=> 'SQL režiimid seansi kohta',
	'IcuVersion'				=> 'ICU',
	'PhpVersion'				=> 'PHP',
	'MemoryLimit'				=> 'Mälu',
	'UploadFilesizeMax'			=> 'Üleslaadimise maksimaalne failisuurus',
	'PostMaxSize'				=> 'Posti maksimaalne suurus',
	'MaxExecutionTime'			=> 'Maksimaalne täitmise aeg',
	'SessionPath'				=> 'Seansi tee',
	'PhpDefaultCharset'			=> 'PHP vaikeväärtus märgistik',
	'GZipCompression'			=> 'GZip tihendus',
	'PhpExtensions'				=> 'PHP laiendid',
	'ApacheModules'				=> 'Apache moodulid',

	// DB repair module
	'DbRepairSection'			=> 'Paranda andmebaasi',
	'DbRepair'					=> 'Paranda andmebaasi',
	'DbRepairInfo'				=> 'See skript suudab automaatselt leida ja parandada mõningaid levinud andmebaasi probleeme. Parandamine võib võtta aega, seega ole kannatlik.',

	'DbOptimizeRepairSection'	=> 'Paranda ja optimeeri andmebaasi',
	'DbOptimizeRepair'			=> 'Paranda ja optimeeri andmebaasi',
	'DbOptimizeRepairInfo'		=> 'See skript võib ka proovida andmebaasi optimeerida. See parandab mõnes olukorras jõudlust. Andmebaasi parandamine ja optimeerimine võib võtta kaua aega ning optimeerimise ajal on andmebaas lukus.',

	'TableOk'					=> 'Tabel %1 on korras.',
	'TableNotOk'				=> 'Tabel %1 ei ole korras. See annab järgmise vea: %2. See skript proovib seda tabelit parandada&hellip;',
	'TableRepaired'				=> 'Tabel %1 parandati edukalt.',
	'TableRepairFailed'			=> 'Tabeli %1 parandamine ebaõnnestus. <br>Viga: %2',
	'TableAlreadyOptimized'		=> 'Tabel %1 on juba optimeeritud.',
	'TableOptimized'			=> 'Tabel %1 optimeeriti edukalt.',
	'TableOptimizeFailed'		=> 'Tabeli %1 optimeerimine ebaõnnestus. <br>Viga: %2',
	'TableNotRepaired'			=> 'Mõningaid andmebaasi probleeme ei õnnestunud parandada.',
	'RepairsComplete'			=> 'Parandamised lõpetatud',

	// Inconsistencies module
	'InconsistenciesInfo'		=> 'Näita ja paranda vastuolusid, kustuta või määra orbitaalsed kirjed uuele kasutajale / väärtusele.',
	'Inconsistencies'			=> 'Vastuolud',
	'CheckDatabase'				=> 'Andmebaas',
	'CheckDatabaseInfo'			=> 'Kontrollib andmebaasis kirjete vastuolusid.',
	'CheckFiles'				=> 'Failid',
	'CheckFilesInfo'			=> 'Kontrollib hooletusse jäänud faile, faile millele failitabelis pole enam viidet jäänud.',
	'Records'					=> 'Kirjed',
	'InconsistenciesNone'		=> 'Andmete vastuolusid ei leitud.',
	'InconsistenciesDone'		=> 'Andmete vastuolud lahendatud.',
	'InconsistenciesRemoved'	=> 'Vastuolud eemaldatud',
	'Check'						=> 'Kontrolli',
	'Solve'						=> 'Lahenda',

	// Bad Behaviour module
	'BbInfo'					=> 'Tuvastab ja blokeerib soovitud veebiliited, keelab automatiseeritud spambottidel ligi pääseda.<br>Lisateabe saamiseks palun külasta %1 kodulehte.',
	'BbEnable'					=> 'Luba Bad Behaviour:',
	'BbEnableInfo'				=> 'Kõiki teisi seadeid saab muuta konfiguratsioonikaustas %1.',
	'BbStats'					=> 'Bad Behaviour on blokeerinud viimase 7 päeva jooksul %1 ligipääsukatset.',

	'BbSummary'					=> 'Kokkuvõte',
	'BbLog'						=> 'Logi',
	'BbSettings'				=> 'Seadistused',
	'BbWhitelist'				=> 'Valge nimekiri',

	// --> Log
	'BbHits'					=> 'Klikke',
	'BbRecordsFiltered'			=> 'Kuvatakse %2 kirjest %1, filtreeritud:',
	'BbStatus'					=> 'Staatus',
	'BbBlocked'					=> 'Blokeeritud',
	'BbPermitted'				=> 'Lubatud',
	'BbIp'						=> 'IP',
	'BbGetPost'					=> 'GET/POST',
	'BbUri'						=> 'URI',
	'BbRecordsAll'				=> 'Kuvatakse kõik %1 kirjet',
	'BbShow'					=> 'Näita',
	'BbIpDateStatus'			=> 'IP/Kuupäev/Staatus',
	'BbHeaders'					=> 'Päised',
	'BbEntity'					=> 'Ühik',

	'BbSearchPlaceholder'        => 'Otsi UA, URI, IP, host, support_key, staatus…',
	'BbFilterAnyCategory'        => 'Mis tahes kategooria',
	'BbFilterAnyMethod'          => 'Mis tahes meetod',
	'BbFilterAnyStatus'          => 'Mis tahes staatus',
	'BbFilterBlockedOnly'        => 'Ainult blokeeritud',
	'BbFilterPermittedOnly'      => 'Ainult lubatud',
	'BbFilterApply'              => 'Rakenda',
	'BbFilterClear'              => 'Tühjenda filtrid',
	'BbChipSearch'               => 'Otsi',
	'BbChipCategory'             => 'Kategooria',
	'BbChipMethod'               => 'Meetod',
	'BbChipStatus'               => 'Staatus',
	'BbChipRemove'               => 'Eemalda see filter',
	'BbFilterByCategory'         => 'Filtreeri selle kategooria järgi',
	'BbSearchBySupportKey'       => 'Otsi selle tugivõtme järgi',

	// === Check flag (operator-marked records, exempt from autodelete) ===
	'BbFilterAnyCheck'         => 'Mis tahes kontrolli staatus',
	'BbFilterCheckedOnly'      => 'Ainult kontrollitud',
	'BbFilterUncheckedOnly'    => 'Ainult kontrollimata',
	'BbChipCheck'              => 'Kontrolli staatus',
	'BbChecked'                => 'kontrollitud',
	'BbUnchecked'              => 'kontrollimata',
	'BbActionCheck'            => 'kontrolli',
	'BbActionUncheck'          => 'tühista kontroll',
	'BbRowChecked'             => 'Logikirje märgitud kontrollituks',
	'BbRowUnchecked'           => 'Logikirje kontroll tühistatud',
	'BbRowCheckedHint'         => 'See kirje on kontrollitud – vabastatud automaatsest puhastamisest',
	'BbRowUncheckedHint'       => 'Märgi see kirje, et see säiliks automaatsel puhastamisel',
	'BbBulkCheckSelected'      => 'Märgi kontrollituks',
	'BbBulkUncheckSelected'    => 'Tühista kontroll',
	'BbBulkChecked'            => '%1 kirjet märgiti kontrollituks',
	'BbBulkUnchecked'          => '%1 kirje kontroll tühistati',

	// --> Whitelist
	'BbOptionsSaved'			=> 'Valikud on salvestatud.',
	'BbWhitelistHint'			=> 'Asjatatu valge nimekirja lisamine AVAB sind rämpspostituse eest või põhjustab Bad Behaviour täieliku töövõimetuse! ÄRA LISA VALGE NIMEKIRJA, kui sa pole 100% KINDEL, et peaksid seda tegema.',
	'BbIpAddress'				=> 'IP aadress',
	'BbIpAddressInfo'			=> 'IP-aadress või CIDR vormingus aadressivahemikud, mis lisatakse valge nimekirja (üks rea kohta)',
	'BbUrl'						=> 'URL',
	'BbUrlInfo'					=> 'URL fragmendid, mis algavad sinu veebisaidi hostinime järel oleva /-ga (üks rea kohta)',
	'BbUserAgent'				=> 'Kasutajaagent',
	'BbUserAgentInfo'			=> 'User agent stringid, mis lisatakse valge nimekirja (üks rea kohta)',

	// --> Settings
	'BbSettingsUpdated'			=> 'Bad Behaviour seaded on uuendatud',
	'BbLogRequest'				=> 'HTTP päringute logimine',
	'BbLogVerbose'				=> 'Üksikasjalik',
	'BbLogNormal'				=> 'Tavaline (soovitatud)',
	'BbLogOff'					=> 'Ära logi (ei soovitata)',
	'BbSecurity'				=> 'Turvalisus',
	'BbStrict'					=> 'Range kontroll',
	'BbStrictInfo'				=> 'blokeerib rohkem rämpspostitust, kuid võib blokeerida ka mõned inimesed',
	'BbOffsiteForms'			=> 'Luba vormide postitamine teistest veebisaitidest',
	'BbOffsiteFormsInfo'		=> 'nõutav OpenID jaoks; suurendab vastuvõetava rämpspostituse hulka',
	'BbHttpbl'					=> 'http:BL',
	'BbHttpblInfo'				=> 'Bad Behaviour http:BL funktsioonide kasutamiseks peab sul olema %1',
	'BbHttpblKey'				=> 'http:BL juurdepääsuvõti',
	'BbHttpblThreat'			=> 'Minimaalne ohutase tase (soovitatav 25)',
	'BbHttpblMaxage'			=> 'Andmete maksimaalne vanus (soovitatav 30)',
	'BbReverseProxy'			=> 'Pöördproksi / koormuse tasakaalustaja',
	'BbReverseProxyInfo'		=> 'Kui kasutad Bad Behaviour pöördproksi, koormuse tasakaalustaja, HTTP kiirendaja, sisu vahemälu või sarnase tehnoloogia taga, luba pöördproksi valik.<br>' .
	'Kui sinu serveri ja avaliku Interneti vahel on kaks või enam pöördproksit, pead määramis nende kõikide proxy-serverite, koormuse tasakaalustajate jne IP-aadressivahemikud (CIDR vormingus). Vastasel juhul ei pruugi Bad Behaviour suuta määrata kliendi tegelikku IP-aadressi.<br>' .
	'Lisaks peavad sinu pöördproksiserverid määrama HTTP päises IP-aadressi Interneti kliendile, kelle päringu nad vastu võtsid. Kui sa päist ei määra, kasutatakse %1. Enamik proxy-servereid toetab juba X-Forwarded-For ja siis peaksid veenduma vaid, et see on sinu proxy-serverites lubatud. Muud levinud päiste nimed on %2 ja %3.',
	'BbReverseProxyEnable'		=> 'Luba pöördproksi',
	'BbReverseProxyHeader'		=> 'Päis, mis sisaldab Interneti kliendi IP-aadressi',
	'BbReverseProxyAddresses'	=> 'Sinu proxy-serverite IP-aadress või CIDR vormingus aadressivahemikud (üks rea kohta)',

	'BbBehavioral'           => 'Käitumise analüüs',
	'BbEnableBehavioral'     => 'Luba käitumise analüüs (sageduse anomaaliad, vahelduv UA/IP)',
	'BbEnableBehavioralInfo' => 'Jälgib päringute mustreid seansi kohta. Ohutu hoida lubatud.',
	'BbEnableFingerprinting' => 'Luba TLS/HTTP/2 sõrmejäljestust (JA3, H2, päiste järjekord)',
	'BbEnableFingerprintingInfo' => 'Blokeerib ainult teadaolevalt halvad sõrmejäljed. Nõuab enable_fingerprinting=true. Võib põhjustada väärpositiivseid tulemusi vanades brauserites või proxy-des.',
	'BbInspectJson'          => 'Kontrolli JSON päringute kehi rünnakute suhtes',
	'BbInspectJsonInfo'      => 'HOIATUS: lõhub AJAX/JSON API-sid (viki märgistus, koodilõigud põhjustavad väärpositiivseid tulemusi). Jäta VÄLJA.',
	'BbInspectMultipart'     => 'Kontrolli multipart/form-data kehi rünnakute suhtes',
	'BbInspectMultipartInfo' => 'HOIATUS: lõhtub failide üleslaadimise. Jäta VÄLJA.',

	'BbEnableClientHints'      => 'Luba Client Hints kontrolli',
	'BbEnableClientHintsInfo'  => 'Kontrollib Sec-CH-UA päiseid User-Agentiga võrreldes, et tuvastada võltsitud brauserid (Chrome 89+).',
	'BbEnableAgentic'          => 'Luba agentse käitumise tuvastamist',
	'BbEnableAgenticInfo'      => 'Tuvastab AI agentide mustrid: mõtle siis otsi, mittelineaarne navigatsioon, täpne sihtimine.',
	'BbStrictSearchEngines'    => 'Range otsingumootorid',
	'BbStrictSearchEnginesInfo' => 'Rakendab rangemaid kontrolle kinnitamata otsingumootori botidele (Googlebot, Bingbot, …) enne nende läbipääsu lubamist.',
	'BbEnableDynamicIp'        => 'Luba dünaamiliste IP-vahemike tootmist',
	'BbEnableDynamicIpInfo'    => 'Toob Google, Bing, OpenAI, Anthropic, Apple jt ametlikud IP-vahemikud (vahemällus 24 tundi, vananenud varu 7 päeva).',

	'BbAiCrawlers'           => 'AI Crawleri kontroll',
	'BbBlockUnverifiedAi'    => 'Blokeeri kinnitamata AI crawlerid',
	'BbBlockUnverifiedAiInfo' => 'Blokeerib AI crawlerid, mis ei läbi DNS/IP kontrolli (võltsitud botid).',
	'BbStrictAi'             => 'Range AI režiim (blokeeri ka kinnitatud, kuid mitte lubatud AI)',
	'BbStrictAiInfo'         => 'Blokeerib KÕIK AI crawlerid, mis pole lubatud loetelus, ka siis kui need on kinnitatud.',
	'BbAllowedAiCrawlers'    => 'Lubatud AI crawlerite tokenid (üks rea kohta)',
	'BbAllowedAiCrawlersInfo' => 'Tokenid: GPTBot, ClaudeBot, Google-Extended, PerplexityBot, Meta-ExternalAgent, Applebot-Extended, CCBot, ia_archiver',

	'BbDnsbl'                => 'DNSBL / http:BL',
	'BbDnsblEnabled'         => 'Luba DNSBL kontrollid',
	'BbDnsblLists'           => 'DNSBL loendid (üks rea kohta)',
	'BbDnsblListsInfo'       => 'Vaikimisi: zen.spamhaus.org, bl.spamcop.net',

	'BbRateLimits'           => 'Sageduse piiramine',
	'BbRateLimitEnabled'     => 'Luba sageduse piiramine',
	'BbRateGlobalRequests'   => 'Ülemaailmsed päringud akna kohta',
	'BbRateGlobalWindow'     => 'Ülemaailmne aknaperiood (sekundites)',
	'BbRatePerMinuteRequests'=> 'Päringud minutis',
	'BbRatePerMinuteWindow'  => 'Minuti aknaperiood (sekundites)',
	'BbRatePostRequests'     => 'POST päringud akna kohta',
	'BbRatePostWindow'       => 'POST aknaperiood (sekundites)',
	'BbRateLoginRequests'    => 'Sisselogimispäringud akna kohta',
	'BbRateLoginWindow'      => 'Sisselogimise aknaperiood (sekundites)',

	'BbChallenge'            => 'Väljakutse süsteem',
	'BbChallengeEnabled'     => 'Luba väljakutseid',
	'BbChallengeProvider'    => 'Väljakutse teenusepakkuja',
	'BbChallengeSiteKey'     => 'Saidi võti',
	'BbChallengeSecretKey'   => 'Salajane võti',
	'BbRecaptchaMinScore'    => 'reCAPTCHA v3 minimaalne skoor',

	'BbPerformance'          => 'Jõudlus',
	'BbSkipExtensions'       => 'Jäta laiendused vahele (üks rea kohta)',
	'BbSkipPaths'            => 'Jäta teeprefiksid vahele (üks rea kohta)',

	'BbGeoip'                => 'GeoIP / ASN blokeerimine',
	'BbGeoipEnabled'         => 'Luba GeoIP päringuid',
	'BbGeoipDbPath'          => 'MaxMind DB tee',
	'BbBlockedCountries'     => 'Blokeeritud riigid (ISO koodid, üks rea kohta)',
	'BbBlockedAsns'          => 'Blokeeritud ASN-id (üks rea kohta)',

	'BbBlockPage'                  => 'Blokeerimisleht',
	'BbShowDetailedBlockPage'      => 'Näita üksikasjalikku blokeerimislehte',
	'BbShowDetailedBlockPageInfo'  => 'Näita blokeerimislehel põhjust, päringu URI-d ja tehnilist tugivõtit. Soovitatav tootmiseks.',
	'BbShowContactInfo'            => 'Näita blokeerimislehel kontaktteavet',
	'BbShowContactInfoInfo'        => 'Näita blokeerimislehel administraatori e-posti (mõjuva ainult siis, kui üksikasjalik blokeerimisleht on lubatud).',
	'BbSettingsSaveFailed'         => 'Bad Behaviour seadete salvestamine ebaõnnestus',

	// === Basic section ===
	'BbBasicSection'      => 'Põhiseaded',
	'BbAdvancedSection'   => 'Täpsemad seaded',
	'BbAdvancedHint'      => 'Enamikul operaatoritest ei ole vaja neid muuta.',

	// === Basic knobs ===
	'BbPreset'            => 'Boti eelseade',
	'BbPresetInfo'        => 'Milliseid botte tuvastada. "minimaalne" (vaikimisi) on kiireim; "täielik" on kõige põhjalikum.',
	'BbStrictness'        => 'Blokeerimise seisukoht',
	'BbStrictnessInfo'    => 'jälgimisrežiim ainult logib ega blokeeri midagi; tavaline blokeerib kinnitatud ründajad; range blokeerib agressiivselt.',
	'BbLoggingMode'       => 'Logimine',
	'BbLoggingModeInfo'   => 'Tavaline (soovitatud), üksikasjalik (logib iga päringu), väljas',
	'BbLogModeNormal'     => 'Tavaline',
	'BbLogModeVerbose'    => 'Üksikasjalik',
	'BbLogModeOff'        => 'Väljas',
	'BbBehindProxy'       => 'Sait asub pöördproksi või CDN taga',
	'BbBehindProxyInfo'   => 'Luba, kui sinu taga on Cloudflare, AWS, GCP, Fastly jne. Pead lisama proxy IP-vahemikud täpsemate seadete all – ilma nendeta ei saa tegelikke kliendi IP-aadresseid määrata.',

	// === Advanced section headers ===
	'BbAdvCore'           => 'Tuum',
	'BbAdvReverseProxy'   => 'Pöördproksi',
	'BbAdvAiCrawlers'     => 'AI crawlerid',
	'BbAdvBotCategories'  => 'Boti kategooriad',
	'BbAdvDnsVerification'=> 'DNS kontroll',
	'BbAdvRateLimits'     => 'Sageduse piiramine',
	'BbAdvHeadDetection'  => 'HEAD päringute tuvastamine',
	'BbAdvAssetScraping'  => 'Varude kraapimise tuvastamine',
	'BbAdvDynamicIp'      => 'Dünaamilised IP-vahemikud',
	'BbAdvOnDemandRefresh'=> 'Nõudepõhine IP uuendus',
	'BbAdvHttpbl'         => 'Project Honeypot http:BL',
	'BbAdvDnsbl'          => 'DNSBL',
	'BbAdvChallenge'      => 'Väljakutse / CAPTCHA',
	'BbAdvPerformance'    => 'Jõudlus',
	'BbAdvGeoip'          => 'GeoIP / ASN blokeerimine',
	'BbAdvFingerprints'   => 'TLS / HTTP/2 sõrmejäljed',
	'BbAdvCustomRules'    => 'Kohandatud reeglid',
	'BbAdvBlockPage'      => 'Blokeerimisleht',

	// === on_demand_ip_refresh cloud providers ===
	'BbCloudProviderAws'        => 'AWS',
	'BbCloudProviderCloudflare' => 'Cloudflare',
	'BbCloudProviderFastly'     => 'Fastly',
	'BbCloudProviderGcp'        => 'Google Cloud',
	'BbCloudProvidersInfo'      => 'Piira nõudepõhine uuendus kindlate teenusepakkujatega. Tühi = kõik neli.',

	// === Log retention ===
	'BbAdvLogRetention'              => 'Logi säilitamine',
	'BbLogRetentionEnabled'          => 'Luba logi automaatne puhastamine',
	'BbLogRetentionEnabledInfo'      => 'Kustutab perioodiliselt logi read, mis on vanemad kui säilitamisaken. Soovitatav saitidele, kus pole cron juurdepääsu.',
	'BbLogRetentionMaxAgeDays'       => 'Säilitamisaken (päevad)',
	'BbLogRetentionMaxAgeDaysInfo'   => 'Sellest vanemad read kustutatakse. Vaikimisi: 7. Tavalised väärtused: 7, 14, 30, 90.',
	'BbLogRetentionMaxRows'          => 'Maksimaalne ridade arv (0 = piiranguta)',
	'BbLogRetentionMaxRowsInfo'      => 'Kui määratud, kustutatakse vanimad read alati, kui tabel ületab selle suuruse, sõltumata vanusest. Kasulik suure liiklusega saitidele.',
	'BbLogRetentionProbability'       => 'Tõenäosuse nimetaja (1 juhusest N-st)',
	'BbLogRetentionProbabilityInfo'   => 'N päringust 1 kontrollib vananenud hõlme. Suurem väärtus = väiksem andmebaasi koormus. Vaikimisi: 1000.',
	'BbLogRetentionMinInterval'      => 'Minimaalne puhastustevaheline aeg (sekundites)',
	'BbLogRetentionMinIntervalInfo'  => 'Puhastamise sageduse alampiir. Vaikimisi: 21600 (6 tundi).',
	'BbLogRetentionLockTtl'          => 'Puhastamise luku TTL (sekundites)',
	'BbLogRetentionLockTtlInfo'      => 'Kui kaua hoitakse puhastamise lukku. Vaikimisi: 600 (10 minutit).',

	// === misc new fields ===
	'BbDnsVerificationEnabled'  => 'Luba DNS kontroll',
	'BbDnsVerificationInfo'     => 'Kontrollib botide väiteid (nt Googlebot) pöörd-DNS päringuga. Tabab võltsitud botte.',
	'BbDnsTimeoutMs'            => 'DNS päringu ajapiirang (ms)',
	'BbDnsPositiveTtl'          => 'Positiivse vahemälu TTL (sekundites)',
	'BbDnsNegativeTtl'          => 'Negatiivse vahemälu TTL (sekundites)',
	'BbDnsRequireForward'       => 'Nõua edasist kinnitust (PTR + A kirje vastavus)',
	'BbDnsRequireForwardInfo'   => 'Tabab PTR võltsimise, kuid lisab viivitust ja IPv6 väärpositiivsuse riski.',

	'BbHeadRefererExemptPaths'  => 'HEAD erandid teed (üks rea kohta)',
	'BbHeadRefererExemptInfo'   => 'Teed, kus HEAD ilma Refererita on lubatud (nt /api/, /wp-json/).',

	'BbAssetExtensionsLabel'    => 'Kaitset vajavad varude laiendused (üks rea kohta)',
	'BbAssetExtensionsInfo'     => 'Failitüübid, mida jälgitakse otsese kraapimise suhtes ilma lehekülje laadimiseta.',

	'BbOnDemandBotIds'          => 'Uuendatavad boti ID-d (tühi = kõik)',
	'BbOnDemandBotIdsInfo'      => 'Piira uuendus kindlate botidega. Jäta tühjaks, et uuendada kõik registreeritud botid.',
	'BbOnDemandProbability'     => 'Tõenäosuse nimetaja (1 juhusest N-st)',
	'BbOnDemandMinAge'          => 'Minimaalne vahemälu vanus (sekundites)',
	'BbOnDemandLockTtl'         => 'Luku TTL (sekundites)',
	'BbOnDemandCacheTtl'        => 'Vahemälu TTL (sekundites)',
	'BbOnDemandFeedTimeout'     => 'Kanali tootmise ajapiirang (sekundites)',

	'BbDynamicIpTtl'            => 'Vahemälu TTL (sekundites)',
	'BbDynamicIpFeeds'          => 'Uuendatavad kanalid (üks rea kohta)',

	// === Time-window selector / dashboards ===
	'BbLastSeen'             => 'Viimati nähtud',
	'BbSeverity'             => 'Raskusaste',
	'BbStatusBreakdown'      => 'Staatuste jaotus',
	'BbBotBreakdown'         => 'Botide jaotus',
	'BbTopBlocked'           => 'Enim blokeeritud IP-d',
	'BbGeoSummary'           => 'Geograafiline kokkuvõte',
	'BbCountry'              => 'Riik',
	'BbAsn'                  => 'ASN',
	'BbVerifiedPct'          => 'Kinnitatud %',
	'BbNoData'               => 'Valitud akna kohta pole andmeid',
	'BbCategory'             => 'Kategooria',
	'BbResponseTime'         => 'Vastuse aeg',
	'BbDateCol'              => 'Aeg / IP / Staatus',
	'BbSelectRow'            => 'Vali rida',

	// === Active-filter chips ===
	'BbChipSlow'             => 'Ainult aeglased',
	'BbChipDate'             => 'Kuupäevavahemik',
	'BbChipResolved'         => 'Lahendatud',
	'BbChipStatusCode' => 'Staatuskood',
	'BbChipIp'         => 'IP',
	'BbChipUa'         => 'UA',
	'BbChipUri'        => 'URI',
	'BbChipJa3'        => 'JA3',
	'BbChipAsn'        => 'ASN',
	'BbChipCountry'    => 'Riik',

	// === Manage view additions ===
	'BbViewHeaders'          => 'Vaata päiseid',
	'BbViewBody'             => 'Vaata keha',
	'BbViewContentLabel'     => 'Sisu',
	'BbViewModeFull'         => 'Täielik (alati nähtav)',
	'BbViewModeTeaser'       => 'Teaser (klõpsa lahtendamiseks)',
	'BbViewModeHidden'       => 'Peidetud (näita nõudmisel)',
	'BbHide'                 => 'peida',
	'BbChars'                => 'märke',

	// === Custom rules ===
	'BbCustomRules'                => 'Kohandatud reeglid',
	'BbCustomRulesLabel'           => 'Kohandatud reeglid (üks JSON objekt rea kohta)',
	'BbCustomRulesInfo'            => 'Iga rida on JSON objekt võtmetega: type (ip|ua_regex|ua_contains|asn|country|header), value, action (allow|block|challenge|log) ja id. Näide: {"type":"ua_regex","value":"/Googlebot/i","action":"log","id":"audit_googlebot"}',

	// === Body scan ===
	'BbBodyScanSkipFields'         => 'Kehakontrolli vahele jäetavad väljad',
	'BbBodyScanSkipFieldsInfo'     => 'Üks välja nimi rea kohta. Loetletud väljad jäetakse SQL/XSS kehakontrolli ajal vahele.',

	// === Advanced filters ===
	'BbAdvancedFilters'     => 'Täpsemad filtrid',
	'BbDateFrom'            => 'Alates',
	'BbDateTo'              => 'Kuni',
	'BbJa3'                 => 'JA3 räsi',
	'BbSlowOnly'            => 'Ainult aeglased päringud (>1 s)',

	// === Resolved workflow ===
	'BbResolvedActive'      => 'Ainult aktiivsed',
	'BbResolvedOnly'        => 'Ainult lahendatud',
	'BbResolvedAll'         => 'Aktiivsed + lahendatud',
	'BbResolved'            => 'lahendatud',
	'BbActionResolve'       => 'lahenda',
	'BbActionUnresolve'     => 'tühista lahendus',
	'BbRowResolved'         => 'Logikirje märgitud lahendatuks',
	'BbRowUnresolved'       => 'Logikirje lahendus tühistatud',

	// === Bulk actions ===
	'BbBulkDeleteSelected'      => 'Kustuta valitud',
	'BbBulkWhitelistSelected'   => 'Lisa IP-d valge nimekirja',
	'BbBulkResolveSelected'     => 'Märgi lahendatuks',
	'BbBulkUnresolveSelected'   => 'Märgi lahendamatuks',
	'BbBulkHint'                => 'Märgi esmalt read ja seejärel klõpsa tegevust.',
	'BbNoItemsSelected'         => 'Midagi pole valitud',
	'BbBulkDeleted'             => 'Kustutati %1 logikirjet',
	'BbBulkWhitelisted'         => 'Lisati %1 IP-d valge nimekirja',
	'BbBulkResolved'            => '%1 kirjet märgiti lahendatuks',
	'BbBulkUnresolved'          => '%1 kirjet märgiti lahendamatuks',
	'BbMarkAll'                 => 'Märgi kõik selle lehe read',
	'BbMarkNone'                => 'Tühista kõigi ridade märgistus',

	'BbBulkFailed'              => 'Valitud ridu ei õnnestunud uuendada. Kontrolli andmebaasi või proovi uuesti.',
	'BbBulkWhitelistedNone'     => 'Uusi IP-sid ei lisatud – kõik valitud IP-d olid juba valges nimekirjas.',

	// === Verified badge ===
	'BbVerified'             => 'kinnitatud',
	'BbUnverified'           => 'kinnitamata',

	// === ResultCode enum mapping (BbStatus_<code>) ===
	'BbStatus_allowed'                    => 'Päring lubatud',
	'BbStatus_blocked.bot'                => 'Tuntud bot blokeeritud',
	'BbStatus_blocked.ai_crawler'         => 'AI crawler blokeeritud',
	'BbStatus_blocked.seo_crawler'        => 'SEO crawler blokeeritud',
	'BbStatus_blocked.malicious_ua'       => 'Kahtlane User-Agent',
	'BbStatus_blocked.attack_pattern'     => 'Ründemustruktuur tuvastatud',
	'BbStatus_blocked.dnsbl'              => 'DNSBL vastavus',
	'BbStatus_blocked.httpbl'             => 'http:BL vastavus',
	'BbStatus_blocked.behavioral'         => 'Käitumise anomaalia',
	'BbStatus_blocked.fingerprint'        => 'Halb sõrmejälje',
	'BbStatus_blocked.rate_limit'         => 'Sageduse piirang ületatud',
	'BbStatus_blocked.custom_rule'        => 'Kohandatud reegli vastavus',
	'BbStatus_blocked.geoip'              => 'GeoIP blokeerimine',
	'BbStatus_blocked.residential_proxy'  => 'Elamu proxy blokeeritud',
	'BbStatus_challenge.required'         => 'Väljakutse nõutav',
	'BbStatus_challenge.failed'           => 'Väljakutse ebaõnnestus',
	'BbStatus_error.internal'             => 'Sisemine viga',
	'BbStatus_error.configuration'        => 'Seadistamise viga',

	// === Time-window tabs ===
	'BbWindow24h' => 'Viimased 24 tundi',
	'BbWindow7d'  => 'Viimased 7 päeva',
	'BbWindow30d' => 'Viimased 30 päeva',
	'BbWindowAll' => 'Kõik ajad',

	// === Preset dropdown ===
	'BbPresetMinimal'        => 'Minimaalne (vaikimisi)',
	'BbPresetFull'           => 'Täielik',
	'BbPresetVerifiedOnly'   => 'Ainult kinnitatud',
	'BbPresetNoAi'           => 'Ilma AI-ta',
	'BbPresetNoSeo'          => 'Ilma SEO-ta',
	'BbPresetEuOnly'         => 'Ainult EL',
	'BbPresetHumanOnly'      => 'Ainult inimesed',
	'BbPresetCustom'         => 'Kohandatud',

	// === Strictness dropdown ===
	'BbStrictnessMonitorOnly' => 'Ainult jälgimine',
	'BbStrictnessNormal'      => 'Tavaline',
	'BbStrictnessStrict'      => 'Range',

	// === Challenge provider dropdown ===
	'BbChallengeProviderBuiltin'   => 'Sisseehitatud (PoW)',
	'BbChallengeProviderHcaptcha'  => 'hCaptcha',
	'BbChallengeProviderRecaptcha' => 'reCAPTCHA v3',
	'BbChallengeProviderTurnstile' => 'Cloudflare Turnstile',

	// === Head Request Detection (newly translated form labels) ===
	'BbEnableHeadRequest'        => 'Luba HEAD päringu tuvastamine',
	'BbHeadRequireReferer'       => 'Nõua HEAD päringul Refererit',
	'BbHeadFloodThreshold'       => 'Üleujutuse lävend (seansi kohta)',
	'BbHeadProbeThreshold'       => 'Sondimise lävend (IP kohta / 5 min)',

	// === Asset Scraping (newly translated form labels) ===
	'BbEnableAssetScraping'        => 'Luba varude kraapimise tuvastamine',
	'BbAssetNoRefererThreshold'    => 'Refererita lävend (IP kohta / tund)',
	'BbAssetOnlySessionThreshold'  => 'Ainult varudega seansi lävend',
	'BbAssetPatternThreshold'      => 'Järjestikuse mustri lävend (IP kohta / 5 min)',

	// === Dynamic IP Ranges ===
	'BbEnableDynamicIpRanges' => 'Luba dünaamilised IP-vahemikud',

	// === On-demand IP Refresh ===
	'BbEnableOnDemandRefresh'    => 'Luba nõudepõhine uuendus',
	'BbOnDemandRefreshInfo'      => 'Uuendab IP-vahemiku vahemällu päringute käigus. Kasuta siis, kui sul pole cron juurdepääsu.',
	'BbOnDemandBotIdsPlaceholder' => 'googlebot, gptbot, claude…',

	// === Fingerprint field labels ===
	'BbFpBadJa3'          => 'Halb JA3',
	'BbFpBadH2'           => 'Halb H2',
	'BbFpBotHeaderOrders' => 'Boti päiste järjekorrad',
	'BbFpExpectedJa3'     => 'Oodatav JA3',

	// === Bot category list titles + hint ===
	'BbListBlocked'   => 'Blokeeritud',
	'BbListChallenge' => 'Väljakutse (CAPTCHA)',
	'BbListLogOnly'   => 'Ainult logi (rakendamiseta)',
	'BbListAllowed'   => 'Selgelt lubatud',
	'BbListHint'      => 'Selles loetelus olevate kategooriate puhul rakendatakse tegevus sõltumata kategooria vaikeväärtusest.',

	// === Bot category dropdown labels (manage filter) ===
	'BbCatSearchEngine'    => 'Otsingumootor',
	'BbCatAiCrawler'       => 'AI crawler',
	'BbCatSocialCrawler'   => 'Sotsiaalmeedia crawler',
	'BbCatSeoCrawler'      => 'SEO crawler',
	'BbCatArchiveCrawler'  => 'Arhiivi crawler',
	'BbCatMonitoring'      => 'Jälgimine',
	'BbCatFeedReader'      => 'Kanali lugeja',
	'BbCatShoppingCrawler' => 'Ostu crawler',
	'BbCatCloudInfra'      => 'Pilveinfrastruktuur',
	'BbCatSecurityScanner' => 'Turvalisusskanner',
	'BbCatResidentialProxy'=> 'Elamu proxy',
	'BbCatMalicious'       => 'Kahtlane',
	'BbCatUnknown'         => 'Tundmatu',

	// === Placeholders ===
	'BbJa3Placeholder' => '32 märgi räsi',

	// === Summary severity group labels ===
	'BbSevAttackPatterns' => 'Ründemustrid',
	'BbSevChallenges'     => 'Välja antud väljakutsed',
	'BbSevPermitted'      => 'Lubatud',
	'BbSevErrors'         => 'Vead',

	// === Summary table column (was used but missing from set) ===
	'BbCategories' => 'Kategooriad',

	'BbResultBreakdown'    => 'Tulemuste jaotus',
	'BbBreakdownBlocked'   => 'Blokeeritud',
	'BbBreakdownMonitored' => 'Jälgitud',
	'BbBreakdownAllowed'   => 'Lubatud',
	'BbViewAllInLog'       => 'Vaata kõiki logis',
	'BbAllowedHintVerbose' => 'Lubatud liiklus logitakse ainult siis, kui üksikasjalik logimine on lubatud. Lülita seadetes logging_mode=verbose, et näha, mis läbib süsteemi.',


// Mail queue operational messages
	'tool_mailqueue' => [
		'name' => 'Postijärjekord',
		'title' => 'Postijärjekorra seisund',
	],
	'MailQueueCliHint' => 'Käivita %1 cron-i või systemd kaudu, et järjekord tühjaks töödelda. Enne sünkroonse kohaletoimetamise juurde naasmist keela uute sõnumite järjekorda lisamine ja töötle kogunenud sõnumid.',
	'MailQueueAsync' => 'Asünkroonne kohaletoimetamine:',
	'MailQueueOldest' => 'Vanim ootel sõnum (UTC):',
	'MailQueueWorkers' => 'Tööprotsessid',
	'MailQueueNoWorkers' => 'Ükski tööprotsess pole veel käivitumisest teatanud. Järjekorra pikkus üksi ei tõesta, et kohaletoimetamine töötab korralikult.',
	'MailQueueWorker' => 'Tööprotsess',
	'MailQueueStopped' => 'Peatatud (UTC)',
	'MailQueueLastResult' => 'Viimane tulemus',
	'MailQueueRecent' => 'Hiljutised sõnumid',
	'MailQueueEmpty' => 'Järjekord on tühi.',
	'MailQueueAttempts' => 'Katsed',
	'MailQueueErrorClass' => 'Veaklass',
	'MailQueueRetryNow' => 'Tagasi järjekorda',
	'MailQueueRetryDone' => 'Sõnum pandi tagasi järjekorda. Halduspaneelist ei saadetud ühtki e-kirja.',
	'MailQueueDeleteDone' => 'Lõppolekus oleva sõnumi metaandmed kustutati.',
	'MailQueueActionFailed' => 'Järjekorra toiming ebaõnnestus, kuna sõnumi olek muutus või toiming pole lubatud.',
	'MailQueueEnable' => 'Pane väljaminev post järjekorda:',
	'MailQueueEnableInfo' => 'Salvesta väljaminev post CLI tööprotsessi jaoks, selle asemel et saata see külastaja päringu ajal. Käivita tööprotsess enne selle valiku lubamist.',
	'TestEmailQueued' => 'Testkiri pandi järjekorda.<br>Selle kohaletoimetamiseks käivita postijärjekorra tööprotsess.',
	'MassemailQueued' => 'Masskiri pandi järjekorda',
	'MailQueueDigestInterval' => 'Jälgimise kokkuvõtte intervall sekundites (0 = kohene kohaletoimetamine):',
];