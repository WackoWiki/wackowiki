<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$ap_translation = [

	'CategoryArray'		=> [
		'basics'		=> 'Funcións básicas',
		'preferences'	=> 'Preferencias',
		'content'		=> 'Contido',
		'users'			=> 'Usuarios',
		'maintenance'	=> 'Mantemento',
		'messages'		=> 'Mensaxes',
		'extension'		=> 'Extensión',
		'database'		=> 'Base de datos',
	],

	// Admin panel
	'AdminPanel'				=> 'Panel de control da administración',
	'RecoveryMode'				=> 'Modo de recuperación',
	'Authorization'				=> 'Autorización',
	'AuthorizationTip'			=> 'Introduza o contrasinal administrativo (asegúrese de que o seu navegador permite as cookies).',
	'NoRecoveryPassword'		=> '¡Non se especificou o contrasinal administrativo!',
	'NoRecoveryPasswordTip'		=> 'Nota: ¡a ausencia dun contrasinal administrativo é unha ameaza para a seguridade! Introduza o hash do seu contrasinal no ficheiro de configuración e execute o programa de novo.',

	'ApDevNologinBlocked'		=> 'Acceso bloqueado: AP_DEV_NOLOGIN está activado en admin.php pero a solicitude non proviña de localhost (127.0.0.1, ::1, ou localhost). Esta é unha opción só para desenvolvemento e debe desactivarse en producción. Estabeleza <code>AP_DEV_NOLOGIN = 0</code> en admin.php para restabelecer o acceso.',
	'ApDevNologinBlockedLog'	=> '!!! SEGURIDADE: %1 está activado pero admin.php foi accedido desde unha dirección non local (%2). Bloqueouse o acceso ao panel de administración.',

	'ErrorLoadingModule'		=> 'Erro ao cargar o módulo de administración %1: non existe.',

	'ApHomePage'				=> 'Páxina de inicio',
	'ApHomePageTip'				=> 'Abre a páxina de inicio; non abandona a administración do sistema',
	'ApLogOut'					=> 'Pechar sesión',
	'ApLogOutTip'				=> 'Abandonar a administración do sistema',

	'TimeLeft'					=> 'Tempo restante:  %1 minuto(s)',
	'TimeLeftInfinity'			=> 'Tempo restante:  %1 (modo de desenvolvedor)',
	'ApVersion'					=> 'versión',

	'SiteOpen'					=> 'Abrir',
	'SiteOpened'				=> 'site aberto',
	'SiteOpenedTip'				=> 'O sitio está aberto',
	'SiteClose'					=> 'Pechar',
	'SiteClosed'				=> 'site pechado',
	'SiteClosedTip'				=> 'O sitio está pechado',

	'System'					=> 'Sistema',

	// Generic
	'Cancel'					=> 'Cancelar',
	'Add'						=> 'Engadir',
	'Edit'						=> 'Editar',
	'Remove'					=> 'Eliminar',
	'Enabled'					=> 'Activado',
	'Disabled'					=> 'Desactivado',
	'None'						=> 'ningún',
	'Mandatory'					=> 'Obrigatorio',
	'Admin'						=> 'Admin',
	'Min'						=> 'Mín',
	'Max'						=> 'Máx',

	'MiscellaneousSection'		=> 'Diversos',
	'MainSection'				=> 'Opcións xerais',

	'DirNotWritable'			=> 'O directorio %1 non é escribible.',
	'FileNotWritable'			=> 'O ficheiro %1 non é escribible.',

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
		'name'		=> 'Básico',
		'title'		=> 'Configuración básica',
	],

	// Config Appearance module
	'config_appearance'		=> [
		'name'		=> 'Aparencia',
		'title'		=> 'Configuración da aparencia',
	],

	// Config Email module
	'config_email'		=> [
		'name'		=> 'Correo electrónico',
		'title'		=> 'Configuración do correo electrónico',
	],

	// Config Syndication module
	'config_syndication'		=> [
		'name'		=> 'Sindicación',
		'title'		=> 'Configuración da sindicación',
	],

	// Config Filter module
	'config_filter'		=> [
		'name'		=> 'Filtro',
		'title'		=> 'Configuración do filtro',
	],

	// Config Formatter module
	'config_formatter'		=> [
		'name'		=> 'Formatador',
		'title'		=> 'Opcións de formato',
	],

	// Config Notifications module
	'config_notifications'		=> [
		'name'		=> 'Notificacións',
		'title'		=> 'Configuración das notificacións',
	],

	// Config Pages module
	'config_pages'		=> [
		'name'		=> 'Páxinas',
		'title'		=> 'Páxinas e parámetros do sitio',
	],

	// Config Permissions module
	'config_permissions'		=> [
		'name'		=> 'Permisos',
		'title'		=> 'Configuración dos permisos',
	],

	// Config Security module
	'config_security'		=> [
		'name'		=> 'Seguridade',
		'title'		=> 'Configuración dos subsistemas de seguridade',
	],

	// Config System module
	'config_system'		=> [
		'name'		=> 'Sistema',
		'title'		=> 'Opcións do sistema',
	],

	// Config Upload module
	'config_upload'		=> [
		'name'		=> 'Envío',
		'title'		=> 'Configuración dos anexos',
	],

	// Deleted module
	'content_deleted'		=> [
		'name'		=> 'Eliminados',
		'title'		=> 'Contido eliminado recentemente',
	],

	// Menu module
	'content_menu'		=> [
		'name'		=> 'Menú',
		'title'		=> 'Engadir, editar ou eliminar elementos do menú predeterminado',
	],

	// DB Backup module
	'db_backup'		=> [
		'name'		=> 'Copia de seguridad',
		'title'		=> 'Copia de seguridad dos datos',
	],

	// DB Repair module
	'db_repair'		=> [
		'name'		=> 'Reparación',
		'title'		=> 'Reparar e optimizar a base de datos',
	],

	// DB Restore module
	'db_restore'		=> [
		'name'		=> 'Restauración',
		'title'		=> 'Restaurar os datos da copia de seguridad',
	],

	// Dashboard module
	'main'		=> [
		'name'		=> 'Menú principal',
		'title'		=> 'Administración de WackoWiki',
	],

	// Inconsistencies module
	'maint_inconsistencies'		=> [
		'name'		=> 'Inconsistencias',
		'title'		=> 'Corrección das inconsistencia dos datos',
	],

	// Data Synchronization module
	'maint_resync'		=> [
		'name'		=> 'Sincronización de datos',
		'title'		=> 'Sincronización dos datos',
	],

	// Mass email module
	'massemail'		=> [
		'name'		=> 'Correo masivo',
		'title'		=> 'Correo masivo',
	],

	// System message module
	'messages'		=> [
		'name'		=> 'Mensaxe do sistema',
		'title'		=> 'Mensaxes do sistema',
	],

	// System Info module
	'system_info'		=> [
		'name'		=> 'Información do sistema',
		'title'		=> 'Información do sistema',
	],

	// System log module
	'system_log'		=> [
		'name'		=> 'Rexistro do sistema',
		'title'		=> 'Rexistro de eventos do sistema',
	],

	// Statistics module
	'system_statistics'		=> [
		'name'		=> 'Estatísticas',
		'title'		=> 'Mostrar as estatísticas',
	],

	// Bad Behaviour module
	'tool_badbehaviour'		=> [
		'name'		=> 'Bad Behaviour',
		'title'		=> 'Bad Behaviour',
	],

	// Registration Approval module
	'user_approve'		=> [
		'name'		=> 'Aprobar',
		'title'		=> 'Aprobación do rexistro de usuarios',
	],

	// Groups module
	'user_groups'		=> [
		'name'		=> 'Grupos',
		'title'		=> 'Xestión de grupos',
	],

	// User module
	'user_users'		=> [
		'name'		=> 'Usuarios',
		'title'		=> 'Xestión de usuarios',
	],

	// Main module
	'MainNote'					=> 'Nota: recoméndase bloquear temporalmente o acceso ao sitio para o mantemento administrativo.',

	'PurgeSessions'				=> 'Purgar',
	'PurgeSessionsTip'			=> 'Purgar todas as sesións',
	'PurgeSessionsConfirm'		=> 'Seguro que desexa purgar todas as sesións? Isto pechará a sesión de todos os usuarios.',
	'PurgeSessionsExplain'		=> 'Purgar todas as sesións. Isto pechará a sesión de todos os usuarios ao truncar a táboa auth_token.',
	'PurgeSessionsDone'			=> 'Sesións purgadas correctamente.',

	// Basic settings
	'BasicSettingsInfo'			=> '',
	'BasicSettingsUpdated'		=> 'Actualizouse a configuración básica',
	'LogBasicSettingsUpdated'	=> 'Actualizouse a configuración básica',

	'SiteName'					=> 'Nome do sitio:',
	'SiteNameInfo'				=> 'O título deste sitio. Aparece no título do navegador, na cabeceira do tema, nas notificacións por correo electrónico, etc.',
	'SiteDesc'					=> 'Descrición do sitio:',
	'SiteDescInfo'				=> 'Complemento do título do sitio que aparece na cabeceira das páxinas. Explica, en poucas palabras, de que trata este sitio.',
	'AdminName'					=> 'Administrador do sitio:',
	'AdminNameInfo'				=> 'Nome de usuario da persoa responsable do soporte global do sitio. Este nome non se usa para determinar os dereitos de acceso, pero convén que coincida co nome do administrador principal do sitio.',

	'LanguageSection'			=> 'Idioma',
	'DefaultLanguage'			=> 'Idioma predeterminado:',
	'DefaultLanguageInfo'		=> 'Especifica o idioma das mensaxes amosadas aos visitas non rexistradas, así como a configuración da rexión.',
	'MultiLanguage'				=> 'Compatibilidade multilingüe:',
	'MultiLanguageInfo'			=> 'Activa a posibilidade de seleccionar un idioma páxina a páxina.',
	'AllowedLanguages'			=> 'Idiomas permitidos:',
	'AllowedLanguagesInfo'		=> 'Recoméndase seleccionar só o conxunto de idiomas que desexa usar, xa que doutro xeito se seleccionan todos os idiomas.',

	'CommentSection'			=> 'Comentarios',
	'AllowComments'				=> 'Permitir comentarios:',
	'AllowCommentsInfo'			=> 'Activa os comentarios só para visitas ou usuarios rexistrados, ou desactívaos en todo o sitio.',
	'SortingComments'			=> 'Ordenación dos comentarios:',
	'SortingCommentsInfo'		=> 'Cambia a orde en que se amosan os comentarios da páxina, co comentario máis recente OU o máis antigo na parte superior.',
	'CommentsOffset'			=> 'Páxina de comentarios:',
	'CommentsOffsetInfo'		=> 'Páxina de comentarios que se amosa por defecto',

	'ToolbarSection'			=> 'Barra de ferramentas',
	'CommentsPanel'				=> 'Panel de comentarios:',
	'CommentsPanelInfo'			=> 'A mostra predeterminada dos comentarios na parte inferior da páxina.',
	'FilePanel'					=> 'Panel de ficheiros:',
	'FilePanelInfo'				=> 'A mostra predeterminada dos anexos na parte inferior da páxina.',
	'TagsPanel'					=> 'Panel de etiquetas:',
	'TagsPanelInfo'				=> 'A mostra predeterminada do panel de etiquetas na parte inferior da páxina.',

	'NavigationSection'			=> 'Navegación',
	'ShowPermalink'				=> 'Amosar o enlace permanente:',
	'ShowPermalinkInfo'			=> 'A mostra predeterminada do enlace permanente da versión actual da páxina.',
	'TocPanel'					=> 'Panel do índice:',
	'TocPanelInfo'				=> 'A mostra predeterminada do panel do índice de contidos dunha páxina (pode requirir soporte nas plantillas).',
	'SectionsPanel'				=> 'Panel de seccións:',
	'SectionsPanelInfo'			=> 'Por defecto, amosa o panel de páxinas adxacentes (require soporte nas plantillas).',
	'DisplayingSections'		=> 'Amosar seccións:',
	'DisplayingSectionsInfo'	=> 'Cando están establecidas as opcións anteriores, se amosan só as subpáxinas da páxina (<em>inferior</em>), só as páxinas veciñas (<em>superior</em>), ambas ou outras (<em>árbore</em>).',
	'MenuItems'					=> 'Elementos do menú:',
	'MenuItemsInfo'				=> 'Número predeterminado de elementos do menú que se amosan (pode requirir soporte nas plantillas).',

	'HandlerSection'			=> 'Manexadores',
	'HideRevisions'				=> 'Amoscandar as revisións:',
	'HideRevisionsInfo'			=> 'A mostra predeterminada das revisións da páxina.',
	'AttachmentHandler'			=> 'Activar o manexador de anexos:',
	'AttachmentHandlerInfo'		=> 'Permite amosar o manexador de anexos.',
	'SourceHandler'				=> 'Activar o manexador do código fonte:',
	'SourceHandlerInfo'			=> 'Permite amosar o manexador do código fonte.',
	'ExportHandler'				=> 'Activar o manexador de exportación XML:',
	'ExportHandlerInfo'			=> 'Permite amosar o manexador de exportación XML.',

	'DiffModeSection'			=> 'Modos de diferenza',
	'DefaultDiffModeSetting'	=> 'Modo de diferenza predeterminado:',
	'DefaultDiffModeSettingInfo'=> 'Modo de diferenza preseleccionado.',
	'AllowedDiffMode'			=> 'Modos de diferenza permitidos:',
	'AllowedDiffModeInfo'		=> 'Recoméndase seleccionar só o conxunto de modos de diferenza que desexa usar, xa que doutro xeito se seleccionan todos.',
	'NotifyDiffMode'			=> 'Modo de diferenza nas notificacións:',
	'NotifyDiffModeInfo'		=> 'Modo de diferenza usado nas notificacións no corpo do correo electrónico.',

	'EditingSection'			=> 'Edición',
	'EditSummary'				=> 'Resumo da edición:',
	'EditSummaryInfo'			=> 'Amosa o resumo dos cambios no modo de edición.',
	'MinorEdit'					=> 'Edición menor:',
	'MinorEditInfo'				=> 'Activa a opción de edición menor no modo de edición.',
	'SectionEdit'				=> 'Edición de seccións:',
	'SectionEditInfo'			=> 'Activa a edición de só unha sección dunha páxina.',
	'ReviewSettings'			=> 'Revisión:',
	'ReviewSettingsInfo'		=> 'Activa a opción de revisión no modo de edición.',
	'PublishAnonymously'		=> 'Permitir a publicación anónima:',
	'PublishAnonymouslyInfo'	=> 'Permite que os usuarios publiquen de forma anónima (para agochar o nome).',

	'DefaultRenameRedirect'		=> 'Ao renomear, crear unha redirección:',
	'DefaultRenameRedirectInfo'	=> 'Por defecto, ofrece establecer unha redirección á dirección anterior da páxina que se renomea.',
	'StoreDeletedPages'			=> 'Conservar as páxinas eliminadas:',
	'StoreDeletedPagesInfo'		=> 'Cando elimina unha páxina, un comentario ou un ficheiro, consérvalo nunha sección especial, onde estará dispoñible para a revisión e a recuperación durante un certo período de tempo (como se describe a continuación).',
	'KeepDeletedTime'			=> 'Tempo de conservación das páxinas eliminadas:',
	'KeepDeletedTimeInfo'		=> 'O período en días. Ten sentido só coa opción anterior. Use cero para asegurarse de que as entidades nunca se eliminan (neste caso o administrador pode baleirar o "carro" manualmente).',
	'PagesPurgeTime'			=> 'Tempo de conservación das revisións das páxinas:',
	'PagesPurgeTimeInfo'		=> 'Elimina automaticamente as versións máis antigas dentro do número de días indicado. Se introduce cero, as versións máis antigas non se eliminarán.',
	'EnableReferrers'			=> 'Activar as referencias:',
	'EnableReferrersInfo'		=> 'Permite a creación e a amosanza das referencias externas.',
	'ReferrersPurgeTime'		=> 'Tempo de conservación das referencias:',
	'ReferrersPurgeTimeInfo'	=> 'Conserva o historial das páxinas externas que refiren este sitio durante un número de días determinado como máximo. Use cero para asegurarse de que as referencias nunca se eliminan (pero, num sitio moi visitado, isto pode provocar o desbordamento da base de datos).',
	'EnableCounters'			=> 'Contadores de visitas:',
	'EnableCountersInfo'		=> 'Permite os contadores de visitas por páxina e activa a amosanza de estatísticas sinxelas. Non se contan as visións do propietario da páxina.',

	// Syndication settings
	'SyndicationSettingsInfo'		=> 'Controla a configuración predeterminada de sindicación web do seu sitio.',
	'SyndicationSettingsUpdated'	=> 'Actualizouse a configuración da sindicación.',

	'FeedsSection'				=> 'Fontes',
	'EnableFeeds'				=> 'Activar as fontes:',
	'EnableFeedsInfo'			=> 'Activa ou desactiva as fontes RSS de toda a wiki.',
	'XmlChangeLink'				=> 'Modo de ligazón da fonte de cambios:',
	'XmlChangeLinkInfo'			=> 'Define a que apuntan os elementos da fonte de cambios XML.',
	'XmlChangeLinkMode'			=> [
		'1'		=> 'vista de diferenzas',
		'2'		=> 'a páxina revisada',
		'3'		=> 'a lista de revisións',
		'4'		=> 'a páxina actual',
	],

	'XmlSitemap'				=> 'Mapa do sitio XML:',
	'XmlSitemapInfo'			=> 'Crea un ficheiro XML chamado %1 dentro do cartafol xml. Pode engadir a ruta do mapa do sitio no ficheiro robots.txt do seu directorio raíz así:',
	'XmlSitemapGz'				=> 'Compresión do mapa do sitio XML:',
	'XmlSitemapGzInfo'			=> 'Se desexa, pode comprimir o ficheiro de texto do mapa do sitio con gzip para reducir o ancho de banda necesario.',
	'XmlSitemapTime'			=> 'Tempo de xeración do mapa do sitio XML:',
	'XmlSitemapTimeInfo'		=> 'Xera o mapa do sitio só unha vez cada certo número de días. Estabeleza cero para xeralo en cada cambio de páxina.',

	'SearchSection'				=> 'Busca',
	'OpenSearch'				=> 'OpenSearch:',
	'OpenSearchInfo'			=> 'Crea o ficheiro de descrición de OpenSearch no cartafol XML e activa o autodescubrimento do complemento de busca na cabeceira HTML.',
	'SearchEngineVisibility'	=> 'Bloquear os motores de busca (visibilidade nos motores de busca):',
	'SearchEngineVisibilityInfo'=> 'Bloquea os motores de busca, pero permite as visitas normais. Anula a configuración das páxinas. <br>Desanima os motores de busca a indexar este sitio. Corresponde aos motores de busca respectar esta solicitude.',



	// Appearance settings
	'AppearanceSettingsInfo'	=> 'Controla a configuración predeterminada de amosanza do seu sitio.',
	'AppearanceSettingsUpdated'	=> 'Actualizouse a configuración da aparencia.',

	'LogoOff'					=> 'Desactivado',
	'LogoOnly'					=> 'logo',
	'LogoAndTitle'				=> 'logo e título',

	'LogoSection'				=> 'Logo',
	'SiteLogo'					=> 'Logo do sitio:',
	'SiteLogoInfo'				=> 'O seu logo aparecerá normalmente na esquina superior esquerda da aplicación. O tamaño máximo é 2 MiB. As dimensiwns óptimas son 255 píxeles de ancho por 55 píxeles de alto.',
	'LogoDimensions'			=> 'Dimensiños do logo:',
	'LogoDimensionsInfo'		=> 'Largo e alto do logo amosado.',
	'LogoDisplayMode'			=> 'Modo de amosanza do logo:',
	'LogoDisplayModeInfo'		=> 'Define a aparencia do logo. Por defecto está desactivado.',

	'FaviconSection'			=> 'Favicon',
	'SiteFavicon'				=> 'Favicon do sitio:',
	'SiteFaviconInfo'			=> 'O seu icono de acceso rápido, é dicir o favicon, amosase na barra de enderezos, nas lapelas e nos marcadores da maioria dos navegadores. Isto anula o favicon do seu tema.',
	'SiteFaviconTooBig'			=> 'O favicon é maior que 64 × 64 px.',
	'ThemeColor'				=> 'Cor do tema para a barra de enderezos:',
	'ThemeColorInfo'			=> 'O navegador establecerá a cor da barra de enderezos de cada páxina segundo a cor CSS indicada.',
	'ColorScheme'				=> 'Esquema de cor:',
	'ColorSchemeInfo'			=> 'O esquema de cor da wiki. As visitas e os usuarios novos ven este esquema; os usuarios rexistrados poden cambialo nos seus axustes.',
	'ColorSchemeAuto'			=> 'Automático (sistema)',
	'ColorSchemeLight'			=> 'Claro',
	'ColorSchemeDark'			=> 'Escuro',

	'LayoutSection'				=> 'Disposición',
	'Theme'						=> 'Tema:',
	'ThemeInfo'					=> 'Deseño de plantilla que o sitio usa por defecto.',
	'ResetUserTheme'			=> 'Restablecer todos os temas dos usuarios:',
	'ResetUserThemeInfo'		=> 'Restablece todos os temas dos usuarios. Aviso: Esta acción devolve todos os temas seleccionados polos usuarios ao tema global predeterminado.',
	'SetBackUserTheme'			=> 'Devolve todos os temas dos usuarios ao tema %1.',
	'ThemesAllowed'				=> 'Temas permitidos:',
	'ThemesAllowedInfo'			=> 'Seleccione os temas permitidos, que o usuario poderá escoller; doutro xeito, permítese calquera tema dispoñible.',
	'ThemesPerPage'				=> 'Temas por páxina:',
	'ThemesPerPageInfo'			=> 'Permite temas por páxina, que o propietario da páxina pode escoller mediante as propiedades da páxina.',


	'StickyRails'				=> 'Paneis laterais fixos:',
	'StickyRailsInfo'			=> 'Valor predeterminado do sitio para a árbore de páxinas da esquerda e o índice de contidos da dereita. Os usuarios con sesión iniciada poden sobrescribilo en Axustes do usuario → Navegación.',

	'StickyRailMode'			=> 'Modo de disposición dos paneis:',
	'StickyRailModeInfo'		=> 'Como se sitúan os paneis respecto da columna principal de contido.',
	'StickyRailModeAuto'		=> 'Automático',
	'StickyRailModeOutside'		=> 'Fóra',
	'StickyRailModeInside'		=> 'Dentro',

	'StickyRailWidth'			=> 'Largo dos paneis:',
	'StickyRailWidthInfo'		=> 'Largo de cada panel lateral en píxeles (para todo o sitio; non se pode sobrescribir por usuario).',

	'StickyToc'					=> 'Índice de contidos:',
	'StickyTocInfo'				=> 'Valor predeterminado para o índice de contidos fixo da dereita.',
	'StickyTocEnable'			=> 'Activar por defecto',
	'StickyTocComments'			=> 'Incluír os títulos dos comentarios',
	'StickyTocNeighbours'		=> 'Vecinas visibles:',
	'StickyTocNeighboursTip'	=> '(0 = amosar todas)',
	'StickyTocMin'				=> 'Mínimo de títulos antes de amosar:',

	'StickyTree'				=> 'Árbore de páxinas:',
	'StickyTreeInfo'			=> 'Valor predeterminado para a árbore de proximidade fixa da esquerda.',
	'StickyTreeEnable'			=> 'Activar por defecto',
	'StickyTreeParent'			=> 'Amosar a páxina pai',
	'StickyTreeSiblings'		=> 'Amosar as páxinas irmãs',
	'StickyTreeChildren'		=> 'Amosar as páxinas fillas',
	'StickyTreeAncestors'		=> 'Amosar o camiño de antepasados',
	'StickyTreeDepth'			=> 'Profundidade das fillas:',

	// System settings
	'SystemSettingsInfo'		=> 'Conxunto de parámetros responsables do axuste fino do sitio. Non os modifique a menos que esté seguro do seu efecto.',
	'SystemSettingsUpdated'		=> 'Actualizouse a configuración do sistema',

	'DebugModeSection'			=> 'Modo de depuración',
	'DebugMode'					=> 'Modo de depuración:',
	'DebugModeInfo'				=> 'Extrae e amosa datos de telemetría sobre o tempo de execución da aplicación. Atención: o modo de detalle completo esíxe máis memoria asignada, especialmente para as operacións que consomen moitos recursos, como a copia de seguridad e a restauración da base de datos.',
	'DebugModes'	=> [
		'0'		=> 'a depuración está desactivada',
		'1'		=> 'só o tempo total de execución',
		'2'		=> 'tempo completo',
		'3'		=> 'detalle completo (SGBD, caché, etc.)',
	],
	'DebugSqlThreshold'			=> 'Limiar de rendemento do SGBD:',
	'DebugSqlThresholdInfo'		=> 'No modo de depuración detallado, informa só das consultas que tardan máis que o número de segundos indicado.',
	'DebugAdminOnly'			=> 'Diagnóstico restrinxido:',
	'DebugAdminOnlyInfo'		=> 'Amosa os datos de depuración do programa (e do SGBD) só ao administrador.',

	'CachingSection'			=> 'Opcións de caché',
	'Cache'						=> 'Gardar en caché as páxinas renderizadas:',
	'CacheInfo'					=> 'Garda as páxinas renderizadas na caché local para acelerar o arranque seguinte. Só é válido para as visitas non rexistradas.',
	'CacheTtl'					=> 'Tempo de vida das páxinas en caché:',
	'CacheTtlInfo'				=> 'Mantén en caché as páxinas durante un máximo de segundos indicado.',
	'CacheSql'					=> 'Gardar en caché as consultas do SGBD:',
	'CacheSqlInfo'				=> 'Mantén unha caché local cos resultados de certas consultas SQL relacionadas cos recursos.',
	'CacheSqlTtl'				=> 'Tempo de vida das consultas SQL en caché:',
	'CacheSqlTtlInfo'			=> 'Mantén en caché os resultados das consultas SQL durante un máximo de segundos indicado. Non son deseables os valores superiores a 1200.',

	'LogSection'				=> 'Axustes do rexistro',
	'LogLevelUsage'				=> 'Uso do rexistro:',
	'LogLevelUsageInfo'			=> 'A prioridade mínima dos eventos rexistrados no rexistro.',
	'LogThresholds'	=> [
		'0'		=> 'non conservar un rexistro',
		'1'		=> 'só o nivel crítico',
		'2'		=> 'desde o nivel máis alto',
		'3'		=> 'desde alto',
		'4'		=> 'de media',
		'5'		=> 'desde baixo',
		'6'		=> 'o nivel mínimo',
		'7'		=> 'rexistrar todo',
	],
	'LogDefaultShow'			=> 'Modo de amosanza do rexistro:',
	'LogDefaultShowInfo'		=> 'Os eventos de prioridade mínima que se amosan no rexistro por defecto.',
	'LogModes'	=> [
		'1'		=> 'só o nivel crítico',
		'2'		=> 'desde o nivel máis alto',
		'3'		=> 'desde o nivel alto',
		'4'		=> 'a media',
		'5'		=> 'desde un baixo',
		'6'		=> 'desde o nivel mínimo',
		'7'		=> 'amosar todo',
	],
	'LogPurgeTime'				=> 'Tempo de conservación do rexistro:',
	'LogPurgeTimeInfo'			=> 'Elimina o rexistro de eventos tras o número de días indicado.',

	'PrivacySection'			=> 'Privacidade',
	'AnonymizeIp'				=> 'Anonimizar as direccións IP dos usuarios:',
	'AnonymizeIpInfo'			=> 'Anonimiza as direccións IP cando proceda (é dicir, nas páxinas, nas revisións ou nas referencias).',

	'ReverseProxySection'		=> 'Proxy inverso',
	'ReverseProxy'				=> 'Usar un proxy inverso:',
	'ReverseProxyInfo'			=> 'Activa este axuste para determinar a dirección IP correcta do cliente remoto examinando a información gardada nas cabeceiras X-Forwarded-For.  As cabeceiras X-Forwarded-For son un mecanismo estándar para identificar os sistemas clientes que se conectan a través dun servidor proxy inverso, como Squid ou Pound. Os servidores proxy inversos adoitan usarse para mellorar o rendemento de sitios moi visitados e tamén poden achegar outras vantaxes de caché, seguridade ou cifrado do sitio. Se esta instalación de WackoWiki funciona detrás dun proxy inverso, este axuste debe activarse para que a información da dirección IP correcta se capture nos sistemas de xestión de sesións, rexistro, estatísticas e control de acceso de WackoWiki; se ten dúbidas sobre este axuste, non dispón dun proxy inverso ou WackoWiki funciona nun contorno de alrightemento compartido, este axuste debe permanecer desactivado.',
	'ReverseProxyHeader'		=> 'Cabeceira do proxy inverso:',
	'ReverseProxyHeaderInfo'	=> "Estableza este valor se o seu servidor proxy envía a IP do cliente nunha cabeceira\n									 distinta de X-Forwarded-For. A cabeceira \"X-Forwarded-For\" é unha lista de direccións IP\n									 delimitadas por comas; so se usará a última (a máis da esquerda).",
	'ReverseProxyAddresses'		=> 'reverse_proxy acepta unha matriz de direccións IP:',
	'ReverseProxyAddressesInfo'	=> "Cada elemento desta matriz é a dirección IP de calquera dos seus proxys\n									 inversos. Se usa esta matriz, WackoWiki confiará na información gardada\n									 nas cabeceiras X-Forwarded-For só se a dirección IP remota é unha destas,\n									 é dicir, se a solicitude chega ao servidor web dende un dos seus\n									 proxys inversos. De outro xeito, o cliente podería conectarse directamente\n									 ao seu servidor web suplantando as cabeceiras X-Forwarded-For.",

	'SessionSection'				=> 'Xestión das sesións',
	'SessionStorage'				=> 'Almacenamento das sesións:',
	'SessionStorageInfo'			=> 'Esta opción define onde se gardan os datos da sesión. Por defecto, seleccionase o almacenamento das sesións en ficheiros ou na base de datos.',
	'SessionModes'	=> [
		'1'		=> 'Ficheiro',
		'2'		=> 'Base de datos',
	],
	'SessionNotice'					=> 'Aviso de fin de sesión:',
	'SessionNoticeInfo'				=> 'Indica a causa do peche da sesión.',
	'LoginNotice'					=> 'Aviso de inicio de sesión:',
	'LoginNoticeInfo'				=> 'Amosa o aviso de inicio de sesión.',

	'RewriteMode'					=> 'Usar <code>mod_rewrite</code>:',
	'RewriteModeInfo'				=> "Se o seu servidor web admite esta funcionalidade, actívea para \"embellecer\" as URL das páxinas.<br>\n										<span class=\"cite\">O valor pode ser  sobrescrito en tempo de execución pola clase Settings, con independencia de que estea desactivado, se HTTP_MOD_REWRITE está activo.",

	// Permissions settings
	'PermissionsSettingsInfo'		=> 'Parámetros responsables do control de acceso e dos permisos.',
	'PermissionsSettingsUpdated'	=> 'Actualizouse a configuración dos permisos',

	'PermissionsSection'		=> 'Dereitos e privilexios',
	'ReadRights'				=> 'Dereitos de lectura por defecto:',
	'ReadRightsInfo'			=> 'Valor predeterminado asignado ás páxinas raíz creadas, así como ás páxinas para as que non se poden definir as ACL da páxina pai.',
	'WriteRights'				=> 'Dereitos de escritura por defecto:',
	'WriteRightsInfo'			=> 'Valor predeterminado asignado ás páxinas raíz creadas, así como ás páxinas para as que non se poden definir as ACL da páxina pai.',
	'CommentRights'				=> 'Dereitos de comentario por defecto:',
	'CommentRightsInfo'			=> 'Valor predeterminado asignado ás páxinas raíz creadas, así como ás páxinas para as que non se poden definir as ACL da páxina pai.',
	'CreateRights'				=> 'Dereitos de creación de subpáxinas por defecto:',
	'CreateRightsInfo'			=> 'Valor predeterminado asignado ás subpáxinas creadas.',
	'UploadRights'				=> 'Dereitos de envío por defecto:',
	'UploadRightsInfo'			=> 'Dereitos de envío predeterminados.',
	'RenameRights'				=> 'Dereito global de renomear:',
	'RenameRightsInfo'			=> 'A lista de permisos para renomear (mover) páxinas libremente.',

	'LockAcl'					=> 'Bloquear todas as ACL só para lectura:',
	'LockAclInfo'				=> '<span class="cite">Sobrescribe a configuración das ACL de todas as páxinas para que só permitan lectura.</span><br>Isto pode ser útil se un proxecto está rematado, se desexa pechar a edición durante un certo tempo por motivos de seguridade, ou como resposta de urxencia a unha explotación ou vulnerabilidade.',
	'HideLocked'				=> 'Amoscandar as páxinas inaccesibles:',
	'HideLockedInfo'			=> 'Se o usuario non ten permiso para ler a páxina, amosconda nas diferentes listas de páxinas (aínda así, a ligazón colocada no texto será visible).',
	'RemoveOnlyAdmins'			=> 'Só os administradores poden eliminar páxinas:',
	'RemoveOnlyAdminsInfo'		=> 'Denega a todas as persoas, agás os administradores, a capacidade de eliminar páxinas. O primeiro límite aplícase aos propietarios das páxinas normais.',
	'OwnersRemoveComments'		=> 'Os propietarios das páxinas poden eliminar comentarios:',
	'OwnersRemoveCommentsInfo'	=> 'Permite que os propietarios moderen os comentarios das súas páxinas.',
	'OwnersEditCategories'		=> 'Os propietarios poden editar as categorías das páxinas:',
	'OwnersEditCategoriesInfo'	=> 'Permite que os propietarios modifiquen a lista de categorías das páxinas do seu sitio (engadir palabras, borrar palabras) asignadas a unha páxina.',
	'TermHumanModeration'		=> 'Caducidade da moderación humana:',
	'TermHumanModerationInfo'	=> 'Os moderadores só poden editar comentarios creados hai non máis deste número de días (esta limitación non se aplica ao último comentario do tema).',

	'UserCanDeleteAccount'		=> 'Permitir que os usuarios eliminen as súas contas',

	// Security settings
	'SecuritySettingsInfo'		=> 'Parámetros responsables da seguridade global da plataforma, das restriccións de seguridade e dos subsistemas adicionais de seguridade.',
	'SecuritySettingsUpdated'	=> 'Actualizouse a configuración de seguridade',

	'AllowRegistration'			=> 'Rexistro en liña:',
	'AllowRegistrationInfo'		=> 'Abre o rexistro de usuarios. Desactivar esta opción impedirá o rexistro libre, con todo, o administrador do sitio ainda poderá rexistrar usuarios.',
	'ApproveNewUser'			=> 'Aprobar os usuarios novos:',
	'ApproveNewUserInfo'		=> 'Permite que os administradores aproben os usuarios unha vez rexistrados. Só se permitirá o inicio de sesión no sitio aos usuarios aprobados.',
	'PersistentCookies'			=> 'Cookies persistentes:',
	'PersistentCookiesInfo'		=> 'Permite as cookies persistentes.',
	'DisableWikiName'			=> 'Desactivar o WikiName:',
	'DisableWikiNameInfo'		=> 'Desactiva o uso obrigatorio dun WikiName para os usuarios. Permite o rexistro de usuarios con alcunchos tradicionais en vez de nomes en formato CamelCase obrigatorio (é dicir, NomeApelido).',
	'UsernameLength'			=> 'Lonxitude do nome de usuario:',
	'UsernameLengthInfo'		=> 'Número mínimo e máximo de caracteres nos nomes de usuario.',

	'EmailSection'				=> 'Correo electrónico',
	'AllowEmailReuse'			=> 'Permitir a reutilización de enderezos de correo electrónico:',
	'AllowEmailReuseInfo'		=> 'Permite que usuarios distintos se rexistren co mesmo enderezo de correo electrónico.',
	'EmailConfirmation'			=> 'Exigir a confirmación do correo electrónico:',
	'EmailConfirmationInfo'		=> 'Require que o usuario verifique o seu enderezo de correo electrónico antes de iniciar sesión.',
	'AllowedEmailDomains'		=> 'Dominios de correo electrónico permitidos:',
	'AllowedEmailDomainsInfo'	=> 'Dominios de correo electrónico separados por comas, por exemplo <code>example.com, local.lan</code>, etc. Se non se especifica, permítense todos os dominios de correo electrónico.',
	'ForbiddenEmailDomains'		=> 'Dominios de correo electrónico prohibidos:',
	'ForbiddenEmailDomainsInfo'	=> 'Dominios de correo electrónico prohibidos separados por comas, por exemplo <code>example.com, local.lan</code>, etc. Só é efectivo se a lista de dominios de correo electrónico permitidos está baleira.',

	'CaptchaSection'			=> 'CAPTCHA',
	'EnableCaptcha'				=> 'Activar o captcha:',
	'EnableCaptchaInfo'			=> 'Se está activado, o captcha amosarase nos casos seguintes ou cando se alcance un limiar de seguridade.',
	'CaptchaComment'			=> 'Comentario novo:',
	'CaptchaCommentInfo'		=> 'Como protección contra o spam, os usuarios non rexistrados deben completar o captcha antes de que se publique o comentario.',
	'CaptchaPage'				=> 'Páxina nova:',
	'CaptchaPageInfo'			=> 'Como protección contra o spam, os usuarios non rexistrados deben completar o captcha antes de crear unha páxina nova.',
	'CaptchaEdit'				=> 'Editar a páxina:',
	'CaptchaEditInfo'			=> 'Como protección contra o spam, os usuarios non rexistrados deben completar o captcha antes de editar páxinas.',
	'CaptchaRegistration'		=> 'Rexistro:',
	'CaptchaRegistrationInfo'	=> 'Como protección contra o spam, os usuarios non rexistrados deben completar o captcha antes de rexistrarse.',

	'TlsSection'				=> 'Axustes de TLS',
	'TlsConnection'				=> 'Conexión TLS:',
	'TlsConnectionInfo'			=> 'Use unha conexión protexida con TLS. <span class="cite">Active no servidor o certificado TLS requirido que xa está instalado, xa que doutro xeito perderá o acceso ao panel de administración!</span><br>Tamén determina se se establece o sinalizador Secure das cookies: o sinalizador <code>secure</code> indica se as cookies só se deben enviar a través de conexións seguras.',
	'TlsImplicit'				=> 'TLS obrigatorio:',
	'TlsImplicitInfo'			=> 'Reconecta forzosamente o cliente de HTTP a HTTPS. Coa opción desactivada, o cliente pode navegar polo sitio a través dun canal HTTP aberto.',

	'HttpSecurityHeaders'		=> 'Cabeceiras de seguridade HTTP',
	'EnableSecurityHeaders'		=> 'Activar as cabeceiras de seguridade:',
	'EnableSecurityHeadersinfo'	=> 'Estableza as cabeceiras de seguridade (quebra de marcos, protección contra clickjacking/XSS/CSRF). <br>O CSP pode crear problemas en certas situacións (por exemplo, durante o desenvolvemento) ou cando se usan complementos que dependen de recursos alojados fóra, como imaxes ou scripts. <br>Desactivar a política de seguridade de contidos é un risco de seguridade!',
	'Csp'						=> 'Política de seguridade de contidos (CSP):',
	'CspInfo'					=> 'Configurar o CSP consiste en decidir que políticas desexa aplicar e, a continuación, configuralas e usar Content-Security-Policy para establecer a súa política.',
	'PolicyModes'	=> [
		'0'		=> 'desactivada',
		'1'		=> 'estricta',
		'2'		=> 'personalizada',
	],
	'PermissionsPolicy'			=> 'Política de permisos:',
	'PermissionsPolicyInfo'		=> 'A cabeceira HTTP Permissions-Policy ofrece un mecanismo para activar ou desactivar de forma explícita diversas funcionalidades potentes do navegador.',
	'ReferrerPolicy'			=> 'Política de referencias:',
	'ReferrerPolicyInfo'		=> 'A cabeceira HTTP Referrer-Policy regula que información de referencia, enviada na cabeceira Referer, se debe incluír nas respostas.',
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

	'UserPasswordSection'		=> 'Persistencia dos contrasinais dos usuarios',
	'PwdMinChars'				=> 'Lonxitude mínima do contrasinal:',
	'PwdMinCharsInfo'			=> 'Os contrasinais máis longos son necesariamente máis seguros que os máis curtos (por exemplo, de 12 a 16 caracteres).<br>Fomentarase o uso de frases de contrasinal en vez de contrasinais.',
	'AdminPwdMinChars'			=> 'Lonxitude mínima do contrasinal de administración:',
	'AdminPwdMinCharsInfo'		=> 'Os contrasinais máis longos son necesariamente máis seguros que os máis curtos (por exemplo, de 15 a 20 caracteres).<br>Fomentarase o uso de frases de contrasinal en vez de contrasinais.',
	'PwdCharComplexity'			=> 'A complexidade requirida do contrasinal:',
	'PwdCharClasses'	=> [
		'0'		=> 'non se comproba',
		'1'		=> 'calquera letra + números',
		'2'		=> 'maiúsculas e minúsculas + números',
		'3'		=> 'maiúsculas e minúsculas + números + caracteres',
	],
	'PwdUnlikeLogin'			=> 'Complicación adicional:',
	'PwdUnlikes'	=> [
		'0'		=> 'non se comproba',
		'1'		=> 'o contrasinal non é idéntico ao acceso',
		'2'		=> 'o contrasinal non contén o nome de usuario',
	],

	'LoginSection'				=> 'Inicio de sesión',
	'MaxLoginAttempts'			=> 'Número máximo de intentos de inicio de sesión por nome de usuario:',
	'MaxLoginAttemptsInfo'		=> 'O número de intentos de inicio de sesión permitidos para unha única conta antes de que se active a tarefa antispam. Introduza 0 para impedir que a tarefa antispam se active para contas de usuario distintas.',
	'IpLoginLimitMax'			=> 'Número máximo de intentos de inicio de sesión por dirección IP:',
	'IpLoginLimitMaxInfo'		=> 'O limiar de intentos de inicio de sesión permitidos dende unha única dirección IP antes de que se active unha tarefa antispam. Introduza 0 para impedir que a tarefa antispam se active polas direccións IP.',

	'FormsSection'				=> 'Formularios',
	'FormTokenTime'				=> 'Tempo máximo para enviar formularios:',
	'FormTokenTimeInfo'			=> 'O tempo que un usuario ten para enviar un formulario (en segundos).<br> Teña en conta que un formulario pode ficar inválido se caduca a sesión, con independencia deste axuste.',

	'SessionLength'				=> 'Caducidade da cookie de sesión:',
	'SessionLengthInfo'			=> 'A duración predeterminada da cookie de sesión do usuario (en días).',
	'CommentDelay'				=> 'Antiflooding de comentarios:',
	'CommentDelayInfo'			=> 'O retardo mínimo entre a publicación de novos comentarios dos usuarios (en segundos).',
	'IntercomDelay'				=> 'Antiflooding de comunicacións personais:',
	'IntercomDelayInfo'			=> 'O retardo mínimo entre o envío de mensaxes privadas (en segundos).',
	'RegistrationDelay'			=> 'Limite de tempo para o rexistro:',
	'RegistrationDelayInfo'		=> 'O limite mínimo de tempo para completar o formulario de rexistro que permite distinguir os bots das persoas (en segundos).',

	// Formatter settings
	'FormatterSettingsInfo'		=> 'Grupo de parámetros responsable do axuste fino do sitio. Non os modifique a menos que esté seguro do seu efecto.',
	'FormatterSettingsUpdated'	=> 'Axustes de formato actualizados',

	'TextHandlerSection'		=> 'Manexador de texto:',
	'Typografica'				=> 'Corrector tipográfico:',
	'TypograficaInfo'			=> 'Desactivar esta opción acelera os procesos de engadir comentarios e gardar páxinas.',
	'Paragrafica'				=> 'Marcas de Paragrafica:',
	'ParagraficaInfo'			=> 'Semellante á opción anterior, pero provoca a desactivación do índice automático de contidos (<code>{{toc}}</code>), que non funciona.',
	'AllowRawhtml'				=> 'Compatibilidade global con HTML:',
	'AllowRawhtmlInfo'			=> 'Esta opción pode ser perigosa nun sitio aberto.',
	'SafeHtml'					=> 'Filtrado de HTML:',
	'SafeHtmlInfo'				=> 'Impede o gardado de obxectos HTML perigosos. Desactivar o filtro nun sitio aberto con compatibilidade con HTML é <span class="underline">extremadamente</span> desaconsejable!',

	'WackoFormatterSection'		=> 'Formatador de texto wiki (Wacko Formatter)',
	'X11colors'					=> 'Uso de cores X11:',
	'X11colorsInfo'				=> 'Amplía as cores dispoñibles para <code>??(color) background??</code> e <code>!!(color) text!!</code> Desactivar esta opción acelera os procesos de engadir comentarios e gardar páxinas.',
	'WikiLinks'					=> 'Desactivar as ligazóns wiki:',
	'WikiLinksInfo'				=> 'Desactiva as ligazóns para <code>CamelCaseWords</code>: as súas palabras en CamelCase xa non se ligarán directamente a unha páxina nova. Isto é útil cando traballa en distintos espazos de nomes ou clústers. Por defecto está desactivado.',
	'BracketsLinks'				=> 'Desactivar as ligazóns entre corchetes:',
	'BracketsLinksInfo'			=> 'Desactiva a sintaxe <code>[[link]]</code> e <code>((link))</code>.',
	'Formatters'				=> 'Desactivar os formateadores:',
	'FormattersInfo'			=> 'Desactiva a sintaxe <code>%%code%%</code>, que se usa para o realce de código.',
	'LegacyInlineCode'			=> 'Analizar o código en liña',
	'LegacyInlineCodeInfo'		=> 'Analiza o marcado wiki dentro de <code>##code##</code> (<span class="cite">obsoleto, eliminarase</span>)',

	'DateFormatsSection'		=> 'Formatos de data',
	'DateFormat'				=> 'O formato da data:',
	'DateFormatInfo'			=> '(día, mes, ano)',
	'TimeFormat'				=> 'O formato da hora:',
	'TimeFormatInfo'			=> '(hora, minuto)',
	'TimeFormatSeconds'			=> 'O formato da hora exacta:',
	'TimeFormatSecondsInfo'		=> '(horas, minutos, segundos)',
	'NameDateMacro'				=> 'O formato da macro <code>::@::</code>:',
	'NameDateMacroInfo'			=> '(nome, hora), por exemplo <code>UserName (17.11.2016 16:48)</code>',
	'Timezone'					=> 'Fuso horario:',
	'TimezoneInfo'				=> 'Fuso horario que se usará para amosar as horas aos usuarios que non teñen sesión iniciada (convidados). Os usuarios con sesión iniciada poden cambiar o seu fuso horario nos seus axustes de usuario.',
	'AmericanDate'				=> 'Data americana:',
	'AmericanDateInfo'			=> 'Usa o formato de data americano por defecto para o inglés.',

	'Canonical'					=> 'Usar URL completamente canónicas:',
	'CanonicalInfo'				=> 'Todas as ligazóns créanse como URL absolutas no formato %1. Prefírase as URL relativas á raíz do servidor no formato %2.',
	'LinkTarget'				=> 'Onde se abren as ligazóns externas:',
	'LinkTargetInfo'			=> 'Abre cada ligazón externa nunha nova fiestra do navegador. Engade <code>target="_blank"</code> á sintaxe das ligazóns.',
	'Noreferrer'				=> 'noreferrer:',
	'NoreferrerInfo'			=> 'Require que o navegador non envíe unha cabeceira HTTP de referencia se o usuario segue a hiperligazón. Engade <code>rel="noreferrer"</code> á sintaxe das ligazóns.',
	'Nofollow'					=> 'nofollow:',
	'NofollowInfo'				=> 'Indica aos motores de busca que as hiperligazóns non deben afectar á posición da páxina de destino no índice do motor de busca. Engade <code>rel="nofollow"</code> á sintaxe das ligazóns.',
	'UrlsUnderscores'			=> 'Formar os enderezos (URL) con guións baixos:',
	'UrlsUnderscoresInfo'		=> 'Por exemplo, %1 convértese en %2 con esta opción.',
	'ShowSpaces'				=> 'Amosar os espazos nos nomes wiki:',
	'ShowSpacesInfo'			=> 'Amosa os espazos nos nomes wiki, por exemplo <code>MyName</code> amosase como <code>My Name</code> con esta opción.',
	'NumerateLinks'				=> 'Numerar as ligazóns na vista de impresión:',
	'NumerateLinksInfo'			=> 'Numerar e listar todas as ligazóns ao final da vista de impresión con esta opción.',
	'YouareHereText'			=> 'Desactivar e amosar as ligazóns á propia páxina:',
	'YouareHereTextInfo'		=> 'Amosa as ligazóns á mesma páxina, usando <code>&lt;b&gt;####&lt;/b&gt;</code>. Todas as ligazóns á propia páxina perden o formato de ligazón, pero amósanse como texto en negriña.',

	// Pages settings
	'PagesSettingsInfo'			=> 'Aquí pode establecer ou cambiar as páxinas base do sistema que se usan no wiki. Ensure de non esquecer crear ou cambiar as páxinas correspondentes no wiki segundo os axustes que estableza aquí.',
	'PagesSettingsUpdated'		=> 'Axustes das páxinas base actualizados',

	'ListCount'					=> 'Número de elementos por lista:',
	'ListCountInfo'				=> 'Número de elementos amosados en cada lista para os convidados, ou como valor por defecto para os usuarios novos.',

	'ForumSection'				=> 'Opcións do foro',
	'ForumCluster'				=> 'Clúster do foro:',
	'ForumClusterInfo'			=> 'Clúster raíz da sección do foro (acción %1).',
	'ForumTopics'				=> 'Número de temas por páxina:',
	'ForumTopicsInfo'			=> 'Número de temas amosados en cada páxina da lista nas seccións de foro (acción %1).',
	'CommentsCount'				=> 'Número de comentarios por páxina:',
	'CommentsCountInfo'			=> 'Número de comentarios amosados na lista de comentarios de cada páxina. Isto aplícase a todos os comentarios do sitio, non só aos publicados no foro.',

	'NewsSection'				=> 'Sección de novas',
	'NewsCluster'				=> 'Clúster das novas:',
	'NewsClusterInfo'			=> 'Clúster raíz da sección de novas (acción %1).',
	'NewsStructure'				=> 'Estrutura do clúster de novas:',
	'NewsStructureInfo'			=> 'Almacena os artigos opcionalmente en subclústers por ano/mes ou semana (por exemplo <code>[cluster]/[year]/[month]</code>).',

	'LicenseSection'			=> 'Licenza',
	'DefaultLicense'			=> 'Licenza por defecto:',
	'DefaultLicenseInfo'		=> 'Baixo que licenza se pode liberar o seu contido.',
	'EnableLicense'				=> 'Activar a licenza:',
	'EnableLicenseInfo'			=> 'Activar para amosar a información da licenza.',
	'LicensePerPage'			=> 'Licenza por páxina:',
	'LicensePerPageInfo'		=> 'Permitir unha licenza por páxina, que o propietario da páxina pode escolher nas propiedades da páxina.',

	'ServicePagesSection'		=> 'Páxinas de servizo',
	'RootPage'					=> 'Páxina de inicio:',
	'RootPageInfo'				=> 'Etiqueta da súa páxina principal, ábrese automaticamente cando un usuario visita o seu sitio.',

	'PrivacyPage'				=> 'Política de privacidade:',
	'PrivacyPageInfo'			=> 'A páxina coa política de privacidade do sitio.',

	'TermsPage'					=> 'Políticas e normas:',
	'TermsPageInfo'				=> 'A páxina coas regras do sitio.',

	'SearchPage'				=> 'Busca:',
	'SearchPageInfo'			=> 'Páxina co formulario de busca (acción %1).',
	'RegistrationPage'			=> 'Rexistro:',
	'RegistrationPageInfo'		=> 'Páxina para o rexistro de usuarios novos (acción %1).',
	'LoginPage'					=> 'Inicio de sesión do usuario:',
	'LoginPageInfo'				=> 'Páxina de inicio de sesión no sitio (acción %1).',
	'SettingsPage'				=> 'Axustes do usuario:',
	'SettingsPageInfo'			=> 'Páxina para personalizar o perfil do usuario (acción %1).',
	'PasswordPage'				=> 'Cambiar o contrasinal:',
	'PasswordPageInfo'			=> 'Páxina cun formulario para cambiar ou consultar o contrasinal do usuario (acción %1).',
	'UsersPage'					=> 'Lista de usuarios:',
	'UsersPageInfo'				=> 'Páxina cunha lista de usuarios rexistrados (acción %1).',
	'CategoryPage'				=> 'Categoría:',
	'CategoryPageInfo'			=> 'Páxina cunha lista de páxinas categorizadas (acción %1).',
	'GroupsPage'				=> 'Grupos:',
	'GroupsPageInfo'			=> 'Páxina cunha lista de grupos de traballo (acción %1).',
	'WhatsNewPage'				=> 'Novidades:',
	'WhatsNewPageInfo'			=> 'Páxina cunha lista de todas as páxinas novas, eliminadas ou modificadas, os anexos novos e os comentarios. (acción %1).',
	'ChangesPage'				=> 'Cambios recentes:',
	'ChangesPageInfo'			=> 'Páxina cunha lista das páxinas modificadas máis recentemente (acción %1).',
	'CommentsPage'				=> 'Comentarios recentes:',
	'CommentsPageInfo'			=> 'Páxina cunha lista dos comentarios recentes da páxina (acción %1).',
	'RemovalsPage'				=> 'Páxinas eliminadas:',
	'RemovalsPageInfo'			=> 'Páxina cunha lista das páxinas eliminadas recentemente (acción %1).',
	'WantedPage'				=> 'Páxinas desexadas:',
	'WantedPageInfo'			=> 'Páxina cunha lista das páxinas que faltan e son referenciadas (acción %1).',
	'OrphanedPage'				=> 'Páxinas orfas:',
	'OrphanedPageInfo'			=> 'Páxina cunha lista das páxinas existentes que non están relacionadas mediante ligazóns con ningunha outra páxina (acción %1).',
	'SandboxPage'				=> 'Zona de probas:',
	'SandboxPageInfo'			=> 'Páxina onde os usuarios poden practicar as súas habilidades coa marcado wiki.',
	'HelpPage'					=> 'Axuda:',
	'HelpPageInfo'				=> 'A sección de documentación para traballar coas ferramentas do sitio.',
	'IndexPage'					=> 'Índice:',
	'IndexPageInfo'				=> 'Páxina cunha lista de todas as páxinas (acción %1).',
	'RandomPage'				=> 'Aleatoria:',
	'RandomPageInfo'			=> 'Carga unha páxina aleatoria (acción %1).',


	// Notification settings
	'NotificationSettingsInfo'	=> 'Parámetros para as notificacións da plataforma.',
	'NotificationSettingsUpdated'	=> 'Axustes das notificacións actualizados',

	'EmailNotification'			=> 'Notificación por correo electrónico:',
	'EmailNotificationInfo'		=> 'Permitir as notificacións por correo electrónico. Ponxa Activado para activalas e Desactivado para desactivalas. Teña en conta que desactivar as notificacións non ten efecto sobre os correos que se xeran como parte do proceso de rexistro do usuario.',
	'Autosubscribe'				=> 'Subscrición automática:',
	'AutosubscribeInfo'			=> 'Notificar automaticamente o propietario da páxina cando esta cambia.',

	'NotificationSection'		=> 'Axustes predeterminados das notificacións do usuario',
	'NotifyPageEdit'			=> 'Notificar a edición da páxina:',
	'NotifyPageEditInfo'		=> 'Pendente - Enviar unha notificación por correo electrónico só para o primeiro cambio ata que o usuario visite de novo a páxina.',
	'NotifyMinorEdit'			=> 'Notificar as edicións menores:',
	'NotifyMinorEditInfo'		=> 'Envía as notificacións tamén para as edicións menores.',
	'NotifyNewComment'			=> 'Notificar os comentarios novos:',
	'NotifyNewCommentInfo'		=> 'Pendente - Enviar unha notificación por correo electrónico só para o primeiro comentario ata que o usuario visite de novo a páxina.',

	'NotifyUserAccount'			=> 'Notificar as contas de usuario novas:',
	'NotifyUserAccountInfo'		=> 'O administrador será notificado cando se cree un usuario novo co formulario de rexistro.',
	'NotifyUpload'				=> 'Notificar a subida de ficheiros:',
	'NotifyUploadInfo'			=> 'Os moderadores serán notificados cando se suba un ficheiro.',

	'PersonalMessagesSection'	=> 'Mensaxes persoais',
	'AllowIntercomDefault'		=> 'Permitir intercom:',
	'AllowIntercomDefaultInfo'	=> 'Activar esta opción permite que outros usuarios envíen mensaxes persoais ao enderezo de correo do destinatario sen revelar o enderezo.',
	'AllowMassemailDefault'		=> 'Permitir o correo masivo:',
	'AllowMassemailDefaultInfo'	=> 'Enviar as mensaxes só a eses usuarios que permitiron que os administradores lles envíen información por correo electrónico.',

	// Resync settings
	'Synchronize'				=> 'Sincronizar',
	'UserStatsSynched'			=> 'Estatísticas de usuario sincronizadas.',
	'PageStatsSynched'			=> 'Estatísticas de páxina sincronizadas.',
	'FeedsUpdated'				=> 'Fontes RSS actualizadas.',
	'SiteMapCreated'			=> 'A nova versión do mapa do sitio creouse correctamente.',
	'ParseNextBatch'			=> 'Analizar o seguinte lote de páxinas:',
	'WikiLinksRestored'			=> 'Ligazóns wiki restauradas.',

	'LogUserStatsSynched'		=> 'Estatísticas de usuario sincronizadas',
	'LogPageStatsSynched'		=> 'Estatísticas de páxina sincronizadas',
	'LogFeedsUpdated'			=> 'Fontes RSS sincronizadas',
	'LogPageBodySynched'		=> 'Corpo e ligazóns da páxina analizados de novo',

	'UserStats'					=> 'Estatísticas de usuario',
	'UserStatsInfo'				=> 'As estatísticas de usuario (número de comentarios, páxinas propias, revisións e ficheiros) poden diferir en algunhas situacións dos datos reais. <br>Esta operación permite actualizar as estatísticas para que coincidan cos datos reais contidos na base de datos.',
	'PageStats'					=> 'Estatísticas de páxina',
	'PageStatsInfo'				=> 'As estatísticas de páxina (número de comentarios, ficheiros e revisións) poden diferir en algunhas situacións dos datos reais. <br>Esta operación permite actualizar as estatísticas para que coincidan cos datos reais contidos na base de datos.',

	'AttachmentsInfo'			=> 'Actualizar a suma de verificación de todos os anexos na base de datos.',
	'AttachmentsSynched'		=> 'Recalculouse a suma de verificación de todos os anexos',
	'LogAttachmentsSynched'		=> 'Recalculouse a suma de verificación de todos os anexos',

	'Feeds'						=> 'Fontes',
	'FeedsInfo'					=> 'Cando se editan páxinas directamente na base de datos, o contido das fontes RSS pode non reflectir os cambios realizados. <br>Esta función sincroniza os canais RSS co estado actual da base de datos.',
	'XmlSiteMap'				=> 'Mapa do sitio XML',
	'XmlSiteMapInfo'			=> 'Esta función sincroniza o mapa do sitio XML co estado actual da base de datos.',
	'XmlSiteMapPeriod'			=> 'Período de %1 días. Última escrita: %2.',
	'XmlSiteMapView'			=> 'Amosar o mapa do sitio nunha nova fiestra.',

	'ReparseBody'				=> 'Analizar de novo todas as páxinas',
	'ReparseBodyInfo'			=> 'baleira o campo <code>body_r</code> na táboa de páxinas, de modo que cada páxina se renderice de novo na próxima visita. Isto pode ser útil se modificou o formateador ou cambiou o dominio do seu wiki.',
	'PreparsedBodyPurged'		=> 'Baleirado o campo <code>body_r</code> na táboa de páxinas.',

	'WikiLinksResync'			=> 'Ligazóns wiki',
	'WikiLinksResyncInfo'		=> 'Fai un novo renderizado de todas as ligazóns internas do sitio e restaura o contido das táboas <code>page_link</code> e <code>file_link</code> en caso de danos ou desprazamentos (isto pode levar bastante tempo).',
	'RecompilePage'				=> 'Recompilar todas as páxinas (moi custozo)',
	'ResyncOptions'				=> 'Opcións adicionais',
	'RecompilePageLimit'		=> 'Número de páxinas a analizar dunha vez.',

	// Email settings
	'EmaiSettingsInfo'			=> 'Esta información úsase cando o motor envía correos electrónicos aos seus usuarios. Ensure de que o enderezo de correo que indica é válido, xa que calquera correo que rebote ou que non se poida entregar será enviado probablemente a ese enderezo. Se o seu provedor de aloxamento non ofrece un servizo de correo nativo (baseado en PHP), pode enviar as mensaxes directamente mediante SMTP. Isto require o enderezo dun servidor adecuado (consulte o seu provedor de aloxamento se é necesario). Se o servidor require autenticación (e só se a require), introduza o nome de usuario, o contrasinal e o método de autenticación necesarios.',

	'EmailSettingsUpdated'		=> 'Axustes de correo electrónico actualizados',

	'EmailFunctionName'			=> 'Nome da función de correo:',
	'EmailFunctionNameInfo'		=> 'A función de correo que se usa para enviar mensaxes mediante PHP.',
	'UseSmtpInfo'				=> 'Seleccione <code>SMTP</code> se quere, ou ten que, enviar o correo mediante un servidor nomeado en vez da función de correo local.',

	'EnableEmail'				=> 'Activar o correo electrónico:',
	'EnableEmailInfo'			=> 'Activar o envío de correo electrónico.',

	'EmailIdentitySettings'		=> 'Identidades de correo do sitio web',
	'FromEmailName'				=> 'Nome do remitente:',
	'FromEmailNameInfo'			=> 'O nome do remitente que se usa na cabeceira <code>From:</code> de todas as notificacións por correo electrónico enviadas desde o sitio.',
	'EmailSubjectPrefix'		=> 'Prefixo do asunto:',
	'EmailSubjectPrefixInfo'	=> 'Prefixo alternativo do asunto do correo, por exemplo <code>[Prefixo] Tema</code>. Se non se define, o prefixo por defecto é Nome do sitio: %1.',

	'NoReplyEmail'				=> 'Enderezo de non resposta:',
	'NoReplyEmailInfo'			=> 'Este enderezo, por exemplo <code>noreply@example.com</code>, aparecerá no campo de enderezo de correo <code>From:</code> de todas as notificacións por correo electrónico enviadas desde o sitio.',
	'AdminEmail'				=> 'Correo electrónico do propietario do sitio:',
	'AdminEmailInfo'			=> 'Este enderezo úsase para fins administrativos, como a notificación de usuarios novos.',
	'AbuseEmail'				=> 'Servizo de correo para abuso:',
	'AbuseEmailInfo'			=> 'Enderezo para solicitudes urxentes: rexistro cun correo estranxeiro, etc. Pode ser o mesmo que o correo do propietario do sitio.',

	'SendTestEmail'				=> 'Enviar un correo de proba',
	'SendTestEmailInfo'			=> 'Isto enviará un correo de proba ao enderezo definido na súa conta.',
	'TestEmailSubject'			=> 'O seu wiki está configurado correctamente para enviar correos electrónicos',
	'TestEmailBody'				=> 'Se recibiu este correo, o seu wiki está configurado correctamente para enviar correos electrónicos.',
	'TestEmailMessage'			=> 'Enviósese o correo de proba.<br>Se non o recibe, revise os axustes de configuración do correo electrónico.',

	'SmtpSettings'				=> 'Axustes SMTP',
	'SmtpAutoTls'				=> 'TLS oportunista:',
	'SmtpAutoTlsInfo'			=> 'Activa o cifrado automaticamente se detecta que o servidor ofrece cifrado TLS (despois de se conectar ao servidor), aínda que non texa definido o modo de conexión para <code>SMTPSecure</code>.',
	'SmtpConnectionMode'		=> 'Modo de conexión para SMTP:',
	'SmtpConnectionModeInfo'	=> 'Só se usa se é necesario un nome de usuario/contrasinal. Consulte o seu provedor se non está seguro de que método usar.',
	'SmtpPassword'				=> 'Contrasinal do SMTP:',
	'SmtpPasswordInfo'			=> 'Introduza un contrasinal só se o seu servidor SMTP o require.<br><em><strong>Aviso:</strong> Este contrasinal gardarase en texto plano na base de datos e será visible para calquera quen poida acceder a ela ou ver esta páxina de configuración.</em>',
	'SmtpPort'					=> 'Porto do servidor SMTP:',
	'SmtpPortInfo'				=> 'Cámbielo só se sabe que o seu servidor SMTP está nun porto diferente. <br>(por defecto: <code>tls</code> no porto 587 (ou posiblemente 25) e <code>ssl</code> no porto 465).',
	'SmtpServer'				=> 'Enderezo do servidor SMTP:',
	'SmtpServerInfo'			=> 'Teña en conta que debe indicar o protocolo que usa o seu servidor. Se usa SSL, este debe ser <code>ssl://mail.example.com</code>.',
	'SmtpUsername'				=> 'Nome de usuario do SMTP:',
	'SmtpUsernameInfo'			=> 'Introduza un nome de usuario só se o seu servidor SMTP o require.',

	// Upload settings
	'UploadSettingsInfo'		=> 'Aquí pode configurar os axustes principais dos anexos e as categorías especiais asociadas.',
	'UploadSettingsUpdated'		=> 'Axustes de subida actualizados',

	'FileUploadsSection'		=> 'Subida de ficheiros',
	'RegisteredUsers'			=> 'usuarios rexistrados',
	'RightToUpload'				=> 'Permisos para subir ficheiros:',
	'RightToUploadInfo'			=> '<code>admins</code> significa que só os usuarios que pertencen ao grupo de administradores poden subir ficheiros. <code>1</code> significa que a subida está aberta aos usuarios rexistrados. <code>0</code> significa que a subida está desactivada.',
	'UploadMaxFilesize'			=> 'Tamaño máximo do ficheiro:',
	'UploadMaxFilesizeInfo'		=> 'Tamaño máximo de cada ficheiro. Se este valor é 0, o tamaño máximo que se pode subir só queda limitado pola súa configuración de PHP.',
	'UploadQuota'				=> 'Cota total de anexos:',
	'UploadQuotaInfo'			=> 'Espazo máximo de disco dispoñible para os anexos de todo o wiki, onde <code>0</code> significa sen límite. %1 en uso.',
	'UploadQuotaUser'			=> 'Cota de almacenamento por usuario:',
	'UploadQuotaUserInfo'		=> 'Restrición da cota de almacenamento que pode subir un usuario, onde <code>0</code> significa sen límite.',

	'FileTypes'					=> 'Tipos de ficheiro',
	'UploadOnlyImages'			=> 'Permitir só a subida de imaxes:',
	'UploadOnlyImagesInfo'		=> 'Permitir só a subida de ficheiros de imaxe na páxina.',
	'AllowedUploadExts'			=> 'Tipos de ficheiro permitidos:',
	'AllowedUploadExtsInfo'		=> 'Extensións permitidas para subir ficheiros, separadas por comas (por exemplo, <code>png, ogg, mp4</code>); de outro modo, permítense todas as extensións.<br>Debería limitar as extensións permitidas ao mínimo necesario para o funcionamento correcto do seu sitio.',
	'CheckMimetype'				=> 'Comprobar o tipo MIME:',
	'CheckMimetypeInfo'			=> 'Algúns navegadores poden ser enganados para asumir un tipo MIME incorrecto nos ficheiros subidos. Esta opción garante que se rexeiten os ficheiros que probablemente causingan este problema.',
	'SvgSanitizer'				=> 'Sanitizador de SVG:',
	'SvgSanitizerInfo'			=> 'Isto activa a sanitización dos ficheiros SVG para impedir que se suban vulnerabilidades SVG/XML.',
	'TranslitFileName'			=> 'Transliterar os nomes dos ficheiros:',
	'TranslitFileNameInfo'		=> 'Se é aplicable e non é preciso ter caracteres Unicode, recoméndase aceptar só caracteres alfanuméricos nos nomes dos ficheiros.',
	'TranslitCaseFolding'		=> 'Converter os nomes dos ficheiros a minúsculas:',
	'TranslitCaseFoldingInfo'	=> 'Esta opción só é eficaz coa transliteración activada.',

	'Thumbnails'				=> 'Miniaturas',
	'CreateThumbnail'			=> 'Crear miniatura:',
	'CreateThumbnailInfo'		=> 'Crea unha miniatura en todas as situacións posibles.',
	'ImageQuality'				=> 'Preajuste de calidade da imaxe:',
	'ImageQualityInfo'			=> 'Calidade ao escalar unha miniatura. Preaxustes que escollen valores por códec que producen un resultado perceptivo comparable.',
	'MaxImageArea'				=> 'Área máxima da imaxe:',
	'MaxImageAreaInfo'			=> 'O número máximo de píxeles que pode ter unha imaxe de orixe. Esto limita o uso de memoria na parte de descompresión do escalador de imaxes.<br><code>-1</code> significa que non comprobará o tamaño da imaxe antes de tentar escalala. <code>0</code> significa que determinará o valor automaticamente.',
	'MaxThumbWidth'				=> 'Ancho máximo da miniatura en píxeles:',
	'MaxThumbWidthInfo'			=> 'A miniatura xerada non excederá o ancho definido aquí.',
	'MinThumbFilesize'			=> 'Tamaño mínimo do ficheiro de miniatura:',
	'MinThumbFilesizeInfo'		=> 'Non cree unha miniatura para as imaxes menores que isto.',
	'MaxImageWidth'				=> 'Límite do tamaño da imaxe nas páxinas:',
	'MaxImageWidthInfo'			=> 'O ancho máximo que pode ter unha imaxe nas páxinas; noutro caso, gérase unha miniatura reducida.',

	// Deleted module
	'DeletedObjectsInfo'		=> "Lista de páxinas, revisións e ficheiros eliminados.\n									Elimine ou restaure as páxinas, revisións ou ficheiros da base de datos premendo na ligazón <em>Eliminar</em>\n									u <em>Restaurar</em> na fila correspondente. (Teña coidado, non se pide ningunha confirmación de borrado!)",

	// Filter module
	'FilterSettingsInfo'		=> 'Palabras que se censurarán automaticamente no seu wiki.',
	'FilterSettingsUpdated'		=> 'Axustes do filtro de spam actualizados',

	'WordCensoringSection'		=> 'Censura de palabras',
	'SPAMFilter'				=> 'Filtro de spam:',
	'SPAMFilterInfo'			=> 'Activar o filtro de spam',
	'WordList'					=> 'Lista de palabras:',
	'WordListInfo'				=> 'Palabra ou frase <code>fragment</code> que se debe incluir na lista negra (unha por liña)',

	// Log module
	'LogFilterTip'				=> 'Filtrar os eventos por criterios:',
	'LogAdvancedFilter'			=> 'Filtro avanzado',
	'LogLevel'					=> 'Nivel',
	'LogLevelFilters'	=> [
		'1'		=> 'non menor que',
		'2'		=> 'non maior que',
		'3'		=> 'igual',
	],
	'LogDate'					=> 'Data',
	'LogEvent'					=> 'Evento',
	'LogUsername'				=> 'Nome de usuario',
	'LogLevels'	=> [
		'1'		=> 'crítico',
		'2'		=> 'máximo',
		'3'		=> 'alto',
		'4'		=> 'medio',
		'5'		=> 'baixo',
		'6'		=> 'mínimo',
		'7'		=> 'depuración',
	],

	'LogCollapse'        => 'contraer',
	'LogExpand'          => 'expandir',
	'LogType'              => 'Tipo',
	'LogSearch'            => 'Buscar',
	'LogSearchPlaceholder' => 'buscar mensaxes...',
	'LogUserId'            => 'ID do usuario',
	'LogExactMatch'        => 'coincidencia exacta',
	'LogFrom'              => 'Dende',
	'LogTo'                => 'Ata',
	'LogSupportKey'        => 'Clave de soporte',
	'LogContext'           => 'Contexto',
	'LogTarget'            => 'Destino',
	'LogUserAgent'         => 'Agente de usuario',
	'LogReferer'           => 'Referer',
	'LogTotal'             => 'Total',
	'LogFilteredBy'        => 'Filtrado por',
	'LogClearFilter'       => 'Limpar o filtro',
	'LogActions'           => 'Accións',
	'LogDelete'            => 'Eliminar',
	'LogDeleteConfirm'     => 'Eliminar esta entrada do rexistro?',
	'LogDeleteSelected'    => 'Eliminar as seleccionadas',
	'LogBulkAction'        => '— acción masiva —',
	'LogApply'             => 'Aplicar',
	'LogExportCSV'         => 'Exportar CSV',
	'LogExportJSON'        => 'Exportar JSON',
	'LogPurged'            => 'Táboa do rexistro truncada.',
	'LogPurgedFiltered'     => 'Eliminadas %1 entradas do rexistro polo filtro.',
	'LogDeleted'           => 'Entrada do rexistro eliminada.',
	'LogDeletedBulk'        => 'Eliminadas %1 entradas do rexistro.',
	'LogPurgeSection'      => 'Operacións destrutivas',
	'LogPurgeWarning'      => 'Hai %1 entradas que coincidén coa vista actual. Use con coidado.',
	'LogPurgeConfirm'      => 'Entendo que isto eliminará permanentemente as entradas do rexistro',
	'LogPurgeFiltered'     => 'Purgar as entradas que coincidan co filtro',
	'LogPurgeFilteredConfirm' => 'Eliminar todas as entradas que coincidan co filtro actual? Isto non se pode desfacer.',
	'LogPurgeAll'          => 'Purgar TODO o rexistro',
	'LogPurgeAllConfirm'   => 'Eliminar CADA entrada do rexistro na base de datos? Isto non se pode desfacer.',
	'LogFindRelated'       => 'Atopar entradas relacionadas',
	'LogNoMatch'           => 'Ningunha entrada do rexistro coincide co filtro actual.',

	'LogMarkAll'                => 'Marcar todas as filas desta páxina',
	'LogMarkNone'               => 'Desmarcar todas as filas',
	'LogSelectRow'              => 'Seleccionar fila',

	// Massemail module
	'MassemailInfo'				=> 'Aquí pode enviar unha mensaxe por correo electrónico a (1) todos os seus usuarios ou (2) a todos os usuarios dun grupo específico que teñan activado a recepción de correo masivo. Enviarase un correo electrónico ao enderezo administrativo indicado, cunha copia oculta (CCO) para todos os destinatarios. O axuste por defecto é incluír un máximo de 20 destinatarios en cada correo. Se hai máis de 20 destinatarios, enviaranse correos adicionais. Se está enviando unha mensaxe a un grupo grande de persoas, teña paciencia despois de enviar e non interrompa a páxina a medio camiño. É normal que o correo masivo leve bastante tempo. Recibirá un aviso cando o script remate.',
	'LogMassemail'				=> 'Envío de correo masivo %1 ao grupo / usuario ',
	'MassemailSend'				=> 'Envío de correo masivo',

	'NoEmailMessage'			=> 'Debe introducir unha mensaxe.',
	'NoEmailSubject'			=> 'Debe indicar un asunto para a súa mensaxe.',
	'NoEmailRecipient'			=> 'Debe indicar polo menos un usuario ou un grupo de usuarios.',

	'MassemailSection'			=> 'Correo masivo',
	'MessageSubject'			=> 'Asunto:',
	'MessageSubjectInfo'		=> '',
	'YourMessage'				=> 'A súa mensaxe:',
	'YourMessageInfo'			=> 'Teña en conta que só pode introducir texto simple. Toda a marcado eliminarase antes do envío.',

	'NoUser'					=> 'Ningún usuario',
	'NoUserGroup'				=> 'Ningún grupo de usuarios',

	'SendToGroup'				=> 'Enviar ao grupo:',
	'SendToUser'				=> 'Enviar ao usuario:',
	'SendToUserInfo'			=> 'Só os usuarios que permiten que os administradores lles envíen información por correo electrónico recibirán o correo masivo. Esta opción está dispoñible nos seus axustes de usuario, na sección de Notificacións.',

	// System message module
	'SystemMessageInfo'			=> '',
	'SysMsgUpdated'				=> 'Mensaxe do sistema actualizada',

	'SysMsgSection'				=> 'Mensaxe do sistema',
	'SysMsg'					=> 'Mensaxe do sistema:',
	'SysMsgInfo'				=> 'O seu texto aquí',

	'SysMsgType'				=> 'Tipo:',
	'SysMsgTypeInfo'			=> 'Tipo de mensaxe (CSS).',
	'SysMsgAudience'			=> 'Audiencia:',
	'SysMsgAudienceInfo'		=> 'Audiencia á que se amosa a mensaxe do sistema.',
	'EnableSysMsg'				=> 'Activar a mensaxe do sistema:',
	'EnableSysMsgInfo'			=> 'Amosar a mensaxe do sistema.',

	// User approval module
	'ApproveNotExists'			=> 'Seleccione polo menos un usuario co botón Definir.',

	'LogUserApproved'			=> 'Usuario ##%1## aprobado',
	'LogUserBlocked'			=> 'Usuario ##%1## bloqueado',
	'LogUserDeleted'			=> 'Usuario ##%1## eliminado da base de datos',
	'LogUserCreated'			=> 'Creouse un usuario novo ##%1##',
	'LogUserUpdated'			=> 'Actualizouse o usuario ##%1##',
	'LogUserPasswordReset'		=> 'Restableciuse correctamente o contrasinal do usuario ##%1##',

	'UserApproveInfo'			=> 'Aprobar os usuarios novos antes de que poidan iniciar sesión no sitio.',
	'Approve'					=> 'Aprobar',
	'Deny'						=> 'Denegar',
	'Pending'					=> 'Pendente',
	'Approved'					=> 'Aprobado',
	'Denied'					=> 'Denegado',

	// DB Backup module
	'BackupStructure'			=> 'Estrutura',
	'BackupData'				=> 'Datos',
	'BackupFolder'				=> 'Cartafol',
	'BackupTable'				=> 'Táboa',
	'BackupCluster'				=> 'Clúster:',
	'BackupFiles'				=> 'Ficheiros',
	'BackupNote'				=> 'Nota:',
	'BackupSettings'			=> 'Indique o esquema de copia de seguridade desexado.<br>O clúster raíz non afecta a copia de seguridade dos ficheiros globais nin á dos ficheiros de caché (se se escolle, sempre se gardan completos).<br><br><strong>Atención</strong>: para evitar a perda de información da base de datos ao especificar o clúster raíz, as táboas desta copia de seguridade non se reestruturan, igual que cando se fai unha copia de seguridade só da estrutura das táboas sen gardar os datos. Para converter completamente as táboas ao formato da copia de seguridade, debe facer a <em>copia de seguridade completa da base de datos (estrutura e datos) sen especificar o clúster</em>.',
	'BackupCompleted'			=> 'Completouse a copia de seguridade e o arquivo.<br>Os ficheiros do paquete de copia de seguridade gardáronse no subdirectorio %1.<br>Para descargalo use FTP (manténga a estrutura de directorios e os nomes dos ficheiros ao copiar).<br> Para restaurar unha copia de seguridade ou eliminar un paquete, vaia a <a href="%2">Restaurar base de datos</a>.',
	'LogSavedBackup'			=> 'Gardouse a copia de seguridade da base de datos ##%1##',
	'Backup'					=> 'Copia de seguridade',
	'CantReadFile'				=> 'Non se pode ler o ficheiro %1.',

	// DB Restore module
	'RestoreInfo'				=> 'Pode restaurar calquera dos paquetes de copia de seguridade atopados ou eliminalos do servidor.',
	'ConfirmDbRestore'			=> 'Desexa restaurar a copia de seguridade %1?',
	'ConfirmDbRestoreInfo'		=> 'Agarde, isto pode levar algún tempo.',
	'RestoreWrongVersion'		=> 'Versión de WackoWiki incorrecta!',
	'DirectoryNotExecutable'	=> 'O directorio %1 non é executable.',
	'BackupDelete'				=> 'Seguro que desexa eliminar a copia de seguridade %1?',
	'BackupDeleteInfo'			=> '',
	'RestoreOptions'			=> 'Opcións adicionais de restauración:',
	'RestoreOptionsInfo'		=> '* Antes de restaurar a <strong>copia de seguridade do clúster</strong>, as táboas de destino non se eliminan (para evitar a perda de información dos clústers que non se copiaron). Por iso, durante o proceso de recuperación aparecerán rexistros duplicados. No modo normal, todos eles serán substituídos polos rexistros da copia de seguridade (usando SQL <code>REPLACE</code>), pero se marca esta caixa, sáltanse todos os duplicados (consérvanse os valores actuales dos rexistros) e só se engaden á táboa os rexistros con claves novas (SQL <code>INSERT IGNORE</code>).<br><strong>Aviso</strong>: cando se restaure a copia de seguridade completa do sitio, esta opción non ten efecto.<br><br>** Se a copia de seguridade contén os ficheiros do usuario (globais e por páxina, ficheiros de caché, etc.), no modo normal substitúen os ficheiros existentes co mesmo nome e colócanse no mesmo directorio ao restauro. Esta opción permíte conservar as copias actuais dos ficheiros e restaurar desde a copia de seguridade só os ficheiros novos (os que faltan no servidor).',
	'IgnoreDuplicatedKeysNr'	=> 'Ignorar as claves de táboa duplicadas (non substituír)',
	'IgnoreSameFiles'			=> 'Ignorar os mesmos ficheiros (non sobrescribir)',
	'NoBackupsAvailable'		=> 'Non hai copias de seguridade dispoñibles.',
	'BackupEntireSite'			=> 'Sitio completo',
	'BackupRestored'			=> 'Restaurouse a copia de seguridade e xúntase a continuación un informe resumo. Para eliminar este paquete de copia de seguridade, preme',
	'BackupRemoved'				=> 'Eliminouse correctamente a copia de seguridade seleccionada.',
	'LogRemovedBackup'			=> 'Eliminouse a copia de seguridade da base de datos ##%1##',

	'DbEngineInvalid'			=> 'Motor de base de datos non válido, esperábase %1',
	'RestoreStarted'			=> 'Restauración iniciada',
	'RestoreParameters'			=> 'Usando os parámetros',
	'IgnoreDuplicatedKeys'		=> 'Ignorar as claves duplicadas',
	'IgnoreDuplicatedFiles'		=> 'Ignorar os ficheiros duplicados',
	'SavedCluster'				=> 'Clúster gardado',
	'DataProtection'			=> 'Protección de datos: %1 omitidos',
	'AssumeDropTable'			=> 'Asumir %1',
	'RestoreSQLiteDatabase'		=> 'Restaurando a base de datos SQLite',
	'SQLiteDatabaseRestored'	=> 'Base de datos restaurada correctamente desde:',
	'RestoreTableStructure'		=> 'Restaurando a estrutura da táboa',
	'RunSqlQueries'				=> 'Executar as instrucións SQL:',
	'CompletedSqlQueries'		=> 'Completado. Instrucións procesadas:',
	'NoTableStructure'			=> 'Non se gardou a estrutura das táboas - omitir',
	'RestoreRecords'			=> 'Restaurar o contido das táboas',
	'ProcessTablesDump'			=> 'Só descargar e procesar as copias das táboas',
	'Instruction'				=> 'Instrución',
	'RestoredRecords'			=> 'rexistros:',
	'RecordsRestoreDone'		=> 'Completado. Total de entradas:',
	'SkippedRecords'			=> 'Datos non gardados - omitir',
	'RestoringFiles'			=> 'Restaurando os ficheiros',
	'DecompressAndStore'		=> 'Descomprimir e gardar o contido dos directorios',
	'HomonymicFiles'			=> 'ficheiros homónimos',
	'RestoreSkip'				=> 'omitir',
	'RestoreReplace'			=> 'substituír',
	'RestoreFile'				=> 'Ficheiro:',
	'RestoredFiles'				=> 'restaurados:',
	'SkippedFiles'				=> 'omitidos:',
	'FileRestoreDone'			=> 'Completado. Total de ficheiros:',
	'FilesAll'					=> 'todos:',
	'SkipFiles'					=> 'Os ficheiros non se gardan - omitir',
	'RestoreDone'				=> 'RESTAURACIÓN COMPLETADA',

	'BackupCreationDate'		=> 'Data de creación',
	'BackupPackageContents'		=> 'O contido do paquete',
	'BackupRestore'				=> 'Restaurar',
	'BackupRemove'				=> 'Eliminar',
	'RestoreYes'				=> 'Si',
	'RestoreNo'					=> 'Non',
	'LogDbRestored'				=> 'Restaurouse a copia de seguridade ##%1## da base de datos.',

	'BackupArchived'			=> 'Copia de seguridade %1 arquivada.',
	'BackupArchiveExists'		=> 'O arquivo da copia de seguridade %1 xa existe.',
	'LogBackupArchived'			=> 'Copia de seguridade ##%1## arquivada.',

	// User module
	'UsersInfo'					=> 'Aquí pode cambiar os datos dos seus usuarios e certas opcións específicas.',

	'UsersAdded'				=> 'Engadido o usuario',
	'UsersDeleteInfo'			=> 'Eliminar o usuario:',
	'EditButton'				=> 'Editar',
	'UsersAddNew'				=> 'Engadir un usuario novo',
	'UsersDelete'				=> 'Seguro que desexa eliminar o usuario %1?',
	'UsersDeleted'				=> 'Eliminouse o usuario %1 da base de datos.',
	'UsersRename'				=> 'Renomear o usuario %1 a',
	'UsersRenameInfo'			=> '* Nota: o cambio afectan a todas as páxinas asignadas a ese usuario.',
	'UsersUpdated'				=> 'Actualizouse o usuario correctamente.',

	'UserIP'					=> 'IP',
	'UserSignuptime'			=> 'Data de rexistro',
	'UserActions'				=> 'Accións',
	'NoMatchingUser'			=> 'Non hai usuarios que cumpran os criterios',

	'UserAccountNotify'			=> 'Notificar o usuario',
	'UserNotifySignup'			=> 'informar o usuario sobre a conta nova',
	'UserVerifyEmail'			=> 'establecer o token de confirmación do correo e engadir a ligazón para verificar o correo',
	'UserReVerifyEmail'			=> 'Reenviar o token de confirmación do correo',

	// Groups module
	'GroupsInfo'				=> 'Deste panel pode administrar todos os seus grupos de usuarios. Pode eliminar, crear e editar os grupos existentes. Ademais, pode escoller os responsables dos grupos, alternar o estado aberto/oculto/pechado e establecer o nome e a descrición do grupo.',

	'LogMembersUpdated'			=> 'Actualizaronse os membros do grupo de usuarios',
	'LogMemberAdded'			=> 'Engadido o membro ##%1## ao grupo ##%2##',
	'LogMemberRemoved'			=> 'Eliminado o membro ##%1## do grupo ##%2##',
	'LogGroupCreated'			=> 'Creouse un grupo novo ##%1##',
	'LogGroupRenamed'			=> 'Renomeouse o grupo ##%1## a ##%2##',
	'LogGroupRemoved'			=> 'Eliminouse o grupo ##%1##',

	'GroupsMembersFor'			=> 'Membros do grupo',
	'GroupsDescription'			=> 'Descrición',
	'GroupsModerator'			=> 'Moderador',
	'GroupsOpen'				=> 'Abrir',
	'GroupsActive'				=> 'Activo',
	'GroupsTip'					=> 'Faga clic para editar o grupo',
	'GroupsUpdated'				=> 'Grupos actualizados',
	'GroupsAlreadyExists'		=> 'Este grupo xa existe.',
	'GroupsAdded'				=> 'Grupo engadido correctamente.',
	'GroupsRenamed'				=> 'Grupo renomeado correctamente.',
	'GroupsDeleted'				=> 'O grupo %1 e todas as páxinas asociadas elimináronse da base de datos.',
	'GroupsAdd'					=> 'Engadir un grupo novo',
	'GroupsRename'				=> 'Renomear o grupo %1 a',
	'GroupsRenameInfo'			=> '* Nota: O cambio顶上 efecto en todas as páxinas asignadas a ese grupo.',
	'GroupsDelete'				=> 'Seguro que quere eliminar o grupo %1?',
	'GroupsDeleteInfo'			=> '* Nota: O cambio顶上 efecto en todos os membros asignados a ese grupo.',
	'GroupsIsSystem'			=> 'O grupo %1 pertence ao sistema e non se pode eliminar.',
	'GroupsStoreButton'			=> 'Gardar os grupos',
	'GroupsEditInfo'			=> 'Para editar a lista de grupos, seleccione o botón de opción.',

	'GroupAddMember'			=> 'Engadir membro',
	'GroupRemoveMember'			=> 'Eliminar membro',
	'GroupAddNew'				=> 'Engadir grupo',
	'GroupEdit'					=> 'Editar grupo',
	'GroupDelete'				=> 'Eliminar grupo',

	'MembersAddNew'				=> 'Engadir un membro novo',
	'MembersAdded'				=> 'Engadido correctamente un membro novo ao grupo.',
	'MembersRemove'				=> 'Seguro que quere eliminar o membro %1?',
	'MembersRemoved'			=> 'O membro eliminouse do grupo.',

	// Statistics module
	'DbStatSection'				=> 'Estatísticas da base de datos',
	'DbTable'					=> 'Táboa',
	'DbRecords'					=> 'Registros',
	'DbSize'					=> 'Tamaño',
	'DbIndex'					=> 'Índice',
	'DbTotal'					=> 'Total',

	'FileStatSection'			=> 'Estatísticas do sistema de ficheiros',
	'FileFolder'				=> 'Cartafol',
	'FileFiles'					=> 'Ficheiros',
	'FileSize'					=> 'Tamaño',
	'FileTotal'					=> 'Total',

	// Sysinfo module
	'SysInfo'					=> 'Información da versión:',
	'SysParameter'				=> 'Parámetro',
	'SysValues'					=> 'Valores',

	'WackoVersion'				=> 'WackoWiki',
	'LastWackoUpdate'			=> 'Última actualización',
	'ServerOS'					=> 'OS',
	'ServerName'				=> 'Nome do servidor',
	'WebServer'					=> 'Servidor web',
	'HttpProtocol'				=> 'Protocolo HTTP',
	'DbVersion'					=> 'Base de datos',
	'SqlModesGlobal'			=> 'Modos SQL globais',
	'SqlModesSession'			=> 'Modos SQL da sesión',
	'IcuVersion'				=> 'ICU',
	'PhpVersion'				=> 'PHP',
	'MemoryLimit'				=> 'Memoria',
	'UploadFilesizeMax'			=> 'Tamaño máximo de ficheiro subidos',
	'PostMaxSize'				=> 'Tamaño máximo de Post',
	'MaxExecutionTime'			=> 'Tempo máximo de execución',
	'SessionPath'				=> 'Ruta da sesión',
	'PhpDefaultCharset'			=> 'Conjunto de caracteres predeterminado de PHP',
	'GZipCompression'			=> 'Compresión GZip',
	'PhpExtensions'				=> 'Extensións de PHP',
	'ApacheModules'				=> 'Módulos de Apache',

	// DB repair module
	'DbRepairSection'			=> 'Reparar a base de datos',
	'DbRepair'					=> 'Reparar a base de datos',
	'DbRepairInfo'				=> 'Este script pode buscar automaticamente alguns problemas comúns da base de datos e reparalos. A reparación pode levar un tempo, así que teña paciencia.',

	'DbOptimizeRepairSection'	=> 'Reparar e optimizar a base de datos',
	'DbOptimizeRepair'			=> 'Reparar e optimizar a base de datos',
	'DbOptimizeRepairInfo'		=> 'Este script tamén pode intentar optimizar a base de datos. Isto mellora o rendemento nalgunas situacións. Reparar e optimizar a base de datos pode levar moito tempo e a base de datos quedará bloqueada durante a optimización.',

	'TableOk'					=> 'A táboa %1 está en perfecto estado.',
	'TableNotOk'				=> 'A táboa %1 non está en perfecto estado. Informa do seguinte erro: %2. Este script intentará reparar esta táboa&hellip;',
	'TableRepaired'				=> 'Reparouse correctamente a táboa %1.',
	'TableRepairFailed'			=> 'Non se puido reparar a táboa %1. <br>Erro: %2',
	'TableAlreadyOptimized'		=> 'A táboa %1 xa está optimizada.',
	'TableOptimized'			=> 'Optimizouse correctamente a táboa %1.',
	'TableOptimizeFailed'		=> 'Non se puido optimizar a táboa %1. <br>Erro: %2',
	'TableNotRepaired'			=> 'Non se puideron reparar alguns problemas da base de datos.',
	'RepairsComplete'			=> 'Reparacións completadas',

	// Inconsistencies module
	'InconsistenciesInfo'		=> 'Mostrar e corrixir as inconsistencia, eliminar ou asignar os registros órfáns a un usuario / valor novo.',
	'Inconsistencies'			=> 'Inconsistencias',
	'CheckDatabase'				=> 'Base de datos',
	'CheckDatabaseInfo'			=> 'Busca inconsistencia nos registros da base de datos.',
	'CheckFiles'				=> 'Ficheiros',
	'CheckFilesInfo'			=> 'Busca ficheiros abandonados, ficheiros sen ningunha referencia na táboa de ficheiros.',
	'Records'					=> 'Registros',
	'InconsistenciesNone'		=> 'Non se atoparon inconsistencias nos datos.',
	'InconsistenciesDone'		=> 'Resolveron as inconsistencias nos datos.',
	'InconsistenciesRemoved'	=> 'Inconsistencias eliminadas',
	'Check'						=> 'Comprobar',
	'Solve'						=> 'Solucionar',

	// Bad Behaviour module
	'BbInfo'					=> 'Detecta e bloquea os accesos web non desexados e denega o acceso aos bots de spam automatizados.<br>Para obter máis información, visite a páxina principal de %1.',
	'BbEnable'					=> 'Activar Bad Behaviour:',
	'BbEnableInfo'				=> 'Todos os outros axustes poden cambiarse na carpeta de configuración %1.',
	'BbStats'					=> 'Bad Behaviour bloqueou %1 intentos de acceso nos últimos 7 días.',

	'BbSummary'					=> 'Resumo',
	'BbLog'						=> 'Rexistro',
	'BbSettings'				=> 'Axustes',
	'BbWhitelist'				=> 'Lista branca',

	// --> Log
	'BbHits'					=> 'Accesos',
	'BbRecordsFiltered'			=> 'A amosar %1 de %2 registros filtrados por',
	'BbStatus'					=> 'Estado',
	'BbBlocked'					=> 'Bloqueado',
	'BbPermitted'				=> 'Permitido',
	'BbIp'						=> 'IP',
	'BbGetPost'					=> 'GET/POST',
	'BbUri'						=> 'URI',
	'BbRecordsAll'				=> 'A amosar os %1 registros',
	'BbShow'					=> 'Amosar',
	'BbIpDateStatus'			=> 'IP/Data/Estado',
	'BbHeaders'					=> 'Cabeceiras',
	'BbEntity'					=> 'Entidade',

	'BbSearchPlaceholder'        => 'Buscar UA, URI, IP, host, support_key, estado…',
	'BbFilterAnyCategory'        => 'Calquera categoría',
	'BbFilterAnyMethod'          => 'Calquera método',
	'BbFilterAnyStatus'          => 'Calquera estado',
	'BbFilterBlockedOnly'        => 'Só os bloqueados',
	'BbFilterPermittedOnly'      => 'Só os permitidos',
	'BbFilterApply'              => 'Aplicar',
	'BbFilterClear'              => 'Limpar os filtros',
	'BbChipSearch'               => 'Buscar',
	'BbChipCategory'             => 'Categoría',
	'BbChipMethod'               => 'Método',
	'BbChipStatus'               => 'Estado',
	'BbChipRemove'               => 'Eliminar este filtro',
	'BbFilterByCategory'         => 'Filtrar por esta categoría',
	'BbSearchBySupportKey'       => 'Buscar por esta clave de soporte',

	// === Check flag (operator-marked records, exempt from autodelete) ===
	'BbFilterAnyCheck'         => 'Calquera estado de verificación',
	'BbFilterCheckedOnly'      => 'Só as verificadas',
	'BbFilterUncheckedOnly'    => 'Só as non verificadas',
	'BbChipCheck'              => 'Estado de verificación',
	'BbChecked'                => 'verificada',
	'BbUnchecked'              => 'non verificada',
	'BbActionCheck'            => 'verificar',
	'BbActionUncheck'          => 'desmarcar',
	'BbRowChecked'             => 'A entrada do rexistro marcouse como verificada',
	'BbRowUnchecked'           => 'A entrada do rexistro desmarcouse',
	'BbRowCheckedHint'         => 'Este rexistro está verificado — queda exento da limpeza automática',
	'BbRowUncheckedHint'       => 'Marque este rexistro para conservalo na limpeza automática',
	'BbBulkCheckSelected'      => 'Marcar como verificado',
	'BbBulkUncheckSelected'    => 'Desmarcar',
	'BbBulkChecked'            => 'Marcouse %1 entradas como verificadas',
	'BbBulkUnchecked'          => 'Desmarcouse %1 entradas',

	// --> Whitelist
	'BbOptionsSaved'			=> 'Opcións gardadas.',
	'BbWhitelistHint'			=> 'Poñer na lista branca de forma inadequada EXPÓN vostede ao spam, ou fai que Bad Behaviour deixe de funcionar por completo! NON poña na lista branca a non ser que este 100 % SEGURO de que debe facelo.',
	'BbIpAddress'				=> 'Enderezo IP',
	'BbIpAddressInfo'			=> 'Enderezos IP ou rangos de enderezos en formato CIDR que se deben poñer na lista branca (un por liña)',
	'BbUrl'						=> 'URL',
	'BbUrlInfo'					=> 'Fragmentos de URL que comezan polo / posterior ao nome do seu dominio (un por liña)',
	'BbUserAgent'				=> 'Axente de usuario',
	'BbUserAgentInfo'			=> 'Cadeas de axente de usuario que se deben poñer na lista branca (un por liña)',

	// --> Settings
	'BbSettingsUpdated'			=> 'Actualizáronse os axustes de Bad Behaviour',
	'BbLogRequest'				=> 'Rexistro das peticións HTTP',
	'BbLogVerbose'				=> 'Detallado',
	'BbLogNormal'				=> 'Normal (recomendado)',
	'BbLogOff'					=> 'Non rexistrar (non recomendado)',
	'BbSecurity'				=> 'Seguridade',
	'BbStrict'					=> 'Comprobación estrita',
	'BbStrictInfo'				=> 'bloquea máis spam, pero pode bloquear a algunhas persoas',
	'BbOffsiteForms'			=> 'Permitir o envío de formularios desde outros sitios web',
	'BbOffsiteFormsInfo'		=> 'necesario para OpenID; aumenta o spam recibido',
	'BbHttpbl'					=> 'http:BL',
	'BbHttpblInfo'				=> 'Para usar as funcións http:BL de Bad Behaviour, vostede precisa dun %1',
	'BbHttpblKey'				=> 'Clave de acceso http:BL',
	'BbHttpblThreat'			=> 'Nivel mínimo de ameaza (recoméndase 25)',
	'BbHttpblMaxage'			=> 'Antixá máxima dos datos (recoméndase 30)',
	'BbReverseProxy'			=> 'Proxy inverso / balanceador de carga',
	'BbReverseProxyInfo'		=> 'Se usa Bad Behaviour detrás dun proxy inverso, un balanceador de carga, un acelerador HTTP, unha caché de contido ou unha tecnoloxía semellante, active a opción Proxy inverso.<br>Se ten unha cadea de dous ou máis proxies inversos entre o seu servidor e Internet pública, debe especificar <em>todos</em> os rangos de enderezos IP (en formato CIDR) de todos os seus servidores proxy, balanceadores de carga, etc. De outro xeito, Bad Behaviour pode non ser capaz de determinar o enderezo IP real do cliente.<br>Ademais, os seus servidores proxy inversos deben establecer o enderezo IP do cliente de Internet que receiveu a petición nunha cabeceira HTTP. Se non especifica unha cabeceira, usarase %1. A maioría dos servidores proxy xa admiten X-Forwarded-For e entóns só tería que asegurar que está activado nos seus servidores proxy. Outros nomes de cabeceiras de uso común son %2 e %3.',
	'BbReverseProxyEnable'		=> 'Activar o proxy inverso',
	'BbReverseProxyHeader'		=> 'Cabeceira que contén o enderezo IP dos clientes de Internet',
	'BbReverseProxyAddresses'	=> 'Enderezos IP ou rangos de enderezos en formato CIDR dos seus servidores proxy (un por liña)',

	'BbBehavioral'           => 'Análise do comportamento',
	'BbEnableBehavioral'     => 'Activar a análise do comportamento (anomalías de taxa, UA/IP rotativos)',
	'BbEnableBehavioralInfo' => 'Rexistra os patróns de petición por sesión. É seguro deixalo activado.',
	'BbEnableFingerprinting' => 'Activar a identificación de pegada TLS/HTTP/2 (JA3, H2, orden das cabeceiras)',
	'BbEnableFingerprintingInfo' => 'Bloquea só as pegadas coñecidas como dañinas. Exige enable_fingerprinting=true. Pode producir falsos positivos en navegadores ou proxies antigos.',
	'BbInspectJson'          => 'Inspeccionar os corpos das peticións JSON para detectar ataques',
	'BbInspectJsonInfo'      => 'AVISO: Rompe as API de AJAX/JSON (a marcación do wiki e os fragmentos de código provocan falsos positivos). Mantéao DESACTIVADO.',
	'BbInspectMultipart'     => 'Inspeccionar os corpos multipart/form-data para detectar ataques',
	'BbInspectMultipartInfo' => 'AVISO: Rompe a subida de ficheiros. Mantéao DESACTIVADO.',

	'BbEnableClientHints'      => 'Activar a validación de Client Hints',
	'BbEnableClientHintsInfo'  => 'Valida as cabeceiras Sec-CH-UA fronte a User-Agent para detectar navegadores disfrazados (Chrome 89+).',
	'BbEnableAgentic'          => 'Activar a detección do comportamento de axentes',
	'BbEnableAgenticInfo'      => 'Detecta os patróns dos axentes de IA: pensar-e-depois-obter, navegación non lineal, diriximento preciso.',
	'BbStrictSearchEngines'    => 'Motores de busca estritos',
	'BbStrictSearchEnginesInfo' => 'Aplica comprobacións máis estritas aos bots de motores de busca non verificados (Googlebot, Bingbot, …) antes de deixalos pasar.',
	'BbEnableDynamicIp'        => 'Activar a obtensión dinámica de rangos IP',
	'BbEnableDynamicIpInfo'    => 'Obtén os rangos IP oficiais de Google, Bing, OpenAI, Anthropic, Apple, etc. (na caché 24 h, alternativa obsoleta 7 días).',

	'BbAiCrawlers'           => 'Control dos rastreadores de IA',
	'BbBlockUnverifiedAi'    => 'Bloquear os rastreadores de IA non verificados',
	'BbBlockUnverifiedAiInfo' => 'Bloquea os rastreadores de IA que non superan a verificación DNS/IP (bots disfrazados).',
	'BbStrictAi'             => 'Modo estrito de IA (bloquear aínda a IA verificada que non esté permitida)',
	'BbStrictAiInfo'         => 'Bloquea TODOS os rastreadores de IA que non figuren na lista de permitidos, aínda que estean verificados.',
	'BbAllowedAiCrawlers'    => 'Tokens dos rastreadores de IA permitidos (un por liña)',
	'BbAllowedAiCrawlersInfo' => 'Tokens: GPTBot, ClaudeBot, Google-Extended, PerplexityBot, Meta-ExternalAgent, Applebot-Extended, CCBot, ia_archiver',

	'BbDnsbl'                => 'DNSBL / http:BL',
	'BbDnsblEnabled'         => 'Activar as comprobacións DNSBL',
	'BbDnsblLists'           => 'Listas DNSBL (un por liña)',
	'BbDnsblListsInfo'       => 'Por defecto: zen.spamhaus.org, bl.spamcop.net',

	'BbRateLimits'           => 'Limitación da taxa',
	'BbRateLimitEnabled'     => 'Activar a limitación da taxa',
	'BbRateGlobalRequests'   => 'Peticións globais por xanela',
	'BbRateGlobalWindow'     => 'Xanela global (segundos)',
	'BbRatePerMinuteRequests'=> 'Peticións por minuto',
	'BbRatePerMinuteWindow'  => 'Xanela por minuto (segundos)',
	'BbRatePostRequests'     => 'Peticións POST por xanela',
	'BbRatePostWindow'       => 'Xanela POST (segundos)',
	'BbRateLoginRequests'    => 'Peticións de inicio de sesión por xanela',
	'BbRateLoginWindow'      => 'Xanela de inicio de sesión (segundos)',

	'BbChallenge'            => 'Sistema de desafíos',
	'BbChallengeEnabled'     => 'Activar os desafíos',
	'BbChallengeProvider'    => 'Provedor de desafíos',
	'BbChallengeSiteKey'     => 'Clave do sitio',
	'BbChallengeSecretKey'   => 'Clave secreta',
	'BbRecaptchaMinScore'    => 'Puntuación mínima de reCAPTCHA v3',

	'BbPerformance'          => 'Rendimento',
	'BbSkipExtensions'       => 'Extensións que se deben ignorar (un por liña)',
	'BbSkipPaths'            => 'Prefijos de ruta que se deben ignorar (un por liña)',

	'BbGeoip'                => 'Bloqueo por GeoIP / ASN',
	'BbGeoipEnabled'         => 'Activar as consultas GeoIP',
	'BbGeoipDbPath'          => 'Ruta da base de datos MaxMind',
	'BbBlockedCountries'     => 'Países bloqueados (códigos ISO, un por liña)',
	'BbBlockedAsns'          => 'ASN bloqueados (un por liña)',

	'BbBlockPage'                  => 'Páxina de bloqueo',
	'BbShowDetailedBlockPage'      => 'Amosar a páxina de bloqueo detallada',
	'BbShowDetailedBlockPageInfo'  => 'Amosa o motivo, a URI da petición e a clave de soporte técnico na páxina de bloqueo. Recoméndase para a produción.',
	'BbShowContactInfo'            => 'Amosar a información de contacto na páxina de bloqueo',
	'BbShowContactInfoInfo'        => 'Amosa o correo do administrador na páxina de bloqueo (sólo ten efecto cando a páxina de bloqueo detallada está activada).',
	'BbSettingsSaveFailed'         => 'Non se puideron gardar os axustes de Bad Behaviour',

	// === Basic section ===
	'BbBasicSection'      => 'Axustes básicos',
	'BbAdvancedSection'   => 'Axustes avanzados',
	'BbAdvancedHint'      => 'A maioría dos operadores non debería ter que cambiar isto.',

	// === Basic knobs ===
	'BbPreset'            => 'Preajuste de bots',
	'BbPresetInfo'        => 'Que bots reconocer. "mínimo" (por defecto) é o máis rápido; "completo" é o máis exhaustivo.',
	'BbStrictness'        => 'Postura de bloqueo',
	'BbStrictnessInfo'    => 'só monitorización só rexistra pero non bloquea nada; normal bloquea os atacantes verificados; estrito bloquea de forma agresiva.',
	'BbLoggingMode'       => 'Rexistro',
	'BbLoggingModeInfo'   => 'Normal (recomendado), Detallado (rexistra todas as peticións), Desactivado',
	'BbLogModeNormal'     => 'Normal',
	'BbLogModeVerbose'    => 'Detallado',
	'BbLogModeOff'        => 'Desactivado',
	'BbBehindProxy'       => 'O sitio está detrás dun proxy inverso ou dunha CDN',
	'BbBehindProxyInfo'   => 'Actíveo se o sitio está detrás de Cloudflare, AWS, GCP, Fastly, etc. Debe engadir os rangos IP dos proxies en Avanzado — sen eles, non se poden determinar os enderezos IP reais dos clientes.',

	// === Advanced section headers ===
	'BbAdvCore'           => 'Núcleo',
	'BbAdvReverseProxy'   => 'Proxy inverso',
	'BbAdvAiCrawlers'     => 'Rastreadores de IA',
	'BbAdvBotCategories'  => 'Categorías de bots',
	'BbAdvDnsVerification'=> 'Verificación DNS',
	'BbAdvRateLimits'     => 'Limitación da taxa',
	'BbAdvHeadDetection'  => 'Detección de peticións HEAD',
	'BbAdvAssetScraping'  => 'Detección da extracción directa de recursos',
	'BbAdvDynamicIp'      => 'Rangos IP dinámicos',
	'BbAdvOnDemandRefresh'=> 'Actualización de IP a demanda',
	'BbAdvHttpbl'         => 'Project Honeypot http:BL',
	'BbAdvDnsbl'          => 'DNSBL',
	'BbAdvChallenge'      => 'Desafío / CAPTCHA',
	'BbAdvPerformance'    => 'Rendimento',
	'BbAdvGeoip'          => 'Bloqueo por GeoIP / ASN',
	'BbAdvFingerprints'   => 'Pegadas TLS / HTTP/2',
	'BbAdvCustomRules'    => 'Regras personalizadas',
	'BbAdvBlockPage'      => 'Páxina de bloqueo',

	// === on_demand_ip_refresh cloud providers ===
	'BbCloudProviderAws'        => 'AWS',
	'BbCloudProviderCloudflare' => 'Cloudflare',
	'BbCloudProviderFastly'     => 'Fastly',
	'BbCloudProviderGcp'        => 'Google Cloud',
	'BbCloudProvidersInfo'      => 'Limitar a actualización a demanda a provedores concretos. Baleiro = os catro.',

	// === Log retention ===
	'BbAdvLogRetention'              => 'Conservación do rexistro',
	'BbLogRetentionEnabled'          => 'Activar a limpeza automática do rexistro',
	'BbLogRetentionEnabledInfo'      => 'Elimina periódicamente as filas do rexistro máis antigas que a xanela de conservación. Recoméndase para sitios sen acceso a cron.',
	'BbLogRetentionMaxAgeDays'       => 'Xanela de conservación (días)',
	'BbLogRetentionMaxAgeDaysInfo'   => 'Elimínanse as filas máis antigas que isto. Por defecto: 7. Valores habituais: 7, 14, 30, 90.',
	'BbLogRetentionMaxRows'          => 'Número máximo de filas (0 = sen límite)',
	'BbLogRetentionMaxRowsInfo'      => 'Se se define, elimínanse as filas máis antigas sempre que a táboa supere este tamaño, con independencia da súa antigüidade. Útil para sitios con moito tráfico.',
	'BbLogRetentionProbability'       => 'Denominador da probabilidade (1 de N)',
	'BbLogRetentionProbabilityInfo'   => '1 de cada N peticións comprueba a condición de obsolescencia. Canto maior, menor carga na base de datos. Por defecto: 1000.',
	'BbLogRetentionMinInterval'      => 'Intervalo mínimo entre as limpezas (segundos)',
	'BbLogRetentionMinIntervalInfo'  => 'Límite mínimo da frecuencia de limpeza. Por defecto: 21600 (6 h).',
	'BbLogRetentionLockTtl'          => 'TTL do bloqueo de limpeza (segundos)',
	'BbLogRetentionLockTtlInfo'      => 'Tempo que se mantén o mutex de limpeza. Por defecto: 600 (10 min).',

	// === misc new fields ===
	'BbDnsVerificationEnabled'  => 'Activar a verificación DNS',
	'BbDnsVerificationInfo'     => 'Verifica as declaracións dos bots (p. ex. Googlebot) mediante unha consulta DNS inversa. Detecta os bots disfrazados.',
	'BbDnsTimeoutMs'            => 'Tempo de espera da consulta DNS (ms)',
	'BbDnsPositiveTtl'          => 'TTL da caché positiva (segundos)',
	'BbDnsNegativeTtl'          => 'TTL da caché negativa (segundos)',
	'BbDnsRequireForward'       => 'Exigir confirmación directa (coincidencia dos rexistros PTR + A)',
	'BbDnsRequireForwardInfo'   => 'Detecta o suplantamento de PTR, pero engade latencia e risco de falsos positivos con IPv6.',

	'BbHeadRefererExemptPaths'  => 'Rutas exentas de HEAD (un por liña)',
	'BbHeadRefererExemptInfo'   => 'Rutas nas que unha petición HEAD sen Referer é legítima (p. ex. /api/, /wp-json/).',

	'BbAssetExtensionsLabel'    => 'Extensións dos recursos que se deben protexer (un por liña)',
	'BbAssetExtensionsInfo'     => 'Tipos de ficheiro vixiados para detectar a extracción directa sen carga de páxinas.',

	'BbOnDemandBotIds'          => 'Identificadores de bots que actualizar (baleiro = todos)',
	'BbOnDemandBotIdsInfo'      => 'Limita a actualización a bots concretos. Deixe baleiro para actualizar todos os bots rexistrados.',
	'BbOnDemandProbability'     => 'Denominador da probabilidade (1 de N)',
	'BbOnDemandMinAge'          => 'Antixá mínima da caché (segundos)',
	'BbOnDemandLockTtl'         => 'TTL do bloqueo (segundos)',
	'BbOnDemandCacheTtl'        => 'TTL da caché (segundos)',
	'BbOnDemandFeedTimeout'     => 'Tempo de espera da obtensión do feed (segundos)',

	'BbDynamicIpTtl'            => 'TTL da caché (segundos)',
	'BbDynamicIpFeeds'          => 'Feeds que actualizar (un por liña)',

	// === Time-window selector / dashboards ===
	'BbLastSeen'             => 'Última vez visto',
	'BbSeverity'             => 'Gravidade',
	'BbStatusBreakdown'      => 'Desglose por estado',
	'BbBotBreakdown'         => 'Desglose por bot',
	'BbTopBlocked'           => 'Principais IP denegadas',
	'BbGeoSummary'           => 'Resumo xeográfico',
	'BbCountry'              => 'País',
	'BbAsn'                  => 'ASN',
	'BbVerifiedPct'          => '% verificado',
	'BbNoData'               => 'Non hai datos para a xanela seleccionada',
	'BbCategory'             => 'Categoría',
	'BbResponseTime'         => 'Tempo de resposta',
	'BbDateCol'              => 'Hora / IP / Estado',
	'BbSelectRow'            => 'Seleccionar a fila',

	// === Active-filter chips ===
	'BbChipSlow'             => 'Só as lentas',
	'BbChipDate'             => 'Intervalo de datas',
	'BbChipResolved'         => 'Resoltas',
	'BbChipStatusCode' => 'Código de estado',
	'BbChipIp'         => 'IP',
	'BbChipUa'         => 'UA',
	'BbChipUri'        => 'URI',
	'BbChipJa3'        => 'JA3',
	'BbChipAsn'        => 'ASN',
	'BbChipCountry'    => 'País',

	// === Manage view additions ===
	'BbViewHeaders'          => 'Ver as cabeceiras',
	'BbViewBody'             => 'Ver o corpo',
	'BbViewContentLabel'     => 'Conteúdo',
	'BbViewModeFull'         => 'Completo (sempre se amosa)',
	'BbViewModeTeaser'       => 'Avance (faga clic para expandir)',
	'BbViewModeHidden'       => 'Oculto (amosar a demanda)',
	'BbHide'                 => 'ocultar',
	'BbChars'                => 'caracteres',

	// === Custom rules ===
	'BbCustomRules'                => 'Regras personalizadas',
	'BbCustomRulesLabel'           => 'Regras personalizadas (un obxecto JSON por liña)',
	'BbCustomRulesInfo'            => 'Cada liña é un obxecto JSON coas claves: type (ip|ua_regex|ua_contains|asn|country|header), value, action (allow|block|challenge|log) e id. Exemplo: {"type":"ua_regex","value":"/Googlebot/i","action":"log","id":"audit_googlebot"}',

	// === Body scan ===
	'BbBodyScanSkipFields'         => 'Campos que se omiten na análise do corpo',
	'BbBodyScanSkipFieldsInfo'     => 'Un nome de campo por liña. Os campos listados omítense durante a inspección do corpo en busca de SQL/XSS.',

	// === Advanced filters ===
	'BbAdvancedFilters'     => 'Filtros avanzados',
	'BbDateFrom'            => 'Dende',
	'BbDateTo'              => 'Ata',
	'BbJa3'                 => 'Hash JA3',
	'BbSlowOnly'            => 'Só as peticións lentas (>1s)',

	// === Resolved workflow ===
	'BbResolvedActive'      => 'Só as activas',
	'BbResolvedOnly'        => 'Só as resoltas',
	'BbResolvedAll'         => 'Activas + resoltas',
	'BbResolved'            => 'resoltas',
	'BbActionResolve'       => 'resolver',
	'BbActionUnresolve'     => 'desmarcar como resolta',
	'BbRowResolved'         => 'A entrada do rexistro marcouse como resolta',
	'BbRowUnresolved'       => 'A entrada do rexistro marcouse como non resolta',

	// === Bulk actions ===
	'BbBulkDeleteSelected'      => 'Eliminar as seleccionadas',
	'BbBulkWhitelistSelected'   => 'Poñer as IP na lista branca',
	'BbBulkResolveSelected'     => 'Marcar como resoltas',
	'BbBulkUnresolveSelected'   => 'Marcar como non resoltas',
	'BbBulkHint'                => 'Marque antes as filas e logo prema unha acción.',
	'BbNoItemsSelected'         => 'Non hai elementos seleccionados',
	'BbBulkDeleted'             => 'Elimináronse %1 entradas do rexistro',
	'BbBulkWhitelisted'         => 'Engadíronse %1 IP á lista branca',
	'BbBulkResolved'            => 'Marcouse %1 entradas como resoltas',
	'BbBulkUnresolved'          => 'Marcouse %1 entradas como non resoltas',
	'BbMarkAll'                 => 'Marcar todas as filas desta páxina',
	'BbMarkNone'                => 'Desmarcar todas as filas',

	'BbBulkFailed'              => 'Non se puideron actualizar as filas seleccionadas. Comprobe a base de datos ou inténteo de novo.',
	'BbBulkWhitelistedNone'     => 'Non se engadiron IP novas — todas as IP seleccionadas xa estaban na lista branca.',

	// === Verified badge ===
	'BbVerified'             => 'verificada',
	'BbUnverified'           => 'non verificada',

	// === ResultCode enum mapping (BbStatus_<code>) ===
	'BbStatus_allowed'                    => 'Petición permitida',
	'BbStatus_blocked.bot'                => 'Bloqueouse un bot coñecido',
	'BbStatus_blocked.ai_crawler'         => 'Bloqueouse un rastreador de IA',
	'BbStatus_blocked.seo_crawler'        => 'Bloqueouse un rastreador SEO',
	'BbStatus_blocked.malicious_ua'       => 'User-Agent malicioso',
	'BbStatus_blocked.attack_pattern'     => 'Detectouse unha carga útil de ataque',
	'BbStatus_blocked.dnsbl'              => 'Coincidencia DNSBL',
	'BbStatus_blocked.httpbl'             => 'Coincidencia http:BL',
	'BbStatus_blocked.behavioral'         => 'Anomalía de comportamento',
	'BbStatus_blocked.fingerprint'        => 'Pegada dañina',
	'BbStatus_blocked.rate_limit'         => 'Superouse o límite de taxa',
	'BbStatus_blocked.custom_rule'        => 'Coincidencia cunha regra personalizada',
	'BbStatus_blocked.geoip'              => 'Bloqueo por GeoIP',
	'BbStatus_blocked.residential_proxy'  => 'Bloqueouse un proxy residencial',
	'BbStatus_challenge.required'         => 'Fai falta un desafío',
	'BbStatus_challenge.failed'           => 'O desafío fallou',
	'BbStatus_error.internal'             => 'Erro interno',
	'BbStatus_error.configuration'        => 'Erro de configuración',

	// === Time-window tabs ===
	'BbWindow24h' => 'Últimas 24 horas',
	'BbWindow7d'  => 'Últimos 7 días',
	'BbWindow30d' => 'Últimos 30 días',
	'BbWindowAll' => 'Todo o tempo',

	// === Preset dropdown ===
	'BbPresetMinimal'        => 'Mínimo (por defecto)',
	'BbPresetFull'           => 'Completo',
	'BbPresetVerifiedOnly'   => 'Só os verificados',
	'BbPresetNoAi'           => 'Sen IA',
	'BbPresetNoSeo'          => 'Sen SEO',
	'BbPresetEuOnly'         => 'Só da UE',
	'BbPresetHumanOnly'      => 'Só humanos',
	'BbPresetCustom'         => 'Personalizado',

	// === Strictness dropdown ===
	'BbStrictnessMonitorOnly' => 'Só monitorización',
	'BbStrictnessNormal'      => 'Normal',
	'BbStrictnessStrict'      => 'Estrito',

	// === Challenge provider dropdown ===
	'BbChallengeProviderBuiltin'   => 'Integrado (PoW)',
	'BbChallengeProviderHcaptcha'  => 'hCaptcha',
	'BbChallengeProviderRecaptcha' => 'reCAPTCHA v3',
	'BbChallengeProviderTurnstile' => 'Cloudflare Turnstile',

	// === Head Request Detection (newly translated form labels) ===
	'BbEnableHeadRequest'        => 'Activar a detección de peticións HEAD',
	'BbHeadRequireReferer'       => 'Exigir Referer nas peticións HEAD',
	'BbHeadFloodThreshold'       => 'Límite de inundación (por sesión)',
	'BbHeadProbeThreshold'       => 'Límite de sondeo (por IP / 5 min)',

	// === Asset Scraping (newly translated form labels) ===
	'BbEnableAssetScraping'        => 'Activar a detección da extracción directa de recursos',
	'BbAssetNoRefererThreshold'    => 'Límite sen Referer (por IP / hora)',
	'BbAssetOnlySessionThreshold'  => 'Límite de sesións só de recursos',
	'BbAssetPatternThreshold'      => 'Límite de patróns secuenciais (por IP / 5 min)',

	// === Dynamic IP Ranges ===
	'BbEnableDynamicIpRanges' => 'Activar os rangos IP dinámicos',

	// === On-demand IP Refresh ===
	'BbEnableOnDemandRefresh'    => 'Activar a actualización a demanda',
	'BbOnDemandRefreshInfo'      => 'Actualiza a caché de rangos IP durante as peticións. Úseo cando non ten acceso a cron.',
	'BbOnDemandBotIdsPlaceholder' => 'googlebot, gptbot, claude…',

	// === Fingerprint field labels ===
	'BbFpBadJa3'          => 'JA3 dañino',
	'BbFpBadH2'           => 'H2 dañino',
	'BbFpBotHeaderOrders' => 'Ordes de cabeceiras dos bots',
	'BbFpExpectedJa3'     => 'JA3 esperado',

	// === Bot category list titles + hint ===
	'BbListBlocked'   => 'Bloqueados',
	'BbListChallenge' => 'Desafío (CAPTCHA)',
	'BbListLogOnly'   => 'Só rexistro (sin aplicación)',
	'BbListAllowed'   => 'Permitidos explícitamente',
	'BbListHint'      => 'As categorías desta lista reciben a acción con independencia do valor predeterminado da categoría.',

	// === Bot category dropdown labels (manage filter) ===
	'BbCatSearchEngine'    => 'Motor de busca',
	'BbCatAiCrawler'       => 'Rastreador de IA',
	'BbCatSocialCrawler'   => 'Rastreador social',
	'BbCatSeoCrawler'      => 'Rastreador SEO',
	'BbCatArchiveCrawler'  => 'Rastreador de arquivos',
	'BbCatMonitoring'      => 'Monitorización',
	'BbCatFeedReader'      => 'Lector de feeds',
	'BbCatShoppingCrawler' => 'Rastreador de compras',
	'BbCatCloudInfra'      => 'Infraestrutura na nube',
	'BbCatSecurityScanner' => 'Analizador de seguridade',
	'BbCatResidentialProxy'=> 'Proxy residencial',
	'BbCatMalicious'       => 'Malicioso',
	'BbCatUnknown'         => 'Descoñecido',

	// === Placeholders ===
	'BbJa3Placeholder' => 'hash de 32 caracteres',

	// === Summary severity group labels ===
	'BbSevAttackPatterns' => 'Padróns de ataque',
	'BbSevChallenges'     => 'Desafíos emitidos',
	'BbSevPermitted'      => 'Permitidas',
	'BbSevErrors'         => 'Erros',

	// === Summary table column (was used but missing from set) ===
	'BbCategories' => 'Categorías',

	'BbResultBreakdown'    => 'Desglose dos resultados',
	'BbBreakdownBlocked'   => 'Bloqueados',
	'BbBreakdownMonitored' => 'Monitorizados',
	'BbBreakdownAllowed'   => 'Permitidos',
	'BbViewAllInLog'       => 'Ver todo no rexistro',
	'BbAllowedHintVerbose' => 'O tráfico permitido só se rexistra cando o rexistro detallado está activado. Cambie logging_mode=verbose nos Axustes para ver o que pasa.',


