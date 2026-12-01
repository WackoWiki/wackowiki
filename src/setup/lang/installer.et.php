<?php
$lang = [

/*
 Language Settings
 */
	'LangISO'		=> 'et',
	'LangLocale'	=> 'et_EE',
	'LangName'		=> 'eesti',
	'LangDir'		=> 'ltr',

	/*
	 Config Defaults

	 localized page tags (no spaces)
	 */
	'ConfigDefaults'	=> [
		'category_page'		=> 'Kategooria',
		'groups_page'		=> 'Grupid',
		'users_page'		=> 'Kasutajad',
		'tools_page'		=> 'Tööriistad',

		'search_page'		=> 'Otsing',
		'login_page'		=> 'Sisse logimine',
		'account_page'		=> 'Seaded',
		'registration_page'	=> 'Registreerimine',
		'password_page'		=> 'Parool',

		'whatsnew_page'		=> 'Mida on uut',
		'changes_page'		=> 'ViimasedMuudatused',
		'comments_page'		=> 'ViimatiKommenteeritud',
		'index_page'		=> 'SisuKord',

		'random_page'		=> 'JuhuslikLehekülg',
		#'help_page'			=> 'Help',
		#'terms_page'		=> 'Terms',
		#'privacy_page'		=> 'Privacy',
	],

	/*
	 Generic Page Text
	 */
	'TitleInstallation'				=> 'WackoWiki installeerimine',
	'TitleUpdate'					=> 'WackoWiki uuendus',
	'Continue'						=> 'Jätka',
	'Back'							=> 'Tagasi',
	'Recommended'					=> 'soovitatav',
	'InvalidAction'					=> 'Kehtetu tegevus',

	/*
	 Locking Check
	 */
	'LockAuthorization'				=> 'Autoriseerimine',
	'LockAuthorizationInfo'			=> 'Palun sisestage parool, mille salvestasite faili %1.',
	'LockPassword'					=> 'Parool:',
	'LockLogin'						=> 'Logi sisse',
	'LockPasswordInvalid'			=> 'Kehtetu parool.',
	'LockedTryLater'				=> 'Seda veebisaiti uuendatakse praegu. Palun proovige hiljem uuesti.',
	'EmptyAuthFile'					=> 'Fail %1 puudub või on tühi. Palun looge fail ja määrake sellele parool.',


	/*
	 Language Selection Page
	 */
	'lang'							=> 'Keele konfigureerimine',
	'PleaseUpgradeToR6'				=> 'Tundub, et kasutate WackoWiki %1 vana versiooni. Et uuendada WackoWiki selle versiooniga, peate kõigepealt uuendama oma paigalduse versioonile %2.',
	'UpgradeFromWacko'				=> 'Tere tulemast WackoWikisse! Tundub, et te uuendate WackoWiki %1-st %2-le.  Järgmised leheküljed juhatavad teid läbi uuendamise protsessi.',
	'FreshInstall'					=> 'Tere tulemast WackoWiki-le, et kavatsete installida WackoWiki %1. Järgmised mõned lehed suunavad teid installiprotsessi.',
	'PleaseBackup'					=> 'Enne, kui alustad versioonitäienduse sisseviimist, tee tagavarakoopia oma andmebaasist, konfiguratsioonidefailist ja kõikidest muudetud failidest. See võib sind säästa suurest peavalust!',
	'LangDesc'						=> 'Vali keel, mida installeerimise ajal kasutada. Seesama keel saab olema ka vaikimisi keeleks sinu WackoWiki installatsioonil.',

	/*
	 System Requirements Page
	 */
	'version-check'					=> 'Nõuded süsteemile',
	'PhpVersion'					=> 'PHP versioon',
	'PhpDetected'					=> 'Tuvastatud PHP',
	'ModRewrite'					=> 'Apache Rewrite Extension (valikuline)',
	'ModRewriteInstalled'			=> 'Kas Rewrite Extension (mod_rewrite) on paigaldatud?',
	'Database'						=> 'Andmebaas',
	'PhpExtensions'					=> 'PHP laiendid',
	'Permissions'					=> 'Õigused',
	'ReadyToInstall'				=> 'Valmis installida?',
	'Requirements'					=> 'Teie server peab vastama allpool loetletud nõuetele.',
	'OK'							=> 'OK',
	'Problem'						=> 'Probleem',
	'Example'						=> 'Näidis',
	'NotePhpExtensions'				=> '',
	'ErrorPhpExtensions'			=> 'Teie PHP installil puuduvad märgitud PHP laiendused, mida WackoWiki nõuab. ',
	'PcreWithoutUtf8'				=> 'PCRE ei ole kompileeritud UTF-8 toega.',
	'NotePermissions'				=> 'Üritatakse konfiguratsiooni andmeid kirjutada faili nimega %1, mis asub sinu  WackoWiki kataloogis. Et see töötaks, pead sa olema kindel, et veebi serveril on kirjutamisõigused sellesse faili! Kui kirjutamisoigust ei ole, pead sa käsitsi seda faili muutma (installeerimise käigus üteldakse kuidas see käib).<br><br>Vaata seda, et saada täpsemaid juhiseid: <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>.',
	'ErrorPermissions'				=> 'Tundub, et paigaldaja ei saa automaatselt määrata vajalikke failiõigusi, et WackoWiki õigesti töötaks. Hiljem paigaldusprotsessi käigus palutakse teil käsitsi seadistada nõutavad failiõigused oma serveris.',
	'ErrorMinPhpVersion'			=> 'PHP versioon peab olema suurem kui %1, teie serveril näib olevat kasutusel varasem versioon. WackoWiki korrektseks toimimiseks peate uuema PHP-versiooni peale uuendama.',
	'Ready'							=> 'Palju õnne, tundub, et teie server on võimeline WackoWiki\'t käivitama. Järgmised leheküljed viivad teid läbi konfigureerimisprotsessi.',

	/*
	 Site Config Page
	 */
	'config-site'					=> 'Saidi konfiguratsioon',
	'SiteName'						=> 'Sinu WikiNimi',
	'SiteNameDesc'					=> 'Sinu WikiNimi.',
	'SiteNameDefault'				=> 'MinuWiki',
	'HomePage'						=> 'Koduleht',
	'HomePageDesc'					=> 'Sinu WackoWiki kodulehe nimi. Peaks ka olema <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiNimi</a>.',
	'HomePageDefault'				=> 'Koduleht',
	'MultiLang'						=> 'Mitmekeelne režiim',
	'MultiLangDesc'					=> 'Mitmekeelne režiim võimaldab ühe installatsiooni sees kasutada erinevatel lehtedele erinevaid keelte määranguid. Kui see režiim on lubatud, siis installeerimise käigus tekitatakse kõigi võimalike keelte jaoks, mis paketiga kaasas on, ühesugused menüü üksused erinevates keeltes.',
	'AllowedLang'					=> 'Lubatud keeled',
	'AllowedLangDesc'				=> 'Soovitatav on valida ainult need keeled, mida soovite kasutada, vastasel juhul on valitud kõik keeled.',
	'AclMode'						=> 'ACL-i vaikesätted',
	'AclModeDesc'					=> '',
	'PublicWiki'					=> 'Avalik Wiki (lugege kõigile, kirjutage ja kommenteerige registreerunud kasutajatele)',
	'PrivateWiki'					=> 'Privaatne Wiki (lugege, kirjutage, kommenteerivad ainult registreeritud kasutajad)',
	'Admin'							=> 'Administraatori kasutajanimi',
	'AdminDesc'						=> 'Sisesta administraatori kasutajanimi. Peaks olema <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiNimi</a> (e.g. <code>WikiAdmin</code>).',
	'NameAlphanumOnly'				=> 'Kasutajanimi peab olema %1 ja %2 sümbolit pikk. Kasutada saab vaid kirjamärke.',
	'NameCamelCaseOnly'				=> 'Kasutajanimi peab olema %1 ja %2 sümbolit pikk ning WikiNimi vormingus.',
	'Password'						=> 'Sisesta parool',
	'PasswordDesc'					=> 'Vali administraatorile parool (vähemalt %1 tähemärki)',
	'PasswordConfirm'				=> 'Korda parooli:',
	'Mail'							=> 'Administraatori e-post',
	'MailDesc'						=> 'Sisestage administraatori e-posti aadress.',
	'Base'							=> 'Baas-URL',
	'BaseDesc'						=> 'Teie WackoWiki saidi baas-URL.  Sellele lisatakse lehekülje nimed, nii et kui kasutate mod_rewrite\'i, peaks aadress lõppema kaldkriipsuga, st.',
	'Rewrite'						=> 'Ümberkirjutamise olek',
	'RewriteDesc'					=> 'Ümberkirjutamise olek peab olema lubatud, kui sa kasutad WackoWiki\'t URL\'i ülekirjutamisega.',
	'Enabled'						=> 'Lubatud:',
	'ErrorAdminEmail'				=> 'Pead sisestama korrektse administraatori e-posti aadressi!',
	'ErrorAdminPasswordMismatch'	=> 'Parool ei kõlba. Sisesta see uuesti!',
	'ErrorAdminPasswordShort'		=> 'Administraatori parool on liiga lühike, sisesta uuesti, minimaalne pikkus on %1 tähemärki!',
	'ModRewriteStatusUnknown'		=> 'Paigaldaja ei saa kontrollida, et mod_rewrite on lubatud. See ei tähenda siiski, et see on välja lülitatud.',

	/*
	 Database Config Page
	 */
	'config-database'				=> 'Andmebaasi konfigureerimine',
	'DbDriver'						=> 'Draiver',
	'DbDriverDesc'					=> 'Andmebaasi draiver, mida soovid kasutada.',
	'DbSqlMode'						=> 'SQL-i režiim',
	'DbSqlModeDesc'					=> 'SQL-i režiim, mida soovid kasutada.',
	'DbVendor'						=> 'Tarnija',
	'DbVendorDesc'					=> 'Andmebaasi tarnija, mida soovid kasutada.',
	'DbCharset'						=> 'Märgistik',
	'DbCharsetDesc'					=> 'Andmebaasi märgistik, mida soovid kasutada.',
	'DbEngine'						=> 'Mootor',
	'DbEngineDesc'					=> 'Andmebaasi mootor, mida soovid kasutada.',
	'DbHost'						=> 'Host',
	'DbHostDesc'						=> 'Host, millel teie andmebaasiserver töötab, tavaliselt <code>127.0.0.1</code> või <code>localhost</code> (st sama masin, millel on teie WackoWiki sait).',
	'DbPort'						=> 'Port (valikuline)',
	'DbPortDesc'						=> 'Pordi number, mille kaudu teie andmebaasiserver on kättesaadav. Jäta see tühjaks, et kasutada vaikimisi pordinumbrit.',
	'DbName'						=> 'Andmebaasi nimi',
	'DbNameDesc'						=> 'Andmebaas, mida WackoWiki peaks kasutama. See andmebaas peab olema juba olemas, enne kui jätkate!',
	'DbNameSqliteDesc'				=> 'Andmekataloog ja failinimi, mida SQLite peaks WackoWiki jaoks kasutama.',
	'DbNameSqliteHelp'				=> 'SQLite salvestab kõik andmed ühte faili.<br><br>Teie määratud kataloog peab olema installimise ajal veebiserverile kirjutamiseks avatud.<br><br>See ei tohi olla veebi kaudu kättesaadav. <br><br>Paigaldaja kirjutab koos sellega faili <code>.htaccess</code>, kuid kui see ebaõnnestub, võib keegi saada juurdepääsu teie töötlemata andmebaasile.<br>See hõlmab nii töötlemata kasutajaandmeid (e-posti aadresse, räsitud paroole) kui ka kaitstud lehti ja muid piiratud andmeid wikis.<br><br>Kaaluge andmebaasi paigutamist hoopis mujale, näiteks kataloogi <code>/var/lib/wackowiki/yourwiki</code>.',
	'DbUser'						=> 'Kasutajanimi',
	'DbUserDesc'						=> 'Andmebaasiga ühendamiseks kasutatava kasutaja nimi.',
	'DbPassword'					=> 'Parool',
	'DbPasswordDesc'				=> 'Kasutaja parool, mida kasutatakse teie andmebaasiga ühenduse loomiseks.',
	'Prefix'						=> 'Tabeli prefiks',
	'PrefixDesc'						=> 'Kõikide tabelite eesliides, mida WackoWiki kasutab. See võimaldab käitada mitut WackoWikit korraga, kasutades ära ühte ja sama MySQL andmebaasi, konfigureerides neid kasutama erinevaid tabelite prefikseid (e.g. wacko_).',
	'ErrorNoDbDriverDetected'		=> 'Andmebaasi draiverit ei ole tuvastatud, palun aktiveerige php.ini failis kas mysqli või pdo_mysql laiendus.',
	'ErrorNoDbDriverSelected'		=> 'Andmebaasi draiverit ei ole valitud, palun valige üks loendist.',
	'DeleteTables'					=> 'Olemasolevate tabelite kustutamine?',
	'DeleteTablesDesc'				=> 'TÄHELEPANU! Kui te jätkate selle valikuga, kustutatakse kõik praegused wiki andmed teie andmebaasist. Seda ei saa tühistada, kui te ei taastata andmeid käsitsi varukoopiast.',
	'ConfirmTableDeletion'			=> 'Kas olete kindel, et soovite kustutada kõik praegused wiki tabelid?',

	/*
	 Database Installation Page
	 */
	'install-database'				=> 'Andmebaasi paigaldamine',
	'TestingConfiguration'			=> 'Testin konfiguratsiooni',
	'TestConnectionString'			=> 'Testin andmebaasi ühenduse seadistusi',
	'TestDatabaseExists'			=> 'Kontrollin, kas määratud andmebaas on olemas',
	'TestDatabaseVersion'			=> 'Kontrollin andmebaasi minimaalse versiooni nõudeid',
	'SqliteFileExtensionError'		=> 'Palun kasutage ühte järgmistest faililaienditest: db, sdb, sqlite.',
	'SqliteParentUnwritableGroup'	=> 'Andmekataloogi <code>%1</code> ei saa luua, sest veebiserveril pole õigust kirjutada vanemkataloogi <code>%2</code>.<br><br>Paigaldaja on määranud, millise kasutajana veebiserver töötab.<br>Muuda kataloog <code>%3</code> sellele kasutajale kirjutatavaks, et jätkata.<br>Unix/Linux süsteemis tee:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
	'SqliteParentUnwritableNogroup'	=> 'Andmekataloogi <code>%1</code> ei saa luua, sest veebiserveril pole õigust kirjutada vanemkataloogi <code>%2</code>.<br><br>Paigaldaja ei suutnud määrata, millise kasutajana veebiserver töötab.<br>Muuda kataloog <code>%3</code> kõigile kirjutatavaks (ja teistelegi!), et jätkata.<br>Unix/Linux süsteemis tee:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
	'SqliteMkdirError'				=> 'Andmekataloogi <code>%1</code> loomisel tekkis viga. Kontrollige asukohta ja proovige uuesti.',
	'SqliteDirUnwritable'			=> 'Ei ole võimalik kirjutada kataloogi <code>%1</code>.<br>Muuda selle õigusi nii, et veebiserver saaks sinna kirjutada, ja proovi uuesti.',
	'SqliteReadonly'				=> 'Faili <code>%1</code> ei saa kirjutada.',
	'SqliteCantCreateDb'			=> 'Andmebaasi faili <code>%1</code> ei õnnestunud luua.',
	'InstallTables'					=> 'Tabelite installimine',
	'InstallAborted'				=> 'Paigaldamine peatati ootamatu vea tõttu.',
	'ErrorLogoFile'					=> 'Logofaili %1 ei õnnestunud lugeda. Kontrolli, et fail on olemas ja veebiserveril on sellele lugemisõigused. Andmebaasi paigaldamine jätkub ilma pildimõõtmeteta.',
	'ErrorDbConnection'				=> 'Teie poolt määratud andmebaasiühenduse andmetega oli probleem, palun minge tagasi ja kontrollige, kas need on õiged.',
	'ErrorDatabaseVersion'			=> 'Andmebaasi versioon on %1, kuid nõutav on vähemalt %2.',
	'To'							=> '->',
	'AlterTable'					=> 'Muudan tabelit %1',
	'InsertRecord'					=> 'Lis an kirje tabelisse %1',
	'RenameTable'					=> 'Nimetan tabeli %1 ümber',
	'UpdateTable'					=> 'Uuendan tabelit %1',
	'InstallDefaultData'			=> 'Lisan vaikeandmed',
	'InstallPagesBegin'				=> 'Lisan vaikelehed',
	'InstallPagesEnd'				=> 'Vaikelehtede lisamine lõpetatud',
	'InstallSystemAccount'			=> 'Lisan <code>System</code> kontot',
	'InstallDeletedAccount'			=> 'Lisan <code>Deleted</code> kontot',
	'InstallAdmin'					=> 'Lisan administraatori konto',
	'InstallAdminSetting'			=> 'Lisan administraatori konto seaded',
	'InstallAdminGroup'				=> 'Lisan administraatorite rühma',
	'InstallAdminGroupMember'		=> 'Lisan administraatorite rühma liikme',
	'InstallEverybodyGroup'			=> 'Lisan kõigi rühma',
	'InstallModeratorGroup'			=> 'Lisan moderaatorite rühma',
	'InstallReviewerGroup'			=> 'Lisan kontrollijate rühma',
	'InstallLogoImage'				=> 'Lisan logo pildi',
	'LogoImage'						=> 'Logo pilt',
	'InstallConfigValues'			=> 'Lisan konfiguratsiooni väärtused',
	'ConfigValues'					=> 'Konfiguratsiooni väärtused',
	'ErrorInsertPage'				=> 'Viga lehe %1 lisamisel',
	'ErrorInsertPagePermission'		=> 'Viga lehe %1 õiguste määramisel',
	'ErrorInsertDefaultMenuItem'	=> 'Viga lehe %1 määramisel vaikemenüükirjeks',
	'ErrorPageAlreadyExists'		=> 'Leht %1 on juba olemas',
	'ErrorAlterTable'				=> 'Viga tabeli %1 muutmisel',
	'ErrorInsertRecord'				=> 'Viga kirje lisamisel tabelisse %1',
	'ErrorRenameTable'				=> 'Viga tabeli %1 ümbernimetamisel',
	'ErrorUpdatingTable'			=> 'Viga tabeli %1 uuendamisel',
	'CreatingTable'					=> 'Loon %1 tabelit',
	'CreatingIndex'					=> 'Loon indeksi %1',
	'CreatingTrigger'				=> 'Loon triggri %1',
	'ErrorAlreadyExists'			=> '%1 on juba olemas',
	'ErrorCreatingTable'			=> 'Viga tabeli %1 loomisel, kas see on juba olemas?',
	'ErrorCreatingIndex'			=> 'Viga indeksi %1 loomisel, kas see on juba olemas?',
	'ErrorCreatingTrigger'			=> 'Viga triggri %1 loomisel, kas see on juba olemas?',
	'DeletingTables'				=> 'Tabelite kustutamine',
	'DeletingTablesEnd'				=> 'Tabelite kustutamine lõpetatud',
	'ErrorDeletingTable'			=> 'Viga tabeli %1 kustutamisel. Kõige tõenäolisem põhjus on, et tabelit ei ole olemas, sellisel juhul võite seda hoiatust ignoreerida.',
	'DeletingTable'					=> 'Kustutan tabeli %1',
	'NextStep'						=> 'Järgmisena üritatakse kirjutada täiendatud konfiguratsioonifaili, %1. Palun veendu, et veebi serveril oleks faili kirjutamise õigused, vastasel korral pead sa seda käsitsi tegema. Uuesti, vaata täpsema info saamiseks siia: <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Dokumentatsioon/Installeerimine</a>.',

	/*
	 Write Config Page
	 */
	'write-config'					=> 'Konfiguratsioonifaili kirjutamine',
	'FinalStep'						=> 'Viimane samm',
	'Writing'						=> 'Kirjutan konfiguratsioonifaili',
	'RemovingWritePrivilege'		=> 'Eemaldan kirjutamisõiguse',
	'InstallationComplete'			=> 'Paigaldamine on lõppenud',
	'ThatsAll'						=> 'See on kõik! Nüüd saate <a href="%1">vaadata oma WackoWiki saiti</a>.',
	'SecurityConsiderations'		=> 'Turvalisuse kaalutlused',
	'SecurityRisk'					=> 'Soovitan sul eemaldada kirjutamisõigus %1 failile. Kirjutamisõiguse allesjätmine on riskantne turvalisuse seisukohast!<br>i.e. %2',
	'RemoveSetupDirectory'			=> 'Nüüd, kui paigaldusprotsess on lõpetatud, peaksite kataloogi %1 kustutama.',
	'ErrorGivePrivileges'			=> 'Konfiguratsiooni faili %1 ei ole võimalik kirjutada. Sa pead andma oma veebi serverile ajutiselt kirjutamisõiguse kas oma WackoWiki kataloogile, või siis tühjale failile nimega %1<br>%2<br><br> ara unusta hiljem kirjutamisõigust eemaldada, näiteks nii: <br>%3.<br><br>',
	'ErrorPrivilegesInstall'		=> 'Kuid kui sa mingil põhjusel ei saa seda teha, siis pead sa allpool oleva teksti kopeerima uude faili ja siis salvestama ning uploadima selle nimega %1 WackoWiki kataloogi. Kui sa oled selle ära teinud, siis peaks su WackoWiki leht töötama. Kui ei tööta, siis mine aadressile <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>',
	'ErrorPrivilegesUpgrade'		=> 'Kui sa oled selle ära teinud, siis peaks su WackoWiki leht töötama. Kui ei tööta, siis mine aadressile <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>',
	'WrittenAt'						=> 'kirjutan ',
	'DontChange'					=> 'ära muuda käsitsi wacko_version versiooni!',
	'ConfigDescription'				=> 'täpne kirjeldus: https://wackowiki.org/doc/Doc/English/Configuration',
	'TryAgain'						=> 'Proovi uuesti',

];
