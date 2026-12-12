<?php
$lang = [

/*
   Language Settings
*/
'LangISO'		=> 'az',
'LangLocale'	=> 'az_AZ',
'LangName'		=> 'Azərbaycanca',
'LangDir'		=> 'ltr',

/*
   Config Defaults

   localized page tags (no spaces)
*/
'ConfigDefaults'	=> [
	'category_page'		=> 'Kateqoriya',
	'groups_page'		=> 'Qruplar',
	'users_page'		=> 'İstifadəçilər',
	'tools_page'		=> 'Alətlər',

	'search_page'		=> 'Axtarış',
	'login_page'		=> 'Giriş',
	'account_page'		=> 'Hesab',
	'registration_page'	=> 'Qeydiyyat',
	'password_page'		=> 'Parol',

	'whatsnew_page'		=> 'Yeniliklər',
	'changes_page'		=> 'SonDəyişikliklər',
	'comments_page'		=> 'SonŞərhlər',
	'index_page'		=> 'Səhifəİndeksi',

	'random_page'		=> 'TəsadüfiSəhifə',
	#'help_page'			=> 'Help',
	#'terms_page'		=> 'Terms',
	#'privacy_page'		=> 'Privacy',
],

/*
   Generic Page Text
*/
'TitleInstallation'				=> 'WackoWiki Quraşdırması',
'TitleUpdate'					=> 'WackoWiki Yeniləməsi',
'Continue'						=> 'Davam et',
'Back'							=> 'Geri',
'Recommended'					=> 'tövsiyə olunur',
'InvalidAction'					=> 'Yanlış əməliyyat',

/*
   Locking Check
 */
'LockAuthorization'				=> 'İcazə',
'LockAuthorizationInfo'			=> 'Zəhməti olmasa %1 faylında saxladığınız parolu daxil edin.',
'LockPassword'					=> 'Parol:',
'LockLogin'						=> 'Giriş',
'LockPasswordInvalid'			=> 'Yanlış parol.',
'LockedTryLater'				=> 'Bu sayt hazırda yenilənir. Bir az sonra yenidən cəhd edin.',
'EmptyAuthFile'					=> '%1 faylı tapılmadı və ya boşdur. Faylı yaradın və ona parol təyin edin.',


/*
   Language Selection Page
*/
'lang'							=> 'Dil konfiqurasiyası',
'PleaseUpgradeToR6'				=> 'Siz WackoWiki-nin köhnə versiyasını (%1) işlədirsiniz. Bu versiyaya keçmək üçün əvvəlcə quraşdırmanızı %2 versiyasına yeniləməlisiniz.',
'UpgradeFromWacko'				=> 'WackoWiki-yə xoş gəlmisiniz! Quraşdırmanızı WackoWiki %1 versiyasından %2 versiyasına yeniləyirsiniz. Növbəti səhifələr yeniləmə prosesində sizə kömək edəcək.',
'FreshInstall'					=> 'WackoWiki-yə xoş gəlmisiniz! WackoWiki %1 quraşdırmasına başlayırsınız. Növbəti səhifələr quraşdırma prosesində sizə kömək edəcək.',
'PleaseBackup'					=> 'Yeniləmə prosesinə başlamazdan əvvəl məlumat bazanızı, konfiqurasiya faylını və lokal dəyişikliklər tətbiq edilmiş bütün faylları <strong>ehtiyat nüsxələyin</strong>. Bu, sizi böyük problemlərdən qurtara bilər.',
'LangDesc'						=> 'Quraşdırma prosesi üçün dil seçin. Bu dil həm də WackoWiki quraşdırmanızın susmaz dili kimi istifadə olunacaq.',

/*
   System Requirements Page
*/
'version-check'					=> 'Sistem tələbləri',
'PhpVersion'					=> 'PHP versiyası',
'PhpDetected'					=> 'Aşkarlanan PHP',
'ModRewrite'					=> 'Apache Rewrite genişlənməsi (isteğe bağlı)',
'ModRewriteInstalled'			=> 'Rewrite genişlənməsi (mod_rewrite) quraşdırılıb?',
'Database'						=> 'Məlumat bazası',
'PhpExtensions'					=> 'PHP genişlənmələri',
'Permissions'					=> 'İcazələr',
'ReadyToInstall'				=> 'Quraşdırmağa hazırsınız?',
'Requirements'					=> 'Serveriniz aşağıdakı tələbləri qarşılamalıdır.',
'OK'							=> 'Tamam',
'Problem'						=> 'Nasazlıq',
'Example'						=> 'Nümunə',
'NotePhpExtensions'				=> '',
'ErrorPhpExtensions'			=> 'PHP quraşdırmanızda WackoWiki tərəfindən tələb olunan göstərilən PHP genişlənmələri çatışmır.',
'PcreWithoutUtf8'				=> 'PCRE UTF-8 dəstəyi ilə kompilyasiya edilməyib.',
'NotePermissions'				=> 'Bu quraşdırıcı konfiqurasiya məlumatlarını WackoWiki qovluğunuzdakı %1 faylına yazmağa çalışacaq. Bunun işləməsi üçün veb serverin həmin fayla yazma icazəsinin olduğundan əmin olun. Əgər bunu edə bilməsəniz, faylı əl ilə redaktə etməli olacaqsınız (quraşdırıcı sizə necə edəcəyini göstərəcək).<br><br>Ətraflı məlumat üçün baxın: <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>.',
'ErrorPermissions'				=> 'Görünür, quraşdırıcı WackoWiki-nin düzgün işləməsi üçün lazım olan fayl icazələrini avtomatik təyin edə bilmir. Quraşdırma prosesinin sonunda sizə serverinizdə lazım olan fayl icazələrini əl ilə təyin etmək təklif olunacaq.',
'ErrorMinPhpVersion'			=> 'PHP versiyası %1-dən böyük olmalıdır. Serverinizdə daha köhnə versiya işləyir. WackoWiki-nin düzgün işləməsi üçün daha yeni PHP versiyasına keçməlisiniz.',
'Ready'							=> 'Təbrik edirik, görünür serveriniz WackoWiki-ni işlətməyə qadirdir. Növbəti səhifələr sizi konfiqurasiya prosesindən keçirəcək.',

/*
   Site Config Page
*/
'config-site'					=> 'Sayt konfiqurasiyası',
'SiteName'						=> 'Wiki adı',
'SiteNameDesc'					=> 'Wiki saytınızın adını daxil edin.',
'SiteNameDefault'				=> 'MənimWikiSaytım',
'HomePage'						=> 'Ana səhifə',
'HomePageDesc'					=> 'Ana səhifənizə vermək istədiyiniz adı daxil edin. Bu, saytınıza gələn ziyarətçilərin gördüyü susmaz səhifə olmalıdır və <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="Yardıma bax" target="_blank">WikiName</a> formatında olmalıdır.',
'HomePageDefault'				=> 'AnaSəhifə',
'MultiLang'						=> 'Çoxdilli rejim',
'MultiLangDesc'					=> 'Çoxdilli rejim tək quraşdırma daxilində fərqli dil tənzimləri olan səhifələrə malik olmağınıza imkan verir. Bu rejim aktiv olanda quraşdırıcı paylanmada mövcud olan bütün dillər üçün ilkin menyu elementləri yaradır.',
'AllowedLang'					=> 'İcazə verilən dillər',
'AllowedLangDesc'				=> 'Yalnız istifadə etmək istədiyiniz dilləri seçmək tövsiyə olunur, əks halda bütün dillər seçilir.',
'AclMode'						=> 'Susmaz ACL tənzimləri',
'AclModeDesc'					=> '',
'PublicWiki'					=> 'Açıq viki (hər kəs üçün oxuma, qeydiyyatdan keçmiş istifadəçilər üçün yazma və şərh)',
'PrivateWiki'					=> 'Şəxsi viki (yalnız qeydiyyatdan keçmiş istifadəçilər üçün oxuma, yazma və şərh)',
'Admin'							=> 'Admin adı',
'AdminDesc'						=> 'Admin istifadəçi adını daxil edin. Bu, <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="Yardıma bax" target="_blank">WikiName</a> formatında olmalıdır (məsələn <code>WikiAdmin</code>).',
'NameAlphanumOnly'				=> 'İstifadəçi adı %1 ilə %2 simvol arasında olmalı və yalnız hərf və rəqəmlərdən ibarət olmalıdır. Böyük hərflər qəbul edilir.',
'NameCamelCaseOnly'				=> 'İstifadəçi adı %1 ilə %2 simvol arasında olmalı və WikiName formatında yazılmalıdır.',
'Password'						=> 'Admin parolu',
'PasswordDesc'					=> 'Admin üçün ən azı %1 simvol uzunluğunda parol seçin.',
'PasswordConfirm'				=> 'Parolu təkrar edin:',
'Mail'							=> 'Admin e-poçt ünvanı',
'MailDesc'						=> 'Adminin e-poçt ünvanını daxil edin.',
'Base'							=> 'Baza URL',
'BaseDesc'						=> 'WackoWiki saytınızın baza URL-i. Səhifə adları ona əlavə olunur, ona görə mod_rewrite istifadə edirsinizsə ünvan sonu "/" ilə bitməlidir, yəni,',
'Rewrite'						=> 'Rewrite rejimi',
'RewriteDesc'					=> 'URL yönləndirməsi ilə WackoWiki istifadə edirsinizsə, Rewrite rejimi aktiv olmalıdır.',
'Enabled'						=> 'Aktiv:',
'ErrorAdminEmail'				=> 'Yanlış e-poçt ünvanı daxil etmisiniz!',
'ErrorAdminPasswordMismatch'	=> 'Parollar uyğun gəlmir!.',
'ErrorAdminPasswordShort'		=> 'Admin parolu çox qısadır! Minimum uzunluq %1 simvoldur.',
'ModRewriteStatusUnknown'		=> 'Quraşdırıcı mod_rewrite-in aktiv olduğunu yoxlaya bilmir. Bu, lakin onun söndürüldüyü demək deyil.',

/*
   Database Config Page
*/
'config-database'				=> 'Məlumat bazasının konfiqurasiyası',
'DbDriver'						=> 'Sürücü',
'DbDriverDesc'					=> 'İstifadə etmək istədiyiniz məlumat bazası sürücüsü.',
'DbSqlMode'						=> 'SQL rejimi',
'DbSqlModeDesc'					=> 'İstifadə etmək istədiyiniz SQL rejimi.',
'DbVendor'						=> 'Təchizatçı',
'DbVendorDesc'					=> 'İstifadə etdiyiniz məlumat bazasının təchizatçısı.',
'DbCharset'						=> 'Simvol dəsti',
'DbCharsetDesc'					=> 'İstifadə etmək istədiyiniz məlumat bazasının simvol dəsti.',
'DbEngine'						=> 'Mühərrik',
'DbEngineDesc'					=> 'İstifadə etmək istədiyiniz məlumat bazasının mühərriki.',
'DbHost'						=> 'Server',
'DbHostDesc'					=> 'Məlumat bazası serverinin işlədiyi server, adətən <code>127.0.0.1</code> və ya <code>localhost</code> (yəni WackoWiki saytınızın yerləşdiyi eyni maşın).',
'DbPort'						=> 'Port (isteğe bağlı)',
'DbPortDesc'					=> 'Məlumat bazası serverinə çıxış üçün istifadə olunan port nömrəsi. Susmaz port nömrəsindən istifadə etmək üçün boş buraxın.',
'DbName'						=> 'Məlumat bazasının adı',
'DbNameDesc'					=> 'WackoWiki-nin istifadə etməli olduğu məlumat bazası. Davam etməzdən əvvəl bu baza mövcud olmalıdır!',
'DbNameSqliteDesc'				=> 'SQLite-in WackoWiki üçün istifadə etməli olduğu məlumat qovluğu və fayl adı.',
'DbNameSqliteHelp'				=> 'SQLite bütün məlumatları tək faylda saxlayır.<br><br>Quraşdırma zamanı verdiyiniz qovluq veb server tərəfindən yazıla bilməlidir.<br><br>O veb vasitəsilə <strong>əlçatan</strong> olmamalıdır.<br><br>Quraşdırıcı onunla birlikdə <code>.htaccess</code> faylı yazacaq, lakin bu uğursuz olarsa, kimsə sizin xam məlumat bazanıza giriş əldə edə bilər.<br>Bu, xam istifadəçi məlumatlarını (e-poçt ünvanları, heşlənmiş parollar) və wiki-dəki mühafizə olunan səhifələri və digər məhdud məlumatları əhatə edir.<br><br>Məlumat bazasını bütövlükdə başqa yerdə, məsələn <code>/var/lib/wackowiki/yourwiki</code> qovluğunda saxlamaq düşünün.',
'DbUser'						=> 'İstifadəçi adı',
'DbUserDesc'					=> 'Məlumat bazasına qoşulmaq üçün istifadə olunan istifadəçinin adı.',
'DbPassword'					=> 'Parol',
'DbPasswordDesc'				=> 'Məlumat bazasına qoşulmaq üçün istifadə olunan istifadəçinin parolu.',
'Prefix'						=> 'Cədvəl prefiksi',
'PrefixDesc'					=> 'WackoWiki tərəfindən istifadə olunan bütün cədvəllərin prefiksi. Bu, eyni məlumat bazasını fərqli cədvəl prefikslərini təyin etməklə (məsələn wacko_) bir neçə WackoWiki quraşdırmasını işlətməyə imkan verir.',
'ErrorNoDbDriverDetected'		=> 'Heç bir məlumat bazası sürücüsü aşkarlanmadı, php.ini faylınızda mysqli və ya pdo_mysql genişlənməsindən birini aktivləşdirin.',
'ErrorNoDbDriverSelected'		=> 'Heç bir məlumat bazası sürücüsü seçilməyib, zəhmət olmasa siyahıdan birini seçin.',
'DeleteTables'					=> 'Mövcud cədvəllər silinsin?',
'DeleteTablesDesc'				=> 'DİQQƏT! Bu seçimlə davam etsəniz, mövcud bütün wiki məlumatları məlumat bazanızdan silinəcək. Bunu geri qaytarmaq mümkün deyil və məlumatı ehtiyat nüsxədən əl ilə bərpa etməli olacaqsınız.',
'ConfirmTableDeletion'			=> 'Bütün mövcud wiki cədvəllərini silmək istədiyinizdə əminsiniz?',

/*
   Database Installation Page
*/
'install-database'				=> 'Məlumat bazasının quraşdırılması',
'TestingConfiguration'			=> 'Konfiqurasiya sınanılır',
'TestConnectionString'			=> 'Məlumat bazası qoşulma parametrləri sınanılır',
'TestDatabaseExists'			=> 'Göstərdiyiniz məlumat bazasının mövcud olub-olmadığı yoxlanılır',
'TestDatabaseVersion'			=> 'Məlumat bazasının minimum versiya tələbləri yoxlanılır',
'SqliteFileExtensionError'		=> 'Zəhmət olmasa aşağıdakı fayl uzantılarından birini istifadə edin: db, sdb, sqlite.',
'SqliteParentUnwritableGroup'	=> 'Məlumat qovluğu <code>%1</code> yaradıla bilmir, çünki ana qovluq <code>%2</code> veb server tərəfindən yazıla bilmir.<br><br>Quraşdırıcı veb serverin hansı istifadəçi kimi işlədiyini müəyyən etdi.<br>Davam etmək üçün <code>%3</code> qovluğunu ona yazıla bilən edin.<br>Unix/Linux sistemində belə edin:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
'SqliteParentUnwritableNogroup'	=> 'Məlumat qovluğu <code>%1</code> yaradıla bilmir, çünki ana qovluq <code>%2</code> veb server tərəfindən yazıla bilmir.<br><br>Quraşdırıcı veb serverin hansı istifadəçi kimi işlədiyini müəyyən edə bilmədi.<br>Davam etmək üçün <code>%3</code> qovluğunu ona (və başqalarına da) ümumən yazıla bilən edin.<br>Unix/Linux sistemində belə edin:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
'SqliteMkdirError'				=> 'Məlumat qovluğu <code>%1</code> yaradılarkən xəta.<br>Yeri yoxlayın və yenidən cəhd edin.',
'SqliteDirUnwritable'			=> '<code>%1</code> qovluğuna yazmaq mümkün deyil.<br>İcazələrini dəyişin ki, veb server ona yaza bilsin, və yenidən cəhd edin.',
'SqliteReadonly'				=> '<code>%1</code> faylı yazıla bilmir.',
'SqliteCantCreateDb'			=> 'Məlumat bazası faylı <code>%1</code> yaradıla bilmədi.',
'InstallTables'					=> 'Cədvəllər quraşdırılır',
'InstallAborted'				=> 'Gözlənilməz xəta səbəbindən quraşdırma dayandırıldı.',
'ErrorLogoFile'					=> 'Loqo faylı %1 oxunmadı. Faylın mövcud olduğunu və veb server tərəfindən oxuna biləndiyini yoxlayın. Məlumat bazasının quraşdırılması şəkil ölçüləri olmadan davam edəcək.',
'ErrorDbConnection'				=> 'Göstərdiyiniz məlumat bazası qoşulma parametrlərində problem var, geri qayıdıb onların düzgün olduğunu yoxlayın.',
'ErrorDatabaseVersion'			=> 'Məlumat bazasının versiyası %1-dir, lakin ən azı %2 tələb olunur.',
'To'							=> 'dək',
'AlterTable'					=> '%1 cədvəli dəyişdirilir',
'InsertRecord'					=> '%1 cədvəlinə yazı əlavə olunur',
'RenameTable'					=> '%1 cədvəli yenidən adlandırılır',
'UpdateTable'					=> '%1 cədvəli yenilənir',
'InstallDefaultData'			=> 'Susmaz məlumatlar əlavə olunur',
'InstallPagesBegin'				=> 'Susmaz səhifələr əlavə olunur',
'InstallPagesEnd'				=> 'Susmaz səhifələrin əlavəsi tamamlandı',
'InstallSystemAccount'			=> '<code>System</code> istifadəçisi əlavə olunur',
'InstallDeletedAccount'			=> '<code>Deleted</code> istifadəçisi əlavə olunur',
'InstallAdmin'					=> 'Admin istifadəçisi əlavə olunur',
'InstallAdminSetting'			=> 'Admin istifadəçisinin seçimləri əlavə olunur',
'InstallAdminGroup'				=> 'Adminlər qrupu əlavə olunur',
'InstallAdminGroupMember'		=> 'Adminlər qrupunun üzvü əlavə olunur',
'InstallEverybodyGroup'			=> 'Hər kəs qrupu əlavə olunur',
'InstallModeratorGroup'			=> 'Moderatorlar qrupu əlavə olunur',
'InstallReviewerGroup'			=> 'Rəyçilər qrupu əlavə olunur',
'InstallLogoImage'				=> 'Loqo şəkli əlavə olunur',
'LogoImage'						=> 'Loqo şəkli',
'InstallConfigValues'			=> 'Konfiqurasiya dəyərləri əlavə olunur',
'ConfigValues'					=> 'Konfiqurasiya dəyərləri',
'ErrorInsertPage'				=> '%1 səhifəsi əlavə olunarkən xəta',
'ErrorInsertPagePermission'		=> '%1 səhifəsinə icazə təyin olunarkən xəta',
'ErrorInsertDefaultMenuItem'	=> '%1 səhifəsi susmaz menyu elementi kimi təyin olunarkən xəta',
'ErrorPageAlreadyExists'		=> '%1 səhifəsi artıq mövcuddur',
'ErrorAlterTable'				=> '%1 cədvəli dəyişdirilərkən xəta',
'ErrorInsertRecord'				=> '%1 cədvəlinə yazı əlavə olunarkən xəta',
'ErrorRenameTable'				=> '%1 cədvəli yenidən adlandırılarkən xəta',
'ErrorUpdatingTable'			=> '%1 cədvəli yenilənirken xəta',
'CreatingTable'					=> '%1 cədvəli yaradılır',
'CreatingIndex'					=> '%1 indeksi yaradılır',
'CreatingTrigger'				=> '%1 triggeri yaradılır',
'ErrorAlreadyExists'			=> '%1 artıq mövcuddur',
'ErrorCreatingTable'			=> '%1 cədvəli yaradılarkən xəta, o artıq mövcuddur?',
'ErrorCreatingIndex'			=> '%1 indeksi yaradılarkən xəta, o artıq mövcuddur?',
'ErrorCreatingTrigger'			=> '%1 triggeri yaradılarkən xəta, o artıq mövcuddur?',
'DeletingTables'				=> 'Cədvəllər silinir',
'DeletingTablesEnd'				=> 'Cədvəllərin silinməsi tamamlandı',
'ErrorDeletingTable'			=> '%1 cədvəli silinərkən xəta. Ən çox ehtimal olunan səbəb cədvəlin mövcud olmamasıdır, bu halda bu xəbərdarlığı nəzərə almay bilərsiniz.',
'DeletingTable'					=> '%1 cədvəli silinir',
'NextStep'						=> 'Növbəti addımda quraşdırıcı yenilənmiş konfiqurasiya faylını, %1, yazmağa çalışacaq. Zəhmət olmasa veb serverin fayla yazma icazəsinin olduğundan əmin olun, əks halda faylı əl ilə redaktə etməli olacaqsınız. Bir daha, ətraflı məlumat üçün baxın: <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>.',

/*
   Write Config Page
*/
'write-config'					=> 'Konfiqurasiya faylının yazılması',
'FinalStep'						=> 'Son addım',
'Writing'						=> 'Konfiqurasiya faylı yazılır',
'RemovingWritePrivilege'		=> 'Yazma icazəsi silinir',
'InstallationComplete'			=> 'Quraşdırma tamamlandı',
'ThatsAll'						=> 'Bu qədər! İndi <a href="%1">WackoWiki saytınızı görməyə</a> başlaya bilərsiniz.',
'SecurityConsiderations'		=> 'Təhlükəsizlik nəzərləri',
'SecurityRisk'					=> 'Yazıldıqdan sonra %1 faylına yazma icazəsini silməyiniz tövsiyə olunur. Faylın yazıla bilən qalması təhlükəsizlik riski yarada bilər!<br>yəni %2',
'RemoveSetupDirectory'			=> 'Quraşdırma prosesi tamamlandığı üçün indi %1 qovluğunu silməlisiniz.',
'ErrorGivePrivileges'			=> 'Konfiqurasiya faylı %1 yazıla bilmədi. Veb serverinizə ya WackoWiki qovluğunuzda, ya da %1 adlı boş fayla müvəqqəti yazma icazəsi verməlisiniz<br>%2.<br><br> Sonra yenə yazma icazəsini silməyi unutmayın, yəni, <br>%3.<br><br>',
'ErrorPrivilegesInstall'		=> 'Əgər hər hansı səbəbdən bunu edə bilməsəniz, aşağıdakı mətni yeni fayla köçürüb WackoWiki qovluğuna %1 adı ilə saxlamalı/yükləməlisiniz. Bunu etdikdən sonra WackoWiki saytınız işləməlidir. Əgər işləmirsə, zəhmət olmasa baxın: <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>',
'ErrorPrivilegesUpgrade'		=> 'Bunu etdikdən sonra WackoWiki saytınız işləməlidir. Əgər işləmirsə, zəhmət olmasa baxın: <a href="https://wackowiki.org/doc/Doc/English/Upgrade" target="_blank">WackoWiki:Doc/English/Upgrade</a>',
'WrittenAt'						=> 'yazıldı: ',
'DontChange'					=> 'wacko_version dəyərini əl ilə dəyişməyin!',
'ConfigDescription'				=> 'ətraflı təsvir: https://wackowiki.org/doc/Doc/English/Configuration',
'TryAgain'						=> 'Yenidən cəhd et',

];
