<?php
/**
 * 404 trong dashboard.
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

get_template_part( 'template-parts/layout/start' );
?>
<div class="flex flex-col items-center justify-center text-center py-24 gap-space-md">
	<h1 class="font-display-lg text-display-lg text-on-surface">404</h1>
	<p class="font-body-md text-body-md text-on-surface-variant"><?php esc_html_e( 'Không tìm thấy trang.', 'marketingtheme' ); ?></p>
	<a href="<?php echo esc_url( mkt_dashboard_url() ); ?>" class="text-primary font-label-lg text-label-lg"><?php esc_html_e( 'Về Tổng quan', 'marketingtheme' ); ?></a>
</div>
<?php
get_template_part( 'template-parts/layout/end' );
