<?php
/**
 * Site header.
 */

if (!defined('ABSPATH')) {
    exit;
}

$normalize_header_lang = static function (string $value): string {
    $value = strtolower(trim($value));

    return $value === 'uk' ? 'ua' : $value;
};

$get_header_request_lang = static function () use ($normalize_header_lang): string {
    $request_uri = isset($_SERVER['REQUEST_URI']) ? (string) wp_unslash($_SERVER['REQUEST_URI']) : '';
    $request_path = trim((string) wp_parse_url($request_uri, PHP_URL_PATH), '/');
    $first_segment = $request_path !== '' ? strtok($request_path, '/') : '';
    $request_lang = $normalize_header_lang((string) $first_segment);

    return in_array($request_lang, array('ru', 'ua', 'en'), true) ? $request_lang : '';
};

$get_header_polylang_lang = static function (string $normalized_lang): string {
    if (!function_exists('pll_languages_list')) {
        return $normalized_lang;
    }

    $languages = pll_languages_list(array('fields' => 'slug'));

    if ($normalized_lang === 'ua' && in_array('uk', $languages, true)) {
        return 'uk';
    }

    return in_array($normalized_lang, $languages, true) ? $normalized_lang : $normalized_lang;
};

$detected_lang = function_exists('pll_current_language') ? (string) pll_current_language('slug') : '';
$request_lang = $get_header_request_lang();
$current_lang_normalized = $request_lang !== '' ? $request_lang : $normalize_header_lang($detected_lang);
$current_lang_normalized = $current_lang_normalized !== '' ? $current_lang_normalized : 'ru';
$current_lang = $get_header_polylang_lang($current_lang_normalized);

$get_current_project_id_for_header = static function (string $target_lang) use ($normalize_header_lang): int {
    $project_id = (int) get_queried_object_id();

    if (!is_singular('project') || !function_exists('pll_get_post_language')) {
        return $project_id ?: (int) get_the_ID();
    }

    global $wp_query;

    if ($wp_query instanceof WP_Query && !empty($wp_query->posts)) {
        foreach ($wp_query->posts as $candidate_post) {
            $candidate_post = $candidate_post instanceof WP_Post ? $candidate_post : get_post($candidate_post);

            if (!$candidate_post) {
                continue;
            }

            $candidate_lang = $normalize_header_lang((string) pll_get_post_language((int) $candidate_post->ID, 'slug'));

            if ($candidate_lang === $target_lang) {
                return (int) $candidate_post->ID;
            }
        }
    }

    return $project_id ?: (int) get_the_ID();
};

$front_page_id = (int) get_option('page_on_front');
$translated_front_page_id = 0;

if (function_exists('pll_get_post') && $front_page_id && $current_lang) {
    $translated_front_page_id = (int) pll_get_post($front_page_id, $current_lang);
}

if ($translated_front_page_id) {
    $home_url = trailingslashit(get_permalink($translated_front_page_id));
} elseif (function_exists('pll_home_url') && $current_lang) {
    $home_url = trailingslashit(pll_home_url($current_lang));
} else {
    $home_url = trailingslashit(home_url('/'));
}

$languages = [];

if (function_exists('pll_the_languages')) {
    $languages = pll_the_languages([
        'raw' => 1,
        'hide_if_empty' => 0,
    ]);
}

