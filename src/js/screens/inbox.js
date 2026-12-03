import { screen } from './base.js';

/** Màn hình 6: Inbox & Đặt hẹn (GET mkd/v1/inbox). */
export function inboxScreen() {
  return screen('inbox', {
    defaults: { status: 'all' },

    channelIcon(key) {
      return { facebook: 'forum', tiktok: 'music_note', zalo: 'chat_bubble', instagram: 'photo_camera' }[key] || 'chat';
    },

    channelColor(key) {
      return { facebook: 'bg-primary', tiktok: 'bg-brand-ink', zalo: 'bg-brand-blue', instagram: 'bg-brand-amber' }[key] || 'bg-primary';
    },

    statusClass(s) {
      return {
        visited: 'bg-secondary-container/60 text-on-secondary-container',
        confirmed: 'bg-primary-fixed text-on-primary-fixed',
        reminded: 'bg-tertiary-fixed text-on-tertiary-fixed',
        pending: 'bg-surface-container-high text-on-surface-variant',
        no_show: 'bg-error-container text-on-error-container',
        cancelled: 'bg-error-container text-on-error-container',
      }[s] || 'bg-surface-container';
    },
  });
}
