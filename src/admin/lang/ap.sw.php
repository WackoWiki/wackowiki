<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$ap_translation = [

	'CategoryArray'		=> [
		'basics'		=> 'Vitendo vya msingi',
		'preferences'	=> 'Mapendeleo',
		'content'		=> 'Maudhui',
		'users'			=> 'Watumiaji',
		'maintenance'	=> 'Matunzo',
		'messages'		=> 'Ujumbe',
		'extension'		=> 'Upanuzi',
		'database'		=> 'Hifadhi ya Data',
	],

	// Admin panel
	'AdminPanel'				=> 'Paneli ya Kudhibiti ya Usimamizi',
	'RecoveryMode'				=> 'Hali ya Kurejesha',
	'Authorization'				=> 'Uidhinishaji',
	'AuthorizationTip'			=> 'Tafadhali weka nenosiri la usimamizi (hakikisha kwamba cookies zinaruhusiwa katika kivinjari chako).',
	'NoRecoveryPassword'		=> 'Nenosiri la usimamizi halijawekwa!',
	'NoRecoveryPasswordTip'		=> 'Kumbuka: K Absence ya nenosiri la usimamizi ni tishio la usalama! Weka hash ya nenosiri lako katika faili ya mipangilio na uendeshe programu tena.',

	'ApDevNologinBlocked'		=> 'Ufikiaji umezuiwa: AP_DEV_NOLOGIN imewashwa katika admin.php lakini ombi halikutoka kutoka localhost (127.0.0.1, ::1, au localhost). Huu ni kiashiria cha usanusi tu na lazima kuzimwa kwenye mazingira ya uzalishaji. Weka <code>AP_DEV_NOLOGIN = 0</code> katika admin.php ili kurudisha ufikiaji.',
	'ApDevNologinBlockedLog'	=> '!!! USALAMA: %1 imewashwa lakini admin.php ilifikishwa kutoka anwani isiyo ya localhost (%2). Ufikiaji wa paneli ya usimamizi umezuiwa.',

	'ErrorLoadingModule'		=> 'Hitilafu ya kupakia moduli ya usimamizi %1: haipo.',

	'ApHomePage'				=> 'Kurasa ya Mwanzo',
	'ApHomePageTip'				=> 'Fungua kurasa ya mwanzo, hutokatoka kwenye usimamizi wa mfumo',
	'ApLogOut'					=> 'Toka',
	'ApLogOutTip'				=> 'Toka kwenye usimamizi wa mfumo',

	'TimeLeft'					=> 'Muda uliobaki:  dakika %1',
	'TimeLeftInfinity'			=> 'Muda uliobaki:  %1 (hali ya usanusi)',
	'ApVersion'					=> 'toleo',

	'SiteOpen'					=> 'Fungua',
	'SiteOpened'				=> 'tovuti imefunguliwa',
	'SiteOpenedTip'				=> 'Tovuti iko wazi',
	'SiteClose'					=> 'Funga',
	'SiteClosed'				=> 'tovuti imefungwa',
	'SiteClosedTip'				=> 'Tovuti imefungwa',

	'System'					=> 'Mfumo',

	// Generic
	'Cancel'					=> 'Ghairi',
	'Add'						=> 'Ongeza',
	'Edit'						=> 'Hariri',
	'Remove'					=> 'Ondoa',
	'Enabled'					=> 'Imewashwa',
	'Disabled'					=> 'Imezimwa',
	'None'						=> 'hakuna',
	'Mandatory'					=> 'Ina lazima',
	'Admin'						=> 'Msimamizi',
	'Min'						=> 'Chini zaidi',
	'Max'						=> 'Juu zaidi',

	'MiscellaneousSection'		=> 'Mengine',
	'MainSection'				=> 'Chaguzi za Kawaida',

	'DirNotWritable'			=> 'Directory ya %1 haiyawezi kuandikwa.',
	'FileNotWritable'			=> 'Faili ya %1 haiyawezi kuandikwa.',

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
		'name'		=> 'Msingi',
		'title'		=> 'Mipangilio ya msingi',
	],

	// Config Appearance module
	'config_appearance'		=> [
		'name'		=> 'Mwonekano',
		'title'		=> 'Mipangilio ya mwonekano',
	],

	// Config Email module
	'config_email'		=> [
		'name'		=> 'Barua pepe',
		'title'		=> 'Mipangilio ya barua pepe',
	],

	// Config Syndication module
	'config_syndication'		=> [
		'name'		=> 'Usambazaji',
		'title'		=> 'Mipangilio ya usambazaji',
	],

	// Config Filter module
	'config_filter'		=> [
		'name'		=> 'Kichujio',
		'title'		=> 'Mipangilio ya kichujio',
	],

	// Config Formatter module
	'config_formatter'		=> [
		'name'		=> 'Uumbishaji',
		'title'		=> 'Chaguzi za uumbishaji',
	],

	// Config Notifications module
	'config_notifications'		=> [
		'name'		=> 'Arifa',
		'title'		=> 'Mipangilio ya arifa',
	],

	// Config Pages module
	'config_pages'		=> [
		'name'		=> 'Kurasa',
		'title'		=> 'Kurasa na vigezo vya tovuti',
	],

	// Config Permissions module
	'config_permissions'		=> [
		'name'		=> 'Ruhusa',
		'title'		=> 'Mipangilio ya ruhusa',
	],

	// Config Security module
	'config_security'		=> [
		'name'		=> 'Usalama',
		'title'		=> 'Mipangilio ya mifumo ya usalama',
	],

	// Config System module
	'config_system'		=> [
		'name'		=> 'Mfumo',
		'title'		=> 'Chaguzi za mfumo',
	],

	// Config Upload module
	'config_upload'		=> [
		'name'		=> 'Upakiaji',
		'title'		=> 'Mipangilio ya viambatisho',
	],

	// Deleted module
	'content_deleted'		=> [
		'name'		=> 'Imefutwa',
		'title'		=> 'Maudhui mpya uliofutwa',
	],

	// Menu module
	'content_menu'		=> [
		'name'		=> 'Menyu',
		'title'		=> 'Ongeza, hariri au ondoa vipengele chaguo-msiba vya menyu',
	],

	// DB Backup module
	'db_backup'		=> [
		'name'		=> 'Nakala rudufu',
		'title'		=> 'Kutengeneza nakala rudufu ya data',
	],

	// DB Repair module
	'db_repair'		=> [
		'name'		=> 'Karibu',
		'title'		=> 'Kukaribu na Kuboresha Hifadhi ya Data',
	],

	// DB Restore module
	'db_restore'		=> [
		'name'		=> 'Rejesha',
		'title'		=> 'Kurejesha data ya nakala rudufu',
	],

	// Dashboard module
	'main'		=> [
		'name'		=> 'Menyu Kuu',
		'title'		=> 'Usimamizi wa WackoWiki',
	],

	// Inconsistencies module
	'maint_inconsistencies'		=> [
		'name'		=> 'Mautifuliano',
		'title'		=> 'Kurekebisha Mautifuliano ya Data',
	],

	// Data Synchronization module
	'maint_resync'		=> [
		'name'		=> 'Usawazishaji wa Data',
		'title'		=> 'Kusawazisha data',
	],

	// Mass email module
	'massemail'		=> [
		'name'		=> 'Barua pepe nyingi',
		'title'		=> 'Barua pepe nyingi',
	],

	// System message module
	'messages'		=> [
		'name'		=> 'Ujumbe wa mfumo',
		'title'		=> 'Ujumbe wa mfumo',
	],

	// System Info module
	'system_info'		=> [
		'name'		=> 'Taarifa za Mfumo',
		'title'		=> 'Taarifa za Mfumo',
	],

	// System log module
	'system_log'		=> [
		'name'		=> 'Kumbukumbu ya Mfumo',
		'title'		=> 'Kumbukumbu ya matukio ya mfumo',
	],

	// Statistics module
	'system_statistics'		=> [
		'name'		=> 'Takwimu',
		'title'		=> 'Onyesha takwimu',
	],

	// Bad Behaviour module
	'tool_badbehaviour'		=> [
		'name'		=> 'Tabia Mbaya',
		'title'		=> 'Tabia Mbaya',
	],

	// Registration Approval module
	'user_approve'		=> [
		'name'		=> 'Idhini',
		'title'		=> 'Uidhinishaji wa usajili wa watumiaji',
	],

	// Groups module
	'user_groups'		=> [
		'name'		=> 'Makundi',
		'title'		=> 'Usimamizi wa makundi',
	],

	// User module
	'user_users'		=> [
		'name'		=> 'Watumiaji',
		'title'		=> 'Usimamizi wa watumiaji',
	],

	// Main module
	'MainNote'					=> 'Kumbuka: Inapendekezwa ufikiaji wa tovuti uzuiwe kwa muda ili kufanya matunzo ya usimamizi.',

	'PurgeSessions'				=> 'Futa Kabisa',
	'PurgeSessionsTip'			=> 'Futa kabisa sesa zote',
	'PurgeSessionsConfirm'		=> 'Je, una uhakikiko unataka kufuta kabisa sesa zote? Hii itawatoka watumiaji wote.',
	'PurgeSessionsExplain'		=> 'Futa kabisa sesa zote. Hii itawatoka watumiaji wote kwa kukata majedwali ya auth_token.',
	'PurgeSessionsDone'			=> 'Sesa zimefutwa kabisa kwa mafanikio.',

	// Basic settings
	'BasicSettingsInfo'			=> '',
	'BasicSettingsUpdated'		=> 'Mipangilio ya msingi imesasishwa',
	'LogBasicSettingsUpdated'	=> 'Mipangilio ya msingi imesasishwa',

	'SiteName'					=> 'Jina la tovuti:',
	'SiteNameInfo'				=> 'Kichwa cha tovuti hii. Kinajitokeza kwenye kichwa cha kivinjari, kichwa cha mandhari, arifa za barua pepe, n.k.',
	'SiteDesc'					=> 'Maelezo ya tovuti:',
	'SiteDescInfo'				=> 'Ongezeko kwenye kichwa cha tovuti kinachojitokeza kwenye kichwa cha kurasa. Huelezea, kwa maneno machache, mada ya tovuti hii.',
	'AdminName'					=> 'Msimamizi wa tovuti:',
	'AdminNameInfo'				=> 'Jina la mtumiaji la mtu anayehusika na usaidizi wa jumla wa tovuti. Jina hili halitumiki kubainisha haki za ufikiaji, lakini inaudhahili liwe sawa na jina la msimamizi mkuu wa tovuti.',

	'LanguageSection'			=> 'Lugha',
	'DefaultLanguage'			=> 'Lugha chaguo-msiba:',
	'DefaultLanguageInfo'		=> 'Inabainisha lugha ya ujumbe unaoonyeshwa kwa wageni walioregistreshwa, pamoja na mipangilio ya eneo.',
	'MultiLanguage'				=> 'Msaada wa lugha nyingi:',
	'MultiLanguageInfo'			=> 'Wezesha uwezo wa kuchagua lugha kurasa kwa kurasa.',
	'AllowedLanguages'			=> 'Lugha zinazoruhusiwa:',
	'AllowedLanguagesInfo'		=> 'Inapendekezwa uchague tu seti ya lugha unazotaka kuzitumia, vinginevyo lugha zote zinachaguliwa.',

	'CommentSection'			=> 'Hoja',
	'AllowComments'				=> 'Ruhusu hoja:',
	'AllowCommentsInfo'			=> 'Wezesha hoja kwa wageni au watumiaji walioregistreshwa pekee, au uzime kwenye tovuti nzima.',
	'SortingComments'			=> 'Kupanga hoja:',
	'SortingCommentsInfo'		=> 'Badilisha mpangilio wa hoja za kurasa zinaposhoweshwa, aidha hoja ya mwisho au ya awali ikiwa juu.',
	'CommentsOffset'			=> 'Kurasa ya hoja:',
	'CommentsOffsetInfo'		=> 'Kurasa ya hoja ya kuonyesha kwa chaguo-msiba',

	'ToolbarSection'			=> 'Baraza ya zana',
	'CommentsPanel'				=> 'Paneli ya hoja:',
	'CommentsPanelInfo'			=> 'Mwonekano chaguo-msiba wa hoja kwenye sehemu ya chini ya kurasa.',
	'FilePanel'					=> 'Paneli ya faili:',
	'FilePanelInfo'				=> 'Mwonekano chaguo-msiba wa viambatisho kwenye sehemu ya chini ya kurasa.',
	'TagsPanel'					=> 'Paneli ya alama:',
	'TagsPanelInfo'				=> 'Mwonekano chaguo-msiba wa paneli ya alama kwenye sehemu ya chini ya kurasa.',

	'NavigationSection'			=> 'Urambazaji',
	'ShowPermalink'				=> 'Onyesha kiungo cha kudumu:',
	'ShowPermalinkInfo'			=> 'Mwonekano chaguo-msiba wa kiungo cha kudumu kwa toleo la sasa la kurasa.',
	'TocPanel'					=> 'Paneli ya yaliomo:',
	'TocPanelInfo'				=> 'Mwonekano chaguo-msiba wa paneli ya yaliomo ya kurasa (inaweza kuhitaji msaada katika templete).',
	'SectionsPanel'				=> 'Paneli ya sehemu:',
	'SectionsPanelInfo'			=> 'Kwa chaguo-msiba, onyesha paneli ya kurasa zilizo karibu (inahitaji msaada katika templete).',
	'DisplayingSections'		=> 'Kuoonyesha sehemu:',
	'DisplayingSectionsInfo'	=> 'Chaguo lililotangulia likiwa limewashwa, je, lonyeshe kurasa ndogo tu za kurasa (<em>chini</em>), jirani tu (<em>juu</em>>, zote mbili, au nyingine (<em>miti</em>).',
	'MenuItems'					=> 'Vipengele vya menyu:',
	'MenuItemsInfo'				=> 'Idadi chaguo-msiba ya vipengele vya menyu vinavyoonyeshwa (inaweza kuhitaji msaada katika templete).',

	'HandlerSection'			=> 'Washughulizi',
	'HideRevisions'				=> 'Ficha mapokeo:',
	'HideRevisionsInfo'			=> 'Mwonekano chaguo-msiba wa mapokeo ya kurasa.',
	'AttachmentHandler'			=> 'Wezesha washughulizi wa viambatisho:',
	'AttachmentHandlerInfo'		=> 'Inaruhusu kuonyesha washughulizi wa viambatisho.',
	'SourceHandler'				=> 'Wezesha washughulizi wa msimbo:',
	'SourceHandlerInfo'			=> 'Inaruhusu kuonyesha washughulizi wa msimbo.',
	'ExportHandler'				=> 'Wezesha washughulizi wa uhamishaji wa XML:',
	'ExportHandlerInfo'			=> 'Inaruhusu kuonyesha washughulizi wa uhamishaji wa XML.',

	'DiffModeSection'			=> 'Hali za Tofauti',
	'DefaultDiffModeSetting'	=> 'Hali chaguo-msiba ya tofauti:',
	'DefaultDiffModeSettingInfo'=> 'Hali ya tofauti iliyochaguliwa awali.',
	'AllowedDiffMode'			=> 'Hali za tofauti zinazoruhusiwa:',
	'AllowedDiffModeInfo'		=> 'Inapendekezwa uchague tu seti ya hali za tofauti unazotaka kuzitumia, vinginevyo hali zote za tofauti zinachaguliwa.',
	'NotifyDiffMode'			=> 'Hali ya tofauti kwa arifa:',
	'NotifyDiffModeInfo'		=> 'Hali ya tofauti inayotumika kwa arifa katika mwili wa barua pepe.',

	'EditingSection'			=> 'Uhariri',
	'EditSummary'				=> 'Muhtasari wa mabadiliko:',
	'EditSummaryInfo'			=> 'Inaonyesha muhtasari wa mabadiliko katika hali ya uhariri.',
	'MinorEdit'					=> 'Mabadiliko madogo:',
	'MinorEditInfo'				=> 'Inawezesha chaguo la mabadiliko madogo katika hali ya uhariri.',
	'SectionEdit'				=> 'Uhariri wa sehemu:',
	'SectionEditInfo'			=> 'Inawezesha uhariri wa sehemu moja tu ya kurasa.',
	'ReviewSettings'			=> 'Ukaguzi:',
	'ReviewSettingsInfo'		=> 'Inawezesha chaguo la ukaguzi katika hali ya uhariri.',
	'PublishAnonymously'		=> 'Ruhusu kuchapisha bila jina:',
	'PublishAnonymouslyInfo'	=> 'Ruhusu watumiaji kuchapisha bila jina (ili kuficha jina).',

	'DefaultRenameRedirect'		=> 'Unapobadilisha jina, unda kiungo cha kuelekeza:',
	'DefaultRenameRedirectInfo'	=> 'Kwa chaguo-msiba, toa njia ya kuweka kiungo cha kuelekeza kwenye anwani ya awali ya kurasa inayobadilishwa jina.',
	'StoreDeletedPages'			=> 'Weka kurasa zilizofutwa:',
	'StoreDeletedPagesInfo'		=> 'Unapofuta kurasa, hoja au faili, inaweka kuwekwa kwenye sehemu maalum, ambapo itapatikana kwa ukaguzi na kurejeshwa kwa muda fulani (kama ilivyoelezwa hapa chini).',
	'KeepDeletedTime'			=> 'Muda wa kuhifadhi kurasa zilizofutwa:',
	'KeepDeletedTimeInfo'		=> 'Kipindi kwa siku. Kuna maana tu pamoja na chaguo lililotangulia. Tumia sifuri ili kuhakikisha kuwa vitu vyote havifutwi kabisa (katika hali hiyo msimamizi anaweza kufuta "gare" kwa mkono).',
	'PagesPurgeTime'			=> 'Muda wa kuhifadhi mapokeo ya kurasa:',
	'PagesPurgeTimeInfo'		=> 'Hufuta kiotomatiki matoleo ya zamani ndani ya idadi maalum ya siku. Ukiingia sifuri, matoleo ya zamani hayataondolewa.',
	'EnableReferrers'			=> 'Wezesha wanaorejelea:',
	'EnableReferrersInfo'		=> 'Inaruhusu kutengenezwa na kuonyeshwa kwa wanaorejelea wa nje.',
	'ReferrersPurgeTime'		=> 'Muda wa kuhifadhi wanaorejelea:',
	'ReferrersPurgeTimeInfo'	=> 'Weka historia ya kurasa za nje zinazorejelea si zaidi ya idadi maalum ya siku. Tumia sifuri ili kuhakikisha kuwa wanaorejelea hawafutwi kabisa (lakini kwa tovuti inayo vizuri sana, hii inaweza kusababisha kuzidisha kihifadhi cha data).',
	'EnableCounters'			=> 'Vihesabu vya mionekano:',
	'EnableCountersInfo'		=> 'Inaruhusu vihesabu vya mionekano kwa kila kurasa na inawezesha kuonyesha takwimu rahisi. Mionekano ya mmiliki wa kurasa haihesabiwi.',

	// Syndication settings
	'SyndicationSettingsInfo'		=> 'Dhibiti mipangilio chaguo-msiba ya usambazaji wa wavuti ya tovuti yako.',
	'SyndicationSettingsUpdated'	=> 'Mipangilio ya usambazaji imesasishwa.',

	'FeedsSection'				=> 'Feed',
	'EnableFeeds'				=> 'Wezesha feed:',
	'EnableFeedsInfo'			=> 'Inawasha au kuzima feed za RSS kwenye wiki nzima.',
	'XmlChangeLink'				=> 'Hali ya kiungo cha feed ya mabadiliko:',
	'XmlChangeLinkInfo'			=> 'Inabainisha viungo vya vipengele vya feed ya mabadiliko ya XML vinapelekea wapi.',
	'XmlChangeLinkMode'			=> [
		'1'		=> 'mwonekano wa tofauti',
		'2'		=> 'kurasa iliyobadilishwa',
		'3'		=> 'orodha ya mapokeo',
		'4'		=> 'kurasa ya sasa',
	],

	'XmlSitemap'				=> 'Sitemap ya XML:',
	'XmlSitemapInfo'			=> 'Inatengeneza faili ya XML yenye jina %1 ndani ya folda ya xml. Unaweza kuongeza njia ya sitemap kwenye faili ya robots.txt kwenye directory yako kuu kama ifuatayo:',
	'XmlSitemapGz'				=> 'Ucompression wa sitemap ya XML:',
	'XmlSitemapGzInfo'			=> 'Ukiwa unataka, unaweza kuchakata faili yako ya maandishi ya sitemap kwa kutumia gzip ili kupunguza mahitaji yako ya bandwidth.',
	'XmlSitemapTime'			=> 'Muda wa kutengeneza sitemap ya XML:',
	'XmlSitemapTimeInfo'		=> 'Inatengeneza sitemap mara moja kwa idadi maalum ya siku. Weka sifuri ili kuitengeneza kwenye kila mabadiliko ya kurasa.',

	'SearchSection'				=> 'Utafutaji',
	'OpenSearch'				=> 'OpenSearch:',
	'OpenSearchInfo'			=> 'Inatengeneza faili ya maelezo ya OpenSearch kwenye folda ya XML na inawezesha ugunduzi wa kiplugin cha utafutaji katika kichwa cha HTML.',
	'SearchEngineVisibility'	=> 'Zuia injini za utafutaji (mwonekano kwa injini za utafutaji):',
	'SearchEngineVisibilityInfo'=> 'Zuia injini za utafutaji, lakini ruhusu wageni wa kawaida. Inazungusha mipangilio ya kurasa. <br>Inaomba injini za utafutaji zisiongezwe kwenye k indexes za tovuti hii. Ni jukumu la injini za utafutaji kuzingatia ombi hili.',



	// Appearance settings
	'AppearanceSettingsInfo'	=> 'Dhibiti mipangilio chaguo-msiba ya mwonekano wa tovuti yako.',
	'AppearanceSettingsUpdated'	=> 'Mipangilio ya mwonekano imesasishwa.',

	'LogoOff'					=> 'Imezimwa',
	'LogoOnly'					=> 'nembo',
	'LogoAndTitle'				=> 'nembo na kichwa',

	'LogoSection'				=> 'Nembo',
	'SiteLogo'					=> 'Nembo ya tovuti:',
	'SiteLogoInfo'				=> 'Nembo yako kwa kawaida huonekana kwenye kona ya juu-kushoto ya programu. Ukubwa wa kina ni 2 MiB. Vipimo bora ni pikseli 255 upana kwa pikseli 55 urefu.',
	'LogoDimensions'			=> 'Vipimo vya nembo:',
	'LogoDimensionsInfo'		=> 'Upana na urefu wa nembo inayoonyeshwa.',
	'LogoDisplayMode'			=> 'Hali ya kuonyesha nembo:',
	'LogoDisplayModeInfo'		=> 'Inabainisha mwonekano wa nembo. Chaguo-msiba ni imezimwa.',

	'FaviconSection'			=> 'Favicon',
	'SiteFavicon'				=> 'Favicon ya tovuti:',
	'SiteFaviconInfo'			=> 'Aikoni yako ya njia ya mkato au favicon huonyeshwa kwenye mstari wa anwani, kichupo na vikonyo vya vivinjari vingi. Hii itafuta favicon ya mandhari yako.',
	'SiteFaviconTooBig'			=> 'Favicon ni kubwa kuliko 64 × 64 px.',
	'ThemeColor'				=> 'Rangi ya mandhari kwa mstari wa anwani:',
	'ThemeColorInfo'			=> 'Kivinjari kitapangilia rangi ya mstari wa anwani wa kila kurasa kulingana na rangi ya CSS iliyotolewa.',
	'ColorScheme'				=> 'Mpangilio wa rangi:',
	'ColorSchemeInfo'			=> 'Mpangilio wa rangi wa wiki. Wageni na watumizi wapya huona mpangilio huu; watumizi waliosajiliwa wanaweza kubadilisha katika mipangilio yao.',
	'ColorSchemeAuto'			=> 'Moja kwa moja (mfumo)',
	'ColorSchemeLight'			=> 'Nyeupe',
	'ColorSchemeDark'			=> 'Nyeusi',

	'LayoutSection'				=> 'Mpangilio',
	'Theme'						=> 'Mandhari:',
	'ThemeInfo'					=> 'Templete ya muundo ambayo tovuti inatumia kwa chaguo-msiba.',
	'ResetUserTheme'			=> 'Weka upya mandhari za watumiaji wote:',
	'ResetUserThemeInfo'		=> 'Inaweka upya mandhari za watumiaji wote. Onyo: Kitendo hiki kinarejesha mandhari zote zilizochaguliwa na watumiaji kuwa mandhari chaguo-msiba ya kimyoote.',
	'SetBackUserTheme'			=> 'Rejesha mandhari za watumiaji wote kuwa mandhari ya %1.',
	'ThemesAllowed'				=> 'Mandhari zinazoruhusiwa:',
	'ThemesAllowedInfo'			=> 'Chagua mandhari zinazoruhusiwa, ambazo mtumiaji anaweza kuchagua; vinginevyo, mandhari zote zinapatikana zinaruhusiwa.',
	'ThemesPerPage'				=> 'Mandhari kwa kila kurasa:',
	'ThemesPerPageInfo'			=> 'Ruhusu mandhari kwa kila kurasa, ambayo mmiliki wa kurasa anaweza kuchagua kupitia sifa za kurasa.',


	'StickyRails'				=> 'Paneli za pembe za kudumu:',
	'StickyRailsInfo'			=> 'Thibiti ya kawaida ya wiki kwa mwanzo wa kurasa kushoto na yaliyomo kulia. Watumizi walioingia wanaweza kubadilisha hii katika Mipangilio ya mtumizi → Usanidi.',

	'StickyRailMode'			=> 'Hali ya mpangilio wa paneli:',
	'StickyRailModeInfo'		=> 'Jinsi paneli zinavyokaa kuhusu safu kuu ya maudhui.',
	'StickyRailModeAuto'		=> 'Moja kwa moja',
	'StickyRailModeOutside'		=> 'Nje ya safu',
	'StickyRailModeInside'		=> 'Ndani ya safu',

	'StickyRailWidth'			=> 'Upana wa paneli:',
	'StickyRailWidthInfo'		=> 'Upana wa kila paneli ya pembe kwa pikseli (kwa wiki nzima; hawezi kubadilishwa kwa mtumizi mmoja).',

	'StickyToc'					=> 'Yaliyomo:',
	'StickyTocInfo'				=> 'Thibiti ya kawaida ya yaliyomo la kudumu kulia.',
	'StickyTocEnable'			=> 'Iwashwe kwa chaguo-msingi',
	'StickyTocComments'			=> 'Jumuisha majina ya maoni',
	'StickyTocNeighbours'		=> 'Maingizo yanayoonekana:',
	'StickyTocNeighboursTip'	=> '(0 = onyesha yote)',
	'StickyTocMin'				=> 'Idadi ya chini ya majina kabla ya kuonyesha:',

	'StickyTree'				=> 'Mwanzo wa kurasa:',
	'StickyTreeInfo'			=> 'Thibiti ya kawaida ya mwanzo wa kurasa wa kudumu kushoto.',
	'StickyTreeEnable'			=> 'Iwashwe kwa chaguo-msingi',
	'StickyTreeParent'			=> 'Onyesha kurasa ya mzazi',
	'StickyTreeSiblings'		=> 'Onyesha kurasa za ndugu',
	'StickyTreeChildren'		=> 'Onyesha kurasa za mtoto',
	'StickyTreeAncestors'		=> 'Onyesha njia ya kurasa za wa zamani',
	'StickyTreeDepth'			=> 'Kina cha kurasa za mtoto:',


	// System settings
	'SystemSettingsInfo'		=> 'Kundi la vigezo vinavyowajibika kwa kurekebisha kwa uangalifu tovuti. Usibadilishe hadi uhakikishe matokeo yake.',
	'SystemSettingsUpdated'		=> 'Mipangilio ya mfumo imesasishwa',

	'DebugModeSection'			=> 'Hali ya Uchunguzi',
	'DebugMode'					=> 'Hali ya uchunguzi:',
	'DebugModeInfo'				=> 'Inachakata na kuonyesha data ya telemetry kuhusu muda wa utekelezaji wa programu. Tahadhari: Hali ya maelezo kamili inaweka mahitaji makubwa kwa kumbukumbu iliyotengwa, hasa kwa shughuli zinazotumia rasilimali nyingi, kama nakala rudufu na urejesho wa hifadhi ya data.',
	'DebugModes'	=> [
		'0'		=> 'uchunguzi umezimwa',
		'1'		=> 'muda wa utekelezaji wa jumla pekee',
		'2'		=> 'wakati kamili',
		'3'		=> 'maelezo kamili (DBMS, kache, n.k.)',
	],
	'DebugSqlThreshold'			=> 'Kizingiti cha utendaji wa RDBMS:',
	'DebugSqlThresholdInfo'		=> 'Katika hali ya uchunguzi kamili, ripoti tu hoja zinazochukua muda mrefu kuliko idadi maalum ya sekunde.',
	'DebugAdminOnly'			=> 'Uchunguzi wa faragha:',
	'DebugAdminOnlyInfo'		=> 'Onyesha data ya uchunguzi wa programu (na DBMS) kwa msimamizi pekee.',

	'CachingSection'			=> 'Chaguzi za Kache',
	'Cache'						=> 'Kache ya kurasa zilizosanuliwa:',
	'CacheInfo'					=> 'Hifadhi kurasa zilizosanuliwa kwenye kache ya ndani ili kuisogeza mbele kuanzishwa. Inatumika kwa wageni walioregistreshwa pekee.',
	'CacheTtl'					=> 'Muda wa kuishi wa kurasa zilizopo kwenye kache:',
	'CacheTtlInfo'				=> 'Kache ya kurasa si zaidi ya idadi maalum ya sekunde.',
	'CacheSql'					=> 'Kache ya hoja za DBMS:',
	'CacheSqlInfo'				=> 'Inadhibiti kache ya ndani ya matokeo ya hoja fulani za SQL zinazohusiana na rasilimali.',
	'CacheSqlTtl'				=> 'Muda wa kuishi wa kache ya hoja za SQL:',
	'CacheSqlTtlInfo'			=> 'Matokeo ya hoja za SQL hayatakiwe kwenye kache zaidi ya idadi maalum ya sekunde. Thamani zilizo kubwa kuliko 1200 hazitakiwi.',

	'LogSection'				=> 'Mipangilio ya Kumbukumbu',
	'LogLevelUsage'				=> 'Tumia kumbukumbu:',
	'LogLevelUsageInfo'			=> 'Kipaumbele cha chini cha matukio yanayorekodiwa kwenye kumbukumbu.',
	'LogThresholds'	=> [
		'0'		=> 'hifadhi kumbukumbu',
		'1'		=> 'kwa kiwango cha muhtasari pekee',
		'2'		=> 'kuanzia kiwango cha juu zaidi',
		'3'		=> 'kuanzia kiwango cha juu',
		'4'		=> 'kwa wastani',
		'5'		=> 'kuanzia kiwango cha chini',
		'6'		=> 'kiwango cha chini kabisa',
		'7'		=> 'rekodi yote',
	],
	'LogDefaultShow'			=> 'Hali ya kuonyesha kumbukumbu:',
	'LogDefaultShowInfo'		=> 'Matukio ya kipaumbele cha chini yanayoonyeshwa kwenye kumbukumbu kwa chaguo-msiba.',
	'LogModes'	=> [
		'1'		=> 'kiwango cha muhtasari pekee',
		'2'		=> 'kuanzia kiwango cha juu zaidi',
		'3'		=> 'kuanzia kiwango cha juu',
		'4'		=> 'wastani',
		'5'		=> 'kuanzia kiwango cha chini',
		'6'		=> 'kuanzia kiwango cha chini kabisa',
		'7'		=> 'onyesha yote',
	],
	'LogPurgeTime'				=> 'Muda wa kuhifadhi kumbukumbu:',
	'LogPurgeTimeInfo'			=> 'Ondoa kumbukumbu ya matukio baada ya idadi maalum ya siku.',

	'PrivacySection'			=> 'Faragha',
	'AnonymizeIp'				=> 'Ficha anwani za IP za watumiaji:',
	'AnonymizeIpInfo'			=> 'Ficha anwani za IP pale inapowekana (yaani, kurasa, toleo au wanaorejelea).',

	'ReverseProxySection'		=> 'Proxy ya Kujitengua',
	'ReverseProxy'				=> 'Tumia proxy ya kujitengua:',
	'ReverseProxyInfo'			=> 'Washa mpangilio huu ili kubainisha anwani sahihi ya IP ya mteja wa mbali kwa kuchunguza taarifa zilizohifadhiwa katika kichwa cha X-Forwarded-For. Kichwa cha X-Forwarded-For ni njia kawaida ya kubainisha mifumo ya wateja wanajiunganisha kupitia seva ya proxy ya kujitengua, kama Squid au Pound. Seva za proxy za kujitengua hutumika mara nyingi kuongeza utendaji wa tovuti zenye wageni wengi na zinaweza kutoa manufaa mengine kama kache ya tovuti, usalama au usafi wa data. Ikiwa ufunguzi huu wa WackoWiki unafanya kazi nyuma ya proxy ya kujitengua, mpangilio huu unapaswa kuwashwa ili taarifa sahihi ya anwani ya IP kukamatwa katika mifumo ya usimamizi wa sesa, kumbukumbu, takwimu na ufikiaji ya WackoWiki; ikiwa huna uhakikiko kuhusu mpangilio huu, huna proxy ya kujitengua, au WackoWiki inafanya kazi katika mazingira ya hosting pamoja, mpangilio huu unapaswa kubaki umezimwa.',
	'ReverseProxyHeader'		=> 'Kichwa cha proxy ya kujitengua:',
	'ReverseProxyHeaderInfo'	=> 'Weka thamani hii ikiwa seva yako ya proxy inatuma IP ya mteja katika kichwa
	kingine cha X-Forwarded-For. Kichwa cha "X-Forwarded-For" ni orodha ya anwani za IP zilizotenguliwa kwa koma; ya pekee ya mwisho (kushoto) itatumiwa.',
	'ReverseProxyAddresses'		=> 'reverse_proxy hukubali orodha ya anwani za IP:',
	'ReverseProxyAddressesInfo'	=> 'Kila kipengee cha orodha hii ni anwani ya IP ya mojawapo ya proxy zako za kujitengua. Ukitumia orodha hii, WackoWiki itaamini taarifa zilizohifadhiwa
	kwenye kichwa cha X-Forwarded-For tu ikiwa anwani ya IP ya mbali ni mojawapo ya hizi, yaani, ombi limefika
	kwenye seva ya wavuti kutoka mojawapo ya proxy zako za kujitengua. Vinginevyo, mteja anaweza kunganisha
	moja kwa moja kwenye seva yako ya wavuti kwa kudanganya kichwa cha X-Forwarded-For.',

	'SessionSection'				=> 'Usimamizi wa Sesa',
	'SessionStorage'				=> 'Mahali ya kuhifadhi sesa:',
	'SessionStorageInfo'			=> 'Chaguo hili linaeleza mahali data ya sesa inapohifadhiwa. Kwa chaguo-msiba, uhifadhi wa sesa kwa faili au kwa hifadhi ya data huchaguliwa.',
	'SessionModes'	=> [
		'1'		=> 'Faili',
		'2'		=> 'Hifadhi ya Data',
	],
	'SessionNotice'					=> 'Taarifa ya kutomatika kwa sesa:',
	'SessionNoticeInfo'				=> 'Inaeleza sababu ya kusitishwa kwa sesa.',
	'LoginNotice'					=> 'Taarifa ya kuingia:',
	'LoginNoticeInfo'				=> 'Inaonyesha taarifa ya kuingia.',

	'RewriteMode'					=> 'Tumia <code>mod_rewrite</code>:',
	'RewriteModeInfo'				=> 'Ikiwa seva yako ya wavuti inaunga mkono mpango huu, washa ili "kupendeza" URL za kurasa.<br>
	<span class="cite">Thamani hii inaweza kubadilishwa na darasa la Settings wakati wa utekelezaji, bila kujali ikiwa imezimwa, ikiwa HTTP_MOD_REWRITE iko wazi.',

	// Permissions settings
	'PermissionsSettingsInfo'		=> 'Vigezo vinavyowajibika kwa udhibiti wa ufikiaji na ruhusa.',
	'PermissionsSettingsUpdated'	=> 'Mipangilio ya ruhusa imesasishwa',

	'PermissionsSection'		=> 'Haki na privileges',
	'ReadRights'				=> 'Haki ya kusoma kwa chaguo-msiba:',
	'ReadRightsInfo'			=> 'Inapatikana kwa chaguo-msiba kwa kurasa za mzizi zilizoundwa, pamoja na kurasa ambazo ACL za mzazi hazihitajiki kuwa zimefafanywa.',
	'WriteRights'				=> 'Haki ya kuandika kwa chaguo-msiba:',
	'WriteRightsInfo'			=> 'Inapatikana kwa chaguo-msiba kwa kurasa za mzizi zilizoundwa, pamoja na kurasa ambazo ACL za mzazi hazihitajiki kuwa zimefafanywa.',
	'CommentRights'				=> 'Haki ya kuchapa hoja kwa chaguo-msiba:',
	'CommentRightsInfo'			=> 'Inapatikana kwa chaguo-msiba kwa kurasa za mzizi zilizoundwa, pamoja na kurasa ambazo ACL za mzazi hazihitajiki kuwa zimefafanywa.',
	'CreateRights'				=> 'Haki ya kutengeneza kurasa ndogo kwa chaguo-msiba:',
	'CreateRightsInfo'			=> 'Inapatikana kwa chaguo-msiba kwa kurasa ndogo zilizoundwa.',
	'UploadRights'				=> 'Haki ya kupakia kwa chaguo-msiba:',
	'UploadRightsInfo'			=> 'Ruhusa za upakiaji chaguo-msiba.',
	'RenameRights'				=> 'Haki ya kubadilisha jina (kuhamisha) kurasa:',
	'RenameRightsInfo'			=> 'Orodha ya ruhusa za kubadilisha jina (kuhamisha) kurasa bila kizuizi.',

	'LockAcl'					=> 'Fungua ACL zote kwa hali ya kusoma pekee:',
	'LockAclInfo'				=> '<span class="cite">Inaandika upya mipangilio ya ACL kwa kurasa zote ili kuwa ya kusoma pekee.</span><br>Hii inaweza kuwa yenye manufaa ikiwa mradi umemalizwa, unataka kufunga uhariri kwa muda fulani kwa sababu za usalama, au kama jibu la dharura kwa udhaifu au hatari.',
	'HideLocked'				=> 'Ficha kurasa zisizopatikana:',
	'HideLockedInfo'			=> 'Ikiwa mtumiaji hana ruhusa ya kusoma kurasa, ficha hiyo kwenye orodha tofauti za kurasa (hata hivyo kiungo kilichowekwa kwenye maandishi bado kitaonekana).',
	'RemoveOnlyAdmins'			=> 'Wasimamizi pekee wanaweza kufuta kurasa:',
	'RemoveOnlyAdminsInfo'		=> 'Kukataa kila mtu isipokuwa wasimamizi, uwezo wa kufuta kurasa. Kizuizi cha kwanza kinahusu wamiliki wa kurasa za kawaida.',
	'OwnersRemoveComments'		=> 'Wamiliki wa kurasa wanaweza kufuta hoja:',
	'OwnersRemoveCommentsInfo'	=> 'Ruhusu wamiliki wa kurasa kusimamiza hoja kwenye kurasa zao.',
	'OwnersEditCategories'		=> 'Wamiliki wanaweza kuhariri makundi ya kurasa:',
	'OwnersEditCategoriesInfo'	=> 'Ruhusu wamiliki kubadilisha orodha ya makundi ya kurasa za tovuti yako (kuongeza maneno, kufuta maneno), inayotolewa kwa kurasa.',
	'TermHumanModeration'		=> 'Muda wa kumaliza usimamizi wa binadamu:',
	'TermHumanModerationInfo'	=> 'Wasimamizi wanaweza kuhariri hoja tu kama zilizoundwa si zaidi ya idadi hii ya siku (kizuizi hiki hakihusu hoja ya mwisho katika mada).',

	'UserCanDeleteAccount'		=> 'Ruhusu watumiaji kufuta akaunti zao',

	// Security settings
	'SecuritySettingsInfo'		=> 'Vigezo vinavyowajibika kwa usalama wa jumla wa jukwaa, vizuizi vya usalama na mifumo ya ziada ya usalama.',
	'SecuritySettingsUpdated'	=> 'Mipangilio ya usalama imesasishwa',

	'AllowRegistration'			=> 'Jisajili mtandaoni:',
	'AllowRegistrationInfo'		=> 'Fungua usajili wa watumiaji. Kuzimwa kwa chaguo hili kutazuia usajili wa uhuru, hata hivyo, msimamizi wa tovuti bado ataweza kusajili watumiaji.',
	'ApproveNewUser'			=> 'Idhini watumiaji wapya:',
	'ApproveNewUserInfo'		=> 'Inaruhusu wasimamizi kuidhinisha watumiaji baada ya kujisajili. Watumiaji walioidhinishwa pekee ndio wanaoruhusiwa kuingia kwenye tovuti.',
	'PersistentCookies'			=> 'Cookies zinazoendelea:',
	'PersistentCookiesInfo'		=> 'Ruhusu cookies zinazoendelea.',
	'DisableWikiName'			=> 'Zima WikiName:',
	'DisableWikiNameInfo'		=> 'Zima matumizi ya lazima ya WikiName kwa watumiaji. Inaruhusu usajili wa watumiaji kwa majina ya kawaida badala ya majina yaliyoforcelwa kuwa ya CamelCase (yaani, JinaJinafamilia).',
	'UsernameLength'			=> 'Urefu wa jina la mtumiaji:',
	'UsernameLengthInfo'		=> 'Idadi ya chini na ya juu ya herufi katika majina ya watumiaji.',

	'EmailSection'				=> 'Barua pepe',
	'AllowEmailReuse'			=> 'Ruhusu matumizi tena ya anwani ya barua pepe:',
	'AllowEmailReuseInfo'		=> 'Watumiaji tofauti wanaweza kujisajili kwa anwani ile ile ya barua pepe.',
	'EmailConfirmation'			=> 'Lazima uthibitishe barua pepe:',
	'EmailConfirmationInfo'		=> 'Inahitaji mtumiaji athibitishe anwani yake ya barua pepe kabla ya kuingia.',
	'AllowedEmailDomains'		=> 'Maeneo ya barua pepe yanayoruhusiwa:',
	'AllowedEmailDomainsInfo'	=> 'Maeneo ya barua pepe yaliyotenguliwa kwa koma, kwa mfano <code>example.com, local.lan</code> n.k. Ikiwa hayajawekwa, maeneo yote ya barua pepe yanoruhusiwa.',
	'ForbiddenEmailDomains'		=> 'Maeneo ya barua pepe yaliyozuiwa:',
	'ForbiddenEmailDomainsInfo'	=> 'Maeneo ya barua pepe yaliyozuiwa yaliyotenguliwa kwa koma, kwa mfano <code>example.com, local.lan</code> n.k. Inafanya kazi tu ikiwa orodha ya maeneo ya barua pepe yanayoruhusiwa ni tupu.',

	'CaptchaSection'			=> 'CAPTCHA',
	'EnableCaptcha'				=> 'Wezesha captcha:',
	'EnableCaptchaInfo'			=> 'Ikiwa imewashwa, captcha itaonyeshwa katika hali zifuatazo, au ikiwa kizingiti cha usalama kimefikwa.',
	'CaptchaComment'			=> 'Hoja mpya:',
	'CaptchaCommentInfo'		=> 'Kama ulinzi dhidi ya spam, watumiaji walioregistreshwa lazima kamilisha captcha kabla ya hoja kuchapishwa.',
	'CaptchaPage'				=> 'Kurasa mpya:',
	'CaptchaPageInfo'			=> 'Kama ulinzi dhidi ya spam, watumiaji walioregistreshwa lazima kamilisha captcha kabla ya kutengeneza kurasa mpya.',
	'CaptchaEdit'				=> 'Kuhariri kurasa:',
	'CaptchaEditInfo'			=> 'Kama ulinzi dhidi ya spam, watumiaji walioregistreshwa lazima kamilisha captcha kabla ya kuhariri kurasa.',
	'CaptchaRegistration'		=> 'Usajili:',
	'CaptchaRegistrationInfo'	=> 'Kama ulinzi dhidi ya spam, watumiaji walioregistreshwa lazima kamilisha captcha kabla ya kujisajili.',

	'TlsSection'				=> 'Mipangilio ya TLS',
	'TlsConnection'				=> 'Muunganisho wa TLS:',
	'TlsConnectionInfo'			=> 'Tumia muunganisho uliolindwa kwa TLS. <span class="cite">Washa cheti cha TLS kilichohitajika na kilichosakinishwa awali kwenye seva, vinginevyo utapoteza ufikiaji wa paneli ya usimamizi!</span><br>Pia inaamua ikiwa kiashiria cha Secure cha Cookie kinASETwa: kiashiria cha <code>secure</code> kinabainisha ikiwa cookies zinapaswa kutumwa tu kupitia muunganisho salama.',
	'TlsImplicit'				=> 'Lazima iwe TLS:',
	'TlsImplicitInfo'			=> 'Inafanya mteja aanushe kwa moja kwa moja kutoka HTTP hadi HTTPS. Ikiwa chaguo limezimwa, mteja anaweza kuvinjari tovuti kupitia kituo huria cha HTTP.',

	'HttpSecurityHeaders'		=> 'Vichwa vya Usalama vya HTTP',
	'EnableSecurityHeaders'		=> 'Wezesha vichwa vya usalama:',
	'EnableSecurityHeadersinfo'	=> 'Weka vichwa vya usalama (kuzuia frames, ulinzi wa clickjacking/XSS/CSRF). <br>CSP inaweza kuleta matatizo katika hali fulani (kwa mfano wakati wa usanusi), au unapotumia plugins zinazotumia rasilimali zinazohostiwagiwa nje kama picha au scripts. <br>Kuzimwa kwa Sera ya Usalama wa Maudhui ni hatari ya usalama!',
	'Csp'						=> 'Sera ya usalama wa maudhui (CSP):',
	'CspInfo'					=> 'Kusanidi CSP kunahusisha kufanya maamuzi kuhusu sera unazotaka kutekeleza, kisha kuzisanidi na kutumia Content-Security-Policy ili kuanzisha sera yako.',
	'PolicyModes'	=> [
		'0'		=> 'imezimwa',
		'1'		=> 'mkali',
		'2'		=> 'maalum',
	],
	'PermissionsPolicy'			=> 'Sera ya ruhusa:',
	'PermissionsPolicyInfo'		=> 'Kichwa cha Permissions-Policy cha HTTP kinatoa njia ya kuwezesha au kuzimwa kwa uwazi vipengele vingine vinavyoweza kutumika kwenye kivinjari.',
	'ReferrerPolicy'			=> 'Sera ya referrer:',
	'ReferrerPolicyInfo'		=> 'Kichwa cha Referrer-Policy cha HTTP kinadhibiti taarifa gani za referrer, zilizotumwa kwenye kichwa cha Referer, zinapaswa kujumuishwa kwenye majibu.',
	'ReferrerPolicyModes'	=> [
		'0'		=> '[imezimwa]',
		'1'		=> 'no-referrer',
		'2'		=> 'no-referrer-when-downgrade',
		'3'		=> 'same-origin',
		'4'		=> 'origin',
		'5'		=> 'strict-origin',
		'6'		=> 'origin-when-cross-origin',
		'7'		=> 'strict-origin-when-cross-origin',
		'8'		=> 'unsafe-url'
	],

	'UserPasswordSection'		=> 'Uhifadhi wa Manenosiri ya Watumiaji',
	'PwdMinChars'				=> 'Urefu wa chini wa nenosiri:',
	'PwdMinCharsInfo'			=> 'Manenosiri marefu kwa lazima ni salama zaidi kuliko manenosiri mafupi (kwa mfano 12 hadi 16 herufi).<br>Inapendekezwa kutumia maneno ya kitari badala ya manenosiri.',
	'AdminPwdMinChars'			=> 'Urefu wa chini wa nenosiri la msimamizi:',
	'AdminPwdMinCharsInfo'		=> 'Manenosiri marefu kwa lazima ni salama zaidi kuliko manenosiri mafupi (kwa mfano 15 hadi 20 herufi).<br>Inapendekezwa kutumia maneno ya kitari badala ya manenosiri.',
	'PwdCharComplexity'			=> 'Ugumu unaohitajika wa nenosiri:',
	'PwdCharClasses'	=> [
		'0'		=> 'haikutestiwa',
		'1'		=> 'herufi yoyote + nambari',
		'2'		=> 'herufi za uppercase na lowercase + nambari',
		'3'		=> 'herufi za uppercase na lowercase + nambari + herufi nyingine',
	],
	'PwdUnlikeLogin'			=> 'Ugumu wa ziada:',
	'PwdUnlikes'	=> [
		'0'		=> 'haikutestiwa',
		'1'		=> 'nenosiri si sawa na jina la kuingia',
		'2'		=> 'nenosiri hana jina la mtumiaji ndani yake',
	],

	'LoginSection'				=> 'Kuingia',
	'MaxLoginAttempts'			=> 'Idadi kubwa zaidi ya jaribio la kuingia kwa kila jina la mtumiaji:',
	'MaxLoginAttemptsInfo'		=> 'Idadi ya jaribio la kuingia linaloruhusiwa kwa akaunti moja kabla ya kushughulikwa na kuzuia spambot. Weka 0 kuzuia kuzuia spambot isiposhitishwa kwa akaunti tofauti za watumiaji.',
	'IpLoginLimitMax'			=> 'Idadi kubwa zaidi ya jaribio la kuingia kwa kila anwani ya IP:',
	'IpLoginLimitMaxInfo'		=> 'Kizingiti cha jaribio la kuingia linaloruhusiwa kutoka anwani moja ya IP kabla ya kushughulikwa na kuzuia spambot. Weka 0 kuzuia kuzuia spambot isiposhitishwa na anwani za IP.',

	'FormsSection'				=> 'Fomu',
	'FormTokenTime'				=> 'Muda mkubwa wa kuwasilisha fomu:',
	'FormTokenTimeInfo'			=> 'Muda ambayo mtumiaji anaweza kuwasilisha fomu (kwa sekunde).<br> Kumbuka kuwa fomu inaweza kuwa batili ikiwa sesa imeisha, bila kujali mpangilio huu.',

	'SessionLength'				=> 'Muda wa kuisha wa cookie ya sesa:',
	'SessionLengthInfo'			=> 'Muda wa uhai wa cookie ya sesa ya mtumiaji kwa chaguo-msiba (kwa siku).',
	'CommentDelay'				=> 'Ulinzi dhidi ya maflood ya hoja:',
	'CommentDelayInfo'			=> 'Muda wa chini kati ya kuchapishwa kwa hoja mpya za watumiaji (kwa sekunde).',
	'IntercomDelay'				=> 'Ulinzi dhidi ya maflood ya mawasiliano binafsi:',
	'IntercomDelayInfo'			=> 'Muda wa chini kati ya kutuma ujumbe binafsi (kwa sekunde).',
	'RegistrationDelay'			=> 'Kizingiti cha muda wa kujisajili:',
	'RegistrationDelayInfo'		=> 'Kizingiti cha muda wa chini cha kujaza fomu ya usajili ili kutofautisha bot na binadamu (kwa sekunde).',

	// Formatter settings
	'FormatterSettingsInfo'		=> 'Kundi la vigezo vinavyowajibika kwa kurekebisha kwa uangalifu tovuti. Usibadilishe hadi uhakikishe matokeo yake.',
	'FormatterSettingsUpdated'	=> 'Mipangilio ya uumbishaji imesasishwa',

	'TextHandlerSection'		=> 'Washughulizi wa Maandishi:',
	'Typografica'				=> 'Mhariri wa Kisifa:',
	'TypograficaInfo'			=> 'Kuzimwa kwa chaguo hili kutakidisha kwa haraka shughuli za kuongeza hoja na kuhifadhi kurasa.',
	'Paragrafica'				=> 'Alama za Paragrafica:',
	'ParagraficaInfo'			=> 'Kama chaguo lililotangulia, lakini itasababisha kutengana kwa yaliomo ya kiotomatiki isiyoweza kutumika (<code>{{toc}}</code>).',
	'AllowRawhtml'				=> 'Msaada wa HTML kwa jumla:',
	'AllowRawhtmlInfo'			=> 'Chaguo hili linaweza kuwa hatari kwa tovuti huria.',
	'SafeHtml'					=> 'Kuchuja HTML:',
	'SafeHtmlInfo'				=> 'Inazuia kuhifadhi vitu hatari vya HTML. Kuzimwa kwa kichujio kwenye tovuti huria yenye msaada wa HTML ni <span class="underline">hasara kubwa</span>!',

	'WackoFormatterSection'		=> 'Uumbishaji wa Maandishi ya Wiki (Wacko Formatter)',
	'X11colors'					=> 'Matumizi ya rangi za X11:',
	'X11colorsInfo'				=> 'Inaongeza rangi zinazopatikana kwa <code>??(rangi) mandhari??</code> na <code>!!(rangi) maandishi!!</code>Kuzimwa kwa chaguo hili kutakidisha kwa haraka shughuli za kuongeza hoja na kuhifadhi kurasa.',
	'WikiLinks'					=> 'Zima viungo vya wiki:',
	'WikiLinksInfo'				=> 'Inazima viungo kwa <code>ManenoYaCamelCase</code>: Maneno yako ya CamelCase hayataunganishwa tena moja kwa moja kwenye kurasa mpya. Hii inafaa unapofanya kazi katika namespaces/makundi tofauti. Kwa chaguo-msiba imezimwa.',
	'BracketsLinks'				=> 'Zima viungo vya mabahari:',
	'BracketsLinksInfo'			=> 'Inazima sintaksia ya <code>[[kiungo]]</code> na <code>((kiungo))</code>.',
	'Formatters'				=> 'Zima viformatter:',
	'FormattersInfo'			=> 'Inazima sintaksia ya <code>%%msimbo%%</code>, inayotumika kwa vionyesho vya msimbo.',
	'LegacyInlineCode'			=> 'Changanua msimbo wa ndani',
	'LegacyInlineCodeInfo'		=> 'Changanua muundo wa wiki ndani ya <code>##mSIMBO##</code> (<span class="cite">zimepochagwa, zitaondolewa</span>)',

	'DateFormatsSection'		=> 'Muundo wa Tarehe',
	'DateFormat'				=> 'Muundo wa tarehe:',
	'DateFormatInfo'			=> '(siku, mwezi, mwaka)',
	'TimeFormat'				=> 'Muundo wa wakati:',
	'TimeFormatInfo'			=> '(saa, dakika)',
	'TimeFormatSeconds'			=> 'Muundo wa wakati kamili:',
	'TimeFormatSecondsInfo'		=> '(saa, dakika, sekunde)',
	'NameDateMacro'				=> 'Muundo wa macro ya <code>::@::</code>:',
	'NameDateMacroInfo'			=> '(jina, wakati), kwa mfano <code>JinaLaMtumiaji (17.11.2016 16:48)</code>',
	'Timezone'					=> 'Eneo la wakati:',
	'TimezoneInfo'				=> 'Eneo la wakati linalotumika kuonyesha nyakati kwa watumiaji ambao hawajaingia (wageni). Watumiaji walioingia wanaweza kubadilisha eneo lao la wakati katika mipangilio yao ya mtumiaji.',
	'AmericanDate'				=> 'Tarehe ya Kimarekani:',
	'AmericanDateInfo'			=> 'Inatumia muundo wa tarehe wa Kimarekani kama chaguo-msiba kwa Kiingereza.',

	'Canonical'					=> 'Tumia URL kamili za kawaida:',
	'CanonicalInfo'				=> 'Viungo vyote hutengenezwa kama URL za kamili katika fomu %1. Inapendekezwa kutumia URL zinazohusiana na mzizi wa seva katika fomu %2.',
	'LinkTarget'				=> 'Mahali viungo vya nje vinapofunguliwa:',
	'LinkTargetInfo'			=> 'Inafungua kila kiungo cha nje katika kipengele kipya cha kivinjari. Inaongeza <code>target="_blank"</code> kwenye sintaksia ya kiungo.',
	'Noreferrer'				=> 'noreferrer:',
	'NoreferrerInfo'			=> 'Inadai kivinjari kisitume kichwa cha HTTP referer ikiwa mtumiaji atafuata kiungo. Inaongeza <code>rel="noreferrer"</code> kwenye sintaksia ya kiungo.',
	'Nofollow'					=> 'nofollow:',
	'NofollowInfo'				=> 'Inaambia injini za utafutaji kuwa viungo havipaswi kuathiri mpangilio wa kurasa lengwa kwenye k indexes ya injini ya utafutaji. Inaongeza <code>rel="nofollow"</code> kwenye sintaksia ya kiungo.',
	'UrlsUnderscores'			=> 'Anwani za tovuti (URL) zenye mistari ya chini:',
	'UrlsUnderscoresInfo'		=> 'Kwa mfano, %1 inakuwa %2 kwa chaguo hili.',
	'ShowSpaces'				=> 'Onyesha spasi katika majina ya WikiName:',
	'ShowSpacesInfo'			=> 'Onyesha spasi katika majina ya WikiName, kwa mfano <code>JinaLangu</code> likionyeshwa kama <code>Jina Langu</code> kwa chaguo hili.',
	'NumerateLinks'				=> 'Nyesha viungo katika mwongo wa uchapishaji:',
	'NumerateLinksInfo'			=> 'Inaorodhesha na kuorodhesha viungo vyote chini ya mwonekano wa uchapishaji kwa chaguo hili.',
	'YouareHereText'			=> 'Zima na uonyeshe viungo vinavyojirejelea:',
	'YouareHereTextInfo'		=> 'Inaonyesha viungo vyenye kurasa ile ile, kwa kutumia <code>&lt;b&gt;####&lt;/b&gt;</code>. Viungo vyote vinavyojirejelea hupoteza muundo wa kiungo, lakini huonyeshwa kama maandishi mafine.',

	// Pages settings
	'PagesSettingsInfo'			=> 'Hapa unaweza kuweka au kubadilisha kurasa za msingi za mfumo zinazotumika ndani ya Wiki. Tafadhali hakikisha hushahau kutengeneza au kubadilisha kurasa zinazohusiana kwenye Wiki kulingana na mipangilio yako hapa.',
	'PagesSettingsUpdated'		=> 'Mipangilio ya kurasa za msingi imesasishwa',

	'ListCount'					=> 'Idadi ya vipengele kwa kila orodha:',
	'ListCountInfo'				=> 'Idadi ya vipengele vinavyoonyeshwa kwenye kila orodha kwa wageni, au kama thamani chaguo-msiba kwa watumiaji wapya.',

	'ForumSection'				=> 'Chaguzi za Forumu',
	'ForumCluster'				=> 'Kundi ya forumu:',
	'ForumClusterInfo'			=> 'Kundi ya mzizi ya sehemu ya forumu (kitendo %1).',
	'ForumTopics'				=> 'Idadi ya mada kwa kila kurasa:',
	'ForumTopicsInfo'			=> 'Idadi ya mada zinazoonyeshwa kwenye kila kurasa ya orodha katika sehemu za forumu (kitendo %1).',
	'CommentsCount'				=> 'Idadi ya hoja kwa kila kurasa:',
	'CommentsCountInfo'			=> 'Idadi ya hoja zinazoonyeshwa kwenye orodha ya hoja za kila kurasa. Hii inahusu hoja zote kwenye tovuti, si zile zilizochapishwa kwenye forumu pekee.',

	'NewsSection'				=> 'Sehemu ya Habari',
	'NewsCluster'				=> 'Kundi ya habari:',
	'NewsClusterInfo'			=> 'Kundi ya mzizi ya sehemu ya habari (kitendo %1).',
	'NewsStructure'				=> 'Muundo wa kundi ya habari:',
	'NewsStructureInfo'			=> 'Inahifadhi makala kwa hiari katika makundi madogo kwa mwaka/mwezi au wiki (kwa mfano <code>[kundi]/[mwaka]/[mwezi]</code>).',

	'LicenseSection'			=> 'Leseni',
	'DefaultLicense'			=> 'Leseni chaguo-msiba:',
	'DefaultLicenseInfo'		=> 'Chini ya leseni gani maudhui yako yanaweza kuchapishwa.',
	'EnableLicense'				=> 'Wezesha leseni:',
	'EnableLicenseInfo'			=> 'Wezesha ili kuonyesha taarifa za leseni.',
	'LicensePerPage'			=> 'Leseni kwa kila kurasa:',
	'LicensePerPageInfo'		=> 'Ruhusu leseni kwa kila kurasa, ambayo mmiliki wa kurasa anaweza kuchagua kupitia sifa za kurasa.',

	'ServicePagesSection'		=> 'Kurasa za Huduma',
	'RootPage'					=> 'Kurasa ya mwanzo:',
	'RootPageInfo'				=> 'Kichwa cha kurasa yako kuu, hufunguliwa kiotomatiki mtumiaji anapotembelea tovuti yako.',

	'PrivacyPage'				=> 'Sera ya faragha:',
	'PrivacyPageInfo'			=> 'Kurasa yenye Sera ya Faragha ya tovuti.',

	'TermsPage'					=> 'Sera na sheria:',
	'TermsPageInfo'				=> 'Kurasa yenye sheria za tovuti.',

	'SearchPage'				=> 'Utafutaji:',
	'SearchPageInfo'			=> 'Kurasa yenye fomu ya utafutaji (kitendo %1).',
	'RegistrationPage'			=> 'Usajili:',
	'RegistrationPageInfo'		=> 'Kurasa ya usajili wa watumiaji wapya (kitendo %1).',
	'LoginPage'					=> 'Kuingia kwa mtumiaji:',
	'LoginPageInfo'				=> 'Kurasa ya kuingia kwenye tovuti (kitendo %1).',
	'SettingsPage'				=> 'Mipangilio ya mtumiaji:',
	'SettingsPageInfo'			=> 'Kurasa ya k Customize wasifu wa mtumiaji (kitendo %1).',
	'PasswordPage'				=> 'Badilisha nenosiri:',
	'PasswordPageInfo'			=> 'Kurasa yenye fomu ya kubadilisha / kuangalia nenosiri la mtumiaji (kitendo %1).',
	'UsersPage'					=> 'Orodha ya watumiaji:',
	'UsersPageInfo'				=> 'Kurasa yenye orodha ya watumiaji walioregistreshwa (kitendo %1).',
	'CategoryPage'				=> 'Makundi:',
	'CategoryPageInfo'			=> 'Kurasa yenye orodha ya kurasa zilizopangwa kwa makundi (kitendo %1).',
	'GroupsPage'				=> 'Makundi:',
	'GroupsPageInfo'			=> 'Kurasa yenye orodha ya makundi ya watumiaji (kitendo %1).',
	'WhatsNewPage'				=> 'Habari mpya:',
	'WhatsNewPageInfo'			=> 'Kurasa yenye orodha ya kurasa zote mpya, zilizofutwa au zilizobadilishwa, viambatisho vipya na hoja. (kitendo %1).',
	'ChangesPage'				=> 'Mabadiliko ya hivi karibuni:',
	'ChangesPageInfo'			=> 'Kurasa yenye orodha ya kurasa za mwisho zilizobadilishwa (kitendo %1).',
	'CommentsPage'				=> 'Hoja za hivi karibuni:',
	'CommentsPageInfo'			=> 'Kurasa yenye orodha ya hoja za hivi karibuni kwenye kurasa (kitendo %1).',
	'RemovalsPage'				=> 'Kurasa zilizofutwa:',
	'RemovalsPageInfo'			=> 'Kurasa yenye orodha ya kurasa za hivi karibuni zilizofutwa (kitendo %1).',
	'WantedPage'				=> 'Kurasa zinazotaka:',
	'WantedPageInfo'			=> 'Kurasa yenye orodha ya kurasa zilizokosewa ambazo zinarejelewa (kitendo %1).',
	'OrphanedPage'				=> 'Kurasa zilizoachwa:',
	'OrphanedPageInfo'			=> 'Kurasa yenye orodha ya kurasa zilizopo ambazo hazihusishwi kwa viungo na kurasa yoyote nyingine (kitendo %1).',
	'SandboxPage'				=> 'Uwanja wa majaribio:',
	'SandboxPageInfo'			=> 'Kurasa ambapo watumiaji wanaweza kujizoeza ujuzi wao wa muundo wa wiki.',
	'HelpPage'					=> 'Msaada:',
	'HelpPageInfo'				=> 'Sehemu ya maelezo kuhusu kutumia zana za tovuti.',
	'IndexPage'					=> 'Orodha:',
	'IndexPageInfo'				=> 'Kurasa yenye orodha ya kurasa zote (kitendo %1).',
	'RandomPage'				=> 'Nasibu:',
	'RandomPageInfo'			=> 'Inapakia kurasa ya nasibu (kitendo %1).',


	// Notification settings
	'NotificationSettingsInfo'	=> 'Vigezo vya arifa za jukwaa.',
	'NotificationSettingsUpdated'	=> 'Mipangilio ya arifa imesasishwa',

	'EmailNotification'			=> 'Arifa ya barua pepe:',
	'EmailNotificationInfo'		=> 'Ruhusu arifa za barua pepe. Weka kuwa Imewashwa ili kuwezesha arifa za barua pepe, Imezimwa kuzizima. Kumbuka kuwa kuzimwa kwa arifa za barua pepe haina athari kwenye barua pepe zinazotokana na mchakato wa usajili wa mtumiaji.',
	'Autosubscribe'				=> 'Usajili wa moja kwa moja:',
	'AutosubscribeInfo'			=> 'Arifu kwa moja kwa moja mmiliki wa kurasa kuhusu mabadiliko.',

	'NotificationSection'		=> 'Mipangilio chaguo-msiba ya Arifa za Mtumiaji',
	'NotifyPageEdit'			=> 'Arifu kuhusu mabadiliko ya kurasa:',
	'NotifyPageEditInfo'		=> 'Inasubiri - Tuma arifa ya barua pepe tu kwa mabadiliko ya kwanza hadi mtumiaji atembelee kurasa tena.',
	'NotifyMinorEdit'			=> 'Arifu kuhusu mabadiliko madogo:',
	'NotifyMinorEditInfo'		=> 'Inatuma arifa pia kwa mabadiliko madogo.',
	'NotifyNewComment'			=> 'Arifu kuhusu hoja mpya:',
	'NotifyNewCommentInfo'		=> 'Inasubiri - Tuma arifa ya barua pepe tu kwa hoja ya kwanza hadi mtumiaji atembelee kurasa tena.',

	'NotifyUserAccount'			=> 'Arifu kuhusu akaunti ya mtumiaji mpya:',
	'NotifyUserAccountInfo'		=> 'Msimamizi ataarifiwa mtumiaji mpya ametengenezwa kwa kutumia fomu ya usajili.',
	'NotifyUpload'				=> 'Arifu kuhusu upakiaji wa faili:',
	'NotifyUploadInfo'			=> 'Wasimamizi wataarifiwa faili imepakiwa.',

	'PersonalMessagesSection'	=> 'Ujumbe Binafsi',
	'AllowIntercomDefault'		=> 'Ruhusu ujumbe binafsi:',
	'AllowIntercomDefaultInfo'	=> 'Kuwezesha chaguo hili kunaruhusu watumiaji wengine kutuma ujumbe binafsi kwa anwani ya barua pepe ya mpokeaji bila kuvunja anwani.',
	'AllowMassemailDefault'		=> 'Ruhusu barua pepe nyingi:',
	'AllowMassemailDefaultInfo'	=> 'Tuma ujumbe tu kwa watumiaji walioruhusu wasimamizi kuwaeleza taarifa kwa barua pepe.',

	// Resync settings
	'Synchronize'				=> 'Sawazisha',
	'UserStatsSynched'			=> 'Takwimu za watumiaji zimesawazishwa.',
	'PageStatsSynched'			=> 'Takwimu za kurasa zimesawazishwa.',
	'FeedsUpdated'				=> 'Feed za RSS zimesasishwa.',
	'SiteMapCreated'			=> 'Toleo jipya la sitemap ya tovuti limeundwa kwa mafanikio.',
	'ParseNextBatch'			=> 'Changanua kundi la kurasa linalofuata:',
	'WikiLinksRestored'			=> 'Viungo vya wiki vimerudiwa.',

	'LogUserStatsSynched'		=> 'Takwimu za watumiaji zimesawazishwa',
	'LogPageStatsSynched'		=> 'Takwimu za kurasa zimesawazishwa',
	'LogFeedsUpdated'			=> 'Feed za RSS zimesawazishwa',
	'LogPageBodySynched'		=> 'Mwili wa kurasa na viungo vimechanganuliwa upya',

	'UserStats'					=> 'Takwimu za watumiaji',
	'UserStatsInfo'				=> 'Takwimu za watumiaji (idadi ya hoja, kurasa zinazomiliki, mapokeo na faili) zinaweza kutofautiana katika hali fulani na data halisi. <br>Shughuli hii inaruhusu kusasisha takwimu ili zijipe matokeo halisi yaliyomo kwenye hifadhi ya data.',
	'PageStats'					=> 'Takwimu za kurasa',
	'PageStatsInfo'				=> 'Takwimu za kurasa (idadi ya hoja, faili na mapokeo) zinaweza kutofautiana katika hali fulani na data halisi. <br>Shughuli hii inaruhusu kusasisha takwimu ili zijipe matokeo halisi yaliyomo kwenye hifadhi ya data.',

	'AttachmentsInfo'			=> 'Sasisha hash ya faili kwa viambatisho vyote kwenye hifadhi ya data.',
	'AttachmentsSynched'		=> 'Hash ya faili zote za viambatisho imetengenezwa upya',
	'LogAttachmentsSynched'		=> 'Hash ya faili zote za viambatisho imetengenezwa upya',

	'Feeds'						=> 'Feed',
	'FeedsInfo'					=> 'Katika hali ya uhariri wa moja kwa moja wa kurasa ndani ya hifadhi ya data, maudhui ya feed za RSS hayanaweza kuonyesha mabadiliko yaliyofanywa. <br>Kazi hii inasawazisha njia za RSS na hali ya sasa ya hifadhi ya data.',
	'XmlSiteMap'				=> 'Sitemap ya XML',
	'XmlSiteMapInfo'			=> 'Kazi hii inasawazisha Sitemap ya XML na hali ya sasa ya hifadhi ya data.',
	'XmlSiteMapPeriod'			=> 'Kipindi siku %1. Iliandikwa mwisho %2.',
	'XmlSiteMapView'			=> 'Onyesha Sitemap katika kipengele kipya.',

	'ReparseBody'				=> 'Changanua kurasa zote upya',
	'ReparseBodyInfo'			=> 'Inafuta <code>body_r</code> kwenye jedwali la kurasa, ili kila kurasa isanuliwe upya wakati wa mwonekano ujao. Hii inaweza kuwa yenye manufaa ikiwa umebadilisha formatter au umebadilisha kikochoo cha tovuti yako ya wiki.',
	'PreparsedBodyPurged'		=> 'Ufunguo wa <code>body_r</code> kwenye jedwali la kurasa umefutwa.',

	'WikiLinksResync'			=> 'Viungo vya wiki',
	'WikiLinksResyncInfo'		=> 'Inafanya uusanidi upya kwa viungo vyote vya ndani ya tovuti na inarejesha maudhui ya majedwali ya <code>page_link</code> na <code>file_link</code> ikiwa yameharibika au kimehamishwa (hii inaweza kuchukua muda mrefu).',
	'RecompilePage'				=> 'Changanua kurasa zote upya (ghali mno)',
	'ResyncOptions'				=> 'Chaguzi za ziada',
	'RecompilePageLimit'		=> 'Idadi ya kurasa za kuchanganua kwa wakati mmoja.',

	// Email settings
	'EmaiSettingsInfo'			=> 'Taarifa hizi hutumika wakati mnyengine unapotuma barua pepe kwa watumiaji wako. Tafadhali hakikisha anwani ya barua pepe uliyotaja ni halali, kwa sababu ujumbe wowote uliorudi au usioweza k delivered utapelekwa kwa anwani hiyo. Ikiwa mhudumao wa hosting wako hatoi huduma ya barua pepe asilia (iliyotumia PHP), unaweza badala yake kutuma ujumbe moja kwa moja ukitumia SMTP. Hii inahitaji anwani ya seva inayofaa (uliza mhudumao wa hosting wako ikiwa ni lazima). Ikiwa seva inahitaji uthibitishaji (na tu kama inahitaji), weka jina la mtumiaji, nenosiri na njia ya uthibitishaji inayohitajika.',

	'EmailSettingsUpdated'		=> 'Mipangilio ya barua pepe imesasishwa',

	'EmailFunctionName'			=> 'Jina la kazi ya barua pepe:',
	'EmailFunctionNameInfo'		=> 'Kazi ya barua pepe inayotumika kutuma barua kupitia PHP.',
	'UseSmtpInfo'				=> 'Chagua <code>SMTP</code> ikiwa unataka, au lazima, kutuma barua pepe kupitia seva yenye jina badala ya kutumia kazi ya barua pepe ya ndani.',

	'EnableEmail'				=> 'Wezesha barua pepe:',
	'EnableEmailInfo'			=> 'Wezesha kutuma barua pepe.',

	'EmailIdentitySettings'		=> 'Identitieti za Barua Pepe za Tovuti',
	'FromEmailName'				=> 'Jina la mtumaji:',
	'FromEmailNameInfo'			=> 'Jina la mtumaji linalotumika kwa kichwa cha <code>From:</code> kwa arifa zote za barua pepe zinazotumwa kutoka tovuti.',
	'EmailSubjectPrefix'		=> 'Kiambisho cha mada:',
	'EmailSubjectPrefixInfo'	=> 'Kiambisho mbadala cha mada ya barua pepe, kwa mfano <code>[Kiambisho] Mada</code>. Ikiwa hakijafafanywa, kiambisho chaguo-msiba ni Jina la Tovuti: %1.',

	'NoReplyEmail'				=> 'Anwani ya kutoripoti:',
	'NoReplyEmailInfo'			=> 'Anwani hii, kwa mfano <code>noreply@example.com</code>, itaonekana kwenye sehemu ya <code>From:</code> ya anwani ya barua pepe kwa arifa zote za barua pepe zinazotumwa kutoka tovuti.',
	'AdminEmail'				=> 'Barua pepe ya mmiliki wa tovuti:',
	'AdminEmailInfo'			=> 'Anwani hii hutumika kwa madhumuni ya usimamizi, kama arifa ya mtumiaji mpya.',
	'AbuseEmail'				=> 'Huduma ya barua pepe ya matumizi mabaya:',
	'AbuseEmailInfo'			=> 'Anwani ya maombi ya mambo ya haraka: usajili kwa barua pepe ya nje, n.k. Inaweza kuwa sawa na barua pepe ya mmiliki wa tovuti.',

	'SendTestEmail'				=> 'Tuma barua pepe ya jaribio',
	'SendTestEmailInfo'			=> 'Hii itatuma barua pepe ya jaribio kwa anwani iliyofafanywa katika akaunti yako.',
	'TestEmailSubject'			=> 'Wiki yako imewekwa vizuri kutuma barua pepe',
	'TestEmailBody'				=> 'Ukipokea barua pepe hii, Wiki yako imewekwa vizuri kutuma barua pepe.',
	'TestEmailMessage'			=> 'Barua pepe ya jaribio imetumwa.<br>Ikiwa hupokei, tafadhali angalia mipangilio yako ya barua pepe.',

	'SmtpSettings'				=> 'Mipangilio ya SMTP',
	'SmtpAutoTls'				=> 'TLS ya opportunistika:',
	'SmtpAutoTlsInfo'			=> 'Inawezesha usimbushi kiotomatiki, ikiwa inaona kuwa seva inatangaza usimbushi wa TLS (baada ya umeunganisha na seva), hata kama hujaiweka njia ya muunganisho kwa <code>SMTPSecure</code>.',
	'SmtpConnectionMode'		=> 'Njia ya muunganisho kwa SMTP:',
	'SmtpConnectionModeInfo'	=> 'Hutumika tu ikiwa jina la mtumiaji/nenosiri linahitajika. Uliza mhudumao wako ikiwa huna uhakikiko kuhusu njia gani ya kutumia.',
	'SmtpPassword'				=> 'Nenosiri la SMTP:',
	'SmtpPasswordInfo'			=> 'Weka nenosiri tu ikiwa seva yako ya SMTP inahitaji.<br><em><strong>Onyo:</strong> Nenosiri hili litahifadhiwa kama maandishi safi kwenye hifadhi ya data, likionekana na kila mtu anayeweza kufikia hifadhi yako ya data au kuangalia kurasa hii ya mipangilio.</em>',
	'SmtpPort'					=> 'Bandari ya seva ya SMTP:',
	'SmtpPortInfo'				=> 'Badilisha hii tu ikiwa unafahamu kuwa seva yako ya SMTP iko kwenye bandari tofauti. <br>(chaguo-msiba: <code>tls</code> kwenye bandari 587 (au labda 25) na <code>ssl</code> kwenye bandari 465).',
	'SmtpServer'				=> 'Anwani ya seva ya SMTP:',
	'SmtpServerInfo'			=> 'Kumbuka kuwa lazima utoe protokoli inayotumika na seva yako. Ukiwa unatumia SSL, lazima iwe <code>ssl://mail.example.com</code>.',
	'SmtpUsername'				=> 'Jina la mtumiaji la SMTP:',
	'SmtpUsernameInfo'			=> 'Weka jina la mtumiaji tu ikiwa seva yako ya SMTP inahitaji.',

	// Upload settings
	'UploadSettingsInfo'		=> 'Hapa unaweza kusanidi mipangilio kuu ya viambatisho na makundi maalum yaliyohusiana nayo.',
	'UploadSettingsUpdated'		=> 'Mipangilio ya upakiaji imesasishwa',

	'FileUploadsSection'		=> 'Upakiaji wa Faili',
	'RegisteredUsers'			=> 'watumiaji walioregistreshwa',
	'RightToUpload'				=> 'Ruhusa za kupakia faili:',
	'RightToUploadInfo'			=> '<code>admins</code> humaanisha kuwa watumiaji walio kundi la admins pekee ndio wanaweza kupakia faili. <code>1</code> humaanisha kuwa upakiaji umefunguliwa kwa watumiaji walioregistreshwa. <code>0</code> humaanisha kuwa upakiaji umezimwa.',
	'UploadMaxFilesize'			=> 'Ukubwa wa kina wa faili:',
	'UploadMaxFilesizeInfo'		=> 'Ukubwa wa kina wa kila faili. Ikiwa thamani hii ni 0, ukubwa wa kina wa faili inayoweza kupakiwa unalinganiwa tu na mipangilio yako ya PHP.',
	'UploadQuota'				=> 'Kizingiti cha jumla cha viambatisho:',
	'UploadQuotaInfo'			=> 'Nafasi kamili ya diski inayopatikana kwa viambatisho kwa wiki nzima, <code>0</code> ikimaanisha hakuna kizingiti. %1 imetumika.',
	'UploadQuotaUser'			=> 'Kizingiti cha hifadhi kwa kila mtumiaji:',
	'UploadQuotaUserInfo'		=> 'Kizuizi kwenye kizingiti cha nafasi ya hifadhi inayoweza kupakiwa na mtumiaji mmoja, <code>0</code> ikimaanisha hakuna kizingiti.',

	'FileTypes'					=> 'Aina za Faili',
	'UploadOnlyImages'			=> 'Ruhusu kupakia picha pekee:',
	'UploadOnlyImagesInfo'		=> 'Ruhusu kupakia faili za picha pekee kwenye kurasa.',
	'AllowedUploadExts'			=> 'Aina za faili zinazoruhusiwa:',
	'AllowedUploadExtsInfo'		=> 'Kiendelezi kinachoruhusiwa cha kupakia faili, kizitenguliwa kwa koma (yaani, <code>png, ogg, mp4</code>); vinginevyo, kiendelezi chochote kinaruhusiwa.<br>Unapaswa kupunguza kiendelezi kinachoruhusiwa kwa kiasi cha chini kinachohitajika ili tovuti yako ifanye kazi vizuri.',
	'CheckMimetype'				=> 'Angalia aina ya MIME:',
	'CheckMimetypeInfo'			=> 'Baadhi ya vivinjari vinaweza kudhamini kuwa aina ya MIME isi sahihi kwa faili zilizopakiwa. Chaguo hili linahakikisha kuwa faili kama hizo zinazoweza kusababisha tatizo hili zinakataliwa.',
	'SvgSanitizer'				=> 'Kisafisi cha SVG:',
	'SvgSanitizerInfo'			=> 'Hii inawezesha kusafisha faili za SVG ili kuzuia udhaifu wa SVG/XML kuwekwa.',
	'TranslitFileName'			=> 'Badilisha majina ya faili kwa herufi zinazofanana:',
	'TranslitFileNameInfo'		=> 'Ikiwa inapowekana na hakuna haja ya kuwa na herufi za Unicode, inashauriwa sana kukubali herufi za alphanumeric pekee katika majina ya faili.',
	'TranslitCaseFolding'		=> 'Badilisha majina ya faili kuwa ya herufi ndogo:',
	'TranslitCaseFoldingInfo'	=> 'Chaguo hili lina uwekelishaji tu ikiwa ubadilishaji wa herufi kwa maana ya sauti unawezeshwa.',

	'Thumbnails'				=> 'Picha ndogo',
	'CreateThumbnail'			=> 'Tengeneza picha ndogo:',
	'CreateThumbnailInfo'		=> 'Tengeneza picha ndogo katika hali zote zinazowezekana.',
	'ImageQuality'				=> 'Mipangilio ya awali ya ubora wa picha:',
	'ImageQualityInfo'			=> 'Ubora wakati wa kupunguza picha ndogo. Mipangilio ya awali inayochagua thamani kwa kila codec ambayo inatengeneza matokeo yanayolingana kwa mtizamo wa macho.',
	'MaxImageArea'				=> 'Eneo la kina la picha:',
	'MaxImageAreaInfo'			=> 'Idadi kubwa zaidi ya pikseli ambayo picha ya asili inaweza kuwa nayo. Hii hutoa kizingiti kwa matumizi ya kumbukumbu kwa upande wa kusambaza picha.<br><code>-1</code> humaanisha kuwa hakutathibitishwa ukubwa wa picha kabla ya kujaribu kupunguza. <code>0</code> humaanisha kuwa thamani itatambuliwa kiotomatiki.',
	'MaxThumbWidth'				=> 'Upana wa kina wa picha ndogo kwa pikseli:',
	'MaxThumbWidthInfo'			=> 'Picha ndogo iliyotengenezwa haitazidi upana uliowekwa hapa.',
	'MinThumbFilesize'			=> 'Ukubwa wa chini wa faili ya picha ndogo:',
	'MinThumbFilesizeInfo'		=> 'Usitengeneze picha ndogo kwa picha zilizo ndogo kuliko hii.',
	'MaxImageWidth'				=> 'Kizingiti cha ukubwa wa picha kwenye kurasa:',
	'MaxImageWidthInfo'			=> 'Upana wa kina ambao picha inaweza kuwa nayo kwenye kurasa, vinginevyo picha ndogo iliyopunguzwa hutengenezwa.',

	// Deleted module
	'DeletedObjectsInfo'		=> 'Orodha ya kurasa, mapokeo na faili zilizofutwa.
									Ondoa au rejesha kurasa, mapokeo au faili kutoka hifadhi ya data kwa kubofya kiungo <em>Ondoa</em>
									au <em>Rejesha</em> katika safu inayohusiana. (Jifa kwa uangalifu, hakuna uthibitisho wa kufuta ulioombwa!)',

									// Filter module
	'FilterSettingsInfo'		=> 'Maneno ambayo yatachaguliwa kiotomatiki kwenye Wiki yako.',
	'FilterSettingsUpdated'		=> 'Mipangilio ya kichujio cha spam imesasishwa',

	'WordCensoringSection'		=> 'Kuchuja Maneno',
	'SPAMFilter'				=> 'Kichujio cha spam:',
	'SPAMFilterInfo'			=> 'Kuwezesha kichujio cha spam',
	'WordList'					=> 'Orodha ya maneno:',
	'WordListInfo'				=> 'Neno au sentensi <code>kipande</code> cha kuwekwa kwenye orodha nyeusi (mmoja kwa kila mstari)',

	// Log module
	'LogFilterTip'				=> 'Chuja matukio kwa vigezo:',
	'LogAdvancedFilter'			=> 'Kichujio cha kina',
	'LogLevel'					=> 'Kiwango',
	'LogLevelFilters'	=> [
		'1'		=> 'si cha chini kuliko',
		'2'		=> 'si cha juu kuliko',
		'3'		=> 'sawa',
	],
	'LogDate'					=> 'Tarehe',
	'LogEvent'					=> 'Tukio',
	'LogUsername'				=> 'Jina la mtumiaji',
	'LogLevels'	=> [
		'1'		=> 'muhtasari',
		'2'		=> 'jau zaidi',
		'3'		=> 'juu',
		'4'		=> 'wastani',
		'5'		=> 'chini',
		'6'		=> 'chini kabisa',
		'7'		=> 'uchunguzi',
	],

	'LogCollapse'        => 'futa',
	'LogExpand'          => 'panua',
	'LogType'              => 'Aina',
	'LogSearch'            => 'Tafuta',
	'LogSearchPlaceholder' => 'tafuta ujumbe...',
	'LogUserId'            => 'Kitambulisho cha Mtumiaji',
	'LogExactMatch'        => 'linganisha hasa',
	'LogFrom'              => 'Kutoka',
	'LogTo'                => 'Kwenda',
	'LogSupportKey'        => 'Ufunguo wa msaada',
	'LogContext'           => 'Muktadha',
	'LogTarget'            => 'Lengo',
	'LogUserAgent'         => 'Mfumo wa mtumiaji',
	'LogReferer'           => 'Referer',
	'LogTotal'             => 'Jumla',
	'LogFilteredBy'        => 'Imechujiwa kwa',
	'LogClearFilter'       => 'Futa kichujio',
	'LogActions'           => 'Vitendo',
	'LogDelete'            => 'Futa',
	'LogDeleteConfirm'     => 'Futa kumbukumbu hii?',
	'LogDeleteSelected'    => 'Futa zilizochaguliwa',
	'LogBulkAction'        => '— kitendo cha kwingekeo —',
	'LogApply'             => 'Tumia',
	'LogExportCSV'         => 'Hamisha CSV',
	'LogExportJSON'        => 'Hamisha JSON',
	'LogPurged'            => 'Jedwali la kumbukumbu limefungwa.',
	'LogPurgedFiltered'     => 'Kumbukumbu %1 zimefutwa kwa kichujio.',
	'LogDeleted'           => 'Kumbukumbu imefutwa.',
	'LogDeletedBulk'        => 'Kumbukumbu %1 zimefutwa.',
	'LogPurgeSection'      => 'Vitendo vya kuharibu',
	'LogPurgeWarning'      => 'Kuna kumbukumbu %1 zinalolingana na mwonekano wa sasa. Tumia kwa uangalifu.',
	'LogPurgeConfirm'      => 'Naelewa kuwa hii itafuta kumbukumbu kwa kudumu',
	'LogPurgeFiltered'     => 'Futa kila kitu kinacholingana na kichujio',
	'LogPurgeFilteredConfirm' => 'Futa kumbukumbu zote zinazolingana na kichujio cha sasa? Haiwezi kutenduliwa.',
	'LogPurgeAll'          => 'Futa kumbukumbu YOTE',
	'LogPurgeAllConfirm'   => 'Futa kila kumbukumbu hapo kwenye hifadhi ya data? Haiwezi kutenduliwa.',
	'LogFindRelated'       => 'Tafuta kumbukumbu zinazohusiana',
	'LogNoMatch'           => 'Hakuna kumbukumbu inayolingana na kichujio cha sasa.',

	'LogMarkAll'                => 'Weka alama kwenye safu zote za kurasa hii',
	'LogMarkNone'               => 'Ondoa alama kwenye safu zote',
	'LogSelectRow'              => 'Chagua safu',

	// Massemail module
	'MassemailInfo'				=> 'Hapa unaweza kutuma ujumbe kwa barua pepe kwa (1) watumiaji wako wote au (2) watumiaji wote wa kundi maalum ambao wamewezesha kupokea barua pepe nyingi. Barua pepe itatumwa kwa anwani ya barua pepe ya usimamizi uliyotolewa, pamoja na nakala ya siri (BCC) kutumwa kwa wote wa wapokeaji. Mipangilio chaguo-msiba ni kujumuisha wapokeaji 20 zaidi kwenye barua pepe kama hiyo. Ikiwa kuna wapokeaji zaidi ya 20, barua pepe za ziada zitatumwa. Ukiwa unatumia barua pepe kwa kundi kubwa la watu, tafadhali subiri baada ya kuwasilisha na usisitize kurasa katika njia. Ni kawaida kwamba barua pepe nyingi zichukue muda mrefu..utapelekwa taarifa ukishughulikwa awali.',
	'LogMassemail'				=> 'Barua pepe nyingi zikutwa %1 kwa kundi / mtumiaji ',
	'MassemailSend'				=> 'Tuma barua pepe nyingi',

	'NoEmailMessage'			=> 'Lazima uweke ujumbe.',
	'NoEmailSubject'			=> 'Lazima ueleze mada ya ujumbe wako.',
	'NoEmailRecipient'			=> 'Lazima ueleze angalau mtumiaji mmoja au kundi moja ya watumiaji.',

	'MassemailSection'			=> 'Barua pepe nyingi',
	'MessageSubject'			=> 'Mada:',
	'MessageSubjectInfo'		=> '',
	'YourMessage'				=> 'Ujumbe wako:',
	'YourMessageInfo'			=> 'Tafadhali kumbuka kuwa unaweza kuingiza maandishi safi pekee. Muundo wote utaondolewa kabla ya kutuma.',

	'NoUser'					=> 'Hakuna mtumiaji',
	'NoUserGroup'				=> 'Hakuna kundi ya watumiaji',

	'SendToGroup'				=> 'Tuma kwa kundi:',
	'SendToUser'				=> 'Tuma kwa mtumiaji:',
	'SendToUserInfo'			=> 'Watumiaji wanaoruhusu wasimamizi kuwaeleza taarifa kwa barua pepe pekee ndio watakopokea barua pepe nyingi. Chaguo hili linapatikana katika mipangilio yao ya mtumiaji chini ya Arifa.',

	// System message module
	'SystemMessageInfo'			=> '',
	'SysMsgUpdated'				=> 'Ujumbe wa mfumo umesasishwa',

	'SysMsgSection'				=> 'Ujumbe wa Mfumo',
	'SysMsg'					=> 'Ujumbe wa mfumo:',
	'SysMsgInfo'				=> 'Maandishi yako hapa',

	'SysMsgType'				=> 'Aina:',
	'SysMsgTypeInfo'			=> 'Aina ya ujumbe (CSS).',
	'SysMsgAudience'			=> 'Hadhira:',
	'SysMsgAudienceInfo'		=> 'Hadhira ambayo ujumbe wa mfumo unaonyeshwa kwao.',
	'EnableSysMsg'				=> 'Wezesha ujumbe wa mfumo:',
	'EnableSysMsgInfo'			=> 'Onyesha ujumbe wa mfumo.',

	// User approval module
	'ApproveNotExists'			=> 'Tafadhali chagua angalau mtumiaji mmoja kupitia kitufe cha Weka.',

	'LogUserApproved'			=> 'Mtumiaji ##%1## ameidhinishwa',
	'LogUserBlocked'			=> 'Mtumiaji ##%1## amezuiwa',
	'LogUserDeleted'			=> 'Mtumiaji ##%1## ameondolewa kwenye hifadhi ya data',
	'LogUserCreated'			=> 'Mtumiaji mpya ##%1## ameundwa',
	'LogUserUpdated'			=> 'Mtumiaji ##%1## amesasishwa',
	'LogUserPasswordReset'		=> 'Nenosiri la mtumiaji ##%1## umewekwa upya kwa mafanikio',

	'UserApproveInfo'			=> 'Idhini watumiaji wapya kabla ya kuweza kuingia kwenye tovuti.',
	'Approve'					=> 'Idhini',
	'Deny'						=> 'Kataa',
	'Pending'					=> 'Inasubiri',
	'Approved'					=> 'Imeidhinishwa',
	'Denied'					=> 'Imekataliwa',

	// DB Backup module
	'BackupStructure'			=> 'Muundo',
	'BackupData'				=> 'Data',
	'BackupFolder'				=> 'Folda',
	'BackupTable'				=> 'Jedwali',
	'BackupCluster'				=> 'Kundi:',
	'BackupFiles'				=> 'Faili',
	'BackupNote'				=> 'Kumbuka:',
	'BackupSettings'			=> 'Bainisha mpango unaotaka wa nakala rudufu.<br>' .
	'Kundi ya mzizi haathiri nakala rudufu ya faili za kimyoote na faili za kache (ikiwa zimechaguliwa, huwa zinakuwa zote kwa kudumu).<br>' .  '<br>' .
	'<strong>Tahadhari</strong>: Ili kuepuka kupoteza taarifa kutoka kwenye hifadhi ya data unapotaja kundi ya mzizi, majedwali kutoka nakala rudufu hii hayatabadilishwi muundo, vilevyo kama unapofanya nakala rudufu ya muundo wa jedwali pekee bila kuhifadhi data. Ili kufanya mabadiliko kamili ya majedwali kuwa muundo wa nakala rudufu lazima ufanye <em>nakala rudufu kamili ya hifadhi ya data (muundo na data) bila kujitaja kundi</em>.',
	'BackupCompleted'			=> 'Kutengeneza na kuhifadhi nakala rudufu kumemalizika.<br>' .
	'Faili za kifurushi cha Nakala Rudufu zilihifadhiwa katika directory ndogo %1.<br>Kuzipakua tumia FTP (hifadhi muundo wa directory na majina ya faili unapopoakua).<br> Ili kurudisha nakala rudufu au kuondoa kifurushi, nenda kwenye <a href="%2">Rejesha hifadhi ya data</a>.',
	'LogSavedBackup'			=> 'Nakala rudufu ya hifadhi ya data ##%1## imehifadhiwa',
	'Backup'					=> 'Nakala rudufu',
	'CantReadFile'				=> 'Haiwezi kusoma faili %1.',

	// DB Restore module
	'RestoreInfo'				=> 'Unaweza kurejesha kifurushi chochote cha nakala rudufu kilichopatikana, au kuondoa kutoka seva.',
	'ConfirmDbRestore'			=> 'Je, unataka kurejesha nakala rudufu %1?',
	'ConfirmDbRestoreInfo'		=> 'Tafadhali subiri, hii inaweza kuchukua muda.',
	'RestoreWrongVersion'		=> 'Toleo la WackoWiki si sahihi!',
	'DirectoryNotExecutable'	=> 'Directory ya %1 haiyawezi kutekelezwa.',
	'BackupDelete'				=> 'Je, una uhakikiko unataka kuondoa nakala rudufu %1?',
	'BackupDeleteInfo'			=> '',
	'RestoreOptions'			=> 'Chaguzi za ziada za kurejesha:',
	'RestoreOptionsInfo'		=> '* Kabla ya kurejesha <strong>nakala rudufu ya kundi</strong>, ' .
	'majedwali lengwe hayafutwi (ili kuzuia kupotea taarifa kutoka kwa makundi ambayo hayakuwa na nakala rudufu). ' .
	'Kwa hivyo, wakati wa mchakato wa kurejesha, rekodi zinazotokea mara mbili zitatokea. ' .
	'Katika hali ya kawaida, zote zitabadilishwa na rekodi kutoka kwenye nakala rudufu (kwa kutumia SQL <code>REPLACE</code>), ' .
	'lakini ikiwa kitufe hiki kimechaguliwa, rekodi zotezinazotokea mara mbili zitzakataliwa (thamani za sasa za rekodi zitabaki), ' .
	'na rekodi zenye funguo mpya pekee ndio zitaongezwa kwenye jedwali (SQL <code>INSERT IGNORE</code>).<br>' .
	'<strong>Kumbuka</strong>: Unaporejesha nakala rudufu kamili ya tovuti, chaguo hili halina thamani.<br>' .
	'<br>' .
	'** Ikiwa nakala rudufu ina faili za watumiaji (za kimyoote na za kila kurasa, faili za kache, n.k.), ' .
	'katika hali ya kawaida zinachukua nafasi ya faili zilizopo zenye majina sawa na kuwekwa kwenye directory ile ile wakati wa kurejesha. ' .
	'Chaguo hili linaruhusu kuhifadhi nakala za faili za sasa na kurejesha kutoka nakala rudufu faili mpya pekee (zilizokosewa kwenye seva).',
	'IgnoreDuplicatedKeysNr'	=> 'Ruhusu funguo zilizorudiwa kwenye majedwali (usizibadilishe)',
	'IgnoreSameFiles'			=> 'Ruhusu faili zilizo sawa (usizifute)',
	'NoBackupsAvailable'		=> 'Hakuna nakala rudufu zinapatikana.',
	'BackupEntireSite'			=> 'Tovuti yote',
	'BackupRestored'			=> 'Nakala rudufu imerejesha, muhtasari wa ripoti umeambatishwa hapa chini. Ili kufuta kifurushi hiki cha nakala rudufu, bofya',
	'BackupRemoved'				=> 'Nakala rudufu uliyochaguliwa imeondolewa kwa mafanikio.',
	'LogRemovedBackup'			=> 'Nakala rudufu ya hifadhi ya data ##%1## imeondolewa',

	'DbEngineInvalid'			=> 'Injini ya hifadhi ya data si sahihi, inatarajija %1',
	'RestoreStarted'			=> 'Kurejesha kumeanza',
	'RestoreParameters'			=> 'Kwa kutumia vigezo',
	'IgnoreDuplicatedKeys'		=> 'Ruhusu funguo zilizorudiwa',
	'IgnoreDuplicatedFiles'		=> 'Ruhusu faili zilizorudiwa',
	'SavedCluster'				=> 'Kundi iliyohifadhiwa',
	'DataProtection'			=> 'Ulinzi wa Data - %1 imeachwa',
	'AssumeDropTable'			=> 'Dhana %1',
	'RestoreSQLiteDatabase'		=> 'Kurejesha hifadhi ya data ya SQLite',
	'SQLiteDatabaseRestored'	=> 'Hifadhi ya data imerejeshwa kwa mafanikio kutoka:',
	'RestoreTableStructure'		=> 'Kurejesha muundo wa jedwali',
	'RunSqlQueries'				=> 'Tekeleza maagizo ya SQL:',
	'CompletedSqlQueries'		=> 'Imekamilika. Maagizo yaliyotumika:',
	'NoTableStructure'			=> 'Muundo wa majedwali hauhifadhiwa - ruka',
	'RestoreRecords'			=> 'Rejesha maudhui ya majedwali',
	'ProcessTablesDump'			=> 'Pakua na uchakate majedwali pekee',
	'Instruction'				=> 'Maagizo',
	'RestoredRecords'			=> 'rekodi:',
	'RecordsRestoreDone'		=> 'Imekamilika. Idadi jumla ya maingizo:',
	'SkippedRecords'			=> 'Data haijahifadhiwa - ruka',
	'RestoringFiles'			=> 'Kurejesha faili',
	'DecompressAndStore'		=> 'Kufungua compression na kuhifadhi maudhui ya directory',
	'HomonymicFiles'			=> 'faili zenye majina sawa',
	'RestoreSkip'				=> 'ruka',
	'RestoreReplace'			=> 'badilisha',
	'RestoreFile'				=> 'Faili:',
	'RestoredFiles'				=> 'zimerudiwa:',
	'SkippedFiles'				=> 'zimerukwa:',
	'FileRestoreDone'			=> 'Imekamilika. Idadi jumla ya faili:',
	'FilesAll'					=> 'zote:',
	'SkipFiles'					=> 'Faili hazihifadhiwi - ruka',
	'RestoreDone'				=> 'UREJESHO UMEMALIZIKA',

	'BackupCreationDate'		=> 'Tarehe ya Kutengenezwa',
	'BackupPackageContents'		=> 'Maudhui ya kifurushi',
	'BackupRestore'				=> 'Rejesha',
	'BackupRemove'				=> 'Ondoa',
	'RestoreYes'				=> 'Ndiyo',
	'RestoreNo'					=> 'Hapana',
	'LogDbRestored'				=> 'Nakala rudufu ##%1## ya hifadhi ya data imerejeshwa.',

	'BackupArchived'			=> 'Nakala rudufu %1 imearchiviwa.',
	'BackupArchiveExists'		=> 'Kielelezo cha nakala rudufu %1 kipo tayari.',
	'LogBackupArchived'			=> 'Nakala rudufu ##%1## imearchiviwa.',

	// User module
	'UsersInfo'					=> 'Hapa unaweza kubadilisha taarifa za watumiaji wako na chaguzi fulani maalum.',

	'UsersAdded'				=> 'Mtumiaji ameongezwa',
	'UsersDeleteInfo'			=> 'Futa mtumiaji:',
	'EditButton'				=> 'Hariri',
	'UsersAddNew'				=> 'Ongeza mtumiaji mpya',
	'UsersDelete'				=> 'Je, una uhakikiko unataka kuondoa mtumiaji %1?',
	'UsersDeleted'				=> 'Mtumiaji %1 ameondolewa kwenye hifadhi ya data.',
	'UsersRename'				=> 'Badilisha jina la mtumiaji %1 kuwa',
	'UsersRenameInfo'			=> '* Kumbuka: Mabadiliko yatathibitisha kurasa zote zilizotolewa kwa mtumiaji huyo.',
	'UsersUpdated'				=> 'Mtumiaji amesasishwa kwa mafanikio.',

	'UserIP'					=> 'IP',
	'UserSignuptime'			=> 'Muda wa usajili',
	'UserActions'				=> 'Vitendo',
	'NoMatchingUser'			=> 'Hakuna watumiaji wanaot meet vigezo',

	'UserAccountNotify'			=> 'Muarifu mtumiaji',
	'UserNotifySignup'			=> 'mriarifu mtumiaji kuhusu akaunti mpya',
	'UserVerifyEmail'			=> 'weka token ya uthibitisho wa barua pepe na ongeza kiungo cha uthibitisho wa barua pepe',
	'UserReVerifyEmail'			=> 'Tuma token ya uthibitisho wa barua pepe tena',

	// Groups module
	'GroupsInfo'				=> 'Kutoka paneli hii unaweza kusimamiza makundi yako yote ya watumiaji. Unaweza kufuta, kutengeneza na kuhariri makundi yaliyoipo. Zaidi ya hayo, unaweza kuchagua viongozi vya makundi, kubadilisha hali ya kundi ya wazi/iliyofichwa/iliyofungwa na kuweka jina na maelezo ya kundi.',

	'LogMembersUpdated'			=> 'Wanachama wa makundi wamesasishwa',
	'LogMemberAdded'			=> 'Mwanachama ##%1## ameongezwa kwenye kundi ##%2##',
	'LogMemberRemoved'			=> 'Mwanachama ##%1## ameondolewa kwenye kundi ##%2##',
	'LogGroupCreated'			=> 'Kundi jipya ##%1## limeundwa',
	'LogGroupRenamed'			=> 'Kundi ##%1## limebadilishwa jina kuwa ##%2##',
	'LogGroupRemoved'			=> 'Kundi ##%1## limeondolewa',

	'GroupsMembersFor'			=> 'Wanachama wa Kundi',
	'GroupsDescription'			=> 'Maelezo',
	'GroupsModerator'			=> 'Msimamizi',
	'GroupsOpen'				=> 'Wazi',
	'GroupsActive'				=> 'Hai',
	'GroupsTip'					=> 'Bofya ili kuhariri Kundi',
	'GroupsUpdated'				=> 'Makundi yamesasishwa',
	'GroupsAlreadyExists'		=> 'Kundi hili tayari linapo.',
	'GroupsAdded'				=> 'Kundi limeongezwa kwa mafanikio.',
	'GroupsRenamed'				=> 'Kundi limebadilishwa jina kwa mafanikio.',
	'GroupsDeleted'				=> 'Kundi %1 na kurasa zote zinazohusiana zimefutwa kwenye hifadhi ya data.',
	'GroupsAdd'					=> 'Ongeza kundi jipya',
	'GroupsRename'				=> 'Badilisha jina la kundi %1 kuwa',
	'GroupsRenameInfo'			=> '* Kumbuka: Mabadiliko yatathibitisha kurasa zote zilizotolewa kwa kundi hilo.',
	'GroupsDelete'				=> 'Je, una uhakikiko unataka kuondoa kundi %1?',
	'GroupsDeleteInfo'			=> '* Kumbuka: Mabadiliko yatathibitisha wanachama wote waliotolewa kwa kundi hilo.',
	'GroupsIsSystem'			=> 'Kundi %1 ni la mfumo na haliwezi kuondolewa.',
	'GroupsStoreButton'			=> 'Hifadhi Makundi',
	'GroupsEditInfo'			=> 'Ili kuhariri orodha ya makundi chagua kitufe cha redio.',

	'GroupAddMember'			=> 'Ongeza mwanachama',
	'GroupRemoveMember'			=> 'Ondoa Mwanachama',
	'GroupAddNew'				=> 'Ongeza kundi',
	'GroupEdit'					=> 'Hariri Kundi',
	'GroupDelete'				=> 'Ondoa Kundi',

	'MembersAddNew'				=> 'Ongeza mwanachama mpya',
	'MembersAdded'				=> 'Mwanachama mpya ameongezwa kwenye kundi kwa mafanikio.',
	'MembersRemove'				=> 'Je, una uhakikiko unataka kuondoa mwanachama %1?',
	'MembersRemoved'			=> 'Mwanachama ameondolewa kwenye kundi.',

	// Statistics module
	'DbStatSection'				=> 'Takwimu za Hifadhi ya Data',
	'DbTable'					=> 'Jedwali',
	'DbRecords'					=> 'Rekodi',
	'DbSize'					=> 'Ukubwa',
	'DbIndex'					=> 'Index',
	'DbTotal'					=> 'Jumla',

	'FileStatSection'			=> 'Takwimu za Mfumo wa Faili',
	'FileFolder'				=> 'Folda',
	'FileFiles'					=> 'Faili',
	'FileSize'					=> 'Ukubwa',
	'FileTotal'					=> 'Jumla',

	// Sysinfo module
	'SysInfo'					=> 'Taarifa za toleo:',
	'SysParameter'				=> 'Kipimo',
	'SysValues'					=> 'Thamani',

	'WackoVersion'				=> 'WackoWiki',
	'LastWackoUpdate'			=> 'SASisho la mwisho',
	'ServerOS'					=> 'OS',
	'ServerName'				=> 'Jina la seva',
	'WebServer'					=> 'Seva ya wavuti',
	'HttpProtocol'				=> 'Protokoli ya HTTP',
	'DbVersion'					=> 'Hifadhi ya Data',
	'SqlModesGlobal'			=> 'Hali za SQL za Kimyoote',
	'SqlModesSession'			=> 'Hali za SQL za Sesa',
	'IcuVersion'				=> 'ICU',
	'PhpVersion'				=> 'PHP',
	'MemoryLimit'				=> 'Kumbukumbu',
	'UploadFilesizeMax'			=> 'Ukubwa wa kina wa upakiaji',
	'PostMaxSize'				=> 'Ukubwa wa kina wa POST',
	'MaxExecutionTime'			=> 'Muda wa kina wa utekelezaji',
	'SessionPath'				=> 'Njia ya sesa',
	'PhpDefaultCharset'			=> 'Charset chaguo-msiba cha PHP',
	'GZipCompression'			=> 'Ucompression wa GZip',
	'PhpExtensions'				=> 'Upanuzi wa PHP',
	'ApacheModules'				=> 'Moduli za Apache',

	// DB repair module
	'DbRepairSection'			=> 'Karibu Hifadhi ya Data',
	'DbRepair'					=> 'Karibu Hifadhi ya Data',
	'DbRepairInfo'				=> 'Script hili linaweza kuangalia kwa moja kwa moja matatizo ya kawaida ya hifadhi ya data na kuyakaribu. Kukarabibu kunaweza kuchukua muda, kwa hivyo tafadhali subiri.',

	'DbOptimizeRepairSection'	=> 'Karibu na Uboreshe Hifadhi ya Data',
	'DbOptimizeRepair'			=> 'Karibu na Uboreshe Hifadhi ya Data',
	'DbOptimizeRepairInfo'		=> 'Script hiki pia linaweza kujaribu kuboresha hifadhi ya data. Hii inaboresha utendaji katika hali fulani. Kukarabibu na kuboresha hifadhi ya data kunaweza kuchukua muda mrefu na hifadhi ya data itafungwa wakati wa uboreshaji.',

	'TableOk'					=> 'Jedwali la %1 ni sawa.',
	'TableNotOk'				=> 'Jedwali la %1 si sawa. Linaripoti hitilafu ifuatayo: %2. Script hili lita jaribu kukaribu jedwali hili&hellip;',
	'TableRepaired'				=> 'Jedwali la %1 limekaribiwa kwa mafanikio.',
	'TableRepairFailed'			=> 'Imeshindwa kukaribu jedwali la %1. <br>Hitilafu: %2',
	'TableAlreadyOptimized'		=> 'Jedwali la %1 tayali limeboreshwa.',
	'TableOptimized'			=> 'Jedwali la %1 limeboreshwa kwa mafanikio.',
	'TableOptimizeFailed'		=> 'Imeshindwa kuboresha jedwali la %1. <br>Hitilafu: %2',
	'TableNotRepaired'			=> 'Baadhi ya matatizo ya hifadhi ya data hayakuweza karibiwa.',
	'RepairsComplete'			=> 'Kukaribu kumemalizika',

	// Inconsistencies module
	'InconsistenciesInfo'		=> 'Onyesha na rekebisha mafautifuliano, futa rekodi zilizoachwa au uzirekodi kwa mtumiaji / thamani mpya.',
	'Inconsistencies'			=> 'Mautifuliano',
	'CheckDatabase'				=> 'Hifadhi ya Data',
	'CheckDatabaseInfo'			=> 'Inakagua mafautifuliano ya rekodi kwenye hifadhi ya data.',
	'CheckFiles'				=> 'Faili',
	'CheckFilesInfo'			=> 'Inakagua faili zilizoachwa, faili ambazo hakuna marejeleo yaliyobaki kwenye jedwali la faili.',
	'Records'					=> 'Rekodi',
	'InconsistenciesNone'		=> 'Hakuna mafautifuliano ya data yaliyopatikana.',
	'InconsistenciesDone'		=> 'Mafautifuliano ya data yamekamilishwa.',
	'InconsistenciesRemoved'	=> 'Mafautifuliano yameondolewa',
	'Check'						=> 'Kagua',
	'Solve'						=> 'Suluhisha',

	// Bad Behaviour module
	'BbInfo'					=> 'Inaona na kuzuia ufikiaji wa wavuti usiotarajiwa, na kuzuia ufikiaji wa spambots za moja kwa moja.<br>Kwa maelezo zaidi, tafadhali tembelea tovuti ya %1.',
	'BbEnable'					=> 'Wezesha Tabia Mbaya:',
	'BbEnableInfo'				=> 'Mipangilio mengine yote yanaweza kubadilishwa katika folda ya mipangilio %1.',
	'BbStats'					=> 'Tabia Mbaya imezuiwa majaribio %1 ya ufikiaji katika siku 7 zilizopita.',

	'BbSummary'					=> 'Muhtasari',
	'BbLog'						=> 'Kumbukumbu',
	'BbSettings'				=> 'Mipangilio',
	'BbWhitelist'				=> 'Orodha ya ruhusa',

	// --> Log
	'BbHits'					=> 'Mij hits',
	'BbRecordsFiltered'			=> 'Inaonyesha rekodi %1 kati ya %2 zilizochujiwa kwa',
	'BbStatus'					=> 'Hali',
	'BbBlocked'					=> 'Imezuiwa',
	'BbPermitted'				=> 'Imeruhusiwa',
	'BbIp'						=> 'IP',
	'BbGetPost'					=> 'GET/POST',
	'BbUri'						=> 'URI',
	'BbRecordsAll'				=> 'Inaonyesha rekodi zote %1',
	'BbShow'					=> 'Onyesha',
	'BbIpDateStatus'			=> 'IP/Tarehe/Hali',
	'BbHeaders'					=> 'Vichwa',
	'BbEntity'					=> 'Kiumbe',

	'BbSearchPlaceholder'        => 'Tafuta UA, URI, IP, host, support_key, hali…',
	'BbFilterAnyCategory'        => 'Kategoria yoyote',
	'BbFilterAnyMethod'          => 'Njia yoyote',
	'BbFilterAnyStatus'          => 'Hali yoyote',
	'BbFilterBlockedOnly'        => 'Imezuiwa pekee',
	'BbFilterPermittedOnly'      => 'Imeruhusiwa pekee',
	'BbFilterApply'              => 'Tumia',
	'BbFilterClear'              => 'Futa vichujio',
	'BbChipSearch'               => 'Tafuta',
	'BbChipCategory'             => 'Kategoria',
	'BbChipMethod'               => 'Njia',
	'BbChipStatus'               => 'Hali',
	'BbChipRemove'               => 'Ondoa kichujio hiki',
	'BbFilterByCategory'         => 'Chuja kwa kategoria hii',
	'BbSearchBySupportKey'       => 'Tafuta funguo hili wa msaada',

	// === Check flag (operator-marked records, exempt from autodelete) ===
	'BbFilterAnyCheck'         => 'Hali yoyote ya ukaguzi',
	'BbFilterCheckedOnly'      => 'Imekaguliwa pekee',
	'BbFilterUncheckedOnly'    => 'Haikaguliwa pekee',
	'BbChipCheck'              => 'Hali ya ukaguzi',
	'BbChecked'                => 'imekaguliwa',
	'BbUnchecked'              => 'haikaguliwa',
	'BbActionCheck'            => 'kagua',
	'BbActionUncheck'          => 'ondoa ukaguzi',
	'BbRowChecked'             => 'Kumbukumbu imewekwa alama kuwa imekaguliwa',
	'BbRowUnchecked'           => 'Ukaguzi wa kumbukumbu umeondolewa',
	'BbRowCheckedHint'         => 'Rekodi hii imekaguliwa — haifutwi kiotomatiki',
	'BbRowUncheckedHint'       => 'Weka alama rekodi hii ili kuiweka hatua ya kufutwa kiotomatiki',
	'BbBulkCheckSelected'      => 'Weka alama kuwa imekaguliwa',
	'BbBulkUncheckSelected'    => 'Ondoa alama ya ukaguzi',
	'BbBulkChecked'            => 'Maingizo %1 yamewekwa alama kuwa yamekaguliwa',
	'BbBulkUnchecked'          => 'Maingizo %1 yameondolewa alama ya ukaguzi',

	// --> Whitelist
	'BbOptionsSaved'			=> 'Chaguzi zimehifadhiwa.',
	'BbWhitelistHint'			=> 'Kutoa kwenye orodha ya ruhusa bila kutaratibu KUTATATIZA kulinzwa na spam, au kusababisha Tabia Mbaya kuacha kufanya kazi kabisa! USIWEKE KWENYE ORODHA YA RUHUSA isipokuwa una uhakikiko wa 100% kwamba unapaswa kufanya hivyo.',
	'BbIpAddress'				=> 'Anwani ya IP',
	'BbIpAddressInfo'			=> 'Anwani za IP au masafa ya anwani kwa muundo wa CIDR zilizowekwa kwenye orodha ya ruhusa (moja kwa kila mstari)',
	'BbUrl'						=> 'URL',
	'BbUrlInfo'					=> 'Vipande vya URL vinavyoonanza na / baada ya jina la mwenyeji wa tovuti yako (moja kwa kila mstari)',
	'BbUserAgent'				=> 'Mfumo wa Mtumiaji',
	'BbUserAgentInfo'			=> 'Mnyororo wa mfumo wa mtumiaji uliowekwa kwenye orodha ya ruhusa (moja kwa kila mstari)',

	// --> Settings
	'BbSettingsUpdated'			=> 'Mipangilio ya Tabia Mbaya imesasishwa',
	'BbLogRequest'				=> 'Kurekodi ombi la HTTP',
	'BbLogVerbose'				=> 'Kina',
	'BbLogNormal'				=> 'Kawaida (inapendekezwa)',
	'BbLogOff'					=> 'Usirekodi (haipendekezwi)',
	'BbSecurity'				=> 'Usalama',
	'BbStrict'					=> 'Ukaguzi mkali',
	'BbStrictInfo'				=> 'huzuia spam zaidi lakini inaweza kuzuia baadhi ya watu',
	'BbOffsiteForms'			=> 'Ruhusu fomu kutoka kwenye tovuti nyingine',
	'BbOffsiteFormsInfo'		=> 'inahitajika kwa OpenID; inaongeza spam inayopokelewa',
	'BbHttpbl'					=> 'http:BL',
	'BbHttpblInfo'				=> 'Ili kutumia vipengele vya http:BL vya Tabia Mbaya lazima uwe na %1',
	'BbHttpblKey'				=> 'Ufunguo waUfikiaji wa http:BL',
	'BbHttpblThreat'			=> 'Kiwango cha Chini cha Tishio (25 inapendekezwa)',
	'BbHttpblMaxage'			=> 'Umri wa Kina wa Data (30 inapendekezwa)',
	'BbReverseProxy'			=> 'Proxy ya Kujitengua/Kusambaza Mzigo',
	'BbReverseProxyInfo'		=> 'Ukiwa unatumia Tabia Mbaya nyuma ya proxy ya kujitengua, kusambaza mzigo, kiakselerator cha HTTP, kache ya maudhui au teknolojia kama hiyo, washa chaguo la Reverse Proxy.<br>' .
	'Ukwa kamba ya proxy za kujitengua mbili au zaidi kati ya seva yako na mtandao wa umma, lazima ueleze <em>nyote</em> za masafa ya anwani za IP (katika muundo wa CIDR) za proxy zako zote za kujitengua, wasambaza mzigo, n.k. Vinginevyo, Tabia Mbaya inaweza isielewe anwani halisi ya IP ya mteja.<br>' .
	'Zaidi ya hayo, seva zako za proxy za kujitengua lazima ziweke anwani ya IP ya mteja wa mtandao wa umma aliyopokea ombi katika kichwa cha HTTP. Ikiwa hutotoi kichwa, %1 hutatumiwa. Seva nyingi za proxy tayari zinaunga mkono X-Forwarded-For na basemeshitaji kuhakikisha kuwa imewashwa kwenye proxy zako. Majina mengine ya kichwa yanayotumika kawaida ni %2 na %3.',
	'BbReverseProxyEnable'		=> 'Washa Reverse Proxy',
	'BbReverseProxyHeader'		=> 'Kichwa chenye anwani ya IP ya wateja wa mtandao wa umma',
	'BbReverseProxyAddresses'	=> 'Anwani za IP au masafa ya anwani kwa muundo wa CIDR za proxy zako (moja kwa kila mstari)',

	'BbBehavioral'           => 'Uchambuzi wa Tabia',
	'BbEnableBehavioral'     => 'Washa uchambuzi wa tabia (kutambua viwango vya ajili, mifumo inayobadilika ya mtumiaji/IP)',
	'BbEnableBehavioralInfo' => 'Inafuatilia mifumo ya maombi kwa kila sesa. Ni salama kuendelea kuwa imewashwa.',
	'BbEnableFingerprinting' => 'Washa utambuzi wa vidole vya TLS/HTTP/2 (JA3, H2, mpangilio wa vichwa)',
	'BbEnableFingerprintingInfo' => 'Huzuia vidole vya hasa tu. Inahitaji enable_fingerprinting=true. Inaweza kusababisha matokeo ya hasa kwenye vivinjari vya zamani na proxy.',
	'BbInspectJson'          => 'Chunguza miili ya maombi ya JSON kwa mashambulizi',
	'BbInspectJsonInfo'      => 'ONYO: H breaks API za AJAX/JSON (muundo wa wiki, vipande vya msimbo husababisha matokeo ya hasa). Acha IMEZIMWA.',
	'BbInspectMultipart'     => 'Chunguza miili ya multipart/form-data kwa mashambulizi',
	'BbInspectMultipartInfo' => 'ONYO: H breaks upakiaji wa faili. Acha IMEZIMWA.',

	'BbEnableClientHints'      => 'Washa ukaguzi wa Client Hints',
	'BbEnableClientHintsInfo'  => 'Thibitisha vichwa cha Sec-CH-UA dhidi ya User-Agent ili kugundua vivinjari vya udanganyifu (Chrome 89+).',
	'BbEnableAgentic'          => 'Washa kugundua Tabia ya AI',
	'BbEnableAgenticInfo'      => 'Tambua mifumo ya AI: thinking-then-fetch, urambazaji si wa moja kwa moja, lengo la hasa.',
	'BbStrictSearchEngines'    => 'Injini za utafutaji zilizo mkali',
	'BbStrictSearchEnginesInfo' => 'Tumia ukaguzi mkali zaidi kwa roboti za injini za utafutaji ambazo hazijathibitishwa (Googlebot, Bingbot, …) kabla ya kuziruhusu kupita.',
	'BbEnableDynamicIp'        => 'Washa kupata masafa ya IP za moja kwa moja',
	'BbEnableDynamicIpInfo'    => 'Pata masafa rasmi ya IP kutoka Google, Bing, OpenAI, Anthropic, Apple, n.k. (kache ya saa 24, mbadala wa siku 7 ikiwa imeingi).',

	'BbAiCrawlers'           => 'Udhibiti wa AI Crawlers',
	'BbBlockUnverifiedAi'    => 'Zuzuia AI crawlers ambayo hawakuthibitishwa',
	'BbBlockUnverifiedAiInfo' => 'Inazuia AI crawlers zinazoshindwa uthibitisho wa DNS/IP (roboti wa udanganyifu).',
	'BbStrictAi'             => 'Hali mkali ya AI (zuzuia hata AI zilizothibitishwa ambazo haziruhusiwi)',
	'BbStrictAiInfo'         => 'Inazuia AI crawlers ZOTE hazizokuwa kwenye orodha ya ruhusiwa, hata zile zilizothibitishwa.',
	'BbAllowedAiCrawlers'    => 'Token za AI crawlers zilizoruhusiwa (moja kwa kila mstari)',
	'BbAllowedAiCrawlersInfo' => 'Token: GPTBot, ClaudeBot, Google-Extended, PerplexityBot, Meta-ExternalAgent, Applebot-Extended, CCBot, ia_archiver',

	'BbDnsbl'                => 'DNSBL / http:BL',
	'BbDnsblEnabled'         => 'Washa ukaguzi wa DNSBL',
	'BbDnsblLists'           => 'Orodha za DNSBL (moja kwa kila mstari)',
	'BbDnsblListsInfo'       => 'Chaguo-msiba: zen.spamhaus.org, bl.spamcop.net',

	'BbRateLimits'           => 'Kupunguza Kasi',
	'BbRateLimitEnabled'     => 'Washa kupunguza kasi',
	'BbRateGlobalRequests'   => 'Maombi ya jumla kwa kila dirisha',
	'BbRateGlobalWindow'     => 'Dirisha la jumla (sekunde)',
	'BbRatePerMinuteRequests'=> 'Maombi kwa dakika',
	'BbRatePerMinuteWindow'  => 'Dirisha la dakika (sekunde)',
	'BbRatePostRequests'     => 'Maombi ya POST kwa kila dirisha',
	'BbRatePostWindow'       => 'Dirisha la POST (sekunde)',
	'BbRateLoginRequests'    => 'Maombi ya kuingia kwa kila dirisha',
	'BbRateLoginWindow'      => 'Dirisha la kuingia (sekunde)',

	'BbChallenge'            => 'Mfumo wa Changamoto',
	'BbChallengeEnabled'     => 'Washa changamoto',
	'BbChallengeProvider'    => 'Mtoaji wa changamoto',
	'BbChallengeSiteKey'     => 'Ufunguo wa tovuti',
	'BbChallengeSecretKey'   => 'Ufunguo wa siri',
	'BbRecaptchaMinScore'    => 'Alama ya chini ya reCAPTCHA v3',

	'BbPerformance'          => 'Utendaji',
	'BbSkipExtensions'       => 'Viongezeo vya kurukwa (moja kwa kila mstari)',
	'BbSkipPaths'            => 'Mianzono ya njia za kurukwa (moja kwa kila mstari)',

	'BbGeoip'                => 'Kuzuia kwa GeoIP / ASN',
	'BbGeoipEnabled'         => 'Washa utafutaji wa GeoIP',
	'BbGeoipDbPath'          => 'Njia ya hifadhi ya MaxMind',
	'BbBlockedCountries'     => 'Nchi zilizozuiwa (msimbo za ISO, moja kwa kila mstari)',
	'BbBlockedAsns'          => 'ASN zilizozuiwa (moja kwa kila mstari)',

	'BbBlockPage'                  => 'Kurasa ya Kuzuiwa',
	'BbShowDetailedBlockPage'      => 'Onyesha kurasa ya kuzuia kwa maelezo',
	'BbShowDetailedBlockPageInfo'  => 'Onyesha sababu, URI ya ombi, na ufunguo wa msaada wa kiufundi kwenye kurasa ya kuzuia. Inapendekezwa kwa mazingira ya uzalishaji.',
	'BbShowContactInfo'            => 'Onyesha taarifa za mawasiliano kwenye kurasa ya kuzuia',
	'BbShowContactInfoInfo'        => 'Onyesha barua pepe ya msimamizi kwenye kurasa ya kuzuia (haina athari hadi kurasa ya kuzuia kwa maelezo iwe imewashwa).',
	'BbSettingsSaveFailed'         => 'Imeshindwa kuhifadhi mipangilio ya Tabia Mbaya',

	// === Basic section ===
	'BbBasicSection'      => 'Mipangilio ya msingi',
	'BbAdvancedSection'   => 'Mipangilio ya kina',
	'BbAdvancedHint'      => 'Watumiaji wengi hawatahitaji kubadilisha hizi.',

	// === Basic knobs ===
	'BbPreset'            => 'Mipangilio ya robot',
	'BbPresetInfo'        => 'Ni roboti gani watambuliwe. "minimal" (chaguo-msiba) ni ya haraka zaidi; "full" ni ya kina zaidi.',
	'BbStrictness'        => 'Nia ya kuzuia',
	'BbStrictnessInfo'    => 'monitor-only inarekodi lakini haikuzuia chochote; normal inazuia washambulizi waliohakikiwa; strict inazuia kwa mkali.',
	'BbLoggingMode'       => 'Kurekodi',
	'BbLoggingModeInfo'   => 'Kawaida (inapendekezwa), Kina (inarekodi kila ombi), Imezimwa',
	'BbLogModeNormal'     => 'Kawaida',
	'BbLogModeVerbose'    => 'Kina',
	'BbLogModeOff'        => 'Imezimwa',
	'BbBehindProxy'       => 'Tovuti iko nyuma ya proxy ya kujitengua au CDN',
	'BbBehindProxyInfo'   => 'Washa ikiwa uko nyuma ya Cloudflare, AWS, GCP, Fastly, n.k. Lazima uongeze masafa ya IP za proxy katika sehemu ya kina — bila yeye, anwani halisi za IP za wateja haziwezi kubainishwa.',

	// === Advanced section headers ===
	'BbAdvCore'           => 'Msingi',
	'BbAdvReverseProxy'   => 'Proxy ya Kujitengua',
	'BbAdvAiCrawlers'     => 'Crawler za AI',
	'BbAdvBotCategories'  => 'Kategoria za Roboti',
	'BbAdvDnsVerification'=> 'Uthibitisho wa DNS',
	'BbAdvRateLimits'     => 'Kupunguza Kasi',
	'BbAdvHeadDetection'  => 'Kugundua Maombi ya HEAD',
	'BbAdvAssetScraping'  => 'Kugundua Kunyakusa Rasilimali',
	'BbAdvDynamicIp'      => 'Masafa ya IP za Moja kwa Moja',
	'BbAdvOnDemandRefresh'=> 'M refresh ya IP kwa Mahitaji',
	'BbAdvHttpbl'         => 'Project Honeypot http:BL',
	'BbAdvDnsbl'          => 'DNSBL',
	'BbAdvChallenge'      => 'Changamoto / CAPTCHA',
	'BbAdvPerformance'    => 'Utendaji',
	'BbAdvGeoip'          => 'Kuzuia kwa GeoIP / ASN',
	'BbAdvFingerprints'   => 'Vidole vya TLS / HTTP/2',
	'BbAdvCustomRules'    => 'Sheria za Kijaji',
	'BbAdvBlockPage'      => 'Kurasa ya Kuzuiwa',

	// === on_demand_ip_refresh cloud providers ===
	'BbCloudProviderAws'        => 'AWS',
	'BbCloudProviderCloudflare' => 'Cloudflare',
	'BbCloudProviderFastly'     => 'Fastly',
	'BbCloudProviderGcp'        => 'Google Cloud',
	'BbCloudProvidersInfo'      => 'Punguza on-demand refresh kwa watoja maalum. Tupu = wote wanne.',

	// === Log retention ===
	'BbAdvLogRetention'              => 'Uhifadhi wa Kumbukumbu',
	'BbLogRetentionEnabled'          => 'Washa kufuta kumbukumbu kiotomatiki',
	'BbLogRetentionEnabledInfo'      => 'Futa safu za kumbukumbu za zamani kuliko dirisha la kuhifadhi kwa kwa vipindi vya kawaida. Inapendekezwa kwa tovuti zisizo na ufikiaji wa cron.',
	'BbLogRetentionMaxAgeDays'       => 'Dirisha la kuhifadhi (siku)',
	'BbLogRetentionMaxAgeDaysInfo'   => 'Safu za zamani kuliko hizi zinafutwa. Chaguo-msiba: 7. Thamani za kawaida: 7, 14, 30, 90.',
	'BbLogRetentionMaxRows'          => 'Idadi kubwa zaidi ya safu (0 = hakuna kizingiti)',
	'BbLogRetentionMaxRowsInfo'      => 'Ikiwa imewekwa, safu za zamani zinafutwa kila jedwali linapozidi ukubwa huu, bila kujali umri. Inafaa kwa tovuti zenye trafiki nyingi.',
	'BbLogRetentionProbability'       => 'K denominator (1 kati ya N)',
	'BbLogRetentionProbabilityInfo'   => '1 kati ya N maombi yanayagengeza kizingiti cha umri. Zaidi = mzigo mdogo wa hifadhi ya data. Chaguo-msiba: 1000.',
	'BbLogRetentionMinInterval'      => 'Kipindi cha chini kati ya safi za kufuta (sekunde)',
	'BbLogRetentionMinIntervalInfo'  => 'Kizingiti cha chini kabisa cha mara ya kufuta. Chaguo-msiba: 21600 (saa 6).',
	'BbLogRetentionLockTtl'          => 'TTL ya kufungiwa kwa safi (sekunde)',
	'BbLogRetentionLockTtlInfo'      => 'Muda ambapo kiziba cha kufuta kinashikiliwa. Chaguo-msiba: 600 (dakika 10).',

	// === misc new fields ===
	'BbDnsVerificationEnabled'  => 'Washa uthibitisho wa DNS',
	'BbDnsVerificationInfo'     => 'Thibitisha madai ya roboti (kwa mfano Googlebot) kwa kuangalia DNS ya kurudi. Inakundua roboti wa udanganyifu.',
	'BbDnsTimeoutMs'            => 'Muda wa mwisho wa DNS (ms)',
	'BbDnsPositiveTtl'          => 'TTL ya kache chanya (sekunde)',
	'BbDnsNegativeTtl'          => 'TTL ya kache hasi (sekunde)',
	'BbDnsRequireForward'       => 'Hitaji uthibitisho wa kurudi (PTR + rekodi ya A zinalingana)',
	'BbDnsRequireForwardInfo'   => 'Inakundua udanganyifu wa PTR lakini inongeza latency na hatari ya matokeo ya hasa kwa IPv6.',

	'BbHeadRefererExemptPaths'  => 'Njia zinazotenguliwa na HEAD (moja kwa kila mstari)',
	'BbHeadRefererExemptInfo'   => 'Njia ambapo HEAD bila Referer ni halali (kwa mfano /api/, /wp-json/).',

	'BbAssetExtensionsLabel'    => 'Viongezeo vya rasilimali vya kulindwa (moja kwa kila mstari)',
	'BbAssetExtensionsInfo'     => 'Aina za faili zinazofuatiliwa kwa kunyakusa moja kwa moja bila kupakiawa kurasa.',

	'BbOnDemandBotIds'          => 'Vitambulisho vya roboti vya k refresh (tupu = zote)',
	'BbOnDemandBotIdsInfo'      => 'Punguza refresh kwa roboti maalum. Acha tupu ili ku refreshed bots zote zilizorekodiwa.',
	'BbOnDemandProbability'     => 'K denominator (1 kati ya N)',
	'BbOnDemandMinAge'          => 'Umri wa chini wa kache (sekunde)',
	'BbOnDemandLockTtl'         => 'TTL ya kiziba (sekunde)',
	'BbOnDemandCacheTtl'        => 'TTL ya kache (sekunde)',
	'BbOnDemandFeedTimeout'     => 'Muda wa mwisho wa kupakua feed (sekunde)',

	'BbDynamicIpTtl'            => 'TTL ya kache (sekunde)',
	'BbDynamicIpFeeds'          => 'Feed za k refresh (moja kwa kila mstari)',

	// === Time-window selector / dashboards ===
	'BbLastSeen'             => 'Mara ya mwisho kuonekana',
	'BbSeverity'             => 'Kiwango cha ukali',
	'BbStatusBreakdown'      => 'Uchambuzi wa hali',
	'BbBotBreakdown'         => 'Uchambuzi wa roboti',
	'BbTopBlocked'           => 'Anwani za IP zilizozuiwa zaidi',
	'BbGeoSummary'           => 'Muhtasari wa kijiografia',
	'BbCountry'              => 'Nchi',
	'BbAsn'                  => 'ASN',
	'BbVerifiedPct'          => 'Imehakikiwa %',
	'BbNoData'               => 'Hakuna data kwa dirisha lililochaguliwa',
	'BbCategory'             => 'Kategoria',
	'BbResponseTime'         => 'Muda wa majibu',
	'BbDateCol'              => 'Muda / IP / Hali',
	'BbSelectRow'            => 'Chagua safu',

	// === Active-filter chips ===
	'BbChipSlow'             => 'Polepole pekee',
	'BbChipDate'             => 'Masafa ya tarehe',
	'BbChipResolved'         => 'Imeshatuliwa',
	'BbChipStatusCode' => 'Msimbo wa hali',
	'BbChipIp'         => 'IP',
	'BbChipUa'         => 'UA',
	'BbChipUri'        => 'URI',
	'BbChipJa3'        => 'JA3',
	'BbChipAsn'        => 'ASN',
	'BbChipCountry'    => 'Nchi',

	// === Manage view additions ===
	'BbViewHeaders'          => 'Onyesha vichwa',
	'BbViewBody'             => 'Onyesha mwili',
	'BbViewContentLabel'     => 'Maudhui',
	'BbViewModeFull'         => 'Kamili (inaonyeshwa kila wakati)',
	'BbViewModeTeaser'       => 'Onyesho la kwanza (bofya kupanua)',
	'BbViewModeHidden'       => 'Imefichwa (onyesha kwa mahitaji)',
	'BbHide'                 => 'ficha',
	'BbChars'                => 'herufi',

	// === Custom rules ===
	'BbCustomRules'                => 'Sheria za Kijaji',
	'BbCustomRulesLabel'           => 'Sheria za kijaji (kitufe kimoja cha JSON kwa kila mstari)',
	'BbCustomRulesInfo'            => 'Kila mstari ni kitufe cha JSON chenye funguo: type (ip|ua_regex|ua_contains|asn|country|header), value, action (allow|block|challenge|log), na id. Mfano: {"type":"ua_regex","value":"/Googlebot/i","action":"log","id":"audit_googlebot"}',

	// === Body scan ===
	'BbBodyScanSkipFields'         => 'Sehemu za kurukwa katika uchambuzi wa mwili',
	'BbBodyScanSkipFieldsInfo'     => 'Jina la sehemu moja kwa kila mstari. Sehemu zilizoorodheshwa zinarekukwa wakati wa uchunguzi wa mwili kwa SQL/XSS.',

	// === Advanced filters ===
	'BbAdvancedFilters'     => 'Vichujio vya kina',
	'BbDateFrom'            => 'Kutoka',
	'BbDateTo'              => 'Kwenda',
	'BbJa3'                 => 'Hash ya JA3',
	'BbSlowOnly'            => 'Maombi ya polepole pekee (>1s)',

	// === Resolved workflow ===
	'BbResolvedActive'      => 'Hai pekee',
	'BbResolvedOnly'        => 'Imeshatuliwa pekee',
	'BbResolvedAll'         => 'Hai + imeshatuliwa',
	'BbResolved'            => 'imeshatuliwa',
	'BbActionResolve'       => 'tatua',
	'BbActionUnresolve'     => 'ondoa ufumbuli',
	'BbRowResolved'         => 'Kumbukumbu imewekwa alama kuwa imeshatuliwa',
	'BbRowUnresolved'       => 'Kumbukumbu imeondolewa alama kuwa haijasbatuliwa',

	// === Bulk actions ===
	'BbBulkDeleteSelected'      => 'Futa zilizochaguliwa',
	'BbBulkWhitelistSelected'   => 'Weka IP kwenye orodha ya ruhusa',
	'BbBulkResolveSelected'     => 'Weka alama kuwa imeshatuliwa',
	'BbBulkUnresolveSelected'   => 'Weka alama kuwa haijasbatuliwa',
	'BbBulkHint'                => 'Weka alama kwenye safu kwanza, kisha bofya kitendo.',
	'BbNoItemsSelected'         => 'Hakuna vimechaguliwa',
	'BbBulkDeleted'             => 'Kumbukumbu %1 zimefutwa',
	'BbBulkWhitelisted'         => 'IP %1 zimeongezwa kwenye orodha ya ruhusa',
	'BbBulkResolved'            => 'Maingizo %1 yamewekwa alama kuwa yameshatuliwa',
	'BbBulkUnresolved'          => 'Maingizo %1 yamewekwa alama kuwa hayajasbatuliwa',
	'BbMarkAll'                 => 'Weka alama kwenye safu zote za kurasa hii',
	'BbMarkNone'                => 'Ondoa alama kwenye safu zote',

	'BbBulkFailed'              => 'Haikuwezi kusasisha safu zilizochaguliwa. Angalia hifadhi ya data au jaribu tena.',
	'BbBulkWhitelistedNone'     => 'Hakuna IP mpya zilizoongezwa — IP zote zilizochaguliwa tayari zilikuwa kwenye orodha ya ruhusa.',

	// === Verified badge ===
	'BbVerified'             => 'imehakikiwa',
	'BbUnverified'           => 'haijathibitishwa',

	// === ResultCode enum mapping (BbStatus_<code>) ===
	'BbStatus_allowed'                    => 'Ombi lime ruhusiwa',
	'BbStatus_blocked.bot'                => 'Robot anayejulikana amezuiwa',
	'BbStatus_blocked.ai_crawler'         => 'AI crawler amezuiwa',
	'BbStatus_blocked.seo_crawler'        => 'SEO crawler amezuiwa',
	'BbStatus_blocked.malicious_ua'       => 'User-Agent hasidi',
	'BbStatus_blocked.attack_pattern'     => 'Mzigo wa mashambulizi umegunduliwa',
	'BbStatus_blocked.dnsbl'              => 'Mlinganisho wa DNSBL',
	'BbStatus_blocked.httpbl'             => 'Mlinganisho wa http:BL',
	'BbStatus_blocked.behavioral'         => 'Mautifuliano ya tabia',
	'BbStatus_blocked.fingerprint'        => 'Kidole cha hasa',
	'BbStatus_blocked.rate_limit'         => 'Kizingiti cha kasi kimekuzwa',
	'BbStatus_blocked.custom_rule'        => 'Mlinganisho wa sheria ya kijaji',
	'BbStatus_blocked.geoip'              => 'Kuzuia kwa GeoIP',
	'BbStatus_blocked.residential_proxy'  => 'Proxy ya miishi imezuiwa',
	'BbStatus_challenge.required'         => 'Changamoto inahitajika',
	'BbStatus_challenge.failed'           => 'Changamoto imeshindwa',
	'BbStatus_error.internal'             => 'Hitilafu ya ndani',
	'BbStatus_error.configuration'        => 'Hitilafu ya mipangilio',

	// === Time-window tabs ===
	'BbWindow24h' => 'Saa 24 zilizopita',
	'BbWindow7d'  => 'Siku 7 zilizopita',
	'BbWindow30d' => 'Siku 30 zilizopita',
	'BbWindowAll' => 'Muda wote',

	// === Preset dropdown ===
	'BbPresetMinimal'        => 'Minimal (chaguo-msiba)',
	'BbPresetFull'           => 'Kamili',
	'BbPresetVerifiedOnly'   => 'Waliohakikiwa pekee',
	'BbPresetNoAi'           => 'Hakuna-AI',
	'BbPresetNoSeo'          => 'Hakuna-SEO',
	'BbPresetEuOnly'         => 'EU pekee',
	'BbPresetHumanOnly'      => 'Binadamu pekee',
	'BbPresetCustom'         => 'Maalum',

	// === Strictness dropdown ===
	'BbStrictnessMonitorOnly' => 'Kufuatilia pekee',
	'BbStrictnessNormal'      => 'Kawaida',
	'BbStrictnessStrict'      => 'Mkali',

	// === Challenge provider dropdown ===
	'BbChallengeProviderBuiltin'   => 'Jengo la ndani (PoW)',
	'BbChallengeProviderHcaptcha'  => 'hCaptcha',
	'BbChallengeProviderRecaptcha' => 'reCAPTCHA v3',
	'BbChallengeProviderTurnstile' => 'Cloudflare Turnstile',

	// === Head Request Detection (newly translated form labels) ===
	'BbEnableHeadRequest'        => 'Washa kugundua maombi ya HEAD',
	'BbHeadRequireReferer'       => 'Hitaji Referer kwenye HEAD',
	'BbHeadFloodThreshold'       => 'Kizingiti cha maflood (kwa kila sesa)',
	'BbHeadProbeThreshold'       => 'Kizingiti cha uchunguzi (kwa kila IP / dakika 5)',

	// === Asset Scraping (newly translated form labels) ===
	'BbEnableAssetScraping'        => 'Washa kugundua kunyakusa rasilimali',
	'BbAssetNoRefererThreshold'    => 'Kizingiti cha hakuna referer (kwa kila IP / saa)',
	'BbAssetOnlySessionThreshold'  => 'Kizingiti cha sesa ya rasilimali pekee',
	'BbAssetPatternThreshold'      => 'Kizingiti cha mfululizo (kwa kila IP / dakika 5)',

	// === Dynamic IP Ranges ===
	'BbEnableDynamicIpRanges' => 'Washa masafa ya IP za moja kwa moja',

	// === On-demand IP Refresh ===
	'BbEnableOnDemandRefresh'    => 'Washa k refresh kwa mahitaji',
	'BbOnDemandRefreshInfo'      => 'Onyesha cache ya masafa ya IP wakati wa maombi. Tumia unapopewa nafasi ya cron.',
	'BbOnDemandBotIdsPlaceholder' => 'googlebot, gptbot, claude…',

	// === Fingerprint field labels ===
	'BbFpBadJa3'          => 'JA3 mbaya',
	'BbFpBadH2'           => 'H2 mbaya',
	'BbFpBotHeaderOrders' => 'Mpangilio wa Vichwa wa Roboti',
	'BbFpExpectedJa3'     => 'JA3 inayo tarajiwa',

	// === Bot category list titles + hint ===
	'BbListBlocked'   => 'Imizuiwa',
	'BbListChallenge' => 'Changamoto (CAPTCHA)',
	'BbListLogOnly'   => 'Rekodi pekee (hakuna utekelezaji)',
	'BbListAllowed'   => 'Imeruhusiwa kwa uwazi',
	'BbListHint'      => 'Kategoria katika orodha hii hupata kitendo bila kujali chaguo-msiba cha kategoria.',

	// === Bot category dropdown labels (manage filter) ===
	'BbCatSearchEngine'    => 'Injini ya Utafutaji',
	'BbCatAiCrawler'       => 'Crawler ya AI',
	'BbCatSocialCrawler'   => 'Crawler ya Mitandao ya Kijamii',
	'BbCatSeoCrawler'      => 'Crawler ya SEO',
	'BbCatArchiveCrawler'  => 'Crawler ya Kumbukumbu',
	'BbCatMonitoring'      => 'Ufuatiliaji',
	'BbCatFeedReader'      => 'Msomaji wa Feed',
	'BbCatShoppingCrawler' => 'Crawler ya Ununuzi',
	'BbCatCloudInfra'      => 'Miundombinu ya Wingu',
	'BbCatSecurityScanner' => 'Kichanganuzi cha Usalama',
	'BbCatResidentialProxy'=> 'Proxy ya Miishi',
	'BbCatMalicious'       => 'Hasidi',
	'BbCatUnknown'         => 'Haijulikani',

	// === Placeholders ===
	'BbJa3Placeholder' => 'hash ya herufi 32',

	// === Summary severity group labels ===
	'BbSevAttackPatterns' => 'Mifumo ya mashambulizi',
	'BbSevChallenges'     => 'Changamoto zilizotolewa',
	'BbSevPermitted'      => 'Zilizoruhusiwa',
	'BbSevErrors'         => 'Hitilafu',

	// === Summary table column (was used but missing from set) ===
	'BbCategories' => 'Kategoria',

	'BbResultBreakdown'    => 'Uchambuzi wa matokeo',
	'BbBreakdownBlocked'   => 'Imizuiwa',
	'BbBreakdownMonitored' => 'I>fuatiliwa',
	'BbBreakdownAllowed'   => 'Imiruhusiwa',
	'BbViewAllInLog'       => 'Onyesha zote kwenye kumbukumbu',
	'BbAllowedHintVerbose' => 'Traffic iliyoruhusiwa huandikwa tu logging ya verbose inapowezwa. Badilisha logging_mode=verbose katika Mipangilio ili kuona kinachopita.',


