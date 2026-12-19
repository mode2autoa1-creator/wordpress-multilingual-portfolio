
/* Technical SEO: privacy-page description, hreflang and sitemap entries, brand structured data. */

/**
 * Privacy route (/privacy/, /ua/privacy/, /en/privacy/) is a theme route, not a WP page, so Rank Math has no data for it.
 * 1) meta description, 2) hreflang RU<->UA (EN stays noindex and outside the cluster), 3) EN policy out of the sitemap.
 */
function solution_studio_v2_privacy_description(string $description): string
{
    if (!function_exists('solution_studio_is_privacy_context') || !solution_studio_is_privacy_context()) {
        return $description;
    }

    $lang = function_exists('solution_studio_current_language_slug') ? solution_studio_current_language_slug() : 'ru';
    $texts = array(
        'ru' => 'Политика конфиденциальности Solution Studio. Какие данные могут собираться, как они используются, как работают cookie и аналитика, какие у вас есть права.',
        'ua' => 'Політика конфіденційності Solution Studio. Які дані можуть збиратися, як вони використовуються, як працюють cookie й аналітика, які у вас є права.',
        'en' => 'Solution Studio’s privacy policy covers what data may be collected, how it is used, how cookies and analytics work, and what rights you have.',
    );

    return $texts[$lang] ?? $texts['ru'];
}
add_filter('rank_math/frontend/description', 'solution_studio_v2_privacy_description', 20);

function solution_studio_v2_privacy_hreflang(): void
{
    if (!function_exists('solution_studio_is_privacy_context') || !solution_studio_is_privacy_context()) {
        return;
    }

    if (!function_exists('solution_studio_current_language_slug') || solution_studio_current_language_slug() === 'en') {
        return;
    }

    if (!function_exists('solution_studio_privacy_sitemap_url_for_language')) {
        return;
    }

    $ru = solution_studio_privacy_sitemap_url_for_language('ru');
    $ua = solution_studio_privacy_sitemap_url_for_language('ua');

    echo '<link rel="alternate" href="' . esc_url($ru) . '" hreflang="ru" />' . "\n";
    echo '<link rel="alternate" href="' . esc_url($ua) . '" hreflang="uk" />' . "\n";
    echo '<link rel="alternate" href="' . esc_url($ru) . '" hreflang="x-default" />' . "\n";
}
add_action('wp_head', 'solution_studio_v2_privacy_hreflang', 7);

function solution_studio_v2_privacy_sitemap($content): string
{
    $lastmod = function_exists('solution_studio_privacy_sitemap_lastmod') ? solution_studio_privacy_sitemap_lastmod() : gmdate('c');
    $entries = '';

    foreach (array('ru', 'ua') as $lang) {
        $entries .= "\n\t<url>\n";
        $entries .= "\t\t<loc>" . esc_url(solution_studio_privacy_sitemap_url_for_language($lang)) . "</loc>\n";
        $entries .= "\t\t<lastmod>" . esc_html($lastmod) . "</lastmod>\n";
        $entries .= "\t</url>";
    }

    return (string) $content . $entries;
}

function solution_studio_v2_swap_privacy_sitemap(): void
{
    if (has_filter('rank_math/sitemap/page_content', 'solution_studio_add_privacy_urls_to_page_sitemap')) {
        remove_filter('rank_math/sitemap/page_content', 'solution_studio_add_privacy_urls_to_page_sitemap');
        add_filter('rank_math/sitemap/page_content', 'solution_studio_v2_privacy_sitemap');
    }
}
add_action('init', 'solution_studio_v2_swap_privacy_sitemap', 20);

/**
 * Brand schema: official profiles in sameAs; drop the Article node and the technical author "admin"
 * from the home and the service pages (they describe a storefront, not an article).
 */
function solution_studio_v2_brand_schema($data)
{
    if (!is_array($data)) {
        return $data;
    }

    $profiles = array(
        'https://www.instagram.com/your_handle/',
        'https://t.me/your_handle',
    );
    $is_storefront = is_front_page() || is_page();

    foreach ($data as $key => $node) {
        if (!is_array($node)) {
            continue;
        }

        $types = isset($node['@type']) ? (array) $node['@type'] : array();
        $id = isset($node['@id']) ? (string) $node['@id'] : '';

        if ($is_storefront && in_array('Article', $types, true)) {
            unset($data[$key]);
            continue;
        }

        if ($is_storefront && in_array('Person', $types, true) && strpos($id, '/author/') !== false) {
            unset($data[$key]);
            continue;
        }

        if (substr($id, -8) === '/#person') {
            $existing = isset($node['sameAs']) ? (array) $node['sameAs'] : array();
            $data[$key]['sameAs'] = array_values(array_unique(array_merge($existing, $profiles)));
        }
    }

    return $data;
}
add_filter('rank_math/json_ld', 'solution_studio_v2_brand_schema', 99);

/* end SEO */
