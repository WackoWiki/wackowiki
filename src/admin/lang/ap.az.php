<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$ap_translation = [

	'CategoryArray'		=> [
		'basics'		=> 'Bazis funksiyalar',
		'preferences'	=> 'Ayarlar',
		'content'		=> 'Məzmun',
		'users'			=> 'İstifadəçilər',
		'maintenance'	=> 'Təmir',
		'messages'		=> 'Mesajlar',
		'extension'		=> 'Genişlənmə',
		'database'		=> 'Məlumat bazası',
	],

	// Admin panel
	'AdminPanel'				=> 'İnzibati İdarəetmə Lövhəsi',
	'RecoveryMode'				=> 'Bərpa rejimi',
	'Authorization'				=> 'İcazə',
	'AuthorizationTip'			=> 'Zəhmət olmasa inzibati parolu daxil edin (brauzerinizdə kukilərə icazə verildiyindən əmin olun).',
	'NoRecoveryPassword'		=> 'İnzibati parol təyin edilməyib!',
	'NoRecoveryPasswordTip'		=> 'Qeyd: İnzibati parolun olmaması təhlükəsizlik üçün təhlükədir! Parolun heşini konfiqurasiya faylına yazın və proqramı yenidən işə salın.',

	'ApDevNologinBlocked'		=> 'Giriş bloklandı: admin.php faylında AP_DEV_NOLOGIN aktivdir, lakin sorğu localhost (127.0.0.1, ::1 və ya localhost) ünvanından gəlməyib. Bu yalnız inkişaf üçün olan bayraqdır və istehsal mühitində söndürülməlidir. Girişi bərpa etmək üçün admin.php faylında <code>AP_DEV_NOLOGIN = 0</code> təyin edin.',
	'ApDevNologinBlockedLog'	=> '!!! TƏHLÜKƏSİZLİK: %1 aktivdir, lakin admin.php localhost olmayan ünvandan (%2) əlçatan oldu. İnzibati panelyə giriş bloklandı.',

	'ErrorLoadingModule'		=> 'İnzibati modulun yüklənməsi xətası %1: mövcud deyil.',

	'ApHomePage'				=> 'Ana səhifə',
	'ApHomePageTip'				=> 'Ana səhifəni açın, sistem idarəetməsindən çıxmış olmazsınız',
	'ApLogOut'					=> 'Çıxış',
	'ApLogOutTip'				=> 'Sistem idarəetməsindən çıxın',

	'TimeLeft'					=> 'Qalan vaxt:  %1 dəqiqə',
	'TimeLeftInfinity'			=> 'Qalan vaxt:  %1 (inkişaf rejimi)',
	'ApVersion'					=> 'versiya',

	'SiteOpen'					=> 'Aç',
	'SiteOpened'				=> 'sayt açıldı',
	'SiteOpenedTip'				=> 'Sayt açıqdır',
	'SiteClose'					=> 'Bağla',
	'SiteClosed'				=> 'sayt bağlandı',
	'SiteClosedTip'				=> 'Sayt bağlıdır',

	'System'					=> 'Sistem',

	// Generic
	'Cancel'					=> 'Ləğv et',
	'Add'						=> 'Əlavə et',
	'Edit'						=> 'Redaktə et',
	'Remove'					=> 'Qaldır',
	'Enabled'					=> 'Aktiv',
	'Disabled'					=> 'Passiv',
	'None'						=> 'yoxdur',
	'Mandatory'					=> 'Məcburi',
	'Admin'						=> 'Administrator',
	'Min'						=> 'Ən kiçik',
	'Max'						=> 'Ən böyük',

	'MiscellaneousSection'		=> 'Müxtəlif',
	'MainSection'				=> 'Ümumi seçimlər',

	'DirNotWritable'			=> '%1 qovluğu yazıla bilmir.',
	'FileNotWritable'			=> '%1 faylı yazıla bilmir.',

	/**
	 * AP MENU
	 *
	 *	'module_name'		=> [
	 *		'name'		=> 'Module name',
	 *		'title'		=> 'Module title',
	 *	],
	 */

	// Config Basic module
	'config_basic'		=> [
		'name'		=> 'Bazis',
		'title'		=> 'Bazis ayarları',
	],

	// Config Appearance module
	'config_appearance'		=> [
		'name'		=> 'Görünüş',
		'title'		=> 'Görünüş ayarları',
	],

	// Config Email module
	'config_email'		=> [
		'name'		=> 'E-poçt',
		'title'		=> 'E-poçt ayarları',
	],

	// Config Syndication module
	'config_syndication'		=> [
		'name'		=> 'Sindikasiya',
		'title'		=> 'Sindikasiya ayarları',
	],

	// Config Filter module
	'config_filter'		=> [
		'name'		=> 'Filtr',
		'title'		=> 'Filtr ayarları',
	],

	// Config Formatter module
	'config_formatter'		=> [
		'name'		=> 'Formatlayıcı',
		'title'		=> 'Formatlama seçimləri',
	],

	// Config Notifications module
	'config_notifications'		=> [
		'name'		=> 'Bildirişlər',
		'title'		=> 'Bildirişlərin ayarları',
	],

	// Config Pages module
	'config_pages'		=> [
		'name'		=> 'Səhifələr',
		'title'		=> 'Səhifələr və sayt parametrləri',
	],

	// Config Permissions module
	'config_permissions'		=> [
		'name'		=> 'İcazələr',
		'title'		=> 'İcazələrin ayarları',
	],

	// Config Security module
	'config_security'		=> [
		'name'		=> 'Təhlükəsizlik',
		'title'		=> 'Təhlükəsizlik alt sistemlərinin ayarları',
	],

	// Config System module
	'config_system'		=> [
		'name'		=> 'Sistem',
		'title'		=> 'Sistem seçimləri',
	],

	// Config Upload module
	'config_upload'		=> [
		'name'		=> 'Yükləmə',
		'title'		=> 'Qoşmaların ayarları',
	],

	// Deleted module
	'content_deleted'		=> [
		'name'		=> 'Silinmiş',
		'title'		=> 'Yeni silinmiş məzmun',
	],

	// Menu module
	'content_menu'		=> [
		'name'		=> 'Menyu',
		'title'		=> 'Susmaz menyu elementlərini əlavə edin, redaktə edin və ya qaldırın',
	],

	// DB Backup module
	'db_backup'		=> [
		'name'		=> 'Ehtiyat nüsxə',
		'title'		=> 'Məlumatın ehtiyat nüsxəsinin çıxarılması',
	],

	// DB Repair module
	'db_repair'		=> [
		'name'		=> 'Təmir',
		'title'		=> 'Məlumat bazasının təmiri və optimallaşdırılması',
	],

	// DB Restore module
	'db_restore'		=> [
		'name'		=> 'Bərpa',
		'title'		=> 'Ehtiyat nüsxə məlumatının bərpası',
	],

	// Dashboard module
	'main'		=> [
		'name'		=> 'Əsas menyu',
		'title'		=> 'WackoWiki İnzibati İdarəetməsi',
	],

	// Inconsistencies module
	'maint_inconsistencies'		=> [
		'name'		=> 'Ziddiyyətlər',
		'title'		=> 'Məlumat ziddiyyətlərinin düzəldilməsi',
	],

	// Data Synchronization module
	'maint_resync'		=> [
		'name'		=> 'Məlumat sinxronizasiyası',
		'title'		=> 'Məlumatın sinxronizasiyası',
	],

	// Mass email module
	'massemail'		=> [
		'name'		=> 'Kütləvi e-poçt',
		'title'		=> 'Kütləvi e-poçt',
	],

	// System message module
	'messages'		=> [
		'name'		=> 'Sistem mesajı',
		'title'		=> 'Sistem mesajları',
	],

	// System Info module
	'system_info'		=> [
		'name'		=> 'Sistem məlumatı',
		'title'		=> 'Sistem məlumatı',
	],

	// System log module
	'system_log'		=> [
		'name'		=> 'Sistem jurnalı',
		'title'		=> 'Sistem hadisələrinin jurnalı',
	],

	// Statistics module
	'system_statistics'		=> [
		'name'		=> 'Statistika',
		'title'		=> 'Statistikanı göstər',
	],

	// Bad Behaviour module
	'tool_badbehaviour'		=> [
		'name'		=> 'Pis Davranış',
		'title'		=> 'Pis Davranış',
	],

	// Registration Approval module
	'user_approve'		=> [
		'name'		=> 'Təsdiqlə',
		'title'		=> 'İstifadəçi qeydiyyatının təsdiqi',
	],

	// Groups module
	'user_groups'		=> [
		'name'		=> 'Qruplar',
		'title'		=> 'Qrupların idarə edilməsi',
	],

	// User module
	'user_users'		=> [
		'name'		=> 'İstifadəçilər',
		'title'		=> 'İstifadəçilərin idarə edilməsi',
	],

	// Main module
	'MainNote'					=> 'Qeyd: İnzibati təmir zamanı sayta girişin müvəqqəti bloklanması tövsiyə olunur.',

	'PurgeSessions'				=> 'Təmizlə',
	'PurgeSessionsTip'			=> 'Bütün sessiyaları təmizlə',
	'PurgeSessionsConfirm'		=> 'Bütün sessiyaları təmizləmək istədiyinizdə əminsiniz? Bu, bütün istifadəçiləri çıxaracaq.',
	'PurgeSessionsExplain'		=> 'Bütün sessiyaları təmizlə. Bu, auth_token cədvəlini boşaltmaqla bütün istifadəçiləri çıxaracaq.',
	'PurgeSessionsDone'			=> 'Sessiyalar uğurla təmizləndi.',

	// Basic settings
	'BasicSettingsInfo'			=> '',
	'BasicSettingsUpdated'		=> 'Bazis ayarları yeniləndi',
	'LogBasicSettingsUpdated'	=> 'Bazis ayarları yeniləndi',

	'SiteName'					=> 'Saytın adı:',
	'SiteNameInfo'				=> 'Bu saytın başlığı. Brauzerin başlıq çubuğunda, tema başlığında, e-poçt bildirişlərində və s. görünür.',
	'SiteDesc'					=> 'Saytın təsviri:',
	'SiteDescInfo'				=> 'Səhifələrin başlığında görünən sayt başlığına əlavə. Bir neçə kəzlə bu saytın nə haqqında olduğunu izah edir.',
	'AdminName'					=> 'Saytın administratoru:',
	'AdminNameInfo'				=> 'Saytın ümumi dəstəyinin məsuliyyətini daşıyan şəxsin istifadəçi adı. Bu ad giriş hüquqlarının müəyyən edilməsində istifadə olunmur, lakin saytın baş administratorunun adına uyğun olması arzu olunur.',

	'LanguageSection'			=> 'Dil',
	'DefaultLanguage'			=> 'Susmaz dil:',
	'DefaultLanguageInfo'		=> 'Qeydiyyatdan keçməmiş qonaqlara göstərilən mesajların dilini, həmçinin lokal tənzimlərini təyin edir.',
	'MultiLanguage'				=> 'Çoxdilli dəstək:',
	'MultiLanguageInfo'			=> 'Hər səhifə üzrində ayrıca dil seçmək imkanını aktivləşdirir.',
	'AllowedLanguages'			=> 'İcazə verilən dillər:',
	'AllowedLanguagesInfo'		=> 'Yalnız istifadə etmək istədiyiniz dilləri seçmək tövsiyə olunur, əks halda bütün dillər seçilir.',

	'CommentSection'			=> 'Şərhlər',
	'AllowComments'				=> 'Şərhlərə icazə ver:',
	'AllowCommentsInfo'			=> 'Şərhləri yalnız qonaqlar və ya qeydiyyatdan keçmiş istifadəçilər üçün aktivləşdirin, yaxud bütün saytda söndürün.',
	'SortingComments'			=> 'Şərhlərin sıralanması:',
	'SortingCommentsInfo'		=> 'Səhifə şərhlərinin təqdim edilməsi sırasını dəyişir — ən yeni və ya ən köhnə şərh yuxarıda olmaqla.',
	'CommentsOffset'			=> 'Şərh səhifəsi:',
	'CommentsOffsetInfo'		=> 'Susmaz olaraq göstəriləcək şərh səhifəsi',

	'ToolbarSection'			=> 'Alətlıq paneli',
	'CommentsPanel'				=> 'Şərhlər paneli:',
	'CommentsPanelInfo'			=> 'Şərhlərin səhifənin altında susmaz olaraq göstərilməsi.',
	'FilePanel'					=> 'Fayl paneli:',
	'FilePanelInfo'				=> 'Qoşmaların səhifənin altında susmaz olaraq göstərilməsi.',
	'TagsPanel'					=> 'Etiketlər paneli:',
	'TagsPanelInfo'				=> 'Etiketlər panelinin səhifənin altında susmaz olaraq göstərilməsi.',

	'NavigationSection'			=> 'Naviqasiya',
	'ShowPermalink'				=> 'Daimi linki göstər:',
	'ShowPermalinkInfo'			=> 'Səhifənin cari versiyasının daimi linkinin susmaz olaraq göstərilməsi.',
	'TocPanel'					=> 'Mündəricat paneli:',
	'TocPanelInfo'				=> 'Səhifənin mündəricat panelinin susmaz olaraq göstərilməsi (tema tərəfindən dəstəklənmək tələb oluna bilər).',
	'SectionsPanel'				=> 'Bölmələr paneli:',
	'SectionsPanelInfo'			=> 'Susmaz olaraq yanaşı səhifələrin panelinin göstərilməsi (tema tərəfindən dəstəklənmək tələb oluna bilər).',
	'DisplayingSections'		=> 'Bölmələrin göstərilməsi:',
	'DisplayingSectionsInfo'	=> 'Əvvəlki seçimlər təyin edildikdə yalnız alt səhifələrin (<em>aşağı</em>), yalnız qonşu səhifələrin (<em>yuxarı</em>), hər ikisinin, yaxud digərlərinin (<em>ağac</em>) göstəriləcəyini bildirir.',
	'MenuItems'					=> 'Menyu elementləri:',
	'MenuItemsInfo'				=> 'Göstərilən menyu elementlərinin susmaz sayı (tema tərəfindən dəstəklənmək tələb oluna bilər).',

	'HandlerSection'			=> 'Emalçılar',
	'HideRevisions'				=> 'Versiyaları gizlət:',
	'HideRevisionsInfo'			=> 'Səhifənin versiyalarının susmaz olaraq göstərilməsi.',
	'AttachmentHandler'			=> 'Qoşma emalçısını aktivləşdir:',
	'AttachmentHandlerInfo'		=> 'Qoşma emalçısının göstərilməsinə icazə verir.',
	'SourceHandler'				=> 'Mənbə emalçısını aktivləşdir:',
	'SourceHandlerInfo'			=> 'Mənbə emalçısının göstərilməsinə icazə verir.',
	'ExportHandler'				=> 'XML ixrac emalçısını aktivləşdir:',
	'ExportHandlerInfo'			=> 'XML ixrac emalçısının göstərilməsinə icazə verir.',

	'DiffModeSection'			=> 'Fərq rejimləri',
	'DefaultDiffModeSetting'	=> 'Susmaz fərq rejimi:',
	'DefaultDiffModeSettingInfo'=> 'Əvvəlcədən seçilmiş fərq rejimi.',
	'AllowedDiffMode'			=> 'İcazə verilən fərq rejimləri:',
	'AllowedDiffModeInfo'		=> 'Yalnız istifadə etmək istədiyiniz fərq rejimlərini seçmək tövsiyə olunur, əks halda bütün fərq rejimləri seçilir.',
	'NotifyDiffMode'			=> 'Bildiriş fərq rejimi:',
	'NotifyDiffModeInfo'		=> 'E-poçtun gövdəsindəki bildirişlərdə istifadə olunan fərq rejimi.',

	'EditingSection'			=> 'Redaktə etmə',
	'EditSummary'				=> 'Redaktə xülasəsi:',
	'EditSummaryInfo'			=> 'Redaktə rejimində dəyişiklik xülasəsini göstərir.',
	'MinorEdit'					=> 'Kiçik redaktə:',
	'MinorEditInfo'				=> 'Redaktə rejimində kiçik redaktə seçimini aktivləşdirir.',
	'SectionEdit'				=> 'Bölmə redaktəsi:',
	'SectionEditInfo'			=> 'Yalnız səhifənin bir bölməsinin redaktə edilməsini aktivləşdirir.',
	'ReviewSettings'			=> 'Rəy:',
	'ReviewSettingsInfo'		=> 'Redaktə rejimində rəy seçimini aktivləşdirir.',
	'PublishAnonymously'		=> 'Anonim nəşr etməyə icazə ver:',
	'PublishAnonymouslyInfo'	=> 'İstifadəçilərə adını gizlətmək üçün anonim nəşr etməyə icazə verir.',

	'DefaultRenameRedirect'		=> 'Yenidən adlandırılanda yönləndirmə yaradın:',
	'DefaultRenameRedirectInfo'	=> 'Susmaz olaraq yenidən adlandırılan səhifənin köhnə ünvanına yönləndirmə qoymağa təklif edir.',
	'StoreDeletedPages'			=> 'Silinmiş səhifələri saxla:',
	'StoreDeletedPagesInfo'		=> 'Səhifə, şərh və ya fayl sildiyinizdə onu xüsusi bölmədə saxlayın, burada o müəyyən müddət ərzində (aşağıda təsvir edildiyi kimi) nəzərdən keçirmək və bərpa etmək üçün əlçatan olacaq.',
	'KeepDeletedTime'			=> 'Silinmiş səhifələrin saxlanma müddəti:',
	'KeepDeletedTimeInfo'		=> 'Gün sayı. Bu yalnız əvvəlki seçimlə birlikdə mənalıdır. Heç bir obyektin heç vaxt silinməməsini təmin etmək üçün sıfır yazın (bu halda administrator "səbətə" əl ilə təmizləyə bilər).',
	'PagesPurgeTime'			=> 'Səhifə versiyalarının saxlanma müddəti:',
	'PagesPurgeTimeInfo'		=> 'Verilmiş gün sayından köhnə versiyaları avtomatik olaraq silir. Sıfır daxil edərsəniz, köhnə versiyalar silinməyəcək.',
	'EnableReferrers'			=> 'İstinadları aktivləşdir:',
	'EnableReferrersInfo'		=> 'Xarici istinadların yaradılmasına və göstərilməsinə icazə verir.',
	'ReferrersPurgeTime'		=> 'İstinadların saxlanma müddəti:',
	'ReferrersPurgeTimeInfo'	=> 'Xarici səhifələrə istinadların tarixçəsini verilmiş gün sayından artıq saxlamayın. İstinadların heç vaxt silinməməsini təmin etmək üçün sıfır yazın (amma fəal şəhifələr üçün bu, məlumat bazasının dolmasına gətirib çıxara bilər).',
	'EnableCounters'			=> 'Ziyərət sayğacları:',
	'EnableCountersInfo'		=> 'Hər səhifə üzrə ziyarət sayğacına və sadə statistikanın göstərilməsinə imkan verir. Səhifə sahibinin gördüyü ziyarətlər sayılmır.',

	// Syndication settings
	'SyndicationSettingsInfo'		=> 'Saytınız üçün susmaz veb syndication ayarlarını idarə edin.',
	'SyndicationSettingsUpdated'	=> 'Syndication ayarları yeniləndi.',

	'FeedsSection'				=> 'Axınlar',
	'EnableFeeds'				=> 'Axınları aktivləşdir:',
	'EnableFeedsInfo'			=> 'Bütün wiki üçün RSS axınlarını açır və ya bağlayır.',
	'XmlChangeLink'				=> 'Dəyişiklik axınının link rejimi:',
	'XmlChangeLinkInfo'			=> 'XML Dəyişiklik axınının elementlərinin haraya bağlandığını təyin edir.',
	'XmlChangeLinkMode'			=> [
		'1'		=> 'fərq görünüşü',
		'2'		=> 'düzəldilmiş səhifə',
		'3'		=> 'versiyaların siyahısı',
		'4'		=> 'cari səhifə',
	],

	'XmlSitemap'				=> 'XML sayt xəritəsi:',
	'XmlSitemapInfo'			=> 'xml qovluğunda %1 adlı XML faylı yaradır. Sayt xəritəsinin yolunu kök qovluğunuzdakı robots.txt faylına aşağıdakı kimi əlavə edə bilərsiniz:',
	'XmlSitemapGz'				=> 'XML sayt xəritəsinin sıxılması:',
	'XmlSitemapGzInfo'			=> 'İstəsəniz, sayt xəritəsinin mətn faylını gzip ilə sıxaraq kanal genişliyini azalda bilərsiniz.',
	'XmlSitemapTime'			=> 'XML sayt xəritəsinin yaradılma vaxtı:',
	'XmlSitemapTimeInfo'		=> 'Sayt xəritəsini verilmiş gün sayında yalnız bir dəfə yaradır. Hər səhifə dəyişəndə yaratmaq üçün sıfır təyin edin.',

	'SearchSection'				=> 'Axtarış',
	'OpenSearch'				=> 'OpenSearch:',
	'OpenSearchInfo'			=> 'XML qovluğunda OpenSearch təsvir faylı yaradır və HTML başlığında axtarış plugininin avtomatik aşkarlanmasını aktivləşdirir.',
	'SearchEngineVisibility'	=> 'Axtarış sistemlərini blokla (axtarış sistemi görünənliyi):',
	'SearchEngineVisibilityInfo'=> 'Axtarış sistemlərini bloklayır, lakin adi ziyarətçilərə icazə verir. Səhifə ayarlarını üstələyir. <br>Axtarış sistemlərini bu saytı indeksləməkdən çəkindirir. Bu sorğunu nəzərə alıb-almamaq axtarış sistemlərinin öhdəsindədir.',



	// Appearance settings
	'AppearanceSettingsInfo'	=> 'Saytınız üçün susmaz göstərmə ayarlarını idarə edin.',
	'AppearanceSettingsUpdated'	=> 'Görünüş ayarları yeniləndi.',

	'LogoOff'					=> 'Söndür',
	'LogoOnly'					=> 'logo',
	'LogoAndTitle'				=> 'loqo və başlıq',

	'LogoSection'				=> 'Logo',
	'SiteLogo'					=> 'Sayt loqosu:',
	'SiteLogoInfo'				=> 'Loqonuz adətən tətbiqin yuxarı sol küncündə görünür. Maksimum ölçü 2 MiB. Optimal ölçülər 255 piksel en və 55 piksel hündürlükdür.',
	'LogoDimensions'			=> 'Loqonun ölçüləri:',
	'LogoDimensionsInfo'		=> 'Göstərilən loqonun eni və hündürlüyü.',
	'LogoDisplayMode'			=> 'Loqonun göstərilmə rejimi:',
	'LogoDisplayModeInfo'		=> 'Loqonun görünüşünü təyin edir. Susmaz dəyər söndürülmüşdür.',

	'FaviconSection'			=> 'Favicon',
	'SiteFavicon'				=> 'Sayt favicon-u:',
	'SiteFaviconInfo'			=> 'Qısayol ikonunuz, yəni favicon, brauzerlərin ünvan çubuğunda, nişanlarında və əşarlarında göstərilir. Bu, temanızın favicon-unu əvəz edəcək.',
	'SiteFaviconTooBig'			=> 'Favicon 64 × 64 px-dən böyükdür.',
	'ThemeColor'				=> 'Ünvan çubuğu üçün tema rəngi:',
	'ThemeColorInfo'			=> 'Brauzer hər səhifənin ünvan çubuğunun rəngini verilmiş CSS rənginə uyğun təyin edəcək.',
	'ColorScheme'				=> 'Rəng sxemi:',
	'ColorSchemeInfo'			=> 'Wiki-nin rəng sxemi. Qonaqlar və yeni istifadəçilər bu sxemi görür; qeydiyyatdan keçmiş istifadəçilər onu öz ayarlarında dəyişə bilər.',
	'ColorSchemeAuto'			=> 'Avtomatik (sistem)',
	'ColorSchemeLight'			=> 'İşıqlı',
	'ColorSchemeDark'			=> 'Qaranlıq',

	'LayoutSection'				=> 'Yerleşim',
	'Theme'						=> 'Tema:',
	'ThemeInfo'					=> 'Saytın susmaz olaraq istifadə etdiyi şablon dizaynı.',
	'ResetUserTheme'			=> 'Bütün istifadəçi temalarını sıfırla:',
	'ResetUserThemeInfo'		=> 'Bütün istifadəçi temalarını sıfırlayır. Xəbərdarlıq: Bu əməliyyat bütün istifadəçilərin seçdiyi temaları qlobal susmaz temaya qaytaracaq.',
	'SetBackUserTheme'			=> 'Bütün istifadəçi temalarını %1 temasına qaytar.',
	'ThemesAllowed'				=> 'İcazə verilən temalar:',
	'ThemesAllowedInfo'			=> 'İstifadəçinin seçə biləcəyi icazə verilmiş temaları seçin; əks halda bütün mövcud temalara icazə verilir.',
	'ThemesPerPage'				=> 'Səhifə başına temalar:',
	'ThemesPerPageInfo'			=> 'Səhifə sahibinin səhifə xüsusiyyətləri vasitəsilə seçə biləcəyi hər səhifə üçün temalara icazə verin.',


	'StickyRails'				=> 'Sabit yan panellər:',
	'StickyRailsInfo'			=> 'Sol tərəfdəki səhifə ağacı və sağ tərəfdəki mündəricat üçün saytın susmaz dəyəri. Giriş etmiş istifadəçilər bunu İstifadəçi ayarları → Naviqasiya bölməsində dəyişə bilər.',

	'StickyRailMode'			=> 'Panel yerleşim rejimi:',
	'StickyRailModeInfo'		=> 'Panellərin əsas məzmun sütununa nisbətən necə yerləşdiyi.',
	'StickyRailModeAuto'		=> 'Avtomatik',
	'StickyRailModeOutside'		=> 'Xaricdə',
	'StickyRailModeInside'		=> 'Daxildə',

	'StickyRailWidth'			=> 'Panel eni:',
	'StickyRailWidthInfo'		=> 'Hər yan panelin pikseldə eni (bütün sayt üçün; hər istifadəçi üçün dəyişdirilə bilməz).',

	'StickyToc'					=> 'Mündəricat:',
	'StickyTocInfo'				=> 'Sağ tərəfdəki sabit mündəricat üçün susmaz dəyər.',
	'StickyTocEnable'			=> 'Susmaz olaraq aktivləşdir',
	'StickyTocComments'			=> 'Şərhlərin başlıqlarını daxil et',
	'StickyTocNeighbours'		=> 'Görünən qonşular:',
	'StickyTocNeighboursTip'	=> '(0 = hamısını göstər)',
	'StickyTocMin'				=> 'Göstərməzdən əvvəl minimum başlıq sayı:',

	'StickyTree'				=> 'Səhifə ağacı:',
	'StickyTreeInfo'			=> 'Solda yerləşən sabit qonşuluq ağacı üçün susmaz dəyər.',
	'StickyTreeEnable'			=> 'Susmaz olaraq aktivləşdir',
	'StickyTreeParent'			=> 'Valideyn səhifəni göstər',
	'StickyTreeSiblings'		=> 'Qardaş səhifələri göstər',
	'StickyTreeChildren'		=> 'Uşaq səhifələri göstər',
	'StickyTreeAncestors'		=> 'Kök yolunu göstər',
	'StickyTreeDepth'			=> 'Uşaq dərinliyi:',

	// System settings
	'SystemSettingsInfo'		=> 'Saytın tənzimlənməsindən məsul olan parametrlər qrupu. Fəaliyyətlərinə əminsinizsə onları dəyişməyin.',
	'SystemSettingsUpdated'		=> 'Sistem ayarları yeniləndi',

	'DebugModeSection'			=> 'Təmir rejimi',
	'DebugMode'					=> 'Təmir rejimi:',
	'DebugModeInfo'				=> 'Tətbiqin icra müddəti haqqında telemetriya məlumatlarını çıxarır və göstərir. Diqqət: Tam təfərrüatlı rejim ayrılmış yaddaşa daha yüksək tələblər qoyur, xüsusilə məlumat bazasının ehtiyat nüsxəsinin çıxarılması və bərpası kimi resurs tələb edən əməliyyatlar üçün.',
	'DebugModes'	=> [
		'0'		=> 'təmir söndürülüb',
		'1'		=> 'yalnız ümumi icra müddəti',
		'2'		=> 'tam vaxt',
		'3'		=> 'tam təfərrüat (DBMS, keş və s.)',
	],
	'DebugSqlThreshold'			=> 'RDBMS performans həddi:',
	'DebugSqlThresholdInfo'		=> 'Təfərrüatlı təmir rejimində yalnız göstərilən saniyə sayından daha uzun çəkən sorğuları hesabla.',
	'DebugAdminOnly'			=> 'Qapalı diaqnostika:',
	'DebugAdminOnlyInfo'		=> 'Proqramın (və DBMS-nin) təmir məlumatlarını yalnız administratora göstər.',

	'CachingSection'			=> 'Keş seçimləri',
	'Cache'						=> 'İşlədilmiş səhifələri keşlə:',
	'CacheInfo'					=> 'İşlədilmiş səhifələri lokal keşdə saxlayır ki, sonrakı açılış daha sürətli olsun. Yalnız qeydiyyatdan keçməmiş ziyarətçilər üçün etibarlıdır.',
	'CacheTtl'					=> 'Keşlənmiş səhifələrin ömür müddəti:',
	'CacheTtlInfo'				=> 'Səhifələri göstərilən saniyə sayından artıq keşləmir.',
	'CacheSql'					=> 'DBMS sorğularını keşlə:',
	'CacheSqlInfo'				=> 'Resursla əlaqəli bəzi SQL sorğularının nəticələrinin lokal keşini saxlayır.',
	'CacheSqlTtl'				=> 'Keşlənmiş SQL sorğularının ömür müddəti:',
	'CacheSqlTtlInfo'			=> 'SQL sorğularının nəticələrini göstərilən saniyə sayından artıq keşləmir. 1200-dən böyük dəyərlər arzu olunmur.',

	'LogSection'				=> 'Jurnalın ayarları',
	'LogLevelUsage'				=> 'Jurnalı istifadə et:',
	'LogLevelUsageInfo'			=> 'Jurnalda qeydə alınan hadisələrin ən aşağı prioriteti.',
	'LogThresholds'	=> [
		'0'		=> 'jurnal saxlanmasın',
		'1'		=> 'yalnız kritik səviyyə',
		'2'		=> 'ən yüksək səviyyədən',
		'3'		=> 'yüksək səviyyədən',
		'4'		=> 'orta səviyyədən',
		'5'		=> 'aşağı səviyyədən',
		'6'		=> 'ən aşağı səviyyədən',
		'7'		=> 'hamısını qeyd et',
	],
	'LogDefaultShow'			=> 'Jurnalın göstərilmə rejimi:',
	'LogDefaultShowInfo'		=> 'Susmaz olaraq jurnalda göstərilən hadisələrin ən aşağı prioriteti.',
	'LogModes'	=> [
		'1'		=> 'yalnız kritik səviyyə',
		'2'		=> 'ən yüksək səviyyədən',
		'3'		=> 'yüksək səviyyədən',
		'4'		=> 'orta səviyyədən',
		'5'		=> 'aşağı səviyyədən',
		'6'		=> 'ən aşağı səviyyədən',
		'7'		=> 'hamısını göstər',
	],
	'LogPurgeTime'				=> 'Jurnalın saxlanma müddəti:',
	'LogPurgeTimeInfo'			=> 'Hadisə jurnalını göstərilən gün sayından sonra silir.',

	'PrivacySection'			=> 'Məxfilik',
	'AnonymizeIp'				=> 'İstifadəçilərin IP ünvanlarını anonimləşdir:',
	'AnonymizeIpInfo'			=> 'Mümkün olduqda IP ünvanlarını anonimləşdirir (yəni səhifə, versiya və ya istinadlar).',

	'ReverseProxySection'		=> 'Tərs proksi',
	'ReverseProxy'				=> 'Tərs proksidən istifadə et:',
	'ReverseProxyInfo'			=> 'Uzaq müştərinin düzgün IP ünvanını müəyyən etmək üçün X-Forwarded-For başlıqlarında saxlanan məlumatı nəzərə alan bu seçimi aktivləşdirin. X-Forwarded-For başlıqları Squid və ya Pound kimi tərs proksi server vasitəsilə qoşulan müştəri sistemlərini müəyyən etmək üçün standart mexanizmdir. Tərs proksi serverləri çox ziyarət alan saytların performansını artırmaq üçün tez-tez istifadə olunur və həmçinin saytın keşlənməsi, təhlükəsizlik və ya şifrələnmə kimi digər üstünlüklər təqdim edə bilər. Əgər bu WackoWiki quraşdırması tərs proksinin arxasında işləyirsə, bu seçim aktivləşdirilməlidir ki, düzgün IP ünvanı məlumatı WackoWiki-nin sessiya idarəetməsi, jurnalı, statistikası və giriş idarəetmə sistemlərində tutulsun; əgər bu seçimlə əmin deyilsiniz, tərs proksiiniz yoxdur, yaxud WackoWiki paylaşımlı hosting mühitində işləyirsə, bu seçim söndürülmüş qalmalıdır.',
	'ReverseProxyHeader'		=> 'Tərs proksi başlığı:',
	'ReverseProxyHeaderInfo'	=> "Proxy serveriniz müştəri IP ünvanını X-Forwarded-For-dan başqa bir başlıqda göndərirsə, bu dəyəri təyin edin.\n									 \"X-Forwarded-For\" başlığı IP ünvanlarının vergüllə ayrılmış siyahısıdır;\n									 yalnız sonuncu (ən solda olan) istifadə olunacaq.",
	'ReverseProxyAddresses'		=> 'reverse_proxy IP ünvanlarının massivini qəbul edir:',
	'ReverseProxyAddressesInfo'	=> "Bu massivin hər elementi tərs proksilərinizdən hər birinin IP ünvanıdır.\n									 Bu massivdən istifadə etdiyiniz halda, WackoWiki X-Forwarded-For başlıqlarında saxlanan məlumata yalnız\n									 Uzaq IP ünvanı bu unvanlardan biri olduqda etibar edəcək,\n									 yəni sorğu veb serverə tərs proksilərinizdən birindən gəldiyində.\n									 Əks halda, müştəri X-Forwarded-For başlıqlarını saxtalamaqla\n									 birbaşa veb serverinizə qoşula bilər.",

	'SessionSection'				=> 'Sessiyaların idarə edilməsi',
	'SessionStorage'				=> 'Sessiyanın saxlanması:',
	'SessionStorageInfo'			=> 'Bu seçim sessiya məlumatının harada saxlanacağını təyin edir. Susmaz olaraq fayl və ya məlumat bazası sessiya saxlaması seçilir.',
	'SessionModes'	=> [
		'1'		=> 'Fayl',
		'2'		=> 'Məlumat bazası',
	],
	'SessionNotice'					=> 'Sessiyanın bitməsi barədə bildiriş:',
	'SessionNoticeInfo'				=> 'Sessiyanın bitməsinin səbəbini göstərir.',
	'LoginNotice'					=> 'Giriş bildirişi:',
	'LoginNoticeInfo'				=> 'Giriş bildirişini göstərir.',

	'RewriteMode'					=> '<code>mod_rewrite</code> istifadə et:',
	'RewriteModeInfo'				=> "Veb serveriniz bu xüsusiyyəti dəstəkləyirsə, səhifə ünvanlarını \"gözələşdirmək\" üçün aktivləşdirin.<br>\n										<span class=\"cite\">HTTP_MOD_REWRITE aktiv olduqda dəyər söndürülmüş olsa belə, işləmə vaxtında Settings sinfi tərəfindən üstələnə bilər.",

	// Permissions settings
	'PermissionsSettingsInfo'		=> 'Giriş nəzarəti və icazələr üçün məsul olan parametrlər.',
	'PermissionsSettingsUpdated'	=> 'İcazə ayarları yeniləndi',

	'PermissionsSection'		=> 'Hüquqlar və imtiyazlar',
	'ReadRights'				=> 'Susmaz oxuma hüququ:',
	'ReadRightsInfo'			=> 'Yaradılan kök səhifələrə, həmçinin valideyn ACL-ləri təyin edilə bilməyən səhifələrə verilən susmaz dəyər.',
	'WriteRights'				=> 'Susmaz yazma hüququ:',
	'WriteRightsInfo'			=> 'Yaradılan kök səhifələrə, həmçinin valideyn ACL-ləri təyin edilə bilməyən səhifələrə verilən susmaz dəyər.',
	'CommentRights'				=> 'Susmaz şərh hüququ:',
	'CommentRightsInfo'			=> 'Yaradılan kök səhifələrə, həmçinin valideyn ACL-ləri təyin edilə bilməyən səhifələrə verilən susmaz dəyər.',
	'CreateRights'				=> 'Alt səhifə yaratma hüququnun susmaz dəyəri:',
	'CreateRightsInfo'			=> 'Yaradılan alt səhifələrə verilən susmaz dəyər.',
	'UploadRights'				=> 'Susmaz yükləmə hüququ:',
	'UploadRightsInfo'			=> 'Susmaz yükləmə hüquqları.',
	'RenameRights'				=> 'Qlobal yenidən adlandırma hüququ:',
	'RenameRightsInfo'			=> 'Səhifələri sərbəst şəkildə yenidən adlandırma (köçürmə) hüquqlarının siyahısı.',

	'LockAcl'					=> 'Bütün ACL-ləri yalnız oxunmaq üçün kilidlə:',
	'LockAclInfo'				=> '<span class="cite">Bütün səhifələrin ACL ayarlarını yalnız oxunmaqla əvəz edir.</span><br>Bu, layihə tamamlandıqda, təhlükəsizlik səbəbindən müəyyən müddətə redaktəni bağlamaq istədiyinizdə, yaxud istismar və ya zəifliyə cavab olaraq təcili tədbir kimi faydalı ola bilər.',
	'HideLocked'				=> 'Əlçatan olmayan səhifələri gizlət:',
	'HideLockedInfo'			=> 'İstifadəçinin səhifəni oxumaq icazəsi yoxdursa, onu müxtəlif səhifə siyahılarında gizlətir (lakin mətndəki link hələ də görünə bilər).',
	'RemoveOnlyAdmins'			=> 'Səhifələri yalnız administratorlar silə bilər:',
	'RemoveOnlyAdminsInfo'		=> 'Administratorlardan başqa heç kəsə səhifə silmək imkanı vermir. İlk məhdudiyyət adi səhifələrin sahiblərinə aiddir.',
	'OwnersRemoveComments'		=> 'Səhifə sahibləri şərhləri silə bilər:',
	'OwnersRemoveCommentsInfo'	=> 'Səhifə sahiblərinə öz səhifələrindəki şərhləri tənzimləməyə imkan verir.',
	'OwnersEditCategories'		=> 'Sahiblər səhifə kateqoriyalarını redaktə edə bilər:',
	'OwnersEditCategoriesInfo'	=> 'Sahiblərə saytınızın səhifə kateqoriyalarının siyahısını dəyişməyə (söz əlavə etmək, söz silmək), səhifəyə təyin etməyə imkan verir.',
	'TermHumanModeration'		=> 'İnsan moderasiyasının müddəti:',
	'TermHumanModerationInfo'	=> 'Moderatorlar şərhləri yalnız onlar bu say gündən daha əvvəl yaradılmayıbsa redaktə edə bilərlər (bu məhdudiyyət mövzunun son şəhrinə tətbiq edilmir).',

	'UserCanDeleteAccount'		=> 'İstifadəçilərə hesablarını silməyə icazə ver',

	// Security settings
	'SecuritySettingsInfo'		=> 'Platformanın ümumi təhlükəsizliyi, təhlükəsizlik məhdudiyyətləri və əlavə təhlükəsizlik alt sistemləri üçün məsul olan parametrlər.',
	'SecuritySettingsUpdated'	=> 'Təhlükəsizlik ayarları yeniləndi',

	'AllowRegistration'			=> 'Onlayn qeydiyyat:',
	'AllowRegistrationInfo'		=> 'İstifadəçi qeydiyyatını açır. Bu seçimin söndürülməsi sərbəst qeydiyyatı qadağan edir, lakin sayt administratoru istifadəçiləri qeydiyyatdan keçirməyə davam edə bilər.',
	'ApproveNewUser'			=> 'Yeni istifadəçiləri təsdiqlə:',
	'ApproveNewUserInfo'		=> 'Administratorlara istifadəçilər qeydiyyatdan keçdikdən sonra onları təsdiqləməyə imkan verir. Yalnız təsdiqlənmiş istifadəçilər sayta giriş edə bilər.',
	'PersistentCookies'			=> 'Daimi kukilər:',
	'PersistentCookiesInfo'		=> 'Daimi kukilərə icazə verir.',
	'DisableWikiName'			=> 'WikiName-i söndür:',
	'DisableWikiNameInfo'		=> 'İstifadəçilər üçün məcburi WikiName istifadəsini söndürür. Məcburi CamelCase formatlı adlar əvəzinə adi ləqəblərlə qeydiyyata imkan verir (yəni, AdSoyad).',
	'UsernameLength'			=> 'İstifadəçi adının uzunluğu:',
	'UsernameLengthInfo'		=> 'İstifadəçi adlarında simvol sayının minimum və maksimumu.',

	'EmailSection'				=> 'E-poçt',
	'AllowEmailReuse'			=> 'E-poçt ünvanının təkrar istifadəsinə icazə ver:',
	'AllowEmailReuseInfo'		=> 'Fərqli istifadəçilər eyni e-poçt ünvanı ilə qeydiyyatdan keçə bilər.',
	'EmailConfirmation'			=> 'E-poçtun təsdiqini məcburi et:',
	'EmailConfirmationInfo'		=> 'İstifadəçinin sayta giriş etməzdən əvvəl e-poçt ünvanını təsdiqləməsini tələb edir.',
	'AllowedEmailDomains'		=> 'İcazə verilən e-poçt domenləri:',
	'AllowedEmailDomainsInfo'	=> 'Vergüllə ayrılmış e-poçt domenləri, məsələn <code>example.com, local.lan</code> və s. Təyin edilməzsə, bütün e-poçt domenlərinə icazə verilir.',
	'ForbiddenEmailDomains'		=> 'Qadağan edilən e-poçt domenləri:',
	'ForbiddenEmailDomainsInfo'	=> 'Vergüllə ayrılmış qadağan edilən e-poçt domenləri, məsələn <code>example.com, local.lan</code> və s. Yalnız icazə verilən e-poçt domenləri siyahısı boş olduqda təsirli olur.',

	'CaptchaSection'			=> 'CAPTCHA',
	'EnableCaptcha'				=> 'Captcha-nı aktivləşdir:',
	'EnableCaptchaInfo'			=> 'Aktivləşdirildikdə, captcha aşağıdakı hallarda, yaxud təhlükəsizlik həddi çatdıqda göstərilir.',
	'CaptchaComment'			=> 'Yeni şərh:',
	'CaptchaCommentInfo'		=> 'Spam-ın qarşısının alınması üçün qeydiyyatdan keçməmiş istifadəçilər şərh göndərilməzdən əvvəl captcha-nı tamamlamalıdırlar.',
	'CaptchaPage'				=> 'Yeni səhifə:',
	'CaptchaPageInfo'			=> 'Spam-ın qarşısının alınması üçün qeydiyyatdan keçməmiş istifadəçilər yeni səhifə yaradılmazdan əvvəl captcha-nı tamamlamalıdırlar.',
	'CaptchaEdit'				=> 'Səhifənin redaktəsi:',
	'CaptchaEditInfo'			=> 'Spam-ın qarşısının alınması üçün qeydiyyatdan keçməmiş istifadəçilər səhifələri redaktə etməzdən əvvəl captcha-nı tamamlamalıdırlar.',
	'CaptchaRegistration'		=> 'Qeydiyyat:',
	'CaptchaRegistrationInfo'	=> 'Spam-ın qarşısının alınması üçün qeydiyyatdan keçməmiş istifadəçilər qeydiyyatdan keçməzdən əvvəl captcha-nı tamamlamalıdırlar.',

	'TlsSection'				=> 'TLS ayarları',
	'TlsConnection'				=> 'TLS bağlantısı:',
	'TlsConnectionInfo'			=> 'TLS ilə təminatlanmış bağlantıdan istifadə edin. <span class="cite">Serverdə tələb olunan əvvəlcədən quraşdırılmış TLS sertifikatını aktivləşdirin, əks halda inzibati panelyə girişi itirəcəksiniz!</span><br>Həmçinin Cookie Secure Flag-nin təyin olunub-olunmadığını müəyyən edir: <code>secure</code> bayrağı kukilərin yalnız təhlükəsiz bağlantılar vasitəsilə göndərilib-göndərilməyəcəyini bildirir.',
	'TlsImplicit'				=> 'Məcburi TLS:',
	'TlsImplicitInfo'			=> 'Müştərini HTTP-dən HTTPS-ə məcbur olaraq yenidən bağlayır. Bu seçim söndürüləndə müştəri saytı açıq HTTP kanalı vasitəsilə büyükə bilər.',

	'HttpSecurityHeaders'		=> 'HTTP təhlükəsizlik başlıqları',
	'EnableSecurityHeaders'		=> 'Təhlükəsizlik başlıqlarını aktivləşdir:',
	'EnableSecurityHeadersinfo'	=> 'Təhlükəsizlik başlıqlarını təyin edir (frame busting, clickjacking/XSS/CSRF müdafiəsi). <br>CSP bəzi hallarda problem yarada bilər (məsələn inkişaf zamanı), yaxud xarici resurslardan (şəkil və ya skript kimi) istifadə edən pluginlərə görə. <br>Content Security Policy-ni söndürmək təhlükəsizlik riskidir!',
	'Csp'						=> 'İçerik təhlükəsizlik siyasəti (CSP):',
	'CspInfo'					=> 'CSP-nin qurulması hansı siyasətləri tətbiq etmək istədiyinizə qərar vermək, sonra onları tənzimləyib siyasətinizi müəyyən etmək üçün Content-Security-Policy-dən istifadə etməkdir.',
	'PolicyModes'	=> [
		'0'		=> 'söndürülüb',
		'1'		=> 'ciddi',
		'2'		=> 'fərdi',
	],
	'PermissionsPolicy'			=> 'İcazə siyasəti:',
	'PermissionsPolicyInfo'		=> 'HTTP Permissions-Policy başlığı müxtəlif güclü brauzer xüsusiyyətlərini açıq şəkildə aktivləşdirmək və ya söndürmək üçün mexanizm təqdim edir.',
	'ReferrerPolicy'			=> 'İstinad siyasəti:',
	'ReferrerPolicyInfo'		=> 'Referrer-Policy HTTP başlığı, Referer başlığında göndərilən istinad məlumatlarından hansının cavablarda daxil edilməli olduğunu idarə edir.',
	'ReferrerPolicyModes'	=> [
		'0'		=> '[off]',
		'1'		=> 'no-referrer',
		'2'		=> 'no-referrer-when-downgrade',
		'3'		=> 'same-origin',
		'4'		=> 'origin',
		'5'		=> 'strict-origin',
		'6'		=> 'origin-when-cross-origin',
		'7'		=> 'strict-origin-when-cross-origin',
		'8'		=> 'unsafe-url'],

	'UserPasswordSection'		=> 'İstifadəçi parollarının saxlanması',
	'PwdMinChars'				=> 'Parolun minimum uzunluğu:',
	'PwdMinCharsInfo'			=> 'Daha uzun parollar qətiyyən daha qısa parollardan daha təhlükəsizdir (məsələn 12-dən 16 simvola qədər).<br>Parol əvəzinə cümlələrdən istifadə etmək tövsiyə olunur.',
	'AdminPwdMinChars'			=> 'Admin parolunun minimum uzunluğu:',
	'AdminPwdMinCharsInfo'		=> 'Daha uzun parollar qətiyyən daha qısa parollardan daha təhlükəsizdir (məsələn 15-dən 20 simvola qədər).<br>Parol əvəzinə cümlələrdən istifadə etmək tövsiyə olunur.',
	'PwdCharComplexity'			=> 'Tələb olunan parolun mürəkkəbliyi:',
	'PwdCharClasses'	=> [
		'0'		=> 'yoxlanılmır',
		'1'		=> 'istənilən hərflər + rəqəmlər',
		'2'		=> 'böyük və kiçik hərflər + rəqəmlər',
		'3'		=> 'böyük və kiçik hərflər + rəqəmlər + simvollar',
	],
	'PwdUnlikeLogin'			=> 'Əlavə mürəkkəblik:',
	'PwdUnlikes'	=> [
		'0'		=> 'yoxlanılmır',
		'1'		=> 'parol giriş adı ilə eyni deyil',
		'2'		=> 'parol istifadəçi adını özündə əks etmir',
	],

	'LoginSection'				=> 'Giriş',
	'MaxLoginAttempts'			=> 'Hər istifadəçi adı üçün maksimum giriş cəhdi:',
	'MaxLoginAttemptsInfo'		=> 'Spam botuna qarşı tapşırıq başlayana qədər bir hesaba icazə verilən giriş cəhdinin sayı. Fərqli istifadəçi hesabları üçün spam botuna qarşı tapşırıqın başlamasının qarşısını almaq üçün 0 yazın.',
	'IpLoginLimitMax'			=> 'Hər IP ünvanı üçün maksimum giriş cəhdi:',
	'IpLoginLimitMaxInfo'		=> 'Spam botuna qarşı tapşırıq başlayana qədər tək IP ünvanından icazə verilən giriş cəhdinin həddi. IP ünvanlarının spam botuna qarşı tapşırığı başlatmasının qarşısını almaq üçün 0 yazın.',

	'FormsSection'				=> 'Formalar',
	'FormTokenTime'				=> 'Formaları göndərmək üçün maksimum vaxt:',
	'FormTokenTimeInfo'			=> 'İstifadəçinin formanı göndərmək üçün vaxtı (saniyədə).<br> Qeyd edin ki, sessiyanın vaxtı bitməsi halında forma bu ayardan asılı olmayaraq etibarsız ola bilər.',

	'SessionLength'				=> 'Sessiya kukisinin ömür müddəti:',
	'SessionLengthInfo'			=> 'İstifadəçi sessiya kukisinin susmaz ömür müddəti (gündə).',
	'CommentDelay'				=> 'Şərhlər üçün daşıq qarşısı:',
	'CommentDelayInfo'			=> 'Yeni istifadəçi şərhlərinin nəşr edilməsi arasındakı minimum fasilə (saniyədə).',
	'IntercomDelay'				=> 'Fərdi yazışmalar üçün daşıq qarşısı:',
	'IntercomDelayInfo'			=> 'Fərdi mesajların göndərilməsi arasındakı minimum fasilə (saniyədə).',
	'RegistrationDelay'			=> 'Qeydiyyat üçün zaman həddi:',
	'RegistrationDelayInfo'		=> 'Botları insanlardan ayırmaq üçün qeydiyyat formasının doldurulmasının minimum zaman həddi (saniyədə).',

	// Formatter settings
	'FormatterSettingsInfo'		=> 'Saytın tənzimlənməsindən məsul olan parametrlər qrupu. Fəaliyyətlərinə əminsinizsə onları dəyişməyin.',
	'FormatterSettingsUpdated'	=> 'Formatlama ayarları yeniləndi',

	'TextHandlerSection'		=> 'Mətn emalçısı:',
	'Typografica'				=> 'Tipografik redaktor:',
	'TypograficaInfo'			=> 'Bu seçimin söndürülməsi şərhlərin əlavə edilməsi və səhifələrin saxlanası proseslərini sürətləndirir.',
	'Paragrafica'				=> 'Paragrafika işarələri:',
	'ParagraficaInfo'			=> 'Əvvəlki seçimə bənzər, lakin işləməyən avtomatik mündəricatın (<code>{{toc}}</code>) söndürülməsinə gətirib çıxaracaq.',
	'AllowRawhtml'				=> 'Qlobal HTML dəstəyi:',
	'AllowRawhtmlInfo'			=> 'Bu seçim açıq sayt üçün potensial olaraq təhlükəlidir.',
	'SafeHtml'					=> 'HTML filtrasiyası:',
	'SafeHtmlInfo'				=> 'Təhlükəli HTML obyektlərinin saxlanmasının qarşısını alır. HTML dəstəkli açıq saytda filtrin söndürülməsi <span class="underline">həddindən artıq</span> arzu olunmayandır!',

	'WackoFormatterSection'		=> 'Wiki mətn formatlayıcısı (Wacko formatlayıcısı)',
	'X11colors'					=> 'X11 rənglərinin istifadəsi:',
	'X11colorsInfo'				=> '<code>??(color) fon??</code> və <code>!!(color) mətn!!</code> üçün mövcud rəngləri genişləndirir. Bu seçimin söndürülməsi şərhlərin əlavə edilməsi və səhifələrin saxlanası proseslərini sürətləndirir.',
	'WikiLinks'					=> 'Wiki linklərini söndür:',
	'WikiLinksInfo'				=> '<code>CamelCaseWords</code> üçün linkləşdirməni söndürür: CamelCase sözləriniz artıq birbaşa yeni səhifəyə linklənməyəcək. Bu, müxtəlif ad sahələri/klasterlər arasında işlədiyinizdə faydalıdır. Susmaz olaraq söndürülüdür.',
	'BracketsLinks'				=> 'Mötərizəli linkləri söndür:',
	'BracketsLinksInfo'			=> '<code>[[link]]</code> və <code>((link))</code> sintaksisini söndürür.',
	'Formatters'				=> 'Formatlayıcıları söndür:',
	'FormattersInfo'			=> 'Vurğulamaq üçün istifadə olunan <code>%%code%%</code> sintaksisini söndürür.',
	'LegacyInlineCode'			=> 'Sətir daxili kodu təhlil et',
	'LegacyInlineCodeInfo'		=> '<code>##code##</code> daxilində wiki işarələməsini təhlil edir (<span class="cite">köhnədir, silinəcək</span>)',

	'DateFormatsSection'		=> 'Tarix formatları',
	'DateFormat'				=> 'Tarixin formatı:',
	'DateFormatInfo'			=> '(gün, ay, il)',
	'TimeFormat'				=> 'Vaxtın formatı:',
	'TimeFormatInfo'			=> '(saat, dəqiqə)',
	'TimeFormatSeconds'			=> 'Dəqiq vaxtın formatı:',
	'TimeFormatSecondsInfo'		=> '(saatlar, dəqiqələr, saniyələr)',
	'NameDateMacro'				=> '<code>::@::</code> makrosunun formatı:',
	'NameDateMacroInfo'			=> '(ad, vaxt), məsələn <code>UserName (17.11.2016 16:48)</code>',
	'Timezone'					=> 'Vaxt zonası:',
	'TimezoneInfo'				=> 'Giriş etməmiş istifadəçilərə (qonaqlara) vaxtların göstərilməsində istifadə olunacaq vaxt zonası. Giriş etmiş istifadəçilər öz vaxt zonalarını istifadəçi ayarlarında dəyişə bilər.',
	'AmericanDate'				=> 'Amerikan tarix formatı:',
	'AmericanDateInfo'			=> 'İngilis dili üçün susmaz olaraq amerikan tarix formatından istifadə edir.',

	'Canonical'					=> 'Tam kanonik URL-lərdən istifadə et:',
	'CanonicalInfo'				=> 'Bütün linklər %1 formasında mütləq URL-lər kimi yaradılır. Server kökünə nisbətən %2 formasında olan URL-lərə üstünlük verilməlidir.',
	'LinkTarget'				=> 'Xarici linklər harada açılır:',
	'LinkTargetInfo'			=> 'Hər xarici linki yeni brauzer pəncərəsində açır. Link sintaksisinə <code>target="_blank"</code> əlavə edir.',
	'Noreferrer'				=> 'noreferrer:',
	'NoreferrerInfo'			=> 'İstifadəçi hiperlinki izlədiyi zaman brauzerin HTTP referer başlığı göndərməməsini tələb edir. Link sintaksisinə <code>rel="noreferrer"</code> əlavə edir.',
	'Nofollow'					=> 'nofollow:',
	'NofollowInfo'				=> 'Axtarış sistemlərinə bildirir ki, hiperlinklər hədəf səhifənin axtarış sistemi indeksindəki reytinqinə təsir etməməlidir. Link sintaksisinə <code>rel="nofollow"</code> əlavə edir.',
	'UrlsUnderscores'			=> 'Alt xətli ünvanları (URL-ləri) formalaşdır:',
	'UrlsUnderscoresInfo'		=> 'Məsələn, bu seçimlə %1 %2 olur.',
	'ShowSpaces'				=> 'WikiName-lərdə boşluqları göstər:',
	'ShowSpacesInfo'			=> 'WikiName-lərdə boşluqları göstərir, məsələn bu seçimlə <code>MyName</code> <code>My Name</code> kimi göstərilir.',
	'NumerateLinks'				=> 'Çap görünüşündə linkləri nömrələ:',
	'NumerateLinksInfo'			=> 'Bu seçimlə bütün linkləri çap görünüşünün altında nömrələyib siyahıya salır.',
	'YouareHereText'			=> 'Özünə özü istinad edən linkləri söndür və vizuallaşdır:',
	'YouareHereTextInfo'		=> 'Eyni səhifəyə olan linkləri <code>&lt;b&gt;####&lt;/b&gt;</code> vasitəsilə vizuallaşdırır. Özünə özü istinad edən bütün linklər link formatını itirir, lakin qalın mətn kimi göstərilir.',

	// Pages settings
	'PagesSettingsInfo'			=> 'Burada Wiki daxilində istifadə olunan sistemin əsas səhifələrini təyin və ya dəyişə bilərsiniz. Zəhmət olmasa unutmayın: bu ayarlarınıza uyğun olaraq Wiki-də müvafiq səhifələri yaratın və ya dəyişin.',
	'PagesSettingsUpdated'		=> 'Əsas səhifələrin ayarları yeniləndi',

	'ListCount'					=> 'Siyahı başına element sayı:',
	'ListCountInfo'				=> 'Qonaqlar üçün hər siyahıda göstərilən element sayı, yaxud yeni istifadəçilər üçün susmaz dəyər.',

	'ForumSection'				=> 'Forum seçimləri',
	'ForumCluster'				=> 'Forum klasteri:',
	'ForumClusterInfo'			=> 'Forum bölməsinin kök klasteri (%1 əməliyyatı).',
	'ForumTopics'				=> 'Səhifə başına mövzu sayı:',
	'ForumTopicsInfo'			=> 'Forum bölmələrinin siyahısının hər səhifəsində göstərilən mövzu sayı (%1 əməliyyatı).',
	'CommentsCount'				=> 'Səhifə başına şərh sayı:',
	'CommentsCountInfo'			=> 'Səhifənin şərh siyahısında hər səhifədə göstərilən şərh sayı. Bu, yalnız forumda yazılan şərhlərə deyil, saytın bütün şərhlərinə aiddir.',

	'NewsSection'				=> 'Xəbər bölməsi',
	'NewsCluster'				=> 'Xəbərlər üçün klaster:',
	'NewsClusterInfo'			=> 'Xəbər bölməsinin kök klasteri (%1 əməliyyatı).',
	'NewsStructure'				=> 'Xəbər klasterinin quruluşu:',
	'NewsStructureInfo'			=> 'Məqalələri istəyə bağlı olaraq alt klasterlərdə il/ay və ya həftə üzrə saxlayır (məsələn <code>[klaster]/[il]/[ay]</code>).',

	'LicenseSection'			=> 'Lisenziya',
	'DefaultLicense'			=> 'Susmaz lisenziya:',
	'DefaultLicenseInfo'		=> 'Məzmununuzun hansı lisenziya ilə yayımlanacağı.',
	'EnableLicense'				=> 'Lisenziyanı aktivləşdir:',
	'EnableLicenseInfo'			=> 'Lisenziya məlumatlarını göstərmək üçün aktivləşdirin.',
	'LicensePerPage'			=> 'Səhifə başına lisenziya:',
	'LicensePerPageInfo'		=> 'Səhifə sahibinin səhifə xüsusiyyətləri vasitəsilə seçə biləcəyi hər səhifə üçün lisenziyaya icazə verin.',

	'ServicePagesSection'		=> 'Xidmət səhifələri',
	'RootPage'					=> 'Ana səhifə:',
	'RootPageInfo'				=> 'Əsas səhifənizin etiketi; istifadəçi saytınıza gəldikdə avtomatik açılır.',

	'PrivacyPage'				=> 'Məxfilik siyasəti:',
	'PrivacyPageInfo'			=> 'Saytın Məxfilik Siyasətinin səhifəsi.',

	'TermsPage'					=> 'Siyasətlər və qaydalar:',
	'TermsPageInfo'				=> 'Saytın qaydalarının səhifəsi.',

	'SearchPage'				=> 'Axtarış:',
	'SearchPageInfo'			=> 'Axtarış formasının səhifəsi (%1 əməliyyatı).',
	'RegistrationPage'			=> 'Qeydiyyat:',
	'RegistrationPageInfo'		=> 'Yeni istifadəçi qeydiyyatının səhifəsi (%1 əməliyyatı).',
	'LoginPage'					=> 'İstifadəçi girişi:',
	'LoginPageInfo'				=> 'Saytda giriş səhifəsi (%1 əməliyyatı).',
	'SettingsPage'				=> 'İstifadəçi ayarları:',
	'SettingsPageInfo'			=> 'İstifadəçi profilini fərdiləşdirmək üçün səhifə (%1 əməliyyatı).',
	'PasswordPage'				=> 'Parolu dəyişmək:',
	'PasswordPageInfo'			=> 'İstifadəçi parolunu dəyişmək / sorğulamaq üçün forma olan səhifə (%1 əməliyyatı).',
	'UsersPage'					=> 'İstifadəçi siyahısı:',
	'UsersPageInfo'				=> 'Qeydiyyatdan keçmiş istifadəçilərin siyahısı olan səhifə (%1 əməliyyatı).',
	'CategoryPage'				=> 'Kateqoriya:',
	'CategoryPageInfo'			=> 'Kateqoriyaya ayrılmış səhifələrin siyahısı olan səhifə (%1 əməliyyatı).',
	'GroupsPage'				=> 'Qruplar:',
	'GroupsPageInfo'			=> 'Fəaliyyətdə olan qrupların siyahısı olan səhifə (%1 əməliyyatı).',
	'WhatsNewPage'				=> 'Yeniliklər:',
	'WhatsNewPageInfo'			=> 'Bütün yeni, silinmiş və ya dəyişmiş səhifələrin, yeni qoşmaların və şərhlərin siyahısı olan səhifə (%1 əməliyyatı).',
	'ChangesPage'				=> 'Son dəyişikliklər:',
	'ChangesPageInfo'			=> 'Ən son dəyişdirilmiş səhifələrin siyahısı olan səhifə (%1 əməliyyatı).',
	'CommentsPage'				=> 'Son şərhlər:',
	'CommentsPageInfo'			=> 'Səhifədəki son şərhlərin siyahısı olan səhifə (%1 əməliyyatı).',
	'RemovalsPage'				=> 'Silinmiş səhifələr:',
	'RemovalsPageInfo'			=> 'Ən son silinmiş səhifələrin siyahısı olan səhifə (%1 əməliyyatı).',
	'WantedPage'				=> 'Axtarılan səhifələr:',
	'WantedPageInfo'			=> 'İstinad verilmiş, lakin mövcud olmayan səhifələrin siyahısı olan səhifə (%1 əməliyyatı).',
	'OrphanedPage'				=> 'Sürüşdürülmüş səhifələr:',
	'OrphanedPageInfo'			=> 'Mövcud olan, lakin linklər vasitəsilə heç bir digər səhifəyə bağlı olmayan səhifələrin siyahısı olan səhifə (%1 əməliyyatı).',
	'SandboxPage'				=> 'Məşq meydanı:',
	'SandboxPageInfo'			=> 'İstifadəçilərin wiki işarələmə bacarıqlarını məşq etdiyi səhifə.',
	'HelpPage'					=> 'Yardım:',
	'HelpPageInfo'				=> 'Sayt alətləri ilə işləmək üçün sənəd bölməsi.',
	'IndexPage'					=> 'İndeks:',
	'IndexPageInfo'				=> 'Bütün səhifələrin siyahısı olan səhifə (%1 əməliyyatı).',
	'RandomPage'				=> 'Təsadüfi:',
	'RandomPageInfo'			=> 'Təsadüfi səhifəni yükləyir (%1 əməliyyatı).',


	// Notification settings
	'NotificationSettingsInfo'	=> 'Platformanın bildirişləri üçün parametrlər.',
	'NotificationSettingsUpdated'	=> 'Bildiriş ayarları yeniləndi',

	'EmailNotification'			=> 'E-poçt bildirişi:',
	'EmailNotificationInfo'		=> 'E-poçt bildirişinə icazə verir. Aktiv etmək üçün Aktiv, söndürmək üçün Passiv təyin edin. Qeyd edin ki, e-poçt bildirişlərini söndürmək istifadəçi qeydiyyatı prosesində yaradılan e-poçtlara təsir etmir.',
	'Autosubscribe'				=> 'Avtomatik abunə:',
	'AutosubscribeInfo'			=> 'Səhifə dəyişikliklərində sahibini avtomatik bildirir.',

	'NotificationSection'		=> 'İstifadəçinin susmaz bildiriş ayarları',
	'NotifyPageEdit'			=> 'Səhifənin redaktəsini bildir:',
	'NotifyPageEditInfo'		=> 'Gözləyir — e-poçt bildirişi yalnız ilk dəyişiklikdə göndərilir, sonrakı dəyişikliklər üçün isə istifadəçi səhifəni yenidən ziyarət etməlidir.',
	'NotifyMinorEdit'			=> 'Kiçik redaktəni bildir:',
	'NotifyMinorEditInfo'		=> 'Kiçik redaktələr üçün də bildirişlər göndərir.',
	'NotifyNewComment'			=> 'Yeni şərhi bildir:',
	'NotifyNewCommentInfo'		=> 'Gözləyir — e-poçt bildirişi yalnız ilk şərh üçün göndərilir, sonrakı şərhlər üçün isə istifadəçi səhifəni yenidən ziyarət etməlidir.',

	'NotifyUserAccount'			=> 'Yeni istifadəçi hesabını bildir:',
	'NotifyUserAccountInfo'		=> 'Qeydiyyat formu ilə yeni istifadəçi yaradıldıqda administratora bildiriş göndərilir.',
	'NotifyUpload'				=> 'Fayl yükləməsini bildir:',
	'NotifyUploadInfo'			=> 'Fayl yükləndikdə moderatorlara bildiriş göndərilir.',

	'PersonalMessagesSection'	=> 'Fərdi mesajlar',
	'AllowIntercomDefault'		=> 'Fərdi yazışmaya icazə ver:',
	'AllowIntercomDefaultInfo'	=> 'Bu seçimin aktivləşdirilməsi digər istifadəçilərə ünvanı açıqlanmadan qəbuledəcinin e-poçt ünvanına fərdi mesaj göndərməyə imkan verir.',
	'AllowMassemailDefault'		=> 'Kütləvi e-poçta icazə ver:',
	'AllowMassemailDefaultInfo'	=> 'Mesajlar yalnız administratorlara özünə e-poçt göndərməyə icazə verən istifadəçilərə göndərilir.',

	// Resync settings
	'Synchronize'				=> 'Sinxronizasiya et',
	'UserStatsSynched'			=> 'İstifadəçi statistikası sinxronizasiya edildi.',
	'PageStatsSynched'			=> 'Səhifə statistikası sinxronizasiya edildi.',
	'FeedsUpdated'				=> 'RSS axınları yeniləndi.',
	'SiteMapCreated'			=> 'Sayt xəritəsinin yeni versiyası uğurla yaradıldı.',
	'ParseNextBatch'			=> 'Növbəti səhifə paketini təhlil et:',
	'WikiLinksRestored'			=> 'Wiki linkləri bərpa edildi.',

	'LogUserStatsSynched'		=> 'İstifadəçi statistikası sinxronizasiya edildi',
	'LogPageStatsSynched'		=> 'Səhifə statistikası sinxronizasiya edildi',
	'LogFeedsUpdated'			=> 'RSS axınları sinxronizasiya edildi',
	'LogPageBodySynched'		=> 'Səhifə məzmunu və linkləri yenidən təhlil edildi',

	'UserStats'					=> 'İstifadəçi statistikası',
	'UserStatsInfo'				=> 'İstifadəçi statistikası (şərh, sahib olunan səhifə, versiya və fayl sayı) bəzi hallarda həqiqi məlumatdan fərqlənə bilər. <br>Bu əməliyyat statistikanı məlumat bazasındakı həqiqi məlumata uyğunlaşdırmağa imkan verir.',
	'PageStats'					=> 'Səhifə statistikası',
	'PageStatsInfo'				=> 'Səhifə statistikası (şərh, fayl və versiya sayı) bəzi hallarda həqiqi məlumatdan fərqlənə bilər. <br>Bu əməliyyat statistikanı məlumat bazasındakı həqiqi məlumata uyğunlaşdırmağa imkan verir.',

	'AttachmentsInfo'			=> 'Məlumat bazasındakı bütün qoşmaların fayl heşini yeniləyir.',
	'AttachmentsSynched'		=> 'Bütün fayl qoşmalarının heşi yenidən hesablandı',
	'LogAttachmentsSynched'		=> 'Bütün fayl qoşmalarının heşi yenidən hesablandı',

	'Feeds'						=> 'Axınlar',
	'FeedsInfo'					=> 'Səhifələrin məlumat bazasında birbaşa redaktə edildiyi halda, RSS axınlarının məzmunu edilən dəyişiklikləri əks etməyə bilər. <br>Bu funksiya RSS kanallarını məlumat bazasının cari vəziyyəti ilə sinxronizasiya edir.',
	'XmlSiteMap'				=> 'XML sayt xəritəsi',
	'XmlSiteMapInfo'			=> 'Bu funksiya XML sayt xəritəsini məlumat bazasının cari vəziyyəti ilə sinxronizasiya edir.',
	'XmlSiteMapPeriod'			=> 'Müddət %1 gün. Son yazılma %2.',
	'XmlSiteMapView'			=> 'Sayt xəritəsini yeni pəncərədə göstər.',

	'ReparseBody'				=> 'Bütün səhifələri yenidən təhlil et',
	'ReparseBodyInfo'			=> 'Səhifə cədvəlində <code>body_r</code> sütununu boşaltır ki, hər səhifə növbəti baxışda yenidən işlədiləsin. Formatlayıcını dəyişdiyinizdə və ya wiki-nizin domenini dəyişdiyinizdə bu faydalı ola bilər.',
	'PreparsedBodyPurged'		=> 'Səhifə cədvəlində <code>body_r</code> sahəsi boşaldıldı.',

	'WikiLinksResync'			=> 'Wiki linkləri',
	'WikiLinksResyncInfo'		=> 'Bütün sayt daxili linkləri yenidən işlədir və <code>page_link</code> və <code>file_link</code> cədvəllərinin məzmununu zədələnmə və ya köçürülmə halında bərpa edir (bu, kifayət qədər vaxt tələb edə bilər).',
	'RecompilePage'				=> 'Bütün səhifələri yenidən tərtib et (həddindən artıq bahalı)',
	'ResyncOptions'				=> 'Əlavə seçimlər',
	'RecompilePageLimit'		=> 'Eyni vaxtda təhlil ediləcək səhifə sayı.',

	// Email settings
	'EmaiSettingsInfo'			=> 'Bu məlumat, mühərrik istifadəçilərinizə e-poçt göndərərkən istifadə olunur. Zəhmət olmasa göstərdiyiniz e-poçt ünvanının düzgün olduğuna əmin olun, çünki geri qaytarılan və ya çatmayan mesajlar adətən həmin ünvana göndərilir. Hosting provayderiniz daxili (PHP əsaslı) e-poçt xidməti təqdim etmirsə, mesajları birbaşa SMTP vasitəsilə göndərə bilərsiniz. Bunun üçün uyğun serverin ünvanı lazımdır (lazım gələrsə hosting provayderinizə soruşun). Server autentifikasiya tələb edirsə (və yalnız o halda), lazım olan istifadəçi adını, parolu və autentifikasiya üsulunu daxil edin.',

	'EmailSettingsUpdated'		=> 'E-poçt ayarları yeniləndi',

	'EmailFunctionName'			=> 'E-poçt funksiyasının adı:',
	'EmailFunctionNameInfo'		=> 'Poçtun PHP vasitəsilə göndərilməsində istifadə olunan e-poçt funksiyası.',
	'UseSmtpInfo'				=> 'E-poçtu lokal poçt funksiyası əvəzinə adlandırılmış server vasitəsilə göndərmək istəyirsinizsə və ya gərəkdirsə <code>SMTP</code> seçin.',

	'EnableEmail'				=> 'E-poçtları aktivləşdir:',
	'EnableEmailInfo'			=> 'E-poçtların göndərilməsini aktivləşdirir.',

	'EmailIdentitySettings'		=> 'Veb saytın e-poçt kimlikləri',
	'FromEmailName'				=> 'Göndərənin adı:',
	'FromEmailNameInfo'			=> 'Saytdan göndərilən bütün e-poçt bildirişlərinin <code>From:</code> başlığında istifadə olunan göndərənin adı.',
	'EmailSubjectPrefix'		=> 'Mövzu prefiksi:',
	'EmailSubjectPrefixInfo'	=> 'Alternativ e-poçt mövzu prefiksi, məsələn <code>[Prefiks] Mövzu</code>. Təyin edilməzsə, susmaz prefiks saytın adıdır: %1.',

	'NoReplyEmail'				=> 'Cavab verməyən ünvan:',
	'NoReplyEmailInfo'			=> 'Bu ünvan, məsələn <code>noreply@example.com</code>, saytdan göndərilən bütün e-poçt bildirişlərinin <code>From:</code> e-poçt ünvanı sahəsində görünəcək.',
	'AdminEmail'				=> 'Sayt sahibinin e-poçtu:',
	'AdminEmailInfo'			=> 'Bu ünvandan administrator məqsədləri üçün istifadə olunur, məsələn yeni istifadəçi bildirişi.',
	'AbuseEmail'				=> 'Zəif istifadə xidməti e-poçtu:',
	'AbuseEmailInfo'			=> 'Təcili məsələlər üçün sorğuların ünvanı: xarici e-poçtla qeydiyyat və s. Bu, sayt sahibinin e-poçtu ilə eyni ola bilər.',

	'SendTestEmail'				=> 'Test e-poçtu göndər',
	'SendTestEmailInfo'			=> 'Bu, hesabınızda təyin edilmiş ünvana test e-poçtu göndərəcək.',
	'TestEmailSubject'			=> 'Wiki-niz e-poçt göndərmək üçün düzgün tənzimləndirilib',
	'TestEmailBody'				=> 'Bu e-poçtu aldıysanız, wiki-niz e-poçt göndərmək üçün düzgün tənzimləndirilib.',
	'TestEmailMessage'			=> 'Test e-poçtu göndərildi.<br>Əgər onu almadınızsa, e-poçt konfiqurasiya ayarlarınızı yoxlayın.',

	'SmtpSettings'				=> 'SMTP ayarları',
	'SmtpAutoTls'				=> 'İmkan əsasında TLS:',
	'SmtpAutoTlsInfo'			=> 'Serverin TLS şifrələnməsi təklif etdiyini görəndə (serverə qoşulduqdan sonra) şifrələnməni avtomatik olaraq aktivləşdirir, hətta <code>SMTPSecure</code> üçün bağlantı rejimini təyin etməmisinizsə belə.',
	'SmtpConnectionMode'		=> 'SMTP üçün bağlantı rejimi:',
	'SmtpConnectionModeInfo'	=> 'Yalnız istifadəçi adı/parol tələb olunduqda istifadə olunur. hansı üsulun istifadə olunacağından əminsinizsə, provayderinizə soruşun.',
	'SmtpPassword'				=> 'SMTP parolu:',
	'SmtpPasswordInfo'			=> 'Parolu yalnız SMTP serveriniz onu tələb edirsə daxil edin.<br><em><strong>Xəbərdarlıq:</strong> Bu parol məlumat bazasında düz mətn kimi saxlanılacaq və məlumat bazanıza girişi olan hər kəs tərəfindən, yaxud bu konfiqurasiya səhifəsinə baxan hər kəs tərəfindən görülə biləcək.</em>',
	'SmtpPort'					=> 'SMTP serverinin portu:',
	'SmtpPortInfo'				=> 'Bunu yalnız SMTP serverinizin başqa portda işlədiyini bilirsinizsə dəyişin. <br>(susmaz: <code>tls</code> 587 portunda (və ya mümkün olduqda 25) və <code>ssl</code> 465 portunda).',
	'SmtpServer'				=> 'SMTP serverinin ünvanı:',
	'SmtpServerInfo'			=> 'Qeyd edin ki, serverinizin istifadə etdiyi protokolu verməlisiniz. SSL istifadə edirsinizsə, bu, <code>ssl://mail.example.com</code> olmalıdır.',
	'SmtpUsername'				=> 'SMTP istifadəçi adı:',
	'SmtpUsernameInfo'			=> 'İstifadəçi adını yalnız SMTP serveriniz onu tələb edirsə daxil edin.',

	// Upload settings
	'UploadSettingsInfo'		=> 'Burada qoşmaların və onlarla əlaqəli xüsusi kateqoriyaların əsas ayarlarını tənzimləyə bilərsiniz.',
	'UploadSettingsUpdated'		=> 'Yükləmə ayarları yeniləndi',

	'FileUploadsSection'		=> 'Fayl yükləmələri',
	'RegisteredUsers'			=> 'qeydiyyatdan keçmiş istifadəçilər',
	'RightToUpload'				=> 'Fayl yükləmək icazələri:',
	'RightToUploadInfo'			=> '<code>admins</code> o deməkdir ki, yalnız adminlər qrupuna aid olan istifadəçilər fayl yükləyə bilər. <code>1</code> o deməkdir ki, yükləmə qeydiyyatdan keçmiş istifadəçilərə açıqdır. <code>0</code> o deməkdir ki, yükləmə söndürülüb.',
	'UploadMaxFilesize'			=> 'Maksimum fayl ölçüsü:',
	'UploadMaxFilesizeInfo'		=> 'Hər faylın maksimum ölçüsü. Bu dəyər 0 olduqda, yüklənə bilən maksimum fayl ölçüsü yalnız PHP konfiqurasiyanızla məhdudlaşır.',
	'UploadQuota'				=> 'Ümumi qoşma kvotası:',
	'UploadQuotaInfo'			=> 'Bütün wiki üçün qoşmalara ayrıla bilən maksimum disk məkanı, <code>0</code> isə limitsiz deməkdir. %1 istifadə olunub.',
	'UploadQuotaUser'			=> 'Hər istifadəçi üçün saxlama kvotası:',
	'UploadQuotaUserInfo'		=> 'Bir istifadəçinin yükləyə biləcəyi saxlama kvotasının məhdudiyyəti, <code>0</code> isə limitsiz deməkdir.',

	'FileTypes'					=> 'Fayl növləri',
	'UploadOnlyImages'			=> 'Yalnız şəkil yükləməyə icazə ver:',
	'UploadOnlyImagesInfo'		=> 'Səhifədə yalnız şəkil fayllarının yüklənməsinə icazə verir.',
	'AllowedUploadExts'			=> 'İcazə verilən fayl növləri:',
	'AllowedUploadExtsInfo'		=> 'Faylların yüklənməsi üçün icazə verilən uzantılar, vergüllə ayrılmış şəkildə (yəni, <code>png, ogg, mp4</code>); əks halda bütün fayl uzantılarına icazə verilir.<br>İcazə verilən fayl uzantılarını saytınızın düzgün işləməsi üçün lazım olan ən az miqdarla məhdudlaşdırmaq tövsiyə olunur.',
	'CheckMimetype'				=> 'MIME növünü yoxla:',
	'CheckMimetypeInfo'			=> 'Bəzi brauzerlər yüklənmiş fayllar üçün səhv mimetipə inanmaq üçün aldadıla bilər. Bu seçim belə faylların rədd edilməsini təmin edir.',
	'SvgSanitizer'				=> 'SVG təmizləyicisi:',
	'SvgSanitizerInfo'			=> 'SVG/XML zəifliklərinin yüklənməsinin qarşısını almaq üçün SVG fayllarının təmizlənməsini aktivləşdirir.',
	'TranslitFileName'			=> 'Fayl adlarını transliterasiya et:',
	'TranslitFileNameInfo'		=> 'Mümkün olduqda və Unicode simvoluna ehtiyac yoxdursa, fayl adlarında yalnız hərf və rəqəmləri qəbul etmək həddindən artıq tövsiyə olunur.',
	'TranslitCaseFolding'		=> 'Fayl adlarını kiçik hərflərə çevir:',
	'TranslitCaseFoldingInfo'	=> 'Bu seçim yalnız transliterasiya aktiv olduqda təsirli olur.',

	'Thumbnails'				=> 'Miniatürlər',
	'CreateThumbnail'			=> 'Miniatür yarat:',
	'CreateThumbnailInfo'		=> 'Bütün mümkün vəziyyətlərdə miniatür yaradır.',
	'ImageQuality'				=> 'Şəkil keyfiyyəti seçimi:',
	'ImageQualityInfo'			=> 'Miniatür ölçüləndə keyfiyyət. Hər kodek üçün müxtəlif dəyərlər seçən və müqayisə oluna bilən nəticə verən seçimlər.',
	'MaxImageArea'				=> 'Maksimum şəkil sahəsi:',
	'MaxImageAreaInfo'			=> 'Mənbə şəklin maksimum simvol sayı. Bu, şəkil ölçəyicisinin açma tərəfindəki yaddaş istifadəsini məhdudlaşdırır.<br><code>-1</code> o deməkdir ki, şəkli ölçməyə cəhd etməzdən əvvəl ölçüsü yoxlanılmayacaq. <code>0</code> o deməkdir ki, dəyər avtomatik müəyyən ediləcək.',
	'MaxThumbWidth'				=> 'Pikseldə maksimum miniatür eni:',
	'MaxThumbWidthInfo'			=> 'Yaradılan miniatür burada təyin edilmiş eni aşmayacaq.',
	'MinThumbFilesize'			=> 'Minimum miniatür fayl ölçüsü:',
	'MinThumbFilesizeInfo'		=> 'Bundan kiçik şəkillər üçün miniatür yaradılmır.',
	'MaxImageWidth'				=> 'Səhifələrdə şəkil ölçüsü həddi:',
	'MaxImageWidthInfo'			=> 'Səhifələrdə şəklin maksimum eni, əks halda kiçildilmiş miniatür yaradılır.',

	// Deleted module
	'DeletedObjectsInfo'		=> "Qaldırılmış səhifələrin, versiyaların və faylların siyahısı.\n									Müvafiq sətirdəki <em>Qaldır</em>\n									or <em>Bərpa et</em> linkinə klikləməklə səhifələri, versiyaları və ya faylları məlumat bazasından qaldırın və ya bərpa edin. (Diqqət: silmək üçün heç bir təsdiq tələb edilmir!)",

	// Filter module
	'FilterSettingsInfo'		=> 'Wiki-nizdə avtomatik olaraq sansürlənəcək sözlər.',
	'FilterSettingsUpdated'		=> 'Spam filtrinin ayarları yeniləndi',

	'WordCensoringSection'		=> 'Sözlərin sansürlənməsi',
	'SPAMFilter'				=> 'Spam filtri:',
	'SPAMFilterInfo'			=> 'Spam filtrinin aktivləşdirilməsi',
	'WordList'					=> 'Sözlər siyahısı:',
	'WordListInfo'				=> 'Qara listəyə alınacaq söz və ya ifadə <code>fragment</code> (hər sətirdə biri)',

	// Log module
	'LogFilterTip'				=> 'Jurnal hadisələrini meyara görə filtrləyin:',
	'LogAdvancedFilter'			=> 'Qabaqcıl filtr',
	'LogLevel'					=> 'Səviyyə',
	'LogLevelFilters'	=> [
		'1'		=> 'daha az deyil',
		'2'		=> 'daha çox deyil',
		'3'		=> 'bərabər',
	],
	'LogDate'					=> 'Tarix',
	'LogEvent'					=> 'Hadisə',
	'LogUsername'				=> 'İstifadəçi adı',
	'LogLevels'	=> [
		'1'		=> 'kritik',
		'2'		=> 'ən yüksək',
		'3'		=> 'yüksək',
		'4'		=> 'orta',
		'5'		=> 'aşağı',
		'6'		=> 'ən aşağı',
		'7'		=> 'təmir',
	],

	'LogCollapse'        => 'yığ',
	'LogExpand'          => 'aç',
	'LogType'              => 'Növ',
	'LogSearch'            => 'Axtarış',
	'LogSearchPlaceholder' => 'mesajları axtar...',
	'LogUserId'            => 'İstifadəçi ID',
	'LogExactMatch'        => 'dəqiq uyğunluq',
	'LogFrom'              => 'Kimdən',
	'LogTo'                => 'Hara',
	'LogSupportKey'        => 'Dəstək açarı',
	'LogContext'           => 'Kontekst',
	'LogTarget'            => 'Hədəf',
	'LogUserAgent'         => 'İstifadəçi agenti',
	'LogReferer'           => 'Referer',
	'LogTotal'             => 'Cəmi',
	'LogFilteredBy'        => 'Filtrə görə',
	'LogClearFilter'       => 'Filtrı təmizlə',
	'LogActions'           => 'Əməliyyatlar',
	'LogDelete'            => 'Sil',
	'LogDeleteConfirm'     => 'Bu jurnal qeydini silmək istəyirsiniz?',
	'LogDeleteSelected'    => 'Seçiləni sil',
	'LogBulkAction'        => '— kütləvi əməliyyat —',
	'LogApply'             => 'Tətbiq et',
	'LogExportCSV'         => 'CSV ixrac et',
	'LogExportJSON'        => 'JSON ixrac et',
	'LogPurged'            => 'Jurnal cədvəli boşaldıldı.',
	'LogPurgedFiltered'     => 'Filtrə görə %1 jurnal qeydi silindi.',
	'LogDeleted'           => 'Jurnal qeydi silindi.',
	'LogDeletedBulk'        => '%1 jurnal qeydi silindi.',
	'LogPurgeSection'      => 'Dağıdıcı əməliyyatlar',
	'LogPurgeWarning'      => 'Cari görünüşə uyğun %1 qeyd var. Diqqətlə istifadə edin.',
	'LogPurgeConfirm'      => 'Başa düşürəm ki, bu, jurnal qeydlərini həmişəlik siləcək',
	'LogPurgeFiltered'     => 'Filtrə uyğun olanları təmizlə',
	'LogPurgeFilteredConfirm' => 'Cari filtrə uyğun bütün qeydlər silinsin? Bunu geri qaytarmaq mümkün deyil.',
	'LogPurgeAll'          => 'BÜTÜN jurnalı təmizlə',
	'LogPurgeAllConfirm'   => 'Məlumat bazasındakı HƏR jurnal qeydi silinsin? Bunu geri qaytarmaq mümkün deyil.',
	'LogFindRelated'       => 'Əlaqəli qeydləri tap',
	'LogNoMatch'           => 'Cari filtrə uyğun jurnal qeydi yoxdur.',

	'LogMarkAll'                => 'Bu səhifədəki bütün sətirləri işarələ',
	'LogMarkNone'               => 'Bütün sətirlərdən işarəni sil',
	'LogSelectRow'              => 'Sətri seç',

	// Massemail module
	'MassemailInfo'				=> 'Burada siz ya (1) bütün istifadəçilərinizə, ya da (2) kütləvi e-poçt almağa razı olan müəyyən qrupun bütün istifadəçilərinə mesaj göndərə bilərsiniz. E-poçt təmin edilmiş idarəetmə e-poçt ünvanına göndəriləcək, bütün alıcılara isə karusel (BCC) göndəriləcək. Susmaz dəyərdir ki, belə bir e-poçtda maksimum 20 alıcı olsun. 20-dən çox alıcı varsa, əlavə e-poçtlar göndəriləcək. Böyük qrupa e-poçt göndərirsinizsə, göndərdikdən sonra sabır göstərin və səhifəni yarı yolda dayandırmayın. Kütləvi e-poçtun göndərilməsinin uzun çəkməsi normaldır. Skript tamamlandıqda sizə xəbər veriləcək.',
	'LogMassemail'				=> 'Kütləvi e-poçt %1 qrupa / istifadəçiyə göndərildi ',
	'MassemailSend'				=> 'Kütləvi e-poçt göndər',

	'NoEmailMessage'			=> 'Mesaj daxil etməlisiniz.',
	'NoEmailSubject'			=> 'Mesajınız üçün mövzu göstərməlisiniz.',
	'NoEmailRecipient'			=> 'Ən azı bir istifadəçi və ya istifadəçi qrupu göstərməlisiniz.',

	'MassemailSection'			=> 'Kütləvi e-poçt',
	'MessageSubject'			=> 'Mövzu:',
	'MessageSubjectInfo'		=> '',
	'YourMessage'				=> 'Mesajınız:',
	'YourMessageInfo'			=> 'Zəhmət olmasa nəzərə alın ki, yalnız düz mətn daxil edə bilərsiniz. Göndərilməzdən əvvəl bütün işarələmə silinəcək.',

	'NoUser'					=> 'İstifadəçi yoxdur',
	'NoUserGroup'				=> 'İstifadəçi qrupu yoxdur',

	'SendToGroup'				=> 'Qrupa göndər:',
	'SendToUser'				=> 'İstifadəçiyə göndər:',
	'SendToUserInfo'			=> 'Kütləvi e-poçtları yalnız administratorlara özünə e-poçt göndərməyə icazə verən istifadəçilər alacaq. Bu seçim onların Bildirişlər bölməsindəki istifadəçi ayarlarında mövcuddur.',

	// System message module
	'SystemMessageInfo'			=> '',
	'SysMsgUpdated'				=> 'Sistem mesajı yeniləndi',

	'SysMsgSection'				=> 'Sistem mesajı',
	'SysMsg'					=> 'Sistem mesajı:',
	'SysMsgInfo'				=> 'Mətniniz burada',

	'SysMsgType'				=> 'Növ:',
	'SysMsgTypeInfo'			=> 'Mesajın növü (CSS).',
	'SysMsgAudience'			=> 'Auditoriya:',
	'SysMsgAudienceInfo'		=> 'Sistem mesajının kimlərə göstəriləcəyi.',
	'EnableSysMsg'				=> 'Sistem mesajını aktivləşdir:',
	'EnableSysMsgInfo'			=> 'Sistem mesajını göstərir.',

	// User approval module
	'ApproveNotExists'			=> 'Zəhmət olmasa Təyin et düyməsi vasitəsilə ən azı bir istifadəçi seçin.',

	'LogUserApproved'			=> 'İstifadəçi ##%1## təsdiqləndi',
	'LogUserBlocked'			=> 'İstifadəçi ##%1## bloklandı',
	'LogUserDeleted'			=> 'İstifadəçi ##%1## məlumat bazasından qaldırıldı',
	'LogUserCreated'			=> 'Yeni istifadəçi ##%1## yaradıldı',
	'LogUserUpdated'			=> 'İstifadəçi ##%1## yeniləndi',
	'LogUserPasswordReset'		=> 'İstifadəçinin ##%1## parolu uğurla sıfırlandı',

	'UserApproveInfo'			=> 'Yeni istifadəçilər sayta giriş etməzdən əvvəl təsdiqlənir.',
	'Approve'					=> 'Təsdiqlə',
	'Deny'						=> 'Rəz et',
	'Pending'					=> 'Gözləyir',
	'Approved'					=> 'Təsdiqləndi',
	'Denied'					=> 'Rəz edildi',

	// DB Backup module
	'BackupStructure'			=> 'Struktur',
	'BackupData'				=> 'Məlumat',
	'BackupFolder'				=> 'Qovluq',
	'BackupTable'				=> 'Cədvəl',
	'BackupCluster'				=> 'Klaster:',
	'BackupFiles'				=> 'Fayllar',
	'BackupNote'				=> 'Qeyd:',
	'BackupSettings'			=> 'İstədiyiniz ehtiyat nüsxə sxemini təyin edin.<br>Kök klaster qlobal faylların ehtiyat nüsxəsinə və keş fayllarının ehtiyat nüsxəsinə təsir etmir (seçildikdə onlar həmişə tam şəkildə saxlanılır).<br><br><strong>Diqqət</strong>: kök klasteri təyin edərkən məlumat bazasındakı məlumatın itməsinin qarşısını almaq üçün bu ehtiyat nüsxədəki cədvəllər yenidən qurulmayacaq — eyni ilə, məlumatı saxlamadan yalnız cədvəl quruluşunu ehtiyat nüsxələyəndə olduğu kimi. Cədvəlləri ehtiyat nüsxə formatına tam çevirmək üçün klasteri göstərmədən <em>bütün məlumat bazasının ehtiyat nüsxəsini (quruluş və məlumat)</em> almalısınız.',
	'BackupCompleted'			=> 'Ehtiyat nüsxənin çıxarılması və arxivlənməsi tamamlandı.<br>Ehtiyat nüsxə paketinin faylları %1 alt qovluğunda saxlanıldı.<br>Onu yükləmək üçün FTP-dən istifadə edin (kopyalarkən qovluq quruluşunu və fayl adlarını saxlayın).<br> Ehtiyat nüsxə nümunəsini bərpa etmək və ya paketi qaldırmaq üçün <a href="%2">Məlumat bazasını bərpa et</a> bölməsinə gedin.',
	'LogSavedBackup'			=> 'Ehtiyat nüsxə məlumat bazası ##%1## saxlanıldı',
	'Backup'					=> 'Ehtiyat nüsxə',
	'CantReadFile'				=> '%1 faylı oxunmadı.',

	// DB Restore module
	'RestoreInfo'				=> 'Tapılmış ehtiyat nüsxə paketlərinin istənilənini bərpa edə və ya onları serverdən qaldıra bilərsiniz.',
	'ConfirmDbRestore'			=> '%1 ehtiyat nüsxəsini bərpa etmək istəyirsiniz?',
	'ConfirmDbRestoreInfo'		=> 'Zəhmət olmasa gözləyin, bu, bir az vaxt tələb edə bilər.',
	'RestoreWrongVersion'		=> 'Yanlış WackoWiki versiyası!',
	'DirectoryNotExecutable'	=> '%1 qovluğu icra oluna bilmir.',
	'BackupDelete'				=> '%1 ehtiyat nüsxəsini qaldırmaq istədiyinizdə əminsiniz?',
	'BackupDeleteInfo'			=> '',
	'RestoreOptions'			=> 'Əlavə bərpa seçimləri:',
	'RestoreOptionsInfo'		=> '* <strong>klaster ehtiyat nüsxəsini</strong> bərpa etməzdən əvvəl hədəf cədvəllər silinmir (bu, ehtiyat nüsxəsi alınmamış klasterlərin məlumatının itməsinin qarşısını alır). Beləliklə, bərpa prosesi zamanı təkrarlanan qeydlər yaranacaq. Normal rejimdə onların hamısı ehtiyat nüsxədəki qeydlərlə əvəzlənəcək (SQL <code>REPLACE</code> ilə), lakin bu qutu işarələnirsə, bütün təkrar qeydlər keçilir (qeydlərin cari dəyərləri saxlanılır) və cədvələ yalnız yeni açarları olan qeydlər əlavə olunur (SQL <code>INSERT IGNORE</code>).<br><strong>Qeyd</strong>: saytın tam ehtiyat nüsxəsini bərpa etdikdə bu seçimin qiyməti yoxdur.<br><br>** Ehtiyat nüsxə istifadəçi fayllarını (qlobal və səhifə başına, keş faylları və s.) özündə saxlayırsa, normal rejimdə onlar eyni adlı mövcud faylları əvəz edir və bərpa zamanı eyni qovluğa yerləşdirilir. Bu seçim mövcud faylların kopyalarını saxlamağa və yalnız yeni faylları (serverdə mövcud olmayanları) ehtiyat nüsxədən bərpa etməyə imkan verir.',
	'IgnoreDuplicatedKeysNr'	=> 'Təkrarlanan cədvəl açarlarını nəzərə alma (əvəz etmə)',
	'IgnoreSameFiles'			=> 'Eyni faylları nəzərə alma (üzerində yazma)',
	'NoBackupsAvailable'		=> 'Ehtiyat nüsxə yoxdur.',
	'BackupEntireSite'			=> 'Bütün sayt',
	'BackupRestored'			=> 'Ehtiyat nüsxə bərpa edildi, xülasə hesabatı aşağıda əlavə olunub. Bu ehtiyat nüsxə paketini silmək üçün klikləyin',
	'BackupRemoved'				=> 'Seçilmiş ehtiyat nüsxə uğurla qaldırıldı.',
	'LogRemovedBackup'			=> 'Məlumat bazasının ehtiyat nüsxəsi ##%1## qaldırıldı',

	'DbEngineInvalid'			=> 'Yanlış məlumat bazası mühərriki, %1 gözlənilir',
	'RestoreStarted'			=> 'Bərpa başladı',
	'RestoreParameters'			=> 'İstifadə olunan parametrlər',
	'IgnoreDuplicatedKeys'		=> 'Təkrarlanan açarları nəzərə alma',
	'IgnoreDuplicatedFiles'		=> 'Təkrarlanan faylları nəzərə alma',
	'SavedCluster'				=> 'Saxlanılan klaster',
	'DataProtection'			=> 'Məlumatların qorunması — %1 ən azı bırakıldı',
	'AssumeDropTable'			=> '%1 fərz edilsin',
	'RestoreSQLiteDatabase'		=> 'SQLite məlumat bazasının bərpası',
	'SQLiteDatabaseRestored'	=> 'Məlumat bazası uğurla bərpa edildi:',
	'RestoreTableStructure'		=> 'Cədvəlin quruluşunun bərpası',
	'RunSqlQueries'				=> 'SQL təlimatlarını icra et:',
	'CompletedSqlQueries'		=> 'Tamamlandı. İcra olunan təlimatlar:',
	'NoTableStructure'			=> 'Cədvəllərin quruluşu saxlanılmadı — keç',
	'RestoreRecords'			=> 'Cədvəllərin məzmununu bərpa et',
	'ProcessTablesDump'			=> 'Cədvəl dump-larını yalnız yüklə və emal et',
	'Instruction'				=> 'Təlimat',
	'RestoredRecords'			=> 'qeyd:',
	'RecordsRestoreDone'		=> 'Tamamlandı. Ümumi qeyd sayı:',
	'SkippedRecords'			=> 'Məlumat saxlanılmadı — keç',
	'RestoringFiles'			=> 'Faylların bərpası',
	'DecompressAndStore'		=> 'Qovluqların məzmununu aç və saxla',
	'HomonymicFiles'			=> 'eyni adlı fayllar',
	'RestoreSkip'				=> 'keç',
	'RestoreReplace'			=> 'əvəz et',
	'RestoreFile'				=> 'Fayl:',
	'RestoredFiles'				=> 'bərpa edildi:',
	'SkippedFiles'				=> 'keçildi:',
	'FileRestoreDone'			=> 'Tamamlandı. Ümumi fayl sayı:',
	'FilesAll'					=> 'hamısı:',
	'SkipFiles'					=> 'Fayllar saxlanılmadı — keç',
	'RestoreDone'				=> 'BƏRPA TAMAMLANDI',

	'BackupCreationDate'		=> 'Yaradılma tarixi',
	'BackupPackageContents'		=> 'Paketin məzmunu',
	'BackupRestore'				=> 'Bərpa et',
	'BackupRemove'				=> 'Qaldır',
	'RestoreYes'				=> 'Bəli',
	'RestoreNo'					=> 'Xeyr',
	'LogDbRestored'				=> 'Məlumat bazasının ##%1## ehtiyat nüsxəsi bərpa edildi.',

	'BackupArchived'			=> '%1 ehtiyat nüsxəsi arxivləndi.',
	'BackupArchiveExists'		=> '%1 ehtiyat nüsxə arxivi artıq mövcuddur.',
	'LogBackupArchived'			=> 'Ehtiyat nüsxə ##%1## arxivləndi.',

	// User module
	'UsersInfo'					=> 'Burada istifadəçilərinizin məlumatlarını və müəyyən xüsusi seçimləri dəyişə bilərsiniz.',

	'UsersAdded'				=> 'İstifadəçi əlavə olundu',
	'UsersDeleteInfo'			=> 'İstifadəçini sil:',
	'EditButton'				=> 'Redaktə et',
	'UsersAddNew'				=> 'Yeni istifadəçi əlavə et',
	'UsersDelete'				=> '%1 istifadəçisini qaldırmaq istədiyinizdə əminsiniz?',
	'UsersDeleted'				=> '%1 istifadəçisi məlumat bazasından silindi.',
	'UsersRename'				=> '%1 istifadəçisinin adını dəyiş:',
	'UsersRenameInfo'			=> '* Qeyd: Dəyişiklik həmin istifadəçiyə aid edilən bütün səhifələrə təsir edəcək.',
	'UsersUpdated'				=> 'İstifadəçi uğurla yeniləndi.',

	'UserIP'					=> 'IP',
	'UserSignuptime'			=> 'Qeydiyyat vaxtı',
	'UserActions'				=> 'Əməliyyatlar',
	'NoMatchingUser'			=> 'Meyarlara uyğun istifadəçi yoxdur',

	'UserAccountNotify'			=> 'İstifadəçiyə bildir',
	'UserNotifySignup'			=> 'istifadəçiyə yeni hesab barədə məlumat ver',
	'UserVerifyEmail'			=> 'e-poçt təsdiq açarı təyin et və e-poçtun təsdiqi üçün link əlavə et',
	'UserReVerifyEmail'			=> 'E-poçt təsdiq açarını yenidən göndər',

	// Groups module
	'GroupsInfo'				=> 'Bu panel vasitəsilə siz bütün istifadəçi qruplarınızı idarə edə bilərsiniz. Mövcud qrupları silə, yarada və redaktə edə bilərsiniz. Bundan əlavə, qrup rəhbərlərini seçə, qrupun açıq/gizli/bağlı vəziyyətini dəyişə və qrupun adını və təsvirini təyin edə bilərsiniz.',

	'LogMembersUpdated'			=> 'İstifadəçi qrupunun üzvləri yeniləndi',
	'LogMemberAdded'			=> 'Üzv ##%1## qrupa ##%2## əlavə olundu',
	'LogMemberRemoved'			=> 'Üzv ##%1## qrupdan ##%2## qaldırıldı',
	'LogGroupCreated'			=> 'Yeni qrup ##%1## yaradıldı',
	'LogGroupRenamed'			=> 'Qrup ##%1## adı ##%2## oldu',
	'LogGroupRemoved'			=> 'Qrup ##%1## qaldırıldı',

	'GroupsMembersFor'			=> 'Qrupun üzvləri',
	'GroupsDescription'			=> 'Təsvir',
	'GroupsModerator'			=> 'Moderatör',
	'GroupsOpen'				=> 'Açıq',
	'GroupsActive'				=> 'Aktiv',
	'GroupsTip'					=> 'Qrupu redaktə etmək üçün klikləyin',
	'GroupsUpdated'				=> 'Qruplar yeniləndi',
	'GroupsAlreadyExists'		=> 'Bu qrup artıq mövcuddur.',
	'GroupsAdded'				=> 'Qrup uğurla əlavə olundu.',
	'GroupsRenamed'				=> 'Qrupun adı uğurla dəyişdirildi.',
	'GroupsDeleted'				=> '%1 qrupu və ona aid edilən bütün səhifələr məlumat bazasından silindi.',
	'GroupsAdd'					=> 'Yeni qrup əlavə et',
	'GroupsRename'				=> '%1 qrupunun adını dəyiş:',
	'GroupsRenameInfo'			=> '* Qeyd: Dəyişiklik həmin qrupa aid edilən bütün səhifələrə təsir edəcək.',
	'GroupsDelete'				=> '%1 qrupunu qaldırmaq istədiyinizdə əminsiniz?',
	'GroupsDeleteInfo'			=> '* Qeyd: Dəyişiklik həmin qrupa aid edilən bütün üzvlərə təsir edəcək.',
	'GroupsIsSystem'			=> '%1 qrupu sistemə aid edir və qaldırıla bilməz.',
	'GroupsStoreButton'			=> 'Qrupları saxla',
	'GroupsEditInfo'			=> 'Qruplar siyahısını redaktə etmək üçün radio düyməsini seçin.',

	'GroupAddMember'			=> 'Üzv əlavə et',
	'GroupRemoveMember'			=> 'Üzvi qaldır',
	'GroupAddNew'				=> 'Qrup əlavə et',
	'GroupEdit'					=> 'Qrupu redaktə et',
	'GroupDelete'				=> 'Qrupu qaldır',

	'MembersAddNew'				=> 'Yeni üzv əlavə et',
	'MembersAdded'				=> 'Qrupa yeni üzv uğurla əlavə olundu.',
	'MembersRemove'				=> '%1 üzvünü qaldırmaq istədiyinizdə əminsiniz?',
	'MembersRemoved'			=> 'Üzv qrupdan qaldırıldı.',

	// Statistics module
	'DbStatSection'				=> 'Məlumat bazasının statistikası',
	'DbTable'					=> 'Cədvəl',
	'DbRecords'					=> 'Qeydlər',
	'DbSize'					=> 'Ölçü',
	'DbIndex'					=> 'İndeks',
	'DbTotal'					=> 'Cəmi',

	'FileStatSection'			=> 'Fayl sisteminin statistikası',
	'FileFolder'				=> 'Qovluq',
	'FileFiles'					=> 'Fayllar',
	'FileSize'					=> 'Ölçü',
	'FileTotal'					=> 'Cəmi',

	// Sysinfo module
	'SysInfo'					=> 'Versiya məlumatı:',
	'SysParameter'				=> 'Parametr',
	'SysValues'					=> 'Dəyərlər',

	'WackoVersion'				=> 'WackoWiki',
	'LastWackoUpdate'			=> 'Son yeniləmə',
	'ServerOS'					=> 'OS',
	'ServerName'				=> 'Serverin adı',
	'WebServer'					=> 'Veb server',
	'HttpProtocol'				=> 'HTTP protokolu',
	'DbVersion'					=> 'Məlumat bazası',
	'SqlModesGlobal'			=> 'Qlobal SQL rejimləri',
	'SqlModesSession'			=> 'Sessiyalı SQL rejimləri',
	'IcuVersion'				=> 'ICU',
	'PhpVersion'				=> 'PHP',
	'MemoryLimit'				=> 'Yaddaş',
	'UploadFilesizeMax'			=> 'Maksimum yükləmə fayl ölçüsü',
	'PostMaxSize'				=> 'Maksimum göndərmə ölçüsü',
	'MaxExecutionTime'			=> 'Maksimum icra müddəti',
	'SessionPath'				=> 'Sessiya yolu',
	'PhpDefaultCharset'			=> 'PHP-nin susmaz simvol dəsti',
	'GZipCompression'			=> 'GZip sıxılması',
	'PhpExtensions'				=> 'PHP genişlənmələri',
	'ApacheModules'				=> 'Apache modulları',

	// DB repair module
	'DbRepairSection'			=> 'Məlumat bazasının təmiri',
	'DbRepair'					=> 'Məlumat bazasının təmiri',
	'DbRepairInfo'				=> 'Bu skript bəzi ümumi məlumat bazası problemlərini avtomatik olaraq axtara bilər və onları təmir edə bilər. Təmir bir vaxt tələb edə bilər, ona görə sabır göstərin.',

	'DbOptimizeRepairSection'	=> 'Məlumat bazasının təmiri və optimallaşdırılması',
	'DbOptimizeRepair'			=> 'Məlumat bazasının təmiri və optimallaşdırılması',
	'DbOptimizeRepairInfo'		=> 'Bu skript məlumat bazasını optimallaşdırmağa da cəhd edə bilər. Bu, bəzi hallarda performansı artırır. Məlumat bazasının təmiri və optimallaşdırılması uzun vaxt tələb edə bilər və optimallaşdırma zamanı məlumat bazası kilidlənir.',

	'TableOk'					=> '%1 cədvəli qaydasındadır.',
	'TableNotOk'				=> '%1 cədvəli qaydasında deyil. Aşağıdakı xətanı bildirir: %2. Bu skript cədvəli təmir etməyə cəhd edəcək&hellip;',
	'TableRepaired'				=> '%1 cədvəli uğurla təmir edildi.',
	'TableRepairFailed'			=> '%1 cədvəlini təmir etmək mümkün olmadı. <br>Xəta: %2',
	'TableAlreadyOptimized'		=> '%1 cədvəli artıq optimallaşdırılıb.',
	'TableOptimized'			=> '%1 cədvəli uğurla optimallaşdırıldı.',
	'TableOptimizeFailed'		=> '%1 cədvəlini optimallaşdırmaq mümkün olmadı. <br>Xəta: %2',
	'TableNotRepaired'			=> 'Bəzi məlumat bazası problemləri təmir olunmadı.',
	'RepairsComplete'			=> 'Təmirlər tamamlandı',

	// Inconsistencies module
	'InconsistenciesInfo'		=> 'Ziddiyyətləri göstərin və düzəldin, sürüşdürülmüş qeydləri silin və ya yeni istifadəçiyə / dəyərə təyin edin.',
	'Inconsistencies'			=> 'Ziddiyyətlər',
	'CheckDatabase'				=> 'Məlumat bazası',
	'CheckDatabaseInfo'			=> 'Məlumat bazasında qeydlərin ziddiyyətlərini yoxlayır.',
	'CheckFiles'				=> 'Fayllar',
	'CheckFilesInfo'			=> 'Tərk edilmiş faylları, fayl cədvəlində istinadı qalmamış faylları yoxlayır.',
	'Records'					=> 'Qeydlər',
	'InconsistenciesNone'		=> 'Heç bir məlumat ziddiyyəti tapılmadı.',
	'InconsistenciesDone'		=> 'Məlumat ziddiyyətləri həll edildi.',
	'InconsistenciesRemoved'	=> 'Ziddiyyətlər qaldırıldı',
	'Check'						=> 'Yoxla',
	'Solve'						=> 'Həll et',

	// Bad Behaviour module
	'BbInfo'					=> 'İstənməyən veb girişlərini aşkarlayır və bloklayır, avtomatik spam botlarına girişi qadağan edir.<br>Daha çox məlumat üçün %1 ana səhifəsinə baxın.',
	'BbEnable'					=> 'Bad Behaviour-i aktivləşdir:',
	'BbEnableInfo'				=> 'Digər bütün ayarlar %1 konfiqurasiya qovluğunda dəyişdirilə bilər.',
	'BbStats'					=> 'Bad Behaviour son 7 gündə %1 giriş cəhdini bloklayıb.',

	'BbSummary'					=> 'Xülasə',
	'BbLog'						=> 'Jurnal',
	'BbSettings'				=> 'Ayarlar',
	'BbWhitelist'				=> 'Ağ siyahı',

	// --> Log
	'BbHits'					=> 'Dəymələr',
	'BbRecordsFiltered'			=> '%1 qeyd göstərilir (%2 qeyddən filtrə görə)',
	'BbStatus'					=> 'Vəziyyət',
	'BbBlocked'					=> 'Bloklandı',
	'BbPermitted'				=> 'İcazə verildi',
	'BbIp'						=> 'IP',
	'BbGetPost'					=> 'GET/POST',
	'BbUri'						=> 'URI',
	'BbRecordsAll'				=> 'Bütün %1 qeyd göstərilir',
	'BbShow'					=> 'Göstər',
	'BbIpDateStatus'			=> 'IP/Tarix/Vəziyyət',
	'BbHeaders'					=> 'Başlıqlar',
	'BbEntity'					=> 'Subyekt',

	'BbSearchPlaceholder'        => 'UA, URI, IP, host, support_key, status… axtar',
	'BbFilterAnyCategory'        => 'İstənilən kateqoriya',
	'BbFilterAnyMethod'          => 'İstənilən metod',
	'BbFilterAnyStatus'          => 'İstənilən vəziyyət',
	'BbFilterBlockedOnly'        => 'Yalnız bloklananlar',
	'BbFilterPermittedOnly'      => 'Yalnız icazə verilənlər',
	'BbFilterApply'              => 'Tətbiq et',
	'BbFilterClear'              => 'Filtrləri təmizlə',
	'BbChipSearch'               => 'Axtarış',
	'BbChipCategory'             => 'Kateqoriya',
	'BbChipMethod'               => 'Metod',
	'BbChipStatus'               => 'Vəziyyət',
	'BbChipRemove'               => 'Bu filtrı sil',
	'BbFilterByCategory'         => 'Bu kateqoriya ilə filtrləyin',
	'BbSearchBySupportKey'       => 'Bu dəstək açarı ilə axtarın',

	// === Check flag (operator-marked records, exempt from autodelete) ===
	'BbFilterAnyCheck'         => 'İstənilən yoxlama vəziyyəti',
	'BbFilterCheckedOnly'      => 'Yalnız yoxlanılanlar',
	'BbFilterUncheckedOnly'    => 'Yalnız yoxlanılmayanlar',
	'BbChipCheck'              => 'Yoxlama vəziyyəti',
	'BbChecked'                => 'yoxlanıldı',
	'BbUnchecked'              => 'yoxlanılmadı',
	'BbActionCheck'            => 'yoxla',
	'BbActionUncheck'          => 'yoxlama işarəsini sil',
	'BbRowChecked'             => 'Jurnal qeydi yoxlanıldı kimi işarələndi',
	'BbRowUnchecked'           => 'Jurnal qeydinin yoxlama işarəsi silindi',
	'BbRowCheckedHint'         => 'Bu qeyd yoxlanıldı — avtomatik təmizləmədən azaddır',
	'BbRowUncheckedHint'       => 'Bu qeydi avtomatik təmizləmədən qorumaq üçün işarələyin',
	'BbBulkCheckSelected'      => 'Yoxlanmış işarələyin',
	'BbBulkUncheckSelected'    => 'Yoxlama işarəsini silin',
	'BbBulkChecked'            => '%1 qeyd yoxlanmış işarələndi',
	'BbBulkUnchecked'          => '%1 qeydin yoxlama işarəsi silindi',

	// --> Whitelist
	'BbOptionsSaved'			=> 'Seçimlər saxlanıldı.',
	'BbWhitelistHint'			=> 'Həddindən artıq ağ siyahıya salma SIZI spam-ın qarşısında açıq edəcək, yaxud Bad Behaviour-in tamamilə işləməməsinə səbəb olacaq! Əminsinizsə AĞ SİYAHIYA SALMAYIN.',
	'BbIpAddress'				=> 'IP ünvanı',
	'BbIpAddressInfo'			=> 'Ağ siyahıya salınacaq IP ünvanı və ya CIDR formatında ünvan aralıqları (hər sətirdə biri)',
	'BbUrl'						=> 'URL',
	'BbUrlInfo'					=> 'Veb saytınızın host adından sonra / ilə başlayan URL parçaları (hər sətirdə biri)',
	'BbUserAgent'				=> 'User-Agent',
	'BbUserAgentInfo'			=> 'Ağ siyahıya alınacaq user agent sətirləri (hər sətirdə biri)',

	// --> Settings
	'BbSettingsUpdated'			=> 'Bad Behaviour ayarları yeniləndi',
	'BbLogRequest'				=> 'HTTP sorğusunun jurnalı',
	'BbLogVerbose'				=> 'Ətraflı',
	'BbLogNormal'				=> 'Standart (tövsiyə olunur)',
	'BbLogOff'					=> 'Jurnal tutma (tövsiyə olunmur)',
	'BbSecurity'				=> 'Təhlükəsizlik',
	'BbStrict'					=> 'Ciddi yoxlama',
	'BbStrictInfo'				=> 'daha çox spamı bloklayır, lakin bəzi insanları da bloklaya bilər',
	'BbOffsiteForms'			=> 'Digər veb saytlardan forma göndərmələrinə icazə ver',
	'BbOffsiteFormsInfo'		=> 'OpenID üçün tələb olunur; alınan spamın sayını artırır',
	'BbHttpbl'					=> 'http:BL',
	'BbHttpblInfo'				=> 'Bad Behaviour-in http:BL imkanlarından istifadə etmək üçün %1 lazımdır',
	'BbHttpblKey'				=> 'http:BL açarı',
	'BbHttpblThreat'			=> 'Minimum təhlükə səviyyəsi (25 tövsiyə olunur)',
	'BbHttpblMaxage'			=> 'Məlumatın maksimum yaşı (30 tövsiyə olunur)',
	'BbReverseProxy'			=> 'Tərs proksi / yük balanslayıcı',
	'BbReverseProxyInfo'		=> 'Bad Behaviour-i tərs proksi, yük balanslayıcı, HTTP sürətləndiricisi, məzmun keşi və ya oxşar texnologiyanın arxasında istifadə edirsinizsə, Tərs Proksi seçimini aktivləşdirin.<br>Serveriniz və ictimai internet arasında iki və ya daha çox tərs proksi varsa, bütün proksi serverləriniz, yük balanslayıcılar və s. IP ünvan aralıqlarını (CIDR formatında) <em>bütünü ilə</em> göstərməlisiniz. Əks halda, Bad Behaviour müştərinin həqiqi IP ünvanını müəyyən edə bilməyə bilər.<br> Bundan əlavə, tərs proksi serverləriniz sorğunu aldıqları İnternet müştərinin IP ünvanını bir HTTP başlığında təyin etməlidir. Başlıq göstərməsəniz, %1 istifadə olunacaq. Çoxlu proksi serverləri artıq X-Forwarded-For dəstəkləyir, belə olanda proksi serverlərinizdə onun aktiv olduğundan əmin olmağınız kifayətdir. Adətən istifadə olunan digər başlıq adları %2 və %3 daxildir.',
	'BbReverseProxyEnable'		=> 'Tərs proksini aktivləşdir',
	'BbReverseProxyHeader'		=> 'İnternet müştərilərinin IP ünvanını ehtiva edən başlıq',
	'BbReverseProxyAddresses'	=> 'Proksi serverləriniz üçün IP ünvanı və ya CIDR formatında ünvan aralıqları (hər sətirdə biri)',

	'BbBehavioral'           => 'Davranış analizi',
	'BbEnableBehavioral'     => 'Davranış analizini aktivləşdir (anomaliyalar, dəyişən UA/IP)',
	'BbEnableBehavioralInfo' => 'Hər sessiya üzrə sorğu nümunələrini izləyir. Aktiv saxlamaq təhlükəsizdir.',
	'BbEnableFingerprinting' => 'TLS/HTTP/2 barmaq izini aktivləşdir (JA3, H2, başlıq sırası)',
	'BbEnableFingerprintingInfo' => 'Yalnız tanınmış pis barmaq izlərini bloklayır. enable_fingerprinting=true tələb edir. Köhnə brauzerlər/proksilərdə yanlış pozitivlərə səbəb ola bilər.',
	'BbInspectJson'          => 'JSON sorğu gövdələrini yoxla',
	'BbInspectJsonInfo'      => 'XƏBƏRDARLIQ: AJAX/JSON API-lərini pozadır (wiki işarələməsi, kod parçaları yanlış pozitivlər yaradır). SÖNDÜRÜLÜ QALSIN.',
	'BbInspectMultipart'     => 'multipart/form-data gövdələrini yoxla',
	'BbInspectMultipartInfo' => 'XƏBƏRDARLIQ: Fayl yükləmələrini pozadır. SÖNDÜRÜLÜ QALSIN.',

	'BbEnableClientHints'      => 'Client Hints yoxlamasını aktivləşdir',
	'BbEnableClientHintsInfo'  => 'Saxtalanmış brauzerləri aşkarlamaq üçün Sec-CH-UA başlıqlarını User-Agent ilə tutuşdurur (Chrome 89+).',
	'BbEnableAgentic'          => 'Agentic davranış aşkarlanmasını aktivləşdir',
	'BbEnableAgenticInfo'      => 'AI agent nümunələrini aşkarlayır: əvvəlcə düşün, sonra çək, xətti olmayan naviqasiya, dəqiq hədəfləmə.',
	'BbStrictSearchEngines'    => 'Ciddi axtarış sistemləri',
	'BbStrictSearchEnginesInfo' => 'Təsdiqlənməmiş axtarış sistemi botlarına (Googlebot, Bingbot, …) icazə verməzdən əvvəl daha ciddi yoxlamalar tətbiq edir.',
	'BbEnableDynamicIp'        => 'Dinamik IP aralıqlarının çəkilməsini aktivləşdir',
	'BbEnableDynamicIpInfo'    => 'Rəsmi IP aralıqlarını Google, Bing, OpenAI, Anthropic, Apple və s.-dən çəkir (24 saat keş, 7 gün köhnə ehtiyat).',

	'BbAiCrawlers'           => 'AI sürünən nəzarəti',
	'BbBlockUnverifiedAi'    => 'Təsdiqlənməmiş AI sürünənlərini blokla',
	'BbBlockUnverifiedAiInfo' => 'DNS/IP yoxlamasından keçməyən AI sürünənlərini bloklayır (saxtalanmış botlar).',
	'BbStrictAi'             => 'Ciddi AI rejimi (təsdiqlənmiş, icazə verilməyən AI-ı da blokla)',
	'BbStrictAiInfo'         => 'İcazə verilən siyahıda olmayan BÜTÜN AI sürünənlərini bloklayır, təsdiqlənsə belə.',
	'BbAllowedAiCrawlers'    => 'İcazə verilən AI sürünən tokenləri (hər sətirdə biri)',
	'BbAllowedAiCrawlersInfo' => 'Tokenlər: GPTBot, ClaudeBot, Google-Extended, PerplexityBot, Meta-ExternalAgent, Applebot-Extended, CCBot, ia_archiver',

	'BbDnsbl'                => 'DNSBL / http:BL',
	'BbDnsblEnabled'         => 'DNSBL yoxlamalarını aktivləşdir',
	'BbDnsblLists'           => 'DNSBL siyahıları (hər sətirdə biri)',
	'BbDnsblListsInfo'       => 'Susmaz: zen.spamhaus.org, bl.spamcop.net',

	'BbRateLimits'           => 'Tələb sürətinin məhdudlaşdırılması',
	'BbRateLimitEnabled'     => 'Tələb sürətinin məhdudlaşdırılmasını aktivləşdir',
	'BbRateGlobalRequests'   => 'Pəncərə başına qlobal sorğular',
	'BbRateGlobalWindow'     => 'Qlobal pəncərə (saniyə)',
	'BbRatePerMinuteRequests'=> 'Dəqiqə başına sorğular',
	'BbRatePerMinuteWindow'  => 'Dəqiqəlik pəncərəsi (saniyə)',
	'BbRatePostRequests'     => 'Pəncərə başına POST sorğuları',
	'BbRatePostWindow'       => 'POST pəncərəsi (saniyə)',
	'BbRateLoginRequests'    => 'Pəncərə başına giriş sorğuları',
	'BbRateLoginWindow'      => 'Giriş pəncərəsi (saniyə)',

	'BbChallenge'            => 'Müqavimə testi sistemi',
	'BbChallengeEnabled'     => 'Müqavimə testlərini aktivləşdir',
	'BbChallengeProvider'    => 'Müqavimə testi təminatçısı',
	'BbChallengeSiteKey'     => 'Sayt açarı',
	'BbChallengeSecretKey'   => 'Gizli açar',
	'BbRecaptchaMinScore'    => 'reCAPTCHA v3 minimum balı',

	'BbPerformance'          => 'Performans',
	'BbSkipExtensions'       => 'Keçiləcək genişlənmələr (hər sətirdə biri)',
	'BbSkipPaths'            => 'Keçiləcək yol prefiksləri (hər sətirdə biri)',

	'BbGeoip'                => 'GeoIP / ASN bloklanması',
	'BbGeoipEnabled'         => 'GeoIP axtarışlarını aktivləşdir',
	'BbGeoipDbPath'          => 'MaxMind DB yolu',
	'BbBlockedCountries'     => 'Bloklanan ölkələr (ISO kodları, hər sətirdə biri)',
	'BbBlockedAsns'          => 'Bloklanan ASN-lər (hər sətirdə biri)',

	'BbBlockPage'                  => 'Bloklama səhifəsi',
	'BbShowDetailedBlockPage'      => 'Ətraflı bloklama səhifəsini göstər',
	'BbShowDetailedBlockPageInfo'  => 'Bloklama səhifəsində səbəbi, sorğunun URI-sini və texniki dəstək açarını göstərir. İstehsal üçün tövsiyə olunur.',
	'BbShowContactInfo'            => 'Bloklama səhifəsində əlaqə məlumatlarını göstər',
	'BbShowContactInfoInfo'        => 'Bloklama səhifəsində administrator e-poçtunu göstərir (yalnız ətraflı bloklama səhifəsi aktiv olduqda təsirli olur).',
	'BbSettingsSaveFailed'         => 'Bad Behaviour ayarlarının saxlanası alındı',

	// === Basic section ===
	'BbBasicSection'      => 'Bazis ayarları',
	'BbAdvancedSection'   => 'Qabaqcıl ayarlar',
	'BbAdvancedHint'      => 'Əksər operatorların bunları dəyişməyə ehtiyacı yoxdur.',

	// === Basic knobs ===
	'BbPreset'            => 'Bot şablonu',
	'BbPresetInfo'        => 'Hansı botların tanınacağı. "minimal" (susmaz) ən sürətlisidir; "full" ən hərtərrüatlıdır.',
	'BbStrictness'        => 'Bloklama mövqeyi',
	'BbStrictnessInfo'    => 'monitor-only yalnız jurnal yazır, heç nə bloklamır; standart təsdiqlənmiş hücumçuları bloklayır; ciddi aqressiv bloklayır.',
	'BbLoggingMode'       => 'Jurnal',
	'BbLoggingModeInfo'   => 'Standart (tövsiyə olunur), Ətraflı (hər sorğunu jurnal yazır), Söndürülüb',
	'BbLogModeNormal'     => 'Standart',
	'BbLogModeVerbose'    => 'Ətraflı',
	'BbLogModeOff'        => 'Söndürülüb',
	'BbBehindProxy'       => 'Sayt tərs proksi və ya CDN arxasındadır',
	'BbBehindProxyInfo'   => 'Cloudflare, AWS, GCP, Fastly və s. arxasındaysa aktivləşdirin. Qabaqcıl bölmədə proksi IP aralıqlarını əlavə etməlisiniz — onsuz həqiqi müştəri IP ünvanlarını müəyyən etmək mümkün deyil.',

	// === Advanced section headers ===
	'BbAdvCore'           => 'Özək',
	'BbAdvReverseProxy'   => 'Tərs proksi',
	'BbAdvAiCrawlers'     => 'AI sürünənlər',
	'BbAdvBotCategories'  => 'Bot kateqoriyaları',
	'BbAdvDnsVerification'=> 'DNS yoxlaması',
	'BbAdvRateLimits'     => 'Tələb sürətinin məhdudlaşdırılması',
	'BbAdvHeadDetection'  => 'HEAD sorğusunun aşkarlanması',
	'BbAdvAssetScraping'  => 'Resursların sürüşdürülməsinin aşkarlanması',
	'BbAdvDynamicIp'      => 'Dinamik IP aralıqları',
	'BbAdvOnDemandRefresh'=> 'Tələb üzrə yeniləmə',
	'BbAdvHttpbl'         => 'Project Honeypot http:BL',
	'BbAdvDnsbl'          => 'DNSBL',
	'BbAdvChallenge'      => 'Müqavimə testi / CAPTCHA',
	'BbAdvPerformance'    => 'Performans',
	'BbAdvGeoip'          => 'GeoIP / ASN bloklanması',
	'BbAdvFingerprints'   => 'TLS / HTTP/2 barmaq izləri',
	'BbAdvCustomRules'    => 'Fərdi qaydalar',
	'BbAdvBlockPage'      => 'Bloklama səhifəsi',

	// === on_demand_ip_refresh cloud providers ===
	'BbCloudProviderAws'        => 'AWS',
	'BbCloudProviderCloudflare' => 'Cloudflare',
	'BbCloudProviderFastly'     => 'Fastly',
	'BbCloudProviderGcp'        => 'Google Cloud',
	'BbCloudProvidersInfo'      => 'Tələb üzrə yeniləməni müəyyən təminatçılara məhdudlaşdırın. Boş = dördü hamısı.',

	// === Log retention ===
	'BbAdvLogRetention'              => 'Jurnalın saxlanması',
	'BbLogRetentionEnabled'          => 'Jurnalın avtomatik təmizlənməsini aktivləşdir',
	'BbLogRetentionEnabledInfo'      => 'Saxlama pəncərəsindən köhnə jurnal sətirlərini dövri olaraq silir. cron-a girişi olmayan saytlar üçün tövsiyə olunur.',
	'BbLogRetentionMaxAgeDays'       => 'Saxlama pəncərəsi (gün)',
	'BbLogRetentionMaxAgeDaysInfo'   => 'Bundan köhnə sətirlər silinir. Susmaz: 7. Adət dəyərlər: 7, 14, 30, 90.',
	'BbLogRetentionMaxRows'          => 'Maksimum sətir sayı (0 = hədd yoxdur)',
	'BbLogRetentionMaxRowsInfo'      => 'Təyin edilsə, cədvəl bu ölçünü aşdıqda ən köhnə sətirlər yaşdan asılı olmayaraq silinir. Yüksək ziyarətli saytlar üçün faydalıdır.',
	'BbLogRetentionProbability'       => 'Ehtimal məxənci (1-də N)',
	'BbLogRetentionProbabilityInfo'   => '1 sorğudan N-i köhnəlik qapısını yoxlayır. Daha yüksək = daha az məlumat bazası yükü. Susmaz: 1000.',
	'BbLogRetentionMinInterval'      => 'Təmizləmələr arasındakı minimum fasilə (saniyə)',
	'BbLogRetentionMinIntervalInfo'  => 'Təmizləmə tezliyinin aşağı həddi. Susmaz: 21600 (6 saat).',
	'BbLogRetentionLockTtl'          => 'Təmizləmə kilidinin ömür müddəti (saniyə)',
	'BbLogRetentionLockTtlInfo'      => 'Təmizləmə mutex-i nə qədər saxlanılır. Susmaz: 600 (10 dəqiqə).',

	// === misc new fields ===
	'BbDnsVerificationEnabled'  => 'DNS yoxlamasını aktivləşdir',
	'BbDnsVerificationInfo'     => 'Botların iddialarını (məsələn Googlebot) tərs DNS axtarışı ilə yoxlayır. Saxtalanmış botları tutur.',
	'BbDnsTimeoutMs'            => 'DNS axtarışının vaxt limiti (ms)',
	'BbDnsPositiveTtl'          => 'Müsbət keşin ömür müddəti (saniyə)',
	'BbDnsNegativeTtl'          => 'Mənfi keşin ömür müddəti (saniyə)',
	'BbDnsRequireForward'       => 'Geri təsdiqi tələb et (PTR + A qeydi uyğunluğu)',
	'BbDnsRequireForwardInfo'   => 'PTR saxtalanmasını tutur, lakin gecikmə əlavə edir və IPv6 FP riski yaradır.',

	'BbHeadRefererExemptPaths'  => 'HEAD üçün istisna yolları (hər sətirdə biri)',
	'BbHeadRefererExemptInfo'   => 'Referer-siz HEAD sorğusunun qanuni olduğu yollar (məsələn /api/, /wp-json/).',

	'BbAssetExtensionsLabel'    => 'Qorunacaq resurs genişlənmələri (hər sətirdə biri)',
	'BbAssetExtensionsInfo'     => 'Səhifə yükləmədən birbaşa sürüşdürülməyə nəzarət edilən fayl növləri.',

	'BbOnDemandBotIds'          => 'Yenilənəcək bot ID-ləri (boş = hamısı)',
	'BbOnDemandBotIdsInfo'      => 'Yeniləməni müəyyən botlarla məhdudlaşdırın. Bütün qeydiyyatdan keçmiş botları yeniləmək üçün boş buraxın.',
	'BbOnDemandProbability'     => 'Ehtimal məxənci (1-də N)',
	'BbOnDemandMinAge'          => 'Minimum keş yaşı (saniyə)',
	'BbOnDemandLockTtl'         => 'Kilidin ömür müddəti (saniyə)',
	'BbOnDemandCacheTtl'        => 'Keşin ömür müddəti (saniyə)',
	'BbOnDemandFeedTimeout'     => 'Axının çəkilmə vaxt limiti (saniyə)',

	'BbDynamicIpTtl'            => 'Keşin ömür müddəti (saniyə)',
	'BbDynamicIpFeeds'          => 'Yenilənəcək axınlar (hər sətirdə biri)',

	// === Time-window selector / dashboards ===
	'BbLastSeen'             => 'Son görülmə',
	'BbSeverity'             => 'Ciddilik dərəcəsi',
	'BbStatusBreakdown'      => 'Vəziyyətə görə bölgü',
	'BbBotBreakdown'         => 'Botlara görə bölgü',
	'BbTopBlocked'           => 'Ən çox bloklanan IP-lər',
	'BbGeoSummary'           => 'Coğrafi xülasə',
	'BbCountry'              => 'Ölkə',
	'BbAsn'                  => 'ASN',
	'BbVerifiedPct'          => 'Təsdiqlənmiş %',
	'BbNoData'               => 'Seçilmiş pəncərə üçün məlumat yoxdur',
	'BbCategory'             => 'Kateqoriya',
	'BbResponseTime'         => 'Cavab müddəti',
	'BbDateCol'              => 'Vaxt / IP / Vəziyyət',
	'BbSelectRow'            => 'Sətri seç',

	// === Active-filter chips ===
	'BbChipSlow'             => 'Yalnız yavaşlar',
	'BbChipDate'             => 'Tarix aralığı',
	'BbChipResolved'         => 'Həll olundu',
	'BbChipStatusCode' => 'Status kodu',
	'BbChipIp'         => 'IP',
	'BbChipUa'         => 'UA',
	'BbChipUri'        => 'URI',
	'BbChipJa3'        => 'JA3',
	'BbChipAsn'        => 'ASN',
	'BbChipCountry'    => 'Ölkə',

	// === Manage view additions ===
	'BbViewHeaders'          => 'Başlıqları göstər',
	'BbViewBody'             => 'Gövdəni göstər',
	'BbViewContentLabel'     => 'Məzmun',
	'BbViewModeFull'         => 'Tam (həmişə göstərilir)',
	'BbViewModeTeaser'       => 'Qısa (genişləndirmək üçün klikləyin)',
	'BbViewModeHidden'       => 'Gizli (tələb olduqda göstərilir)',
	'BbHide'                 => 'gizlət',
	'BbChars'                => 'simvol',

	// === Custom rules ===
	'BbCustomRules'                => 'Fərdi qaydalar',
	'BbCustomRulesLabel'           => 'Fərdi qaydalar (hər sətirdə bir JSON obyekti)',
	'BbCustomRulesInfo'            => 'Hər sətir açarı olan bir JSON obyektidir: type (ip|ua_regex|ua_contains|asn|country|header), value, action (allow|block|challenge|log) və id. Məsələn: {"type":"ua_regex","value":"/Googlebot/i","action":"log","id":"audit_googlebot"}',

	// === Body scan ===
	'BbBodyScanSkipFields'         => 'Gövdə taramasında keçiləcək sahələr',
	'BbBodyScanSkipFieldsInfo'     => 'Hər sətirdə bir sahə adı. Siyahıda göstərilən sahələr SQL/XSS gövdə yoxlaması zamanı keçilir.',

	// === Advanced filters ===
	'BbAdvancedFilters'     => 'Qabaqcıl filtrlər',
	'BbDateFrom'            => 'Başlanğıc',
	'BbDateTo'              => 'Hara',
	'BbJa3'                 => 'JA3 heşi',
	'BbSlowOnly'            => 'Yalnız yavaş sorğular (>1s)',

	// === Resolved workflow ===
	'BbResolvedActive'      => 'Yalnız aktivlər',
	'BbResolvedOnly'        => 'Yalnız həll olunanlar',
	'BbResolvedAll'         => 'Aktiv + həll olunan',
	'BbResolved'            => 'həll olundu',
	'BbActionResolve'       => 'həll et',
	'BbActionUnresolve'     => 'həll olunmağını geri qaytar',
	'BbRowResolved'         => 'Jurnal qeydi həll olundu kimi işarələndi',
	'BbRowUnresolved'       => 'Jurnal qeydinin həll olunma işarəsi silindi',

	// === Bulk actions ===
	'BbBulkDeleteSelected'      => 'Seçiləni sil',
	'BbBulkWhitelistSelected'   => 'IP-ləri ağ siyahıya sal',
	'BbBulkResolveSelected'     => 'Həll olundu kimi işarələ',
	'BbBulkUnresolveSelected'   => 'Həll olunmamaq kimi işarələ',
	'BbBulkHint'                => 'Əvvəlcə sətirləri işarələyin, sonra əməliyyata klikləyin.',
	'BbNoItemsSelected'         => 'Heç bir element seçilməyib',
	'BbBulkDeleted'             => '%1 jurnal qeydi silindi',
	'BbBulkWhitelisted'         => '%1 IP ağ siyahıya əlavə olundu',
	'BbBulkResolved'            => '%1 qeyd həll olundu kimi işarələndi',
	'BbBulkUnresolved'          => '%1 qeyd həll olunmamaq kimi işarələndi',
	'BbMarkAll'                 => 'Bu səhifədəki bütün sətirləri işarələ',
	'BbMarkNone'                => 'Bütün sətirlərdən işarəni sil',

	'BbBulkFailed'              => 'Seçilmiş sətirləri yeniləmək mümkün olmadı. Məlumat bazasını yoxlayın və ya yenidən cəhd edin.',
	'BbBulkWhitelistedNone'     => 'Heç bir yeni IP əlavə olunmadı — seçilmiş bütün IP-lər artıq ağ siyahıdaydı.',

	// === Verified badge ===
	'BbVerified'             => 'təsdiqlənmiş',
	'BbUnverified'           => 'təsdiqlənməmiş',

	// === ResultCode enum mapping (BbStatus_<code>) ===
	'BbStatus_allowed'                    => 'Sorğuya icazə verildi',
	'BbStatus_blocked.bot'                => 'Tanınmış bot bloklandı',
	'BbStatus_blocked.ai_crawler'         => 'AI sürünən bloklandı',
	'BbStatus_blocked.seo_crawler'        => 'SEO sürünən bloklandı',
	'BbStatus_blocked.malicious_ua'       => 'Zərərli User-Agent',
	'BbStatus_blocked.attack_pattern'     => 'Hücum yükü aşkarlanıldı',
	'BbStatus_blocked.dnsbl'              => 'DNSBL uyğunluğu',
	'BbStatus_blocked.httpbl'             => 'http:BL uyğunluğu',
	'BbStatus_blocked.behavioral'         => 'Davranış anomaliyası',
	'BbStatus_blocked.fingerprint'        => 'Pis barmaq izi',
	'BbStatus_blocked.rate_limit'         => 'Tələb sürəti həddi aşıldı',
	'BbStatus_blocked.custom_rule'        => 'Fərdi qayda uyğunluğu',
	'BbStatus_blocked.geoip'              => 'GeoIP bloklanması',
	'BbStatus_blocked.residential_proxy'  => 'Ev tətbiqi proksisi bloklandı',
	'BbStatus_challenge.required'         => 'Müqavimə testi tələb olunur',
	'BbStatus_challenge.failed'           => 'Müqavimə testi alındı',
	'BbStatus_error.internal'             => 'Daxili xəta',
	'BbStatus_error.configuration'        => 'Konfiqurasiya xətası',

	// === Time-window tabs ===
	'BbWindow24h' => 'Son 24 saat',
	'BbWindow7d'  => 'Son 7 gün',
	'BbWindow30d' => 'Son 30 gün',
	'BbWindowAll' => 'Bütün dövr',

	// === Preset dropdown ===
	'BbPresetMinimal'        => 'Minimal (susmaz)',
	'BbPresetFull'           => 'Tam',
	'BbPresetVerifiedOnly'   => 'Yalnız təsdiqlənmişlər',
	'BbPresetNoAi'           => 'AI-sız',
	'BbPresetNoSeo'          => 'SEO-suz',
	'BbPresetEuOnly'         => 'Yalnız AB',
	'BbPresetHumanOnly'      => 'Yalnız insanlar',
	'BbPresetCustom'         => 'Fərdi',

	// === Strictness dropdown ===
	'BbStrictnessMonitorOnly' => 'Yalnız nəzarət',
	'BbStrictnessNormal'      => 'Standart',
	'BbStrictnessStrict'      => 'Ciddi',

	// === Challenge provider dropdown ===
	'BbChallengeProviderBuiltin'   => 'Daxili (PoW)',
	'BbChallengeProviderHcaptcha'  => 'hCaptcha',
	'BbChallengeProviderRecaptcha' => 'reCAPTCHA v3',
	'BbChallengeProviderTurnstile' => 'Cloudflare Turnstile',

	// === Head Request Detection (newly translated form labels) ===
	'BbEnableHeadRequest'        => 'HEAD sorğusunun aşkarlanmasını aktivləşdir',
	'BbHeadRequireReferer'       => 'HEAD üçün Referer tələb et',
	'BbHeadFloodThreshold'       => 'Daşıq həddi (sessiya başına)',
	'BbHeadProbeThreshold'       => 'Kəşf həddi (IP başına / 5 dəq)',

	// === Asset Scraping (newly translated form labels) ===
	'BbEnableAssetScraping'        => 'Resursların sürüşdürülməsinin aşkarlanmasını aktivləşdir',
	'BbAssetNoRefererThreshold'    => 'Referer-sizlik həddi (IP başına / saat)',
	'BbAssetOnlySessionThreshold'  => 'Yalnız resurs sessiyasının həddi',
	'BbAssetPatternThreshold'      => 'Ardıcıl nümunə həddi (IP başına / 5 dəq)',

	// === Dynamic IP Ranges ===
	'BbEnableDynamicIpRanges' => 'Dinamik IP aralıqlarını aktivləşdir',

	// === On-demand IP Refresh ===
	'BbEnableOnDemandRefresh'    => 'Tələb üzrə yeniləməni aktivləşdir',
	'BbOnDemandRefreshInfo'      => 'Sorğular zamanı IP aralığı keşini yeniləyin. cron-a girişiniz yoxdursa istifadə edin.',
	'BbOnDemandBotIdsPlaceholder' => 'googlebot, gptbot, claude…',

	// === Fingerprint field labels ===
	'BbFpBadJa3'          => 'Pis JA3',
	'BbFpBadH2'           => 'Pis H2',
	'BbFpBotHeaderOrders' => 'Bot başlıq sıraları',
	'BbFpExpectedJa3'     => 'Gözlənilən JA3',

	// === Bot category list titles + hint ===
	'BbListBlocked'   => 'Bloklananlar',
	'BbListChallenge' => 'Müqavimə testi (CAPTCHA)',
	'BbListLogOnly'   => 'Yalnız jurnal (tətbiq yoxdur)',
	'BbListAllowed'   => 'Açıqça icazə verilənlər',
	'BbListHint'      => 'Bu siyahıdakı kateqoriyalar kateqoriyanın susmaz dəyərindən asılı olmayaraq əməliyyatı alır.',

	// === Bot category dropdown labels (manage filter) ===
	'BbCatSearchEngine'    => 'Axtarış sistemi',
	'BbCatAiCrawler'       => 'AI sürünən',
	'BbCatSocialCrawler'   => 'Sosial media sürünəni',
	'BbCatSeoCrawler'      => 'SEO sürünən',
	'BbCatArchiveCrawler'  => 'Arxiv sürünəni',
	'BbCatMonitoring'      => 'Nəzarət',
	'BbCatFeedReader'      => 'Axın oxucusu',
	'BbCatShoppingCrawler' => 'Alış-veriş sürünəni',
	'BbCatCloudInfra'      => 'Bulud infrastrukturu',
	'BbCatSecurityScanner' => 'Təhlükəsizlik skaneri',
	'BbCatResidentialProxy'=> 'Ev tətbiqi proksisi',
	'BbCatMalicious'       => 'Zərərli',
	'BbCatUnknown'         => 'Naməlum',

	// === Placeholders ===
	'BbJa3Placeholder' => '32 simvollu heş',

	// === Summary severity group labels ===
	'BbSevAttackPatterns' => 'Hücum nümunələri',
	'BbSevChallenges'     => 'Göndərilən müqavimə testləri',
	'BbSevPermitted'      => 'İcazə verilənlər',
	'BbSevErrors'         => 'Xətalar',

	// === Summary table column (was used but missing from set) ===
	'BbCategories' => 'Kateqoriyalar',

	'BbResultBreakdown'    => 'Nəticə bölgüsü',
	'BbBreakdownBlocked'   => 'Bloklananlar',
	'BbBreakdownMonitored' => 'Nəzarətdə olanlar',
	'BbBreakdownAllowed'   => 'İcazə verilənlər',
	'BbViewAllInLog'       => 'Jurnalda hamısını göstər',
	'BbAllowedHintVerbose' => 'İcazə verilən trafik yalnız ətraflı jurnal aktiv olduqda qeydə alınır. Nəticələri görmək üçün Ayarlarda logging_mode=verbose seçimini dəyişin.',


// Mail queue operational messages
	'tool_mailqueue' => [
		'name' => 'Poçt növbəsi',
		'title' => 'Poçt növbəsinin sağlamlığı',
	],
	'MailQueueCliHint' => 'Növbəni boşaltmaq üçün %1 əmrini cron və ya systemd ilə işə salın. Sinxron çatdırılmaya qayıtmazdan əvvəl yeni məktubların növbəyə əlavə edilməsini söndürün və yığılıb qalan məktubları çatdırın.',
	'MailQueueAsync' => 'Asinxron çatdırılma:',
	'MailQueueOldest' => 'Ən köhnə gözləyən mesaj (UTC):',
	'MailQueueWorkers' => 'İşçi proseslər',
	'MailQueueNoWorkers' => 'Heç bir işçi proses hələ işə düşməsi barədə məlumat verməyib. Yalnız növbənin dərinliyi çatdırılmanın sağlam olduğunu sübut etmir.',
	'MailQueueWorker' => 'İşçi proses',
	'MailQueueStopped' => 'Dayandı (UTC)',
	'MailQueueLastResult' => 'Son nəticə',
	'MailQueueRecent' => 'Son mesajlar',
	'MailQueueEmpty' => 'Növbə boşdur.',
	'MailQueueAttempts' => 'Cəhdlər',
	'MailQueueErrorClass' => 'Xəta sinfi',
	'MailQueueRetryNow' => 'Növbəyə qaytar',
	'MailQueueRetryDone' => 'Mesaj növbəyə qaytarıldı. İdarəetmə panelindən heç bir poçt göndərilmədi.',
	'MailQueueDeleteDone' => 'Yekun vəziyyətdəki mesajın metaməlumatları silindi.',
	'MailQueueActionFailed' => 'Mesajın vəziyyəti dəyişdiyi və ya əməliyyata icazə verilmədiyi üçün növbə əməliyyatı uğursuz oldu.',
	'MailQueueEnable' => 'Gedən poçtu növbəyə yerləşdir:',
	'MailQueueEnableInfo' => 'Gedən poçtu ziyarətçinin sorğusu zamanı göndərmək əvəzinə CLI işçi prosesi üçün saxlayın. Bu seçimi aktivləşdirməzdən əvvəl işçi prosesi işə salın.',
	'TestEmailQueued' => 'Sınaq e-poçtu növbəyə yerləşdirildi.<br>Onu çatdırmaq üçün poçt növbəsinin işçi prosesini işə salın.',
	'MassemailQueued' => 'Kütləvi e-poçt növbəyə yerləşdirildi',
	'MailQueueDigestInterval' => 'İzləmə xülasası intervalidanın saniyələrlə müddəti (0 = dərhal çatdırılma):',
];
