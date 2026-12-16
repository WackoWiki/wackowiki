<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$ap_translation = [

	'CategoryArray'		=> [
		'basics'		=> 'Fonksiyonên bingehîn',
		'preferences'	=> 'Tercihên',
		'content'		=> 'Naverok',
		'users'			=> 'Karhatî',
		'maintenance'	=> 'Saxkirin',
		'messages'		=> 'Peyvên',
		'extension'		=> 'Ekstansiyon',
		'database'		=> 'Baza daneyan',
	],

	// Admin panel
	'AdminPanel'				=> 'Panelê kontrolê yê rêvebirî',
	'RecoveryMode'				=> 'Moda vegirtinê',
	'Authorization'				=> 'Destûrkirin',
	'AuthorizationTip'			=> 'Ji kerema we paswordê rêvebirî binivîse (bawer xwe wek cookie di browserê de destek kirin).',
	'NoRecoveryPassword'		=> 'Paswordê rêvebirî têdestpeke nekir!',
	'NoRecoveryPasswordTip'		=> 'Têbînî: Nebûna paswordê rêvebirî tehdîdê ewlehiyê ye! Hasha pasworda xwe di pelê sazdayan de binivîse û bernameyê dîsa bixebilînin.',

	'ApDevNologinBlocked'		=> 'Gihîştina hat:blockkirin: AP_DEV_NOLOGIN di admin.php de çalakkirî ye lê daxazana ne ji localhost (127.0.0.1, ::1, an localhost) nehatî. Ev lerekeke tenê ji bo pêşvekirinê ye û divê li serkir de were çûkirin. <code>AP_DEV_NOLOGIN = 0</code> di admin.php de biafê da ku gihîştî were vegirtin.',
	'ApDevNologinBlockedLog'	=> '!!! EWLEHÎ: %1 çalakkirî ye lê admin.php ji navnîşana ne-localhost (%2) hatibû derbasdar. Gihîştina panelê rêvebirî hat blokkirin.',

	'ErrorLoadingModule'		=> 'Çewazî di barkirina modula rêvebirî %1: nehate.',

	'ApHomePage'				=> 'Rûpela sereke',
	'ApHomePageTip'				=> 'Rûpela sereke veke, hûn ji rêvebirina sîstêmê derve na dibe',
	'ApLogOut'					=> 'Derêve bibe',
	'ApLogOutTip'				=> 'Ji rêvebirina sîstêmê derve bibe',

	'TimeLeft'					=> 'Dema mayê:  %1 deqîqeyên',
	'TimeLeftInfinity'			=> 'Dema mayê:  %1 (moda pêşvekirinê)',
	'ApVersion'					=> 'versîyon',

	'SiteOpen'					=> 'Vekirî',
	'SiteOpened'				=> 'site hat vekirin',
	'SiteOpenedTip'				=> 'Site vekirî ye',
	'SiteClose'					=> 'Girtî',
	'SiteClosed'				=> 'site hat girtin',
	'SiteClosedTip'				=> 'Site girtî ye',

	'System'					=> 'Sîstêm',

	// Generic
	'Cancel'					=> 'Îptal bike',
	'Add'						=> 'Zêde bike',
	'Edit'						=> 'Guhêzandin',
	'Remove'					=> 'Jê bibe',
	'Enabled'					=> 'Çalakkirî',
	'Disabled'					=> 'Neçalakkirî',
	'None'						=> 'tu',
	'Mandatory'					=> 'Pêwîstî',
	'Admin'						=> 'Rêveber',
	'Min'						=> 'Kêm',
	'Max'						=> 'Herî',

	'MiscellaneousSection'		=> 'Cûrbecûr',
	'MainSection'				=> 'Sazdayên giştî',

	'DirNotWritable'			=> 'Peyra %1 nebinivîsandî ye.',
	'FileNotWritable'			=> 'Pela %1 nebinivîsandî ye.',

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
		'name'		=> 'Bingehîn',
		'title'		=> 'Sazdayên bingehîn',
	],

	// Config Appearance module
	'config_appearance'		=> [
		'name'		=> 'Dînbilind',
		'title'		=> 'Sazdayên dînbilindê',
	],

	// Config Email module
	'config_email'		=> [
		'name'		=> 'E-mail',
		'title'		=> 'Sazdayên e-mailê',
	],

	// Config Syndication module
	'config_syndication'		=> [
		'name'		=> 'Sindîkasyon',
		'title'		=> 'Sazdayên sindîkasyonê',
	],

	// Config Filter module
	'config_filter'		=> [
		'name'		=> 'Parzîn',
		'title'		=> 'Sazdayên parzînê',
	],

	// Config Formatter module
	'config_formatter'		=> [
		'name'		=> 'Formater',
		'title'		=> 'Sazdayên formatexê',
	],

	// Config Notifications module
	'config_notifications'		=> [
		'name'		=> 'Agahîdan',
		'title'		=> 'Sazdayên agahîdanê',
	],

	// Config Pages module
	'config_pages'		=> [
		'name'		=> 'Rûpel',
		'title'		=> 'Rûpel û parametreyên siteyê',
	],

	// Config Permissions module
	'config_permissions'		=> [
		'name'		=> 'Destûr',
		'title'		=> 'Sazdayên destûran',
	],

	// Config Security module
	'config_security'		=> [
		'name'		=> 'Ewlehî',
		'title'		=> 'Sazdayên hêmayên ewlehiyê',
	],

	// Config System module
	'config_system'		=> [
		'name'		=> 'Sîstêm',
		'title'		=> 'Sazdayên sîstêmê',
	],

	// Config Upload module
	'config_upload'		=> [
		'name'		=> 'Barkirin',
		'title'		=> 'Sazdayên vegerdanê',
	],

	// Deleted module
	'content_deleted'		=> [
		'name'		=> 'Jêkirî',
		'title'		=> 'Naverokên nû hatine jêkirin',
	],

	// Menu module
	'content_menu'		=> [
		'name'		=> 'Meniyê',
		'title'		=> 'Hevokên meniyê ya paşguzdan zêde bike, guhêzine an jê bibe',
	],

	// DB Backup module
	'db_backup'		=> [
		'name'		=> 'Nuçeyekir',
		'title'		=> 'Nuçeyekirina daneyan',
	],

	// DB Repair module
	'db_repair'		=> [
		'name'		=> 'Tamîr',
		'title'		=> 'Tamîrkirin û başkirina bazay daneyan',
	],

	// DB Restore module
	'db_restore'		=> [
		'name'		=> 'Berdestkirin',
		'title'		=> 'Berdestkirina daneyên nuçeyekirî',
	],

	// Dashboard module
	'main'		=> [
		'name'		=> 'Meniya sereke',
		'title'		=> 'Rêvebirina WackoWiki',
	],

	// Inconsistencies module
	'maint_inconsistencies'		=> [
		'name'		=> 'Nahevberî',
		'title'		=> 'Çemandina nahevberiyên daneyan',
	],

	// Data Synchronization module
	'maint_resync'		=> [
		'name'		=> 'Hemahengkirina daneyan',
		'title'		=> 'Hemahengkirina daneyan',
	],

	// Mass email module
	'massemail'		=> [
		'name'		=> 'E-mailê gihêşti',
		'title'		=> 'E-mailê gihêşti',
	],

	// System message module
	'messages'		=> [
		'name'		=> 'Peyva sîstêmê',
		'title'		=> 'Peyvên sîstêmê',
	],

	// System Info module
	'system_info'		=> [
		'name'		=> 'Agahîya sîstêmê',
		'title'		=> 'Agahîyên sîstêmê',
	],

	// System log module
	'system_log'		=> [
		'name'		=> 'Têkêdayên sîstêmê',
		'title'		=> 'Têkêdayên bûyên sîstêmê',
	],

	// Statistics module
	'system_statistics'		=> [
		'name'		=> 'Statîstîk',
		'title'		=> 'Statîstîk nîşan de',
	],

	// Bad Behaviour module
	'tool_badbehaviour'		=> [
		'name'		=> 'Bad Behaviour',
		'title'		=> 'Bad Behaviour',
	],

	// Registration Approval module
	'user_approve'		=> [
		'name'		=> 'Ferghên bike',
		'title'		=> 'Ferghengkirina qeydkirina karhatî',
	],

	// Groups module
	'user_groups'		=> [
		'name'		=> 'Komên',
		'title'		=> 'Rêvebirina komên',
	],

	// User module
	'user_users'		=> [
		'name'		=> 'Karhatî',
		'title'		=> 'Rêvebirina karhatîyan',
	],

	// Main module
	'MainNote'					=> 'Têbînî: Pêşniyar e tê ku gihîştina siteyê ji bo saxkirina rêvebirî heta-demê were girtin.',

	'PurgeSessions'				=> 'Paq bike',
	'PurgeSessionsTip'			=> 'Hemû danîşanan paq bike',
	'PurgeSessionsConfirm'		=> 'Hûn biyêzîna paqkirina hemû danîşanan? Ev hemû karhatîyan derve bibe.',
	'PurgeSessionsExplain'		=> 'Hemû danîşanan paq bike. Ev hemû karhatîyan derve bibe bi kêmkirina tabloya auth_token.',
	'PurgeSessionsDone'			=> 'Danîşanan bi serkeftin hatin paqkirdin.',

	// Basic settings
	'BasicSettingsInfo'			=> '',
	'BasicSettingsUpdated'		=> 'Sazdayên bingehîn hatin guhêzandin',
	'LogBasicSettingsUpdated'	=> 'Sazdayên bingehîn hatin guhêzandin',

	'SiteName'					=> 'Navê siteyê:',
	'SiteNameInfo'				=> 'Sernavê vî siteyê. Di sernavê browserê, sernavê mîzêrê, agahîdana e-mailê de h.d. tê nîşandan.',
	'SiteDesc'					=> 'Dîrokirina siteyê:',
	'SiteDescInfo'				=> 'Zêdekirina sernavê siteyê ku di serê rûpelan de tê nîşandan. Bi çîrokên kêm, diyarde dike ev site bi çi ye.',
	'AdminName'					=> 'Rêveberê siteyê:',
	'AdminNameInfo'				=> 'Navê karhatî ya kesê ku berpirahûrîya alîkarîya giştî ya siteyê dike. Ev nav ji bo destûrkirina gihîştina destekî kirin tê, lê pêşniyar e ku bi navê rêveberê sereke yê siteyê re weş bibe.',

	'LanguageSection'			=> 'Ziman',
	'DefaultLanguage'			=> 'Zimanê paşguzdan:',
	'DefaultLanguageInfo'		=> 'Zimanê peyvên ku li karhatîyên qeydkirî nebinan nîşan dane, û sazdayên locale tê destpeke dike.',
	'MultiLanguage'				=> 'Hêmezimanî:',
	'MultiLanguageInfo'			=> 'Karûdana hilbijartina zimanê li her rûpelê were çalak bike.',
	'AllowedLanguages'			=> 'Zimanên destekkirî:',
	'AllowedLanguagesInfo'		=> 'Pêşniyar e tenê koma zimanên ku hûn bixwazin biçûkin hilbijêrin, eger ne hilbijêrin hemû ziman hilbijêrin.',

	'CommentSection'			=> 'Şîroven',
	'AllowComments'				=> 'Şîrovan destek bike:',
	'AllowCommentsInfo'			=> 'Şîrovan tenê ji bo karhatîyên qeydkirî an mê veke, an jî li hemû siteyê bigire.',
	'SortingComments'			=> 'Sêkirina şîrovan:',
	'SortingCommentsInfo'		=> 'Rêza nîşandana şîroven ê rûpelê diguhêzîne, bi şêwemek ku şîroveya herî nû AN ya herî kevn li jorê be.',
	'CommentsOffset'			=> 'Rûpela şîrovan:',
	'CommentsOffsetInfo'		=> 'Rûpela şîrovan ku paşguzdan were nîşan de',

	'ToolbarSection'			=> 'Çem',
	'CommentsPanel'				=> 'Panela şîrovan:',
	'CommentsPanelInfo'			=> 'Nîşandana paşguzdan a şîrovan di binê rûpelê de.',
	'FilePanel'					=> 'Panela pellan:',
	'FilePanelInfo'				=> 'Nîşandana paşguzdan a pelan vegerdan di binê rûpelê de.',
	'TagsPanel'					=> 'Panela etîketan:',
	'TagsPanelInfo'				=> 'Nîşandana paşguzdan a panelê etîketan di binê rûpelê de.',

	'NavigationSection'			=> 'Rêbername',
	'ShowPermalink'				=> 'Permalinking nîşan de:',
	'ShowPermalinkInfo'			=> 'Nîşandana paşguzdan a permalinkingê ji bo versîyona niha ya rûpelê.',
	'TocPanel'					=> 'Panela tabloya naverokê:',
	'TocPanelInfo'				=> 'Panela tabloya naverokê ya paşguzdan a rûpele (dema dibe xweza biçûne mîzêran hew dike).',
	'SectionsPanel'				=> 'Panela parzeman:',
	'SectionsPanelInfo'			=> 'Paşguzdan, panela rûpelên nêzîk nîşan de (dema dibe xweza biçûne mîzêran hew dike).',
	'DisplayingSections'		=> 'Parzemana nîşandan:',
	'DisplayingSectionsInfo'	=> 'Eger sazdayên jorê hatine saz kirin, bêe ka tenê rûpelên binelî ê rûpelê (<em>jêr</em>), tenê hestê (<em>jor</em>), herikê, an jî din (<em>dara</em>) were nîşan bike.',
	'MenuItems'					=> 'Hevokên meniyê:',
	'MenuItemsInfo'				=> 'Hejmara paşguzdan a hevokên meniyê yê nîşan kirin (dema dibe xweza biçûne mîzêran hew dike).',

	'HandlerSection'			=> 'Destpêkar',
	'HideRevisions'				=> 'Revîzyonan bideşke:',
	'HideRevisionsInfo'			=> 'Nîşandana paşguzdan a revîzyonên rûpelê.',
	'AttachmentHandler'			=> 'Destpêkara vegerdanê çalak bike:',
	'AttachmentHandlerInfo'		=> 'Nîşandana destpêkara vegerdanê destek dike.',
	'SourceHandler'				=> 'Destpêkara çavkaniyê çalak bike:',
	'SourceHandlerInfo'			=> 'Nîşandana destpêkara çavkaniyê destek dike.',
	'ExportHandler'				=> 'Destpêkara werekerê XML çalak bike:',
	'ExportHandlerInfo'			=> 'Nîşandana destpêkara werekerê XML destek dike.',

	'DiffModeSection'			=> 'Modên ferqê',
	'DefaultDiffModeSetting'	=> 'Moda ferqê ya paşguzdan:',
	'DefaultDiffModeSettingInfo'=> 'Moda ferqê yê hilbijêra paşguzdan.',
	'AllowedDiffMode'			=> 'Modên ferqê yê destekkirî:',
	'AllowedDiffModeInfo'		=> 'Pêşniyar e tenê modên ferqê yê ku hûn bixwazin biçûkin hilbijêrin, eger ne hilbijêrin hemû mod hilbijêrin.',
	'NotifyDiffMode'			=> 'Moda ferqê ya agahîdanê:',
	'NotifyDiffModeInfo'		=> 'Moda ferqê yê di bedena e-mailê de ji bo agahîdanan tê biçûkir.',

	'EditingSection'			=> 'Guhêzandin',
	'EditSummary'				=> 'Kurteya guhêzandinê:',
	'EditSummaryInfo'			=> 'Kurteya guhêzandinê di moda guhêzandinê de nîşan dide.',
	'MinorEdit'					=> 'Guhêzandina biçûk:',
	'MinorEditInfo'				=> 'Vebijêrka guhêzandina biçûk di moda guhêzandinê de çalak dike.',
	'SectionEdit'				=> 'Guhêzandina parzemê:',
	'SectionEditInfo'			=> 'Tenê guhêzandina parzema rûpelekê çalak dike.',
	'ReviewSettings'			=> 'Nêzirkirin:',
	'ReviewSettingsInfo'		=> 'Vebijêrka nêzirkirinê di moda guhêzandinê de çalak dike.',
	'PublishAnonymously'		=> 'Wereşûkirina bênav destek bike:',
	'PublishAnonymouslyInfo'	=> 'Karhatîyan destek dike bi bênav wereşûkirin (navê bideşke).',

	'DefaultRenameRedirect'		=> 'Dema navjêkirinê, wereşûkirinê çêke:',
	'DefaultRenameRedirectInfo'	=> 'Paşguzdan, wereşûkirineke bo navnîşana kevn a rûpelê hat navjêkirin wereşûkirin tê bidest.',
	'StoreDeletedPages'			=> 'Rûpelên jêkirî bihêz:',
	'StoreDeletedPagesInfo'		=> 'Dema hûn rûpel, şîrove an jî pel jê bikin, ew di parzema taybetê de bihêz, ku ew ji bo nêzirkirin û vegirtinê bo demekê (şawe jorê) were bigihêzin.',
	'KeepDeletedTime'			=> 'Dema tomarkirina rûpelên jêkirî:',
	'KeepDeletedTimeInfo'		=> 'Dema bi roj. Tenê bi vebijêrka berî re wate ye. Sifir biçûyê da ku heyman nehatin jêkirin (di vî rewşê de rêveber dikare "kereta" bi destan paq bike).',
	'PagesPurgeTime'			=> 'Dema tomarkirina revîzyonên rûpelan:',
	'PagesPurgeTimeInfo'		=> 'Versîyonên kevn di nav hejmara rojên dayê de bi awayekî otomatîk jê dike. Eger hûn sifir binivîsin, versîyonên kevn na dibe jê bê.',
	'EnableReferrers'			=> 'Referans çalak bike:',
	'EnableReferrersInfo'		=> 'Afirandina û nîşandana referansên derveyî destek dike.',
	'ReferrersPurgeTime'		=> 'Dema tomarkirina referansan:',
	'ReferrersPurgeTimeInfo'	=> 'Dîroka rûpelên derveyî yê referans dikin ji hejmara rojên dayê zêde negirêztin. Sifir biçûyê da ku referans nehatin jêkirin (loma ji bo siteyê biçûkxweş herî dibe ba sersar bike).',
	'EnableCounters'			=> 'Hejmarên hilînan:',
	'EnableCountersInfo'		=> 'Hejmarên hilînan li her rûpelê destek dike û nîşandana statîstîkên hêsan çalak dike. Dîtinên xwemêrê rûpelê hesab nake.',

	// Syndication settings
	'SyndicationSettingsInfo'		=> 'Sazdayên paşguzdan a sindîkasyonên webê ji bo sitey we kontrol bike.',
	'SyndicationSettingsUpdated'	=> 'Sazdayên sindîkasyonê hatin guhêzandin.',

	'FeedsSection'				=> 'Feedên',
	'EnableFeeds'				=> 'Feed çalak bike:',
	'EnableFeedsInfo'			=> 'Feedên RSS ê di hemû wîkî de çalak an çûkir dike.',
	'XmlChangeLink'				=> 'Moda têkştîya feedê guherandin:',
	'XmlChangeLinkInfo'			=> 'Diyarde dike hevokên feedê guherandinên XML têkstî biçîyan.',
	'XmlChangeLinkMode'			=> [
		'1'		=> 'nîşana ferqê',
		'2'		=> 'rûpela nûvekirî',
		'3'		=> 'lîsteya revîzyonan',
		'4'		=> 'rûpela niha',
	],

	'XmlSitemap'				=> 'Sitemap XML:',
	'XmlSitemapInfo'			=> 'Pela XML bi navê %1 di peldanka xml de çêke. Hûn dikarê navbriya sitemapê di pela robots.txt a di navhara rêza we de bi şêwema jorê zêde bike:',
	'XmlSitemapGz'				=> 'Kompresyona sitemapê XML:',
	'XmlSitemapGzInfo'			=> 'Eger hûn bixwazin, hûn dikarê pelê nivîsî ya sitemapê bi gzip kompres bike da ku hewû bandwidtha wey kêm bike.',
	'XmlSitemapTime'			=> 'Dema çêkirina sitemapê XML:',
	'XmlSitemapTimeInfo'		=> 'Sitemapê tenê yekcar di nav hejmara rojên dayê de çêke. Sifir biafê da ku di her guhêzandina rûpelê de çêkirin.',

	'SearchSection'				=> 'Lêger',
	'OpenSearch'				=> 'OpenSearch:',
	'OpenSearchInfo'			=> 'Pela diyarî OpenSearch di peldanka XML de çêke û kêfkirina pêvekê lêgerê di serê HTML de çalak dike.',
	'SearchEngineVisibility'	=> 'Motên lêgerê blok bike (nîşanbûna motên lêgerê):',
	'SearchEngineVisibilityInfo'=> 'Motên lêgerê blok bike, lê lêdana adî destek bike. Sazdayên rûpelê bi ser tê de. <br>Motên lêgerê lêpazî bike ku ev siteyê indeksekirî bin. Li ser DESTPÊKARÊ motên lêgerê ye ku reqêbê biçiribin.',



	// Appearance settings
	'AppearanceSettingsInfo'	=> 'Sazdayên paşguzdan a nîşandanê ji bo sitey we kontrol bike.',
	'AppearanceSettingsUpdated'	=> 'Sazdayên dînbilindê hatin guhêzandin.',

	'LogoOff'					=> 'Çûkirî',
	'LogoOnly'					=> 'logo',
	'LogoAndTitle'				=> 'logo û sernav',

	'LogoSection'				=> 'Logo',
	'SiteLogo'					=> 'Logoya siteyê:',
	'SiteLogoInfo'				=> 'Logoya we bi gelemperî di qunciya rastê jor a aberguhê de tê nîşandan. Qebirka herî mezin 2 MiB e. PîvanênOptimal 255 pîkselî fire û 55 pîkselî bilind in.',
	'LogoDimensions'			=> 'Pîvanên logoyê:',
	'LogoDimensionsInfo'		=> 'Fire û bilindiya logoyê nîşankirî.',
	'LogoDisplayMode'			=> 'Moda nîşandana logoyê:',
	'LogoDisplayModeInfo'		=> 'Dînbilinda logoyê diyar dike. Paşguzdan çûkirî ye.',

	'FaviconSection'			=> 'Favicon',
	'SiteFavicon'				=> 'Faviconê siteyê:',
	'SiteFaviconInfo'			=> 'Îkona kurt a we, an jî favicon, di sernavbara navnîşanê, hilok û bijarekerên browserên pirî de tê nîşandan. Ev faviconê mîzêrê we bidest bike.',
	'SiteFaviconTooBig'			=> 'Favicon ji 64 × 64 px zêde ye.',
	'ThemeColor'				=> 'Renga mîzêrê ji bo sernavbara navnîşanê:',
	'ThemeColorInfo'			=> 'Browser rengê sernavbara navnîşanê yê her rûpelê bi renga CSS yê dayê tê saz kirin.',
	'ColorScheme'				=> 'Şêma rengi:',
	'ColorSchemeInfo'			=> 'Şêma rengi ya wîkî. Karhatîyên qeydkirî nebinan û karhatîyên nû ev şêma dibine; karhatîyên qeydkirî dikarê di sazdayên xwe de biguhêzînin.',
	'ColorSchemeAuto'			=> 'Otomatîk (sîstêm)',
	'ColorSchemeLight'			=> 'Rûn',
	'ColorSchemeDark'			=> 'Tarî',

	'LayoutSection'				=> 'Xebat',
	'Theme'						=> 'Mîzêr:',
	'ThemeInfo'					=> 'Dîzayna mîzêrê ku siteyê paşguzdan biçûke.',
	'ResetUserTheme'			=> 'Hemû mîzêrên karhatîyan sê bike:',
	'ResetUserThemeInfo'		=> 'Hemû mîzêrên karhatîyan sê dike. Hişyarî: Ev kar were biguhêzîne hemû mîzêrên karhatîyan hilbijêra were mîzêrê paşguzdan ya giştî were vegirtin.',
	'SetBackUserTheme'			=> 'Hemû mîzêrên karhatîyan vegerîne mîzêrê %1.',
	'ThemesAllowed'				=> 'Mîzêrên destekkirî:',
	'ThemesAllowedInfo'			=> 'Mîzêrên destekkirî hilbijêre, ku karhatî dikarê hilbijêre; eger ne hilbijêrin, hemû mîzêrên hey hene destek kirin.',
	'ThemesPerPage'				=> 'Mîzêr li her rûpelê:',
	'ThemesPerPageInfo'			=> 'Mîzêr li her rûpelê destek bike, ku xwemêrê rûpelê dikarê bi taybetiyên rûpelê hilbijêre.',


	'StickyRails'				=> 'Panelên alîkî yên sabît:',
	'StickyRailsInfo'			=> 'Paşguzdan a siteyê ji bo dara rûpelan ya çepê û tabloya naverokê ya rastê. Karhatîyên têkevî dikarê di Sazdayên karhatî → Rêbername de bi ser tê biafê.',

	'StickyRailMode'			=> 'Moda xebata panelan:',
	'StickyRailModeInfo'		=> 'Panela di çarçoya naverokê ya sereke de çawa cî biçûnin.',
	'StickyRailModeAuto'		=> 'Otomatîk',
	'StickyRailModeOutside'		=> 'Derveyî',
	'StickyRailModeInside'		=> 'Navberî',

	'StickyRailWidth'			=> 'Fireya panelan:',
	'StickyRailWidthInfo'		=> 'Fireya her panelê alîkî di pîkselan de (li tevahî siteyê; li bo her karhatîyê nebinivîsandî ye).',

	'StickyToc'					=> 'Tabloya naverokê:',
	'StickyTocInfo'				=> 'Paşguzdan ji bo tabloya naverokê ya sabît a rastê.',
	'StickyTocEnable'			=> 'Paşguzdan çalak bike',
	'StickyTocComments'			=> 'Sernavên şîrovan jî bihêzine',
	'StickyTocNeighbours'		=> 'Hestên nenas:',
	'StickyTocNeighboursTip'	=> '(0 = hemû nîşan de)',
	'StickyTocMin'				=> 'Kêmîna sernavên berî nîşandan:',

	'StickyTree'				=> 'Dara rûpelan:',
	'StickyTreeInfo'			=> 'Paşguzdan ji bo dara hestan ya sabît a çepê.',
	'StickyTreeEnable'			=> 'Paşguzdan çalak bike',
	'StickyTreeParent'			=> 'Rûpela ji daye nîşan de',
	'StickyTreeSiblings'		=> 'Rûpelên hevbeş nîşan de',
	'StickyTreeChildren'		=> 'Rûpelên zarok nîşan de',
	'StickyTreeAncestors'		=> 'Rêya dîrok nîşan de',
	'StickyTreeDepth'			=> 'Qata rûpelên zarok:',

	// System settings
	'SystemSettingsInfo'		=> 'Koma parametreyên ku ji bo sazkirina bi hest a siteyê berpirahûrî ye. Ne biguhêzînin heta hûn ji karên wan bawer xwe.',
	'SystemSettingsUpdated'		=> 'Sazdayên sîstêmê hatin guhêzandin',

	'DebugModeSection'			=> 'Moda çemandinê',
	'DebugMode'					=> 'Moda çemandinê:',
	'DebugModeInfo'				=> 'Derxistina û derdan daneyên telemetriyê di derbarê dema xebatkirina perguhêzê. Têbînî: Moda hestgehûrî têdî jî şertên zêde li jê de bêye bo bîra veqetkirî, bi taybetî ji bo operasyonên zêde çavkanî, wek nuçeyekirina bazay daneyan û berdestkirina wê.',
	'DebugModes'	=> [
		'0'		=> 'çemandin çûkirî ye',
		'1'		=> 'tenê dema giştî ya xebatkirinê',
		'2'		=> 'dema tamî',
		'3'		=> 'hestgehûrî (DBMS, paşbend, h.d.)',
	],
	'DebugSqlThreshold'			=> 'Sereke performansa RDBMS:',
	'DebugSqlThresholdInfo'		=> 'Di moda çemandina bi hestgehûrî, tenê pirsaryn ku ji hejmara saniyeyên têdestpeke kirî dirêj in were rapor bike.',
	'DebugAdminOnly'			=> 'Çemandina girtî:',
	'DebugAdminOnlyInfo'		=> 'Daneyên çemandinê yê perguhêzê (û DBMS) tenê ji bo rêveberê nîşan de.',

	'CachingSection'			=> 'Sazdayên paşbendê',
	'Cache'						=> 'Rûpelên nîşankirî paşbend bike:',
	'CacheInfo'					=> 'Rûpelên nîşankirî di paşbenda lokal de tomar bike da ku destpêkirina şopa were zêde bêzî. Tenê ji bo karhatîyên qeydkirî nebinan derbasdar e.',
	'CacheTtl'					=> 'Dema zindana rûpelên paşbendî:',
	'CacheTtlInfo'				=> 'Rûpelan tenê ji hejmara saniyeyên têdestpeke kirî zêde paşbend neke.',
	'CacheSql'					=> 'Pirsaryn DBMS paşbend bike:',
	'CacheSqlInfo'				=> 'Paşbenda lokal a encamên hin pirsaryn SQL yên bi çavkanî re heye bihêz.',
	'CacheSqlTtl'				=> 'Dema zindana pirsaryn SQL yên paşbendî:',
	'CacheSqlTtlInfo'			=> 'Encamên pirsaryn SQL tenê ji hejmara saniyeyên têdestpeke kirî zêde paşbend neke. Nimûneyên ji 1200 zêde nehatin xweşkirin.',

	'LogSection'				=> 'Sazdayên têkêdayê',
	'LogLevelUsage'				=> 'Bikaranîna têkêdayê:',
	'LogLevelUsageInfo'			=> 'Hemûtiya herî kêm a bûyên ku di têkêdayê de tê tomarkirin.',
	'LogThresholds'	=> [
		'0'		=> 'têkêdayê negirêztin',
		'1'		=> 'tenê qata kritîkî',
		'2'		=> 'ji qata herî bilind',
		'3'		=> 'ji qata bilind',
		'4'		=> 'di nîşteman',
		'5'		=> 'ji qata nîzik',
		'6'		=> 'qata herî kêm',
		'7'		=> 'hemû were tomarkirin',
	],
	'LogDefaultShow'			=> 'Moda nîşandana têkêdayê:',
	'LogDefaultShowInfo'		=> 'Bûyên bi hemûtiya herî kêm ku paşguzdan di têkêdayê de tê nîşandan.',
	'LogModes'	=> [
		'1'		=> 'tenê qata kritîkî',
		'2'		=> 'ji qata herî bilind',
		'3'		=> 'ji qata bilind',
		'4'		=> 'nîşteman',
		'5'		=> 'ji qata nîzik',
		'6'		=> 'ji qata herî kêm',
		'7'		=> 'hemû nîşan de',
	],
	'LogPurgeTime'				=> 'Dema tomarkirina têkêdayê:',
	'LogPurgeTimeInfo'			=> 'Têkêdayên bûyên ji hejmara rojên têdestpeke kirî bi paş paq bike.',

	'PrivacySection'			=> 'Taybetî',
	'AnonymizeIp'				=> 'Navnîşanên IP ya karhatîyan bênav bike:',
	'AnonymizeIpInfo'			=> 'Navnîşanên IP yê ku derbasdar ne bênav bike (yani rûpel, revîzyon an jî referans).',

	'ReverseProxySection'		=> 'Proxy ya hilberand',
	'ReverseProxy'				=> 'Proxy ya hilberand biçûyê:',
	'ReverseProxyInfo'			=> 'Biçûkxweş eku hûn dike wek sernavbara navnîşanê yê klîyentê biçûkxweş were diyar bike, ev sazdayê çalak bike bi nimûnekirina agahiyên di sernavên X-Forwarded-For de hatine tomarkirin. Sernavên X-Forwarded-For mekanîzmeke standard e bo destpêkkirina sîstemên klîyentê yê ku biçûya serverekê proxy ya hilberand, wek Squid an Pound. Serverên proxy ya hilberand gelemperî tê biçûyê bo zêdekirina performansa siteyên biçûkxweş, û dikarê feydeyên din jî yê welehî, paşbendê an şifrekirinê were bide. Eger ev lêşkeriya WackoWiki di paşkê proxy ya hilberand de bihere, ev sazdayê divê çalak bike da ku agahîya rast ya navnîşana IP di sîstemên pêşvebirina danîşanê, têkêdayên, statîstîk û rêvebirina gihîştina WackoWiki de hatibe bicaptin; eger hûn di vî sazdayê de nebinêzînin, proxy ya hilberand tune, an WackoWiki di hostingekî hevpar de bihere, ev sazdayê divê çûkirî bimire.',
	'ReverseProxyHeader'		=> 'Sernavê proxy ya hilberand:',
	'ReverseProxyHeaderInfo'	=> "Eger servera proxy ya we navnîşana IP ya klîyentê di sernavekê de bişîne\n									 ji X-Forwarded-For dinê, ev nirhê biafê. Sernavê \"X-Forwarded-For\" lîsteyekê ji navnîşanan IP ye ku bi virgûlê veqetandin,\n									 tenê ya dawî (ya çepê) were biçûye.",
	'ReverseProxyAddresses'		=> 'reverse_proxy komek navnîşanên IP qebûl dike:',
	'ReverseProxyAddressesInfo'	=> "Her hokê komek navnîşana IP ya yekê ji proxy ya hilberana we ye.\n									 Eger ev kome biçûyê, WackoWiki agahiyên di sernavên X-Forwarded-For de tomarkirî\n									 tenê êşan dike eger navnîşana IP ya dûr yekê ji wan be, yani daxazana biçûkxweş yê we\n									 yê servera webê biçû ji yekê ji proxy ya hilberana we were. Eger ne, klîyent dikarê\n									 sernavên X-Forwarded-For ê sazdar bike û biçûkxweş were bağlê bi servera webê we, wek\n									 navnîşana IP ya xwe bide bike.",

	'SessionSection'				=> 'Rêvekirina danîşanê',
	'SessionStorage'				=> 'Depoya danîşanê:',
	'SessionStorageInfo'			=> 'Ev sazday diyar dike daneyên danîşanê li ku tê deponirin. Paşguzdan, depo ya pelan an ya bazay daneyan hilbijêra ye.',
	'SessionModes'	=> [
		'1'		=> 'Pel',
		'2'		=> 'Baza daneyan',
	],
	'SessionNotice'					=> 'Agahîya dawîkirina danîşanê:',
	'SessionNoticeInfo'				=> 'Sebaba dawîkirina danîşanê nîşan dide.',
	'LoginNotice'					=> 'Agahîya têkevinê:',
	'LoginNoticeInfo'				=> 'Agahîya têkevinê nîşan dide.',

	'RewriteMode'					=> '<code>mod_rewrite</code> biçûyê:',
	'RewriteModeInfo'				=> "Eger servera webê we pişgirtina vî taybetî hene, çalak bike da ku navnîşanên rûpelan \"xweş\" bike.<br>\n										<span class=\"cite\">Nirhê dikarê dema xebatê de heta bi sernavên din were bihatwerzin, çûkirî be jî, eger HTTP_MOD_REWRITE çalak be.",

	// Permissions settings
	'PermissionsSettingsInfo'		=> 'Parametreyên ku berpirahûrîya kontrolê ya gihîştina û destûran e.',
	'PermissionsSettingsUpdated'	=> 'Sazdayên destûran hatin guhêzandin',

	'PermissionsSection'		=> 'Hûqûn û îmtiyazan',
	'ReadRights'				=> 'Hûqûna xwendinê ya paşguzdan:',
	'ReadRightsInfo'			=> 'Paşguzdan ji bo rûpelên koka hatine dayîn, û ji bo rûpelên ku ACLên ji daye wan nebinê tê destpeke kirin.',
	'WriteRights'				=> 'Hûqûna binivîsandinê ya paşguzdan:',
	'WriteRightsInfo'			=> 'Paşguzdan ji bo rûpelên koka hatine dayîn, û ji bo rûpelên ku ACLên ji daye wan nebinê tê destpeke kirin.',
	'CommentRights'				=> 'Hûqûna şîroveyê ya paşguzdan:',
	'CommentRightsInfo'			=> 'Paşguzdan ji bo rûpelên koka hatine dayîn, û ji bo rûpelên ku ACLên ji daye wan nebinê tê destpeke kirin.',
	'CreateRights'				=> 'Hûqûna afirandina rûpela binelî ya paşguzdan:',
	'CreateRightsInfo'			=> 'Paşguzdan ji bo rûpelên binelî hatine dayîn.',
	'UploadRights'				=> 'Hûqûna barkirinê ya paşguzdan:',
	'UploadRightsInfo'			=> 'Hûqûnên barkirinê ya paşguzdan.',
	'RenameRights'				=> 'Hûqûna navjêkirina global:',
	'RenameRightsInfo'			=> 'Lîsteya destûran ku destûr didin rûpelên bi serbixwezin were navjê bike (koç bike).',

	'LockAcl'					=> 'Hemû ACL\'an kilît bike bo tenê xwendin:',
	'LockAclInfo'				=> '<span class="cite">Sazdayên ACL ji bo hemû rûpelan were serbinivîse û tenê bo xwendinê tê destpeke kirin.</span><br>Ev dikarê bêhimûl be eger projeyek biqurtiye, hûn bixwazin bo demekê guhêzandinê biçêwere bo sedata ewlehiyê, an jî wek bersivkê lezîm ji bo kêmeyeke an jî girêzeyek.',
	'HideLocked'				=> 'Rûpelên negihîştî bideşke:',
	'HideLockedInfo'			=> 'Eger karhatî destûra xwendina rûpelê nîn, ew di lîsteyên din ê rûpelan de bideşke (loma têkştîya di nivîsê de hêşirê were nîşan dike).',
	'RemoveOnlyAdmins'			=> 'Tenê rêveberan dikarê rûpelên jê bikin:',
	'RemoveOnlyAdminsInfo'		=> 'Ji hemûyan re, ji rêveberan der apart, destûra jêkirina rûpelan bidê. Sereke sîr jî bo xwemêrên rûpelên asadî tê têbidin.',
	'OwnersRemoveComments'		=> 'Xwemêrên rûpelan dikarê şîroven jê bikin:',
	'OwnersRemoveCommentsInfo'	=> 'Bawer xwe weke xwemêrên rûpelan şîroven ê rûpelên xwe moderasyon bike.',
	'OwnersEditCategories'		=> 'Xwemêr dikarê komên rûpelan guhêzînin:',
	'OwnersEditCategoriesInfo'	=> 'Bawer xwe weke xwemêr lîsteya komên rûpelan ya sitey we biguhêzînin (peyvan zêde bike, peyvan jê bike), dike ji bo rûpelekê.',
	'TermHumanModeration'		=> 'Termîna moderasyona mirovan:',
	'TermHumanModerationInfo'	=> 'Moderatoran tenê dikarê şîroven guhêzînin eger wan ji hejmara rojên dayê zêde kêfî nehatine dayîn (ev sînorkirî li şîroveya dawî ya mijarê tê nê têbidin).',

	'UserCanDeleteAccount'		=> 'Bawer xwe weke karhatî hesabên xwe jê bikin',

	// Security settings
	'SecuritySettingsInfo'		=> 'Parametreyên ku berpirahûrîya ewlehiya giştî ya platformê, sînorkirinên ewlehiyê û hêmayên din ê ewlehiyê e.',
	'SecuritySettingsUpdated'	=> 'Sazdayên ewlehiyê hatin guhêzandin',

	'AllowRegistration'			=> 'Qeydkirin bi serhêz:',
	'AllowRegistrationInfo'		=> 'Qeydkirina karhatîyan veke. Veçirna ev sazdayê qeydkirina-azad dike, loma rêveberê siteyê hêz dikarê karhatî qeyd bike.',
	'ApproveNewUser'			=> 'Karhatîyên nû ferghên bike:',
	'ApproveNewUserInfo'		=> 'Bawer xwe dike rêveberan karhatîyan ferghên bikin piştî qeydkirinê. Tenê karhatîyên ferghengkirî tê destpeke bike têkevinê li siteyê.',
	'PersistentCookies'			=> 'Cookie\'yên daimî:',
	'PersistentCookiesInfo'		=> 'Bawer xwe weke cookie\'yên daimî were bidin.',
	'DisableWikiName'			=> 'WikiName çûkirî bike:',
	'DisableWikiNameInfo'		=> 'Bikaranîna mecbûrî ya WikiName ji bo karhatîyan çûkirî bike. Qeydkirina karhatîyan bi navên lêstikên kevn destek dike di şûna navên mecbûrî yê bi forma CamelCase (yani NameSurname).',
	'UsernameLength'			=> 'Dirêjya navê karhatî:',
	'UsernameLengthInfo'		=> 'Hejmara herî kêm û herî zêde ya karakteran di navên karhatîyan de.',

	'EmailSection'				=> 'E-mail',
	'AllowEmailReuse'			=> 'Bikaranîna navnîşana e-mailê destek bike:',
	'AllowEmailReuseInfo'		=> 'Karhatîyên din dikarê bi navnîşana e-mailê yek qeyd bikin.',
	'EmailConfirmation'			=> 'Piştrastkirina e-mailê mecbûrî bike:',
	'EmailConfirmationInfo'		=> 'Dema karhatî divê navnîşana e-maila xwe piştrast bike berî têkevinê.',
	'AllowedEmailDomains'		=> 'Navdomainên e-mailê yê destekkirî:',
	'AllowedEmailDomainsInfo'	=> 'Navdomainên e-mailê bi virgûlê veqetandin, mînak <code>example.com, local.lan</code> h.d. Eger têdestpeke nekirin, hemû navdomainên e-mailê destek kirin.',
	'ForbiddenEmailDomains'		=> 'Navdomainên e-mailê yê qedûk kirî:',
	'ForbiddenEmailDomainsInfo'	=> 'Navdomainên e-mailê yê qedûk kirî bi virgûlê veqetandin, mînak <code>example.com, local.lan</code> h.d. Tenê eger lîsteya navdomainên destekkirî vala be derbasdar e.',

	'CaptchaSection'			=> 'CAPTCHA',
	'EnableCaptcha'				=> 'Captcha çalak bike:',
	'EnableCaptchaInfo'			=> 'Eger çalak be, captcha di van rewşan de were nîşan de, an eger serkeke ewlehiyê were gihîşt.',
	'CaptchaComment'			=> 'Şîrove nû:',
	'CaptchaCommentInfo'		=> 'Weke parastina li dijî spamê, karhatîyên qeydkirî nebinan divê captcha temam bike berî ku şîrove wereşûkirin.',
	'CaptchaPage'				=> 'Rûpele nû:',
	'CaptchaPageInfo'			=> 'Weke parastina li dijî spamê, karhatîyên qeydkirî nebinan divê captcha temam bike berî ku rûpele nû were dayîn.',
	'CaptchaEdit'				=> 'Guhêzandina rûpelê:',
	'CaptchaEditInfo'			=> 'Weke parastina li dijî spamê, karhatîyên qeydkirî nebinan divê captcha temam bike berî ku rûpel were guhêzandin.',
	'CaptchaRegistration'		=> 'Qeydkirin:',
	'CaptchaRegistrationInfo'	=> 'Weke parastina li dijî spamê, karhatîyên qeydkirî nebinan divê captcha temam bike berî ku qeyd bûn.',

	'TlsSection'				=> 'Sazdayên TLS',
	'TlsConnection'				=> 'Girêngiya TLS:',
	'TlsConnectionInfo'			=> 'Girêngiya bi TLS ewle bike biçûyê. <span class="cite">Serwera sertifîkayên TLS yê pêwîstî yê berîhatiyê çalak bike, eger ne wê hûn gihîştina panelê rêvebirî wê bibihîzin!</span><br>Ew herûha diyar dike ka rûdesta Cookie Secure çalak an nabe: Rûdesta <code>secure</code> diyar dike ka cookie tenê biçûkê bi girêngiyên ewle bişandin.',
	'TlsImplicit'				=> 'TLS mecbûrî:',
	'TlsImplicitInfo'			=> 'Klîyentê bi zorê ji HTTP were bağlê bi HTTPS. Eger ev sazdayê çûkirî be, klîyent dikarê siteyê bi kanaleyek HTTP vekirî were bihêz.',

	'HttpSecurityHeaders'		=> 'Sernavên ewlehiyê HTTP',
	'EnableSecurityHeaders'		=> 'Sernavên ewlehiyê çalak bike:',
	'EnableSecurityHeadersinfo'	=> 'Sernavên ewlehiyê saz bike (didine frame, parastina clickjacking/XSS/CSRF). <br>CSP dikarê di hin rewşan de (mînak di dema pêşvekirinê) çewazî çêbibe, an eger bi pêvekên tê girî dane ku bi çavkaniyên derveyî yê wek wêneyan an skriptan girî dane. <br>Çûkirina Content Security Policy tehdîdekî ewlehiyê ye!',
	'Csp'						=> 'Siyaseta ewlehiya naverokê (CSP):',
	'CspInfo'					=> 'Sazkirina CSP bi qarar dayina siyasetên ku hûn bixwazin tê bicîhkirin, û paşê sazkirina wan û biçûkirina Content-Security-Policy ji bo avahirina siyasetê we tê bibêjîn.',
	'PolicyModes'	=> [
		'0'		=> 'çûkirî',
		'1'		=> 'hiqûqî',
		'2'		=> 'taybet',
	],
	'PermissionsPolicy'			=> 'Siyaseta destûran:',
	'PermissionsPolicyInfo'		=> 'Sernavê HTTP Permissions-Policy mekanîzmekê dide ji bo çalakkirina an çûkirina bilêzane taybetên browserê yê din bi awayekî eşkare.',
	'ReferrerPolicy'			=> 'Siyaseta referansan:',
	'ReferrerPolicyInfo'		=> 'Sernavê HTTP Referrer-Policy diyar dike ku kîjan agahîya referansê, ku di sernavê Referer de hatî şandin, di cevaban de were zêde bike.',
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

	'UserPasswordSection'		=> 'Mayêna paswordên karhatîyan',
	'PwdMinChars'				=> 'Kêmîna dirêjya paswordê:',
	'PwdMinCharsInfo'			=> 'Paswordên dirêjtir bi zorê ji paswordên kurtir ewlehiyetir in (mînak 12 heta 16 karakter).<br>Bikaranîna cümleyên derbarî bi şûna paswordan were teşwîq kirin.',
	'AdminPwdMinChars'			=> 'Kêmîna dirêjya paswordê rêvebirî:',
	'AdminPwdMinCharsInfo'		=> 'Paswordên dirêjtir bi zorê ji paswordên kurtir ewlehiyetir in (mînak 15 heta 20 karakter).<br>Bikaranîna cümleyên derbarî bi şûna paswordan were teşwîq kirin.',
	'PwdCharComplexity'			=> 'Tewiklîya paswordê ya pêwîstî:',
	'PwdCharClasses'	=> [
		'0'		=> 'nehat testkirin',
		'1'		=> 'her harf + hejmar',
		'2'		=> 'mezin û piçûk + hejmar',
		'3'		=> 'mezin û piçûk + hejmar + karakter',
	],
	'PwdUnlikeLogin'			=> 'Tewiklîya zêde:',
	'PwdUnlikes'	=> [
		'0'		=> 'nehat testkirin',
		'1'		=> 'pasword bi têkevinê wek nabe',
		'2'		=> 'pasword navê karhatî dihewile na',
	],

	'LoginSection'				=> 'Têkevin',
	'MaxLoginAttempts'			=> 'Hejmara herî zêde ya helbûnên têkevinê li her navê karhatî:',
	'MaxLoginAttemptsInfo'		=> 'Hejmara helbûnên têkevinê yê ji bo hesabekê yekê destek kirin berî ku karê antî-spambot were çalak kirin. 0 binivîse da ku karê antî-spambot ji bo hesabên karhatîyên din were neçalak kirin.',
	'IpLoginLimitMax'			=> 'Hejmara herî zêde ya helbûnên têkevinê li her navnîşana IP:',
	'IpLoginLimitMaxInfo'		=> 'Sereke helbûnên têkevinê yê ji bo navnîşana IP ya yekê destek kirin berî ku karê antî-spambot were çalak kirin. 0 binivîse da ku karê antî-spambot ji hespeta navnîşanên IP were neçalak kirin.',

	'FormsSection'				=> 'Formulên',
	'FormTokenTime'				=> 'Dema herî zêde ji bo bişandina formulên:',
	'FormTokenTimeInfo'			=> 'Dema ku karhatî hêye da formulê bişandê (bi saniyeyan).<br> Têbînî bike ku formul dikarê nederbasdar bibe eger danîşana bi dawî bê, çiçi ev sazdayê bê.',

	'SessionLength'				=> 'Dewîma cookie ya danîşanê:',
	'SessionLengthInfo'			=> 'Dema zindana cookie ya danîşana karhatî ya paşguzdan (bi roj).',
	'CommentDelay'				=> 'Antî-flûd ji bo şîrovan:',
	'CommentDelayInfo'			=> 'Dema kêmîn a navbera wereşûkirina şîroven nû ya karhatîyan (bi saniyeyan).',
	'IntercomDelay'				=> 'Antî-flûd ji bo danîşên şaxsî:',
	'IntercomDelayInfo'			=> 'Dema kêmîn a navbera şandina peyvên taybet (bi saniyeyan).',
	'RegistrationDelay'			=> 'Kevtinaqî ya qeydê:',
	'RegistrationDelayInfo'		=> 'Kevtinaqî ya herî kêm bo tamîrkirina formata qeydê, ku mirovan ji botan were derxistin (bi saniyeyên).',

	// Formatter settings
	'FormatterSettingsInfo'		=> 'Groupa parametrên ku berpirahûna sêrê bi tine re tespît dike. Nê bicîhûnin heta hûn ji karên wan bawer bê.',
	'FormatterSettingsUpdated'	=> 'Sazkamên formatê nûkirin',

	'TextHandlerSection'		=> 'Destpêşkerê nivîsê:',
	'Typografica'				=> 'Birêznavkera tîpografî:',
	'TypograficaInfo'			=> 'Veçandina vî bijareyê dike ku lêksaziyên zêdekirina tebnîhan û tomarkirina rûpelan bilezîn.',
	'Paragrafica'				=> 'Nîşanên paragrafî:',
	'ParagraficaInfo'			=> 'Mîna bijareya berê ya, lê dibe ku tabloya naveroka xwebera bi awayyekar (<code>{{toc}}</code>) veçî bê.',
	'AllowRawhtml'				=> 'Pişgirtiya global HTML:',
	'AllowRawhtmlInfo'			=> 'Vî bijare dibe ku ji bo sîtineke vekirî nebezîhata bibe.',
	'SafeHtml'					=> 'Filtrekirina HTML:',
	'SafeHtmlInfo'				=> 'Rêgimê qestekirina objektên HTML ên xetar. Veçandina filtirê di sîtekî vekirî yê pişgirtiya HTML re <span class="underline">çok</span> nenas!',

	'WackoFormatterSection'		=> 'Formaterê Nivîsa Wîkî (Formaterê Wacko)',
	'X11colors'					=> 'Bikaranî rengên X11:',
	'X11colorsInfo'				=> 'Rengên destûbar zêde dike ji bo <code>??(color) background??</code> û <code>!!(color) text!!</code>. Veçandina vî bijareyê dike ku lêksaziyên zêdekirina tebnîhan û tomarkirina rûpelan bilezîn.',
	'WikiLinks'					=> 'Veçandina gihêstanên wîkî:',
	'WikiLinksInfo'				=> 'Gihêştana <code>CamelCaseWords</code> veçî dike: Bila weke CamelCase heta ji nû bixwe hê bişirka nû re were gihêstî neke. Ev baş e dike hata hûn di navbera/klasterên din re bixebihîzin. Bi pêşvekirinê veçî ye.',
	'BracketsLinks'				=> 'Veçandina gihêstanên bi kêşan:',
	'BracketsLinksInfo'			=> 'Syntaxa <code>[[link]]</code> û <code>((link))</code> veçî dike.',
	'Formatters'				=> 'Veçandina formateran:',
	'FormattersInfo'			=> 'Syntaxa <code>%%code%%</code> veçî dike, ku ji bo highlighterekî bi kar tê.',
	'LegacyInlineCode'			=> 'Parse bike koda inline-ê',
	'LegacyInlineCodeInfo'		=> 'Markupa wîkîyê di nav <code>##code##</code> de parse bike (<span class="cite">kevnbûyî, wê were rakê</span>)',

	'DateFormatsSection'		=> 'Formatanên tarîxê',
	'DateFormat'				=> 'Formata tarîxê:',
	'DateFormatInfo'			=> '(roj, mah, sal)',
	'TimeFormat'				=> 'Formata demê:',
	'TimeFormatInfo'			=> '(saet, deqîqe)',
	'TimeFormatSeconds'			=> 'Formata demê taybet:',
	'TimeFormatSecondsInfo'		=> '(saet, deqîqe, saniye)',
	'NameDateMacro'				=> 'Formata makroya <code>::@::</code>:',
	'NameDateMacroInfo'			=> '(nav, dem), mîna <code>UserName (17.11.2016 16:48)</code>',
	'Timezone'					=> 'Çaxa demê:',
	'TimezoneInfo'				=> 'Çaxa demê ku ji bo nîşandanê demê bi kar tê, bo mirovanên ku ne têkevdar in (mîhanê). Mirovanên têkevdar dikarin çaxa demê di sazkamên xwe de biguhêzin.',
	'AmericanDate'				=> 'Tarîxa amerîkî:',
	'AmericanDateInfo'			=> 'Ji bo îngilîzî formata tarîxa amerîkî wek lêkerekî bi kar tîne.',

	'Canonical'					=> 'Bikaranî URL-ên tam kanonîk:',
	'CanonicalInfo'				=> 'Hemû gihêst wek URL-ên mutleq di forma %1 tê avêtin. URL-ên li ser bingeha serverê di forma %2 baş e.',
	'LinkTarget'				=> 'Cihê ku gihêştên derve veçînin:',
	'LinkTargetInfo'			=> 'Her gihêstek derv di pencereyek nû ya biçûkkirê veçînite. <code>target="_blank"</code> zêde dike syntaxa gihêstê.',
	'Noreferrer'				=> 'noreferrer:',
	'NoreferrerInfo'			=> 'Dema ku bikarvan gihêstê bişopand, êdî brawzer dema sernavê HTTP referer nesender. <code>rel="noreferrer"</code> zêde dike syntaxa gihêstê.',
	'Nofollow'					=> 'nofollow:',
	'NofollowInfo'				=> 'Ji motorên lêdanê re dibêje gihêstên derve were nebandin ser rankinga rûpelê da qedexeyî di indexa motorê de. <code>rel="nofollow"</code> zêde dike syntaxa gihêstê.',
	'UrlsUnderscores'			=> 'Şêwemaya adrêsan (URL) bi xetê binîrek:',
	'UrlsUnderscoresInfo'		=> 'Mîna, %1 dibe %2 bi vî bijareyê.',
	'ShowSpaces'				=> 'Nîşana çalekên di navnavanên wîkîyê:',
	'ShowSpacesInfo'			=> 'Çalekên di navnavanên wîkîyê nîşan dide, mîna <code>MyName</code> bi <code>My Name</code> nîşan danê bi vî bijareyê.',
	'NumerateLinks'				=> 'Hejmar-gihêstkirina gihêstan di çavdêra çapkirinê:',
	'NumerateLinksInfo'			=> 'Hemû gihêst hejmar dike û di binê çavdêra çapkirinê de li nav bike bi vî bijareyê.',
	'YouareHereText'			=> 'Veçandina gihêstana ku xweya xwe dixwînî û nîşandan:',
	'YouareHereTextInfo'		=> 'Gihêstên li hemû rûpelê nîşan dike bi <code>&lt;b&gt;####&lt;/b&gt;</code>. Hemû gihêstên ku xweya xwe dixwînî formata gihêstê radixwîn, lê wek nivîstên qewl nîşan dîdan.',

	// Pages settings
	'PagesSettingsInfo'			=> 'Li vir hûn dikarin sazkamên bingehî yên sîstema ku di nav wîkîyê de bi kar tê saz bike an jî biguhêz. Ji bira jî hûn jê bihêwênin bi navnavên wîkîyê rûpelên wê bi hesabê biqurdine an biguhêzin.',
	'PagesSettingsUpdated'		=> 'Sazkamên rûpelên bingehî nûkirin',

	'ListCount'					=> 'Hejmara tiştên di her navkê de:',
	'ListCountInfo'				=> 'Hejmara tiştên ku li her navkê ji bo mîdaran nîşan dîdan, an jî wek lêkere ji bo bikarvanên nû.',

	'ForumSection'				=> 'Bijareyên Forumê',
	'ForumCluster'				=> 'Klasterê forumê:',
	'ForumClusterInfo'			=> 'Klasterê bingeha bo beşa forumê (action %1).',
	'ForumTopics'				=> 'Hejmara mijokên li her rûpelê:',
	'ForumTopicsInfo'			=> 'Hejmara mijokên ku li her rûpelê di nav listeyên beşên forumê nîşan dîdan (action %1).',
	'CommentsCount'				=> 'Hejmara tebnîhan li her rûpelê:',
	'CommentsCountInfo'			=> 'Hejmara tebnîhan ku di navkê tebnîhanên her rûpelê nîşan dîdan. Ev li ser hemû tebnîhanên sîtê tê bê, ne tenê yên ku di forûmê de hatine.',

	'NewsSection'				=> 'Beşa Nûçe',
	'NewsCluster'				=> 'Klasterê nûçeyê:',
	'NewsClusterInfo'			=> 'Klasterê bingeha bo beşa nûçeyê (action %1).',
	'NewsStructure'				=> 'Struktura klasterê nûçeyê:',
	'NewsStructureInfo'			=> 'Gotinên di klasterên bin-navkirî bi sal/mehî an h.ftê (bi kel.Optional) tê de (mîna <code>[cluster]/[year]/[month]</code>).',

	'LicenseSection'			=> 'Lisans',
	'DefaultLicense'			=> 'Lisansa lêkere:',
	'DefaultLicenseInfo'		=> 'Binê lisansê ku naveroka min dikare were bergirtin.',
	'EnableLicense'				=> 'Vekirina lisansê:',
	'EnableLicenseInfo'			=> 'Vekirina wê ji bo nîşandanê agahiyên lisansê.',
	'LicensePerPage'			=> 'Lisans li her rûpelê:',
	'LicensePerPageInfo'		=> 'Destûbarta lisansê li her rûpelê dike, ku xwerazê rûpelê dikare bi taybetiyên rûpelê hilbijêre.',

	'ServicePagesSection'		=> 'Rûpelên Xizmetê',
	'RootPage'					=> 'Rûpela malê:',
	'RootPageInfo'				=> 'Tagê rûpela tewî ya min, di dema ku bikarvan sîta min dike xweber were vekirin.',

	'PrivacyPage'				=> 'Siyaseta taybetî:',
	'PrivacyPageInfo'			=> 'Rûpela ku Siyaseta Taybetiya sîtê tê de.',

	'TermsPage'					=> 'Siyaset û rêgiman:',
	'TermsPageInfo'				=> 'Rûpela ku rêgimên sîtê tê de.',

	'SearchPage'				=> 'Lêdan:',
	'SearchPageInfo'			=> 'Rûpela formata lêdanê (action %1).',
	'RegistrationPage'			=> 'Qeyd:',
	'RegistrationPageInfo'		=> 'Rûpela qeyda bikarvanên nû (action %1).',
	'LoginPage'					=> 'Têkevdara bikarvanê:',
	'LoginPageInfo'				=> 'Rûpela têkevdara li ser sîtê (action %1).',
	'SettingsPage'				=> 'Sazkamên bikarvanê:',
	'SettingsPageInfo'			=> 'Rûpela ji bo sercustomkirina profîla bikarvanê (action %1).',
	'PasswordPage'				=> 'Guhertina şîfreyê:',
	'PasswordPageInfo'			=> 'Rûpela ku forma guhertina/lekkirina şîfreya bikarvanê tê de (action %1).',
	'UsersPage'					=> 'Navkê bikarvanan:',
	'UsersPageInfo'				=> 'Rûpela navkê bikarvanan qeyddar (action %1).',
	'CategoryPage'				=> 'Kategorî:',
	'CategoryPageInfo'			=> 'Rûpela navkê rûpelên kategorîdan (action %1).',
	'GroupsPage'				=> 'Kom:',
	'GroupsPageInfo'			=> 'Rûpela navkê komên çaxê (action %1).',
	'WhatsNewPage'				=> 'Çi nû ye:',
	'WhatsNewPageInfo'			=> 'Rûpela navkê hemû rûpelên nû, jêhatî an jî guhertî, bargehin nû û tebnîhan. (action %1).',
	'ChangesPage'				=> 'Guhertinên dawî:',
	'ChangesPageInfo'			=> 'Rûpela navkê rûpelên ku dawî hatine guhertin (action %1).',
	'CommentsPage'				=> 'Tebnîhanên dawî:',
	'CommentsPageInfo'			=> 'Rûpela navkê tebnîhanên dawî li ser rûpelê (action %1).',
	'RemovalsPage'				=> 'Rûpelên jêhatî:',
	'RemovalsPageInfo'			=> 'Rûpela navkê rûpelên ku dawî hatine jêhatin (action %1).',
	'WantedPage'				=> 'Rûpelên pêwîst:',
	'WantedPageInfo'			=> 'Rûpela navkê rûpelên kêm ên ku ferhengî hatine (action %1).',
	'OrphanedPage'				=> 'Rûpelên zîyaret:',
	'OrphanedPageInfo'			=> 'Rûpela navkê rûpelên heyatî yên ku bi gihêstan bi rûpelên din re têkildar ne (action %1).',
	'SandboxPage'				=> 'Çaxa testê:',
	'SandboxPageInfo'			=> 'Rûpela ku bikarvan dikarin şêwemaya wîkîyê biştîrin.',
	'HelpPage'					=> 'Alîkarî:',
	'HelpPageInfo'				=> 'Beşa destûbûnê ji bo kar bi amara sîtê.',
	'IndexPage'					=> 'Îndeks:',
	'IndexPageInfo'				=> 'Rûpela navkê hemû rûpelên (action %1).',
	'RandomPage'				=> 'Serbixwe:',
	'RandomPageInfo'			=> 'Rûpelewek serbixwe were barkhwar (action %1).',


	// Notification settings
	'NotificationSettingsInfo'	=> 'Parametran ji bo agahiyên platformê.',
	'NotificationSettingsUpdated'	=> 'Sazkamên agahiyê nûkirin',

	'EmailNotification'			=> 'Agahiya e-mailê:',
	'EmailNotificationInfo'		=> 'Destûbarta agahiyê bi e-mail. Were bi vekirinê were çê bike ku agahiyên e-mailê were çê bike, were bi veçayê were vekirin. Bizanibê veçandina agahiyên e-mailê têdî bi e-mailên ku di çemûqeya qeydê ya bikarvanê de hatine ne têdî.',
	'Autosubscribe'				=> 'Abonebûna otomatîk:',
	'AutosubscribeInfo'			=> 'Otomatîk xwerazê rûpelê agahî bike dema guhertinê.',

	'NotificationSection'		=> 'Sazkamên Pêşvekirî yên Agahiyê ji bo Bikarvan',
	'NotifyPageEdit'			=> 'Agahîkirina guhertina rûpelê:',
	'NotifyPageEditInfo'		=> 'Di bêcihî - E-mailê agahiyê were şandin tenê ji bo guhertina yekem heta bikarvan dîsa were ser rûpelê bê.',
	'NotifyMinorEdit'			=> 'Agahîkirina guhertina biçûk:',
	'NotifyMinorEditInfo'		=> 'Agahiyên di bo guhertinên biçûk jî were şandin.',
	'NotifyNewComment'			=> 'Agahîkirina tebnîhanê nû:',
	'NotifyNewCommentInfo'		=> 'Di bêcihî - E-mailê agahiyê were şandin tenê ji bo tebnîhana yekem heta bikarvan dîsa were ser rûpelê bê.',

	'NotifyUserAccount'			=> 'Agahîkirina hesaba bikarvanê nû:',
	'NotifyUserAccountInfo'		=> 'Admin were agahî dibe dema ku bikarvanek nû bi forma qeydê hatine çêkirin.',
	'NotifyUpload'				=> 'Agahîkirina barkirina fileê:',
	'NotifyUploadInfo'			=> 'Modermatör were agahî dibe dema ku fileyek hatibe barkirin.',

	'PersonalMessagesSection'	=> 'Peyyamên Şexsî',
	'AllowIntercomDefault'		=> 'Destûbarta interkomê:',
	'AllowIntercomDefaultInfo'	=> 'Vekirina vî bijareyê dike bikarvanên din bibijînin peyamên şexsî bi adrêsê e-mailê wergirer were şandin bêyî dervekirina adrêsê.',
	'AllowMassemailDefault'		=> 'Destûbarta e-maila giştî:',
	'AllowMassemailDefaultInfo'	=> 'Peyyam tenê ji bo wî bikarvanan were şandin ku destûbarta dane adminan bi e-mail agahî were şandin.',

	// Resync settings
	'Synchronize'				=> 'Senkronîze bike',
	'UserStatsSynched'			=> 'Statîstîkên bikarvan hatin senkronîze kirin.',
	'PageStatsSynched'			=> 'Statîstîkên rûpel hatin senkronîze kirin.',
	'FeedsUpdated'				=> 'Feedên RSS hatin nûkirin.',
	'SiteMapCreated'			=> 'Versiyona nû ya mapsê sîtê bi serkeftin hatine çêkirin.',
	'ParseNextBatch'			=> 'Bihêwerî bike partiya nû ya rûpelan:',
	'WikiLinksRestored'			=> 'Gihêstên wîkîyê hatin vegerandin.',

	'LogUserStatsSynched'		=> 'Statîstîkên bikarvan hatin senkronîze kirin',
	'LogPageStatsSynched'		=> 'Statîstîkên rûpel hatin senkronîze kirin',
	'LogFeedsUpdated'			=> 'Feedên RSS hatin senkronîze kirin',
	'LogPageBodySynched'		=> 'Jêbodan û gihêstên rûpel hatin dîsa bihêwerandin',

	'UserStats'					=> 'Statîstîkên bikarvan',
	'UserStatsInfo'				=> 'Statîstîkên bikarvan (hejmara tebnîhan, rûpelên xweraz, revîzyon û file) dibe li hin rewazan ji daneyên rastî nebine. <br>Vî operasyon dibe statîstîkên bi daneyên di nav databazê de hatine were bibere wek daneyên rastî.',
	'PageStats'					=> 'Statîstîkên rûpel',
	'PageStatsInfo'				=> 'Statîstîkên rûpel (hejmara tebnîhan, file û revîzyon) dibe li hin rewazan ji daneyên rastî nebine. <br>Vî operasyon dibe statîstîkên bi daneyên di nav databazê de hatine were bibere wek daneyên rastî.',

	'AttachmentsInfo'			=> 'Hasha fileê ji bo hemû bargehîn di nav databazê de nû bike.',
	'AttachmentsSynched'		=> 'Hemû bargehînên fileê hatin dubare hash kirin',
	'LogAttachmentsSynched'		=> 'Hemû bargehînên fileê hatin dubare hash kirin',

	'Feeds'						=> 'Feed',
	'FeedsInfo'					=> 'Di hata ku rûpel bi awayê diravî di nav databazê de hatine guhertin, naveroka feedên RSS dibe neber naverokana guhertinan were nîşan bike. <br>Vî fonksiyon kanalan RSS senkronîze dike bi halê heyî yê databazê.',
	'XmlSiteMap'				=> 'Sitemap-a XML',
	'XmlSiteMapInfo'			=> 'Vî fonksiyon sitemap-a XML senkronîze dike bi halê heyî yê databazê.',
	'XmlSiteMapPeriod'			=> 'Dema %1 roj. Nivîskirina dawî %2.',
	'XmlSiteMapView'			=> 'Sitemap-ê di pencereyek nû nîşan bike.',

	'ReparseBody'				=> 'Dîsa hemû rûpelan bihêwerî',
	'ReparseBodyInfo'			=> '<code>body_r</code>-ê di navkê rûpelan vala dike, ta her rûpel di çavdêra nû de were nîşan. Ev dibe kêfa hûn formaterê biguhêzin an jî domainê wîkîya xwe biguhêzin.',
	'PreparsedBodyPurged'		=> 'Zevaya <code>body_r</code> di navkê rûpelan vala hat.',

	'WikiLinksResync'			=> 'Gihêstên wîkîyê',
	'WikiLinksResyncInfo'		=> 'Ji bo hemû gihêstên di nav sîtê de were nîşan dike û naverokên tabloyên <code>page_link</code> û <code>file_link</code> were vegerîne di hata kırnasaziyê an cîyandinê (ev dibe were çê lêbelê biqede).',
	'RecompilePage'				=> 'Hemû rûpelan dîsa kompîlê bike (çok bi heta)',
	'ResyncOptions'				=> 'Bijareyên din',
	'RecompilePageLimit'		=> 'Hejmara rûpelan ku di carekê de were bihêwerandin.',

	// Email settings
	'EmaiSettingsInfo'			=> 'Ev agahî dema ku motor e-maîlan bi bikarvanên min re şandin tê bi kar tê. Ji bira jî têbînî bike ku adrêsê e-mailê ku hûn tê de derbasdar e, çawa ku hemû e-maîlên derbakyê an bêhatine wê were şandin. Eger parîzana hostinga min xizmeta e-maila xweray (PHP-based) peyda nake, hûn dikarin peyam bi awayê din bi SMTP bişandin. Ev hewl dike adrêsê serwereke lêker (ji parîzanê min bipirse eger gerek bê). Eger serwerê şifrekirinê bixwê (û tenê eger bixwê), navderê, şîfre û awaya şifrekirinê têkevin.',

	'EmailSettingsUpdated'		=> 'Sazkamên e-mailê nûkirin',

	'EmailFunctionName'			=> 'Navê fonksiyona e-mailê:',
	'EmailFunctionNameInfo'		=> 'Fonksiyona e-mailê ku ji bo şandina e-maîlan bi PHP bi kar tê.',
	'UseSmtpInfo'				=> '<code>SMTP</code> hilbijêre heta hûn bixwîn, an jî divê hûn, e-mail bi awayê bi serwerê bi nav were şandin li şûna fonksiyona e-maila lokal.',

	'EnableEmail'				=> 'Vekirina e-maîlan:',
	'EnableEmailInfo'			=> 'Şandina e-maîlan were veke.',

	'EmailIdentitySettings'		=> 'Nasrên E-mailê sîtê',
	'FromEmailName'				=> 'Navê şandîrê:',
	'FromEmailNameInfo'			=> 'Navê şandîrê ku ji bo sernavê <code>From:</code> di hemû agahiyên e-mailê ku ji sîtê were şandin bi kar tê.',
	'EmailSubjectPrefix'		=> 'Pêşgirê navmî:',
	'EmailSubjectPrefixInfo'	=> 'Pêşgirê alternatîf ê navmî e-mailê, mîna <code>[Prefix] Topic</code>. Eger nehatî binavkirin, pêşgirê lêkere jî navê sîtê ye: %1.',

	'NoReplyEmail'				=> 'Adrêsa bêcîr:',
	'NoReplyEmailInfo'			=> 'Ev adrês, mîna <code>noreply@example.com</code>, di zevaya adrêsê <code>From:</code> ya hemû agahiyên e-mailê ku ji sîtê were şandin heye.',
	'AdminEmail'				=> 'E-maila xwerazê sîtê:',
	'AdminEmailInfo'			=> 'Ev adrês ji bo karmana adminan bi kar tê, mîna agahîkirina bikarvanê nû.',
	'AbuseEmail'				=> 'E-maila raporên bişewheriyê:',
	'AbuseEmailInfo'			=> 'Adrêsa daxwazên ji bo karên bilecilî: qeyd bi e-maila bişêwherî, h.w. E dibe ku wek e-maila xwerazê sîtê be.',

	'SendTestEmail'				=> 'E-mailek testê bêşandin',
	'SendTestEmailInfo'			=> 'Ev e-mailek testê di adrêsê ku di hesaba min de hatîye were şandin.',
	'TestEmailSubject'			=> 'Wîkîya min bi awayê rast şandina e-maîlan tê çêkirin',
	'TestEmailBody'				=> 'Hevû ev e-mail bistîn, wîkîya min bi awayê rast şandina e-maîlan tê çêkirin.',
	'TestEmailMessage'			=> 'E-maila testê hatibe şandin.<br>Hevû nestî, ji kerema xwe sazkamên çêkirina e-mailê kontrol bike.',

	'SmtpSettings'				=> 'Sazkamên SMTP',
	'SmtpAutoTls'				=> 'TLS-ê derfî:',
	'SmtpAutoTlsInfo'			=> 'Şifrekirinê bi awayê otomatîk veke, eger bibihîne ku serwerê şifrekirina TLS ên dixebilîn (piştî ku hûn bi serwerê hatine têkildar), tehdî ku hûn modula têkildarîyê ji bo <code>SMTPSecure</code> nehatî saz kirin.',
	'SmtpConnectionMode'		=> 'Modula têkildarîyê ji bo SMTP:',
	'SmtpConnectionModeInfo'	=> 'Tenê bi kar tê eger navder/şîfre were xweşkirî. Ji peyveguzdarê xwe bipirse eger hûn nenasin kîjan away bi kar bîne.',
	'SmtpPassword'				=> 'Şîfreya SMTP:',
	'SmtpPasswordInfo'			=> 'Tenê şîfre têke eger serwerê SMTP-ya min şîfre bixwê.<br><em><strong>Hişyarî:</strong> Ev şîfre wek nivîstên sade di databazê de tê de, ji hemû kesên ku dikarin databazê min bigîhîzin an rûpela çêkirina vî bibînin.</em>',
	'SmtpPort'					=> 'Pirtê serwerê SMTP:',
	'SmtpPortInfo'				=> 'Tenê heta hûn bibihînin serwerê SMTP-ya min li pirtê dinê ye biguhêz. <br>(lêkere: <code>tls</code> li pirtê 587 (an belê 25) û <code>ssl</code> li pirtê 465).',
	'SmtpServer'				=> 'Adrêsê serwerê SMTP:',
	'SmtpServerInfo'			=> 'Bijîre ku hûn divê protokolê ku serwerê min bi kar tîne bêhate. Eger hûn SSL bi kar tînin, divê ev <code>ssl://mail.example.com</code> be.',
	'SmtpUsername'				=> 'Navderê SMTP:',
	'SmtpUsernameInfo'			=> 'Tenê navder têke eger serwerê SMTP-ya min navder bixwê.',

	// Upload settings
	'UploadSettingsInfo'		=> 'Li vir hûn dikarin sazkamên bingehî yên bargehîn û kategoriyên taybet ên têkildar bi kar bînin çêkirin.',
	'UploadSettingsUpdated'		=> 'Sazkamên barkirê nûkirin',

	'FileUploadsSection'		=> 'Barkirina Filean',
	'RegisteredUsers'			=> 'bikarvanên qeyddar',
	'RightToUpload'				=> 'Mafiyên barkirina filean:',
	'RightToUploadInfo'			=> '<code>admins</code> dibeje ku tenê bikarvanên ku di komê admins de ne dikarin file barkirin. <code>1</code> dibeje ku barkirina bo bikarvanên qeyddar vekirî ye. <code>0</code> dibeje ku barkirin vekirin e.',
	'UploadMaxFilesize'			=> 'Hejmara herî mezin a fileê:',
	'UploadMaxFilesizeInfo'		=> 'Hejmara herî mezin a her fileê. Eger ev nirhind 0 be, hejmara herî mezin a fileyê ku were barkire tenê bi çêkirina PHP-ya wey were çûn e.',
	'UploadQuota'				=> 'Kota giştî ya bargehînan:',
	'UploadQuotaInfo'			=> 'Hejmara herî mezin a cihê ku bo bargehîn li hemû wîkîyê de heye, <code>0</code> bêçêk e. %1 bi kar hatîye.',
	'UploadQuotaUser'			=> 'Kota depozîya li her bikarvanê:',
	'UploadQuotaUserInfo'		=> 'Sînor ji bo kota depozîyê ku yek bikarvan dikare were barkire, <code>0</code> bêçêk e.',

	'FileTypes'					=> 'Tîpên Filean',
	'UploadOnlyImages'			=> 'Tenê destûbarta barkirina wêneyan bike:',
	'UploadOnlyImagesInfo'		=> 'Tenê destûbarta barkirina fileyên wêneyî li ser rûpelê bike.',
	'AllowedUploadExts'			=> 'Tîpên destûdar a filean:',
	'AllowedUploadExtsInfo'		=> 'Hejmarnokên destûdar ji bo barkirina filean, bi virgûlehê veqetîn (mîna <code>png, ogg, mp4</code>); bêna, hemû hejmarnokên filean destûdar in.<br>Hûn divê hejmarnokên destûdar bi kêfahiya herî kêfê ya fonksiyona sîta min were çûn biguhêz.',
	'CheckMimetype'				=> 'Kontrola tîpa MIME:',
	'CheckMimetypeInfo'			=> 'Hin brawzer dikarin were dilkirin ku tîpa MIME-ya nîstîf a fileyên barkirî bihêwherin. Ev bijare diyard dike ku wî fileyên ku dibihînin ku ev pirsgirêk bibe were redkirin.',
	'SvgSanitizer'				=> 'Paqijkara SVG:',
	'SvgSanitizerInfo'			=> 'Ev paqijkirina fileyên SVG were çêke ta ku pirsgirêkên SVG/XML nebe barkirin.',
	'TranslitFileName'			=> 'Navên filean translîterê bike:',
	'TranslitFileNameInfo'		=> 'Eger bi serû de be û nehewêde hewoudekarî bi karakterên Unicode hebe, çi baş e bike tenê karakterên alfabe û reqem di navnavanên filean de bê qebûl kirin.',
	'TranslitCaseFolding'		=> 'Navên filean bike herî biçûk:',
	'TranslitCaseFoldingInfo'	=> 'Ev bijare tenê bi translîterasyona çalak were bi kar tê.',

	'Thumbnails'				=> 'Wîneyên piçûk',
	'CreateThumbnail'			=> 'Wîneyê piçûk çêke:',
	'CreateThumbnailInfo'		=> 'Wîneyê piçûk çêke di hemû ûştên ku dibe.',
	'ImageQuality'				=> 'Pêşkirdina kalîteta wêneyê:',
	'ImageQualityInfo'			=> 'Kalîte dema piçûkkirina wêneyê. Pêşkirdinên ku ji bo her codec nirhinda hilbijêrin, ku encamê bi têbînî hêsabe bike.',
	'MaxImageArea'				=> 'Rûbera herî mezin a wêneyê:',
	'MaxImageAreaInfo'			=> 'Hejmara herî mezin a pixelan ku wîneyek çavkanî dikare hebe. Ev sînorek ji bo karaniya bîrkarê dike dema dekompresiyonkirina wêneyê.<br><code>-1</code> dibeje ku ew piştî were piçûkkirin hejmara wêneyê ne kontrol bike. <code>0</code> dibeje ku nirhinda bi awayê otomatîk were destûbarta bike.',
	'MaxThumbWidth'				=> 'Peqîna herî mezin a wîneyê piçûk bi pixelan:',
	'MaxThumbWidthInfo'			=> 'Wîneyek piçûk ê hatine çêkirin peqîna ku li vir hatî saz kirin nê derbêre.',
	'MinThumbFilesize'			=> 'Hejmara herî kêm a fileyê wîneyê piçûk:',
	'MinThumbFilesizeInfo'		=> 'Ji bo wêneyên jihev kêm wîneyê piçûk neçêke.',
	'MaxImageWidth'				=> 'Sînorê hejmara wêneyê li ser rûpelan:',
	'MaxImageWidthInfo'			=> 'Peqîna herî mezin ku wîneyek dikare li rûpelan hebe, bêna wîneyek piçûk ê piçûkkirî were çêkirin.',

	// Deleted module
	'DeletedObjectsInfo'		=> "Navkê rûpelan, revîzyonan û filean jêhatî.\n									Rûpel, revîzyon an jî fileyên jêhatî were vegerandîn ji nav databazê, bi klikkirina li gihêstê <em>Jêhatî</em>\n									an jî <em>Were vegerandin</em> di navkê wêrê de. (Ji bira jî, piştigojî were jêhatin were na!)",

	// Filter module
	'FilterSettingsInfo'		=> 'Peyvên ku di Wîkîya wey de were otomatîk censorkirin.',
	'FilterSettingsUpdated'		=> 'Sazkamên filtra spam nûkirin',

	'WordCensoringSection'		=> 'Censorskirina Peyvan',
	'SPAMFilter'				=> 'Filtra spam:',
	'SPAMFilterInfo'			=> 'Vekirina filtra spam',
	'WordList'					=> 'Navkê peyvan:',
	'WordListInfo'				=> 'Peyv an îbareta <code>fragment</code> ku were di navkê qara re (her rêdanê yek)',

	// Log module
	'LogFilterTip'				=> 'Filtrekirina bûduran bi kriterî:',
	'LogAdvancedFilter'			=> 'Filtra pêşvekirî',
	'LogLevel'					=> 'Ast',
	'LogLevelFilters'	=> [
		'1'		=> 'kêm ji na',
		'2'		=> 'mezin ji na',
		'3'		=> 'weq',
	],
	'LogDate'					=> 'Tarîx',
	'LogEvent'					=> 'Bûd',
	'LogUsername'				=> 'Navder',
	'LogLevels'	=> [
		'1'		=> 'krîtîk',
		'2'		=> 'herî bilind',
		'3'		=> 'bilind',
		'4'		=> 'navdeng',
		'5'		=> 'kêm',
		'6'		=> 'herî kêm',
		'7'		=> 'dîbûg',
	],

	'LogCollapse'        => 'pakkirin',
	'LogExpand'          => 'belgedan',
	'LogType'              => 'Tîp',
	'LogSearch'            => 'Lêdan',
	'LogSearchPlaceholder' => 'peyamên lêdan bike...',
	'LogUserId'            => 'ID ya bikarvan',
	'LogExactMatch'        => 'heqdarîya tam',
	'LogFrom'              => 'Ji',
	'LogTo'                => 'Bo',
	'LogSupportKey'        => 'Çîka alîkarî',
	'LogContext'           => 'Çavdanî',
	'LogTarget'            => 'Hedef',
	'LogUserAgent'         => 'Ajana bikarvan',
	'LogReferer'           => 'Referer',
	'LogTotal'             => 'Hemû',
	'LogFilteredBy'        => 'Hate filtrekirin ji hata',
	'LogClearFilter'       => 'Filtra paqij bike',
	'LogActions'           => 'Karman',
	'LogDelete'            => 'Jêhatî',
	'LogDeleteConfirm'     => 'Ev qeyda logê jê bibe?',
	'LogDeleteSelected'    => 'Yek hilat jê bibe',
	'LogBulkAction'        => '— karna gihiştar —',
	'LogApply'             => 'Bikaran',
	'LogExportCSV'         => 'CSV derve bike',
	'LogExportJSON'        => 'JSON derve bike',
	'LogPurged'            => 'Navkê logê hatî qut kirin.',
	'LogPurgedFiltered'     => '%1 qeydên logê bi filtra hatin jêhatin.',
	'LogDeleted'           => 'Qeyda logê hatî jêhatin.',
	'LogDeletedBulk'        => '%1 qeydên logê hatin jêhatin.',
	'LogPurgeSection'      => 'Karmanên destûdar',
	'LogPurgeWarning'      => '%1 qeyd hene ku li çavdêra heyî re heqdar in. Bi hişyarî bi kar bînin.',
	'LogPurgeConfirm'      => 'Ez fêhm dikim ku ev êdî qeydên logê bi awayê daîmî were jê bibe',
	'LogPurgeFiltered'     => 'Paqij bike bi filtra',
	'LogPurgeFilteredConfirm' => 'Hemû qeydên ku li filtra heyî re heqdar in jê bibe? Ev nabe vegerandin.',
	'LogPurgeAll'          => 'Hemû logê paqij bike',
	'LogPurgeAllConfirm'   => 'Her qeyda logê di nav databazê de jê bibe? Ev nabe vegerandin.',
	'LogFindRelated'       => 'Qeydên têkildar bibîne',
	'LogNoMatch'           => 'Qeydên logê ku li filtra heyî re heqdar bin tune.',

	'LogMarkAll'                => 'Hemî şikilên li ser vî rûpelê nîşan bike',
	'LogMarkNone'               => 'Hemî şikilan bê nîşankirî bike',
	'LogSelectRow'              => 'Şikil hilbijêre',

	// Massemail module
	'MassemailInfo'				=> 'Li vir hûn dikarin peyamê bi e-mail bişandin bo (1) hemû bikarvanên min an (2) hemû bikarvanên komeke taybet ên ku dewir e-maîlên giştî çêkirine. E-maîl were şandin bo adrêsê e-maila adminsaziyê ku hatîye daye, bi BCC (blind carbon copy) bo hemû wergirer. Sazkama lêkere ev e ku her e-maîl de kêmîn 20 wergirer tê de. Eger 20 wergirerdin zêde hene, e-maîlên din were şandin. Eger hûn e-maîl bi komeke mezin re dibihînin, ji kerema xwe piştî şandinê sabir bike û rûpelê di nîvê de nequwetînin. E-maîlên giştî dibe were dema dirêj were çêkirin. Hûn were agahî dibe dema ku skrîptê hatî qurtandin.',
	'LogMassemail'				=> 'E-maila giştî hatî şandin %1 bo kom / bikarvan ',
	'MassemailSend'				=> 'Şandinên e-maila giştî',

	'NoEmailMessage'			=> 'Hûn divê peyam têkevin.',
	'NoEmailSubject'			=> 'Hûn divê navmî ji bo peyama xwe binirhînin.',
	'NoEmailRecipient'			=> 'Hûn divê kêmîn bi yek bikarvan an komê bikarvanan binirhînin.',

	'MassemailSection'			=> 'E-maila giştî',
	'MessageSubject'			=> 'Navmî:',
	'MessageSubjectInfo'		=> '',
	'YourMessage'				=> 'Peyama min:',
	'YourMessageInfo'			=> 'Ji bira jî têbînî bike ku hûn tenê nivîstên sade têkevin. Hemû format beriya şandinê were rakê.',

	'NoUser'					=> 'Bikarvan tune',
	'NoUserGroup'				=> 'Komê bikarvanan tune',

	'SendToGroup'				=> 'Şandin bo komê:',
	'SendToUser'				=> 'Şandin bo bikarvanê:',
	'SendToUserInfo'			=> 'Tenê bikarvanên ku destûbarta dane adminan were bi e-mail agahî bihandînin e-maîlên giştî were bistînin. Ev bijare di sazkamên wan li binê Agahiyê de heye.',

	// System message module
	'SystemMessageInfo'			=> '',
	'SysMsgUpdated'				=> 'Peyama sîstemê nûkirin',

	'SysMsgSection'				=> 'Peyama Sîstemê',
	'SysMsg'					=> 'Peyama sîstemê:',
	'SysMsgInfo'				=> 'Nivîsta min li vir',

	'SysMsgType'				=> 'Tîp:',
	'SysMsgTypeInfo'			=> 'Tîpa peyamê (CSS).',
	'SysMsgAudience'			=> 'Awayêder:',
	'SysMsgAudienceInfo'		=> 'Evan ku peyama sîstemê tê nîşandan tê.',
	'EnableSysMsg'				=> 'Vekirina peyama sîstemê:',
	'EnableSysMsgInfo'			=> 'Peyama sîstemê nîşan bike.',

	// User approval module
	'ApproveNotExists'			=> 'Ji kerema xwe kêmîn bi yek bikarvan bi hilbijêrina biyêna Tê hilbijêre.',

	'LogUserApproved'			=> 'Bikarvanê ##%1## hatî pişgirtin',
	'LogUserBlocked'			=> 'Bikarvanê ##%1## hatî blok kirin',
	'LogUserDeleted'			=> 'Bikarvanê ##%1## hatî jêkirin ji nav databazê',
	'LogUserCreated'			=> 'Bikarvanê nû ##%1## hatî çêkirin',
	'LogUserUpdated'			=> 'Bikarvanê ##%1## hatî nûkirin',
	'LogUserPasswordReset'		=> 'Şîfreya bikarvanê ##%1## bi serkeftin hatî nûkirin',

	'UserApproveInfo'			=> 'Bikarvanên nû pişgirtin heta hûn dikarin têkevin sîtê.',
	'Approve'					=> 'Pişgirtin',
	'Deny'						=> 'Red kirin',
	'Pending'					=> 'Di bêcihî',
	'Approved'					=> 'Hatî pişgirtin',
	'Denied'					=> 'Hatî red kirin',

	// DB Backup module
	'BackupStructure'			=> 'Struktur',
	'BackupData'				=> 'Dane',
	'BackupFolder'				=> 'Navdir',
	'BackupTable'				=> 'Navk',
	'BackupCluster'				=> 'Klaster:',
	'BackupFiles'				=> 'File',
	'BackupNote'				=> 'Not:',
	'BackupSettings'			=> 'Şêwemaya pîşgirtinê hilbijêre.<br>Klasterê bingeha dibe ser pîşgirtinan fileên global û fileên cache negirêde (eger hilbijêrin, heta nû bi tamî tê de).<br><br><strong>Hişyarî</strong>: Ji bo riya hêlossûna agahiyên databazê dema klasterê bingeha tê binavkirin, tabloyên vî pîşgirtinê were bi awayê din were nayên (weke dema ku tenê struktura navkê tê pişgirtin bêyî dayî daneyan). Ji bo veqetandina tam ya tabloyan li forma pîşgirtinê, hûn divê <em> pîşgirtinê tamî yê databazê (struktura û daneyên) bêyî binavkirina klasterê çêkin</em>.',
	'BackupCompleted'			=> 'Pîşgirtin û arşivkirin hatin qurtandin.<br>Fileyên paketa pîşgirtinê di navdira %1 de hatin de.<br>Ji bo dakêzina wê FTP bi kar bîne (navên navdirê û fileyan bi awayê xweş bigire dema kopyekirina).<br> Ji bo vegerandina kopyeyek pîşgirtinê an jêkirina pakê, were bigihêz bo <a href="%2">Vegerandina databazê</a>.',
	'LogSavedBackup'			=> 'Pîşgirtinê databazê ##%1## hatî de',
	'Backup'					=> 'Pîşgirtin',
	'CantReadFile'				=> 'FAÎLÊ %1 nabe xwendin.',

	// DB Restore module
	'RestoreInfo'				=> 'Hûn dikarin her paketa pîşgirtinê ku tê dîtin were vegerandîn, an jî ji serwerê jê bibe.',
	'ConfirmDbRestore'			=> 'Hûn dixwazin pîşgirtinê %1 were vegerandîn?',
	'ConfirmDbRestoreInfo'		=> 'Bikire, ev dibe were çê lêbelê biqede.',
	'RestoreWrongVersion'		=> 'Versiyona WackoWiki nenas e!',
	'DirectoryNotExecutable'	=> 'Navdira %1 neçalak e.',
	'BackupDelete'				=> 'Hûn diyar in ku hûn dixwazin pîşgirtinê %1 jê bibe?',
	'BackupDeleteInfo'			=> '',
	'RestoreOptions'			=> 'Bijareyên din ji bo vegerandinê:',
	'RestoreOptionsInfo'		=> '* Piştî vegerandina <strong>pîşgirtina klasterê</strong>, tabloyên hedef jêhatin nebin (ta ku agahiyên klasterên ku pîşgirtin nehatine wan nebe jêkirin). Wantiya heta di çaxê vegerandinê de qeydên dubare çê dibin. Di modê asyê, hemû wan bi qeydên pîşgirtinê were tê guhurtin (bi SQL <code>REPLACE</code>), lê eger ev were tîkildin, hemû dubareyên têkûdan bê têkebişandin (nirhindên heyî yê qeydên were hêldin), û tenê qeydên bi çîkeyên nû were zêdekirin li navkê (SQL <code>INSERT IGNORE</code>).<br><strong>Hişyarî</strong>: Dema ku pîşgirtina temamî yê sîtê were vegerandîn, ev bijare bihêne e.<br><br>** Eger pîşgirtinê fileyên bikarvanê tê de (global û her rûpel, fileyên cache, h.w.), di modê asyê ew fileyên heyî yên bi navên wekhev were tê guhurtin û di hemû navkê de tê danîn dema ku were vegerandin. Ev bijare dihûne hûn kopyeyên heyî yê fileyan bihêzîn û ji pîşgirtinê tenê fileyên nû (yên ku li serwerê tune) were vegerandîn.',
	'IgnoreDuplicatedKeysNr'	=> 'Çîkeyên dubare yê navkê bihêz (neye tê guhurtin)',
	'IgnoreSameFiles'			=> 'Fileyên wekhev bihêz (nabe binihêz)',
	'NoBackupsAvailable'		=> 'Pîşgirtinan tune.',
	'BackupEntireSite'			=> 'Hemû sît',
	'BackupRestored'			=> 'Pîşgirtinê hatî vegerandin, raporeka kurtî jêr tê. Ji bo jêkirina vî paketa pîşgirtinê, klik bike',
	'BackupRemoved'				=> 'Pîşgirtinê hilat bi serkeftin hatî jêhatin.',
	'LogRemovedBackup'			=> 'Pîşgirtinê databazê ##%1## hatî jêhatin',

	'DbEngineInvalid'			=> 'Motorê databazê nenas, %1 tê xwestin',
	'RestoreStarted'			=> 'Vegerandin destpêkir',
	'RestoreParameters'			=> 'Bikaran parametr',
	'IgnoreDuplicatedKeys'		=> 'Çîkeyên dubare bihêz',
	'IgnoreDuplicatedFiles'		=> 'Fileyên dubare bihêz',
	'SavedCluster'				=> 'Klasterê hatî de',
	'DataProtection'			=> 'Parastina daneyan - %1 tê jêbûn',
	'AssumeDropTable'			=> 'Bide %1',
	'RestoreSQLiteDatabase'		=> 'Databazê SQLite tê vegerandin',
	'SQLiteDatabaseRestored'	=> 'Databazê bi serkeftin ji were vegerandin:',
	'RestoreTableStructure'		=> 'Struktura navkê tê vegerandin',
	'RunSqlQueries'				=> 'Birînameyên SQL were bícîh bike:',
	'CompletedSqlQueries'		=> 'Birînameyên hatine bícîh kirin:',
	'NoTableStructure'			=> 'Struktura navkê nehatî de - were bihêz',
	'RestoreRecords'			=> 'Naverokên navkên were vegerandin',
	'ProcessTablesDump'			=> 'Tenê dakêz bike û dumpên navkên bihêwherî',
	'Instruction'				=> 'Birîname',
	'RestoredRecords'			=> 'qeyd:',
	'RecordsRestoreDone'		=> 'Hatî qurtandin. Hejmara tevayî:',
	'SkippedRecords'			=> 'Dane nehatî de - were bihêz',
	'RestoringFiles'			=> 'Fileyên tê vegerandin',
	'DecompressAndStore'		=> 'Naverokên navdiran were piskerîne û bihêz',
	'HomonymicFiles'			=> 'fileyên hemnomer',
	'RestoreSkip'				=> 'bihêz',
	'RestoreReplace'			=> 'guhurtin',
	'RestoreFile'				=> 'Fileyê:',
	'RestoredFiles'				=> 'hatin vegerandin:',
	'SkippedFiles'				=> 'hatin bihêz:',
	'FileRestoreDone'			=> 'Hatî qurtandin. Hejmara tevayî ya filean:',
	'FilesAll'					=> 'hemû:',
	'SkipFiles'					=> 'Fileyên nehatine de - were bihêz',
	'RestoreDone'				=> 'VEGERANDIN HATÎ QURTANDIN',

	'BackupCreationDate'		=> 'Dîrokota çêkirinê',
	'BackupPackageContents'		=> 'Naverokên pakê',
	'BackupRestore'				=> 'Vegerandin',
	'BackupRemove'				=> 'Jêhatî',
	'RestoreYes'				=> 'Erê',
	'RestoreNo'					=> 'Na',
	'LogDbRestored'				=> 'Pîşgirtinê ##%1## yê databazê hatî vegerandin.',

	'BackupArchived'			=> 'Pîşgirtinê %1 hatî arşiv kirin.',
	'BackupArchiveExists'		=> 'Arşiva pîşgirtinê %1 heta nû tê de.',
	'LogBackupArchived'			=> 'Pîşgirtinê ##%1## hatî arşiv kirin.',

	// User module
	'UsersInfo'					=> 'Li vir hûn dikarin agahiyên bikarvanên min biguhêzin û bijareyên taybet ên hilbijêrin.',

	'UsersAdded'				=> 'Bikarvan hatî zêdekirin',
	'UsersDeleteInfo'			=> 'Bikarvan jê bibe:',
	'EditButton'				=> 'Guherdan',
	'UsersAddNew'				=> 'Bikarvanê nû zêde bike',
	'UsersDelete'				=> 'Hûn diyar in ku hûn dixwazin bikarvanê %1 jê bibe?',
	'UsersDeleted'				=> 'Bikarvanê %1 hatî jêhatin ji nav databazê.',
	'UsersRename'				=> 'Navê bikarvanê %1 biguhêz bo',
	'UsersRenameInfo'			=> '* Not: Guhertin dibe tewî bibêje hemû rûpelên ku bi wî bikarvanê re têkildar in.',
	'UsersUpdated'				=> 'Bikarvan bi serkeftin hatî nûkirin.',

	'UserIP'					=> 'IP',
	'UserSignuptime'			=> 'Dema qeydkirinê',
	'UserActions'				=> 'Karman',
	'NoMatchingUser'			=> 'Bikarvanên ku li kriteriyê re heqdar bin tune',

	'UserAccountNotify'			=> 'Bikarvan agahî bike',
	'UserNotifySignup'			=> 'bikarvanê agahî bike dema hesaba nû',
	'UserVerifyEmail'			=> 'çîka destûbûna e-mailê bihate û gihêsta destûbûna e-mailê zêde bike',
	'UserReVerifyEmail'			=> 'Çîka destûbûna e-mailê dîsa bêşandin',

	// Groups module
	'GroupsInfo'				=> 'Ji vî panelê hûn dikarin hemû komên bikarvanên min birêvebirîn. Hûn dikarin komên heyatî jê bibe, çê bike û biguhêz. Weke hûn dikarin pêşoksê komê hilbijêrin, rewşa komê vekirî/veşûrî/talabî biguhêzin û nav û pêşgotina komê saz bike.',

	'LogMembersUpdated'			=> 'Endamên komên bikarvan hatin nûkirin',
	'LogMemberAdded'			=> 'Endamê ##%1## hatî zêdekirin bo komê ##%2##',
	'LogMemberRemoved'			=> 'Endamê ##%1## hatî jêkirin ji komê ##%2##',
	'LogGroupCreated'			=> 'Komek nû ##%1## hatî çêkirin',
	'LogGroupRenamed'			=> 'Komê ##%1## navê wî hatî guhêz ##%2##',
	'LogGroupRemoved'			=> 'Komê ##%1## hatî jêhatin',

	'GroupsMembersFor'			=> 'Endamên komê',
	'GroupsDescription'			=> 'Pêşgotin',
	'GroupsModerator'			=> 'Modermatör',
	'GroupsOpen'				=> 'Vekirî',
	'GroupsActive'				=> 'Çalak',
	'GroupsTip'					=> 'Klik bike bo guherdana komê',
	'GroupsUpdated'				=> 'Kom hatin nûkirin',
	'GroupsAlreadyExists'		=> 'Ev kom heta nû tê de.',
	'GroupsAdded'				=> 'Kom bi serkeftin hatî zêdekirin.',
	'GroupsRenamed'				=> 'Navê komê bi serkeftin hatî guhêz.',
	'GroupsDeleted'				=> 'Komê %1 û hemû rûpelên têkildar hatin jêkirin ji nav databazê.',
	'GroupsAdd'					=> 'Komek nû zêde bike',
	'GroupsRename'				=> 'Navê komê %1 biguhêz bo',
	'GroupsRenameInfo'			=> '* Not: Guhertin dibe tewî bibêje hemû rûpelên ku bi wî komê re têkildar in.',
	'GroupsDelete'				=> 'Hûn diyar in ku hûn dixwazin komê %1 jê bibe?',
	'GroupsDeleteInfo'			=> '* Not: Guhertin dibe tewî bibêje hemû endamên ku bi wî komê re têkildar in.',
	'GroupsIsSystem'			=> 'Komê %1 dike beşê sîstemê û nabe jêkirin.',
	'GroupsStoreButton'			=> 'Koman bihêz',
	'GroupsEditInfo'			=> 'Ji bo guherdana navkê koman, butonên radyoyê hilbijêre.',

	'GroupAddMember'			=> 'Endam zêde bike',
	'GroupRemoveMember'			=> 'Endam jê bibe',
	'GroupAddNew'				=> 'Kom zêde bike',
	'GroupEdit'					=> 'Komê guherdan',
	'GroupDelete'				=> 'Komê jê bibe',

	'MembersAddNew'				=> 'Endamê nû zêde bike',
	'MembersAdded'				=> 'Endamê nû bi serkeftin hatî zêdekirin bo komê.',
	'MembersRemove'				=> 'Hûn diyar in ku hûn dixwazin endamê %1 jê bibe?',
	'MembersRemoved'			=> 'Endam hatî jêkirin ji komê.',

	// Statistics module
	'DbStatSection'				=> 'Statîstîkên Databazê',
	'DbTable'					=> 'Navk',
	'DbRecords'					=> 'Qeyd',
	'DbSize'					=> 'Hejmar',
	'DbIndex'					=> 'Îndeks',
	'DbTotal'					=> 'Hemû',

	'FileStatSection'			=> 'Statîstîkên Sîstemê Filean',
	'FileFolder'				=> 'Navdir',
	'FileFiles'					=> 'File',
	'FileSize'					=> 'Hejmar',
	'FileTotal'					=> 'Hemû',

	// Sysinfo module
	'SysInfo'					=> 'Agahîyên versiyonê:',
	'SysParameter'				=> 'Parametre',
	'SysValues'					=> 'Nirhind',

	'WackoVersion'				=> 'WackoWiki',
	'LastWackoUpdate'			=> 'Nûbûna dawî',
	'ServerOS'					=> 'OS',
	'ServerName'				=> 'Navê serverê',
	'WebServer'					=> 'Serverê webê',
	'HttpProtocol'				=> 'Protokolê HTTP',
	'DbVersion'					=> 'Databaz',
	'SqlModesGlobal'			=> 'Modên SQL ya global',
	'SqlModesSession'			=> 'Modên SQL ya sesyonê',
	'IcuVersion'				=> 'ICU',
	'PhpVersion'				=> 'PHP',
	'MemoryLimit'				=> 'Bîrkar',
	'UploadFilesizeMax'			=> 'Hejmara herî mezin a barkirî',
	'PostMaxSize'				=> 'Hejmara herî mezin a POST',
	'MaxExecutionTime'			=> 'Dema herî mezin a xebatê',
	'SessionPath'				=> 'Rêya sesyonê',
	'PhpDefaultCharset'			=> 'Karakterên lêkere ya PHP',
	'GZipCompression'			=> 'Kompresyona GZip',
	'PhpExtensions'				=> 'Jişeyên PHP',
	'ApacheModules'				=> 'Modulên Apache',

	// DB repair module
	'DbRepairSection'			=> 'Sernamekirina Databazê',
	'DbRepair'					=> 'Sernamekirina Databazê',
	'DbRepairInfo'				=> 'Ev skrîpt dikare bi awayê otomatîk hin pirsgirêkên pêşgirtî yê databazê bibîne û serne bike. Sernamekirin dibe were çê lêbelê biqede, ji kerema xwe sabir bike.',

	'DbOptimizeRepairSection'	=> 'Sernamekirin û Optîmîzasyona Databazê',
	'DbOptimizeRepair'			=> 'Sernamekirin û Optîmîzasyona Databazê',
	'DbOptimizeRepairInfo'		=> 'Ev skrîpt dikare hemû jî bicîh bike dema databazê optîmîze bike. Ev di hin rewazan performansê zêde dike. Sernamekirina û optîmîzasyona databazê dibe were çê dirêj, û databazê di dema optîmîzasyonê de were girtin.',

	'TableOk'					=> 'Navka %1 baş e.',
	'TableNotOk'				=> 'Navka %1 baş ne ye. Eya xatayê jê dixebilîn: %2. Ev skrîpt dixwaze navka bi serne bike&hellip;',
	'TableRepaired'				=> 'Navka %1 bi serkeftin hatî sernekirin.',
	'TableRepairFailed'			=> 'Sernamekirina navka %1 bê serkeftin bû. <br>Çat: %2',
	'TableAlreadyOptimized'		=> 'Navka %1 heta nû optîmîzeye.',
	'TableOptimized'			=> 'Navka %1 bi serkeftin hatî optîmîzekirin.',
	'TableOptimizeFailed'		=> 'Optîmîzasyona navka %1 bê serkeftin bû. <br>Çat: %2',
	'TableNotRepaired'			=> 'Hin pirsgirêkên databazê nehatin sernekirin.',
	'RepairsComplete'			=> 'Sernamekirin hatî qurtandin',

	// Inconsistencies module
	'InconsistenciesInfo'		=> 'Nenasîyên nîşan bike û serne bike, qeydên zîyaret jê bibe an jî bi bikarvan/nirhinda nû re were bideste bike.',
	'Inconsistencies'			=> 'Nenasîyan',
	'CheckDatabase'				=> 'Databaz',
	'CheckDatabaseInfo'			=> 'Ji bo nenasîyên qeyd di nav databazê de kontrol dike.',
	'CheckFiles'				=> 'File',
	'CheckFilesInfo'			=> 'Ji bo fileyên zîyaret û fileyên ku tu referana wan di navkê filean de ma, kontrol dike.',
	'Records'					=> 'Qeyd',
	'InconsistenciesNone'		=> 'Tu nenasî daneyî nehat dîtin.',
	'InconsistenciesDone'		=> 'Nenasîyên daneyî hatin çêda kirin.',
	'InconsistenciesRemoved'	=> 'Nenasîyên hatin jêkirin',
	'Check'						=> 'Kontrol',
	'Solve'						=> 'Serne bike',

	// Bad Behaviour module
	'BbInfo'					=> 'Gihêştên webê yên nebxwê dibidet û were vekirin, gihêştana spambot-ên otomatîk were red bike.<br>Ji bo agahîyên din, ji kerema xwe were ser bajarê %1 bikin.',
	'BbEnable'					=> 'Vekirina Bad Behaviour:',
	'BbEnableInfo'				=> 'Hemû sazkamên din di navdira configê %1 dikarin biguhêzin.',
	'BbStats'					=> 'Bad Behaviour di 7 rojên dawî de %1 çalşira gihêştê serdest kirin.',

	'BbSummary'					=> 'Kurte',
	'BbLog'						=> 'Log',
	'BbSettings'				=> 'Sazkam',
	'BbWhitelist'				=> 'Navkê destûbaran',

	// --> Log
	'BbHits'					=> 'Dîtin',
	'BbRecordsFiltered'			=> '%1 ji %2 qeydên hatine nîşandan, hatine filtrekirin ji hata',
	'BbStatus'					=> 'Rewş',
	'BbBlocked'					=> 'Serdestkirî',
	'BbPermitted'				=> 'Destûbarked',
	'BbIp'						=> 'IP',
	'BbGetPost'					=> 'GET/POST',
	'BbUri'						=> 'URI',
	'BbRecordsAll'				=> 'Hemû %1 qeyd tê nîşandan',
	'BbShow'					=> 'Nîşan bike',
	'BbIpDateStatus'			=> 'IP/Tarîx/Rewş',
	'BbHeaders'					=> 'Sernav',
	'BbEntity'					=> 'Şey',

	'BbSearchPlaceholder'        => 'UA, URI, IP, host, support_key, status… lêdan bike',
	'BbFilterAnyCategory'        => 'Her kategorî',
	'BbFilterAnyMethod'          => 'Her away',
	'BbFilterAnyStatus'          => 'Her rewş',
	'BbFilterBlockedOnly'        => 'Tenê serdestkirî',
	'BbFilterPermittedOnly'      => 'Tenê destûbarked',
	'BbFilterApply'              => 'Bikaran',
	'BbFilterClear'              => 'Filtra paqij bike',
	'BbChipSearch'               => 'Lêdan',
	'BbChipCategory'             => 'Kategorî',
	'BbChipMethod'               => 'Away',
	'BbChipStatus'               => 'Rewş',
	'BbChipRemove'               => 'Ev filtra jê bibe',
	'BbFilterByCategory'         => 'Bi vî kategorîyê filtre bike',
	'BbSearchBySupportKey'       => 'Ji bo vî çîkayê alîkarîyê lêdan bike',

	// === Check flag (operator-marked records, exempt from autodelete) ===
	'BbFilterAnyCheck'         => 'Her rewşê kontrolê',
	'BbFilterCheckedOnly'      => 'Tenê hatine kontrolkirin',
	'BbFilterUncheckedOnly'    => 'Tenê hatine ne-kontrolkirin',
	'BbChipCheck'              => 'Rewşê kontrolê',
	'BbChecked'                => 'hatine kontrolkirin',
	'BbUnchecked'              => 'hatine ne-kontrolkirin',
	'BbActionCheck'            => 'kontrol bike',
	'BbActionUncheck'          => 'kontrolê rakê',
	'BbRowChecked'             => 'Qeyda logê hatî nîşankirin wek hatî kontrolkirin',
	'BbRowUnchecked'           => 'Qeyda logê hatî ne-kontrolkirin',
	'BbRowCheckedHint'         => 'Ev qeyd hatî kontrolkirin — ji paqijkirina otomatîk cuda ye',
	'BbRowUncheckedHint'       => 'Ev qeyd nîşan bike bo paqijkirina otomatîkê de bihêzî',
	'BbBulkCheckSelected'      => 'Nîşan bike wek hatî kontrolkirin',
	'BbBulkUncheckSelected'    => 'Nîşana kontrolê rakê',
	'BbBulkChecked'            => '%1 qeyd hatin nîşankirin wek hatine kontrolkirin',
	'BbBulkUnchecked'          => 'Nîşana %1 qeydan rakir',

	// --> Whitelist
	'BbOptionsSaved'			=> 'Bijareyên hatin de.',
	'BbWhitelistHint'			=> 'Destûbarkirina bêcihî di navkê destûbaran HÊM were li ber te bi spam xebir dibe, an jî dibe ku Bad Behaviour bi tamî were rawestin bike! JI NAVKÊ DESTÛBARAN NE BÊE, eger hûn 100% PIŞGIRTIN bin ku divê hûn bike.',
	'BbIpAddress'				=> 'Adrêsê IP',
	'BbIpAddressInfo'			=> 'Adrêsên IP an jî navbera adrêsan di forma CIDR ku were destûbar bike (her rêdanê yek)',
	'BbUrl'						=> 'URL',
	'BbUrlInfo'					=> 'Parçeyên URL ku bi / destpêkirin piştî navê hostê sîta weba min (her pêdanê yek)',
	'BbUserAgent'				=> 'Ajana Bikarvan',
	'BbUserAgentInfo'			=> 'Rêzên ajanên bikarvan ku were destûbar bike (her pêdanê yek)',

	// --> Settings
	'BbSettingsUpdated'			=> 'Sazkamên Bad Behaviour hatin nûkirin',
	'BbLogRequest'				=> 'Daxwaza HTTP tê tomar kirin',
	'BbLogVerbose'				=> 'Hestdar',
	'BbLogNormal'				=> 'Normal (tê pêşgirtin)',
	'BbLogOff'					=> 'Tomar neke (tê pêşgirtin nabe)',
	'BbSecurity'				=> 'Ewtiyazî',
	'BbStrict'					=> 'Kontrola zor',
	'BbStrictInfo'				=> 'spamê zêde serdest dike, lê dibe ku hin mirovan were serdest bike',
	'BbOffsiteForms'			=> 'Destûbarta şandinana formên ji sîtên din re bike',
	'BbOffsiteFormsInfo'		=> 'Ji bo OpenID pêwîz e; spamê tewedî zêde dike',
	'BbHttpbl'					=> 'http:BL',
	'BbHttpblInfo'				=> 'Ji bo bi kar anîna taybetiyên http:BL yê Bad Behaviour hûn divê %1 hebe',
	'BbHttpblKey'				=> 'Çîka Têkildariyê ya http:BL',
	'BbHttpblThreat'			=> 'Astê herî kêm ê tehdîdê (25 tê pêşgirtin)',
	'BbHttpblMaxage'			=> 'Kewnan herî mezin a daneyan (30 tê pêşgirtin)',
	'BbReverseProxy'			=> 'Proxy ya hilberandî/Balancerê',
	'BbReverseProxyInfo'		=> 'Eger hûn Bad Behaviour li binê proxyyek hilberandî, balancer, acceleratora HTTP, cacheya naverokê an teknolojiyeke wekhev bi kar tînin, bijareya Reverse Proxy were veke.<br>Eger hûn zincîreyek bi du an zêde proxyyên hilberandî di nav serverê min û Înternetê yê herî vekirî hene, hûn divê <em>hemû</em> navbera adrêsên IP (di forma CIDR) yê hemû serverên proxy, balancer h.w. binirhînin. Bêna, dibe ku Bad Behaviour nikare adrêsê rastiyê IP ya klientê destûbarta bike.<br>Weke navbera, serverên proxy-ya min divê adrêsê IP ya klientê yê Înternetê ku daxwaz lê hatîye di sernavek HTTP de saz bike. Eger hûn sernav binirhînin, %1 were bi kar tê. Serwerên proxy ênpir dibihînin X-Forwarded-For piştguhêzandin hûn tenê divê têbînî bike ku ew li serverên proxy min vekirî ye. Navên din ên sernavên pêşgirtî hene %2 û %3.',
	'BbReverseProxyEnable'		=> 'Reverse Proxy were veke',
	'BbReverseProxyHeader'		=> 'Sernavê ku adrêsê IP ya klientên yê Înternetê tê de',
	'BbReverseProxyAddresses'	=> 'Navbera adrêsên IP an forma CIDR ji bo serverên proxy-ya min (her pêdanê yek)',

	'BbBehavioral'           => 'Analîza Tevdîrê',
	'BbEnableBehavioral'     => 'Analîza tevdîrê were veke (nenasîyên lezan, UA/IP yên dinê)',
	'BbEnableBehavioralInfo' => 'Şablonên daxwazan li her sesyonê were zêdekirin. Ewere vekirî ew baş e.',
	'BbEnableFingerprinting' => 'Şopana tîna TLS/HTTP/2 were veke (JA3, H2, rêza sernavan)',
	'BbEnableFingerprintingInfo' => 'Tenê tînên nenas yên xerab were serdest dike. Pêwîz dike enable_fingerprinting=true bihate. Dibe ku li brawzer/proxyên kevn qeydên nenasê êrêhtî bihate.',
	'BbInspectJson'          => 'Bedenên daxwaza JSON ji bo çalşiran were çûd bike',
	'BbInspectJsonInfo'      => 'HIŞYARÎ: API-ên AJAX/JSON dişkênîn (şêwemaya wîkîyê, parçeyên kodu qeydên nenasê êrêhtî dibihînin). Vêçayê bihêz.',
	'BbInspectMultipart'     => 'Bedenên multipart/form-data ji bo çalşiran were çûd bike',
	'BbInspectMultipartInfo' => 'HIŞYARÎ: Barkirina filean dişkênîn. Vêçayê bihêz.',

	'BbEnableClientHints'      => 'Destûbarkirina Hints ya Kliyantê were veke',
	'BbEnableClientHintsInfo'  => 'Sernavên Sec-CH-UA li hata User-Agent destûbare bike ji bo dîtina brawzerên spoofkirî (Chrome 89+).',
	'BbEnableAgentic'          => 'Dîtina Tevdîra Ajankî were veke',
	'BbEnableAgenticInfo'      => 'Şablonên ajana AI bibîne: think-then-fetch, lêgerandinên ne-linear, hedefdanî ya tam.',
	'BbStrictSearchEngines'    => 'Motorên lêdanê yên zor',
	'BbStrictSearchEnginesInfo' => 'Kontrolên zor li botên motorên lêdanê yên destûbar nehatî (Googlebot, Bingbot, …) were bêkirin beriya ku hêde bihêşîn.',
	'BbEnableDynamicIp'        => 'Kelandina navbera IP ya dinamik were veke',
	'BbEnableDynamicIpInfo'    => 'Navberên IP yê fermî ji Google, Bing, OpenAI, Anthropic, Apple h.w. bixwe (24h di cacheyê de, 7 rojên kevn di fallbackê de).',

	'BbAiCrawlers'           => 'Kontrola Crawlerên AI',
	'BbBlockUnverifiedAi'    => 'Crawlerên AI yên destûbar nehatî serdest bike',
	'BbBlockUnverifiedAiInfo' => 'Crawlerên AI yên ku kontrola DNS/IP neberrab der serdest dike (botên spoofkirî).',
	'BbStrictAi'             => 'Moda AI ya zor (AI ya destûbar nehatî jî serdest bike, tehdî ku destûbar be)',
	'BbStrictAiInfo'         => 'Hemû crawlerên AI yên ku di navkê destûdaran de nebin serdest dike, tehdî ku destûbar bin.',
	'BbAllowedAiCrawlers'    => 'Çîkên crawlerên AI yên destûbar (her pêdanê yek)',
	'BbAllowedAiCrawlersInfo' => 'Çîk: GPTBot, ClaudeBot, Google-Extended, PerplexityBot, Meta-ExternalAgent, Applebot-Extended, CCBot, ia_archiver',

	'BbDnsbl'                => 'DNSBL / http:BL',
	'BbDnsblEnabled'         => 'Kontrolên DNSBL were veke',
	'BbDnsblLists'           => 'Navkên DNSBL (her pêdanê yek)',
	'BbDnsblListsInfo'       => 'Lêkere: zen.spamhaus.org, bl.spamcop.net',

	'BbRateLimits'           => 'Sînorkirina Lezê',
	'BbRateLimitEnabled'     => 'Sînorkirina lezê were veke',
	'BbRateGlobalRequests'   => 'Daxwazên global li her pencereyê',
	'BbRateGlobalWindow'     => 'Pencereya global (saniye)',
	'BbRatePerMinuteRequests'=> 'Daxwazên her deqîqe',
	'BbRatePerMinuteWindow'  => 'Pencereya her deqîqe (saniye)',
	'BbRatePostRequests'     => 'Daxwazên POST li her pencereyê',
	'BbRatePostWindow'       => 'Pencereya POST (saniye)',
	'BbRateLoginRequests'    => 'Daxwazên têkevdarî li her pencereyê',
	'BbRateLoginWindow'      => 'Pencereya têkevdarî (saniye)',

	'BbChallenge'            => 'Sîstema Bersivê',
	'BbChallengeEnabled'     => 'Bersiv were veke',
	'BbChallengeProvider'    => 'Peydarê bersivê',
	'BbChallengeSiteKey'     => 'Çîka sîtê',
	'BbChallengeSecretKey'   => 'Çîka sirrê',
	'BbRecaptchaMinScore'    => 'Skora herî kêm ya reCAPTCHA v3',

	'BbPerformance'          => 'Performans',
	'BbSkipExtensions'       => 'Jişeyên ku were bihêz (her pêdanê yek)',
	'BbSkipPaths'            => 'Pêşgirên riya ku were bihêz (her pêdanê yek)',

	'BbGeoip'                => 'Serdestkirina GeoIP / ASN',
	'BbGeoipEnabled'         => 'Lêdanên GeoIP were veke',
	'BbGeoipDbPath'          => 'Riya DB-ya MaxMind',
	'BbBlockedCountries'     => 'Welatên serdestkirî (kodekên ISO, her pêdanê yek)',
	'BbBlockedAsns'          => 'ASN-ên serdestkirî (her pêdanê yek)',

	'BbBlockPage'                  => 'Rûpela Serdestkirinê',
	'BbShowDetailedBlockPage'      => 'Rûpela serdestkirinê yê hestdar nîşan bike',
	'BbShowDetailedBlockPageInfo'  => 'Sebab, URI-ya daxwazê û çîka alîkarîyê ya teknîkî li ser rûpela serdestkirinê nîşan bike. Ji bo hilberandinê tê pêşgirtin.',
	'BbShowContactInfo'            => 'Agahiyên têkildarîyê li ser rûpela serdestkirinê nîşan bike',
	'BbShowContactInfoInfo'        => 'E-maila adminan li ser rûpela serdestkirinê nîşan bike (tenê dema ku rûpela serdestkirinê yê hestdar vekirî be).',
	'BbSettingsSaveFailed'         => 'Sazkamên Bad Behaviour nehatin tomardan',

	// === Basic section ===
	'BbBasicSection'      => 'Sazkamên bingehî',
	'BbAdvancedSection'   => 'Sazkamên pêşvekirî',
	'BbAdvancedHint'      => 'Pirane operatoran naçê eyan biguhêzin.',

	// === Basic knobs ===
	'BbPreset'            => 'Pêşkirdina botan',
	'BbPresetInfo'        => 'Kî botan bibînin. "minimal" (lêkere) herî zû ye; "full" herî dîsa ye.',
	'BbStrictness'        => 'Rewşa serdestkirinê',
	'BbStrictnessInfo'    => 'tenê-monitor log dike lê serdest neke; normal çalşirên destûbar serdest dike; zor bi tundî serdest dike.',
	'BbLoggingMode'       => 'Tomarkirin',
	'BbLoggingModeInfo'   => 'Normal (tê pêşgirtin), Hestdar (her daxwazê tê tomar kirin), Veçayê',
	'BbLogModeNormal'     => 'Normal',
	'BbLogModeVerbose'    => 'Hestdar',
	'BbLogModeOff'        => 'Veçayê',
	'BbBehindProxy'       => 'Sît li binê proxyyek hilberandî an CDN e',
	'BbBehindProxyInfo'   => 'Were veke eger li binê Cloudflare, AWS, GCP, Fastly h.w. be. Hûn divê navbera adrêsên IP yê proxyê di Pêşvekirinê de zêde bike — bêyan wan, adrêsên rastiyê IP yê klientê nehat destûbarkirin.',

	// === Advanced section headers ===
	'BbAdvCore'           => 'Sereke',
	'BbAdvReverseProxy'   => 'Proxy ya Hilberandî',
	'BbAdvAiCrawlers'     => 'Crawlerên AI',
	'BbAdvBotCategories'  => 'Kategoriyên Botan',
	'BbAdvDnsVerification'=> 'Destûbarkirina DNS',
	'BbAdvRateLimits'     => 'Sînorkirina Lezê',
	'BbAdvHeadDetection'  => 'Dîtina Daxwazên HEAD',
	'BbAdvAssetScraping'  => 'Dîtina Bişopanayê ya Amûran',
	'BbAdvDynamicIp'      => 'Navbera IP ya Dinamik',
	'BbAdvOnDemandRefresh'=> 'Nûbûna IP ya Li Dema Demê',
	'BbAdvHttpbl'         => 'Project Honeypot http:BL',
	'BbAdvDnsbl'          => 'DNSBL',
	'BbAdvChallenge'      => 'Bersiv / CAPTCHA',
	'BbAdvPerformance'    => 'Performans',
	'BbAdvGeoip'          => 'Serdestkirina GeoIP / ASN',
	'BbAdvFingerprints'   => 'Tînên TLS / HTTP/2',
	'BbAdvCustomRules'    => 'Rêgimên Taybet',
	'BbAdvBlockPage'      => 'Rûpela Serdestkirinê',

	// === on_demand_ip_refresh cloud providers ===
	'BbCloudProviderAws'        => 'AWS',
	'BbCloudProviderCloudflare' => 'Cloudflare',
	'BbCloudProviderFastly'     => 'Fastly',
	'BbCloudProviderGcp'        => 'Google Cloud',
	'BbCloudProvidersInfo'      => 'Nûbûna li dema demê di taqê parîzanên taybet were çûd bike. Vala = her çar.',

	// === Log retention ===
	'BbAdvLogRetention'              => 'Tomarkirina Logê',
	'BbLogRetentionEnabled'          => 'Paqijkirina otomatîk a logê were veke',
	'BbLogRetentionEnabledInfo'      => 'Rêdanên logê yên ji pencereyê tomardanê kevn bi awayê pêriodîk jê bibe. Ji bo sîtên bê girişegihî ya cron tê pêşgirtin.',
	'BbLogRetentionMaxAgeDays'       => 'Pencereya tomardanê (roj)',
	'BbLogRetentionMaxAgeDaysInfo'   => 'Rêdanên jihev kevn jê dibin. Lêkere: 7. Nirhindên pêşgirtî: 7, 14, 30, 90.',
	'BbLogRetentionMaxRows'          => 'Hejmara herî mezin a rêdanan (0 = sînorek tune)',
	'BbLogRetentionMaxRowsInfo'      => 'Eger were saz kirin, pêştî nû jê dibin her kengî navkê ji vê mezinahî derbas dibe, bi navbera kevniyê. Ji bo sîtên bi trafîka bilind baş e.',
	'BbLogRetentionProbability'       => 'Jêdiva îhtîmalê (1 di N)',
	'BbLogRetentionProbabilityInfo'   => '1 di N daxwazan deriyê kevniyê kontrol dike. Bilind = barê DB ê kêm. Lêkere: 1000.',
	'BbLogRetentionMinInterval'      => 'Navbera herî kêm di nav paqijkirinan (saniye)',
	'BbLogRetentionMinIntervalInfo'  => 'Sînora herî kêm ya frekansa paqijkirina. Lêkere: 21600 (6h).',
	'BbLogRetentionLockTtl'          => 'TTL-ya kilêdî ya paqijkirina (saniye)',
	'BbLogRetentionLockTtlInfo'      => 'Mutexa paqijkirina were hilat. Lêkere: 600 (10 deqîqe).',

	// === misc new fields ===
	'BbDnsVerificationEnabled'  => 'Destûbarkirina DNS were veke',
	'BbDnsVerificationInfo'     => 'Daxwazên botan (mîna Googlebot) bi lêdana DNS-yê hilberandî destûbare bike. Botên spoofkirî dibihîne.',
	'BbDnsTimeoutMs'            => 'Kevtina lêdanê ya DNS (ms)',
	'BbDnsPositiveTtl'          => 'TTL-ya cacheyê ya erê (saniye)',
	'BbDnsNegativeTtl'          => 'TTL-ya cacheyê ya ne-erê (saniye)',
	'BbDnsRequireForward'       => 'Pêşgirtina tasdîqkirina forward (PTR + qeyda A) were xweş bike',
	'BbDnsRequireForwardInfo'   => 'Spoofkirina PTR dibihîne, lê lêzîname û xetara FP ya IPv6 zêde dike.',

	'BbHeadRefererExemptPaths'  => 'Riyên mûker ji bo HEAD (her pêdanê yek)',
	'BbHeadRefererExemptInfo'   => 'Riyên ku HEAD bê Referer lêker e (mîna /api/, /wp-json/).',

	'BbAssetExtensionsLabel'    => 'Jişeyên amûran ku were parastin (her pêdanê yek)',
	'BbAssetExtensionsInfo'     => 'Tîpên filean ku li bo bişopanayê bi awayê rasterast were çavdêrkirin, bêyî barkirina rûpelan.',

	'BbOnDemandBotIds'          => 'ID-ên botan ku were nû bike (vala = hemû)',
	'BbOnDemandBotIdsInfo'      => 'Nûbûnê di taqê botên taybet were çûd bike. Vala bihêzê ta hemû botên qeyddar were nû bike.',
	'BbOnDemandProbability'     => 'Jêdiva îhtîmalê (1 di N)',
	'BbOnDemandMinAge'          => 'Kevniya herî kêm a cacheyê (saniye)',
	'BbOnDemandLockTtl'         => 'TTL-ya kilêdî (saniye)',
	'BbOnDemandCacheTtl'        => 'TTL-ya cacheyê (saniye)',
	'BbOnDemandFeedTimeout'     => 'Kevtina bistihîna feedê (saniye)',

	'BbDynamicIpTtl'            => 'TTL-ya cacheyê (saniye)',
	'BbDynamicIpFeeds'          => 'Feedên ku were nû bike (her pêdanê yek)',

	// === Time-window selector / dashboards ===
	'BbLastSeen'             => 'Dîtina dawî',
	'BbSeverity'             => 'Girîngî',
	'BbStatusBreakdown'      => 'Parçebreşiya rewşan',
	'BbBotBreakdown'         => 'Parçebreşiya botan',
	'BbTopBlocked'           => 'IP-ên herî serdestkirî',
	'BbGeoSummary'           => 'Kurteya cografî',
	'BbCountry'              => 'Welat',
	'BbAsn'                  => 'ASN',
	'BbVerifiedPct'          => '% ya destûbar',
	'BbNoData'               => 'Ji bo pencereyê hilbijartî tu dane tune',
	'BbCategory'             => 'Kategorî',
	'BbResponseTime'         => 'Dema cavdêrê',
	'BbDateCol'              => 'Dem / IP / Rewş',
	'BbSelectRow'            => 'Şikil hilbijêre',

	// === Active-filter chips ===
	'BbChipSlow'             => 'Tenê hêst',
	'BbChipDate'             => 'Navbera tarîxan',
	'BbChipResolved'         => 'Çûda kirî',
	'BbChipStatusCode' => 'Kodeka rewşê',
	'BbChipIp'         => 'IP',
	'BbChipUa'         => 'UA',
	'BbChipUri'        => 'URI',
	'BbChipJa3'        => 'JA3',
	'BbChipAsn'        => 'ASN',
	'BbChipCountry'    => 'Welat',

	// === Manage view additions ===
	'BbViewHeaders'          => 'Sernavên bibîre',
	'BbViewBody'             => 'Bedenê bibîre',
	'BbViewContentLabel'     => 'Naverok',
	'BbViewModeFull'         => 'Tam (her timê nîşan dîdan)',
	'BbViewModeTeaser'       => 'Kurte (klik bike ji bo belgedan)',
	'BbViewModeHidden'       => 'Veşûr (li dema demê nîşan bike)',
	'BbHide'                 => 'veşûr bike',
	'BbChars'                => 'karakter',

	// === Custom rules ===
	'BbCustomRules'                => 'Rêgimên Taybet',
	'BbCustomRulesLabel'           => 'Rêgimên taybet (her pêdanê yek object JSON)',
	'BbCustomRulesInfo'            => 'Her pêdan objectek JSON e ku çîkên wê hene: type (ip|ua_regex|ua_contains|asn|country|header), value, action (allow|block|challenge|log), û id. Mîna: {"type":"ua_regex","value":"/Googlebot/i","action":"log","id":"audit_googlebot"}',

	// === Body scan ===
	'BbBodyScanSkipFields'         => 'Zevayên ku were bihêz di çûdina bedenê',
	'BbBodyScanSkipFieldsInfo'     => 'Navê zevayek her pêdanê yek. Zevayên li navkê hatine di dema çûdina bedenê SQL/XSS de were bihêzin.',

	// === Advanced filters ===
	'BbAdvancedFilters'     => 'Filtra pêşvekirî',
	'BbDateFrom'            => 'Ji',
	'BbDateTo'              => 'Bo',
	'BbJa3'                 => 'Hashê JA3',
	'BbSlowOnly'            => 'Tenê daxwazên hêst (>1s)',

	// === Resolved workflow ===
	'BbResolvedActive'      => 'Tenê çalak',
	'BbResolvedOnly'        => 'Tenê çûda kirî',
	'BbResolvedAll'         => 'Çalak + çûda kirî',
	'BbResolved'            => 'çûda kirî',
	'BbActionResolve'       => 'çûda bike',
	'BbActionUnresolve'     => 'çûdayê vegerîn',
	'BbRowResolved'         => 'Qeyda logê hatî nîşankirin wek çûda kirî',
	'BbRowUnresolved'       => 'Qeyda logê hatî nîşankirin wek neçûda kirî',

	// === Bulk actions ===
	'BbBulkDeleteSelected'      => 'Yek hilat jê bibe',
	'BbBulkWhitelistSelected'   => 'IP-ên bihêz bo navkê destûbaran',
	'BbBulkResolveSelected'     => 'Nîşan bike wek çûda kirî',
	'BbBulkUnresolveSelected'   => 'Nîşan bike wek neçûda kirî',
	'BbBulkHint'                => 'Sê herem hilbijêre, paşê klik bike ser karmeyek.',
	'BbNoItemsSelected'         => 'Tu tişt hilbijartî tune',
	'BbBulkDeleted'             => '%1 qeydên logê hatin jêhatin',
	'BbBulkWhitelisted'         => '%1 IP hatin zêdekirin bo navkê destûbaran',
	'BbBulkResolved'            => '%1 qeyd hatin nîşankirin wek çûda kirî',
	'BbBulkUnresolved'          => '%1 qeyd hatin nîşankirin wek neçûda kirî',
	'BbMarkAll'                 => 'Hemî şikilên li ser vî rûpelê nîşan bike',
	'BbMarkNone'                => 'Hemî şikilan bê nîşankirî bike',

	'BbBulkFailed'              => 'Şikilên hilbijartî nehatin nûkirin. Databazê kontrol bike an jî dîsa bicîh bike.',
	'BbBulkWhitelistedNone'     => 'Tu IP nû hatin zêdekirin — hemû IP-ên hilbijartî heta nû di navkê destûbaran de bûn.',

	// === Verified badge ===
	'BbVerified'             => 'destûbarkirî',
	'BbUnverified'           => 'nedestûbarkirî',

	// === ResultCode enum mapping (BbStatus_<code>) ===
	'BbStatus_allowed'                    => 'Daxwaz hatî destûbarkirin',
	'BbStatus_blocked.bot'                => 'Bota nas hatî serdestkirin',
	'BbStatus_blocked.ai_crawler'         => 'Crawlerê AI hatî serdestkirin',
	'BbStatus_blocked.seo_crawler'        => 'Crawlerê SEO hatî serdestkirin',
	'BbStatus_blocked.malicious_ua'       => 'User-Agent ê hostile',
	'BbStatus_blocked.attack_pattern'     => 'Naveroka çalşirî hatî dîtin',
	'BbStatus_blocked.dnsbl'              => 'Heqdarî bi DNSBL',
	'BbStatus_blocked.httpbl'             => 'Heqdarî bi http:BL',
	'BbStatus_blocked.behavioral'         => 'Nenasîyeke tevdîrê',
	'BbStatus_blocked.fingerprint'        => 'Tîneke xerab',
	'BbStatus_blocked.rate_limit'         => 'Sînora lezê hatî derbas',
	'BbStatus_blocked.custom_rule'        => 'Heqdarî bi rêgimê taybet',
	'BbStatus_blocked.geoip'              => 'Serdestkirina GeoIP',
	'BbStatus_blocked.residential_proxy'  => 'Proxyya malan hatî serdestkirin',
	'BbStatus_challenge.required'         => 'Bersiv pêwîz e',
	'BbStatus_challenge.failed'           => 'Bersiv bê serkeftin bû',
	'BbStatus_error.internal'             => 'Çateke navxwe',
	'BbStatus_error.configuration'        => 'Çateke çêkirinê',

	// === Time-window tabs ===
	'BbWindow24h' => '24 saetên dawî',
	'BbWindow7d'  => '7 rojên dawî',
	'BbWindow30d' => '30 rojên dawî',
	'BbWindowAll' => 'Hemû dem',

	// === Preset dropdown ===
	'BbPresetMinimal'        => 'Herî hêd (lêkere)',
	'BbPresetFull'           => 'Tam',
	'BbPresetVerifiedOnly'   => 'Tenê destûbarkirî',
	'BbPresetNoAi'           => 'Bê-AI',
	'BbPresetNoSeo'          => 'Bê-SEO',
	'BbPresetEuOnly'         => 'Tenê EU',
	'BbPresetHumanOnly'      => 'Tenê mirovan',
	'BbPresetCustom'         => 'Taybet',

	// === Strictness dropdown ===
	'BbStrictnessMonitorOnly' => 'Tenê-monitor',
	'BbStrictnessNormal'      => 'Normal',
	'BbStrictnessStrict'      => 'Zor',

	// === Challenge provider dropdown ===
	'BbChallengeProviderBuiltin'   => 'Yexebûyar (PoW)',
	'BbChallengeProviderHcaptcha'  => 'hCaptcha',
	'BbChallengeProviderRecaptcha' => 'reCAPTCHA v3',
	'BbChallengeProviderTurnstile' => 'Cloudflare Turnstile',

	// === Head Request Detection (newly translated form labels) ===
	'BbEnableHeadRequest'        => 'Dîtina daxwazên HEAD were veke',
	'BbHeadRequireReferer'       => 'Referer li HEAD were xweş bike',
	'BbHeadFloodThreshold'       => 'Sînora floodê (li her sesyonê)',
	'BbHeadProbeThreshold'       => 'Sînora probeê (li her IP / 5 deqîqe)',

	// === Asset Scraping (newly translated form labels) ===
	'BbEnableAssetScraping'        => 'Dîtina bişopanayê ya amûran were veke',
	'BbAssetNoRefererThreshold'    => 'Sînora bê-Referer (li her IP / saet)',
	'BbAssetOnlySessionThreshold'  => 'Sînora sesyona tenê-amûr',
	'BbAssetPatternThreshold'      => 'Sînora şablonê ya rex û (li her IP / 5 deqîqe)',

	// === Dynamic IP Ranges ===
	'BbEnableDynamicIpRanges' => 'Navbera IP ya dinamik were veke',

	// === On-demand IP Refresh ===
	'BbEnableOnDemandRefresh'    => 'Nûbûna li dema demê were veke',
	'BbOnDemandRefreshInfo'      => 'Cacheyê navbera IP di dema daxwazan de nû bike. Eger hûn girişegihî ya cron nebine, bi kar bîne.',
	'BbOnDemandBotIdsPlaceholder' => 'googlebot, gptbot, claude…',

	// === Fingerprint field labels ===
	'BbFpBadJa3'          => 'JA3-ya xerab',
	'BbFpBadH2'           => 'H2-ya xerab',
	'BbFpBotHeaderOrders' => 'Rêza sernavên botan',
	'BbFpExpectedJa3'     => 'JA3-ya tê hêwandin',

	// === Bot category list titles + hint ===
	'BbListBlocked'   => 'Serdestkirî',
	'BbListChallenge' => 'Bersiv (CAPTCHA)',
	'BbListLogOnly'   => 'Tenê log (û têbînî tune)',
	'BbListAllowed'   => 'Bi awayê xwerû destûbarkirî',
	'BbListHint'      => 'Kategoriyên di vî navkê de karê wê biçîkin, bi navbereya kategoriyê.',

	// === Bot category dropdown labels (manage filter) ===
	'BbCatSearchEngine'    => 'Motorê Lêdanê',
	'BbCatAiCrawler'       => 'Crawlerê AI',
	'BbCatSocialCrawler'   => 'Crawlerê Civakî',
	'BbCatSeoCrawler'      => 'Crawlerê SEO',
	'BbCatArchiveCrawler'  => 'Crawlerê Arşivê',
	'BbCatMonitoring'      => 'Çavdêrkirin',
	'BbCatFeedReader'      => 'Bîhînerê Feedê',
	'BbCatShoppingCrawler' => 'Crawlerê Mûkirî',
	'BbCatCloudInfra'      => 'Bîneşastana Cloudê',
	'BbCatSecurityScanner' => 'Çavdêrkerê Ewtiyaziyê',
	'BbCatResidentialProxy'=> 'Proxyya Malan',
	'BbCatMalicious'       => 'Hostile',
	'BbCatUnknown'         => 'Nenas',

	// === Placeholders ===
	'BbJa3Placeholder' => 'Hashê 32 karakteran',

	// === Summary severity group labels ===
	'BbSevAttackPatterns' => 'Şablonên çalşirî',
	'BbSevChallenges'     => 'Bersivên derhatibû',
	'BbSevPermitted'      => 'Destûbarked',
	'BbSevErrors'         => 'Çat',

	// === Summary table column (was used but missing from set) ===
	'BbCategories' => 'Kategorî',

	'BbResultBreakdown'    => 'Parçebreşiya encamê',
	'BbBreakdownBlocked'   => 'Serdestkirî',
	'BbBreakdownMonitored' => 'Çavdêrkirî',
	'BbBreakdownAllowed'   => 'Destûbarkirî',
	'BbViewAllInLog'       => 'Hemû li logê bibîne',
	'BbAllowedHintVerbose' => 'Rêbasê destûbarkirî tenê dema ku tomarkirina hestdar vekirî be tê tomar kirin. Di Sazkamê de logging_mode=verbose were bilêz da hûn bibînin çi derbas dibe.',


