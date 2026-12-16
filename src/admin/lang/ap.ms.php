<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$ap_translation = [

	'CategoryArray'		=> [
		'basics'		=> 'Fungsi asas',
		'preferences'	=> 'Keutamaan',
		'content'		=> 'Kandungan',
		'users'			=> 'Pengguna',
		'maintenance'	=> 'Penyelenggaraan',
		'messages'		=> 'Mesej',
		'extension'		=> 'Sambungan',
		'database'		=> 'Pangkalan data',
	],

	// Admin panel
	'AdminPanel'				=> 'Panel Kawalan Pentadbiran',
	'RecoveryMode'				=> 'Mod Pemulihan',
	'Authorization'				=> 'Pengesahan',
	'AuthorizationTip'			=> 'Sila masukkan kata laluan pentadbiran (pastikan kuki dibenarkan dalam pelayar anda).',
	'NoRecoveryPassword'		=> 'Kata laluan pentadbiran tidak dinyatakan!',
	'NoRecoveryPasswordTip'		=> 'Nota: Ketiadaan kata laluan pentadbiran merupakan ancaman keselamatan! Masukkan hash kata laluan anda dalam fail konfigurasi dan jalankan program sekali lagi.',

	'ApDevNologinBlocked'		=> 'Akses disekat: AP_DEV_NOLOGIN diaktifkan dalam admin.php tetapi permintaan itu tidak datang daripada localhost (127.0.0.1, ::1, atau localhost). Ini adalah flag khas pembangunan dan mesti dinyahaktifkan dalam sistem sebenar. Tetapkan <code>AP_DEV_NOLOGIN = 0</code> dalam admin.php untuk memulihkan akses.',
	'ApDevNologinBlockedLog'	=> '!!! KESELAMATAN: %1 diaktifkan tetapi admin.php diakses daripada alamat bukan localhost (%2). Akses panel pentadbir telah disekat.',

	'ErrorLoadingModule'		=> 'Ralat memuatkan modul pentadbir %1: tidak wujud.',

	'ApHomePage'				=> 'Laman Utama',
	'ApHomePageTip'				=> 'Buka laman utama, anda tidak keluar daripada pentadbiran sistem',
	'ApLogOut'					=> 'Log keluar',
	'ApLogOutTip'				=> 'Keluar daripada pentadbiran sistem',

	'TimeLeft'					=> 'Masa tinggal:  %1 minit',
	'TimeLeftInfinity'			=> 'Masa tinggal:  %1 (mod pembangun)',
	'ApVersion'					=> 'versi',

	'SiteOpen'					=> 'Buka',
	'SiteOpened'				=> 'laman dibuka',
	'SiteOpenedTip'				=> 'Laman adalah terbuka',
	'SiteClose'					=> 'Tutup',
	'SiteClosed'				=> 'laman ditutup',
	'SiteClosedTip'				=> 'Laman adalah tertutup',

	'System'					=> 'Sistem',

	// Generic
	'Cancel'					=> 'Batal',
	'Add'						=> 'Tambah',
	'Edit'						=> 'Sunting',
	'Remove'					=> 'Buang',
	'Enabled'					=> 'Diaktifkan',
	'Disabled'					=> 'Dinyahaktifkan',
	'None'						=> 'tiada',
	'Mandatory'					=> 'Wajib',
	'Admin'						=> 'Pentadbir',
	'Min'						=> 'Min',
	'Max'						=> 'Maks',

	'MiscellaneousSection'		=> 'Pelbagai',
	'MainSection'				=> 'Pilihan Umum',

	'DirNotWritable'			=> 'Direktori %1 tidak boleh ditulis.',
	'FileNotWritable'			=> 'Fail %1 tidak boleh ditulis.',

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
		'name'		=> 'Asas',
		'title'		=> 'Pilihan asas',
	],

	// Config Appearance module
	'config_appearance'		=> [
		'name'		=> 'Penampilan',
		'title'		=> 'Pilihan tampilan',
	],

	// Config Email module
	'config_email'		=> [
		'name'		=> 'E-mel',
		'title'		=> 'Pilihan e-mel',
	],

	// Config Syndication module
	'config_syndication'		=> [
		'name'		=> 'Penyiaran',
		'title'		=> 'Pilihan penyiaran',
	],

	// Config Filter module
	'config_filter'		=> [
		'name'		=> 'Penapis',
		'title'		=> 'Pilihan penapis',
	],

	// Config Formatter module
	'config_formatter'		=> [
		'name'		=> 'Pemformat',
		'title'		=> 'Pilihan pemformatan',
	],

	// Config Notifications module
	'config_notifications'		=> [
		'name'		=> 'Notifikasi',
		'title'		=> 'Pilihan notifikasi',
	],

	// Config Pages module
	'config_pages'		=> [
		'name'		=> 'Halaman',
		'title'		=> 'Halaman dan parameter laman',
	],

	// Config Permissions module
	'config_permissions'		=> [
		'name'		=> 'Kebenaran',
		'title'		=> 'Pilihan kebenaran',
	],

	// Config Security module
	'config_security'		=> [
		'name'		=> 'Keselamatan',
		'title'		=> 'Pilihan subsistem keselamatan',
	],

	// Config System module
	'config_system'		=> [
		'name'		=> 'Sistem',
		'title'		=> 'Pilihan sistem',
	],

	// Config Upload module
	'config_upload'		=> [
		'name'		=> 'Muat naik',
		'title'		=> 'Pilihan lampiran',
	],

	// Deleted module
	'content_deleted'		=> [
		'name'		=> 'Dipadam',
		'title'		=> 'Kandungan yang baru dipadam',
	],

	// Menu module
	'content_menu'		=> [
		'name'		=> 'Menu',
		'title'		=> 'Tambah, sunting atau buang item menu lalai',
	],

	// DB Backup module
	'db_backup'		=> [
		'name'		=> 'Sandaran',
		'title'		=> 'Membuat sandaran data',
	],

	// DB Repair module
	'db_repair'		=> [
		'name'		=> 'Baiki',
		'title'		=> 'Baiki dan Optimumkan Pangkalan Data',
	],

	// DB Restore module
	'db_restore'		=> [
		'name'		=> 'Pulihkan',
		'title'		=> 'Memulihkan data sandaran',
	],

	// Dashboard module
	'main'		=> [
		'name'		=> 'Menu Utama',
		'title'		=> 'Pentadbiran WackoWiki',
	],

	// Inconsistencies module
	'maint_inconsistencies'		=> [
		'name'		=> 'Ketidakselarasan',
		'title'		=> 'Membaiki Ketidakselarasan Data',
	],

	// Data Synchronization module
	'maint_resync'		=> [
		'name'		=> 'Penyegerakan Data',
		'title'		=> 'Menyegerakkan data',
	],

	// Mass email module
	'massemail'		=> [
		'name'		=> 'E-mel pukal',
		'title'		=> 'E-mel pukal',
	],

	// System message module
	'messages'		=> [
		'name'		=> 'Mesej sistem',
		'title'		=> 'Mesej sistem',
	],

	// System Info module
	'system_info'		=> [
		'name'		=> 'Maklumat Sistem',
		'title'		=> 'Maklumat Sistem',
	],

	// System log module
	'system_log'		=> [
		'name'		=> 'Log Sistem',
		'title'		=> 'Log peristiwa sistem',
	],

	// Statistics module
	'system_statistics'		=> [
		'name'		=> 'Statistik',
		'title'		=> 'Papar statistik',
	],

	// Bad Behaviour module
	'tool_badbehaviour'		=> [
		'name'		=> 'Bad Behaviour',
		'title'		=> 'Bad Behaviour',
	],

	// Registration Approval module
	'user_approve'		=> [
		'name'		=> 'Lulus',
		'title'		=> 'Kelulusan pendaftaran pengguna',
	],

	// Groups module
	'user_groups'		=> [
		'name'		=> 'Kumpulan',
		'title'		=> 'Pengurusan kumpulan',
	],

	// User module
	'user_users'		=> [
		'name'		=> 'Pengguna',
		'title'		=> 'Pengurusan pengguna',
	],

	// Main module
	'MainNote'					=> 'Nota: Adalah disyorkan supaya akses ke laman disekat sementara untuk penyelenggaraan pentadbiran.',

	'PurgeSessions'				=> 'Bersihkan',
	'PurgeSessionsTip'			=> 'Bersihkan semua sesi',
	'PurgeSessionsConfirm'		=> 'Adakah anda pasti mahu membersihkan semua sesi? Ini akan log keluar semua pengguna.',
	'PurgeSessionsExplain'		=> 'Bersihkan semua sesi. Ini akan log keluar semua pengguna dengan memangkas jadual auth_token.',
	'PurgeSessionsDone'			=> 'Sesi berjaya dibersihkan.',

	// Basic settings
	'BasicSettingsInfo'			=> '',
	'BasicSettingsUpdated'		=> 'Tetapan asas dikemas kini',
	'LogBasicSettingsUpdated'	=> 'Tetapan asas dikemas kini',

	'SiteName'					=> 'Nama laman:',
	'SiteNameInfo'				=> 'Tajuk laman ini. Dipaparkan pada tajuk pelayar, pengepala tema, notifikasi e-mel dan lain-lain.',
	'SiteDesc'					=> 'Penerangan laman:',
	'SiteDescInfo'				=> 'Pelengkap kepada tajuk laman yang dipaparkan di pengepala halaman. Menerangkan dalam beberapa perkataan tentang apa yang menjadi topik laman ini.',
	'AdminName'					=> 'Pentadbir laman:',
	'AdminNameInfo'				=> 'Nama pengguna orang yang bertanggungjawab terhadap sokongan keseluruhan laman. Nama ini tidak digunakan untuk menentukan hak akses, tetapi adalah baik ia sepadan dengan nama pentadbir utama laman.',

	'LanguageSection'			=> 'Bahasa',
	'DefaultLanguage'			=> 'Bahasa lalai:',
	'DefaultLanguageInfo'		=> 'Menentukan bahasa mesej yang dipaparkan kepada tetamu tanpa pendaftaran, serta tetapan lokasi.',
	'MultiLanguage'				=> 'Sokongan berbilang bahasa:',
	'MultiLanguageInfo'			=> 'Dayakan keupayaan memilih bahasa mengikut halaman.',
	'AllowedLanguages'			=> 'Bahasa yang dibenarkan:',
	'AllowedLanguagesInfo'		=> 'Disyorkan untuk memilih hanya set bahasa yang anda mahu gunakan, jika tidak semua bahasa akan dipilih.',

	'CommentSection'			=> 'Komen',
	'AllowComments'				=> 'Benarkan komen:',
	'AllowCommentsInfo'			=> 'Dayakan komen untuk tetamu sahaja atau pengguna berdaftar sahaja, atau nyahaktifkan sepenuhnya di seluruh laman.',
	'SortingComments'			=> 'Mengisih komen:',
	'SortingCommentsInfo'		=> 'Mengubah urutan komen halaman dipaparkan, sama ada dengan komen terkini ATAU komen paling lama di atas.',
	'CommentsOffset'			=> 'Halaman komen:',
	'CommentsOffsetInfo'		=> 'Halaman komen untuk dipaparkan secara lalai',

	'ToolbarSection'			=> 'Alat Bars',
	'CommentsPanel'				=> 'Panel komen:',
	'CommentsPanelInfo'			=> 'Pemaparan lalai komen di bahagian bawah halaman.',
	'FilePanel'					=> 'Panel fail:',
	'FilePanelInfo'				=> 'Pemaparan lalai lampiran di bahagian bawah halaman.',
	'TagsPanel'					=> 'Panel tag:',
	'TagsPanelInfo'				=> 'Pemaparan lalai panel tag di bahagian bawah halaman.',

	'NavigationSection'			=> 'Navigasi',
	'ShowPermalink'				=> 'Tunjukkan pautan kekal:',
	'ShowPermalinkInfo'			=> 'Pemaparan lalai pautan kekal untuk versi semasa halaman.',
	'TocPanel'					=> 'Panel isi kandungan:',
	'TocPanelInfo'				=> 'Panel isi kandungan lalai bagi sesebuah halaman (mungkin memerlukan sokongan dalam templat).',
	'SectionsPanel'				=> 'Panel bahagian:',
	'SectionsPanelInfo'			=> 'Secara lalai, paparkan panel halaman bersebelahan (memerlukan sokongan dalam templat).',
	'DisplayingSections'		=> 'Memaparkan bahagian:',
	'DisplayingSectionsInfo'	=> 'Apabila pilihan sebelum ini ditetapkan, sama ada memaparkan hanya subhalaman halaman (<em>bawah</em>), hanya jiran (<em>atas</em>), kedua-duanya, atau lain (<em>pokok</em>).',
	'MenuItems'					=> 'Item menu:',
	'MenuItemsInfo'				=> 'Bilangan lalai item menu yang ditunjukkan (mungkin memerlukan sokongan dalam templat).',

	'HandlerSection'			=> 'Penang Kendali',
	'HideRevisions'				=> 'Sembunyikan versi:',
	'HideRevisionsInfo'			=> 'Paparan lalai versi halaman.',
	'AttachmentHandler'			=> 'Dayakan penang lampiran:',
	'AttachmentHandlerInfo'		=> 'Membolehkan paparan penang lampiran.',
	'SourceHandler'				=> 'Dayakan penang sumber:',
	'SourceHandlerInfo'			=> 'Membolehkan paparan penang sumber.',
	'ExportHandler'				=> 'Dayakan penang eksport XML:',
	'ExportHandlerInfo'			=> 'Membolehkan paparan penang eksport XML.',

	'DiffModeSection'			=> 'Mod Perbezaan',
	'DefaultDiffModeSetting'	=> 'Mod perbezaan lalai:',
	'DefaultDiffModeSettingInfo'=> 'Mod perbezaan yang telah dipilih terlebih dahulu.',
	'AllowedDiffMode'			=> 'Mod perbezaan yang dibenarkan:',
	'AllowedDiffModeInfo'		=> 'Disyorkan untuk memilih hanya set mod perbezaan yang anda mahu gunakan, jika tidak semua mod perbezaan akan dipilih.',
	'NotifyDiffMode'			=> 'Mod perbezaan notifikasi:',
	'NotifyDiffModeInfo'		=> 'Mod perbezaan yang digunakan untuk notifikasi dalam badan e-mel.',

	'EditingSection'			=> 'Penyuntingan',
	'EditSummary'				=> 'Ringkasan suntingan:',
	'EditSummaryInfo'			=> 'Memaparkan ringkasan perubahan dalam mod sunting.',
	'MinorEdit'					=> 'Suntingan kecil:',
	'MinorEditInfo'				=> 'Membolehkan pilihan suntingan kecil dalam mod sunting.',
	'SectionEdit'				=> 'Suntingan bahagian:',
	'SectionEditInfo'			=> 'Membolehkan menyunting hanya satu bahagian halaman.',
	'ReviewSettings'			=> 'Semakan:',
	'ReviewSettingsInfo'		=> 'Membolehkan pilihan semakan dalam mod sunting.',
	'PublishAnonymously'		=> 'Benarkan penerbitan tanpa nama:',
	'PublishAnonymouslyInfo'	=> 'Benarkan pengguna menerbitkan tanpa nama (untuk menyembunyikan nama).',

	'DefaultRenameRedirect'		=> 'Apabila menukar nama, cipta pengalihan:',
	'DefaultRenameRedirectInfo'	=> 'Secara lalai, menawarkan untuk menetapkan pengalihan ke alamat lama halaman yang sedang dinamakan semula.',
	'StoreDeletedPages'			=> 'Simpan halaman yang dipadam:',
	'StoreDeletedPagesInfo'		=> 'Apabila anda memadam halaman, komen atau fail, simpan ia dalam bahagian khas, di mana ia akan tersedia untuk semakan dan pemulihan bagi tempoh masa tertentu (seperti yang diterangkan di bawah).',
	'KeepDeletedTime'			=> 'Masa simpan halaman yang dipadam:',
	'KeepDeletedTimeInfo'		=> 'Tempoh masa dalam hari. Ia hanya berogi dengan pilihan sebelumnya. Gunakan sifar untuk memastikan entiti tidak pernah dipadam (dalam kes ini pentadbir boleh mengosongkan "kereta" secara manual).',
	'PagesPurgeTime'			=> 'Masa simpan versi halaman:',
	'PagesPurgeTimeInfo'		=> 'Memadam secara automatik versi lama dalam bilangan hari yang diberi. Jika anda memasukkan sifar, versi lama tidak akan dibuang.',
	'EnableReferrers'			=> 'Dayakan rujukan:',
	'EnableReferrersInfo'		=> 'Membolehkan penciptaan dan pemaparan rujukan luar.',
	'ReferrersPurgeTime'		=> 'Masa simpan rujukan:',
	'ReferrersPurgeTimeInfo'	=> 'Simpan sejarah halaman luar yang merujuk tidak lebih lama daripada bilangan hari yang diberi. Gunakan sifar untuk memastikan rujukan tidak pernah dipadam (tetapi bagi laman yang kerap dilawati, ini boleh menyebabkan pangkalan data melimpah).',
	'EnableCounters'			=> 'Pengira lawatan:',
	'EnableCountersInfo'		=> 'Membolehkan pengira lawatan setiap halaman dan membolehkan pemaparan statistik ringkas. Lawatan oleh pemilik halaman tidak dikira.',

	// Syndication settings
	'SyndicationSettingsInfo'		=> 'Kawal tetapan penyiaran web lalai untuk laman anda.',
	'SyndicationSettingsUpdated'	=> 'Pilihan penyiaran dikemas kini.',

	'FeedsSection'				=> 'Feed',
	'EnableFeeds'				=> 'Dayakan feed:',
	'EnableFeedsInfo'			=> 'Menghidupkan atau mematikan feed RSS untuk keseluruhan wiki.',
	'XmlChangeLink'				=> 'Mod pautan feed perubahan:',
	'XmlChangeLinkInfo'			=> 'Menentukan ke mana item feed Perubahan XML berpaut.',
	'XmlChangeLinkMode'			=> [
		'1'		=> 'paparan perbezaan',
		'2'		=> 'halaman yang disunting',
		'3'		=> 'senarai versi',
		'4'		=> 'halaman semasa',
	],

	'XmlSitemap'				=> 'Peta laman XML:',
	'XmlSitemapInfo'			=> 'Mencipta fail XML bernama %1 di dalam folder xml. Anda boleh menambah laluan peta laman itu dalam fail robots.txt di direktori akar anda seperti berikut:',
	'XmlSitemapGz'				=> 'Mampatan peta laman XML:',
	'XmlSitemapGzInfo'			=> 'Jika anda mahu, anda boleh memampatkan fail teks peta laman anda menggunakan gzip untuk mengurangkan keperluan jalur lebar.',
	'XmlSitemapTime'			=> 'Masa penjanaan peta laman XML:',
	'XmlSitemapTimeInfo'		=> 'Menjana peta laman hanya sekali dalam bilangan hari yang diberi. Tetapkan kepada sifar untuk menjana pada setiap perubahan halaman.',

	'SearchSection'				=> 'Carian',
	'OpenSearch'				=> 'OpenSearch:',
	'OpenSearchInfo'			=> 'Mencipta fail penerangan OpenSearch dalam folder XML dan mendayakan Penemuan automatik plugin carian dalam pengepala HTML.',
	'SearchEngineVisibility'	=> 'Halang enjin carian (keterlihatan enjin carian):',
	'SearchEngineVisibilityInfo'=> 'Halang enjin carian, tetapi benarkan pelawat biasa. Mengatasi tetapan halaman. <br>Menggalakkan enjin carian daripada mengindeks laman ini. Terapung kepada enjin carian untuk menghormati permintaan ini.',



	// Appearance settings
	'AppearanceSettingsInfo'	=> 'Kawal tetapan pemaparan lalai untuk laman anda.',
	'AppearanceSettingsUpdated'	=> 'Pilihan tampilan dikemas kini.',

	'LogoOff'					=> 'Mati',
	'LogoOnly'					=> 'logo',
	'LogoAndTitle'				=> 'logo dan tajuk',

	'LogoSection'				=> 'Logo',
	'SiteLogo'					=> 'Logo laman:',
	'SiteLogoInfo'				=> 'Logo anda biasanya akan muncul di sudut kiri atas aplikasi. Saiz maksimum ialah 2 MiB. Dimensi optimum ialah 255 piksel lebar dan 55 piksel tinggi.',
	'LogoDimensions'			=> 'Dimensi logo:',
	'LogoDimensionsInfo'		=> 'Lebar dan tinggi logo yang dipaparkan.',
	'LogoDisplayMode'			=> 'Mod paparan logo:',
	'LogoDisplayModeInfo'		=> 'Menentukan rupa logo. Lalainya ialah mati.',

	'FaviconSection'			=> 'Favicon',
	'SiteFavicon'				=> 'Favicon laman:',
	'SiteFaviconInfo'			=> 'Ikon pintasan anda, atau favicon, dipaparkan dalam bar alamat, tab dan penanda buku kebanyakan pelayar. Ini akan menggantikan favicon tema anda.',
	'SiteFaviconTooBig'			=> 'Favicon lebih besar daripada 64 × 64 px.',
	'ThemeColor'				=> 'Warna tema untuk bar alamat:',
	'ThemeColorInfo'			=> 'Pelayar akan menetapkan warna bar alamat setiap halaman mengikut warna CSS yang diberikan.',
	'ColorScheme'				=> 'Skema warna:',
	'ColorSchemeInfo'			=> 'Skema warna wiki. Tetamu dan pengguna baharu melihat skema ini; pengguna berdaftar boleh mengubahnya dalam tetapan mereka.',
	'ColorSchemeAuto'			=> 'Automatik (sistem)',
	'ColorSchemeLight'			=> 'Cerah',
	'ColorSchemeDark'			=> 'Gelap',

	'LayoutSection'				=> 'Susun atur',
	'Theme'						=> 'Tema:',
	'ThemeInfo'					=> 'Reka bentuk templat yang digunakan laman secara lalai.',
	'ResetUserTheme'			=> 'Set semula semua tema pengguna:',
	'ResetUserThemeInfo'		=> 'Menyetus semula semua tema pengguna. Amaran: Tindakan ini akan mengembalikan semua tema yang dipilih pengguna kepada tema lalai global.',
	'SetBackUserTheme'			=> 'Kembalikan semua tema pengguna kepada tema %1.',
	'ThemesAllowed'				=> 'Tema yang dibenarkan:',
	'ThemesAllowedInfo'			=> 'Pilih tema yang dibenarkan, yang boleh dipilih pengguna; jika tidak, semua tema yang ada dibenarkan.',
	'ThemesPerPage'				=> 'Tema setiap halaman:',
	'ThemesPerPageInfo'			=> 'Benarkan tema mengikut halaman, yang boleh dipilih oleh pemilik halaman melalui sifat halaman.',


	'StickyRails'				=> 'Panel sisi melekat:',
	'StickyRailsInfo'			=> 'Lalai laman bagi pokok halaman di kiri dan isi kandungan di kanan. Pengguna yang log masuk boleh mengubahnya di Tetapan pengguna → Navigasi.',

	'StickyRailMode'			=> 'Mod susun atur panel:',
	'StickyRailModeInfo'		=> 'Cara panel berada berbanding lajur kandungan utama.',
	'StickyRailModeAuto'		=> 'Automatik',
	'StickyRailModeOutside'		=> 'Di luar',
	'StickyRailModeInside'		=> 'Di dalam',

	'StickyRailWidth'			=> 'Lebar panel:',
	'StickyRailWidthInfo'		=> 'Lebar setiap panel sisi dalam piksel (seluruh laman; tidak boleh diubah setiap pengguna).',

	'StickyToc'					=> 'Isi kandungan:',
	'StickyTocInfo'				=> 'Lalai bagi isi kandungan melekat di sebelah kanan.',
	'StickyTocEnable'			=> 'Dayakan secara lalai',
	'StickyTocComments'			=> 'Sertakan tajuk daripada komen',
	'StickyTocNeighbours'		=> 'Jiran yang kelihatan:',
	'StickyTocNeighboursTip'	=> '(0 = tunjukkan semua)',
	'StickyTocMin'				=> 'Bilangan minimum tajuk sebelum dipaparkan:',

	'StickyTree'				=> 'Pokok halaman:',
	'StickyTreeInfo'			=> 'Lalai bagi pokok jiran melekat di sebelah kiri.',
	'StickyTreeEnable'			=> 'Dayakan secara lalai',
	'StickyTreeParent'			=> 'Tunjukkan halaman induk',
	'StickyTreeSiblings'		=> 'Tunjukkan halaman saudara',
	'StickyTreeChildren'		=> 'Tunjukkan halaman anak',
	'StickyTreeAncestors'		=> 'Tunjukkan laluan nenek moyang',
	'StickyTreeDepth'			=> 'Kedalaman anak:',

	// System settings
	'SystemSettingsInfo'		=> 'Kumpulan parameter yang bertanggungjawab untuk menala halus laman. Jangan ubah melainkan anda yakin tentang tindakan mereka.',
	'SystemSettingsUpdated'		=> 'Pilihan sistem dikemas kini',

	'DebugModeSection'			=> 'Mod Nyahpepijat',
	'DebugMode'					=> 'Mod nyahpepijat:',
	'DebugModeInfo'				=> 'Mengekstrak dan mengeluarkan data telemetri tentang masa pelaksanaan aplikasi. Perhatian: Mod butiran penuh memerlukan lebih banyak memori yang diperuntukkan, terutamanya bagi operasi yang banyak menggunakan sumber, seperti sandaran dan pemulihan pangkalan data.',
	'DebugModes'	=> [
		'0'		=> 'nyahpepijat dimatikan',
		'1'		=> 'hanya jumlah masa pelaksanaan',
		'2'		=> 'masa penuh',
		'3'		=> 'butiran penuh (DBMS, cache dan lain-lain)',
	],
	'DebugSqlThreshold'			=> 'Ambang prestasi RDBMS:',
	'DebugSqlThresholdInfo'		=> 'Dalam mod nyahpepijat terperinci, laporkan hanya pertanyaan yang mengambil masa lebih lama daripada bilangan saat yang dinyatakan.',
	'DebugAdminOnly'			=> 'Diagnosis tertutup:',
	'DebugAdminOnlyInfo'		=> 'Tunjukkan data nyahpepijat program (dan DBMS) hanya kepada pentadbir.',

	'CachingSection'			=> 'Pilihan Cache',
	'Cache'						=> 'Cache halaman yang dipaparkan:',
	'CacheInfo'					=> 'Simpan halaman yang dipaparkan dalam cache tempatan untuk mempercepat permulaan seterusnya. Sah hanya untuk pelawat tidak berdaftar.',
	'CacheTtl'					=> 'Masa hidup untuk halaman yang di-cache:',
	'CacheTtlInfo'				=> 'Cache halaman tidak lebih daripada bilangan saat yang dinyatakan.',
	'CacheSql'					=> 'Cache pertanyaan DBMS:',
	'CacheSqlInfo'				=> 'Menyelenggara cache tempatan bagi hasil pertanyaan SQL tertentu yang berkaitan dengan sumber.',
	'CacheSqlTtl'				=> 'Masa hidup untuk pertanyaan SQL yang di-cache:',
	'CacheSqlTtlInfo'			=> 'Cache hasil pertanyaan SQL tidak lebih daripada bilangan saat yang dinyatakan. Nilai lebih besar daripada 1200 tidak disyorkan.',

	'LogSection'				=> 'Pilihan Log',
	'LogLevelUsage'				=> 'Gunakan log:',
	'LogLevelUsageInfo'			=> 'Keutamaan minimum peristiwa yang direkodkan dalam log.',
	'LogThresholds'	=> [
		'0'		=> 'jangan simpan jurnal',
		'1'		=> 'hanya aras kritikal',
		'2'		=> 'dari aras tertinggi',
		'3'		=> 'dari aras tinggi',
		'4'		=> 'secara purata',
		'5'		=> 'dari aras rendah',
		'6'		=> 'aras minimum',
		'7'		=> 'rekod semua',
	],
	'LogDefaultShow'			=> 'Mod paparan log:',
	'LogDefaultShowInfo'		=> 'Peristiwa keutamaan minimum yang dipaparkan dalam log secara lalai.',
	'LogModes'	=> [
		'1'		=> 'hanya aras kritikal',
		'2'		=> 'dari aras tertinggi',
		'3'		=> 'dari aras tinggi',
		'4'		=> 'yang purata',
		'5'		=> 'dari aras rendah',
		'6'		=> 'dari aras minimum',
		'7'		=> 'tunjukkan semua',
	],
	'LogPurgeTime'				=> 'Masa simpan Log:',
	'LogPurgeTimeInfo'			=> 'Buang log peristiwa selepas bilangan hari yang dinyatakan.',

	'PrivacySection'			=> 'Privasi',
	'AnonymizeIp'				=> 'Samarkan alamat IP pengguna:',
	'AnonymizeIpInfo'			=> 'Samarkan alamat IP di mana-mana ia terpakai (contoh halaman, versi atau rujukan).',

	'ReverseProxySection'		=> 'Proksi Songsangan',
	'ReverseProxy'				=> 'Guna proksi songsangan:',
	'ReverseProxyInfo'			=> 'Dayakan pilihan ini untuk menentukan alamat IP klien jauh yang betul dengan memeriksa maklumat yang disimpan dalam pengepala X-Forwarded-For. Pengepala X-Forwarded-For ialah mekanisme standard untuk mengenal pasti sistem klien yang menyambung melalui pelayan proksi songsangan, seperti Squid atau Pound. Pelayan proksi songsangan lazimnya digunakan untuk meningkatkan prestasi laman yang sibuk dilawati dan mungkin juga membawa manfaat cache laman, keselamatan atau kerahasiaan. Jika pemasangan WackoWiki ini operate di sebalik proksi songsangan, pilihan ini hendaklah diaktifkan supaya maklumat alamat IP yang betul direkodkan dalam sistem pengurusan sesi, log, statistik dan pengurusan akses WackoWiki; jika anda tidak pasti tentang pilihan ini, anda tiada proksi songsangan, atau WackoWiki operate dalam persekitaran hos bersama, pilihan ini hendaklah kekal dinyahaktifkan.',
	'ReverseProxyHeader'		=> 'Pengepala proksi songsangan:',
	'ReverseProxyHeaderInfo'	=> "Tetapkan nilai ini jika pelayan proksi anda menghantar IP klien dalam satu pengepala\n									selain X-Forwarded-For. Pengepala \"X-Forwarded-For\" ialah senarai alamat IP yang dipisahkan dengan koma;\n									hanya yang terakhir (di sebelah kiri) akan digunakan.",
	'ReverseProxyAddresses'		=> 'reverse_proxy menerima tatasusunan alamat IP:',
	'ReverseProxyAddressesInfo'	=> "Setiap elemen tatasusunan ini ialah alamat IP mana-mana proksi songsangan anda.\n									Jika menggunakan tatasusunan ini, WackoWiki akan mempercayai maklumat yang disimpan\n									dalam pengepala X-Forwarded-For hanya jika alamat IP jarak jauh adalah salah satu daripada\n									antara berikut, iaitu, permintaan sampai ke pelayan web dari salah satu proksi songsangan anda.\n									Jika tidak, klien itu boleh menyambung terus ke pelayan web anda\n									dengan memalsukan pengepala X-Forwarded-For.",

	'SessionSection'				=> 'Pengurusan Sesi',
	'SessionStorage'				=> 'Storan sesi:',
	'SessionStorageInfo'			=> 'Pilihan ini menentukan di mana data sesi disimpan. Secara lalai, storan sesi fail atau pangkalan data dipilih.',
	'SessionModes'	=> [
		'1'		=> 'Fail',
		'2'		=> 'Pangkalan data',
	],
	'SessionNotice'					=> 'Notis penamatan sesi:',
	'SessionNoticeInfo'				=> 'Menunjukkan sebab penamatan sesi.',
	'LoginNotice'					=> 'Notis log masuk:',
	'LoginNoticeInfo'				=> 'Memaparkan notis log masuk.',

	'RewriteMode'					=> 'Guna <code>mod_rewrite</code>:',
	'RewriteModeInfo'				=> "Jika pelayan web anda menyokong ciri ini, dayakan untuk \"mencantikkan\" URL halaman.<br>\n										<span class=\"cite\">Nilai ini mungkin ditulis ganti oleh kelas Settings semasa larian, tanpa mengira sama ada ia dimatikan atau tidak, jika HTTP_MOD_REWRITE dihidupkan.",

	// Permissions settings
	'PermissionsSettingsInfo'		=> 'Parameter yang bertanggungjawab untuk kawalan akses dan kebenaran.',
	'PermissionsSettingsUpdated'	=> 'Pilihan kebenaran dikemas kini',

	'PermissionsSection'		=> 'Hak dan Keistimewaan',
	'ReadRights'				=> 'Hak baca lalai:',
	'ReadRightsInfo'			=> 'Lalai yang diberikan kepada halaman akar yang dicipta, serta halaman yang tidak boleh mempunyai ACL induk.',
	'WriteRights'				=> 'Hak tulis lalai:',
	'WriteRightsInfo'			=> 'Lalai yang diberikan kepada halaman akar yang dicipta, serta halaman yang tidak boleh mempunyai ACL induk.',
	'CommentRights'				=> 'Hak komen lalai:',
	'CommentRightsInfo'			=> 'Lalai yang diberikan kepada halaman akar yang dicipta, serta halaman yang tidak boleh mempunyai ACL induk.',
	'CreateRights'				=> 'Hak cipta subhalaman lalai:',
	'CreateRightsInfo'			=> 'Lalai yang diberikan kepada subhalaman yang dicipta.',
	'UploadRights'				=> 'Hak muat naik lalai:',
	'UploadRightsInfo'			=> 'Hak muat naik lalai.',
	'RenameRights'				=> 'Hak tukar nama global:',
	'RenameRightsInfo'			=> 'Senarai kebenaran untuk bebas menukar nama (memindahkan) halaman.',

	'LockAcl'					=> 'Kunci semua ACL kepada baca sahaja:',
	'LockAclInfo'				=> '<span class="cite">Menulis ganti tetapan ACL untuk semua halaman kepada baca sahaja.</span><br>Ini mungkin berguna jika sesuatu projek telah siap, anda mahu menutup penyuntingan bagi tempoh masa tertentu atas sebab keselamatan, atau sebagai tindakan kecemasan terhadap eksploitasi atau kerentanan.',
	'HideLocked'				=> 'Sembunyikan halaman yang tidak boleh diakses:',
	'HideLockedInfo'			=> 'Jika pengguna tiada kebenaran untuk membaca halaman, sembunyikan ia dalam senarai halaman yang berbeza (namun pautan yang diletakkan dalam teks akan kelihatan).',
	'RemoveOnlyAdmins'			=> 'Hanya pentadbir boleh memadam halaman:',
	'RemoveOnlyAdminsInfo'		=> 'Tolak semua orang kecuali pentadbir daripada keupayaan memadam halaman. Had pertama terpakai kepada pemilik halaman biasa.',
	'OwnersRemoveComments'		=> 'Pemilik halaman boleh memadam komen:',
	'OwnersRemoveCommentsInfo'	=> 'Benarkan pemilik halaman memoderasi komen pada halaman mereka.',
	'OwnersEditCategories'		=> 'Pemilik boleh menyunting kategori halaman:',
	'OwnersEditCategoriesInfo'	=> 'Benarkan pemilik mengubah senarai kategori halaman laman anda (tambah perkataan, padam perkataan) yang ditetapkan kepada sesebuah halaman.',
	'TermHumanModeration'		=> 'Tamat tempoh moderasi manusia:',
	'TermHumanModerationInfo'	=> 'Moderator hanya boleh menyunting komen jika ia dicipta tidak lebih daripada bilangan hari ini yang lalu (sekatan ini tidak terpakai pada komen terakhir dalam lohateny).',

	'UserCanDeleteAccount'		=> 'Benarkan pengguna memadam akaun mereka',

	// Security settings
	'SecuritySettingsInfo'		=> 'Parameter yang bertanggungjawab untuk keselamatan keseluruhan platform, sekatan keselamatan dan subsistem keselamatan tambahan.',
	'SecuritySettingsUpdated'	=> 'Pilihan keselamatan dikemas kini',

	'AllowRegistration'			=> 'Daftar dalam talian:',
	'AllowRegistrationInfo'		=> 'Buka pendaftaran pengguna. Menyahaktifkan pilihan ini akan menghalang pendaftaran percumaian, namun pentadbir laman masih boleh mendaftarkan pengguna.',
	'ApproveNewUser'			=> 'Lulus pengguna baharu:',
	'ApproveNewUserInfo'		=> 'Membolehkan pentadbir meluluskan pengguna selepas mereka mendaftar. Hanya pengguna yang diluluskan akan dibenarkan log masuk ke laman.',
	'PersistentCookies'			=> 'Kuki kekal:',
	'PersistentCookiesInfo'		=> 'Benarkan kuki kekal.',
	'DisableWikiName'			=> 'Nyahaktifkan WikiName:',
	'DisableWikiNameInfo'		=> 'Nyahaktifkan penggunaan wajib WikiName bagi pengguna. Membolehkan pendaftaran pengguna dengan nama gelaran tradisional dan bukannya nama berformat CamelCase yang dipaksa (contoh NameSurname).',
	'UsernameLength'			=> 'Panjang nama pengguna:',
	'UsernameLengthInfo'		=> 'Bilangan minimum dan maksimum aksara dalam nama pengguna.',

	'EmailSection'				=> 'E-mel',
	'AllowEmailReuse'			=> 'Benarkan penggunaan semula alamat e-mel:',
	'AllowEmailReuseInfo'		=> 'Pengguna yang berbeza boleh mendaftar dengan alamat e-mel yang sama.',
	'EmailConfirmation'			=> 'Tetapkan pengesahan e-mel:',
	'EmailConfirmationInfo'		=> 'Memerlukan pengguna mengesahkan alamat e-mel mereka sebelum mereka boleh log masuk.',
	'AllowedEmailDomains'		=> 'Domain e-mel yang dibenarkan:',
	'AllowedEmailDomainsInfo'	=> 'Domain e-mel yang dipisahkan dengan koma, contohnya <code>example.com, local.lan</code> dan lain-lain. Jika tidak dinyatakan, semua domain e-mel dibenarkan.',
	'ForbiddenEmailDomains'		=> 'Domain e-mel yang dilarang:',
	'ForbiddenEmailDomainsInfo'	=> 'Domain e-mel yang dilarang dan dipisahkan dengan koma, contohnya <code>example.com, local.lan</code> dan lain-lain. Berkuat kuasa hanya jika senarai domain e-mel yang dibenarkan kosong.',

	'CaptchaSection'			=> 'CAPTCHA',
	'EnableCaptcha'				=> 'Dayakan captcha:',
	'EnableCaptchaInfo'			=> 'Jika diaktifkan, captcha akan dipaparkan dalam kes berikut, atau jika ambang keselamatan dicapai.',
	'CaptchaComment'			=> 'Komen baharu:',
	'CaptchaCommentInfo'		=> 'Sebagai perlindungan daripada spam, pengguna tidak berdaftar mesti melengkapkan captcha sebelum komen dihantar.',
	'CaptchaPage'				=> 'Halaman baharu:',
	'CaptchaPageInfo'			=> 'Sebagai perlindungan daripada spam, pengguna tidak berdaftar mesti melengkapkan captcha sebelum mencipta halaman baharu.',
	'CaptchaEdit'				=> 'Sunting halaman:',
	'CaptchaEditInfo'			=> 'Sebagai perlindungan daripada spam, pengguna tidak berdaftar mesti melengkapkan captcha sebelum menyunting halaman.',
	'CaptchaRegistration'		=> 'Pendaftaran:',
	'CaptchaRegistrationInfo'	=> 'Sebagai perlindungan daripada spam, pengguna tidak berdaftar mesti melengkapkan captcha sebelum mendaftar.',

	'TlsSection'				=> 'Tetapan TLS',
	'TlsConnection'				=> 'Sambungan TLS:',
	'TlsConnectionInfo'			=> 'Gunakan sambungan selamat TLS. <span class="cite">Aktifkan sijil TLS yang diperlukan dan telah dipasang pada pelayan, jika tidak anda akan kehilangan akses ke panel pentadbir!</span><br>Ia juga menentukan sama ada Bendera Secure bagi Cookie ditetapkan: Bendera <code>secure</code> menentukan sama ada kuki hanya boleh dihantar melalui sambungan selamat.',
	'TlsImplicit'				=> 'TLS wajib:',
	'TlsImplicitInfo'			=> 'Paksa klien menyambung semula daripada HTTP kepada HTTPS. Dengan pilihan dinyahaktifkan, klien boleh melayari laman melalui saluran HTTP terbuka.',

	'HttpSecurityHeaders'		=> 'Pengepala Keselamatan HTTP',
	'EnableSecurityHeaders'		=> 'Dayakan pengepala keselamatan:',
	'EnableSecurityHeadersinfo'	=> 'Tetapkan pengepala keselamatan (pemecahan bingkai, perlindungan klikjacking/XSS/CSRF). <br>CSP mungkin menyebabkan masalah dalam sesetengah keadaan (cth. semasa pembangunan), atau apabila menggunakan pemalam yang bergantung pada sumber luaran seperti imej atau skrip. <br>Menyahaktifkan dasar keselamatan kandungan ialah risiko keselamatan!',
	'Csp'						=> 'Dasar keselamatan kandungan (CSP):',
	'CspInfo'					=> 'Mengkonfigurasi CSP melibatkan menentukan dasar yang anda mahu kuatkuasakan, kemudian mengkonfigurasi dan menggunakan Content-Security-Policy untuk menetapkan dasar anda.',
	'PolicyModes'	=> [
		'0'		=> 'dinyahaktifkan',
		'1'		=> 'ketat',
		'2'		=> 'tersuai',
	],
	'PermissionsPolicy'			=> 'Dasar kebenaran:',
	'PermissionsPolicyInfo'		=> 'Pengepala HTTP Permissions-Policy menyediakan mechanism untuk mendayakan atau menyahaktifkan secara eksplisit pelbagai ciri pelayar yang berkuasa.',
	'ReferrerPolicy'			=> 'Dasar perujuk:',
	'ReferrerPolicyInfo'		=> 'Pengepala HTTP Referrer-Policy mengawal maklumat perujuk yang dihantar dalam pengepala Referer yang sepatutnya dimasukkan ke dalam maklum balas.',
	'ReferrerPolicyModes'	=> [
		'0'		=> '[off]',
		'1'		=> 'no-referrer',
		'2'		=> 'no-referrer-when-downgrade',
		'3'		=> 'same-origin',
		'4'		=> 'origin',
		'5'		=> 'strict-origin',
		'6'		=> 'origin-when-cross-origin',
		'7'		=> 'strict-origin-when-cross-origin',
		'8'		=> 'unsafe-url'
	],

	'UserPasswordSection'		=> 'Kekalan Kata Laluan Pengguna',
	'PwdMinChars'				=> 'Panjang minimum kata laluan:',
	'PwdMinCharsInfo'			=> 'Kata laluan yang lebih panjang semestinya lebih selamat daripada kata laluan yang lebih pendek (cth. 12 hingga 16 aksara).<br>Penggunaan frasa laluan dan bukan kata laluan adalah digalakkan.',
	'AdminPwdMinChars'			=> 'Panjang minimum kata laluan pentadbir:',
	'AdminPwdMinCharsInfo'		=> 'Kata laluan yang lebih panjang semestinya lebih selamat daripada kata laluan yang lebih pendek (cth. 15 hingga 20 aksara).<br>Penggunaan frasa laluan dan bukan kata laluan adalah digalakkan.',
	'PwdCharComplexity'			=> 'Kerumusan kata laluan yang diperlukan:',
	'PwdCharClasses'	=> [
		'0'		=> 'tidak diuji',
		'1'		=> 'mana-mana huruf + nombor',
		'2'		=> 'huruf besar dan huruf kecil + nombor',
		'3'		=> 'huruf besar dan huruf kecil + nombor + aksara khas',
	],
	'PwdUnlikeLogin'			=> 'Kerumusan tambahan:',
	'PwdUnlikes'	=> [
		'0'		=> 'tidak diuji',
		'1'		=> 'kata laluan tidak sama dengan log masuk',
		'2'		=> 'kata laluan tidak mengandungi nama pengguna',
	],

	'LoginSection'				=> 'Log Masuk',
	'MaxLoginAttempts'			=> 'Bilangan maksimum cubaan log masuk bagi setiap nama pengguna:',
	'MaxLoginAttemptsInfo'		=> 'Bilangan cubaan log masuk yang dibenarkan bagi satu akaun sebelum tugas anti-spambot dicetuskan. Masukkan 0 untuk menghalang tugas anti-spambot dicetuskan bagi akaun pengguna yang berbeza.',
	'IpLoginLimitMax'			=> 'Bilangan maksimum cubaan log masuk bagi setiap alamat IP:',
	'IpLoginLimitMaxInfo'		=> 'Ambang cubaan log masuk yang dibenarkan daripada satu alamat IP sebelum tugas anti-spambot dicetuskan. Masukkan 0 untuk menghalang tugas anti-spambot dicetuskan oleh alamat IP.',

	'FormsSection'				=> 'Borang',
	'FormTokenTime'				=> 'Masa maksimum untuk menghantar borang:',
	'FormTokenTimeInfo'			=> 'Masa yang diberi untuk menghantar borang (dalam saat).<br> Nota bahawa borang mungkin menjadi tidak sah jika sesi tamat tempoh, tanpa mengira tetapan ini.',

	'SessionLength'				=> 'Tamat tempoh kuki sesi:',
	'SessionLengthInfo'			=> 'Jangka hayat kuki sesi pengguna secara lalai (dalam hari).',
	'CommentDelay'				=> 'Anti-limpahan untuk komen:',
	'CommentDelayInfo'			=> 'Kelewatan minimum antara penerbitan komen pengguna baharu (dalam saat).',
	'IntercomDelay'				=> 'Anti-limpahan untuk komunikasi peribadi:',
	'IntercomDelayInfo'			=> 'Kelewatan minimum antara menghantar mesej peribadi (dalam saat).',
	'RegistrationDelay'			=> 'Ambang masa untuk pendaftaran:',
	'RegistrationDelayInfo'		=> 'Ambang masa minimum untuk mengisi borang pendaftaran bagi membezakan bot daripada manusia (dalam saat).',

	// Formatter settings
	'FormatterSettingsInfo'		=> 'Kumpulan parameter yang bertanggungjawab untuk menala halus laman. Jangan ubah melainkan anda yakin tentang tindakan mereka.',
	'FormatterSettingsUpdated'	=> 'Tetapan pemformatan dikemas kini',

	'TextHandlerSection'		=> 'Penang Teks:',
	'Typografica'				=> 'Pemeriksa ejaan tipografi:',
	'TypograficaInfo'			=> 'Menyahaktifkan pilihan ini akan mempercepat proses menambah komen dan menyimpan halaman.',
	'Paragrafica'				=> 'Tanda Peragrafika:',
	'ParagraficaInfo'			=> 'Sama seperti pilihan sebelumnya, tetapi akan menyebabkan penyahaktifan isi kandungan automatik yang tidak berfungsi (<code>{{toc}}</code>).',
	'AllowRawhtml'				=> 'Sokongan HTML global:',
	'AllowRawhtmlInfo'			=> 'Pilihan ini berpotensi tidak selamat untuk laman terbuka.',
	'SafeHtml'					=> 'Penapisan HTML:',
	'SafeHtmlInfo'				=> 'Mencegah penyimpanan objek HTML yang berbahaya. Mematikan penapis pada laman terbuka dengan sokongan HTML adalah <span class="underline">sangat</span> tidak dikehendaki!',

	'WackoFormatterSection'		=> 'Pemformat Teks Wiki (Wacko Formatter)',
	'X11colors'					=> 'Penggunaan warna X11:',
	'X11colorsInfo'				=> 'Memperluaskan warna yang tersedia bagi <code>??(color) background??</code> dan <code>!!(color) text!!</code> Menyahaktifkan pilihan ini mempercepat proses menambah komen dan menyimpan halaman.',
	'WikiLinks'					=> 'Nyahaktifkan pautan wiki:',
	'WikiLinksInfo'				=> 'Menyahaktifkan pautan bagi <code>CamelCaseWords</code>: perkataan CamelCase anda tidak lagi dipaut terus ke halaman baharu. Ini berguna apabila anda bekerja merentas ruang nama / klaster yang berbeza. Secara lalai ia dinyahaktifkan.',
	'BracketsLinks'				=> 'Nyahaktifkan pautan berkurungan:',
	'BracketsLinksInfo'			=> 'Menyahaktifkan sintaks <code>[[link]]</code> dan <code>((link))</code>.',
	'Formatters'				=> 'Nyahaktifkan pemformat:',
	'FormattersInfo'			=> 'Menyahaktifkan sintaks <code>%%code%%</code>, yang digunakan untuk penanda sorotan.',
	'LegacyInlineCode'			=> 'Huraikan kod sebaris',
	'LegacyInlineCodeInfo'		=> 'Huraikan markup wiki di dalam <code>##code##</code> (<span class="cite">ditarik, akan dibuang</span>)',

	'DateFormatsSection'		=> 'Format Tarikh',
	'DateFormat'				=> 'Format tarikh:',
	'DateFormatInfo'			=> '(hari, bulan, tahun)',
	'TimeFormat'				=> 'Format masa:',
	'TimeFormatInfo'			=> '(jam, minit)',
	'TimeFormatSeconds'			=> 'Format masa tepat:',
	'TimeFormatSecondsInfo'		=> '(jam, minit, saat)',
	'NameDateMacro'				=> 'Format makro <code>::@::</code>:',
	'NameDateMacroInfo'			=> '(nama, masa), cth. <code>UserName (17.11.2016 16:48)</code>',
	'Timezone'					=> 'Zon waktu:',
	'TimezoneInfo'				=> 'Zon waktu yang digunakan untuk memaparkan masa kepada pengguna yang tidak log masuk (tetamu). Pengguna yang log masuk boleh menukar zon waktu mereka dalam tetapan pengguna.',
	'AmericanDate'				=> 'Tarikh Amerika:',
	'AmericanDateInfo'			=> 'Menggunakan format tarikh Amerika sebagai lalai untuk Bahasa Inggeris.',

	'Canonical'					=> 'Gunakan URL sepenuhnya kanonik:',
	'CanonicalInfo'				=> 'Semua pautan dicipta sebagai URL mutlak dalam bentuk %1. URL relatif kepada akar pelayan dalam bentuk %2 sepatutnya diutamakan.',
	'LinkTarget'				=> 'Tempat pautan luar dibuka:',
	'LinkTargetInfo'			=> 'Membuka setiap pautan luar dalam tetingkap pelayar baharu. Menambah <code>target="_blank"</code> pada sintaks pautan.',
	'Noreferrer'				=> 'noreferrer:',
	'NoreferrerInfo'			=> 'Memerlukan pelayar tidak menghantar pengepala perujuk HTTP jika pengguna mengikut pautan tersebut. Menambah <code>rel="noreferrer"</code> pada sintaks pautan.',
	'Nofollow'					=> 'nofollow:',
	'NofollowInfo'				=> 'Memberitahu enjin carian bahawa pautan tersebut tidak sepatutnya menjejaskan penarafan halaman sasaran dalam indeks enjin carian. Menambah <code>rel="nofollow"</code> pada sintaks pautan.',
	'UrlsUnderscores'			=> 'Bentuk alamat (URL) dengan garis bawah:',
	'UrlsUnderscoresInfo'		=> 'Sebagai contoh, %1 menjadi %2 dengan pilihan ini.',
	'ShowSpaces'				=> 'Papar ruang dalam WikiNames:',
	'ShowSpacesInfo'			=> 'Papar ruang dalam WikiNames, cth. <code>MyName</code> dipaparkan sebagai <code>My Name</code> dengan pilihan ini.',
	'NumerateLinks'				=> 'Nomborkan pautan dalam paparan cetak:',
	'NumerateLinksInfo'			=> 'Menomborkan dan menyenaraikan semua pautan di bahagian bawah paparan cetak dengan pilihan ini.',
	'YouareHereText'			=> 'Nyahaktifkan dan visualize pautan rujukan diri:',
	'YouareHereTextInfo'		=> 'Visualize pautan ke halaman yang sama, menggunakan <code>&lt;b&gt;####&lt;/b&gt;</code>. Semua pautan ke diri sendiri kehilangan format pautan, tetapi dipaparkan sebagai teks tebal.',

	// Pages settings
	'PagesSettingsInfo'			=> 'Di sini anda boleh menetapkan atau menukar halaman asas sistem yang digunakan dalam Wiki. Sila pastikan anda tidak lupa mencipta atau menukar halaman yang sewajarnya dalam Wiki mengikut tetapan anda di sini.',
	'PagesSettingsUpdated'		=> 'Tetapan halaman asas dikemas kini',

	'ListCount'					=> 'Bilangan item setiap senarai:',
	'ListCountInfo'				=> 'Bilangan item yang dipaparkan pada setiap senarai untuk tetamu, atau sebagai nilai lalai bagi pengguna baharu.',

	'ForumSection'				=> 'Pilihan Forum',
	'ForumCluster'				=> 'Klaster forum:',
	'ForumClusterInfo'			=> 'Klaster akar untuk bahagian forum (tindakan %1).',
	'ForumTopics'				=> 'Bilangan lohateny setiap halaman:',
	'ForumTopicsInfo'			=> 'Bilangan lohateny yang dipaparkan pada setiap halaman senarai dalam bahagian forum (tindakan %1).',
	'CommentsCount'				=> 'Bilangan komen setiap halaman:',
	'CommentsCountInfo'			=> 'Bilangan komen yang dipaparkan pada setiap senarai komen halaman. Ini terpakai kepada semua komen di laman, bukan hanya komen yang dihantar di forum.',

	'NewsSection'				=> 'Bahasan Berita',
	'NewsCluster'				=> 'Klaster untuk berita:',
	'NewsClusterInfo'			=> 'Klaster akar untuk bahasan berita (tindakan %1).',
	'NewsStructure'				=> 'Struktur klaster berita:',
	'NewsStructureInfo'			=> 'Menyimpan artikel secara pilihan dalam sub-klaster mengikut tahun/bulan atau minggu (contoh <code>[klaster]/[tahun]/[bulan]</code>).',

	'LicenseSection'			=> 'Lesen',
	'DefaultLicense'			=> 'Lesen lalai:',
	'DefaultLicenseInfo'		=> 'Lesen di bawah mana kandungan anda boleh dikeluarkan.',
	'EnableLicense'				=> 'Dayakan lesen:',
	'EnableLicenseInfo'			=> 'Dayakan untuk memaparkan maklumat lesen.',
	'LicensePerPage'			=> 'Lesen setiap halaman:',
	'LicensePerPageInfo'		=> 'Benarkan lesen bagi setiap halaman, yang boleh dipilih oleh pemilik halaman melalui sifat halaman.',

	'ServicePagesSection'		=> 'Halaman Perkhidmatan',
	'RootPage'					=> 'Halaman utama:',
	'RootPageInfo'				=> 'Tag halaman utama anda, dibuka secara automatik apabila pengguna melayari laman anda.',

	'PrivacyPage'				=> 'Dasar privasi:',
	'PrivacyPageInfo'			=> 'Halaman yang mengandungi Dasar Privasi laman.',

	'TermsPage'					=> 'Policies dan peraturan:',
	'TermsPageInfo'				=> 'Halaman yang mengandungi peraturan laman.',

	'SearchPage'				=> 'Carian:',
	'SearchPageInfo'			=> 'Halaman dengan borang carian (tindakan %1).',
	'RegistrationPage'			=> 'Pendaftaran:',
	'RegistrationPageInfo'		=> 'Halaman untuk pendaftaran pengguna baharu (tindakan %1).',
	'LoginPage'					=> 'Log masuk pengguna:',
	'LoginPageInfo'				=> 'Halaman log masuk di laman (tindakan %1).',
	'SettingsPage'				=> 'Tetapan pengguna:',
	'SettingsPageInfo'			=> 'Halaman untuk menyesuaikan profil pengguna (tindakan %1).',
	'PasswordPage'				=> 'Tukar kata laluan:',
	'PasswordPageInfo'			=> 'Halaman dengan borang untuk menukar / mencari kata laluan pengguna (tindakan %1).',
	'UsersPage'					=> 'Senarai pengguna:',
	'UsersPageInfo'				=> 'Halaman dengan senarai pengguna berdaftar (tindakan %1).',
	'CategoryPage'				=> 'Kategori:',
	'CategoryPageInfo'			=> 'Halaman dengan senarai halaman yang dikategorikan (tindakan %1).',
	'GroupsPage'				=> 'Kumpulan:',
	'GroupsPageInfo'			=> 'Halaman dengan senarai kumpulan yang bekerja (tindakan %1).',
	'WhatsNewPage'				=> 'Apa yang baharu:',
	'WhatsNewPageInfo'			=> 'Halaman dengan senarai semua halaman baharu, dipadam atau diubah, lampiran baharu dan komen. (tindakan %1).',
	'ChangesPage'				=> 'Perubahan terkini:',
	'ChangesPageInfo'			=> 'Halaman dengan senarai halaman yang terakhir diubah (tindakan %1).',
	'CommentsPage'				=> 'Komen terkini:',
	'CommentsPageInfo'			=> 'Halaman dengan senarai komen terkini pada halaman (tindakan %1).',
	'RemovalsPage'				=> 'Halaman yang dipadam:',
	'RemovalsPageInfo'			=> 'Halaman dengan senarai halaman yang baru dipadam (tindakan %1).',
	'WantedPage'				=> 'Halaman yang dikehendaki:',
	'WantedPageInfo'			=> 'Halaman dengan senarai halaman yang hilang dan dirujuk (tindakan %1).',
	'OrphanedPage'				=> 'Halaman yatim:',
	'OrphanedPageInfo'			=> 'Halaman dengan senarai halaman sedia ada yang tidak berkaitan melalui pautan ke halaman lain (tindakan %1).',
	'SandboxPage'				=> 'Kotak pasir:',
	'SandboxPageInfo'			=> 'Halaman di mana pengguna boleh berlatih dengan kemahiran markup wiki mereka.',
	'HelpPage'					=> 'Bantuan:',
	'HelpPageInfo'				=> 'Bahagian dokumentasi untuk bekerja dengan alat laman.',
	'IndexPage'					=> 'Indeks:',
	'IndexPageInfo'				=> 'Halaman dengan senarai semua halaman (tindakan %1).',
	'RandomPage'				=> 'Rawak:',
	'RandomPageInfo'			=> 'Memuatkan halaman rawak (tindakan %1).',


	// Notification settings
	'NotificationSettingsInfo'	=> 'Parameter bagi notifikasi platform.',
	'NotificationSettingsUpdated'	=> 'Tetapan notifikasi dikemas kini',

	'EmailNotification'			=> 'Notifikasi e-mel:',
	'EmailNotificationInfo'		=> 'Benarkan notifikasi e-mel. Tetapkan kepada Diaktifkan untuk mendayakan notifikasi e-mel, Dinyahaktifkan untuk menejasnya. Nota bahawa dinyahaktifkan notifikasi e-mel tidak memberi kesan kepada e-mel yang dijana sebagai sebahagian daripada proses pendaftaran pengguna.',
	'Autosubscribe'				=> 'Langgan secara automatik:',
	'AutosubscribeInfo'			=> 'Maklumkan pemilik halaman tentang perubahan secara automatik.',

	'NotificationSection'		=> 'Tetapan Notifikasi Pengguna Lalai',
	'NotifyPageEdit'			=> 'Maklumkan suntingan halaman:',
	'NotifyPageEditInfo'		=> 'Menunggu - Hantar notifikasi e-mel hanya bagi perubahan pertama sehingga pengguna melayari halaman itu lagi.',
	'NotifyMinorEdit'			=> 'Maklumkan suntingan kecil:',
	'NotifyMinorEditInfo'		=> 'Menghantar notifikasi juga bagi suntingan kecil.',
	'NotifyNewComment'			=> 'Maklumkan komen baharu:',
	'NotifyNewCommentInfo'		=> 'Menunggu - Hantar notifikasi e-mel hanya bagi komen pertama sehingga pengguna melayari halaman itu lagi.',

	'NotifyUserAccount'			=> 'Maklumkan akaun pengguna baharu:',
	'NotifyUserAccountInfo'		=> 'Pentadbir akan dimaklumkan apabila pengguna baharu telah diwujudkan menggunakan borang pendaftaran.',
	'NotifyUpload'				=> 'Maklumkan muat naik fail:',
	'NotifyUploadInfo'			=> 'Moderator akan dimaklumkan apabila fail telah dimuat naik.',

	'PersonalMessagesSection'	=> 'Mesej Peribadi',
	'AllowIntercomDefault'		=> 'Benarkan intercom:',
	'AllowIntercomDefaultInfo'	=> 'Membolehkan pilihan ini membolehkan pengguna lain menghantar mesej peribadi ke alamat e-mel penerima tanpa mendedahkan alamat itu.',
	'AllowMassemailDefault'		=> 'Benarkan e-mel pukal:',
	'AllowMassemailDefaultInfo'	=> 'Hantar mesej hanya kepada pengguna yang membenarkan pentadbir menghantar e-mel maklumat kepada mereka.',

	// Resync settings
	'Synchronize'				=> 'Selaraskan',
	'UserStatsSynched'			=> 'Statistik pengguna diselaraskan.',
	'PageStatsSynched'			=> 'Statistik halaman diselaraskan.',
	'FeedsUpdated'				=> 'Feed RSS dikemas kini.',
	'SiteMapCreated'			=> 'Versi baharu peta laman berjaya diwujudkan.',
	'ParseNextBatch'			=> 'Huraikan kumpulan halaman seterusnya:',
	'WikiLinksRestored'			=> 'Pautan wiki dipulihkan.',

	'LogUserStatsSynched'		=> 'Statistik pengguna diselaraskan',
	'LogPageStatsSynched'		=> 'Statistik halaman diselaraskan',
	'LogFeedsUpdated'			=> 'Feed RSS diselaraskan',
	'LogPageBodySynched'		=> 'Badan halaman dan pautan dihuraikan semula',

	'UserStats'					=> 'Statistik pengguna',
	'UserStatsInfo'				=> 'Statistik pengguna (bilangan komen, halaman yang dimiliki, versi dan fail) kadangkala berbeza daripada data sebenar. <br>Tindakan ini membolehkan statistik dikemas kini untuk sepadan dengan data sebenar yang terkandung dalam pangkalan data.',
	'PageStats'					=> 'Statistik halaman',
	'PageStatsInfo'				=> 'Statistik halaman (bilangan komen, fail dan versi) kadangkala berbeza daripada data sebenar. <br>Tindakan ini membolehkan statistik dikemas kini untuk sepadan dengan data sebenar yang terkandung dalam pangkalan data.',

	'AttachmentsInfo'			=> 'Kemas kini hash fail bagi semua lampiran dalam pangkalan data.',
	'AttachmentsSynched'		=> 'Semua lampiran fail telah dikira semula',
	'LogAttachmentsSynched'		=> 'Semua lampiran fail telah dikira semula',

	'Feeds'						=> 'Feed',
	'FeedsInfo'					=> 'Dalam kes penyuntingan halaman secara langsung dalam pangkalan data, kandungan feed RSS mungkin tidak mencerminkan perubahan yang dibuat. <br>Fungsi ini menyelaraskan saluran RSS dengan keadaan semasa pangkalan data.',
	'XmlSiteMap'				=> 'Peta Laman XML',
	'XmlSiteMapInfo'			=> 'Fungsi ini menyelaraskan Peta Laman XML dengan keadaan semasa pangkalan data.',
	'XmlSiteMapPeriod'			=> 'Tempoh %1 hari. Ditulis terakhir %2.',
	'XmlSiteMapView'			=> 'Papar Peta Laman dalam tetingkap baharu.',

	'ReparseBody'				=> 'Huraikan semula semua halaman',
	'ReparseBodyInfo'			=> 'Mengosongkan <code>body_r</code> dalam jadual halaman, supaya setiap halaman dipaparkan semula pada paparan halaman seterusnya. Ini boleh berguna jika anda mengubah formatter atau menukar domain wiki anda.',
	'PreparsedBodyPurged'		=> 'Medan <code>body_r</code> dalam jadual halaman dikosongkan.',

	'WikiLinksResync'			=> 'Pautan wiki',
	'WikiLinksResyncInfo'		=> 'Melakukan pemaparan semula bagi semua pautan dalam laman dan memulihkan kandungan jadual <code>page_link</code> dan <code>file_link</code> jika berlaku kerosakan atau pemindahan (ini boleh mengambil masa yang ketara).',
	'RecompilePage'				=> 'Kompil semula semua halaman (sangat mahal)',
	'ResyncOptions'				=> 'Pilihan tambahan',
	'RecompilePageLimit'		=> 'Bilangan halaman untuk dihuraikan sekali gus.',

	// Email settings
	'EmaiSettingsInfo'			=> 'Maklumat ini digunakan apabila enjin menghantar e-mel kepada pengguna anda. Sila pastikan alamat e-mel yang anda nyatakan adalah sah, kerana sebarang mesej yang dipulangkan semula atau tidak dapat dihantar kemungkinan besar akan dihantar ke alamat itu. Jika pembekal hosting anda tidak menyediakan perkhidmatan e-mel asli (berasaskan PHP), anda boleh sebaliknya menghantar mesej terus menggunakan SMTP. Ini memerlukan alamat pelayan yang sesuai (tanya pembekal hosting anda jika perlu). Jika pelayan memerlukan pengesahan (dan hanya jika ia memerlukan), masukkan nama pengguna, kata laluan dan kaedah pengesahan yang diperlukan.',

	'EmailSettingsUpdated'		=> 'Tetapan e-mel dikemas kini',

	'EmailFunctionName'			=> 'Nama fungsi e-mel:',
	'EmailFunctionNameInfo'		=> 'Fungsi e-mel yang digunakan untuk menghantar mel melalui PHP.',
	'UseSmtpInfo'				=> 'Pilih <code>SMTP</code> jika anda mahu, atau perlu, menghantar e-mel melalui pelayan bernama dan bukan melalui fungsi mel tempatan.',

	'EnableEmail'				=> 'Dayakan e-mel:',
	'EnableEmailInfo'			=> 'Dayakan penghantaran e-mel.',

	'EmailIdentitySettings'		=> 'Identiti E-mel Laman Web',
	'FromEmailName'				=> 'Nama pengirim:',
	'FromEmailNameInfo'			=> 'Nama pengirim yang digunakan untuk pengepala <code>From:</code> bagi semua notifikasi e-mel yang dihantar dari laman.',
	'EmailSubjectPrefix'		=> 'Awalan subjek:',
	'EmailSubjectPrefixInfo'	=> 'Awalan subjek e-mel alternatif, cth. <code>[Awalan] Topik</code>. Jika tidak dinyatakan, awalan lalai ialah Nama Laman: %1.',

	'NoReplyEmail'				=> 'Alamat tanpa balasan:',
	'NoReplyEmailInfo'			=> 'Alamat ini, cth. <code>noreply@example.com</code>, akan muncul dalam medan alamat <code>From:</code> bagi semua notifikasi e-mel yang dihantar dari laman.',
	'AdminEmail'				=> 'E-mel pemilik laman:',
	'AdminEmailInfo'			=> 'Alamat ini digunakan untuk tujuan pentadbiran, seperti notifikasi pengguna baharu.',
	'AbuseEmail'				=> 'Perkhidmatan e-mel penyalahgunaan:',
	'AbuseEmailInfo'			=> 'Alamat permintaan untuk perkara mendesak: pendaftaran e-mel luar negara, dsb. Ia mungkin sama dengan e-mel pemilik laman.',

	'SendTestEmail'				=> 'Hantar e-mel ujian',
	'SendTestEmailInfo'			=> 'Ini akan menghantar e-mel ujian ke alamat yang dinyatakan dalam akaun anda.',
	'TestEmailSubject'			=> 'Wiki anda dikonfigurasi dengan betul untuk menghantar e-mel',
	'TestEmailBody'				=> 'Jika anda menerima e-mel ini, wiki anda dikonfigurasi dengan betul untuk menghantar e-mel.',
	'TestEmailMessage'			=> 'E-mel ujian telah dihantar.<br>Jika anda tidak menerimanya, sila semak tetapan konfigurasi e-mel anda.',

	'SmtpSettings'				=> 'Tetapan SMTP',
	'SmtpAutoTls'				=> 'TLS opportunistic:',
	'SmtpAutoTlsInfo'			=> 'Membolehkan penyiphersan secara automatik, jika ia melihat bahawa pelayan mengiklankan penyiphersan TLS (selepas anda menyambung ke pelayan), walaupun anda tidak menetapkan mod sambungan untuk <code>SMTPSecure</code>.',
	'SmtpConnectionMode'		=> 'Mod sambungan untuk SMTP:',
	'SmtpConnectionModeInfo'	=> 'Hanya digunakan jika nama pengguna/kata laluan diperlukan. Tanya pembekal anda jika anda tidak pasti kaedah yang perlu digunakan.',
	'SmtpPassword'				=> 'Kata laluan SMTP:',
	'SmtpPasswordInfo'			=> 'Masukkan kata laluan hanya jika pelayan SMTP anda memerlukannya.<br><em><strong>Amaran:</strong> Kata laluan ini akan disimpan sebagai teks biasa dalam pangkalan data, kelihatan oleh sesiapa yang boleh mengakses pangkalan data anda atau yang boleh melihat halaman konfigurasi ini.</em>',
	'SmtpPort'					=> 'Port pelayan SMTP:',
	'SmtpPortInfo'				=> 'Ubah ini hanya jika anda tahu pelayan SMTP anda berada pada port yang berbeza. <br>(lalai: <code>tls</code> pada port 587 (atau mungkin 25) dan <code>ssl</code> pada port 465).',
	'SmtpServer'				=> 'Alamat pelayan SMTP:',
	'SmtpServerInfo'			=> 'Nota bahawa anda perlu menyediakan protokol yang digunakan oleh pelayan anda. Jika anda menggunakan SSL, ia mesti <code>ssl://mail.example.com</code>.',
	'SmtpUsername'				=> 'Nama pengguna SMTP:',
	'SmtpUsernameInfo'			=> 'Masukkan nama pengguna hanya jika pelayan SMTP anda memerlukannya.',

	// Upload settings
	'UploadSettingsInfo'		=> 'Di sini anda boleh mengkonfigurasi tetapan utama untuk lampiran dan kategori khas yang berkaitan.',
	'UploadSettingsUpdated'		=> 'Tetapan muat naik dikemas kini',

	'FileUploadsSection'		=> 'Muat Naik Fail',
	'RegisteredUsers'			=> 'pengguna berdaftar',
	'RightToUpload'				=> 'Kebenaran untuk memuat naik fail:',
	'RightToUploadInfo'			=> '<code>admins</code> bermakna hanya pengguna yang termasuk dalam kumpulan admins boleh memuat naik fail. <code>1</code> bermakna muat naik dibuka kepada pengguna berdaftar. <code>0</code> bermakna muat naik dinyahaktifkan.',
	'UploadMaxFilesize'			=> 'Saiz fail maksimum:',
	'UploadMaxFilesizeInfo'		=> 'Saiz maksimum setiap fail. Jika nilai ini ialah 0, saiz fail yang boleh dimuat naik hanya dibatasi oleh konfigurasi PHP anda.',
	'UploadQuota'				=> 'Kuota lampiran jumlah:',
	'UploadQuotaInfo'			=> 'Ruang cakera maksimum yang tersedia untuk lampiran bagi keseluruhan wiki, dengan <code>0</code> bermakna tiada had. %1 digunakan.',
	'UploadQuotaUser'			=> 'Kuota storan setiap pengguna:',
	'UploadQuotaUserInfo'		=> 'Sekatan ke atas kuota storan yang boleh dimuat naik oleh satu pengguna, dengan <code>0</code> bermakna tiada had.',

	'FileTypes'					=> 'Jenis Fail',
	'UploadOnlyImages'			=> 'Benarkan muat naik imej sahaja:',
	'UploadOnlyImagesInfo'		=> 'Benarkan hanya muat naik fail imej pada halaman.',
	'AllowedUploadExts'			=> 'Jenis fail yang dibenarkan:',
	'AllowedUploadExtsInfo'		=> 'Sambungan yang dibenarkan untuk memuat naik fail, dipisahkan dengan koma (iaitu <code>png, ogg, mp4</code>); jika tidak, semua sambungan fail dibenarkan.<br>Anda patut mengehadkan sambungan fail yang dibenarkan kepada minimum yang diperlukan untuk berfungsi dengan betul laman anda.',
	'CheckMimetype'				=> 'Semak jenis MIME:',
	'CheckMimetypeInfo'			=> 'Sesetengah pelayar boleh ditipu supaya mengandaikan mimetype yang salah bagi fail yang dimuat naik. Pilihan ini memastikan fail seperti itu ditolak.',
	'SvgSanitizer'				=> 'Pembersih SVG:',
	'SvgSanitizerInfo'			=> 'Ini membolehkan membersihkan fail SVG untuk mencegah kerentanan SVG/XML daripada dimuat naik.',
	'TranslitFileName'			=> 'Transliterasi nama fail:',
	'TranslitFileNameInfo'		=> 'Jika ia boleh digunakan dan tiada keperluan untuk mempunyai aksara Unicode, amat disyorkan hanya menerima aksara alfanumerik dalam nama fail.',
	'TranslitCaseFolding'		=> 'Tukar nama fail kepada huruf kecil:',
	'TranslitCaseFoldingInfo'	=> 'Pilihan ini hanya berkesan dengan transliterasi yang aktif.',

	'Thumbnails'				=> 'Lakaran kecil',
	'CreateThumbnail'			=> 'Cipta lakaran kecil:',
	'CreateThumbnailInfo'		=> 'Cipta lakaran kecil dalam semua keadaan yang mungkin.',
	'ImageQuality'				=> 'Tetapan Kualiti Imej:',
	'ImageQualityInfo'			=> 'Kualiti apabila menskalakan lakaran kecil. Tetapan yang memilih nilai mengikut codec yang menghasilkan hasil persepsi yang setanding.',
	'MaxImageArea'				=> 'Luas imej maksimum:',
	'MaxImageAreaInfo'			=> 'Bilangan maksimum piksel yang boleh dimiliki oleh imej sumber. Ini menyediakan had penggunaan memori bagi sisi penyahmampatan penskala imej.<br><code>-1</code> bermakna ia tidak akan menyemak saiz imej sebelum cuba menskalakannya. <code>0</code> bermakna ia akan menentukan nilainya secara automatik.',
	'MaxThumbWidth'				=> 'Lebar lakaran kecil maksimum dalam piksel:',
	'MaxThumbWidthInfo'			=> 'Lakaran kecil yang dijana tidak akan melebihi lebar yang ditetapkan di sini.',
	'MinThumbFilesize'			=> 'Saiz fail lakaran kecil minimum:',
	'MinThumbFilesizeInfo'		=> 'Jangan cipta lakaran kecil bagi imej yang lebih kecil daripada ini.',
	'MaxImageWidth'				=> 'Had saiz imej pada halaman:',
	'MaxImageWidthInfo'			=> 'Lebar maksimum yang boleh dimiliki oleh imej pada halaman, jika tidak lakaran kecil yang dikecilkan akan dijana.',

	// Deleted module
	'DeletedObjectsInfo'		=> "Senarai halaman, versi dan fail yang dibuang.\n									Buang atau pulihkan halaman, versi atau fail daripada pangkalan data dengan mengklik pautan <em>Buang</em>\n									ou <em>Pulihkan</em> pada baris yang berkaitan. (Berhati-hati, tiada pengesahan pemadaman diminta!)",

	// Filter module
	'FilterSettingsInfo'		=> 'Perkataan yang akan disensor secara automatik pada wiki anda.',
	'FilterSettingsUpdated'		=> 'Tetapan penapis spam dikemas kini',

	'WordCensoringSection'		=> 'Penyensoran Perkataan',
	'SPAMFilter'				=> 'Penapis spam:',
	'SPAMFilterInfo'			=> 'Mendayakan Penapis Spam',
	'WordList'					=> 'Senarai perkataan:',
	'WordListInfo'				=> 'Perkataan atau frasa <code>fragment</code> untuk disenarai hitam (satu setiap baris)',

	// Log module
	'LogFilterTip'				=> 'Tapis peristiwa mengikut kriteria:',
	'LogAdvancedFilter'			=> 'Penapis lanjutan',
	'LogLevel'					=> 'Aras',
	'LogLevelFilters'	=> [
		'1'		=> 'tidak kurang daripada',
		'2'		=> 'tidak lebih tinggi daripada',
		'3'		=> 'sama',
	],
	'LogDate'					=> 'Tarikh',
	'LogEvent'					=> 'Peristiwa',
	'LogUsername'				=> 'Nama pengguna',
	'LogLevels'	=> [
		'1'		=> 'kritikal',
		'2'		=> 'tertinggi',
		'3'		=> 'tinggi',
		'4'		=> 'sederhana',
		'5'		=> 'rendah',
		'6'		=> 'terendah',
		'7'		=> 'nyahpepijat',
	],

	'LogCollapse'        => 'runtuh',
	'LogExpand'          => 'luaskan',
	'LogType'              => 'Jenis',
	'LogSearch'            => 'Cari',
	'LogSearchPlaceholder' => 'cari mesej...',
	'LogUserId'            => 'ID pengguna',
	'LogExactMatch'        => 'padanan tepat',
	'LogFrom'              => 'Dari',
	'LogTo'                => 'Ke',
	'LogSupportKey'        => 'Kunci sokongan',
	'LogContext'           => 'Konteks',
	'LogTarget'            => 'Sasaran',
	'LogUserAgent'         => 'Agen pengguna',
	'LogReferer'           => 'Perujuk',
	'LogTotal'             => 'Jumlah',
	'LogFilteredBy'        => 'Ditapis oleh',
	'LogClearFilter'       => 'Kosongkan penapis',
	'LogActions'           => 'Tindakan',
	'LogDelete'            => 'Padam',
	'LogDeleteConfirm'     => 'Padam entri log ini?',
	'LogDeleteSelected'    => 'Padam yang dipilih',
	'LogBulkAction'        => '— tindakan pukal —',
	'LogApply'             => 'Guna',
	'LogExportCSV'         => 'Eksport CSV',
	'LogExportJSON'        => 'Eksport JSON',
	'LogPurged'            => 'Jadual log dipangkas.',
	'LogPurgedFiltered'     => '%1 entri log dipadam oleh penapis.',
	'LogDeleted'           => 'Entri log dipadam.',
	'LogDeletedBulk'        => '%1 entri log dipadam.',
	'LogPurgeSection'      => 'Operasi memusnahkan',
	'LogPurgeWarning'      => 'Terdapat %1 entri yang sepadan dengan paparan semasa. Gunakan dengan berhati-hati.',
	'LogPurgeConfirm'      => 'Saya*faham bahawa ini akan memadam entri log secara kekal',
	'LogPurgeFiltered'     => 'Buang penapis yang sepadan',
	'LogPurgeFilteredConfirm' => 'Padam semua entri yang sepadan dengan penapis semasa? Ini tidak boleh dibatalkan.',
	'LogPurgeAll'          => 'Buang SELURUH log',
	'LogPurgeAllConfirm'   => 'Padam SETIAP entri log dalam pangkalan data? Ini tidak boleh dibatalkan.',
	'LogFindRelated'       => 'Cari entri berkaitan',
	'LogNoMatch'           => 'Tiada entri log sepadan dengan penapis semasa.',

	'LogMarkAll'                => 'Tandakan semua baris pada halaman ini',
	'LogMarkNone'               => 'Buang tanda semua baris',
	'LogSelectRow'              => 'Pilih baris',

	// Massemail module
	'MassemailInfo'				=> 'Di sini anda boleh menghantar e-mel mesej kepada sama ada (1) semua pengguna anda atau (2) semua pengguna kumpulan tertentu yang telah membolehkan penerimaan e-mel pukal. E-mel akan dihantar ke alamat e-mel pentadbiran yang dibekalkan, dengan salinan karbon buta (BCC) dihantar ke semua penerima. Tetapan lalai ialah memasukkan maksimum 20 penerima dalam e-mel sedemikian. Jika terdapat lebih daripada 20 penerima, e-mel tambahan akan dihantar. Jika anda menghantar e-mel kepada kumpulan besar orang, sila bersabar selepas menghantar dan jangan hentikan halaman di tengah jalan. Adalah normal bagi e-mel pukal mengambil masa yang lama. Anda akan dimaklumkan apabila skrip telah selesai.',
	'LogMassemail'				=> 'Hantaran e-mel pukal %1 kepada kumpulan / pengguna ',
	'MassemailSend'				=> 'Hantaran e-mel pukal',

	'NoEmailMessage'			=> 'Anda mesti memasukkan satu mesej.',
	'NoEmailSubject'			=> 'Anda mesti menentukan subjek untuk mesej anda.',
	'NoEmailRecipient'			=> 'Anda mesti menentukan sekurang-kurangnya satu pengguna atau kumpulan pengguna.',

	'MassemailSection'			=> 'E-mel pukal',
	'MessageSubject'			=> 'Subjek:',
	'MessageSubjectInfo'		=> '',
	'YourMessage'				=> 'Mesej anda:',
	'YourMessageInfo'			=> 'Sila nota bahawa anda hanya boleh masukkan teks biasa. Semua markup akan dibuang sebelum dihantar.',

	'NoUser'					=> 'Tiada pengguna',
	'NoUserGroup'				=> 'Tiada kumpulan pengguna',

	'SendToGroup'				=> 'Hantar kepada kumpulan:',
	'SendToUser'				=> 'Hantar kepada pengguna:',
	'SendToUserInfo'			=> 'Hanya pengguna yang membenarkan pentadbir menghantar e-mel maklumat kepada mereka akan menerima e-mel pukal. Pilihan ini tersedia dalam tetapan pengguna mereka di bawah Notifikasi.',

	// System message module
	'SystemMessageInfo'			=> '',
	'SysMsgUpdated'				=> 'Mesej sistem dikemas kini',

	'SysMsgSection'				=> 'Mesej Sistem',
	'SysMsg'					=> 'Mesej sistem:',
	'SysMsgInfo'				=> 'Teks anda di sini',

	'SysMsgType'				=> 'Jenis:',
	'SysMsgTypeInfo'			=> 'Jenis mesej (CSS).',
	'SysMsgAudience'			=> 'Audiens:',
	'SysMsgAudienceInfo'		=> 'Audiens yang dipaparkan mesej sistem itu ditujukan.',
	'EnableSysMsg'				=> 'Dayakan mesej sistem:',
	'EnableSysMsgInfo'			=> 'Papar mesej sistem.',

	// User approval module
	'ApproveNotExists'			=> 'Sila pilih sekurang-kurangnya satu pengguna melalui butang Tetapkan.',

	'LogUserApproved'			=> 'Pengguna ##%1## diluluskan',
	'LogUserBlocked'			=> 'Pengguna ##%1## disekat',
	'LogUserDeleted'			=> 'Pengguna ##%1## dibuang daripada pangkalan data',
	'LogUserCreated'			=> 'Mewujudkan pengguna baharu ##%1##',
	'LogUserUpdated'			=> 'Mengemas kini Pengguna ##%1##',
	'LogUserPasswordReset'		=> 'Kata laluan pengguna ##%1## berjaya ditetapkan semula',

	'UserApproveInfo'			=> 'Lulus pengguna baharu sebelum mereka boleh log masuk ke laman.',
	'Approve'					=> 'Lulus',
	'Deny'						=> 'Tolak',
	'Pending'					=> 'Menunggu',
	'Approved'					=> 'Diluluskan',
	'Denied'					=> 'Ditolak',

	// DB Backup module
	'BackupStructure'			=> 'Struktur',
	'BackupData'				=> 'Data',
	'BackupFolder'				=> 'Folder',
	'BackupTable'				=> 'Jadual',
	'BackupCluster'				=> 'Klaster:',
	'BackupFiles'				=> 'Fail',
	'BackupNote'				=> 'Nota:',
	'BackupSettings'			=> 'Tentukan skema sandaran yang dikehendaki.<br>Klaster akar tidak mengffects sandaran fail global dan sandaran fail cache (jika dipilih, ia sentiasa disimpan sepenuhnya).<br><br><strong>Perhatian</strong>: Untuk menghindari kehilangan maklumat daripada pangkalan data semasa menentukan klaster akar, jadual daripada sandaran ini tidak akan disusun semula, sama seperti semasa menyandarkan hanya struktur jadual tanpa menyimpan data. Untuk membuat penukaran penuh jadual kepada format sandaran, anda mesti membuat <em> sandaran pangkalan data penuh (struktur dan data) tanpa menentukan klaster</em>.',
	'BackupCompleted'			=> 'Sandaran dan pengarsipan selesai.<br>Fail pakej Sandaran disimpan dalam subdirektori %1.<br>Untuk memuat turunnya gunakan FTP (kekalkan struktur direktori dan nama fail semasa menyalin).<br> Untuk memulihkan salinan sandaran atau membuang pakej, pergi ke <a href="%2">Pulihkan pangkalan data</a>.',
	'LogSavedBackup'			=> 'Pangkalan data sandaran ##%1## disimpan',
	'Backup'					=> 'Sandaran',
	'CantReadFile'				=> 'Tidak dapat membaca fail %1.',

	// DB Restore module
	'RestoreInfo'				=> 'Anda boleh memulihkan mana-mana pakej sandaran yang ditemui, atau membuangnya daripada pelayan.',
	'ConfirmDbRestore'			=> 'Adakah anda mahu memulihkan sandaran %1?',
	'ConfirmDbRestoreInfo'		=> 'Sila tunggu, ini boleh mengambil sedikit masa.',
	'RestoreWrongVersion'		=> 'Versi WackoWiki salah!',
	'DirectoryNotExecutable'	=> 'Direktori %1 tidak boleh dilaksanakan.',
	'BackupDelete'				=> 'Adakah anda pasti mahu membuang sandaran %1?',
	'BackupDeleteInfo'			=> '',
	'RestoreOptions'			=> 'Pilihan pemulihan tambahan:',
	'RestoreOptionsInfo'		=> '* Sebelum memulihkan <strong>sandaran klaster</strong>, jadual sasaran tidak dipadam (untuk mencegah kehilangan maklumat daripada klaster yang tidak disandarkan). Oleh itu, semasa proses pemulihan, rekod berulang akan berlaku. Dalam mod biasa, semuanya akan digantikan dengan rekod daripada sandaran (menggunakan SQL <code>REPLACE</code>), tetapi jika kotak semak ini ditandakan, semua berulang dilangkau (nilai semasa rekod dikekalkan), dan hanya rekod dengan kunci baharu ditambah ke dalam jadual (SQL <code>INSERT IGNORE</code>).<br><strong>Perhatian</strong>: Apabila memulihkan sandaran penuh laman, pilihan ini tiada nilai.<br><br>** Jika sandaran itu mengandungi fail pengguna (global dan setiap halaman, fail cache, dll.), dalam mod biasa ia akan menggantikan fail sedia ada dengan nama yang sama dan diletakkan dalam direktori yang sama semasa dipulihkan. Pilihan ini membolehkan anda menyimpan salinan semasa fail dan memulihkan daripada sandaran hanya fail baharu (yang tiada pada pelayan).',
	'IgnoreDuplicatedKeysNr'	=> 'Abaikan kunci jadual yang berulang (jangan ganti)',
	'IgnoreSameFiles'			=> 'Abaikan fail yang sama ( jangan timpa)',
	'NoBackupsAvailable'		=> 'Tiada sandaran tersedia.',
	'BackupEntireSite'			=> 'Seluruh laman',
	'BackupRestored'			=> 'Sandaran telah dipulihkan, laporan ringkasan dilampirkan di bawah. Untuk memadam pakej sandaran ini, klik',
	'BackupRemoved'				=> 'Sandaran yang dipilih berjaya dibuang.',
	'LogRemovedBackup'			=> 'Pangkalan data sandaran ##%1## dibuang',

	'DbEngineInvalid'			=> 'Enjin pangkalan data tidak sah, diharapkan %1',
	'RestoreStarted'			=> 'Pemulihan dimulakan',
	'RestoreParameters'			=> 'Menggunakan parameter',
	'IgnoreDuplicatedKeys'		=> 'Abaikan kunci yang berulang',
	'IgnoreDuplicatedFiles'		=> 'Abaikan fail yang berulang',
	'SavedCluster'				=> 'Klaster disimpan',
	'DataProtection'			=> 'Perlindungan Data - %1 dilangkau',
	'AssumeDropTable'			=> 'Andaikan %1',
	'RestoreSQLiteDatabase'		=> 'Memulihkan pangkalan data SQLite',
	'SQLiteDatabaseRestored'	=> 'Pangkalan data berjaya dipulihkan daripada:',
	'RestoreTableStructure'		=> 'Memulihkan struktur jadual',
	'RunSqlQueries'				=> 'Lakukan arahan SQL:',
	'CompletedSqlQueries'		=> 'Selesai. Arahan yang diproses:',
	'NoTableStructure'			=> 'Struktur jadual tidak disimpan - langkau',
	'RestoreRecords'			=> 'Pulihkan kandungan jadual',
	'ProcessTablesDump'			=> 'Muat turun dan proses sahaja salinan jadual',
	'Instruction'				=> 'Arahan',
	'RestoredRecords'			=> 'rekod:',
	'RecordsRestoreDone'		=> 'Selesai. Jumlah entri:',
	'SkippedRecords'			=> 'Data tidak disimpan - langkau',
	'RestoringFiles'			=> 'Memulihkan fail',
	'DecompressAndStore'		=> 'Nyahmampat dan simpan kandungan direktori',
	'HomonymicFiles'			=> 'fail sehomonim',
	'RestoreSkip'				=> 'langkau',
	'RestoreReplace'			=> 'ganti',
	'RestoreFile'				=> 'Fail:',
	'RestoredFiles'				=> 'dipulihkan:',
	'SkippedFiles'				=> 'dilangkau:',
	'FileRestoreDone'			=> 'Selesai. Jumlah fail:',
	'FilesAll'					=> 'semua:',
	'SkipFiles'					=> 'Fail tidak disimpan - langkau',
	'RestoreDone'				=> 'PEMULIHAN SELESAI',

	'BackupCreationDate'		=> 'Tarikh Penciptaan',
	'BackupPackageContents'		=> 'Kandungan pakej',
	'BackupRestore'				=> 'Pulihkan',
	'BackupRemove'				=> 'Buang',
	'RestoreYes'				=> 'Ya',
	'RestoreNo'					=> 'Tidak',
	'LogDbRestored'				=> 'Sandaran ##%1## pangkalan data dipulihkan.',

	'BackupArchived'			=> 'Sandaran %1 diarkib.',
	'BackupArchiveExists'		=> 'Arkib sandaran %1 sudah wujud.',
	'LogBackupArchived'			=> 'Sandaran ##%1## diarkib.',

	// User module
	'UsersInfo'					=> 'Di sini anda boleh mengubah maklumat pengguna anda dan pilihan khusus tertentu.',

	'UsersAdded'				=> 'Pengguna ditambah',
	'UsersDeleteInfo'			=> 'Padam pengguna:',
	'EditButton'				=> 'Sunting',
	'UsersAddNew'				=> 'Tambah pengguna baharu',
	'UsersDelete'				=> 'Adakah anda pasti mahu membuang pengguna %1?',
	'UsersDeleted'				=> 'Pengguna %1 telah dipadam daripada pangkalan data.',
	'UsersRename'				=> 'Tukar nama pengguna %1 kepada',
	'UsersRenameInfo'			=> '* Nota: Perubahan akan memberi kesan kepada semua halaman yang ditetapkan kepada pengguna itu.',
	'UsersUpdated'				=> 'Pengguna berjaya dikemas kini.',

	'UserIP'					=> 'IP',
	'UserSignuptime'			=> 'Masa pendaftaran',
	'UserActions'				=> 'Tindakan',
	'NoMatchingUser'			=> 'Tiada pengguna yang memenuhi kriteria',

	'UserAccountNotify'			=> 'Maklumkan pengguna',
	'UserNotifySignup'			=> 'maklumkan pengguna tentang akaun baharu',
	'UserVerifyEmail'			=> 'tetapkan token pengesahan e-mel dan tambah pautan untuk pengesahan e-mel',
	'UserReVerifyEmail'			=> 'Hantar semula token pengesahan e-mel',

	// Groups module
	'GroupsInfo'				=> 'Daripada panel ini anda boleh menguruskan semua kumpulan pengguna anda. Anda boleh memadam, mencipta dan menyunting kumpulan sedia ada. Selain itu, anda boleh memilih pemimpin kumpulan, menukar status kumpulan terbuka/tersembunyi/tertutup dan menetapkan nama serta penerangan kumpulan.',

	'LogMembersUpdated'			=> 'Anggota kumpulan pengguna dikemas kini',
	'LogMemberAdded'			=> 'Anggota ##%1## ditambah kepada kumpulan ##%2##',
	'LogMemberRemoved'			=> 'Anggota ##%1## dibuang daripada kumpulan ##%2##',
	'LogGroupCreated'			=> 'Mewujudkan kumpulan baharu ##%1##',
	'LogGroupRenamed'			=> 'Kumpulan ##%1## dinamakan semula kepada ##%2##',
	'LogGroupRemoved'			=> 'Kumpulan ##%1## dibuang',

	'GroupsMembersFor'			=> 'Anggota bagi Kumpulan',
	'GroupsDescription'			=> 'Penerangan',
	'GroupsModerator'			=> 'Moderator',
	'GroupsOpen'				=> 'Terbuka',
	'GroupsActive'				=> 'Aktif',
	'GroupsTip'					=> 'Klik untuk menyunting Kumpulan',
	'GroupsUpdated'				=> 'Kumpulan dikemas kini',
	'GroupsAlreadyExists'		=> 'Kumpulan ini sudah wujud.',
	'GroupsAdded'				=> 'Kumpulan berjaya ditambah.',
	'GroupsRenamed'				=> 'Kumpulan berjaya dinamakan semula.',
	'GroupsDeleted'				=> 'Kumpulan %1 dan semua halaman berkaitan telah dipadam daripada pangkalan data.',
	'GroupsAdd'					=> 'Tambah kumpulan baharu',
	'GroupsRename'				=> 'Tukar nama kumpulan %1 kepada',
	'GroupsRenameInfo'			=> '* Nota: Perubahan akan memberi kesan kepada semua halaman yang ditetapkan kepada kumpulan itu.',
	'GroupsDelete'				=> 'Adakah anda pasti mahu membuang kumpulan %1?',
	'GroupsDeleteInfo'			=> '* Nota: Perubahan akan memberi kesan kepada semua anggota yang ditetapkan kepada kumpulan itu.',
	'GroupsIsSystem'			=> 'Kumpulan %1 milik sistem dan tidak boleh dibuang.',
	'GroupsStoreButton'			=> 'Simpan Kumpulan',
	'GroupsEditInfo'			=> 'Untuk menyunting senarai kumpulan pilih butang radio.',

	'GroupAddMember'			=> 'Tambah anggota',
	'GroupRemoveMember'			=> 'Buang Anggota',
	'GroupAddNew'				=> 'Tambah kumpulan',
	'GroupEdit'					=> 'Sunting Kumpulan',
	'GroupDelete'				=> 'Buang Kumpulan',

	'MembersAddNew'				=> 'Tambah anggota baharu',
	'MembersAdded'				=> 'Anggota baharu berjaya ditambah kepada kumpulan.',
	'MembersRemove'				=> 'Adakah anda pasti mahu membuang anggota %1?',
	'MembersRemoved'			=> 'Anggota itu telah dibuang daripada kumpulan.',

	// Statistics module
	'DbStatSection'				=> 'Statistik Pangkalan Data',
	'DbTable'					=> 'Jadual',
	'DbRecords'					=> 'Rekod',
	'DbSize'					=> 'Saiz',
	'DbIndex'					=> 'Indeks',
	'DbTotal'					=> 'Jumlah',

	'FileStatSection'			=> 'Statistik Sistem Fail',
	'FileFolder'				=> 'Folder',
	'FileFiles'					=> 'Fail',
	'FileSize'					=> 'Saiz',
	'FileTotal'					=> 'Jumlah',

	// Sysinfo module
	'SysInfo'					=> 'Maklumat versi:',
	'SysParameter'				=> 'Parameter',
	'SysValues'					=> 'Nilai',

	'WackoVersion'				=> 'WackoWiki',
	'LastWackoUpdate'			=> 'Kemas kini terakhir',
	'ServerOS'					=> 'OS',
	'ServerName'				=> 'Nama pelayan',
	'WebServer'					=> 'Pelayan web',
	'HttpProtocol'				=> 'Protokol HTTP',
	'DbVersion'					=> 'Pangkalan data',
	'SqlModesGlobal'			=> 'Mod SQL Global',
	'SqlModesSession'			=> 'Mod SQL Sesi',
	'IcuVersion'				=> 'ICU',
	'PhpVersion'				=> 'PHP',
	'MemoryLimit'				=> 'Memori',
	'UploadFilesizeMax'			=> 'Saiz fail muat naik maksimum',
	'PostMaxSize'				=> 'Saiz post maksimum',
	'MaxExecutionTime'			=> 'Masa pelaksanaan maksimum',
	'SessionPath'				=> 'Laluan sesi',
	'PhpDefaultCharset'			=> 'Set aksara lalai PHP',
	'GZipCompression'			=> 'Mampatan GZip',
	'PhpExtensions'				=> 'Sambungan PHP',
	'ApacheModules'				=> 'Modul Apache',

	// DB repair module
	'DbRepairSection'			=> 'Baiki Pangkalan Data',
	'DbRepair'					=> 'Baiki Pangkalan Data',
	'DbRepairInfo'				=> 'Skrip ini boleh mencari beberapa masalah pangkalan data yang biasa dan membaikinya. Pembaikan boleh mengambil masa, jadi sila bersabar.',

	'DbOptimizeRepairSection'	=> 'Baiki dan Optimumkan Pangkalan Data',
	'DbOptimizeRepair'			=> 'Baiki dan Optimumkan Pangkalan Data',
	'DbOptimizeRepairInfo'		=> 'Skrip ini juga boleh cuba mengoptimumkan pangkalan data. Ini meningkatkan prestasi dalam sesetengah keadaan. Pembaikan dan pengoptimuman pangkalan data boleh mengambil masa yang lama dan pangkalan data akan dikunci semasa pengoptimuman.',

	'TableOk'					=> 'Jadual %1 dalam keadaan baik.',
	'TableNotOk'				=> 'Jadual %1 tidak dalam keadaan baik. Ia melaporkan ralat berikut: %2. Skrip ini akan cuba membaiki jadual ini&hellip;',
	'TableRepaired'				=> 'Jadual %1 berjaya dibaiki.',
	'TableRepairFailed'			=> 'Gagal membaiki jadual %1. <br>Ralat: %2',
	'TableAlreadyOptimized'		=> 'Jadual %1 sudah dioptimumkan.',
	'TableOptimized'			=> 'Jadual %1 berjaya dioptimumkan.',
	'TableOptimizeFailed'		=> 'Gagal mengoptimumkan jadual %1. <br>Ralat: %2',
	'TableNotRepaired'			=> 'Sesetengah masalah pangkalan data tidak dapat dibaiki.',
	'RepairsComplete'			=> 'Pembaikan selesai',

	// Inconsistencies module
	'InconsistenciesInfo'		=> 'Papar dan baiki ketidakselarasan, padam atau tetapkan rekod yatim kepada pengguna / nilai baharu.',
	'Inconsistencies'			=> 'Ketidakselarasan',
	'CheckDatabase'				=> 'Pangkalan data',
	'CheckDatabaseInfo'			=> 'Menyemak ketidakselarasan rekod dalam pangkalan data.',
	'CheckFiles'				=> 'Fail',
	'CheckFilesInfo'			=> 'Menyemak fail yang ditinggalkan, fail yang tiada rujukan yang tinggal dalam jadual fail.',
	'Records'					=> 'Rekod',
	'InconsistenciesNone'		=> 'Tiada Ketidakselarasan Data ditemui.',
	'InconsistenciesDone'		=> 'Ketidakselarasan Data diselesaikan.',
	'InconsistenciesRemoved'	=> 'Ketidakselarasan dibuang',
	'Check'						=> 'Semak',
	'Solve'						=> 'Selesaikan',

	// Bad Behaviour module
	'BbInfo'					=> 'Mengesan dan menyekat akses web yang tidak dikehendaki, menolak spambot automatik daripada akses.<br>Untuk maklumat lanjut, sila lawati laman utama %1.',
	'BbEnable'					=> 'Dayakan Bad Behaviour:',
	'BbEnableInfo'				=> 'Semua tetapan lain boleh diubah dalam folder konfigurasi %1.',
	'BbStats'					=> 'Bad Behaviour telah menyekat %1 cuba akses dalam 7 hari yang lalu.',

	'BbSummary'					=> 'Ringkasan',
	'BbLog'						=> 'Log',
	'BbSettings'				=> 'Tetapan',
	'BbWhitelist'				=> 'Senarai putih',

	// --> Log
	'BbHits'					=> 'Hit',
	'BbRecordsFiltered'			=> 'Memaparkan %1 daripada %2 rekod yang ditapis oleh',
	'BbStatus'					=> 'Status',
	'BbBlocked'					=> 'Disekat',
	'BbPermitted'				=> 'Dibenarkan',
	'BbIp'						=> 'IP',
	'BbGetPost'					=> 'GET/POST',
	'BbUri'						=> 'URI',
	'BbRecordsAll'				=> 'Memaparkan kesemua %1 rekod',
	'BbShow'					=> 'Papar',
	'BbIpDateStatus'			=> 'IP/Tarikh/Status',
	'BbHeaders'					=> 'Pengepala',
	'BbEntity'					=> 'Entiti',

	'BbSearchPlaceholder'        => 'Cari UA, URI, IP, hos, support_key, status…',
	'BbFilterAnyCategory'        => 'Mana-mana kategori',
	'BbFilterAnyMethod'          => 'Mana-mana kaedah',
	'BbFilterAnyStatus'          => 'Mana-mana status',
	'BbFilterBlockedOnly'        => 'Disekat sahaja',
	'BbFilterPermittedOnly'      => 'Dibenarkan sahaja',
	'BbFilterApply'              => 'Guna',
	'BbFilterClear'              => 'Kosongkan penapis',
	'BbChipSearch'               => 'Cari',
	'BbChipCategory'             => 'Kategori',
	'BbChipMethod'               => 'Kaedah',
	'BbChipStatus'               => 'Status',
	'BbChipRemove'               => 'Buang penapis ini',
	'BbFilterByCategory'         => 'Tapis mengikut kategori ini',
	'BbSearchBySupportKey'       => 'Cari kunci sokongan ini',

	// === Check flag (operator-marked records, exempt from autodelete) ===
	'BbFilterAnyCheck'         => 'Mana-mana status semakan',
	'BbFilterCheckedOnly'      => 'Disemak sahaja',
	'BbFilterUncheckedOnly'    => 'Belum disemak sahaja',
	'BbChipCheck'              => 'Status semakan',
	'BbChecked'                => 'disemak',
	'BbUnchecked'              => 'belum disemak',
	'BbActionCheck'            => 'semak',
	'BbActionUncheck'          => 'batal semak',
	'BbRowChecked'             => 'Entri log ditandakan sebagai disemak',
	'BbRowUnchecked'           => 'Semakan entri log dibatalkan',
	'BbRowCheckedHint'         => 'Rekod ini telah disemak — dikecualikan daripada pembersihan automatik',
	'BbRowUncheckedHint'       => 'Tandakan rekod ini untuk mengekalkannya semasa pembersihan automatik',
	'BbBulkCheckSelected'      => 'Tandakan disemak',
	'BbBulkUncheckSelected'    => 'Buang tanda disemak',
	'BbBulkChecked'            => '%1 entri ditandakan sebagai disemak',
	'BbBulkUnchecked'          => 'Tanda %1 entri dibuang',

	// --> Whitelist
	'BbOptionsSaved'			=> 'Pilihan disimpan.',
	'BbWhitelistHint'			=> 'Senarai putih yang tidak sesuai AKAN mendedahkan anda kepada spam, atau menyebabkan Bad Behaviour berhenti berfungsi sepenuhnya! JANGAN SENARAI PUTIH melainkan anda 100% YAKIN bahawa anda patut.',
	'BbIpAddress'				=> 'Alamat IP',
	'BbIpAddressInfo'			=> 'Alamat IP atau julat alamat dalam format CIDR untuk diletakkan dalam senarai putih (satu setiap baris)',
	'BbUrl'						=> 'URL',
	'BbUrlInfo'					=> 'Fragmen URL yang bermula dengan / selepas nama hos laman web anda (satu setiap baris)',
	'BbUserAgent'				=> 'Agen Pengguna',
	'BbUserAgentInfo'			=> 'Rentetan agen pengguna untuk diletakkan dalam senarai putih (satu setiap baris)',

	// --> Settings
	'BbSettingsUpdated'			=> 'Tetapan Bad Behaviour dikemas kini',
	'BbLogRequest'				=> 'Mencatat permintaan HTTP',
	'BbLogVerbose'				=> 'Terperinci',
	'BbLogNormal'				=> 'Normal (disyorkan)',
	'BbLogOff'					=> 'Jangan catat (tidak disyorkan)',
	'BbSecurity'				=> 'Keselamatan',
	'BbStrict'					=> 'Semakan ketat',
	'BbStrictInfo'				=> 'menyekat lebih banyak spam tetapi mungkin menyekat sesetengah orang',
	'BbOffsiteForms'			=> 'Benarkan penghantaran borang dari laman web lain',
	'BbOffsiteFormsInfo'		=> 'diperlukan untuk OpenID; menambah spam yang diterima',
	'BbHttpbl'					=> 'http:BL',
	'BbHttpblInfo'				=> 'Untuk menggunakan ciri http:BL Bad Behaviour, anda mesti mempunyai %1',
	'BbHttpblKey'				=> 'Kunci Akses http:BL',
	'BbHttpblThreat'			=> 'Aras Ancaman Minimum (25 disyorkan)',
	'BbHttpblMaxage'			=> 'Umur Data Maksimum (30 disyorkan)',
	'BbReverseProxy'			=> 'Proksi Songsangan / Pengimbang Beban',
	'BbReverseProxyInfo'		=> 'Jika anda menggunakan Bad Behaviour di sebalik proksi songsangan, pengimbang beban, pemecut HTTP, cache kandungan atau teknologi yang serupa, dayakan pilihan Proksi Songsangan.<br>Jika anda mempunyai rantaian dua atau lebih proksi songsangan antara pelayan anda dan Internet awam, anda mesti menentukan <em>semua</em> julat alamat IP (dalam format CIDR) bagi semua pelayan proksi, pengimbang beban, dll. anda. Jika tidak, Bad Behaviour mungkin tidak dapat menentukan alamat IP sebenar pelanggan.<br>Selain itu, pelayan proksi songsangan anda mesti menetapkan alamat IP pelanggan Internet yang menerima permintaan itu dalam satu pengepala HTTP. Jika anda tidak menentukan pengepala, %1 akan digunakan. Kebanyakan pelayan proksi sudah menyokong X-Forwarded-For dan anda hanya perlu memastikan ia didayakan pada pelayan proksi anda. Beberapa nama pengepala lain yang lazim digunakan termasuk %2 dan %3.',
	'BbReverseProxyEnable'		=> 'Dayakan Proksi Songsangan',
	'BbReverseProxyHeader'		=> 'Pengepala yang mengandungi alamat IP pelanggan Internet',
	'BbReverseProxyAddresses'	=> 'Alamat IP atau julat alamat dalam format CIDR bagi pelayan proksi anda (satu setiap baris)',

	'BbBehavioral'           => 'Analisis Tingkah Laku',
	'BbEnableBehavioral'     => 'Dayakan analisis tingkah laku (ketinggalan kadar, UA/IP berputar)',
	'BbEnableBehavioralInfo' => 'Menjejak corak permintaan mengikut sesi. Selamat untuk dibiarkan didayakan.',
	'BbEnableFingerprinting' => 'Dayakan cap jari TLS/HTTP/2 (JA3, H2, susunan pengepala)',
	'BbEnableFingerprintingInfo' => 'Menyekat cap jari buruk yang diketahui sahaja. Memerlukan enable_fingerprinting=true. Boleh menyebabkan keputusan positif palsu pada pelayar/proksi lama.',
	'BbInspectJson'          => 'Periksa badan permintaan JSON untuk serangan',
	'BbInspectJsonInfo'      => 'AMARAN: Memecahkan API AJAX/JSON (markup wiki, petikan kod mencetuskan keputusan positif palsu). Biarkan MATI.',
	'BbInspectMultipart'     => 'Periksa badan multipart/form-data untuk serangan',
	'BbInspectMultipartInfo' => 'AMARAN: Memecahkan muat naik fail. Biarkan MATI.',

	'BbEnableClientHints'      => 'Dayakan Pengesahan Client Hints',
	'BbEnableClientHintsInfo'  => 'Sahkan pengepala Sec-CH-UA terhadap User-Agent untuk mengesan pelayar yang dipalsukan (Chrome 89+).',
	'BbEnableAgentic'          => 'Dayakan Pengesanan Tingkah Laku Ejen AI',
	'BbEnableAgenticInfo'      => 'Mengesan corak ejen AI: fikir-lalu-dapatkan, navigasi bukan linear, sasaran tepat.',
	'BbStrictSearchEngines'    => 'Enjin carian ketat',
	'BbStrictSearchEnginesInfo' => 'Guna semakan lebih ketat terhadap bot enjin carian yang belum disahkan (Googlebot, Bingbot, …) sebelum membiarkan mereka lalu.',
	'BbEnableDynamicIp'        => 'Dayakan Pengambilan Julat IP Dinamik',
	'BbEnableDynamicIpInfo'    => 'Ambil julat IP rasmi daripada Google, Bing, OpenAI, Anthropic, Apple, dll. (cache 24j, fallback lapuk 7 hari).',

	'BbAiCrawlers'           => 'Kawalan Perayap AI',
	'BbBlockUnverifiedAi'    => 'Sekat perayap AI yang belum disahkan',
	'BbBlockUnverifiedAiInfo' => 'Menyekat perayap AI yang gagal pengesahan DNS/IP (bot yang dipalsukan).',
	'BbStrictAi'             => 'Mod AI ketat (sekat walaupun AI yang disahkan tetapi tidak dibenarkan)',
	'BbStrictAiInfo'         => 'Menyekat SEMUA perayap AI yang tiada dalam senarai dibenarkan, walaupun disahkan.',
	'BbAllowedAiCrawlers'    => 'Token perayap AI yang dibenarkan (satu setiap baris)',
	'BbAllowedAiCrawlersInfo' => 'Token: GPTBot, ClaudeBot, Google-Extended, PerplexityBot, Meta-ExternalAgent, Applebot-Extended, CCBot, ia_archiver',

	'BbDnsbl'                => 'DNSBL / http:BL',
	'BbDnsblEnabled'         => 'Dayakan semakan DNSBL',
	'BbDnsblLists'           => 'Senarai DNSBL (satu setiap baris)',
	'BbDnsblListsInfo'       => 'Lalai: zen.spamhaus.org, bl.spamcop.net',

	'BbRateLimits'           => 'Pengehadan Kadar',
	'BbRateLimitEnabled'     => 'Dayakan pengehadan kadar',
	'BbRateGlobalRequests'   => 'Permintaan global setiap tempoh',
	'BbRateGlobalWindow'     => 'Tempoh global (saat)',
	'BbRatePerMinuteRequests'=> 'Permintaan setiap minit',
	'BbRatePerMinuteWindow'  => 'Tempoh setiap minit (saat)',
	'BbRatePostRequests'     => 'Permintaan POST setiap tempoh',
	'BbRatePostWindow'       => 'Tempoh POST (saat)',
	'BbRateLoginRequests'    => 'Permintaan log masuk setiap tempoh',
	'BbRateLoginWindow'      => 'Tempoh log masuk (saat)',

	'BbChallenge'            => 'Sistem Cabaran',
	'BbChallengeEnabled'     => 'Dayakan cabaran',
	'BbChallengeProvider'    => 'Pembekal cabaran',
	'BbChallengeSiteKey'     => 'Kunci laman',
	'BbChallengeSecretKey'   => 'Kunci rahsia',
	'BbRecaptchaMinScore'    => 'Skor minimum reCAPTCHA v3',

	'BbPerformance'          => 'Prestasi',
	'BbSkipExtensions'       => 'Sambungan yang dilangkau (satu setiap baris)',
	'BbSkipPaths'            => 'Awalan laluan yang dilangkau (satu setiap baris)',

	'BbGeoip'                => 'Sekatan GeoIP / ASN',
	'BbGeoipEnabled'         => 'Dayakan carian GeoIP',
	'BbGeoipDbPath'          => 'Laluan pangkalan data MaxMind',
	'BbBlockedCountries'     => 'Negara yang disekat (kod ISO, satu setiap baris)',
	'BbBlockedAsns'          => 'ASN yang disekat (satu setiap baris)',

	'BbBlockPage'                  => 'Halaman Sekatan',
	'BbShowDetailedBlockPage'      => 'Papar halaman sekatan terperinci',
	'BbShowDetailedBlockPageInfo'  => 'Papar sebab, URI permintaan dan kunci sokongan teknikal pada halaman sekatan. Disyorkan untuk sistem sebenar.',
	'BbShowContactInfo'            => 'Papar maklumat hubungan pada halaman sekatan',
	'BbShowContactInfoInfo'        => 'Papar e-mel pentadbir pada halaman sekatan (hanya berkesan apabila halaman sekatan terperinci didayakan).',
	'BbSettingsSaveFailed'         => 'Gagal menyimpan tetapan Bad Behaviour',

	// === Basic section ===
	'BbBasicSection'      => 'Tetapan asas',
	'BbAdvancedSection'   => 'Tetapan lanjutan',
	'BbAdvancedHint'      => 'Kebanyakan pengendali tidak perlu mengubah ini.',

	// === Basic knobs ===
	'BbPreset'            => 'Tetapan bot',
	'BbPresetInfo'        => 'Bot yang mana untuk dikenali. "minimal" (lalai) adalah terpantas; "full" adalah paling teliti.',
	'BbStrictness'        => 'Sikap sekatan',
	'BbStrictnessInfo'    => 'mod pantau sahaja mencatat tetapi tidak menyekat sebarang; normal menyekat penyerang disahkan; ketat menyekat secara agresif.',
	'BbLoggingMode'       => 'Pencatatan',
	'BbLoggingModeInfo'   => 'Normal (disyorkan), Terperinci (mencatatkan setiap permintaan), Mati',
	'BbLogModeNormal'     => 'Biasa',
	'BbLogModeVerbose'    => 'Terperinci',
	'BbLogModeOff'        => 'Mati',
	'BbBehindProxy'       => 'Laman berada di sebalik proksi songsangan atau CDN',
	'BbBehindProxyInfo'   => 'Dayakan jika berada di sebalik Cloudflare, AWS, GCP, Fastly, dll. Anda mesti menambah julat IP proksi dalam Lanjutan — tanpanya, alamat IP pelanggan sebenar tidak dapat ditentukan.',

	// === Advanced section headers ===
	'BbAdvCore'           => 'Teras',
	'BbAdvReverseProxy'   => 'Proksi Songsangan',
	'BbAdvAiCrawlers'     => 'Perayap AI',
	'BbAdvBotCategories'  => 'Kategori Bot',
	'BbAdvDnsVerification'=> 'Pengesahan DNS',
	'BbAdvRateLimits'     => 'Pengehadan Kadar',
	'BbAdvHeadDetection'  => 'Pengesanan Permintaan HEAD',
	'BbAdvAssetScraping'  => 'Pengesahan Pengikisan Aset',
	'BbAdvDynamicIp'      => 'Julat IP Dinamik',
	'BbAdvOnDemandRefresh'=> 'Kemas Kinian IP Atas Permintaan',
	'BbAdvHttpbl'         => 'Project Honeypot http:BL',
	'BbAdvDnsbl'          => 'DNSBL',
	'BbAdvChallenge'      => 'Cabaran / CAPTCHA',
	'BbAdvPerformance'    => 'Prestasi',
	'BbAdvGeoip'          => 'Sekatan GeoIP / ASN',
	'BbAdvFingerprints'   => 'Cap Jari TLS / HTTP/2',
	'BbAdvCustomRules'    => 'Peraturan Tersuai',
	'BbAdvBlockPage'      => 'Halaman Sekatan',

	// === on_demand_ip_refresh cloud providers ===
	'BbCloudProviderAws'        => 'AWS',
	'BbCloudProviderCloudflare' => 'Cloudflare',
	'BbCloudProviderFastly'     => 'Fastly',
	'BbCloudProviderGcp'        => 'Google Cloud',
	'BbCloudProvidersInfo'      => 'Hadkan kemas kini atas permintaan kepada pembekal tertentu. Kosong = kesemua empat.',

	// === Log retention ===
	'BbAdvLogRetention'              => 'Pengekalan Log',
	'BbLogRetentionEnabled'          => 'Dayakan pembersihan log automatik',
	'BbLogRetentionEnabledInfo'      => 'Buang baris log secara berkala yang lebih lama daripada tempoh pengekalan. Disyorkan untuk laman tanpa akses cron.',
	'BbLogRetentionMaxAgeDays'       => 'Tempoh pengekalan (hari)',
	'BbLogRetentionMaxAgeDaysInfo'   => 'Baris yang lebih lama daripada ini akan dibuang. Lalai: 7. Nilai biasa: 7, 14, 30, 90.',
	'BbLogRetentionMaxRows'          => 'Bilangan baris maksimum (0 = tiada had)',
	'BbLogRetentionMaxRowsInfo'      => 'Jika ditetapkan, baris tertua dibuang setiap kali jadual melebihi saiz ini, tanpa mengira umurnya. Berguna untuk laman dengan trafik tinggi.',
	'BbLogRetentionProbability'       => 'Penyebut kebarangkalian (1 dalam N)',
	'BbLogRetentionProbabilityInfo'   => '1 dalam N permintaan menyemak getah kekal. Lebih tinggi = beban pangkalan data lebih kecil. Lalai: 1000.',
	'BbLogRetentionMinInterval'      => 'Selang minimum antara pembersihan (saat)',
	'BbLogRetentionMinIntervalInfo'  => 'Had bawah keras bagi kerapian pembersihan. Lalai: 21600 (6j).',
	'BbLogRetentionLockTtl'          => 'TTL kunci pembersihan (saat)',
	'BbLogRetentionLockTtlInfo'      => 'Tempoh mutex pembersihan dipegang. Lalai: 600 (10 min).',

	// === misc new fields ===
	'BbDnsVerificationEnabled'  => 'Dayakan pengesahan DNS',
	'BbDnsVerificationInfo'     => 'Sahkan tuntutan bot (cth. Googlebot) dengan carian DNS terbalik. Menangkap bot yang dipalsukan.',
	'BbDnsTimeoutMs'            => 'Tamat masa carian DNS (ms)',
	'BbDnsPositiveTtl'          => 'TTL cache positif (saat)',
	'BbDnsNegativeTtl'          => 'TTL cache negatif (saat)',
	'BbDnsRequireForward'       => 'Wajibkan pengesahan ke hadapan (PTR + padanan rekod A)',
	'BbDnsRequireForwardInfo'   => 'Menangkap pemalsuan PTR tetapi menambah kependendan dan risiko FP IPv6.',

	'BbHeadRefererExemptPaths'  => 'Laluan bebas HEAD (satu setiap baris)',
	'BbHeadRefererExemptInfo'   => 'Laluan yang sah tanpa Referer bagi HEAD (cth. /api/, /wp-json/).',

	'BbAssetExtensionsLabel'    => 'Sambungan aset yang dilindungi (satu setiap baris)',
	'BbAssetExtensionsInfo'     => 'Jenis fail yang diawasi bagi pengikisan langsung tanpa muat naik halaman.',

	'BbOnDemandBotIds'          => 'ID bot yang dikemas kini (kosong = semua)',
	'BbOnDemandBotIdsInfo'      => 'Hadkan kemas kini kepada bot tertentu. Biarkan kosong untuk mengemas kini semua bot berdaftar.',
	'BbOnDemandProbability'     => 'Penyebut kebarangkalian (1 dalam N)',
	'BbOnDemandMinAge'          => 'Umur cache minimum (saat)',
	'BbOnDemandLockTtl'         => 'TTL kunci (saat)',
	'BbOnDemandCacheTtl'        => 'TTL cache (saat)',
	'BbOnDemandFeedTimeout'     => 'Tamat masa pengambilan feed (saat)',

	'BbDynamicIpTtl'            => 'TTL cache (saat)',
	'BbDynamicIpFeeds'          => 'Feed yang dikemas kini (satu setiap baris)',

	// === Time-window selector / dashboards ===
	'BbLastSeen'             => 'Terakhir dilihat',
	'BbSeverity'             => 'Keterukan',
	'BbStatusBreakdown'      => 'Pecahan status',
	'BbBotBreakdown'         => 'Pecahan bot',
	'BbTopBlocked'           => 'IP teratas yang ditolak',
	'BbGeoSummary'           => 'Ringkasan geografi',
	'BbCountry'              => 'Negara',
	'BbAsn'                  => 'ASN',
	'BbVerifiedPct'          => '% disahkan',
	'BbNoData'               => 'Tiada data untuk tempoh yang dipilih',
	'BbCategory'             => 'Kategori',
	'BbResponseTime'         => 'Masa maklum balas',
	'BbDateCol'              => 'Masa / IP / Status',
	'BbSelectRow'            => 'Pilih baris',

	// === Active-filter chips ===
	'BbChipSlow'             => 'Lambat sahaja',
	'BbChipDate'             => 'Julat tarikh',
	'BbChipResolved'         => 'Diselesaikan',
	'BbChipStatusCode' => 'Kod status',
	'BbChipIp'         => 'IP',
	'BbChipUa'         => 'UA',
	'BbChipUri'        => 'URI',
	'BbChipJa3'        => 'JA3',
	'BbChipAsn'        => 'ASN',
	'BbChipCountry'    => 'Negara',

	// === Manage view additions ===
	'BbViewHeaders'          => 'Lihat pengepala',
	'BbViewBody'             => 'Lihat badan',
	'BbViewContentLabel'     => 'Kandungan',
	'BbViewModeFull'         => 'Penuh (sentiasa dipaparkan)',
	'BbViewModeTeaser'       => 'Ikhtisar (klik untuk membesar)',
	'BbViewModeHidden'       => 'Tersembunyi (paparkan atas permintaan)',
	'BbHide'                 => 'sembunyi',
	'BbChars'                => 'aksara',

	// === Custom rules ===
	'BbCustomRules'                => 'Peraturan Tersuai',
	'BbCustomRulesLabel'           => 'Peraturan tersuai (satu objek JSON setiap baris)',
	'BbCustomRulesInfo'            => 'Setiap baris ialah objek JSON dengan kunci: type (ip|ua_regex|ua_contains|asn|country|header), value, action (allow|block|challenge|log), dan id. Contoh: {"type":"ua_regex","value":"/Googlebot/i","action":"log","id":"audit_googlebot"}',

	// === Body scan ===
	'BbBodyScanSkipFields'         => 'Medan yang dilangkau semakan badan',
	'BbBodyScanSkipFieldsInfo'     => 'Satu nama medan setiap baris. Medan yang disenaraikan dilangkau semasa pemeriksaan badan SQL/XSS.',

	// === Advanced filters ===
	'BbAdvancedFilters'     => 'Penapis lanjutan',
	'BbDateFrom'            => 'Dari',
	'BbDateTo'              => 'Ke',
	'BbJa3'                 => 'Hash JA3',
	'BbSlowOnly'            => 'Permintaan lambat sahaja (>1s)',

	// === Resolved workflow ===
	'BbResolvedActive'      => 'Aktif sahaja',
	'BbResolvedOnly'        => 'Diselesaikan sahaja',
	'BbResolvedAll'         => 'Aktif + diselesaikan',
	'BbResolved'            => 'diselesaikan',
	'BbActionResolve'       => 'selesaikan',
	'BbActionUnresolve'     => 'batal selesaikan',
	'BbRowResolved'         => 'Entri log ditandakan sebagai diselesaikan',
	'BbRowUnresolved'       => 'Entri log ditandakan sebagai belum diselesaikan',

	// === Bulk actions ===
	'BbBulkDeleteSelected'      => 'Padam yang dipilih',
	'BbBulkWhitelistSelected'   => 'Letakkan IP dalam senarai putih',
	'BbBulkResolveSelected'     => 'Tandakan diselesaikan',
	'BbBulkUnresolveSelected'   => 'Tandakan belum diselesaikan',
	'BbBulkHint'                => 'Tandakan baris dahulu, kemudian klik sesuatu tindakan.',
	'BbNoItemsSelected'         => 'Tiada item dipilih',
	'BbBulkDeleted'             => '%1 entri log dipadam',
	'BbBulkWhitelisted'         => '%1 IP ditambah pada senarai putih',
	'BbBulkResolved'            => '%1 entri ditandakan sebagai diselesaikan',
	'BbBulkUnresolved'          => '%1 entri ditandakan sebagai belum diselesaikan',
	'BbMarkAll'                 => 'Tandakan semua baris pada halaman ini',
	'BbMarkNone'                => 'Buang tanda semua baris',

	'BbBulkFailed'              => 'Tidak dapat mengemas kini baris yang dipilih. Semak pangkalan data atau cuba lagi.',
	'BbBulkWhitelistedNone'     => 'Tiada IP baharu ditambah — semua IP yang dipilih sudah ada dalam senarai putih.',

	// === Verified badge ===
	'BbVerified'             => 'disahkan',
	'BbUnverified'           => 'belum disahkan',

	// === ResultCode enum mapping (BbStatus_<code>) ===
	'BbStatus_allowed'                    => 'Permintaan dibenarkan',
	'BbStatus_blocked.bot'                => 'Bot yang diketahui disekat',
	'BbStatus_blocked.ai_crawler'         => 'Perayap AI disekat',
	'BbStatus_blocked.seo_crawler'        => 'Perayap SEO disekat',
	'BbStatus_blocked.malicious_ua'       => 'User-Agent berniat jahat',
	'BbStatus_blocked.attack_pattern'     => 'Payload serangan dikesan',
	'BbStatus_blocked.dnsbl'              => 'Padanan DNSBL',
	'BbStatus_blocked.httpbl'             => 'Padanan http:BL',
	'BbStatus_blocked.behavioral'         => 'Kelonggaran tingkah laku',
	'BbStatus_blocked.fingerprint'        => 'Cap jari buruk',
	'BbStatus_blocked.rate_limit'         => 'Had kadar dilampaui',
	'BbStatus_blocked.custom_rule'        => 'Padanan peraturan tersuai',
	'BbStatus_blocked.geoip'              => 'Sekatan GeoIP',
	'BbStatus_blocked.residential_proxy'  => 'Proksi kediaman disekat',
	'BbStatus_challenge.required'         => 'Cabaran diperlukan',
	'BbStatus_challenge.failed'           => 'Cabaran gagal',
	'BbStatus_error.internal'             => 'Ralat dalaman',
	'BbStatus_error.configuration'        => 'Ralat konfigurasi',

	// === Time-window tabs ===
	'BbWindow24h' => '24 jam terakhir',
	'BbWindow7d'  => '7 hari terakhir',
	'BbWindow30d' => '30 hari terakhir',
	'BbWindowAll' => 'Sepanjang masa',

	// === Preset dropdown ===
	'BbPresetMinimal'        => 'Minimal (lalai)',
	'BbPresetFull'           => 'Penuh',
	'BbPresetVerifiedOnly'   => 'Disahkan sahaja',
	'BbPresetNoAi'           => 'Tiada AI',
	'BbPresetNoSeo'          => 'Tiada SEO',
	'BbPresetEuOnly'         => 'EU sahaja',
	'BbPresetHumanOnly'      => 'Manusia sahaja',
	'BbPresetCustom'         => 'Tersuai',

	// === Strictness dropdown ===
	'BbStrictnessMonitorOnly' => 'Pantau sahaja',
	'BbStrictnessNormal'      => 'Biasa',
	'BbStrictnessStrict'      => 'Ketat',

	// === Challenge provider dropdown ===
	'BbChallengeProviderBuiltin'   => 'Terbina dalam (PoW)',
	'BbChallengeProviderHcaptcha'  => 'hCaptcha',
	'BbChallengeProviderRecaptcha' => 'reCAPTCHA v3',
	'BbChallengeProviderTurnstile' => 'Cloudflare Turnstile',

	// === Head Request Detection (newly translated form labels) ===
	'BbEnableHeadRequest'        => 'Dayakan pengesanan permintaan head',
	'BbHeadRequireReferer'       => 'Wajibkan Referer bagi HEAD',
	'BbHeadFloodThreshold'       => 'Ambang limpahan (mengikut sesi)',
	'BbHeadProbeThreshold'       => 'Ambang probe (mengikut IP / 5 min)',

	// === Asset Scraping (newly translated form labels) ===
	'BbEnableAssetScraping'        => 'Dayakan pengesanan pengikisan aset',
	'BbAssetNoRefererThreshold'    => 'Ambang tanpa referer (mengikut IP / jam)',
	'BbAssetOnlySessionThreshold'  => 'Ambang sesi aset sahaja',
	'BbAssetPatternThreshold'      => 'Ambang corak berurutan (mengikut IP / 5 min)',

	// === Dynamic IP Ranges ===
	'BbEnableDynamicIpRanges' => 'Dayakan julat IP dinamik',

	// === On-demand IP Refresh ===
	'BbEnableOnDemandRefresh'    => 'Dayakan kemas kini atas permintaan',
	'BbOnDemandRefreshInfo'      => 'Kemas kini cache julat IP semasa permintaan. Gunakan apabila anda tiada akses cron.',
	'BbOnDemandBotIdsPlaceholder' => 'googlebot, gptbot, claude…',

	// === Fingerprint field labels ===
	'BbFpBadJa3'          => 'JA3 buruk',
	'BbFpBadH2'           => 'H2 buruk',
	'BbFpBotHeaderOrders' => 'Susunan Pengepala Bot',
	'BbFpExpectedJa3'     => 'JA3 yang dijangka',

	// === Bot category list titles + hint ===
	'BbListBlocked'   => 'Disekat',
	'BbListChallenge' => 'Cabaran (CAPTCHA)',
	'BbListLogOnly'   => 'Log sahaja (tiada penguatkuasaan)',
	'BbListAllowed'   => 'Secara khusus dibenarkan',
	'BbListHint'      => 'Kategori dalam senarai ini menerima tindakan tanpa mengira lalai kategori.',

	// === Bot category dropdown labels (manage filter) ===
	'BbCatSearchEngine'    => 'Enjin Carian',
	'BbCatAiCrawler'       => 'Perayap AI',
	'BbCatSocialCrawler'   => 'Perayap Sosial',
	'BbCatSeoCrawler'      => 'Perayap SEO',
	'BbCatArchiveCrawler'  => 'Perayap Arkib',
	'BbCatMonitoring'      => 'Pemantauan',
	'BbCatFeedReader'      => 'Pembaca Feed',
	'BbCatShoppingCrawler' => 'Perayap Belian',
	'BbCatCloudInfra'      => 'Infrastruktur Awan',
	'BbCatSecurityScanner' => 'Pengimbas Keselamatan',
	'BbCatResidentialProxy'=> 'Proksi Kediaman',
	'BbCatMalicious'       => 'Berniat Jahat',
	'BbCatUnknown'         => 'Tidak diketahui',

	// === Placeholders ===
	'BbJa3Placeholder' => 'Hash 32 aksara',

	// === Summary severity group labels ===
	'BbSevAttackPatterns' => 'Corak serangan',
	'BbSevChallenges'     => 'Cabaran dikeluarkan',
	'BbSevPermitted'      => 'Dibenarkan',
	'BbSevErrors'         => 'Ralat',

	// === Summary table column (was used but missing from set) ===
	'BbCategories' => 'Kategori',

	'BbResultBreakdown'    => 'Pecahan hasil',
	'BbBreakdownBlocked'   => 'Disekat',
	'BbBreakdownMonitored' => 'Dipantau',
	'BbBreakdownAllowed'   => 'Dibenarkan',
	'BbViewAllInLog'       => 'Lihat semua dalam log',
	'BbAllowedHintVerbose' => 'Lalu lintas yang dibenarkan hanya dicatatkan apabila pencatatan terperinci didayakan. Togol logging_mode=verbose dalam Tetapan untuk melihat apa yang lalu.',


