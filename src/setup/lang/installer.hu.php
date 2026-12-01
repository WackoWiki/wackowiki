<?php
$lang = [

/*
 Language Settings
 */
	'LangISO'		=> 'hu',
	'LangLocale'	=> 'hu_HU',
	'LangName'		=> 'Magyar',
	'LangDir'		=> 'ltr',

	/*
	 Config Defaults

	 localized page tags (no spaces)
	 */
	'ConfigDefaults'	=> [
		'category_page'		=> 'Kategória',
		'groups_page'		=> 'Csoportok',
		'users_page'		=> 'Felhasználók',
		'tools_page'		=> 'Eszközök',

		'search_page'		=> 'Keresés',
		'login_page'		=> 'Bejelentkezés',
		'account_page'		=> 'Beállítások',
		'registration_page'	=> 'Regisztráció',
		'password_page'		=> 'Jelszó',

		'whatsnew_page'		=> 'MiAzUj',
		'changes_page'		=> 'FrissVáltoztatások',
		'comments_page'		=> 'UtolsóMegjegyzések',
		'index_page'		=> 'OldalIndex',

		'random_page'		=> 'LapTalálomra',
		#'help_page'			=> 'Help',
		#'terms_page'		=> 'Terms',
		#'privacy_page'		=> 'Privacy',
	],

	/*
	 Generic Page Text
	 */
	'TitleInstallation'				=> 'WackoWiki telepítése',
	'TitleUpdate'					=> 'WackoWiki frissítése',
	'Continue'						=> 'Folytatás',
	'Back'							=> 'Vissza',
	'Recommended'					=> 'ajánlott',
	'InvalidAction'					=> 'Érvénytelen művelet',

	/*
	 Locking Check
	 */
	'LockAuthorization'				=> 'Hitelesítés',
	'LockAuthorizationInfo'			=> 'Kérjük, írja be a %1 fájlban elmentett jelszót.',
	'LockPassword'					=> 'Jelszó:',
	'LockLogin'						=> 'Belépés',
	'LockPasswordInvalid'			=> 'Érvénytelen jelszó.',
	'LockedTryLater'				=> 'Ez a weboldal jelenleg frissítés alatt áll. Kérjük, próbálja meg később újra.',
	'EmptyAuthFile'					=> 'Hiányzik vagy üres a %1 fájl. Kérjük, hozza létre a fájlt, és állítson be jelszót abban a fájlban.',


	/*
	 Language Selection Page
	 */
	'lang'							=> 'Nyelvi beállítások',
	'PleaseUpgradeToR6'				=> 'Úgy tűnik, hogy a WackoWiki %1 régi verzióját használja. A WackoWiki erre a kiadásra való frissítéséhez először a telepítést %2 verzióra kell frissítenie.',
	'UpgradeFromWacko'				=> 'Üdvözöljük a WackoWikiben! Úgy tűnik, hogy a WackoWiki %1 verziójáról %2-ra frissít. A következő oldalak végigvezetik Önt a frissítési folyamaton.',
	'FreshInstall'					=> 'Üdvözöljük a WackoWikiben! A WackoWiki %1 telepítését készül végrehajtani. A következő néhány oldal végigvezeti Önt a telepítési folyamaton.',
	'PleaseBackup'					=> 'Kérjük, a frissítési folyamat megkezdése előtt <strong>készítsen biztonsági másolatot</strong> az adatbázisról, a konfigurációs fájlról és az összes megváltozott fájlról, például azokról, amelyeken javítások vannak. Ez megmenthet a nagy fejfájástól.',
	'LangDesc'						=> 'Válasszon nyelvet a telepítési folyamathoz. Ezt a nyelvet fogja használni a WackoWiki telepítés alapértelmezett nyelveként is.',

	/*
	 System Requirements Page
	 */
	'version-check'					=> 'Rendszerkövetelmények',
	'PhpVersion'					=> 'PHP verzió',
	'PhpDetected'					=> 'Érzékelt PHP',
	'ModRewrite'					=> 'Apache Rewrite Extension (opcionális)',
	'ModRewriteInstalled'			=> 'Települve van a Rewrite Extension (mod_rewrite)?',
	'Database'						=> 'Adatbázis',
	'PhpExtensions'					=> 'PHP-kiterjesztések',
	'Permissions'					=> 'Jogosultságok',
	'ReadyToInstall'				=> 'Készen áll a telepítésre?',
	'Requirements'					=> 'A szerverének meg kell felelnie az alább felsorolt követelményeknek.',
	'OK'							=> 'OK',
	'Problem'						=> 'Probléma',
	'Example'						=> 'Példa',
	'NotePhpExtensions'				=> '',
	'ErrorPhpExtensions'			=> 'Úgy tűnik, hogy a PHP telepítéséből hiányoznak a WackoWiki által megkövetelt, megjelölt PHP-kiterjesztések.',
	'PcreWithoutUtf8'				=> 'Úgy tűnik, hogy a PHP PCRE modulja PCRE_UTF8 támogatás nélkül lett fordítva.',
	'NotePermissions'				=> 'A telepítő megpróbálja a konfigurációs adatokat a %1 fájlba írni, amely a WackoWiki katalógusában található. Annak érdekében, hogy ez működjön, biztosítsa, hogy a webkiszolgáló írási jogosultsággal rendelkezzen a fájlhoz. Ha ezt nem tudja megtenni, manuálisan kell szerkesztenie a fájlt (a telepítő elmondja, hogyan).<br><br>További részletekért lásd: <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>.',
	'ErrorPermissions'				=> 'Úgy tűnik, hogy a telepítő nem tudja automatikusan beállítani a WackoWiki megfelelő működéséhez szükséges fájlengedélyeket. A telepítés folyamán később a rendszer kéri, hogy manuálisan állítsa be a szükséges fájlengedélyeket a szerveren.',
	'ErrorMinPhpVersion'			=> 'A PHP verziónak nagyobbnak kell lennie, mint a %1, úgy tűnik, hogy a szerverén egy korábbi verzió fut. A WackoWiki helyes működéséhez frissítenie kell egy újabb PHP verzióra.',
	'Ready'							=> 'Gratulálunk, úgy tűnik, hogy a szervere képes futtatni a WackoWiki-t. A következő néhány oldal végigvezeti Önt a konfigurációs folyamaton.',

	/*
	 Site Config Page
	 */
	'config-site'					=> 'Honlap konfiguráció',
	'SiteName'						=> 'Wiki neve',
	'SiteNameDesc'					=> 'Adja meg a Wiki oldal nevét.',
	'SiteNameDefault'				=> 'SajátWiki',
	'HomePage'						=> 'Címlap',
	'HomePageDesc'					=> 'Adja meg a kívánt címlap nevét. Ez lesz az alapértelmezett oldal, amelyet a felhasználók a site megnyitásakor látnak, és <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiNév</a> formátumban kell megadni.',
	'HomePageDefault'				=> 'Címlap',
	'MultiLang'						=> 'Többnyelvű mód',
	'MultiLangDesc'					=> 'A többnyelvű mód lehetővé teszi, hogy egyetlen telepítésen belül különböző nyelvi beállításokkal rendelkező oldalak jelenjenek meg. Ha ez a mód engedélyezve van, akkor a telepítő létrehozza a kezdeti menüelemeket a disztribúcióban elérhető összes nyelvhez.',
	'AllowedLang'					=> 'Engedélyezett nyelvek',
	'AllowedLangDesc'				=> 'Javasoljuk, hogy csak azt a nyelvkészletet válassza, amelyet használni szeretne, egyébként minden nyelvet kiválasztva.',
	'AclMode'						=> 'Alapértelmezett ACL-beállítások',
	'AclModeDesc'					=> '',
	'PublicWiki'					=> 'Nyilvános Wiki (mindenki olvashatja, regisztrált felhasználók írhatnak és kommentálhatnak)',
	'PrivateWiki'					=> 'Privát Wiki (olvasni, írni, kommentelni csak regisztrált felhasználók számára)',
	'Admin'							=> 'Adminisztrátor neve',
	'AdminDesc'						=> 'Adja meg az adminisztrátor felhasználónevét. Ennek <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiNév</a> formátumbunak kell lennie (pl. <code>WikiAdmin</code>).',
	'NameAlphanumOnly'				=> 'A felhasználónévnek %1 és %2 karakter közötti hosszúságúnak kell lennie, és csak alfanumerikus karaktereket használhat. A nagybetűk megengedettek.',
	'NameCamelCaseOnly'				=> 'A felhasználónévnek %1 és %2 karakter közötti hosszúságúnak kell lennie, WikiNév formátumban.',
	'Password'						=> 'Adminisztrátor jelszava',
	'PasswordDesc'					=> 'Válasszon egy jelszót az adminisztrátor számára, legalább %1 karakterrel.',
	'PasswordConfirm'				=> 'Jelszó újra:',
	'Mail'							=> 'Adminisztrátor e-mail címe',
	'MailDesc'						=> 'Írja be az adminisztrátor e-mail címét.',
	'Base'							=> 'Alap URL',
	'BaseDesc'						=> 'A WackoWiki site alap URL-je. Az oldalnevek hozzáfűződnek, ezért ha a mod_rewrite módot használja, a címnek perjellel kell végződnie, azaz.',
	'Rewrite'						=> 'Átirányítási mód',
	'RewriteDesc'					=> 'Az átirányítási módnak engedélyezve kell lennie, ha a WackoWiki-t URL-átírással használja.',
	'Enabled'						=> 'Engedélyezve:',
	'ErrorAdminEmail'				=> 'Érvényes adminisztrátor e-mail címet kell megadnia!',
	'ErrorAdminPasswordMismatch'	=> 'A jelszavak nem egyeznek!',
	'ErrorAdminPasswordShort'		=> 'Az adminisztrátor jelszava túl rövid, a minimális hossz %1 karakter!',
	'ModRewriteStatusUnknown'		=> 'A telepítő nem tudja ellenőrizni, hogy a mod_rewrite engedélyezve van-e, de ez nem jelenti azt, hogy le van tiltva.',

	/*
	 Database Config Page
	 */
	'config-database'				=> 'Adatbázis konfiguráció',
	'DbDriver'						=> 'Illesztőprogram',
	'DbDriverDesc'					=> 'A használni kívánt adatbázis-illesztőprogram.',
	'DbSqlMode'						=> 'SQL mód',
	'DbSqlModeDesc'					=> 'A használni kívánt SQL mód.',
	'DbVendor'						=> 'Szállító',
	'DbVendorDesc'					=> 'A használt adatbázis szállítója.',
	'DbCharset'						=> 'Karakterkészlet',
	'DbCharsetDesc'					=> 'A használni kívánt adatbázis karakterkészlete.',
	'DbEngine'						=> 'Motor',
	'DbEngineDesc'					=> 'A használni kívánt adatbázismotor.',
	'DbHost'						=> 'Kiszolgáló',
	'DbHostDesc'						=> 'Az a kiszolgáló, amelyen az adatbáziskiszolgáló fut. Általában <code>127.0.0.1</code> vagy <code>localhost</code> (azaz ugyanaz a gép, amelyen a WackoWiki site található).',
	'DbPort'						=> 'Port (opcionális)',
	'DbPortDesc'						=> 'Az a portszám, amelyen keresztül az adatbáziskiszolgáló elérhető. Hagyja üresen az alapértelmezett portszám használatához.',
	'DbName'						=> 'Adatbázis neve',
	'DbNameDesc'						=> 'Az adatbázis, amelyet a WackoWiki használjon. Ennek az adatbázisnak már léteznie kell, mielőtt folytatja!',
	'DbNameSqliteDesc'				=> 'Az adatkönyvtár és a fájlnév, amelyet az SQLite használjon a WackoWiki számára.',
	'DbNameSqliteHelp'				=> 'Az SQLite az összes adatot egyetlen fájlban tárolja.<br><br>A megadott könyvtárnak a telepítés során írható állapotúnak kell lennie a webszerver számára.<br><br>A könyvtár <strong>nem</strong> lehet elérhető a weben keresztül. <br><br>A telepítő egy <code>.htaccess</code> fájlt is létrehoz, de ha ez nem sikerül, akkor valaki hozzáférhet a nyers adatbázisához.<br>Ez magában foglalja a nyers felhasználói adatokat (e-mail címek, hash-elt jelszavak), valamint a védett oldalakat és a wiki egyéb korlátozott adatait.<br><br>Fontolja meg, hogy az adatbázist egy teljesen más helyre helyezi, például a <code>/var/lib/wackowiki/yourwiki</code> mappába.',
	'DbUser'						=> 'Felhasználónév',
	'DbUserDesc'						=> 'Az adatbázisához való csatlakozáshoz használt felhasználó neve.',
	'DbPassword'					=> 'Jelszó',
	'DbPasswordDesc'				=> 'Az adatbázisához való csatlakozáshoz használt felhasználó jelszava.',
	'Prefix'						=> 'Tábla előtag',
	'PrefixDesc'						=> 'A WackoWiki által használt összes tábla előtagja. Ez lehetővé teszi, hogy ugyanazt az adatbázist használva több WackoWiki telepítést is futtasson, ha különböző tábla-előtagokat állít be (pl. wacko_).',
	'ErrorNoDbDriverDetected'		=> 'Nem található adatbázis-illesztőprogram, kérjük, kapcsolja be a mysqli vagy a pdo_mysql kiterjesztést a php.ini fájlban.',
	'ErrorNoDbDriverSelected'		=> 'Nincs kiválasztva adatbázis-illesztőprogram, kérjük, válasszon egyet a listából.',
	'DeleteTables'					=> 'Törli a meglévő táblákat?',
	'DeleteTablesDesc'				=> 'FIGYELEM! Ha folytatja ezt a beállítást, akkor az összes aktuális wiki adat törlődik az adatbázisból. Ezt nem lehet visszavonni, ha manuálisan nem állítja vissza az adatokat egy biztonsági másolatból.',
	'ConfirmTableDeletion'			=> 'Biztosan törli az összes jelenlegi wiki táblázatot?',

	/*
	 Database Installation Page
	 */
	'install-database'				=> 'Adatbázis telepítése',
	'TestingConfiguration'			=> 'A konfiguráció tesztelése',
	'TestConnectionString'			=> 'Az adatbázis-kapcsolat beállításainak tesztelése',
	'TestDatabaseExists'			=> 'Ellenőrzés, hogy létezik-e a megadott adatbázis',
	'TestDatabaseVersion'			=> 'Az adatbázis minimális verziókövetelményeinek ellenőrzése',
	'SqliteFileExtensionError'		=> 'Kérjük, használja az alábbi fájlkiterjesztések egyikét: db, sdb, sqlite.',
	'SqliteParentUnwritableGroup'	=> 'Nem hozható létre a(z) <code>%1</code> adatkönyvtár, mert a webszerver nem írhat a szülőkönyvtárba <code>%2</code>.<br><br>A telepítő megállapította, hogy mely felhasználó futtatja a webszervert.<br>A folytatáshoz tegye írhatóvá a(z) <code>%3</code> könyvtárat.<br>Unix/Linux rendszeren tegye a következőt:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
	'SqliteParentUnwritableNogroup'	=> 'Nem hozható létre az adatok tárolásához szükséges <code>%1</code> könyvtár, mert a webszerver nem írhat a szülőkönyvtárba <code>%2</code>.<br><br>A telepítő nem tudta megállapítani, hogy melyik felhasználói fiókon fut a webszerver.<br>A folytatáshoz tegye írhatóvá ezen fiók (és más fiókok!) számára a következő könyvtárat: <code>%3</code>.<br>Unix/Linux rendszereken tegye a következőt:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
	'SqliteMkdirError'				=> 'Nem sikerült létrehozni a következő adatkönyvtárat: <code>%1</code>.<br>Ellenőrizze a helyet, majd próbálja újra.',
	'SqliteDirUnwritable'			=> 'Nem sikerült írni a következő könyvtárba: <code>%1</code>.<br>Módosítsa a jogosultságokat úgy, hogy a webszerver tudjon oda írni, majd próbálja újra.',
	'SqliteReadonly'				=> 'A következő fájl nem írható: <code>%1</code>.',
	'SqliteCantCreateDb'			=> 'Nem sikerült létrehozni a következő adatbázisfájlt: <code>%1</code>.',
	'InstallTables'					=> 'Táblák telepítése',
	'InstallAborted'				=> 'A telepítés megszakadt egy váratlan hiba miatt.',
	'ErrorLogoFile'					=> 'A logófájlt (%1) nem sikerült beolvasni. Ellenőrizze, hogy a fájl létezik-e, és olvasható-e a webkiszolgáló számára. Az adatbázis telepítése a kép méretei nélkül folytatódik.',
	'ErrorDbConnection'				=> 'Probléma merült fel az Ön által megadott adatbázis-kapcsolat részleteivel kapcsolatban. Kérjük, lépjen vissza és ellenőrizze, hogy helyesek-e.',
	'ErrorDatabaseVersion'			=> 'Az adatbázis verziója %1, de legalább %2 szükséges.',
	'To'							=> '->',
	'AlterTable'					=> 'A(z) %1 tábla módosítása',
	'InsertRecord'					=> 'Rekurdis beillesztése a(z) %1 táblába',
	'RenameTable'					=> 'A(z) %1 tábla átnevezése',
	'UpdateTable'					=> 'A(z) %1 tábla frissítése',
	'InstallDefaultData'			=> 'Alapértelmezett adatok hozzáadása',
	'InstallPagesBegin'				=> 'Alapértelmezett oldalak hozzáadása',
	'InstallPagesEnd'				=> 'Alapértelmezett oldalak hozzáadása befejezve',
	'InstallSystemAccount'			=> '<code>System</code> felhasználó hozzáadása',
	'InstallDeletedAccount'			=> '<code>Deleted</code> felhasználó hozzáadása',
	'InstallAdmin'					=> 'Adminisztrátor felhasználó hozzáadása',
	'InstallAdminSetting'			=> 'Adminisztrátor felhasználói beállítások hozzáadása',
	'InstallAdminGroup'				=> 'Adminisztrátorok csoportjának hozzáadása',
	'InstallAdminGroupMember'		=> 'Adminisztrátorok csoportjának tagjának hozzáadása',
	'InstallEverybodyGroup'			=> 'Mindenki csoport hozzáadása',
	'InstallModeratorGroup'			=> 'Moderátorok csoportjának hozzáadása',
	'InstallReviewerGroup'			=> 'Ellenőrök csoportjának hozzáadása',
	'InstallLogoImage'				=> 'Logó kép hozzáadása',
	'LogoImage'						=> 'Logó kép',
	'InstallConfigValues'			=> 'Konfigurációs értékek hozzáadása',
	'ConfigValues'					=> 'Konfigurációs értékek',
	'ErrorInsertPage'				=> 'Hiba a(z) %1 oldal beszúrása közben',
	'ErrorInsertPagePermission'		=> 'Hiba a(z) %1 oldal jogosultságainak beállítása közben',
	'ErrorInsertDefaultMenuItem'	=> 'Hiba a(z) %1 oldal alapértelmezett menüelemként való beállítása közben',
	'ErrorPageAlreadyExists'		=> 'A(z) %1 oldal már létezik',
	'ErrorAlterTable'				=> 'Hiba a(z) %1 tábla módosítása közben',
	'ErrorInsertRecord'				=> 'Hiba a rekord beszúrása közben a(z) %1 táblába',
	'ErrorRenameTable'				=> 'Hiba a(z) %1 tábla átnevezése közben',
	'ErrorUpdatingTable'			=> 'Hiba a(z) %1 tábla frissítése közben',
	'CreatingTable'					=> 'A(z) %1 tábla létrehozása',
	'CreatingIndex'					=> 'A(z) %1 index létrehozása',
	'CreatingTrigger'				=> 'A(z) %1 trigger létrehozása',
	'ErrorAlreadyExists'			=> 'A(z) %1 már létezik',
	'ErrorCreatingTable'			=> 'Hiba a(z) %1 tábla létrehozása közben, már létezik?',
	'ErrorCreatingIndex'			=> 'Hiba a(z) %1 index létrehozása közben, már létezik?',
	'ErrorCreatingTrigger'			=> 'Hiba a(z) %1 trigger létrehozása közben, már létezik?',
	'DeletingTables'				=> 'Táblák törlése',
	'DeletingTablesEnd'				=> 'Táblák törlése befejezve',
	'ErrorDeletingTable'			=> 'Hiba a(z) %1 tábla törlése közben. A legvalószínűbb ok, hogy a tábla nem létezik, ebben az esetben ezt a figyelmeztetést figyelmen kívül hagyhatja.',
	'DeletingTable'					=> 'A(z) %1 tábla törlése',
	'NextStep'						=> 'A következő lépésben a telepítő megpróbálja megírni a frissített konfigurációs fájlt (%1). Kérjük, győződjön meg róla, hogy a webkiszolgáló írási jogosultsággal rendelkezik-e a fájlhoz, különben manuálisan kell szerkesztenie. További részletekért lásd: <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>.',

	/*
	 Write Config Page
	 */
	'write-config'					=> 'Konfigurációs fájl írása',
	'FinalStep'						=> 'Utolsó lépés',
	'Writing'						=> 'A konfigurációs fájl írása',
	'RemovingWritePrivilege'		=> 'Az írási jog eltávolítása',
	'InstallationComplete'			=> 'A telepítés befejeződött',
	'ThatsAll'						=> 'Ez minden! Most már <a href="%1">megtekintheti a WackoWiki oldalát</a>.',
	'SecurityConsiderations'		=> 'Biztonsági szempontok',
	'SecurityRisk'					=> 'Javasolt, hogy a %1 fájl írási jogosultságát most ismét távolítsa el, miután az kiírásra került. A fájl írható állapotban hagyása biztonsági kockázatot jelenthet!<br>azaz %2',
	'RemoveSetupDirectory'			=> 'Most, hogy a telepítési folyamat befejeződött, törölje a %1 könyvtárat.',
	'ErrorGivePrivileges'			=> 'A konfigurációs fájlt (%1) nem sikerült megírni. Ideiglenes írási jogosultságot kell adnia a webkiszolgálónak vagy a WackoWiki katalógusnak, vagy egy üres, %1 nevű fájlnak<br>%2<br><br>Ne felejtse el később újra eltávolítani az írási jogosultságot, például így:<br>%3.<br><br>',
	'ErrorPrivilegesInstall'		=> 'Ha valamilyen okból ezt nem tudja megtenni, akkor a következő szöveget egy új fájlba kell másolnia, és a %1 néven elmentenie, majd feltöltenie a WackoWiki katalógusba. Miután ezt megtette, a WackoWiki site működni fog. Ha nem, kérjük, látogassa meg a következő oldalt: <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>',
	'ErrorPrivilegesUpgrade'		=> 'Miután ezt megtette, a WackoWiki site működni fog. Ha nem, kérjük, látogassa meg a következő oldalt: <a href="https://wackowiki.org/doc/Doc/English/Upgrade" target="_blank">WackoWiki:Doc/English/Upgrade</a>',
	'WrittenAt'						=> 'íródott: ',
	'DontChange'					=> 'ne változtassa meg kézzel a wacko_version értékét!',
	'ConfigDescription'				=> 'részletes leírás: https://wackowiki.org/doc/Doc/English/Configuration',
	'TryAgain'						=> 'Próbálja újra',

];