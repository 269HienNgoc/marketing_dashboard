<?php
/**
 * Chọn kỳ báo cáo (header).
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="relative" x-data="{ open: false }" @click.outside="open = false">
	<button type="button" class="flex items-center gap-2 px-3 py-2 bg-surface-container-low rounded-lg text-on-surface hover:bg-surface-container transition-colors" @click="open = !open" :aria-expanded="open">
		<?php mkt_icon( 'calendar_today', 'text-primary text-[20px]' ); ?>
		<span class="font-label-md text-label-md sm:font-label-lg sm:text-label-lg font-medium whitespace-nowrap">
			<span class="hidden sm:inline" x-text="$store.dash.presetLabel() + ': '"></span><span x-text="$store.dash.rangeLabel()"></span>
		</span>
		<?php mkt_icon( 'arrow_drop_down', 'text-on-surface-variant text-[18px]' ); ?>
	</button>
	<div class="absolute right-0 mt-2 w-72 bg-surface-container-lowest rounded-lg shadow-lg p-2 z-50" x-show="open" x-transition x-cloak>
		<template x-for="p in $store.dash.presets" :key="p.key">
			<button type="button" class="w-full flex items-center justify-between px-3 py-2 rounded-md hover:bg-surface-container-low font-label-lg text-label-lg text-left"
				:class="$store.dash.preset === p.key ? 'text-primary font-semibold' : ''"
				@click="$store.dash.setPreset(p.key); if (p.key !== 'custom') open = false">
				<span x-text="p.label"></span>
				<span x-show="$store.dash.preset === p.key"><?php mkt_icon( 'check', 'text-[18px]' ); ?></span>
			</button>
		</template>
		<div class="grid grid-cols-2 gap-2 px-1 pt-2 mt-1 border-t border-outline-variant/40" x-show="$store.dash.preset === 'custom'">
			<label class="flex flex-col gap-1 font-label-sm text-label-sm text-on-surface-variant"><?php esc_html_e( 'Từ ngày', 'marketingtheme' ); ?>
				<input type="date" class="rounded-md bg-surface-container-low px-2 py-1.5 text-on-surface font-body-sm text-body-sm" :value="$store.dash.from" @change="$store.dash.setCustom($event.target.value, $store.dash.to)">
			</label>
			<label class="flex flex-col gap-1 font-label-sm text-label-sm text-on-surface-variant"><?php esc_html_e( 'Đến ngày', 'marketingtheme' ); ?>
				<input type="date" class="rounded-md bg-surface-container-low px-2 py-1.5 text-on-surface font-body-sm text-body-sm" :value="$store.dash.to" @change="$store.dash.setCustom($store.dash.from, $event.target.value)">
			</label>
		</div>
	</div>
</div>
