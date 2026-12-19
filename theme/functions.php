<?php
/**
 * Solution Studio theme bootstrap.
 *
 * First WP-transfer stage: templates stay mostly static, while assets and
 * project/privacy routes are prepared for later dynamic SCF/ACF work.
 */

if (!defined('ABSPATH')) {
    exit;
}

function solution_studio_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support(
        'html5',
        array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script')
    );
}
add_action('after_setup_theme', 'solution_studio_setup');

function solution_studio_asset_version(string $relative_path): string
{
    $path = get_template_directory() . '/' . ltrim($relative_path, '/');

    return file_exists($path) ? (string) filemtime($path) : wp_get_theme()->get('Version');
}

function solution_studio_image_uri(string $relative_path): string
{
    return get_template_directory_uri() . '/assets/images/' . ltrim($relative_path, '/');
}

function solution_studio_contact_email(): string
{
    return 'hello@example.com';
}

function solution_studio_current_language_slug(): string
{
    $route_lang = function_exists('get_query_var') ? (string) get_query_var('solution_studio_privacy_lang') : '';

    if ($route_lang !== '') {
        return solution_studio_normalize_language_slug($route_lang) ?: 'ru';
    }

    $lang = function_exists('pll_current_language') ? (string) pll_current_language('slug') : '';

    return solution_studio_normalize_language_slug($lang) ?: 'ru';
}

function solution_studio_current_language_raw(): string
{
    $route_lang = function_exists('get_query_var') ? (string) get_query_var('solution_studio_privacy_lang') : '';

    if ($route_lang !== '') {
        return solution_studio_normalize_language_slug($route_lang) ?: 'ru';
    }

    $lang = function_exists('pll_current_language') ? (string) pll_current_language('slug') : '';

    return $lang !== '' ? $lang : 'ru';
}

function solution_studio_localized_home_url(): string
{
    $lang = solution_studio_current_language_raw();

    if (function_exists('pll_home_url')) {
        return trailingslashit(pll_home_url($lang));
    }

    return trailingslashit(home_url('/'));
}

function solution_studio_localized_privacy_url(): string
{
    return trailingslashit(solution_studio_localized_home_url()) . 'privacy/';
}

function solution_studio_normalize_language_slug(string $lang): string
{
    $lang = strtolower(trim($lang));

    if (strpos($lang, '-') !== false || strpos($lang, '_') !== false) {
        $lang = preg_split('/[-_]/', $lang)[0] ?? $lang;
    }

    if ($lang === 'uk') {
        return 'ua';
    }

    return in_array($lang, array('ru', 'ua', 'en'), true) ? $lang : '';
}

function solution_studio_meta_description(): string
{
    $lang = solution_studio_current_language_slug();
    $descriptions = array(
        'ru' => array(
            'home' => 'Павло помогает бизнесу запускать продающие лендинги и автоматизировать процессы через AI, n8n, Make, CRM, Telegram, Google Sheets, API и базы данных.',
            'privacy' => 'Политика конфиденциальности Solution studio: какие данные могут передаваться через формы, прямые каналы связи и как они используются.',
            'not_found' => 'Страница не найдена. Вернитесь на главную страницу Solution studio или посмотрите портфолио проектов.',
        ),
        'ua' => array(
            'home' => 'Павло допомагає бізнесу запускати лендінги та автоматизувати процеси через AI, n8n, Make, CRM, Telegram, Google Sheets, API і бази даних.',
            'privacy' => 'Політика конфіденційності Solution studio: які дані можуть передаватися через форми, прямі канали зв’язку та як вони використовуються.',
            'not_found' => 'Сторінку не знайдено. Поверніться на головну сторінку Solution studio або перегляньте портфоліо проєктів.',
        ),
        'en' => array(
            'home' => 'Pavlo helps businesses launch landing pages and automate processes with AI, n8n, Make, CRM, Telegram, Google Sheets, API and databases.',
            'privacy' => 'Solution studio Privacy Policy: what data may be shared through forms and direct contact channels, and how it is used.',
            'not_found' => 'Page not found. Return to the Solution studio homepage or view the project portfolio.',
        ),
    );
    $description_set = $descriptions[$lang] ?? $descriptions['ru'];

    if (is_404()) {
        return $description_set['not_found'];
    }

    if (solution_studio_is_privacy_context()) {
        return $description_set['privacy'];
    }

    if (solution_studio_is_project_singular()) {
        return solution_studio_project_description();
    }

    return $description_set['home'];
}

