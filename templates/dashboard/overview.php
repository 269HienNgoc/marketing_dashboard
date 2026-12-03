<?php
/**
 * Màn hình 1: Tổng quan điều hành (Executive Overview).
 * Stitch: mobile fc0d75b1…, desktop e658a1c4… (xem design/stitch/overview-*.{html,jpg}).
 * Dữ liệu: GET mkd/v1/overview → Alpine component overviewScreen (src/js/screens/overview.js).
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

/*
 * KPI card: key (trong d.kpis) => [tiêu đề, icon, kiểu định dạng, đảo chiều tốt/xấu, nền icon]
 */
$mkt_kpis = array(
	'followers_total'      => array( 'Tổng lượt theo dõi', 'group', 'compact', false, 'bg-primary-fixed text-on-primary-fixed' ),
	'reach'                => array( 'Reach toàn hệ thống', 'public', 'compact', false, 'bg-primary-fixed text-on-primary-fixed' ),
	'ad_spend'             => array( 'Ngân sách quảng cáo', 'payments', 'money', true, 'bg-tertiary-fixed text-on-tertiary-fixed' ),
	'inbox_total'          => array( 'Tổng inbox mới (Pancake)', 'forum', 'num', false, 'bg-primary-fixed text-on-primary-fixed' ),
	'phones'               => array( 'Inbox thu được SĐT', 'call', 'num', false, 'bg-secondary-container text-on-secondary-container' ),
	'appointments'         => array( 'Tổng lịch hẹn khám', 'event_available', 'num', false, 'bg-secondary-container text-on-secondary-container' ),
	'cost_per_inbox'       => array( 'Chi phí / Inbox (CPI)', 'chat', 'money', true, 'bg-tertiary-fixed text-on-tertiary-fixed' ),
	'cost_per_appointment' => array( 'Chi phí / Lịch hẹn (CPA)', 'verified', 'money', true, 'bg-tertiary-fixed text-on-tertiary-fixed' ),
);

// Dòng phụ dưới mỗi KPI (biểu thức Alpine).
$mkt_kpi_sub = array(
	'followers_total' => "'+' + \$fmt.num(kpi('followers_new').value) + ' người theo dõi mới'",
	'reach'           => "\$fmt.compact(kpi('engagement').value) + ' lượt tương tác'",
	'ad_spend'        => "'Kỳ trước: ' + \$fmt.money(kpi('ad_spend').prev)",
	'inbox_total'     => "'Kỳ trước: ' + \$fmt.num(kpi('inbox_total').prev) + ' hội thoại'",
	'phones'          => "'Tỷ lệ thu SĐT: ' + \$fmt.pct(kpi('phone_rate').value)",
	'appointments'    => "\$fmt.num(kpi('visits').value) + ' ca đến khám thực tế'",
	'cost_per_inbox'  => "'Kỳ trước: ' + \$fmt.money(kpi('cost_per_inbox').prev)",
	'cost_per_appointment' => "'Tỷ lệ đặt hẹn / inbox: ' + \$fmt.pct(kpi('appointment_rate').value)",
);

