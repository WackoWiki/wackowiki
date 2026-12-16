<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$ap_translation = [

	'CategoryArray'		=> [
		'basics'		=> 'Pamata funkcijas',
		'preferences'	=> 'Iestatījumi',
		'content'		=> 'Satura',
		'users'			=> 'Lietotāji',
		'maintenance'	=> 'Apkope',
		'messages'		=> 'Ziņojumi',
		'extension'		=> 'Paplašinājums',
		'database'		=> 'Datubāze',
	],

	// Admin panel
	'AdminPanel'				=> 'Administrēšanas vadības panelis',
	'RecoveryMode'				=> 'Atkopšanas režīms',
	'Authorization'				=> 'Autorizācija',
	'AuthorizationTip'			=> 'Lūdzu, ievadiet administrēšanas paroli (pārliecinieties, ka pārlūkā ir atļauti sīkdatnes).',
	'NoRecoveryPassword'		=> 'Administratīvā parole nav norādīta!',
	'NoRecoveryPasswordTip'		=> 'Piezīme: administratīvās paroles trūkums ir drošības risks! Ievadiet sava paroles hashi konfigurācijas failā un palaidiet programmu vēlreiz.',

	'ApDevNologinBlocked'		=> 'Piekļuve ir bloķēta: admin.php failā ir ieslēgts AP_DEV_NOLOGIN, bet pieprasījums neizmantoja localhost (127.0.0.1, ::1 vai localhost). Šis ir tikai izstrādes režīms, un to produkcijā ir jāizslēdz. Lai atjaunotu piekļuvi, admin.php failā iestatiet <code>AP_DEV_NOLOGIN = 0</code>.',
	'ApDevNologinBlockedLog'	=> '!!! DROŠĪBA: %1 ir ieslēgts, bet admin.php tika piekļūts no adreses, kas nav localhost (%2). Piekļuve administrēšanas panelim ir bloķēta.',

	'ErrorLoadingModule'		=> 'Kļūda, ielādējot administrēšanas moduli %1: tāds neeksistē.',

	'ApHomePage'				=> 'Sākumlapa',
	'ApHomePageTip'				=> 'Atveriet sākumlapu, neiziet no sistēmas administrēšanas',
	'ApLogOut'					=> 'Iziet',
	'ApLogOutTip'				=> 'Iziet no sistēmas administrēšanas',

	'TimeLeft'					=> 'Atlicis laiks:  %1 minūte(s)',
	'TimeLeftInfinity'			=> 'Atlicis laiks:  %1 (izstrādes režīms)',
	'ApVersion'					=> 'versija',

	'SiteOpen'					=> 'Atvērt',
	'SiteOpened'				=> 'vietne atvērta',
	'SiteOpenedTip'				=> 'Vietne ir atvērta',
	'SiteClose'					=> 'Aizvērt',
	'SiteClosed'				=> 'vietne aizvērta',
	'SiteClosedTip'				=> 'Vietne ir aizvērta',

	'System'					=> 'Sistēma',

	// Generic
	'Cancel'					=> 'Atcelt',
	'Add'						=> 'Pievienot',
	'Edit'						=> 'Rediģēt',
	'Remove'					=> 'Noņemt',
	'Enabled'					=> 'Ieslēgts',
	'Disabled'					=> 'Izslēgts',
	'None'						=> 'nav',
	'Mandatory'					=> 'Obligāti',
	'Admin'						=> 'Administrators',
	'Min'						=> 'Min',
	'Max'						=> 'Maks',

	'MiscellaneousSection'		=> 'Dažādi',
	'MainSection'				=> 'Vispārīgie iestatījumi',

	'DirNotWritable'			=> 'Katalogam %1 nav rakstīšanas tiesību.',
	'FileNotWritable'			=> 'Failam %1 nav rakstīšanas tiesību.',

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
		'name'		=> 'Pamata',
		'title'		=> 'Pamata iestatījumi',
	],

	// Config Appearance module
	'config_appearance'		=> [
		'name'		=> 'Izskats',
		'title'		=> 'Izskata iestatījumi',
	],

	// Config Email module
	'config_email'		=> [
		'name'		=> 'E-pasts',
		'title'		=> 'E-pasta iestatījumi',
	],

	// Config Syndication module
	'config_syndication'		=> [
		'name'		=> 'Sindikācija',
		'title'		=> 'Sindikācijas iestatījumi',
	],

	// Config Filter module
	'config_filter'		=> [
		'name'		=> 'Filtrs',
		'title'		=> 'Filtra iestatījumi',
	],

	// Config Formatter module
	'config_formatter'		=> [
		'name'		=> 'Formatētājs',
		'title'		=> 'Formatēšanas iestatījumi',
	],

	// Config Notifications module
	'config_notifications'		=> [
		'name'		=> 'Paziņojumi',
		'title'		=> 'Paziņojumu iestatījumi',
	],

	// Config Pages module
	'config_pages'		=> [
		'name'		=> 'Lapas',
		'title'		=> 'Lapu un vietnes parametri',
	],

	// Config Permissions module
	'config_permissions'		=> [
		'name'		=> 'Atļaujas',
		'title'		=> 'Atļauju iestatījumi',
	],

	// Config Security module
	'config_security'		=> [
		'name'		=> 'Drošība',
		'title'		=> 'Drošības apakšsistēmu iestatījumi',
	],

	// Config System module
	'config_system'		=> [
		'name'		=> 'Sistēma',
		'title'		=> 'Sistēmas iestatījumi',
	],

	// Config Upload module
	'config_upload'		=> [
		'name'		=> 'Augšupielāde',
		'title'		=> 'Pielikumu iestatījumi',
	],

	// Deleted module
	'content_deleted'		=> [
		'name'		=> 'Dzēstais',
		'title'		=> 'Nesen dzēstais saturs',
	],

	// Menu module
	'content_menu'		=> [
		'name'		=> 'Izvēlne',
		'title'		=> 'Pievienot, rediģēt vai noņemt noklusējuma izvēlnes punktus',
	],

	// DB Backup module
	'db_backup'		=> [
		'name'		=> 'Rezerves kopija',
		'title'		=> 'Datu rezerves kopēšana',
	],

	// DB Repair module
	'db_repair'		=> [
		'name'		=> 'Labošana',
		'title'		=> 'Datubāzes labošana un optimizēšana',
	],

	// DB Restore module
	'db_restore'		=> [
		'name'		=> 'Atjaunošana',
		'title'		=> 'Rezerves kopijas datu atjaunošana',
	],

	// Dashboard module
	'main'		=> [
		'name'		=> 'Galvenā izvēlne',
		'title'		=> 'WackoWiki administrēšana',
	],

	// Inconsistencies module
	'maint_inconsistencies'		=> [
		'name'		=> 'Neprezīmi',
		'title'		=> 'Datu neprecizitāšu novēršana',
	],

	// Data Synchronization module
	'maint_resync'		=> [
		'name'		=> 'Datu sinhronizācija',
		'title'		=> 'Datu sinhronizēšana',
	],

	// Mass email module
	'massemail'		=> [
		'name'		=> 'Masveida e-pasts',
		'title'		=> 'Masveida e-pasts',
	],

	// System message module
	'messages'		=> [
		'name'		=> 'Sistēmas ziņojums',
		'title'		=> 'Sistēmas ziņojumi',
	],

	// System Info module
	'system_info'		=> [
		'name'		=> 'Sistēmas informācija',
		'title'		=> 'Sistēmas informācija',
	],

	// System log module
	'system_log'		=> [
		'name'		=> 'Sistēmas žurnāls',
		'title'		=> 'Sistēmas notikumu žurnāls',
	],

	// Statistics module
	'system_statistics'		=> [
		'name'		=> 'Statistika',
		'title'		=> 'Rādīt statistiku',
	],

	// Bad Behaviour module
	'tool_badbehaviour'		=> [
		'name'		=> 'Bad Behaviour',
		'title'		=> 'Bad Behaviour',
	],

	// Registration Approval module
	'user_approve'		=> [
		'name'		=> 'Apstiprināt',
		'title'		=> 'Lietotāju reģistrācijas apstiprināšana',
	],

	// Groups module
	'user_groups'		=> [
		'name'		=> 'Grupas',
		'title'		=> 'Grupu pārvaldība',
	],

	// User module
	'user_users'		=> [
		'name'		=> 'Lietotāji',
		'title'		=> 'Lietotāju pārvaldība',
	],

	// Main module
	'MainNote'					=> 'Piezīme: administrators, lai veiktu administrēšanas apkopes darbus, ieteicams uz laiku bloķēt piekļuvi vietnei.',

	'PurgeSessions'				=> 'Iztīrīt',
	'PurgeSessionsTip'			=> 'Iztīrīt visas sesijas',
	'PurgeSessionsConfirm'		=> 'Vai Jūs vēlaties iztīrīt visas sesijas? Tas izrakstīs visus lietotājus.',
	'PurgeSessionsExplain'		=> 'Iztīrīt visas sesijas. Tas izrakstīs visus lietotājus, iztukojot auth_token tabulu.',
	'PurgeSessionsDone'			=> 'Sesijas veiksmīgi iztīrītas.',

	// Basic settings
	'BasicSettingsInfo'			=> '',
	'BasicSettingsUpdated'		=> 'Pamata iestatījumi atjaunināti',
	'LogBasicSettingsUpdated'	=> 'Pamata iestatījumi atjaunināti',

	'SiteName'					=> 'Vietnes nosaukums:',
	'SiteNameInfo'				=> 'Šīs vietnes nosaukums. Parādās pārlūka titulā, tēmas galvenē, e-pasta paziņojumos u.c.',
	'SiteDesc'					=> 'Vietnes apraksts:',
	'SiteDescInfo'				=> 'Papildinājums vietnes nosaukumam, kas parādās lapas galvenē. Vairākos vārdos paskaidro, par ko ir šī vietne.',
	'AdminName'					=> 'Vietnes administrators:',
	'AdminNameInfo'				=> 'Lietotājvārds personai, kas atbild par vietnes kopumisko atbalstu. Šis nosaukums netiek izmantots piekļuves tiesību noteikšanai, taču vēlams, lai tas atbilstu vietnes galvenā administratora nosaukumam.',

	'LanguageSection'			=> 'Valoda',
	'DefaultLanguage'			=> 'Noklusējuma valoda:',
	'DefaultLanguageInfo'		=> 'Nosaka ziņojumu valodu, kas tiek rādīta nereģistrētiem viesiem, kā arī vietnes lokalizācijas iestatījumus.',
	'MultiLanguage'				=> 'Vairākvalodu atbalsts:',
	'MultiLanguageInfo'			=> 'Iespējot valodas izvēli katrai lapai atsevišķi.',
	'AllowedLanguages'			=> 'Atļautās valodas:',
	'AllowedLanguagesInfo'		=> 'Ieteicams izvēlēties tikai tās valodas, kuras vēlaties izmantot, pretējā gadījumā tiek izvēlētas visas valodas.',

	'CommentSection'			=> 'Komentāri',
	'AllowComments'				=> 'Atļaut komentārus:',
	'AllowCommentsInfo'			=> 'Iespējot komentārus viesiem vai tikai reģistrētiem lietotājiem vai arī pilnībā atspējot tos visā vietnē.',
	'SortingComments'			=> 'Komentāru kārtošana:',
	'SortingCommentsInfo'		=> 'Maina lapas komentāru attēlošanas secību — vai augšpus ir jaunākais vai vecākais komentārs.',
	'CommentsOffset'			=> 'Komentāru lapa:',
	'CommentsOffsetInfo'		=> 'Komentāru lapa, kas tiek parādīta pēc noklusējuma',

	'ToolbarSection'			=> 'Rīkjosla',
	'CommentsPanel'				=> 'Komentāru panelis:',
	'CommentsPanelInfo'			=> 'Komentāru noklusējuma attēlošana lapas apakšpusē.',
	'FilePanel'					=> 'Failu panelis:',
	'FilePanelInfo'				=> 'Pielikumu noklusējuma attēlošana lapas apakšpusē.',
	'TagsPanel'					=> 'Birku panelis:',
	'TagsPanelInfo'				=> 'Birku paneļa noklusējuma attēlošana lapas apakšpusē.',

	'NavigationSection'			=> 'Pārvietošanās',
	'ShowPermalink'				=> 'Rādīt pastāvīgo saiti:',
	'ShowPermalinkInfo'			=> 'Pastāvīgās saites uz pašreizējo lapas versiju noklusējuma attēlošana.',
	'TocPanel'					=> 'Satura rādītāja panelis:',
	'TocPanelInfo'				=> 'Lapas satura rādītāja paneļa noklusējuma attēlošana (var būt nepieciešama atbalsta veidnēm).',
	'SectionsPanel'				=> 'Sadaļu panelis:',
	'SectionsPanelInfo'			=> 'Pēc noklusējuma rāda blakus esošo lapu paneli (nepieciešama atbalsta veidnēm).',
	'DisplayingSections'		=> 'Attēlojamās sadaļas:',
	'DisplayingSectionsInfo'	=> 'Kad iepriekšējie iestatījumi ir ieslēgti, nosaka, vai attēlot tikai apakšlapas (<em>lower</em>), tikai kaimiņus (<em>top</em>), gan vienu, gan otru, vai citus (<em>tree</em>).',
	'MenuItems'					=> 'Izvēlnes punkti:',
	'MenuItemsInfo'				=> 'Noklusējumā attēlojamo izvēlnes punktu skaits (var būt nepieciešama atbalsta veidnēm).',

	'HandlerSection'			=> 'Apstrādātāji',
	'HideRevisions'				=> 'Slēpt versijas:',
	'HideRevisionsInfo'			=> 'Lapas versiju noklusējuma attēlošana.',
	'AttachmentHandler'			=> 'Ieslēgt pielikumu apstrādātāju:',
	'AttachmentHandlerInfo'		=> 'Ļauj attēlot pielikumu apstrādātāju.',
	'SourceHandler'				=> 'Ieslēgt avota apstrādātāju:',
	'SourceHandlerInfo'			=> 'Ļauj attēlot avota apstrādātāju.',
	'ExportHandler'				=> 'Ieslēgt XML eksportēšanas apstrādātāju:',
	'ExportHandlerInfo'			=> 'Ļauj attēlot XML eksportēšanas apstrādātāju.',

	'DiffModeSection'			=> 'Atšķirību režīmi',
	'DefaultDiffModeSetting'	=> 'Noklusējuma atšķirību režīms:',
	'DefaultDiffModeSettingInfo'=> 'Iepriekš izvēlētais atšķirību režīms.',
	'AllowedDiffMode'			=> 'Atļautie atšķirību režīmi:',
	'AllowedDiffModeInfo'		=> 'Ieteicams izvēlēties tikai tos atšķirību režīmus, kurus vēlaties izmantot, pretējā gadījumā tiek izvēlēti visi režīmi.',
	'NotifyDiffMode'			=> 'Paziņojumu atšķirību režīms:',
	'NotifyDiffModeInfo'		=> 'Atšķirību režīms, ko izmanto paziņojumos e-pasta tekstā.',

	'EditingSection'			=> 'Rediģēšana',
	'EditSummary'				=> 'Rediģēšanas kopsavilkums:',
	'EditSummaryInfo'			=> 'Rāda izmaiņu kopsavilkumu rediģēšanas režīmā.',
	'MinorEdit'					=> 'Mazsvarīga izmaiņa:',
	'MinorEditInfo'				=> 'Ieslēdz mazsvarīgo izmaiņu iespēju rediģēšanas režīmā.',
	'SectionEdit'				=> 'Sadaļas rediģēšana:',
	'SectionEditInfo'			=> 'Ieslēdz tikai lapas sadaļas rediģēšanu.',
	'ReviewSettings'			=> 'Pārbaude:',
	'ReviewSettingsInfo'		=> 'Ieslēdz pārbaudes iespēju rediģēšanas režīmā.',
	'PublishAnonymously'		=> 'Atļaut anonīmu publicēšanu:',
	'PublishAnonymouslyInfo'	=> 'Ļauj lietotājiem publicēt anonīmi (slēpjot vārdu).',

	'DefaultRenameRedirect'		=> 'Pārsaukšanas laikā izveidot novirzīšanu:',
	'DefaultRenameRedirectInfo'	=> 'Pēc noklusējuma piedāvā iestatīt novirzīšanu uz pārsaukto lapas vecāko adresi.',
	'StoreDeletedPages'			=> 'Glabāt dzēstās lapas:',
	'StoreDeletedPagesInfo'		=> 'Kad izdzēšat lapu, komentāru vai failu, tas tiek glabāts īpašā sadaļā, kur to noteiktu laiku var pārskatīt un atjaunot (kā aprakstīts zemāk).',
	'KeepDeletedTime'			=> 'Dzēsto lapu glabāšanas laiks:',
	'KeepDeletedTimeInfo'		=> 'Laiks dienās. Tas ir sens tikai kopā ar iepriekšējo iespēju. Lietojiet nulli, lai vienumus nekad neatdzīstu (šajā gadījumā administrators var manuāli iztukot "grobu").',
	'PagesPurgeTime'			=> 'Lapu versiju glabāšanas laiks:',
	'PagesPurgeTimeInfo'		=> 'Automātiski izdzēš vecākas versijas norādīto dienu laikā. Ja ievadāt nulli, vecākās versijas netiks noņemtas.',
	'EnableReferrers'			=> 'Ieslēgt atsauces:',
	'EnableReferrersInfo'		=> 'Ļauj izveidot un attēlot ārējās atsauces.',
	'ReferrersPurgeTime'		=> 'Atsauču glabāšanas laiks:',
	'ReferrersPurgeTimeInfo'	=> 'Saglabā ārējo lapu atsauču vēsturi ne ilgāk kā norādīto dienu laikā. Lietojiet nulli, lai atsauces nekad netīrītu (bet aktīvi apmeklētā vietnē tas var pārpildīt datubāzi).',
	'EnableCounters'			=> 'Apmeklējumu skaitītāji:',
	'EnableCountersInfo'		=> 'Ļauj izmantot katras lapas apmeklējumu skaitītājus un attēlo vienkāršu statistiku. Lapas īpašnieka skatījumi netiek skaitīti.',

	// Syndication settings
	'SyndicationSettingsInfo'		=> 'Kontrolējiet vietnes noklusējuma tīmekļa sindikācijas iestatījumus.',
	'SyndicationSettingsUpdated'	=> 'Sindikācijas iestatījumi atjaunināti.',

	'FeedsSection'				=> 'RSS plūsmas',
	'EnableFeeds'				=> 'Ieslēgt plūsmas:',
	'EnableFeedsInfo'			=> 'Ieslēdz vai izslēdz RSS plūsmas visai wiki.',
	'XmlChangeLink'				=> 'Izmaiņu plūsmas saišu režīms:',
	'XmlChangeLinkInfo'			=> 'Nosaka, uz ko XML izmaiņu plūsmas ieraksti norāda.',
	'XmlChangeLinkMode'			=> [
		'1'		=> 'atšķirību skats',
		'2'		=> 'rediģētā lapa',
		'3'		=> 'versiju saraksts',
		'4'		=> 'pašreizējā lapa',
	],

	'XmlSitemap'				=> 'XML vietnes karte:',
	'XmlSitemapInfo'			=> 'Izveido XML failu ar nosaukumu %1 xml mapē. Vietnes kartes ceļu varat pievienot sava saknes direktorija robots.txt failam šādi:',
	'XmlSitemapGz'				=> 'XML vietnes kartes saspiešana:',
	'XmlSitemapGzInfo'			=> 'Ja vēlaties, varat saspiežot vietnes kartes teksta failu ar gzip, lai samazinātu satiksmes joslas patēriņu.',
	'XmlSitemapTime'			=> 'XML vietnes kartes ģenerēšanas laiks:',
	'XmlSitemapTimeInfo'		=> 'Ģenerē vietnes karti tikai vienu reizi norādīto dienu laikā. Iestatiet nulli, lai tā tiktu ģenerēta katru reizi, kad lapa mainās.',

	'SearchSection'				=> 'Meklēšana',
	'OpenSearch'				=> 'OpenSearch:',
	'OpenSearchInfo'			=> 'Izveido OpenSearch apraksta failu XML mapē un ieslēdz meklēšanas sprauduma automātisko noteikšanu HTML galvenē.',
	'SearchEngineVisibility'	=> 'Bloķēt meklētājprogrammas (redzamība meklētājprogrammām):',
	'SearchEngineVisibilityInfo'=> 'Bloķē meklētājprogrammas, bet ļauj parastajiem viesiem. Pārbauda lapas iestatījumus. <br>Atvēdra meklētājprogrammas no indeksēšanas šajā vietnē. Vai meklētājprogrammas ievēros šo pieprasījumu, ir atkarīgs no tām.',



	// Appearance settings
	'AppearanceSettingsInfo'	=> 'Kontrolējiet vietnes noklusējuma attēlošanas iestatījumus.',
	'AppearanceSettingsUpdated'	=> 'Izskata iestatījumi atjaunināti.',

	'LogoOff'					=> 'Izslēgts',
	'LogoOnly'					=> 'logo',
	'LogoAndTitle'				=> 'logo un nosaukums',

	'LogoSection'				=> 'Logo',
	'SiteLogo'					=> 'Vietnes logo:',
	'SiteLogoInfo'				=> 'Jūsu parasti parādās programmas augšējā kreisajā stūrī. Maksimālais izmērs ir 2 MiB. Optimālie izmēri ir 255 pikseļi plati un 55 pikseļi augsti.',
	'LogoDimensions'			=> 'Loga izmēri:',
	'LogoDimensionsInfo'		=> 'Attēlojamā loga platums un augstums.',
	'LogoDisplayMode'			=> 'Loga attēlošanas režīms:',
	'LogoDisplayModeInfo'		=> 'Nosaka loga izskatu. Pēc noklusējuma tas ir izslēgts.',

	'FaviconSection'			=> 'Favicon',
	'SiteFavicon'				=> 'Vietnes favicon:',
	'SiteFaviconInfo'			=> 'Jūsu saīnes ikona jeb favicon tiek parādīta lielākajā daļā pārlūku adreses joslā, cilnēs un grāmatzīmēs. Tas pārdefinēs jūsu tēmas favicon.',
	'SiteFaviconTooBig'			=> 'Favicon ir lielāks par 64 × 64 px.',
	'ThemeColor'				=> 'Tēmas krāsa adreses joslai:',
	'ThemeColorInfo'			=> 'Pārlūks iestatīs katras lapas adreses joslas krāsu atbilstoši norādītajai CSS krāsai.',
	'ColorScheme'				=> 'Krāsu shēma:',
	'ColorSchemeInfo'			=> 'Wiki krāsu shēma. Viesi un jaunie lietotāji redz šo shēmu; reģistrētie lietotāji to var mainīt savos iestatījumos.',
	'ColorSchemeAuto'			=> 'Automātiska (sistēmas)',
	'ColorSchemeLight'			=> 'Gaiša',
	'ColorSchemeDark'			=> 'Tumša',

	'LayoutSection'				=> 'Izkārtojums',
	'Theme'						=> 'Tēma:',
	'ThemeInfo'					=> 'Veidne, ko vietne pēc noklusējuma izmanto.',
	'ResetUserTheme'			=> 'Atiestatīt visu lietotāju tēmas:',
	'ResetUserThemeInfo'		=> 'Atiestatīt visas lietotāju tēmas. Brīdinājums: šī darbība atgriezīs visas lietotāju izvēlētās tēmas uz globālo noklusējuma tēmu.',
	'SetBackUserTheme'			=> 'Atgriezīt visas lietotāju tēmas uz %1 tēmu.',
	'ThemesAllowed'				=> 'Atļautās tēmas:',
	'ThemesAllowedInfo'			=> 'Izvēlieties atļautās tēmas, ko lietotājs var izvēlēties; pretējā gadījumā ir atļautas visas pieejamās tēmas.',
	'ThemesPerPage'				=> 'Tēmas lapai:',
	'ThemesPerPageInfo'			=> 'Ļauj izvēlēties tēmu katrai lapai atsevišķi, ko lapas īpašnieks var izvēlēties lapas īpašībās.',


	'StickyRails'				=> 'Fiksētās sānjoslas:',
	'StickyRailsInfo'			=> 'Vietnes noklusējums kreisajam lapu kokam un labajam satura rādītājam. Ieloginētie lietotāji to var mainīt sadaļā Lietotāja iestatījumi → Pārvietošanās.',

	'StickyRailMode'			=> 'Paneļu izkārtojuma režīms:',
	'StickyRailModeInfo'		=> 'Kā paneļi atrodas attiecībā pret galveno satura kolonnu.',
	'StickyRailModeAuto'		=> 'Automātisks',
	'StickyRailModeOutside'		=> 'Ārpusē',
	'StickyRailModeInside'		=> 'Iekšpusē',

	'StickyRailWidth'			=> 'Paneļa platums:',
	'StickyRailWidthInfo'		=> 'Katra sānjosla paneļa platums pikseļos (visā vietnē; nav pārdefinējams katram lietotājam).',

	'StickyToc'					=> 'Satura rādītājs:',
	'StickyTocInfo'				=> 'Noklusējums fiksētajam satura rādītājam labajā pusē.',
	'StickyTocEnable'			=> 'Ieslēgt pēc noklusējuma',
	'StickyTocComments'			=> 'Ietvert arī komentāru virsrakstus',
	'StickyTocNeighbours'		=> 'Redzamie kaimiņi:',
	'StickyTocNeighboursTip'	=> '(0 = rādīt visus)',
	'StickyTocMin'				=> 'Minimālais virsrakstu skaits pirms attēlošanas:',

	'StickyTree'				=> 'Lapu koks:',
	'StickyTreeInfo'			=> 'Noklusējums fiksētajam kaimiņu kokam kreisajā pusē.',
	'StickyTreeEnable'			=> 'Ieslēgt pēc noklusējuma',
	'StickyTreeParent'			=> 'Rādīt vecāklapa',
	'StickyTreeSiblings'		=> 'Rādīt līdzgabalu lapas',
	'StickyTreeChildren'		=> 'Rādīt apakšlapas',
	'StickyTreeAncestors'		=> 'Rādīt priekšteču ceļu',
	'StickyTreeDepth'			=> 'Apakšlapas dziļums:',

	// System settings
	'SystemSettingsInfo'		=> 'Parametru grupa, kas atbild par vietnes precīzu pielāgošanu. Nemainiet tos, ja neesat pārliecināts par to darbību.',
	'SystemSettingsUpdated'		=> 'Sistēmas iestatījumi atjaunināti',

	'DebugModeSection'			=> 'Atkļūdošanas režīms',
	'DebugMode'					=> 'Atkļūdošanas režīms:',
	'DebugModeInfo'				=> 'Iegūst un izvada telemetrijas datus par programmas izpildes laiku. Uzmanību: detalizētais režīms prasa vairāk piešķirtās atmiņas, īpaši resursu intensīvām darbībām, piemēram, datubāzes rezerves kopēšanai un atjaunošanai.',
	'DebugModes'	=> [
		'0'		=> 'atkļūdošana ir izslēgta',
		'1'		=> 'tikai kopējais izpildes laiks',
		'2'		=> 'pilnībā',
		'3'		=> 'pilna detalizēta informācija (DBMS, kešatmiņa u.c.)',
	],
	'DebugSqlThreshold'			=> 'RDBMS veiktspējas slieksnis:',
	'DebugSqlThresholdInfo'		=> 'Detalizētā atkļūdošanas režīmā ziņo tikai par vaicājumiem, kuriem nepieciešams ilgāks laiks nekā norādītajā sekunžu skaitā.',
	'DebugAdminOnly'			=> 'Slēgta diagnostika:',
	'DebugAdminOnlyInfo'		=> 'Rādīt programmas (un DBMS) atkļūdošanas datus tikai administratoram.',

	'CachingSection'			=> 'Kešatmiņas iestatījumi',
	'Cache'						=> 'Kešot attēlotās lapas:',
	'CacheInfo'					=> 'Saglabā attēlotās lapas vietējā kešatmiņā, lai paātrinātu nākamo ielādi. Derīgs tikai nereģistrētiem viesiem.',
	'CacheTtl'					=> 'Kešotajām lapām dzīves ilgums:',
	'CacheTtlInfo'				=> 'Kešot lapas ne ilgāk kā norādīto sekunžu skaitā.',
	'CacheSql'					=> 'Kešot DBMS vaicājumus:',
	'CacheSqlInfo'				=> 'Uztur vietējo kešatmiņu ar noteiktu resursu intensīvu SQL vaicājumu rezultātiem.',
	'CacheSqlTtl'				=> 'Kešotajiem SQL vaicājumiem dzīves ilgums:',
	'CacheSqlTtlInfo'			=> 'Kešot SQL vaicājumu rezultātus ne ilgāk kā norādīto sekunžu skaitā. Vērtības, kas pārsniedz 1200, nav vēlamas.',

	'LogSection'				=> 'Žurnāla iestatījumi',
	'LogLevelUsage'				=> 'Izmantot žurnālu:',
	'LogLevelUsageInfo'			=> 'Notikumu, kas tiek reģistrēti žurnālā, minimālā prioritāte.',
	'LogThresholds'	=> [
		'0'		=> 'neturēt žurnālu',
		'1'		=> 'tikai kritisks līmenis',
		'2'		=> 'no augstākā līmeņa',
		'3'		=> 'no augsta līmeņa',
		'4'		=> 'vidēji',
		'5'		=> 'no zema līmeņa',
		'6'		=> 'minimālais līmenis',
		'7'		=> 'ierakstīt visu',
	],
	'LogDefaultShow'			=> 'Žurnāla attēlošanas režīms:',
	'LogDefaultShowInfo'		=> 'Notikumu ar minimālo prioritāti, kas pēc noklusējuma tiek attēloti žurnālā.',
	'LogModes'	=> [
		'1'		=> 'tikai kritisks līmenis',
		'2'		=> 'no augstākā līmeņa',
		'3'		=> 'no augsta līmeņa',
		'4'		=> 'vidējais',
		'5'		=> 'no zema līmeņa',
		'6'		=> 'no minimālā līmeņa',
		'7'		=> 'rādīt visu',
	],
	'LogPurgeTime'				=> 'Žurnāla glabāšanas laiks:',
	'LogPurgeTimeInfo'			=> 'Noņem notikumu žurnālu pēc norādīto dienu skaita.',

	'PrivacySection'			=> 'Privātums',
	'AnonymizeIp'				=> 'Anonymizēt lietotāju IP adreses:',
	'AnonymizeIpInfo'			=> 'Anonymizē IP adreses, kur tas piemērojams (t. i. lapas, versijas vai atsauces).',

	'ReverseProxySection'		=> 'Atgriezeniskais starpnieks',
	'ReverseProxy'				=> 'Izmantot atgriezenisko starpnieku:',
	'ReverseProxyInfo'			=> 'Ieslēdziet šo iestatījumu, lai noteiktu attālā klienta pareizo IP adresi, pārbaudot X-Forwarded-For galvenēs saglabāto informāciju.  X-Forwarded-For galvenes ir standarta mehānisms klientu sistēmu noteikšanai, kas savienojas caur atgriezenisko starpnieku serveri, piemēram, Squid vai Pound. Atgriezeniskie starpnieku serveri bieži tiek izmantoti, lai uzlabotu intensīvi apmeklēto vietņu veiktspēju, un tie var arī nodrošināt citas kešatmiņas, drošības vai šifrēšanas priekšrocības. Ja šis WackoWiki instalācijas darbojas aiz atgriezeniskā starpnieka, šis iestatījums ir jāieslēdz, lai WackoWiki sesiju pārvaldības, žurnāla, statistikas un piekļuves pārvaldības sistēmas iegūtu pareizu IP adreses informāciju; ja neesat pārliecināts par šo iestatījumu, jums nav atgriezeniskā starpnieka vai WackoWiki darbojas koplietojotā mitinēšanas vidē, šis iestatījums ir jāatstāj izslēgts.',
	'ReverseProxyHeader'		=> 'Atgriezeniskā starpnieka galvene:',
	'ReverseProxyHeaderInfo'	=> "Iestatiet šo vērtību, ja jūsu starpnieka serveris sūta klienta IP adresi citā galvenē\n									 nevis X-Forwarded-For. Galvene \"X-Forwarded-For\" ir ar komatēm atdalīts IP adresu\n									 saraksts; tikai pēdējais (kreisākais) tiks izmantots.",
	'ReverseProxyAddresses'		=> 'reverse_proxy pieņem IP adresu masīvu:',
	'ReverseProxyAddressesInfo'	=> "Šī masīva katrs elements ir jebkura jūsu atgriezeniskā\n									 starpnieka IP adrese. Ja izmantojat šo masīvu, WackoWiki uzticēs galvenēs X-Forwarded-For\n									 saglabāto informāciju tikai tad, ja attālā piekļuves adrese ir viena no\n									 šīm, tas ir, pieprasījums sasniedz tīmekļa serveri no viena jūsu\n									 atgriezeniskā starpnieka. Pretējā gadījumā klients varētu tieši izveidot savienojumu\n									 ar jūsu tīmekļa serveri, vilkojot galvenēs X-Forwarded-For.",

	'SessionSection'				=> 'Sesiju apstrāde',
	'SessionStorage'				=> 'Sesiju glabāšana:',
	'SessionStorageInfo'			=> 'Šī iespēja nosaka, kur tiek glabāti sesiju dati. Pēc noklusējuma tiek izvēlēta glabāšana failos vai datubāzē.',
	'SessionModes'	=> [
		'1'		=> 'Fails',
		'2'		=> 'Datubāze',
	],
	'SessionNotice'					=> 'Sesijas beigšanas paziņojums:',
	'SessionNoticeInfo'				=> 'Norāda sesijas beigšanās iemeslu.',
	'LoginNotice'					=> 'Pieteikšanās paziņojums:',
	'LoginNoticeInfo'				=> 'Rāda pieteikšanās paziņojumu.',

	'RewriteMode'					=> 'Izmantot <code>mod_rewrite</code>:',
	'RewriteModeInfo'				=> "Ja jūsu tīmekļa serveris atbalsta šo iespēju, ieslēdziet to, lai \"izdailinātu\" lapu adreses.<br>\n										<span class=\"cite\">Vērtība var tikt  pārrakstīta no Settings klases izpildes laikā, neatkarīgi no tā, vai tā ir izslēgta, ja HTTP_MOD_REWRITE ir ieslēgts.",

	// Permissions settings
	'PermissionsSettingsInfo'		=> 'Parametri, kas atbild par piekļuves kontroli un atļaujām.',
	'PermissionsSettingsUpdated'	=> 'Atļauju iestatījumi atjaunināti',

	'PermissionsSection'		=> 'Tiesības un privileges',
	'ReadRights'				=> 'Lasīšanas tiesības pēc noklusējuma:',
	'ReadRightsInfo'			=> 'Noklusējums, kas piešķirts izveidotajām saknes lapām, kā arī lapām, kurām vecāku ACL nevar definēt.',
	'WriteRights'				=> 'Rakstīšanas tiesības pēc noklusējuma:',
	'WriteRightsInfo'			=> 'Noklusējums, kas piešķirts izveidotajām saknes lapām, kā arī lapām, kurām vecāku ACL nevar definēt.',
	'CommentRights'				=> 'Komentēšanas tiesības pēc noklusējuma:',
	'CommentRightsInfo'			=> 'Noklusējums, kas piešķirts izveidotajām saknes lapām, kā arī lapām, kurām vecāku ACL nevar definēt.',
	'CreateRights'				=> 'Apakšlapas izveides tiesības pēc noklusējuma:',
	'CreateRightsInfo'			=> 'Noklusējums, kas piešķirts izveidotajām apakšlapām.',
	'UploadRights'				=> 'Augšupielādes tiesības pēc noklusējuma:',
	'UploadRightsInfo'			=> 'Noklusējuma augšupielādes tiesības.',
	'RenameRights'				=> 'Globālās pārsaukšanas tiesības:',
	'RenameRightsInfo'			=> 'Atļauju saraksts, lai brīvīgi pārsauktu (pārvietotu) lapas.',

	'LockAcl'					=> 'Bloķēt visas ACL tikai lasīšanai:',
	'LockAclInfo'				=> '<span class="cite">Pārdefinē ACL iestatījumus visām lapām uz tikai lasīšanu.</span><br> Tas var būt noderīgi, ja projekts ir pabeigts, ja vēlaties kādu laiku drošības apsvērumu dēļ aizvērt rediģēšanu vai kā ārkārtas reaķcija uz izmantošanas kļūdu vai ievainojamību.',
	'HideLocked'				=> 'Slēpt nepieejamas lapas:',
	'HideLockedInfo'			=> 'Ja lietotājam nav tiesību lasīt lapu, tā tiek slēpta dažādu lapu sarakstos (tomēr tekstā ievietotā saite joprojām būs redzama).',
	'RemoveOnlyAdmins'			=> 'Lapas var dzēst tikai administratori:',
	'RemoveOnlyAdminsInfo'		=> 'Aizliedz visiem, izņemot administratorus, lapu dzēšanas iespēju. Pirmais ierobežojums attiecas uz parasto lapu īpašniekiem.',
	'OwnersRemoveComments'		=> 'Lapu īpašnieki var dzēst komentārus:',
	'OwnersRemoveCommentsInfo'	=> 'Ļauj lapu īpašniekiem moderēt savu lapu komentārus.',
	'OwnersEditCategories'		=> 'Īpašnieki var rediģēt lapu kategorijas:',
	'OwnersEditCategoriesInfo'	=> 'Ļauj īpašniekiem mainīt jūsu vietnes lapu kategoriju sarakstu (vārdu pievienošana, vārdu dzēšana), kas piešķirts lapai.',
	'TermHumanModeration'		=> 'Cilvēka moderēšanas termiņa beigšana:',
	'TermHumanModerationInfo'	=> 'Moderatori var rediģēt komentārus tikai tad, ja tie ir izveidoti ne senāk par šo dienu skaitu (šis ierobežojums neattiecas uz pēdējo komentāru tēmā).',

	'UserCanDeleteAccount'		=> 'Ļauj lietotājiem dzēst savus kontus',

	// Security settings
	'SecuritySettingsInfo'		=> 'Parametri, kas atbild par platformas kopējo drošību, drošības ierobežojumiem un papildu drošības apakšsistēmām.',
	'SecuritySettingsUpdated'	=> 'Drošības iestatījumi atjaunināti',

	'AllowRegistration'			=> 'Reģistrācija tiešsaistē:',
	'AllowRegistrationInfo'		=> 'Atver lietotāju reģistrāciju. Šīs iespējas izslēgšana novērsīs brīvu reģistrāciju, taču vietnes administrators joprojām varēs reģistrēt lietotājus.',
	'ApproveNewUser'			=> 'Apstiprināt jaunus lietotājus:',
	'ApproveNewUserInfo'		=> 'ļauj administratoriem apstiprināt lietotājus pēc reģistrācijas. Tikai apstiprinātie lietotāji varēs pieteikties vietnē.',
	'PersistentCookies'			=> 'Noturīgās sīkdatnes:',
	'PersistentCookiesInfo'		=> 'Ļauj noturīgās sīkdatnes.',
	'DisableWikiName'			=> 'Izslēgt WikiName:',
	'DisableWikiNameInfo'		=> 'Izslēdz obligāto WikiName lietošanu lietotājiem. Ļauj lietotāju reģistrāciju ar tradicionāliem segvārdiem, nevis ar piespiedu CamelCase formāta nosaukumiem (t. i. NameSurname).',
	'UsernameLength'			=> 'Lietotājvārda garums:',
	'UsernameLengthInfo'		=> 'Minimālais un maksimālais rakstzīmju skaits lietotājvārdiem.',

	'EmailSection'				=> 'E-pasts',
	'AllowEmailReuse'			=> 'Atļaut e-pasta adreses atkārtotu izmantošanu:',
	'AllowEmailReuseInfo'		=> 'Dažādi lietotāji var reģistrēties ar vienu un to pašu e-pasta adresi.',
	'EmailConfirmation'			=> 'Piespiest e-pasta apstiprināšanu:',
	'EmailConfirmationInfo'		=> 'Piemēro lietotājam jāapstiprina sava e-pasta adrese pirms pieteikšanās.',
	'AllowedEmailDomains'		=> 'Atļautie e-pasta domēni:',
	'AllowedEmailDomainsInfo'	=> 'Ar komatēm atdalīti e-pasta domēni, piemēram, <code>example.com, local.lan</code> u.c. Ja nav norādīti, ir atļauti visi e-pasta domēni.',
	'ForbiddenEmailDomains'		=> 'Aizliegtie e-pasta domēni:',
	'ForbiddenEmailDomainsInfo'	=> 'Ar komatēm atdalīti aizliegtie e-pasta domēni, piemēram, <code>example.com, local.lan</code> u.c. Efektīvi tikai tad, ja atļauto e-pasta domēnu saraksts ir tukšs.',

	'CaptchaSection'			=> 'CAPTCHA',
	'EnableCaptcha'				=> 'Ieslēgt captcha:',
	'EnableCaptchaInfo'			=> 'Ja ieslēgts, captcha tiks parādīts šādos gadījumos vai arī sasniegt drošības slieksni.',
	'CaptchaComment'			=> 'Jauns komentārs:',
	'CaptchaCommentInfo'		=> 'Kā aizsardzība pret mēstuļiem, nereģistrētiem lietotājiem jāaizpilda captcha, pirms komentārs tiks publicēts.',
	'CaptchaPage'				=> 'Jauna lapa:',
	'CaptchaPageInfo'			=> 'Kā aizsardzība pret mēstuļiem, nereģistrētiem lietotājiem jāaizpilda captcha, pirms tiek izveidota jauna lapa.',
	'CaptchaEdit'				=> 'Lapas rediģēšana:',
	'CaptchaEditInfo'			=> 'Kā aizsardzība pret mēstuļiem, nereģistrētiem lietotājiem jāaizpilda captcha, pirms lapas tiek rediģētas.',
	'CaptchaRegistration'		=> 'Reģistrācija:',
	'CaptchaRegistrationInfo'	=> 'Kā aizsardzība pret mēstuļiem, nereģistrētiem lietotājiem jāaizpilda captcha, pirms reģistrācijas.',

	'TlsSection'				=> 'TLS iestatījumi',
	'TlsConnection'				=> 'TLS savienojums:',
	'TlsConnectionInfo'			=> 'Izmantot TLS aizsargātu savienojumu. <span class="cite">Aktivizējiet serverī pieprasīto TLS sertifikātu, kas jau ir instalēts, pretējā gadījumā jūs zaudēsiet piekļuvi administrēšanas panelim!</span><br> Tas arī nosaka, vai ir iestatīts Cookie Secure karodziņš: karodziņš <code>secure</code> nosaka, vai sīkdatnes drīkst tikt sūtītas tikai pa drošiem savienojumiem.',
	'TlsImplicit'				=> 'Obligāts TLS:',
	'TlsImplicitInfo'			=> 'Pārliecina klientu atkārtoti savienoties no HTTP uz HTTPS. Ar izslēgtu iespēju klients var pārlūkot vietni caur atvērtu HTTP kanālu.',

	'HttpSecurityHeaders'		=> 'HTTP drošības galvenes',
	'EnableSecurityHeaders'		=> 'Ieslēgt drošības galvenes:',
	'EnableSecurityHeadersinfo'	=> 'Iestatīt drošības galvenes (aizsardzība pret kadru pārtveršanu, klikšķu aizkāpšanu/XSS/CSRF). <br>CSP dažās situācijās var radīt problēmas (piemēram, izstrādes laikā) vai arī tad, ja izmanto sprauduņus, kas balstās uz ārēji mitinātiem resursiem, piemēram, attēliem vai skriptiem. <br>Content Security Policy atspējošana ir drošības risks!',
	'Csp'						=> 'Satura drošības politika (CSP):',
	'CspInfo'					=> 'CSP konfigurēšana nozīmē izvēlēties, kādas politikas vēlaties ieviest, un tad tās konfigurēt, izmantojot Content-Security-Policy, lai nodrošinātu savu politiku.',
	'PolicyModes'	=> [
		'0'		=> 'izslēgta',
		'1'		=> 'stingrā',
		'2'		=> 'pielāgota',
	],
	'PermissionsPolicy'			=> 'Atļauju politika:',
	'PermissionsPolicyInfo'		=> 'HTTP Permissions-Policy galvene nodrošina mehānismu, lai skaidri ieslēgtu vai izslēgtu dažādus spēcīgus pārlūka līdzekļus.',
	'ReferrerPolicy'			=> 'Atsauču politika:',
	'ReferrerPolicyInfo'		=> 'Referrer-Policy HTTP galvene nosaka, kāda atsauču informācija, kas nosūtīta galvenē Referer, ir jāiekļauj atbildēs.',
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

	'UserPasswordSection'		=> 'Lietotāju paroļu noturība',
	'PwdMinChars'				=> 'Minimālais paroles garums:',
	'PwdMinCharsInfo'			=> 'Garākas paroles neizbētami ir drošākas par īsākām parolēm (piemēram, 12 līdz 16 rakstzīmes).<br>Nav ieteicams izmantot paroles vietā frāzes.',
	'AdminPwdMinChars'			=> 'Minimālais administratora paroles garums:',
	'AdminPwdMinCharsInfo'		=> 'Garākas paroles neizbētami ir drošākas par īsākām parolēm (piemēram, 15 līdz 20 rakstzīmes).<br>Nav ieteicams izmantot paroles vietā frāzes.',
	'PwdCharComplexity'			=> 'Piemērotā paroles sarežģlītība:',
	'PwdCharClasses'	=> [
		'0'		=> 'netiek pārbaudīts',
		'1'		=> 'jebkuri burti + cipari',
		'2'		=> 'lielie un mazie burti + cipari',
		'3'		=> 'lielie un mazie burti + cipari + rakstzīmes',
	],
	'PwdUnlikeLogin'			=> 'Papildu sarežģlījums:',
	'PwdUnlikes'	=> [
		'0'		=> 'netiek pārbaudīts',
		'1'		=> 'parole nav identiska pieteikšanās vārdam',
		'2'		=> 'parole nesatur lietotājvārdu',
	],

	'LoginSection'				=> 'Pieteikšanās',
	'MaxLoginAttempts'			=> 'Maksimālais pieteikšanās mēģinājumu skaits vienam lietotājvārdam:',
	'MaxLoginAttemptsInfo'		=> 'Pieteikšanās mēģinājumu skaits, kas atļauts vienam kontam, pirms tiek aktivizēts pretmēstuļu uzdevums. Ievadiet 0, lai pretmēstuļu uzdevums netiktu aktivizēts atsevišķām lietotāju kontiem.',
	'IpLoginLimitMax'			=> 'Maksimālais pieteikšanās mēģinājumu skaits vienai IP adresei:',
	'IpLoginLimitMaxInfo'		=> 'Pieteikšanās mēģinājumu skaita slieksnis, kas atļauts no vienas IP adreses, pirms tiek aktivizēts pretmēstuļu uzdevums. Ievadiet 0, lai pretmēstuļu uzdevums netiktu aktivizēts pēc IP adresēm.',

	'FormsSection'				=> 'Formas',
	'FormTokenTime'				=> 'Maksimālais formu iesniegšanas laiks:',
	'FormTokenTimeInfo'			=> 'Laiks, kurā lietotājam jāiesniedz forma (sekundēs).<br> Ņemiet vērā, ka forma var kļūt nederīga, ja sesija izbeidzas, neatkarīgi no šī iestatījuma.',

	'SessionLength'				=> 'Sesijas sīkdatnes termiņa beigšana:',
	'SessionLengthInfo'			=> 'Lietotāja sesijas sīkdatnes dzīves ilgums pēc noklusējuma (dienās).',
	'CommentDelay'				=> 'Pretplūduma aizsardzība komentāriem:',
	'CommentDelayInfo'			=> 'Minimālais kavējums starp jaunu lietotāja komentāru publicēšanām (sekundēs).',
	'IntercomDelay'				=> 'Pretplūduma aizsardzība personiskajai saziņai:',
	'IntercomDelayInfo'			=> 'Minimālais kavējums starp privāto ziņojumu sūtīšanu (sekundēs).',
	'RegistrationDelay'			=> 'Reģistrācijas laika slieksnis:',
	'RegistrationDelayInfo'		=> 'Minimālais laika slieksnis, lai aizpildītu reģistrācijas formu un atšķirtu botus no cilvēkiem (sekundēs).',

	// Formatter settings
	'FormatterSettingsInfo'		=> 'Parametru grupa, kas atbild par vietnes precīzu pielāgošanu. Nemainiet tos, ja neesat pārliecināts par to darbību.',
	'FormatterSettingsUpdated'	=> 'Formatēšanas iestatījumi atjaunināti',

	'TextHandlerSection'		=> 'Teksta apstrādātājs:',
	'Typografica'				=> 'Tipogrāfiskais korektor:',
	'TypograficaInfo'			=> 'Šīs iespējas izslēgšana paātrinās komentāru pievienošanas un lapu saglabāšanas procesus.',
	'Paragrafica'				=> 'Paragrafica atzīmes:',
	'ParagraficaInfo'			=> 'Līdzīgi iepriekšējai iespējai, taču tas izslēgs nedarbojošos automātisko satura rādītāju (<code>{{toc}}</code>).',
	'AllowRawhtml'				=> 'Globāls HTML atbalsts:',
	'AllowRawhtmlInfo'			=> 'Šī iespēja var būt bīstama atvērtai vietnei.',
	'SafeHtml'					=> 'HTML filtrēšana:',
	'SafeHtmlInfo'				=> 'Neļauj saglabāt bīstamus HTML objektus. Filtra izslēgšana atvērtā vietnē ar HTML atbalstu ir <span class="underline">ļoti</span> nevēlama!',

	'WackoFormatterSection'		=> 'Wiki teksta formatētājs (Wacko formatētājs)',
	'X11colors'					=> 'X11 krāsu izmantošana:',
	'X11colorsInfo'				=> 'Paplašina pieejamās krāsas <code>??(color) background??</code> un <code>!!(color) text!!</code>Šīs iespējas izslēgšana paātrinās komentāru pievienošanas un lapu saglabāšanas procesus.',
	'WikiLinks'					=> 'Izslēgt wiki saites:',
	'WikiLinksInfo'				=> 'Izslēdz <code>CamelCaseWords</code> saišu veidošanu: jūsu CamelCase vārdi vairs netiks tieši saistīti ar jaunu lapu. Tas ir noderīgi, kad strādājat ar dažādiem nosaukumu telpām/klasteriem. Pēc noklusējuma tā ir izslēgta.',
	'BracketsLinks'				=> 'Izslēgt saišes ar iekavēm:',
	'BracketsLinksInfo'			=> 'Izslēdz <code>[[link]]</code> un <code>((link))</code> sintaksi.',
	'Formatters'				=> 'Izslēgt formatētājus:',
	'FormattersInfo'			=> 'Izslēdz <code>%%code%%</code> sintaksi, ko izmanto iezīmēšanai.',
	'LegacyInlineCode'			=> 'Apstrādāt iekšējo kodu',
	'LegacyInlineCodeInfo'		=> 'Apstrādāt wiki marķējumu <code>##code##</code> iekšienē (<span class="cite">novecojusi, tiks noņemta</span>)',

	'DateFormatsSection'		=> 'Datuma formāti',
	'DateFormat'				=> 'Datuma formāts:',
	'DateFormatInfo'			=> '(diena, mēnesis, gads)',
	'TimeFormat'				=> 'Laika formāts:',
	'TimeFormatInfo'			=> '(stunda, minūte)',
	'TimeFormatSeconds'			=> 'Precīza laika formāts:',
	'TimeFormatSecondsInfo'		=> '(stundas, minūtes, sekundes)',
	'NameDateMacro'				=> 'Makroskaita <code>::@::</code> formāts:',
	'NameDateMacroInfo'			=> '(vārds, laiks), piemēram, <code>UserName (17.11.2016 16:48)</code>',
	'Timezone'					=> 'Laika josla:',
	'TimezoneInfo'				=> 'Laika josla, ko izmantot laiku attēlošanai lietotājiem, kas nav pieteicies (viesiem). Ieloginētie lietotāji savu laika joslu var mainīt lietotāja iestatījumos.',
	'AmericanDate'				=> 'Amerikāņu datums:',
	'AmericanDateInfo'			=> 'Angļu valodai pēc noklusējuma izmanto amerikāņu datuma formātu.',

	'Canonical'					=> 'Izmantot pilnībā kanoniskas URL:',
	'CanonicalInfo'				=> 'Visas saites tiek izveidotas kā absolūtas URL %1 formā. Vēlama ir URL, kas ir relatīvas pret servera saknes, %2 formā.',
	'LinkTarget'				=> 'Kur atveras ārējās saites:',
	'LinkTargetInfo'			=> 'Atver katru ārējo saiti jaunā pārlūka logā. Pievieno saišu sintaksei <code>target="_blank"</code>.',
	'Noreferrer'				=> 'noreferrer:',
	'NoreferrerInfo'			=> 'Piemēro, ka pārlūks nedrīkst sūtīt HTTP referer galveni, ja lietotājs seko hipersaitei. Pievieno saišu sintaksei <code>rel="noreferrer"</code>.',
	'Nofollow'					=> 'nofollow:',
	'NofollowInfo'				=> 'Norāda meklētājprogrammām, ka hipersaites nedrīkst ietekmēt mērķa lapas vērtējumu meklētājprogrammas indeksā. Pievieno saišu sintaksei <code>rel="nofollow"</code>.',
	'UrlsUnderscores'			=> 'Veidot adreses (URL) ar pasvītrojuma zīmēm:',
	'UrlsUnderscoresInfo'		=> 'Piemēram, ar šo iespēju %1 kļūst %2.',
	'ShowSpaces'				=> 'Rādīt atstarpes WikiName nosaukumos:',
	'ShowSpacesInfo'			=> 'Rāda atstarpes WikiName nosaukumos, piemēram, <code>MyName</code> tiek attēlots kā <code>My Name</code> ar šo iespēju.',
	'NumerateLinks'				=> 'Numurēt saites drukas skatā:',
	'NumerateLinksInfo'			=> 'Numurē un uzskaita visas saites drukas skata apakšpusē ar šo iespēju.',
	'YouareHereText'			=> 'Izslēgt un attēlot saites uz pašu lapu:',
	'YouareHereTextInfo'		=> 'Attēlo saites uz to pašu lapu, izmantojot <code>&lt;b&gt;####&lt;/b&gt;</code>. Visas saites uz sevi zaudē saišu noformējumu, bet tiek attēlots treknrakstā.',

	// Pages settings
	'PagesSettingsInfo'			=> 'Šeit varat iestatīt vai mainīt wiki izmantotās sistēmas bāzes lapas. Lūdzu, pārliecinieties, ka neaizmirstat izveidot vai mainīt atbilstošās lapas wiki saskaņā ar šeit veiktajiem iestatījumiem.',
	'PagesSettingsUpdated'		=> 'Bāzes lapu iestatījumi atjaunināti',

	'ListCount'					=> 'Vienumu skaits sarakstā:',
	'ListCountInfo'				=> 'Vienumu skaits, kas tiek attēlots katrā sarakstā viesim vai arī kā noklusējuma vērtība jaunie lietotājiem.',

	'ForumSection'				=> 'Foruma iespējas',
	'ForumCluster'				=> 'Foruma klasteris:',
	'ForumClusterInfo'			=> 'Foruma sadaļas saknes klasteris (darbība %1).',
	'ForumTopics'				=> 'Tēmu skaits lapā:',
	'ForumTopicsInfo'			=> 'Tēmu skaits, kas tiek attēlots katrā foruma sadaļas saraksta lapā (darbība %1).',
	'CommentsCount'				=> 'Komentāru skaits lapā:',
	'CommentsCountInfo'			=> 'Komentāru skaits, kas tiek attēlots katras lapas komentāru sarakstā. Tas attiecas uz visiem vietnes komentāriem, ne tikai uz foruma publicētajiem.',

	'NewsSection'				=> 'Ziņu sadaļa',
	'NewsCluster'				=> 'Ziņu klasteris:',
	'NewsClusterInfo'			=> 'Ziņu sadaļas saknes klasteris (darbība %1).',
	'NewsStructure'				=> 'Ziņu klastera struktūra:',
	'NewsStructureInfo'			=> 'Glabā rakstus pēc izvēles apakšklasteros pēc gada/mēneša vai nedēļas (piemēram, <code>[klasteris]/[gads]/[mēnesis]</code>).',

	'LicenseSection'			=> 'Licence',
	'DefaultLicense'			=> 'Noklusējuma licence:',
	'DefaultLicenseInfo'		=> 'Ar kādu licenci jūsu saturs var tikt izdalīts.',
	'EnableLicense'				=> 'Ieslēgt licenci:',
	'EnableLicenseInfo'			=> 'Ieslēdz, lai rādītu licences informāciju.',
	'LicensePerPage'			=> 'Licence lapai:',
	'LicensePerPageInfo'		=> 'Ļauj izvēlēties licenci katrai lapai atsevišķi, ko lapas īpašnieks var izvēlēties lapas īpašībās.',

	'ServicePagesSection'		=> 'Pakalpojumu lapas',
	'RootPage'					=> 'Sākumlapa:',
	'RootPageInfo'				=> 'Jūsu galvenās lapas tags, kas tiek automātiski atvērts, kad lietotājs apmeklē jūsu vietni.',

	'PrivacyPage'				=> 'Privātuma politika:',
	'PrivacyPageInfo'			=> 'Lapa ar vietnes privātuma politiku.',

	'TermsPage'					=> 'Politikas un noteikumi:',
	'TermsPageInfo'				=> 'Lapa ar vietnes noteikumiem.',

	'SearchPage'				=> 'Meklēšana:',
	'SearchPageInfo'			=> 'Lapa ar meklēšanas formu (darbība %1).',
	'RegistrationPage'			=> 'Reģistrācija:',
	'RegistrationPageInfo'		=> 'Lapa jaunu lietotāju reģistrācijai (darbība %1).',
	'LoginPage'					=> 'Lietotāja pieteikšanās:',
	'LoginPageInfo'				=> 'Pieteikšanās lapa vietnē (darbība %1).',
	'SettingsPage'				=> 'Lietotāja iestatījumi:',
	'SettingsPageInfo'			=> 'Lapa lietotāja profila pielāgošanai (darbība %1).',
	'PasswordPage'				=> 'Paroles maiņa:',
	'PasswordPageInfo'			=> 'Lapa ar formu paroles maiņai/vaicājumam (darbība %1).',
	'UsersPage'					=> 'Lietotāju saraksts:',
	'UsersPageInfo'				=> 'Lapa ar reģistrēto lietotāju sarakstu (darbība %1).',
	'CategoryPage'				=> 'Kategorija:',
	'CategoryPageInfo'			=> 'Lapa ar kategorizēto lapu sarakstu (darbība %1).',
	'GroupsPage'				=> 'Grupas:',
	'GroupsPageInfo'			=> 'Lapa ar esošo grupu sarakstu (darbība %1).',
	'WhatsNewPage'				=> 'Kas jauns:',
	'WhatsNewPageInfo'			=> 'Lapa ar visu jauno, dzēsto vai mainīto lapu, jauno pielikumu un komentāru sarakstu. (darbība %1).',
	'ChangesPage'				=> 'Nesenās izmaiņas:',
	'ChangesPageInfo'			=> 'Lapa ar nesen modificēto lapu sarakstu (darbība %1).',
	'CommentsPage'				=> 'Nesenie komentāri:',
	'CommentsPageInfo'			=> 'Lapa ar neseniem lapu komentāriem (darbība %1).',
	'RemovalsPage'				=> 'Dzēstās lapas:',
	'RemovalsPageInfo'			=> 'Lapa ar nesen dzēsto lapu sarakstu (darbība %1).',
	'WantedPage'				=> 'Vēlamās lapas:',
	'WantedPageInfo'			=> 'Lapa ar trūkstošo lapu sarakstu, uz kurām ir atsauces (darbība %1).',
	'OrphanedPage'				=> 'Pabeārotās lapas:',
	'OrphanedPageInfo'			=> 'Lapa ar esošo lapu sarakstu, kas nav saistītas ar saitēm ne ar vienu citu lapu (darbība %1).',
	'SandboxPage'				=> 'Smilšu kaste:',
	'SandboxPageInfo'			=> 'Lapa, kur lietotāji var vingrināties ar wiki marķējuma prasmēm.',
	'HelpPage'					=> 'Palīdzība:',
	'HelpPageInfo'				=> 'Dokumentācijas sadaļa darbam ar vietnes rīkiem.',
	'IndexPage'					=> 'Rādītājs:',
	'IndexPageInfo'				=> 'Lapa ar visu lapu sarakstu (darbība %1).',
	'RandomPage'				=> 'Nejauša:',
	'RandomPageInfo'			=> 'Ielādē nejaušu lapu (darbība %1).',


	// Notification settings
	'NotificationSettingsInfo'	=> 'Platformas paziņojumu parametri.',
	'NotificationSettingsUpdated'	=> 'Paziņojumu iestatījumi atjaunināti',

	'EmailNotification'			=> 'E-pasta paziņojumi:',
	'EmailNotificationInfo'		=> 'Ļauj e-pasta paziņojumus. Iestatiet Ieslēgts, lai ieslēgtu e-pasta paziņojumus, un Izslēgts, lai tos izslēgtu. Ņemiet vērā, ka e-pasta paziņojumu izslēgšanai nav nekādas ietekmes uz e-pastiem, kas tiek ģenerēti lietotāja reģistrācijas procesā.',
	'Autosubscribe'				=> 'Automātiskā abonēšana:',
	'AutosubscribeInfo'			=> 'Automātiski paziņot lapas īpašniekam par izmaiņām.',

	'NotificationSection'		=> 'Lietotāju paziņojumu noklusējuma iestatījumi',
	'NotifyPageEdit'			=> 'Paziņot par lapas rediģēšanu:',
	'NotifyPageEditInfo'		=> 'Gaida izstrādi — sūtīt e-pasta paziņojumu tikai par pirmo izmaiņu, līdz lietotājs atkal apmeklē lapu.',
	'NotifyMinorEdit'			=> 'Paziņot par mazsvarīgu izmaiņu:',
	'NotifyMinorEditInfo'		=> 'Sūta paziņojumus arī par mazsvarīgām izmaiņām.',
	'NotifyNewComment'			=> 'Paziņot par jaunu komentāru:',
	'NotifyNewCommentInfo'		=> 'Gaida izstrādi — sūtīt e-pasta paziņojumu tikai par pirmo komentāru, līdz lietotājs atkal apmeklē lapu.',

	'NotifyUserAccount'			=> 'Paziņot par jaunu lietotāja kontu:',
	'NotifyUserAccountInfo'		=> 'Administrators tiks brīdināts, kad jauns lietotājs ir izveidots, izmantojot reģistrācijas formu.',
	'NotifyUpload'				=> 'Paziņot par failu augšupielādi:',
	'NotifyUploadInfo'			=> 'Moderatori tiks brīdināti, kad fails ir augšupielādēts.',

	'PersonalMessagesSection'	=> 'Personiskie ziņojumi',
	'AllowIntercomDefault'		=> 'Atļaut personiskos ziņojumus:',
	'AllowIntercomDefaultInfo'	=> 'Ieslēdzot šo iespēju, citi lietotāji var sūtīt personiskus ziņojumus saņēmēja e-pasta adresei, neatklājot adresi.',
	'AllowMassemailDefault'		=> 'Atļaut masveida e-pastu:',
	'AllowMassemailDefaultInfo'	=> 'Sūtīt ziņojumus tikai tiem lietotājiem, kuri ir atļaujuši administratoriem sūtīt viņiem informāciju pa e-pastu.',

	// Resync settings
	'Synchronize'				=> 'Sinhronizēt',
	'UserStatsSynched'			=> 'Lietotāju statistika sinhronizēta.',
	'PageStatsSynched'			=> 'Lapu statistika sinhronizēta.',
	'FeedsUpdated'				=> 'RSS plūsmas atjauninātas.',
	'SiteMapCreated'			=> 'Vietnes kartes jaunā versija veiksmīgi izveidota.',
	'ParseNextBatch'			=> 'Parsēt nāamo lapu partiju:',
	'WikiLinksRestored'			=> 'Wiki saites atjaunotas.',

	'LogUserStatsSynched'		=> 'Sinhronizēta lietotāju statistika',
	'LogPageStatsSynched'		=> 'Sinhronizēta lapu statistika',
	'LogFeedsUpdated'			=> 'Sinhronizētas RSS plūsmas',
	'LogPageBodySynched'		=> 'Atkārtoti parsēts lapas teksts un saites',

	'UserStats'					=> 'Lietotāju statistika',
	'UserStatsInfo'				=> 'Lietotāju statistika (komentāru, īpašumā esošo lapu, versiju un failu skaits) dažās situācijās var atšķirties no faktiskajiem datiem. <br>Šī darbība ļauj atjaunināt statistiku, lai tā atbilstu datubāzē esošajiem faktiskajiem datiem.',
	'PageStats'					=> 'Lapu statistika',
	'PageStatsInfo'				=> 'Lapu statistika (komentāru, failu un versiju skaits) dažās situācijās var atšķirties no faktiskajiem datiem. <br>Šī darbība ļauj atjaunināt statistiku, lai tā atbilstu datubāzē esošajiem faktiskajiem datiem.',

	'AttachmentsInfo'			=> 'Atjauniet failu hashu visiem datubāzē esošajiem pielikumiem.',
	'AttachmentsSynched'		=> 'Visu failu pielikumu hashi atjaunināti',
	'LogAttachmentsSynched'		=> 'Visu failu pielikumu hashi atjaunināti',

	'Feeds'						=> 'RSS plūsmas',
	'FeedsInfo'					=> 'Tiešā lapu rediģēšana datubāzē var nozīmēt, ka RSS plūsmu saturs neatspoguļo veiktās izmaiņas. <br>Šī funkcija sinhronizē RSS kanālus ar datubāzes pašreizējo stāvokli.',
	'XmlSiteMap'				=> 'XML vietnes karte',
	'XmlSiteMapInfo'			=> 'Šī funkcija sinhronizē XML vietnes karti ar datubāzes pašreizējo stāvokli.',
	'XmlSiteMapPeriod'			=> 'Periods %1 dienas. Pēdējoreiz rakstīts %2.',
	'XmlSiteMapView'			=> 'Rādīt vietnes karti jaunā logā.',

	'ReparseBody'				=> 'Atkārtoti parsēt visas lapas',
	'ReparseBodyInfo'			=> 'Notīkst <code>body_r</code> lapu tabulā, lai katra lapa nākamajā apskatē tiktu atkārtoti attēlota. Tas var būt noderīgi, ja jūs mainījāt formatētāju vai wiki domēnu.',
	'PreparsedBodyPurged'		=> 'Lauku <code>body_r</code> lapu tabulā iztukots.',

	'WikiLinksResync'			=> 'Wiki saites',
	'WikiLinksResyncInfo'		=> 'Veic visu vietnes iekšējo saišu atkārtotu attēlošanu un atjauno <code>page_link</code> un <code>file_link</code> tabulu saturu bojājumu vai pārvietošanās gadījumā (tas var aizņemt ievērojamu laiku).',
	'RecompilePage'				=> 'Visu lapu pārkompilēšana (ļoti dārga)',
	'ResyncOptions'				=> 'Papildu iespējas',
	'RecompilePageLimit'		=> 'Vienlaikus parsējamo lapu skaits.',

	// Email settings
	'EmaiSettingsInfo'			=> 'Šī informācija tiek izmantota, kad dzinējs jūsu lietotājiem sūta e-pastus. Lūdzu, pārliecinieties, ka norādītā e-pasta adrese ir derīga, jo visas atgrieztās vai nenosūtītās ziņas, visticamāk, tiks nosūtītas uz to adresi. Ja jūsu mitinēšanas pakalpojumu sniedzējs nepiedāvā dabinisko (PHP balstītu) e-pasta servisu, varat ziņojumus nosūtīt tieši, izmantojot SMTP. Tam nepieciešama atbilstoša servera adrese (ja nepieciešams, jautājiet savam mitinēšanas pakalpojumu sniedzējam). Ja serveris pieprasa autentifikāciju (un tikai tad, ja tas to prasa), ievadiet nepieciešamo lietotājvārdu, paroli un autentifikācijas metodi.',

	'EmailSettingsUpdated'		=> 'E-pasta iestatījumi atjaunināti',

	'EmailFunctionName'			=> 'E-pasta funkcijas nosaukums:',
	'EmailFunctionNameInfo'		=> 'E-pasta funkcija, kas tiek izmantota, lai sūtītu e-pastus, izmantojot PHP.',
	'UseSmtpInfo'				=> 'Izvēlieties <code>SMTP</code>, ja vēlaties vai jums jāsūta e-pasts, izmantojot noteiktu serveri, nevis vietējo e-pasta funkciju.',

	'EnableEmail'				=> 'Ieslēgt e-pastus:',
	'EnableEmailInfo'			=> 'Ieslēdz e-pastu sūtīšanu.',

	'EmailIdentitySettings'		=> 'Vietnes e-pasta identitātes',
	'FromEmailName'				=> 'Sūtītāja nosaukums:',
	'FromEmailNameInfo'			=> 'Sūtītāja nosaukums, ko izmanto <code>From:</code> galvenē visiem e-pasta paziņojumiem, kas nosūtīti no vietnes.',
	'EmailSubjectPrefix'		=> 'Tēmas prefikss:',
	'EmailSubjectPrefixInfo'	=> 'Alternatīvs e-pasta tēmas prefikss, piemēram, <code>[Prefikss] Tēma</code>. Ja nav definēts, noklusējuma prefikss ir Vietnes nosaukums: %1.',

	'NoReplyEmail'				=> 'Atbildes negaides adrese:',
	'NoReplyEmailInfo'			=> 'Šī adrese, piemēram, <code>noreply@example.com</code>, parādīsies e-pasta <code>From:</code> adreses laukā visiem e-pasta paziņojumiem, kas nosūtīti no vietnes.',
	'AdminEmail'				=> 'Vietnes īpašnieka e-pasts:',
	'AdminEmailInfo'			=> 'Šī adrese tiek izmantota administratora vajadzībām, piemēram, jaunu lietotāju paziņojumam.',
	'AbuseEmail'				=> 'Ļaunprātības ziņojumu e-pasts:',
	'AbuseEmailInfo'			=> 'Adrese steidzamiem jautājumiem: reģistrācija ar ārēju e-pastu u.c. Tā var būt tā pati adrese, kas vietnes īpašnieka e-pasts.',

	'SendTestEmail'				=> 'Sūtīt testa e-pastu',
	'SendTestEmailInfo'			=> 'Tas nosūtīs testa e-pastu uz jūsu kontā definēto adresi.',
	'TestEmailSubject'			=> 'Jūsu wiki ir pareizi konfigurēts e-pastu sūtīšanai',
	'TestEmailBody'				=> 'Ja jūs saņēmāt šo e-pastu, jūsu wiki ir pareizi konfigurēts e-pastu sūtīšanai.',
	'TestEmailMessage'			=> 'Testa e-pasts ir nosūtīts.<br>Ja jūs to nesaņemat, lūdzu, pārbaudiet e-pasta konfigurācijas iestatījumus.',

	'SmtpSettings'				=> 'SMTP iestatījumi',
	'SmtpAutoTls'				=> 'Opportunistiskais TLS:',
	'SmtpAutoTlsInfo'			=> 'Automātiski ieslēdz šifrēšanu, ja redz, ka serveris piedāvā TLS šifrēšanu (pēc tam, kad esat izveidojis savienojumu ar serveri), pat ja jūs neesat iestatījis <code>SMTPSecure</code> savienojuma režīmu.',
	'SmtpConnectionMode'		=> 'SMTP savienojuma režīms:',
	'SmtpConnectionModeInfo'	=> 'Tiek izmantots tikai tad, ja nepieciešams lietotājvārds/parole. Ja neesat pārliecināts, kuru metodi izmantot, jautājiet savam pakalpojumu sniedzējam.',
	'SmtpPassword'				=> 'SMTP parole:',
	'SmtpPasswordInfo'			=> 'Ievadiet paroli tikai tad, ja jūsu SMTP serveris to prasa.<br><em><strong>Brīdinājums:</strong> Šī parole tiks glabāta datubāzē kā vienkārš teksts un būs redzama ikvienam, kas var piekļūt jūsu datubāzei vai skatīt šo konfigurācijas lapu.</em>',
	'SmtpPort'					=> 'SMTP servera ports:',
	'SmtpPortInfo'				=> 'Mainiet to tikai tad, ja zināt, ka jūsu SMTP serveris darbojas citā portā. <br>(noklusējums: <code>tls</code> 587 portā (vai iespējams 25) un <code>ssl</code> 465 portā).',
	'SmtpServer'				=> 'SMTP servera adrese:',
	'SmtpServerInfo'			=> 'Ņemiet vērā, ka jānorāda protokols, ko izmanto jūsu serveris. Ja izmantojat SSL, tam jābūt <code>ssl://mail.example.com</code>.',
	'SmtpUsername'				=> 'SMTP lietotājvārds:',
	'SmtpUsernameInfo'			=> 'Ievadiet lietotājvārdu tikai tad, ja jūsu SMTP serveris to prasa.',

	// Upload settings
	'UploadSettingsInfo'		=> 'Šeit varat konfigurēt pielikumu galvenos iestatījumus un saistītās īpašās kategorijas.',
	'UploadSettingsUpdated'		=> 'Augšupielādes iestatījumi atjaunināti',

	'FileUploadsSection'		=> 'Failu augšupielāde',
	'RegisteredUsers'			=> 'reģistrētie lietotāji',
	'RightToUpload'				=> 'Failu augšupielādes tiesības:',
	'RightToUploadInfo'			=> '<code>admins</code> nozīmē, ka failus var augšupielādēt tikai lietotāji, kas pieder administrators grupai. <code>1</code> nozīmē, ka augšupielāde ir atvērta reģistrētiem lietotājiem. <code>0</code> nozīmē, ka augšupielāde ir atspējota.',
	'UploadMaxFilesize'			=> 'Maksimālais faila izmērs:',
	'UploadMaxFilesizeInfo'		=> 'Maksimālais katra faila izmērs. Ja šī vērtība ir 0, maksimālo augšupielādējamo failu izmēru ierobežo tikai jūsu PHP konfigurācija.',
	'UploadQuota'				=> 'Kopējā pielikumu kvota:',
	'UploadQuotaInfo'			=> 'Kopējā pieejamā diska vieta pielikumiem visai wiki, kur <code>0</code> nozīmē bez ierobežojumiem. Izmantoti %1.',
	'UploadQuotaUser'			=> 'Glabāšanas kvota vienam lietotājam:',
	'UploadQuotaUserInfo'		=> 'Ierobežojums glabāšanas kvotai, ko var augšupielādēt viens lietotājs, kur <code>0</code> nozīmē bez ierobežojumiem.',

	'FileTypes'					=> 'Failu tipi',
	'UploadOnlyImages'			=> 'Atļaut augšupielādēt tikai attēlus:',
	'UploadOnlyImagesInfo'		=> 'Atļaut lapā augšupielādēt tikai attēlu failus.',
	'AllowedUploadExts'			=> 'Atļautie failu tipi:',
	'AllowedUploadExtsInfo'		=> 'Atļautie failu paplašinājumi augšupielādei, atdalīti ar komatēm (t. i. <code>png, ogg, mp4</code>); pretējā gadījumā ir atļauti visi failu paplašinājumi.<br>Jums vajadzētu ierobežot atļautos failu paplašinājumus līdz minimālajam vajadzīgajam, lai jūsu vietne darbotos pareizi.',
	'CheckMimetype'				=> 'Pārbaudīt MIME tipu:',
	'CheckMimetypeInfo'			=> 'Dažus pārlūkus var malināt, lai tie pieņemtu nepareizu mimetype augšupielādētiem failiem. Šī iespēja nodrošina, ka šādi faili, kas varētu to izraisīt, tiek noraidīti.',
	'SvgSanitizer'				=> 'SVG tīrītājs:',
	'SvgSanitizerInfo'			=> 'Šis ieslēdz SVG failu sanitizēšanu, lai novērstu SVG/XML ievainojamību augšupielādi.',
	'TranslitFileName'			=> 'Transliterēt failu nosaukumus:',
	'TranslitFileNameInfo'		=> 'Ja tas ir piemērojams un nav vajadzības izmantot Unicode rakstzīmes, ļoti ieteicams atļaut tikai burtus un ciparus failu nosaukumos.',
	'TranslitCaseFolding'		=> 'Pārvērst failu nosaukumus uz mazajiem burtiem:',
	'TranslitCaseFoldingInfo'	=> 'Šī iespēja ir efektīva tikai ar aktīvu transliterāciju.',

	'Thumbnails'				=> 'Miniatūras',
	'CreateThumbnail'			=> 'Izveidot miniatūru:',
	'CreateThumbnailInfo'		=> 'Izveidot miniatūru visās iespējamajās situācijās.',
	'ImageQuality'				=> 'Attēla kvalitātes profils:',
	'ImageQualityInfo'			=> 'Kvalitāte, skalējot miniatūru. Profili, kas izvēlas vērtības katram kodekām un dod līdzīgu perceptuālu rezultātu.',
	'MaxImageArea'				=> 'Maksimālais attēla laukums:',
	'MaxImageAreaInfo'			=> 'Maksimālais pikseļu skaits, kas var būt avota attēlam. Tas ierobežo atmiņas izmantošanu attēla mērogļa izvadīšanas daļā.<br><code>-1</code> nozīmē, ka attēla izmērs netiks pārbaudīts pirms mēģinājuma to skalot. <code>0</code> nozīmē, ka vērtība tiks noteikta automātiski.',
	'MaxThumbWidth'				=> 'Maksimālais miniatūras platums pikseļos:',
	'MaxThumbWidthInfo'			=> 'Ģenerētā miniatūra nebūs plašāka par šeit iestatīto platumu.',
	'MinThumbFilesize'			=> 'Minimālais miniatūras faila izmērs:',
	'MinThumbFilesizeInfo'		=> 'Nelielākiem attēliem miniatūru neveido.',
	'MaxImageWidth'				=> 'Attēla izmēra ierobežojums lapās:',
	'MaxImageWidthInfo'			=> 'Maksimālais platums, ko attēls var būt lapās, pretējā gadījumā tiek ģenerēta samazināta miniatūra.',

	// Deleted module
	'DeletedObjectsInfo'		=> "Noņemto lapu, versiju un failu saraksts.\n									Noņemiet vai atjaunoiet lapas, versijas vai failus no datubāzes, noklikšķinot uz saites <em>Noņemt</em>\n									vai <em>Atjaunot</em> attiecīgajā rindā. (Uzmanību, dzēšanas apstiprinājums netiek pieprasīts!)",

	// Filter module
	'FilterSettingsInfo'		=> 'Vārdi, kas jūsu wiki tiks automātiski cenzurēti.',
	'FilterSettingsUpdated'		=> 'Mēstuļu filtra iestatījumi atjaunināti',

	'WordCensoringSection'		=> 'Vārdu cenzēšana',
	'SPAMFilter'				=> 'Mēstuļu filtrs:',
	'SPAMFilterInfo'			=> 'Mēstuļu filtra ieslēgšana',
	'WordList'					=> 'Vārdu saraksts:',
	'WordListInfo'				=> 'Vārds vai frāze <code>fragment</code>, kas jāuzskata par aizliegtu (pa vienam rindā)',

	// Log module
	'LogFilterTip'				=> 'Filtrēt notikumus pēc kritērijiem:',
	'LogAdvancedFilter'			=> 'Papildu filtrs',
	'LogLevel'					=> 'Līmenis',
	'LogLevelFilters'	=> [
		'1'		=> 'ne mazāks par',
		'2'		=> 'ne lielāks par',
		'3'		=> 'vienāds ar',
	],
	'LogDate'					=> 'Datums',
	'LogEvent'					=> 'Notikums',
	'LogUsername'				=> 'Lietotājvārds',
	'LogLevels'	=> [
		'1'		=> 'kritisks',
		'2'		=> 'augstākais',
		'3'		=> 'augsts',
		'4'		=> 'vidējs',
		'5'		=> 'zems',
		'6'		=> 'zemākais',
		'7'		=> 'atkļūdošana',
	],

	'LogCollapse'        => 'sakļaut',
	'LogExpand'          => 'izvērst',
	'LogType'              => 'Tips',
	'LogSearch'            => 'Meklēt',
	'LogSearchPlaceholder' => 'meklēt ziņojumus...',
	'LogUserId'            => 'Lietotāja ID',
	'LogExactMatch'        => 'precīza atbilstība',
	'LogFrom'              => 'No',
	'LogTo'                => 'Līdz',
	'LogSupportKey'        => 'Atbalsta atslēga',
	'LogContext'           => 'Konteksts',
	'LogTarget'            => 'Mērķis',
	'LogUserAgent'         => 'Lietotāja aģents',
	'LogReferer'           => 'Referer',
	'LogTotal'             => 'Kopā',
	'LogFilteredBy'        => 'Filtrēts pēc',
	'LogClearFilter'       => 'Notīrīt filtru',
	'LogActions'           => 'Darbības',
	'LogDelete'            => 'Dzēst',
	'LogDeleteConfirm'     => 'Dzēst šo žurnāla ierakstu?',
	'LogDeleteSelected'    => 'Dzēst atlasītos',
	'LogBulkAction'        => '— masveida darbība —',
	'LogApply'             => 'Pielietot',
	'LogExportCSV'         => 'Eksportēt CSV',
	'LogExportJSON'        => 'Eksportēt JSON',
	'LogPurged'            => 'Žurnāla tabula iztukota.',
	'LogPurgedFiltered'     => 'Ar filtru izdzēsti %1 žurnāla ieraksti.',
	'LogDeleted'           => 'Žurnāla ieraksts dzēsts.',
	'LogDeletedBulk'        => 'Izdzēsti %1 žurnāla ieraksti.',
	'LogPurgeSection'      => 'Destruktīvas darbības',
	'LogPurgeWarning'      => 'Pašreizējam skatam atbilst %1 ieraksti. Lietojiet uzmanīgi.',
	'LogPurgeConfirm'      => 'Es saprotu, ka tas neatgriezeniski dzēsīs žurnāla ierakstus',
	'LogPurgeFiltered'     => 'Iztīrīt atbilstoši filtram',
	'LogPurgeFilteredConfirm' => 'Dzēst visus ierakstus, kas atbilst pašreizējam filtram? To nevar atsaukt.',
	'LogPurgeAll'          => 'Iztīrīt VISU žurnālu',
	'LogPurgeAllConfirm'   => 'Dzēst VISUS žurnāla ierakstus datubāzē? To nevar atsaukt.',
	'LogFindRelated'       => 'Atrast saistītos ierakstus',
	'LogNoMatch'           => 'Neviens žurnāla ieraksts neatbilst pašreizējam filtram.',

	'LogMarkAll'                => 'Atzīmēt visas rindas šajā lapā',
	'LogMarkNone'               => 'Noņemt atzīmes no visām rindām',
	'LogSelectRow'              => 'Atlasa rindu',

	// Massemail module
	'MassemailInfo'				=> 'Šeit varat nosūtīt ziņojumu pa e-pastu vai nu (1) visiem saviem lietotājiem, vai (2) visiem noteiktas grupas lietotājiem, kuri ir ieslēguši masveida e-pastu saņemšanu. E-pasts tiks nosūtīts norādītajai administratīvajai e-pasta adresei, un neredzēmā kopija (BCC) tiks nosūtīta visiem saņēmējiem. Noklusējuma iestatījums ir iekļaut ne vairāk par 20 saņēmējiem šāda e-pasta ziņojumā. Ja saņēmēju ir vairāk par 20, tiks nosūtīti papildu e-pasti. Ja sūtāt e-pastu lielai cilvēku grupai, pēc iesniegšanas lūdzu, esiet pacietīgi un nepārtrauciet lapu pārāk agri. Masveida e-pasta sūtīšana parasti aizņem ilgu laiku. Jūs saņemat paziņojumu, kad skripts ir pabeidzis darbu.',
	'LogMassemail'				=> 'Masveida e-pasta sūtīšana %1 grupai / lietotājam ',
	'MassemailSend'				=> 'Masveida e-pasta sūtīšana',

	'NoEmailMessage'			=> 'Jums jāievada ziņojums.',
	'NoEmailSubject'			=> 'Jums jānorāda sava ziņojuma tēma.',
	'NoEmailRecipient'			=> 'Jums jānorāda vismaz viens lietotājs vai lietotāju grupa.',

	'MassemailSection'			=> 'Masveida e-pasts',
	'MessageSubject'			=> 'Tēma:',
	'MessageSubjectInfo'		=> '',
	'YourMessage'				=> 'Jūsu ziņojums:',
	'YourMessageInfo'			=> 'Lūdzu, Ņemiet vērā, ka varat ievadīt tikai vienkāršu tekstu. Viss marķējums tiks noņemts pirms sūtīšanas.',

	'NoUser'					=> 'Nav lietotāja',
	'NoUserGroup'				=> 'Nav lietotāju grupas',

	'SendToGroup'				=> 'Sūtīt grupai:',
	'SendToUser'				=> 'Sūtīt lietotājam:',
	'SendToUserInfo'			=> 'Masveida e-pastus saņems tikai lietotāji, kuri ir atļaujuši administratoriem sūtīt viņiem informāciju pa e-pastu. Šī iespēja ir pieejama viņu lietotāja iestatījumos sadaļā Paziņojumi.',

	// System message module
	'SystemMessageInfo'			=> '',
	'SysMsgUpdated'				=> 'Sistēmas ziņojums atjaunināts',

	'SysMsgSection'				=> 'Sistēmas ziņojums',
	'SysMsg'					=> 'Sistēmas ziņojums:',
	'SysMsgInfo'				=> 'Jūsu teksts šeit',

	'SysMsgType'				=> 'Tips:',
	'SysMsgTypeInfo'			=> 'Ziņojuma tips (CSS).',
	'SysMsgAudience'			=> 'Auditorija:',
	'SysMsgAudienceInfo'		=> 'Auditorija, kurai tiek rādīts sistēmas ziņojums.',
	'EnableSysMsg'				=> 'Ieslēgt sistēmas ziņojumu:',
	'EnableSysMsgInfo'			=> 'Rādīt sistēmas ziņojumu.',

	// User approval module
	'ApproveNotExists'			=> 'Lūdzu, izvēlieties vismaz vienu lietotāju ar pogu Iestatīt.',

	'LogUserApproved'			=> 'Lietotājs ##%1## apstiprināts',
	'LogUserBlocked'			=> 'Lietotājs ##%1## bloķēts',
	'LogUserDeleted'			=> 'Lietotājs ##%1## noņemts no datubāzes',
	'LogUserCreated'			=> 'Izveidots jauns lietotājs ##%1##',
	'LogUserUpdated'			=> 'Atjaunināts lietotājs ##%1##',
	'LogUserPasswordReset'		=> 'Lietotāja ##%1## parole veiksmīgi atjaunināta',

	'UserApproveInfo'			=> 'Apstipriniet jaunus lietotājus, pirms tie var pieteikties vietnē.',
	'Approve'					=> 'Apstiprināt',
	'Deny'						=> 'Atteikt',
	'Pending'					=> 'Gaida',
	'Approved'					=> 'Apstiprināts',
	'Denied'					=> 'Atteikts',

	// DB Backup module
	'BackupStructure'			=> 'Struktūra',
	'BackupData'				=> 'Dati',
	'BackupFolder'				=> 'Mape',
	'BackupTable'				=> 'Tabula',
	'BackupCluster'				=> 'Klasteris:',
	'BackupFiles'				=> 'Faili',
	'BackupNote'				=> 'Piezīme:',
	'BackupSettings'			=> 'Norādiet vēlamo rezerves kopēšanas shēmu.<br>Saknes klasteris neietekmē vispārējo failu rezerves kopiju un kešatmiņas failu rezerves kopiju (ja izvēlēta, tie vienmēr tiek saglabāti pilnībā).<br><br><strong>Uzmanību</strong>: lai, norādot saknes klasteri, novērstu informācijas zudumu no datubāzes, šī rezerves kopijas tabulas netiks pārstrukturētas, tāpat kā dodot tikai tabulas struktūras rezerves kopiju bez datu saglabāšanas. Lai pilnībā pārvērstu tabulas uz rezerves kopijas formātu, jums jāveic <em> pilna datubāzes rezerves kopija (struktūra un dati), nenorādot klasteri</em>.',
	'BackupCompleted'			=> 'Rezerves kopēšana un arhivēšana pabeigta.<br>Rezerves kopijas paketes faili tika saglabāti apakškatalogā %1.<br>Lai to lejupielādētu, izmantojiet FTP (kopējot saglabājiet direktoriju struktūru un failu nosaukumus).<br> Lai atjaunotu rezerves kopiju vai noņemtu paketi, dodieties uz <a href="%2">Atjaunot datubāzi</a>.',
	'LogSavedBackup'			=> 'Saglabāta rezerves kopijas datubāze ##%1##',
	'Backup'					=> 'Rezerves kopija',
	'CantReadFile'				=> 'Nevar nolasīt failu %1.',

	// DB Restore module
	'RestoreInfo'				=> 'Jūs varat atjaunot jebkuru no atrastajām rezerves kopijas paketēm vai noņemt tās no servera.',
	'ConfirmDbRestore'			=> 'Vai Jūs vēlaties atjaunot rezerves kopiju %1?',
	'ConfirmDbRestoreInfo'		=> 'Lūdzu, uzgaidiet, tas var aizņemt kādu laiku.',
	'RestoreWrongVersion'		=> 'Nepareiza WackoWiki versija!',
	'DirectoryNotExecutable'	=> 'Katalogam %1 nav izpildes tiesību.',
	'BackupDelete'				=> 'Vai Jūs vēlaties noņemt rezerves kopiju %1?',
	'BackupDeleteInfo'			=> '',
	'RestoreOptions'			=> 'Papildu atjaunošanas iespējas:',
	'RestoreOptionsInfo'		=> '* Pirat <strong>klastera rezerves kopijas</strong> atjaunošanas mērķa tabulas netiek dzēstas (lai novērstu informācijas zudumu no klasteriem, kuriem nav izveidota rezerves kopija). Tādēļ atjaunošanas procesā parādīsies dublēti ieraksti. Normālā režīmā visi tie tiek aizstāti ar rezerves kopijas ierakstiem (izmantojot SQL <code>REPLACE</code>), bet, ja šī izvēles rūtiņa ir atzīmēta, visi dublikāti tiek izlaisti (ierakstu pašreizējās vērtības tiek saglabātas), un tabulā tiek pievienoti tikai ieraksti ar jauniem atslēgām (SQL <code>INSERT IGNORE</code>).<br><strong>Piezīme</strong>: atjaunojot pilnu vietnes rezerves kopiju, šai iespējai nav nozīmes.<br><br>** Ja rezerves kopija satur lietotāju failus (vispārējos un lapai piederīgos, kešatmiņas failus u.c.), normālā režīmā tie aizstāj esošos failus ar tādiem pašiem nosaukumiem un atjaunošanas laikā tiek novietoti tajā pašā direktorijā. Šī iespēja ļauj saglabāt pašreizējās failu kopijas un atjaunot no rezerves kopijas tikai jaunos failus (serverī trūkstošos).',
	'IgnoreDuplicatedKeysNr'	=> 'Ignorēt dublētās tabulas atslēgas (nereaizēt)',
	'IgnoreSameFiles'			=> 'Ignorēt identiskus failus (nepārrakstīt)',
	'NoBackupsAvailable'		=> 'Rezerves kopijas nav pieejamas.',
	'BackupEntireSite'			=> 'Visu vietni',
	'BackupRestored'			=> 'Rezerves kopija ir atjaunota, kopsavilkuma ziņojums ir pievienots zemāk. Lai dzēstu šo rezerves kopijas paketi, noklikšķiniet',
	'BackupRemoved'				=> 'Atlasītā rezerves kopija ir veiksmīgi noņemta.',
	'LogRemovedBackup'			=> 'Noņemta datubāzes rezerves kopija ##%1##',

	'DbEngineInvalid'			=> 'Nederīgs datubāzes dzinējs, sagaidīts %1',
	'RestoreStarted'			=> 'Atjaunošana sākta',
	'RestoreParameters'			=> 'Izmantotie parametri',
	'IgnoreDuplicatedKeys'		=> 'Ignorēt dublētās atslēgas',
	'IgnoreDuplicatedFiles'		=> 'Ignorēt dublētos failus',
	'SavedCluster'				=> 'Saglabātais klasteris',
	'DataProtection'			=> 'Datu aizsardzība - %1 izlaista',
	'AssumeDropTable'			=> 'Pieņemt %1',
	'RestoreSQLiteDatabase'		=> 'SQLite datubāzes atjaunošana',
	'SQLiteDatabaseRestored'	=> 'Datubāze veiksmīgi atjaunota no:',
	'RestoreTableStructure'		=> 'Tabulas struktūras atjaunošana',
	'RunSqlQueries'				=> 'Izpildīt SQL instrukcijas:',
	'CompletedSqlQueries'		=> 'Pabeigts. Apstrādātās instrukcijas:',
	'NoTableStructure'			=> 'Tabulu struktūra netika saglabāta - izlaist',
	'RestoreRecords'			=> 'Tabulu satura atjaunošana',
	'ProcessTablesDump'			=> 'Tikai lejupielādēt un apstrādāt tabulu izvietumus',
	'Instruction'				=> 'Instrukcija',
	'RestoredRecords'			=> 'ieraksti:',
	'RecordsRestoreDone'		=> 'Pabeigts. Kopējais ierakstu skaits:',
	'SkippedRecords'			=> 'Dati nav saglabāti - izlaist',
	'RestoringFiles'			=> 'Failu atjaunošana',
	'DecompressAndStore'		=> 'Katalogu satura izpakot un saglabāt',
	'HomonymicFiles'			=> 'nosaukumu dublējošie faili',
	'RestoreSkip'				=> 'izlaist',
	'RestoreReplace'			=> 'aizstāt',
	'RestoreFile'				=> 'Fails:',
	'RestoredFiles'				=> 'atjaunoti:',
	'SkippedFiles'				=> 'izlaisti:',
	'FileRestoreDone'			=> 'Pabeigts. Kopējais failu skaits:',
	'FilesAll'					=> 'visi:',
	'SkipFiles'					=> 'Faili netiek glabāti - izlaist',
	'RestoreDone'				=> 'ATJAUNOŠANA PABEIGTA',

	'BackupCreationDate'		=> 'Izveides datums',
	'BackupPackageContents'		=> 'Paketes saturs',
	'BackupRestore'				=> 'Atjaunot',
	'BackupRemove'				=> 'Noņemt',
	'RestoreYes'				=> 'Jā',
	'RestoreNo'					=> 'Nē',
	'LogDbRestored'				=> 'Datubāzes rezerves kopija ##%1## atjaunota.',

	'BackupArchived'			=> 'Rezerves kopija %1 arhivēta.',
	'BackupArchiveExists'		=> 'Rezerves kopijas arhīvs %1 jau pastāv.',
	'LogBackupArchived'			=> 'Rezerves kopija ##%1## arhivēta.',

	// User module
	'UsersInfo'					=> 'Šeit varat mainīt savu lietotāju informāciju un noteiktas konkrētas iespējas.',

	'UsersAdded'				=> 'Lietotājs pievienots',
	'UsersDeleteInfo'			=> 'Dzēst lietotāju:',
	'EditButton'				=> 'Rediģēt',
	'UsersAddNew'				=> 'Pievienot jaunu lietotāju',
	'UsersDelete'				=> 'Vai Jūs vēlaties noņemt lietotāju %1?',
	'UsersDeleted'				=> 'Lietotājs %1 tika dzēsts no datubāzes.',
	'UsersRename'				=> 'Pārsaukt lietotāju %1 uz',
	'UsersRenameInfo'			=> '* Piezīme: izmaiņas skars visas lapas, kas piešķirtas tam lietotājam.',
	'UsersUpdated'				=> 'Lietotājs veiksmīgi atjaunināts.',

	'UserIP'					=> 'IP',
	'UserSignuptime'			=> 'Reģistrācijas laiks',
	'UserActions'				=> 'Darbības',
	'NoMatchingUser'			=> 'Nav lietotāju, kas atbilst kritērijiem',

	'UserAccountNotify'			=> 'Paziņot lietotājam',
	'UserNotifySignup'			=> 'informēt lietotāju par jauno kontu',
	'UserVerifyEmail'			=> 'iestatīt e-pasta apstiprināšanas tokenu un pievienot e-pasta verifikācijas saiti',
	'UserReVerifyEmail'			=> 'Nosūtīt e-pasta apstiprināšanas tokenu atkārtoti',

	// Groups module
	'GroupsInfo'				=> 'No šī paneļa varat administrēt visas savas lietotāju grupas. Jūs varat dzēst, izveidot un rediģēt esošās grupas. Turklāt varat izvēlēties grupu vadītājus, pārslēgt atvērtas/slēptas/slēgtas grupas statusu un iestatīt grupas nosaukumu un aprakstu.',

	'LogMembersUpdated'			=> 'Atjaunināti lietotāju grupas dalībnieki',
	'LogMemberAdded'			=> 'Dalībnieks ##%1## pievienots grupai ##%2##',
	'LogMemberRemoved'			=> 'Dalībnieks ##%1## noņemts no grupas ##%2##',
	'LogGroupCreated'			=> 'Izveidota jauna grupa ##%1##',
	'LogGroupRenamed'			=> 'Grupa ##%1## pārsaukta uz ##%2##',
	'LogGroupRemoved'			=> 'Noņemta grupa ##%1##',

	'GroupsMembersFor'			=> 'Grupas dalībnieki',
	'GroupsDescription'			=> 'Apraksts',
	'GroupsModerator'			=> 'Moderators',
	'GroupsOpen'				=> 'Atvērta',
	'GroupsActive'				=> 'Aktīva',
	'GroupsTip'					=> 'Noklikšķiniet, lai rediģētu grupu',
	'GroupsUpdated'				=> 'Grupas atjauninātas',
	'GroupsAlreadyExists'		=> 'Šī grupa jau pastāv.',
	'GroupsAdded'				=> 'Grupa veiksmīgi pievienota.',
	'GroupsRenamed'				=> 'Grupa veiksmīgi pārsaukta.',
	'GroupsDeleted'				=> 'Grupa %1 un visas tai pievienotās lapas tika dzēstas no datubāzes.',
	'GroupsAdd'					=> 'Pievienot jaunu grupu',
	'GroupsRename'				=> 'Pārsaukt grupu %1 uz',
	'GroupsRenameInfo'			=> '* Piezīme: izmaiņas skars visas lapas, kas pievienotās šai grupai.',
	'GroupsDelete'				=> 'Vai tiešām vēlaties noņemt grupu %1?',
	'GroupsDeleteInfo'			=> '* Piezīme: izmaiņas skars visus dalībniekus, kas pievienotā šai grupai.',
	'GroupsIsSystem'			=> 'Grupa %1 pieder sistēmai un to nevar noņemt.',
	'GroupsStoreButton'			=> 'Saglabāt grupas',
	'GroupsEditInfo'			=> 'Lai rediģētu grupu sarakstu, izvēlieties radiovēlni.',

	'GroupAddMember'			=> 'Pievienot dalībnieku',
	'GroupRemoveMember'			=> 'Noņemt dalībnieku',
	'GroupAddNew'				=> 'Pievienot grupu',
	'GroupEdit'					=> 'Rediģēt grupu',
	'GroupDelete'				=> 'Noņemt grupu',

	'MembersAddNew'				=> 'Pievienot jaunu dalībnieku',
	'MembersAdded'				=> 'Jauns dalībnieks veiksmīgi pievienots grupai.',
	'MembersRemove'				=> 'Vai tiešām vēlaties noņemt dalībnieku %1?',
	'MembersRemoved'			=> 'Dalībnieks tika noņemts no grupas.',

	// Statistics module
	'DbStatSection'				=> 'Datubāzes statistika',
	'DbTable'					=> 'Tabula',
	'DbRecords'					=> 'Ieraksti',
	'DbSize'					=> 'Izmērs',
	'DbIndex'					=> 'Indekss',
	'DbTotal'					=> 'Kopā',

	'FileStatSection'			=> 'Failu sistēmas statistika',
	'FileFolder'				=> 'Mape',
	'FileFiles'					=> 'Fails',
	'FileSize'					=> 'Izmērs',
	'FileTotal'					=> 'Kopā',

	// Sysinfo module
	'SysInfo'					=> 'Versijas informācija:',
	'SysParameter'				=> 'Parametrs',
	'SysValues'					=> 'Vērtības',

	'WackoVersion'				=> 'WackoWiki',
	'LastWackoUpdate'			=> 'Pēdējais atjauninājums',
	'ServerOS'					=> 'OS',
	'ServerName'				=> 'Servera nosaukums',
	'WebServer'					=> 'Tīmekļa serveris',
	'HttpProtocol'				=> 'HTTP protokols',
	'DbVersion'					=> 'Datubāze',
	'SqlModesGlobal'			=> 'SQL režīmi globāli',
	'SqlModesSession'			=> 'SQL režīmi sesijā',
	'IcuVersion'				=> 'ICU',
	'PhpVersion'				=> 'PHP',
	'MemoryLimit'				=> 'Atmiņa',
	'UploadFilesizeMax'			=> 'Maksimālais augšupielādes faila izmērs',
	'PostMaxSize'				=> 'Maksimālais POST izmērs',
	'MaxExecutionTime'			=> 'Maksimālais izpildes laiks',
	'SessionPath'				=> 'Sesijas ceļš',
	'PhpDefaultCharset'			=> 'PHP noklusējuma rakstzīmju kopums',
	'GZipCompression'			=> 'GZip saspiešana',
	'PhpExtensions'				=> 'PHP paplašinājumi',
	'ApacheModules'				=> 'Apache moduļi',

	// DB repair module
	'DbRepairSection'			=> 'Datubāzes atjaunošana',
	'DbRepair'					=> 'Atjaunot datubāzi',
	'DbRepairInfo'				=> 'Šis skripts var automātiski meklēt un atjaunot dažas biežākās datubāzes problēmas. Atjaunošana var aizņemt kādu laiku, tādēļ lūdzu, esiet pacietīgi.',

	'DbOptimizeRepairSection'	=> 'Datubāzes atjaunošana un optimizēšana',
	'DbOptimizeRepair'			=> 'Atjaunot un optimizēt datubāzi',
	'DbOptimizeRepairInfo'		=> 'Šis skripts var arī mēģināt optimizēt datubāzi. Tas dažos gadījumos uzlabo veiktspēju. Datubāzes atjaunošana un optimizēšana var aizņemt ilgu laiku, un optimizēšanas laikā datubāze tiks bloķēta.',

	'TableOk'					=> 'Tabula %1 ir kārtīga.',
	'TableNotOk'				=> 'Tabula %1 nav kārtīga. Tā ziņo šādu kļūdu: %2. Šis skripts mēģinās atjaunot šo tabulu&hellip;',
	'TableRepaired'				=> 'Tabula %1 veiksmīgi atjaunota.',
	'TableRepairFailed'			=> 'Neizdevās atjaunot tabulu %1. <br>Kļūda: %2',
	'TableAlreadyOptimized'		=> 'Tabula %1 jau ir optimizēta.',
	'TableOptimized'			=> 'Tabula %1 veiksmīgi optimizēta.',
	'TableOptimizeFailed'		=> 'Neizdevās optimizēt tabulu %1. <br>Kļūda: %2',
	'TableNotRepaired'			=> 'Dažas datubāzes problēmas neizdevās atjaunot.',
	'RepairsComplete'			=> 'Atjaunošana pabeigta',

	// Inconsistencies module
	'InconsistenciesInfo'		=> 'Rādīt un novērst neatbilstības, dzēst kļainos ierakstus vai pievienot tos jaunam lietotājam / vērtībai.',
	'Inconsistencies'			=> 'Neatbilstības',
	'CheckDatabase'				=> 'Datubāze',
	'CheckDatabaseInfo'			=> 'Pārbauda ierakstu neatbilstības datubāzē.',
	'CheckFiles'				=> 'Fails',
	'CheckFilesInfo'			=> 'Pārbauda pamestos failus, failus, kuriem failu tabulā vairs nav atsauču.',
	'Records'					=> 'Ieraksti',
	'InconsistenciesNone'		=> 'Datu neatbilstības netika atrastas.',
	'InconsistenciesDone'		=> 'Datu neatbilstības novērstas.',
	'InconsistenciesRemoved'	=> 'Noņemtas neatbilstības',
	'Check'						=> 'Pārbaudīt',
	'Solve'						=> 'Atrisināt',

	// Bad Behaviour module
	'BbInfo'					=> 'Atklāj un bloķē nevēlamus piekļuves tīmekļa serverim, liedzot piekļuvi automātiskiem spambotiem.<br>Lai iegūtu vairāk informācijas, lūdzu, apmeklējiet %1 mājas lapu.',
	'BbEnable'					=> 'Ieslēgt Bad Behaviour:',
	'BbEnableInfo'				=> 'Visus pārējos iestatījumus var mainīt konfigurācijas mapē %1.',
	'BbStats'					=> 'Bad Behaviour pēdējo 7 dienu laikā ir bloķējis %1 piekļuves mēģinājumus.',

	'BbSummary'					=> 'Kopsavilkums',
	'BbLog'						=> 'Žurnāls',
	'BbSettings'				=> 'Iestatījumi',
	'BbWhitelist'				=> 'Atļautais saraksts',

	// --> Log
	'BbHits'					=> 'Trāpījumi',
	'BbRecordsFiltered'			=> 'Rāda %1 no %2 ierakstiem, kas filtrēti pēc',
	'BbStatus'					=> 'Statuss',
	'BbBlocked'					=> 'Bloķēts',
	'BbPermitted'				=> 'Atļauts',
	'BbIp'						=> 'IP',
	'BbGetPost'					=> 'GET/POST',
	'BbUri'						=> 'URI',
	'BbRecordsAll'				=> 'Rāda visus %1 ierakstus',
	'BbShow'					=> 'Rādīt',
	'BbIpDateStatus'			=> 'IP/Datums/Statuss',
	'BbHeaders'					=> 'Galvenes',
	'BbEntity'					=> 'Entītija',

	'BbSearchPlaceholder'        => 'Meklēt UA, URI, IP, resursdatoru, support_key, status…',
	'BbFilterAnyCategory'        => 'Jebkura kategorija',
	'BbFilterAnyMethod'          => 'Jebkura metode',
	'BbFilterAnyStatus'          => 'Jebkurš statuss',
	'BbFilterBlockedOnly'        => 'Tikai bloķētie',
	'BbFilterPermittedOnly'      => 'Tikai atļautie',
	'BbFilterApply'              => 'Pielietot',
	'BbFilterClear'              => 'Notīrīt filtrus',
	'BbChipSearch'               => 'Meklēšana',
	'BbChipCategory'             => 'Kategorija',
	'BbChipMethod'               => 'Metode',
	'BbChipStatus'               => 'Statuss',
	'BbChipRemove'               => 'Noņemt šo filtru',
	'BbFilterByCategory'         => 'Filtrēt pēc šīs kategorijas',
	'BbSearchBySupportKey'       => 'Meklēt pēc šīs atbalsta atslēgas',

	// === Check flag (operator-marked records, exempt from autodelete) ===
	'BbFilterAnyCheck'         => 'Jebkurš pārbaudes statuss',
	'BbFilterCheckedOnly'      => 'Tikai atzīmētie',
	'BbFilterUncheckedOnly'    => 'Tikai neatzīmētie',
	'BbChipCheck'              => 'Pārbaudes statuss',
	'BbChecked'                => 'atzīmēts',
	'BbUnchecked'              => 'neatzīmēts',
	'BbActionCheck'            => 'atzīmēt',
	'BbActionUncheck'          => 'noņemt atzīmējumu',
	'BbRowChecked'             => 'Žurnāla ieraksts atzīmēts kā pārbaudīts',
	'BbRowUnchecked'           => 'Žurnāla ieraksta atzīmējums noņemts',
	'BbRowCheckedHint'         => 'Šis ieraksts ir atzīmēts — izslēgts no automātiskās tīrīšanas',
	'BbRowUncheckedHint'       => 'Atzīmējiet šo ierakstu, lai to saglabātu automātiskās tīrīšanas laikā',
	'BbBulkCheckSelected'      => 'Atzīmēt',
	'BbBulkUncheckSelected'    => 'Noņemt atzīmējumu',
	'BbBulkChecked'            => '%1 ieraksti atzīmēti kā pārbaudīti',
	'BbBulkUnchecked'          => 'Noņemts atzīmējums no %1 ierakstiem',

	// --> Whitelist
	'BbOptionsSaved'			=> 'Iestatījumi saglabāti.',
	'BbWhitelistHint'			=> 'Nevēlama atļaušana var atklāt Jums spamu vai pārtraukt Bad Behaviour darbību pilnībā! NEDRĀKUJIET ATĻAUT, ja vaiet 100% PĀRLIECINĀTS, ka tas ir nepieciešams.',
	'BbIpAddress'				=> 'IP adrese',
	'BbIpAddressInfo'			=> 'IP adreses vai CIDR formāta adrešu diapazoni, kurus atļaut (pa vienam rindā)',
	'BbUrl'						=> 'URL',
	'BbUrlInfo'					=> 'URL fragmenti, kas sākas ar / pēc Jūsu tīmekļa vietnes resursdatora (pa vienam rindā)',
	'BbUserAgent'				=> 'User Agent',
	'BbUserAgentInfo'			=> 'Lietotāja aģenta virknes, kurus atļaut (pa vienam rindā)',

	// --> Settings
	'BbSettingsUpdated'			=> 'Bad Behaviour iestatījumi atjaunināti',
	'BbLogRequest'				=> 'HTTP pieprasījuma žurnālošana',
	'BbLogVerbose'				=> 'Detalizēts',
	'BbLogNormal'				=> 'Normāls (ieteicams)',
	'BbLogOff'					=> 'Nezurnālot (nav ieteicams)',
	'BbSecurity'				=> 'Drošība',
	'BbStrict'					=> 'Stingra pārbaude',
	'BbStrictInfo'				=> 'bloķē vairāk spama, bet var bloķēt arī dažus cilvēkus',
	'BbOffsiteForms'			=> 'Atļaut formu iesūtīšanas no citām tīmekļa vietnēm',
	'BbOffsiteFormsInfo'		=> 'nepieciešams OpenID lietošanai; palielina saņemto spama daudzumu',
	'BbHttpbl'					=> 'http:BL',
	'BbHttpblInfo'				=> 'Lai izmantotu Bad Behaviour http:BL funkcijas, Jums ir jābūt %1',
	'BbHttpblKey'				=> 'http:BL piekļuves atslēga',
	'BbHttpblThreat'			=> 'Minimālais draudu līmenis (ieteicams 25)',
	'BbHttpblMaxage'			=> 'Maksimālais datu vecums (ieteicams 30)',
	'BbReverseProxy'			=> 'Apgrieztais starpnieks / slodzes balansētājs',
	'BbReverseProxyInfo'		=> 'Ja izmantojat Bad Behaviour aiz apgrieztā starpnieka, slodzes balansētāja, HTTP paātrinātāja, satura kešatmiņas vai līdzīgas tehnoloģijas, ieslēdziet apgrieztā starpnieka opciju.<br>Ja starp Jūsu serveri un publisko internetu ir divu vai vairāku apgriezto starpnieku ķēde, Jums jānorāda <em>visu</em> Jūsu starpnieku serveru, slodzes balansētāju utml. IP adrešu diapazoni (CIDR formātā). Pretējā gadījumā Bad Behaviour var nespēt noteikt klienta īsto IP adresi.<br>Turklāt Jūsu apgriezto starpnieku serveriem HTTP galvenē jānorāda Interneta klienta IP adrese, no kuras saņemts pieprasījums. Ja nenorādāt galveni, tiks izmantota %1. Lielākā daļa starpnieku serveru jau atbalsta X-Forwarded-For, un tad Jums vienkārši jāpārliecināties, ka tas ir ieslēgts Jūsu starpnieku serveros. Cietotāk lietotie galvenes nosaukumi ietver %2 un %3.',
	'BbReverseProxyEnable'		=> 'Ieslēgt apgriezto starpnieku',
	'BbReverseProxyHeader'		=> 'Galvene, kas satur Interneta klientu IP adresi',
	'BbReverseProxyAddresses'	=> 'Jūsu starpnieku serveru IP adreses vai CIDR formāta adrešu diapazoni (pa vienam rindā)',

	'BbBehavioral'           => 'Uzvedības analīze',
	'BbEnableBehavioral'     => 'Ieslēgt uzvedības analīzi (ātruma anomālijas, mainīgs UA/IP)',
	'BbEnableBehavioralInfo' => 'Seko pieprasījumu struktūrai katrai sesijai. Droši atstāt ieslēgtu.',
	'BbEnableFingerprinting' => 'Ieslēgt TLS/HTTP/2 pirkstu nospiedumu noteikšanu (JA3, H2, galveņu secība)',
	'BbEnableFingerprintingInfo' => 'Blokē tikai zināmos sliktos pirkstu nospiedumus. Nepieciešams enable_fingerprinting=true. Var radīt nepareizus pozitīvus rezultātus vecākās pārlūkprogrammās un starpniekos.',
	'BbInspectJson'          => 'Pārbaudīt JSON pieprasījumu pārlūkus, lai atrastu uzbrukumus',
	'BbInspectJsonInfo'      => 'BRĪDĪNUMS: pārtrauc AJAX/JSON API (wiki marķējums, koda fragmenti var izraisīt nepareizus pozitīvus rezultātus). Atstāt izslēgtu.',
	'BbInspectMultipart'     => 'Pārbaudīt multipart/form-data pārlūkus, lai atrastu uzbrukumus',
	'BbInspectMultipartInfo' => 'BRĪDĪNUMS: pārtrauc failu augšupielādi. Atstāt izslēgtu.',

	'BbEnableClientHints'      => 'Ieslēgt Client Hints validāciju',
	'BbEnableClientHintsInfo'  => 'Validēt Sec-CH-UA galvenes salīdzinājumā ar User-Agent, lai noteiktu vilākto pārlūkprogrammu (Chrome 89+).',
	'BbEnableAgentic'          => 'Ieslēgt aģentiskās uzvedības noteikšanu',
	'BbEnableAgenticInfo'      => 'Noteikt AI aģentu raksturprocesus: domāšana un tad iegūšana, nelineāra pārvietošanās, precīza mērķu izvēle.',
	'BbStrictSearchEngines'    => 'Stingra meklētājprogrammu pārbaude',
	'BbStrictSearchEnginesInfo' => 'Pielietot stingrākas pārbaudes neverificētiem meklētājprogrammu botiem (Googlebot, Bingbot, …) pirms to atļaušanas.',
	'BbEnableDynamicIp'        => 'Ieslēgt dinamisko IP diapazonu iegūdi',
	'BbEnableDynamicIpInfo'    => 'Iegūt oficiālos IP diapazonus no Google, Bing, OpenAI, Anthropic, Apple utml. (kešatmiņa 24 h, novecojis rezerves variants 7 dienas).',

	'BbAiCrawlers'           => 'AI skrāpētāju vadība',
	'BbBlockUnverifiedAi'    => 'Bloķēt neverificētos AI skrāpētājus',
	'BbBlockUnverifiedAiInfo' => 'Bloķē AI skrāpētājus, kuri neiztur DNS/IP verifikāciju (viltoti boti).',
	'BbStrictAi'             => 'Stingrs AI režīms (bloķē arī verificētu, bet neatļautu AI)',
	'BbStrictAiInfo'         => 'Bloķē VISUS AI skrāpētājus, kas nav atļautajā sarakstā, pat ja tie ir verificēti.',
	'BbAllowedAiCrawlers'    => 'Atļautie AI skrāpētāju marķieri (pa vienam rindā)',
	'BbAllowedAiCrawlersInfo' => 'Marķieri: GPTBot, ClaudeBot, Google-Extended, PerplexityBot, Meta-ExternalAgent, Applebot-Extended, CCBot, ia_archiver',

	'BbDnsbl'                => 'DNSBL / http:BL',
	'BbDnsblEnabled'         => 'Ieslēgt DNSBL pārbaudes',
	'BbDnsblLists'           => 'DNSBL saraksti (pa vienam rindā)',
	'BbDnsblListsInfo'       => 'Noklusējums: zen.spamhaus.org, bl.spamcop.net',

	'BbRateLimits'           => 'Ātruma ierobežošana',
	'BbRateLimitEnabled'     => 'Ieslēgt ātruma ierobežošanu',
	'BbRateGlobalRequests'   => 'Globālie pieprasījumi loga intervālā',
	'BbRateGlobalWindow'     => 'Globālais logs (sekundes)',
	'BbRatePerMinuteRequests'=> 'Pieprasījumi minūtē',
	'BbRatePerMinuteWindow'  => 'Minūtes logs (sekundes)',
	'BbRatePostRequests'     => 'POST pieprasījumi loga intervālā',
	'BbRatePostWindow'       => 'POST logs (sekundes)',
	'BbRateLoginRequests'    => 'Pieteikšanās pieprasījumi loga intervālā',
	'BbRateLoginWindow'      => 'Pieteikšanās logs (sekundes)',

	'BbChallenge'            => 'Pārbaudes sistēma',
	'BbChallengeEnabled'     => 'Ieslēgt pārbaudes',
	'BbChallengeProvider'    => 'Pārbaudes nodrošinātājs',
	'BbChallengeSiteKey'     => 'Vietnes atslēga',
	'BbChallengeSecretKey'   => 'Slēptā atslēga',
	'BbRecaptchaMinScore'    => 'reCAPTCHA v3 minimālais rezultāts',

	'BbPerformance'          => 'Veiktspēja',
	'BbSkipExtensions'       => 'Izlaist paplašinājumus (pa vienam rindā)',
	'BbSkipPaths'            => 'Izlaist ceļu priedēkļus (pa vienam rindā)',

	'BbGeoip'                => 'GeoIP / ASN bloķēšana',
	'BbGeoipEnabled'         => 'Ieslēgt GeoIP meklēšanu',
	'BbGeoipDbPath'          => 'MaxMind DB ceļš',
	'BbBlockedCountries'     => 'Bloķētās valstis (ISO kodi, pa vienam rindā)',
	'BbBlockedAsns'          => 'Bloķētie ASN (pa vienam rindā)',

	'BbBlockPage'                  => 'Bloķēšanas lapa',
	'BbShowDetailedBlockPage'      => 'Rādīt detāļu bloķēšanas lapu',
	'BbShowDetailedBlockPageInfo'  => 'Bloķēšanas lapā rādīt iemeslu, pieprasījuma URI un tehnisko atbalsta atslēgu. Ieteicams ražošanas vidē.',
	'BbShowContactInfo'            => 'Bloķēšanas lapā rādīt kontaktinformāciju',
	'BbShowContactInfoInfo'        => 'Bloķēšanas lapā rādīt administratora e-pastu (darbojas tikai tad, ja ir ieslēgta detāļu bloķēšanas lapa).',
	'BbSettingsSaveFailed'         => 'Neizdevās saglabāt Bad Behaviour iestatījumus',

	// === Basic section ===
	'BbBasicSection'      => 'Pamata iestatījumi',
	'BbAdvancedSection'   => 'Papildu iestatījumi',
	'BbAdvancedHint'      => 'Lielākajai daļai administratoru šie iestatījumi nebūs jāmaina.',

	// === Basic knobs ===
	'BbPreset'            => 'Botu profils',
	'BbPresetInfo'        => 'Kurus botus atpazīt. "minimal" (noklusējums) ir ātrākais; "full" ir visaptverīkākais.',
	'BbStrictness'        => 'Bloķēšanas pieeja',
	'BbStrictnessInfo'    => 'tikai uzraudzība tikai žurnālē, bet neko nebloķē; normāls bloķē verificētos uzbrukētājus; stingrs bloķē agresīvi.',
	'BbLoggingMode'       => 'Žurnālošana',
	'BbLoggingModeInfo'   => 'Normāls (ieteicams), detalizēts (žurnālē katru pieprasījumu), izslēgts',
	'BbLogModeNormal'     => 'Normāls',
	'BbLogModeVerbose'    => 'Detalizēts',
	'BbLogModeOff'        => 'Izslēgts',
	'BbBehindProxy'       => 'Vietne atrodas aiz apgrieztā starpnieka vai CDN',
	'BbBehindProxyInfo'   => 'Ieslēdziet, ja vietne atrodas aiz Cloudflare, AWS, GCP, Fastly utml. Papildu sadaļā Jums jāpievieno starpnieku IP diapazoni — bez tiem nevar noteikt klientu īstās IP adreses.',

	// === Advanced section headers ===
	'BbAdvCore'           => 'Pamatdaļa',
	'BbAdvReverseProxy'   => 'Apgrieztais starpnieks',
	'BbAdvAiCrawlers'     => 'AI skrāpētāji',
	'BbAdvBotCategories'  => 'Botu kategorijas',
	'BbAdvDnsVerification'=> 'DNS verifikācija',
	'BbAdvRateLimits'     => 'Ātruma ierobežošana',
	'BbAdvHeadDetection'  => 'HEAD pieprasījumu noteikšana',
	'BbAdvAssetScraping'  => 'Resursu skrāpēšanas noteikšana',
	'BbAdvDynamicIp'      => 'Dinamiskie IP diapazoni',
	'BbAdvOnDemandRefresh'=> 'IP atjaunināšana pēc pieprasījuma',
	'BbAdvHttpbl'         => 'Project Honeypot http:BL',
	'BbAdvDnsbl'          => 'DNSBL',
	'BbAdvChallenge'      => 'Pārbaude / CAPTCHA',
	'BbAdvPerformance'    => 'Veiktspēja',
	'BbAdvGeoip'          => 'GeoIP / ASN bloķēšana',
	'BbAdvFingerprints'   => 'TLS / HTTP/2 pirkstu nospiedumi',
	'BbAdvCustomRules'    => 'Pielāgotie noteikumi',
	'BbAdvBlockPage'      => 'Bloķēšanas lapa',

	// === on_demand_ip_refresh cloud providers ===
	'BbCloudProviderAws'        => 'AWS',
	'BbCloudProviderCloudflare' => 'Cloudflare',
	'BbCloudProviderFastly'     => 'Fastly',
	'BbCloudProviderGcp'        => 'Google Cloud',
	'BbCloudProvidersInfo'      => 'Ierobežot atjaunināšanu pēc pieprasījuma tikai noteiktiem pakalpojumu sniedzējiem. Tukšs = visi četri.',

	// === Log retention ===
	'BbAdvLogRetention'              => 'Žurnāla glabāšana',
	'BbLogRetentionEnabled'          => 'Ieslēgt automātisko žurnāla tīrīšanu',
	'BbLogRetentionEnabledInfo'      => 'Periodiski dzēst žurnāla ierakstus, kas vecāki par glabāšanas logu. Ieteicams vietnēm bez cron piekļuves.',
	'BbLogRetentionMaxAgeDays'       => 'Glabāšanas logs (dienas)',
	'BbLogRetentionMaxAgeDaysInfo'   => 'Šo vecākie ieraksti tiek dzēsti. Noklusējums: 7. Biežās vērtības: 7, 14, 30, 90.',
	'BbLogRetentionMaxRows'          => 'Maksimālais ierakstu skaits (0 = bez ierobežojuma)',
	'BbLogRetentionMaxRowsInfo'      => 'Ja iestatīts, vecākie ieraksti tiek dzēsti ikreiz, kad tabula pārsniedz šo izmēru, neatkarībā no vecuma. Noderīgs intensīvas apmeklētības vietnēm.',
	'BbLogRetentionProbability'       => 'Varbūtības dalītājs (1 no N)',
	'BbLogRetentionProbabilityInfo'   => '1 no N pieprasījumiem pārbauda novecojuma vārtus. Lielāka vērtība = mazāka datubāzes slodze. Noklusējums: 1000.',
	'BbLogRetentionMinInterval'      => 'Minimālais intervals starp tīrīšanām (sekundes)',
	'BbLogRetentionMinIntervalInfo'  => 'Tīrīšanas biežuma apakšējā robeža. Noklusējums: 21600 (6 h).',
	'BbLogRetentionLockTtl'          => 'Tīrīšanas bloķēšanas TTL (sekundes)',
	'BbLogRetentionLockTtlInfo'      => 'Cik ilgi tiek turēts tīrīšanas mutex. Noklusējums: 600 (10 min).',

	// === misc new fields ===
	'BbDnsVerificationEnabled'  => 'Ieslēgt DNS verifikāciju',
	'BbDnsVerificationInfo'     => 'Pārbaudīt botu deklarācijas (piem., Googlebot), izmantojot atgriezenisko DNS meklēšanu. Atklādz vilākotus botus.',
	'BbDnsTimeoutMs'            => 'DNS meklēšanas taimouts (ms)',
	'BbDnsPositiveTtl'          => 'Pozitīvās kešatmiņas TTL (sekundes)',
	'BbDnsNegativeTtl'          => 'Negatīvās kešatmiņas TTL (sekundes)',
	'BbDnsRequireForward'       => 'Pieprasīt apstiprinājumu ar atgriezenisko meklēšanu (PTR + A ieraksta atbilstība)',
	'BbDnsRequireForwardInfo'   => 'Atklādz PTR vilāšanu, bet palielina aizturi un IPv6 nepareizu pozitīvu rezultātu risku.',

	'BbHeadRefererExemptPaths'  => 'HEAD izņēmuma ceļi (pa vienam rindā)',
	'BbHeadRefererExemptInfo'   => 'Ceļi, kur HEAD bez Referer ir likumīgs (piem., /api/, /wp-json/).',

	'BbAssetExtensionsLabel'    => 'Aizsargājamie resursu paplašinājumi (pa vienam rindā)',
	'BbAssetExtensionsInfo'     => 'Failu tipi, kas tiek novēroti, lai atrastu tiešu skrāpēšanu bez lapu ielādēšanas.',

	'BbOnDemandBotIds'          => 'Atjaunināmie botu ID (tukšs = visi)',
	'BbOnDemandBotIdsInfo'      => 'Ierobežot atjaunināšanu tikai noteiktiem botiem. Atstāt tukšu, lai atjauninātu visus reģistrētos botus.',
	'BbOnDemandProbability'     => 'Varbūtības dalītājs (1 no N)',
	'BbOnDemandMinAge'          => 'Minimālais kešatmiņas vecums (sekundes)',
	'BbOnDemandLockTtl'         => 'Bloķēšanas TTL (sekundes)',
	'BbOnDemandCacheTtl'        => 'Kešatmiņas TTL (sekundes)',
	'BbOnDemandFeedTimeout'     => 'Avotu iegūšanas taimouts (sekundes)',

	'BbDynamicIpTtl'            => 'Kešatmiņas TTL (sekundes)',
	'BbDynamicIpFeeds'          => 'Atjaunināmie avoti (pa vienam rindā)',

	// === Time-window selector / dashboards ===
	'BbLastSeen'             => 'Pēdējoreiz redzēts',
	'BbSeverity'             => 'Smaguma pakāpe',
	'BbStatusBreakdown'      => 'Sadalījums pēc statusa',
	'BbBotBreakdown'         => 'Sadalījums pēc botiem',
	'BbTopBlocked'           => 'Galvenās liegtās IP adreses',
	'BbGeoSummary'           => 'Ģeogrāfiskais kopsavilkums',
	'BbCountry'              => 'Valsts',
	'BbAsn'                  => 'ASN',
	'BbVerifiedPct'          => 'Verificēto %',
	'BbNoData'               => 'Nav datu izvēlētajā loga intervālā',
	'BbCategory'             => 'Kategorija',
	'BbResponseTime'         => 'Atbildes laiks',
	'BbDateCol'              => 'Laiks / IP / Statuss',
	'BbSelectRow'            => 'Izvēlēties rindu',

	// === Active-filter chips ===
	'BbChipSlow'             => 'Tikai lēnie',
	'BbChipDate'             => 'Datumu diapazons',
	'BbChipResolved'         => 'Atrisināti',
	'BbChipStatusCode' => 'Statusa kods',
	'BbChipIp'         => 'IP',
	'BbChipUa'         => 'UA',
	'BbChipUri'        => 'URI',
	'BbChipJa3'        => 'JA3',
	'BbChipAsn'        => 'ASN',
	'BbChipCountry'    => 'Valsts',

	// === Manage view additions ===
	'BbViewHeaders'          => 'Skatīt galvenes',
	'BbViewBody'             => 'Skatīt pārlūku',
	'BbViewContentLabel'     => 'Saturs',
	'BbViewModeFull'         => 'Pilns (vienmēr rādīts)',
	'BbViewModeTeaser'       => 'Īss (noklikšķiniet, lai izvērstu)',
	'BbViewModeHidden'       => 'Slēpts (rādīt pēc pieprasījuma)',
	'BbHide'                 => 'slēpt',
	'BbChars'                => 'rakstzīmes',

	// === Custom rules ===
	'BbCustomRules'                => 'Pielāgotie noteikumi',
	'BbCustomRulesLabel'           => 'Pielāgotie noteikumi (pa vienam JSON objektam rindā)',
	'BbCustomRulesInfo'            => 'Katra rinda ir JSON objekts ar atslēgām: type (ip|ua_regex|ua_contains|asn|country|header), value, action (allow|block|challenge|log) un id. Piemērs: {"type":"ua_regex","value":"/Googlebot/i","action":"log","id":"audit_googlebot"}',

	// === Body scan ===
	'BbBodyScanSkipFields'         => 'Pārlūka skenēšanā izlaistie lauki',
	'BbBodyScanSkipFieldsInfo'     => 'Pa vienam lauka nosaukumam rindā. Uzrādītie lauki tiek izlaisti pārlūka SQL/XSS pārbaudē.',

	// === Advanced filters ===
	'BbAdvancedFilters'     => 'Papildu filtri',
	'BbDateFrom'            => 'No',
	'BbDateTo'              => 'Līdz',
	'BbJa3'                 => 'JA3 hasis',
	'BbSlowOnly'            => 'Tikai lēnie pieprasījumi (>1 s)',

	// === Resolved workflow ===
	'BbResolvedActive'      => 'Tikai aktīvie',
	'BbResolvedOnly'        => 'Tikai atrisinātie',
	'BbResolvedAll'         => 'Aktīvie + atrisinātie',
	'BbResolved'            => 'atrisināts',
	'BbActionResolve'       => 'atrisināt',
	'BbActionUnresolve'     => 'atcelt atrisināšanu',
	'BbRowResolved'         => 'Žurnāla ieraksts atzīmēts kā atrisināts',
	'BbRowUnresolved'       => 'Žurnāla ieraksts atzīmēts kā neatrisināts',

	// === Bulk actions ===
	'BbBulkDeleteSelected'      => 'Dzēst atlasītos',
	'BbBulkWhitelistSelected'   => 'Atļaut IP adreses',
	'BbBulkResolveSelected'     => 'Atzīmēt kā atrisinātu',
	'BbBulkUnresolveSelected'   => 'Atzīmēt kā neatrisinātu',
	'BbBulkHint'                => 'Vispirms atzīmējiet rindas un pēc tam noklikšķiniet uz darbības.',
	'BbNoItemsSelected'         => 'Nav atlasītu ierakstu',
	'BbBulkDeleted'             => 'Dzēsti %1 žurnāla ieraksti',
	'BbBulkWhitelisted'         => '%1 IP adreses pievienotas atļautajam sarakstam',
	'BbBulkResolved'            => '%1 ieraksti atzīmēti kā atrisināti',
	'BbBulkUnresolved'          => '%1 ieraksti atzīmēti kā neatrisināti',
	'BbMarkAll'                 => 'Atzīmēt visas šīs lapas rindas',
	'BbMarkNone'                => 'Noņemt atzīmējumus no visām rindām',

	'BbBulkFailed'              => 'Neizdevās atjaunināt atlasītās rindas. Pārbaudiet datubāzi vai mēģiniet vēlreiz.',
	'BbBulkWhitelistedNone'     => 'Jaunas IP adreses netika pievienotas — visas atlasītās IP adreses jau bija atļautajā sarakstā.',

	// === Verified badge ===
	'BbVerified'             => 'verificēts',
	'BbUnverified'           => 'neverificēts',

	// === ResultCode enum mapping (BbStatus_<code>) ===
	'BbStatus_allowed'                    => 'Pieprasījums atļauts',
	'BbStatus_blocked.bot'                => 'Bloķēts zināmais bots',
	'BbStatus_blocked.ai_crawler'         => 'Bloķēts AI skrāpētājs',
	'BbStatus_blocked.seo_crawler'        => 'Bloķēts SEO skrāpētājs',
	'BbStatus_blocked.malicious_ua'       => 'Ļaunprātīgs User-Agent',
	'BbStatus_blocked.attack_pattern'     => 'Noteikts uzbrukuma datu bloks',
	'BbStatus_blocked.dnsbl'              => 'DNSBL atbilstība',
	'BbStatus_blocked.httpbl'             => 'http:BL atbilstība',
	'BbStatus_blocked.behavioral'         => 'Uzvedības anomālija',
	'BbStatus_blocked.fingerprint'        => 'Slikts pirkstu nospiedums',
	'BbStatus_blocked.rate_limit'         => 'Pārsniegts ātruma ierobežojums',
	'BbStatus_blocked.custom_rule'        => 'Pielāgoto noteikuma atbilstība',
	'BbStatus_blocked.geoip'              => 'GeoIP bloķēšana',
	'BbStatus_blocked.residential_proxy'  => 'Bloķēts mājas starpnieks',
	'BbStatus_challenge.required'         => 'Nepieciešama pārbaude',
	'BbStatus_challenge.failed'           => 'Pārbaude neizdevās',
	'BbStatus_error.internal'             => 'Iekšējā kļūda',
	'BbStatus_error.configuration'        => 'Konfigurācijas kļūda',

	// === Time-window tabs ===
	'BbWindow24h' => 'Pēdējās 24 stundas',
	'BbWindow7d'  => 'Pēdējās 7 dienas',
	'BbWindow30d' => 'Pēdējās 30 dienas',
	'BbWindowAll' => 'Visu laiku',

	// === Preset dropdown ===
	'BbPresetMinimal'        => 'Minimāls (noklusējums)',
	'BbPresetFull'           => 'Pilns',
	'BbPresetVerifiedOnly'   => 'Tikai verificētie',
	'BbPresetNoAi'           => 'Bez AI',
	'BbPresetNoSeo'          => 'Bez SEO',
	'BbPresetEuOnly'         => 'Tikai ES',
	'BbPresetHumanOnly'      => 'Tikai cilvēki',
	'BbPresetCustom'         => 'Pielāgots',

	// === Strictness dropdown ===
	'BbStrictnessMonitorOnly' => 'Tikai uzraudzība',
	'BbStrictnessNormal'      => 'Normāls',
	'BbStrictnessStrict'      => 'Stingrs',

	// === Challenge provider dropdown ===
	'BbChallengeProviderBuiltin'   => 'Iebūvētais (PoW)',
	'BbChallengeProviderHcaptcha'  => 'hCaptcha',
	'BbChallengeProviderRecaptcha' => 'reCAPTCHA v3',
	'BbChallengeProviderTurnstile' => 'Cloudflare Turnstile',

	// === Head Request Detection (newly translated form labels) ===
	'BbEnableHeadRequest'        => 'Ieslēgt HEAD pieprasījumu noteikšanu',
	'BbHeadRequireReferer'       => 'Pieprasīt Referer galveni HEAD pieprasījumiem',
	'BbHeadFloodThreshold'       => 'Plūduma slieksnis (sesijai)',
	'BbHeadProbeThreshold'       => 'Sondēšanas slieksnis (uz IP / 5 min)',

	// === Asset Scraping (newly translated form labels) ===
	'BbEnableAssetScraping'        => 'Ieslēgt resursu skrāpēšanas noteikšanu',
	'BbAssetNoRefererThreshold'    => 'Bez referera slieksnis (uz IP / stunda)',
	'BbAssetOnlySessionThreshold'  => 'Tikai resursu sesijas slieksnis',
	'BbAssetPatternThreshold'      => 'Secīgas struktūras slieksnis (uz IP / 5 min)',

	// === Dynamic IP Ranges ===
	'BbEnableDynamicIpRanges' => 'Ieslēgt dinamiskos IP diapazonus',

	// === On-demand IP Refresh ===
	'BbEnableOnDemandRefresh'    => 'Ieslēgt atjaunināšanu pēc pieprasījuma',
	'BbOnDemandRefreshInfo'      => 'Atjaunināt IP diapazonu kešatmiņu pieprasījumu laikā. Izmantojiet, ja nav cron piekļuves.',
	'BbOnDemandBotIdsPlaceholder' => 'googlebot, gptbot, claude…',

	// === Fingerprint field labels ===
	'BbFpBadJa3'          => 'Slikts JA3',
	'BbFpBadH2'           => 'Slikts H2',
	'BbFpBotHeaderOrders' => 'Botu galveņu secības',
	'BbFpExpectedJa3'     => 'Piemērotais JA3',

	// === Bot category list titles + hint ===
	'BbListBlocked'   => 'Bloķēts',
	'BbListChallenge' => 'Pārbaude (CAPTCHA)',
	'BbListLogOnly'   => 'Tikai žurnāls (bez ieviešanas)',
	'BbListAllowed'   => 'Neapstrīdāti atļauti',
	'BbListHint'      => 'Šajā sarakstā iekļautajām kategorijām darbība tiek piemērota neatkarībā no kategorijas noklusējuma.',

	// === Bot category dropdown labels (manage filter) ===
	'BbCatSearchEngine'    => 'Meklētājprogramma',
	'BbCatAiCrawler'       => 'AI skrāpētājs',
	'BbCatSocialCrawler'   => 'Sociālo tīklu skrāpētājs',
	'BbCatSeoCrawler'      => 'SEO skrāpētājs',
	'BbCatArchiveCrawler'  => 'Arhīva skrāpētājs',
	'BbCatMonitoring'      => 'Uzraudzība',
	'BbCatFeedReader'      => 'Barotņu lasītājs',
	'BbCatShoppingCrawler' => 'Iepirkumu skrāpētājs',
	'BbCatCloudInfra'      => 'Mākoņa infrastruktūra',
	'BbCatSecurityScanner' => 'Drošības skeneris',
	'BbCatResidentialProxy'=> 'Mājas starpnieks',
	'BbCatMalicious'       => 'Ļaunprātīgs',
	'BbCatUnknown'         => 'Nezināms',

	// === Placeholders ===
	'BbJa3Placeholder' => '32 rakstzīmju hasis',

	// === Summary severity group labels ===
	'BbSevAttackPatterns' => 'Uzbrukumu struktūras',
	'BbSevChallenges'     => 'Izdotās pārbaudes',
	'BbSevPermitted'      => 'Atļauti',
	'BbSevErrors'         => 'Kļūdas',

	// === Summary table column (was used but missing from set) ===
	'BbCategories' => 'Kategorijas',

	'BbResultBreakdown'    => 'Rezultātu sadalījums',
	'BbBreakdownBlocked'   => 'Bloķēti',
	'BbBreakdownMonitored' => 'Uzraudzīti',
	'BbBreakdownAllowed'   => 'Atļauti',
	'BbViewAllInLog'       => 'Skatīt visu žurnālā',
	'BbAllowedHintVerbose' => 'Atļautā datplūsma tiek žurnālēta tikai tad, ja ir ieslēgta detalizētā žurnālošana. Iestatījumos pārslēdziet logging_mode=verbose, lai redzētu, kas tiek caurlaists.',


