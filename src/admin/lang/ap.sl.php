<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$ap_translation = [

	'CategoryArray'		=> [
		'basics'		=> 'Osnovne funkcije',
		'preferences'	=> 'Nastavitve',
		'content'		=> 'Vsebina',
		'users'			=> 'Uporabniki',
		'maintenance'	=> 'Vzdrževanje',
		'messages'		=> 'Sporočila',
		'extension'		=> 'Razširitev',
		'database'		=> 'Baza podatkov',
	],

	// Admin panel
	'AdminPanel'				=> 'Skrbniška nadzorna plošča',
	'RecoveryMode'				=> 'Način okrevanja',
	'Authorization'				=> 'Avtorizacija',
	'AuthorizationTip'			=> 'Vnesite skrbniško geslo (preverite, da brskalnik dovoljuje piškotke).',
	'NoRecoveryPassword'		=> 'Skrbniško geslo ni določeno!',
	'NoRecoveryPasswordTip'		=> 'Opomba: Odsotnost skrbniškega gesla je grožnja varnosti! Vnesite zgoščeno vrednost gesla v konfiguracijsko datoteko in znova zaženite program.',

	'ApDevNologinBlocked'		=> 'Dostop je blokiran: AP_DEV_NOLOGIN je vklopljen v admin.php, vendar zahteva ni prišla z lokalnega gostitelja (127.0.0.1, ::1 ali localhost). To je zastavica samo za razvoj in mora biti v produkciji izklopljena. V admin.php nastavite <code>AP_DEV_NOLOGIN = 0</code>, da obnovite dostop.',
	'ApDevNologinBlockedLog'	=> '!!! VARNOST: %1 je vklopljen, vendar je bil admin.php odprt z naslova, ki ni lokalni gostitelj (%2). Dostop do skrbniške plošče je bil blokiran.',

	'ErrorLoadingModule'		=> 'Napaka pri nalaganju skrbniškega modula %1: ne obstaja.',

	'ApHomePage'				=> 'Domovna stran',
	'ApHomePageTip'				=> 'Odprite domovno stran, sistema za upravljanje ne zapustite',
	'ApLogOut'					=> 'Odjava',
	'ApLogOutTip'				=> 'Zapustite sistem za upravljanje',

	'TimeLeft'					=> 'Preostali čas: %1 minut(a/e)',
	'TimeLeftInfinity'			=> 'Preostali čas: %1 (razhroščevalni način)',
	'ApVersion'					=> 'različica',

	'SiteOpen'					=> 'Odpri',
	'SiteOpened'				=> 'mesto odprto',
	'SiteOpenedTip'				=> 'Mesto je odprto',
	'SiteClose'					=> 'Zapri',
	'SiteClosed'				=> 'mesto zaprto',
	'SiteClosedTip'				=> 'Mesto je zaprto',

	'System'					=> 'Sistem',

	// Generic
	'Cancel'					=> 'Prekliči',
	'Add'						=> 'Dodaj',
	'Edit'						=> 'Uredi',
	'Remove'					=> 'Odstrani',
	'Enabled'					=> 'Omogočeno',
	'Disabled'					=> 'Onemogočeno',
	'None'						=> 'brez',
	'Mandatory'					=> 'Obvezno',
	'Admin'						=> 'Skrbnik',
	'Min'						=> 'Najmanj',
	'Max'						=> 'Največ',

	'MiscellaneousSection'		=> 'Razno',
	'MainSection'				=> 'Splošne možnosti',

	'DirNotWritable'			=> 'Mapa %1 ni zapisljiva.',
	'FileNotWritable'			=> 'Datoteka %1 ni zapisljiva.',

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
		'name'		=> 'Osnovno',
		'title'		=> 'Osnovne nastavitve',
	],

	// Config Appearance module
	'config_appearance'		=> [
		'name'		=> 'Videz',
		'title'		=> 'Nastavitve videza',
	],

	// Config Email module
	'config_email'		=> [
		'name'		=> 'E-pošta',
		'title'		=> 'Nastavitve e-pošte',
	],

	// Config Syndication module
	'config_syndication'		=> [
		'name'		=> 'Syndikacija',
		'title'		=> 'Nastavitve syndikacije',
	],

	// Config Filter module
	'config_filter'		=> [
		'name'		=> 'Filter',
		'title'		=> 'Nastavitve filtra',
	],

	// Config Formatter module
	'config_formatter'		=> [
		'name'		=> 'Oblika',
		'title'		=> 'Možnosti oblikovanja',
	],

	// Config Notifications module
	'config_notifications'		=> [
		'name'		=> 'Obvestila',
		'title'		=> 'Nastavitve obvestil',
	],

	// Config Pages module
	'config_pages'		=> [
		'name'		=> 'Strani',
		'title'		=> 'Strani in parametri mesta',
	],

	// Config Permissions module
	'config_permissions'		=> [
		'name'		=> 'Dovoljenja',
		'title'		=> 'Nastavitve dovoljenj',
	],

	// Config Security module
	'config_security'		=> [
		'name'		=> 'Varnost',
		'title'		=> 'Nastavitve varnostnih podsistemov',
	],

	// Config System module
	'config_system'		=> [
		'name'		=> 'Sistem',
		'title'		=> 'Sistemske možnosti',
	],

	// Config Upload module
	'config_upload'		=> [
		'name'		=> 'Nalaganje',
		'title'		=> 'Nastavitve prilog',
	],

	// Deleted module
	'content_deleted'		=> [
		'name'		=> 'Izbrisano',
		'title'		=> 'Na novo izbrisana vsebina',
	],

	// Menu module
	'content_menu'		=> [
		'name'		=> 'Meni',
		'title'		=> 'Dodaj, uredi ali odstrani privzete elemente menija',
	],

	// DB Backup module
	'db_backup'		=> [
		'name'		=> 'Varnostna kopija',
		'title'		=> 'Shranjevanje podatkov',
	],

	// DB Repair module
	'db_repair'		=> [
		'name'		=> 'Popravilo',
		'title'		=> 'Popravilo in optimizacija baze podatkov',
	],

	// DB Restore module
	'db_restore'		=> [
		'name'		=> 'Obnova',
		'title'		=> 'Obnavljanje podatkov iz varnostne kopije',
	],

	// Dashboard module
	'main'		=> [
		'name'		=> 'Glavni meni',
		'title'		=> 'Skrbništvo WackoWiki',
	],

	// Inconsistencies module
	'maint_inconsistencies'		=> [
		'name'		=> 'Neskladja',
		'title'		=> 'Popravljanje neskladij v podatkih',
	],

	// Data Synchronization module
	'maint_resync'		=> [
		'name'		=> 'Sinhronizacija podatkov',
		'title'		=> 'Sinhronizacija podatkov',
	],

	// Mass email module
	'massemail'		=> [
		'name'		=> 'Množična e-pošta',
		'title'		=> 'Množična e-pošta',
	],

	// System message module
	'messages'		=> [
		'name'		=> 'Sistemsko sporočilo',
		'title'		=> 'Sistemska sporočila',
	],

	// System Info module
	'system_info'		=> [
		'name'		=> 'Podatki o sistemu',
		'title'		=> 'Informacije o sistemu',
	],

	// System log module
	'system_log'		=> [
		'name'		=> 'Sistemski dnevnik',
		'title'		=> 'Dnevnik sistemskih dogodkov',
	],

	// Statistics module
	'system_statistics'		=> [
		'name'		=> 'Statistika',
		'title'		=> 'Prikaži statistiko',
	],

	// Bad Behaviour module
	'tool_badbehaviour'		=> [
		'name'		=> 'Slabo vedenje',
		'title'		=> 'Slabo vedenje',
	],

	// Registration Approval module
	'user_approve'		=> [
		'name'		=> 'Odobri',
		'title'		=> 'Odobritev registracije uporabnika',
	],

	// Groups module
	'user_groups'		=> [
		'name'		=> 'Skupine',
		'title'		=> 'Upravljanje skupin',
	],

	// User module
	'user_users'		=> [
		'name'		=> 'Uporabniki',
		'title'		=> 'Upravljanje uporabnikov',
	],

	// Main module
	'MainNote'					=> 'Opomba: Priporočamo, da med skrbniškim vzdrževanjem dostop do mesta začasno blokirate.',

	'PurgeSessions'				=> 'Izprazni',
	'PurgeSessionsTip'			=> 'Izprazni vse seje',
	'PurgeSessionsConfirm'		=> 'Ali res želite izprazniti vse seje? Vsi uporabniki bodo odjavljeni.',
	'PurgeSessionsExplain'		=> 'Izprazni vse seje. Vsi uporabniki bodo odjavljeni s praznjenjem tabele auth_token.',
	'PurgeSessionsDone'			=> 'Seje so bile uspešno izpraznjene.',

	// Basic settings
	'BasicSettingsInfo'			=> '',
	'BasicSettingsUpdated'		=> 'Osnovne nastavitve so posodobljene',
	'LogBasicSettingsUpdated'	=> 'Posodobljene osnovne nastavitve',

	'SiteName'					=> 'Ime mesta:',
	'SiteNameInfo'				=> 'Naslov tega mesta. Pojavi se v naslovu brskalnika, glavi teme, obvestilih po e-pošti itd.',
	'SiteDesc'					=> 'Opis mesta:',
	'SiteDescInfo'				=> 'Dopolnilo naslova mesta, ki se pojavi v glavi strani. V nekaj besedah pojasni, o čem je to mesto.',
	'AdminName'					=> 'Skrbnik mesta:',
	'AdminNameInfo'				=> 'Uporabniško ime osebe, ki je odgovorna za celotno podporo mesta. To ime se ne uporablja za določanje pravic dostopa, vendar je zaželeno, da se ujema z imenom glavnega skrbnika mesta.',

	'LanguageSection'			=> 'Jezik',
	'DefaultLanguage'			=> 'Privzeti jezik:',
	'DefaultLanguageInfo'		=> 'Določa jezik sporočil, ki so prikazana neregistriranim gostom, ter nastavitve lokacije.',
	'MultiLanguage'				=> 'Podpora več jezikov:',
	'MultiLanguageInfo'			=> 'Omogočite izbiro jezika za vsako stran posebej.',
	'AllowedLanguages'			=> 'Dovoljeni jeziki:',
	'AllowedLanguagesInfo'		=> 'Priporočamo, da izberete le jezike, ki jih želite uporabljati, sicer so izbrani vsi jeziki.',

	'CommentSection'			=> 'Komentarji',
	'AllowComments'				=> 'Dovoli komentarje:',
	'AllowCommentsInfo'			=> 'Omogočite komentarje gostom ali registriranim uporabnikom ali jih onemogočite za celotno mesto.',
	'SortingComments'			=> 'Razvrščanje komentarjev:',
	'SortingCommentsInfo'		=> 'Spremeni vrstni red prikaza komentarjev strani, tako da je na vrhu najnovejši ali najstarejši komentar.',
	'CommentsOffset'			=> 'Stran komentarjev:',
	'CommentsOffsetInfo'		=> 'Stran komentarjev, ki je privzeto prikazana',

	'ToolbarSection'			=> 'Orodna vrstica',
	'CommentsPanel'				=> 'Panel komentarjev:',
	'CommentsPanelInfo'			=> 'Privzeto prikazovanje komentarjev na dnu strani.',
	'FilePanel'					=> 'Panel datotek:',
	'FilePanelInfo'				=> 'Privzeto prikazovanje prilog na dnu strani.',
	'TagsPanel'					=> 'Panel oznak:',
	'TagsPanelInfo'				=> 'Privzeto prikazovanje panela oznak na dnu strani.',

	'NavigationSection'			=> 'Navigacija',
	'ShowPermalink'				=> 'Prikaži trajno povezavo:',
	'ShowPermalinkInfo'			=> 'Privzeto prikazovanje trajne povezave na trenutno različico strani.',
	'TocPanel'					=> 'Panel kazala vsebine:',
	'TocPanelInfo'				=> 'Privzeto prikazovanje panela kazala vsebine strani (morda je potrebna podpora predlog).',
	'SectionsPanel'				=> 'Panel razdelkov:',
	'SectionsPanelInfo'			=> 'Privzeto prikazovanje panela sosednjih strani (zahteva podporo predlog).',
	'DisplayingSections'		=> 'Prikaz razdelkov:',
	'DisplayingSectionsInfo'	=> 'Ko so prejšnje možnosti nastavljene, ali prikazati samo podstrani strani (<em>spodaj</em>), samo sosednje (<em>zgoraj</em>), oboje, ali drugo (<em>drevo</em>).',
	'MenuItems'					=> 'Elementi menija:',
	'MenuItemsInfo'				=> 'Privzeto število prikazanih elementov menija (morda je potrebna podpora predlog).',

	'HandlerSection'			=> 'Obdelovalniki',
	'HideRevisions'				=> 'Skrij revizije:',
	'HideRevisionsInfo'			=> 'Privzeto prikazovanje revizij strani.',
	'AttachmentHandler'			=> 'Omogoči obdelovalnik prilog:',
	'AttachmentHandlerInfo'		=> 'Omogoča prikaz obdelovalnika prilog.',
	'SourceHandler'				=> 'Omogoči obdelovalnik izvora:',
	'SourceHandlerInfo'			=> 'Omogoča prikaz obdelovalnika izvora.',
	'ExportHandler'				=> 'Omogoči obdelovalnik izvoza XML:',
	'ExportHandlerInfo'			=> 'Omogoča prikaz obdelovalnika izvoza XML.',

	'DiffModeSection'			=> 'Načini primerjave',
	'DefaultDiffModeSetting'	=> 'Privzeti način primerjave:',
	'DefaultDiffModeSettingInfo'=> 'Vnaprej izbrani način primerjave.',
	'AllowedDiffMode'			=> 'Dovoljeni načini primerjave:',
	'AllowedDiffModeInfo'		=> 'Priporočamo, da izberete le načine primerjave, ki jih želite uporabljati, sicer so izbrani vsi načini.',
	'NotifyDiffMode'			=> 'Način primerjave v obvestilih:',
	'NotifyDiffModeInfo'		=> 'Način primerjave, ki se uporablja v obvestilih v telesu sporočila.',

	'EditingSection'			=> 'Urejanje',
	'EditSummary'				=> 'Povzetek urejanja:',
	'EditSummaryInfo'			=> 'V načinu urejanja prikaže povzetek spremembe.',
	'MinorEdit'					=> 'Manjša sprememba:',
	'MinorEditInfo'				=> 'V načinu urejanja omogoči možnost manjše spremembe.',
	'SectionEdit'				=> 'Urejanje razdelka:',
	'SectionEditInfo'			=> 'Omogoča urejanje samo enega razdelka strani.',
	'ReviewSettings'			=> 'Pregled:',
	'ReviewSettingsInfo'		=> 'V načinu urejanja omogoči možnost pregleda.',
	'PublishAnonymously'		=> 'Dovoli anonimno objavljanje:',
	'PublishAnonymouslyInfo'	=> 'Uporabnikom dovoli, da objavljajo anonimno (za skrivanje imena).',

	'DefaultRenameRedirect'		=> 'Ob preimenovanju ustvari preusmeritev:',
	'DefaultRenameRedirectInfo'	=> 'Privzeto ponudi možnost nastavitve preusmeritve na star naslov preimenovane strani.',
	'StoreDeletedPages'			=> 'Ohrani izbrisane strani:',
	'StoreDeletedPagesInfo'		=> 'Ko izbrišete stran, komentar ali datoteko, jo ohranite v posebnem razdelku, kjer bo za nekaj časa na voljo za pregled in obnovo (kot je opisano spodaj).',
	'KeepDeletedTime'			=> 'Čas shranjevanja izbrisanih strani:',
	'KeepDeletedTimeInfo'		=> 'Obdobje v dneh. Smiselno je le skupaj s prejšnjo možnostjo. Vnesite nič, da se objekti nikoli ne izbrišejo (v tem primeru lahko skrbnik »voz« izprazni ročno).',
	'PagesPurgeTime'			=> 'Čas shranjevanja revizij strani:',
	'PagesPurgeTimeInfo'		=> 'Samodejno izbriše starejše različice v določenem številu dni. Če vnesete nič, starejše različice ne bodo odstranjene.',
	'EnableReferrers'			=> 'Omogoči sklice:',
	'EnableReferrersInfo'		=> 'Omogoča ustvarjanje in prikaz zunanjih sklicev.',
	'ReferrersPurgeTime'		=> 'Čas shranjevanja sklicev:',
	'ReferrersPurgeTimeInfo'	=> 'Zgodovino zunanjih strani, ki se nanašajo na vas, hranite največ določeno število dni. Vnesite nič, da se sklici nikoli ne izbrišejo (pri aktivno obiskanem mestu pa lahko to privede do preliva baze).',
	'EnableCounters'			=> 'Števci obiskov:',
	'EnableCountersInfo'		=> 'Omogoča števce obiskov za vsako stran ter prikaz preproste statistike. Obiskov lastnika strani se ne štejejo.',

	// Syndication settings
	'SyndicationSettingsInfo'		=> 'Upravljajte privzete nastavitve spletne syndikacije za svoje mesto.',
	'SyndicationSettingsUpdated'	=> 'Nastavitve syndikacije so posodobljene.',

	'FeedsSection'				=> 'Viri',
	'EnableFeeds'				=> 'Omogoči vire:',
	'EnableFeedsInfo'			=> 'Vklopi ali izklopi vire RSS za celoten wiki.',
	'XmlChangeLink'				=> 'Način povezav v viru sprememb:',
	'XmlChangeLinkInfo'			=> 'Določa, kam povezujejo elementi vira XML s spremembami.',
	'XmlChangeLinkMode'			=> [
		'1'		=> 'pogled razlike',
		'2'		=> 'spremenjena stran',
		'3'		=> 'seznam revizij',
		'4'		=> 'trenutna stran',
	],

	'XmlSitemap'				=> 'Sitemap XML:',
	'XmlSitemapInfo'			=> 'Ustvari datoteko XML z imenom %1 v mapi xml. Pot do sitemapa lahko dodate v datoteko robots.txt v korenski mapi, kot sledi:',
	'XmlSitemapGz'				=> 'Stiskanje sitemapa XML:',
	'XmlSitemapGzInfo'			=> 'Če želite, lahko besedilno datoteko sitemapa stisnete z gzip, da zmanjšate potrebo po pasovni širini.',
	'XmlSitemapTime'			=> 'Čas ustvarjanja sitemapa XML:',
	'XmlSitemapTimeInfo'		=> 'Sitemap se ustvari le enkrat v določenem številu dni. Vnesite nič, da se ustvari ob vsaki spremembi strani.',

	'SearchSection'				=> 'Iskanje',
	'OpenSearch'				=> 'OpenSearch:',
	'OpenSearchInfo'			=> 'Ustvari opisno datoteko OpenSearch v mapi XML in omogoči samodejno odkrivanje vtičnika za iskanje v glavi HTML.',
	'SearchEngineVisibility'	=> 'Blokiraj iskalnike (vidnost za iskalnike):',
	'SearchEngineVisibilityInfo'=> 'Blokiraj iskalnike, običajnim obiskovalcem pa dovoli dostop. Nadomešča nastavitve strani. <br>Odvoduje iskalnike od indeksiranja tega mesta. Ali bodo iskalniki to zahtevo spoštovali, je odvisno od njih.',



	// Appearance settings
	'AppearanceSettingsInfo'	=> 'Upravljajte privzete nastavitve prikaza za svoje mesto.',
	'AppearanceSettingsUpdated'	=> 'Nastavitve videza so posodobljene.',

	'LogoOff'					=> 'Izklopljeno',
	'LogoOnly'					=> 'logo',
	'LogoAndTitle'				=> 'logo in naslov',

	'LogoSection'				=> 'Logotip',
	'SiteLogo'					=> 'Logotip mesta:',
	'SiteLogoInfo'				=> 'Vaš logotip se običajno pojavi v zgornjem levem kotu aplikacije. Največja velikost je 2 MiB. Optimalne mere so 255 slikovnih pik širine in 55 slikovnih pik višine.',
	'LogoDimensions'			=> 'Mere logotipa:',
	'LogoDimensionsInfo'		=> 'Širina in višina prikazanega logotipa.',
	'LogoDisplayMode'			=> 'Način prikaza logotipa:',
	'LogoDisplayModeInfo'		=> 'Določa videz logotipa. Privzeto je izklopljeno.',

	'FaviconSection'			=> 'Favicon',
	'SiteFavicon'				=> 'Favicon mesta:',
	'SiteFaviconInfo'			=> 'Vaša ikona bližnjice (favicon) je prikazana v naslovni vrstici, zavihkih in zaznamkih večine brskalnikov. To bo nadomestilo favicon vaše teme.',
	'SiteFaviconTooBig'			=> 'Favicon je večji od 64 × 64 px.',
	'ThemeColor'				=> 'Barva teme za naslovno vrstico:',
	'ThemeColorInfo'			=> 'Brskalnik bo barvo naslovne vrstice vsake strani nastavil glede na podano barvo CSS.',
	'ColorScheme'				=> 'Barvna shema:',
	'ColorSchemeInfo'			=> 'Barvna shema wikija. Gosti in novi uporabniki vidijo to shemo; registrirani uporabniki jo lahko spremenijo v svojih nastavitvah.',
	'ColorSchemeAuto'			=> 'Samodejno (sistem)',
	'ColorSchemeLight'			=> 'Svetla',
	'ColorSchemeDark'			=> 'Temna',

	'LayoutSection'				=> 'Postavitev',
	'Theme'						=> 'Tema:',
	'ThemeInfo'					=> 'Predloga, ki jo mesto privzeto uporablja.',
	'ResetUserTheme'			=> 'Ponastavi vse teme uporabnikov:',
	'ResetUserThemeInfo'		=> 'Ponastavi vse teme uporabnikov. Opozorilo: To dejanje vrne vse uporabnikove izbrane teme na splošno privzeto temo.',
	'SetBackUserTheme'			=> 'Vrni vse teme uporabnikov na temo %1.',
	'ThemesAllowed'				=> 'Dovoljene teme:',
	'ThemesAllowedInfo'			=> 'Izberite dovoljene teme, ki jih lahko izbere uporabnik; sicer so dovoljene vse razpoložljive teme.',
	'ThemesPerPage'				=> 'Teme na stran:',
	'ThemesPerPageInfo'			=> 'Omogočite teme za vsako stran, ki jih lahko lastnik strani izbere v lastnostih strani.',


	'StickyRails'				=> 'Priležni stranski paneli:',
	'StickyRailsInfo'			=> 'Privzeta nastavitev mesta za levo drevo strani in desno kazalo vsebine. Prijavljeni uporabniki lahko to spremenijo pod Uporabniške nastavitve → Navigacija.',

	'StickyRailMode'			=> 'Način postavitve panelov:',
	'StickyRailModeInfo'		=> 'Kako se paneli umestijo glede na glavni stolpec vsebine.',
	'StickyRailModeAuto'		=> 'Samodejno',
	'StickyRailModeOutside'		=> 'Zunaj',
	'StickyRailModeInside'		=> 'Znotraj',

	'StickyRailWidth'			=> 'Širina panelov:',
	'StickyRailWidthInfo'		=> 'Širina vsakega stranskega panela v slikovnih pikah (za celotno mesto; ni mogoče spremeniti za posameznega uporabnika).',

	'StickyToc'					=> 'Kazalo vsebine:',
	'StickyTocInfo'				=> 'Privzeta nastavitev za priležno kazalo vsebine na desni.',
	'StickyTocEnable'			=> 'Privzeto omogoči',
	'StickyTocComments'			=> 'Vključi naslove iz komentarjev',
	'StickyTocNeighbours'		=> 'Vidni sosedje:',
	'StickyTocNeighboursTip'	=> '(0 = prikaži vse)',
	'StickyTocMin'				=> 'Najmanjše število naslovov za prikaz:',

	'StickyTree'				=> 'Drevo strani:',
	'StickyTreeInfo'			=> 'Privzeta nastavitev za priležno drevo sosednjih strani na levi.',
	'StickyTreeEnable'			=> 'Privzeto omogoči',
	'StickyTreeParent'			=> 'Prikaži nadrejeno stran',
	'StickyTreeSiblings'		=> 'Prikaži sosednje strani',
	'StickyTreeChildren'		=> 'Prikaži podrejene strani',
	'StickyTreeAncestors'		=> 'Prikaži pot prednikov',
	'StickyTreeDepth'			=> 'Globina podstrani:',

	// System settings
	'SystemSettingsInfo'		=> 'Skupina parametrov za natančno prilagoditev mesta. Ne spreminjajte jih, razen če ste prepričani o njihovem učinku.',
	'SystemSettingsUpdated'		=> 'Sistemske nastavitve so posodobljene',

	'DebugModeSection'			=> 'Razhroščevalni način',
	'DebugMode'					=> 'Razhroščevalni način:',
	'DebugModeInfo'				=> 'Izbira in izpis telemetričnih podatkov o času izvajanja aplikacije. Pozor: Način s polnimi podrobnostmi zahteva več dodeljenega pomnilnika, zlasti pri operacijah, ki so zahtevne za vire, kot sta varnostna kopija in obnova baze podatkov.',
	'DebugModes'	=> [
		'0'		=> 'razhroščevanje je izklopljeno',
		'1'		=> 'le skupni čas izvajanja',
		'2'		=> 'celoten čas',
		'3'		=> 'polne podrobnosti (DBMS, predpomnilnik itd.)',
	],
	'DebugSqlThreshold'			=> 'Prag zmogljivosti RDBMS:',
	'DebugSqlThresholdInfo'		=> 'V podrobnem razhroščevalnem načinu poroča le po poizvedbah, ki trajajo dlje od navedenega števila sekund.',
	'DebugAdminOnly'			=> 'Zaprta diagnoza:',
	'DebugAdminOnlyInfo'		=> 'Prikaže podatke razhroščevanja programa (in DBMS) samo skrbniku.',

	'CachingSection'			=> 'Možnosti predpomnilnika',
	'Cache'						=> 'Predpomnilnik izrisanih strani:',
	'CacheInfo'					=> 'Shrani izrisane strani v lokalni predpomnilnik, da se pospeši naslednji zagon. Velja le za neregistrirane obiskovalce.',
	'CacheTtl'					=> 'Čas veljavnosti predpomniljenih strani:',
	'CacheTtlInfo'				=> 'Predpomnilnik strani največ določeno število sekund.',
	'CacheSql'					=> 'Predpomnilnik poizvedb DBMS:',
	'CacheSqlInfo'				=> 'Vzdržuje lokalni predpomnilnik rezultatov določenih poizvedb SQL, ki so zahtevne za vire.',
	'CacheSqlTtl'				=> 'Čas veljavnosti predpomniljenih poizvedb SQL:',
	'CacheSqlTtlInfo'			=> 'Rezultate poizvedb SQL predpomni za največ navedeno število sekund. Vrednosti, večje od 1200, niso zaželene.',

	'LogSection'				=> 'Nastavitve dnevnika',
	'LogLevelUsage'				=> 'Uporaba dnevnika:',
	'LogLevelUsageInfo'			=> 'Najmanjša prioriteta dogodkov, ki se zapisujejo v dnevnik.',
	'LogThresholds'	=> [
		'0'		=> 'brez dnevnika',
		'1'		=> 'le kritična raven',
		'2'		=> 'od najvišje ravni',
		'3'		=> 'od visoke',
		'4'		=> 'povprečno',
		'5'		=> 'od nizke',
		'6'		=> 'najmanjša raven',
		'7'		=> 'zapis vsega',
	],
	'LogDefaultShow'			=> 'Način prikaza dnevnika:',
	'LogDefaultShowInfo'		=> 'Najmanjša prioriteta dogodkov, ki so privzeto prikazani v dnevniku.',
	'LogModes'	=> [
		'1'		=> 'le kritična raven',
		'2'		=> 'od najvišje ravni',
		'3'		=> 'od visoke ravni',
		'4'		=> 'povprečno',
		'5'		=> 'od nizke ravni',
		'6'		=> 'od najmanjše ravni',
		'7'		=> 'prikaži vse',
	],
	'LogPurgeTime'				=> 'Čas shranjevanja dnevnika:',
	'LogPurgeTimeInfo'			=> 'Odstrani dnevnik dogodkov po določenem številu dni.',

	'PrivacySection'			=> 'Zasebnost',
	'AnonymizeIp'				=> 'Anonimiziraj IP naslove uporabnikov:',
	'AnonymizeIpInfo'			=> 'Anonimizira IP naslove, kjer je to mogoče (tj. stran, revizija ali sklici).',

	'ReverseProxySection'		=> 'Obratni posredniški strežnik',
	'ReverseProxy'				=> 'Uporabi obratni posredniški strežnik:',
	'ReverseProxyInfo'			=> 'Omogočite to nastavitev, da določite pravilen IP naslov oddaljenega odjemalca z preverjanjem podatkov v glavah X-Forwarded-For.  Glave X-Forwarded-For so standardni mehanizem za prepoznavanje odjemalčnih sistemov, ki se povezujejo prek obratnega posredniškega strežnika, kot sta Squid ali Pound. Obratni posredniški strežniki se pogosto uporabljajo za izboljšanje zmogljivosti močno obiskanih mest in lahko prinašajo tudi druge koristi, kot so predpomnilnik, varnost ali šifriranje. Če ta namestitev WackoWiki deluje za obratnim posredniškim strežnikom, je treba to nastavitev vklopiti, da se pravilni podatki o IP naslovu zajamejo v upravljanju sej, dnevnikih, statistiki in upravljanju dostopa WackoWiki; če niste prepričani o tej nastavitvi, nimate obratnega posredniškega strežnika ali WackoWiki deluje v skupnem gostovalnem okolju, naj bo ta nastavitev izklopljena.',
	'ReverseProxyHeader'		=> 'Glava obratnega posredniškega strežnika:',
	'ReverseProxyHeaderInfo'	=> "To vrednost nastavite, če vaš posredniški strežnik pošilja IP naslov odjemalca v glavi\n									 drugačni od X-Forwarded-For. Glava \"X-Forwarded-For\" je seznam IP naslovov, ločenih z vejicami; uporabljen bo le zadnji (skrajni levi).",
	'ReverseProxyAddresses'		=> 'reverse_proxy sprejema polje IP naslovov:',
	'ReverseProxyAddressesInfo'	=> "Vsak element tega polja je IP naslov katerega koli od vaših obratnih\n									 posredniških strežnikov. Če uporabljate to polje, bo WackoWiki zaupal podatkom v glavah X-Forwarded-For le, če je oddaljeni IP naslov eden od teh, torej če je zahteva dosegla spletni strežnik prek enega od vaših obratnih posredniških strežnikov. Sicer bi se odjemalec lahko neposredno povezal z vašim spletnim strežnikom z ponarejanjem glav X-Forwarded-For.",

	'SessionSection'				=> 'Upravljanje sej',
	'SessionStorage'				=> 'Shranjevanje sej:',
	'SessionStorageInfo'			=> 'Ta možnost določa, kje se shranjujejo podatki seje. Privzeto je izbrano shranjevanje sej v datoteke ali v bazo podatkov.',
	'SessionModes'	=> [
		'1'		=> 'Datoteka',
		'2'		=> 'Baza podatkov',
	],
	'SessionNotice'					=> 'Obvestilo o koncu seje:',
	'SessionNoticeInfo'				=> 'Nakazuje vzrok konca seje.',
	'LoginNotice'					=> 'Obvestilo ob prijavi:',
	'LoginNoticeInfo'				=> 'Prikaže obvestilo ob prijavi.',

	'RewriteMode'					=> 'Uporabi <code>mod_rewrite</code>:',
	'RewriteModeInfo'				=> "Če vaš spletni strežnik podpira to možnost, jo vklopite, da »polepšate« naslove strani.<br>\n										<span class=\"cite\">Vrednost lahko razred za čas izvajanja prepiše razred Settings, ne glede na to, ali je izklopljena, če je HTTP_MOD_REWRITE vklopljen.",

	// Permissions settings
	'PermissionsSettingsInfo'		=> 'Parametri, odgovorni za nadzor dostopa in dovoljenja.',
	'PermissionsSettingsUpdated'	=> 'Nastavitve dovoljenj so posodobljene',

	'PermissionsSection'		=> 'Pravice in privilegiji',
	'ReadRights'				=> 'Privzete pravice branja:',
	'ReadRightsInfo'			=> 'Privzeta vrednost, dodeljena ustvarjenim korenskim stranim ter stranim, za katere ni mogoče določiti nadrejenega seznama dostopov.',
	'WriteRights'				=> 'Privzete pravice pisanja:',
	'WriteRightsInfo'			=> 'Privzeta vrednost, dodeljena ustvarjenim korenskim stranim ter stranim, za katere ni mogoče določiti nadrejenega seznama dostopov.',
	'CommentRights'				=> 'Privzete pravice komentiranja:',
	'CommentRightsInfo'			=> 'Privzeta vrednost, dodeljena ustvarjenim korenskim stranim ter stranim, za katere ni mogoče določiti nadrejenega seznama dostopov.',
	'CreateRights'				=> 'Privzete pravice ustvarjanja podstrani:',
	'CreateRightsInfo'			=> 'Privzeta vrednost, dodeljena ustvarjenim podstranem.',
	'UploadRights'				=> 'Privzete pravice nalaganja:',
	'UploadRightsInfo'			=> 'Privzete pravice nalaganja.',
	'RenameRights'				=> 'Splošna pravica preimenovanja:',
	'RenameRightsInfo'			=> 'Seznam dovoljenj za svobodno preimenovanje (prestavljanje) strani.',

	'LockAcl'					=> 'Zakleni vse sezname dostopov samo za branje:',
	'LockAclInfo'				=> '<span class="cite">Prepiše nastavitve seznama dostopov vseh strani samo za branje.</span><br>To je lahko koristno, če je projekt zaključen, če želite zaradi varnosti za nekaj časa zapreti urejanje ali kot odziv v nujnem primeru ob izkoriščanju ranljivosti.',
	'HideLocked'				=> 'Skrij nedostopne strani:',
	'HideLockedInfo'			=> 'Če uporabnik nima pravice branja strani, jo skrijte v različnih seznamih strani (povezava v besedilu pa je še vedno vidna).',
	'RemoveOnlyAdmins'			=> 'Samo skrbniki lahko brišete strani:',
	'RemoveOnlyAdminsInfo'		=> 'Vsem razen skrbnikom onemogočite brisanje strani. Prva omejitev velja za lastnike običajnih strani.',
	'OwnersRemoveComments'		=> 'Lastniki strani lahko brišete komentarje:',
	'OwnersRemoveCommentsInfo'	=> 'Lastnikom strani dovoli moderiranje komentarjev na njihovih straneh.',
	'OwnersEditCategories'		=> 'Lastniki lahko urejajo kategorije strani:',
	'OwnersEditCategoriesInfo'	=> 'Lastnikom dovoli spreminjanje seznama kategorij strani svojega mesta (dodajanje in brisanje besed), ki so dodeljene strani.',
	'TermHumanModeration'		=> 'Potek človeškega moderiranja:',
	'TermHumanModerationInfo'	=> 'Moderatorji lahko urejajo komentarje le, če so bili ustvarjeni največ toliko dni nazaj (ta omejitev ne velja za zadnji komentar v temi).',

	'UserCanDeleteAccount'		=> 'Dovoli uporabnikom, da izbrišejo svoje račune',

	// Security settings
	'SecuritySettingsInfo'		=> 'Parametri, odgovorni za splošno varnost platforme, varnostne omejitve in dodatne varnostne podsisteme.',
	'SecuritySettingsUpdated'	=> 'Nastavitve varnosti so posodobljene',

	'AllowRegistration'			=> 'Registracija prek spleta:',
	'AllowRegistrationInfo'		=> 'Odpri registracijo uporabnikov. Izklop te možnosti prepreči prosto registracijo, vendar lahko skrbnik mesta še vedno registrira uporabnike.',
	'ApproveNewUser'			=> 'Odobri nove uporabnike:',
	'ApproveNewUserInfo'		=> 'Skrbnikom dovoli, da odobrijo uporabnike po njihovi registraciji. Prijaviti se bodo smeli le odobreni uporabniki.',
	'PersistentCookies'			=> 'Trajni piškotki:',
	'PersistentCookiesInfo'		=> 'Dovoli trajne piškotke.',
	'DisableWikiName'			=> 'Onemogoči WikiName:',
	'DisableWikiNameInfo'		=> 'Onemogoči obvezno uporabo WikiName pri uporabnikih. Dovoli registracijo z običajnimi vzinkovnimi imeni namesto prisilno oblikovanih imen v obliki CamelCase (tj. ImePriimek).',
	'UsernameLength'			=> 'Dolžina uporabniškega imena:',
	'UsernameLengthInfo'		=> 'Najmanjše in največje število znakov v uporabniških imenih.',

	'EmailSection'				=> 'E-pošta',
	'AllowEmailReuse'			=> 'Dovoli ponovno uporabo e-poštnega naslova:',
	'AllowEmailReuseInfo'		=> 'Različni uporabniki se lahko registrirajo z istim e-poštnim naslovom.',
	'EmailConfirmation'			=> 'Zahtevaj potrditev e-pošte:',
	'EmailConfirmationInfo'		=> 'Zahteva, da uporabnik pred prijavo potrdi svoj e-poštni naslov.',
	'AllowedEmailDomains'		=> 'Dovoljene domene e-pošte:',
	'AllowedEmailDomainsInfo'	=> 'Domene e-pošte, ločene z vejicami, npr. <code>example.com, local.lan</code> itd. Če ni določeno, so dovoljene vse domene e-pošte.',
	'ForbiddenEmailDomains'		=> 'Prepovedane domene e-pošte:',
	'ForbiddenEmailDomainsInfo'	=> 'Prepovedane domene e-pošte, ločene z vejicami, npr. <code>example.com, local.lan</code> itd. Velja le, če je seznam dovoljenih domen e-pošte prazen.',

	'CaptchaSection'			=> 'CAPTCHA',
	'EnableCaptcha'				=> 'Omogoči CAPTCHA:',
	'EnableCaptchaInfo'			=> 'Če je omogočeno, se CAPTCHA prikaže v naslednjih primerih ali ko je dosežen varnostni prag.',
	'CaptchaComment'			=> 'Nov komentar:',
	'CaptchaCommentInfo'		=> 'Kot zaščita pred neželeno pošto morajo neregistrirani uporabniki rešiti CAPTCHA, preden je komentar objavljen.',
	'CaptchaPage'				=> 'Nova stran:',
	'CaptchaPageInfo'			=> 'Kot zaščita pred neželeno pošto morajo neregistrirani uporabniki rešiti CAPTCHA, preden ustvarijo novo stran.',
	'CaptchaEdit'				=> 'Urejanje strani:',
	'CaptchaEditInfo'			=> 'Kot zaščita pred neželeno pošto morajo neregistrirani uporabniki rešiti CAPTCHA, preden uredijo strani.',
	'CaptchaRegistration'		=> 'Registracija:',
	'CaptchaRegistrationInfo'	=> 'Kot zaščita pred neželeno pošto morajo neregistrirani uporabniki rešiti CAPTCHA, preden se registrirajo.',

	'TlsSection'				=> 'Nastavitve TLS',
	'TlsConnection'				=> 'Povezava TLS:',
	'TlsConnectionInfo'			=> 'Uporabi varno povezavo TLS. <span class="cite">Na strežniku aktivirajte zahtevano vnaprej nameščeno potrdilo TLS, sicer boste izgubili dostop do skrbniške plošče!</span><br>To določa tudi, ali je nastavljena zastavica Cookie Secure: zastavica <code>secure</code> določa, ali se piškotki pošiljajo le prek varnih povezav.',
	'TlsImplicit'				=> 'Obvezna TLS:',
	'TlsImplicitInfo'			=> 'Odjemalca prisilno preusmeri z HTTP na HTTPS. Z izklopljeno možnostjo lahko odjemalec brska po mestu prek odprtega kanala HTTP.',

	'HttpSecurityHeaders'		=> 'Varnostne glave HTTP',
	'EnableSecurityHeaders'		=> 'Omogoči varnostne glave:',
	'EnableSecurityHeadersinfo'	=> 'Nastavi varnostne glave (preprečevanje vstavljanja v okvir, zaščita pred clickjacking/XSS/CSRF). <br>CSP lahko v nekaterih okoliščih povzroči težave (npr. med razvojem) ali pri uporabi vtičnikov, ki se zanašajo na zunanje vire, kot so slike ali skripte. <br>Izklop politike varnosti vsebine je varnostno tveganje!',
	'Csp'						=> 'Politika varnosti vsebine (CSP):',
	'CspInfo'					=> 'Nastavitev CSP vključuje odločitev, katere politike želite uveljaviti, ter njihovo nastavitev in uporabo Content-Security-Policy za določitev politike.',
	'PolicyModes'	=> [
		'0'		=> 'onemogočeno',
		'1'		=> 'strogo',
		'2'		=> 'po meri',
	],
	'PermissionsPolicy'			=> 'Politika dovoljenj:',
	'PermissionsPolicyInfo'		=> 'Glava HTTP Permissions-Policy zagotavlja mehanizem za izklop ali vklop različnih zmogljivosti brskalnika.',
	'ReferrerPolicy'			=> 'Politika sklicev:',
	'ReferrerPolicyInfo'		=> 'Glava HTTP Referrer-Policy določa, katere informacije o sklicu, poslane v glavi Referer, naj bodo vključene v odgovore.',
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

	'UserPasswordSection'		=> 'Ohranjanje gesel uporabnikov',
	'PwdMinChars'				=> 'Najmanjša dolžina gesla:',
	'PwdMinCharsInfo'			=> 'Daljša gesla so nujno varnejša od krajših (npr. 12 do 16 znakov).<br>Spodbujamo uporabo gesel iz besednih zvez namesto gesel.',
	'AdminPwdMinChars'			=> 'Najmanjša dolžina skrbniškega gesla:',
	'AdminPwdMinCharsInfo'		=> 'Daljša gesla so nujno varnejša od krajših (npr. 15 do 20 znakov).<br>Spodbujamo uporabo gesel iz besednih zvez namesto gesel.',
	'PwdCharComplexity'			=> 'Zahtevana zapletenost gesla:',
	'PwdCharClasses'	=> [
		'0'		=> 'ni preverjeno',
		'1'		=> 'poljubne črke + številke',
		'2'		=> 'velike in male črke + številke',
		'3'		=> 'velike in male črke + številke + znaki',
	],
	'PwdUnlikeLogin'			=> 'Dodatna zapletenost:',
	'PwdUnlikes'	=> [
		'0'		=> 'ni preverjeno',
		'1'		=> 'geslo ni enako prijavnemu imenu',
		'2'		=> 'geslo ne vsebuje uporabniškega imena',
	],

	'LoginSection'				=> 'Prijava',
	'MaxLoginAttempts'			=> 'Največje število poskusov prijave na uporabniško ime:',
	'MaxLoginAttemptsInfo'		=> 'Število poskusov prijave, dovoljenih za en račun, preden se sproži naloga proti robotom. Vnesite 0, da se naloga proti robotom ne sproži za različne uporabniške račune.',
	'IpLoginLimitMax'			=> 'Največje število poskusov prijave na IP naslov:',
	'IpLoginLimitMaxInfo'		=> 'Prag poskusov prijave, dovoljenih z enega IP naslova, preden se sproži naloga proti robotom. Vnesite 0, da se naloga proti robotom ne sproži zaradi IP naslovov.',

	'FormsSection'				=> 'Obrazci',
	'FormTokenTime'				=> 'Najdaljši čas za pošiljanje obrazcev:',
	'FormTokenTimeInfo'			=> 'Čas, ki ga ima uporabnik za pošiljanje obrazca (v sekundah).<br> Upoštevajte, da obrazec lahko postane neveljaven, če poteče Seja, ne glede na to nastavitev.',

	'SessionLength'				=> 'Potek piškotka seje:',
	'SessionLengthInfo'			=> 'Privzeta doba veljavnosti piškotka seje uporabnika (v dneh).',
	'CommentDelay'				=> 'Varovanje pred preplavljenjem pri komentarjih:',
	'CommentDelayInfo'			=> 'Najmanjša zakasnitev med objavami novih uporabniških komentarjev (v sekundah).',
	'IntercomDelay'				=> 'Varovanje pred preplavljenjem pri zasebnih sporočilih:',
	'IntercomDelayInfo'			=> 'Najmanjša zakasnitev med pošiljanjem zasebnih sporočil (v sekundah).',
	'RegistrationDelay'			=> 'Časovni prag za registracijo:',
	'RegistrationDelayInfo'		=> 'Najmanjši časovni prag za izpolnitev obrazca za registracijo, s katerim ločimo robote od ljudi (v sekundah).',

	// Formatter settings
	'FormatterSettingsInfo'		=> 'Skupina parametrov za natančno prilagoditev mesta. Ne spreminjajte jih, razen če ste prepričani o njihovem učinku.',
	'FormatterSettingsUpdated'	=> 'Nastavitve oblikovanja so posodobljene',

	'TextHandlerSection'		=> 'Obdelovalnik besedila:',
	'Typografica'				=> 'Tipografski pregledovalnik:',
	'TypograficaInfo'			=> 'Izklop te možnosti pospeši postopke dodajanja komentarjev in shranjevanja strani.',
	'Paragrafica'				=> 'Označbe Paragrafica:',
	'ParagraficaInfo'			=> 'Podobno prejšnji možnosti, a povzroči, da ne deluje samodejno kazalo vsebine (<code>{{toc}}</code>).',
	'AllowRawhtml'				=> 'Splošna podpora HTML:',
	'AllowRawhtmlInfo'			=> 'Ta možnost je lahko za odprto mesto nevarna.',
	'SafeHtml'					=> 'Filtriranje HTML:',
	'SafeHtmlInfo'				=> 'Prepreči shranjevanje nevarnih objektov HTML. Izklop filtra na odprtem mestu s podporo HTML je <span class="underline">izjemno</span> nezaželen!',

	'WackoFormatterSection'		=> 'Oblika besedila wiki (Wacko Formatter)',
	'X11colors'					=> 'Uporaba barv X11:',
	'X11colorsInfo'				=> 'Razširi razpoložljive barve za <code>??(color) background??</code> in <code>!!(color) text!!</code>Izklop te možnosti pospeši postopke dodajanja komentarjev in shranjevanja strani.',
	'WikiLinks'					=> 'Onemogoči povezave wiki:',
	'WikiLinksInfo'				=> 'Onemogoči povezovanje za <code>CamelCaseWords</code>: vaše besede v CamelCase ne bodo več neposredno povezane z novo stranjo. To je koristno, ko delate čez različne imenske prostore/klasterje. Privzeto je izklopljeno.',
	'BracketsLinks'				=> 'Onemogoči povezave v oklepajih:',
	'BracketsLinksInfo'			=> 'Onemogoči sintakso <code>[[link]]</code> in <code>((link))</code>.',
	'Formatters'				=> 'Onemogoči oblikovalnike:',
	'FormattersInfo'			=> 'Onemogoči sintakso <code>%%code%%</code>, ki se uporablja za označevanje.',
	'LegacyInlineCode'			=> 'Razčleni kodo v vrstici',
	'LegacyInlineCodeInfo'		=> 'Razčleni oznake wiki znotraj <code>##code##</code> (<span class="cite">deprecated, will be removed</span>)',

	'DateFormatsSection'		=> 'Formati datuma',
	'DateFormat'				=> 'Format datuma:',
	'DateFormatInfo'			=> '(dan, mesec, leto)',
	'TimeFormat'				=> 'Format časa:',
	'TimeFormatInfo'			=> '(ura, minuta)',
	'TimeFormatSeconds'			=> 'Format natančnega časa:',
	'TimeFormatSecondsInfo'		=> '(ure, minute, sekunde)',
	'NameDateMacro'				=> 'Format makra <code>::@::</code>:',
	'NameDateMacroInfo'			=> '(ime, čas), npr. <code>UporabniskoIme (17.11.2016 16:48)</code>',
	'Timezone'					=> 'Časovni pas:',
	'TimezoneInfo'				=> 'Časovni pas za prikaz časa uporabnikom, ki niso prijavljeni (gostom). Prijavljeni uporabniki lahko svoj časovni pas spremenijo v uporabniških nastavitvah.',
	'AmericanDate'				=> 'Ameriški format datuma:',
	'AmericanDateInfo'			=> 'Za angleščino uporablja ameriški format datuma kot privzetega.',

	'Canonical'					=> 'Uporabi povsem kanonske naslove URL:',
	'CanonicalInfo'				=> 'Vse povezave so ustvarjene kot absolutni naslovi URL v obliki %1. Prednost imajo naslovi URL, relativni glede na koren strežnika, v obliki %2.',
	'LinkTarget'				=> 'Kje se odpirajo zunanje povezave:',
	'LinkTargetInfo'			=> 'Vsako zunanjo povezavo odpre v novem oknu brskalnika. Sintaksi povezave doda <code>target="_blank"</code>.',
	'Noreferrer'				=> 'noreferrer:',
	'NoreferrerInfo'			=> 'Zahteva, da brskalnik ne pošilja glave HTTP referer, ko uporabnik sledi povezavi. Sintaksi povezave doda <code>rel="noreferrer"</code>.',
	'Nofollow'					=> 'nofollow:',
	'NofollowInfo'				=> 'Pove iskalnikom, da povezave ne smejo vplivati na uvrstitev ciljne strani v indeksu iskalnika. Sintaksi povezave doda <code>rel="nofollow"</code>.',
	'UrlsUnderscores'			=> 'Oblikuj naslove (URL) s podčrtaji:',
	'UrlsUnderscoresInfo'		=> 'Na primer, %1 postane %2 s to možnostjo.',
	'ShowSpaces'				=> 'Prikaži presledke v WikiName:',
	'ShowSpacesInfo'			=> 'Prikaži presledke v WikiName, npr. <code>MyName</code> se s to možnostjo prikaže kot <code>My Name</code>.',
	'NumerateLinks'				=> 'Oštevilči povezave v načinu tiskanja:',
	'NumerateLinksInfo'			=> 'S to možnostjo oštevilči in na koncu tiskanega pogleda izpiše vse povezave.',
	'YouareHereText'			=> 'Onemogoči in označi samonavzkovalne povezave:',
	'YouareHereTextInfo'		=> 'Označi povezave na isto stran z <code>&lt;b&gt;####&lt;/b&gt;</code>. Vse samonavzkovalne povezave izgubijo oblikovanje povezave, a so prikazane kot krepko besedilo.',

	// Pages settings
	'PagesSettingsInfo'			=> 'Tu lahko nastavite ali spremenite sistemske osnovne strani, ki se uporabljajo v wikiju. Poskrbite, da ne pozabite ustvariti ali spremeniti ustreznih strani v wikiju glede na nastavitve tu.',
	'PagesSettingsUpdated'		=> 'Nastavitve osnovnih strani so posodobljene',

	'ListCount'					=> 'Število elementov na seznam:',
	'ListCountInfo'				=> 'Število elementov, prikazanih na vsakem seznamu za goste, ali privzeta vrednost za nove uporabnike.',

	'ForumSection'				=> 'Možnosti foruma',
	'ForumCluster'				=> 'Klaster foruma:',
	'ForumClusterInfo'			=> 'Koreni klaster za razdelek foruma (dejanje %1).',
	'ForumTopics'				=> 'Število tem na stran:',
	'ForumTopicsInfo'			=> 'Število tem, prikazanih na vsaki strani seznama v razdelkih foruma (dejanje %1).',
	'CommentsCount'				=> 'Število komentarjev na stran:',
	'CommentsCountInfo'			=> 'Število komentarjev, prikazanih na vsaki strani seznama komentarjev. To velja za vse komentarje na mestu, ne le za tiste, objavljene v forumu.',

	'NewsSection'				=> 'Razdelek Novic',
	'NewsCluster'				=> 'Klaster za novice:',
	'NewsClusterInfo'			=> 'Koreni klaster za razdelek novic (dejanje %1).',
	'NewsStructure'				=> 'Struktura klasterja novic:',
	'NewsStructureInfo'			=> 'Članke po želji shranjuje v podklasterje po letih/mesecih ali tednih (npr. <code>[cluster]/[year]/[month]</code>).',

	'LicenseSection'			=> 'Licenca',
	'DefaultLicense'			=> 'Privzeta licenca:',
	'DefaultLicenseInfo'		=> 'Licenca, pod katero je lahko objavljena vaša vsebina.',
	'EnableLicense'				=> 'Omogoči licenco:',
	'EnableLicenseInfo'			=> 'Omogoči prikaz podatkov o licenci.',
	'LicensePerPage'			=> 'Licenca za vsako stran:',
	'LicensePerPageInfo'		=> 'Dovoli licenco za vsako stran, ki jo lahko lastnik strani izbere v lastnostih strani.',

	'ServicePagesSection'		=> 'Storitvene strani',
	'RootPage'					=> 'Domovna stran:',
	'RootPageInfo'				=> 'Oznaka vaše glavne strani, ki se samodejno odpre ob obisku mesta.',

	'PrivacyPage'				=> 'Pravilnik o zasebnosti:',
	'PrivacyPageInfo'			=> 'Stran s pravilnikom o zasebnosti mesta.',

	'TermsPage'					=> 'Pravila in predpisi:',
	'TermsPageInfo'				=> 'Stran s pravili mesta.',

	'SearchPage'				=> 'Iskanje:',
	'SearchPageInfo'			=> 'Stran z obrazcem za iskanje (dejanje %1).',
	'RegistrationPage'			=> 'Registracija:',
	'RegistrationPageInfo'		=> 'Stran za registracijo novih uporabnikov (dejanje %1).',
	'LoginPage'					=> 'Prijava uporabnika:',
	'LoginPageInfo'				=> 'Stran za prijavo na mestu (dejanje %1).',
	'SettingsPage'				=> 'Uporabniške nastavitve:',
	'SettingsPageInfo'			=> 'Stran za prilagoditev uporabniškega profila (dejanje %1).',
	'PasswordPage'				=> 'Sprememba gesla:',
	'PasswordPageInfo'			=> 'Stran z obrazcem za spremembo oziroma poiskušanje uporabniškega gesla (dejanje %1).',
	'UsersPage'					=> 'Seznam uporabnikov:',
	'UsersPageInfo'				=> 'Stran s seznamom registriranih uporabnikov (dejanje %1).',
	'CategoryPage'				=> 'Kategorija:',
	'CategoryPageInfo'			=> 'Stran s seznamom kategoriziranih strani (dejanje %1).',
	'GroupsPage'				=> 'Skupine:',
	'GroupsPageInfo'			=> 'Stran s seznamom delujočih skupin (dejanje %1).',
	'WhatsNewPage'				=> 'Kaj je novega:',
	'WhatsNewPageInfo'			=> 'Stran s seznamom vseh novih, izbrisanih ali spremenjenih strani, novih prilog in komentarjev. (dejanje %1).',
	'ChangesPage'				=> 'Nedavne spremembe:',
	'ChangesPageInfo'			=> 'Stran s seznamom nazadnje spremenjenih strani (dejanje %1).',
	'CommentsPage'				=> 'Nedavni komentarji:',
	'CommentsPageInfo'			=> 'Stran s seznamom nedavnih komentarjev na strani (dejanje %1).',
	'RemovalsPage'				=> 'Izbrisane strani:',
	'RemovalsPageInfo'			=> 'Stran s seznamom nedavno izbrisanih strani (dejanje %1).',
	'WantedPage'				=> 'Želene strani:',
	'WantedPageInfo'			=> 'Stran s seznamom manjkajočih strani, na katere je referenca (dejanje %1).',
	'OrphanedPage'				=> 'Osamljene strani:',
	'OrphanedPageInfo'			=> 'Stran s seznamom obstoječih strani, ki niso povezane z nobeno drugo stranjo (dejanje %1).',
	'SandboxPage'				=> 'Testno polje:',
	'SandboxPageInfo'			=> 'Stran, kjer lahko uporabniki vadijo svoje znanje oznak wiki.',
	'HelpPage'					=> 'Pomoč:',
	'HelpPageInfo'				=> 'Razdelek dokumentacije za delo z orodji mesta.',
	'IndexPage'					=> 'Kazalo:',
	'IndexPageInfo'				=> 'Stran s seznamom vseh strani (dejanje %1).',
	'RandomPage'				=> 'Naključna stran:',
	'RandomPageInfo'			=> 'Naloži naključno stran (dejanje %1).',


	// Notification settings
	'NotificationSettingsInfo'	=> 'Parametri za obvestila platforme.',
	'NotificationSettingsUpdated'	=> 'Nastavitve obvestil so posodobljene',

	'EmailNotification'			=> 'Obvestila po e-pošti:',
	'EmailNotificationInfo'		=> 'Dovoli obvestila po e-pošti. Vnesite Omogočeno, da omogočite obvestila po e-pošti, Onemogočeno, da jih onemogočite. Upoštevajte, da onemogočanje obvestil po e-pošti ne vpliva na sporočila, ki nastanejo v postopku registracije uporabnika.',
	'Autosubscribe'				=> 'Samodejna naročnina:',
	'AutosubscribeInfo'			=> 'Samodejno obvesti lastnika strani o spremembah.',

	'NotificationSection'		=> 'Privzete nastavitve obvestil uporabnikov',
	'NotifyPageEdit'			=> 'Obvesti o urejanju strani:',
	'NotifyPageEditInfo'		=> 'Čaka – pošlji obvestilo po e-pošti le za prvo spremembo, dokler uporabnik strani ne obišče znova.',
	'NotifyMinorEdit'			=> 'Obvesti o manjših spremembah:',
	'NotifyMinorEditInfo'		=> 'Pošilja obvestila tudi za manjše spremembe.',
	'NotifyNewComment'			=> 'Obvesti o novem komentarju:',
	'NotifyNewCommentInfo'		=> 'Čaka – pošlji obvestilo po e-pošti le za prvi komentar, dokler uporabnik strani ne obišče znova.',

	'NotifyUserAccount'			=> 'Obvesti o novem uporabniškem računu:',
	'NotifyUserAccountInfo'		=> 'Skrbnik bo obveščen, ko je nov uporabnik ustvarjen z obrazcem za registracijo.',
	'NotifyUpload'				=> 'Obvesti o nalaganju datoteke:',
	'NotifyUploadInfo'			=> 'Moderatorji bodo obveščeni, ko je naložena datoteka.',

	'PersonalMessagesSection'	=> 'Osebna sporočila',
	'AllowIntercomDefault'		=> 'Dovoli zasebna sporočila:',
	'AllowIntercomDefaultInfo'	=> 'Omogočitev te možnosti drugim uporabnikom dovoli, da prejemniku pošiljajo osebna sporočila na njegov e-poštni naslov, ne da bi razkrili naslov.',
	'AllowMassemailDefault'		=> 'Dovoli množično e-pošto:',
	'AllowMassemailDefaultInfo'	=> 'Sporočila pošiljajte le tistim uporabnikom, ki so skrbnikom dovolili, da jim pošiljajo informacije po e-pošti.',

	// Resync settings
	'Synchronize'				=> 'Sinhroniziraj',
	'UserStatsSynched'			=> 'Statistika uporabnikov je sinhronizirana.',
	'PageStatsSynched'			=> 'Statistika strani je sinhronizirana.',
	'FeedsUpdated'				=> 'Viri RSS so posodobljeni.',
	'SiteMapCreated'			=> 'Nova različica zemljevida mesta je bila uspešno ustvarjena.',
	'ParseNextBatch'			=> 'Razčleni naslednjo skupino strani:',
	'WikiLinksRestored'			=> 'Povezave wiki so obnovljene.',

	'LogUserStatsSynched'		=> 'Sinhronizirana statistika uporabnikov',
	'LogPageStatsSynched'		=> 'Sinhronizirana statistika strani',
	'LogFeedsUpdated'			=> 'Sinhronizirani viri RSS',
	'LogPageBodySynched'		=> 'Ponovno razčlenjeno telo strani in povezave',

	'UserStats'					=> 'Statistika uporabnikov',
	'UserStatsInfo'				=> 'Statistika uporabnikov (število komentarjev, strani v lasti, revizij in datotek) se lahko v nekaterih okoliščih razlikuje od dejanskih podatkov. <br>Ta operacija omogoča posodobitev statistike, da se ujema z dejanskimi podatki v bazi podatkov.',
	'PageStats'					=> 'Statistika strani',
	'PageStatsInfo'				=> 'Statistika strani (število komentarjev, datotek in revizij) se lahko v nekaterih okoliščih razlikuje od dejanskih podatkov. <br>Ta operacija omogoča posodobitev statistike, da se ujema z dejanskimi podatki v bazi podatkov.',

	'AttachmentsInfo'			=> 'Posodobite zgoščeno vrednost vseh prilog v bazi podatkov.',
	'AttachmentsSynched'		=> 'Vse datoteke prilog so bile ponovno zgoščene',
	'LogAttachmentsSynched'		=> 'Vse datoteke prilog so bile ponovno zgoščene',

	'Feeds'						=> 'Viri',
	'FeedsInfo'					=> 'Pri neposrednem urejanju strani v bazi podatkov vsebina virov RSS morda ne odraža sprememb. <br>Ta funkcija sinhronizira kanale RSS s trenutnim stanjem baze podatkov.',
	'XmlSiteMap'				=> 'XML sitemap',
	'XmlSiteMapInfo'			=> 'Ta funkcija sinhronizira XML sitemap s trenutnim stanjem baze podatkov.',
	'XmlSiteMapPeriod'			=> 'Obdobje %1 dni. Nazadnje zapisan %2.',
	'XmlSiteMapView'			=> 'Prikaži sitemap v novem oknu.',

	'ReparseBody'				=> 'Ponovno razčleni vse strani',
	'ReparseBodyInfo'			=> 'Izprazni <code>body_r</code> v tabeli strani, da se vsaka stran ob naslednjem prikazu znova izriše. To je lahko koristno, če ste spremenili oblikovalnik ali domeno svojega wikija.',
	'PreparsedBodyPurged'		=> 'Polje <code>body_r</code> v tabeli strani je bilo izpraznjeno.',

	'WikiLinksResync'			=> 'Povezave wiki',
	'WikiLinksResyncInfo'		=> 'Ponovno izriše vse znotrajmestne povezave in obnovi vsebino tabel <code>page_link</code> in <code>file_link</code> v primeru poškodbe ali prestavitve (to lahko traja precej časa).',
	'RecompilePage'				=> 'Ponovno sestavi vse strani (izjemno drago)',
	'ResyncOptions'				=> 'Dodatne možnosti',
	'RecompilePageLimit'		=> 'Število strani, razčlenjenih naenkrat.',

	// Email settings
	'EmaiSettingsInfo'			=> 'Te informacije se uporabljajo, ko motor pošilja e-pošto vašim uporabnikom. Preverite, da je navedeni e-poštni naslov veljaven, saj bodo sporočila, ki se vrnejo ali niso dostavljena, najverjetneje poslana na ta naslov. Če vaš gostovalnik ne ponuja lastne storitve za e-pošto (na podlagi PHP), lahko sporočila pošiljate neposredno prek SMTP. To zahteva naslov ustreznega strežnika (po potrebi vprašajte svojega gostovalnika). Če strežnik zahteva overjanje (in samo če ga), vnesite potrebno uporabniško ime, geslo in način overjanja.',

	'EmailSettingsUpdated'		=> 'Nastavitve e-pošte so posodobljene',

	'EmailFunctionName'			=> 'Ime e-poštne funkcije:',
	'EmailFunctionNameInfo'		=> 'E-poštna funkcija, ki se uporablja za pošiljanje pošte prek PHP.',
	'UseSmtpInfo'				=> 'Izberite <code>SMTP</code>, če želite ali morate pošiljati e-pošto prek imenovanega strežnika in ne prek lokalne e-poštne funkcije.',

	'EnableEmail'				=> 'Omogoči e-pošto:',
	'EnableEmailInfo'			=> 'Omogoči pošiljanje e-pošte.',

	'EmailIdentitySettings'		=> 'Identitete e-pošte spletnega mesta',
	'FromEmailName'				=> 'Ime pošiljatelja:',
	'FromEmailNameInfo'			=> 'Ime pošiljatelja, ki se uporablja za glavo <code>From:</code> pri vseh obvestilih po e-pošti, poslanih z mesta.',
	'EmailSubjectPrefix'		=> 'Predpona zadeve:',
	'EmailSubjectPrefixInfo'	=> 'Druga predpona zadeve e-pošte, npr. <code>[Predpona] Tema</code>. Če ni določena, je privzeta predpona Ime mesta: %1.',

	'NoReplyEmail'				=> 'Naslov za odgovore »ne«:',
	'NoReplyEmailInfo'			=> 'Ta naslov, npr. <code>noreply@example.com</code>, se bo pojavil v polju e-poštnega naslova <code>From:</code> pri vseh obvestilih po e-pošti, poslanih z mesta.',
	'AdminEmail'				=> 'E-poštni naslov lastnika mesta:',
	'AdminEmailInfo'			=> 'Ta naslov se uporablja za skrbniške namene, kot je obvestilo o novem uporabniku.',
	'AbuseEmail'				=> 'E-poštni naslov za zlorabe:',
	'AbuseEmailInfo'			=> 'Naslov za zahteve nujnih zadev: registracija tuje e-pošte itd. Lahko je enak e-poštnemu naslovu lastnika mesta.',

	'SendTestEmail'				=> 'Pošlji testno e-pošto',
	'SendTestEmailInfo'			=> 'To pošlje testno e-pošto na naslov, določen v vašem računu.',
	'TestEmailSubject'			=> 'Vaš wiki je pravilno nastavljen za pošiljanje e-pošte',
	'TestEmailBody'				=> 'Če ste prejeli to sporočilo, je vaš wiki pravilno nastavljen za pošiljanje e-pošte.',
	'TestEmailMessage'			=> 'Testna e-pošta je bila poslana.<br>Če je ne prejmete, preverite nastavitve e-pošte.',

	'SmtpSettings'				=> 'Nastavitve SMTP',
	'SmtpAutoTls'				=> 'Priložnostni TLS:',
	'SmtpAutoTlsInfo'			=> 'Samodejno omogoči šifriranje, če ugotovi, da strežnik ponuja šifriranje TLS (po tem, ko se povežete s strežnikom), čeprav niste nastavili načina povezave <code>SMTPSecure</code>.',
	'SmtpConnectionMode'		=> 'Način povezave za SMTP:',
	'SmtpConnectionModeInfo'	=> 'Uporablja se le, če je potrebno uporabniško ime in geslo. Če niste prepričani, katero metodo uporabiti, vprašajte svojega ponudnika.',
	'SmtpPassword'				=> 'Geslo SMTP:',
	'SmtpPasswordInfo'			=> 'Geslo vnesite le, če ga vaš strežnik SMTP zahteva.<br><em><strong>Opozorilo:</strong> To geslo bo shranjeno kot čisti besedilo v bazi podatkov, vidno vsakomur, ki ima dostop do vaše baze podatkov ali lahko ogleda to konfiguracijsko stran.</em>',
	'SmtpPort'					=> 'Vrata strežnika SMTP:',
	'SmtpPortInfo'				=> 'To spremenite le, če veste, da je vaš strežnik SMTP na drugih vratih. <br>(privzeto: <code>tls</code> na vratih 587 (ali morda 25) in <code>ssl</code> na vratih 465).',
	'SmtpServer'				=> 'Naslov strežnika SMTP:',
	'SmtpServerInfo'			=> 'Upoštevajte, da morate navesti protokol, ki ga uporablja vaš strežnik. Če uporabljate SSL, mora biti to <code>ssl://mail.example.com</code>.',
	'SmtpUsername'				=> 'Uporabniško ime SMTP:',
	'SmtpUsernameInfo'			=> 'Uporabniško ime vnesite le, če ga vaš strežnik SMTP zahteva.',

	// Upload settings
	'UploadSettingsInfo'		=> 'Tu lahko nastavite glavne nastavitve prilog in z njimi povezane posebne kategorije.',
	'UploadSettingsUpdated'		=> 'Nastavitve nalaganja so posodobljene',

	'FileUploadsSection'		=> 'Nalaganje datotek',
	'RegisteredUsers'			=> 'registrirani uporabniki',
	'RightToUpload'				=> 'Dovoljenja za nalaganje datotek:',
	'RightToUploadInfo'			=> '<code>admins</code> pomeni, da lahko datoteke nalagajo le uporabniki v skupini skrbnikov. <code>1</code> pomeni, da je nalaganje odprto registriranim uporabnikom. <code>0</code> pomeni, da je nalaganje onemogočeno.',
	'UploadMaxFilesize'			=> 'Največja velikost datoteke:',
	'UploadMaxFilesizeInfo'		=> 'Največja velikost vsake datoteke. Če je ta vrednost 0, je največja naložena velikost datoteke omejena le z vašo konfiguracijo PHP.',
	'UploadQuota'				=> 'Skupna količina prilog:',
	'UploadQuotaInfo'			=> 'Največji razpoložljivi prostor za prilog za celoten wiki, pri čemer <code>0</code> pomeni brez omejitev. Uporabljeno %1.',
	'UploadQuotaUser'			=> 'Količinska omejitev na uporabnika:',
	'UploadQuotaUserInfo'		=> 'Omejitev količine prostora, ki ga lahko naloži en uporabnik, pri čemer <code>0</code> pomeni brez omejitev.',

	'FileTypes'					=> 'Vrste datotek',
	'UploadOnlyImages'			=> 'Dovoli nalaganje le slik:',
	'UploadOnlyImagesInfo'		=> 'Na strani dovoli nalaganje le datotek s slikami.',
	'AllowedUploadExts'			=> 'Dovoljene vrste datotek:',
	'AllowedUploadExtsInfo'		=> 'Dovoljene pripone za nalaganje datotek, ločene z vejicami (tj. <code>png, ogg, mp4</code>); sicer so dovoljene vse pripone datotek.<br>Dovoljene pripone datotek omejite na najmanjši nabor, potreben za pravilno delovanje vašega mesta.',
	'CheckMimetype'				=> 'Preveri vrsto MIME:',
	'CheckMimetypeInfo'			=> 'Nekateri brskalniki se lahko prepričajo, da naložene datoteke imajo napačno vrsto MIME. Ta možnost zagotovi, da so take datoteke zavrnjene.',
	'SvgSanitizer'				=> 'Čiščenje SVG:',
	'SvgSanitizerInfo'			=> 'To omogoči čiščenje datotek SVG, da se preprečijo naložene ranljivosti SVG/XML.',
	'TranslitFileName'			=> 'Preoblikuj imena datotek:',
	'TranslitFileNameInfo'		=> 'Če je to mogoče in ni potrebe po znakih Unicode, je zelo priporočljivo, da v imenih datotek sprejemate le alfanumerične znake.',
	'TranslitCaseFolding'		=> 'Pretvori imena datotek v male črke:',
	'TranslitCaseFoldingInfo'	=> 'Ta možnost je učinkovita le z aktivnim preoblikovanjem.',

	'Thumbnails'				=> 'Miniature',
	'CreateThumbnail'			=> 'Ustvari miniatur:',
	'CreateThumbnailInfo'		=> 'Ustvari miniatur v vseh mogočih okoliščinah.',
	'ImageQuality'				=> 'Prednastavitev kakovosti slike:',
	'ImageQualityInfo'			=> 'Kakovost pri pomanjševanju miniature. Prednastavitve izbirajo vrednosti za posamezne kodeke, ki dajo primerljiv zaznavni rezultat.',
	'MaxImageArea'				=> 'Največja površina slike:',
	'MaxImageAreaInfo'			=> 'Največje število slikovnih pik, ki jih ima lahko izvorna slika. To postavlja omejitev porabe pomnilnika za stran razširitve slike.<br><code>-1</code> pomeni, da velikosti slike ne bo preveril pred pomanjševanjem. <code>0</code> pomeni, da jo bo določil samodejno.',
	'MaxThumbWidth'				=> 'Največja širina miniature v slikovnih pikah:',
	'MaxThumbWidthInfo'			=> 'Ustvarjena miniature ne bo širša od tu nastavljene vrednosti.',
	'MinThumbFilesize'			=> 'Najmanjša velikost datoteke miniature:',
	'MinThumbFilesizeInfo'		=> 'Za slike, manjše od te velikosti, miniature ne ustvarjamo.',
	'MaxImageWidth'				=> 'Omejitev velikosti slike na straneh:',
	'MaxImageWidthInfo'			=> 'Največja širina, ki jo ima lahko slika na straneh, sicer se ustvari pomanjšana miniature.',

	// Deleted module
	'DeletedObjectsInfo'		=> "Seznam odstranjenih strani, revizij in datotek.\n									Odstranite ali obnovite strani, revizije ali datoteke iz baze podatkov s klikom na povezavo <em>Odstrani</em>\n									or <em>Obnovi</em> v ustrezni vrstici. (Bodite previdni, za brisanje ni zahtevane potrditve!)",

	// Filter module
	'FilterSettingsInfo'		=> 'Besede, ki bodo na vašem wikiju samodejno cenzurirane.',
	'FilterSettingsUpdated'		=> 'Nastavitve filtra neželene pošte so posodobljene',

	'WordCensoringSection'		=> 'Cenzura besed',
	'SPAMFilter'				=> 'Filter neželene pošte:',
	'SPAMFilterInfo'			=> 'Omogočanje filtra neželene pošte',
	'WordList'					=> 'Seznam besed:',
	'WordListInfo'				=> 'Beseda ali izraz <code>fragment</code>, ki se uvrsti na črni seznam (ena na vrstico)',

	// Log module
	'LogFilterTip'				=> 'Filtriraj dogodke po merilu:',
	'LogAdvancedFilter'			=> 'Napredni filter',
	'LogLevel'					=> 'Raven',
	'LogLevelFilters'	=> [
		'1'		=> 'ni manj kot',
		'2'		=> 'ni več kot',
		'3'		=> 'enako',
	],
	'LogDate'					=> 'Datum',
	'LogEvent'					=> 'Dogodek',
	'LogUsername'				=> 'Uporabniško ime',
	'LogLevels'	=> [
		'1'		=> 'kritično',
		'2'		=> 'najvišje',
		'3'		=> 'visoko',
		'4'		=> 'srednje',
		'5'		=> 'nizko',
		'6'		=> 'najnižje',
		'7'		=> 'razhroščevanje',
	],

	'LogCollapse'        => 'strni',
	'LogExpand'          => 'razširi',
	'LogType'              => 'Vrsta',
	'LogSearch'            => 'Iskanje',
	'LogSearchPlaceholder' => 'iskanje sporočil...',
	'LogUserId'            => 'ID uporabnika',
	'LogExactMatch'        => 'natančno ujemanje',
	'LogFrom'              => 'Od',
	'LogTo'                => 'Do',
	'LogSupportKey'        => 'Ključ za podporo',
	'LogContext'           => 'Kontekst',
	'LogTarget'            => 'Cilj',
	'LogUserAgent'         => 'Uporabniški agent',
	'LogReferer'           => 'Referer',
	'LogTotal'             => 'Skupaj',
	'LogFilteredBy'        => 'Filtrirano po',
	'LogClearFilter'       => 'Počisti filter',
	'LogActions'           => 'Dejanja',
	'LogDelete'            => 'Izbriši',
	'LogDeleteConfirm'     => 'Izbrišete ta vnos dnevnika?',
	'LogDeleteSelected'    => 'Izbriši izbrano',
	'LogBulkAction'        => '— množinsko dejanje —',
	'LogApply'             => 'Uporabi',
	'LogExportCSV'         => 'Izvozi CSV',
	'LogExportJSON'        => 'Izvozi JSON',
	'LogPurged'            => 'Tabela dnevnika je bila izpraznjena.',
	'LogPurgedFiltered'     => 'Z filtrom je bilo izbrisanih %1 vnosov dnevnika.',
	'LogDeleted'           => 'Vnos dnevnika je izbrisan.',
	'LogDeletedBulk'        => 'Izbrisanih je bilo %1 vnosov dnevnika.',
	'LogPurgeSection'      => 'Destruktivne operacije',
	'LogPurgeWarning'      => 'Trenutnemu pogledu ustreza %1 vnosov. Uporabljajte previdno.',
	'LogPurgeConfirm'      => 'Razumem, da bo to trajno izbrisalo vnose dnevnika',
	'LogPurgeFiltered'     => 'Izprazni filtrirane vnose',
	'LogPurgeFilteredConfirm' => 'Izbrišete vse vnose, ki se ujemajo s trenutnim filtrom? Tega ni mogoče razveljaviti.',
	'LogPurgeAll'          => 'Izprazni CELOTEN dnevnik',
	'LogPurgeAllConfirm'   => 'Izbrišete VSE vnose dnevnika v bazi podatkov? Tega ni mogoče razveljaviti.',
	'LogFindRelated'       => 'Poišči povezane vnose',
	'LogNoMatch'           => 'Trenutnemu filtru ne ustreza noben vnos dnevnika.',

	'LogMarkAll'                => 'Označi vse vrstice na tej strani',
	'LogMarkNone'               => 'Odstrani oznake z vseh vrstic',
	'LogSelectRow'              => 'Izberi vrstico',

	// Massemail module
	'MassemailInfo'				=> 'Tu lahko pošljete sporočilo bodisi (1) vsem svojim uporabnikom bodisi (2) vsem uporabnikom določene skupine, ki so omogočili prejemanje množične e-pošte. E-pošta bo poslana na navedeni skrbniški e-poštni naslov, vsem prejemnikom pa bo poslana nevidna kopija (BCC). Privzeta nastavitev vključuje največ 20 prejemnikov v takem sporočilu. Če je prejemnikov več kot 20, bodo poslana dodatna sporočila. Če pošiljate e-pošto večji skupini ljudi, se po pošilitvi potrpite in ne ustavite strani na polovici. Množična e-pošta lahko traja dolgo. Obvestili boste, ko bo skript končan.',
	'LogMassemail'				=> 'Množična e-pošta %1 za skupino / uporabnika ',
	'MassemailSend'				=> 'Pošlji množično e-pošto',

	'NoEmailMessage'			=> 'Vnesti morate sporočilo.',
	'NoEmailSubject'			=> 'Določiti morate zadevo svojega sporočila.',
	'NoEmailRecipient'			=> 'Določiti morate vsaj enega uporabnika ali uporabniško skupino.',

	'MassemailSection'			=> 'Množična e-pošta',
	'MessageSubject'			=> 'Zadeva:',
	'MessageSubjectInfo'		=> '',
	'YourMessage'				=> 'Vaše sporočilo:',
	'YourMessageInfo'			=> 'Upoštevajte, da lahko vnesete le čisti besedilo. Pred pošiljanjem bodo vse oznake odstranjene.',

	'NoUser'					=> 'Brez uporabnika',
	'NoUserGroup'				=> 'Brez uporabniške skupine',

	'SendToGroup'				=> 'Pošlji skupini:',
	'SendToUser'				=> 'Pošlji uporabniku:',
	'SendToUserInfo'			=> 'Množično e-pošto bodo prejeli le uporabniki, ki skrbnikom dovolijo, da jim pošiljajo informacije po e-pošti. Ta možnost je na voljo v njihovih uporabniških nastavitvah pod Obvestila.',

	// System message module
	'SystemMessageInfo'			=> '',
	'SysMsgUpdated'				=> 'Sistemsko sporočilo je posodobljeno',

	'SysMsgSection'				=> 'Sistemsko sporočilo',
	'SysMsg'					=> 'Sistemsko sporočilo:',
	'SysMsgInfo'				=> 'Vaše besedilo tukaj',

	'SysMsgType'				=> 'Vrsta:',
	'SysMsgTypeInfo'			=> 'Vrsta sporočila (CSS).',
	'SysMsgAudience'			=> 'Ciljna skupina:',
	'SysMsgAudienceInfo'		=> 'Ciljna skupina, kateri je prikazano sistemsko sporočilo.',
	'EnableSysMsg'				=> 'Omogoči sistemsko sporočilo:',
	'EnableSysMsgInfo'			=> 'Prikaži sistemsko sporočilo.',

	// User approval module
	'ApproveNotExists'			=> 'Z gumbom Nastavi izberite vsaj enega uporabnika.',

	'LogUserApproved'			=> 'Uporabnik ##%1## odobren',
	'LogUserBlocked'			=> 'Uporabnik ##%1## blokiran',
	'LogUserDeleted'			=> 'Uporabnik ##%1## odstranjen iz baze podatkov',
	'LogUserCreated'			=> 'Ustvarjen nov uporabnik ##%1##',
	'LogUserUpdated'			=> 'Posodobljen uporabnik ##%1##',
	'LogUserPasswordReset'		=> 'Geslo uporabnika ##%1## je bilo uspešno ponastavljeno',

	'UserApproveInfo'			=> 'Odobrite nove uporabnike, preden se lahko prijavijo na mesto.',
	'Approve'					=> 'Odobri',
	'Deny'						=> 'Zavrni',
	'Pending'					=> 'V čakanju',
	'Approved'					=> 'Odobreno',
	'Denied'					=> 'Zavrnjeno',

	// DB Backup module
	'BackupStructure'			=> 'Struktura',
	'BackupData'				=> 'Podatki',
	'BackupFolder'				=> 'Mapa',
	'BackupTable'				=> 'Tabela',
	'BackupCluster'				=> 'Klaster:',
	'BackupFiles'				=> 'Datoteke',
	'BackupNote'				=> 'Opomba:',
	'BackupSettings'			=> 'Določite želeni način varnostne kopije.<br>Koreni klaster ne vpliva na varnostno kopijo globalnih datotek in datotek predpomnilnika (če sta izbrani, sta vedno shranjeni v celoti).<br><br><strong>Pozor</strong>: Da ne pride do izgube podatkov iz baze, ko določite koreni klaster, tabel iz te varnostne kopije ne bo treba preoblikovati, prav tako kot pri varnostni kopiji, ki vsebuje le strukturo tabel brez podatkov. Za popolno pretvorbo tabel v obliko varnostne kopije morate narediti <em>varnostno kopijo celotne baze podatkov (struktura in podatki) brez določitve klasterja</em>.',
	'BackupCompleted'			=> 'Varnostna kopija in arhiviranje sta končana.<br>Datoteke paketa varnostne kopije so shranjene v podmapo %1.<br>Za prenos uporabite FTP (pri kopiranju vzdržujte strukturo map in imena datotek).<br> Za obnovo varnostne kopije ali odstranitev paketa obiščite <a href="%2">Obnova baze podatkov</a>.',
	'LogSavedBackup'			=> 'Shranjena varnostna kopija baze ##%1##',
	'Backup'					=> 'Varnostna kopija',
	'CantReadFile'				=> 'Datoteke %1 ni mogoče prebrati.',

	// DB Restore module
	'RestoreInfo'				=> 'Obnovite lahko katerokoli najdeno varnostno kopijo ali jo odstranite s strežnika.',
	'ConfirmDbRestore'			=> 'Ali želite obnoviti varnostno kopijo %1?',
	'ConfirmDbRestoreInfo'		=> 'Prosimo, počakajte, to lahko traja nekaj časa.',
	'RestoreWrongVersion'		=> 'Napačna različica WackoWiki!',
	'DirectoryNotExecutable'	=> 'Mapa %1 ni izvedljiva.',
	'BackupDelete'				=> 'Ali res želite odstraniti varnostno kopijo %1?',
	'BackupDeleteInfo'			=> '',
	'RestoreOptions'			=> 'Dodatne možnosti obnove:',
	'RestoreOptionsInfo'		=> '* Pred obnovo <strong>varnostne kopije klasterja</strong> ciljne tabele niso izbrisane (da ne pride do izgube podatkov klasterjev, ki niso varnostno kopirani). Zato med obnovo pride do podvojenih zapisov. V običajnem načinu bodo vsi zamenjani z zapisi iz varnostne kopije (z SQL <code>REPLACE</code>), če pa je to polje označeno, so vsi podvojeni zapisi preskočeni (ohranijo se trenutne vrednosti zapisov), v tabelo pa se dodajo le zapisi z novimi ključi (SQL <code>INSERT IGNORE</code>).<br><strong>Opomba</strong>: Pri obnovi popolne varnostne kopije mesta ta možnost nima pomena.<br><br>** Če varnostna kopija vsebuje uporabniške datoteke (globalne in posamezne strani, datoteke predpomnilnika itd.), jih v običajnem načinu pri obnovi zamenjajo obstoječe datoteke z enakimi imeni in se namestijo v isto mapo. Ta možnost vam omogoča, da shranite trenutne kopije datotek in obnovite le nove datoteke (manjkajoče na strežniku).',
	'IgnoreDuplicatedKeysNr'	=> 'Prezri podvojene ključe tabele (ne zamenjaj)',
	'IgnoreSameFiles'			=> 'Prezri enake datoteke (ne prepiši)',
	'NoBackupsAvailable'		=> 'Ni varnostnih kopij.',
	'BackupEntireSite'			=> 'Celotno mesto',
	'BackupRestored'			=> 'Varnostna kopija je obnovljena, povzetek poročila je priložen spodaj. Če želite izbrisati ta paket varnostne kopije, kliknite',
	'BackupRemoved'				=> 'Izbrana varnostna kopija je bila uspešno odstranjena.',
	'LogRemovedBackup'			=> 'Odstranjena varnostna kopija baze ##%1##',

	'DbEngineInvalid'			=> 'Neveljaven motor baze podatkov, pričakuje %1',
	'RestoreStarted'			=> 'Začeta obnova',
	'RestoreParameters'			=> 'Uporabljeni parametri',
	'IgnoreDuplicatedKeys'		=> 'Prezri podvojene ključe',
	'IgnoreDuplicatedFiles'		=> 'Prezri podvojene datoteke',
	'SavedCluster'				=> 'Shranjen klaster',
	'DataProtection'			=> 'Varovanje podatkov – %1 izpuščen',
	'AssumeDropTable'			=> 'Predpostavi %1',
	'RestoreSQLiteDatabase'		=> 'Obnavljanje baze podatkov SQLite',
	'SQLiteDatabaseRestored'	=> 'Baza podatkov je bila uspešno obnovljena iz:',
	'RestoreTableStructure'		=> 'Obnavljanje strukture tabel',
	'RunSqlQueries'				=> 'Izvedi navodila SQL:',
	'CompletedSqlQueries'		=> 'Dokončano. Obdelana navodila:',
	'NoTableStructure'			=> 'Struktura tabel ni bila shranjena – preskoči',
	'RestoreRecords'			=> 'Obnovi vsebino tabel',
	'ProcessTablesDump'			=> 'Samo prenesi in obdela izpise tabel',
	'Instruction'				=> 'Navodilo',
	'RestoredRecords'			=> 'zapisi:',
	'RecordsRestoreDone'		=> 'Dokončano. Skupno vnosov:',
	'SkippedRecords'			=> 'Podatki niso shranjeni – preskoči',
	'RestoringFiles'			=> 'Obnavljanje datotek',
	'DecompressAndStore'		=> 'Razširi in shrani vsebino map',
	'HomonymicFiles'			=> 'homonymne datoteke',
	'RestoreSkip'				=> 'preskoči',
	'RestoreReplace'			=> 'zamenjaj',
	'RestoreFile'				=> 'Datoteka:',
	'RestoredFiles'				=> 'obnovljeno:',
	'SkippedFiles'				=> 'preskočeno:',
	'FileRestoreDone'			=> 'Dokončano. Skupno datotek:',
	'FilesAll'					=> 'vse:',
	'SkipFiles'					=> 'Datoteke niso shranjene – preskoči',
	'RestoreDone'				=> 'OBNOVA JE KONČANA',

	'BackupCreationDate'		=> 'Datum ustvarjanja',
	'BackupPackageContents'		=> 'Vsebina paketa',
	'BackupRestore'				=> 'Obnova',
	'BackupRemove'				=> 'Odstrani',
	'RestoreYes'				=> 'Da',
	'RestoreNo'					=> 'Ne',
	'LogDbRestored'				=> 'Varnostna kopija ##%1## baze podatkov je obnovljena.',

	'BackupArchived'			=> 'Varnostna kopija %1 je arhivirana.',
	'BackupArchiveExists'		=> 'Arhiv varnostne kopije %1 že obstaja.',
	'LogBackupArchived'			=> 'Varnostna kopija ##%1## je arhivirana.',

	// User module
	'UsersInfo'					=> 'Tu lahko spremenite podatke uporabnikov in določene posebne možnosti.',

	'UsersAdded'				=> 'Uporabnik dodan',
	'UsersDeleteInfo'			=> 'Izbriši uporabnika:',
	'EditButton'				=> 'Uredi',
	'UsersAddNew'				=> 'Dodaj novega uporabnika',
	'UsersDelete'				=> 'Ali res želite odstraniti uporabnika %1?',
	'UsersDeleted'				=> 'Uporabnik %1 je bil izbrisan iz baze podatkov.',
	'UsersRename'				=> 'Preimenuj uporabnika %1 v',
	'UsersRenameInfo'			=> '* Opomba: Sprememba bo vplivala na vse strani, ki so dodeljene temu uporabniku.',
	'UsersUpdated'				=> 'Uporabnik je bil uspešno posodobljen.',

	'UserIP'					=> 'IP',
	'UserSignuptime'			=> 'Čas registracije',
	'UserActions'				=> 'Dejanja',
	'NoMatchingUser'			=> 'Ni uporabnikov, ki ustrezajo merilom',

	'UserAccountNotify'			=> 'Obvesti uporabnika',
	'UserNotifySignup'			=> 'obvesti uporabnika o novem računu',
	'UserVerifyEmail'			=> 'nastavi žeton za potrditev e-pošte in dodaj povezavo za potrditev e-pošte',
	'UserReVerifyEmail'			=> 'Ponovno pošlji žeton za potrditev e-pošte',

	// Groups module
	'GroupsInfo'				=> 'V tem panelu lahko upravljate vse svoje skupine uporabnikov. Lahko izbrišete, ustvarite in uredite obstoječe skupine. Poleg tega lahko izberete vodje skupin, preklopite med odprto/skrito/zaprto skupino ter določite ime in opis skupine.',

	'LogMembersUpdated'			=> 'Posodobljeni člani skupine uporabnikov',
	'LogMemberAdded'			=> 'Član ##%1## je dodan v skupino ##%2##',
	'LogMemberRemoved'			=> 'Član ##%1## je odstranjen iz skupine ##%2##',
	'LogGroupCreated'			=> 'Ustvarjena nova skupina ##%1##',
	'LogGroupRenamed'			=> 'Skupina ##%1## je preimenovana v ##%2##',
	'LogGroupRemoved'			=> 'Odstranjena skupina ##%1##',

	'GroupsMembersFor'			=> 'Člani skupine',
	'GroupsDescription'			=> 'Opis',
	'GroupsModerator'			=> 'Moderator',
	'GroupsOpen'				=> 'Odprta',
	'GroupsActive'				=> 'Dejavna',
	'GroupsTip'					=> 'Kliknite za urejanje skupine',
	'GroupsUpdated'				=> 'Skupine so posodobljene',
	'GroupsAlreadyExists'		=> 'Ta skupina že obstaja.',
	'GroupsAdded'				=> 'Skupina je bila uspešno dodana.',
	'GroupsRenamed'				=> 'Skupina je bila uspešno preimenovana.',
	'GroupsDeleted'				=> 'Skupina %1 in vse povezane strani so bile izbrisane iz baze podatkov.',
	'GroupsAdd'					=> 'Dodaj novo skupino',
	'GroupsRename'				=> 'Preimenuj skupino %1 v',
	'GroupsRenameInfo'			=> '* Opomba: Sprememba bo vplivala na vse strani, ki so dodeljene tej skupini.',
	'GroupsDelete'				=> 'Ali res želite odstraniti skupino %1?',
	'GroupsDeleteInfo'			=> '* Opomba: Sprememba bo vplivala na vse člane, ki so dodeljeni tej skupini.',
	'GroupsIsSystem'			=> 'Skupina %1 pripada sistemu in je ni mogoče odstraniti.',
	'GroupsStoreButton'			=> 'Shrani skupine',
	'GroupsEditInfo'			=> 'Za urejanje seznama skupin izberite radijski gumb.',

	'GroupAddMember'			=> 'Dodaj člana',
	'GroupRemoveMember'			=> 'Odstrani člana',
	'GroupAddNew'				=> 'Dodaj skupino',
	'GroupEdit'					=> 'Uredi skupino',
	'GroupDelete'				=> 'Odstrani skupino',

	'MembersAddNew'				=> 'Dodaj novega člana',
	'MembersAdded'				=> 'Novi član je bil uspešno dodan v skupino.',
	'MembersRemove'				=> 'Ali res želite odstraniti člana %1?',
	'MembersRemoved'			=> 'Član je bil odstranjen iz skupine.',

	// Statistics module
	'DbStatSection'				=> 'Statistika baze podatkov',
	'DbTable'					=> 'Tabela',
	'DbRecords'					=> 'Zapisi',
	'DbSize'					=> 'Velikost',
	'DbIndex'					=> 'Indeks',
	'DbTotal'					=> 'Skupaj',

	'FileStatSection'			=> 'Statistika datotečnega sistema',
	'FileFolder'				=> 'Mapa',
	'FileFiles'					=> 'Datoteke',
	'FileSize'					=> 'Velikost',
	'FileTotal'					=> 'Skupaj',

	// Sysinfo module
	'SysInfo'					=> 'Podatki o različici:',
	'SysParameter'				=> 'Parameter',
	'SysValues'					=> 'Vrednosti',

	'WackoVersion'				=> 'WackoWiki',
	'LastWackoUpdate'			=> 'Zadnja posodobitev',
	'ServerOS'					=> 'OS',
	'ServerName'				=> 'Ime strežnika',
	'WebServer'					=> 'Spletni strežnik',
	'HttpProtocol'				=> 'Protokol HTTP',
	'DbVersion'					=> 'Baza podatkov',
	'SqlModesGlobal'			=> 'Globalni načini SQL',
	'SqlModesSession'			=> 'Načini SQL seje',
	'IcuVersion'				=> 'ICU',
	'PhpVersion'				=> 'PHP',
	'MemoryLimit'				=> 'Pomnilnik',
	'UploadFilesizeMax'			=> 'Največja velikost nalaganja',
	'PostMaxSize'				=> 'Največja velikost POST',
	'MaxExecutionTime'			=> 'Največji čas izvajanja',
	'SessionPath'				=> 'Pot seje',
	'PhpDefaultCharset'			=> 'Privzeta kodna stran PHP',
	'GZipCompression'			=> 'Stiskanje GZip',
	'PhpExtensions'				=> 'Razširitve PHP',
	'ApacheModules'				=> 'Moduli Apache',

	// DB repair module
	'DbRepairSection'			=> 'Popravilo baze podatkov',
	'DbRepair'					=> 'Popravilo baze podatkov',
	'DbRepairInfo'				=> 'Ta skript lahko samodejno poišče nekatere pogoste težave v bazi podatkov in jih popravi. Popravljanje lahko traja dlje, zato prosimo, da ste potrpežljivi.',

	'DbOptimizeRepairSection'	=> 'Popravilo in optimizacija baze podatkov',
	'DbOptimizeRepair'			=> 'Popravilo in optimizacija baze podatkov',
	'DbOptimizeRepairInfo'		=> 'Ta skript lahko poskusi tudi optimizirati bazo podatkov. To v nekaterih okoliščih izboljša zmogljivost. Popravljanje in optimizacija baze podatkov lahko trajata dolgo, baza pa je med optimizacijo zaklenjena.',

	'TableOk'					=> 'Tabela %1 je v redu.',
	'TableNotOk'				=> 'Tabela %1 ni v redu. Sporoča naslednjo napako: %2. Ta skript bo poskusil popraviti to tabelo&hellip;',
	'TableRepaired'				=> 'Tabela %1 je bila uspešno popravljena.',
	'TableRepairFailed'			=> 'Tabele %1 ni bilo mogoče popraviti. <br>Napaka: %2',
	'TableAlreadyOptimized'		=> 'Tabela %1 je že optimizirana.',
	'TableOptimized'			=> 'Tabela %1 je bila uspešno optimizirana.',
	'TableOptimizeFailed'		=> 'Tabele %1 ni bilo mogoče optimizirati. <br>Napaka: %2',
	'TableNotRepaired'			=> 'Nekaterih težav v bazi podatkov ni bilo mogoče popraviti.',
	'RepairsComplete'			=> 'Popravila so končana',

	// Inconsistencies module
	'InconsistenciesInfo'		=> 'Prikaži in popravi neskladja, izbriši ali dodeli osamljene zapise novemu uporabniku oziroma vrednosti.',
	'Inconsistencies'			=> 'Neskladja',
	'CheckDatabase'				=> 'Baza podatkov',
	'CheckDatabaseInfo'			=> 'Prikaže neskladja med zapisi v bazi podatkov.',
	'CheckFiles'				=> 'Datoteke',
	'CheckFilesInfo'			=> 'Prikaže opuščene datoteke, datoteke brez sklica v tabeli datotek.',
	'Records'					=> 'Zapisi',
	'InconsistenciesNone'		=> 'Ni najdenih neskladij podatkov.',
	'InconsistenciesDone'		=> 'Neskladja podatkov so odpravljena.',
	'InconsistenciesRemoved'	=> 'Odstranjena neskladja',
	'Check'						=> 'Preveri',
	'Solve'						=> 'Reši',

	// Bad Behaviour module
	'BbInfo'					=> 'Zazna in blokira neželjene spletne dostope, samodejnim robotom za pošto onemogoči dostop.<br>Za več informacij obiščite domačo stran %1.',
	'BbEnable'					=> 'Omogoči Bad Behaviour:',
	'BbEnableInfo'				=> 'Vse druge nastavitve lahko spremenite v mapi za konfiguracijo %1.',
	'BbStats'					=> 'Bad Behaviour je v zadnjih 7 dneh blokiral %1 poskusov dostopa.',

	'BbSummary'					=> 'Povzetek',
	'BbLog'						=> 'Dnevnik',
	'BbSettings'				=> 'Nastavitve',
	'BbWhitelist'				=> 'Bela lista',

	// --> Log
	'BbHits'					=> 'Zadetki',
	'BbRecordsFiltered'			=> 'Prikazujem %1 od %2 zapisov, filtriranih po',
	'BbStatus'					=> 'Stanje',
	'BbBlocked'					=> 'Blokirano',
	'BbPermitted'				=> 'Dovoljeno',
	'BbIp'						=> 'IP',
	'BbGetPost'					=> 'GET/POST',
	'BbUri'						=> 'URI',
	'BbRecordsAll'				=> 'Prikazujem vseh %1 zapisov',
	'BbShow'					=> 'Prikaži',
	'BbIpDateStatus'			=> 'IP/Datum/Stanje',
	'BbHeaders'					=> 'Glave',
	'BbEntity'					=> 'Entiteta',

	'BbSearchPlaceholder'        => 'Iskanje UA, URI, IP, gostitelj, support_key, stanje…',
	'BbFilterAnyCategory'        => 'Poljubna kategorija',
	'BbFilterAnyMethod'          => 'Poljubna metoda',
	'BbFilterAnyStatus'          => 'Poljubno stanje',
	'BbFilterBlockedOnly'        => 'Samo blokirani',
	'BbFilterPermittedOnly'      => 'Samo dovoljeni',
	'BbFilterApply'              => 'Uporabi',
	'BbFilterClear'              => 'Počisti filtre',
	'BbChipSearch'               => 'Iskanje',
	'BbChipCategory'             => 'Kategorija',
	'BbChipMethod'               => 'Metoda',
	'BbChipStatus'               => 'Stanje',
	'BbChipRemove'               => 'Odstrani ta filter',
	'BbFilterByCategory'         => 'Filtriraj po tej kategoriji',
	'BbSearchBySupportKey'       => 'Poišči po tem ključu podpore',

	// === Check flag (operator-marked records, exempt from autodelete) ===
	'BbFilterAnyCheck'         => 'Poljubno stanje preverjanja',
	'BbFilterCheckedOnly'      => 'Samo preverjeni',
	'BbFilterUncheckedOnly'    => 'Samo nepreverjeni',
	'BbChipCheck'              => 'Stanje preverjanja',
	'BbChecked'                => 'preverjeno',
	'BbUnchecked'              => 'nepreverjeno',
	'BbActionCheck'            => 'označi',
	'BbActionUncheck'          => 'odstrani oznako',
	'BbRowChecked'             => 'Vnos dnevnika je označen kot preverjen',
	'BbRowUnchecked'           => 'Vnos dnevnika ni več označen kot preverjen',
	'BbRowCheckedHint'         => 'Ta vnos je označen – izključen iz samodejnega čiščenja',
	'BbRowUncheckedHint'       => 'Označite ta vnos, da ga ohranite pri samodejnem čiščenju',
	'BbBulkCheckSelected'      => 'Označi kot preverjeno',
	'BbBulkUncheckSelected'    => 'Odstrani oznako preverjenega',
	'BbBulkChecked'            => 'Označenih %1 vnosov kot preverjene',
	'BbBulkUnchecked'          => 'Odstranjenih oznak z %1 vnosov',

	// --> Whitelist
	'BbOptionsSaved'			=> 'Možnosti so shranjene.',
	'BbWhitelistHint'			=> 'Neprimerno dodajanje na belo listo vas bo izpostavilo neželeni pošti ali pa bo povzročilo, da Bad Behaviour sploh ne bo deloval! NE DODAJAJTE NA BELO LISTO, če niste 100 % prepričani, da je to pravilno.',
	'BbIpAddress'				=> 'IP naslov',
	'BbIpAddressInfo'			=> 'Naslovi IP ali obsegi naslovov v formatu CIDR, ki bodo dodani na belo listo (en na vrstico)',
	'BbUrl'						=> 'URL',
	'BbUrlInfo'					=> 'Deli naslovov URL, ki se začnejo z / za imenom gostitelja spletnega mesta (en na vrstico)',
	'BbUserAgent'				=> 'Uporabniški agent',
	'BbUserAgentInfo'			=> 'Nizi uporabniškega agenta, ki bodo dodani na belo listo (en na vrstico)',

	// --> Settings
	'BbSettingsUpdated'			=> 'Posodobljene nastavitve Bad Behaviour',
	'BbLogRequest'				=> 'Zapisovanje zahteve HTTP',
	'BbLogVerbose'				=> 'Razhroščevalno',
	'BbLogNormal'				=> 'Običajno (priporočeno)',
	'BbLogOff'					=> 'Brez zapisovanja (ni priporočeno)',
	'BbSecurity'				=> 'Varnost',
	'BbStrict'					=> 'Strogo preverjanje',
	'BbStrictInfo'				=> 'blokira več neželene pošte, lahko pa blokira tudi nekatere ljudi',
	'BbOffsiteForms'			=> 'Dovoli pošiljanje obrazcev z drugih spletnih mest',
	'BbOffsiteFormsInfo'		=> 'zahtevano za OpenID; poveča prejeto neželeno pošto',
	'BbHttpbl'					=> 'http:BL',
	'BbHttpblInfo'				=> 'Za uporabo funkcij http:BL v Bad Behaviour morate imeti %1',
	'BbHttpblKey'				=> 'Ključ za dostop http:BL',
	'BbHttpblThreat'			=> 'Najmanjša raven nevarnosti (priporočeno 25)',
	'BbHttpblMaxage'			=> 'Največja starost podatkov (priporočeno 30)',
	'BbReverseProxy'			=> 'Obratni posredniški strežnik / ravnotežnik obremenitve',
	'BbReverseProxyInfo'		=> 'Če Bad Behaviour uporabljate za obratnim posredniškim strežnikom, ravnotežnikom obremenitve, pospeševalnikom HTTP, predpomnilnikom vsebine ali podobno tehnologijo, vklopite možnost Obratni posredniški strežnik.<br>Če je med vašim strežnikom in javnim internetom veriga dveh ali več obratnih posredniških strežnikov, morate določiti <em>vse</em> obsege IP naslovov (v formatu CIDR) vseh svojih posredniških strežnikov, ravnotežnikov obremenitve itd. Sicer Bad Behaviour morda ne bo mogel določiti pravega IP naslova odjemalca.<br>Poleg tega morajo vaši obratni posredniški strežniki v glavi HTTP nastaviti IP naslov internetnega odjemalca, od katerega so prejeli zahtevo. Če glave ne določite, bo uporabljena %1. Večina posredniških strežnikov že podpira X-Forwarded-For in takrat morate le preveriti, da je omogočen na vaših strežnikih. Druga pogosta imena glav sta %2 in %3.',
	'BbReverseProxyEnable'		=> 'Omogoči obratni posredniški strežnik',
	'BbReverseProxyHeader'		=> 'Glava z IP naslovom odjemalcev iz interneta',
	'BbReverseProxyAddresses'	=> 'Naslovi IP ali obsegi naslovov v formatu CIDR za vaše posredniške strežnike (en na vrstico)',

	'BbBehavioral'           => 'Analiza vedenja',
	'BbEnableBehavioral'     => 'Omogoči analizo vedenja (nenavadne hitrosti, menjavanje UA/IP)',
	'BbEnableBehavioralInfo' => 'Sledi vzorcem zahtev v vsaki seji. Varno je, da ostane omogočeno.',
	'BbEnableFingerprinting' => 'Omogoči prstne odtise TLS/HTTP/2 (JA3, H2, vrstni red glav)',
	'BbEnableFingerprintingInfo' => 'Blokira le znane slabe prstne odtise. Zahteva enable_fingerprinting=true. Stari brskalniki in posredniški strežniki lahko dajo lažne pozitivne rezultate.',
	'BbInspectJson'          => 'Preveri telesa zahtev JSON glede na napade',
	'BbInspectJsonInfo'      => 'OPOZORILO: Pokvari API-je AJAX/JSON (oznake wiki in koda sprožijo lažne pozitivne rezultate). Naj bo IZKLOPLJENO.',
	'BbInspectMultipart'     => 'Preveri telesa multipart/form-data glede na napade',
	'BbInspectMultipartInfo' => 'OPOZORILO: Pokvari nalaganje datotek. Naj bo IZKLOPLJENO.',

	'BbEnableClientHints'      => 'Omogoči preverjanje Client Hints',
	'BbEnableClientHintsInfo'  => 'Preveri glave Sec-CH-UA glede na User-Agent in zazna ponarejene brskalnike (Chrome 89+).',
	'BbEnableAgentic'          => 'Omogoči zaznavanje vedenja agentov',
	'BbEnableAgenticInfo'      => 'Zazna vzorce agentov AI: razmišljanje in nato pridobivanje, nelinearna navigacija, natančno ciljanje.',
	'BbStrictSearchEngines'    => 'Strogo preverjanje iskalnikov',
	'BbStrictSearchEnginesInfo' => 'Neoverjenim robotom iskalnikov (Googlebot, Bingbot, …) uporabi strožje preverjanje, preden jim dovoli dostop.',
	'BbEnableDynamicIp'        => 'Omogoči pridobivanje dinamičnih obsegov IP',
	'BbEnableDynamicIpInfo'    => 'Pridobi uradne obsege IP iz Google, Bing, OpenAI, Anthropic, Apple itd. (predpomnjeno 24 h, rezervno 7 dni).',

	'BbAiCrawlers'           => 'Nadzor robotov AI',
	'BbBlockUnverifiedAi'    => 'Blokiraj neoverjene robote AI',
	'BbBlockUnverifiedAiInfo' => 'Blokira robote AI, ki ne prestanejo preverjanja DNS/IP (ponarejeni roboti).',
	'BbStrictAi'             => 'Strogi način AI (blokira tudi overjene, ne dovoljene robote AI)',
	'BbStrictAiInfo'         => 'Blokira VSE robote AI, ki niso na dovoljenem seznamu, če so tudi overjeni.',
	'BbAllowedAiCrawlers'    => 'Dovoljeni žetoni robotov AI (en na vrstico)',
	'BbAllowedAiCrawlersInfo' => 'Žetoni: GPTBot, ClaudeBot, Google-Extended, PerplexityBot, Meta-ExternalAgent, Applebot-Extended, CCBot, ia_archiver',

	'BbDnsbl'                => 'DNSBL / http:BL',
	'BbDnsblEnabled'         => 'Omogoči preverjanja DNSBL',
	'BbDnsblLists'           => 'Seznami DNSBL (en na vrstico)',
	'BbDnsblListsInfo'       => 'Privzeto: zen.spamhaus.org, bl.spamcop.net',

	'BbRateLimits'           => 'Omejevanje hitrosti',
	'BbRateLimitEnabled'     => 'Omogoči omejevanje hitrosti',
	'BbRateGlobalRequests'   => 'Skupno število zahtev na časovno okno',
	'BbRateGlobalWindow'     => 'Skupno časovno okno (sekunde)',
	'BbRatePerMinuteRequests'=> 'Zahtev na minuto',
	'BbRatePerMinuteWindow'  => 'Časovno okno na minuto (sekunde)',
	'BbRatePostRequests'     => 'Zahtev POST na časovno okno',
	'BbRatePostWindow'       => 'Časovno okno POST (sekunde)',
	'BbRateLoginRequests'    => 'Prijav na časovno okno',
	'BbRateLoginWindow'      => 'Časovno okno prijave (sekunde)',

	'BbChallenge'            => 'Sistem izzivov',
	'BbChallengeEnabled'     => 'Omogoči izzive',
	'BbChallengeProvider'    => 'Ponudnik izzivov',
	'BbChallengeSiteKey'     => 'Ključ mesta',
	'BbChallengeSecretKey'   => 'Skrivni ključ',
	'BbRecaptchaMinScore'    => 'Najmanjši rezultat reCAPTCHA v3',

	'BbPerformance'          => 'Zmogljivost',
	'BbSkipExtensions'       => 'Preskoči pripone (en na vrstico)',
	'BbSkipPaths'            => 'Preskoči začetke poti (en na vrstico)',

	'BbGeoip'                => 'Blokiranje GeoIP / ASN',
	'BbGeoipEnabled'         => 'Omogoči poizvedbe GeoIP',
	'BbGeoipDbPath'          => 'Pot do baze MaxMind DB',
	'BbBlockedCountries'     => 'Blokirane države (kode ISO, ena na vrstico)',
	'BbBlockedAsns'          => 'Blokirani ASN (en na vrstico)',

	'BbBlockPage'                  => 'Stran blokiranja',
	'BbShowDetailedBlockPage'      => 'Prikaži podrobno stran blokiranja',
	'BbShowDetailedBlockPageInfo'  => 'Na strani blokiranja prikaži razlog, URI zahteve in tehnični ključ podpore. Priporočeno za produkcijo.',
	'BbShowContactInfo'            => 'Prikaži kontaktne podatke na strani blokiranja',
	'BbShowContactInfoInfo'        => 'Prikaži e-poštni naslov skrbnika na strani blokiranja (velja le, ko je omogočena podrobna stran blokiranja).',
	'BbSettingsSaveFailed'         => 'Shranjevanje nastavitev Bad Behaviour ni uspelo',

	// === Basic section ===
	'BbBasicSection'      => 'Osnovne nastavitve',
	'BbAdvancedSection'   => 'Napredne nastavitve',
	'BbAdvancedHint'      => 'Večina upravnikov teh ne bo morala spreminjati.',

	// === Basic knobs ===
	'BbPreset'            => 'Prednastavitev robotov',
	'BbPresetInfo'        => 'Kateri roboti se prepoznajo. "minimal" (privzeto) je najhitrejši; "full" je najtemeljitejši.',
	'BbStrictness'        => 'Strogost blokiranja',
	'BbStrictnessInfo'    => 'samo spremljanje beleži, a ničesar ne blokira; običajno blokira preverjene napadalce; strogo blokira agresivno.',
	'BbLoggingMode'       => 'Beleženje',
	'BbLoggingModeInfo'   => 'Običajno (priporočeno), razhroščevalno (beleži vsako zahtevo), izklopljeno',
	'BbLogModeNormal'     => 'Običajno',
	'BbLogModeVerbose'    => 'Razhroščevalno',
	'BbLogModeOff'        => 'Izklopljeno',
	'BbBehindProxy'       => 'Mesto je za obratnim posredniškim strežnikom ali CDN',
	'BbBehindProxyInfo'   => 'Omogočite, če je mesto za Cloudflare, AWS, GCP, Fastly itd. V naprednih nastavitvah morate dodati obsege IP posredniških strežnikov — brez njih pravega IP naslova odjemalcev ni mogoče določiti.',

	// === Advanced section headers ===
	'BbAdvCore'           => 'Jedro',
	'BbAdvReverseProxy'   => 'Obratni posredniški strežnik',
	'BbAdvAiCrawlers'     => 'Roboti AI',
	'BbAdvBotCategories'  => 'Kategorije robotov',
	'BbAdvDnsVerification'=> 'Preverjanje DNS',
	'BbAdvRateLimits'     => 'Omejevanje hitrosti',
	'BbAdvHeadDetection'  => 'Zaznavanje zahtev HEAD',
	'BbAdvAssetScraping'  => 'Zaznavanje zajemanja vsebin',
	'BbAdvDynamicIp'      => 'Dinamični obsegi IP',
	'BbAdvOnDemandRefresh'=> 'Osveževanje IP na zahtevo',
	'BbAdvHttpbl'         => 'Project Honeypot http:BL',
	'BbAdvDnsbl'          => 'DNSBL',
	'BbAdvChallenge'      => 'Izziv / CAPTCHA',
	'BbAdvPerformance'    => 'Zmogljivost',
	'BbAdvGeoip'          => 'Blokiranje GeoIP / ASN',
	'BbAdvFingerprints'   => 'Prstni odtisi TLS / HTTP/2',
	'BbAdvCustomRules'    => 'Lastna pravila',
	'BbAdvBlockPage'      => 'Stran blokiranja',

	// === on_demand_ip_refresh cloud providers ===
	'BbCloudProviderAws'        => 'AWS',
	'BbCloudProviderCloudflare' => 'Cloudflare',
	'BbCloudProviderFastly'     => 'Fastly',
	'BbCloudProviderGcp'        => 'Google Cloud',
	'BbCloudProvidersInfo'      => 'Omeji osveževanje na zahtevo na določene ponudnike. Prazno = vsi štirje.',

	// === Log retention ===
	'BbAdvLogRetention'              => 'Ohranjevanje dnevnika',
	'BbLogRetentionEnabled'          => 'Omogoči samodejno čiščenje dnevnika',
	'BbLogRetentionEnabledInfo'      => 'Občasno izbriši vrstice dnevnika, starejše od časovnega okna ohranjevanja. Priporočeno za mesta brez dostopa do cron.',
	'BbLogRetentionMaxAgeDays'       => 'Časovno okno ohranjevanja (dni)',
	'BbLogRetentionMaxAgeDaysInfo'   => 'Vrstice, starejše od te vrednosti, se izbrišejo. Privzeto: 7. Običajne vrednosti: 7, 14, 30, 90.',
	'BbLogRetentionMaxRows'          => 'Največje število vrstic (0 = brez omejitve)',
	'BbLogRetentionMaxRowsInfo'      => 'Če je nastavljeno, se ob presežni velikosti tabele izbrišejo najstarejše vrstice, ne glede na njihovo starost. Uporabno za mesta z velikim prometom.',
	'BbLogRetentionProbability'       => 'Imenovalec verjetnosti (1 od N)',
	'BbLogRetentionProbabilityInfo'   => '1 od N zahtev preveri zastavo zastarelosti. Višja vrednost = manjša obremenitev baze. Privzeto: 1000.',
	'BbLogRetentionMinInterval'      => 'Najmanjši interval med čiščenji (sekunde)',
	'BbLogRetentionMinIntervalInfo'  => 'Spodnja meja pogostosti čiščenja. Privzeto: 21600 (6 h).',
	'BbLogRetentionLockTtl'          => 'TTL ključa za čiščenje (sekunde)',
	'BbLogRetentionLockTtlInfo'      => 'Kako dolgo je zadržan medsebojni izklop čiščenja. Privzeto: 600 (10 min).',

	// === misc new fields ===
	'BbDnsVerificationEnabled'  => 'Omogoči preverjanje DNS',
	'BbDnsVerificationInfo'     => 'Preveri trditve robotov (npr. Googlebot) z obratnim poizvedanjem DNS. Izbere ponarejene robote.',
	'BbDnsTimeoutMs'            => 'Časovna omejitev poizvedbe DNS (ms)',
	'BbDnsPositiveTtl'          => 'TTL pozitivnega predpomnilnika (sekunde)',
	'BbDnsNegativeTtl'          => 'TTL negativnega predpomnilnika (sekunde)',
	'BbDnsRequireForward'       => 'Zahtevaj vratno potrditev (ujemanje PTR + zapisa A)',
	'BbDnsRequireForwardInfo'   => 'Izbere ponavljanje PTR, a dodaja zakasnitev in tveganje lažnih pozitivov pri IPv6.',

	'BbHeadRefererExemptPaths'  => 'Poti z izjemami za HEAD (en na vrstico)',
	'BbHeadRefererExemptInfo'   => 'Poti, kjer je HEAD brez glave Referer legitimen (npr. /api/, /wp-json/).',

	'BbAssetExtensionsLabel'    => 'Pripone vsebin za zaščito (en na vrstico)',
	'BbAssetExtensionsInfo'     => 'Vrste datotek, ki se spremljajo za neposredno zajemanje brez nalaganja strani.',

	'BbOnDemandBotIds'          => 'ID-ji robotov za osveževanje (prazno = vsi)',
	'BbOnDemandBotIdsInfo'      => 'Omeji osveževanje na določene robote. Pustite prazno, da osvežite vse registrirane robote.',
	'BbOnDemandProbability'     => 'Imenovalec verjetnosti (1 od N)',
	'BbOnDemandMinAge'          => 'Najmanjša starost predpomnilnika (sekunde)',
	'BbOnDemandLockTtl'         => 'TTL ključa (sekunde)',
	'BbOnDemandCacheTtl'        => 'TTL predpomnilnika (sekunde)',
	'BbOnDemandFeedTimeout'     => 'Časovna omejitev pridobivanja vira (sekunde)',

	'BbDynamicIpTtl'            => 'TTL predpomnilnika (sekunde)',
	'BbDynamicIpFeeds'          => 'Viri za osveževanje (en na vrstico)',

	// === Time-window selector / dashboards ===
	'BbLastSeen'             => 'Nazadnje viden',
	'BbSeverity'             => 'Resnost',
	'BbStatusBreakdown'      => 'Razčlenitev stanja',
	'BbBotBreakdown'         => 'Razčlenitev robotov',
	'BbTopBlocked'           => 'Najpogosteje zavrnjeni IP naslovi',
	'BbGeoSummary'           => 'Geografski povzetek',
	'BbCountry'              => 'Država',
	'BbAsn'                  => 'ASN',
	'BbVerifiedPct'          => 'Overjeni %',
	'BbNoData'               => 'Za izbrano časovno okno ni podatkov',
	'BbCategory'             => 'Kategorija',
	'BbResponseTime'         => 'Odzivni čas',
	'BbDateCol'              => 'Čas / IP / Stanje',
	'BbSelectRow'            => 'Izberi vrstico',

	// === Active-filter chips ===
	'BbChipSlow'             => 'Samo počasni',
	'BbChipDate'             => 'Časovno obdobje',
	'BbChipResolved'         => 'Rešeni',
	'BbChipStatusCode' => 'Koda stanja',
	'BbChipIp'         => 'IP',
	'BbChipUa'         => 'UA',
	'BbChipUri'        => 'URI',
	'BbChipJa3'        => 'JA3',
	'BbChipAsn'        => 'ASN',
	'BbChipCountry'    => 'Država',

	// === Manage view additions ===
	'BbViewHeaders'          => 'Prikaži glave',
	'BbViewBody'             => 'Prikaži telo',
	'BbViewContentLabel'     => 'Vsebina',
	'BbViewModeFull'         => 'Celotno (vedno prikazano)',
	'BbViewModeTeaser'       => 'Napoved (kliknite za razširitve)',
	'BbViewModeHidden'       => 'Skrito (prikaži na zahtevo)',
	'BbHide'                 => 'skrij',
	'BbChars'                => 'znakov',

	// === Custom rules ===
	'BbCustomRules'                => 'Lastna pravila',
	'BbCustomRulesLabel'           => 'Lastna pravila (en objekt JSON na vrstico)',
	'BbCustomRulesInfo'            => 'Vsaka vrstica je objekt JSON s ključi: type (ip|ua_regex|ua_contains|asn|country|header), value, action (allow|block|challenge|log) in id. Primer: {"type":"ua_regex","value":"/Googlebot/i","action":"log","id":"audit_googlebot"}',

	// === Body scan ===
	'BbBodyScanSkipFields'         => 'Polja, ki jih pregled telesa preskoči',
	'BbBodyScanSkipFieldsInfo'     => 'Eno ime polja na vrstico. Navedena polja so preskočena med pregledom telesa za SQL/XSS.',

	// === Advanced filters ===
	'BbAdvancedFilters'     => 'Napredni filtri',
	'BbDateFrom'            => 'Od',
	'BbDateTo'              => 'Do',
	'BbJa3'                 => 'Zgoščena vrednost JA3',
	'BbSlowOnly'            => 'Samo počasne zahteve (>1 s)',

	// === Resolved workflow ===
	'BbResolvedActive'      => 'Samo dejavni',
	'BbResolvedOnly'        => 'Samo rešeni',
	'BbResolvedAll'         => 'Dejavni + rešeni',
	'BbResolved'            => 'rešeno',
	'BbActionResolve'       => 'reši',
	'BbActionUnresolve'     => 'odstrani rešitev',
	'BbRowResolved'         => 'Vnos dnevnika je označen kot rešen',
	'BbRowUnresolved'       => 'Vnos dnevnika je označen kot nerešen',

	// === Bulk actions ===
	'BbBulkDeleteSelected'      => 'Izbriši izbrano',
	'BbBulkWhitelistSelected'   => 'Dodaj IP naslove na belo listo',
	'BbBulkResolveSelected'     => 'Označi kot rešeno',
	'BbBulkUnresolveSelected'   => 'Označi kot nerešeno',
	'BbBulkHint'                => 'Najprej označite vrstice, nato kliknite dejanje.',
	'BbNoItemsSelected'         => 'Ni izbranih elementov',
	'BbBulkDeleted'             => 'Izbrisani vnosi dnevnika: %1',
	'BbBulkWhitelisted'         => 'Na belo listo je dodanih %1 IP naslovov',
	'BbBulkResolved'            => 'Označenih %1 vnosov kot rešenih',
	'BbBulkUnresolved'          => 'Označenih %1 vnosov kot nerešenih',
	'BbMarkAll'                 => 'Označi vse vrstice na tej strani',
	'BbMarkNone'                => 'Odstrani oznake z vseh vrstic',

	'BbBulkFailed'              => 'Izbranih vrstic ni bilo mogoče posodobiti. Preverite bazo podatkov ali poskusite znova.',
	'BbBulkWhitelistedNone'     => 'Noben nov IP naslov ni bil dodan — vsi izbrani IP naslovi so bili že na beli listi.',

	// === Verified badge ===
	'BbVerified'             => 'overjeno',
	'BbUnverified'           => 'neoverjeno',

	// === ResultCode enum mapping (BbStatus_<code>) ===
	'BbStatus_allowed'                    => 'Zahteva dovoljena',
	'BbStatus_blocked.bot'                => 'Znan robot je blokiran',
	'BbStatus_blocked.ai_crawler'         => 'Robot AI je blokiran',
	'BbStatus_blocked.seo_crawler'        => 'Robot SEO je blokiran',
	'BbStatus_blocked.malicious_ua'       => 'Zlonamerni User-Agent',
	'BbStatus_blocked.attack_pattern'     => 'Zaznana napadalna vsebina',
	'BbStatus_blocked.dnsbl'              => 'Ujemanje DNSBL',
	'BbStatus_blocked.httpbl'             => 'Ujemanje http:BL',
	'BbStatus_blocked.behavioral'         => 'Anomalija v vedenju',
	'BbStatus_blocked.fingerprint'        => 'Slab prstni odtis',
	'BbStatus_blocked.rate_limit'         => 'Presežena omejitev hitrosti',
	'BbStatus_blocked.custom_rule'        => 'Ujemanje lastnega pravila',
	'BbStatus_blocked.geoip'              => 'Blokiranje GeoIP',
	'BbStatus_blocked.residential_proxy'  => 'Blokiran stanovanjski posredniški strežnik',
	'BbStatus_challenge.required'         => 'Potreben izziv',
	'BbStatus_challenge.failed'           => 'Izziv ni uspel',
	'BbStatus_error.internal'             => 'Notranja napaka',
	'BbStatus_error.configuration'        => 'Napaka v konfiguraciji',

	// === Time-window tabs ===
	'BbWindow24h' => 'Zadnjih 24 ur',
	'BbWindow7d'  => 'Zadnjih 7 dni',
	'BbWindow30d' => 'Zadnjih 30 dni',
	'BbWindowAll' => 'Vse obdobje',

	// === Preset dropdown ===
	'BbPresetMinimal'        => 'Minimalen (privzeto)',
	'BbPresetFull'           => 'Popoln',
	'BbPresetVerifiedOnly'   => 'Samo overjeni',
	'BbPresetNoAi'           => 'Brez AI',
	'BbPresetNoSeo'          => 'Brez SEO',
	'BbPresetEuOnly'         => 'Samo EU',
	'BbPresetHumanOnly'      => 'Samo ljudje',
	'BbPresetCustom'         => 'Po meri',

	// === Strictness dropdown ===
	'BbStrictnessMonitorOnly' => 'Samo spremljanje',
	'BbStrictnessNormal'      => 'Običajno',
	'BbStrictnessStrict'      => 'Strogo',

	// === Challenge provider dropdown ===
	'BbChallengeProviderBuiltin'   => 'Vgrajeno (PoW)',
	'BbChallengeProviderHcaptcha'  => 'hCaptcha',
	'BbChallengeProviderRecaptcha' => 'reCAPTCHA v3',
	'BbChallengeProviderTurnstile' => 'Cloudflare Turnstile',

	// === Head Request Detection (newly translated form labels) ===
	'BbEnableHeadRequest'        => 'Omogoči zaznavanje zahtev HEAD',
	'BbHeadRequireReferer'       => 'Zahtevaj Referer pri HEAD',
	'BbHeadFloodThreshold'       => 'Prag poplavljanja (na sejo)',
	'BbHeadProbeThreshold'       => 'Prag sondiranja (na IP / 5 min)',

	// === Asset Scraping (newly translated form labels) ===
	'BbEnableAssetScraping'        => 'Omogoči zaznavanje zajemanja vsebin',
	'BbAssetNoRefererThreshold'    => 'Prag brez sklica (na IP / uro)',
	'BbAssetOnlySessionThreshold'  => 'Prag seje samo z vsebinami',
	'BbAssetPatternThreshold'      => 'Prag zaporednega vzorca (na IP / 5 min)',

	// === Dynamic IP Ranges ===
	'BbEnableDynamicIpRanges' => 'Omogoči dinamične obsege IP',

	// === On-demand IP Refresh ===
	'BbEnableOnDemandRefresh'    => 'Omogoči osveževanje na zahtevo',
	'BbOnDemandRefreshInfo'      => 'Osveži predpomnilnik obsegov IP med zahtevami. Uporabite, ko nimate dostopa do cron.',
	'BbOnDemandBotIdsPlaceholder' => 'googlebot, gptbot, claude…',

	// === Fingerprint field labels ===
	'BbFpBadJa3'          => 'Slab JA3',
	'BbFpBadH2'           => 'Slab H2',
	'BbFpBotHeaderOrders' => 'Vrstni red glav robotov',
	'BbFpExpectedJa3'     => 'Pričakovani JA3',

	// === Bot category list titles + hint ===
	'BbListBlocked'   => 'Blokirano',
	'BbListChallenge' => 'Izziv (CAPTCHA)',
	'BbListLogOnly'   => 'Samo beleženje (brez izvrševanja)',
	'BbListAllowed'   => 'Izrecno dovoljeno',
	'BbListHint'      => 'Kategorije s tega seznama dobijo dejanje ne glede na privzeto ravnanje kategorije.',

	// === Bot category dropdown labels (manage filter) ===
	'BbCatSearchEngine'    => 'Iskalnik',
	'BbCatAiCrawler'       => 'Robot AI',
	'BbCatSocialCrawler'   => 'Družbeni robot',
	'BbCatSeoCrawler'      => 'Robot SEO',
	'BbCatArchiveCrawler'  => 'Arhivski robot',
	'BbCatMonitoring'      => 'Spremljanje',
	'BbCatFeedReader'      => 'Bralnik virov',
	'BbCatShoppingCrawler' => 'Robot za nakupovanje',
	'BbCatCloudInfra'      => 'Infrastruktura v oblaku',
	'BbCatSecurityScanner' => 'Varnostni skener',
	'BbCatResidentialProxy'=> 'Stanovanjski posredniški strežnik',
	'BbCatMalicious'       => 'Zlonamerno',
	'BbCatUnknown'         => 'Neznano',

	// === Placeholders ===
	'BbJa3Placeholder' => '32-znakovna zgoščena vrednost',

	// === Summary severity group labels ===
	'BbSevAttackPatterns' => 'Napadalni vzorci',
	'BbSevChallenges'     => 'Izvedeni izzivi',
	'BbSevPermitted'      => 'Dovoljeno',
	'BbSevErrors'         => 'Napake',

	// === Summary table column (was used but missing from set) ===
	'BbCategories' => 'Kategorije',

	'BbResultBreakdown'    => 'Razčlenitev rezultatov',
	'BbBreakdownBlocked'   => 'Blokirano',
	'BbBreakdownMonitored' => 'Nadzorovano',
	'BbBreakdownAllowed'   => 'Dovoljeno',
	'BbViewAllInLog'       => 'Prikaži vse v dnevniku',
	'BbAllowedHintVerbose' => 'Dovoljen promet se beleži le, ko je vklopljeno razhroščevalno beleženje. V nastavitvah preklopite logging_mode=verbose, da vidite, kaj gre mimo.',


