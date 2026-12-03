<?php
/**
 * Màn hình 5: Hiệu quả Quảng cáo & Tối ưu chi phí.
 * Stitch: design/stitch/ads-*. Dữ liệu: GET mkd/v1/ads → adsScreen (src/js/screens/ads.js).
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

get_template_part( 'template-parts/layout/start' );
?>
<div x-data="adsScreen" class="flex flex-col space-y-space-xl">
	<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
		<?php mkt_page_head( 'Báo cáo chiến dịch', 'Hiệu quả Quảng cáo & Tối ưu chi phí', 'Ngân sách, chuyển đổi ra inbox, chi phí mỗi lead và phân bổ theo dịch vụ' ); ?>
		<div class="flex flex-wrap items-center gap-space-sm"><?php mkt_refresh_button(); ?></div>
	</div>

	<?php mkt_segmented( 'platform', array( 'all' => 'Tất cả nền tảng', 'meta' => 'Meta Ads', 'tiktok' => 'TikTok Ads' ) ); ?>
	<?php get_template_part( 'template-parts/brand-chips' ); ?>
	<?php mkt_error_box(); ?>

	<div class="grid grid-cols-2 xl:grid-cols-3 gap-gutter lg:gap-space-lg">
		<div class="mkt-card flex flex-col gap-space-sm">
			<div class="flex items-start justify-between"><span class="font-label-md text-label-md text-on-surface-variant"><?php esc_html_e( 'Tổng ngân sách chi tiêu', 'marketingtheme' ); ?></span><span class="w-8 h-8 rounded-lg bg-primary-fixed text-on-primary-fixed flex items-center justify-center"><?php mkt_icon( 'payments', 'text-[18px]' ); ?></span></div>
			<div x-show="d" class="flex items-baseline gap-2"><span class="font-kpi-value text-headline-lg lg:text-kpi-value" x-text="$fmt.compact(kpi('spend').value)"></span><span class="font-body-sm text-body-sm text-on-surface-variant" x-text="'/ ' + $fmt.money(kpi('budget').value)"></span></div>
			<div x-show="d" class="h-2 rounded-full bg-surface-container"><div class="h-full rounded-full bg-primary" :style="'width:' + Math.min(100, kpi('progress').value) + '%'"></div></div>
			<p x-show="d" class="font-body-sm text-body-sm text-on-surface-variant flex justify-between"><span class="text-secondary" x-text="$fmt.pct(kpi('progress').value) + ' tiến độ ngân sách'"></span><span :class="changeClass('spend', true)" class="px-1.5 rounded" x-text="$fmt.change(kpi('spend').change) + ' vs kỳ trước'"></span></p>
		</div>
		<?php
		mkt_kpi( array( 'key' => 'inbox', 'title' => 'Tổng inbox từ quảng cáo', 'icon' => 'forum', 'unit' => 'inbox mới', 'tone' => 'secondary', 'sub' => "'Kỳ trước: ' + \$fmt.num(kpi('inbox').prev)" ) );
		mkt_kpi( array( 'key' => 'cpi', 'title' => 'Chi phí / Inbox (CPI)', 'icon' => 'request_quote', 'fmt' => 'num', 'unit' => 'đ', 'invert' => true, 'tone' => 'tertiary', 'sub' => "'Chuẩn nha khoa: 100.000đ - 140.000đ'" ) );
		mkt_kpi( array( 'key' => 'ctr', 'title' => 'CTR trung bình', 'icon' => 'ads_click', 'value' => "\$fmt.pct(kpi('ctr').value, 2)", 'sub' => "\$fmt.num(kpi('clicks').value) + ' lượt click · chuẩn y tế > 1,8%'" ) );
		mkt_kpi( array( 'key' => 'cpm', 'title' => 'CPM & CPC', 'icon' => 'speed', 'fmt' => 'num', 'unit' => 'đ CPM', 'invert' => true, 'sub' => "'CPC: ' + \$fmt.num(kpi('cpc').value) + 'đ · ' + \$fmt.compact(kpi('impressions').value) + ' hiển thị'" ) );
		mkt_kpi( array( 'key' => 'phone_rate', 'title' => 'Tỷ lệ có SĐT từ ads', 'icon' => 'call', 'value' => "\$fmt.pct(kpi('phone_rate').value)", 'tone' => 'secondary', 'sub' => "\$fmt.num(kpi('phones').value) + ' SĐT · Chi phí / SĐT: ' + \$fmt.money(kpi('cost_per_phone').value)" ) );
		?>
	</div>

	<div class="grid grid-cols-1 xl:grid-cols-5 gap-gutter lg:gap-space-lg">
		<section class="mkt-card xl:col-span-3">
			<div class="mb-space-md"><?php mkt_section_head( 'Phân bổ ngân sách theo dịch vụ', 'Chi tiêu, inbox và CPI của từng nhóm dịch vụ' ); ?></div>
			<div class="grid grid-cols-1 md:grid-cols-[200px_1fr] gap-space-lg items-center">
				<div class="relative h-48">
					<canvas x-ref="services"></canvas>
					<div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none"><span class="font-label-sm text-label-sm text-on-surface-variant uppercase"><?php esc_html_e( 'Tổng chi', 'marketingtheme' ); ?></span><span class="font-headline-md text-headline-md text-primary" x-text="$fmt.compact(kpi('spend').value)"></span></div>
				</div>
				<div class="space-y-space-sm">
					<template x-for="(s, i) in (d ? d.services : [])" :key="s.service">
						<div class="rounded-lg bg-surface-container-low px-space-md py-2 flex items-center gap-3">
							<span class="w-2.5 h-2.5 rounded-full flex-shrink-0" :style="'background:' + palette[i % palette.length]"></span>
							<div class="flex-1 min-w-0"><div class="font-label-lg text-label-lg font-semibold" x-text="s.service"></div><div class="font-body-sm text-body-sm text-on-surface-variant" x-text="s.inbox + ' inbox · CPI ' + $fmt.money(s.cpi)"></div></div>
							<div class="text-right"><div class="font-label-lg text-label-lg font-semibold" x-text="$fmt.money(s.spend)"></div><span class="px-1.5 rounded bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm" x-text="$fmt.pct(s.share, 0)"></span></div>
						</div>
					</template>
				</div>
			</div>
		</section>
		<section class="mkt-card xl:col-span-2">
			<div class="mb-space-md"><?php mkt_section_head( 'Phễu chuyển đổi thực tế', 'Từ chi tiêu quảng cáo đến lịch khám trên Pancake' ); ?></div>
			<div class="space-y-space-sm" x-show="d">
				<div class="rounded-lg bg-surface-container-low p-space-md">
					<div class="flex justify-between font-label-lg text-label-lg"><span>1. <?php esc_html_e( 'Tổng chi tiêu ads', 'marketingtheme' ); ?></span><b x-text="$fmt.money(kpi('spend').value)"></b></div>
					<div class="h-1.5 rounded-full bg-primary mt-2"></div>
				</div>
				<div class="rounded-lg bg-surface-container-low p-space-md ml-2">
					<div class="flex justify-between font-label-lg text-label-lg"><span>2. <?php esc_html_e( 'Tin nhắn inbox', 'marketingtheme' ); ?></span><b class="text-primary" x-text="$fmt.num(kpi('inbox').value) + ' inbox'"></b></div>
					<div class="h-1.5 rounded-full bg-surface-container-high mt-2"><div class="h-full rounded-full bg-primary" style="width:80%"></div></div>
					<div class="font-body-sm text-body-sm text-on-surface-variant mt-1" x-text="'CPI: ' + $fmt.money(kpi('cpi').value)"></div>
				</div>
				<div class="rounded-lg bg-surface-container-low p-space-md ml-4">
					<div class="flex justify-between font-label-lg text-label-lg"><span>3. <?php esc_html_e( 'Thu thập SĐT', 'marketingtheme' ); ?></span><b class="text-secondary" x-text="$fmt.num(kpi('phones').value) + ' SĐT'"></b></div>
					<div class="h-1.5 rounded-full bg-surface-container-high mt-2"><div class="h-full rounded-full bg-secondary" :style="'width:' + (80 * kpi('phone_rate').value / 100) + '%'"></div></div>
					<div class="font-body-sm text-body-sm text-on-surface-variant mt-1" x-text="'Inbox → SĐT: ' + $fmt.pct(kpi('phone_rate').value) + ' · Chi phí / SĐT: ' + $fmt.money(kpi('cost_per_phone').value)"></div>
				</div>
				<div class="rounded-lg bg-surface-container-low p-space-md ml-6">
					<div class="flex justify-between font-label-lg text-label-lg"><span>4. <?php esc_html_e( 'Lịch khám đặt thành công', 'marketingtheme' ); ?></span><b class="text-tertiary" x-text="$fmt.num(kpi('appointments').value) + ' lịch hẹn'"></b></div>
					<div class="h-1.5 rounded-full bg-surface-container-high mt-2"><div class="h-full rounded-full bg-tertiary" :style="'width:' + (80 * kpi('phone_rate').value / 100 * kpi('appt_rate').value / 100) + '%'"></div></div>
					<div class="font-body-sm text-body-sm text-on-surface-variant mt-1" x-text="'SĐT → lịch: ' + $fmt.pct(kpi('appt_rate').value) + ' · CPA: ' + $fmt.money(kpi('cpa').value)"></div>
				</div>
			</div>
		</section>
	</div>

	<div class="grid grid-cols-1 xl:grid-cols-5 gap-gutter lg:gap-space-lg">
		<section class="mkt-card xl:col-span-3">
			<div class="flex items-start justify-between gap-2 mb-space-md">
				<?php mkt_section_head( 'Chi tiêu thực tế và CPI theo ngày', 'Nhịp độ chi tiền và chi phí mỗi tin nhắn (tối thiểu 14 ngày gần nhất)' ); ?>
				<div class="flex items-center gap-3 font-label-sm text-label-sm text-on-surface-variant whitespace-nowrap">
					<span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-brand-blue"></span><?php esc_html_e( 'Chi tiêu', 'marketingtheme' ); ?></span>
					<span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-tertiary"></span>CPI</span>
				</div>
			</div>
			<div class="h-64"><canvas x-ref="daily"></canvas></div>
		</section>
		<section class="mkt-card xl:col-span-2 flex flex-col">
			<div class="flex items-center justify-between gap-2 mb-space-md">
				<?php mkt_section_head( 'Mẫu quảng cáo chuyển đổi tốt nhất', 'CPI thấp nhất (tối thiểu 5 inbox)' ); ?>
				<span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm whitespace-nowrap" x-show="d && d.top_ad" x-text="d && d.top_ad ? 'CPI ' + $fmt.compact(d.top_ad.cpi) : ''"></span>
			</div>
			<template x-if="d && d.top_ad">
				<div class="flex-1 flex flex-col justify-between gap-space-md">
					<div class="flex gap-3">
						<span class="w-20 h-20 rounded-lg bg-primary-fixed text-on-primary-fixed flex items-center justify-center flex-shrink-0"><?php mkt_icon( 'campaign', 'text-[32px]' ); ?></span>
						<div class="min-w-0"><div class="font-headline-sm text-headline-sm" x-text="d.top_ad.name"></div><div class="font-body-sm text-body-sm text-on-surface-variant" x-text="d.top_ad.format + ' · ' + d.top_ad.campaign"></div></div>
					</div>
					<div class="grid grid-cols-3 gap-2 text-center">
						<div class="rounded-md bg-surface-container-low p-2"><div class="font-label-sm text-label-sm text-on-surface-variant">Inbox</div><div class="font-headline-sm text-headline-sm text-primary" x-text="d.top_ad.inbox"></div></div>
						<div class="rounded-md bg-surface-container-low p-2"><div class="font-label-sm text-label-sm text-on-surface-variant"><?php esc_html_e( 'SĐT', 'marketingtheme' ); ?></div><div class="font-headline-sm text-headline-sm text-secondary" x-text="d.top_ad.phones"></div></div>
						<div class="rounded-md bg-surface-container-low p-2"><div class="font-label-sm text-label-sm text-on-surface-variant"><?php esc_html_e( 'Lịch hẹn', 'marketingtheme' ); ?></div><div class="font-headline-sm text-headline-sm text-tertiary" x-text="d.top_ad.appointments"></div></div>
					</div>
				</div>
			</template>
		</section>
	</div>

	<section class="mkt-card overflow-hidden">
		<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md mb-space-md">
			<?php mkt_section_head( 'Bảng quản trị & đối soát chiến dịch', 'Kết hợp chỉ số quảng cáo và kết quả trên Pancake CRM. Bấm vào chiến dịch để xem chi tiết.' ); ?>
			<?php mkt_segmented( 'state', array( 'all' => 'Tất cả', 'good' => 'Hiệu quả tốt', 'stable' => 'Ổn định', 'optimize' => 'Cần tối ưu' ), "%k === 'all' ? d.campaigns.length : stateCount(%k)" ); ?>
		</div>
		<div class="overflow-x-auto -mx-space-lg">
			<table class="w-full min-w-[1100px] text-left">
				<thead>
					<tr class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider border-b border-outline-variant/40">
						<th class="px-space-lg py-2 font-semibold"><?php esc_html_e( 'Chiến dịch', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold"><?php esc_html_e( 'Trạng thái', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'Ngân sách / ngày', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'Đã chi tiêu', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'Hiển thị / Reach', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right">Inbox</th>
						<th class="px-3 py-2 font-semibold text-right">CPI</th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'SĐT', 'marketingtheme' ); ?></th>
						<th class="px-space-lg py-2 font-semibold text-right"><?php esc_html_e( 'Lịch hẹn / CPA', 'marketingtheme' ); ?></th>
					</tr>
				</thead>
				<tbody class="font-body-md text-body-md" :class="loading && 'opacity-60'">
					<template x-for="c in campaigns()" :key="c.id">
						<tr class="border-b border-outline-variant/20 hover:bg-surface-container-low/60">
							<td class="px-space-lg py-3"><a class="font-label-lg text-label-lg font-semibold text-on-surface hover:text-primary" :href="'<?php echo esc_url( mkt_dashboard_url( 'campaigns' ) ); ?>?campaign=' + encodeURIComponent(c.id)" x-text="c.name"></a><div class="font-body-sm text-body-sm text-on-surface-variant" x-text="c.platform + ' · ' + c.branch"></div></td>
							<td class="px-3 py-3"><span class="px-2 py-0.5 rounded-full font-label-sm text-label-sm whitespace-nowrap" :class="stateClass(c.state)" x-text="stateLabel(c.state)"></span></td>
							<td class="px-3 py-3 text-right" x-text="$fmt.num(c.daily_budget) + 'đ'"></td>
							<td class="px-3 py-3 text-right font-semibold" x-text="$fmt.num(c.spend) + 'đ'"></td>
							<td class="px-3 py-3 text-right"><div x-text="$fmt.compact(c.impressions)"></div><div class="font-body-sm text-body-sm text-on-surface-variant" x-text="$fmt.compact(c.reach) + ' reach'"></div></td>
							<td class="px-3 py-3 text-right text-primary font-semibold" x-text="c.inbox"></td>
							<td class="px-3 py-3 text-right"><span class="px-1.5 rounded font-semibold" :class="c.state === 'good' ? 'bg-secondary-container/60 text-on-secondary-container' : (c.state === 'optimize' ? 'bg-error-container text-on-error-container' : '')" x-text="$fmt.num(c.cpi)"></span></td>
							<td class="px-3 py-3 text-right" x-text="c.phones + ' (' + $fmt.pct(c.phone_rate, 0) + ')'"></td>
							<td class="px-space-lg py-3 text-right"><span class="font-semibold text-tertiary" x-text="c.appointments"></span><div class="font-body-sm text-body-sm text-on-surface-variant" x-text="$fmt.money(c.cpa)"></div></td>
						</tr>
					</template>
					<tr x-show="d && campaigns().length" class="bg-surface-container-low font-semibold">
						<td class="px-space-lg py-3" x-text="'Tổng cộng ' + campaigns().length + ' chiến dịch'"></td>
						<td></td>
						<td class="px-3 py-3 text-right" x-text="$fmt.num(total('daily_budget')) + 'đ'"></td>
						<td class="px-3 py-3 text-right text-primary" x-text="$fmt.num(total('spend')) + 'đ'"></td>
						<td class="px-3 py-3 text-right" x-text="$fmt.compact(total('impressions'))"></td>
						<td class="px-3 py-3 text-right text-primary" x-text="total('inbox')"></td>
						<td class="px-3 py-3 text-right" x-text="$fmt.num(total('inbox') ? total('spend') / total('inbox') : 0)"></td>
						<td class="px-3 py-3 text-right" x-text="total('phones')"></td>
						<td class="px-space-lg py-3 text-right text-tertiary" x-text="total('appointments')"></td>
					</tr>
					<tr x-show="d && !campaigns().length"><td colspan="9" class="px-space-lg py-8 text-center text-on-surface-variant"><?php esc_html_e( 'Không có chiến dịch.', 'marketingtheme' ); ?></td></tr>
				</tbody>
			</table>
		</div>
	</section>
</div>
<?php
get_template_part( 'template-parts/layout/end' );