function solution_studio_404_title(): string
{
    $lang = solution_studio_current_language_slug();
    $titles = array(
        'ru' => '404 - Страница не найдена',
        'ua' => '404 - Сторінку не знайдено',
        'en' => '404 - Page not found',
    );

    return $titles[$lang] ?? $titles['ru'];
}

function solution_studio_privacy_title(): string
{
    $lang = solution_studio_current_language_slug();
    $titles = array(
        'ru' => 'Политика конфиденциальности',
        'ua' => 'Політика конфіденційності',
        'en' => 'Privacy Policy',
    );

    return ($titles[$lang] ?? $titles['ru']) . ' | ' . (get_bloginfo('name') ?: 'Solution Studio');
}

function solution_studio_is_project_singular(): bool
{
    return is_singular('project');
}

function solution_studio_project_title(int $post_id = 0): string
{
    $post_id = $post_id ?: get_the_ID();
    $title = $post_id ? get_the_title($post_id) : '';
    $site_name = get_bloginfo('name') ?: 'Solution Studio';

    return trim($title . ' | Portfolio | ' . $site_name);
}

function solution_studio_clean_excerpt(string $text, int $limit = 155): string
{
    $text = trim((string) preg_replace('/\s+/u', ' ', wp_strip_all_tags(strip_shortcodes($text))));

    if ($text === '') {
        return '';
    }

    if (function_exists('mb_strlen') && function_exists('mb_substr')) {
        if (mb_strlen($text, 'UTF-8') <= $limit) {
            return $text;
        }

        $trimmed = rtrim(mb_substr($text, 0, $limit, 'UTF-8'));

        if (function_exists('mb_strrpos')) {
            $last_space = mb_strrpos($trimmed, ' ', 0, 'UTF-8');

            if ($last_space !== false && $last_space > 100) {
                $trimmed = mb_substr($trimmed, 0, $last_space, 'UTF-8');
            }
        }

        return rtrim($trimmed, ' .,;:-') . '...';
    }

    if (strlen($text) <= $limit) {
        return $text;
    }

    $trimmed = rtrim(substr($text, 0, $limit));
    $last_space = strrpos($trimmed, ' ');

    if ($last_space !== false && $last_space > 100) {
        $trimmed = substr($trimmed, 0, $last_space);
    }

    return rtrim($trimmed, ' .,;:-') . '...';
}

function solution_studio_project_description(int $post_id = 0): string
{
    $post_id = $post_id ?: get_the_ID();

    if (!$post_id) {
        return solution_studio_clean_excerpt('Portfolio project | ' . (get_bloginfo('name') ?: 'Solution Studio'));
    }

    $sources = array(
        get_the_excerpt($post_id),
        function_exists('get_field') ? (string) get_field('project_card_summary', $post_id) : '',
        function_exists('get_field') ? (string) get_field('project_about', $post_id) : '',
        function_exists('get_field') ? (string) get_field('project_task', $post_id) : '',
        get_post_field('post_content', $post_id),
    );

    foreach ($sources as $source) {
        $description = solution_studio_clean_excerpt((string) $source);

        if ($description !== '') {
            return $description;
        }
    }

    return solution_studio_clean_excerpt(get_the_title($post_id) . ' | Portfolio | ' . (get_bloginfo('name') ?: 'Solution Studio'));
}

function solution_studio_project_image_url(int $post_id = 0): string
{
    $post_id = $post_id ?: get_the_ID();

    if (!$post_id) {
        return '';
    }

    $featured_image = get_the_post_thumbnail_url($post_id, 'full');

    if ($featured_image) {
        return $featured_image;
    }

    if (function_exists('get_field')) {
        $preview_image = get_field('project_preview_image', $post_id);

        if (is_numeric($preview_image)) {
            return (string) wp_get_attachment_image_url((int) $preview_image, 'full');
        }

        if (is_array($preview_image)) {
            $attachment_id = isset($preview_image['ID']) ? (int) $preview_image['ID'] : (int) ($preview_image['id'] ?? 0);
            $image_url = $preview_image['url'] ?? ($attachment_id ? wp_get_attachment_image_url($attachment_id, 'full') : '');

            return (string) $image_url;
        }

        if (is_string($preview_image)) {
            return $preview_image;
        }
    }

    return '';
}

