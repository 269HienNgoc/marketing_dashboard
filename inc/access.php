<?php
/**
 * Quyền truy cập dashboard front-end.
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

/** Có quyền xem dashboard? (cap do plugin mkt-dashboard tạo; fallback cho Admin khi plugin chưa bật). */
function mkt_user_can_view(): bool {
	return current_user_can( 'mkd_view_dashboard' ) || current_user_can( 'manage_options' );
}

function mkt_user_is_manager(): bool {
	return current_user_can( 'mkd_manage' ) || current_user_can( 'manage_options' );
}

/**
 * Chuyển hướng khách chưa đăng nhập tới URL do wp_login_url() sinh ra.
 *
 * Không dùng wp_redirect()/auth_redirect(): khi bật Ghost Mode, Hide My WP lọc wp_redirect
 * và trả 404 nếu khách bị đưa tới trang đăng nhập đã đổi tên (models/Rewrite.php, sanitize_redirect).
 * Chỉ truyền URL tin cậy (login URL), không truyền URL do người dùng cung cấp.
 */
function mkt_guest_redirect( string $url ): void {
	if ( is_user_logged_in() ) {
		wp_safe_redirect( $url );
		exit;
	}
	nocache_headers();
	header( 'Location: ' . esc_url_raw( $url ), true, 302 );
	exit;
}

// Bắt đăng nhập + kiểm tra quyền khi vào /dashboard/*.
add_action(
	'template_redirect',
	static function (): void {
		if ( ! mkt_current_screen() ) {
			return;
		}
		nocache_headers();
		if ( ! is_user_logged_in() ) {
			mkt_guest_redirect( wp_login_url( home_url( add_query_arg( array() ) ) ) );
		}
		if ( ! mkt_user_can_view() ) {
			wp_die(
				esc_html__( 'Tài khoản của bạn chưa được cấp quyền xem dashboard. Vui lòng liên hệ quản trị viên.', 'marketingtheme' ),
				esc_html__( 'Không có quyền truy cập', 'marketingtheme' ),
				array( 'response' => 403 )
			);
		}
	},
	1
);

// Ẩn admin bar trên dashboard.
add_filter(
	'show_admin_bar',
	static function ( bool $show ): bool {
		return mkt_current_screen() ? false : $show;
	}
);

// Người chỉ có quyền xem (Marketing Viewer) không vào wp-admin, trừ trang hồ sơ.
add_action(
	'admin_init',
	static function (): void {
		if ( wp_doing_ajax() || current_user_can( 'edit_posts' ) || ! current_user_can( 'mkd_view_dashboard' ) ) {
			return;
		}
		global $pagenow;
		if ( 'profile.php' !== $pagenow ) {
			wp_safe_redirect( mkt_dashboard_url() );
			exit;
		}
	}
);

// Sau đăng nhập: người xem → dashboard.
add_filter(
	'login_redirect',
	static function ( string $redirect_to, string $requested, $user ): string {
		if ( $user instanceof WP_User && ! user_can( $user, 'edit_posts' ) && user_can( $user, 'mkd_view_dashboard' ) ) {
			return mkt_dashboard_url();
		}
		return $redirect_to;
	},
	10,
	3
);
