# marketingtheme: Dashboard Quản trị Social Media

> File này là bộ nhớ dự án cho Claude Code. **Đọc file này trước khi làm việc** và **cập nhật nó sau mỗi giai đoạn**.
> Trạng thái: ✅ đã làm · 🚧 đang làm · ⏳ dự kiến (chưa có code)

## 0. Trạng thái hiện tại (cập nhật 2026-12-02)
- **Đang tạm dừng, chờ duyệt giao diện.** Người dùng sẽ xem 8 màn hình dashboard (dữ liệu demo) và trang wp-admin, rồi quay lại góp ý hoặc giao bước tiếp theo.
- Đã xong giai đoạn 0–4 (xem mục 8). Dashboard: `http://marketing.test/dashboard/`. Cấu hình: wp-admin › Marketing Dashboard.
- **Chưa có thông tin kết nối thật** (Facebook/Meta, Pancake…). Bảng `mkd_connections` đang trống; cả 4 thương hiệu vẫn là demo.
- **Khi quay lại, làm theo thứ tự:**
  1. Hỏi người dùng góp ý về giao diện và sửa trước (so với ảnh Stitch trong `design/stitch/*.jpg`).
  2. Nếu đã có token: làm giai đoạn 5 (sync thật), bắt đầu với connector có token, thử bằng dữ liệu thật.
  3. Nếu chưa có token: làm giai đoạn 6 (xuất Excel/PDF) hoặc cắt gọn font Material Symbols (mục 9).
- Khi người dùng yêu cầu **đóng gói theme / phát hành bản mới**: làm ngay theo mục 12, không hỏi lại.
- Cách kiểm tra giao diện không cần Chrome: xem mục 2 (Playwright + Edge + cookie sinh bằng PHP). Với wp-admin cần thêm cookie `AUTH_COOKIE` (path lấy từ `ADMIN_COOKIE_PATH`, không viết cứng `/wp-admin`; xem mục 11).

## 1. Tổng quan
Dashboard báo cáo marketing đa kênh (Facebook/Meta, Meta Ads, Pancake…) cho **nhiều thương hiệu** (vd. Nha khoa Đăng Lưu, RHMSG Medical Group), dựng trên WordPress từ bộ thiết kế Google Stitch.

- **Front-end** `/dashboard/*`: người có quyền xem báo cáo của các thương hiệu được gán cho mình.
- **wp-admin**: Administrator ("Superadmin"; site **không phải multisite**) cấu hình API Facebook/Meta, Pancake và các bên thứ 3 khác.

### Quyết định đã chốt (2026-12-01)
| Vấn đề | Quyết định |
|---|---|
| Kiến trúc | **Theme `marketingtheme` chỉ lo giao diện**; **plugin `mkt-dashboard` lo API, đồng bộ, DB, REST**. Đổi theme không mất dữ liệu hay cấu hình. |
| Quyền xem | Role riêng `mkd_viewer`; Admin gán thương hiệu cho từng user |
| Phạm vi | Nhiều thương hiệu, có bộ chọn thương hiệu trên dashboard |
| Vị trí dashboard | Front-end (không nằm trong wp-admin) |

## 2. Môi trường
- WordPress 7.1.5 · PHP 8.4 · Node 25 / npm 11 · Laragon (Windows) · **không có WP-CLI**
- Đường dẫn site: `D:\laragon\www\marketing\`. URL local: `http://marketing.test/`
- WordPress đã cài (2026-12-02), permalink `/%postname%/`, theme `marketingtheme` và plugin `mkt-dashboard` đang bật.
- Kiểm tra giao diện không cần Chrome: dùng Playwright (`playwright-core`, `channel: "msedge"`) trong thư mục scratchpad, kèm cookie `logged_in` sinh bằng PHP (`wp_generate_auth_cookie`). URL đăng nhập/admin và cookie path cũng lấy bằng PHP (`wp_login_url()`, `admin_url()`, `COOKIEPATH`, `ADMIN_COOKIE_PATH`) vì Hide My WP có thể đổi (mục 11). Script PHP chạy CLI phải đặt `$_SERVER["HTTP_HOST"]` và `$_SERVER["REQUEST_SCHEME"]`, vì wp-config.php đọc 2 biến này.
- **Hide My WP** đã cài (`wp-content/plugins/hide-my-wp`, ghi nhận 2026-12-03): URL đăng nhập `/dang-nhap`; `/wp-login.php` vẫn trả 200 ("Hide old paths" chưa bật). Quy tắc tương thích: mục 11.
- Table prefix: `wp_`. `WP_DEBUG`: false (nên bật khi phát triển)
- Thư mục này **không phải git repo**