function solution_studio_has_post_meta_value(int $post_id, array $meta_keys): bool
{
    foreach ($meta_keys as $meta_key) {
        $value = get_post_meta($post_id, $meta_key, true);

        if (is_array($value)) {
            $value = array_filter($value);
        }

        if (!empty($value)) {
            return true;
        }
    }

    return false;
}

function solution_studio_meta_image_url($value): string
{
    if (is_numeric($value)) {
        return (string) wp_get_attachment_image_url((int) $value, 'full');
    }

    if (is_array($value)) {
        $attachment_id = isset($value['ID']) ? (int) $value['ID'] : (int) ($value['id'] ?? 0);
        $image_url = $value['url'] ?? ($attachment_id ? wp_get_attachment_image_url($attachment_id, 'full') : '');

        return (string) $image_url;
    }

    return is_string($value) ? $value : '';
}

function solution_studio_project_manual_social_image_url(int $post_id, string $filter_name): string
{
    $meta_key = $filter_name === 'rank_math/opengraph/twitter/image'
        ? 'rank_math_twitter_image'
        : 'rank_math_facebook_image';
    $image_url = solution_studio_meta_image_url(get_post_meta($post_id, $meta_key, true));

    return $image_url !== '' ? $image_url : '';
}

function solution_studio_social_image(): array
{
    $relative_path = 'assets/images/og-image-1200x630.png';
    $image_path = get_theme_file_path($relative_path);
    $image_size = file_exists($image_path) ? getimagesize($image_path) : false;
    $project_image_url = solution_studio_is_project_singular() ? solution_studio_project_image_url() : '';

    if ($project_image_url !== '') {
        return array(
            'url' => $project_image_url,
            'width' => 1200,
            'height' => 630,
        );
    }

    return array(
        'url' => get_theme_file_uri($relative_path),
        'width' => is_array($image_size) ? (int) $image_size[0] : 1200,
        'height' => is_array($image_size) ? (int) $image_size[1] : 630,
    );
}

function solution_studio_social_url(): string
{
    $canonical_url = function_exists('wp_get_canonical_url') ? wp_get_canonical_url() : '';

    if ($canonical_url) {
        return $canonical_url;
    }

    if (is_singular()) {
        $permalink = get_permalink();

        if ($permalink) {
            return $permalink;
        }
    }

    global $wp;
    $request = isset($wp->request) ? (string) $wp->request : '';

    return $request !== '' ? trailingslashit(home_url($request)) : trailingslashit(home_url('/'));
}

function solution_studio_rank_math_is_active(): bool
{
    return defined('RANK_MATH_VERSION') || class_exists('RankMath');
}

function solution_studio_rank_math_social_image(string $attachment_url = ''): string
{
    if ($attachment_url !== '') {
        return $attachment_url;
    }

    if (solution_studio_is_project_singular()) {
        $post_id = get_the_ID();
        $manual_image_url = $post_id ? solution_studio_project_manual_social_image_url($post_id, current_filter()) : '';

        if ($manual_image_url !== '') {
            return $manual_image_url;
        }

        $project_image_url = solution_studio_project_image_url($post_id);

        if ($project_image_url !== '') {
            return $project_image_url;
        }
    }

    $image = solution_studio_social_image();

    return $image['url'];
}
add_filter('rank_math/opengraph/facebook/image', 'solution_studio_rank_math_social_image');
add_filter('rank_math/opengraph/twitter/image', 'solution_studio_rank_math_social_image');

function solution_studio_rank_math_project_title(string $title): string
{
    if (!solution_studio_is_project_singular()) {
        return $title;
    }

    $post_id = get_the_ID();

    if ($post_id && solution_studio_has_post_meta_value($post_id, array('rank_math_title'))) {
        return $title;
    }

    return solution_studio_project_title($post_id);
}
add_filter('rank_math/frontend/title', 'solution_studio_rank_math_project_title');

