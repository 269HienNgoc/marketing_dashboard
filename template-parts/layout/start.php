<?php
/**
 * Mở layout dashboard: <head>, sidebar, header, <main>.
 * Đóng bằng template-parts/layout/end.php.
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

$mkt_current = mkt_current_screen();
$mkt_user    = wp_get_current_user();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-surface font-body-md text-body-md text-on-surface antialiased' ); ?> x-data="{ navOpen: false }">
<?php wp_body_open(); ?>

<?php if ( ! defined( 'MKD_VERSION' ) ) : ?>
	<div class="fixed top-0 inset-x-0 z-[60] bg-error-container text-on-error-container font-label-md text-label-md text-center py-1.5">
		<?php esc_html_e( 'Chưa kích hoạt plugin "Marketing Dashboard Core": dashboard chưa có dữ liệu.', 'marketingtheme' ); ?>
	</div>
<?php endif; ?>

<!-- Lớp phủ khi mở menu trên mobile -->
<div class="fixed inset-0 bg-inverse-surface/40 z-40 lg:hidden" x-show="navOpen" x-transition.opacity @click="navOpen = false" x-cloak></div>

<aside class="fixed left-0 top-0 h-screen w-72 bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 flex flex-col justify-between transition-transform -translate-x-full lg:translate-x-0"
	:class="navOpen ? 'translate-x-0' : ''">
	<div class="flex flex-col flex-1 overflow-y-auto">
		<div class="p-space-lg flex items-center gap-3">
			<?php if ( get_theme_mod( 'custom_logo' ) ) : ?>
				<?php echo mkt_logo_html( 'w-10 h-10 rounded-lg flex-shrink-0' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php else : ?>
				<div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center text-on-primary shadow-sm flex-shrink-0">
					<?php mkt_icon( 'local_hospital', 'text-[24px]' ); ?>
				</div>
			<?php endif; ?>
			<div class="flex flex-col min-w-0">
				<span class="font-headline-sm text-headline-sm text-on-surface truncate"><?php bloginfo( 'name' ); ?></span>
				<span class="font-label-sm text-label-sm text-on-surface-variant truncate"><?php esc_html_e( 'Hệ thống Quản trị & CRM', 'marketingtheme' ); ?></span>
			</div>
		</div>

		<?php get_template_part( 'template-parts/brand-switcher' ); ?>

		<nav class="flex-1 px-space-md space-y-1" aria-label="<?php esc_attr_e( 'Điều hướng dashboard', 'marketingtheme' ); ?>">
			<?php foreach ( mkt_screens() as $mkt_slug => $mkt_s ) : ?>
				<?php $mkt_active = $mkt_slug === $mkt_current; ?>
				<a href="<?php echo esc_url( mkt_dashboard_url( $mkt_slug ) ); ?>"
					<?php echo $mkt_active ? 'aria-current="page"' : ''; ?>
					class="flex items-center gap-3 px-space-md py-2.5 rounded-lg transition-colors font-label-lg text-label-lg <?php echo $mkt_active ? 'bg-primary-container text-on-primary-container font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface'; ?>">
					<?php mkt_icon( $mkt_s['icon'] ); ?>
					<span class="truncate"><?php echo esc_html( $mkt_s['title'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</nav>
	</div>

	<div class="mx-space-md mb-space-md space-y-2">
		<?php if ( mkt_user_is_manager() ) : ?>
			<a href="<?php echo esc_url( admin_url() ); ?>" class="flex items-center gap-2 px-space-md py-2 rounded-lg text-on-surface-variant hover:bg-surface-container-high font-label-md text-label-md">
				<?php mkt_icon( 'settings', 'text-[18px]' ); ?><?php esc_html_e( 'Cấu hình (wp-admin)', 'marketingtheme' ); ?>
			</a>
		<?php endif; ?>
		<div class="p-space-md bg-surface-container-low rounded-lg flex items-center justify-between">
			<div class="flex items-center gap-2">
				<span class="w-2 h-2 rounded-full bg-secondary-fixed-dim animate-pulse"></span>
				<span class="font-label-sm text-label-sm text-on-surface-variant font-medium" x-text="$store.dash.syncLabel()"><?php esc_html_e( 'Đang kiểm tra đồng bộ…', 'marketingtheme' ); ?></span>
			</div>
			<?php mkt_icon( 'cloud_done', 'text-[18px] text-on-surface-variant' ); ?>
		</div>
	</div>
</aside>

<div class="lg:pl-72 flex flex-col min-h-screen">
	<header class="fixed top-0 left-0 lg:left-72 right-0 h-16 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-30 px-gutter lg:px-space-xl flex items-center justify-between gap-space-md">
		<div class="flex items-center gap-space-sm min-w-0">
			<button type="button" class="lg:hidden w-9 h-9 rounded-lg flex items-center justify-center text-on-surface hover:bg-surface-container" @click="navOpen = true" aria-label="<?php esc_attr_e( 'Mở menu', 'marketingtheme' ); ?>">
				<?php mkt_icon( 'menu' ); ?>
			</button>
			<div class="hidden sm:flex flex-col min-w-0 lg:hidden">
				<span class="font-headline-sm text-headline-sm text-on-surface truncate"><?php bloginfo( 'name' ); ?></span>
				<span class="font-label-sm text-label-sm text-on-surface-variant truncate"><?php echo esc_html( mkt_screens()[ $mkt_current ]['title'] ?? '' ); ?></span>
			</div>
			<div class="hidden lg:flex items-center gap-2 px-3 py-1.5 bg-secondary-container/40 rounded-full text-on-secondary-container">
				<?php mkt_icon( 'sync', 'text-[16px]' ); ?>
				<span class="font-label-sm text-label-sm font-semibold" x-text="$store.dash.syncLabel()"></span>
			</div>
		</div>

		<div class="flex items-center gap-space-md">
			<?php get_template_part( 'template-parts/period-picker' ); ?>
			<div class="h-6 w-px bg-outline-variant/40 hidden md:block"></div>
			<div class="relative" x-data="{ open: false }" @click.outside="open = false">
				<button type="button" class="flex items-center gap-3 pl-1 rounded-lg" @click="open = !open" :aria-expanded="open">
					<span class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-on-primary"><?php mkt_icon( 'person', 'text-[18px]' ); ?></span>
					<span class="hidden md:flex flex-col text-left">
						<span class="font-label-lg text-label-lg font-semibold text-on-surface leading-tight"><?php echo esc_html( $mkt_user->display_name ); ?></span>
						<span class="font-label-sm text-label-sm text-on-surface-variant leading-tight"><?php echo esc_html( mkt_user_is_manager() ? __( 'Quản trị viên', 'marketingtheme' ) : __( 'Người xem báo cáo', 'marketingtheme' ) ); ?></span>
					</span>
				</button>
				<div class="absolute right-0 mt-2 w-48 bg-surface-container-lowest rounded-lg shadow-lg py-1 z-50" x-show="open" x-transition x-cloak>
					<a href="<?php echo esc_url( admin_url( 'profile.php' ) ); ?>" class="flex items-center gap-2 px-3 py-2 hover:bg-surface-container-low font-label-lg text-label-lg"><?php mkt_icon( 'account_circle', 'text-[18px]' ); ?><?php esc_html_e( 'Hồ sơ', 'marketingtheme' ); ?></a>
					<a href="<?php echo esc_url( wp_logout_url() ); ?>" class="flex items-center gap-2 px-3 py-2 hover:bg-surface-container-low font-label-lg text-label-lg text-error"><?php mkt_icon( 'logout', 'text-[18px]' ); ?><?php esc_html_e( 'Đăng xuất', 'marketingtheme' ); ?></a>
				</div>
			</div>
		</div>
	</header>

	<main class="w-full pt-16 pb-20 lg:pb-0 bg-surface min-h-screen">
		<div class="flex flex-col w-full p-gutter md:p-margin lg:p-space-xl space-y-space-xl">
