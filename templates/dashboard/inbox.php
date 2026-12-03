<?php
/**
 * Màn hình 6: Trung tâm Inbox & Quản trị lịch hẹn (Pancake CRM).
 * Stitch: design/stitch/inbox-*. Dữ liệu: GET mkd/v1/inbox → inboxScreen (src/js/screens/inbox.js).
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

get_template_part( 'template-parts/layout/start' );
?>
<div x-data="inboxScreen" class="flex flex-col space-y-space-xl">
	<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
		<?php mkt_page_head( 'Vận hành CRM', 'Trung tâm Inbox & Quản trị lịch hẹn', 'Tiếp nhận hội thoại, tốc độ phản hồi, tỷ lệ thu SĐT và chuyển đổi lịch khám' ); ?>
		<div class="flex flex-wrap items-center gap-space-sm"><?php mkt_refresh_button(); ?></div>
	</div>

	<?php get_template_part( 'template-parts/brand-chips' ); ?>
	<?php mkt_error_box(); ?>

	<div class="grid grid-cols-2 xl:grid-cols-4 gap-gutter lg:gap-space-lg">
		<?php
		mkt_kpi( array( 'key' => 'inbox_total', 'title' => 'Tổng inbox mới tiếp nhận', 'icon' => 'inbox', 'unit' => 'hội thoại', 'sub' => "'Phản hồi TB: ' + kpi('resp').value + ' phút'" ) );
		mkt_kpi( array( 'key' => 'phones', 'title' => 'Inbox thu được SĐT', 'icon' => 'contact_phone', 'unit' => 'lead SĐT', 'tone' => 'secondary', 'sub' => "'Phone rate ' + \$fmt.pct(kpi('phone_rate').value) + ' · ' + \$fmt.money(kpi('cost_per_phone').value) + ' / SĐT'" ) );
		mkt_kpi( array( 'key' => 'appointments', 'title' => 'Lịch hẹn khám xác nhận', 'icon' => 'event_available', 'unit' => 'lịch hẹn', 'tone' => 'tertiary', 'sub' => "'Đã đến: ' + \$fmt.num(kpi('visits').value) + ' ca (' + \$fmt.pct(kpi('visit_rate').value) + ')'" ) );
		mkt_kpi( array( 'key' => 'appt_rate', 'title' => 'Tỷ lệ chuyển đổi hẹn khám', 'icon' => 'verified', 'value' => "\$fmt.pct(kpi('appt_rate').value)", 'unit' => '/ tổng inbox', 'sub' => "kpi('appt_rate').value >= 15 ? 'Vượt mục tiêu 15%' : 'Mục tiêu: 15%'" ) );
		?>
	</div>

	<div class="grid grid-cols-1 xl:grid-cols-3 gap-gutter lg:gap-space-lg">
		<section class="mkt-card">
			<div class="mb-space-md"><?php mkt_section_head( 'Phân rã kênh hội thoại', 'Khối lượng và tỷ lệ lấy SĐT (phone rate)' ); ?></div>
			<div class="rounded-lg bg-surface-container-low p-space-md mb-space-md" x-show="d">
				<div class="flex justify-between font-label-md text-label-md mb-2"><span><?php esc_html_e( 'Tỷ trọng lưu lượng', 'marketingtheme' ); ?></span><b x-text="$fmt.num(kpi('inbox_total').value) + ' inbox'"></b></div>
				<div class="flex h-2.5 rounded-full overflow-hidden"><template x-for="c in (d ? d.channels : [])" :key="c.key"><div :class="channelColor(c.key)" :style="'width:' + c.share + '%'"></div></template></div>
			</div>
			<div class="space-y-space-sm">
				<template x-for="c in (d ? d.channels : [])" :key="c.key">
					<div class="rounded-lg bg-surface-container-low p-space-md">
						<div class="flex items-center gap-3">
							<span class="w-8 h-8 rounded-full flex items-center justify-center text-white flex-shrink-0" :class="channelColor(c.key)"><span class="material-symbols-outlined text-[18px]" aria-hidden="true" x-text="channelIcon(c.key)"></span></span>
							<div class="flex-1 min-w-0"><div class="font-label-lg text-label-lg font-semibold" x-text="c.label"></div><div class="font-body-sm text-body-sm text-on-surface-variant" x-text="c.inbox + ' inbox (' + $fmt.pct(c.share) + ')'"></div></div>
							<div class="text-right"><div class="font-label-lg text-label-lg font-semibold" x-text="c.appointments + ' hẹn'"></div><div class="font-body-sm text-body-sm text-secondary" x-text="c.phones + ' SĐT'"></div></div>
						</div>
						<div class="flex justify-between font-label-sm text-label-sm mt-2"><span class="text-on-surface-variant" x-text="c.best ? '★ Dẫn đầu chuyển đổi' : 'Tỷ lệ phone rate'"></span><b x-text="$fmt.pct(c.phone_rate)"></b></div>
						<div class="h-1.5 rounded-full bg-surface-container-high mt-1"><div class="h-full rounded-full" :class="channelColor(c.key)" :style="'width:' + c.phone_rate + '%'"></div></div>
					</div>
				</template>
			</div>
		</section>

		<section class="mkt-card">
			<div class="mb-space-md"><?php mkt_section_head( 'Hiệu suất đội ngũ tư vấn', 'Xử lý inbox Pancake và chốt lịch hẹn' ); ?></div>
			<div class="rounded-lg bg-surface-container-low p-space-md grid grid-cols-2 text-center mb-space-md" x-show="d">
				<div><div class="font-label-sm text-label-sm text-on-surface-variant uppercase"><?php esc_html_e( 'Phản hồi TB', 'marketingtheme' ); ?></div><div class="font-headline-md text-headline-md" x-text="d?.team_avg.resp + ' phút'"></div></div>
				<div><div class="font-label-sm text-label-sm text-on-surface-variant uppercase"><?php esc_html_e( 'Tỷ lệ chốt TB', 'marketingtheme' ); ?></div><div class="font-headline-md text-headline-md text-secondary" x-text="$fmt.pct(d?.team_avg.rate)"></div></div>
			</div>
			<div class="space-y-space-sm">
				<template x-for="t in (d ? d.team : [])" :key="t.name">
					<div class="rounded-lg bg-surface-container-low p-space-md">
						<div class="flex items-center gap-3">
							<span class="w-9 h-9 rounded-full flex items-center justify-center text-white font-label-md text-label-md flex-shrink-0" :style="'background:' + t.color" x-text="t.name.split(' ').map(x => x[0]).join('').slice(-2)"></span>
							<div class="flex-1 min-w-0"><div class="font-label-lg text-label-lg font-semibold" x-text="t.name"></div><div class="font-body-sm text-body-sm text-on-surface-variant">Phản hồi: <b :class="t.resp > 4 ? 'text-error' : 'text-on-surface'" x-text="t.resp + ' phút'"></b></div></div>
							<div class="text-right"><div class="font-headline-sm text-headline-sm text-primary" x-text="$fmt.pct(t.rate)"></div><span class="px-1.5 rounded bg-surface-container-high font-label-sm text-label-sm" x-text="t.badge"></span></div>
						</div>
						<div class="grid grid-cols-3 gap-2 mt-2 text-center font-label-sm text-label-sm">
							<div class="rounded bg-surface-container-lowest py-1"><b class="block" x-text="$fmt.num(t.inbox)"></b>Inbox</div>
							<div class="rounded bg-surface-container-lowest py-1"><b class="block" x-text="$fmt.num(t.phones)"></b><?php esc_html_e( 'SĐT', 'marketingtheme' ); ?></div>
							<div class="rounded bg-surface-container-lowest py-1 text-primary"><b class="block" x-text="t.appointments"></b><?php esc_html_e( 'Hẹn', 'marketingtheme' ); ?></div>
						</div>
					</div>
				</template>
			</div>
		</section>

		<section class="mkt-card">
			<div class="mb-space-md"><?php mkt_section_head( 'Quy thuộc chiến dịch', 'Hiệu quả phễu lead từ quảng cáo vào Pancake' ); ?></div>
			<div class="space-y-space-sm">
				<template x-for="c in (d ? d.campaigns : [])" :key="c.name">
					<div class="rounded-lg bg-surface-container-low p-space-md">
						<div class="flex items-start justify-between gap-2">
							<div class="min-w-0"><span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm" x-text="c.platform + ' · ' + c.service"></span><div class="font-label-lg text-label-lg font-semibold mt-1" x-text="c.name"></div></div>
							<div class="text-right whitespace-nowrap"><div class="font-headline-sm text-headline-sm text-secondary" x-text="$fmt.pct(c.rate)"></div><div class="font-label-sm text-label-sm text-on-surface-variant"><?php esc_html_e( 'Chốt', 'marketingtheme' ); ?></div></div>
						</div>
						<div class="grid grid-cols-3 gap-2 mt-2 text-center font-label-sm text-label-sm text-on-surface-variant">
							<div class="rounded bg-surface-container-lowest py-1">Inbox<b class="block text-on-surface" x-text="c.inbox"></b></div>
							<div class="rounded bg-surface-container-lowest py-1"><span x-text="'SĐT (' + $fmt.pct(c.phone_rate, 0) + ')'"></span><b class="block text-on-surface" x-text="c.phones"></b></div>
							<div class="rounded bg-surface-container-lowest py-1"><?php esc_html_e( 'Hẹn', 'marketingtheme' ); ?><b class="block text-primary" x-text="c.appointments"></b></div>
						</div>
					</div>
				</template>
			</div>
		</section>
	</div>

	<section class="mkt-card overflow-hidden">
		<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md mb-space-md">
			<?php mkt_section_head( 'Luồng hội thoại & đặt hẹn', 'Lịch hẹn tạo trong kỳ, đồng bộ từ Pancake' ); ?>
			<?php mkt_segmented( 'status', array( 'all' => 'Tất cả', 'visited' => 'Đã đến khám', 'confirmed' => 'Đã xác nhận', 'reminded' => 'Đã nhắc lịch', 'pending' => 'Chờ xác nhận' ), 'd.counts[%k] || 0' ); ?>
		</div>
		<div class="overflow-x-auto -mx-space-lg">
			<table class="w-full min-w-[1000px] text-left">
				<thead>
					<tr class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider border-b border-outline-variant/40">
						<th class="px-space-lg py-2 font-semibold"><?php esc_html_e( 'Mã hẹn', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold"><?php esc_html_e( 'Khách hàng', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold"><?php esc_html_e( 'Kênh & chiến dịch', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold"><?php esc_html_e( 'Dịch vụ', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold"><?php esc_html_e( 'Giờ hẹn khám', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold"><?php esc_html_e( 'Cơ sở', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold"><?php esc_html_e( 'Tư vấn viên', 'marketingtheme' ); ?></th>
						<th class="px-space-lg py-2 font-semibold"><?php esc_html_e( 'Trạng thái', 'marketingtheme' ); ?></th>
					</tr>
				</thead>
				<tbody class="font-body-md text-body-md" :class="loading && 'opacity-60'">
					<template x-for="r in (d ? d.table.items : [])" :key="r.code">
						<tr class="border-b border-outline-variant/20 last:border-0 hover:bg-surface-container-low/60">
							<td class="px-space-lg py-3 text-primary font-label-md text-label-md" x-text="'#' + r.code"></td>
							<td class="px-3 py-3"><div class="font-semibold" x-text="r.customer"></div><div class="font-body-sm text-body-sm text-on-surface-variant font-mono" x-text="r.phone"></div></td>
							<td class="px-3 py-3"><div x-text="r.channel"></div><div class="font-body-sm text-body-sm text-on-surface-variant" x-text="r.campaign"></div></td>
							<td class="px-3 py-3"><span class="px-2 py-0.5 rounded-full bg-primary-fixed/70 text-on-primary-fixed font-label-sm text-label-sm whitespace-nowrap" x-text="r.service"></span></td>
							<td class="px-3 py-3 whitespace-nowrap" x-text="$fmt.local(r.scheduled_at)"></td>
							<td class="px-3 py-3"><div x-text="r.brand"></div><div class="font-body-sm text-body-sm text-on-surface-variant" x-text="r.branch"></div></td>
							<td class="px-3 py-3" x-text="r.staff"></td>
							<td class="px-space-lg py-3"><span class="px-2 py-0.5 rounded-full font-label-sm text-label-sm whitespace-nowrap" :class="statusClass(r.status)" x-text="r.status_label"></span></td>
						</tr>
					</template>
					<?php mkt_empty_row( 8 ); ?>
				</tbody>
			</table>
		</div>
		<?php mkt_pager( 'lịch hẹn' ); ?>
	</section>
</div>
<?php
get_template_part( 'template-parts/layout/end' );