## 3. Cấu trúc thư mục theme (✅ giai đoạn 1)
```
marketingtheme/
├── CLAUDE.md               # File này
├── style.css               # Header theme (Theme Name...)
├── functions.php           # Chỉ require các file trong inc/
├── index.php               # Fallback
├── inc/
│   ├── setup.php           # theme supports, menus
│   ├── screens.php         # mkt_screens(): danh sách 8 màn hình (title, icon, có trên bottom-nav mobile?), mkt_dashboard_url(), mkt_entry_url() (khách → trang đăng nhập)
│   ├── assets.php          # Enqueue theo dist/.vite/manifest.json (script module); in <script id="mkt-config"> (restUrl, nonce, screen, isManager)
│   ├── routing.php         # Rewrite /dashboard/ và /dashboard/{screen}/ (query var mkt_screen) → template_include; trang chủ → /dashboard/
│   ├── access.php          # Bắt đăng nhập, kiểm tra cap, ẩn admin bar, chặn mkd_viewer vào wp-admin, login_redirect
│   ├── login.php           # Tuỳ biến wp-login.php: CSS riêng, panel trái, logo, ẩn link thừa, lỗi đăng nhập chung, "quên mật khẩu" không lộ tài khoản, nhãn tiếng Việt cố định (gettext map mkt_login_strings())
│   └── helpers.php         # mkt_logo_html (logo Customizer hoặc ô icon SVG), mkt_icon, mkt_page_head, mkt_refresh_button, mkt_kpi (thẻ KPI), mkt_segmented (tab gắn params; "%k" = key), mkt_section_head, mkt_error_box, mkt_pager, mkt_empty_row
├── templates/dashboard/    # ✅ overview, fanpage, content, video, ads, inbox, team, campaigns · placeholder.php (màn hình chưa có file) · 404.php
├── template-parts/
│   ├── layout/start.php    # <head>, sidebar (brand switcher + nav), header (kỳ báo cáo, user menu), mở <main>
│   ├── layout/end.php      # đóng <main>, bottom nav mobile, wp_footer
│   ├── brand-switcher.php  # dropdown thương hiệu trong sidebar
│   ├── brand-chips.php     # chip chọn thương hiệu đầu màn hình
│   └── period-picker.php   # chọn kỳ: hôm nay, 7/30 ngày, tháng này, tháng trước, tuỳ chỉnh
├── src/
│   ├── css/tokens.css      # @theme: design token lấy từ Stitch (dùng chung)
│   ├── css/app.css         # Tailwind v4 cho dashboard (import tokens.css)
│   ├── css/login.css       # Entry Vite "login" cho wp-login.php: CSS thường (không @layer) để đè login.min.css của WP
│   └── js/
│       ├── main.js         # entry: import CSS/font, đăng ký Alpine store/data, magic $fmt
│       ├── config.js       # đọc #mkt-config
│       ├── api.js          # fetch mkd/v1 kèm X-WP-Nonce
│       ├── store.js        # Alpine.store("dash"): brands, brand, preset, from/to (lưu localStorage); phát event window "mkt:filters"
│       ├── format.js       # num, compact (142.8K), money, pct, change, date, datetime, dur (0:42), local ("14:30 01/12")
│       ├── charts.js       # Chart.js (đăng ký tối thiểu) + lineArea, barLine, groupedBars, doughnut, simpleBars
│       └── screens/
│           ├── base.js     # screen(endpoint, ext): load theo bộ lọc + params riêng, set(), goPage(), pageList(), kpi(), changeClass(), bar(); ext.defaults, ext.draw()
│           └── overview|fanpage|content|video|ads|inbox|team|campaigns.js  # Alpine.data("<tên>Screen")
├── dist/                   # Output của Vite (build, không sửa tay)
├── design/stitch/          # HTML + ảnh chụp tải từ Stitch, CHỈ để tham chiếu, không enqueue
├── package.json · vite.config.js
```

