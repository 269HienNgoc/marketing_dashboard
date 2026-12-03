<?php
/**
 * Đóng layout dashboard + bottom nav mobile.
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

$mkt_current = mkt_current_screen();
?>
		</div>
	</main>
</div>

<nav class="lg:hidden fixed bottom-0 inset-x-0 h-16 bg-surface-container-lowest shadow-[0_-1px_8px_rgba(0,0,0,0.06)] z-30 grid grid-cols-5" aria-label="<?php esc_attr_e( 'Điều hướng nhanh', 'marketingtheme' ); ?>">
	<?php foreach ( mkt_screens() as $mkt_slug => $mkt_s ) : ?>
		<?php
		if ( ! $mkt_s['mobile_nav'] ) {
			continue;
		}
		$mkt_active = $mkt_slug === $mkt_current;
		?>
		<a href="<?php echo esc_url( mkt_dashboard_url( $mkt_slug ) ); ?>" class="flex flex-col items-center justify-center gap-0.5 font-label-sm text-label-sm <?php echo $mkt_active ? 'text-primary' : 'text-on-surface-variant'; ?>">
			<?php mkt_icon( $mkt_s['icon'], 'text-[22px]' ); ?>
			<span class="truncate max-w-full px-1"><?php echo esc_html( $mkt_s['short'] ); ?></span>
		</a>
	<?php endforeach; ?>
</nav>

<?php wp_footer(); ?>
</body>
</html>
