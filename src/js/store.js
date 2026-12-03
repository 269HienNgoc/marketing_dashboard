import { api } from './api.js';
import { config } from './config.js';
import { date as fmtDate, datetime } from './format.js';

const STORAGE_KEY = 'mkt_dash_filters';

const iso = (d) => {
  const p = (x) => String(x).padStart(2, '0');
  return d.getFullYear() + '-' + p(d.getMonth() + 1) + '-' + p(d.getDate());
};

const PRESETS = [
  { key: 'today', label: 'Hôm nay' },
  { key: '7d', label: '7 ngày qua' },
  { key: '30d', label: '30 ngày qua' },
  { key: 'this_month', label: 'Tháng hiện tại' },
  { key: 'last_month', label: 'Tháng trước' },
  { key: 'custom', label: 'Tuỳ chỉnh' },
];

function rangeFor(key) {
  const now = new Date();
  const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
  const minus = (n) => new Date(today.getFullYear(), today.getMonth(), today.getDate() - n);
  switch (key) {
    case 'today': return [today, today];
    case '7d': return [minus(6), today];
    case '30d': return [minus(29), today];
    case 'last_month': return [new Date(today.getFullYear(), today.getMonth() - 1, 1), new Date(today.getFullYear(), today.getMonth(), 0)];
    case 'this_month':
    default: return [new Date(today.getFullYear(), today.getMonth(), 1), today];
  }
}

/**
 * Store dùng chung: thương hiệu đang chọn + kỳ báo cáo.
 * Mỗi lần đổi bộ lọc phát sự kiện window "mkt:filters" để màn hình tải lại dữ liệu.
 */
export function dashStore() {
  return {
    brands: [],
    brand: 'all',
    preset: 'this_month',
    from: '',
    to: '',
    updatedAt: null,
    presets: PRESETS,
    isManager: !!config.isManager,

    init() {
      try {
        const saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
        if (saved.brand) this.brand = saved.brand;
        if (saved.preset) this.preset = saved.preset;
        if (saved.preset === 'custom' && saved.from && saved.to) {
          this.from = saved.from;
          this.to = saved.to;
        }
      } catch (e) { /* ignore */ }
      if (this.preset !== 'custom' || !this.from) this.applyPreset(this.preset);
      this.loadBrands();
    },

    async loadBrands() {
      if (!config.pluginOk) return;
      try {
        this.brands = await api('brands');
        if (this.brand !== 'all' && !this.brands.some((b) => String(b.id) === this.brand)) {
          this.brand = 'all';
          this.changed();
        }
      } catch (e) {
        this.brands = [];
      }
    },

    applyPreset(key) {
      const [f, t] = rangeFor(key);
      this.from = iso(f);
      this.to = iso(t);
    },

    setPreset(key) {
      this.preset = key;
      if (key !== 'custom') {
        this.applyPreset(key);
        this.changed();
      }
    },

    setCustom(from, to) {
      if (!from || !to) return;
      if (from > to) [from, to] = [to, from];
      this.preset = 'custom';
      this.from = from;
      this.to = to;
      this.changed();
    },

    setBrand(id) {
      this.brand = id;
      this.changed();
    },

    changed() {
      localStorage.setItem(STORAGE_KEY, JSON.stringify({ brand: this.brand, preset: this.preset, from: this.from, to: this.to }));
      window.dispatchEvent(new CustomEvent('mkt:filters'));
    },

    query() {
      return { brand: this.brand, from: this.from, to: this.to };
    },

    brandLabel() {
      if (this.brand === 'all') return 'Tất cả thương hiệu';
      const b = this.brands.find((x) => String(x.id) === this.brand);
      return b ? b.name : '…';
    },

    presetLabel() {
      const p = PRESETS.find((x) => x.key === this.preset);
      return p ? p.label : '';
    },

    rangeLabel() {
      return this.from === this.to ? fmtDate(this.from) : fmtDate(this.from) + ' - ' + fmtDate(this.to);
    },

    syncLabel() {
      if (!config.pluginOk) return 'Chưa kết nối dữ liệu';
      return this.updatedAt ? 'Đồng bộ lúc ' + datetime(this.updatedAt) : 'Chưa có lần đồng bộ';
    },
  };
}
