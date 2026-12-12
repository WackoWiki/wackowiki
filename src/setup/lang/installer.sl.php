<?php
$lang = [

/*
   Language Settings
*/
'LangISO'		=> 'sl',
'LangLocale'	=> 'sl_SI',
'LangName'		=> 'Slovenščina',
'LangDir'		=> 'ltr',

/*
   Config Defaults

   localized page tags (no spaces)
*/
'ConfigDefaults'	=> [
	'category_page'		=> 'Kategorija',
	'groups_page'		=> 'Skupine',
	'users_page'		=> 'Uporabniki',
	'tools_page'		=> 'Orodja',

	'search_page'		=> 'Iskanje',
	'login_page'		=> 'Prijava',
	'account_page'		=> 'Nastavitve',
	'registration_page'	=> 'Registracija',
	'password_page'		=> 'Geslo',

	'whatsnew_page'		=> 'KajJeNovo',
	'changes_page'		=> 'NedavneSpremembe',
	'comments_page'		=> 'NedavnoKomentirano',
	'index_page'		=> 'KazaloStrani',

	'random_page'		=> 'NaključnaStran',
	#'help_page'			=> 'Help',
	#'terms_page'		=> 'Terms',
	#'privacy_page'		=> 'Privacy',
],

/*
   Generic Page Text
*/
'TitleInstallation'				=> 'Namestitev WackoWiki',
'TitleUpdate'					=> 'Posodobitev WackoWiki',
'Continue'						=> 'Nadaljuj',
'Back'							=> 'Nazaj',
'Recommended'					=> 'priporočeno',
'InvalidAction'					=> 'Neveljavno dejanje',

/*
   Locking Check
 */
'LockAuthorization'				=> 'Avtorizacija',
'LockAuthorizationInfo'			=> 'Vnesite geslo, ki ste ga shranili v datoteko %1.',
'LockPassword'					=> 'Geslo:',
'LockLogin'						=> 'Prijava',
'LockPasswordInvalid'			=> 'Neveljavno geslo.',
'LockedTryLater'				=> 'To mesto se trenutno posodablja. Poskusite znova pozneje.',
'EmptyAuthFile'					=> 'Datoteka %1 manjka ali je prazna. Ustvarite datoteko in van vnesite geslo.',


/*
   Language Selection Page
*/
'lang'							=> 'Nastavitev jezika',
'PleaseUpgradeToR6'				=> 'Zdi se, da uporabljate staro različico WackoWiki %1. Za posodobitev na to različico WackoWiki morate najprej posodobiti svojo namestitev na %2.',
'UpgradeFromWacko'				=> 'Dobrodošli v WackoWiki! Zdi se, da posodabljate z WackoWiki %1 na %2.  Naslednjih nekaj strani vas bo vodilo skozi postopek posodobitve.',
'FreshInstall'					=> 'Dobrodošli v WackoWiki! Namestili boste WackoWiki %1.  Naslednjih nekaj strani vas bo vodilo skozi postopek namestitve.',
'PleaseBackup'					=> 'Prosimo, pred začetkom postopka posodobitve naredite <strong>varnostno kopijo</strong> svoje baze podatkov, konfiguracijske datoteke in vseh spremenjenih datotek, kot so tiste z lokalnimi spremembami in popravki. To vas lahko reši velike težave.',
'LangDesc'						=> 'Izberite jezik za postopek namestitve. Ta jezik bo uporabljen tudi kot privzeti jezik vaše namestitve WackoWiki.',

/*
   System Requirements Page
*/
'version-check'					=> 'Sistemske zahteve',
'PhpVersion'					=> 'Različica PHP',
'PhpDetected'					=> 'Zaznani PHP',
'ModRewrite'					=> 'Apache Rewrite Extension (izbirno)',
'ModRewriteInstalled'			=> 'Nameščena Rewrite Extension (mod_rewrite)?',
'Database'						=> 'Baza podatkov',
'PhpExtensions'					=> 'Razširitve PHP',
'Permissions'					=> 'Dovoljenja',
'ReadyToInstall'				=> 'Pripravljeni za namestitev?',
'Requirements'					=> 'Vaš strežnik mora izpolnjevati spodaj navedene zahteve.',
'OK'							=> 'OK',
'Problem'						=> 'Težava',
'Example'						=> 'Primer',
'NotePhpExtensions'				=> '',
'ErrorPhpExtensions'			=> 'Zdi se, da vaša namestitev PHP nima zahtevanih razširititev PHP, ki jih WackoWiki potrebuje.',
'PcreWithoutUtf8'				=> 'PCRE ni preveden s podporo UTF-8.',
'NotePermissions'				=> 'Ta namestitveni program bo poskušal zapisati podatke nastavitev v datoteko %1, ki je v vaši mapi WackoWiki. Za to mora imeti spletni strežnik pravico pisanja v to datoteko.  Če tega ne morete omogočiti, boste morali datoteko urediti ročno (namestitveni program vam bo pokazal, kako).<br><br>Za podrobnosti glejte <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>.',
'ErrorPermissions'				=> 'Zdi se, da namestitveni program ne more samodejno nastaviti potrebnih dovoljenj datotek za pravilno delovanje WackoWiki. Pozneje v postopku namestitve boste pozvani, da dovoljenja za datoteke na svojem strežniku nastavite ročno.',
'ErrorMinPhpVersion'			=> 'Različica PHP mora biti večja od %1. Vaš strežnik najverjetneje uporablja starejšo različico. Za pravilno delovanje WackoWiki morate namestiti novejšo različico PHP.',
'Ready'							=> 'Čestitamo, zdi se, da vaš strežnik lahko pogoni WackoWiki. Naslednjih nekaj strani vas bo vodilo skozi postopek nastavljanja.',

/*
   Site Config Page
*/
'config-site'					=> 'Nastavitev mesta',
'SiteName'						=> 'Ime wikija',
'SiteNameDesc'					=> 'Vnesite ime svojega wiki mesta.',
'SiteNameDefault'				=> 'MojeWikiMesto',
'HomePage'						=> 'Domovna stran',
'HomePageDesc'					=> 'Vnesite ime, ki ga želite imeti za svojo domovno stran. To bo privzeta stran, ki jo bodo uporabniki videli ob obisku vašega mesta, in mora biti <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="Poglej pomoč" target="_blank">WikiName</a>.',
'HomePageDefault'				=> 'DomovnaStran',
'MultiLang'						=> 'Večjezični način',
'MultiLangDesc'					=> 'Večjezični način omogoča strani z različnimi jeikovnimi nastavitvami znotraj ene namestitve. Ko je ta način omogočen, namestitev ustvari začetne elemente menija za vse jezike, ki so na voljo v distribuciji.',
'AllowedLang'					=> 'Dovoljeni jeziki',
'AllowedLangDesc'				=> 'Priporočamo, da izberete le jezike, ki jih želite uporabljati, sicer so izbrani vsi jeziki.',
'AclMode'						=> 'Privzete nastavitve seznama dostopov',
'AclModeDesc'					=> '',
'PublicWiki'					=> 'Javni wiki (branje za vse, pisanje in komentiranje za registrirane uporabnike)',
'PrivateWiki'					=> 'Zasebni wiki (branje, pisanje in komentiranje samo za registrirane uporabnike)',
'Admin'							=> 'Ime skrbnika',
'AdminDesc'						=> 'Vnesite uporabniško ime skrbnika. To mora biti <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="Poglej pomoč" target="_blank">WikiName</a> (npr. <code>WikiAdmin</code>).',
'NameAlphanumOnly'				=> 'Uporabniško ime mora biti dolgo med %1 in %2 znaki ter uporabljati le alfanumerične znake. Velike črke so dovoljene.',
'NameCamelCaseOnly'				=> 'Uporabniško ime mora biti dolgo med %1 in %2 znaki in v obliki WikiName.',
'Password'						=> 'Geslo skrbnika',
'PasswordDesc'					=> 'Izberite geslo za skrbnika z najmanj %1 znaki.',
'PasswordConfirm'				=> 'Ponovite geslo:',
'Mail'							=> 'E-poštni naslov skrbnika',
'MailDesc'						=> 'Vnesite e-poštni naslov skrbnika.',
'Base'							=> 'Osnovni URL',
'BaseDesc'						=> 'Osnovni URL vašega mesta WackoWiki.  Imena strani se mu dodajo, zato mora biti naslov, če uporabljate mod_rewrite, končan s poševnico, tj.',
'Rewrite'						=> 'Način preusmerjanja',
'RewriteDesc'					=> 'Način preusmerjanja mora biti omogočen, če WackoWiki uporabljate s preusmerjanjem naslovov URL.',
'Enabled'						=> 'Omogočeno:',
'ErrorAdminEmail'				=> 'Vnesli ste neveljaven e-poštni naslov!',
'ErrorAdminPasswordMismatch'	=> 'Gesli se nista ujemali!.',
'ErrorAdminPasswordShort'		=> 'Geslo skrbnika je prekratko! Najmanjša dolžina je %1 znakov.',
'ModRewriteStatusUnknown'		=> 'Namestitveni program ne more preveriti, ali je mod_rewrite omogočen. To pa ne pomeni, da je onemogočen.',

/*
   Database Config Page
*/
'config-database'				=> 'Nastavitev baze podatkov',
'DbDriver'						=> 'Gonilnik',
'DbDriverDesc'					=> 'Gonilnik baze podatkov, ki ga želite uporabljati.',
'DbSqlMode'						=> 'Način SQL',
'DbSqlModeDesc'					=> 'Način SQL, ki ga želite uporabljati.',
'DbVendor'						=> 'Ponudnik',
'DbVendorDesc'					=> 'Ponudnik baze podatkov, ki ga uporabljate.',
'DbCharset'						=> 'Nabor znakov',
'DbCharsetDesc'					=> 'Nabor znakov baze podatkov, ki ga želite uporabljati.',
'DbEngine'						=> 'Mehanizem',
'DbEngineDesc'					=> 'Mehanizem baze podatkov, ki ga želite uporabljati.',
'DbHost'						=> 'Strežnik',
'DbHostDesc'					=> 'Strežnik, na katerem deluje vaša baza podatkov, običajno <code>127.0.0.1</code> ali <code>localhost</code> (tj. isti računalnik, na katerem je vaše mesto WackoWiki).',
'DbPort'						=> 'Vrata (izbirno)',
'DbPortDesc'					=> 'Številka vrat, prek katerih je dostopna vaša baza podatkov. Pustite prazno, če želite uporabiti privzeto številko vrat.',
'DbName'						=> 'Ime baze podatkov',
'DbNameDesc'					=> 'Baza podatkov, ki jo bo uporabljal WackoWiki. Ta baza mora že obstajati, preden nadaljujete!',
'DbNameSqliteDesc'				=> 'Mapa podatkov in ime datoteke, ki jih bo SQLite uporabljal za WackoWiki.',
'DbNameSqliteHelp'				=> 'SQLite hrani vse podatke v eni datoteki.<br><br>Mapa, ki jo podate, mora biti med namestitvijo zapisljiva za spletni strežnik.<br><br>Ne sme biti <strong>dostopna</strong> prek spleta.<br><br>Namestitveni program bo z njo zapisal datoteko <code>.htaccess</code>, vendar če to ne uspe, lahko kdo dostopa do vaše surove baze podatkov.<br>To vključuje surove uporabniške podatke (e-poštne naslove, zgoščena gesla) ter zaščitene strani in druge omejene podatke v wikiju.<br><br>Razmislite, da bi bazo postavili kam drugam, na primer v <code>/var/lib/wackowiki/yourwiki</code>.',
'DbUser'						=> 'Uporabniško ime',
'DbUserDesc'					=> 'Ime uporabnika, ki se uporablja za povezavo z bazo podatkov.',
'DbPassword'					=> 'Geslo',
'DbPasswordDesc'				=> 'Geslo uporabnika, ki se uporablja za povezavo z bazo podatkov.',
'Prefix'						=> 'Predpona tabel',
'PrefixDesc'					=> 'Predpona vseh tabel, ki jih uporablja WackoWiki. To vam omogoča, da z isto bazo podatkov zaženete več namestitev WackoWiki, če jih nastavite z različnimi predponami tabel (npr. wacko_).',
'ErrorNoDbDriverDetected'		=> 'Noben gonilnik baze podatkov ni bil zaznan, prosimo omogočite razširitvi mysqli ali pdo_mysql v datoteki php.ini.',
'ErrorNoDbDriverSelected'		=> 'Gonilnik baze podatkov ni izbran, prosimo izberite enega s seznama.',
'DeleteTables'					=> 'Izbrišem obstoječe tabele?',
'DeleteTablesDesc'				=> 'POZOR! Če nadaljujete z izbrano možnostjo, bodo vsi trenutni podatki wikija izbrisani iz vaše baze podatkov.  Tega ni mogoče razveljaviti in podatke boste morali ročno obnoviti iz varnostne kopije.',
'ConfirmTableDeletion'			=> 'Ali res želite izbrisati vse trenutne tabele wikija?',

/*
   Database Installation Page
*/
'install-database'				=> 'Namestitev baze podatkov',
'TestingConfiguration'			=> 'Preizkušanje nastavitev',
'TestConnectionString'			=> 'Preizkušanje nastavitev povezave z bazo podatkov',
'TestDatabaseExists'			=> 'Preverjanje, ali navedena baza podatkov obstaja',
'TestDatabaseVersion'			=> 'Preverjanje minimalnih zahtev za različico baze podatkov',
'SqliteFileExtensionError'		=> 'Prosimo, uporabite eno od naslednjih pripon datotek db, sdb, sqlite.',
'SqliteParentUnwritableGroup'	=> 'Mape podatkov <code>%1</code> ni mogoče ustvariti, ker nadrejena mapa <code>%2</code> ni zapisljiva za spletni strežnik.<br><br>Namestitveni program je določil uporabnika, pod katerim deluje vaš spletni strežnik.<br>Za nadaljevanje omogočite zapisovanje v mapo <code>%3</code> temu uporabniku.<br>Na sistemu Unix/Linux naredite:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
'SqliteParentUnwritableNogroup'	=> 'Mape podatkov <code>%1</code> ni mogoče ustvariti, ker nadrejena mapa <code>%2</code> ni zapisljiva za spletni strežnik.<br><br>Namestitveni program ni mogel določiti uporabnika, pod katerim deluje vaš spletni strežnik.<br>Za nadaljevanje omogočite zapisovanje v mapo <code>%3</code> vsem (in drugim!).<br>Na sistemu Unix/Linux naredite:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
'SqliteMkdirError'				=> 'Napaka pri ustvarjanju mape podatkov <code>%1</code>.<br>Preverite lokacijo in poskusite znova.',
'SqliteDirUnwritable'			=> 'V mapo <code>%1</code> ni mogoče zapisovati.<br>Spremenite njena dovoljenja, da lahko spletni strežnik vanjo zapisuje, in poskusite znova.',
'SqliteReadonly'				=> 'Datoteka <code>%1</code> ni zapisljiva.',
'SqliteCantCreateDb'			=> 'Datoteke baze podatkov <code>%1</code> ni bilo mogoče ustvariti.',
'InstallTables'					=> 'Nameščanje tabel',
'InstallAborted'				=> 'Namestitev je bila ustavljena zaradi nepričakovane napake.',
'ErrorLogoFile'					=> 'Datoteke logotipa %1 ni bilo mogoče prebrati. Preverite, ali datoteka obstaja in ali jo spletni strežnik lahko prebere. Namestitev baze podatkov se bo nadaljevala brez dimenzij slike.',
'ErrorDbConnection'				=> 'Pri podatkih za povezavo z bazo podatkov je prišlo do težave, prosimo, se vrnite in preverite, ali so pravilni.',
'ErrorDatabaseVersion'			=> 'Različica baze podatkov je %1, zahtevana pa je najmanj %2.',
'To'							=> 'na',
'AlterTable'					=> 'Spreminjanje tabele %1',
'InsertRecord'					=> 'Vstavljanje zapisa v tabelo %1',
'RenameTable'					=> 'Preimenovanje tabele %1',
'UpdateTable'					=> 'Posodabljanje tabele %1',
'InstallDefaultData'			=> 'Dodajanje privzetih podatkov',
'InstallPagesBegin'				=> 'Dodajanje privzetih strani',
'InstallPagesEnd'				=> 'Dodajanje privzetih strani končano',
'InstallSystemAccount'			=> 'Dodajanje uporabnika <code>System</code>',
'InstallDeletedAccount'			=> 'Dodajanje uporabnika <code>Deleted</code>',
'InstallAdmin'					=> 'Dodajanje uporabnika skrbnika',
'InstallAdminSetting'			=> 'Dodajanje nastavitev uporabnika skrbnika',
'InstallAdminGroup'				=> 'Dodajanje skupine Admins',
'InstallAdminGroupMember'		=> 'Dodajanje člana skupine Admins',
'InstallEverybodyGroup'			=> 'Dodajanje skupine Everybody',
'InstallModeratorGroup'			=> 'Dodajanje skupine Moderator',
'InstallReviewerGroup'			=> 'Dodajanje skupine Reviewer',
'InstallLogoImage'				=> 'Dodajanje slike logotipa',
'LogoImage'						=> 'Slika logotipa',
'InstallConfigValues'			=> 'Dodajanje vrednosti nastavitev',
'ConfigValues'					=> 'Vrednosti nastavitev',
'ErrorInsertPage'				=> 'Napaka pri vstavitvi strani %1',
'ErrorInsertPagePermission'		=> 'Napaka pri nastavitvi dovoljenja za stran %1',
'ErrorInsertDefaultMenuItem'	=> 'Napaka pri nastavitvi strani %1 kot privzetega elementa menija',
'ErrorPageAlreadyExists'		=> 'Stran %1 že obstaja',
'ErrorAlterTable'				=> 'Napaka pri spreminjanju tabele %1',
'ErrorInsertRecord'				=> 'Napaka pri vstavljanju zapisa v tabelo %1',
'ErrorRenameTable'				=> 'Napaka pri preimenovanju tabele %1',
'ErrorUpdatingTable'			=> 'Napaka pri posodabljanju tabele %1',
'CreatingTable'					=> 'Ustvarjanje tabele %1',
'CreatingIndex'					=> 'Ustvarjanje indeksa %1',
'CreatingTrigger'				=> 'Ustvarjanje sprožilca %1',
'ErrorAlreadyExists'			=> '%1 že obstaja',
'ErrorCreatingTable'			=> 'Napaka pri ustvarjanju tabele %1, ali ta že obstaja?',
'ErrorCreatingIndex'			=> 'Napaka pri ustvarjanju indeksa %1, ali ta že obstaja?',
'ErrorCreatingTrigger'			=> 'Napaka pri ustvarjanju sprožilca %1, ali to že obstaja?',
'DeletingTables'				=> 'Brisanje tabel',
'DeletingTablesEnd'				=> 'Brisanje tabel končano',
'ErrorDeletingTable'			=> 'Napaka pri brisanju tabele %1. Najverjetnejši razlog je, da tabela ne obstaja, v tem primeru lahko to opozorilo prezrete.',
'DeletingTable'					=> 'Brisanje tabele %1',
'NextStep'						=> 'V naslednjem koraku bo namestitveni program poskušal zapisati posodobljeno konfiguracijsko datoteko %1.  Preverite, ali ima spletni strežnik pravico pisanja v datoteko, sicer jo boste morali urediti ročno.  Za podrobnosti znova glejte  <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>.',

/*
   Write Config Page
*/
'write-config'					=> 'Zapis konfiguracijske datoteke',
'FinalStep'						=> 'Zadnji korak',
'Writing'						=> 'Zapisovanje konfiguracijske datoteke',
'RemovingWritePrivilege'		=> 'Odstranjevanje pravice pisanja',
'InstallationComplete'			=> 'Namestitev je končana',
'ThatsAll'						=> 'To je vse! Zdaj lahko <a href="%1">ogledate svoje mesto WackoWiki</a>.',
'SecurityConsiderations'		=> 'Varnostni vidiki',
'SecurityRisk'					=> 'Priporočamo, da zdaj odstranite pravico pisanja v %1, ker je bila zapisana. Če datoteka ostane zapisljiva, je to lahko varnostno tveganje!<br>tj. %2',
'RemoveSetupDirectory'			=> 'Po zaključku postopka namestitve morate izbrisati mapo %1.',
'ErrorGivePrivileges'			=> 'Konfiguracijske datoteke %1 ni bilo mogoče zapisati. Spletnemu strežniku morate začasno dati pravico pisanja v svojo mapo WackoWiki ali v prazno datoteko z imenom %1<br>%2.<br><br> Ne pozabite pozneje znova odstraniti pravice pisanja, tj. <br>%3.<br><br>',
'ErrorPrivilegesInstall'		=> 'Če tega iz kakšnega razloga ne morete storiti, boste morali spodnje besedilo kopirati v novo datoteko in jo shraniti/naložiti kot %1 v mapo WackoWiki. Ko to storite, bi moralo vaše mesto WackoWiki delovati. Če ne, obiščite <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>',
'ErrorPrivilegesUpgrade'		=> 'Ko to storite, bi moralo vaše mesto WackoWiki delovati. Če ne, obiščite <a href="https://wackowiki.org/doc/Doc/English/Upgrade" target="_blank">WackoWiki:Doc/English/Upgrade</a>',
'WrittenAt'						=> 'zapisano ',
'DontChange'					=> 'wacko_version ne spreminjajte ročno!',
'ConfigDescription'				=> 'podroben opis: https://wackowiki.org/doc/Doc/English/Configuration',
'TryAgain'						=> 'Poskusite znova',

];
