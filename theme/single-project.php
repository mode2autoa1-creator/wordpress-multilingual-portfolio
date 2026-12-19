<?php
/**
 * Single Portfolio CPT project view.
 */

if (!defined('ABSPATH')) {
    exit;
}

$normalize_project_lang = static function (string $value): string {
    $value = strtolower(trim($value));

    return $value === 'uk' ? 'ua' : $value;
};

$get_project_request_lang = static function () use ($normalize_project_lang): string {
    $request_uri = isset($_SERVER['REQUEST_URI']) ? (string) wp_unslash($_SERVER['REQUEST_URI']) : '';
    $request_path = trim((string) wp_parse_url($request_uri, PHP_URL_PATH), '/');
    $first_segment = $request_path !== '' ? strtok($request_path, '/') : '';
    $request_lang = $normalize_project_lang((string) $first_segment);

    return in_array($request_lang, array('ru', 'ua', 'en'), true) ? $request_lang : '';
};

$get_project_polylang_lang = static function (string $normalized_lang): string {
    if (!function_exists('pll_languages_list')) {
        return $normalized_lang;
    }

    $languages = pll_languages_list(array('fields' => 'slug'));

    if (in_array($normalized_lang, $languages, true)) {
        return $normalized_lang;
    }

    if ($normalized_lang === 'ua' && in_array('uk', $languages, true)) {
        return 'uk';
    }

    return $normalized_lang;
};

$detected_pll_lang = function_exists('pll_current_language') ? (string) pll_current_language('slug') : '';

if ($detected_pll_lang === '' && function_exists('pll_get_post_language')) {
    $queried_post_id = (int) get_queried_object_id();
    $detected_pll_lang = $queried_post_id > 0 ? (string) pll_get_post_language($queried_post_id, 'slug') : '';
}

$request_lang = $get_project_request_lang();
$lang = $request_lang !== '' ? $request_lang : $normalize_project_lang($detected_pll_lang);
$lang = in_array($lang, array('ru', 'ua', 'en'), true) ? $lang : 'ru';
$pll_lang = $get_project_polylang_lang($lang);

$labels = array(
    'ru' => array(
        'back' => 'Назад к портфолио',
        'what' => 'Что это за проект',
        'task' => 'Для кого / какая задача',
        'work' => 'Что было сделано',
        'result' => 'Что показывает этот кейс',
        'gallery' => 'Галерея скриншотов',
        'desktop_gallery' => 'Desktop gallery',
        'mobile_gallery' => 'Mobile gallery',
        'live_site' => 'Открыть сайт',
        'cta_title' => 'Хотите похожее решение?',
        'cta_text' => 'Можно разобрать вашу задачу, понять путь заявки или рутины и собрать понятную структуру лендинга или автоматизации.',
        'prev_slide' => 'Предыдущий слайд',
        'next_slide' => 'Следующий слайд',
        'open_image' => 'Открыть скриншот',
    ),
    'ua' => array(
        'back' => 'Назад до портфоліо',
        'what' => 'Що це за проєкт',
        'task' => 'Для кого / яка задача',
        'work' => 'Що було зроблено',
        'result' => 'Що показує цей кейс',
        'gallery' => 'Галерея скриншотів',
        'desktop_gallery' => 'Desktop gallery',
        'mobile_gallery' => 'Mobile gallery',
        'live_site' => 'Відкрити сайт',
        'cta_title' => 'Хочете схоже рішення?',
        'cta_text' => 'Можна розібрати вашу задачу, зрозуміти шлях заявки або рутини та зібрати зрозумілу структуру лендінгу чи автоматизації.',
        'prev_slide' => 'Попередній слайд',
        'next_slide' => 'Наступний слайд',
        'open_image' => 'Відкрити скриншот',
    ),
    'en' => array(
        'back' => 'Back to portfolio',
        'what' => 'What this project is',
        'task' => 'Who it is for / task',
        'work' => 'What was done',
        'result' => 'What this case shows',
        'gallery' => 'Screenshot gallery',
        'desktop_gallery' => 'Desktop gallery',
        'mobile_gallery' => 'Mobile gallery',
        'live_site' => 'Open website',
        'cta_title' => 'Want a similar solution?',
        'cta_text' => 'We can map your task, the lead path or repetitive workflow and build a clear landing page or automation structure.',
        'prev_slide' => 'Previous slide',
        'next_slide' => 'Next slide',
        'open_image' => 'Open screenshot',
    ),
);