function solution_studio_rank_math_project_description(string $description): string
{
    if (!solution_studio_is_project_singular()) {
        return $description;
    }

    $post_id = get_the_ID();

    if ($post_id && solution_studio_has_post_meta_value($post_id, array('rank_math_description'))) {
        return $description;
    }

    return solution_studio_project_description($post_id);
}
add_filter('rank_math/frontend/description', 'solution_studio_rank_math_project_description');

function solution_studio_rank_math_project_og_title(string $title): string
{
    if (!solution_studio_is_project_singular()) {
        return $title;
    }

    $post_id = get_the_ID();
    $social_title_key = current_filter() === 'rank_math/opengraph/twitter/title'
        ? 'rank_math_twitter_title'
        : 'rank_math_facebook_title';

    if (
        $post_id
        && solution_studio_has_post_meta_value($post_id, array($social_title_key, 'rank_math_title'))
    ) {
        return $title;
    }

    return solution_studio_project_title($post_id);
}
add_filter('rank_math/opengraph/facebook/title', 'solution_studio_rank_math_project_og_title');
add_filter('rank_math/opengraph/twitter/title', 'solution_studio_rank_math_project_og_title');

function solution_studio_rank_math_project_og_description(string $description): string
{
    if (!solution_studio_is_project_singular()) {
        return $description;
    }

    $post_id = get_the_ID();
    $social_description_key = current_filter() === 'rank_math/opengraph/twitter/description'
        ? 'rank_math_twitter_description'
        : 'rank_math_facebook_description';

    if (
        $post_id
        && solution_studio_has_post_meta_value(
            $post_id,
            array($social_description_key, 'rank_math_description')
        )
    ) {
        return $description;
    }

    return solution_studio_project_description($post_id);
}
add_filter('rank_math/opengraph/facebook/description', 'solution_studio_rank_math_project_og_description');
add_filter('rank_math/opengraph/twitter/description', 'solution_studio_rank_math_project_og_description');

function solution_studio_rank_math_opengraph_type(string $type): string
{
    if (is_front_page()) {
        return 'website';
    }

    return solution_studio_is_project_singular() ? 'article' : $type;
}
add_filter('rank_math/opengraph/type', 'solution_studio_rank_math_opengraph_type');

function solution_studio_rank_math_twitter_card(string $type): string
{
    return $type !== '' ? $type : 'summary_large_image';
}
add_filter('rank_math/opengraph/twitter_card', 'solution_studio_rank_math_twitter_card');

function solution_studio_render_social_meta(): void
{
    if (is_404()) {
        return;
    }

    if (solution_studio_rank_math_is_active()) {
        return;
    }

    $image = solution_studio_social_image();
    $title = wp_get_document_title() ?: get_bloginfo('name');
    $description = solution_studio_is_project_singular()
        ? solution_studio_project_description()
        : solution_studio_meta_description();
    $url = solution_studio_social_url();
    $type = is_front_page() ? 'website' : 'article';

    echo "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '" />' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($description) . '" />' . "\n";
    echo '<meta property="og:image" content="' . esc_url($image['url']) . '" />' . "\n";
    echo '<meta property="og:image:width" content="' . esc_attr((string) $image['width']) . '" />' . "\n";
    echo '<meta property="og:image:height" content="' . esc_attr((string) $image['height']) . '" />' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '" />' . "\n";
    echo '<meta property="og:type" content="' . esc_attr($type) . '" />' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($title) . '" />' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($description) . '" />' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url($image['url']) . '" />' . "\n";
}
add_action('wp_head', 'solution_studio_render_social_meta', 5);

function solution_studio_render_hero_resource_hints(): void
{
    if (!is_front_page()) {
        return;
    }

    $mobile_hero = solution_studio_image_uri('optimized/personal-photo-hero-mobile.jpg');
    $desktop_hero = solution_studio_image_uri('optimized/personal-photo-hero.jpg');

    echo "\n";
    echo '<link rel="preload" as="image" href="' . esc_url($mobile_hero) . '" type="image/jpeg" media="(max-width: 720px)" fetchpriority="high" />' . "\n";
    echo '<link rel="preload" as="image" href="' . esc_url($desktop_hero) . '" type="image/jpeg" media="(min-width: 721px)" fetchpriority="high" />' . "\n";
}
add_action('wp_head', 'solution_studio_render_hero_resource_hints', 6);

