<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$ap_translation = [

	'CategoryArray'		=> [
		'basics'		=> 'Basiese funksies',
		'preferences'	=> 'Voorkeure',
		'content'		=> 'Inhoud',
		'users'			=> 'Gebruikers',
		'maintenance'	=> 'Onderhoud',
		'messages'		=> 'Boodskappe',
		'extension'		=> 'Uitbreiding',
		'database'		=> 'Databasis',
	],

	// Admin panel
	'AdminPanel'				=> 'Administrasie-kontrolepaneel',
	'RecoveryMode'				=> 'Herstelmodus',
	'Authorization'				=> 'Magtiging',
	'AuthorizationTip'			=> 'Voer asseblief die administratiewe wagwoord in (maak seker dat koekies in u blaaier toegelaat is).',
	'NoRecoveryPassword'		=> 'Die administratiewe wagwoord is nie gespecifiseer nie!',
	'NoRecoveryPasswordTip'		=> 'Let wel: Die afwesigheid van \'n administratiewe wagwoord is \'n bedreiging vir sekuriteit! Voer u wagwoord-hash in die konfigurasielêer in en voer die program weer uit.',

	'ApDevNologinBlocked'		=> 'Toegang geblokkeer: AP_DEV_NOLOGIN is in admin.php geaktiveer, maar die versoek het nie vanaf localhost (127.0.0.1, ::1 of localhost) gekom nie. Dit is \'n ontwikkelingsvlag en moet op produksie uitgeskakel word. Stel <code>AP_DEV_NOLOGIN = 0</code> in admin.php om toegang te herstel.',
	'ApDevNologinBlockedLog'	=> '!!! SEKURITEIT: %1 is geaktiveer, maar admin.php is vanaf \'n nie-localhost-adres (%2) besoek nie. Toegang tot die administrasiepaneel is geblokkeer.',

	'ErrorLoadingModule'		=> 'Fout met die laai van administrasiemodule %1: bestaan nie.',

	'ApHomePage'				=> 'Tuisblad',
	'ApHomePageTip'				=> 'Open die tuisblad; u verlaat nie die stelseladministrasie nie',
	'ApLogOut'					=> 'Meld af',
	'ApLogOutTip'				=> 'Verlaat die stelseladministrasie',

	'TimeLeft'					=> 'Tyd oor:  %1 minuut/minute',
	'TimeLeftInfinity'			=> 'Tyd oor:  %1 (ontwikkelaarsmodus)',
	'ApVersion'					=> 'weergawe',

	'SiteOpen'					=> 'Maak oop',
	'SiteOpened'				=> 'site oopgemaak',
	'SiteOpenedTip'				=> 'Die site is oop',
	'SiteClose'					=> 'Maak toe',
	'SiteClosed'				=> 'site toegemaak',
	'SiteClosedTip'				=> 'Die site is toe',

	'System'					=> 'Stelsel',

	// Generic
	'Cancel'					=> 'Kanselleer',
	'Add'						=> 'Voeg by',
	'Edit'						=> 'Wysig',
	'Remove'					=> 'Verwyder',
	'Enabled'					=> 'Geaktiveer',
	'Disabled'					=> 'Gedeaktiveer',
	'None'						=> 'geen',
	'Mandatory'					=> 'Verpligtend',
	'Admin'						=> 'Administrateur',
	'Min'						=> 'Min',
	'Max'						=> 'Maks',

	'MiscellaneousSection'		=> 'Divers',
	'MainSection'				=> 'Algemene opsies',

	'DirNotWritable'			=> 'Die %1-gids is nie skryfbaar nie.',
	'FileNotWritable'			=> 'Die %1-lêer is nie skryfbaar nie.',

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
		'name'		=> 'Basies',
		'title'		=> 'Basiese instellings',
	],

	// Config Appearance module
	'config_appearance'		=> [
		'name'		=> 'Voorkoms',
		'title'		=> 'Voorkomsinstellings',
	],

	// Config Email module
	'config_email'		=> [
		'name'		=> 'E-pos',
		'title'		=> 'E-posinstellings',
	],

	// Config Syndication module
	'config_syndication'		=> [
		'name'		=> 'Syndikering',
		'title'		=> 'Syndikeringinstellings',
	],

	// Config Filter module
	'config_filter'		=> [
		'name'		=> 'Filter',
		'title'		=> 'Filterinstellings',
	],

	// Config Formatter module
	'config_formatter'		=> [
		'name'		=> 'Formateerder',
		'title'		=> 'Formateringsopsies',
	],

	// Config Notifications module
	'config_notifications'		=> [
		'name'		=> 'Kennisgewings',
		'title'		=> 'Kennisgewinginstellings',
	],

	// Config Pages module
	'config_pages'		=> [
		'name'		=> 'Bladsye',
		'title'		=> 'Bladsye- en siteparameters',
	],

	// Config Permissions module
	'config_permissions'		=> [
		'name'		=> 'Toestemmings',
		'title'		=> 'Toestemmingsinstellings',
	],

	// Config Security module
	'config_security'		=> [
		'name'		=> 'Sekuriteit',
		'title'		=> 'Instellings van sekuriteitssubsisteme',
	],

	// Config System module
	'config_system'		=> [
		'name'		=> 'Stelsel',
		'title'		=> 'Stelselopsies',
	],

	// Config Upload module
	'config_upload'		=> [
		'name'		=> 'Oplaai',
		'title'		=> 'Aanhegselsinstellings',
	],

	// Deleted module
	'content_deleted'		=> [
		'name'		=> 'Verwyder',
		'title'		=> 'Nuut verwyderde inhoud',
	],

	// Menu module
	'content_menu'		=> [
		'name'		=> 'Menu',
		'title'		=> 'Voeg standaardmenu-items by, wysig of verwyder hulle',
	],

	// DB Backup module
	'db_backup'		=> [
		'name'		=> 'Rugsteun',
		'title'		=> 'Maak \'n rugsteun van data',
	],

	// DB Repair module
	'db_repair'		=> [
		'name'		=> 'Herstel',
		'title'		=> 'Herstel en optimaliseer die databasis',
	],

	// DB Restore module
	'db_restore'		=> [
		'name'		=> 'Terugzet',
		'title'		=> 'Terugzet van rugsteundata',
	],

	// Dashboard module
	'main'		=> [
		'name'		=> 'Hoofmenu',
		'title'		=> 'WackoWiki-administrasie',
	],

	// Inconsistencies module
	'maint_inconsistencies'		=> [
		'name'		=> 'Teenstrijdighede',
		'title'		=> 'Herstel data-onteenstrijdighede',
	],

	// Data Synchronization module
	'maint_resync'		=> [
		'name'		=> 'Datasynkronisering',
		'title'		=> 'Sinchroniseer data',
	],

	// Mass email module
	'massemail'		=> [
		'name'		=> 'Massa-e-pos',
		'title'		=> 'Massa-e-pos',
	],

	// System message module
	'messages'		=> [
		'name'		=> 'Stelselboodskap',
		'title'		=> 'Stelselboodskappe',
	],

	// System Info module
	'system_info'		=> [
		'name'		=> 'Stelselinligting',
		'title'		=> 'Stelselinligting',
	],

	// System log module
	'system_log'		=> [
		'name'		=> 'Stelseljoernaal',
		'title'		=> 'Joernaal van stelselgebeure',
	],

	// Statistics module
	'system_statistics'		=> [
		'name'		=> 'Statistieke',
		'title'		=> 'Wys statistieke',
	],

	// Bad Behaviour module
	'tool_badbehaviour'		=> [
		'name'		=> 'Bad Behaviour',
		'title'		=> 'Bad Behaviour',
	],

	// Registration Approval module
	'user_approve'		=> [
		'name'		=> 'Goedkeur',
		'title'		=> 'Goedkeuring van gebruikersregistrasie',
	],

	// Groups module
	'user_groups'		=> [
		'name'		=> 'Groepe',
		'title'		=> 'Groepsbestuur',
	],

	// User module
	'user_users'		=> [
		'name'		=> 'Gebruikers',
		'title'		=> 'Gebruikersbestuur',
	],

	// Main module
	'MainNote'					=> 'Let wel: Dit word aanbeveel dat toegang tot die site tydelik geblokkeer word vir administratiewe onderhoud.',

	'PurgeSessions'				=> 'Suiwer uit',
	'PurgeSessionsTip'			=> 'Suiwer alle sessies uit',
	'PurgeSessionsConfirm'		=> 'Is u seker dat u alle sessies wil uit suiwer? Dit sal alle gebruikers afmeld.',
	'PurgeSessionsExplain'		=> 'Suiwer alle sessies uit. Dit sal alle gebruikers afmeld deur die auth_token-tabel te kort.',
	'PurgeSessionsDone'			=> 'Sessies is suksesvol uitgesuiwer.',

	// Basic settings
	'BasicSettingsInfo'			=> '',
	'BasicSettingsUpdated'		=> 'Basiese instellings opgedateer',
	'LogBasicSettingsUpdated'	=> 'Basiese instellings opgedateer',

	'SiteName'					=> 'Sitenaam:',
	'SiteNameInfo'				=> 'Die titel van hierdie site. Verskyn in die blaaiertitel, die tema-kop, e-poskennisgewings ens.',
	'SiteDesc'					=> 'Sitebeskrywing:',
	'SiteDescInfo'				=> 'Aanvulling op die titel van die site wat in die bladsykop verskyn. Verduidelik in \'n paar woorde waarom hierdie site bestaan.',
	'AdminName'					=> 'Administrateur van die site:',
	'AdminNameInfo'				=> 'Gebruikersnaam van die persoon wat verantwoordelik is vir die algemene ondersteuning van die site. Hierdie naam word nie gebruik om toegangsregte te bepaal nie, maar dit is wenslik dat dit ooreenstem met die naam van die hoofadministrateur van die site.',

	'LanguageSection'			=> 'Taal',
	'DefaultLanguage'			=> 'Standaardtaal:',
	'DefaultLanguageInfo'		=> 'Bepaal die taal van boodskappe wat aan ongeregistreerde gaste gewys word, asook die locale-instellings.',
	'MultiLanguage'				=> 'Meertalige ondersteuning:',
	'MultiLanguageInfo'			=> 'Laat toe dat \'n taal vir elke bladsy gekies kan word.',
	'AllowedLanguages'			=> 'Toegestane tale:',
	'AllowedLanguagesInfo'		=> 'Dit word aanbeveel om net die stel tale te kies wat u wil gebruik, andersins word alle tale gekies.',

	'CommentSection'			=> 'Kommentaar',
	'AllowComments'				=> 'Laat kommentaar toe:',
	'AllowCommentsInfo'			=> 'Laat kommentaar slegs vir gaste of geregistreerde gebruikers toe, of skakel dit oor die hele site af.',
	'SortingComments'			=> 'Sorteer kommentare:',
	'SortingCommentsInfo'		=> 'Verander die volgorde waarin bladsykommentare gewys word, met die nuutste OF die oudste kommentaar bo.',
	'CommentsOffset'			=> 'Kommentaarbladsy:',
	'CommentsOffsetInfo'		=> 'Kommentaarbladsy wat standaard gewys word',

	'ToolbarSection'			=> 'Werkbalk',
	'CommentsPanel'				=> 'Kommentaarpaneel:',
	'CommentsPanelInfo'			=> 'Die standaarduitsig van kommentare onderaan die bladsy.',
	'FilePanel'					=> 'Lêerpaneel:',
	'FilePanelInfo'				=> 'Die standaarduitsig van aanhegsels onderaan die bladsy.',
	'TagsPanel'					=> 'Etikettepaneel:',
	'TagsPanelInfo'				=> 'Die standaarduitsig van die etikettepaneel onderaan die bladsy.',

	'NavigationSection'			=> 'Navigasie',
	'ShowPermalink'				=> 'Wys permalink:',
	'ShowPermalinkInfo'			=> 'Die standaarduitsig van die permalink vir die huidige weergawe van die bladsy.',
	'TocPanel'					=> 'Inhoudsopgawepaneel:',
	'TocPanelInfo'				=> 'Die standaarduitsig van die inhoudsopgawepaneel van \'n bladsy (die sjablone mag ondersteuning vereis).',
	'SectionsPanel'				=> 'Afdelingspaneel:',
	'SectionsPanelInfo'			=> 'Wys standaard die paneel van aangrensende bladsye (vereis ondersteuning in die sjablone).',
	'DisplayingSections'		=> 'Wys afdelings:',
	'DisplayingSectionsInfo'	=> 'Wanneer die vorige opsies ingestel is, of slegs subbladsye van die bladsy (<em>onder</em>), slegs buur (<em>bo</em>), albei, of ander (<em>boom</em>) gewys moet word.',
	'MenuItems'					=> 'Menu-items:',
	'MenuItemsInfo'				=> 'Standaardgetal menu-items wat gewys word (die sjablone mag ondersteuning vereis).',

	'HandlerSection'			=> 'Verwerkers',
	'HideRevisions'				=> 'Versteek weergawes:',
	'HideRevisionsInfo'			=> 'Die standaarduitsig van die weergawes van die bladsy.',
	'AttachmentHandler'			=> 'Aktiveer aanhegselsverwerker:',
	'AttachmentHandlerInfo'		=> 'Laat toe dat die aanhegselsverwerker gewys word.',
	'SourceHandler'				=> 'Aktiveer bronverwerker:',
	'SourceHandlerInfo'			=> 'Laat toe dat die bronverwerker gewys word.',
	'ExportHandler'				=> 'Aktiveer XML-uitvoerhandler:',
	'ExportHandlerInfo'			=> 'Laat toe dat die XML-uitvoerhandler gewys word.',

	'DiffModeSection'			=> 'Verschilmodusse',
	'DefaultDiffModeSetting'	=> 'Standaardverskilmodus:',
	'DefaultDiffModeSettingInfo'=> 'Vooraf gekose verschilmodus.',
	'AllowedDiffMode'			=> 'Toegestane verschilmodusse:',
	'AllowedDiffModeInfo'		=> 'Dit word aanbeveel om net die stel verschilmodusse te kies wat u wil gebruik, andersis word alle verschilmodusse gekies.',
	'NotifyDiffMode'			=> 'Kennisgewingverskilmodus:',
	'NotifyDiffModeInfo'		=> 'Verschilmodus wat vir kennisgewings in die e-posliggaam gebruik word.',

	'EditingSection'			=> 'Redigering',
	'EditSummary'				=> 'Redigeringssamevatting:',
	'EditSummaryInfo'			=> 'Wys die veranderingssamevatting in die redigeringsmodus.',
	'MinorEdit'					=> 'Kleine redigering:',
	'MinorEditInfo'				=> 'Aktiveer die opsie vir klein redigerings in die redigeringsmodus.',
	'SectionEdit'				=> 'Afdelingsredigering:',
	'SectionEditInfo'			=> 'Laat toe dat net \'n afdeling van \'n bladsy geredigeer word.',
	'ReviewSettings'			=> 'Hersiening:',
	'ReviewSettingsInfo'		=> 'Aktiveer die hersieningsopsie in die redigeringsmodus.',
	'PublishAnonymously'		=> 'Laat anonieme publikasie toe:',
	'PublishAnonymouslyInfo'	=> 'Laat gebruikers toe om anoniem te publiseer (om die naam te verberg).',

	'DefaultRenameRedirect'		=> 'Skep \'n herleiding wanneer \'n naam verander word:',
	'DefaultRenameRedirectInfo'	=> 'Bied standaard aan om \'n herleiding na die ou adres van die bladsy op te stel waarvan die naam verander word.',
	'StoreDeletedPages'			=> 'Bewaar verwyderde bladsye:',
	'StoreDeletedPagesInfo'		=> 'Wanneer u \'n bladsy, kommentaar of lêer verwyder, word dit in \'n aparte afdeling bewaar waar dit vir \'n tydperk beskikbaar sal wees vir hersiening en herstel (soos hieronder beskryf).',
	'KeepDeletedTime'			=> 'Bergingstyd van verwyderde bladsye:',
	'KeepDeletedTimeInfo'		=> 'Die tydperk in dae. Dit maak net sin saam met die vorige opsie. Gebruik nul om te verseker dat entiteite nooit verwyder word nie (in hierdie geval kan die administrateur die "mandjie" handmatig leegmaak).',
	'PagesPurgeTime'			=> 'Bergingstyd van bladsyweergawes:',
	'PagesPurgeTimeInfo'		=> 'Verwyder outomaties die ouer weergawes binne die gegewe aantal dae. As u nul invoer, sal die ouer weergawes nie verwyder word nie.',
	'EnableReferrers'			=> 'Aktiveer verwysers:',
	'EnableReferrersInfo'		=> 'Laat toe dat eksterne verwysers geskep en gewys word.',
	'ReferrersPurgeTime'		=> 'Bergingstyd van verwysers:',
	'ReferrersPurgeTimeInfo'	=> 'Bewaar die geskiedenis van verwysende eksterne bladsye vir nie langer nie as \'n gegewe aantal dae. Gebruik nul om te verseker dat verwysers nooit verwyder word nie (vir \'n aktief besoekte site kan dit egter tot \'n oorvloei van die databasis lei).',
	'EnableCounters'			=> 'Treffertellers:',
	'EnableCountersInfo'		=> 'Laat treffertellers per bladsy toe en aktiveer die wys van eenvoudige statistieke. Besoeke deur die bladsy-eienaar word nie getel nie.',

	// Syndication settings
	'SyndicationSettingsInfo'		=> 'Beheer die standaardweb-syndikeringinstellings vir u site.',
	'SyndicationSettingsUpdated'	=> 'Syndikeringinstellings opgedateer.',

	'FeedsSection'				=> 'Voedings',
	'EnableFeeds'				=> 'Aktiveer voedings:',
	'EnableFeedsInfo'			=> 'Skakel RSS-voedings aan of af vir die hele wiki.',
	'XmlChangeLink'				=> 'Veranderingsvoedingskakelmodus:',
	'XmlChangeLinkInfo'			=> 'Bepaal waarna die items van die XML-veranderingsvoeding skakel.',
	'XmlChangeLinkMode'			=> [
		'1'		=> 'verskiluitsig',
		'2'		=> 'die hersiene bladsy',
		'3'		=> 'lys van weergawes',
		'4'		=> 'die huidige bladsy',
	],

	'XmlSitemap'				=> 'XML-sitemap:',
	'XmlSitemapInfo'			=> 'Skep \'n XML-lêer met die naam %1 in die xml-gids. U kan die pad na die sitemap soos volg in die robots.txt-lêer in u wortelgids byvoeg:',
	'XmlSitemapGz'				=> 'XML-sitemapkomprimering:',
	'XmlSitemapGzInfo'			=> 'As u wil, kan u u sitemap-tekslêer met gzip komprimeer om u bandwydtevereiste te verminder.',
	'XmlSitemapTime'			=> 'XML-sitemapgenerasietyd:',
	'XmlSitemapTimeInfo'		=> 'Genereer die sitemap net een keer binne die gegewe aantal dae. Stel op nul om dit by elke bladsyverandering te genereer.',

	'SearchSection'				=> 'Soek',
	'OpenSearch'				=> 'OpenSearch:',
	'OpenSearchInfo'			=> 'Skep die OpenSearch-beskrywingslêer in die XML-gids en aktiveer die outo-ontdekking van die soekplug-in in die HTML-kop.',
	'SearchEngineVisibility'	=> 'Blokkeer soek-enjines (sigbaarheid vir soek-enjines):',
	'SearchEngineVisibilityInfo'=> 'Blokkeer soek-enjines, maar laat gewone besoekers deur. Oorheers bladsyinstellings. <br>Moedig soek-enjines aan om hierdie site nie te indekseer nie. Dit is aan soek-enjines om hierdie versoek te respekteer.',



	// Appearance settings
	'AppearanceSettingsInfo'	=> 'Beheer die standaardvertooninstellings vir u site.',
	'AppearanceSettingsUpdated'	=> 'Voorkomsinstellings opgedateer.',

	'LogoOff'					=> 'Af',
	'LogoOnly'					=> 'logo',
	'LogoAndTitle'				=> 'logo en titel',

	'LogoSection'				=> 'Logo',
	'SiteLogo'					=> 'Logo van die site:',
	'SiteLogoInfo'				=> 'Jou logo verskyn gewoonlik in die boonste linkse hoek van die toepassing. Die maksimumgrootte is 2 MiB. Die optimale afmetings is 255 piksel breed en 55 piksel hoog.',
	'LogoDimensions'			=> 'Afmetings van die logo:',
	'LogoDimensionsInfo'		=> 'Breedte en hoogte van die vertoonde logo.',
	'LogoDisplayMode'			=> 'Vertoonmodus van die logo:',
	'LogoDisplayModeInfo'		=> 'Bepaal die voorkoms van die logo. Die standaard is af.',

	'FaviconSection'			=> 'Favicon',
	'SiteFavicon'				=> 'Sitefavicon:',
	'SiteFaviconInfo'			=> 'Jou kortwegikoon, of favicon, word in die adresbalk, oortjies en boekmerke van die meeste blaaiers gewys. Dit sal die favicon van u tema oorstem.',
	'SiteFaviconTooBig'			=> 'Favicon is groter as 64 × 64 px.',
	'ThemeColor'				=> 'Temakleur vir adresbalk:',
	'ThemeColorInfo'			=> 'Die blaaier sal die adresbalkkleur van elke bladsy volgens die verskafde CSS-kleur instel.',
	'ColorScheme'				=> 'Kleurskema:',
	'ColorSchemeInfo'			=> 'Die kleurskema van die wiki. Gaste en nuwe gebruikers sien hierdie skema; geregistreerde gebruikers kan dit in hul instellings verander.',
	'ColorSchemeAuto'			=> 'Outomaties (stelsel)',
	'ColorSchemeLight'			=> 'Lig',
	'ColorSchemeDark'			=> 'Donker',

	'LayoutSection'				=> 'Uitleg',
	'Theme'						=> 'Tema:',
	'ThemeInfo'					=> 'Die sjabloonontwerp wat die site standaard gebruik.',
	'ResetUserTheme'			=> 'Stel alle gebruikers se temas terug:',
	'ResetUserThemeInfo'		=> 'Stel alle gebruikers se temas terug. Waarskuwing: Hierdie aksie sal alle gebruikers se gekose temas na die globale standaardtema terugkeer.',
	'SetBackUserTheme'			=> 'Keer alle gebruikers se temas terug na die %1-tema.',
	'ThemesAllowed'				=> 'Toegestane temas:',
	'ThemesAllowedInfo'			=> 'Kies die toegestane temas wat die gebruiker kan kies; andersins is alle beskikbare temas toegestaan.',
	'ThemesPerPage'				=> 'Temas per bladsy:',
	'ThemesPerPageInfo'			=> 'Laat temas per bladsy toe, wat die bladsy-eienaar via bladsy-eienskappe kan kies.',


	'StickyRails'				=> 'Plaksykantpanele:',
	'StickyRailsInfo'			=> 'Site se standaard vir die linkse bladsyboom en regter inhoudsopgawe. Ingelogde gebruikers kan dit onder Gebruikersinstellings → Navigasie oorheers.',

	'StickyRailMode'			=> 'Paneeluitlegmodus:',
	'StickyRailModeInfo'		=> 'Hoe die panele relatief tot die hoofinhoudkolom geplaas is.',
	'StickyRailModeAuto'		=> 'Outomaties',
	'StickyRailModeOutside'		=> 'Buite',
	'StickyRailModeInside'		=> 'Binne',

	'StickyRailWidth'			=> 'Paneelbreedte:',
	'StickyRailWidthInfo'		=> 'Breedte van elke kantpaneel in piksel (vir die hele site; nie per gebruiker oorheersbaar nie).',

	'StickyToc'					=> 'Inhoudsopgawe:',
	'StickyTocInfo'				=> 'Standaard vir die plak-inhoudsopgawe regs.',
	'StickyTocEnable'			=> 'Aktiveer by standaard',
	'StickyTocComments'			=> 'Sluit koppings van kommentaar in',
	'StickyTocNeighbours'		=> 'Sigbare buure:',
	'StickyTocNeighboursTip'	=> '(0 = wys alles)',
	'StickyTocMin'				=> 'Minimum koppings voordat gewys word:',

	'StickyTree'				=> 'Bladsyboom:',
	'StickyTreeInfo'			=> 'Standaard vir die plak-buurtboom links.',
	'StickyTreeEnable'			=> 'Aktiveer by standaard',
	'StickyTreeParent'			=> 'Wys ouerbladsy',
	'StickyTreeSiblings'		=> 'Wys sibblingsbladsye',
	'StickyTreeChildren'		=> 'Wys kindbladsye',
	'StickyTreeAncestors'		=> 'Wys voorvaderpad',
	'StickyTreeDepth'			=> 'Kinddiepte:',

	// System settings
	'SystemSettingsInfo'		=> 'Groep parameters wat verantwoordelik is vir die fynafstelling van die site. Verander hulle nie tensy u seker van hul werking is.',
	'SystemSettingsUpdated'		=> 'Stelselinstellings opgedateer',

	'DebugModeSection'			=> 'Ontfoutopsporingsmodus',
	'DebugMode'					=> 'Ontfoutopsporingsmodus:',
	'DebugModeInfo'				=> 'Onttrek en voer telemetri-data oor die looptyd van die toepassing uit. Let op: Volle detailmodus stel hoër vereistes aan die toegewysde geheue, veral vir hulpbronintensiewe bedienings soos databasis-rugsteun en -herstel.',
	'DebugModes'	=> [
		'0'		=> 'foutopsporing is af',
		'1'		=> 'net die totale looptyd',
		'2'		=> 'voltyd',
		'3'		=> 'volle detail (DBMS, cache, ens.)',
	],
	'DebugSqlThreshold'			=> 'Prestasiedrempel RDBMS:',
	'DebugSqlThresholdInfo'		=> 'In die gedetailleerde ontfoutopsporingsmodus, rapporteer net die navrae wat langer as die gespeciﬁseerde aantal sekondes neem.',
	'DebugAdminOnly'			=> 'Geslote diagnose:',
	'DebugAdminOnlyInfo'		=> 'Wys foutopsporingsdata van die program (en DBMS) net vir die administrateur.',

	'CachingSection'			=> 'Kasleeropsies',
	'Cache'						=> 'Kasleer gerenderde bladsye:',
	'CacheInfo'					=> 'Bewaar gerenderde bladsye in die plaaslike kas om die volgende aanvang te bespoedig. Geldig net vir ongeregistreerde besoekers.',
	'CacheTtl'					=> 'Lewensduur van gekaste bladsye:',
	'CacheTtlInfo'				=> 'Kas bladsye vir nie langer nie as \'n gespeciﬁseerde aantal sekondes nie.',
	'CacheSql'					=> 'Kas DBMS-navrae:',
	'CacheSqlInfo'				=> 'Onderhou \'n plaaslike kas van die resultate van sekere hulpbronverwante SQL-navrae.',
	'CacheSqlTtl'				=> 'Lewensduur van gekaste SQL-navrae:',
	'CacheSqlTtlInfo'			=> 'Kas die resultate van SQL-navrae vir nie langer nie as die gespeciﬁseerde aantal sekondes nie. Waardes groter as 1200 is nie wenslik nie.',

	'LogSection'				=> 'Joernaalinstellings',
	'LogLevelUsage'				=> 'Gebruik joernaling:',
	'LogLevelUsageInfo'			=> 'Die minimumprioriteit van die gebeurtenisse wat in die joernaal aangeteken word.',
	'LogThresholds'	=> [
		'0'		=> 'hou nie \'n joernaal aan nie',
		'1'		=> 'net die kritieke vlak',
		'2'		=> 'vanaf die hoogste vlak',
		'3'		=> 'vanaf hoog',
		'4'		=> 'gemiddeld',
		'5'		=> 'vanaf laag',
		'6'		=> 'die minimumvlak',
		'7'		=> 'teken alles aan',
	],
	'LogDefaultShow'			=> 'Vertoonjoernaalmodus:',
	'LogDefaultShowInfo'		=> 'Die minimumprioriteitsgebeure wat standaard in die joernaal gewys word.',
	'LogModes'	=> [
		'1'		=> 'net die kritieke vlak',
		'2'		=> 'vanaf die hoogste vlak',
		'3'		=> 'vanaf hoë vlak',
		'4'		=> 'die gemiddelde',
		'5'		=> 'vanaf \'n lae vlak',
		'6'		=> 'vanaf die minimumvlak',
		'7'		=> 'wys alles',
	],
	'LogPurgeTime'				=> 'Bergingstyd van joernaal:',
	'LogPurgeTimeInfo'			=> 'Verwyder die gebeurtenisjoernaal na die gespeciﬁseerde aantal dae.',

	'PrivacySection'			=> 'Privaatheid',
	'AnonymizeIp'				=> 'Anonimiseer gebruikers se IP-adresse:',
	'AnonymizeIpInfo'			=> 'Anonimiseer IP-adresse waar toepaslik (d.w.z. bladsy, weergawe of verwysers).',

	'ReverseProxySection'		=> 'Terugvoerproksy',
	'ReverseProxy'				=> 'Gebruik terugvoerproksy:',
	'ReverseProxyInfo'			=> 'Aktiveer hierdie instelling om die korrekte IP-adres van die afgeleë kliënt te bepaal deur inligting in die X-Forwarded-For-kopstukke te ondersoek.  X-Forwarded-For-kopstukke is \'n standaardmeganisme om kliëntstelsels te identifiseer wat deur \'n terugvoerproksy-bediener soos Squid of Pound koppel. Terugvoerproksy-bedieners word dikwels gebruik om die prestasie van swaar besoekte webwerwe te verbeter en kan ook ander voordele bied soos webwerf-kas, sekuriteit of enkripsie. As hierdie WackoWiki-installasie agter \'n terugvoerproksy werk, moet hierdie instelling geaktiveer word sodat korrekte IP-adresinligting in WackoWiki se sessiebestuur, joernaling, statistiek en toegangsbestuurstelsels vasgelê word; as u onseker is oor hierdie instelling, geen terugvoerproksy het nie, of WackoWiki in \'n gedeelde hostingomgewing werk, moet hierdie instelling uitgeskakel gelaat word.',
	'ReverseProxyHeader'		=> 'Terugvoerproksy-kopstuk:',
	'ReverseProxyHeaderInfo'	=> "Stel hierdie waarde as u proksybediener die kliënt-IP in 'n kopstuk\n									 anders as X-Forwarded-For stuur. Die \"X-Forwarded-For\"-kopstuk is 'n komma-geskeidelde lys van IP-\n									 adresse; net die laaste (die mees links) sal gebruik word.",
	'ReverseProxyAddresses'		=> 'reverse_proxy aanvaar \'n skikking IP-adresse:',
	'ReverseProxyAddressesInfo'	=> "Elke element van hierdie skikking is die IP-adres van enige van u terugvoer-\n									 proksies. As u hierdie skikking gebruik, sal WackoWiki die inligting wat in\n									 die X-Forwarded-For-kopstukke gestoor is net vertrou as die IP-adres van die\n									 afgeleë gas een van dié is, dit wil sê, die versoek die webwerf bereik vanaf een van u\n									 terugvoerproksies. Andersins kan die kliënt direk aan\n									 u webwerf koppel deur die X-Forwarded-For-kopstukke te vervals.",

	'SessionSection'				=> 'Sessiehantering',
	'SessionStorage'				=> 'Sessieberging:',
	'SessionStorageInfo'			=> 'Hierdie opsie bepaal waar die sessiedata gestoor word. Standaard word lêer- of databasis-sessieberging gekies.',
	'SessionModes'	=> [
		'1'		=> 'Lêer',
		'2'		=> 'Databasis',
	],
	'SessionNotice'					=> 'Sessie-beëindigingskennisgewing:',
	'SessionNoticeInfo'				=> 'Dui die oorsaak van die sessie se beëindiging aan.',
	'LoginNotice'					=> 'Aanmeldkennisgewing:',
	'LoginNoticeInfo'				=> 'Wys die aanmeldkennisgewing.',

	'RewriteMode'					=> 'Gebruik <code>mod_rewrite</code>:',
	'RewriteModeInfo'				=> "As u webwerf hierdie kenmerk ondersteun, skakel dit aan om die bladsy-URL's \"mooier\" te maak.<br>\n										<span class=\"cite\">Die waarde word dalk tydens uitvoering deur die Settings-klas oorskryf, ongeag of dit afgeskakel is, as HTTP_MOD_REWRITE aan is.",

	// Permissions settings
	'PermissionsSettingsInfo'		=> 'Parameters verantwoordelik vir toegangsbeheer en toestemmings.',
	'PermissionsSettingsUpdated'	=> 'Toestemmingsinstellings opgedateer',

	'PermissionsSection'		=> 'Regte en Voorregte',
	'ReadRights'				=> 'Leesregte standaard:',
	'ReadRightsInfo'			=> 'Standaard wat aan nuwe wortelbladsye toegewys word, asook aan bladsye waarvoor ouer-ACL\'s nie bepaal kan word nie.',
	'WriteRights'				=> 'Skryfregte standaard:',
	'WriteRightsInfo'			=> 'Standaard wat aan nuwe wortelbladsye toegewys word, asook aan bladsye waarvoor ouer-ACL\'s nie bepaal kan word nie.',
	'CommentRights'				=> 'Kommentaarregte standaard:',
	'CommentRightsInfo'			=> 'Standaard wat aan nuwe wortelbladsye toegewys word, asook aan bladsye waarvoor ouer-ACL\'s nie bepaal kan word nie.',
	'CreateRights'				=> 'Skepregte van \'n subbladsy standaard:',
	'CreateRightsInfo'			=> 'Standaard wat aan die nuwe subbladsye toegewys word.',
	'UploadRights'				=> 'Oplaairegte standaard:',
	'UploadRightsInfo'			=> 'Standaard oplaairegte.',
	'RenameRights'				=> 'Globale naamsveranderingsreg:',
	'RenameRightsInfo'			=> 'Die lys van toestemmings om bladsye vrylik te hernoem (te skuif).',

	'LockAcl'					=> 'Sluit alle ACL\'s vir lees alleen:',
	'LockAclInfo'				=> '<span class="cite">Oorskryf die ACL-instellings vir alle bladsye sodat dit leesalleen is.</span><br>Dit kan nuttig wees as \'n projek klaar is, u redigering vir \'n tydperk wil sluit om sekuriteitsredes, of as \'n noodrespons op \'n uitbuiting of kwesbaarheid.',
	'HideLocked'				=> 'Versteek ontoeganklike bladsye:',
	'HideLockedInfo'			=> 'As die gebruiker nie toestemming het om die bladsy te lees nie, word dit in verskillende bladsylyste versteek (die skakel wat in die teks geplaas is, sal egter steeds sigbaar wees).',
	'RemoveOnlyAdmins'			=> 'Net administrateurs kan bladsye skrap:',
	'RemoveOnlyAdminsInfo'		=> 'Weiger almal behalwe administrateurs die vermoe om bladsye te skrap. Die eerste beperking geld vir die eienaars van gewone bladsye.',
	'OwnersRemoveComments'		=> 'Eienaars van bladsye kan kommentaar skrap:',
	'OwnersRemoveCommentsInfo'	=> 'Laat bladsy-eienaars toe om kommentaar op hul bladsye te moderer.',
	'OwnersEditCategories'		=> 'Eienaars kan bladsy-kategorieë wysig:',
	'OwnersEditCategoriesInfo'	=> 'Laat eienaars toe om u site se lys van bladsy-kategorieë te wysig (woorde byvoeg, woorde skrap) en aan \'n bladsy toe te ken.',
	'TermHumanModeration'		=> 'Verloop van menslike moderering:',
	'TermHumanModerationInfo'	=> 'Moderators kan net kommentaar wysig as dit nie langer as hierdie aantal dae gelede geskep is nie (hierdie beperking geld nie vir die laaste kommentaar in die onderwerp nie).',

	'UserCanDeleteAccount'		=> 'Laat gebruikers toe om hul rekeninge te skrap',

	// Security settings
	'SecuritySettingsInfo'		=> 'Parameters verantwoordelik vir die algehele veiligheid van die platform, veiligheidsbeperkings en bykomende sekuriteitssubsisteme.',
	'SecuritySettingsUpdated'	=> 'Sekuriteitsinstellings opgedateer',

	'AllowRegistration'			=> 'Registreer aanlyn:',
	'AllowRegistrationInfo'		=> 'Maak gebruikersregistrasie oop. As hierdie opsie afgeskakel word, word vrye registrasie verhoed, maar die siteadministrateur sal steeds gebruikers kan registreer.',
	'ApproveNewUser'			=> 'Goedkeur nuwe gebruikers:',
	'ApproveNewUserInfo'		=> 'Laat administrateurs toe om gebruikers goed te keur sodra hulle registreer. Net goedgekeurde gebruikers sal toegelaat word om by die site aan te meld.',
	'PersistentCookies'			=> 'Volhouende koekies:',
	'PersistentCookiesInfo'		=> 'Laat volhouende koekies toe.',
	'DisableWikiName'			=> 'Skakel WikiName uit:',
	'DisableWikiNameInfo'		=> 'Skakel die verpligtende gebruik van \'n WikiName vir gebruikers uit. Laat gebruikersregistrasie met tradisionele byname toe eerder as gedwonge name in CamelCase-formaat (d.w.z. NaamVanfamilienaam).',
	'UsernameLength'			=> 'Gebruikersnaamlengte:',
	'UsernameLengthInfo'		=> 'Minimum en maksimum aantal karakters in gebruikersname.',

	'EmailSection'				=> 'E-pos',
	'AllowEmailReuse'			=> 'Laat hergebruik van e-posadresse toe:',
	'AllowEmailReuseInfo'		=> 'Verskillende gebruikers kan met dieselfde e-posadresse registreer.',
	'EmailConfirmation'			=> 'Dwing e-posbevestiging af:',
	'EmailConfirmationInfo'		=> 'Vereis dat die gebruiker hul e-posadresse verifieer voordat hulle kan aanmeld.',
	'AllowedEmailDomains'		=> 'Toegestane e-posdomeine:',
	'AllowedEmailDomainsInfo'	=> 'E-posdomeine geskei met kommas, byv. <code>example.com, local.lan</code> ens. Indien nie gespecifiseer nie, word alle e-posdomeine toegestaan.',
	'ForbiddenEmailDomains'		=> 'Verbode e-posdomeine:',
	'ForbiddenEmailDomainsInfo'	=> 'Verbode e-posdomeine geskei met kommas, byv. <code>example.com, local.lan</code> ens. Werk net effektief as die lys van toegestane e-posdomeine leeg is.',

	'CaptchaSection'			=> 'CAPTCHA',
	'EnableCaptcha'				=> 'Aktiveer captcha:',
	'EnableCaptchaInfo'			=> 'Indien geaktiveer, sal captcha in die volgende gevalle gewys word, of wanneer \'n sekuriteitsdrempel bereik word.',
	'CaptchaComment'			=> 'Nuwe kommentaar:',
	'CaptchaCommentInfo'		=> 'As beskerming teen gemorspos, moet ongeregistreerde gebruikers captcha voltooi voordat die kommentaar gepos word.',
	'CaptchaPage'				=> 'Nuwe bladsy:',
	'CaptchaPageInfo'			=> 'As beskerming teen gemorspos, moet ongeregistreerde gebruikers captcha voltooi voordat \'n nuwe bladsy geskep word.',
	'CaptchaEdit'				=> 'Wysig bladsy:',
	'CaptchaEditInfo'			=> 'As beskerming teen gemorspos, moet ongeregistreerde gebruikers captcha voltooi voordat bladsye gewysig word.',
	'CaptchaRegistration'		=> 'Registrasie:',
	'CaptchaRegistrationInfo'	=> 'As beskerming teen gemorspos, moet ongeregistreerde gebruikers captcha voltooi voordat hulle registreer.',

	'TlsSection'				=> 'TLS-instellings',
	'TlsConnection'				=> 'TLS-verbinding:',
	'TlsConnectionInfo'			=> 'Gebruik \'n TLS-beveiligde verbinding. <span class="cite">Aktiveer die vereiste vooraf-geïnstalleerde TLS-sertifikaat op die bediener, anders verloor u toegang tot die administrasiepaneel!</span><br>Dit bepaal ook of die Cookie Secure Flag gestel is: Die <code>secure</code>-vlag dui aan of koekies slegs oor beveiligde verbindings gestuur moet word.',
	'TlsImplicit'				=> 'Verpligte TLS:',
	'TlsImplicitInfo'			=> 'Dwing die kliënt om van HTTP na HTTPS te herverbind. Met die opsie afgeskakel, kan die kliënt die site deur \'n oop HTTP-kanal besoek.',

	'HttpSecurityHeaders'		=> 'HTTP-sekuriteitskopstukke',
	'EnableSecurityHeaders'		=> 'Aktiveer sekuriteitskopstukke:',
	'EnableSecurityHeadersinfo'	=> 'Stel sekuriteitskopstukke (raamuitskakeling, klik-kapings/XSS/CSRF-beskerming). <br>CSP kan in sekere situasies probleme veroorsaak (bv. tydens ontwikkeling), of wanneer plugins gebruik word wat op ekstern gehoste hulpbronne soos beelde of skripte staat. <br>Die uitschakeling van Content Security Policy is \'n sekuriteitsrisiko!',
	'Csp'						=> 'Content Security Policy (CSP):',
	'CspInfo'					=> 'Die konfigurering van CSP behels die besluit watter beleide u wil afdwing, en dan om dit te konfigureer en Content-Security-Policy te gebruik om u beleid te vestig.',
	'PolicyModes'	=> [
		'0'		=> 'uitgeskakel',
		'1'		=> 'stipt',
		'2'		=> 'eie',
	],
	'PermissionsPolicy'			=> 'Toestemmingsbeleid:',
	'PermissionsPolicyInfo'		=> 'Die HTTP Permissions-Policy-kopstuk bied \'n meganisme om verskeide kragtige blaaierfunksies uitdruklik aan of af te skakel.',
	'ReferrerPolicy'			=> 'Verwyserbeleid:',
	'ReferrerPolicyInfo'		=> 'Die Referrer-Policy-HTTP-kopstuk bepaal watter verwyserinligting, wat in die Referer-kopstuk gestuur word, in antwoorde ingesluit moet word.',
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

	'UserPasswordSection'		=> 'Volhouing van gebruikerswagwoorde',
	'PwdMinChars'				=> 'Minimum wagwoordlengte:',
	'PwdMinCharsInfo'			=> 'Langere wagwoorde is noodwendig veiliger as korter wagwoorde (bv. 12 tot 16 karakters).<br>Die gebruik van wagwoordfrases eerder as wagwoorde word aangemoedig.',
	'AdminPwdMinChars'			=> 'Minimum administratiewe wagwoordlengte:',
	'AdminPwdMinCharsInfo'		=> 'Langere wagwoorde is noodwendig veiliger as korter wagwoorde (bv. 15 tot 20 karakters).<br>Die gebruik van wagwoordfrases eerder as wagwoorde word aangemoedig.',
	'PwdCharComplexity'			=> 'Die vereiste wagwoordkompleksiteit:',
	'PwdCharClasses'	=> [
		'0'		=> 'nie getoets nie',
		'1'		=> 'enige letters + nommers',
		'2'		=> 'hoofletters en kleinletters + nommers',
		'3'		=> 'hoofletters en kleinletters + nommers + karakters',
	],
	'PwdUnlikeLogin'			=> 'Bykomende kompleksiteit:',
	'PwdUnlikes'	=> [
		'0'		=> 'nie getoets nie',
		'1'		=> 'wagwoord is nie identies aan die aanmelding nie',
		'2'		=> 'wagwoord bevat nie die gebruikersnaam nie',
	],

	'LoginSection'				=> 'Aanmelding',
	'MaxLoginAttempts'			=> 'Maksimum aantal aanmeldpogings per gebruikersnaam:',
	'MaxLoginAttemptsInfo'		=> 'Die aantal aanmeldpogings wat vir \'n enkele rekening toegelaat word voordat die anti-spambot-taak geïnstigeer word. Voer 0 in om te voorkom dat die anti-spambot-taak vir afsonderlike gebruikersrekeninge geïnstigeer word.',
	'IpLoginLimitMax'			=> 'Maksimum aantal aanmeldpogings per IP-adres:',
	'IpLoginLimitMaxInfo'		=> 'Die drempel van aanmeldpogings wat vanaf \'n enkele IP-adres toegelaat word voordat \'n anti-spambot-taak geïnstigeer word. Voer 0 in om te voorkom dat die anti-spambot-taak deur IP-adresse geïnstigeer word.',

	'FormsSection'				=> 'Vorms',
	'FormTokenTime'				=> 'Maksimum tyd om vorms in te dien:',
	'FormTokenTimeInfo'			=> 'Die tyd waarbinne \'n gebruiker \'n vorm moet indien (in sekondes).<br> Let op dat \'n vorm ongeldig kan word as die sessie verval, ongeag hierdie instelling.',

	'SessionLength'				=> 'Verloop van die sessiekoekie:',
	'SessionLengthInfo'			=> 'Die lewensduur van die gebruikers se sessiekoekie standaard (in dae).',
	'CommentDelay'				=> 'Anti-stroom vir kommentare:',
	'CommentDelayInfo'			=> 'Die minimumvertraging tussen die publikasie van nuwe gebruikerskommentaar (in sekondes).',
	'IntercomDelay'				=> 'Anti-stroom vir persoonlike kommunikasie:',
	'IntercomDelayInfo'			=> 'Die minimumvertraging tussen die stuur van private boodskappe (in sekondes).',
	'RegistrationDelay'			=> 'Tydsperre vir registrasie:',
	'RegistrationDelayInfo'		=> 'Die minimum tydsperre vir die invul van die registrasievorm om masjiene van mense te onderskei (in sekondes).',

	// Formatter settings
	'FormatterSettingsInfo'		=> 'Groep parameters wat verantwoordelik is vir fynafstelling van die webwerf. Verander hulle nie tensy u seker is van hul werking.',
	'FormatterSettingsUpdated'	=> 'Formateringsinstellings opgedateer',

	'TextHandlerSection'		=> 'Teksthanterer:',
	'Typografica'				=> 'Tipografiese proefleser:',
	'TypograficaInfo'			=> 'Deaktivering van hierdie opsie sal die prosesse van die byvoeging van kommentaar en die stoor van bladsye bespoedig.',
	'Paragrafica'				=> 'Paragrafica-aanmerkings:',
	'ParagraficaInfo'			=> 'Soortgelyk aan die vorige opsie, maar sal lei tot die ontkoppeling van die onwerklike outomatiese inhoudsopgawe (<code>{{toc}}</code>).',
	'AllowRawhtml'				=> 'Globale HTML-ondersteuning:',
	'AllowRawhtmlInfo'			=> 'Hierdie opsie kan potensieel onveilig wees vir \'n oop webwerf.',
	'SafeHtml'					=> 'HTML-filtering:',
	'SafeHtmlInfo'				=> 'Voorkom dat gevaarlike HTML-objekte gestoor word. Die uitskakel van die filter op \'n oop webwerf met HTML-ondersteuning is <span class="underline">uiterst</span> onwenslik!',

	'WackoFormatterSection'		=> 'Wiki-teksformateerder (Wacko-formateerder)',
	'X11colors'					=> 'Gebruik van X11-kleure:',
	'X11colorsInfo'				=> 'Brei die beskikbare kleure uit vir <code>??(color) background??</code> en <code>!!(color) text!!</code> Deaktivering van hierdie opsie bespoedig die prosesse van die byvoeging van kommentaar en die stoor van bladsye.',
	'WikiLinks'					=> 'Skakel wikilinks uit:',
	'WikiLinksInfo'				=> 'Skakel koppeling vir <code>CamelCaseWords</code> uit: U CamelCase-woorde sal nie meer direk na \'n nuwe bladsy gekoppel word nie. Dit is nuttig wanneer u met verskillende naamruimtes/bondels werk. Standaard is dit af.',
	'BracketsLinks'				=> 'Skakel hakieskakels uit:',
	'BracketsLinksInfo'			=> 'Skakel die <code>[[link]]</code>- en <code>((link))</code>-sintaksis uit.',
	'Formatters'				=> 'Skakel formateerders uit:',
	'FormattersInfo'			=> 'Skakel die <code>%%code%%</code>-sintaksis uit, wat vir oorsigmakers gebruik word.',
	'LegacyInlineCode'			=> 'Ontleed ingevoegde kode',
	'LegacyInlineCodeInfo'		=> 'Ontleed wiki-opmaak binne <code>##code##</code> (<span class="cite">verouderd, sal verwyder word</span>)',

	'DateFormatsSection'		=> 'Datumformate',
	'DateFormat'				=> 'Die datumformaat:',
	'DateFormatInfo'			=> '(dag, maand, jaar)',
	'TimeFormat'				=> 'Die tydformaat:',
	'TimeFormatInfo'			=> '(uur, minuut)',
	'TimeFormatSeconds'			=> 'Die formaat van die presiese tyd:',
	'TimeFormatSecondsInfo'		=> '(ure, minute, sekondes)',
	'NameDateMacro'				=> 'Die formaat van die <code>::@::</code>-makro:',
	'NameDateMacroInfo'			=> '(naam, tyd), bv. <code>UserName (17.11.2016 16:48)</code>',
	'Timezone'					=> 'Tydsone:',
	'TimezoneInfo'				=> 'Tydsone om te gebruik wanneer tye aan gebruikers wat nie aangemeld is nie (gaste) gewys word. Aangemelde gebruikers kan hul tydsone in hul gebruikersinstellings verander.',
	'AmericanDate'				=> 'Amerikaanse datum:',
	'AmericanDateInfo'			=> 'Gebruik die Amerikaanse datumformaat as standaard vir Engels.',

	'Canonical'					=> 'Gebruik ten volle kanoniese URL\'s:',
	'CanonicalInfo'				=> 'Alle skakels word as absolute URL\'s in die vorm %1 geskep. URL\'s wat relatief is tot die bedienerwortel in die vorm %2 behoort verkies te word.',
	'LinkTarget'				=> 'Waar word eksterne skakels geopen:',
	'LinkTargetInfo'			=> 'Open elke eksterne skakel in \'n nuwe blaaiervenster. Voeg <code>target="_blank"</code> by die skakelsintaksis.',
	'Noreferrer'				=> 'noreferrer:',
	'NoreferrerInfo'			=> 'Vereis dat die blaaier geen HTTP-verwysingskopskrif moet stuur nie as die gebruiker die hiperskakel volg nie. Voeg <code>rel="noreferrer"</code> by die skakelsintaksis.',
	'Nofollow'					=> 'nofollow:',
	'NofollowInfo'				=> 'Vertel soekmachines dat die hiperskakels nie die bladsyrangering van die teikenbladsy in die soekmasjina-indeks moet beïnvloed nie. Voeg <code>rel="nofollow"</code> by die skakelsintaksis.',
	'UrlsUnderscores'			=> 'Vorm adresse (URL\'s) met onderstrepings:',
	'UrlsUnderscoresInfo'		=> 'Byvoorbeeld, %1 word %2 met hierdie opsie.',
	'ShowSpaces'				=> 'Wys spasies in WikiName:',
	'ShowSpacesInfo'			=> 'Wys spasies in WikiName, bv. <code>MyName</code> word met hierdie opsie as <code>My Name</code> vertoon.',
	'NumerateLinks'				=> 'Nummerer skakels in drukweergawe:',
	'NumerateLinksInfo'			=> 'Nummerer en lys al die skakels onderaan die drukweergawe met hierdie opsie.',
	'YouareHereText'			=> 'Skakel selfverwysingskakels uit en visualiseer hulle:',
	'YouareHereTextInfo'		=> 'Visualiseer skakels na dieselfde bladsy met <code>&lt;b&gt;####&lt;/b&gt;</code>. Alle skakels na jouself verloor hul skakelopmaak, maar word as vet teks vertoon.',

	// Pages settings
	'PagesSettingsInfo'			=> 'Hier kan u die stelselbasisbladsye wat binne die wiki gebruik word stel of verander. Maak seker dat u nie vergeet om die ooreenstemmende bladsye in die wiki ooreenkomstig u instellings hier te skep of verander nie.',
	'PagesSettingsUpdated'		=> 'Basisbladsy-instellings opgedateer',

	'ListCount'					=> 'Aantal items per lys:',
	'ListCountInfo'				=> 'Aantal items wat op elke lys vir \'n gas gewys word, of die standaardwaarde vir nuwe gebruikers.',

	'ForumSection'				=> 'Forumopsies',
	'ForumCluster'				=> 'Forumbondel:',
	'ForumClusterInfo'			=> 'Wortelbondel vir die forumafdeling (aksie %1).',
	'ForumTopics'				=> 'Aantal onderwerpe per bladsy:',
	'ForumTopicsInfo'			=> 'Aantal onderwerpe wat op elke bladsy van die lys in die forumafdelings gewys word (aksie %1).',
	'CommentsCount'				=> 'Aantal kommentare per bladsy:',
	'CommentsCountInfo'			=> 'Aantal kommentare wat op elke bladsy se kommentaarlys gewys word. Dit geld vir alle kommentare op die webwerf, nie net dié wat in die forum gepos is nie.',

	'NewsSection'				=> 'Nuusafdeling',
	'NewsCluster'				=> 'Bondel vir die nuus:',
	'NewsClusterInfo'			=> 'Wortelbondel vir die nuusafdeling (aksie %1).',
	'NewsStructure'				=> 'Nuusbondelstruktuur:',
	'NewsStructureInfo'			=> 'Berg die artikels opsioneel in subbondels volgens jaar/maand of week (bv. <code>[cluster]/[year]/[month]</code>).',

	'LicenseSection'			=> 'Lisensie',
	'DefaultLicense'			=> 'Standaardlisensie:',
	'DefaultLicenseInfo'		=> 'Onder watter lisensie u inhoud vrygestel kan word.',
	'EnableLicense'				=> 'Aanskakel lisensie:',
	'EnableLicenseInfo'			=> 'Aanskakel om lisensie-inligting te wys.',
	'LicensePerPage'			=> 'Lisensie per bladsy:',
	'LicensePerPageInfo'		=> 'Laat lisensie per bladsy toe, wat die bladsy-eienaar via bladsy-eienskappe kan kies.',

	'ServicePagesSection'		=> 'Diensbladsye',
	'RootPage'					=> 'Tuisbladsy:',
	'RootPageInfo'				=> 'Etiket van u hoofbladsy, word outomaties geopen wanneer \'n gebruiker u webwerf besoek.',

	'PrivacyPage'				=> 'Privaatheidspolicy:',
	'PrivacyPageInfo'			=> 'Die bladsy met die privaatheidspolicy van die webwerf.',

	'TermsPage'					=> 'Beleide en reëls:',
	'TermsPageInfo'				=> 'Die bladsy met die reëls van die webwerf.',

	'SearchPage'				=> 'Soek:',
	'SearchPageInfo'			=> 'Bladsy met die soekvorm (aksie %1).',
	'RegistrationPage'			=> 'Registrasie:',
	'RegistrationPageInfo'		=> 'Bladsy vir die registrasie van nuwe gebruikers (aksie %1).',
	'LoginPage'					=> 'Gebruikersaanmelding:',
	'LoginPageInfo'				=> 'Aanmeldbladsy op die webwerf (aksie %1).',
	'SettingsPage'				=> 'Gebruikersinstellings:',
	'SettingsPageInfo'			=> 'Bladsy om die gebruikersprofiel aan te pas (aksie %1).',
	'PasswordPage'				=> 'Verander wagwoord:',
	'PasswordPageInfo'			=> 'Bladsy met \'n vorm om die gebruikerswagwoord te verander of na te gaan (aksie %1).',
	'UsersPage'					=> 'Gebruikerslys:',
	'UsersPageInfo'				=> 'Bladsy met \'n lys van geregistreerde gebruikers (aksie %1).',
	'CategoryPage'				=> 'Kategorie:',
	'CategoryPageInfo'			=> 'Bladsy met \'n lys van gekategoriseerde bladsye (aksie %1).',
	'GroupsPage'				=> 'Groepe:',
	'GroupsPageInfo'			=> 'Bladsy met \'n lys van werkgroepe (aksie %1).',
	'WhatsNewPage'				=> 'Wat is nu:',
	'WhatsNewPageInfo'			=> 'Bladsy met \'n lys van alle nuwe, verwyderde of veranderde bladsye, nuwe aanhegsels en kommentare. (aksie %1).',
	'ChangesPage'				=> 'Onlangse veranderinge:',
	'ChangesPageInfo'			=> 'Bladsy met \'n lys van die laasstewysigde bladsye (aksie %1).',
	'CommentsPage'				=> 'Onlangse kommentare:',
	'CommentsPageInfo'			=> 'Bladsy met \'n lys van onlangse kommentare op die bladsy (aksie %1).',
	'RemovalsPage'				=> 'Verwyderde bladsye:',
	'RemovalsPageInfo'			=> 'Bladsy met \'n lys van onlangs verwyderde bladsye (aksie %1).',
	'WantedPage'				=> 'Gesoekte bladsye:',
	'WantedPageInfo'			=> 'Bladsy met \'n lys van ontbrekende bladsye waarna verwys word (aksie %1).',
	'OrphanedPage'				=> 'Verweesde bladsye:',
	'OrphanedPageInfo'			=> 'Bladsy met \'n lys van bestaande bladsye wat nie deur skakels aan enige ander bladsy verwant is nie (aksie %1).',
	'SandboxPage'				=> 'Speelgrond:',
	'SandboxPageInfo'			=> 'Bladsy waar gebruikers hul wiki-opmaakvaardighede kan oefen.',
	'HelpPage'					=> 'Hulp:',
	'HelpPageInfo'				=> 'Die dokumentasieafdeling vir die gebruik van webwerf gereedskap.',
	'IndexPage'					=> 'Indeks:',
	'IndexPageInfo'				=> 'Bladsy met \'n lys van alle bladsye (aksie %1).',
	'RandomPage'				=> 'Willekeurig:',
	'RandomPageInfo'			=> 'Laai \'n willekeurige bladsy (aksie %1).',


	// Notification settings
	'NotificationSettingsInfo'	=> 'Parameters vir kennisgewings van die platform.',
	'NotificationSettingsUpdated'	=> 'Kennisgewinginstellings opgedateer',

	'EmailNotification'			=> 'E-poskennisgewing:',
	'EmailNotificationInfo'		=> 'Laat e-poskennisgewings toe. Stel dit op Geïnkorp om e-poskennisgewings aan te skakel, of op Afgeskakel om hulle af te skakel. Let op dat die afskakel van e-poskennisgewings geen invloed het op e-posse wat as deel van die gebruikerregistrasieproses gegenereer word nie.',
	'Autosubscribe'				=> 'Automatiese abonnenting:',
	'AutosubscribeInfo'			=> 'Kennisgee die bladsy-eienaar outomaties van veranderinge af.',

	'NotificationSection'		=> 'Standaardkennisgewinginstellings vir gebruikers',
	'NotifyPageEdit'			=> 'Kennisgee bladsywysiging af:',
	'NotifyPageEditInfo'		=> 'Hangende - Stuur \'n e-poskennisgewing net vir die eerste verandering totdat die gebruiker die bladsy weer besoek.',
	'NotifyMinorEdit'			=> 'Kennisgee geringe wysiging af:',
	'NotifyMinorEditInfo'		=> 'Stuur kennisgewings ook vir geringe wysigings.',
	'NotifyNewComment'			=> 'Kennisgee nuwe kommentaar af:',
	'NotifyNewCommentInfo'		=> 'Hangende - Stuur \'n e-poskennisgewing net vir die eerste kommentaar totdat die gebruiker die bladsy weer besoek.',

	'NotifyUserAccount'			=> 'Kennisgee nuwe gebruikersrekening af:',
	'NotifyUserAccountInfo'		=> 'Die admin word kennis gegee wanneer \'n nuwe gebruiker met die registrasievorm geskep is.',
	'NotifyUpload'				=> 'Kennisgee lêeroplaai af:',
	'NotifyUploadInfo'			=> 'Die moderators word kennis gegee wanneer \'n lêer opgelaai is.',

	'PersonalMessagesSection'	=> 'Persoonlike boodskappe',
	'AllowIntercomDefault'		=> 'Laat tussengroetboodskappe toe:',
	'AllowIntercomDefaultInfo'	=> 'As hierdie opsie aangeskakel word, kan ander gebruikers tussengroetboodskappe na die ontvanger se e-posadres stuur sonder om die adres te openbaar.',
	'AllowMassemailDefault'		=> 'Laat massae-pos toe:',
	'AllowMassemailDefaultInfo'	=> 'Stuur slegs boodskappe aan dié gebruikers wat admins toestemming gegee het om hulle inligting per e-pos te stuur.',

	// Resync settings
	'Synchronize'				=> 'Sinchroniseer',
	'UserStatsSynched'			=> 'Gebruikersstatistieke gesinchroniseer.',
	'PageStatsSynched'			=> 'Bladsystatistieke gesinchroniseer.',
	'FeedsUpdated'				=> 'RSS-strome opgedateer.',
	'SiteMapCreated'			=> 'Die nuwe weergawe van die terreinplan is suksesvol geskep.',
	'ParseNextBatch'			=> 'Ontleed volgende bondel bladsye:',
	'WikiLinksRestored'			=> 'Wikilinks herstel.',

	'LogUserStatsSynched'		=> 'Gebruikersstatistieke gesinchroniseer',
	'LogPageStatsSynched'		=> 'Bladsystatistieke gesinchroniseer',
	'LogFeedsUpdated'			=> 'RSS-strome gesinchroniseer',
	'LogPageBodySynched'		=> 'Bladsyliggaam en skakels weer ontleed',

	'UserStats'					=> 'Gebruikersstatistieke',
	'UserStatsInfo'				=> 'Gebruikersstatistieke (aantal kommentare, bladsye in eiendom, hersienings en lêers) kan in sommige situaties van die werklike data afwyk. <br>Hierdie bewerking laat die statistieke bywerk om ooreen te stem met die werklike data in die databasis.',
	'PageStats'					=> 'Bladsystatistieke',
	'PageStatsInfo'				=> 'Bladsystatistieke (aantal kommentare, lêers en hersienings) kan in sommige situaties van die werklike data afwyk. <br>Hierdie bewerking laat die statistieke bywerk om ooreen te stem met die werklike data in die databasis.',

	'AttachmentsInfo'			=> 'Dateer die lêerhash vir alle aanhegsels in die databasis op.',
	'AttachmentsSynched'		=> 'Alle lêeraanhegsels is weer gehash',
	'LogAttachmentsSynched'		=> 'Alle lêeraanhegsels is weer gehash',

	'Feeds'						=> 'Strome',
	'FeedsInfo'					=> 'In die geval van direkte redigering van bladsye in die databasis, weerspieël die inhoud van RSS-strome dalk nie die aangebringe veranderinge nie. <br>Hierdie funksie sinchroniseer die RSS-kanale met die huidige toestand van die databasis.',
	'XmlSiteMap'				=> 'XML-terreinplan',
	'XmlSiteMapInfo'			=> 'Hierdie funksie sinchroniseer die XML-terreinplan met die huidige toestand van die databasis.',
	'XmlSiteMapPeriod'			=> 'Periode %1 dae. Laaste geskryf %2.',
	'XmlSiteMapView'			=> 'Wys terreinplan in \'n nuwe venster.',

	'ReparseBody'				=> 'Ontleed alle bladsye weer',
	'ReparseBodyInfo'			=> 'Maak <code>body_r</code> in die bladsytabel leeg, sodat elke bladsy by die volgende bladsybeskouing weer weergegee word. Dit kan nuttig wees as u die formateerder verander het of die domein van u wiki verander het.',
	'PreparsedBodyPurged'		=> 'Veld <code>body_r</code> in die bladsytabel geleeg.',

	'WikiLinksResync'			=> 'Wikilinks',
	'WikiLinksResyncInfo'		=> 'Her-render alle binnensite-skakels en herstel die inhoud van die <code>page_link</code>- en <code>file_link</code>-tabelle in geval van skade of verplasing (dit kan aansienlike tyd neem).',
	'RecompilePage'				=> 'Hercompileer alle bladsye (uiterst kosbaar)',
	'ResyncOptions'				=> 'Bykomende opsies',
	'RecompilePageLimit'		=> 'Aantal bladsye om gelyktydig te ontleed.',

	// Email settings
	'EmaiSettingsInfo'			=> 'Hierdie inligting word gebruik wanneer die enjin e-posse aan u gebruikers stuur. Maak seker dat die e-posadres wat u spesifiseer geldig is, aangesien enige teruggestuurde of onaflewerbare boodskappe waarskynlik na daardie adres gestuur sal word. As u gasheerdiensverskaffer nie \'n eie (PHP-gebaseerde) e-posdiens verskaf nie, kan u boodskappe eerder direk met SMTP stuur. Dit vereis die adres van \'n geskikte bediener (vra u gasheerdiensverskaffer indien nodig). As die bediener verifikasie vereis (en slegs as dit dit doen), voer die nodige gebruikersnaam, wagwoord en verifikasie-metode in.',

	'EmailSettingsUpdated'		=> 'E-posinstellings opgedateer',

	'EmailFunctionName'			=> 'Naam van e-posfunksie:',
	'EmailFunctionNameInfo'		=> 'Die e-posfunksie wat gebruik word om boodskappe deur PHP te stuur.',
	'UseSmtpInfo'				=> 'Kies <code>SMTP</code> as u wil of moet e-pos via \'n benoemde bediener stuur eerder as via die plaaslike posfunksie.',

	'EnableEmail'				=> 'Aanskakel e-posse:',
	'EnableEmailInfo'			=> 'Aanskakel die stuur van e-posse.',

	'EmailIdentitySettings'		=> 'Webwerf-e-posidentiteite',
	'FromEmailName'				=> 'Afsendernaam:',
	'FromEmailNameInfo'			=> 'Die afsendernaam wat gebruik word vir die <code>From:</code>-kopskrif van alle e-poskennisgewings wat vanaf die webwerf gestuur word.',
	'EmailSubjectPrefix'		=> 'Onderwerpvoorvoegsel:',
	'EmailSubjectPrefixInfo'	=> 'Alternatiewe e-posonderwerpvoorvoegsel, bv. <code>[Prefix] Topic</code>. Indien nie gedefinieer nie, is die standaardvoorvoegsel Webwerfnaam: %1.',

	'NoReplyEmail'				=> 'Nie-antwoordadres:',
	'NoReplyEmailInfo'			=> 'Hierdie adres, bv. <code>noreply@example.com</code>, sal verskyn in die <code>From:</code>-e-posadresveld van alle e-poskennisgewings wat vanaf die webwerf gestuur word.',
	'AdminEmail'				=> 'E-pos van die webwerfeienaar:',
	'AdminEmailInfo'			=> 'Hierdie adres word vir admin-doeleindes gebruik, soos kennisgewing van \'n nuwe gebruiker.',
	'AbuseEmail'				=> 'E-posdiens vir misbruik:',
	'AbuseEmailInfo'			=> 'Adres vir versoeke oor dringende sake: registrasie vir \'n buitelandse e-pos, ens. Dit kan dieselfde wees as die webwerfeienaar se e-pos.',

	'SendTestEmail'				=> 'Stuur \'n toets-e-pos',
	'SendTestEmailInfo'			=> 'Hierdie sal \'n toets-e-pos stuur na die adres wat in u rekening gedefinieer is.',
	'TestEmailSubject'			=> 'U wiki is korrek gekonfigureer om e-posse te stuur',
	'TestEmailBody'				=> 'As u hierdie e-pos ontvang het, is u wiki korrek gekonfigureer om e-posse te stuur.',
	'TestEmailMessage'			=> 'Die toets-e-pos is gestuur.<br>As u dit nie ontvang nie, kontroleer asseblief u e-poskonfigurasie-instellings.',

	'SmtpSettings'				=> 'SMTP-instellings',
	'SmtpAutoTls'				=> 'Geleentheids-TLS:',
	'SmtpAutoTlsInfo'			=> 'Aanskakel enkripsie outomaties as dit sien dat die bediener TLS-enkripsie adverteer (nadat u met die bediener verbind het), selfs as u nie die verbindingsmodus vir <code>SMTPSecure</code> gestel het nie.',
	'SmtpConnectionMode'		=> 'Verbindingsmodus vir SMTP:',
	'SmtpConnectionModeInfo'	=> 'Word slegs gebruik as \'n gebruikersnaam/wagwoord vereis word. Vra u verskaffer as u onseker is watter metode om te gebruik.',
	'SmtpPassword'				=> 'SMTP-wagwoord:',
	'SmtpPasswordInfo'			=> 'Voer slegs \'n wagwoord in as u SMTP-bediener dit vereis.<br><em><strong>Waarskuwing:</strong> Hierdie wagwoord sal as gewone teks in die databasis gestoor word en is sigbaar vir almal wat toegang tot u databasis het of u konfigurasiebladsy kan sien.</em>',
	'SmtpPort'					=> 'SMTP-bedienerpoort:',
	'SmtpPortInfo'				=> 'Verander dit net as u weet dat u SMTP-bediener op \'n ander poort is. <br>(standaard: <code>tls</code> op poort 587 (of moontlik 25) en <code>ssl</code> op poort 465).',
	'SmtpServer'				=> 'SMTP-bedieneradres:',
	'SmtpServerInfo'			=> 'Let op dat u die protokol moet verskaf wat u bediener gebruik. As u SSL gebruik, moet dit <code>ssl://mail.example.com</code> wees.',
	'SmtpUsername'				=> 'SMTP-gebruikersnaam:',
	'SmtpUsernameInfo'			=> 'Voer slegs \'n gebruikersnaam in as u SMTP-bediener dit vereis.',

	// Upload settings
	'UploadSettingsInfo'		=> 'Hier kan u die hoofinstellings vir aanhegsels en die verwante spesiale kategorieë konfigureer.',
	'UploadSettingsUpdated'		=> 'Oplaai-instellings opgedateer',

	'FileUploadsSection'		=> 'Lêeroplaaie',
	'RegisteredUsers'			=> 'geregistreerde gebruikers',
	'RightToUpload'				=> 'Toestemming om lêers op te laai:',
	'RightToUploadInfo'			=> '<code>admins</code> beteken dat slegs gebruikers wat aan die admins-groep behoort lêers kan oplaai. <code>1</code> beteken dat oplaai vir geregistreerde gebruikers oop is. <code>0</code> beteken dat oplaai uitgeskakel is.',
	'UploadMaxFilesize'			=> 'Maksimum lêergrootte:',
	'UploadMaxFilesizeInfo'		=> 'Maksimum grootte van elke lêer. As hierdie waarde 0 is, word die maksimum oplaaibare lêergrootte slegs deur u PHP-konfigurasie beperk.',
	'UploadQuota'				=> 'Totale aanhegselkwota:',
	'UploadQuotaInfo'			=> 'Maksimum skyfruimte beskikbaar vir aanhegsels vir die hele wiki, met <code>0</code> wat onbeperk beteken. %1 gebruik.',
	'UploadQuotaUser'			=> 'Bergingskwota per gebruiker:',
	'UploadQuotaUserInfo'		=> 'Beperking op die kwota van berging wat een gebruiker kan oplaai, met <code>0</code> wat onbeperk beteken.',

	'FileTypes'					=> 'Lêertipes',
	'UploadOnlyImages'			=> 'Laat slegs die oplaai van beelde toe:',
	'UploadOnlyImagesInfo'		=> 'Laat slegs die oplaai van beeldlêers op die bladsy toe.',
	'AllowedUploadExts'			=> 'Toegestane lêertipes:',
	'AllowedUploadExtsInfo'		=> 'Toegestane uitbreidings vir die oplaai van lêers, met komma\'s geskei (d.w.z. <code>png, ogg, mp4</code>); andersins is alle lêeruitbreidings toegestaan.<br>U behoort die toegestane lêeruitbreidings tot die minimum te beperk wat nodig is vir u webwerf se behoorlike funksionering.',
	'CheckMimetype'				=> 'Kontroleer MIME-tipe:',
	'CheckMimetypeInfo'			=> 'Sommige blaaier kan misleid word om \'n onregte MIME-tipe vir opgelaaide lêers aan te neem. Hierdie opsie verseker dat sulke lêers wat waarskynlik hierdie probleem veroorsaak, geweier word.',
	'SvgSanitizer'				=> 'SVG-sanitizeerder:',
	'SvgSanitizerInfo'			=> 'Hierdie maak dit moontlik om SVG-lêers te sanitiseer en voorkom dat SVG/XML-kwetsbaarhede opgelaai word.',
	'TranslitFileName'			=> 'Translitereer lêernames:',
	'TranslitFileNameInfo'		=> 'As dit toepaslik is en daar geen behoefte aan Unicode-karakters is nie, word dit sterk aanbeveel om slegs alfanumeriese karakters in lêernames te aanvaar.',
	'TranslitCaseFolding'		=> 'Verander lêernames na kleinletters:',
	'TranslitCaseFoldingInfo'	=> 'Hierdie opsie is slegs effektief met aktiewe transliterasie.',

	'Thumbnails'				=> 'Kleinskaleweergawes',
	'CreateThumbnail'			=> 'Skep kleinskaleweergawe:',
	'CreateThumbnailInfo'		=> 'Skep \'n kleinskaleweergawe in alle moontlike situasies.',
	'ImageQuality'				=> 'Voorinstelling vir beeldkwaliteit:',
	'ImageQualityInfo'			=> 'Kwaliteit wanneer \'n kleinskaleweergawe geskaal word. Voorinstellings wat waardes per kodekie kies en \'n vergelykbare waarnemingsresultaat lewer.',
	'MaxImageArea'				=> 'Maksimum beeldoppervlak:',
	'MaxImageAreaInfo'			=> 'Die maksimum aantal pixele wat \'n bronbeeld kan hê. Dit beperk die geheuegebruik vir die ontklepingskant van die beeldskaler.<br><code>-1</code> beteken dat dit nie die grootte van die beeld voor \'n skalingpoging nagaan nie. <code>0</code> beteken dat die waarde outomaties bepaal sal word.',
	'MaxThumbWidth'				=> 'Maksimum kleinskaleweergawewydte in pixels:',
	'MaxThumbWidthInfo'			=> '\'n Gegenereerde kleinskaleweergawe sal nie die wydte wat hier gestel is oorskry nie.',
	'MinThumbFilesize'			=> 'Minimum kleinskaleweergawe-lêergrootte:',
	'MinThumbFilesizeInfo'		=> 'Skep nie \'n kleinskaleweergawe vir beelde kleiner as hierdie nie.',
	'MaxImageWidth'				=> 'Beeldgroottegrens op bladsye:',
	'MaxImageWidthInfo'			=> 'Die maksimum wydte wat \'n beeld op bladsye kan hê; anders word \'nkleinskaleweergawe geskep.',

	// Deleted module
	'DeletedObjectsInfo'		=> "Lys van verwyderde bladsye, hersienings en lêers.\n									Verwyder of herstel die bladsye, hersienings of lêers uit die databasis deur op die skakel <em>Verwyder</em>\n									or <em>Herstel</em> in die ooreenstemmende ry te klik. (Wees versigtig, daar word geen skrapbevestiging gevra nie!)",

	// Filter module
	'FilterSettingsInfo'		=> 'Woorde wat outomaties op u wiki gesensor word.',
	'FilterSettingsUpdated'		=> 'Spamfilterinstellings opgedateer',

	'WordCensoringSection'		=> 'Woordsensoring',
	'SPAMFilter'				=> 'Spamfilter:',
	'SPAMFilterInfo'			=> 'Spamfilter aanskakel',
	'WordList'					=> 'Woordlys:',
	'WordListInfo'				=> 'Woord of frase <code>fragment</code> om op die swartlys te plaas (een per ry)',

	// Log module
	'LogFilterTip'				=> 'Filter gebeurtenisse volgens kriteria:',
	'LogAdvancedFilter'			=> 'Gevorderde filter',
	'LogLevel'					=> 'Vlak',
	'LogLevelFilters'	=> [
		'1'		=> 'niet minder as',
		'2'		=> 'niet hoër as',
		'3'		=> 'gelijk',
	],
	'LogDate'					=> 'Datum',
	'LogEvent'					=> 'Gebeurtenis',
	'LogUsername'				=> 'Gebruikersnaam',
	'LogLevels'	=> [
		'1'		=> 'kritiek',
		'2'		=> 'hoogste',
		'3'		=> 'hoog',
		'4'		=> 'gemiddeld',
		'5'		=> 'laag',
		'6'		=> 'laagste',
		'7'		=> 'ontfouting',
	],

	'LogCollapse'        => 'vou',
	'LogExpand'          => 'uitvou',
	'LogType'              => 'Tipe',
	'LogSearch'            => 'Soek',
	'LogSearchPlaceholder' => 'soek boodskappe...',
	'LogUserId'            => 'Gebruikers-ID',
	'LogExactMatch'        => 'presiese passing',
	'LogFrom'              => 'Van',
	'LogTo'                => 'Na',
	'LogSupportKey'        => 'Ondersteuningssleutel',
	'LogContext'           => 'Kontekst',
	'LogTarget'            => 'Teiken',
	'LogUserAgent'         => 'Gebruikersagent',
	'LogReferer'           => 'Referer',
	'LogTotal'             => 'Totaal',
	'LogFilteredBy'        => 'Gefilter deur',
	'LogClearFilter'       => 'Vee filter uit',
	'LogActions'           => 'Aksies',
	'LogDelete'            => 'Skrap',
	'LogDeleteConfirm'     => 'Skrap hierdie logboeking?',
	'LogDeleteSelected'    => 'Skrap gekose',
	'LogBulkAction'        => '— massaaksie —',
	'LogApply'             => 'Pas toe',
	'LogExportCSV'         => 'Voer CSV uit',
	'LogExportJSON'        => 'Voer JSON uit',
	'LogPurged'            => 'Logtabel afgesny.',
	'LogPurgedFiltered'     => '%1 logboekings deur filter geskrap.',
	'LogDeleted'           => 'Logboeking geskrap.',
	'LogDeletedBulk'        => '%1 logboekings geskrap.',
	'LogPurgeSection'      => 'Destruktiewe bewerkings',
	'LogPurgeWarning'      => 'Daar is %1 boekings wat met die huidige weergawe ooreenstem. Gebruik versigtig.',
	'LogPurgeConfirm'      => 'Ek verstaan dat hierdie logboekings permanent geskrap sal word',
	'LogPurgeFiltered'     => 'Skap ooreenstemmende filter uit',
	'LogPurgeFilteredConfirm' => 'Skrap alle boekings wat met die huidige filter ooreenstem? Dit kan nie ongedaan gemaak word nie.',
	'LogPurgeAll'          => 'Skap die VOLLEDIGE log uit',
	'LogPurgeAllConfirm'   => 'Skrap ELKE logboeking in die databasis? Dit kan nie ongedaan gemaak word nie.',
	'LogFindRelated'       => 'Vind verwante boekings',
	'LogNoMatch'           => 'Geen logboekings stem met die huidige filter ooreen nie.',

	'LogMarkAll'                => 'Merk alle rye op hierdie bladsy',
	'LogMarkNone'               => 'Onmerk alle rye',
	'LogSelectRow'              => 'Kies ry',

	// Massemail module
	'MassemailInfo'				=> 'Hier kan u \'n boodskap aan óf (1) al u gebruikers óf (2) alle gebruikers van \'n spesifieke groep wat massae-pos ontvang het, stuur. \'n E-pos word na die verstrekte bestuurs-e-posadres gestuur, met \'n blinde afskrift (BCC) aan alle ontvangers. Die standaardinstelling is om \'n maksimum van 20 ontvangers in so \'n e-pos in te sluit. As daar meer as 20 ontvangers is, sal verdere e-posse gestuur word. As u \'n groot groep mense e-pos, wees asseblief geduldig na die indiening en stop nie die bladsy halfpad nie. Dit is normaal dat \'n massa-e-pos baie tyd neem. U sal in kennis gestel word wanneer die skrip voltooi is.',
	'LogMassemail'				=> 'Massae-posstuur %1 aan groep / gebruiker ',
	'MassemailSend'				=> 'Massae-pos stuur',

	'NoEmailMessage'			=> 'U moet \'n boodskap invoer.',
	'NoEmailSubject'			=> 'U moet \'n onderwerp vir u boodskap spesificeer.',
	'NoEmailRecipient'			=> 'U moet minstens een gebruiker of gebruikersgroep spesificeer.',

	'MassemailSection'			=> 'Massae-pos',
	'MessageSubject'			=> 'Onderwerp:',
	'MessageSubjectInfo'		=> '',
	'YourMessage'				=> 'U boodskap:',
	'YourMessageInfo'			=> 'Let op dat u slegs gewone teks mag invoer. Alle opmaak sal voor sending verwyder word.',

	'NoUser'					=> 'Geen gebruiker',
	'NoUserGroup'				=> 'Geen gebruikersgroep',

	'SendToGroup'				=> 'Stuur aan groep:',
	'SendToUser'				=> 'Stuur aan gebruiker:',
	'SendToUserInfo'			=> 'Slegs gebruikers wat admins toestemming gee om hulle inligting per e-pos te stuur, sal massa-e-posse ontvang. Hierdie opsie is in hul gebruikersinstellings beskikbaar onder Kennisgewings.',

	// System message module
	'SystemMessageInfo'			=> '',
	'SysMsgUpdated'				=> 'Stelselboodskap opgedateer',

	'SysMsgSection'				=> 'Stelselboodskap',
	'SysMsg'					=> 'Stelselboodskap:',
	'SysMsgInfo'				=> 'U teks hier',

	'SysMsgType'				=> 'Tipe:',
	'SysMsgTypeInfo'			=> 'Boodskaptipe (CSS).',
	'SysMsgAudience'			=> 'Gehoor:',
	'SysMsgAudienceInfo'		=> 'Gehoor aan wie die stelselboodskap gewys word.',
	'EnableSysMsg'				=> 'Aanskakel stelselboodskap:',
	'EnableSysMsgInfo'			=> 'Wys die stelselboodskap.',

	// User approval module
	'ApproveNotExists'			=> 'Kies asseblief minstens een gebruiker met die Stel-knoppie.',

	'LogUserApproved'			=> 'Gebruiker ##%1## goedgekeur',
	'LogUserBlocked'			=> 'Gebruiker ##%1## geblokkeer',
	'LogUserDeleted'			=> 'Gebruiker ##%1## uit die databasis verwyder',
	'LogUserCreated'			=> 'Nuwe gebruiker ##%1## geskep',
	'LogUserUpdated'			=> 'Gebruiker ##%1## opgedateer',
	'LogUserPasswordReset'		=> 'Wagwoord vir gebruiker ##%1## suksesvol herstel',

	'UserApproveInfo'			=> 'Goedgekeur nuwe gebruikers voordat hulle by die webwerf kan aanmeld.',
	'Approve'					=> 'Keur goed',
	'Deny'						=> 'Weier',
	'Pending'					=> 'Hangende',
	'Approved'					=> 'Goedgekeur',
	'Denied'					=> 'Geweier',

	// DB Backup module
	'BackupStructure'			=> 'Struktuur',
	'BackupData'				=> 'Data',
	'BackupFolder'				=> 'Vouer',
	'BackupTable'				=> 'Tabel',
	'BackupCluster'				=> 'Bondel:',
	'BackupFiles'				=> 'Lêers',
	'BackupNote'				=> 'Let wel:',
	'BackupSettings'			=> 'Spesifiseer die gewenste rugsteunskema.<br>Die wortelbondel beïnvloed nie die globale lêer-rugsteun of cache-lêer-rugsteun nie (indien gekies, word hulle altyd ten volle bewaar).<br><br><strong>Let op</strong>: Om verlies van inligting uit die databasis te vermy wanneer die wortelbondel gespesifiseer word, sal die tabelle uit hierdie rugsteun nie herstruktureer word nie, net soos wanneer slegs tabelstruktuur sonder die data rugsteun gemaak word. Om die tabelle volledig na die rugsteunformaat om te skakel, moet u die <em>volledige databasis-rugsteun (struktuur en data) sonder om die bondel te spesificeer</em> maak.',
	'BackupCompleted'			=> 'Rugsteun en argivering voltooi.<br>Die rugsteunpakket se lêers is in die subgids %1 gestoor.<br>Gebruik FTP om dit af te laai (behou die gidstruktuur en lêernames tydens die kopieer).<br> Gaan na <a href="%2">Herstel databasis</a> om \'n rugsteunkopie te herstel of \'n pakket te verwyder.',
	'LogSavedBackup'			=> 'Databasis-rugsteun ##%1## gestoor',
	'Backup'					=> 'Rugsteun',
	'CantReadFile'				=> 'Kan lêer %1 nie lees nie.',

	// DB Restore module
	'RestoreInfo'				=> 'U kan enige van die rugsteunpakette wat gevind word herstel, of hulle van die bediener verwyder.',
	'ConfirmDbRestore'			=> 'Wil u rugsteun %1 herstel?',
	'ConfirmDbRestoreInfo'		=> 'Wag asseblief, dit kan \'n bietjie tyd neem.',
	'RestoreWrongVersion'		=> 'Verkeerde WackoWiki-weergawe!',
	'DirectoryNotExecutable'	=> 'Die %1-gids is nie uitvoerbaar nie.',
	'BackupDelete'				=> 'Is u seker dat u rugsteun %1 wil verwyder?',
	'BackupDeleteInfo'			=> '',
	'RestoreOptions'			=> 'Bykomende herstelopsies:',
	'RestoreOptionsInfo'		=> '* Voordat die <strong>bondelrugsteun</strong> herstel word, word die teikentabelle nie geskrap nie (om verlies van inligting uit bondels wat nie gerugsteun is nie te voorkom). Duplikaatrekords sal dus gedurende die herstelproses voorkom. In die normale modus sal almal deur die rekords uit die rugsteun vervang word (met SQL <code>REPLACE</code>), maar as hierdie kryskassie gemerk is, word alle duplikate oorgeslaan (die huidige waardes van rekords word behou), en slegs rekords met nuwe sleutels word by die tabel gevoeg (SQL <code>INSERT IGNORE</code>).<br><strong>Let op</strong>: Wanneer \'n volledige rugsteun van die webwerf herstel word, het hierdie opsie geen waarde nie.<br><br>** As die rugsteun die gebruikerslêers bevat (globaal en per bladsy, cache-lêers, ens.), vervang hulle in die normale modus die bestaande lêers met dieselfde name en word hulle tydens herstel in dieselfde gids geplaas. Hierdie opsie laat u die huidige afskrifts van die lêers behou en slegs nuwe lêers (wat op die bediener ontbreek) uit \'n rugsteun herstel.',
	'IgnoreDuplicatedKeysNr'	=> 'Ignoreer duplikaattabelsleutels (nie vervang nie)',
	'IgnoreSameFiles'			=> 'Ignoreer dieselfde lêers (nie oorskryf nie)',
	'NoBackupsAvailable'		=> 'Geen rugsteune beskikbaar nie.',
	'BackupEntireSite'			=> 'Hele webwerf',
	'BackupRestored'			=> 'Die rugsteun is herstel, \'n opsommingsverslag word hieronder aangeheg. Klik hier om hierdie rugsteunpakket te skrap',
	'BackupRemoved'				=> 'Die gekose rugsteun is suksesvol verwyder.',
	'LogRemovedBackup'			=> 'Databasis-rugsteun ##%1## verwyder',

	'DbEngineInvalid'			=> 'Ongeldige databasisenjin, verwag %1',
	'RestoreStarted'			=> 'Herstel begin',
	'RestoreParameters'			=> 'Gebruik parameters',
	'IgnoreDuplicatedKeys'		=> 'Ignoreer duplikate sleutels',
	'IgnoreDuplicatedFiles'		=> 'Ignoreer duplikate lêers',
	'SavedCluster'				=> 'Bondel gestoor',
	'DataProtection'			=> 'Databeskerming - %1 weggelaat',
	'AssumeDropTable'			=> 'Neem %1 aan',
	'RestoreSQLiteDatabase'		=> 'Herstel die SQLite-databasis',
	'SQLiteDatabaseRestored'	=> 'Databasis suksesvol herstel vanaf:',
	'RestoreTableStructure'		=> 'Herstel die struktuur van die tabel',
	'RunSqlQueries'				=> 'Voer SQL-instruksies uit:',
	'CompletedSqlQueries'		=> 'Voltooi. Instruksies verwerk:',
	'NoTableStructure'			=> 'Die struktuur van die tabelle is nie gestoor nie - oorgeslaan',
	'RestoreRecords'			=> 'Herstel die inhoud van tabelle',
	'ProcessTablesDump'			=> 'Laai net tabelle-afdrukke af en verwerk hulle',
	'Instruction'				=> 'Instruksie',
	'RestoredRecords'			=> 'rekords:',
	'RecordsRestoreDone'		=> 'Voltooi. Totale boekings:',
	'SkippedRecords'			=> 'Data nie gestoor nie - oorgeslaan',
	'RestoringFiles'			=> 'Herstel lêers',
	'DecompressAndStore'		=> 'Dekomprimeer en berg die inhoud van gidse',
	'HomonymicFiles'			=> 'homonieme lêers',
	'RestoreSkip'				=> 'oorgeslaan',
	'RestoreReplace'			=> 'vervang',
	'RestoreFile'				=> 'Lêer:',
	'RestoredFiles'				=> 'herstel:',
	'SkippedFiles'				=> 'oorgeslaan:',
	'FileRestoreDone'			=> 'Voltooi. Totale lêers:',
	'FilesAll'					=> 'alle:',
	'SkipFiles'					=> 'Lêers is nie gestoor nie - oorgeslaan',
	'RestoreDone'				=> 'HERSTEL VOLTOOI',

	'BackupCreationDate'		=> 'Skeppingsdatum',
	'BackupPackageContents'		=> 'Die inhoud van die pakket',
	'BackupRestore'				=> 'Herstel',
	'BackupRemove'				=> 'Verwyder',
	'RestoreYes'				=> 'Ja',
	'RestoreNo'					=> 'Nee',
	'LogDbRestored'				=> 'Rugsteun ##%1## van die databasis herstel.',

	'BackupArchived'			=> 'Rugsteun %1 geargiveer.',
	'BackupArchiveExists'		=> 'Rugsteunargief %1 bestaan reeds.',
	'LogBackupArchived'			=> 'Rugsteun ##%1## geargiveer.',

	// User module
	'UsersInfo'					=> 'Hier kan u u gebruikers se inligting en sekere spesifieke opsies verander.',

	'UsersAdded'				=> 'Gebruiker bygevoeg',
	'UsersDeleteInfo'			=> 'Skrap gebruiker:',
	'EditButton'				=> 'Wysig',
	'UsersAddNew'				=> 'Voeg nuwe gebruiker by',
	'UsersDelete'				=> 'Is u seker dat u gebruiker %1 wil verwyder?',
	'UsersDeleted'				=> 'Die gebruiker %1 is uit die databasis geskrap.',
	'UsersRename'				=> 'Hernoem die gebruiker %1 na',
	'UsersRenameInfo'			=> '* Let op: Hierdie verandering beïnvloed alle bladsye wat aan daardie gebruiker toegewys is.',
	'UsersUpdated'				=> 'Gebruiker suksesvol opgedateer.',

	'UserIP'					=> 'IP',
	'UserSignuptime'			=> 'Registrasietyd',
	'UserActions'				=> 'Aksies',
	'NoMatchingUser'			=> 'Geen gebruikers voldoen aan die criteria nie',

	'UserAccountNotify'			=> 'Kennisgee gebruiker',
	'UserNotifySignup'			=> 'informeer die gebruiker oor die nuwe rekening',
	'UserVerifyEmail'			=> 'stel e-posbevestigingstoken en voeg skakel vir e-posverifikasie by',
	'UserReVerifyEmail'			=> 'Stuur e-posbevestigingstoken weer',

	// Groups module
	'GroupsInfo'				=> 'Vanaf hierdie paneel kan u al u gebruikersgroepe bestuur. U kan bestaande groepe skrap, skep en wysig. Boonop kan u groepsleiers kies, die status van \'n groep as oop/versteek/gesluit omskakel en die groepnaam en beskrywing stel.',

	'LogMembersUpdated'			=> 'Lede van gebruikersgroep opgedateer',
	'LogMemberAdded'			=> 'Lid ##%1## aan groep ##%2## bygevoeg',
	'LogMemberRemoved'			=> 'Lid ##%1## uit groep ##%2## verwyder',
	'LogGroupCreated'			=> 'Nuwe groep ##%1## geskep',
	'LogGroupRenamed'			=> 'Groep ##%1## hernoem na ##%2##',
	'LogGroupRemoved'			=> 'Groep ##%1## verwyder',

	'GroupsMembersFor'			=> 'Lede vir groep',
	'GroupsDescription'			=> 'Beskrywing',
	'GroupsModerator'			=> 'Moderator',
	'GroupsOpen'				=> 'Oop',
	'GroupsActive'				=> 'Aktief',
	'GroupsTip'					=> 'Klik om die groep te redigeer',
	'GroupsUpdated'				=> 'Groepe opgedateer',
	'GroupsAlreadyExists'		=> 'Hierdie groep bestaan reeds.',
	'GroupsAdded'				=> 'Groep is suksesvol bygevoeg.',
	'GroupsRenamed'				=> 'Groep is suksesvol herbenoem.',
	'GroupsDeleted'				=> 'Die groep %1 en alle gepaardgaande bladsye is uit die databasis verwyder.',
	'GroupsAdd'					=> 'Voeg \'n nuwe groep by',
	'GroupsRename'				=> 'Hernoem die groep %1 na',
	'GroupsRenameInfo'			=> '* Let op: Hierdie verandering beïnvloed alle bladsye wat aan daardie groep toegewys is.',
	'GroupsDelete'				=> 'Is u seker dat u groep %1 wil verwyder?',
	'GroupsDeleteInfo'			=> '* Let op: Hierdie verandering beïnvloed alle lede wat aan daardie groep toegewys is.',
	'GroupsIsSystem'			=> 'Die groep %1 behoort aan die stelsel en kan nie verwyder word nie.',
	'GroupsStoreButton'			=> 'Bewaar groepe',
	'GroupsEditInfo'			=> 'Kies die radioknoppie om die lys van groepe te redigeer.',

	'GroupAddMember'			=> 'Voeg lid by',
	'GroupRemoveMember'			=> 'Verwyder lid',
	'GroupAddNew'				=> 'Voeg groep by',
	'GroupEdit'					=> 'Redigeer groep',
	'GroupDelete'				=> 'Verwyder groep',

	'MembersAddNew'				=> 'Voeg nuwe lid by',
	'MembersAdded'				=> 'Nieuwe lid is suksesvol by die groep gevoeg.',
	'MembersRemove'				=> 'Is u seker dat u lid %1 wil verwyder?',
	'MembersRemoved'			=> 'Die lid is uit die groep verwyder.',

	// Statistics module
	'DbStatSection'				=> 'Databasisstatistieke',
	'DbTable'					=> 'Tabel',
	'DbRecords'					=> 'Rekords',
	'DbSize'					=> 'Grootte',
	'DbIndex'					=> 'Indeks',
	'DbTotal'					=> 'Totaal',

	'FileStatSection'			=> 'Lêerstelselstatistieke',
	'FileFolder'				=> 'Vouers',
	'FileFiles'					=> 'Lêers',
	'FileSize'					=> 'Grootte',
	'FileTotal'					=> 'Totaal',

	// Sysinfo module
	'SysInfo'					=> 'Versie-inligting:',
	'SysParameter'				=> 'Parameter',
	'SysValues'					=> 'Waardes',

	'WackoVersion'				=> 'WackoWiki',
	'LastWackoUpdate'			=> 'Laaste opdatering',
	'ServerOS'					=> 'OS',
	'ServerName'				=> 'Servernaam',
	'WebServer'					=> 'Webbediener',
	'HttpProtocol'				=> 'HTTP-protokol',
	'DbVersion'					=> 'Databasis',
	'SqlModesGlobal'			=> 'Globale SQL-modusse',
	'SqlModesSession'			=> 'SQL-modusse van sessie',
	'IcuVersion'				=> 'ICU',
	'PhpVersion'				=> 'PHP',
	'MemoryLimit'				=> 'Geheue',
	'UploadFilesizeMax'			=> 'Maks. oplaaigrootte',
	'PostMaxSize'				=> 'Maks. posgrootte',
	'MaxExecutionTime'			=> 'Maks. uitvoertyd',
	'SessionPath'				=> 'Sessiepad',
	'PhpDefaultCharset'			=> 'PHP-standaardkarakterset',
	'GZipCompression'			=> 'GZip-komprimering',
	'PhpExtensions'				=> 'PHP-uitbreidings',
	'ApacheModules'				=> 'Apache-modules',

	// DB repair module
	'DbRepairSection'			=> 'Herstel databasis',
	'DbRepair'					=> 'Herstel databasis',
	'DbRepairInfo'				=> 'Hierdie skrip kan outomaties na sekere algemene databasisprobleme soek en hulle herstel. Herstel kan \'n geruime tyd duur, so wees asseblief geduldig.',

	'DbOptimizeRepairSection'	=> 'Herstel en optimaliseer databasis',
	'DbOptimizeRepair'			=> 'Herstel en optimaliseer databasis',
	'DbOptimizeRepairInfo'		=> 'Hierdie skrip kan ook probeer om die databasis te optimaliseer. Dit verbeter prestasie in sommige situasies. Herstel en optimalisering van die databasis kan \'n lang tyd duur en die databasis sal gesluit wees tydens optimalisering.',

	'TableOk'					=> 'Die %1-tabel is reg.',
	'TableNotOk'				=> 'Die %1-tabel is nie reg nie. Dit meld die volgende fout: %2. Hierdie skrip sal probeer om hierdie tabel te herstel&hellip;',
	'TableRepaired'				=> 'Die %1-tabel is suksesvol herstel.',
	'TableRepairFailed'			=> 'Kon nie die %1-tabel herstel nie. <br>Fout: %2',
	'TableAlreadyOptimized'		=> 'Die %1-tabel is reeds geoptimaliseer.',
	'TableOptimized'			=> 'Die %1-tabel is suksesvol geoptimaliseer.',
	'TableOptimizeFailed'		=> 'Kon nie die %1-tabel optimaliseer nie. <br>Fout: %2',
	'TableNotRepaired'			=> 'Sommige databasisprobleme kon nie herstel word nie.',
	'RepairsComplete'			=> 'Herstellings voltooi',

	// Inconsistencies module
	'InconsistenciesInfo'		=> 'Wys en herstel teenstrydighede, skrap of wys verweesde rekords aan \'n nuwe gebruiker / waarde toe.',
	'Inconsistencies'			=> 'Teenstrydighede',
	'CheckDatabase'				=> 'Databasis',
	'CheckDatabaseInfo'			=> 'Kontroleer die databasis vir teenstrydige rekords.',
	'CheckFiles'				=> 'Lêers',
	'CheckFilesInfo'			=> 'Kontroleer vir verlate lêers, lêers waarin geen verwysing in die lêertabel oorbly nie.',
	'Records'					=> 'Rekords',
	'InconsistenciesNone'		=> 'Geen data-teenstrydighede gevind nie.',
	'InconsistenciesDone'		=> 'Data-teenstrydighede opgelos.',
	'InconsistenciesRemoved'	=> 'Teenstrydighede verwyder',
	'Check'						=> 'Kontroleer',
	'Solve'						=> 'Los op',

	// Bad Behaviour module
	'BbInfo'					=> 'Detecteer en blokkeer ongewenste webtoegange en weiger outomatiese spambots toegang.<br>Vir meer inligting, besoek asseblief die %1-homeblad.',
	'BbEnable'					=> 'Aktiveer Bad Behaviour:',
	'BbEnableInfo'				=> 'Alle ander instellings kan in die config-gids %1 verander word.',
	'BbStats'					=> 'Bad Behaviour het %1 toegangspogings in die laaste 7 dae geblokkeer.',

	'BbSummary'					=> 'Opsomming',
	'BbLog'						=> 'Logboek',
	'BbSettings'				=> 'Instellings',
	'BbWhitelist'				=> 'Witlys',

	// --> Log
	'BbHits'					=> 'Treffers',
	'BbRecordsFiltered'			=> 'Wys %1 van %2 rekords gefilter deur',
	'BbStatus'					=> 'Status',
	'BbBlocked'					=> 'Geblokkeer',
	'BbPermitted'				=> 'Toegestaan',
	'BbIp'						=> 'IP',
	'BbGetPost'					=> 'GET/POST',
	'BbUri'						=> 'URI',
	'BbRecordsAll'				=> 'Wys al %1 rekords',
	'BbShow'					=> 'Wys',
	'BbIpDateStatus'			=> 'IP/Datum/Status',
	'BbHeaders'					=> 'Kopstukke',
	'BbEntity'					=> 'Entiteit',

	'BbSearchPlaceholder'        => 'Soek UA, URI, IP, gasheer, support_key, status…',
	'BbFilterAnyCategory'        => 'Enige kategorie',
	'BbFilterAnyMethod'          => 'Enige metode',
	'BbFilterAnyStatus'          => 'Enige status',
	'BbFilterBlockedOnly'        => 'Slegs geblokkeerde',
	'BbFilterPermittedOnly'      => 'Slegs toegestane',
	'BbFilterApply'              => 'Pas toe',
	'BbFilterClear'              => 'Vee filters uit',
	'BbChipSearch'               => 'Soek',
	'BbChipCategory'             => 'Kategorie',
	'BbChipMethod'               => 'Metode',
	'BbChipStatus'               => 'Status',
	'BbChipRemove'               => 'Verwyder hierdie filter',
	'BbFilterByCategory'         => 'Filter volgens hierdie kategorie',
	'BbSearchBySupportKey'       => 'Soek na hierdie steunsleutel',

	// === Check flag (operator-marked records, exempt from autodelete) ===
	'BbFilterAnyCheck'         => 'Enige kontroleerstatus',
	'BbFilterCheckedOnly'      => 'Slegs nagekeken',
	'BbFilterUncheckedOnly'    => 'Slegs ongekeken',
	'BbChipCheck'              => 'Kontroleerstatus',
	'BbChecked'                => 'nagekeken',
	'BbUnchecked'              => 'ongekeken',
	'BbActionCheck'            => 'keken',
	'BbActionUncheck'          => 'kanselleer',
	'BbRowChecked'             => 'Logboekitem is as nagekeken gemerk',
	'BbRowUnchecked'           => 'Logboekitem is ongemerk',
	'BbRowCheckedHint'         => 'Hierdie rekord is nagekeken — vrygestel van outomatiese skoonmaak',
	'BbRowUncheckedHint'       => 'Merk hierdie rekord om dit oor outomatiese skoonmaak te behou',
	'BbBulkCheckSelected'      => 'Merk as nagekeken',
	'BbBulkUncheckSelected'    => 'Merk as ongekeken',
	'BbBulkChecked'            => '%1 items is as nagekeken gemerk',
	'BbBulkUnchecked'          => '%1 items is ongemerk',

	// --> Whitelist
	'BbOptionsSaved'			=> 'Opsies gestoor.',
	'BbWhitelistHint'			=> 'Onoorwigte witlysketting SAL u blootstel aan spam, of veroorsaak dat Bad Behaviour heeltemal ophou om te funksioneer! MOEN NIE WITLYS STEL nie tensy u 100% SEKER is dat u dit moet doen nie.',
	'BbIpAddress'				=> 'IP-adres',
	'BbIpAddressInfo'			=> 'IP-adresse of CIDR-formaat-adressereekse wat op die witlys geplaas moet word (een per lyn)',
	'BbUrl'						=> 'URL',
	'BbUrlInfo'					=> 'URL-fragmente wat met die / na u webwerfgasheernaam begin (een per lyn)',
	'BbUserAgent'				=> 'User-Agent',
	'BbUserAgentInfo'			=> 'User-Agent-strings wat op die witlys geplaas moet word (een per lyn)',

	// --> Settings
	'BbSettingsUpdated'			=> 'Bad Behaviour-instellings opgedateer',
	'BbLogRequest'				=> 'Log die HTTP-versoek',
	'BbLogVerbose'				=> 'Uitvoerig',
	'BbLogNormal'				=> 'Normaal (aanbeveel)',
	'BbLogOff'					=> 'Nie log nie (nie aanbeveel nie)',
	'BbSecurity'				=> 'Sekuriteit',
	'BbStrict'					=> 'Streng kontrole',
	'BbStrictInfo'				=> 'blokkeer meer spam maar kan sommige mense blokkeer',
	'BbOffsiteForms'			=> 'Laat vorm-plasing vanaf ander webwerwe toe',
	'BbOffsiteFormsInfo'		=> 'vereis vir OpenID; verhoog die spam wat ontvang word',
	'BbHttpbl'					=> 'http:BL',
	'BbHttpblInfo'				=> 'Om Bad Behaviour se http:BL-funksies te gebruik, moet u \'n %1 hê.',
	'BbHttpblKey'				=> 'http:BL-toegangsleutel',
	'BbHttpblThreat'			=> 'Minimum dreigingsvlak (25 word aanbeveel)',
	'BbHttpblMaxage'			=> 'Maksimum ouderdom van data (30 word aanbeveel)',
	'BbReverseProxy'			=> 'Omgekeerde proxy/lasdelaar',
	'BbReverseProxyInfo'		=> 'As u Bad Behaviour agter \'n omgekeerde proxy, lasdelaar, HTTP-versneller, inhoudcache of soortgelyke tegnologie gebruik, aktiveer dan die Omgekeerde Proxy-opsie.<br>As u \'n ketting van twee of meer omgekeerde proxies tussen u bediener en die openbare Internet het, moet u <em>alle</em> die IP-adressereekse (in CIDR-formaat) van al u proxyservers, lasdelaars, ens. spesificeer. Anders kan Bad Behaviour dalk nie die kliënt se werklike IP-adres bepaal nie.<br>Daarby moet u omgekeerde proxyservers die IP-adres van die Internet-kliënt van wie hulle die versoek ontvang het, in \'n HTTP-kopstuk stel. As u geen kopstuk spesificeer nie, sal %1 gebruik word. Die meeste proxyservers ondersteun reeds X-Forwarded-For en u hoef dan net te verseker dat dit op u proxyservers geaktiveer is. Ander algemene kopstukname sluit %2 en %3 in.',
	'BbReverseProxyEnable'		=> 'Aktiveer omgekeerde proxy',
	'BbReverseProxyHeader'		=> 'Kopstuk met die IP-adres van Internet-kliënte',
	'BbReverseProxyAddresses'	=> 'IP-adresse of CIDR-formaat-adressereekse vir u proxyservers (een per lyn)',

	'BbBehavioral'           => 'Gedragsanalise',
	'BbEnableBehavioral'     => 'Aktiveer gedragsanalise (afwykings in tempo, wisselende UA/IP)',
	'BbEnableBehavioralInfo' => 'Spoor versoekpatrone per sessie op. Dit is veilig om aan te laat.',
	'BbEnableFingerprinting' => 'Aktiveer TLS/HTTP/2-vingerafdrukking (JA3, H2, volgorde van kopstukke)',
	'BbEnableFingerprintingInfo' => 'Blokkeer slegs bekende slegte vingerafdrukke. Vereis enable_fingerprinting=true. Kan vals positiewe op ou browsers/proxies veroorsaak.',
	'BbInspectJson'          => 'Inspekteer JSON-versoekliggame vir aanvalle',
	'BbInspectJsonInfo'      => 'WAARSKUWING: Breek AJAX/JSON-API\'s (wikimarkup, kodeuitsnitte veroorsaak vals positiewe). Hou AF.',
	'BbInspectMultipart'     => 'Inspekteer multipart/form-data-liggame vir aanvalle',
	'BbInspectMultipartInfo' => 'WAARSKUWING: Breek lêeroplaaie. Hou AF.',

	'BbEnableClientHints'      => 'Aktiveer kliëntwenke-validering',
	'BbEnableClientHintsInfo'  => 'Valideer Sec-CH-UA-kopstukke teen User-Agent om vervalste bladersers op te spoor (Chrome 89+).',
	'BbEnableAgentic'          => 'Aktiveer agentiese gedragsopsporing',
	'BbEnableAgenticInfo'      => 'Spoor AI-agentpatrone op: denk-dan-haal, nie-lineêre navigasie, presisieteiken.',
	'BbStrictSearchEngines'    => 'Streng soek-enjines',
	'BbStrictSearchEnginesInfo' => 'Pas strenger kontroles toe op onverifieerde soek-enjin-bots (Googlebot, Bingbot, …) voordat hulle deurgaat.',
	'BbEnableDynamicIp'        => 'Aktiveer ophaal van dinamiese IP-reekse',
	'BbEnableDynamicIpInfo'    => 'Haal amptelike IP-reekse op vanaf Google, Bing, OpenAI, Anthropic, Apple, ens. (24h in die geheue, 7 dae as verouderde terugval).',

	'BbAiCrawlers'           => 'AI-kruiperbeheer',
	'BbBlockUnverifiedAi'    => 'Blokkeer onverifieerde AI-kruipers',
	'BbBlockUnverifiedAiInfo' => 'Blokkeer AI-kruipers wat DNS/IP-verifikasie misluk (vervalste bots).',
	'BbStrictAi'             => 'Streng AI-modus (blokkeer selfs geverifieerde AI wat nie toegelaat is nie)',
	'BbStrictAiInfo'         => 'Blokkeer ALLE AI-kruipers wat nie op die toestatingslys is nie, selfs as hulle geverifieer is.',
	'BbAllowedAiCrawlers'    => 'Toegelate AI-kruiper-tokens (een per lyn)',
	'BbAllowedAiCrawlersInfo' => 'Tokens: GPTBot, ClaudeBot, Google-Extended, PerplexityBot, Meta-ExternalAgent, Applebot-Extended, CCBot, ia_archiver',

	'BbDnsbl'                => 'DNSBL / http:BL',
	'BbDnsblEnabled'         => 'Aktiveer DNSBL-kontroles',
	'BbDnsblLists'           => 'DNSBL-lyste (een per lyn)',
	'BbDnsblListsInfo'       => 'Standaard: zen.spamhaus.org, bl.spamcop.net',

	'BbRateLimits'           => 'Tempo-beperking',
	'BbRateLimitEnabled'     => 'Aktiveer tempo-beperking',
	'BbRateGlobalRequests'   => 'Globale versoeke per venster',
	'BbRateGlobalWindow'     => 'Globale venster (sekondes)',
	'BbRatePerMinuteRequests'=> 'Versoeke per minuut',
	'BbRatePerMinuteWindow'  => 'Per-minuut-venster (sekondes)',
	'BbRatePostRequests'     => 'POST-versoeke per venster',
	'BbRatePostWindow'       => 'POST-venster (sekondes)',
	'BbRateLoginRequests'    => 'Aanmeldversoeke per venster',
	'BbRateLoginWindow'      => 'Aanmeldvenster (sekondes)',

	'BbChallenge'            => 'Uitdagingsisteem',
	'BbChallengeEnabled'     => 'Aktiveer uitdagings',
	'BbChallengeProvider'    => 'Uitdagingverskaffer',
	'BbChallengeSiteKey'     => 'Sleutel van die webwerf',
	'BbChallengeSecretKey'   => 'Geheime sleutel',
	'BbRecaptchaMinScore'    => 'reCAPTCHA v3 minimumtelling',

	'BbPerformance'          => 'Prestasie',
	'BbSkipExtensions'       => 'Oorspring uitbreidings (een per lyn)',
	'BbSkipPaths'            => 'Oorspring padvoorvoegsels (een per lyn)',

	'BbGeoip'                => 'GeoIP / ASN-blokkering',
	'BbGeoipEnabled'         => 'Aktiveer GeoIP-opsoeke',
	'BbGeoipDbPath'          => 'MaxMind DB-pad',
	'BbBlockedCountries'     => 'Geblokkeerde lande (ISO-kodes, een per lyn)',
	'BbBlockedAsns'          => 'Geblokkeerde ASNs (een per lyn)',

	'BbBlockPage'                  => 'Blokkeerbladsy',
	'BbShowDetailedBlockPage'      => 'Wys gedetailleerde blokkeerbladsy',
	'BbShowDetailedBlockPageInfo'  => 'Wys die rede, versoek-URI en tegniese steunsleutel op die blokkeerbladsy. Aanbeveel vir produksie.',
	'BbShowContactInfo'            => 'Wys kontakinligting op die blokkeerbladsy',
	'BbShowContactInfoInfo'        => 'Wys die admin se e-pos op die blokkeerbladsy (neem slegs effek wanneer die gedetailleerde blokkeerbladsy geaktiveer is).',
	'BbSettingsSaveFailed'         => 'Kon nie die Bad Behaviour-instellings stoor nie',

	// === Basic section ===
	'BbBasicSection'      => 'Basiese instellings',
	'BbAdvancedSection'   => 'Gevorderde instellings',
	'BbAdvancedHint'      => 'Die meeste operateurs sal nie hierdie hoef te verander nie.',

	// === Basic knobs ===
	'BbPreset'            => 'Bot-voorkeur',
	'BbPresetInfo'        => 'Watter bots om erken. "minimal" (standaard) is vinnigste; "full" is deeglikste.',
	'BbStrictness'        => 'Blokkeerhouding',
	'BbStrictnessInfo'    => 'Slegs monitor log net maar blokkeer niks nie; normaal blokkeer geverifieerde aanvallers; streng blokkeer aggressief.',
	'BbLoggingMode'       => 'Logboek',
	'BbLoggingModeInfo'   => 'Normaal (aanbeveel), Uitvoerig (log elke versoek), Af',
	'BbLogModeNormal'     => 'Normaal',
	'BbLogModeVerbose'    => 'Uitvoerig',
	'BbLogModeOff'        => 'Af',
	'BbBehindProxy'       => 'Die webwerf is agter \'n omgekeerde proxy of CDN',
	'BbBehindProxyInfo'   => 'Aktiveer as dit agter Cloudflare, AWS, GCP, Fastly, ens. is. U moet proxy-IP-reekse by Gevorderd voeg — Sonder hulle kan die werklike kliënt-IP nie bepaal word nie.',

	// === Advanced section headers ===
	'BbAdvCore'           => 'Kern',
	'BbAdvReverseProxy'   => 'Omgekeerde proxy',
	'BbAdvAiCrawlers'     => 'AI-kruipers',
	'BbAdvBotCategories'  => 'Bot-kategorieë',
	'BbAdvDnsVerification'=> 'DNS-verifikasie',
	'BbAdvRateLimits'     => 'Tempo-bemperking',
	'BbAdvHeadDetection'  => 'Detectie van hoofversoeke',
	'BbAdvAssetScraping'  => 'Detectie van bate-afskraping',
	'BbAdvDynamicIp'      => 'Dinamiese IP-reekse',
	'BbAdvOnDemandRefresh'=> 'IP-verfris op aanvraag',
	'BbAdvHttpbl'         => 'Project Honeypot http:BL',
	'BbAdvDnsbl'          => 'DNSBL',
	'BbAdvChallenge'      => 'Uitdaging / CAPTCHA',
	'BbAdvPerformance'    => 'Prestasie',
	'BbAdvGeoip'          => 'GeoIP / ASN-blokkering',
	'BbAdvFingerprints'   => 'TLS / HTTP/2-vingerafdrukke',
	'BbAdvCustomRules'    => 'Eie reëls',
	'BbAdvBlockPage'      => 'Blokkeerbladsy',

	// === on_demand_ip_refresh cloud providers ===
	'BbCloudProviderAws'        => 'AWS',
	'BbCloudProviderCloudflare' => 'Cloudflare',
	'BbCloudProviderFastly'     => 'Fastly',
	'BbCloudProviderGcp'        => 'Google Cloud',
	'BbCloudProvidersInfo'      => 'Beperk verfris op aanvraag tot spesifieke verskaffers. Leeg = al vier.',

	// === Log retention ===
	'BbAdvLogRetention'              => 'Logboekbewaring',
	'BbLogRetentionEnabled'          => 'Aktiveer outomatiese logboekskoonmaak',
	'BbLogRetentionEnabledInfo'      => 'Verwyder gereeld logboekrye wat ouer is as die bewaarvenster. Aanbeveel vir webwerwe sonder cron-toegang.',
	'BbLogRetentionMaxAgeDays'       => 'Bewaarvenster (dae)',
	'BbLogRetentionMaxAgeDaysInfo'   => 'Rye ouer as hierdie word verwyder. Standaard: 7. Algemene waardes: 7, 14, 30, 90.',
	'BbLogRetentionMaxRows'          => 'Maksimum aantal rye (0 = geen grens nie)',
	'BbLogRetentionMaxRowsInfo'      => 'Indien gestel, word die oudste rye verwyder wanneer die tabel hierdie grootte oorskryd, ongeag die ouderdom. Nuttig vir webwerwe met hoë verkeer.',
	'BbLogRetentionProbability'       => 'Waarskynlikheidsnoemer (1 in N)',
	'BbLogRetentionProbabilityInfo'   => '1 in N versoeke kontroleer die verouderingsheining. Hoër = minder DB-belasting. Standaard: 1000.',
	'BbLogRetentionMinInterval'      => 'Minimum-interval tussen skoonmaakwerk (sekondes)',
	'BbLogRetentionMinIntervalInfo'  => 'Harde ondergrens vir die skoonmaakfrekwensie. Standaard: 21600 (6h).',
	'BbLogRetentionLockTtl'          => 'TTL vir die skoonmaakslot (sekondes)',
	'BbLogRetentionLockTtlInfo'      => 'Hoe lank die skoonmaakmutex gehou word. Standaard: 600 (10 min).',

	// === misc new fields ===
	'BbDnsVerificationEnabled'  => 'Aktiveer DNS-verifikasie',
	'BbDnsVerificationInfo'     => 'Verifieer bot-eise (bv. Googlebot) deur \'n omgekeerde DNS-opsoek. Vang vervalste bots.',
	'BbDnsTimeoutMs'            => 'DNS-opsoektydverloop (ms)',
	'BbDnsPositiveTtl'          => 'TTL vir die positiewe cache (sekondes)',
	'BbDnsNegativeTtl'          => 'TTL vir die negatiewe cache (sekondes)',
	'BbDnsRequireForward'       => 'Vereis vorwaartse bevestiging (PTR + A-record moet ooreenstem)',
	'BbDnsRequireForwardInfo'   => 'Vang PTR-vervalsing maar voeg vertraging en IPv6-FP-risiko by.',

	'BbHeadRefererExemptPaths'  => 'HEAD-vrygestelde paaie (een per lyn)',
	'BbHeadRefererExemptInfo'   => 'Paaie waar HEAD sonder Referer wettig is (bv. /api/, /wp-json/).',

	'BbAssetExtensionsLabel'    => 'Bate-uitbreidings om te beskerm (een per lyn)',
	'BbAssetExtensionsInfo'     => 'Lêertipes wat vir direkte afskraping sonder laai van bladsye waak geskied.',

	'BbOnDemandBotIds'          => 'Bot-ID\'s om te verfris (leeg = alle)',
	'BbOnDemandBotIdsInfo'      => 'Beperk verfris tot spesifieke bots. Los leeg om alle geregistreerde bots te verfris.',
	'BbOnDemandProbability'     => 'Waarskynlikheidsnoemer (1 in N)',
	'BbOnDemandMinAge'          => 'Min. cache-ouderdom (sekondes)',
	'BbOnDemandLockTtl'         => 'Slot-TTL (sekondes)',
	'BbOnDemandCacheTtl'        => 'Cache-TTL (sekondes)',
	'BbOnDemandFeedTimeout'     => 'Ophaaltydverloop van feeds (sekondes)',

	'BbDynamicIpTtl'            => 'Cache-TTL (sekondes)',
	'BbDynamicIpFeeds'          => 'Feeds om te verfris (een per lyn)',

	// === Time-window selector / dashboards ===
	'BbLastSeen'             => 'Laas gesien',
	'BbSeverity'             => 'Ernstigheid',
	'BbStatusBreakdown'      => 'Statusverdeling',
	'BbBotBreakdown'         => 'Botverdeling',
	'BbTopBlocked'           => 'Top geweigerde IP-adresse',
	'BbGeoSummary'           => 'Geografiese opsomming',
	'BbCountry'              => 'Land',
	'BbAsn'                  => 'ASN',
	'BbVerifiedPct'          => 'Geverifieerde %',
	'BbNoData'               => 'Geen data vir die gekose venster nie',
	'BbCategory'             => 'Kategorie',
	'BbResponseTime'         => 'Reaksietyd',
	'BbDateCol'              => 'Tyd / IP / Status',
	'BbSelectRow'            => 'Kies ry',

	// === Active-filter chips ===
	'BbChipSlow'             => 'Slegs stadig',
	'BbChipDate'             => 'Datumreeks',
	'BbChipResolved'         => 'Opgelos',
	'BbChipStatusCode' => 'Statuskode',
	'BbChipIp'         => 'IP',
	'BbChipUa'         => 'UA',
	'BbChipUri'        => 'URI',
	'BbChipJa3'        => 'JA3',
	'BbChipAsn'        => 'ASN',
	'BbChipCountry'    => 'Land',

	// === Manage view additions ===
	'BbViewHeaders'          => 'Bekyk kopstukke',
	'BbViewBody'             => 'Bekyk liggaam',
	'BbViewContentLabel'     => 'Inhoud',
	'BbViewModeFull'         => 'Volledig (word altyd gewys)',
	'BbViewModeTeaser'       => 'Teaser (klik om uit te vou)',
	'BbViewModeHidden'       => 'Versteek (wys op aanvraag)',
	'BbHide'                 => 'versteek',
	'BbChars'                => 'karakters',

	// === Custom rules ===
	'BbCustomRules'                => 'Eie reëls',
	'BbCustomRulesLabel'           => 'Eie reëls (een JSON-objek per lyn)',
	'BbCustomRulesInfo'            => 'Elke lyn is \'n JSON-objek met sleutels: type (ip|ua_regex|ua_contains|asn|country|header), value, action (allow|block|challenge|log), en id. Voorbeeld: {"type":"ua_regex","value":"/Googlebot/i","action":"log","id":"audit_googlebot"}',

	// === Body scan ===
	'BbBodyScanSkipFields'         => 'Velde wat by die liggaamskandering oorgeslaan moet word',
	'BbBodyScanSkipFieldsInfo'     => 'Een veldnaam per lyn. Velde wat gelys is, word oorgeslaan tydens SQL/XSS-liggaamsinspeksie.',

	// === Advanced filters ===
	'BbAdvancedFilters'     => 'Gevorderde filters',
	'BbDateFrom'            => 'Van',
	'BbDateTo'              => 'Tot',
	'BbJa3'                 => 'JA3-hash',
	'BbSlowOnly'            => 'Slegs stadige versoeke (>1s)',

	// === Resolved workflow ===
	'BbResolvedActive'      => 'Slegs aktiewe',
	'BbResolvedOnly'        => 'Slegs opgeloste',
	'BbResolvedAll'         => 'Aktief + opgelos',
	'BbResolved'            => 'opgelos',
	'BbActionResolve'       => 'los op',
	'BbActionUnresolve'     => 'maak onopgelos',
	'BbRowResolved'         => 'Logboekitem is as opgelos gemerk',
	'BbRowUnresolved'       => 'Logboekitem is as onopgelos gemerk',

	// === Bulk actions ===
	'BbBulkDeleteSelected'      => 'Skrap gekose',
	'BbBulkWhitelistSelected'   => 'IP-adresse op witlys plaas',
	'BbBulkResolveSelected'     => 'Merk as opgelos',
	'BbBulkUnresolveSelected'   => 'Merk as onopgelos',
	'BbBulkHint'                => 'Kies eers rye en klik dan op \'n aksie.',
	'BbNoItemsSelected'         => 'Geen items gekies nie',
	'BbBulkDeleted'             => '%1 logboekitems geskrap',
	'BbBulkWhitelisted'         => '%1 IP-adresse by die witlys gevoeg',
	'BbBulkResolved'            => '%1 items as opgelos gemerk',
	'BbBulkUnresolved'          => '%1 items as onopgelos gemerk',
	'BbMarkAll'                 => 'Merk alle rye op hierdie bladsy',
	'BbMarkNone'                => 'Onmerk alle rye',

	'BbBulkFailed'              => 'Kon nie die gekose rye opdateer nie. Kontroleer die databasis of probeer weer.',
	'BbBulkWhitelistedNone'     => 'Geen nuwe IP-adresse is bygevoeg nie — alle gekose IP-adresse was reeds op die witlys.',

	// === Verified badge ===
	'BbVerified'             => 'geverifieer',
	'BbUnverified'           => 'onverifieer',

	// === ResultCode enum mapping (BbStatus_<code>) ===
	'BbStatus_allowed'                    => 'Versoek toegestaan',
	'BbStatus_blocked.bot'                => 'Bekende bot geblokkeer',
	'BbStatus_blocked.ai_crawler'         => 'AI-kruiper geblokkeer',
	'BbStatus_blocked.seo_crawler'        => 'SEO-kruiper geblokkeer',
	'BbStatus_blocked.malicious_ua'       => 'Kwaadwillige User-Agent',
	'BbStatus_blocked.attack_pattern'     => 'Aanvalpayload opgespoor',
	'BbStatus_blocked.dnsbl'              => 'DNSBL-ooreenkoms',
	'BbStatus_blocked.httpbl'             => 'http:BL-ooreenkoms',
	'BbStatus_blocked.behavioral'         => 'Gedragsafwyking',
	'BbStatus_blocked.fingerprint'        => 'Slegte vingerafdruk',
	'BbStatus_blocked.rate_limit'         => 'Tempo-grens oorskryd',
	'BbStatus_blocked.custom_rule'        => 'Eie reël-ooreenkoms',
	'BbStatus_blocked.geoip'              => 'GeoIP-blokkering',
	'BbStatus_blocked.residential_proxy'  => 'Residensiële proxy geblokkeer',
	'BbStatus_challenge.required'         => 'Uitdaging vereis',
	'BbStatus_challenge.failed'           => 'Uitdaging het misluk',
	'BbStatus_error.internal'             => 'Interne fout',
	'BbStatus_error.configuration'        => 'Konfigurasiefout',

	// === Time-window tabs ===
	'BbWindow24h' => 'Laaste 24 uur',
	'BbWindow7d'  => 'Laaste 7 dae',
	'BbWindow30d' => 'Laaste 30 dae',
	'BbWindowAll' => 'Alle tye',

	// === Preset dropdown ===
	'BbPresetMinimal'        => 'Minimal (standaard)',
	'BbPresetFull'           => 'Volledig',
	'BbPresetVerifiedOnly'   => 'Slegs geverifieer',
	'BbPresetNoAi'           => 'Geen AI',
	'BbPresetNoSeo'          => 'Geen SEO',
	'BbPresetEuOnly'         => 'Slegs EU',
	'BbPresetHumanOnly'      => 'Slegs menslike',
	'BbPresetCustom'         => 'Eie',

	// === Strictness dropdown ===
	'BbStrictnessMonitorOnly' => 'Slegs monitor',
	'BbStrictnessNormal'      => 'Normaal',
	'BbStrictnessStrict'      => 'Streng',

	// === Challenge provider dropdown ===
	'BbChallengeProviderBuiltin'   => 'Ingeboud (PoW)',
	'BbChallengeProviderHcaptcha'  => 'hCaptcha',
	'BbChallengeProviderRecaptcha' => 'reCAPTCHA v3',
	'BbChallengeProviderTurnstile' => 'Cloudflare Turnstile',

	// === Head Request Detection (newly translated form labels) ===
	'BbEnableHeadRequest'        => 'Aktiveer opsporing van hoofversoeke',
	'BbHeadRequireReferer'       => 'Vereis Referer by HEAD',
	'BbHeadFloodThreshold'       => 'Vloeddrempel (per sessie)',
	'BbHeadProbeThreshold'       => 'Ondersoekdrempel (per IP / 5min)',

	// === Asset Scraping (newly translated form labels) ===
	'BbEnableAssetScraping'        => 'Aktiveer opsporing van bate-afskraping',
	'BbAssetNoRefererThreshold'    => 'Geen-referer-drempel (per IP / uur)',
	'BbAssetOnlySessionThreshold'  => 'Drempel vir slegs bate-sessie',
	'BbAssetPatternThreshold'      => 'Drempel vir opeenvolgende patrone (per IP / 5min)',

	// === Dynamic IP Ranges ===
	'BbEnableDynamicIpRanges' => 'Aktiveer dinamiese IP-reekse',

	// === On-demand IP Refresh ===
	'BbEnableOnDemandRefresh'    => 'Aktiveer verfris op aanvraag',
	'BbOnDemandRefreshInfo'      => 'Verfris die IP-reeks-cache tydens versoeke. Gebruik wanneer u geen cron-toegang het nie.',
	'BbOnDemandBotIdsPlaceholder' => 'googlebot, gptbot, claude…',

	// === Fingerprint field labels ===
	'BbFpBadJa3'          => 'Slegte JA3',
	'BbFpBadH2'           => 'Slegte H2',
	'BbFpBotHeaderOrders' => 'Bot-kopstukvolgordes',
	'BbFpExpectedJa3'     => 'Verwachte JA3',

	// === Bot category list titles + hint ===
	'BbListBlocked'   => 'Geblokkeer',
	'BbListChallenge' => 'Uitdaging (CAPTCHA)',
	'BbListLogOnly'   => 'Slegs log (geen afdwinging nie)',
	'BbListAllowed'   => 'Uitdruklik toegestaan',
	'BbListHint'      => 'Kategorieë in hierdie lys kry die aksie ongeag die kategorie se standaard.',

	// === Bot category dropdown labels (manage filter) ===
	'BbCatSearchEngine'    => 'Soek-enjin',
	'BbCatAiCrawler'       => 'AI-kruiper',
	'BbCatSocialCrawler'   => 'Sosiale kruiper',
	'BbCatSeoCrawler'      => 'SEO-kruiper',
	'BbCatArchiveCrawler'  => 'Argiefkruiper',
	'BbCatMonitoring'      => 'Monitering',
	'BbCatFeedReader'      => 'Feed-leser',
	'BbCatShoppingCrawler' => 'Inkopiekruiper',
	'BbCatCloudInfra'      => 'Wolk-infrastruktuur',
	'BbCatSecurityScanner' => 'Sekuriteitskander',
	'BbCatResidentialProxy'=> 'Residensiële proxy',
	'BbCatMalicious'       => 'Kwaadwillig',
	'BbCatUnknown'         => 'Onbekend',

	// === Placeholders ===
	'BbJa3Placeholder' => '32-kar-hash',

	// === Summary severity group labels ===
	'BbSevAttackPatterns' => 'Aanvalpatrone',
	'BbSevChallenges'     => 'Uitdagings uitgereik',
	'BbSevPermitted'      => 'Toegestaan',
	'BbSevErrors'         => 'Foute',

	// === Summary table column (was used but missing from set) ===
	'BbCategories' => 'Kategorieë',

	'BbResultBreakdown'    => 'Resultaatverdeling',
	'BbBreakdownBlocked'   => 'Geblokkeer',
	'BbBreakdownMonitored' => 'Gemoniteer',
	'BbBreakdownAllowed'   => 'Toegestaan',
	'BbViewAllInLog'       => 'Bekyk alles in die logboek',
	'BbAllowedHintVerbose' => 'Toegelate verkeer word slegs gelog wanneer uitvoerige logboek aan is. Skakel logging_mode=verbose in Instellings om te sien wat deurgaan.',


