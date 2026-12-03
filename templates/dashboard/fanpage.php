<?php
/**
 * Màn hình 2: Tăng trưởng Fanpage & Độ phủ thương hiệu.
 * Stitch: design/stitch/fanpage-*. Dữ liệu: GET mkd/v1/page-growth → fanpageScreen (src/js/screens/fanpage.js).
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

get_template_part( 'template-parts/layout/start' );
?>
<div x-data="fanpageScreen" class="flex flex-col space-y-space-xl">
	<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
		<?php mkt_page_head( 'Báo cáo kênh', 'Tăng trưởng Fanpage & Độ phủ thương hiệu', 'Người theo dõi ròng, phạm vi tiếp cận, lượt ghé thăm và cơ cấu khán giả' ); ?>
		<div class="flex flex-wrap items-center gap-space-sm"><?php mkt_refresh_button(); ?></div>
	</div>

	<?php get_template_part( 'template-parts/brand-chips' ); ?>
	<?php mkt_error_box(); ?>

	<div class="grid grid-cols-2 xl:grid-cols-5 gap-gutter lg:gap-space-lg">
		<?php
		mkt_kpi( array( 'key' => 'followers_total', 'title' => 'Tổng followers toàn hệ thống', 'icon' => 'group', 'fmt' => 'num', 'sub' => "'Mới +' + \$fmt.num(kpi('followers_new').value) + ' · Bỏ -' + \$fmt.num(kpi('unfollows').value) + ' · Ròng +' + \$fmt.num(kpi('net').value)" ) );
		mkt_kpi( array( 'key' => 'reach', 'title' => 'Page reach toàn hệ thống', 'icon' => 'visibility', 'fmt' => 'compact', 'tone' => 'secondary', 'sub' => "'Tự nhiên ' + \$fmt.pct(kpi('organic_share').value) + ' · Trả phí ' + \$fmt.pct(100 - kpi('organic_share').value)" ) );
		mkt_kpi( array( 'key' => 'impressions', 'title' => 'Lượt hiển thị (Impressions)', 'icon' => 'layers', 'fmt' => 'compact', 'tone' => 'tertiary', 'sub' => "'Tần suất TB: ' + kpi('frequency').value + ' lần/người'" ) );
		mkt_kpi( array( 'key' => 'page_visits', 'title' => 'Lượt ghé thăm trang', 'icon' => 'storefront', 'fmt' => 'compact', 'sub' => "'Chuyển đổi sang inbox: ' + \$fmt.pct(kpi('visit_to_inbox').value, 2)" ) );
		mkt_kpi( array( 'key' => 'net_per_day', 'title' => 'Tốc độ tăng ròng', 'icon' => 'speed', 'fmt' => 'num', 'unit' => 'followers/ngày', 'tone' => 'secondary', 'sub' => "d && d.brands.length ? 'Nhanh nhất: ' + d.brands[0].name : ''" ) );
		?>
	</div>

	<div class="grid grid-cols-1 xl:grid-cols-3 gap-gutter lg:gap-space-lg">
		<section class="mkt-card xl:col-span-2">
			<div class="flex items-start justify-between gap-2 mb-space-md">
				<?php mkt_section_head( 'Xu hướng followers (6 tháng)', 'Tổng người theo dõi lũy kế cuối mỗi tháng' ); ?>
				<span class="px-2.5 py-1 rounded-full font-label-sm text-label-sm whitespace-nowrap" x-show="d" :class="changeClass('net')" x-text="'Ròng ' + $fmt.change(kpi('net').change) + ' vs kỳ trước'"></span>
			</div>
			<div class="h-64"><canvas x-ref="months"></canvas></div>
		</section>

		<section class="mkt-card">
			<?php mkt_section_head( 'Cơ cấu khán giả', 'Giới tính, độ tuổi và vị trí của người theo dõi' ); ?>
			<template x-if="d && d.audience && d.audience.gender">
				<div class="space-y-space-lg mt-space-md">
					<div class="rounded-lg bg-surface-container-low p-space-md">
						<div class="flex justify-between font-label-md text-label-md mb-2">
							<span class="text-primary" x-text="'Nữ: ' + $fmt.pct(d.audience.gender.female)"></span>
							<span class="text-tertiary" x-text="'Nam: ' + $fmt.pct(d.audience.gender.male)"></span>
						</div>
						<div class="flex h-2.5 rounded-full overflow-hidden"><div class="bg-primary" :style="'width:' + d.audience.gender.female + '%'"></div><div class="bg-tertiary flex-1"></div></div>
					</div>
					<div class="space-y-2">
						<p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider"><?php esc_html_e( 'Độ tuổi', 'marketingtheme' ); ?></p>
						<template x-for="(v, k) in d.audience.age" :key="k">
							<div>
								<div class="flex justify-between font-label-md text-label-md"><span x-text="k + ' tuổi'"></span><span class="text-primary font-semibold" x-text="$fmt.pct(v)"></span></div>
								<div class="h-1.5 rounded-full bg-surface-container mt-1"><div class="h-full rounded-full bg-primary" :style="'width:' + v + '%'"></div></div>
							</div>
						</template>
					</div>
					<div>
						<p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-2"><?php esc_html_e( 'Vị trí địa lý', 'marketingtheme' ); ?></p>
						<div class="grid grid-cols-2 gap-2">
							<template x-for="(v, k) in d.audience.location" :key="k">
								<div class="rounded-md bg-surface-container-low px-3 py-2 flex justify-between font-label-md text-label-md"><span x-text="k"></span><span class="text-primary font-semibold" x-text="$fmt.pct(v, 0)"></span></div>
							</template>
						</div>
					</div>
				</div>
			</template>
		</section>
	</div>

	<div class="grid grid-cols-1 xl:grid-cols-3 gap-gutter lg:gap-space-lg">
		<section class="mkt-card xl:col-span-2">
			<div class="flex items-start justify-between gap-2 mb-space-md">
				<?php mkt_section_head( 'Tăng mới (+) và bỏ theo dõi (-) theo tuần', 'Mức hao hụt (churn) qua 6 tuần gần nhất' ); ?>
				<div class="flex items-center gap-3 font-label-sm text-label-sm text-on-surface-variant whitespace-nowrap">
					<span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-secondary"></span><?php esc_html_e( 'Tăng mới', 'marketingtheme' ); ?></span>
					<span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-error"></span><?php esc_html_e( 'Bỏ theo dõi', 'marketingtheme' ); ?></span>
				</div>
			</div>
			<div class="h-60"><canvas x-ref="weekly"></canvas></div>
		</section>

		<section class="mkt-card">
			<?php mkt_section_head( 'Khung giờ hoạt động tích cực', 'Mật độ online của follower để lên lịch đăng bài' ); ?>
			<template x-if="d && d.audience && d.audience.heatmap">
				<div class="mt-space-md">
					<div class="grid grid-cols-[auto_repeat(7,1fr)] gap-1 font-label-sm text-label-sm">
						<span></span>
						<template x-for="day in d.audience.days" :key="day"><span class="text-center text-on-surface-variant" x-text="day"></span></template>
						<template x-for="(slot, si) in d.audience.slots" :key="slot">
							<div class="contents">
								<span class="text-on-surface-variant pr-1 whitespace-nowrap self-center" x-text="slot"></span>
								<template x-for="(day, di) in d.audience.days" :key="day + si">
									<span class="h-8 rounded flex items-center justify-center" :class="heatClass(d.audience.heatmap[di][si])" x-text="d.audience.heatmap[di][si] + '%'"></span>
								</template>
							</div>
						</template>
					</div>
					<p class="mt-space-md font-body-sm text-body-sm text-on-surface-variant"><?php esc_html_e( 'Ô càng đậm, follower càng tích cực. Ưu tiên đăng bài vào khung 19h-23h.', 'marketingtheme' ); ?></p>
				</div>
			</template>
		</section>
	</div>

	<section class="mkt-card overflow-hidden">
		<div class="mb-space-md"><?php mkt_section_head( 'Bảng xếp hạng tăng trưởng theo thương hiệu', 'So sánh chỉ số tăng trưởng giữa các cơ sở' ); ?></div>
		<div class="overflow-x-auto -mx-space-lg">
			<table class="w-full min-w-[900px] text-left">
				<thead>
					<tr class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider border-b border-outline-variant/40">
						<th class="px-space-lg py-2 font-semibold">#&nbsp;<?php esc_html_e( 'Thương hiệu', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'Tổng followers', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'Tăng mới', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'Bỏ theo dõi', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'Tăng ròng', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'Tốc độ', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right">Reach</th>
						<th class="px-3 py-2 font-semibold text-right"><?php esc_html_e( 'Ghé thăm', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold text-right">ER</th>
						<th class="px-space-lg py-2 font-semibold text-right">Inbox</th>
					</tr>
				</thead>
				<tbody class="font-body-md text-body-md">
					<template x-for="(b, i) in (d ? d.brands : [])" :key="b.id">
						<tr class="border-b border-outline-variant/20 last:border-0 hover:bg-surface-container-low/60">
							<td class="px-space-lg py-3">
								<div class="flex items-center gap-3">
									<span class="text-on-surface-variant w-5" x-text="String(i + 1).padStart(2, '0')"></span>
									<span class="w-9 h-9 rounded-full flex items-center justify-center font-label-md text-label-md text-white flex-shrink-0" :style="'background:' + (b.color || '#006194')" x-text="b.short_name"></span>
									<div class="min-w-0"><div class="font-label-lg text-label-lg font-semibold truncate" x-text="b.name"></div><div class="font-body-sm text-body-sm text-on-surface-variant truncate" x-text="b.description"></div></div>
								</div>
							</td>
							<td class="px-3 py-3 text-right" x-text="$fmt.num(b.followers_total)"></td>
							<td class="px-3 py-3 text-right text-secondary" x-text="'+' + $fmt.num(b.followers_new)"></td>
							<td class="px-3 py-3 text-right text-error" x-text="'-' + $fmt.num(b.unfollows)"></td>
							<td class="px-3 py-3 text-right text-primary font-semibold" x-text="'+' + $fmt.num(b.net)"></td>
							<td class="px-3 py-3 text-right"><span class="px-2 py-0.5 rounded-full bg-secondary-container/60 text-on-secondary-container font-label-sm text-label-sm" x-text="'+' + $fmt.pct(b.growth)"></span></td>
							<td class="px-3 py-3 text-right" x-text="$fmt.compact(b.reach)"></td>
							<td class="px-3 py-3 text-right" x-text="$fmt.compact(b.page_visits)"></td>
							<td class="px-3 py-3 text-right text-primary" x-text="$fmt.pct(b.er, 2)"></td>
							<td class="px-space-lg py-3 text-right font-semibold text-primary" x-text="$fmt.num(b.inbox_total)"></td>
						</tr>
					</template>
				</tbody>
			</table>
		</div>
	</section>
</div>
<?php
get_template_part( 'template-parts/layout/end' );
