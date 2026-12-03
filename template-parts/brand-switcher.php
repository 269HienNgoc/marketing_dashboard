<?php
/**
 * Bộ chọn thương hiệu trong sidebar.
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="px-space-md pb-space-md relative" x-data="{ open: false }" @click.outside="open = false">
	<button type="button" class="w-full bg-surface-container-low rounded-lg p-space-sm flex items-center justify-between hover:bg-surface-container transition-colors text-left" @click="open = !open" :aria-expanded="open">
		<span class="flex items-center gap-2 min-w-0">
			<?php mkt_icon( 'domain', 'text-primary text-[20px] flex-shrink-0' ); ?>
			<span class="flex flex-col min-w-0">
				<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider"><?php esc_html_e( 'Cơ sở / Nhãn hàng', 'marketingtheme' ); ?></span>
				<span class="font-label-lg text-label-lg text-on-surface truncate font-semibold" x-text="$store.dash.brandLabel()"></span>
			</span>
		</span>
		<?php mkt_icon( 'unfold_more', 'text-on-surface-variant text-[20px]' ); ?>
	</button>
	<div class="absolute left-space-md right-space-md mt-1 bg-surface-container-lowest rounded-lg shadow-lg py-1 z-10 max-h-72 overflow-y-auto" x-show="open" x-transition x-cloak>
		<button type="button" class="w-full flex items-center justify-between px-3 py-2 hover:bg-surface-container-low font-label-lg text-label-lg text-left" @click="$store.dash.setBrand('all'); open = false">
			<span><?php esc_html_e( 'Tất cả thương hiệu', 'marketingtheme' ); ?></span>
			<span x-show="$store.dash.brand === 'all'"><?php mkt_icon( 'check', 'text-[18px] text-primary' ); ?></span>
		</button>
		<template x-for="b in $store.dash.brands" :key="b.id">
			<button type="button" class="w-full flex items-center justify-between px-3 py-2 hover:bg-surface-container-low font-label-lg text-label-lg text-left" @click="$store.dash.setBrand(String(b.id)); open = false">
				<span class="truncate" x-text="b.name"></span>
				<span x-show="$store.dash.brand === String(b.id)"><?php mkt_icon( 'check', 'text-[18px] text-primary' ); ?></span>
			</button>
		</template>
	</div>
</div>
