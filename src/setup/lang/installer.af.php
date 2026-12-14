<?php
$lang = [

/*
   Language Settings
*/
'LangISO'		=> 'af',
'LangLocale'	=> 'af_ZA',
'LangName'		=> 'Afrikaans',
'LangDir'		=> 'ltr',

/*
   Config Defaults

   localized page tags (no spaces)
*/
'ConfigDefaults'	=> [
	'category_page'		=> 'Kategorie',
	'groups_page'		=> 'Groepe',
	'users_page'		=> 'Gebruikers',
	'tools_page'		=> 'Gereedskap',

	'search_page'		=> 'Soek',
	'login_page'		=> 'Aanmelding',
	'account_page'		=> 'Instellings',
	'registration_page'	=> 'Registrasie',
	'password_page'		=> 'Wagwoord',

	'whatsnew_page'		=> 'WatIsNuut',
	'changes_page'		=> 'OnlangseVeranderinge',
	'comments_page'		=> 'OnlangseKommentare',
	'index_page'		=> 'BladsyIndeks',

	'random_page'		=> 'EwekansigeBladsy',
	#'help_page'			=> 'Help',
	#'terms_page'		=> 'Terms',
	#'privacy_page'		=> 'Privacy',
],

/*
   Generic Page Text
*/
'TitleInstallation'				=> 'WackoWiki-installasie',
'TitleUpdate'					=> 'WackoWiki-opdatering',
'Continue'						=> 'Gaan voort',
'Back'							=> 'Terug',
'Recommended'					=> 'aanbeveel',
'InvalidAction'					=> 'Ongeldige aksie',

/*
   Locking Check
 */
'LockAuthorization'				=> 'Magtiging',
'LockAuthorizationInfo'			=> 'Gaan asseblief die wagwoord in wat u in die lêer %1 gestoor het.',
'LockPassword'					=> 'Wagwoord:',
'LockLogin'						=> 'Meld aan',
'LockPasswordInvalid'			=> 'Ongeldige wagwoord.',
'LockedTryLater'				=> 'Hierdie webwerf word tans opgegradeer. Probeer asseblief later weer.',
'EmptyAuthFile'					=> 'Die %1-lêer ontbreek of is leeg. Skep asseblief die lêer en stel \'n wagwoord daarin.',


/*
   Language Selection Page
*/
'lang'							=> 'Taalkonfigurasie',
'PleaseUpgradeToR6'				=> 'Dit lyk of u \'n ou weergawe van WackoWiki %1 gebruik. Om na hierdie weergawe van WackoWiki op te dateer, moet u eers u installasie na %2 opdateer.',
'UpgradeFromWacko'				=> 'Welkom by WackoWiki! Dit lyk of u opgradering van WackoWiki %1 na %2 is.  Die volgende paar bladsye sal u deur die opgraderingsproses lei.',
'FreshInstall'					=> 'Welkom by WackoWiki! U is op die punt om WackoWiki %1 te installeer.  Die volgende paar bladsye sal u deur die installasieproses lei.',
'PleaseBackup'					=> 'Maak asseblief <strong>\'n back-up</strong> van u databasis, konfigurasielêer en alle gewysigde lêers, soos dié waaraan plaaslike aanpassings en pleisters toegepas is, voordat u die opgraderingsproses begin. Dit kan u \'n groot hoofpyn bespaar.',
'LangDesc'						=> 'Kies asseblief \'n taal vir die installasieproses. Hierdie taal sal ook as die verstektaal van u WackoWiki-installasie gebruik word.',

/*
   System Requirements Page
*/
'version-check'					=> 'Sisteemvereistes',
'PhpVersion'					=> 'PHP-weergawe',
'PhpDetected'					=> 'Bespeurte PHP',
'ModRewrite'					=> 'Apache Rewrite-uitbreiding (Opsioneel)',
'ModRewriteInstalled'			=> 'Is die Rewrite-uitbreiding (mod_rewrite) geïnstalleer?',
'Database'						=> 'Databasis',
'PhpExtensions'					=> 'PHP-uitbreidings',
'Permissions'					=> 'Toestemmings',
'ReadyToInstall'				=> 'Gereed om te installeer?',
'Requirements'					=> 'U bediener moet aan die vereistes hieronder voldoen.',
'OK'							=> 'OK',
'Problem'						=> 'Probleem',
'Example'						=> 'Voorbeeld',
'NotePhpExtensions'				=> '',
'ErrorPhpExtensions'			=> 'U PHP-installasie lyk of die aangeduide PHP-uitbreidings ontbreek, wat deur WackoWiki vereis word.',
'PcreWithoutUtf8'				=> 'PCRE is nie met UTF-8-ondersteuning saamgestel nie.',
'NotePermissions'				=> 'Hierdie installasieprogram sal probeer om die konfigurasiedata na die lêer %1 te skryf, wat in u WackoWiki-gids geleë is. Om dit te laat werk, moet u seker maak dat die webbediener skryftoegang tot daardie lêer het.  As u dit nie kan doen nie, sal u die lêer handmatig moet wysig (die installasieprogram sal u sê hoe).<br><br>Sien <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> vir besonderhede.',
'ErrorPermissions'				=> 'Dit lyk of die installasieprogram nie die vereiste lêertoestemmings outomaties kan instel nie sodat WackoWiki reg werk. Later in die installasieproses sal u gevra word om die vereiste lêertoestemmings op u bediener handmatig te konfigureer.',
'ErrorMinPhpVersion'			=> 'Die PHP-weergawe moet groter as %1 wees. U bediener lyk om \'n vroeër weergawe te gebruik.  U moet na \'n nuwer PHP-weergawe opgraderer sodat WackoWiki reg werk.',
'Ready'							=> 'Gefliklik, dit lyk of u bediener WackoWiki kan laat loop. Die volgende paar bladsye sal u deur die konfigurasieproses lei.',

/*
   Site Config Page
*/
'config-site'					=> 'Webwerfkonfigurasie',
'SiteName'						=> 'Wiki-noem',
'SiteNameDesc'					=> 'Voer asseblief die naam van u Wiki-webwerf in.',
'SiteNameDefault'				=> 'MyWikiSite',
'HomePage'						=> 'Tuisblad',
'HomePageDesc'					=> 'Voer die naam in wat u vir u tuisblad wil hê. Dit sal die verstekbladsy wees wat gebruikers sien wanneer hulle u webwerf besoek, en dit moet \'n <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiName</a> wees.',
'HomePageDefault'				=> 'Tuisblad',
'MultiLang'						=> 'Meertalige modus',
'MultiLangDesc'					=> 'Meertalige modus laat u toe om binne een installasie bladsye met verskillende taalinstellings te hê. Wanneer hierdie modus geaktiveer is, skep die installasieprogram beginmenuitems vir alle tale wat in die verspreiding beskikbaar is.',
'AllowedLang'					=> 'Toegestane tale',
'AllowedLangDesc'				=> 'Dit word aanbeveel om net die stel tale te kies wat u wil gebruik, anders word alle tale gekies.',
'AclMode'						=> 'Verstek-ACL-instellings',
'AclModeDesc'					=> '',
'PublicWiki'					=> 'Openbare wiki (lees vir almal, skryf en kommentaar vir geregistreerde gebruikers)',
'PrivateWiki'					=> 'Private wiki (lees, skryf en kommentaar slegs vir geregistreerde gebruikers)',
'Admin'							=> 'Admin-noem',
'AdminDesc'						=> 'Voer die admin se gebruikersnaam in. Dit moet \'n <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiName</a> wees (bv. <code>WikiAdmin</code>).',
'NameAlphanumOnly'				=> 'Gebruikersnaam moet tussen %1 en %2 karakters lank wees en slegs alfanumeriese karakters gebruik. Hoofletterkarakters is reg.',
'NameCamelCaseOnly'				=> 'Gebruikersnaam moet tussen %1 en %2 karakters lank wees en in WikiName-formaat wees.',
'Password'						=> 'Admin-wagwoord',
'PasswordDesc'					=> 'Kies \'n wagwoord vir die admin met minstens %1 karakters.',
'PasswordConfirm'				=> 'Herhaal wagwoord:',
'Mail'							=> 'Admin se e-posadres',
'MailDesc'						=> 'Voer die admin se e-posadres in.',
'Base'							=> 'Basis-URL',
'BaseDesc'						=> 'U WackoWiki-webwerf se basis-URL.  Bladsyname word daaraan bygevoeg, dus as u mod_rewrite gebruik, moet die adres met \'n skuins streep eindig, d.w.z.',
'Rewrite'						=> 'Rewrite-modus',
'RewriteDesc'					=> 'Rewrite-modus moet geaktiveer wees as u WackoWiki met URL-omskrywing gebruik.',
'Enabled'						=> 'Geaktiveer:',
'ErrorAdminEmail'				=> 'U het \'n ongeldige e-posadres ingevoer!',
'ErrorAdminPasswordMismatch'	=> 'Die wagwoorde stem nie ooreen nie!.',
'ErrorAdminPasswordShort'		=> 'Die admin-wagwoord is te kort! Die minimum lengte is %1 karakters.',
'ModRewriteStatusUnknown'		=> 'Die installasieprogram kan nie bevestig dat mod_rewrite geaktiveer is nie. Dit beteken egter nie dat dit afgeskakel is nie.',

/*
   Database Config Page
*/
'config-database'				=> 'Databasiskonfigurasie',
'DbDriver'						=> 'Bestuurder',
'DbDriverDesc'					=> 'Die databasisbestuurder wat u wil gebruik.',
'DbSqlMode'						=> 'SQL-modus',
'DbSqlModeDesc'					=> 'Die SQL-modus wat u wil gebruik.',
'DbVendor'						=> 'Verskaffer',
'DbVendorDesc'					=> 'Die databasisverskaffer wat u gebruik.',
'DbCharset'						=> 'Karakterstel',
'DbCharsetDesc'					=> 'Die karakterstel van die databasis wat u wil gebruik.',
'DbEngine'						=> 'Enjin',
'DbEngineDesc'					=> 'Die databasisenjin wat u wil gebruik.',
'DbHost'						=> 'Gasheer',
'DbHostDesc'					=> 'Die gasheer waarop u databasisbediener loop, gewoonlik <code>127.0.0.1</code> of <code>localhost</code> (d.w.z. dieselfde masjien waarop u WackoWiki-webwerf is).',
'DbPort'						=> 'Poort (Opsioneel)',
'DbPortDesc'					=> 'Die poortnommer waardeur u databasisbediener bereikbaar is. Los dit leeg om die verstekpoortnommer te gebruik.',
'DbName'						=> 'Databasisnaam',
'DbNameDesc'					=> 'Die databasis wat WackoWiki moet gebruik. Hierdie databasis moet reeds bestaan voordat u voortgaan!',
'DbNameSqliteDesc'				=> 'Die datagids en lêernaam wat SQLite vir WackoWiki moet gebruik.',
'DbNameSqliteHelp'				=> 'SQLite berg alle data in \'n enkele lêer.<br><br>Die gids wat u verskaf moet deur die webbediener geskryf kan word tydens die installasie.<br><br>Dit moet <strong>nie</strong> via die web toeganklik wees nie.<br><br>Die installasieprogram sal \'n <code>.htaccess</code>-lêer daarmee skryf, maar as dit misluk, kan iemand toegang tot u ruwe databasis kry.<br>Dit sluit ruwe gebruikersdata (e-posadresse, gehashte wagwoorde) sowel as beskermde bladsye en ander beperkte data op die wiki in.<br><br>Oorweeg om die databasis heeltemal elders te plaas, byvoorbeeld in <code>/var/lib/wackowiki/yourwiki</code>.',
'DbUser'						=> 'Gebruikersnaam',
'DbUserDesc'					=> 'Naam van die gebruiker wat gebruik word om aan u databasis te koppel.',
'DbPassword'					=> 'Wagwoord',
'DbPasswordDesc'				=> 'Wagwoord van die gebruiker wat gebruik word om aan u databasis te koppel.',
'Prefix'						=> 'Tabelprefix',
'PrefixDesc'					=> 'Voorvoegsel van alle tabelle wat deur WackoWiki gebruik word. Dit laat u toe om meerdere WackoWiki-installasies met dieselfde databasis te laat loop deur hulle te konfigureer om verskillende tabelvoorvoegsels te gebruik (bv. wacko_).',
'ErrorNoDbDriverDetected'		=> 'Geen databasisbestuurder is opgespoor nie, activeer asseblief óf die mysqli- óf die pdo_mysql-uitbreiding in u php.ini-lêer.',
'ErrorNoDbDriverSelected'		=> 'Geen databasisbestuurder is gekies nie, kies asseblief een uit die lys.',
'DeleteTables'					=> 'Bestaande tabelle skrap?',
'DeleteTablesDesc'				=> 'LET OP! As u voortgaan met hierdie opsie gekies, word alle huidige wiki-data uit u databasis gewis.  Dit kan nie ongedaan gemaak word nie, en u sal die data handmatig uit \'n back-up moet herstel.',
'ConfirmTableDeletion'			=> 'Is u seker dat u alle huidige wikitabelle wil skrap?',

/*
   Database Installation Page
*/
'install-database'				=> 'Databasisinstallasie',
'TestingConfiguration'			=> 'Toetskonfigurasie',
'TestConnectionString'			=> 'Toets die databasisverbindingsinstellings',
'TestDatabaseExists'			=> 'Kontroleer of die databasis wat u gespesifiseer het bestaan',
'TestDatabaseVersion'			=> 'Kontroleer die minimumvereistes vir die databasisweergawe',
'SqliteFileExtensionError'		=> 'Gebruik asseblief een van die volgende lêeruitbreidings db, sdb, sqlite.',
'SqliteParentUnwritableGroup'	=> 'Kan nie die datagids <code>%1</code> skep nie, omdat die ouergids <code>%2</code> nie deur die webbediener geskryf kan word nie.<br><br>Die installasieprogram het bepaal onder watter gebruiker u webbediener loop.<br>Maak die <code>%3</code>-gids daarvoor skryfbaar om voort te gaan.<br>Op \'n Unix/Linux-stelsel doen:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
'SqliteParentUnwritableNogroup'	=> 'Kan nie die datagids <code>%1</code> skep nie, omdat die ouergids <code>%2</code> nie deur die webbediener geskryf kan word nie.<br><br>Die installasieprogram kon nie bepaal onder watter gebruiker u webbediener loop nie.<br>Maak die <code>%3</code>-gids globaal daarvoor skryfbaar (en vir andere!) om voort te gaan.<br>Op \'n Unix/Linux-stelsel doen:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
'SqliteMkdirError'				=> 'Fout met die skepping van die datagids <code>%1</code>.<br>Kontroleer die ligging en probeer weer.',
'SqliteDirUnwritable'			=> 'Kan nie na die gids <code>%1</code> skryf nie.<br>Verander die toestemmings sodat die webbediener daarin kan skryf, en probeer weer.',
'SqliteReadonly'				=> 'Die lêer <code>%1</code> is nie skryfbaar nie.',
'SqliteCantCreateDb'			=> 'Kon nie die databasislêer <code>%1</code> skep nie.',
'InstallTables'					=> 'Installeer tabelle',
'InstallAborted'				=> 'Installasie is gestop weens \'n onverwagte fout.',
'ErrorLogoFile'					=> 'Kon nie die logolêer %1 lees nie. Kontroleer dat die lêer bestaan en deur die webbediener leesbaar is. Die databasisinstallasie sal sonder afbeeldingsafmetings voortgaan.',
'ErrorDbConnection'				=> 'Daar was \'n probleem met die databasisverbindingsbesonderhede wat u gespesifiseer het, gaan terug en kontroleer dat hulle korrek is.',
'ErrorDatabaseVersion'			=> 'Die databasisweergawe is %1, maar vereis minstens %2.',
'To'							=> 'na',
'AlterTable'					=> 'Wysig %1-tabel',
'InsertRecord'					=> 'Voeg rekord in %1-tabel in',
'RenameTable'					=> 'Hernoem %1-tabel',
'UpdateTable'					=> 'Dateer %1-tabel op',
'InstallDefaultData'			=> 'Voeg verstekdata by',
'InstallPagesBegin'				=> 'Voeg verstekbladsye by',
'InstallPagesEnd'				=> 'Klaar met die byvoeging van verstekbladsye',
'InstallSystemAccount'			=> 'Voeg <code>System</code>-gebruiker by',
'InstallDeletedAccount'			=> 'Voeg <code>Deleted</code>-gebruiker by',
'InstallAdmin'					=> 'Voeg admin-gebruiker by',
'InstallAdminSetting'			=> 'Voeg admin-gebruikervoorkeure by',
'InstallAdminGroup'				=> 'Voeg adminsgroep by',
'InstallAdminGroupMember'		=> 'Voeg lid van adminsgroep by',
'InstallEverybodyGroup'			=> 'Voeg almal-groep by',
'InstallModeratorGroup'			=> 'Voeg moderatorgroep by',
'InstallReviewerGroup'			=> 'Voeg beoordelaarsgroep by',
'InstallLogoImage'				=> 'Voeg logobeeld by',
'LogoImage'						=> 'Logobeeld',
'InstallConfigValues'			=> 'Voeg konfigurasiewaardes by',
'ConfigValues'					=> 'Konfigurasiewaardes',
'ErrorInsertPage'				=> 'Fout met die invoeging van %1-bladsy',
'ErrorInsertPagePermission'		=> 'Fout met die instelling van toestemming vir %1-bladsy',
'ErrorInsertDefaultMenuItem'	=> 'Fout met die instelling van bladsy %1 as verstekmenu-item',
'ErrorPageAlreadyExists'		=> 'Die %1-bladsy bestaan reeds',
'ErrorAlterTable'				=> 'Fout met die wysiging van %1-tabel',
'ErrorInsertRecord'				=> 'Fout met die invoeging van \'n rekord in %1-tabel',
'ErrorRenameTable'				=> 'Fout met die hernoeming van %1-tabel',
'ErrorUpdatingTable'			=> 'Fout met die opdatering van %1-tabel',
'CreatingTable'					=> 'Skep %1-tabel',
'CreatingIndex'					=> 'Skep %1-indeks',
'CreatingTrigger'				=> 'Skep %1-treër',
'ErrorAlreadyExists'			=> 'Die %1 bestaan reeds',
'ErrorCreatingTable'			=> 'Fout met die skepping van %1-tabel, bestaan dit reeds?',
'ErrorCreatingIndex'			=> 'Fout met die skepping van %1-indeks, bestaan dit reeds?',
'ErrorCreatingTrigger'			=> 'Fout met die skepping van %1-treër, bestaan dit reeds?',
'DeletingTables'				=> 'Verwyder tabelle',
'DeletingTablesEnd'				=> 'Klaar met die verwydering van tabelle',
'ErrorDeletingTable'			=> 'Fout met die verwydering van %1-tabel. Die waarskynlikste rede is dat die tabel nie bestaan nie, in welke geval u hierdie waarskuwing kan ignoreer.',
'DeletingTable'					=> 'Verwyder %1-tabel',
'NextStep'						=> 'In die volgende stap sal die installasieprogram probeer om die opgedateerde konfigurasielêer, %1, te skryf.  Maak asseblief seker dat die webbediener skryftoegang tot die lêer het, of u sal dit handmatig moet wysig.  Sien weer <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> vir besonderhede.',

/*
   Write Config Page
*/
'write-config'					=> 'Skryf konfigurasielêer',
'FinalStep'						=> 'Laaste stap',
'Writing'						=> 'Skryf konfigurasielêer',
'RemovingWritePrivilege'		=> 'Verwyder skryftoestemming',
'InstallationComplete'			=> 'Installasie voltooi',
'ThatsAll'						=> 'Dis is alles! U kan nou <a href="%1">u WackoWiki-webwerf besoek</a>.',
'SecurityConsiderations'		=> 'Veiligheidsoorwegings',
'SecurityRisk'					=> 'Dit word aanbeveel om skryftoegang tot %1 te verwyder nou dat dit geskryf is. Die lêer skryfbaar te laat, kan \'n veiligheidsrisiko wees!<br>d.w.z. %2',
'RemoveSetupDirectory'			=> 'U moet die %1-gids verwyder nou dat die installasieproses voltooi is.',
'ErrorGivePrivileges'			=> 'Die konfigurasielêer %1 kon nie geskryf word nie. U sal tydelike skryftoegang aan óf u WackoWiki-gids, óf \'n leë lêer genaamd %1<br>%2.<br><br> moet gee. Moenie vergeet om later weer skryftoegang te verwyder nie, d.w.z., <br>%3.<br><br>',
'ErrorPrivilegesInstall'		=> 'As u om enige rede nie dit kan doen nie, sal u die teks hieronder moet kopieer na \'n nuwe lêer en dit as %1 in die WackoWiki-gids stoor/oplai. Sodra u dit gedoen het, behoort u WackoWiki-webwerf te werk. Indien nie, besoek asseblief <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>',
'ErrorPrivilegesUpgrade'		=> 'Sodra u dit gedoen het, behoort u WackoWiki-webwerf te werk. Indien nie, besoek asseblief <a href="https://wackowiki.org/doc/Doc/English/Upgrade" target="_blank">WackoWiki:Doc/English/Upgrade</a>',
'WrittenAt'						=> 'geskryf op ',
'DontChange'					=> 'moenie wacko_version handmatig verander nie!',
'ConfigDescription'				=> 'gedetailleerde beskrywing: https://wackowiki.org/doc/Doc/English/Configuration',
'TryAgain'						=> 'Probeer weer',

];
