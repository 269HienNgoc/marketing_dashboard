<?php
/**
 * Hàng chip chọn thương hiệu (đầu mỗi màn hình).
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="flex items-center gap-2 overflow-x-auto pb-1 -mx-1 px-1" x-show="$store.dash.brands.length > 1">
	<button type="button" class="px-4 py-1.5 rounded-full font-label-lg text-label-lg whitespace-nowrap transition-colors"
		:class="$store.dash.brand === 'all' ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-lowest text-on-surface hover:bg-surface-container'"
		@click="$store.dash.setBrand('all')"><?php esc_html_e( 'Tất cả', 'marketingtheme' ); ?></button>
	<template x-for="b in $store.dash.brands" :key="b.id">
		<button type="button" class="px-4 py-1.5 rounded-full font-label-lg text-label-lg whitespace-nowrap transition-colors"
			:class="$store.dash.brand === String(b.id) ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-lowest text-on-surface hover:bg-surface-container'"
			@click="$store.dash.setBrand(String(b.id))" x-text="b.name"></button>
	</template>
</div>
