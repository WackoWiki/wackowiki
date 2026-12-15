<?php
$lang = [

/*
   Language Settings
*/
'LangISO'		=> 'lt',
'LangLocale'	=> 'lt_LT',
'LangName'		=> 'Lietuvių',
'LangDir'		=> 'ltr',

/*
   Config Defaults

   localized page tags (no spaces)
*/
'ConfigDefaults'	=> [
	'category_page'		=> 'Kategorija',
	'groups_page'		=> 'Grupės',
	'users_page'		=> 'Vartotojai',
	'tools_page'		=> 'Įrankiai',

	'search_page'		=> 'Paieška',
	'login_page'		=> 'Prisijungti',
	'account_page'		=> 'Nustatymai',
	'registration_page'	=> 'Registracija',
	'password_page'		=> 'Slaptažodis',

	'whatsnew_page'		=> 'KasNaujo',
	'changes_page'		=> 'NaujausiPakeitimai',
	'comments_page'		=> 'NaujausiaiKomentuota',
	'index_page'		=> 'PuslapiųIndeksas',

	'random_page'		=> 'AtsitiktinisPuslapis',
	#'help_page'			=> 'Help',
	#'terms_page'		=> 'Terms',
	#'privacy_page'		=> 'Privacy',
],

/*
   Generic Page Text
*/
'TitleInstallation'				=> 'WackoWiki diegimas',
'TitleUpdate'					=> 'WackoWiki atnaujinimas',
'Continue'						=> 'Tęsti',
'Back'							=> 'Atgal',
'Recommended'					=> 'rekomenduojama',
'InvalidAction'					=> 'Neteisingas veiksmas',

/*
   Locking Check
 */
'LockAuthorization'				=> 'Autorizacija',
'LockAuthorizationInfo'			=> 'Įveskite slaptažodį, kurį išsaugojote faile %1.',
'LockPassword'					=> 'Slaptažodis:',
'LockLogin'						=> 'Prisijungti',
'LockPasswordInvalid'			=> 'Neteisingas slaptažodis.',
'LockedTryLater'				=> 'Šiuo metu ši svetainė atnaujinama. Bandykite dar kartą vėliau.',
'EmptyAuthFile'					=> 'Failas %1 nerastas arba yra tuščias. Sukurkite failą ir įrašykite į jį slaptažodį.',


/*
   Language Selection Page
*/
'lang'							=> 'Kalbos konfigūravimas',
'PleaseUpgradeToR6'				=> 'Atrodo, kad naudojate seną WackoWiki %1 leidimą. Norėdami atnaujinti į šį WackoWiki leidimą, pirmiausia turite atnaujinti savo diegimą į %2.',
'UpgradeFromWacko'				=> 'Sveiki atvykę į WackoWiki! Atrodo, kad atnaujinate iš WackoWiki %1 į %2. Kitos kelios puslapiai nuklaus Jums per atnaujinimo procesą.',
'FreshInstall'					=> 'Sveiki atvykę į WackoWiki! Jūs ketinate įdiegti WackoWiki %1. Kitos kelios puslapiai nuklaus Jums per diegimo procesą.',
'PleaseBackup'					=> 'Prieš pradedami atnaujinimo procesą, <strong>atsidarykite atsarginę kopiją</strong> savo duomenų bazės, konfigūracijos failo ir visų pakeistų failų, tokių, kuriuose panaudoti vietiniai pakeitimai ir pataisymai. Tai gali Jums sutaupyti daug nemalonumų.',
'LangDesc'						=> 'Pasirinkite diegimo procesui kalbą. Ši kalba taip pat bus naudojama kaip numatytoji Jūsų WackoWiki diegimo kalba.',

/*
   System Requirements Page
*/
'version-check'					=> 'Sistemos reikalavimai',
'PhpVersion'					=> 'PHP versija',
'PhpDetected'					=> 'Aptikta PHP versija',
'ModRewrite'					=> 'Apache Rewrite plėtinys (nebūtina)',
'ModRewriteInstalled'			=> 'Rewrite plėtinys (mod_rewrite) įdiegtas?',
'Database'						=> 'Duomenų bazė',
'PhpExtensions'					=> 'PHP plėtiniai',
'Permissions'					=> 'Teisės',
'ReadyToInstall'				=> 'Pasiruošta įdiegti?',
'Requirements'					=> 'Jūsų serveris turi atitikti žemiau nurodytus reikalavimus.',
'OK'							=> 'OK',
'Problem'						=> 'Problema',
'Example'						=> 'Pavyzdys',
'NotePhpExtensions'				=> '',
'ErrorPhpExtensions'			=> 'Atrodo, kad Jūsų PHP diegime trūksta nurodytų PHP plėtinių, kurių reikia WackoWiki.',
'PcreWithoutUtf8'				=> 'PCRE nesukompiliuotas su UTF-8 palaikymu.',
'NotePermissions'				=> 'Ši diegimo programa bandys įrašyti konfigūracijos duomenis į failą %1, esantį Jūsų WackoWiki kataloge. Kad tai veiktų, turite įsitikinti, kad žiniatinklio serveris turi rašymo teises į šį failą. Jei to negalite padaryti, failą turėsite redaguoti rankiniu būdu (diegimo programa Jums pasakys kaip).<br><br>Žr. <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> išsamesnėms informacijoms.',
'ErrorPermissions'				=> 'Atrodo, kad diegimo programa negali automatiškai nustatyti reikiamų failų teisių, kad WackoWiki veiktų tinkamai. Vėliau, diegimo proceso metu, bus parodyta, kad rankiniu būdu sukonfigūruotumėte reikiamas failų teises savo serveryje.',
'ErrorMinPhpVersion'			=> 'PHP versija turi būti didesnė nei %1. Atrodo, kad Jūsų serveris naudoja senesnę versiją. Turite atnaujinti į naujesnę PHP versiją, kad WackoWiki veiktų tinkamai.',
'Ready'							=> 'Sveikiname, atrodo, kad Jūsų serveris gali paleisti WackoWiki. Kitos kelios puslapiai nuklaus Jums per konfigūravimo procesą.',

/*
   Site Config Page
*/
'config-site'					=> 'Svetainės konfigūravimas',
'SiteName'						=> 'Wiki pavadinimas',
'SiteNameDesc'					=> 'Įveskite savo wiki svetainės pavadinimą.',
'SiteNameDefault'				=> 'MyWikiSite',
'HomePage'						=> 'Pagrindinis puslapis',
'HomePageDesc'					=> 'Įveskite pavadinimą, kurį norite suteikti savo pagrindiniam puslapiui. Tai bus numatytasis puslapis, kurį vartotojai pamatys aplankydami Jūsų svetainę, ir jis turėtų būti <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiName</a>.',
'HomePageDefault'				=> 'PagrindinisPuslapis',
'MultiLang'						=> 'Daugiakalbės režimas',
'MultiLangDesc'					=> 'Daugiakalbis režimas leidžia viename diegime turėti puslapius su skirtingais kalbos nustatymais. Kai šis režimas įjungtas, diegimo programa sukuria pradžio meniu punktus visoms platinime esančioms kalboms.',
'AllowedLang'					=> 'Leidžiamos kalbos',
'AllowedLangDesc'				=> 'Rekomenduojama pasirinkti tik tas kalbas, kurias norite naudoti, priešingu atveju bus pasirinktos visos kalbos.',
'AclMode'						=> 'Numatytieji ACL nustatymai',
'AclModeDesc'					=> '',
'PublicWiki'					=> 'Vieša wiki (skaityti gali visi, rašyti ir komentuoti – registruoti vartotojai)',
'PrivateWiki'					=> 'Privati wiki (skaityti, rašyti ir komentuoti gali tik registruoti vartotojai)',
'Admin'							=> 'Administratoriaus vardas',
'AdminDesc'						=> 'Įveskite administratoriaus naudotojo vardą. Tai turėtų būti <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiName</a> (pvz., <code>WikiAdmin</code>).',
'NameAlphanumOnly'				=> 'Naudotojo vardas turi būti nuo %1 iki %2 simbolių ilgio ir turi sudaryti tik alfanumerinius simbolius. Didžiosios raidės yra leidžiamos.',
'NameCamelCaseOnly'				=> 'Naudotojo vardas turi būti nuo %1 iki %2 simbolių ilgio ir WikiName formatu.',
'Password'						=> 'Administratoriaus slaptažodis',
'PasswordDesc'					=> 'Pasirinkite administratoriaus slaptažodį, kuriame būtų bent %1 simboliai.',
'PasswordConfirm'				=> 'Pakartokite slaptažodį:',
'Mail'							=> 'Administratoriaus el. pašto adresas',
'MailDesc'						=> 'Įveskite administratoriaus el. pašto adresą.',
'Base'							=> 'Pagrindinis URL',
'BaseDesc'						=> 'Jūsų WackoWiki svetainės pagrindinis URL. Puslapių pavadinimai pridedami prie jo, todėl jei naudojate mod_rewrite, adresas turėtų baigtis brūkšniu „/“, t. y.',
'Rewrite'						=> 'Perrašymo režimas',
'RewriteDesc'					=> 'Perrašymo režimas turi būti įjungtas, jei naudojate WackoWiki su URL perrašymu.',
'Enabled'						=> 'Įjungta:',
'ErrorAdminEmail'				=> 'Įvedėte neteisingą el. pašto adresą!',
'ErrorAdminPasswordMismatch'	=> 'Slaptažodžiai nesutampa!.',
'ErrorAdminPasswordShort'		=> 'Administratoriaus slaptažodis per trumpas! Minimalus ilgis yra %1 simbolių.',
'ModRewriteStatusUnknown'		=> 'Diegimo programa negali patikrinti, ar mod_rewrite įjungtas. Tačiau tai nereiškia, kad jis yra išjungtas.',

/*
   Database Config Page
*/
'config-database'				=> 'Duomenų bazės konfigūravimas',
'DbDriver'						=> 'Tvarkyklė',
'DbDriverDesc'					=> 'Duomenų bazės tvarkyklė, kurią norite naudoti.',
'DbSqlMode'						=> 'SQL režimas',
'DbSqlModeDesc'					=> 'SQL režimas, kurį norite naudoti.',
'DbVendor'						=> 'Tiekėjas',
'DbVendorDesc'					=> 'Duomenų bazės tiekėjas, kurį naudojate.',
'DbCharset'						=> 'Simbolių rinkinys',
'DbCharsetDesc'					=> 'Duomenų bazės simbolių rinkinys, kurį norite naudoti.',
'DbEngine'						=> 'Variklis',
'DbEngineDesc'					=> 'Duomenų bazės variklis, kurį norite naudoti.',
'DbHost'						=> 'Serveris',
'DbHostDesc'					=> 'Serveris, kuriame veikia Jūsų duomenų bazė, dažniausiai <code>127.0.0.1</code> arba <code>localhost</code> (t. y. ta pati mašina, kurioje yra Jūsų WackoWiki svetainė).',
'DbPort'						=> 'Prievadas (nebūtina)',
'DbPortDesc'					=> 'Prievado numeris, per kurį pasiekiamas Jūsų duomenų bazės serveris. Palikite tuščią, kad būtų naudojamas numatytasis prievado numeris.',
'DbName'						=> 'Duomenų bazės pavadinimas',
'DbNameDesc'					=> 'Duomenų bazė, kurią turi naudoti WackoWiki. Ši duomenų bazė jau turi egzistuoti prieš tęsiant!',
'DbNameSqliteDesc'				=> 'Duomenų katalogas ir failo pavadinimas, kurį SQLite turi naudoti WackoWiki.',
'DbNameSqliteHelp'				=> 'SQLite saugo visus duomenis viename faile.<br><br>Nurodytas katalogas diegimo metu turi būti žiniatinklio serverio rašomas.<br><br>Jis <strong>neturi</strong> būti pasiekiamas per žiniatinklį.<br><br>Diegimo programa parašys kartu su juo <code>.htaccess</code> failą, bet jei to nepavyks, kažkas gali gauti prieigą prie Jūsų neapdorotos duomenų bazės.<br>Tai apima neapdorotus vartotojų duomenis (el. pašto adresus, užkoduotus slaptažodžius), taip pat saugomas puslapis ir kitus ribojamus duomenis wiki.<br><br>Apsvarstykite, ar ne patalpinti duomenų bazės visai kitur, pavyzdžiui, <code>/var/lib/wackowiki/yourwiki</code>.',
'DbUser'						=> 'Naudotojo vardas',
'DbUserDesc'					=> 'Naudotojo, naudojamo prisijungimui prie Jūsų duomenų bazės, vardas.',
'DbPassword'					=> 'Slaptažodis',
'DbPasswordDesc'				=> 'Naudotojo, naudojamo prisijungimui prie Jūsų duomenų bazės, slaptažodis.',
'Prefix'						=> 'Lentelių priešdėlis',
'PrefixDesc'					=> 'Visų WackoWiki naudojamų lentelių priešdėlis. Tai leidžia Jums vykdyti kelis WackoWiki diegimus naudojant tą pačią duomenų bazę, sukonfigūruojant juos naudoti skirtingus lentelių priešdėlius (pvz., wacko_).',
'ErrorNoDbDriverDetected'		=> 'Nerasta nė viena duomenų bazės tvarkyklė, įjunkite mysqli arba pdo_mysql plėtinį savo php.ini faile.',
'ErrorNoDbDriverSelected'		=> 'Nepasirinkta nė viena duomenų bazės tvarkyklė, pasirinkite vieną iš sąrašo.',
'DeleteTables'					=> 'Ištrinti esamas lenteles?',
'DeleteTablesDesc'				=> 'DĖMESIO! Jei tęsite su šiuo pasirinkimu, visi esami wiki duomenys bus ištrinti iš Jūsų duomenų bazės. To nebus galima atšaukti, ir Jums teks rankiniu būdu atkurti duomenis iš atsarginės kopijos.',
'ConfirmTableDeletion'			=> 'Ar tikrai norite ištrinti visas esamas wiki lenteles?',

/*
   Database Installation Page
*/
'install-database'				=> 'Duomenų bazės diegimas',
'TestingConfiguration'			=> 'Konfigūracijos tikrinimas',
'TestConnectionString'			=> 'Tikrinami duomenų bazės prisijungimo nustatymai',
'TestDatabaseExists'			=> 'Tikrinama, ar nurodyta duomenų bazė egzistuoja',
'TestDatabaseVersion'			=> 'Tikrinami minimalios duomenų bazės versijos reikalavimai',
'SqliteFileExtensionError'		=> 'Naudokite vieną iš šių failo plėtinių: db, sdb, sqlite.',
'SqliteParentUnwritableGroup'	=> 'Nepavyksta sukurti duomenų katalogo <code>%1</code>, nes pirminis katalogas <code>%2</code> nėra žiniatinklio serverio rašomas.<br><br>Diegimo programa nustatė naudotoją, kuriuo veikia Jūsų žiniatinklio serveris.<br>Nustatykite <code>%3</code> katalogą jo rašomą, kad galėtumėte tęsti.<br>Unix/Linux sistemoje atlikite:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
'SqliteParentUnwritableNogroup'	=> 'Nepavyksta sukurti duomenų katalogo <code>%1</code>, nes pirminis katalogas <code>%2</code> nėra žiniatinklio serverio rašomas.<br><br>Diegimo programa negalėjo nustatyti naudotojo, kuriuo veikia Jūsų žiniatinklio serveris.<br>Nustatykite <code>%3</code> katalogą visuotinai rašomą (ir kitiems!), kad galėtumėte tęsti.<br>Unix/Linux sistemoje atlikite:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
'SqliteMkdirError'				=> 'Klaida kuriant duomenų katalogą <code>%1</code>.<br>Patikrinkite vietą ir bandykite dar kartą.',
'SqliteDirUnwritable'			=> 'Nepavyksta rašyti į katalogą <code>%1</code>.<br>Pakeiskite jo teises, kad žiniatinklio serveris galėtų į jį rašyti, ir bandykite dar kartą.',
'SqliteReadonly'				=> 'Failas <code>%1</code> nėra rašomas.',
'SqliteCantCreateDb'			=> 'Nepavyko sukurti duomenų bazės failo <code>%1</code>.',
'InstallTables'					=> 'Lentelių diegimas',
'InstallAborted'				=> 'Diegimas sustabdytas dėl netikėtos klaidos.',
'ErrorLogoFile'					=> 'Nepavyko perskaityti logotipo failo %1. Patikrinkite, ar failas egzistuoja ir yra skaitomas žiniatinklio serverio. Duomenų bazės diegimas tęs be vaizdo matmenų.',
'ErrorDbConnection'				=> 'Buvo problema su nurodytais duomenų bazės prisijungimo duomenimis, grįžkite atgal ir patikrinkite, ar jie teisingi.',
'ErrorDatabaseVersion'			=> 'Duomenų bazės versija yra %1, bet reikia bent %2.',
'To'							=> 'į',
'AlterTable'					=> 'Keičiama %1 lentelė',
'InsertRecord'					=> 'Įrašomas įrašas į %1 lentelę',
'RenameTable'					=> 'Pervadinama %1 lentelė',
'UpdateTable'					=> 'Atnaujinama %1 lentelė',
'InstallDefaultData'			=> 'Pridedami numatytieji duomenys',
'InstallPagesBegin'				=> 'Pridedami numatytieji puslapiai',
'InstallPagesEnd'				=> 'Numatytieji puslapiai pridėti',
'InstallSystemAccount'			=> 'Pridedamas <code>System</code> naudotojas',
'InstallDeletedAccount'			=> 'Pridedamas <code>Deleted</code> naudotojas',
'InstallAdmin'					=> 'Pridedamas administratoriaus naudotojas',
'InstallAdminSetting'			=> 'Pridedami administratoriaus naudotojo pageidavimai',
'InstallAdminGroup'				=> 'Pridedama administratorių grupė',
'InstallAdminGroupMember'		=> 'Pridedamas administratorių grupės narys',
'InstallEverybodyGroup'			=> 'Pridedama visų grupė',
'InstallModeratorGroup'			=> 'Pridedama moderatorių grupė',
'InstallReviewerGroup'			=> 'Pridedama peržiūrėjų grupė',
'InstallLogoImage'				=> 'Pridedamas logotipo paveikslas',
'LogoImage'						=> 'Logotipo paveikslas',
'InstallConfigValues'			=> 'Pridedamos konfigūracijos reikšmės',
'ConfigValues'					=> 'Konfigūracijos reikšmės',
'ErrorInsertPage'				=> 'Klaida įterpiant puslapį %1',
'ErrorInsertPagePermission'		=> 'Klaida nustatant puslapio %1 teises',
'ErrorInsertDefaultMenuItem'	=> 'Klaida nustatant puslapį %1 kaip numatytąjį meniu punktą',
'ErrorPageAlreadyExists'		=> 'Puslapis %1 jau egzistuoja',
'ErrorAlterTable'				=> 'Klaida keičiant %1 lentelę',
'ErrorInsertRecord'				=> 'Klaida įrašant įrašą į %1 lentelę',
'ErrorRenameTable'				=> 'Klaida pervadinant %1 lentelę',
'ErrorUpdatingTable'			=> 'Klaida atnaujinant %1 lentelę',
'CreatingTable'					=> 'Kuriama %1 lentelė',
'CreatingIndex'					=> 'Kuriamas %1 indeksas',
'CreatingTrigger'				=> 'Kuriamas %1 trigeris',
'ErrorAlreadyExists'			=> '%1 jau egzistuoja',
'ErrorCreatingTable'			=> 'Klaida kuriant %1 lentelę, ar ji jau egzistuoja?',
'ErrorCreatingIndex'			=> 'Klaida kuriant %1 indeksą, ar jis jau egzistuoja?',
'ErrorCreatingTrigger'			=> 'Klaida kuriant %1 trigerį, ar jis jau egzistuoja?',
'DeletingTables'				=> 'Lentelių trynimas',
'DeletingTablesEnd'				=> 'Lentelės ištrintos',
'ErrorDeletingTable'			=> 'Klaida trynant %1 lentelę. Tikėtina priežastis yra ta, kad lentelė neegzistuoja, ir tokiu atveju galite ignoruoti šį įspėjimą.',
'DeletingTable'					=> 'Trinama %1 lentelė',
'NextStep'						=> 'Kito žingsnio metu diegimo programa bandys parašyti atnaujintą konfigūracijos failą %1. Įsitikinkite, kad žiniatinklio serveris turi rašymo teises į failą, priešingu atveju turėsite jį redaguoti rankiniu būdu. Dar kartą žr. <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> išsamesnėms informacijoms.',

/*
   Write Config Page
*/
'write-config'					=> 'Įrašyti konfigūracijos failą',
'FinalStep'						=> 'Paskutinis žingsnis',
'Writing'						=> 'Rašomas konfigūracijos failas',
'RemovingWritePrivilege'		=> 'Atšaukiama rašymo teisė',
'InstallationComplete'			=> 'Diegimas baigtas',
'ThatsAll'						=> 'Tai viskas! Dabar galite <a href="%1">žiūrėti savo WackoWiki svetainę</a>.',
'SecurityConsiderations'		=> 'Saugumo aspektai',
'SecurityRisk'					=> 'Rekomenduojama dabar, failui jau parašius, atšaukti rašymo teisę į %1. Failo palikimas rašomu gali būti saugumo rizika!<br>t. y. %2',
'RemoveSetupDirectory'			=> 'Diegimo procesui baigus, turėtumėte ištrinti katalogą %1.',
'ErrorGivePrivileges'			=> 'Nepavyko parašyti konfigūracijos failo %1. Turėsite suteikti savo žiniatinklio serveriui laikiną rašymo teisę į Jūsų WackoWiki katalogą arba tuščią failą, vadinamą %1<br>%2.<br><br> Nepamirškite vėliau atšaukti rašymo teisės, t. y. <br>%3.<br><br>',
'ErrorPrivilegesInstall'		=> 'Jei dėl bet kurios priežasties negalite to padaryti, turėsite nukopijuoti žemiau esantį tekstą į naują failą ir įrašyti / įkelti jį kaip %1 į WackoWiki katalogą. Kai tai atliksite, Jūsų WackoWiki svetainė turėtų veikti. Jei ne, apsilankykite <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>',
'ErrorPrivilegesUpgrade'		=> 'Kai tai atliksite, Jūsų WackoWiki svetainė turėtų veikti. Jei ne, apsilankykite <a href="https://wackowiki.org/doc/Doc/English/Upgrade" target="_blank">WackoWiki:Doc/English/Upgrade</a>',
'WrittenAt'						=> 'parašyta ',
'DontChange'					=> 'nekeiskite wacko_version rankiniu būdu!',
'ConfigDescription'				=> 'išsamesnis aprašymas: https://wackowiki.org/doc/Doc/English/Configuration',
'TryAgain'						=> 'Bandyti dar kartą',

];
