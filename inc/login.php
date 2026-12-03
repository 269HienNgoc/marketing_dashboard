<?php
/**
 * Tuỳ biến trang đăng nhập wp-login.php (đăng nhập, quên mật khẩu, đặt lại mật khẩu).
 * Chỉ dùng hook, không sửa core. CSS: src/css/login.css (entry Vite "login").
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

/** Đang ở wp-login.php? */
function mkt_is_login_page(): bool {
	// $pagenow cho biết sớm (trước login_init); did_action('login_init') phòng khi plugin bảo mật (Hide My WP) nạp wp-login.php qua PHP.
	return ( isset( $GLOBALS['pagenow'] ) && 'wp-login.php' === $GLOBALS['pagenow'] ) || did_action( 'login_init' );
}

// CSS của theme (giữ CSS mặc định của WP cho các thành phần như ô mật khẩu, thanh độ mạnh; theme đè lên).
add_action(
	'login_enqueue_scripts',
	static function (): void {
		$entry = mkt_vite_manifest()['src/css/login.css'] ?? null;
		if ( ! $entry ) {
			return; // Chưa build: chạy "npm run build".
		}
		$ver = (string) filemtime( MKT_THEME_DIR . '/dist/.vite/manifest.json' );
		wp_enqueue_style( 'mkt-login', MKT_THEME_URI . '/dist/' . $entry['file'], array( 'login' ), $ver );
	}
);

add_filter( 'login_headerurl', static fn(): string => home_url( '/' ) ); // Không trỏ /dashboard/: khách sẽ gặp 404 của Hide My WP.

// Logo + tên site phía trên form (hiện ở mobile; desktop đã có panel trái).
add_filter(
	'login_headertext',
	static function (): string {
		return mkt_logo_html( 'mkt-login-logo' ) . '<span class="mkt-login-sitename">' . esc_html( get_bloginfo( 'name', 'display' ) ) . '</span>';
	}
);

add_filter(
	'login_title',
	static function ( string $login_title, string $title ): string {
		return wp_strip_all_tags( $title ) . ' · ' . get_bloginfo( 'name', 'display' );
	},
	10,
	2
);

// Panel thương hiệu bên trái (desktop). Không hiện trong popup đăng nhập lại của wp-admin.
add_action(
	'login_header',
	static function (): void {
		if ( ! empty( $GLOBALS['interim_login'] ) ) {
			return;
		}
		$features = array(
			array( 'M3 13h4v8H3zm7-6h4v14h-4zm7-4h4v18h-4z', __( 'Tăng trưởng Fanpage, nội dung và video', 'marketingtheme' ) ),
			array( 'M12 2a10 10 0 1 0 10 10h-10z M14 0v10h10A10 10 0 0 0 14 0z', __( 'Chi phí, CPL và hiệu quả quảng cáo', 'marketingtheme' ) ),
			array( 'M4 4h16v12H7l-3 3zm4 5h8v2H8z', __( 'Inbox, số điện thoại và lịch hẹn (Pancake)', 'marketingtheme' ) ),
		);
		?>
		<aside class="mkt-login-aside">
			<div class="mkt-login-aside__brand">
				<?php echo mkt_logo_html( 'mkt-login-aside__logo' ); // phpcs:ignore WordPress.Security.EscapeOutput -- HTML tạo bởi wp_get_attachment_image hoặc SVG tĩnh. ?>
				<span><?php echo esc_html( get_bloginfo( 'name', 'display' ) ); ?></span>
			</div>
			<div class="mkt-login-aside__body">
				<p class="mkt-login-aside__eyebrow"><?php esc_html_e( 'Hệ thống Quản trị & CRM', 'marketingtheme' ); ?></p>
				<h2 class="mkt-login-aside__title"><?php esc_html_e( 'Dashboard báo cáo marketing đa kênh', 'marketingtheme' ); ?></h2>
				<p class="mkt-login-aside__lead"><?php esc_html_e( 'Theo dõi số liệu Facebook, quảng cáo và inbox của từng thương hiệu ở một nơi.', 'marketingtheme' ); ?></p>
				<ul class="mkt-login-aside__list">
					<?php foreach ( $features as $f ) : ?>
						<li>
							<span class="mkt-login-aside__icon"><svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="<?php echo esc_attr( $f[0] ); ?>"/></svg></span>
							<?php echo esc_html( $f[1] ); ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<p class="mkt-login-aside__foot">&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name', 'display' ) ); ?></p>
		</aside>
		<?php
	}
);