if (is_singular('project') && function_exists('pll_languages_list')) {
    $project_id = $get_current_project_id_for_header($current_lang_normalized);
    $project_translations = function_exists('pll_get_post_translations') && $project_id > 0
        ? pll_get_post_translations($project_id)
        : array();
    $project_languages = array();

    foreach (pll_languages_list(array('fields' => 'slug')) as $language_slug) {
        $normalized_language_slug = $normalize_header_lang((string) $language_slug);
        $translation_id = 0;

        if (is_array($project_translations)) {
            if (!empty($project_translations[$language_slug])) {
                $translation_id = (int) $project_translations[$language_slug];
            } elseif (!empty($project_translations[$normalized_language_slug])) {
                $translation_id = (int) $project_translations[$normalized_language_slug];
            } elseif ($normalized_language_slug === 'ua' && !empty($project_translations['uk'])) {
                $translation_id = (int) $project_translations['uk'];
            }
        }

        if ($translation_id <= 0 && $project_id > 0 && function_exists('pll_get_post')) {
            $translation_id = (int) pll_get_post($project_id, (string) $language_slug);
        }

        if (
            $translation_id <= 0
            && $project_id > 0
            && $normalized_language_slug !== (string) $language_slug
            && function_exists('pll_get_post')
        ) {
            $translation_id = (int) pll_get_post($project_id, $normalized_language_slug);
        }

        $project_languages[] = array(
            'slug' => $language_slug,
            'url' => $translation_id > 0 ? get_permalink($translation_id) : pll_home_url((string) $language_slug),
            'current_lang' => $normalized_language_slug === $current_lang_normalized,
        );
    }

    if (!empty($project_languages)) {
        $languages = $project_languages;
    }
}

$language_order = [
    'ru' => 0,
    'uk' => 1,
    'ua' => 1,
    'en' => 2,
];

if (!empty($languages)) {
    usort(
        $languages,
        static function ($first_language, $second_language) use ($language_order) {
            $first_slug = strtolower((string) ($first_language['slug'] ?? ''));
            $second_slug = strtolower((string) ($second_language['slug'] ?? ''));
            $first_order = $language_order[$first_slug] ?? 99;
            $second_order = $language_order[$second_slug] ?? 99;

            if ($first_order === $second_order) {
                return $first_slug <=> $second_slug;
            }

            return $first_order <=> $second_order;
        }
    );
}

$get_lang_label = static function ($slug) {
    if ($slug === 'ru') {
        return 'RU';
    }

    if ($slug === 'en') {
        return 'EN';
    }

    if ($slug === 'uk' || $slug === 'ua') {
        return 'UA';
    }

    return strtoupper($slug);
};

$nav_lang = $current_lang_normalized;
$nav_translations = [
    'ru' => [
        'services' => 'Услуги',
        'portfolio' => 'Портфолио',
        'process' => 'Этапы',
        'about' => 'Обо мне',
        'contacts' => 'Контакты',
        'cta' => 'Обсудить проект',
    ],
    'ua' => [
        'services' => 'Послуги',
        'portfolio' => 'Портфоліо',
        'process' => 'Етапи',
        'about' => 'Про мене',
        'contacts' => 'Контакти',
        'cta' => 'Обговорити проєкт',
    ],
    'en' => [
        'services' => 'Services',
        'portfolio' => 'Portfolio',
        'process' => 'Process',
        'about' => 'About',
        'contacts' => 'Contacts',
        'cta' => 'Discuss project',
    ],
];

