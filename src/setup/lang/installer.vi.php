<?php
$lang = [

/*
   Language Settings
*/
'LangISO'		=> 'vi',
'LangLocale'	=> 'vi_VN',
'LangName'		=> 'Vietnamese',
'LangDir'		=> 'ltr',

/*
   Config Defaults

   localized page tags (no spaces)
*/
'ConfigDefaults'	=> [
	'category_page'		=> 'Thểloại',
	'groups_page'		=> 'Nhóm',
	'users_page'		=> 'Ngườidùng',
	'tools_page'		=> 'Công cụ',

	'search_page'		=> 'Tìm kiếm',
	'login_page'		=> 'Đăngnhập',
	'account_page'		=> 'Cài đặt',
	'registration_page'	=> 'Đăngký',
	'password_page'		=> 'Mật khẩu',

	'whatsnew_page'		=> 'Cógìmới',
	'changes_page'		=> 'Thayđổigầnđây',
	'comments_page'		=> 'Bìnhluậngầnđây',
	'index_page'		=> 'Mụclụctrang',

	'random_page'		=> 'Trangngẫunhiên',
	#'help_page'			=> 'Help',
	#'terms_page'		=> 'Terms',
	#'privacy_page'		=> 'Privacy',
],

/*
   Generic Page Text
*/
'TitleInstallation'				=> 'Cài đặt WackoWiki',
'TitleUpdate'					=> 'Cập nhật WackoWiki',
'Continue'						=> 'Tiếp tục',
'Back'							=> 'Quay lại',
'Recommended'					=> 'được khuyến nghị',
'InvalidAction'					=> 'Hành động không hợp lệ',

/*
   Locking Check
 */
'LockAuthorization'				=> 'Ủy quyền',
'LockAuthorizationInfo'			=> 'Vui lòng nhập mật khẩu bạn đã lưu trong tệp %1.',
'LockPassword'					=> 'Mật khẩu:',
'LockLogin'						=> 'Đăng nhập',
'LockPasswordInvalid'			=> 'Mật khẩu không hợp lệ.',
'LockedTryLater'				=> 'Trang này đang được nâng cấp. Vui lòng thử lại sau.',
'EmptyAuthFile'					=> 'Tệp %1 bị thiếu hoặc rỗng. Vui lòng tạo tệp và đặt mật khẩu vào đó.',


/*
   Language Selection Page
*/
'lang'							=> 'Cấu hình ngôn ngữ',
'PleaseUpgradeToR6'				=> 'Có vẻ bạn đang chạy bản WackoWiki cũ %1. Để nâng cấp lên bản này, trước tiên bạn phải cập nhật cài đặt của mình lên %2.',
'UpgradeFromWacko'				=> 'Chào mừng đến với WackoWiki! Có vẻ bạn đang nâng cấp từ WackoWiki %1 lên %2. Một vài trang tiếp theo sẽ hướng dẫn bạn qua quá trình nâng cấp.',
'FreshInstall'					=> 'Chào mừng đến với WackoWiki! Bạn sắp cài đặt WackoWiki %1. Một vài trang tiếp theo sẽ hướng dẫn bạn qua quá trình cài đặt.',
'PleaseBackup'					=> 'Vui lòng <strong>sao lưu</strong> cơ sở dữ liệu, file cấu hình và tất cả các file đã chỉnh sửa (ví dụ các file có sửa đổi cục bộ hoặc bản vá) trước khi bắt đầu nâng cấp. Việc này có thể cứu bạn khỏi nhiều rắc rối.',
'LangDesc'						=> 'Vui lòng chọn ngôn ngữ cho quá trình cài đặt. Ngôn ngữ này cũng sẽ được dùng làm ngôn ngữ mặc định cho cài đặt WackoWiki của bạn.',

/*
   System Requirements Page
*/
'version-check'					=> 'Yêu cầu hệ thống',
'PhpVersion'					=> 'Phiên bản PHP',
'PhpDetected'					=> 'PHP phát hiện',
'ModRewrite'					=> 'Tiện ích Apache Rewrite (Tùy chọn)',
'ModRewriteInstalled'			=> 'Tiện ích Rewrite (mod_rewrite) đã cài đặt?',
'Database'						=> 'Cơ sở dữ liệu',
'PhpExtensions'					=> 'Tiện ích mở rộng PHP',
'Permissions'					=> 'Quyền truy cập',
'ReadyToInstall'				=> 'Sẵn sàng cài đặt?',
'Requirements'					=> 'Máy chủ của bạn phải đáp ứng các yêu cầu liệt kê dưới đây.',
'OK'							=> 'Đồng ý',
'Problem'						=> 'Vấn đề',
'Example'						=> 'Ví dụ',
'NotePhpExtensions'				=> '',
'ErrorPhpExtensions'			=> 'Cài đặt PHP của bạn dường như thiếu các tiện ích mở rộng PHP bắt buộc cho WackoWiki.',
'PcreWithoutUtf8'				=> 'PCRE không được biên dịch với hỗ trợ UTF-8.',
'NotePermissions'				=> 'Trình cài đặt sẽ cố gắng ghi dữ liệu cấu hình vào tệp %1, nằm trong thư mục WackoWiki của bạn. Để điều này hoạt động, bạn phải đảm bảo máy chủ web có quyền ghi vào tệp đó. Nếu không thể, bạn sẽ phải chỉnh sửa tệp thủ công (trình cài đặt sẽ hướng dẫn bạn cách làm).<br><br>Xem <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> để biết chi tiết.',
'ErrorPermissions'				=> 'Có vẻ trình cài đặt không thể tự động thiết lập quyền tệp cần thiết để WackoWiki hoạt động đúng. Bạn sẽ được yêu cầu cấu hình quyền tệp thủ công trên máy chủ trong quá trình cài đặt.',
'ErrorMinPhpVersion'			=> 'Phiên bản PHP phải lớn hơn %1. Máy chủ của bạn dường như đang chạy phiên bản cũ hơn. Bạn phải nâng cấp PHP để WackoWiki hoạt động đúng.',
'Ready'							=> 'Chúc mừng, có vẻ máy chủ của bạn có thể chạy WackoWiki. Một vài trang tiếp theo sẽ hướng dẫn bạn qua quá trình cấu hình.',

/*
   Site Config Page
*/
'config-site'					=> 'Cấu hình trang',
'SiteName'						=> 'Tên Wiki',
'SiteNameDesc'					=> 'Vui lòng nhập tên cho trang Wiki của bạn.',
'SiteNameDefault'				=> 'MyWikiSite',
'HomePage'						=> 'Trang chủ',
'HomePageDesc'					=> 'Nhập tên bạn muốn đặt cho trang chủ. Đây sẽ là trang mặc định người dùng thấy khi truy cập site và nên là một <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="Xem trợ giúp" target="_blank">WikiName</a>.',
'HomePageDefault'				=> 'TrangChu',
'MultiLang'						=> 'Chế độ đa ngôn ngữ',
'MultiLangDesc'					=> 'Chế độ đa ngôn ngữ cho phép bạn có các trang với thiết lập ngôn ngữ khác nhau trong cùng một cài đặt. Khi bật, trình cài đặt sẽ tạo các mục menu khởi tạo cho tất cả ngôn ngữ có trong bản phân phối.',
'AllowedLang'					=> 'Ngôn ngữ cho phép',
'AllowedLangDesc'				=> 'Nên chọn chỉ những ngôn ngữ bạn muốn dùng, nếu không tất cả ngôn ngữ sẽ được chọn.',
'AclMode'						=> 'Thiết lập ACL mặc định',
'AclModeDesc'					=> '',
'PublicWiki'					=> 'Wiki công khai (mọi người đọc được, chỉ người đã đăng ký mới viết và bình luận)',
'PrivateWiki'					=> 'Wiki riêng tư (chỉ người đã đăng ký mới được đọc, viết, bình luận)',
'Admin'							=> 'Tên quản trị',
'AdminDesc'						=> 'Nhập tên người quản trị. Đây nên là một <a href="https://wackowiki.org/doc/Doc/English/WikiName" title="Xem trợ giúp" target="_blank">WikiName</a> (ví dụ <code>WikiAdmin</code>).',
'NameAlphanumOnly'				=> 'Tên người dùng phải có độ dài từ %1 đến %2 ký tự và chỉ dùng ký tự chữ số và chữ cái. Ký tự viết hoa được chấp nhận.',
'NameCamelCaseOnly'				=> 'Tên người dùng phải có độ dài từ %1 đến %2 ký tự và theo định dạng WikiName.',
'Password'						=> 'Mật khẩu quản trị',
'PasswordDesc'					=> 'Chọn mật khẩu cho quản trị với tối thiểu %1 ký tự.',
'PasswordConfirm'				=> 'Nhập lại mật khẩu:',
'Mail'							=> 'Địa chỉ email quản trị',
'MailDesc'						=> 'Nhập địa chỉ email của người quản trị.',
'Base'							=> 'URL cơ sở',
'BaseDesc'						=> 'URL cơ sở cho site WackoWiki của bạn. Tên trang sẽ được ghép vào sau URL này, vì vậy nếu bạn dùng mod_rewrite địa chỉ nên kết thúc bằng dấu gạch chéo, ví dụ.',
'Rewrite'						=> 'Chế độ Rewrite',
'RewriteDesc'					=> 'Chế độ rewrite nên bật nếu bạn sử dụng WackoWiki với URL rewrite.',
'Enabled'						=> 'Bật:',
'ErrorAdminEmail'				=> 'Bạn đã nhập địa chỉ email không hợp lệ!',
'ErrorAdminPasswordMismatch'	=> 'Hai mật khẩu không khớp!',
'ErrorAdminPasswordShort'		=> 'Mật khẩu quản trị quá ngắn! Độ dài tối thiểu là %1 ký tự.',
'ModRewriteStatusUnknown'		=> 'Trình cài đặt không thể xác minh liệu mod_rewrite có được bật hay không. Tuy nhiên điều này không có nghĩa là nó bị tắt.',

/*
   Database Config Page
*/
'config-database'				=> 'Cấu hình cơ sở dữ liệu',
'DbDriver'						=> 'Trình điều khiển',
'DbDriverDesc'					=> 'Trình điều khiển cơ sở dữ liệu bạn muốn sử dụng.',
'DbSqlMode'						=> 'Chế độ SQL',
'DbSqlModeDesc'					=> 'Chế độ SQL bạn muốn sử dụng.',
'DbVendor'						=> 'Nhà cung cấp',
'DbVendorDesc'					=> 'Nhà cung cấp cơ sở dữ liệu bạn đang dùng.',
'DbCharset'						=> 'Bảng mã',
'DbCharsetDesc'					=> 'Bảng mã cơ sở dữ liệu bạn muốn dùng.',
'DbEngine'						=> 'Engine',
'DbEngineDesc'					=> 'Engine cơ sở dữ liệu bạn muốn dùng.',
'DbHost'						=> 'Máy chủ',
'DbHostDesc'					=> 'Máy chủ nơi cơ sở dữ liệu của bạn chạy, thường là <code>127.0.0.1</code> hoặc <code>localhost</code> (tức cùng máy với site WackoWiki).',
'DbPort'						=> 'Cổng (Tùy chọn)',
'DbPortDesc'					=> 'Số cổng mà máy chủ cơ sở dữ liệu truy cập. Để trống để dùng cổng mặc định.',
'DbName'						=> 'Tên cơ sở dữ liệu',
'DbNameDesc'					=> 'Cơ sở dữ liệu mà WackoWiki sẽ sử dụng. Cơ sở dữ liệu này phải tồn tại trước khi tiếp tục!',
'DbNameSqliteDesc'				=> 'Thư mục dữ liệu và tên tệp mà SQLite sẽ sử dụng cho WackoWiki.',
'DbNameSqliteHelp'				=> 'SQLite lưu mọi dữ liệu trong một tệp duy nhất.<br><br>Thư mục bạn cung cấp phải có quyền ghi bởi máy chủ web trong quá trình cài đặt.<br><br>Nó <strong>không</strong> nên được truy cập trực tiếp qua web.<br><br>Trình cài đặt sẽ ghi một tệp <code>.htaccess</code> ở cùng nơi, nhưng nếu việc đó thất bại ai đó có thể truy cập thô cơ sở dữ liệu của bạn.<br>Điều này bao gồm dữ liệu người dùng thô (email, mật khẩu băm) cũng như các trang bảo vệ và dữ liệu bị giới hạn khác trên wiki.<br><br>Xem xét đặt cơ sở dữ liệu ở nơi khác, ví dụ <code>/var/lib/wackowiki/yourwiki</code>.',
'DbUser'						=> 'Tên người dùng',
'DbUserDesc'					=> 'Tên người dùng để kết nối tới cơ sở dữ liệu.',
'DbPassword'					=> 'Mật khẩu',
'DbPasswordDesc'				=> 'Mật khẩu của người dùng để kết nối tới cơ sở dữ liệu.',
'Prefix'						=> 'Tiền tố bảng',
'PrefixDesc'					=> 'Tiền tố của tất cả các bảng được WackoWiki sử dụng. Điều này cho phép chạy nhiều cài đặt WackoWiki trên cùng một cơ sở dữ liệu bằng cách dùng tiền tố khác nhau (ví dụ wacko_).',
'ErrorNoDbDriverDetected'		=> 'Không phát hiện trình điều khiển cơ sở dữ liệu, vui lòng bật tiện ích mở rộng mysqli hoặc pdo_mysql trong php.ini của bạn.',
'ErrorNoDbDriverSelected'		=> 'Chưa chọn trình điều khiển cơ sở dữ liệu, vui lòng chọn một trong danh sách.',
'DeleteTables'					=> 'Xóa các bảng hiện có?',
'DeleteTablesDesc'				=> 'CHÚ Ý! Nếu bạn tiếp tục với tùy chọn này được chọn, tất cả dữ liệu wiki hiện tại sẽ bị xóa khỏi cơ sở dữ liệu. Việc này không thể hoàn tác và bạn sẽ phải phục hồi thủ công từ bản sao lưu.',
'ConfirmTableDeletion'			=> 'Bạn có chắc muốn xóa tất cả các bảng wiki hiện tại?',

/*
   Database Installation Page
*/
'install-database'				=> 'Cài đặt cơ sở dữ liệu',
'TestingConfiguration'			=> 'Kiểm tra cấu hình',
'TestConnectionString'			=> 'Kiểm tra thiết lập kết nối cơ sở dữ liệu',
'TestDatabaseExists'			=> 'Kiểm tra xem cơ sở dữ liệu bạn chỉ định có tồn tại không',
'TestDatabaseVersion'			=> 'Kiểm tra yêu cầu phiên bản tối thiểu của cơ sở dữ liệu',
'SqliteFileExtensionError'		=> 'Vui lòng sử dụng một trong các phần mở rộng tệp sau: db, sdb, sqlite.',
'SqliteParentUnwritableGroup'	=> 'Không thể tạo thư mục dữ liệu <code>%1</code>, vì thư mục cha <code>%2</code> không có quyền ghi bởi máy chủ web.<br><br>Trình cài đặt đã xác định người dùng mà máy chủ web đang chạy dưới quyền của họ.<br>Hãy cho phép thư mục <code>%3</code> được ghi bởi người dùng đó để tiếp tục.<br>Trên hệ thống Unix/Linux thực hiện:<br><br><pre>cd %2<br>mkdir %3<br>chgrp %4 %3<br>chmod g+w %3</pre>',
'SqliteParentUnwritableNogroup'	=> 'Không thể tạo thư mục dữ liệu <code>%1</code>, vì thư mục cha <code>%2</code> không có quyền ghi bởi máy chủ web.<br><br>Trình cài đặt không xác định được người dùng mà máy chủ web đang chạy dưới quyền của họ.<br>Hãy đặt thư mục <code>%3</code> có quyền ghi cho tất cả (và những người khác) để tiếp tục.<br>Trên hệ thống Unix/Linux thực hiện:<br><br><pre>cd %2<br>mkdir %3<br>chmod a+w %3</pre>',
'SqliteMkdirError'				=> 'Lỗi khi tạo thư mục dữ liệu <code>%1</code>.<br>Kiểm tra vị trí và thử lại.',
'SqliteDirUnwritable'			=> 'Không thể ghi vào thư mục <code>%1</code>.<br>Thay đổi quyền để máy chủ web có thể ghi và thử lại.',
'SqliteReadonly'				=> 'Tệp <code>%1</code> không thể ghi được.',
'SqliteCantCreateDb'			=> 'Không thể tạo tệp cơ sở dữ liệu <code>%1</code>.',
'InstallTables'					=> 'Đang cài đặt bảng',
'InstallAborted'				=> 'Việc cài đặt đã dừng lại vì một lỗi không mong muốn.',
'ErrorLogoFile'					=> 'Không thể đọc tệp biểu trưng %1. Hãy kiểm tra rằng tệp tồn tại và máy chủ web có thể đọc được. Việc cài đặt cơ sở dữ liệu sẽ tiếp tục mà không có kích thước hình ảnh.',
'ErrorDbConnection'				=> 'Có vấn đề với thông tin kết nối cơ sở dữ liệu bạn cung cấp, vui lòng quay lại và kiểm tra lại.',
'ErrorDatabaseVersion'			=> 'Phiên bản cơ sở dữ liệu là %1 nhưng yêu cầu ít nhất %2.',
'To'							=> 'đến',
'AlterTable'					=> 'Thay đổi cấu trúc bảng %1',
'InsertRecord'					=> 'Chèn bản ghi vào bảng %1',
'RenameTable'					=> 'Đổi tên bảng %1',
'UpdateTable'					=> 'Cập nhật bảng %1',
'InstallDefaultData'			=> 'Thêm dữ liệu mặc định',
'InstallPagesBegin'				=> 'Đang thêm các trang mặc định',
'InstallPagesEnd'				=> 'Hoàn tất việc thêm trang mặc định',
'InstallSystemAccount'			=> 'Thêm người dùng <code>System</code>',
'InstallDeletedAccount'			=> 'Thêm người dùng <code>Deleted</code>',
'InstallAdmin'					=> 'Thêm người dùng quản trị',
'InstallAdminSetting'			=> 'Thêm thiết lập người dùng quản trị',
'InstallAdminGroup'				=> 'Thêm nhóm Admins',
'InstallAdminGroupMember'		=> 'Thêm thành viên vào nhóm Admins',
'InstallEverybodyGroup'			=> 'Thêm nhóm Everybody',
'InstallModeratorGroup'			=> 'Thêm nhóm Moderator',
'InstallReviewerGroup'			=> 'Thêm nhóm Reviewer',
'InstallLogoImage'				=> 'Thêm hình logo',
'LogoImage'						=> 'Hình logo',
'InstallConfigValues'			=> 'Thêm giá trị cấu hình',
'ConfigValues'					=> 'Giá trị cấu hình',
'ErrorInsertPage'				=> 'Lỗi khi chèn trang %1',
'ErrorInsertPagePermission'		=> 'Lỗi khi đặt quyền cho trang %1',
'ErrorInsertDefaultMenuItem'	=> 'Lỗi khi đặt trang %1 làm mục menu mặc định',
'ErrorPageAlreadyExists'		=> 'Trang %1 đã tồn tại',
'ErrorAlterTable'				=> 'Lỗi khi thay đổi bảng %1',
'ErrorInsertRecord'				=> 'Lỗi khi chèn bản ghi vào bảng %1',
'ErrorRenameTable'				=> 'Lỗi khi đổi tên bảng %1',
'ErrorUpdatingTable'			=> 'Lỗi khi cập nhật bảng %1',
'CreatingTable'					=> 'Đang tạo bảng %1',
'CreatingIndex'					=> 'Đang tạo chỉ mục %1',
'CreatingTrigger'				=> 'Đang tạo trigger %1',
'ErrorAlreadyExists'			=> '%1 đã tồn tại',
'ErrorCreatingTable'			=> 'Lỗi khi tạo bảng %1, có thể đã tồn tại?',
'ErrorCreatingIndex'			=> 'Lỗi khi tạo chỉ mục %1, có thể đã tồn tại?',
'ErrorCreatingTrigger'			=> 'Lỗi khi tạo trigger %1, có thể đã tồn tại?',
'DeletingTables'				=> 'Đang xóa bảng',
'DeletingTablesEnd'				=> 'Hoàn tất xóa bảng',
'ErrorDeletingTable'			=> 'Lỗi khi xóa bảng %1. Nguyên nhân có thể là bảng không tồn tại, trong trường hợp đó bạn có thể bỏ qua cảnh báo này.',
'DeletingTable'					=> 'Đang xóa bảng %1',
'NextStep'						=> 'Bước tiếp theo, trình cài đặt sẽ cố gắng ghi file cấu hình đã cập nhật, %1. Vui lòng đảm bảo máy chủ web có quyền ghi vào file, nếu không bạn sẽ phải chỉnh sửa thủ công. Một lần nữa, xem <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a> để biết chi tiết.',

/*
   Write Config Page
*/
'write-config'					=> 'Ghi file cấu hình',
'FinalStep'						=> 'Bước cuối cùng',
'Writing'						=> 'Đang ghi file cấu hình',
'RemovingWritePrivilege'		=> 'Đang gỡ quyền ghi',
'InstallationComplete'			=> 'Hoàn tất cài đặt',
'ThatsAll'						=> 'Xong! Bây giờ bạn có thể <a href="%1">xem trang WackoWiki của bạn</a>.',
'SecurityConsiderations'		=> 'Cân nhắc về bảo mật',
'SecurityRisk'					=> 'Bạn nên loại bỏ quyền ghi đối với %1 ngay sau khi file đã được ghi. Để file có thể ghi là một rủi ro bảo mật!<br>ví dụ: %2',
'RemoveSetupDirectory'			=> 'Bạn nên xóa thư mục %1 sau khi quá trình cài đặt hoàn tất.',
'ErrorGivePrivileges'			=> 'Không thể ghi file cấu hình %1. Bạn cần cho máy chủ web quyền ghi tạm thời vào thư mục WackoWiki hoặc tạo một file trống tên %1 và cấp quyền ghi cho nó<br>%2.<br><br>Đừng quên loại bỏ quyền ghi sau đó, ví dụ:<br>%3.<br><br>',
'ErrorPrivilegesInstall'		=> 'Nếu vì lý do nào đó bạn không thể làm vậy, hãy sao chép đoạn văn bản bên dưới vào một file mới và lưu/tải lên với tên %1 vào thư mục WackoWiki. Sau khi làm xong, site WackoWiki của bạn sẽ hoạt động. Nếu không, vui lòng truy cập <a href="https://wackowiki.org/doc/Doc/English/Installation" target="_blank">WackoWiki:Doc/English/Installation</a>',
'ErrorPrivilegesUpgrade'		=> 'Sau khi bạn làm điều này, site WackoWiki của bạn sẽ hoạt động. Nếu không, vui lòng truy cập <a href="https://wackowiki.org/doc/Doc/English/Upgrade" target="_blank">WackoWiki:Doc/English/Upgrade</a>',
'WrittenAt'						=> 'đã ghi tại ',
'DontChange'					=> 'không thay đổi wacko_version thủ công!',
'ConfigDescription'				=> 'mô tả chi tiết: https://wackowiki.org/doc/Doc/English/Configuration',
'TryAgain'						=> 'Thử lại',

];
