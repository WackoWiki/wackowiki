<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$ap_translation = [

	'CategoryArray'		=> [
		'basics'		=> 'Feidhmeanna bunúsacha',
		'preferences'	=> 'Roghanna',
		'content'		=> 'Inneachair',
		'users'			=> 'Úsáideoirí',
		'maintenance'	=> 'Cothromú',
		'messages'		=> 'Teachtaireachtaí',
		'extension'		=> 'Síneadh',
		'database'		=> 'Bunachar sonraí',
	],

	// Admin panel
	'AdminPanel'				=> 'Painéal Rialaithe Riaracháin',
	'RecoveryMode'				=> 'Mód Aisghabhartha',
	'Authorization'				=> 'Ú局局长',
	'AuthorizationTip'			=> 'Cuir isteach focal faire na riaracháin (déan cinnte go bhfuil fianáin ceo leor i do bhrabhsálaí).',
	'NoRecoveryPassword'		=> 'Níl focal faire na riaracháin sonraithe!',
	'NoRecoveryPasswordTip'		=> 'Nóta: Is baghdáil don tslándáil atá i bpoblacht focal faire riaracháin! Cuir hais do fhocail faire sa chomhad cumraíochta agus ruigh an clár arís.',

	'ApDevNologinBlocked'		=> 'Rochtain bactha: tá AP_DEV_NOLOGIN cumraithe in admin.php ach níor tháinig an iarratas ó localhost (127.0.0.1, ::1, nó localhost). Is comhartha um dhéanaí í seo agus ní mór é a dhíchumraíocht ar tháirgeadh. Socraigh <code>AP_DEV_NOLOGIN = 0</code> in admin.php chun rochtain a chur arís.',
	'ApDevNologinBlockedLog'	=> '!!! SLÁNDÁIL: tá %1 cumraithe ach Accessed admin.php ó sheoladh neamhfhreastalaí (%2). Blocáladh rochtain ar an bpainéal riaracháin.',

	'ErrorLoadingModule'		=> 'Earráid ag modul riaracháin %1 a luchtú: níl sé ann.',

	'ApHomePage'				=> 'Leathanach Baile',
	'ApHomePageTip'				=> 'Oscail an leathanach baile, ní fhágann tú amach as riarachán an chórais',
	'ApLogOut'					=> 'Logáil amach',
	'ApLogOutTip'				=> 'Fág amach as riarachán an chórais',

	'TimeLeft'					=> 'Am atá fágtha:  %1 nóiméad',
	'TimeLeftInfinity'			=> 'Am atá fágtha:  %1 (mód forfatha)',
	'ApVersion'					=> 'leagan',

	'SiteOpen'					=> 'Oscail',
	'SiteOpened'				=> 'láithreán oscailte',
	'SiteOpenedTip'				=> 'Tá an láithreán oscailte',
	'SiteClose'					=> 'Dún',
	'SiteClosed'				=> 'láithreán dúnta',
	'SiteClosedTip'				=> 'Tá an láithreán dúnta',

	'System'					=> 'Córas',

	// Generic
	'Cancel'					=> 'Cealaigh',
	'Add'						=> 'Cuir leis',
	'Edit'						=> 'Cuir in eagar',
	'Remove'					=> 'Bain',
	'Enabled'					=> 'Cumraithe',
	'Disabled'					=> 'Díchumraithe',
	'None'						=> 'ar bith',
	'Mandatory'					=> 'Riachtanach',
	'Admin'						=> 'Riarthóir',
	'Min'						=> 'Íosta',
	'Max'						=> 'Uasta',

	'MiscellaneousSection'		=> 'Ilchruíocht',
	'MainSection'				=> 'Roghanna Ginearálta',

	'DirNotWritable'			=> 'Níl an t-eolaire %1 inscriobhnach.',
	'FileNotWritable'			=> 'Níl an comhad %1 inscriobhnach.',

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
		'name'		=> 'Bunúsach',
		'title'		=> 'Socruithe bunúsacha',
	],

	// Config Appearance module
	'config_appearance'		=> [
		'name'		=> 'Taispeáint',
		'title'		=> 'Socruithe taispeána',
	],

	// Config Email module
	'config_email'		=> [
		'name'		=> 'Ríomhphost',
		'title'		=> 'Socruithe ríomhphoist',
	],

	// Config Syndication module
	'config_syndication'		=> [
		'name'		=> 'Siondiú',
		'title'		=> 'Socruithe siondiú',
	],

	// Config Filter module
	'config_filter'		=> [
		'name'		=> 'Scagaire',
		'title'		=> 'Socruithe scagaire',
	],

	// Config Formatter module
	'config_formatter'		=> [
		'name'		=> 'Formáidí',
		'title'		=> 'Roghnuithe formáidaithe',
	],

	// Config Notifications module
	'config_notifications'		=> [
		'name'		=> 'Fógraí',
		'title'		=> 'Socruithe fógraí',
	],

	// Config Pages module
	'config_pages'		=> [
		'name'		=> 'Leathanacháin',
		'title'		=> 'Leathanacháin agus paraiméadair an láithreáin',
	],

	// Config Permissions module
	'config_permissions'		=> [
		'name'		=> 'Ceadanna',
		'title'		=> 'Socruithe ceadanna',
	],

	// Config Security module
	'config_security'		=> [
		'name'		=> 'Slándáil',
		'title'		=> 'Socruithe fochórais slándála',
	],

	// Config System module
	'config_system'		=> [
		'name'		=> 'Córas',
		'title'		=> 'Roghnuithe an chórais',
	],

	// Config Upload module
	'config_upload'		=> [
		'name'		=> 'Uaslódáil',
		'title'		=> 'Socruithe ceangail',
	],

	// Deleted module
	'content_deleted'		=> [
		'name'		=> 'Scriosta',
		'title'		=> 'Inneachair nua-scriosta',
	],

	// Menu module
	'content_menu'		=> [
		'name'		=> 'Rogha',
		'title'		=> 'Cuir míleanna roghnacha réamhshocraithe leis, cuir i n-áit nó bain iad',
	],

	// DB Backup module
	'db_backup'		=> [
		'name'		=> 'Réimhshábháil',
		'title'		=> 'Sonraí a shábháil',
	],

	// DB Repair module
	'db_repair'		=> [
		'name'		=> 'Dearadh',
		'title'		=> 'Dearadh agus optamú an bhunachar sonraí',
	],

	// DB Restore module
	'db_restore'		=> [
		'name'		=> 'Athchóirigh',
		'title'		=> 'Sonraí réimhshábhála a athchóiriú',
	],

	// Dashboard module
	'main'		=> [
		'name'		=> 'Rogha Phríomh',
		'title'		=> 'Riarachán WackoWiki',
	],

	// Inconsistencies module
	'maint_inconsistencies'		=> [
		'name'		=> 'Neamhtháithíochtaí',
		'title'		=> 'Neamhtháithíochtaí sonraí a cheartú',
	],

	// Data Synchronization module
	'maint_resync'		=> [
		'name'		=> 'Sioncronú Sonraí',
		'title'		=> 'Sonraí a shioncronú',
	],

	// Mass email module
	'massemail'		=> [
		'name'		=> 'Ríomhphost Massach',
		'title'		=> 'Ríomhphost massach',
	],

	// System message module
	'messages'		=> [
		'name'		=> 'Teachtaireacht Chórais',
		'title'		=> 'Teachtaireachtaí an chórais',
	],

	// System Info module
	'system_info'		=> [
		'name'		=> 'Eolas an Chórais',
		'title'		=> 'Eolas an Chórais',
	],

	// System log module
	'system_log'		=> [
		'name'		=> 'Logchóras',
		'title'		=> 'Logleitreann imeachtaí an chórais',
	],

	// Statistics module
	'system_statistics'		=> [
		'name'		=> 'Staitisticí',
		'title'		=> 'Taispeáin staitisticí',
	],

	// Bad Behaviour module
	'tool_badbehaviour'		=> [
		'name'		=> 'Dóí Iompair',
		'title'		=> 'Dóí Iompair',
	],

	// Registration Approval module
	'user_approve'		=> [
		'name'		=> 'Ceadaigh',
		'title'		=> 'Ceadú cláruithe úsáideoirí',
	],

	// Groups module
	'user_groups'		=> [
		'name'		=> 'Grúpanna',
		'title'		=> 'Bainistiú grúpanna',
	],

	// User module
	'user_users'		=> [
		'name'		=> 'Úsáideoirí',
		'title'		=> 'Bainistiú úsáideoirí',
	],

	// Main module
	'MainNote'					=> 'Nóta: Moltar rochtain ar an láithreán a bhlocadh sealadach le haghaidh cothromú riaracháin.',

	'PurgeSessions'				=> 'Glan',
	'PurgeSessionsTip'			=> 'Glan gach seisiún',
	'PurgeSessionsConfirm'		=> 'An bhfuil fonn ort gach seisiún a ghránadh? Logálfaidh sé seo gach úsáideoir amach.',
	'PurgeSessionsExplain'		=> 'Glan gach seisiún. Logálfaidh sé seo gach úsáideoir amach trí thábla auth_token a bhrúchtadh.',
	'PurgeSessionsDone'			=> 'Glanadh na seisiúin go rathúil.',

	// Basic settings
	'BasicSettingsInfo'			=> '',
	'BasicSettingsUpdated'		=> 'Cuireadh socruithe bunúsacha cothrom le dáta',
	'LogBasicSettingsUpdated'	=> 'Cuireadh socruithe bunúsacha cothrom le dáta',

	'SiteName'					=> 'Ainm an láithreáin:',
	'SiteNameInfo'				=> 'Teideal an láithreáin seo. Taispeánfar ar theideal an bhrabhsálaí, i gceanntóir an téama, i bhfógraí ríomhphoist, etc.',
	'SiteDesc'					=> 'Cur síos ar an láithreán:',
	'SiteDescInfo'				=> 'Breisiún ar theideal an láithreáin a thaispeánann i gceanntóir na leathanach. Míníonn, i bhfocail giorra, cad é atá ar an láithreán seo faoi.',
	'AdminName'					=> 'Riarthóir an láithreáin:',
	'AdminNameInfo'				=> 'Ainm úsáideora an duine atá freagarthach as an gcúramóir iomlán ar an láithreán. Ní úsáidtear an t-ainm seo chun ceadanna rochtana a shocrú, ach is fearr é go gcloíonn sé le hainm an phríomhriarthóra.',

	'LanguageSection'			=> 'Teanga',
	'DefaultLanguage'			=> 'Teanga réamhshocraithe:',
	'DefaultLanguageInfo'		=> 'Sonraíonn sé teanga na dteachtaireachtaí a thaispeántar do chuairteoirí neamhchláraithe, chomh maith leis na socruithe réimire.',
	'MultiLanguage'				=> 'Tacaíocht ilteangach:',
	'MultiLanguageInfo'			=> 'Cumraigh an cumas teanga a roghnú leathanach ar leith.',
	'AllowedLanguages'			=> 'Teanganna ceo leor:',
	'AllowedLanguagesInfo'		=> 'Moltaithe nach roghnaigh tú ach an tacú teanga a mhaith leat a úsáid, mar sinneá roghnaítear gach teanga go dtí seo.',

	'CommentSection'			=> 'Tráchtanna',
	'AllowComments'				=> 'Ceadaigh tráchtanna:',
	'AllowCommentsInfo'			=> 'Cumraigh tráchtanna do chuairteoirí nó d\'úsáideoirí cláraithe amháin, nó díchumraigh iad ar an láithreán iomlán.',
	'SortingComments'			=> 'Sórtáil na tráchtanna:',
	'SortingCommentsInfo'		=> 'Athraíonn sé an t-ord ina thaispeántar tráchtanna na leathanach, le trácht is déanaí NÓ traid is sine ag an mbarr.',
	'CommentsOffset'			=> 'Leathanach na dtráchtanna:',
	'CommentsOffsetInfo'		=> 'Leathanach na dtráchtanna a thaispeáint de réir réamhshocrú',

	'ToolbarSection'			=> 'Barrairlín',
	'CommentsPanel'				=> 'Painéal na dtráchtanna:',
	'CommentsPanelInfo'			=> 'An taispeáint réamhshocraithe de thráchtanna ag bun an leathanaigh.',
	'FilePanel'					=> 'Painéal na gcomhad:',
	'FilePanelInfo'				=> 'An taispeáint réamhshocraithe de cheangail ag bun an leathanaigh.',
	'TagsPanel'					=> 'Painéal na gclib:',
	'TagsPanelInfo'				=> 'An taispeáint réamhshocraithe de phainéal na gclib ag bun an leathanaigh.',

	'NavigationSection'			=> 'Nascleanú',
	'ShowPermalink'				=> 'Taispeáin nasc buan:',
	'ShowPermalinkInfo'			=> 'An taispeáint réamhshocraithe den nasc buan don leagan reatha den leathanach.',
	'TocPanel'					=> 'Painéal an chláir ábhair:',
	'TocPanelInfo'				=> 'Painéal réamhshocraithe an chláir ábhair de leathanach (is féidir go gcaithfidh sé tacaíocht sna teimpléadaí).',
	'SectionsPanel'				=> 'Painéal na rannanna:',
	'SectionsPanelInfo'			=> 'De réir réamhshocraithe, taispeáin an painéal de leathanacha comharsanacha (teastaíonn tacaíocht sna teimpléadaí).',
	'DisplayingSections'		=> 'Rannanna á thaispeáint:',
	'DisplayingSectionsInfo'	=> 'Nuair a bhfuil na roghanna roimhe seo socraithe, cibé nach taispeáint ach foilscribhinní an leathanaigh (<em>íochtarach</em>), ach comharsa (<em>uachtarach</em>), araon, nó eile (<em>crann</em>).',
	'MenuItems'					=> 'Míleanna roghnacha:',
	'MenuItemsInfo'				=> 'Líon réamhshocraithe na míleanna roghnacha a thaispeántar (is féidir go gcaithfidh sé tacaíocht sna teimpléadaí).',

	'HandlerSection'			=> 'Láithreoirí',
	'HideRevisions'				=> 'Folaigh leagananna:',
	'HideRevisionsInfo'			=> 'An taispeáint réamhshocraithe de leagananna an leathanaigh.',
	'AttachmentHandler'			=> 'Cumraigh láithreoir na gceangail:',
	'AttachmentHandlerInfo'		=> 'Ceadaíonn sé taispeáint an láithreora na gceangail.',
	'SourceHandler'				=> 'Cumraigh láithreoir na foilscríobh:',
	'SourceHandlerInfo'			=> 'Ceadaíonn sé taispeáint an láithreora na foilscríobh.',
	'ExportHandler'				=> 'Cumraigh láithreoir easpórtála XML:',
	'ExportHandlerInfo'			=> 'Ceadaíonn sé taispeáint an láithreora easpórtála XML.',

	'DiffModeSection'			=> 'Móid Difríochta',
	'DefaultDiffModeSetting'	=> 'Mód difríochta réamhshocraithe:',
	'DefaultDiffModeSettingInfo'=> 'Mód difríochta roghnaithe roimhe.',
	'AllowedDiffMode'			=> 'Móid difríochta ceo leor:',
	'AllowedDiffModeInfo'		=> 'Moltaithe nach roghnaigh tú ach an tacú móid difríochta a mhaith leat a úsáid, mar sinneá roghnaítear gach mód difríochta go dtí seo.',
	'NotifyDiffMode'			=> 'Mód difríochta na bhfógraí:',
	'NotifyDiffModeInfo'		=> 'An mód difríochta a úsáidtear le haghaidh fógraí i gcorp an ríomhphoist.',

	'EditingSection'			=> 'Iontaite',
	'EditSummary'				=> 'Achoimre na hiontaite:',
	'EditSummaryInfo'			=> 'Taispeáin achoimre na hiontaite sa mód iontaite.',
	'MinorEdit'					=> 'Iontaite bheag:',
	'MinorEditInfo'				=> 'Cumraíonn sé rogha iontaite bheag sa mód iontaite.',
	'SectionEdit'				=> 'Iontaite rannáin:',
	'SectionEditInfo'			=> 'Cumraíonn sé iontaite ar rann amháin de leathanach.',
	'ReviewSettings'			=> 'Athbhreithniú:',
	'ReviewSettingsInfo'		=> 'Cumraíonn sé rogha athbhreithnithe sa mód iontaite.',
	'PublishAnonymously'		=> 'Ceadaigh foilsithe go h-anonym:',
	'PublishAnonymouslyInfo'	=> 'Ceadaigh d\'úsáideoirí foilsithe go h-anonym (chun an ainm a cheallach).',

	'DefaultRenameRedirect'		=> 'Nuair a athainmnítear, cruthaigh athsheánadh:',
	'DefaultRenameRedirectInfo'	=> 'De réir réamhshocraithe, tairgeadh athsheánadh a shocrú chuig seoladh sean an leathanaigh á athainmniú.',
	'StoreDeletedPages'			=> 'Coinnigh leathanacháin scriosta:',
	'StoreDeletedPagesInfo'		=> 'Nuair a scriosann tú leathanach, trácht nó comhad, coinneigh é i rann speisialta, áit a bheidh ar fáil lena athbhreithniú agus a aisghabhú ar feadh tréimhse ama áirithe (mar a thuairtear thíos).',
	'KeepDeletedTime'			=> 'Am stórála na leathanach scriosta:',
	'KeepDeletedTimeInfo'		=> 'An t-eatramh i laethanta. Níl aon bhrí leis gan an rogha roimhe seo. Bain úsáid as nial chun a chinntiú nach scriosfar riamh na heintite (sa chás sin is féidir leis an riarthóir an "carrán" a ghlanadh de láimh).',
	'PagesPurgeTime'			=> 'Am stórála leagananna na leathanach:',
	'PagesPurgeTimeInfo'		=> 'Scriosann sé na leagananna sean go huathoibríoch laistigh den líon lá atá sonraithe. má chuir tú nial isteach, ní bhaintfear na leagananna sean.',
	'EnableReferrers'			=> 'Cumraigh tagairtí:',
	'EnableReferrersInfo'		=> 'Ceadaíonn sé tagairtí seachtaracha a chruthú agus a thaispeáint.',
	'ReferrersPurgeTime'		=> 'Am stórála na dtagairtí:',
	'ReferrersPurgeTimeInfo'	=> 'Coinnigh stair na leathanach seachtaracha tagartha ar feadh níos lú ná líon áirithe lá. Bain úsáid as nial chun a chinntiú nach scriosfar na tagairtí riamh (ach ar láithreán atá á fheiceáil go gníomhach, is féidir le seo a tharú go dtí sáileán an bhunachar sonraí).',
	'EnableCounters'			=> 'Áiritheoirí léimeanna:',
	'EnableCountersInfo'		=> 'Ceadaíonn sé áiritheoirí léimeanna in aghaidh an leathanaigh agus cumraíonn sé taispeáint staitisticí simplí. Ní áirithear amhaircanna úinéir an leathanaigh.',

	// Syndication settings
	'SyndicationSettingsInfo'		=> 'Rialbh socruithe réamhshocraithe siondiú gréasáin do láithreán.',
	'SyndicationSettingsUpdated'	=> 'Cuireadh socruithe siondiú cothrom le dáta.',

	'FeedsSection'				=> 'Bráistí',
	'EnableFeeds'				=> 'Cumraigh bráistí:',
	'EnableFeedsInfo'			=> 'Casann sé bráistí RSS ná nach cásann don chéad vicí iomlán.',
	'XmlChangeLink'				=> 'Mód nasc braist athruithe:',
	'XmlChangeLinkInfo'			=> 'Socraíonn sé cá bhfreagraí braist XML Athruithe nasctha go.',
	'XmlChangeLinkMode'			=> [
		'1'		=> 'amharc difríochta',
		'2'		=> 'an leathanach athraithe',
		'3'		=> 'liosta leagananna',
		'4'		=> 'an leathanach reatha',
	],

	'XmlSitemap'				=> 'Mapa suíomh XML:',
	'XmlSitemapInfo'			=> 'Cruthaíonn sé comhad XML dar teideal %1 laisteadh den fhostaigh xml. Is féidir leat an cosán go dtí an mapa suíomh a chur sa chomhad robots.txt i d\eolaire frídhómhain mar seo a leanas:',
	'XmlSitemapGz'				=> 'Comhbhrú an mhapa suíomh XML:',
	'XmlSitemapGzInfo'			=> 'Más mian leat, is féidir leat do chomhad téacs mapa suíomh a chomhbhrú le gzip chun do riachtanas bandwidth a laghdú.',
	'XmlSitemapTime'			=> 'Am giniú an mhapa suíomh XML:',
	'XmlSitemapTimeInfo'		=> 'Cruthaíonn sé an mapa suíomh faoin amháin seo laistigh den líon lá atá sonraithe. Socraigh nial chun é a giniú ar gach athrú leathanach.',

	'SearchSection'				=> 'Cuardaigh',
	'OpenSearch'				=> 'OpenSearch:',
	'OpenSearchInfo'			=> 'Cruthaíonn sé comhad cur síos OpenSearch sa fhostaigh XML agus cumraíonn sé féidiridirí plugin cuardaigh san cheanntóir HTML.',
	'SearchEngineVisibility'	=> 'Bac innéacsaitheoirí cuardaigh (feimnéacht innéacsaitheora cuardaigh):',
	'SearchEngineVisibilityInfo'=> 'Bac innéacsaitheoirí cuardaigh, ach ceadaigh do luchtóirí gnáth. Forfheidhonn sé socruithe an leathanaigh. <br>Discourage innéacsaitheoirí cuardaigh ó innéacsú an láithreáin seo. Is ar an ghinéacsaitheoir cuardaigh atá freagracht as an iarracht a chomhlíonadh.',



	// Appearance settings
	'AppearanceSettingsInfo'	=> 'Rialbh socruithe taispeána réamhshocraithe do láithreán.',
	'AppearanceSettingsUpdated'	=> 'Cuireadh socruithe taispeána cothrom le dáta.',

	'LogoOff'					=> 'Múchta',
	'LogoOnly'					=> 'logo',
	'LogoAndTitle'				=> 'logo agus teideal',

	'LogoSection'				=> 'Logo',
	'SiteLogo'					=> 'Logo an láithreáin:',
	'SiteLogoInfo'				=> 'Taispeánfar do logo de ghnáth ag cearnóg uachtarach ar chlé na feidhmchláir. Is é 2 MiB an méid uasta. Is iad 255 pixel ar leathan agus 55 pixel ar airde na toiseanna optúla.',
	'LogoDimensions'			=> 'Toiseanna an logo:',
	'LogoDimensionsInfo'		=> 'Leagan agus airde an logo a thaispeántar.',
	'LogoDisplayMode'			=> 'Mód taispeána an logo:',
	'LogoDisplayModeInfo'		=> 'Socraíonn sé cuma an logo. Réamhshocrú ná múchta a bhí ann.',

	'FaviconSection'			=> 'Favicon',
	'SiteFavicon'				=> 'Favicon an láithreáin:',
	'SiteFaviconInfo'			=> 'Taispeánfar d\'aithne ghearr (favicon) de ghnáth i mbarra seolta an bhrabhsálaí, i dtáblaí agus i leabharmharcanna na bhfórsaí. Síosóidh sé seo favicon an téama.',
	'SiteFaviconTooBig'			=> 'Tá an favicon níos mó ná 64 × 64 px.',
	'ThemeColor'				=> 'Dath an théama do bhbarra seolta:',
	'ThemeColorInfo'			=> 'Socraíonn an brabhsálaí dath an bharra seolta ar gach leathanach de réir an datha CSS a sholáthraítear.',
	'ColorScheme'				=> 'Scéimr dathanna:',
	'ColorSchemeInfo'			=> 'Scéim dathanna an vicí. Taispeánann cuairteoirí agus úsáideoirí nua an scéim seo; is féidir le úsáideoirí cláraithe é a athrú in a socruithe.',
	'ColorSchemeAuto'			=> 'Uathibríoch (córas)',
	'ColorSchemeLight'			=> 'Sorcha',
	'ColorSchemeDark'			=> 'Dorcha',

	'LayoutSection'				=> 'Leagan',
	'Theme'						=> 'Téama:',
	'ThemeInfo'					=> 'Dearadh teimpléid a úsáideann an láithreán de réir réamhshocraithe.',
	'ResetUserTheme'			=> 'Athshocraigh gach téama an úsáideora:',
	'ResetUserThemeInfo'		=> 'Athshocraíonn sé gach téama an úsáideora. Rabhadh: Cuireann an gníomh seo gach téama roghnaithe ag úsáideoirí ar ais go dtí an téama réamhshocraithe uile.',
	'SetBackUserTheme'			=> 'Cuir gach téama an úsáideora ar ais go dtí an téama %1.',
	'ThemesAllowed'				=> 'Téamanna Ceo Leor:',
	'ThemesAllowedInfo'			=> 'Roghnaigh na téamanna ceo leor is féidir leis an úsáideoir a roghnú; mar sinneá, tá gach téama ar fáil ceo leor.',
	'ThemesPerPage'				=> 'Téamanna in aghaidh an leathanaigh:',
	'ThemesPerPageInfo'			=> 'Ceadaigh téamanna in aghaidh an leathanaigh, is féidir leis an úinéir leathanach a roghnú trí thréithe an leathanaigh.',


	'StickyRails'				=> 'Páirceanna taobh buan:',
	'StickyRailsInfo'			=> 'Réamhshocrú an vicí don chrann na bpáirí ar an gclí agus don clár ábhair ar an dtaobh láidir. Is féidir le úsáideoirí logáilte é a athrú faoi Socruithe úsáideora → Nascleanúint.',

	'StickyRailMode'			=> 'Mód áraithe na bpáirceanna:',
	'StickyRailModeInfo'		=> 'Cá bhfuil na páirceanna i gcomparáid leis an slat ábhair príomhúil.',
	'StickyRailModeAuto'		=> 'Uathibríoch',
	'StickyRailModeOutside'		=> 'Taobh amuigh',
	'StickyRailModeInside'		=> 'Taobh istigh',

	'StickyRailWidth'			=> 'Leagan na bpáirceanna:',
	'StickyRailWidthInfo'		=> 'Leagan gach páirceanna taobh i bpixelanna (don vic iomlán; ní féidir é a athrú in aghaidh an úsáideora).',

	'StickyToc'					=> 'Clár ábhair:',
	'StickyTocInfo'				=> 'Réamhshocrú don chlár ábhair buan ar an dtaobh láidir.',
	'StickyTocEnable'			=> 'Cumas go réamhshocraithe',
	'StickyTocComments'			=> 'Cuir teidealacha na gca Comments isteach',
	'StickyTocNeighbours'		=> 'Iontruithe le feiceáil:',
	'StickyTocNeighboursTip'	=> '(0 = taispeáin gach rud)',
	'StickyTocMin'				=> 'Líon teidealacha íosta roimh thaispeáint:',

	'StickyTree'				=> 'Crann na bpáirí:',
	'StickyTreeInfo'			=> 'Réamhshocrú don chrann na bpáirí buan ar an gclí.',
	'StickyTreeEnable'			=> 'Cumas go réamhshocraithe',
	'StickyTreeParent'			=> 'Taispeáin an páire máthair',
	'StickyTreeSiblings'		=> 'Taispeáin na páirí deartháir',
	'StickyTreeChildren'		=> 'Taispeáin na páirí fí',
	'StickyTreeAncestors'		=> 'Taispeáin cosán na bpáirí sinsearch',
	'StickyTreeDepth'			=> 'Doimhneacht na bpáirí fí:',


	// System settings
	'SystemSettingsInfo'		=> 'Grúpa paraiméadair atá freagarthach as fine-tunú an láithreáin. Ná athraigh iad mura bhfuil tú cinnte faoin gníomhartha aige.',
	'SystemSettingsUpdated'		=> 'Cuireadh socruithe an chórais cothrom le dáta',

	'DebugModeSection'			=> 'Mód Dearthóireachta',
	'DebugMode'					=> 'Mód dearthóireachta:',
	'DebugModeInfo'				=> 'Sonraí teileaméadracha a bhaint agus a chur amach faoin am ama rithmhéideartha an fheidhmchláir. Rabhadh: Éilíonn mód mionsonraithe iomlán riachtanais níos mó ar an gcuimhne áirithe, go háirithe le hoibríochtaí acainne go haibh, ar nós cothromú agus athchóiriú an bhunachar sonraí.',
	'DebugModes'	=> [
		'0'		=> 'tá an dearthóireacht múchta',
		'1'		=> 'am rithmhéideartha iomlán amháin',
		'2'		=> 'am iomlán',
		'3'		=> 'mionsonraithe iomlán (DBMS, taisc, etc.)',
	],
	'DebugSqlThreshold'			=> 'Tairseach ar fheidhmíocht RDBMS:',
	'DebugSqlThresholdInfo'		=> 'I mód dearthóireachta mionsonraithe, tuairiscigh na ceisteara amháin a thógann níos mó ná an líon soicind atá sonraithe.',
	'DebugAdminOnly'			=> 'Diagnóstaic dúnta:',
	'DebugAdminOnlyInfo'		=> 'Taispeáin sonraí dearthóireachta an chláir (agus an DBMS) don riarthóir amháin.',

	'CachingSection'			=> 'Roghnuithe Taisce',
	'Cache'						=> 'Taisceáil leathanacha a thaispeántar:',
	'CacheInfo'					=> 'Sábháil leathanacha a thaispeántar sa taisce áitiúil chun an tosú iar gach a bhfuil tapa níos tapa. Bailíocht d\'úsáideoirí neamhchláraithe amháin.',
	'CacheTtl'					=> 'Am beatha don leathanach taiscithe:',
	'CacheTtlInfo'				=> 'Taisceáil leathanacha ar feadh uair áirithe ar a laghad.',
	'CacheSql'					=> 'Taisceáil ceisteara DBMS:',
	'CacheSqlInfo'				=> 'Coinnigh taisce áitiúil de thorthaí roinnt ceisteara SQL a bhaineann le hacainní.',
	'CacheSqlTtl'				=> 'Am beatha do cheisteara SQL taiscithe:',
	'CacheSqlTtlInfo'			=> 'Taisceáil torthaí ceisteara SQL ar feadh uair áirithe ar a laghad. Ní mór luachanna os 1200 a bheith inmholta.',

	'LogSection'				=> 'Socruithe Logchórais',
	'LogLevelUsage'				=> 'Úsáid a bhaint as an logchóras:',
	'LogLevelUsageInfo'			=> 'An t-áiríteacht íosta de na himeachtaí a thuairiscítear sa logchóras.',
	'LogThresholds'	=> [
		'0'		=> 'ná coinnigh dialann',
		'1'		=> 'an leibhéal criticiúil amháin',
		'2'		=> 'ón leibhéal is airde',
		'3'		=> 'ón leibhéal ard',
		'4'		=> 'ar an meán',
		'5'		=> 'ón leibhéal íseal',
		'6'		=> 'ón leibhéal íosta',
		'7'		=> 'taifead gach rud',
	],
	'LogDefaultShow'			=> 'Mód taispeána an logchórais:',
	'LogDefaultShowInfo'		=> 'Na himeachtaí leis an áiríteacht íosta a thaispeántar sa logchóras de réir réamhshocraithe.',
	'LogModes'	=> [
		'1'		=> 'an leibhéal criticiúil amháin',
		'2'		=> 'ón leibhéal is airde',
		'3'		=> 'ón leibhéal ard',
		'4'		=> 'óna meán',
		'5'		=> 'ón leibhéal íseal',
		'6'		=> 'ón leibhéal íosta',
		'7'		=> 'taispeáin gach rud',
	],
	'LogPurgeTime'				=> 'Am stórála an logchórais:',
	'LogPurgeTimeInfo'			=> 'Bain logleitreann imeachtaí tar éis an líon lá atá sonraithe.',

	'PrivacySection'			=> 'Príobháideacht',
	'AnonymizeIp'				=> 'Anonymigh seoladh IP na n-úsáideoirí:',
	'AnonymizeIpInfo'			=> 'Anonymigh seoladh IP nuair is féidir (i.e. leathanach, leagan nó tagairtí).',

	'ReverseProxySection'		=> 'Seachthóir Fillte',
	'ReverseProxy'				=> 'Úsáid seachthóir fillte:',
	'ReverseProxyInfo'			=> 'Cumraigh an socraithe seo chun an seoladh IP ceart an chliant iomlán a shocrú trí fhaisnéis atá stóráilte i gceanntóirí X-Forwarded-For a scrúdú. Is mechan standardised é ceanntóirí X-Forwarded-For chun córais chliaint a aithint a cheanglaíonn trí sheachthóir fillte, ar nós Squid nó Pound. Baintear seachthóirí fillte go minic chun feidhmíocht láithreán a mhéad atá faoi mhóin trácht a fheabhrú, agus is féidir leo freisin sochaí eile a chur ar fáil: cachtáil, slándáil nó encryption. Má oibríonn suiteáil WackoWiki seo taobh thiar de sheachthóir fillte, ba chóir an socraithe seo a chumraíocht chun go gcaptálfar an t-eolas ceart faoin seoladh IP i gcórais bainistiú seisiún, logchórais, staitisticí agus bainistiú rochtana WackoWiki; má bhfuil tú ansin neamhchinnte faoin socraithe seo, má níl seachthóir fillte agat, nó má oibríonn WackoWiki i thimpeallacht óstála comhroinnte, ba chóir an socraithe seo a fhágal díchumraithe.',
	'ReverseProxyHeader'		=> 'Ceanntóir an seachthóra fillte:',
	'ReverseProxyHeaderInfo'	=> 'Socraigh an luach seo má sheolann do fhreastalaí seachthóra an IP chliaint i gceanntóir
									 éigean seachas X-Forwarded-For. Is liosta cam分隔tha de sheoladhanna
									 IP é an ceanntóir "X-Forwarded-For"; ní úsáidfear ach an ceann deireanach (an
									 ceann is tusa) amháin.',
	'ReverseProxyAddresses'		=> 'glacann reverse_proxy raon seoladhanna IP:',
	'ReverseProxyAddressesInfo'	=> 'Is é gach píosa den raon seo seoladh IP ar bith de do sheachthóirí
									 fillte. Má úsáideann tú an raon seo, ní threofaí WackoWiki an
									 t-eolas stóráilte i gceanntóirí X-Forwarded-For ach amhái má tá
									 an seoladh IP iomlán ar cheann de na seanaithe seo, is é sin, go
									 dtiocfaidh an iarratas isteach chuig an bhfreastalaí greáin ó cheann
									 de do sheachthóirí fillte. Mura bhfuil, d\'fhéadfadh an cliant
									 nasc dhíreach a dhéanamh le do bhfreastalaí greáin trí cheanntóirí
									 X-Forwarded-For a spoofáil.',

	'SessionSection'				=> 'Bainistiú Seisiún',
	'SessionStorage'				=> 'Stóráil seisiúin:',
	'SessionStorageInfo'			=> 'Socraíonn an rogha seo áit a stóráltear sonraí an seisiún. De réir réamhshocraithe, roghnaítear stóráil seisiún i gcomhad nó i mbunachar sonraí.',
	'SessionModes'	=> [
		'1'		=> 'Comhad',
		'2'		=> 'Bunachar sonraí',
	],
	'SessionNotice'					=> 'Fógra deireadh an seisiún:',
	'SessionNoticeInfo'				=> 'Leaghaíonn sé an chúis go bhfuil an seisiún á chríochnú.',
	'LoginNotice'					=> 'Fógra logála isteach:',
	'LoginNoticeInfo'				=> 'Taispeánann sé fógra logála isteach.',

	'RewriteMode'					=> 'Úsáid <code>mod_rewrite</code>:',
	'RewriteModeInfo'				=> 'Má thacaíonn do bhfreastalaí greáin an ghné seo, cumraigh é chun URLanna na leathanach a "dhéanamh níos álaíne".<br>
										<span class="cite">Is féidir go dtiocfaidh an luach a bheidh á chur ina áit ag an aicme Socruithe ag am rith, gan páirt baint leis an rud é seo a bheith múchta, má tá HTTP_MOD_REWRITE ann.',

	// Permissions settings
	'PermissionsSettingsInfo'		=> 'Paraiméadair atá freagarthach as rialú rochtana agus ceadanna.',
	'PermissionsSettingsUpdated'	=> 'Cuireadh socruithe ceadanna cothrom le dáta',

	'PermissionsSection'		=> 'Ceadanna agus Pribhléidí',
	'ReadRights'				=> 'Ceadanna léamh de réir réamhshocraithe:',
	'ReadRightsInfo'			=> 'Réamhshocrú sannta do na leathanacháin fréamhacha cruthaithe, chomh maith le leathanacháin a bhfuil ACLanna an máthair áitithe nach féidir a shonrú.',
	'WriteRights'				=> 'Ceadanna scríofa de réir réamhshocraithe:',
	'WriteRightsInfo'			=> 'Réamhshocrú sannta do na leathanacháin fréamhacha cruthaithe, chomh maith le leathanacháin a bhfuil ACLanna an máthair áitithe nach féidir a shonrú.',
	'CommentRights'				=> 'Ceadanna tráchtanna de réir réamhshocraithe:',
	'CommentRightsInfo'			=> 'Réamhshocrú sannta do na leathanacháin fréamhacha cruthaithe, chomh maith le leathanacháin a bhfuil ACLanna an máthair áitithe nach féidir a shonrú.',
	'CreateRights'				=> 'Ceadanna cruthaithe foilscribhinn de réir réamhshocraithe:',
	'CreateRightsInfo'			=> 'Réamhshocrú sannta do na foilscribhinn cruthaithe.',
	'UploadRights'				=> 'Ceadanna uaslódála de réir réamhshocraithe:',
	'UploadRightsInfo'			=> 'Ceadanna uaslódála réamhshocraithe.',
	'RenameRights'				=> 'Ceadán comhroinnte athainmniú:',
	'RenameRightsInfo'			=> 'An liosta ceadanna chun leathanacháin a athainmniú (a aistriú) saorúil.',

	'LockAcl'					=> 'Cúrsáil gach ACL chuig léamh amháin:',
	'LockAclInfo'				=> '<span class="cite">Forfheidhonn sé socruithe ACL na leathanach go léamh amháin.</span><br>Is féidir leat é seo a úsáid má tá tosaí an tionscadála críochnaithe, má tá sé i dtaobh amach na scríobh a dhúnadh ar feadh tréimhse ama ar chúis slándála, nó mar fhreagairt éigeandóthúil do dhúshlán nó do shláine.',
	'HideLocked'				=> 'Folaigh leathanacháin nach féidir rochtain a fháil orthu:',
	'HideLockedInfo'			=> 'Má níl ag an úsáideoir cead leathanach a léamh, folaigh é i liostaí leathanach éagsúla (ach bheidh an nasc atá i gclib amaon fós le feiceáil).',
	'RemoveOnlyAdmins'			=> 'Ní féidir ach le riarthóirí leathanacháin a scriosadh:',
	'RemoveOnlyAdminsInfo'		=> 'Diúltaíonn sé do gach duine seachas na riarthóirí an cumas leathanacháin a scriosadh. Cuirtear an teannas céad i gcrích ar úinéirí leathanacháin gnáth.',
	'OwnersRemoveComments'		=> 'Is féidir le húinéirí leathanacháin tráchtanna a scriosadh:',
	'OwnersRemoveCommentsInfo'	=> 'Ceadaigh do húinéirí leathanacháin tráchtanna ar a leathanacháin féin a mhodhnú.',
	'OwnersEditCategories'		=> 'Is féidir le húinéirí catagóirí leathanacháin a chur in eagar:',
	'OwnersEditCategoriesInfo'	=> 'Ceadaigh do húinéirí liosta catagóirí leathanach do láithreáin a mhodhnú (focail a chur leis, focail a scriosadh), agus iad a shannadh do leathanach.',
	'TermHumanModeration'		=> 'Éagálaíocht modhnaithe daonna:',
	'TermHumanModerationInfo'	=> 'Ní féidir le modhnóirí tráchtanna a chur in eagar ach iad a cruthaíodh roimh an líon lá seo (ní bhfuil an teorann seo i bhfeidhm don trácht deireanach san ábhar).',

	'UserCanDeleteAccount'		=> 'Ceadaigh d\'úsáideoirí a gcuuntasanna a scriosadh',

	// Security settings
	'SecuritySettingsInfo'		=> 'Paraiméadair atá freagarthach as slándáil iomlán na ardáin, srianta slándála agus fochórais slándála breise.',
	'SecuritySettingsUpdated'	=> 'Cuireadh socruithe slándála cothrom le dáta',

	'AllowRegistration'			=> 'Clárú á online:',
	'AllowRegistrationInfo'		=> 'Oscail clárú úsáideoirí. Má dhíchumraithear an rogha seo, coscfar clárú saor, áfach, ní féidir leis an riarthóir láithreáin úsáideoirí a chlárú fós.',
	'ApproveNewUser'			=> 'Ceadaigh úsáideoirí nua:',
	'ApproveNewUserInfo'		=> 'Ceadaíonn sé do riarthóirí úsáideoirí a cheadú a luaithe a chláraíonn siad. Ní bheidh ach na húsáideoirí ceadaithe in ann logáil isteach ar an láithreán.',
	'PersistentCookies'			=> 'Fianáin buan:',
	'PersistentCookiesInfo'		=> 'Ceadaigh fianáin buan.',
	'DisableWikiName'			=> 'Díchumraigh WikiName:',
	'DisableWikiNameInfo'		=> 'Díchumraíonn sé úsáid riachtanach de WikiName le haghaidh úsáideoirí. Ceadaíonn sé clárú úsáideoirí le leasanna traidisiúnta in ionad ainmneacha i bhformáid CamelCase (i.e. NameSurname).',
	'UsernameLength'			=> 'Fad an ainm úsáideora:',
	'UsernameLengthInfo'			=> 'Uasmhéid agus íosmhéid na carachtar i n-ainmneacha úsáideoirí.',

	'EmailSection'				=> 'Ríomhphost',
	'AllowEmailReuse'			=> 'Ceadaigh úsáid arís de sheoladh ríomhphoist:',
	'AllowEmailReuseInfo'		=> 'Is féidir le húsáideoirí difriúla clárú leis an seoladh ríomhphoist céanna.',
	'EmailConfirmation'			=> 'Déan deimhniú ríomhphoist riachtanach:',
	'EmailConfirmationInfo'		=> 'Éilíonn sé go gcaithfidh an úsáideoir a sheoladh ríomhphoist a dheimhníocht sula féidir leo logáil isteach.',
	'AllowedEmailDomains'		=> 'Fearannacha ríomhphoist ceo leor:',
	'AllowedEmailDomainsInfo'	=> 'Fearannacha ríomhphoist cam-separated, m.sh. <code>example.com, local.lan</code> etc. Mura shonraítear, tá gach fearann ríomhphoist ceo leor.',
	'ForbiddenEmailDomains'		=> 'Fearannacha ríomhphoist tosaigh:',
	'ForbiddenEmailDomainsInfo'	=> 'Fearannacha ríomhphoist tosaigh cam-separated, m.sh. <code>example.com, local.lan</code> etc. Níl é seo éifeachtach ach amháin má tá liosta na fearannacha ríomhphoist ceo leor folamh.',

	'CaptchaSection'			=> 'CAPTCHA',
	'EnableCaptcha'				=> 'Cumraigh captcha:',
	'EnableCaptchaInfo'			=> 'Má tá cumraithe, taispeánfar captcha sna cáseanna seo a leanas, nó má shroithitear tairseach slándála.',
	'CaptchaComment'			=> 'Trácht nua:',
	'CaptchaCommentInfo'		=> 'Mar chosaint ar spám, caithfidh úsáideoirí neamhchláraithe captcha a chríochnú sula ndéanfar an trácht a chóipeáil.',
	'CaptchaPage'				=> 'Leathanach nua:',
	'CaptchaPageInfo'			=> 'Mar chosaint ar spám, caithfidh úsáideoirí neamhchláraithe captcha a chríochnú sula gcruthaítear leathanach nua.',
	'CaptchaEdit'				=> 'Leathanach á chur in eagar:',
	'CaptchaEditInfo'			=> 'Mar chosaint ar spám, caithfidh úsáideoirí neamhchláraithe captcha a chríochnú sula chuirtear leathanacháin in eagar.',
	'CaptchaRegistration'		=> 'Clárú:',
	'CaptchaRegistrationInfo'	=> 'Mar chosaint ar spám, caithfidh úsáideoirí neamhchláraithe captcha a chríochnú sula chláraíonn siad.',

	'TlsSection'				=> 'Socruithe TLS',
	'TlsConnection'				=> 'Ceangal TLS:',
	'TlsConnectionInfo'			=> 'Úsáid ceangal slánaithe le TLS. <span class="cite">Cumraigh an teastas TLS riachtanach atá réamhshuiteáilte ar an bhfreastalaí, mar sinn féidir leat rochtain a chur ar an bpainéal riaracháin a chailleadh!</span><br>Úsáidtear é chun an chomhartha "secure" a chur ar an gcomhad Fianán a shocrú freisin: sonraíonn an comhartha <code>secure</code> nach ceadaítear fianáin a sheoladh ach thar ceangail shlánaithe.',
	'TlsImplicit'				=> 'TLS riachtanach:',
	'TlsImplicitInfo'			=> 'Ceanglaíonn sé go bhfuil an cliant á athcheangal go dtí HTTPS. Má tá an rogha díchumraithe, is féidir leis an cliant an láithreán a bhrabhsáil trí chanáil HTTP oscailte.',

	'HttpSecurityHeaders'		=> 'Ceanntóirí Slándála HTTP',
	'EnableSecurityHeaders'		=> 'Cumraigh ceanntóirí slándála:',
	'EnableSecurityHeadersinfo'	=> 'Socraigh ceanntóirí slándála (brúchtadh fráma, cosaint ar chlipsticking/XSS/CSRF). <br>Féadfadh CSP fadhb a chruthú i gcásanna áirithe (m.sh. le linn forbhairt), nó nuair a úsáidtear plugins a bheidh ag brath ar acmhainní seachtaracha arna bhfuil scartha mar íomháí nó scripte. <br>Tá cosc ar Pholasaí Slándála Ábhar (CSP) ina chúis shlándála!',
	'Csp'						=> 'Polasaí slándála ábhar (CSP):',
	'CspInfo'					=> 'Tá cumraíocht CSP ag gabháil le cinneadh na bpolasaí a mhaith leat a fhorfheidhmiú, agus ansin iad a chumraíocht agus Content-Security-Policy a úsáid chun do pholasaí a bhunú.',
	'PolicyModes'	=> [
		'0'		=> 'díchumraithe',
		'1'		=> 'di表哥',
		'2'		=> 'saincheaptha',
	],
	'PermissionsPolicy'			=> 'Polasaí ceadanna:',
	'PermissionsPolicyInfo'		=> 'Cuireann an ceanntóir Permissions-Policy HTTP meichead ar fáil chun feidhmeanna cumhachtach an bhrabhsálaí a chumasú nó a chosc go soiléir.',
	'ReferrerPolicy'			=> 'Polasaí tagartha:',
	'ReferrerPolicyInfo'		=> 'Rialálann an ceanntóir Referrer-Policy HTTP cén fhaisnéis tagartha, a sheoladh sa cheanntóir Referer, ba chóir a chomhaireamh sna freagraí.',
	'ReferrerPolicyModes'	=> [
		'0'		=> '[múchta]',
		'1'		=> 'no-referrer',
		'2'		=> 'no-referrer-when-downgrade',
		'3'		=> 'same-origin',
		'4'		=> 'origin',
		'5'		=> 'strict-origin',
		'6'		=> 'origin-when-cross-origin',
		'7'		=> 'strict-origin-when-cross-origin',
		'8'		=> 'unsafe-url'
	],

	'UserPasswordSection'		=> 'Buanacht Focal FAIRE Úsáideoirí',
	'PwdMinChars'				=> 'Fad íosta an fhocail faire:',
	'PwdMinCharsInfo'			=> 'Is slánaise focail faire níos fada ná focail faire níos giorra (m.sh. 12 go 16 carachtar).<br> Moltar focail iolair a úsáid in ionad focail faire.',
	'AdminPwdMinChars'			=> 'Fad íosta focal faire an riarthóra:',
	'AdminPwdMinCharsInfo'		=> 'Is slánaise focail faire níos fada ná focail faire níos giorra (m.sh. 15 go 20 carachtar).<br> Moltar focail iolair a úsáid in ionad focail faire.',
	'PwdCharComplexity'			=> 'An chastacht riachtanach don ch focal faire:',
	'PwdCharClasses'	=> [
		'0'		=> 'níor tástáladh',
		'1'		=> 'aon litir + uimhreacha',
		'2'		=> 'litir chás uachtair agus chás íochtair + uimhreacha',
		'3'		=> 'litir chás uachtair agus chás íochtair + uimhreacha + carachtair',
	],
	'PwdUnlikeLogin'			=> 'Toblach additional:',
	'PwdUnlikes'	=> [
		'0'		=> 'níor tástáladh',
		'1'		=> 'ní ionann an focal faire agus an logáil',
		'2'		=> 'ní ionann an focal faire agus an ainm úsáideora',
	],

	'LoginSection'				=> 'Logáil isteach',
	'MaxLoginAttempts'			=> 'Uasmhéid iarrachtaí logála isteach in aghaidh an ainm úsáideora:',
	'MaxLoginAttemptsInfo'		=> 'An líon iarrachtaí logála isteach a cheadaítear do chuntas amháin sula túsraítear an tasc um chosaint ar bhogsofta spám. Cuir 0 isteach chun an tasc um chosaint ar bhogsofta spám a chosc ó thosú ar chuntais éagsúla.',
	'IpLoginLimitMax'			=> 'Uasmhéid iarrachtaí logála isteach in aghaidh seolaidh IP:',
	'IpLoginLimitMaxInfo'		=> 'An tairseach iarrachtaí logála isteach a cheadaítear ó sheoladh IP amháin sula túsraítear an tasc um chosaint ar bhogsofta spám. Cuir 0 isteach chun an tasc um chosaint ar bhogsofta spám a chosc ó thosú de réir seoladh IP.',

	'FormsSection'				=> 'Foirmí',
	'FormTokenTime'				=> 'Uasama chun foirmí a chur isteach:',
	'FormTokenTimeInfo'			=> 'An t-am atá ag an úsáideoir chun foirm a chur isteach (i soicind).<br> Tabhair faoi ara go bhféidir go dtiocfaidh foirm go neamhbhailí má thagann an seisiún go ceal, gan páirt baint leis an socraithe seo.',

	'SessionLength'				=> 'Éagálaíse fhianáin an seisiún:',
	'SessionLengthInfo'			=> 'Saoiste fia an fhianáin seisiún an úsáideora de réir réamhshocraithe (i laethanta).',
	'CommentDelay'				=> 'Cosaint ar thuartha i gcoinne tráchtanna:',
	'CommentDelayInfo'			=> 'An t-eatramh íosta idir foilsitheoiú tráchtanna nua an úsáideora (i soicind).',
	'IntercomDelay'				=> 'Cosaint ar thuartha i gcoinne comhráite pearsanta:',
	'IntercomDelayInfo'			=> 'An t-eatramh íosta idir teachtaireachtaí príobháideacha a sheoladh (i soicind).',
	'RegistrationDelay'			=> 'Tearc ama don chlárú:',
	'RegistrationDelayInfo'		=> 'An tearc ama íosta chun an fhoirm chláraíochta a líonadh chun bogsofta a aithint ó dhaoine (i soicind).',

	// Formatter settings
	'FormatterSettingsInfo'		=> 'Grúpa paraiméadair atá freagarthach as fine-tunú an láithreáin. Ná athraigh iad mura bhfuil tú cinnte faoin gníomhartha aige.',
	'FormatterSettingsUpdated'	=> 'Cuireadh socruithe formáidaithe cothrom le dáta',

	'TextHandlerSection'		=> 'Láithreoir téacs:',
	'Typografica'				=> 'Ceannóir clóir:',
	'TypograficaInfo'			=> 'Má dhíchumraithear an rogha seo, luathóidh sé próiseasanna tráchtanna a chur leis agus leathanacháin a shábháil.',
	'Paragrafica'				=> 'Marcálacha Paragrafica:',
	'ParagraficaInfo'			=> 'Cosúil leis an rogha roimhe seo, ach mar thoradh air titfear amach ar an ngabháil uathoibríoch neamhfheidhmiúil de chlár ábhair (<code>{{toc}}</code>).',
	'AllowRawhtml'				=> 'Tacaíocht HTML uile:',
	'AllowRawhtmlInfo'			=> 'Is féidir leis an rogha seo a bheith contúilte do láithreán oscailte.',
	'SafeHtml'					=> 'Scagaireacht HTML:',
	'SafeHtmlInfo'				=> 'Cuireann sé cosc ar shábháil rudaí HTML contúilte. Tá múchadh an scagaire ar láithreán oscailte le tacaíocht HTML <span class="underline">an-mhí-shásta</span>!',

	'WackoFormatterSection'		=> 'Formáidí Téacs na Vicí (Wacko Formatter)',
	'X11colors'					=> 'Úsáid dathanna X11:',
	'X11colorsInfo'				=> 'Leathraíonn sé na dathanna ar fáil le haghaidh <code>??(dath) cúlra??</code> agus <code>!!(dath) téacs!!</code>Cuireann sé an rogha seo díchumraithe, luathóidh sé próiseasanna tráchtanna a chur leis agus leathanacháin a shábháil.',
	'WikiLinks'					=> 'Díchumraigh wikilinks:',
	'WikiLinksInfo'				=> 'Díchumraíonn sé nascadh do <code>CamelCaseWords</code>: Ní bheidh na focail CamelCase agat nasctha go díreach chuig leathanach nua a thuilleadh. Tá sé seo úsáideach nuair a oibríonn tú thar spásanna ainm difriúla/clástair. De réir réamhshocraithe tá sé múchta.',
	'BracketsLinks'				=> 'Díchumraigh nascanna i bhfrámaí:',
	'BracketsLinksInfo'			=> 'Díchumraíonn sé an chomhré <code>[[nasc]]</code> agus <code>((nasc))</code>.',
	'Formatters'				=> 'Díchumraigh formáidithe:',
	'FormattersInfo'			=> 'Díchumraíonn sé an chomhré <code>%%cód%%</code>, a úsáidtear le haghaidh dathuithe.',
	'LegacyInlineCode'			=> 'Parsáil an chóid insreafa',
	'LegacyInlineCodeInfo'		=> 'Parsáil marcáil vicí taobh istigh de <code>##cód##</code> (<span class="cite">as feidhm, braithear é</span>)',

	'DateFormatsSection'		=> 'Formáidí Dáta',
	'DateFormat'				=> 'An formáid an dáta:',
	'DateFormatInfo'			=> '(lá, mí, bliain)',
	'TimeFormat'				=> 'An formáid ama:',
	'TimeFormatInfo'			=> '(uair, nóiméad)',
	'TimeFormatSeconds'			=> 'An formáid ama chruinn:',
	'TimeFormatSecondsInfo'		=> '(uair, nóiméad, soicind)',
	'NameDateMacro'				=> 'An formáid an mhacra <code>::@::</code>:',
	'NameDateMacroInfo'			=> '(ainm, am), m.sh. <code>UserName (17.11.2016 16:48)</code>',
	'Timezone'					=> 'Crios ama:',
	'TimezoneInfo'				=> 'An Crios ama a úsáidtear chun amanna a thaispeáint d\'úsáideoirí nach bhfuil logáilte isteach (cuairteoirí). Is féidir le húsáideoirí logáilte isteach a chrios ama a athrú ina socruithe úsáideora.',
	'AmericanDate'				=> 'Dáta Meiriceánach:',
	'AmericanDateInfo'			=> 'Úsáideann sé formáid dáta Meiriceánach mar réamhshocrú don Bhéarla.',

	'Canonical'					=> 'Úsáid URLanna iomlán-chánóin:',
	'CanonicalInfo'				=> 'Cruthaítear gach nasc mar URL absalúta i bhfoirm %1. Ba chóir URLanna i gcomparáid le fréamh an fhreastalaí i bhfoirm %2 a bheith tosaíochta.',
	'LinkTarget'				=> 'Cá a osclaíonn na nascanna seachtaracha:',
	'LinkTargetInfo'			=> 'Osclaíonn gach nasc seachtarach i fuinneog nua bhrabhsálaí. Cuirtear <code>target="_blank"</code> le comhré an nasc.',
	'Noreferrer'				=> 'noreferrer:',
	'NoreferrerInfo'			=> 'Éilíonn sé go bhfuil an brabhsálaí nach ceadfaidh sé ceanntóir referer HTTP a sheoladh má leanann an úsáideoir an hipearnasc. Cuirtear <code>rel="noreferrer"</code> le comhré an nasc.',
	'Nofollow'					=> 'nofollow:',
	'NofollowInfo'				=> 'Tá sé in amhairl do inneacsaitheoirí cuardaigh nach bhfuil na hipearnaisc le difáibhíonn rangú an leathanaigh sprioc san inneacs an innéacsaitheora cuardaigh. Cuirtear <code>rel="nofollow"</code> le comhré an nasc.',
	'UrlsUnderscores'			=> 'Déan teangacha (URLanna) le fóideanna:',
	'UrlsUnderscoresInfo'		=> 'Mar shampla, athraíonn %1 go %2 leis an rogha seo.',
	'ShowSpaces'				=> 'Taispeáin spásanna in WikiNames:',
	'ShowSpacesInfo'			=> 'Taispeáin spásanna in WikiNames, m.sh. <code>MyName</code> á thaispeáint mar <code>My Name</code> leis an rogha seo.',
	'NumerateLinks'				=> 'Uimreigh na nascanna i mód priontála:',
	'NumerateLinksInfo'			=> 'Uimreíonn sé agus liostaíonn sé gach nasc ag bun an mhód priontála leis an rogha seo.',
	'YouareHereText'			=> 'Díchumraigh agus taispeáin nascanna féin-athshIOCartha:',
	'YouareHereTextInfo'		=> 'Taispeáin nascanna chuig an leathanach céanna, ag baint úsáide as <code>&lt;b&gt;####&lt;/b&gt;</code>.* Cailltear formáidiú an nasc ar gach nasc féin, ach taispeántar iad mar théacs cló trom.',

	// Pages settings
	'PagesSettingsInfo'			=> 'Is féidir leat na leathanacháin buna córasacha a úsáidtear taobh istigh de na Vicí a shocrú nó a athrú anseo. Dearbhaigh nach deifireann tú na leathanacháin corrsponding a chruthú nó a athrú sa Vicí de réir do shocruithe anseo.',
	'PagesSettingsUpdated'		=> 'Cuireadh socruithe na leathanach buna cothrom le dáta',

	'ListCount'					=> 'Líon na mírta in aghaidh an liosta:',
	'ListCountInfo'				=> 'Líon na mírta a thaispeántar ar gach liosta do chuairteoirí, nó mar luach réamhshocraithe d\'úsáideoirí nua.',

	'ForumSection'				=> 'Roghanna an Fóraim',
	'ForumCluster'				=> 'Clástar an fóraim:',
	'ForumClusterInfo'			=> 'Clástar fréamhach don rann fóraim (gníomh %1).',
	'ForumTopics'				=> 'Líon na n-ábhar in aghaidh an leathanaigh:',
	'ForumTopicsInfo'			=> 'Líon na n-ábhar a thaispeántar ar gach leathanach den liosta i rannanna an fóraim (gníomh %1).',
	'CommentsCount'				=> 'Líon na dtráchtanna in aghaidh an leathanaigh:',
	'CommentsCountInfo'			=> 'Líon na dtráchtanna a thaispeántar ar liosta tráchtanna gach leathanaigh. Cuirtear i gcrích é seo ar gach trácht ar an láithreán, ní hamháin na tráchtanna a poisteadh sa fhóram.',

	'NewsSection'				=> 'An Rann Nuachta',
	'NewsCluster'				=> 'Clástar na nuachta:',
	'NewsClusterInfo'			=> 'Clástar fréamhach don rann nuachta (gníomh %1).',
	'NewsStructure'				=> 'Struchtúr an chlástair nuachta:',
	'NewsStructureInfo'			=> 'Stórálann sé na hailtí go roghnach i gfoilshlástair de réir bliana/míla nó seachtaine (m.sh. <code>[clástar]/[bliain]/[mí]</code>).',

	'LicenseSection'			=> 'Ceadúnas',
	'DefaultLicense'			=> 'Ceadúnas réamhshocraithe:',
	'DefaultLicenseInfo'		=> 'Faoin gcéadúnas is féidir do thinéal a scaoileadh.',
	'EnableLicense'				=> 'Cumraigh ceadúnas:',
	'EnableLicenseInfo'			=> 'Cumraigh chun faisnéis cheadúnais a thaispeáint.',
	'LicensePerPage'			=> 'Ceadúnas in aghaidh an leathanaigh:',
	'LicensePerPageInfo'		=> 'Ceadaigh ceadúnas in aghaidh an leathanaigh, is féidir leis an úinéir leathanach a roghnú trí thréithe an leathanaigh.',

	'ServicePagesSection'		=> 'Leathanacháin Seirbhíse',
	'RootPage'					=> 'Leathanach baile:',
	'RootPageInfo'				=> 'Clib do phríomhleathanach, a osclaítear go huathoibríoch nuair a thagann úsáideoir isteach ar do láithreán.',

	'PrivacyPage'				=> 'Polasaí príobháideachta:',
	'PrivacyPageInfo'			=> 'An leathanach ina bhfuil Polasaí Príobháideachta an láithreáin.',

	'TermsPage'					=> 'Polasaí agus rialacha:',
	'TermsPageInfo'				=> 'An leathanach ina bhfuil rialacha an láithreáin.',

	'SearchPage'				=> 'Cuardaigh:',
	'SearchPageInfo'			=> 'Leathanach leis an bhfoirm cuardaigh (gníomh %1).',
	'RegistrationPage'			=> 'Clárú:',
	'RegistrationPageInfo'		=> 'Leathanach chlárú úsáideoir nua (gníomh %1).',
	'LoginPage'					=> 'Logáil isteach an úsáideora:',
	'LoginPageInfo'				=> 'Leathanach logála isteach ar an láithreán (gníomh %1).',
	'SettingsPage'				=> 'Socruithe an úsáideora:',
	'SettingsPageInfo'			=> 'Leathanach chun próifíl an úsáideora a shainriail (gníomh %1).',
	'PasswordPage'				=> 'Athraigh an Focal Faire:',
	'PasswordPageInfo'			=> 'Leathanach le foirm chun focal faire an úsáideora a athrú / a lorg (gníomh %1).',
	'UsersPage'					=> 'Liosta úsáideoirí:',
	'UsersPageInfo'				=> 'Leathanach le liosta na n-úsáideoirí cláraithe (gníomh %1).',
	'CategoryPage'				=> 'Catagóir:',
	'CategoryPageInfo'			=> 'Leathanach le liosta na leathanach catagóirithe (gníomh %1).',
	'GroupsPage'				=> 'Grúpanna:',
	'GroupsPageInfo'			=> 'Leathanach le liosta na ngrúpa gníomhach (gníomh %1).',
	'WhatsNewPage'				=> 'Cad atá nua:',
	'WhatsNewPageInfo'			=> 'Leathanach le liosta gach leathanach nua, scriosta nó athraithe, ceangail nua agus tráchtanna. (gníomh %1).',
	'ChangesPage'				=> 'Athruithe déanacha:',
	'ChangesPageInfo'			=> 'Leathanach le liosta na leathanach a modhnadh is déanaí (gníomh %1).',
	'CommentsPage'				=> 'Tráchtanna déanacha:',
	'CommentsPageInfo'			=> 'Leathanach le liosta na dtráchtanna déanacha ar an leathanach (gníomh %1).',
	'RemovalsPage'				=> 'Leathanacháin scriosta:',
	'RemovalsPageInfo'			=> 'Leathanach le liosta na leathanach scriosta le déanaí (gníomh %1).',
	'WantedPage'				=> 'Leathanacháin uafa:',
	'WantedPageInfo'			=> 'Leathanach le liosta na leathanach atá ar iomarc agus a thagann tagairt orthu (gníomh %1).',
	'OrphanedPage'				=> 'Leathanacháin dithréimíoch:',
	'OrphanedPageInfo'			=> 'Leathanach le liosta na leathanach atá ann agus nach bhfuil nasc acu le haon leathanach eile (gníomh %1).',
	'SandboxPage'				=> 'Grianbhos:',
	'SandboxPageInfo'			=> 'Leathanach inar féidir le húsáideoirí a chleachtadh ar a scileanna marcála vicí.',
	'HelpPage'					=> 'Cabhrú:',
	'HelpPageInfo'				=> 'An rann cumarsáide le haghaidh oibriú le huirliseí an láithreáin.',
	'IndexPage'					=> 'Innéacs:',
	'IndexPageInfo'				=> 'Leathanach le liosta gach leathanach (gníomh %1).',
	'RandomPage'				=> 'Randam:',
	'RandomPageInfo'			=> 'Luchtaíonn sé leathanach random (gníomh %1).',


	// Notification settings
	'NotificationSettingsInfo'	=> 'Paraiméadair fógraí an ardáin.',
	'NotificationSettingsUpdated'	=> 'Cuireadh socruithe fógraí cothrom le dáta',

	'EmailNotification'			=> 'Fógra ríomhphoist:',
	'EmailNotificationInfo'		=> 'Ceadaigh fógraí ríomhphoist. Socraigh Cumraithe chun fógraí ríomhphoist a chumraíocht, Díchumraithe chun iad a dhíchumraíocht. Tabhair faoi ara nach bhfuil éifeacht ag dhíchumraíocht fógraí ríomhphoist ar ríomhphoist a ghintear mar chuid de phróiseas cláraithe an úsáideora.',
	'Autosubscribe'				=> 'Síntiús uathoibríoch:',
	'AutosubscribeInfo'			=> 'Cuir an úinéir leathanach ar an eolas go huathoibríoch faoi athruithe.',

	'NotificationSection'		=> 'Socruithe Réamhshocraithe Fógraí Úsáideoirí',
	'NotifyPageEdit'			=> 'Cuir fógra ar an leathanach a athraithe:',
	'NotifyPageEditInfo'		=> 'Ar feitheamh - Seol fógra ríomhphoist amháin don chéad athrú go dtí go dtíonn an úsáideoir cuairt ar an leathanach arís.',
	'NotifyMinorEdit'			=> 'Cuir fógra ar iontaití beaga:',
	'NotifyMinorEditInfo'		=> 'Seolann sé fógraí freisin le haghaidh iontaití beaga.',
	'NotifyNewComment'			=> 'Cuir fógra ar thrácht nua:',
	'NotifyNewCommentInfo'		=> 'Ar feitheamh - Seol fógra ríomhphoist amháin don chéad trácht go dtí go dtíonn an úsáideoir cuairt ar an leathanach arís.',

	'NotifyUserAccount'			=> 'Cuir fógra ar chuntas úsáideora nua:',
	'NotifyUserAccountInfo'		=> 'Cuirfear an Riarthóir ar an eolas nuair a chruthófar úsáideoir nua trí an fhoirm chláraíochta.',
	'NotifyUpload'				=> 'Cuir fógra ar uaslódáil comhaid:',
	'NotifyUploadInfo'			=> 'Cuirfear na Modhnóirí ar an eolas nuair a uaslódáiltear comhad.',

	'PersonalMessagesSection'	=> 'Teachtaireachtaí Pearsanta',
	'AllowIntercomDefault'		=> 'Ceadaigh intercom:',
	'AllowIntercomDefaultInfo'	=> 'Cumraíonn an rogha seo d\'úsáideoirí eile teachtaireachtaí pearsanta a sheoladh chuig seoladh ríomhphoist an fhaighteora gan an seoladh a nochtadh.',
	'AllowMassemailDefault'		=> 'Ceadaigh ríomhphost massach:',
	'AllowMassemailDefaultInfo'	=> 'Níor cheart teachtaireachtaí a sheoladh ach chuig na húsáideoirí a thoil le riarthóirí ríomhphost a sheoladh dóibh faisnéis.',

	// Resync settings
	'Synchronize'				=> 'Sioncronú',
	'UserStatsSynched'			=> 'Sioncronaíodh staitisticí na n-úsáideoirí.',
	'PageStatsSynched'			=> 'Sioncronaíodh staitisticí na leathanach.',
	'FeedsUpdated'				=> 'Cuireadh bráistí RSS cothrom le dáta.',
	'SiteMapCreated'			=> 'Cruthaíodh an leagan nua den mapa suíomh go rathúil.',
	'ParseNextBatch'			=> 'Parsáil an chéad baisc eile de leathanacháin:',
	'WikiLinksRestored'			=> 'Athchóiríodh na wikilinks.',

	'LogUserStatsSynched'		=> 'Sioncronaíodh staitisticí na n-úsáideoirí',
	'LogPageStatsSynched'		=> 'Sioncronaíodh staitisticí na leathanach',
	'LogFeedsUpdated'			=> 'Sioncronaíodh bráistí RSS',
	'LogPageBodySynched'		=> 'Pharsáil corp an leathanaigh agus na nascanna arís',

	'UserStats'					=> 'Staitisticí na n-úsáideoirí',
	'UserStatsInfo'				=> 'Is féidir go mbeidh staitisticí na n-úsáideoirí (líon na dtráchtanna, na leathanach atá acu, na leagananna agus na gcomhaid) difriúil i roinnt cumasanna ó na sonraí fíartha. <br>Cuireann an oibr seo ar fáil na staitisticí a nuashonrú chun comhré le na sonraí fíartha atá sa bhunachar sonraí.',
	'PageStats'					=> 'Staitisticí na leathanach',
	'PageStatsInfo'				=> 'Is féidir go mbeidh staitisticí na leathanach (líon na dtráchtanna, na gcomhad agus na leagananna) difriúil i roinnt cumasanna ó na sonraí fíartha. <br>Cuireann an oibr seo ar fáil na staitisticí a nuashonrú chun comhré le na sonraí fíartha atá sa bhunachar sonraí.',

	'AttachmentsInfo'			=> 'Nuashonraigh an hais comhaid le haghaidh gach ceangail sa bhunachar sonraí.',
	'AttachmentsSynched'		=> 'Athhasháileadh gach ceangal comhaid',
	'LogAttachmentsSynched'		=> 'Athhasháileadh gach ceangal comhaid',

	'Feeds'						=> 'Bráistí',
	'FeedsInfo'					=> 'I gcás go mbraithear leathanacháin go díreach sa bhunachar sonraí, is dócha nach léiriú inneachar na bráistí RSS na athruithe a rinneadh. <br>Cuireann an fheidhm seo na chainéil RSS le stáit an reatha bhunachar sonraí.',
	'XmlSiteMap'				=> 'Mapa Suíomh XML',
	'XmlSiteMapInfo'			=> 'Cuireann an fheidhm seo an Mapa Suíomh XML le stáit an reatha bhunachar sonraí.',
	'XmlSiteMapPeriod'			=> 'Tréimhse %1 lá. Scríobhlastaithe %2.',
	'XmlSiteMapView'			=> 'Taispeáin an Mapa Suíomh i bhfuinneog nua.',

	'ReparseBody'				=> 'Athparsáil gach leathanach',
	'ReparseBodyInfo'			=> 'Cuireann sé <code>body_r</code> sa tábla leathanach folamh, chun go dtíonn gach leathanach a thaispeáint arís ar an gcéad uair eile a fheiceann é. Is féidir leat é seo a úsáid má mhodhnigh tú an formáidí nó má chuir tú domhan do vicí ina n-athrú.',
	'PreparsedBodyPurged'		=> 'Cuireadh an réimse <code>body_r</code> sa tábla leathanach folamh.',

	'WikiLinksResync'			=> 'Wikilinks',
	'WikiLinksResyncInfo'		=> 'Cuireann sé aththaispeáint ar gach nasc idirláir agus athchóiríonn sé inneachar na dtáblaí <code>page_link</code> agus <code>file_link</code> i gcás damáiste nó athairithe (is féidir leat seo a bheith in am cúl fada).',
	'RecompilePage'				=> 'Athtiomsú gach leathanach (an-ardchostasach)',
	'ResyncOptions'				=> 'Roghanna breise',
	'RecompilePageLimit'		=> 'Líon na leathanach a pharsáil ag aon am amháin.',

	// Email settings
	'EmaiSettingsInfo'			=> 'Úsáidtear an eolas seo nuair a sheolann an t-inneall ríomhphoist chuig do chuid úsáideoirí. Dearbhaigh go bhfuil an seoladh ríomhphoist a shonraíonn tú bailí, mar is dócha go seolfar gach teachtaireacht a bhuail nó nach bhfuil sé inroichte chuig an seoladh sin. Mura sholáthraíonn do sholáthraí óstála seirbhís ríomhphoist dhúchasach (bunaithe ar PHP), is féidir leat teachtaireachtaí a sheoladh go díreach trí SMTP. Éilíonn sé seo seoladh an freastalaí iomchuí (fiaigh ó do sholáthraí óstála má gá). Má éilíonn an freastalaí fíordheimhniú (agus ní faoi nach é), cuir isteach an t-ainm úsáideora, an focal faire agus an modh fíordheimhnithe cuí.',
	'EmailSettingsUpdated'		=> 'Cuireadh Socruithe Ríomhphoist cothrom le dáta',

	'EmailFunctionName'			=> 'Ainm an fheidhme ríomhphoist:',
	'EmailFunctionNameInfo'		=> 'An fheidhm ríomhphoist a úsáidtear chun ríomhphoist a sheoladh trí PHP.',
	'UseSmtpInfo'				=> 'Roghnaigh <code>SMTP</code> má theastaíonn leat, nó má fhiú sé, ríomhphoist a sheoladh trí sheachthóir ainmnaithe in ionad na feidhm poist áitiúil.',

	'EnableEmail'				=> 'Cumraigh ríomhphoist:',
	'EnableEmailInfo'			=> 'Cumraigh seoladh ríomhphoist.',

	'EmailIdentitySettings'		=> 'Aitheantas Ríomhphoist an tsuímh',
	'FromEmailName'				=> 'Ainm an seoltóra:',
	'FromEmailNameInfo'			=> 'An ainm seoltóra a úsáidtear sa cheanntóir <code>From:</code> do gach fógra ríomhphoist a sheolfar ón láithreán.',
	'EmailSubjectPrefix'		=> 'Réimte ama an ábhair:',
	'EmailSubjectPrefixInfo'	=> 'Réimte ama ábhair malartach, m.sh. <code>[Réimte] Ábhar</code>. Mura shainteofar, is é an réimte réamhshocraithe Ainm an láithreáin: %1.',

	'NoReplyEmail'				=> 'Seoladh neamhfhreagartha:',
	'NoReplyEmailInfo'			=> 'Taispeánfar an seoladh seo, m.sh. <code>noreply@example.com</code>, i réimse seolta <code>From:</code> de gach fógra ríomhphoist a sheolfar ón láithreán.',
	'AdminEmail'				=> 'Ríomhphost úinéir an láithreáin:',
	'AdminEmailInfo'			=> 'Úsáidtear an seoladh seo chun críochnuithe riaracháin, ar nós fógra úsáideoir nua.',
	'AbuseEmail'				=> 'Seirbhís ríomhphoist do mí-úsáid:',
	'AbuseEmailInfo'			=> 'Seoladh iarratas ar ábhair cúrsach: clárú le ríomhphost eachtrach, etc. Is féidir gur é an rud é seo atá ar chéad le ríomhphost úinéir an láithreáin.',

	'SendTestEmail'				=> 'Seol ríomhphost tástála',
	'SendTestEmailInfo'			=> 'Seolfaidh sé seo ríomhphost tástála chuig an seoladh a shainteofar i do chuntas.',
	'TestEmailSubject'			=> 'Tá do Vicí cumraithe i gceart chun ríomhphoist a sheoladh',
	'TestEmailBody'				=> 'Má fuair tú an ríomhphost seo, tá do Vicí cumraithe i gceart chun ríomhphoist a sheoladh.',
	'TestEmailMessage'			=> 'Seoladh an ríomhphost tástála.<br>Mura dtiocfaidh sé ort, seiceáil do shocruithe cumraíochta ríomhphoist, le do thoil.',

	'SmtpSettings'				=> 'Socruithe SMTP',
	'SmtpAutoTls'				=> 'TLS deiseach:',
	'SmtpAutoTlsInfo'			=> 'Cumraíonn sé an encryption go huathoibríoch, má fheiceann sé go bhfuil an freastalaí ag fhógairt go bhfuil TLS encryption ar fáil (tar éis duit ceangal leis an bhfreastalaí), fiú más rud é nach bhfuil tú cumraithe an mód nascaithe do <code>SMTPSecure</code>.',
	'SmtpConnectionMode'		=> 'Mód nascaithe SMTP:',
	'SmtpConnectionModeInfo'	=> 'Úsáidtear é seo amháin má theastaíonn ainm úsáideora/focal faire. Fiaigh ó do sholáthraí má bhfuil tú ansin neamhchinnte cén modh a úsáid.',
	'SmtpPassword'				=> 'Focal faire SMTP:',
	'SmtpPasswordInfo'			=> 'Níor chóir focal faire a chur isteach ach má éilíonn do fhreastalaí SMTP é.<br><em><strong>Rabhadh:</strong> Stórálfar an focal faire seo mar téacs gnáth sa bhunachar sonraí, le feiceáil ag gach duine a féidir rochtain a fháil ar do bhunachar sonraí nó a fhéachfadh ar an leathanach cumraíochta seo.</em>',
	'SmtpPort'					=> 'Port an fhreastalaí SMTP:',
	'SmtpPortInfo'				=> 'Ná athraigh é seo ach má bhfuil a fhios agat go bhfuil do fhreastalaí SMTP ar phort eile. <br>(réamhshocrú: <code>tls</code> ar phort 587 (nó 25) agus <code>ssl</code> ar phort 465).',
	'SmtpServer'				=> 'Seoladh an fhreastalaí SMTP:',
	'SmtpServerInfo'			=> 'Tabhair faoi ara go gcaithfidh tú an prótacal a úsáideann do fhreastalaí a chur ina lua. Má úsáideann tú SSL, ní mór sé seo a bheith <code>ssl://mail.example.com</code>.',
	'SmtpUsername'				=> 'Ainm úsáideora SMTP:',
	'SmtpUsernameInfo'			=> 'Níor chóir ainm úsáideora a chur isteach ach má éilíonn do fhreastalaí SMTP é.',

	// Upload settings
	'UploadSettingsInfo'		=> 'Is féidir leat na socruithe príomhartha do cheangail agus na catagóirí speisialta gaolmhara a chumraíocht anseo.',
	'UploadSettingsUpdated'		=> 'Cuireadh socruithe uaslódála cothrom le dáta',

	'FileUploadsSection'		=> 'Uaslódálacha Comhad',
	'RegisteredUsers'			=> 'úsáideoirí cláraithe',
	'RightToUpload'				=> 'Ceadanna comhaid a uaslódáil:',
	'RightToUploadInfo'			=> 'Ciallaíonn <code>admins</code> nach féidir ach le húsáideoirí atá san ghrúpa admins comhaid a uaslódáil. Ciallaíonn <code>1</code> go bhfuil an uaslódáil oscailte d\'úsáideoirí cláraithe. Ciallaíonn <code>0</code> go bhfuil an uaslódáil díchumraithe.',
	'UploadMaxFilesize'			=> 'Uasmhéid comhaid:',
	'UploadMaxFilesizeInfo'		=> 'Uasmhéid gach comhaid. Má tá an luach seo ag 0, níl an uasmhéid comhaid uaslódáilte teorainnte ach ag do chumraíocht PHP.',
	'UploadQuota'				=> 'Cuota iomlán na gceangail:',
	'UploadQuotaInfo'			=> 'Uasspás ti-drive ar fáil do cheangail don chéad vicí iomlán, agus <code>0</code> a chiallaí gan teorainn. %1 úsáidte.',
	'UploadQuotaUser'			=> 'Cuota stórála in aghaidh an úsáideora:',
	'UploadQuotaUserInfo'		=> 'Teorainn ar an gcuota stórála is féidir le haon úsáideoir a uaslódáil, agus <code>0</code> a chiallaí gan teorainn.',

	'FileTypes'					=> 'Cineáil Comhad',
	'UploadOnlyImages'			=> 'Ceadaigh uaslódáil íomhá amháin:',
	'UploadOnlyImagesInfo'		=> 'Ceadaigh comhaid íomhá amháin a uaslódáil ar an leathanach.',
	'AllowedUploadExts'			=> 'Cineáil comhaid ceo leor:',
	'AllowedUploadExtsInfo'		=> 'Síneaduithe ceo leor chun comhaid a uaslódáil, cam-separated (i.e. <code>png, ogg, mp4</code>); mar sinneá, tá gach síneadh comhaid ceo leor.<br>Ba chóir duit na síneaduithe ceo leor a theoramú go dtí an t-íosta riachtanach chun feidhmchlár do láithreáin a oibriú i gceart.',
	'CheckMimetype'				=> 'Seiceáil cineál MIME:',
	'CheckMimetypeInfo'			=> 'Is féidir le roinnt brabhsálaithe a mhealladh chun cineál MIME mícheart a shamhlú do chomhaid uaslódáilte. Dearbhaíonn an rogha seo go gcúitear comhaid den sórt sin.',
	'SvgSanitizer'				=> 'Glanadóir SVG:',
	'SvgSanitizerInfo'			=> 'Cuireann sé seo glanadh ar chomhaid SVG chun cosc a chur ar laochuithe SVG/XML ó bheith uaslódáilte.',
	'TranslitFileName'			=> 'Aistriú ainmneacha comhad:',
	'TranslitFileNameInfo'		=> 'Má tá sé á bhfíodh agus nach bhfuil aon riachtanas le carachtair Unicode, moltar go mór carachtair alfaiméadúla amháin a cheadmháil i gcás ainmneacha comhad.',
	'TranslitCaseFolding'		=> 'Tiontaigh ainmneacha comhad go litirí beaga:',
	'TranslitCaseFoldingInfo'	=> 'Níl an rogha seo éifeachtach ach le haistriú gníomhach.',

	'Thumbnails'				=> 'Mionaithe',
	'CreateThumbnail'			=> 'Cruthaigh mionad:',
	'CreateThumbnailInfo'		=> 'Cruthaigh mionad i ngach cúrsa féidir.',
	'ImageQuality'				=> 'Réimshocrú Cáilíocht Íomhá:',
	'ImageQualityInfo'			=> 'Cáilíocht ag scálú mionad. Réimshocraithe a roghnaíonn luachanna ina gach编óideach a thairgeann toradh closamhlaitheach comparable.',
	'MaxImageArea'				=> 'Uasmhéid limistéar íomhá:',
	'MaxImageAreaInfo'			=> 'An uasmhéid picteil a fhéadfaidh a bheith ag íomhá foinse. Cuireann sé seo teorainn ar úsáid na cuimhne don taobh díláithte den scálaitheoir íomhá.<br>Ciallaíonn <code>-1</code> nach seiceálfar méid na íomhá sula dtógtar an scálú. Ciallaíonn <code>0</code> go gcuirfear an luach go huathoibríoch.',
	'MaxThumbWidth'				=> 'Uasleagan mionad i phixeil:',
	'MaxThumbWidthInfo'			=> 'Ní sháraíonn mionad a cruthófar an leagan atá socraithe anseo.',
	'MinThumbFilesize'			=> 'Íosmhéid comhaid mhionaid:',
	'MinThumbFilesizeInfo'		=> 'Ní chruthófar mionad d’íomháí níos lú ná an méid seo.',
	'MaxImageWidth'				=> 'Teorainn méid íomhá ar leathanacháin:',
	'MaxImageWidthInfo'			=> 'An uasleagan is féidir a bheith ag íomhá ar leathanacháin, murach sin cróitear mionad scálaithe.',

	// Deleted module
	'DeletedObjectsInfo'		=> 'Liosta na leathanach, leagananna agus comhad bainte.
									Bain na leathanacháin, leagananna nó comhaid as an bhunachar sonraí de láimh trí chliceáil ar an nasc <em>Bain</em>
									nó <em>Athchóirigh</em> sa chóras comhfhreagra. (Bí cúramach, níltear iarratas deimhnithe scriosta!)',

	// Filter module
	'FilterSettingsInfo'		=> 'Focail a bheidh á gceansú go huathoibríoch ar do Vicí.',
	'FilterSettingsUpdated'		=> 'Cuireadh socruithe scagaire spám cothrom le dáta',

	'WordCensoringSection'		=> 'Ceansú Focal',
	'SPAMFilter'				=> 'Scagaire spám:',
	'SPAMFilterInfo'			=> 'Cumraigh an Scagaire Spám',
	'WordList'					=> 'Liosta focal:',
	'WordListInfo'				=> 'Focal nó frása <code>fragment</code> a chur ar an liosta dubha (ceann amháin sa líne)',

	// Log module
	'LogFilterTip'				=> 'Scagaire na himeachtaí de réir critéir:',
	'LogAdvancedFilter'			=> 'Scagaire casta',
	'LogLevel'					=> 'Leibhéal',
	'LogLevelFilters'	=> [
		'1'		=> 'níos íosta ná',
		'2'		=> 'níos uasta ná',
		'3'		=> 'comhionann',
	],
	'LogDate'					=> 'Dáta',
	'LogEvent'					=> 'Imeacht',
	'LogUsername'				=> 'Ainm úsáideora',
	'LogLevels'	=> [
		'1'		=> 'criticiúil',
		'2'		=> 'is airde',
		'3'		=> 'ard',
		'4'		=> 'meán',
		'5'		=> 'íseal',
		'6'		=> 'is íseal',
		'7'		=> 'dearthóireacht',
	],

	'LogCollapse'        => 'cúrsa',
	'LogExpand'          => 'leathnú',
	'LogType'              => 'Cineál',
	'LogSearch'            => 'Cuardaigh',
	'LogSearchPlaceholder' => 'cuardaigh teachtaireachtaí...',
	'LogUserId'            => 'ID Úsáideora',
	'LogExactMatch'        => 'comhartha chruinn',
	'LogFrom'              => 'Ó',
	'LogTo'                => 'Go',
	'LogSupportKey'        => 'Eochair tacaíochta',
	'LogContext'           => 'Comhthéacs',
	'LogTarget'            => 'Sprioc',
	'LogUserAgent'         => 'Gníomhaire úsáideora',
	'LogReferer'           => 'Tagarthóir',
	'LogTotal'             => 'Iomlán',
	'LogFilteredBy'        => 'Scagraithe de réir',
	'LogClearFilter'       => 'Glan an scagaire',
	'LogActions'           => 'Gníomhartha',
	'LogDelete'            => 'Scrios',
	'LogDeleteConfirm'     => 'Scrios an iontráil logchórais seo?',
	'LogDeleteSelected'    => 'Scrios na roghnaithe',
	'LogBulkAction'        => '— gníomh comhchoimisiúin —',
	'LogApply'             => 'Cuir i bhfeidhm',
	'LogExportCSV'         => 'Easpórtáil CSV',
	'LogExportJSON'        => 'Easpórtáil JSON',
	'LogPurged'            => 'Gearrfadh an tábla logchórais.',
	'LogPurgedFiltered'     => 'Scriosadh %1 iontráil logchórais de réir an scagaire.',
	'LogDeleted'           => 'Scriosadh iontráil an logchórais.',
	'LogDeletedBulk'        => 'Scriosadh %1 iontráil logchórais.',
	'LogPurgeSection'      => 'Oibríochtaí di destroying',
	'LogPurgeWarning'      => 'Tá %1 iontráil ann a mheaitseálann an amharc reatha. Bain go cúram.',
	'LogPurgeConfirm'      => 'Tuigim go scriosfaidh sé seo iontrálacha an logchórais go buan',
	'LogPurgeFiltered'     => 'Glan na hiontrálacha a mheaitseálann an scagaire',
	'LogPurgeFilteredConfirm' => 'Scrios gach iontráil a mheaitseálann an scagaire reatha? Ní féidir é seo a chur ar ceal.',
	'LogPurgeAll'          => 'Glan an logchóras iomlán',
	'LogPurgeAllConfirm'   => 'Scrios GACH iontráil logchórais sa bhunachar sonraí? Ní féidir é seo a chur ar ceal.',
	'LogFindRelated'       => 'Aimsigh iontrálacha gaolmhara',
	'LogNoMatch'           => 'Níl iontráil logchórais ar bith a mheaitseálann an scagaire reatha.',

	'LogMarkAll'                => 'Marc gach rá ar an leathanach seo',
	'LogMarkNone'               => 'Dímarc gach rá',
	'LogSelectRow'              => 'Roghnaigh an rá',

	// Massemail module
	'MassemailInfo'				=> 'Is féidir leat teachtaireacht a sheoladh chuig (1) gach duine de do chuid úsáideoirí, nó (2) gach úsáideoir de ghrúpa áirithe a cheadaíonn glacadh le ríomhphoist massacha. Seolfar ríomhphost chuig an seoladh ríomhphoist riaracháin a sholáthraítear, agus cóip cheannoscail (BCC) á sheoladh chuig gach faighteoir. Is é an socraithe réamhshocraithe 20 faighteoir ar a mhéad a chomhaireamh i ríomhphost den sórt. Má tá níos mó ná 20 faighteoir, seolfar ríomhphoist bhreise. Má tá tú ag ríomhphost a sheoladh chuig grúpa mór daoine, bí patient tar éis an tsubmission agus ná stop an leathanach go dtí leath-half. Tá sé gnáth go mbeadh ríomhphost massach go fada. Cuirfear tú ar an eolas nuair a chríochnóidh an script.',
	'LogMassemail'				=> 'Ríomhphost massach %1 chuig an ghrúpa / an úsáideoir ',
	'MassemailSend'				=> 'Ríomhphost massach a sheoladh',

	'NoEmailMessage'			=> 'Caithfidh tú teachtaireacht a chur isteach.',
	'NoEmailSubject'			=> 'Caithfidh tú ábhair a shonraithe do do theachtaireacht.',
	'NoEmailRecipient'			=> 'Caithfidh tú úsáideoir nó grúpa úsáideoirí ar a laghad a shonraithe.',

	'MassemailSection'			=> 'Ríomhphost massach',
	'MessageSubject'			=> 'Ábhar:',
	'MessageSubjectInfo'		=> '',
	'YourMessage'				=> 'Do theachtaireacht:',
	'YourMessageInfo'			=> 'Tabhair faoi ara nach féidir ach téacs gnáth a chur isteach. Bainfear gach marcáilteard roimh sheoladh.',

	'NoUser'					=> 'Úsáideoir ar bith',
	'NoUserGroup'				=> 'Grúpa úsáideoirí ar bith',

	'SendToGroup'				=> 'Seol chuig an ghrúpa:',
	'SendToUser'				=> 'Seol chuig an úsáideoir:',
	'SendToUserInfo'			=> 'Ní gheobhfaidh ach úsáideoirí a cheadaíonn do riarthóirí ríomhphost a sheoladh dóibh faisnéis ríomhphoist massacha. Tá an rogha seo ar fáil ina socruithe úsáideora faoin gcuid Notifications.',

	// System message module
	'SystemMessageInfo'			=> '',
	'SysMsgUpdated'				=> 'Cuireadh an teachtaireacht chórais cothrom le dáta',

	'SysMsgSection'				=> 'Teachtaireacht Chórais',
	'SysMsg'					=> 'Teachtaireacht chórais:',
	'SysMsgInfo'				=> 'Do théacs anseo',

	'SysMsgType'				=> 'Cineál:',
	'SysMsgTypeInfo'			=> 'Cineál teachtaireachta (CSS).',
	'SysMsgAudience'			=> 'Luchtóir:',
	'SysMsgAudienceInfo'		=> 'An luchtóir a thaispeántar an teachtaireacht chórais dó.',
	'EnableSysMsg'				=> 'Cumraigh an teachtaireacht chórais:',
	'EnableSysMsgInfo'			=> 'Taispeáin an teachtaireacht chórais.',

	// User approval module
	'ApproveNotExists'			=> 'Roghnaigh úsáideoir amháin ar a laghad trí an cnaipe Socraigh, le do thoil.',

	'LogUserApproved'			=> 'Ceadaíodh an úsáideoir ##%1##',
	'LogUserBlocked'			=> 'Blocáladh an úsáideoir ##%1##',
	'LogUserDeleted'			=> 'Baintear an úsáideoir ##%1## as an bhunachar sonraí',
	'LogUserCreated'			=> 'Cruthaíodh úsáideoir nua ##%1##',
	'LogUserUpdated'			=> 'Cuireadh an Úsáideoir ##%1## cothrom le dáta',
	'LogUserPasswordReset'		=> 'Athshocraíodh focal faire an úsáideora ##%1## go rathúil',

	'UserApproveInfo'			=> 'Ceadaigh úsáideoirí nua sula féidir leo logáil isteach ar an láithreán.',
	'Approve'					=> 'Ceadaigh',
	'Deny'						=> 'Diúltaigh',
	'Pending'					=> 'Ar feitheamh',
	'Approved'					=> 'Ceadaithe',
	'Denied'					=> 'Diúltaithe',

	// DB Backup module
	'BackupStructure'			=> 'Struchtúr',
	'BackupData'				=> 'Sonraí',
	'BackupFolder'				=> 'Eolaire',
	'BackupTable'				=> 'Tábla',
	'BackupCluster'				=> 'Clástar:',
	'BackupFiles'				=> 'Comhaid',
	'BackupNote'				=> 'Nóta:',
	'BackupSettings'			=> 'Sonraigh an scéim réimhshábhála is mian leat.<br>' .
	'Ní athraíonn an clástar fréamhach an réimhshábháil comhad uile agus na comhaid taisce (más roghnaítear iad, tá siad á shábháil i gcónaí iomlán).<br>' .  '<br>' .
	'<strong>Rabhadh</strong>: Chun múin tuilleadh faisnéis ón mbunachar sonraí a sheoladh má shonraítear an clástar fréamhach, ní athstrukófar táblaí an réimhshábhála seo, mar a dhéanann nuair a shábháiltear struchtúr táblaí amháin gan na sonraí a shábháil. Chun an táblaí a chóipeáil go hiomlán go dtí an formáid réimhshábhála, caithfidh tú <em> réimhshábháil iomlán an bhunachar sonraí (struchtúr agus sonraí) gan an clástar a shonraithe</em>.',
	'BackupCompleted'			=> 'Críochnaíodh an réimhshábháil agus an cartúil.<br>' .
	'Sábháíodh comhaid an phacáiste Réimhshábhála san fhostaigh %1.<br>Chun é a íoslódáil, úsáid FTP (coinnigh an struchtúr eolaire agus ainmneacha na gcomhad a chóipeáiltear).<br> Chun réimhshábháil a athchóiriú nó paicéad a bhaint, téigh go <a href="%2">Athchóirigh an bunachar sonraí</a>.',
	'LogSavedBackup'			=> 'Sábháíodh bunachar sonraí réimhshábhála ##%1##',
	'Backup'					=> 'Réimhshábháil',
	'CantReadFile'				=> 'Ní féidir comhad %1 a léamh.',

	// DB Restore module
	'RestoreInfo'				=> 'Is féidir leat aon cheann de na paicéid réimhshábhála a aimsítear a athchóiriú, nó iad a bhaint den bhfreastalaí.',
	'ConfirmDbRestore'			=> 'Ar mhaith leat an réimhshábháil %1 a athchóiriú?',
	'ConfirmDbRestoreInfo'		=> 'Fan go fóill, féidir go dtógfaidh sé seo roinnt ama.',
	'RestoreWrongVersion'		=> 'Leagan WackoWiki mícheart!',
	'DirectoryNotExecutable'	=> 'Níl an t-eolaire %1-inscruiteáilte.',
	'BackupDelete'				=> 'An bhfuil fonn ort an réimhshábháil %1 a bhaint?',
	'BackupDeleteInfo'			=> '',
	'RestoreOptions'			=> 'Roghanna athchóirithe bhreise:',
	'RestoreOptionsInfo'		=> '* Sula ndéanann tú an <strong>réimhshábháil an chlástair</strong> a athchóiriú, ' .
	'ní scriostear na táblaí sprice (chun cosc a chur ar chailleadh faisnéis ó na clástair nach raibh réimhshábháilte). ' .
	'Mar sin, tiocfaidh taifeadanna comhtharscartha le linn an phróiseais aisghabhartha. ' .
	'I mód gnáth, cuirfear gach ceann acu ina n-áit leis na taifeadanna ón réimhshábháil (ag baint úsáide as SQL <code>REPLACE</code>), ' .
	'ach má thiceálfar an bosca seo, síosófar gach taifead comhtharscartha (coinnítear luachanna reatha na taifeadanna), ' .
	'agus ní chuirfear ach na taifeadanna a bhfuil eochracha nua orthu sa tábla (SQL <code>INSERT IGNORE</code>).<br>' .
	'<strong>Nóta</strong>: Nuair a athchóirítear réimhshábháil iomlán an láithreáin, níl luach ar an rogha seo.<br>' .
	'<br>' .
	'** Má tá na comhaid úsáideora (uile agus in aghaidh an leathanaigh, comhaid taisce, etc.) sa réimhshábháil, ' .
	'in mód gnáth, cuirfidh siad na comhaid atá ann ina n-áit agus cuirtear iad san eolaire céanna nuair a dhéanfar iad a athchóiriú. ' .
	'Cuireann an rogha seo ar féidir leat cóipeáin reatha na gcomhad a shábháil agus chun comhaid nua amháin (atá ar feadh an fhreastalaí) a athchóiriú.',
	'IgnoreDuplicatedKeysNr'	=> 'Déan neamhaird de chnoic tábla comhtharscartha (ná cuir ina n-áit)',
	'IgnoreSameFiles'			=> 'Déan neamhaird de chomhaid chéanna (ná forsáraigh)',
	'NoBackupsAvailable'		=> 'Níl aon réimhshábháil ar fáil.',
	'BackupEntireSite'			=> 'An láithreán iomlán',
	'BackupRestored'			=> 'Athchóiríodh an réimhshábháil, tá tuairiscbhreithnín ceangailte thíos. Chun an paicéad réimhshábhála seo a scriosadh, cliceáil',
	'BackupRemoved'				=> 'Baintear an réimhshábháil roghnaithe go rathúil.',
	'LogRemovedBackup'			=> 'Baintear réimhshábháil an bhunachar sonraí ##%1##',

	'DbEngineInvalid'			=> 'Inneall bunachar sonraí neamhbhailí, ag súdháil %1',
	'RestoreStarted'			=> 'Tosaíodh an tAthchóiriú',
	'RestoreParameters'			=> 'Ag baint úsáide as na paraiméadair',
	'IgnoreDuplicatedKeys'		=> 'Déan neamhaird de chnoic comhtharscartha',
	'IgnoreDuplicatedFiles'		=> 'Déan neamhaird de chomhaid comhtharscartha',
	'SavedCluster'				=> 'Clástar shábháilte',
	'DataProtection'			=> 'Cosaint Sonraí - %1 faointe',
	'AssumeDropTable'			=> 'Glac leis go %1',
	'RestoreSQLiteDatabase'		=> 'An bunachar sonraí SQLite á athchóiriú',
	'SQLiteDatabaseRestored'	=> 'Athchóiríodh an bunachar sonraí go rathúil ó:',
	'RestoreTableStructure'		=> 'Struchtúr na táblaí á athchóiriú',
	'RunSqlQueries'				=> 'Cum raite SQL a chur i gcrích:',
	'CompletedSqlQueries'		=> 'Críochnaithe. Ráiteanna a próiseáilteadh:',
	'NoTableStructure'			=> 'Níor sábháíodh struchtúr na táblaí — scipeáil',
	'RestoreRecords'			=> 'Inneachar na dtáblaí a athchóiriú',
	'ProcessTablesDump'			=> 'Just a íoslódáil agus a phróiseáil dumps na táblaí',
	'Instruction'				=> 'Ráite',
	'RestoredRecords'			=> 'taifeadanna:',
	'RecordsRestoreDone'		=> 'Críochnaithe. Iomlán iontrálacha:',
	'SkippedRecords'			=> 'Sonraí neamhshábháilte — scipeáil',
	'RestoringFiles'			=> 'Na comhaid á n-athchóiriú',
	'DecompressAndStore'		=> 'Díbhrúigh agus stóráil inneachar na n-eolaire',
	'HomonymicFiles'			=> 'comhaid a bhfuil ainmneacha comhionann orthu',
	'RestoreSkip'				=> 'scipeáil',
	'RestoreReplace'			=> 'cuir ina n-áit',
	'RestoreFile'				=> 'Comhad:',
	'RestoredFiles'				=> 'athchóiríte:',
	'SkippedFiles'				=> 'scipeáilte:',
	'FileRestoreDone'			=> 'Críochnaithe. Iomlán comhad:',
	'FilesAll'					=> 'gach:',
	'SkipFiles'					=> 'Níor stóráladh comhaid — scipeáil',
	'RestoreDone'				=> 'CRÍOCHNAITHE AN ATHCHÓIRITHE',

	'BackupCreationDate'		=> 'Dáta Cruthaithe',
	'BackupPackageContents'		=> 'Inneachar an phacáiste',
	'BackupRestore'				=> 'Athchóirigh',
	'BackupRemove'				=> 'Bain',
	'RestoreYes'				=> 'Tá',
	'RestoreNo'					=> 'Níl',
	'LogDbRestored'				=> 'Athchóiríodh réimhshábháil ##%1## an bhunachar sonraí.',

	'BackupArchived'			=> 'Cuireadh an réimhshábháil %1 sa chartúil.',
	'BackupArchiveExists'		=> 'Tá cartúil réimhshábhála %1 ann cheana féin.',
	'LogBackupArchived'			=> 'Cuireadh réimhshábháil ##%1## sa chartúil.',

	// User module
	'UsersInfo'					=> 'Is féidir leat faisnéis do chuid úsáideoirí agus roghanna áirithe sonracha a athrú ón bpainéal seo.',

	'UsersAdded'				=> 'Cuireadh úsáideoir leis',
	'UsersDeleteInfo'			=> 'Scrios an úsáideoir:',
	'EditButton'				=> 'Cuir in eagar',
	'UsersAddNew'				=> 'Cuir úsáideoir nua leis',
	'UsersDelete'				=> 'An bhfuil fonn ort an úsáideoir %1 a bhaint?',
	'UsersDeleted'				=> 'Scriosadh an úsáideoir %1 as an bhunachar sonraí.',
	'UsersRename'				=> 'Athainmnigh an úsáideoir %1 go',
	'UsersRenameInfo'			=> '* Nóta: Tá an athrú seo á dhéanamh ar gach leathanach a bheith sannta don úsáideoir sin.',
	'UsersUpdated'				=> 'Cuireadh an úsáideoir cothrom le dáta go rathúil.',

	'UserIP'					=> 'IP',
	'UserSignuptime'			=> 'Am cláraithe',
	'UserActions'				=> 'Gníomhartha',
	'NoMatchingUser'			=> 'Níl aon úsáideoir a chomhlíonn na critéir',

	'UserAccountNotify'			=> 'Cuir an úsáideoir ar an eolas',
	'UserNotifySignup'			=> 'informs an úsáideoir faoin chuntas nua',
	'UserVerifyEmail'			=> 'socraigh comhartha deimhnithe ríomhphoist agus cuir nasc le deimhniú ríomhphoist leis',
	'UserReVerifyEmail'			=> 'Seol an comhartha deimhnithe ríomhphoist arís',

	// Groups module
	'GroupsInfo'				=> 'Is féidir leat gach grúpa úsáideoirí a riaradh ón bpainéal seo. Is féidir leat grúpanna a chruthú, a chur in eagar agus a scriosadh. Thairis sin, is féidir leat ceannaireachtaí grúpa a roghnú, stádas grúpa oscailte/iatailte/dúnta a athrú, agus ainm agus cur síos an ghrúpa a shocrú.',

	'LogMembersUpdated'			=> 'Cuireadh baill an ghrúpa úsáideora cothrom le dáta',
	'LogMemberAdded'			=> 'Cuireadh ball ##%1## leis an ghrúpa ##%2##',
	'LogMemberRemoved'			=> 'Baintear ball ##%1## as an ghrúpa ##%2##',
	'LogGroupCreated'			=> 'Cruthaíodh grúpa nua ##%1##',
	'LogGroupRenamed'			=> 'Athainmníodh an grúpa ##%1## go ##%2##',
	'LogGroupRemoved'			=> 'Baintear an grúpa ##%1##',

	'GroupsMembersFor'			=> 'Baill an Ghrúpa',
	'GroupsDescription'			=> 'Cur síos',
	'GroupsModerator'			=> 'Modhnóir',
	'GroupsOpen'				=> 'Oscailte',
	'GroupsActive'				=> 'Gníomhach',
	'GroupsTip'					=> 'Cliceáil chun an Grúpa a chur in eagar',
	'GroupsUpdated'				=> 'Cuireadh na grúpanna cothrom le dáta',
	'GroupsAlreadyExists'		=> 'Tá an grúpa seo ann cheana féin.',
	'GroupsAdded'				=> 'Cuireadh an grúpa leis go rathúil.',
	'GroupsRenamed'				=> 'Athainmníodh an grúpa go rathúil.',
	'GroupsDeleted'				=> 'Scriosadh an grúpa %1 agus gach leathanach gaolmhara as an bhunachar sonraí.',
	'GroupsAdd'					=> 'Cuir grúpa nua leis',
	'GroupsRename'				=> 'Athainmnigh an grúpa %1 go',
	'GroupsRenameInfo'			=> '* Nóta: Tá an athrú seo á dhéanamh ar gach leathanach a bheith sannta don ghrúpa sin.',
	'GroupsDelete'				=> 'An bhfuil fonn ort grúpa %1 a bhaint?',
	'GroupsDeleteInfo'			=> '* Nóta: Tá an athrú seo á dhéanamh ar gach ball atá sannta don ghrúpa sin.',
	'GroupsIsSystem'			=> 'Bheagann an grúpa %1 don chóras agus ní féidir é a bhaint.',
	'GroupsStoreButton'			=> 'Sábháil na Grúpanna',
	'GroupsEditInfo'			=> 'Chun liosta na ngrúpanna a chur in eagar, roghnaigh an cnaipe raidió.',

	'GroupAddMember'			=> 'Cuir ball leis',
	'GroupRemoveMember'			=> 'Bain an Ball',
	'GroupAddNew'				=> 'Cuir grúpa leis',
	'GroupEdit'					=> 'Cuir an Grúpa in eagar',
	'GroupDelete'				=> 'Bain an Grúpa',

	'MembersAddNew'				=> 'Cuir ball nua leis',
	'MembersAdded'				=> 'Cuireadh ball nua leis an ghrúpa go rathúil.',
	'MembersRemove'				=> 'An bhfuil fonn ort ball %1 a bhaint?',
	'MembersRemoved'			=> 'Baintear an ball as an ghrúpa.',

	// Statistics module
	'DbStatSection'				=> 'Staitisticí an Bhunachar Sonraí',
	'DbTable'					=> 'Tábla',
	'DbRecords'					=> 'Taifeadanna',
	'DbSize'					=> 'Méid',
	'DbIndex'					=> 'Innéacs',
	'DbTotal'					=> 'Iomlán',

	'FileStatSection'			=> 'Staitisticí an Chórais Comhad',
	'FileFolder'				=> 'Eolaire',
	'FileFiles'					=> 'Comhaid',
	'FileSize'					=> 'Méid',
	'FileTotal'					=> 'Iomlán',

	// Sysinfo module
	'SysInfo'					=> 'Eolas an leagain:',
	'SysParameter'				=> 'Pariméadar',
	'SysValues'					=> 'Luachanna',

	'WackoVersion'				=> 'WackoWiki',
	'LastWackoUpdate'			=> 'An nuashonrú deireanach',
	'ServerOS'					=> 'OS',
	'ServerName'				=> 'Ainm an fhreastalaí',
	'WebServer'					=> 'Freastalaí gréasáin',
	'HttpProtocol'				=> 'Prótacal HTTP',
	'DbVersion'					=> 'Bunachar sonraí',
	'SqlModesGlobal'			=> 'Móid SQL Globacha',
	'SqlModesSession'			=> 'Móid SQL an Seisiúin',
	'IcuVersion'				=> 'ICU',
	'PhpVersion'				=> 'PHP',
	'MemoryLimit'				=> 'Cuimhne',
	'UploadFilesizeMax'			=> 'Uasmhéid comhaid uaslódála',
	'PostMaxSize'				=> 'Uasmhéid an phósta',
	'MaxExecutionTime'			=> 'Uasam rithmhéideartha',
	'SessionPath'				=> 'Cosán an seisiún',
	'PhpDefaultCharset'			=> 'Réimre carachtair réamhshocraithe PHP',
	'GZipCompression'			=> 'Comhbhrú GZip',
	'PhpExtensions'				=> 'Síneaduithe PHP',
	'ApacheModules'				=> 'Modúil Apache',

	// DB repair module
	'DbRepairSection'			=> 'Dearadh an Bhunachar Sonraí',
	'DbRepair'					=> 'Dearadh an Bhunachar Sonraí',
	'DbRepairInfo'				=> 'Is féidir leis an script seo roinnt fadhbanna coitianta an bhunachar sonraí a aimshú go huathoibríoch agus iad a cheartú. Is féidir go dtógfaidh an dearadh roinnt ama, mar sin bí patient.',

	'DbOptimizeRepairSection'	=> 'Dearadh agus Optamú an Bhunachar Sonraí',
	'DbOptimizeRepair'			=> 'Dearadh agus Optamú an Bhunachar Sonraí',
	'DbOptimizeRepairInfo'		=> 'Is féidir leis an script seo freisin iarracht a dhéanamh an bunachar sonraí a optamú. Feidhmíonn sé seo níos fearr i roinnt cumasanna. Is féidir go dtógfaidh dearadh agus optamú an bhunachar sonraí go fada, agus ní thréidir an bunachar sonraí a chúlú ag am optamaithe.',

	'TableOk'					=> 'Tá an tábla %1 i gceart.',
	'TableNotOk'				=> 'Níl an tábla %1 i gceart. Tuairiscíonn sé an earráid seo a leanas: %2. Tá an script seo chun iarracht a dhéanamh an tábla seo a cheartú&hellip;',
	'TableRepaired'				=> 'Deireadh go rathúil ar an tábla %1 a cheartú.',
	'TableRepairFailed'			=> 'Theip ar an tábla %1 a cheartú. <br>Earráid: %2',
	'TableAlreadyOptimized'		=> 'Tá an tábla %1 optamaithe cheana féin.',
	'TableOptimized'			=> 'Deireadh go rathúil ar an tábla %1 a optamú.',
	'TableOptimizeFailed'		=> 'Theip ar an tábla %1 a optamú. <br>Earráid: %2',
	'TableNotRepaired'			=> 'Níorbh fhéidir roinnt fadhbanna an bhunachar sonraí a cheartú.',
	'RepairsComplete'			=> 'Críochnaithe na ceartuithe',

	// Inconsistencies module
	'InconsistenciesInfo'		=> 'Taispeáin agus ceartaigh neamhtháithíochtaí, scrios taifeadanna dithréimíoch nó iad a shannadh d\'úsáideoir / luach nua.',
	'Inconsistencies'			=> 'Neamhtháithíochtaí',
	'CheckDatabase'				=> 'Bunachar sonraí',
	'CheckDatabaseInfo'			=> 'Seiceálann sé neamhtháithíochtaí taifeadanna sa bhunachar sonraí.',
	'CheckFiles'				=> 'Comhaid',
	'CheckFilesInfo'			=> 'Seiceálann sé comhaid éagobsaigh, comhaid nár fágadh aon tagairt ar bith ar an tábla comhad.',
	'Records'					=> 'Taifeadanna',
	'InconsistenciesNone'		=> 'Níor aimsíodh aon neamhtháithíocht sonraí.',
	'InconsistenciesDone'		=> 'Réitíodh na neamhtháithíochtaí sonraí.',
	'InconsistenciesRemoved'	=> 'Baintear na neamhtháithíochtaí',
	'Check'						=> 'Seiceáil',
	'Solve'						=> 'Réitigh',

	// Bad Behaviour module
	'BbInfo'					=> 'Braiteann sé agus blocálann rochtain neamhghníomhach ar an líon, ag cur cosc ar rochtain do bhogsofta spám uathoibríoch.<br>Chun tuilleadh sonraí, tabhair cuairt ar leathanach baile %1.',
	'BbEnable'					=> 'Cumraigh Dóí Iompair:',
	'BbEnableInfo'				=> 'Is féidir na socruithe eile go léir a athrú san fhostaigh cumraíochta %1.',
	'BbStats'					=> 'Tá Dóí Iompair blocálta %1 iarracht rochtana le 7 lá anuas.',

	'BbSummary'					=> 'Achoimre',
	'BbLog'						=> 'Log',
	'BbSettings'				=> 'Socruithe',
	'BbWhitelist'				=> 'Liosta Ceadaithe',

	// --> Log
	'BbHits'					=> 'Léimeanna',
	'BbRecordsFiltered'			=> 'Taispeánann %1 as %2 taifead scagraithe de réir',
	'BbStatus'					=> 'Stádas',
	'BbBlocked'					=> 'Blocáilte',
	'BbPermitted'				=> 'Ceadaithe',
	'BbIp'						=> 'IP',
	'BbGetPost'					=> 'GET/POST',
	'BbUri'						=> 'URI',
	'BbRecordsAll'				=> 'Taispeánann gach %1 taifead',
	'BbShow'					=> 'Taispeáin',
	'BbIpDateStatus'			=> 'IP/Dáta/Stádas',
	'BbHeaders'					=> 'Ceanntóirí',
	'BbEntity'					=> 'Aonad',

	'BbSearchPlaceholder'        => 'Cuardaigh UA, URI, IP, óstach, support_key, stádas…',
	'BbFilterAnyCategory'        => 'Aon chatagóir',
	'BbFilterAnyMethod'          => 'Aon mhodh',
	'BbFilterAnyStatus'          => 'Aon stádas',
	'BbFilterBlockedOnly'        => 'Blocáilte amháin',
	'BbFilterPermittedOnly'      => 'Ceadaithe amháin',
	'BbFilterApply'              => 'Cuir i bhfeidhm',
	'BbFilterClear'              => 'Glan na scagairí',
	'BbChipSearch'               => 'Cuardaigh',
	'BbChipCategory'             => 'Catagóir',
	'BbChipMethod'               => 'Modh',
	'BbChipStatus'               => 'Stádas',
	'BbChipRemove'               => 'Bain an scagaire seo',
	'BbFilterByCategory'         => 'Scagaire de réir an chatagóra seo',
	'BbSearchBySupportKey'       => 'Cuardaigh an eochair tacaíochta seo',

	// === Check flag (operator-marked records, exempt from autodelete) ===
	'BbFilterAnyCheck'         => 'Aon stádas marcála',
	'BbFilterCheckedOnly'      => 'Marcáilte amháin',
	'BbFilterUncheckedOnly'    => 'Neamhmharcáilte amháin',
	'BbChipCheck'              => 'Stádas marcála',
	'BbChecked'                => 'marcáilte',
	'BbUnchecked'              => 'neamhmharcáilte',
	'BbActionCheck'            => 'marcáil',
	'BbActionUncheck'          => 'dímarcáil',
	'BbRowChecked'             => 'Marcáladh an iontráil logchórais mar she marcáilte',
	'BbRowUnchecked'           => 'Dímarcáladh an iontráil logchórais',
	'BbRowCheckedHint'         => 'Tá an taifead seo marcáilte — saor ó ghlanadh uathoibríoch',
	'BbRowUncheckedHint'       => 'Marcáil an taifead seo chun é a choinneáil thar ghlanadh uathoibríoch',
	'BbBulkCheckSelected'      => 'Marcáil',
	'BbBulkUncheckSelected'    => 'Dímarcáil',
	'BbBulkChecked'            => 'Marcáladh %1 iontráil mar she marcáilte',
	'BbBulkUnchecked'          => 'Dímarcáladh %1 iontráil',

	// --> Whitelist
	'BbOptionsSaved'			=> 'Sábháíodh na roghanna.',
	'BbWhitelistHint'			=> 'Cuirfidh ceadúnú míchuí tú i gcontORT agus d\'fhéadfadh sé stopadh feidhm Dóí Iompair a chur i gcás go ndearfaidh tú! NÁ CEADAIGH AON RUCHA ACH má bhfuil tú 100% Cinnte go gcaithfidh tú.',
	'BbIpAddress'				=> 'Seoladh IP',
	'BbIpAddressInfo'			=> 'Seoladh IP nó raonna seoladhacha i bhformáid CIDR a cheadú (ceann amháin sa líne)',
	'BbUrl'						=> 'URL',
	'BbUrlInfo'					=> 'Píosaí URL a thosaíonn leis an / tar éis d\'ainm óstaigh do shuíomh gréasáin (ceann amháin sa líne)',
	'BbUserAgent'				=> 'Gníomhaire Úsáideora',
	'BbUserAgentInfo'			=> 'Teaglaí gníomhaire úsáideora a cheadú (ceann amháin sa líne)',

	// --> Settings
	'BbSettingsUpdated'			=> 'Cuireadh socruithe Dóí Iompair cothrom le dáta',
	'BbLogRequest'				=> 'Taifead iarratas HTTP',
	'BbLogVerbose'				=> 'Díreoir mionsonraithe',
	'BbLogNormal'				=> 'Normálta (moltaithe)',
	'BbLogOff'					=> 'Ná taifead (níor moltaithe)',
	'BbSecurity'				=> 'Slándáil',
	'BbStrict'					=> 'Seiceáil dian',
	'BbStrictInfo'				=> 'blocálann níos spám ach d\'fhéadfadh sé cuid daoine a bhlocáil',
	'BbOffsiteForms'			=> 'Ceadaigh foirmí a chur isteach ó shuímh eile',
	'BbOffsiteFormsInfo'		=> 'riachtanach do OpenID; méadaíonn sé an spám a fhaightear',
	'BbHttpbl'					=> 'http:BL',
	'BbHttpblInfo'				=> 'Chun gnéithe http:BL Dóí Iompair a úsáid, caithfidh tú a bheith ag %1',
	'BbHttpblKey'				=> 'Eochair Rochtana http:BL',
	'BbHttpblThreat'			=> 'Íosta Baghlachta (moltaí 25)',
	'BbHttpblMaxage'			=> 'Uasaois Sonraí (moltaí 30)',
	'BbReverseProxy'			=> 'Seachthóir Fillte / balancer',
	'BbReverseProxyInfo'		=> 'Má úsáideann tú Dóí Iompair taobh thiar de sheachthóir fillte, balancer, cothromóir HTTP, cástóir ábhar nó teicneolaíocht den chéad sórt, cumraigh an rogha Seachthóir Fillte.<br>' .
	'Má tá slabhra dhá sheachthóir fillte nó níos mó idir do fhreastalaí agus an Idirlín Poiblí, caithfidh tú <em>gach</em> raon seoladhanna IP (i bhformáid CIDR) de do sheachthóirí fillte, cothromóirí, etc. a shonrú. Mura ndéanann tú, d\'fhéadfadh Dóí Iompair nach féidir leo seoladh IP fíartha an chliaint a shonrú.<br>' .
	'Thairis sin, ní mór do sheachthóirí fillte seoladh IP an chliaint idirlín ar a fuaireadh siad an iarratas a shocrú i gceanntóir HTTP. Mura shonraíonn tú ceanntóir, úsáidfear %1. Tá ceanntóirí X-Forwarded-For á gcur i gceann ag formhóirí seachthóra cheana féin agus ní bheadh ort ach a chinntiú go bhfuil sé cumraithe ar do sheachthóirí. Tá ainmneacha ceanntóirí eile coitianta á n-úsáid: %2 agus %3.',
	'BbReverseProxyEnable'		=> 'Cumraigh an Seachthóir Fillte',
	'BbReverseProxyHeader'		=> 'Ceanntóir ina bhfuil seoladh IP na gcliant idirlín',
	'BbReverseProxyAddresses'	=> 'Raonna seoladhanna IP nó CIDR do do sheachthóirí (ceann amháin sa líne)',

	'BbBehavioral'           => 'Anailís Iompair',
	'BbEnableBehavioral'     => 'Cumraigh anailís iompair (neamhghnéidí ráta, UA/IP rota)',
	'BbEnableBehavioralInfo' => 'Rianúonn sé patrúnanna iarratas in aghaidh an seisiúin. Tá sé sabháilte é a fhágáil cumraithe.',
	'BbEnableFingerprinting' => 'Cumraigh méitirí fingriú TLS/HTTP/2 (JA3, H2, ord na gceanntóirí)',
	'BbEnableFingerprintingInfo' => 'Blocálann sé méitíreachtaí dona cáis amháin. Éilíonn sé enable_fingerprinting=true. Is féidir go dtiocfaidh bréidní ama ar bhrabhsálaithe seanacha/proxy.',
	'BbInspectJson'          => 'Scrúdaigh corpa JSON i leithne ionsuithe',
	'BbInspectJsonInfo'      => 'RABHADH: Briseann sé APIanna AJAX/JSON (marcáiltí vicí, sliochtanna cóid spreagann bréidní ama díláithte). Coinneir MÚCHTA.',
	'BbInspectMultipart'     => 'Scrúdaigh corpa multipart/form-data i leithne ionsuithe',
	'BbInspectMultipartInfo' => 'RABHADH: Briseann sé uaslódálacha comhad. Coinneir MÚCHTA.',

	'BbEnableClientHints'      => 'Cumraigh Seiceáil Clueanna Cliant',
	'BbEnableClientHintsInfo'  => 'Seiceáil ceanntóirí Sec-CH-UA i gcomparáid le User-Agent chun brabhsálaithe spoofáilte (Chrome 89+) a aithint.',
	'BbEnableAgentic'          => 'Cumraigh Braite Iompair Agenesach',
	'BbEnableAgenticInfo'      => 'Braiteach patrúnanna aint gníomhair AI: smaoineadh ansin, nascleanú neamhghéar, spriocdhíreacht.',
	'BbStrictSearchEngines'    => 'Inneacsaitheoirí cuardaigh diana',
	'BbStrictSearchEnginesInfo' => 'Cuir seiceálacha níos diana ar bhrabhsálaithe cuardaigh neamhdhheimhnithe (Googlebot, Bingbot, …) sula gcuirtear cead orthu.',
	'BbEnableDynamicIp'        => 'Cumraigh Fágáil Raonta IP Dinámacha',
	'BbEnableDynamicIpInfo'    => 'Faigh raonta IP oifigiúla ó Google, Bing, OpenAI, Anthropic, Apple, etc. (cartha 24h, cilleáil sheanacha 7 lá).',

	'BbAiCrawlers'           => 'Rialúteilimitheora AI',
	'BbBlockUnverifiedAi'    => 'Blocáil teilitimitheoirí AI neamhdheimhnithe',
	'BbBlockUnverifiedAiInfo' => 'Blocálann sé teilitimitheoirí AI a theip ar dheimhniú DNS/IP (bogsofta spoofáilte).',
	'BbStrictAi'             => 'Mód AI dian (blocáil fiú AI deimhnithe neamhcheadaithe)',
	'BbStrictAiInfo'         => 'Blocálann sé GACH teilitimitheoir AI nach bhfuil ar an liosta ceadaithe, fiú má tá deimhnithe.',
	'BbAllowedAiCrawlers'    => 'Tokaigh teilitimitheoirí AI ceo leor (ceann amháin sa líne)',
	'BbAllowedAiCrawlersInfo' => 'Tokaigh: GPTBot, ClaudeBot, Google-Extended, PerplexityBot, Meta-ExternalAgent, Applebot-Extended, CCBot, ia_archiver',

	'BbDnsbl'                => 'DNSBL / http:BL',
	'BbDnsblEnabled'         => 'Cumraigh seiceálacha DNSBL',
	'BbDnsblLists'           => 'Liostaí DNSBL (ceann amháin sa líne)',
	'BbDnsblListsInfo'       => 'Réamhshocrú: zen.spamhaus.org, bl.spamcop.net',

	'BbRateLimits'           => 'Teorannú Ráta',
	'BbRateLimitEnabled'     => 'Cumraigh teorannú ráta',
	'BbRateGlobalRequests'   => 'Iarratais iomlán sa fhuinneog',
	'BbRateGlobalWindow'     => 'Fuinneog iomlán (soicind)',
	'BbRatePerMinuteRequests'=> 'Iarratais in aghaidh an nóiméid',
	'BbRatePerMinuteWindow'  => 'Fuinneog in aghaidh an nóiméid (soicind)',
	'BbRatePostRequests'     => 'Iarratais POST sa fhuinneog',
	'BbRatePostWindow'       => 'Fuinneog POST (soicind)',
	'BbRateLoginRequests'    => 'Iarratais logála isteach sa fhuinneog',
	'BbRateLoginWindow'      => 'Fuinneog logála isteach (soicind)',

	'BbChallenge'            => 'Córas Challenge',
	'BbChallengeEnabled'     => 'Cumraigh challenges',
	'BbChallengeProvider'    => 'Soláthraí challenge',
	'BbChallengeSiteKey'     => 'Eochair an láithreáin',
	'BbChallengeSecretKey'   => 'Eochair rúnda',
	'BbRecaptchaMinScore'    => 'Íosta scóir reCAPTCHA v3',

	'BbPerformance'          => 'Feidhmíocht',
	'BbSkipExtensions'       => 'Scipeáil síneaduithe (ceann amháin sa líne)',
	'BbSkipPaths'            => 'Scipeáil Réimní cosáin (ceann amháin sa líne)',

	'BbGeoip'                => 'Bacú GeoIP / ASN',
	'BbGeoipEnabled'         => 'Cumraigh cuardaigh GeoIP',
	'BbGeoipDbPath'          => 'Cosán DB MaxMind',
	'BbBlockedCountries'     => 'Tíortha bactha (cóid ISO, ceann amháin sa líne)',
	'BbBlockedAsns'          => 'ASanna bactha (ceann amháin sa líne)',

	'BbBlockPage'                  => 'Leathanach Blocála',
	'BbShowDetailedBlockPage'      => 'Taispeáin leathanach blocála mionsonraithe',
	'BbShowDetailedBlockPageInfo'  => 'Taispeáin an fáth, an cosán iarrata, agus an eochair tacaíochta teicniúil ar an leathanach blocála. Moltaí le haghaidh táirgeacht.',
	'BbShowContactInfo'            => 'Taispeáin faisnéis teagmhála ar an leathanach blocála',
	'BbShowContactInfoInfo'        => 'Taispeáin ríomhphost an riarthóra ar an leathanach blocála (ní éifeacht ach nuair a bhfuil leathanach blocála mionsonraithe cumraithe).',
	'BbSettingsSaveFailed'         => 'Theip ar shocruithe Dóí Iompair a shábháil',

	// === Basic section ===
	'BbBasicSection'      => 'Socruithe bunúsacha',
	'BbAdvancedSection'   => 'Socruithe casta',
	'BbAdvancedHint'      => 'Níor chóir do chuid oifigeachra riamh a bheith ag tathrú air seo.',

	// === Basic knobs ===
	'BbPreset'            => 'Réimshocrú bogsofta',
	'BbPresetInfo'        => 'Cén bogsoftaí a aithint. Is é "íosta" (réamhshocrú) an tapa is fearr; is é "iomlán" an ceann is cúramach.',
	'BbStrictness'        => 'Stauns blocála',
	'BbStrictnessInfo'    => 'ní athraíonn monatóir ach ní bhlocálann rud; blocálann "gnáth" attackers deimhnithe; blocálann "dian" go dian.',
	'BbLoggingMode'       => 'Logáil',
	'BbLoggingModeInfo'   => 'Normálta (moltaithe), Díreoir mionsonraithe (taifeadann gach iarratas), Múchta',
	'BbLogModeNormal'     => 'Normálta',
	'BbLogModeVerbose'    => 'Díreoir mionsonraithe',
	'BbLogModeOff'        => 'Múchta',
	'BbBehindProxy'       => 'Tá an suíomh taobh thiar de sheachthóir fillte nó CDN',
	'BbBehindProxyInfo'   => 'Cumraigh é má tá tú taobh thiar de Cloudflare, AWS, GCP, Fastly, etc. Caithfidh tú raonna IP na bproxy a chur leis san Advanced — gan iad ní féidir seoladhacha IP fíartha na gcliant a shonrú.',

	// === Advanced section headers ===
	'BbAdvCore'           => 'Lárnach',
	'BbAdvReverseProxy'   => 'Seachthóir Fillte',
	'BbAdvAiCrawlers'     => 'Teilitimitheoirí AI',
	'BbAdvBotCategories'  => 'Catagóirí Bogsoftaí',
	'BbAdvDnsVerification'=> 'Deimhniú DNS',
	'BbAdvRateLimits'     => 'Teorannú Ráta',
	'BbAdvHeadDetection'  => 'Braite Iarratas HEAD',
	'BbAdvAssetScraping'  => 'Braite Scraping Acmhainní',
	'BbAdvDynamicIp'      => 'Raonta IP Dinámacha',
	'BbAdvOnDemandRefresh'=> 'Nuashonrú ar an Látarchéad',
	'BbAdvHttpbl'         => 'Project Honeypot http:BL',
	'BbAdvDnsbl'          => 'DNSBL',
	'BbAdvChallenge'      => 'Dúshlán / CAPTCHA',
	'BbAdvPerformance'    => 'Feidhmíocht',
	'BbAdvGeoip'          => 'Bacú GeoIP / ASN',
	'BbAdvFingerprints'   => 'Méitíreachtaí TLS / HTTP/2',
	'BbAdvCustomRules'    => 'Rialtaí Saincheaptha',
	'BbAdvBlockPage'      => 'Leathanach Blocála',

	// === on_demand_ip_refresh cloud providers ===
	'BbCloudProviderAws'        => 'AWS',
	'BbCloudProviderCloudflare' => 'Cloudflare',
	'BbCloudProviderFastly'     => 'Fastly',
	'BbCloudProviderGcp'        => 'Google Cloud',
	'BbCloudProvidersInfo'      => 'Teorannaigh an nuashonrú ar an láthair do sholáthraithe sonraithe. Folamh = gach ceithre',

	// === Log retention ===
	'BbAdvLogRetention'              => 'Coimisiú an Logchórais',
	'BbLogRetentionEnabled'          => 'Cumraigh glanadh an logchórais go huathoibríoch',
	'BbLogRetentionEnabledInfo'      => 'Scriosann sé rásaí an logchórais go buan má bhíonn siad níos sine ná an fuinneog coinneála. Moltaí le haghaidh suímh nach bhfuil rochtain ar chrún.',
	'BbLogRetentionMaxAgeDays'       => 'Fuinneog coinneála (lá)',
	'BbLogRetentionMaxAgeDaysInfo'   => 'Scriostear rásaí atá níos sine ná anseo. Réamhshocrú: 7. Luachanna coitianta: 7, 14, 30, 90.',
	'BbLogRetentionMaxRows'          => 'Uaslíon rásaí (0 = gan teorainn)',
	'BbLogRetentionMaxRowsInfo'      => 'Má shocraítear é, scriostear na rásaí is sine a gach uair a théann an tábla thar an méid seo, gan páirt baint leis an aois. Úsáideach le haghaidh suímh trácht ard.',
	'BbLogRetentionProbability'       => 'Ainmíocht denaonad (1 as N)',
	'BbLogRetentionProbabilityInfo'   => 'Seiceálann 1 as N iarratas an tseacaire aoirse. Is airde = níos lú负载 ar an DB. Réamhshocrú: 1000.',
	'BbLogRetentionMinInterval'      => 'Íosteatramh idir glanadhartha (soicind)',
	'BbLogRetentionMinIntervalInfo'  => 'Bann tánaíochta ar minicíocht an ghlanaidh. Réamhshocrú: 21600 (6u).',
	'BbLogRetentionLockTtl'          => 'TTL glas an ghlanaidh (soicind)',
	'BbLogRetentionLockTtlInfo'      => 'Cé mhéad a thógann an glasúnas glanadh a choinneáil. Réamhshocrú: 600 (10 nóiméad).',

	// === misc new fields ===
	'BbDnsVerificationEnabled'  => 'Cumraigh deimhniú DNS',
	'BbDnsVerificationInfo'     => 'Dearbhaigh claims bogsofta (m.sh. Googlebot) trí chuardha DNS a dhéanamh. Braiteann sé bogsoftaí spoofáilte.',
	'BbDnsTimeoutMs'            => 'Teoráin ama cuardaigh DNS (ms)',
	'BbDnsPositiveTtl'          => 'TTL carta dearfach (soicind)',
	'BbDnsNegativeTtl'          => 'TTL carta diúltach (soicind)',
	'BbDnsRequireForward'       => 'Éiligh deimhniú filleadh (PTR + meáil A)',
	'BbDnsRequireForwardInfo'   => 'Braiteann sé PTR spoofáilte ach cuireann sé moill agus tá baghlacht IPv6 ann.',

	'BbHeadRefererExemptPaths'  => 'Cosáin saor ó HEAD (ceann amháin sa líne)',
	'BbHeadRefererExemptInfo'   => 'Cosáin ina bhfuil HEAD gan Referer dlisteanach (m.sh. /api/, /wp-json/).',

	'BbAssetExtensionsLabel'    => 'Síneaduithe acmhainní le cosaint (ceann amháin sa líne)',
	'BbAssetExtensionsInfo'     => 'Cineáil comhad a bhfuiltear ag faire orthu le haghaidh scraping díreach gan luchtú leathanaigh.',

	'BbOnDemandBotIds'          => 'IDanna bogsoftaí a nuashonrú (folamh = gach)',
	'BbOnDemandBotIdsInfo'      => 'Teorannaigh an nuashonrú do bhogsoftaí áirithe. Fág folamh chun gach bogsofta cláraithe a nuashonrú.',
	'BbOnDemandProbability'     => 'Ainmíocht denaonad (1 as N)',
	'BbOnDemandMinAge'          => 'Íostaois carta (soicind)',
	'BbOnDemandLockTtl'         => 'TTL glas (soicind)',
	'BbOnDemandCacheTtl'        => 'TTL carta (soicind)',
	'BbOnDemandFeedTimeout'     => 'Teoráin ama fásta feirme (soicind)',

	'BbDynamicIpTtl'            => 'TTL carta (soicind)',
	'BbDynamicIpFeeds'          => 'Feirmeanna a nuashonrú (ceann amháin sa líne)',

	// === Time-window selector / dashboards ===
	'BbLastSeen'             => 'An uair deireanach a feiceadh',
	'BbSeverity'             => 'Déineacht',
	'BbStatusBreakdown'      => 'Miondealaíocht stádais',
	'BbBotBreakdown'         => 'Miondealaíocht bogsoftaí',
	'BbTopBlocked'           => 'Na seoladhanna IP bana is fearr',
	'BbGeoSummary'           => 'Achoimre thíreachach',
	'BbCountry'              => 'Tír',
	'BbAsn'                  => 'ASN',
	'BbVerifiedPct'          => '%% deimhnithe',
	'BbNoData'               => 'Níl sonraí ar bith don fhuinneog roghnaithe',
	'BbCategory'             => 'Catagóir',
	'BbResponseTime'         => 'Am freagartha',
	'BbDateCol'              => 'Am / IP / Stádas',
	'BbSelectRow'            => 'Roghnaigh an rá',

	// === Active-filter chips ===
	'BbChipSlow'             => 'Mall amháin',
	'BbChipDate'             => 'Raon dáta',
	'BbChipResolved'         => 'Réitithe',
	'BbChipStatusCode' => 'Cód stádais',
	'BbChipIp'         => 'IP',
	'BbChipUa'         => 'UA',
	'BbChipUri'        => 'URI',
	'BbChipJa3'        => 'JA3',
	'BbChipAsn'        => 'ASN',
	'BbChipCountry'    => 'Tír',

	// === Manage view additions ===
	'BbViewHeaders'          => 'Taispeáin na ceanntóirí',
	'BbViewBody'             => 'Taispeáin an corp',
	'BbViewContentLabel'     => 'Inneachar',
	'BbViewModeFull'         => 'Iomlán (taispeántar i gcónaí)',
	'BbViewModeTeaser'       => 'Teaser (cliceáil chun leathnú)',
	'BbViewModeHidden'       => 'Cealata (taispeáin ar an éileamh)',
	'BbHide'                 => 'folaigh',
	'BbChars'                => 'carachtair',

	// === Custom rules ===
	'BbCustomRules'                => 'Rialtaí Saincheaptha',
	'BbCustomRulesLabel'           => 'Rialtaí saincheaptha (ról JSON amháin sa líne)',
	'BbCustomRulesInfo'            => 'Is éard atá sa líne ná oibiект JSON le cláí: type (ip|ua_regex|ua_contains|asn|country|header), value, action (allow|block|challenge|log), agus id. Sampla: {"type":"ua_regex","value":"/Googlebot/i","action":"log","id":"audit_googlebot"}',

	// === Body scan ===
	'BbBodyScanSkipFields'         => 'Réimseanna a scipeáil ag scánú an chorp',
	'BbBodyScanSkipFieldsInfo'     => 'Ainm réimse amháin sa líne. Scipeáltear na réimseanna liostaithe ag inspeáid SQL/XSS an chorp.',

	// === Advanced filters ===
	'BbAdvancedFilters'     => 'Scagairí casta',
	'BbDateFrom'            => 'Ó',
	'BbDateTo'              => 'Go',
	'BbJa3'                 => 'Hais JA3',
	'BbSlowOnly'            => 'Iarratais mall amháin (>1s)',

	// === Resolved workflow ===
	'BbResolvedActive'      => 'Gníomhach amháin',
	'BbResolvedOnly'        => 'Réitithe amháin',
	'BbResolvedAll'         => 'Gníomhach + réitithe',
	'BbResolved'            => 'réitithe',
	'BbActionResolve'       => 'réitigh',
	'BbActionUnresolve'     => 'díréitigh',
	'BbRowResolved'         => 'Marcáladh an iontráil logchórais mar réitithe',
	'BbRowUnresolved'       => 'Marcáladh an iontráil logchórais mar neamhréitithe',

	// === Bulk actions ===
	'BbBulkDeleteSelected'      => 'Scrios na roghnaithe',
	'BbBulkWhitelistSelected'   => 'Cuir na seoladhanna IP ar an liosta ceadaithe',
	'BbBulkResolveSelected'     => 'Marcáil mar réitithe',
	'BbBulkUnresolveSelected'   => 'Marcáil mar neamhréitithe',
	'BbBulkHint'                => 'Tick na rásaí ar dtús, ansin cliceáil gníomh.',
	'BbNoItemsSelected'         => 'Níl mír ar bith roghnaithe',
	'BbBulkDeleted'             => 'Scriosadh %1 iontráil logchórais',
	'BbBulkWhitelisted'         => 'Cuireadh %1 seoladh IP ar an liosta ceadaithe',
	'BbBulkResolved'            => 'Marcáladh %1 iontráil mar réitithe',
	'BbBulkUnresolved'          => 'Marcáladh %1 iontráil mar neamhréitithe',
	'BbMarkAll'                 => 'Marc gach rá ar an leathanach seo',
	'BbMarkNone'                => 'Dímarc gach rá',

	'BbBulkFailed'              => 'Níorbh fhéidir na rásaí roghnaithe a nuashonrú. Seiceáil an bunachar sonraí nó bain triail eile as.',
	'BbBulkWhitelistedNone'     => 'Níor cuiradh seoladh IP nua ar an liosta ceadaithe — bhí gach seoladh IP roghnaithe ar an liosta ceadaithe cheana féin.',

	// === Verified badge ===
	'BbVerified'             => 'deimhnithe',
	'BbUnverified'           => 'neamhdheimhnithe',

	// === ResultCode enum mapping (BbStatus_<code>) ===
	'BbStatus_allowed'                    => 'Iarratas ceadaithe',
	'BbStatus_blocked.bot'                => 'Bogsofta aitheanta blocáilte',
	'BbStatus_blocked.ai_crawler'         => 'Teilitimitheoir AI blocáilte',
	'BbStatus_blocked.seo_crawler'        => 'Teilitimitheoir SEO blocáilte',
	'BbStatus_blocked.malicious_ua'       => 'Gníomhaire Úsáideora dochrach',
	'BbStatus_blocked.attack_pattern'     => 'Braitead_payload ionsaithe a aimsíodh',
	'BbStatus_blocked.dnsbl'              => 'Teagmháil DNSBL',
	'BbStatus_blocked.httpbl'             => 'Teagmháil http:BL',
	'BbStatus_blocked.behavioral'         => 'Neamhghnéid iompair',
	'BbStatus_blocked.fingerprint'        => 'Méitír mhícheart',
	'BbStatus_blocked.rate_limit'         => 'Teorainn ráta sáraithe',
	'BbStatus_blocked.custom_rule'        => 'Teagmháil rial saincheaptha',
	'BbStatus_blocked.geoip'              => 'Bacú GeoIP',
	'BbStatus_blocked.residential_proxy'  => 'Seachthóir faoin gcúir tráchtála blocáilte',
	'BbStatus_challenge.required'         => 'Teastaíonn challenge',
	'BbStatus_challenge.failed'           => 'Theip ar an challenge',
	'BbStatus_error.internal'             => 'Earráid inmheánach',
	'BbStatus_error.configuration'        => 'Earráid cumraíochta',

	// === Time-window tabs ===
	'BbWindow24h' => '24 uair anuas',
	'BbWindow7d'  => '7 lá anuas',
	'BbWindow30d' => '30 lá anuas',
	'BbWindowAll' => 'Gach am',

	// === Preset dropdown ===
	'BbPresetMinimal'        => 'Íosta (réamhshocrú)',
	'BbPresetFull'           => 'Iomlán',
	'BbPresetVerifiedOnly'   => 'Deimhnithe amháin',
	'BbPresetNoAi'           => 'Gan AI',
	'BbPresetNoSeo'          => 'Gan SEO',
	'BbPresetEuOnly'         => 'AE amháin',
	'BbPresetHumanOnly'      => 'Daoine amháin',
	'BbPresetCustom'         => 'Saincheaptha',

	// === Strictness dropdown ===
	'BbStrictnessMonitorOnly' => 'Monatóir amháin',
	'BbStrictnessNormal'      => 'Normálta',
	'BbStrictnessStrict'      => 'Dian',

	// === Challenge provider dropdown ===
	'BbChallengeProviderBuiltin'   => 'Built-in (PoW)',
	'BbChallengeProviderHcaptcha'  => 'hCaptcha',
	'BbChallengeProviderRecaptcha' => 'reCAPTCHA v3',
	'BbChallengeProviderTurnstile' => 'Cloudflare Turnstile',

	// === Head Request Detection (newly translated form labels) ===
	'BbEnableHeadRequest'        => 'Cumraigh braite iarratais HEAD',
	'BbHeadRequireReferer'       => 'Éiligh Referer ar HEAD',
	'BbHeadFloodThreshold'       => 'Tairseach tuartha (in aghaidh an seisiúin)',
	'BbHeadProbeThreshold'       => 'Tairseach probeála (in aghaidh an IP / 5 nóiméad)',

	// === Asset Scraping (newly translated form labels) ===
	'BbEnableAssetScraping'        => 'Cumraigh braite scraping acmhainní',
	'BbAssetNoRefererThreshold'    => 'Tairseach gan referer (in aghaidh an IP / uair)',
	'BbAssetOnlySessionThreshold'  => 'Tairseach seisiún acmhainní amháin',
	'BbAssetPatternThreshold'      => 'Tairseach patrún seachtarach (in aghaidh an IP / 5 nóiméad)',

	// === Dynamic IP Ranges ===
	'BbEnableDynamicIpRanges' => 'Cumraigh raonta IP dinámacha',

	// === On-demand IP Refresh ===
	'BbEnableOnDemandRefresh'    => 'Cumraigh nuashonrú ar an láthair',
	'BbOnDemandRefreshInfo'      => 'Nuashonraigh carta raonta IP le linn iarratas. Úsáid é nuair nach bhfuil rochtain agat ar chrún.',
	'BbOnDemandBotIdsPlaceholder' => 'googlebot, gptbot, claude…',

	// === Fingerprint field labels ===
	'BbFpBadJa3'          => 'JA3 dona',
	'BbFpBadH2'           => 'H2 dona',
	'BbFpBotHeaderOrders' => 'Ordanna Ceanntóirí Bogsoftaí',
	'BbFpExpectedJa3'     => 'JA3 súdhaithe',

	// === Bot category list titles + hint ===
	'BbListBlocked'   => 'Blocáilte',
	'BbListChallenge' => 'Dúshlán (CAPTCHA)',
	'BbListLogOnly'   => 'Log amháin (gan enforcement)',
	'BbListAllowed'   => 'Ceadaithe go sonrach',
	'BbListHint'      => 'Gníomhartha na catagóirí sa liosta seo, gan páirt baint le réamhshocrú na catagóire.',

	// === Bot category dropdown labels (manage filter) ===
	'BbCatSearchEngine'    => 'Inneacsair Cuardaigh',
	'BbCatAiCrawler'       => 'Teilitimitheoir AI',
	'BbCatSocialCrawler'   => 'Teilitimitheoir Sóisialta',
	'BbCatSeoCrawler'      => 'Teilitimitheoir SEO',
	'BbCatArchiveCrawler'  => 'Teilitimitheoir Cartlainne',
	'BbCatMonitoring'      => 'Monatóireacht',
	'BbCatFeedReader'      => 'Léitheoirí Bráistí',
	'BbCatShoppingCrawler' => 'Teilitimitheoir Siopadóireachta',
	'BbCatCloudInfra'      => 'Infrastruchtúr Néal',
	'BbCatSecurityScanner' => 'Scanóir Slándála',
	'BbCatResidentialProxy'=> 'Seachthóir Faoin gcúir Tráchtála',
	'BbCatMalicious'       => 'Dochrach',
	'BbCatUnknown'         => 'Anaithnid',

	// === Placeholders ===
	'BbJa3Placeholder' => 'hais 32 charachtar',

	// === Summary severity group labels ===
	'BbSevAttackPatterns' => 'Patrún ionsaithe',
	'BbSevChallenges'     => 'Challenges eisiúilte',
	'BbSevPermitted'      => 'Ceadaithe',
	'BbSevErrors'         => 'Earráidí',

	// === Summary table column (was used but missing from set) ===
	'BbCategories' => 'Catagóirí',

	'BbResultBreakdown'    => 'Miondealaíocht torthaí',
	'BbBreakdownBlocked'   => 'Blocáilte',
	'BbBreakdownMonitored' => 'Monatóirithe',
	'BbBreakdownAllowed'   => 'Ceadaithe',
	'BbViewAllInLog'       => 'Féach gach rud sa log',
	'BbAllowedHintVerbose' => 'Ní thaispeántar ach cuid trácht ag dul thar, agus sin nuair a bhfuil logáil mhionsonraithe cumraithe. Cuir logging_mode=verbose ar síneadh i Settings chun feiceáil cad a bheann trí.',


