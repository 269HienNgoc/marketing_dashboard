<?php
/**
 * Màn hình 3: Hiệu quả Nội dung & Bài viết.
 * Stitch: design/stitch/content-*. Dữ liệu: GET mkd/v1/content → contentScreen (src/js/screens/content.js).
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

get_template_part( 'template-parts/layout/start' );
?>
<div x-data="contentScreen" class="flex flex-col space-y-space-xl">
	<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
		<?php mkt_page_head( 'Báo cáo kênh', 'Hiệu quả Nội dung & Bài viết', 'Năng suất bài viết, độ lan toả tự nhiên, tương tác và inbox sinh ra từ nội dung' ); ?>
		<div class="flex flex-wrap items-center gap-space-sm"><?php mkt_refresh_button(); ?></div>
	</div>

	<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
		<?php mkt_segmented( 'platform', array( 'all' => 'Tất cả', 'facebook' => 'Facebook Fanpage', 'zalo' => 'Zalo OA', 'website' => 'Website Blog' ) ); ?>
	</div>
	<?php get_template_part( 'template-parts/brand-chips' ); ?>
	<?php mkt_error_box(); ?>

	<div class="grid grid-cols-2 xl:grid-cols-5 gap-gutter lg:gap-space-lg">
		<?php
		mkt_kpi( array( 'key' => 'posts', 'title' => 'Tổng bài xuất bản', 'icon' => 'post_add', 'unit' => 'bài viết', 'sub' => "d ? Object.entries(d.by_format).slice(0, 3).map(([k, v]) => v + ' ' + k).join(' · ') : ''" ) );
		mkt_kpi( array( 'key' => 'reach', 'title' => 'Organic reach bài viết', 'icon' => 'group', 'fmt' => 'compact', 'tone' => 'secondary', 'sub' => "'TB ' + \$fmt.num(kpi('posts').value ? kpi('reach').value / kpi('posts').value : 0) + ' / bài'" ) );
		mkt_kpi( array( 'key' => 'engagement', 'title' => 'Tương tác bài viết', 'icon' => 'thumb_up', 'fmt' => 'num', 'sub' => "\$fmt.compact(kpi('likes').value) + ' thích · ' + \$fmt.compact(kpi('comments').value) + ' bình luận · ' + \$fmt.compact(kpi('saves').value) + ' lưu'" ) );
		mkt_kpi( array( 'key' => 'er', 'title' => 'Tỷ lệ tương tác (ER)', 'icon' => 'percent', 'value' => "\$fmt.pct(kpi('er').value, 2)", 'tone' => 'tertiary', 'sub' => "kpi('er').value >= 4.5 ? 'Vượt chuẩn ngành (3.5% - 4.5%)' : 'Chuẩn ngành: 3.5% - 4.5%'" ) );
		mkt_kpi( array( 'key' => 'inbox', 'title' => 'Inbox từ bài viết', 'icon' => 'forum', 'unit' => 'hội thoại', 'tone' => 'secondary', 'sub' => "\$fmt.num(kpi('phones').value) + ' SĐT (' + \$fmt.pct(kpi('phone_rate').value) + ') · ' + \$fmt.num(kpi('appointments').value) + ' lịch hẹn'" ) );
		?>
	</div>

	<div class="grid grid-cols-1 xl:grid-cols-5 gap-gutter lg:gap-space-lg">
		<section class="mkt-card xl:col-span-3">
			<div class="mb-space-md"><?php mkt_section_head( 'Phân tích theo 4 trụ cột nội dung', 'Tỷ trọng bài, độ phủ, ER và inbox sinh ra của mỗi trụ cột' ); ?></div>
			<div class="space-y-space-sm">
				<template x-for="(pl, i) in (d ? d.pillars : [])" :key="pl.key">
					<div class="rounded-lg bg-surface-container-low p-space-md">
						<div class="flex items-start justify-between gap-2">
							<div class="flex items-start gap-2 min-w-0">
								<span class="px-1.5 py-0.5 rounded text-white font-label-sm text-label-sm flex-shrink-0" :class="pillarColor(pl.key)" x-text="pl.key.toUpperCase()"></span>
								<span class="font-label-lg text-label-lg font-semibold" x-text="pl.label"></span>
								<span x-show="pl.best" class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm whitespace-nowrap"><?php esc_html_e( 'ER cao nhất', 'marketingtheme' ); ?></span>
							</div>
							<span class="font-label-md text-label-md text-primary whitespace-nowrap" x-text="$fmt.pct(pl.share, 0) + ' tỷ trọng (' + pl.posts + ' bài)'"></span>
						</div>
						<div class="h-1.5 rounded-full bg-surface-container-high mt-2"><div class="h-full rounded-full" :class="pillarColor(pl.key)" :style="'width:' + pl.share + '%'"></div></div>
						<div class="grid grid-cols-3 gap-2 mt-2 font-label-md text-label-md text-on-surface-variant">
							<span x-text="'Reach: ' + $fmt.compact(pl.reach)"></span>
							<span x-text="'ER: ' + $fmt.pct(pl.er)"></span>
							<span class="text-right"><?php esc_html_e( 'Inbox:', 'marketingtheme' ); ?> <b class="text-secondary" x-text="pl.inbox + ' (' + $fmt.pct(pl.inbox_share) + ')'"></b></span>
						</div>
					</div>
				</template>
			</div>
		</section>

		<section class="mkt-card xl:col-span-2">
			<div class="mb-space-md"><?php mkt_section_head( 'Hiệu quả theo định dạng bài viết', 'ER, tỷ lệ lưu và inbox sinh ra' ); ?></div>
			<div class="divide-y divide-outline-variant/30">
				<template x-for="f in (d ? d.formats : [])" :key="f.key">
					<div class="flex items-center justify-between gap-3 py-3">
						<div class="min-w-0">
							<div class="font-label-lg text-label-lg font-semibold" x-text="f.label"></div>
							<div class="font-body-sm text-body-sm text-on-surface-variant" x-text="f.posts + ' bài · Lưu ' + $fmt.pct(f.save_rate, 2)"></div>
						</div>
						<div class="text-right whitespace-nowrap">
							<div class="font-label-md text-label-md text-primary font-semibold" x-text="'ER ' + $fmt.pct(f.er)"></div>
							<span class="px-2 py-0.5 rounded-full bg-secondary-container/60 text-on-secondary-container font-label-sm text-label-sm" x-text="f.inbox + ' inbox'"></span>
						</div>
					</div>
				</template>
			</div>
		</section>
	</div>

	<div class="grid grid-cols-1 xl:grid-cols-5 gap-gutter lg:gap-space-lg">
		<section class="mkt-card xl:col-span-3">
			<div class="flex items-start justify-between gap-2 mb-space-md">
				<?php mkt_section_head( 'Diễn biến reach & tương tác theo tuần', '6 tuần gần nhất, chỉ tính bài viết' ); ?>
				<div class="flex items-center gap-3 font-label-sm text-label-sm text-on-surface-variant whitespace-nowrap">
					<span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-primary"></span>Reach</span>
					<span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-secondary"></span><?php esc_html_e( 'Tương tác', 'marketingtheme' ); ?></span>
				</div>
			</div>
			<div class="h-64"><canvas x-ref="weekly"></canvas></div>
		</section>
		<section class="mkt-card xl:col-span-2">
			<div class="mb-space-md"><?php mkt_section_head( 'Top chủ đề được quan tâm', 'Xếp theo reach trong kỳ' ); ?></div>
			<div class="space-y-space-sm">
				<template x-for="(t, i) in (d ? d.topics : [])" :key="t.topic">
					<div class="rounded-lg bg-surface-container-low p-space-md flex items-center gap-3">
						<span class="w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-sm text-label-sm flex-shrink-0" x-text="i + 1"></span>
						<span class="flex-1 font-label-md text-label-md" x-text="t.topic"></span>
						<span class="text-right whitespace-nowrap font-label-md text-label-md"><b class="text-primary" x-text="$fmt.compact(t.reach) + ' reach'"></b><br><span class="text-on-surface-variant" x-text="t.inbox + ' inbox'"></span></span>
					</div>
				</template>
			</div>
		</section>
	</div>

	<section class="mkt-card overflow-hidden">
		<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md mb-space-md">
			<?php mkt_section_head( 'Bảng đối soát chi tiết bài viết', 'Phân phối tự nhiên, mức độ chia sẻ và inbox của từng bài' ); ?>
			<?php mkt_segmented( 'tab', array( 'recent' => 'Mới nhất', 'top_engagement' => 'Top tương tác', 'top_inbox' => 'Top inbox', 'low_reach' => 'Cần tối ưu reach' ) ); ?>
		</div>
		<div class="overflow-x-auto -mx-space-lg">
			<table class="w-full min-w-[1000px] text-left">
				<thead>
					<tr class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider border-b border-outline-variant/40">
						<th class="px-space-lg py-2 font-semibold"><?php esc_html_e( 'Bài viết', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold"><?php esc_html_e( 'Định dạng & kênh', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold"><?php esc_html_e( 'Trụ cột', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold"><?php esc_html_e( 'Ngày đăng / Tác giả', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right">Reach</th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'Tương tác / ER', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'Lưu / Share', 'marketingtheme' ); ?></th>
						<th class="px-space-lg py-2 font-semibold text-right"><?php esc_html_e( 'Inbox / SĐT', 'marketingtheme' ); ?></th>
					</tr>
				</thead>
				<tbody class="font-body-md text-body-md" :class="loading && 'opacity-60'">
					<template x-for="r in (d ? d.table.items : [])" :key="r.id">
						<tr class="border-b border-outline-variant/20 last:border-0 hover:bg-surface-container-low/60 align-top">
							<td class="px-space-lg py-3 max-w-[320px]"><div class="font-label-lg text-label-lg font-semibold line-clamp-2" x-text="r.title"></div><div class="font-body-sm text-body-sm text-on-surface-variant" x-text="r.brand"></div></td>
							<td class="px-3 py-3"><div x-text="r.format"></div><div class="font-body-sm text-body-sm text-primary" x-text="r.platform"></div></td>
							<td class="px-3 py-3"><span class="px-2 py-0.5 rounded text-white font-label-sm text-label-sm" :class="pillarColor(r.pillar)" x-text="r.pillar.toUpperCase()" :title="r.pillar_label"></span></td>
							<td class="px-3 py-3 whitespace-nowrap"><div x-text="$fmt.local(r.published_at)"></div><div class="font-body-sm text-body-sm text-on-surface-variant" x-text="r.staff"></div></td>
							<td class="px-3 py-3 text-right"><div class="font-semibold" x-text="$fmt.num(r.reach)"></div><div class="font-body-sm text-body-sm" :class="r.reach_vs_avg >= 0 ? 'text-secondary' : 'text-error'" x-text="(r.reach_vs_avg >= 0 ? '+' : '') + r.reach_vs_avg + '% vs TB'"></div></td>
							<td class="px-3 py-3 text-right"><div x-text="$fmt.num(r.engagement)"></div><div class="font-body-sm text-body-sm text-primary" x-text="'ER ' + r.er + '%'"></div></td>
							<td class="px-3 py-3 text-right whitespace-nowrap" x-text="r.saves + ' / ' + r.shares"></td>
							<td class="px-space-lg py-3 text-right"><span class="font-semibold text-secondary" x-text="r.inbox"></span><span class="text-on-surface-variant" x-text="' / ' + r.phones"></span></td>
						</tr>
					</template>
					<?php mkt_empty_row( 8 ); ?>
				</tbody>
			</table>
		</div>
		<?php mkt_pager( 'bài viết' ); ?>
	</section>
</div>
<?php
get_template_part( 'template-parts/layout/end' );