$text = $labels[$lang] ?? $labels['ru'];

$format_counter = static function (int $index, int $total): string {
    return sprintf('%02d / %02d', $index + 1, $total);
};

$get_project_field = static function (string $field_name, $fallback = '') {
    if (!function_exists('get_field')) {
        return $fallback;
    }

    $value = get_field($field_name, get_the_ID());

    if ($value === null || $value === false || $value === '') {
        return $fallback;
    }

    return $value;
};

$normalize_image = static function ($value, string $fallback_alt = ''): array {
    if (empty($value)) {
        return array();
    }

    $get_attachment_url = static function (int $attachment_id): string {
        if ($attachment_id <= 0) {
            return '';
        }

        return (string) (
            wp_get_attachment_image_url($attachment_id, '1536x1536')
            ?: wp_get_attachment_image_url($attachment_id, 'large')
            ?: wp_get_attachment_image_url($attachment_id, 'full')
        );
    };

    if (is_numeric($value)) {
        $attachment_id = (int) $value;
        $url = $get_attachment_url($attachment_id);
        $alt = get_post_meta($attachment_id, '_wp_attachment_image_alt', true);

        return $url
            ? array(
                'url' => $url,
                'alt' => $alt ?: $fallback_alt,
            )
            : array();
    }

    if (is_array($value)) {
        $attachment_id = isset($value['ID']) ? (int) $value['ID'] : (int) ($value['id'] ?? 0);
        $url = $attachment_id ? $get_attachment_url($attachment_id) : (string) ($value['url'] ?? '');
        $alt = $value['alt'] ?? ($attachment_id ? get_post_meta($attachment_id, '_wp_attachment_image_alt', true) : '');

        return $url
            ? array(
                'url' => $url,
                'alt' => $alt ?: $fallback_alt,
            )
            : array();
    }

    if (is_string($value)) {
        return array(
            'url' => $value,
            'alt' => $fallback_alt,
        );
    }

    return array();
};

$normalize_tags = static function ($value): array {
    if (empty($value)) {
        return array();
    }

    if (is_array($value)) {
        return array_values(
            array_filter(
                array_map(
                    static function ($item): string {
                        if (is_array($item)) {
                            return trim((string) ($item['label'] ?? $item['value'] ?? reset($item)));
                        }

                        return trim((string) $item);
                    },
                    $value
                )
            )
        );
    }

    return array_values(
        array_filter(
            array_map(
                'trim',
                preg_split('/\r\n|\r|\n|,/', (string) $value)
            )
        )
    );
};

$get_gallery_images = static function (array $field_names, string $fallback_alt) use ($get_project_field, $normalize_image): array {
    $images = array();

    foreach ($field_names as $field_name) {
        $image = $normalize_image($get_project_field($field_name), $fallback_alt);

        if (!empty($image['url'])) {
            $images[] = $image;
        }
    }

    return $images;
};

$build_numbered_fields = static function (string $prefix, int $count): array {
    return array_map(
        static function (int $index) use ($prefix): string {
            return $prefix . $index;
        },
        range(1, $count)
    );
};

$split_text_lines = static function (string $content): array {
    return array_values(
        array_filter(
            array_map(
                'trim',
                preg_split('/\r\n|\r|\n/', wp_strip_all_tags($content))
            )
        )
    );
};

$render_case_body = static function (string $content) use ($split_text_lines): void {
    if (empty($split_text_lines($content))) {
        return;
    }
    ?>
    <p class="case-section__text"><?php echo nl2br(esc_html(trim($content))); ?></p>
    <?php
};

$render_case_section = static function (string $label, string $content, string $class_name = 'case-section case-info-card') use ($render_case_body): void {
    if (trim($content) === '') {
        return;
    }
    ?>
    <section class="<?php echo esc_attr($class_name); ?>">
      <p class="case-section__label"><?php echo esc_html($label); ?></p>
      <?php $render_case_body($content); ?>
    </section>
    <?php
};

