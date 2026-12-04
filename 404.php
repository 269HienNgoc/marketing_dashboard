<?php
/**
 * Trang 404 (độc lập, không cần đăng nhập, không phụ thuộc bản build Vite).
 * CSS nội tuyến qua wp_add_inline_style; không URL cứng, không script.
 *
 * @package marketingtheme
 */

defined( 'ABSPATH' ) || exit;

$mkt_home  = mkt_entry_url();
$mkt_guest = ! is_user_logged_in();

wp_register_style( 'mkt-404', false, array(), null );
wp_enqueue_style( 'mkt-404' );
wp_add_inline_style(
	'mkt-404',
	<<<'CSS'
*{box-sizing:border-box;margin:0}
html,body{height:100%}
body.mkt-404{font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;color:#131b2e;background:#faf8ff;display:flex;align-items:center;justify-content:center;padding:24px;overflow-x:hidden;position:relative}
.mkt-404::before,.mkt-404::after{content:"";position:fixed;border-radius:50%;filter:blur(80px);opacity:.45;z-index:0}
.mkt-404::before{width:420px;height:420px;background:#7cc4f0;top:-120px;left:-120px}
.mkt-404::after{width:380px;height:380px;background:#a7f0d2;bottom:-120px;right:-100px}
.mkt-card{position:relative;z-index:1;width:100%;max-width:520px;text-align:center;background:rgba(255,255,255,.85);backdrop-filter:blur(8px);border:1px solid #e2e7ff;border-radius:20px;padding:40px 32px 36px;box-shadow:0 12px 40px rgba(2,132,199,.12)}
.mkt-art{width:100%;max-width:300px;height:auto;margin:0 auto 4px;display:block}
.mkt-art .line{stroke-dasharray:420;stroke-dashoffset:420;animation:mkt-draw 1.6s .2s ease-out forwards}
.mkt-art .dot{opacity:0;animation:mkt-pop .4s 1.5s ease-out forwards;transform-origin:center;transform-box:fill-box}
@keyframes mkt-draw{to{stroke-dashoffset:0}}
@keyframes mkt-pop{from{opacity:0;transform:scale(.2)}to{opacity:1;transform:scale(1)}}
.mkt-code{font-family:"Plus Jakarta Sans",Inter,system-ui,sans-serif;font-weight:800;font-size:clamp(64px,16vw,96px);line-height:1;letter-spacing:-.04em;background:linear-gradient(135deg,#0284c7,#10b981);-webkit-background-clip:text;background-clip:text;color:transparent}
.mkt-card h1{font-family:"Plus Jakarta Sans",Inter,system-ui,sans-serif;font-size:22px;line-height:1.3;font-weight:700;margin-top:8px}
.mkt-card p{margin-top:10px;font-size:15px;line-height:1.6;color:#3f4850}
.mkt-actions{margin-top:28px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
.mkt-btn{display:inline-flex;align-items:center;gap:8px;padding:12px 22px;border-radius:10px;font-size:14px;font-weight:600;text-decoration:none;transition:transform .15s,box-shadow .15s,background .15s}
.mkt-btn-primary{background:#0284c7;color:#fff;box-shadow:0 6px 16px rgba(2,132,199,.3)}
.mkt-btn-primary:hover{background:#006194;transform:translateY(-1px)}
.mkt-btn-ghost{background:#fff;color:#006194;border:1px solid #bfc7d2}
.mkt-btn-ghost:hover{background:#f2f3ff}
.mkt-btn:focus-visible{outline:3px solid #7cc4f0;outline-offset:2px}
.mkt-foot{margin-top:24px;font-size:12px;color:#707881}
@media (prefers-reduced-motion:reduce){.mkt-art .line{animation:none;stroke-dashoffset:0}.mkt-art .dot{animation:none;opacity:1}}
CSS
);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow">
	<?php wp_head(); ?>
</head>
<body class="mkt-404">
<?php wp_body_open(); ?>
<main class="mkt-card" role="main">
	<svg class="mkt-art" viewBox="0 0 300 150" fill="none" aria-hidden="true">
		<g stroke="#dae2fd" stroke-width="1">
			<line x1="10" y1="30" x2="290" y2="30"/><line x1="10" y1="70" x2="290" y2="70"/><line x1="10" y1="110" x2="290" y2="110"/>
		</g>
		<path class="line" d="M12 118 L58 92 L98 104 L142 56 L184 70 L222 34 L262 86 L288 118" stroke="#0284c7" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
		<circle class="dot" cx="262" cy="86" r="7" fill="#fff" stroke="#ba1a1a" stroke-width="3"/>
		<circle class="dot" cx="288" cy="118" r="7" fill="#ba1a1a"/>
	</svg>
	<div class="mkt-code">404</div>
	<h1><?php esc_html_e( 'Trang này không có trong báo cáo', 'marketingtheme' ); ?></h1>
	<p><?php esc_html_e( 'Đường dẫn bạn mở không tồn tại, đã bị di chuyển hoặc bạn không có quyền xem. Hãy quay lại dashboard để tiếp tục.', 'marketingtheme' ); ?></p>
	<div class="mkt-actions">
		<a class="mkt-btn mkt-btn-primary" href="<?php echo esc_url( $mkt_home ); ?>">
			<?php echo esc_html( $mkt_guest ? __( 'Đăng nhập', 'marketingtheme' ) : __( 'Về Tổng quan', 'marketingtheme' ) ); ?>
		</a>
		<a class="mkt-btn mkt-btn-ghost" href="javascript:history.back()"><?php esc_html_e( 'Quay lại', 'marketingtheme' ); ?></a>
	</div>
	<div class="mkt-foot"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></div>
</main>
<?php wp_footer(); ?>
</body>
</html>