// Mail queue operational messages
	'tool_mailqueue' => [
		'name' => 'Pasta rinda',
		'title' => 'Pasta rindas stāvoklis',
	],
	'MailQueueCliHint' => 'Palaidiet %1 ar cron vai systemd, lai apstrādātu rindu. Pirms atgriešanās pie sinhronās piegādes atspējojiet jaunu ziņojumu ievietošanu rindā un nosūtiet uzkrātos ziņojumus.',
	'MailQueueAsync' => 'Asinhronā piegāde:',
	'MailQueueOldest' => 'Vecākais gaidošais ziņojums (UTC):',
	'MailQueueWorkers' => 'Darba procesi',
	'MailQueueNoWorkers' => 'Neviens darba process vēl nav ziņojis par izpildi. Rindas dziļums viens pats nepierāda, ka piegāde darbojas pareizi.',
	'MailQueueWorker' => 'Darba process',
	'MailQueueStopped' => 'Apturēts (UTC)',
	'MailQueueLastResult' => 'Pēdējais rezultāts',
	'MailQueueRecent' => 'Jaunākie ziņojumi',
	'MailQueueEmpty' => 'Rinda ir tukša.',
	'MailQueueAttempts' => 'Mēģinājumi',
	'MailQueueErrorClass' => 'Kļūdas klase',
	'MailQueueRetryNow' => 'Ievietot rindā atkārtoti',
	'MailQueueRetryDone' => 'Ziņojums tika atkārtoti ievietots rindā. No administrēšanas paneļa netika nosūtīts neviens e-pasts.',
	'MailQueueDeleteDone' => 'Gala stāvoklī esošā ziņojuma metadati tika izdzēsti.',
	'MailQueueActionFailed' => 'Rindas darbība neizdevās, jo ziņojuma stāvoklis mainījās vai darbība nav atļauta.',
	'MailQueueEnable' => 'Ievietot izejošo pastu rindā:',
	'MailQueueEnableInfo' => 'Saglabājiet izejošo pastu CLI darba procesam, nevis sūtiet to apmeklētāja pieprasījuma laikā. Pirms šīs opcijas ieslēgšanas palaidiet darba procesu.',
	'TestEmailQueued' => 'Testa e-pasts ir ievietots rindā.<br>Lai to piegādātu, palaidiet pasta rindas darba procesu.',
	'MassemailQueued' => 'Masveida e-pasts ievietots rindā',
	'MailQueueDigestInterval' => 'Sekotāju apkopojuma intervāls sekundēs (0 = tūlītēja piegāde):',
];
