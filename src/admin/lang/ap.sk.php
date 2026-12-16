<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$ap_translation = [

	'CategoryArray'		=> [
		'basics'		=> 'Základné funkcie',
		'preferences'	=> 'Predvoľby',
		'content'		=> 'Obsah',
		'users'			=> 'Používatelia',
		'maintenance'	=> 'Údržba',
		'messages'		=> 'Správy',
		'extension'		=> 'Rozšírenie',
		'database'		=> 'Databáza',
	],

	// Admin panel
	'AdminPanel'				=> 'Ovládací panel administrácie',
	'RecoveryMode'				=> 'Režim obnovy',
	'Authorization'				=> 'Autorizácia',
	'AuthorizationTip'			=> 'Zadajte prosím administratívne heslo (uistite sa, že váš prehliadač povoľuje cookies).',
	'NoRecoveryPassword'		=> 'Administratívne heslo nie je zadané!',
	'NoRecoveryPasswordTip'		=> 'Poznámka: Neprítomnosť administratívneho hesla je hrozbou pre bezpečnosť! Zadajte hash svojho hesla do konfiguračného súboru a spustite program znova.',

	'ApDevNologinBlocked'		=> 'Prístup je zablokovaný: AP_DEV_NOLOGIN je zapnutý v admin.php, ale požiadavka nepochádza z localhost (127.0.0.1, ::1 alebo localhost). Toto je príznak iba pre vývoj a na produkcii musí byť vypnutý. Nastavte <code>AP_DEV_NOLOGIN = 0</code> v admin.php na obnovenie prístupu.',
	'ApDevNologinBlockedLog'	=> '!!! BEZPEČNOSŤ: %1 je zapnutý, ale admin.php bol sprístupnený z adresy, ktorá nie je localhost (%2). Prístup do administratívneho panela bol zablokovaný.',

	'ErrorLoadingModule'		=> 'Chyba pri načítaní administratívneho modulu %1: neexistuje.',

	'ApHomePage'				=> 'Domovská stránka',
	'ApHomePageTip'				=> 'Otvorte domovskú stránku, neukončíte správu systémom',
	'ApLogOut'					=> 'Odhlásiť sa',
	'ApLogOutTip'				=> 'Ukončiť správu systémom',

	'TimeLeft'					=> 'Zostávajúci čas: %1 minút',
	'TimeLeftInfinity'			=> 'Zostávajúci čas: %1 (režim vývojára)',
	'ApVersion'					=> 'verzia',

	'SiteOpen'					=> 'Otvoriť',
	'SiteOpened'				=> 'web otvorený',
	'SiteOpenedTip'				=> 'Web je otvorený',
	'SiteClose'					=> 'Zavrieť',
	'SiteClosed'				=> 'web zatvorený',
	'SiteClosedTip'				=> 'Web je zatvorený',

	'System'					=> 'Systém',

	// Generic
	'Cancel'					=> 'Zrušiť',
	'Add'						=> 'Pridať',
	'Edit'						=> 'Upraviť',
	'Remove'					=> 'Odobrať',
	'Enabled'					=> 'Zapnuté',
	'Disabled'					=> 'Vypnuté',
	'None'						=> 'žiadne',
	'Mandatory'					=> 'Povinné',
	'Admin'						=> 'Administrátor',
	'Min'						=> 'Min.',
	'Max'						=> 'Max.',

	'MiscellaneousSection'		=> 'Ostatné',
	'MainSection'				=> 'Všeobecné možnosti',

	'DirNotWritable'			=> 'Adresár %1 nie je zapisovateľný.',
	'FileNotWritable'			=> 'Súbor %1 nie je zapisovateľný.',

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
		'name'		=> 'Základné',
		'title'		=> 'Základné nastavenia',
	],

	// Config Appearance module
	'config_appearance'		=> [
		'name'		=> 'Vzhľad',
		'title'		=> 'Nastavenia vzhľadu',
	],

	// Config Email module
	'config_email'		=> [
		'name'		=> 'E-mail',
		'title'		=> 'Nastavenia e-mailu',
	],

	// Config Syndication module
	'config_syndication'		=> [
		'name'		=> 'Syndikácia',
		'title'		=> 'Nastavenia syndikácie',
	],

	// Config Filter module
	'config_filter'		=> [
		'name'		=> 'Filtre',
		'title'		=> 'Nastavenia filtrov',
	],

	// Config Formatter module
	'config_formatter'		=> [
		'name'		=> 'Formátovač',
		'title'		=> 'Možnosti formátovania',
	],

	// Config Notifications module
	'config_notifications'		=> [
		'name'		=> 'Notifikácie',
		'title'		=> 'Nastavenia notifikácií',
	],

	// Config Pages module
	'config_pages'		=> [
		'name'		=> 'Stránky',
		'title'		=> 'Stránky a parametre webu',
	],

	// Config Permissions module
	'config_permissions'		=> [
		'name'		=> 'Oprávnenia',
		'title'		=> 'Nastavenia oprávnení',
	],

	// Config Security module
	'config_security'		=> [
		'name'		=> 'Bezpečnosť',
		'title'		=> 'Nastavenia bezpečnostných podsystémov',
	],

	// Config System module
	'config_system'		=> [
		'name'		=> 'Systém',
		'title'		=> 'Možnosti systému',
	],

	// Config Upload module
	'config_upload'		=> [
		'name'		=> 'Nahrávanie',
		'title'		=> 'Nastavenia príloh',
	],

	// Deleted module
	'content_deleted'		=> [
		'name'		=> 'Odstránené',
		'title'		=> 'Nový odstránený obsah',
	],

	// Menu module
	'content_menu'		=> [
		'name'		=> 'Ponuka',
		'title'		=> 'Pridanie, úprava alebo odstránenie položiek predvolenej ponuky',
	],

	// DB Backup module
	'db_backup'		=> [
		'name'		=> 'Záloha',
		'title'		=> 'Zálohovanie údajov',
	],

	// DB Repair module
	'db_repair'		=> [
		'name'		=> 'Oprava',
		'title'		=> 'Oprava a optimalizácia databázy',
	],

	// DB Restore module
	'db_restore'		=> [
		'name'		=> 'Obnovenie',
		'title'		=> 'Obnovenie údajov zo zálohy',
	],

	// Dashboard module
	'main'		=> [
		'name'		=> 'Hlavná ponuka',
		'title'		=> 'Administrácia WackoWiki',
	],

	// Inconsistencies module
	'maint_inconsistencies'		=> [
		'name'		=> 'Nekonzistentnosti',
		'title'		=> 'Oprava nekonzistentných údajov',
	],

	// Data Synchronization module
	'maint_resync'		=> [
		'name'		=> 'Synchronizácia údajov',
		'title'		=> 'Synchronizácia údajov',
	],

	// Mass email module
	'massemail'		=> [
		'name'		=> 'Hromadný e-mail',
		'title'		=> 'Hromadný e-mail',
	],

	// System message module
	'messages'		=> [
		'name'		=> 'Systémová správa',
		'title'		=> 'Systémové správy',
	],

	// System Info module
	'system_info'		=> [
		'name'		=> 'Informácie o systéme',
		'title'		=> 'Informácie o systéme',
	],

	// System log module
	'system_log'		=> [
		'name'		=> 'Systémový záznam',
		'title'		=> 'Záznam udalostí systému',
	],

	// Statistics module
	'system_statistics'		=> [
		'name'		=> 'Štatistiky',
		'title'		=> 'Zobrazenie štatistík',
	],

	// Bad Behaviour module
	'tool_badbehaviour'		=> [
		'name'		=> 'Zlé správanie',
		'title'		=> 'Zlé správanie',
	],

	// Registration Approval module
	'user_approve'		=> [
		'name'		=> 'Schválenie',
		'title'		=> 'Schvaľovanie registrácie používateľov',
	],

	// Groups module
	'user_groups'		=> [
		'name'		=> 'Skupiny',
		'title'		=> 'Správa skupín',
	],

	// User module
	'user_users'		=> [
		'name'		=> 'Používatelia',
		'title'		=> 'Správa používateľov',
	],

	// Main module
	'MainNote'					=> 'Poznámka: Odporúčame dočasne zablokovať prístup na web počas administratívnej údržby.',

	'PurgeSessions'				=> 'Vyčistiť',
	'PurgeSessionsTip'			=> 'Vyčistiť všetky relácie',
	'PurgeSessionsConfirm'		=> 'Naozaj chcete vyčistiť všetky relácie? Všetci používatelia budú odhlásení.',
	'PurgeSessionsExplain'		=> 'Vyčistí všetky relácie. Všetci používatelia budú odhlásení vyprázdnením tabuľky auth_token.',
	'PurgeSessionsDone'			=> 'Relácie boli úspešne vyčistené.',

	// Basic settings
	'BasicSettingsInfo'			=> '',
	'BasicSettingsUpdated'		=> 'Základné nastavenia boli aktualizované',
	'LogBasicSettingsUpdated'	=> 'Základné nastavenia boli aktualizované',

	'SiteName'					=> 'Názov webu:',
	'SiteNameInfo'				=> 'Názov tohto webu. Zobrazuje sa v názve prehliadača, v záhlaví motívu, v e-mailových oznámeniach a pod.',
	'SiteDesc'					=> 'Popis webu:',
	'SiteDescInfo'				=> 'Doplnok k názvu webu, ktorý sa zobrazuje v záhlaví stránok. V niekoľkých slovách vysvetľuje, o čom je tento web.',
	'AdminName'					=> 'Správca webu:',
	'AdminNameInfo'				=> 'Používateľské meno osoby zodpovednej za celkovú podporu webu. Toto meno sa nepoužíva na určovanie oprávnení, ale je žiadúce, aby zodpovedalo menu hlavného správcu webu.',

	'LanguageSection'			=> 'Jazyk',
	'DefaultLanguage'			=> 'Predvolený jazyk:',
	'DefaultLanguageInfo'		=> 'Určuje jazyk správ zobrazovaných neregistrovaným hosťom, ako aj nastavenia lokality.',
	'MultiLanguage'				=> 'Podpora viacerých jazykov:',
	'MultiLanguageInfo'			=> 'Umožní vyberať jazyk pri každej stránke zvlášť.',
	'AllowedLanguages'			=> 'Povolené jazyky:',
	'AllowedLanguagesInfo'		=> 'Odporúčame vybrať iba tie jazyky, ktoré chcete používať, inak budú vybrané všetky jazyky.',

	'CommentSection'			=> 'Komentáre',
	'AllowComments'				=> 'Povoliť komentáre:',
	'AllowCommentsInfo'			=> 'Zapne komentáre pre hostí alebo registrovaných používateľov, alebo ich vypne na celom webe.',
	'SortingComments'			=> 'Zoradenie komentárov:',
	'SortingCommentsInfo'		=> 'Mení poradie, v ktorom sa komentáre stránky zobrazujú, buď s najnovším alebo s najstarším komentárom hore.',
	'CommentsOffset'			=> 'Stránka komentárov:',
	'CommentsOffsetInfo'		=> 'Stránka komentárov, ktorá sa zobrazuje predvolene',

	'ToolbarSection'			=> 'Panel nástrojov',
	'CommentsPanel'				=> 'Panel komentárov:',
	'CommentsPanelInfo'			=> 'Predvolené zobrazenie komentárov v spodnej časti stránky.',
	'FilePanel'					=> 'Panel príloh:',
	'FilePanelInfo'				=> 'Predvolené zobrazenie príloh v spodnej časti stránky.',
	'TagsPanel'					=> 'Panel značiek:',
	'TagsPanelInfo'				=> 'Predvolené zobrazenie panelu značiek v spodnej časti stránky.',

	'NavigationSection'			=> 'Navigácia',
	'ShowPermalink'				=> 'Zobraziť trvalý odkaz:',
	'ShowPermalinkInfo'			=> 'Predvolené zobrazenie trvalého odkazu na aktuálnu verziu stránky.',
	'TocPanel'					=> 'Panel obsahu stránky:',
	'TocPanelInfo'				=> 'Predvolené zobrazenie panelu obsahu stránky (môže si vyžadovať podporu v šablónach).',
	'SectionsPanel'				=> 'Panel sekcií:',
	'SectionsPanelInfo'			=> 'Predvolené zobrazenie panelu susedných stránok (vyžaduje podporu v šablónach).',
	'DisplayingSections'		=> 'Zobrazované sekcie:',
	'DisplayingSectionsInfo'	=> 'Ak sú zapnuté predchádzajúce možnosti, určuje, či sa zobrazujú len podstránky stránky (<em>nižšie</em>), len susedné stránky (<em>hore</em>), obe, alebo iné (<em>strom</em>).',
	'MenuItems'					=> 'Položky ponuky:',
	'MenuItemsInfo'				=> 'Predvolený počet zobrazených položiek ponuky (môže si vyžadovať podporu v šablónach).',

	'HandlerSection'			=> 'Obslužné programy',
	'HideRevisions'				=> 'Skryť revízie:',
	'HideRevisionsInfo'			=> 'Predvolené zobrazenie revízií stránky.',
	'AttachmentHandler'			=> 'Zapnúť obslužný program príloh:',
	'AttachmentHandlerInfo'		=> 'Umožní zobraziť obslužný program príloh.',
	'SourceHandler'				=> 'Zapnúť obslužný program zdrojového kódu:',
	'SourceHandlerInfo'			=> 'Umožní zobraziť obslužný program zdrojového kódu.',
	'ExportHandler'				=> 'Zapnúť obslužný program exportu do XML:',
	'ExportHandlerInfo'			=> 'Umožní zobraziť obslužný program exportu do XML.',

	'DiffModeSection'			=> 'Režimy porovnania',
	'DefaultDiffModeSetting'	=> 'Predvolený režim porovnania:',
	'DefaultDiffModeSettingInfo'=> 'Predvolene vybraný režim porovnania.',
	'AllowedDiffMode'			=> 'Povolené režimy porovnania:',
	'AllowedDiffModeInfo'		=> 'Odporúčame vybrať iba tie režimy porovnania, ktoré chcete používať, inak budú vybrané všetky.',
	'NotifyDiffMode'			=> 'Režim porovnania v oznámení:',
	'NotifyDiffModeInfo'		=> 'Režim porovnania, ktorý sa použije v oznámeniach v tele e-mailu.',

	'EditingSection'			=> 'Úpravy',
	'EditSummary'				=> 'Zhrnutie úpravy:',
	'EditSummaryInfo'			=> 'Zobrazí zhrnutie zmeny v režime úprav.',
	'MinorEdit'					=> 'Malá úprava:',
	'MinorEditInfo'				=> 'V režime úprav zapne možnosť malej úpravy.',
	'SectionEdit'				=> 'Úprava časti:',
	'SectionEditInfo'			=> 'Umožní upravovať iba časť stránky.',
	'ReviewSettings'			=> 'Posúdenie:',
	'ReviewSettingsInfo'		=> 'V režime úprav zapne možnosť posúdenia.',
	'PublishAnonymously'		=> 'Povoliť anonymné publikovanie:',
	'PublishAnonymouslyInfo'	=> 'Umožní používateľom publikovať anonymne (aby sa skrylo ich meno).',

	'DefaultRenameRedirect'		=> 'Pri premenovaní vytvoriť presmerovanie:',
	'DefaultRenameRedirectInfo'	=> 'Predvolene ponúkne vytvorenie presmerovania na starú adresu premenovanej stránky.',
	'StoreDeletedPages'			=> 'Uchovávať odstránené stránky:',
	'StoreDeletedPagesInfo'		=> 'Keď odstránite stránku, komentár alebo súbor, uloží sa v osobitnej časti, kde bude po istý čas dostupný na posúdenie a obnovenie (ako je opísané nižšie).',
	'KeepDeletedTime'			=> 'Doba uchovávania odstránených stránok:',
	'KeepDeletedTimeInfo'		=> 'Obdobie v dňoch. Má zmysel iba s predchádzajúcou možnosťou. Použite nulu, aby sa záznamy nikdy neodstraňovali (v tomto prípade ich môže správca vyčistiť ručne).',
	'PagesPurgeTime'			=> 'Doba uchovávania revízií stránok:',
	'PagesPurgeTimeInfo'		=> 'Automaticky odstráni staršie verzie v rámci zadaného počtu dní. Ak zadáte nulu, staršie verzie nebudú odstránené.',
	'EnableReferrers'			=> 'Zapnúť odkazujúce stránky:',
	'EnableReferrersInfo'		=> 'Umožní vytvárať a zobrazovať externé odkazujúce stránky.',
	'ReferrersPurgeTime'		=> 'Doba uchovávania odkazujúcich stránok:',
	'ReferrersPurgeTimeInfo'	=> 'História odkazujúcich externých stránok sa uchováva najdlhšie zadaný počet dní. Použite nulu, aby sa odkazujúce stránky nikdy neodstraňovali (pri aktívne navštevovanom webe to však môže preplniť databázu).',
	'EnableCounters'			=> 'Počítadlo zobrazení:',
	'EnableCountersInfo'		=> 'Umožní počítadlo zobrazení pre každú stránku a zapne zobrazenie jednoduchých štatistík. Zobrazenia vlastníka stránky sa nepočítajú.',

	// Syndication settings
	'SyndicationSettingsInfo'		=> 'Ovládanie predvolených nastavení syndikácie webu.',
	'SyndicationSettingsUpdated'	=> 'Nastavenia syndikácie boli aktualizované.',

	'FeedsSection'				=> 'Kanály',
	'EnableFeeds'				=> 'Zapnúť kanály:',
	'EnableFeedsInfo'			=> 'Zapne alebo vypne kanály RSS pre celú wiki.',
	'XmlChangeLink'				=> 'Režim odkazov v kanáli zmien:',
	'XmlChangeLinkInfo'			=> 'Určuje, kam odkazujú položky kanála zmien XML.',
	'XmlChangeLinkMode'			=> [
		'1'		=> 'zobrazenie rozdielu',
		'2'		=> 'opravená stránka',
		'3'		=> 'zoznam revízií',
		'4'		=> 'aktuálna stránka',
	],

	'XmlSitemap'				=> 'Mapa stránok XML:',
	'XmlSitemapInfo'			=> 'Vytvorí XML súbor s názvom %1 v priečinku xml. Cestu k mape stránok môžete pridať do súboru robots.txt v koreňovom adresári takto:',
	'XmlSitemapGz'				=> 'Kompresia mapy stránok XML:',
	'XmlSitemapGzInfo'			=> 'Ak chcete, môžete textový súbor mapy stránok skomprimovať pomocou gzip, čím znížite potrebnú šírku pásma.',
	'XmlSitemapTime'			=> 'Čas generovania mapy stránok XML:',
	'XmlSitemapTimeInfo'		=> 'Generuje mapu stránok iba raz za zadaný počet dní. Nastavte nulu na generovanie pri každej zmene stránky.',

	'SearchSection'				=> 'Vyhľadávanie',
	'OpenSearch'				=> 'OpenSearch:',
	'OpenSearchInfo'			=> 'Vytvorí súbor s popisom OpenSearch v priečinku XML a zapne automatické zisťovanie vyhľadávacej prípony v záhlaví HTML.',
	'SearchEngineVisibility'	=> 'Blokovať vyhľadávacie stroje (viditeľnosť pre vyhľadávacie stroje):',
	'SearchEngineVisibilityInfo'=> 'Blokuje vyhľadávacie stroje, ale bežným návštevníkov umožní prístup. Prekračuje nastavenia stránky. <br>Odrádza vyhľadávacie stroje od indexovania tohto webu. Je na vyhľadávacom stroji, či túto požiadavku rešpektuje.',



	// Appearance settings
	'AppearanceSettingsInfo'	=> 'Ovládanie predvolených nastavení zobrazenia webu.',
	'AppearanceSettingsUpdated'	=> 'Nastavenia vzhľadu boli aktualizované.',

	'LogoOff'					=> 'Vypnuté',
	'LogoOnly'					=> 'logo',
	'LogoAndTitle'				=> 'logo a názov',

	'LogoSection'				=> 'Logo',
	'SiteLogo'					=> 'Logo webu:',
	'SiteLogoInfo'				=> 'Vaše logo sa zvyčajne zobrazuje v ľavom hornom rohu aplikácie. Maximálna veľkosť je 2 MiB. Optimálne rozmery sú 255 pixelov na šírku a 55 pixelov na výšku.',
	'LogoDimensions'			=> 'Rozmery loga:',
	'LogoDimensionsInfo'		=> 'Šírka a výška zobrazeného loga.',
	'LogoDisplayMode'			=> 'Režim zobrazenia loga:',
	'LogoDisplayModeInfo'		=> 'Určuje vzhľad loga. Predvolené je vypnuté.',

	'FaviconSection'			=> 'Favicon',
	'SiteFavicon'				=> 'Favicon webu:',
	'SiteFaviconInfo'			=> 'Ikona skratky (favicon) sa zobrazuje v adresnom riadku, na kartách a v záložkách väčšiny prehliadačov. Prepíše favicon vášho motívu.',
	'SiteFaviconTooBig'			=> 'Favicon je väčší ako 64 × 64 px.',
	'ThemeColor'				=> 'Farba motívu pre adresný riadok:',
	'ThemeColorInfo'			=> 'Prehliadač nastaví farbu adresného riadku každej stránky podľa zadanej farby CSS.',
	'ColorScheme'				=> 'Farebná schéma:',
	'ColorSchemeInfo'			=> 'Farebná schéma wiki. Hostia a noví používatelia vidia túto schému; registrovaní používatelia ju môžu zmeniť vo svojich nastaveniach.',
	'ColorSchemeAuto'			=> 'Automatická (systémová)',
	'ColorSchemeLight'			=> 'Svetlá',
	'ColorSchemeDark'			=> 'Tmavá',

	'LayoutSection'				=> 'Rozloženie',
	'Theme'						=> 'Motív:',
	'ThemeInfo'					=> 'Návrh šablóny, ktorý web používa predvolene.',
	'ResetUserTheme'			=> 'Resetovať všetky motívy používateľov:',
	'ResetUserThemeInfo'		=> 'Resetuje všetky motívy používateľov. Upozornenie: Táto akcia vráti všetky používateľom zvolené motívy na predvolený motív celého webu.',
	'SetBackUserTheme'			=> 'Vrátiť všetky motívy používateľov na motív %1.',
	'ThemesAllowed'				=> 'Povolené motívy:',
	'ThemesAllowedInfo'			=> 'Vyberte povolené motívy, ktoré si používateľ môže zvoliť; inak sú povolené všetky dostupné motívy.',
	'ThemesPerPage'				=> 'Motívy na stránku:',
	'ThemesPerPageInfo'			=> 'Umožní motívy na jednotlivé stránky, ktoré si vlastník stránky môže zvoliť vo vlastnostiach stránky.',


	'StickyRails'				=> 'Stále bočné panely:',
	'StickyRailsInfo'			=> 'Predvolené nastavenie pre celý web: strom stránok vľavo a obsah stránky vpravo. Prihlásení používatelia to môžu prepnúť v nastaveniach používateľa → Navigácia.',

	'StickyRailMode'			=> 'Režim rozloženia panelov:',
	'StickyRailModeInfo'		=> 'Ako sa panely umiestňujú vzhľadom na hlavný stĺpec obsahu.',
	'StickyRailModeAuto'		=> 'Automatický',
	'StickyRailModeOutside'		=> 'Vonkajšie',
	'StickyRailModeInside'		=> 'Vnútorné',

	'StickyRailWidth'			=> 'Šírka panelov:',
	'StickyRailWidthInfo'		=> 'Šírka každého bočného panela v pixeloch (pre celý web; používateľ ju nemôže prepnúť).',

	'StickyToc'					=> 'Obsah stránky:',
	'StickyTocInfo'				=> 'Predvolené nastavenie pre stály obsah stránky vpravo.',
	'StickyTocEnable'			=> 'Predvolene zapnúť',
	'StickyTocComments'			=> 'Zahrnúť nadpisy z komentárov',
	'StickyTocNeighbours'		=> 'Viditeľné susedné položky:',
	'StickyTocNeighboursTip'	=> '(0 = zobraziť všetky)',
	'StickyTocMin'				=> 'Minimálny počet nadpisov pred zobrazením:',

	'StickyTree'				=> 'Strom stránok:',
	'StickyTreeInfo'			=> 'Predvolené nastavenie pre stály strom susedných stránok vľavo.',
	'StickyTreeEnable'			=> 'Predvolene zapnúť',
	'StickyTreeParent'			=> 'Zobraziť nadradenú stránku',
	'StickyTreeSiblings'		=> 'Zobraziť sesterské stránky',
	'StickyTreeChildren'		=> 'Zobraziť podstránky',
	'StickyTreeAncestors'		=> 'Zobraziť cestu predkov',
	'StickyTreeDepth'			=> 'Hĺbka podstránok:',

	// System settings
	'SystemSettingsInfo'		=> 'Skupina parametrov určených na jemné doladenie webu. Nemeníte ich, pokiaľ si nie ste istí ich účinkom.',
	'SystemSettingsUpdated'		=> 'Systémové nastavenia boli aktualizované',

	'DebugModeSection'			=> 'Režim ladenia',
	'DebugMode'					=> 'Režim ladenia:',
	'DebugModeInfo'				=> 'Získava a vypisuje údaje o čase behu aplikácie. Pozor: Plný podrobný režim kladie vyššie nároky na pridelenú pamäť, najmä pri operáciách náročných na zdroje, ako je zálohovanie a obnovenie databázy.',
	'DebugModes'	=> [
		'0'		=> 'ladenie je vypnuté',
		'1'		=> 'iba celkový čas behu',
		'2'		=> 'celý čas',
		'3'		=> 'úplné podrobnosti (DBMS, vyrovnávacia pamäť atď.)',
	],
	'DebugSqlThreshold'			=> 'Prahová hodnota výkonu RDBMS:',
	'DebugSqlThresholdInfo'		=> 'V podrobnom režime ladenia oznamuje iba dotazy, ktoré trvajú dlhšie než zadaný počet sekúnd.',
	'DebugAdminOnly'			=> 'Uzavretá diagnóza:',
	'DebugAdminOnlyInfo'		=> 'Zobrazí ladiace údaje programu (a DBMS) iba administrátorovi.',

	'CachingSection'			=> 'Možnosti vyrovnávacej pamäte',
	'Cache'						=> 'Ukladať vykreslené stránky do vyrovnávacej pamäte:',
	'CacheInfo'					=> 'Ukladá vykreslené stránky do lokálnej vyrovnávacej pamäte, aby sa urýchlil ďalší štart. Platí iba pre neregistrovaných návštevníkov.',
	'CacheTtl'					=> 'Čas platnosti uložených stránok:',
	'CacheTtlInfo'				=> 'Stránky sa ukladajú najviac na zadaný počet sekúnd.',
	'CacheSql'					=> 'Ukladať dotazy do DBMS do vyrovnávacej pamäte:',
	'CacheSqlInfo'				=> 'Udržiava lokálnu vyrovnávaciu pamäť výsledkov určitých dotazov SQL týkajúcich sa zdrojov.',
	'CacheSqlTtl'				=> 'Čas platnosti uložených dotazov SQL:',
	'CacheSqlTtlInfo'			=> 'Výsledky dotazov SQL sa ukladajú najviac na zadaný počet sekúnd. Hodnoty väčšie ako 1200 nie sú žiaduce.',

	'LogSection'				=> 'Nastavenia záznamu',
	'LogLevelUsage'				=> 'Používať záznam:',
	'LogLevelUsageInfo'			=> 'Najnižšia priorita udalostí, ktoré sa zaznamenávajú do záznamu.',
	'LogThresholds'	=> [
		'0'		=> 'neuchovávať denník',
		'1'		=> 'iba kritická úroveň',
		'2'		=> 'od najvyššej úrovne',
		'3'		=> 'od vysokej',
		'4'		=> 'priemerná',
		'5'		=> 'od nízkej',
		'6'		=> 'minimálna úroveň',
		'7'		=> 'zaznamenávať všetko',
	],
	'LogDefaultShow'			=> 'Režim zobrazenia záznamu:',
	'LogDefaultShowInfo'		=> 'Najnižšia priorita udalostí, ktoré sa v zázname zobrazujú predvolene.',
	'LogModes'	=> [
		'1'		=> 'iba kritická úroveň',
		'2'		=> 'od najvyššej úrovne',
		'3'		=> 'od vysokej úrovne',
		'4'		=> 'priemerná',
		'5'		=> 'od nízkej',
		'6'		=> 'od minimálnej úrovne',
		'7'		=> 'zobraziť všetko',
	],
	'LogPurgeTime'				=> 'Doba uchovávania záznamu:',
	'LogPurgeTimeInfo'			=> 'Záznam udalostí sa po zadanom počte dní odstráni.',

	'PrivacySection'			=> 'Súkromie',
	'AnonymizeIp'				=> 'Anonymizovať IP adresy používateľov:',
	'AnonymizeIpInfo'			=> 'Anonymizuje IP adresy tam, kde je to možné (t. j. stránky, revízie alebo odkazujúce stránky).',

	'ReverseProxySection'		=> 'Reverzný proxy',
	'ReverseProxy'				=> 'Používať reverzný proxy:',
	'ReverseProxyInfo'			=> 'Zapnite toto nastavenie, ak chcete určiť správnu IP adresu vzdialeného klienta preskúmaním údajov uložených v hlavičkách X-Forwarded-For. Hlavičky X-Forwarded-For sú štandardným mechanizmom identifikácie klientskych systémov, ktoré sa pripájajú cez server reverzného proxy, napríklad Squid alebo Pound. Servery reverzného proxy sa často používajú na zvýšenie výkonu silno navštevovaných webov a môžu poskytovať aj ďalšie výhody v podobe vyrovnávacej pamäte, zabezpečenia či šifrovania. Ak tento WackoWiki beží za reverzným proxy, toto nastavenie by malo byť zapnuté, aby sa správne údaje o IP adrese zachytili v systémoch správy relácií, záznamu, štatistík a riadenia prístupu WackoWiki; ak si nie ste istý týmto nastavením, nemáte reverzný proxy alebo WackoWiki beží v prostredí zdieľaného hostingu, toto nastavenie má zostať vypnuté.',
	'ReverseProxyHeader'		=> 'Hlavička reverzného proxy:',
	'ReverseProxyHeaderInfo'	=> "Nastavte túto hodnotu, ak váš proxy server posiela IP adresu klienta v hlavičke inej než X-Forwarded-For. Hlavička \"X-Forwarded-For\" je zoznam IP\n								 adries oddelených čiarkou;\n								 použije sa iba posledná z nich (ľavá).",
	'ReverseProxyAddresses'		=> 'reverse_proxy prijíma pole IP adries:',
	'ReverseProxyAddressesInfo'	=> "Každý prvok tohto poľa je IP adresa jedného z vašich reverzných\n								 proxy serverov. Ak používate toto pole, WackoWiki bude dôverovať údajom uloženým\n								 v hlavičkách X-Forwarded-For len vtedy, keď je adresa Remote IP jednou z\n								 týchto adries, teda keď požiadavka dorazí na webový server z jedného z vašich\n								 reverzných proxy serverov. Inak by sa klient mohol priamo pripojiť\n								 k vášmu webovému serveru tak, že podrobí hlavičky X-Forwarded-For.",

	'SessionSection'				=> 'Správa relácií',
	'SessionStorage'				=> 'Uloženie relácií:',
	'SessionStorageInfo'			=> 'Táto možnosť určuje, kde sa ukladajú údaje relácie. Predvolene je vybrané ukladanie relácií do súborov alebo do databázy.',
	'SessionModes'	=> [
		'1'		=> 'Súbor',
		'2'		=> 'Databáza',
	],
	'SessionNotice'					=> 'Oznámenie o ukončení relácie:',
	'SessionNoticeInfo'				=> 'Určuje príčinu ukončenia relácie.',
	'LoginNotice'					=> 'Prihlasovacie oznámenie:',
	'LoginNoticeInfo'				=> 'Zobrazí prihlasovacie oznámenie.',

	'RewriteMode'					=> 'Používať <code>mod_rewrite</code>:',
	'RewriteModeInfo'				=> "Ak váš webový server podporuje túto funkciu, zapnite ju, aby sa adresy stránok \"skrášlili\".<br>\n										<span class=\"cite\">Hodnotu môže trieda Settings prepísať za behu, bez ohľadu na to, či je funkcia vypnutá, ak je zapnuté HTTP_MOD_REWRITE.",

	// Permissions settings
	'PermissionsSettingsInfo'		=> 'Parametre zodpovedné za riadenie prístupu a oprávnenia.',
	'PermissionsSettingsUpdated'	=> 'Nastavenia oprávnení boli aktualizované',

	'PermissionsSection'		=> 'Práva a výsady',
	'ReadRights'				=> 'Predvolené právo čítania:',
	'ReadRightsInfo'			=> 'Predvolené právo priradené novovytvoreným koreňovým stránkam, ako aj stránkam, pre ktoré nemožno definovať rodičovské ACL.',
	'WriteRights'				=> 'Predvolené právo zápisu:',
	'WriteRightsInfo'			=> 'Predvolené právo priradené novovytvoreným koreňovým stránkam, ako aj stránkam, pre ktoré nemožno definovať rodičovské ACL.',
	'CommentRights'				=> 'Predvolené právo komentovať:',
	'CommentRightsInfo'			=> 'Predvolené právo priradené novovytvoreným koreňovým stránkam, ako aj stránkam, pre ktoré nemožno definovať rodičovské ACL.',
	'CreateRights'				=> 'Predvolené právo vytvárať podstránky:',
	'CreateRightsInfo'			=> 'Predvolené právo priradené novovytvoreným podstránkam.',
	'UploadRights'				=> 'Predvolené právo nahrávať:',
	'UploadRightsInfo'			=> 'Predvolené právo nahrávania.',
	'RenameRights'				=> 'Globálne právo premenovávať:',
	'RenameRightsInfo'			=> 'Zoznam oprávnení, ktoré umožňujú voľne premenovať (presunúť) stránky.',

	'LockAcl'					=> 'Uzamknúť všetky ACL len na čítanie:',
	'LockAclInfo'				=> '<span class="cite">Prepíše nastavenia ACL všetkých stránok tak, aby umožňovali iba čítanie.</span><br>To môže byť užitočné, ak je projekt dokončený, ak chcete na istý čas z bezpečnostných dôvodov uzavrieť úpravy, alebo ako núdzová reakcia na zneužitie či zraniteľnosť.',
	'HideLocked'				=> 'Skryť nedostupné stránky:',
	'HideLockedInfo'			=> 'Ak používateľ nemá oprávnenie na čítanie stránky, skryje ju v rôznych zoznamoch stránok (odkaz vložený do textu však zostane viditeľný).',
	'RemoveOnlyAdmins'			=> 'Stránky môžu odstraňovať iba administrátori:',
	'RemoveOnlyAdminsInfo'		=> 'Všetkým okrem administrátorov zakáže schopnosť odstraňovať stránky. Prvé obmedzenie sa vzťahuje na vlastníkov bežných stránok.',
	'OwnersRemoveComments'		=> 'Vlastníci stránok môžu odstraňovať komentáre:',
	'OwnersRemoveCommentsInfo'	=> 'Umožní vlastníkom stránok moderovať komentáre na svojich stránkach.',
	'OwnersEditCategories'		=> 'Vlastníci môžu upravovať kategórie stránok:',
	'OwnersEditCategoriesInfo'	=> 'Umožní vlastníkom upravovať zoznam kategórií stránok (pridať slová, odstrániť slová), ktoré sú priradené stránke.',
	'TermHumanModeration'		=> 'Doba platnosti moderovania človekom:',
	'TermHumanModerationInfo'	=> 'Moderátori môžu upravovať komentáre iba vtedy, ak boli vytvorené najviac pred týmto počtom dní (toto obmedzenie sa nevzťahuje na posledný komentár v téme).',

	'UserCanDeleteAccount'		=> 'Povoliť používateľom odstrániť svoje účty',

	// Security settings
	'SecuritySettingsInfo'		=> 'Parametre zodpovedné za celkovú bezpečnosť platformy, bezpečnostné obmedzenia a ďalšie bezpečnostné podsystémy.',
	'SecuritySettingsUpdated'	=> 'Nastavenia bezpečnosti boli aktualizované',

	'AllowRegistration'			=> 'Registrácia online:',
	'AllowRegistrationInfo'		=> 'Otvorí registráciu používateľov. Vypnutím tejto možnosti sa zabráni voľnej registrácii, správca webu však bude stále môcť registrovať používateľov.',
	'ApproveNewUser'			=> 'Schvaľovať nových používateľov:',
	'ApproveNewUserInfo'		=> 'Umožní administrátorom schvaľovať používateľov po ich registrácii. Na web sa budú môcť prihlásiť iba schválení používatelia.',
	'PersistentCookies'			=> 'Trvalé cookies:',
	'PersistentCookiesInfo'		=> 'Povolí trvalé cookies.',
	'DisableWikiName'			=> 'Vypnúť WikiName:',
	'DisableWikiNameInfo'		=> 'Vypne povinné používanie WikiName pre používateľov. Umožní registráciu používateľov s bežnými prezývkami namiesto vynútených mien vo formáte CamelCase (t. j. MenoPriezvisko).',
	'UsernameLength'			=> 'Dĺžka používateľského mena:',
	'UsernameLengthInfo'		=> 'Minimálny a maximálny počet znakov v používateľských menách.',

	'EmailSection'				=> 'E-mail',
	'AllowEmailReuse'			=> 'Povoliť opätovné použitie e-mailovej adresy:',
	'AllowEmailReuseInfo'		=> 'Rôzni používatelia sa môžu registrovať s rovnakou e-mailovou adresou.',
	'EmailConfirmation'			=> 'Vyžadovať potvrdenie e-mailu:',
	'EmailConfirmationInfo'		=> 'Vyžaduje, aby si používateľ overil svoju e-mailovú adresu, skôr než sa bude môcť prihlásiť.',
	'AllowedEmailDomains'		=> 'Povolené e-mailové domény:',
	'AllowedEmailDomainsInfo'	=> 'E-mailové domény oddelené čiarkou, napr. <code>example.com, local.lan</code> atď. Ak nie sú uvedené, sú povolené všetky e-mailové domény.',
	'ForbiddenEmailDomains'		=> 'Zakázané e-mailové domény:',
	'ForbiddenEmailDomainsInfo'	=> 'Zakázané e-mailové domény oddelené čiarkou, napr. <code>example.com, local.lan</code> atď. Účinné len vtedy, keď je zoznam povolených e-mailových domén prázdny.',

	'CaptchaSection'			=> 'CAPTCHA',
	'EnableCaptcha'				=> 'Zapnúť captchu:',
	'EnableCaptchaInfo'			=> 'Ak je zapnutá, captcha sa zobrazí v nasledujúcich prípadoch alebo pri dosiahnutí bezpečnostného prahu.',
	'CaptchaComment'			=> 'Nový komentár:',
	'CaptchaCommentInfo'		=> 'Ako ochrana proti spamu musia neregistrovaní používatelia vyplniť captchu, skôr než sa ich komentár zverejní.',
	'CaptchaPage'				=> 'Nová stránka:',
	'CaptchaPageInfo'			=> 'Ako ochrana proti spamu musia neregistrovaní používatelia vyplniť captchu, skôr než vytvoria novú stránku.',
	'CaptchaEdit'				=> 'Úprava stránky:',
	'CaptchaEditInfo'			=> 'Ako ochrana proti spamu musia neregistrovaní používatelia vyplniť captchu, skôr než upravia stránku.',
	'CaptchaRegistration'		=> 'Registrácia:',
	'CaptchaRegistrationInfo'	=> 'Ako ochrana proti spamu musia neregistrovaní používatelia vyplniť captchu, skôr než sa zaregistrujú.',

	'TlsSection'				=> 'Nastavenia TLS',
	'TlsConnection'				=> 'Pripojenie TLS:',
	'TlsConnectionInfo'			=> 'Použije pripojenie zabezpečené cez TLS. <span class="cite">Na serveri aktivujte požadovaný predinštalovaný certifikát TLS, inak stratíte prístup k administratívnemu panelu!</span><br>Tiež určuje, či sa nastavuje príznak Cookie Secure: príznak <code>secure</code> určuje, či sa cookies majú posielať iba cez zabezpečené pripojenia.',
	'TlsImplicit'				=> 'Povinné TLS:',
	'TlsImplicitInfo'			=> 'Vynúti preradenie klienta z HTTP na HTTPS. Pri vypnutej možnosti môže klient prehliadať web cez otvorený kanál HTTP.',

	'HttpSecurityHeaders'		=> 'Bezpečnostné hlavičky HTTP',
	'EnableSecurityHeaders'		=> 'Zapnúť bezpečnostné hlavičky:',
	'EnableSecurityHeadersinfo'	=> 'Nastaví bezpečnostné hlavičky (ochrana pred vložením do rámca, clickjacking, XSS, CSRF). <br>CSP môže v niektorých situáciách spôsobiť problémy (napr. počas vývoja) alebo pri používaní pluginov, ktoré sa spoliehajú na externé zdroje, ako sú obrázky alebo skripty. <br>Vypnutie Content Security Policy je bezpečnostné riziko!',
	'Csp'						=> 'Zásada bezpečnosti obsahu (CSP):',
	'CspInfo'					=> 'Nastavenie CSP znamená rozhodnúť, ktoré zásady chcete vynucovať, potom ich nakonfigurovať a použiť Content-Security-Policy na stanovenie vašej zásady.',
	'PolicyModes'	=> [
		'0'		=> 'vypnuté',
		'1'		=> 'prísne',
		'2'		=> 'vlastné',
	],
	'PermissionsPolicy'			=> 'Zásada oprávnení:',
	'PermissionsPolicyInfo'		=> 'Hlavička HTTP Permissions-Policy poskytuje mechanizmus na explicitné zapnutie alebo vypnutie rôznych silných funkcií prehliadača.',
	'ReferrerPolicy'			=> 'Zásada odkazovania:',
	'ReferrerPolicyInfo'		=> 'Hlavička HTTP Referrer-Policy určuje, ktoré informácie o odkaze poslané v hlavičke Referer sa majú zahrnúť do odpovedí.',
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

	'UserPasswordSection'		=> 'Uchovávanie hesiel používateľov',
	'PwdMinChars'				=> 'Minimálna dĺžka hesla:',
	'PwdMinCharsInfo'			=> 'Dlhšie heslá sú nevyhnutne bezpečnejšie než kratšie heslá (napr. 12 až 16 znakov).<br>Odporúčame používať heslové frázy namiesto hesiel.',
	'AdminPwdMinChars'			=> 'Minimálna dĺžka hesla administrátora:',
	'AdminPwdMinCharsInfo'		=> 'Dlhšie heslá sú nevyhnutne bezpečnejšie než kratšie heslá (napr. 15 až 20 znakov).<br>Odporúčame používať heslové frázy namiesto hesiel.',
	'PwdCharComplexity'			=> 'Požadovaná zložitosť hesla:',
	'PwdCharClasses'	=> [
		'0'		=> 'netestuje sa',
		'1'		=> 'ľubovoľné písmená + číslice',
		'2'		=> 'velké a malé písmená + číslice',
		'3'		=> 'velké a malé písmená + číslice + špeciálne znaky',
	],
	'PwdUnlikeLogin'			=> 'Ďalšie sprísnenie:',
	'PwdUnlikes'	=> [
		'0'		=> 'netestuje sa',
		'1'		=> 'heslo nie je rovnaké ako prihlasovacie meno',
		'2'		=> 'heslo neobsahuje používateľské meno',
	],

	'LoginSection'				=> 'Prihlásenie',
	'MaxLoginAttempts'			=> 'Maximálny počet pokusov o prihlásenie na používateľské meno:',
	'MaxLoginAttemptsInfo'		=> 'Počet pokusov o prihlásenie povolených pre jediný účet, kým sa spustí úloha proti spam botom. Zadajte 0, aby sa úloha proti spam botom nespúšťala pre jednotlivé používateľské účty.',
	'IpLoginLimitMax'			=> 'Maximálny počet pokusov o prihlásenie z jednej IP adresy:',
	'IpLoginLimitMaxInfo'		=> 'Prahová hodnota počtu pokusov o prihlásenie z jednej IP adresy, kým sa spustí úloha proti spam botom. Zadajte 0, aby sa úloha proti spam botom nespúšťala podľa IP adries.',

	'FormsSection'				=> 'Formuláre',
	'FormTokenTime'				=> 'Maximálny čas na odoslanie formulárov:',
	'FormTokenTimeInfo'			=> 'Čas, do ktorého musí používateľ formulár odoslať (v sekundách).<br> Upozorňujeme, že formulár môže prestať byť platný, ak vyprší relácia, bez ohľadu na toto nastavenie.',

	'SessionLength'				=> 'Platnosť cookie relácie:',
	'SessionLengthInfo'			=> 'Predvolená životnosť cookie relácie používateľa (v dňoch).',
	'CommentDelay'				=> 'Ochrana proti záplave komentárov:',
	'CommentDelayInfo'			=> 'Minimálna odstup medzi zverejnením nových komentárov používateľa (v sekundách).',
	'IntercomDelay'				=> 'Ochrana proti záplave osobných správ:',
	'IntercomDelayInfo'			=> 'Minimálna odstup medzi poslaním súkromných správ (v sekundách).',
	'RegistrationDelay'			=> 'Časový limit registrácie:',
	'RegistrationDelayInfo'		=> 'Minimálny časový limit na vyplnenie registračného formulára, ktorý pomáha rozlíšiť botov od ľudí (v sekundách).',

	// Formatter settings
	'FormatterSettingsInfo'		=> 'Skupina parametrov určených na jemné doladenie webu. Nemeníte ich, pokiaľ si nie ste istí ich účinkom.',
	'FormatterSettingsUpdated'	=> 'Nastavenia formátovania boli aktualizované',

	'TextHandlerSection'		=> 'Obslužný program textu:',
	'Typografica'				=> 'Typografická korektúra:',
	'TypograficaInfo'			=> 'Vypnutím tejto možnosti sa urýchlia procesy pridávania komentárov a ukladania stránok.',
	'Paragrafica'				=> 'Paragrafické značky:',
	'ParagraficaInfo'			=> 'Podobné predchádzajúcej možnosti, ale vedie k odpojeniu nefungujúceho automatického obsahu stránky (<code>{{toc}}</code>).',
	'AllowRawhtml'				=> 'Globálna podpora HTML:',
	'AllowRawhtmlInfo'			=> 'Táto možnosť môže byť pre otvorený web nebezpečná.',
	'SafeHtml'					=> 'Filtrovanie HTML:',
	'SafeHtmlInfo'				=> 'Zabraňuje uloženiu nebezpečných objektov HTML. Vypnutie filtra na otvorenom webe s podporou HTML je <span class="underline"> mimoriadne</span> nežiaduce!',

	'WackoFormatterSection'		=> 'Formátovač textu wiki (Wacko Formatter)',
	'X11colors'					=> 'Používanie farieb X11:',
	'X11colorsInfo'				=> 'Rozšíri dostupné farby pre <code>??(color) background??</code> a <code>!!(color) text!!</code>Vypnutím tejto možnosti sa urýchlia procesy pridávania komentárov a ukladania stránok.',
	'WikiLinks'					=> 'Vypnúť wiki odkazy:',
	'WikiLinksInfo'				=> 'Vypne prepájanie slov <code>CamelCaseWords</code>: vaše slová CamelCase už nebudú priamo prepájané na novú stránku. To je užitočné, keď pracujete cez rôzne menné priestory/klastre. Predvolene je vypnuté.',
	'BracketsLinks'				=> 'Vypnúť odkazy v zátvorkách:',
	'BracketsLinksInfo'			=> 'Vypne syntax <code>[[link]]</code> a <code>((link))</code>.',
	'Formatters'				=> 'Vypnúť formátovače:',
	'FormattersInfo'			=> 'Vypne syntax <code>%%code%%</code>, ktorá sa používa na zvýrazňovanie kódu.',
	'LegacyInlineCode'			=> 'Parsovať vložený kód',
	'LegacyInlineCodeInfo'		=> 'Parsovať wiki markup vnútri <code>##code##</code> (<span class="cite">zastarané, bude odstránené</span>)',

	'DateFormatsSection'		=> 'Formáty dátumu',
	'DateFormat'				=> 'Formát dátumu:',
	'DateFormatInfo'			=> '(deň, mesiac, rok)',
	'TimeFormat'				=> 'Formát času:',
	'TimeFormatInfo'			=> '(hodina, minúta)',
	'TimeFormatSeconds'			=> 'Formát presného času:',
	'TimeFormatSecondsInfo'		=> '(hodiny, minúty, sekundy)',
	'NameDateMacro'				=> 'Formát makra <code>::@::</code>:',
	'NameDateMacroInfo'			=> '(meno, čas), napr. <code>UserName (17.11.2016 16:48)</code>',
	'Timezone'					=> 'Časové pásmo:',
	'TimezoneInfo'				=> 'Časové pásmo, ktoré sa použije na zobrazenie času používateľom, ktorí nie sú prihlásení (hosťom). Prihlásení používatelia si môžu zmeniť časové pásmo v nastaveniach používateľa.',
	'AmericanDate'				=> 'Americký dátum:',
	'AmericanDateInfo'			=> 'Použije americký formát dátumu ako predvolený pre angličtinu.',

	'Canonical'					=> 'Používať úplne kanonické URL:',
	'CanonicalInfo'				=> 'Všetky odkazy sa vytvárajú ako absolútne URL vo forme %1. Preferovať by sa mali URL relatívne ku koreňu servera vo forme %2.',
	'LinkTarget'				=> 'Kde sa otvárajú externé odkazy:',
	'LinkTargetInfo'			=> 'Otvore každý externý odkaz v novom okne prehliadača. Pridá <code>target="_blank"</code> do syntaxe odkazu.',
	'Noreferrer'				=> 'noreferrer:',
	'NoreferrerInfo'			=> 'Vyžaduje, aby prehliadač neposielal hlavičku HTTP referer, keď používateľ klikne na hypertextový odkaz. Pridá <code>rel="noreferrer"</code> do syntaxe odkazu.',
	'Nofollow'					=> 'nofollow:',
	'NofollowInfo'				=> 'Hovorí vyhľadávacím strojom, že hypertextové odkazy nemajú vplývať na hodnotenie stránky v indexe vyhľadávacieho stroja. Pridá <code>rel="nofollow"</code> do syntaxe odkazu.',
	'UrlsUnderscores'			=> 'Formátovať adresy (URL) s podčiarkami:',
	'UrlsUnderscoresInfo'		=> 'Napríklad %1 sa s touto možnosťou zmení na %2.',
	'ShowSpaces'				=> 'Zobrazovať medzery v WikiNames:',
	'ShowSpacesInfo'			=> 'Zobrazí medzery v WikiNames, napr. <code>MyName</code> sa s touto možnosťou zobrazí ako <code>My Name</code>.',
	'NumerateLinks'				=> 'Číslovť odkazy v tlačovej podobe:',
	'NumerateLinksInfo'			=> 'S touto možnosťou očísluje a vypíše všetky odkazy na konci tlačovej podoby.',
	'YouareHereText'			=> 'Vypnúť a zvýrazniť odkazy na samu seba:',
	'YouareHereTextInfo'		=> 'Zvýrazní odkazy na tú istú stránku pomocou <code>&lt;b&gt;####&lt;/b&gt;</code>. Všetky odkazy na seba stratia formátovanie odkazu, ale zobrazia sa ako tučný text.',

	// Pages settings
	'PagesSettingsInfo'			=> 'Tu môžete nastaviť alebo zmeniť systémové základné stránky používané vo wiki. Uistite sa, že podľa nastavení vytvoríte alebo zmeníte zodpovedajúce stránky vo wiki.',
	'PagesSettingsUpdated'		=> 'Nastavenia základných stránok boli aktualizované',

	'ListCount'					=> 'Počet položiek v zozname:',
	'ListCountInfo'				=> 'Počet položiek zobrazených v každom zozname pre hostí, alebo predvolená hodnota pre nových používateľov.',

	'ForumSection'				=> 'Možnosti fóra',
	'ForumCluster'				=> 'Klaster fóra:',
	'ForumClusterInfo'			=> 'Koreňový klaster pre sekciu fóra (akcia %1).',
	'ForumTopics'				=> 'Počet tém na stránku:',
	'ForumTopicsInfo'			=> 'Počet tém zobrazených na každej stránke zoznamu v sekciách fóra (akcia %1).',
	'CommentsCount'				=> 'Počet komentárov na stránku:',
	'CommentsCountInfo'			=> 'Počet komentárov zobrazených na každej stránke zoznamu komentárov. Platí to pre všetky komentáre na webe, nielen tie, ktoré sú zverejnené vo fóre.',

	'NewsSection'				=> 'Sekcia Novinky',
	'NewsCluster'				=> 'Klaster noviniek:',
	'NewsClusterInfo'			=> 'Koreňový klaster pre sekciu noviniek (akcia %1).',
	'NewsStructure'				=> 'Štruktúra klastra noviniek:',
	'NewsStructureInfo'			=> 'Články voliteľne ukladá do podklastrov podľa roku a mesiaca alebo týždňa (napr. <code>[cluster]/[year]/[month]</code>).',

	'LicenseSection'			=> 'Licencia',
	'DefaultLicense'			=> 'Predvolená licencia:',
	'DefaultLicenseInfo'		=> 'Pod akou licenciou sa môže uvoľňovať váš obsah.',
	'EnableLicense'				=> 'Zapnúť licenciu:',
	'EnableLicenseInfo'			=> 'Zapne zobrazenie informácií o licencii.',
	'LicensePerPage'			=> 'Licencia na stránku:',
	'LicensePerPageInfo'		=> 'Umožní licenciu na jednotlivé stránky, ktorú si vlastník stránky môže zvoliť vo vlastnostiach stránky.',

	'ServicePagesSection'		=> 'Servisné stránky',
	'RootPage'					=> 'Domovská stránka:',
	'RootPageInfo'				=> 'Značka vašej hlavnej stránky, ktorá sa otvorí automaticky, keď používateľ navštívi váš web.',

	'PrivacyPage'				=> 'Zásady ochrany súkromia:',
	'PrivacyPageInfo'			=> 'Stránka so zásadami ochrany súkromia webu.',

	'TermsPage'					=> 'Pravidlá a nariadenia:',
	'TermsPageInfo'				=> 'Stránka s pravidlami webu.',

	'SearchPage'				=> 'Vyhľadávanie:',
	'SearchPageInfo'			=> 'Stránka s formulárom na vyhľadávanie (akcia %1).',
	'RegistrationPage'			=> 'Registrácia:',
	'RegistrationPageInfo'		=> 'Stránka na registráciu nového používateľa (akcia %1).',
	'LoginPage'					=> 'Prihlásenie používateľa:',
	'LoginPageInfo'				=> 'Prihlasovacia stránka webu (akcia %1).',
	'SettingsPage'				=> 'Nastavenia používateľa:',
	'SettingsPageInfo'			=> 'Stránka na úpravu profilu používateľa (akcia %1).',
	'PasswordPage'				=> 'Zmena hesla:',
	'PasswordPageInfo'			=> 'Stránka s formulárom na zmenu / zistenie hesla používateľa (akcia %1).',
	'UsersPage'					=> 'Zoznam používateľov:',
	'UsersPageInfo'				=> 'Stránka so zoznamom registrovaných používateľov (akcia %1).',
	'CategoryPage'				=> 'Kategória:',
	'CategoryPageInfo'			=> 'Stránka so zoznamom stránok s kategóriami (akcia %1).',
	'GroupsPage'				=> 'Skupiny:',
	'GroupsPageInfo'			=> 'Stránka so zoznamom pracovných skupín (akcia %1).',
	'WhatsNewPage'				=> 'Čo je nové:',
	'WhatsNewPageInfo'			=> 'Stránka so zoznamom všetkých nových, odstránených alebo zmenených stránok, nových príloh a komentárov. (akcia %1).',
	'ChangesPage'				=> 'Nedávne zmeny:',
	'ChangesPageInfo'			=> 'Stránka so zoznamom naposledy upravených stránok (akcia %1).',
	'CommentsPage'				=> 'Nedávne komentáre:',
	'CommentsPageInfo'			=> 'Stránka so zoznamom nedávnych komentárov na stránke (akcia %1).',
	'RemovalsPage'				=> 'Odstránené stránky:',
	'RemovalsPageInfo'			=> 'Stránka so zoznamom nedávno odstránených stránok (akcia %1).',
	'WantedPage'				=> 'Chýbajúce stránky:',
	'WantedPageInfo'			=> 'Stránka so zoznamom chýbajúcich stránok, na ktoré sa odkazuje (akcia %1).',
	'OrphanedPage'				=> 'Osamotené stránky:',
	'OrphanedPageInfo'			=> 'Stránka so zoznamom existujúcich stránok, ktoré nie sú prepojené odkazmi s inou stránkou (akcia %1).',
	'SandboxPage'				=> 'Skúšobňa:',
	'SandboxPageInfo'			=> 'Stránka, kde si používatelia môžu precvičiť wiki markup.',
	'HelpPage'					=> 'Pomoc:',
	'HelpPageInfo'				=> 'Sekcia dokumentácie na prácu s nástrojmi webu.',
	'IndexPage'					=> 'Rejstřík:',
	'IndexPageInfo'				=> 'Stránka so zoznamom všetkých stránok (akcia %1).',
	'RandomPage'				=> 'Náhodné:',
	'RandomPageInfo'			=> 'Načíta náhodnú stránku (akcia %1).',


	// Notification settings
	'NotificationSettingsInfo'	=> 'Parametre pre oznámenia platformy.',
	'NotificationSettingsUpdated'	=> 'Nastavenia oznámení boli aktualizované',

	'EmailNotification'			=> 'E-mailové oznámenie:',
	'EmailNotificationInfo'		=> 'Povolí e-mailové oznámenia. Nastavte na Zapnuté, ak chcete e-mailové oznámenia povoliť, na Vypnuté, ak ich chcete vypnúť. Upozorňujeme, že vypnutie e-mailových oznámení nemá vplyv na e-maily generované v rámci procesu registrácie používateľa.',
	'Autosubscribe'				=> 'Automatický odber:',
	'AutosubscribeInfo'			=> 'Automaticky informuje vlastníka stránky o zmenách.',

	'NotificationSection'		=> 'Predvolené nastavenia oznámení používateľa',
	'NotifyPageEdit'			=> 'Oznamovať úpravu stránky:',
	'NotifyPageEditInfo'		=> 'Čaká sa - e-mailové oznámenie sa pošle iba pri prvej zmene, kým používateľ stránku znova nenavštívi.',
	'NotifyMinorEdit'			=> 'Oznamovať malú úpravu:',
	'NotifyMinorEditInfo'		=> 'Posiela oznámenia aj pri malých úpravách.',
	'NotifyNewComment'			=> 'Oznamovať nový komentár:',
	'NotifyNewCommentInfo'		=> 'Čaká sa - e-mailové oznámenie sa pošle iba pri prvom komentári, kým používateľ stránku znova nenavštívi.',

	'NotifyUserAccount'			=> 'Oznamovať nový používateľský účet:',
	'NotifyUserAccountInfo'		=> 'Administrátor bude upovedený, keď sa prostredníctvom registračného formulára vytvorí nový používateľ.',
	'NotifyUpload'				=> 'Oznamovať nahranie súboru:',
	'NotifyUploadInfo'			=> 'Moderátori budú upovedení, keď sa nahrá súbor.',

	'PersonalMessagesSection'	=> 'Osobné správy',
	'AllowIntercomDefault'		=> 'Povoliť dorozumievanie:',
	'AllowIntercomDefaultInfo'	=> 'Zapnutím tejto možnosti môžu iní používatelia posielať osobné správy na e-mailovú adresu príjemcu bez zverejnenia adresy.',
	'AllowMassemailDefault'		=> 'Povoliť hromadný e-mail:',
	'AllowMassemailDefaultInfo'	=> 'Správy posiela iba tým používateľom, ktorí administrátorom dovolili posielať im informácie e-mailom.',

	// Resync settings
	'Synchronize'				=> 'Synchronizovať',
	'UserStatsSynched'			=> 'Štatistiky používateľov boli synchronizované.',
	'PageStatsSynched'			=> 'Štatistiky stránok boli synchronizované.',
	'FeedsUpdated'				=> 'Kanály RSS boli aktualizované.',
	'SiteMapCreated'			=> 'Nová verzia mapy stránok bola úspešne vytvorená.',
	'ParseNextBatch'			=> 'Parsovať ďalšiu dávku stránok:',
	'WikiLinksRestored'			=> 'Wiki odkazy boli obnovené.',

	'LogUserStatsSynched'		=> 'Synchronizované štatistiky používateľov',
	'LogPageStatsSynched'		=> 'Synchronizované štatistiky stránok',
	'LogFeedsUpdated'			=> 'Synchronizované kanály RSS',
	'LogPageBodySynched'		=> 'Telo stránky a odkazy boli znovu naparsované',

	'UserStats'					=> 'Štatistiky používateľov',
	'UserStatsInfo'				=> 'Štatistiky používateľov (počet komentárov, vlastnených stránok, revízií a súborov) sa môžu za niektorých okolností líšiť od skutočných údajov. <br>Táto operácia umožní aktualizovať štatistiky tak, aby zodpovedali skutočným údajom v databáze.',
	'PageStats'					=> 'Štatistiky stránok',
	'PageStatsInfo'				=> 'Štatistiky stránok (počet komentárov, súborov a revízií) sa môžu za niektorých okolností líšiť od skutočných údajov. <br>Táto operácia umožní aktualizovať štatistiky tak, aby zodpovedali skutočným údajom v databáze.',

	'AttachmentsInfo'			=> 'Aktualizuje hash všetkých príloh v databáze.',
	'AttachmentsSynched'		=> 'Všetky priložené súbory boli znovu zahashované',
	'LogAttachmentsSynched'		=> 'Všetky priložené súbory boli znovu zahashované',

	'Feeds'						=> 'Kanály',
	'FeedsInfo'					=> 'Pri priamom úpravovaní stránok v databáze nemusí obsah kanálov RSS odrážať vykonané zmeny. <br>Táto funkcia synchronizuje kanály RSS s aktuálnym stavom databázy.',
	'XmlSiteMap'				=> 'Mapa stránok XML',
	'XmlSiteMapInfo'			=> 'Táto funkcia synchronizuje mapu stránok XML s aktuálnym stavom databázy.',
	'XmlSiteMapPeriod'			=> 'Obdobie %1 dní. Naposledy zapísané %2.',
	'XmlSiteMapView'			=> 'Zobraziť mapu stránok v novom okne.',

	'ReparseBody'				=> 'Znovu naparsovať všetky stránky',
	'ReparseBodyInfo'			=> 'Vyprázdni <code>body_r</code> v tabuľke stránok, aby sa každá stránka znovu vykreslila pri najbližšom zobrazení. To môže byť užitočné, ak ste zmenili formátovač alebo adresu vášho webu.',
	'PreparsedBodyPurged'		=> 'Položka <code>body_r</code> v tabuľke stránok bola vyprázdnená.',

	'WikiLinksResync'			=> 'Wiki odkazy',
	'WikiLinksResyncInfo'		=> 'Znovu vykreslí všetky vnútorné odkazy a obnoví obsah tabuliek <code>page_link</code> a <code>file_link</code> v prípade poškodenia alebo presunu (môže to trvať značný čas).',
	'RecompilePage'				=> 'Znovu skompilovať všetky stránky (mimoriadne nákladné)',
	'ResyncOptions'				=> 'Ďalšie možnosti',
	'RecompilePageLimit'		=> 'Počet stránok, ktoré sa naraz naparsojú.',

	// Email settings
	'EmaiSettingsInfo'			=> 'Táto informácia sa používa, keď engine posiela e-maily vašim používateľom. Uistite sa, že zadaná e-mailová adresa je platná, keďže všetky odoslané alebo nedoručené správy sa pravdepodobne pošlú na túto adresu. Ak váš poskytovateľ hostingu neposkytuje natívnu (založenú na PHP) e-mailovú službu, môžete správy posielať priamo cez SMTP. To vyžaduje adresu vhodného servera (v prípade potreby sa opýtajte svojho poskytovateľa hostingu). Ak server vyžaduje overenie (a iba vtedy), zadajte potrebné používateľské meno, heslo a spôsob overenia.',

	'EmailSettingsUpdated'		=> 'Nastavenia e-mailu boli aktualizované',

	'EmailFunctionName'			=> 'Názov e-mailovej funkcie:',
	'EmailFunctionNameInfo'		=> 'E-mailová funkcia, ktorá sa používa na posielanie mailov cez PHP.',
	'UseSmtpInfo'				=> 'Vyberte <code>SMTP</code>, ak chcete alebo musíte posielať e-mail cez pomenovaný server namiesto cez lokálnu mailovú funkciu.',

	'EnableEmail'				=> 'Zapnúť e-maily:',
	'EnableEmailInfo'			=> 'Zapne posielanie e-mailov.',

	'EmailIdentitySettings'		=> 'E-mailové identity webu',
	'FromEmailName'				=> 'Meno odosielateľa:',
	'FromEmailNameInfo'			=> 'Meno odosielateľa, ktoré sa používa v hlavičke <code>From:</code> všetkých e-mailových oznámení posielaných z webu.',
	'EmailSubjectPrefix'		=> 'Predpona predmetu:',
	'EmailSubjectPrefixInfo'	=> 'Alternatívna predpona predmetu e-mailu, napr. <code>[Predpona] Téma</code>. Ak nie je definovaná, použije sa predvolená predpona Názov webu: %1.',

	'NoReplyEmail'				=> 'Adresa bez odpovede:',
	'NoReplyEmailInfo'			=> 'Táto adresa, napr. <code>noreply@example.com</code>, sa zobrazí v poli e-mailovej adresy <code>From:</code> všetkých e-mailových oznámení posielaných z webu.',
	'AdminEmail'				=> 'E-mail vlastníka webu:',
	'AdminEmailInfo'			=> 'Táto adresa sa používa na administratívne účely, napríklad na oznamovanie nových používateľov.',
	'AbuseEmail'				=> 'E-mail služby pre oznámenia zneužitia:',
	'AbuseEmailInfo'			=> 'Adresa pre žiadosti o urgentné veci: registrácia s cudzou e-mailovou adresou atď. Môže byť rovnaká ako e-mail vlastníka webu.',

	'SendTestEmail'				=> 'Poslať testovací e-mail',
	'SendTestEmailInfo'			=> 'Odošle testovací e-mail na adresu definovanú vo vašom účte.',
	'TestEmailSubject'			=> 'Vaša wiki je správne nastavená na posielanie e-mailov',
	'TestEmailBody'				=> 'Ak ste dostali tento e-mail, vaša wiki je správne nastavená na posielanie e-mailov.',
	'TestEmailMessage'			=> 'Testovací e-mail bol odoslaný.<br>Ak ho nedostanete, skontrolujte prosím nastavenia e-mailu.',

	'SmtpSettings'				=> 'Nastavenia SMTP',
	'SmtpAutoTls'				=> 'Príležitostné TLS:',
	'SmtpAutoTlsInfo'			=> 'Automaticky zapne šifrovanie, ak zistí, že server ponúka šifrovanie TLS (po pripojení k serveru), aj keď ste nenastavili režim pripojenia pre <code>SMTPSecure</code>.',
	'SmtpConnectionMode'		=> 'Režim pripojenia pre SMTP:',
	'SmtpConnectionModeInfo'	=> 'Používa sa len vtedy, keď je vyžadované používateľské meno alebo heslo. Ak neviete, akú metódu použiť, opýtajte sa svojho poskytovateľa.',
	'SmtpPassword'				=> 'Heslo SMTP:',
	'SmtpPasswordInfo'			=> 'Zadajte heslo len vtedy, keď ho váš SMTP server vyžaduje.<br><em><strong>Upozornenie:</strong> Toto heslo sa uloží v databáze ako čistý text a bude viditeľné pre každého, kto má prístup k vašej databáze alebo k tejto konfiguračnej stránke.</em>',
	'SmtpPort'					=> 'Port servera SMTP:',
	'SmtpPortInfo'				=> 'Meňte ho len vtedy, keď viete, že váš SMTP server používa iný port. <br>(predvolene: <code>tls</code> na porte 587 (prípadne 25) a <code>ssl</code> na porte 465).',
	'SmtpServer'				=> 'Adresa servera SMTP:',
	'SmtpServerInfo'			=> 'Upozorňujeme, že musíte uviesť protokol, ktorý váš server používa. Ak používate SSL, musí to byť <code>ssl://mail.example.com</code>.',
	'SmtpUsername'				=> 'Používateľské meno SMTP:',
	'SmtpUsernameInfo'			=> 'Zadajte používateľské meno len vtedy, keď ho váš SMTP server vyžaduje.',

	// Upload settings
	'UploadSettingsInfo'		=> 'Tu môžete nastaviť hlavné nastavenia príloh a súvisiacich osobitných kategórií.',
	'UploadSettingsUpdated'		=> 'Nastavenia nahrávania boli aktualizované',

	'FileUploadsSection'		=> 'Nahrávanie súborov',
	'RegisteredUsers'			=> 'registrovaní používatelia',
	'RightToUpload'				=> 'Oprávnenia na nahrávanie súborov:',
	'RightToUploadInfo'			=> '<code>admins</code> znamená, že nahrávať súbory môžu iba používatelia zo skupiny admins. <code>1</code> znamená, že nahrávanie je otvorené registrovaným používateľom. <code>0</code> znamená, že nahrávanie je vypnuté.',
	'UploadMaxFilesize'			=> 'Maximálna veľkosť súboru:',
	'UploadMaxFilesizeInfo'		=> 'Maximálna veľkosť každého súboru. Ak je táto hodnota 0, maximálnu nahrávateľnú veľkosť obmedzuje iba vaša konfigurácia PHP.',
	'UploadQuota'				=> 'Celková kvóta príloh:',
	'UploadQuotaInfo'			=> 'Maximálne miesto na disku dostupné pre prílohy celého webu, kde <code>0</code> znamená neobmedzené. Použité %1.',
	'UploadQuotaUser'			=> 'Kvóta úložiska na používateľa:',
	'UploadQuotaUserInfo'		=> 'Obmedzenie kvóty úložiska, ktorú môže nahrať jeden používateľ, kde <code>0</code> znamená neobmedzené.',

	'FileTypes'					=> 'Typy súborov',
	'UploadOnlyImages'			=> 'Povoliť nahrávanie iba obrázkov:',
	'UploadOnlyImagesInfo'		=> 'Umožní nahrávať na stránku iba súbory obrázkov.',
	'AllowedUploadExts'			=> 'Povolené typy súborov:',
	'AllowedUploadExtsInfo'		=> 'Povolené prípony na nahrávanie súborov oddelené čiarkou (t. j. <code>png, ogg, mp4</code>); inak sú povolené všetky prípony súborov.<br>Povolené prípony súborov by ste mali obmedziť na minimum potrebné na správne fungovanie vášho webu.',
	'CheckMimetype'				=> 'Kontrolovať typ MIME:',
	'CheckMimetypeInfo'			=> 'Niektoré prehliadače možno oklamať, aby predpokladali nesprávny typ MIME nahrávaných súborov. Táto možnosť zabezpečí, že takéto súbory budú odmietnuté.',
	'SvgSanitizer'				=> 'Čistič SVG:',
	'SvgSanitizerInfo'			=> 'Toto umožní čistiť súbory SVG, aby sa zabránilo nahrávaniu zraniteľností SVG/XML.',
	'TranslitFileName'			=> 'Transliterovať názvy súborov:',
	'TranslitFileNameInfo'		=> 'Ak je to možné a nie je potrebné používať znaky Unicode, veľmi odporúčame prijímať iba alfanumerické znaky v názvoch súborov.',
	'TranslitCaseFolding'		=> 'Previesť názvy súborov na malé písmená:',
	'TranslitCaseFoldingInfo'	=> 'Táto možnosť je účinná len pri aktívnej transliterácii.',

	'Thumbnails'				=> 'Miniatúry',
	'CreateThumbnail'			=> 'Vytvárať miniatúru:',
	'CreateThumbnailInfo'		=> 'Vytvorí miniatúru vo všetkých možných situáciách.',
	'ImageQuality'				=> 'Predvoľba kvality obrázka:',
	'ImageQualityInfo'			=> 'Kvalita pri zmenšení miniatúry. Predvoľby, ktoré vyberajú hodnoty pre jednotlivé kodeky a dosahujú porovnateľný vnemenný výsledok.',
	'MaxImageArea'				=> 'Maximálna plocha obrázka:',
	'MaxImageAreaInfo'			=> 'Maximálny počet pixelov, ktorý môže mať zdrojový obrázok. Tým sa obmedzuje spotreba pamäte pri rozbalovaní obrázka.<br><code>-1</code> znamená, že veľkosť obrázka sa nebude kontrolovať pred pokusom o zmenšenie. <code>0</code> znamená, že hodnota sa určí automaticky.',
	'MaxThumbWidth'				=> 'Maximálna šírka miniatúry v pixeloch:',
	'MaxThumbWidthInfo'			=> 'Vygenerovaná miniatúra neprekročí šírku nastavenú tu.',
	'MinThumbFilesize'			=> 'Minimálna veľkosť súboru miniatúry:',
	'MinThumbFilesizeInfo'		=> 'Pre obrázky menšie ako táto veľkosť sa miniatúra nevytvorí.',
	'MaxImageWidth'				=> 'Obmedzenie veľkosti obrázkov na stránkach:',
	'MaxImageWidthInfo'			=> 'Maximálna šírka, akú môže mať obrázok na stránkach, inak sa vygeneruje zmenšená miniatúra.',

	// Deleted module
	'DeletedObjectsInfo'		=> "Zoznam odstránených stránok, revízií a súborov.\n									Odstráňte alebo obnovte stránky, revízie alebo súbory z databázy kliknutím na odkaz <em>Vymazať</em>\n									or <em>Obnoviť</em> v príslušnom riadku. (Pozor, nevyžaduje sa potvrdenie odstránenia!)",

	// Filter module
	'FilterSettingsInfo'		=> 'Slová, ktoré sa na vašej wiki automaticky cenzúrujú.',
	'FilterSettingsUpdated'		=> 'Nastavenia spamového filtra boli aktualizované',

	'WordCensoringSection'		=> 'Cenzúra slov',
	'SPAMFilter'				=> 'Spamový filter:',
	'SPAMFilterInfo'			=> 'Zapnutie spamového filtra',
	'WordList'					=> 'Zoznam slov:',
	'WordListInfo'				=> 'Slovo alebo fráza <code>fragment</code>, ktorá má byť na čiernej listine (jedna na riadok)',

	// Log module
	'LogFilterTip'				=> 'Filtrovať udalosti podľa kritérií:',
	'LogAdvancedFilter'			=> 'Pokročilý filter',
	'LogLevel'					=> 'Úroveň',
	'LogLevelFilters'	=> [
		'1'		=> 'nie menej ako',
		'2'		=> 'nie viac ako',
		'3'		=> 'rovnaké',
	],
	'LogDate'					=> 'Dátum',
	'LogEvent'					=> 'Udalosť',
	'LogUsername'				=> 'Používateľské meno',
	'LogLevels'	=> [
		'1'		=> 'kritická',
		'2'		=> 'najvyššia',
		'3'		=> 'vysoká',
		'4'		=> 'stredná',
		'5'		=> 'nízka',
		'6'		=> 'najnižšia',
		'7'		=> 'ladenie',
	],

	'LogCollapse'        => 'zbaliť',
	'LogExpand'          => 'rozbaliť',
	'LogType'              => 'Typ',
	'LogSearch'            => 'Hľadať',
	'LogSearchPlaceholder' => 'hľadať správy...',
	'LogUserId'            => 'ID používateľa',
	'LogExactMatch'        => 'presná zhoda',
	'LogFrom'              => 'Od',
	'LogTo'                => 'Do',
	'LogSupportKey'        => 'Podporný kľúč',
	'LogContext'           => 'Kontext',
	'LogTarget'            => 'Cieľ',
	'LogUserAgent'         => 'Klient prehliadača',
	'LogReferer'           => 'Referer',
	'LogTotal'             => 'Spolu',
	'LogFilteredBy'        => 'Filtrované podľa',
	'LogClearFilter'       => 'Zrušiť filter',
	'LogActions'           => 'Akcie',
	'LogDelete'            => 'Vymazať',
	'LogDeleteConfirm'     => 'Vymazať tento záznam?',
	'LogDeleteSelected'    => 'Vymazať vybrané',
	'LogBulkAction'        => '— hromadná akcia —',
	'LogApply'             => 'Použiť',
	'LogExportCSV'         => 'Export do CSV',
	'LogExportJSON'        => 'Export do JSON',
	'LogPurged'            => 'Tabuľka záznamov bola skrátená.',
	'LogPurgedFiltered'     => 'Filtrom bolo vymazaných %1 záznamov.',
	'LogDeleted'           => 'Záznam bol vymazaný.',
	'LogDeletedBulk'        => 'Bolo vymazaných %1 záznamov.',
	'LogPurgeSection'      => 'Deštruktívne operácie',
	'LogPurgeWarning'      => 'Aktuálnemu zobrazeniu zodpovedá %1 záznamov. Používajte opatrne.',
	'LogPurgeConfirm'      => 'Rozumiem, že toto natrvalo odstráni záznamy',
	'LogPurgeFiltered'     => 'Vyčistiť podľa filtra',
	'LogPurgeFilteredConfirm' => 'Vymazať všetky záznamy zodpovedajúce aktuálnemu filtru? Táto akcia sa nedá vrátiť späť.',
	'LogPurgeAll'          => 'Vyčistiť CELÝ záznam',
	'LogPurgeAllConfirm'   => 'Vymazať KAŽDÝ záznam v databáze? Táto akcia sa nedá vrátiť späť.',
	'LogFindRelated'       => 'Nájsť súvisiace záznamy',
	'LogNoMatch'           => 'Aktuálnemu filtru nezodpovedá žiadny záznam.',

	'LogMarkAll'                => 'Označiť všetky riadky na tejto stránke',
	'LogMarkNone'               => 'Zrušiť označenie všetkých riadkov',
	'LogSelectRow'              => 'Označiť riadok',

	// Massemail module
	'MassemailInfo'				=> 'Tu môžete poslať správu e-mailom buď (1) všetkým svojim používateľom, alebo (2) všetkým používateľom konkrétnej skupiny, ktorí majú zapnuté prijímanie hromadných e-mailov. E-mail sa odošle na zadanú administratívnu e-mailovú adresu, pričom všetkým príjemcom sa pošle skrytá kópia (BCC). Predvolené nastavenie zahrňuje najviac 20 príjemcov v takomto e-maile. Ak je príjemcov viac ako 20, pošlú sa ďalšie e-maily. Ak posielate e-mail veľkej skupine ľudí, po odoslaní buďte trpezliví a neprerušujte načítanie stránky v polovici. Normálne trvá hromadný e-mail dlhý čas. Po dokončení skriptu dostanete upozornenie.',
	'LogMassemail'				=> 'Hromadný e-mail %1 odoslaný skupine / používateľovi ',
	'MassemailSend'				=> 'Odoslanie hromadného e-mailu',

	'NoEmailMessage'			=> 'Musíte zadať správu.',
	'NoEmailSubject'			=> 'Musíte zadať predmet správy.',
	'NoEmailRecipient'			=> 'Musíte zadať aspoň jedného používateľa alebo skupinu používateľov.',

	'MassemailSection'			=> 'Hromadný e-mail',
	'MessageSubject'			=> 'Predmet:',
	'MessageSubjectInfo'		=> '',
	'YourMessage'				=> 'Vaša správa:',
	'YourMessageInfo'			=> 'Upozorňujeme, že môžete zadať iba čistý text. Pred odoslaním sa odstráni všetko značkovanie.',

	'NoUser'					=> 'Žiadny používateľ',
	'NoUserGroup'				=> 'Žiadna skupina používateľov',

	'SendToGroup'				=> 'Poslať skupine:',
	'SendToUser'				=> 'Poslať používateľovi:',
	'SendToUserInfo'			=> 'Hromadné e-maily dostanú iba používatelia, ktorí administrátorom dovolili posielať im informácie. Táto možnosť je dostupná v ich nastaveniach používateľa v časti Notifikácie.',

	// System message module
	'SystemMessageInfo'			=> '',
	'SysMsgUpdated'				=> 'Systémová správa bola aktualizovaná',

	'SysMsgSection'				=> 'Systémová správa',
	'SysMsg'					=> 'Systémová správa:',
	'SysMsgInfo'				=> 'Váš text tu',

	'SysMsgType'				=> 'Typ:',
	'SysMsgTypeInfo'			=> 'Typ správy (CSS).',
	'SysMsgAudience'			=> 'Cieľová skupina:',
	'SysMsgAudienceInfo'		=> 'Cieľová skupina, ktorej sa systémová správa zobrazuje.',
	'EnableSysMsg'				=> 'Zapnúť systémovú správu:',
	'EnableSysMsgInfo'			=> 'Zobrazí systémovú správu.',

	// User approval module
	'ApproveNotExists'			=> 'Vyberte prosím aspoň jedného používateľa tlačidlom Nastaviť.',

	'LogUserApproved'			=> 'Používateľ ##%1## schválený',
	'LogUserBlocked'			=> 'Používateľ ##%1## zablokovaný',
	'LogUserDeleted'			=> 'Používateľ ##%1## odstránený z databázy',
	'LogUserCreated'			=> 'Vytvorený nový používateľ ##%1##',
	'LogUserUpdated'			=> 'Aktualizovaný používateľ ##%1##',
	'LogUserPasswordReset'		=> 'Heslo používateľa ##%1## bolo úspešne resetované',

	'UserApproveInfo'			=> 'Schváľte nových používateľov, skôr než sa budú môcť prihlásiť na web.',
	'Approve'					=> 'Schváliť',
	'Deny'						=> 'Zamietnuť',
	'Pending'					=> 'Čakajúci',
	'Approved'					=> 'Schválený',
	'Denied'					=> 'Zamietnutý',

	// DB Backup module
	'BackupStructure'			=> 'Štruktúra',
	'BackupData'				=> 'Údaje',
	'BackupFolder'				=> 'Priečinok',
	'BackupTable'				=> 'Tabuľka',
	'BackupCluster'				=> 'Klaster:',
	'BackupFiles'				=> 'Súbory',
	'BackupNote'				=> 'Poznámka:',
	'BackupSettings'			=> 'Určte požadovanú schému zálohy.<br>Koreňový klaster neovplyvňuje zálohu globálnych súborov ani zálohu súborov vyrovnávacej pamäte (ak sú vybrané, ukladajú sa vždy celé).<br><br><strong>Pozor</strong>: Aby sa pri určení koreňového klastra nestratili údaje z databázy, tabuľky z tejto zálohy nebudú prestavané, rovnako ako pri zálohovaní iba štruktúry tabuliek bez uloženia údajov. Na úplnú konverziu tabuliek do formátu zálohy musíte vytvoriť <em> úplnú zálohu databázy (štruktúra aj údaje) bez určenia klastra</em>.',
	'BackupCompleted'			=> 'Zálohovanie a archivovanie dokončené.<br>Súbory balíka zálohy boli uložené v podadresári %1.<br>Na jeho stiahnutie použite FTP (pri kopírovaní zachovajte štruktúru priečinkov a mená súborov).<br> Ak chcete obnoviť kópiu zálohy alebo odstrániť balík, prejdite na <a href="%2">Obnoviť databázu</a>.',
	'LogSavedBackup'			=> 'Uložená záloha databázy ##%1##',
	'Backup'					=> 'Záloha',
	'CantReadFile'				=> 'Súbor %1 sa nedá prečítať.',

	// DB Restore module
	'RestoreInfo'				=> 'Môžete obnoviť ktorýkoľvek z nájdených balíkov záloh alebo ich odstrániť zo servera.',
	'ConfirmDbRestore'			=> 'Chcete obnoviť zálohu %1?',
	'ConfirmDbRestoreInfo'		=> 'Prosím čakajte, môže to chvíľu trvať.',
	'RestoreWrongVersion'		=> 'Nesprávna verzia WackoWiki!',
	'DirectoryNotExecutable'	=> 'Adresár %1 nie je spustiteľný.',
	'BackupDelete'				=> 'Naozaj chcete odstrániť zálohu %1?',
	'BackupDeleteInfo'			=> '',
	'RestoreOptions'			=> 'Ďalšie možnosti obnovenia:',
	'RestoreOptionsInfo'		=> '* Pred obnovením <strong>zálohy klastra</strong> sa cieľové tabuľky neodstraňujú (aby sa nestratili údaje z klastrov, ktoré neboli zálohované). Počas obnovy sa preto vytvoria duplicitné záznamy. V normálnom režime sa všetky nahradia záznamami zo zálohy (pomocou SQL <code>REPLACE</code>), ale ak je toto políčko zaškrtnuté, všetky duplicity sa preskočia (aktuálne hodnoty záznamov zostanú zachované) a do tabuľky sa pridajú iba záznamy s novými kľúčmi (SQL <code>INSERT IGNORE</code>).<br><strong>Pozor</strong>: Pri obnovení úplnej zálohy webu nemá táto možnosť význam.<br><br>** Ak záloha obsahuje súbory používateľov (globálne aj na stránkach, súbory vyrovnávacej pamäte atď.), v normálnom režime pri obnovení nahradia existujúce súbory s rovnakými menami a uložia sa do rovnakého priečinka. Táto možnosť vám umožní uložiť si aktuálne kópie súborov a z zálohy obnoviť iba nové súbory (chýbajúce na serveri).',
	'IgnoreDuplicatedKeysNr'	=> 'Ignorovať duplicitné kľúče tabuľky (nemeniť)',
	'IgnoreSameFiles'			=> 'Ignorovať rovnaké súbory (nep prepísať)',
	'NoBackupsAvailable'		=> 'Nie sú dostupné žiadne zálohy.',
	'BackupEntireSite'			=> 'Celý web',
	'BackupRestored'			=> 'Záloha bola obnovená, súhrnná správa je nižšie. Ak chcete odstrániť tento balík zálohy, kliknite na',
	'BackupRemoved'				=> 'Vybraná záloha bola úspešne odstránená.',
	'LogRemovedBackup'			=> 'Odstránená záloha databázy ##%1##',

	'DbEngineInvalid'			=> 'Neplatný databázový engine, očakáva sa %1',
	'RestoreStarted'			=> 'Obnovenie spustené',
	'RestoreParameters'			=> 'Použité parametre',
	'IgnoreDuplicatedKeys'		=> 'Ignorovať duplicitné kľúče',
	'IgnoreDuplicatedFiles'		=> 'Ignorovať duplicitné súbory',
	'SavedCluster'				=> 'Uložený klaster',
	'DataProtection'			=> 'Ochrana údajov - %1 vynechané',
	'AssumeDropTable'			=> 'Predpokladať %1',
	'RestoreSQLiteDatabase'		=> 'Obnovuje sa databáza SQLite',
	'SQLiteDatabaseRestored'	=> 'Databáza bola úspešne obnovená z:',
	'RestoreTableStructure'		=> 'Obnovuje sa štruktúra tabuľky',
	'RunSqlQueries'				=> 'Vykonajú sa inštrukcie SQL:',
	'CompletedSqlQueries'		=> 'Hotovo. Spracované inštrukcie:',
	'NoTableStructure'			=> 'Štruktúra tabuliek nebola uložená - preskočiť',
	'RestoreRecords'			=> 'Obnoví sa obsah tabuliek',
	'ProcessTablesDump'			=> 'Iba stiahnuť a spracovať výpisy tabuliek',
	'Instruction'				=> 'Inštrukcia',
	'RestoredRecords'			=> 'záznamov:',
	'RecordsRestoreDone'		=> 'Hotovo. Celkovo záznamov:',
	'SkippedRecords'			=> 'Údaje neuložené - preskočiť',
	'RestoringFiles'			=> 'Obnovujú sa súbory',
	'DecompressAndStore'		=> 'Rozbaliť a uložiť obsah priečinkov',
	'HomonymicFiles'			=> 'súbory s rovnakým menom',
	'RestoreSkip'				=> 'preskočiť',
	'RestoreReplace'			=> 'nahradiť',
	'RestoreFile'				=> 'Súbor:',
	'RestoredFiles'				=> 'obnovených:',
	'SkippedFiles'				=> 'preskočených:',
	'FileRestoreDone'			=> 'Hotovo. Celkovo súborov:',
	'FilesAll'					=> 'všetkých:',
	'SkipFiles'					=> 'Súbory sa neukladajú - preskočiť',
	'RestoreDone'				=> 'OBNOVENIE DOKONČENÉ',

	'BackupCreationDate'		=> 'Dátum vytvorenia',
	'BackupPackageContents'		=> 'Obsah balíka',
	'BackupRestore'				=> 'Obnoviť',
	'BackupRemove'				=> 'Odobrať',
	'RestoreYes'				=> 'Áno',
	'RestoreNo'					=> 'Nie',
	'LogDbRestored'				=> 'Obnovená záloha databázy ##%1##.',

	'BackupArchived'			=> 'Záloha %1 bola archivovaná.',
	'BackupArchiveExists'		=> 'Archív zálohy %1 už existuje.',
	'LogBackupArchived'			=> 'Záloha ##%1## bola archivovaná.',

	// User module
	'UsersInfo'					=> 'Tu môžete meniť údaje svojich používateľov a určité osobitné možnosti.',

	'UsersAdded'				=> 'Používateľ pridaný',
	'UsersDeleteInfo'			=> 'Odstrániť používateľa:',
	'EditButton'				=> 'Upraviť',
	'UsersAddNew'				=> 'Pridať nového používateľa',
	'UsersDelete'				=> 'Naozaj chcete odstrániť používateľa %1?',
	'UsersDeleted'				=> 'Používateľ %1 bol vymazaný z databázy.',
	'UsersRename'				=> 'Premenovať používateľa %1 na',
	'UsersRenameInfo'			=> '* Poznámka: Zmena sa dotkne všetkých stránok priradených tomuto používateľovi.',
	'UsersUpdated'				=> 'Používateľ bol úspešne aktualizovaný.',

	'UserIP'					=> 'IP',
	'UserSignuptime'			=> 'Čas registrácie',
	'UserActions'				=> 'Akcie',
	'NoMatchingUser'			=> 'Žiadni používatelia nespĺňajú kritériá',

	'UserAccountNotify'			=> 'Informovať používateľa',
	'UserNotifySignup'			=> 'informovať používateľa o novom účte',
	'UserVerifyEmail'			=> 'nastaviť token potvrdenia e-mailu a pridať odkaz na overenie e-mailu',
	'UserReVerifyEmail'			=> 'Znovu poslať token potvrdenia e-mailu',

	// Groups module
	'GroupsInfo'				=> 'Z tohto panela môžete spravovať všetky svoje skupiny používateľov. Môžete odstrániť, vytvoriť a upravovať existujúce skupiny. Ďalej môžete vybrať vedúcich skupín, prepínať stav skupiny otvorená/skrytá/uzavretá a nastaviť názov a popis skupiny.',

	'LogMembersUpdated'			=> 'Aktualizovaní členovia skupiny',
	'LogMemberAdded'			=> 'Člen ##%1## pridaný do skupiny ##%2##',
	'LogMemberRemoved'			=> 'Člen ##%1## odstránený zo skupiny ##%2##',
	'LogGroupCreated'			=> 'Vytvorená nová skupina ##%1##',
	'LogGroupRenamed'			=> 'Skupina ##%1## premenovaná na ##%2##',
	'LogGroupRemoved'			=> 'Odstránená skupina ##%1##',

	'GroupsMembersFor'			=> 'Členovia skupiny',
	'GroupsDescription'			=> 'Popis',
	'GroupsModerator'			=> 'Moderátor',
	'GroupsOpen'				=> 'Otvorená',
	'GroupsActive'				=> 'Aktívna',
	'GroupsTip'					=> 'Kliknutím upravíte skupinu',
	'GroupsUpdated'				=> 'Skupiny boli aktualizované',
	'GroupsAlreadyExists'		=> 'Táto skupina už existuje.',
	'GroupsAdded'				=> 'Skupina bola úspešne pridaná.',
	'GroupsRenamed'				=> 'Skupina bola úspešne premenovaná.',
	'GroupsDeleted'				=> 'Skupina %1 a všetky súvisiace stránky boli vymazané z databázy.',
	'GroupsAdd'					=> 'Pridať novú skupinu',
	'GroupsRename'				=> 'Premenovať skupinu %1 na',
	'GroupsRenameInfo'			=> '* Poznámka: Zmena sa dotkne všetkých stránok priradených tejto skupine.',
	'GroupsDelete'				=> 'Naozaj chcete odstrániť skupinu %1?',
	'GroupsDeleteInfo'			=> '* Poznámka: Zmena sa dotkne všetkých členov priradených tejto skupine.',
	'GroupsIsSystem'			=> 'Skupina %1 patrí systému a nedá sa odstrániť.',
	'GroupsStoreButton'			=> 'Uložiť skupiny',
	'GroupsEditInfo'			=> 'Na úpravu zoznamu skupín vyberte príslušné tlačidlo.',

	'GroupAddMember'			=> 'Pridať člena',
	'GroupRemoveMember'			=> 'Odobrať člena',
	'GroupAddNew'				=> 'Pridať skupinu',
	'GroupEdit'					=> 'Upraviť skupinu',
	'GroupDelete'				=> 'Odobrať skupinu',

	'MembersAddNew'				=> 'Pridať nového člena',
	'MembersAdded'				=> 'Nový člen bol úspešne pridaný do skupiny.',
	'MembersRemove'				=> 'Naozaj chcete odstrániť člena %1?',
	'MembersRemoved'			=> 'Člen bol odstránený zo skupiny.',

	// Statistics module
	'DbStatSection'				=> 'Štatistiky databázy',
	'DbTable'					=> 'Tabuľka',
	'DbRecords'					=> 'Záznamy',
	'DbSize'					=> 'Veľkosť',
	'DbIndex'					=> 'Indexy',
	'DbTotal'					=> 'Spolu',

	'FileStatSection'			=> 'Štatistiky súborového systému',
	'FileFolder'				=> 'Priečinok',
	'FileFiles'					=> 'Súbory',
	'FileSize'					=> 'Veľkosť',
	'FileTotal'					=> 'Spolu',

	// Sysinfo module
	'SysInfo'					=> 'Informácie o verzii:',
	'SysParameter'				=> 'Parametre',
	'SysValues'					=> 'Hodnoty',

	'WackoVersion'				=> 'WackoWiki',
	'LastWackoUpdate'			=> 'Posledná aktualizácia',
	'ServerOS'					=> 'OS',
	'ServerName'				=> 'Názov servera',
	'WebServer'					=> 'Webový server',
	'HttpProtocol'				=> 'Protokol HTTP',
	'DbVersion'					=> 'Databáza',
	'SqlModesGlobal'			=> 'Globálne režimy SQL',
	'SqlModesSession'			=> 'Režimy SQL relácie',
	'IcuVersion'				=> 'ICU',
	'PhpVersion'				=> 'PHP',
	'MemoryLimit'				=> 'Pamäť',
	'UploadFilesizeMax'			=> 'Maximálna veľkosť nahrávaného súboru',
	'PostMaxSize'				=> 'Maximálna veľkosť POST',
	'MaxExecutionTime'			=> 'Maximálny čas behu',
	'SessionPath'				=> 'Cesta k reláciám',
	'PhpDefaultCharset'			=> 'Predvolená znaková sada PHP',
	'GZipCompression'			=> 'Kompresia GZip',
	'PhpExtensions'				=> 'Rozšírenia PHP',
	'ApacheModules'				=> 'Moduly Apache',

	// DB repair module
	'DbRepairSection'			=> 'Oprava databázy',
	'DbRepair'					=> 'Oprava databázy',
	'DbRepairInfo'				=> 'Tento skript môže automaticky vyhľadať a opraviť niektoré bežné problémy databázy. Oprava môže chvíľu trvať, preto prosím buďte trpezliví.',

	'DbOptimizeRepairSection'	=> 'Oprava a optimalizácia databázy',
	'DbOptimizeRepair'			=> 'Oprava a optimalizácia databázy',
	'DbOptimizeRepairInfo'		=> 'Tento skript sa môže pokúsiť databázu aj optimalizovať. V niektorých situáciách tým zlepší výkon. Oprava a optimalizácia databázy môže trvať dlho a počas optimalizácie je databáza zamknutá.',

	'TableOk'					=> 'Tabuľka %1 je v poriadku.',
	'TableNotOk'				=> 'Tabuľka %1 nie je v poriadku. Oznamuje nasledujúcu chybu: %2. Tento skript sa pokúsi tabuľku opraviť&hellip;',
	'TableRepaired'				=> 'Tabuľka %1 bola úspešne opravená.',
	'TableRepairFailed'			=> 'Tabuľku %1 sa nepodarilo opraviť. <br>Chyba: %2',
	'TableAlreadyOptimized'		=> 'Tabuľka %1 je už optimalizovaná.',
	'TableOptimized'			=> 'Tabuľka %1 bola úspešne optimalizovaná.',
	'TableOptimizeFailed'		=> 'Tabuľku %1 sa nepodarilo optimalizovať. <br>Chyba: %2',
	'TableNotRepaired'			=> 'Niektoré problémy databázy sa nepodarilo opraviť.',
	'RepairsComplete'			=> 'Opravy dokončené',

	// Inconsistencies module
	'InconsistenciesInfo'		=> 'Zobraziť a opraviť nekonzistentnosti, odstrániť osamotené záznamy alebo ich priradiť novému používateľovi / hodnote.',
	'Inconsistencies'			=> 'Nekonzistentnosti',
	'CheckDatabase'				=> 'Databáza',
	'CheckDatabaseInfo'			=> 'Kontroluje nekonzistentnosti záznamov v databáze.',
	'CheckFiles'				=> 'Súbory',
	'CheckFilesInfo'			=> 'Kontroluje opustené súbory, teda súbory, ktoré už nemajú žiadny odkaz v tabuľke súborov.',
	'Records'					=> 'Záznamy',
	'InconsistenciesNone'		=> 'Nenašli sa žiadne nekonzistentnosti údajov.',
	'InconsistenciesDone'		=> 'Nekonzistentnosti údajov boli vyriešené.',
	'InconsistenciesRemoved'	=> 'Odstránené nekonzistentnosti',
	'Check'						=> 'Skontrolovať',
	'Solve'						=> 'Vyriešiť',

	// Bad Behaviour module
	'BbInfo'					=> 'Zisťuje a blokuje nežiaduce prístupy na web, zamedzuje prístup automatizovaným spam botom.<br>Viac informácií nájdete na domovskej stránke %1.',
	'BbEnable'					=> 'Zapnúť Zlé správanie:',
	'BbEnableInfo'				=> 'Všetky ostatné nastavenia možno meniť v priečinku konfigurácie %1.',
	'BbStats'					=> 'Zlé správanie zablokovalo %1 pokusov o prístup za posledných 7 dní.',

	'BbSummary'					=> 'Prehľad',
	'BbLog'						=> 'Záznam',
	'BbSettings'				=> 'Nastavenia',
	'BbWhitelist'				=> 'Zoznam povolených',

	// --> Log
	'BbHits'					=> 'Zásahy',
	'BbRecordsFiltered'			=> 'Zobrazuje sa %1 z %2 záznamov filtrovaných podľa',
	'BbStatus'					=> 'Stav',
	'BbBlocked'					=> 'Zablokované',
	'BbPermitted'				=> 'Povolené',
	'BbIp'						=> 'IP',
	'BbGetPost'					=> 'GET/POST',
	'BbUri'						=> 'URI',
	'BbRecordsAll'				=> 'Zobrazujú sa všetky %1 záznamov',
	'BbShow'					=> 'Zobraziť',
	'BbIpDateStatus'			=> 'IP/Dátum/Stav',
	'BbHeaders'					=> 'Hlavičky',
	'BbEntity'					=> 'Entita',

	'BbSearchPlaceholder'        => 'Hľadať UA, URI, IP, host, support_key, status…',
	'BbFilterAnyCategory'        => 'Ľubovoľná kategória',
	'BbFilterAnyMethod'          => 'Ľubovoľná metóda',
	'BbFilterAnyStatus'          => 'Ľubovoľný stav',
	'BbFilterBlockedOnly'        => 'Iba zablokované',
	'BbFilterPermittedOnly'      => 'Iba povolené',
	'BbFilterApply'              => 'Použiť',
	'BbFilterClear'              => 'Zrušiť filtre',
	'BbChipSearch'               => 'Hľadať',
	'BbChipCategory'             => 'Kategória',
	'BbChipMethod'               => 'Metóda',
	'BbChipStatus'               => 'Stav',
	'BbChipRemove'               => 'Odobrať tento filter',
	'BbFilterByCategory'         => 'Filtrovať podľa tejto kategórie',
	'BbSearchBySupportKey'       => 'Hľadať podľa tohto podporného kľúča',

	// === Check flag (operator-marked records, exempt from autodelete) ===
	'BbFilterAnyCheck'         => 'Ľubovoľný stav označenia',
	'BbFilterCheckedOnly'      => 'Iba označené',
	'BbFilterUncheckedOnly'    => 'Iba neoznačené',
	'BbChipCheck'              => 'Stav označenia',
	'BbChecked'                => 'označené',
	'BbUnchecked'              => 'neoznačené',
	'BbActionCheck'            => 'označiť',
	'BbActionUncheck'          => 'zrušiť označenie',
	'BbRowChecked'             => 'Záznam označený',
	'BbRowUnchecked'           => 'Označenie záznamu zrušené',
	'BbRowCheckedHint'         => 'Tento záznam je označený — je vyňatý z automatického čistenia',
	'BbRowUncheckedHint'       => 'Označte tento záznam, aby sa zachoval pri automatickom čistení',
	'BbBulkCheckSelected'      => 'Označiť',
	'BbBulkUncheckSelected'    => 'Zrušiť označenie',
	'BbBulkChecked'            => 'Označených %1 záznamov',
	'BbBulkUnchecked'          => 'Zrušené označenie %1 záznamov',

	// --> Whitelist
	'BbOptionsSaved'			=> 'Možnosti uložené.',
	'BbWhitelistHint'			=> 'Nevhodné pridanie do zoznamu povolených VÁM ODHALÍ spám alebo spôsobí, že Zlé správanie úplne prestane fungovať! NEPRIDÁVAJTE do zoznamu povolených, pokiaľ si na 100 % nie ste istí, že by ste mali.',
	'BbIpAddress'				=> 'IP adresa',
	'BbIpAddressInfo'			=> 'IP adresy alebo rozsahy adries vo formáte CIDR, ktoré sa pridajú do zoznamu povolených (jedna na riadok)',
	'BbUrl'						=> 'URL',
	'BbUrlInfo'					=> 'Časti URL začínajúce sa / za názvom hostiteľa vášho webu (jedna na riadok)',
	'BbUserAgent'				=> 'Klient prehliadača',
	'BbUserAgentInfo'			=> 'Reťazce user agent, ktoré sa pridajú do zoznamu povolených (jedna na riadok)',

	// --> Settings
	'BbSettingsUpdated'			=> 'Nastavenia Zlého správania boli aktualizované',
	'BbLogRequest'				=> 'Zaznamenávať HTTP požiadavku',
	'BbLogVerbose'				=> 'Podrobný',
	'BbLogNormal'				=> 'Normálny (odporúčané)',
	'BbLogOff'					=> 'Nezaznamenávať (neodporúčané)',
	'BbSecurity'				=> 'Bezpečnosť',
	'BbStrict'					=> 'Prísna kontrola',
	'BbStrictInfo'				=> 'blokuje viac spamu, ale môže zablokovať aj niektorých ľudí',
	'BbOffsiteForms'			=> 'Povoliť odosielanie formulárov z iných webov',
	'BbOffsiteFormsInfo'		=> 'potrebné pre OpenID; zvyšuje prijímaný spam',
	'BbHttpbl'					=> 'http:BL',
	'BbHttpblInfo'				=> 'Na používanie funkcií http:BL programu Zlé správanie musíte mať %1',
	'BbHttpblKey'				=> 'Prístupový kľúč http:BL',
	'BbHttpblThreat'			=> 'Minimálna úroveň hrozby (odporúča sa 25)',
	'BbHttpblMaxage'			=> 'Maximálny vek údajov (odporúča sa 30)',
	'BbReverseProxy'			=> 'Reverzný proxy / vyvažovač zaťaženia',
	'BbReverseProxyInfo'		=> 'Ak používate Zlé správanie za reverzným proxy, vyvažovačom zaťaženia, akcelerátorom HTTP, vyrovnávacou pamäťou obsahu alebo podobnou technológiou, zapnite možnosť Reverzný proxy.<br>Ak máte medzi svojím serverom a verejným internetom reťazec dvoch alebo viacerých reverzných proxy serverov, musíte uviesť <em>všetky</em> rozsahy IP adries (vo formáte CIDR) všetkých svojich proxy serverov, vyvažovačov zaťaženia a pod. Inak nemusí byť Zlé správanie schopné určiť skutočnú IP adresu klienta.<br>Vaše reverzné proxy servery navyše musia nastaviť IP adresu internetového klienta, od ktorého dostali požiadavku, v HTTP hlavičke. Ak neuvediete hlavičku, použije sa %1. Väčšina proxy serverov už podporuje X-Forwarded-For a potom by ste museli iba zabezpečiť, že je na proxy serveroch zapnutá. Ďalšie bežne používané názvy hlavičiek sú %2 a %3.',
	'BbReverseProxyEnable'		=> 'Zapnúť reverzný proxy',
	'BbReverseProxyHeader'		=> 'Hlavička s IP adresou klienta z internetu',
	'BbReverseProxyAddresses'	=> 'IP adresy alebo rozsahy adries vo formáte CIDR pre vaše proxy servery (jedna na riadok)',

	'BbBehavioral'           => 'Analýza správania',
	'BbEnableBehavioral'     => 'Zapnúť analýzu správania (anomálie frekvencie, striedajúce sa UA/IP)',
	'BbEnableBehavioralInfo' => 'Sleduje vzorce požiadaviek v rámci relácie. Bezpečné ponechať zapnuté.',
	'BbEnableFingerprinting' => 'Zapnúť identifikáciu odtlačkov TLS/HTTP/2 (JA3, H2, poradie hlavičiek)',
	'BbEnableFingerprintingInfo' => 'Blokuje iba známe zlé odtlačky. Vyžaduje enable_fingerprinting=true. Môže spôsobiť falošné poplachy v starých prehliadačoch a proxy serveroch.',
	'BbInspectJson'          => 'Kontrolovať tela požiadaviek JSON na útoky',
	'BbInspectJsonInfo'      => 'VAROVANIE: Preruší AJAX/JSON API (wiki markup, úryvky kódu spôsobia falošné poplachy). Nechajte VYPNUTÉ.',
	'BbInspectMultipart'     => 'Kontrolovať tela multipart/form-data na útoky',
	'BbInspectMultipartInfo' => 'VAROVANIE: Preruší nahrávanie súborov. Nechajte VYPNUTÉ.',

	'BbEnableClientHints'      => 'Zapnúť kontrolu Client Hints',
	'BbEnableClientHintsInfo'  => 'Overí hlavičky Sec-CH-UA voči User-Agent, aby odhalil podvrhnuté prehliadače (Chrome 89+).',
	'BbEnableAgentic'          => 'Zapnúť detekciu správania AI agentov',
	'BbEnableAgenticInfo'      => 'Odhalí vzorce AI agentov: najprv premýšľať a potom načítať, nelineárna navigácia, presné zacielenie.',
	'BbStrictSearchEngines'    => 'Prísne vyhľadávacie stroje',
	'BbStrictSearchEnginesInfo' => 'Pred povolením neoverených botov vyhľadávacích strojov (Googlebot, Bingbot, …) použije prísnejšie kontroly.',
	'BbEnableDynamicIp'        => 'Zapnúť načítavanie dynamických rozsahov IP',
	'BbEnableDynamicIpInfo'    => 'Načíta oficiálne rozsahy IP od Google, Bing, OpenAI, Anthropic, Apple a pod. (uložené 24 h, pri nedostupnosti 7 dní).',

	'BbAiCrawlers'           => 'Ovládanie AI crawlerov',
	'BbBlockUnverifiedAi'    => 'Blokovať neoverené AI crawlery',
	'BbBlockUnverifiedAiInfo' => 'Blokuje AI crawlery, ktoré neprejdu overením DNS/IP (podvrhnuté boty).',
	'BbStrictAi'             => 'Prísny režim AI (blokuje aj overené nepovolené AI)',
	'BbStrictAiInfo'         => 'Blokuje VŠETKY AI crawlery, ktoré nie sú v zozname povolených, aj keď sú overené.',
	'BbAllowedAiCrawlers'    => 'Povolené tokeny AI crawlerov (jeden na riadok)',
	'BbAllowedAiCrawlersInfo' => 'Tokeny: GPTBot, ClaudeBot, Google-Extended, PerplexityBot, Meta-ExternalAgent, Applebot-Extended, CCBot, ia_archiver',

	'BbDnsbl'                => 'DNSBL / http:BL',
	'BbDnsblEnabled'         => 'Zapnúť kontroly DNSBL',
	'BbDnsblLists'           => 'Zoznamy DNSBL (jeden na riadok)',
	'BbDnsblListsInfo'       => 'Predvolené: zen.spamhaus.org, bl.spamcop.net',

	'BbRateLimits'           => 'Obmedzovanie frekvencie',
	'BbRateLimitEnabled'     => 'Zapnúť obmedzovanie frekvencie',
	'BbRateGlobalRequests'   => 'Celkový počet požiadaviek za obdobie',
	'BbRateGlobalWindow'     => 'Celkové obdobie (sekundy)',
	'BbRatePerMinuteRequests'=> 'Požiadavky za minútu',
	'BbRatePerMinuteWindow'  => 'Obdobie jednej minúty (sekundy)',
	'BbRatePostRequests'     => 'Požiadavky POST za obdobie',
	'BbRatePostWindow'       => 'Obdobie POST (sekundy)',
	'BbRateLoginRequests'    => 'Prihlasovacie požiadavky za obdobie',
	'BbRateLoginWindow'      => 'Obdobie prihlásenia (sekundy)',

	'BbChallenge'            => 'Systém výziev',
	'BbChallengeEnabled'     => 'Zapnúť výzvy',
	'BbChallengeProvider'    => 'Poskytovateľ výziev',
	'BbChallengeSiteKey'     => 'Kľúč stránky',
	'BbChallengeSecretKey'   => 'Tajný kľúč',
	'BbRecaptchaMinScore'    => 'Minimálne skóre reCAPTCHA v3',

	'BbPerformance'          => 'Výkon',
	'BbSkipExtensions'       => 'Preskočiť prípony (jedna na riadok)',
	'BbSkipPaths'            => 'Preskočiť predpony ciest (jedna na riadok)',

	'BbGeoip'                => 'Blokovanie GeoIP / ASN',
	'BbGeoipEnabled'         => 'Zapnúť vyhľadávanie GeoIP',
	'BbGeoipDbPath'          => 'Cesta k databáze MaxMind',
	'BbBlockedCountries'     => 'Blokované krajiny (kódy ISO, jedna na riadok)',
	'BbBlockedAsns'          => 'Blokované ASN (jedno na riadok)',

	'BbBlockPage'                  => 'Stránka blokovania',
	'BbShowDetailedBlockPage'      => 'Zobraziť podrobnú stránku blokovania',
	'BbShowDetailedBlockPageInfo'  => 'Na stránke blokovania zobrazí dôvod, URI požiadavky a technický podporný kľúč. Odporúčané na produkcii.',
	'BbShowContactInfo'            => 'Zobraziť kontaktné údaje na stránke blokovania',
	'BbShowContactInfoInfo'        => 'Zobrazí e-mail administrátora na stránke blokovania (účinné len pri zapnutej podrobnej stránke blokovania).',
	'BbSettingsSaveFailed'         => 'Nastavenia Zlého správania sa nepodarilo uložiť',

	// === Basic section ===
	'BbBasicSection'      => 'Základné nastavenia',
	'BbAdvancedSection'   => 'Pokročilé nastavenia',
	'BbAdvancedHint'      => 'Väčšina prevádzkovateľov by tieto nastavenia nemala meniť.',

	// === Basic knobs ===
	'BbPreset'            => 'Predvoľba botov',
	'BbPresetInfo'        => 'Ktoré boty rozpoznávať. "minimal" (predvolené) je najrýchlejšie; "full" je najdôslednejšie.',
	'BbStrictness'        => 'Postoj k blokovaniu',
	'BbStrictnessInfo'    => 'iba sledovanie zaznamenáva, ale nič neblokuje; normálny blokuje overených útočníkov; prísny blokuje agresívne.',
	'BbLoggingMode'       => 'Zaznamenávanie',
	'BbLoggingModeInfo'   => 'Normálny (odporúčané), Podrobný (zaznamenáva každú požiadavku), Vypnutý',
	'BbLogModeNormal'     => 'Normálny',
	'BbLogModeVerbose'    => 'Podrobný',
	'BbLogModeOff'        => 'Vypnutý',
	'BbBehindProxy'       => 'Web je za reverzným proxy alebo CDN',
	'BbBehindProxyInfo'   => 'Zapnite, ak ste za Cloudflare, AWS, GCP, Fastly a pod. V pokročilých nastaveniach musíte pridať rozsahy IP proxy serverov — bez nich sa nedajú určiť skutočné IP adresy klientov.',

	// === Advanced section headers ===
	'BbAdvCore'           => 'Jadro',
	'BbAdvReverseProxy'   => 'Reverzný proxy',
	'BbAdvAiCrawlers'     => 'AI crawlery',
	'BbAdvBotCategories'  => 'Kategorie botov',
	'BbAdvDnsVerification'=> 'Overenie DNS',
	'BbAdvRateLimits'     => 'Obmedzovanie frekvencie',
	'BbAdvHeadDetection'  => 'Detekcia požiadaviek HEAD',
	'BbAdvAssetScraping'  => 'Detekcia zberu súborov',
	'BbAdvDynamicIp'      => 'Dynamické rozsahy IP',
	'BbAdvOnDemandRefresh'=> 'Obnova IP na požiadanie',
	'BbAdvHttpbl'         => 'Project Honeypot http:BL',
	'BbAdvDnsbl'          => 'DNSBL',
	'BbAdvChallenge'      => 'Výzva / CAPTCHA',
	'BbAdvPerformance'    => 'Výkon',
	'BbAdvGeoip'          => 'Blokovanie GeoIP / ASN',
	'BbAdvFingerprints'   => 'Odtlačky TLS / HTTP/2',
	'BbAdvCustomRules'    => 'Vlastné pravidlá',
	'BbAdvBlockPage'      => 'Stránka blokovania',

	// === on_demand_ip_refresh cloud providers ===
	'BbCloudProviderAws'        => 'AWS',
	'BbCloudProviderCloudflare' => 'Cloudflare',
	'BbCloudProviderFastly'     => 'Fastly',
	'BbCloudProviderGcp'        => 'Google Cloud',
	'BbCloudProvidersInfo'      => 'Obmedzte obnovu na požiadanie len na určitých poskytovateľov. Prázdne = všetci štyria.',

	// === Log retention ===
	'BbAdvLogRetention'              => 'Uchovávanie záznamov',
	'BbLogRetentionEnabled'          => 'Zapnúť automatické čistenie záznamov',
	'BbLogRetentionEnabledInfo'      => 'Pravidelne maže riadky záznamov, ktoré sú staršie ako obdobie uchovávania. Odporúčané pre weby bez prístupu k cron.',
	'BbLogRetentionMaxAgeDays'       => 'Obdobie uchovávania (dni)',
	'BbLogRetentionMaxAgeDaysInfo'   => 'Riadky staršie ako toto sa mažú. Predvolené: 7. Bežné hodnoty: 7, 14, 30, 90.',
	'BbLogRetentionMaxRows'          => 'Maximálny počet riadkov (0 = bez limitu)',
	'BbLogRetentionMaxRowsInfo'      => 'Ak je nastavené, najstaršie riadky sa mažu vždy, keď tabuľka prekročí túto veľkosť, bez ohľadu na ich vek. Užitočné pre silno navštevované weby.',
	'BbLogRetentionProbability'       => 'Menovateľ pravdepodobnosti (1 z N)',
	'BbLogRetentionProbabilityInfo'   => 'Kontrolu zastarania vykoná 1 z N požiadaviek. Vyššia hodnota = menšie zaťaženie databázy. Predvolené: 1000.',
	'BbLogRetentionMinInterval'      => 'Minimálny interval medzi čisteniami (sekundy)',
	'BbLogRetentionMinIntervalInfo'  => 'Najnižšia hranica frekvencie čistenia. Predvolené: 21600 (6 h).',
	'BbLogRetentionLockTtl'          => 'TTL zámku čistenia (sekundy)',
	'BbLogRetentionLockTtlInfo'      => 'Ako dlho sa drží zámok čistenia. Predvolené: 600 (10 min).',

	// === misc new fields ===
	'BbDnsVerificationEnabled'  => 'Zapnúť overenie DNS',
	'BbDnsVerificationInfo'     => 'Overí tvrdenia botov (napr. Googlebot) spätným vyhľadaním DNS. Odhalí podvrhnuté boty.',
	'BbDnsTimeoutMs'            => 'Časový limit vyhľadávania DNS (ms)',
	'BbDnsPositiveTtl'          => 'TTL kladnej vyrovnávacej pamäte (sekundy)',
	'BbDnsNegativeTtl'          => 'TTL zápornej vyrovnávacej pamäte (sekundy)',
	'BbDnsRequireForward'       => 'Vyžadovať forward-confirm (zhoda PTR a A záznamu)',
	'BbDnsRequireForwardInfo'   => 'Odhalí podvrhovanie PTR, ale pridáva oneskorenie a riziko falošných poplachov pri IPv6.',

	'BbHeadRefererExemptPaths'  => 'Cesty oslobodené od HEAD (jedna na riadok)',
	'BbHeadRefererExemptInfo'   => 'Cesty, kde je HEAD bez Referera legitímny (napr. /api/, /wp-json/).',

	'BbAssetExtensionsLabel'    => 'Prípony chránených súborov (jedna na riadok)',
	'BbAssetExtensionsInfo'     => 'Typy súborov, ktoré sa sledujú na priamy zber bez načítania stránok.',

	'BbOnDemandBotIds'          => 'ID botov na obnoviť (prázdne = všetky)',
	'BbOnDemandBotIdsInfo'      => 'Obmedte obnovu na konkrétnych botov. Nechajte prázdne, ak chcete obnoviť všetky registrované boty.',
	'BbOnDemandProbability'     => 'Menovateľ pravdepodobnosti (1 z N)',
	'BbOnDemandMinAge'          => 'Minimálny vek vyrovnávacej pamäte (sekundy)',
	'BbOnDemandLockTtl'         => 'TTL zámku (sekundy)',
	'BbOnDemandCacheTtl'        => 'TTL vyrovnávacej pamäte (sekundy)',
	'BbOnDemandFeedTimeout'     => 'Časový limit načítania kanála (sekundy)',

	'BbDynamicIpTtl'            => 'TTL vyrovnávacej pamäte (sekundy)',
	'BbDynamicIpFeeds'          => 'Kanály na obnoviť (jeden na riadok)',

	// === Time-window selector / dashboards ===
	'BbLastSeen'             => 'Naposledy videný',
	'BbSeverity'             => 'Závažnosť',
	'BbStatusBreakdown'      => 'Rozdelenie podľa stavu',
	'BbBotBreakdown'         => 'Rozdelenie podľa botov',
	'BbTopBlocked'           => 'Najviac zablokované IP',
	'BbGeoSummary'           => 'Geografický súhrn',
	'BbCountry'              => 'Krajina',
	'BbAsn'                  => 'ASN',
	'BbVerifiedPct'          => 'Overené %',
	'BbNoData'               => 'Pre vybrané obdobie nie sú žiadne údaje',
	'BbCategory'             => 'Kategória',
	'BbResponseTime'         => 'Čas odozvy',
	'BbDateCol'              => 'Čas / IP / Stav',
	'BbSelectRow'            => 'Označiť riadok',

	// === Active-filter chips ===
	'BbChipSlow'             => 'Iba pomalé',
	'BbChipDate'             => 'Rozsah dátumov',
	'BbChipResolved'         => 'Vyriešené',
	'BbChipStatusCode' => 'Kód stavu',
	'BbChipIp'         => 'IP',
	'BbChipUa'         => 'UA',
	'BbChipUri'        => 'URI',
	'BbChipJa3'        => 'JA3',
	'BbChipAsn'        => 'ASN',
	'BbChipCountry'    => 'Krajina',

	// === Manage view additions ===
	'BbViewHeaders'          => 'Zobraziť hlavičky',
	'BbViewBody'             => 'Zobraziť telo',
	'BbViewContentLabel'     => 'Obsah',
	'BbViewModeFull'         => 'Celé (vždy zobrazené)',
	'BbViewModeTeaser'       => 'Ukážka (kliknutím sa rozšíri)',
	'BbViewModeHidden'       => 'Skryté (zobrazí sa na požiadanie)',
	'BbHide'                 => 'skryť',
	'BbChars'                => 'znakov',

	// === Custom rules ===
	'BbCustomRules'                => 'Vlastné pravidlá',
	'BbCustomRulesLabel'           => 'Vlastné pravidlá (jeden JSON objekt na riadok)',
	'BbCustomRulesInfo'            => 'Každý riadok je JSON objekt s kľúčmi: type (ip|ua_regex|ua_contains|asn|country|header), value, action (allow|block|challenge|log) a id. Príklad: {"type":"ua_regex","value":"/Googlebot/i","action":"log","id":"audit_googlebot"}',

	// === Body scan ===
	'BbBodyScanSkipFields'         => 'Polia vynechané pri skenovaní tela',
	'BbBodyScanSkipFieldsInfo'     => 'Názov poľa na riadok. Uvedené polia sa vynechajú pri kontrole tela proti SQL/XSS.',

	// === Advanced filters ===
	'BbAdvancedFilters'     => 'Pokročilé filtre',
	'BbDateFrom'            => 'Od',
	'BbDateTo'              => 'Do',
	'BbJa3'                 => 'Hash JA3',
	'BbSlowOnly'            => 'Iba pomalé požiadavky (>1 s)',

	// === Resolved workflow ===
	'BbResolvedActive'      => 'Iba aktívne',
	'BbResolvedOnly'        => 'Iba vyriešené',
	'BbResolvedAll'         => 'Aktívne + vyriešené',
	'BbResolved'            => 'vyriešené',
	'BbActionResolve'       => 'označiť ako vyriešené',
	'BbActionUnresolve'     => 'zrušiť vyriešenie',
	'BbRowResolved'         => 'Záznam označený ako vyriešený',
	'BbRowUnresolved'       => 'Záznam označený ako nevyriešený',

	// === Bulk actions ===
	'BbBulkDeleteSelected'      => 'Vymazať vybrané',
	'BbBulkWhitelistSelected'   => 'Pridať IP do zoznamu povolených',
	'BbBulkResolveSelected'     => 'Označiť ako vyriešené',
	'BbBulkUnresolveSelected'   => 'Označiť ako nevyriešené',
	'BbBulkHint'                => 'Najprv označte riadky a potom kliknite na akciu.',
	'BbNoItemsSelected'         => 'Nie sú vybraté žiadne položky',
	'BbBulkDeleted'             => 'Vymazaných %1 záznamov',
	'BbBulkWhitelisted'         => 'Do zoznamu povolených pridaných %1 IP',
	'BbBulkResolved'            => 'Označených %1 záznamov ako vyriešené',
	'BbBulkUnresolved'          => 'Označených %1 záznamov ako nevyriešené',
	'BbMarkAll'                 => 'Označiť všetky riadky na tejto stránke',
	'BbMarkNone'                => 'Zrušiť označenie všetkých riadkov',

	'BbBulkFailed'              => 'Vybrané riadky sa nepodarilo aktualizovať. Skontrolujte databázu alebo to skúste znova.',
	'BbBulkWhitelistedNone'     => 'Neprišlo sa pridať žiadna nová IP — všetky vybrané IP už boli v zozname povolených.',

	// === Verified badge ===
	'BbVerified'             => 'overené',
	'BbUnverified'           => 'neoverené',

	// === ResultCode enum mapping (BbStatus_<code>) ===
	'BbStatus_allowed'                    => 'Požiadavka povolená',
	'BbStatus_blocked.bot'                => 'Známy bot zablokovaný',
	'BbStatus_blocked.ai_crawler'         => 'AI crawler zablokovaný',
	'BbStatus_blocked.seo_crawler'        => 'SEO crawler zablokovaný',
	'BbStatus_blocked.malicious_ua'       => 'Nebezpečný User-Agent',
	'BbStatus_blocked.attack_pattern'     => 'Zistená útočná obsahová časť',
	'BbStatus_blocked.dnsbl'              => 'Zhoda DNSBL',
	'BbStatus_blocked.httpbl'             => 'Zhoda http:BL',
	'BbStatus_blocked.behavioral'         => 'Anomália správania',
	'BbStatus_blocked.fingerprint'        => 'Zlý odtlačok',
	'BbStatus_blocked.rate_limit'         => 'Prekročený limit frekvencie',
	'BbStatus_blocked.custom_rule'        => 'Zhoda vlastného pravidla',
	'BbStatus_blocked.geoip'              => 'Blokovanie GeoIP',
	'BbStatus_blocked.residential_proxy'  => 'Rezidentný proxy zablokovaný',
	'BbStatus_challenge.required'         => 'Vyžadovaná výzva',
	'BbStatus_challenge.failed'           => 'Výzva zlyhala',
	'BbStatus_error.internal'             => 'Vnútorná chyba',
	'BbStatus_error.configuration'        => 'Chyba konfigurácie',

	// === Time-window tabs ===
	'BbWindow24h' => 'Posledných 24 hodín',
	'BbWindow7d'  => 'Posledných 7 dní',
	'BbWindow30d' => 'Posledných 30 dní',
	'BbWindowAll' => 'Celé obdobie',

	// === Preset dropdown ===
	'BbPresetMinimal'        => 'Minimálna (predvolené)',
	'BbPresetFull'           => 'Úplná',
	'BbPresetVerifiedOnly'   => 'Iba overené',
	'BbPresetNoAi'           => 'Bez AI',
	'BbPresetNoSeo'          => 'Bez SEO',
	'BbPresetEuOnly'         => 'Iba EÚ',
	'BbPresetHumanOnly'      => 'Iba ľudia',
	'BbPresetCustom'         => 'Vlastná',

	// === Strictness dropdown ===
	'BbStrictnessMonitorOnly' => 'Iba sledovanie',
	'BbStrictnessNormal'      => 'Normálny',
	'BbStrictnessStrict'      => 'Prísny',

	// === Challenge provider dropdown ===
	'BbChallengeProviderBuiltin'   => 'Vstavané (PoW)',
	'BbChallengeProviderHcaptcha'  => 'hCaptcha',
	'BbChallengeProviderRecaptcha' => 'reCAPTCHA v3',
	'BbChallengeProviderTurnstile' => 'Cloudflare Turnstile',

	// === Head Request Detection (newly translated form labels) ===
	'BbEnableHeadRequest'        => 'Zapnúť detekciu požiadaviek HEAD',
	'BbHeadRequireReferer'       => 'Vyžadovať Referer pri HEAD',
	'BbHeadFloodThreshold'       => 'Prahová hodnota záplavy (na reláciu)',
	'BbHeadProbeThreshold'       => 'Prahová hodnota sondovania (na IP / 5 min)',

	// === Asset Scraping (newly translated form labels) ===
	'BbEnableAssetScraping'        => 'Zapnúť detekciu zberu súborov',
	'BbAssetNoRefererThreshold'    => 'Prahová hodnota bez referera (na IP / hodinu)',
	'BbAssetOnlySessionThreshold'  => 'Prahová hodnota relácie iba so súbormi',
	'BbAssetPatternThreshold'      => 'Prahová hodnota sekvenčného vzoru (na IP / 5 min)',

	// === Dynamic IP Ranges ===
	'BbEnableDynamicIpRanges' => 'Zapnúť dynamické rozsahy IP',

	// === On-demand IP Refresh ===
	'BbEnableOnDemandRefresh'    => 'Zapnúť obnovu na požiadanie',
	'BbOnDemandRefreshInfo'      => 'Obnoví vyrovnávaciu pamäť rozsahov IP počas požiadaviek. Použite, ak nemáte prístup k cron.',
	'BbOnDemandBotIdsPlaceholder' => 'googlebot, gptbot, claude…',

	// === Fingerprint field labels ===
	'BbFpBadJa3'          => 'Zlý JA3',
	'BbFpBadH2'           => 'Zlý H2',
	'BbFpBotHeaderOrders' => 'Poradie hlavičiek botov',
	'BbFpExpectedJa3'     => 'Očakávaný JA3',

	// === Bot category list titles + hint ===
	'BbListBlocked'   => 'Zablokované',
	'BbListChallenge' => 'Výzva (CAPTCHA)',
	'BbListLogOnly'   => 'Iba záznam (bez vynucovania)',
	'BbListAllowed'   => 'Výslovne povolené',
	'BbListHint'      => 'Kategorie v tomto zozname dostanú akciu bez ohľadu na predvolenú akciu kategórie.',

	// === Bot category dropdown labels (manage filter) ===
	'BbCatSearchEngine'    => 'Vyhľadávací stroj',
	'BbCatAiCrawler'       => 'AI crawler',
	'BbCatSocialCrawler'   => 'Sociálny crawler',
	'BbCatSeoCrawler'      => 'SEO crawler',
	'BbCatArchiveCrawler'  => 'Archívny crawler',
	'BbCatMonitoring'      => 'Monitorovanie',
	'BbCatFeedReader'      => 'Čítačka kanálov',
	'BbCatShoppingCrawler' => 'Obchodný crawler',
	'BbCatCloudInfra'      => 'Cloudová infrastruktúra',
	'BbCatSecurityScanner' => 'Bezpečnostný skener',
	'BbCatResidentialProxy'=> 'Rezidentný proxy',
	'BbCatMalicious'       => 'Nebezpečný',
	'BbCatUnknown'         => 'Neznámy',

	// === Placeholders ===
	'BbJa3Placeholder' => '32-znakový hash',

	// === Summary severity group labels ===
	'BbSevAttackPatterns' => 'Útočné vzory',
	'BbSevChallenges'     => 'Vydané výzvy',
	'BbSevPermitted'      => 'Povolené',
	'BbSevErrors'         => 'Chyby',

	// === Summary table column (was used but missing from set) ===
	'BbCategories' => 'Kategorie',

	'BbResultBreakdown'    => 'Rozdelenie výsledkov',
	'BbBreakdownBlocked'   => 'Zablokované',
	'BbBreakdownMonitored' => 'Monitorované',
	'BbBreakdownAllowed'   => 'Povolené',
	'BbViewAllInLog'       => 'Zobraziť všetko v zázname',
	'BbAllowedHintVerbose' => 'Povolená prevádzka sa zaznamenáva iba vtedy, keď je zapnuté podrobné zaznamenávanie. Prepnite logging_mode=verbose v Nastaveniach, aby ste videli, čo prejde.',


