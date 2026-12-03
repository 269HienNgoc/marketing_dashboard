<?php
/**
 * Fallback: site này chỉ phục vụ dashboard, chuyển mọi trang về /dashboard/.
 *
 * @package marketingtheme
 */

wp_safe_redirect( mkt_entry_url() );
exit;
