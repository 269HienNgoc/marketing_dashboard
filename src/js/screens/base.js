import { api } from '../api.js';

/**
 * Khung chung cho mọi màn hình dashboard:
 * - tải dữ liệu từ REST mkd/v1/{endpoint} theo bộ lọc chung (store "dash") + params riêng
 * - tự tải lại khi đổi bộ lọc (event "mkt:filters")
 * - helper KPI, phân trang.
 * ext.draw(): vẽ biểu đồ sau khi có dữ liệu. ext.defaults: params mặc định.
 */
export function screen(endpoint, ext = {}) {
  const base = {
    loading: true,
    error: '',
    d: null,
    params: Object.assign({ page: 1 }, ext.defaults || {}),

    init() {
      this.load();
      window.addEventListener('mkt:filters', () => {
        this.params.page = 1;
        this.load();
      });
    },

    async load() {
      this.loading = true;
      this.error = '';
      try {
        this.d = await api(endpoint, Object.assign({}, this.$store.dash.query(), this.params));
        this.$store.dash.updatedAt = this.d.updated_at;
        if (this.draw) this.$nextTick(() => this.draw());
      } catch (e) {
        this.error = e.message;
      } finally {
        this.loading = false;
      }
    },

    /** Đổi 1 tham số riêng của màn hình rồi tải lại. */
    set(key, value) {
      this.params[key] = value;
      if (key !== 'page') this.params.page = 1;
      this.load();
    },

    goPage(n) {
      if (!this.d || !this.d.table || n < 1 || n > this.d.table.pages || n === this.d.table.page) return;
      this.set('page', n);
    },

    /** Danh sách số trang dạng [1, 2, 3, '…', 9]. */
    pageList() {
      if (!this.d || !this.d.table) return [];
      const cur = this.d.table.page;
      const last = this.d.table.pages;
      const out = [];
      for (let i = 1; i <= last; i++) {
        if (i === 1 || i === last || Math.abs(i - cur) <= 1) out.push(i);
        else if (out[out.length - 1] !== '…') out.push('…');
      }
      return out;
    },

    kpi(key) {
      return (this.d && this.d.kpis && this.d.kpis[key]) || { value: 0, prev: 0, change: null };
    },

    /** Màu badge thay đổi; invert = giảm là tốt (chi phí). */
    changeClass(key, invert = false) {
      const c = this.kpi(key).change;
      if (c === null || c === 0) return 'bg-surface-container text-on-surface-variant';
      const good = invert ? c < 0 : c > 0;
      return good ? 'bg-secondary-container/60 text-on-secondary-container' : 'bg-error-container text-on-error-container';
    },

    changeIcon(key) {
      const c = this.kpi(key).change;
      return c === null || c === 0 ? 'remove' : c > 0 ? 'trending_up' : 'trending_down';
    },

    /** % chiều rộng thanh so với max. */
    bar(value, max) {
      return Math.max(1.5, Math.min(100, max ? (value / max) * 100 : 0)) + '%';
    },
  };

  const out = Object.assign(base, ext);
  delete out.defaults;
  return out;
}