function solution_studio_render_project_schema(): void
{
    if (!solution_studio_is_project_singular()) {
        return;
    }

    $post_id = get_the_ID();

    if (!$post_id) {
        return;
    }

    $project_url = get_permalink($post_id);
    $image_url = solution_studio_project_image_url($post_id);
    $site_name = get_bloginfo('name') ?: 'Solution Studio';
    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'CreativeWork',
        'name' => get_the_title($post_id),
        'headline' => get_the_title($post_id),
        'description' => solution_studio_project_description($post_id),
        'url' => $project_url,
        'inLanguage' => solution_studio_current_language_raw(),
        'creator' => array(
            '@type' => 'Organization',
            'name' => $site_name,
            'url' => home_url('/'),
        ),
        'mainEntityOfPage' => array(
            '@type' => 'WebPage',
            '@id' => $project_url,
        ),
    );

    if ($image_url !== '') {
        $schema['image'] = $image_url;
    }

    echo "\n" . '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}
add_action('wp_head', 'solution_studio_render_project_schema', 25);

function solution_studio_document_title_parts(array $title_parts): array
{
    if (is_404()) {
        $title_parts['title'] = solution_studio_404_title();
    }

    if (solution_studio_is_privacy_context()) {
        $title_parts['title'] = solution_studio_privacy_title();
        unset($title_parts['site']);
    }

    if (solution_studio_is_project_singular()) {
        $title_parts['title'] = solution_studio_project_title();
        unset($title_parts['site']);
    }

    return $title_parts;
}
add_filter('document_title_parts', 'solution_studio_document_title_parts');

function solution_studio_render_privacy_canonical(): void
{
    if (!get_query_var('solution_studio_privacy_page')) {
        return;
    }

    if (solution_studio_rank_math_is_active()) {
        return;
    }

    echo '<link rel="canonical" href="' . esc_url(solution_studio_localized_privacy_url()) . '" />' . "\n";
}
add_action('wp_head', 'solution_studio_render_privacy_canonical', 6);

function solution_studio_rank_math_privacy_title(string $title): string
{
    return solution_studio_is_privacy_context() ? solution_studio_privacy_title() : $title;
}
add_filter('rank_math/frontend/title', 'solution_studio_rank_math_privacy_title');

function solution_studio_rank_math_404_title(string $title): string
{
    return is_404() ? solution_studio_404_title() . ' - ' . get_bloginfo('name') : $title;
}
add_filter('rank_math/frontend/title', 'solution_studio_rank_math_404_title');

function solution_studio_disable_404_rank_math_canonical($canonical)
{
    if (is_404()) {
        return false;
    }

    if (is_front_page()) {
        return solution_studio_localized_home_url();
    }

    if (solution_studio_is_privacy_context()) {
        return solution_studio_localized_privacy_url();
    }

    if (is_singular()) {
        $permalink = get_permalink();

        if ($permalink) {
            return $permalink;
        }
    }

    return $canonical;
}
add_filter('rank_math/frontend/canonical', 'solution_studio_disable_404_rank_math_canonical');

function solution_studio_exclude_default_posts_from_sitemap($exclude, $post_type): bool
{
    return (string) $post_type === 'post' ? true : (bool) $exclude;
}
add_filter('rank_math/sitemap/exclude_post_type', 'solution_studio_exclude_default_posts_from_sitemap', 10, 2);

function solution_studio_privacy_sitemap_lastmod(): string
{
    $privacy_template = get_template_directory() . '/page-privacy.php';
    $timestamp = file_exists($privacy_template) ? (int) filemtime($privacy_template) : time();

    return gmdate('c', $timestamp);
}

function solution_studio_privacy_sitemap_url_for_language(string $lang): string
{
    if (function_exists('pll_home_url')) {
        return trailingslashit(pll_home_url($lang)) . 'privacy/';
    }

    if ($lang === 'en' || $lang === 'ua') {
        return trailingslashit(home_url('/' . $lang . '/')) . 'privacy/';
    }

    return trailingslashit(home_url('/privacy/'));
}

