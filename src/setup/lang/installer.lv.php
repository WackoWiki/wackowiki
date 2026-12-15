<?php
$lang = [

/*
   Language Settings
*/
'LangISO'		=> 'lv',
'LangLocale'	=> 'lv_LV',
'LangName'		=> 'Latviešu',
'LangDir'		=> 'ltr',

/*
   Config Defaults

   localized page tags (no spaces)
*/
'ConfigDefaults'	=> [
	'category_page'		=> 'Kategorija',
	'groups_page'		=> 'Grupas',
	'users_page'		=> 'Lietotāji',
	'tools_page'		=> 'Rīki',

	'search_page'		=> 'Meklēšana',
	'login_page'		=> 'Pieteikšanās',
	'account_page'		=> 'Iestatījumi',
	'registration_page'	=> 'Reģistrācija',
	'password_page'		=> 'Parole',

	'whatsnew_page'		=> 'KasJauns',
	'changes_page'		=> 'PēdējāsIzmaiņas',
	'comments_page'		=> 'NesenKomentētais',
	'index_page'		=> 'LapuRādītājs',

	'random_page'		=> 'NejaušaLapa',
	#'help_page'			=> 'Help',
	#'terms_page'		=> 'Terms',
	#'privacy_page'		=> 'Privacy',
],

/*
   Generic Page Text
*/
'TitleInstallation'				=> 'WackoWiki instalēšana',
'TitleUpdate'					=> 'WackoWiki atjaunināšana',
'Continue'						=> 'Turpināt',
'Back'							=> 'Atpakaļ',
'Recommended'					=> 'ieteicams',
'InvalidAction'					=> 'Nederīga darbība',

/*
   Locking Check
 */
'LockAuthorization'				=> 'Autorizācija',
'LockAuthorizationInfo'			=> 'Lūdzu, ievadiet paroli, ko Jūs saglabājāt failā %1.',
'LockPassword'					=> 'Parole:',
'LockLogin'						=> 'Pieteikties',
'LockPasswordInvalid'			=> 'Nederīga parole.',
'LockedTryLater'				=> 'Šī vietne pašlaik tiek atjaunināta. Lūdzu, mēģiniet vēlāk.',
'EmptyAuthFile'					=> 'Trūkst fails %1 vai tas ir tukšs. Lūdzu, izveidojiet failu un ievadiet tajā paroli.',


/*
   Language Selection Page
*/
'lang'							=> 'Valodas konfigurācija',
'PleaseUpgradeToR6'				=> 'Šķiet, ka Jūs izmantojat vecāku WackoWiki %1 laidienu. Lai atjauninātu uz šo WackoWiki laidienu, vispirms Jums jāatjaunina instalācija uz %2.',
'UpgradeFromWacko'				=> 'Laipni lūdzam WackoWiki! Jūs, šķiet, atjaunināt WackoWiki no %1 uz %2.  Nākamās dažas lapas Jūs pavadīs caur atjaunināšanas procesu.',
'FreshInstall'					=> 'Laipni lūdzam WackoWiki! Jūs esat paredzējis instalēt WackoWiki %1.  Nākamās dažas lapas Jūs pavadīs caur instalēšanas procesu.',
'PleaseBackup'					=> 'Lūdzu, <strong>rezervējiet dublējumu</strong> savas datubāzes, konfigurācijas faila un visu izmainīto failu, piemēram, kuriem ir izmantoti vietējie izstrādes un ielāpi, pirms sākat atjaunināšanas procesu. Tas var Jūs izglābt no lielām nepatīkām.',
'LangDesc'						=> 'Lūdzu, izvēlieties instalēšanas procesa valodu. Šī valoda tiks izmantota arī kā Jūsu WackoWiki instalācijas noklusējuma valoda.',

/*
   System Requirements Page
*/
'version-check'					=> 'Sistēmas prasības',
'PhpVersion'					=> 'PHP versija',
'PhpDetected'					=> 'Detektētais PHP',
'ModRewrite'					=> 'Apache Rewrite paplašinājums (neobligāts)',
'ModRewriteInstalled'			=> 'Rewrite paplašinājums (mod_rewrite) ir instalēts?',
'Database'						=> 'Datubāze',
'PhpExtensions'					=> 'PHP paplašinājumi',
'Permissions'					=> 'Atļaujas',
'ReadyToInstall'				=> 'Gatavi instalēt?',
'Requirements'					=> 'Jūsu serverim jāatbilst zemāk norādītajām prasībām.',
'OK'							=> 'OK',
'Problem'						=> 'Problēma',
'Example'						=> 'Piemērs',
'NotePhpExtensions'				=> '',
'ErrorPhpExtensions'			=> 'Šķiet, ka Jūsu PHP instalācijai trūkst norādīto PHP paplašinājumu, kuri WackoWiki ir nepieciešami.',
'PcreWithoutUtf8'				=> 'PCRE nav kompilēts ar UTF-8 atbalstu.',
'NotePermissions'				=> 'Šis instalētājs mēģinās ierakstīt konfigurācijas datus failā %1, kas atrodas Jūsu WackoWiki direktorijā. Lai tas darbotos, Jums jāpārliecināties, ka tīmekļa serverim ir rakstīšanas piekļuve šim failam.  Ja tas nav iespējams, Jums failu būs jārediģē manuāli (instalētājs Jums norādīs kā).<br><br>Skatiet <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> lai iegūtu sīkāku informāciju.',
'ErrorPermissions'				=> 'Šķiet, ka instalētājs nevar automātiski iestatīt WackoWiki pareizai darbībai nepieciešamās failu atļaujas. Vēlāk instalēšanas procesā Jums tiks lūgts manuāli konfigurēt serverim nepieciešamās failu atļaujas.',
'ErrorMinPhpVersion'			=> 'PHP versijai jābūt lielākai par %1. Šķiet, ka Jūsu serverī darbojas vecāka versija.  Lai WackoWiki pareizi darbotos, Jums jāatjaunina uz jaunāku PHP versiju.',
'Ready'							=> 'Apsveicināti, šķiet, ka Jūsu serveris ir spējīgs darbot WackoWiki. Nākamās dažas lapas Jūs pavadīs caur konfigurācijas procesu.',

/*
   Site Config Page
*/
'config-site'					=> 'Vietnes konfigurācija',
'SiteName'						=> 'Wiki nosaukums',
'SiteNameDesc'					=> 'Lūdzu, ievadiet savas Wiki vietnes nosaukumu.',
'SiteNameDefault'				=> 'MyWikiSite',
'HomePage'						=> 'Sākuma lapa',
'HomePageDesc'					=> 'Ievadiet nosaukumu, kādu vēlaties dot savai sākuma lapai. Šī būs noklusējuma lapa, ko lietotāji redz, apmeklējot Jūsu vietni, un tai jābūt <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiName</a>.',
'HomePageDefault'				=> 'SākumaLapa',
'MultiLang'						=> 'Daudzvalodu režīms',
'MultiLangDesc'					=> 'Daudzvalodu režīms ļauj vienā instalācijā izmantot lapas ar dažādiem valodas iestatījumiem. Kad šis režīms ir ieslēgts, instalētājs izveido sākotnējās izvēlnes vienumus visām izplatījumā pieejamajām valodām.',
'AllowedLang'					=> 'Atļautās valodas',
'AllowedLangDesc'				=> 'Ieteicams izvēlēties tikai tās valodas, kuras vēlaties lietot, pretējā gadījumā tiek izvēlētas visas valodas.',
'AclMode'						=> 'ACL noklusējuma iestatījumi',
'AclModeDesc'					=> '',
'PublicWiki'					=> 'Publiska wiki (lasīšana visiem, rakstīšana un komentēšana reģistrētajiem lietotājiem)',
'PrivateWiki'					=> 'Privāta wiki (lasīšana, rakstīšana un komentēšana tikai reģistrētajiem lietotājiem)',
'Admin'							=> 'Administratora vārds',
'AdminDesc'						=> 'Ievadiet administratora lietotājvārdu. Tam jābūt <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiName</a> formātā (piem., <code>WikiAdmin</code>).',
'NameAlphanumOnly'				=> 'Lietotājvārda garumam jābūt no %1 līdz %2 rakstzīmēm, un tajā drīkst izmantot tikai burtus un ciparus. Lielie burti ir pieļaujami.',
'NameCamelCaseOnly'				=> 'Lietotājvārda garumam jābūt no %1 līdz %2 rakstzīmēm un tas jābūt WikiName formātā.',
'Password'						=> 'Administratora parole',
'PasswordDesc'					=> 'Izvēlieties administratora paroli, kas ir vismaz %1 rakstzīmes garā.',
'PasswordConfirm'				=> 'Atkārtojiet paroli:',
'Mail'							=> 'Administratora e-pasta adrese',
'MailDesc'						=> 'Ievadiet administratora e-pasta adresi.',
'Base'							=> 'Bāzes URL',
'BaseDesc'						=> 'Jūsu WackoWiki vietnes bāzes URL.  Lapu nosaukumi tiek pievienoti tam, tādēļ, ja izmantojat mod_rewrite, adresam jābeidzas ar slīpi priekšu, t. i.',
'Rewrite'						=> 'Pārrakstīšanas režīms',
'RewriteDesc'					=> 'Pārrakstīšanas režīms jāieslēdz, ja izmantojat WackoWiki ar URL pārrakstīšanu.',
'Enabled'						=> 'Ieslēgts:',
'ErrorAdminEmail'				=> 'Jūs esat ievadījis nederīgu e-pasta adresi!',
'ErrorAdminPasswordMismatch'	=> 'Paroles nesakrīt!.',
'ErrorAdminPasswordShort'		=> 'Administratora parole ir pārāk īsa! Minimālais garums ir %1 rakstzīmes.',
'ModRewriteStatusUnknown'		=> 'Instalētājs nevar pārbaudīt, vai mod_rewrite ir ieslēgts. Tomēr tas nenozīmē, ka tas ir izslēgts.',

/*
   Database Config Page
*/
'config-database'				=> 'Datubāzes konfigurācija',
'DbDriver'						=> 'Draiveris',
'DbDriverDesc'					=> 'Datubāzes draiveris, kuru vēlaties izmantot.',
'DbSqlMode'						=> 'SQL režīms',
'DbSqlModeDesc'					=> 'SQL režīms, kuru vēlaties izmantot.',
'DbVendor'						=> 'Piegādātājs',
'DbVendorDesc'					=> 'Datubāzes piegādātājs, kuru izmantojat.',
'DbCharset'						=> 'Rakstzīmju kopums',
'DbCharsetDesc'					=> 'Datubāzes rakstzīmju kopums, kuru vēlaties izmantot.',
'DbEngine'						=> 'Dzinējs',
'DbEngineDesc'					=> 'Datubāzes dzinējs, kuru vēlaties izmantot.',
'DbHost'						=> 'Resursdators',
'DbHostDesc'					=> 'Resursdators, kurā darbojas Jūsu datubāzes serveris, parasti <code>127.0.0.1</code> vai <code>localhost</code> (t. i. tā pati mašīna, kurā atrodas Jūsu WackoWiki vietne).',
'DbPort'						=> 'Ports (neobligāts)',
'DbPortDesc'					=> 'Porta numurs, caur kuru ir pieejams Jūsu datubāzes serveris. Atstājiet tukšu, lai izmantotu noklusējuma porta numuru.',
'DbName'						=> 'Datubāzes nosaukums',
'DbNameDesc'					=> 'Datubāze, ko WackoWiki lietos. Šai datubāzei jau jāeksistē pirms turpināšanas!',
'DbNameSqliteDesc'				=> 'Datu direktorija un faila nosaukums, ko SQLite izmantos WackoWiki.',
'DbNameSqliteHelp'				=> 'SQLite glabā visus datus vienā failā.<br><br>Jums norādītajai direktorijai instalēšanas laikā jābūt pieejama rakstīšanai no tīmekļa servera.<br><br>Tai <strong>nedrīkst</strong> būt pieejama pa tīmekli.<br><br>Instalētājs kopā ar to izveidos <code>.htaccess</code> failu, bet, ja tas neizdodas, kāds var iegūt piekļuvi Jūsu neapstrādātajai datubāzei.<br>Tas ietver neapstrādātus lietotāju datus (e-pasta adreses, haskotās paroles), kā arī aizsargātās lapas un citus ierobežotos datus wiki.<br><br>Apsveriet novietot datubāzi citur, piemēram, <code>/var/lib/wackowiki/yourwiki</code>.',
'DbUser'						=> 'Lietotājvārds',
'DbUserDesc'					=> 'Lietotāja nosaukums, ko izmanto, lai savienotos ar Jūsu datubāzi.',
'DbPassword'					=> 'Parole',
'DbPasswordDesc'				=> 'Lietotāja parole, ko izmanto, lai savienotos ar Jūsu datubāzi.',
'Prefix'						=> 'Tabulu priedēklis',
'PrefixDesc'					=> 'Visu WackoWiki izmantoto tabulu priedēklis. Tas ļauj vienā datubāzē palaist vairākas WackoWiki instalācijas, konfigurējot tām atšķirīgus tabulu priedēkļus (piem., wacko_).',
'ErrorNoDbDriverDetected'		=> 'Neviens datubāzes draiveris netika atklāts, lūdzu, iespējot vai nu mysqli vai pdo_mysql paplašinājumu savā php.ini failā.',
'ErrorNoDbDriverSelected'		=> 'Neviens datubāzes draiveris nav izvēlēts, lūdzu, izvēlieties vienu no saraksta.',
'DeleteTables'					=> 'Dzēst esošās tabulas?',
'DeleteTablesDesc'				=> 'UZMANĪBU! Ja turpināsit ar šo opciju izvēlētu, visi pašreizējie wiki dati tiks izdzēsti no Jūsu datubāzes.  To nevar atsaukt, un Jums būs jāatjaunina dati no dublējuma manuāli.',
'ConfirmTableDeletion'			=> 'Vai tiešām vēlaties dzēst visas pašreizējās wiki tabulas?',

/*
   Database Installation Page
*/
'install-database'				=> 'Datubāzes instalēšana',
'TestingConfiguration'			=> 'Konfigurācijas pārbaude',
'TestConnectionString'			=> 'Datubāzes savienojuma iestatījumu pārbaude',
'TestDatabaseExists'			=> 'Pārbauda, vai Jūsu norādītā datubāze eksistē',
'TestDatabaseVersion'			=> 'Datubāzes minimālās versijas prasību pārbaude',
'SqliteFileExtensionError'		=> 'Lūdzu, izmantojiet kādu no šiem failu paplašinājumiem: db, sdb, sqlite.',
'SqliteParentUnwritableGroup'	=> 'Nevar izveidot datu direktoriju <code>%1</code>, jo vecākā direktorija <code>%2</code> nav pieejama tīmekļa servera rakstīšanai.<br><br>Instalētājs ir noteicis lietotāju, kā Jūsu tīmekļa serveris darbojas.<br>Padariet <code>%3</code> direktoriju tam rakstāmu, lai varētu turpināt.<br>Unix/Linux sistēmā rīkojiet:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
'SqliteParentUnwritableNogroup'	=> 'Nevar izveidot datu direktoriju <code>%1</code>, jo vecākā direktorija <code>%2</code> nav pieejama tīmekļa servera rakstīšanai.<br><br>Instalētājs nevarēja noteikt lietotāju, kā Jūsu tīmekļa serveris darbojas.<br>Padariet <code>%3</code> direktoriju tam rakstāmu (un citiem!), lai varētu turpināt.<br>Unix/Linux sistēmā rīkojiet:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
'SqliteMkdirError'				=> 'Kļūda, izveidojot datu direktoriju <code>%1</code>.<br>Pārbaudiet vietu un mēģiniet vēlreiz.',
'SqliteDirUnwritable'			=> 'Nevar rakstīt direktorijā <code>%1</code>.<br>Mainiet tās atļaujas, lai tīmekļa serveris varētu tajā rakstīt, un mēģiniet vēlreiz.',
'SqliteReadonly'				=> 'Fails <code>%1</code> nav rakstāms.',
'SqliteCantCreateDb'			=> 'Neizdevās izveidot datubāzes failu <code>%1</code>.',
'InstallTables'					=> 'Tabulu instalēšana',
'InstallAborted'				=> 'Instalēšana pārtraukta neparedzētas kļūdas dēļ.',
'ErrorLogoFile'					=> 'Neizdevās nolasīt logotipa failu %1. Pārbaudiet, vai fails pastāv un ir nolasāms tīmekļa serverim. Datubāzes instalēšana turpinās bez attēla izmēriem.',
'ErrorDbConnection'				=> 'Problēma ar Jūsu norādītajiem datubāzes savienojuma datiem, lūdzu, atgriezieties un pārbaudiet, vai tie ir pareizi.',
'ErrorDatabaseVersion'			=> 'Datubāzes versija ir %1, bet nepieciešama vismaz %2.',
'To'							=> 'uz',
'AlterTable'					=> 'Tabulas %1 mainīšana',
'InsertRecord'					=> 'Ieraksta ievietošana tabulā %1',
'RenameTable'					=> 'Tabulas %1 pārsaukšana',
'UpdateTable'					=> 'Tabulas %1 atjaunināšana',
'InstallDefaultData'			=> 'Noklusējuma datu pievienošana',
'InstallPagesBegin'				=> 'Noklusējuma lapu pievienošana',
'InstallPagesEnd'				=> 'Noklusējuma lapu pievienošana pabeigta',
'InstallSystemAccount'			=> '<code>System</code> lietotāja pievienošana',
'InstallDeletedAccount'			=> '<code>Deleted</code> lietotāja pievienošana',
'InstallAdmin'					=> 'Administratora lietotāja pievienošana',
'InstallAdminSetting'			=> 'Administratora lietotāja iestatījumu pievienošana',
'InstallAdminGroup'				=> 'Administratoru grupas pievienošana',
'InstallAdminGroupMember'		=> 'Administratoru grupas dalībnieka pievienošana',
'InstallEverybodyGroup'			=> 'Visu grupas pievienošana',
'InstallModeratorGroup'			=> 'Moderatoru grupas pievienošana',
'InstallReviewerGroup'			=> 'Recenzentu grupas pievienošana',
'InstallLogoImage'				=> 'Logo attēla pievienošana',
'LogoImage'						=> 'Logo attēls',
'InstallConfigValues'			=> 'Konfigurācijas vērtību pievienošana',
'ConfigValues'					=> 'Konfigurācijas vērtības',
'ErrorInsertPage'				=> 'Kļūda, ievietojot lapu %1',
'ErrorInsertPagePermission'		=> 'Kļūda, iestatot atļaujas lapai %1',
'ErrorInsertDefaultMenuItem'	=> 'Kļūda, iestatot lapu %1 par noklusējuma izvēlnes vienumu',
'ErrorPageAlreadyExists'		=> 'Lapa %1 jau pastāv',
'ErrorAlterTable'				=> 'Kļūda, mainot tabulu %1',
'ErrorInsertRecord'				=> 'Kļūda, ievietojot ierakstu tabulā %1',
'ErrorRenameTable'				=> 'Kļūda, pārsaukot tabulu %1',
'ErrorUpdatingTable'			=> 'Kļūda, atjauninot tabulu %1',
'CreatingTable'					=> 'Tabulas %1 izveidošana',
'CreatingIndex'					=> 'Indeksa %1 izveidošana',
'CreatingTrigger'				=> 'Trigera %1 izveidošana',
'ErrorAlreadyExists'			=> '%1 jau pastāv',
'ErrorCreatingTable'			=> 'Kļūda, izveidojot tabulu %1, vai tā jau pastāv?',
'ErrorCreatingIndex'			=> 'Kļūda, izveidojot indeksu %1, vai tas jau pastāv?',
'ErrorCreatingTrigger'			=> 'Kļūda, izveidojot trigeri %1, vai tas jau pastāv?',
'DeletingTables'				=> 'Tabulu dzēšana',
'DeletingTablesEnd'				=> 'Tabulu dzēšana pabeigta',
'ErrorDeletingTable'			=> 'Kļūda, dzēšot tabulu %1. Visbiežākais iemesls ir, ka tabula neeksistē, un šajā gadījumā varat ignorēt šo brīdinājumu.',
'DeletingTable'					=> 'Tabulas %1 dzēšana',
'NextStep'						=> 'Nākamajā solī instalētājs mēģinās ierakstīt atjaunināto konfigurācijas failu %1.  Lūdzu, pārliecinieties, ka tīmekļa serverim ir rakstīšanas piekļuve failam, pretējā gadījumā Jums tas būs jārediģē manuāli.  Vēlreiz skatiet  <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> lai iegūtu sīkāku informāciju.',

/*
   Write Config Page
*/
'write-config'					=> 'Konfigurācijas faila ierakstīšana',
'FinalStep'						=> 'Pēdējais solis',
'Writing'						=> 'Konfigurācijas faila rakstīšana',
'RemovingWritePrivilege'		=> 'Rakstīšanas tiesību noņemšana',
'InstallationComplete'			=> 'Instalēšana pabeigta',
'ThatsAll'						=> 'Tas ir viss! Tagad varat <a href="%1">skatīt savu WackoWiki vietni</a>.',
'SecurityConsiderations'		=> 'Drošības apsvērumi',
'SecurityRisk'					=> 'Jums tiek ieteikts tagad, kad fails ir ierakstīts, noņemt rakstīšanas piekļuvi %1. Faila atļauja rakstīšanai var būt drošības risks!<br>t. i. %2',
'RemoveSetupDirectory'			=> 'Jums tagad jāizdzēš %1 direktorija, kad instalēšanas process ir pabeigts.',
'ErrorGivePrivileges'			=> 'Konfigurācijas failu %1 neizdevās ierakstīt. Jums jāpiešķir savam tīmekļa serverim pagaidu rakstīšanas piekļuvi vai nu Jūsu WackoWiki direktorijai, vai tukšam failam ar nosaukumu %1<br>%2.<br><br> Neaizmirstiet vēlāk noņemt rakstīšanas piekļuvi, t. i. <br>%3.<br><br>',
'ErrorPrivilegesInstall'		=> 'Ja kaut kāda iemesla dēļ Jūs to nevarat izdarīt, Jums ir jākopē šī teksta zemāk uz jaunu failu un jārediģē vai jāaugšupielādē to kā %1 WackoWiki direktorijā. Kad tas ir izdarīts, Jūsu WackoWiki vietnei vajadzētu strādāt. Ja tas nedarbojas, lūdzu, apmeklējiet <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>',
'ErrorPrivilegesUpgrade'		=> 'Kad tas ir izdarīts, Jūsu WackoWiki vietnei vajadzētu strādāt. Ja tas nedarbojas, lūdzu, apmeklējiet <a href="https://wackowiki.org/doc/Doc/English/Upgrade" target="_blank">WackoWiki:Doc/English/Upgrade</a>',
'WrittenAt'						=> 'ierakstīts ',
'DontChange'					=> 'nemāņiet pārmānīt wacko_version manuāli!',
'ConfigDescription'				=> 'detalizēts apraksts: https://wackowiki.org/doc/Doc/English/Configuration',
'TryAgain'						=> 'Mēģināt vēlreiz',

];
