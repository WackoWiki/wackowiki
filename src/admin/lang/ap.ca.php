<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$ap_translation = [

	'CategoryArray'		=> [
		'basics'		=> 'Funcions bàsiques',
		'preferences'	=> 'Preferències',
		'content'		=> 'Contingut',
		'users'			=> 'Usuaris',
		'maintenance'	=> 'Manteniment',
		'messages'		=> 'Missatges',
		'extension'		=> 'Extensió',
		'database'		=> 'Base de dades',
	],

	// Admin panel
	'AdminPanel'				=> 'Panell de control de l\'administració',
	'RecoveryMode'				=> 'Mode de recuperació',
	'Authorization'				=> 'Autorització',
	'AuthorizationTip'			=> 'Introduïu la contrasenya d\'administració (assegureu-vos que el navegador permet les galetes).',
	'NoRecoveryPassword'		=> 'No s\'ha especificat la contrasenya d\'administració!',
	'NoRecoveryPasswordTip'		=> 'Nota: la manca d\'una contrasenya d\'administració suposa un risc per a la seguretat! Introduïu el hash de la contrasenya al fitxer de configuració i executeu el programa de nou.',

	'ApDevNologinBlocked'		=> 'Accés bloquejat: AP_DEV_NOLOGIN està activat a admin.php, però la sol·licitud no provenia de localhost (127.0.0.1, ::1 o localhost). Aquesta opció només serveix per al desenvolupament i s\'ha de desactivar en producció. Establiu <code>AP_DEV_NOLOGIN = 0</code> a admin.php per restablir l\'accés.',
	'ApDevNologinBlockedLog'	=> '!!! SEGURETAT: %1 està activat, però s\'ha accedit a admin.php des d\'una adreça que no és localhost (%2). S\'ha bloquejat l\'accés al panell d\'administració.',

	'ErrorLoadingModule'		=> 'Error en carregar el mòdul d\'administració %1: no existeix.',

	'ApHomePage'				=> 'Pàgina inicial',
	'ApHomePageTip'				=> 'Obre la pàgina inicial sense sortir de l\'administració del sistema',
	'ApLogOut'					=> 'Sortir',
	'ApLogOutTip'				=> 'Surt de l\'administració del sistema',

	'TimeLeft'					=> 'Temps restant:  %1 minut(s)',
	'TimeLeftInfinity'			=> 'Temps restant:  %1 (mode de desenvolupament)',
	'ApVersion'					=> 'versió',

	'SiteOpen'					=> 'Obre',
	'SiteOpened'				=> 'el lloc s\'ha obert',
	'SiteOpenedTip'				=> 'El lloc està obert',
	'SiteClose'					=> 'Tanca',
	'SiteClosed'				=> 'el lloc s\'ha tancat',
	'SiteClosedTip'				=> 'El lloc està tancat',

	'System'					=> 'Sistema',

	// Generic
	'Cancel'					=> 'Cancel·la',
	'Add'						=> 'Afegeix',
	'Edit'						=> 'Edita',
	'Remove'					=> 'Elimina',
	'Enabled'					=> 'Activat',
	'Disabled'					=> 'Desactivat',
	'None'						=> 'cap',
	'Mandatory'					=> 'Obligatori',
	'Admin'						=> 'Administrador',
	'Min'						=> 'Mín',
	'Max'						=> 'Màx',

	'MiscellaneousSection'		=> 'Miscellània',
	'MainSection'				=> 'Options generals',

	'DirNotWritable'			=> 'El directori %1 no es pot escriure.',
	'FileNotWritable'			=> 'El fitxer %1 no es pot escriure.',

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
		'name'		=> 'Bàsic',
		'title'		=> 'Configuració bàsica',
	],

	// Config Appearance module
	'config_appearance'		=> [
		'name'		=> 'Aparença',
		'title'		=> 'Configuració de l\'aparença',
	],

	// Config Email module
	'config_email'		=> [
		'name'		=> 'Correu electrònic',
		'title'		=> 'Configuració del correu electrònic',
	],

	// Config Syndication module
	'config_syndication'		=> [
		'name'		=> 'Sindicació',
		'title'		=> 'Configuració de la sindicació',
	],

	// Config Filter module
	'config_filter'		=> [
		'name'		=> 'Filtre',
		'title'		=> 'Configuració dels filtres',
	],

	// Config Formatter module
	'config_formatter'		=> [
		'name'		=> 'Formatador',
		'title'		=> 'Options de formatació',
	],

	// Config Notifications module
	'config_notifications'		=> [
		'name'		=> 'Notificacions',
		'title'		=> 'Configuració de les notificacions',
	],

	// Config Pages module
	'config_pages'		=> [
		'name'		=> 'Pàgines',
		'title'		=> 'Pàgines i paràmetres del lloc',
	],

	// Config Permissions module
	'config_permissions'		=> [
		'name'		=> 'Permisos',
		'title'		=> 'Configuració dels permisos',
	],

	// Config Security module
	'config_security'		=> [
		'name'		=> 'Seguretat',
		'title'		=> 'Configuració dels subsistemes de seguretat',
	],

	// Config System module
	'config_system'		=> [
		'name'		=> 'Sistema',
		'title'		=> 'Options del sistema',
	],

	// Config Upload module
	'config_upload'		=> [
		'name'		=> 'Pujada',
		'title'		=> 'Configuració dels fitxers adjunts',
	],

	// Deleted module
	'content_deleted'		=> [
		'name'		=> 'Eliminats',
		'title'		=> 'Contingut eliminat recentment',
	],

	// Menu module
	'content_menu'		=> [
		'name'		=> 'Menú',
		'title'		=> 'Afegiu, editeu o elimineu els elements del menú per defecte',
	],

	// DB Backup module
	'db_backup'		=> [
		'name'		=> 'Còpia de seguretat',
		'title'		=> 'Còpia de seguretat de les dades',
	],

	// DB Repair module
	'db_repair'		=> [
		'name'		=> 'Reparació',
		'title'		=> 'Reparació i optimització de la base de dades',
	],

	// DB Restore module
	'db_restore'		=> [
		'name'		=> 'Restauració',
		'title'		=> 'Restauració de les dades de la còpia de seguretat',
	],

	// Dashboard module
	'main'		=> [
		'name'		=> 'Menú principal',
		'title'		=> 'Administració de WackoWiki',
	],

	// Inconsistencies module
	'maint_inconsistencies'		=> [
		'name'		=> 'Inconsistències',
		'title'		=> 'Correcció de les inconsistències de les dades',
	],

	// Data Synchronization module
	'maint_resync'		=> [
		'name'		=> 'Sincronització de les dades',
		'title'		=> 'Sincronització de les dades',
	],

	// Mass email module
	'massemail'		=> [
		'name'		=> 'Correu massiu',
		'title'		=> 'Correu massiu',
	],

	// System message module
	'messages'		=> [
		'name'		=> 'Missatge del sistema',
		'title'		=> 'Missatges del sistema',
	],

	// System Info module
	'system_info'		=> [
		'name'		=> 'Informació del sistema',
		'title'		=> 'Informació del sistema',
	],

	// System log module
	'system_log'		=> [
		'name'		=> 'Registre del sistema',
		'title'		=> 'Registre dels esdeveniments del sistema',
	],

	// Statistics module
	'system_statistics'		=> [
		'name'		=> 'Estadístiques',
		'title'		=> 'Mostra les estadístiques',
	],

	// Bad Behaviour module
	'tool_badbehaviour'		=> [
		'name'		=> 'Bad Behaviour',
		'title'		=> 'Bad Behaviour',
	],

	// Registration Approval module
	'user_approve'		=> [
		'name'		=> 'Aprova',
		'title'		=> 'Aprovació de registres d\'usuaris',
	],

	// Groups module
	'user_groups'		=> [
		'name'		=> 'Grups',
		'title'		=> 'Gestió de grups',
	],

	// User module
	'user_users'		=> [
		'name'		=> 'Usuaris',
		'title'		=> 'Gestió d\'usuaris',
	],

	// Main module
	'MainNote'					=> 'Nota: es recomana bloquejar temporalment l\'accés al lloc per al manteniment administratiu.',

	'PurgeSessions'				=> 'Purgar',
	'PurgeSessionsTip'			=> 'Purga totes les sessions',
	'PurgeSessionsConfirm'		=> 'Segur que voleu purgar totes les sessions? Això tancarà la sessió de tots els usuaris.',
	'PurgeSessionsExplain'		=> 'Purga totes les sessions. Això tancarà la sessió de tots els usuaris troncant la taula auth_token.',
	'PurgeSessionsDone'			=> 'Sessions purgades correctament.',

	// Basic settings
	'BasicSettingsInfo'			=> '',
	'BasicSettingsUpdated'		=> 'Configuració bàsica actualitzada',
	'LogBasicSettingsUpdated'	=> 'Configuració bàsica actualitzada',

	'SiteName'					=> 'Nom del lloc:',
	'SiteNameInfo'				=> 'El títol d\'aquest lloc. Apareix al títol del navegador, a la capçalera del tema, a les notificacions per correu electrònic, etc.',
	'SiteDesc'					=> 'Descripció del lloc:',
	'SiteDescInfo'				=> 'Complement del títol del lloc que apareix a la capçalera de les pàgines. Explica, en poques paraules, de què tracta aquest lloc.',
	'AdminName'					=> 'Administrador del lloc:',
	'AdminNameInfo'				=> 'Nom d\'usuari de la persona responsable del suport general del lloc. Aquest nom no s\'utilitza per determinar els drets d\'accés, però és desitjable que coincideixi amb el nom de l\'administrador principal del lloc.',

	'LanguageSection'			=> 'Idioma',
	'DefaultLanguage'			=> 'Idioma per defecte:',
	'DefaultLanguageInfo'		=> 'Especifica l\'idioma dels missatges que es mostren als visitants no registrats, així com la configuració regional.',
	'MultiLanguage'				=> 'Suport multilingüe:',
	'MultiLanguageInfo'			=> 'Permet escollir un idioma pàgina a pàgina.',
	'AllowedLanguages'			=> 'Idiomes permesos:',
	'AllowedLanguagesInfo'		=> 'Es recomana seleccionar només el conjunt d\'idiomes que voleu utilitzar; altrament, se seleccionen tots els idiomes.',

	'CommentSection'			=> 'Comentaris',
	'AllowComments'				=> 'Permetre comentaris:',
	'AllowCommentsInfo'			=> 'Activa els comentaris només per a visitants o usuaris registrats, o els desactiva a tot el lloc.',
	'SortingComments'			=> 'Ordenació dels comentaris:',
	'SortingCommentsInfo'		=> 'Canvia l\'ordre en què es mostren els comentaris de la pàgina, amb el comentari més recent o amb el més antic al principi.',
	'CommentsOffset'			=> 'Pàgina de comentaris:',
	'CommentsOffsetInfo'		=> 'Pàgina de comentaris que es mostra per defecte',

	'ToolbarSection'			=> 'Barra d\'eines',
	'CommentsPanel'				=> 'Panell de comentaris:',
	'CommentsPanelInfo'			=> 'Mostra per defecte els comentaris al peu de la pàgina.',
	'FilePanel'					=> 'Panell de fitxers:',
	'FilePanelInfo'				=> 'Mostra per defecte els fitxers adjunts al peu de la pàgina.',
	'TagsPanel'					=> 'Panell d\'etiquetes:',
	'TagsPanelInfo'				=> 'Mostra per defecte el panell d\'etiquetes al peu de la pàgina.',

	'NavigationSection'			=> 'Navegació',
	'ShowPermalink'				=> 'Mostra l\'enllaç permanent:',
	'ShowPermalinkInfo'			=> 'Mostra per defecte l\'enllaç permanent de la versió actual de la pàgina.',
	'TocPanel'					=> 'Panell de la taula de continguts:',
	'TocPanelInfo'				=> 'Mostra per defecte el panell de la taula de continguts d\'una pàgina (pot ser que els plantilles ho requereixin).',
	'SectionsPanel'				=> 'Panell de seccions:',
	'SectionsPanelInfo'			=> 'Mostra per defecte el panell de pàgines adjacents (requereix compatibilitat amb els plantilles).',
	'DisplayingSections'		=> 'Seccions que es mostren:',
	'DisplayingSectionsInfo'	=> 'Quan les opcions anteriors estan definides, si només s\'han de mostrar les subpàgines de la pàgina (<em>inferior</em>), només les veïnes (<em>superior</em>), totes dues o altres (<em>arbre</em>).',
	'MenuItems'					=> 'Elements del menú:',
	'MenuItemsInfo'				=> 'Nombre per defecte d\'elements del menú que es mostren (pot ser que els plantilles ho requereixin).',

	'HandlerSection'			=> 'Gestors',
	'HideRevisions'				=> 'Amaga les revisions:',
	'HideRevisionsInfo'			=> 'La visualització per defecte de les revisions de la pàgina.',
	'AttachmentHandler'			=> 'Activa el gestor de fitxers adjunts:',
	'AttachmentHandlerInfo'		=> 'Permet mostrar el gestor de fitxers adjunts.',
	'SourceHandler'				=> 'Activa el gestor del codi font:',
	'SourceHandlerInfo'			=> 'Permet mostrar el gestor del codi font.',
	'ExportHandler'				=> 'Activa el gestor d\'exportació XML:',
	'ExportHandlerInfo'			=> 'Permet mostrar el gestor d\'exportació XML.',

	'DiffModeSection'			=> 'Modes de comparació',
	'DefaultDiffModeSetting'	=> 'Mode de comparació per defecte:',
	'DefaultDiffModeSettingInfo'=> 'Mode de comparació preseleccionat.',
	'AllowedDiffMode'			=> 'Modes de comparació permesos:',
	'AllowedDiffModeInfo'		=> 'Es recomana seleccionar només el conjunt de modes de comparació que voleu utilitzar; altrament, se seleccionen tots.',
	'NotifyDiffMode'			=> 'Mode de comparació a les notificacions:',
	'NotifyDiffModeInfo'		=> 'Mode de comparació utilitzat a les notificacions del cos del correu electrònic.',

	'EditingSection'			=> 'Edició',
	'EditSummary'				=> 'Resum de l\'edició:',
	'EditSummaryInfo'			=> 'Mostra el resum dels canvis en el mode d\'edició.',
	'MinorEdit'					=> 'Edició menor:',
	'MinorEditInfo'				=> 'Activa l\'opció d\'edició menor en el mode d\'edició.',
	'SectionEdit'				=> 'Edició de seccions:',
	'SectionEditInfo'			=> 'Permet editar només una secció d\'una pàgina.',
	'ReviewSettings'			=> 'Revisió:',
	'ReviewSettingsInfo'		=> 'Activa l\'opció de revisió en el mode d\'edició.',
	'PublishAnonymously'		=> 'Permet la publicació anònima:',
	'PublishAnonymouslyInfo'	=> 'Permet als usuaris publicar de manera anònima (per amagar el nom).',

	'DefaultRenameRedirect'		=> 'En reanomenar, crea una redirecció:',
	'DefaultRenameRedirectInfo'	=> 'Per defecte, ofereix establir una redirecció a l\'adreça anterior de la pàgina que es reanomena.',
	'StoreDeletedPages'			=> 'Conserva les pàgines eliminades:',
	'StoreDeletedPagesInfo'		=> 'Quan suprimiu una pàgina, un comentari o un fitxer, conserva\'l en una secció especial, on estarà disponible per a revisió i recuperació durant un cert període de temps (tal com es descriu a sota).',
	'KeepDeletedTime'			=> 'Temps de conservació de les pàgines eliminades:',
	'KeepDeletedTimeInfo'		=> 'El període en dies. Només té sentit amb l\'opció anterior. Utilitzeu zero perquè les entitats no se suprimeixin mai (en aquest cas, l\'administrador pot buidar manualment la "carrota").',
	'PagesPurgeTime'			=> 'Temps de conservació de les revisions de les pàgines:',
	'PagesPurgeTimeInfo'		=> 'Suprimeix automàticament les versions més antigues que superin el nombre de dies indicat. Si introduïu zero, les versions antigues no s\'eliminaran.',
	'EnableReferrers'			=> 'Activa els referents:',
	'EnableReferrersInfo'		=> 'Permet crear i mostrar els referents externs.',
	'ReferrersPurgeTime'		=> 'Temps de conservació dels referents:',
	'ReferrersPurgeTimeInfo'	=> 'Conserva l\'historial de les pàgines externes que refereixen el lloc durant un nombre de dies determinat com a màxim. Utilitzeu zero perquè els referents no se suprimeixin mai (però, en un lloc molt visitat, això pot provocar el desbordament de la base de dades).',
	'EnableCounters'			=> 'Comptadors de visites:',
	'EnableCountersInfo'		=> 'Permet comptadors de visites per pàgina i activa la visualització d\'estadístiques bàsiques. Les visites del propietari de la pàgina no es compten.',

	// Syndication settings
	'SyndicationSettingsInfo'		=> 'Controleu la configuració per defecte de la sindicació web del lloc.',
	'SyndicationSettingsUpdated'	=> 'Configuració de la sindicació actualitzada.',

	'FeedsSection'				=> 'Fluxos',
	'EnableFeeds'				=> 'Activa els fluxos:',
	'EnableFeedsInfo'			=> 'Activa o desactiva els fluxos RSS de tot el wiki.',
	'XmlChangeLink'				=> 'Mode d\'enllaç del flux de canvis:',
	'XmlChangeLinkInfo'			=> 'Defineix on s\'enllacen els elements del flux XML de canvis.',
	'XmlChangeLinkMode'			=> [
		'1'		=> 'visualització de les diferències',
		'2'		=> 'la pàgina revisada',
		'3'		=> 'llista de revisions',
		'4'		=> 'la pàgina actual',
	],

	'XmlSitemap'				=> 'Mapa del lloc XML:',
	'XmlSitemapInfo'			=> 'Crea un fitxer XML anomenat %1 dins la carpeta xml. Podeu afegir-hi el camí del mapa del lloc al fitxer robots.txt del directori arrel d\'aquesta manera:',
	'XmlSitemapGz'				=> 'Compressió del mapa del lloc XML:',
	'XmlSitemapGzInfo'			=> 'Si ho desitjeu, podeu comprimir el fitxer de text del mapa del lloc amb gzip per reduir el consum de banda ample.',
	'XmlSitemapTime'			=> 'Temps de generació del mapa del lloc XML:',
	'XmlSitemapTimeInfo'		=> 'Genera el mapa del lloc només una vegada cada nombre de dies indicat. Establiu zero per generar-lo en cada canvi de pàgina.',

	'SearchSection'				=> 'Cerca',
	'OpenSearch'				=> 'OpenSearch:',
	'OpenSearchInfo'			=> 'Crea el fitxer de descripció OpenSearch a la carpeta XML i activa el descobriment automàtic del connector de cerca a la capçalera HTML.',
	'SearchEngineVisibility'	=> 'Bloqueja els motors de cerca (visibilitat per als motors de cerca):',
	'SearchEngineVisibilityInfo'=> 'Bloqueja els motors de cerca, però permet el pas dels visitants habituals. Torna eloq les opcions de la pàgina. <br>Dissuadeix els motors de cerca d\'indexar aquest lloc. Depèn dels motors de cerca que aquesta sol·licitud sigui respectada.',



	// Appearance settings
	'AppearanceSettingsInfo'	=> 'Controleu la configuració per defecte de la visualització del lloc.',
	'AppearanceSettingsUpdated'	=> 'Configuració de l\'aparença actualitzada.',

	'LogoOff'					=> 'Desactivat',
	'LogoOnly'					=> 'logo',
	'LogoAndTitle'				=> 'logotip i títol',

	'LogoSection'				=> 'Logotip',
	'SiteLogo'					=> 'Logotip del lloc:',
	'SiteLogoInfo'				=> 'El vostre logotip apareixerà normalment a la cantonada superior esquerra de l\'aplicació. La mida màxima és 2 MiB. Les dimensions òptimes són 255 píxels d\'amplada per 55 píxels d\'alçada.',
	'LogoDimensions'			=> 'Dimensions del logotip:',
	'LogoDimensionsInfo'		=> 'Amplada i alçada del logotip mostrat.',
	'LogoDisplayMode'			=> 'Mode de visualització del logotip:',
	'LogoDisplayModeInfo'		=> 'Defineix l\'aparença del logotip. Per defecte està desactivat.',

	'FaviconSection'			=> 'Favicon',
	'SiteFavicon'				=> 'Favicon del lloc:',
	'SiteFaviconInfo'			=> 'La vostra icona de drecer, és a dir el favicon, es mostra a la barra d\'adreces, les pestanyes i els marcadors de la majoria de navegadors. Això substituirà el favicon del vostre tema.',
	'SiteFaviconTooBig'			=> 'El favicon és més gran que 64 × 64 px.',
	'ThemeColor'				=> 'Color del tema per a la barra d\'adreces:',
	'ThemeColorInfo'			=> 'El navegador establirà el color de la barra d\'adreces de cada pàgina segons el color CSS proporcionat.',
	'ColorScheme'				=> 'Esquema de color:',
	'ColorSchemeInfo'			=> 'L\'esquema de color del wiki. Els visitants i els usuaris nous veuen aquest esquema; els usuaris registrats el poden canviar a la configuració.',
	'ColorSchemeAuto'			=> 'Automàtic (sistema)',
	'ColorSchemeLight'			=> 'Clar',
	'ColorSchemeDark'			=> 'Fosc',

	'LayoutSection'				=> 'Disposició',
	'Theme'						=> 'Tema:',
	'ThemeInfo'					=> 'Plantilla que el lloc utilitza per defecte.',
	'ResetUserTheme'			=> 'Restableix tots els temes dels usuaris:',
	'ResetUserThemeInfo'		=> 'Restableix tots els temes dels usuaris. Advertiment: aquesta acció farà que tots els temes seleccionats pels usuaris tornin al tema global per defecte.',
	'SetBackUserTheme'			=> 'Torna tots els temes dels usuaris al tema %1.',
	'ThemesAllowed'				=> 'Temes permesos:',
	'ThemesAllowedInfo'			=> 'Seleccioneu els temes permesos, que l\'usuari podrà escollir; altrament, se permeten tots els temes disponibles.',
	'ThemesPerPage'				=> 'Temes per pàgina:',
	'ThemesPerPageInfo'			=> 'Permet temes per pàgina, que el propietari de la pàgina podrà escollir mitjançant les propietats de la pàgina.',


	'StickyRails'				=> 'Panells laterals fixos:',
	'StickyRailsInfo'			=> 'Valor per defecte del lloc per a l\'arbre de pàgines de l\'esquerra i la taula de continguts de la dreta. Els usuaris que hagin iniciat la sessió poden sobreposar-ho a Configuració de l\'usuari → Navegació.',

	'StickyRailMode'			=> 'Mode de disposició dels panells:',
	'StickyRailModeInfo'		=> 'Com se situen els panells respecte de la columna principal de contingut.',
	'StickyRailModeAuto'		=> 'Automàtic',
	'StickyRailModeOutside'		=> 'Fora',
	'StickyRailModeInside'		=> 'Dins',

	'StickyRailWidth'			=> 'Amplada dels panells:',
	'StickyRailWidthInfo'		=> 'Amplada de cada panell lateral en píxels (per a tot el lloc; no es pot sobreposar per usuari).',

	'StickyToc'					=> 'Taula de continguts:',
	'StickyTocInfo'				=> 'Valor per defecte de la taula de continguts fixa de la dreta.',
	'StickyTocEnable'			=> 'Activa per defecte',
	'StickyTocComments'			=> 'Inclou els encapçalaments dels comentaris',
	'StickyTocNeighbours'		=> 'Veïns visibles:',
	'StickyTocNeighboursTip'	=> '(0 = mostrar-ho tot)',
	'StickyTocMin'				=> 'Nombre mínim d\'encapçalaments per mostrar-lo:',

	'StickyTree'				=> 'Arbre de pàgines:',
	'StickyTreeInfo'			=> 'Valor per defecte de l\'arbre de veïnatge fix de l\'esquerra.',
	'StickyTreeEnable'			=> 'Activa per defecte',
	'StickyTreeParent'			=> 'Mostra la pàgina pare',
	'StickyTreeSiblings'		=> 'Mostra les pàgines germanes',
	'StickyTreeChildren'		=> 'Mostra les pàgines fills',
	'StickyTreeAncestors'		=> 'Mostra el camí d\'ancestres',
	'StickyTreeDepth'			=> 'Profunditat de les pàgines fills:',

	// System settings
	'SystemSettingsInfo'		=> 'Grup de paràmetres responsables de l\'ajust fi del lloc. No els canvieu tret que estigueu segurs del seu efecte.',
	'SystemSettingsUpdated'		=> 'Configuració del sistema actualitzada',

	'DebugModeSection'			=> 'Mode de depuració',
	'DebugMode'					=> 'Mode de depuració:',
	'DebugModeInfo'				=> 'Extreu i mostra dades de telemetria sobre el temps d\'execució de l\'aplicació. Atenció: el mode de detall complet exigeix més memòria assignada, especialment per a operacions que consumeixen molts recursos, com ara la còpia de seguretat i la restauració de la base de dades.',
	'DebugModes'	=> [
		'0'		=> 'la depuració està desactivada',
		'1'		=> 'només el temps total d\'execució',
		'2'		=> 'temps complet',
		'3'		=> 'detall complet (SGBD, memòria cau, etc.)',
	],
	'DebugSqlThreshold'			=> 'Llindar de rendiment del SGBDR:',
	'DebugSqlThresholdInfo'		=> 'En el mode de depuració detallat, informa només de les consultes que triguen més segons del nombre indicat.',
	'DebugAdminOnly'			=> 'Diagnòstic restringit:',
	'DebugAdminOnlyInfo'		=> 'Mostra les dades de depuració del programa (i del SGBD) només a l\'administrador.',

	'CachingSection'			=> 'Options de memòria cau',
	'Cache'						=> 'Desa les pàgines renderitzades a la memòria cau:',
	'CacheInfo'					=> 'Desa les pàgines renderitzades a la memòria cau local per accelerar els arrencaments posteriors. Només és vàlid per als visitants no registrats.',
	'CacheTtl'					=> 'Temps de vida de les pàgines a la memòria cau:',
	'CacheTtlInfo'				=> 'Manté les pàgines a la memòria cau durant com a màxim el nombre de segons indicat.',
	'CacheSql'					=> 'Desa les consultes del SGBD a la memòria cau:',
	'CacheSqlInfo'				=> 'Manté una memòria cau local dels resultats de determinades consultes SQL relacionades amb els recursos.',
	'CacheSqlTtl'				=> 'Temps de vida de les consultes SQL a la memòria cau:',
	'CacheSqlTtlInfo'			=> 'Manté els resultats de les consultes SQL a la memòria cau durant com a màxim el nombre de segons indicat. Els valors superiors a 1200 no són aconsellables.',

	'LogSection'				=> 'Configuració del registre',
	'LogLevelUsage'				=> 'Utilitza el registre:',
	'LogLevelUsageInfo'			=> 'La prioritat mínima dels esdeveniments registrats al registre.',
	'LogThresholds'	=> [
		'0'		=> 'no es manté cap diari',
		'1'		=> 'només el nivell crític',
		'2'		=> 'des del nivell més alt',
		'3'		=> 'des d\'un nivell alt',
		'4'		=> 'de mitjana',
		'5'		=> 'des d\'un nivell baix',
		'6'		=> 'el nivell mínim',
		'7'		=> 'registra-ho tot',
	],
	'LogDefaultShow'			=> 'Mode de visualització del registre:',
	'LogDefaultShowInfo'		=> 'Esdeveniments de prioritat mínima que es mostren al registre per defecte.',
	'LogModes'	=> [
		'1'		=> 'només el nivell crític',
		'2'		=> 'des del nivell més alt',
		'3'		=> 'des d\'un nivell alt',
		'4'		=> 'la mitjana',
		'5'		=> 'des d\'un nivell baix',
		'6'		=> 'des del nivell mínim',
		'7'		=> 'mostra-ho tot',
	],
	'LogPurgeTime'				=> 'Temps de conservació del registre:',
	'LogPurgeTimeInfo'			=> 'Elimina el registre d\'esdeveniments passat el nombre de dies especificat.',

	'PrivacySection'			=> 'Privacitat',
	'AnonymizeIp'				=> 'Anonimitza les adreces IP dels usuaris:',
	'AnonymizeIpInfo'			=> 'Anonimitza les adreces IP quan sigui aplicable (és a dir, a les pàgines, les revisions o els referents).',

	'ReverseProxySection'		=> 'Proxy invers',
	'ReverseProxy'				=> 'Utilitza un proxy invers:',
	'ReverseProxyInfo'			=> 'Activeu aquesta opció per determinar l\'adreça IP correcta del client remot examinant la informació emmagatzemada a les capçaleres X-Forwarded-For.  Les capçaleres X-Forwarded-For són un mecanisme estàndard per identificar els sistemes clients que es connecten a través d\'un servidor proxy invers, com ara Squid o Pound. Els servidors proxy invers sovint s\'utilitzen per millorar el rendiment de llocs molt visitats i també poden aportar altres avantatges, com la memòria cau del lloc, la seguretat o el xifratge. Si aquesta instal·lació de WackoWiki funciona darrere d\'un proxy invers, aquesta opció s\'ha d\'activar perquè la informació de l\'adreça IP correcta es capturi als sistemes de gestió de sessions, de registre, d\'estadístiques i de control d\'accés de WackoWiki; si no esteu segur d\'aquesta opció, no teniu cap proxy invers o WackoWiki funciona en un entorn d\'allotjament compartit, aquesta opció s\'ha de mantenir desactivada.',
	'ReverseProxyHeader'		=> 'Capçalera del proxy invers:',
	'ReverseProxyHeaderInfo'	=> "Establiu aquest valor si el vostre servidor proxy envia l'adreça IP del client en una capçalera\n									 diferent de X-Forwarded-For. La capçalera \"X-Forwarded-For\" és una llista d'adreces IP delimitada per comes;\n									 només s'utilitzarà la darrera (la més a l'esquerra).",
	'ReverseProxyAddresses'		=> 'reverse_proxy accepta una matriu d\'adreces IP:',
	'ReverseProxyAddressesInfo'	=> "Cada element d'aquesta matriu és l'adreça IP de qualsevol dels vostres\n									 proxies inversos. Si utilitzeu aquesta matriu, WackoWiki només confiarà en la informació emmagatzemada\n									 a les capçaleres X-Forwarded-For només si l'adreça IP remota és una de\n									 aquestes, és a dir, si la sol·licitud arriba al servidor web des d'un dels vostres\n									 proxies inversos. Altrament, el client es podria connectar directament al\n									 vostre servidor web falsificant les capçaleres X-Forwarded-For.",

	'SessionSection'				=> 'Gestió de les sessions',
	'SessionStorage'				=> 'Emmagatzematge de les sessions:',
	'SessionStorageInfo'			=> 'Aquesta opció defineix on s\'emmagatzemen les dades de la sessió. Per defecte, se selecciona l\'emmagatzematge de les sessions en fitxers o en base de dades.',
	'SessionModes'	=> [
		'1'		=> 'Fitxer',
		'2'		=> 'Base de dades',
	],
	'SessionNotice'					=> 'Avís de finalització de la sessió:',
	'SessionNoticeInfo'				=> 'Indica la causa de la finalització de la sessió.',
	'LoginNotice'					=> 'Avís d\'inici de sessió:',
	'LoginNoticeInfo'				=> 'Mostra l\'avís d\'inici de sessió.',

	'RewriteMode'					=> 'Utilitza <code>mod_rewrite</code>:',
	'RewriteModeInfo'				=> "Si el vostre servidor web admet aquesta funció, activeu-la per \"embellir\" les URL de les pàgines.<br>\n										<span class=\"cite\">El valor es pot sobreposar en temps d'execució per la classe Settings, independentment de si està desactivat, si HTTP_MOD_REWRITE està activat.",

	// Permissions settings
	'PermissionsSettingsInfo'		=> 'Paràmetres responsables del control d\'accés i dels permisos.',
	'PermissionsSettingsUpdated'	=> 'Configuració dels permisos actualitzada',

	'PermissionsSection'		=> 'Drets i privilegis',
	'ReadRights'				=> 'Drets de lectura per defecte:',
	'ReadRightsInfo'			=> 'Valor per defecte assignat a les pàgines arrel creades, així com a les pàgines per a les quals no es poden definir les ACL del pare.',
	'WriteRights'				=> 'Drets d\'escriptura per defecte:',
	'WriteRightsInfo'			=> 'Valor per defecte assignat a les pàgines arrel creades, així com a les pàgines per a les quals no es poden definir les ACL del pare.',
	'CommentRights'				=> 'Drets de comentari per defecte:',
	'CommentRightsInfo'			=> 'Valor per defecte assignat a les pàgines arrel creades, així com a les pàgines per a les quals no es poden definir les ACL del pare.',
	'CreateRights'				=> 'Drets de creació de subpàgines per defecte:',
	'CreateRightsInfo'			=> 'Valor per defecte assignat a les subpàgines creades.',
	'UploadRights'				=> 'Drets de pujada per defecte:',
	'UploadRightsInfo'			=> 'Drets de pujada per defecte.',
	'RenameRights'				=> 'Dret global de reanomenar:',
	'RenameRightsInfo'			=> 'La llista de permisos per reanomenar (moure) lliurement pàgines.',

	'LockAcl'					=> 'Bloqueja totes les ACL en mode només lectura:',
	'LockAclInfo'				=> '<span class="cite">Sobreescriu la configuració de les ACL de totes les pàgines perquè només permetin la lectura.</span><br>Pot ser útil si un projecte ha acabat, si voleu tancar l\'edició durant un període de temps per raons de seguretat o com a resposta d\'emergència a una explotació o una vulnerabilitat.',
	'HideLocked'				=> 'Amaga les pàgines inaccessibles:',
	'HideLockedInfo'			=> 'Si l\'usuari no té permís per llegir la pàgina, amaga-la a les llistes de pàgines (tanmateix, l\'enllaç col·locat al text continuarà sent visible).',
	'RemoveOnlyAdmins'			=> 'Només els administradors poden suprimir pàgines:',
	'RemoveOnlyAdminsInfo'		=> 'Denega a tothom, excepte als administradors, la possibilitat de suprimir pàgines. El primer límit s\'aplica als propietaris de pàgines normals.',
	'OwnersRemoveComments'		=> 'Els propietaris de pàgines poden suprimir comentaris:',
	'OwnersRemoveCommentsInfo'	=> 'Permet als propietaris de pàgines moderar els comentaris de les seves pàgines.',
	'OwnersEditCategories'		=> 'Els propietaris poden editar les categories de les pàgines:',
	'OwnersEditCategoriesInfo'	=> 'Permet als propietaris modificar la llista de categories de les pàgines del lloc (afegir-hi paraules, treure\'n paraules), assignades a una pàgina.',
	'TermHumanModeration'		=> 'Caducitat de la moderació humana:',
	'TermHumanModerationInfo'	=> 'Els moderadors només poden editar els comentaris creats com a molt fa aquest nombre de dies (aquesta limitació no s\'aplica a l\'últim comentari del tema).',

	'UserCanDeleteAccount'		=> 'Permet als usuaris suprimir els seus comptes',

	// Security settings
	'SecuritySettingsInfo'		=> 'Paràmetres responsables de la seguretat general de la plataforma, les restriccions de seguretat i els subsistemes de seguretat addicionals.',
	'SecuritySettingsUpdated'	=> 'Configuració de la seguretat actualitzada',

	'AllowRegistration'			=> 'Registre en línia:',
	'AllowRegistrationInfo'		=> 'Obre el registre d\'usuaris. Si es desactiva aquesta opció, no es permet el registre lliure; això no obstant, l\'administrador del lloc encara podrà registrar usuaris.',
	'ApproveNewUser'			=> 'Aprova els usuaris nous:',
	'ApproveNewUserInfo'		=> 'Permet als administradors aprovar els usuaris un cop s\'han registrat. Només els usuaris aprovats podran iniciar la sessió al lloc.',
	'PersistentCookies'			=> 'Galetes persistents:',
	'PersistentCookiesInfo'		=> 'Permet les galetes persistents.',
	'DisableWikiName'			=> 'Desactiva el WikiName:',
	'DisableWikiNameInfo'		=> 'Desactiva l\'ús obligatori d\'un WikiName per als usuaris. Permet registrar-se amb àlies tradicionals en comptes de noms forçats en format CamelCase (és a dir, NomCognom).',
	'UsernameLength'			=> 'Longitud del nom d\'usuari:',
	'UsernameLengthInfo'		=> 'Nombre mínim i màxim de caràcters dels noms d\'usuari.',

	'EmailSection'				=> 'Correu electrònic',
	'AllowEmailReuse'			=> 'Permet reutilitzar adreces de correu electrònic:',
	'AllowEmailReuseInfo'		=> 'Usuaris diferents poden registrar-se amb la mateixa adreça de correu electrònic.',
	'EmailConfirmation'			=> 'Exigeix la confirmació del correu electrònic:',
	'EmailConfirmationInfo'		=> 'Requereix que l\'usuari verifiqui la seva adreça de correu electrònic abans de poder iniciar la sessió.',
	'AllowedEmailDomains'		=> 'Dominis de correu electrònic permesos:',
	'AllowedEmailDomainsInfo'	=> 'Dominis de correu electrònic separats per comes, p. ex. <code>example.com, local.lan</code>, etc. Si no s\'especifica, se permeten tots els dominis.',
	'ForbiddenEmailDomains'		=> 'Dominis de correu electrònic prohibits:',
	'ForbiddenEmailDomainsInfo'	=> 'Dominis de correu electrònic prohibits separats per comes, p. ex. <code>example.com, local.lan</code>, etc. Només és efectiu si la llista de dominis de correu electrònic permesos és buida.',

	'CaptchaSection'			=> 'CAPTCHA',
	'EnableCaptcha'				=> 'Activa el captcha:',
	'EnableCaptchaInfo'			=> 'Si està activat, el captcha es mostrarà en els casos següents o quan s\'assoleixi un llindar de seguretat.',
	'CaptchaComment'			=> 'Comentari nou:',
	'CaptchaCommentInfo'		=> 'Com a protecció contra el correu brossa, els usuaris no registrats han de completar el captcha abans que el comentari es publiqui.',
	'CaptchaPage'				=> 'Pàgina nova:',
	'CaptchaPageInfo'			=> 'Com a protecció contra el correu brossa, els usuaris no registrats han de completar el captcha abans de crear una pàgina nova.',
	'CaptchaEdit'				=> 'Edició de pàgina:',
	'CaptchaEditInfo'			=> 'Com a protecció contra el correu brossa, els usuaris no registrats han de completar el captcha abans d\'editar pàgines.',
	'CaptchaRegistration'		=> 'Registre:',
	'CaptchaRegistrationInfo'	=> 'Com a protecció contra el correu brossa, els usuaris no registrats han de completar el captcha abans de registrar-se.',

	'TlsSection'				=> 'Configuració de TLS',
	'TlsConnection'				=> 'Connexió TLS:',
	'TlsConnectionInfo'			=> 'Utilitza una connexió protegida amb TLS. <span class="cite">Activeu al servidor el certificat TLS requerit que ja hi ha instal·lat; altrament, perdreu l\'accés al panell d\'administració!</span><br>També determina si s\'estableix la marca Secure de la galeta: la marca <code>secure</code> indica si les galetes s\'han d\'enviar només per connexions segures.',
	'TlsImplicit'				=> 'TLS obligatori:',
	'TlsImplicitInfo'			=> 'Reconecta forçadament el client d\'HTTP a HTTPS. Amb l\'opció desactivada, el client pot navegar pel lloc a través d\'un canal HTTP obert.',

	'HttpSecurityHeaders'		=> 'Capçaleres de seguretat HTTP',
	'EnableSecurityHeaders'		=> 'Activa les capçaleres de seguretat:',
	'EnableSecurityHeadersinfo'	=> 'Estableix les capçaleres de seguretat (prevenció de la inserció en marcs, protecció contra el clickjacking/XSS/CSRF). <br>La CSP pot causar problemes en determinades situacions (p. ex., durant el desenvolupament) o quan s\'utilitzin connectors que depenen de recursos allotjats a l\'exterior, com ara imatges o scripts. <br>Desactivar la Content Security Policy suposa un risc de seguretat!',
	'Csp'						=> 'Política de seguretat del contingut (CSP):',
	'CspInfo'					=> 'Configurar la CSP implica decidir quines polítiques voleu imposar i, a continuació, configurar-les i utilitzar Content-Security-Policy per establir la vostra política.',
	'PolicyModes'	=> [
		'0'		=> 'desactivada',
		'1'		=> 'estricta',
		'2'		=> 'personalitzada',
	],
	'PermissionsPolicy'			=> 'Política de permisos:',
	'PermissionsPolicyInfo'		=> 'La capçalera HTTP Permissions-Policy proporciona un mecanisme per activar o desactivar explícitament diverses funcions potents del navegador.',
	'ReferrerPolicy'			=> 'Política de referents:',
	'ReferrerPolicyInfo'		=> 'La capçalera HTTP Referrer-Policy regeix quina informació de referent, enviada a la capçalera Referer, s\'ha d\'incloure a les respostes.',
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

	'UserPasswordSection'		=> 'Persistència de les contrasenyes dels usuaris',
	'PwdMinChars'				=> 'Longitud mínima de la contrasenya:',
	'PwdMinCharsInfo'			=> 'Les contrasenyes més llargues són necessàriament més segures que les més curtes (p. ex., de 12 a 16 caràcters).<br>Es recomana utilitzar frases de contrasenya en comptes de contrasenyes.',
	'AdminPwdMinChars'			=> 'Longitud mínima de la contrasenya d\'administració:',
	'AdminPwdMinCharsInfo'		=> 'Les contrasenyes més llargues són necessàriament més segures que les més curtes (p. ex., de 15 a 20 caràcters).<br>Es recomana utilitzar frases de contrasenya en comptes de contrasenyes.',
	'PwdCharComplexity'			=> 'Complexitat exigida de la contrasenya:',
	'PwdCharClasses'	=> [
		'0'		=> 'no s\'ha comprovat',
		'1'		=> 'qualsevol lletra + números',
		'2'		=> 'majúscules i minúscules + números',
		'3'		=> 'majúscules i minúscules + números + caràcters especials',
	],
	'PwdUnlikeLogin'			=> 'Complicació addicional:',
	'PwdUnlikes'	=> [
		'0'		=> 'no s\'ha comprovat',
		'1'		=> 'la contrasenya no és idèntica a la del inici de sessió',
		'2'		=> 'la contrasenya no conté el nom d\'usuari',
	],

	'LoginSection'				=> 'Inici de sessió',
	'MaxLoginAttempts'			=> 'Nombre màxim d\'intents d\'inici de sessió per nom d\'usuari:',
	'MaxLoginAttemptsInfo'		=> 'El nombre d\'intents d\'inici de sessió permesos per a un únic compte abans que s\'activi la tasca antispam. Introduïu 0 perquè la tasca antispam no s\'activi per a comptes d\'usuaris diferents.',
	'IpLoginLimitMax'			=> 'Nombre màxim d\'intents d\'inici de sessió per adreça IP:',
	'IpLoginLimitMaxInfo'		=> 'El llindar d\'intents d\'inici de sessió permesos des d\'una única adreça IP abans que s\'activi una tasca antispam. Introduïu 0 perquè la tasca antispam no s\'activi per adreces IP.',

	'FormsSection'				=> 'Formularis',
	'FormTokenTime'				=> 'Temps màxim per enviar els formularis:',
	'FormTokenTimeInfo'			=> 'El temps que un usuari disposa per enviar un formulari (en segons).<br> Tingueu en compte que un formulari pot deixar de ser vàlid si caduca la sessió, independentment d\'aquest ajust.',

	'SessionLength'				=> 'Caducitat de la galeta de sessió:',
	'SessionLengthInfo'			=> 'La durada per defecte de la galeta de sessió de l\'usuari (en dies).',
	'CommentDelay'				=> 'Protecció contra l\'inundació de comentaris:',
	'CommentDelayInfo'			=> 'El retard mínim entre la publicació de comentaris nous d\'usuaris (en segons).',
	'IntercomDelay'				=> 'Protecció contra l\'inundació de comunicacions privades:',
	'IntercomDelayInfo'			=> 'El retard mínim entre l\'enviament de missatges privats (en segons).',
	'RegistrationDelay'			=> 'Límit de temps per al registre:',
	'RegistrationDelayInfo'		=> 'El temps mínim necessari per omplir el formulari de registre, per distingir els bots de les persones (en segons).',

	// Formatter settings
	'FormatterSettingsInfo'		=> 'Grup de paràmetres responsables d\'ajustar fiablement el lloc. No els canvieu tret que estigueu segur del seu efecte.',
	'FormatterSettingsUpdated'	=> 'S\'han actualitzat els paràmetres de formatació',

	'TextHandlerSection'		=> 'Processador de text:',
	'Typografica'				=> 'Corrector tipogràfic:',
	'TypograficaInfo'			=> 'Desactivar aquesta opció fa que els processos d\'afegir comentaris i de desar pàgines siguin més ràpids.',
	'Paragrafica'				=> 'Marques de Paragrafica:',
	'ParagraficaInfo'			=> 'Semblant a l\'opció anterior, però farà que la taula de continguts automàtica que no funcioni quedi desconnectada (<code>{{toc}}</code>).',
	'AllowRawhtml'				=> 'Suport global d\'HTML:',
	'AllowRawhtmlInfo'			=> 'Aquesta opció pot ser perillosa en un lloc obert.',
	'SafeHtml'					=> 'Filtratge d\'HTML:',
	'SafeHtmlInfo'				=> 'Evita que s\'emmagatzemin objectes HTML perillosos. Desactivar el filtre en un lloc obert amb suport HTML és <span class="underline">extremament</span>indesirable!',

	'WackoFormatterSection'		=> 'Formatador de text wiki (Wacko Formatter)',
	'X11colors'					=> 'Ús dels colors X11:',
	'X11colorsInfo'				=> 'Amplia els colors disponibles per a <code>??(color) background??</code> i <code>!!(color) text!!</code>. Desactivar aquesta opció accelera els processos d\'afegir comentaris i de desar pàgines.',
	'WikiLinks'					=> 'Desactivar els enllaços wiki:',
	'WikiLinksInfo'				=> 'Desactiva l\'enllaçament de <code>CamelCaseWords</code>: les vostres paraules en CamelCase ja no s\'enllaçaran directament amb una pàgina nova. Això és útil quan treballeu en espais de noms o clústers diferents. Per defecte està desactivat.',
	'BracketsLinks'				=> 'Desactivar els enllaços entre claudets:',
	'BracketsLinksInfo'			=> 'Desactiva la sintaxi <code>[[link]]</code> i <code>((link))</code>.',
	'Formatters'				=> 'Desactivar els formatadors:',
	'FormattersInfo'			=> 'Desactiva la sintaxi <code>%%code%%</code>, utilitzada per als realçadors de sintaxi.',
	'LegacyInlineCode'			=> 'Analitza el codi en línia',
	'LegacyInlineCodeInfo'		=> 'Analitza el marcatge wiki dins de <code>##code##</code> (<span class="cite">obsolet, s\'eliminarà</span>)',

	'DateFormatsSection'		=> 'Formats de data',
	'DateFormat'				=> 'El format de la data:',
	'DateFormatInfo'			=> '(dia, mes, any)',
	'TimeFormat'				=> 'El format de l\'hora:',
	'TimeFormatInfo'			=> '(hora, minut)',
	'TimeFormatSeconds'			=> 'El format de l\'hora exacta:',
	'TimeFormatSecondsInfo'		=> '(hores, minuts, segons)',
	'NameDateMacro'				=> 'El format de la macro <code>::@::</code>:',
	'NameDateMacroInfo'			=> '(nom, hora), p. ex. <code>NomUsuari (17.11.2016 16:48)</code>',
	'Timezone'					=> 'Zona horària:',
	'TimezoneInfo'				=> 'Zona horària per mostrar les hores als usuaris que no han iniciat la sessió (visitants). Els usuaris que han iniciat la sessió poden canviar la zona horària a les seves preferències.',
	'AmericanDate'				=> 'Data americana:',
	'AmericanDateInfo'			=> 'Utilitza el format de data americà per defecte en anglès.',

	'Canonical'					=> 'Utilitzar URL completament canònics:',
	'CanonicalInfo'				=> 'Tots els enllaços es creen com a URL absoluts en la forma %1. Es preferiran els URL relatius a l\'arrel del servidor en la forma %2.',
	'LinkTarget'				=> 'On s\'obren els enllaços externs:',
	'LinkTargetInfo'			=> 'Obre cada enllaç extern en una finestra nova del navegador. Afegeix <code>target="_blank"</code> a la sintaxi dels enllaços.',
	'Noreferrer'				=> 'noreferrer:',
	'NoreferrerInfo'			=> 'Requereix que el navegador no envïi cap capçalera HTTP de referent si l\'usuari segueix l\'hiperenllaç. Afegeix <code>rel="noreferrer"</code> a la sintaxi dels enllaços.',
	'Nofollow'					=> 'nofollow:',
	'NofollowInfo'				=> 'Indica als motors de cerca que els hiperenllaços no han d\'influir en la classificació de la pàgina de destí a l\'índex del motor de cerca. Afegeix <code>rel="nofollow"</code> a la sintaxi dels enllaços.',
	'UrlsUnderscores'			=> 'Formar les adreces (URL) amb guions baixos:',
	'UrlsUnderscoresInfo'		=> 'Per exemple, amb aquesta opció %1 es converteix en %2.',
	'ShowSpaces'				=> 'Mostrar els espais als noms wiki:',
	'ShowSpacesInfo'			=> 'Mostra els espais als noms wiki, p. ex. <code>ElMeuNom</code> es mostra com a <code>El Meu Nom</code> amb aquesta opció.',
	'NumerateLinks'				=> 'Enumerar els enllaços en la vista d\'impressió:',
	'NumerateLinksInfo'			=> 'Enumera i llista tots els enllaços al final de la vista d\'impressió amb aquesta opció.',
	'YouareHereText'			=> 'Desactivar i visualitzar els enllaços autorreferents:',
	'YouareHereTextInfo'		=> 'Visualitza els enllaços a la mateixa pàgina, amb <code>&lt;b&gt;####&lt;/b&gt;</code>. Tots els enllaços a la mateixa pàgina perden el format d\'enllaç, però es mostren com a text en negreta.',

	// Pages settings
	'PagesSettingsInfo'			=> 'Aquí podeu establir o canviar les pàgines base del sistema que s\'utilitzen dins del wiki. Assegureu-vos de no oblidar de crear o canviar les pàgines corresponents del wiki seguint els paràmetres que heu definit aquí.',
	'PagesSettingsUpdated'		=> 'S\'han actualitzat les pàgines base dels paràmetres',

	'ListCount'					=> 'Nombre d\'elements per llista:',
	'ListCountInfo'				=> 'Nombre d\'elements que es mostren a cada llista per als visitants, o com a valor per defecte per als usuaris nous.',

	'ForumSection'				=> 'Opcions del fòrum',
	'ForumCluster'				=> 'Clúster del fòrum:',
	'ForumClusterInfo'			=> 'Clúster arrel de la secció del fòrum (acció %1).',
	'ForumTopics'				=> 'Nombre de temes per pàgina:',
	'ForumTopicsInfo'			=> 'Nombre de temes que es mostren a cada pàgina de la llista a les seccions del fòrum (acció %1).',
	'CommentsCount'				=> 'Nombre de comentaris per pàgina:',
	'CommentsCountInfo'			=> 'Nombre de comentaris que es mostren a la llista de comentaris de cada pàgina. S\'aplica a tots els comentaris del lloc, no només als publicats al fòrum.',

	'NewsSection'				=> 'Secció de notícies',
	'NewsCluster'				=> 'Clúster de les notícies:',
	'NewsClusterInfo'			=> 'Clúster arrel de la secció de notícies (acció %1).',
	'NewsStructure'				=> 'Estructura del clúster de notícies:',
	'NewsStructureInfo'			=> 'Emmagatzema els articles opcionalment en subclústers per any/mes o setmana (p. ex. <code>[cluster]/[year]/[month]</code>).',

	'LicenseSection'			=> 'Llicència',
	'DefaultLicense'			=> 'Llicència per defecte:',
	'DefaultLicenseInfo'		=> 'Amb quina llicència es pot publicar el vostre contingut.',
	'EnableLicense'				=> 'Activar la llicència:',
	'EnableLicenseInfo'			=> 'Activeu-ho per mostrar la informació de la llicència.',
	'LicensePerPage'			=> 'Llicència per pàgina:',
	'LicensePerPageInfo'		=> 'Permet una llicència per pàgina, que el propietari de la pàgina pot triar mitjançant les propietats de la pàgina.',

	'ServicePagesSection'		=> 'Pàgines de servei',
	'RootPage'					=> 'Pàgina principal:',
	'RootPageInfo'				=> 'Etiqueta de la vostra pàgina principal, que s\'obre automàticament quan un usuari visita el lloc.',

	'PrivacyPage'				=> 'Política de privadesa:',
	'PrivacyPageInfo'			=> 'La pàgina amb la política de privadesa del lloc.',

	'TermsPage'					=> 'Polítiques i normatives:',
	'TermsPageInfo'				=> 'La pàgina amb les normes del lloc.',

	'SearchPage'				=> 'Cerca:',
	'SearchPageInfo'			=> 'Pàgina amb el formulari de cerca (acció %1).',
	'RegistrationPage'			=> 'Registre:',
	'RegistrationPageInfo'		=> 'Pàgina per al registre d\'usuaris nous (acció %1).',
	'LoginPage'					=> 'Inici de sessió de l\'usuari:',
	'LoginPageInfo'				=> 'Pàgina d\'inici de sessió al lloc (acció %1).',
	'SettingsPage'				=> 'Preferències de l\'usuari:',
	'SettingsPageInfo'			=> 'Pàgina per personalitzar el perfil de l\'usuari (acció %1).',
	'PasswordPage'				=> 'Canviar la contrasenya:',
	'PasswordPageInfo'			=> 'Pàgina amb un formulari per canviar o consultar la contrasenya de l\'usuari (acció %1).',
	'UsersPage'					=> 'Llista d\'usuaris:',
	'UsersPageInfo'				=> 'Pàgina amb una llista d\'usuaris registrats (acció %1).',
	'CategoryPage'				=> 'Categoria:',
	'CategoryPageInfo'			=> 'Pàgina amb una llista de pàgines categoritzades (acció %1).',
	'GroupsPage'				=> 'Grups:',
	'GroupsPageInfo'			=> 'Pàgina amb una llista dels grups de treball (acció %1).',
	'WhatsNewPage'				=> 'Novetats:',
	'WhatsNewPageInfo'			=> 'Pàgina amb una llista de totes les pàgines noves, suprimides o modificades, dels fitxers adjunts nous i dels comentaris (acció %1).',
	'ChangesPage'				=> 'Canvis recents:',
	'ChangesPageInfo'			=> 'Pàgina amb una llista de les pàgines modificades darrerament (acció %1).',
	'CommentsPage'				=> 'Comentaris recents:',
	'CommentsPageInfo'			=> 'Pàgina amb una llista dels comentaris recents a la pàgina (acció %1).',
	'RemovalsPage'				=> 'Pàgines suprimides:',
	'RemovalsPageInfo'			=> 'Pàgina amb una llista de les pàgines suprimides recentment (acció %1).',
	'WantedPage'				=> 'Pàgines sol·licitades:',
	'WantedPageInfo'			=> 'Pàgina amb una llista de les pàgines que falten i que es refereixen (acció %1).',
	'OrphanedPage'				=> 'Pàgines òrfenes:',
	'OrphanedPageInfo'			=> 'Pàgina amb una llista de les pàgines existents que no estan relacionades mitjançant enllaços amb cap altra pàgina (acció %1).',
	'SandboxPage'				=> 'Zona de proves:',
	'SandboxPageInfo'			=> 'Pàgina on els usuaris poden practicar les seves habilitats en marcatge wiki.',
	'HelpPage'					=> 'Ajuda:',
	'HelpPageInfo'				=> 'La secció de documentació per treballar amb les eines del lloc.',
	'IndexPage'					=> 'Índex:',
	'IndexPageInfo'				=> 'Pàgina amb una llista de totes les pàgines (acció %1).',
	'RandomPage'				=> 'Aleatòria:',
	'RandomPageInfo'			=> 'Carrega una pàgina a l\'atzar (acció %1).',


	// Notification settings
	'NotificationSettingsInfo'	=> 'Paràmetres per a les notificacions de la plataforma.',
	'NotificationSettingsUpdated'	=> 'S\'han actualitzat els paràmetres de notificació',

	'EmailNotification'			=> 'Notificació per correu electrònic:',
	'EmailNotificationInfo'		=> 'Permet les notificacions per correu electrònic. Poseu «Activat» per enable-les i «Desactivat» per desactivar-les. Tingueu en compte que desactivar les notificacions per correu electrònic no té cap efecte sobre els correus generats com a part del procés de registre d\'usuaris.',
	'Autosubscribe'				=> 'Subscripció automàtica:',
	'AutosubscribeInfo'			=> 'Notifica automàticament el propietari de la pàgina dels canvis.',

	'NotificationSection'		=> 'Paràmetres de notificació per defecte dels usuaris',
	'NotifyPageEdit'			=> 'Notificar l\'edició de la pàgina:',
	'NotifyPageEditInfo'		=> 'Pendent: envia una notificació per correu electrònic només per al primer canvi, fins que l\'usuari torni a visitar la pàgina.',
	'NotifyMinorEdit'			=> 'Notificar les edicions menors:',
	'NotifyMinorEditInfo'		=> 'Envia les notificacions també per a les edicions menors.',
	'NotifyNewComment'			=> 'Notificar els comentaris nous:',
	'NotifyNewCommentInfo'		=> 'Pendent: envia una notificació per correu electrònic només pel primer comentari, fins que l\'usuari torni a visitar la pàgina.',

	'NotifyUserAccount'			=> 'Notificar un compte d\'usuari nou:',
	'NotifyUserAccountInfo'		=> 'L\'administrador serà avisat quan s\'hagi creat un usuari nou amb el formulari de registre.',
	'NotifyUpload'				=> 'Notificar la pujada de fitxers:',
	'NotifyUploadInfo'			=> 'Els moderadors seran avisats quan s\'hagi pujat un fitxer.',

	'PersonalMessagesSection'	=> 'Missatges privats',
	'AllowIntercomDefault'		=> 'Permetre l\'intercom:',
	'AllowIntercomDefaultInfo'	=> 'En activar aquesta opció, altres usuaris poden enviar missatges privats a l\'adreça electrònica del destinatari sense revelar l\'adreça.',
	'AllowMassemailDefault'		=> 'Permetre el correu massiu:',
	'AllowMassemailDefaultInfo'	=> 'Envia els missatges només als usuaris que han permès que els administradors els enviïn informació per correu electrònic.',

	// Resync settings
	'Synchronize'				=> 'Sincronitza',
	'UserStatsSynched'			=> 'S\'han sincronitzat les estadístiques dels usuaris.',
	'PageStatsSynched'			=> 'S\'han sincronitzat les estadístiques de les pàgines.',
	'FeedsUpdated'				=> 'S\'han actualitzat els fluxos RSS.',
	'SiteMapCreated'			=> 'S\'ha creat correctament la nova versió del mapa del lloc.',
	'ParseNextBatch'			=> 'Analitza el següent lot de pàgines:',
	'WikiLinksRestored'			=> 'S\'han restaurat els enllaços wiki.',

	'LogUserStatsSynched'		=> 'S\'han sincronitzat les estadístiques dels usuaris',
	'LogPageStatsSynched'		=> 'S\'han sincronitzat les estadístiques de les pàgines',
	'LogFeedsUpdated'			=> 'S\'han sincronitzat els fluxos RSS',
	'LogPageBodySynched'		=> 'S\'han tornat a analitzar el cos i els enllaços de les pàgines',

	'UserStats'					=> 'Estadístiques dels usuaris',
	'UserStatsInfo'				=> 'Les estadístiques dels usuaris (nombre de comentaris, pàgines pròpies, revisions i fitxers) poden diferir en algunes situacions de les dades reals. <br>Aquesta operació permet actualitzar les estadístiques perquè coincideixin amb les dades reals contingudes a la base de dades.',
	'PageStats'					=> 'Estadístiques de les pàgines',
	'PageStatsInfo'				=> 'Les estadístiques de les pàgines (nombre de comentaris, fitxers i revisions) poden diferir en algunes situacions de les dades reals. <br>Aquesta operació permet actualitzar les estadístiques perquè coincideixin amb les dades reals contingudes a la base de dades.',

	'AttachmentsInfo'			=> 'Actualitza el hash de tots els fitxers adjunts de la base de dades.',
	'AttachmentsSynched'		=> 'S\'ha tornat a calcular el hash de tots els fitxers adjunts',
	'LogAttachmentsSynched'		=> 'S\'ha tornat a calcular el hash de tots els fitxers adjunts',

	'Feeds'						=> 'Fluxos',
	'FeedsInfo'					=> 'En cas d\'edició directa de pàgines a la base de dades, el contingut dels fluxos RSS pot no reflectir els canvis fets. <br>Aquesta funció sincronitza els canals RSS amb l\'estat actual de la base de dades.',
	'XmlSiteMap'				=> 'Mapa del lloc XML',
	'XmlSiteMapInfo'			=> 'Aquesta funció sincronitza el mapa del lloc XML amb l\'estat actual de la base de dades.',
	'XmlSiteMapPeriod'			=> 'Període de %1 dies. Última escriptura: %2.',
	'XmlSiteMapView'			=> 'Mostra el mapa del lloc en una finestra nova.',

	'ReparseBody'				=> 'Torna a analitzar totes les pàgines',
	'ReparseBodyInfo'			=> 'Buida <code>body_r</code> a la taula de pàgines, de manera que cada pàgina es torni a representar la pròxima vegada que es mostri. Pot ser útil si heu modificat el formatador o heu canviat el domini del vostre wiki.',
	'PreparsedBodyPurged'		=> 'S\'ha buidat el camp <code>body_r</code> de la taula de pàgines.',

	'WikiLinksResync'			=> 'Enllaços wiki',
	'WikiLinksResyncInfo'		=> 'Torna a representar tots els enllaços del lloc i restaura el contingut de les taules <code>page_link</code> i <code>file_link</code> en cas de danys o de trasllat (això pot trigar força temps).',
	'RecompilePage'				=> 'Torna a compilar totes les pàgines (molt costós)',
	'ResyncOptions'				=> 'Opcions addicionals',
	'RecompilePageLimit'		=> 'Nombre de pàgines a analitzar alhora.',

	// Email settings
	'EmaiSettingsInfo'			=> 'Aquesta informació s\'utilitza quan el motor envia correus electrònics als vostres usuaris. Assegureu-vos que l\'adreça electrònica que indiqueu sigui vàlida, perquè qualsevol missatge rebutjat o que no es pugui lliurar probablement s\'enviarà a aquesta adreça. Si el vostre proveïdor d\'allotjament no ofereix un servei de correu electrònic natiu (basat en PHP), en comptes d\'això podeu enviar els missatges directament amb SMTP. Això requereix l\'adreça d\'un servidor adequat (consulteu el vostre proveïdor d\'allotjament si cal). Si el servidor requereix autenticació (i només si la requereix), introduïu el nom d\'usuari, la contrasenya i el mètode d\'autenticació necessaris.',

	'EmailSettingsUpdated'		=> 'S\'han actualitzat els paràmetres del correu electrònic',

	'EmailFunctionName'			=> 'Nom de la funció de correu electrònic:',
	'EmailFunctionNameInfo'		=> 'La funció de correu electrònic utilitzada per enviar els missatges a través de PHP.',
	'UseSmtpInfo'				=> 'Seleccioneu <code>SMTP</code> si voleu o heu d\'enviar el correu electrònic mitjançant un servidor anomenat en lloc de la funció de correu local.',

	'EnableEmail'				=> 'Activar el correu electrònic:',
	'EnableEmailInfo'			=> 'Activa l\'enviament de correus electrònics.',

	'EmailIdentitySettings'		=> 'Identitats de correu electrònic del lloc',
	'FromEmailName'				=> 'Nom del remitent:',
	'FromEmailNameInfo'			=> 'El nom del remitent que s\'utilitza per a la capçalera <code>From:</code> de totes les notificacions per correu electrònic enviades des del lloc.',
	'EmailSubjectPrefix'		=> 'Prefix de l\'assumpte:',
	'EmailSubjectPrefixInfo'	=> 'Prefix alternatiu de l\'assumpte del correu electrònic, p. ex. <code>[Prefixe] Tema</code>. Si no es defineix, el prefix per defecte és «Nom del lloc: %1».',

	'NoReplyEmail'				=> 'Adreça de no resposta:',
	'NoReplyEmailInfo'			=> 'Aquesta adreça, p. ex. <code>noreply@example.com</code>, apareixerà al camp d\'adreça electrònica <code>From:</code> de totes les notificacions per correu electrònic enviades des del lloc.',
	'AdminEmail'				=> 'Correu electrònic del propietari del lloc:',
	'AdminEmailInfo'			=> 'Aquesta adreça s\'utilitza per a finalitats administratius, com ara la notificació d\'usuaris nous.',
	'AbuseEmail'				=> 'Correu electrònic per a aludir a abúsos:',
	'AbuseEmailInfo'			=> 'Adreça per a les sol·licituds de qüestions urgents: registre amb un correu electrònic estranger, etc. Pot ser la mateixa que el correu electrònic del propietari del lloc.',

	'SendTestEmail'				=> 'Enviar un correu electrònic de prova',
	'SendTestEmailInfo'			=> 'Això enviarà un correu electrònic de prova a l\'adreça definida al vostre compte.',
	'TestEmailSubject'			=> 'El vostre wiki està ben configurat per enviar correus electrònics',
	'TestEmailBody'				=> 'Si heu rebut aquest correu, el vostre wiki està ben configurat per enviar correus electrònics.',
	'TestEmailMessage'			=> 'S\'ha enviat el correu electrònic de prova.<br>Si no el reps, comproveu els paràmetres de configuració del correu electrònic.',

	'SmtpSettings'				=> 'Paràmetres SMTP',
	'SmtpAutoTls'				=> 'TLS oportunista:',
	'SmtpAutoTlsInfo'			=> 'Activa el xifratge automàticament si detecta que el servidor anuncia xifratge TLS (després d\'haver-vos connectat al servidor), encara que no hagueu establert el mode de connexió per a <code>SMTPSecure</code>.',
	'SmtpConnectionMode'		=> 'Mode de connexió per a SMTP:',
	'SmtpConnectionModeInfo'	=> 'Només s\'utilitza si cal un nom d\'usuari o una contrasenya. Consulteu el vostre proveïdor si no sabeu quin mètode utilitzar.',
	'SmtpPassword'				=> 'Contrasenya SMTP:',
	'SmtpPasswordInfo'			=> 'Introduïu una contrasenya només si el vostre servidor SMTP la requereix.<br><em><strong>Avís:</strong> aquesta contrasenya es desarà en text pla a la base de dades, visible per tothom qui pugui accedir-hi o qui pugui veure aquesta pàgina de configuració.</em>',
	'SmtpPort'					=> 'Port del servidor SMTP:',
	'SmtpPortInfo'				=> 'Canvieu-ho només si sabeu que el vostre servidor SMTP és en un port diferent.<br>(per defecte: <code>tls</code> al port 587 (o bé 25) i <code>ssl</code> al port 465).',
	'SmtpServer'				=> 'Adreça del servidor SMTP:',
	'SmtpServerInfo'			=> 'Tingueu en compte que heu de proporciona el protocol que utilitza el vostre servidor. Si feu servir SSL, ha de ser <code>ssl://mail.example.com</code>.',
	'SmtpUsername'				=> 'Nom d\'usuari SMTP:',
	'SmtpUsernameInfo'			=> 'Introduïu un nom d\'usuari només si el vostre servidor SMTP el requereix.',

	// Upload settings
	'UploadSettingsInfo'		=> 'Aquí podeu configurar els paràmetres principals dels fitxers adjunts i les categories especials associades.',
	'UploadSettingsUpdated'		=> 'S\'han actualitzat els paràmetres de pujada',

	'FileUploadsSection'		=> 'Pujada de fitxers',
	'RegisteredUsers'			=> 'usuaris registrats',
	'RightToUpload'				=> 'Permisos per pujar fitxers:',
	'RightToUploadInfo'			=> '<code>admins</code> vol dir que només els usuaris que pertanyen al grup d\'administradors poden pujar fitxers. <code>1</code> vol dir que la pujada està oberta als usuaris registrats. <code>0</code> vol dir que la pujada està desactivada.',
	'UploadMaxFilesize'			=> 'Mida màxima del fitxer:',
	'UploadMaxFilesizeInfo'		=> 'Mida màxima de cada fitxer. Si aquest valor és 0, la mida màxima que es pot pujar només està limitada per la configuració de PHP.',
	'UploadQuota'				=> 'Quota total d\'adjunts:',
	'UploadQuotaInfo'			=> 'Espai de disc màxim disponible per als fitxers adjunts de tot el wiki, amb <code>0</code> com a sense límit. %1 utilitzats.',
	'UploadQuotaUser'			=> 'Quota d\'emmagatzematge per usuari:',
	'UploadQuotaUserInfo'		=> 'Restricció de la quota d\'emmagatzematge que pot pujar un únic usuari, amb <code>0</code> com a sense límit.',

	'FileTypes'					=> 'Tipus de fitxer',
	'UploadOnlyImages'			=> 'Permetre només la pujada d\'imatges:',
	'UploadOnlyImagesInfo'		=> 'Permet pujar només fitxers d\'imatge a la pàgina.',
	'AllowedUploadExts'			=> 'Tipus de fitxer permesos:',
	'AllowedUploadExtsInfo'		=> 'Extensions permeses per pujar fitxers, separades per comes (p. ex. <code>png, ogg, mp4</code>); altrament, es permeten totes les extensions de fitxer.<br>Hauríeu de limitar les extensions de fitxer permeses al mínim necessari per al bon funcionament del vostre lloc.',
	'CheckMimetype'				=> 'Comprovar el tipus MIME:',
	'CheckMimetypeInfo'			=> 'Alguns navegadors es poden enganyar perquè assumixin un tipus MIME incorrecte per als fitxers pujats. Aquesta opció s\'assegura que es rebutgin els fitxers que probablement causarien aquesta situació.',
	'SvgSanitizer'				=> 'Sanititzador de SVG:',
	'SvgSanitizerInfo'			=> 'Això permet sanititzar els fitxers SVG per evitar que s\'pujin vulnerabilitats SVG/XML.',
	'TranslitFileName'			=> 'Transliterar els noms dels fitxers:',
	'TranslitFileNameInfo'		=> 'Si és aplicable i no us calen caràcters Unicode, es recomana fermament acceptar només caràcters alfanumèrics als noms de fitxer.',
	'TranslitCaseFolding'		=> 'Convertir els noms dels fitxers a minúscules:',
	'TranslitCaseFoldingInfo'	=> 'Aquesta opció només és efectiva amb la transliteració activada.',

	'Thumbnails'				=> 'Miniatures',
	'CreateThumbnail'			=> 'Crear miniatura:',
	'CreateThumbnailInfo'		=> 'Crea una miniatura en totes les situacions possibles.',
	'ImageQuality'				=> 'Predefinició de la qualitat de la imatge:',
	'ImageQualityInfo'			=> 'Qualitat en redimensionar una miniatura. Predefinicions que trien valors per còdec que produeixen un resultat perceptiu comparable.',
	'MaxImageArea'				=> 'Àrea màxima de la imatge:',
	'MaxImageAreaInfo'			=> 'El nombre màxim de píxels que pot tenir una imatge d\'origen. Això imposa un límit a l\'ús de memòria del costat de descompressió del redimensionador d\'imatges.<br><code>-1</code> vol dir que no comprovarà la mida de la imatge abans d\'intentar redimensionar-la. <code>0</code> vol dir que determinarà el valor automàticament.',
	'MaxThumbWidth'				=> 'Amplada màxima de la miniatura en píxels:',
	'MaxThumbWidthInfo'			=> 'Una miniatura generada no excedirà l\'amplada establerta aquí.',
	'MinThumbFilesize'			=> 'Mida mínima del fitxer de miniatura:',
	'MinThumbFilesizeInfo'		=> 'No creeu cap miniatura per a les imatges més petites que això.',
	'MaxImageWidth'				=> 'Límit de mida de les imatges a les pàgines:',
	'MaxImageWidthInfo'			=> 'L\'amplada màxima que pot tenir una imatge a les pàgines; altrament es genera una miniatura reduïda.',

	// Deleted module
	'DeletedObjectsInfo'		=> "Llista de pàgines, revisions i fitxers suprimits.\n									Elimineu o restaureu les pàgines, les revisions o els fitxers de la base de dades clicant a l'enllaç <em>Elimina</em>\n									o <em>Restaura</em> a la fila corresponent. (Tingueu cura, no se sol·licita cap confirmació de supressió!)",

	// Filter module
	'FilterSettingsInfo'		=> 'Paraules que es censuraran automàticament al vostre wiki.',
	'FilterSettingsUpdated'		=> 'S\'han actualitzat els paràmetres del filtre de correu brossa',

	'WordCensoringSection'		=> 'Censura de paraules',
	'SPAMFilter'				=> 'Filtre de correu brossa:',
	'SPAMFilterInfo'			=> 'Activa el filtre de correu brossa',
	'WordList'					=> 'Llista de paraules:',
	'WordListInfo'				=> 'Paraula o expressió <code>fragment</code> que s\'ha d\'incloure a la llista negra (una per línia)',

	// Log module
	'LogFilterTip'				=> 'Filtreu els esdeveniments per criteris:',
	'LogAdvancedFilter'			=> 'Filtre avançat',
	'LogLevel'					=> 'Nivell',
	'LogLevelFilters'	=> [
		'1'		=> 'no inferior a',
		'2'		=> 'no superior a',
		'3'		=> 'igual a',
	],
	'LogDate'					=> 'Data',
	'LogEvent'					=> 'Esdeveniment',
	'LogUsername'				=> 'Nom d\'usuari',
	'LogLevels'	=> [
		'1'		=> 'crític',
		'2'		=> 'més alt',
		'3'		=> 'alt',
		'4'		=> 'mitjà',
		'5'		=> 'baix',
		'6'		=> 'més baix',
		'7'		=> 'de depuració',
	],

	'LogCollapse'        => 'contraure',
	'LogExpand'          => 'expandir',
	'LogType'              => 'Tipus',
	'LogSearch'            => 'Cerca',
	'LogSearchPlaceholder' => 'cerca missatges...',
	'LogUserId'            => 'ID de l\'usuari',
	'LogExactMatch'        => 'coincidència exacta',
	'LogFrom'              => 'Des de',
	'LogTo'                => 'Fins a',
	'LogSupportKey'        => 'Clau de suport',
	'LogContext'           => 'Context',
	'LogTarget'            => 'Objectiu',
	'LogUserAgent'         => 'Agent d\'usuari',
	'LogReferer'           => 'Referer',
	'LogTotal'             => 'Total',
	'LogFilteredBy'        => 'Filtrat per',
	'LogClearFilter'       => 'Esborrar el filtre',
	'LogActions'           => 'Accions',
	'LogDelete'            => 'Elimina',
	'LogDeleteConfirm'     => 'Voleu eliminar aquesta entrada del registre?',
	'LogDeleteSelected'    => 'Elimina les seleccionades',
	'LogBulkAction'        => '— acció massiva —',
	'LogApply'             => 'Aplica',
	'LogExportCSV'         => 'Exporta CSV',
	'LogExportJSON'        => 'Exporta JSON',
	'LogPurged'            => 'S\'ha buidat la taula del registre.',
	'LogPurgedFiltered'     => 'S\'han eliminat %1 entrades del registre pel filtre.',
	'LogDeleted'           => 'S\'ha eliminat l\'entrada del registre.',
	'LogDeletedBulk'        => 'S\'han eliminat %1 entrades del registre.',
	'LogPurgeSection'      => 'Operacions destructives',
	'LogPurgeWarning'      => 'Hi ha %1 entrades que coincideixen amb la vista actual. Utilitzeu-ho amb compte.',
	'LogPurgeConfirm'      => 'Entenc que això suprimirà permanentment les entrades del registre',
	'LogPurgeFiltered'     => 'Buida el filtre coincident',
	'LogPurgeFilteredConfirm' => 'Voleu eliminar totes les entrades que coincideixin amb el filtre actual? Això no es pot desfer.',
	'LogPurgeAll'          => 'Buida TOT el registre',
	'LogPurgeAllConfirm'   => 'Voleu eliminar TOTES les entrades del registre a la base de dades? Això no es pot desfer.',
	'LogFindRelated'       => 'Troba les entrades relacionades',
	'LogNoMatch'           => 'Cap entrada del registre coincideix amb el filtre actual.',

	'LogMarkAll'                => 'Marca totes les files d\'aquesta pàgina',
	'LogMarkNone'               => 'Desmarca totes les files',
	'LogSelectRow'              => 'Selecciona la fila',

	// Massemail module
	'MassemailInfo'				=> 'Aquí podeu enviar un missatge per correu electrònic a (1) tots els vostres usuaris o (2) tots els usuaris d\'un grup determinat que hagin activat la recepció de correu massiu. S\'enviarà un correu electrònic a l\'adreça electrònica administrativa que heu indicat, amb una còpia oculta (BCC) per a tots els destinataris. El paràmetre per defecte és incloure com a màxim 20 destinataris en aquest correu. Si hi ha més de 20 destinataris, s\'enviaran correus electrònics addicionals. Si esteu enviant correu a un grup gran de persones, tingueu paciència després d\'enviar-lo i no interromgueu la pàgina a mitjan camí. És normal que l\'enviament massiu trigui molt de temps. Se us avisarà quan el script s\'hagi completat.',
	'LogMassemail'				=> 'Enviament de correu massiu %1 al grup o usuari ',
	'MassemailSend'				=> 'Enviament de correu massiu',

	'NoEmailMessage'			=> 'Heu d\'introduir un missatge.',
	'NoEmailSubject'			=> 'Heu d\'especificar un assumpte per al vostre missatge.',
	'NoEmailRecipient'			=> 'Heu d\'especificar com a mínim un usuari o un grup d\'usuaris.',

	'MassemailSection'			=> 'Correu massiu',
	'MessageSubject'			=> 'Assumpte:',
	'MessageSubjectInfo'		=> '',
	'YourMessage'				=> 'El vostre missatge:',
	'YourMessageInfo'			=> 'Tingueu en compte que només podeu introduir text pla. Tots el marcatge s\'eliminarà abans de l\'enviament.',

	'NoUser'					=> 'Cap usuari',
	'NoUserGroup'				=> 'Cap grup d\'usuaris',

	'SendToGroup'				=> 'Envia al grup:',
	'SendToUser'				=> 'Envia a l\'usuari:',
	'SendToUserInfo'			=> 'Només rebran correus massius els usuaris que permetin que els administradors els enviïn informació per correu electrònic. Aquesta opció és a les seves preferències d\'usuari, a Notificacions.',

	// System message module
	'SystemMessageInfo'			=> '',
	'SysMsgUpdated'				=> 'S\'ha actualitzat el missatge del sistema',

	'SysMsgSection'				=> 'Missatge del sistema',
	'SysMsg'					=> 'Missatge del sistema:',
	'SysMsgInfo'				=> 'El vostre text aquí',

	'SysMsgType'				=> 'Tipus:',
	'SysMsgTypeInfo'			=> 'Tipus de missatge (CSS).',
	'SysMsgAudience'			=> 'Audiència:',
	'SysMsgAudienceInfo'		=> 'Audiència a la qual es mostra el missatge del sistema.',
	'EnableSysMsg'				=> 'Activar el missatge del sistema:',
	'EnableSysMsgInfo'			=> 'Mostra el missatge del sistema.',

	// User approval module
	'ApproveNotExists'			=> 'Seleccioneu com a mínim un usuari amb el botó Defineix.',

	'LogUserApproved'			=> 'Usuari ##%1## aprovat',
	'LogUserBlocked'			=> 'Usuari ##%1## bloquejat',
	'LogUserDeleted'			=> 'Usuari ##%1## eliminat de la base de dades',
	'LogUserCreated'			=> 'S\'ha creat un usuari nou ##%1##',
	'LogUserUpdated'			=> 'S\'ha actualitzat l\'usuari ##%1##',
	'LogUserPasswordReset'		=> 'La contrasenya de l\'usuari ##%1## s\'ha restablert correctament',

	'UserApproveInfo'			=> 'Aproveu els usuaris nous abans que puguin iniciar la sessió al lloc.',
	'Approve'					=> 'Aprova',
	'Deny'						=> 'Denega',
	'Pending'					=> 'Pendent',
	'Approved'					=> 'Aprovat',
	'Denied'					=> 'Denegat',

	// DB Backup module
	'BackupStructure'			=> 'Estructura',
	'BackupData'				=> 'Dades',
	'BackupFolder'				=> 'Carpeta',
	'BackupTable'				=> 'Taula',
	'BackupCluster'				=> 'Clúster:',
	'BackupFiles'				=> 'Fitxers',
	'BackupNote'				=> 'Nota:',
	'BackupSettings'			=> 'Indiqueu l\'esquema de còpia de seguretat desitjat.<br>El clúster arrel no afecta la còpia de seguretat dels fitxers globals ni la dels fitxers de memòria cau (si se seleccionen, sempre es desen senceres).<br><br><strong>Atenció</strong>: per evitar la pèrdua d\'informació de la base de dades en indicar el clúster arrel, les taules d\'aquesta còpia de seguretat no es reestructuraran, igual que quan només es copia l\'estructura de les taules sense desar les dades. Per fer una conversió completa de les taules al format de còpia de seguretat, heu de fer la <em> còpia de seguretat completa de la base de dades (estructura i dades) sense indicar el clúster</em>.',
	'BackupCompleted'			=> 'S\'ha completat la còpia de seguretat i l\'arquivament.<br>Els fitxers del paquet de còpia de seguretat es van desar al subdirectori %1.<br>Per baixar-lo, utilitzeu FTP (manteniu l\'estructura de directoris i els noms de fitxer en copiar-los).<br> Per restaurar una còpia de seguretat o suprimir un paquet, aneu a <a href="%2">Restaura la base de dades</a>.',
	'LogSavedBackup'			=> 'S\'ha desat la còpia de seguretat de la base de dades ##%1##',
	'Backup'					=> 'Còpia de seguretat',
	'CantReadFile'				=> 'No es pot llegir el fitxer %1.',

	// DB Restore module
	'RestoreInfo'				=> 'Podeu restaurar qualsevol dels paquets de còpia de seguretat trobats o suprimir-los del servidor.',
	'ConfirmDbRestore'			=> 'Voleu restaurar la còpia de seguretat %1?',
	'ConfirmDbRestoreInfo'		=> 'Espereu, això pot trigar una estona.',
	'RestoreWrongVersion'		=> 'Versió de WackoWiki incorrecta!',
	'DirectoryNotExecutable'	=> 'El directori %1 no és executable.',
	'BackupDelete'				=> 'Segur que voleu suprimir la còpia de seguretat %1?',
	'BackupDeleteInfo'			=> '',
	'RestoreOptions'			=> 'Opcions addicionals de restauració:',
	'RestoreOptionsInfo'		=> '* Abans de restaurar la <strong>còpia de seguretat del clúster</strong>, les taules de destinació no se suprimeixen (per evitar la pèrdua d\'informació dels clústers que no s\'han copiat). Per tant, durant el procés de recuperació es produiran registres duplicats. En mode normal, tots seran substituïts pels registres de la còpia de seguretat (amb SQL <code>REPLACE</code>), però si es marca aquesta casella, els duplicats s\'ometen (es conserven els valors actuals dels registres) i només s\'afegeixen a la taula els registres amb claus noves (SQL <code>INSERT IGNORE</code>).<br><strong>Nota</strong>: quan es restaura una còpia de seguretat completa del lloc, aquesta opció no té cap valor.<br><br>** Si la còpia de seguretat conté els fitxers de l\'usuari (globals i per pàgina, fitxers de memòria cau, etc.), en mode normal substitueixen els fitxers existents amb els mateixos noms i es col·loquen al mateix directori en restaurar-los. Aquesta opció us permet conservar les còpies actuals dels fitxers i restaurar des d\'una còpia de seguretat només els fitxers nous (els que falten al servidor).',
	'IgnoreDuplicatedKeysNr'	=> 'Ignorar les claus de taula duplicades (no substituir)',
	'IgnoreSameFiles'			=> 'Ignorar els fitxers iguals (no sobreescriure)',
	'NoBackupsAvailable'		=> 'No hi ha còpies de seguretat disponibles.',
	'BackupEntireSite'			=> 'Tot el lloc',
	'BackupRestored'			=> 'S\'ha restaurat la còpia de seguretat; a sota hi ha adjunt un informe resumit. Per suprimir aquest paquet de còpia de seguretat, cliqueu',
	'BackupRemoved'				=> 'La còpia de seguretat seleccionada s\'ha suprimit correctament.',
	'LogRemovedBackup'			=> 'S\'ha suprimit la còpia de seguretat de la base de dades ##%1##',

	'DbEngineInvalid'			=> 'Motor de base de dades no vàlid, s\'espera %1',
	'RestoreStarted'			=> 'Restauració iniciada',
	'RestoreParameters'			=> 'S\'han utilitzat els paràmetres',
	'IgnoreDuplicatedKeys'		=> 'Ignorar les claus duplicades',
	'IgnoreDuplicatedFiles'		=> 'Ignorar els fitxers duplicats',
	'SavedCluster'				=> 'Clúster desat',
	'DataProtection'			=> 'Protecció de dades: %1 omès',
	'AssumeDropTable'			=> 'Assumeix %1',
	'RestoreSQLiteDatabase'		=> 'Restauració de la base de dades SQLite',
	'SQLiteDatabaseRestored'	=> 'Base de dades restaurada correctament des de:',
	'RestoreTableStructure'		=> 'Restauració de l\'estructura de la taula',
	'RunSqlQueries'				=> 'Executa les instruccions SQL:',
	'CompletedSqlQueries'		=> 'S\'ha completat. Instruccions processades:',
	'NoTableStructure'			=> 'No s\'ha desat l\'estructura de les taules: omet',
	'RestoreRecords'			=> 'Restaura el contingut de les taules',
	'ProcessTablesDump'			=> 'Només baixa i processa les descàrregues de les taules',
	'Instruction'				=> 'Instrucció',
	'RestoredRecords'			=> 'registres:',
	'RecordsRestoreDone'		=> 'S\'ha completat. Entrades totals:',
	'SkippedRecords'			=> 'Dades no desades: omet',
	'RestoringFiles'			=> 'Restauració dels fitxers',
	'DecompressAndStore'		=> 'Descomprimeix i desa el contingut dels directoris',
	'HomonymicFiles'			=> 'fitxers homònims',
	'RestoreSkip'				=> 'omet',
	'RestoreReplace'			=> 'substitueix',
	'RestoreFile'				=> 'Fitxer:',
	'RestoredFiles'				=> 'restaurats:',
	'SkippedFiles'				=> 'ometsos:',
	'FileRestoreDone'			=> 'S\'ha completat. Fitxers totals:',
	'FilesAll'					=> 'tots:',
	'SkipFiles'					=> 'Els fitxers no es desen: omet',
	'RestoreDone'				=> 'RESTAURACIÓ COMPLETADA',

	'BackupCreationDate'		=> 'Data de creació',
	'BackupPackageContents'		=> 'El contingut del paquet',
	'BackupRestore'				=> 'Restaura',
	'BackupRemove'				=> 'Elimina',
	'RestoreYes'				=> 'Sí',
	'RestoreNo'					=> 'No',
	'LogDbRestored'				=> 'S\'ha restaurat la còpia de seguretat ##%1## de la base de dades.',

	'BackupArchived'			=> 'Còpia de seguretat %1 arxivada.',
	'BackupArchiveExists'		=> 'L\'arxiu de la còpia de seguretat %1 ja existeix.',
	'LogBackupArchived'			=> 'Còpia de seguretat ##%1## arxivada.',

	// User module
	'UsersInfo'					=> 'Aquí podeu canviar les dades dels vostres usuaris i determinades opcions específiques.',

	'UsersAdded'				=> 'S\'ha afegit l\'usuari',
	'UsersDeleteInfo'			=> 'Elimina l\'usuari:',
	'EditButton'				=> 'Edita',
	'UsersAddNew'				=> 'Afegeix un usuari nou',
	'UsersDelete'				=> 'Segur que voleu suprimir l\'usuari %1?',
	'UsersDeleted'				=> 'L\'usuari %1 s\'ha eliminat de la base de dades.',
	'UsersRename'				=> 'Renomeu l\'usuari %1 a',
	'UsersRenameInfo'			=> '* Nota: el canvi afectarà totes les pàgines assignades a aquest usuari.',
	'UsersUpdated'				=> 'L\'usuari s\'ha actualitzat correctament.',

	'UserIP'					=> 'IP',
	'UserSignuptime'			=> 'Moment del registre',
	'UserActions'				=> 'Accions',
	'NoMatchingUser'			=> 'Cap usuari que compleixi els criteris',

	'UserAccountNotify'			=> 'Notifica l\'usuari',
	'UserNotifySignup'			=> 'informa l\'usuari sobre el compte nou',
	'UserVerifyEmail'			=> 'estableix el token de confirmació del correu i afegeix un enllaç per verificar el correu electrònic',
	'UserReVerifyEmail'			=> 'Torna a enviar el token de confirmació del correu electrònic',

	// Groups module
	'GroupsInfo'				=> 'Des d\'aquest panell podeu administrar tots els vostres grups d\'usuaris. Podeu suprimir, crear i editar els grups existents. A més, podeu triar els responsables dels grups, alternar l\'estat obert, ocult o tancat del grup i establir el nom i la descripció del grup.',

	'LogMembersUpdated'			=> 'S\'han actualitzat els membres del grup d\'usuaris',
	'LogMemberAdded'			=> 'S\'ha afegit el membre ##%1## al grup ##%2##',
	'LogMemberRemoved'			=> 'S\'ha eliminat el membre ##%1## del grup ##%2##',
	'LogGroupCreated'			=> 'S\'ha creat un grup nou ##%1##',
	'LogGroupRenamed'			=> 'El grup ##%1## s\'ha reanomenat a ##%2##',
	'LogGroupRemoved'			=> 'S\'ha suprimit el grup ##%1##',

	'GroupsMembersFor'			=> 'Membres del grup',
	'GroupsDescription'			=> 'Descripció',
	'GroupsModerator'			=> 'Moderador',
	'GroupsOpen'				=> 'Obert',
	'GroupsActive'				=> 'Actiu',
	'GroupsTip'					=> 'Faci clic per editar el grup',
	'GroupsUpdated'				=> 'Grups actualitzats',
	'GroupsAlreadyExists'		=> 'Aquest grup ja existeix.',
	'GroupsAdded'				=> 'El grup s\'ha afegit correctament.',
	'GroupsRenamed'				=> 'El grup s\'ha reanomenat correctament.',
	'GroupsDeleted'				=> 'El grup %1 i totes les pàgines associades s\'han eliminat de la base de dades.',
	'GroupsAdd'					=> 'Afegiu un grup nou',
	'GroupsRename'				=> 'Reanomeneu el grup %1 a',
	'GroupsRenameInfo'			=> '* Nota: El canvi afectarà totes les pàgines que tenen assignat aquest grup.',
	'GroupsDelete'				=> 'Segur que vostè vol eliminar el grup %1?',
	'GroupsDeleteInfo'			=> '* Nota: El canvi afectarà tots els membres que tenen assignat aquest grup.',
	'GroupsIsSystem'			=> 'El grup %1 pertany al sistema i no es pot eliminar.',
	'GroupsStoreButton'			=> 'Desa els grups',
	'GroupsEditInfo'			=> 'Per editar la llista de grups, seleccioneu el botó d\'opció.',

	'GroupAddMember'			=> 'Afegir un membre',
	'GroupRemoveMember'			=> 'Eliminar un membre',
	'GroupAddNew'				=> 'Afegir un grup',
	'GroupEdit'					=> 'Edició del grup',
	'GroupDelete'				=> 'Eliminació del grup',

	'MembersAddNew'				=> 'Afegir un membre nou',
	'MembersAdded'				=> 'El membre nou s\'ha afegit correctament al grup.',
	'MembersRemove'				=> 'Segur que vostè vol eliminar el membre %1?',
	'MembersRemoved'			=> 'El membre s\'ha eliminat del grup.',

	// Statistics module
	'DbStatSection'				=> 'Estadístiques de la base de dades',
	'DbTable'					=> 'Taula',
	'DbRecords'					=> 'Registres',
	'DbSize'					=> 'Mida',
	'DbIndex'					=> 'Índex',
	'DbTotal'					=> 'Total',

	'FileStatSection'			=> 'Estadístiques del sistema de fitxers',
	'FileFolder'				=> 'Carpeta',
	'FileFiles'					=> 'Fitxers',
	'FileSize'					=> 'Mida',
	'FileTotal'					=> 'Total',

	// Sysinfo module
	'SysInfo'					=> 'Informació de la versió:',
	'SysParameter'				=> 'Paràmetre',
	'SysValues'					=> 'Valors',

	'WackoVersion'				=> 'WackoWiki',
	'LastWackoUpdate'			=> 'Darrera actualització',
	'ServerOS'					=> 'OS',
	'ServerName'				=> 'Nom del servidor',
	'WebServer'					=> 'Servidor web',
	'HttpProtocol'				=> 'Protocol HTTP',
	'DbVersion'					=> 'Base de dades',
	'SqlModesGlobal'			=> 'Modes SQL globals',
	'SqlModesSession'			=> 'Modes SQL de la sessió',
	'IcuVersion'				=> 'ICU',
	'PhpVersion'				=> 'PHP',
	'MemoryLimit'				=> 'Memòria',
	'UploadFilesizeMax'			=> 'Mida màxima de l\'enviament de fitxers',
	'PostMaxSize'				=> 'Mida màxima de la petició POST',
	'MaxExecutionTime'			=> 'Temps màxim d\'execució',
	'SessionPath'				=> 'Camí de la sessió',
	'PhpDefaultCharset'			=> 'Joc de caràcters per defecte de PHP',
	'GZipCompression'			=> 'Compressió GZip',
	'PhpExtensions'				=> 'Extensions de PHP',
	'ApacheModules'				=> 'Mòduls d\'Apache',

	// DB repair module
	'DbRepairSection'			=> 'Reparar la base de dades',
	'DbRepair'					=> 'Reparar la base de dades',
	'DbRepairInfo'				=> 'Aquest script pot buscar automàticament alguns problemes habituals de la base de dades i reparar-los. La reparació pot trigar una estona, així que vostè ha de ser pacient.',

	'DbOptimizeRepairSection'	=> 'Reparar i optimitzar la base de dades',
	'DbOptimizeRepair'			=> 'Reparar i optimitzar la base de dades',
	'DbOptimizeRepairInfo'		=> 'Aquest script també pot intentar optimitzar la base de dades. Això millora el rendiment en algunes situacions. La reparació i l\'optimització de la base de dades poden trigar molt de temps i la base de dades quedarà bloquejada mentre s\'optimitza.',

	'TableOk'					=> 'La taula %1 està bé.',
	'TableNotOk'				=> 'La taula %1 no està bé. Informa de l\'error següent: %2. Aquest script intentarà reparar aquesta taula&hellip;',
	'TableRepaired'				=> 'La taula %1 s\'ha reparat correctament.',
	'TableRepairFailed'			=> 'No s\'ha pogut reparar la taula %1. <br>Error: %2',
	'TableAlreadyOptimized'		=> 'La taula %1 ja està optimitzada.',
	'TableOptimized'			=> 'La taula %1 s\'ha optimitzat correctament.',
	'TableOptimizeFailed'		=> 'No s\'ha pogut optimitzar la taula %1. <br>Error: %2',
	'TableNotRepaired'			=> 'No s\'han pogut reparar alguns problemes de la base de dades.',
	'RepairsComplete'			=> 'Reparacions completades',

	// Inconsistencies module
	'InconsistenciesInfo'		=> 'Mostreu i corregiu les inconsistències, suprimiu o assigneu els registres orfans a un usuari / valor nou.',
	'Inconsistencies'			=> 'Inconsistències',
	'CheckDatabase'				=> 'Base de dades',
	'CheckDatabaseInfo'			=> 'Comprova si hi ha inconsistències entre els registres de la base de dades.',
	'CheckFiles'				=> 'Fitxers',
	'CheckFilesInfo'			=> 'Comprova si hi ha fitxers abandonats, és a dir, fitxers que ja no tenen cap referència a la taula de fitxers.',
	'Records'					=> 'Registres',
	'InconsistenciesNone'		=> 'No s\'ha trobat cap inconsistència de dades.',
	'InconsistenciesDone'		=> 'S\'han resolt les inconsistències de dades.',
	'InconsistenciesRemoved'	=> 'Inconsistències eliminades',
	'Check'						=> 'Comprovar',
	'Solve'						=> 'Resoldre',

	// Bad Behaviour module
	'BbInfo'					=> 'Detecta i bloqueja els accessos web no desitjats i nega l\'accés als robots de correu brossa automatitzats.<br>Per a més informació, vostè ha de visitar la pàgina inicial de %1.',
	'BbEnable'					=> 'Activar Bad Behaviour:',
	'BbEnableInfo'				=> 'Totes les altres opcions es poden canviar a la carpeta de configuració %1.',
	'BbStats'					=> 'Bad Behaviour ha bloquejat %1 intents d\'accés en els darrers 7 dies.',

	'BbSummary'					=> 'Resum',
	'BbLog'						=> 'Registre',
	'BbSettings'				=> 'Configuració',
	'BbWhitelist'				=> 'Llista blanca',

	// --> Log
	'BbHits'					=> 'Accessos',
	'BbRecordsFiltered'			=> 'Mostrant %1 de %2 registres filtrats per',
	'BbStatus'					=> 'Estat',
	'BbBlocked'					=> 'Bloquejat',
	'BbPermitted'				=> 'Permès',
	'BbIp'						=> 'IP',
	'BbGetPost'					=> 'GET/POST',
	'BbUri'						=> 'URI',
	'BbRecordsAll'				=> 'Mostrant tots els %1 registres',
	'BbShow'					=> 'Mostrar',
	'BbIpDateStatus'			=> 'IP/Data/Estat',
	'BbHeaders'					=> 'Capçaleres',
	'BbEntity'					=> 'Entitat',

	'BbSearchPlaceholder'        => 'Cerquei UA, URI, IP, amfitrió, support_key, estat…',
	'BbFilterAnyCategory'        => 'Qualsevol categoria',
	'BbFilterAnyMethod'          => 'Qualsevol mètode',
	'BbFilterAnyStatus'          => 'Qualsevol estat',
	'BbFilterBlockedOnly'        => 'Només els bloquejats',
	'BbFilterPermittedOnly'      => 'Només els permesos',
	'BbFilterApply'              => 'Aplicar',
	'BbFilterClear'              => 'Netejar els filtres',
	'BbChipSearch'               => 'Cerca',
	'BbChipCategory'             => 'Categoria',
	'BbChipMethod'               => 'Mètode',
	'BbChipStatus'               => 'Estat',
	'BbChipRemove'               => 'Eliminar aquest filtre',
	'BbFilterByCategory'         => 'Filtrar per aquesta categoria',
	'BbSearchBySupportKey'       => 'Cercar aquesta clau de suport',

	// === Check flag (operator-marked records, exempt from autodelete) ===
	'BbFilterAnyCheck'         => 'Qualsevol estat de comprovació',
	'BbFilterCheckedOnly'      => 'Només els comprovats',
	'BbFilterUncheckedOnly'    => 'Només els no comprovats',
	'BbChipCheck'              => 'Estat de comprovació',
	'BbChecked'                => 'comprovat',
	'BbUnchecked'              => 'no comprovat',
	'BbActionCheck'            => 'comprovar',
	'BbActionUncheck'          => 'descomprovar',
	'BbRowChecked'             => 'Entrada del registre marcada com a comprovada',
	'BbRowUnchecked'           => 'Entrada del registre sense comprovar',
	'BbRowCheckedHint'         => 'Aquest registre està comprovat — queda exempt de la neteja automàtica',
	'BbRowUncheckedHint'       => 'Marqueu aquest registre per conservar-lo durant la neteja automàtica',
	'BbBulkCheckSelected'      => 'Marcar com a comprovats',
	'BbBulkUncheckSelected'    => 'Desmarcar la marca de comprovació',
	'BbBulkChecked'            => 'S\'han marcat %1 entrades com a comprovades',
	'BbBulkUnchecked'          => 'S\'han desmarcat %1 entrades',

	// --> Whitelist
	'BbOptionsSaved'			=> 'Les opcions s\'han desat.',
	'BbWhitelistHint'			=> 'Una llista blanca inadequada EXPOSARÀ vostè al correu brossa, o farà que Bad Behaviour deixi de funcionar del tot! NO POSI A LA LLISTA BLANCA a menys que estigui 100% SEGUR que ho ha de fer.',
	'BbIpAddress'				=> 'Adreça IP',
	'BbIpAddressInfo'			=> 'Adreces IP o intervals d\'adreces en format CIDR per posar a la llista blanca (un per línia)',
	'BbUrl'						=> 'URL',
	'BbUrlInfo'					=> 'Fragments d\'URL que comencen amb la / després del nom del vostre lloc web (un per línia)',
	'BbUserAgent'				=> 'Agent d\'usuari',
	'BbUserAgentInfo'			=> 'Cadenes d\'agents d\'usuari per posar a la llista blanca (un per línia)',

	// --> Settings
	'BbSettingsUpdated'			=> 'S\'ha actualitzat la configuració de Bad Behaviour',
	'BbLogRequest'				=> 'Registrar les peticions HTTP',
	'BbLogVerbose'				=> 'Detallat',
	'BbLogNormal'				=> 'Normal (recomanat)',
	'BbLogOff'					=> 'No registrar (no recomanat)',
	'BbSecurity'				=> 'Seguretat',
	'BbStrict'					=> 'Comprovació estricta',
	'BbStrictInfo'				=> 'bloqueja més correu brossa però pot bloquejar persones',
	'BbOffsiteForms'			=> 'Permetre l\'enviament de formularis des d\'altres llocs web',
	'BbOffsiteFormsInfo'		=> 'necessari per a OpenID; augmenta el correu brossa rebut',
	'BbHttpbl'					=> 'http:BL',
	'BbHttpblInfo'				=> 'Per utilitzar les funcions http:BL de Bad Behaviour, vostè ha de tenir una %1',
	'BbHttpblKey'				=> 'Clau d\'accés http:BL',
	'BbHttpblThreat'			=> 'Nivell mínim d\'amenença (es recomana 25)',
	'BbHttpblMaxage'			=> 'Antiguitat màxima de les dades (es recomana 30)',
	'BbReverseProxy'			=> 'Proxy invers / balancejador de càrrega',
	'BbReverseProxyInfo'		=> 'Si utilitzeu Bad Behaviour darrere d\'un proxy invers, un balancejador de càrrega, un accelerador HTTP, una memòria cau de contingut o una tecnologia similar, activeu l\'opció de proxy invers.<br>Si teniu una cadena de dos o més proxies inversos entre el vostre servidor i Internet pública, vostè ha d\'especificar <em>tots</em> els intervals d\'adreces IP (en format CIDR) de tots els vostres servidors proxy, balancejadors de càrrega, etc. Altrament, Bad Behaviour pot no ser capaç de determinar l\'adreça IP real del client.<br>A més, els vostres servidors proxy inversos han d\'establir en una capçalera HTTP l\'adreça IP del client d\'Internet des de la qual van rebre la petició. Si no especifica cap capçalera, s\'utilitzarà %1. La majoria de servidors proxy ja admeten X-Forwarded-For i llavors només hauria d\'assegurar que estigui activat als seus servidors proxy. Altres noms de capçaleres d\'ús habitual són %2 i %3.',
	'BbReverseProxyEnable'		=> 'Activar el proxy invers',
	'BbReverseProxyHeader'		=> 'Capçalera que conté l\'adreça IP dels clients d\'Internet',
	'BbReverseProxyAddresses'	=> 'Adreces IP o intervals d\'adreces en format CIDR per als vostres servidors proxy (un per línia)',

	'BbBehavioral'           => 'Anàlisi del comportament',
	'BbEnableBehavioral'     => 'Activar l\'anàlisi del comportament (anomalies de ritme, UA/IP rotatiu)',
	'BbEnableBehavioralInfo' => 'Segueix els patrons de petició per sessió. És segur mantenir-lo activat.',
	'BbEnableFingerprinting' => 'Activar l\'empremta digital TLS/HTTP/2 (JA3, H2, ordre de les capçaleres)',
	'BbEnableFingerprintingInfo' => 'Només bloqueja les empremites dolentes conegudes. Requereix enable_fingerprinting=true. Pot provocar falsos positius en navegadors o proxies antics.',
	'BbInspectJson'          => 'Inspeccionar els cossos JSON de les peticions per detectar atacs',
	'BbInspectJsonInfo'      => 'AVÍS: Trenca les API AJAX/JSON (el marcatge del wiki i els fragments de codi provoke falsos positius). Mantingueu-lo DESACTIVAT.',
	'BbInspectMultipart'     => 'Inspeccionar els cossos multipart/form-data de les peticions per detectar atacs',
	'BbInspectMultipartInfo' => 'AVÍS: Trenca l\'enviament de fitxers. Mantingueu-lo DESACTIVAT.',

	'BbEnableClientHints'      => 'Activar la validació de Client Hints',
	'BbEnableClientHintsInfo'  => 'Valida les capçaleres Sec-CH-UA amb el User-Agent per detectar navegadors suplantats (Chrome 89+).',
	'BbEnableAgentic'          => 'Activar la detecció del comportament agèntic',
	'BbEnableAgenticInfo'      => 'Detecta els patrons dels agents de IA: pensar i després consultar, navegació no lineal, objectius precisos.',
	'BbStrictSearchEngines'    => 'Motors de cerca estrictos',
	'BbStrictSearchEnginesInfo' => 'Aplica comprovacions més estrictes als robots de motors de cerca no verificats (Googlebot, Bingbot, …) abans de permetre\'ls el pas.',
	'BbEnableDynamicIp'        => 'Activar l\'obtenció d\'intervals d\'IP dinàmics',
	'BbEnableDynamicIpInfo'    => 'Obté els intervals d\'IP oficials de Google, Bing, OpenAI, Anthropic, Apple, etc. (en memòria cau 24 h, amb reserva obsoleta de 7 dies).',

	'BbAiCrawlers'           => 'Control dels robots d\'IA',
	'BbBlockUnverifiedAi'    => 'Bloquejar els robots d\'IA no verificats',
	'BbBlockUnverifiedAiInfo' => 'Bloqueja els robots d\'IA que no superen la verificació DNS/IP (robots suplantats).',
	'BbStrictAi'             => 'Mode d\'IA estricte (bloquejar fins i tot les IA verificades no autoritzades)',
	'BbStrictAiInfo'         => 'Bloqueja TOTS els robots d\'IA que no estan a la llista de permesos, encara que estiguin verificats.',
	'BbAllowedAiCrawlers'    => 'Tokens de robots d\'IA permesos (un per línia)',
	'BbAllowedAiCrawlersInfo' => 'Tokens: GPTBot, ClaudeBot, Google-Extended, PerplexityBot, Meta-ExternalAgent, Applebot-Extended, CCBot, ia_archiver',

	'BbDnsbl'                => 'DNSBL / http:BL',
	'BbDnsblEnabled'         => 'Activar les comprovacions DNSBL',
	'BbDnsblLists'           => 'Llestes DNSBL (un per línia)',
	'BbDnsblListsInfo'       => 'Per defecte: zen.spamhaus.org, bl.spamcop.net',

	'BbRateLimits'           => 'Limitació de ritme',
	'BbRateLimitEnabled'     => 'Activar la limitació de ritme',
	'BbRateGlobalRequests'   => 'Peticions globals per finestra',
	'BbRateGlobalWindow'     => 'Finestra global (segons)',
	'BbRatePerMinuteRequests'=> 'Peticions per minut',
	'BbRatePerMinuteWindow'  => 'Finestra per minut (segons)',
	'BbRatePostRequests'     => 'Peticions POST per finestra',
	'BbRatePostWindow'       => 'Finestra POST (segons)',
	'BbRateLoginRequests'    => 'Peticions d\'inici de sessió per finestra',
	'BbRateLoginWindow'      => 'Finestra d\'inici de sessió (segons)',

	'BbChallenge'            => 'Sistema de reptes',
	'BbChallengeEnabled'     => 'Activar els reptes',
	'BbChallengeProvider'    => 'Proveïdor de reptes',
	'BbChallengeSiteKey'     => 'Clau del lloc',
	'BbChallengeSecretKey'   => 'Clau secreta',
	'BbRecaptchaMinScore'    => 'Puntuació mínima de reCAPTCHA v3',

	'BbPerformance'          => 'Rendiment',
	'BbSkipExtensions'       => 'ExtENSIONS a ometre (un per línia)',
	'BbSkipPaths'            => 'Prefixos de camí a ometre (un per línia)',

	'BbGeoip'                => 'Bloqueig GeoIP / ASN',
	'BbGeoipEnabled'         => 'Activar les consultes GeoIP',
	'BbGeoipDbPath'          => 'Camí de la base de dades MaxMind',
	'BbBlockedCountries'     => 'Països bloquejats (codis ISO, un per línia)',
	'BbBlockedAsns'          => 'ASN bloquejats (un per línia)',

	'BbBlockPage'                  => 'Pàgina de bloqueig',
	'BbShowDetailedBlockPage'      => 'Mostrar la pàgina de bloqueig detallada',
	'BbShowDetailedBlockPageInfo'  => 'Mostra el motiu, l\'URI de la petició i la clau tècnica de suport a la pàgina de bloqueig. Recomanat per a la producció.',
	'BbShowContactInfo'            => 'Mostrar la informació de contacte a la pàgina de bloqueig',
	'BbShowContactInfoInfo'        => 'Mostra l\'adreça electrònica de l\'administrador a la pàgina de bloqueig (només té efecte quan la pàgina de bloqueig detallada està activada).',
	'BbSettingsSaveFailed'         => 'No s\'han pogut desar la configuració de Bad Behaviour',

	// === Basic section ===
	'BbBasicSection'      => 'Configuració bàsica',
	'BbAdvancedSection'   => 'Configuració avançada',
	'BbAdvancedHint'      => 'La majoria d\'administradors no haurien de necessitar canviar aquestes opcions.',

	// === Basic knobs ===
	'BbPreset'            => 'Configuració predefinida dels robots',
	'BbPresetInfo'        => 'Quins robots s\'han de reconèixer. "minimal" (per defecte) és el més ràpid; "full" és el més exhaustiu.',
	'BbStrictness'        => 'Actitud de bloqueig',
	'BbStrictnessInfo'    => 'monitor-only només registra i no bloqueja res; normal bloqueja els atacants verificats; strict bloqueja de manera agressiva.',
	'BbLoggingMode'       => 'Registre',
	'BbLoggingModeInfo'   => 'Normal (recomanat), Detallat (registra cada petició), Desactivat',
	'BbLogModeNormal'     => 'Normal',
	'BbLogModeVerbose'    => 'Detallat',
	'BbLogModeOff'        => 'Desactivat',
	'BbBehindProxy'       => 'El lloc està darrere d\'un proxy invers o d\'una CDN',
	'BbBehindProxyInfo'   => 'Activeu-ho si està darrere de Cloudflare, AWS, GCP, Fastly, etc. Vostè ha d\'afegir els intervals d\'IP dels proxies a Avançat — sense ells no es poden determinar les IP reals dels clients.',

	// === Advanced section headers ===
	'BbAdvCore'           => 'Nucli',
	'BbAdvReverseProxy'   => 'Proxy invers',
	'BbAdvAiCrawlers'     => 'Robots d\'IA',
	'BbAdvBotCategories'  => 'Categories de robots',
	'BbAdvDnsVerification'=> 'Verificació DNS',
	'BbAdvRateLimits'     => 'Limitació de ritme',
	'BbAdvHeadDetection'  => 'Detecció de peticions HEAD',
	'BbAdvAssetScraping'  => 'Detecció del rastreig d\'actius',
	'BbAdvDynamicIp'      => 'Intervals d\'IP dinàmics',
	'BbAdvOnDemandRefresh'=> 'Actualització a petició',
	'BbAdvHttpbl'         => 'Project Honeypot http:BL',
	'BbAdvDnsbl'          => 'DNSBL',
	'BbAdvChallenge'      => 'Repte / CAPTCHA',
	'BbAdvPerformance'    => 'Rendiment',
	'BbAdvGeoip'          => 'Bloqueig GeoIP / ASN',
	'BbAdvFingerprints'   => 'Empremtes digitals TLS / HTTP/2',
	'BbAdvCustomRules'    => 'Regles personalitzades',
	'BbAdvBlockPage'      => 'Pàgina de bloqueig',

	// === on_demand_ip_refresh cloud providers ===
	'BbCloudProviderAws'        => 'AWS',
	'BbCloudProviderCloudflare' => 'Cloudflare',
	'BbCloudProviderFastly'     => 'Fastly',
	'BbCloudProviderGcp'        => 'Google Cloud',
	'BbCloudProvidersInfo'      => 'Limiteu l\'actualització a petició a proveïdors concrets. Buit = tots quatre.',

	// === Log retention ===
	'BbAdvLogRetention'              => 'Retenció del registre',
	'BbLogRetentionEnabled'          => 'Activar la neteja automàtica del registre',
	'BbLogRetentionEnabledInfo'      => 'Elimina periòdicament les files del registre que són més antigues que la finestra de retenció. Recomanat per a llocs sense accés a cron.',
	'BbLogRetentionMaxAgeDays'       => 'Finestra de retenció (dies)',
	'BbLogRetentionMaxAgeDaysInfo'   => 'Les files més antigues que això s\'eliminen. Per defecte: 7. Valors habituals: 7, 14, 30, 90.',
	'BbLogRetentionMaxRows'          => 'Nombre màxim de files (0 = sense límit)',
	'BbLogRetentionMaxRowsInfo'      => 'Si es defineix, les files més antigues s\'eliminen sempre que la taula superi aquesta mida, independentment de l\'edat. Útil per a llocs amb molt de trànsit.',
	'BbLogRetentionProbability'       => 'Denominador de la probabilitat (1 de N)',
	'BbLogRetentionProbabilityInfo'   => '1 de cada N peticions comprova la condició d\'obsolescència. Com més alt és el valor, menys càrrega té la base de dades. Per defecte: 1000.',
	'BbLogRetentionMinInterval'      => 'Interval mínim entre netejes (segons)',
	'BbLogRetentionMinIntervalInfo'  => 'Límit inferior estricte de la freqüència de neteja. Per defecte: 21600 (6 h).',
	'BbLogRetentionLockTtl'          => 'TTL del bloqueig de neteja (segons)',
	'BbLogRetentionLockTtlInfo'      => 'Temps durant el qual es manté el mutex de neteja. Per defecte: 600 (10 min).',

	// === misc new fields ===
	'BbDnsVerificationEnabled'  => 'Activar la verificació DNS',
	'BbDnsVerificationInfo'     => 'Verifica les declaracions dels robots (p. ex. Googlebot) amb una consulta DNS inversa. Detecta els robots suplantats.',
	'BbDnsTimeoutMs'            => 'Temps d\'espera de la consulta DNS (ms)',
	'BbDnsPositiveTtl'          => 'TTL de la memòria cau positiva (segons)',
	'BbDnsNegativeTtl'          => 'TTL de la memòria cau negativa (segons)',
	'BbDnsRequireForward'       => 'Exigir la confirmació directa (coincidència del registre PTR i A)',
	'BbDnsRequireForwardInfo'   => 'Detecta la suplantació de PTR però afegeix latència i risc de falsos positius amb IPv6.',

	'BbHeadRefererExemptPaths'  => 'Camins exents de HEAD (un per línia)',
	'BbHeadRefererExemptInfo'   => 'Camins on és legitim una petició HEAD sense Referer (p. ex. /api/, /wp-json/).',

	'BbAssetExtensionsLabel'    => 'Extensions d\'actius a protegir (un per línia)',
	'BbAssetExtensionsInfo'     => 'Tipus de fitxer vigilats per detectar el rastreig directe sense carregar pàgines.',

	'BbOnDemandBotIds'          => 'ID de robots a actualitzar (buit = tots)',
	'BbOnDemandBotIdsInfo'      => 'Limiteu l\'actualització a robots concrets. Deixeu-ho buit per actualitzar tots els robots registrats.',
	'BbOnDemandProbability'     => 'Denominador de la probabilitat (1 de N)',
	'BbOnDemandMinAge'          => 'Antiguitat mínima de la memòria cau (segons)',
	'BbOnDemandLockTtl'         => 'TTL del bloqueig (segons)',
	'BbOnDemandCacheTtl'        => 'TTL de la memòria cau (segons)',
	'BbOnDemandFeedTimeout'     => 'Temps d\'espera per obtenir els fluxos (segons)',

	'BbDynamicIpTtl'            => 'TTL de la memòria cau (segons)',
	'BbDynamicIpFeeds'          => 'Fluxos a actualitzar (un per línia)',

	// === Time-window selector / dashboards ===
	'BbLastSeen'             => 'Darrera vegada',
	'BbSeverity'             => 'Gravetat',
	'BbStatusBreakdown'      => 'Desglossament per estat',
	'BbBotBreakdown'         => 'Desglossament per robots',
	'BbTopBlocked'           => 'IP denegades principals',
	'BbGeoSummary'           => 'Resum geogràfic',
	'BbCountry'              => 'País',
	'BbAsn'                  => 'ASN',
	'BbVerifiedPct'          => '% verificat',
	'BbNoData'               => 'No hi ha dades per a la finestra seleccionada',
	'BbCategory'             => 'Categoria',
	'BbResponseTime'         => 'Temps de resposta',
	'BbDateCol'              => 'Hora / IP / Estat',
	'BbSelectRow'            => 'Seleccionar la fila',

	// === Active-filter chips ===
	'BbChipSlow'             => 'Només les lentes',
	'BbChipDate'             => 'Interval de dates',
	'BbChipResolved'         => 'Resoltes',
	'BbChipStatusCode' => 'Codi d\'estat',
	'BbChipIp'         => 'IP',
	'BbChipUa'         => 'UA',
	'BbChipUri'        => 'URI',
	'BbChipJa3'        => 'JA3',
	'BbChipAsn'        => 'ASN',
	'BbChipCountry'    => 'País',

	// === Manage view additions ===
	'BbViewHeaders'          => 'Veure les capçaleres',
	'BbViewBody'             => 'Veure el cos',
	'BbViewContentLabel'     => 'Contingut',
	'BbViewModeFull'         => 'Complet (sempre visible)',
	'BbViewModeTeaser'       => 'Avís (faci clic per ampliar)',
	'BbViewModeHidden'       => 'Ocult (es mostra a petició)',
	'BbHide'                 => 'amagar',
	'BbChars'                => 'caràcters',

	// === Custom rules ===
	'BbCustomRules'                => 'Regles personalitzades',
	'BbCustomRulesLabel'           => 'Regles personalitzades (un objecte JSON per línia)',
	'BbCustomRulesInfo'            => 'Cada línia és un objecte JSON amb les claus: type (ip|ua_regex|ua_contains|asn|country|header), value, action (allow|block|challenge|log) i id. Exemple: {"type":"ua_regex","value":"/Googlebot/i","action":"log","id":"audit_googlebot"}',

	// === Body scan ===
	'BbBodyScanSkipFields'         => 'Camps exclosos de l\'exploració del cos',
	'BbBodyScanSkipFieldsInfo'     => 'Un nom de camp per línia. Els camps indicats s\'exclouen durant la inspecció del cos per detectar SQL/XSS.',

	// === Advanced filters ===
	'BbAdvancedFilters'     => 'Filtres avançats',
	'BbDateFrom'            => 'Des de',
	'BbDateTo'              => 'Fins a',
	'BbJa3'                 => 'Hash JA3',
	'BbSlowOnly'            => 'Només les peticions lentes (>1s)',

	// === Resolved workflow ===
	'BbResolvedActive'      => 'Només les actives',
	'BbResolvedOnly'        => 'Només les resoltes',
	'BbResolvedAll'         => 'Actives + resoltes',
	'BbResolved'            => 'resoltes',
	'BbActionResolve'       => 'resoldre',
	'BbActionUnresolve'     => 'no resoldre',
	'BbRowResolved'         => 'Entrada del registre marcada com a resolta',
	'BbRowUnresolved'       => 'Entrada del registre marcada com a no resolta',

	// === Bulk actions ===
	'BbBulkDeleteSelected'      => 'Suprimir les seleccionades',
	'BbBulkWhitelistSelected'   => 'Afegir les IP a la llista blanca',
	'BbBulkResolveSelected'     => 'Marcar com a resoltes',
	'BbBulkUnresolveSelected'   => 'Marcar com a no resoltes',
	'BbBulkHint'                => 'Primer marqueu les files i després feu clic en una acció.',
	'BbNoItemsSelected'         => 'No s\'ha seleccionat cap element',
	'BbBulkDeleted'             => 'S\'han suprimit %1 entrades del registre',
	'BbBulkWhitelisted'         => 'S\'han afegit %1 IP a la llista blanca',
	'BbBulkResolved'            => 'S\'han marcat %1 entrades com a resoltes',
	'BbBulkUnresolved'          => 'S\'han marcat %1 entrades com a no resoltes',
	'BbMarkAll'                 => 'Marcar totes les files d\'aquesta pàgina',
	'BbMarkNone'                => 'Desmarcar totes les files',

	'BbBulkFailed'              => 'No s\'han pogut actualitzar les files seleccionades. Comproveu la base de dades o torneu-ho a provar.',
	'BbBulkWhitelistedNone'     => 'No s\'ha afegit cap IP nova — totes les IP seleccionades ja eren a la llista blanca.',

	// === Verified badge ===
	'BbVerified'             => 'verificat',
	'BbUnverified'           => 'no verificat',

	// === ResultCode enum mapping (BbStatus_<code>) ===
	'BbStatus_allowed'                    => 'Petició permesa',
	'BbStatus_blocked.bot'                => 'Robot conegut bloquejat',
	'BbStatus_blocked.ai_crawler'         => 'Robot d\'IA bloquejat',
	'BbStatus_blocked.seo_crawler'        => 'Robot SEO bloquejat',
	'BbStatus_blocked.malicious_ua'       => 'User-Agent maliciós',
	'BbStatus_blocked.attack_pattern'     => 'S\'ha detectat una càrrega d\'atac',
	'BbStatus_blocked.dnsbl'              => 'Coincidència DNSBL',
	'BbStatus_blocked.httpbl'             => 'Coincidència http:BL',
	'BbStatus_blocked.behavioral'         => 'Anomalia de comportament',
	'BbStatus_blocked.fingerprint'        => 'Empremta digital dolenta',
	'BbStatus_blocked.rate_limit'         => 'Límit de ritme superat',
	'BbStatus_blocked.custom_rule'        => 'Coincidència amb una regla personalitzada',
	'BbStatus_blocked.geoip'              => 'Bloqueig GeoIP',
	'BbStatus_blocked.residential_proxy'  => 'Proxy residencial bloquejat',
	'BbStatus_challenge.required'         => 'Cal un repte',
	'BbStatus_challenge.failed'           => 'El repte ha fallat',
	'BbStatus_error.internal'             => 'Error intern',
	'BbStatus_error.configuration'        => 'Error de configuració',

	// === Time-window tabs ===
	'BbWindow24h' => 'Darreres 24 hores',
	'BbWindow7d'  => 'Darrers 7 dies',
	'BbWindow30d' => 'Darrers 30 dies',
	'BbWindowAll' => 'Tot el temps',

	// === Preset dropdown ===
	'BbPresetMinimal'        => 'Mínim (per defecte)',
	'BbPresetFull'           => 'Complet',
	'BbPresetVerifiedOnly'   => 'Només els verificats',
	'BbPresetNoAi'           => 'Sense IA',
	'BbPresetNoSeo'          => 'Sense SEO',
	'BbPresetEuOnly'         => 'Només la UE',
	'BbPresetHumanOnly'      => 'Només humans',
	'BbPresetCustom'         => 'Personalitzat',

	// === Strictness dropdown ===
	'BbStrictnessMonitorOnly' => 'Només monitorització',
	'BbStrictnessNormal'      => 'Normal',
	'BbStrictnessStrict'      => 'Estricte',

	// === Challenge provider dropdown ===
	'BbChallengeProviderBuiltin'   => 'Integrat (PoW)',
	'BbChallengeProviderHcaptcha'  => 'hCaptcha',
	'BbChallengeProviderRecaptcha' => 'reCAPTCHA v3',
	'BbChallengeProviderTurnstile' => 'Cloudflare Turnstile',

	// === Head Request Detection (newly translated form labels) ===
	'BbEnableHeadRequest'        => 'Activar la detecció de peticions HEAD',
	'BbHeadRequireReferer'       => 'Exigir el Referer en les peticions HEAD',
	'BbHeadFloodThreshold'       => 'Llindar d\'inundació (per sessió)',
	'BbHeadProbeThreshold'       => 'Llindar de sondeig (per IP / 5 min)',

	// === Asset Scraping (newly translated form labels) ===
	'BbEnableAssetScraping'        => 'Activar la detecció del rastreig d\'actius',
	'BbAssetNoRefererThreshold'    => 'Llindar sense referer (per IP / hora)',
	'BbAssetOnlySessionThreshold'  => 'Llindar de sessió només amb\'actius',
	'BbAssetPatternThreshold'      => 'Llindar de patró seqüencial (per IP / 5 min)',

	// === Dynamic IP Ranges ===
	'BbEnableDynamicIpRanges' => 'Activar els intervals d\'IP dinàmics',

	// === On-demand IP Refresh ===
	'BbEnableOnDemandRefresh'    => 'Activar l\'actualització a petició',
	'BbOnDemandRefreshInfo'      => 'Actualitza la memòria cau d\'intervals d\'IP durant les peticions. Utilitzeu-lo quan no tingueu accés a cron.',
	'BbOnDemandBotIdsPlaceholder' => 'googlebot, gptbot, claude…',

	// === Fingerprint field labels ===
	'BbFpBadJa3'          => 'JA3 dolent',
	'BbFpBadH2'           => 'H2 dolent',
	'BbFpBotHeaderOrders' => 'Ordres de capçaleres dels robots',
	'BbFpExpectedJa3'     => 'JA3 esperat',

	// === Bot category list titles + hint ===
	'BbListBlocked'   => 'Bloquejat',
	'BbListChallenge' => 'Repte (CAPTCHA)',
	'BbListLogOnly'   => 'Només registrar (sense aplicació)',
	'BbListAllowed'   => 'Permès explícitament',
	'BbListHint'      => 'Les categories d\'aquesta llista reben l\'acció independentment de la categoria per defecte.',

	// === Bot category dropdown labels (manage filter) ===
	'BbCatSearchEngine'    => 'Motor de cerca',
	'BbCatAiCrawler'       => 'Robot d\'IA',
	'BbCatSocialCrawler'   => 'Robot de xarxes socials',
	'BbCatSeoCrawler'      => 'Robot SEO',
	'BbCatArchiveCrawler'  => 'Robot d\'arxiu',
	'BbCatMonitoring'      => 'Monitorització',
	'BbCatFeedReader'      => 'Lector de fluxos',
	'BbCatShoppingCrawler' => 'Robot de compres',
	'BbCatCloudInfra'      => 'Infraestructura del núvol',
	'BbCatSecurityScanner' => 'Analitzador de seguretat',
	'BbCatResidentialProxy'=> 'Proxy residencial',
	'BbCatMalicious'       => 'Maliciós',
	'BbCatUnknown'         => 'Desconegut',

	// === Placeholders ===
	'BbJa3Placeholder' => 'Hash de 32 caràcters',

	// === Summary severity group labels ===
	'BbSevAttackPatterns' => 'Patrons d\'atac',
	'BbSevChallenges'     => 'Reptes emesos',
	'BbSevPermitted'      => 'Permesos',
	'BbSevErrors'         => 'Errors',

	// === Summary table column (was used but missing from set) ===
	'BbCategories' => 'Categories',

	'BbResultBreakdown'    => 'Desglossament dels resultats',
	'BbBreakdownBlocked'   => 'Bloquejats',
	'BbBreakdownMonitored' => 'Monitoritzats',
	'BbBreakdownAllowed'   => 'Permesos',
	'BbViewAllInLog'       => 'Veure-ho tot al registre',
	'BbAllowedHintVerbose' => 'El trànsit permès només es registra quan el registre detallat està activat. Activeu logging_mode=verbose a Configuració per veure què hi passa.',


