import { screen } from './base.js';

/** Màn hình 7: Hiệu suất Quản trị viên (GET mkd/v1/team). */
export function teamScreen() {
  return screen('team', {
    defaults: { staff: '', sla: 'all' },

    badgeClass(b) {
      return { 'Xuất sắc': 'bg-secondary-container text-on-secondary-container', 'Ổn định': 'bg-primary-fixed text-on-primary-fixed', 'Cần chú ý': 'bg-tertiary-fixed text-on-tertiary-fixed' }[b] || 'bg-surface-container';
    },

    initials(name) {
      return String(name || '').split(' ').map((x) => x.charAt(0)).slice(-2).join('').toUpperCase();
    },
  });
}