$render_case_list_section = static function (string $label, string $content, string $class_name = 'case-section case-info-card') use ($split_text_lines): void {
    $lines = $split_text_lines($content);

    if (empty($lines)) {
        return;
    }
    ?>
    <section class="<?php echo esc_attr($class_name); ?>">
      <p class="case-section__label"><?php echo esc_html($label); ?></p>
      <ul class="case-list">
        <?php foreach ($lines as $line) : ?>
          <li><?php echo esc_html($line); ?></li>
        <?php endforeach; ?>
      </ul>
    </section>
    <?php
};

$render_gallery_panel = static function (string $title, array $images, string $group_key) use ($format_counter, $text): void {
    if (empty($images)) {
        return;
    }
    ?>
    <div class="case-gallery-panel case-gallery-panel--<?php echo esc_attr($group_key); ?>">
      <div class="case-gallery-panel__header">
        <h3><?php echo esc_html($title); ?></h3>
        <div class="case-gallery-controls">
          <button class="gallery-arrow" type="button" data-slider-prev aria-label="<?php echo esc_attr($text['prev_slide']); ?>">←</button>
          <span class="gallery-counter" data-slider-counter><?php echo esc_html($format_counter(0, count($images))); ?></span>
          <button class="gallery-arrow" type="button" data-slider-next aria-label="<?php echo esc_attr($text['next_slide']); ?>">→</button>
        </div>
      </div>

      <div class="case-slider" data-case-slider>
        <?php foreach ($images as $index => $image) : ?>
          <button
            class="case-slide"
            type="button"
            data-lightbox-group="<?php echo esc_attr($group_key); ?>"
            data-lightbox-index="<?php echo esc_attr((string) $index); ?>"
            data-lightbox-src="<?php echo esc_url($image['url']); ?>"
            data-lightbox-type="<?php echo esc_attr($title); ?>"
            aria-label="<?php echo esc_attr($text['open_image'] . ' ' . ($index + 1)); ?>"
          >
            <img
              src="<?php echo esc_url($image['url']); ?>"
              alt="<?php echo esc_attr($image['alt'] ?: $title . ' — screenshot ' . ($index + 1)); ?>"
              loading="lazy"
              decoding="async"
            />
          </button>
        <?php endforeach; ?>
      </div>
    </div>
    <?php
};

