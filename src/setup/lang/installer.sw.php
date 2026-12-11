<?php
$lang = [

/*
 Language Settings
 */
	'LangISO'		=> 'sw',
	'LangLocale'	=> 'sw_KE',
	'LangName'		=> 'Kiswahili',
	'LangDir'		=> 'ltr',

	/*
	 Config Defaults

	 localized page tags (no spaces)
	 */
	'ConfigDefaults'	=> [
		'category_page'		=> 'Kategoria',
		'groups_page'		=> 'Makundi',
		'users_page'		=> 'Watumiaji',
		'tools_page'		=> 'Zana',

		'search_page'		=> 'Tafuta',
		'login_page'		=> 'Ingia',
		'account_page'		=> 'Mipangilio',
		'registration_page'	=> 'Usajili',
		'password_page'		=> 'Nenosiri',

		'whatsnew_page'		=> 'HabariMpya',
		'changes_page'		=> 'Mabadiliko',
		'comments_page'		=> 'Maoni',
		'index_page'		=> 'OrodhaYaKurasa',

		'random_page'		=> 'KurasaYaNasibu',
		#'help_page'			=> 'Help',
		#'terms_page'		=> 'Terms',
		#'privacy_page'		=> 'Privacy',
	],

	/*
	 Generic Page Text
	 */
	'TitleInstallation'				=> 'Ufunguzi wa WackoWiki',
	'TitleUpdate'					=> 'Usasishaji wa WackoWiki',
	'Continue'						=> 'Endelea',
	'Back'							=> 'Rudi',
	'Recommended'					=> 'inayopendekezwa',
	'InvalidAction'					=> 'Kitendo si sahihi',

	/*
	 Locking Check
	 */
	'LockAuthorization'				=> 'Uidhinishaji',
	'LockAuthorizationInfo'			=> 'Tafadhali weka nenosiri uliyouhifadhi kwenye faili %1.',
	'LockPassword'					=> 'Nenosiri:',
	'LockLogin'						=> 'Ingia',
	'LockPasswordInvalid'			=> 'Nenosiri si sahihi.',
	'LockedTryLater'				=> 'Tovuti hii inasasishwa kwa sasa. Tafadhali jaribu tena baadaye.',
	'EmptyAuthFile'					=> 'Faili %1 haipo au ni tupu. Tafadhali tengeneza faili na weka nenosiri ndani yake.',


	/*
	 Language Selection Page
	 */
	'lang'							=> 'Mipangilio ya Lugha',
	'PleaseUpgradeToR6'				=> 'Inaonekana unatumia toleo la zamani la WackoWiki %1. Ili kusasisha kwenye toleo hili la WackoWiki, kwanza lazima uwasilishe mfumo wako kwenye %2.',
	'UpgradeFromWacko'				=> 'Karibu WackoWiki! Inaonekana unasasisha kutoka WackoWiki %1 hadi %2. Kurasa zfuata zitaakuongoza kupitia mchakato wa kusasisha.',
	'FreshInstall'					=> 'Karibu WackoWiki! Karibu unafanya kufungua WackoWiki %1. Kurasa zfuata zitaakuongoza kupitia mchakato wa ufunguzi.',
	'PleaseBackup'					=> 'Tafadhali, <strong>fanya nakala rudufu</strong> ya hifadhi yako ya data, faili ya mipangilio na faili zote zilizobadilishwa kama zile zilizo na marejeleo ya ndani na marejeleo yaliyowekwa kabla ya kuanza mchakato wa kusasisha. Hii inaweza kukuokoa matataizo makubwa.',
	'LangDesc'						=> 'Tafadhali chagua lugha ya mchakato wa ufunguzi. Lugha hii pia itatumika kama lugha chaguo-msiba ya ufunguzi wako wa WackoWiki.',

	/*
	 System Requirements Page
	 */
	'version-check'					=> 'Mahitaji ya Mfumo',
	'PhpVersion'					=> 'Toleo la PHP',
	'PhpDetected'					=> 'PHP Iliyopatikana',
	'ModRewrite'					=> 'Apache Rewrite Extension (Si lazima)',
	'ModRewriteInstalled'			=> 'Rewrite Extension (mod_rewrite) Imesakinishwa?',
	'Database'						=> 'Hifadhi ya Data',
	'PhpExtensions'					=> 'Upanuzi wa PHP',
	'Permissions'					=> 'Ruhusa',
	'ReadyToInstall'				=> 'Tayari Kufungua?',
	'Requirements'					=> 'Seva yako lazima izidhi mahitaji yaliyoorodheshwa hapa chini.',
	'OK'							=> 'Sawa',
	'Problem'						=> 'Matatizo',
	'Example'						=> 'Mfano',
	'NotePhpExtensions'				=> '',
	'ErrorPhpExtensions'			=> 'Ufunguzi wa PHP wako unaonekana kukosewa upanuzi wa PHP ulioonyeshwa, ambao WackoWiki inahitaji.',
	'PcreWithoutUtf8'				=> 'PCRE haikusanyikiwa kwa msaada wa UTF-8.',
	'NotePermissions'				=> 'Kifunguza hiki kimejaribu kuandika data ya mipangilio kwenye faili %1, iliyo kwenye directory yako ya WackoWiki. Ili hii ifanye kazi, lazima uhakikishe kwamba seva ya wavuti ina ruhusa ya kuandika kwenye faili hiyo. Ikiwa huwezi kufanya hivyo, utapaswa kuhariri faili kwa mikono (kifunguza hiki kitaeleza jinsi).<br><br>Tazama <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> kwa maelezo.',
	'ErrorPermissions'				=> 'Inaonekana kifunguza hiki hikiwezi kuweka kwa moja kwa moja ruhusa za faili zinazohitajika ili WackoWiki ifanye kazi vizuri. Baadaye katika mchakato wa ufunguzi utaombiwa kusanidi mwenyewe ruhusa za faili zinazohitajika kwenye seva yako.',
	'ErrorMinPhpVersion'			=> 'Toleo la PHP lazima liwe kubwa kuliko %1. Seva yako inaonekana kuendeshwa toleo la zamani. Lazima uwasilishe kwenye toleo jipya la PHP ili WackoWiki ifanye kazi vizuri.',
	'Ready'							=> 'Hongera, inaonekana seva yako inaweza kuendeshwa WackoWiki. Kurasa zfuata zitaakuongoza kupitia mchakato wa mipangilio.',

	/*
	 Site Config Page
	 */
	'config-site'					=> 'Mipangilio ya Tovuti',
	'SiteName'						=> 'Jina la Wiki',
	'SiteNameDesc'					=> 'Tafadhali weka jina la tovuti yako ya Wiki.',
	'SiteNameDefault'				=> 'MyWikiSite',
	'HomePage'						=> 'Kurasa ya Mwanzo',
	'HomePageDesc'					=> 'Weka jina unalotaka kurasa yako ya mwanzo iliyokuwa nayo. Hii itakuwa kurasa chaguo-msiba watumiaji watakayoona wanapotembelea tovuti yako na inapaswa kuwa <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="Onyesha Msaada" target="_blank">WikiName</a>.',
	'HomePageDefault'				=> 'Ukurasa wa Mwanzo',
	'MultiLang'						=> 'Hali ya Lugha Nyingi',
	'MultiLangDesc'					=> 'Hali ya lugha nyingi hukuruhusu kuwa na kurasa zenye mipangilio tofauti ya lugha ndani ya ufunguzi mmoja. Hili hali inapowashwa, kifunguza hiki huunda vipengele vya menyu awali kwa lugha zote zinapatikana katika kusambaza.',
	'AllowedLang'					=> 'Lugha Zinazoruhusiwa',
	'AllowedLangDesc'				=> 'Inapendekezwa uchague tu seti ya lugha unazotaka kuzitumia, vinginevyo lugha zote zinachaguliwa.',
	'AclMode'						=> 'Mipangilio chaguo-msiba ya ACL',
	'AclModeDesc'					=> '',
	'PublicWiki'					=> 'Wiki ya Umma (kusoma kwa kila mtu, kuandika na kuchapa hoja kwa watumiaji walioregistreshwa)',
	'PrivateWiki'					=> 'Wiki ya Binafsi (kusoma, kuandika na kuchapa hoja kwa watumiaji walioregistreshwa pekee)',
	'Admin'							=> 'Jina la Msimamizi',
	'AdminDesc'						=> 'Weka jina la mtumiaji la msimamizi. Hili linapaswa kuwa <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="Onyesha Msaada" target="_blank">WikiName</a> (kwa mfano <code>WikiAdmin</code>).',
	'NameAlphanumOnly'				=> 'Jina la mtumiaji lazima liwe kati ya herufi %1 na %2 na litumie herufi na nambari tu. Herufi za uppercase zinaruhusiwa.',
	'NameCamelCaseOnly'				=> 'Jina la mtumiaji lazima liwe kati ya herufi %1 na %2 na liwe katika muundo wa WikiName.',
	'Password'						=> 'Nenosiri la Msimamizi',
	'PasswordDesc'					=> 'Chagua nenosiri la msimamizi lenye angalau herufi %1.',
	'PasswordConfirm'				=> 'Rudisha Nenosiri:',
	'Mail'							=> 'Anwani ya Barua Pepe ya Msimamizi',
	'MailDesc'						=> 'Weka anwani ya barua pepe ya msimamizi.',
	'Base'							=> 'URL ya Msingi',
	'BaseDesc'						=> 'URL ya msingi ya tovuti yako ya WackoWiki. Majina ya kurasa huingizwa kwenye hiyo, kwa hivyo ikiwa unatumia mod_rewrite anwani inapaswa kuisha na slash ya mbele, yaani',
	'Rewrite'						=> 'Hali ya Rewrite',
	'RewriteDesc'					=> 'Hali ya rewrite inapaswa kuwashwa ikiwa unatumia WackoWiki pamoja na kuelekeza URL.',
	'Enabled'						=> 'Imewashwa:',
	'ErrorAdminEmail'				=> 'Umeingiza anwani ya barua pepe isi sahihi!',
	'ErrorAdminPasswordMismatch'	=> 'Manenosiri hayalingani!',
	'ErrorAdminPasswordShort'		=> 'Nenosiri la msimamizi ni dogo sana! Urefu wa chini ni herufi %1.',
	'ModRewriteStatusUnknown'		=> 'Kifunguza hiki hakiwezi kuthibitisha kwamba mod_rewrite imewashwa. Hata hivyo, hii haimaaniki kuwa imezimwa.',

	/*
	 Database Config Page
	 */
	'config-database'				=> 'Mipangilio ya Hifadhi ya Data',
	'DbDriver'						=> 'Kiendeshi',
	'DbDriverDesc'					=> 'Kiendeshi cha hifadhi ya data unaotaka kutumia.',
	'DbSqlMode'						=> 'Hali ya SQL',
	'DbSqlModeDesc'					=> 'Hali ya SQL unayotaka kutumia.',
	'DbVendor'						=> 'Mchapishaji',
	'DbVendorDesc'					=> 'Mchapishaji wa hifadhi ya data unaotumia.',
	'DbCharset'						=> 'Seti ya Herufi',
	'DbCharsetDesc'					=> 'Charset ya hifadhi ya data unaotaka kutumia.',
	'DbEngine'						=> 'Injini',
	'DbEngineDesc'					=> 'Injini ya hifadhi ya data unaotaka kutumia.',
	'DbHost'						=> 'Mwenyeji',
	'DbHostDesc'					=> 'Mwenyeji ambapo seva yako ya hifadhi ya data inafanya kazi, kwa kawaida <code>127.0.0.1</code> au <code>localhost</code> (yaani, mashine ile ile iliyokuwa tovuti yako ya WackoWiki).',
	'DbPort'						=> 'Bandari (Si lazima)',
	'DbPortDesc'					=> 'Namba ya bandari kupitia ambayo seva yako ya hifadhi ya data inapatikana. Acha tupu ili kutumia namba ya bandari chaguo-msiba.',
	'DbName'						=> 'Jina la Hifadhi ya Data',
	'DbNameDesc'					=> 'Hifadhi ya data ambayo WackoWiki inapaswa kutumia. Hifadhi hii lazima iwe tayari imeundwa kabla ya kuendelea!',
	'DbNameSqliteDesc'				=> 'Directory ya data na jina la faili ambalo SQLite inapaswa kutumia kwa WackoWiki.',
	'DbNameSqliteHelp'				=> 'SQLite hifadhi data zote katika faili moja.<br><br>Directory unayotoa lazima iwe inaweza kuandikwa na seva ya wavuti wakati wa ufunguzi.<br><br>Inapaswa <strong>si</strong> kupatikana kupitia wavuti.<br><br>Kifunguza hiki kitaandika faili ya <code>.htaccess</code> pamoja nayo, lakini ikiwa hiyo itashindikana, mtu mwingine anaweza kufikia hifadhi yako ghafi ya data. <br>Hii inajumuisha data ghafi ya watumiaji (anwani za barua pepe, manenosiri yaliyohashwa) pamoja na kurasa zilizofungiwa na data nyingine zilizoruhusiwa kwenye wiki.<br><br>Consider putting the database somewhere else altogether, for example in <code>/var/lib/wackowiki/yourwiki</code>.',
	'DbUser'						=> 'Jina la Mtumiaji',
	'DbUserDesc'					=> 'Jina la mtumiaji anayetumika kuunganisha kwenye hifadhi yako ya data.',
	'DbPassword'					=> 'Nenosiri',
	'DbPasswordDesc'				=> 'Nenosiri la mtumiaji anayetumika kuunganisha kwenye hifadhi yako ya data.',
	'Prefix'						=> 'Kiambisho cha Majedwali',
	'PrefixDesc'					=> 'Kiambisho cha majedwali yote yanayotumika na WackoWiki. Hii hukuruhusu kuendesha ufunguzi wingi wa WackoWiki uktumia hifadhi ile ile ya data kwa kusanidi kiambisho tofauti cha majedwali (kwa mfano wacko_).',
	'ErrorNoDbDriverDetected'		=> 'Hakuna kiendeshi cha hifadhi ya data kilichopatikana, tafadhali wezesha upanuzi wa mysqli au pdo_mysql katika faili yako ya php.ini.',
	'ErrorNoDbDriverSelected'		=> 'Hakuna kiendeshi cha hifadhi ya data kilichochaguliwa, tafadhali chagua mmoja kutoka orodha.',
	'DeleteTables'					=> 'Futa Majedwali Yaliyoopo?',
	'DeleteTablesDesc'				=> 'WAZITO! Ukiendelea kwa chaguo hili lililochaguliwa, data zote zilizo sasa za wiki zitafutwa kwenye hifadhi yako ya data. Hii haiwezi kutenduliwa, na utalazimika kurejesha data kwa mkono kutoka nakala rudufu.',
	'ConfirmTableDeletion'			=> 'Je, una uhakikiko unataka kufuta majedwali yote yaliyo sasa ya wiki?',

	/*
	 Database Installation Page
	 */
	'install-database'				=> 'Ufunguzi wa Hifadhi ya Data',
	'TestingConfiguration'			=> 'Kujaribu Mipangilio',
	'TestConnectionString'			=> 'Kujaribu mipangilio ya muunganisho wa hifadhi ya data',
	'TestDatabaseExists'			=> 'Kuangalia kama hifadhi ya data uliyotaja inapatikana',
	'TestDatabaseVersion'			=> 'Kuangalia mahitaji ya toleo la chini la hifadhi ya data',
	'SqliteFileExtensionError'		=> 'Tafadhali tumie mojawapo ya kiendelezi kifuatacho: db, sdb, sqlite.',
	'SqliteParentUnwritableGroup'	=> 'Haiwezi kutengeneza directory ya data <code>%1</code>, kwa sababu directory ya mama <code>%2</code> haiyawezi kuandikwa na seva ya wavuti.<br><br>Kifunguza hiki kimeamua mtumiaji ambapo seva yako ya wavuti inafanya kazi.<br>Fanya directory ya <code>%3</code> iwe inaweza kuandikwa ili kuendelea.<br>Kwenye mfumo wa Unix/Linux fanya:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
	'SqliteParentUnwritableNogroup'	=> 'Haiwezi kutengeneza directory ya data <code>%1</code>, kwa sababu directory ya mama <code>%2</code> haiyawezi kuandikwa na seva ya wavuti.<br><br>Kifunguza hiki hikiweza kumuua mtumiaji ambapo seva yako ya wavuti inafanya kazi.<br>Fanya directory ya <code>%3</code> iwe inaweza kuandikwa na yeye (na wengine!) ili kuendelea.<br>Kwenye mfumo wa Unix/Linux fanya:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
	'SqliteMkdirError'				=> 'Hitilafu ya kutengeneza directory ya data <code>%1</code>.<br>Angalia eneo lake na jaribu tena.',
	'SqliteDirUnwritable'			=> 'Haiwezi kuandika kwenye directory <code>%1</code>.<br>Badilisha ruhusa zake ili seva ya wavuti iweze kuandika kwenye hiyo, kisha jaribu tena.',
	'SqliteReadonly'				=> 'Faili <code>%1</code> haiwezi kuandikwa.',
	'SqliteCantCreateDb'			=> 'Haikuweza kutengeneza faili ya hifadhi ya data <code>%1</code>.',
	'InstallTables'					=> 'Kuweka Majedwali',
	'InstallAborted'				=> 'Ufunguzi umesitishwa kwa sababu ya hitilafu isiyotarajiwa.',
	'ErrorLogoFile'					=> 'Haikuweza kusoma faili ya nembo %1. Hakikisha kuwa faili inapatikana na seva ya wavuti inaweza kuisoma. Ufunguzi wa hifadhi ya data utaendelea bila vipimo vya picha.',
	'ErrorDbConnection'				=> 'Kulikuwa na tatizo kwenye taarifa za muunganisho wa hifadhi ya data ulizotaja, tafadhali rudi nyuma na uangalie kama ni sahihi.',
	'ErrorDatabaseVersion'			=> 'Toleo la hifadhi ya data ni %1 lakini linahitaji angalau %2.',
	'To'							=> 'kwenda',
	'AlterTable'					=> 'Kubadilisha majedwali ya %1',
	'InsertRecord'					=> 'Kuingiza rekodi kwenye jedwali la %1',
	'RenameTable'					=> 'Kubadilisha jina la jedwali la %1',
	'UpdateTable'					=> 'Kusasisha jedwali la %1',
	'InstallDefaultData'			=> 'Kuongeza Data chaguo-msiba',
	'InstallPagesBegin'				=> 'Kuongeza Kurasa chaguo-msiba',
	'InstallPagesEnd'				=> 'Kuongeza Kurasa chaguo-msiba Kumekamilika',
	'InstallSystemAccount'			=> 'Kuongeza Mtumiaji <code>System</code>',
	'InstallDeletedAccount'			=> 'Kuongeza Mtumiaji <code>Deleted</code>',
	'InstallAdmin'					=> 'Kuongeza Mtumiaji Msimamizi',
	'InstallAdminSetting'			=> 'Kuongeza Mapendeleo ya Mtumiaji Msimamizi',
	'InstallAdminGroup'				=> 'Kuongeza Kundi la Wasimamizi',
	'InstallAdminGroupMember'		=> 'Kuongeza Mwanachama wa Kundi la Wasimamizi',
	'InstallEverybodyGroup'			=> 'Kuongeza Kundi la Wote',
	'InstallModeratorGroup'			=> 'Kuongeza Kundi la Wasimamizi',
	'InstallReviewerGroup'			=> 'Kuongeza Kundi la Wapitiaji',
	'InstallLogoImage'				=> 'Kuongeza Picha ya Nembo',
	'LogoImage'						=> 'Picha ya nembo',
	'InstallConfigValues'			=> 'Kuongeza Thamani za Mipangilio',
	'ConfigValues'					=> 'Thamani za Mipangilio',
	'ErrorInsertPage'				=> 'Hitilafu ya kuingiza kurasa %1',
	'ErrorInsertPagePermission'		=> 'Hitilafu ya kuweka ruhusa kwa kurasa %1',
	'ErrorInsertDefaultMenuItem'	=> 'Hitilafu ya kuweka kurasa %1 kama vipengele chaguo-msiba vya menyu',
	'ErrorPageAlreadyExists'		=> 'Kurasa ya %1 tayari inapatikana',
	'ErrorAlterTable'				=> 'Hitilafu ya kubadilisha jedwali la %1',
	'ErrorInsertRecord'				=> 'Hitilafu ya kuingiza rekodi kwenye jedwali la %1',
	'ErrorRenameTable'				=> 'Hitilafu ya kubadilisha jina la jedwali la %1',
	'ErrorUpdatingTable'			=> 'Hitilafu ya kusasisha jedwali la %1',
	'CreatingTable'					=> 'Kutengeneza jedwali la %1',
	'CreatingIndex'					=> 'Kutengeneza index ya %1',
	'CreatingTrigger'				=> 'Kutengeneza trigger ya %1',
	'ErrorAlreadyExists'			=> '%1 tayari inapatikana',
	'ErrorCreatingTable'			=> 'Hitilafu ya kutengeneza jedwali la %1, je, tayari linapatikana?',
	'ErrorCreatingIndex'			=> 'Hitilafu ya kutengeneza index ya %1, je, tayari inapatikana?',
	'ErrorCreatingTrigger'			=> 'Hitilafu ya kutengeneza trigger ya %1, je, tayari inapatikana?',
	'DeletingTables'				=> 'Kufuta Majedwali',
	'DeletingTablesEnd'				=> 'Kufuta Majedwali Kumekamilika',
	'ErrorDeletingTable'			=> 'Hitilafu ya kufuta jedwali la %1. Sababu yenye uwezekano zaidi ni kwamba jedwali halikuna, na katika hali hiyo unaweza ignore onyo hili.',
	'DeletingTable'					=> 'Kufuta jedwali la %1',
	'NextStep'						=> 'Katika hatua inayofuata, kifunguza hiki kimejaribu kuandika faili ya mipangilio iliyosasishwa, %1. Tafadhali hakikisha seva ya wavuti ina ruhusa ya kuandika kwenye faili hiyo, au utapaswa kuhariri kwa mkono. Tena, angalia <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> kwa maelezo.',

	/*
	 Write Config Page
	 */
	'write-config'					=> 'Andika Faili ya Mipangilio',
	'FinalStep'						=> 'Hatua ya Mwisho',
	'Writing'						=> 'Kuandika Faili ya Mipangilio',
	'RemovingWritePrivilege'		=> 'Kuondoa Ruhusa ya Kuandika',
	'InstallationComplete'			=> 'Ufunguzi Umekamilika',
	'ThatsAll'						=> 'Hiyo ndiyo yote! Sasa unaweza <a href="%1">kuona tovuti yako ya WackoWiki</a>.',
	'SecurityConsiderations'		=> 'Mambo ya Usalama',
	'SecurityRisk'					=> 'Inapendekezwa kuondoa ruhusa ya kuandika kwenye %1 sasa baada ya kuandikwa. Kuacha faili hiyo ikiwa inaweza kuandikwa inaweza kuwa hatari ya usalama!<br>yaani %2',
	'RemoveSetupDirectory'			=> 'Unapaswa kufuta directory ya %1 sasa baada ya mchakato wa ufunguzi kumekamilika.',
	'ErrorGivePrivileges'			=> 'Faili ya mipangilio %1 haikuweza kuandikwa. Unapaswa kumpa seva yako ya wavuti ruhusa ya kuandika kwa muda mfupi kwenye directory yako ya WackoWiki, au kwenye faili tupu yenye jina %1<br>%2.<br><br> Usisahau kuondoa tena ruhusa ya kuandika baadaye, yaani, <br>%3.<br><br>',
	'ErrorPrivilegesInstall'		=> 'Ikiwa, kwa sababu yoyote, huwezi kufanya hivyo, utapaswa kunakili maandishi hapa chini kwenye faili mpya na kuhifadhi/pakia kama %1 ndani ya directory ya WackoWiki. Ukishafanya hivyo, tovuti yako ya WackoWiki inapaswa kufanya kazi. Ikiwa sivyo, tafadhali tembelea <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>',
	'ErrorPrivilegesUpgrade'		=> 'Ukishafanya hivyo, tovuti yako ya WackoWiki inapaswa kufanya kazi. Ikiwa sivyo, tafadhali tembelea <a href="https://wackowiki.org/doc/Doc/English/Upgrade" target="_blank">WackoWiki:Doc/English/Upgrade</a>',
	'WrittenAt'						=> 'imeandikwa tarehe ',
	'DontChange'					=> 'usibadilishe wacko_version kwa mkono!',
	'ConfigDescription'				=> 'maelezo ya kina: https://wackowiki.org/doc/Doc/English/Configuration',
	'TryAgain'						=> 'Jaribu Tena',

];