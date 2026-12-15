<?php
$lang = [

/*
   Language Settings
*/
'LangISO'		=> 'eu',
'LangLocale'	=> 'eu_ES',
'LangName'		=> 'Euskara',
'LangDir'		=> 'ltr',

/*
   Config Defaults

   localized page tags (no spaces)
*/
'ConfigDefaults'	=> [
	'category_page'		=> 'Kategoria',
	'groups_page'		=> 'Taldeak',
	'users_page'		=> 'Erabiltzaileak',
	'tools_page'		=> 'Tresnak',

	'search_page'		=> 'Bilatu',
	'login_page'		=> 'Saioa',
	'account_page'		=> 'Kontoa',
	'registration_page'	=> 'Erregistroa',
	'password_page'		=> 'Pasahitza',

	'whatsnew_page'		=> 'ZerBerri',
	'changes_page'		=> 'AzkenAldaketak',
	'comments_page'		=> 'AzkenIruzkinak',
	'index_page'		=> 'OrrialdeAurkibidea',

	'random_page'		=> 'AusartakoOrrialdea',
	#'help_page'			=> 'Help',
	#'terms_page'		=> 'Terms',
	#'privacy_page'		=> 'Privacy',
],

/*
   Generic Page Text
*/
'TitleInstallation'				=> 'WackoWiki instalazioa',
'TitleUpdate'					=> 'WackoWiki eguneraketa',
'Continue'						=> 'Jarraitu',
'Back'							=> 'Atzera',
'Recommended'					=> 'gomendatua',
'InvalidAction'					=> 'Ekintza baliogabea',

/*
   Locking Check
 */
'LockAuthorization'				=> 'Baimena',
'LockAuthorizationInfo'			=> 'Mesedez, sartu %1 fitxategian gorde duzuen pasahitza.',
'LockPassword'					=> 'Pasahitza:',
'LockLogin'						=> 'Saioa',
'LockPasswordInvalid'			=> 'Pasahitz okerra.',
'LockedTryLater'				=> 'Gune hau eguneratzen ari da une honetan. Mesedez, saiatu berriro geroago.',
'EmptyAuthFile'					=> '%1 fitxategia falta da edo hutsik dago. Mesedez, sortu fitxategia eta ezarri pasahitz bat fitxategian.',


/*
   Language Selection Page
*/
'lang'							=> 'Hizkuntza konfigurazioa',
'PleaseUpgradeToR6'				=> 'Badirudi WackoWiki %1 bertsio zaharra erabiltzen ari zaitela. WackoWiki honen bertsiora eguneratzeko, lehenik zure instalazioa %2 bertsiora eguneratu behar duzue.',
'UpgradeFromWacko'				=> 'Ongi etorri WackoWiki-ra! Badirudi WackoWiki %1 bertsiotik %2 bertsiora eguneratzen ari zaitela. Hurrengo orrialdeek eguneraketa prozesuan zehar gidatuko zaituzte.',
'FreshInstall'					=> 'Ongi etorri WackoWiki-ra! WackoWiki %1 instalatzen hasi zara. Hurrengo orrialdeek instalazio prozesuan zehar gidatuko zaituzte.',
'PleaseBackup'					=> 'Mesedez, egin <strong>backup</strong> zure datu-baseari, konfigurazio fitxategiari eta aldatu diren fitxategi guztiei (adibidez, lokalako aldaketa edo adabakiak aplikatu dituztenei) eguneraketa prozesua hasi aurretik. Honek arazo handi bat sazihusten dizu.',
'LangDesc'						=> 'Mesedez, aukeratu instalazio prozesuaren hizkuntza. Hizkuntza hau zure WackoWiki instalazioaren hizkuntza lehenetsia izango da ere.',

/*
   System Requirements Page
*/
'version-check'					=> 'Sistema eskakizunak',
'PhpVersion'					=> 'PHP bertsioa',
'PhpDetected'					=> 'Detektatutako PHP',
'ModRewrite'					=> 'Apache Rewrite hedapena (aukerakoa)',
'ModRewriteInstalled'			=> 'Rewrite hedapena (mod_rewrite) instalatuta dago?',
'Database'						=> 'Datu-basea',
'PhpExtensions'					=> 'PHP hedapenak',
'Permissions'					=> 'Baimenak',
'ReadyToInstall'				=> 'Prest instalatzeko?',
'Requirements'					=> 'Zure zerbitzariak behean zerrendatutako eskakizunak bete behar ditu.',
'OK'							=> 'OK',
'Problem'						=> 'Arazoa',
'Example'						=> 'Adibidea',
'NotePhpExtensions'				=> '',
'ErrorPhpExtensions'			=> 'Badirudi zure PHP instalazioak WackoWiki-k beharrezkoak diren PHP hedapenak falta dituztela.',
'PcreWithoutUtf8'				=> 'PCRE ez da UTF-8 laguntzarekin konpilatu.',
'NotePermissions'				=> 'Instalatzaile honek konfigurazioaren datuak %1 fitxategian idatzi saiatuko da, zein zure WackoWiki direktorioan dagoen. Honek funtzionatzeko, web zerbitzariak fitxategi horrek idatzeko baimena duela ziurtatu behar duzue. Hori egin ezin dezutezue, fitxategia eskuz editatu behar duzue (instalatzaileak nola egin adieraziko dizue).<br><br>Ikusi <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> xehetasunak ikusteko.',
'ErrorPermissions'				=> 'Badirudi instalatzaileak ezin duela automatikoki ezarri WackoWikiak ondo funtzionatzeko beharrezkoak diren fitxategi baimenak. Instalazio prozesuaren ondoren eskuz konfiguratuko dituzue zure zerbitzarian beharrezkoak diren fitxategi baimenak.',
'ErrorMinPhpVersion'			=> 'PHP bertsioa %1 baino handiagoa izan behar da. Badirudi zure zerbitzariak bertsio zahar bat exekutatzen duela. PHP bertsio berriagoara eguneratu behar duzue WackoWikiak ondo funtzionatzeko.',
'Ready'							=> 'Zorionak, badirudi zure zerbitzariak WackoWiki exekutatzeko gai dela. Hurrengo orrialdeek konfigurazio prozesuan zehar gidatuko zaituzte.',

/*
   Site Config Page
*/
'config-site'					=> 'Gune konfigurazioa',
'SiteName'						=> 'Wiki izena',
'SiteNameDesc'					=> 'Mesedez, sartu zure Wiki gunearen izena.',
'SiteNameDefault'				=> 'MyWikiSite',
'HomePage'						=> 'Hasierako orrialdea',
'HomePageDesc'					=> 'Sartu zure hasierako orrialdeak izena izan nahi duzuna. Hori izango da erabiltzaileek zure gunera etorritzean ikusiko duten orrialde lehenetsia eta <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiName</a> izan behar du.',
'HomePageDefault'				=> 'HomePage',
'MultiLang'						=> 'Hizkuntza anitzeko modua',
'MultiLangDesc'					=> 'Hizkuntza anitzeko moduak instalazio bakarrean hizkuntza ezberdineko ezarpenak dituzten orrialdeak izatea ahalbidetzen dizu. Modu hau gaituta dagoenean, instalatzaileak banaketan eskuragarri dauden hizkuntza guztietarako hasierako menu elementuak sortzen ditu.',
'AllowedLang'					=> 'Baimendutako hizkuntzak',
'AllowedLangDesc'				=> 'Gomendatzen da erabili nahi duzuen hizkuntza multzoa baino ezaguna aukeratzea, bestela hizkuntza guztiak hautatu egiten dira.',
'AclMode'						=> 'ACL lehenetsi ezarrerak',
'AclModeDesc'					=> '',
'PublicWiki'					=> 'Wiki publikoa (irakurri guztientzat, idatzi eta iruzkin egin erregistratutako erabiltzaileentzat)',
'PrivateWiki'					=> 'Wiki pribatua (irakurri, idatzi eta iruzkin egin soilik erregistratutako erabiltzaileentzat)',
'Admin'							=> 'Administratzailearen izena',
'AdminDesc'						=> 'Sartu administratzailearen erabiltzaile izena. Hau <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiName</a> izan behar du (adib. <code>WikiAdmin</code>).',
'NameAlphanumOnly'				=> 'Erabiltzaile izenak %1 eta %2 karaktere artekoa izan behar du eta karaktere alfanumerikoak baino ez ditu izan behar. Maiuskulak onartzen dira.',
'NameCamelCaseOnly'				=> 'Erabiltzaile izenak %1 eta %2 karaktere artekoa izan behar du eta WikiName formatuan egon behar du.',
'Password'						=> 'Administratzailearen pasahitza',
'PasswordDesc'					=> 'Aukeratu administratzailearen pasahitz bat gutxienez %1 karaktere dituztena.',
'PasswordConfirm'				=> 'Errepikatu pasahitza:',
'Mail'							=> 'Administratzailearen helbide elektronikoa',
'MailDesc'						=> 'Sartu administratzailearen helbide elektronikoa.',
'Base'							=> 'Oinarrizko URL',
'BaseDesc'						=> 'Zure WackoWiki gunearen oinarrizko URL-a.  Orrialde izenak honen atzera gehitzen dira, beraz mod_rewrite erabiltzen baduzue, helbideak alde baten \'/\' bat amaitu behar du, hau da.',
'Rewrite'						=> 'Rewrite modua',
'RewriteDesc'					=> 'URL berridatzekin erabiltzen baduzue WackoWiki, Rewrite modua gaituta izan behar du.',
'Enabled'						=> 'Gaituta:',
'ErrorAdminEmail'				=> 'Helbide elektroniko baliogabea sartu duzue!',
'ErrorAdminPasswordMismatch'	=> 'Pasahitzak ez datoz bat!.',
'ErrorAdminPasswordShort'		=> 'Administratzailearen pasahitza zu too laburra da! Gutxienezko luzera %1 karaktere da.',
'ModRewriteStatusUnknown'		=> 'Instalatzaileak ezin du egiaztatu mod_rewrite gaituta dagoela. Hala ere, honek ez du esan nahi gaituta ez dagoela.',

/*
   Database Config Page
*/
'config-database'				=> 'Datu-base konfigurazioa',
'DbDriver'						=> 'Driverra',
'DbDriverDesc'					=> 'Erabili nahi duzuen datu-baseko driverra.',
'DbSqlMode'						=> 'SQL modua',
'DbSqlModeDesc'					=> 'Erabili nahi duzuen SQL modua.',
'DbVendor'						=> 'Hornitzailea',
'DbVendorDesc'					=> 'Erabiltzen duzuen datu-baseko hornitzailea.',
'DbCharset'						=> 'Karaktere multzoa',
'DbCharsetDesc'					=> 'Erabili nahi duzuen datu-baseko karaktere multzoa.',
'DbEngine'						=> 'Motorra',
'DbEngineDesc'					=> 'Erabili nahi duzuen datu-baseko motorra.',
'DbHost'						=> 'Ostalaria',
'DbHostDesc'					=> 'Zure datu-base zerbitzaria exekutatzen den ostalaria, normalean <code>127.0.0.1</code> edo <code>localhost</code> (hau da, zure WackoWiki guneara dagoen makina bera).',
'DbPort'						=> 'Portua (aukerakoa)',
'DbPortDesc'					=> 'Zure datu-base zerbitzaria zein portutik atzitzen den portu zenbakia. Utzi hutsik portu zenbaki lehenetsia erabilitzeko.',
'DbName'						=> 'Datu-basearen izena',
'DbNameDesc'					=> 'WackoWikiak erabili behar duen datu-basea. Datu-base honek lehenago existitu behar du jarraitu aurretik!',
'DbNameSqliteDesc'				=> 'Datu direktorioa eta fitxategi izena, zeinak SQLitek WackoWikiak erabili behar dituen.',
'DbNameSqliteHelp'				=> 'SQLitek datu guztiak fitxategi bakarrean gorde ditu.<br><br>Ematen duzuen direktorioa web zerbitzariak instalazioan zehar idazteko moduan izan behar du.<br><br><strong>Ez</strong> da webaren bidez eskuragarri izan behar.<br><br>Instalatzaileak <code>.htaccess</code> fitxategi bat idatziko du horrekin batera, baina hori hutsik egiteak zure datu-basearen datu gordinetara sarbidea ematen diezaie norbaiti.<br>Horrek barne hartzen ditu erabiltzaileen datu gordinak (helbide elektronikoak, pasahitzen hashak) eta wikian babestutako orrialdeak eta beste datu mugatuak ere.<br><br>Considera dezu datu-basea beste leku batean jartzea, adibidez <code>/var/lib/wackowiki/yourwiki</code> direktorioan.',
'DbUser'						=> 'Erabiltzaile izena',
'DbUserDesc'					=> 'Zure datu-baseara konektatzeko erabiltzen den erabiltzailearen izena.',
'DbPassword'					=> 'Pasahitza',
'DbPasswordDesc'				=> 'Zure datu-baseara konektatzeko erabiltzen den erabiltzailearen pasahitza.',
'Prefix'						=> 'Taula aurrezene',
'PrefixDesc'					=> 'WackoWikiak erabiltzen dituen taula guztien aurrezena. Honek datu-base berak erabiliz WackoWiki instalazio anitz exekutatzea ahalbidetzen dizu, aurrezen desberdinak erabiliz konfiguratuz (adib. wacko_).',
'ErrorNoDbDriverDetected'		=> 'Datu-baseko driverrik detektatu ez da; mesedez, gaitatu mysqli edo pdo_mysql hedapena zure php.ini fitxategian.',
'ErrorNoDbDriverSelected'		=> 'Datu-baseko driverrik hautatu ez da; mesedez, aukeratu bat zerrendatik.',
'DeleteTables'					=> 'Oraindik existitzen diren taulak ezabatu?',
'DeleteTablesDesc'				=> 'KONTU! Aukera hau hautatuta jarraitzen baduzue, uneko wiki datu guztiak zure datu-basean ezabatuko dira.  Hau ezin da desegin, eta datuak backup batetik eskuz berrezkuratu behar izango dituzue.',
'ConfirmTableDeletion'			=> 'Ziurtuta zauzue uneko wiki taula guztiak ezabatu nahi dituzula?',

/*
   Database Installation Page
*/
'install-database'				=> 'Datu-basearen instalazioa',
'TestingConfiguration'			=> 'Konfigurazioa probatzen',
'TestConnectionString'			=> 'Datu-base konexioaren ezarpenak probatzen',
'TestDatabaseExists'			=> 'Zehaztun datu-basea existitzen den egiaztatzen',
'TestDatabaseVersion'			=> 'Datu-basearen gutxienezko bertsio eskakizunak egiaztatzen',
'SqliteFileExtensionError'		=> 'Mesedez, erabili ondorengo fitxategi hedapenetako bat: db, sdb, sqlite.',
'SqliteParentUnwritableGroup'	=> 'Ezin da datu direktorioa <code>%1</code> sortu, zeren guraso direktorioa <code>%2</code> web zerbitzariak idazteko moduan ez dagoelako.<br><br>Instalatzaileak zure web zerbitzaria erabiltzaile gisa zein erabiltzen duen determinatu du.<br>Eman <code>%3</code> direktorioari idazteko baimena jarraitzeko.<br>Unix/Linux sisteman egin hau:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
'SqliteParentUnwritableNogroup'	=> 'Ezin da datu direktorioa <code>%1</code> sortu, zeren guraso direktorioa <code>%2</code> web zerbitzariak idazteko moduan ez dagoelako.<br><br>Instalatzaileak ezin izan du zure web zerbitzaria erabiltzaile gisa zein erabiltzen duen determinatu.<br>Eman <code>%3</code> direktorioari globalki idazteko baimena (eta beste batzuek ere!) jarraitzeko.<br>Unix/Linux sisteman egin hau:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
'SqliteMkdirError'				=> 'Errorea datu direktorioa <code>%1</code> sortzen.<br>Ikusi kokapena eta saiatu berriro.',
'SqliteDirUnwritable'			=> 'Ezin da <code>%1</code> direktorioan idatzi.<br>Aldatu bere baimenak web zerbitzariak idazteko aukera izan dezan, eta saiatu berriro.',
'SqliteReadonly'				=> '<code>%1</code> fitxategia ez da idatzeko moduan.',
'SqliteCantCreateDb'			=> 'Ezin izan da datu-base fitxategia <code>%1</code> sortu.',
'InstallTables'					=> 'Taulak instalatzen',
'InstallAborted'				=> 'Instalazioa gelditu da ustegabeatzako errore baten ondorioz.',
'ErrorLogoFile'					=> 'Ezin izan da %1 logo fitxategia irakurri. Ziurtatu fitxategia existitzen dela eta web zerbitzariak irakurri dezazela. Datu-basearen instalazioa irudiaren neurriak gabe jarraituko da.',
'ErrorDbConnection'				=> 'Arazo bat izan da zehaztun datu-base konexioaren xehetasunekin; mesedez, atzera itzuli eta zuzenak direla egiaztatu.',
'ErrorDatabaseVersion'			=> 'Datu-basearen bertsioa %1 da, baina gutxienez %2 behar du.',
'To'							=> 'honera',
'AlterTable'					=> '%1 taula aldatzen',
'InsertRecord'					=> 'Erregistroa %1 taulan txertatzen',
'RenameTable'					=> '%1 taula berrizendatzen',
'UpdateTable'					=> '%1 taula eguneratzen',
'InstallDefaultData'			=> 'Lehenetsitako datuak gehitzen',
'InstallPagesBegin'				=> 'Lehenetsitako orrialdeak gehitzen',
'InstallPagesEnd'				=> 'Lehenetsitako orrialdeak gehitzea amaitu da',
'InstallSystemAccount'			=> '<code>System</code> erabiltzailea gehitzen',
'InstallDeletedAccount'			=> '<code>Deleted</code> erabiltzailea gehitzen',
'InstallAdmin'					=> 'Administratzaile erabiltzailea gehitzen',
'InstallAdminSetting'			=> 'Administratzaile erabiltzailearen hobespenak gehitzen',
'InstallAdminGroup'				=> 'Administratzaileen taldea gehitzen',
'InstallAdminGroupMember'		=> 'Administratzaileen taldeko kidea gehitzen',
'InstallEverybodyGroup'			=> 'Denen taldea gehitzen',
'InstallModeratorGroup'			=> 'Moderatzaile taldea gehitzen',
'InstallReviewerGroup'			=> 'Berrikusle taldea gehitzen',
'InstallLogoImage'				=> 'Logo irudia gehitzen',
'LogoImage'						=> 'Logo irudia',
'InstallConfigValues'			=> 'Konfigurazio balioak gehitzen',
'ConfigValues'					=> 'Konfigurazio balioak',
'ErrorInsertPage'				=> 'Errorea %1 orrialdea txertatzen',
'ErrorInsertPagePermission'		=> 'Errorea %1 orrialdearen baimena ezartzen',
'ErrorInsertDefaultMenuItem'	=> 'Errorea %1 orrialdea menu elementu lehenetsizatzean',
'ErrorPageAlreadyExists'		=> '%1 orrialdea jada existitzen da',
'ErrorAlterTable'				=> 'Errorea %1 taula aldatzen',
'ErrorInsertRecord'				=> 'Errorea erregistroa %1 taulan txertatzen',
'ErrorRenameTable'				=> 'Errorea %1 taula berrizendatzen',
'ErrorUpdatingTable'			=> 'Errorea %1 taula eguneratzen',
'CreatingTable'					=> '%1 taula sortzen',
'CreatingIndex'					=> '%1 indizea sortzen',
'CreatingTrigger'				=> '%1 abiarazlea sortzen',
'ErrorAlreadyExists'			=> '%1 jada existitzen da',
'ErrorCreatingTable'			=> 'Errorea %1 taula sortzen, jada existitzen al da?',
'ErrorCreatingIndex'			=> 'Errorea %1 indizea sortzen, jada existitzen al da?',
'ErrorCreatingTrigger'			=> 'Errorea %1 abiarazlea sortzen, jada existitzen al da?',
'DeletingTables'				=> 'Taulak ezabatzen',
'DeletingTablesEnd'				=> 'Taulak ezabatzea amaitu da',
'ErrorDeletingTable'			=> 'Errorea %1 taula ezabatzen. Arrazo probableena da taula ez existitzea; hori kasu honetan, oharraren azpian utzi dezakezu.',
'DeletingTable'					=> '%1 taula ezabatzen',
'NextStep'						=> 'Hurrengo urratsuan, instalatzaileak eguneratutako konfigurazio fitxategia, %1, idatzi saiatuko da.  Ziurtatu web zerbitzariak fitxategi horrek idatzeko baimena duela, bestela eskuz editatu behar duzue.  Berriro, ikusi  <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> xehetasunak ikusteko.',

/*
   Write Config Page
*/
'write-config'					=> 'Konfigurazio fitxategia idatzi',
'FinalStep'						=> 'Azken urratsa',
'Writing'						=> 'Konfigurazio fitxategia idatzitzen',
'RemovingWritePrivilege'		=> 'Idatzeko baimena kentzen',
'InstallationComplete'			=> 'Instalazioa amaitu da',
'ThatsAll'						=> 'Hori da guztia! Orain <a href="%1">zure WackoWiki gunea ikusi dezakezue</a>.',
'SecurityConsiderations'		=> 'Segurtasun kontuak',
'SecurityRisk'					=> 'Gomendatzen dizue %1 fitxategiaren idatzeko baimena kentzea, idatzi dagoeneko. Fitxategiak idatzeko moduan uzteak segurtasun arriskua izan dezake!<br>hau da, %2',
'RemoveSetupDirectory'			=> '%1 direktorioa ezabatu behar duzue, instalazio prozesua amaitu dagoeneko.',
'ErrorGivePrivileges'			=> 'Ezin izan da konfigurazio fitxategia %1 idatzi. Zure web zerbitzariari behin-behineko idatzeko baimena eman beharkiozu zure WackoWiki direktorioari edo %1<br>%2 izeneko hutsik dagoen fitxategi bati.<br><br> Ez ahaztu gero idatzeko baimena berriro kentzea, hau da, <br>%3.<br><br>',
'ErrorPrivilegesInstall'		=> 'Edota, edozeragatik, hori egin dezakezue ez baduzue, hurrengo testua fitxategi berri batean kopiatu eta %1 gisa WackoWiki direktorioan gorde/igo beharkiozue. Hori egin ondoren, zure WackoWiki gunea funtzionatuko du. Ez bad funtzionatzen, mesedez, bisita ezazu <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>',
'ErrorPrivilegesUpgrade'		=> 'Hori egin ondoren, zure WackoWiki gunea funtzionatuko du. Ez bad funtzionatzen, mesedez, bisita ezazu <a href="https://wackowiki.org/doc/Doc/English/Upgrade" target="_blank">WackoWiki:Doc/English/Upgrade</a>',
'WrittenAt'						=> 'hemen idatzia ',
'DontChange'					=> 'ez aldatu wacko_version eskuz!',
'ConfigDescription'				=> 'xehetasunak: https://wackowiki.org/doc/Doc/English/Configuration',
'TryAgain'						=> 'Saiatu berriro',

];
