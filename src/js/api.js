import { config } from './config.js';

/**
 * Gọi REST mkd/v1. Ném Error (có .status) khi lỗi.
 */
export async function api(path, params = {}) {
  const url = new URL(config.restUrl + path.replace(/^\//, ''), window.location.origin);
  Object.entries(params).forEach(([k, v]) => {
    if (v !== undefined && v !== null && v !== '') url.searchParams.set(k, v);
  });
  const res = await fetch(url, {
    credentials: 'same-origin',
    headers: { 'X-WP-Nonce': config.nonce, Accept: 'application/json' },
  });
  let body = null;
  try { body = await res.json(); } catch (e) { /* ignore */ }
  if (!res.ok) {
    const err = new Error((body && body.message) || ('Lỗi ' + res.status));
    err.status = res.status;
    throw err;
  }
  return body;
}
