<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$ap_translation = [

	'CategoryArray'		=> [
		'basics'		=> 'Oinarrizko funtzioak',
		'preferences'	=> 'Hobespenak',
		'content'		=> 'Edukiak',
		'users'			=> 'Erabiltzaileak',
		'maintenance'	=> 'Mantentzea',
		'messages'		=> 'Mezuak',
		'extension'		=> 'Hedapena',
		'database'		=> 'Datu-basea',
	],

	// Admin panel
	'AdminPanel'				=> 'Administrazio Kontrol Panelera',
	'RecoveryMode'				=> 'Berreskuratze modua',
	'Authorization'				=> 'Baimenkizuna',
	'AuthorizationTip'			=> 'Zuek, sartu administratiboaren pasahitza (ziurtatu zuek cookie-ak baiesten dituztela zure nabatzailearen arrailera).',
	'NoRecoveryPassword'		=> 'Administratiboaren pasahitza ez dago zehaztuta!',
	'NoRecoveryPasswordTip'		=> 'Oharra: Administratiboaren pasahitzik ez izateak segurtasuna mehatxatzen du! Idatzi zure pasahitzaren hash-a konfigurazio fitxategian eta exekutatu program berriro.',

	'ApDevNologinBlocked'		=> 'Sartzea blokeatuta: AP_DEV_NOLOGIN gaituta dago admin.php fitxategian, baina eskaera ez da localhost-etik etorri (127.0.0.1, ::1, edo localhost). Hau garapen bakarrikakoa da eta produkzioan desaktibatu behar da. Ezarri <code>AP_DEV_NOLOGIN = 0</code> admin.php fitxategian sarera berrezurtatzeko.',
	'ApDevNologinBlockedLog'	=> '!!! SEGURTASUNA: %1 gaituta dago, baina admin.php fitxategia localhost-ez besteko helbide batetik (%2) atzitutu da. Administrazio panelera sartzea blokeatu da.',

	'ErrorLoadingModule'		=> 'Errorea administratiboaren %1 modulua kargatzean: ez dago existitzen.',

	'ApHomePage'				=> 'Hasierako orrialdea',
	'ApHomePageTip'				=> 'Irekitako hasierako orrialdea, zuek sistema-administraziotik irteten gabe.',
	'ApLogOut'					=> 'Saioa itxi',
	'ApLogOutTip'				=> 'Irten sistema-administraziotik',

	'TimeLeft'					=> 'Geratzen den denbora:  %1 minutu',
	'TimeLeftInfinity'			=> 'Geratzen den denbora:  %1 (garatzaile modua)',
	'ApVersion'					=> 'bertsioa',

	'SiteOpen'					=> 'Ireki',
	'SiteOpened'				=> 'gunea irekita',
	'SiteOpenedTip'				=> 'Gunea irekita dago',
	'SiteClose'					=> 'Itxi',
	'SiteClosed'				=> 'gunea itxita',
	'SiteClosedTip'				=> 'Gunea itxita dago',

	'System'					=> 'Sistema',

	// Generic
	'Cancel'					=> 'Utzi',
	'Add'						=> 'Gehitu',
	'Edit'						=> 'Editatu',
	'Remove'					=> 'Kendu',
	'Enabled'					=> 'Gaituta',
	'Disabled'					=> 'Desgaituta',
	'None'						=> 'bat ere ez',
	'Mandatory'					=> 'Nahitaezkoa',
	'Admin'						=> 'Admin',
	'Min'						=> 'Min',
	'Max'						=> 'Max',

	'MiscellaneousSection'		=> 'Beste batzuk',
	'MainSection'				=> 'Aukera orokorrak',

	'DirNotWritable'			=> '%1 direktorioa ez da idatzeko gai.',
	'FileNotWritable'			=> '%1 fitxategia ez da idatzeko gai.',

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
		'name'		=> 'Oinarrizkoa',
		'title'		=> 'Oinarrizko ezarpenak',
	],

	// Config Appearance module
	'config_appearance'		=> [
		'name'		=> 'Itxura',
		'title'		=> 'Itxuraren ezarpenak',
	],

	// Config Email module
	'config_email'		=> [
		'name'		=> 'Emaila',
		'title'		=> 'Emailaren ezarpenak',
	],

	// Config Syndication module
	'config_syndication'		=> [
		'name'		=> 'Sindikazioa',
		'title'		=> 'Sindikazioaren ezarpenak',
	],

	// Config Filter module
	'config_filter'		=> [
		'name'		=> 'Iragazkia',
		'title'		=> 'Iragazkiaren ezarpenak',
	],

	// Config Formatter module
	'config_formatter'		=> [
		'name'		=> 'Formatzailea',
		'title'		=> 'Formatuaren aukerak',
	],

	// Config Notifications module
	'config_notifications'		=> [
		'name'		=> 'Jakinarazpenak',
		'title'		=> 'Jakinarazpenen ezarpenak',
	],

	// Config Pages module
	'config_pages'		=> [
		'name'		=> 'Orrialdeak',
		'title'		=> 'Orrialdeak eta guneko parametroak',
	],

	// Config Permissions module
	'config_permissions'		=> [
		'name'		=> 'Baimenak',
		'title'		=> 'Baimenen ezarpenak',
	],

	// Config Security module
	'config_security'		=> [
		'name'		=> 'Segurtasuna',
		'title'		=> 'Segurtasun azpisistemaren ezarpenak',
	],

	// Config System module
	'config_system'		=> [
		'name'		=> 'Sistema',
		'title'		=> 'Sistemaaren aukerak',
	],

	// Config Upload module
	'config_upload'		=> [
		'name'		=> 'Igo',
		'title'		=> 'Eranskinen ezarpenak',
	],

	// Deleted module
	'content_deleted'		=> [
		'name'		=> 'Ezabatuta',
		'title'		=> 'Berriki ezabatutako edukiak',
	],

	// Menu module
	'content_menu'		=> [
		'name'		=> 'Menua',
		'title'		=> 'Gehitu, editatu edo kendu menuko elementu lehenetsiak',
	],

	// DB Backup module
	'db_backup'		=> [
		'name'		=> 'Babeskopia',
		'title'		=> 'Datuen babeskopia egitea',
	],

	// DB Repair module
	'db_repair'		=> [
		'name'		=> 'Konpontzea',
		'title'		=> 'Konpondu eta optimizatu datu-basea',
	],

	// DB Restore module
	'db_restore'		=> [
		'name'		=> 'Berrezurtzea',
		'title'		=> 'Babeskopiaren datuak berrezurtzea',
	],

	// Dashboard module
	'main'		=> [
		'name'		=> 'Menu nagusia',
		'title'		=> 'WackoWiki Administrazioa',
	],

	// Inconsistencies module
	'maint_inconsistencies'		=> [
		'name'		=> 'Inkonsistentziak',
		'title'		=> 'Datuen inkonsistentziak konpontzea',
	],

	// Data Synchronization module
	'maint_resync'		=> [
		'name'		=> 'Datuen sinkronizazioa',
		'title'		=> 'Datuak sinkronizatzea',
	],

	// Mass email module
	'massemail'		=> [
		'name'		=> 'E-mail masivoa',
		'title'		=> 'E-mail masivoa',
	],

	// System message module
	'messages'		=> [
		'name'		=> 'Sistema mezua',
		'title'		=> 'Sistema mezuak',
	],

	// System Info module
	'system_info'		=> [
		'name'		=> 'Sistema informazioa',
		'title'		=> 'Sistema informazioa',
	],

	// System log module
	'system_log'		=> [
		'name'		=> 'Sistema erregistroa',
		'title'		=> 'Sistema gertaeren erregistroa',
	],

	// Statistics module
	'system_statistics'		=> [
		'name'		=> 'Estatistikak',
		'title'		=> 'Erakutsi estatistikak',
	],

	// Bad Behaviour module
	'tool_badbehaviour'		=> [
		'name'		=> 'Bad Behaviour',
		'title'		=> 'Bad Behaviour',
	],

	// Registration Approval module
	'user_approve'		=> [
		'name'		=> 'Onartu',
		'title'		=> 'Erabiltzaileen erregistroaren onespena',
	],

	// Groups module
	'user_groups'		=> [
		'name'		=> 'Taldeak',
		'title'		=> 'Taldeen kudeaketa',
	],

	// User module
	'user_users'		=> [
		'name'		=> 'Erabiltzaileak',
		'title'		=> 'Erabiltzaileen kudeaketa',
	],

	// Main module
	'MainNote'					=> 'Oharra: Gomendagarria da gunera sarbidea denbora batez blokeatzea administratiboaren mantentze lanarengat.',

	'PurgeSessions'				=> 'Garbitu',
	'PurgeSessionsTip'			=> 'Garbitu saio guztiak',
	'PurgeSessionsConfirm'		=> 'Zuek, ziurtatuta al zuek saio guztiak garbitu nahi dituzte? Honek erabiltzaile guztiak saioan utziko ditu.',
	'PurgeSessionsExplain'		=> 'Garbitu saio guztiak. Honek erabiltzaile guztiak saioan utziko ditu auth_token taula hutsik eginez.',
	'PurgeSessionsDone'			=> 'Saioak behar bezala garbitu dira.',

	// Basic settings
	'BasicSettingsInfo'			=> '',
	'BasicSettingsUpdated'		=> 'Oinarrizko ezarpenak eguneratu dira',
	'LogBasicSettingsUpdated'	=> 'Oinarrizko ezarpenak eguneratu dira',

	'SiteName'					=> 'Guneko izena:',
	'SiteNameInfo'				=> 'Gune honen izena. Nabatzailearen izenburuan, gaiaren goiburuetan, e-mail jakinarazpenetan, eta abarren agertzen da.',
	'SiteDesc'					=> 'Guneko deskribapena:',
	'SiteDescInfo'				=> 'Orrialdeen goiburuan agertzen den guneko izenburuaren osagarria. Hituz gutxitan, gune hau zer buruz duen azaltzen du.',
	'AdminName'					=> 'Guneko administratiboa:',
	'AdminNameInfo'				=> 'Gunearen sostapen orokorrarekin erresponsablea den pertsonaren erabiltzaile izena. Izen hau ez da erabiltzen sarbide eskubideak zehazteko, baina guneko administratibo nagusiarekin bat etorriko litzateke.',

	'LanguageSection'			=> 'Hizkuntza',
	'DefaultLanguage'			=> 'Lehenetsitako hizkuntza:',
	'DefaultLanguageInfo'		=> 'Erregistratu gabeko bisitari erakusten zaien mezuen hizkuntza eta lokalaizazio ezarpenak zehazten ditu.',
	'MultiLanguage'				=> 'Hizkuntza anitzeko laguntza:',
	'MultiLanguageInfo'			=> 'Gaitu hizkuntza orrialde bakoitzean hautatzeko gaitasuna.',
	'AllowedLanguages'			=> 'Baimendutako hizkuntzak:',
	'AllowedLanguagesInfo'		=> 'Gomendagarria da erabiliko duzun hizkuntzen multzoa bakarrik hautatzea, bestela hizkuntza guztiak hautatu egiten dira.',

	'CommentSection'			=> 'Iruzkinak',
	'AllowComments'				=> 'Baimendu iruzkinak:',
	'AllowCommentsInfo'			=> 'Gaitu iruzkinak bisitariei edo erregistratutako erabiltzaileei bakarrik, edo desgaitu gune osoan.',
	'SortingComments'			=> 'Iruzkinen hurruntzea:',
	'SortingCommentsInfo'		=> 'Aldatzen du orrialdeko iruzkinen aurkeztapenaren hurruntza, berrien edo zaharren iruzkina goian jartzen dela.',
	'CommentsOffset'			=> 'Iruzkinen orrialdea:',
	'CommentsOffsetInfo'		=> 'Lehenetsizki erakusteko iruzkinen orrialdea',

	'ToolbarSection'			=> 'TxToolbar',
	'CommentsPanel'				=> 'Iruzkinen panelera:',
	'CommentsPanelInfo'			=> 'Iruzkinen erakusketa lehenetsia orrialdearen behealdean.',
	'FilePanel'					=> 'Fitxategien panelera:',
	'FilePanelInfo'				=> 'Eranskinen erakusketa lehenetsia orrialdearen behealdean.',
	'TagsPanel'					=> 'Etiketen panelera:',
	'TagsPanelInfo'				=> 'Etiketen panelaren erakusketa lehenetsia orrialdearen behealdean.',

	'NavigationSection'			=> 'Nabigazioa',
	'ShowPermalink'				=> 'Erakutsi estu lotura:',
	'ShowPermalinkInfo'			=> 'Orrialdearen uneko bertsiorako estu loturaren erakusketa lehenetsia.',
	'TocPanel'					=> 'Eduki-zerrenda panelera:',
	'TocPanelInfo'				=> 'Orrialde baten eduki-zerrenda panelaren erakusketa lehenetsia (templateek laguntza behar dezakete).',
	'SectionsPanel'				=> 'Atal panelera:',
	'SectionsPanelInfo'			=> 'Lehenetsizki, ondoan dauden orrialdeen panelera erakusten du (templateek laguntza behar dute).',
	'DisplayingSections'		=> 'Atalak erakustea:',
	'DisplayingSectionsInfo'	=> 'Aurreko aukerak ezarritakoan, orrialdearen azpiorrialdeak bakarrik (<em>behean</em>), ondokoak bakarrik (<em>goian</em>), biak edo beste batzuk (<em>zuhaitza</em>) erakusteko.',
	'MenuItems'					=> 'Menu elementuak:',
	'MenuItemsInfo'				=> 'Erakutsitako menu elementuen kopuru lehenetsia (templateek laguntza behar dezakete).',

	'HandlerSection'			=> 'Kudeatzaileak',
	'HideRevisions'				=> 'Ezkutatu berrikuspenak:',
	'HideRevisionsInfo'			=> 'Orrialdearen berrikuspenen erakusketa lehenetsia.',
	'AttachmentHandler'			=> 'Gaitu eranskinen kudeatzailea:',
	'AttachmentHandlerInfo'		=> 'Eranskinen kudeatzailearen erakusketa ahalbidetzen du.',
	'SourceHandler'				=> 'Gaitu iturburuaren kudeatzailea:',
	'SourceHandlerInfo'			=> 'Iturburuaren kudeatzailearen erakusketa ahalbidetzen du.',
	'ExportHandler'				=> 'Gaitu XML esportatzailearen kudeatzailea:',
	'ExportHandlerInfo'			=> 'XML esportatzailearen kudeatzailearen erakusketa ahalbidetzen du.',

	'DiffModeSection'			=> 'Diferentziaren moduak',
	'DefaultDiffModeSetting'	=> 'Lehenetsitako diferentziaren modua:',
	'DefaultDiffModeSettingInfo'=> 'Aurretik hautatutako diferentziaren modua.',
	'AllowedDiffMode'			=> 'Baimendutako diferentziaren moduak:',
	'AllowedDiffModeInfo'		=> 'Gomendagarria da erabiliko duzun diferentziaren moduen multzoa bakarrik hautatzea, bestela modu guztiak hautatu egiten dira.',
	'NotifyDiffMode'			=> 'Jakinarazteko diferentziaren modua:',
	'NotifyDiffModeInfo'		=> 'E-mailaren gorputzean jakinarazpenetarako erabiltzen den diferentziaren modua.',

	'EditingSection'			=> 'Editatzea',
	'EditSummary'				=> 'Editatzearen laburpena:',
	'EditSummaryInfo'			=> 'Aldaketaren laburpena erakusten du editatzeko moduan.',
	'MinorEdit'					=> 'Aldaketa txikia:',
	'MinorEditInfo'				=> 'Aldaketa txikiaren aukera gaitzen du editatzeko moduan.',
	'SectionEdit'				=> 'Atalaren editatzea:',
	'SectionEditInfo'			=> 'Orrialdearen atal bakarra editatzea gaitzen du.',
	'ReviewSettings'			=> 'Berrikuspena:',
	'ReviewSettingsInfo'		=> 'Berrikuspenaren aukera gaitzen du editatzeko moduan.',
	'PublishAnonymously'		=> 'Baimendu anonimoa argitaratzea:',
	'PublishAnonymouslyInfo'	=> 'Baimendu erabiltzaileei anonimoa argitaratzea (izena ezkutatzen).',

	'DefaultRenameRedirect'		=> 'Izena aldatzean, sortu birzuzenketa:',
	'DefaultRenameRedirectInfo'	=> 'Lehenetsizki, iruzteko aukera ematen du izenez aldatzen den orrialdearen helbide zaharrera birzuzenketa ezartzeko.',
	'StoreDeletedPages'			=> 'Gorde ezabatutako orrialdeak:',
	'StoreDeletedPagesInfo'		=> 'Orrialde bat, iruzkin bat edo fitxategi bat ezabatzean, gorde berezi batean gordetzen da, non denbora batean berrikusteko eta berreskurtzeko eskuragarri egongo dena (behean deskribatutakoaren arabera).',
	'KeepDeletedTime'			=> 'Ezabatutako orrialdeen gordetzeko denbora:',
	'KeepDeletedTimeInfo'		=> 'Denbora egunetan. Aurreko aukerarekin bakarrik du zentzua. Erabili zero elementuak inoiz ezabatuko ez direla ziurtatzeko (kasu honetan, administratiboak \'kartako\' elementuak eskuz garbi ditzake).',
	'PagesPurgeTime'			=> 'Orrialdeen berrikuspenen gordetzeko denbora:',
	'PagesPurgeTimeInfo'		=> 'Emandako egun kopiaren barruko bertsio zaharrenak automatikoki ezabatzen ditu. Zeroa badarazten baduzue, bertsio zaharrak ez dira kenduko.',
	'EnableReferrers'			=> 'Gaitu erreferenteak:',
	'EnableReferrersInfo'		=> 'Kanpo erreferenteen sortzea eta erakusketa ahalbidetzen du.',
	'ReferrersPurgeTime'		=> 'Erreferenteen gordetzeko denbora:',
	'ReferrersPurgeTimeInfo'	=> 'Kanpo orrialdeetara erreferentziatzen duten orrialdeen historia emandako egun kopiaren baino gehiago ez gorde. Erabili zero erreferenteak inoiz ezabatuko ez direla ziurtatzeko (baina aktibo bisitatzen den gune batek, honek datu-basearen gainezura eraman dezake).',
	'EnableCounters'			=> 'Bisita kontagailuak:',
	'EnableCountersInfo'		=> 'Orrialde bakoitzeko bisita kontagailuak ahalbidetzen ditu eta estatistika sinpleten erakusketa gaitzen du. Orrialdearen jabeak egindako bisitak ez dira kontatzen.',

	// Syndication settings
	'SyndicationSettingsInfo'		=> 'Kontrolatu zure gunearen web sindikazioaren ezarpen lehenetsiak.',
	'SyndicationSettingsUpdated'	=> 'Sindikazioaren ezarpenak eguneratu dira.',

	'FeedsSection'				=> 'Jarioak',
	'EnableFeeds'				=> 'Gaitu jarioak:',
	'EnableFeedsInfo'			=> 'Wiki osoarentzat RSS jarioak pizten edo itzaltzen ditu.',
	'XmlChangeLink'				=> 'Aldaketen jarioaren lotura modua:',
	'XmlChangeLinkInfo'			=> 'XML Aldaketen jarioaren elementuek zein lekura lotzen den definitzen du.',
	'XmlChangeLinkMode'			=> [
		'1'		=> 'diferentziaren ikuspegia',
		'2'		=> 'berrikusitako orrialdea',
		'3'		=> 'berrikuspenen zerrenda',
		'4'		=> 'uneko orrialdea',
	],

	'XmlSitemap'				=> 'XML gune-mapa:',
	'XmlSitemapInfo'			=> '%1 izeneko XML fitxategia sortzen du xml karpetaren barruan. Gune-maparen helbidea zure erro direktorioaren robots.txt fitxategian gehitu dezakezu honela:',
	'XmlSitemapGz'				=> 'XML gune-maparen konpresioa:',
	'XmlSitemapGzInfo'			=> 'Nahierazu baduzue, gune-maparen testu fitxategia gzip erabiliz konprimitu dezakezu zure banda zabalaren beharra txikitzeko.',
	'XmlSitemapTime'			=> 'XML gune-maparen generatzeko denbora:',
	'XmlSitemapTimeInfo'		=> 'Gune-mapa emandako egun kopiaren barruko behin bakarrik generatzen du. Ezarri zeroa orrialde bakoitzeko aldaketan generatzeko.',

	'SearchSection'				=> 'Bilaketa',
	'OpenSearch'				=> 'OpenSearch:',
	'OpenSearchInfo'			=> 'OpenSearch deskribapen fitxategia XML karpetan sortzen du eta bilaketa pluginaren auto-aurkikutza gaitzen du HTML goiburuan.',
	'SearchEngineVisibility'	=> 'Blokeatu bilaketa motorak (bilaketa motoreen ikusgarritasuna):',
	'SearchEngineVisibilityInfo'=> 'Blokeatu bilaketa motorak, baina baimendu bisitari arruntak. Orrialdeen ezarpenak gainditzen ditu. <br>Animatu bilaketa motorak gune hau indexatzetik. Bilaketa motoren esku dago eskaera hau betearaztea.',



	// Appearance settings
	'AppearanceSettingsInfo'	=> 'Kontrolatu zure gunearen erakusketa ezarpen lehenetsiak.',
	'AppearanceSettingsUpdated'	=> 'Itxuraren ezarpenak eguneratu dira.',

	'LogoOff'					=> 'Kasu',
	'LogoOnly'					=> 'logo',
	'LogoAndTitle'				=> 'logo eta izenburua',

	'LogoSection'				=> 'Logo',
	'SiteLogo'					=> 'Guneko logoa:',
	'SiteLogoInfo'				=> 'Zure logoa normalean aplikazioaren goiko ezkerreko izkian agertzen da. Geozenerako tamaina 2 MiB da. Dimensio optimenak 255 pixel zabal eta 55 pixel altu dira.',
	'LogoDimensions'			=> 'Loguaren dimensioak:',
	'LogoDimensionsInfo'		=> 'Erakusten den loguaren zabalera eta altuera.',
	'LogoDisplayMode'			=> 'Loguaren erakusketa modua:',
	'LogoDisplayModeInfo'		=> 'Loguaren itxura definitzen du. Lehenetsia kasu da.',

	'FaviconSection'			=> 'Favicon',
	'SiteFavicon'				=> 'Guneko favicon-a:',
	'SiteFaviconInfo'			=> 'Zure lasterbidearen ikonoa, edo favicon-a, nabatzailearen helbide barran, fitxetan eta gordeetan agertzen da gehienetan. Honek zure gaiaren favicon-a gainditzen du.',
	'SiteFaviconTooBig'			=> 'Favicon-a handizegia da: 64 × 64 px.',
	'ThemeColor'				=> 'Helbide barrarako gaiaren kolorea:',
	'ThemeColorInfo'			=> 'Nabatzailearak orrialde bakoitzeko helbide barraren kolorea emandako CSS kolorearen arabera ezarriko du.',
	'ColorScheme'				=> 'Kolore eskema:',
	'ColorSchemeInfo'			=> 'Wikiaren kolore eskema. Bisitariek eta erabiltzaile berriek eskema hau ikusten dute; erregistratutako erabiltzaileek euren ezarpenetan aldatu dezakete.',
	'ColorSchemeAuto'			=> 'Automatikoa (sistema)',
	'ColorSchemeLight'			=> 'Arraza',
	'ColorSchemeDark'			=> 'Iluna',

	'LayoutSection'				=> 'Kokapena',
	'Theme'						=> 'Gaia:',
	'ThemeInfo'					=> 'Guneak lehenetsizki erabiltzen duen txantiloiaren diseinua.',
	'ResetUserTheme'			=> 'Berrezarri erabiltzaile guztien gaiak:',
	'ResetUserThemeInfo'		=> 'Erabiltzaile guztien gaiak berrezarren ditu. Oharra: Ekintza honek erabiltzaileek hautatutako gai guztiak gune osoko gai lehenetsira itzultzen ditu.',
	'SetBackUserTheme'			=> 'Itzuli erabiltzaile guztien gaiak %1 gaira.',
	'ThemesAllowed'				=> 'Baimendutako gaiak:',
	'ThemesAllowedInfo'			=> 'Hautatu baimendutako gaiak, erabiltzaileak hautatu ditzaketenak; bestela, gai guztiak baimenduta daude.',
	'ThemesPerPage'				=> 'Orrialdeko gaiak:',
	'ThemesPerPageInfo'			=> 'Baimendu orrialde bakoitzeko gaiak, orrialdearen jabeak orrialdearen propietateen bidez hautatu ditzakenak.',


	'StickyRails'				=> 'Itsasitako alboko panelak:',
	'StickyRailsInfo'			=> 'Gune osoko lehenetsia ezkerreko orrialde zuhaitzar eta eskuineko eduki-zerrendarako. Saioa hasi duten erabiltzaileek hau gainditu dezakete Erabiltzailearen ezarpenak → Nabigazioa atalaren azpian.',

	'StickyRailMode'			=> 'Panelen kokapen modua:',
	'StickyRailModeInfo'		=> 'Panelak eduki zutabe nagusiaren aldean nola kokatzen diren.',
	'StickyRailModeAuto'		=> 'Automatikoa',
	'StickyRailModeOutside'		=> 'Kanpoan',
	'StickyRailModeInside'		=> 'Barruan',

	'StickyRailWidth'			=> 'Panelaren zabalera:',
	'StickyRailWidthInfo'		=> 'Alboko panel bakoitzaren zabalera pixeletan (gune osoan; erabiltzaile bakoitzeko gainditu ezin da).',

	'StickyToc'					=> 'Eduki-zerrenda:',
	'StickyTocInfo'				=> 'Eskuineko itsasitako eduki-zerrendaren lehenetsia.',
	'StickyTocEnable'			=> 'Lehenetsizki gaituta',
	'StickyTocComments'			=> 'Sartu iruzkinetako izenburua',
	'StickyTocNeighbours'		=> 'Ikusgaiak diren ondokoak:',
	'StickyTocNeighboursTip'	=> '(0 = erakutsi guztiak)',
	'StickyTocMin'				=> 'Erakusteko gutxieneko izenburua:',

	'StickyTree'				=> 'Orrialde zuhaitza:',
	'StickyTreeInfo'			=> 'Ezkerreko itsasitako zuhaitzaren lehenetsia.',
	'StickyTreeEnable'			=> 'Lehenetsizki gaituta',
	'StickyTreeParent'			=> 'Erakutsi gurasoaren orrialdea',
	'StickyTreeSiblings'		=> 'Erakutsi ane-orrialdeak',
	'StickyTreeChildren'		=> 'Erakutsi seme-orrialdeak',
	'StickyTreeAncestors'		=> 'Erakutsi ahaiden bidea',
	'StickyTreeDepth'			=> 'Semeen sakonera:',

	// System settings
	'SystemSettingsInfo'		=> 'Gunea zehatz-doitzeko arduradun parametroen taldea. Aldatu ezazue, ez badakite zure ekintzaren ondorioei segurtasuna.',
	'SystemSettingsUpdated'		=> 'Sistemaaren ezarpenak eguneratu dira',

	'DebugModeSection'			=> 'Arazteko modua',
	'DebugMode'					=> 'Arazteko modua:',
	'DebugModeInfo'				=> 'Aplikazioaren exekuzio denborari buruzko telemetria datuak atera eta erakustea. Kontu izan: Xehetasun osoak erabiltzen duen moduak memoria-eskakara handiagoa eskatzen du, bereziki datu-basearen babeskopia eta berreskuratzea bezalako eragiketa baliabide intentsiboetarako.',
	'DebugModes'	=> [
		'0'		=> 'arazteko modua ez dago gaituta',
		'1'		=> 'exekuzio denbora osoa bakarrik',
		'2'		=> 'denbora osoa',
		'3'		=> 'xehetasun osoa (DBMS, cachea, eta abar)',
	],
	'DebugSqlThreshold'			=> 'RDBMS-en performancearen atalasa:',
	'DebugSqlThresholdInfo'		=> 'Arazteko modu xeheatzean, bakarrik jakinarazi zehaztutako segundura kopiaren baino gehiago hartzen duten kontultak.',
	'DebugAdminOnly'			=> 'Diagnostiko itxia:',
	'DebugAdminOnlyInfo'		=> 'Programaren (eta DBMS-en) arazteko datuak bakarrik erakutsi administratiboari.',

	'CachingSection'			=> 'Cachearen aukerak',
	'Cache'						=> 'Cacheatu erakusitako orrialdeak:',
	'CacheInfo'					=> 'Gorde erakusitako orrialdeak cache lokaletan, hurrengo abiaraztea azkartzeko. Erregistratu gabeko bisitariei bakarrik aplikatzen zaie.',
	'CacheTtl'					=> 'Cacheatutako orrialdeen bizitza denbora:',
	'CacheTtlInfo'				=> 'Orrialdeak zehaztutako segundura kopiaren baino gehiago ez cacheatu.',
	'CacheSql'					=> 'Cacheatu DBMS kontultak:',
	'CacheSqlInfo'				=> 'Mantendu SQL kontulta jakin batzuen emaitzen cache lokal bat.',
	'CacheSqlTtl'				=> 'Cacheatutako SQL kontulten bizitza denbora:',
	'CacheSqlTtlInfo'			=> 'SQL kontulten emaitzak zehaztutako segundura kopiaren baino gehiago ez cacheatu. 1200 baino handiagoak ez dira gomendagarriak.',

	'LogSection'				=> 'Erregistroaren ezarpenak',
	'LogLevelUsage'				=> 'Erabili erregistroa:',
	'LogLevelUsageInfo'			=> 'Erregistrian idatzitako gertaeren gutxieneko prioritatea.',
	'LogThresholds'	=> [
		'0'		=> 'ez mantendu egunerokia',
		'1'		=> 'kritikoaren maila bakarrik',
		'2'		=> 'maila gorenetik',
		'3'		=> 'maila altuetik',
		'4'		=> 'batezbesteko',
		'5'		=> 'maila baxuetik',
		'6'		=> 'gutxieneko maila',
		'7'		=> 'erregistratu guztiak',
	],
	'LogDefaultShow'			=> 'Erregistroaren erakusketa modua:',
	'LogDefaultShowInfo'		=> 'Erregistrian lehenetsizki erakusten diren gertaeren gutxieneko prioritatea.',
	'LogModes'	=> [
		'1'		=> 'kritikoaren maila bakarrik',
		'2'		=> 'maila gorenetik',
		'3'		=> 'maila altuetik',
		'4'		=> 'batezbestekoa',
		'5'		=> 'maila baxuetik',
		'6'		=> 'gutxieneko mailatik',
		'7'		=> 'erakutsi guztiak',
	],
	'LogPurgeTime'				=> 'Erregistroaren gordetzeko denbora:',
	'LogPurgeTimeInfo'			=> 'Kendu gertaeren erregistroa zehaztutako egun kopiaren ondoren.',

	'PrivacySection'			=> 'Pribatutasuna',
	'AnonymizeIp'				=> 'Anonimizatu erabiltzaileen IP helbideak:',
	'AnonymizeIpInfo'			=> 'Anonimizatu IP helbideak dagokionetan (hau da, orrialdea, berrikuspena edo erreferenteak).',

	'ReverseProxySection'		=> 'Alderantzeko proxia',
	'ReverseProxy'				=> 'Erabili alderantzeko proxia:',
	'ReverseProxyInfo'			=> 'Gaitu ezarpen hau urruneko bezeroaren IP helbide zuzena zehazteko, X-Forwarded-For goiburuetan gordeta dagoen informazioa aztertuz. X-Forwarded-For goiburuak dira alderantzeko proxiztitzako zerbitzu batetara, hala nola Squid edo Pound, bidez konektatzen diren bezero sistemak identifikatzeko mekanismo estandar bat. Alderantzeko proxizteko zerbitzuak maiz erabiltzen dira bisitatzen diren guneetako errendimendua hobetzeko, eta baita beste gune cache, segurtasun edo enkriptazio abantailak ere eman ditzake. WackoWiki instalazio honek alderantzeko proxiaren atzean bad operates, ezarpen hau gaituta izan behar da, zuzeneko IP helbidearen informazioa WackoWiki-en saioen kudeaketan, erregistroan, estatistiketan eta sarbidearen kudeaketan jasota egon dadin; zalantza baduzue ezarpen honi buruz, ez baduzue alderantzeko proxirik, edo WackoWiki partekatutako ostatuko ingurunean bad operates, ezarpen hau desaktibatuta utzi behar da.',
	'ReverseProxyHeader'		=> 'Alderantzeko proxiaren goiburu:',
	'ReverseProxyHeaderInfo'	=> "Ezarri balio hau zure proxiztitzako zerbitzuak bezeroaren IPa X-Forwarded-For baino beste goiburu batean bidaltzen badu.\n									 \"X-Forwarded-For\" goiburuak IP\n									 helbideen komaz bereizitako zerrenda bat da; azkenaurea (ezkerreko extremua) bainik ez da erabiliko.",
	'ReverseProxyAddresses'		=> 'reverse_proxy-ek IP helbideen matrize bat onartzen du:',
	'ReverseProxyAddressesInfo'	=> "Matrizearen elementu bakoitza zure alderantzeko\n									 proxietako baten IP helbidea da. Matrizea erabiliz gero, WackoWiki-k X-Forwarded-For goiburuetan\n									 gordetako informazioari bainik ez dagokio fidatu, urruneko IP helbidea hauetako\n									 bat bada, hau da, eskaera zure web zerbitzuera zure alderantzeko proxietako\n									 batetetik iritsi bada. Bestela, bezeroak zure web zerbitzuera zuzenean\n									 konektatu ahal izango luke X-Forwarded-For goiburuak iruztuz.",

	'SessionSection'				=> 'Saioen kudeaketa',
	'SessionStorage'				=> 'Saioen gordelkunea:',
	'SessionStorageInfo'			=> 'Aukera honek saioaren datuak non gordetzen diren definitzen du. Lehenetsizki, fitxategian edo datu-basean oinarritutako saio gordetzea hautatzen da.',
	'SessionModes'	=> [
		'1'		=> 'Fitxategia',
		'2'		=> 'Datu-basea',
	],
	'SessionNotice'					=> 'Saioa amaitzearen abisua:',
	'SessionNoticeInfo'				=> 'Saioa amaitzearen arrazoia adierazten du.',
	'LoginNotice'					=> 'Saioa hasteko abisua:',
	'LoginNoticeInfo'				=> 'Saioa hasteko abisua erakusten du.',

	'RewriteMode'					=> 'Erabili <code>mod_rewrite</code>:',
	'RewriteModeInfo'				=> "Zure web zerbitzuak ezaugarri hau badu laguntzen, gaituta zuek orrialdeen URL-ak \"edertasunez\" erakusteko.<br>\n										<span class=\"cite\">Balioa Settings klaseak runtimean gainidatzi dezake, HTTP_MOD_REWRITE gaituta dagoen ala ez, dagokion guztietan.",

	// Permissions settings
	'PermissionsSettingsInfo'		=> 'Sarbide kontrola eta baimenetze arduradun parametroak.',
	'PermissionsSettingsUpdated'	=> 'Baimenen ezarpenak eguneratu dira',

	'PermissionsSection'		=> 'Eskuak eta pribilejioak',
	'ReadRights'				=> 'Irakuritzeko eskubideak lehenetsizki:',
	'ReadRightsInfo'			=> 'Sortutako orrialde erroei eta gurasoaren ACLak ezin daitezkeen orrialdeei esleitutako lehenetsia.',
	'WriteRights'				=> 'Idatzeko eskubideak lehenetsizki:',
	'WriteRightsInfo'			=> 'Sortutako orrialde erroei eta gurasoaren ACLak ezin daitezkeen orrialdeei esleitutako lehenetsia.',
	'CommentRights'				=> 'Iruzkinak egiteko eskubideak lehenetsizki:',
	'CommentRightsInfo'			=> 'Sortutako orrialde erroei eta gurasoaren ACLak ezin daitezkeen orrialdeei esleitutako lehenetsia.',
	'CreateRights'				=> 'Azpiorrialdea sortzeko eskubideak lehenetsizki:',
	'CreateRightsInfo'			=> 'Sortutako azpiorrialdeei esleitutako lehenetsia.',
	'UploadRights'				=> 'Igotzeko eskubideak lehenetsizki:',
	'UploadRightsInfo'			=> 'Igotzeko eskubideen lehenetsia.',
	'RenameRights'				=> 'Izen globala aldatzeko eskubidea:',
	'RenameRightsInfo'			=> 'Orrialdeak askatasunaz izenaldatu (lekuztatu) daitekeen baimenen zerrenda.',

	'LockAcl'					=> 'Blokeatu ACL guztiak irakurtzeko bakarrik:',
	'LockAclInfo'				=> '<span class="cite">Orrialde guztien ACL ezarpenak irakurtzeko bakarrik izatera gainescritzen ditu.</span><br>Hau baliagarria izan daiteke projektu bat amaituta dagoenean, segurtasun arrazoiak baten editatzea itxi nahi baduzue, edo usurbeldura edo ahutasun baten aurre egiteko erantzuna gisa.',
	'HideLocked'				=> 'Ezkutatu eskuragarri ez dauden orrialdeak:',
	'HideLockedInfo'			=> 'Erabiltzaileak orrialdea irakurtzeko baimenik ez badu, ezkutatu ezagun orrialde zerrendetan (baina testuan ezarritako lotura ikusgarria izango da oraindik).',
	'RemoveOnlyAdmins'			=> 'Orrialdeak administratiboek bakarrik ezabatu dezakete:',
	'RemoveOnlyAdminsInfo'		=> 'Eman orrialdeak ezabatzeko gaitasuna administratiboak izan ezik beste guztiei. Lehenengo mugak orrialde normalen jabeen aplikatzen zaie.',
	'OwnersRemoveComments'		=> 'Orrialdeen jabeek iruzkinak ezabatu dezakete:',
	'OwnersRemoveCommentsInfo'	=> 'Baimendu orrialdeen jabeek euren orrialdeetako iruzkinak moderatzea.',
	'OwnersEditCategories'		=> 'Jabeek orrialdeen kategoriak editatu dezakete:',
	'OwnersEditCategoriesInfo'	=> 'Baimendu jabeek zure guneko orrialdeen kategoria zerrenda aldatzea (hitzak gehitzea, hitzak ezabatzea) eta orrialde bati esleitutako kategoriazko hitzak kudeatzea.',
	'TermHumanModeration'		=> 'Giza moderazioaren amaiera:',
	'TermHumanModerationInfo'	=> 'Moderatzaileek iruzkinak editatu ditzaketela soilik, egun kopuru honen baino gehiago lehenago sortuak badira (muga honek ez dio gaiaren azken iruzkinari aplikatzen).',

	'UserCanDeleteAccount'		=> 'Baimendu erabiltzaileei euren kontuak ezabatzea',

	// Security settings
	'SecuritySettingsInfo'		=> 'Plataformaren segurtasun orokorra, segurtasun mugak eta segurtasun azpisistema gehigarri arduradun parametroak.',
	'SecuritySettingsUpdated'	=> 'Segurtasunaren ezarpenak eguneratu dira',

	'AllowRegistration'			=> 'Eman izena online:',
	'AllowRegistrationInfo'		=> 'Ireki erabiltzaileen erregistroa. Aukera hau desgaitzeak erregistro librea galarazten du, baina guneko administratiboak oraindik erabiltzaileak erregistratu ditzake.',
	'ApproveNewUser'			=> 'Onartu erabiltzaile berriak:',
	'ApproveNewUserInfo'		=> 'Baimendu administratiboei erabiltzaileak erregistratzean onartzea. Soilik onartutako erabiltzaileek izango dute gunean sartzeko baimena.',
	'PersistentCookies'			=> 'Iraupeneko cookie-ak:',
	'PersistentCookiesInfo'		=> 'Baimendu iraupeneko cookie-ak.',
	'DisableWikiName'			=> 'Desgaitu WikiName-a:',
	'DisableWikiNameInfo'		=> 'Desgaitu WikiName baten erabilera derrigorrezkoa erabiltzaileentzat. Baimendu erabiltzaileak izen tradizionalekin erregistratzea, CamelCase formatuko izenak behartzen ez dituztenak (hau da, IzenaAbizena).',
	'UsernameLength'			=> 'Erabiltzaile izenaren luzera:',
	'UsernameLengthInfo'		=> 'Erabiltzaile izenetan karaktere kopiaren gutxienekoa eta gehienekoa.',

	'EmailSection'				=> 'Emaila',
	'AllowEmailReuse'			=> 'Baimendu email helbidea berriro erabiltzea:',
	'AllowEmailReuseInfo'		=> 'Erabiltzaile desberdinak email helbide berearekin erregistratu daitezke.',
	'EmailConfirmation'			=> 'Derrigorreztu emailaren berrespena:',
	'EmailConfirmationInfo'		=> 'Erabiltzaileak bere email helbidea egiaztatu behar du gunean sartu aurretik.',
	'AllowedEmailDomains'		=> 'Baimendutako email domeinuak:',
	'AllowedEmailDomainsInfo'	=> 'Komaz bereizitako email domeinuak, adib. <code>example.com, local.lan</code> eta abar. Ezarrita ez badago, email domeinu guztiak baimenduta daude.',
	'ForbiddenEmailDomains'		=> 'Debaldutako email domeinuak:',
	'ForbiddenEmailDomainsInfo'	=> 'Komaz bereizitako debaldutako email domeinuak, adib. <code>example.com, local.lan</code> eta abar. soilik eraginkorra da baimendutako email domeinuen zerrenda hutsik dagoenean.',

	'CaptchaSection'			=> 'CAPTCHA',
	'EnableCaptcha'				=> 'Gaitu captcha:',
	'EnableCaptchaInfo'			=> 'Gaituta badago, captcha honako kasuetan edo segurtasunaren atalasa bat erritzen denean erakusten da.',
	'CaptchaComment'			=> 'Iruzkin berria:',
	'CaptchaCommentInfo'		=> 'Spamaren aurkako babes gisa, erregistratu gabeko erabiltzaileek captcha bete behar dute iruzkina bidali aurretik.',
	'CaptchaPage'				=> 'Orrialde berria:',
	'CaptchaPageInfo'			=> 'Spamaren aurkako babes gisa, erregistratu gabeko erabiltzaileek captcha bete behar dute orrialde berria sortu aurretik.',
	'CaptchaEdit'				=> 'Orrialdea editatzea:',
	'CaptchaEditInfo'			=> 'Spamaren aurkako babes gisa, erregistratu gabeko erabiltzaileek captcha bete behar dute orrialdeak editatu aurretik.',
	'CaptchaRegistration'		=> 'Erregistroa:',
	'CaptchaRegistrationInfo'	=> 'Spamaren aurkako babes gisa, erregistratu gabeko erabiltzaileek captcha bete behar dute erregistratu aurretik.',

	'TlsSection'				=> 'TLS ezarpenak',
	'TlsConnection'				=> 'TLS konexioa:',
	'TlsConnectionInfo'			=> 'Erabili TLS bidez babestutako konexioa. <span class="cite">Aktibatu zerbitzorean aurretik instalatuta dagoen TLS ziurtagiri beharrezkoa, bestela administrazio panelera sartzeko aukera galduko duzue!</span><br>Era berean, zehazten du Cookie-ren Secure Flag-a ezarrita dagoen: <code>secure</code> flagak adierazten du cookie-ak konexio seguruetarako bakarrik bidali behar diren.',
	'TlsImplicit'				=> 'TLS derrigorrezkoa:',
	'TlsImplicitInfo'			=> 'Behezoa HTTPtik HTTPSTra behar bezala berrikonektatzen du. Aukera hau desgaituta badago, bezeroak gunea HTTP kanal irekian zehar araka dezake.',

	'HttpSecurityHeaders'		=> 'HTTP segurtasun goiburuak',
	'EnableSecurityHeaders'		=> 'Gaitu segurtasun goiburuak:',
	'EnableSecurityHeadersinfo'	=> 'Ezarri segurtasun goiburuak (framearen apalketa, clickjacking/XSS/CSRF babesa). <br>CSP-k arazoak sor ditzake egoera jakin batzuetan (adibidez, garapen fasean), edo kanpoan ostatutako baliabideetara (irudiak edo scriptak bezalakoak) dependentzen diren plug-inak erabiltzean. <br>Content Security Policy desgaitzea segurtasun arriskua da!',
	'Csp'						=> 'Edukiaren segurtasun politika (CSP):',
	'CspInfo'					=> 'CSP konfiguratzeko, zein politikak aplikatu nahi dituzun erabaki behar dute eta, gero, horiek konfiguratu eta Content-Security-Policy erabiliz zure politika ezarri behar dute.',
	'PolicyModes'	=> [
		'0'		=> 'desgaituta',
		'1'		=> 'zorrotza',
		'2'		=> 'pertsonalizatuta',
	],
	'PermissionsPolicy'			=> 'Baimenen politika:',
	'PermissionsPolicyInfo'		=> 'HTTP Permissions-Policy goiburuak mekanismo bat eskaintzen du nabatzailearen ezaugarri aukera indartsuak bereziki gaitzea edo desegaitzea.',
	'ReferrerPolicy'			=> 'Erreferentearen politika:',
	'ReferrerPolicyInfo'		=> 'Referrer-Policy HTTP goiburuak erabakitzen du erreferente informazioa, Referer goiburuan bidaltzen dena, erantzunetan sartu behar den ala ez.',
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

	'UserPasswordSection'		=> 'Erabiltzaileen pasahitzen iraupena',
	'PwdMinChars'				=> 'Pasahitzaren gutxieneko luzera:',
	'PwdMinCharsInfo'			=> 'Pasahitz luzeak, ezinbestean, pasahitz laburrak baino seguruagoak dira (adib. 12tik 16ra karaktere).<br>Gomendagarria da pasahitzak baino pasafrazak erabiltzea.',
	'AdminPwdMinChars'			=> 'Administratiboaren pasahitzaren gutxieneko luzera:',
	'AdminPwdMinCharsInfo'		=> 'Pasahitz luzeak, ezinbestean, pasahitz laburrak baino seguruagoak dira (adib. 15tik 20ra karaktere).<br>Gomendagarria da pasahitzak baino pasafrazak erabiltzea.',
	'PwdCharComplexity'			=> 'Pasahitzak izan behar duen konplexitatea:',
	'PwdCharClasses'	=> [
		'0'		=> 'ez da probatzen',
		'1'		=> 'edozein letrak + zenbakiak',
		'2'		=> 'maiuskulak eta minuskulak + zenbakiak',
		'3'		=> 'maiuskulak eta minuskulak + zenbakiak + karaktereak',
	],
	'PwdUnlikeLogin'			=> 'Zailtasun gehigarria:',
	'PwdUnlikes'	=> [
		'0'		=> 'ez da probatzen',
		'1'		=> 'pasahitza ez da saioaren identikoa',
		'2'		=> 'pasahitzak ez du erabiltzaile izena barne',
	],

	'LoginSection'				=> 'Saioa',
	'MaxLoginAttempts'			=> 'Saio hasteko saikatuen gehieneko kopurua erabiltzaile izeneko:',
	'MaxLoginAttemptsInfo'		=> 'Kontu bakarreko saio hasteko saikatuen kopuru onartua, spam-botaren aurkako zeregina abiarazi aurretik. Sartu 0 erabiltzaile kontu desberdinei spam-botaren aurkako zereginak abiaraztea sazoteko.',
	'IpLoginLimitMax'			=> 'Saio hasteko saikatuen gehieneko kopurua IP helbideko:',
	'IpLoginLimitMaxInfo'		=> 'IP helbide bakarreko saio hasteko saikatuen atalasa, spam-botaren aurkako zeregina abiarazi aurretik. Sartu 0 IP helbideek spam-botaren aurkako zereginak abiaraztea sazoteko.',

	'FormsSection'				=> 'Inprimakiak',
	'FormTokenTime'				=> 'Inprimakiak bidaltzeko gehieneko denbora:',
	'FormTokenTimeInfo'			=> 'Erabiltzaileak inprimakia bidaltzeko duen denbora (segundutan).<br> Kontuan izan inprimakia baliogabe bilaka daitekeela saioa amaitzen denean, ezarpen honek dioenari kontuan hartu gabe.',

	'SessionLength'				=> 'Saioaren cookiearen amaiera:',
	'SessionLengthInfo'			=> 'Erabiltzaileen saio cookiearen bizitza lehenetsia (egunetan).',
	'CommentDelay'				=> 'Iruzkinen aurkako urruntzea:',
	'CommentDelayInfo'			=> 'Erabiltzaileen iruzkin berrien argitaratze arteko gutxieneko atzerapena (segundutan).',
	'IntercomDelay'				=> 'Komunikazio pertsonalen aurkako urruntzea:',
	'IntercomDelayInfo'			=> 'Mezu pribatuen bidaltze arteko gutxieneko atzerapena (segundutan).',
	'RegistrationDelay'			=> 'Erregistratzeko denbora atalasa:',
	'RegistrationDelayInfo'		=> 'Erregistroaren formularioa betetzeko gutxieneko denbora atalasa, botak pertsonetatik bereizteko (segundutan).',

	// Formatter settings
	'FormatterSettingsInfo'		=> 'Gunea zehatz-doitzeko arduradun parametroen taldea. Aldatu ezazue, ez badakite zure ekintzaren ondorioei segurtasuna.',
	'FormatterSettingsUpdated'	=> 'Formatuaren ezarpenak eguneratu dira',

	'TextHandlerSection'		=> 'Testu kudeatzailea:',
	'Typografica'				=> 'Tipografiazko proba-irakurtzailea:',
	'TypograficaInfo'			=> 'Aukera hau desgaitzeak iruzkinak gehitzea eta orrialdeak gordetzea azkartzen du.',
	'Paragrafica'				=> 'Paragrafikako markak:',
	'ParagraficaInfo'			=> 'Aurreko aukeraren antzekoa, baina eduki-zerrenda automatikoa (edo funtzionatzen ez duena) (<code>{{toc}}</code>) deskonektatzea ekarriko du.',
	'AllowRawhtml'				=> 'HTMLren laguntza globala:',
	'AllowRawhtmlInfo'			=> 'Aukera hau gune ireki batean potentzialki ez segurua da.',
	'SafeHtml'					=> 'HTMLren iragazkia:',
	'SafeHtmlInfo'				=> 'HTML elementu arriskutsuak gordetzea saio esteko. HTML laguntza duen gune ireki batean iragazkia itzaltzea <span class="underline">oso</span> desegokia da!',

	'WackoFormatterSection'		=> 'Wiki testu formatzailea (Wacko formatzailea)',
	'X11colors'					=> 'X11 koloreen erabilera:',
	'X11colorsInfo'				=> 'Zabaldu dauden koloreak <code>??(kolorea) atzokoa??</code> eta <code>!!(kolorea) testua!!</code> dituztenentzat. Aukera hau desgaitzeak iruzkinak gehitzea eta orrialdeak gordetzea azkartzen du.',
	'WikiLinks'					=> 'Desgaitu wiki loturak:',
	'WikiLinksInfo'				=> 'Desgaitu <code>CamelCaseWords</code> loturak: zure CamelCase hitzak ez dira zuzenean orrialde berri batera lotuko. Hau baliagarria da namespace/cluster desberdinen zehar lan egitean. Lehenetsizki kasu da.',
	'BracketsLinks'				=> 'Desgaitu kortxo loturak:',
	'BracketsLinksInfo'			=> 'Desgaitu <code>[[link]]</code> eta <code>((link))</code> sintaxia.',
	'Formatters'				=> 'Desgaitu formatzaileak:',
	'FormattersInfo'			=> 'Desgaitu <code>%%code%%</code> sintaxia, azpimarraketentzat erabiltzen dena.',
	'LegacyInlineCode'			=> 'Aztertu koderatzea',
	'LegacyInlineCodeInfo'		=> 'Aztertu wiki markuptza <code>##code##</code> barruan (<span class="cite">zaharkia, kenduko da</span>)',

	'DateFormatsSection'		=> 'Data formatuak',
	'DateFormat'				=> 'Data formatua:',
	'DateFormatInfo'			=> '(eguna, hilabetea, urtea)',
	'TimeFormat'				=> 'Orduaren formatua:',
	'TimeFormatInfo'			=> '(ordua, minutua)',
	'TimeFormatSeconds'			=> 'Ordu zehatzaren formatua:',
	'TimeFormatSecondsInfo'		=> '(orduak, minutuak, segundoak)',
	'NameDateMacro'				=> '<code>::@::</code> makroaren formatua:',
	'NameDateMacroInfo'			=> '(izena, ordua), adib. <code>UserName (17.11.2016 16:48)</code>',
	'Timezone'					=> 'Ordu-zona:',
	'TimezoneInfo'				=> 'Saioa hasi ez duten erabiltzaileei (bisitari) orduak erakusteko erabiliko den ordu-zona. Saioa hasi duten erabiltzaileek euren ordu-zona euren erabiltzaile ezarpenetan aldatu dezakete.',
	'AmericanDate'				=> 'Amerikako data:',
	'AmericanDateInfo'			=> 'Amerikako data formatua erabiltzen du ingeleserako lehenetsizki.',

	'Canonical'					=> 'Erabili URLak erabat kanonikoak:',
	'CanonicalInfo'				=> 'Lotura guztiak %1 formatuko URL absolutu gisa sortzen dira. Zerbitzuaren erroarekiko erlativoak diren %2 formatuko URLak izan behar dute nahitaez.',
	'LinkTarget'				=> 'Non irekitzen diren kanpo loturak:',
	'LinkTargetInfo'			=> 'Kanpo lotura bakoitza leiho berri batean irekitzen du. Lotura sintaksari <code>target="_blank"</code> gehitzen dio.',
	'Noreferrer'				=> 'noreferrer:',
	'NoreferrerInfo'			=> 'Nabatzailearak HTTP erreferentearen goiburua bidali ez dezan eskatzen du erabiltzaileak hiperestekaren bati jarraitzen badu. Lotura sintaksari <code>rel="noreferrer"</code> gehitzen dio.',
	'Nofollow'					=> 'nofollow:',
	'NofollowInfo'				=> 'Bilaketa motoreei esaten dio hiperestekak ez direla eragin behar zehazki bilaketa motoraren indizean zehazki dagoen orrialdearen posizioan. Lotura sintaksari <code>rel="nofollow"</code> gehitzen dio.',
	'UrlsUnderscores'			=> 'Eman azpimarrak dituzten helbideak (URL-ak):',
	'UrlsUnderscoresInfo'		=> 'Adibidez, %1 %2 bihurtzen da aukera honekin.',
	'ShowSpaces'				=> 'Erakutsi espazioak WikiName-etan:',
	'ShowSpacesInfo'			=> 'Erakutsi espazioak WikiName-etan, adib. <code>MyName</code> <code>My Name</code> gisa erakusten da aukera honekin.',
	'NumerateLinks'				=> 'Zenumeratu loturak inprimatzeko ikuspegian:',
	'NumerateLinksInfo'			=> 'Aukera honekin inprimatzeko ikuspegiaren behealdean lotura guztiak zenumeratzen eta zerrendatzen ditu.',
	'YouareHereText'			=> 'Desgaitu eta bistratu berori erreferentziatzen duten loturak:',
	'YouareHereTextInfo'		=> 'Berorri berori lotutako loturak bistratzen ditu, <code>&lt;b&gt;####&lt;/b&gt;</code> erabiliz. Berori lotutako lotura guztiek galdu egiten dute loturaren formatua, baina testu loditzat agertzen dira.',

	// Pages settings
	'PagesSettingsInfo'			=> 'Hemen zure Wikian erabilitako oinarrizko orrialde-sistemak ezarri edo aldatu dezakezu. Ziurtatu ezazue hemengo ezarritako ezarpenen arabera dagozkien orrialdeak sortu edo aldatu dituztela Wikian.',
	'PagesSettingsUpdated'		=> 'Oinarrizko orrialdeen ezarpenak eguneratu dira',

	'ListCount'					=> 'Elementu kopurua zerrenda bakoitzean:',
	'ListCountInfo'				=> 'Zerrenda bakoitzean erakusten diren elementu kopurua bisitarientzat, edo erabiltzaile berrientzako lehenetsitako balioa.',

	'ForumSection'				=> 'Forumaren aukerak',
	'ForumCluster'				=> 'Forumaren klusterra:',
	'ForumClusterInfo'			=> 'Forumaren atalaren erro klusterra (%1 ekintza).',
	'ForumTopics'				=> 'Gai kopurua orrialde bakoitzean:',
	'ForumTopicsInfo'			=> 'Forumaren ataletan zerrendaren orrialde bakoitzean erakusten diren gai kopurua (%1 ekintza).',
	'CommentsCount'				=> 'Iruzkin kopurua orrialde bakoitzean:',
	'CommentsCountInfo'			=> 'Orrialde bakoitzeko iruzkinen zerrendan erakusten diren iruzkin kopurua. Honek guneko iruzkin guztiei aplikatzen zaie, ez forumenean argitaratutakoei bakarrik.',

	'NewsSection'				=> 'Berrien atala',
	'NewsCluster'				=> 'Berrien klusterra:',
	'NewsClusterInfo'			=> 'Berrien atalaren erro klusterra (%1 ekintza).',
	'NewsStructure'				=> 'Berrien klusteraren egitura:',
	'NewsStructureInfo'			=> 'Artikuluak aukeraz urte/hilabete edo aste bidezko azpiklusteretan gorde ditzake (adib. <code>[klusterra]/[urtea]/[hilabetea]</code>).',

	'LicenseSection'			=> 'Lizentzia',
	'DefaultLicense'			=> 'Lehenetsitako lizentzia:',
	'DefaultLicenseInfo'		=> 'Zure edukia zer lizentziaren azpian argitaratu daitekeen.',
	'EnableLicense'				=> 'Gaitu lizentzia:',
	'EnableLicenseInfo'			=> 'Gaitu lizentziaren informazioa erakusteko.',
	'LicensePerPage'			=> 'Orrialdeko lizentzia:',
	'LicensePerPageInfo'		=> 'Baimendu orrialde bakoitzeko lizentzia, orrialdearen jabeak orrialdearen propietateen bidez hautatu dezaken.',

	'ServicePagesSection'		=> 'Zerbitzu orrialdeak',
	'RootPage'					=> 'Hasierako orrialdea:',
	'RootPageInfo'				=> 'Zure orrialde nagusiaren etiketa, erabiltzaile batek zure gunea bisitatzen duenean automatikoki irekitzen da.',

	'PrivacyPage'				=> 'Pribatutasun politika:',
	'PrivacyPageInfo'			=> 'Guneko Pribatutasun Politika duen orrialdea.',

	'TermsPage'					=> 'Politikak eta arautegia:',
	'TermsPageInfo'				=> 'Guneko arauak dituen orrialdea.',

	'SearchPage'				=> 'Bilaketa:',
	'SearchPageInfo'			=> 'Bilaketa formularioa duen orrialdea (%1 ekintza).',
	'RegistrationPage'			=> 'Erregistroa:',
	'RegistrationPageInfo'		=> 'Erabiltzaile berrien erregistrorako orrialdea (%1 ekintza).',
	'LoginPage'					=> 'Erabiltzaileen saioa:',
	'LoginPageInfo'				=> 'Guneko saio-hasierako orrialdea (%1 ekintza).',
	'SettingsPage'				=> 'Erabiltzaileen ezarpenak:',
	'SettingsPageInfo'			=> 'Erabiltzailearen profila pertsonalizatzeko orrialdea (%1 ekintza).',
	'PasswordPage'				=> 'Pasahitza aldatu:',
	'PasswordPageInfo'			=> 'Erabiltzailearen pasahitza aldatzeko / kontsultatzeko formularioa duen orrialdea (%1 ekintza).',
	'UsersPage'					=> 'Erabiltzaile zerrenda:',
	'UsersPageInfo'				=> 'Erregistratutako erabiltzaileen zerrenda duen orrialdea (%1 ekintza).',
	'CategoryPage'				=> 'Kategoria:',
	'CategoryPageInfo'			=> 'Kategoriatutako orrialdeen zerrenda duen orrialdea (%1 ekintza).',
	'GroupsPage'				=> 'Taldeak:',
	'GroupsPageInfo'			=> 'Lan egiten duten taldeen zerrenda duen orrialdea (%1 ekintza).',
	'WhatsNewPage'				=> 'Zer berri:',
	'WhatsNewPageInfo'			=> 'Orrialde berri, ezabatutako edo aldatu guztien, eranskin berrien eta iruzkinen zerrenda duen orrialdea. (%1 ekintza).',
	'ChangesPage'				=> 'Azken aldaketak:',
	'ChangesPageInfo'			=> 'Azkenaldatutako orrialdeen zerrenda duen orrialdea (%1 ekintza).',
	'CommentsPage'				=> 'Azken iruzkinak:',
	'CommentsPageInfo'			=> 'Orrialdeko azken iruzkinen zerrenda duen orrialdea (%1 ekintza).',
	'RemovalsPage'				=> 'Ezabatutako orrialdeak:',
	'RemovalsPageInfo'			=> 'Azkenaldatu ezabatutako orrialdeen zerrenda duen orrialdea (%1 ekintza).',
	'WantedPage'				=> 'Beharrezko orrialdeak:',
	'WantedPageInfo'			=> 'Erreferentziatutako falta dauden orrialdeen zerrenda duen orrialdea (%1 ekintza).',
	'OrphanedPage'				=> 'Zurtzaildirik gabeko orrialdeak:',
	'OrphanedPageInfo'			=> 'Existitzen diren eta loturen bidez beste orrialde bati lotuta ez dauden orrialdeen zerrenda duen orrialdea (%1 ekintza).',
	'SandboxPage'				=> 'Entzuteko gunea:',
	'SandboxPageInfo'			=> 'Orrialdea non erabiltzaileek euren wiki markuptza trebatu dezaketen.',
	'HelpPage'					=> 'Laguntza:',
	'HelpPageInfo'				=> 'Guneeko tresnekin lan egiteko dokumentazioaren atala.',
	'IndexPage'					=> 'Indizea:',
	'IndexPageInfo'				=> 'Orrialde guztien zerrenda duen orrialdea (%1 ekintza).',
	'RandomPage'				=> 'Ausartza:',
	'RandomPageInfo'			=> 'Orrialde ausartu bat kargatzen du (%1 ekintza).',


	// Notification settings
	'NotificationSettingsInfo'	=> 'Plataformaren jakinarazpenen parametroak.',
	'NotificationSettingsUpdated'	=> 'Jakinarazpenen ezarpenak eguneratu dira',

	'EmailNotification'			=> 'Email jakinarazpena:',
	'EmailNotificationInfo'		=> 'Baimendu email jakinarazpenak. Ezarri Gaituta email jakinarazpenak gaitzeko, Desgaituta desegaitzeko. Kontuan izan email jakinarazpenak desegaitzeak ez duela eragiten erabiltzailearen erregistro prozesuan sortutako emailei.',
	'Autosubscribe'				=> 'Automatikoki harpidetu:',
	'AutosubscribeInfo'			=> 'Jakinarazi automatikoki orrialdeen jabeei orrialdearen aldaketak.',

	'NotificationSection'		=> 'Erabiltzaileen jakinarazpenaren ezarpen lehenetsiak',
	'NotifyPageEdit'			=> 'Jakinarazi orrialdearen editatzea:',
	'NotifyPageEditInfo'		=> 'Zain egiten — bidali email jakinarazpena lehenengo aldaketarako bakarrik, erabiltzaileak orrialdea berriro bisitatu arte.',
	'NotifyMinorEdit'			=> 'Jakinarazi aldaketa txikia:',
	'NotifyMinorEditInfo'		=> 'Jakinarazpenak bidaltzen ditu aldaketa txikientzat ere.',
	'NotifyNewComment'			=> 'Jakinarazi iruzkin berria:',
	'NotifyNewCommentInfo'		=> 'Zain egiten — bidali email jakinarazpena lehenengo iruzkinarako bakarrik, erabiltzaileak orrialdea berriro bisitatu arte.',

	'NotifyUserAccount'			=> 'Jakinarazi erabiltzaile kontu berria:',
	'NotifyUserAccountInfo'		=> 'Administratiboa jakinarazteko da erabiltzaile berri bat erregistro formularioa erabiliz sortzen denean.',
	'NotifyUpload'				=> 'Jakinarazi fitxategi igoera:',
	'NotifyUploadInfo'			=> 'Moderatzaileak jakinarazteko da fitxategi bat igotzen denean.',

	'PersonalMessagesSection'	=> 'Mezu pertsonalak',
	'AllowIntercomDefault'		=> 'Baimendu intercom-a:',
	'AllowIntercomDefaultInfo'	=> 'Aukera hau gaitzeak baimendu beste erabiltzaileei hartzailearen email helbidera mezu pertsonalak bidaltzea, helbidea agertu gabe.',
	'AllowMassemailDefault'		=> 'Baimendu e-mail masivoa:',
	'AllowMassemailDefaultInfo'	=> 'Bidali mezuak soilik erabiltzaileei, administratiboei beroriei informazioa eman dezaketen baimendu dieneten.',

	// Resync settings
	'Synchronize'				=> 'Sinkronizatu',
	'UserStatsSynched'			=> 'Erabiltzaileen estatistikak sinkronizatu dira.',
	'PageStatsSynched'			=> 'Orrialdeen estatistikak sinkronizatu dira.',
	'FeedsUpdated'				=> 'RSS jarioak eguneratu dira.',
	'SiteMapCreated'			=> 'Gune-maparen bertsio berria behar bezala sortu da.',
	'ParseNextBatch'			=> 'Aztertu hurrengo orrialde multzoa:',
	'WikiLinksRestored'			=> 'Wiki loturak berrezurtuta daude.',

	'LogUserStatsSynched'		=> 'Erabiltzaileen estatistikak sinkronizatu dira',
	'LogPageStatsSynched'		=> 'Orrialdeen estatistikak sinkronizatu dira',
	'LogFeedsUpdated'			=> 'RSS jarioak sinkronizatu dira',
	'LogPageBodySynched'		=> 'Orrialdearen gorputza eta loturak berriro aztertu dira',

	'UserStats'					=> 'Erabiltzaileen estatistikak',
	'UserStatsInfo'				=> 'Erabiltzaileen estatistikak (iruzkin, jabe-orrialde, berrikuspen eta fitxategi kopurua) egoera jakin batzuetan datu errealetatik desberdinak izan daitezke. <br>Operazio honek estatistikak eguneratu ditzake datu-basean dauden datu errealarekin bat etor ztzeko.',
	'PageStats'					=> 'Orrialdeen estatistikak',
	'PageStatsInfo'				=> 'Orrialdeen estatistikak (iruzkin, fitxategi eta berrikuspen kopurua) egoera jakin batzuetan datu errealetatik desberdinak izan daitezke. <br>Operazio honek estatistikak eguneratu ditzake datu-basean dauden datu errealarekin bat etor ztzeko.',

	'AttachmentsInfo'			=> 'Eguneratu fitxategiaren hash-a datu-baseko eranskin guztientzat.',
	'AttachmentsSynched'		=> 'Eranskin fitxategi guztien hash-a berriro egin da',
	'LogAttachmentsSynched'		=> 'Eranskin fitxategi guztien hash-a berriro egin da',

	'Feeds'						=> 'Jarioak',
	'FeedsInfo'					=> 'Orrialdeak datu-basean zuzenean editatzen badituzue, RSS jarioen edukiak egin diren aldaketak islatzen ez dituzte. <br>Funtzio honek RSS kanalak datu-basearen uneko egoerarekin sinkronizatzen ditu.',
	'XmlSiteMap'				=> 'XML gune-mapa',
	'XmlSiteMapInfo'			=> 'Funtzio honek XML gune-mapa datu-basearen uneko egoerarekin sinkronizatzen du.',
	'XmlSiteMapPeriod'			=> '%1 eguneko periodoa. Azkena %2.',
	'XmlSiteMapView'			=> 'Erakutsi gune-mapa leiho berri batean.',

	'ReparseBody'				=> 'Aztertu berriro orrialde guztiak',
	'ReparseBodyInfo'			=> 'Huts egiten du <code>body_r</code> orrialdearen taulan, orrialde bakoitza hurrengo orrialde ikuspegian berriro renderizatzen dadin. Hau baliagarria izan daiteke formatzailea aldatu baduzue edo zure wikiaren domeinua aldatu baduzue.',
	'PreparsedBodyPurged'		=> 'Orrialdearen taulako <code>body_r</code> eremua hutsik utzi da.',

	'WikiLinksResync'			=> 'Wiki loturak',
	'WikiLinksResyncInfo'		=> 'Gune barruko lotura guztiak berriro renderizatzen ditu eta <code>page_link</code> eta <code>file_link</code> taulen edukiak berrezarri ditu kalteak edo lekualdaketak izan badira (hau denbora asko har dezake).',
	'RecompilePage'				=> 'Orrialde guztiak berriro konpilatzea (oso garestia)',
	'ResyncOptions'				=> 'Aukera gehigarriak',
	'RecompilePageLimit'		=> 'Behin batean aztertuko beharreko orrialde kopurua.',

	// Email settings
	'EmaiSettingsInfo'			=> 'Informazio hau erabiltzen da motorra zure erabiltzaileei emailak bidaltzen dituenean. Ziurtatu zehaztutako email helbidea baliagarria dela, eta bidalitako mezuek erantzun gabe edo heltzen ez badira, ziurtagarri hori bidaliko baita. Zure ostatuko zerbitzuak email zerbitzu natiboa (PHP oinarrian) eskaintzen ez badu, mezuak SMTP bidez zuzenean bidal ditzakezu. Honek zerbitzu egoki bat helbidea eskatzen du (galdatu zure ostatuko zerbitzuari, beharrezkoa bada). Zerbitzuak autentikazioa eskatzen badu (eta soilik hala bada), sartu beharrezko erabiltzaile izena, pasahitza eta autentikazio metodoa.',

	'EmailSettingsUpdated'		=> 'Emailaren ezarpenak eguneratu dira',

	'EmailFunctionName'			=> 'Email funtzioaren izena:',
	'EmailFunctionNameInfo'		=> 'PHP bidez mezuak bidaltzeko erabiltzen den email funtzioa.',
	'UseSmtpInfo'				=> 'Hautatu <code>SMTP</code> zure emailak izeneko zerbitzu baten bidez bidali nahi baduzu, edo bidali behar baduzu, tokiko mail funtzioaren ordez.',

	'EnableEmail'				=> 'Gaitu emaiak:',
	'EnableEmailInfo'			=> 'Gaitu emaien bidaltzea.',

	'EmailIdentitySettings'		=> 'Webguneko email identitateak',
	'FromEmailName'				=> 'Bidaltzaile izena:',
	'FromEmailNameInfo'			=> 'Gunetik bidaltzen diren email jakinarazpen guztien <code>From:</code> goiburuaren bidaltzaile izena.',
	'EmailSubjectPrefix'		=> 'Gaiaren aurrekoizuna:',
	'EmailSubjectPrefixInfo'	=> 'Alternatibo emailaren gaiaren aurrekoizuna, adib. <code>[Aurrekoizuna] Gaia</code>. Ezarrita ez badago, lehenetsitako aurrekoizuna hau da: Guneko izena: %1.',

	'NoReplyEmail'				=> 'Erantzun gabeko helbidea:',
	'NoReplyEmailInfo'			=> 'Helbide hau, adib. <code>noreply@example.com</code>, gunetik bidaltzen diren email jakinarazpen guztien <code>From:</code> email helbidearen eremuan agertuko da.',
	'AdminEmail'				=> 'Guneko jabearen emaila:',
	'AdminEmailInfo'			=> 'Helbide hau administratiboaren helburuetarako erabiltzen da, esaterako erabiltzaile berrien jakinarazpena.',
	'AbuseEmail'				=> 'Abusu zerbitzuaren emaila:',
	'AbuseEmailInfo'			=> 'Garrantizko gaietarako eskaerak bidaltzeko helbidea: atzerriko email batean erregistratzea, eta abar. Guneko jabearen email berea izan daiteke.',

	'SendTestEmail'				=> 'Bidali proba email bat',
	'SendTestEmailInfo'			=> 'Honek proba email bat bidaliko du zure kontuan definitutako helbidera.',
	'TestEmailSubject'			=> 'Zure Wikiak emaileak bidaltzeko behar bezala konfiguratuta dago',
	'TestEmailBody'				=> 'Email hau jaso baduzue, zure Wikiak emaileak bidaltzeko behar bezala konfiguratuta dago.',
	'TestEmailMessage'			=> 'Proba emaila bidali da.<br>Jaso ez baduzue, mesedez, egiaztatu zure emailaren konfigurazio ezarpenak.',

	'SmtpSettings'				=> 'SMTP ezarpenak',
	'SmtpAutoTls'				=> 'Aukerako TLS:',
	'SmtpAutoTlsInfo'			=> 'Zifratzea automatikoki gaitzen du, zerbitzuak TLS zifratzea iragartzen duen ikusten badu (zerbitzuara konektatu ondoren), <code>SMTPSecure</code> konexio modua ezarri ez baduzue ere.',
	'SmtpConnectionMode'		=> 'SMTP konexioaren modua:',
	'SmtpConnectionModeInfo'	=> 'Erabiltzaile izena/pasahitza eskatzen denean bakarrik erabiltzen da. Zalantza baduzue zein metodo erabili, galdatu zure hornitzaileari.',
	'SmtpPassword'				=> 'SMTP pasahitza:',
	'SmtpPasswordInfo'			=> 'Sartu pasahitza soilik zure SMTP zerbitzuak eskatzen badu.<br><em><strong>Oharra:</strong> Pasahitz hau testu lauplain datu-basean gordeko da, zure datu-baseara sarbidea duen edo konfigurazio-orrialde hau ikus dezakeen edonorentzat ikusgarria.</em>',
	'SmtpPort'					=> 'SMTP zerbitzuaren portua:',
	'SmtpPortInfo'				=> 'Aldatu hau soilik zure SMTP zerbitzua beste portu batean dagoela badakizu. <br>(lehenetsia: <code>tls</code> 587 portuan (edo 25 izan daiteke) eta <code>ssl</code> 465 portuan).',
	'SmtpServer'				=> 'SMTP zerbitzuaren helbidea:',
	'SmtpServerInfo'			=> 'Kontuan izan zerbitzuak erabiltzen duen protokoloa eman behar duzuela. SSL erabiltzen ari bazara, hau izan behar da: <code>ssl://mail.example.com</code>.',
	'SmtpUsername'				=> 'SMTP erabiltzaile izena:',
	'SmtpUsernameInfo'			=> 'Sartu erabiltzaile izena soilik zure SMTP zerbitzuak eskatzen badu.',

	// Upload settings
	'UploadSettingsInfo'		=> 'Hemen eranskinen ezarpen nagusiak eta dagozkien kategoria bereziak konfigura ditzakezu.',
	'UploadSettingsUpdated'		=> 'Igotzeken ezarpenak eguneratu dira',

	'FileUploadsSection'		=> 'Fitxategien igotzea',
	'RegisteredUsers'			=> 'erregistratutako erabiltzaileak',
	'RightToUpload'				=> 'Fitxategiak igotzeko baimenak:',
	'RightToUploadInfo'			=> '<code>admins</code> esan nahi du administratiboen taldeko erabiltzaileek bakarrik igotzen dutela fitxategiak. <code>1</code> esan nahi du igotzea erregistratutako erabiltzaileei irekita dagoela. <code>0</code> esan nahi du igotzea desgaituta dagoela.',
	'UploadMaxFilesize'			=> 'Fitxategiaren gehieneko tamaina:',
	'UploadMaxFilesizeInfo'		=> 'Fitxategi bakoitzaren gehieneko tamaina. Balio hau 0 bada, igotzeko gehieneko fitxategi tamainari bakarrik ezartzen zaio mugatzen du zure PHP konfigurazioak.',
	'UploadQuota'				=> 'Eranskinen guztizko kuota:',
	'UploadQuotaInfo'			=> 'Wiki osoarentzat eranskinetarako eskuragarri dagoen disko espazioaren gehienekoa, <code>0</code> mugarik ez dagoena esanik. %1 erabilita.',
	'UploadQuotaUser'			=> 'Erabiltzaileko gordetzeko kuota:',
	'UploadQuotaUserInfo'		=> 'Erabiltzaile batek igotzen duen gordetzeko kuota mugatzen du, <code>0</code> mugarik ez dagoena esanik.',

	'FileTypes'					=> 'Fitxategi motak',
	'UploadOnlyImages'			=> 'Baimendu irudien igotzea bakarrik:',
	'UploadOnlyImagesInfo'		=> 'Baimendu irudi fitxategien igotzea bakarrik orrialdean.',
	'AllowedUploadExts'			=> 'Baimendutako fitxategi motak:',
	'AllowedUploadExtsInfo'		=> 'Fitxategiak igotzeko baimendutako luzapenen zerrenda, komaz bereizita (hau da, <code>png, ogg, mp4</code>); bestela, fitxategi luzapen guztiak baimenduta daude.<br>Fitxategi luzapen baimenduak zure gunearen funtzionamendu egokirako beharrezko gutxienera mugatu beharko dituzue.',
	'CheckMimetype'				=> 'Egiaztatu MIME mota:',
	'CheckMimetypeInfo'			=> 'Nabatzailaile batzuek engainatu daitezke igotako fitxategiei mimetype okerra dagokela usteko. Aukera honek horrelako fitxategiak, hori eragiten dutenak izateko oso probableak, baztertzea ziurtatzen du.',
	'SvgSanitizer'				=> 'SVG garbitzailea:',
	'SvgSanitizerInfo'			=> 'Honek SVG fitxategiak garbitzen ditu, SVG/XML ahutasunak igotzea sazoteko.',
	'TranslitFileName'			=> 'Transliteratu fitxategien izenak:',
	'TranslitFileNameInfo'		=> 'Aplikagarria bada eta Unicode karaktererik beharrezko ez bada, gomendagarria da fitxategien izenetan karaktere alfanumerikoak bakarrik onartzea.',
	'TranslitCaseFolding'		=> 'Bihurtu fitxategien izenak minuskulak:',
	'TranslitCaseFoldingInfo'	=> 'Aukera hau eraginkorra da soilik transliterazioa aktibo dagoenean.',

	'Thumbnails'				=> 'Miniaturak',
	'CreateThumbnail'			=> 'Sortu miniatura:',
	'CreateThumbnailInfo'		=> 'Sortu miniatura egoera guztietan, ahal denetan.',
	'ImageQuality'				=> 'Irudiaren kalitatearen aurrekoizuna:',
	'ImageQualityInfo'			=> 'Miniatura eskalan jartzean erabiltzen den kalitatea. Kodeko aurrekoizun bakoitzari balioak ematen dizkiete emaitza perceptibo konparagarria ematen dutenak.',
	'MaxImageArea'				=> 'Irudiaren gehieneko azalera:',
	'MaxImageAreaInfo'			=> 'Jatorrizko irudi batek izan dezakeen pixel kopuru gehienekoa. Honek irudiaren eskalatzailearen deskonpresioaren alderako memoria erabilera muga bat ezartzen du.<br><code>-1</code> esan nahi du irudiaren tamaina egiaztatuko ez duela eskalan jartzen saiatu aurretik. <code>0</code> esan nahi du balioa automatikoki zehaztuko duela.',
	'MaxThumbWidth'				=> 'Miniaturaren gehieneko zabalera pixeletan:',
	'MaxThumbWidthInfo'			=> 'Sortutako miniaturak hemen ezarritako zabalera gaindituko ez du.',
	'MinThumbFilesize'			=> 'Miniaturaren gutxieneko fitxategi tamaina:',
	'MinThumbFilesizeInfo'		=> 'Ez sortu miniaturak honen txikiagoak diren irudientzat.',
	'MaxImageWidth'				=> 'Irudiaren tamaina mugak orrialdeetan:',
	'MaxImageWidthInfo'			=> 'Irudi batek orrialdeetan izan dezakeen gehieneko zabalera, bestela eskalatutako miniatura bat sortzen da.',

	// Deleted module
	'DeletedObjectsInfo'		=> "Kendu diren orrialdeen, berrikuspenen eta fitxategien zerrenda.\n									Kendu edo berrezarri orrialdeak, berrikuspenak edo fitxategiak datu-basean, dagozkien lerroko <em>Kendu</em>\n									edo <em>Berrezarri</em> loturaren gainean klik eginaz. (Kontu izan, ez da ezabatzeko berrespenik eskatzen!)",

	// Filter module
	'FilterSettingsInfo'		=> 'Zure Wikian automatikoki zentsuratuko diren hitzak.',
	'FilterSettingsUpdated'		=> 'Spam iragazkiaren ezarpenak eguneratu dira',

	'WordCensoringSection'		=> 'Hitzen zentsuratzea',
	'SPAMFilter'				=> 'Spam iragazkia:',
	'SPAMFilterInfo'			=> 'Spam iragazkia gaitzea',
	'WordList'					=> 'Hitzen zerrenda:',
	'WordListInfo'				=> 'Zerrenda beltzari gehitzeko hitza edo esapada <code>fragment</code> (lerroko bat)',

	// Log module
	'LogFilterTip'				=> 'Iragazki gertaerak irizpidearen arabera:',
	'LogAdvancedFilter'			=> 'Iragazki aurreratua',
	'LogLevel'					=> 'Maila',
	'LogLevelFilters'	=> [
		'1'		=> 'ez gutxiago',
		'2'		=> 'ez gehiago',
		'3'		=> 'berdina',
	],
	'LogDate'					=> 'Data',
	'LogEvent'					=> 'Gertaera',
	'LogUsername'				=> 'Erabiltzaile izena',
	'LogLevels'	=> [
		'1'		=> 'kritikoa',
		'2'		=> 'gorena',
		'3'		=> 'altua',
		'4'		=> 'ertaina',
		'5'		=> 'baxua',
		'6'		=> 'baxuena',
		'7'		=> 'arazteko',
	],

	'LogCollapse'        => 'txikitu',
	'LogExpand'          => 'zabaldu',
	'LogType'              => 'Mota',
	'LogSearch'            => 'Bilaketa',
	'LogSearchPlaceholder' => 'bilatu mezuak...',
	'LogUserId'            => 'Erabiltzailearen ID',
	'LogExactMatch'        => 'bat datorrena',
	'LogFrom'              => 'Nondik',
	'LogTo'                => 'Nora',
	'LogSupportKey'        => 'Laguntza gakoa',
	'LogContext'           => 'Testuingurua',
	'LogTarget'            => 'Helburua',
	'LogUserAgent'         => 'Erabiltzaile agentea',
	'LogReferer'           => 'Referer',
	'LogTotal'             => 'Guztira',
	'LogFilteredBy'        => 'Iragazkita honela',
	'LogClearFilter'       => 'Garbitu iragazkia',
	'LogActions'           => 'Ekintzak',
	'LogDelete'            => 'Ezabatu',
	'LogDeleteConfirm'     => 'Ezabatu erregistroko sarrera hau?',
	'LogDeleteSelected'    => 'Ezabatu hautatutakoak',
	'LogBulkAction'        => '— ekintza masikoa —',
	'LogApply'             => 'Aplikatu',
	'LogExportCSV'         => 'Esportatu CSV',
	'LogExportJSON'        => 'Esportatu JSON',
	'LogPurged'            => 'Erregistroaren taula hutsik utzi da.',
	'LogPurgedFiltered'     => 'Iragazkiaren arabera %1 erregistro sarrera ezabatu dira.',
	'LogDeleted'           => 'Erregistroko sarrera ezabatuta.',
	'LogDeletedBulk'        => '%1 erregistro sarrera ezabatu dira.',
	'LogPurgeSection'      => 'Suntsitzaileko operazioak',
	'LogPurgeWarning'      => 'Uneko ikuspegiak %1 sarrerei bat dator. Kontu handiz erabili.',
	'LogPurgeConfirm'      => 'Ulertzen dut honek erregistroko sarrerak behin betirako ezabatuko dituela',
	'LogPurgeFiltered'     => 'Garbitu iragazkiarekin bat datorrenak',
	'LogPurgeFilteredConfirm' => 'Ezabatu uneko iragazkiarekin bat datorren sarrera guztiak? Hau ezin da atzera eraman.',
	'LogPurgeAll'          => 'Garbitu ERREGISTRO OSOA',
	'LogPurgeAllConfirm'   => 'Ezabatu datu-baseko erregistroko sarrera GUZTIAK? Hau ezin da atzera eraman.',
	'LogFindRelated'       => 'Bilatu lotutako sarrerak',
	'LogNoMatch'           => 'Ez da erregistroko sarrera bat bat datorren uneko iragazkiarekin.',

	'LogMarkAll'                => 'Markatu orrialde honetako lerro guztiak',
	'LogMarkNone'               => 'Kendu marka lerro guztietatik',
	'LogSelectRow'              => 'Hautatu lerroa',

	// Massemail module
	'MassemailInfo'				=> 'Hemen mesu bat bidal dezakezue zure erabiltzaile guztiei (1) edo e-mail masiboak jasotzea gaituta duten talde jakin bateko erabiltzaile guztiei (2). Email bat bidaliko da emandako administratiboaren email helbidera, eta kopia itsusia (BCC) bidaliko zaie hartu-ideiei guztiei. Lehenetsitako ezarpena da email bakoitzeko gehienez 20 hartzaile sartzea. 20 hartzaile baino gehiago badira, email gehigarriak bidaliko dira. Jende askoko talde bati emaila bidaltzen ari bazara, izan paziar eta ez utzi orrialdea erdiz erditik. Normala da e-mail masibo batek denbora asko hartzea. Jakinaraztuko zaizue script-a amaittu denean.',
	'LogMassemail'				=> 'E-mail masivoa bidali %1 taldeari / erabiltzaileari ',
	'MassemailSend'				=> 'E-mail masivoa bidali',

	'NoEmailMessage'			=> 'Mesu bat sartu behar duzue.',
	'NoEmailSubject'			=> 'Zure mezuaren gai bat zehaztu behar duzue.',
	'NoEmailRecipient'			=> 'Erabiltzaile bat edo erabiltzaile talde bat gutxienez zehaztu behar duzue.',

	'MassemailSection'			=> 'E-mail masivoa',
	'MessageSubject'			=> 'Gaia:',
	'MessageSubjectInfo'		=> '',
	'YourMessage'				=> 'Zure mezua:',
	'YourMessageInfo'			=> 'Kontuan izan testu lauplaina bakarrik sartu dezakezuela. Markuptza guztia bidaltzean kenduko da.',

	'NoUser'					=> 'Erabiltzaile ez dago',
	'NoUserGroup'				=> 'Erabiltzaile talde ez dago',

	'SendToGroup'				=> 'Bidali taldera:',
	'SendToUser'				=> 'Bidali erabiltzaileari:',
	'SendToUserInfo'			=> 'E-mail masiboak jasotuko dituzte soilik erabiltzaileek, administratiboei beroriei informazioa eman dezaketen baimendu dieneten. Aukera hau euren erabiltzaile ezarpenetan, Jakinarazpenak atalaren azpian, eskuragarri dago.',

	// System message module
	'SystemMessageInfo'			=> '',
	'SysMsgUpdated'				=> 'Sistema mezua eguneratu da',

	'SysMsgSection'				=> 'Sistema mezua',
	'SysMsg'					=> 'Sistema mezua:',
	'SysMsgInfo'				=> 'Zure testua hemen',

	'SysMsgType'				=> 'Mota:',
	'SysMsgTypeInfo'			=> 'Mezuaren mota (CSS).',
	'SysMsgAudience'			=> 'Hartzaileen multzoa:',
	'SysMsgAudienceInfo'		=> 'Sistema mezua zein hartzaile-multzori erakusten zaion.',
	'EnableSysMsg'				=> 'Gaitu sistema mezua:',
	'EnableSysMsgInfo'			=> 'Erakutsi sistema mezua.',

	// User approval module
	'ApproveNotExists'			=> 'Mesedez, hautatu gutxienez erabiltzaile bat Ezarri botoiaren bidez.',

	'LogUserApproved'			=> 'Erabiltzailea ##%1## onartu da',
	'LogUserBlocked'			=> 'Erabiltzailea ##%1## blokeatu da',
	'LogUserDeleted'			=> 'Erabiltzailea ##%1## datu-basetik kendu da',
	'LogUserCreated'			=> 'Erabiltzaile berri bat sortu da: ##%1##',
	'LogUserUpdated'			=> 'Erabiltzailea ##%1## eguneratu da',
	'LogUserPasswordReset'		=> 'Erabiltzailearen ##%1## pasahitza behar bezala berrezarri da',

	'UserApproveInfo'			=> 'Onartu erabiltzaile berriak gunean sartu a baino lehen.',
	'Approve'					=> 'Onartu',
	'Deny'						=> 'Eman',
	'Pending'					=> 'Zain',
	'Approved'					=> 'Onartuta',
	'Denied'					=> 'Emana',

	// DB Backup module
	'BackupStructure'			=> 'Egitura',
	'BackupData'				=> 'Datuak',
	'BackupFolder'				=> 'Karpeta',
	'BackupTable'				=> 'Taula',
	'BackupCluster'				=> 'Klusterra:',
	'BackupFiles'				=> 'Fitxategiak',
	'BackupNote'				=> 'Oharra:',
	'BackupSettings'			=> 'Zehaztu nahi duzun babeskopia eskema.<br>Erro klusterra ez du eragiten global fitxategien babeskopia eta cache fitxategien babeskopia (hautatzen badira, beti osorik gorde egiten dira).<br><br><strong>Arretu</strong>: Datu-basearen informazioa galdu sazoteko erro klusterra zehaztzean, babeskopia honetako taulak ez dira egitura aldatuko, taula egitura bakarrik babeskopia egitean datuak gorde gabe egin den bezala. Taulak babeskopia formatura guztizki eraldatzeko, <em>datu-basearen babeskopia osoa egin behar duzue (egitura eta datuak), klusterra zehaztu gabe</em>.',
	'BackupCompleted'			=> 'Babeskopia eta artxibatzea amaitu du.<br>Babeskopia paketearen fitxategiak %1 azpibiztan gorde dira.<br>Deskargatzeko, erabili FTP (mantendu direktorioaren egitura eta fitxategien izenak kopiatzean).<br> Babeskopia bat berrezarri edo pakete bat kendu nahi baduzue, joan <a href="%2">Berrezarri datu-basea</a> atalera.',
	'LogSavedBackup'			=> 'Datu-basearen babeskopia gorde da: ##%1##',
	'Backup'					=> 'Babeskopia',
	'CantReadFile'				=> 'Ezin da %1 fitxategia irakurri.',

	// DB Restore module
	'RestoreInfo'				=> 'Aurkitutako babeskopia paketeetako edozein berrezurtzi edo zerbitzaritik kendu dezakezu.',
	'ConfirmDbRestore'			=> '%1 babeskopia berrezurtzi nahi duzue?',
	'ConfirmDbRestoreInfo'		=> 'Mesedez, itxoin, denbora asko har dezake honek.',
	'RestoreWrongVersion'		=> 'WackoWiki bertsio okerra!',
	'DirectoryNotExecutable'	=> '%1 direktorioa ez da exekutagarria.',
	'BackupDelete'				=> 'Ziurtatuta al zuek %1 babeskopia kendu nahi duzue?',
	'BackupDeleteInfo'			=> '',
	'RestoreOptions'			=> 'Berrezurtzeko aukera gehigarriak:',
	'RestoreOptionsInfo'		=> '* <strong>Klusteraren babeskopia</strong> berrezurtzi aurretik, helmugaratako taulak ez dira ezabatzen (babeskopia egin ez den klusterren informazioa galdu sazoteko). Horrela, berreskuratze prozesuan erregistro bikoitzak agertuko dira. Modu normalean, guztiak babeskopiako erregistroek ordezkatzen dituzte (SQL <code>REPLACE</code> erabiliz), baina kutxa hau markatuta badago, bikoitz guztiak saltzen dira (erregistroen uneko balioak mantenduz), eta gako berriak dituzten erregistroak bakarrean gehitzen dira taulara (SQL <code>INSERT IGNORE</code>).<br><strong>Oharra</strong>: Gunearen babeskopia osoa berrezarritzean, aukera honek ez du baliorik.<br><br>** Babeskopiak erabiltzaile fitxategiak badituzte (globalak eta orrialdekoak, cache fitxategiak, eta abar), modu normalean, izen bereko fitxategi existenten ordezkatzen dituzte eta berrezarritzean direktorio berean jartzen dira. Aukera honek fitxategien uneko kopia gorde eta babeskopiatik fitxategi berriak bakarrik berrezurtzi ditzakezu (zerbitzorean faltan daudenak).',
	'IgnoreDuplicatedKeysNr'	=> 'Ignoratu bikoiztutako taula gakoak (ez ordezkatu)',
	'IgnoreSameFiles'			=> 'Ignoratu fitxategi bereak (ez gainidatzi)',
	'NoBackupsAvailable'		=> 'Ez dago babeskopiarik eskuragarri.',
	'BackupEntireSite'			=> 'Gune osoa',
	'BackupRestored'			=> 'Babeskopia berrezurtuta da, laburpenerako txosten bat behean erantsita dago. Babeskopia pakete hau ezabatzeko, klik egin',
	'BackupRemoved'				=> 'Hautatutako babeskopia behar bezala kendu da.',
	'LogRemovedBackup'			=> 'Datu-basearen babeskopia kendu da: ##%1##',

	'DbEngineInvalid'			=> 'Datu-basearen motorra baliogabea, %1 espero zen',
	'RestoreStarted'			=> 'Berrezkuratzea hasi da',
	'RestoreParameters'			=> 'Honako parametroak erabiliz',
	'IgnoreDuplicatedKeys'		=> 'Ignoratu bikoiztutako gakoak',
	'IgnoreDuplicatedFiles'		=> 'Ignoratu bikoiztutako fitxategiak',
	'SavedCluster'				=> 'Gordetako klusterra',
	'DataProtection'			=> 'Datuen babesa - %1 baztertuta',
	'AssumeDropTable'			=> 'Onartu %1',
	'RestoreSQLiteDatabase'		=> 'SQLite datu-basea berrezurtzen',
	'SQLiteDatabaseRestored'	=> 'Datu-basea behar bezala berrezarri da honatik:',
	'RestoreTableStructure'		=> 'Taularen egitura berrezurtzen',
	'RunSqlQueries'				=> 'Exekutatu SQL instrukzioak:',
	'CompletedSqlQueries'		=> 'Amaitu da. Prozesatutako instrukzioak:',
	'NoTableStructure'			=> 'Taulen egitura gorde ez zen - saltatu',
	'RestoreRecords'			=> 'Berrezurtzi taulen edukiak',
	'ProcessTablesDump'			=> 'Deskargatu eta prozesatu taulen isurtzeak',
	'Instruction'				=> 'Instrukzioa',
	'RestoredRecords'			=> 'erregistroak:',
	'RecordsRestoreDone'		=> 'Amaitu da. Sarrera guztira:',
	'SkippedRecords'			=> 'Datuak ez dira gorde - saltatu',
	'RestoringFiles'			=> 'Fitxategiak berrezurtzen',
	'DecompressAndStore'		=> 'Deskonprimitu eta gorde direktorioen edukiak',
	'HomonymicFiles'			=> 'izen bereko fitxategiak',
	'RestoreSkip'				=> 'saltatu',
	'RestoreReplace'			=> 'ordezkatu',
	'RestoreFile'				=> 'Fitxategia:',
	'RestoredFiles'				=> 'berrezurtuta:',
	'SkippedFiles'				=> 'saltatuta:',
	'FileRestoreDone'			=> 'Amaitu da. Fitxategi guztira:',
	'FilesAll'					=> 'guztiak:',
	'SkipFiles'					=> 'Fitxategiak ez dira gorde - saltatu',
	'RestoreDone'				=> 'BERREZKURATZEA AMAITU DA',

	'BackupCreationDate'		=> 'Sorreraren data',
	'BackupPackageContents'		=> 'Paketearen edukiak',
	'BackupRestore'				=> 'Berrezurtzu',
	'BackupRemove'				=> 'Kendu',
	'RestoreYes'				=> 'Bai',
	'RestoreNo'					=> 'Ez',
	'LogDbRestored'				=> 'Datu-basearen ##%1## babeskopia berrezurtuta da.',

	'BackupArchived'			=> '%1 babeskopia artxibatu da.',
	'BackupArchiveExists'		=> '%1 babeskopia artxiboa jada existitzen da.',
	'LogBackupArchived'			=> '##%1## babeskopia artxibatu da.',

	// User module
	'UsersInfo'					=> 'Hemen zure erabiltzaileen informazioa eta aukera zehatz batzuk alda dezakezu.',

	'UsersAdded'				=> 'Erabiltzailea gehituta',
	'UsersDeleteInfo'			=> 'Ezabatu erabiltzailea:',
	'EditButton'				=> 'Editatu',
	'UsersAddNew'				=> 'Gehitu erabiltzaile berria',
	'UsersDelete'				=> 'Ziurtatuta al zuek %1 erabiltzailea kendu nahi duzue?',
	'UsersDeleted'				=> '%1 erabiltzailea datu-basetik ezabatuta.',
	'UsersRename'				=> 'Izen aldatu %1 erabiltzaileari honela',
	'UsersRenameInfo'			=> '* Oharra: Aldaketak erabiltzaile hura esleituta duten orrialde guztiak ukituko ditu.',
	'UsersUpdated'				=> 'Erabiltzailea behar bezala eguneratu da.',

	'UserIP'					=> 'IP',
	'UserSignuptime'			=> 'Erregistratzeko ordua',
	'UserActions'				=> 'Ekintzak',
	'NoMatchingUser'			=> 'Ez dago irizpideak betetzen dituzten erabiltzailerik',

	'UserAccountNotify'			=> 'Jakinarazi erabiltzailea',
	'UserNotifySignup'			=> 'jakinarazi erabiltzaileari kontu berria',
	'UserVerifyEmail'			=> 'ezarri emailaren berrespen tokena eta gehitu emailaren egiaztapenerako lotura',
	'UserReVerifyEmail'			=> 'Berriro bidali emailaren berrespen tokena',

	// Groups module
	'GroupsInfo'				=> 'Panel honetatik zure erabiltzaile talde guztiak kudea ditzakezu. Talde existentak ezabatu, sortu eta editatu ditzakezu. Gainera, talde buruzak hautatu, taldearen irekia/ezaguna/itxita egoera alda dezakezu, eta taldearen izena eta deskribapena ezarri ditzakezu.',

	'LogMembersUpdated'			=> 'Erabiltzaile taldeen kideak eguneratu dira',
	'LogMemberAdded'			=> '##%1## kidea ##%2## taldera gehitu da',
	'LogMemberRemoved'			=> '##%1## kidea ##%2## taldetik kendu da',
	'LogGroupCreated'			=> 'Talde berri bat sortu da: ##%1##',
	'LogGroupRenamed'			=> '##%1## taldea ##%2## izenera aldatu da',
	'LogGroupRemoved'			=> '##%1## taldea kendu da',

	'GroupsMembersFor'			=> 'Taldearen kideak',
	'GroupsDescription'			=> 'Deskribapena',
	'GroupsModerator'			=> 'Moderatzailea',
	'GroupsOpen'				=> 'Ireki',
	'GroupsActive'				=> 'Aktibo',
	'GroupsTip'					=> 'Egin klik taldea editatzeko',
	'GroupsUpdated'				=> 'Taldeak eguneratu dira',
	'GroupsAlreadyExists'		=> 'Talde hau jada existitzen da.',
	'GroupsAdded'				=> 'Taldea behar bezala gehitu da.',
	'GroupsRenamed'				=> 'Taldea behar bezala berrizendatu da.',
	'GroupsDeleted'				=> '%1 taldea eta hari lotutako orrialde guztiak datu-basean ezabatu dira.',
	'GroupsAdd'					=> 'Gehitu talde berri bat',
	'GroupsRename'				=> 'Berrizendatu %1 taldea honela',
	'GroupsRenameInfo'			=> '* Oharra: aldaketa talde horri esleitutako orrialde guztiei eragingo die.',
	'GroupsDelete'				=> 'Ziurtuta zauzue %1 taldea kendu nahi duzula?',
	'GroupsDeleteInfo'			=> '* Oharra: aldaketa talde horri esleitutako kide guztiei eragingo die.',
	'GroupsIsSystem'			=> '%1 taldea sistemari dagokio eta ezin da kendu.',
	'GroupsStoreButton'			=> 'Gorde taldeak',
	'GroupsEditInfo'			=> 'Talde zerrenda editatzeko, hautatu radio botoia.',

	'GroupAddMember'			=> 'Gehitu kidea',
	'GroupRemoveMember'			=> 'Kendu kidea',
	'GroupAddNew'				=> 'Gehitu taldea',
	'GroupEdit'					=> 'Editatu taldea',
	'GroupDelete'				=> 'Kendu taldea',

	'MembersAddNew'				=> 'Gehitu kide berria',
	'MembersAdded'				=> 'Kide berria taldera behar bezala gehitu da.',
	'MembersRemove'				=> 'Ziurtuta zauzue %1 kidea kendu nahi duzula?',
	'MembersRemoved'			=> 'Kidea taldetik kendu da.',

	// Statistics module
	'DbStatSection'				=> 'Datu-basearen estatistikak',
	'DbTable'					=> 'Taula',
	'DbRecords'					=> 'Erregistroak',
	'DbSize'					=> 'Tamaina',
	'DbIndex'					=> 'Indizea',
	'DbTotal'					=> 'Guztira',

	'FileStatSection'			=> 'Fitxategi sistemaren estatistikak',
	'FileFolder'				=> 'Karpeta',
	'FileFiles'					=> 'Fitxategiak',
	'FileSize'					=> 'Tamaina',
	'FileTotal'					=> 'Guztira',

	// Sysinfo module
	'SysInfo'					=> 'Bertsio informazioa:',
	'SysParameter'				=> 'Parametroa',
	'SysValues'					=> 'Balioak',

	'WackoVersion'				=> 'WackoWiki',
	'LastWackoUpdate'			=> 'Azken eguneraketa',
	'ServerOS'					=> 'OS',
	'ServerName'				=> 'Zerbitzariaren izena',
	'WebServer'					=> 'Web zerbitzaria',
	'HttpProtocol'				=> 'HTTP protokoloa',
	'DbVersion'					=> 'Datu-basea',
	'SqlModesGlobal'			=> 'SQL modu globalak',
	'SqlModesSession'			=> 'Saioiko SQL moduak',
	'IcuVersion'				=> 'ICU',
	'PhpVersion'				=> 'PHP',
	'MemoryLimit'				=> 'Memoria',
	'UploadFilesizeMax'			=> 'Igotako fitxategiaren gehienezko tamaina',
	'PostMaxSize'				=> 'POSTaren gehienezko tamaina',
	'MaxExecutionTime'			=> 'Gehienezko exekuzio denbora',
	'SessionPath'				=> 'Saioaren bidea',
	'PhpDefaultCharset'			=> 'PHP lehenetsitako karaktere multzoa',
	'GZipCompression'			=> 'GZip konpresioa',
	'PhpExtensions'				=> 'PHP hedapenak',
	'ApacheModules'				=> 'Apache moduluak',

	// DB repair module
	'DbRepairSection'			=> 'Konpondu datu-basea',
	'DbRepair'					=> 'Konpondu datu-basea',
	'DbRepairInfo'				=> 'Script honek datu-baseko arazo ohikoen batzuk bilatu eta konpontu ditzake automatikoki. Konponduak denbora asko izan dezake, beraz, pazientziar izan zu.',

	'DbOptimizeRepairSection'	=> 'Konpondu eta optimizatu datu-basea',
	'DbOptimizeRepair'			=> 'Konpondu eta optimizatu datu-basea',
	'DbOptimizeRepairInfo'		=> 'Script honek datu-basea optimizatzen saiatu dezake ere. Honek zenbait egoziran errendimendua hobetzen du. Datu-basea konpontzeak eta optimizatzeak denbora luzea izan dezake eta datu-basea optimizatzen bitartean blokeatuta egongo da.',

	'TableOk'					=> '%1 taula ondo dago.',
	'TableNotOk'				=> '%1 taula ez dago ondo. Honako errorea ematen du: %2. Script honek taula hau konpontzen saiatuko da&hellip;',
	'TableRepaired'				=> '%1 taula behar bezala konpondu da.',
	'TableRepairFailed'			=> 'Huts egin du %1 taula konpontzen. <br>Errorea: %2',
	'TableAlreadyOptimized'		=> '%1 taula dagoeneko optimizatuta dago.',
	'TableOptimized'			=> '%1 taula behar bezala optimizatu da.',
	'TableOptimizeFailed'		=> 'Huts egin du %1 taula optimizatzen. <br>Errorea: %2',
	'TableNotRepaired'			=> 'Datu-baseko arazo batzuk ezin izan dira konpontzea.',
	'RepairsComplete'			=> 'Konponketak amaitu dira',

	// Inconsistencies module
	'InconsistenciesInfo'		=> 'Erakutsi eta konpondu inkoherentzias, ezabatu edo esleitu erregistu galduak erabiltzaile / balio berri bati.',
	'Inconsistencies'			=> 'Inkoherentzias',
	'CheckDatabase'				=> 'Datu-basea',
	'CheckDatabaseInfo'			=> 'Datu-baseko erregistu inkoherentziak bilatzen ditu.',
	'CheckFiles'				=> 'Fitxategiak',
	'CheckFilesInfo'			=> 'Utandako fitxategiak bilatzen ditu, fitxategi taulako erreferentziarik ez dutenak.',
	'Records'					=> 'Erregistroak',
	'InconsistenciesNone'		=> 'Datu inkoherentziarik ez da aurkitu.',
	'InconsistenciesDone'		=> 'Datu inkoherentziak konpondu dira.',
	'InconsistenciesRemoved'	=> 'Inkoherentziak kendu dira',
	'Check'						=> 'Egiaztatu',
	'Solve'						=> 'Konpondu',

	// Bad Behaviour module
	'BbInfo'					=> 'Webeko sarbide gogoartezinak detektatzen eta blokeatzen ditu, spambot automatikoen sarbidea uko egiten die.<br>Xehetasun gehiagorako, mesedez, bisita ezazu %1 hasierako orrialdea.',
	'BbEnable'					=> 'Gaitu Bad Behaviour:',
	'BbEnableInfo'				=> 'Gainerako ezarpen guztiak %1 konfigurazio karpetan alda daitezke.',
	'BbStats'					=> 'Bad Behaviour-ek azken 7 egunean %1 sarbide saiakera blokeatu ditu.',

	'BbSummary'					=> 'Laburpena',
	'BbLog'						=> 'Erregistroa',
	'BbSettings'				=> 'Ezarpenak',
	'BbWhitelist'				=> 'Zabalpen-zerrenda',

	// --> Log
	'BbHits'					=> 'Bisitak',
	'BbRecordsFiltered'			=> '%1 erregistro erakusten, %2 erregistroen multzotik, honela filtratuta:',
	'BbStatus'					=> 'Egoera',
	'BbBlocked'					=> 'Blokeatuta',
	'BbPermitted'				=> 'Baimenduta',
	'BbIp'						=> 'IP',
	'BbGetPost'					=> 'GET/POST',
	'BbUri'						=> 'URI',
	'BbRecordsAll'				=> '%1 erregistro guztiak erakusten',
	'BbShow'					=> 'Erakutsi',
	'BbIpDateStatus'			=> 'IP/Data/Egoera',
	'BbHeaders'					=> 'Goiburuak',
	'BbEntity'					=> 'Entitatea',

	'BbSearchPlaceholder'        => 'Bilatu UA, URI, IP, host, support_key, status…',
	'BbFilterAnyCategory'        => 'Edozein kategoria',
	'BbFilterAnyMethod'          => 'Edozein metodo',
	'BbFilterAnyStatus'          => 'Edozein egoera',
	'BbFilterBlockedOnly'        => 'Blokeatutak soilik',
	'BbFilterPermittedOnly'      => 'Baimendutak soilik',
	'BbFilterApply'              => 'Aplikatu',
	'BbFilterClear'              => 'Garbitu filtroak',
	'BbChipSearch'               => 'Bilatu',
	'BbChipCategory'             => 'Kategoria',
	'BbChipMethod'               => 'Metodoa',
	'BbChipStatus'               => 'Egoera',
	'BbChipRemove'               => 'Kendu filtro hau',
	'BbFilterByCategory'         => 'Filtratu kategoria honen arabera',
	'BbSearchBySupportKey'       => 'Bilatu support_key hau',

	// === Check flag (operator-marked records, exempt from autodelete) ===
	'BbFilterAnyCheck'         => 'Edozein egiaztatze egoera',
	'BbFilterCheckedOnly'      => 'Egiaztatutak soilik',
	'BbFilterUncheckedOnly'    => 'Egiaztatu gabeak soilik',
	'BbChipCheck'              => 'Egiaztatze egoera',
	'BbChecked'                => 'egiaztatuta',
	'BbUnchecked'              => 'egiaztatu gabe',
	'BbActionCheck'            => 'egiaztatu',
	'BbActionUncheck'          => 'desegin egiaztatzea',
	'BbRowChecked'             => 'Erregistroaren sarrera egiaztatutzat markatu da',
	'BbRowUnchecked'           => 'Erregistroaren sarrera markak kendu dira',
	'BbRowCheckedHint'         => 'Erregistro hau egiaztatuta dago — garbitze automatikoaren salbuespena',
	'BbRowUncheckedHint'       => 'Markatu erregistro hau garbitze automatikoan zehar gorde dadin',
	'BbBulkCheckSelected'      => 'Markatu egiaztatutzat',
	'BbBulkUncheckSelected'    => 'Kendu egiaztatutze markak',
	'BbBulkChecked'            => '%1 sarrera egiaztatutzat markatu dira',
	'BbBulkUnchecked'          => '%1 sarreren markak kendu dira',

	// --> Whitelist
	'BbOptionsSaved'			=> 'Aukerak gorde dira.',
	'BbWhitelistHint'			=> 'Zabalpen-zerrenda desegokiak spamera ere izango duzu edo Bad Behaviour-ek erabat funtzionatzeari utz egingo dio! EZ SARTU ZABALPEN-ZERRENDAN, 100% ZIURTATUTA bada baino.',
	'BbIpAddress'				=> 'IP helbidea',
	'BbIpAddressInfo'			=> 'Zabalpen-zerrendan sartu beharreko IP helbideak edo CIDR formatuko helbide-tarteak (lerroko bat)',
	'BbUrl'						=> 'URL',
	'BbUrlInfo'					=> 'Zure web gunearen ostalariaren ondoren / batekin hasten diren URL zatiketak (lerroko bat)',
	'BbUserAgent'				=> 'Erabiltzaile-agentea',
	'BbUserAgentInfo'			=> 'Zabalpen-zerrendan sartu beharreko erabiltzaile-agentearen kateak (lerroko bat)',

	// --> Settings
	'BbSettingsUpdated'			=> 'Bad Behaviour ezarpenak eguneratu dira',
	'BbLogRequest'				=> 'HTTP eskaera erregistratzen',
	'BbLogVerbose'				=> 'Xehatua',
	'BbLogNormal'				=> 'Normala (gomendatua)',
	'BbLogOff'					=> 'Ez erregistratu (ez da gomendatua)',
	'BbSecurity'				=> 'Segurtasuna',
	'BbStrict'					=> 'Egiaztatze estruktua',
	'BbStrictInfo'				=> 'spam gehiago blokeatzen du, baina pertsona batzuk blokeatu ditzake',
	'BbOffsiteForms'			=> 'Baiestu beste web guneetako inprimakien bidaltzea',
	'BbOffsiteFormsInfo'		=> 'OpenID-rentzat beharrezkoa; jasotzen den spam handitu dezake',
	'BbHttpbl'					=> 'http:BL',
	'BbHttpblInfo'				=> 'Bad Behaviour-en http:BL ezaugarriak erabiltzeko %1 izan behar duzue',
	'BbHttpblKey'				=> 'http:BL sarbide gakoa',
	'BbHttpblThreat'			=> 'Mehatxu maila minima (25 gomendatzen da)',
	'BbHttpblMaxage'			=> 'Dataren gehienezko adina (30 gomendatzen da)',
	'BbReverseProxy'			=> 'Alderantzeko proxia / Karga balantzailea',
	'BbReverseProxyInfo'		=> 'Alderantzeko proxiaren, karga balantzailearen, HTTP azkartzailearen, eduken cachearen edo antzeko teknologia baten atzean Bad Behaviour erabiltzen ari bazara, gaitu Alderantzeko Proxi aukera.<br>Zure zerbitzariaren eta Internet publikoaren artean bi edo gehiagoko alderantzeko proxien katea baduzue, zure proxiko zerbitzari, karga balantzaile eta abar guztien IP helbide tarteen (CIDR formatuan) <em>guztiak</em> zehaztu behar dituzue. Bestela, Bad Behaviour-ek ezin izan dezake bezeroaren benetako IP helbidea zehaztu.<br>Gainera, zure alderantzeko proxiko zerbitzariek HTTP goiburu batean ezarri behar dute Interneteko bezeroaren IP helbidea, eskaera jaso dutena. Goiburua zehazten ez baduzue, %1 erabiliko da. Proxiko zerbitzari gehienek X-Forwarded-For onartzen dute jada, eta orduan proxiko zerbitzarietan gaituta dagoela ziurtatu baino ez duzue egin behar. Ohiko beste goiburu izen batzuk %2 eta %3 dira.',
	'BbReverseProxyEnable'		=> 'Gaitu alderantzeko proxia',
	'BbReverseProxyHeader'		=> 'Interneteko bezeroen IP helbidea duen goiburu',
	'BbReverseProxyAddresses'	=> 'Zure proxiko zerbitzarietarako IP helbideak edo CIDR formatuko helbide-tarteak (lerroko bat)',

	'BbBehavioral'           => 'Portaera analisia',
	'BbEnableBehavioral'     => 'Gaitu portaera analisia (tasaren anomaliak, UA/IP aldatzea)',
	'BbEnableBehavioralInfo' => 'Saio bakoitzeko eskaera ereduei jarraitzen die. Gaituta uztea segurua da.',
	'BbEnableFingerprinting' => 'Gaitu TLS/HTTP/2 hatz-markatzea (JA3, H2, goiburuen ordena)',
	'BbEnableFingerprintingInfo' => 'Hatz-marka txar ezagunak soilik blokeatzen ditu. enable_fingerprinting=true behar du. Posizio faltsuak soraraz ditzake aritzailu/proxi zaharretan.',
	'BbInspectJson'          => 'Ikuskatu JSON eskaera gorputzak erasoak bilatzeko',
	'BbInspectJsonInfo'      => 'KONTU: AJAX/JSON APIak hautsi ditu (wiki mark-upa, kode snippetak posizio faltsuak eragiten dituzte). OFF utzi.',
	'BbInspectMultipart'     => 'Ikuskatu multipart/form-data gorputzak erasoak bilatzeko',
	'BbInspectMultipartInfo' => 'KONTU: Fitxategi igotzeak hautsi ditu. OFF utzi.',

	'BbEnableClientHints'      => 'Gaitu Client Hints balidazioa',
	'BbEnableClientHintsInfo'  => 'Egiaztatu Sec-CH-UA goiburuak User-Agent-rekin alderatuz aritzailu faltsuak detektatzeko (Chrome 89+).',
	'BbEnableAgentic'          => 'Gaitu adimen artifizialeko agenteen portaera detektatzea',
	'BbEnableAgenticInfo'      => 'Detektatu AI-agenteen ereduek: pentsatu-eta-ekarri, lineazkoak ez diren bidaiak, zeharkako helburuak.',
	'BbStrictSearchEngines'    => 'Bilatzaile estruktuak',
	'BbStrictSearchEnginesInfo' => 'Aplikatu egiaztatze estruktuak egiaztatu gabeen bilatzaile bot-ei (Googlebot, Bingbot, …) bidezain bihurtzen aurretik.',
	'BbEnableDynamicIp'        => 'Gaitu dinamiko IP tarteen eskuratzea',
	'BbEnableDynamicIpInfo'    => 'Eskuratu IP tarte ofizialak Googletik, Bing-etik, OpenAI-tik, Anthropic-etik, Appletik eta abarretik (cachean 24h, zaharraren alternatiba 7 egun).',

	'BbAiCrawlers'           => 'AI krawleren kontrola',
	'BbBlockUnverifiedAi'    => 'Blokeatu egiaztatu gabeen AI krawlerak',
	'BbBlockUnverifiedAiInfo' => 'DNS/IP egiaztapena gainditzen ez duten AI krawlerak blokeatzen ditu (faltsututako botak).',
	'BbStrictAi'             => 'AI modu estruktua (blokeatu ere egiaztatutako baina baimenduta ez den AI)',
	'BbStrictAiInfo'         => 'Baimendutako zerrendan ez dauden AI krawler GUZTIAK blokeatzen ditu, egiaztatuta egon arren.',
	'BbAllowedAiCrawlers'    => 'Baimendutako AI krawler tokenak (lerroko bat)',
	'BbAllowedAiCrawlersInfo' => 'Tokenak: GPTBot, ClaudeBot, Google-Extended, PerplexityBot, Meta-ExternalAgent, Applebot-Extended, CCBot, ia_archiver',

	'BbDnsbl'                => 'DNSBL / http:BL',
	'BbDnsblEnabled'         => 'Gaitu DNSBL egiaztatzeak',
	'BbDnsblLists'           => 'DNSBL zerrendak (lerroko bat)',
	'BbDnsblListsInfo'       => 'Lehenetsia: zen.spamhaus.org, bl.spamcop.net',

	'BbRateLimits'           => 'Tasa mugatzea',
	'BbRateLimitEnabled'     => 'Gaitu tasa mugatzea',
	'BbRateGlobalRequests'   => 'Leiho bakoitzeko eskaera globalak',
	'BbRateGlobalWindow'     => 'Leiho globala (segundoak)',
	'BbRatePerMinuteRequests'=> 'Minutoko eskaerak',
	'BbRatePerMinuteWindow'  => 'Minutoko leihoa (segundoak)',
	'BbRatePostRequests'     => 'Leiho bakoitzeko POST eskaerak',
	'BbRatePostWindow'       => 'POST leihoa (segundoak)',
	'BbRateLoginRequests'    => 'Leiho bakoitzeko saio eskaerak',
	'BbRateLoginWindow'      => 'Saio leihoa (segundoak)',

	'BbChallenge'            => 'Erronka sistema',
	'BbChallengeEnabled'     => 'Gaitu erronkak',
	'BbChallengeProvider'    => 'Erronka hornitzailea',
	'BbChallengeSiteKey'     => 'Gune gakoa',
	'BbChallengeSecretKey'   => 'Gako gordea',
	'BbRecaptchaMinScore'    => 'reCAPTCHA v3 gutxienezko puntua',

	'BbPerformance'          => 'Errendimendua',
	'BbSkipExtensions'       => 'Saltatu hedapenak (lerroko bat)',
	'BbSkipPaths'            => 'Saltatu bidearen aurrezeneak (lerroko bat)',

	'BbGeoip'                => 'GeoIP / ASN blokeatzea',
	'BbGeoipEnabled'         => 'Gaitu GeoIP bilaketak',
	'BbGeoipDbPath'          => 'MaxMind DB bidea',
	'BbBlockedCountries'     => 'Blokeatutako herrialdeak (ISO kodiak, lerroko bat)',
	'BbBlockedAsns'          => 'Blokeatutako ASNak (lerroko bat)',

	'BbBlockPage'                  => 'Blokeatze orrialdea',
	'BbShowDetailedBlockPage'      => 'Erakutsi blokeatzeko orrialde xehatua',
	'BbShowDetailedBlockPageInfo'  => 'Erakutsi arrazaia, eskaeraren URIa eta laguntza gako teknikoa blokeatzeko orrialdean. Produkzioarentzat gomendatzen da.',
	'BbShowContactInfo'            => 'Erakutsi kontaktu informazioa blokeatzeko orrialdean',
	'BbShowContactInfoInfo'        => 'Erakutsi administratzailearen helbide elektronikoa blokeatzeko orrialdean (blokeatzeko orrialde xehatua gaituta dagoenean bakarrik du eragina).',
	'BbSettingsSaveFailed'         => 'Huts egin du Bad Behaviour ezarpenak gorde',

	// === Basic section ===
	'BbBasicSection'      => 'Oinarrizko ezarpenak',
	'BbAdvancedSection'   => 'Aurreratutako ezarpenak',
	'BbAdvancedHint'      => 'Operadore gehienek ez dituzte hauek aldatu beharrik.',

	// === Basic knobs ===
	'BbPreset'            => 'Boten aurrezena',
	'BbPresetInfo'        => 'Zein bot ezagutu. "minimal" (lehenetsia) da azkarrena; "full" da zorrotzena.',
	'BbStrictness'        => 'Blokeatzeko jarrera',
	'BbStrictnessInfo'    => 'monitor-only-k erregistratzen du, baina ez du ezer blokeatzen; normalak egiaztatutako erasotzaileak blokeatzen ditu; estruktuak oldarka blokeatzen ditu.',
	'BbLoggingMode'       => 'Erregistratzea',
	'BbLoggingModeInfo'   => 'Normala (gomendatua), Xehatua (eskaera bakoitza erregistratzen du), Ez',
	'BbLogModeNormal'     => 'Normala',
	'BbLogModeVerbose'    => 'Xehatua',
	'BbLogModeOff'        => 'Ez',
	'BbBehindProxy'       => 'Gunea alderantzeko proxiaren edo CDN baten atzean dago',
	'BbBehindProxyInfo'   => 'Gaitu Cloudflare, AWS, GCP, Fastly eta abarren atzean badago. Aurreratuan, proxyko IP tarteak gehitu behar dituzue — horiek gabe ezin da bezeroen benetako IPak zehaztu.',

	// === Advanced section headers ===
	'BbAdvCore'           => 'Oina',
	'BbAdvReverseProxy'   => 'Alderantzeko proxia',
	'BbAdvAiCrawlers'     => 'AI krawlerak',
	'BbAdvBotCategories'  => 'Boten kategoriak',
	'BbAdvDnsVerification'=> 'DNS egiaztapena',
	'BbAdvRateLimits'     => 'Tasa mugatzea',
	'BbAdvHeadDetection'  => 'HEAD eskaeren detektatzea',
	'BbAdvAssetScraping'  => 'Edukiak eskuratzeen detektatzea',
	'BbAdvDynamicIp'      => 'Dinamiko IP tarteak',
	'BbAdvOnDemandRefresh'=> 'Eskaeraren arabera IP eguneratzea',
	'BbAdvHttpbl'         => 'Project Honeypot http:BL',
	'BbAdvDnsbl'          => 'DNSBL',
	'BbAdvChallenge'      => 'Erronka / CAPTCHA',
	'BbAdvPerformance'    => 'Errendimendua',
	'BbAdvGeoip'          => 'GeoIP / ASN blokeatzea',
	'BbAdvFingerprints'   => 'TLS / HTTP/2 hatz-markak',
	'BbAdvCustomRules'    => 'Arau pertsonalizatuak',
	'BbAdvBlockPage'      => 'Blokeatze orrialdea',

	// === on_demand_ip_refresh cloud providers ===
	'BbCloudProviderAws'        => 'AWS',
	'BbCloudProviderCloudflare' => 'Cloudflare',
	'BbCloudProviderFastly'     => 'Fastly',
	'BbCloudProviderGcp'        => 'Google Cloud',
	'BbCloudProvidersInfo'      => 'Muga ez-eskaeraren arabera IP eguneraketa hornitzaile zehatzetara. Hutsik = lau guztiak.',

	// === Log retention ===
	'BbAdvLogRetention'              => 'Erregistroen atxikimena',
	'BbLogRetentionEnabled'          => 'Gaitu erregistroen garbitze automatikoa',
	'BbLogRetentionEnabledInfo'      => 'Aldizkakoan ezabatu atxikimendu leihotik zaharragoko erregistro lerroak. Cron sarbiderik ez duten guneentzat gomendatzen da.',
	'BbLogRetentionMaxAgeDays'       => 'Atxikimendu leihoa (egunak)',
	'BbLogRetentionMaxAgeDaysInfo'   => 'Honi baina zaharragoko lerroak ezabatzen dira. Lehenetsia: 7. Balio ohikoak: 7, 14, 30, 90.',
	'BbLogRetentionMaxRows'          => 'Gehienezko lerro kopurua (0 = mugarik gabe)',
	'BbLogRetentionMaxRowsInfo'      => 'Ezarrita badago, taula tamaina honi baino handiagoa denean lerro zaharrenak ezabatzen dira, adinari begiratu gabe. Trafiko handiko guneentzat baliagarria da.',
	'BbLogRetentionProbability'       => 'Probabilitatearen izanitza (N-ren 1)',
	'BbLogRetentionProbabilityInfo'   => 'N eskaeren 1-k zahartasun atalpea egiaztatzen du. Handiagoa = DB karga gutxiago. Lehenetsia: 1000.',
	'BbLogRetentionMinInterval'      => 'Garbitzeen arteko gutxienezko tartea (segundoak)',
	'BbLogRetentionMinIntervalInfo'  => 'Garbitze maiztasunaren beheko muga. Lehenetsia: 21600 (6h).',
	'BbLogRetentionLockTtl'          => 'Garbitze lockaren TTL-a (segundoak)',
	'BbLogRetentionLockTtlInfo'      => 'Zenbat denbora mantentzen den garbitze mutexea. Lehenetsia: 600 (10 min).',

	// === misc new fields ===
	'BbDnsVerificationEnabled'  => 'Gaitu DNS egiaztapena',
	'BbDnsVerificationInfo'     => 'Egiaztatu boten eskaerak (adib. Googlebot) alderantzeko DNS bilaketaren bidez. Faltsututako botak atzematzen ditu.',
	'BbDnsTimeoutMs'            => 'DNS bilaketaren time-out-a (ms)',
	'BbDnsPositiveTtl'          => 'Positiboaren cache TTL-a (segundoak)',
	'BbDnsNegativeTtl'          => 'Negatiboaren cache TTL-a (segundoak)',
	'BbDnsRequireForward'       => 'Eman beharrezko forward-confirm-a (PTR + A erregistroaren bat etortzea)',
	'BbDnsRequireForwardInfo'   => 'PTR faltsutzea atzematzen du, baina latentzia eta IPv6 FP arriskua gehitzen ditu.',

	'BbHeadRefererExemptPaths'  => 'HEAD salbuespen bideak (lerroko bat)',
	'BbHeadRefererExemptInfo'   => 'Bideak non HEAD eskaera Referer gabe legitimoa den (adib. /api/, /wp-json/).',

	'BbAssetExtensionsLabel'    => 'Babesteko eduki hedapenak (lerroko bat)',
	'BbAssetExtensionsInfo'     => 'Orrialdeak kargatu gabe zuzenean eskuratzen diren fitxategi motak zehatzen ditu.',

	'BbOnDemandBotIds'          => 'Eguneratu beharreko boten IDak (hutsik = guztiak)',
	'BbOnDemandBotIdsInfo'      => 'Mugatu eguneraketa zehatutako botetara. Utzi hutsik erregistratutako bot guztiak eguneratzeko.',
	'BbOnDemandProbability'     => 'Probabilitatearen izanitza (N-ren 1)',
	'BbOnDemandMinAge'          => 'Cacheren gutxienezko adina (segundoak)',
	'BbOnDemandLockTtl'         => 'Lockaren TTL-a (segundoak)',
	'BbOnDemandCacheTtl'        => 'Cacheren TTL-a (segundoak)',
	'BbOnDemandFeedTimeout'     => 'Feedaren eskuratze time-out-a (segundoak)',

	'BbDynamicIpTtl'            => 'Cacheren TTL-a (segundoak)',
	'BbDynamicIpFeeds'          => 'Eguneratu beharreko feedak (lerroko bat)',

	// === Time-window selector / dashboards ===
	'BbLastSeen'             => 'Azkena ikusi da',
	'BbSeverity'             => 'Larritasuna',
	'BbStatusBreakdown'      => 'Egoeren banaketa',
	'BbBotBreakdown'         => 'Boten banaketa',
	'BbTopBlocked'           => 'UKU handiko IP ukoak',
	'BbGeoSummary'           => 'Geografiko laburpena',
	'BbCountry'              => 'Herrialdea',
	'BbAsn'                  => 'ASN',
	'BbVerifiedPct'          => 'Egiaztatutako %',
	'BbNoData'               => 'Aukeratutako leihorako daturik ez dago',
	'BbCategory'             => 'Kategoria',
	'BbResponseTime'         => 'Erantzuna emateko denbora',
	'BbDateCol'              => 'Ordua / IP / Egoera',
	'BbSelectRow'            => 'Hautatu lerroa',

	// === Active-filter chips ===
	'BbChipSlow'             => 'Mantsoak soilik',
	'BbChipDate'             => 'Data tartea',
	'BbChipResolved'         => 'Konponduta',
	'BbChipStatusCode' => 'Egoera kodea',
	'BbChipIp'         => 'IP',
	'BbChipUa'         => 'UA',
	'BbChipUri'        => 'URI',
	'BbChipJa3'        => 'JA3',
	'BbChipAsn'        => 'ASN',
	'BbChipCountry'    => 'Herrialdea',

	// === Manage view additions ===
	'BbViewHeaders'          => 'Ikusi goiburuak',
	'BbViewBody'             => 'Ikusi gorputza',
	'BbViewContentLabel'     => 'Edukoa',
	'BbViewModeFull'         => 'Osorea (beti erakusten da)',
	'BbViewModeTeaser'       => 'Aurrepuru (egin klik zabaldu)',
	'BbViewModeHidden'       => 'Ezkutatuta (erakutsi eskatuz gero)',
	'BbHide'                 => 'ezkutatu',
	'BbChars'                => 'karaktere',

	// === Custom rules ===
	'BbCustomRules'                => 'Arau pertsonalizatuak',
	'BbCustomRulesLabel'           => 'Arau pertsonalizatuak (JSON objektu bat lerroko)',
	'BbCustomRulesInfo'            => 'Errenkada bakoitza JSON objektu bat da, giltz hauek dituz: type (ip|ua_regex|ua_contains|asn|country|header), value, action (allow|block|challenge|log) eta id. Adibidea: {"type":"ua_regex","value":"/Googlebot/i","action":"log","id":"audit_googlebot"}',

	// === Body scan ===
	'BbBodyScanSkipFields'         => 'Gorputz eskaneatzean saltatu beharreko eremuak',
	'BbBodyScanSkipFieldsInfo'     => 'Eremu izen bat lerroko. Zerrendatutako eremuak saltatzen dira SQL/XSS gorputz ikuskatzean.',

	// === Advanced filters ===
	'BbAdvancedFilters'     => 'Aurreratutako filtroak',
	'BbDateFrom'            => 'Noiztik',
	'BbDateTo'              => 'Noiz arte',
	'BbJa3'                 => 'JA3 hash-a',
	'BbSlowOnly'            => 'Mantso eskaerak soilik (>1s)',

	// === Resolved workflow ===
	'BbResolvedActive'      => 'Aktiboak soilik',
	'BbResolvedOnly'        => 'Konpondutak soilik',
	'BbResolvedAll'         => 'Aktiboak + konpondutak',
	'BbResolved'            => 'konponduta',
	'BbActionResolve'       => 'konpondu',
	'BbActionUnresolve'     => 'desegin konpondu',
	'BbRowResolved'         => 'Erregistroaren sarrera konpondutzat markatu da',
	'BbRowUnresolved'       => 'Erregistroaren sarrera konpondu gabeatzat markatu da',

	// === Bulk actions ===
	'BbBulkDeleteSelected'      => 'Ezabatu hautatutakoak',
	'BbBulkWhitelistSelected'   => 'Sartu IPak zabalpen-zerrendan',
	'BbBulkResolveSelected'     => 'Markatu konpondutzat',
	'BbBulkUnresolveSelected'   => 'Markatu konpondu gabeatzat',
	'BbBulkHint'                => 'Aurr-markatu lerroak, gero egin klik ekintza baten.',
	'BbNoItemsSelected'         => 'Ezer hautatu ez da',
	'BbBulkDeleted'             => '%1 erregistro sarrera ezabatu dira',
	'BbBulkWhitelisted'         => '%1 IP zabalpen-zerrendan gehitu dira',
	'BbBulkResolved'            => '%1 sarrera konpondutzat markatu dira',
	'BbBulkUnresolved'          => '%1 sarrera konpondu gabeatzat markatu dira',
	'BbMarkAll'                 => 'Markatu orrialde honetako lerro guztiak',
	'BbMarkNone'                => 'Kendu lerro guztien markak',

	'BbBulkFailed'              => 'Ezin izan da hautatutako lerroak eguneratzea. Egiaztatu datu-basea edo saiatu berriro.',
	'BbBulkWhitelistedNone'     => 'Ez da IP berririk gehitu — hautatutako IP guztiak jada zabalpen-zerrendan zeuden.',

	// === Verified badge ===
	'BbVerified'             => 'egiaztatuta',
	'BbUnverified'           => 'egiaztatu gabe',

	// === ResultCode enum mapping (BbStatus_<code>) ===
	'BbStatus_allowed'                    => 'Eskaera baimenduta',
	'BbStatus_blocked.bot'                => 'Ezagunaren bot blokeatuta',
	'BbStatus_blocked.ai_crawler'         => 'AI krawler blokeatuta',
	'BbStatus_blocked.seo_crawler'        => 'SEO krawler blokeatuta',
	'BbStatus_blocked.malicious_ua'       => 'User-Agent maliziozoa',
	'BbStatus_blocked.attack_pattern'     => 'Erasoaren karga detektatuta',
	'BbStatus_blocked.dnsbl'              => 'DNSBL bat etorri',
	'BbStatus_blocked.httpbl'             => 'http:BL bat etorri',
	'BbStatus_blocked.behavioral'         => 'Portaera anomalia',
	'BbStatus_blocked.fingerprint'        => 'Hatz-marka txarra',
	'BbStatus_blocked.rate_limit'         => 'Tasa muga gaindituta',
	'BbStatus_blocked.custom_rule'        => 'Aru pertsonalizatuaren bat etorri',
	'BbStatus_blocked.geoip'              => 'GeoIP blokeatzea',
	'BbStatus_blocked.residential_proxy'  => 'Bizitzako proxia blokeatuta',
	'BbStatus_challenge.required'         => 'Erronka beharrezkoa',
	'BbStatus_challenge.failed'           => 'Erronkak huts egin du',
	'BbStatus_error.internal'             => 'Barneko errorea',
	'BbStatus_error.configuration'        => 'Konfigurazio errorea',

	// === Time-window tabs ===
	'BbWindow24h' => 'Azken 24 orduak',
	'BbWindow7d'  => 'Azken 7 egunak',
	'BbWindow30d' => 'Azken 30 egunak',
	'BbWindowAll' => 'Denbora guztian',

	// === Preset dropdown ===
	'BbPresetMinimal'        => 'Minimala (lehenetsia)',
	'BbPresetFull'           => 'Ospea',
	'BbPresetVerifiedOnly'   => 'Egiaztatutak soilik',
	'BbPresetNoAi'           => 'AI-rik gabe',
	'BbPresetNoSeo'          => 'SEO-rik gabe',
	'BbPresetEuOnly'         => 'Europar Batasuna baino gabe',
	'BbPresetHumanOnly'      => 'Gizakiek soilik',
	'BbPresetCustom'         => 'Pertsonalizatua',

	// === Strictness dropdown ===
	'BbStrictnessMonitorOnly' => 'Soikapen soilik',
	'BbStrictnessNormal'      => 'Normala',
	'BbStrictnessStrict'      => 'Estruktua',

	// === Challenge provider dropdown ===
	'BbChallengeProviderBuiltin'   => 'Barnekoa (PoW)',
	'BbChallengeProviderHcaptcha'  => 'hCaptcha',
	'BbChallengeProviderRecaptcha' => 'reCAPTCHA v3',
	'BbChallengeProviderTurnstile' => 'Cloudflare Turnstile',

	// === Head Request Detection (newly translated form labels) ===
	'BbEnableHeadRequest'        => 'Gaitu HEAD eskaeren detektatzea',
	'BbHeadRequireReferer'       => 'Eman beharrezko Referer HEAD eskaeretan',
	'BbHeadFloodThreshold'       => 'Urruntze atalpea (saio bakoitzeko)',
	'BbHeadProbeThreshold'       => 'Sondatze atalpea (IP bakoitzeko / 5min)',

	// === Asset Scraping (newly translated form labels) ===
	'BbEnableAssetScraping'        => 'Gaitu edukiak eskuratzeen detektatzea',
	'BbAssetNoRefererThreshold'    => 'Referer gabeko atalpea (IP bakoitzeko / orduro)',
	'BbAssetOnlySessionThreshold'  => 'Eduki bakarrik saioaren atalpea',
	'BbAssetPatternThreshold'      => 'Jarraitutasun ereduaren atalpea (IP bakoitzeko / 5min)',

	// === Dynamic IP Ranges ===
	'BbEnableDynamicIpRanges' => 'Gaitu dinamiko IP tarteak',

	// === On-demand IP Refresh ===
	'BbEnableOnDemandRefresh'    => 'Gaitu eskaeraren arabera eguneratzea',
	'BbOnDemandRefreshInfo'      => 'Eguneratu IP tarteen cachea eskaera baten zehar. Erabiltzen duzu cron sarbiderik ez duzunean.',
	'BbOnDemandBotIdsPlaceholder' => 'googlebot, gptbot, claude…',

	// === Fingerprint field labels ===
	'BbFpBadJa3'          => 'JA3 txarra',
	'BbFpBadH2'           => 'H2 txarra',
	'BbFpBotHeaderOrders' => 'Boten goiburuen ordenak',
	'BbFpExpectedJa3'     => 'JA3 esperoa',

	// === Bot category list titles + hint ===
	'BbListBlocked'   => 'Blokeatuta',
	'BbListChallenge' => 'Erronka (CAPTCHA)',
	'BbListLogOnly'   => 'Erregistratu soilik (ezarpenik gabe)',
	'BbListAllowed'   => 'Baimenduta berariaz',
	'BbListHint'      => 'Zerrenda honetako kategoriek ekintza hori jasotzen dute, kategoria lehenetsia alde izan gabe.',

	// === Bot category dropdown labels (manage filter) ===
	'BbCatSearchEngine'    => 'Bilatzailea',
	'BbCatAiCrawler'       => 'AI krawlerra',
	'BbCatSocialCrawler'   => 'Gizarteko krawlerra',
	'BbCatSeoCrawler'      => 'SEO krawlerra',
	'BbCatArchiveCrawler'  => 'Artxibo krawlerra',
	'BbCatMonitoring'      => 'Zaintza',
	'BbCatFeedReader'      => 'Feed irakurlaria',
	'BbCatShoppingCrawler' => 'Erosketa krawlerra',
	'BbCatCloudInfra'      => 'Cloud azpiegitura',
	'BbCatSecurityScanner' => 'Segurtasun eskaneatzailea',
	'BbCatResidentialProxy'=> 'Bizitzako proxia',
	'BbCatMalicious'       => 'Maliziozoa',
	'BbCatUnknown'         => 'Ezezaguna',

	// === Placeholders ===
	'BbJa3Placeholder' => '32 karaktereko hash-a',

	// === Summary severity group labels ===
	'BbSevAttackPatterns' => 'Eraso ereduak',
	'BbSevChallenges'     => 'Egindako erronkak',
	'BbSevPermitted'      => 'Baimenduta',
	'BbSevErrors'         => 'Erroreak',

	// === Summary table column (was used but missing from set) ===
	'BbCategories' => 'Kategoriak',

	'BbResultBreakdown'    => 'Emaitzaren banaketa',
	'BbBreakdownBlocked'   => 'Blokeatuta',
	'BbBreakdownMonitored' => 'Zaintuta',
	'BbBreakdownAllowed'   => 'Baimenduta',
	'BbViewAllInLog'       => 'Ikusi guztia erregistroan',
	'BbAllowedHintVerbose' => 'Baimendutako trafikoa erregistratzen da bakarrik erregistratze xehatua gaituta dagoenean. Aldatu logging_mode=verbose ezarpenetan zer pasatzen den ikusteko.',