function solution_studio_add_privacy_urls_to_page_sitemap($content): string
{
    $lastmod = solution_studio_privacy_sitemap_lastmod();
    $languages = array('ru', 'en', 'ua');
    $entries = '';

    foreach ($languages as $lang) {
        $entries .= "\n\t<url>\n";
        $entries .= "\t\t<loc>" . esc_url(solution_studio_privacy_sitemap_url_for_language($lang)) . "</loc>\n";
        $entries .= "\t\t<lastmod>" . esc_html($lastmod) . "</lastmod>\n";
        $entries .= "\t</url>";
    }

    return (string) $content . $entries;
}
add_filter('rank_math/sitemap/page_content', 'solution_studio_add_privacy_urls_to_page_sitemap');

function solution_studio_register_project_post_type(): void
{
    register_post_type(
        'project',
        array(
            'labels' => array(
                'name' => 'Portfolio / Projects',
                'singular_name' => 'Project',
                'menu_name' => 'Portfolio',
                'add_new_item' => 'Add New Project',
                'edit_item' => 'Edit Project',
                'new_item' => 'New Project',
                'view_item' => 'View Project',
                'search_items' => 'Search Projects',
                'not_found' => 'No projects found',
                'not_found_in_trash' => 'No projects found in Trash',
            ),
            'public' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'show_in_rest' => true,
            'has_archive' => false,
            'rewrite' => array(
                'slug' => 'portfolio',
                'with_front' => false,
            ),
            'menu_icon' => 'dashicons-portfolio',
            'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'),
        )
    );
}
add_action('init', 'solution_studio_register_project_post_type');

function solution_studio_allow_project_translation_shared_slug(
    string $slug,
    int $post_id,
    string $post_status,
    string $post_type,
    int $post_parent,
    string $original_slug
): string {
    unset($post_status, $post_parent);

    if ($post_type !== 'project' || $original_slug === '') {
        return $slug;
    }

    if (!function_exists('pll_get_post_language') || !function_exists('pll_get_post_translations')) {
        return $slug;
    }

    $current_lang = solution_studio_normalize_language_slug((string) pll_get_post_language($post_id, 'slug'));

    if ($current_lang === '') {
        return $slug;
    }

    $translation_ids = array_map('intval', pll_get_post_translations($post_id));

    if (empty($translation_ids)) {
        return $slug;
    }

    global $wpdb;

    $conflict_ids = $wpdb->get_col(
        $wpdb->prepare(
            "SELECT ID FROM {$wpdb->posts} WHERE post_name = %s AND post_type = %s AND ID != %d",
            $original_slug,
            'project',
            $post_id
        )
    );

    if (empty($conflict_ids)) {
        return $slug;
    }

    foreach ($conflict_ids as $conflict_id) {
        $conflict_id = (int) $conflict_id;
        $conflict_lang = solution_studio_normalize_language_slug(
            (string) pll_get_post_language($conflict_id, 'slug')
        );

        if (!in_array($conflict_id, $translation_ids, true) || $conflict_lang === '' || $conflict_lang === $current_lang) {
            return $slug;
        }
    }

    return $original_slug;
}
add_filter('wp_unique_post_slug', 'solution_studio_allow_project_translation_shared_slug', 10, 6);

function solution_studio_register_static_routes(): void
{
    add_rewrite_rule('^project/?$', 'index.php?solution_studio_project_page=1', 'top');
    add_rewrite_rule('^legacy-project/?$', 'index.php?solution_studio_project_page=1', 'top');
    add_rewrite_rule(
        '^(en|ua|uk)/privacy/?$',
        'index.php?solution_studio_privacy_page=1&solution_studio_privacy_lang=$matches[1]',
        'top'
    );
    add_rewrite_rule('^privacy/?$', 'index.php?solution_studio_privacy_page=1', 'top');
}
add_action('init', 'solution_studio_register_static_routes');

function solution_studio_query_vars(array $vars): array
{
    $vars[] = 'solution_studio_project_page';
    $vars[] = 'solution_studio_privacy_page';
    $vars[] = 'solution_studio_privacy_lang';

    return $vars;
}
add_filter('query_vars', 'solution_studio_query_vars');

