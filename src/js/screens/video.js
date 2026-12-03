import { screen } from './base.js';
import { lineArea } from '../charts.js';

/** Màn hình 4: Hiệu quả Video (GET mkd/v1/video). */
export function videoScreen() {
  return screen('video', {
    defaults: { format: 'all', tab: 'views' },

    formatIcon(key) {
      return { reel: 'slow_motion_video', tiktok: 'music_note', short: 'youtube_activity', long: 'co_present' }[key] || 'movie';
    },

    draw() {
      const r = this.d.retention;
      lineArea(this.$refs.retention, r.map((x) => x.label), r.map((x) => x.value), {
        label: 'Giữ chân',
        yFormat: (v) => v + '%',
        tooltip: (ctx) => ' ' + ctx.parsed.y + '% người xem còn lại',
      });
    },
  });
}
