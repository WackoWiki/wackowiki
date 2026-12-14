<?php
$lang = [

/*
   Language Settings
*/
'LangISO'		=> 'ca',
'LangLocale'	=> 'ca_ES',
'LangName'		=> 'Català',
'LangDir'		=> 'ltr',

/*
   Config Defaults

   localized page tags (no spaces)
*/
'ConfigDefaults'	=> [
	'category_page'		=> 'Categoria',
	'groups_page'		=> 'Grups',
	'users_page'		=> 'Usuaris',
	'tools_page'		=> 'Eines',

	'search_page'		=> 'Cerca',
	'login_page'		=> 'Inici de sessió',
	'account_page'		=> 'Configuració',
	'registration_page'	=> 'Registre',
	'password_page'		=> 'Contrasenya',

	'whatsnew_page'		=> 'Novetats',
	'changes_page'		=> 'CanvisRecents',
	'comments_page'		=> 'ComentarisRecents',
	'index_page'		=> 'ÍndexDePàgines',

	'random_page'		=> 'PàginaAleatòria',
	#'help_page'			=> 'Help',
	#'terms_page'		=> 'Terms',
	#'privacy_page'		=> 'Privacy',
],

/*
   Generic Page Text
*/
'TitleInstallation'				=> 'Instal·lació de WackoWiki',
'TitleUpdate'					=> 'Actualització de WackoWiki',
'Continue'						=> 'Continuï',
'Back'							=> 'Enrere',
'Recommended'					=> 'recomanat',
'InvalidAction'					=> 'Acció no vàlida',

/*
   Locking Check
 */
'LockAuthorization'				=> 'Autorització',
'LockAuthorizationInfo'			=> 'Si us plau, introduïu la contrasenya que vostè ha desat al fitxer %1.',
'LockPassword'					=> 'Contrasenya:',
'LockLogin'						=> 'Inici de sessió',
'LockPasswordInvalid'			=> 'Contrasenya no vàlida.',
'LockedTryLater'				=> 'Aquest lloc s\'està actualitzant ara mateix. Si us plau, vostè ha de tornar-ho a provar més tard.',
'EmptyAuthFile'					=> 'El fitxer %1 no existeix o és buit. Si us plau, vostè ha de crear el fitxer i establir-hi una contrasenya.',


/*
   Language Selection Page
*/
'lang'							=> 'Configuració de la llengua',
'PleaseUpgradeToR6'				=> 'Sembla que vostè està executant una versió antiga de WackoWiki %1. Per actualitzar a aquesta versió de WackoWiki, primer vostè ha d\'actualitzar la instal·lació a %2.',
'UpgradeFromWacko'				=> 'Benvingut a WackoWiki! Sembla que vostè està actualitzant des de WackoWiki %1 a %2.  Les properes pàgines li guiaran a través del procés d\'actualització.',
'FreshInstall'					=> 'Benvingut a WackoWiki! Vostè està a punt d\'instal·lar WackoWiki %1.  Les properes pàgines li guiaran a través del procés d\'instal·lació.',
'PleaseBackup'					=> 'Si us plau, abans de començar el procés d\'actualització, vostè ha de fer una <strong>còpia de seguretat</strong> de la vostra base de dades, del fitxer de configuració i de tots els fitxers modificats, com ara els que tenen correccions locals aplicades. Això li pot estalviar un mal cap.',
'LangDesc'						=> 'Si us plau, vostè ha de triar una llengua per al procés d\'instal·lació. Aquesta llengua també s\'utilitzarà com a llengua predeterminada de la vostra instal·lació de WackoWiki.',

/*
   System Requirements Page
*/
'version-check'					=> 'Requisits del sistema',
'PhpVersion'					=> 'Versió de PHP',
'PhpDetected'					=> 'PHP detectat',
'ModRewrite'					=> 'Extensió de reescriptura d\'Apache (opcional)',
'ModRewriteInstalled'			=> 'Extensió de reescriptura (mod_rewrite) instal·lada?',
'Database'						=> 'Base de dades',
'PhpExtensions'					=> 'Extensions de PHP',
'Permissions'					=> 'Permisos',
'ReadyToInstall'				=> 'A punt per instal·lar?',
'Requirements'					=> 'El vostre servidor ha de complir els requisits que s\'indiquen a continuació.',
'OK'							=> 'OK',
'Problem'						=> 'Problema',
'Example'						=> 'Exemple',
'NotePhpExtensions'				=> '',
'ErrorPhpExtensions'			=> 'Sembla que la vostra instal·lació de PHP no conté les extensions de PHP indicades, que són necessàries per a WackoWiki.',
'PcreWithoutUtf8'				=> 'PCRE no s\'ha compilat amb suport per a UTF-8.',
'NotePermissions'				=> 'Aquest instal·lador intentarà escriure les dades de configuració al fitxer %1, situat al vostre directori de WackoWiki. Perquè això funcioni, vostè ha d\'assegurar-vos que el servidor web tingui accés d\'escriptura a aquest fitxer.  Si no ho pot fer, haurà d\'editar el fitxer manualment (l\'instal·lador li indicarà com fer-ho).<br><br>Consulteu <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> per obtenir més informació.',
'ErrorPermissions'				=> 'Sembla que l\'instal·lador no pot establir automàticament els permisos de fitxer necessaris perquè WackoWiki funcioni correctament. Més endavant, durant el procés d\'instal·lació, se li demanarà que configuri manualment els permisos de fitxer necessaris al vostre servidor.',
'ErrorMinPhpVersion'			=> 'La versió de PHP ha de ser superior a %1. Sembla que el vostre servidor executa una versió anterior.  Vostè ha d\'actualitzar a una versió de PHP més recent perquè WackoWiki funcioni correctament.',
'Ready'							=> 'Enhorabona, sembla que el vostre servidor és capaç de fer funcionar WackoWiki. Les properes pàgines li portaran a través del procés de configuració.',

/*
   Site Config Page
*/
'config-site'					=> 'Configuració del lloc',
'SiteName'						=> 'Nom del wiki',
'SiteNameDesc'					=> 'Si us plau, vostè ha d\'introduir el nom del vostre lloc wiki.',
'SiteNameDefault'				=> 'MyWikiSite',
'HomePage'						=> 'Pàgina inicial',
'HomePageDesc'					=> 'Introduïu el nom que vostè desitja per a la pàgina inicial. Aquesta serà la pàgina predeterminada que veuran els usuaris quan visitin el vostre lloc i ha de ser un <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiName</a>.',
'HomePageDefault'				=> 'PàginaInicial',
'MultiLang'						=> 'Mode multilingüe',
'MultiLangDesc'					=> 'El mode multilingüe li permet tenir pàgines amb diferents configuracions de llengua dins d\'una mateixa instal·lació. Quan aquest mode està activat, l\'instal·lador crea els elements inicials del menú per a totes les llengües disponibles a la distribució.',
'AllowedLang'					=> 'Llengües permeses',
'AllowedLangDesc'				=> 'Es recomana seleccionar només el conjunt de llengües que vostè vol utilitzar; en cas contrari, se seleccionen totes les llengües.',
'AclMode'						=> 'Configuració predeterminada de les ACL',
'AclModeDesc'					=> '',
'PublicWiki'					=> 'Wiki pública (lectura per a tothom, escriptura i comentaris per als usuaris registrats)',
'PrivateWiki'					=> 'Wiki privada (lectura, escriptura i comentaris només per als usuaris registrats)',
'Admin'							=> 'Nom de l\'administrador',
'AdminDesc'						=> 'Introduïu el nom d\'usuari de l\'administrador. Hauria de ser un <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiName</a> (p. ex. <code>WikiAdmin</code>).',
'NameAlphanumOnly'				=> 'El nom d\'usuari ha de tenir entre %1 i %2 caràcters i només pot utilitzar caràcters alfanumèrics. Les majúscules estan permeses.',
'NameCamelCaseOnly'				=> 'El nom d\'usuari ha de tenir entre %1 i %2 caràcters i ha de tenir format WikiName.',
'Password'						=> 'Contrasenya de l\'administrador',
'PasswordDesc'					=> 'Vostè ha de triar una contrasenya per a l\'administrador amb un mínim de %1 caràcters.',
'PasswordConfirm'				=> 'Contrasenya de confirmació:',
'Mail'							=> 'Adreça electrònica de l\'administrador',
'MailDesc'						=> 'Vostè ha d\'introduir l\'adreça electrònica de l\'administrador.',
'Base'							=> 'URL base',
'BaseDesc'						=> 'L\'URL base del vostre lloc WackoWiki.  Els noms de les pàgines s\'hi afegeixen al final, de manera que si utilitzeu mod_rewrite l\'adreça ha de terminar amb una barra oblique, és a dir,',
'Rewrite'						=> 'Mode de reescriptura',
'RewriteDesc'					=> 'El mode de reescriptura s\'ha d\'activar si utilitzeu WackoWiki amb reescriptura d\'URL.',
'Enabled'						=> 'Activat:',
'ErrorAdminEmail'				=> 'Vostè ha introduït una adreça electrònica no vàlida!',
'ErrorAdminPasswordMismatch'	=> 'Les contrasenyes no coincideixen!.',
'ErrorAdminPasswordShort'		=> 'La contrasenya de l\'administrador és massa curta! La longitud mínima és de %1 caràcters.',
'ModRewriteStatusUnknown'		=> 'L\'instal·lador no pot verificar que mod_rewrite estigui activat. Tanmateix, això no vol dir que estigui desactivat.',

/*
   Database Config Page
*/
'config-database'				=> 'Configuració de la base de dades',
'DbDriver'						=> 'Controlador',
'DbDriverDesc'					=> 'El controlador de base de dades que vostè vol utilitzar.',
'DbSqlMode'						=> 'Mode SQL',
'DbSqlModeDesc'					=> 'El mode SQL que vostè vol utilitzar.',
'DbVendor'						=> 'Proveïdor',
'DbVendorDesc'					=> 'El proveïdor de la base de dades que vostè utilitza.',
'DbCharset'						=> 'Joc de caràcters',
'DbCharsetDesc'					=> 'El joc de caràcters de la base de dades que vostè vol utilitzar.',
'DbEngine'						=> 'Motor',
'DbEngineDesc'					=> 'El motor de la base de dades que vostè vol utilitzar.',
'DbHost'						=> 'Amfitrió',
'DbHostDesc'					=> 'L\'amfitrió on s\'executa el vostre servidor de bases de dades, normalment <code>127.0.0.1</code> o <code>localhost</code> (és a dir, la mateixa màquina on es troba el vostre lloc WackoWiki).',
'DbPort'						=> 'Port (opcional)',
'DbPortDesc'					=> 'El número de port per mitjà del qual es pot accedir al vostre servidor de bases de dades. Si el deixa en blanc, s\'utilitzarà el número de port predeterminat.',
'DbName'						=> 'Nom de la base de dades',
'DbNameDesc'					=> 'La base de dades que ha d\'utilitzar WackoWiki. Aquesta base de dades ja ha d\'existir abans de continuar!',
'DbNameSqliteDesc'				=> 'El directori de dades i el nom del fitxer que SQLite ha d\'utilitzar per a WackoWiki.',
'DbNameSqliteHelp'				=> 'SQLite emmagatzema totes les dades en un únic fitxer.<br><br>El directori que indiqui ha de ser escrivible pel servidor web durant la instal·lació.<br><br>No hauria de ser <strong>accessible</strong> a través de la web.<br><br>L\'instal·lador hi escriurà un fitxer <code>.htaccess</code>, però si això falla, algú pot obtenir accés a la vostra base de dades en brut.<br>Això inclou les dades brutes dels usuaris (adreces electròniques, contrasenyes amb hash), així com les pàgines protegides i altres dades restringides del wiki.<br><br>Considereu col·locar la base de dades en un altre lloc, per exemple a <code>/var/lib/wackowiki/yourwiki</code>.',
'DbUser'						=> 'Nom d\'usuari',
'DbUserDesc'					=> 'Nom de l\'usuari utilitzat per connectar-se a la vostra base de dades.',
'DbPassword'					=> 'Contrasenya',
'DbPasswordDesc'				=> 'Contrasenya de l\'usuari utilitzat per connectar-se a la vostra base de dades.',
'Prefix'						=> 'Prefix de les taules',
'PrefixDesc'					=> 'Prefix de totes les taules utilitzades per WackoWiki. Això li permet executar diverses instal·lacions de WackoWiki amb la mateixa base de dades configurant-les amb prefixos de taula diferents (p. ex. wacko_).',
'ErrorNoDbDriverDetected'		=> 'No s\'ha detectat cap controlador de base de dades; si us plau, vostè ha d\'activar l\'extensió mysqli o pdo_mysql al fitxer php.ini.',
'ErrorNoDbDriverSelected'		=> 'No s\'ha seleccionat cap controlador de base de dades; si us plau, vostè ha de triar-ne un de la llista.',
'DeleteTables'					=> 'Suprimir les taules existents?',
'DeleteTablesDesc'				=> 'ATENCIÓ! Si continua amb aquesta opció seleccionada, totes les dades actuals del wiki s\'esborraran de la vostra base de dades.  Això no es pot desfer i vostè haurà de restaurar manualment les dades des d\'una còpia de seguretat.',
'ConfirmTableDeletion'			=> 'Segur que vostè vol suprimir totes les taules actuals del wiki?',

/*
   Database Installation Page
*/
'install-database'				=> 'Instal·lació de la base de dades',
'TestingConfiguration'			=> 'Prova de la configuració',
'TestConnectionString'			=> 'Prova dels paràmetres de connexió a la base de dades',
'TestDatabaseExists'			=> 'Comprovació de si existeix la base de dades que vostè ha especificat',
'TestDatabaseVersion'			=> 'Comprovació dels requisits mínims de versió de la base de dades',
'SqliteFileExtensionError'		=> 'Si us plau, vostè ha d\'utilitzar una de les extensions de fitxer següents: db, sdb, sqlite.',
'SqliteParentUnwritableGroup'	=> 'No es pot crear el directori de dades <code>%1</code>, perquè el directori pare <code>%2</code> no és escrivible pel servidor web.<br><br>L\'instal·lador ha determinat l\'usuari amb el qual s\'executa el vostre servidor web.<br>Per continuar, vostè ha de fer que el directori <code>%3</code> sigui escrivible per aquest usuari.<br>En un sistema Unix/Linux, executeu:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
'SqliteParentUnwritableNogroup'	=> 'No es pot crear el directori de dades <code>%1</code>, perquè el directori pare <code>%2</code> no és escrivible pel servidor web.<br><br>L\'instal·lador no ha pogut determinar l\'usuari amb el qual s\'executa el vostre servidor web.<br>Per continuar, vostè ha de fer que el directori <code>%3</code> sigui escrivible per tothom (i per tots els altres!).<br>En un sistema Unix/Linux, executeu:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
'SqliteMkdirError'				=> 'Error en crear el directori de dades <code>%1</code>.<br>Cal comprovar la ubicació i tornar-ho a provar.',
'SqliteDirUnwritable'			=> 'No s\'ha pogut escriure al directori <code>%1</code>.<br>Cal canviar els seus permisos perquè el servidor web hi pugui escriure i tornar-ho a provar.',
'SqliteReadonly'				=> 'El fitxer <code>%1</code> no és escrivible.',
'SqliteCantCreateDb'			=> 'No s\'ha pogut crear el fitxer de base de dades <code>%1</code>.',
'InstallTables'					=> 'Instal·lació de les taules',
'InstallAborted'				=> 'La instal·lació s\'ha aturat a causa d\'un error inesperat.',
'ErrorLogoFile'					=> 'No s\'ha pogut llegir el fitxer del logotip %1. Comproveu que el fitxer existeix i que el servidor web el pot llegir. La instal·lació de la base de dades continuarà sense les dimensions de la imatge.',
'ErrorDbConnection'				=> 'Hi ha hagut un problema amb les dades de connexió a la base de dades que vostè ha especificat; si us plau, vostè ha de tornar enrere i comprovar que són correctes.',
'ErrorDatabaseVersion'			=> 'La versió de la base de dades és %1, però es requereix com a mínim la %2.',
'To'							=> 'a',
'AlterTable'					=> 'Modificant la taula %1',
'InsertRecord'					=> 'Inserint un registre a la taula %1',
'RenameTable'					=> 'Reanomenant la taula %1',
'UpdateTable'					=> 'Actualitzant la taula %1',
'InstallDefaultData'			=> 'Afegint les dades predeterminades',
'InstallPagesBegin'				=> 'Afegint les pàgines predeterminades',
'InstallPagesEnd'				=> 'S\'han acabat d\'afegir les pàgines predeterminades',
'InstallSystemAccount'			=> 'Afegint l\'usuari <code>System</code>',
'InstallDeletedAccount'			=> 'Afegint l\'usuari <code>Deleted</code>',
'InstallAdmin'					=> 'Afegint l\'usuari administrador',
'InstallAdminSetting'			=> 'Afegint les preferències de l\'usuari administrador',
'InstallAdminGroup'				=> 'Afegint el grup d\'administradors',
'InstallAdminGroupMember'		=> 'Afegint un membre del grup d\'administradors',
'InstallEverybodyGroup'			=> 'Afegint el grup de tothom',
'InstallModeratorGroup'			=> 'Afegint el grup de moderadors',
'InstallReviewerGroup'			=> 'Afegint el grup de revisors',
'InstallLogoImage'				=> 'Afegint la imatge del logotip',
'LogoImage'						=> 'Imatge del logotip',
'InstallConfigValues'			=> 'Afegint els valors de configuració',
'ConfigValues'					=> 'Valors de configuració',
'ErrorInsertPage'				=> 'Error en inserir la pàgina %1',
'ErrorInsertPagePermission'		=> 'Error en establir els permisos de la pàgina %1',
'ErrorInsertDefaultMenuItem'	=> 'Error en establir la pàgina %1 com a element predeterminat del menú',
'ErrorPageAlreadyExists'		=> 'La pàgina %1 ja existeix',
'ErrorAlterTable'				=> 'Error en modificar la taula %1',
'ErrorInsertRecord'				=> 'Error en inserir un registre a la taula %1',
'ErrorRenameTable'				=> 'Error en reanomenar la taula %1',
'ErrorUpdatingTable'			=> 'Error en actualitzar la taula %1',
'CreatingTable'					=> 'Creant la taula %1',
'CreatingIndex'					=> 'Creant l\'índex %1',
'CreatingTrigger'				=> 'Creant el disparador %1',
'ErrorAlreadyExists'			=> 'El %1 ja existeix',
'ErrorCreatingTable'			=> 'Error en crear la taula %1, ja existeix?',
'ErrorCreatingIndex'			=> 'Error en crear l\'índex %1, ja existeix?',
'ErrorCreatingTrigger'			=> 'Error en crear el disparador %1, ja existeix?',
'DeletingTables'				=> 'Suprimint les taules',
'DeletingTablesEnd'				=> 'S\'han acabat de suprimir les taules',
'ErrorDeletingTable'			=> 'Error en suprimir la taula %1. El motiu més probable és que la taula no existeixi, i en aquest cas pot ignorar aquest avís.',
'DeletingTable'					=> 'Suprimint la taula %1',
'NextStep'						=> 'En el pas següent, l\'instal·lador intentarà escriure el fitxer de configuració actualitzat, %1.  Asseguri\'s que el servidor web tingui accés d\'escriptura al fitxer; en cas contrari, l\'haurà d\'editar manualment.  Una altra vegada, consulti  <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> per obtenir més informació.',

/*
   Write Config Page
*/
'write-config'					=> 'Escriure el fitxer de configuració',
'FinalStep'						=> 'Pas final',
'Writing'						=> 'S\'està escrivint el fitxer de configuració',
'RemovingWritePrivilege'		=> 'Retirant el permís d\'escriptura',
'InstallationComplete'			=> 'Instal·lació completada',
'ThatsAll'						=> 'Això és tot! Ara ja pot <a href="%1">consultar el seu lloc WackoWiki</a>.',
'SecurityConsiderations'		=> 'Consideracions de seguretat',
'SecurityRisk'					=> 'Se li recomana retirar l\'accés d\'escriptura a %1 un cop ja està escrit. Deixar el fitxer escrivible pot suposar un risc de seguretat!<br>és a dir, %2',
'RemoveSetupDirectory'			=> 'Hauria de suprimir el directori %1 ara que el procés d\'instal·lació s\'ha completat.',
'ErrorGivePrivileges'			=> 'No s\'ha pogut escriure el fitxer de configuració %1. Haurà de donar al vostre servidor web un accés d\'escriptura temporal al vostre directori de WackoWiki o a un fitxer buit anomenat %1<br>%2.<br><br> No oblidi de retirar després l\'accés d\'escriptura, és a dir, <br>%3.<br><br>',
'ErrorPrivilegesInstall'		=> 'Si, per algun motiu, no pot fer-ho, haurà de copiar el text següent en un fitxer nou i desar-lo o pujar-lo com a %1 al directori de WackoWiki. Un cop ho hagi fet, el vostre lloc WackoWiki hauria de funcionar. Si no és així, consulti <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>',
'ErrorPrivilegesUpgrade'		=> 'Un cop ho hagi fet, el vostre lloc WackoWiki hauria de funcionar. Si no és així, consulti <a href="https://wackowiki.org/doc/Doc/English/Upgrade" target="_blank">WackoWiki:Doc/English/Upgrade</a>',
'WrittenAt'						=> 'escrit el ',
'DontChange'					=> 'no canvieu wacko_version manualment!',
'ConfigDescription'				=> 'descripció detallada: https://wackowiki.org/doc/Doc/English/Configuration',
'TryAgain'						=> 'Torna-ho a provar',

];