get_header();
?>

    <main class="case-page">
      <?php
      $rendered_project = false;

      while (have_posts()) :
          the_post();

          $post_id = get_the_ID();
          $post_lang = function_exists('pll_get_post_language')
              ? $normalize_project_lang((string) pll_get_post_language($post_id, 'slug'))
              : '';

          if ($rendered_project || ($post_lang !== '' && $post_lang !== $lang)) {
              continue;
          }

          $rendered_project = true;
          $title = get_the_title($post_id);
          $project_type = (string) $get_project_field('project_type');
          $card_summary = (string) $get_project_field('project_card_summary');
          $excerpt = trim((string) get_the_excerpt($post_id));
          $summary = $excerpt !== '' ? $excerpt : $card_summary;
          $live_url = (string) $get_project_field('project_live_url');
          $stack = $normalize_tags($get_project_field('project_stack'));
          $about = (string) $get_project_field('project_about');
          $task = (string) $get_project_field('project_task');
          $work = (string) $get_project_field('project_work');
          $result = (string) $get_project_field('project_result');
          $project_order = $get_project_field('project_order');
          $project_slug = (string) get_post_field('post_name', $post_id);
          $project_identity = sanitize_title($project_slug . ' ' . $title);
          $is_fifth_portfolio_project = is_numeric($project_order) && (int) $project_order === 5;
          $is_sheets_project = $is_fifth_portfolio_project || strpos($project_identity, 'google-sheets') !== false;

          $featured_url = get_the_post_thumbnail_url($post_id, 'full');
          $preview_image = $normalize_image($get_project_field('project_preview_image'), $title);
          $cover = $featured_url
              ? array(
                  'url' => $featured_url,
                  'alt' => get_post_meta(get_post_thumbnail_id($post_id), '_wp_attachment_image_alt', true) ?: $title,
              )
              : $preview_image;

          $desktop_images = $get_gallery_images(
              $build_numbered_fields('project_desktop_image_', 6),
              $title . ' — desktop screenshot'
          );
          $mobile_images = $get_gallery_images(
              $build_numbered_fields('project_mobile_image_', 5),
              $title . ' — mobile screenshot'
          );

          $home_url = function_exists('pll_home_url') ? trailingslashit(pll_home_url($pll_lang)) : trailingslashit(home_url('/'));
          ?>
          <section class="case-hero section-shell">
            <a class="case-back" href="<?php echo esc_url($home_url . '#portfolio'); ?>"><?php echo esc_html($text['back']); ?></a>

            <div class="case-hero__grid">
              <div class="case-hero__text">
                <?php if ($project_type !== '') : ?>
                  <p class="eyebrow"><?php echo esc_html($project_type); ?></p>
                <?php endif; ?>

                <h1><?php echo esc_html($title); ?></h1>

                <?php if ($summary !== '') : ?>
                  <p class="case-hero__lead"><?php echo esc_html($summary); ?></p>
                <?php endif; ?>

                <?php if (!empty($stack)) : ?>
                  <div class="case-stack case-stack--hero">
                    <?php foreach ($stack as $tag) : ?>
                      <span><?php echo esc_html($tag); ?></span>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>

                <?php if ($live_url !== '') : ?>
                  <a
                    class="case-live-link"
                    href="<?php echo esc_url($live_url); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="<?php echo esc_attr($text['live_site'] . ': ' . $title); ?>"
                  >
                    <?php echo esc_html($text['live_site']); ?>
                  </a>
                <?php endif; ?>
              </div>

              <?php if (!empty($cover['url'])) : ?>
                <div class="case-hero__media">
                  <img
                    src="<?php echo esc_url($cover['url']); ?>"
                    alt="<?php echo esc_attr($cover['alt'] ?: $title); ?>"
                    loading="eager"
                    decoding="async"
                  />

                  <?php if ($card_summary !== '') : ?>
                    <span class="case-hero__note"><?php echo esc_html($card_summary); ?></span>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </div>
          </section>

          <section class="case-content section-shell">
            <?php $render_case_section($text['what'], $about); ?>
            <?php $render_case_section($text['task'], $task); ?>

            <?php if ($is_sheets_project) : ?>
              <div class="case-sheets-layout">
                <div class="case-sheets-info">
                  <?php
                  $render_case_list_section($text['work'], $work, 'case-section case-info-card case-work-section');
                  $render_case_section($text['result'], $result, 'case-section case-info-card case-value-section');
                  ?>
                </div>

                <?php if (!empty($desktop_images)) : ?>
                  <section class="case-gallery-section case-gallery-section--single">
                    <?php $render_gallery_panel($text['desktop_gallery'], $desktop_images, 'desktop'); ?>
                  </section>
                <?php endif; ?>
              </div>
            <?php else : ?>
              <?php if (!empty($desktop_images) || !empty($mobile_images)) : ?>
                <section class="case-section case-section--wide case-gallery-section">
                  <p class="case-section__label"><?php echo esc_html($text['gallery']); ?></p>
                  <div class="case-gallery-columns">
                    <?php
                    $render_gallery_panel($text['desktop_gallery'], $desktop_images, 'desktop');
                    $render_gallery_panel($text['mobile_gallery'], $mobile_images, 'mobile');
                    ?>
                  </div>
                </section>
              <?php endif; ?>

              <?php if ($work !== '' || $result !== '') : ?>
                <div class="case-result-grid">
                  <?php
                  $render_case_list_section($text['work'], $work, 'case-section case-info-card case-work-section');
                  $render_case_section($text['result'], $result, 'case-section case-info-card case-value-section');
                  ?>
                </div>
              <?php endif; ?>
            <?php endif; ?>

            <section class="case-cta">
              <h2><?php echo esc_html($text['cta_title']); ?></h2>
              <p><?php echo esc_html($text['cta_text']); ?></p>

              <div class="case-cta__actions">
                <div class="case-contact-links">
                  <a href="https://t.me/your_handle" target="_blank" rel="noopener">Telegram</a>
                  <a href="https://wa.me/<WHATSAPP_NUMBER>" target="_blank" rel="noopener">WhatsApp</a>
                  <a href="mailto:hello@example.com">Email</a>
                </div>
              </div>
            </section>
          </section>
      <?php endwhile; ?>
    </main>

<?php
get_footer();
