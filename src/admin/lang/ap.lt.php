<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$ap_translation = [

	'CategoryArray'		=> [
		'basics'		=> 'Pagrindinės funkcijos',
		'preferences'	=> 'Nuostatos',
		'content'		=> 'Turinys',
		'users'			=> 'Naudotojai',
		'maintenance'	=> 'Techninė priežiūra',
		'messages'		=> 'Pranešimai',
		'extension'		=> 'Plėtinys',
		'database'		=> 'Duomenų bazė',
	],

	// Admin panel
	'AdminPanel'				=> 'Administravimo valdymo pultas',
	'RecoveryMode'				=> 'Atkūrimo režimas',
	'Authorization'				=> 'Autorizacija',
	'AuthorizationTip'			=> 'Įveskite administratoriaus slapukį (patikrinkite, ar jūsų naršyklė leidžia slapukus).',
	'NoRecoveryPassword'		=> 'Administratoriaus slapukis nenurodytas!',
	'NoRecoveryPasswordTip'		=> 'Pastaba: administratoriaus slapukio nebuvimas kelia grėsmę saugumui! Įveskite savo slapukžio žymeklį į konfigūracijos failą ir paleiskite programą dar kartą.',

	'ApDevNologinBlocked'		=> 'Prieiga užblokuota: faile admin.php įjungtas AP_DEV_NOLOGIN, bet užklausa neatėjo iš localhost (127.0.0.1, ::1 arba localhost). Šis žymeklis skirtas tik kūrimui ir turi būti išjungtas produkcijoje. Nustatykite <code>AP_DEV_NOLOGIN = 0</code> faile admin.php, kad atkurtumėte prieigą.',
	'ApDevNologinBlockedLog'	=> '!!! SAUGUMAS: %1 yra įjungtas, bet failas admin.php buvo pasiektas iš adreso, kuris nėra localhost (%2). Prieiga prie administravimo pulto užblokuota.',

	'ErrorLoadingModule'		=> 'Klaida įkeliant administravimo modulį %1: toks modulis neegzistuoja.',

	'ApHomePage'				=> 'Pradžios puslapis',
	'ApHomePageTip'				=> 'Atidarykite pradžios puslapį, neišeidami iš sistemos administravimo',
	'ApLogOut'					=> 'Atsijungti',
	'ApLogOutTip'				=> 'Išeiti iš sistemos administravimo',

	'TimeLeft'					=> 'Liko laiko:  %1 min.(-ės)',
	'TimeLeftInfinity'			=> 'Liko laiko:  %1 (kūrėjo režimas)',
	'ApVersion'					=> 'versija',

	'SiteOpen'					=> 'Atidaryti',
	'SiteOpened'				=> 'svetainė atidaryta',
	'SiteOpenedTip'				=> 'Svetainė yra atidaryta',
	'SiteClose'					=> 'Uždaryti',
	'SiteClosed'				=> 'svetainė uždaryta',
	'SiteClosedTip'				=> 'Svetainė yra uždaryta',

	'System'					=> 'Sistema',

	// Generic
	'Cancel'					=> 'Atšaukti',
	'Add'						=> 'Pridėti',
	'Edit'						=> 'Redaguoti',
	'Remove'					=> 'Pašalinti',
	'Enabled'					=> 'Įjungta',
	'Disabled'					=> 'Išjungta',
	'None'						=> 'nėra',
	'Mandatory'					=> 'Būtina',
	'Admin'						=> 'Administratorius',
	'Min'						=> 'Min.',
	'Max'						=> 'Maks.',

	'MiscellaneousSection'		=> 'Įvairūs',
	'MainSection'				=> 'Bendrosios parinktys',

	'DirNotWritable'			=> 'Į katalogą %1 negalima rašyti.',
	'FileNotWritable'			=> 'Į failą %1 negalima rašyti.',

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
		'name'		=> 'Pagrindinis',
		'title'		=> 'Pagrindinės nuostatos',
	],

	// Config Appearance module
	'config_appearance'		=> [
		'name'		=> 'Išvaizda',
		'title'		=> 'Išvaizdos nuostatos',
	],

	// Config Email module
	'config_email'		=> [
		'name'		=> 'El. paštas',
		'title'		=> 'El. pašto nuostatos',
	],

	// Config Syndication module
	'config_syndication'		=> [
		'name'		=> 'Sindikacija',
		'title'		=> 'Sindikacijos nuostatos',
	],

	// Config Filter module
	'config_filter'		=> [
		'name'		=> 'Filtras',
		'title'		=> 'Filtro nuostatos',
	],

	// Config Formatter module
	'config_formatter'		=> [
		'name'		=> 'Formatuotojas',
		'title'		=> 'Formatavimo parinktys',
	],

	// Config Notifications module
	'config_notifications'		=> [
		'name'		=> 'Pranešimai',
		'title'		=> 'Pranešimų nuostatos',
	],

	// Config Pages module
	'config_pages'		=> [
		'name'		=> 'Puslapiai',
		'title'		=> 'Puslapiai ir svetainės parametrai',
	],

	// Config Permissions module
	'config_permissions'		=> [
		'name'		=> 'Teisės',
		'title'		=> 'Teisių nuostatos',
	],

	// Config Security module
	'config_security'		=> [
		'name'		=> 'Saugumas',
		'title'		=> 'Saugumo posistemių nuostatos',
	],

	// Config System module
	'config_system'		=> [
		'name'		=> 'Sistema',
		'title'		=> 'Sistemos parinktys',
	],

	// Config Upload module
	'config_upload'		=> [
		'name'		=> 'Įkėlimas',
		'title'		=> 'Priseginių nuostatos',
	],

	// Deleted module
	'content_deleted'		=> [
		'name'		=> 'Ištrinti',
		'title'		=> 'Naujai ištrintas turinys',
	],

	// Menu module
	'content_menu'		=> [
		'name'		=> 'Meniu',
		'title'		=> 'Pridėti, redaguoti arba pašalinti numatytuosius meniu punktus',
	],

	// DB Backup module
	'db_backup'		=> [
		'name'		=> 'Atsarginė kopija',
		'title'		=> 'Duomenų atsarginių kopijų kūrimas',
	],

	// DB Repair module
	'db_repair'		=> [
		'name'		=> 'Remontas',
		'title'		=> 'Duomenų bazės remontas ir optimizavimas',
	],

	// DB Restore module
	'db_restore'		=> [
		'name'		=> 'Atkūrimas',
		'title'		=> 'Atsarginių duomenų atkūrimas',
	],

	// Dashboard module
	'main'		=> [
		'name'		=> 'Pagrindinis meniu',
		'title'		=> 'WackoWiki administravimas',
	],

	// Inconsistencies module
	'maint_inconsistencies'		=> [
		'name'		=> 'Nesuderinamumai',
		'title'		=> 'Duomenų nesuderinamumų šalinimas',
	],

	// Data Synchronization module
	'maint_resync'		=> [
		'name'		=> 'Duomenų sinchronizavimas',
		'title'		=> 'Duomenų sinchronizavimas',
	],

	// Mass email module
	'massemail'		=> [
		'name'		=> 'Masinis el. paštas',
		'title'		=> 'Masinis el. paštas',
	],

	// System message module
	'messages'		=> [
		'name'		=> 'Sistemos pranešimas',
		'title'		=> 'Sistemos pranešimai',
	],

	// System Info module
	'system_info'		=> [
		'name'		=> 'Sistemos informacija',
		'title'		=> 'Sistemos informacija',
	],

	// System log module
	'system_log'		=> [
		'name'		=> 'Sistemos žurnalas',
		'title'		=> 'Sistemos įvykių žurnalas',
	],

	// Statistics module
	'system_statistics'		=> [
		'name'		=> 'Statistika',
		'title'		=> 'Rodyti statistiką',
	],

	// Bad Behaviour module
	'tool_badbehaviour'		=> [
		'name'		=> 'Bloga elgsena',
		'title'		=> 'Bloga elgsena',
	],

	// Registration Approval module
	'user_approve'		=> [
		'name'		=> 'Patvirtinti',
		'title'		=> 'Naudotojų registracijos patvirtinimas',
	],

	// Groups module
	'user_groups'		=> [
		'name'		=> 'Grupės',
		'title'		=> 'Grupių valdymas',
	],

	// User module
	'user_users'		=> [
		'name'		=> 'Naudotojai',
		'title'		=> 'Naudotojų valdymas',
	],

	// Main module
	'MainNote'					=> 'Pastaba: rekomenduojama laikinai užblokuoti prieigą prie svetainės, nes atliekama techninė priežiūra.',

	'PurgeSessions'				=> 'Išvalyti',
	'PurgeSessionsTip'			=> 'Išvalyti visas sesijas',
	'PurgeSessionsConfirm'		=> 'Ar tikrai norite išvalyti visas sesijas? Visi naudotojai bus atjungti.',
	'PurgeSessionsExplain'		=> 'Išvalo visas sesijas. Visi naudotojai atjungiami ištuškinant lentelę auth_token.',
	'PurgeSessionsDone'			=> 'Sesijos sėkmingai išvalytos.',

	// Basic settings
	'BasicSettingsInfo'			=> '',
	'BasicSettingsUpdated'		=> 'Atnaujintos pagrindinės nuostatos',
	'LogBasicSettingsUpdated'	=> 'Atnaujintos pagrindinės nuostatos',

	'SiteName'					=> 'Svetainės pavadinimas:',
	'SiteNameInfo'				=> 'Šios svetainės pavadinimas. Rodomas naršyklės pavadinime, temos antraštėje, el. pašto pranešimuose ir pan.',
	'SiteDesc'					=> 'Svetainės aprašymas:',
	'SiteDescInfo'				=> 'Papildoma svetainės pavadinimo informacija, kuri rodoma puslapių antraštėje. Keliais žodžiais paaiškina, ką ši svetainė yra.',
	'AdminName'					=> 'Svetainės administratorius:',
	'AdminNameInfo'				=> 'Naudotojo, atsakingo už visos svetainės priežiūrą, vardas. Šis vardas nenaudojamas prieigos teisėms nustatyti, tačiau pageidautina, kad jis atitiktų svarbiausio svetainės administratoriaus vardą.',

	'LanguageSection'			=> 'Kalba',
	'DefaultLanguage'			=> 'Numatytoji kalba:',
	'DefaultLanguageInfo'		=> 'Nustato pranešimų, rodomų neregistruotiems svečiams, kalbą bei vietos (locale) nuostatas.',
	'MultiLanguage'				=> 'Daugiakalbėskumas:',
	'MultiLanguageInfo'			=> 'Įjungia galimybę pasirinkti kalbą kiekviename puslapyje atskirai.',
	'AllowedLanguages'			=> 'Leidžiamos kalbos:',
	'AllowedLanguagesInfo'		=> 'Rekomenduojama pasirinkti tik tas kalbas, kurias norite naudoti, priešingu atveju bus pasirinktos visos kalbos.',

	'CommentSection'			=> 'Komentarai',
	'AllowComments'				=> 'Leisti komentarus:',
	'AllowCommentsInfo'			=> 'Leidžia komentarus tik svečiams arba registruotiems naudotojams, arba išjungia juos visoje svetainėje.',
	'SortingComments'			=> 'Komentarų rikiavimas:',
	'SortingCommentsInfo'		=> 'Keičia puslapio komentarų pateikimo tvarką: viršuje gali būti arba naujausias, arba seniausias komentaras.',
	'CommentsOffset'			=> 'Komentarų puslapis:',
	'CommentsOffsetInfo'		=> 'Komentarų puslapis, rodomas pagal nutylėjimą',

	'ToolbarSection'			=> 'Įrankių juosta',
	'CommentsPanel'				=> 'Komentarų skydelis:',
	'CommentsPanelInfo'			=> 'Komentarų rodymas puslapio apačioje pagal nutylėjimą.',
	'FilePanel'					=> 'Failų skydelis:',
	'FilePanelInfo'				=> 'Priseginių rodymas puslapio apačioje pagal nutylėjimą.',
	'TagsPanel'					=> 'Žymių skydelis:',
	'TagsPanelInfo'				=> 'Žymių skydelio rodymas puslapio apačioje pagal nutylėjimą.',

	'NavigationSection'			=> 'Naršymas',
	'ShowPermalink'				=> 'Rodyti nuolatinę nuorodą:',
	'ShowPermalinkInfo'			=> 'Puslapio dabartinės versijos nuolatinės nuorodos rodymas pagal nutylėjimą.',
	'TocPanel'					=> 'Turinio tabletės skydelis:',
	'TocPanelInfo'				=> 'Puslapio turinio tabletės skydelio rodymas pagal nutylėjimą (gali reikėti šablonų paramos).',
	'SectionsPanel'				=> 'Skiltelių skydelis:',
	'SectionsPanelInfo'			=> 'Pagal nutylėjimą rodo gretimos puslapių skydelį (reikia šablonų paramos).',
	'DisplayingSections'		=> 'Rodomos skiltys:',
	'DisplayingSectionsInfo'	=> 'Kai ankstesnės parinktys įjungtos, ar rodyti tik puslapio subpuslapius (<em>apačioje</em>), tik kaimyninius puslapius (<em>viršuje</em>), abu, ar kitus (<em>medis</em>).',
	'MenuItems'					=> 'Meniu punktai:',
	'MenuItemsInfo'				=> 'Numatytasis rodomų meniu punktų skaičius (gali reikėti šablonų paramos).',

	'HandlerSection'			=> 'Apdorotojai',
	'HideRevisions'				=> 'Slėpti versijas:',
	'HideRevisionsInfo'			=> 'Puslapio versijų rodymas pagal nutylėjimą.',
	'AttachmentHandler'			=> 'Įjungti priseginių apdorotoją:',
	'AttachmentHandlerInfo'		=> 'Leidžia rodyti priseginių apdorotoją.',
	'SourceHandler'				=> 'Įjungti šaltinio apdorotoją:',
	'SourceHandlerInfo'			=> 'Leidžia rodyti šaltinio apdorotoją.',
	'ExportHandler'				=> 'Įjungti XML eksporto apdorotoją:',
	'ExportHandlerInfo'			=> 'Leidžia rodyti XML eksporto apdorotoją.',

	'DiffModeSection'			=> 'Skirtumų režimai',
	'DefaultDiffModeSetting'	=> 'Numatytasis skirtumų režimas:',
	'DefaultDiffModeSettingInfo'=> 'Iš anksto pasirinktas skirtumų režimas.',
	'AllowedDiffMode'			=> 'Leidžiami skirtumų režimai:',
	'AllowedDiffModeInfo'		=> 'Rekomenduojama pasirinkti tik tuos skirtumų režimus, kuriuos norite naudoti, priešingu atveju bus pasirinkti visi.',
	'NotifyDiffMode'			=> 'Skirtumų režimas pranešimuose:',
	'NotifyDiffModeInfo'		=> 'Skirtumų režimas, naudojamas pranešimuose el. pašto tekste.',

	'EditingSection'			=> 'Redagavimas',
	'EditSummary'				=> 'Redagavimo suvestinė:',
	'EditSummaryInfo'			=> 'Rodo pakeitimų suvestinę redagavimo režimu.',
	'MinorEdit'					=> 'Nedidelis pakeitimas:',
	'MinorEditInfo'				=> 'Įjungia nedidelių pakeitimų parinktį redagavimo režimu.',
	'SectionEdit'				=> 'Skilties redagavimas:',
	'SectionEditInfo'			=> 'Įjungia tik puslapio skilties redagavimą.',
	'ReviewSettings'			=> 'Peržiūra:',
	'ReviewSettingsInfo'		=> 'Įjungia peržiūros parinktį redagavimo režimu.',
	'PublishAnonymously'		=> 'Leisti publikuoti anonimiškai:',
	'PublishAnonymouslyInfo'	=> 'Leidžia naudotojams publikuoti anonimiškai (paslepti vardą).',

	'DefaultRenameRedirect'		=> 'Pervadinant sukurti nukreipimą:',
	'DefaultRenameRedirectInfo'	=> 'Pagal nutylėjimą siūlo nustatyti nukreipimą į seną pervardinto puslapio adresą.',
	'StoreDeletedPages'			=> 'Išlaikyti ištrintus puslapius:',
	'StoreDeletedPagesInfo'		=> 'Kai ištrinate puslapį, komentarą arba failą, jis laikomas specialiame skiltyje, kur tam tikrą laiką bus galima peržiūrėti ir atkurti (kaip aprašyta žemiau).',
	'KeepDeletedTime'			=> 'Ištrintų puslapių saugojimo laikas:',
	'KeepDeletedTimeInfo'		=> 'Laikotarpis dienomis. Praktinė prasmė tik su ankstesne parinktimi. Nulį nustatykite, kad objektai niekada nebūtų ištrinami (šiuo atveju administratorius gali rankiniu būdu išvalyti "krepšelį").',
	'PagesPurgeTime'			=> 'Puslapio versijų saugojimo laikas:',
	'PagesPurgeTimeInfo'		=> 'Automatiškai ištrina senesnes versijas per nurodytų dienų skaičių. Jei įvesite nulį, senesnės versijos nebus pašalintos.',
	'EnableReferrers'			=> 'Įjungti nukreimines:',
	'EnableReferrersInfo'		=> 'Leidžia kurti ir rodyti išorines nukreimines.',
	'ReferrersPurgeTime'		=> 'Nukreiminių saugojimo laikas:',
	'ReferrersPurgeTimeInfo'	=> 'Išorinių nukreiminčių puslapių istorija saugoma ne ilgiau nei nurodytų dienų skaičių. Nulį nustatykite, kad nukreiminės niekada nebūtų ištrinamos (tačiau aktyviai lankomai svetainei tai gali sukelti duomenų bazės perpildymą).',
	'EnableCounters'			=> 'Apsilankymų skaitikliai:',
	'EnableCountersInfo'		=> 'Leidžia naudoti kiekvieno puslapio apsilankymų skaitiklius ir rodyti paprastą statistiką. Puslapio savininko apsilankymai neįskaičiuojami.',

	// Syndication settings
	'SyndicationSettingsInfo'		=> 'Valdykite savo svetainės numatytąsias žiniatinklio sindikacijos nuostatas.',
	'SyndicationSettingsUpdated'	=> 'Atnaujintos sindikacijos nuostatos.',

	'FeedsSection'				=> 'Sraštai',
	'EnableFeeds'				=> 'Įjungti sraštus:',
	'EnableFeedsInfo'			=> 'Įjungia arba išjungia RSS sraštus visai wiki.',
	'XmlChangeLink'				=> 'Pakeitimų srašto nuorodos režimas:',
	'XmlChangeLinkInfo'			=> 'Nustato, kur nukreipia XML pakeitimų srašto įrašų nuorodos.',
	'XmlChangeLinkMode'			=> [
		'1'		=> 'skirtumų rodinys',
		'2'		=> 'patikslintas puslapis',
		'3'		=> 'versijų sąrašas',
		'4'		=> 'dabartinis puslapis',
	],

	'XmlSitemap'				=> 'XML svetainės schema:',
	'XmlSitemapInfo'			=> 'Sukuria XML failą, pavadintą %1, kataloge xml. Sitemapą galite pridėti šiuo būdu į robots.txt failą savo šakniniame kataloge:',
	'XmlSitemapGz'				=> 'XML svetainės schemos suspaudimas:',
	'XmlSitemapGzInfo'			=> 'Jei norite, galite suspausti svetainės schemos tekstinį failą naudodami gzip, kad sumažintumėte pralaidumo poreikį.',
	'XmlSitemapTime'			=> 'XML svetainės schemos generavimo laikas:',
	'XmlSitemapTimeInfo'		=> 'Svetainės schema generuojama tik kartą per nurodytų dienų skaičių. Nustatykite nulį, kad ji būtų generuojama kiekvieną kartą, kai puslapis pasikeičia.',

	'SearchSection'				=> 'Paieška',
	'OpenSearch'				=> 'OpenSearch:',
	'OpenSearchInfo'			=> 'Sukuria OpenSearch aprašo failą XML kataloge ir įjungia paieškos prieduko automatinį atradimą HTML antraštėje.',
	'SearchEngineVisibility'	=> 'Blokuoti paieškos varikliukus (paieškos varikliukų matomumas):',
	'SearchEngineVisibilityInfo'=> 'Blokuoja paieškos varikliukus, bet leidžia įprastus lankytojus. Perrašo puslapio nuostatas. <br>Atbaigo paieškos varikliukus indeksuoti šią svetainę. Ar šį prašymą pildys, priklauso nuo paieškos varikliukų.',



	// Appearance settings
	'AppearanceSettingsInfo'	=> 'Valdykite savo svetainės numatytąsias rodymo nuostatas.',
	'AppearanceSettingsUpdated'	=> 'Atnaujintos išvaizdos nuostatos.',

	'LogoOff'					=> 'Išjungta',
	'LogoOnly'					=> 'logotipas',
	'LogoAndTitle'				=> 'logotipas ir pavadinimas',

	'LogoSection'				=> 'Logotipas',
	'SiteLogo'					=> 'Svetainės logotipas:',
	'SiteLogoInfo'				=> 'Jūsų logotipas paprastai rodomas programos viršutiniame kairiajame kampe. Didžiausias dydis – 2 MiB. Optimalūs matmenys – 255 pikselių pločio ir 55 pikselių aukščio.',
	'LogoDimensions'			=> 'Logotipo matmenys:',
	'LogoDimensionsInfo'		=> 'Rodomo logotipo plotis ir aukštis.',
	'LogoDisplayMode'			=> 'Logotipo rodymo režimas:',
	'LogoDisplayModeInfo'		=> 'Nustato logotipo išvaizdą. Pagal nutylėjimą yra išjungta.',

	'FaviconSection'			=> 'Favicon',
	'SiteFavicon'				=> 'Svetainės favicon:',
	'SiteFaviconInfo'			=> 'Jūsų trumpinys arba favicon rodomas daugumos naršyklių adreso juostoje, kortelėse ir adresynuose. Tai pakeis jūsų temos favicon.',
	'SiteFaviconTooBig'			=> 'Favicon yra didesnis nei 64 × 64 px.',
	'ThemeColor'				=> 'Adreso juostos spalva pagal temą:',
	'ThemeColorInfo'			=> 'Naršyklė nustatys kiekvieno puslapio adreso juostos spalvą pagal pateiktą CSS spalvą.',
	'ColorScheme'				=> 'Spalvų schema:',
	'ColorSchemeInfo'			=> 'Wiki spalvų schema. Svečiai ir nauji naudotojai mato šią schemą; registruoti naudotojai gali ją pakeisti savo nuostatose.',
	'ColorSchemeAuto'			=> 'Automatinė (sistemos)',
	'ColorSchemeLight'			=> 'Šviesi',
	'ColorSchemeDark'			=> 'Tamsi',

	'LayoutSection'				=> 'Išdėstymas',
	'Theme'						=> 'Tema:',
	'ThemeInfo'					=> 'Šablono dizainas, kurį svetainė naudoja pagal nutylėjimą.',
	'ResetUserTheme'			=> 'Atkurti visų naudotojų temas:',
	'ResetUserThemeInfo'		=> 'Atkuria visų naudotojų temas. Įspėjimas: šis veiksmas grąžins visas naudotojų pasirinktas temas į bendrąją numatytąją temą.',
	'SetBackUserTheme'			=> 'Grąžina visas naudotojų temas į temą %1.',
	'ThemesAllowed'				=> 'Leidžiamos temos:',
	'ThemesAllowedInfo'			=> 'Pasirinkite leidžiamas temas, kurias naudotojas gali pasirinkti; priešingu atveju leidžiamos visos galimos temos.',
	'ThemesPerPage'				=> 'Temos pagal puslapius:',
	'ThemesPerPageInfo'			=> 'Leidžia naudoti temas kiekviename puslapyje, kurias puslapio savininkas gali pasirinkti per puslapio ypatybes.',


	'StickyRails'				=> 'Fiksuoti šoniniai skydeliai:',
	'StickyRailsInfo'			=> 'Svetainės numatytoji reikšmė kairiajam puslapių medžiui ir dešiniajam turinio tabletės skydeliui. Prisijungę naudotojai gali tai pakeisti skiltyje Naudotojo nuostatos → Naršymas.',

	'StickyRailMode'			=> 'Skydelių išdėstymo režimas:',
	'StickyRailModeInfo'		=> 'Kaip skydeliai išdėstomi pagrindinio turinio stulpelio atžvilgiu.',
	'StickyRailModeAuto'		=> 'Automatinis',
	'StickyRailModeOutside'		=> 'Išorėje',
	'StickyRailModeInside'		=> 'Viduje',

	'StickyRailWidth'			=> 'Skydelio plotis:',
	'StickyRailWidthInfo'		=> 'Kiekvieno šoninio skydelio plotis pikseliais (visai svetainei; naudotojas negali jo pakeisti).',

	'StickyToc'					=> 'Turinio tabletė:',
	'StickyTocInfo'				=> 'Numatytoji fiksuota turinio tabletė dešinėje.',
	'StickyTocEnable'			=> 'Įjungti pagal nutylėjimą',
	'StickyTocComments'			=> 'Įtraukti komentarų antraštes',
	'StickyTocNeighbours'		=> 'Matomi kaimyniniai puslapiai:',
	'StickyTocNeighboursTip'	=> '(0 = rodyti visus)',
	'StickyTocMin'				=> 'Mažiausia antraščių skaičius, kad būtų rodoma:',

	'StickyTree'				=> 'Puslapių medis:',
	'StickyTreeInfo'			=> 'Numatytasis fiksuotas kaimyninių puslapių medis kairėje.',
	'StickyTreeEnable'			=> 'Įjungti pagal nutylėjimą',
	'StickyTreeParent'			=> 'Rodyti tėvinį puslapį',
	'StickyTreeSiblings'		=> 'Rodyti brolių puslapius',
	'StickyTreeChildren'		=> 'Rodyti vaikų puslapius',
	'StickyTreeAncestors'		=> 'Rodyti protėvių kelią',
	'StickyTreeDepth'			=> 'Vaikų gylis:',

	// System settings
	'SystemSettingsInfo'		=> 'Parametrų grupė, skirta svetainės nustatymams tikslinti. Nekeiskite jų, jei nežinote, ką jie daro.',
	'SystemSettingsUpdated'		=> 'Atnaujintos sistemos nuostatos',

	'DebugModeSection'			=> 'Derinimo režimas',
	'DebugMode'					=> 'Derinimo režimas:',
	'DebugModeInfo'				=> 'Programos veikimo laiko telemetrijos duomenų išrinkimas ir rodymas. Dėmesio: išsamesnis režimas kelia didesnius reikalavimus skirtai atmintei, ypač išteklių reikšmingoms operacijoms, pvz., duomenų bazės atsarginei kopijai ir atkūrimui.',
	'DebugModes'	=> [
		'0'		=> 'derinimas išjungtas',
		'1'		=> 'tik bendras vykdymo laikas',
		'2'		=> 'visas laikas',
		'3'		=> 'visos detalės (DBMS ir kt.)',
	],
	'DebugSqlThreshold'			=> 'RDBMS veiklos slenkstis:',
	'DebugSqlThresholdInfo'		=> 'Išsamesniu derinimo režimu pranešama tik apie užklausas, kurios atliekamos ilgiau nei nurodytas sekundžių skaičius.',
	'DebugAdminOnly'			=> 'Uždaryta diagnostika:',
	'DebugAdminOnlyInfo'		=> 'Rodo programos (ir DBMS) derinimo duomenis tik administratoriui.',

	'CachingSection'			=> 'Podėlio parinktys',
	'Cache'						=> 'Podėlyti nupaintotus puslapius:',
	'CacheInfo'					=> 'Išsaugo nupaintotus puslapius vietiniame podėlyje, kad paspartintų kitą paleidimą. Galioja tik neregistruotiems lankytojams.',
	'CacheTtl'					=> 'Podėlytų puslapių gyvavimo laikas:',
	'CacheTtlInfo'				=> 'Podėlyja puslapius ne ilgiau nei nurodytas sekundžių skaičius.',
	'CacheSql'					=> 'Podėlyti DBMS užklausas:',
	'CacheSqlInfo'				=> 'Laikydamas vietinį podėlį tam tikrų su resursais susijusių SQL užklausų rezultatų.',
	'CacheSqlTtl'				=> 'Podėlytų SQL užklausų gyvavimo laikas:',
	'CacheSqlTtlInfo'			=> 'Podėlyja SQL užklausų rezultatus ne ilgiau nei nurodytas sekundžių skaičius. Vertės, didesnės nei 1200, nerekomenduojamos.',

	'LogSection'				=> 'Žurnalo nuostatos',
	'LogLevelUsage'				=> 'Naudoti žurnalą:',
	'LogLevelUsageInfo'			=> 'Mažiausias įrašomų įvykių prioritetas žurnale.',
	'LogThresholds'	=> [
		'0'		=> 'nevesti žurnalo',
		'1'		=> 'tik kritinis lygis',
		'2'		=> 'nuo aukščiausio lygio',
		'3'		=> 'nuo aukšto',
		'4'		=> 'vidutinis',
		'5'		=> 'nuo žemo',
		'6'		=> 'mažiausias lygis',
		'7'		=> 'įrašyti visus',
	],
	'LogDefaultShow'			=> 'Žurnalo rodymo režimas:',
	'LogDefaultShowInfo'		=> 'Mažiausias įvykių prioritetas, rodomas žurnale pagal nutylėjimą.',
	'LogModes'	=> [
		'1'		=> 'tik kritinis lygis',
		'2'		=> 'nuo aukščiausio lygio',
		'3'		=> 'nuo aukšto lygio',
		'4'		=> 'vidutinis',
		'5'		=> 'nuo žemo',
		'6'		=> 'nuo mažiausio lygio',
		'7'		=> 'rodyti visus',
	],
	'LogPurgeTime'				=> 'Žurnalo saugojimo laikas:',
	'LogPurgeTimeInfo'			=> 'Po nurodyto dienų skaičiaus pašalinamas įvykių žurnalas.',

	'PrivacySection'			=> 'Privatumas',
	'AnonymizeIp'				=> 'Anonimizuoti naudotojų IP adresus:',
	'AnonymizeIpInfo'			=> 'Anonimizuoja IP adresus, kur tai taikoma (t. y. puslapiams, versijoms arba nukreiminėms).',

	'ReverseProxySection'		=> 'Atgalinis tarpinis serveris',
	'ReverseProxy'				=> 'Naudoti atgalinį tarpinį serverį:',
	'ReverseProxyInfo'			=> 'Įjunkite šią nuostatą, kad būtų galima nustatyti nuotolinio kliento tinkamą IP adresą, patikrinus informaciją, saugomą antraštėse X-Forwarded-For.  Antraštės X-Forwarded-For yra standartinis mechanizmas kliento sistemoms, prisijungiančioms per atgalinį tarpinį serverį, pvz., Squid arba Pound, nustatyti. Atgaliniai tarpiniai serveriai dažnai naudojami apkrovažtysių svetainių veiklos spartai pagerinti ir gali suteikti kitų privalumų: svetainės podėliavimą, saugumą arba šifravimą. Jei šis WackoWiki diegimas veikia už atgalinio tarpinio serverio, šią nuostatą reikia įjungti, kad teisingas IP adresas būtų užfiksuotas WackoWiki sesijų valdymo, žurnalų, statistikos ir prieigos valdymo sistemose; jei nesate tikras dėl šios nuostatos, neturite atgalinio tarpinio serverio arba WackoWiki veikia bendro hostingo aplinkoje, ši nuostata turi likti išjungta.',
	'ReverseProxyHeader'		=> 'Atgalinio tarpinio serverio antraštė:',
	'ReverseProxyHeaderInfo'	=> "Nustatykite šią reikšmę, jei jūsų tarpinis serveris siunčia kliento IP adresą antraštėje\n									 kitoje nei X-Forwarded-For. Antraštė \"X-Forwarded-For\" yra kableliais atskirtas IP\n									 adresų sąrašas; naudojamas tik paskutinis (kairiausias) adresas.",
	'ReverseProxyAddresses'		=> 'reverse_proxy priima IP adresų masyvą:',
	'ReverseProxyAddressesInfo'	=> "Kiekvienas šio masyvo elementas yra bet kurio jūsų atgalinio\n									 tarpinio serverio IP adresas. Naudojant šį masyvą, WackoWiki pasitikės informacija, saugoma\n									 X-Forwarded-For antraštėse, tik jei nuotolinio IP adresas yra vienas iš\n									 šių, t. y. užklausa pasiekia žiniatinklio serverį iš vieno jūsų\n									 atgalinių tarpinių serverių. Priešingu atveju klientas galėtų tiesiogiai prisijungti\n									 prie jūsų žiniatinklio serverio, apsimetęs X-Forwarded-For antraštėmis.",

	'SessionSection'				=> 'Sesijų tvarkymas',
	'SessionStorage'				=> 'Sesijų saugojimas:',
	'SessionStorageInfo'			=> 'Ši parinktis nustato, kur saugomi sesijų duomenys. Pagal nutylėjimą pasirenkama saugojimas failuose arba duomenų bazėje.',
	'SessionModes'	=> [
		'1'		=> 'Failuose',
		'2'		=> 'Duomenų bazėje',
	],
	'SessionNotice'					=> 'Sesijos nutraukimo pranešimas:',
	'SessionNoticeInfo'				=> 'Nurodo sesijos nutraukimo priežastį.',
	'LoginNotice'					=> 'Prisijungimo pranešimas:',
	'LoginNoticeInfo'				=> 'Rodo prisijungimo pranešimą.',

	'RewriteMode'					=> 'Naudoti <code>mod_rewrite</code>:',
	'RewriteModeInfo'				=> "Jei jūsų žiniatinklio serveris palaiko šią funkciją, įjunkite ją, kad puslapių URL būtų \"gražesni\".<br>\n										<span class=\"cite\">Reikšmė gali būti  perrašoma klasės Settings veikimo metu, neatsižvelgiant į tai, ar ji išjungta, jei HTTP_MOD_REWRITE yra įjungtas.",

	// Permissions settings
	'PermissionsSettingsInfo'		=> 'Parametrai, atsakingi už prieigos kontrolę ir teises.',
	'PermissionsSettingsUpdated'	=> 'Atnaujintos teisių nuostatos',

	'PermissionsSection'		=> 'Teisės ir privilegijos',
	'ReadRights'				=> 'Numatytosios skaitymo teisės:',
	'ReadRightsInfo'			=> 'Pagal nutylėjimą priskiriama sukurtiems šakničiams puslapiams, taip pat puslapiams, kuriems tėvų ACL apibrėžti negalima.',
	'WriteRights'				=> 'Numatytosios rašymo teisės:',
	'WriteRightsInfo'			=> 'Pagal nutylėjimą priskiriama sukurtiems šakničiams puslapiams, taip pat puslapiams, kuriems tėvų ACL apibrėžti negalima.',
	'CommentRights'				=> 'Numatytosios komentaravimo teisės:',
	'CommentRightsInfo'			=> 'Pagal nutylėjimą priskiriama sukurtiems šakničiams puslapiams, taip pat puslapiams, kuriems tėvų ACL apibrėžti negalima.',
	'CreateRights'				=> 'Numatytosios subpuslapio kūrimo teisės:',
	'CreateRightsInfo'			=> 'Pagal nutylėjimą priskiriama sukurtiems subpuslapiams.',
	'UploadRights'				=> 'Numatytosios įkėlimo teisės:',
	'UploadRightsInfo'			=> 'Numatytosios įkėlimo teisės.',
	'RenameRights'				=> 'Visuotinė pervardinimo teisė:',
	'RenameRightsInfo'			=> 'Teisių, suteikiančių laisvai pervardinti (perkelti) puslapius, sąrašas.',

	'LockAcl'					=> 'Užrakinti visus ACL skaitymui:',
	'LockAclInfo'				=> '<span class="cite">Perrašo visų puslapių ACL nuostatas į tik skaitymo režimą.</span><br>Tai gali būti naudinga, kai projektas baigtas, kai dėl saugumo priežasčių norite kurį laiką uždaryti redagavimą arba kaip atsaką į programos pažeidžiamumą.',
	'HideLocked'				=> 'Slėpti nepasiekiamus puslapius:',
	'HideLockedInfo'			=> 'Jei naudotojas neturi teisės skaityti puslapio, jis paslepiamas įvairiuose puslapių sąrašuose (tačiau tekste įdėta nuoroda lieka matoma).',
	'RemoveOnlyAdmins'			=> 'Puslapius gali trinti tik administratoriai:',
	'RemoveOnlyAdminsInfo'		=> 'Visiems, išskyrus administratorius, neleidžiama trinti puslapių. Pirmoji riba taikoma įprastų puslapių savininkams.',
	'OwnersRemoveComments'		=> 'Puslapių savininkai gali trinti komentarus:',
	'OwnersRemoveCommentsInfo'	=> 'Leidžia puslapių savininkams moderuoti savo puslapių komentarus.',
	'OwnersEditCategories'		=> 'Savininkai gali redaguoti puslapių kategorijas:',
	'OwnersEditCategoriesInfo'	=> 'Leidžia savininkams keisti jūsų svetainės puslapių kategorijų sąrašą (pridėti žodžių, juos ištrinti), priskiriant juos puslapiui.',
	'TermHumanModeration'		=> 'Žmogaus moderavimo galiojimo pabaiga:',
	'TermHumanModerationInfo'	=> 'Moderatoriai gali redaguoti tik tuos komentarus, kurie sukurti ne seniau nei prieš šį dienų skaičių (šis apribojimas netaikomas paskutiniam temos komentarui).',

	'UserCanDeleteAccount'		=> 'Leisti naudotojams ištrinti savo paskyras',

	// Security settings
	'SecuritySettingsInfo'		=> 'Parametrai, atsakingi už visos platformos saugumą, saugumo apribojimus ir papildomas saugumo posistemes.',
	'SecuritySettingsUpdated'	=> 'Atnaujintos saugumo nuostatos',

	'AllowRegistration'			=> 'Registruotis internete:',
	'AllowRegistrationInfo'		=> 'Leidžia naudotojų registraciją. Išjungus šią parinktį laisva registracija bus neleidžiama, tačiau svetainės administratorius vis tiek galės registruoti naudotojus.',
	'ApproveNewUser'			=> 'Patvirtinti naujus naudotojus:',
	'ApproveNewUserInfo'		=> 'Leidžia administratoriams patvirtinti naudotojus po jų registracijos. Į svetainę galės prisijungti tik patvirtinti naudotojai.',
	'PersistentCookies'			=> 'Nuolatiniai slapukai:',
	'PersistentCookiesInfo'		=> 'Leidžia nuolatinius slapukus.',
	'DisableWikiName'			=> 'Išjungti WikiName:',
	'DisableWikiNameInfo'		=> 'Išjungia privalomą WikiName naudojimą naudotojams. Leidžia naudotojams registruotis su tradiciniu slapyvardžiu vietoj privalomų CamelCase formato vardų (t. y. VardasPavardė).',
	'UsernameLength'			=> 'Naudotojo vardo ilgis:',
	'UsernameLengthInfo'		=> 'Mažiausias ir didžiausias simbolių skaičius naudotojų varduose.',

	'EmailSection'				=> 'El. paštas',
	'AllowEmailReuse'			=> 'Leisti pakartotinai naudoti el. pašto adresą:',
	'AllowEmailReuseInfo'		=> 'Skirtingi naudotojai gali registruotis su tuo pačiu el. pašto adresu.',
	'EmailConfirmation'			=> 'Reikalauti el. pašto patvirtinimo:',
	'EmailConfirmationInfo'		=> 'Reikalauja, kad naudotojas patikrintų savo el. pašto adresą prieš prisijungdamas.',
	'AllowedEmailDomains'		=> 'Leidžiami el. pašto domenai:',
	'AllowedEmailDomainsInfo'	=> 'El. pašto domenai, atskirti kableliais, pvz. <code>example.com, local.lan</code> ir pan. Jei nenurodyta, leidžiami visi el. pašto domenai.',
	'ForbiddenEmailDomains'		=> 'Draudžiami el. pašto domenai:',
	'ForbiddenEmailDomainsInfo'	=> 'Draudžiami el. pašto domenai, atskirti kableliais, pvz. <code>example.com, local.lan</code> ir pan. Galioja tik tuo atveju, kai leidžiamų el. pašto domenų sąrašas tuščias.',

	'CaptchaSection'			=> 'CAPTCHA',
	'EnableCaptcha'				=> 'Įjungti captcha:',
	'EnableCaptchaInfo'			=> 'Jei įjungta, captcha bus rodoma šiais atvejais arba kai pasiekiama saugumo riba.',
	'CaptchaComment'			=> 'Naujas komentaras:',
	'CaptchaCommentInfo'		=> 'Kaip apsauga nuo nepageidaujamų laiškų, neregistruoti naudotojai turi užpildyti captcha, kol komentaras bus paskelbtas.',
	'CaptchaPage'				=> 'Naujas puslapis:',
	'CaptchaPageInfo'			=> 'Kaip apsauga nuo nepageidaujamų laiškų, neregistruoti naudotojai turi užpildyti captcha, kol sukurs naują puslapį.',
	'CaptchaEdit'				=> 'Puslapio redagavimas:',
	'CaptchaEditInfo'			=> 'Kaip apsauga nuo nepageidaujamų laiškų, neregistruoti naudotojai turi užpildyti captcha, kol redaguos puslapius.',
	'CaptchaRegistration'		=> 'Registracija:',
	'CaptchaRegistrationInfo'	=> 'Kaip apsauga nuo nepageidaujamų laiškų, neregistruoti naudotojai turi užpildyti captcha, kol registruosis.',

	'TlsSection'				=> 'TLS nuostatos',
	'TlsConnection'				=> 'TLS ryšys:',
	'TlsConnectionInfo'			=> 'Naudoti saugomą TLS ryšį. <span class="cite">Serveriuje įjunkite reikalingą jau įdiegtą TLS sertifikatą, priešingu atveju prarasite prieigą prie administravimo pulto!</span><br>Taip pat nustato, ar nustatomas slapukų saugos žymeklis (Cookie Secure Flag): žymeklis <code>secure</code> nurodo, ar slapukai turi būti siunčiami tik per saugius ryšius.',
	'TlsImplicit'				=> 'Privalomas TLS:',
	'TlsImplicitInfo'			=> 'Priverstinai prijungia klientą iš HTTP prie HTTPS. Kai ši parinktis išjungta, klientas gali naršyti svetainę per neuždarytą HTTP kanalą.',

	'HttpSecurityHeaders'		=> 'HTTP saugumo antraštės',
	'EnableSecurityHeaders'		=> 'Įjungti saugumo antraštes:',
	'EnableSecurityHeadersinfo'	=> 'Nustatyti saugumo antraštes (kadru apribojimas, apsauga nuo clickjacking / XSS / CSRF). <br>CSP tam tikromis aplinkybėmis (pvz., vystymo metu) arba naudojant priedukus, kurie remiasi išorėje esančiais ištekliais, pvz., paveikslėliais arba scenarijais, gali sukelti problemų. <br>Turinio saugumo politikos (Content Security Policy) išjungimas yra saugumo rizika!',
	'Csp'						=> 'Turinio saugumo politika (CSP):',
	'CspInfo'					=> 'CSP konfigūravimas apima nusprendimą, kokias politikas norite taikyti, ir jų nustatymą bei Content-Security-Policy antraštės naudojimą savo politikai nustatyti.',
	'PolicyModes'	=> [
		'0'		=> 'išjungta',
		'1'		=> 'griežta',
		'2'		=> 'pritaikyta',
	],
	'PermissionsPolicy'			=> 'Teisių politika:',
	'PermissionsPolicyInfo'		=> 'HTTP Permissions-Policy antraštė suteikia mechanizmą aiškiai įjungti arba išjungti įvairias galingas naršyklės funkcijas.',
	'ReferrerPolicy'			=> 'Nukreiminės politika:',
	'ReferrerPolicyInfo'		=> 'HTTP Referrer-Policy antraštė valdo, kokia nukreiminės informacija, siunčiama antraštėje Referer, turi būti įtraukiama į atsakymus.',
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

	'UserPasswordSection'		=> 'Naudotojų slapukžių išsaugojimas',
	'PwdMinChars'				=> 'Mažiausias slapukžio ilgis:',
	'PwdMinCharsInfo'			=> 'Ilgesni slapukžiai nei trumpesni yra neišvengiamai saugesni (pvz., 12–16 simboliai).<br>Rekomenduojama naudoti slapukžio frazes vietoj slapukžių.',
	'AdminPwdMinChars'			=> 'Mažiausias administratoriaus slapukžio ilgis:',
	'AdminPwdMinCharsInfo'		=> 'Ilgesni slapukžiai nei trumpesni yra neišvengiamai saugesni (pvz., 15–20 simboliai).<br>Rekomenduojama naudoti slapukžio frazes vietoj slapukžių.',
	'PwdCharComplexity'			=> 'Reikalingas slapukžio sudėtingumas:',
	'PwdCharClasses'	=> [
		'0'		=> 'netikrinama',
		'1'		=> 'bet kokios raidės + skaičiai',
		'2'		=> 'didžiosios ir mažosios raidės + skaičiai',
		'3'		=> 'didžiosios ir mažosios raidės + skaičiai + specialieji simboliai',
	],
	'PwdUnlikeLogin'			=> 'Papildomas sudėtingumas:',
	'PwdUnlikes'	=> [
		'0'		=> 'netikrinama',
		'1'		=> 'slapukžis nėra toks pat kaip prisijungimo vardas',
		'2'		=> 'slapukžis neturi naudotojo vardo',
	],

	'LoginSection'				=> 'Prisijungimas',
	'MaxLoginAttempts'			=> 'Didžiausias prisijungimo bandymų skaičius vienam naudotojo vardui:',
	'MaxLoginAttemptsInfo'		=> 'Prisijungimo bandymų skaičius, leidžiamas vienai paskyrai, kol įsijungia apsauga nuo robotų. Įveskite 0, kad apsauga nuo robotų nebūtų įtraukta atskiroms naudotojų paskyroms.',
	'IpLoginLimitMax'			=> 'Didžiausias prisijungimo bandymų skaičius vienam IP adresui:',
	'IpLoginLimitMaxInfo'		=> 'Prisijungimo bandymų riba, leidžiama iš vieno IP adreso, kol įsijungia apsauga nuo robotų. Įveskite 0, kad apsauga nuo robotų nebūtų įtraukta pagal IP adresus.',

	'FormsSection'				=> 'Formos',
	'FormTokenTime'				=> 'Didžiausias formų pateikimo laikas:',
	'FormTokenTimeInfo'			=> 'Laikas, per kurį naudotojas turi pateikti formą (sekundėmis).<br> Atkreipkite, kad forma gali tapti negalima, jei baigiasi sesija, neatsižvelgiant į šią nuostatą.',

	'SessionLength'				=> 'Sesijos slapuko galiojimo pabaiga:',
	'SessionLengthInfo'			=> 'Naudotojo sesijos slapuko gyvavimo laikas pagal nutylėjimą (dienomis).',
	'CommentDelay'				=> 'Apsauga nuo kommentarų užplūdymo:',
	'CommentDelayInfo'			=> 'Mažiausias vėlinimas tarp naujų naudotojų komentarų paskelbimo (sekundėmis).',
	'IntercomDelay'				=> 'Apsauga nuo asmeninių pranešimų užplūdymo:',
	'IntercomDelayInfo'			=> 'Mažiausias vėlinimas tarp privačių pranešimų siuntimo (sekundėmis).',
	'RegistrationDelay'			=> 'Laiko riba registravimui:',
	'RegistrationDelayInfo'		=> 'Minimalus laiko riba, kurio reikia užpildyti registracijos formą, kad būtų galima atskirti robotus nuo žmonių (sekundės).',

	// Formatter settings
	'FormatterSettingsInfo'		=> 'Parametrų grupė, atsakinga už svetainės derinimą. Nekeiskite jų, jei nepasitikite jų veikimu.',
	'FormatterSettingsUpdated'	=> 'Atnaujinti formatavimo nustatymai',

	'TextHandlerSection'		=> 'Teksto apdorotojas:',
	'Typografica'				=> 'Tipografinis korektorius:',
	'TypograficaInfo'			=> 'Išjungus šią parinktį, komentarų pridėjimo ir puslapių išsaugojimo procesai bus spartesni.',
	'Paragrafica'				=> 'Paragrafikos žymos:',
	'ParagraficaInfo'			=> 'Panašiai kaip ankstesnė parinktis, tačiau tai išjungs neveikiantį automatinį turinį (<code>{{toc}}</code>).',
	'AllowRawhtml'				=> 'Visuotinis HTML palaikymas:',
	'AllowRawhtmlInfo'			=> 'Ši parinktis gali būti nesaugi atvirai svetainei.',
	'SafeHtml'					=> 'HTML filtravimas:',
	'SafeHtmlInfo'				=> 'Sulaiko pavojingų HTML objektų išsaugojimą. Išjungti filtrą atvirame svetainėje su HTML palaikymu yra <span class="underline">labai</span> nepageidaujama!',

	'WackoFormatterSection'		=> 'Wiki teksto formatuotojas (Wacko formatuotojas)',
	'X11colors'					=> 'X11 spalvų naudojimas:',
	'X11colorsInfo'				=> 'Išplečia galimas spalvas <code>??(color) background??</code> ir <code>!!(color) text!!</code>Išjungus šią parinktį, komentarų pridėjimo ir puslapių išsaugojimo procesai bus spartesni.',
	'WikiLinks'					=> 'Išjungti wiki nuorodas:',
	'WikiLinksInfo'				=> 'Išjungia <code>CamelCaseWords</code> nuorodų kūrimą: Jūsų CamelCase žodžiai nebebus tiesiogiai susieti su nauju puslapiu. Tai naudinga, kai dirbate su skirtingomis vardų erdvėmis / klasteriais. Pagal nutylėjimą ši parinktis yra išjungta.',
	'BracketsLinks'				=> 'Išjungti skliausteliais pažymėtas nuorodas:',
	'BracketsLinksInfo'			=> 'Išjungia <code>[[link]]</code> ir <code>((link))</code> sintaksę.',
	'Formatters'				=> 'Išjungti formatuotojus:',
	'FormattersInfo'			=> 'Išjungia <code>%%code%%</code> sintaksę, naudojamą kodų išryškinimui.',
	'LegacyInlineCode'			=> 'Analizuoti įterštinį kodą',
	'LegacyInlineCodeInfo'		=> 'Analizuoti wiki žymas viduje <code>##code##</code> (<span class="cite">nebenaudojama, bus pašalinta</span>)',

	'DateFormatsSection'		=> 'Datų formatai',
	'DateFormat'				=> 'Datos formatas:',
	'DateFormatInfo'			=> '(diena, mėnuo, metai)',
	'TimeFormat'				=> 'Laiko formatas:',
	'TimeFormatInfo'			=> '(valanda, minutė)',
	'TimeFormatSeconds'			=> 'Tikslaus laiko formatas:',
	'TimeFormatSecondsInfo'		=> '(valandos, minutės, sekundės)',
	'NameDateMacro'				=> '<code>::@::</code> makro formatas:',
	'NameDateMacroInfo'			=> '(vardas, laikas), pvz. <code>UserName (17.11.2016 16:48)</code>',
	'Timezone'					=> 'Laiko juosta:',
	'TimezoneInfo'				=> 'Laiko juosta, kurią naudoti rodant laiką lankytojams, kurie neprisijungę (svečiams). Prisijungę vartotojai gali pakeisti savo laiko juostą naudotojo nustatymuose.',
	'AmericanDate'				=> 'Amerikietiškas datos formatas:',
	'AmericanDateInfo'			=> 'Anglų kalbai naudoja amerikietišką datos formatą kaip numatytąjį.',

	'Canonical'					=> 'Naudoti visiškanoninius URL:',
	'CanonicalInfo'				=> 'Visos nuorodos sukuriamos kaip absoliūtūs URL %1 formatu. Rekomenduojama naudoti URL, susietus su serverio šaknimis, %2 formatu.',
	'LinkTarget'				=> 'Kur atidaromos išorinės nuorodos:',
	'LinkTargetInfo'			=> 'Atidaro kiekvieną išorinę nuorodą naujame naršyklės lange. Prideda <code>target="_blank"</code> prie nuorodos sintaksės.',
	'Noreferrer'				=> 'noreferrer:',
	'NoreferrerInfo'			=> 'Reikalauja, kad naršyklė nesiųstų HTTP referer antraštės, kai vartotojas seka hiper nuoroda. Prideda <code>rel="noreferrer"</code> prie nuorodos sintaksės.',
	'Nofollow'					=> 'nofollow:',
	'NofollowInfo'				=> 'Praneša paieškos varikliams, kad hiper nuorodos neturėtų įtakos tikslinio puslapio reitingui paieškos variklio indekse. Prideda <code>rel="nofollow"</code> prie nuorodos sintaksės.',
	'UrlsUnderscores'			=> 'Formų adresai (URL) su pabraiškais:',
	'UrlsUnderscoresInfo'		=> 'Pavyzdžiui, %1 taps %2 su šia parinktimi.',
	'ShowSpaces'				=> 'Rodyti tarpus WikiNames:',
	'ShowSpacesInfo'			=> 'Rodo tarpus WikiNames, pvz. <code>MyName</code>, kai ši parinktis įjungta, rodoma kaip <code>My Name</code>.',
	'NumerateLinks'				=> 'Numeruoti nuorodas spausdinio vaizde:',
	'NumerateLinksInfo'			=> 'Numeruoja ir išvardina visas nuorodas spausdinio vaizdo apačioje, kai ši parinktis įjungta.',
	'YouareHereText'			=> 'Išjungti ir vizualizuoti nuorodas į save:',
	'YouareHereTextInfo'		=> 'Vizualizuoja nuorodas į tą patį puslapį, naudojant <code>&lt;b&gt;####&lt;/b&gt;</code>. Visos nuorodos į save praranda nuorodos formatavimą, tačiau rodomos kaip paryškintas tekstas.',

	// Pages settings
	'PagesSettingsInfo'			=> 'Čia galite nustatyti arba pakeisti sistemos bazinius puslapius, naudojamus wiki. Patikrinkite, kad pagal šiuos nustatymus nepamirštumėte sukurti ar pakeisti atitinkamus puslapius wiki.',
	'PagesSettingsUpdated'		=> 'Atnaujinti bazinių puslapių nustatymai',

	'ListCount'					=> 'Elementų skaičius sąraše:',
	'ListCountInfo'				=> 'Elementų skaičius, rodomas kiekviename sąraše svečiams, arba numatytoji reikšmė naujiems vartotojams.',

	'ForumSection'				=> 'Forumo parinktys',
	'ForumCluster'				=> 'Forumo klasteris:',
	'ForumClusterInfo'			=> 'Forumo skilties šakninis klasteris (veiksmas %1).',
	'ForumTopics'				=> 'Temų skaičius puslapyje:',
	'ForumTopicsInfo'			=> 'Temų skaičius, rodomas kiekviename forumo skilties sąrašo puslapyje (veiksmas %1).',
	'CommentsCount'				=> 'Komentarų skaičius puslapyje:',
	'CommentsCountInfo'			=> 'Komentarų skaičius, rodomas kiekvieno puslapio komentarų sąraše. Tai taikoma visiems svetainės komentarams, ne tik publikuotiems forume.',

	'NewsSection'				=> 'Naujienų skiltis',
	'NewsCluster'				=> 'Naujienų klasteris:',
	'NewsClusterInfo'			=> 'Naujienų skilties šakninis klasteris (veiksmas %1).',
	'NewsStructure'				=> 'Naujienų klasterio struktūra:',
	'NewsStructureInfo'			=> 'Straipsniai saugomi pasirinktinai atskirus klasteriuose pagal metus / mėnesius arba savaites (pvz. <code>[cluster]/[year]/[month]</code>).',

	'LicenseSection'			=> 'Licencija',
	'DefaultLicense'			=> 'Numatytoji licencija:',
	'DefaultLicenseInfo'		=> 'Kuria licencija gali būti paskelbtas Jūsų turinys.',
	'EnableLicense'				=> 'Įjungti licenciją:',
	'EnableLicenseInfo'			=> 'Įjunkite, kad būtų rodoma licencijos informacija.',
	'LicensePerPage'			=> 'Licencija kiekvienam puslapiui:',
	'LicensePerPageInfo'		=> 'Leisti nustatyti licenciją kiekvienam puslapiui, ką puslapio savininkas gali pasirinkti per puslapio ypatybes.',

	'ServicePagesSection'		=> 'Paslaugų puslapiai',
	'RootPage'					=> 'Pradžios puslapis:',
	'RootPageInfo'				=> 'Jūsų pagrindinio puslapio žyma, atidaroma automatiškai, kai vartotojas aplanko Jūsų svetainę.',

	'PrivacyPage'				=> 'Privatumo politika:',
	'PrivacyPageInfo'			=> 'Puslapis su svetainės privatumo politika.',

	'TermsPage'					=> 'Taisyklės ir nuostatos:',
	'TermsPageInfo'				=> 'Puslapis su svetainės taisyklėmis.',

	'SearchPage'				=> 'Paieška:',
	'SearchPageInfo'			=> 'Puslapis su paieškos forma (veiksmas %1).',
	'RegistrationPage'			=> 'Registracija:',
	'RegistrationPageInfo'		=> 'Puslapis naujų vartotojų registracijai (veiksmas %1).',
	'LoginPage'					=> 'Vartotojo prisijungimas:',
	'LoginPageInfo'				=> 'Prisijungimo puslapis svetainėje (veiksmas %1).',
	'SettingsPage'				=> 'Vartotojo nustatymai:',
	'SettingsPageInfo'			=> 'Puslapis vartotojo profilui tinkinti (veiksmas %1).',
	'PasswordPage'				=> 'Slaptažodžio keitimas:',
	'PasswordPageInfo'			=> 'Puslapis su forma vartotojo slaptažodžiui pakeisti / užklausti (veiksmas %1).',
	'UsersPage'					=> 'Vartotojų sąrašas:',
	'UsersPageInfo'				=> 'Puslapis su registruotų vartotojų sąrašu (veiksmas %1).',
	'CategoryPage'				=> 'Kategorija:',
	'CategoryPageInfo'			=> 'Puslapis su kategorizuotų puslapių sąrašu (veiksmas %1).',
	'GroupsPage'				=> 'Grupės:',
	'GroupsPageInfo'			=> 'Puslapis su veikiančių grupių sąrašu (veiksmas %1).',
	'WhatsNewPage'				=> 'Kas naujo:',
	'WhatsNewPageInfo'			=> 'Puslapis su visų naujų, ištrintų ar pakeistų puslapių, naujų prisegimų ir komentarų sąrašu. (veiksmas %1).',
	'ChangesPage'				=> 'Naujausi pakeitimai:',
	'ChangesPageInfo'			=> 'Puslapis su paskutinį kartą pakeistų puslapių sąrašu (veiksmas %1).',
	'CommentsPage'				=> 'Naujausi komentarai:',
	'CommentsPageInfo'			=> 'Puslapis su naujausiais puslapio komentarais (veiksmas %1).',
	'RemovalsPage'				=> 'Ištrinti puslapiai:',
	'RemovalsPageInfo'			=> 'Puslapis su neseniai ištrintų puslapių sąrašu (veiksmas %1).',
	'WantedPage'				=> 'Ieškomi puslapiai:',
	'WantedPageInfo'			=> 'Puslapis su trūkstamų, bet minimų puslapių sąrašu (veiksmas %1).',
	'OrphanedPage'				=> 'Pamesti puslapiai:',
	'OrphanedPageInfo'			=> 'Puslapis su esančių puslapių, kurie nėra susieti nuorodomis su jokiu kitu puslapiu, sąrašu (veiksmas %1).',
	'SandboxPage'				=> 'Bandymų vieta:',
	'SandboxPageInfo'			=> 'Puslapis, kuriame vartotojai gali lavinti savo wiki žyklų įgūdžius.',
	'HelpPage'					=> 'Pagalba:',
	'HelpPageInfo'				=> 'Dokumentacijos skiltis, skirta darbui su svetainės įrankiais.',
	'IndexPage'					=> 'Rodyklė:',
	'IndexPageInfo'				=> 'Puslapis su visų puslapių sąrašu (veiksmas %1).',
	'RandomPage'				=> 'Atsitiktinis:',
	'RandomPageInfo'			=> 'Įkelia atsitiktinį puslapį (veiksmas %1).',


	// Notification settings
	'NotificationSettingsInfo'	=> 'Platformos pranešimų parametrai.',
	'NotificationSettingsUpdated'	=> 'Atnaujinti pranešimų nustatymai',

	'EmailNotification'			=> 'Pranešimas el. paštu:',
	'EmailNotificationInfo'		=> 'Leisti pranešimus el. paštu. Nustatykite „Įjungta“, kad įjungtumėte el. pašto pranešimus, arba „Išjungta“, kad juos išjungtumėte. Atkreipkite dėmesį, kad išjungus el. pašto pranešimus tai neturi įtakos laiškams, siunčiamiems per vartotojo registracijos procesą.',
	'Autosubscribe'				=> 'Automatinis užsiprenumeravimas:',
	'AutosubscribeInfo'			=> 'Automatiškai informuoti puslapio savininką apie pakeitimus.',

	'NotificationSection'		=> 'Numatytieji vartotojo pranešimų nustatymai',
	'NotifyPageEdit'			=> 'Pranešti apie puslapio redagavimą:',
	'NotifyPageEditInfo'		=> 'Laukiama – siųsti el. pašto pranešimą tik apie pirmąjį pakeitimą, kol vartotojas vėl neapsilankys puslapyje.',
	'NotifyMinorEdit'			=> 'Pranešti apie menką pakeitimą:',
	'NotifyMinorEditInfo'		=> 'Siunčia pranešimus ir apie menkus pakeitimus.',
	'NotifyNewComment'			=> 'Pranešti apie naują komentarą:',
	'NotifyNewCommentInfo'		=> 'Laukiama – siųsti el. pašto pranešimą tik apie pirmąjį komentarą, kol vartotojas vėl neapsilankys puslapyje.',

	'NotifyUserAccount'			=> 'Pranešti apie naują vartotojo paskyrą:',
	'NotifyUserAccountInfo'		=> 'Administratorius bus informuojamas, kai naudojantis registracijos forma sukuriamas naujas vartotojas.',
	'NotifyUpload'				=> 'Pranešti apie failo įkėlimą:',
	'NotifyUploadInfo'			=> 'Moderatoriai bus informuojami, kai įkeliamas failas.',

	'PersonalMessagesSection'	=> 'Asmeniniai pranešimai',
	'AllowIntercomDefault'		=> 'Leisti tarpusavio pranešimus:',
	'AllowIntercomDefaultInfo'	=> 'Įjungus šią parinktį, kiti vartotojai gali siųsti asmeninius pranešimus gavėjo el. pašto adresu, neatskleidžiant adreso.',
	'AllowMassemailDefault'		=> 'Leisti masinius laiškus:',
	'AllowMassemailDefaultInfo'	=> 'Siųsti pranešimus tik tiems vartotojams, kurie leido administratoriams siųsti jiems informaciją el. paštu.',

	// Resync settings
	'Synchronize'				=> 'Sinchronizuoti',
	'UserStatsSynched'			=> 'Vartotojų statistika sinchronizuota.',
	'PageStatsSynched'			=> 'Puslapių statistika sinchronizuota.',
	'FeedsUpdated'				=> 'RSS srautai atnaujinti.',
	'SiteMapCreated'			=> 'Nauja svetainės žemėlapio versija sėkmingai sukurta.',
	'ParseNextBatch'			=> 'Analizuoti kitą puslapių partiją:',
	'WikiLinksRestored'			=> 'Wiki nuorodos atkurtos.',

	'LogUserStatsSynched'		=> 'Sinchronizuota vartotojų statistika',
	'LogPageStatsSynched'		=> 'Sinchronizuota puslapių statistika',
	'LogFeedsUpdated'			=> 'Sinchronizuoti RSS srautai',
	'LogPageBodySynched'		=> 'Iš naujo išanalizuotas puslapio tekstas ir nuorodos',

	'UserStats'					=> 'Vartotojų statistika',
	'UserStatsInfo'				=> 'Vartotojų statistika (komentarų, turimų puslapių, revizijų ir failų skaičius) kai kuriais atvejais gali skirtis nuo faktinių duomenų. <br>Ši operacija leidžia atnaujinti statistiką, kad ji atitiktų faktinius duomenis, esančius duomenų bazėje.',
	'PageStats'					=> 'Puslapių statistika',
	'PageStatsInfo'				=> 'Puslapių statistika (komentarų, failų ir revizijų skaičius) kai kuriais atvejais gali skirtis nuo faktinių duomenų. <br>Ši operacija leidžia atnaujinti statistiką, kad ji atitiktų faktinius duomenis, esančius duomenų bazėje.',

	'AttachmentsInfo'			=> 'Atnaujinti failo kontrolinę sumą visiems duomenų bazėje esantiems prisegimams.',
	'AttachmentsSynched'		=> 'Visų failų prisegimų kontrolinės sumos perskaičiuotos',
	'LogAttachmentsSynched'		=> 'Visų failų prisegimų kontrolinės sumos perskaičiuotos',

	'Feeds'						=> 'Srautai',
	'FeedsInfo'					=> 'Jei puslapiai redaguojami tiesiogiai duomenų bazėje, RSS srautų turinys gali neatspindėti atliktų pakeitimų. <br>Ši funkcija sinchronizuoja RSS kanalus su dabartine duomenų bazės būsena.',
	'XmlSiteMap'				=> 'XML svetainės žemėlapis',
	'XmlSiteMapInfo'			=> 'Ši funkcija sinchronizuoja XML svetainės žemėlapį su dabartine duomenų bazės būsena.',
	'XmlSiteMapPeriod'			=> 'Periodas %1 dienos. Paskutinį kartą parašyta %2.',
	'XmlSiteMapView'			=> 'Rodyti svetainės žemėlapį naujame lange.',

	'ReparseBody'				=> 'Iš naujo išanalizuoti visus puslapius',
	'ReparseBodyInfo'			=> 'Išvalo <code>body_r</code> lauką puslapių lentelėje, todėl kiekvienas puslapis bus pateikiamas iš naujo apie jį kitą kartą peržiūrėtus. Tai gali būti naudinga, jei pakeitėte formatuotoją arba savo wiki domeną.',
	'PreparsedBodyPurged'		=> 'Išvalytas <code>body_r</code> laukas puslapių lentelėje.',

	'WikiLinksResync'			=> 'Wiki nuorodos',
	'WikiLinksResyncInfo'		=> 'Atlieka visų svetainės vidinių nuorodų pateikimą iš naujo ir atkuria <code>page_link</code> ir <code>file_link</code> lentelių turinį, jei jis buvo pažeistas arba perkeltas (tai gali užtrukti ilgai).',
	'RecompilePage'				=> 'Visų puslapių perkompiliavimas (labai brangus)',
	'ResyncOptions'				=> 'Papildomos parinktys',
	'RecompilePageLimit'		=> 'Puslapių, analizuojamų vienu metu, skaičius.',

	// Email settings
	'EmaiSettingsInfo'			=> 'Ši informacija naudojama, kai variklis siunčia el. laiškus Jūsų vartotojams. Patikrinkite, kad nurodytas el. pašto adresas yra tinkamas, nes grąžinami arba nepristatomi laiškai greičiausiai bus siunčiami į tą adresą. Jei Jūsų talpinimo paslaugos teikėjas neturi integruoto (PHP pagrindu veikiančio) el. pašto serviso, galite siųsti laiškus tiesiogiai per SMTP. Tam reikia tinkamo serverio adreso (jei reikia, paklauskite savo teikėjo). Jei serveris reikalauja autentifikavimo (ir tik tada), įveskite reikalingą vartotojo vardą, slaptažodį ir autentifikavimo metodą.',

	'EmailSettingsUpdated'		=> 'Atnaujinti el. pašto nustatymai',

	'EmailFunctionName'			=> 'El. pašto funkcijos pavadinimas:',
	'EmailFunctionNameInfo'		=> 'El. pašto funkcija, naudojama siųsti laiškus per PHP.',
	'UseSmtpInfo'				=> 'Pasirinkite <code>SMTP</code>, jei norite ar turite siųsti el. paštą per nurodytą serverį, o ne per vietinę pašto funkciją.',

	'EnableEmail'				=> 'Įjungti el. paštą:',
	'EnableEmailInfo'			=> 'Įjunkite el. pašto siuntimą.',

	'EmailIdentitySettings'		=> 'Svetainės el. pašto tapatybės',
	'FromEmailName'				=> 'Siuntėjo vardas:',
	'FromEmailNameInfo'			=> 'Siuntėjo vardas, naudojamas <code>From:</code> antraštėje visų iš svetainės siunčiamų el. pašto pranešimų.',
	'EmailSubjectPrefix'		=> 'Subjekto prefiksas:',
	'EmailSubjectPrefixInfo'	=> 'Alternatyvus el. pašto subjekto prefiksas, pvz. <code>[Prefix] Topic</code>. Jei neapibrėžtas, numatytoji prefikso reikšmė yra svetainės pavadinimas: %1.',

	'NoReplyEmail'				=> 'Adresas be atsakymo:',
	'NoReplyEmailInfo'			=> 'Šis adresas, pvz. <code>noreply@example.com</code>, bus rodomas <code>From:</code> el. pašto adreso lauke visų iš svetainės siunčiamų el. pašto pranešimų.',
	'AdminEmail'				=> 'Svetainės savininko el. paštas:',
	'AdminEmailInfo'			=> 'Šis adresas naudojamas administraciniais tikslais, pvz. pranešant apie naujus vartotojus.',
	'AbuseEmail'				=> 'Netinkamo naudojimo aptarnavimo el. paštas:',
	'AbuseEmailInfo'			=> 'Adresas skubiams klausimams: registracija užsienio el. paštu ir pan. Gali būti toks pat kaip svetainės savininko el. paštas.',

	'SendTestEmail'				=> 'Siųsti bandomąjį el. laišką',
	'SendTestEmailInfo'			=> 'Tai siunčia bandomąjį el. laišką į adresą, nurodytą Jūsų paskyroje.',
	'TestEmailSubject'			=> 'Jūsų wiki tinkamai sukonfigūruotas siųsti el. laiškus',
	'TestEmailBody'				=> 'Jei gavote šį el. laišką, Jūsų wiki tinkamai sukonfigūruotas siųsti el. laiškus.',
	'TestEmailMessage'			=> 'Bandomasis el. laiškas išsiųstas.<br>Jei jo negaunate, patikrinkite el. pašto konfigūracijos nustatymus.',

	'SmtpSettings'				=> 'SMTP nustatymai',
	'SmtpAutoTls'				=> 'Automatinis TLS:',
	'SmtpAutoTlsInfo'			=> 'Automatiškai įjungia šifravimą, jei matoma, kad serveris siūlo TLS šifravimą (po to, kai prisijungėte prie serverio), net jei nenustatėte <code>SMTPSecure</code> ryšio režimo.',
	'SmtpConnectionMode'		=> 'SMTP ryšio režimas:',
	'SmtpConnectionModeInfo'	=> 'Naudoma tik jei reikalingas vartotojo vardas / slaptažodis. Pasiteiraukite savo teikėjo, jei nežinote, kurį metodą naudoti.',
	'SmtpPassword'				=> 'SMTP slaptažodis:',
	'SmtpPasswordInfo'			=> 'Slaptažodį įveskite tik jei jį reikalauja Jūsų SMTP serveris.<br><em><strong>Atsargiai:</strong> Šis slaptažodis bus saugomas duomenų bazėje kaip aiškus tekstas, matomas visiems, kurie gali pasiekti Jūsų duomenų bazę arba matyti šį konfigūracijos puslapį.</em>',
	'SmtpPort'					=> 'SMTP serverio portas:',
	'SmtpPortInfo'				=> 'Keiskite tik jei žinote, kad Jūsų SMTP serveris veikia kitu portu. <br>(numatytoji reikšmė: <code>tls</code> 587 porte (arba galbūt 25) ir <code>ssl</code> 465 porte).',
	'SmtpServer'				=> 'SMTP serverio adresas:',
	'SmtpServerInfo'			=> 'Atkreipkite dėmesį, kad turite nurodyti protokolą, kurį naudoja Jūsų serveris. Jei naudojate SSL, tai turi būti <code>ssl://mail.example.com</code>.',
	'SmtpUsername'				=> 'SMTP vartotojo vardas:',
	'SmtpUsernameInfo'			=> 'Vartotojo vardą įveskite tik jei jį reikalauja Jūsų SMTP serveris.',

	// Upload settings
	'UploadSettingsInfo'		=> 'Čia galite sukonfigūruoti pagrindinius prisegimų nustatymus ir su jais susijusias specialias kategorijas.',
	'UploadSettingsUpdated'		=> 'Atnaujinti įkėlimo nustatymai',

	'FileUploadsSection'		=> 'Failų įkėlimas',
	'RegisteredUsers'			=> 'registruoti vartotojai',
	'RightToUpload'				=> 'Teisės įkelti failus:',
	'RightToUploadInfo'			=> '<code>admins</code> reiškia, kad failus gali įkelti tik administratorių grupės vartotojai. <code>1</code> reiškia, kad įkėlimas atviras registruotiems vartotojams. <code>0</code> reiškia, kad įkėlimas išjungtas.',
	'UploadMaxFilesize'			=> 'Didžiausias failo dydis:',
	'UploadMaxFilesizeInfo'		=> 'Kiekvieno failo didžiausias dydis. Jei ši reikšmė yra 0, didžiausią įkeliamo failo dydį riboja tik Jūsų PHP konfigūracija.',
	'UploadQuota'				=> 'Bendra prisegimų kvota:',
	'UploadQuotaInfo'			=> 'Didžiausia visai wiki skirta vieta prisegimams, <code>0</code> reiškia neapribotą. Panaudota %1.',
	'UploadQuotaUser'			=> 'Saugyklos kvota vienam vartotojui:',
	'UploadQuotaUserInfo'		=> 'Vieno vartotojo gali įkelti saugyklos kvotos apribojimas, <code>0</code> reiškia neapribotą.',

	'FileTypes'					=> 'Failų tipai',
	'UploadOnlyImages'			=> 'Leisti įkelti tik paveikslus:',
	'UploadOnlyImagesInfo'		=> 'Leisti puslapyje įkelti tik paveikslų failus.',
	'AllowedUploadExts'			=> 'Leidžiami failų tipai:',
	'AllowedUploadExtsInfo'		=> 'Leidžiami failų plėtinys įkeliant failus, atskirti kableliais (t. y. <code>png, ogg, mp4</code>); priešingu atveju leidžiami visi failų plėtinys.<br>Turėtumėte apriboti leidžiamus failų plėtinius tik tuo, kas būtina Jūsų svetainės tinkamam veikimui.',
	'CheckMimetype'				=> 'Tikrinti MIME tipą:',
	'CheckMimetypeInfo'			=> 'Kai kurios naršyklės gali būti apgautos, kad įkeltiems failams priskirtų netinkamą MIME tipą. Ši parinktis užtikrina, kad tokie failai būtų atmesti.',
	'SvgSanitizer'				=> 'SVG valiklis:',
	'SvgSanitizerInfo'			=> 'Tai įjungia SVG failų valymą, kad būtų išvengta SVG/XML pažeidžiamumų įkeliant failus.',
	'TranslitFileName'			=> 'Transliteruoti failų pavadinimus:',
	'TranslitFileNameInfo'		=> 'Jei tai taikoma ir nereikia Unicode simbolių, labai rekomenduojama leisti tik raidines ir skaitmenis failų pavadinimuose.',
	'TranslitCaseFolding'		=> 'Konvertuoti failų pavadinimus į mažąsias raides:',
	'TranslitCaseFoldingInfo'	=> 'Ši parinktis veikia tik aktyvuojant transliteraciją.',

	'Thumbnails'				=> 'Miniatiūros',
	'CreateThumbnail'			=> 'Sukurti miniatiūrą:',
	'CreateThumbnailInfo'		=> 'Sukurti miniatiūrą visomis galimomis situacijomis.',
	'ImageQuality'				=> 'Paveikslų kokybės nuostata:',
	'ImageQualityInfo'			=> 'Kokybė, kai keičiama miniatiūros skyla. Nuostatos, kurios pasirenka reikšmes pagal kodavimą ir duoda panašų suvokiamą rezultatą.',
	'MaxImageArea'				=> 'Didžiausias paveikslo plotas:',
	'MaxImageAreaInfo'			=> 'Didžiausias taškų skaičius, kurį gali turėti šaltinio paveikslas. Tai riboja atminties naudojimą vaizdo mastelio dekompresijos pusėje.<br><code>-1</code> reiškia, kad dydis nebus tikrinamas prieš bandant pakeisti mastelį. <code>0</code> reiškia, kad reikšmė bus nustatyta automatiškai.',
	'MaxThumbWidth'				=> 'Didžiausias miniatiūros plotis taškiais:',
	'MaxThumbWidthInfo'			=> 'Sukurtos miniatiūros plotis neviršys čia nustatytos reikšmės.',
	'MinThumbFilesize'			=> 'Mažiausias miniatiūros failo dydis:',
	'MinThumbFilesizeInfo'		=> 'Nesukurti miniatiūros, jei paveikslai mažesni nei šis.',
	'MaxImageWidth'				=> 'Paveikslų dydžio limitas puslapiuose:',
	'MaxImageWidthInfo'			=> 'Didžiausias plotis, kurį paveikslas gali turėti puslapiuose, priešingu atveju sukuriamas sumažinta miniatiūra.',

	// Deleted module
	'DeletedObjectsInfo'		=> "Ištrintų puslapių, revizijų ir failų sąrašas.\n									Pašalinkite arba atkurkite puslapius, revizijas ar failus duomenų bazėje, spustelėdami nuorodą <em>Pašalinti</em>\n								orba <em>Atkurti</em> atitinkamoje eilutėje. (Būkite atsargūs, ištrynimo patvirtinimo neprašoma!)",

	// Filter module
	'FilterSettingsInfo'		=> 'Žodžiai, kurie bus automatiškai cenzūruojami Jūsų wiki.',
	'FilterSettingsUpdated'		=> 'Atnaujinti šlamšto filtro nustatymai',

	'WordCensoringSection'		=> 'Žodžių cenzūravimas',
	'SPAMFilter'				=> 'Šlamšto filtras:',
	'SPAMFilterInfo'			=> 'Šlamšto filtro įjungimas',
	'WordList'					=> 'Žodžių sąrašas:',
	'WordListInfo'				=> 'Žodis ar frazė <code>fragment</code>, kurį reikia įtraukti į užblokuotųjų sąrašą (po vieną eilutėje)',

	// Log module
	'LogFilterTip'				=> 'Filtruoti įvykius pagal kriterijų:',
	'LogAdvancedFilter'			=> 'Išplėstinis filtras',
	'LogLevel'					=> 'Lygis',
	'LogLevelFilters'	=> [
		'1'		=> 'ne mažesnis nei',
		'2'		=> 'ne didesnis nei',
		'3'		=> 'lygus',
	],
	'LogDate'					=> 'Data',
	'LogEvent'					=> 'Įvykis',
	'LogUsername'				=> 'Vartotojo vardas',
	'LogLevels'	=> [
		'1'		=> 'kritinis',
		'2'		=> 'aukščiausias',
		'3'		=> 'didelis',
		'4'		=> 'vidutinis',
		'5'		=> 'mažas',
		'6'		=> 'žemiausias',
		'7'		=> 'derinimas',
	],

	'LogCollapse'        => 'sutraukti',
	'LogExpand'          => 'išplėsti',
	'LogType'              => 'Tipas',
	'LogSearch'            => 'Ieškoti',
	'LogSearchPlaceholder' => 'ieškoti pranešimų...',
	'LogUserId'            => 'Vartotojo ID',
	'LogExactMatch'        => 'tikslus atitikimas',
	'LogFrom'              => 'Nuo',
	'LogTo'                => 'Iki',
	'LogSupportKey'        => 'Pagalbos raktas',
	'LogContext'           => 'Kontekstas',
	'LogTarget'            => 'Tikslas',
	'LogUserAgent'         => 'User agent',
	'LogReferer'           => 'Referer',
	'LogTotal'             => 'Iš viso',
	'LogFilteredBy'        => 'Filtruota pagal',
	'LogClearFilter'       => 'Išvalyti filtrą',
	'LogActions'           => 'Veiksmai',
	'LogDelete'            => 'Ištrinti',
	'LogDeleteConfirm'     => 'Ištrinti šį žurnalo įrašą?',
	'LogDeleteSelected'    => 'Ištrinti pasirinktus',
	'LogBulkAction'        => '— masinis veiksmas —',
	'LogApply'             => 'Taikyti',
	'LogExportCSV'         => 'Eksportuoti CSV',
	'LogExportJSON'        => 'Eksportuoti JSON',
	'LogPurged'            => 'Žurnalo lentelė ištrumpinta.',
	'LogPurgedFiltered'     => 'Filtru ištrinti %1 žurnalo įrašų.',
	'LogDeleted'           => 'Žurnalo įrašas ištrintas.',
	'LogDeletedBulk'        => 'Ištrinti %1 žurnalo įrašų.',
	'LogPurgeSection'      => 'Destruktyvios operacijos',
	'LogPurgeWarning'      => 'Yra %1 įrašų, atitinkančių dabartinį rodinį. Naudokite atsargiai.',
	'LogPurgeConfirm'      => 'Suprantu, kad tai negrįžtamai ištrins žurnalo įrašus',
	'LogPurgeFiltered'     => 'Išvalyti filtrui atitinkančius įrašus',
	'LogPurgeFilteredConfirm' => 'Ištrinti visus įrašus, atitinkančius dabartinį filtrą? Šio veiksmo atšaukti nebus galima.',
	'LogPurgeAll'          => 'Išvalyti VISĄ žurnalą',
	'LogPurgeAllConfirm'   => 'Ištrinti KIEKVIENĄ žurnalo įrašą duomenų bazėje? Šio veiksmo atšaukti nebus galima.',
	'LogFindRelated'       => 'Rasti susijusius įrašus',
	'LogNoMatch'           => 'Joks žurnalo įrašas neatitinka dabartinio filtro.',

	'LogMarkAll'                => 'Pažymėti visas šio puslapio eilutes',
	'LogMarkNone'               => 'Atžymėti visas eilutes',
	'LogSelectRow'              => 'Pasirinkti eilutę',

	// Massemail module
	'MassemailInfo'				=> 'Čia galite siųsti pranešimą el. paštu arba (1) visiems savo vartotojams, arba (2) visiems tam tikros grupės vartotojams, kurie įjungė masinių laiškų gavimą. Laiškas bus išsiųstas į nurodytą administracinį el. pašto adresą, o nematomas kopijos (BCC) bus siunčiamas visiems gavėjams. Numatytoji reikšmė yra įtraukti ne daugiau kaip 20 gavėjų į tokį laišką. Jei gavėjų yra daugiau nei 20, bus siunčiami papildomi laiškai. Jei siunčiate laišką didelei žmonių grupei, būkite kantrūs paspaudę siųsti ir neuždarykite puslapio viduryje. Normalu, kad masinių laiškų siuntimas užtrunka ilgai. Jums bus pranešta, kai scenarijus baigsis.',
	'LogMassemail'				=> 'Masinio laiško siuntimas %1 grupei / vartotojui ',
	'MassemailSend'				=> 'Masinio laiško siuntimas',

	'NoEmailMessage'			=> 'Jūs turite įvesti pranešimą.',
	'NoEmailSubject'			=> 'Jūs turite nurodyti savo pranešimo temą.',
	'NoEmailRecipient'			=> 'Jūs turite nurodyti bent vieną vartotoją arba vartotojų grupę.',

	'MassemailSection'			=> 'Masinis laiškas',
	'MessageSubject'			=> 'Tema:',
	'MessageSubjectInfo'		=> '',
	'YourMessage'				=> 'Jūsų pranešimas:',
	'YourMessageInfo'			=> 'Atkreipkite dėmesį, kad galite įvesti tik paprastą tekstą. Visa žymos bus pašalintos prieš siunčiant.',

	'NoUser'					=> 'Nėra vartotojo',
	'NoUserGroup'				=> 'Nėra vartotojų grupės',

	'SendToGroup'				=> 'Siųsti grupei:',
	'SendToUser'				=> 'Siųsti vartotojui:',
	'SendToUserInfo'			=> 'Masinius laiškus gaus tik tie vartotojai, kurie leido administratoriams siųsti jiems informaciją el. paštu. Ši parinktis yra jų vartotojo nustatymuose, skiltyje „Pranešimai“.',

	// System message module
	'SystemMessageInfo'			=> '',
	'SysMsgUpdated'				=> 'Atnaujintas sistemos pranešimas',

	'SysMsgSection'				=> 'Sistemos pranešimas',
	'SysMsg'					=> 'Sistemos pranešimas:',
	'SysMsgInfo'				=> 'Jūsų tekstas čia',

	'SysMsgType'				=> 'Tipas:',
	'SysMsgTypeInfo'			=> 'Pranešimo tipas (CSS).',
	'SysMsgAudience'			=> 'Auditorija:',
	'SysMsgAudienceInfo'		=> 'Auditorija, kuriai rodomas sistemos pranešimas.',
	'EnableSysMsg'				=> 'Įjungti sistemos pranešimą:',
	'EnableSysMsgInfo'			=> 'Rodyti sistemos pranešimą.',

	// User approval module
	'ApproveNotExists'			=> 'Prašome naudojant mygtuką „Nustatyti“ pasirinkti bent vieną vartotoją.',

	'LogUserApproved'			=> 'Vartotojas ##%1## patvirtintas',
	'LogUserBlocked'			=> 'Vartotojas ##%1## užblokuotas',
	'LogUserDeleted'			=> 'Vartotojas ##%1## pašalintas iš duomenų bazės',
	'LogUserCreated'			=> 'Sukurtas naujas vartotojas ##%1##',
	'LogUserUpdated'			=> 'Atnaujintas vartotojas ##%1##',
	'LogUserPasswordReset'		=> 'Vartotojo ##%1## slaptažodis sėkmingai atnaujintas',

	'UserApproveInfo'			=> 'Patvirtinkite naujus vartotojus, kad jie galėtų prisijungti prie svetainės.',
	'Approve'					=> 'Patvirtinti',
	'Deny'						=> 'Atmesti',
	'Pending'					=> 'Laukiama',
	'Approved'					=> 'Patvirtinta',
	'Denied'					=> 'Atmesta',

	// DB Backup module
	'BackupStructure'			=> 'Struktūra',
	'BackupData'				=> 'Duomenys',
	'BackupFolder'				=> 'Aplankas',
	'BackupTable'				=> 'Lentelė',
	'BackupCluster'				=> 'Klasteris:',
	'BackupFiles'				=> 'Failai',
	'BackupNote'				=> 'Pastaba:',
	'BackupSettings'			=> 'Nurodykite pageidaujamą atsarginės kopijos schemą.<br>Šakninis klasteris neturi įtakos visuotinio failų atsarginei kopijai ir talpinimo failų atsarginei kopijai (jei pasirinkta, jie visada saugomi visiškai).<br><br><strong>Dėmesio</strong>: kad nurodant šakninį klasterį nebūtų prarandama duomenų bazės informacija, šios atsarginės kopijos lentelės nebus perskaičiuojamos, kaip ir atsarginės kopijos metu, kai išsaugoma tik lentelių struktūra be duomenų. Norėdami visapusiškai konvertuoti lenteles į atsarginės kopijos formatą, turite atlikti <em>visos duomenų bazės atsarginę kopiją (struktūra ir duomenys), nenurodydami klasterio</em>.',
	'BackupCompleted'			=> 'Atsarginės kopijos sukūrimas ir archyvavimas baigtas.<br>Atsarginės kopijos paketo failai buvo išsaugoti papildomame kataloge %1.<br>Norėdami juos atsisiųsti, naudokite FTP (kopijuodami išlaikykite katalogų struktūrą ir failų pavadinimus).<br> Norėdami atkurti atsarginę kopiją ar pašalinti paketą, eikite į <a href="%2">Duomenų bazės atkūrimą</a>.',
	'LogSavedBackup'			=> 'Išsaugota duomenų bazės atsarginė kopija ##%1##',
	'Backup'					=> 'Atsarginė kopija',
	'CantReadFile'				=> 'Nepavyksta perskaityti failo %1.',

	// DB Restore module
	'RestoreInfo'				=> 'Galite atkurti bet kurį rastą atsarginių kopijų paketą arba pašalinti jį iš serverio.',
	'ConfirmDbRestore'			=> 'Ar norite atkurti atsarginę kopiją %1?',
	'ConfirmDbRestoreInfo'		=> 'Prašome palaukti, tai gali užtrukti.',
	'RestoreWrongVersion'		=> 'Neteisinga WackoWiki versija!',
	'DirectoryNotExecutable'	=> 'Katalogas %1 nėra vykdomas.',
	'BackupDelete'				=> 'Ar tikrai norite pašalinti atsarginę kopiją %1?',
	'BackupDeleteInfo'			=> '',
	'RestoreOptions'			=> 'Papildomos atkūrimo parinktys:',
	'RestoreOptionsInfo'		=> '* Prieš atkuriant <strong>klasterio atsarginę kopiją</strong>, tikslinės lentelės neištrinamos (kad neprarasite informacijos iš klasterių, kurių atsarginės kopijos nebuvo padarytos). Todėl atkūrimo proceso metu atsiras dubliuotų įrašų. Įprastu režimu visi jie bus pakeisti atsarginės kopijos įrašais (naudojant SQL <code>REPLACE</code>), bet jei šis žymimasis langelis pažymėtas, visi dubliuoti įrašai praleidžiami (esamos įrašų reikšmės išsaugomos), o į lentelę pridedami tik įrašai su naujais raktais (SQL <code>INSERT IGNORE</code>).<br><strong>Pastaba</strong>: atkuriant visos svetainės atsarginę kopiją, ši parinktis nėra reikšminga.<br><br>** Jei atsarginė kopijoje yra vartotojų failų (visuotinio ir puslapio, talpinimo failų ir pan.), įprastu režimu jie pakeičia esamus failus su tokiais pat pavadinimais ir atkuriamami į tą patį katalogą. Ši parinktis leidžia išsaugoti dabartines failų kopijas ir atkurti iš atsarginės kopijos tik naujus failus (trūkstamus serveryje).',
	'IgnoreDuplicatedKeysNr'	=> 'Ignoruoti dubliuotus lentelės raktus (nekeisti)',
	'IgnoreSameFiles'			=> 'Ignoruoti tokius pačius failus (neperrašyti)',
	'NoBackupsAvailable'		=> 'Nėra pasiekiamų atsarginių kopijų.',
	'BackupEntireSite'			=> 'Visa svetainė',
	'BackupRestored'			=> 'Atsarginė kopija atkurta, trumpas suvestinis pridedamas žemiau. Norėdami ištrinti šį atsarginių kopijų paketą, spustelėkite',
	'BackupRemoved'				=> 'Pasirinkta atsarginė kopija sėkmingai pašalinta.',
	'LogRemovedBackup'			=> 'Pašalinta duomenų bazės atsarginė kopija ##%1##',

	'DbEngineInvalid'			=> 'Neteisingas duomenų bazės variklis, tikimasi %1',
	'RestoreStarted'			=> 'Pradėtas atkūrimas',
	'RestoreParameters'			=> 'Naudojami parametrai',
	'IgnoreDuplicatedKeys'		=> 'Ignoruoti dubliuotus raktus',
	'IgnoreDuplicatedFiles'		=> 'Ignoruoti dubliuotus failus',
	'SavedCluster'				=> 'Išsaugotas klasteris',
	'DataProtection'			=> 'Duomenų apsauga – praleista %1',
	'AssumeDropTable'			=> 'Priimti %1',
	'RestoreSQLiteDatabase'		=> 'Atkuriama SQLite duomenų bazė',
	'SQLiteDatabaseRestored'	=> 'Duomenų bazė sėkmingai atkurta iš:',
	'RestoreTableStructure'		=> 'Atkuriama lentelės struktūra',
	'RunSqlQueries'				=> 'Vykdyti SQL instrukcijas:',
	'CompletedSqlQueries'		=> 'Baigta. Apdorotos instrukcijos:',
	'NoTableStructure'			=> 'Lentelių struktūra nebuvo išsaugota – praleisti',
	'RestoreRecords'			=> 'Atkurti lentelių turinį',
	'ProcessTablesDump'			=> 'Tik atsisiųsti ir apdoroti lentelių dumps',
	'Instruction'				=> 'Instrukcija',
	'RestoredRecords'			=> 'įrašų:',
	'RecordsRestoreDone'		=> 'Baigta. Iš viso įrašų:',
	'SkippedRecords'			=> 'Duomenys neišsaugoti – praleisti',
	'RestoringFiles'			=> 'Atkūriami failai',
	'DecompressAndStore'		=> 'Išpakuoti ir saugoti katalogų turinį',
	'HomonymicFiles'			=> 'failai su vienodais pavadinimais',
	'RestoreSkip'				=> 'praleisti',
	'RestoreReplace'			=> 'pakeisti',
	'RestoreFile'				=> 'Failas:',
	'RestoredFiles'				=> 'atkurta:',
	'SkippedFiles'				=> 'praleista:',
	'FileRestoreDone'			=> 'Baigta. Iš viso failų:',
	'FilesAll'					=> 'visi:',
	'SkipFiles'					=> 'Failai nėra saugomi – praleisti',
	'RestoreDone'				=> 'ATKŪRIMAS BAIGTAS',

	'BackupCreationDate'		=> 'Sukūrimo data',
	'BackupPackageContents'		=> 'Paketo turinys',
	'BackupRestore'				=> 'Atkurti',
	'BackupRemove'				=> 'Pašalinti',
	'RestoreYes'				=> 'Taip',
	'RestoreNo'					=> 'Ne',
	'LogDbRestored'				=> 'Atkurta duomenų bazės atsarginė kopija ##%1##.',

	'BackupArchived'			=> 'Atsarginė kopija %1 archyvuota.',
	'BackupArchiveExists'		=> 'Atsarginės kopijos archyvas %1 jau egzistuoja.',
	'LogBackupArchived'			=> 'Atsarginė kopija ##%1## archyvuota.',

	// User module
	'UsersInfo'					=> 'Čia galite keisti savo vartotojų informaciją ir tam tikras konkrečias parinktis.',

	'UsersAdded'				=> 'Vartotojas pridėtas',
	'UsersDeleteInfo'			=> 'Ištrinti vartotoją:',
	'EditButton'				=> 'Redaguoti',
	'UsersAddNew'				=> 'Pridėti naują vartotoją',
	'UsersDelete'				=> 'Ar tikrai norite pašalinti vartotoją %1?',
	'UsersDeleted'				=> 'Vartotojas %1 buvo ištrintas iš duomenų bazės.',
	'UsersRename'				=> 'Pervadinti vartotoją %1 į',
	'UsersRenameInfo'			=> '* Pastaba: pakeitimas turės įtakos visiems puslapiams, priskirtiems tam vartotojui.',
	'UsersUpdated'				=> 'Vartotojas sėkmingai atnaujintas.',

	'UserIP'					=> 'IP',
	'UserSignuptime'			=> 'Registravimo laikas',
	'UserActions'				=> 'Veiksmai',
	'NoMatchingUser'			=> 'Nėra vartotojų, atitinkančių kriterijus',

	'UserAccountNotify'			=> 'Pranešti vartotojui',
	'UserNotifySignup'			=> 'informuoti vartotoją apie naują paskyrą',
	'UserVerifyEmail'			=> 'nustatyti el. pašto patvirtinimo raktą ir pridėti el. pašto patvirtinimo nuorodą',
	'UserReVerifyEmail'			=> 'Iš naujo siųsti el. pašto patvirtinimo raktą',

	// Groups module
	'GroupsInfo'				=> 'Iš šio skydelio galite valdyti visas savo vartotojų grupes. Galite ištrinti, sukurti ir redaguoti esamas grupes. Be to, galite pasirinkti grupės vadovą, perjungti grupės atvirą / paslėptą / uždarytą būseną ir nustatyti grupės pavadinimą bei aprašymą.',

	'LogMembersUpdated'			=> 'Atnaujinti vartotojų grupės nariai',
	'LogMemberAdded'			=> 'Pridėtas narys ##%1## į grupę ##%2##',
	'LogMemberRemoved'			=> 'Pašalintas narys ##%1## iš grupės ##%2##',
	'LogGroupCreated'			=> 'Sukurta nauja grupė ##%1##',
	'LogGroupRenamed'			=> 'Grupa ##%1## pervadinta į ##%2##',
	'LogGroupRemoved'			=> 'Pašalinta grupė ##%1##',

	'GroupsMembersFor'			=> 'Grupės nariai',
	'GroupsDescription'			=> 'Aprašymas',
	'GroupsModerator'			=> 'Moderatorius',
	'GroupsOpen'				=> 'Atvira',
	'GroupsActive'				=> 'Aktyvi',
	'GroupsTip'					=> 'Spustelėkite, kad redaguotumėte grupę',
	'GroupsUpdated'				=> 'Grupės atnaujintos',
	'GroupsAlreadyExists'		=> 'Ši grupė jau egzistuoja.',
	'GroupsAdded'				=> 'Grupa sėkmingai pridėta.',
	'GroupsRenamed'				=> 'Grupa sėkmingai pervadinta.',
	'GroupsDeleted'				=> 'Grupa %1 ir visi susiję puslapiai buvo ištrinti iš duomenų bazės.',
	'GroupsAdd'					=> 'Pridėti naują grupę',
	'GroupsRename'				=> 'Pervadinti grupę %1 į',
	'GroupsRenameInfo'			=> '* Pastaba: pakeitimas turės įtakos visiems puslapiams, priskirtiems tai grupei.',
	'GroupsDelete'				=> 'Ar tikrai norite pašalinti grupę %1?',
	'GroupsDeleteInfo'			=> '* Pastaba: pakeitimas turės įtakos visiems nariams, priskirtiems tai grupei.',
	'GroupsIsSystem'			=> 'Grupa %1 priklauso sistemai ir negali būti pašalinta.',
	'GroupsStoreButton'			=> 'Išsaugoti grupes',
	'GroupsEditInfo'			=> 'Norėdami redaguoti grupių sąrašą, pasirinkite radijo mygtuką.',

	'GroupAddMember'			=> 'Pridėti narį',
	'GroupRemoveMember'			=> 'Pašalinti narį',
	'GroupAddNew'				=> 'Pridėti grupę',
	'GroupEdit'					=> 'Redaguoti grupę',
	'GroupDelete'				=> 'Pašalinti grupę',

	'MembersAddNew'				=> 'Pridėti naują narį',
	'MembersAdded'				=> 'Naujas narys sėkmingai pridėtas į grupę.',
	'MembersRemove'				=> 'Ar tikrai norite pašalinti narį %1?',
	'MembersRemoved'			=> 'Narys buvo pašalintas iš grupės.',

	// Statistics module
	'DbStatSection'				=> 'Duomenų bazės statistika',
	'DbTable'					=> 'Lentelė',
	'DbRecords'					=> 'Įrašai',
	'DbSize'					=> 'Dydis',
	'DbIndex'					=> 'Indeksas',
	'DbTotal'					=> 'Iš viso',

	'FileStatSection'			=> 'Failų sistemos statistika',
	'FileFolder'				=> 'Aplankas',
	'FileFiles'					=> 'Failai',
	'FileSize'					=> 'Dydis',
	'FileTotal'					=> 'Iš viso',

	// Sysinfo module
	'SysInfo'					=> 'Versijos informacija:',
	'SysParameter'				=> 'Parametras',
	'SysValues'					=> 'Reikšmės',

	'WackoVersion'				=> 'WackoWiki',
	'LastWackoUpdate'			=> 'Paskutinis atnaujinimas',
	'ServerOS'					=> 'OS',
	'ServerName'				=> 'Serverio pavadinimas',
	'WebServer'					=> 'Web serveris',
	'HttpProtocol'				=> 'HTTP protokolas',
	'DbVersion'					=> 'Duomenų bazė',
	'SqlModesGlobal'			=> 'Visuotiniai SQL režimai',
	'SqlModesSession'			=> 'Sesijos SQL režimai',
	'IcuVersion'				=> 'ICU',
	'PhpVersion'				=> 'PHP',
	'MemoryLimit'				=> 'Atmintis',
	'UploadFilesizeMax'			=> 'Didžiausias įkeliamo failo dydis',
	'PostMaxSize'				=> 'Didžiausias POST dydis',
	'MaxExecutionTime'			=> 'Didžiausias vykdymo laikas',
	'SessionPath'				=> 'Sesijos kelias',
	'PhpDefaultCharset'			=> 'PHP numatytoji simbolių rinkų',
	'GZipCompression'			=> 'GZip suspaudimas',
	'PhpExtensions'				=> 'PHP plėtiniai',
	'ApacheModules'				=> 'Apache moduliai',

	// DB repair module
	'DbRepairSection'			=> 'Duomenų bazės taisymas',
	'DbRepair'					=> 'Taisyti duomenų bazę',
	'DbRepairInfo'				=> 'Šis scenarijus gali automatiškai ieškoti kai kurių įprastų duomenų bazės problemų ir jas taisyti. Taisymas gali užtrukti, todėl būkite kantrūs.',

	'DbOptimizeRepairSection'	=> 'Duomenų bazės taisymas ir optimizavimas',
	'DbOptimizeRepair'			=> 'Taisyti ir optimizuoti duomenų bazę',
	'DbOptimizeRepairInfo'		=> 'Šis scenarijus taip pat gali bandyti optimizuoti duomenų bazę. Tai tam tikrais atvejais pagerina veikimą. Duomenų bazės taisymas ir optimizavimas gali užtrukti ilgai, o optimizuojant duomenų bazė bus užrakinta.',

	'TableOk'					=> 'Lentelė %1 yra tinkama.',
	'TableNotOk'				=> 'Lentelė %1 nėra tinkama. Ji praneša apie šią klaidą: %2. Šis scenarijus bandys sutaisyti šią lentelę&hellip;',
	'TableRepaired'				=> 'Lentelė %1 sėkmingai sutaisyta.',
	'TableRepairFailed'			=> 'Nepavyko sutaisyti lentelės %1. <br>Klaida: %2',
	'TableAlreadyOptimized'		=> 'Lentelė %1 jau optimizuota.',
	'TableOptimized'			=> 'Lentelė %1 sėkmingai optimizuota.',
	'TableOptimizeFailed'		=> 'Nepavyko optimizuoti lentelės %1. <br>Klaida: %2',
	'TableNotRepaired'			=> 'Kai kurių duomenų bazės problemų nepavyko sutaisyti.',
	'RepairsComplete'			=> 'Taisymai baigti',

	// Inconsistencies module
	'InconsistenciesInfo'		=> 'Rodyti ir ištaisyti nesutapimus, ištrinti arba priskirti pamestus įrašus naujam vartotojui / reikšmei.',
	'Inconsistencies'			=> 'Nesutapimai',
	'CheckDatabase'				=> 'Duomenų bazė',
	'CheckDatabaseInfo'			=> 'Tikrina, ar duomenų bazėje nėra įrašų nesutapimų.',
	'CheckFiles'				=> 'Failai',
	'CheckFilesInfo'			=> 'Tikrina, ar nėra apleistų failų — failų, kuriems failų lentelėje neliko nė vienos nuorodos.',
	'Records'					=> 'Įrašai',
	'InconsistenciesNone'		=> 'Duomenų nesutapimų nerasta.',
	'InconsistenciesDone'		=> 'Duomenų nesutapimai išspręsti.',
	'InconsistenciesRemoved'	=> 'Nesutapimai pašalinti',
	'Check'						=> 'Tikrinti',
	'Solve'						=> 'Spręsti',

	// Bad Behaviour module
	'BbInfo'					=> 'Aptinka ir blokuoja nepageidaujamus prieigos prie svetainės, neleidžia automatizuotų šlamšto robotų prisijungti.<br>Daugiau informacijos rasite %1 puslapyje.',
	'BbEnable'					=> 'Įjungti Bad Behaviour:',
	'BbEnableInfo'				=> 'Visus kitus nustatymus galite keisti konfigūracijos aplanke %1.',
	'BbStats'					=> 'Bad Behaviour per pastarąsias 7 dienas blokavo %1 prieigos bandymų.',

	'BbSummary'					=> 'Santrauka',
	'BbLog'						=> 'Žurnalas',
	'BbSettings'				=> 'Nustatymai',
	'BbWhitelist'				=> 'Baltasis sąrašas',

	// --> Log
	'BbHits'					=> 'Pasitikimai',
	'BbRecordsFiltered'			=> 'Rodoma %1 iš %2 įrašų, filtruota pagal',
	'BbStatus'					=> 'Būsena',
	'BbBlocked'					=> 'Užblokuota',
	'BbPermitted'				=> 'Leista',
	'BbIp'						=> 'IP',
	'BbGetPost'					=> 'GET/POST',
	'BbUri'						=> 'URI',
	'BbRecordsAll'				=> 'Rodoma visi %1 įrašai',
	'BbShow'					=> 'Rodyti',
	'BbIpDateStatus'			=> 'IP / data / būsena',
	'BbHeaders'					=> 'Antraštės',
	'BbEntity'					=> 'Subjektas',

	'BbSearchPlaceholder'        => 'Ieškoti UA, URI, IP, host, support_key, status…',
	'BbFilterAnyCategory'        => 'Bet kuri kategorija',
	'BbFilterAnyMethod'          => 'Bet koks metodas',
	'BbFilterAnyStatus'          => 'Bet kokia būsena',
	'BbFilterBlockedOnly'        => 'Tik užblokuoti',
	'BbFilterPermittedOnly'      => 'Tik leisti',
	'BbFilterApply'              => 'Taikyti',
	'BbFilterClear'              => 'Išvalyti filtrus',
	'BbChipSearch'               => 'Ieškoti',
	'BbChipCategory'             => 'Kategorija',
	'BbChipMethod'               => 'Metodas',
	'BbChipStatus'               => 'Būsena',
	'BbChipRemove'               => 'Pašalinti šį filtrą',
	'BbFilterByCategory'         => 'Filtruoti pagal šią kategoriją',
	'BbSearchBySupportKey'       => 'Ieškoti pagal šį pagalbos raktą',

	// === Check flag (operator-marked records, exempt from autodelete) ===
	'BbFilterAnyCheck'         => 'Bet kokia tikrinimo būsena',
	'BbFilterCheckedOnly'      => 'Tik patikrinti',
	'BbFilterUncheckedOnly'    => 'Tik nepatikrinti',
	'BbChipCheck'              => 'Tikrinimo būsena',
	'BbChecked'                => 'patikrinta',
	'BbUnchecked'              => 'nepatikrinta',
	'BbActionCheck'            => 'patikrinti',
	'BbActionUncheck'          => 'atžymėti patikrinimą',
	'BbRowChecked'             => 'Žurnalo įrašas pažymėtas kaip patikrintas',
	'BbRowUnchecked'           => 'Žurnalo įrašo patikrinimo žyma panaikinta',
	'BbRowCheckedHint'         => 'Šis įrašas yra patikrintas — nebus automatiškai valomas',
	'BbRowUncheckedHint'       => 'Pažymėkite šį įrašą, kad jis būtų išsaugotas automatinio valymo metu',
	'BbBulkCheckSelected'      => 'Pažymėti kaip patikrinta',
	'BbBulkUncheckSelected'    => 'Atžymėti patikrinimą',
	'BbBulkChecked'            => '%1 įrašų pažymėta kaip patikrinti',
	'BbBulkUnchecked'          => 'Atžymėti %1 įrašų',

	// --> Whitelist
	'BbOptionsSaved'			=> 'Parinktys išsaugotos.',
	'BbWhitelistHint'			=> 'Neprotingas baltasis sąrašas PRIEŠ jus atidarys šlamštui arba visai neleis Bad Behaviour veikti! NEĮTRAUKITE Į BALTĄJĮ SĄRAŠĄ, jei nesate 100 % ĮTIKINTI, kad tai reikia.',
	'BbIpAddress'				=> 'IP adresas',
	'BbIpAddressInfo'			=> 'IP adresai arba CIDR formato adresų diapazonai, kuriuos reikia įtraukti į baltąjį sąrašą (po vieną eilutėje)',
	'BbUrl'						=> 'URL',
	'BbUrlInfo'					=> 'URL fragmentai, prasidedantys simboliu / po Jūsų svetainės pagrindinio kompiuterio vardo (po vieną eilutėje)',
	'BbUserAgent'				=> 'User Agent',
	'BbUserAgentInfo'			=> 'User agent eilutės, kurios reikia įtraukti į baltąjį sąrašą (po vieną eilutėje)',

	// --> Settings
	'BbSettingsUpdated'			=> 'Atnaujinti Bad Behaviour nustatymai',
	'BbLogRequest'				=> 'Registruojama HTTP užklausa',
	'BbLogVerbose'				=> 'Išsami',
	'BbLogNormal'				=> 'Normalus (rekomenduojama)',
	'BbLogOff'					=> 'Neregistruoti (nerekomenduojama)',
	'BbSecurity'				=> 'Saugumas',
	'BbStrict'					=> 'Griežtas tikrinimas',
	'BbStrictInfo'				=> 'blokuoja daugiau šlamšto, bet gali užblokuoti ir kai kuriuos žmones',
	'BbOffsiteForms'			=> 'Leisti formų pildymą iš kitų svetainių',
	'BbOffsiteFormsInfo'		=> 'būtina OpenID; padidina gaunamą šlamštą',
	'BbHttpbl'					=> 'http:BL',
	'BbHttpblInfo'				=> 'Norėdami naudoti Bad Behaviour http:BL funkcijas, turite turėti %1',
	'BbHttpblKey'				=> 'http:BL prieigos raktas',
	'BbHttpblThreat'			=> 'Mažiausias grėsmės lygis (rekomenduojama 25)',
	'BbHttpblMaxage'			=> 'Didžiausias duomenų amžius (rekomenduojama 30)',
	'BbReverseProxy'			=> 'Atgalinis tarpinis serveris / apkrovos balansuotojas',
	'BbReverseProxyInfo'		=> 'Jei naudojate Bad Behaviour už atgalinio tarpinio serverio, apkrovos balansuotojo, HTTP spartintuvo, turinio talpinio ar panašios technologijos, įjunkite atgalinio tarpinio serverio parinktį.<br>Jei tarp Jūsų serverio ir viešojo interneto yra dviejų ar daugiau atgalinių tarpinių serverių, turite nurodyti <em>visus</em> IP adresų diapazonus (CIDR formatu) visų savo tarpinių serverių, apkrovos balansuotojų ir pan. Priešingu atveju Bad Behaviour gali nepavykti nustatyti tikrojo kliento IP adreso.<br>Be to, Jūsų atgaliniai tarpiniai serveriai turi nustatyti interneto kliento, kurio užklausą gavo, IP adresą HTTP antraštėje. Jei nenurodysite antraštės, bus naudojama %1. Dauguma tarpinių serverių jau palaiko X-Forwarded-For, todėl turėtumėte tik įsitikinti, kad jis įjungtas Jūsų tarpiniuose serveriuose. Kitos dažnai naudojamos antraščių pavadinimai yra %2 ir %3.',
	'BbReverseProxyEnable'		=> 'Įjungti atgalinį tarpinį serverį',
	'BbReverseProxyHeader'		=> 'Antraštė, kurioje yra interneto kliento IP adresas',
	'BbReverseProxyAddresses'	=> 'IP adresai arba CIDR formato adresų diapazonai Jūsų tarpiniams serveriams (po vieną eilutėje)',

	'BbBehavioral'           => 'Elgsenos analizė',
	'BbEnableBehavioral'     => 'Įjungti elgsenos analizę (anomalijų dažnis, besikeičiantis UA / IP)',
	'BbEnableBehavioralInfo' => 'Seka užklausų šablonus pagal sesiją. Saugu laikyti įjungtą.',
	'BbEnableFingerprinting' => 'Įjungti TLS / HTTP / 2 pirštų atspaudų sudarymą (JA3, H2, antraščių eilės tvarka)',
	'BbEnableFingerprintingInfo' => 'Blokuoja tik žinomas blogas pirštų atspaudus. Reikia enable_fingerprinting=true. Senose naršyklėse / tarpiniuose serveriuose gali sukelti klaidų teiginių.',
	'BbInspectJson'          => 'Tikrinti JSON užklausų kūnus, ar juose nėra atakų',
	'BbInspectJsonInfo'      => 'ĮSPĖJIMAS: sugriautų AJAX / JSON API (wiki žymos, kodo fragmentai sukels klaidų teiginius). Palikite IŠJUNGTĄ.',
	'BbInspectMultipart'     => 'Tikrinti multipart / form-data kūnus, ar juose nėra atakų',
	'BbInspectMultipartInfo' => 'ĮSPĖJIMAS: sugriautų failų įkėlimą. Palikite IŠJUNGTĄ.',

	'BbEnableClientHints'      => 'Įjungti Client Hints patikrinimą',
	'BbEnableClientHintsInfo'  => 'Tikrina Sec-CH-UA antraštes pagal User-Agent, kad aptiktų suklastotas naršyklės (Chrome 89+).',
	'BbEnableAgentic'          => 'Įjungti agentų elgsenos aptikimą',
	'BbEnableAgenticInfo'      => 'Aptinka AI agentų šablonus: pirma mąstyti, tada imti, nelinijinė naršyba, tikslus taikymas.',
	'BbStrictSearchEngines'    => 'Griežtas paieškos variklių tikrinimas',
	'BbStrictSearchEnginesInfo' => 'Taiko griežtesnius patikrinimus nepatikrintiems paieškos variklių robotams (Googlebot, Bingbot, …), prieš leidžiant jiems patekti.',
	'BbEnableDynamicIp'        => 'Įjungti dinaminių IP diapazonų atsiėmimą',
	'BbEnableDynamicIpInfo'    => 'Atsiima oficialius IP diapazonus iš Google, Bing, OpenAI, Anthropic, Apple ir kt. (talpinama 24 val., atsarginė kopija 7 dienos).',

	'BbAiCrawlers'           => 'AI robotų valdymas',
	'BbBlockUnverifiedAi'    => 'Blokuoti nepatikrintus AI robotus',
	'BbBlockUnverifiedAiInfo' => 'Blokuoja AI robotus, kurie nepavyksta patikrinti pagal DNS / IP (suklastoti robotai).',
	'BbStrictAi'             => 'Griežtas AI režimas (blokuoja net patikrintus neleistinus AI)',
	'BbStrictAiInfo'         => 'Blokuoja VISUS AI robotus, kurių nėra leidimo sąraše, net ir patikrintus.',
	'BbAllowedAiCrawlers'    => 'Leidžiami AI robotų raktai (po vieną eilutėje)',
	'BbAllowedAiCrawlersInfo' => 'Raktai: GPTBot, ClaudeBot, Google-Extended, PerplexityBot, Meta-ExternalAgent, Applebot-Extended, CCBot, ia_archiver',

	'BbDnsbl'                => 'DNSBL / http:BL',
	'BbDnsblEnabled'         => 'Įjungti DNSBL patikras',
	'BbDnsblLists'           => 'DNSBL sąrašai (po vieną eilutėje)',
	'BbDnsblListsInfo'       => 'Numatytoji reikšmė: zen.spamhaus.org, bl.spamcop.net',

	'BbRateLimits'           => 'Dažio ribojimas',
	'BbRateLimitEnabled'     => 'Įjungti dažio ribojimą',
	'BbRateGlobalRequests'   => 'Visuotinų užklausų skaičius per langą',
	'BbRateGlobalWindow'     => 'Visuotinis langas (sekundės)',
	'BbRatePerMinuteRequests'=> 'Užklausų skaičius per minutę',
	'BbRatePerMinuteWindow'  => 'Minutės langas (sekundės)',
	'BbRatePostRequests'     => 'POST užklausų skaičius per langą',
	'BbRatePostWindow'       => 'POST langas (sekundės)',
	'BbRateLoginRequests'    => 'Prisijungimo užklausų skaičius per langą',
	'BbRateLoginWindow'      => 'Prisijungimo langas (sekundės)',

	'BbChallenge'            => 'Iššaukimo sistema',
	'BbChallengeEnabled'     => 'Įjungti iššaukimus',
	'BbChallengeProvider'    => 'Iššaukimo teikėjas',
	'BbChallengeSiteKey'     => 'Svetainės raktas',
	'BbChallengeSecretKey'   => 'Slaptas raktas',
	'BbRecaptchaMinScore'    => 'reCAPTCHA v3 mažiausias įvertis',

	'BbPerformance'          => 'Veikimas',
	'BbSkipExtensions'       => 'Ignoruojami plėtiniai (po vieną eilutėje)',
	'BbSkipPaths'            => 'Ignoruojami kelio prefiksai (po vieną eilutėje)',

	'BbGeoip'                => 'GeoIP / ASN blokavimas',
	'BbGeoipEnabled'         => 'Įjungti GeoIP paiešką',
	'BbGeoipDbPath'          => 'MaxMind DB kelias',
	'BbBlockedCountries'     => 'Blokuojamos šalys (ISO kodai, po vieną eilutėje)',
	'BbBlockedAsns'          => 'Blokuojami ASN (po vieną eilutėje)',

	'BbBlockPage'                  => 'Blokavimo puslapis',
	'BbShowDetailedBlockPage'      => 'Rodyti išsamesnį blokavimo puslapį',
	'BbShowDetailedBlockPageInfo'  => 'Blokavimo puslapyje rodyti priežastį, užklausos URI ir techninį pagalbos raktą. Rekomenduojama produkcijoje.',
	'BbShowContactInfo'            => 'Rodyti kontaktinius duomenis blokavimo puslapyje',
	'BbShowContactInfoInfo'        => 'Blokavimo puslapyje rodyti administratoriaus el. paštą (tik veikia, kai įjungtas išsamesnis blokavimo puslapis).',
	'BbSettingsSaveFailed'         => 'Nepavyko išsaugoti Bad Behaviour nustatymų',

	// === Basic section ===
	'BbBasicSection'      => 'Pagrindiniai nustatymai',
	'BbAdvancedSection'   => 'Išplėstiniai nustatymai',
	'BbAdvancedHint'      => 'Daugumai operatorių nereikėtų šių keisti.',

	// === Basic knobs ===
	'BbPreset'            => 'Robotų nuostata',
	'BbPresetInfo'        => 'Kurie robotai atpažįstami. „minimal“ (numatytoji) – greičiausia; „full“ – išsamiausia.',
	'BbStrictness'        => 'Blokavimo griežtumas',
	'BbStrictnessInfo'    => 'tik stebėjimo režimas registruoja, bet nieko neužblokuoja; normalus blokuoja patikrintus užpuolikus; griežtas blokuoja agresyviai.',
	'BbLoggingMode'       => 'Registravimas',
	'BbLoggingModeInfo'   => 'Normalus (rekomenduojama), išsami (registruoja kiekvieną užklausą), išjungtas',
	'BbLogModeNormal'     => 'Normalus',
	'BbLogModeVerbose'    => 'Išsami',
	'BbLogModeOff'        => 'Išjungtas',
	'BbBehindProxy'       => 'Svetainė yra už atgalinio tarpinio serverio arba CDN',
	'BbBehindProxyInfo'   => 'Įjunkite, jei svetainė yra už Cloudflare, AWS, GCP, Fastly ir kt. Turite pridėti tarpinio serverio IP diapazonus skiltyje Išplėstiniai — be jų negalima nustatyti tikrųjų klientų IP adresų.',

	// === Advanced section headers ===
	'BbAdvCore'           => 'Pagrindinis',
	'BbAdvReverseProxy'   => 'Atgalinis tarpinis serveris',
	'BbAdvAiCrawlers'     => 'AI robotai',
	'BbAdvBotCategories'  => 'Robotų kategorijos',
	'BbAdvDnsVerification'=> 'DNS patikra',
	'BbAdvRateLimits'     => 'Dažio ribojimas',
	'BbAdvHeadDetection'  => 'HEAD užklausų aptikimas',
	'BbAdvAssetScraping'  => 'Išteklių nusavinimo aptikimas',
	'BbAdvDynamicIp'      => 'Dinaminiai IP diapazonai',
	'BbAdvOnDemandRefresh'=> 'IP atnaujinimas pagal poreikį',
	'BbAdvHttpbl'         => 'Project Honeypot http:BL',
	'BbAdvDnsbl'          => 'DNSBL',
	'BbAdvChallenge'      => 'Iššaukimas / CAPTCHA',
	'BbAdvPerformance'    => 'Veikimas',
	'BbAdvGeoip'          => 'GeoIP / ASN blokavimas',
	'BbAdvFingerprints'   => 'TLS / HTTP / 2 pirštų atspaudai',
	'BbAdvCustomRules'    => 'Pasirinktinės taisyklės',
	'BbAdvBlockPage'      => 'Blokavimo puslapis',

	// === on_demand_ip_refresh cloud providers ===
	'BbCloudProviderAws'        => 'AWS',
	'BbCloudProviderCloudflare' => 'Cloudflare',
	'BbCloudProviderFastly'     => 'Fastly',
	'BbCloudProviderGcp'        => 'Google Cloud',
	'BbCloudProvidersInfo'      => 'Apriboti atnaujinimą pagal poreikį tam tikriems teikėjams. Tuščia reikšmė = visi keturi.',

	// === Log retention ===
	'BbAdvLogRetention'              => 'Žurnalo saugojimo laikotarpis',
	'BbLogRetentionEnabled'          => 'Įjungti automatinį žurnalo valymą',
	'BbLogRetentionEnabledInfo'      => 'Periodiškai ištrinti žurnalo eilutes, senesnes nei saugojimo laikotarpis. Rekomenduojama svetainėms, kurios neturi prieigos prie cron.',
	'BbLogRetentionMaxAgeDays'       => 'Saugojimo laikotarpis (dienos)',
	'BbLogRetentionMaxAgeDaysInfo'   => 'Eilutės, senesnes nei ši riba, ištrinamos. Numatytoji reikšmė: 7. Dažnos reikšmės: 7, 14, 30, 90.',
	'BbLogRetentionMaxRows'          => 'Didžiausias eilučių skaičius (0 = be ribojimo)',
	'BbLogRetentionMaxRowsInfo'      => 'Jei nustatyta, seniausios eilutės ištrinamos kaskart, kai lentelė viršiją šį dydį, neatsižvelgiant į amžių. Naudinga intensyvaus srauto svetainėms.',
	'BbLogRetentionProbability'       => 'Tikimybės vardiklis (1 iš N)',
	'BbLogRetentionProbabilityInfo'   => '1 iš N užklausų patikrina senumo sąlygą. Didesnė reikšmė = mažesnė duomenų bazės apkrova. Numatytoji reikšmė: 1000.',
	'BbLogRetentionMinInterval'      => 'Minimalus intervalas tarp valymų (sekundės)',
	'BbLogRetentionMinIntervalInfo'  => 'Fiksuota žemiausia valymo dažnio riba. Numatytoji reikšmė: 21600 (6 val.).',
	'BbLogRetentionLockTtl'          => 'Valymo užrakto TTL (sekundės)',
	'BbLogRetentionLockTtlInfo'      => 'Kiek laiko laikomas valymo mutex. Numatytoji reikšmė: 600 (10 min.).',

	// === misc new fields ===
	'BbDnsVerificationEnabled'  => 'Įjungti DNS patikrą',
	'BbDnsVerificationInfo'     => 'Tikrina robotų deklaracijas (pvz. Googlebot) atgaline DNS paieška. Aptinka suklastotus robotus.',
	'BbDnsTimeoutMs'            => 'DNS paieškos skirtasis laikas (ms)',
	'BbDnsPositiveTtl'          => 'Teigiamojo talpinimo TTL (sekundės)',
	'BbDnsNegativeTtl'          => 'Negatyviojo talpinimo TTL (sekundės)',
	'BbDnsRequireForward'       => 'Reikalauti tiesioginio patvirtinimo (PTR ir A įrašo sutapimas)',
	'BbDnsRequireForwardInfo'   => 'Aptinka PTR klastotę, bet prideda delsimo ir IPv6 klaidingų teiginių riziką.',

	'BbHeadRefererExemptPaths'  => 'HEAD išimties keliai (po vieną eilutėje)',
	'BbHeadRefererExemptInfo'   => 'Keliai, kuriuose HEAD be Referer yra leistinas (pvz. /api/, /wp-json/).',

	'BbAssetExtensionsLabel'    => 'Saugomi išteklių plėtinys (po vieną eilutėje)',
	'BbAssetExtensionsInfo'     => 'Failų tipai, stebimi dėl tiesioginio nusavinimo be puslapio įkėlimo.',

	'BbOnDemandBotIds'          => 'Atnaujinami robotų ID (tuščia reikšmė = visi)',
	'BbOnDemandBotIdsInfo'      => 'Apribokite atnaujinimą tam tikrais robotais. Palikite tuščią, kad būtų atnaujinti visi registruoti robotai.',
	'BbOnDemandProbability'     => 'Tikimybės vardiklis (1 iš N)',
	'BbOnDemandMinAge'          => 'Minimalus talpinimo amžius (sekundės)',
	'BbOnDemandLockTtl'         => 'Užrakto TTL (sekundės)',
	'BbOnDemandCacheTtl'        => 'Talpinimo TTL (sekundės)',
	'BbOnDemandFeedTimeout'     => 'Srautų atsiėmimo skirtasis laikas (sekundės)',

	'BbDynamicIpTtl'            => 'Talpinimo TTL (sekundės)',
	'BbDynamicIpFeeds'          => 'Atnaujinami srautai (po vieną eilutėje)',

	// === Time-window selector / dashboards ===
	'BbLastSeen'             => 'Paskutinį kartą matytas',
	'BbSeverity'             => 'Sunkumas',
	'BbStatusBreakdown'      => 'Būsenos suvestinis',
	'BbBotBreakdown'         => 'Robotų suvestinis',
	'BbTopBlocked'           => 'Dažniausiai užblokuoti IP',
	'BbGeoSummary'           => 'Geografinė santrauka',
	'BbCountry'              => 'Šalis',
	'BbAsn'                  => 'ASN',
	'BbVerifiedPct'          => 'Patikrinta %',
	'BbNoData'               => 'Nėra duomenų pasirinktame laikotarpyje',
	'BbCategory'             => 'Kategorija',
	'BbResponseTime'         => 'Atsako laikas',
	'BbDateCol'              => 'Laikas / IP / būsena',
	'BbSelectRow'            => 'Pasirinkti eilutę',

	// === Active-filter chips ===
	'BbChipSlow'             => 'Tik lėti',
	'BbChipDate'             => 'Dienų diapazonas',
	'BbChipResolved'         => 'Išspręsta',
	'BbChipStatusCode' => 'Būsenos kodas',
	'BbChipIp'         => 'IP',
	'BbChipUa'         => 'UA',
	'BbChipUri'        => 'URI',
	'BbChipJa3'        => 'JA3',
	'BbChipAsn'        => 'ASN',
	'BbChipCountry'    => 'Šalis',

	// === Manage view additions ===
	'BbViewHeaders'          => 'Rodyti antraštes',
	'BbViewBody'             => 'Rodyti kūną',
	'BbViewContentLabel'     => 'Turinys',
	'BbViewModeFull'         => 'Visas (rodomas visada)',
	'BbViewModeTeaser'       => 'Santrauka (spustelėkite, kad išplėstumėte)',
	'BbViewModeHidden'       => 'Slėptas (rodomas pagal poreikį)',
	'BbHide'                 => 'slėpti',
	'BbChars'                => 'simboliai',

	// === Custom rules ===
	'BbCustomRules'                => 'Pasirinktinės taisyklės',
	'BbCustomRulesLabel'           => 'Pasirinktinės taisyklės (po vienas JSON objektas eilutėje)',
	'BbCustomRulesInfo'            => 'Kiekviena eilutė yra JSON objektas su raktais: type (ip|ua_regex|ua_contains|asn|country|header), value, action (allow|block|challenge|log) ir id. Pavyzdys: {"type":"ua_regex","value":"/Googlebot/i","action":"log","id":"audit_googlebot"}',

	// === Body scan ===
	'BbBodyScanSkipFields'         => 'Kūno tikrinimo praleidžiami laukai',
	'BbBodyScanSkipFieldsInfo'     => 'Po vienas lauko pavadinimas eilutėje. Nurodyti laukai praleidžiami tikrinant SQL / XSS kūną.',

	// === Advanced filters ===
	'BbAdvancedFilters'     => 'Išplėstiniai filtrai',
	'BbDateFrom'            => 'Nuo',
	'BbDateTo'              => 'Iki',
	'BbJa3'                 => 'JA3 maišas',
	'BbSlowOnly'            => 'Tik lėtos užklausos (>1 s)',

	// === Resolved workflow ===
	'BbResolvedActive'      => 'Tik aktyvios',
	'BbResolvedOnly'        => 'Tik išspręstos',
	'BbResolvedAll'         => 'Aktyvios + išspręstos',
	'BbResolved'            => 'išspręsta',
	'BbActionResolve'       => 'pažymėti kaip išspręsta',
	'BbActionUnresolve'     => 'atžymėti kaip išspręsta',
	'BbRowResolved'         => 'Žurnalo įrašas pažymėtas kaip išspręstas',
	'BbRowUnresolved'       => 'Žurnalo įrašas pažymėtas kaip neišspręstas',

	// === Bulk actions ===
	'BbBulkDeleteSelected'      => 'Ištrinti pasirinktus',
	'BbBulkWhitelistSelected'   => 'Įtraukti IP į baltąjį sąrašą',
	'BbBulkResolveSelected'     => 'Pažymėti kaip išspręstą',
	'BbBulkUnresolveSelected'   => 'Pažymėti kaip neišspręstą',
	'BbBulkHint'                => 'Pirmiausia pažymėkite eilutes, tada spustelėkite veiksmą.',
	'BbNoItemsSelected'         => 'Nepasirinkta jokių elementų',
	'BbBulkDeleted'             => 'Ištrinti %1 žurnalo įrašų',
	'BbBulkWhitelisted'         => 'Į baltąjį sąrašą pridėta %1 IP adresų',
	'BbBulkResolved'            => '%1 įrašų pažymėta kaip išspręsti',
	'BbBulkUnresolved'          => '%1 įrašų pažymėta kaip neišspręsti',
	'BbMarkAll'                 => 'Pažymėti visas šio puslapio eilutes',
	'BbMarkNone'                => 'Atžymėti visas eilutes',

	'BbBulkFailed'              => 'Nepavyko atnaujinti pasirinktų eilučių. Patikrinkite duomenų bazę arba bandykite dar kartą.',
	'BbBulkWhitelistedNone'     => 'Naujų IP adresų nepridėta — visi pasirinkti IP adresai jau buvo baltajame sąraše.',

	// === Verified badge ===
	'BbVerified'             => 'patikrinta',
	'BbUnverified'           => 'nepatikrinta',

	// === ResultCode enum mapping (BbStatus_<code>) ===
	'BbStatus_allowed'                    => 'Užklausa leista',
	'BbStatus_blocked.bot'                => 'Užblokuotas žinomas robotas',
	'BbStatus_blocked.ai_crawler'         => 'Užblokuotas AI robotas',
	'BbStatus_blocked.seo_crawler'        => 'Užblokuotas SEO robotas',
	'BbStatus_blocked.malicious_ua'       => 'Žalingas User-Agent',
	'BbStatus_blocked.attack_pattern'     => 'Aptikta atakos apkrova',
	'BbStatus_blocked.dnsbl'              => 'DNSBL atitiktis',
	'BbStatus_blocked.httpbl'             => 'http:BL atitiktis',
	'BbStatus_blocked.behavioral'         => 'Elgsenos anomalija',
	'BbStatus_blocked.fingerprint'        => 'Blogas piršto atspaudas',
	'BbStatus_blocked.rate_limit'         => 'Viršytas dažio limitas',
	'BbStatus_blocked.custom_rule'        => 'Pasirinktinės taisyklės atitiktis',
	'BbStatus_blocked.geoip'              => 'GeoIP blokavimas',
	'BbStatus_blocked.residential_proxy'  => 'Užblokuotas namų tarpinis serveris',
	'BbStatus_challenge.required'         => 'Reikalingas iššaukimas',
	'BbStatus_challenge.failed'           => 'Iššaukimas nepavyko',
	'BbStatus_error.internal'             => 'Vidinė klaida',
	'BbStatus_error.configuration'        => 'Konfigūracijos klaida',

	// === Time-window tabs ===
	'BbWindow24h' => 'Paskutinės 24 valandos',
	'BbWindow7d'  => 'Paskutinės 7 dienos',
	'BbWindow30d' => 'Paskutinės 30 dienų',
	'BbWindowAll' => 'Visas laikotarpis',

	// === Preset dropdown ===
	'BbPresetMinimal'        => 'Minimalus (numatytoji reikšmė)',
	'BbPresetFull'           => 'Visas',
	'BbPresetVerifiedOnly'   => 'Tik patikrinti',
	'BbPresetNoAi'           => 'Be AI',
	'BbPresetNoSeo'          => 'Be SEO',
	'BbPresetEuOnly'         => 'Tik ES',
	'BbPresetHumanOnly'      => 'Tik žmonės',
	'BbPresetCustom'         => 'Pasirinktinis',

	// === Strictness dropdown ===
	'BbStrictnessMonitorOnly' => 'Tik stebėjimas',
	'BbStrictnessNormal'      => 'Normalus',
	'BbStrictnessStrict'      => 'Griežtas',

	// === Challenge provider dropdown ===
	'BbChallengeProviderBuiltin'   => 'Integruotas (PoW)',
	'BbChallengeProviderHcaptcha'  => 'hCaptcha',
	'BbChallengeProviderRecaptcha' => 'reCAPTCHA v3',
	'BbChallengeProviderTurnstile' => 'Cloudflare Turnstile',

	// === Head Request Detection (newly translated form labels) ===
	'BbEnableHeadRequest'        => 'Įjungti HEAD užklausų aptikimą',
	'BbHeadRequireReferer'       => 'Reikalauti Referer antraštės už HEAD užklausų',
	'BbHeadFloodThreshold'       => 'Užplūdimo riba (pagal sesiją)',
	'BbHeadProbeThreshold'       => 'Zondavimo riba (pagal IP / 5 min.)',

	// === Asset Scraping (newly translated form labels) ===
	'BbEnableAssetScraping'        => 'Įjungti išteklių nusavinimo aptikimą',
	'BbAssetNoRefererThreshold'    => 'Ribota be Referer (pagal IP / valandą)',
	'BbAssetOnlySessionThreshold'  => 'Tik išteklių sesijos riba',
	'BbAssetPatternThreshold'      => 'Nuosekliojo šablono riba (pagal IP / 5 min.)',

	// === Dynamic IP Ranges ===
	'BbEnableDynamicIpRanges' => 'Įjungti dinaminius IP diapazonus',

	// === On-demand IP Refresh ===
	'BbEnableOnDemandRefresh'    => 'Įjungti atnaujinimą pagal poreikį',
	'BbOnDemandRefreshInfo'      => 'Atnaujinti IP diapazonų talpinimą užklausų metu. Naudokite, kai neturite prieigos prie cron.',
	'BbOnDemandBotIdsPlaceholder' => 'googlebot, gptbot, claude…',

	// === Fingerprint field labels ===
	'BbFpBadJa3'          => 'Blogas JA3',
	'BbFpBadH2'           => 'Blogas H2',
	'BbFpBotHeaderOrders' => 'Robotų antraščių eilės tvarka',
	'BbFpExpectedJa3'     => 'Tikėtinas JA3',

	// === Bot category list titles + hint ===
	'BbListBlocked'   => 'Užblokuota',
	'BbListChallenge' => 'Iššaukimas (CAPTCHA)',
	'BbListLogOnly'   => 'Tik registravimas (be taikymo)',
	'BbListAllowed'   => 'Aiškiai leista',
	'BbListHint'      => 'Šio sąrašo kategorijoms veiksmas taikomas neatsižvelgiant į kategorijos numatytąją reikšmę.',

	// === Bot category dropdown labels (manage filter) ===
	'BbCatSearchEngine'    => 'Paieškos variklis',
	'BbCatAiCrawler'       => 'AI robotas',
	'BbCatSocialCrawler'   => 'Socialinio tinklo robotas',
	'BbCatSeoCrawler'      => 'SEO robotas',
	'BbCatArchiveCrawler'  => 'Archyvo robotas',
	'BbCatMonitoring'      => 'Stebėsena',
	'BbCatFeedReader'      => 'Srautų skaitytuvas',
	'BbCatShoppingCrawler' => 'Prekybos robotas',
	'BbCatCloudInfra'      => 'Debiesų infrastruktūra',
	'BbCatSecurityScanner' => 'Saugumo skeneris',
	'BbCatResidentialProxy'=> 'Namų tarpinis serveris',
	'BbCatMalicious'       => 'Žalingas',
	'BbCatUnknown'         => 'Nežinomas',

	// === Placeholders ===
	'BbJa3Placeholder' => '32 simbolių maišas',

	// === Summary severity group labels ===
	'BbSevAttackPatterns' => 'Atakos šablonai',
	'BbSevChallenges'     => 'Išsiųsti iššaukimai',
	'BbSevPermitted'      => 'Leista',
	'BbSevErrors'         => 'Klaidos',

	// === Summary table column (was used but missing from set) ===
	'BbCategories' => 'Kategorijos',

	'BbResultBreakdown'    => 'Rezultatų suvestinis',
	'BbBreakdownBlocked'   => 'Užblokuota',
	'BbBreakdownMonitored' => 'Stebima',
	'BbBreakdownAllowed'   => 'Leista',
	'BbViewAllInLog'       => 'Rodyti visus žurnale',
	'BbAllowedHintVerbose' => 'Leidžiamas srautas registruojamas tik įjungus išsamų registravimą. Norėdami matyti, kas praeina, nustatymuose perjunkite logging_mode=verbose.',