### Stack front-end
- **Tailwind CSS v4** qua `@tailwindcss/vite` (KHÔNG dùng CDN như HTML gốc của Stitch)
- **Alpine.js**: state chung (brand, khoảng ngày), tab, dropdown, menu mobile
- **Chart.js**: các biểu đồ (Stitch chỉ vẽ tĩnh)
- Font/icon tự host: `@fontsource/inter`, `@fontsource/plus-jakarta-sans`, `material-symbols`
- Responsive: mỗi màn hình có bản mobile và desktop trong Stitch → gộp thành **1 template** dùng breakpoint Tailwind

### Lệnh
```
npm install
npm run dev     # Vite dev/watch
npm run build   # Build ra dist/
```

## 4. Plugin `wp-content/plugins/mkt-dashboard/` (✅ khung giai đoạn 1)
```
mkt-dashboard/
├── CLAUDE.md               # Ngắn gọn, trỏ về file này
├── mkt-dashboard.php       # Bootstrap, autoload PSR-4 namespace MKD\, hook kích hoạt
├── composer.json           # PhpSpreadsheet (xuất Excel)
├── uninstall.php           # Xoá role/cap/option; GIỮ bảng trừ khi define MKD_UNINSTALL_DROP_TABLES
└── src/
    ├── Plugin.php          # boot / activate (tạo bảng, role, seed demo, lịch cron) / deactivate
    ├── Db/                 # ✅ ConnectionRepository (save: secret mã hoá, để trống = giữ; settings_for() giải mã; secret_hints() "••••abcd"), Schema (12 bảng, DB_VERSION 1.2.0), BrandRepository, StaffRepository, MetricsRepository (sums, sums_by_brand, latest_sum, daily, upsert), Writer::upsert (INSERT … ON DUPLICATE, hỗ trợ NULL)
    ├── Security/           # ✅ Roles, Access (brand_ids, resolve), Crypto (sodium + wp_salt; đổi salt sẽ làm mất secret)
    ├── Admin/              # ✅ Menu "Marketing Dashboard" (cap mkd_manage): ConnectionsPage (slug mkd-connections: danh sách, form thêm/sửa, Test, Bật/Tắt, Xoá, Cài đặt chung), BrandsPage (mkd-brands: thêm/sửa, "Chuyển sang dữ liệu thật" = BrandRepository::to_real), LogsPage (mkd-logs), Settings (option mkd_settings: graph_version mặc định v26.0), Notice (flash), UserBrands. Handler dùng admin-post.php + nonce (Menu::guard)
    ├── Connectors/         # ✅ ConnectorInterface (id, label, description, fields, test → string|WP_Error, sync), Registry (selectable() ẩn demo), Http::get_json (che token trong lỗi), MetaGraph, MetaPageConnector (meta_page), MetaAdsConnector (meta_ads), PancakeConnector (pancake), DemoConnector. test() đã gọi API thật; sync() của 3 connector thật trả mkd_not_implemented (giai đoạn 5)
    ├── Demo/               # ✅ Seeder (4 brand + 8 nhân sự + 200 ngày; Seeder::reseed() xoá và sinh lại dữ liệu demo), Generator (sinh mọi bảng, deterministic), Catalog (dữ liệu mẫu tiếng Việt), Rng, Labels (nhãn hiển thị: pillar, format, platform, channel, appt; filter mkd_labels)
    ├── Sync/Scheduler.php  # ✅ cron mkd_sync_hourly (hiện chỉ sync brand demo), Scheduler::run() ghi sync_log + flush cache
    ├── Rest/               # ✅ RestController (đăng ký route, resolve_period), Q (helper SQL/kpis/weeks/page), Cache, và 8 endpoint: Overview, Fanpage, Content, Video, Ads, Inbox, Team, Campaign
    └── Export/             # ⏳ Xuất xlsx
```

