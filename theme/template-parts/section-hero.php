<?php
/**
 * Hero section.
 *
 * Fully editable via SCF fields on translated Home pages.
 */

if (!defined('ABSPATH')) {
    exit;
}

$page_id = get_queried_object_id();

if (!$page_id && function_exists('pll_get_post')) {
    $front_page_id = (int) get_option('page_on_front');
    $current_lang = function_exists('pll_current_language') ? pll_current_language('slug') : '';

    if ($front_page_id && $current_lang) {
        $translated_front_page_id = pll_get_post($front_page_id, $current_lang);

        if ($translated_front_page_id) {
            $page_id = (int) $translated_front_page_id;
        }
    }
}

if (!$page_id) {
    $page_id = (int) get_option('page_on_front');
}

$get_home_field = static function ($field_name, $fallback = '') use ($page_id) {
    if (!function_exists('get_field')) {
        return $fallback;
    }

    $value = get_field($field_name, $page_id);

    if ($value === null || $value === false || $value === '') {
        return $fallback;
    }

    return $value;
};

$normalize_url = static function ($value, $fallback = '#') {
    if (is_array($value)) {
        $value = $value['url'] ?? $fallback;
    }

    if (!$value) {
        return $fallback;
    }

    return $value;
};

$hero_eyebrow = $get_home_field(
    'hero_eyebrow',
    'Pavlo · landing pages & AI automation'
);

$hero_title = $get_home_field(
    'hero_title',
    "Лендинги и AI-автоматизации\nдля заявок, процессов\nи роста."
);

$hero_title = wp_strip_all_tags((string) $hero_title);

$hero_title_lines = array_filter(
    array_map(
        'trim',
        preg_split('/\r\n|\r|\n/', $hero_title)
    )
);

if (empty($hero_title_lines)) {
    $hero_title_lines = [
        'Лендинги и AI-автоматизации',
        'для заявок, процессов',
        'и роста.',
    ];
}

$hero_subtitle = $get_home_field(
    'hero_subtitle',
    'Создаю посадочные страницы, связываю сервисы и убираю ручную рутину через n8n, Make, Telegram, CRM, Google Sheets, API и базы данных.'
);

$primary_cta_text = $get_home_field(
    'primary_cta_text',
    'Обсудить проект'
);

$primary_cta_link = $normalize_url(
    $get_home_field('primary_cta_link', '#contacts'),
    '#contacts'
);

$secondary_cta_text = $get_home_field(
    'secondary_cta_text',
    'Посмотреть работы'
);

$secondary_cta_link = $normalize_url(
    $get_home_field('secondary_cta_link', '#portfolio'),
    '#portfolio'
);

$hero_point_1 = $get_home_field(
    'hero_point_1',
    'Стратегия лендинга под заявки и рекламу'
);

$hero_point_2 = $get_home_field(
    'hero_point_2',
    'Автоматизация таблиц, CRM, мессенджеров и API'
);

$hero_point_3 = $get_home_field(
    'hero_point_3',
    'WordPress-ready структура для будущего переноса'
);

$hero_card_1_title = $get_home_field(
    'hero_card_1_title',
    'AI workflows'
);

$hero_card_1_text = $get_home_field(
    'hero_card_1_text',
    'n8n · Make · API'
);

$hero_card_2_title = $get_home_field(
    'hero_card_2_title',
    'Lead systems'
);

$hero_card_2_text = $get_home_field(
    'hero_card_2_text',
    'Landing · CRM · Telegram'
);

$hero_card_3_title = $get_home_field(
    'hero_card_3_title',
    'Data flow'
);

$hero_card_3_text = $get_home_field(
    'hero_card_3_text',
    'Sheets · Notion · Databases'
);

$hero_image_alt = $get_home_field(
    'hero_image_alt',
    'Павло, специалист по лендингам и AI-автоматизации'
);
?>

      <section class="hero section-shell" aria-labelledby="hero-title">
        <div class="hero__content reveal">
          <p class="eyebrow"><?php echo esc_html($hero_eyebrow); ?></p>

          <h1 id="hero-title">
            <?php foreach ($hero_title_lines as $title_line) : ?>
              <span class="title-line"><?php echo esc_html($title_line); ?></span>
            <?php endforeach; ?>
          </h1>

          <p class="hero__lead">
            <?php echo esc_html($hero_subtitle); ?>
          </p>
        </div>

        <div class="hero__visual reveal" aria-label="<?php echo esc_attr($hero_image_alt); ?>">
          <div class="portrait-frame">
            <picture>
              <source media="(max-width: 720px)" srcset="<?php echo esc_url(solution_studio_image_uri('optimized/personal-photo-hero-mobile.jpg')); ?>" type="image/jpeg" />
              <source srcset="<?php echo esc_url(solution_studio_image_uri('optimized/personal-photo-hero.jpg')); ?>" type="image/jpeg" />
              <img
                src="<?php echo esc_url(solution_studio_image_uri('optimized/personal-photo-hero.jpg')); ?>"
                alt="<?php echo esc_attr($hero_image_alt); ?>"
                width="1122"
                height="1402"
                loading="eager"
                fetchpriority="high"
                decoding="async"
              />
            </picture>
          </div>

          <div class="automation-card automation-card--top floating-card">
            <span class="card-node" aria-hidden="true"></span>
            <strong><?php echo esc_html($hero_card_1_title); ?></strong>
            <small><?php echo esc_html($hero_card_1_text); ?></small>
          </div>

          <div class="automation-card automation-card--middle floating-card">
            <span class="card-node" aria-hidden="true"></span>
            <strong><?php echo esc_html($hero_card_2_title); ?></strong>
            <small><?php echo esc_html($hero_card_2_text); ?></small>
          </div>

          <div class="automation-card automation-card--bottom floating-card">
            <span class="card-node" aria-hidden="true"></span>
            <strong><?php echo esc_html($hero_card_3_title); ?></strong>
            <small><?php echo esc_html($hero_card_3_text); ?></small>
          </div>
        </div>

        <div class="hero__support reveal">
          <ul class="hero-points" aria-label="Key benefits">
            <li><?php echo esc_html($hero_point_1); ?></li>
            <li><?php echo esc_html($hero_point_2); ?></li>
            <li><?php echo esc_html($hero_point_3); ?></li>
          </ul>

          <div class="hero__actions">
            <a class="button button--primary" href="<?php echo esc_url($primary_cta_link); ?>">
              <?php echo esc_html($primary_cta_text); ?>
            </a>

            <a class="button button--ghost" href="<?php echo esc_url($secondary_cta_link); ?>">
              <?php echo esc_html($secondary_cta_text); ?>
            </a>
          </div>
        </div>
      </section>
