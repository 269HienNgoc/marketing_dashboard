<?php
/**
 * Routing: /dashboard/ và /dashboard/{screen}/ → templates/dashboard/{screen}.php
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

function mkt_register_rewrites(): void {
	add_rewrite_rule( '^dashboard/?$', 'index.php?mkt_screen=overview', 'top' );
	add_rewrite_rule( '^dashboard/([a-z0-9-]+)/?$', 'index.php?mkt_screen=$matches[1]', 'top' );
}
add_action( 'init', 'mkt_register_rewrites' );

add_filter(
	'query_vars',
	static function ( array $vars ): array {
		$vars[] = 'mkt_screen';
		return $vars;
	}
);

// Flush rewrite khi kích hoạt theme.
add_action(
	'after_switch_theme',
	static function (): void {
		mkt_register_rewrites();
		flush_rewrite_rules();
	}
);

// Trang chủ → dashboard (khách → trang đăng nhập).
add_action(
	'template_redirect',
	static function (): void {
		if ( ! mkt_current_screen() && ( is_front_page() || is_home() ) ) {
			wp_safe_redirect( mkt_entry_url() );
			exit;
		}
	},
	5
);

add_filter(
	'template_include',
	static function ( string $template ): string {
		$screen = mkt_current_screen();
		if ( ! $screen ) {
			return $template;
		}
		if ( ! array_key_exists( $screen, mkt_screens() ) ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
			return get_404_template() ?: MKT_THEME_DIR . '/templates/dashboard/404.php';
		}
		$file = MKT_THEME_DIR . '/templates/dashboard/' . $screen . '.php';
		return is_readable( $file ) ? $file : MKT_THEME_DIR . '/templates/dashboard/placeholder.php';
	}
);

add_filter(
	'document_title_parts',
	static function ( array $parts ): array {
		$screen = mkt_current_screen();
		if ( $screen && isset( mkt_screens()[ $screen ] ) ) {
			$parts['title'] = mkt_screens()[ $screen ]['title'];
		}
		return $parts;
	}
);