## 5. Quy ước
- **Prefix**: hàm, option, hook, bảng dùng `mkd_`; class PHP dùng namespace `MKD\\`. Text domain: theme `marketingtheme`, plugin `mkt-dashboard`.
- **Capability**: `mkd_view_dashboard` (xem), `mkd_manage` (cấu hình, chỉ Administrator). Role `mkd_viewer` = `read` + `mkd_view_dashboard`.
- **Thương hiệu của user**: user meta `mkd_brands` (mảng brand id). Administrator xem được tất cả.
- **Bảng DB** (`{prefix}mkd_*`): `brands`, `connections`, `metrics_daily`, `content` (bài viết + video, có cột số liệu: reach, engagement, views, hook_rate, completion_rate, inbox, phones…; `pillar` p1–p4, `format`, `platform`, `staff_id`, `deadline_at`), `campaigns` (+ platform, service, daily_budget), `ad_objects` (adset/ad), `ads_daily` (chỉ số theo ngày từng mẫu QC), `appointments` (+ customer_name, phone_masked, service, branch, staff_id; status pending|confirmed|reminded|visited|no_show|cancelled), `staff` (team content|telesale, monthly_target), `staff_stats` (JSON inbox/phones/appointments/resp_sum/resp_cnt theo ngày), `snapshots` (audience: gender/age/location/heatmap), `sync_log`.
- **Metric trong `metrics_daily`** (source → metric): facebook → `followers_new`, `unfollows`, `followers_total` (lũy kế, đọc bằng latest_sum), `reach`, `reach_organic`, `reach_paid`, `impressions`, `page_visits`, `engagement`, `posts`, `videos`; ads → `ad_spend` (VND), `ad_impressions`, `ad_reach`, `ad_clicks`; pancake → `inbox_{facebook|tiktok|zalo|instagram}`, `phones_{kênh}`, `appointments_{kênh}`, `inbox_total`, `phones`, `appointments`, `visits`. Connector thật phải ghi đúng các tên này.
- **REST** tham số riêng: content `platform`, `tab`; video `format`, `tab`; ads `platform`; inbox `status`; team `staff`, `sla`; campaigns `campaign` (external_id); bảng có `page`, `per_page`.
- **Kỳ báo cáo**: mặc định từ đầu tháng đến hôm nay; kỳ so sánh = cùng số ngày, liền trước (`RestController::resolve_period`). Tối đa 366 ngày.
- **REST** `mkd/v1`: `/brands`, `/overview`, `/page-growth`, `/content`, `/video`, `/ads`, `/inbox`, `/team`, `/campaigns`, `/export`. Tham số chung: `brand`, `from`, `to`. `permission_callback` luôn kiểm tra cap + quyền xem brand. Cache bằng transient, xoá khi sync xong.
- **Thêm bên thứ 3**: tạo class implement `MKD\Connectors\ConnectorInterface` (`id()`, `label()`, `description()`, `fields()`, `test()`, `sync($brand, $settings, $from, $to)`), đăng ký qua filter `mkd_connectors`. Form wp-admin tự sinh từ `fields()` (type text|secret|select|number). Trường `secret` tự mã hoá.
- **Kết nối** (`mkd_connections`): status draft|incomplete|ok|error, is_active, last_tested_at, last_test_message. Đổi thông tin thì status về draft (phải test lại).
- **API bên ngoài (đã xác minh 2026-12-02)**: Meta Graph `https://graph.facebook.com/{v26.0}/…` (token sai → "Invalid OAuth access token data"); Pancake `https://pages.fm/api/public_api/{v1|v2}/pages/{page_id}/conversations?page_access_token=…` (cả v1, v2 đều phản hồi; token sai → "Invalid access_token"). Tài liệu: https://docs.pancake.vn/vi/developers/api-reference
- **Thêm màn hình mới**: thêm slug vào danh sách screen trong `inc/routing.php`, tạo `templates/dashboard/{slug}.php`, thêm mục sidebar, thêm endpoint REST tương ứng trong plugin.
- Bảo mật: nonce cho form/REST, `sanitize_*` khi nhận, `esc_*` khi in; `$wpdb->prepare` cho mọi query.

