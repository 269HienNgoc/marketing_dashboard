import { screen } from './base.js';
import { compact, money, date } from '../format.js';
import { barLine, doughnut, colors } from '../charts.js';

const PALETTE = ['#006194', '#10b981', '#f59e0b', '#5b5f97', '#0284c7', '#a36700', '#93ccff'];

/** Màn hình 5: Hiệu quả Quảng cáo (GET mkd/v1/ads). */
export function adsScreen() {
  return screen('ads', {
    defaults: { platform: 'all', state: 'all' },
    palette: PALETTE,

    campaigns() {
      if (!this.d) return [];
      return this.params.state === 'all' ? this.d.campaigns : this.d.campaigns.filter((c) => c.state === this.params.state);
    },

    stateCount(s) {
      return this.d ? this.d.campaigns.filter((c) => c.state === s).length : 0;
    },

    stateLabel(s) {
      return { good: 'Hiệu quả tốt', stable: 'Ổn định', optimize: 'Cần tối ưu' }[s] || s;
    },

    stateClass(s) {
      return { good: 'bg-secondary-container/60 text-on-secondary-container', stable: 'bg-primary-fixed text-on-primary-fixed', optimize: 'bg-error-container text-on-error-container' }[s];
    },

    total(key) {
      return this.campaigns().reduce((s, c) => s + (Number(c[key]) || 0), 0);
    },

    draw() {
      const s = this.d.services;
      doughnut(this.$refs.services, s.map((x) => x.service), s.map((x) => x.spend), PALETTE, (ctx) => ' ' + ctx.label + ': ' + money(ctx.parsed));
      const dl = this.d.daily;
      barLine(this.$refs.daily, dl.map((x) => date(x.date).slice(0, 5)),
        { label: 'Chi tiêu', data: dl.map((x) => x.spend), color: colors.blue },
        { label: 'CPI', data: dl.map((x) => x.cpi), color: colors.tertiary },
        { yFormat: (v) => compact(v), y1Format: (v) => compact(v), tooltip: (ctx) => ' ' + ctx.dataset.label + ': ' + money(ctx.parsed.y) });
    },
  });
}
