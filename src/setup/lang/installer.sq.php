<?php
$lang = [

/*
   Language Settings
*/
'LangISO'		=> 'sq',
'LangLocale'	=> 'sq_AL',
'LangName'		=> 'Shqip',
'LangDir'		=> 'ltr',

/*
   Config Defaults

   localized page tags (no spaces)
*/
'ConfigDefaults'	=> [
	'category_page'		=> 'Kategoria',
	'groups_page'		=> 'Grupet',
	'users_page'		=> 'Përdoruesit',
	'tools_page'		=> 'Veglat',

	'search_page'		=> 'Kërkimi',
	'login_page'		=> 'Hyrja',
	'account_page'		=> 'Cilësimet',
	'registration_page'	=> 'Regjistrimi',
	'password_page'		=> 'Fjalëkalimi',

	'whatsnew_page'		=> 'ÇfarëKaTëRi',
	'changes_page'		=> 'NdryshimetEFundme',
	'comments_page'		=> 'KomentuarSëFundmi',
	'index_page'		=> 'IndeksiFaqeve',

	'random_page'		=> 'FaqeERastësishme',
	#'help_page'			=> 'Help',
	#'terms_page'		=> 'Terms',
	#'privacy_page'		=> 'Privacy',
],

/*
   Generic Page Text
*/
'TitleInstallation'				=> 'Instalimi i WackoWiki',
'TitleUpdate'					=> 'Përditësimi i WackoWiki',
'Continue'						=> 'Vazhdo',
'Back'							=> 'Prapa',
'Recommended'					=> 'i rekomanduar',
'InvalidAction'					=> 'Veprim i pavlefshëm',

/*
   Locking Check
 */
'LockAuthorization'				=> 'Autorizimi',
'LockAuthorizationInfo'			=> 'Ju lutemi shkruani fjalëkalimin që ruajtë në skedarin %1.',
'LockPassword'					=> 'Fjalëkalimi:',
'LockLogin'						=> 'Hyrni',
'LockPasswordInvalid'			=> 'Fjalëkalim i pavlefshëm.',
'LockedTryLater'				=> 'Kjo faqe po përditësohet aktualisht. Ju lutemi provoni përsëri më vonë.',
'EmptyAuthFile'					=> 'Skedari %1 mungon ose është bosh. Ju lutemi krijoni skedarin dhe vendosni një fjalëkalim në të.',


/*
   Language Selection Page
*/
'lang'							=> 'Konfigurimi i gjuhës',
'PleaseUpgradeToR6'				=> 'Duket se po përdorni një version të vjetër të WackoWiki %1. Për të përditësuar në këtë version të WackoWiki, duhet të përditësoni së pari instalimin tuaj në %2.',
'UpgradeFromWacko'				=> 'Mirë se vini te WackoWiki! Duket se po përditësoni nga WackoWiki %1 në %2.  Faqet e ardhshme do t\'ju udhëheqin gjatë procesit të përditësimit.',
'FreshInstall'					=> 'Mirë se vini te WackoWiki! Po instaloni WackoWiki %1.  Faqet e ardhshme do t\'ju udhëheqin gjatë procesit të instalimit.',
'PleaseBackup'					=> 'Ju lutemi, <strong>rezervoni</strong> bazën e të dhënave, skedarin e konfigurimit dhe të gjitha skedarët e ndryshuar, si ata që kanë modifike dhe arnime lokale të aplikuar, përpara se të filloni procesin e përditësimit. Kjo mund t\'ju shpëtojë nga një problem i madh.',
'LangDesc'						=> 'Ju lutemi zgjidhni një gjuhë për procesin e instalimit. Kjo gjuhë do të përdoret edhe si gjuha parazgjedhëse e instalimit tuaj të WackoWiki.',

/*
   System Requirements Page
*/
'version-check'					=> 'Kërkesat e sistemit',
'PhpVersion'					=> 'Versioni i PHP',
'PhpDetected'					=> 'PHP i zbuluar',
'ModRewrite'					=> 'Shtesa Apache Rewrite (opsional)',
'ModRewriteInstalled'			=> 'A është instaluar shtesa Rewrite (mod_rewrite)?',
'Database'						=> 'Baza e të dhënave',
'PhpExtensions'					=> 'Zgjerimet e PHP',
'Permissions'					=> 'Lejet',
'ReadyToInstall'				=> 'Gati të instaloni?',
'Requirements'					=> 'Serveri juaj duhet të plotësojë kërkesat e mëposhtme.',
'OK'							=> 'OK',
'Problem'						=> 'Problemi',
'Example'						=> 'Shembulli',
'NotePhpExtensions'				=> '',
'ErrorPhpExtensions'			=> 'Duket se instalimi juaj i PHP mungon zgjerimet e PHP të shënuara, të cilat kërkohen nga WackoWiki.',
'PcreWithoutUtf8'				=> 'PCRE nuk është përpiluar me mbështetje për UTF-8.',
'NotePermissions'				=> 'Ky instalues do të përpiqet të shkruajë të dhënat e konfigurimit në skedarin %1, i cili ndodhet në direktorinë tuaj të WackoWiki. Për ta bërë këtë të funksionojë, duhet të siguroheni se serveri web ka qasje shkrimi në atë skedar.  Nëse nuk mund ta bëni këtë, do të duhet ta editoni skedarin manualisht (instaluesi do t\'ju thotë si).<br><br>Shihni <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> për detajet.',
'ErrorPermissions'				=> 'Duket se instaluesi nuk mund të caktojë automatikisht lejet e nevojshme të skedarëve për WackoWiki të funksionojë siç duhet. Më vonë në procesin e instalimit do t\'ju kërkohet të konfiguroni manualisht lejet e nevojshme të skedarëve në serverin tuaj.',
'ErrorMinPhpVersion'			=> 'Versioni i PHP duhet të jetë më i madh se %1. Serveri juaj duket se po përdor një version më të vjetër.  Duhet të përditësoni në një version më të ri të PHP që WackoWiki të funksionojë siç duhet.',
'Ready'							=> 'Urime, duket se serveri juaj është i aftë të përdorë WackoWiki. Faqet e ardhshme do t\'ju çojnë nëpër procesin e konfigurimit.',

/*
   Site Config Page
*/
'config-site'					=> 'Konfigurimi i faqes',
'SiteName'						=> 'Emri i wikisë',
'SiteNameDesc'					=> 'Ju lutemi shkruani emrin e faqes suaj wiki.',
'SiteNameDefault'				=> 'MyWikiSite',
'HomePage'						=> 'Faqja kryesore',
'HomePageDesc'					=> 'Shkruani emrin që dëshironi ta ketë faqja juaj kryesore. Kjo do të jetë faqja parazgjedhëse që përdoruesit do të shohin kur të vizitojnë faqen tuaj dhe duhet të jetë një <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiName</a>.',
'HomePageDefault'				=> 'HomePage',
'MultiLang'						=> 'Mënyra shumëgjuhëshe',
'MultiLangDesc'					=> 'Mënyra shumëgjuhëshe ju lejon të keni faqe me cilësime të ndryshme gjuhe brenda një instalimi të vetëm. Kur kjo mënyrë është aktive, instaluesi krijon artikujt fillestarë të menysë për të gjitha gjuhët e disponueshme në shpërndarjen.',
'AllowedLang'					=> 'Gjuhët e lejuara',
'AllowedLangDesc'				=> 'Rekomandohet të zgjidhni vetëm grupin e gjuhëve që dëshironi të përdorni, përndryshe zgjidhen të gjitha gjuhët.',
'AclMode'						=> 'Cilësimet parazgjedhëse të ACL-ve',
'AclModeDesc'					=> '',
'PublicWiki'					=> 'Wiki publike (lexim për të gjithë, shkrim dhe commenting për përdoruesit e regjistruar)',
'PrivateWiki'					=> 'Wiki private (lexim, shkrim dhe commenting vetëm për përdoruesit e regjistruar)',
'Admin'							=> 'Emri i administratorit',
'AdminDesc'						=> 'Shkruani emrin tërdorues të administratorit. Ky duhet të jetë një <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiName</a> (p.sh. <code>WikiAdmin</code>).',
'NameAlphanumOnly'				=> 'Emri tërdorues duhet të jetë midis %1 dhe %2 karaktere dhe të përdorë vetëm karaktere alfanumerike. Karakteret me shkronja të mëdha janë të pranueshme.',
'NameCamelCaseOnly'				=> 'Emri tërdorues duhet të jetë midis %1 dhe %2 karaktere dhe në formatin WikiName.',
'Password'						=> 'Fjalëkalimi i administratorit',
'PasswordDesc'					=> 'Zgjidhni një fjalëkalim për administratorin me minimumi %1 karaktere.',
'PasswordConfirm'				=> 'Përsëritni fjalëkalimin:',
'Mail'							=> 'Adresa e email-it të administratorit',
'MailDesc'						=> 'Shkruani adresën e email-it të administratorit.',
'Base'							=> 'URL bazë',
'BaseDesc'						=> 'URL bazë e faqes tuaj WackoWiki.  Emrat e faqeve shtohen në të, ndaj nëse përdorni mod_rewrite adresa duhet të përfundojë me një vijë të përparme, pra',
'Rewrite'						=> 'Mënyra e ri-shkruarjes',
'RewriteDesc'					=> 'Mënyra e ri-shkruarjes duhet të jetë aktive nëse e përdorni WackoWiki me rishkrimin e URL-ve.',
'Enabled'						=> 'Aktivizuar:',
'ErrorAdminEmail'				=> 'Ju keni shkruar një adresë email-i të pavlefshme!',
'ErrorAdminPasswordMismatch'	=> 'Fjalëkalimet nuk përputhen!.',
'ErrorAdminPasswordShort'		=> 'Fjalëkalimi i administratorit është shumë i shkurtër! Gjatësia minimale është %1 karaktere.',
'ModRewriteStatusUnknown'		=> 'Instaluesi nuk mund të verifikojë nëse mod_rewrite është aktiv. Megjithatë, kjo nuk do të thotë se është i çaktivizuar.',

/*
   Database Config Page
*/
'config-database'				=> 'Konfigurimi i bazës së të dhënave',
'DbDriver'						=> 'Driveri',
'DbDriverDesc'					=> 'Driveri i bazës së të dhënave që dëshironi të përdorni.',
'DbSqlMode'						=> 'Mënyra SQL',
'DbSqlModeDesc'					=> 'Mënyra SQL që dëshironi të përdorni.',
'DbVendor'						=> 'Furnitori',
'DbVendorDesc'					=> 'Furnitori i bazës së të dhënave që përdorni.',
'DbCharset'						=> 'Seti i shkronjave',
'DbCharsetDesc'					=> 'Seti i shkronjave të bazës së të dhënave që dëshironi të përdorni.',
'DbEngine'						=> 'Motori',
'DbEngineDesc'					=> 'Motori i bazës së të dhënave që dëshironi të përdorni.',
'DbHost'						=> 'Hosti',
'DbHostDesc'					=> 'Hosti ku përdor serveri juaj i bazës së të dhënave, zakonisht <code>127.0.0.1</code> ose <code>localhost</code> (d.m.th. e njëjta makinë ku ndodhet faqja juaj WackoWiki).',
'DbPort'						=> 'Porta (opsional)',
'DbPortDesc'					=> 'Numri i portës përmes të cilit është i qasshëm serveri juaj i bazës së të dhënave. Lëreni bosh për të përdorur numrin e parazgjedhës të portës.',
'DbName'						=> 'Emri i bazës së të dhënave',
'DbNameDesc'					=> 'Baza e të dhënave që duhet të përdorë WackoWiki. Kjo bazë të dhënash duhet të ekzistojë tashmë përpara se të vazhdoni!',
'DbNameSqliteDesc'				=> 'Direktoria e të dhënave dhe emri i skedarit që SQLite duhet të përdorë për WackoWiki.',
'DbNameSqliteHelp'				=> 'SQLite ruajt të gjitha të dhënat në një skedar të vetëm.<br><br>Direktoria që jepni duhet të jetë e shkruarshme nga serveri web gjatë instalimit.<br><br>Ajo <strong>nuk</strong> duhet të jetë e qasshme përmes web-it.<br><br>Instaluesi do të shkruajë një skedar <code>.htaccess</code> bashkë me të, por nëse kjo dështon dikush mund të fitojë qasje te baza juaj e papërpunuar e të dhënave.<br>Kjo përfshin të dhënat e papërpunuara të përdoruesve (adresat e email-it, fjalëkalimet e hash-uar) si dhe faqet e mbrojtura dhe të dhëna të tjera të kufizuara në wiki.<br><br>Mendoni ta vendosni bazën e të dhënave diku tjetër, për shembull në <code>/var/lib/wackowiki/yourwiki</code>.',
'DbUser'						=> 'Emri i përdoruesit',
'DbUserDesc'					=> 'Emri i përdoruesit që përdoret për t\'u lidhur me bazën tuaj të dhënave.',
'DbPassword'					=> 'Fjalëkalimi',
'DbPasswordDesc'				=> 'Fjalëkalimi i përdoruesit që përdoret për t\'u lidhur me bazën tuaj të dhënave.',
'Prefix'						=> 'Prefiksi i tabelave',
'PrefixDesc'					=> 'Prefiksi i të gjitha tabelave që përdor WackoWiki. Kjo ju lejon të ekzekutoni disa instalime të WackoWiki duke përdorur të njëjtën bazë të dhënave, duke i konfiguruar të përdorin prefikse të ndryshme tabelash (p.sh. wacko_).',
'ErrorNoDbDriverDetected'		=> 'Nuk u zbulit asnjë driver i bazës së të dhënave, ju lutemi aktivizoni zgjerimin mysqli ose pdo_mysql në skedarin php.ini.',
'ErrorNoDbDriverSelected'		=> 'Nuk është zgjedhur asnjë driver i bazës së të dhënave, ju lutemi zgjidhni një nga lista.',
'DeleteTables'					=> 'Të fshihen tabelat ekzistuese?',
'DeleteTablesDesc'				=> 'KUJDES! Nëse vazhdoni me këtë opsion të zgjedhur, të gjitha të dhënat aktuale të wikisë do të fshihen nga baza juaj e të dhënave.  Kjo nuk mund të zhbërthehet dhe do të duhet t\'i riktheni manualisht të dhënat nga një kopje rezerve.',
'ConfirmTableDeletion'			=> 'Jeni të sigurt që doni të fshini të gjitha tabelat aktuale të wikisë?',

/*
   Database Installation Page
*/
'install-database'				=> 'Instalimi i bazës së të dhënave',
'TestingConfiguration'			=> 'Testimi i konfigurimit',
'TestConnectionString'			=> 'Testimi i cilësimeve të lidhjes me bazën e të dhënave',
'TestDatabaseExists'			=> 'Kontrolli nëse ekziston baza e të dhënave që specifikuat',
'TestDatabaseVersion'			=> 'Kontrolli i kërkesave për versionin minimal të bazës së të dhënave',
'SqliteFileExtensionError'		=> 'Ju lutemi përdorni një nga zgjerimet e skedarëve të mëposhtme db, sdb, sqlite.',
'SqliteParentUnwritableGroup'	=> 'Nuk mund të krijohet direktoria e të dhënave <code>%1</code>, sepse direktoria prindëse <code>%2</code> nuk është e shkruarshme nga serveri web.<br><br>Instaluesi ka përcaktuar përdoruesin si të cilit po funksionon serveri juaj web.<br>Bëjni të shkruarshme për të direktorinë <code>%3</code> për të vazhduar.<br>Në një sistem Unix/Linux bëni:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
'SqliteParentUnwritableNogroup'	=> 'Nuk mund të krijohet direktoria e të dhënave <code>%1</code>, sepse direktoria prindëse <code>%2</code> nuk është e shkruarshme nga serveri web.<br><br>Instaluesi nuk arriti të përcaktojë përdoruesin si të cilit po funksionon serveri juaj web.<br>Bëjni të shkruarshme nga të gjithë për të direktorinë <code>%3</code> (dhe të tjerët!) për të vazhduar.<br>Në një sistem Unix/Linux bëni:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
'SqliteMkdirError'				=> 'Gabim gjatë krijimit të direktorisë së të dhënave <code>%1</code>.<br>Kontrolloni vendndëshkrimin dhe provoni përsëri.',
'SqliteDirUnwritable'			=> 'Nuk mund të shkruhet në direktorinë <code>%1</code>.<br>Ndryshoni lejet e saj që serveri web të mundë t\'i shkruasë, dhe provoni përsëri.',
'SqliteReadonly'				=> 'Skedari <code>%1</code> nuk është i shkruarshëm.',
'SqliteCantCreateDb'			=> 'Nuk mund të krijohej skedari i bazës së të dhënave <code>%1</code>.',
'InstallTables'					=> 'Instalimi i tabelave',
'InstallAborted'				=> 'Instalimi u ndal për shkak të një gabimi të papritur.',
'ErrorLogoFile'					=> 'Nuk mund të lexohej skedari i logos %1. Kontrolloni që skedari ekziston dhe lexohet nga serveri web. Instalimi i bazës së të dhënave do të vazhdojë pa përmasat e imazhit.',
'ErrorDbConnection'				=> 'Patëm problem me detajet e lidhjes me bazën e të dhënave që specifikuat, ju lutemi kthehuni dhe kontrolloni nëse janë të sakta.',
'ErrorDatabaseVersion'			=> 'Versioni i bazës së të dhënave është %1, por kërkon të paktën %2.',
'To'							=> 'deri te',
'AlterTable'					=> 'Ndryshimi i tabelës %1',
'InsertRecord'					=> 'Futja e regjistrit në tabelën %1',
'RenameTable'					=> 'Riemërtimi i tabelës %1',
'UpdateTable'					=> 'Përditësimi i tabelës %1',
'InstallDefaultData'			=> 'Shtimi i të dhënave parazgjedhëse',
'InstallPagesBegin'				=> 'Shtimi i faqeve parazgjedhëse',
'InstallPagesEnd'				=> 'Shtimi i faqeve parazgjedhëse përfundoi',
'InstallSystemAccount'			=> 'Shtimi i përdoruesit <code>System</code>',
'InstallDeletedAccount'			=> 'Shtimi i përdoruesit <code>Deleted</code>',
'InstallAdmin'					=> 'Shtimi i përdoruesit administrator',
'InstallAdminSetting'			=> 'Shtimi i preferencave të përdoruesit administrator',
'InstallAdminGroup'				=> 'Shtimi i grupit të administratorëve',
'InstallAdminGroupMember'		=> 'Shtimi i anëtarit të grupit të administratorëve',
'InstallEverybodyGroup'			=> 'Shtimi i grupit të të gjithëve',
'InstallModeratorGroup'			=> 'Shtimi i grupit të moderatorëve',
'InstallReviewerGroup'			=> 'Shtimi i grupit të rishikuesve',
'InstallLogoImage'				=> 'Shtimi i logos',
'LogoImage'						=> 'Imazhi i logos',
'InstallConfigValues'			=> 'Shtimi i vlerave të konfigurimit',
'ConfigValues'					=> 'Vlerët e konfigurimit',
'ErrorInsertPage'				=> 'Gabim gjatë futjes së faqes %1',
'ErrorInsertPagePermission'		=> 'Gabim gjatë caktimit të lejeve për faqen %1',
'ErrorInsertDefaultMenuItem'	=> 'Gabim gjatë caktimit të faqes %1 si artikull parazgjedhës të menysë',
'ErrorPageAlreadyExists'		=> 'Faqja %1 ekziston tashmë',
'ErrorAlterTable'				=> 'Gabim gjatë ndryshimit të tabelës %1',
'ErrorInsertRecord'				=> 'Gabim gjatë futjes së regjistrit në tabelën %1',
'ErrorRenameTable'				=> 'Gabim gjatë riemërtimit të tabelës %1',
'ErrorUpdatingTable'			=> 'Gabim gjatë përditësimit të tabelës %1',
'CreatingTable'					=> 'Krijimi i tabelës %1',
'CreatingIndex'					=> 'Krijimi i indeksit %1',
'CreatingTrigger'				=> 'Krijimi i triggerit %1',
'ErrorAlreadyExists'			=> '%1 ekziston tashmë',
'ErrorCreatingTable'			=> 'Gabim gjatë krijimit të tabelës %1, a ekziston tashmë?',
'ErrorCreatingIndex'			=> 'Gabim gjatë krijimit të indeksit %1, a ekziston tashmë?',
'ErrorCreatingTrigger'			=> 'Gabim gjatë krijimit të triggerit %1, a ekziston tashmë?',
'DeletingTables'				=> 'Fshirja e tabelave',
'DeletingTablesEnd'				=> 'Fshirja e tabelave përfundoi',
'ErrorDeletingTable'			=> 'Gabim gjatë fshirjes së tabelës %1. Arsyeja më e mundshme është se tabela nuk ekziston, në të cilin rast mund ta injoroni këtë paralajmërim.',
'DeletingTable'					=> 'Fshirja e tabelës %1',
'NextStep'						=> 'Në hapin tjetër, instaluesi do të përpiqet të shkruajë skedarin e përditësuar të konfigurimit, %1.  Ju lutemi sigurohuni se serveri web ka qasje shkrimi në skedar, përndryshe do të duhet ta editoni manualisht.  Edhe një herë, shihni  <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> për detajet.',

/*
   Write Config Page
*/
'write-config'					=> 'Shkrimi i skedarit të konfigurimit',
'FinalStep'						=> 'Hapi i fundit',
'Writing'						=> 'Shkrimi i skedarit të konfigurimit',
'RemovingWritePrivilege'		=> 'Heqja e lejes së shkrimit',
'InstallationComplete'			=> 'Instalimi përfundoi',
'ThatsAll'						=> 'Kaq! Tani mund të <a href="%1">shihni faqen tuaj WackoWiki</a>.',
'SecurityConsiderations'		=> 'Shqyrtimi i sigurisë',
'SecurityRisk'					=> 'Ju këshillojmë të hiqni qasjen e shkrimit në %1 tani që është shkruar. Lërimi i skedarit të shkruarshëm mund të jetë një rrezik sigurie!<br>d.m.th. %2',
'RemoveSetupDirectory'			=> 'Duhet të fshini direktorinë %1 tani që procesi i instalimit është përfunduar.',
'ErrorGivePrivileges'			=> 'Skedari i konfigurimit %1 nuk mund të shkruhej. Duhet t\'i jepni serverit tuaj web qasje të përkohshme shkrimi ose në direktorinë tuaj WackoWiki, ose në një skedar bosh me emrin %1<br>%2.<br><br> Mos harroni ta hiqni më vonë përsëri qasjen e shkrimit, d.m.th. <br>%3.<br><br>',
'ErrorPrivilegesInstall'		=> 'Nëse, për ndonjë arsye, nuk mund ta bëni këtë, do të duhet të kopjoni tekstin më poshtë në një skedar të ri dhe ta ruani/ngarkoni si %1 në direktorinë WackoWiki. Pasi ta bëni këtë, faqja juaj WackoWiki duhet të funksionojë. Nëse jo, ju lutemi vizitoni <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>',
'ErrorPrivilegesUpgrade'		=> 'Pasi ta bëni këtë, faqja juaj WackoWiki duhet të funksionojë. Nëse jo, ju lutemi vizitoni <a href="https://wackowiki.org/doc/Doc/English/Upgrade" target="_blank">WackoWiki:Doc/English/Upgrade</a>',
'WrittenAt'						=> 'u shkruar më ',
'DontChange'					=> 'mos ndryshoni wacko_version manualisht!',
'ConfigDescription'				=> 'përshkrimi i detajuar: https://wackowiki.org/doc/Doc/English/Configuration',
'TryAgain'						=> 'Provoni përsëri',

];