## 6. Bảo mật thông tin
- **Không** viết cứng API key/token vào code, không commit secret. Secret của connector lưu trong DB **đã mã hoá**, và form chỉ hiện `••••`.
- API key của Stitch MCP nằm trong `~/.claude.json` (cấu hình local), không đưa vào repo.

## 7. Nguồn thiết kế: Google Stitch
- MCP server `stitch` (HTTP) · project **`9807814692207701837`** "Remix of Dashboard Quản Trị Social Media"
- Lấy HTML/ảnh: `mcp__stitch__get_screen({name: "projects/9807814692207701837/screens/<id>"})` → `htmlCode.downloadUrl` / `screenshot.downloadUrl` (tải bằng header `X-Goog-Api-Key`; HTML nằm trong trường JSON `dataString`).

| Template | Màn hình | Mobile screen id | Desktop screen id |
|---|---|---|---|
| `overview` | 1. Tổng quan (Executive Overview) | `fc0d75b18e1947bc8c0ce7fa842c6937` | `e658a1c4e38547688c96ddf1fe47acb5` |
| `fanpage` | 2. Tăng trưởng Fanpage | `92eb16b86edd421d8271c9a4437930c7` | `b5d413a9c0cc438eb1190ec0565486c3` |
| `content` | 3. Hiệu quả Nội dung | `a9e702e75b38485f95968143a849e00c` | `8bacd3923cff4387aa2d3e2c36c79a75` (bản phụ 1280px: `8b81d4bf80f14997ac679d926eb1a2f4`) |
| `video` | 4. Hiệu quả Video | `07247d67c66b420688a2599ba6f86144` | `c929145363f149fabcbea4c6b3803fbb` |
| `ads` | 5. Hiệu quả Quảng cáo | `0d7729e4df1b4fcabb8deb684a5d6233` | `f5d991159aa94c2b8afd55375bc0a27f` |
| `inbox` | 6. Inbox & Đặt hẹn (Pancake) | `deb14327ed29482080a769b0ebfc48f5` | `bd76aecd808c483386f8bff004a5e08f` |
| `team` | 7. Hiệu suất Quản trị viên | `933eb8f1a77e4e52a5e3ef09ea4eafae` | `f19954855e9f440ba49eacaa92ac328e` |
| `campaigns` | Chi tiết Chiến dịch & Lịch hẹn | `4326e21b8fc14df4b085b8119f333301` | `6271b71d0c2c4104b10d32dd02726105` |

### Design token (từ Stitch)
- Màu: primary `#006194` (override `#0284c7`), primary-container `#007bb9`, secondary `#006c49` (override `#10b981`), tertiary `#825100` (override `#f59e0b`), neutral `#0f172a`, background/surface `#faf8ff`, on-surface `#131b2e`, on-surface-variant `#3f4850`, outline `#707881`, outline-variant `#bfc7d2`, error `#ba1a1a`, surface-container `#eaedff` (low `#f2f3ff`, high `#e2e7ff`, highest `#dae2fd`, lowest `#ffffff`). Bộ named colors đầy đủ nằm trong `tailwind.config` của HTML Stitch.
- Font: tiêu đề **Plus Jakarta Sans** (600/700), nội dung và nhãn **Inter** (400–600). Icon: Material Symbols Outlined.
- Typography: display-lg 32/38 (mobile 26/32) 700 · headline-lg 24/30 · headline-md 20/26 · headline-sm 16/22 (600) · body-lg 16/24 · body-md 14/20 · body-sm 12/16 · label-lg 14/20 500 · label-md 12/16 500 · label-sm 11/14 600 · kpi-value 28/34 700
- Spacing: xs .25rem · sm .5rem · md .75rem · lg 1rem · xl 1.5rem · gutter .75rem · margin 1rem. Bo góc 8px. Light mode.