// Mail queue operational messages
	'tool_mailqueue' => [
		'name' => 'Čakalna vrsta e-pošte',
		'title' => 'Stanje čakalne vrste e-pošte',
	],
	'MailQueueCliHint' => 'Zaženite %1 prek cron ali systemd, da obdelate čakalno vrsto. Pred vrnitvijo k sinhroni dostavi onemogočite dodajanje novih sporočil v vrsto in obdelajte nakopičena sporočila.',
	'MailQueueAsync' => 'Asinhrona dostava:',
	'MailQueueOldest' => 'Najstarejše čakajoče sporočilo (UTC):',
	'MailQueueWorkers' => 'Delovni procesi',
	'MailQueueNoWorkers' => 'Noben delovni proces še ni prijavil izvajanja. Samo število sporočil v vrsti ne dokazuje, da dostava deluje pravilno.',
	'MailQueueWorker' => 'Delovni proces',
	'MailQueueStopped' => 'Ustavljeno (UTC)',
	'MailQueueLastResult' => 'Zadnji rezultat',
	'MailQueueRecent' => 'Nedavna sporočila',
	'MailQueueEmpty' => 'Čakalna vrsta je prazna.',
	'MailQueueAttempts' => 'Poskusi',
	'MailQueueErrorClass' => 'Razred napake',
	'MailQueueRetryNow' => 'Vrni v vrsto',
	'MailQueueRetryDone' => 'Sporočilo je bilo vrnjeno v vrsto. Iz skrbniške plošče ni bila poslana nobena e-pošta.',
	'MailQueueDeleteDone' => 'Metapodatki sporočila v končnem stanju so bili izbrisani.',
	'MailQueueActionFailed' => 'Dejanje čakalne vrste ni uspelo, ker se je stanje sporočila spremenilo ali dejanje ni dovoljeno.',
	'MailQueueEnable' => 'Dodajaj odhodno e-pošto v vrsto:',
	'MailQueueEnableInfo' => 'Shranjujte odhodno e-pošto za delovni proces CLI, namesto da jo pošiljate med zahtevo obiskovalca. Pred omogočanjem te možnosti zaženite delovni proces.',
	'TestEmailQueued' => 'Testno e-poštno sporočilo je bilo dodano v vrsto.<br>Za dostavo zaženite delovni proces čakalne vrste e-pošte.',
	'MassemailQueued' => 'Množično e-poštno sporočilo dodano v vrsto',
	'MailQueueDigestInterval' => 'Interval povzetka za spremljevalce v sekundah (0 = takojšnja dostava):',
];
