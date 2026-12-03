<?php
/**
 * Màn hình 7: Hiệu suất Quản trị viên & đội ngũ nội dung.
 * Stitch: design/stitch/team-*. Dữ liệu: GET mkd/v1/team → teamScreen (src/js/screens/team.js).
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

get_template_part( 'template-parts/layout/start' );
?>
<div x-data="teamScreen" class="flex flex-col space-y-space-xl">
	<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
		<?php mkt_page_head( 'Quản trị hệ thống', 'Hiệu suất Quản trị viên & Đội ngũ nội dung', 'Tiến độ sản xuất, đăng đúng hạn, tương tác và đóng góp lead của từng nhân sự' ); ?>
		<div class="flex flex-wrap items-center gap-space-sm">
			<label class="flex items-center gap-2 px-3 py-2 rounded-lg bg-surface-container-lowest shadow-sm font-label-lg text-label-lg">
				<?php mkt_icon( 'person_search', 'text-[18px] text-primary' ); ?>
				<select class="bg-transparent outline-none" @change="set('staff', $event.target.value)">
					<option value=""><?php esc_html_e( 'Tất cả nhân sự', 'marketingtheme' ); ?></option>
					<template x-for="s in (d ? d.staff_list : [])" :key="s.id"><option :value="s.id" x-text="s.name" :selected="String(s.id) === String(params.staff)"></option></template>
				</select>
			</label>
			<?php mkt_refresh_button(); ?>
		</div>
	</div>

	<?php get_template_part( 'template-parts/brand-chips' ); ?>
	<?php mkt_error_box(); ?>

	<div class="grid grid-cols-2 xl:grid-cols-6 gap-gutter lg:gap-space-lg">
		<?php
		mkt_kpi( array( 'key' => 'target', 'title' => 'Chỉ tiêu giao', 'icon' => 'assignment', 'unit' => 'bài', 'sub' => "'Quy đổi theo số ngày của kỳ'" ) );
		mkt_kpi( array( 'key' => 'produced', 'title' => 'Đã sản xuất & đăng', 'icon' => 'publish', 'unit' => 'bài', 'tone' => 'secondary', 'sub' => "\$fmt.pct(kpi('completion').value) + ' chỉ tiêu'" ) );
		mkt_kpi( array( 'key' => 'on_time_rate', 'title' => 'Đúng lịch (on-time)', 'icon' => 'schedule', 'value' => "\$fmt.pct(kpi('on_time_rate').value)", 'sub' => "kpi('on_time_rate').value >= 90 ? 'Đạt chuẩn SLA (>90%)' : 'Mục tiêu SLA: >90%'" ) );
		mkt_kpi( array( 'key' => 'avg_reach', 'title' => 'Reach TB / bài', 'icon' => 'visibility', 'tone' => 'tertiary', 'sub' => "'Reach tự nhiên trung bình'" ) );
		mkt_kpi( array( 'key' => 'er', 'title' => 'ER TB / bài', 'icon' => 'thumb_up', 'value' => "\$fmt.pct(kpi('er').value, 2)", 'sub' => "'Chuẩn ngành 3.5% - 4.5%'" ) );
		mkt_kpi( array( 'key' => 'inbox', 'title' => 'Chuyển đổi từ nội dung', 'icon' => 'conversion_path', 'unit' => 'inbox', 'tone' => 'secondary', 'sub' => "\$fmt.num(kpi('phones').value) + ' SĐT · ' + \$fmt.num(kpi('appointments').value) + ' khám'" ) );
		?>
	</div>

	<div class="flex items-center justify-between"><?php mkt_section_head( 'Hồ sơ đánh giá & năng suất nhân sự', 'Xếp hạng theo mức hoàn thành chỉ tiêu và đúng hạn' ); ?></div>
	<div class="grid grid-cols-1 md:grid-cols-2 2xl:grid-cols-4 gap-gutter lg:gap-space-lg">
		<template x-for="s in (d ? d.staff : [])" :key="s.id">
			<div class="mkt-card flex flex-col gap-space-md">
				<div class="flex items-start gap-3">
					<span class="w-12 h-12 rounded-full flex items-center justify-center text-white font-label-lg text-label-lg flex-shrink-0" :style="'background:' + s.color" x-text="initials(s.name)"></span>
					<div class="flex-1 min-w-0"><div class="font-headline-sm text-headline-sm" x-text="s.name"></div><div class="font-label-md text-label-md text-primary" x-text="s.role"></div></div>
					<span class="px-2 py-0.5 rounded-full font-label-sm text-label-sm whitespace-nowrap" :class="badgeClass(s.badge)" x-text="s.badge"></span>
				</div>
				<div class="rounded-lg bg-surface-container-low p-space-md">
					<div class="flex justify-between font-label-md text-label-md"><span><?php esc_html_e( 'Tiến độ sản xuất', 'marketingtheme' ); ?></span><b :class="s.progress >= 90 ? 'text-secondary' : 'text-tertiary'" x-text="s.produced + ' / ' + s.target + ' bài (' + $fmt.pct(s.progress, 0) + ')'"></b></div>
					<div class="h-2 rounded-full bg-surface-container-high mt-2"><div class="h-full rounded-full" :class="s.progress >= 90 ? 'bg-secondary' : 'bg-brand-amber'" :style="'width:' + Math.min(100, s.progress) + '%'"></div></div>
					<div class="flex justify-between font-label-sm text-label-sm mt-2"><span x-text="'Đúng hạn SLA: ' + $fmt.pct(s.on_time)" :class="s.on_time < 85 ? 'text-error' : ''"></span><span x-text="'Trễ hạn: ' + s.late + ' bài'"></span></div>
				</div>
				<div class="grid grid-cols-2 gap-space-sm">
					<div class="rounded-lg bg-surface-container-low p-space-sm"><div class="font-label-sm text-label-sm text-on-surface-variant"><?php esc_html_e( 'Reach TB', 'marketingtheme' ); ?></div><div class="font-headline-sm text-headline-sm" x-text="$fmt.num(s.avg_reach)"></div></div>
					<div class="rounded-lg bg-surface-container-low p-space-sm"><div class="font-label-sm text-label-sm text-on-surface-variant"><?php esc_html_e( 'Tương tác TB (ER)', 'marketingtheme' ); ?></div><div class="font-headline-sm text-headline-sm" x-text="$fmt.pct(s.er)"></div></div>
				</div>
				<div class="rounded-lg bg-surface-container-low p-space-sm">
					<div class="font-label-sm text-label-sm text-on-surface-variant uppercase mb-1"><?php esc_html_e( 'Đóng góp chuyển đổi lead', 'marketingtheme' ); ?></div>
					<div class="flex items-center justify-between font-label-md text-label-md">
						<span><?php esc_html_e( 'Inbox', 'marketingtheme' ); ?> <b class="block font-headline-sm text-headline-sm" x-text="s.inbox"></b></span>
						<?php mkt_icon( 'arrow_forward', 'text-[16px] text-on-surface-variant' ); ?>
						<span><?php esc_html_e( 'SĐT', 'marketingtheme' ); ?> <b class="block font-headline-sm text-headline-sm text-primary" x-text="s.phones"></b></span>
						<?php mkt_icon( 'arrow_forward', 'text-[16px] text-on-surface-variant' ); ?>
						<span><?php esc_html_e( 'Hẹn khám', 'marketingtheme' ); ?> <b class="block font-headline-sm text-headline-sm text-secondary" x-text="s.appointments"></b></span>
					</div>
				</div>
				<div class="font-label-md text-label-md text-on-surface-variant" x-text="'Xếp hạng: #' + s.rank + ' đội ngũ'"></div>
			</div>
		</template>
	</div>

	<section class="mkt-card">
		<div class="flex flex-col md:flex-row md:items-start justify-between gap-space-md mb-space-md">
			<?php mkt_section_head( 'Phân bổ tải công việc & tỷ trọng đóng góp', 'Tỷ trọng sản lượng giữa các thành viên và theo định dạng' ); ?>
			<div class="flex flex-wrap gap-3 font-label-sm text-label-sm">
				<template x-for="w in (d ? d.workload : [])" :key="w.name"><span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-sm" :style="'background:' + w.color"></span><span x-text="w.name + ' (' + $fmt.pct(w.share) + ')'"></span></span></template>
			</div>
		</div>
		<div class="flex h-3 rounded-full overflow-hidden gap-0.5 mb-space-lg"><template x-for="w in (d ? d.workload : [])" :key="w.name"><div :style="'width:' + w.share + '%;background:' + w.color"></div></template></div>
		<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
			<template x-for="g in (d ? d.groups : [])" :key="g.label">
				<div class="rounded-lg bg-surface-container-low p-space-md flex items-center gap-3">
					<span class="w-10 h-10 rounded-lg bg-primary-fixed text-on-primary-fixed flex items-center justify-center"><span class="material-symbols-outlined text-[22px]" aria-hidden="true" x-text="g.icon"></span></span>
					<div><div class="font-label-md text-label-md text-on-surface-variant" x-text="g.label"></div><div class="font-headline-sm text-headline-sm"><span x-text="g.count"></span> <span class="font-body-sm text-body-sm text-on-surface-variant" x-text="'(' + $fmt.pct(g.share) + ' tổng)'"></span></div></div>
				</div>
			</template>
		</div>
	</section>

	<section class="mkt-card overflow-hidden">
		<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md mb-space-md">
			<?php mkt_section_head( 'Bảng theo dõi nội dung & cam kết SLA phát hành', 'Hạn chót và thời gian đăng thực tế của từng ấn phẩm' ); ?>
			<?php mkt_segmented( 'sla', array( 'all' => 'Tất cả', 'on_time' => 'Đúng hạn', 'late' => 'Chậm tiến độ' ) ); ?>
		</div>
		<div class="overflow-x-auto -mx-space-lg">
			<table class="w-full min-w-[900px] text-left">
				<thead>
					<tr class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider border-b border-outline-variant/40">
						<th class="px-space-lg py-2 font-semibold"><?php esc_html_e( 'Tiêu đề nội dung', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold"><?php esc_html_e( 'Định dạng', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold"><?php esc_html_e( 'Thương hiệu', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold"><?php esc_html_e( 'Phụ trách', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold"><?php esc_html_e( 'Hạn chót (SLA)', 'marketingtheme' ); ?></th>
						<th class="px-3 py-2 font-semibold"><?php esc_html_e( 'Thời gian đăng', 'marketingtheme' ); ?></th>
						<th class="px-space-lg py-2 font-semibold"><?php esc_html_e( 'Trạng thái', 'marketingtheme' ); ?></th>
					</tr>
				</thead>
				<tbody class="font-body-md text-body-md" :class="loading && 'opacity-60'">
					<template x-for="(r, i) in (d ? d.table.items : [])" :key="i">
						<tr class="border-b border-outline-variant/20 last:border-0 hover:bg-surface-container-low/60">
							<td class="px-space-lg py-3 max-w-[340px]"><div class="font-label-lg text-label-lg font-semibold truncate" x-text="r.title"></div><div class="font-body-sm text-body-sm text-on-surface-variant truncate" x-text="r.topic"></div></td>
							<td class="px-3 py-3"><span class="px-2 py-0.5 rounded bg-primary-fixed/70 text-on-primary-fixed font-label-sm text-label-sm whitespace-nowrap" x-text="r.format"></span></td>
							<td class="px-3 py-3" x-text="r.brand"></td>
							<td class="px-3 py-3"><span class="inline-flex items-center gap-2"><span class="w-6 h-6 rounded-full text-white flex items-center justify-center font-label-sm text-label-sm" :style="'background:' + r.staff_color" x-text="initials(r.staff)"></span><span x-text="r.staff"></span></span></td>
							<td class="px-3 py-3 whitespace-nowrap" x-text="$fmt.local(r.deadline_at)"></td>
							<td class="px-3 py-3 whitespace-nowrap" :class="r.on_time ? '' : 'text-error font-semibold'" x-text="$fmt.local(r.published_at)"></td>
							<td class="px-space-lg py-3"><span class="px-2 py-0.5 rounded-full font-label-sm text-label-sm whitespace-nowrap" :class="r.on_time ? 'bg-secondary-container/60 text-on-secondary-container' : 'bg-error-container text-on-error-container'" x-text="r.on_time ? 'Đúng hạn' : 'Trễ ' + r.late_min + ' phút'"></span></td>
						</tr>
					</template>
					<?php mkt_empty_row( 7 ); ?>
				</tbody>
			</table>
		</div>
		<?php mkt_pager( 'nội dung' ); ?>
	</section>
</div>
<?php
get_template_part( 'template-parts/layout/end' );
