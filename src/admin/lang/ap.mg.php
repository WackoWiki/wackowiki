<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$ap_translation = [

	'CategoryArray'		=> [
		'basics'		=> 'Funksiotra fototra',
		'preferences'	=> 'Safidy',
		'content'		=> 'Votoaty',
		'users'			=> 'Mpampiasa',
		'maintenance'	=> 'Fikiarana',
		'messages'		=> 'Hafatra',
		'extension'		=> 'Fanampiana',
		'database'		=> 'Masybazy data',
	],

	// Admin panel
	'AdminPanel'				=> 'Panelin\'ny Fitantanana',
	'RecoveryMode'				=> 'Fomba Fanavonana',
	'Authorization'				=> 'Fanamarinana',
	'AuthorizationTip'			=> 'Ampidiro ny password-n\'ny fitantana (azo antoka fa avelao ny cookies amin\'ny navigateur anao).',
	'NoRecoveryPassword'		=> 'Tsy voafaritra ny password-n\'ny fitantana!',
	'NoRecoveryPasswordTip'		=> 'Fanamarihana: Ny tsy fisian\'ny password-n\'ny fitantana dia loza momba ny fiarovana! Ampidiro ny hash-n\'ny password anao ao amin\'ny fichier fandefasana ary alefaso ny programa indray.',

	'ApDevNologinBlocked'		=> 'Vaky ny fidirana: ny AP_DEV_NOLOGIN dia alefa ao amin\'ny admin.php nefa ny fangatahana dia tsy tonga avy amin\'ny localhost (127.0.0.1, ::1, na localhost). Ity flag ity dia ho an\'ny fanombohana fotsiny ary tsy maintsy esorina amin\'ny production. Apetra <code>AP_DEV_NOLOGIN = 0</code> ao amin\'ny admin.php mba averina ny fidirana.',
	'ApDevNologinBlockedLog'	=> '!!! FIA ROVANA: ny %1 dia alefa nefa ny admin.php dia niditra avy amin\'ny adiresy tsy localhost (%2). Voasakana ny fidirana ao amin\'ny panelin\'ny fitantana.',

	'ErrorLoadingModule'		=> 'Sampingana rehefa miantona ny module-n\'ny fitantana %1: tsy misy.',

	'ApHomePage'				=> 'Pejy Fototra',
	'ApHomePageTip'				=> 'Sokafy ny pejy fototra, tsy mivoaka ny fitantanana ny rafitra',
	'ApLogOut'					=> 'Hivoaka',
	'ApLogOutTip'				=> 'Hivoaka ny fitantanana ny rafitra',

	'TimeLeft'					=> 'Fotoana mbola sisa:  %1 minitra',
	'TimeLeftInfinity'			=> 'Fotoana mbola sisa:  %1 (fomba mpandraharaha)',
	'ApVersion'					=> 'dikan-teny',

	'SiteOpen'					=> 'Sokafy',
	'SiteOpened'				=> 'voasokafy ny site',
	'SiteOpenedTip'				=> 'Voasokafy ny site',
	'SiteClose'					=> 'Hidio',
	'SiteClosed'				=> 'voahidy ny site',
	'SiteClosedTip'				=> 'Voahidy ny site',

	'System'					=> 'Rafitra',

	// Generic
	'Cancel'					=> 'Foano',
	'Add'						=> 'Ampio',
	'Edit'						=> 'Hanova',
	'Remove'					=> 'Esory',
	'Enabled'					=> 'Alefa',
	'Disabled'					=> 'Najanona',
	'None'						=> 'tsy misy',
	'Mandatory'					=> 'Voatery',
	'Admin'						=> 'Mpitantana',
	'Min'						=> 'Farafahakeliny',
	'Max'						=> 'Fara-fahabetsany',

	'MiscellaneousSection'		=> 'Hav variety',
	'MainSection'				=> 'Safidy Ankapobeny',

	'DirNotWritable'			=> 'Tsy azo soratana ny folder %1.',
	'FileNotWritable'			=> 'Tsy azo soratana ny fichier %1.',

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
		'name'		=> 'Fototra',
		'title'		=> 'Fanaramana fototra',
	],

	// Config Appearance module
	'config_appearance'		=> [
		'name'		=> 'Fomba pijery',
		'title'		=> 'Fanaramana ny fomba pijery',
	],

	// Config Email module
	'config_email'		=> [
		'name'		=> 'Mailaka',
		'title'		=> 'Fanaramana ny mailaka',
	],

	// Config Syndication module
	'config_syndication'		=> [
		'name'		=> 'Fizarana',
		'title'		=> 'Fanaramana ny fizarana',
	],

	// Config Filter module
	'config_filter'		=> [
		'name'		=> 'Sivana',
		'title'		=> 'Fanaramana ny sivana',
	],

	// Config Formatter module
	'config_formatter'		=> [
		'name'		=> 'Mpamorona',
		'title'		=> 'Safidy ny famoronana',
	],

	// Config Notifications module
	'config_notifications'		=> [
		'name'		=> 'Fampandrenesana',
		'title'		=> 'Fanaramana ny fampandrenesana',
	],

	// Config Pages module
	'config_pages'		=> [
		'name'		=> 'Pejy',
		'title'		=> 'Pejy sy parametran\'ny site',
	],

	// Config Permissions module
	'config_permissions'		=> [
		'name'		=> 'Alalana',
		'title'		=> 'Fanaramana ny alalana',
	],

	// Config Security module
	'config_security'		=> [
		'name'		=> 'Fiarovana',
		'title'		=> 'Fanaramana ny rafitra fiarovana',
	],

	// Config System module
	'config_system'		=> [
		'name'		=> 'Rafitra',
		'title'		=> 'Safidy ny rafitra',
	],

	// Config Upload module
	'config_upload'		=> [
		'name'		=> 'Fampidirana',
		'title'		=> 'Fanaramana ny biriktmal',
	],

	// Deleted module
	'content_deleted'		=> [
		'name'		=> 'Voafafa',
		'title'		=> 'Votoaty voafafa vaovao',
	],

	// Menu module
	'content_menu'		=> [
		'name'		=> 'Menu',
		'title'		=> 'Ampio, hanova na hesory ny entiny menu mahazatra',
	],

	// DB Backup module
	'db_backup'		=> [
		'name'		=> 'Backup',
		'title'		=> 'Famerenana ny angona',
	],

	// DB Repair module
	'db_repair'		=> [
		'name'		=> 'Tambo',
		'title'		=> 'Fanamboarana sy Fanatsarana ny Masybazy Data',
	],

	// DB Restore module
	'db_restore'		=> [
		'name'		=> 'Averina',
		'title'		=> 'Famerenana ny angona avy amin\'ny backup',
	],

	// Dashboard module
	'main'		=> [
		'name'		=> 'Menu Fototra',
		'title'		=> 'Fitantanana ny WackoWiki',
	],

	// Inconsistencies module
	'maint_inconsistencies'		=> [
		'name'		=> 'Tsy fahafahamana',
		'title'		=> 'Fanamboarana ny Tsy Fahafahamana ny Angona',
	],

	// Data Synchronization module
	'maint_resync'		=> [
		'name'		=> 'Fanaraha-maso ny Angona',
		'title'		=> 'Fanaraha-maso ny angona',
	],

	// Mass email module
	'massemail'		=> [
		'name'		=> 'Massa mailaka',
		'title'		=> 'Massa mailaka',
	],

	// System message module
	'messages'		=> [
		'name'		=> 'Hafatra an\'ny rafitra',
		'title'		=> 'Hafatra an\'ny rafitra',
	],

	// System Info module
	'system_info'		=> [
		'name'		=> 'Anarana ny Rafitra',
		'title'		=> 'Anaraman\'ny Rafitra',
	],

	// System log module
	'system_log'		=> [
		'name'		=> 'Jurnal an\'ny Rafitra',
		'title'		=> 'Jurnal ny hodidiana ny rafitra',
	],

	// Statistics module
	'system_statistics'		=> [
		'name'		=> 'Antontan\'isa',
		'title'		=> 'Seho ny antontan\'isa',
	],

	// Bad Behaviour module
	'tool_badbehaviour'		=> [
		'name'		=> 'Fiahafo Diso',
		'title'		=> 'Fiahafo Diso',
	],

	// Registration Approval module
	'user_approve'		=> [
		'name'		=> 'Ekeo',
		'title'		=> 'Fanamarinana ny fisoratana ny mpampiasa',
	],

	// Groups module
	'user_groups'		=> [
		'name'		=> 'Vondrona',
		'title'		=> 'Fitantanana ny vondrona',
	],

	// User module
	'user_users'		=> [
		'name'		=> 'Mpampiasa',
		'title'		=> 'Fitantanana ny mpampiasa',
	],

	// Main module
	'MainNote'					=> 'Fanamarihana: Tsara raha voasakana vonjimaika ny fidirana amin\'ny site ho an\'ny fikiarana ny fitantana.',

	'PurgeSessions'				=> 'Adio',
	'PurgeSessionsTip'			=> 'Adio ny fotoam-pidirana rehetra',
	'PurgeSessionsConfirm'		=> 'Tena te hadio ny fotoam-pidirana rehetra ve? Hivoaka ny mpampiasa rehetra izany.',
	'PurgeSessionsExplain'		=> 'Adio ny fotoam-pidirana rehetra. Hivoaka ny mpampiasa rehetra izany noho ny fadioana ny jedika auth_token.',
	'PurgeSessionsDone'			=> 'Voadio soa aman-tsara ny fotoam-pidirana.',

	// Basic settings
	'BasicSettingsInfo'			=> '',
	'BasicSettingsUpdated'		=> 'Voaova ny fanaramana fototra',
	'LogBasicSettingsUpdated'	=> 'Voaova ny fanaramana fototra',

	'SiteName'					=> 'Anaran\'ny site:',
	'SiteNameInfo'				=> 'Ny lohateny an\'ity site ity. MISEho amin\'ny lohateny ny navigateur, ny lohateny ny loziny, ny fampandrenesana amin\'ny mailaka, sns.',
	'SiteDesc'					=> 'Fanazavana ny site:',
	'SiteDescInfo'				=> 'Fanampiana ny lohateny ny site izay miseho amin\'ny lohateny ny pejy. Manazava amin\'ny teny vitsy ny mombamomba ny site.',
	'AdminName'					=> 'Mpitantana ny site:',
	'AdminNameInfo'				=> 'Ny anaran\'ny mpampiasa izay miantoka ny fanabeazana ny site manontolo. Io anarana io dia tsy ampiasaina hanerana ny zo fidirana, fa tsara raha mitovy amin\'ny anaran\'ny mpitantana lehibe ny site.',

	'LanguageSection'			=> 'Fiteny',
	'DefaultLanguage'			=> 'Fiteny mahazatra:',
	'DefaultLanguageInfo'		=> 'Mamaritra ny fiteny ny hafatra aseho amin\'ny mpitsidihy tsy voasoratra, ary ny paramètre locale koa.',
	'MultiLanguage'				=> 'Fifanohanana ny fiteny maro:',
	'MultiLanguageInfo'			=> 'Avelao ny fahafahana misafidy fiteny isaky ny pejy.',
	'AllowedLanguages'			=> 'Fiteny azo alaina:',
	'AllowedLanguagesInfo'		=> 'Tsara raha misafidy ny fiteny tianao ampiasaina ihany, raha tsy izany dia voafidy ny fiteny rehetra.',

	'CommentSection'			=> 'Fanamarihana',
	'AllowComments'				=> 'Avelao ny famamarihana:',
	'AllowCommentsInfo'			=> 'Avelao ny famamarihana ho an\'ny mpitsidihy na ny mpampiasa voasoratra ihany, na esory amin\'ny site manontolo.',
	'SortingComments'			=> 'Ahitsana ny famamarihana:',
	'SortingCommentsInfo'		=> 'Ovay ny filaharana asehana ny famamarihana ny pejy, na ny farany ambony na ny taloha ambony.',
	'CommentsOffset'			=> 'Pejy ny famamarihana:',
	'CommentsOffsetInfo'		=> 'Ny pejy famamarihana asehina amin\'ny alalana',

	'ToolbarSection'			=> 'Vondrona ny fitaovana',
	'CommentsPanel'				=> 'Takelaky ny famamarihana:',
	'CommentsPanelInfo'			=> 'Ny fomba mahazatra ny fanehoana ny famamarihana eo ambany amin\'ny pejy.',
	'FilePanel'					=> 'Takelaky ny fichiers:',
	'FilePanelInfo'				=> 'Ny fomba mahazatra ny fanehoana ny biriktmal eo ambany amin\'ny pejy.',
	'TagsPanel'					=> 'Takelaky ny marikana:',
	'TagsPanelInfo'				=> 'Ny fomba mahazatra ny fanehoana ny takelaky ny marikana eo ambany amin\'ny pejy.',

	'NavigationSection'			=> 'Fitarahana',
	'ShowPermalink'				=> 'Seho ny permalink:',
	'ShowPermalinkInfo'			=> 'Ny fomba mahazatra ny fanehoana ny permalink-n\'ny dikan-teny ankehitriny amin\'ny pejy.',
	'TocPanel'					=> 'Takelaky ny famintinana ny voto:',
	'TocPanelInfo'				=> 'Ny fomba mahazatra ny fanehoana ny takelaky ny famintinana ny voto amin\'ny pejy (mety mila fanohanana ao amin\'ny modely).',
	'SectionsPanel'				=> 'Takelaky ny sezantra:',
	'SectionsPanelInfo'			=> 'Amin\'ny alalana, asehoy ny takelaky ny pejy mifanatrika (mila fanohanana ao amin\'ny modely).',
	'DisplayingSections'		=> 'Ny sezantra asehina:',
	'DisplayingSectionsInfo'	=> 'Rehefa voafaritra ny safidy teo aloha, na asehina ny loha-pejy ihany (<em>ambany</em>), na ny mifanatrika ihany (<em>ambony</em>), na roa, na hafa (<em>fianarana</em>).',
	'MenuItems'					=> 'Entiny menu:',
	'MenuItemsInfo'				=> 'Ny isa mahazatra ny entiny menu asehina (mety mila fanohanana ao amin\'ny modely).',

	'HandlerSection'			=> 'Mpikaroka',
	'HideRevisions'				=> 'Hidehy ny dikan-teny:',
	'HideRevisionsInfo'			=> 'Ny fomba mahazatra ny fanehoana ny dikan-tenin\'ny pejy.',
	'AttachmentHandler'			=> 'Avelao ny mpikaroka ny biriktmal:',
	'AttachmentHandlerInfo'		=> 'Avelao ny fanehoana ny mpikaroka ny biriktmal.',
	'SourceHandler'				=> 'Avelao ny mpikaroka ny source:',
	'SourceHandlerInfo'			=> 'Avelao ny fanehoana ny mpikaroka ny source.',
	'ExportHandler'				=> 'Avelao ny mpikaroka ny fanesorana XML:',
	'ExportHandlerInfo'			=> 'Avelao ny fanehoana ny mpikaroka ny fanesorana XML.',

	'DiffModeSection'			=> 'Fomba Fampitahana',
	'DefaultDiffModeSetting'	=> 'Fomba mahazatra ny fampitahana:',
	'DefaultDiffModeSettingInfo'=> 'Ny fomba fampitahana voafidy mialoha.',
	'AllowedDiffMode'			=> 'Fomba fampitahana azo alaina:',
	'AllowedDiffModeInfo'		=> 'Tsara raha misafidy ny fomba fampitahana tianao ampiasaina ihany, raha tsy izany dia voafidy ny fomba rehetra.',
	'NotifyDiffMode'			=> 'Fomba fampitahana amin\'ny fampandrenesana:',
	'NotifyDiffModeInfo'		=> 'Ny fomba fampitahana ampiasaina amin\'ny fampandrenesana ao amin\'ny votoatin\'ny mailaka.',

	'EditingSection'			=> 'Fanovana',
	'EditSummary'				=> 'Famintinana ny fanovana:',
	'EditSummaryInfo'			=> 'Seho ny famintinana ny fiovanana amin\'ny fomba fanovana.',
	'MinorEdit'					=> 'Fanovana kely:',
	'MinorEditInfo'				=> 'Avelao ny safidy ny fanovana kely amin\'ny fomba fanovana.',
	'SectionEdit'				=> 'Fanovana ny sezantra:',
	'SectionEditInfo'			=> 'Avelao ny fanovana ny sezantra iray ihany amin\'ny pejy.',
	'ReviewSettings'			=> 'Fanamarinana:',
	'ReviewSettingsInfo'		=> 'Avelao ny safidy ny fanamarinana amin\'ny fomba fanovana.',
	'PublishAnonymously'		=> 'Avelao ny fampidirana tsy anony:',
	'PublishAnonymouslyInfo'	=> 'Avelao ny mpampiasa hampiditra tsy anony (mba hifina ny anarana).',

	'DefaultRenameRedirect'		=> 'Rehefa ovana ny anarana, hamorona redirection:',
	'DefaultRenameRedirectInfo'	=> 'Amin\'ny alalana, manolotra hamorona redirect ho amin\'ny adiresy taloha ny pejy ovana.',
	'StoreDeletedPages'			=> 'Tehirizo ny pejy voafafa:',
	'StoreDeletedPagesInfo'		=> 'Rehefa fafana ny pejy, ny famamarihana na ny fichier, tehirizo izy ao amin\'ny sezantra manokana, aiza ho azo jerena sy averina mandritra ny fotoana sasatra (araka ny fanazavana eto ambany).',
	'KeepDeletedTime'			=> 'Fotoana tehirizana ny pejy voafafa:',
	'KeepDeletedTimeInfo'		=> 'Ny vanim-potoana isan\'andro. Misy dikany ihany miaraka amin\'ny safidy teo aloha. Ampiasao ny zero mba ho tsy fafana mihitsy ny zavatra (amin\'izay dia afaka manadio ny "karety" amin\'ny tanany ny mpitantana).',
	'PagesPurgeTime'			=> 'Fotoana tehirizana ny dikan-tenin\'ny pejy:',
	'PagesPurgeTimeInfo'		=> 'Mamafa automatika ny dikan-teny taloha ao anatin\'ny andro voafaritra. Raha manoratra zero ianao, dia tsy ho esory ny dikan-teny taloha.',
	'EnableReferrers'			=> 'Avelao ny mpitondra:',
	'EnableReferrersInfo'		=> 'Avelao ny famoronana sy ny fanehoana ny mpitondra ivelany.',
	'ReferrersPurgeTime'		=> 'Fotoana tehirizana ny mpitondra:',
	'ReferrersPurgeTimeInfo'	=> 'Tehirizo ny tantaran\'ny pejy ivelany mitarika tsy mihoatra ny andro voafaritra. Ampiasao ny zero mba ho tsy fafana mihitsy ny mpitondra (nefa amin\'ny site mpitsidihana mafy dia mety hiteraka fenoana ny masybazy data).',
	'EnableCounters'			=> 'Counters-n\'ny hits:',
	'EnableCountersInfo'		=> 'Avelao ny counters-n\'ny hits isaky ny pejy sy ny fanehoana ny antontan\'isa tsotra. Tsy voavonona ny hits nataon\'ny tompon\'ny pejy.',

	// Syndication settings
	'SyndicationSettingsInfo'		=> 'Fitantanana ny fandefasana web mahazatra an\'ny site anao.',
	'SyndicationSettingsUpdated'	=> 'Voaova ny fandefasana.',

	'FeedsSection'				=> 'Oqim',
	'EnableFeeds'				=> 'Avelao ny oqim:',
	'EnableFeedsInfo'			=> 'Mampiasa na manafoana ny oqim RSS amin\'ny wiki manontolo.',
	'XmlChangeLink'				=> 'Fomba fifandraisana ny oqim ny fiovanana:',
	'XmlChangeLinkInfo'			=> 'Mamaritra ny toerana iantonyan\'ny entiny ny oqim XML ny fiovanana.',
	'XmlChangeLinkMode'			=> [
		'1'		=> 'fomba fampitahana',
		'2'		=> 'ny pejy nohaovana',
		'3'		=> 'ny lisitry ny dikan-teny',
		'4'		=> 'ny pejy ankehitriny',
	],

	'XmlSitemap'				=> 'Sitemap XML:',
	'XmlSitemapInfo'			=> 'Mamorona ny fichier XML antsoina ny %1 ao anatin\'ny folder xml. Ny lalana mankany amin\'ny sitemap dia azo ampiditra ao amin\'ny fichier robots.txt ao amin\'ny folder fototra araka izao:',
	'XmlSitemapGz'				=> 'Fakan-tsoratra ny sitemap XML:',
	'XmlSitemapGzInfo'			=> 'Raha tianao, azo fakiana ny gzip ny fichier lahatsoratry ny sitemap anao mba hampihenana ny ankapobeny ny banda ilaina.',
	'XmlSitemapTime'			=> 'Fotoana famoronana ny sitemap XML:',
	'XmlSitemapTimeInfo'		=> 'Mamorona ny sitemap indray mandeha isaky ny andro voafaritra. Apetra ny zero mba hamorona azy isaky ny fiovanana ny pejy.',

	'SearchSection'				=> 'Hikarana',
	'OpenSearch'				=> 'OpenSearch:',
	'OpenSearchInfo'			=> 'Mamorona ny fichier fanazavan\'ny OpenSearch ao amin\'ny folder XML ary avelao ny autodiscovery ny plugin hikarana ao amin\'ny lohateny HTML.',
	'SearchEngineVisibility'	=> 'Sakana ny motiky fikarana (fahitana ny motiky fikarana):',
	'SearchEngineVisibilityInfo'=> 'Sakana ny motiky fikarana nefa avelao ny mpitsidihy tsotra. Manapoha ny fanaramana ny pejy. <br>Ento ny motiky fikarana tsy hanoratra ny index an\'ity site ity. Ny motiky fikarana no manao ny fanapahan-kevitra raha hankehitana io.',



	// Appearance settings
	'AppearanceSettingsInfo'	=> 'Fitantanana ny fanaramana ny fanehoana mahazatra an\'ny site anao.',
	'AppearanceSettingsUpdated'	=> 'Voaova ny fanaramana ny fomba pijery.',

	'LogoOff'					=> 'Najanona',
	'LogoOnly'					=> 'logo',
	'LogoAndTitle'				=> 'logo sy lohateny',

	'LogoSection'				=> 'Logo',
	'SiteLogo'					=> 'Logo-n\'ny site:',
	'SiteLogoInfo'				=> 'Ny logo anao dia matetika miseho eo amin\'ny zoro havoana havian\'ny rindrina. Ny habe lehibe dia 2 MiB. Ny endrika tsara indrindra dia 255 pixel ny hatefa ary 55 pixel ny haavina.',
	'LogoDimensions'			=> 'Endrika ny logo:',
	'LogoDimensionsInfo'		=> 'Ny hatefa sy ny haavina ny logo asehina.',
	'LogoDisplayMode'			=> 'Fomba fanehoana ny logo:',
	'LogoDisplayModeInfo'		=> 'Mamaritra ny fomba pijery ny logo. Ny mahazatra dia najanona.',

	'FaviconSection'			=> 'Favicon',
	'SiteFavicon'				=> 'Favicon-n\'ny site:',
	'SiteFaviconInfo'			=> 'Ny sary shortcut anao, na favicon, dia miseho amin\'ny adiresin\'ny navigateur, ny onginy sy ny fanamarihana an\'ny navigateur maro. Io dia manapoha ny favicon-n\'ny loziny anao.',
	'SiteFaviconTooBig'			=> 'Lohany ny favicon noho ny 64 × 64 px.',
	'ThemeColor'				=> 'Loko ny loziny ho an\'ny adiresy:',
	'ThemeColorInfo'			=> 'Ny navigateur dia hapetra ny loko ny adiresin\'ny isaky ny pejy araka ny loko CSS omena.',
	'ColorScheme'				=> 'Scheme ny loko:',
	'ColorSchemeInfo'			=> 'Ny scheme ny loko an\'ny wiki. Ny mpitsidihy sy ny mpampiasa vao dia mahita io scheme io; ny mpampiasa voasoratra dia afaka manova azy ao amin\'ny safidiny.',
	'ColorSchemeAuto'			=> 'Voaautomatically (ny rafitra)',
	'ColorSchemeLight'			=> 'Mazava',
	'ColorSchemeDark'			=> 'Maizina',

	'LayoutSection'				=> 'Fomba fametrahamana',
	'Theme'						=> 'Loziny:',
	'ThemeInfo'					=> 'Ny endrika ny modely ampiasain\'ny site amin\'ny alalana.',
	'ResetUserTheme'			=> 'Averina ny loziny rehetra ny mpampiasa:',
	'ResetUserThemeInfo'		=> 'Averina ny loziny rehetran\'ny mpampiasa. Fampitandremana: Ny asa ity dia hamerina ny loziny voafidin\'ny mpampiasa rehetra ho amin\'ny loziny mahazatra an\'ny site manontolo.',
	'SetBackUserTheme'			=> 'Hamerina ny loziny rehetran\'ny mpampiasa ho amin\'ny loziny %1.',
	'ThemesAllowed'				=> 'Loziny azo alaina:',
	'ThemesAllowedInfo'			=> 'Safidio ny loziny azo alaina, izay afafan\'ny mpampiasa misafidy; raha tsy izany dia azo alaina ny loziny rehetra.',
	'ThemesPerPage'				=> 'Loziny isaky ny pejy:',
	'ThemesPerPageInfo'			=> 'Avelao ny loziny isaky ny pejy, izay afafan\'ny tompon\'ny pejy misafidy amin\'ny fanaraman\'ny pejy.',


	'StickyRails'				=> 'Takelaka mifanatrika mifikitra:',
	'StickyRailsInfo'			=> 'Ny mahazatra an\'ny site ho an\'ny fianarana ny pejy eo amin\'ny anklefta sy ny famintinana ny voto eo amin\'ny havanana. Ny mpampiasa voasoratra dia afaka manapoha izany ao amin\'ny Fanaramana ny mpampiasa → Navigation.',

	'StickyRailMode'			=> 'Fomba fametrahamana ny takelaka:',
	'StickyRailModeInfo'		=> 'Ny fomba ipetrahan\'ny takelaka manatrika ny kolona fototry ny votoaty.',
	'StickyRailModeAuto'		=> 'Voaautomatically',
	'StickyRailModeOutside'		=> 'Eny ivelany',
	'StickyRailModeInside'		=> 'Ao anatiny',

	'StickyRailWidth'			=> 'Lavany ny takelaka:',
	'StickyRailWidthInfo'		=> 'Ny hatefan\'ny takelaka manatrika tsaky ny amin\'ny pixel (ho an\'ny site manontolo; tsy azo ovaina isaky ny mpampiasa).',

	'StickyToc'					=> 'Famintinana ny voto:',
	'StickyTocInfo'				=> 'Ny mahazatra ho an\'ny famintinana ny voto mifikitra eo amin\'ny havanana.',
	'StickyTocEnable'			=> 'Alefa amin\'ny alalana',
	'StickyTocComments'			=> 'Ampidiro ny sarlavhy avy amin\'ny famamarihana',
	'StickyTocNeighbours'		=> 'Ny entiny hita manodidina:',
	'StickyTocNeighboursTip'	=> '(0 = seho ny rehetra)',
	'StickyTocMin'				=> 'Ny isa ny sarlavhy farafahakeliny alohan\'ny fanehoana:',

	'StickyTree'				=> 'Fianarana ny pejy:',
	'StickyTreeInfo'			=> 'Ny mahazatra ho an\'ny fianarana ny manodidina mifikitra eo amin\'ny anklefta.',
	'StickyTreeEnable'			=> 'Alefa amin\'ny alalana',
	'StickyTreeParent'			=> 'Seho ny pejy ray',
	'StickyTreeSiblings'		=> 'Seho ny pejy mirahalahy',
	'StickyTreeChildren'		=> 'Seho ny pejy zanaka',
	'StickyTreeAncestors'		=> 'Seho ny lalana ny mpitondra',
	'StickyTreeDepth'			=> 'Havanana ny zanaka:',

	// System settings
	'SystemSettingsInfo'		=> 'Vondrona ny parametra izay miantoka ny fanamboarana tsara ny site. Aza ovaina raha tsy mazava ny fiantraikany.',
	'SystemSettingsUpdated'		=> 'Voaova ny fanaramana ny rafitra',

	'DebugModeSection'			=> 'Fomba Debug',
	'DebugMode'					=> 'Fomba debug:',
	'DebugModeInfo'				=> 'Manaisotra sy manao ny angona telemetria momba ny fotoana fiasan\'ny rindrina. Tandremana: Ny fomba antsipiriany feno dia mitaky fepetra lehibe kokoa amin\'ny mema azo alaina, indrindra amin\'ny asa mampiasa ny rafitra tahaka ny backup sy ny famerenana ny masybazy data.',
	'DebugModes'	=> [
		'0'		=> 'tsy alefa ny debug',
		'1'		=> 'ny fotoana fiasana feno ihany',
		'2'		=> 'fotoana feno',
		'3'		=> 'antsipiriany feno (DBMS, cache, sns.)',
	],
	'DebugSqlThreshold'			=> 'Fetran\'ny fahombiazana ny RDBMS:',
	'DebugSqlThresholdInfo'		=> 'Amin\'ny fomba debug antsipiriany, vaoio ny angona rehetra ny mpangatika fa mihoatra ny segondra voafaritra.',
	'DebugAdminOnly'			=> 'Fanamarinana voahidy:',
	'DebugAdminOnlyInfo'		=> 'Seho ny angona debug-n\'ny rindrina (sy ny DBMS) ho an\'ny mpitantana ihany.',

	'CachingSection'			=> 'Safidy ny Cache',
	'Cache'						=> 'Cache-n\'ny pejy voaray:',
	'CacheInfo'					=> 'Tehirizo ny pejy voaray ao amin\'ny cache lokal mba hanampy ny fandBoot manaraka. Mety ihany ho an\'ny mpitsidihy tsy voasoratra.',
	'CacheTtl'					=> 'Faharetan\'ny fiainana ny pejy voatahiry ao amin\'ny cache:',
	'CacheTtlInfo'				=> 'Cache-n\'ny pejy tsy mihoatra ny segondra voafaritra.',
	'CacheSql'					=> 'Cache-n\'ny angona DBMS:',
	'CacheSqlInfo'				=> 'Miaraka amin\'ny cache lokal ny valin\'ny angona SQL sasatra izay mifandray amin\'ny rafitra.',
	'CacheSqlTtl'				=> 'Faharetan\'ny fiainana ny angona SQL voatahiry ao amin\'ny cache:',
	'CacheSqlTtlInfo'			=> 'Cache-n\'ny valin\'ny angona SQL tsy mihoatra ny segondra voafaritra. Tsy tsara ny sandan\'ny mihoatra ny 1200.',

	'LogSection'				=> 'Fanaramana ny Jurnal',
	'LogLevelUsage'				=> 'Ampiasao ny jurnal:',
	'LogLevelUsageInfo'			=> 'Ny ambaratonga ambany ny hodidiana voarakitra ao amin\'ny jurnal.',
	'LogThresholds'	=> [
		'0'		=> 'tsy tehirizo ny jurnal',
		'1'		=> 'ny ambaratonga kritika ihany',
		'2'		=> 'avy amin\'ny ambaratonga ambony indrindra',
		'3'		=> 'avy amin\'ny ambaratonga ambony',
		'4'		=> 'amin\'ny ankapobeny',
		'5'		=> 'avy amin\'ny ambany',
		'6'		=> 'ny ambaratonga ambany indrindra',
		'7'		=> 'hakiritra ny rehetra',
	],
	'LogDefaultShow'			=> 'Fomba fanehoana ny jurnal:',
	'LogDefaultShowInfo'		=> 'Ny ambaratonga ambany ny hodidiana asehina amin\'ny jurnal amin\'ny alalana.',
	'LogModes'	=> [
		'1'		=> 'ny ambaratonga kritika ihany',
		'2'		=> 'avy amin\'ny ambaratonga ambony indrindra',
		'3'		=> 'avy amin\'ny ambaratonga ambony',
		'4'		=> 'ny ankapobeny',
		'5'		=> 'avy amin\'ny ambany',
		'6'		=> 'avy amin\'ny ambaratonga ambany indrindra',
		'7'		=> 'seho ny rehetra',
	],
	'LogPurgeTime'				=> 'Fotoana tehirizana ny Jurnal:',
	'LogPurgeTimeInfo'			=> 'Esory ny jurnal ny hodidiana aorian\'ny andro voafaritra.',

	'PrivacySection'			=> 'Fahafahana',
	'AnonymizeIp'				=> 'Anonimizina ny adiresy IP-n\'ny mpampiasa:',
	'AnonymizeIpInfo'			=> 'Anonimizina ny adiresy IP aiza ilaina (dia ny pejy, ny dikan-teny na ny mpitondra).',

	'ReverseProxySection'		=> 'Teskari Proksi',
	'ReverseProxy'				=> 'Ampiasao ny teskari proksi:',
	'ReverseProxyInfo'			=> 'Avelao ity safidy ity mba hanondroana ny adiresy IP marina ny mpizara lavitry ny mpizara web amin\'ny alalan\'ny fanadihadiana ny angona voatahiry ao amin\'ny sarlavhin\'ny X-Forwarded-For. Ny sarlavhin\'ny X-Forwarded-For dia fomba mahazatra hita ny rafitra mpizara mifandray amin\'ny alalan\'ny mpizara teskari proksi, tahaka ny Squid na ny Pound. Ny mpizara teskari proksi dia ampiasaina matetika hanampy ny fahombiazana an\'ny site mpitsidihana mafy ary mety hanome tombonteny hafa momba ny cache, ny fiarovana na ny fikriptana. Raha ao an-aorian\'ny teskari proksi ny fametrahamana WackoWiki ity dia tokony alefa ity safidy ity mba ho voasoratra marina ny adiresy IP ao amin\'ny fitantanana ny fotoam-pidirana, ny jurnal, ny antontan\'isa sy ny fitantanana ny fidirana ao amin\'ny WackoWiki; raha tsy mazava ianao momba ity safidy ity, tsy manana teskari proksi ianao, na ny WackoWiki dia miasa amin\'ny toerana hosting mizara, dia tsy maintsy mijanona ho najanona ity safidy ity.',
	'ReverseProxyHeader'		=> 'Sarlavhin\'ny teskari proksi:',
	'ReverseProxyHeaderInfo'	=> "Apetra ity sandany ity raha alefan'ny mpizara teskari proksi anao ny adiresy IP-n'ny mpizara ao amin'ny sarlavha hafa\n									 anilhana ny X-Forwarded-For.\n									 Ny sarlavha \"X-Forwarded-For\" dia lisitry ny adiresy IP voasoratra amin'ny virgola; ny farany ihany (ny eo akaiky) no ampiasaina.",
	'ReverseProxyAddresses'		=> 'Ny reverse_proxy dia mandray ny tsaraikady ny adiresy IP:',
	'ReverseProxyAddressesInfo'	=> "Ny element tsirairay amin'ity tsaraikady ity dia ny adiresy IP-n'ny teskari proksi rehetra anao.\n									 Raha ampiasaina ity tsaraikady ity, dia ny WackoWiki dia hatokana ny angona voatahiry ao amin'ny sarlavhin'ny X-Forwarded-For ihany\n									 raha ny adiresy IP lavitry ny mpizara dia iray amin'ireo,\n									 dia hoe ny fangatahana dia tonga amin'ny mpizara web avy amin'ny teskari proksi iray anao.\n									 Raha tsy izany, dia afaka mifandray mivantana amin'ny mpizara web anao ny mpizara\n									 amin'ny alalan'ny fanspoofing ny sarlavhin'ny X-Forwarded-For.",

	'SessionSection'				=> 'Fitantanana ny Fotoam-pidirana',
	'SessionStorage'				=> 'Tehirizana ny fotoam-pidirana:',
	'SessionStorageInfo'			=> 'Ity safidy ity dia mamaritra ny toerana tehirizana ny angona ny fotoam-pidirana. Amin\'ny alalana, voafidy ny tehirizana amin\'ny fichier na amin\'ny masybazy data.',
	'SessionModes'	=> [
		'1'		=> 'Fichier',
		'2'		=> 'Masybazy data',
	],
	'SessionNotice'					=> 'Fampandrenesana ny fiafarana ny fotoam-pidirana:',
	'SessionNoticeInfo'				=> 'Mamaritra ny antony nahatongavana ny fotoam-pidirana.',
	'LoginNotice'					=> 'Fampandrenesana ny fidirana:',
	'LoginNoticeInfo'				=> 'Seho ny fampandrenesana ny fidirana.',

	'RewriteMode'					=> 'Ampiasao ny <code>mod_rewrite</code>:',
	'RewriteModeInfo'				=> "Raha manohana ity toetra ity ny mpizara web anao, avelao mba hanampy ny URL ny pejy ho \"marina\".<br>\n									<span class=\"cite\">Ny sandany dia mety ho voafafana amin'ny fotoana fasana ny Settings, na dia najanona aza, raha alefa ny HTTP_MOD_REWRITE.",

	// Permissions settings
	'PermissionsSettingsInfo'		=> 'Ny parametra izay miantoka ny fitantanana ny fidirana sy ny alalana.',
	'PermissionsSettingsUpdated'	=> 'Voaova ny fanaramana ny alalana',

	'PermissionsSection'		=> 'Zo sy Tombonteny',
	'ReadRights'				=> 'Zo vakiana amin\'ny alalana:',
	'ReadRightsInfo'			=> 'Ny mahazatra omenina ny pejy fototra voaforona, ary ny pejy izay tsy azo definina ny ACL ny ray aminy.',
	'WriteRights'				=> 'Zo soratana amin\'ny alalana:',
	'WriteRightsInfo'			=> 'Ny mahazatra omenina ny pejy fototra voaforona, ary ny pejy izay tsy azo definina ny ACL ny ray aminy.',
	'CommentRights'				=> 'Zo famamarihana amin\'ny alalana:',
	'CommentRightsInfo'			=> 'Ny mahazatra omenina ny pejy fototra voaforona, ary ny pejy izay tsy azo definina ny ACL ny ray aminy.',
	'CreateRights'				=> 'Zo famoronana ny loha-pejy amin\'ny alalana:',
	'CreateRightsInfo'			=> 'Ny mahazatra omenina ny loha-pejy voaforona.',
	'UploadRights'				=> 'Zo fampidirana amin\'ny alalana:',
	'UploadRightsInfo'			=> 'Ny mahazatra ny zo fampidirana.',
	'RenameRights'				=> 'Zo fanovana ny anarana maneran-tany:',
	'RenameRightsInfo'			=> 'Ny lisitry ny alalana ahafahana manova (mamindra) ny pejy amin\'ny fahafahana.',

	'LockAcl'					=> 'Hidio ny ACL rehetra ho vakiana ihany:',
	'LockAclInfo'				=> '<span class="cite">Manova ny fanaramana ny ACL-n\'ny pejy rehetra ho vakiana ihany.</span><br>Mety ho mahasoa izany raha vita ny tetik\'asa, raha te hidio ny fanovana mandritra ny fotoana noho ny fiarovana, na ho valin\'ny fampandalovana sy ny fahalemena.',
	'HideLocked'				=> 'Hidehy ny pejy tsy idirana:',
	'HideLockedInfo'			=> 'Raha tsy manana zo vakiana ny pejy ny mpampiasa, dia ahitina izy ao amin\'ny lisitry ny pejy samihafa (nefa ny fifandraisana ao amin\'ny teny dia mbola hita).',
	'RemoveOnlyAdmins'			=> 'Ny mpitantana ihany no afaka mamafa ny pejy:',
	'RemoveOnlyAdminsInfo'		=> 'Mamirihitra ny rehetra ny afaka mamafa ny pejy, afaka ny mpitantana ihany. Ny fetra voalohany dia mihatra amin\'ny tompon\'ny pejy mahazatra.',
	'OwnersRemoveComments'		=> 'Ny tompon\'ny pejy dia afaka mamafa ny famamarihana:',
	'OwnersRemoveCommentsInfo'	=> 'Avelao ny tompon\'ny pejy hantatana ny famamarihana ao amin\'ny pejiny.',
	'OwnersEditCategories'		=> 'Ny tompon\'ny pejy dia afaka manova ny kategorian\'ny pejy:',
	'OwnersEditCategoriesInfo'	=> 'Avelao ny tompon\'ny pejy hanova ny lisitry ny kategorian\'ny pejinao ao amin\'ny site (manampy teny, mamafa teny), izay apetraka amin\'ny pejy.',
	'TermHumanModeration'		=> 'Faharetan\'ny fitantanana olombelona:',
	'TermHumanModerationInfo'	=> 'Ny moderato dia afaka manova ny famamarihana raha tsy mihoatra ny andro voafaritra ny nahafahany (io fetra io dia tsy mihatra amin\'ny famamarihana farany amin\'ny lohateny).',

	'UserCanDeleteAccount'		=> 'Avelao ny mpampiasa hamafa ny kaontiny',

	// Security settings
	'SecuritySettingsInfo'		=> 'Ny parametra izay miantoka ny fiarovana ankapobeny ny rafitra, ny fetran\'ny fiarovana sy ny rafitra fiarovana fanampiny.',
	'SecuritySettingsUpdated'	=> 'Voaova ny fanaramana ny fiarovana',

	'AllowRegistration'			=> 'Hisoratra an-tserasera:',
	'AllowRegistrationInfo'		=> 'Sokafy ny fisoratana ny mpampiasa. Raha esorina io safidy io dia voasakana ny fisoratana malalaka, nefa ny mpitantana ny site dia mbola afaka manoratra mpampiasa.',
	'ApproveNewUser'			=> 'Ekeo ny mpampiasa vao:',
	'ApproveNewUserInfo'		=> 'Avelao ny mpitantana hanaiky ny mpampiasa rehefa misoratra. Ny mpampiasa voaekena ihany no azo iditra ao amin\'ny site.',
	'PersistentCookies'			=> 'Cookies maharitra:',
	'PersistentCookiesInfo'		=> 'Avelao ny cookies maharitra.',
	'DisableWikiName'			=> 'Esory ny WikiName:',
	'DisableWikiNameInfo'		=> 'Esory ny fampidirana obligatorina ny WikiName ho an\'ny mpampiasa. Avelao ny fisoratana ny mpampiasa amin\'ny anarana mahazatra fa tsy amin\'ny anarana CamelCase forcé (ohatra NameSurname).',
	'UsernameLength'			=> 'Lavany ny anaran\'ny mpampiasa:',
	'UsernameLengthInfo'		=> 'Ny isa ny litera farafahakeliny sy fara-fahabetsany ao amin\'ny anaran\'ny mpampiasa.',

	'EmailSection'				=> 'Mailaka',
	'AllowEmailReuse'			=> 'Avelao ny fampidirana ny adiresy mailaka:',
	'AllowEmailReuseInfo'		=> 'Ny mpampiasa samihafa dia afaka misoratra amin\'ny adiresy mailaka mitovy.',
	'EmailConfirmation'			=> 'Ento ny fanamarinana ny mailaka:',
	'EmailConfirmationInfo'		=> 'Mila manamarina ny adiresy mailaka ny mpampiasa alohan\'ny hiditra.',
	'AllowedEmailDomains'		=> 'Domaine mailaka azo alaina:',
	'AllowedEmailDomainsInfo'	=> 'Ny domaine mailaka voasoratra amin\'ny virgola, ohatra <code>example.com, local.lan</code> sns. Raha tsy voafaritra, dia azo alaina ny domaine mailaka rehetra.',
	'ForbiddenEmailDomains'		=> 'Domaine mailaka voalakana:',
	'ForbiddenEmailDomainsInfo'	=> 'Ny domaine mailaka voalakana voasoratra amin\'ny virgola, ohatra <code>example.com, local.lan</code> sns. Misy fiantraikany ihany raha foana ny lisitry ny domaine mailaka azo alaina.',

	'CaptchaSection'			=> 'CAPTCHA',
	'EnableCaptcha'				=> 'Avelao ny captcha:',
	'EnableCaptchaInfo'			=> 'Raha alefa, dia asehina ny captcha amin\'ny toe-javatra manaraka, na raha tratra ny fetran\'ny fiarovana.',
	'CaptchaComment'			=> 'Fanamarihana vao:',
	'CaptchaCommentInfo'		=> 'Ho fiarovana amin\'ny spam, ny mpampiasa tsy voasoratra dia tsy maintsy mamaly ny captcha alohan\'ny hanoratana famamarihana.',
	'CaptchaPage'				=> 'Pejy vao:',
	'CaptchaPageInfo'			=> 'Ho fiarovana amin\'ny spam, ny mpampiasa tsy voasoratra dia tsy maintsy mamaly ny captcha alohan\'ny hamorona pejy vao.',
	'CaptchaEdit'				=> 'Hanova ny pejy:',
	'CaptchaEditInfo'			=> 'Ho fiarovana amin\'ny spam, ny mpampiasa tsy voasoratra dia tsy maintsy mamaly ny captcha alohan\'ny hanova ny pejy.',
	'CaptchaRegistration'		=> 'Fisoratana:',
	'CaptchaRegistrationInfo'	=> 'Ho fiarovana amin\'ny spam, ny mpampiasa tsy voasoratra dia tsy maintsy mamaly ny captcha alohan\'ny hisoratra.',

	'TlsSection'				=> 'Fanaramana ny TLS',
	'TlsConnection'				=> 'Fifandraisana TLS:',
	'TlsConnectionInfo'			=> 'Ampiasao ny fifandraisana voatokana TLS. <span class="cite">Ampahery ny certificat TLS voalohany mba ilaina ao amin\'ny mpizara, raha tsy izany dia ho very ny fidiranao amin\'ny panelin\'ny fitantana!</span><br>Izany koa dia mamaritra raha voapetra ny Cookie Secure Flag: ny flag <code>secure</code> dia mamaritra ny tokony hisoratra ny cookies amin\'ny fifandraisana azo antoka fotsiny.',
	'TlsImplicit'				=> 'TLS obligatorina:',
	'TlsImplicitInfo'			=> 'Avelao ho tsy maintsy ny mpizara hifandray amin\'ny HTTPS. Raha najanona io safidy io, dia afaka mijery ny site ny mpizara amin\'ny lanel HTTP misokatra.',

	'HttpSecurityHeaders'		=> 'Sarlavhin\'ny Fiarovana HTTP',
	'EnableSecurityHeaders'		=> 'Avelao ny sarlavhin\'ny fiarovana:',
	'EnableSecurityHeadersinfo'	=> 'Apetra ny sarlavhin\'ny fiarovana (fanapahana ny frame, fiarovana clickjacking/XSS/CSRF). <br>Ny CSP dia mety hiteraka olana amin\'ny toe-javatra sasatra (ohatra aorian\'ny fanombohana), na raha ampiasaina ny plugin miankina amin\'ny loharano avy any ivelany tahaka ny sary na ny script. <br>Ny fanesoran\'ny Content Security Policy dia loza momba ny fiarovana!',
	'Csp'						=> 'Politikan\'ny fiarovana ny votoaty (CSP):',
	'CspInfo'					=> 'Ny fametrahamana ny CSP dia maniry ny manao ny fanapahan-kevitra momba ny politika tianao enfarina, ary ny manao ny fametrahamana azy sy ny fampiasana ny Content-Security-Policy hanorina ny politikao.',
	'PolicyModes'	=> [
		'0'		=> 'najanona',
		'1'		=> 'makina',
		'2'		=> 'manokana',
	],
	'PermissionsPolicy'			=> 'Politikan\'ny alalana:',
	'PermissionsPolicyInfo'		=> 'Ny sarlavha HTTP Permissions-Policy dia manome ny fomba hampahery na hanakana mazava ny toetra mahery vaovao amin\'ny navigateur.',
	'ReferrerPolicy'			=> 'Politikan\'ny referrer:',
	'ReferrerPolicyInfo'		=> 'Ny sarlavha HTTP Referrer-Policy dia mifehy ny angona referrer inona, alefa ao amin\'ny sarlavha Referer, izay tokony ho hita ao amin\'ny valiny.',
	'ReferrerPolicyModes'	=> [
		'0'		=> '[off]',
		'1'		=> 'no-referrer',
		'2'		=> 'no-referrer-when-downgrade',
		'3'		=> 'same-origin',
		'4'		=> 'origin',
		'5'		=> 'strict-origin',
		'6'		=> 'origin-when-cross-origin',
		'7'		=> 'strict-origin-when-cross-origin',
		'8'		=> 'unsafe-url'
	],

	'UserPasswordSection'		=> 'Faharetan\'ny Fiainana ny Password-n\'ny Mpampiasa',
	'PwdMinChars'				=> 'Lavany farafahakeliny ny password:',
	'PwdMinCharsInfo'			=> 'Ny password lava dia tsy maintsy azo antoka kokoa noho ny password fohy (ohatra 12 ka hatramin\'ny 16 litera).<br>Tsara raha ampiasaina ny teny mijoro lava noho ny password.',
	'AdminPwdMinChars'			=> 'Lavany farafahakeliny ny password-n\'ny mpitantana:',
	'AdminPwdMinCharsInfo'		=> 'Ny password lava dia tsy maintsy azo antoka kokoa noho ny password fohy (ohatra 15 ka hatramin\'ny 20 litera).<br>Tsara raha ampiasaina ny teny mijoro lava noho ny password.',
	'PwdCharComplexity'			=> 'Ny fahafahana sarotra ilaina amin\'ny password:',
	'PwdCharClasses'	=> [
		'0'		=> 'tsy voamarina',
		'1'		=> 'litera rehetra + isa',
		'2'		=> 'litera lehibe sy kely + isa',
		'3'		=> 'litera lehibe sy kely + isa + litera manokana',
	],
	'PwdUnlikeLogin'			=> 'Fahafahana sarotra fanampiny:',
	'PwdUnlikes'	=> [
		'0'		=> 'tsy voamarina',
		'1'		=> 'ny password dia tsy mitovy amin\'ny anarana fidirana',
		'2'		=> 'ny password dia tsy misy ny anaranao mpampiasa',
	],

	'LoginSection'				=> 'Hiditra',
	'MaxLoginAttempts'			=> 'Ny isa farafahabetsany ny fanandramana hiditra isaky ny anarana mpampiasa:',
	'MaxLoginAttemptsInfo'		=> 'Ny isa ny fanandramana hiditra azo alaina ho an\'ny kaonty iray alohan\'ny hisokatra ny asa anti-spambot. Manoratra 0 mba hisakana ny asa anti-spambot tsy hisokatra amin\'ny kaonty samihafa.',
	'IpLoginLimitMax'			=> 'Ny isa farafahabetsany ny fanandramana hiditra isaky ny adiresy IP:',
	'IpLoginLimitMaxInfo'		=> 'Ny fetra ny fanandramana hiditra azo alaina avy amin\'ny adiresy IP iray alohan\'ny hisokatra ny asa anti-spambot. Manoratra 0 mba hisakana ny asa anti-spambot tsy hisokatra amin\'ny alalan\'ny adiresy IP.',

	'FormsSection'				=> 'Formular',
	'FormTokenTime'				=> 'Ny fotoana farafahabetsany handefasana taratasy:',
	'FormTokenTimeInfo'			=> 'Ny fotoana tokony hiderana ny taratasy ny mpampiasa (amin\'ny segondra).<br> Mariho fa mety ho tsy mety ny taratasy raha lany ny fotoam-pidirana, na dia naoty aza.',

	'SessionLength'				=> 'Faharetan\'ny cookie ny fotoam-pidirana:',
	'SessionLengthInfo'			=> 'Ny fiainana ny cookie-n\'ny fotoam-pidirana ny mpampiasa amin\'ny alalana (amin\'ny andro).',
	'CommentDelay'				=> 'Fiarovana amin\'ny flood ny famamarihana:',
	'CommentDelayInfo'			=> 'Ny fahatarana farafahakeliny eo amin\'ny famampidirana ny famamarihana vao (amin\'ny segondra).',
	'IntercomDelay'				=> 'Fiarovana amin\'ny flood ny fifandraisan\'ny mpampiasa:',
	'IntercomDelayInfo'			=> 'Ny fahatarana farafahakeliny eo amin\'ny fandefasana hafatra manokana (amin\'ny segondra).',
	'RegistrationDelay'			=> 'Ny fetra fotoana ho an\'ny fisoratana:',
	'RegistrationDelayInfo'		=> 'Ny fetra fotoana farafahakeliny ho an\'ny fenoana ny taratasy ny fisoratana mba hanavahana ny bot sy ny olombelona (amin\'ny segondra).',

	// Formatter settings
	'FormatterSettingsInfo'		=> 'Vondrona ny parametra izay miantoka ny fanamboarana tsara ny site. Aza ovaina raha tsy mazava ny fiantraikany.',
	'FormatterSettingsUpdated'	=> 'Voaova ny fanaramana ny famoronana',

	'TextHandlerSection'		=> 'Mpikaroka ny Teny:',
	'Typografica'				=> 'Mpitsara ny tipografia:',
	'TypograficaInfo'			=> 'Raha esorina io safidy io dia hafa kokoa ny fanoratana ny famamarihana sy ny tehirizana ny pejy.',
	'Paragrafica'				=> 'Marika ny paragrafika:',
	'ParagraficaInfo'			=> 'Mitovy amin\'ny safidy teo aloha, nefa hamafa ny famintinana ny voto automatique tsy miasa (<code>{{toc}}</code>).',
	'AllowRawhtml'				=> 'Ny HTML manerana ankapobeny:',
	'AllowRawhtmlInfo'			=> 'Io safidy io dia mety ho loza amin\'ny site misokatra.',
	'SafeHtml'					=> 'Fanadiovana ny HTML:',
	'SafeHtmlInfo'				=> 'Miaro ny tehirizana ny objekta HTML loza. Tsy tena tsara ny fanesoran\'ny sivana amin\'ny site misokatra misy ny HTML support <span class="underline">tena</span> tsy fantatra!',

	'WackoFormatterSection'		=> 'Mpamorona ny Lahatsoratry ny Wiki (Wacko Formatter)',
	'X11colors'					=> 'Fampiasana ny loko X11:',
	'X11colorsInfo'				=> 'Mivelatra ny loko azo ampiasaina ho an\'ny <code>??(loko) fon??</code> sy <code>!!(loko) teny!!</code>Ny fanesoran\'ity safidy ity dia hafa kokoa ny fanoratana ny famamarihana sy ny tehirizana ny pejy.',
	'WikiLinks'					=> 'Esory ny viki havolana:',
	'WikiLinksInfo'				=> 'Manakana ny fifandraisana ho an\'ny <code>CamelCaseWords</code>: ny teny CamelCase anao dia tsy hifandray mivantana amin\'ny pejy vao intsony. Mety ho mahasoa izany raha miasa amin\'ny namespace/klastera samihafa ianao. Amin\'ny alalana dia najanona.',
	'BracketsLinks'				=> 'Esory ny fifandraisana misy brackets:',
	'BracketsLinksInfo'			=> 'Manakana ny rafitra <code>[[fifandraisana]]</code> sy <code>((fifandraisana))</code>.',
	'Formatters'				=> 'Esory ny mpamorona:',
	'FormattersInfo'			=> 'Manakana ny rafitra <code>%%kaody%%</code>, ampiasaina amin\'ny mpamamarina ny manampana.',
	'LegacyInlineCode'			=> 'Tahao ny kaody anaty',
	'LegacyInlineCodeInfo'		=> 'Tahao ny wiki markup ao anatin\'ny <code>##kaody##</code> (<span class="cite">tsy ampiasaina intsony, ho esorina</span>)',

	'DateFormatsSection'		=> 'Endrika ny Daty',
	'DateFormat'				=> 'Ny endrika ny daty:',
	'DateFormatInfo'			=> '(andro, volana, taona)',
	'TimeFormat'				=> 'Ny endrika ny ora:',
	'TimeFormatInfo'			=> '(ora, minitra)',
	'TimeFormatSeconds'			=> 'Ny endrika ny ora marina:',
	'TimeFormatSecondsInfo'		=> '(ora, minitra, segondra)',
	'NameDateMacro'				=> 'Ny endrika ny macro <code>::@::</code>:',
	'NameDateMacroInfo'			=> '(anarana, ora), ohatra <code>UserName (17.11.2016 16:48)</code>',
	'Timezone'					=> 'Faritra misarika:',
	'TimezoneInfo'				=> 'Ny faritra misarika ampiasaina amin\'ny fanehoana ny ora amin\'ny mpampiasa tsy voasoratra (mpitsidihy). Ny mpampiasa voasoratra dia afaka manova ny faritra misarika ao amin\'ny safidiny.',
	'AmericanDate'				=> 'Daty amerikana:',
	'AmericanDateInfo'			=> 'Ampiasaina ny endrika ny daty amerikana ho mahazatra amin\'ny anglisy.',

	'Canonical'					=> 'Ampiasao ny URL feno canonical:',
	'CanonicalInfo'				=> 'Ny fifandraisana rehetra dia voaforona amin\'ny endrika URL absolute %1. Tsara kokoa ny URL manatrika ny fotsian\'ny mpizara amin\'ny endrika %2.',
	'LinkTarget'				=> 'Toerana iopenahana ny fifandraisana ivelany:',
	'LinkTargetInfo'			=> 'Manokatra ny fifandraisana ivelana tsirairay ao anatin\'ny varavarankely vaovao ny navigateur. Manampy <code>target="_blank"</code> amin\'ny rafitra ny fifandraisana.',
	'Noreferrer'				=> 'noreferrer:',
	'NoreferrerInfo'			=> 'Mila ny mba tsy hisorotra ny mpizara web ny sarlavha HTTP referer raha manaraka ny mpampiasa ny fifandraisana. Manampy <code>rel="noreferrer"</code> amin\'ny rafitra ny fifandraisana.',
	'Nofollow'					=> 'nofollow:',
	'NofollowInfo'				=> 'Mampandrenesa ny motiky fikarana fa ny fifandraisana dia tsy tokony hiseho ny lahatry ny pejy tanjona ao amin\'ny index-n\'ny motiky fikarana. Manampy <code>rel="nofollow"</code> amin\'ny rafitra ny fifandraisana.',
	'UrlsUnderscores'			=> 'Ny adiresy (URL) misy underscores:',
	'UrlsUnderscoresInfo'		=> 'Ohatra, %1 dia lasa %2 amin\'ity safidy ity.',
	'ShowSpaces'				=> 'Seho ny toerana ao amin\'ny WikiName:',
	'ShowSpacesInfo'			=> 'Seho ny toerana ao amin\'ny WikiName, ohatra <code>MyName</code> asehina amin\'ny <code>My Name</code> amin\'ity safidy ity.',
	'NumerateLinks'				=> 'Lazao ny links rehetra amin\'ny fomba print:',
	'NumerateLinksInfo'			=> 'Manambatra sy manao lisitry ny links rehetra eo ambany amin\'ny fomba print amin\'ity safidy ity.',
	'YouareHereText'			=> 'Esory ary asehina vizually ny fifandraisana manodidina ny tenany:',
	'YouareHereTextInfo'		=> 'Aseho ny fifandraisana mankany amin\'ny pejy mitovy amin\'ny <code>&lt;b&gt;####&lt;/b&gt;</code>. Ny fifandraisana rehetra mankany amin\'ny tenany dia very ny formatin\'ny fifandraisana, nefa asehina amin\'ny endrika teny matevina.',

	// Pages settings
	'PagesSettingsInfo'			=> 'Ity no afaka manao na manova ny pejy fototra an\'ny rafitra ampiasaina ao amin\'ny Wiki. Iltomos, aza hadino ny mamorona na manova ny pejy mitovy ao amin\'ny Wiki araka ny safidianao eto.',
	'PagesSettingsUpdated'		=> 'Voaova ny fanaramana ny pejy fototra',

	'ListCount'					=> 'Ny isa ny element isaky ny lisitra:',
	'ListCountInfo'				=> 'Ny isa ny element asehina isaky ny lisitra ho an\'ny mpitsidihy, na ny sandan\'ny mahazatra ho an\'ny mpampiasa vao.',

	'ForumSection'				=> 'Safidy ny Forum',
	'ForumCluster'				=> 'Klasterin\'ny forum:',
	'ForumClusterInfo'			=> 'Ny klaster fototra ho an\'ny sezantra forum (amal %1).',
	'ForumTopics'				=> 'Ny isa ny lohateny isaky ny pejy:',
	'ForumTopicsInfo'			=> 'Ny isa ny lohateny asehina isaky ny pejy amin\'ny lisitry ny sezantra forum (amal %1).',
	'CommentsCount'				=> 'Ny isa ny famamarihana isaky ny pejy:',
	'CommentsCountInfo'			=> 'Ny isa ny famamarihana asehina isaky ny pejy amin\'ny lisitry ny famamarihana. Izany dia mihatra amin\'ny famamarihana rehetra ao amin\'ny site, tsy ny ao amin\'ny forum ihany.',

	'NewsSection'				=> 'Sezantra Vaovao',
	'NewsCluster'				=> 'Klaster ho an\'ny vaovao:',
	'NewsClusterInfo'			=> 'Ny klaster fototra ho an\'ny sezantra vaovao (amal %1).',
	'NewsStructure'				=> 'Ny rafitra ny klasterin\'ny vaovao:',
	'NewsStructureInfo'			=> 'Mitahiry ny lahatsoratra amin\'ny klaster ambany araka ny taona/volana na araka ny herinandro (ohatra <code>[klaster]/[taona]/[volana]</code>).',

	'LicenseSection'			=> 'Litsenziya',
	'DefaultLicense'			=> 'Litsenziya mahazatra:',
	'DefaultLicenseInfo'		=> 'Ny litsenziya izay azo zaraina ny kontentingo.',
	'EnableLicense'				=> 'Avelao ny litsenziya:',
	'EnableLicenseInfo'			=> 'Avelao mba haseho ny angona momba ny litsenziya.',
	'LicensePerPage'			=> 'Litsenziya isaky ny pejy:',
	'LicensePerPageInfo'		=> 'Avelao ny litsenziya isaky ny pejy, izay afafan\'ny tompon\'ny pejy misafidy amin\'ny fanaraman\'ny pejy.',

	'ServicePagesSection'		=> 'Pejy Fanompoana',
	'RootPage'					=> 'Pejy fototra:',
	'RootPageInfo'				=> 'Ny tegin\'ny pejy fototra anao, misokatra ho azy mivantana rehefa mitsidika ny site anao ny mpampiasa.',

	'PrivacyPage'				=> 'Politikan\'ny fahafahana:',
	'PrivacyPageInfo'			=> 'Ny pejy misy ny Politikan\'ny fahafahana an\'ny site.',

	'TermsPage'					=> 'Politika sy fepetra:',
	'TermsPageInfo'				=> 'Ny pejy misy ny fepetra an\'ny site.',

	'SearchPage'				=> 'Hikarana:',
	'SearchPageInfo'			=> 'Ny pejy misy ny taratasy hikarana (amal %1).',
	'RegistrationPage'			=> 'Fisoratana:',
	'RegistrationPageInfo'		=> 'Ny pejy ho an\'ny fisoratana ny mpampiasa vao (amal %1).',
	'LoginPage'					=> 'Fidirana ny mpampiasa:',
	'LoginPageInfo'				=> 'Ny pejy fidirana ao amin\'ny site (amal %1).',
	'SettingsPage'				=> 'Fanaramana ny Mpampiasa:',
	'SettingsPageInfo'			=> 'Ny pejy hanamboatra ny profilin\'ny mpampiasa (amal %1).',
	'PasswordPage'				=> 'Hanova ny Password:',
	'PasswordPageInfo'			=> 'Ny pejy misy ny taratasy hanova / hahita ny password-n\'ny mpampiasa (amal %1).',
	'UsersPage'					=> 'Lisitry ny mpampiasa:',
	'UsersPageInfo'				=> 'Ny pejy misy ny lisitry ny mpampiasa voasoratra (amal %1).',
	'CategoryPage'				=> 'Kategoriya:',
	'CategoryPageInfo'			=> 'Ny pejy misy ny lisitry ny pejy voakategoriana (amal %1).',
	'GroupsPage'				=> 'Vondrona:',
	'GroupsPageInfo'			=> 'Ny pejy misy ny lisitry ny vondrona miasa (amal %1).',
	'WhatsNewPage'				=> 'Vaovao:',
	'WhatsNewPageInfo'			=> 'Ny pejy misy ny lisitry ny pejy vao, voafafa na voaova, ny biriktmal vao ary ny famamarihana. (amal %1).',
	'ChangesPage'				=> 'Fiovanana farany:',
	'ChangesPageInfo'			=> 'Ny pejy misy ny lisitry ny pejy nohaovina farany (amal %1).',
	'CommentsPage'				=> 'Fanamarihana farany:',
	'CommentsPageInfo'			=> 'Ny pejy misy ny lisitry ny famamarihana farany ao amin\'ny pejy (amal %1).',
	'RemovalsPage'				=> 'Pejy voafafa:',
	'RemovalsPageInfo'			=> 'Ny pejy misy ny lisitry ny pejy voafafa tsy nanay (amal %1).',
	'WantedPage'				=> 'Pejy ilaina:',
	'WantedPageInfo'			=> 'Ny pejy misy ny lisitry ny pejy tsy misy nefa voantso (amal %1).',
	'OrphanedPage'				=> 'Pejy mangingina:',
	'OrphanedPageInfo'			=> 'Ny pejy misy ny lisitry ny pejy misy nefa tsy mifandray amin\'ny pejy hafa amin\'ny alalan\'ny fifandraisana (amal %1).',
	'SandboxPage'				=> 'Sehatra fanandramana:',
	'SandboxPageInfo'			=> 'Ny pejy izay afahan\'ny mpampiasa mandray fanatanterahana ny fahaizany amin\'ny wiki markup.',
	'HelpPage'					=> 'Torohevitra:',
	'HelpPageInfo'				=> 'Ny sezantra ny torolàlana momba ny fampiasana ny fitaovana ny site.',
	'IndexPage'					=> 'Indeksy:',
	'IndexPageInfo'				=> 'Ny pejy misy ny lisitry ny pejy rehetra (amal %1).',
	'RandomPage'				=> 'Tsy voamin\'ny antso:',
	'RandomPageInfo'			=> 'Man loads ny pejy tsy voamin\'ny antso (amal %1).',


	// Notification settings
	'NotificationSettingsInfo'	=> 'Ny parametra ho an\'ny fampandrenesana ny rafitra.',
	'NotificationSettingsUpdated'	=> 'Voaova ny fanaramana ny fampandrenesana',

	'EmailNotification'			=> 'Fampandrenesana amin\'ny mailaka:',
	'EmailNotificationInfo'		=> 'Avelao ny fampandrenesana amin\'ny mailaka. Apetra ny Alefa mba hanampy ny fampandrenesana amin\'ny mailaka, ny Najanona mba hanakana azy. Mariho fa ny fanakana ny fampandrenesana amin\'ny mailaka dia tsy manampy ny mailaka alefa ao amin\'ny fisoratana ny mpampiasa.',
	'Autosubscribe'				=> 'Fisoratana ho azy:',
	'AutosubscribeInfo'			=> 'Fampandrenesana ho azy ny tompon\'ny pejy momba ny fiovanana ny pejy.',

	'NotificationSection'		=> 'Fanaramana Mahazatra ny Fampandrenesana ny Mpampiasa',
	'NotifyPageEdit'			=> 'Fampandrenesana ny fanovana ny pejy:',
	'NotifyPageEditInfo'		=> 'Miandry - Ny fampandrenesana amin\'ny mailaka dia alefa ihany amin\'ny fiovanana voalohany mandra tsy mitsidika ny pejy indray ny mpampiasa.',
	'NotifyMinorEdit'			=> 'Fampandrenesana ny fanovana kely:',
	'NotifyMinorEditInfo'		=> 'Alefina ny fampandrenesana koa amin\'ny fanovana kely.',
	'NotifyNewComment'			=> 'Fampandrenesana ny famamarihana vao:',
	'NotifyNewCommentInfo'		=> 'Miandry - Ny fampandrenesana amin\'ny mailaka dia alefa ihany amin\'ny famamarihana voalohany mandra tsy mitsidika ny pejy indray ny mpampiasa.',

	'NotifyUserAccount'			=> 'Fampandrenesana ny kaontin\'ny mpampiasa vao:',
	'NotifyUserAccountInfo'		=> 'Ho ogoa antso ny mpitantana rehefa voaforona ny kaontin\'ny mpampiasa vao amin\'ny alalan\'ny taratasy fisoratana.',
	'NotifyUpload'				=> 'Fampandrenesana ny fampidirana ny fichier:',
	'NotifyUploadInfo'			=> 'Ho ogoa antso ny moderato rehefa ampidirina ny fichier.',

	'PersonalMessagesSection'	=> 'Hafatra Manokana',
	'AllowIntercomDefault'		=> 'Avelao ny fifandraisan\'ny mpampiasa:',
	'AllowIntercomDefaultInfo'	=> 'Ny fanalehana io safidy io dia mamela ny mpampiasa hafa handefa hafatra manokana ho amin\'ny adiresy mailaka-n\'ny mpandray nefa tsy ny mamitaka ny adiresy.',
	'AllowMassemailDefault'		=> 'Avelao ny massa mailaka:',
	'AllowMassemailDefaultInfo'	=> 'Ny hafatra ihany no alefa ho an\'ireo mpampiasa nampitondra ny mpitantana hitondra azy momba ny angona azy.',

	// Resync settings
	'Synchronize'				=> 'Hanaraha-maso',
	'UserStatsSynched'			=> 'Voanarahamaso ny statistikan\'ny mpampiasa.',
	'PageStatsSynched'			=> 'Voanarahamaso ny statistikan\'ny pejy.',
	'FeedsUpdated'				=> 'Voaova ny oqim RSS.',
	'SiteMapCreated'			=> 'Voaforona soa aman-tsara ny dikan-teny vaovao ny sari-tany ny site.',
	'ParseNextBatch'			=> 'Tahao ny partiely manaraka ny pejy:',
	'WikiLinksRestored'			=> 'Voa averina ny viki havolana.',

	'LogUserStatsSynched'		=> 'Voanarahamaso ny statistikan\'ny mpampiasa',
	'LogPageStatsSynched'		=> 'Voanarahamaso ny statistikan\'ny pejy',
	'LogFeedsUpdated'			=> 'Voanarahamaso ny oqim RSS',
	'LogPageBodySynched'		=> 'Nohavaozina ny votoatin\'ny pejy sy ny fifandraisana',

	'UserStats'					=> 'Statistikan\'ny mpampiasa',
	'UserStatsInfo'				=> 'Ny statistikan\'ny mpampiasa (isa ny famamarihana, ny pejy tompony, ny dikan-teny sy ny fichiers) dia mety hafa amin\'ny angona tena izany amin\'ny toe-javatra sasatra. <br>Ny asa ity dia mamela ny fanavaozana ny statistika mba hanaraka ny angona tena izany ao amin\'ny masybazy data.',
	'PageStats'					=> 'Statistikan\'ny pejy',
	'PageStatsInfo'				=> 'Ny statistikan\'ny pejy (isa ny famamarihana, ny fichiers sy ny dikan-teny) dia mety hafa amin\'ny angona tena izany amin\'ny toe-javatra sasatra. <br>Ny asa ity dia mamela ny fanavaozana ny statistika mba hanaraka ny angona tena izany ao amin\'ny masybazy data.',

	'AttachmentsInfo'			=> 'Manavao ny hash-n\'ny fichier ho an\'ny biriktmal rehetra ao amin\'ny masybazy data.',
	'AttachmentsSynched'		=> 'Nohavaozina ny hash-n\'ny biriktmal rehetra',
	'LogAttachmentsSynched'		=> 'Nohavaozina ny hash-n\'ny biriktmal rehetra',

	'Feeds'						=> 'Oqim',
	'FeedsInfo'					=> 'Raha ovaina mivantana ny pejy ao amin\'ny masybazy data, dia mety tsy hiseho ny fiovanana ny votoatin\'ny oqim RSS. <br>Ny funksy ity dia manaraha-maso ny kanaly RSS amin\'ny ny mason\'ny masybazy data.',
	'XmlSiteMap'				=> 'Sitemap XML',
	'XmlSiteMapInfo'			=> 'Ny funksy ity dia manaraha-maso ny XML-Sitemap amin\'ny ny mason\'ny masybazy data.',
	'XmlSiteMapPeriod'			=> 'Vanimpotoana %1 andro. Voasoratra farany %2.',
	'XmlSiteMapView'			=> 'Seho ny Sitemap ao anatin\'ny varavarankely vaovao.',

	'ReparseBody'				=> 'Tahao ny pejy rehetra indray',
	'ReparseBodyInfo'			=> 'Manadio ny <code>body_r</code> ao amin\'ny jedika ny pejy, ka mba ho voaray indray ny pejy tsirairay rehefa asehina indray. Mety ho mahasoa izany raha ovaina ny mpamorona na ny domenin\'ny wikin\'nao.',
	'PreparsedBodyPurged'		=> 'Voadio ny saha <code>body_r</code> ao amin\'ny jedika ny pejy.',

	'WikiLinksResync'			=> 'Viki havolana',
	'WikiLinksResyncInfo'		=> 'Manao ny fanavaozana ny famonana ho an\'ny fifandraisana rehetra ao amin\'ny site ary mamerina ny votoatin\'ny jedika <code>page_link</code> sy <code>file_link</code> raha simba na nifindra (izany dia mety maharitra).',
	'RecompilePage'				=> 'Manamboatra ny pejy rehetra indray (tena mora)',
	'ResyncOptions'				=> 'Safidy fanampiny',
	'RecompilePageLimit'		=> 'Ny isa ny pejy hasaozina indray miaraka.',

	// Email settings
	'EmaiSettingsInfo'			=> 'Io angona io dia ampiasaina rehefa mandefa mailaka amin\'ny mpampiasa ny motera. Iltomos, ataovy mazava ny adiresy mailaka nampidirinao dia marina, satria ny hafatra tsy tonga na tsy azo alefa dia mety alefa amin\'io adiresy io. Raha tsy manome serivisy mailaka voajanahary (PHP) ny mpizarao, dia afaka mandefa hafatra mivantana amin\'ny SMTP. Izany dia mila ny adiresin\'ny server mety (raha ilaina, mahaatra ny mpizarao). Raha mila autentifikasyon ny server (ary ihany raha ilaina), ampidiro ny anarana, ny password ary ny fomba autentifikasyon ilaina.',

	'EmailSettingsUpdated'		=> 'Voaova ny fanaramana ny mailaka',

	'EmailFunctionName'			=> 'Anaran\'ny funksy mailaka:',
	'EmailFunctionNameInfo'		=> 'Ny funksy mailaka ampiasaina handefasana ny mailaka amin\'ny alalan\'ny PHP.',
	'UseSmtpInfo'				=> 'Safidio ny <code>SMTP</code> raha tianao, na tsy maintsy, mandefa mailaka amin\'ny alalan\'ny server voalaza fa tsy amin\'ny funksy mailaka lokal.',

	'EnableEmail'				=> 'Avelao ny mailaka:',
	'EnableEmailInfo'			=> 'Avelao ny fandefasana ny mailaka.',

	'EmailIdentitySettings'		=> 'Identitan\'ny Mailaka-n\'ny Vebsite',
	'FromEmailName'				=> 'Anaran\'ny mpandefa:',
	'FromEmailNameInfo'			=> 'Ny anaran\'ny mpandefa ampiasaina amin\'ny sarlavha <code>From:</code> ho an\'ny fampandrenesana mailaka rehetra alefa avy amin\'ny site.',
	'EmailSubjectPrefix'		=> 'Prefix-n\'ny lohateny:',
	'EmailSubjectPrefixInfo'	=> 'Prefix-n\'ny lohateny mailaka hafa, ohatra <code>[Prefix] Lohateny</code>. Raha tsy voafaritra, ny prefix mahazatra dia Anaran\'ny site: %1.',

	'NoReplyEmail'				=> 'Adiresy tsy mamaly:',
	'NoReplyEmailInfo'			=> 'Io adiresy io, ohatra <code>noreply@example.com</code>, dia hiseho amin\'ny saha <code>From:</code> ny adiresy mailaka-n\'ny fampandrenesana mailaka rehetra alefa avy amin\'ny site.',
	'AdminEmail'				=> 'Mailaka-n\'ny tompon\'ny site:',
	'AdminEmailInfo'			=> 'Io adiresy io dia ampiasaina ho an\'ny zavatra fitantanana, ohatra ny fampandrenesana ny mpampiasa vao.',
	'AbuseEmail'				=> 'Mailaka-n\'ny serivisy abuse:',
	'AbuseEmailInfo'			=> 'Adiresy ho an\'ny fangatahana momba ny zavatra haingana: fisoratana amin\'ny mailaka ivelany, sns. Mety ho mitovy amin\'ny mailaka-n\'ny tompon\'ny site.',

	'SendTestEmail'				=> 'Alefaso ny mailaka fanandramana',
	'SendTestEmailInfo'			=> 'Hampiditra ny mailaka fanandramana ho amin\'ny adiresy voafaritra ao amin\'ny kaontinao.',
	'TestEmailSubject'			=> 'Voaforona ny wikin\'nao mba handefa mailaka',
	'TestEmailBody'				=> 'Raha mahazo ity mailaka ity ianao, dia voaforona ny wikin\'nao mba handefa mailaka.',
	'TestEmailMessage'			=> 'Nalefa ny mailaka fanandramana.<br>Raha tsy mahazo azy ianao, dia jereo ny fanaramana ny mailaka anao.',

	'SmtpSettings'				=> 'Fanaramana ny SMTP',
	'SmtpAutoTls'				=> 'TLS araka ny safidy:',
	'SmtpAutoTlsInfo'			=> 'Mampiasa ny fandrosoana arahoana, raha hitany fa ny server dia manolotra ny fandrosoana TLS (rehefa mifandray amin\'ny server ianao), na dia tsy napetraka ny fomba fifandraisana ho an\'ny <code>SMTPSecure</code> aza.',
	'SmtpConnectionMode'		=> 'Fomba fifandraisana ho an\'ny SMTP:',
	'SmtpConnectionModeInfo'	=> 'Ampiasaina ihany raha ilaina ny anarana sy ny password. Anontanio ny mpizarao raha tsy fantatrao ny fomba ampiasaina.',
	'SmtpPassword'				=> 'Password-n\'ny SMTP:',
	'SmtpPasswordInfo'			=> 'Ampidiro ny password ihany raha ilain\'ny server SMTP anao.<br><em><strong>Fampitandremana:</strong> ity password ity dia tehirizina amin\'ny endrika mazava ao amin\'ny masybazy data, hita amin\'ny rehetra izay afaka miditra amin\'ny masybazy data anao na afaka jereo ity pejy fandefasana ity.</em>',
	'SmtpPort'					=> 'Laharana ny port-n\'ny server SMTP:',
	'SmtpPortInfo'				=> 'Ovay ihany raha fantatrao fa ny server SMTP anao dia amin\'ny port hafa. <br>(default: <code>tls</code> amin\'ny port 587 (na mety 25) ary <code>ssl</code> amin\'ny port 465).',
	'SmtpServer'				=> 'Adiresy ny server SMTP:',
	'SmtpServerInfo'			=> 'Tandremana fa tsy maintsy manome ny protocol ampiasain\'ny server anao. Raha ampiasainao ny SSL, dia tokony ho <code>ssl://mail.example.com</code>.',
	'SmtpUsername'				=> 'Anaran\'ny SMTP:',
	'SmtpUsernameInfo'			=> 'Ampidiro ny anarana ihany raha ilain\'ny server SMTP anao.',

	// Upload settings
	'UploadSettingsInfo'		=> 'Eto no afaka manao ny fandefasana fototra ny biriktmal sy ny kategori manokana mifandray amin\'izany.',
	'UploadSettingsUpdated'		=> 'Voaova ny fandefasana ny fampidirana',

	'FileUploadsSection'		=> 'Fampidirana ny Fichiers',
	'RegisteredUsers'			=> 'mpampiasa voasoratra',
	'RightToUpload'				=> 'Alalana hanampiditra fichier:',
	'RightToUploadInfo'			=> 'Ny <code>admins</code> dia midika fa ny mpampiasa ao amin\'ny vondron\'ny mpitantana ihany no afaka manampiditra fichier. Ny <code>1</code> dia midika fa misokatra ny fampidirana ho an\'ny mpampiasa voasoratra. Ny <code>0</code> dia midika fa tsy misokatra ny fampidirana.',
	'UploadMaxFilesize'			=> 'Habe faratambana ny fichier:',
	'UploadMaxFilesizeInfo'		=> 'Ny habe faratambana ny fichier tsirairay. Raha ny sandany dia 0, ny habe faratambana azo ampidirina dia voafetra ihany amin\'ny fandefasana ny PHP anao.',
	'UploadQuota'				=> 'Karazana mitambana ny biriktmal:',
	'UploadQuotaInfo'			=> 'Ny toerana tehirizana tena azo ampiasaina ho an\'ny biriktmal manontolo, ny <code>0</code> dia midika fa tsy voafetra. %1 nampiasaina.',
	'UploadQuotaUser'			=> 'Karazana mitambana ny tehirizana isaky ny mpampiasa:',
	'UploadQuotaUserInfo'		=> 'Fetra amin\'ny karazana mitambana ny tehirizana azo ampidirina amin\'ny mpampiasa iray, ny <code>0</code> dia midika fa tsy voafetra.',

	'FileTypes'					=> 'Karazana ny Fichiers',
	'UploadOnlyImages'			=> 'Avelao ny fampidirana ny sary ihany:',
	'UploadOnlyImagesInfo'		=> 'Avelao ny fampidirana ny fichier sary eo amin\'ny pejy ihany.',
	'AllowedUploadExts'			=> 'Karazana ny fichiers azo alaina:',
	'AllowedUploadExtsInfo'		=> 'Ny extension azo alaina ho an\'ny fampidirana ny fichiers, misaraka amin\'ny virgola (ohatra, <code>png, ogg, mp4</code>); raha tsy izany, ny extension rehetra dia azo alaina.<br>Tokony hampitohy ny extension azo alaina hatramin\'ny ilaina fotsiny ho an\'ny fomba ampiasain\'ny site anao.',
	'CheckMimetype'				=> 'Hamaky ny MIME type:',
	'CheckMimetypeInfo'			=> 'Ny navigateur sasatra dia ho azo folahana ny hoe MIME type diso ny fichiers nampidirina. Ity safidy ity dia miampita ny filahana ny fichiers toy izany.',
	'SvgSanitizer'				=> 'Manadio ny SVG:',
	'SvgSanitizerInfo'			=> 'Ity dia mampita ny fadioana ny fichiers SVG mba tsy hisy fahalemena SVG/XML azo ampidirina.',
	'TranslitFileName'			=> 'Hanoratra ny anaran\'ny fichier amin\'ny endrika hafa:',
	'TranslitFileNameInfo'		=> 'Raha azo atao ary tsy ilaina ny litera Unicode, dia tsara raha ny anaran\'ny fichier ihany no ampiasaina.',
	'TranslitCaseFolding'		=> 'Hampiditra ny anaran\'ny fichier amin\'ny litera kely:',
	'TranslitCaseFoldingInfo'	=> 'Ity safidy ity dia mihetsika ihany raha miasa ny fanoratana amin\'ny endrika hafa.',

	'Thumbnails'				=> 'Sary kely',
	'CreateThumbnail'			=> 'Hamorona sary kely:',
	'CreateThumbnailInfo'		=> 'Hamorona sary kely amin\'ny toe-javatra rehetra azo atao.',
	'ImageQuality'				=> 'Safidy ny kalita-n\'ny sary:',
	'ImageQualityInfo'			=> 'Ny kalita rehefa manao sary kely. Ny safidy mifidy ny sandan\'ny codec tsirairay ka mitovy ny traikefa.',
	'MaxImageArea'				=> 'Faratambany ny velon\'ny sary:',
	'MaxImageAreaInfo'			=> 'Ny isa faratambana ny pixel tsy maintsy manana ny sary fototra. Ity dia manafaka ny fampiasana mema rehefa manangona ny sary.<br>Ny <code>-1</code> dia midika fa tsy hamaky ny habe ny sary alohan\'ny hanandrana ny manao sary kely azy. Ny <code>0</code> dia midika fa hanao ny sandany ho azy manokana.',
	'MaxThumbWidth'				=> 'Lavan\'ny sary kely faratambana amin\'ny pixel:',
	'MaxThumbWidthInfo'			=> 'Ny sary kely voaforona dia tsy hihoatra ny lavana voafaritra eto.',
	'MinThumbFilesize'			=> 'Habe kely indrindra ny fichier sary kely:',
	'MinThumbFilesizeInfo'		=> 'Aza mamorona sary kely ho an\'ny sary kely kokoa noho izany.',
	'MaxImageWidth'				=> 'Fetra ny hatefan\'ny sary eo amin\'ny pejy:',
	'MaxImageWidthInfo'			=> 'Ny lavany faratambana tsy maintsy manana ny sary eo amin\'ny pejy, raha tsy izany dia sary kely noforona.',

	// Deleted module
	'DeletedObjectsInfo'		=> "Lisitry ny pejy, dikan-teny sy fichiers voafafa.\n										Esory na averino ny pejy, dikan-teny na fichiers avy amin'ny masybazy data rehefa manindry ny fifandraisana <em>Esory</em>\n											or <em>Averino</em> amin'ny andalana mifandray. (Aza matetika, tsy misy fanamarinana fafahana!)",

	// Filter module
	'FilterSettingsInfo'		=> 'Ny teny hofahana arahoana amin\'ny Wiki anao.',
	'FilterSettingsUpdated'		=> 'Voaova ny fandefasana ny sivana ny spam',

	'WordCensoringSection'		=> 'Fofahana ny Teny',
	'SPAMFilter'				=> 'Sivana ny spam:',
	'SPAMFilterInfo'			=> 'Mampiasa ny sivana ny spam',
	'WordList'					=> 'Lisitry ny teny:',
	'WordListInfo'				=> 'Ny teny na ny fehezanteny <code>fragment</code> hofahana (ny iray isaky ny andalana)',

	// Log module
	'LogFilterTip'				=> 'Sivano ny firaketana araka ny fitsipiky:',
	'LogAdvancedFilter'			=> 'Sivana lava',
	'LogLevel'					=> 'Ambaratonga',
	'LogLevelFilters'	=> [
		'1'		=> 'tsy ambany noho',
		'2'		=> 'tsy ambony noho',
		'3'		=> 'mitovy',
	],
	'LogDate'					=> 'Daty',
	'LogEvent'					=> 'Firaketana',
	'LogUsername'				=> 'Anaran\'ny mpampiasa',
	'LogLevels'	=> [
		'1'		=> 'nenjehina',
		'2'		=> 'ambony indrindra',
		'3'		=> 'ambony',
		'4'		=> 'antonony',
		'5'		=> 'ambany',
		'6'		=> 'ambany indrindra',
		'7'		=> 'fanadihadiana',
	],

	'LogCollapse'        => 'Folding',
	'LogExpand'          => 'Expansion',
	'LogType'              => 'Karazana',
	'LogSearch'            => 'Hikarana',
	'LogSearchPlaceholder' => 'hikarana ny hafatra...',
	'LogUserId'            => 'ID-n\'ny mpampiasa',
	'LogExactMatch'        => 'fitoviana tanteraka',
	'LogFrom'              => 'Avy amin\'ny',
	'LogTo'                => 'Hany amin\'ny',
	'LogSupportKey'        => 'Lohano ny fanohanana',
	'LogContext'           => 'Tontolon-kevitra',
	'LogTarget'            => 'Tanjona',
	'LogUserAgent'         => 'User-Agent',
	'LogReferer'           => 'Referer',
	'LogTotal'             => 'Totaly',
	'LogFilteredBy'        => 'Voasivana amin\'ny',
	'LogClearFilter'       => 'Hadio ny sivana',
	'LogActions'           => 'Asa',
	'LogDelete'            => 'Hamafa',
	'LogDeleteConfirm'     => 'Hamafa ve ity andalana firaketana ity?',
	'LogDeleteSelected'    => 'Hamafa ny voafidy',
	'LogBulkAction'        => '— asa maro —',
	'LogApply'             => 'Ampiharo',
	'LogExportCSV'         => 'Hamorona CSV',
	'LogExportJSON'        => 'Hamorona JSON',
	'LogPurged'            => 'Voafafa ny tabelin\'ny firaketana.',
	'LogPurgedFiltered'     => 'Voafafa ny %1 andalana firaketana araka ny sivana.',
	'LogDeleted'           => 'Voafafa ny andalana firaketana.',
	'LogDeletedBulk'        => 'Voafafa ny %1 andalana firaketana.',
	'LogPurgeSection'      => 'Asa manapaka',
	'LogPurgeWarning'      => 'Misy %1 andalana mitovy amin\'ny endrika ankehitriny. Ampiasao am-paharetana.',
	'LogPurgeConfirm'      => 'Mazava ny fa hamafa tanteraka ny andalana firaketana aho',
	'LogPurgeFiltered'     => 'Hadio ny rehetra mety amin\'ny sivana',
	'LogPurgeFilteredConfirm' => 'Hamafa ve ny andalana rehetra mety amin\'ny sivana ankehitriny? Tsy azo averina.',
	'LogPurgeAll'          => 'Hadio NY REHETRA ny firaketana',
	'LogPurgeAllConfirm'   => 'Hamafa ve NY ANDALANA REHETRA ao amin\'ny masybazy data? Tsy azo averina.',
	'LogFindRelated'       => 'Hitady ny andalana mifandray',
	'LogNoMatch'           => 'Tsy misy andalana firaketana mety amin\'ny sivana ankehitriny.',

	'LogMarkAll'                => 'Hamark ny andalana rehetra amin\'ity pejy ity',
	'LogMarkNone'               => 'Hamaisaka ny markin\'ny andalana rehetra',
	'LogSelectRow'              => 'Safidio ny andalana',

	// Massemail module
	'MassemailInfo'				=> 'Eto no afaka mandefa mailaka hafatra na (1) amin\'ny mpampiasa anao rehetra na (2) amin\'ny mpampiasa rehetra ao amin\'ny vondrona manokana izay nampiasa ny fandraisana mailaka anjely. Ho alefa ny mailaka ho amin\'ny adiresy mailaka-n\'ny fitantana nampidirina, miaraka amin\'ny kopia mangina (BCC) alefa ho amin\'ny mpandray rehetra. Ny safidy mahazatra dia ny manampy ny mpandray 20 farafahabetsany amin\'ny mailaka toy izany. Raha mihoatra ny 20 ny mpandray, dia hasy mailaka fanampiny. Raha mandefa mailaka any amin\'ny vondrona manan-karena, miandria tsara aorian\'ny nanindryna ny pejy ary aza mijanona ny pejy eo anelanelan\'ny fotoana. Araka ny normaly ny mailaka anjely dia mety maharitra. Hampandrenesana anao ny script rehefa vita.',
	'LogMassemail'				=> 'Nandefa mailaka anjely %1 ny vondrona / mpampiasa ',
	'MassemailSend'				=> 'Handefa mailaka anjely',

	'NoEmailMessage'			=> 'Tsy maintsy manoratra hafatra ianao.',
	'NoEmailSubject'			=> 'Tsy maintsy manondro lohateny ny hafatra ianao.',
	'NoEmailRecipient'			=> 'Tsy maintsy manondro mpampiasa na vondrona mpampiasa farafahakeliny ianao.',

	'MassemailSection'			=> 'Mailaka anjely',
	'MessageSubject'			=> 'Lohateny:',
	'MessageSubjectInfo'		=> '',
	'YourMessage'				=> 'Ny hafatrao:',
	'YourMessageInfo'			=> 'Tandremana fa ny endrika mazava ihany no azo soratana. Ho esory ny markup rehetra alohan\'ny handefasana.',

	'NoUser'					=> 'Tsy misy mpampiasa',
	'NoUserGroup'				=> 'Tsy misy vondrona mpampiasa',

	'SendToGroup'				=> 'Handefa amin\'ny vondrona:',
	'SendToUser'				=> 'Handefa amin\'ny mpampiasa:',
	'SendToUserInfo'			=> 'Ny mpampiasa izay manaiky ny mpitantana handefa hafatra momba azy ihany no mahazo ny mailaka anjely. Io safidy io dia hita ao amin\'ny safidiny eo amin\'ny Fampandrenesana.',

	// System message module
	'SystemMessageInfo'			=> '',
	'SysMsgUpdated'				=> 'Voaova ny hafatra an\'ny rafitra',

	'SysMsgSection'				=> 'Hafatra an\'ny Rafitra',
	'SysMsg'					=> 'Hafatra an\'ny rafitra:',
	'SysMsgInfo'				=> 'Ny teny eto',

	'SysMsgType'				=> 'Karazana:',
	'SysMsgTypeInfo'			=> 'Karazana ny hafatra (CSS).',
	'SysMsgAudience'			=> 'Mpihaino:',
	'SysMsgAudienceInfo'		=> 'Ireo hasehona ny hafatra an\'ny rafitra.',
	'EnableSysMsg'				=> 'Avelao ny hafatra an\'ny rafitra:',
	'EnableSysMsgInfo'			=> 'Seho ny hafatra an\'ny rafitra.',

	// User approval module
	'ApproveNotExists'			=> 'Safidio mpampiasa farafahakeliny amin\'ny bokiny ny Safidy.',

	'LogUserApproved'			=> 'Voaekena ny mpampiasa ##%1##',
	'LogUserBlocked'			=> 'Voasakana ny mpampiasa ##%1##',
	'LogUserDeleted'			=> 'Voafafa ny mpampiasa ##%1## avy amin\'ny masybazy data',
	'LogUserCreated'			=> 'Voaforona mpampiasa vaovao ##%1##',
	'LogUserUpdated'			=> 'Voaova ny mpampiasa ##%1##',
	'LogUserPasswordReset'		=> 'Voa resets ny password-n\'ny mpampiasa ##%1##',

	'UserApproveInfo'			=> 'Ekeo ny mpampiasa vao alohan\'ny ahafahany hiditra amin\'ny site.',
	'Approve'					=> 'Ekeo',
	'Deny'						=> 'Tsy ekena',
	'Pending'					=> 'Mbola andrasana',
	'Approved'					=> 'Voaekena',
	'Denied'					=> 'Nonoina',

	// DB Backup module
	'BackupStructure'			=> 'Rafitra',
	'BackupData'				=> 'Angona',
	'BackupFolder'				=> 'Folder',
	'BackupTable'				=> 'Jedika',
	'BackupCluster'				=> 'Klaster:',
	'BackupFiles'				=> 'Fichiers',
	'BackupNote'				=> 'Fanamarihana:',
	'BackupSettings'			=> 'Lazao ny fomba fanatrehana tianao ho an\'ny backup.<br>Ny klaster fototra dia tsy manampy ny backup-n\'ny fichiers ankapobeny sy ny fichiers cache (raha voafidy, dia tehirizina manontolo foana).<br><br><strong>Fampitandremana</strong>: mba tsy ho very ny angona avy amin\'ny masybazy data rehefa manondro ny klaster fototra, ny jedika avy amin\'ity backup ity dia tsy zaraina amin\'ny rafitra vaovao, toy ny rehefa backup ny rafitry ny jedika ihany nefa tsy tehirizina ny angona. Mba hanova ny jedika manontolo amin\'ny endrika ny backup, tsy maintsy manao ny <em> backup-n\'ny masybazy data manontolo (rafitra sy angona) tsy manondro ny klaster</em>.',
	'BackupCompleted'			=> 'Vita ny backup sy ny fandefasana.<br>Ny fichiers ny pakeja backup dia tehirizina ao amin\'ny folder %1.<br>Ny fandefasana azy dia atao amin\'ny FTP (tehirizo ny rafitra ny folder sy ny anaran\'ny fichiers rehefa mandika).<br> Mba averina ny backup na hesorina ny pakeja, midia ao amin\'ny <a href="%2">Averina ny masybazy data</a>.',
	'LogSavedBackup'			=> 'Voatahiry ny backup-n\'ny masybazy data ##%1##',
	'Backup'					=> 'Backup',
	'CantReadFile'				=> 'Tsy azo vakiana ny fichier %1.',

	// DB Restore module
	'RestoreInfo'				=> 'Afaka averina ny pakeja backup rehetra hita, na esorina avy amin\'ny serveur.',
	'ConfirmDbRestore'			=> 'Haverina ve ny backup %1?',
	'ConfirmDbRestoreInfo'		=> 'Andramo, mety maharitra ity.',
	'RestoreWrongVersion'		=> 'Dikan-tenin\'ny WackoWiki diso!',
	'DirectoryNotExecutable'	=> 'Tsy azo atao azo ny folder %1.',
	'BackupDelete'				=> 'Tena te hesorina ve ny backup %1?',
	'BackupDeleteInfo'			=> '',
	'RestoreOptions'			=> 'Safidy fanampiny ho an\'ny famerenana:',
	'RestoreOptionsInfo'		=> '* Mialohan\'ny famerenana ny <strong>backup-n\'ny klaster</strong>, ny jedika tanjona dia tsy voafafa (mba tsy ho very ny angona avy amin\'ny klaster tsy voabackup). Ka ny rekorda mitovy dia hiseho mandritra ny famerenana. Amin\'ny fomba mahazatra, ny rehetra dia soloina amin\'ny rekorda avy amin\'ny backup (amin\'ny SQL <code>REPLACE</code>), nefa raha voamarina ity boaty ity, ny rehetra mitovy dia tsy lasa (ny sandan\'ny rekorda ankehitriny no tehirizina), ary ny rekorda misy lakile vaovao ihany no ampidirina amin\'ny jedika (SQL <code>INSERT IGNORE</code>).<br><strong>Fanamarihana</strong>: rehefa averina ny backup manontolo ny site, ity safidy ity dia tsy manana ny lanjany.<br><br>** Raha misy ny fichiers-n\'ny mpampiasa ao amin\'ny backup (ankapobeny sy isaky ny pejy, fichiers cache, sns.), amin\'ny fomba mahazatra dia soloina ny fichiers efa misy amin\'ny anarana mitovy ary apetraka amin\'ny folder mitovy rehefa averina. Ity safidy ity dia mamela ny mitahiry ny kopia ankehitriny ny fichiers ary mamerina avy amin\'ny backup ny fichiers vaovao ihany (tsy misy amin\'ny serveur).',
	'IgnoreDuplicatedKeysNr'	=> 'Aza soloina ny lakile mitovy amin\'ny jedika (tsy soloina)',
	'IgnoreSameFiles'			=> 'Aza soloina ny fichiers mitovy (tsy voasoratra)',
	'NoBackupsAvailable'		=> 'Tsy misy backup.',
	'BackupEntireSite'			=> 'Ny site manontolo',
	'BackupRestored'			=> 'Voaverina ny backup, ny famintinana dia misy manaraka. Mba hesorina ity pakeja backup ity, tsindrina',
	'BackupRemoved'				=> 'Voafafa soa aman-tsara ny backup voafidy.',
	'LogRemovedBackup'			=> 'Voafafa ny backup-n\'ny masybazy data ##%1##',

	'DbEngineInvalid'			=> 'Motera ny masybazy data diso, mila %1',
	'RestoreStarted'			=> 'Nohetsika ny famerenana',
	'RestoreParameters'			=> 'Ampiasaina ny parametra',
	'IgnoreDuplicatedKeys'		=> 'Aza soloina ny lakile mitovy',
	'IgnoreDuplicatedFiles'		=> 'Aza soloina ny fichiers mitovy',
	'SavedCluster'				=> 'Voatahiry ny klaster',
	'DataProtection'			=> 'Fiarovana ny angona - %1 tsy voampidirina',
	'AssumeDropTable'			=> 'Ekeo ny %1',
	'RestoreSQLiteDatabase'		=> 'Mamerina ny masybazy data SQLite',
	'SQLiteDatabaseRestored'	=> 'Voaverina soa aman-tsara ny masybazy data avy amin\'ny:',
	'RestoreTableStructure'		=> 'Mamerina ny rafitry ny jedika',
	'RunSqlQueries'				=> 'Manatanteraka ny torolàvana SQL:',
	'CompletedSqlQueries'		=> 'Vita. Voatantatra ny torolàvana:',
	'NoTableStructure'			=> 'Tsy voatahiry ny rafitry ny jedika - tsy dia jerena',
	'RestoreRecords'			=> 'Mamerina ny votoatin\'ny jedika',
	'ProcessTablesDump'			=> 'Fakarina sy amboarina ny dump-n\'ny jedika',
	'Instruction'				=> 'Torolàvana',
	'RestoredRecords'			=> 'rekorda:',
	'RecordsRestoreDone'		=> 'Vita. Totalin\'ny andalana:',
	'SkippedRecords'			=> 'Tsy voatahiry ny angona - tsy dia jerena',
	'RestoringFiles'			=> 'Mamerina ny fichiers',
	'DecompressAndStore'		=> 'Manapaka sy mitahiry ny votoatin\'ny folder',
	'HomonymicFiles'			=> 'fichiers mitovy ny anarana',
	'RestoreSkip'				=> 'tsy dia jerena',
	'RestoreReplace'			=> 'soloina',
	'RestoreFile'				=> 'Fichier:',
	'RestoredFiles'				=> 'voaverina:',
	'SkippedFiles'				=> 'tsy vojerena:',
	'FileRestoreDone'			=> 'Vita. Totalin\'ny fichiers:',
	'FilesAll'					=> 'rehetra:',
	'SkipFiles'					=> 'Tsy voatahiry ny fichiers - tsy dia jerena',
	'RestoreDone'				=> 'VITA NY FAMERENANA',

	'BackupCreationDate'		=> 'Daty nahoana',
	'BackupPackageContents'		=> 'Ny votoatin\'ny pakeja',
	'BackupRestore'				=> 'Averina',
	'BackupRemove'				=> 'Esory',
	'RestoreYes'				=> 'Eny',
	'RestoreNo'					=> 'Tsia',
	'LogDbRestored'				=> 'Voaverina ny backup ##%1## ny masybazy data.',

	'BackupArchived'			=> 'Natao archive ny backup %1.',
	'BackupArchiveExists'		=> 'Efa misy ny archive-n\'ny backup %1.',
	'LogBackupArchived'			=> 'Natao archive ny backup ##%1##.',

	// User module
	'UsersInfo'					=> 'Eto no afaka manova ny mombamomba ny mpampiasa anao sy ny safidy manokana sasatra.',

	'UsersAdded'				=> 'Voampiditra ny mpampiasa',
	'UsersDeleteInfo'			=> 'Hamafa ny mpampiasa:',
	'EditButton'				=> 'Hanova',
	'UsersAddNew'				=> 'Hanampy mpampiasa vaovao',
	'UsersDelete'				=> 'Tena te hesorina ve ny mpampiasa %1?',
	'UsersDeleted'				=> 'Voafafa ny mpampiasa %1 avy amin\'ny masybazy data.',
	'UsersRename'				=> 'Hanova ny anaran\'ny mpampiasa %1 ho',
	'UsersRenameInfo'			=> '* Fanamarihana: ny fiovanana dia hiseho amin\'ny pejy rehetra mpitondra an\'io mpampiasa io.',
	'UsersUpdated'				=> 'Voaova soa aman-tsara ny mpampiasa.',

	'UserIP'					=> 'IP',
	'UserSignuptime'			=> 'Fotoana nisoratana',
	'UserActions'				=> 'Asa',
	'NoMatchingUser'			=> 'Tsy misy mpampiasa mety amin\'ny fitsipiky',

	'UserAccountNotify'			=> 'Ampandreneso ny mpampiasa',
	'UserNotifySignup'			=> 'ampandreneso ny mpampiasa momba ny kaonty vaovao',
	'UserVerifyEmail'			=> 'apetra ny lakile fanamarinana ny mailaka ary ampidiro ny fifandraisana ho an\'ny fanamarinana ny mailaka',
	'UserReVerifyEmail'			=> 'Handefa indray ny lakile fanamarinana ny mailaka',

	// Groups module
	'GroupsInfo'				=> 'Avy amin\'ity takelaka ity no afaka mitantana ny vondron\'ny mpampiasa anao rehetra. Afaka mamafa, mamorona ary manova ny vondrona. Ankoatra izany, afaka mametraka ny mpitarika, manova ny fomba fanokafana/hidden/closed ny vondrona ary manondro ny anaran\'ny vondrona sy ny fanazavany.',

	'LogMembersUpdated'			=> 'Voaova ny mpikambara ny vondrona',
	'LogMemberAdded'			=> 'Voampiditra ny mpikambara ##%1## amin\'ny vondrona ##%2##',
	'LogMemberRemoved'			=> 'Voafafa ny mpikambara ##%1## avy amin\'ny vondrona ##%2##',
	'LogGroupCreated'			=> 'Voaforona vondrona vaovao ##%1##',
	'LogGroupRenamed'			=> 'Voanova ny anaran\'ny vondrona ##%1## ho ##%2##',
	'LogGroupRemoved'			=> 'Voafafa ny vondrona ##%1##',

	'GroupsMembersFor'			=> 'Mpikambara ny vondrona',
	'GroupsDescription'			=> 'Fanazavana',
	'GroupsModerator'			=> 'Moderator',
	'GroupsOpen'				=> 'Sokafy',
	'GroupsActive'				=> 'Miasa',
	'GroupsTip'					=> 'Tsindrino mba hanova ny vondrona',
	'GroupsUpdated'				=> 'Voaova ny vondrona',
	'GroupsAlreadyExists'		=> 'Efa misy ity vondrona ity.',
	'GroupsAdded'				=> 'Voampiditra soa aman-tsara ny vondrona.',
	'GroupsRenamed'				=> 'Voanova soa aman-tsara ny anaran\'ny vondrona.',
	'GroupsDeleted'				=> 'Voafafa ny vondrona %1 sy ny pejy rehetra mifandray aminy avy amin\'ny masybazy data.',
	'GroupsAdd'					=> 'Hanampy vondrona vaovao',
	'GroupsRename'				=> 'Hanova ny anaran\'ny vondrona %1 ho',
	'GroupsRenameInfo'			=> '* Fanamarihana: ny fiovanana dia hiseho amin\'ny pejy rehetra mpitondra an\'io vondrona io.',
	'GroupsDelete'				=> 'Tena te hesorina ve ny vondrona %1?',
	'GroupsDeleteInfo'			=> '* Fanamarihana: ny fiovanana dia hiseho amin\'ny mpikambara rehetra miankina amin\'io vondrona io.',
	'GroupsIsSystem'			=> 'Ny vondrona %1 dia an\'ny rafitra ary tsy azo esorina.',
	'GroupsStoreButton'			=> 'Tehirizo ny vondrona',
	'GroupsEditInfo'			=> 'Mba hanova ny lisitry ny vondrona, safidio ny bokiny.',

	'GroupAddMember'			=> 'Hanampy mpikambara',
	'GroupRemoveMember'			=> 'Hesorina ny mpikambara',
	'GroupAddNew'				=> 'Hanampy vondrona',
	'GroupEdit'					=> 'Hanova ny vondrona',
	'GroupDelete'				=> 'Hesorina ny vondrona',

	'MembersAddNew'				=> 'Hanampy mpikambara vaovao',
	'MembersAdded'				=> 'Voampiditra soa aman-tsara ny mpikambara vaovao amin\'ny vondrona.',
	'MembersRemove'				=> 'Tena te hesorina ve ny mpikambara %1?',
	'MembersRemoved'			=> 'Voafafa ny mpikambara avy amin\'ny vondrona.',

	// Statistics module
	'DbStatSection'				=> 'Antontan\'isa ny Masybazy Data',
	'DbTable'					=> 'Jedika',
	'DbRecords'					=> 'Rekorda',
	'DbSize'					=> 'Habe',
	'DbIndex'					=> 'Indeksy',
	'DbTotal'					=> 'Totaly',

	'FileStatSection'			=> 'Antontan\'isa ny Rafitra ny Fichiers',
	'FileFolder'				=> 'Folder',
	'FileFiles'					=> 'Fichiers',
	'FileSize'					=> 'Habe',
	'FileTotal'					=> 'Totaly',

	// Sysinfo module
	'SysInfo'					=> 'Mombamomba ny dikan-teny:',
	'SysParameter'				=> 'Paramètre',
	'SysValues'					=> 'Sanehana',

	'WackoVersion'				=> 'WackoWiki',
	'LastWackoUpdate'			=> 'Fanavaozana farany',
	'ServerOS'					=> 'OS',
	'ServerName'				=> 'Anaran\'ny serveur',
	'WebServer'					=> 'Serveur web',
	'HttpProtocol'				=> 'Protocol-n\'ny HTTP',
	'DbVersion'					=> 'Masybazy data',
	'SqlModesGlobal'			=> 'Fomba SQL ankapobeny',
	'SqlModesSession'			=> 'Fomba SQL ny fotoam-pidirana',
	'IcuVersion'				=> 'ICU',
	'PhpVersion'				=> 'PHP',
	'MemoryLimit'				=> 'Mema',
	'UploadFilesizeMax'			=> 'Habe faratambana ny fampidirana',
	'PostMaxSize'				=> 'Habe faratambana ny POST',
	'MaxExecutionTime'			=> 'Fotoana faratambana ny fampandehanana',
	'SessionPath'				=> 'Lalana ny fotoam-pidirana',
	'PhpDefaultCharset'			=> 'Charset mahazatra ny PHP',
	'GZipCompression'			=> 'Fampress GZip',
	'PhpExtensions'				=> 'Extension-ny PHP',
	'ApacheModules'				=> 'Modul-ny Apache',

	// DB repair module
	'DbRepairSection'			=> 'Fanamboarana ny Masybazy Data',
	'DbRepair'					=> 'Fanamboarana ny Masybazy Data',
	'DbRepairInfo'				=> 'Ity script ity dia afaka mitady sy manamboatra ny olana sasotra ny masybazy data. Mety maharitra ny fanamboarana, ka miandria tsara.',

	'DbOptimizeRepairSection'	=> 'Fanamboarana sy Fanatsarana ny Masybazy Data',
	'DbOptimizeRepair'			=> 'Fanamboarana sy Fanatsarana ny Masybazy Data',
	'DbOptimizeRepairInfo'		=> 'Ity script ity dia afaka koa manandrana manatsara ny masybazy data. Manampy ny fahombiazana amin\'ny toe-javatra sasatra. Mety maharitra ny fanamboarana sy ny fanatsarana ny masybazy data ary hohidy ny masybazy data rehefa manatsara.',

	'TableOk'					=> 'Tsara ny jedika %1.',
	'TableNotOk'				=> 'Tsy tsara ny jedika %1. Manolotra ny error manaraka izy: %2. Ity script ity dia hanandrana hanamboatra ity jedika ity&hellip;',
	'TableRepaired'				=> 'Voanamboatra soa aman-tsara ny jedika %1.',
	'TableRepairFailed'			=> 'Tsy voanamboatra ny jedika %1. <br>Error: %2',
	'TableAlreadyOptimized'		=> 'Efa voatsara ny jedika %1.',
	'TableOptimized'			=> 'Voatsara soa aman-tsara ny jedika %1.',
	'TableOptimizeFailed'		=> 'Tsy voatsara ny jedika %1. <br>Error: %2',
	'TableNotRepaired'			=> 'Ny olana sasotra ny masybazy data dia tsy voanamboatra.',
	'RepairsComplete'			=> 'Vita ny fanamboarana',

	// Inconsistencies module
	'InconsistenciesInfo'		=> 'Aseho ary amboarina ny tsy fahafahamana, esory na afindra ny rekora tsy manana tompon\'ny any amin\'ny mpampiasa / sandany vaovao.',
	'Inconsistencies'			=> 'Tsy fahafahamana',
	'CheckDatabase'				=> 'Masybazy data',
	'CheckDatabaseInfo'			=> 'Manamarina ny tsy fahafahamana ny rekorda ao amin\'ny masybazy data.',
	'CheckFiles'				=> 'Fichiers',
	'CheckFilesInfo'			=> 'Manamarina ny fichiers tsy misy mpampiasa, ny fichiers tsy misy fanamarihana intsony ao amin\'ny tabelin\'ny fichiers.',
	'Records'					=> 'Rekorda',
	'InconsistenciesNone'		=> 'Tsy hita ny tsy fahafahamana ny angona.',
	'InconsistenciesDone'		=> 'Voasolvana ny tsy fahafahamana ny angona.',
	'InconsistenciesRemoved'	=> 'Voafafa ny tsy fahafahamana',
	'Check'						=> 'Hamaky',
	'Solve'						=> 'Hamaha',

	// Bad Behaviour module
	'BbInfo'					=> 'Mahita sy manakana ny fidirana tsy ilaina amin\'ny web, manakana ny fidirana ny spambot mandeha ho azy.<br>Ho an\'ny antsipiriany bebe kokoa, jereo ny pejy fototra %1.',
	'BbEnable'					=> 'Avelao ny Fomba Diso:',
	'BbEnableInfo'				=> 'Ny safidy hafa rehetra dia azo ovaina ao amin\'ny folder fandefasana %1.',
	'BbStats'					=> 'Ny Fomba Diso dia nanakana ny fanandramana fidirana %1 ao anatin\'ny 7 andro farany.',

	'BbSummary'					=> 'Famintinana',
	'BbLog'						=> 'Jurnal',
	'BbSettings'				=> 'Fandefasana',
	'BbWhitelist'				=> 'Lisitry ny azo alaina',

	// --> Log
	'BbHits'					=> 'Hits',
	'BbRecordsFiltered'			=> 'Aseho ny %1 amin\'ny %2 rekorda nosivana araka',
	'BbStatus'					=> 'Sata',
	'BbBlocked'					=> 'Voasakana',
	'BbPermitted'				=> 'Azo alaina',
	'BbIp'						=> 'IP',
	'BbGetPost'					=> 'GET/POST',
	'BbUri'						=> 'URI',
	'BbRecordsAll'				=> 'Aseho ny rekorda %1 rehetra',
	'BbShow'					=> 'Seho',
	'BbIpDateStatus'			=> 'IP/Daty/Sata',
	'BbHeaders'					=> 'Sarlavhin\'ny http',
	'BbEntity'					=> 'Zavatra',

	'BbSearchPlaceholder'        => 'Hikarana ny UA, URI, IP, host, support_key, sata…',
	'BbFilterAnyCategory'        => 'Kategoriay rehetra',
	'BbFilterAnyMethod'          => 'Fomba rehetra',
	'BbFilterAnyStatus'          => 'Sata rehetra',
	'BbFilterBlockedOnly'        => 'Voasakana ihany',
	'BbFilterPermittedOnly'      => 'Azo alaina ihany',
	'BbFilterApply'              => 'Ampiharo',
	'BbFilterClear'              => 'Hadio ny sivana',
	'BbChipSearch'               => 'Hikarana',
	'BbChipCategory'             => 'Kategoria',
	'BbChipMethod'               => 'Fomba',
	'BbChipStatus'               => 'Sata',
	'BbChipRemove'               => 'Esory ity sivana ity',
	'BbFilterByCategory'         => 'Sivano araka ity kategoria ity',
	'BbSearchBySupportKey'       => 'Hitady ity lohano fanohanana ity',

	// === Check flag (operator-marked records, exempt from autodelete) ===
	'BbFilterAnyCheck'         => 'Sata ny fanamarinana rehetra',
	'BbFilterCheckedOnly'      => 'Voamarina ihany',
	'BbFilterUncheckedOnly'    => 'Tsy voamarina ihany',
	'BbChipCheck'              => 'Sata ny fanamarinana',
	'BbChecked'                => 'voamarina',
	'BbUnchecked'              => 'tsy voamarina',
	'BbActionCheck'            => 'amarina',
	'BbActionUncheck'          => 'soratana tsy voamarina',
	'BbRowChecked'             => 'Voamarina ny andalana firaketana',
	'BbRowUnchecked'           => 'Tsy voamarina ny andalana firaketana',
	'BbRowCheckedHint'         => 'Voamarina ity rekorda ity — afaka miaina amin\'ny fanadiohana mandra',
	'BbRowUncheckedHint'       => 'Amarino ity rekorda ity mba ho tsy ho fafana amin\'ny fanadiohana mandra',
	'BbBulkCheckSelected'      => 'Amarino voamarina',
	'BbBulkUncheckSelected'    => 'Hadio ny voamarina',
	'BbBulkChecked'            => 'Voamarina voamarina ny andalana %1',
	'BbBulkUnchecked'          => 'Voadio ny voamarina ny andalana %1',

	// --> Whitelist
	'BbOptionsSaved'			=> 'Voatahiry ny safidy.',
	'BbWhitelistHint'			=> 'Ny fanamarihana tsy mety dia HAMPIDITRA ny spam, na hampiherana ny Fomba Diso tsy hiasa mihitsy! AZA AMPIANA NY LISITRY NY AZO ALAINA raha tsy 100% AZONAO ANTATRA ny fomba.',
	'BbIpAddress'				=> 'Adiresy IP',
	'BbIpAddressInfo'			=> 'Ny adiresy IP na ny faritra amin\'ny endrika CIDR ho an\'ny lisitry ny azo alaina (ny iray isaky ny andalana)',
	'BbUrl'						=> 'URL',
	'BbUrlInfo'					=> 'Ny tapany ny URL manomboka amin\'ny / aorian\'ny anaran\'ny site web anao (ny iray isaky ny andalana)',
	'BbUserAgent'				=> 'User-Agent',
	'BbUserAgentInfo'			=> 'Ny sorao User Agent ho an\'ny lisitry ny azo alaina (ny iray isaky ny andalana)',

	// --> Settings
	'BbSettingsUpdated'			=> 'Voaova ny fandefasana ny Fomba Diso',
	'BbLogRequest'				=> 'Manoratra ny fangatahana HTTP',
	'BbLogVerbose'				=> 'Mora ny fomba',
	'BbLogNormal'				=> 'Tsotra (torohevitra)',
	'BbLogOff'					=> 'Aza manoratra (tsy torohevitra)',
	'BbSecurity'				=> 'Fiarovana',
	'BbStrict'					=> 'Fanamarinana mafy',
	'BbStrictInfo'				=> 'manakana ny spam betsaka kokoa nefa mety manakana ny olona sasotra',
	'BbOffsiteForms'			=> 'Avelao ny fandefasana taratasy avy amin\'ny site web hafa',
	'BbOffsiteFormsInfo'		=> 'ilaina ho an\'ny OpenID; mampitombo ny spam azo tratra',
	'BbHttpbl'					=> 'http:BL',
	'BbHttpblInfo'				=> 'Mba ampiasainao ny fomba http:BL ny Fomba Diso, tsy maintsy manana %1 ianao',
	'BbHttpblKey'				=> 'Lakile Fidirana http:BL',
	'BbHttpblThreat'			=> 'Ambaratonga Menatra Farafahakeliny (torohevitra ny 25)',
	'BbHttpblMaxage'			=> 'Habe Farafahabetsany ny Angona (torohevitra ny 30)',
	'BbReverseProxy'			=> 'Teskari Proksi / Mpizara Load',
	'BbReverseProxyInfo'		=> 'Raha ampiasainao ny Fomba Diso ao aorian\'ny teskari proksi, mpizara load, mpampaha ny hafa ny HTTP, cache ny votoaty na teknolojia mitovy, alefa ny safidy Teskari Proksi.<br>Raha misy mifanesy ny teskari proksi roa na mihoatra eo anelanelan\'ny serveur anao sy ny Internet, tsy maintsy manondro <em>ny rehetra</em> ny faritra ny adiresy IP (amin\'ny endrika CIDR) ny serveur proxy rehetra anao, ny mpizara load, sns. Raha tsy izany, dia mety ho tsy sahy ny Fomba Diso hamantana ny adiresy IP tena izy ny mpizara.<br>Ankoatra izany, ny serveur teskari proksi anao dia tsy maintsy mametraka ny adiresy IP-n\'ny mpizara amin\'ny Internet izay nahazo ny fangatahana ao amin\'ny sarlavhin\'ny HTTP. Raha tsy manondro sarlavha ianao, dia %1 no ampiasaina. Ny mpizara proxy rehetra dia efa manohana ny X-Forwarded-For ka ny sisa ny manamarina fa alefa ao amin\'ny mpizara proxy anao. Ny anaran\'ny sarlavhin\'ny hafa ampiasaina matetika dia %2 sy %3.',
	'BbReverseProxyEnable'		=> 'Avelao ny Teskari Proksi',
	'BbReverseProxyHeader'		=> 'Ny sarlavhin\'ny misy ny adiresy IP-n\'ny mpizara amin\'ny Internet',
	'BbReverseProxyAddresses'	=> 'Ny adiresy IP na ny faritra amin\'ny endrika CIDR ho an\'ny serveur proxy anao (ny iray isaky ny andalana)',

	'BbBehavioral'           => 'Fanadihadiana ny Fihetsika',
	'BbEnableBehavioral'     => 'Avelao ny fanadihadiana ny fihetsika (ny tsy fahafahamana ny hafa, ny UA/IP miova)',
	'BbEnableBehavioralInfo' => 'Manaraka ny endrika ny fangatahana isaky ny fotoam-pidirana. Azo atao ny mitazona azy alefa.',
	'BbEnableFingerprinting' => 'Avelao ny fanondroana ny TLS/HTTP/2 (JA3, H2, ny fomba filaharana ny sarlavhin\'ny)',
	'BbEnableFingerprintingInfo' => 'Manakana ny fanondroana malaza ratsy ihany. Mila enable_fingerprinting=true. Mety hiteraka diso ny navigateur/proxy taloha.',
	'BbInspectJson'          => 'Jereo ny votoatin\'ny JSON request ho an\'ny fanafihiana',
	'BbInspectJsonInfo'      => 'FAMPITANDREMANA: Manapaka ny API-ajax/JSON (ny wiki markup, ny snippet kaody dia manindry diso). Avelao TSIA.',
	'BbInspectMultipart'     => 'Jereo ny votoatin\'ny multipart/form-data ho an\'ny fanafihiana',
	'BbInspectMultipartInfo' => 'FAMPITANDREMANA: Manapaka ny fampidirana fichier. Avelao TSIA.',

	'BbEnableClientHints'      => 'Avelao ny Fanamarinana ny Client Hints',
	'BbEnableClientHintsInfo'  => 'Manamarina ny sarlavhin\'ny Sec-CH-UA amin\'ny User-Agent mba hanaraha ny navigateur manisy ny anarany.',
	'BbEnableAgentic'          => 'Avelao ny Fanaraha ny Fihetsikan\'ny Mpanao Automated',
	'BbEnableAgenticInfo'      => 'Mahita ny endrika ny mpanao AI: misakafaka mialoha dia manakaiky, ny fitarahana tsy mitovy ny lay, ny tanjona marina.',
	'BbStrictSearchEngines'    => 'Ny motiky fikarana mafy',
	'BbStrictSearchEnginesInfo' => 'Mampiasa ny fanamarinana mafy kokoa amin\'ny motiky fikarana tsy voamarina (Googlebot, Bingbot, …) alohan\'ny namela an\'i ireo.',
	'BbEnableDynamicIp'        => 'Avelao ny Fanondroana ny Faritra IP Mieny',
	'BbEnableDynamicIpInfo'    => 'Manakaiky ny faritra IP ofisialy avy amin\'ny Google, Bing, OpenAI, Anthropic, Apple, sns. (cache 24ora, tokana 7 andro raha tsy fresy).',

	'BbAiCrawlers'           => 'Fitantanana ny Mpindry AI',
	'BbBlockUnverifiedAi'    => 'Manakana ny mpindry AI tsy voamarina',
	'BbBlockUnverifiedAiInfo' => 'Manakana ny mpindry AI tsy mahazo ny fanamarinana DNS/IP (motiky manisy ny anarany).',
	'BbStrictAi'             => 'Fomba AI mafy (manakana hatramin\'ny AI voamarina nefa tsy azo alaina)',
	'BbStrictAiInfo'         => 'Manakana NY MPINDRY AI REHETRA tsy ao amin\'ny lisitry ny azo alaina, na dia voamarina aza.',
	'BbAllowedAiCrawlers'    => 'Ny lakilen\'ny mpindry AI azo alaina (ny iray isaky ny andalana)',
	'BbAllowedAiCrawlersInfo' => 'Lakile: GPTBot, ClaudeBot, Google-Extended, PerplexityBot, Meta-ExternalAgent, Applebot-Extended, CCBot, ia_archiver',

	'BbDnsbl'                => 'DNSBL / http:BL',
	'BbDnsblEnabled'         => 'Avelao ny fanamarinana ny DNSBL',
	'BbDnsblLists'           => 'Lisitry ny DNSBL (ny iray isaky ny andalana)',
	'BbDnsblListsInfo'       => 'Mahazatra: zen.spamhaus.org, bl.spamcop.net',

	'BbRateLimits'           => 'Fanapahan-kevitra ny hafa',
	'BbRateLimitEnabled'     => 'Avelao ny fanapahan-kevitra ny hafa',
	'BbRateGlobalRequests'   => 'Ny fangatahana manontolo isaky ny vanin-potoana',
	'BbRateGlobalWindow'     => 'Ny vanin-potoana manontolo (segondra)',
	'BbRatePerMinuteRequests'=> 'Ny fangatahana isaky ny minitra',
	'BbRatePerMinuteWindow'  => 'Ny vanin-potoana isaky ny minitra (segondra)',
	'BbRatePostRequests'     => 'Ny fangatahana POST isaky ny vanin-potoana',
	'BbRatePostWindow'       => 'Ny vanin-potoana POST (segondra)',
	'BbRateLoginRequests'    => 'Ny fangatahana fidirana isaky ny vanin-potoana',
	'BbRateLoginWindow'      => 'Ny vanin-potoana fidirana (segondra)',

	'BbChallenge'            => 'Rafitra ny Fanambaran-tsoka',
	'BbChallengeEnabled'     => 'Avelao ny fanambaran-tsoka',
	'BbChallengeProvider'    => 'Mpanome ny fanambaran-tsoka',
	'BbChallengeSiteKey'     => 'Lakile ny site',
	'BbChallengeSecretKey'   => 'Lakile miafina',
	'BbRecaptchaMinScore'    => 'Ny naoty ambany indrindra ny reCAPTCHA v3',

	'BbPerformance'          => 'Fahombiazana',
	'BbSkipExtensions'       => 'Avelao ny extension (ny iray isaky ny andalana)',
	'BbSkipPaths'            => 'Avelao ny lovan\'ny lalana (ny iray isaky ny andalana)',

	'BbGeoip'                => 'Fanakana GeoIP / ASN',
	'BbGeoipEnabled'         => 'Avelao ny fanondroana GeoIP',
	'BbGeoipDbPath'          => 'Lalana ny DB-ny MaxMind',
	'BbBlockedCountries'     => 'Ny firenena voasakana (ny kaody ISO, ny iray isaky ny andalana)',
	'BbBlockedAsns'          => 'Ny ASN voasakana (ny iray isaky ny andalana)',

	'BbBlockPage'                  => 'Pejy Fakan-kevitra',
	'BbShowDetailedBlockPage'      => 'Seho ny pejy fakan-kevitra antsipiriany',
	'BbShowDetailedBlockPageInfo'  => 'Seho ny antony, ny URI-n\'ny fangatahana, ary ny lohano fanohanana teknika ao amin\'ny pejy fakan-kevitra. Tsara amin\'ny production.',
	'BbShowContactInfo'            => 'Seho ny mombamomba ny fifandraisana ao amin\'ny pejy fakan-kevitra',
	'BbShowContactInfoInfo'        => 'Seho ny adiresy mailaka-n\'ny mpitantana ao amin\'ny pejy fakan-kevitra (misy fiantraikany ihany raha alefa ny pejy fakan-kevitra antsipiriany).',
	'BbSettingsSaveFailed'         => 'Tsy voatahiry ny fandefasana ny Fomba Diso',

	// === Basic section ===
	'BbBasicSection'      => 'Fandefasana fototra',
	'BbAdvancedSection'   => 'Fandefasana lava',
	'BbAdvancedHint'      => 'Ny mpitantana diatsy mila manova ireto.',

	// === Basic knobs ===
	'BbPreset'            => 'Safidy ny motiky',
	'BbPresetInfo'        => 'Ny motiky hitahana. Ny "minimal" (mahazatra) dia haingana indrindra; ny "full" dia tanteraka indrindra.',
	'BbStrictness'        => 'Ny fomba fanakana',
	'BbStrictnessInfo'    => 'ny fanaraha-maso ihany dia manoratra ny jurnal nefa tsy manakana na inona na inona; ny normal dia manakana ny mpanafihiana voamarina; ny strict dia manakana mafy.',
	'BbLoggingMode'       => 'Ny manoratra',
	'BbLoggingModeInfo'   => 'Tsotra (torohevitra), Mora ny fomba (manoratra ny fangatahana tsirairay), Najanona',
	'BbLogModeNormal'     => 'Tsotra',
	'BbLogModeVerbose'    => 'Mora ny fomba',
	'BbLogModeOff'        => 'Najanona',
	'BbBehindProxy'       => 'Ao aorian\'ny teskari proksi na CDN ny site',
	'BbBehindProxyInfo'   => 'Avelao raha ao aorian\'ny Cloudflare, AWS, GCP, Fastly, sns. ianao. Tsy maintsy manampy ny faritra ny IP-n\'ny proxy ao amin\'ny fomba lava — tsy izany dia tsy azo fantarina ny adiresy IP tena izy ny mpizara.',

	// === Advanced section headers ===
	'BbAdvCore'           => 'Fototra',
	'BbAdvReverseProxy'   => 'Teskari Proksi',
	'BbAdvAiCrawlers'     => 'Mpindry AI',
	'BbAdvBotCategories'  => 'Categorisation ny Motiky',
	'BbAdvDnsVerification'=> 'Fanamarinana DNS',
	'BbAdvRateLimits'     => 'Fanapahan-kevitra ny hafa',
	'BbAdvHeadDetection'  => 'Fanaraha ny Fangatahana HEAD',
	'BbAdvAssetScraping'  => 'Fanaraha ny Fisamborana ny Fanampiana',
	'BbAdvDynamicIp'      => 'Faritra IP Mieny',
	'BbAdvOnDemandRefresh'=> 'Fanavaozana rehefa Ilaina',
	'BbAdvHttpbl'         => 'Project Honeypot http:BL',
	'BbAdvDnsbl'          => 'DNSBL',
	'BbAdvChallenge'      => 'Fanambaran-tsoka / CAPTCHA',
	'BbAdvPerformance'    => 'Fahombiazana',
	'BbAdvGeoip'          => 'Fanakana GeoIP / ASN',
	'BbAdvFingerprints'   => 'Fanondroana TLS / HTTP/2',
	'BbAdvCustomRules'    => 'Fitsipika Manokana',
	'BbAdvBlockPage'      => 'Pejy Fakan-kevitra',

	// === on_demand_ip_refresh cloud providers ===
	'BbCloudProviderAws'        => 'AWS',
	'BbCloudProviderCloudflare' => 'Cloudflare',
	'BbCloudProviderFastly'     => 'Fastly',
	'BbCloudProviderGcp'        => 'Google Cloud',
	'BbCloudProvidersInfo'      => 'Fetra ny fanavaozana rehefa ilaina amin\'ny mpizara manokana. Foana = ny efatra rehetra.',

	// === Log retention ===
	'BbAdvLogRetention'              => 'Fijanahan\'ny Jurnal',
	'BbLogRetentionEnabled'          => 'Avelao ny fanadiohana ny jurnal aoto',
	'BbLogRetentionEnabledInfo'      => 'Mamafa ara-potoana ny andalana jurnal taloha noho ny vanin-potoana tehirizana. Tsara amin\'ny site tsy manana cron.',
	'BbLogRetentionMaxAgeDays'       => 'Vanin-potoana tehirizana (andro)',
	'BbLogRetentionMaxAgeDaysInfo'   => 'Voafafa ny andalana taloha noho izany. Mahazatra: 7. Ny sandany matetika: 7, 14, 30, 90.',
	'BbLogRetentionMaxRows'          => 'Ny isa faratambana ny andalana (0 = tsy voafetra)',
	'BbLogRetentionMaxRowsInfo'      => 'Raha voafaritra, ny andalana taloha indrindra dia voafafa rehefa mihoatra ny tabelin\'ny andalana amin\'ity habe ity, na dia tsy miankina amin\'ny taona. Mahasoa amin\'ny site be mpitsidihy.',
	'BbLogRetentionProbability'       => 'Ny manampy ny fahafahana (1 amin\'ny N)',
	'BbLogRetentionProbabilityInfo'   => 'Ny 1 amin\'ny N fangatahana no manamarina ny varavarana ny fahalalahana. Alehana = ambany ny entoka masybazy data. Mahazatra: 1000.',
	'BbLogRetentionMinInterval'      => 'Ny vanin-potoana farafahakeliny eo anelanelan\'ny fanadiohana (segondra)',
	'BbLogRetentionMinIntervalInfo'  => 'Ny fetra tena ambany amin\'ny fahafrequentan\'ny fanadiohana. Mahazatra: 21600 (ora 6).',
	'BbLogRetentionLockTtl'          => 'Ny TTL-n\'ny lakile fanadiohana (segondra)',
	'BbLogRetentionLockTtlInfo'      => 'Ny faharetan\'ny fitazonana ny lakile fanadiohana. Mahazatra: 600 (10 minitra).',

	// === misc new fields ===
	'BbDnsVerificationEnabled'  => 'Avelao ny fanamarinana DNS',
	'BbDnsVerificationInfo'     => 'Manamarina ny filazana ny motiky (ohatra Googlebot) amin\'ny fanaraha ny DNS miverina. Mahita ny motiky manisy ny anarany.',
	'BbDnsTimeoutMs'            => 'Ny fotoana tarafa amin\'ny fanaraha DNS (ms)',
	'BbDnsPositiveTtl'          => 'TTL-n\'ny cache tsara (segondra)',
	'BbDnsNegativeTtl'          => 'TTL-n\'ny cache ratsy (segondra)',
	'BbDnsRequireForward'       => 'Mila ny fanamarinana miverina (PTR + ny A record mitovy)',
	'BbDnsRequireForwardInfo'   => 'Mahita ny fanisy ny PTR nefa manampy ny fahatarana sy ny loza ny IPv6.',

	'BbHeadRefererExemptPaths'  => 'Ny lalana tsy voateraka amin\'ny HEAD (ny iray isaky ny andalana)',
	'BbHeadRefererExemptInfo'   => 'Ny lalana azo alaina ny HEAD tsy misy Referer (ohatra /api/, /wp-json/).',

	'BbAssetExtensionsLabel'    => 'Ny extension-n\'ny fanampiana ho voaaro (ny iray isaky ny andalana)',
	'BbAssetExtensionsInfo'     => 'Ny karazana fichier izay arahinina amin\'ny fisamborana mivantana tsy misy fametrahamana ny pejy.',

	'BbOnDemandBotIds'          => 'Ny ID-n\'ny motiky ho refreshed (foana = rehetra)',
	'BbOnDemandBotIdsInfo'      => 'Restring ny fanavaozana amin\'ny motiky manokana. Avelao foana mba havaozina ny motiky rehetra voarakitra.',
	'BbOnDemandProbability'     => 'Ny manampy ny fahafahana (1 amin\'ny N)',
	'BbOnDemandMinAge'          => 'Ny fotoana kely indrindra ny cache (segondra)',
	'BbOnDemandLockTtl'         => 'Ny TTL-n\'ny lakile (segondra)',
	'BbOnDemandCacheTtl'        => 'Ny TTL-n\'ny cache (segondra)',
	'BbOnDemandFeedTimeout'     => 'Ny fotoana tarafa amin\'ny fandraisana ny feed (segondra)',

	'BbDynamicIpTtl'            => 'Ny TTL-n\'ny cache (segondra)',
	'BbDynamicIpFeeds'          => 'Ny feed ho refreshed (ny iray isaky ny andalana)',

	// === Time-window selector / dashboards ===
	'BbLastSeen'             => 'Voahitana farany',
	'BbSeverity'             => 'Halehiben\'ny fahalehibena',
	'BbStatusBreakdown'      => 'Fanazarana ny sata',
	'BbBotBreakdown'         => 'Fanazarana ny motiky',
	'BbTopBlocked'           => 'Ny IP voasakana betsaka indrindra',
	'BbGeoSummary'           => 'Famintinana ny toerana',
	'BbCountry'              => 'Firenena',
	'BbAsn'                  => 'ASN',
	'BbVerifiedPct'          => '% voamarina',
	'BbNoData'               => 'Tsy misy angona amin\'ny vanin-potoana voafidy',
	'BbCategory'             => 'Kategoria',
	'BbResponseTime'         => 'Ny fotoana valiny',
	'BbDateCol'              => 'Fotoana / IP / Sata',
	'BbSelectRow'            => 'Safidio ny andalana',

	// === Active-filter chips ===
	'BbChipSlow'             => 'Malemy ihany',
	'BbChipDate'             => 'Faritra ny daty',
	'BbChipResolved'         => 'Voasolvana',
	'BbChipStatusCode' => 'Kaody ny sata',
	'BbChipIp'         => 'IP',
	'BbChipUa'         => 'UA',
	'BbChipUri'        => 'URI',
	'BbChipJa3'        => 'JA3',
	'BbChipAsn'        => 'ASN',
	'BbChipCountry'    => 'Firenena',

	// === Manage view additions ===
	'BbViewHeaders'          => 'Jereo ny sarlavhin\'ny http',
	'BbViewBody'             => 'Jereo ny votoatin\'ny valiny',
	'BbViewContentLabel'     => 'Votoaty',
	'BbViewModeFull'         => 'Feno (aseho foana)',
	'BbViewModeTeaser'       => 'Fintinina (tsindrino mba hanenjehana)',
	'BbViewModeHidden'       => 'Hifina (aseho rehefa ilaina)',
	'BbHide'                 => 'hifina',
	'BbChars'                => 'litera',

	// === Custom rules ===
	'BbCustomRules'                => 'Fitsipika Manokana',
	'BbCustomRulesLabel'           => 'Ny fitsipika manokana (ny zavatra JSON iray isaky ny andalana)',
	'BbCustomRulesInfo'            => 'Ny andalana tsirairay dia zavatra JSON misy ny lakile: type (ip|ua_regex|ua_contains|asn|country|header), value, action (allow|block|challenge|log), ary id. Ohatra: {"type":"ua_regex","value":"/Googlebot/i","action":"log","id":"audit_googlebot"}',

	// === Body scan ===
	'BbBodyScanSkipFields'         => 'Ny saha tsy arahinina amin\'ny fikarohana ny votoatin\'ny valiny',
	'BbBodyScanSkipFieldsInfo'     => 'Ny anaran\'ny saha iray isaky ny andalana. Ny saha voasoratra dia tsy arahinina amin\'ny fanaraha ny SQL/XSS ny votoatin\'ny valiny.',

	// === Advanced filters ===
	'BbAdvancedFilters'     => 'Sivana lava',
	'BbDateFrom'            => 'Avy amin\'ny',
	'BbDateTo'              => 'Hany amin\'ny',
	'BbJa3'                 => 'Hash-ny JA3',
	'BbSlowOnly'            => 'Ny fangatahana malemy ihany (>1s)',

	// === Resolved workflow ===
	'BbResolvedActive'      => 'Miasa ihany',
	'BbResolvedOnly'        => 'Voasolvana ihany',
	'BbResolvedAll'         => 'Miasa + voasolvana',
	'BbResolved'            => 'voasolvana',
	'BbActionResolve'       => 'hamaha',
	'BbActionUnresolve'     => 'tsy hamaha',
	'BbRowResolved'         => 'Voamarina ho voasolvana ny andalana firaketana',
	'BbRowUnresolved'       => 'Voamarina ho tsy voasolvana ny andalana firaketana',

	// === Bulk actions ===
	'BbBulkDeleteSelected'      => 'Hamafa ny voafidy',
	'BbBulkWhitelistSelected'   => 'Ampiditra ny IP amin\'ny lisitry ny azo alaina',
	'BbBulkResolveSelected'     => 'Amarino voasolvana',
	'BbBulkUnresolveSelected'   => 'Amarino tsy voasolvana',
	'BbBulkHint'                => 'Tsindrino ny andalana voalohany, dia tsindrino ny asa.',
	'BbNoItemsSelected'         => 'Tsy misy zavatra voafidy',
	'BbBulkDeleted'             => 'Voafafa ny %1 andalana jurnal',
	'BbBulkWhitelisted'         => 'Voampiditra ny %1 IP amin\'ny lisitry ny azo alaina',
	'BbBulkResolved'            => 'Voamarina ho voasolvana ny %1 andalana',
	'BbBulkUnresolved'          => 'Voamarina ho tsy voasolvana ny %1 andalana',
	'BbMarkAll'                 => 'Hamark ny andalana rehetra amin\'ity pejy ity',
	'BbMarkNone'                => 'Hamaisaka ny markin\'ny andalana rehetra',

	'BbBulkFailed'              => 'Tsy voaova ny andalana voafidy. Jereo ny masybazy data na andramo indray.',
	'BbBulkWhitelistedNone'     => 'Tsy ny IP vaovao no voampiditra — efa tao amin\'ny lisitry ny azo alaina ny IP voafidy rehetra.',

	// === Verified badge ===
	'BbVerified'             => 'voamarina',
	'BbUnverified'           => 'tsy voamarina',

	// === ResultCode enum mapping (BbStatus_<code>) ===
	'BbStatus_allowed'                    => 'Azo alaina ny fangatahana',
	'BbStatus_blocked.bot'                => 'Voasakana ny motiky malaza',
	'BbStatus_blocked.ai_crawler'         => 'Voasakana ny mpindry AI',
	'BbStatus_blocked.seo_crawler'        => 'Voasakana ny mpindry SEO',
	'BbStatus_blocked.malicious_ua'       => 'User-Agent malala',
	'BbStatus_blocked.attack_pattern'     => 'Hitana ny entiky fanafihiana',
	'BbStatus_blocked.dnsbl'              => 'Hitana ny DNSBL',
	'BbStatus_blocked.httpbl'             => 'Hitana ny http:BL',
	'BbStatus_blocked.behavioral'         => 'Tsy fahafahamana ny fihetsika',
	'BbStatus_blocked.fingerprint'        => 'Fanondroana ratsy',
	'BbStatus_blocked.rate_limit'         => 'Lohitana ny fetra',
	'BbStatus_blocked.custom_rule'        => 'Hitana ny fitsipika manokana',
	'BbStatus_blocked.geoip'              => 'Voasakana ny GeoIP',
	'BbStatus_blocked.residential_proxy'  => 'Voasakana ny proxy an-trano',
	'BbStatus_challenge.required'         => 'Ilaina ny fanambaran-tsoka',
	'BbStatus_challenge.failed'           => 'Tsy nahombiazana ny fanambaran-tsoka',
	'BbStatus_error.internal'             => 'Error anatiny',
	'BbStatus_error.configuration'        => 'Error amin\'ny fandefasana',

	// === Time-window tabs ===
	'BbWindow24h' => 'Ny ora 24 farany',
	'BbWindow7d'  => 'Ny 7 andro farany',
	'BbWindow30d' => 'Ny 30 andro farany',
	'BbWindowAll' => 'Ny fotoana rehetra',

	// === Preset dropdown ===
	'BbPresetMinimal'        => 'Minimal (mahazatra)',
	'BbPresetFull'           => 'Feno',
	'BbPresetVerifiedOnly'   => 'Voamarina ihany',
	'BbPresetNoAi'           => 'Tsy misy AI',
	'BbPresetNoSeo'          => 'Tsy misy SEO',
	'BbPresetEuOnly'         => 'EU ihany',
	'BbPresetHumanOnly'      => 'Olombelona ihany',
	'BbPresetCustom'         => 'Manokana',

	// === Strictness dropdown ===
	'BbStrictnessMonitorOnly' => 'Fanaraha-maso ihany',
	'BbStrictnessNormal'      => 'Tsotra',
	'BbStrictnessStrict'      => 'Mafy',

	// === Challenge provider dropdown ===
	'BbChallengeProviderBuiltin'   => 'Voajanahary (PoW)',
	'BbChallengeProviderHcaptcha'  => 'hCaptcha',
	'BbChallengeProviderRecaptcha' => 'reCAPTCHA v3',
	'BbChallengeProviderTurnstile' => 'Cloudflare Turnstile',

	// === Head Request Detection (newly translated form labels) ===
	'BbEnableHeadRequest'        => 'Avelao ny fanaraha ny fangatahana head',
	'BbHeadRequireReferer'       => 'Mila ny Referer amin\'ny HEAD',
	'BbHeadFloodThreshold'       => 'Fetra ny flooding (isaky ny fotoam-pidirana)',
	'BbHeadProbeThreshold'       => 'Fetra ny fanadihadiana (isaky ny IP / 5 minitra)',

	// === Asset Scraping (newly translated form labels) ===
	'BbEnableAssetScraping'        => 'Avelao ny fanaraha ny fisamborana ny fanampiana',
	'BbAssetNoRefererThreshold'    => 'Fetra ny tsy misy referer (isaky ny IP / ora)',
	'BbAssetOnlySessionThreshold'  => 'Fetra ny fotoam-pidirana ny fanampiana ihany',
	'BbAssetPatternThreshold'      => 'Fetra ny endrika mifanesy (isaky ny IP / 5 minitra)',

	// === Dynamic IP Ranges ===
	'BbEnableDynamicIpRanges' => 'Avelao ny faritra IP mieny',

	// === On-demand IP Refresh ===
	'BbEnableOnDemandRefresh'    => 'Avelao ny fanavaozana rehefa ilaina',
	'BbOnDemandRefreshInfo'      => 'Manavao ny cache-n\'ny faritra IP ao anatin\'ny fangatahana. Ampiasao raha tsy manana cron ianao.',
	'BbOnDemandBotIdsPlaceholder' => 'googlebot, gptbot, claude…',

	// === Fingerprint field labels ===
	'BbFpBadJa3'          => 'JA3 ratsy',
	'BbFpBadH2'           => 'H2 ratsy',
	'BbFpBotHeaderOrders' => 'Ny fomba filaharana ny sarlavhin\'ny http amin\'ny motiky',
	'BbFpExpectedJa3'     => 'Ny JA3 andrasana',

	// === Bot category list titles + hint ===
	'BbListBlocked'   => 'Voasakana',
	'BbListChallenge' => 'Fanambaran-tsoka (CAPTCHA)',
	'BbListLogOnly'   => 'Jurnal ihany (tsy ampiharo)',
	'BbListAllowed'   => 'Azo alaina mazava',
	'BbListHint'      => 'Ny kategoriya amin\'ity lisitry ity dia mahazo ny asa na dia tsy mitovy amin\'ny mahazatra ny kategoriny aza.',

	// === Bot category dropdown labels (manage filter) ===
	'BbCatSearchEngine'    => 'Motiky Fikarana',
	'BbCatAiCrawler'       => 'Mpindry AI',
	'BbCatSocialCrawler'   => 'Mpindry Sosyaly',
	'BbCatSeoCrawler'      => 'Mpindry SEO',
	'BbCatArchiveCrawler'  => 'Mpindry Arslow',
	'BbCatMonitoring'      => 'Fanaraha-maso',
	'BbCatFeedReader'      => 'Mpamaky ny Feed',
	'BbCatShoppingCrawler' => 'Mpindry Fivarotana',
	'BbCatCloudInfra'      => 'Rafitra Cloud',
	'BbCatSecurityScanner' => 'Mpamarina Fiarovana',
	'BbCatResidentialProxy'=> 'Proxy an-trano',
	'BbCatMalicious'       => 'Malala',
	'BbCatUnknown'         => 'Tsy fantatra',

	// === Placeholders ===
	'BbJa3Placeholder' => 'hash 32 litera',

	// === Summary severity group labels ===
	'BbSevAttackPatterns' => 'Ny endrika fanafihiana',
	'BbSevChallenges'     => 'Ny fanambaran-tsoka nopetraka',
	'BbSevPermitted'      => 'Azo alaina',
	'BbSevErrors'         => 'Ny error',

	// === Summary table column (was used but missing from set) ===
	'BbCategories' => 'Ny kategoriya',

	'BbResultBreakdown'    => 'Fanazarana ny valiny',
	'BbBreakdownBlocked'   => 'Voasakana',
	'BbBreakdownMonitored' => 'Voaraha-maso',
	'BbBreakdownAllowed'   => 'Azo alaina',
	'BbViewAllInLog'       => 'Jereo ny rehetra ao amin\'ny jurnal',
	'BbAllowedHintVerbose' => 'Ny fifandraisana azo alaina dia manoratra ao amin\'ny jurnal ihany raha alefa ny manoratra verbose. Ovay ny logging_mode=verbose ao amin\'ny Safidy mba hahita izay mandalo.',