// Mail queue operational messages
	'tool_mailqueue' => [
		'name' => 'Fronta pošty',
		'title' => 'Stav fronty pošty',
	],
	'MailQueueCliHint' => 'Spustite %1 cez cron alebo systemd, aby sa fronta spracovala. Pred návratom k synchronnému doručovaniu zakažte zaradenie nových správ do fronty a spracujte nazhromaždené správy.',
	'MailQueueAsync' => 'Asynchrónne doručovanie:',
	'MailQueueOldest' => 'Najstaršia čakajúca správa (UTC):',
	'MailQueueWorkers' => 'Pracovné procesy',
	'MailQueueNoWorkers' => 'Žiadny pracovný proces zatiaľ neohlásil spustenie. Samotná hĺbka fronty nedokazuje, že doručovanie funguje správne.',
	'MailQueueWorker' => 'Pracovný proces',
	'MailQueueStopped' => 'Zastavené (UTC)',
	'MailQueueLastResult' => 'Posledný výsledok',
	'MailQueueRecent' => 'Nedávne správy',
	'MailQueueEmpty' => 'Fronta je prázdna.',
	'MailQueueAttempts' => 'Pokusy',
	'MailQueueErrorClass' => 'Trieda chyby',
	'MailQueueRetryNow' => 'Vrátiť do fronty',
	'MailQueueRetryDone' => 'Správa bola vrátená do fronty. Z administračného panela nebola odoslaná žiadna pošta.',
	'MailQueueDeleteDone' => 'Metadáta správy v koncovom stave boli vymazané.',
	'MailQueueActionFailed' => 'Akcia fronty zlyhala, pretože sa zmenil stav správy alebo akcia nie je povolená.',
	'MailQueueEnable' => 'Zaraďovať odchádzajúcu poštu do fronty:',
	'MailQueueEnableInfo' => 'Ukladajte odchádzajúcu poštu pre pracovný proces CLI namiesto jej odosielania počas požiadavky návštevníka. Pred povolením tejto možnosti spustite pracovný proces.',
	'TestEmailQueued' => 'Testovací e-mail bol zaradený do fronty.<br>Na jeho doručenie spustite pracovný proces fronty pošty.',
	'MassemailQueued' => 'Hromadný e-mail zaradený do fronty',
	'MailQueueDigestInterval' => 'Interval súhrnu pre sledujúcich v sekundách (0 = okamžité doručenie):',
];