## 8. Lộ trình
- ✅ Giai đoạn 0: Viết CLAUDE.md (file này)
- ✅ 1. Nền tảng: đã kiểm tra trên trình duyệt (2026-12-02). REST: admin 200, khách 401, subscriber 403; viewer chỉ thấy brand được gán, xin brand khác bị 403.
- ✅ 2. Màn hình Tổng quan: đã chạy với dữ liệu demo ở 1440px và 390px, không có lỗi console
- ✅ 3. 7 màn hình còn lại + 7 endpoint (2026-12-02): đã chụp ở 1440px (cả 8 màn) và 390px (ads, campaigns, inbox), không có lỗi console
  - Chưa làm các khối "cảnh báo/đề xuất AI" trong Stitch; nút xuất báo cáo, kịch bản bot, giao KPI để sau
- ✅ 4. wp-admin (2026-12-02): trang Kết nối API, Thương hiệu, Nhật ký đồng bộ, Cài đặt chung. Đã chạy thử trên trình duyệt: lưu, test, sửa (secret không lộ trong HTML), mã hoá trong DB
  - Công ty CHƯA có thông tin kết nối thật; dashboard vẫn chạy dữ liệu demo
- ✅ Trang đăng nhập (2026-12-02): bố cục chia đôi (panel primary bên trái ở ≥1024px, mobile chỉ có form), logo lấy từ Giao diện › Tuỳ biến › Nhận diện site (chưa có thì hiện icon chữ thập; sidebar dashboard cũng dùng logo này). Đã kiểm tra: đăng nhập, lỗi chung (sai user và sai mật khẩu ra cùng một câu), quên mật khẩu với tài khoản không tồn tại → màn hình "đã gửi email", đặt lại mật khẩu, popup interim-login
- ⏳ 5. Đồng bộ thật (chờ token): viết sync() cho MetaPageConnector, MetaAdsConnector, PancakeConnector, ghi đúng tên metric/bảng ở mục 5. Scheduler::run_all() phải đọc mkd_connections (is_active=1, status ok) cho brand không phải demo. Thêm nút "Đồng bộ ngay" ở trang Kết nối API.
- ⏳ 6. Xuất Excel/PDF (nút "Xuất báo cáo" đang disabled), các khối "Cảnh báo/Đề xuất" kiểu AI của Stitch (có thể làm theo luật), rà soát bảo mật và hiệu năng

## 9. Việc tồn đọng
- Font Material Symbols (gói npm `material-symbols`) nặng ~3,5 MB woff2. Cần subset theo các icon dùng thật (pyftsubset hoặc Google Fonts `icon_names=`).
- Nút "Xuất báo cáo" đang bị vô hiệu hoá (giai đoạn 6).

## 10. Kiểm tra
- `npm run build` OK; `php -l` mọi file PHP không lỗi
- `/dashboard/`: khách chưa đăng nhập bị chuyển tới login; không có quyền thì 403; `mkd_viewer` chỉ thấy brand được gán
- REST `mkd/v1/*` khi chưa xác thực trả 401/403
- Sau khi sửa Generator: chạy `MKD\Demo\Seeder::reseed()` (qua script PHP CLI) để sinh lại dữ liệu demo
- So giao diện với ảnh chụp Stitch ở 390px và 1440px
- Rà đường dẫn cứng và test với Hide My WP theo mục 11

## 11. Tương thích Hide My WP (BẮT BUỘC mỗi lần sửa code)
Site dùng plugin bảo mật **Hide My WP**: plugin này đổi hoặc ẩn đường dẫn `wp-admin`, `wp-login.php`, `wp-content/themes|plugins`, `wp-includes`, `wp-json`, `admin-ajax.php`, chặn "đường dẫn cũ", có thể đổi tên class/ID (Text Mapping) và xoá `?ver=`. Nó chỉ viết lại URL trong HTML đầu ra và rewrite rule, nên **mọi URL ghép cứng sẽ hỏng**.