// Mail queue operational messages
	'tool_mailqueue' => [
		'name' => 'Rêza e-nameyan',
		'title' => 'Tenduristiya rêza e-nameyan',
	],
	'MailQueueCliHint' => '%1 bi cron an systemd bixebitîne da ku rêzê vala bike. Berî ku vegere şandina hevdem, zêdekirina peyamên nû rawestîne û peyamên kom bûne bişîne.',
	'MailQueueAsync' => 'Şandina nehevdem:',
	'MailQueueOldest' => 'Peyama herî kevn a li bendê (UTC):',
	'MailQueueWorkers' => 'Karker',
	'MailQueueNoWorkers' => 'Tu karker hîn rapor neda ku xebitiye. Tenê kûrahiya rêzê nîşan nade ku şandin bi awayekî baş dimeşe.',
	'MailQueueWorker' => 'Karker',
	'MailQueueStopped' => 'Rawestiyayî (UTC)',
	'MailQueueLastResult' => 'Encama dawî',
	'MailQueueRecent' => 'Peyamên dawî',
	'MailQueueEmpty' => 'Rêz vala ye.',
	'MailQueueAttempts' => 'Hewldan',
	'MailQueueErrorClass' => 'Çînê çewtiyê',
	'MailQueueRetryNow' => 'Veguheztina rêzê',
	'MailQueueRetryDone' => 'Peyam vegeriya rêzê. Ji panela rêveberiyê tu e-name nehat şandin.',
	'MailQueueDeleteDone' => 'Daneyên meta yên peyamê yên di rewşa dawî de hatin paqijkirin.',
	'MailQueueActionFailed' => 'Kiryara rêzê bi ser neket ji ber ku rewşa peyamê guherî an kiryar ne destûrkirî ye.',
	'MailQueueEnable' => 'E-nameyên derketî bixe rêzê:',
	'MailQueueEnableInfo' => 'Di şûna şandina wan di dema daxwaza mêvan de, e-nameyên derketî ji bo karkerê CLI tomar bike. Berî ku vê vebijarkê çalak bike, karker bixebitîne.',
	'TestEmailQueued' => 'E-nameya testê hate dan rêzê.<br>Ji bo radestkirina wê karkerê rêza e-nameyan bixebitîne.',
	'MassemailQueued' => 'E-nameya giştî hate dan rêzê',
	'MailQueueDigestInterval' => 'Navbera kurtenavê ya lêdîneran bi çirke (0 = radestkirina tavilê):',
];
