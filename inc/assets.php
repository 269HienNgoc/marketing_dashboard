<?php
/**
 * Enqueue asset build bởi Vite (dist/.vite/manifest.json).
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

function mkt_vite_manifest(): array {
	static $manifest = null;
	if ( null === $manifest ) {
		$file     = MKT_THEME_DIR . '/dist/.vite/manifest.json';
		$manifest = is_readable( $file ) ? (array) json_decode( (string) file_get_contents( $file ), true ) : array();
	}
	return $manifest;
}

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( ! mkt_current_screen() ) {
			return;
		}
		$entry = mkt_vite_manifest()['src/js/main.js'] ?? null;
		if ( ! $entry ) {
			return; // Chưa build: chạy "npm run build".
		}
		$ver = (string) filemtime( MKT_THEME_DIR . '/dist/.vite/manifest.json' );

		foreach ( $entry['css'] ?? array() as $i => $css ) {
			wp_enqueue_style( 'mkt-app-' . $i, MKT_THEME_URI . '/dist/' . $css, array(), $ver );
		}
		wp_enqueue_script_module( 'mkt-app', MKT_THEME_URI . '/dist/' . $entry['file'], array(), $ver );
	}
);

// Cấu hình cho JS (đọc trong src/js/config.js).
add_action(
	'wp_head',
	static function (): void {
		if ( ! mkt_current_screen() ) {
			return;
		}
		$user   = wp_get_current_user();
		$config = array(
			'restUrl'   => esc_url_raw( rest_url( 'mkd/v1/' ) ),
			'nonce'     => wp_create_nonce( 'wp_rest' ),
			'screen'    => mkt_current_screen(),
			'isManager' => mkt_user_is_manager(),
			'pluginOk'  => defined( 'MKD_VERSION' ),
			'user'      => array( 'name' => $user->display_name ),
		);
		printf( '<script id="mkt-config" type="application/json">%s</script>' . "\n", wp_json_encode( $config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ) );
	},
	1
);
