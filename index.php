<?php
/**
 * Fallback: site này chỉ phục vụ dashboard, chuyển mọi trang về /dashboard/.
 *
 * @package marketingtheme
 */

mkt_guest_redirect( mkt_entry_url() );