// Mail queue operational messages
	'tool_mailqueue' => [
		'name' => 'E-poswagtou',
		'title' => 'Gesondheid van e-poswagtou',
	],
	'MailQueueCliHint' => 'Voer %1 vanaf cron of systemd uit om die wagtou leeg te maak. Deaktiveer die byvoeging van nuwe items en verwerk die agterstallige pos voordat u na sinchrone aflewering terugkeer.',
	'MailQueueAsync' => 'Asinchrone aflewering:',
	'MailQueueOldest' => 'Oudste hangende boodskap (UTC):',
	'MailQueueWorkers' => 'Werkers',
	'MailQueueNoWorkers' => 'Geen werker het nog ’n uitvoering gerapporteer nie. Die diepte van die wagtou alleen bewys nie dat aflewering gesond is nie.',
	'MailQueueWorker' => 'Werker',
	'MailQueueStopped' => 'Gestop (UTC)',
	'MailQueueLastResult' => 'Laaste resultaat',
	'MailQueueRecent' => 'Onlangse boodskappe',
	'MailQueueEmpty' => 'Die wagtou is leeg.',
	'MailQueueAttempts' => 'Pogings',
	'MailQueueErrorClass' => 'Foutklas',
	'MailQueueRetryNow' => 'Plaas terug in wagtou',
	'MailQueueRetryDone' => 'Die boodskap is terug in die wagtou geplaas. Geen pos is vanuit die administrasiepaneel gestuur nie.',
	'MailQueueDeleteDone' => 'Die metagegewens van die boodskap in ’n finale toestand is uitgesuiwer.',
	'MailQueueActionFailed' => 'Die wagtou-aksie het misluk omdat die boodskap se toestand verander het of die aksie nie toegelaat word nie.',
	'MailQueueEnable' => 'Plaas uitgaande pos in wagtou:',
	'MailQueueEnableInfo' => 'Stoor uitgaande pos vir die CLI-werker in plaas daarvan om dit tydens die besoeker se versoek te stuur. Voer die werker uit voordat u hierdie opsie aktiveer.',
	'TestEmailQueued' => 'Die toets-e-pos is in die wagtou geplaas.<br>Voer die e-poswagtou-werker uit om dit af te lewer.',
	'MassemailQueued' => 'Massae-pos in wagtou geplaas',
	'MailQueueDigestInterval' => 'Waarnemer-samevattinginterval in sekondes (0 = onmiddellike aflewering):',
];
