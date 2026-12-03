<?php
/**
 * Theme setup.
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function (): void {
		add_theme_support( 'title-tag' );
		add_theme_support( 'html5', array( 'style', 'script' ) );
		// Logo dùng cho trang đăng nhập và sidebar (Giao diện › Tuỳ biến › Nhận diện site).
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 96,
				'width'       => 96,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		load_theme_textdomain( 'marketingtheme', MKT_THEME_DIR . '/languages' );
	}
);

/**
 * Bỏ class wp-theme-* / wp-child-theme-* (lộ tên theme dù Hide My WP đã đổi đường dẫn).
 */
add_filter(
	'body_class',
	static fn( array $classes ): array => array_values( array_filter( $classes, static fn( string $c ): bool => ! str_starts_with( $c, 'wp-theme-' ) && ! str_starts_with( $c, 'wp-child-theme-' ) ) )
);

/**
 * Cảnh báo trong wp-admin nếu chưa kích hoạt plugin dữ liệu.
 */
add_action(
	'admin_notices',
	static function (): void {
		if ( ! current_user_can( 'activate_plugins' ) || defined( 'MKD_VERSION' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'Marketing Theme cần plugin "Marketing Dashboard Core" (mkt-dashboard). Hãy kích hoạt plugin để dashboard có dữ liệu.', 'marketingtheme' ) . '</p></div>';
	}
);
