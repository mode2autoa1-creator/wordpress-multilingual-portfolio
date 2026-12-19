
/* Security headers. Content-Security-Policy runs in report-only mode, so it reports violations and blocks nothing. */
add_action('send_headers', static function () {
    $is_privacy = function_exists('solution_studio_is_privacy_context') && solution_studio_is_privacy_context();

    if (headers_sent() || is_admin() || wp_doing_ajax() || is_feed() || is_embed()
        || is_preview() || is_customize_preview() || (defined('REST_REQUEST') && REST_REQUEST)
        || !(is_front_page() || is_singular() || $is_privacy)) {
        return;
    }

    // The first two SHA-256 hashes belong to the exact bodies of ss-consent-default and ss-cc-script (cookie banner mu-plugin).
    // The third one is computed from the ss-email-popup script (email-popup block), so it can never go stale.
    $email_hash = function_exists('solution_studio_v2_email_popup_js')
        ? " 'sha256-" . base64_encode(hash('sha256', solution_studio_v2_email_popup_js(), true)) . "'"
        : '';
    $policy = array(
        "default-src 'self'",
        "base-uri 'self'",
        "object-src 'none'",
        "frame-ancestors 'self'",
        "form-action 'self'",
        "script-src 'self' 'sha256-a2MQoBTdJJZilzwMbPQ3R+Zkq6SHB5pQU8hVLSntI3U=' 'sha256-w5HKzNIDtQW+BXqReE4wJA1iXlkW0hHzKWAQFw7P89M='" . $email_hash . " https://www.googletagmanager.com",
        "style-src 'self' 'unsafe-inline'",
        "font-src 'self'",
        "connect-src 'self' https://www.googletagmanager.com https://*.google-analytics.com https://analytics.google.com",
        "img-src 'self' data: https://www.googletagmanager.com https://*.google-analytics.com",
        "frame-src 'self' https://www.googletagmanager.com",
    );

    $headers = array(
        'X-Content-Type-Options' => 'nosniff',
        'X-Frame-Options' => 'SAMEORIGIN',
        'Referrer-Policy' => 'strict-origin-when-cross-origin',
        'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
        'Content-Security-Policy-Report-Only' => implode('; ', $policy),
    );

    // Short trial period for the current host, no preload and no includeSubDomains.
    if (is_ssl()) {
        $headers['Strict-Transport-Security'] = 'max-age=300';
    }

    $existing = array();
    foreach (headers_list() as $line) {
        $name = explode(':', $line, 2);
        $existing[strtolower(trim($name[0]))] = true;
    }
    foreach ($headers as $name => $value) {
        if (!isset($existing[strtolower($name)])) {
            header($name . ': ' . $value);
        }
    }
}, PHP_INT_MAX);
/* end security headers */