// Mail queue operational messages
	'tool_mailqueue' => [
		'name' => 'Baris gilir mel',
		'title' => 'Kesihatan baris gilir mel',
	],
	'MailQueueCliHint' => 'Jalankan %1 daripada cron atau systemd untuk mengosongkan baris gilir. Lumpuhkan penambahan mesej baharu ke baris gilir dan hantar mesej yang terkumpul sebelum kembali kepada penghantaran segerak.',
	'MailQueueAsync' => 'Penghantaran tak segerak:',
	'MailQueueOldest' => 'Mesej belum selesai tertua (UTC):',
	'MailQueueWorkers' => 'Pekerja',
	'MailQueueNoWorkers' => 'Belum ada pekerja yang melaporkan pelaksanaan. Kedalaman baris gilir sahaja tidak membuktikan bahawa penghantaran berfungsi dengan baik.',
	'MailQueueWorker' => 'Pekerja',
	'MailQueueStopped' => 'Dihentikan (UTC)',
	'MailQueueLastResult' => 'Hasil terakhir',
	'MailQueueRecent' => 'Mesej terkini',
	'MailQueueEmpty' => 'Baris gilir kosong.',
	'MailQueueAttempts' => 'Percubaan',
	'MailQueueErrorClass' => 'Kelas ralat',
	'MailQueueRetryNow' => 'Masukkan semula ke baris gilir',
	'MailQueueRetryDone' => 'Mesej telah dimasukkan semula ke baris gilir. Tiada mel dihantar daripada panel pentadbiran.',
	'MailQueueDeleteDone' => 'Metadata mesej dalam keadaan akhir telah dihapuskan.',
	'MailQueueActionFailed' => 'Tindakan baris gilir gagal kerana keadaan mesej berubah atau tindakan itu tidak dibenarkan.',
	'MailQueueEnable' => 'Masukkan mel keluar ke baris gilir:',
	'MailQueueEnableInfo' => 'Simpan mel keluar untuk pekerja CLI dan bukannya menghantarnya semasa permintaan pelawat. Jalankan pekerja sebelum mendayakan pilihan ini.',
	'TestEmailQueued' => 'E-mel ujian telah dimasukkan ke baris gilir.<br>Jalankan pekerja baris gilir mel untuk menghantarnya.',
	'MassemailQueued' => 'E-mel pukal dimasukkan ke baris gilir',
	'MailQueueDigestInterval' => 'Selang ringkasan untuk pemerhati dalam saat (0 = penghantaran serta-merta):',
];