function solution_studio_prepare_static_routes(): void
{
    $is_project_route = (bool) get_query_var('solution_studio_project_page');
    $is_privacy_route = (bool) get_query_var('solution_studio_privacy_page');

    if (!$is_project_route && !$is_privacy_route) {
        return;
    }

    $template = $is_project_route
        ? get_template_directory() . '/template-project.php'
        : get_template_directory() . '/page-privacy.php';

    if (!file_exists($template)) {
        return;
    }

    global $wp_query;

    if ($wp_query instanceof WP_Query) {
        $wp_query->is_404 = false;
    }

    status_header(200);
}
add_action('wp', 'solution_studio_prepare_static_routes');

function solution_studio_template_include(string $template): string
{
    if (get_query_var('solution_studio_project_page')) {
        return get_template_directory() . '/template-project.php';
    }

    if (get_query_var('solution_studio_privacy_page')) {
        return get_template_directory() . '/page-privacy.php';
    }

    return $template;
}
add_filter('template_include', 'solution_studio_template_include');

function solution_studio_flush_rewrites(): void
{
    solution_studio_register_project_post_type();
    solution_studio_register_static_routes();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'solution_studio_flush_rewrites');

function solution_studio_is_project_context(): bool
{
    return (bool) get_query_var('solution_studio_project_page')
        || is_page_template('template-project.php');
}

function solution_studio_is_privacy_context(): bool
{
    return (bool) get_query_var('solution_studio_privacy_page')
        || is_page_template('page-privacy.php')
        || is_page('privacy');
}

function solution_studio_enqueue_assets(): void
{
    wp_enqueue_style(
        'solution-studio-main',
        get_template_directory_uri() . '/assets/css/styles.css',
        array(),
        solution_studio_asset_version('assets/css/styles.css')
    );

    wp_enqueue_script(
        'solution-studio-main',
        get_template_directory_uri() . '/assets/js/script.js',
        array(),
        solution_studio_asset_version('assets/js/script.js'),
        true
    );

    $config = array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'assetsUrl' => trailingslashit(get_template_directory_uri() . '/assets/images'),
        'contactNonce' => wp_create_nonce('solution_studio_contact_form'),
        'homeUrl' => solution_studio_localized_home_url(),
        'projectUrl' => home_url('/project/'),
        'privacyUrl' => solution_studio_localized_privacy_url(),
    );

    wp_add_inline_script(
        'solution-studio-main',
        'window.solutionStudioTheme = ' . wp_json_encode($config) . ';',
        'before'
    );
}
add_action('wp_enqueue_scripts', 'solution_studio_enqueue_assets');

function solution_studio_disable_unused_core_frontend_assets(): void
{
    if (is_admin()) {
        return;
    }

    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('admin_print_styles', 'print_emoji_styles');
    add_filter('emoji_svg_url', '__return_false');
}
add_action('init', 'solution_studio_disable_unused_core_frontend_assets');

function solution_studio_has_contact_form_7_shortcode(): bool
{
    if (!is_singular()) {
        return false;
    }

    $post = get_post();

    return $post instanceof WP_Post && has_shortcode($post->post_content, 'contact-form-7');
}

function solution_studio_dequeue_unused_plugin_assets(): void
{
    if (!solution_studio_has_contact_form_7_shortcode()) {
        wp_dequeue_style('contact-form-7');
        wp_dequeue_script('contact-form-7');
        wp_dequeue_script('swv');
    }

    if (!is_admin()) {
        wp_dequeue_style('wp-block-library');
        wp_dequeue_style('classic-theme-styles');
        wp_dequeue_style('global-styles');
    }
}
add_action('wp_enqueue_scripts', 'solution_studio_dequeue_unused_plugin_assets', 100);

function solution_studio_contact_response_messages(): array
{
    $posted_lang = isset($_POST['form-lang']) ? sanitize_text_field((string) wp_unslash($_POST['form-lang'])) : '';
    $lang = solution_studio_normalize_language_slug($posted_lang) ?: solution_studio_current_language_slug();
    $messages = array(
        'ru' => array(
            'success' => 'Спасибо! Ваша заявка отправлена. Скоро я свяжусь с вами.',
            'error' => 'Не удалось отправить заявку. Напишите мне напрямую в Telegram, WhatsApp или на email.',
            'validation' => 'Заполните имя, контакт, тип задачи и подтвердите согласие с политикой конфиденциальности.',
        ),
        'ua' => array(
            'success' => 'Дякую! Вашу заявку надіслано. Я скоро зв’яжуся з вами.',
            'error' => 'Не вдалося надіслати заявку. Напишіть мені напряму в Telegram, WhatsApp або на email.',
            'validation' => 'Заповніть ім’я, контакт, тип задачі та підтвердьте згоду з політикою конфіденційності.',
        ),
        'en' => array(
            'success' => 'Thank you! Your request has been sent. I’ll contact you soon.',
            'error' => 'The request could not be sent. Message me directly on Telegram, WhatsApp or by email.',
            'validation' => 'Please fill in your name, contact, task type and confirm the Privacy Policy consent.',
        ),
    );

    return $messages[$lang] ?? $messages['ru'];
}

