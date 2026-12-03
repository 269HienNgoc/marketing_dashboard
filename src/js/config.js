// Cấu hình do PHP in ra (inc/assets.php → <script id="mkt-config">).
const el = document.getElementById('mkt-config');
// Không đoán đường dẫn REST (Hide My WP có thể đổi prefix wp-json): thiếu cấu hình thì báo lỗi.
if (!el) console.error('[mkt] Thiếu #mkt-config: không xác định được REST URL.');
export const config = el ? JSON.parse(el.textContent) : { restUrl: '', nonce: '', screen: 'overview', pluginOk: false };