// Mail queue operational messages
	'tool_mailqueue' => [
		'name' => 'Foleni ya barua',
		'title' => 'Afya ya foleni ya barua',
	],
	'MailQueueCliHint' => 'Endesha %1 kutoka cron au systemd kupunguza foleni. Acha kuingiza barua mpya na punguza foleni kabla ya kurudi kwenye utoaji wa moja kwa moja.',
	'MailQueueAsync' => 'Utoaji usio wa moja kwa moja:',
	'MailQueueOldest' => 'Ujumbe wa zamu zaidi (UTC):',
	'MailQueueWorkers' => 'Wafanyakazi',
	'MailQueueNoWorkers' => 'Hakuna mfanyakazi aliyeripoti kazi bado. Idadi ya foleni pekee haitoshi kuthibitisha utoaji ni mzima.',
	'MailQueueWorker' => 'Mfanyakazi',
	'MailQueueStopped' => 'Imesimama (UTC)',
	'MailQueueLastResult' => 'Matokeo ya mwisho',
	'MailQueueRecent' => 'Ujumbe wa hivi karibuni',
	'MailQueueEmpty' => 'Foleni ni tupu.',
	'MailQueueAttempts' => 'Majaribio',
	'MailQueueErrorClass' => 'Aina ya kosa',
	'MailQueueRetryNow' => 'Weke tena foleni',
	'MailQueueRetryDone' => 'Ujumbe umewekwa tena foleni. Hakuna barua iliyotumwa kutoka kwa paneli ya usimamizi.',
	'MailQueueDeleteDone' => 'Metadata ya ujumbe wa mwisho imefutwa.',
	'MailQueueActionFailed' => 'Kitendo cha foleni kimeshindwa kwa sababu hali ya ujumbe imebadilika au kitendo hakiruhusiwi.',
	'MailQueueEnable' => 'Weka barua zinazotoka kwenye foleni:',
	'MailQueueEnableInfo' => 'Hifadhi barua zinazotoka kwa mfanyakazi wa CLI badala ya kuzituma wakati wa ombi la mgeni. Endesha mfanyakazi kabla ya kuwezesha chaguo hili.',
	'MailQueueDigestInterval' => 'Muda wa muhtasari wa ufuatiliaji kwa sekunde (0 = utoaji wa haraka):',
	'TestEmailQueued' => 'Barua ya majaribio imewekwa foleni.<br>Endesha mfanyakazi wa foleni ya barua kuifanya ifikishwe.',
	'MassemailQueued' => 'Barua ya wingi imewekwa foleni',
	];