// Mail queue operational messages
	'tool_mailqueue' => [
		'name' => 'Pašto eilė',
		'title' => 'Pašto eilės būklė',
	],
	'MailQueueCliHint' => 'Paleiskite %1 per cron arba systemd, kad eilė būtų apdorota. Prieš grįždami prie sinchroninio pristatymo išjunkite naujų pranešimų dėlimą į eilę ir išsiųskite sukauptus pranešimus.',
	'MailQueueAsync' => 'Asinchroninis pristatymas:',
	'MailQueueOldest' => 'Seniausias laukiantis pranešimas (UTC):',
	'MailQueueWorkers' => 'Darbo procesai',
	'MailQueueNoWorkers' => 'Nė vienas darbo procesas dar nepranešė apie vykdymą. Vien eilės gylis neįrodo, kad pristatymas veikia tinkamai.',
	'MailQueueWorker' => 'Darbo procesas',
	'MailQueueStopped' => 'Sustabdyta (UTC)',
	'MailQueueLastResult' => 'Paskutinis rezultatas',
	'MailQueueRecent' => 'Naujausi pranešimai',
	'MailQueueEmpty' => 'Eilė tuščia.',
	'MailQueueAttempts' => 'Bandymai',
	'MailQueueErrorClass' => 'Klaidos klasė',
	'MailQueueRetryNow' => 'Grąžinti į eilę',
	'MailQueueRetryDone' => 'Pranešimas grąžintas į eilę. Iš administravimo skydelio paštas nebuvo siųstas.',
	'MailQueueDeleteDone' => 'Galutinės būsenos pranešimo metaduomenys ištrinti.',
	'MailQueueActionFailed' => 'Eilės veiksmas nepavyko, nes pasikeitė pranešimo būsena arba veiksmas neleidžiamas.',
	'MailQueueEnable' => 'Dėti išsiunčiamą paštą į eilę:',
	'MailQueueEnableInfo' => 'Saugokite išsiunčiamą paštą CLI darbo procesui, užuot jį siuntę lankytojo užklausos metu. Prieš įjungdami šią parinktį paleiskite darbo procesą.',
	'TestEmailQueued' => 'Bandomasis laiškas įdėtas į eilę.<br>Norėdami jį pristatyti, paleiskite pašto eilės darbo procesą.',
	'MassemailQueued' => 'Masinis laiškas įdėtas į eilę',
	'MailQueueDigestInterval' => 'Stebėtojų santraukos intervalas sekundėmis (0 = pristatymas nedelsiant):',
];
