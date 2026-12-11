<?php
$lang = [

/*
   Language Settings
*/
'LangISO'		=> 'sk',
'LangLocale'	=> 'sk_SK',
'LangName'		=> 'Slovenčina',
'LangDir'		=> 'ltr',

/*
   Config Defaults

   localized page tags (no spaces)
*/
'ConfigDefaults'	=> [
	'category_page'		=> 'Kategorie',
	'groups_page'		=> 'Skupiny',
	'users_page'		=> 'Používatelia',
	'tools_page'		=> 'Nástroje',

	'search_page'		=> 'Hľadať',
	'login_page'		=> 'Prihlásiť',
	'account_page'		=> 'Nastavenia',
	'registration_page'	=> 'Registrácia',
	'password_page'		=> 'Heslo',

	'whatsnew_page'		=> 'ČoJeNové',
	'changes_page'		=> 'PoslednéZmeny',
	'comments_page'		=> 'NedávnoOkomentované',
	'index_page'		=> 'IndexStránok',

	'random_page'		=> 'NáhodnáStránka',
	#'help_page'			=> 'Help',
	#'terms_page'		=> 'Terms',
	#'privacy_page'		=> 'Privacy',
],

/*
   Generic Page Text
*/
'TitleInstallation'				=> 'Inštalácia WackoWiki',
'TitleUpdate'					=> 'Aktualizácia WackoWiki',
'Continue'						=> 'Pokračovať',
'Back'							=> 'Späť',
'Recommended'					=> 'odporúčané',
'InvalidAction'					=> 'Neplatná akcia',

/*
   Locking Check
 */
'LockAuthorization'				=> 'Autorizácia',
'LockAuthorizationInfo'			=> 'Zadajte prosím heslo, ktoré ste uložili do súboru %1.',
'LockPassword'					=> 'Heslo:',
'LockLogin'						=> 'Prihlásiť',
'LockPasswordInvalid'			=> 'Neplatné heslo.',
'LockedTryLater'				=> 'Tento web je momentálne aktualizovaný. Skúste to prosím neskôr.',
'EmptyAuthFile'					=> 'Chýbajúci alebo prázdny súbor %1. Vytvorte súbor a nastavte doň heslo.',


/*
   Language Selection Page
*/
'lang'							=> 'Nastavenie jazyka',
'PleaseUpgradeToR6'				=> 'Zdá sa, že používate starú verziu WackoWiki %1. Ak chcete aktualizovať na túto verziu WackoWiki, musíte najskôr aktualizovať svoju inštaláciu na %2.',
'UpgradeFromWacko'				=> 'Vitajte vo WackoWiki! Zdá sa, že aktualizujete z WackoWiki %1 na %2. Nasledujúcich niekoľko stránok vás prevedie procesom aktualizácie.',
'FreshInstall'					=> 'Vitajte vo WackoWiki! Chystáte sa nainštalovať WackoWiki %1. Nasledujúcich niekoľko stránok vás prevedie inštalačným procesom.',
'PleaseBackup'					=> 'Prosím, <strong>zálohujte</strong> svoju databázu, konfiguračný súbor a všetky zmenené súbory, napríklad tie, do ktorých boli aplikované lokálne úpravy a patche, a to ešte pred začiatkom procesu aktualizácie. Môže vás to ušetriť od veľkých problémov.',
'LangDesc'						=> 'Vyberte prosím jazyk inštalačného procesu. Tento jazyk sa použije aj ako predvolený jazyk vašej inštalácie WackoWiki.',

/*
   System Requirements Page
*/
'version-check'					=> 'Systémové požiadavky',
'PhpVersion'					=> 'Verzia PHP',
'PhpDetected'					=> 'Zistená verzia PHP',
'ModRewrite'					=> 'Rozšírenie Apache Rewrite (voliteľné)',
'ModRewriteInstalled'			=> 'Je nainštalované rozšírenie Rewrite (mod_rewrite)?',
'Database'						=> 'Databáza',
'PhpExtensions'					=> 'Rozšírenia PHP',
'Permissions'					=> 'Oprávnenia',
'ReadyToInstall'				=> 'Pripravené na inštaláciu?',
'Requirements'					=> 'Váš server musí spĺňať požiadavky uvedené nižšie.',
'OK'							=> 'OK',
'Problem'						=> 'Problém',
'Example'						=> 'Príklad',
'NotePhpExtensions'				=> '',
'ErrorPhpExtensions'			=> 'Zdá sa, že vo vašej inštalácii PHP chýbajú uvedené rozšírenia PHP, ktoré WackoWiki vyžaduje.',
'PcreWithoutUtf8'				=> 'PCRE nie je skompilovaný s podporou UTF-8.',
'NotePermissions'				=> 'Tento inštalátor sa pokúsi zapísať konfiguračné údaje do súboru %1 umiestneného v adresári WackoWiki. Aby to fungovalo, musíte sa uistiť, že webový server má prístup k zápisu do tohto súboru. Ak to neviete zabezpečiť, budete musieť súbor upraviť ručne (inštalátor vám poradí ako).<br><br>Podrobnosti nájdete v <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>.',
'ErrorPermissions'				=> 'Zdá sa, že inštalátor nedokáže automaticky nastaviť požadované oprávnenia súborov, aby WackoWiki fungovala správne. V inštalačnom procese budete vyzvaní, aby ste požadované oprávnenia súborov na svojom serveri nastavili ručne.',
'ErrorMinPhpVersion'			=> 'Verzia PHP musí byť väčšia ako %1. Zdá sa, že váš server používa staršiu verziu. Aby WackoWiki fungovala správne, musíte aktualizovať na novšiu verziu PHP.',
'Ready'							=> 'Blahoželáme, zdá sa, že váš server je schopný spustiť WackoWiki. Nasledujúcich niekoľko stránok vás prevedie konfiguračným procesom.',

/*
   Site Config Page
*/
'config-site'					=> 'Nastavenie webu',
'SiteName'						=> 'Názov wiki',
'SiteNameDesc'					=> 'Zadajte názov vášho wiki webu.',
'SiteNameDefault'				=> 'MyWikiSite',
'HomePage'						=> 'Domovská stránka',
'HomePageDesc'					=> 'Zadajte meno, ktoré má mať vaša domovská stránka. Toto bude predvolená stránka, ktorú uvidia používatelia pri návšteve vášho webu, a mala by byť <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="Zobraziť pomoc" target="_blank">WikiName</a>.',
'HomePageDefault'				=> 'Domovská stránka',
'MultiLang'						=> 'Viacjazyčný režim',
'MultiLangDesc'					=> 'Viacjazyčný režim umožňuje mať v rámci jednej inštalácie stránky s rôznym nastavením jazyka. Ak je tento režim povolený, inštalátor vytvorí počiatočné položky menu pre všetky jazyky dostupné v distribúcii.',
'AllowedLang'					=> 'Povolené jazyky',
'AllowedLangDesc'				=> 'Odporúča sa vybrať iba sadu jazykov, ktoré chcete používať, inak budú vybraté všetky jazyky.',
'AclMode'						=> 'Predvolené nastavenia ACL',
'AclModeDesc'					=> '',
'PublicWiki'					=> 'Verejná wiki (čítanie pre všetkých, zápis a komentovanie pre registrovaných používateľov)',
'PrivateWiki'					=> 'Súkromná wiki (čítanie, zápis a komentovanie iba pre registrovaných používateľov)',
'Admin'							=> 'Meno administrátora',
'AdminDesc'						=> 'Zadajte používateľské meno administrátora. Mala by to byť <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="Zobraziť pomoc" target="_blank">WikiName</a> (napr. <code>WikiAdmin</code>).',
'NameAlphanumOnly'				=> 'Používateľské meno musí mať dĺžku od %1 do %2 znakov a používať iba alfanumerické znaky. Veľké písmená sú v poriadku.',
'NameCamelCaseOnly'				=> 'Používateľské meno musí mať dĺžku od %1 do %2 znakov a byť vo formáte WikiName.',
'Password'						=> 'Heslo administrátora',
'PasswordDesc'					=> 'Zvoľte heslo administrátora s minimálne %1 znakmi.',
'PasswordConfirm'				=> 'Zopakujte heslo:',
'Mail'							=> 'E-mailová adresa administrátora',
'MailDesc'						=> 'Zadajte e-mailovú adresu administrátora.',
'Base'							=> 'Základná URL',
'BaseDesc'						=> 'Základná URL vášho webu WackoWiki. K URL sa pripájajú názvy stránok, takže ak používate mod_rewrite, adresa by mala končiť lomítkom, teda',
'Rewrite'						=> 'Režim Rewrite',
'RewriteDesc'					=> 'Režim Rewrite by mal byť povolený, ak používate WackoWiki s prepisom URL.',
'Enabled'						=> 'Povolené:',
'ErrorAdminEmail'				=> 'Zadali ste neplatnú e-mailovú adresu!',
'ErrorAdminPasswordMismatch'	=> 'Heslá sa nezhodujú!.',
'ErrorAdminPasswordShort'		=> 'Heslo administrátora je príliš krátke! Minimálna dĺžka je %1 znakov.',
'ModRewriteStatusUnknown'		=> 'Inštalátor nedokáže overiť, či je mod_rewrite zapnutý. To však neznamená, že je vypnutý.',

/*
   Database Config Page
*/
'config-database'				=> 'Nastavenie databázy',
'DbDriver'						=> 'Ovládač',
'DbDriverDesc'					=> 'Ovládač databázy, ktorý chcete použiť.',
'DbSqlMode'						=> 'Režim SQL',
'DbSqlModeDesc'					=> 'Režim SQL, ktorý chcete použiť.',
'DbVendor'						=> 'Dodávateľ',
'DbVendorDesc'					=> 'Dodávateľ databázy, ktorý používate.',
'DbCharset'						=> 'Znaková sada',
'DbCharsetDesc'					=> 'Znaková sada databázy, ktorú chcete použiť.',
'DbEngine'						=> 'Motor',
'DbEngineDesc'					=> 'Databázový modul, ktorý chcete použiť.',
'DbHost'						=> 'Hostiteľ',
'DbHostDesc'					=> 'Hostiteľ, na ktorom beží váš databázový server, zvyčajne <code>127.0.0.1</code> alebo <code>localhost</code> (teda ten istý počítač, na ktorom beží váš wiki web WackoWiki).',
'DbPort'						=> 'Port (voliteľné)',
'DbPortDesc'					=> 'Číslo portu, cez ktorý je prístupný váš databázový server. Nechajte prázdne, ak chcete použiť predvolené číslo portu.',
'DbName'						=> 'Názov databázy',
'DbNameDesc'					=> 'Databáza, ktorú má WackoWiki používať. Táto databáza už musí existovať, skôr než budete pokračovať!',
'DbNameSqliteDesc'				=> 'Adresár údajov a názov súboru, ktorý má SQLite použiť pre WackoWiki.',
'DbNameSqliteHelp'				=> 'SQLite uchováva všetky údaje v jedinom súbore.<br><br>Adresár, ktorý zadáte, musí byť počas inštalácie zapisovateľný webovým serverom.<br><br>Nesmie byť <strong>dostupný</strong> cez web.<br><br>Inštalátor k nemu zapíše súbor <code>.htaccess</code>, ale ak to zlyhá, niekto môže získať prístup k vašej nespracovanej databáze.<br>To zahŕňa nespracované používateľské údaje (e-mailové adresy, hashované heslá) ako aj chránené stránky a ďalšie obmedzené údaje na wiki.<br><br>Zvážte umiestnenie databázy niekam inam, napríklad do <code>/var/lib/wackowiki/yourwiki</code>.',
'DbUser'						=> 'Používateľské meno',
'DbUserDesc'					=> 'Meno používateľa, ktorý sa používa na pripojenie k databáze.',
'DbPassword'					=> 'Heslo',
'DbPasswordDesc'				=> 'Heslo používateľa, ktorý sa používa na pripojenie k databáze.',
'Prefix'						=> 'Predpona tabuliek',
'PrefixDesc'					=> 'Predpona všetkých tabuliek, ktoré používa WackoWiki. To vám umožňuje spúšťať viac inštalácií WackoWiki v tej istej databáze tým, že im nastavíte rôzne predpony tabuliek (napr. wacko_).',
'ErrorNoDbDriverDetected'		=> 'Nebol zistený žiadny ovládač databázy, povoľte prosím v súbore php.ini rozšírenie mysqli alebo pdo_mysql.',
'ErrorNoDbDriverSelected'		=> 'Nebol vybraný žiadny ovládač databázy, vyberte prosím jeden zo zoznamu.',
'DeleteTables'					=> 'Vymazať existujúce tabuľky?',
'DeleteTablesDesc'				=> 'POZOR! Ak budete pokračovať s touto voľbou, všetky súčasné údaje wiki budú vymazané z vašej databázy. Toto sa nedá vrátiť späť a budete musieť ručne obnoviť údaje zo zálohy.',
'ConfirmTableDeletion'			=> 'Naozaj chcete vymazať všetky súčasné tabuľky wiki?',

/*
   Database Installation Page
*/
'install-database'				=> 'Inštalácia databázy',
'TestingConfiguration'			=> 'Testovanie konfigurácie',
'TestConnectionString'			=> 'Testovanie nastavenia pripojenia k databáze',
'TestDatabaseExists'			=> 'Kontroluje sa, či zadaná databáza existuje',
'TestDatabaseVersion'			=> 'Kontrolujú sa minimálne požiadavky na verziu databázy',
'SqliteFileExtensionError'		=> 'Použite prosím jednu z nasledujúcich prípon súborov: db, sdb, sqlite.',
'SqliteParentUnwritableGroup'	=> 'Nie je možné vytvoriť adresár údajov <code>%1</code>, pretože nadradený adresár <code>%2</code> nie je zapisovateľný webovým serverom.<br><br>Inštalátor zistil používateľa, pod ktorým webový server beží.<br>Nastavte, aby bol adresár <code>%3</code> ním zapisovateľný, a pokračujte.<br>Na systéme Unix/Linux vykonajte:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
'SqliteParentUnwritableNogroup'	=> 'Nie je možné vytvoriť adresár údajov <code>%1</code>, pretože nadradený adresár <code>%2</code> nie je zapisovateľný webovým serverom.<br><br>Inštalátor nedokázal zistiť používateľa, pod ktorým webový server beží.<br>Nastavte, aby bol adresár <code>%3</code> zapisovateľný pre všetkých (a iných!), a pokračujte.<br>Na systéme Unix/Linux vykonajte:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
'SqliteMkdirError'				=> 'Chyba pri vytváraní adresára údajov <code>%1</code>.<br>Skontrolujte umiestnenie a skúste to znova.',
'SqliteDirUnwritable'			=> 'Do adresára <code>%1</code> nie je možné zapisovať.<br>Zmeňte jeho oprávnenia tak, aby doň mohol webový server zapisovať, a skúste to znova.',
'SqliteReadonly'				=> 'Súbor <code>%1</code> nie je zapisovateľný.',
'SqliteCantCreateDb'			=> 'Nie je možné vytvoriť súbor databázy <code>%1</code>.',
'InstallTables'					=> 'Inštalácia tabuliek',
'InstallAborted'				=> 'Inštalácia bola prerušená kvôli neočakávanej chybe.',
'ErrorLogoFile'					=> 'Nie je možné prečítať súbor loga %1. Skontrolujte, či súbor existuje a či ho webový server dokáže prečítať. Inštalácia databázy bude pokračovať bez rozmierov obrázka.',
'ErrorDbConnection'				=> 'Vyskytol sa problém s údajmi o pripojení k databáze, ktoré ste zadali; vráťte sa prosím späť a skontrolujte, či sú správne.',
'ErrorDatabaseVersion'			=> 'Verzia databázy je %1, ale vyžaduje sa aspoň %2.',
'To'							=> 'do',
'AlterTable'					=> 'Zmena tabuľky %1',
'InsertRecord'					=> 'Vkladanie záznamu do tabuľky %1',
'RenameTable'					=> 'Premenovanie tabuľky %1',
'UpdateTable'					=> 'Aktualizácia tabuľky %1',
'InstallDefaultData'			=> 'Pridávanie predvolených údajov',
'InstallPagesBegin'				=> 'Pridávanie predvolených stránok',
'InstallPagesEnd'				=> 'Pridávanie predvolených stránok dokončené',
'InstallSystemAccount'			=> 'Pridávanie používateľa <code>System</code>',
'InstallDeletedAccount'			=> 'Pridávanie používateľa <code>Deleted</code>',
'InstallAdmin'					=> 'Pridávanie používateľa administrátora',
'InstallAdminSetting'			=> 'Pridávanie predvolieb používateľa administrátora',
'InstallAdminGroup'				=> 'Pridávanie skupiny administrátorov',
'InstallAdminGroupMember'		=> 'Pridávanie člena skupiny Admins',
'InstallEverybodyGroup'			=> 'Pridávanie skupiny všetkých',
'InstallModeratorGroup'			=> 'Pridávanie skupiny moderátorov',
'InstallReviewerGroup'			=> 'Pridávanie skupiny recenzentov',
'InstallLogoImage'				=> 'Pridávanie obrázka loga',
'LogoImage'						=> 'Obrázok loga',
'InstallConfigValues'			=> 'Pridávanie konfiguračných hodnôt',
'ConfigValues'					=> 'Konfiguračné hodnoty',
'ErrorInsertPage'				=> 'Chyba pri vkladaní stránky %1',
'ErrorInsertPagePermission'		=> 'Chyba pri nastavovaní oprávnení pre stránku %1',
'ErrorInsertDefaultMenuItem'	=> 'Chyba pri nastavovaní stránky %1 ako predvolenej položky menu',
'ErrorPageAlreadyExists'		=> 'Stránka %1 už existuje',
'ErrorAlterTable'				=> 'Chyba pri zmene tabuľky %1',
'ErrorInsertRecord'				=> 'Chyba pri vkladaní záznamu do tabuľky %1',
'ErrorRenameTable'				=> 'Chyba pri premenovaní tabuľky %1',
'ErrorUpdatingTable'			=> 'Chyba pri aktualizácii tabuľky %1',
'CreatingTable'					=> 'Vytváranie tabuľky %1',
'CreatingIndex'					=> 'Vytváranie indexu %1',
'CreatingTrigger'				=> 'Vytváranie spúšťača %1',
'ErrorAlreadyExists'			=> '%1 už existuje',
'ErrorCreatingTable'			=> 'Chyba pri vytváraní tabuľky %1, už existuje?',
'ErrorCreatingIndex'			=> 'Chyba pri vytváraní indexu %1, už existuje?',
'ErrorCreatingTrigger'			=> 'Chyba pri vytváraní spúšťača %1, už existuje?',
'DeletingTables'				=> 'Mazanie tabuliek',
'DeletingTablesEnd'				=> 'Mazanie tabuliek dokončené',
'ErrorDeletingTable'			=> 'Chyba pri mazání tabuľky %1. Najpravdepodobnejšou príčinou je, že tabuľka neexistuje; v takom prípade môžete toto upozornenie ignorovať.',
'DeletingTable'					=> 'Mazanie tabuľky %1',
'NextStep'						=> 'V nasledujúcom kroku sa inštalátor pokúsi zapísať aktualizovaný konfiguračný súbor %1. Uistite sa, že webový server má prístup k zápisu do súboru, inak ho budete musieť upraviť ručne. Ešte raz, podrobnosti nájdete v <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>.',

/*
   Write Config Page
*/
'write-config'					=> 'Zapísať konfiguračný súbor',
'FinalStep'						=> 'Posledný krok',
'Writing'						=> 'Zápis konfiguračného súboru',
'RemovingWritePrivilege'		=> 'Odoberanie práva zápisu',
'InstallationComplete'			=> 'Inštalácia dokončená',
'ThatsAll'						=> 'To je všetko! Teraz môžete <a href="%1">zobražiť svoj wiki web WackoWiki</a>.',
'SecurityConsiderations'		=> 'Bezpečnostné úvahy',
'SecurityRisk'					=> 'Odporúčame, aby ste teraz, keď je súbor zapísaný, odobrali právo zápisu do %1. Ponechanie súboru zapisovateľného môže predstavovať bezpečnostné riziko!<br>t. j. %2',
'RemoveSetupDirectory'			=> 'Po dokončení inštalačného procesu by ste mali odstrániť adresár %1.',
'ErrorGivePrivileges'			=> 'Konfiguračný súbor %1 sa nepodarilo zapísať. Musíte dať svojmu webovému serveru dočasný prístup k zápisu do adresára WackoWiki alebo do prázdneho súboru s názvom %1<br>%2.<br><br> Nezabudnite neskôr právo zápisu opäť odobrať, t. j. <br>%3.<br><br>',
'ErrorPrivilegesInstall'		=> 'Ak to z nejakého dôvodu nemôžete urobiť, budete musieť skopírovať text nižšie do nového súboru a uložiť alebo nahrať ho ako %1 do adresára WackoWiki. Len čo tak urobíte, váš wiki web WackoWiki by mal fungovať. Ak nie, navštívte prosím <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>',
'ErrorPrivilegesUpgrade'		=> 'Len čo tak urobíte, váš wiki web WackoWiki by mal fungovať. Ak nie, navštívte prosím <a href="https://wackowiki.org/doc/Doc/English/Upgrade" target="_blank">WackoWiki:Doc/English/Upgrade</a>',
'WrittenAt'						=> 'zapísané ',
'DontChange'					=> 'wacko_version nemeniť ručne!',
'ConfigDescription'				=> 'podrobný popis: https://wackowiki.org/doc/Doc/English/Configuration',
'TryAgain'						=> 'Skúste to znova',

];
