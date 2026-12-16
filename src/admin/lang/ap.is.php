<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$ap_translation = [

	'CategoryArray'		=> [
		'basics'		=> 'Grunnhlutir',
		'preferences'	=> 'Stillingar',
		'content'		=> 'Efni',
		'users'			=> 'Notendur',
		'maintenance'	=> 'Viðhald',
		'messages'		=> 'Skilboð',
		'extension'		=> 'Viðbók',
		'database'		=> 'Gagnagrunni',
	],

	// Admin panel
	'AdminPanel'				=> 'Stjórnborð',
	'RecoveryMode'				=> 'Endurheimslum stilling',
	'Authorization'				=> 'Heimild',
	'AuthorizationTip'			=> 'Sláðu inn stjórnór lykilorðinu (gakktu úr skugga um að kökur séu leyfðar í vafra þínum).',
	'NoRecoveryPassword'		=> 'Stjórnór lykilorðið er ekki tilgreint!',
	'NoRecoveryPasswordTip'		=> 'Athugið: Skortur stjórnór lykilorðs er ógn til öryggis! Sláðu inn lykilorðshash þitt í stillingar skrána og keyrðu forritið aftur.',

	'ApDevNologinBlocked'		=> 'Aðgangur blokkaður: AP_DEV_NOLOGIN er virkt í admin.php en beiðnin kom ekki frá localhost (127.0.0.1, ::1 eða localhost). Þetta er flag sem aðeins á við um þróun og verður að vera slökkt í raunumstarsum. Settu <code>AP_DEV_NOLOGIN = 0</code> í admin.php til að endurheimta aðgang.',
	'ApDevNologinBlockedLog'	=> '!!! ÖRYGGI: %1 er virkt en admin.php var sótt úr netfangi sem er ekki localhost (%2). Aðgangur að stjórnborðinu hefur verið blokkaður.',

	'ErrorLoadingModule'		=> 'Villa við að hlaða stjórnarmóðulnum %1: hann er ekki til.',

	'ApHomePage'				=> 'Forsíða',
	'ApHomePageTip'				=> 'Opnaðu forsíðun, þú hætter ekki kerfisstjórn',
	'ApLogOut'					=> 'Skrá út',
	'ApLogOutTip'				=> 'Hætta kerfisstjórn',

	'TimeLeft'					=> 'Tími eftir:  %1 mínútu(e)',
	'TimeLeftInfinity'			=> 'Tími eftir:  %1 (þróunarhamur)',
	'ApVersion'					=> 'útgáfa',

	'SiteOpen'					=> 'Opna',
	'SiteOpened'				=> 'vefur opnaður',
	'SiteOpenedTip'				=> 'Vefurinn er opinn',
	'SiteClose'					=> 'Loka',
	'SiteClosed'				=> 'vefur lokaður',
	'SiteClosedTip'				=> 'Vefurinn er lokaður',

	'System'					=> 'Kerfi',

	// Generic
	'Cancel'					=> 'Hætta við',
	'Add'						=> 'Bæta við',
	'Edit'						=> 'Breyta',
	'Remove'					=> 'Fjarlægja',
	'Enabled'					=> 'Virk',
	'Disabled'					=> 'Óvirkt',
	'None'						=> 'ekkert',
	'Mandatory'					=> 'Nauðsynlegt',
	'Admin'						=> 'Stjórnandi',
	'Min'						=> 'Lægst',
	'Max'						=> 'Hæst',

	'MiscellaneousSection'		=> 'Ýmsir',
	'MainSection'				=> 'Almennar stillingar',

	'DirNotWritable'			=> 'Mappaðan %1 er ekki skrifanleg.',
	'FileNotWritable'			=> 'Skráin %1 er ekki skrifanleg.',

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
		'name'		=> 'Grunnstillingar',
		'title'		=> 'Grunnstillingar',
	],

	// Config Appearance module
	'config_appearance'		=> [
		'name'		=> 'Útlit',
		'title'		=> 'Stillingar útlits',
	],

	// Config Email module
	'config_email'		=> [
		'name'		=> 'Netpóstur',
		'title'		=> 'Netpóststillingar',
	],

	// Config Syndication module
	'config_syndication'		=> [
		'name'		=> 'Sýning',
		'title'		=> 'Stillingar sýningar',
	],

	// Config Filter module
	'config_filter'		=> [
		'name'		=> 'Sía',
		'title'		=> 'Stillingar síu',
	],

	// Config Formatter module
	'config_formatter'		=> [
		'name'		=> 'Þýðandi',
		'title'		=> 'Stillingar þýðingar',
	],

	// Config Notifications module
	'config_notifications'		=> [
		'name'		=> 'Tilkynningar',
		'title'		=> 'Stillingar tilkynninga',
	],

	// Config Pages module
	'config_pages'		=> [
		'name'		=> 'Síður',
		'title'		=> 'Síður og vefurstillingar',
	],

	// Config Permissions module
	'config_permissions'		=> [
		'name'		=> 'Heimildir',
		'title'		=> 'Stillingar heimilda',
	],

	// Config Security module
	'config_security'		=> [
		'name'		=> 'Öryggi',
		'title'		=> 'Stillingar öryggisundirkerfa',
	],

	// Config System module
	'config_system'		=> [
		'name'		=> 'Kerfi',
		'title'		=> 'Kerfisstillingar',
	],

	// Config Upload module
	'config_upload'		=> [
		'name'		=> 'Hlaða upp',
		'title'		=> 'Stillingar viðhengi',
	],

	// Deleted module
	'content_deleted'		=> [
		'name'		=> 'Eyddar',
		'title'		=> 'Nýlega eydda efni',
	],

	// Menu module
	'content_menu'		=> [
		'name'		=> 'Valmenn',
		'title'		=> 'Bæta við, breyta eða fjarlægja sjálfgefinum valmennsliðum',
	],

	// DB Backup module
	'db_backup'		=> [
		'name'		=> 'Öryggisafrit',
		'title'		=> 'Öryggisafritun gagna',
	],

	// DB Repair module
	'db_repair'		=> [
		'name'		=> 'Viðgerð',
		'title'		=> 'Viðgerð og bestun gagnagrunns',
	],

	// DB Restore module
	'db_restore'		=> [
		'name'		=> 'Endurheimt',
		'title'		=> 'Endurheimt öryggisafritsgagna',
	],

	// Dashboard module
	'main'		=> [
		'name'		=> 'Aðalvalmenn',
		'title'		=> 'WackoWiki stjórnun',
	],

	// Inconsistencies module
	'maint_inconsistencies'		=> [
		'name'		=> 'Ósamræmi',
		'title'		=> 'Lagfæring ósamræmis í gögnum',
	],

	// Data Synchronization module
	'maint_resync'		=> [
		'name'		=> 'Samstilling gagna',
		'title'		=> 'Samstilling gagna',
	],

	// Mass email module
	'massemail'		=> [
		'name'		=> 'Fjöldapóstur',
		'title'		=> 'Fjöldapóstur',
	],

	// System message module
	'messages'		=> [
		'name'		=> 'Kerfisboð',
		'title'		=> 'Kerfisboð',
	],

	// System Info module
	'system_info'		=> [
		'name'		=> 'Kerfisupplýsingar',
		'title'		=> 'Kerfisupplýsingar',
	],

	// System log module
	'system_log'		=> [
		'name'		=> 'Kerfislogi',
		'title'		=> 'Logi kerfisatburða',
	],

	// Statistics module
	'system_statistics'		=> [
		'name'		=> 'Tölfræði',
		'title'		=> 'Sýna tölfræði',
	],

	// Bad Behaviour module
	'tool_badbehaviour'		=> [
		'name'		=> 'Bad Behaviour',
		'title'		=> 'Bad Behaviour',
	],

	// Registration Approval module
	'user_approve'		=> [
		'name'		=> 'Samþykkja',
		'title'		=> 'Samþykkt notandaskráningar',
	],

	// Groups module
	'user_groups'		=> [
		'name'		=> 'Hópar',
		'title'		=> 'Stjórnun hópa',
	],

	// User module
	'user_users'		=> [
		'name'		=> 'Notendur',
		'title'		=> 'Stjórnun notenda',
	],

	// Main module
	'MainNote'					=> 'Athugið: Það er ráðlegt að loka aðgangi að vefnum tímabundið vegna viðhalds í stjórnun.',

	'PurgeSessions'				=> 'Hreinsa',
	'PurgeSessionsTip'			=> 'Hreinsa allar setur',
	'PurgeSessionsConfirm'		=> 'Ertu viss um að þú vilt hreinsa allar setur? Þetta skráir alla notenda út.',
	'PurgeSessionsExplain'		=> 'Hreinsa allar setur. Þetta skráir alla notenda út með því að taflan auth_token verður töm.',
	'PurgeSessionsDone'			=> 'Setur voru með ágæðlega hreinsaðar.',

	// Basic settings
	'BasicSettingsInfo'			=> '',
	'BasicSettingsUpdated'		=> 'Grunnstillingar uppfærðar',
	'LogBasicSettingsUpdated'	=> 'Grunnstillingar uppfærðar',

	'SiteName'					=> 'Nafn vefs:',
	'SiteNameInfo'				=> 'Titill þessa vefs. Birtist í vafra, haus þema, pósttilkynningum o.s.frv.',
	'SiteDesc'					=> 'Lýsing vefs:',
	'SiteDescInfo'				=> 'Viðbót við titil vefsins sem birtist í hausi síðunnar. Segir í fáum orðum hvað vefurinn fjallar um.',
	'AdminName'					=> 'Stjórnandi vefs:',
	'AdminNameInfo'				=> 'Notandanafn þess sem ber ábyrgð á heildarstuðning vefsins. Nafnið er ekki notað til að ákvarða aðgangsheimildir, en það er æskilegt að það passi við nafn yfirstjórnanda vefsins.',

	'LanguageSection'			=> 'Tungumál',
	'DefaultLanguage'			=> 'Sjálfgefið tungumál:',
	'DefaultLanguageInfo'		=> 'Tilgreinir tungumál skilboða sem sýnd eru óskráðum gestum, svo og staðsetningarstillingar.',
	'MultiLanguage'				=> 'Fjöltyndisstuðningur:',
	'MultiLanguageInfo'			=> 'Kveikja á mögnun þess að velja tungumál fyrir hverja síðu.',
	'AllowedLanguages'			=> 'Leyfileg tungumál:',
	'AllowedLanguagesInfo'		=> 'Mælt er með að veldu aðeins þau tungumál sem þú vilt nota, annars eru öll tungumál valin.',

	'CommentSection'			=> 'Athugunir',
	'AllowComments'				=> 'Leyfa athugunir:',
	'AllowCommentsInfo'			=> 'Kveikja á athugunum fyrir gesti eða aðeins skráða notanda, eða slökkva á þeim á öllum vefnum.',
	'SortingComments'			=> 'Röðun athuguna:',
	'SortingCommentsInfo'		=> 'Breytir því hvernig athugunir síðunnar eru birtar, annaðhvort nýjusta eða elsta athugunin efst.',
	'CommentsOffset'			=> 'Athugunarsíða:',
	'CommentsOffsetInfo'		=> 'Athugunarsíða sem birt er sjálfgefið',

	'ToolbarSection'			=> 'Verkfærastik',
	'CommentsPanel'				=> 'Athugunaspjall:',
	'CommentsPanelInfo'			=> 'Sjálfgefin birting athuguna neðstu á síðunni.',
	'FilePanel'					=> 'Skráarspjall:',
	'FilePanelInfo'				=> 'Sjálfgefin birting viðhengi neðstu á síðunni.',
	'TagsPanel'					=> 'Flokkarspjall:',
	'TagsPanelInfo'				=> 'Sjálfgefin birting flokkarspjallsins neðstu á síðunni.',

	'NavigationSection'			=> 'Yfirferð',
	'ShowPermalink'				=> 'Sýna varallegra:',
	'ShowPermalinkInfo'			=> 'Sjálfgefin birting varallegru fyrir núverandi útgáfu síðunnar.',
	'TocPanel'					=> 'Efnisyfirlitspjall:',
	'TocPanelInfo'				=> 'Sjálfgefin birting efnisyfirlitsspjalls síðu (kann að þurfa stuðning í sniðmálum).',
	'SectionsPanel'				=> 'Kaflarspjall:',
	'SectionsPanelInfo'			=> 'Sjálfgefið sýnt spjall nálægra síðna (kann að þurfa stuðning í sniðmálum).',
	'DisplayingSections'		=> 'Birting kafla:',
	'DisplayingSectionsInfo'	=> 'Þegar fyrri stillingar eru settar er valið hvort aðeins undursíður (<em>neðri</em>), aðeins nálægar síður (<em>efri</em>), báðar eða aðrar (<em>tré</em>) skulu birtast.',
	'MenuItems'					=> 'Valmennsliðir:',
	'MenuItemsInfo'				=> 'Sjálfgefin fjöldi birtra valmennsliða (kann að þurfa stuðning í sniðmálum).',

	'HandlerSection'			=> 'Meðhöndlarar',
	'HideRevisions'				=> 'Fela útgáfur:',
	'HideRevisionsInfo'			=> 'Sjálfgefin birting útgáfa síðunnar.',
	'AttachmentHandler'			=> 'Kveikja á meðhöndlara viðhengi:',
	'AttachmentHandlerInfo'		=> 'Leyfir birtingu meðhöndlara viðhengi.',
	'SourceHandler'				=> 'Kveikja á meðhöndlara frumtexta:',
	'SourceHandlerInfo'			=> 'Leyfir birtingu meðhöndlara frumtexta.',
	'ExportHandler'				=> 'Kveikja á meðhöndlara XML-útflutnings:',
	'ExportHandlerInfo'			=> 'Leyfir birtingu meðhöndlara XML-útflutnings.',

	'DiffModeSection'			=> 'Mismunumóður',
	'DefaultDiffModeSetting'	=> 'Sjálfgefin mismunumóður:',
	'DefaultDiffModeSettingInfo'=> 'Forselectuð mismunumóður.',
	'AllowedDiffMode'			=> 'Leyfðar mismunumóður:',
	'AllowedDiffModeInfo'		=> 'Mælt er með að veldu aðeins þær mismunumóður sem þú vilt nota, annars eru allar mismunumóður valdar.',
	'NotifyDiffMode'			=> 'Mismunumóður tilkynninga:',
	'NotifyDiffModeInfo'		=> 'Mismunumóður sem notuð er í tilkynningum í pósttexta.',

	'EditingSection'			=> 'Breytingar',
	'EditSummary'				=> 'Lýsing breytingar:',
	'EditSummaryInfo'			=> 'Sýnir lýsingu breytingar í breyttingarham.',
	'MinorEdit'					=> 'Minniháttar breyting:',
	'MinorEditInfo'				=> 'Kveikja á valkynningu um minniháttar breytingu í breyttingarham.',
	'SectionEdit'				=> 'Breyting kafla:',
	'SectionEditInfo'			=> 'Kveikja á breytingu á einum kafla síðu aðeins.',
	'ReviewSettings'			=> 'Yfirlesin:',
	'ReviewSettingsInfo'		=> 'Kveikja á valkynningu um yfirlesingu í breyttingarham.',
	'PublishAnonymously'		=> 'Leyfa nafnlausa birtingu:',
	'PublishAnonymouslyInfo'	=> 'Leyfa notendum að birta nafnlaust (til að fela nafnið).',

	'DefaultRenameRedirect'		=> 'Við endurnefningu, búa til endurvísun:',
	'DefaultRenameRedirectInfo'	=> 'Sjálfgefið býður upp að seta endurvísun á gamla slóð síðunnar sem verður endurnefnd.',
	'StoreDeletedPages'			=> 'Halda eyddum síðum:',
	'StoreDeletedPagesInfo'		=> 'Þegar þú eyðir síðu, athugun eða skrá er hún haldin í sérstökum kafla þar sem hún er tiltæk til yfirfærslu og endurheimslar um tíma (líkt og lýst er hér að neðan).',
	'KeepDeletedTime'			=> 'Geymslutími eyddra síðna:',
	'KeepDeletedTimeInfo'		=> 'Tími í dögum. Hefur aðeins þýðingu með fyrri valkynningu. Notaðu núll til að tryggja að hlutir séu aldrei eyddir (í þessu tilfelli getur stjórnandi hreinsað " körfunna" sjálfkrafa).',
	'PagesPurgeTime'			=> 'Geymslutími útgáfa síðna:',
	'PagesPurgeTimeInfo'		=> 'Eyðir sjálfkrafa eldri útgáfum innan tiltekins dagaefnis. Ef þú slóst inn núll verða eldri útgáfur ekki fjarlægðar.',
	'EnableReferrers'			=> 'Kveikja á tilvísunum:',
	'EnableReferrersInfo'		=> 'Leyfir stofnun og birtingu ytri tilvísana.',
	'ReferrersPurgeTime'		=> 'Geymslutími tilvísana:',
	'ReferrersPurgeTimeInfo'	=> 'Halda sögu ytri síðna sem visa á lengra en tilteknum dagaefni. Notaðu núll til að tryggja að tilvísanir séu aldrei eyddar (en fyrir mikið notaðan vef getur þetta leitt til að gagnagrunnurinn fyllist).',
	'EnableCounters'			=> 'Hitunarar:',
	'EnableCountersInfo'		=> 'Leyfir hitunar eftir síðum og kveikja á birtingu einfaldra tölfræðihagtalva. Flettingar eiganda síðunnar eru ekki taldar.',

	// Syndication settings
	'SyndicationSettingsInfo'		=> 'Stýrðu sjálfgefnum sýningarstillingum vefsins þíns.',
	'SyndicationSettingsUpdated'	=> 'Sýningarstillingar uppfærðar.',

	'FeedsSection'				=> 'Féed',
	'EnableFeeds'				=> 'Kveikja á féedum:',
	'EnableFeedsInfo'			=> 'Kveikja eða slökkva á RSS-féedum fyrir alla vefinn.',
	'XmlChangeLink'				=> 'Tengingarmóður féeds breytinga:',
	'XmlChangeLinkInfo'			=> 'Áklarar hvar XML-féed breytinga tengist.',
	'XmlChangeLinkMode'			=> [
		'1'		=> 'samanburðarmynd',
		'2'		=> 'nýja síðan',
		'3'		=> 'listi yfir útgáfur',
		'4'		=> 'núverandi síðan',
	],

	'XmlSitemap'				=> 'XML-staðsetningarskrá:',
	'XmlSitemapInfo'			=> 'Býr til XML-skrá sem heitir %1 í xml-mappunni. Þú getur bætt slóð staðsetningarskráinnar í robots.txt skránni í rótarmöppunni þinni svona:',
	'XmlSitemapGz'				=> 'Þjappa XML-staðsetningarskrá:',
	'XmlSitemapGzInfo'			=> 'Ef þú vilt getur þú þjappa textaskránni þinni með gzip til að draga úr bandvíðsþörf.',
	'XmlSitemapTime'			=> 'Tími myndunar XML-staðsetningarskrár:',
	'XmlSitemapTimeInfo'		=> 'Myndar staðsetningarskrána aðeins einu sinni á tilteknu dagaefni. Settu núll til að mynda hana við hverja breytingu síðu.',

	'SearchSection'				=> 'Leit',
	'OpenSearch'				=> 'OpenSearch:',
	'OpenSearchInfo'			=> 'Býr til OpenSearch-lýsingarskrána í XML-mappunni og kveikja á sjálfvirkri uppgötvun leitartengs í HTML-höfði.',
	'SearchEngineVisibility'	=> 'Blokkera leitarvélar (sýnileiki leitarvéla):',
	'SearchEngineVisibilityInfo'=> 'Blokkera leitarvélar en leyfa venjulegum gestum. Yfirbrugar síðustillingar. <br>Bið leitarvélar um að þær skuli ekki indexera þennan vef. Pað er á leitarvélunum að hlýða þessari beiðni.',



	// Appearance settings
	'AppearanceSettingsInfo'	=> 'Stýrðu sjálfgefnum birtingarstillingum vefsins þíns.',
	'AppearanceSettingsUpdated'	=> 'Útlitsstillingar uppfærðar.',

	'LogoOff'					=> 'Slökkt',
	'LogoOnly'					=> 'logo',
	'LogoAndTitle'				=> 'logo og titill',

	'LogoSection'				=> 'Logo',
	'SiteLogo'					=> 'Logo vefs:',
	'SiteLogoInfo'				=> 'Logoið þitt birtist yfirleitt í efsta vinstra horni forritsins. Hámarksstærð er 2 MiB. Bestu mál er 255 píxel á breidd og 55 píxel á hæð.',
	'LogoDimensions'			=> 'Mál logo:',
	'LogoDimensionsInfo'		=> 'Breidd og hæð birts logo.',
	'LogoDisplayMode'			=> 'Birtingarmóður logo:',
	'LogoDisplayModeInfo'		=> 'Áklarar útlit logoið. Sjálfgefið er slökkt.',

	'FaviconSection'			=> 'Favicon',
	'SiteFavicon'				=> 'Favicon vefs:',
	'SiteFaviconInfo'			=> 'Stytthoppstáknið þitt, eða favicon, birtist í addressufelstu, flipum og bókamerkjum flestra vafra. Þetta yfirbugar favicon þemað þitt.',
	'SiteFaviconTooBig'			=> 'Favicon er stærri en 64 × 64 px.',
	'ThemeColor'				=> 'Þemalitur fyrir addressufelstu:',
	'ThemeColorInfo'			=> 'Vafriinn setur lit addressufelstunnar á hverri síðu samkvæmt tilgreindum CSS-litur.',
	'ColorScheme'				=> 'Litasamsetning:',
	'ColorSchemeInfo'			=> 'Litasamsetning vefsins. Gestir og nýir notendur sjá þessa litasamsetningu; skráðir notendur geta breytt henni í stillingum sínum.',
	'ColorSchemeAuto'			=> 'Sjálfkrafa (kerfi)',
	'ColorSchemeLight'			=> 'Ljós',
	'ColorSchemeDark'			=> 'Dökkt',

	'LayoutSection'				=> 'Fyrirkomulag',
	'Theme'						=> 'Þema:',
	'ThemeInfo'					=> 'Sniðmálssniðið sem vefurinn notar sjálfgefið.',
	'ResetUserTheme'			=> 'Endurstilla öll notandaþema:',
	'ResetUserThemeInfo'		=> 'Endurstillir öll notandaþema. VARÚÐ: Þessi aðgerð snýr öll notandavalin þema aftur í sjálfgefið þema vefsins.',
	'SetBackUserTheme'			=> 'Snýr öll notandaþema aftur í %1 þema.',
	'ThemesAllowed'				=> 'Leyfileg þema:',
	'ThemesAllowedInfo'			=> 'Veldu leyfileg þema sem notandinn getur valið; annars eru öll tiltæk þema leyfð.',
	'ThemesPerPage'				=> 'Þema fyrir hverja síðu:',
	'ThemesPerPageInfo'			=> 'Leyfa þema fyrir hverja síðu, sem eigandi síðunnar getur valið í eigninleikum síðunnar.',


	'StickyRails'				=> 'Föst hliðarspjall:',
	'StickyRailsInfo'			=> 'Sjálfgefið vefsins fyrir síðutréið vinstra megin og efnisyfirlitið hægra megin. Skráðir notendur geta þrátt fyrir þetta stillt þetta undir Notandastillingar → Yfirferð.',

	'StickyRailMode'			=> 'Fyrirkomulag spjalla:',
	'StickyRailModeInfo'		=> 'Hvernig spjöllin sitja gagnvart meginviðinni.',
	'StickyRailModeAuto'		=> 'Sjálfkrafa',
	'StickyRailModeOutside'		=> 'Utan',
	'StickyRailModeInside'		=> 'Innan',

	'StickyRailWidth'			=> 'Breidd spjalls:',
	'StickyRailWidthInfo'		=> 'Breidd hvers hliðarspjalls í píkselum (fyrir alla vefinn; ekki hægt að breyta eftir notendum).',

	'StickyToc'					=> 'Efnisyfirlit:',
	'StickyTocInfo'				=> 'Sjálfgefið fyrir fast efnisyfirlit hægra megin.',
	'StickyTocEnable'			=> 'Kveikja sjálfgefið',
	'StickyTocComments'			=> 'Hafa titla úr athugunum með',
	'StickyTocNeighbours'		=> 'Sýnilegar nálægar síður:',
	'StickyTocNeighboursTip'	=> '(0 = sýna allar)',
	'StickyTocMin'				=> 'Lægsta fjöldi titla áður en sýnt:',

	'StickyTree'				=> 'Síðutré:',
	'StickyTreeInfo'			=> 'Sjálfgefið fyrir fast nálægandtré vinstra megin.',
	'StickyTreeEnable'			=> 'Kveikja sjálfgefið',
	'StickyTreeParent'			=> 'Sýna yfirsíðu',
	'StickyTreeSiblings'		=> 'Sýna systursíður',
	'StickyTreeChildren'		=> 'Sýna undursíður',
	'StickyTreeAncestors'		=> 'Sýna stígu foreldra',
	'StickyTreeDepth'			=> 'Dýpt undursíðna:',

	// System settings
	'SystemSettingsInfo'		=> 'Hópur breytistafa sem ber ábyrgð á fínstillingu vefsins. Ekki breyta þeim nema þú séur viss um áhrifin.',
	'SystemSettingsUpdated'		=> 'Kerfisstillingar uppfærðar',

	'DebugModeSection'			=> 'Kvillastilling',
	'DebugMode'					=> 'Kvillastilling:',
	'DebugModeInfo'				=> 'Tekur út og birtir fjölbreytugögn um keyrsluforritsins. Athugið: Fullbrot stilling krefst meiri minnis, sérstaklega þegar um er að krefjast auðugs (t.d. öryggisafritun og endurheimt gagnagrunns).',
	'DebugModes'	=> [
		'0'		=> 'kvilling er slökkt',
		'1'		=> 'aðeins heildar keyrslutími',
		'2'		=> 'fullur keyrslutími',
		'3'		=> 'fullar upplýsingar (DBMS, skammi o.s.frv.)',
	],
	'DebugSqlThreshold'			=> 'Þröskuldur frammistæðu RDBMS:',
	'DebugSqlThresholdInfo'		=> 'Í nákvæmri kvillastillingu er aðeins skráðar fyrirspurningar sem taka lengri en tilgreindar sekúndur.',
	'DebugAdminOnly'			=> 'Lokuð greining:',
	'DebugAdminOnlyInfo'		=> 'Sýna kvillagögn forritsins (og DBMS) aðeins stjórnanda.',

	'CachingSection'			=> 'Skammistillingar',
	'Cache'						=> 'Skemma birt síður:',
	'CacheInfo'					=> 'Vista birt síður í staðbundnum skammi til að hraða næstu ræsingu. Gilt aðeins fyrir óskráða gesti.',
	'CacheTtl'					=> 'Líftími síðna í skammi:',
	'CacheTtlInfo'				=> 'Skemma síður ekki lengur en tilgreindar sekúndur.',
	'CacheSql'					=> 'Skemma fyrirspurningar DBMS:',
	'CacheSqlInfo'				=> 'Haldur staðbundinn skammi niðurstaðna ákveðinna SQL-fyrirspurninga sem tengjast auðum.',
	'CacheSqlTtl'				=> 'Líftími SQL-fyrirspurninga í skammi:',
	'CacheSqlTtlInfo'			=> 'Skemma niðurstöður SQL-fyrirspurninga ekki lengur en tilgreindar sekúndur. Gildi yfir 1200 eru ekki æskileg.',

	'LogSection'				=> 'Logstillingar',
	'LogLevelUsage'				=> 'Nota logun:',
	'LogLevelUsageInfo'			=> 'Lægsta forgangsröð atburða sem skráð eru í loginn.',
	'LogThresholds'	=> [
		'0'		=> 'ekki halda dagbók',
		'1'		=> 'aðeins hættustaigið',
		'2'		=> 'frá hæsta stigi',
		'3'		=> 'frá háu stigi',
		'4'		=> 'að meðaltali',
		'5'		=> 'frá lágu stigi',
		'6'		=> 'lægsta stigið',
		'7'		=> 'skrá allt',
	],
	'LogDefaultShow'			=> 'Birtingarmóður logs:',
	'LogDefaultShowInfo'		=> 'Atburðir með lægsta forgang sem birtir eru í logginn sjálfgefið.',
	'LogModes'	=> [
		'1'		=> 'aðeins hættustaigið',
		'2'		=> 'frá hæsta stigi',
		'3'		=> 'frá háu stigi',
		'4'		=> 'að meðaltali',
		'5'		=> 'frá lágu stigi',
		'6'		=> 'frá lægsta stigi',
		'7'		=> 'sýna allt',
	],
	'LogPurgeTime'				=> 'Geymslutími logs:',
	'LogPurgeTimeInfo'			=> 'Fjarlægja atburðarlogið eftir tilgreinda daga.',

	'PrivacySection'			=> 'Persónuvernd',
	'AnonymizeIp'				=> 'Anónyma IP-vistfangi notenda:',
	'AnonymizeIpInfo'			=> 'Anónyma IP-vistfang þar sem við á (þ.e. á síðu, útgáfu eða tilvísunum).',

	'ReverseProxySection'		=> 'Afturhlutþjónn',
	'ReverseProxy'				=> 'Nota afturhlutþjónn:',
	'ReverseProxyInfo'			=> 'Kveikja á þessari stillingu til að ákvarða rétt IP-vistfang yfri notanda með því að skoða upplýsingar í X-Forwarded-For hausum.  X-Forwarded-For hausar eru hefðbundinn leið til að greina notkerakerfi sem tengjast í gegnum afturhlutþjónn, til dæmis Squid eða Pound. Afturhlutþjónn eru oft notuð til að bæta frammistöðu mikið heimsóttra vefa og geta einnig veitt aðra ávinningi í skammi, öryggi eða dulkóðun. Ef þessi WackoWiki uppsetning er hins vegar afturhlutþjónn ætti þessi stilling að vera kveikt á þannig að réttar upplýsingar um IP-vistfang séu skráðar í setustýringu, skráningu, tölfræði og aðgangsstýringu WackoWiki; ef þú ert ekki viss um þessa stillingu, hefur ekki afturhlutþjónn, eða WackoWiki keyrir í samnýttu hýsingarumhverfi ætti þessi stilling að vera á slökku.',
	'ReverseProxyHeader'		=> 'Haus afturhlutþjónnar:',
	'ReverseProxyHeaderInfo'	=> "Settu þetta gildi ef proxy-þjónninn þinn sendir IP-vistfang notandans í haus\n									 öðrum en X-Forwarded-For. \"X-Forwarded-For\" hausinn er komma-skilður listi yfir IP-\n									 vistfang; aðeins það síðasta (það vinstra) verður notað.",
	'ReverseProxyAddresses'		=> 'reverse_proxy tekur við fylki af IP-vistfangi:',
	'ReverseProxyAddressesInfo'	=> "Hvert atriði í þessu fylki er IP-vistfang einhvers af þínum\n									 afturhlutþjónnum. Ef þú notar þetta fylki mun WackoWiki treysta upplýsingunum\n									 í X-Forwarded-For hausum aðeins ef Remote IP vistfangið er eitt af\n									 þessum, þ.e. að beiðnin komi á vefþjóninn frá einum af þínum\n									 afturhlutþjónnum. Annars gæti notandinn tengst beint við\n									 vefþjóninn þinn með því að herma X-Forwarded-For hausum.",

	'SessionSection'				=> 'Meðhöndlun setu',
	'SessionStorage'				=> 'Geymsla setu:',
	'SessionStorageInfo'			=> 'Þessi valkynning skilur hvar setugögnin eru geymd. Sjálfgefið er að velja geymslu í skrá eða í gagnagrunni.',
	'SessionModes'	=> [
		'1'		=> 'Skrá',
		'2'		=> 'Gagnagrunni',
	],
	'SessionNotice'					=> 'Tilkynning um lok setu:',
	'SessionNoticeInfo'				=> 'Tilgreinir ástæðu loka setunnar.',
	'LoginNotice'					=> 'Innskráningartilkynning:',
	'LoginNoticeInfo'				=> 'Birtir innskráningartilkynningu.',

	'RewriteMode'					=> 'Nota <code>mod_rewrite</code>:',
	'RewriteModeInfo'				=> "Ef vefþjónninn þinn styður þessa eiginleika skaltu kveikja á honum til að „sknýta“ slóðum síðanna.<br>\n										<span class=\"cite\">Gildið verður hugsanlega yfirskrifað af Settings-klasanum á keyrslu, án tillits til þess hvort kveikt sé eða slökkt, ef HTTP_MOD_REWRITE er kveikt.",

	// Permissions settings
	'PermissionsSettingsInfo'		=> 'Breytistafir sem bera ábyrgð á aðgangsstýringu og heimildir.',
	'PermissionsSettingsUpdated'	=> 'Heimildastillingar uppfærðar',

	'PermissionsSection'		=> 'Réttindi og heimildir',
	'ReadRights'				=> 'Lestrarheimildir sjálfgefið:',
	'ReadRightsInfo'			=> 'Sjálfgefið því sem er ætlað nýjum rótarsíðum, svo og síðum þar sem ekki er hægt að skilja aðgangsstýringar yfirflokk.',
	'WriteRights'				=> 'Skrifaheimildir sjálfgefið:',
	'WriteRightsInfo'			=> 'Sjálfgefið því sem er ætlað nýjum rótarsíðum, svo og síðum þar sem ekki er hægt að skilja aðgangsstýringar yfirflokk.',
	'CommentRights'				=> 'Athugunarheimildir sjálfgefið:',
	'CommentRightsInfo'			=> 'Sjálfgefið því sem er ætlað nýjum rótarsíðum, svo og síðum þar sem ekki er hægt að skilja aðgangsstýringar yfirflokk.',
	'CreateRights'				=> 'Stofnunarheimildir undursíðu sjálfgefið:',
	'CreateRightsInfo'			=> 'Sjálfgefið því sem er ætlað nýjum undursíðum.',
	'UploadRights'				=> 'Upphleðsluheimildir sjálfgefið:',
	'UploadRightsInfo'			=> 'Sjálfgefnar upphleðsluheimildir.',
	'RenameRights'				=> 'Heimild til almennrar endurnefningar:',
	'RenameRightsInfo'			=> 'Listi heimilda til að endurnefna (flytja) síður án takmarka.',

	'LockAcl'					=> 'Læsa öllum aðgangsstýringum í lesanlegar:',
	'LockAclInfo'				=> '<span class="cite">Yfirskrifar aðgangsstýringar allra síðna í lesanlegar.</span><br>Þetta getur verið gagnlegt þegar verkefni er lokið, þú vilt loka breytingum um tíma af öryggisástæðum, eða sem neyðarúðsbruggun á exploiti eða veikleika.',
	'HideLocked'				=> 'Fela síður sem ekki eru aðgengilegar:',
	'HideLockedInfo'			=> 'Ef notandinn hefur ekki heimild til að lesa síðuna er hún falin í öðrum siðulistum (hlekkurinn í textanum sést þó).',
	'RemoveOnlyAdmins'			=> 'Aðeins stjórnendur geta eytt síðum:',
	'RemoveOnlyAdminsInfo'		=> 'Banna öllum nema stjórnendum að eyða síðum. Fyrra takmarkið gildir um eigendur venjulegra síðna.',
	'OwnersRemoveComments'		=> 'Eigendur síðna geta eytt athugunum:',
	'OwnersRemoveCommentsInfo'	=> 'Leyfa eigendum síðna að hafa umsjón yfir athugunum á sínum síðum.',
	'OwnersEditCategories'		=> 'Eigendur geta breytt flokkum síðna:',
	'OwnersEditCategoriesInfo'	=> 'Leyfa eigendum að breyta flokkalista síðunnar (bæta við orðum, eyða orðum) sem úthlutað er síðu.',
	'TermHumanModeration'		=> 'Gildistími mannlegra umsjónar:',
	'TermHumanModerationInfo'	=> 'Umsjónarmenn geta aðeins breyta athugunum ef þær voru stofnaðar ekki fyrr en fyrir þessum fjölda daga (þessi takmörk gilda ekki um síðustu athugun í umræðunni).',

	'UserCanDeleteAccount'		=> 'Leyfa notendum að eyða aðgangi sínum',

	// Security settings
	'SecuritySettingsInfo'		=> 'Breytistafir sem bera ábyrgð á heildaröryggi kerfisins, öryggistakmarkanir og viðbótaröryggisundirkerfi.',
	'SecuritySettingsUpdated'	=> 'Öryggisstillingar uppfærðar',

	'AllowRegistration'			=> 'Skráning á netinu:',
	'AllowRegistrationInfo'		=> 'Opna skráningu notenda. Að slökkva á þessari valkynningu stöðvar frjálsa skráningu, en vefstjóri vefnumins getur enn skráð notendur.',
	'ApproveNewUser'			=> 'Samþykkja nýja notendur:',
	'ApproveNewUserInfo'		=> 'Leyfir stjórnendum að samþykkja notendur eftir að þeir skrá sig. Aðeins samþykktum notendum verður heimilt að skrá sig inn á vefinn.',
	'PersistentCookies'			=> 'Varðveitar kökur:',
	'PersistentCookiesInfo'		=> 'Leyfa varðveitar kökur.',
	'DisableWikiName'			=> 'Slökkva á WikiName:',
	'DisableWikiNameInfo'		=> 'Slökkva á skylduðu notkun WikiName hjá notendum. Leyfir notendaskráningu með hefðbundum aðnefnum í stað þess að nafn sé þvingað í CamelCase-formi (t.d. NafnEttnafn).',
	'UsernameLength'			=> 'Lengd notandanafns:',
	'UsernameLengthInfo'		=> 'Lægsta og hægsta fjöldi stafa í notandanöfnum.',

	'EmailSection'				=> 'Netpóstur',
	'AllowEmailReuse'			=> 'Leyfa endurnýtingu netfanga:',
	'AllowEmailReuseInfo'		=> 'Mismunandi notendur geta skráð sig með sama netfangi.',
	'EmailConfirmation'			=> 'Krefja staðfestingar netfangs:',
	'EmailConfirmationInfo'		=> 'Krefst þess að notandinn staðfesti netfangið sitt áður en hann skráir sig inn.',
	'AllowedEmailDomains'		=> 'Leyfileg netfangslén:',
	'AllowedEmailDomainsInfo'	=> 'Netfangslén skilin með kommu, t.d. <code>example.com, local.lan</code> o.s.frv. Ef ekki er tilgreint eru öll netfangslén leyfð.',
	'ForbiddenEmailDomains'		=> 'Bönnuð netfangslén:',
	'ForbiddenEmailDomainsInfo'	=> 'Bönnuð netfangslén skilin með kommu, t.d. <code>example.com, local.lan</code> o.s.frv. Aðeins virkar ef listi yfir leyfileg netfangslén er auður.',

	'CaptchaSection'			=> 'CAPTCHA',
	'EnableCaptcha'				=> 'Kveikja á captcha:',
	'EnableCaptchaInfo'			=> 'Ef kveikt er á þessu verður captcha sýnt í eftirfarandi tilvikum, eða þegar öryggisþröskuldur er náður.',
	'CaptchaComment'			=> 'Ný athugun:',
	'CaptchaCommentInfo'		=> 'Sem vernd gegn ruslpósti þurfa óskráðir notendur að klára captcha áður en athugun er birt.',
	'CaptchaPage'				=> 'Ný síða:',
	'CaptchaPageInfo'			=> 'Sem vernd gegn ruslpósti þurfa óskráðir notendur að klára captcha áður en ný síða er stofnuð.',
	'CaptchaEdit'				=> 'Breyta síðu:',
	'CaptchaEditInfo'			=> 'Sem vernd gegn ruslpósti þurfa óskráðir notendur að klára captcha áður en breytt er síðum.',
	'CaptchaRegistration'		=> 'Skráning:',
	'CaptchaRegistrationInfo'	=> 'Sem vernd gegn ruslpósti þurfa óskráðir notendur að klára captcha áður en þeir skrá sig.',

	'TlsSection'				=> 'TLS-stillingar',
	'TlsConnection'				=> 'TLS-tenging:',
	'TlsConnectionInfo'			=> 'Nota TLS-örygga tengingu. <span class="cite">Virkjaðu nauðsynlegt TLS-vottunarmerki sem er fyrirfram uppsett á þjónninum, annars missir þú aðgang að stjórnborðinu!</span><br>Þetta skilur einnig hvort Cookie Secure flaginn sé settur: <code>secure</code> flaginn tilgreinir hvort kökur eigi aðeins að vera sendar yfir öryruggar tengingar.',
	'TlsImplicit'				=> 'Skyldandi TLS:',
	'TlsImplicitInfo'			=> 'Endurtengja notandann frá HTTP í HTTPS. Með þessari valkynningu sjálfkrafa er notandinn ekki fær um að skoða vefinn í gegnum opna HTTP-göng.',

	'HttpSecurityHeaders'		=> 'HTTP-öryggishausar',
	'EnableSecurityHeaders'		=> 'Kveikja á öryggishausum:',
	'EnableSecurityHeadersinfo'	=> 'Setja öryggishausa (frame busting, clickjacking/XSS/CSRF-varnir). <br>CSP getur valdið vandamálum í ákveðnum aðstæðum (t.d. á þróunarstigi), eða þegar notað eru viðbætur sem treysta á auðbundnar auðlindir á borð við myndir eða skript. <br>Að slökkva á Content Security Policy er öryggisáhætta!',
	'Csp'						=> 'Efnisöryggisstefna (CSP):',
	'CspInfo'					=> 'Að setja upp CSP felst í því að ákvarða hvaða stefnur þú vilt framfylma og síðan setja þær upp og nota Content-Security-Policy til að koma stefnunni á.',
	'PolicyModes'	=> [
		'0'		=> 'slökkt',
		'1'		=> 'ströng',
		'2'		=> 'sérstök',
	],
	'PermissionsPolicy'			=> 'Heimildastefna:',
	'PermissionsPolicyInfo'		=> 'HTTP Permissions-Policy hausinn veitir leið til að kveikja eða slökkva á ýmsum öflugum vafareiginleikum.',
	'ReferrerPolicy'			=> 'Tilvísunarstefna:',
	'ReferrerPolicyInfo'		=> 'Referrer-Policy HTTP-hausinn stýrir hvaða tilvísunarupplýsingar, sem sendar eru í Referer hausnum, skulu vera í svörunum.',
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

	'UserPasswordSection'		=> 'Varðveiting notandalykilorða',
	'PwdMinChars'				=> 'Lægsta lengd lykilorðs:',
	'PwdMinCharsInfo'			=> 'Lengri lykilorð eru nauðsynlega öruggri en styttri lykilorð (t.d. 12 til 16 stafi).<br>Hvetja er til að nota frasa (passphrase) í stað lykilorða.',
	'AdminPwdMinChars'			=> 'Lægsta lengd stjórnór lykilorðs:',
	'AdminPwdMinCharsInfo'		=> 'Lengri lykilorð eru nauðsynlega öruggri en styttri lykilorð (t.d. 15 til 20 stafi).<br>Hvetja er til að nota frasa (passphrase) í stað lykilorða.',
	'PwdCharComplexity'			=> 'Ákunn lykilorða:',
	'PwdCharClasses'	=> [
		'0'		=> 'ekki prófað',
		'1'		=> 'hvaða bókstafi + tölur',
		'2'		=> 'hástafir og lágstafir + tölur',
		'3'		=> 'hástafir og lágstafir + tölur + tákn',
	],
	'PwdUnlikeLogin'			=> 'Aukakröfur:',
	'PwdUnlikes'	=> [
		'0'		=> 'ekki prófað',
		'1'		=> 'lykilorðið er ekki það sama og innskráningarnafnið',
		'2'		=> 'lykilorðið inniheldur ekki notandanafnið',
	],

	'LoginSection'				=> 'Innskráning',
	'MaxLoginAttempts'			=> 'Hámarksfjöldi innskráningartilrauna fyrir hvert notandanafn:',
	'MaxLoginAttemptsInfo'		=> 'Fjöldi innskráningartilrauna sem eru heimildar fyrir hvern aðgang áður en ruslpóstaverkefnið ræst. Sláðu inn 0 til að koma í veg fyrir að ruslpóstaverkefnið ræstist vegna einstakra notandaaðganga.',
	'IpLoginLimitMax'			=> 'Hámarksfjöldi innskráningartilrauna fyrir hvert IP-vistfang:',
	'IpLoginLimitMaxInfo'		=> 'Þröskuldur innskráningartilrauna sem eru heimildar frá einu IP-vistfangi áður en ruslpóstaverkefnið ræst. Sláðu inn 0 til að koma í veg fyrir að ruslpóstaverkefnið ræstist vegna IP-vistfanga.',

	'FormsSection'				=> 'Form',
	'FormTokenTime'				=> 'Hámarkstími til að senda form:',
	'FormTokenTimeInfo'			=> 'Tíminn sem notandi hefur til að senda form (í sekúndum).<br> Athugið að form geti orðið ógilt ef setan rennur út, án tillits til þessarar stillingar.',

	'SessionLength'				=> 'Gildistími setuköku:',
	'SessionLengthInfo'			=> 'Líftími setuköku notanda sjálfgefið (í dögum).',
	'CommentDelay'				=> 'Flóðvarnir fyrir athugunir:',
	'CommentDelayInfo'			=> 'Lægsta bið milli birtingar nýrra athuguna notenda (í sekúndum).',
	'IntercomDelay'				=> 'Flóðvarnir fyrir einkasamskipti:',
	'IntercomDelayInfo'			=> 'Lægsta bið milli sendingar einkabréfa (í sekúndum).',
	'RegistrationDelay'			=> 'Tímiþröskuldur fyrir skráningu:',
	'RegistrationDelayInfo'		=> 'Lægsti tímiþröskuldur til að fylla út skráningarformið, sem greinir bots frá mönnum (í sekúndum).',

	// Formatter settings
	'FormatterSettingsInfo'		=> 'Hópur parametra sem ber ábyrgð á fínstillingu vefsins. Breyttu þeim ekki nema þú séir viss um hvað þeir gera.',
	'FormatterSettingsUpdated'	=> 'Uppfærðar formatteringarstillingar',

	'TextHandlerSection'		=> 'Textahandili:',
	'Typografica'				=> 'Setningarleiðrétting:',
	'TypograficaInfo'			=> 'Að slökkva á þessum valkosti eykir hraða ferlið við að bæta við athugasemdum og vista síður.',
	'Paragrafica'				=> 'Merkingar paragrafá:',
	'ParagraficaInfo'			=> 'Svipar fyrri valkosti, en þeir leiða til þess að sjálfvirkri efnisyfirliti (<code>{{toc}}</code>) verði sleppt.',
	'AllowRawhtml'				=> 'Heilt á hófi HTML:',
	'AllowRawhtmlInfo'			=> 'Þessi valkostur getur verið hættilegur á opnum vef.',
	'SafeHtml'					=> 'Sía HTML:',
	'SafeHtmlInfo'				=> 'Útrelir að hættulegum HTML-hlutum séu vistaðir. Að slökkva á síunni á opnum vef með HTML-stuðning er <span class="underline">mjög</span> óhentugt!',

	'WackoFormatterSection'		=> 'Wiki-textaformater (Wacko-formater)',
	'X11colors'					=> 'Notkun X11-lita:',
	'X11colorsInfo'				=> 'Víkkar litavalið fyrir <code>??(color) bakgrunn??</code> og <code>!!(color) texti!!</code>Að slökkva á þessum valkosti eykir hraða ferlið við að bæta við athugasemdum og vista síður.',
	'WikiLinks'					=> 'Slökkva á wikilengjum:',
	'WikiLinksInfo'				=> 'Slökkvar á tengingum fyrir <code>CamelCaseWords</code>: CamelCase-örðin þín verða ekki lengur tengd beint við nýja síðu. Þetta er gagnlegt þegar þú vinnur yfir ólíkum nafnarýmdum/klasum. Sjálfgefið er slökkt.',
	'BracketsLinks'				=> 'Slökkva á tengingum innan sviga:',
	'BracketsLinksInfo'			=> 'Slökkvar á <code>[[tenging]]</code> og <code>((tenging))</code> setningu.',
	'Formatters'				=> 'Slökkva á formeterum:',
	'FormattersInfo'			=> 'Slökkvar á <code>%%kóði%%</code> setningu, sem notuð er af litunarkerkjum.',
	'LegacyInlineCode'			=> 'Greina innbyrðis kóða',
	'LegacyInlineCodeInfo'		=> 'Greina wiki-markup innan <code>##kóði##</code> (<span class="cite">úrelt, verður fjarlægt</span>)',

	'DateFormatsSection'		=> 'Dagsetningarformát',
	'DateFormat'				=> 'Dagsetningarformátið:',
	'DateFormatInfo'			=> '(dagur, mánuður, ár)',
	'TimeFormat'				=> 'Tímaformátið:',
	'TimeFormatInfo'			=> '(klukkustund, mínúta)',
	'TimeFormatSeconds'			=> 'Formát nákvæmrar tíma:',
	'TimeFormatSecondsInfo'		=> '(klukkustundir, mínútur, sekúndur)',
	'NameDateMacro'				=> 'Formát <code>::@::</code> makró:',
	'NameDateMacroInfo'			=> '(nafn, tími), t.d. <code>Notandanafn (17.11.2016 16:48)</code>',
	'Timezone'					=> 'Tímasvæði:',
	'TimezoneInfo'				=> 'Tímasvæði sem notað er til að sýna tíma notendum sem ekki eru skráðir inn (gestum). Skráðir notendur geta breytt tímasvæði sínu í stillingum notanda.',
	'AmericanDate'				=> 'Bandrísk dagsetning:',
	'AmericanDateInfo'			=> 'Notar amerískt dagsetningarformát sem sjálfgefið fyrir ensku.',

	'Canonical'					=> 'Nota algilt kanónísk URL:',
	'CanonicalInfo'				=> 'Öll tengli eru búin til sem absolút URL á formiðu %1. Það er æskilegt að nota URL sem tengjast rótinni vefþjónarins á formiðu %2.',
	'LinkTarget'				=> 'Hvar opin ytri tengli opnast:',
	'LinkTargetInfo'			=> 'Opnar hvern ytri tengil í nýju gluggavef. Bætir <code>target="_blank"</code> við tenglasetninguna.',
	'Noreferrer'				=> 'noreferrer:',
	'NoreferrerInfo'			=> 'Krefst þess að vefrummaðurinn sendi ekki HTTP Referer-höfuð þegar notandi fylgir tenglinum. Bætir <code>rel="noreferrer"</code> við tenglasetninguna.',
	'Nofollow'					=> 'nofollow:',
	'NofollowInfo'				=> 'Segir skýrkjum að tenglin eigi ekki að hafa áhrif á styrkleika markmiðssíðunnar í því leitarvísitun. Bætir <code>rel="nofollow"</code> við tenglasetninguna.',
	'UrlsUnderscores'			=> 'Móta veffang (URL) með botnstrengjum:',
	'UrlsUnderscoresInfo'		=> 'Til dæmis: %1 verður %2 með þessum valkosti.',
	'ShowSpaces'				=> 'Sýna bil í WikiNöfnum:',
	'ShowSpacesInfo'			=> 'Sýnir bil í WikiNöfnum, t.d. að <code>MyName</code> sé sýnt sem <code>My Name</code> með þessum valkosti.',
	'NumerateLinks'				=> 'Númera tengli í prentunarsýni:',
	'NumerateLinksInfo'			=> 'Númerar og birir alla tengla neðst í prentunarsýninu með þessum valkosti.',
	'YouareHereText'			=> 'Slökkva á og sjá tengli sem visa til sjálfs:',
	'YouareHereTextInfo'		=> 'Sýnir tengla til sömu síðu, með <code>&lt;b&gt;####&lt;/b&gt;</code>. Allir tengli til sjálfsins missa tenglaformun en eru sýndir sem feitletraður texti.',

	// Pages settings
	'PagesSettingsInfo'			=> 'Hér getur þú sett eða breytt grunnsíðum kerfisins sem notaðar eru innan wikiins. Gakktu úr skugga um að þú búir til eða breytir viðeigandi síðum í wiknum samkvæmt stillingunum hér.',
	'PagesSettingsUpdated'		=> 'Uppfærðar stillingar grunnsíðna',

	'ListCount'					=> 'Fjöldi atriða í hverjum lista:',
	'ListCountInfo'				=> 'Fjöldi atriða sem sýndur er á hverjum lista fyrir gesti, eða sem sjálfgefið gildi fyrir nýja notendur.',

	'ForumSection'				=> 'Valkostir sprauts',
	'ForumCluster'				=> 'Sprauturklasi:',
	'ForumClusterInfo'			=> 'Rótarklasi fyrir sprauturhluta (aðgerð %1).',
	'ForumTopics'				=> 'Fjöldi umræðuefna á hverri síðu:',
	'ForumTopicsInfo'			=> 'Fjöldi umræðuefna sem sýnd eru á hverri síðu lista í sprauturhlutunum (aðgerð %1).',
	'CommentsCount'				=> 'Fjöldi athugasemda á hverri síðu:',
	'CommentsCountInfo'			=> 'Fjöldi athugasemda sem sýnd eru á hverri síðu lista yfir athugasemdir. Þetta á við um allar athugasemdir vefsins, ekki aðeins þær sem skráðar eru í sprautunum.',

	'NewsSection'				=> 'Fréttahlutur',
	'NewsCluster'				=> 'Klasi fyrir fréttir:',
	'NewsClusterInfo'			=> 'Rótarklasi fyrir fréttahluta (aðgerð %1).',
	'NewsStructure'				=> 'Uppbygging fréttaklasa:',
	'NewsStructureInfo'			=> 'Geymir greinarnar eftir atviki í undurklasa eftir ári/mánuði eða viku (t.d. <code>[klasi]/[ár]/[mánuður]</code>).',

	'LicenseSection'			=> 'Notkunarleyfi',
	'DefaultLicense'			=> 'Sjálfgefið notkunarleyfi:',
	'DefaultLicenseInfo'		=> 'Hvaða notkunarleyfi innihald þitt er birt undir.',
	'EnableLicense'				=> 'Kveikja á notkunarleyfi:',
	'EnableLicenseInfo'			=> 'Kveikja á til að sýna upplýsingar um notkunarleyfi.',
	'LicensePerPage'			=> 'Notkunarleyfi fyrir hverja síðu:',
	'LicensePerPageInfo'		=> 'Leyfir notkunarleyfi fyrir hverja síðu, sem eigandi síðunnar getur valið í eignarþáttum síðunnar.',

	'ServicePagesSection'		=> 'Þjónustusíður',
	'RootPage'					=> 'Forsíða:',
	'RootPageInfo'				=> 'Merkið á aðalsíðu þinni, opnast sjálfkrafa þegar notandi heimsækir vefinn þinn.',

	'PrivacyPage'				=> 'Persónuverndarstefna:',
	'PrivacyPageInfo'			=> 'Síðan með persónuverndarstefnu vefsins.',

	'TermsPage'					=> 'Stefnum og reglur:',
	'TermsPageInfo'				=> 'Síðan með reglum vefsins.',

	'SearchPage'				=> 'Leit:',
	'SearchPageInfo'			=> 'Síða með leitarsniðinu (aðgerð %1).',
	'RegistrationPage'			=> 'Skráning:',
	'RegistrationPageInfo'		=> 'Síða til að skrá nýja notanda (aðgerð %1).',
	'LoginPage'					=> 'Innskráning notanda:',
	'LoginPageInfo'				=> 'Innskráningarsíða vefsins (aðgerð %1).',
	'SettingsPage'				=> 'Stillingar notanda:',
	'SettingsPageInfo'			=> 'Síða til að sérstilla notandasnið (aðgerð %1).',
	'PasswordPage'				=> 'Breyta lykilorði:',
	'PasswordPageInfo'			=> 'Síða með formi til að breyta eða sækja lykilorð notanda (aðgerð %1).',
	'UsersPage'					=> 'Notandalisti:',
	'UsersPageInfo'				=> 'Síða með lista yfir skráða notendur (aðgerð %1).',
	'CategoryPage'				=> 'Flokkur:',
	'CategoryPageInfo'			=> 'Síða með lista yfir flokkaðar síður (aðgerð %1).',
	'GroupsPage'				=> 'Hópar:',
	'GroupsPageInfo'			=> 'Síða með lista yfir vinnuhópa (aðgerð %1).',
	'WhatsNewPage'				=> 'Hvað er nýtt:',
	'WhatsNewPageInfo'			=> 'Síða með lista yfir allar nýjar, eyddar eða breyttar síður, ný viðhengi og athugasemdir. (aðgerð %1).',
	'ChangesPage'				=> 'Nýlegar breytingar:',
	'ChangesPageInfo'			=> 'Síða með lista yfir síðurnar sem var síðast breytt (aðgerð %1).',
	'CommentsPage'				=> 'Nýlegar athugasemdir:',
	'CommentsPageInfo'			=> 'Síða með lista yfir nýlegar athugasemdir á síðunni (aðgerð %1).',
	'RemovalsPage'				=> 'Eyddar síður:',
	'RemovalsPageInfo'			=> 'Síða með lista yfir nýlega eyddar síður (aðgerð %1).',
	'WantedPage'				=> 'Eftirleitnar síður:',
	'WantedPageInfo'			=> 'Síða með lista yfir vantar síður sem visað er í (aðgerð %1).',
	'OrphanedPage'				=> 'Lausar síður:',
	'OrphanedPageInfo'			=> 'Síða með lista yfir til staðar síður sem ekki eru tengdar við aðrar síður með tenglum (aðgerð %1).',
	'SandboxPage'				=> 'Sandkassi:',
	'SandboxPageInfo'			=> 'Síða þar sem notendur geta æft wiki-markup.',
	'HelpPage'					=> 'Hjálp:',
	'HelpPageInfo'				=> 'Skjölunarsniðið um notkun vefverkfæra.',
	'IndexPage'					=> 'Yfirlit:',
	'IndexPageInfo'				=> 'Síða með lista yfir allar síður (aðgerð %1).',
	'RandomPage'				=> 'Slembi:',
	'RandomPageInfo'			=> 'Hleður slembisíðu (aðgerð %1).',


	// Notification settings
	'NotificationSettingsInfo'	=> 'Parametrar fyrir tilkynningar kerfisins.',
	'NotificationSettingsUpdated'	=> 'Uppfærðar tilkynningastillingar',

	'EmailNotification'			=> 'Tilkynning í tölvupósti:',
	'EmailNotificationInfo'		=> 'Leyfa tilkynningar í tölvupósti. Settu á Kveikt til að kveikja á tölvupósttilkynningum eða Slökkt til að slökkva á þeim. Athugaðu að það hefur engin áhrif á tölvupóst sem sendist í tengslum við skráningu notanda.',
	'Autosubscribe'				=> 'Sjálfvirk skráning:',
	'AutosubscribeInfo'			=> 'Tilkynna sjálfkrafa eiganda síðu um breytingar á henni.',

	'NotificationSection'		=> 'Sjálfgefnar tilkynningastillingar notanda',
	'NotifyPageEdit'			=> 'Tilkynna um breytingu á síðu:',
	'NotifyPageEditInfo'		=> 'Í bið - Sendir aðeins tölvupósttilkynningu fyrir fyrstu breytinguna þar til notandinn heimsækir síðuna aftur.',
	'NotifyMinorEdit'			=> 'Tilkynna um minniháttar breytingu:',
	'NotifyMinorEditInfo'		=> 'Sendir einnig tilkynningar um minniháttar breytingar.',
	'NotifyNewComment'			=> 'Tilkynna um nýja athugasemd:',
	'NotifyNewCommentInfo'		=> 'Í bið - Sendir aðeins tölvupósttilkynningu fyrir fyrstu athugasemdina þar til notandinn heimsækir síðuna aftur.',

	'NotifyUserAccount'			=> 'Tilkynna um nýjan notanda:',
	'NotifyUserAccountInfo'		=> 'Stjórnandi fær tilkynningu þegar nýr notandi er stofnaður með skráningarformið.',
	'NotifyUpload'				=> 'Tilkynna upphleðslu skrár:',
	'NotifyUploadInfo'			=> 'Úrvaldsmenn fá tilkynningu þegar skrá er hlaðin upp.',

	'PersonalMessagesSection'	=> 'Einkabréf',
	'AllowIntercomDefault'		=> 'Leyfa samskipti:',
	'AllowIntercomDefaultInfo'	=> 'Með því að kveikja á þessum valkosti geta aðrir notendur sent einkabréf á tölvupóstfang viðtakanda án þess að hann sé birtur.',
	'AllowMassemailDefault'		=> 'Leyfa hópstölvupósti:',
	'AllowMassemailDefaultInfo'	=> 'Senda aðeins skilaboð til þeirra notenda sem hafa gefið stjórnendum heimild til að senda þeim upplýsingar í tölvupósti.',

	// Resync settings
	'Synchronize'				=> 'Samþetta',
	'UserStatsSynched'			=> 'Notandatölfræði samþetta.',
	'PageStatsSynched'			=> 'Síðutölfræði samþetta.',
	'FeedsUpdated'				=> 'RSS-fjöldar uppfærðar.',
	'SiteMapCreated'			=> 'Nýja útgáfa vefkortsins varstofnuð.',
	'ParseNextBatch'			=> 'Greina næsta hóp síðna:',
	'WikiLinksRestored'			=> 'Wikilengir endurheimtar.',

	'LogUserStatsSynched'		=> 'Samþetta notandatölfræði',
	'LogPageStatsSynched'		=> 'Samþetta síðutölfræði',
	'LogFeedsUpdated'			=> 'Samþetta RSS-fjöldar',
	'LogPageBodySynched'		=> 'Endurgreintir efni síðu og tenglar',

	'UserStats'					=> 'Notandatölfræði',
	'UserStatsInfo'				=> 'Notandatölfræði (fjöldi athugasemda, eignda síðna, útgáfa og skráa) getur í einhverjum aðstæðum verið ólíkt raunverulegum gögnum. <br>Þessi aðgerð uppfærir tölfræðið þannig að það passi við raunveruleg gögn í gagnagrunninum.',
	'PageStats'					=> 'Síðutölfræði',
	'PageStatsInfo'				=> 'Síðutölfræði (fjöldi athugasemda, skráa og útgáfa) getur í einhverjum aðstæðum verið ólíkt raunverulegum gögnum. <br>Þessi aðgerð uppfærir tölfræðið þannig að það passi við raunveruleg gögn í gagnagrunninum.',

	'AttachmentsInfo'			=> 'Uppfærir skráahásvör fyrir öll viðhengi í gagnagrunninum.',
	'AttachmentsSynched'		=> 'Öll viðhengi skráa endurhásvörnuð',
	'LogAttachmentsSynched'		=> 'Öll viðhengi skráa endurhásvörnuð',

	'Feeds'						=> 'Fjöldar',
	'FeedsInfo'					=> 'Ef síður eru breyttar beint í gagnagrunninum er mögulegt að efni RSS-fjöldanna endurspegli ekki breytingarnar. <br>Þessi funkció samþettir RSS-rásirnar við núverandi ástand gagnagrunnins.',
	'XmlSiteMap'				=> 'XML-vefykort',
	'XmlSiteMapInfo'			=> 'Þessi funkció samþettir XML-vefkortið við núverandi ástand gagnagrunnins.',
	'XmlSiteMapPeriod'			=> 'Tímabil %1 daga. Síðast skrifað %2.',
	'XmlSiteMapView'			=> 'Sýna vefkortið í nýjum glugga.',

	'ReparseBody'				=> 'Endurgreina allar síður',
	'ReparseBodyInfo'			=> 'Tæmir <code>body_r</code> í síðutöflunni svo að hver síða sé tekin upp aftur næst þegar hún er skoðuð. Þetta getur verið gagnlegt ef þú breyttir formeterunum eða léndir lénkina á wiknum þínum.',
	'PreparsedBodyPurged'		=> 'Femptið <code>body_r</code> reit í síðutöflunni.',

	'WikiLinksResync'			=> 'Wikilengir',
	'WikiLinksResyncInfo'		=> 'Tekur upp alla tengli innan vefsins aftur og endurheimur efni <code>page_link</code> og <code>file_link</code> töflanna ef það hefur orðið skemmt eða flutt (þetta getur tekið nokkurn tíma).',
	'RecompilePage'				=> 'Endurtaka öll síðurnar (mjög dýrt)',
	'ResyncOptions'				=> 'Viðbótarvalkostir',
	'RecompilePageLimit'		=> 'Fjöldi síðna sem greindar eru í einu.',

	// Email settings
	'EmaiSettingsInfo'			=> 'Þessar upplýsingar eru notaðar þegar kerfið sendir tölvupóst til notenda þína. Gakktu úr skugga um að tölvupóstfanginn sem þú tilgreinir sé gildur, því að öll svör sem snýrast til baka eða ekki eru afhent fara að hafa þettafang. Ef vefþjónustuveitandi þinn býður ekki upp eigin tölvupóstþjónustu (byggða á PHP) getur þú sent skilaboð beint í gegnum SMTP. Þetta krefst heimilisfangs hæfilegra þjónar (leitaðu til þess hjá vefþjónustuveitanda þínum ef þarf). Ef þjónarinn krefst auðkenningar (og aðeins þá) skaltu slá inn nauðsynlegu notandanafni, lykilorði og auðkenningaraðferð.',

	'EmailSettingsUpdated'		=> 'Uppfærðar tölvupóststillingar',

	'EmailFunctionName'			=> 'Nafn tölvupóstfunkts:',
	'EmailFunctionNameInfo'		=> 'Tölvupóstfunkurinn sem notaður er til að senda póst í gegnum PHP.',
	'UseSmtpInfo'				=> 'Veldu <code>SMTP</code> ef þú vilt eða þarft að senda tölvupóst í gegnum tiltekinn þjón í stað þess að nota staðbundna póstfunktsins.',

	'EnableEmail'				=> 'Kveikja á tölvupósti:',
	'EnableEmailInfo'			=> 'Kveikja á sendingu tölvupósta.',

	'EmailIdentitySettings'		=> 'Tölvupóstauðkenni vefsins',
	'FromEmailName'				=> 'Nafn sendanda:',
	'FromEmailNameInfo'			=> 'Nafn sendandans sem notað er í <code>From:</code> hausnum öllra tölvupósttilkynninga sem sendast frá vefnum.',
	'EmailSubjectPrefix'		=> 'Forsetning efnis:',
	'EmailSubjectPrefixInfo'	=> 'Valfrjálst forsining tölvupóstsefnis, t.d. <code>[Forsetning] Efni</code>. Ef hún er ekki tilgreind er sjálfgefin forsning Nafn vefsins: %1.',

	'NoReplyEmail'				=> 'Svara ekki fang:',
	'NoReplyEmailInfo'			=> 'Þetta fang, t.d. <code>noreply@example.com</code>, birtist í <code>From:</code> fangi tölvupósta öllra tilkynninga sem sendast frá vefnum.',
	'AdminEmail'				=> 'Tölvupóstur eiganda vefsins:',
	'AdminEmailInfo'			=> 'Þetta fang er notað til stjórnunar, til dæmis við tilkynningu um nýjan notanda.',
	'AbuseEmail'				=> 'Tölvupóstþjónusta fyrir misnotkun:',
	'AbuseEmailInfo'			=> 'Fang fyrir beiðnir um fljótfærgi máli: skráning með erlendu tölvupóstfangi o.s.frp. Það getur verið sama fang og eiganda vefsins.',

	'SendTestEmail'				=> 'Senda prófunarþóst',
	'SendTestEmailInfo'			=> 'Þetta sendir prófunarþóst á fangið sem er skráð í þínum aðgangi.',
	'TestEmailSubject'			=> 'Wikiþinn er rétt uppsettur til að senda tölvupóst',
	'TestEmailBody'				=> 'Ef þú fékkst þennan póst er wikiþinn rétt uppsettur til að senda tölvupóst.',
	'TestEmailMessage'			=> 'Prófunarþósturinn hefur verið sendur.<br>Ef þú færð hann ekki skaltu athuga tölvupóststillingar þínar.',

	'SmtpSettings'				=> 'SMTP-stillingar',
	'SmtpAutoTls'				=> 'Tækifærislegt TLS:',
	'SmtpAutoTlsInfo'			=> 'Kveikir sjálfkrafa á dulkóðun ef þjónarinn tilbýður TLS-dulkóðun (eftir að þú hefur tengst þjónarinn), jafnvel þótt þú hafir ekki stillt tengimáta fyrir <code>SMTPSecure</code>.',
	'SmtpConnectionMode'		=> 'Tengimáta fyrir SMTP:',
	'SmtpConnectionModeInfo'	=> 'Aðeins notað ef nauðsynlegt er að hafa notandanafn og lykilorð. Spurðu þjónustuveitandann ef þú ert ekki viss um hvaða aðferð á að nota.',
	'SmtpPassword'				=> 'SMTP-lykilorð:',
	'SmtpPasswordInfo'			=> 'Sláðu aðeins inn lykilorð ef SMTP-þjónarinn þín krefst þess.<br><em><strong>Aðvörun:</strong> Þetta lykilorð verður vistað í skýrum texta í gagnagrunninum og er sýnilegt öllum sem hafa aðgang að gagnagrunninum þínum eða geta séð þessa stillingasíðu.</em>',
	'SmtpPort'					=> 'Gátt SMTP-þjónar:',
	'SmtpPortInfo'				=> 'Breyttu þessu aðeins ef þú veist að SMTP-þjónarinn þinn er á annarri gátt. <br>(sjálfgefið: <code>tls</code> á gátt 587 (eða jafnvel 25) og <code>ssl</code> á gátt 465).',
	'SmtpServer'				=> 'Vistfang SMTP-þjónar:',
	'SmtpServerInfo'			=> 'Athugaðu að þú þarft að tilgreina samskiptaformið sem þjónarinn þinn notaðar. Ef þú notaðar SSL verður þetta að vera <code>ssl://mail.example.com</code>.',
	'SmtpUsername'				=> 'SMTP-notandanafn:',
	'SmtpUsernameInfo'			=> 'Sláðu aðeins inn notandanafn ef SMTP-þjónarinn þín krefst þess.',

	// Upload settings
	'UploadSettingsInfo'		=> 'Hér getur þú stillt aðalstillingar viðhengja og þeirra sérstöku flokka.',
	'UploadSettingsUpdated'		=> 'Uppfærðar upphleðslustillingar',

	'FileUploadsSection'		=> 'Upphleðslur skráa',
	'RegisteredUsers'			=> 'skráðir notendur',
	'RightToUpload'				=> 'Réttindi til að hlaða upp skrám:',
	'RightToUploadInfo'			=> '<code>admins</code> merkir að aðeins notendur í hópnum admins geti að hlaða upp skrám. <code>1</code> merkir að upphleðsla sé opin skráðum notendum. <code>0</code> merkir að upphleðsla sé slökkt.',
	'UploadMaxFilesize'			=> 'Hámarksskrástærð:',
	'UploadMaxFilesizeInfo'		=> 'Hámarksstærð hverrar skrár. Ef þessi gildi er 0 er hámarksstærð upphleðslu einungis takmörkuð af PHP-stillingunum þínum.',
	'UploadQuota'				=> 'Samnýtir kvóti á viðhengi:',
	'UploadQuotaInfo'			=> 'Hámarkspláss á geymsludreifum sem er í boði fyrir viðhengi á heilu wiknum, þar sem <code>0</code> merkir óbegrensanegt. %1 notað.',
	'UploadQuotaUser'			=> 'Geymslukvóti á hvern notanda:',
	'UploadQuotaUserInfo'		=> 'Takmarkun á því geymslukvóti sem einn notandi getur hlaðið upp, þar sem <code>0</code> merkir óbegrensanegt.',

	'FileTypes'					=> 'Skrártypir',
	'UploadOnlyImages'			=> 'Leyfa aðeins upphleðslu mynda:',
	'UploadOnlyImagesInfo'		=> 'Leyfa aðeins upphleðslu myndaskráa á síðunni.',
	'AllowedUploadExts'			=> 'Leyfilegar skrártypir:',
	'AllowedUploadExtsInfo'		=> 'Leyfilegar endingar á skrám til upphleðslu, comaðar (t.d. <code>png, ogg, mp4</code>); annars eru allar skráendingar leyfðar.<br>Þú ættir að takmarka leyfilegar skráendingar að því minnsta sem vefþinn þín þarf til að starfa rétt.',
	'CheckMimetype'				=> 'Athuga MIME-týpa:',
	'CheckMimetypeInfo'			=> 'Sumar vafra geta svindriflát að ætla rangt mimetype fyrir skrár sem eru hlaðnar upp. Þessi valkostur tryggir að slíkar skrár séu hafnaðar.',
	'SvgSanitizer'				=> 'SVG-hreinsir:',
	'SvgSanitizerInfo'			=> 'Með þessu er hægt að hreinsa SVG-skrár til að koma í veg fyrir að SVG/XML-óöryggi komist inn.',
	'TranslitFileName'			=> 'Umskrá skráfnafn:',
	'TranslitFileNameInfo'		=> 'Ef það á við og ekki er þörf fyrir Unicode-stafi er mjög ráðlegt að aðeins samþykkja bókstafi og tölur í skráfnöfnum.',
	'TranslitCaseFolding'		=> 'Umbreyta skráfnöfnum í lágstafi:',
	'TranslitCaseFoldingInfo'	=> 'Þessi valkostur hefur aðeins áhrif þegar umskrá er virk.',

	'Thumbnails'				=> 'Myndasýni',
	'CreateThumbnail'			=> 'Búa til myndasýni:',
	'CreateThumbnailInfo'		=> 'Býr til myndasýni í öllum mögulegum tilvikum.',
	'ImageQuality'				=> 'Forstill myndagæða:',
	'ImageQualityInfo'			=> 'Gæði þegar myndasýni eru stækkkuð eða minnkuð. Forstill sem velja gildi fyrir hverja kóðun og gefa sambærilegan skyntanlegslegt niðurstöðu.',
	'MaxImageArea'				=> 'Hámarksflatarmál myndar:',
	'MaxImageAreaInfo'			=> 'Hámarksfjöldi pixla sem upprunaleg mynd getur haft. Þetta setur takmark á notkun minnis í afþjötkunarskeiðinu við stækkun myndar.<br><code>-1</code> merkir að stærð myndarinnar verður ekki athuguð áður en hún er skömmtuð. <code>0</code> merkir að gildið verði reiknað sjálfkrafa.',
	'MaxThumbWidth'				=> 'Hámarksbreidd myndasýnis í pixlum:',
	'MaxThumbWidthInfo'			=> 'Myndasýni sem eru búin til munu ekki fara yfir breiddina sem er stillt hér.',
	'MinThumbFilesize'			=> 'Lægmarksskrástærð myndasýnis:',
	'MinThumbFilesizeInfo'		=> 'Ekki er búið til myndasýnis fyrir myndir sem eru minni en þetta.',
	'MaxImageWidth'				=> 'Takmark á myndastærð á síðum:',
	'MaxImageWidthInfo'			=> 'Hámarksbreidd sem mynd getur haft á síðum, annars er myndasýni í minni skömmt búið til.',

	// Deleted module
	'DeletedObjectsInfo'		=> "Listi yfir eyddar síður, útgáfur og skrár.\n									Fjarlægðu eða endurheimtu síðurnar, útgáfurnar eða skrárnar úr gagnagrunninum með því að smella á hlekkinn <em>Fjarlægja</em>\n									eða <em>Endurheimta</em> í viðeigandi röð. (Passaðu upp, það er ekki beðið um staðfestingu þegar þú eyðir!)",

	// Filter module
	'FilterSettingsInfo'		=> 'Ord sem sjálfkrafa eru sneidd þínum wiki.',
	'FilterSettingsUpdated'		=> 'Uppfærðar spamm-síustillingar',

	'WordCensoringSection'		=> 'Sneið á orðum',
	'SPAMFilter'				=> 'Spamm-sía:',
	'SPAMFilterInfo'			=> 'Kveikja á spamm-síu',
	'WordList'					=> 'Orðalisti:',
	'WordListInfo'				=> 'Orð eða orðasambönd <code>hluti</code> sem skal vera á svartum lista (eitt í hverri línu)',

	// Log module
	'LogFilterTip'				=> 'Sía atburði eftir viðmiðum:',
	'LogAdvancedFilter'			=> 'Ímyndarleg sía',
	'LogLevel'					=> 'Stig',
	'LogLevelFilters'	=> [
		'1'		=> 'ekki minna en',
		'2'		=> 'ekki meira en',
		'3'		=> 'jafnt',
	],
	'LogDate'					=> 'Dagsetning',
	'LogEvent'					=> 'Atburður',
	'LogUsername'				=> 'Notandanafn',
	'LogLevels'	=> [
		'1'		=> 'alvarlegt',
		'2'		=> 'hæst',
		'3'		=> 'hátt',
		'4'		=> 'miðlungs',
		'5'		=> 'lágt',
		'6'		=> 'lægst',
		'7'		=> 'villuleit',
	],

	'LogCollapse'        => 'fella saman',
	'LogExpand'          => 'víkka út',
	'LogType'              => 'Tegund',
	'LogSearch'            => 'Leit',
	'LogSearchPlaceholder' => 'leita í skilaboðum...',
	'LogUserId'            => 'Notandaauðkenni',
	'LogExactMatch'        => 'nákvæm samsvaran',
	'LogFrom'              => 'Frá',
	'LogTo'                => 'Til',
	'LogSupportKey'        => 'Aðstoðarlykill',
	'LogContext'           => 'Samhengi',
	'LogTarget'            => 'Markmið',
	'LogUserAgent'         => 'Notandaagent',
	'LogReferer'           => 'Referer',
	'LogTotal'             => 'Samtals',
	'LogFilteredBy'        => 'Síað eftir',
	'LogClearFilter'       => 'Hreinsa síu',
	'LogActions'           => 'Aðgerðir',
	'LogDelete'            => 'Eyða',
	'LogDeleteConfirm'     => 'Eyða þessari annálsfærslu?',
	'LogDeleteSelected'    => 'Eyða valdum',
	'LogBulkAction'        => '— fjölgða aðgerð —',
	'LogApply'             => 'Beita',
	'LogExportCSV'         => 'Flytja út CSV',
	'LogExportJSON'        => 'Flytja út JSON',
	'LogPurged'            => 'Annálstafla var stytt.',
	'LogPurgedFiltered'     => '%1 annálsfærslur eyddar eftir síu.',
	'LogDeleted'           => 'Annálsfærslu eydd.',
	'LogDeletedBulk'        => '%1 annálsfærslur eyddar.',
	'LogPurgeSection'      => 'Eyðandi aðgerðir',
	'LogPurgeWarning'      => 'Það eru %1 færslur sem passa við núverandi sýn. Notaðu varlega.',
	'LogPurgeConfirm'      => 'Ég skil að þetta eyðir annálsfærslum endanlega',
	'LogPurgeFiltered'     => 'Hreinsa annál eftir síu',
	'LogPurgeFilteredConfirm' => 'Eyða öllum færslum sem passa við núverandi síu? Þetta er ekki hægt að afturkalla.',
	'LogPurgeAll'          => 'Hreinsa ALLAN annál',
	'LogPurgeAllConfirm'   => 'Eyða ÖLLUM annálsfærslum í gagnagrunninum? Þetta er ekki hægt að afturkalla.',
	'LogFindRelated'       => 'Finna tengdar færslur',
	'LogNoMatch'           => 'Engar annálsfærslur passa við núverandi síu.',

	'LogMarkAll'                => 'Merkja allar raðir á þessari síðu',
	'LogMarkNone'               => 'Aflétta merkingu allra raða',
	'LogSelectRow'              => 'Velja rað',

	// Massemail module
	'MassemailInfo'				=> 'Hér getur þú sent skilaboð til annaðhvort (1) allra notenda þína eða (2) allra notenda í ákveðnum hópi sem hafa kveikt á móttöku hópstölvupósta. Skilaboð verða send á uppgefna stjórnandi-fang tölvupósts, með dulum afrit (BCC) send til allra viðtakenda. Sjálfgefin stilling er að hámarki 20 viðtakenda séu í slíkum pósti. Ef fleiri en 20 viðtakendur eru verða viðbótarpóstir sendir. Ef þú sendir póst til stórs hóps skaltu hafa þolinmóði eftir að hafa sent hann og ekki stöðva síðuna í miðferli. Normalt er að hópstölvupóstur taki langan tíma. Þú færð tilkynningu þegar skriptan er lokin.',
	'LogMassemail'				=> 'Hópstölvupóstur sendi %1 til hóps / notanda ',
	'MassemailSend'				=> 'Senda hópstölvupóst',

	'NoEmailMessage'			=> 'Þú þarft að slá inn skilaboðum.',
	'NoEmailSubject'			=> 'Þú þarft að tilgreina efni skilaboðanna.',
	'NoEmailRecipient'			=> 'Þú þarft að tilgreina að minnsta kosti einn notanda eða notandahóp.',

	'MassemailSection'			=> 'Hópstölvupóstur',
	'MessageSubject'			=> 'Efni:',
	'MessageSubjectInfo'		=> '',
	'YourMessage'				=> 'Skilaboðin þín:',
	'YourMessageInfo'			=> 'Athugaðu að þú getur aðeins slegið inn óformáðum texta. Öll merking verður fjarlægð áður en sent er.',

	'NoUser'					=> 'Enginn notandi',
	'NoUserGroup'				=> 'Enginn notandahópur',

	'SendToGroup'				=> 'Senda til hóps:',
	'SendToUser'				=> 'Senda til notanda:',
	'SendToUserInfo'			=> 'Aðeins notendur sem gefa stjórnendum heimild til að senda þeim upplýsingar í tölvupósti fá hópstölvupóst. Þessi valkostur er í boði í notandastillingum þeirra undir Tilkynningar.',

	// System message module
	'SystemMessageInfo'			=> '',
	'SysMsgUpdated'				=> 'Uppfært kerfisskilaboð',

	'SysMsgSection'				=> 'Kerfisskilaboð',
	'SysMsg'					=> 'Kerfisskilaboð:',
	'SysMsgInfo'				=> 'Textinn þinn hér',

	'SysMsgType'				=> 'Tegund:',
	'SysMsgTypeInfo'			=> 'Tegund skilaboða (CSS).',
	'SysMsgAudience'			=> 'Leshópur:',
	'SysMsgAudienceInfo'		=> 'Leshópur sem kerfisskilaboðinu er sýnt.',
	'EnableSysMsg'				=> 'Kveikja á kerfisskilaboði:',
	'EnableSysMsgInfo'			=> 'Sýna kerfisskilaboð.',

	// User approval module
	'ApproveNotExists'			=> 'Veldu að minnsta kosti einn notanda með hnappnum Sett.',

	'LogUserApproved'			=> 'Notandi ##%1## samþyktur',
	'LogUserBlocked'			=> 'Notandi ##%1## blokkaður',
	'LogUserDeleted'			=> 'Notandi ##%1## fjarlægður úr gagnagrunninum',
	'LogUserCreated'			=> 'Stofnaði nýjum notanda ##%1##',
	'LogUserUpdated'			=> 'Uppfærði notanda ##%1##',
	'LogUserPasswordReset'		=> 'Lykilorði notanda ##%1## endurstilt',

	'UserApproveInfo'			=> 'Samþykktu nýja notendur áður en þeir geta skráð sig inn á vefinn.',
	'Approve'					=> 'Samþykkja',
	'Deny'						=> 'Hafna',
	'Pending'					=> 'Í bið',
	'Approved'					=> 'Samþykkt',
	'Denied'					=> 'Hafað',

	// DB Backup module
	'BackupStructure'			=> 'Uppbygging',
	'BackupData'				=> 'Gögn',
	'BackupFolder'				=> 'Mappa',
	'BackupTable'				=> 'Tafla',
	'BackupCluster'				=> 'Klasi:',
	'BackupFiles'				=> 'Skrár',
	'BackupNote'				=> 'Athugið:',
	'BackupSettings'			=> 'Tilgreindu þá öryggisafritunaratriði sem þú vilt.<br>Rótarklasinn hefur ekki áhrif á öryggisafritun allra skráa og skráa í skyndiminni (þegar þú velur þau eru þau alltaf vistuð í heild).<br><br><strong>Aðhugi</strong>: Til að koma í veg fyrir að upplýsingar tapist úr gagnagrunninum þegar tilgreind er rótarklasi verður töflurnar í þessu öryggisafrituni ekki endurbakkaðar, sama og þegar aðeins er tekin öryggisafritun af töfluuppbyggingu án þess að gögn séu vistuð. Til að breyta öllum töflunum fullkomlega í öryggisafritunarformið þarftu að taka <em> fullt öryggisafritun gagnagrunnins (uppbygging og gögn) án þess að tilgreina klasa</em>.',
	'BackupCompleted'			=> 'Öryggisafritun og gagnaskráning lokið.<br>Skrár öryggisafritunarpakkans voru vistaðar í undirmöppunni %1.<br>Notaðu FTP til að hlaða niður (varðveitu möppuuppbyggingu og skráfnöfn þegar þú afritar).<br> Til að endurheimta öryggisafritun eða fjarlægja pakka skaltu fara í <a href="%2">Endurheimta gagnagrunn</a>.',
	'LogSavedBackup'			=> 'Vistaði öryggisafritun gagnagrunnins ##%1##',
	'Backup'					=> 'Öryggisafritun',
	'CantReadFile'				=> 'Ekki er hægt að lesa skrána %1.',

	// DB Restore module
	'RestoreInfo'				=> 'Þú getur endurheimt hvaða öryggisafritunarpakka sem er og fjarlægt þeim frá þjónarinn.',
	'ConfirmDbRestore'			=> 'Viltu endurheimta öryggisafritunina %1?',
	'ConfirmDbRestoreInfo'		=> 'Biddu þess, þetta getur tekið nokkurn tíma.',
	'RestoreWrongVersion'		=> 'Rangt WackoWiki-útgáfa!',
	'DirectoryNotExecutable'	=> 'Mappan %1 er ekki keyranleg.',
	'BackupDelete'				=> 'Ertu viss um að þú vilt fjarlægja öryggisafritunina %1?',
	'BackupDeleteInfo'			=> '',
	'RestoreOptions'			=> 'Viðbótarvalkostir við endurheimtu:',
	'RestoreOptionsInfo'		=> '* Áður en <strong>öryggisafritun klasa</strong> er endurheimt er marktöflurnar ekki eyddar (til að koma í veg fyrir að upplýsingar klasa sem ekki var öryggisafritaðar tapist). Við endurheimtu myndast því tvíkafa færslur. Í eðlilegu hátti er öllum þeim skipt út fyrir færslurnar úr öryggisafrituninni (með SQL <code>REPLACE</code>), en ef þessi hakkboxi er merktur er allar tvíkafa færslur slepptar (núverandi gildi færslu verða varðveitt) og aðeins færslur með nýjum lyklum bætt við töflunni (SQL <code>INSERT IGNORE</code>).<br><strong>Aðhugi</strong>: Þegar full öryggisafritun vefsins er endurheimt hefur þessi valkostur ekki gildi.<br><br>** Ef öryggisafritunin inniheldur notandaskrár (heimilis- og síðaskrár, skrár í skyndiminni o.s.frp.) þá skulu þær í eðlilegu hátti nema til staðar skrám með sama nafni og þeim verður komið í sömu möppu þegar þær eru endurheimtar. Þessi valkostur gerir þér kleift að vista núverandi afrit af skrúnum og endurheimta aðeins nýjar skrár úr öryggisafrituninni (þær sem vantar á þjónarinn).',
	'IgnoreDuplicatedKeysNr'	=> 'Hunsa tvíkafa lykla í töflu (ekki skrifa yfir)',
	'IgnoreSameFiles'			=> 'Hunsa sömu skrár (ekki skrifa yfir)',
	'NoBackupsAvailable'		=> 'Engar öryggisafritningar í boði.',
	'BackupEntireSite'			=> 'Allur vefurinn',
	'BackupRestored'			=> 'Öryggisafritunin er endurheimt, yfirlitsskýrsla er fylgd hér að neðan. Til að eyða þessum öryggisafritunarpakka skaltu smella á',
	'BackupRemoved'				=> 'Valda öryggisafritunin hefur verið fjarlægð.',
	'LogRemovedBackup'			=> 'Fjarlægði öryggisafritun gagnagrunnins ##%1##',

	'DbEngineInvalid'			=> 'Ógildur gagnagrunnarvél, ætlar %1',
	'RestoreStarted'			=> 'Endurheimt hófst',
	'RestoreParameters'			=> 'Notaði parametra',
	'IgnoreDuplicatedKeys'		=> 'Hunsa tvíkafa lykla',
	'IgnoreDuplicatedFiles'		=> 'Hunsa tvíkafa skrár',
	'SavedCluster'				=> 'Vistaður klasi',
	'DataProtection'			=> 'Gagnverndun - %1 sleppt',
	'AssumeDropTable'			=> 'Gerð ráð fyrir %1',
	'RestoreSQLiteDatabase'		=> 'Endurheimt SQLite-gagnagrunninn',
	'SQLiteDatabaseRestored'	=> 'Gagnagrunnur endurheimtur án hass við:',
	'RestoreTableStructure'		=> 'Endurheimt uppbyggingu töflunnar',
	'RunSqlQueries'				=> 'Framkvæma SQL-fyrirmæli:',
	'CompletedSqlQueries'		=> 'Lokið. Framkvæmd fyrirmæli:',
	'NoTableStructure'			=> 'Uppbygging töflanna var ekki vistuð - sleppt',
	'RestoreRecords'			=> 'Endurheimt efni töflanna',
	'ProcessTablesDump'			=> 'Hlaða niður og vinna úr töfluhleðslum',
	'Instruction'				=> 'Fyrirmæli',
	'RestoredRecords'			=> 'færslur:',
	'RecordsRestoreDone'		=> 'Lokið. Heildarfjöldi færslna:',
	'SkippedRecords'			=> 'Gögn ekki vistuð - sleppt',
	'RestoringFiles'			=> 'Endurheimt skrár',
	'DecompressAndStore'		=> 'Afþakka og vista efni möppna',
	'HomonymicFiles'			=> 'samnefndar skrár',
	'RestoreSkip'				=> 'slept',
	'RestoreReplace'			=> 'skipt út',
	'RestoreFile'				=> 'Skrá:',
	'RestoredFiles'				=> 'endurheimtar:',
	'SkippedFiles'				=> 'sleptar:',
	'FileRestoreDone'			=> 'Lokið. Heildarfjöldi skráa:',
	'FilesAll'					=> 'allar:',
	'SkipFiles'					=> 'Skrár eru ekki vistaðar - sleppt',
	'RestoreDone'				=> 'ENDURHEIMT LOKIÐ',

	'BackupCreationDate'		=> 'Stofnunardagur',
	'BackupPackageContents'		=> 'Efni pakkans',
	'BackupRestore'				=> 'Endurheimta',
	'BackupRemove'				=> 'Fjarlægja',
	'RestoreYes'				=> 'Já',
	'RestoreNo'					=> 'Nei',
	'LogDbRestored'				=> 'Öryggisafritun gagnagrunnins ##%1## endurheimt.',

	'BackupArchived'			=> 'Öryggisafritunin %1 var skráð í safn.',
	'BackupArchiveExists'		=> 'Safn öryggisafritunarinnar %1 er þegar til.',
	'LogBackupArchived'			=> 'Öryggisafritun ##%1## skráð í safn.',

	// User module
	'UsersInfo'					=> 'Hér getur þú breytt upplýsingum notenda þinna og ákveðnum sérstökum valkostum.',

	'UsersAdded'				=> 'Notandi bætt við',
	'UsersDeleteInfo'			=> 'Eyða notanda:',
	'EditButton'				=> 'Breyta',
	'UsersAddNew'				=> 'Bæta við nýjum notanda',
	'UsersDelete'				=> 'Ertu viss um að þú vilt fjarlægja notandann %1?',
	'UsersDeleted'				=> 'Notandinn %1 var eyddur úr gagnagrunninum.',
	'UsersRename'				=> 'Endurnefna notandann %1 í',
	'UsersRenameInfo'			=> '* Athugið: Breytingin hefur áhrif á allar síður sem eru skráðar á þennan notanda.',
	'UsersUpdated'				=> 'Notandi uppfærður.',

	'UserIP'					=> 'IP',
	'UserSignuptime'			=> 'Skráningartími',
	'UserActions'				=> 'Aðgerðir',
	'NoMatchingUser'			=> 'Engir notendur uppfylla skilyrðin',

	'UserAccountNotify'			=> 'Tilkynna notanda',
	'UserNotifySignup'			=> 'tilkynna notandanum um nýja aðganginn',
	'UserVerifyEmail'			=> 'setja staðfestingarlykil tölvupósts og bæta við hlekk til staðfestingar tölvupósts',
	'UserReVerifyEmail'			=> 'Senda staðfestingarlykil tölvupósts aftur',

	// Groups module
	'GroupsInfo'				=> 'Frá þessum borði getur þú stjórnað öllum notandahópum þínum. Þú getur eytt, stofnað og breytt fyrirliggjandi hópa. Auk þess getur þú valið leiðstjóra hópa, breytt stöðu hópa (opinna/falinna/lokaðra) og sett nafn og lýsingu hóps.',

	'LogMembersUpdated'			=> 'Uppfærðir meðlimir notandahóps',
	'LogMemberAdded'			=> 'Bætti meðlimi ##%1## í hóp ##%2##',
	'LogMemberRemoved'			=> 'Fjarlægði meðlimi ##%1## úr hópi ##%2##',
	'LogGroupCreated'			=> 'Stofnaði nýjum hópi ##%1##',
	'LogGroupRenamed'			=> 'Hópi ##%1## endurnefnt í ##%2##',
	'LogGroupRemoved'			=> 'Fjarlægði hópi ##%1##',

	'GroupsMembersFor'			=> 'Meðlimir hóps',
	'GroupsDescription'			=> 'Lýsing',
	'GroupsModerator'			=> 'Úrvaldsmaður',
	'GroupsOpen'				=> 'Opnir',
	'GroupsActive'				=> 'Virkir',
	'GroupsTip'					=> 'Smelltu til að breyta hópi',
	'GroupsUpdated'				=> 'Hópar uppfærðir',
	'GroupsAlreadyExists'		=> 'Þessi hópur er þegar til.',
	'GroupsAdded'				=> 'Hópur var bætt við.',
	'GroupsRenamed'				=> 'Hópi var endurnefnt.',
	'GroupsDeleted'				=> 'Hópurinn %1 og allar tengdar síður voru eyddar úr gagnagrunninum.',
	'GroupsAdd'					=> 'Bæta við nýjum hópi',
	'GroupsRename'				=> 'Endurnefna hópinn %1 í',
	'GroupsRenameInfo'			=> '* Athugið: Breytingin hefur áhrif á allar síður sem eru skráðar á þennan hóp.',
	'GroupsDelete'				=> 'Ertu viss um að þú vilt fjarlægja hópinn %1?',
	'GroupsDeleteInfo'			=> '* Athugið: Breytingin hefur áhrif á alla meðlimi sem eru skráðir í þennan hóp.',
	'GroupsIsSystem'			=> 'Hópurinn %1 tilheyrir kerfinu og ekki er hægt að fjarlægja hann.',
	'GroupsStoreButton'			=> 'Vista hópa',
	'GroupsEditInfo'			=> 'Veldu úrvalstakkann til að breyta listanum yfir hópa.',

	'GroupAddMember'			=> 'Bæta við meðlimi',
	'GroupRemoveMember'			=> 'Fjarlægja meðlim',
	'GroupAddNew'				=> 'Bæta við hópi',
	'GroupEdit'					=> 'Breyta hópi',
	'GroupDelete'				=> 'Fjarlægja hóp',

	'MembersAddNew'				=> 'Bæta við nýjum meðlimi',
	'MembersAdded'				=> 'Nýr meðlimur var bættur við hópinn.',
	'MembersRemove'				=> 'Ertu viss um að þú vilt fjarlægja meðliminn %1?',
	'MembersRemoved'			=> 'Meðlimurinn var fjarlægður úr hópnum.',

	// Statistics module
	'DbStatSection'				=> 'Tölfræði gagnagrunns',
	'DbTable'					=> 'Tafla',
	'DbRecords'					=> 'Færslur',
	'DbSize'					=> 'Stærð',
	'DbIndex'					=> 'Vísir',
	'DbTotal'					=> 'Samtals',

	'FileStatSection'			=> 'Tölfræði skráarkerfis',
	'FileFolder'				=> 'Mappa',
	'FileFiles'					=> 'Skrár',
	'FileSize'					=> 'Stærð',
	'FileTotal'					=> 'Samtals',

	// Sysinfo module
	'SysInfo'					=> 'Útgáfuupplýsingar:',
	'SysParameter'				=> 'Parametri',
	'SysValues'					=> 'Gildi',

	'WackoVersion'				=> 'WackoWiki',
	'LastWackoUpdate'			=> 'Síðasta uppfærsla',
	'ServerOS'					=> 'OS',
	'ServerName'				=> 'Nafn þjónar',
	'WebServer'					=> 'Vefþjónn',
	'HttpProtocol'				=> 'HTTP-samskiptaform',
	'DbVersion'					=> 'Gagnagrunnur',
	'SqlModesGlobal'			=> 'Globælir SQL-móðar',
	'SqlModesSession'			=> 'SQL-móðar setu',
	'IcuVersion'				=> 'ICU',
	'PhpVersion'				=> 'PHP',
	'MemoryLimit'				=> 'Minni',
	'UploadFilesizeMax'			=> 'Hámarksskrástærð upphleðslu',
	'PostMaxSize'				=> 'Hámarksstærð pósts',
	'MaxExecutionTime'			=> 'Hámarkskeyrslutími',
	'SessionPath'				=> 'Setuslóð',
	'PhpDefaultCharset'			=> 'Sjálfgefið stafafjöllun PHP',
	'GZipCompression'			=> 'GZip-þjötkun',
	'PhpExtensions'				=> 'PHP-útvíkkanir',
	'ApacheModules'				=> 'Apache-einingar',

	// DB repair module
	'DbRepairSection'			=> 'Viðgerð gagnagrunns',
	'DbRepair'					=> 'Viðgerð gagnagrunns',
	'DbRepairInfo'				=> 'Þetta skrift getur sjálfkrafa leitað að algengum vandamálum í gagnagrunninum og viðgert þeim. Viðgerð getur tekið nokkurn tíma, hafðu því þolinmóði.',

	'DbOptimizeRepairSection'	=> 'Viðgerð og bestýring gagnagrunns',
	'DbOptimizeRepair'			=> 'Viðgerð og bestýring gagnagrunns',
	'DbOptimizeRepairInfo'		=> 'Þetta skrift getur einnig reynt að bestýra gagnagrunninn. Þetta bætir afkastan í einhverjum aðstæðum. Viðgerð og bestýring gagnagrunnins getur tekið langan tíma og gagnagrunnurinn verður læstur á meðan bestýringin stendur yfir.',

	'TableOk'					=> 'Taflan %1 er í góðu ástandi.',
	'TableNotOk'				=> 'Taflan %1 er ekki í góðu ástandi. Hún tilkynnir eftirfarandi villu: %2. Þetta skrift mun reyna að viðgera þessa töflu&hellip;',
	'TableRepaired'				=> 'Taflan %1 var viðgert með góðum árangri.',
	'TableRepairFailed'			=> 'Ekki tókst að viðgera töfluna %1. <br>Villa: %2',
	'TableAlreadyOptimized'		=> 'Taflan %1 er þegar bestýrð.',
	'TableOptimized'			=> 'Taflan %1 var bestýrð með góðum árangri.',
	'TableOptimizeFailed'		=> 'Ekki tókst að bestýra töfluna %1. <br>Villa: %2',
	'TableNotRepaired'			=> 'Ekki tókst að viðgera öll vandamál gagnagrunnins.',
	'RepairsComplete'			=> 'Viðgerð lokin',

	// Inconsistencies module
	'InconsistenciesInfo'		=> 'Sýna og laga ólíki, eytta eða tiltakka lausar færslur nýjum notanda / gildi.',
	'Inconsistencies'			=> 'Ólíki',
	'CheckDatabase'				=> 'Gagnagrunnur',
	'CheckDatabaseInfo'			=> 'Athuga ólíki í færslum gagnagrunnins.',
	'CheckFiles'				=> 'Skrár',
	'CheckFilesInfo'			=> 'Athuga yfirgefinar skrár, skrár sem engin tilvísun er eftir í skráatöflunni.',
	'Records'					=> 'Færslur',
	'InconsistenciesNone'		=> 'Enginn ólíki í gögnum fundust.',
	'InconsistenciesDone'		=> 'Ólíki í gögnum var lagað.',
	'InconsistenciesRemoved'	=> 'Ólíki fjarlægð',
	'Check'						=> 'Athuga',
	'Solve'						=> 'Laga',

	// Bad Behaviour module
	'BbInfo'					=> 'Greinir og blokkar óæskilegar vefheimsóknir, útilar sjálfvirkum spambotum aðgang.<br>Fyrir nánari upplýsingar skaltu heimsóka %1 heimasíðunni.',
	'BbEnable'					=> 'Kveikja á Bad Behaviour:',
	'BbEnableInfo'				=> 'Allar aðrar stillingar eru hægt að breyta í stillingamöppunni %1.',
	'BbStats'					=> 'Bad Behaviour hefur blokkað %1 tilraunir á aðgangi á síðustu 7 dögum.',

	'BbSummary'					=> 'Yfirlit',
	'BbLog'						=> 'Annál',
	'BbSettings'				=> 'Stillingar',
	'BbWhitelist'				=> 'Hvitelisti',

	// --> Log
	'BbHits'					=> 'Heimsóknir',
	'BbRecordsFiltered'			=> 'Sýnir %1 af %2 færslum sem eru síðan með síu eftir',
	'BbStatus'					=> 'Staða',
	'BbBlocked'					=> 'Blokkað',
	'BbPermitted'				=> 'Leyft',
	'BbIp'						=> 'IP',
	'BbGetPost'					=> 'GET/POST',
	'BbUri'						=> 'URI',
	'BbRecordsAll'				=> 'Sýnir allar %1 færslur',
	'BbShow'					=> 'Sýna',
	'BbIpDateStatus'			=> 'IP/Dagsetning/Staða',
	'BbHeaders'					=> 'Höfuð',
	'BbEntity'					=> 'Efni beitnar',

	'BbSearchPlaceholder'        => 'Leita í UA, URI, IP, host, support_key, status…',
	'BbFilterAnyCategory'        => 'Hver flokkur',
	'BbFilterAnyMethod'          => 'Hver aðferð',
	'BbFilterAnyStatus'          => 'Hver staða',
	'BbFilterBlockedOnly'        => 'Aðeins blokkuð',
	'BbFilterPermittedOnly'      => 'Aðeins leyfð',
	'BbFilterApply'              => 'Beita',
	'BbFilterClear'              => 'Hreinsa síur',
	'BbChipSearch'               => 'Leit',
	'BbChipCategory'             => 'Flokkur',
	'BbChipMethod'               => 'Aðferð',
	'BbChipStatus'               => 'Staða',
	'BbChipRemove'               => 'Fjarlægja þessa síu',
	'BbFilterByCategory'         => 'Síá eftir þessum flokki',
	'BbSearchBySupportKey'       => 'Leita eftir þessum aðstoðarlykil',

	// === Check flag (operator-marked records, exempt from autodelete) ===
	'BbFilterAnyCheck'         => 'Hver athafnarstaða',
	'BbFilterCheckedOnly'      => 'Aðeins merkt',
	'BbFilterUncheckedOnly'    => 'Aðeins ómerkt',
	'BbChipCheck'              => 'Athafnarstaða',
	'BbChecked'                => 'merkt',
	'BbUnchecked'              => 'ómerkt',
	'BbActionCheck'            => 'merka',
	'BbActionUncheck'          => 'afmerkja',
	'BbRowChecked'             => 'Annálsfærslu merkt sem athafnaða',
	'BbRowUnchecked'           => 'Athafnarmerkingu annálsfærslu fjarlægð',
	'BbRowCheckedHint'         => 'Þessi færsla er athafnað — undan því að vera hreinsuð sjálfkrafa',
	'BbRowUncheckedHint'       => 'Merktu þessa færslu til að hún verði varðveitt við sjálfka hreinsun',
	'BbBulkCheckSelected'      => 'Merka sem athafnað',
	'BbBulkUncheckSelected'    => 'Aflétta merkingu',
	'BbBulkChecked'            => 'Merkti %1 færslur sem athafnaðar',
	'BbBulkUnchecked'          => 'Aflétti merkingu %1 færslna',

	// --> Whitelist
	'BbOptionsSaved'			=> 'Valkostir vistaðir.',
	'BbWhitelistHint'			=> 'Óviðeigandi hvitelisti MUN þú fara áætlaður fyrir spammi, eða valda því að Bad Behaviour hætta að virka alveg! EKKI SETJA Á HVITLISTA nema þú séir 100% VISS um að þú eirir það.',
	'BbIpAddress'				=> 'IP-fang',
	'BbIpAddressInfo'			=> 'IP-fang eða CIDR-formats fangabil sem setja á hvitelista (eitt í hverri línu)',
	'BbUrl'						=> 'URL',
	'BbUrlInfo'					=> 'URL-fragment sem byrja á / eftir hýsilheiti vefsins (eitt í hverri línu)',
	'BbUserAgent'				=> 'Notandaagent',
	'BbUserAgentInfo'			=> 'Notandaagent-strengir sem setja á hvitelista (eitt í hverri línu)',

	// --> Settings
	'BbSettingsUpdated'			=> 'Uppfærðar Bad Behaviour-stillingar',
	'BbLogRequest'				=> 'Skrifar HTTP-beiðni í annál',
	'BbLogVerbose'				=> 'Nákvæmt',
	'BbLogNormal'				=> 'Venjulegt (mælt með)',
	'BbLogOff'					=> 'Ekki skrifa í annál (ekki mælt með)',
	'BbSecurity'				=> 'Öryggi',
	'BbStrict'					=> 'Ströng athugun',
	'BbStrictInfo'				=> 'blokkar meiri spamm en getur einnig blokkað einhverja',
	'BbOffsiteForms'			=> 'Leyfa frumskráningu frá öðrum vefsíðum',
	'BbOffsiteFormsInfo'		=> 'Nauðsynlegt fyrir OpenID; eykur spamm sem berst',
	'BbHttpbl'					=> 'http:BL',
	'BbHttpblInfo'				=> 'Til að nota http:BL-eiginleika Bad Behaviour þarftu að hafa %1',
	'BbHttpblKey'				=> 'Aðgangslykill http:BL',
	'BbHttpblThreat'			=> 'Lægsta ógnarstig (25 er mælt með)',
	'BbHttpblMaxage'			=> 'Hámarksaldur gagna (30 er mælt með)',
	'BbReverseProxy'			=> 'Afturvendur umferðarþjónn / álagajafnari',
	'BbReverseProxyInfo'		=> 'Ef þú notar Bad Behaviour bak við afturvendan umferðarþjón, álagajafnara, HTTP-hraðun, efnisskyndiminni eða sambærilega tækni skaltu kveikja á afturvendum umferðarþjóni.<br>Ef þú hefur keðju tveggja eða fleiri afturvendra umferðarþjóna milli þjónarins þíns og opinna internetsins verður þú að tilgreina <em>öll</em> IP-fangabil (í CIDR-formati) allra umferðarþjóna, álagajafnara o.s.frp. Annars getur Bad Behaviour ekki fundið raunverulega IP-fang notandans.<br>Auk þess þarf umferðarþjónarinn þinn að setja IP-fang internetsnotandans í HTTP-höfuð. Ef þú tilgreinir ekki höfuð verður %1 notað. Flestir umferðarþjónar styðja þegar X-Forwarded-For og þú þyrftir þá aðeins að sjá um að það sé virkt á umferðarþjónunum þínum. Önnur algeng höfuðnöfn eru %2 og %3.',
	'BbReverseProxyEnable'		=> 'Kveikja á afturvendum umferðarþjóni',
	'BbReverseProxyHeader'		=> 'Höfuð sem inniheldur IP-fang internetsnotenda',
	'BbReverseProxyAddresses'	=> 'IP-fang eða CIDR-formats fangabil fyrir umferðarþjónana þína (eitt í hverri línu)',

	'BbBehavioral'           => 'Greining á hegðun',
	'BbEnableBehavioral'     => 'Kveikja á hegðunargreiningu (óvenjuleg tíðni, UA/IP sem skiptist um)',
	'BbEnableBehavioralInfo' => 'Fylgir mönstri beiðna í hverri setu. Óhætt að hafa kveikt á.',
	'BbEnableFingerprinting' => 'Kveikja á TLS/HTTP/2-fingrafóðrun (JA3, H2, röð höfuða)',
	'BbEnableFingerprintingInfo' => 'Blokkar aðeins þekktar slæmar fingrafóðrur. Krefst enable_fingerprinting=true. Getur valdið að einhverju réttri greiningu á gömlu vafra eða umferðarþjónum.',
	'BbInspectJson'          => 'Skoða JSON-likam beiðna eftir árásir',
	'BbInspectJsonInfo'      => 'AÐVÖRUN: Hryðir AJAX/JSON-forritum (wiki-markup og kóðabrot valda réttri greiningu). Settu á SLÖKKT.',
	'BbInspectMultipart'     => 'Skoða multipart/form-data-likam eftir árásir',
	'BbInspectMultipartInfo' => 'AÐVÖRUN: Hryðir upphleðslu skráa. Settu á SLÖKKT.',

	'BbEnableClientHints'      => 'Kveikja á staðfestingu Client Hints',
	'BbEnableClientHintsInfo'  => 'Staðfesta Sec-CH-UA-höfuð gagnvart User-Agent til að finna svindrifla vafra (Chrome 89+).',
	'BbEnableAgentic'          => 'Kveikja á greiningu á hegðun gervigylfa',
	'BbEnableAgenticInfo'      => 'Finna mynstur gervigylfa: hugsa-tháð-sækja, ekki línuleg leiðsla, nákvæm miðun.',
	'BbStrictSearchEngines'    => 'Ströng meðhöndlum leitarvísis',
	'BbStrictSearchEnginesInfo' => 'Beita strangari athugunum á óstaðfestum leitarvísibotum (Googlebot, Bingbot, …) áður en þeim er leyft að komast í.',
	'BbEnableDynamicIp'        => 'Kveikja á sökn dynamic IP-fangahlaum',
	'BbEnableDynamicIpInfo'    => 'Sækja opinberar IP-fangahlaa frá Google, Bing, OpenAI, Anthropic, Apple o.s.frp. (í skyndiminni 24 klst., eldnýtt 7 dagar).',

	'BbAiCrawlers'           => 'Stýring AI-leitara',
	'BbBlockUnverifiedAi'    => 'Blokka óstaðfesta AI-leitara',
	'BbBlockUnverifiedAiInfo' => 'Blokkar AI-leitara sem ekki standast DNS/IP-staðfestingu (svindrifla botar).',
	'BbStrictAi'             => 'Ströng AI-stilling (blokkar einnig staðfesta AI sem ekki eru leyfð)',
	'BbStrictAiInfo'         => 'Blokkar ALLA AI-leitara sem ekki eru á leyfilistanum, jafnvel þótt þeir séu staðfestir.',
	'BbAllowedAiCrawlers'    => 'Leyfðir AI-leitaralykill (einn í hverri línu)',
	'BbAllowedAiCrawlersInfo' => 'Lykill: GPTBot, ClaudeBot, Google-Extended, PerplexityBot, Meta-ExternalAgent, Applebot-Extended, CCBot, ia_archiver',

	'BbDnsbl'                => 'DNSBL / http:BL',
	'BbDnsblEnabled'         => 'Kveikja á DNSBL-athugunum',
	'BbDnsblLists'           => 'DNSBL-listar (einn í hverri línu)',
	'BbDnsblListsInfo'       => 'Sjálfgefið: zen.spamhaus.org, bl.spamcop.net',

	'BbRateLimits'           => 'Takmarkun á tíðni',
	'BbRateLimitEnabled'     => 'Kveikja á takmarkun á tíðni',
	'BbRateGlobalRequests'   => 'Globælar beiðnir á hverju tímabili',
	'BbRateGlobalWindow'     => 'Globált tímabil (sekúndur)',
	'BbRatePerMinuteRequests'=> 'Beiðnir á mínútu',
	'BbRatePerMinuteWindow'  => 'Mínútutímabil (sekúndur)',
	'BbRatePostRequests'     => 'POST-beiðnir á hverju tímabili',
	'BbRatePostWindow'       => 'POST-tímabil (sekúndur)',
	'BbRateLoginRequests'    => 'Innskráningarbeiðnir á hverju tímabili',
	'BbRateLoginWindow'      => 'Innskráningartímabil (sekúndur)',

	'BbChallenge'            => 'Krefingarkerfi',
	'BbChallengeEnabled'     => 'Kveikja á krefingum',
	'BbChallengeProvider'    => 'Veitandi krefinga',
	'BbChallengeSiteKey'     => 'Lykill vefs',
	'BbChallengeSecretKey'   => 'Leyndarlykill',
	'BbRecaptchaMinScore'    => 'Lægsta einkunn reCAPTCHA v3',

	'BbPerformance'          => 'Afkast',
	'BbSkipExtensions'       => 'Slepta endingum (einn í hverri línu)',
	'BbSkipPaths'            => 'Slepta slóðarforu (einn í hverri línu)',

	'BbGeoip'                => 'GeoIP / ASN-blokkun',
	'BbGeoipEnabled'         => 'Kveikja á GeoIP-leit',
	'BbGeoipDbPath'          => 'Slóð MaxMind-gagnagrunns',
	'BbBlockedCountries'     => 'Blokkaðar lönd (ISO-kóðar, eitt í hverri línu)',
	'BbBlockedAsns'          => 'Blokkaðar ASN-númer (eitt í hverri línu)',

	'BbBlockPage'                  => 'Blokkunarblað',
	'BbShowDetailedBlockPage'      => 'Sýna nánari blokkunarblað',
	'BbShowDetailedBlockPageInfo'  => 'Sýna ástæðu, URI beiðnar og tæknilegan aðstoðarlykil á blokkunarblaðinu. Mælt með fyrir notkun í framleiðslu.',
	'BbShowContactInfo'            => 'Sýna tengiliði á blokkunarblaði',
	'BbShowContactInfoInfo'        => 'Sýna tölvupóst stjórnanda á blokkunarblaðinu (aðeins þegar nánari blokkunarblað er kveikt á).',
	'BbSettingsSaveFailed'         => 'Ekki tókst að vista Bad Behaviour-stillingar',

	// === Basic section ===
	'BbBasicSection'      => 'Grunnstillingar',
	'BbAdvancedSection'   => 'Ímyndarlegar stillingar',
	'BbAdvancedHint'      => 'Flestir rekstraraðilar þarfa ekki að breyta þessum.',

	// === Basic knobs ===
	'BbPreset'            => 'Forstill botta',
	'BbPresetInfo'        => 'Hvaða botta á að þekkja. "minimal" (sjálfgefið) er hraðvirkast; "full" er alhliða þróttasta.',
	'BbStrictness'        => 'Áræði blokkunar',
	'BbStrictnessInfo'    => 'monitor-only skrifar í annál en blokkar ekkert; normal blokkar staðfesta árásarmenn; strict blokkar áhlaust.',
	'BbLoggingMode'       => 'Annálskráning',
	'BbLoggingModeInfo'   => 'Normal (mælt með), Verbose (skrifar hverja beiðni), Off',
	'BbLogModeNormal'     => 'Venjulegt',
	'BbLogModeVerbose'    => 'Nákvæmt',
	'BbLogModeOff'        => 'Slökkt',
	'BbBehindProxy'       => 'Vefurinn er bak við afturvendan umferðarþjón eða CDN',
	'BbBehindProxyInfo'   => 'Kveikja á þessu ef vefurinn er bak við Cloudflare, AWS, GCP, Fastly o.s.frp. Þú þarft að bæta við IP-fangahlaum umferðarþjóna í ímyndarlegu stillingunum — án þeirra er ekki hægt að finna raunveruleg IP-fang notenda.',

	// === Advanced section headers ===
	'BbAdvCore'           => 'Kjarni',
	'BbAdvReverseProxy'   => 'Afturvendur umferðarþjónn',
	'BbAdvAiCrawlers'     => 'AI-leitarar',
	'BbAdvBotCategories'  => 'Flokkar botta',
	'BbAdvDnsVerification'=> 'DNS-staðfesting',
	'BbAdvRateLimits'     => 'Takmarkun á tíðni',
	'BbAdvHeadDetection'  => 'Greining á HEAD-beiðnum',
	'BbAdvAssetScraping'  => 'Greining á skræpingu eignar',
	'BbAdvDynamicIp'      => 'Dynamic IP-fangahlaar',
	'BbAdvOnDemandRefresh'=> 'IP-uppfærsla eftir beiðni',
	'BbAdvHttpbl'         => 'Project Honeypot http:BL',
	'BbAdvDnsbl'          => 'DNSBL',
	'BbAdvChallenge'      => 'Krefing / CAPTCHA',
	'BbAdvPerformance'    => 'Afkast',
	'BbAdvGeoip'          => 'GeoIP / ASN-blokkun',
	'BbAdvFingerprints'   => 'TLS / HTTP/2-fingrafóðrur',
	'BbAdvCustomRules'    => 'Sérstök reglur',
	'BbAdvBlockPage'      => 'Blokkunarblað',

	// === on_demand_ip_refresh cloud providers ===
	'BbCloudProviderAws'        => 'AWS',
	'BbCloudProviderCloudflare' => 'Cloudflare',
	'BbCloudProviderFastly'     => 'Fastly',
	'BbCloudProviderGcp'        => 'Google Cloud',
	'BbCloudProvidersInfo'      => 'Takmarka IP-uppfærslu eftir beiðni til tiltekinna veitenda. Ótilt = allir fjórir.',

	// === Log retention ===
	'BbAdvLogRetention'              => 'Varðleika annáls',
	'BbLogRetentionEnabled'          => 'Kveikja á sjálfvirkri hreinsun annáls',
	'BbLogRetentionEnabledInfo'      => 'Eyða reglulega annálsröðum sem eru eldri en varðleikatímið. Mælt með fyrir vefsíður án aðgangs að cron.',
	'BbLogRetentionMaxAgeDays'       => 'Varðleikatími (dagar)',
	'BbLogRetentionMaxAgeDaysInfo'   => 'Röðum eldri en þessu er eytt. Sjálfgefið: 7. Algeng gildi: 7, 14, 30, 90.',
	'BbLogRetentionMaxRows'          => 'Hámarksfjöldi raða (0 = engin mörk)',
	'BbLogRetentionMaxRowsInfo'      => 'Ef þetta er stillt eru elstu röðin eydd þegar taflan verður stærri en þessi fjöldi, óháð aldri. Gagnlegt fyrir vefsíður mikillar umferðar.',
	'BbLogRetentionProbability'       => 'Deilir likindna (1 af N)',
	'BbLogRetentionProbabilityInfo'   => '1 af N beiðnum athuga eldstufylkið. Hærra = minna álag á gagnagrunninum. Sjálfgefið: 1000.',
	'BbLogRetentionMinInterval'      => 'Lægsta bil milli hreinsunna (sekúndur)',
	'BbLogRetentionMinIntervalInfo'  => 'Fastri lágmarksmörk á tíðni hreinsunna. Sjálfgefið: 21600 (6 klst.).',
	'BbLogRetentionLockTtl'          => 'TTL læs á hreinsun (sekúndur)',
	'BbLogRetentionLockTtlInfo'      => 'Hversu lengi hreinsingar mutexinn er haldinn. Sjálfgefið: 600 (10 mínútur).',

	// === misc new fields ===
	'BbDnsVerificationEnabled'  => 'Kveikja á DNS-staðfestingu',
	'BbDnsVerificationInfo'     => 'Staðfesta fullyrðingar botta (t.d. Googlebot) með umkehrðri DNS-leit. Finnur svindrifla botta.',
	'BbDnsTimeoutMs'            => 'Tímarof DNS-leitar (ms)',
	'BbDnsPositiveTtl'          => 'TTL jákvæðra skyndiminnisfærslna (sekúndur)',
	'BbDnsNegativeTtl'          => 'TTL neikvæðra skyndiminnisfærslna (sekúndur)',
	'BbDnsRequireForward'       => 'Krefja fram á báðum (PTR + A-samsvaran færslum)',
	'BbDnsRequireForwardInfo'   => 'Finnur PTR-svindrifl en bætir við biðtíma og hættu á rangt IPv6-mat.',

	'BbHeadRefererExemptPaths'  => 'HEAD-slóðir undan tekju (einn í hverri línu)',
	'BbHeadRefererExemptInfo'   => 'Slóðir þar sem HEAD án Referer er réttlegt (t.d. /api/, /wp-json/).',

	'BbAssetExtensionsLabel'    => 'Endingar eignar sem á að vernda (einn í hverri línu)',
	'BbAssetExtensionsInfo'     => 'Skrártypir sem fylgst er með vegna beinnar skræpingar án síðuálags.',

	'BbOnDemandBotIds'          => 'Bottaauðkenni sem á að uppfæra (tómt = öll)',
	'BbOnDemandBotIdsInfo'      => 'Takmarka uppfærslu á tilteknum botum. Skildu eftir tómt til að uppfæra alla skráða botta.',
	'BbOnDemandProbability'     => 'Deilir likindna (1 af N)',
	'BbOnDemandMinAge'          => 'Lægst aldur skyndiminnis (sekúndur)',
	'BbOnDemandLockTtl'         => 'TTL læs (sekúndur)',
	'BbOnDemandCacheTtl'        => 'TTL skyndiminnis (sekúndur)',
	'BbOnDemandFeedTimeout'     => 'Tímarof sækja fjölda (sekúndur)',

	'BbDynamicIpTtl'            => 'TTL skyndiminnis (sekúndur)',
	'BbDynamicIpFeeds'          => 'Fjöldar sem á að uppfæra (einn í hverri línu)',

	// === Time-window selector / dashboards ===
	'BbLastSeen'             => 'Sást síðast',
	'BbSeverity'             => 'Alvarleiki',
	'BbStatusBreakdown'      => 'Skipting eftir stöðu',
	'BbBotBreakdown'         => 'Skipting eftir botum',
	'BbTopBlocked'           => 'Mest hafnaði IP-fang',
	'BbGeoSummary'           => 'Yfirlit eftir landi',
	'BbCountry'              => 'Land',
	'BbAsn'                  => 'ASN',
	'BbVerifiedPct'          => 'Staðfest %',
	'BbNoData'               => 'Engin gögn fyrir valið tímabil',
	'BbCategory'             => 'Flokkur',
	'BbResponseTime'         => 'Svarstími',
	'BbDateCol'              => 'Tími / IP / Staða',
	'BbSelectRow'            => 'Velja rað',

	// === Active-filter chips ===
	'BbChipSlow'             => 'Aðeins hæg',
	'BbChipDate'             => 'Dagsetningartímabil',
	'BbChipResolved'         => 'Leyst',
	'BbChipStatusCode' => 'Stöðukóði',
	'BbChipIp'         => 'IP',
	'BbChipUa'         => 'UA',
	'BbChipUri'        => 'URI',
	'BbChipJa3'        => 'JA3',
	'BbChipAsn'        => 'ASN',
	'BbChipCountry'    => 'Land',

	// === Manage view additions ===
	'BbViewHeaders'          => 'Skoða höfuð',
	'BbViewBody'             => 'Skoða efni',
	'BbViewContentLabel'     => 'Efni',
	'BbViewModeFull'         => 'Fullt (sýnt alltaf)',
	'BbViewModeTeaser'       => 'Forsmið (smelltu til að víkka út)',
	'BbViewModeHidden'       => 'Falið (sýnt þegar beðið er um)',
	'BbHide'                 => 'fela',
	'BbChars'                => 'stafir',

	// === Custom rules ===
	'BbCustomRules'                => 'Sérstök reglur',
	'BbCustomRulesLabel'           => 'Sérstök reglur (eitt JSON-objekt í hverri línu)',
	'BbCustomRulesInfo'            => 'Hver lína er JSON-objekt með lykli: type (ip|ua_regex|ua_contains|asn|country|header), value, action (allow|block|challenge|log) og id. Dæmi: {"type":"ua_regex","value":"/Googlebot/i","action":"log","id":"audit_googlebot"}',

	// === Body scan ===
	'BbBodyScanSkipFields'         => 'Reitir sem eru sleptir við skönnun efnis',
	'BbBodyScanSkipFieldsInfo'     => 'Nafn á einum reit í hverri línu. Reitir á listanum eru sleptir við athugun efnis á SQL/XSS.',

	// === Advanced filters ===
	'BbAdvancedFilters'     => 'Ímyndarlegar síur',
	'BbDateFrom'            => 'Frá',
	'BbDateTo'              => 'Til',
	'BbJa3'                 => 'JA3-hás',
	'BbSlowOnly'            => 'Aðeins hægar beiðnir (>1s)',

	// === Resolved workflow ===
	'BbResolvedActive'      => 'Aðeins virkar',
	'BbResolvedOnly'        => 'Aðeins leystar',
	'BbResolvedAll'         => 'Virkar + leystar',
	'BbResolved'            => 'leyst',
	'BbActionResolve'       => 'leysta',
	'BbActionUnresolve'     => 'afleysa',
	'BbRowResolved'         => 'Annálsfærslu merkt sem leyst',
	'BbRowUnresolved'       => 'Annálsfærslu merkt sem óleyst',

	// === Bulk actions ===
	'BbBulkDeleteSelected'      => 'Eyða valdum',
	'BbBulkWhitelistSelected'   => 'Settja IP-fang á hvitelista',
	'BbBulkResolveSelected'     => 'Merka sem leyst',
	'BbBulkUnresolveSelected'   => 'Merka sem óleyst',
	'BbBulkHint'                => 'Merkðu raðirnar fyrst og smellu síðan á aðgerð.',
	'BbNoItemsSelected'         => 'Engar atriði valin',
	'BbBulkDeleted'             => 'Eyddi %1 annálsfærslum',
	'BbBulkWhitelisted'         => 'Bætti %1 IP-fangum á hvitelista',
	'BbBulkResolved'            => 'Merkti %1 færslur sem leystar',
	'BbBulkUnresolved'          => 'Merkti %1 færslur sem óleystar',
	'BbMarkAll'                 => 'Merkja allar raðir á þessari síðu',
	'BbMarkNone'                => 'Aflétta merkingu allra raða',

	'BbBulkFailed'              => 'Ekki tókst að uppfæra valdar raðir. Athugaðu gagnagrunninn eða reyndu aftur.',
	'BbBulkWhitelistedNone'     => 'Engin ný IP-fang voru bætt við — öll valin IP-fang voru þegar á hvitelistanum.',

	// === Verified badge ===
	'BbVerified'             => 'staðfest',
	'BbUnverified'           => 'óstaðfest',

	// === ResultCode enum mapping (BbStatus_<code>) ===
	'BbStatus_allowed'                    => 'Beiðni leyfð',
	'BbStatus_blocked.bot'                => 'Þekktur boti blokkaður',
	'BbStatus_blocked.ai_crawler'         => 'AI-leitari blokkaður',
	'BbStatus_blocked.seo_crawler'        => 'SEO-leitari blokkaður',
	'BbStatus_blocked.malicious_ua'       => 'Illviljað User-Agent',
	'BbStatus_blocked.attack_pattern'     => 'Árásargagn fundust',
	'BbStatus_blocked.dnsbl'              => 'DNSBL-samsvaran',
	'BbStatus_blocked.httpbl'             => 'http:BL-samsvaran',
	'BbStatus_blocked.behavioral'         => 'Óeðileg hegðun',
	'BbStatus_blocked.fingerprint'        => 'Slæm fingrafóðra',
	'BbStatus_blocked.rate_limit'         => 'Tíðnatakmarkun brotið',
	'BbStatus_blocked.custom_rule'        => 'Samsvaran sérstakrar reglu',
	'BbStatus_blocked.geoip'              => 'GeoIP-blokkun',
	'BbStatus_blocked.residential_proxy'  => 'Heimilisumferðarþjónn blokkaður',
	'BbStatus_challenge.required'         => 'Krefing nauðsynleg',
	'BbStatus_challenge.failed'           => 'Krefing mistókst',
	'BbStatus_error.internal'             => 'Innri villa',
	'BbStatus_error.configuration'        => 'Stillingarvilla',

	// === Time-window tabs ===
	'BbWindow24h' => 'Síðustu 24 klst.',
	'BbWindow7d'  => 'Síðustu 7 dagar',
	'BbWindow30d' => 'Síðustu 30 dagar',
	'BbWindowAll' => 'Allt tímabil',

	// === Preset dropdown ===
	'BbPresetMinimal'        => 'Lágmarks (sjálfgefið)',
	'BbPresetFull'           => 'Fullt',
	'BbPresetVerifiedOnly'   => 'Aðeins staðfest',
	'BbPresetNoAi'           => 'Engin AI',
	'BbPresetNoSeo'          => 'Engin SEO',
	'BbPresetEuOnly'         => 'Aðeins ESB',
	'BbPresetHumanOnly'      => 'Aðeins mannlegir',
	'BbPresetCustom'         => 'Sérstakt',

	// === Strictness dropdown ===
	'BbStrictnessMonitorOnly' => 'Aðeins vöktun',
	'BbStrictnessNormal'      => 'Venjulegt',
	'BbStrictnessStrict'      => 'Ströng',

	// === Challenge provider dropdown ===
	'BbChallengeProviderBuiltin'   => 'Innbyggt (PoW)',
	'BbChallengeProviderHcaptcha'  => 'hCaptcha',
	'BbChallengeProviderRecaptcha' => 'reCAPTCHA v3',
	'BbChallengeProviderTurnstile' => 'Cloudflare Turnstile',

	// === Head Request Detection (newly translated form labels) ===
	'BbEnableHeadRequest'        => 'Kveikja á greiningu á HEAD-beiðnum',
	'BbHeadRequireReferer'       => 'Krefja Referer á HEAD',
	'BbHeadFloodThreshold'       => 'Þröskuldur flóðs (á setu)',
	'BbHeadProbeThreshold'       => 'Þröskuldur athugunar (á IP / 5 mínútur)',

	// === Asset Scraping (newly translated form labels) ===
	'BbEnableAssetScraping'        => 'Kveikja á greiningu á skræpingu eignar',
	'BbAssetNoRefererThreshold'    => 'Þröskuldur án Referer (á IP / klukkustund)',
	'BbAssetOnlySessionThreshold'  => 'Þröskuldur setu aðeins með eign',
	'BbAssetPatternThreshold'      => 'Þröskuldur röðmynsturs (á IP / 5 mínútur)',

	// === Dynamic IP Ranges ===
	'BbEnableDynamicIpRanges' => 'Kveikja á dynamic IP-fangahlaum',

	// === On-demand IP Refresh ===
	'BbEnableOnDemandRefresh'    => 'Kveikja á uppfærslu eftir beiðni',
	'BbOnDemandRefreshInfo'      => 'Uppfæra skyndiminni IP-fangahlaa á meðan beiðnir eru. Notaðu þegar þú hefur ekki aðgang að cron.',
	'BbOnDemandBotIdsPlaceholder' => 'googlebot, gptbot, claude…',

	// === Fingerprint field labels ===
	'BbFpBadJa3'          => 'Slæm JA3',
	'BbFpBadH2'           => 'Slæm H2',
	'BbFpBotHeaderOrders' => 'Röð höfuða botta',
	'BbFpExpectedJa3'     => 'Áætlað JA3',

	// === Bot category list titles + hint ===
	'BbListBlocked'   => 'Blokkað',
	'BbListChallenge' => 'Krefing (CAPTCHA)',
	'BbListLogOnly'   => 'Aðeins í annál (ekki framkvæmt)',
	'BbListAllowed'   => 'Álykt leyft',
	'BbListHint'      => 'Flokkar á þessum lista fá aðgerðina óháð sjálfgefnri flokkastillingu.',

	// === Bot category dropdown labels (manage filter) ===
	'BbCatSearchEngine'    => 'Leitarvísir',
	'BbCatAiCrawler'       => 'AI-leitari',
	'BbCatSocialCrawler'   => 'Félagslegur leitari',
	'BbCatSeoCrawler'      => 'SEO-leitari',
	'BbCatArchiveCrawler'  => 'Safnaleitari',
	'BbCatMonitoring'      => 'Vöktun',
	'BbCatFeedReader'      => 'Fjöldalæsir',
	'BbCatShoppingCrawler' => 'Kaupaleitari',
	'BbCatCloudInfra'      => 'Skýjainfrastruktúra',
	'BbCatSecurityScanner' => 'Öryggisskanni',
	'BbCatResidentialProxy'=> 'Heimilisumferðarþjónn',
	'BbCatMalicious'       => 'Illvilji',
	'BbCatUnknown'         => 'Óþekkt',

	// === Placeholders ===
	'BbJa3Placeholder' => '32-stafa hás',

	// === Summary severity group labels ===
	'BbSevAttackPatterns' => 'Árásarmynstur',
	'BbSevChallenges'     => 'Krefingar gefnar',
	'BbSevPermitted'      => 'Leyft',
	'BbSevErrors'         => 'Villingar',

	// === Summary table column (was used but missing from set) ===
	'BbCategories' => 'Flokkar',

	'BbResultBreakdown'    => 'Skipting niðurstöðna',
	'BbBreakdownBlocked'   => 'Blokkað',
	'BbBreakdownMonitored' => 'Vaktað',
	'BbBreakdownAllowed'   => 'Leyft',
	'BbViewAllInLog'       => 'Skoða allt í annál',
	'BbAllowedHintVerbose' => 'Leyfð umferð er aðeins skráð í annál þegar nákvæm annálskráning er kveikt á. Settu logging_mode=verbose í Stillingar til að sjá hvað kemst í gegnum.',


