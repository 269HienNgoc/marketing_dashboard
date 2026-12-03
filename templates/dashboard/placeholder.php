<?php
/**
 * Màn hình chưa được dựng (giai đoạn 3).
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

$mkt_screen = mkt_screens()[ mkt_current_screen() ];
get_template_part( 'template-parts/layout/start' );
?>
<div class="flex flex-col items-center justify-center text-center py-24 gap-space-md">
	<div class="w-14 h-14 rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
		<?php mkt_icon( $mkt_screen['icon'], 'text-[28px]' ); ?>
	</div>
	<h1 class="font-headline-lg text-headline-lg text-on-surface"><?php echo esc_html( $mkt_screen['title'] ); ?></h1>
	<p class="font-body-md text-body-md text-on-surface-variant max-w-md"><?php esc_html_e( 'Màn hình này đang được xây dựng.', 'marketingtheme' ); ?></p>
	<a href="<?php echo esc_url( mkt_dashboard_url() ); ?>" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg hover:bg-primary-container transition-colors">
		<?php mkt_icon( 'arrow_back', 'text-[18px]' ); ?><?php esc_html_e( 'Về Tổng quan', 'marketingtheme' ); ?>
	</a>
</div>
<?php
get_template_part( 'template-parts/layout/end' );
