<?php
$lang = [

/*
 Language Settings
 */
	'LangISO'		=> 'ga',
	'LangLocale'	=> 'ga_IE',
	'LangName'		=> 'Gaeilge',
	'LangDir'		=> 'ltr',

	/*
	 Config Defaults

	 localized page tags (no spaces)
	 */
	'ConfigDefaults'	=> [
		'category_page'		=> 'Catagóir',
		'groups_page'		=> 'Grúpanna',
		'users_page'		=> 'Úsáideoirí',
		'tools_page'		=> 'Uirliseí',

		'search_page'		=> 'Cuardaigh',
		'login_page'		=> 'LogáilIsteach',
		'account_page'		=> 'Socruithe',
		'registration_page'	=> 'Clárú',
		'password_page'		=> 'FocalFaire',

		'whatsnew_page'		=> 'NuachtaNua',
		'changes_page'		=> 'AthruitheDéanacha',
		'comments_page'		=> 'TráchtannaDéanacha',
		'index_page'		=> 'InnéacsLeathanach',

		'random_page'		=> 'LeathanachRandom',
		#'help_page'			=> 'Cabhrú',
		#'terms_page'		=> 'Téarmaí',
		#'privacy_page'		=> 'Príobháideacht',
	],

	/*
	 Generic Page Text
	 */
	'TitleInstallation'				=> 'Instaláil WackoWiki',
	'TitleUpdate'					=> 'Nuashonrú WackoWiki',
	'Continue'						=> 'Lean ar aghaidh',
	'Back'							=> 'Ar ais',
	'Recommended'					=> 'moltaithe',
	'InvalidAction'					=> 'Gníomh neamhbhailí',

	/*
	 Locking Check
	 */
	'LockAuthorization'				=> 'Údarú',
	'LockAuthorizationInfo'			=> 'Cuir isteach an focal faire a shábháil tú sa chomhad %1, le do thoil.',
	'LockPassword'					=> 'Focal faire:',
	'LockLogin'						=> 'Logáil isteach',
	'LockPasswordInvalid'			=> 'Focal faire neamhbhailí.',
	'LockedTryLater'				=> 'Tá an láithreán seo á nuashonrú faoi láthair. Bain triail eile as go déanach, le do thoil.',
	'EmptyAuthFile'					=> 'Comhad %1 ar iomarc nó folamh. Cruthaigh an comhad agus socraigh focal faire ann, le do thoil.',


	/*
	 Language Selection Page
	 */
	'lang'							=> 'Cumraíocht Teanga',
	'PleaseUpgradeToR6'				=> 'Féachann sé go bhfuil tú ag rith eisiúnt sean de WackoWiki %1. Chun nuashonrú a dhéanamh ar an eisiúnt seo de WackoWiki, caithfidh tú do shuiteáil a nuashonrú go %2 ar dtús.',
	'UpgradeFromWacko'				=> 'Fáilte go WackoWiki! Féachann sé go bhfuil tú ag nuashonrú ó WackoWiki %1 go %2. Tiocfaidh na páirteanna eile treo duit trí phróiseas an nuashonraithe.',
	'FreshInstall'					=> 'Fáilte go WackoWiki! Tá tú ar an bpointe chun WackoWiki %1 a shuiteáil. Tiocfaidh na páirteanna eile treo duit trí phróiseas an tsuiteála.',
	'PleaseBackup'					=> 'Cuir <strong>réimhshábháil</strong> ar do bhunachar sonraí, ar do chomhad cumraíochta agus ar gach comhad eile a athraithe, ar nós na gcomhad a bhfuil háchtaí áitiúla agus paistí orthu, le do thoil, sula dtosaíonn tú an próiseas nuashonraithe. Is féidir leat seo a theasáint de mhheadhead mór a sheachain.',
	'LangDesc'						=> 'Roghnaigh teanga don phróiseas suiteála, le do thoil. Úsáidfidh an teanga seo freisin mar an teanga réamhshocraithe de do shuiteáil WackoWiki.',

	/*
	 System Requirements Page
	 */
	'version-check'					=> 'Riachtanais an Chórais',
	'PhpVersion'					=> 'Leagan PHP',
	'PhpDetected'					=> 'PHP braite',
	'ModRewrite'					=> 'Síneadú Rewrite Apache (Roghnach)',
	'ModRewriteInstalled'			=> 'Síneadú Rewrite (mod_rewrite) suiteáilte?',
	'Database'						=> 'Bunachar sonraí',
	'PhpExtensions'					=> 'Síneaduithe PHP',
	'Permissions'					=> 'Ceadanna',
	'ReadyToInstall'				=> 'Réidh le suiteáil?',
	'Requirements'					=> 'Caithfidh do fhreastalaí na riachtanais a liostaítear thíos a chomhlíonadh.',
	'OK'							=> 'OK',
	'Problem'						=> 'Fadhb',
	'Example'						=> 'Sampla',
	'NotePhpExtensions'				=> '',
	'ErrorPhpExtensions'			=> 'Féachann sé go bhfuil na síneaduithe PHP luaiteartha as láithreachadh PHP.',
	'PcreWithoutUtf8'				=> 'Níor tiocnaíodh PCRE le tacaíocht UTF-8.',
	'NotePermissions'				=> 'Déanann an suiteálaí iarracht na sonraí cumraíochta a scríobh chuig an comhad %1, atá suiteáilte i do eolaire WackoWiki. Chun é seo a oibriú, caithfidh tú a chinntiú go bhfuil rochtain scríofa ag an bhfreastalaí greáin ar an gcomhad seo. Mura féidir leat é seo a dhéanamh, beidh ort an comhad a chur in eagar de láimh (taispeánfaidh an suiteálaí duit conas).<br><br>Féach ar <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> le tuilleadh sonraí.',
	'ErrorPermissions'				=> 'Féachann sé nach féidir leis an suiteálaí na ceadanna comhaid riachtanacha a shocrú go huathoibríoch chun go n-oibreoidh WackoWiki i gceart. Iarrfaidh ort de níos déanaí sa phróiseas suiteála na ceadanna comhaid riachtanacha a chumraíocht de láimh ar do fhreastalaí.',
	'ErrorMinPhpVersion'			=> 'Caithfidh leagan PHP a bheith níos mó ná %1. Fékann go bhfuil do fhreastalaí ag rith leagan níos sine. Caithfidh tú leagan PHP níos nua-áiríte a chosú chun go n-oibreoidh WackoWiki i gceart.',
	'Ready'							=> 'Comhghlútaí! Fékann go bhfuil do fhreastalaí in ann WackoWiki a rith. Threoilfidh na páirteanna eile tú trí phróiseas an chumraíochta.',

	/*
	 Site Config Page
	 */
	'config-site'					=> 'Cumraíocht an láithreáin',
	'SiteName'						=> 'Ainm na vicí',
	'SiteNameDesc'					=> 'Cuir isteach ainm do shuíomh vicí, le do thoil.',
	'SiteNameDefault'				=> 'MyWikiSite',
	'HomePage'						=> 'Leathanach Baile',
	'HomePageDesc'					=> 'Cuir isteach an ainm a mhaithíonn tú a bheith ar do leathanach baile. Seo an leathanach réamhshocraithe a fheiceann úsáideoirí nuair a thagann siad isteach ar do láithreán agus ba chóir gur <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="Féach ar an gCabhair" target="_blank">WikiName</a> é.',
	'HomePageDefault'				=> 'LeathanachBaile',
	'MultiLang'						=> 'Mód Ilteangach',
	'MultiLangDesc'					=> 'Ceadaíonn an mód ilteangach duit leathanacháin a bheith ag socruithe teanga difriúla laisteadh de shuiteáil amháin. Nuair a bheidh an mód seo cumraithe, cruthaíonn an suiteálaí míleanna roghnacha tosaigh do gach teanga atá ar fáil sa dháileadh.',
	'AllowedLang'					=> 'Teanganna Ceo Leor',
	'AllowedLangDesc'				=> 'Moltaithe nach roghnaigh tú ach an tacú teanga a mhaith leat a úsáid, mar sinneá roghnaítear gach teanga go dtí seo.',
	'AclMode'						=> 'Socruithe ACL réamhshocraithe',
	'AclModeDesc'					=> '',
	'PublicWiki'					=> 'Vicí Poiblí (léamh ag gach duine, scríobh agus tráchtanna ag úsáideoirí cláraithe)',
	'PrivateWiki'					=> 'Vicí Príobháideach (léamh, scríobh agus tráchtanna ag úsáideoirí cláraithe amháin)',
	'Admin'							=> 'Ainm an Riarthóra',
	'AdminDesc'						=> 'Cuir isteach ainm úsáideora an riarthóra. Ba cheart dó seo a bheith ina <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="Féach ar an gCabhair" target="_blank">WikiName</a> (m.sh. <code>WikiAdmin</code>).',
	'NameAlphanumOnly'				=> 'Caithfidh an t-ainm úsáideora a bheith idir %1 agus %2 carachtar ar fad agus náireann ach carachtair alfaiméadúla. Tá carachtair chás uachtair ceo leor.',
	'NameCamelCaseOnly'				=> 'Caithfidh an t-ainm úsáideora a bheith idir %1 agus %2 carachtar ar fad agus a bheith i bhformáid WikiName.',
	'Password'						=> 'Focal Faire an Riarthóra',
	'PasswordDesc'					=> 'Roghnaigh focal faire don riarthóir a bhfuil %1 carachtar ar a laghad.',
	'PasswordConfirm'				=> 'Deimhnigh an Focal Faire:',
	'Mail'							=> 'Seoladh Ríomhphoist an Riarthóra',
	'MailDesc'						=> 'Cuir isteach seoladh ríomhphoist an riarthóra.',
	'Base'							=> 'URL Bunúsach',
	'BaseDesc'						=> 'URL bunúsach do shuíomh WackoWiki. Cuirtear ainmneacha na leathanach leis, mar sin má úsáideann tú mod_rewrite ba chóir don seoladh críochnú le slash ar aghaidh, i.e.',
	'Rewrite'						=> 'Mód Rewrite',
	'RewriteDesc'					=> 'Ba cheart an mód rewrite a chumraíocht má úsáideann tú WackoWiki le húscríobh URL.',
	'Enabled'						=> 'Cumraithe:',
	'ErrorAdminEmail'				=> 'Chuir tú seoladh ríomhphoist neamhbhailí isteach!',
	'ErrorAdminPasswordMismatch'	=> 'Níor ionraíonn na focail faire!',
	'ErrorAdminPasswordShort'		=> 'Tá focal faire an riarthóra ró-ghiorr! Is é an fad íosta %1 carachtar.',
	'ModRewriteStatusUnknown'		=> 'Ní féidir leis an suiteálaí a dheimhniú go bhfuil mod_rewrite cumraithe. Ní léir, áfach, go bhfuil sé díchumraithe.',

	/*
	 Database Config Page
	 */
	'config-database'				=> 'Cumraíocht an Bhunachar Sonraí',
	'DbDriver'						=> 'Driver',
	'DbDriverDesc'					=> 'An driver bunachar sonraí is mian leat a úsáid.',
	'DbSqlMode'						=> 'Mód SQL',
	'DbSqlModeDesc'					=> 'An mód SQL is mian leat a úsáid.',
	'DbVendor'						=> 'Díoltóir',
	'DbVendorDesc'					=> 'An díoltóir bunachar sonraí a úsáideann tú.',
	'DbCharset'						=> 'Réimre Carachtair',
	'DbCharsetDesc'					=> 'An réimre carachtair bunachar sonraí is mian leat a úsáid.',
	'DbEngine'						=> 'Inneall',
	'DbEngineDesc'					=> 'An inneall bunachar sonraí is mian leat a úsáid.',
	'DbHost'						=> 'Óstaigh',
	'DbHostDesc'					=> 'An t-óstaigh ar a bhfuil do fhreastalaí bunachar sonraí ag rith, de ghnáth <code>127.0.0.1</code> nó <code>localhost</code> (i.e. an mearfhost ar a bhfuil do láithreán WackoWiki).',
	'DbPort'						=> 'Port (Roghnach)',
	'DbPortDesc'					=> 'Uimhir an phoirt trínar féidir rochtain a fháil ar do fhreastalaí bunachar sonraí. Fág é folamh chun an uimhir poirt réamhshocraithe a úsáid.',
	'DbName'						=> 'Ainm an Bhunachar Sonraí',
	'DbNameDesc'					=> 'An bunachar sonraí a bhfuil WackoWiki le húsáid. Caithfidh an bunachar sonraí seo a bheith ann cheana féin sula leanann tú ar aghaidh!',
	'DbNameSqliteDesc'				=> 'An t-eolaire sonraí agus ainm an chomhaid a bhfuil SQLite le húsáid le WackoWiki.',
	'DbNameSqliteHelp'				=> 'Stórálann SQLite gach sonraí i gcomhad amháin.<br><br>Caithfidh an t-eolaire a chuireann tú ar fáil a bheith inscriobhnach ag an bhfreastalaí greáin agus an tsuiteáil ar siúl.<br><br>Níor chóir <strong>go</strong> a bheith inroichte trí an líon treamh.<br><br>Scríobfaidh an suiteálaí comhad <code>.htaccess</code> in éineacht leis, ach má theip ar an sin, is féidir le duine rochtain a fháil ar do bhunachar sonraí amhlain.<br>Cuimsíonn sé sin sonraí úsáideora amhlain (seoladh ríomhphoist, focail faire á chásáil) chomh maith le leathanacháin cosraithe agus sonraí eile atá srianta ar an vicí.<br><br>Sméanigh an bunachar sonraí a chur áit éile ar fad, mar shampla i <code>/var/lib/wackowiki/yourwiki</code>.',
	'DbUser'						=> 'Ainm Úsáideora',
	'DbUserDesc'					=> 'Ainm an úsáideora a úsáidtear chun nasc a dhéanamh le do bhunachar sonraí.',
	'DbPassword'					=> 'Focal Faire',
	'DbPasswordDesc'				=> 'Focal faire an úsáideora a úsáidtear chun nasc a dhéanamh le do bhunachar sonraí.',
	'Prefix'						=> 'Réimre na dtábla',
	'PrefixDesc'					=> 'Réimre na dtáblaí go léir a úsáideann WackoWiki. Is féidir leat roinnt suiteálacha WackoWiki a rith leis an mbunachar sonraí céanna trí réimríonna tábla difriúla a chumraíocht (m.sh. wacko_).',
	'ErrorNoDbDriverDetected'		=> 'Níor aimsíodh aon driver bunachar sonraí, cumraigh an síneadú mysqli nó pdo_mysql i do chomhad php.ini, le do thoil.',
	'ErrorNoDbDriverSelected'		=> 'Níor roghnaíodh aon driver bunachar sonraí, roghaigh ceann amháin as an liosta, le do thoil.',
	'DeleteTables'					=> 'Scrios na táblaí atá ann?',
	'DeleteTablesDesc'				=> 'FÁILT! Má leanann tú ar aghaidh leis an rogha seo roghnaithe, scriosfar gach sonraí vicí reatha as do bhunachar sonraí. Ní féidir é seo a chur ar ceal, agus beidh ort na sonraí a chóipeáil de láimh ó réimhshábháil.',
	'ConfirmTableDeletion'			=> 'An bhfuil fonn ort gach tábla vicí reatha a scriosadh?',

	/*
	 Database Installation Page
	 */
	'install-database'				=> 'Suiteáil an Bhunachar Sonraí',
	'TestingConfiguration'			=> 'Tástáil an Chumraíochta',
	'TestConnectionString'			=> 'Tástáil socruithe nascaithe an bhunachar sonraí',
	'TestDatabaseExists'			=> 'Seiceáil an bhfuil an bunachar sonraí a shonraigh tú ann',
	'TestDatabaseVersion'			=> 'Seiceáil riachtanais leagan íosta an bhunachar sonraí',
	'SqliteFileExtensionError'		=> 'Bain úsáid as ceann amháin de na síneaduithe comhaid db, sdb, sqlite.',
	'SqliteParentUnwritableGroup'	=> 'Ní féidir an t-eolaire sonraí <code>%1</code> a chruthú, mar nach bhfuil an eolaire máthair <code>%2</code> inscriobhnach ag an bhfreastalaí greáin.<br><br>Shocraigh an suiteálaí an úsáideoir faoina bhfuil do bhfreastalaí greáin ag rith.<br>Déan an t-eolaire <code>%3</code> inscriobhnach dó chun leanúint ar aghaidh.<br>Ar chóras Unix/Linux, déan:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
	'SqliteParentUnwritableNogroup'	=> 'Ní féidir an t-eolaire sonraí <code>%1</code> a chruthú, mar nach bhfuil an eolaire máthair <code>%2</code> inscriobhnach ag an bhfreastalaí greáin.<br><br>Níorbh fhéidir don suiteálaí an úsáideoir faoina bhfuil do bhfreastalaí greáin ag rith a shocrú.<br>Déan an t-eolaire <code>%3</code> inscriobhnach don domhan ar fad (agus do dhaoine eile!) chun leanúint ar aghaidh.<br>Ar chóras Unix/Linux, déan:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
	'SqliteMkdirError'				=> 'Earráid ag cruthú an t-eolaire sonraí <code>%1</code>.<br>Seiceáil an suíomh agus bain triail eile as.',
	'SqliteDirUnwritable'			=> 'Ní féidir scríobh sa chlár <code>%1</code>.<br> athraigh a cheadanna chun go mbeidh an bhfreastalaí greáin in ann scríobh ann, agus bain triail eile as.',
	'SqliteReadonly'				=> 'Ní féidir scríobh sa chomhad <code>%1</code>.',
	'SqliteCantCreateDb'			=> 'Níorbh fhéidir an comhad bunachar sonraí <code>%1</code> a chruthú.',
	'InstallTables'					=> 'Suiteáil na táblaí',
	'InstallAborted'				=> 'Stopadh an tsuiteála mar gheall ar earráid neamhthuartha.',
	'ErrorLogoFile'					=> 'Níorbh fhéidir an comhad logo %1 a léamh. Seiceáil go bhfuil an comhad ann agus gur féidir leis an bhfreastalaí greáin é a léamh. Leanfhadh an suiteáil bunachar sonraí ar aghaidh gan toise aitreabhacha íomhá.',
	'ErrorDbConnection'				=> 'Bhí fadhb le sonraí nascaithe an bhunachar sonraí a shonraigh tú, fill go dtí an leathanach roimhe seo agus seiceáil go bhfuil siad ceart.',
	'ErrorDatabaseVersion'			=> 'Is é leagan an bhunachar sonraí %1 ach tá %2 ar a laghad riachtanach.',
	'To'							=> 'go',
	'AlterTable'					=> 'Tábla %1 á athrú',
	'InsertRecord'					=> 'Taifead á insreordú sa tábla %1',
	'RenameTable'					=> 'Tábla %1 á athainmniú',
	'UpdateTable'					=> 'Tábla %1 á nuashonrú',
	'InstallDefaultData'			=> 'Sonraí réamhshocraithe á gcur leis',
	'InstallPagesBegin'				=> 'Leathanacháin réamhshocraithe á gcur leis',
	'InstallPagesEnd'				=> 'Tá leathanacháin réamhshocraithe curtha leis',
	'InstallSystemAccount'			=> 'Úsáideoir <code>System</code> á gcur leis',
	'InstallDeletedAccount'			=> 'Úsáideoir <code>Deleted</code> á gcur leis',
	'InstallAdmin'					=> 'Úsáideoir riarthóra á gcur leis',
	'InstallAdminSetting'			=> 'Socruithe an úsáideora riarthóra á gcur leis',
	'InstallAdminGroup'				=> 'Grúpa na riarthóirí á gcur leis',
	'InstallAdminGroupMember'		=> 'Ball den ghrúpa riarthóirí á gcur leis',
	'InstallEverybodyGroup'			=> 'Grúpa na nDaoine uile á gcur leis',
	'InstallModeratorGroup'			=> 'Grúpa na modhnóirí á gcur leis',
	'InstallReviewerGroup'			=> 'Grúpa na n-athbhreithneoirí á gcur leis',
	'InstallLogoImage'				=> 'Íomhá an logo á gcur leis',
	'LogoImage'						=> 'Íomhá an logo',
	'InstallConfigValues'			=> 'Luachanna cumraíochta á gcur leis',
	'ConfigValues'					=> 'Luachanna Cumraíochta',
	'ErrorInsertPage'				=> 'Earráid ag insreordú leathanach %1',
	'ErrorInsertPagePermission'		=> 'Earráid ag socraithe ceadanna leathanach %1',
	'ErrorInsertDefaultMenuItem'	=> 'Earráid ag socraithe leathanach %1 mar mhír roghnacha réamhshocraithe',
	'ErrorPageAlreadyExists'		=> 'Tá an leathanach %1 ann cheana féin',
	'ErrorAlterTable'				=> 'Earráid ag athrú ar an tábla %1',
	'ErrorInsertRecord'				=> 'Earráid ag insreordú sa tábla %1',
	'ErrorRenameTable'				=> 'Earráid ag athainmniú an tábla %1',
	'ErrorUpdatingTable'			=> 'Earráid ag nuashonrú an tábla %1',
	'CreatingTable'					=> 'Tábla %1 á chruthú',
	'CreatingIndex'					=> 'Innéacs %1 á chruthú',
	'CreatingTrigger'				=> 'Trígear %1 á chruthú',
	'ErrorAlreadyExists'			=> 'Tá an %1 ann cheana féin',
	'ErrorCreatingTable'			=> 'Earráid ag tábla %1 a chruthú, an bhfuil sé ann cheana féin?',
	'ErrorCreatingIndex'			=> 'Earráid ag innéacs %1 a chruthú, an bhfuil sé ann cheana féin?',
	'ErrorCreatingTrigger'			=> 'Earráid ag trígear %1 a chruthú, an bhfuil sé ann cheana féin?',
	'DeletingTables'				=> 'Táblaí á scriosadh',
	'DeletingTablesEnd'				=> 'Tá táblaí scriosta',
	'ErrorDeletingTable'			=> 'Earráid ag scriosadh an tábla %1. Is é an chúis is dócha nach bhfuil an tábla ann, agus sa chás sin is féidir leat an foláireamh seo a shárú.',
	'DeletingTable'					=> 'Tábla %1 á scriosadh',
	'NextStep'						=> 'Sa chéad chéim eile, déanann an suiteálaí iarracht an comhad cumraíochta nuashonraithe, %1, a scríobh. Dearbhaigh go bhfuil rochtain scríofa ag an bhfreastalaí greáin ar an gcomhad, nó beidh ort é a chur in eagar de láimh. Arís, féach ar <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> le tuilleadh sonraí.',

	/*
	 Write Config Page
	 */
	'write-config'					=> 'Scríob an Comhad Cumraíochta',
	'FinalStep'						=> 'An Chéim Dheireanach',
	'Writing'						=> 'An Comhad Cumraíochta á scríobh',
	'RemovingWritePrivilege'		=> 'An Cead Scríofa á bhaint',
	'InstallationComplete'			=> 'Tá an Suiteáil Críochnaithe',
	'ThatsAll'						=> 'Sin é go léir! Is féidir leat <a href="%1">do láithreán WackoWiki a fheiceáil</a> anois.',
	'SecurityConsiderations'		=> 'Considerations Slándála',
	'SecurityRisk'					=> 'Moltaithe go dtí go dtí tú rochtain scríofa a bhaint de %1 a luaithe don chéad uair é scríobh. Is féidir an comhad a bheith inscriobhnach ina chúis shlándála!<br>i.e. %2',
	'RemoveSetupDirectory'			=> 'Ba chóir duit an t-eolaire %1 a scriosadh a luaithe don phróiseas suiteála a bheith críochnaithe.',
	'ErrorGivePrivileges'			=> 'Níorbh fhéidir an comhad cumraíochta %1 a scríobh. Beidh ort rochtain scríofa sealadach a thabhairt don bhfreastalaí greáin ar do cheolaire WackoWiki, nó ar chomhad folamh dar teideal %1<br>%2.<br><br> Ná dearmad rochtain scríofa a bhaint arís go déanach, i.e. <br>%3.<br><br>',
	'ErrorPrivilegesInstall'		=> 'Más rud é nach féidir leat é seo a dhéanamh, ar ábhar ar bith, beidh ort an téacs thíos a chóipeáil chuig comhad nua agus a shábháil (nó a uaslódáil) mar %1 chuig eolaire WackoWiki. Nuair a bheidh tú déanta seo, ba chóir do láithreán WackoWiki a oibriú. Mura n-oibreoidh, tabhair cuairt ar <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>',
	'ErrorPrivilegesUpgrade'		=> 'Nuair a bheidh tú déanta seo, ba chóir do láithreán WackoWiki a oibriú. Mura n-oibreoidh, tabhair cuairt ar <a href="https://wackowiki.org/doc/Doc/English/Upgrade" target="_blank">WackoWiki:Doc/English/Upgrade</a>',
	'WrittenAt'						=> 'scríofa ag ',
	'DontChange'					=> 'ná athraigh wacko_version de láimh!',
	'ConfigDescription'				=> 'cur síos mionsonraithe: https://wackowiki.org/doc/Doc/English/Configuration',
	'TryAgain'						=> 'Bain triail eile as',

];