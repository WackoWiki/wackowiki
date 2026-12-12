<?php
$lang = [

/*
   Language Settings
*/
'LangISO'		=> 'mg',
'LangLocale'	=> 'mg_MG',
'LangName'		=> 'Malagasy',
'LangDir'		=> 'ltr',

/*
   Config Defaults

   localized page tags (no spaces)
*/
'ConfigDefaults'	=> [
	'category_page'		=> 'Kategoriya',
	'groups_page'		=> 'Vondrona',
	'users_page'		=> 'Mpampiasa',
	'tools_page'		=> 'FitaovanaFitantana',

	'search_page'		=> 'Hikarana',
	'login_page'		=> 'Hiditra',
	'account_page'		=> 'Fanaramana',
	'registration_page'	=> 'Fisoratana',
	'password_page'		=> 'Password',

	'whatsnew_page'		=> 'Vaovao',
	'changes_page'		=> 'FiovananaFarany',
	'comments_page'		=> 'VoatsistryFarany',
	'index_page'		=> 'Indeksin\'nyPejy',

	'random_page'		=> 'PejyTsyVoamin\'nyAntso',
	#'help_page'			=> 'Help',
	#'terms_page'		=> 'Terms',
	#'privacy_page'		=> 'Privacy',
],

/*
   Generic Page Text
*/
'TitleInstallation'				=> 'Fametrahamana ny WackoWiki',
'TitleUpdate'					=> 'Fanavaozana ny WackoWiki',
'Continue'						=> 'Hanohy',
'Back'							=> 'Hiverina',
'Recommended'					=> 'torohevitra',
'InvalidAction'					=> 'Asa tsy mety',

/*
   Locking Check
 */
'LockAuthorization'				=> 'Fanamarinana',
'LockAuthorizationInfo'			=> 'Ampidiro ny password tehirizinao ao amin\'ny fichier %1.',
'LockPassword'					=> 'Password:',
'LockLogin'						=> 'Hiditra',
'LockPasswordInvalid'			=> 'Password diso.',
'LockedTryLater'				=> 'Mbola amboarina ity site ity. Andramo indray vitsy.',
'EmptyAuthFile'					=> 'Tsy hita na foana ny fichier %1. Mamorona ny fichier ary apetra ny password ao anatiny.',


/*
   Language Selection Page
*/
'lang'							=> 'Fandrindrana ny fiteny',
'PleaseUpgradeToR6'				=> 'Toa mampiseho ny WackoWiki %1 taloha ianao. Mba hanavaozina amin\'ity dikan-tenin\'ny WackoWiki ity, tsy maintsy manavaoka ny fametrahamanao ho %2 aloha.',
'UpgradeFromWacko'				=> 'Tongasoa amin\'ny WackoWiki! Toa manavaoka avy amin\'ny WackoWiki %1 ho %2 ianao. Ny pejy manaraka dia hitarika anao ao amin\'ny fomba fanavaozana.',
'FreshInstall'					=> 'Tongasoa amin\'ny WackoWiki! Efa handefa ny fametrahamana ny WackoWiki %1 ianao. Ny pejy manaraka dia hitarika anao ao amin\'ny fomba fametrahamana.',
'PleaseBackup'					=> 'Azafady, <strong>manao backup</strong> ny masybazy data, ny fichier fandefasana ary ny fichiers rehetra voaova toy ny izay misy patches sy fanamanana ety an-toerana alohan\'ny manomboka ny fanavaozana. Mety hampita anao amin\'ny loha manitra.',
'LangDesc'						=> 'Safidio ny fiteny ho an\'ny fomba fametrahamana. Io fiteny io dia ho fiteny mahazatra koa ny fametrahamanao.',

/*
   System Requirements Page
*/
'version-check'					=> 'Fepetra ny Rafitra',
'PhpVersion'					=> 'Karazan\'ny PHP',
'PhpDetected'					=> 'Ny PHP hita',
'ModRewrite'					=> 'Apache Rewrite Extension (tsy voatery)',
'ModRewriteInstalled'			=> 'Nofoanana ny Rewrite Extension (mod_rewrite)?',
'Database'						=> 'Masybazy data',
'PhpExtensions'					=> 'PHP Extensions',
'Permissions'					=> 'Alalana',
'ReadyToInstall'				=> 'Vonona ny fametrahamana?',
'Requirements'					=> 'Tsy maintsy manaraka ny mpizarao ny fepetra voalaza manaraka.',
'OK'							=> 'OK',
'Problem'						=> 'Olana',
'Example'						=> 'Ohatra',
'NotePhpExtensions'				=> '',
'ErrorPhpExtensions'			=> 'Toa tsy misy ny PHP extensions voalaza ny fametrahamanao ny PHP, ary ilaina amin\'ny WackoWiki.',
'PcreWithoutUtf8'				=> 'Tsy vo fanandriana amin\'ny UTF-8 ny PCRE.',
'NotePermissions'				=> 'Ny installer dia hanoratra ny angona fandefasana amin\'ny fichier %1, ao amin\'ny folderin\'ny WackoWiki anao. Mba ahafahana manao izany, tsy maintsy ataovy mazava ny manana zo soratra amin\'ny fichier izany ny mpizara web. Raha tsy afaka manao izany ianao, dia tsy maintsy manao ny fichier amin\'ny tananao (hampitandremana ny installer anao).<br><br>Jereo <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> ho an\'ny antsipiriany.',
'ErrorPermissions'				=> 'Toa tsy afaka manao automatika ny installer ny alalana ny fichier ilaina ho an\'ny WackoWiki. Mampahafinaritra anao aorian\'ny fametrahamana ny installer handitsy ny alalana ny fichier ilaina amin\'ny tananao.',
'ErrorMinPhpVersion'			=> 'Tokony ho lehibe kokoa ny %1 ny karazan\'ny PHP. Toa mampiseho ny mpizarao ny dikan-teny taloha. Tsy maintsy manavaoka amin\'ny PHP vaovao kokoa mba hilaina ny WackoWiki.',
'Ready'							=> 'Arahaba, toa afaka ny mpizarao manampy ny WackoWiki. Ny pejy manaraka dia hitarika anao ao amin\'ny fomba fandefasana.',

/*
   Site Config Page
*/
'config-site'					=> 'Fandrindrana ny Site',
'SiteName'						=> 'Anaran\'ny Wiki',
'SiteNameDesc'					=> 'Ampidiro ny anaran\'ny site Wiki anao.',
'SiteNameDefault'				=> 'MyWikiSite',
'HomePage'						=> 'Pejy Fototra',
'HomePageDesc'					=> 'Ampidiro ny anarana tianao ho an\'ny pejy fototra anao. Io no ho pejy mahazatra hitazan\'ny mpampiasa rehefa mitsidika ny site anao ary tokony ho <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="Jereo ny torolàlana" target="_blank">WikiName</a>.',
'HomePageDefault'				=> 'PejyFototra',
'MultiLang'						=> 'Fomba fiteny maro',
'MultiLangDesc'					=> 'Ny fomba fiteny maro dia mamela anao hanana pejy misy fiteny samihafa ao anatin\'ny fametrahamana iray. Rehefa alefa io fomba io, ny installer dia mamorona entiny menu voalohany ho an\'ny fiteny rehetra misy ao amin\'ny distribution.',
'AllowedLang'					=> 'Fiteny azo alaina',
'AllowedLangDesc'				=> 'Tsara raha misafidy ny fiteny tianao ampiasaina ihany, raha tsy izany dia voafidy ny fiteny rehetra.',
'AclMode'						=> 'Alalana ACL mahazatra',
'AclModeDesc'					=> '',
'PublicWiki'					=> 'Wiki olom-pirenena (vakiana na rehetra, soratana sy fanamarihana ho an\'ny mpampiasa voasoratra)',
'PrivateWiki'					=> 'Wiki manokana (vakiana, soratana, fanamarihana ho an\'ny mpampiasa voasoratra ihany)',
'Admin'							=> 'Anaran\'ny Mpitantana',
'AdminDesc'						=> 'Ampidiro ny anarana mpampiasa an\'ny mpitantana. Tokony ho <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="Jereo ny torolàlana" target="_blank">WikiName</a> (ohatra <code>WikiAdmin</code>).',
'NameAlphanumOnly'				=> 'Tokony ho lava anarana mpampiasa efa amin\'ny litera %1 hatramin\'ny %2 ary ny litera alpha-numerika ihany no ampiasaina. Azo ny litera misy lehibe.',
'NameCamelCaseOnly'				=> 'Tokony ho lava anarana mpampiasa efa amin\'ny litera %1 hatramin\'ny %2 ary amin\'ny endrika WikiName.',
'Password'						=> 'Password-n\'ny Mpitantana',
'PasswordDesc'					=> 'Safidio ny password ho an\'ny mpitantana misy litera %1 farafahakeliny.',
'PasswordConfirm'				=> 'Averino ny Password:',
'Mail'							=> 'Adiresy Mailaka an\'ny Mpitantana',
'MailDesc'						=> 'Ampidiro ny adiresy mailaka an\'ny mpitantana.',
'Base'							=> 'URL fototra',
'BaseDesc'						=> 'Ny URL fototra an\'ny site WackoWiki anao. Apetaka ny anaran\'ny pejy ao amin\'izany, ka raha ampiasao ny mod_rewrite dia tokony hifarana amin\'ny slash aloha, dia',
'Rewrite'						=> 'Fomba Rewrite',
'RewriteDesc'					=> 'Tokony alefa ny fomba rewrite raha ampiasao ny WackoWiki amin\'ny fanoratana URL.',
'Enabled'						=> 'Alefa:',
'ErrorAdminEmail'				=> 'Diso ny adiresy mailaka nampidirinao!',
'ErrorAdminPasswordMismatch'	=> 'Tsy mitovy ny passwords!',
'ErrorAdminPasswordShort'		=> 'Loatra fohy ny password-n\'ny mpitantana! Ny litera farafahakeliny dia %1.',
'ModRewriteStatusUnknown'		=> 'Tsy afaka manamarina ny installer fa alefa ny mod_rewrite. Izany anefa dia tsy midika fa diso.',

/*
   Database Config Page
*/
'config-database'				=> 'Fandrindrana ny Masybazy Data',
'DbDriver'						=> 'Driver',
'DbDriverDesc'					=> 'Ny driver-n\'ny masybazy data tianao ampiasaina.',
'DbSqlMode'						=> 'Fomba SQL',
'DbSqlModeDesc'					=> 'Ny fomba SQL tianao ampiasaina.',
'DbVendor'						=> 'Mpanao',
'DbVendorDesc'					=> 'Ny mpanao ny masybazy data ampiasainao.',
'DbCharset'						=> 'Charset',
'DbCharsetDesc'					=> 'Ny charset-n\'ny masybazy data tianao ampiasaina.',
'DbEngine'						=> 'Motera',
'DbEngineDesc'					=> 'Ny motera-n\'ny masybazy data tianao ampiasaina.',
'DbHost'						=> 'Sarety',
'DbHostDesc'					=> 'Ny sarety izay mihafaka ny mpizara masybazy data anao, matetika <code>127.0.0.1</code> na <code>localhost</code> (dia ny mifindra mitovy amin\'ny site WackoWiki anao).',
'DbPort'						=> 'Port (tsy voatery)',
'DbPortDesc'					=> 'Ny laharan\'ny port ahafahan\'ny mpizara masybazy data anao idirana. Avelao foana raha hampiasaina ny laharan\'ny port mahazatra.',
'DbName'						=> 'Anaran\'ny Masybazy Data',
'DbNameDesc'					=> 'Ny masybazy data ampiasain\'ny WackoWiki. Efa tsy maintsy misy io masybazy io alohan\'ny hanohy!',
'DbNameSqliteDesc'				=> 'Ny folderin\'ny angona sy ny anaran\'ny fichier tian\'ny SQLite ampiasaina ho an\'ny WackoWiki.',
'DbNameSqliteHelp'				=> 'Ny SQLite dia mitahiry ny angona rehetra ao anatin\'ny fichier iray.<br><br>Ny folderin\'ny omenao dia tsy maintsy azo soratana ny mpizara web nandritra ny fametrahamana.<br><br>Tsy tokony ho <strong>azo iditra</strong> amin\'ny alalana ny web izy.<br><br>Ny installer dia manoratra fichier <code>.htaccess</code> miaraka aminy, fa raha tsy succeeds dia afaka mahazo miditra ny angona tena izany ny olona. <br>Izany dia mampiditra ny angona tsy voaro ny mpampiasa (adiresy mailaka, passwords voa hashes) ary ny pejy voatokana sy ny angona voafetra hafa ao amin\'ny wiki.<br><br>Aza mieritreritra ny fametrahamana ny masybazy data hafa tanteraka, ohatra ao amin\'ny <code>/var/lib/wackowiki/yourwiki</code>.',
'DbUser'						=> 'Anaran\'ny Mpampiasa',
'DbUserDesc'					=> 'Ny anaran\'ny mpampiasa ampiasaina mifandray amin\'ny masybazy data anao.',
'DbPassword'					=> 'Password',
'DbPasswordDesc'				=> 'Ny password-n\'ny mpampiasa ampiasaina mifandray amin\'ny masybazy data anao.',
'Prefix'						=> 'Prefix-n\'ny Jedika',
'PrefixDesc'					=> 'Ny prefix-n\'ny jedika rehetra ampiasain\'ny WackoWiki. Io dia mamela anao hampiditra ny fametrahamana maro amin\'ny WackoWiki amin\'ny masybazy data mitovy amin\'ny fanamafisana prefix samihafa (ohatra wacko_).',
'ErrorNoDbDriverDetected'		=> 'Tsy hita ny driver-n\'ny masybazy data, azafady avelao ny extension mysqli na pdo_mysql ao amin\'ny fichier php.ini anao.',
'ErrorNoDbDriverSelected'		=> 'Tsy voafidy ny driver-n\'ny masybazy data, safidio iray amin\'ny lisitra.',
'DeleteTables'					=> 'Hamafa ny Jedika efa misy?',
'DeleteTablesDesc'				=> 'FAHATAMARANA! Raha manohy amin\'ity safidy ity ianao dia ho voafafa ny angona wiki rehetra ao amin\'ny masybazy data anao. Tsy azo averina izany, ary tsy maintsy averinao amin\'ny tananao ny angona avy amin\'ny backup.',
'ConfirmTableDeletion'			=> 'Tena te hamafa ny jedika wiki rehetra efa misy ve?',

/*
   Database Installation Page
*/
'install-database'				=> 'Fametrahamana ny Masybazy Data',
'TestingConfiguration'			=> 'Fanandramana ny Fandefasana',
'TestConnectionString'			=> 'Fanandramana ny fandefasana fifandraisana amin\'ny masybazy data',
'TestDatabaseExists'			=> 'Fanamarinana raha misy ny masybazy data voafaritra',
'TestDatabaseVersion'			=> 'Fanamarinana ny fepetra ny dikan-teny farafahakeliny amin\'ny masybazy data',
'SqliteFileExtensionError'		=> 'Ampiasao ny extension iray amin\'ireto: db, sdb, sqlite.',
'SqliteParentUnwritableGroup'	=> 'Tsy azo mamorona ny folderin\'ny angona <code>%1</code>, satria ny folder ray <code>%2</code> dia tsy azo soratana ny mpizara web.<br><br>Ny installer dia nahita ny mpampiasa izay ampiasain\'ny mpizara web anao.<br> Ataovy azo soratana ny <code>%3</code> folderiny izay mba hanohy.<br>Amin\'ny rafitra Unix/Linux dia manao:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
'SqliteParentUnwritableNogroup'	=> 'Tsy azo mamorona ny folderin\'ny angona <code>%1</code>, satria ny folder ray <code>%2</code> dia tsy azo soratana ny mpizara web.<br><br>Ny installer dia tsy nahita ny mpampiasa izay ampiasain\'ny mpizara web anao.<br>Ataovy azo soratana ny <code>%3</code> folderiny ho an\'ny rehetra mba hanohy.<br>Amin\'ny rafitra Unix/Linux dia manao:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
'SqliteMkdirError'				=> 'Sampingana rehefa manao ny folderin\'ny angona <code>%1</code>.<br>Jereo ny toerana ary andramo indray.',
'SqliteDirUnwritable'			=> 'Tsy azo soratana ny folder <code>%1</code>.<br>Ovay ny alalany ka ho afakan\'ny mpizara web manoratra azy, ary andramo indray.',
'SqliteReadonly'				=> 'Tsy azo soratana ny fichier <code>%1</code>.',
'SqliteCantCreateDb'			=> 'Tsy nahita ny mamorona ny fichier masybazy data <code>%1</code>.',
'InstallTables'					=> 'Fametrahamana ny Jedika',
'InstallAborted'				=> 'Nijanona ny fametrahamana noho ny lesoka tsy nampoizina.',
'ErrorLogoFile'					=> 'Tsy nahita ny mamaky ny fichier logo %1. Hamarino fa misy ny fichier ary azo vakiana ny mpizara web. Ny fametrahamana ny masybazy data dia hanohy ihany nefa tsy misy ny endrika ny sary.',
'ErrorDbConnection'				=> 'Nisy olana ny antsipiriany ny fifandraisana amin\'ny masybazy data nampidirinao, miverena ary hamarino fa marina.',
'ErrorDatabaseVersion'			=> 'Ny dikan-tenin\'ny masybazy data dia %1 nefa ilaina ny litera %2 farafahakeliny.',
'To'							=> 'ho',
'AlterTable'					=> 'Manova ny jedika %1',
'InsertRecord'					=> 'Mampiditra ny rekorda ao amin\'ny jedika %1',
'RenameTable'					=> 'Manova ny anaran\'ny jedika %1',
'UpdateTable'					=> 'Manavao ny jedika %1',
'InstallDefaultData'			=> 'Mampiditra ny angona mahazatra',
'InstallPagesBegin'				=> 'Mampiditra ny pejy mahazatra',
'InstallPagesEnd'				=> 'Vita ny fampidirana ny pejy mahazatra',
'InstallSystemAccount'			=> 'Mampiditra ny mpampiasa <code>System</code>',
'InstallDeletedAccount'			=> 'Mampiditra ny mpampiasa <code>Deleted</code>',
'InstallAdmin'					=> 'Mampiditra ny mpampiasa mpitantana',
'InstallAdminSetting'			=> 'Mampiditra ny safidin\'ny mpampiasa mpitantana',
'InstallAdminGroup'				=> 'Mampiditra ny vondron\'ny mpitantana',
'InstallAdminGroupMember'		=> 'Mampiditra ny mpikambara amin\'ny vondron\'ny mpitantana',
'InstallEverybodyGroup'			=> 'Mampiditra ny vondron\'ny rehetra',
'InstallModeratorGroup'			=> 'Mampiditra ny vondron\'ny moderato',
'InstallReviewerGroup'			=> 'Mampiditra ny vondron\'ny mpamarina',
'InstallLogoImage'				=> 'Mampiditra ny sary logo',
'LogoImage'						=> 'Sary logo',
'InstallConfigValues'			=> 'Mampiditra ny sandan\'ny fandefasana',
'ConfigValues'					=> 'Sandan\'ny Fandefasana',
'ErrorInsertPage'				=> 'Sampingana rehefa mampiditra ny pejy %1',
'ErrorInsertPagePermission'		=> 'Sampingana rehefa manao ny alalana ny pejy %1',
'ErrorInsertDefaultMenuItem'	=> 'Sampingana rehefa manao ny pejy %1 ho entiny menu mahazatra',
'ErrorPageAlreadyExists'		=> 'Efa misy ny pejy %1',
'ErrorAlterTable'				=> 'Sampingana rehefa manova ny jedika %1',
'ErrorInsertRecord'				=> 'Sampingana rehefa mampiditra ny rekorda ao amin\'ny jedika %1',
'ErrorRenameTable'				=> 'Sampingana rehefa manova ny anaran\'ny jedika %1',
'ErrorUpdatingTable'			=> 'Sampingana rehefa manavao ny jedika %1',
'CreatingTable'					=> 'Mamorona ny jedika %1',
'CreatingIndex'					=> 'Mamorona ny index %1',
'CreatingTrigger'				=> 'Mamorona ny trigger %1',
'ErrorAlreadyExists'			=> 'Efa misy ny %1',
'ErrorCreatingTable'			=> 'Sampingana rehefa mamorona ny jedika %1, efa misy ve?',
'ErrorCreatingIndex'			=> 'Sampingana rehefa mamorona ny index %1, efa misy ve?',
'ErrorCreatingTrigger'			=> 'Sampingana rehefa mamorona ny trigger %1, efa misy ve?',
'DeletingTables'				=> 'Fanadiovana ny Jedika',
'DeletingTablesEnd'				=> 'Vita ny fanadiovana ny jedika',
'ErrorDeletingTable'			=> 'Sampingana rehefa manadio ny jedika %1. Ny antony mety indrindra dia ny tsy misy ny jedika, ary amin\'izay dia aza maneno ny ohatra.',
'DeletingTable'					=> 'Manao ny jedika %1',
'NextStep'						=> 'Amin\'ny dingana manaraka, ny installer dia hanoratra ny fichier fandefasana vaovao, %1. Ataovy mazava ny manana zo soratra amin\'ny fichier ny mpizara web, raha tsy izany dia tsy maintsy manao azy ianao amin\'ny tananao. Indray ny <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> ho an\'ny antsipiriany.',

/*
   Write Config Page
*/
'write-config'					=> 'Fanoratana ny Fichier Fandefasana',
'FinalStep'						=> 'Dingana Farany',
'Writing'						=> 'Fanoratana ny Fichier Fandefasana',
'RemovingWritePrivilege'		=> 'Fanesorana ny Zo Fanoratana',
'InstallationComplete'			=> 'Vita ny Fametrahamana',
'ThatsAll'						=> 'Izay no rehetra! Afaka ianao amin\'izao <a href="%1">jereo ny site WackoWiki anao</a>.',
'SecurityConsiderations'		=> 'Fieritiana ny Fiarovana',
'SecurityRisk'					=> 'Ampaholovana anao ny hesory ny zo fanoratana amin\'ny %1 satria efa voasoratra. Ny sisa ny fichier azo soratana dia mety ho loza momba ny fiarovana!<br>dia %2',
'RemoveSetupDirectory'			=> 'Tokony hamafa ny folder %1 ianao satria efa vita ny fametrahamana.',
'ErrorGivePrivileges'			=> 'Tsy azo soratana ny fichier fandefasana %1. Tokony hanao zo fanoratana vonjimaika amin\'ny folder WackoWiki anao, na amin\'ny fichier foana antsoina %1<br>%2.<br><br> Aza hadino ny hesory ny zo fanoratana indray vitsy, dia, <br>%3.<br><br>',
'ErrorPrivilegesInstall'		=> 'Raha tsy afaka manao izany ianao na dia amin\'ny antony rehetra, dia tsy maintsy mametraka ny lahatsoratra ao ambany amin\'ny fichier vao ary mamonjy / mampiditra azy amin\'ny anarana %1 ao amin\'ny folder WackoWiki. Rehefa vita izany dia tokony hiasa ny site WackoWiki anao. Raha tsy izany, jereo <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>',
'ErrorPrivilegesUpgrade'		=> 'Rehefa vita izany dia tokony hiasa ny site WackoWiki anao. Raha tsy izany, jereo <a href="https://wackowiki.org/doc/Doc/English/Upgrade" target="_blank">WackoWiki:Doc/English/Upgrade</a>',
'WrittenAt'						=> 'voasoratra ny ',
'DontChange'					=> 'Aza ovaina ny wacko_version amin\'ny tananao!',
'ConfigDescription'				=> 'fanazavana antsipiriany: https://wackowiki.org/doc/Doc/English/Configuration',
'TryAgain'						=> 'Andramo indray',

];