$nav_text = $nav_translations[$nav_lang] ?? $nav_translations['ru'];
?>
<!doctype html>
<html <?php language_attributes(); ?>>
  <head>
    <!-- Google Tag Manager -->
    <script>
      (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
      new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
      j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
      'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
      })(window,document,'script','dataLayer','GTM-XXXXXXX');
    </script>
    <!-- End Google Tag Manager -->
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <?php if (!function_exists('solution_studio_rank_math_is_active') || !solution_studio_rank_math_is_active()) : ?>
      <meta name="description" content="<?php echo esc_attr(solution_studio_meta_description()); ?>" />
    <?php endif; ?>
    <meta name="theme-color" content="#F7F5EF" />
    <?php wp_head(); ?>
  </head>
  <body <?php body_class(); ?><?php solution_studio_body_data_page(); ?>>
    <!-- Google Tag Manager (noscript) -->
    <noscript>
      <iframe
        src="https://www.googletagmanager.com/ns.html?id=GTM-XXXXXXX"
        height="0"
        width="0"
        style="display:none;visibility:hidden"
      ></iframe>
    </noscript>
    <!-- End Google Tag Manager (noscript) -->
    <?php wp_body_open(); ?>

    <?php if (is_front_page()) : ?>
      <div class="preloader" data-preloader aria-live="polite" aria-label="Loading">
        <div class="preloader__mark" aria-hidden="true"></div>
        <p class="preloader__text" data-preloader-text></p>
      </div>
    <?php endif; ?>

    <header class="site-header" data-header>
      <a class="brand" href="<?php echo esc_url($home_url . '#top'); ?>" aria-label="Solution studio home">
        <span class="brand__symbol" aria-hidden="true">
          <span></span>
          <span></span>
          <span></span>
        </span>
        <span class="brand__text">Solution studio</span>
      </a>

      <nav class="desktop-nav" aria-label="Main navigation">
        <a href="<?php echo esc_url($home_url . '#services'); ?>"><?php echo esc_html($nav_text['services']); ?></a>
        <a href="<?php echo esc_url($home_url . '#portfolio'); ?>"><?php echo esc_html($nav_text['portfolio']); ?></a>
        <a href="<?php echo esc_url($home_url . '#work-process'); ?>"><?php echo esc_html($nav_text['process']); ?></a>
        <a href="<?php echo esc_url($home_url . '#about'); ?>"><?php echo esc_html($nav_text['about']); ?></a>
        <a href="<?php echo esc_url($home_url . '#contacts'); ?>"><?php echo esc_html($nav_text['contacts']); ?></a>
      </nav>

      <div class="header-actions">
        <div class="language-switcher" aria-label="Language switcher">
          <?php if (!empty($languages)) : ?>
            <?php foreach ($languages as $language) : ?>
              <a
                class="language-switcher__button <?php echo !empty($language['current_lang']) ? 'is-active' : ''; ?>"
                href="<?php echo esc_url($language['url']); ?>"
                <?php echo !empty($language['current_lang']) ? 'aria-current="page"' : ''; ?>
              >
                <?php echo esc_html($get_lang_label($language['slug'] ?? '')); ?>
              </a>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <a class="header-cta" href="<?php echo esc_url($home_url . '#contacts'); ?>"><?php echo esc_html($nav_text['cta']); ?></a>

        <button
          class="menu-toggle"
          type="button"
          data-menu-toggle
          aria-controls="mobile-menu"
          aria-expanded="false"
          aria-label="Open menu"
        >
          <span></span>
          <span></span>
        </button>
      </div>

      <div class="mobile-menu" id="mobile-menu" data-mobile-menu>
        <nav aria-label="Mobile navigation">
          <a href="<?php echo esc_url($home_url . '#services'); ?>"><?php echo esc_html($nav_text['services']); ?></a>
          <a href="<?php echo esc_url($home_url . '#portfolio'); ?>"><?php echo esc_html($nav_text['portfolio']); ?></a>
          <a href="<?php echo esc_url($home_url . '#work-process'); ?>"><?php echo esc_html($nav_text['process']); ?></a>
          <a href="<?php echo esc_url($home_url . '#about'); ?>"><?php echo esc_html($nav_text['about']); ?></a>
          <a href="<?php echo esc_url($home_url . '#contacts'); ?>"><?php echo esc_html($nav_text['contacts']); ?></a>
        </nav>

        <div class="mobile-menu__languages" aria-label="Language switcher">
          <?php if (!empty($languages)) : ?>
            <?php foreach ($languages as $language) : ?>
              <a
                class="language-switcher__button <?php echo !empty($language['current_lang']) ? 'is-active' : ''; ?>"
                href="<?php echo esc_url($language['url']); ?>"
                <?php echo !empty($language['current_lang']) ? 'aria-current="page"' : ''; ?>
              >
                <?php echo esc_html($get_lang_label($language['slug'] ?? '')); ?>
              </a>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <a class="mobile-menu__cta" href="<?php echo esc_url($home_url . '#contacts'); ?>"><?php echo esc_html($nav_text['cta']); ?></a>
      </div>
    </header>