// Mail queue operational messages
	'tool_mailqueue' => [
		'name' => 'Ciú ríomhphoist',
		'title' => 'Sláinte chiú an ríomhphoist',
	],
	'MailQueueCliHint' => 'Rith %1 ó cron nó systemd chun an ciú a dholamh. Díchumasaigh cur teachtaireachtaí nua leis an gciú agus seol na teachtaireachtaí carntha sula fillfidh tú ar sheachadadh sioncrónach.',
	'MailQueueAsync' => 'Seachadadh asioncrónach:',
	'MailQueueOldest' => 'An teachtaireacht is sine atá ar feitheamh (UTC):',
	'MailQueueWorkers' => 'Oibrithe',
	'MailQueueNoWorkers' => 'Níor thuairiscigh aon oibrí rith fós. Ní chruthaíonn doimhneacht an chiu léi féin go bhfuil an seachadadh sláintiúil.',
	'MailQueueWorker' => 'Oibrí',
	'MailQueueStopped' => 'Stoptha (UTC)',
	'MailQueueLastResult' => 'Toradh deireanach',
	'MailQueueRecent' => 'Teachtaireachtaí le déanaí',
	'MailQueueEmpty' => 'Tá an ciú folamh.',
	'MailQueueAttempts' => 'Iarrachtaí',
	'MailQueueErrorClass' => 'Aicme earráide',
	'MailQueueRetryNow' => 'Cuir ar ais sa chiú',
	'MailQueueRetryDone' => 'Cuireadh an teachtaireacht ar ais sa chiú. Níor seoladh aon ríomhphost ón bpainéal riaracháin.',
	'MailQueueDeleteDone' => 'Glanadh meiteashonraí na teachtaireachta sa staid dheiridh go hiomlán.',
	'MailQueueActionFailed' => 'Theip ar ghníomh an chiu toisc gur athraíodh staid na teachtaireachta nó nach bhfuil an gníomh ceadaithe.',
	'MailQueueEnable' => 'Cuir ríomhphost amach sa chiú:',
	'MailQueueEnableInfo' => 'Stóráil ríomhphost amach don oibrí CLI in ionad é a sheoladh le linn iarratais an chuairteora. Rith an t-oibrí sula gcumasaíonn tú an rogha seo.',
	'TestEmailQueued' => 'Cuireadh an ríomhphost tástála sa chiú.<br>Rith oibrí an chiu ríomhphoist chun é a sheachadadh.',
	'MassemailQueued' => 'Ríomhphost massach curtha sa chiú',
	'MailQueueDigestInterval' => 'Eatramh an choimriú faire i soicindí (0 = seachadadh láithreach):',
];