**URL và đường dẫn**
- Không viết cứng `wp-admin`, `wp-login.php`, `wp-content`, `wp-includes`, `wp-json`, `admin-ajax.php`, `xmlrpc.php`, tên thư mục `marketingtheme`/`mkt-dashboard` trong URL (PHP, JS, CSS, HTML). Dùng `home_url()`, `admin_url()`, `wp_login_url()`, `wp_lostpassword_url()`, `wp_logout_url()`, `rest_url()`, `MKT_THEME_URI`, `plugins_url()`, `content_url()`, `includes_url()`.
- Đường dẫn **file hệ thống** (require, filemtime) dùng `ABSPATH`, `MKT_THEME_DIR`, `plugin_dir_path()`. Hide My WP không đổi thư mục thật.
- JS lấy mọi URL từ `#mkt-config` do PHP in ra (`inc/assets.php`); không ghép URL tuyệt đối, không đoán URL mặc định. Vite giữ `base: './'`; CSS `url()` chỉ dùng đường dẫn tương đối.
- Không nhận diện trang bằng `$_SERVER['REQUEST_URI']` hoặc so chuỗi URL. Dùng `$pagenow`, `did_action('login_init')` (xem `mkt_is_login_page()`), `is_admin()`, `wp_doing_ajax()`, `wp_is_json_request()`, query var `mkt_screen`.
- Redirect qua `wp_safe_redirect()` với URL sinh từ hàm WP.
- **Ghost Mode**: Hide My WP lọc `wp_redirect` (`models/Rewrite.php::sanitize_redirect`) và trả 404 khi khách bị đưa tới trang đăng nhập đã đổi tên. Vì vậy mọi redirect của **khách** tới login phải dùng `mkt_guest_redirect()` (`inc/access.php`, gửi `header Location` trực tiếp), không dùng `auth_redirect()`/`wp_safe_redirect()`. Tổng quan nay là `/dashboard/overview/` (không phải `/dashboard/`, vốn khớp đường tắt `/dashboard` của WP nên HMW trả 404 cho khách). Đã kiểm tra 2026-12-04: `/`, `/dashboard/overview/`, `/dashboard/ads/` → 302 tới `/ghost-login`.
- Không đưa khách chưa đăng nhập tới `/dashboard/` (Hide My WP trả 404). Điểm vào cho khách dùng `mkt_entry_url()`; logo ở trang đăng nhập trỏ về `home_url('/')`; đăng xuất dùng `wp_logout_url()` không kèm tham số.
- Lớp `wp-theme-*` trên `<body>` đã bị gỡ (`inc/setup.php`) để không lộ tên theme.

**REST, AJAX, form**
- REST luôn qua `rest_url('mkd/v1/')` + nonce `wp_rest`; `permission_callback` tự kiểm tra đăng nhập, không trông vào Hide My WP.
- Không thêm handler `admin-ajax.php`; dùng REST. Form wp-admin dùng `admin_url('admin-post.php')`.
- Endpoint công khai/webhook (vd. callback Meta/Pancake) phải ghi chú ở đây là cần whitelist trong Hide My WP.

**Trang đăng nhập** (`inc/login.php`, `src/css/login.css`)
- Chỉ tuỳ biến bằng hook chuẩn; không tạo trang login riêng, không đổi action/tên trường của form, không xoá markup gốc, để captcha, giới hạn đăng nhập và 2FA của Hide My WP vẫn chèn được vào `login_form`, `lostpassword_form`, `resetpass_form`.
- CSS login bám class `login`, `wp-login-logo`, `interim-login`, `login-action-*`. Nếu bật Text Mapping thì phải áp dụng cho cả file CSS/JS, hoặc loại trừ các class này.

**Asset và quyền**
- Enqueue qua `wp_enqueue_style`/`wp_enqueue_script_module`, không in `<script>`/`<link>` thủ công. Phá cache dựa vào tên file có hash của Vite, không dựa vào `?ver=`.
- Không coi việc ẩn đường dẫn là bảo mật: mọi handler vẫn kiểm tra cap + nonce.

