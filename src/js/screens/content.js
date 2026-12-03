import { screen } from './base.js';
import { compact, num } from '../format.js';
import { barLine, colors, highlightLast } from '../charts.js';

/** Màn hình 3: Hiệu quả Nội dung (GET mkd/v1/content). */
export function contentScreen() {
  return screen('content', {
    defaults: { platform: 'all', tab: 'recent' },

    pillarColor(key) {
      return { p1: 'bg-primary', p2: 'bg-secondary', p3: 'bg-tertiary', p4: 'bg-outline' }[key] || 'bg-primary';
    },

    draw() {
      const w = this.d.weekly;
      barLine(this.$refs.weekly, w.map((x) => x.label),
        { label: 'Reach tự nhiên', data: w.map((x) => x.reach), colors: highlightLast(w.length, '#93ccff', colors.primary) },
        { label: 'Tương tác', data: w.map((x) => x.engagement), color: colors.secondary },
        { yFormat: (v) => compact(v), y1Format: (v) => compact(v), tooltip: (ctx) => ' ' + ctx.dataset.label + ': ' + num(ctx.parsed.y) });
    },
  });
}