function solution_studio_sanitize_contact_value(string $field_name): string
{
    $value = isset($_POST[$field_name]) ? wp_unslash($_POST[$field_name]) : '';

    return sanitize_text_field((string) $value);
}

function solution_studio_handle_contact_form(): void
{
    $messages = solution_studio_contact_response_messages();

    if (
        !isset($_POST['nonce'])
        || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'solution_studio_contact_form')
    ) {
        wp_send_json_error(array('message' => $messages['error']), 403);
    }

    $name = solution_studio_sanitize_contact_value('your-name');
    $contact = solution_studio_sanitize_contact_value('your-contact');
    $service = solution_studio_sanitize_contact_value('your-service');
    $message = isset($_POST['your-message'])
        ? sanitize_textarea_field((string) wp_unslash($_POST['your-message']))
        : '';
    $privacy_consent = isset($_POST['privacy-consent']);

    if ($name === '' || $contact === '' || $service === '' || !$privacy_consent) {
        wp_send_json_error(array('message' => $messages['validation']), 422);
    }

    $posted_lang = isset($_POST['form-lang']) ? sanitize_text_field((string) wp_unslash($_POST['form-lang'])) : '';
    $lang = solution_studio_normalize_language_slug($posted_lang) ?: solution_studio_current_language_slug();
    $service_label_sets = array(
        'ru' => array(
            'landing' => 'Лендинг',
            'automation' => 'Автоматизация',
            'integration' => 'Интеграция сервисов',
            'consultation' => 'Консультация',
            'other' => 'Другое',
        ),
        'ua' => array(
            'landing' => 'Лендінг',
            'automation' => 'Автоматизація',
            'integration' => 'Інтеграція сервісів',
            'consultation' => 'Консультація',
            'other' => 'Інше',
        ),
        'en' => array(
            'landing' => 'Landing',
            'automation' => 'Automation',
            'integration' => 'Service integration',
            'consultation' => 'Consultation',
            'other' => 'Other',
        ),
    );
    $service_labels = $service_label_sets[$lang] ?? $service_label_sets['ru'];
    $service_label = $service_labels[$service] ?? $service;
    $page_url = isset($_POST['page-url']) ? esc_url_raw((string) wp_unslash($_POST['page-url'])) : '';
    $form_type = solution_studio_sanitize_contact_value('form-type');
    $subject = sprintf('Новая заявка с сайта Solution Studio: %s', $service_label);
    $body = implode(
        "\n",
        array(
            'Имя: ' . $name,
            'Контакт: ' . $contact,
            'Услуга: ' . $service_label,
            '',
            'Сообщение:',
            $message !== '' ? $message : '—',
            '',
            'Форма: ' . ($form_type !== '' ? $form_type : 'contact'),
            'Страница: ' . ($page_url !== '' ? $page_url : home_url('/')),
            'Согласие с Privacy Policy: да',
        )
    );
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'From: Solution Studio <' . solution_studio_contact_email() . '>',
    );

    $sent = wp_mail(solution_studio_contact_email(), $subject, $body, $headers);

    if (!$sent) {
        wp_send_json_error(array('message' => $messages['error']), 500);
    }

    wp_send_json_success(array('message' => $messages['success']));
}
add_action('wp_ajax_solution_studio_contact_form', 'solution_studio_handle_contact_form');
add_action('wp_ajax_nopriv_solution_studio_contact_form', 'solution_studio_handle_contact_form');

function solution_studio_body_data_page(): void
{
    if (solution_studio_is_privacy_context()) {
        echo ' data-page="privacy"';
    }
}
