<?php
/**
 * Danh sách màn hình dashboard. Thêm màn hình mới: thêm 1 phần tử ở đây
 * + tạo templates/dashboard/{slug}.php (+ endpoint REST trong plugin).
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

/**
 * @return array<string, array{title:string, short:string, icon:string, mobile_nav:bool}>
 */
function mkt_screens(): array {
	return array(
		'overview'  => array( 'title' => 'Tổng quan', 'short' => 'Tổng quan', 'icon' => 'dashboard', 'mobile_nav' => true ),
		'fanpage'   => array( 'title' => 'Tăng trưởng Fanpage', 'short' => 'Tăng trưởng', 'icon' => 'trending_up', 'mobile_nav' => true ),
		'content'   => array( 'title' => 'Hiệu quả Nội dung', 'short' => 'Nội dung', 'icon' => 'article', 'mobile_nav' => true ),
		'video'     => array( 'title' => 'Hiệu quả Video', 'short' => 'Video', 'icon' => 'smart_display', 'mobile_nav' => false ),
		'ads'       => array( 'title' => 'Hiệu quả Quảng cáo', 'short' => 'Quảng cáo', 'icon' => 'campaign', 'mobile_nav' => true ),
		'inbox'     => array( 'title' => 'Inbox & Đặt hẹn', 'short' => 'Inbox & Hẹn', 'icon' => 'chat', 'mobile_nav' => true ),
		'team'      => array( 'title' => 'Hiệu suất Quản trị viên', 'short' => 'Nhân sự', 'icon' => 'badge', 'mobile_nav' => false ),
		'campaigns' => array( 'title' => 'Chi tiết Chiến dịch', 'short' => 'Chiến dịch', 'icon' => 'insights', 'mobile_nav' => false ),
	);
}

function mkt_dashboard_url( string $screen = 'overview' ): string {
	// Tổng quan là /dashboard/overview/ (không phải /dashboard/): /dashboard/ trùng đường tắt của WP nên Hide My WP trả 404 cho khách.
	return home_url( '/dashboard/' . $screen . '/' );
}

/**
 * Điểm vào site: đã đăng nhập → dashboard; khách → trang đăng nhập (kèm redirect_to dashboard).
 * Không đưa khách tới /dashboard (không có gì phía sau): đó là đường tắt vào wp-admin của WP (CLAUDE.md mục 11).
 */
function mkt_entry_url(): string {
	return is_user_logged_in() ? mkt_dashboard_url() : wp_login_url( mkt_dashboard_url() );
}

/** Màn hình hiện tại (null nếu không phải trang dashboard). */
function mkt_current_screen(): ?string {
	$screen = get_query_var( 'mkt_screen' );
	return $screen ? (string) $screen : null;
}
