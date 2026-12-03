// Định dạng số kiểu Việt Nam cho dashboard.
const nf = new Intl.NumberFormat('vi-VN');

export function num(v) {
  return nf.format(Math.round(Number(v) || 0));
}

/** 142800 → "142.8K", 85400000 → "85.4M". */
export function compact(v) {
  const n = Number(v) || 0;
  const abs = Math.abs(n);
  const trim = (x) => (Math.round(x * 10) / 10).toString();
  if (abs >= 1e9) return trim(n / 1e9) + 'B';
  if (abs >= 1e6) return trim(n / 1e6) + 'M';
  if (abs >= 1e4) return trim(n / 1e3) + 'K';
  return nf.format(Math.round(n));
}

export function money(v) {
  return compact(v) + ' đ';
}

export function pct(v, digits = 1) {
  if (v === null || v === undefined) return '–';
  return Number(v).toFixed(digits) + '%';
}

/** "+4.2%" / "-7.3%" / "–" */
export function change(v) {
  if (v === null || v === undefined) return '–';
  return (v > 0 ? '+' : '') + Number(v).toFixed(1) + '%';
}

/** 2026-12-01 → 01/12/2026 */
export function date(iso) {
  if (!iso) return '';
  const [y, m, d] = String(iso).slice(0, 10).split('-');
  return d + '/' + m + '/' + y;
}

/** Thời điểm UTC "2026-12-02 02:15:00" → "09:15 02/12" giờ máy người xem. */
export function datetime(mysqlUtc) {
  if (!mysqlUtc) return '';
  const d = new Date(String(mysqlUtc).replace(' ', 'T') + 'Z');
  const p = (x) => String(x).padStart(2, '0');
  return p(d.getHours()) + ':' + p(d.getMinutes()) + ' ' + p(d.getDate()) + '/' + p(d.getMonth() + 1);
}

/** 42 → "0:42", 135 → "2:15". */
export function dur(sec) {
  const s = Math.round(Number(sec) || 0);
  return Math.floor(s / 60) + ':' + String(s % 60).padStart(2, '0');
}

/** "2026-12-01 14:30:00" → "14:30 01/12". */
export function local(dt) {
  if (!dt) return '';
  const [d, t] = String(dt).split(' ');
  const [, m, day] = d.split('-');
  return (t ? t.slice(0, 5) + ' ' : '') + day + '/' + m;
}
