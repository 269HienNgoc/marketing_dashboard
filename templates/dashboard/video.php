<?php
/**
 * Màn hình 4: Hiệu quả Video & kênh ngắn (Reels, TikTok, YouTube Shorts).
 * Stitch: design/stitch/video-*. Dữ liệu: GET mkd/v1/video → videoScreen (src/js/screens/video.js).
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

get_template_part( 'template-parts/layout/start' );
?>
<div x-data="videoScreen" class="flex flex-col space-y-space-xl">
	<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
		<?php mkt_page_head( 'Báo cáo kênh', 'Hiệu quả Video & kênh ngắn', 'Sản lượng video, lượt xem, thời lượng giữ chân và năng lực kéo lead đặt hẹn' ); ?>
		<div class="flex flex-wrap items-center gap-space-sm"><?php mkt_refresh_button(); ?></div>
	</div>

	<?php mkt_segmented( 'format', array( 'all' => 'Tất cả kênh', 'reel' => 'Facebook Reels', 'tiktok' => 'TikTok', 'short' => 'YouTube Shorts', 'long' => 'Video dài Bác sĩ' ) ); ?>
	<?php get_template_part( 'template-parts/brand-chips' ); ?>
	<?php mkt_error_box(); ?>

	<div class="grid grid-cols-2 xl:grid-cols-5 gap-gutter lg:gap-space-lg">
		<?php
		mkt_kpi( array( 'key' => 'videos', 'title' => 'Tổng video xuất bản', 'icon' => 'movie', 'unit' => 'video', 'sub' => "d ? d.formats.map(f => f.videos + ' ' + f.label.split(' ')[0]).join(' · ') : ''" ) );
		mkt_kpi( array( 'key' => 'views', 'title' => 'Tổng lượt xem', 'icon' => 'visibility', 'fmt' => 'compact', 'tone' => 'secondary', 'sub' => "'TB ' + \$fmt.compact(kpi('videos').value ? kpi('views').value / kpi('videos').value : 0) + ' lượt / video'" ) );
		mkt_kpi( array( 'key' => 'avg_watch', 'title' => 'Thời lượng xem TB', 'icon' => 'timer', 'fmt' => 'dur', 'unit' => '/ video', 'tone' => 'tertiary', 'sub' => "'Tỷ lệ giữ chân 3 giây đầu: ' + \$fmt.pct(kpi('hook').value)" ) );
		mkt_kpi( array( 'key' => 'completion', 'title' => 'Tỷ lệ xem hết', 'icon' => 'task_alt', 'value' => "\$fmt.pct(kpi('completion').value)", 'sub' => "kpi('completion').value >= 25 ? 'Đạt mục tiêu > 25%' : 'Mục tiêu > 25%'" ) );
		mkt_kpi( array( 'key' => 'inbox', 'title' => 'Đóng góp inbox & đặt hẹn', 'icon' => 'forum', 'unit' => 'inbox', 'tone' => 'secondary', 'sub' => "\$fmt.num(kpi('phones').value) + ' SĐT (' + \$fmt.pct(kpi('phone_rate').value) + ') · ' + \$fmt.num(kpi('appointments').value) + ' lịch hẹn'" ) );
		?>
	</div>

	<div class="grid grid-cols-1 xl:grid-cols-5 gap-gutter lg:gap-space-lg">
		<section class="mkt-card xl:col-span-3">
			<div class="mb-space-md"><?php mkt_section_head( 'So sánh hiệu năng giữa các kênh video', 'Sản lượng, lượt xem, thời gian giữ chân và inbox mang về' ); ?></div>
			<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
				<template x-for="f in (d ? d.formats : [])" :key="f.key">
					<div class="rounded-lg bg-surface-container-low p-space-md">
						<div class="flex items-center gap-2 mb-space-sm">
							<span class="w-8 h-8 rounded-lg bg-primary-fixed text-on-primary-fixed flex items-center justify-center"><span class="material-symbols-outlined text-[18px]" aria-hidden="true" x-text="formatIcon(f.key)"></span></span>
							<div><div class="font-label-lg text-label-lg font-semibold" x-text="f.label"></div><div class="font-body-sm text-body-sm text-on-surface-variant" x-text="f.videos + ' video'"></div></div>
						</div>
						<div class="grid grid-cols-3 gap-2 font-label-sm text-label-sm text-on-surface-variant">
							<div><?php esc_html_e( 'Lượt xem', 'marketingtheme' ); ?><div class="font-headline-sm text-headline-sm text-on-surface" x-text="$fmt.compact(f.views)"></div></div>
							<div><?php esc_html_e( 'Xem TB', 'marketingtheme' ); ?><div class="font-headline-sm text-headline-sm text-on-surface" x-text="$fmt.dur(f.avg_watch)"></div></div>
							<div><?php esc_html_e( 'Xem hết', 'marketingtheme' ); ?><div class="font-headline-sm text-headline-sm text-primary" x-text="$fmt.pct(f.completion)"></div></div>
						</div>
						<div class="mt-space-sm pt-space-sm border-t border-outline-variant/30 flex justify-between font-label-md text-label-md"><span class="text-on-surface-variant"><?php esc_html_e( 'Inbox mang về', 'marketingtheme' ); ?></span><b class="text-primary" x-text="f.inbox + ' (' + $fmt.pct(f.inbox_share) + ')'"></b></div>
					</div>
				</template>
			</div>
		</section>
		<section class="mkt-card xl:col-span-2">
			<div class="mb-space-md"><?php mkt_section_head( 'Top hook 3 giây đầu hiệu quả', 'Video có tỷ lệ giữ chân 3 giây cao nhất' ); ?></div>
			<div class="space-y-space-sm">
				<template x-for="(h, i) in (d ? d.hooks : [])" :key="i">
					<div class="rounded-lg bg-surface-container-low p-space-md flex items-center gap-3">
						<span class="w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-sm text-label-sm flex-shrink-0" x-text="i + 1"></span>
						<div class="flex-1 min-w-0"><div class="font-label-md text-label-md font-semibold line-clamp-2" x-text="h.title"></div><div class="font-body-sm text-body-sm text-on-surface-variant" x-text="h.format + ' · ' + h.staff"></div></div>
						<div class="text-right whitespace-nowrap"><div class="font-headline-sm text-headline-sm text-secondary" x-text="$fmt.pct(h.hook)"></div><div class="font-label-sm text-label-sm text-on-surface-variant"><?php esc_html_e( 'Giữ chân 3s', 'marketingtheme' ); ?></div></div>
					</div>
				</template>
				<p x-show="d && !d.hooks.length" class="font-body-sm text-body-sm text-on-surface-variant"><?php esc_html_e( 'Chưa có video đủ 1.000 lượt xem trong kỳ.', 'marketingtheme' ); ?></p>
			</div>
		</section>
	</div>

	<div class="grid grid-cols-1 xl:grid-cols-5 gap-gutter lg:gap-space-lg">
		<section class="mkt-card xl:col-span-3">
			<div class="flex items-start justify-between gap-2 mb-space-md">
				<?php mkt_section_head( 'Đường cong giữ chân khán giả', 'Tỷ lệ người xem còn lại tại các mốc (trung bình có trọng số theo lượt xem)' ); ?>
				<span class="px-2.5 py-1 rounded-full bg-secondary-container/60 text-on-secondary-container font-label-sm text-label-sm whitespace-nowrap" x-show="d" x-text="'Hook 3s: ' + $fmt.pct(kpi('hook').value)"></span>
			</div>
			<div class="h-56"><canvas x-ref="retention"></canvas></div>
			<div class="grid grid-cols-5 gap-2 mt-space-md text-center">
				<template x-for="(r, i) in (d ? d.retention : [])" :key="i">
					<div class="rounded-md p-2" :class="i === 1 ? 'bg-secondary-container/50' : 'bg-surface-container-low'"><div class="font-label-sm text-label-sm text-on-surface-variant" x-text="r.label"></div><div class="font-headline-sm text-headline-sm" x-text="$fmt.pct(r.value)"></div></div>
				</template>
			</div>
		</section>
		<section class="mkt-card xl:col-span-2">
			<div class="mb-space-md"><?php mkt_section_head( 'Hiệu suất đội ngũ sản xuất video', 'Theo người phụ trách trong kỳ' ); ?></div>
			<div class="space-y-space-sm">
				<template x-for="p in (d ? d.producers : [])" :key="p.name">
					<div class="rounded-lg bg-surface-container-low p-space-md flex items-center gap-3">
						<span class="w-10 h-10 rounded-full flex items-center justify-center text-white font-label-md text-label-md flex-shrink-0" :style="'background:' + p.color" x-text="p.name.split(' ').map(x => x[0]).join('').slice(-2)"></span>
						<div class="flex-1 min-w-0"><div class="font-label-lg text-label-lg font-semibold" x-text="p.name"></div><div class="font-body-sm text-body-sm text-on-surface-variant truncate" x-text="p.role"></div></div>
						<div class="grid grid-cols-3 gap-3 text-right font-label-sm text-label-sm text-on-surface-variant">
							<div><?php esc_html_e( 'Video', 'marketingtheme' ); ?><div class="font-headline-sm text-headline-sm text-on-surface" x-text="p.videos"></div></div>
							<div><?php esc_html_e( 'Lượt xem', 'marketingtheme' ); ?><div class="font-headline-sm text-headline-sm text-on-surface" x-text="$fmt.compact(p.views)"></div></div>
							<div>Inbox<div class="font-headline-sm text-headline-sm text-secondary" x-text="p.inbox"></div></div>
						</div>
					</div>
				</template>
			</div>
		</section>
	</div>

	<section class="mkt-card overflow-hidden">
		<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md mb-space-md">
			<?php mkt_section_head( 'Bảng chi tiết video', 'Lượt xem, giữ chân, tương tác và lead của từng video' ); ?>
			<?php mkt_segmented( 'tab', array( 'views' => 'Top lượt xem', 'completion' => 'Top tỷ lệ xem hết', 'inbox' => 'Top chuyển đổi', 'low_hook' => 'Cần tối ưu hook' ) ); ?>
		</div>
		<div class="overflow-x-auto -mx-space-lg">
			<table class="w-full min-w-[1000px] text-left">
				<thead>
					<tr class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider border-b border-outline-variant/40">
						<th class="px-space-lg py-2 font-semibold"><?php esc_html_e( 'Video', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold"><?php esc_html_e( 'Kênh', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold"><?php esc_html_e( 'Phụ trách / Ngày đăng', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'Lượt xem', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'Xem TB', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'Hook 3s', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'Xem hết', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'Tương tác', 'marketingtheme' ); ?></th>
						<th class="px-space-lg py-2 font-semibold text-right"><?php esc_html_e( 'Inbox / SĐT', 'marketingtheme' ); ?></th>
					</tr>
				</thead>
				<tbody class="font-body-md text-body-md" :class="loading && 'opacity-60'">
					<template x-for="r in (d ? d.table.items : [])" :key="r.id">
						<tr class="border-b border-outline-variant/20 last:border-0 hover:bg-surface-container-low/60">
							<td class="px-space-lg py-3 max-w-[320px]">
								<div class="flex items-center gap-3">
									<span class="w-14 h-10 rounded-md bg-inverse-surface text-inverse-on-surface flex items-end justify-end p-1 font-label-sm text-label-sm flex-shrink-0" x-text="$fmt.dur(r.duration)"></span>
									<div class="min-w-0"><div class="font-label-lg text-label-lg font-semibold line-clamp-2" x-text="r.title"></div><div class="font-body-sm text-body-sm text-on-surface-variant" x-text="r.brand"></div></div>
								</div>
							</td>
							<td class="px-3 py-3"><span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm whitespace-nowrap" x-text="r.format"></span></td>
							<td class="px-3 py-3 whitespace-nowrap"><div x-text="r.staff"></div><div class="font-body-sm text-body-sm text-on-surface-variant" x-text="$fmt.local(r.published_at)"></div></td>
							<td class="px-3 py-3 text-right font-semibold" x-text="$fmt.compact(r.views)"></td>
							<td class="px-3 py-3 text-right" x-text="$fmt.dur(r.avg_watch)"></td>
							<td class="px-3 py-3 text-right" :class="r.hook < 60 ? 'text-error' : ''" x-text="$fmt.pct(r.hook)"></td>
							<td class="px-3 py-3 text-right font-semibold" :class="r.completion >= 30 ? 'text-secondary' : (r.completion < 20 ? 'text-error' : 'text-primary')" x-text="$fmt.pct(r.completion)"></td>
							<td class="px-3 py-3 text-right"><div x-text="$fmt.num(r.engagement)"></div><div class="font-body-sm text-body-sm text-on-surface-variant" x-text="r.comments + ' bl · ' + r.shares + ' share'"></div></td>
							<td class="px-space-lg py-3 text-right"><span class="font-semibold text-primary" x-text="r.inbox"></span><span class="text-on-surface-variant" x-text="' / ' + r.phones"></span></td>
						</tr>
					</template>
					<?php mkt_empty_row( 9 ); ?>
				</tbody>
			</table>
		</div>
		<?php mkt_pager( 'video' ); ?>
	</section>
</div>
<?php
get_template_part( 'template-parts/layout/end' );
