<?php
/**
 * Màn hình 8: Chi tiết chiến dịch (Campaign deep dive).
 * Stitch: design/stitch/campaigns-*. Dữ liệu: GET mkd/v1/campaigns?campaign=… → campaignsScreen (src/js/screens/campaigns.js).
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

get_template_part( 'template-parts/layout/start' );
?>
<div x-data="campaignsScreen" class="flex flex-col space-y-space-xl">
	<div class="mkt-card flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
		<div class="min-w-0 space-y-1">
			<div class="flex flex-wrap items-center gap-2 font-label-md text-label-md text-on-surface-variant">
				<a href="<?php echo esc_url( mkt_dashboard_url( 'ads' ) ); ?>" class="hover:text-primary"><?php esc_html_e( 'Hiệu quả Quảng cáo', 'marketingtheme' ); ?></a>
				<?php mkt_icon( 'chevron_right', 'text-[16px]' ); ?>
				<span x-text="d ? d.adsets.length + ' nhóm QC · ' + d.creatives.length + ' mẫu QC' : ''"></span>
			</div>
			<div class="flex flex-wrap items-center gap-3">
				<span class="w-2.5 h-2.5 rounded-full bg-secondary"></span>
				<h1 class="font-headline-lg text-headline-lg text-on-surface" x-text="d && d.campaign ? d.campaign.name : 'Chi tiết chiến dịch'"></h1>
				<span class="px-2 py-0.5 rounded-full bg-secondary-container/60 text-on-secondary-container font-label-sm text-label-sm" x-show="d && d.campaign" x-text="d?.campaign?.status === 'active' ? 'Đang chạy' : 'Tạm dừng'"></span>
			</div>
			<p class="font-body-sm text-body-sm text-on-surface-variant" x-show="d && d.campaign" x-text="d?.campaign?.platform + ' · ' + d?.campaign?.service + ' · ' + d?.campaign?.brand + ' · Ngân sách ' + $fmt.money(d?.campaign?.daily_budget) + '/ngày · ' + $store.dash.rangeLabel()"></p>
		</div>
		<div class="flex flex-wrap items-center gap-space-sm">
			<label class="flex items-center gap-2 px-3 py-2 rounded-lg bg-surface-container-low font-label-lg text-label-lg max-w-full">
				<?php mkt_icon( 'campaign', 'text-[18px] text-primary' ); ?>
				<select class="bg-transparent outline-none max-w-[260px]" @change="selectCampaign($event.target.value)">
					<template x-for="c in (d ? d.list : [])" :key="c.id"><option :value="c.id" x-text="c.name + ' · ' + c.brand" :selected="d.campaign && c.id === d.campaign.id"></option></template>
				</select>
			</label>
			<?php mkt_refresh_button(); ?>
		</div>
	</div>

	<?php get_template_part( 'template-parts/brand-chips' ); ?>
	<?php mkt_error_box(); ?>

	<div class="grid grid-cols-2 xl:grid-cols-5 gap-gutter lg:gap-space-lg">
		<?php
		mkt_kpi( array( 'key' => 'spend', 'title' => 'Tổng chi tiêu', 'icon' => 'payments', 'fmt' => 'compact', 'unit' => 'VNĐ', 'invert' => true, 'sub' => "'Hạn mức kỳ: ' + \$fmt.money(kpi('budget').value)" ) );
		mkt_kpi( array( 'key' => 'reach', 'title' => 'Tiếp cận / Hiển thị', 'icon' => 'visibility', 'fmt' => 'compact', 'tone' => 'secondary', 'sub' => "\$fmt.compact(kpi('impressions').value) + ' hiển thị · tần suất ' + kpi('frequency').value" ) );
		mkt_kpi( array( 'key' => 'cpm', 'title' => 'CPM & CTR', 'icon' => 'ads_click', 'fmt' => 'num', 'unit' => 'đ', 'invert' => true, 'sub' => "'CTR ' + \$fmt.pct(kpi('ctr').value, 2) + ' · CPC ' + \$fmt.num(kpi('cpc').value) + 'đ'" ) );
		mkt_kpi( array( 'key' => 'cpi', 'title' => 'Chi phí / Inbox', 'icon' => 'forum', 'fmt' => 'num', 'unit' => 'đ', 'invert' => true, 'tone' => 'tertiary', 'sub' => "\$fmt.num(kpi('inbox').value) + ' inbox trong kỳ'" ) );
		mkt_kpi( array( 'key' => 'cpa', 'title' => 'Chi phí / Lịch hẹn', 'icon' => 'event_available', 'fmt' => 'num', 'unit' => 'đ', 'invert' => true, 'sub' => "kpi('cpa').value && kpi('cpa').value < 500000 ? 'Đạt chuẩn KPI (< 500.000đ)' : 'Mục tiêu < 500.000đ'" ) );
		?>
	</div>

	<div class="grid grid-cols-1 xl:grid-cols-5 gap-gutter lg:gap-space-lg">
		<div class="xl:col-span-3 flex flex-col gap-gutter lg:gap-space-lg">
			<section class="mkt-card">
				<div class="flex items-start justify-between gap-2 mb-space-md">
					<?php mkt_section_head( 'Phễu chuyển đổi hội thoại → lịch hẹn', 'Hành trình từ khách nhắn tin đến ngày đến khám tại cơ sở' ); ?>
					<div class="text-right whitespace-nowrap"><div class="font-label-sm text-label-sm text-on-surface-variant"><?php esc_html_e( 'Chi phí / SĐT', 'marketingtheme' ); ?></div><div class="font-headline-sm text-headline-sm text-primary" x-text="$fmt.money(kpi('cost_per_phone').value)"></div></div>
				</div>
				<div class="grid grid-cols-2 md:grid-cols-4 gap-space-sm" x-show="d">
					<div class="rounded-lg bg-surface-container-low p-space-md"><div class="font-label-sm text-label-sm text-on-surface-variant uppercase">1. <?php esc_html_e( 'Tổng inbox', 'marketingtheme' ); ?></div><div class="font-headline-lg text-headline-lg mt-1" x-text="$fmt.num(kpi('inbox').value)"></div><div class="font-body-sm text-body-sm text-on-surface-variant">100%</div><div class="h-1.5 rounded-full bg-primary mt-2"></div></div>
					<div class="rounded-lg bg-surface-container-low p-space-md"><div class="font-label-sm text-label-sm text-on-surface-variant uppercase">2. <?php esc_html_e( 'Có SĐT', 'marketingtheme' ); ?></div><div class="font-headline-lg text-headline-lg mt-1" x-text="$fmt.num(kpi('phones').value)"></div><div class="font-body-sm text-body-sm text-secondary" x-text="$fmt.pct(kpi('phone_rate').value) + ' tỷ lệ chốt số'"></div><div class="h-1.5 rounded-full bg-surface-container-high mt-2"><div class="h-full rounded-full bg-primary" :style="'width:' + kpi('phone_rate').value + '%'"></div></div></div>
					<div class="rounded-lg bg-surface-container-low p-space-md"><div class="font-label-sm text-label-sm text-on-surface-variant uppercase">3. <?php esc_html_e( 'Đã đặt hẹn', 'marketingtheme' ); ?></div><div class="font-headline-lg text-headline-lg mt-1" x-text="$fmt.num(kpi('appointments').value)"></div><div class="font-body-sm text-body-sm text-secondary" x-text="$fmt.pct(kpi('inbox').value ? kpi('appointments').value / kpi('inbox').value * 100 : 0) + ' trên tổng chat'"></div><div class="h-1.5 rounded-full bg-surface-container-high mt-2"><div class="h-full rounded-full bg-primary" :style="'width:' + (kpi('inbox').value ? kpi('appointments').value / kpi('inbox').value * 100 : 0) + '%'"></div></div></div>
					<div class="rounded-lg bg-secondary-container/30 p-space-md"><div class="font-label-sm text-label-sm text-secondary uppercase">4. <?php esc_html_e( 'Tới khám', 'marketingtheme' ); ?></div><div class="font-headline-lg text-headline-lg mt-1 text-secondary" x-text="$fmt.num(kpi('visits').value)"></div><div class="font-body-sm text-body-sm text-on-surface-variant" x-text="$fmt.pct(kpi('visit_rate').value) + ' giữ hẹn'"></div><div class="h-1.5 rounded-full bg-surface-container-high mt-2"><div class="h-full rounded-full bg-secondary" :style="'width:' + kpi('visit_rate').value + '%'"></div></div></div>
				</div>
			</section>

			<section class="mkt-card">
				<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md mb-space-md">
					<?php mkt_section_head( 'So sánh mẫu quảng cáo (creatives)', 'Từ chi phí đến số lịch khám thực tế' ); ?>
					<?php mkt_segmented( 'creative', array( 'all' => 'Tất cả', 'video' => 'Video', 'carousel' => 'Carousel', 'image' => 'Ảnh đơn', 'reel' => 'Reels' ), "%k === 'all' ? d.creatives.length : creativeCount(%k)" ); ?>
				</div>
				<div class="space-y-space-sm">
					<template x-for="(c, i) in creatives()" :key="i">
						<div class="rounded-lg bg-surface-container-low p-space-md flex flex-col sm:flex-row sm:items-center gap-3">
							<span class="w-16 h-12 rounded-md bg-inverse-surface text-inverse-on-surface flex items-center justify-center flex-shrink-0"><span class="material-symbols-outlined" aria-hidden="true" x-text="c.format_key === 'carousel' ? 'view_carousel' : (c.format_key === 'image' ? 'image' : 'play_circle')"></span></span>
							<div class="flex-1 min-w-0">
								<div class="flex flex-wrap items-center gap-2"><span x-show="c.badge" class="px-2 py-0.5 rounded font-label-sm text-label-sm" :class="c.warn ? 'bg-error-container text-on-error-container' : 'bg-primary text-on-primary'" x-text="c.badge"></span><span class="font-label-sm text-label-sm text-on-surface-variant" x-text="c.format"></span></div>
								<div class="font-label-lg text-label-lg font-semibold truncate" x-text="c.name"></div>
								<div class="font-body-sm text-body-sm text-on-surface-variant" x-text="c.adset + ' · Chi tiêu: ' + $fmt.money(c.spend) + ' · ' + c.inbox + ' inbox · Tỷ lệ có SĐT: ' + $fmt.pct(c.phone_rate)"></div>
							</div>
							<div class="flex gap-space-lg text-right">
								<div><div class="font-label-sm text-label-sm text-on-surface-variant"><?php esc_html_e( 'Chi phí / Inbox', 'marketingtheme' ); ?></div><div class="font-headline-sm text-headline-sm" :class="c.warn ? 'text-error' : ''" x-text="$fmt.num(c.cpi) + 'đ'"></div></div>
								<div><div class="font-label-sm text-label-sm text-on-surface-variant"><?php esc_html_e( 'Lịch hẹn', 'marketingtheme' ); ?></div><div class="font-headline-sm text-headline-sm text-primary" x-text="c.appointments"></div></div>
							</div>
						</div>
					</template>
					<p x-show="d && !creatives().length" class="font-body-sm text-body-sm text-on-surface-variant"><?php esc_html_e( 'Không có mẫu quảng cáo thuộc định dạng này.', 'marketingtheme' ); ?></p>
				</div>
			</section>
		</div>

		<div class="xl:col-span-2 flex flex-col gap-gutter lg:gap-space-lg">
			<section class="mkt-card">
				<div class="flex items-center justify-between gap-2 mb-space-md">
					<?php mkt_section_head( 'Lịch hẹn mới nhất', 'Đồng bộ từ Pancake' ); ?>
					<span class="px-2 py-0.5 rounded-full bg-secondary-container/60 text-on-secondary-container font-label-sm text-label-sm whitespace-nowrap" x-show="d" x-text="'Tổng ' + kpi('appointments').value + ' lịch hẹn'"></span>
				</div>
				<div class="space-y-space-sm">
					<template x-for="(a, i) in (d ? d.latest : [])" :key="i">
						<div class="rounded-lg bg-surface-container-low p-space-md">
							<div class="flex items-start justify-between gap-2">
								<div class="min-w-0"><div class="font-label-lg text-label-lg font-semibold" x-text="a.customer"></div><div class="font-body-sm text-body-sm text-on-surface-variant" x-text="a.phone + ' · ' + a.channel"></div></div>
								<span class="px-2 py-0.5 rounded-full font-label-sm text-label-sm whitespace-nowrap" :class="statusClass(a.status)" x-text="a.status_label"></span>
							</div>
							<div class="flex justify-between font-label-md text-label-md mt-2"><span class="flex items-center gap-1"><?php mkt_icon( 'schedule', 'text-[16px] text-on-surface-variant' ); ?><span x-text="$fmt.local(a.scheduled_at)"></span></span><span x-text="'Tư vấn: ' + a.staff"></span></div>
							<div class="mt-2 rounded bg-surface-container-lowest px-2 py-1 font-body-sm text-body-sm" x-text="'Dịch vụ: ' + a.service + ' · ' + a.branch"></div>
						</div>
					</template>
					<p x-show="d && !d.latest.length" class="font-body-sm text-body-sm text-on-surface-variant"><?php esc_html_e( 'Chưa có lịch hẹn trong kỳ.', 'marketingtheme' ); ?></p>
				</div>
			</section>

			<section class="mkt-card">
				<div class="mb-space-md"><?php mkt_section_head( 'Hiệu suất tư vấn viên', 'Phân bổ lịch hẹn từ chiến dịch này' ); ?></div>
				<div class="space-y-space-md">
					<template x-for="s in (d ? d.staff : [])" :key="s.name">
						<div>
							<div class="flex justify-between font-label-lg text-label-lg"><span x-text="s.name"></span><b class="text-secondary" x-text="s.appointments + ' hẹn (' + $fmt.pct(s.share) + ')'"></b></div>
							<div class="h-2 rounded-full bg-surface-container mt-1"><div class="h-full rounded-full bg-secondary" :style="'width:' + s.share + '%'"></div></div>
						</div>
					</template>
				</div>
				<div class="mt-space-lg rounded-lg bg-surface-container-low p-space-md">
					<div class="flex justify-between font-label-sm text-label-sm uppercase text-on-surface-variant"><span><?php esc_html_e( 'Khung giờ khách chốt lịch nhiều nhất', 'marketingtheme' ); ?></span><b class="text-primary normal-case" x-text="peakHours()"></b></div>
					<div class="h-28 mt-2"><canvas x-ref="hours"></canvas></div>
				</div>
			</section>
		</div>
	</div>

	<section class="mkt-card overflow-hidden">
		<div class="mb-space-md"><?php mkt_section_head( 'Phân tích nhóm quảng cáo (ad sets)', 'So sánh tệp đối tượng và phân bổ chi phí thực tế' ); ?></div>
		<div class="overflow-x-auto -mx-space-lg">
			<table class="w-full min-w-[800px] text-left">
				<thead>
					<tr class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider border-b border-outline-variant/40">
						<th class="px-space-lg py-2 font-semibold"><?php esc_html_e( 'Nhóm đối tượng', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'Ngân sách / ngày', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'Đã tiêu', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right">Inbox</th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'Chi phí / Inbox', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'SĐT thu', 'marketingtheme' ); ?></th>
						<th class="px-space-lg py-2 font-semibold text-right"><?php esc_html_e( 'Lịch hẹn', 'marketingtheme' ); ?></th>
					</tr>
				</thead>
				<tbody class="font-body-md text-body-md">
					<template x-for="(s, i) in (d ? d.adsets : [])" :key="i">
						<tr class="border-b border-outline-variant/20 last:border-0 hover:bg-surface-container-low/60">
							<td class="px-space-lg py-3 font-semibold"><span class="inline-block w-1 h-4 rounded mr-2 align-middle" :class="['bg-secondary', 'bg-primary', 'bg-tertiary'][i % 3]"></span><span x-text="s.name"></span></td>
							<td class="px-3 py-3 text-right" x-text="$fmt.num(s.daily_budget) + 'đ'"></td>
							<td class="px-3 py-3 text-right" x-text="$fmt.money(s.spend)"></td>
							<td class="px-3 py-3 text-right font-semibold" x-text="s.inbox"></td>
							<td class="px-3 py-3 text-right font-semibold" :class="s.cpi <= kpi('cpi').value ? 'text-secondary' : 'text-error'" x-text="$fmt.num(s.cpi) + 'đ'"></td>
							<td class="px-3 py-3 text-right" x-text="s.phones + ' (' + $fmt.pct(s.phone_rate, 0) + ')'"></td>
							<td class="px-space-lg py-3 text-right text-primary font-semibold" x-text="s.appointments + ' hẹn'"></td>
						</tr>
					</template>
				</tbody>
			</table>
		</div>
	</section>
</div>
<?php
get_template_part( 'template-parts/layout/end' );
