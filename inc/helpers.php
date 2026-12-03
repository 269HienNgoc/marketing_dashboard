<?php
/**
 * Helper hiển thị dùng chung cho các template dashboard.
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

/** In icon Material Symbols. */
function mkt_icon( string $name, string $class = 'text-[20px]' ): void {
	printf( '<span class="material-symbols-outlined %s" aria-hidden="true">%s</span>', esc_attr( $class ), esc_html( $name ) );
}

/** Tiêu đề trang (phần bên trái). */
function mkt_page_head( string $eyebrow, string $title, string $desc ): void {
	?>
	<div class="flex flex-col space-y-1 min-w-0">
		<div class="flex flex-wrap items-center gap-3">
			<span class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm uppercase tracking-wider"><?php echo esc_html( $eyebrow ); ?></span>
			<span class="flex items-center gap-1.5 text-on-surface-variant font-label-sm text-label-sm">
				<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
				<span x-text="$store.dash.syncLabel()"></span>
			</span>
		</div>
		<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight"><?php echo esc_html( $title ); ?></h1>
		<p class="font-body-sm text-body-sm text-on-surface-variant">
			<?php echo esc_html( $desc ); ?> ·
			<span x-text="$store.dash.brandLabel()"></span> ·
			<span x-text="$store.dash.rangeLabel()"></span>
		</p>
	</div>
	<?php
}

/** Nút làm mới dữ liệu (dùng trong component screen()). */
function mkt_refresh_button(): void {
	?>
	<button type="button" @click="load()" class="flex items-center gap-2 px-3.5 py-2 rounded-lg bg-primary text-on-primary hover:bg-primary-container transition-colors shadow-sm font-label-lg text-label-lg">
		<span class="material-symbols-outlined text-[18px]" :class="loading && 'animate-spin'" aria-hidden="true">sync</span><span><?php esc_html_e( 'Làm mới', 'marketingtheme' ); ?></span>
	</button>
	<?php
}

/**
 * Thẻ KPI.
 *
 * @param array{key:string, title:string, icon:string, fmt?:string, invert?:bool, tone?:string, sub?:string, unit?:string, value?:string} $a
 *        fmt: hàm trong $fmt (num|compact|money|pct|dur); value: biểu thức Alpine thay cho giá trị mặc định; sub: biểu thức Alpine dòng phụ.
 */