// Mail queue operational messages
	'tool_mailqueue' => [
		'name' => 'Cua de correu',
		'title' => 'Estat de la cua de correu',
	],
	'MailQueueCliHint' => 'Executeu %1 des de cron o systemd per buidar la cua. Desactiveu l’addició de missatges nous i trameteu la feina acumulada abans de tornar al lliurament síncron.',
	'MailQueueAsync' => 'Lliurament asíncron:',
	'MailQueueOldest' => 'Missatge pendent més antic (UTC):',
	'MailQueueWorkers' => 'Treballadors',
	'MailQueueNoWorkers' => 'Cap treballador no ha informat encara d’una execució. La fondària de la cua per si sola no demostra que el lliurament funcioni correctament.',
	'MailQueueWorker' => 'Treballador',
	'MailQueueStopped' => 'Aturat (UTC)',
	'MailQueueLastResult' => 'Darrer resultat',
	'MailQueueRecent' => 'Missatges recents',
	'MailQueueEmpty' => 'La cua és buida.',
	'MailQueueAttempts' => 'Intents',
	'MailQueueErrorClass' => 'Classe d’error',
	'MailQueueRetryNow' => 'Torna a posar a la cua',
	'MailQueueRetryDone' => 'El missatge s’ha tornat a posar a la cua. No s’ha enviat cap correu des del tauler d’administració.',
	'MailQueueDeleteDone' => 'S’han purgat les metadades del missatge en estat final.',
	'MailQueueActionFailed' => 'L’acció de la cua ha fallat perquè l’estat del missatge ha canviat o l’acció no està permesa.',
	'MailQueueEnable' => 'Posa el correu sortint a la cua:',
	'MailQueueEnableInfo' => 'Desa el correu sortint per al treballador CLI en lloc d’enviar-lo durant la sol·licitud del visitant. Executeu el treballador abans d’activar aquesta opció.',
	'TestEmailQueued' => 'El correu de prova s’ha posat a la cua.<br>Executeu el treballador de la cua de correu per lliurar-lo.',
	'MassemailQueued' => 'Correu massiu posat a la cua',
	'MailQueueDigestInterval' => 'Interval del resum de seguiment en segons (0 = lliurament immediat):',
];