**Kiểm tra**
- Hide My WP luôn whitelist `127.0.0.1` (máy chủ), nên test từ localhost sẽ thấy site như chưa có plugin. Phải test qua IP LAN của máy: curl `--resolve marketing.test:80:<IP LAN>`, Playwright/Edge `--host-resolver-rules=MAP marketing.test <IP LAN>` (IP lấy bằng `ipconfig`; 2026-12-03 là 192.168.2.186).
- `/dashboard` (không có gì phía sau) là đường tắt sẵn có của WordPress dẫn vào wp-admin, nên Hide My WP trả 404 cho khách chưa đăng nhập (`/dashboard/ads/` không bị).
- Sau mỗi thay đổi liên quan URL/login, chạy:
  `rg -n "wp-admin|wp-login|wp-content|wp-json|wp-includes|admin-ajax" inc templates template-parts src ../../plugins/mkt-dashboard/src`
  Chỉ được còn trong comment, nhãn hiển thị, class CSS của WP, hoặc đường dẫn file (`ABSPATH . 'wp-admin/includes/...'`).
- Script test (PHP CLI/Playwright) lấy URL và cookie path bằng PHP: `wp_login_url()`, `admin_url()`, `ADMIN_COOKIE_PATH`, `COOKIEPATH`, `SITECOOKIEPATH`.
- Khi Hide My WP đã bật "Hide old paths": thử lại đăng nhập, quên mật khẩu, 8 màn dashboard (REST 200, font/icon tải được, không lỗi console), trang wp-admin Marketing Dashboard, đăng xuất. Đổi cấu hình Hide My WP hoặc rewrite rule thì lưu lại Cài đặt › Đường dẫn tĩnh.

**Cấu hình Hide My WP nên dùng**
- Không chặn route `/dashboard/*` (theme tự bắt đăng nhập) và namespace REST `mkd/v1`.
- Ghi các đường dẫn mới (login, admin, REST prefix) vào mục 2 mỗi khi đổi. KHÔNG ghi mật khẩu/secret.

## 12. Đóng gói theme để đưa lên site live (làm ngay khi được yêu cầu, không hỏi lại)
Kết quả: `D:\laragon\www\marketing\wp-content\themes\marketingtheme-<version>.zip` (~4,5 MB), với `<version>` đọc từ dòng `Version:` trong `style.css` (vd. `marketingtheme-0.1.0.zip`). Thư mục gốc BÊN TRONG zip vẫn là `marketingtheme/` (không kèm version). KHÔNG ghi đè và KHÔNG xoá các bản zip cũ: mỗi version một file riêng để người dùng quay lại được khi cần. Nếu `marketingtheme-<version>.zip` đã tồn tại mà code đã đổi, tăng `Version:` trong `style.css` (semver: sửa lỗi nhỏ → patch, tính năng → minor) rồi mới đóng gói; không tự ghi đè file trùng tên. Cài qua wp-admin › Giao diện › Tải lên.
1. `npm run build` trong thư mục theme để `dist/` (có `dist/.vite/manifest.json`) mới nhất.
2. Copy vào thư mục tạm (scratchpad) `pkg/marketingtheme/` chỉ các mục: `style.css`, `functions.php`, `index.php`, `404.php`, `inc/`, `templates/`, `template-parts/`, **`dist/`** (bắt buộc giữ: chứa toàn bộ CSS/JS/font; thiếu là mất giao diện).
3. LOẠI: `node_modules/`, `CLAUDE.md`, `.git/`, `.gitignore`, `design/`, `src/`, `package.json`, `package-lock.json`, `vite.config.js`.
4. Nén bằng .NET `System.IO.Compression.ZipFile` (PowerShell), thư mục gốc trong zip là `marketingtheme/`, entry dùng dấu `/` (không dùng Compress-Archive của PS 5.1 vì ghi `\`; máy không có lệnh `zip`). Cẩn thận đường dẫn scratchpad dạng rút gọn 8.3 (`ITDEV~1`): tính `$base` từ `$root.Parent.FullName`, không dùng `Resolve-Path`, kẻo tên entry bị cắt mất ký tự đầu.
5. Kiểm tra: mọi entry bắt đầu bằng `marketingtheme/`, có `dist/.vite/manifest.json`, không có `node_modules`, `CLAUDE.md`, `design`, `src`, `package*.json`.
6. Nhắc người dùng: plugin `mkt-dashboard` phải cài riêng trên site live; sau khi kích hoạt theme, lưu lại Cài đặt › Đường dẫn tĩnh; kiểm tra lại theo mục 11 nếu site live có Hide My WP.