function mkt_kpi( array $a ): void {
	$tones = array(
		'primary'   => 'bg-primary-fixed text-on-primary-fixed',
		'secondary' => 'bg-secondary-container text-on-secondary-container',
		'tertiary'  => 'bg-tertiary-fixed text-on-tertiary-fixed',
	);
	$key   = $a['key'];
	$fmt   = $a['fmt'] ?? 'num';
	$value = $a['value'] ?? "\$fmt.$fmt(kpi('$key').value)";
	$inv   = ! empty( $a['invert'] ) ? 'true' : 'false';
	?>
	<div class="mkt-card flex flex-col gap-space-sm min-w-0">
		<div class="flex items-start justify-between gap-2">
			<span class="font-label-md text-label-md text-on-surface-variant"><?php echo esc_html( $a['title'] ); ?></span>
			<span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 <?php echo esc_attr( $tones[ $a['tone'] ?? 'primary' ] ); ?>"><?php mkt_icon( $a['icon'], 'text-[18px]' ); ?></span>
		</div>
		<template x-if="loading && !d"><div class="mkt-skeleton h-8 w-24"></div></template>
		<div x-show="d" class="flex flex-wrap items-baseline gap-x-2 gap-y-1">
			<span class="font-kpi-value text-headline-lg lg:text-kpi-value text-on-surface" x-text="<?php echo esc_attr( $value ); ?>"></span>
			<?php if ( ! empty( $a['unit'] ) ) : ?>
				<span class="font-body-sm text-body-sm text-on-surface-variant"><?php echo esc_html( $a['unit'] ); ?></span>
			<?php endif; ?>
			<span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full font-label-sm text-label-sm" :class="changeClass('<?php echo esc_js( $key ); ?>', <?php echo $inv; ?>)">
				<span class="material-symbols-outlined text-[14px]" aria-hidden="true" x-text="changeIcon('<?php echo esc_js( $key ); ?>')"></span>
				<span x-text="$fmt.change(kpi('<?php echo esc_js( $key ); ?>').change)"></span>
			</span>
		</div>
		<?php if ( ! empty( $a['sub'] ) ) : ?>
			<p class="font-body-sm text-body-sm text-on-surface-variant" x-show="d" x-text="<?php echo esc_attr( $a['sub'] ); ?>"></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Nhóm nút chọn (segmented) gắn với params[$param] của component.
 *
 * @param array<string,string> $options key => nhãn.
 * @param string               $count   Biểu thức Alpine trả về số đếm theo key (tuỳ chọn), dùng "%k" làm chỗ cho key.
 */
function mkt_segmented( string $param, array $options, string $count = '' ): void {
	?>
	<div class="inline-flex flex-wrap items-center gap-1 p-1 rounded-lg bg-surface-container-lowest shadow-sm">
		<?php foreach ( $options as $k => $label ) : ?>
			<button type="button" class="px-3 py-1.5 rounded-md font-label-md text-label-md whitespace-nowrap transition-colors"
				:class="params.<?php echo esc_attr( $param ); ?> === '<?php echo esc_js( (string) $k ); ?>' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-low'"
				@click="set('<?php echo esc_js( $param ); ?>', '<?php echo esc_js( (string) $k ); ?>')">
				<?php echo esc_html( $label ); ?>
				<?php if ( $count ) : ?>
					<span class="ml-1 opacity-80" x-show="d" x-text="d ? '(' + (<?php echo esc_attr( str_replace( '%k', "'" . esc_js( (string) $k ) . "'", $count ) ); ?>) + ')' : ''"></span>
				<?php endif; ?>
			</button>
		<?php endforeach; ?>
	</div>
	<?php
}

/** Tiêu đề 1 khối. */
function mkt_section_head( string $title, string $desc = '' ): void {
	?>
	<div class="min-w-0">
		<h2 class="font-headline-sm text-headline-sm text-on-surface"><?php echo esc_html( $title ); ?></h2>
		<?php if ( $desc ) : ?>
			<p class="font-body-sm text-body-sm text-on-surface-variant"><?php echo esc_html( $desc ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/** Hộp lỗi. */
function mkt_error_box(): void {
	?>
	<div x-show="error" x-cloak class="mkt-card bg-error-container! text-on-error-container flex items-center gap-2">
		<?php mkt_icon( 'error' ); ?><span x-text="error"></span>
	</div>
	<?php
}

/** Phân trang cho d.table. */
function mkt_pager( string $noun = 'mục' ): void {
	?>
	<template x-if="d && d.table && d.table.total > 0">
	<div class="flex flex-wrap items-center justify-between gap-2 pt-space-md font-label-md text-label-md text-on-surface-variant">
		<span x-text="'Trang ' + d.table.page + '/' + d.table.pages + ' · ' + $fmt.num(d.table.total) + ' <?php echo esc_js( $noun ); ?>'"></span>
		<div class="flex items-center gap-1">
			<button type="button" class="w-8 h-8 rounded-md flex items-center justify-center hover:bg-surface-container-low disabled:opacity-40" :disabled="d.table.page <= 1" @click="goPage(d.table.page - 1)" aria-label="<?php esc_attr_e( 'Trang trước', 'marketingtheme' ); ?>"><?php mkt_icon( 'chevron_left', 'text-[18px]' ); ?></button>
			<template x-for="(n, i) in pageList()" :key="i">
				<button type="button" class="min-w-8 h-8 px-2 rounded-md" :class="n === d.table.page ? 'bg-primary text-on-primary' : (n === '…' ? 'cursor-default' : 'hover:bg-surface-container-low')" @click="n !== '…' && goPage(n)" x-text="n"></button>
			</template>
			<button type="button" class="w-8 h-8 rounded-md flex items-center justify-center hover:bg-surface-container-low disabled:opacity-40" :disabled="d.table.page >= d.table.pages" @click="goPage(d.table.page + 1)" aria-label="<?php esc_attr_e( 'Trang sau', 'marketingtheme' ); ?>"><?php mkt_icon( 'chevron_right', 'text-[18px]' ); ?></button>
		</div>
	</div>
	</template>
	<?php
}

/** Dòng "không có dữ liệu" cho bảng. */
function mkt_empty_row( int $cols, string $text = 'Không có dữ liệu trong kỳ này.' ): void {
	printf( '<tr x-show="d && !d.table.items.length"><td colspan="%d" class="px-space-lg py-8 text-center text-on-surface-variant">%s</td></tr>', (int) $cols, esc_html( $text ) );
}

/**
 * Logo nhận diện: ảnh "Logo tuỳ chỉnh" (Customizer) nếu có, ngược lại là ô icon chữ thập.
 * Không bọc link (gọi trong thẻ <a> sẵn có). Không dùng font Material Symbols để trang login nhẹ.
 *
 * @param string $class Class thêm cho phần tử ngoài cùng.
 */
function mkt_logo_html( string $class = '' ): string {
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( $logo_id ) {
		$img = wp_get_attachment_image(
			$logo_id,
			'medium',
			false,
			array(
				'class' => trim( 'mkt-logo-img object-contain ' . $class ),
				'alt'   => get_bloginfo( 'name', 'display' ),
			)
		);
		if ( $img ) {
			return $img;
		}
	}
	return '<span class="' . esc_attr( trim( 'mkt-logo-mark ' . $class ) ) . '" aria-hidden="true">'
		. '<svg viewBox="0 0 24 24" width="60%" height="60%" fill="currentColor"><path d="M10 3h4v7h7v4h-7v7h-4v-7H3v-4h7z"/></svg>'
		. '</span>';
}
