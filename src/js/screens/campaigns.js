import { screen } from './base.js';
import { simpleBars, colors } from '../charts.js';

/** Màn hình 8: Chi tiết chiến dịch (GET mkd/v1/campaigns). */
export function campaignsScreen() {
  return screen('campaigns', {
    defaults: { campaign: new URLSearchParams(window.location.search).get('campaign') || '', creative: 'all' },

    selectCampaign(id) {
      const url = new URL(window.location.href);
      url.searchParams.set('campaign', id);
      window.history.replaceState({}, '', url);
      this.set('campaign', id);
    },

    creatives() {
      if (!this.d) return [];
      return this.params.creative === 'all' ? this.d.creatives : this.d.creatives.filter((c) => c.format_key === this.params.creative);
    },

    creativeCount(f) {
      return this.d ? this.d.creatives.filter((c) => c.format_key === f).length : 0;
    },

    statusClass(s) {
      return {
        visited: 'bg-secondary-container/60 text-on-secondary-container',
        confirmed: 'bg-primary-fixed text-on-primary-fixed',
        reminded: 'bg-tertiary-fixed text-on-tertiary-fixed',
        pending: 'bg-surface-container-high text-on-surface-variant',
      }[s] || 'bg-error-container text-on-error-container';
    },

    peakHours() {
      if (!this.d) return '';
      const h = [...this.d.hours].sort((a, b) => b.count - a.count).slice(0, 2).map((x) => x.hour + 'h');
      return h.join(' & ');
    },

    draw() {
      const h = this.d.hours;
      const max = Math.max(...h.map((x) => x.count));
      simpleBars(this.$refs.hours, h.map((x) => x.hour + 'h'), h.map((x) => x.count),
        h.map((x) => (x.count === max ? colors.secondary : '#93ccff')));
    },
  });
}
