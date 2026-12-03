import { screen } from './base.js';
import { compact, num } from '../format.js';
import { lineArea, groupedBars, colors } from '../charts.js';

/** Màn hình 2: Tăng trưởng Fanpage (GET mkd/v1/page-growth). */
export function fanpageScreen() {
  return screen('page-growth', {
    heatClass(v) {
      if (v >= 85) return 'bg-primary text-on-primary';
      if (v >= 70) return 'bg-primary-container text-on-primary-container';
      if (v >= 50) return 'bg-primary-fixed-dim text-on-primary-fixed';
      return 'bg-primary-fixed/60 text-on-primary-fixed';
    },

    draw() {
      const m = this.d.months;
      lineArea(this.$refs.months, m.map((x) => x.label), m.map((x) => x.followers_total), {
        label: 'Followers',
        beginAtZero: false,
        yFormat: (v) => compact(v),
        tooltip: (ctx) => ' ' + num(ctx.parsed.y) + ' followers (ròng ' + (m[ctx.dataIndex].net >= 0 ? '+' : '') + num(m[ctx.dataIndex].net) + ')',
      });
      const w = this.d.weekly;
      groupedBars(this.$refs.weekly, w.map((x) => x.label + ' (' + x.range + ')'), [
        { label: 'Tăng mới', data: w.map((x) => x.followers_new), color: colors.secondary },
        { label: 'Bỏ theo dõi', data: w.map((x) => x.unfollows), color: '#ba1a1a' },
      ]);
    },
  });
}