get_template_part( 'template-parts/layout/start' );
?>
<div x-data="overviewScreen" class="flex flex-col space-y-space-xl">

	<!-- Tiêu đề + hành động -->
	<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
		<div class="flex flex-col space-y-1">
			<div class="flex flex-wrap items-center gap-3">
				<span class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm uppercase tracking-wider"><?php esc_html_e( 'Hệ thống báo cáo điều hành', 'marketingtheme' ); ?></span>
				<span class="flex items-center gap-1.5 text-on-surface-variant font-label-sm text-label-sm">
					<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
					<span x-text="$store.dash.syncLabel()"></span>
				</span>
			</div>
			<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight"><?php esc_html_e( 'Tổng quan điều hành', 'marketingtheme' ); ?></h1>
			<p class="font-body-sm text-body-sm text-on-surface-variant">
				<?php esc_html_e( 'Hiệu suất đa kênh và phễu chuyển đổi khách hàng', 'marketingtheme' ); ?> ·
				<span x-text="$store.dash.brandLabel()"></span> ·
				<span x-text="$store.dash.rangeLabel()"></span>
			</p>
		</div>
		<div class="flex flex-wrap items-center gap-space-sm">
			<button type="button" disabled title="<?php esc_attr_e( 'Sẽ có ở giai đoạn 6', 'marketingtheme' ); ?>" class="flex items-center gap-2 px-3.5 py-2 rounded-lg bg-surface-container-lowest text-on-surface-variant shadow-sm font-label-lg text-label-lg opacity-60 cursor-not-allowed">
				<?php mkt_icon( 'download', 'text-[18px] text-primary' ); ?><span><?php esc_html_e( 'Xuất báo cáo PDF/Excel', 'marketingtheme' ); ?></span>
			</button>
			<button type="button" @click="load()" class="flex items-center gap-2 px-3.5 py-2 rounded-lg bg-primary text-on-primary hover:bg-primary-container transition-colors shadow-sm font-label-lg text-label-lg">
				<span class="material-symbols-outlined text-[18px]" :class="loading && 'animate-spin'" aria-hidden="true">sync</span><span><?php esc_html_e( 'Làm mới', 'marketingtheme' ); ?></span>
			</button>
		</div>
	</div>

	<?php get_template_part( 'template-parts/brand-chips' ); ?>

	<!-- Lỗi -->
	<div x-show="error" x-cloak class="mkt-card bg-error-container! text-on-error-container flex items-center gap-2">
		<?php mkt_icon( 'error' ); ?><span x-text="error"></span>
	</div>

	<!-- KPI -->
	<div class="grid grid-cols-2 xl:grid-cols-4 gap-gutter lg:gap-space-lg">
		<?php foreach ( $mkt_kpis as $mkt_key => list( $mkt_title, $mkt_icon_name, $mkt_format, $mkt_invert, $mkt_icon_bg ) ) : ?>
			<div class="mkt-card flex flex-col gap-space-sm min-w-0">
				<div class="flex items-start justify-between gap-2">
					<span class="font-label-md text-label-md text-on-surface-variant"><?php echo esc_html( $mkt_title ); ?></span>
					<span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 <?php echo esc_attr( $mkt_icon_bg ); ?>"><?php mkt_icon( $mkt_icon_name, 'text-[18px]' ); ?></span>
				</div>
				<template x-if="loading && !d"><div class="mkt-skeleton h-8 w-24"></div></template>
				<div x-show="d" class="flex flex-wrap items-baseline gap-2">
					<span class="font-kpi-value text-headline-lg lg:text-kpi-value text-on-surface" x-text="$fmt.<?php echo esc_js( $mkt_format ); ?>(kpi('<?php echo esc_js( $mkt_key ); ?>').value)"></span>
					<span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full font-label-sm text-label-sm"
						:class="changeClass('<?php echo esc_js( $mkt_key ); ?>', <?php echo $mkt_invert ? 'true' : 'false'; ?>)">
						<span class="material-symbols-outlined text-[14px]" aria-hidden="true" x-text="changeIcon('<?php echo esc_js( $mkt_key ); ?>')"></span>
						<span x-text="$fmt.change(kpi('<?php echo esc_js( $mkt_key ); ?>').change)"></span>
					</span>
				</div>
				<p class="font-body-sm text-body-sm text-on-surface-variant truncate" x-show="d" x-text="<?php echo esc_attr( $mkt_kpi_sub[ $mkt_key ] ); ?>"></p>
			</div>
		<?php endforeach; ?>
	</div>

	<!-- Biểu đồ -->
	<div class="grid grid-cols-1 xl:grid-cols-2 gap-gutter lg:gap-space-lg">
		<section class="mkt-card">
			<div class="flex items-start justify-between gap-2 mb-space-md">
				<div>
					<h2 class="font-headline-sm text-headline-sm text-on-surface"><?php esc_html_e( 'Tăng trưởng người theo dõi', 'marketingtheme' ); ?></h2>
					<p class="font-body-sm text-body-sm text-on-surface-variant"><?php esc_html_e( 'Tổng followers lũy kế, 6 tuần gần nhất', 'marketingtheme' ); ?></p>
				</div>
				<span class="px-2.5 py-1 rounded-full bg-secondary-container/60 text-on-secondary-container font-label-sm text-label-sm whitespace-nowrap" x-show="d" x-text="'+' + $fmt.compact(kpi('followers_new').value) + ' mới'"></span>
			</div>
			<div class="h-60"><canvas x-ref="followers"></canvas></div>
		</section>

		<section class="mkt-card">
			<div class="flex items-start justify-between gap-2 mb-space-md">
				<div>
					<h2 class="font-headline-sm text-headline-sm text-on-surface"><?php esc_html_e( 'Reach & Tương tác theo tuần', 'marketingtheme' ); ?></h2>
					<p class="font-body-sm text-body-sm text-on-surface-variant"><?php esc_html_e( 'Độ phủ nội dung và phản hồi', 'marketingtheme' ); ?></p>
				</div>
				<div class="flex items-center gap-3 font-label-sm text-label-sm text-on-surface-variant">
					<span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-primary"></span>Reach</span>
					<span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-secondary"></span><?php esc_html_e( 'Tương tác', 'marketingtheme' ); ?></span>
				</div>
			</div>
			<div class="h-60"><canvas x-ref="reach"></canvas></div>
		</section>

		<section class="mkt-card">
			<div class="flex items-start justify-between gap-2 mb-space-md">
				<div>
					<h2 class="font-headline-sm text-headline-sm text-on-surface"><?php esc_html_e( 'Inbox & Đặt hẹn', 'marketingtheme' ); ?></h2>
					<p class="font-body-sm text-body-sm text-on-surface-variant"><?php esc_html_e( 'Chuyển đổi từ hội thoại (Pancake)', 'marketingtheme' ); ?></p>
				</div>
				<div class="flex items-center gap-3 font-label-sm text-label-sm text-on-surface-variant">
					<span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-primary"></span>Inbox</span>
					<span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-brand-green"></span><?php esc_html_e( 'Đặt hẹn', 'marketingtheme' ); ?></span>
				</div>
			</div>
			<div class="h-60"><canvas x-ref="inbox"></canvas></div>
		</section>

		<section class="mkt-card">
			<div class="flex items-start justify-between gap-2 mb-space-md">
				<div>
					<h2 class="font-headline-sm text-headline-sm text-on-surface"><?php esc_html_e( 'Chi phí quảng cáo & Cost per Inbox', 'marketingtheme' ); ?></h2>
					<p class="font-body-sm text-body-sm text-on-surface-variant" x-show="d" x-text="'CPI trung bình kỳ này: ' + $fmt.money(kpi('cost_per_inbox').value)"></p>
				</div>
				<span class="px-2.5 py-1 rounded-full font-label-sm text-label-sm whitespace-nowrap" x-show="d" :class="changeClass('cost_per_inbox', true)" x-text="$fmt.change(kpi('cost_per_inbox').change)"></span>
			</div>
			<div class="h-60"><canvas x-ref="spend"></canvas></div>
		</section>
	</div>

	<!-- Phễu + Kênh -->
	<div class="grid grid-cols-1 xl:grid-cols-3 gap-gutter lg:gap-space-lg">
		<section class="mkt-card xl:col-span-2">
			<div class="flex items-start justify-between gap-2 mb-space-lg">
				<div>
					<h2 class="font-headline-sm text-headline-sm text-on-surface"><?php esc_html_e( 'Phễu chuyển đổi: Social Media đến Khám lâm sàng', 'marketingtheme' ); ?></h2>
					<p class="font-body-sm text-body-sm text-on-surface-variant"><?php esc_html_e( 'Lưu lượng khách qua từng giai đoạn trong kỳ', 'marketingtheme' ); ?></p>
				</div>
				<span class="px-2.5 py-1 rounded-full bg-secondary-container/60 text-on-secondary-container font-label-sm text-label-sm whitespace-nowrap" x-show="d" x-text="'Tỷ lệ chốt hẹn ' + $fmt.pct(kpi('appointment_rate').value)"></span>
			</div>
			<div class="space-y-space-md">
				<template x-for="(s, i) in (d ? d.funnel : [])" :key="s.key">
					<div>
						<div class="flex items-center justify-between gap-2 mb-1 font-label-md text-label-md">
							<span class="text-on-surface" x-text="(i + 1) + '. ' + s.label"></span>
							<span class="text-primary font-semibold whitespace-nowrap">
								<span x-text="$fmt.num(s.value)"></span>
								<span class="text-on-surface-variant font-normal" x-show="i > 0" x-text="'(' + funnelRate(i) + ')'"></span>
							</span>
						</div>
						<div class="h-2.5 rounded-full bg-surface-container overflow-hidden">
							<div class="h-full rounded-full transition-all duration-500" :class="i < 3 ? 'bg-primary' : 'bg-secondary'" :style="'width:' + funnelWidth(i)"></div>
						</div>
					</div>
				</template>
			</div>
			<div class="mt-space-lg pt-space-md border-t border-outline-variant/40 flex flex-wrap justify-between gap-2 font-label-md text-label-md text-on-surface-variant" x-show="d">
				<span x-text="'Chi phí cho 1 cuộc hẹn khám: ' + $fmt.money(kpi('cost_per_appointment').value)"></span>
				<span x-text="'Đến khám thực tế: ' + $fmt.num(kpi('visits').value) + ' ca'"></span>
			</div>
		</section>

		<section class="mkt-card">
			<h2 class="font-headline-sm text-headline-sm text-on-surface"><?php esc_html_e( 'Kênh tiếp nhận inbox', 'marketingtheme' ); ?></h2>
			<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-lg"><?php esc_html_e( 'Tỷ trọng nguồn phát sinh tin nhắn', 'marketingtheme' ); ?></p>
			<div class="flex h-3 rounded-full overflow-hidden mb-space-lg bg-surface-container">
				<template x-for="(c, i) in (d ? d.channels : [])" :key="c.key">
					<div :style="'width:' + channelShare(c) + '%'" :class="['bg-primary', 'bg-brand-ink', 'bg-brand-green', 'bg-brand-amber'][i]"></div>
				</template>
			</div>
			<div class="grid grid-cols-2 gap-space-sm">
				<template x-for="(c, i) in (d ? d.channels : [])" :key="c.key">
					<div class="rounded-lg bg-surface-container-low p-space-sm">
						<div class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface">
							<span class="w-2 h-2 rounded-full" :class="['bg-primary', 'bg-brand-ink', 'bg-brand-green', 'bg-brand-amber'][i]"></span>
							<span x-text="c.label"></span>
						</div>
						<div class="font-headline-sm text-headline-sm text-on-surface mt-1" x-text="channelShare(c) + '%'"></div>
						<div class="font-body-sm text-body-sm text-on-surface-variant" x-text="$fmt.num(c.value) + ' inbox'"></div>
					</div>
				</template>
			</div>
		</section>
	</div>

	<!-- Xếp hạng thương hiệu / fanpage -->
	<section class="mkt-card overflow-hidden">
		<div class="flex items-start justify-between gap-2 mb-space-md">
			<div>
				<h2 class="font-headline-sm text-headline-sm text-on-surface"><?php esc_html_e( 'Xếp hạng & hiệu suất theo thương hiệu', 'marketingtheme' ); ?></h2>
				<p class="font-body-sm text-body-sm text-on-surface-variant"><?php esc_html_e( 'Tỷ lệ inbox sinh lịch hẹn của từng cơ sở', 'marketingtheme' ); ?></p>
			</div>
			<a href="<?php echo esc_url( mkt_dashboard_url( 'fanpage' ) ); ?>" class="font-label-md text-label-md text-primary whitespace-nowrap flex items-center gap-1"><?php esc_html_e( 'Xem chi tiết', 'marketingtheme' ); ?><?php mkt_icon( 'chevron_right', 'text-[16px]' ); ?></a>
		</div>
		<div class="overflow-x-auto -mx-space-lg">
			<table class="w-full min-w-[640px] text-left">
				<thead>
					<tr class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider border-b border-outline-variant/40">
						<th class="px-space-lg py-2 font-semibold"><?php esc_html_e( 'Thương hiệu / Cơ sở', 'marketingtheme' ); ?></th>
						<th class="px-space-lg py-2 font-semibold text-right"><?php esc_html_e( 'Follower tăng', 'marketingtheme' ); ?></th>
						<th class="px-space-lg py-2 font-semibold text-right">Reach</th>
						<th class="px-space-lg py-2 font-semibold text-right"><?php esc_html_e( 'Tổng inbox', 'marketingtheme' ); ?></th>
						<th class="px-space-lg py-2 font-semibold text-right"><?php esc_html_e( 'Cuộc hẹn', 'marketingtheme' ); ?></th>
						<th class="px-space-lg py-2 font-semibold text-right"><?php esc_html_e( 'Tỷ lệ hẹn', 'marketingtheme' ); ?></th>
					</tr>
				</thead>
				<tbody class="font-body-md text-body-md">
					<template x-for="b in (d ? d.brands : [])" :key="b.id">
						<tr class="border-b border-outline-variant/20 last:border-0 hover:bg-surface-container-low/60">
							<td class="px-space-lg py-3">
								<div class="flex items-center gap-3">
									<span class="w-9 h-9 rounded-full flex items-center justify-center font-label-md text-label-md text-white flex-shrink-0" :style="'background:' + (b.color || '#006194')" x-text="b.short_name || b.name.charAt(0)"></span>
									<div class="min-w-0">
										<div class="font-label-lg text-label-lg text-on-surface font-semibold truncate" x-text="b.name"></div>
										<div class="font-body-sm text-body-sm text-on-surface-variant truncate" x-text="b.description"></div>
									</div>
								</div>
							</td>
							<td class="px-space-lg py-3 text-right text-secondary font-semibold" x-text="'+' + $fmt.num(b.followers_new)"></td>
							<td class="px-space-lg py-3 text-right" x-text="$fmt.num(b.reach)"></td>
							<td class="px-space-lg py-3 text-right" x-text="$fmt.num(b.inbox_total)"></td>
							<td class="px-space-lg py-3 text-right text-primary font-semibold" x-text="$fmt.num(b.appointments)"></td>
							<td class="px-space-lg py-3 text-right">
								<span class="px-2 py-0.5 rounded-full font-label-sm text-label-sm"
									:class="b.rate >= 18 ? 'bg-secondary-container/60 text-on-secondary-container' : (b.rate >= 15 ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-tertiary-fixed text-on-tertiary-fixed')"
									x-text="$fmt.pct(b.rate)"></span>
							</td>
						</tr>
					</template>
				</tbody>
			</table>
		</div>
	</section>
</div>
<?php
get_template_part( 'template-parts/layout/end' );