// Ẩn link thừa: "← Quay lại trang", bộ chọn ngôn ngữ, link chính sách riêng tư.
add_filter( 'login_display_language_dropdown', '__return_false' );
add_filter( 'login_site_html_link', '__return_empty_string' );
add_filter( 'the_privacy_policy_link', static fn( string $link ): string => mkt_is_login_page() ? '' : $link );

// Thông báo lỗi chung: không cho biết tài khoản có tồn tại hay không.
add_filter(
	'authenticate',
	static function ( $user ) {
		if ( is_wp_error( $user ) && array_intersect( $user->get_error_codes(), array( 'invalid_username', 'invalid_email', 'incorrect_password' ) ) ) {
			return new WP_Error( 'mkt_invalid_login', __( '<strong>Lỗi:</strong> Tên đăng nhập/email hoặc mật khẩu không đúng.', 'marketingtheme' ) );
		}
		return $user;
	},
	99
);
add_filter( 'shake_error_codes', static fn( array $codes ): array => array_merge( $codes, array( 'mkt_invalid_login' ) ) );

// Quên mật khẩu với tài khoản không tồn tại: trả về đúng màn hình "đã gửi email" như khi thành công.
add_action(
	'lostpassword_post',
	static function ( WP_Error $errors, $user_data ): void {
		if ( $user_data || ! mkt_is_login_page() ) {
			return;
		}
		$login = isset( $_POST['user_login'] ) && is_string( $_POST['user_login'] ) ? trim( wp_unslash( $_POST['user_login'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
		if ( '' === $login ) {
			return; // Để WP báo "chưa nhập".
		}
		$redirect = ! empty( $_REQUEST['redirect_to'] ) ? wp_unslash( $_REQUEST['redirect_to'] ) : add_query_arg( 'checkemail', 'confirm', wp_login_url() ); // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
		wp_safe_redirect( $redirect );
		exit;
	},
	10,
	2
);

/**
 * Nhãn tiếng Việt cố định cho wp-login (map theo chuỗi gốc tiếng Anh nên đúng với mọi ngôn ngữ site).
 */
function mkt_login_strings(): array {
	return array(
		'Log In'                                      => 'Đăng nhập',
		'Log in'                                      => 'Đăng nhập',
		'Username or Email Address'                   => 'Tên đăng nhập hoặc email',
		'Password'                                    => 'Mật khẩu',
		'Show password'                               => 'Hiện mật khẩu',
		'Hide password'                               => 'Ẩn mật khẩu',
		'Remember Me'                                 => 'Ghi nhớ đăng nhập',
		'Help'                                        => 'Trợ giúp',
		'Selecting "Remember Me" increases the length of time until you&#8217;re asked to log in again on this device. To keep your account secure, use this option only on your personal devices.' => 'Chọn "Ghi nhớ đăng nhập" để giữ phiên đăng nhập lâu hơn trên thiết bị này. Chỉ nên dùng trên thiết bị cá nhân.',
		'Lost your password?'                         => 'Quên mật khẩu?',
		'Lost Password'                               => 'Quên mật khẩu',
		'Please enter your username or email address. You will receive an email message with instructions on how to reset your password.' => 'Nhập tên đăng nhập hoặc email. Bạn sẽ nhận được email hướng dẫn đặt lại mật khẩu.',
		'Get New Password'                            => 'Gửi link đặt lại mật khẩu',
		'Check your email'                            => 'Kiểm tra email',
		'Check your email for the confirmation link, then visit the <a href="%s">login page</a>.' => 'Nếu tài khoản tồn tại, chúng tôi đã gửi link xác nhận tới email của bạn. Sau đó hãy quay lại <a href="%s">trang đăng nhập</a>.',
		'Reset Password'                              => 'Đặt lại mật khẩu',
		'Password Reset'                              => 'Đặt lại mật khẩu',
		'Enter your new password below or generate one.' => 'Nhập mật khẩu mới hoặc tạo mật khẩu ngẫu nhiên.',
		'New password'                                => 'Mật khẩu mới',
		'Confirm new password'                        => 'Xác nhận mật khẩu mới',
		'Strength indicator'                          => 'Độ mạnh mật khẩu',
		'Confirm use of weak password'                => 'Vẫn dùng mật khẩu yếu',
		'Generate Password'                           => 'Tạo mật khẩu',
		'Save Password'                               => 'Lưu mật khẩu',
		'Your password has been reset.'               => 'Mật khẩu của bạn đã được đặt lại.',
		'You are now logged out.'                     => 'Bạn đã đăng xuất.',
		'Your session has expired. Please log in to continue where you left off.' => 'Phiên làm việc đã hết hạn. Vui lòng đăng nhập lại để tiếp tục.',
		'You have logged in successfully.'            => 'Đăng nhập thành công.',
		'<strong>Error:</strong> The username field is empty.' => '<strong>Lỗi:</strong> Bạn chưa nhập tên đăng nhập hoặc email.',
		'<strong>Error:</strong> The password field is empty.' => '<strong>Lỗi:</strong> Bạn chưa nhập mật khẩu.',
		'<strong>Error:</strong> Please enter a username or email address.' => '<strong>Lỗi:</strong> Vui lòng nhập tên đăng nhập hoặc email.',
		'<strong>Error:</strong> The passwords do not match.' => '<strong>Lỗi:</strong> Hai mật khẩu không khớp.',
		'The password cannot be a space or all spaces.' => 'Mật khẩu không được chỉ gồm khoảng trắng.',
		'<strong>Error:</strong> Your password reset link appears to be invalid. Please request a new link below.' => '<strong>Lỗi:</strong> Link đặt lại mật khẩu không hợp lệ. Vui lòng yêu cầu link mới.',
		'<strong>Error:</strong> Your password reset link has expired. Please request a new link below.' => '<strong>Lỗi:</strong> Link đặt lại mật khẩu đã hết hạn. Vui lòng yêu cầu link mới.',
		'<strong>Error:</strong> The email could not be sent. Your site may not be correctly configured to send emails. <a href="%s">Get support for resetting your password</a>.' => '<strong>Lỗi:</strong> Không gửi được email. Máy chủ có thể chưa cấu hình gửi mail; hãy liên hệ quản trị viên.',
		'Register'                                    => 'Đăng ký',
		'Password strength unknown'                   => 'Chưa rõ độ mạnh',
		'Very weak'                                   => 'Rất yếu',
		'Weak'                                        => 'Yếu',
		'Medium'                                      => 'Trung bình',
		'Strong'                                      => 'Mạnh',
		'Mismatch'                                    => 'Không khớp',
		'Hint: The password should be at least twelve characters long. To make it stronger, use upper and lower case letters, numbers, and symbols like ! " ? $ % ^ &amp; ).' => 'Gợi ý: mật khẩu nên dài ít nhất 12 ký tự, gồm chữ hoa, chữ thường, số và ký hiệu như ! " ? $ % ^ &amp; ).',
		'%1\$s &lsaquo; %2\$s &#8212; WordPress'         => '%1\$s · %2\$s',
	);
}

/** Dịch chuỗi gốc theo bảng mkt_login_strings() (chỉ domain "default"). */
function mkt_login_translate( string $translation, string $text, string $domain ): string {
	static $map = null;
	if ( 'default' !== $domain ) {
		return $translation;
	}
	$map ??= mkt_login_strings();
	return $map[ $text ] ?? $translation;
}

// $pagenow đã có từ wp-includes/vars.php trước khi theme nạp → gắn sớm để bắt cả chuỗi trong script-loader (pwsL10n).
if ( mkt_is_login_page() ) {
	add_filter( 'gettext', 'mkt_login_translate', 20, 3 );
	add_filter( 'gettext_with_context', static fn( string $tr, string $text, string $ctx, string $domain ): string => mkt_login_translate( $tr, $text, $domain ), 20, 4 );
}