// Mail queue operational messages
	'tool_mailqueue' => [
		'name' => 'Posta-ilara',
		'title' => 'Posta-ilararen egoera',
	],
	'MailQueueCliHint' => 'Exekutatu %1 cron edo systemd bidez ilara husteko. Desgaitu mezu berriak ilaran jartzea eta bidali metatutako mezuak entrega sinkronikora itzuli aurretik.',
	'MailQueueAsync' => 'Entrega asinkronikoa:',
	'MailQueueOldest' => 'Zain dagoen mezurik zaharrena (UTC):',
	'MailQueueWorkers' => 'Langile-prozesuak',
	'MailQueueNoWorkers' => 'Langile-prozesu batek ere ez du oraindik exekuzio baten berri eman. Ilararen sakonerak bakarrik ez du frogatzen entrega ondo funtzionatzen duenik.',
	'MailQueueWorker' => 'Langile-prozesua',
	'MailQueueStopped' => 'Geldituta (UTC)',
	'MailQueueLastResult' => 'Azken emaitza',
	'MailQueueRecent' => 'Azken mezuak',
	'MailQueueEmpty' => 'Ilara hutsik dago.',
	'MailQueueAttempts' => 'Saiakerak',
	'MailQueueErrorClass' => 'Errore-mota',
	'MailQueueRetryNow' => 'Jarri berriro ilaran',
	'MailQueueRetryDone' => 'Mezua berriro ilaran jarri da. Ez da postarik bidali administrazio-paneletik.',
	'MailQueueDeleteDone' => 'Egoera finaleko mezuaren metadatuak ezabatu dira.',
	'MailQueueActionFailed' => 'Ilararen ekintzak huts egin du mezuaren egoera aldatu delako edo ekintza ez dagoelako baimenduta.',
	'MailQueueEnable' => 'Jarri irteerako posta ilaran:',
	'MailQueueEnableInfo' => 'Gorde irteerako posta CLI langile-prozesuarentzat, bisitariaren eskaeran bidali beharrean. Exekutatu langile-prozesua aukera hau gaitu aurretik.',
	'TestEmailQueued' => 'Proba-mezu elektronikoa ilaran jarri da.<br>Exekutatu posta-ilararen langile-prozesua entregatzeko.',
	'MassemailQueued' => 'Posta masiboa ilaran jarri da',
	'MailQueueDigestInterval' => 'Jarraipen-laburpenaren tartea segundotan (0 = berehalako entrega):',
];