// Mail queue operational messages
	'tool_mailqueue' => [
		'name' => 'Cola de correo',
		'title' => 'Estado da cola de correo',
	],
	'MailQueueCliHint' => 'Execute %1 desde cron ou systemd para baleirar a cola. Desactive a incorporación de mensaxes novas e procese as mensaxes acumuladas antes de volver á entrega síncrona.',
	'MailQueueAsync' => 'Entrega asíncrona:',
	'MailQueueOldest' => 'Mensaxe pendente máis antiga (UTC):',
	'MailQueueWorkers' => 'Procesos de traballo',
	'MailQueueNoWorkers' => 'Ningún proceso de traballo informou aínda dunha execución. A profundidade da cola por si soa non demostra que a entrega funcione correctamente.',
	'MailQueueWorker' => 'Proceso de traballo',
	'MailQueueStopped' => 'Detido (UTC)',
	'MailQueueLastResult' => 'Último resultado',
	'MailQueueRecent' => 'Mensaxes recentes',
	'MailQueueEmpty' => 'A cola está baleira.',
	'MailQueueAttempts' => 'Intentos',
	'MailQueueErrorClass' => 'Clase de erro',
	'MailQueueRetryNow' => 'Volver poñer na cola',
	'MailQueueRetryDone' => 'A mensaxe volveu poñerse na cola. Non se enviou correo ningún desde o panel de administración.',
	'MailQueueDeleteDone' => 'Purgáronse os metadatos da mensaxe en estado final.',
	'MailQueueActionFailed' => 'A acción da cola fallou porque cambiou o estado da mensaxe ou porque a acción non está permitida.',
	'MailQueueEnable' => 'Poñer o correo saínte na cola:',
	'MailQueueEnableInfo' => 'Garda o correo saínte para o proceso de traballo CLI en lugar de envialo durante a solicitude do visitante. Execute o proceso de traballo antes de activar esta opción.',
	'TestEmailQueued' => 'O correo de proba púxose na cola.<br>Execute o proceso de traballo da cola de correo para entregalo.',
	'MassemailQueued' => 'Correo masivo posto na cola',
	'MailQueueDigestInterval' => 'Intervalo do resumo de seguimento en segundos (0 = entrega inmediata):',
];
