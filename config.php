<?php
/**
 * HotelMumbai – site settings
 * Edit these values to match your business.
 */

define('SITE_NAME', 'HotelMumbai');
define('SITE_TAGLINE', 'FIND · BOOK · STAY');
define('SITE_URL', ''); // e.g. 'https://mumbaihotelbooking.com' (leave empty for relative links)

define('CONTACT_PHONE', '9819754124');
define('CONTACT_PHONE_DISPLAY', '98197 54124');
define('CONTACT_WHATSAPP', '919819754124'); // country code + number, no "+"
define('CONTACT_EMAIL', 'info@mumbaihotelbooking.com');
define('CONTACT_ADDRESS', 'Andheri East, Mumbai 400093');

// Where booking requests and contact messages are emailed (leave empty to only save to /storage)
define('ADMIN_EMAIL', 'info@mumbaihotelbooking.com');

// Razorpay (optional). When both keys are filled, the booking page opens Razorpay Checkout.
// Get keys from https://dashboard.razorpay.com/app/keys
define('RAZORPAY_KEY_ID', '');
define('RAZORPAY_KEY_SECRET', '');

// Tax shown on booking summary (set 0 if prices already include taxes)
define('TAX_PERCENT', 0);

date_default_timezone_set('Asia/Kolkata');
