<?php
/**
 * Marketing Theme: chỉ nạp các module trong inc/.
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

define( 'MKT_THEME_VERSION', '0.1.0' );
define( 'MKT_THEME_DIR', get_template_directory() );
define( 'MKT_THEME_URI', get_template_directory_uri() );

require_once MKT_THEME_DIR . '/inc/setup.php';
require_once MKT_THEME_DIR . '/inc/screens.php';
require_once MKT_THEME_DIR . '/inc/routing.php';
require_once MKT_THEME_DIR . '/inc/access.php';
require_once MKT_THEME_DIR . '/inc/assets.php';
require_once MKT_THEME_DIR . '/inc/helpers.php';
require_once MKT_THEME_DIR . '/inc/login.php';