// Mail queue operational messages
	'tool_mailqueue' => [
		'name' => 'name',
		'title' => 'title',
	],
	'MailQueueCliHint' => 'Mandehana %1 amin\'ny cron na systemd mba hamadika ny lahara. Tsarovy ny fandefasana vaovao ary ario ny lahara alohan\'ny hiverina amin\'ny fandefasana mivantana.',
	'MailQueueAsync' => 'Fandefasana tsy mivantana:',
	'MailQueueOldest' => 'Hafatra antitra indrindra miandry (UTC):',
	'MailQueueWorkers' => 'Mpandeha',
	'MailQueueNoWorkers' => 'Tsy mbola nisy mpandeha nilaza ny fandrosoany. Ny haben\'ny lahara dia tsy ampio porofo fa salama ny fandefasana.',
	'MailQueueWorker' => 'Mpandeha',
	'MailQueueStopped' => 'Nijanona (UTC)',
	'MailQueueLastResult' => 'Vokatra farany',
	'MailQueueRecent' => 'Hafatra farany',
	'MailQueueEmpty' => 'Tsy misy zavatra ao amin\'ny lahara.',
	'MailQueueAttempts' => 'Andrana',
	'MailQueueErrorClass' => 'Karazana diso',
	'MailQueueRetryNow' => 'Alefa indray',
	'MailQueueRetryDone' => 'Naverina tao amin\'ny lahara ny hafatra. Tsy nisy mailaka nalefa tao amin\'ny panelan\'ny fitantanana.',
	'MailQueueDeleteDone' => 'Voadio ny metadata farany ny hafatra.',
	'MailQueueActionFailed' => 'Tsy nahomby ny asa lahara satria niova ny sata na tsy azo atao ilay asa.',
	'MailQueueEnable' => 'Avelao ny fandefasana mailaka amin\'ny lahara:',
	'MailQueueEnableInfo' => 'Tevio ao amin\'ny lahara ny mailaka halefan\'ny mpandeha CLI fa tsy alefa mandritra ny fangatahana. Mandehana ny mpandeha alohan\'ny hampiditra io safidy io.',
	'TestEmailQueued' => 'Natao tao amin\'ny lahara ny mailaka fanandramana.<br>Mandehana ny mpandeha laharan\'ny mailaka mba handefasana azy.',
	'MassemailQueued' => 'Natao tao amin\'ny lahara ny massa mailaka',
	'MailQueueDigestInterval' => 'Fotoan\'ny fanangonana fampandrenesana amin\'ny segondra (0 = fandefasana avy hatrany):',
];
