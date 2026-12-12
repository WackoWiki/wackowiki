<?php
$lang = [

/*
   Language Settings
*/
'LangISO'		=> 'mr',
'LangLocale'	=> 'mr_IN',
'LangName'		=> 'मराठी',
'LangDir'		=> 'ltr',

/*
   Config Defaults

   localized page tags (no spaces)
*/
'ConfigDefaults'	=> [
	'category_page'		=> 'श्रेणी',
	'groups_page'		=> 'गट',
	'users_page'		=> 'वापरकर्ते',
	'tools_page'		=> 'प्रशासकटूल',

	'search_page'		=> 'शोध',
	'login_page'		=> 'लॉगिन',
	'account_page'		=> 'सेटिंग्ज',
	'registration_page'	=> 'नोंदणी',
	'password_page'		=> 'पासवर्ड',

	'whatsnew_page'		=> 'नवीनकाय',
	'changes_page'		=> 'अलीकडीलबदल',
	'comments_page'		=> 'अलीकडीलटिप्पण्या',
	'index_page'		=> 'पृष्ठसूची',

	'random_page'		=> 'एकतुफेलपृष्ठ',
	#'help_page'			=> 'Help',
	#'terms_page'		=> 'Terms',
	#'privacy_page'		=> 'Privacy',
],

/*
   Generic Page Text
*/
'TitleInstallation'				=> 'WackoWiki संस्थापना',
'TitleUpdate'					=> 'WackoWiki अद्ययावत',
'Continue'						=> 'पुढे',
'Back'							=> 'मागे',
'Recommended'					=> 'शिफारस केलेले',
'InvalidAction'					=> 'अवैध कृती',

/*
   Locking Check
 */
'LockAuthorization'				=> 'प्राधिकृतता',
'LockAuthorizationInfo'			=> 'कृपया तुम्ही %1 फाइलमध्ये जतन केलेला पासवर्ड टाका.',
'LockPassword'					=> 'पासवर्ड:',
'LockLogin'						=> 'लॉगिन',
'LockPasswordInvalid'			=> 'अवैध पासवर्ड.',
'LockedTryLater'				=> 'या साइटचे सध्या नूतनीकरण सुरू आहे. कृपया नंतर पुन्हा प्रयत्न करा.',
'EmptyAuthFile'					=> '%1 फाइल नाही किंवा रिकामी आहे. कृपया फाइल तयार करा आणि त्या फाइलमध्ये पासवर्ड सेट करा.',


/*
   Language Selection Page
*/
'lang'							=> 'भाषा विन्यास',
'PleaseUpgradeToR6'				=> 'तुम्ही WackoWiki %1 ची जुनी आवृत्ती वापरत आहात असे दिसते. WackoWiki च्या या आवृत्तीत अद्ययावत करण्यासाठी आधी तुमची स्थापना %2 पर्यंत अद्ययावत करा.',
'UpgradeFromWacko'				=> 'WackoWiki मधे स्वागत आहे! तुम्ही WackoWiki %1 पासून %2 मध्ये अद्ययावत करत आहात असे दिसते.  पुढील काही पृष्ठे तुम्हाला नूतनीकरणाच्या प्रक्रियेतून मार्गदर्शन करतील.',
'FreshInstall'					=> 'WackoWiki मधे स्वागत आहे! तुम्ही WackoWiki %1 संस्थापित करणार आहात.  पुढील काही पृष्ठे तुम्हाला संस्थापनाच्या प्रक्रियेतून मार्गदर्शन करतील.',
'PleaseBackup'					=> 'कृपया नूतनीकरण सुरू करण्यापूर्वी तुमचा डेटाबेस, कॉन्फिगरेशन फाइल आणि स्थानिक हॅक व पॅच लावलेल्या सर्व बदललेल्या फाइल्सचा <strong>बॅकअप</strong> घ्या. यामुळे मोठी अडचण टाळता येईल.',
'LangDesc'						=> 'संस्थापन प्रक्रियेसाठी कृपया एक भाषा निवडा. ही भाषा तुमच्या WackoWiki संस्थापनासाठीही डीफॉल्ट भाषा म्हणून वापरली जाईल.',

/*
   System Requirements Page
*/
'version-check'					=> 'प्रणालीच्या आवश्यकता',
'PhpVersion'					=> 'PHP आवृत्ती',
'PhpDetected'					=> 'सापडलेले PHP',
'ModRewrite'					=> 'Apache Rewrite एक्स्टेंशन (ऐच्छिक)',
'ModRewriteInstalled'			=> 'Rewrite एक्स्टेंशन (mod_rewrite) स्थापित आहे?',
'Database'						=> 'डेटाबेस',
'PhpExtensions'					=> 'PHP एक्स्टेंशन',
'Permissions'					=> 'परवानग्या',
'ReadyToInstall'				=> 'संस्थापनासाठी तयार आहात?',
'Requirements'					=> 'तुमचा सर्व्हर खालील नमूद केलेल्या आवश्यकता पूर्ण करत असणे आवश्यक आहे.',
'OK'							=> 'OK',
'Problem'						=> 'समस्या',
'Example'						=> 'उदाहरण',
'NotePhpExtensions'				=> '',
'ErrorPhpExtensions'			=> 'तुमच्या PHP संस्थापनात WackoWiki साठी आवश्यक असलेल्या दर्शवलेल्या PHP एक्स्टेंशन दिसत नाहीत.',
'PcreWithoutUtf8'				=> 'PCRE ला UTF-8 सपोर्टसह संकलित केलेले नाही.',
'NotePermissions'				=> 'हा इन्स्टॉलर तुमच्या WackoWiki डिरेक्टरीतील %1 फाइलमध्ये विन्यासाचा डेटा लिहिण्याचा प्रयत्न करेल. हे काम करण्यासाठी वेब सर्व्हरला या फाइलवर लिहिण्याची परवानगी आहे याची खात्री करा.  जर तुम्ही हे करू शकत नसाल, तर फाइल तुम्ही स्वतः संपादित करावी लागेल (इन्स्टॉलर तुम्हाला ते कसे करावे हे सांगेल).<br><br>सविस्तर माहितीसाठी <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> पहा.',
'ErrorPermissions'				=> 'असे दिसते की WackoWiki चे काम नीट होण्यासाठी इन्स्टॉलर आवश्यक फाइल परवानग्या आपोआप सेट करू शकत नाही. संस्थापन प्रक्रियेच्या नंतर तुम्हाला सर्व्हरवरील आवश्यक फाइल परवानग्या स्वतः ठरवण्यास सांगितले जाईल.',
'ErrorMinPhpVersion'			=> 'PHP आवृत्ती %1 पेक्षा मोठी असणे आवश्यक आहे. तुमचा सर्व्हर जुनी आवृत्ती चालवत असल्याचे दिसते.  WackoWiki ने नीट काम करण्यासाठी तुम्ही नवीन PHP आवृत्तीत अपग्रेड करणे आवश्यक आहे.',
'Ready'							=> 'अभिनंदन, तुमचा सर्व्हर WackoWiki चालवण्यास सक्षम असल्याचे दिसते. पुढील काही पृष्ठे तुम्हाला विन्यासाच्या प्रक्रियेतून मार्गदर्शन करतील.',

/*
   Site Config Page
*/
'config-site'					=> 'साइट विन्यास',
'SiteName'						=> 'विकीचे नाव',
'SiteNameDesc'					=> 'कृपया तुमच्या विकी साइटचे नाव टाका.',
'SiteNameDefault'				=> 'MyWikiSite',
'HomePage'						=> 'मुख्य पृष्ठ',
'HomePageDesc'					=> 'तुम्हाला तुमच्या मुख्य पृष्ठाला द्यायचे नाव टाका. तुमची साइट भेट देणारे अभ्यागत हेच पृष्ठ पाहतील आणि ते <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="मदत पहा" target="_blank">WikiName</a> असावे.',
'HomePageDefault'				=> 'मुख्यपृष्ठ',
'MultiLang'						=> 'बहुभाषिक मोड',
'MultiLangDesc'					=> 'बहुभाषिक मोडमध्ये तुम्ही एकाच संस्थापनात वेगवेगळ्या भाषा सेटिंग्ज असलेली पृष्ठे ठेवू शकता. हा मोड सक्षम केल्यावर इन्स्टॉलर वितरणातील सर्व उपलब्ध भाषांसाठी सुरुवातीची मेनू नोंदी तयार करतो.',
'AllowedLang'					=> 'परवानग्य असलेल्या भाषा',
'AllowedLangDesc'				=> 'तुम्हाला वापरायच्या असलेल्या भाषांचा संचच निवडणे अधिक सोयीचे असते, अन्यथा सर्व भाषा निवडल्या जातात.',
'AclMode'						=> 'डीफॉल्ट ACL सेटिंग्ज',
'AclModeDesc'					=> '',
'PublicWiki'					=> 'सार्वजनिक विकी (सर्वांना वाचन, नोंदणीकृत वापरकर्त्यांना लेखन आणि टिप्पणी)',
'PrivateWiki'					=> 'खाजगी विकी (वाचन, लेखन, टिप्पणी फक्त नोंदणीकृत वापरकर्त्यांसाठी)',
'Admin'							=> 'प्रशासकाचे नाव',
'AdminDesc'						=> 'प्रशासकाचे वापरकर्तानाव टाका. हे <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="मदत पहा" target="_blank">WikiName</a> असावे (उदा. <code>WikiAdmin</code>).',
'NameAlphanumOnly'				=> 'वापरकर्तानाव %1 ते %2 अक्षरे लांब असणे आवश्यक आहे आणि त्यात फक्त अक्षरे व अंक असावेत. मोठ्या अक्षरांचा वापर चालण्यासारखा आहे.',
'NameCamelCaseOnly'				=> 'वापरकर्तानाव %1 ते %2 अक्षरे लांब असणे आवश्यक आहे आणि ते WikiName स्वरूपात असावे.',
'Password'						=> 'प्रशासकाचा पासवर्ड',
'PasswordDesc'					=> 'प्रशासकासाठी किमान %1 अक्षरांचा पासवर्ड निवडा.',
'PasswordConfirm'				=> 'पासवर्ड पुन्हा टाका:',
'Mail'							=> 'प्रशासकाचा ईमेल पत्ता',
'MailDesc'						=> 'प्रशासकाचा ईमेल पत्ता टाका.',
'Base'							=> 'मूळ URL',
'BaseDesc'						=> 'तुमच्या WackoWiki साइटचा मूळ URL.  यात पृष्ठांची नावं जोडली जातात, म्हणून mod_rewrite वापरत असाल तर पत्ता फॉरवर्ड स्लॅशने संपत असावा, म्हणजे,',
'Rewrite'						=> 'Rewrite मोड',
'RewriteDesc'					=> 'तुम्ही WackoWiki सोबत URL rewriting वापरत असाल तर Rewrite मोड सक्षम केलेला असावा.',
'Enabled'						=> 'सक्षम:',
'ErrorAdminEmail'				=> 'तुम्ही अवैध ईमेल पत्ता टाकला आहे!',
'ErrorAdminPasswordMismatch'	=> 'पासवर्ड जुळत नाहीत!.',
'ErrorAdminPasswordShort'		=> 'प्रशासकाचा पासवर्ड खूप लहान आहे! किमान लांबी %1 अक्षरे आहे.',
'ModRewriteStatusUnknown'		=> 'इन्स्टॉलरला mod_rewrite सक्षम आहे याची खात्री करता येत नाही. तरी, याचा अर्थ तो बंद आहे असा नाही.',

/*
   Database Config Page
*/
'config-database'				=> 'डेटाबेस विन्यास',
'DbDriver'						=> 'ड्रायव्हर',
'DbDriverDesc'					=> 'तुम्हाला वापरायचा डेटाबेस ड्रायव्हर.',
'DbSqlMode'						=> 'SQL मोड',
'DbSqlModeDesc'					=> 'तुम्हाला वापरायचा SQL मोड.',
'DbVendor'						=> 'पुरवठादार',
'DbVendorDesc'					=> 'तुम्ही वापरत असलेला डेटाबेस पुरवठादार.',
'DbCharset'						=> 'कॅरेक्टरसेट',
'DbCharsetDesc'					=> 'तुम्हाला वापरायचा डेटाबेस कॅरेक्टरसेट.',
'DbEngine'						=> 'इंजिन',
'DbEngineDesc'					=> 'तुम्हाला वापरायचा डेटाबेस इंजिन.',
'DbHost'						=> 'होस्ट',
'DbHostDesc'					=> 'तुमचा डेटाबेस सर्व्हर ज्या होस्टवर चालतो, साधारणपणे <code>127.0.0.1</code> किंवा <code>localhost</code> (म्हणजे तुमची WackoWiki साइट असलेलीच मशीन).',
'DbPort'						=> 'पोर्ट (ऐच्छिक)',
'DbPortDesc'					=> 'तुमच्या डेटाबेस सर्व्हरला ज्या पोर्टने पोहोचता येते तो पोर्ट क्रमांक. डीफॉल्ट पोर्ट क्रमांक वापरण्यासाठी तो रिकामा ठेवा.',
'DbName'						=> 'डेटाबेसचे नाव',
'DbNameDesc'					=> 'WackoWiki ने वापरायचा डेटाबेस. तुम्ही पुढे जाण्यापूर्वी हा डेटाबेस आधीपासून अस्तित्वात असणे आवश्यक आहे!',
'DbNameSqliteDesc'				=> 'WackoWiki साठी SQLite ने वापरायचा डेटा डिरेक्टरी आणि फाइलचे नाव.',
'DbNameSqliteHelp'				=> 'SQLite सर्व डेटा एकाच फाइलमध्ये साठवतो.<br><br>संस्थापनाच्या वेळी तुम्ही दिलेली डिरेक्टरी वेब सर्व्हरकडून लिहिण्यायोग्य असणे आवश्यक आहे.<br><br>ती वेबमार्फत उपलब्ध <strong>नसावी</strong>.<br><br>इन्स्टॉलर त्यासोबत <code>.htaccess</code> फाइल लिहेल, पण ते जर अपयशी झाले तर कोणीतरी तुमच्या मूळ डेटाबेसमध्ये प्रवेश करू शकेल.<br>यात मूळ वापरकर्ता डेटा (ईमेल पत्ते, हॅश केलेले पासवर्ड) तसेच संरक्षित पृष्ठे आणि विकीवरील इतर प्रतिबंधित डेटा समाविष्ट आहे.<br><br>डेटाबेस कुठे तरी वेगळ्या ठिकाणी ठेवण्याचा विचार करा, उदा. <code>/var/lib/wackowiki/yourwiki</code>.',
'DbUser'						=> 'वापरकर्तानाव',
'DbUserDesc'					=> 'तुमच्या डेटाबेसशी जोडण्यासाठी वापरल्या जाणाऱ्या वापरकर्त्याचे नाव.',
'DbPassword'					=> 'पासवर्ड',
'DbPasswordDesc'				=> 'तुमच्या डेटाबेसशी जोडण्यासाठी वापरल्या जाणाऱ्या वापरकर्त्याचा पासवर्ड.',
'Prefix'						=> 'टेबल प्रिफिक्स',
'PrefixDesc'					=> 'WackoWiki ने वापरलेल्या सर्व टेबलांचा प्रिफिक्स. यामुळे तुम्ही वेगवेगळ्या टेबल प्रिफिक्स (उदा. wacko_) वापरून एकाच डेटाबेसवर WackoWiki ची अनेक संस्थापने चालवू शकता.',
'ErrorNoDbDriverDetected'		=> 'कोणताही डेटाबेस ड्रायव्हर सापडला नाही, कृपया तुमच्या php.ini फाइलमध्ये mysqli किंवा pdo_mysql एक्स्टेंशन सक्षम करा.',
'ErrorNoDbDriverSelected'		=> 'कोणताही डेटाबेस ड्रायव्हर निवडलेला नाही, कृपया यादीतून एक निवडा.',
'DeleteTables'					=> 'अस्तित्वातील टेबल्स हटवायच्या?',
'DeleteTablesDesc'				=> 'सावधान! तुम्ही हा पर्याय निवडून पुढे गेल्यास सध्याचा सर्व विकी डेटा तुमच्या डेटाबेसमधून पुसला जाईल.  हे पूर्ववत करता येणार नाही, आणि तुम्हाला बॅकअपमधून डेटा स्वतः पुन्हा आणावा लागेल.',
'ConfirmTableDeletion'			=> 'तुम्हाला खात्री आहे का की सध्याच्या सर्व विकी टेबल्स हटवायच्या आहेत?',

/*
   Database Installation Page
*/
'install-database'				=> 'डेटाबेस संस्थापना',
'TestingConfiguration'			=> 'विन्यास तपासणी',
'TestConnectionString'			=> 'डेटाबेस जोडणीच्या सेटिंग्ज तपासत आहे',
'TestDatabaseExists'			=> 'तुम्ही दिलेला डेटाबेस अस्तित्वात आहे याची तपासणी करत आहे',
'TestDatabaseVersion'			=> 'डेटाबेसच्या किमान आवृत्तीच्या आवश्यकतांची तपासणी करत आहे',
'SqliteFileExtensionError'		=> 'कृपया खालीलपैकी एक फाइल एक्स्टेंशन वापरा: db, sdb, sqlite.',
'SqliteParentUnwritableGroup'	=> 'डेटा डिरेक्टरी <code>%1</code> तयार करता येत नाही, कारण पॅरेंट डिरेक्टरी <code>%2</code> वेब सर्व्हरकडून लिहिण्यायोग्य नाही.<br><br>इन्स्टॉलरने तुमचा वेब सर्व्हर कोणत्या वापरकर्त्याप्रमाणे चालतो ते ठरवले आहे.<br>पुढे जाण्यासाठी <code>%3</code> डिरेक्टरी त्याला लिहिण्यायोग्य करा.<br>Unix/Linux प्रणालीवर हे करा:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
'SqliteParentUnwritableNogroup'	=> 'डेटा डिरेक्टरी <code>%1</code> तयार करता येत नाही, कारण पॅरेंट डिरेक्टरी <code>%2</code> वेब सर्व्हरकडून लिहिण्यायोग्य नाही.<br><br>इन्स्टॉलरला तुमचा वेब सर्व्हर कोणत्या वापरकर्त्याप्रमाणे चालतो ते ठरवता आले नाही.<br>पुढे जाण्यासाठी <code>%3</code> डिरेक्टरी जगव्यात (आणि इतरांनाही!) लिहिण्यायोग्य करा.<br>Unix/Linux प्रणालीवर हे करा:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
'SqliteMkdirError'				=> 'डेटा डिरेक्टरी <code>%1</code> तयार करताना त्रुटी आली.<br>ठिकाण तपासा आणि पुन्हा प्रयत्न करा.',
'SqliteDirUnwritable'			=> 'डिरेक्टरी <code>%1</code> मध्ये लिहिणे शक्य होत नाही.<br>त्याची परवानग्या बदला जेणेकरून वेब सर्व्हर त्यात लिहू शकेल आणि पुन्हा प्रयत्न करा.',
'SqliteReadonly'				=> 'फाइल <code>%1</code> लिहिण्यायोग्य नाही.',
'SqliteCantCreateDb'			=> 'डेटाबेस फाइल <code>%1</code> तयार करता आली नाही.',
'InstallTables'					=> 'टेबल्स स्थापित करत आहे',
'InstallAborted'				=> 'अनपेक्षित त्रुटीमुळे संस्थापन थांबवले गेले.',
'ErrorLogoFile'					=> 'लोगो फाइल %1 वाचता आली नाही. फाइल अस्तित्वात आहे आणि वेब सर्व्हरला वाचता येते याची तपासणी करा. प्रतिमा आकाराशिवाय डेटाबेस संस्थापन पुढे चालू राहील.',
'ErrorDbConnection'				=> 'तुम्ही दिलेल्या डेटाबेस जोडणीच्या तपशीलांमध्ये समस्या आली, कृपया मागे जाऊन ते योग्य आहेत याची तपासणी करा.',
'ErrorDatabaseVersion'			=> 'डेटाबेसची आवृत्ती %1 आहे पण किमान %2 आवश्यक आहे.',
'To'							=> 'मध्ये',
'AlterTable'					=> '%1 टेबल बदलत आहे',
'InsertRecord'					=> '%1 टेबलमध्ये नोंद टाकत आहे',
'RenameTable'					=> '%1 टेबलचे नाव बदलत आहे',
'UpdateTable'					=> '%1 टेबल अद्ययावत करत आहे',
'InstallDefaultData'			=> 'डीफॉल्ट डेटा जोडत आहे',
'InstallPagesBegin'				=> 'डीफॉल्ट पृष्ठे जोडत आहे',
'InstallPagesEnd'				=> 'डीफॉल्ट पृष्ठे जोडणे पूर्ण झाले',
'InstallSystemAccount'			=> '<code>System</code> वापरकर्ता जोडत आहे',
'InstallDeletedAccount'			=> '<code>Deleted</code> वापरकर्ता जोडत आहे',
'InstallAdmin'					=> 'प्रशासक वापरकर्ता जोडत आहे',
'InstallAdminSetting'			=> 'प्रशासक वापरकर्त्याच्या प्राधान्ये जोडत आहे',
'InstallAdminGroup'				=> 'प्रशासक गट जोडत आहे',
'InstallAdminGroupMember'		=> 'प्रशासक गटाचा सदस्य जोडत आहे',
'InstallEverybodyGroup'			=> 'सर्वांचा गट जोडत आहे',
'InstallModeratorGroup'			=> 'मॉडेरेटर गट जोडत आहे',
'InstallReviewerGroup'			=> 'पुनरावलोकक गट जोडत आहे',
'InstallLogoImage'				=> 'लोगो प्रतिमा जोडत आहे',
'LogoImage'						=> 'लोगो प्रतिमा',
'InstallConfigValues'			=> 'विन्यासाची मूल्ये जोडत आहे',
'ConfigValues'					=> 'विन्यासाची मूल्ये',
'ErrorInsertPage'				=> '%1 पृष्ठ टाकताना त्रुटी आली',
'ErrorInsertPagePermission'		=> '%1 पृष्ठासाठी परवानग्या ठेवताना त्रुटी आली',
'ErrorInsertDefaultMenuItem'	=> '%1 पृष्ठ डीफॉल्ट मेनू नोंद म्हणून ठेवताना त्रुटी आली',
'ErrorPageAlreadyExists'		=> '%1 पृष्ठ आधीपासून अस्तित्वात आहे',
'ErrorAlterTable'				=> '%1 टेबल बदलताना त्रुटी आली',
'ErrorInsertRecord'				=> '%1 टेबलमध्ये नोंद टाकताना त्रुटी आली',
'ErrorRenameTable'				=> '%1 टेबलचे नाव बदलताना त्रुटी आली',
'ErrorUpdatingTable'			=> '%1 टेबल अद्ययावत करताना त्रुटी आली',
'CreatingTable'					=> '%1 टेबल तयार करत आहे',
'CreatingIndex'					=> '%1 इंडेक्स तयार करत आहे',
'CreatingTrigger'				=> '%1 ट्रिगर तयार करत आहे',
'ErrorAlreadyExists'			=> '%1 आधीपासून अस्तित्वात आहे',
'ErrorCreatingTable'			=> '%1 टेबल तयार करताना त्रुटी आली, ती आधीपासून अस्तित्वात आहे का?',
'ErrorCreatingIndex'			=> '%1 इंडेक्स तयार करताना त्रुटी आली, तो आधीपासून अस्तित्वात आहे का?',
'ErrorCreatingTrigger'			=> '%1 ट्रिगर तयार करताना त्रुटी आली, तो आधीपासून अस्तित्वात आहे का?',
'DeletingTables'				=> 'टेबल्स हटवत आहे',
'DeletingTablesEnd'				=> 'टेबल्स हटवणे पूर्ण झाले',
'ErrorDeletingTable'			=> '%1 टेबल हटवताना त्रुटी आली. बहुधा कारण म्हणजे टेबल अस्तित्वात नाही, अशा वेळी तुम्ही हा इशारा दुर्लक्ष करू शकता.',
'DeletingTable'					=> '%1 टेबल हटवत आहे',
'NextStep'						=> 'पुढील पायरीत इन्स्टॉलर अद्ययावत केलेली विन्यास फाइल, %1 लिहिण्याचा प्रयत्न करेल.  कृपया वेब सर्व्हरला या फाइलवर लिहिण्याची परवानगी आहे याची खात्री करा, अन्यथा तुम्हाला ती स्वतः संपादित करावी लागेल.  सविस्तर माहितीसाठी पुन्हा  <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> पहा.',

/*
   Write Config Page
*/
'write-config'					=> 'विन्यास फाइल लिहा',
'FinalStep'						=> 'अंतिम पायरी',
'Writing'						=> 'विन्यास फाइल लिहत आहे',
'RemovingWritePrivilege'		=> 'लिहिण्याची परवानगी काढत आहे',
'InstallationComplete'			=> 'संस्थापन पूर्ण झाले',
'ThatsAll'						=> 'सर्व झाले! आता तुम्ही <a href="%1">तुमची WackoWiki साइट पाहू शकता</a>.',
'SecurityConsiderations'		=> 'सुरक्षेचे विचार',
'SecurityRisk'					=> 'फाइल लिहिल्यानंतर आता %1 ला लिहिण्याची परवानगी काढण्याची शिफारस केली जाते. फाइल लिहिण्यायोग्य राहिल्यास तो सुरक्षेसाठी जोखीम असू शकतो!<br>म्हणजे %2',
'RemoveSetupDirectory'			=> 'संस्थापन प्रक्रिया पूर्ण झाल्यानंतर आता %1 डिरेक्टरी हटवायली हवी.',
'ErrorGivePrivileges'			=> 'विन्यास फाइल %1 लिहिता आली नाही. तुम्हाला तुमच्या वेब सर्व्हरला तुमच्या WackoWiki डिरेक्टरीला किंवा %1<br>%2 नावाच्या रिकाम्या फाइलला तात्पुरती लिहिण्याची परवानगी द्यावी लागेल.<br><br> नंतर लिहिण्याची परवानगी पुन्हा काढण्यास विसरू नका, म्हणजे, <br>%3.<br><br>',
'ErrorPrivilegesInstall'		=> 'काहीही कारणाने तुम्ही हे करू शकत नसाल, तर खालील मजकूर नवीन फाइलमध्ये कॉपी करा आणि ती WackoWiki डिरेक्टरीमध्ये %1 म्हणून जतन/अपलोड करा. असे केल्यानंतर तुमची WackoWiki साइट काम करू लागेल. तसे नाही झाल्यास कृपया <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> भेट द्या.',
'ErrorPrivilegesUpgrade'		=> 'असे केल्यानंतर तुमची WackoWiki साइट काम करू लागेल. तसे नाही झाल्यास कृपया <a href="https://wackowiki.org/doc/Doc/English/Upgrade" target="_blank">WackoWiki:Doc/English/Upgrade</a> भेट द्या.',
'WrittenAt'						=> 'लिहिले ',
'DontChange'					=> 'wacko_version हाताने बदलू नका!',
'ConfigDescription'				=> 'सविस्तर वर्णन: https://wackowiki.org/doc/Doc/English/Configuration',
'TryAgain'						=> 'पुन्हा प्रयत्न करा',

];
