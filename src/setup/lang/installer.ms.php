<?php
$lang = [

/*
   Language Settings
*/
'LangISO'		=> 'ms',
'LangLocale'	=> 'ms_MY',
'LangName'		=> 'Bahasa Melayu',
'LangDir'		=> 'ltr',

/*
   Config Defaults

   localized page tags (no spaces)
*/
'ConfigDefaults'	=> [
	'category_page'		=> 'Kategori',
	'groups_page'		=> 'Kumpulan',
	'users_page'		=> 'Pengguna',
	'tools_page'		=> 'AlatPentadbir',

	'search_page'		=> 'Carian',
	'login_page'		=> 'LogMasuk',
	'account_page'		=> 'Tetapan',
	'registration_page'	=> 'Pendaftaran',
	'password_page'		=> 'KataLaluan',

	'whatsnew_page'		=> 'ApaYangBaru',
	'changes_page'		=> 'PerubahanTerbaru',
	'comments_page'		=> 'KomenTerbaru',
	'index_page'		=> 'IndeksHalaman',

	'random_page'		=> 'HalamanRawak',
	#'help_page'			=> 'Help',
	#'terms_page'		=> 'Terms',
	#'privacy_page'		=> 'Privacy',
],

/*
   Generic Page Text
*/
'TitleInstallation'				=> 'Pemasangan WackoWiki',
'TitleUpdate'					=> 'Kemas Kini WackoWiki',
'Continue'						=> 'Teruskan',
'Back'							=> 'Kembali',
'Recommended'					=> 'disyorkan',
'InvalidAction'					=> 'Tindakan tidak sah',

/*
   Locking Check
 */
'LockAuthorization'				=> 'Pengesahan',
'LockAuthorizationInfo'			=> 'Sila masukkan kata laluan yang anda simpan dalam fail %1.',
'LockPassword'					=> 'Kata laluan:',
'LockLogin'						=> 'Log masuk',
'LockPasswordInvalid'			=> 'Kata laluan tidak sah.',
'LockedTryLater'				=> 'Laman ini sedang dinaik taraf. Sila cuba lagi kemudian.',
'EmptyAuthFile'					=> 'Fail %1 hilang atau kosong. Sila cipta fail itu dan tetapkan kata laluan di dalamnya.',


/*
   Language Selection Page
*/
'lang'							=> 'Konfigurasi Bahasa',
'PleaseUpgradeToR6'				=> 'Anda kelihatan menjalankan keluaran lama WackoWiki %1. Untuk mengemas kini ke keluaran WackoWiki ini, anda mesti mengemas kini pemasangan anda ke %2 dahulu.',
'UpgradeFromWacko'				=> 'Selamat datang ke WackoWiki! Nampaknya anda sedang menaik taraf daripada WackoWiki %1 ke %2. Halaman berikutnya akan membawa anda melalui proses menaik taraf.',
'FreshInstall'					=> 'Selamat datang ke WackoWiki! Anda sedang memasang WackoWiki %1. Halaman berikutnya akan membawa anda melalui proses pemasangan.',
'PleaseBackup'					=> 'Sila <strong>sandarkan</strong> pangkalan data, fail konfigurasi dan semua fail yang diubah, seperti fail yang mempunyai tampalan tempatan, sebelum memulakan proses menaik taraf. Ini boleh menjimatkan anda daripada masalah yang besar.',
'LangDesc'						=> 'Sila pilih bahasa untuk proses pemasangan. Bahasa ini juga akan digunakan sebagai bahasa lalai pemasangan WackoWiki anda.',

/*
   System Requirements Page
*/
'version-check'					=> 'Keperluan Sistem',
'PhpVersion'					=> 'Versi PHP',
'PhpDetected'					=> 'PHP dikesan',
'ModRewrite'					=> 'Apache Rewrite Extension (Pilihan)',
'ModRewriteInstalled'			=> 'Rewrite Extension (mod_rewrite) dipasang?',
'Database'						=> 'Pangkalan Data',
'PhpExtensions'					=> 'Sambungan PHP',
'Permissions'					=> 'Kebenaran',
'ReadyToInstall'				=> 'Bersedia untuk memasang?',
'Requirements'					=> 'Pelayan anda mesti memenuhi keperluan yang disenaraikan di bawah.',
'OK'							=> 'OK',
'Problem'						=> 'Masalah',
'Example'						=> 'Contoh',
'NotePhpExtensions'				=> '',
'ErrorPhpExtensions'			=> 'Pemasangan PHP anda kelihatan tidak mempunyai sambungan PHP yang dinyatakan, yang diperlukan oleh WackoWiki.',
'PcreWithoutUtf8'				=> 'PCRE tidak dikompilasi dengan sokongan UTF-8.',
'NotePermissions'				=> 'Pemasang ini akan cuba menulis data konfigurasi ke fail %1, yang terletak dalam direktori WackoWiki anda. Untuk ini berfungsi, anda mesti memastikan pelayan web mempunyai akses tulis kepada fail tersebut. Jika anda tidak dapat melakukan ini, anda perlu menyunting fail itu secara manual (pemasang akan memberitahu anda caranya).<br><br>Lihat <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> untuk butiran.',
'ErrorPermissions'				=> 'Nampaknya pemasang tidak dapat menetapkan kebenaran fail yang diperlukan secara automatik untuk WackoWiki berfungsi dengan betul. Anda akan diminta kemudian dalam proses pemasangan untuk mengkonfigurasi secara manual kebenaran fail yang diperlukan pada pelayan anda.',
'ErrorMinPhpVersion'			=> 'Versi PHP mesti lebih besar daripada %1. Pelayan anda kelihatan menjalankan versi yang lebih lama. Anda mesti mengemas kini ke versi PHP yang lebih terkini untuk WackoWiki berfungsi dengan betul.',
'Ready'							=> 'Tahniah, nampaknya pelayan anda mampu menjalankan WackoWiki. Halaman berikutnya akan membawa anda melalui proses konfigurasi.',

/*
   Site Config Page
*/
'config-site'					=> 'Konfigurasi Laman',
'SiteName'						=> 'Nama Wiki',
'SiteNameDesc'					=> 'Sila masukkan nama laman wiki anda.',
'SiteNameDefault'				=> 'MyWikiSite',
'HomePage'						=> 'Laman Utama',
'HomePageDesc'					=> 'Masukkan nama yang anda mahu diberikan kepada laman utama anda. Ini akan menjadi halaman lalai yang dilihat oleh pengguna ketika mereka melawat laman anda dan sepatutnya menjadi <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="Lihat Bantuan" target="_blank">WikiName</a>.',
'HomePageDefault'				=> 'LamanUtama',
'MultiLang'						=> 'Mod Pelbagai Bahasa',
'MultiLangDesc'					=> 'Mod berbilang bahasa membolehkan anda mempunyai halaman dengan tetapan bahasa yang berbeza dalam satu pemasangan. Apabila mod ini diaktifkan, pemasang mencipta item menu awal untuk semua bahasa yang tersedia dalam edisi ini.',
'AllowedLang'					=> 'Bahasa Dibenarkan',
'AllowedLangDesc'				=> 'Disyorkan untuk memilih hanya set bahasa yang anda mahu gunakan, jika tidak semua bahasa akan dipilih.',
'AclMode'						=> 'Tetapan ACL lalai',
'AclModeDesc'					=> '',
'PublicWiki'					=> 'Wiki Awam (baca untuk semua, tulis dan komen untuk pengguna berdaftar)',
'PrivateWiki'					=> 'Wiki Peribadi (baca, tulis, komen untuk pengguna berdaftar sahaja)',
'Admin'							=> 'Nama Pentadbir',
'AdminDesc'						=> 'Masukkan nama pengguna pentadbir. Ini sepatutnya menjadi <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="Lihat Bantuan" target="_blank">WikiName</a> (contoh <code>WikiAdmin</code>).',
'NameAlphanumOnly'				=> 'Nama pengguna mesti antara %1 dan %2 aksara dan menggunakan hanya aksara alfanumerik. Aksara huruf besar dibenarkan.',
'NameCamelCaseOnly'				=> 'Nama pengguna mesti antara %1 dan %2 aksara dan diformat WikiName.',
'Password'						=> 'Kata Laluan Pentadbir',
'PasswordDesc'					=> 'Pilih kata laluan untuk pentadbir dengan minimum %1 aksara.',
'PasswordConfirm'				=> 'Ulang Kata Laluan:',
'Mail'							=> 'Alamat E-mel Pentadbir',
'MailDesc'						=> 'Masukkan alamat e-mel pentadbir.',
'Base'							=> 'URL Asas',
'BaseDesc'						=> 'URL asas laman WackoWiki anda. Nama halaman akan ditambah kepadanya, jadi jika anda menggunakan mod_rewrite alamat itu sepatutnya berakhir dengan garis condong ke hadapan, iaitu',
'Rewrite'						=> 'Mod Rewrite',
'RewriteDesc'					=> 'Mod rewrite hendaklah diaktifkan jika anda menggunakan WackoWiki dengan penulisan semula URL.',
'Enabled'						=> 'Diaktifkan:',
'ErrorAdminEmail'				=> 'Anda telah memasukkan alamat e-mel yang tidak sah!',
'ErrorAdminPasswordMismatch'	=> 'Kata laluan tidak sepadan!.',
'ErrorAdminPasswordShort'		=> 'Kata laluan pentadbir terlalu pendek! Panjang minimum ialah %1 aksara.',
'ModRewriteStatusUnknown'		=> 'Pemasang tidak dapat mengesahkan bahawa mod_rewrite diaktifkan. Namun, ini tidak bermakna ia dinyahaktifkan.',

/*
   Database Config Page
*/
'config-database'				=> 'Konfigurasi Pangkalan Data',
'DbDriver'						=> 'Pemacu',
'DbDriverDesc'					=> 'Pemacu pangkalan data yang anda mahu gunakan.',
'DbSqlMode'						=> 'Mod SQL',
'DbSqlModeDesc'					=> 'Mod SQL yang anda mahu gunakan.',
'DbVendor'						=> 'Pembekal',
'DbVendorDesc'					=> 'Pembekal pangkalan data yang anda gunakan.',
'DbCharset'						=> 'Set aksara',
'DbCharsetDesc'					=> 'Set aksara pangkalan data yang anda mahu gunakan.',
'DbEngine'						=> 'Enjin',
'DbEngineDesc'					=> 'Enjin pangkalan data yang anda mahu gunakan.',
'DbHost'						=> 'Hos',
'DbHostDesc'					=> 'Hos tempat pelayan pangkalan data anda berjalan, biasanya <code>127.0.0.1</code> atau <code>localhost</code> (iaitu mesin yang sama dengan laman WackoWiki anda).',
'DbPort'						=> 'Port (Pilihan)',
'DbPortDesc'					=> 'Nombor port yang boleh dicapai oleh pelayan pangkalan data anda. Biarkan kosong untuk menggunakan nombor port lalai.',
'DbName'						=> 'Nama Pangkalan Data',
'DbNameDesc'					=> 'Pangkalan data yang sepatutnya digunakan oleh WackoWiki. Pangkalan data ini mesti wujud sebelum anda meneruskan!',
'DbNameSqliteDesc'				=> 'Direktori data dan nama fail yang hendak digunakan SQLite untuk WackoWiki.',
'DbNameSqliteHelp'				=> 'SQLite menyimpan semua data dalam satu fail.<br><br>Direktori yang anda berikan mesti boleh ditulis oleh pelayan web semasa pemasangan.<br><br>Ia <strong>tidak</strong> boleh diakses melalui web.<br><br>Pemasang akan menulis fail <code>.htaccess</code> bersama dengannya, tetapi jika itu gagal seseorang boleh mendapat akses kepada pangkalan data mentah anda.<br>Itu termasuk data pengguna mentah (alamat e-mel, kata laluan yang dicap) serta halaman yang dilindungi dan data lain yang terhad dalam wiki.<br><br>Pertimbangkan untuk meletakkan pangkalan data di tempat lain, contohnya dalam <code>/var/lib/wackowiki/yourwiki</code>.',
'DbUser'						=> 'Nama Pengguna',
'DbUserDesc'					=> 'Nama pengguna yang digunakan untuk menyambung ke pangkalan data anda.',
'DbPassword'					=> 'Kata Laluan',
'DbPasswordDesc'				=> 'Kata laluan pengguna yang digunakan untuk menyambung ke pangkalan data anda.',
'Prefix'						=> 'Awalan Jadual',
'PrefixDesc'					=> 'Awalan semua jadual yang digunakan oleh WackoWiki. Ini membolehkan anda menjalankan beberapa pemasangan WackoWiki menggunakan pangkalan data yang sama dengan mengkonfigurasi mereka untuk menggunakan awalan jadual yang berbeza (contoh wacko_).',
'ErrorNoDbDriverDetected'		=> 'Tiada pemacu pangkalan data dikesan, sila dayakan sama ada sambungan mysqli atau pdo_mysql dalam fail php.ini anda.',
'ErrorNoDbDriverSelected'		=> 'Tiada pemacu pangkalan data dipilih, sila pilih satu daripada senarai.',
'DeleteTables'					=> 'Padam Jadual Sedia Ada?',
'DeleteTablesDesc'				=> 'PERHATIAN! Jika anda meneruskan dengan pilihan ini, semua data wiki semasa akan dipadam daripada pangkalan data anda. Ini tidak boleh dibatalkan, dan anda akan dikehendaki memulihkan data secara manual daripada sandaran.',
'ConfirmTableDeletion'			=> 'Adakah anda pasti mahu memadam semua jadual wiki semasa?',

/*
   Database Installation Page
*/
'install-database'				=> 'Pemasangan Pangkalan Data',
'TestingConfiguration'			=> 'Menguji Konfigurasi',
'TestConnectionString'			=> 'Menguji tetapan sambungan pangkalan data',
'TestDatabaseExists'			=> 'Menyemak sama ada pangkalan data yang anda nyatakan wujud',
'TestDatabaseVersion'			=> 'Menyemak keperluan versi minimum pangkalan data',
'SqliteFileExtensionError'		=> 'Sila gunakan salah satu sambungan fail berikut db, sdb, sqlite.',
'SqliteParentUnwritableGroup'	=> 'Tidak dapat mencipta direktori data <code>%1</code>, kerana direktori induk <code>%2</code> tidak boleh ditulis oleh pelayan web.<br><br>Pemasang telah menentukan pengguna yang pelayan web anda berjalan sebagai.<br>Jadikan direktori <code>%3</code> boleh ditulis olehnya untuk meneruskan.<br>Pada sistem Unix/Linux lakukan:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
'SqliteParentUnwritableNogroup'	=> 'Tidak dapat mencipta direktori data <code>%1</code>, kerana direktori induk <code>%2</code> tidak boleh ditulis oleh pelayan web.<br><br>Pemasang tidak dapat menentukan pengguna yang pelayan web anda berjalan sebagai.<br>Jadikan direktori <code>%3</code> boleh ditulis secara global olehnya (dan oleh yang lain!) untuk meneruskan.<br>Pada sistem Unix/Linux lakukan:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
'SqliteMkdirError'				=> 'Ralat mencipta direktori data <code>%1</code>.<br>Semak lokasi dan cuba lagi.',
'SqliteDirUnwritable'			=> 'Tidak dapat menulis ke direktori <code>%1</code>.<br>Ubah kebenaran supaya pelayan web boleh menulis kepadanya, dan cuba lagi.',
'SqliteReadonly'				=> 'Fail <code>%1</code> tidak boleh ditulis.',
'SqliteCantCreateDb'			=> 'Tidak dapat mencipta fail pangkalan data <code>%1</code>.',
'InstallTables'					=> 'Memasang Jadual',
'InstallAborted'				=> 'Pemasangan dihentikan kerana ralat yang tidak dijangka.',
'ErrorLogoFile'					=> 'Tidak dapat membaca fail logo %1. Semak bahawa fail itu wujud dan boleh dibaca oleh pelayan web. Pemasangan pangkalan data akan diteruskan tanpa dimensi imej.',
'ErrorDbConnection'				=> 'Terdapat masalah dengan butiran sambungan pangkalan data yang anda nyatakan, sila kembali dan semak bahawa ia betul.',
'ErrorDatabaseVersion'			=> 'Versi pangkalan data ialah %1 tetapi memerlukan sekurang-kurangnya %2.',
'To'							=> 'kepada',
'AlterTable'					=> 'Mengubah suai jadual %1',
'InsertRecord'					=> 'Memasukkan rekod ke dalam jadual %1',
'RenameTable'					=> 'Menukar nama jadual %1',
'UpdateTable'					=> 'Mengemas kini jadual %1',
'InstallDefaultData'			=> 'Menambah Data Lalai',
'InstallPagesBegin'				=> 'Menambah Halaman Lalai',
'InstallPagesEnd'				=> 'Selesai Menambah Halaman Lalai',
'InstallSystemAccount'			=> 'Menambah Pengguna <code>System</code>',
'InstallDeletedAccount'			=> 'Menambah Pengguna <code>Deleted</code>',
'InstallAdmin'					=> 'Menambah Pengguna Pentadbir',
'InstallAdminSetting'			=> 'Menambah Keutamaan Pengguna Pentadbir',
'InstallAdminGroup'				=> 'Menambah Kumpulan Pentadbir',
'InstallAdminGroupMember'		=> 'Menambah Ahli Kumpulan Pentadbir',
'InstallEverybodyGroup'			=> 'Menambah Kumpulan Setiap Orang',
'InstallModeratorGroup'			=> 'Menambah Kumpulan Moderator',
'InstallReviewerGroup'			=> 'Menambah Kumpulan Penyemak',
'InstallLogoImage'				=> 'Menambah Imej Logo',
'LogoImage'						=> 'Imej logo',
'InstallConfigValues'			=> 'Menambah Nilai Konfigurasi',
'ConfigValues'					=> 'Nilai Konfigurasi',
'ErrorInsertPage'				=> 'Ralat memasukkan halaman %1',
'ErrorInsertPagePermission'		=> 'Ralat menetapkan kebenaran untuk halaman %1',
'ErrorInsertDefaultMenuItem'	=> 'Ralat menetapkan halaman %1 sebagai item menu lalai',
'ErrorPageAlreadyExists'		=> 'Halaman %1 sudah wujud',
'ErrorAlterTable'				=> 'Ralat mengubah suai jadual %1',
'ErrorInsertRecord'				=> 'Ralat memasukkan rekod ke dalam jadual %1',
'ErrorRenameTable'				=> 'Ralat menukar nama jadual %1',
'ErrorUpdatingTable'			=> 'Ralat mengemas kini jadual %1',
'CreatingTable'					=> 'Mencipta jadual %1',
'CreatingIndex'					=> 'Mencipta indeks %1',
'CreatingTrigger'				=> 'Mencipta pencetusnya %1',
'ErrorAlreadyExists'			=> '%1 sudah wujud',
'ErrorCreatingTable'			=> 'Ralat mencipta jadual %1, adakah ia sudah wujud?',
'ErrorCreatingIndex'			=> 'Ralat mencipta indeks %1, adakah ia sudah wujud?',
'ErrorCreatingTrigger'			=> 'Ralat mencipta pencetusnya %1, adakah ia sudah wujud?',
'DeletingTables'				=> 'Memadam Jadual',
'DeletingTablesEnd'				=> 'Selesai Memadam Jadual',
'ErrorDeletingTable'			=> 'Ralat memadam jadual %1. Sebab yang paling mungkin ialah jadual itu tidak wujud, dalam hal ini anda boleh mengabaikan amaran ini.',
'DeletingTable'					=> 'Memadam jadual %1',
'NextStep'						=> 'Dalam langkah seterusnya, pemasang akan cuba menulis fail konfigurasi yang dikemas kini, %1. Sila pastikan pelayan web mempunyai akses tulis kepada fail itu, atau anda perlu menyuntingnya secara manual. Sekali lagi, lihat <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> untuk butiran.',

/*
   Write Config Page
*/
'write-config'					=> 'Tulis Fail Konfigurasi',
'FinalStep'						=> 'Langkah Akhir',
'Writing'						=> 'Menulis Fail Konfigurasi',
'RemovingWritePrivilege'		=> 'Menguang Hak Tulis',
'InstallationComplete'			=> 'Pemasangan Selesai',
'ThatsAll'						=> 'Itu sahaja! Anda kini boleh <a href="%1">melihat laman WackoWiki anda</a>.',
'SecurityConsiderations'		=> 'Pertimbangan Keselamatan',
'SecurityRisk'					=> 'Anda disyorkan untuk mengung akses tulis ke %1 kini selepas ia ditulis. Membiarkan fail itu boleh ditulis boleh menjadi risiko keselamatan!<br>iaitu %2',
'RemoveSetupDirectory'			=> 'Anda sepatutnya memadam direktori %1 kini proses pemasangan telah selesai.',
'ErrorGivePrivileges'			=> 'Fail konfigurasi %1 tidak dapat ditulis. Anda perlu memberikan akses tulis sementara kepada pelayan web anda, sama ada kepada direktori WackoWiki anda, atau kepada fail kosong bernama %1<br>%2.<br><br> Jangan lupa untuk mengung akses tulis sekali lagi kemudian, iaitu, <br>%3.<br><br>',
'ErrorPrivilegesInstall'		=> 'Jika, atas sebab apa pun, anda tidak dapat berbuat demikian, anda perlu menyalin teks di bawah ke dalam fail baharu dan menyimpannya atau memuat naiknya sebagai %1 ke dalam direktori WackoWiki. Setelah selesai, laman WackoWiki anda sepatutnya berfungsi. Jika tidak, sila lawati <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>',
'ErrorPrivilegesUpgrade'		=> 'Setelah selesai, laman WackoWiki anda sepatutnya berfungsi. Jika tidak, sila lawati <a href="https://wackowiki.org/doc/Doc/English/Upgrade" target="_blank">WackoWiki:Doc/English/Upgrade</a>',
'WrittenAt'						=> 'ditulis pada ',
'DontChange'					=> 'jangan ubah wacko_version secara manual!',
'ConfigDescription'				=> 'description terperinci: https://wackowiki.org/doc/Doc/English/Configuration',
'TryAgain'						=> 'Cuba Lagi',

];
