<?php
$lang = [

/*
   Language Settings
*/
'LangISO'		=> 'is',
'LangLocale'	=> 'is_IS',
'LangName'		=> 'Íslenska',
'LangDir'		=> 'ltr',

/*
   Config Defaults

   localized page tags (no spaces)
*/
'ConfigDefaults'	=> [
	'category_page'		=> 'Flokkur',
	'groups_page'		=> 'Hópar',
	'users_page'		=> 'Notendur',
	'tools_page'		=> 'Verkfæri',

	'search_page'		=> 'Leit',
	'login_page'		=> 'Innskráning',
	'account_page'		=> 'Stillingar',
	'registration_page'	=> 'Nýskráning',
	'password_page'		=> 'Lykilorð',

	'whatsnew_page'		=> 'HvaðErNýtt',
	'changes_page'		=> 'NýlegarBreytingar',
	'comments_page'		=> 'NýlegaUmrædd',
	'index_page'		=> 'Síðulista',

	'random_page'		=> 'HandahófsvalinSíða',
	#'help_page'			=> 'Help',
	#'terms_page'		=> 'Terms',
	#'privacy_page'		=> 'Privacy',
],

/*
   Generic Page Text
*/
'TitleInstallation'				=> 'Uppsetning WackoWiki',
'TitleUpdate'					=> 'Uppfærsla WackoWiki',
'Continue'						=> 'Halda áfram',
'Back'							=> 'Til baka',
'Recommended'					=> 'æskilegt',
'InvalidAction'					=> 'Ógild aðgerð',

/*
   Locking Check
 */
'LockAuthorization'				=> 'Leyfisstýring',
'LockAuthorizationInfo'			=> 'Sláðu inn lykilorðið sem þú vistaðir í skránni %1.',
'LockPassword'					=> 'Lykilorð:',
'LockLogin'						=> 'Innskráning',
'LockPasswordInvalid'			=> 'Ógilt lykilorð.',
'LockedTryLater'				=> 'Þessi vefur er verið að uppfæra. Reyndu aftur síðar.',
'EmptyAuthFile'					=> 'Vantar %1 skráin eða hún er tóm. Skráðu skrána og settu lykilorð í hana.',


/*
   Language Selection Page
*/
'lang'							=> 'Stilling tungumáls',
'PleaseUpgradeToR6'				=> 'Þú ert að keyra eldri útgáfu af WackoWiki %1. Til að uppfæra í þessa útgáfu af WackoWiki þarftu fyrst að uppfæra uppsetninguna þína í %2.',
'UpgradeFromWacko'				=> 'Velkomin(n) á WackoWiki! Þú ert að uppfæra frá WackoWiki %1 í %2. Næstu nokkrar síður leiða þig í gegnum uppfærsluferlið.',
'FreshInstall'					=> 'Velkomin(n) á WackoWiki! Þú ert að setja upp WackoWiki %1. Næstu nokkrar síður leiða þig í gegnum uppsetningarferlið.',
'PleaseBackup'					=> 'Þú skalt <strong>taka öryggisafrit</strong> af gagnagrunni, stillingarskrá og öllum breyttum skrám, til dæmis skrám sem hafa verið breytt staðbundnum breytingum og leiðréttingum, áður en þú byrjar uppfærsluferlið. Þetta getur sparið þér mikla fyrirhafningu.',
'LangDesc'						=> 'Veldu tungumál fyrir uppsetningarferlið. Þetta tungumál verður einnig notað sem sjálfgefið tungumál WackoWiki uppsetningarinnar þinnar.',

/*
   System Requirements Page
*/
'version-check'					=> 'Kerfiskröfur',
'PhpVersion'					=> 'PHP-útgáfa',
'PhpDetected'					=> 'Fundin PHP-útgáfa',
'ModRewrite'					=> 'Apache Rewrite-viðbót (valfrjálst)',
'ModRewriteInstalled'			=> 'Er Rewrite-viðbótin (mod_rewrite) uppsett?',
'Database'						=> 'Gagnagrunnur',
'PhpExtensions'					=> 'PHP-viðbætur',
'Permissions'					=> 'Heimildir',
'ReadyToInstall'				=> 'Tilbúið að setja upp?',
'Requirements'					=> 'Netþjóninn þinn þarf að uppfylla kröfurnar hér að neðan.',
'OK'							=> 'OK',
'Problem'						=> 'Vandamál',
'Example'						=> 'Dæmi',
'NotePhpExtensions'				=> '',
'ErrorPhpExtensions'			=> 'Það virðist sem PHP-uppsetningunni þinni vanti ein eða fleiri af PHP-viðbótunum hér að neðan, en WackoWiki þarf á þeim.',
'PcreWithoutUtf8'				=> 'PCRE er ekki byggt með UTF-8 stuðningi.',
'NotePermissions'				=> 'Þessi uppsetningarforrit mun reyna að skriva stillingarupplýsingarnar í skrána %1, sem er staðsett í WackoWiki möppunni þinni. Til að þetta gangi þarf vefþjóninninn að hafa skrifaðarheimild á þeirri skrá. Ef þú getur ekki gert það þarftu að breyta skránni handvirkt (uppsetningarforritið segir þér hvernig).<br><br>Sjá <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> fyrir nánari upplýsingar.',
'ErrorPermissions'				=> 'Það virðist eins og uppsetningarforritið geti ekki sjálfkrafa stillt nauðsynlegar skráarheimildir fyrir WackoWiki til að það virki rétt. Á uppsetningarferlinum verður þú beðinn um að stilla nauðsynlegar skráarheimildir á netþjóninn þinn handvirkt.',
'ErrorMinPhpVersion'			=> 'PHP-útgáfan þarf að vera nýrri en %1. Netþjóninn þinn virðist keyra eldri útgáfu. Þú þarft að uppfæra í nýrri PHP-útgáfu til að WackoWiki virki rétt.',
'Ready'							=> 'Til hamingju, netþjóninn þinn virðist geta keyrt WackoWiki. Næstu nokkrar síður fara þig í gegnum stillingarferlið.',

/*
   Site Config Page
*/
'config-site'					=> 'Stillingar vefs',
'SiteName'						=> 'Nafn wikis',
'SiteNameDesc'					=> 'Sláðu inn nafn wikivefns þíns.',
'SiteNameDefault'				=> 'MyWikiSite',
'HomePage'						=> 'Heimasíða',
'HomePageDesc'					=> 'Sláðu inn nafnið sem þú vilt að heimasíðan þín hafi. Þetta verður sjálfgefna síðan sem notendur sjá þegar þeir heimsækja vefinn þinn og hún ætti að vera <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiNafn</a>.',
'HomePageDefault'				=> 'Heimasíða',
'MultiLang'						=> 'Fjöltyrkismóður',
'MultiLangDesc'					=> 'Fjöltyrkismóður gerir þér kleift að hafa síður með ólíkum tungumálsstillingum innan einna uppsetningar. Þegar þessi móður er virk tekur uppsetningarforritið frumstillingar valmynd fyrir öll tungumál sem fylgja dreifingunni.',
'AllowedLang'					=> 'Leyfileg tungumál',
'AllowedLangDesc'				=> 'Mælt er með að velja aðeins þau tungumál sem þú vilt nota, annars eru öll tungumál valin.',
'AclMode'						=> 'Sjálfgefin ACL-stillingar',
'AclModeDesc'					=> '',
'PublicWiki'					=> 'Opinn wiki (lesa fyrir alla, skrifa og umræða fyrir skráða notendur)',
'PrivateWiki'					=> 'Lokaður wiki (lesa, skrifa og umræða aðeins fyrir skráða notendur)',
'Admin'							=> 'Nafn kerfisstjóra',
'AdminDesc'						=> 'Sláðu inn notandanafn kerfisstjórans. Þetta ætti að vera <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="View Help" target="_blank">WikiNafn</a> (t.d. <code>WikiAdmin</code>).',
'NameAlphanumOnly'				=> 'Notandanafn þarf að vera %1–%2 stafi langt og nota aðeins stafi og tölur. Hástafir eru í lagi.',
'NameCamelCaseOnly'				=> 'Notandanafn þarf að vera %1–%2 stafi langt og vera á WikiNafn formáti.',
'Password'						=> 'Lykilorð kerfisstjóra',
'PasswordDesc'					=> 'Veldu lykilorð fyrir kerfisstjórann að minnsta kosti %1 stafi langt.',
'PasswordConfirm'				=> 'Staðfestu lykilorðið:',
'Mail'							=> 'Netfang kerfisstjóra',
'MailDesc'						=> 'Sláðu inn netfang kerfisstjórans.',
'Base'							=> 'Grunnslóð',
'BaseDesc'						=> 'Grunnslóð WackoWiki vefþíns. Nöfn síðna eru viðbúin henni, svo ef þú notar mod_rewrite ætti slóðin að enda á skástrik, þ.e.',
'Rewrite'						=> 'Skriftunarstilling',
'RewriteDesc'					=> 'Skriftunarstilling ætti að vera virk þegar þú notar WackoWiki með URL-útskriftun.',
'Enabled'						=> 'Kveikt:',
'ErrorAdminEmail'				=> 'Þú hefur sláðt inn ógilt netfang!',
'ErrorAdminPasswordMismatch'	=> 'Lykilorðin passa ekki!',
'ErrorAdminPasswordShort'		=> 'Lykilorð kerfisstjóra er of stutt! Lágmarkslengd er %1 stafur.',
'ModRewriteStatusUnknown'		=> 'Uppsetningarforritið getur ekki staðfest að mod_rewrite sé virkt. Þetta þýðir þó ekki að það sé lokað.',

/*
   Database Config Page
*/
'config-database'				=> 'Stillingar gagnagrunns',
'DbDriver'						=> 'Gagnagrunnsstýri',
'DbDriverDesc'					=> 'Gagnagrunnsstýrið sem þú vilt nota.',
'DbSqlMode'						=> 'SQL-móði',
'DbSqlModeDesc'					=> 'SQL-móðinn sem þú vilt nota.',
'DbVendor'						=> 'Framleiðandi',
'DbVendorDesc'					=> 'Framleiðandinn sem þú notar.',
'DbCharset'						=> 'Stafkóðasett',
'DbCharsetDesc'					=> 'Stafkóðasettið á gagnagrunninum sem þú vilt nota.',
'DbEngine'						=> 'Gagnagrunnsvél',
'DbEngineDesc'					=> 'Gagnagrunnsvélin sem þú vilt nota.',
'DbHost'						=> 'Hýsil',
'DbHostDesc'					=> 'Hýsilinn þar sem gagnagrunnsþjónninn þinn keyrir, yfirleitt <code>127.0.0.1</code> eða <code>localhost</code> (þ.e. á sama tæki og WackoWiki vefurinn þinn).',
'DbPort'						=> 'Gátt (valfrjálst)',
'DbPortDesc'					=> 'Gáttanúmerið í gegnum sem hægt er að nálgast gagnagrunnsþjóninn. skildu eftir autt til að nota sjálfgefið gáttanúmer.',
'DbName'						=> 'Nafn gagnagrunns',
'DbNameDesc'					=> 'Gagnagrunnurinn sem WackoWiki ætti að nota. Þessi gagnagrunnur þarf að vera til þegar þú heldur áfram!',
'DbNameSqliteDesc'				=> 'Gagnamöppu og skráarheiti sem SQLite ætti að nota fyrir WackoWiki.',
'DbNameSqliteHelp'				=> 'SQLite geymir öll gögn í einni skrá.<br><br>Möppun þú tilgreindir verður að vera skrifanleg fyrir vefþjóninn á meðan uppsetningu stendur yfir.<br><br>Hún ætti <strong>ekki</strong> að vera tiltæk í gegnum vefinn.<br><br>Uppsetningarforritið mun skrifa <code>.htaccess</code> skrá með henni, en ef það misheppnast getur einhver komist í gögnin þín óbreytt.<br>Það nær yfir óbreytta notendagögn (netfjöld, dulkóðuð lykilorð) og einnig verndaðar síður og önnur takmörkuð gögn á wikinni.<br><br>Hugsaðu um að setja gagnagrunninn annars staðar, til dæmis í <code>/var/lib/wackowiki/yourwiki</code>.',
'DbUser'						=> 'Notandanafn',
'DbUserDesc'					=> 'Nafn notandans sem notaður er til að tengjast gagnagrunninum þínum.',
'DbPassword'					=> 'Lykilorð',
'DbPasswordDesc'				=> 'Lykilorð notandans sem notaður er til að tengjast gagnagrunninum þínum.',
'Prefix'						=> 'Forseti töflna',
'PrefixDesc'					=> 'Forseti allra töflna sem WackoWiki notar. Þetta gerir þér kleift að keyra fleiri WackoWiki uppsetningar með sama gagnagrunn með því að stilla þeim til að nota ólík töfluforseti (t.d. wacko_).',
'ErrorNoDbDriverDetected'		=> 'Enginn gagnagrunnsstýri hefur fundist. Kveiktu á mysqli eða pdo_mysql viðbótinni í php.ini skránni þinni.',
'ErrorNoDbDriverSelected'		=> 'Enginn gagnagrunnsstýri hefur verið valinn. Veldu einn af listanum.',
'DeleteTables'					=> 'Eyða fyrirandi töflum?',
'DeleteTablesDesc'				=> 'VARÚÐ! Ef þú heldur áfram með þennan val verða öll núverandi wikigögn eytt úr gagnagrunninum þínum. Þetta er ekki hægt að afturkalla og þú þarft að endurheimta gögnin handvirkt úr öryggisafriti.',
'ConfirmTableDeletion'			=> 'Ertu viss um að þú vilt eyða öllum fyrirandi wiki-töflum?',

/*
   Database Installation Page
*/
'install-database'				=> 'Uppsetning gagnagrunns',
'TestingConfiguration'			=> 'Prófun stillingar',
'TestConnectionString'			=> 'Prófum stillingar gagnagrunnstengingar',
'TestDatabaseExists'			=> 'Athuga hvort tilgreindur gagnagrunnur sé til',
'TestDatabaseVersion'			=> 'Athuga lágmarkskröfur um útgáfu gagnagrunns',
'SqliteFileExtensionError'		=> 'Notaðu eitt af eftirfarandi skráarendingum: db, sdb, sqlite.',
'SqliteParentUnwritableGroup'	=> 'Ekki er hægt að búa til gagnamöppu <code>%1</code> vegna þess að yfir möppunni <code>%2</code> er ekki skrifanleg fyrir vefþjóninn.<br><br>Uppsetningarforritið hefur fundið notandann sem vefþjóninn keyrir sem.<br>Gerðu <code>%3</code> möppuna skrifanlega fyrir honum til að halda áfram.<br>Á Unix/Linux kerfi gerðu:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
'SqliteParentUnwritableNogroup'	=> 'Ekki er hægt að búa til gagnamöppu <code>%1</code> vegna þess að yfir möppunni <code>%2</code> er ekki skrifanleg fyrir vefþjóninn.<br><br>Uppsetningarforritið gát ekki fundið notandann sem vefþjóninn keyrir sem.<br>Gerðu <code>%3</code> möppuna opinskráanlega fyrir honum (og önnrum þar með!) til að halda áfram.<br>Á Unix/Linux kerfi gerðu:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
'SqliteMkdirError'				=> 'Villa við að búa til gagnamöppunnar <code>%1</code>.<br>Ellen athugaðu staðsetninguna og reyndu aftur.',
'SqliteDirUnwritable'			=> 'Ekki er hægt að skrifa í möppuna <code>%1</code>.<br>Breyttu heimildunum þannig að vefþjóninn geti skrifað í hana og reyndu aftur.',
'SqliteReadonly'				=> 'Skráin <code>%1</code> er ekki skrifanleg.',
'SqliteCantCreateDb'			=> 'Ekki tókst að búa til gagnagrunnsskráinnar <code>%1</code>.',
'InstallTables'					=> 'Uppsetning töflna',
'InstallAborted'				=> 'Uppsetningin stöðvaði vegna óexpectedrar villu.',
'ErrorLogoFile'					=> 'Ekki tókst að lesa efnismyndunarskrána %1. Athugaðu að skráin sé til og vefþjóninn geti lesið hana. Uppsetning gagnagrunns heldur áfram án stærðar myndarinnar.',
'ErrorDbConnection'				=> 'Það kom upp vandamál með upplýsingarnar um gagnagrunnstenginguna sem þú gafst. Farðu til baka og athugaðu að þær séu réttar.',
'ErrorDatabaseVersion'			=> 'Útgáfa gagnagrunnsins er %1 en þarf að vera að minnsta kosti %2.',
'To'							=> 'til',
'AlterTable'					=> 'Breytir töflu %1',
'InsertRecord'					=> 'Setur skrá inn í töflu %1',
'RenameTable'					=> 'Endurnefnir töflu %1',
'UpdateTable'					=> 'Uppdaterar töflu %1',
'InstallDefaultData'			=> 'Bætir við sjálfgefnum gögnum',
'InstallPagesBegin'				=> 'Bætir við sjálfgefnum síðum',
'InstallPagesEnd'				=> 'Bæti við sjálfgefnum síðum lokið',
'InstallSystemAccount'			=> 'Bætir við <code>System</code> notanda',
'InstallDeletedAccount'			=> 'Bætir við <code>Deleted</code> notanda',
'InstallAdmin'					=> 'Bætir við kerfisstjóra',
'InstallAdminSetting'			=> 'Bætir við stillingum kerfisstjóra',
'InstallAdminGroup'				=> 'Bætir við hópi kerfisstjóra',
'InstallAdminGroupMember'		=> 'Bætir við melimiði hóps kerfisstjóra',
'InstallEverybodyGroup'			=> 'Bætir við hópi allra',
'InstallModeratorGroup'			=> 'Bætir við hópi umboðsmanna',
'InstallReviewerGroup'			=> 'Bætir við hópi yfirfara',
'InstallLogoImage'				=> 'Bætir við efnismyndun',
'LogoImage'						=> 'Efnismyndun',
'InstallConfigValues'			=> 'Bætir við gildum stillingar',
'ConfigValues'					=> 'Gildi stillingar',
'ErrorInsertPage'				=> 'Villa við að setja inn %1 síðu',
'ErrorInsertPagePermission'		=> 'Villa við að setja heimild fyrir %1 síðu',
'ErrorInsertDefaultMenuItem'	=> 'Villa við að setja %1 síðu sem sjálfgefið valmyndseðli',
'ErrorPageAlreadyExists'		=> '%1 síðan er þegar til',
'ErrorAlterTable'				=> 'Villa við að breyta töflu %1',
'ErrorInsertRecord'				=> 'Villa við að setja skrá inn í töflu %1',
'ErrorRenameTable'				=> 'Villa við að endurnefna töflu %1',
'ErrorUpdatingTable'			=> 'Villa við að uppfæra töflu %1',
'CreatingTable'					=> 'Býr til töflu %1',
'CreatingIndex'					=> 'Býr til index %1',
'CreatingTrigger'				=> 'Býr til trigger %1',
'ErrorAlreadyExists'			=> '%1 er þegar til',
'ErrorCreatingTable'			=> 'Villa við að búa til töflu %1. Er hún þegar til?',
'ErrorCreatingIndex'			=> 'Villa við að búa til index %1. Er hann þegar til?',
'ErrorCreatingTrigger'			=> 'Villa við að búa til trigger %1. Er hann þegar til?',
'DeletingTables'				=> 'Eyðir töflum',
'DeletingTablesEnd'				=> 'Eyðingu töflum lokið',
'ErrorDeletingTable'			=> 'Villa við að eyða töflu %1. Liklegasta ástæðan er að taflan sé ekki til, og þá getur þú hunsað þessa viðvörun.',
'DeletingTable'					=> 'Eyðir töflu %1',
'NextStep'						=> 'Í næsta skrefi mun uppsetningarforritið reyna að skrifa uppfærðu stillingarskrána, %1. Gakktu úr skugga um að vefþjóninninn hafi skrifaðarheimild á skrána, annars þarftu að breyta henni handvirkt. Sjá enn aftur <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> fyrir nánari upplýsingar.',

/*
   Write Config Page
*/
'write-config'					=> 'Skrifa stillingarskrá',
'FinalStep'						=> 'Síðasta skrefið',
'Writing'						=> 'Skrifar stillingarskrá',
'RemovingWritePrivilege'		=> 'Ætti skrifaðarheimild',
'InstallationComplete'			=> 'Uppsetningu lokið',
'ThatsAll'						=> 'Það var það! Þú getur nú <a href="%1">skoðað WackoWiki vefinn þinn</a>.',
'SecurityConsiderations'		=> 'Öryggissjónarmið',
'SecurityRisk'					=> 'Þér er ráðið að ætla skrifaðarheimildinni á %1 núna, eftir að hann hefur verið skrifaður. Skildu eftir að skráin sé skrifanleg getur verið öryggisáhætta!<br>þ.e. %2',
'RemoveSetupDirectory'			=> 'Þú skalt eyða %1 möppunni núna, eftir að uppsetningarferlinu er lokið.',
'ErrorGivePrivileges'			=> 'Ekki tókst að skriva stillingarskrána %1. Þú þarft að vefþjóninn þinn tímabundið skrifaðarheimild á annaðhvort WackoWiki möppunni þinni eða auða skrá sem heitir %1<br>%2.<br><br> Ekki gleyma að afturkalla skrifaðarheimildina síðar, þ.e. <br>%3.<br><br>',
'ErrorPrivilegesInstall'		=> 'Ef þú getur ekki gert þetta af hvaða ástæðu sem er þarftu að afrita textann hér að neðan í nýja skrá og vista eða hlaða upp henni sem %1 í WackoWiki möppunni. Þegar þú hefur gert það ætti WackoWiki vefurinn þinn að virka. Ef hann virkar ekki skaltu heimsækja <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>',
'ErrorPrivilegesUpgrade'		=> 'Þegar þú hefur gert það ætti WackoWiki vefurinn þinn að virka. Ef hann virkar ekki skaltu heimsækja <a href="https://wackowiki.org/doc/Doc/English/Upgrade" target="_blank">WackoWiki:Doc/English/Upgrade</a>',
'WrittenAt'						=> 'skrifað þann ',
'DontChange'					=> 'ekki breyta wacko_version handvirkt!',
'ConfigDescription'				=> 'nýjlegi lýsing: https://wackowiki.org/doc/Doc/English/Configuration',
'TryAgain'						=> 'Reyna aftur',

];