// Mail queue operational messages
	'tool_mailqueue' => [
		'name' => 'Tölvupóstbiðröð',
		'title' => 'Ástand tölvupóstbiðraðar',
	],
	'MailQueueCliHint' => 'Keyrðu %1 með cron eða systemd til að tæma biðröðina. Slökktu á að nýjum skilaboðum sé bætt í biðröðina og sendu uppsöfnuð skilaboð áður en farið er aftur í samstillta afhendingu.',
	'MailQueueAsync' => 'Ósamstillt afhending:',
	'MailQueueOldest' => 'Elsta skilaboð í bið (UTC):',
	'MailQueueWorkers' => 'Vinnsluferli',
	'MailQueueNoWorkers' => 'Ekkert vinnsluferli hefur enn tilkynnt um keyrslu. Dýpt biðröðarinnar ein sannar ekki að afhending gangi rétt fyrir sig.',
	'MailQueueWorker' => 'Vinnsluferli',
	'MailQueueStopped' => 'Stöðvað (UTC)',
	'MailQueueLastResult' => 'Síðasta niðurstaða',
	'MailQueueRecent' => 'Nýleg skilaboð',
	'MailQueueEmpty' => 'Biðröðin er tóm.',
	'MailQueueAttempts' => 'Tilraunir',
	'MailQueueErrorClass' => 'Villuflokkur',
	'MailQueueRetryNow' => 'Setja aftur í biðröð',
	'MailQueueRetryDone' => 'Skilaboðin voru sett aftur í biðröð. Enginn póstur var sendur frá stjórnborðinu.',
	'MailQueueDeleteDone' => 'Lýsigögn skilaboða í lokastöðu voru hreinsuð.',
	'MailQueueActionFailed' => 'Aðgerð biðraðar mistókst vegna þess að staða skilaboðanna breyttist eða aðgerðin er ekki leyfð.',
	'MailQueueEnable' => 'Setja útgángandi póst í biðröð:',
	'MailQueueEnableInfo' => 'Geymðu útgángandi póst fyrir CLI-vinnsluferlið í stað þess að senda hann við beiðni gesta. Keyrðu vinnsluferlið áður en þessi valkostur er virkjaður.',
	'TestEmailQueued' => 'Prófunarpósturinn hefur verið settur í biðröð.<br>Keyrðu vinnsluferli tölvupóstbiðraðar til að afhenda hann.',
	'MassemailQueued' => 'Hóppóstur settur í biðröð',
	'MailQueueDigestInterval' => 'Millibil samantektar á tilkynningum fyrir fylgjendur í sekúndum (0 = tafarlaus afhending):',
];
