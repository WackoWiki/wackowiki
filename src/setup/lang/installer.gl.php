<?php
$lang = [

/*
   Language Settings
*/
'LangISO'		=> 'gl',
'LangLocale'	=> 'gl_ES',
'LangName'		=> 'Galego',
'LangDir'		=> 'ltr',

/*
   Config Defaults

   localized page tags (no spaces)
*/
'ConfigDefaults'	=> [
	'category_page'		=> 'Categoría',
	'groups_page'		=> 'Grupos',
	'users_page'		=> 'Usuarios',
	'tools_page'		=> 'Ferramentas',

	'search_page'		=> 'Buscar',
	'login_page'		=> 'Entrar',
	'account_page'		=> 'Axustes',
	'registration_page'	=> 'Rexistro',
	'password_page'		=> 'Contrasinal',

	'whatsnew_page'		=> 'Novidades',
	'changes_page'		=> 'ÚltimasModificacións',
	'comments_page'		=> 'ÚltimosComentarios',
	'index_page'		=> 'ÍndiceDePáxinas',

	'random_page'		=> 'PáxinaAleatoria',
	#'help_page'			=> 'Help',
	#'terms_page'		=> 'Terms',
	#'privacy_page'		=> 'Privacy',
],

/*
   Generic Page Text
*/
'TitleInstallation'				=> 'Instalación de WackoWiki',
'TitleUpdate'					=> 'Actualización de WackoWiki',
'Continue'						=> 'Continuar',
'Back'							=> 'Volver',
'Recommended'					=> 'recomendado',
'InvalidAction'					=> 'Acción non válida',

/*
   Locking Check
 */
'LockAuthorization'				=> 'Autorización',
'LockAuthorizationInfo'			=> 'Introduza o contrasinal que gardou no ficheiro %1.',
'LockPassword'					=> 'Contrasinal:',
'LockLogin'						=> 'Entrar',
'LockPasswordInvalid'			=> 'Contrasinal non válido.',
'LockedTryLater'				=> 'Este sitio está sendo actualizado agora mesmo. Por favor, inténteo de novo máis tarde.',
'EmptyAuthFile'					=> 'Falta o ficheiro %1 ou está baleiro. Cree o ficheiro e estableza un contrasinal nel.',


/*
   Language Selection Page
*/
'lang'							=> 'Configuración da lingua',
'PleaseUpgradeToR6'				=> 'Sem embargo, está a executar unha versión antiga de WackoWiki %1. Para actualizar a esta versión de WackoWiki, primeiro debe actualizar a súa instalación á %2.',
'UpgradeFromWacko'				=> 'Benvido a WackoWiki! Sem embargo, parece que está a actualizar de WackoWiki %1 a %2.  As próximas páxinas guiaráno polo proceso de actualización.',
'FreshInstall'					=> 'Benvido a WackoWiki! Está a punto de instalar WackoWiki %1.  As próximas páxinas guiaráno polo proceso de instalación.',
'PleaseBackup'					=> 'Por favor, <strong>faia unha copia de seguridade</strong> da súa base de datos, do ficheiro de configuración e de todos os ficheiros modificados, como os que teñen axustes locais ou parches aplicados, antes de comezar o proceso de actualización. Isto pode evitarle un gran problema.',
'LangDesc'						=> 'Escolla unha lingua para o proceso de instalación. Esta lingua tamén se usará como lingua predeterminada da súa instalación de WackoWiki.',

/*
   System Requirements Page
*/
'version-check'					=> 'Requisitos do sistema',
'PhpVersion'					=> 'Versión de PHP',
'PhpDetected'					=> 'PHP detectado',
'ModRewrite'					=> 'Extensión Apache Rewrite (opcional)',
'ModRewriteInstalled'			=> 'Extensión Rewrite (mod_rewrite) instalada?',
'Database'						=> 'Base de datos',
'PhpExtensions'					=> 'Extensións de PHP',
'Permissions'					=> 'Permisos',
'ReadyToInstall'				=> 'Preparado para instalar?',
'Requirements'					=> 'O seu servidor debe cumprir os requisitos que se listan a continuación.',
'OK'							=> 'OK',
'Problem'						=> 'Problema',
'Example'						=> 'Exemplo',
'NotePhpExtensions'				=> '',
'ErrorPhpExtensions'			=> 'Parece que a súa instalación de PHP non ten as extensións de PHP indicadas, que son necesarias para WackoWiki.',
'PcreWithoutUtf8'				=> 'PCRE non está compilado con soporte para UTF-8.',
'NotePermissions'				=> 'Este instalador intentará escribir os datos de configuración no ficheiro %1, situado no directorio de WackoWiki. Para que isto funcione, debe asegurarse de que o servidor web ten acceso de escritura a ese ficheiro.  Se non pode facer isto, terá que editar o ficheiro manualmente (o instalador indicaralle como).<br><br>Consulte <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> para obter máis detalles.',
'ErrorPermissions'				=> 'Parece que o instalador non pode establecer automaticamente os permisos de ficheiro necesarios para que WackoWiki funcione correctamente. Máis adiante, no proceso de instalación, será solicitado que configure manualmente no seu servidor os permisos de ficheiro necesarios.',
'ErrorMinPhpVersion'			=> 'A versión de PHP debe ser maior que %1. O seu servidor parece executar unha versión anterior.  Debe actualizar a unha versión de PHP máis recente para que WackoWiki funcione correctamente.',
'Ready'							=> 'Enhorabuena, parece que o seu servidor é capaz de executar WackoWiki. As próximas páxinas levaráno polo proceso de configuración.',

/*
   Site Config Page
*/
'config-site'					=> 'Configuración do sitio',
'SiteName'						=> 'Nome do wiki',
'SiteNameDesc'					=> 'Introduza o nome do seu sitio wiki.',
'SiteNameDefault'				=> 'MyWikiSite',
'HomePage'						=> 'Páxina de inicio',
'HomePageDesc'					=> 'Introduza o nome que desexa para a súa páxina de inicio. Esta será a páxina predeterminada que os usuarios verán ao visitar o seu sitio e debería ser un <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiName</a>.',
'HomePageDefault'				=> 'PáxinaPrincipal',
'MultiLang'						=> 'Modo multilingüe',
'MultiLangDesc'					=> 'O modo multilingüe permíte ter páxinas con axustes de lingua diferentes nunha única instalación. Cando este modo está activado, o instalador crea os elementos iniciais do menú para todas as linguas disponibles na distribución.',
'AllowedLang'					=> 'Linguas permitidas',
'AllowedLangDesc'				=> 'Recoméndase seleccionar só o conxunto de linguas que desexa utilizar; doutro xeito, seleccionaranse todas as linguas.',
'AclMode'						=> 'Axustes ACL predeterminados',
'AclModeDesc'					=> '',
'PublicWiki'					=> 'Wiki público (ler para todos, escribir e comentar para os usuarios rexistrados)',
'PrivateWiki'					=> 'Wiki privado (ler, escribir e comentar só para os usuarios rexistrados)',
'Admin'							=> 'Nome do administrador',
'AdminDesc'						=> 'Introduza o nome de usuario do administrador. Este debería ser un <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiName</a> (por exemplo, <code>WikiAdmin</code>).',
'NameAlphanumOnly'				=> 'O nome de usuario debe ter entre %1 e %2 caracteres de lonxitude e usar só caracteres alfanuméricos. Os caracteres en maiúsculas están ben.',
'NameCamelCaseOnly'				=> 'O nome de usuario debe ter entre %1 e %2 caracteres de lonxitude e estar en formato WikiName.',
'Password'						=> 'Contrasinal do administrador',
'PasswordDesc'					=> 'Escolla un contrasinal para o administrador cun mínimo de %1 caracteres.',
'PasswordConfirm'				=> 'Repita o contrasinal:',
'Mail'							=> 'Enderezo de correo do administrador',
'MailDesc'						=> 'Introduza o enderezo de correo do administrador.',
'Base'							=> 'URL base',
'BaseDesc'						=> 'A URL base do seu sitio WackoWiki.  Os nomes das páxinas añádense a ela, así que, se utiliza mod_rewrite, a dirección debe rematar cunha barra oblicua, é dicir,',
'Rewrite'						=> 'Modo Rewrite',
'RewriteDesc'					=> 'O modo Rewrite debe estar activado se utiliza WackoWiki coa reescritura de URL.',
'Enabled'						=> 'Activado:',
'ErrorAdminEmail'				=> 'Introduciu un enderezo de correo non válido!',
'ErrorAdminPasswordMismatch'	=> 'Os contrasinais non coinciden!.',
'ErrorAdminPasswordShort'		=> 'O contrasinal do administrador é demasiado curto! A lonxitude mínima é de %1 caracteres.',
'ModRewriteStatusUnknown'		=> 'O instalador non pode verificar que mod_rewrite esté activado. Non obstante, iso non significa que esté desactivado.',

/*
   Database Config Page
*/
'config-database'				=> 'Configuración da base de datos',
'DbDriver'						=> 'Controlador',
'DbDriverDesc'					=> 'O controlador de base de datos que desexa utilizar.',
'DbSqlMode'						=> 'Modo SQL',
'DbSqlModeDesc'					=> 'O modo SQL que desexa utilizar.',
'DbVendor'						=> 'Fornecedor',
'DbVendorDesc'					=> 'O fornecedor da base de datos que utiliza.',
'DbCharset'						=> 'Conxunto de caracteres',
'DbCharsetDesc'					=> 'O conxunto de caracteres da base de datos que desexa utilizar.',
'DbEngine'						=> 'Motor',
'DbEngineDesc'					=> 'O motor da base de datos que desexa utilizar.',
'DbHost'						=> 'Servidor',
'DbHostDesc'					=> 'O servidor no que se executa o seu servidor de bases de datos, normalmente <code>127.0.0.1</code> ou <code>localhost</code> (é dicir, a mesma máquina na que está o seu sitio WackoWiki).',
'DbPort'						=> 'Porto (opcional)',
'DbPortDesc'					=> 'O número de polo polo que se accede ao seu servidor de bases de datos. Déixeo en branco para usar o número de polo predeterminado.',
'DbName'						=> 'Nome da base de datos',
'DbNameDesc'					=> 'A base de datos que WackoWiki debe usar. Esta base de datos xa debe existir antes de continuar!',
'DbNameSqliteDesc'				=> 'O directorio de datos e o nome de ficheiro que SQLite debe usar para WackoWiki.',
'DbNameSqliteHelp'				=> 'SQLite almacena todos os datos nun único ficheiro.<br><br>O directorio que indique debe poder escribirse polo servidor web durante a instalación.<br><br>Non <strong>debe</strong> ser accesible a través da web.<br><br>O instalador escribirá un ficheiro <code>.htaccess</code> xunto a el, pero se iso falla, alguén pode obter acceso á súa base de datos en bruto.<br>Esto inclúe os datos brutos dos usuarios (enderezos de correo, contrasinais cifrados) así como as páxinas protexidas e outros datos restrinxidos do wiki.<br><br>Considere colocar a base de datos noutro lugar, por exemplo en <code>/var/lib/wackowiki/yourwiki</code>.',
'DbUser'						=> 'Nome de usuario',
'DbUserDesc'					=> 'Nome do usuario que se utiliza para conectarse á súa base de datos.',
'DbPassword'					=> 'Contrasinal',
'DbPasswordDesc'				=> 'Contrasinal do usuario que se utiliza para conectarse á súa base de datos.',
'Prefix'						=> 'Prefixo das táboas',
'PrefixDesc'					=> 'Prefixo de todas as táboas que utiliza WackoWiki. Isto permíte executar varias instalacións de WackoWiki usando a mesma base de datos, configurando cada unha con prefixos de táboas diferentes (por exemplo, wacko_).',
'ErrorNoDbDriverDetected'		=> 'Non se detectou ningún controlador de base de datos; active a extensión mysqli ou pdo_mysql no seu ficheiro php.ini.',
'ErrorNoDbDriverSelected'		=> 'Non se seleccionou ningún controlador de base de datos; escolla un da lista.',
'DeleteTables'					=> 'Desexa eliminar as táboas existentes?',
'DeleteTablesDesc'				=> 'ATENCIÓN! Se continúa con esta opción seleccionada, todos os datos actuales do wiki borraranse da súa base de datos.  Isto non se pode desfacer e terá que restaurar manualmente os datos desde unha copia de seguridade.',
'ConfirmTableDeletion'			=> 'Seguro que desexa eliminar todas as táboas actuales do wiki?',

/*
   Database Installation Page
*/
'install-database'				=> 'Instalación da base de datos',
'TestingConfiguration'			=> 'Probando a configuración',
'TestConnectionString'			=> 'Probando os axustes de conexión á base de datos',
'TestDatabaseExists'			=> 'Comprobando se existe a base de datos que especificou',
'TestDatabaseVersion'			=> 'Comprobando os requisitos de versión mínima da base de datos',
'SqliteFileExtensionError'		=> 'Utilice unha das seguintes extensións de ficheiro: db, sdb, sqlite.',
'SqliteParentUnwritableGroup'	=> 'Non se pode crear o directorio de datos <code>%1</code>, porque o directorio pai <code>%2</code> non é escribible polo servidor web.<br><br>O instalador determine o usuario co que se executa o seu servidor web.<br>Para continuar, faga escribible por ese usuario o directorio <code>%3</code>.<br>Num sistema Unix/Linux faga:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
'SqliteParentUnwritableNogroup'	=> 'Non se pode crear o directorio de datos <code>%1</code>, porque o directorio pai <code>%2</code> non é escribible polo servidor web.<br><br>O instalador non puido determinar o usuario co que se executa o seu servidor web.<br>Para continuar, faga escribible para todos o directorio <code>%3</code> (e para os demais!).<br>Num sistema Unix/Linux faga:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
'SqliteMkdirError'				=> 'Erro ao crear o directorio de datos <code>%1</code>.<br>Comprobe a localización e téntao de novo.',
'SqliteDirUnwritable'			=> 'Non se pode escribir no directorio <code>%1</code>.<br>Cambie os seus permisos para que o servidor web poida escribir nel e téntao de novo.',
'SqliteReadonly'				=> 'O ficheiro <code>%1</code> non é escribible.',
'SqliteCantCreateDb'			=> 'Non se puido crear o ficheiro de base de datos <code>%1</code>.',
'InstallTables'					=> 'Instalando as táboas',
'InstallAborted'				=> 'A instalación detívose por un erro inesperado.',
'ErrorLogoFile'					=> 'Non se puido ler o ficheiro do logotipo %1. Comprobe que o ficheiro existe e que o servidor web o pode ler. A instalación da base de datos continuará sen as dimensiones da imaxe.',
'ErrorDbConnection'				=> 'Houbo un problema cos datos de conexión á base de datos que especificou; volva atrás e compruebe que son correctos.',
'ErrorDatabaseVersion'			=> 'A versión da base de datos é %1, pero require como mínimo a %2.',
'To'							=> 'a',
'AlterTable'					=> 'Modificando a táboa %1',
'InsertRecord'					=> 'Insertando un rexistro na táboa %1',
'RenameTable'					=> 'Renomeando a táboa %1',
'UpdateTable'					=> 'Actualizando a táboa %1',
'InstallDefaultData'			=> 'Engadindo os datos predeterminados',
'InstallPagesBegin'				=> 'Engadindo as páxinas predeterminadas',
'InstallPagesEnd'				=> 'Finalizou a engadida das páxinas predeterminadas',
'InstallSystemAccount'			=> 'Engadindo o usuario <code>System</code>',
'InstallDeletedAccount'			=> 'Engadindo o usuario <code>Deleted</code>',
'InstallAdmin'					=> 'Engadindo o usuario administrador',
'InstallAdminSetting'			=> 'Engadindo as preferencias do usuario administrador',
'InstallAdminGroup'				=> 'Engadindo o grupo de administradores',
'InstallAdminGroupMember'		=> 'Engadindo un membro do grupo de administradores',
'InstallEverybodyGroup'			=> 'Engadindo o grupo de todos',
'InstallModeratorGroup'			=> 'Engadindo o grupo de moderadores',
'InstallReviewerGroup'			=> 'Engadindo o grupo de revisores',
'InstallLogoImage'				=> 'Engadindo a imaxe do logotipo',
'LogoImage'						=> 'Imaxe do logotipo',
'InstallConfigValues'			=> 'Engadindo os valores de configuración',
'ConfigValues'					=> 'Valores de configuración',
'ErrorInsertPage'				=> 'Erro ao inserir a páxina %1',
'ErrorInsertPagePermission'		=> 'Erro ao establecer os permisos da páxina %1',
'ErrorInsertDefaultMenuItem'	=> 'Erro ao establecer a páxina %1 como elemento predeterminado do menú',
'ErrorPageAlreadyExists'		=> 'A páxina %1 xa existe',
'ErrorAlterTable'				=> 'Erro ao modificar a táboa %1',
'ErrorInsertRecord'				=> 'Erro ao inserir un rexistro na táboa %1',
'ErrorRenameTable'				=> 'Erro ao renomear a táboa %1',
'ErrorUpdatingTable'			=> 'Erro ao actualizar a táboa %1',
'CreatingTable'					=> 'Creando a táboa %1',
'CreatingIndex'					=> 'Creando o índice %1',
'CreatingTrigger'				=> 'Creando o gatillo %1',
'ErrorAlreadyExists'			=> '%1 xa existe',
'ErrorCreatingTable'			=> 'Erro ao crear a táboa %1, xa existe?',
'ErrorCreatingIndex'			=> 'Erro ao crear o índice %1, xa existe?',
'ErrorCreatingTrigger'			=> 'Erro ao crear o gatillo %1, xa existe?',
'DeletingTables'				=> 'Eliminando as táboas',
'DeletingTablesEnd'				=> 'Rematada a eliminación das táboas',
'ErrorDeletingTable'			=> 'Erro ao eliminar a táboa %1. A razón máis probable é que a táboa non exista, caso no que pode ignorar este aviso.',
'DeletingTable'					=> 'Eliminando a táboa %1',
'NextStep'						=> 'No próximo paso, o instalador intentará escribir o ficheiro de configuración actualizado, %1.  Asegúrese de que o servidor web ten acceso de escritura ao ficheiro; doutro xeito, terá que editarlo manualmente.  Unha vez máis, consulte  <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> para obter máis detalles.',

/*
   Write Config Page
*/
'write-config'					=> 'Escribir o ficheiro de configuración',
'FinalStep'						=> 'Último paso',
'Writing'						=> 'Escribindo o ficheiro de configuración',
'RemovingWritePrivilege'		=> 'Retirando o permiso de escritura',
'InstallationComplete'			=> 'Instalación completada',
'ThatsAll'						=> 'Xa está todo! Agora pode <a href="%1">ver o seu sitio WackoWiki</a>.',
'SecurityConsiderations'		=> 'Consideracións de seguridade',
'SecurityRisk'					=> 'Aconséllase retirar o acceso de escritura a %1 agora que xa está escrito. Deixar o ficheiro escribible pode ser un risco de seguridade!<br>é dicir, %2',
'RemoveSetupDirectory'			=> 'Debe eliminar o directorio %1 agora que rematou o proceso de instalación.',
'ErrorGivePrivileges'			=> 'Non se puido escribir o ficheiro de configuración %1. Terá que dar acceso de escritura temporal ao seu servidor web, ben ao seu directorio de WackoWiki, ben a un ficheiro baleiro chamado %1<br>%2.<br><br> Non olvide retirar o acceso de escritura máis tarde, é dicir, <br>%3.<br><br>',
'ErrorPrivilegesInstall'		=> 'Se por algunha razón non pode facer isto, terá que copiar o texto de abaixo nun ficheiro novo e gardalo/subirlo como %1 no directorio de WackoWiki. Unha vez feito isto, o seu sitio WackoWiki debería funcionar. Se non, consulte <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>',
'ErrorPrivilegesUpgrade'		=> 'Unha vez feito isto, o seu sitio WackoWiki debería funcionar. Se non, consulte <a href="https://wackowiki.org/doc/Doc/English/Upgrade" target="_blank">WackoWiki:Doc/English/Upgrade</a>',
'WrittenAt'						=> 'escrito o ',
'DontChange'					=> 'non cambie wacko_version manualmente!',
'ConfigDescription'				=> 'descripción detallada: https://wackowiki.org/doc/Doc/English/Configuration',
'TryAgain'						=> 'Téntao de novo',

];
