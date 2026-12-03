import { screen } from './base.js';
import { compact, num, money } from '../format.js';
import { lineArea, barLine, groupedBars, colors, highlightLast } from '../charts.js';

/** Màn hình 1: Tổng quan (GET mkd/v1/overview). */
export function overviewScreen() {
  return screen('overview', {
    funnelWidth(i) {
      if (!this.d) return '0%';
      const top = this.d.funnel[0].value || 1;
      return Math.max(2, (this.d.funnel[i].value / top) * 100) + '%';
    },

    funnelRate(i) {
      if (!this.d || i === 0) return '';
      const prev = this.d.funnel[i - 1].value;
      return prev ? ((this.d.funnel[i].value / prev) * 100).toFixed(1) + '%' : '–';
    },

    channelTotal() {
      return this.d ? this.d.channels.reduce((s, c) => s + c.value, 0) : 0;
    },

    channelShare(c) {
      const t = this.channelTotal();
      return t ? ((c.value / t) * 100).toFixed(1) : '0.0';
    },

    draw() {
      const w = this.d.weekly;
      const labels = w.map((x) => x.label);
      const n = labels.length;

      lineArea(this.$refs.followers, labels, w.map((x) => x.followers_total), {
        label: 'Followers',
        beginAtZero: false,
        yFormat: (v) => compact(v),
        tooltip: (ctx) => ' ' + num(ctx.parsed.y) + ' followers',
      });

      barLine(this.$refs.reach, labels,
        { label: 'Reach', data: w.map((x) => x.reach), colors: highlightLast(n, '#93ccff', colors.primary) },
        { label: 'Tương tác', data: w.map((x) => x.engagement), color: colors.secondary },
        { yFormat: (v) => compact(v), y1Format: (v) => compact(v), tooltip: (ctx) => ' ' + ctx.dataset.label + ': ' + num(ctx.parsed.y) });

      groupedBars(this.$refs.inbox, labels, [
        { label: 'Inbox', data: w.map((x) => x.inbox_total), color: colors.primary },
        { label: 'Đặt hẹn', data: w.map((x) => x.appointments), color: colors.green },
      ]);

      barLine(this.$refs.spend, labels,
        { label: 'Chi phí QC', data: w.map((x) => x.ad_spend), colors: highlightLast(n, colors.amberSoft, colors.amber) },
        { label: 'Chi phí / Inbox', data: w.map((x) => x.cost_per_inbox), color: colors.primary },
        { yFormat: (v) => compact(v), y1Format: (v) => compact(v), tooltip: (ctx) => ' ' + ctx.dataset.label + ': ' + money(ctx.parsed.y) });
    },
  });
}
