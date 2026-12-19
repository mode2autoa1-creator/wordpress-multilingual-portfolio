<?php
/**
 * Portfolio preview.
 *
 * Heading is editable via SCF fields on translated Home pages.
 * Project cards are rendered from CPT when available, with JS fallback.
 */

if (!defined('ABSPATH')) {
    exit;
}

$page_id = get_queried_object_id();

if (!$page_id && function_exists('pll_get_post')) {
    $front_page_id = (int) get_option('page_on_front');
    $translated_front_page_id = pll_get_post($front_page_id);

    if ($translated_front_page_id) {
        $page_id = (int) $translated_front_page_id;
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

    if ($value === null || $value === false || $value === '' || is_array($value)) {
        return $fallback;
    }

    return $value;
};

$portfolio_label = $get_home_field('portfolio_label', 'Portfolio');
$portfolio_title = $get_home_field('portfolio_title', 'Портфолио');
$portfolio_lead = $get_home_field(
    'portfolio_lead',
    'Несколько примеров лендингов и automation-систем, которые показывают мой подход: структура, логика, визуал и практическая польза для бизнеса.'
);

$current_lang = function_exists('pll_current_language') ? (string) pll_current_language('slug') : '';
$current_lang = $current_lang !== '' ? $current_lang : 'ru';
$normalize_lang_slug = static function (string $slug): string {
    return $slug === 'uk' ? 'ua' : $slug;
};
$normalized_lang = $normalize_lang_slug($current_lang);

$portfolio_ui = array(
    'ru' => array(
        'cta' => 'Смотреть проект',
        'live_cta' => 'Открыть сайт',
    ),
    'ua' => array(
        'cta' => 'Дивитися проєкт',
        'live_cta' => 'Відкрити сайт',
    ),
    'en' => array(
        'cta' => 'View project',
        'live_cta' => 'Open website',
    ),
);
$portfolio_text = $portfolio_ui[$normalized_lang] ?? $portfolio_ui['ru'];

$get_project_field = static function (string $field_name, int $post_id, $fallback = '') {
    if (!function_exists('get_field')) {
        return $fallback;
    }

    $value = get_field($field_name, $post_id);

    if ($value === null || $value === false || $value === '') {
        return $fallback;
    }

    return $value;
};

$is_enabled = static function ($value): bool {
    if (is_bool($value)) {
        return $value;
    }

    if (is_array($value)) {
        return !empty(array_filter($value));
    }

    return in_array(strtolower(trim((string) $value)), array('1', 'true', 'yes', 'on', 'checked'), true);
};

$normalize_project_tags = static function ($value): array {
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
                preg_split('/,|\r\n|\r|\n/', (string) $value)
            )
        )
    );
};

$normalize_project_image = static function ($value, int $post_id, string $fallback_alt): array {
    if (empty($value)) {
        $thumbnail_id = get_post_thumbnail_id($post_id);
        $thumbnail_url = $thumbnail_id ? wp_get_attachment_image_url($thumbnail_id, 'large') : '';

        return $thumbnail_url
            ? array(
                'url' => $thumbnail_url,
                'alt' => get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true) ?: $fallback_alt,
            )
            : array();
    }

    if (is_numeric($value)) {
        $attachment_id = (int) $value;
        $url = wp_get_attachment_image_url($attachment_id, 'large');

        return $url
            ? array(
                'url' => $url,
                'alt' => get_post_meta($attachment_id, '_wp_attachment_image_alt', true) ?: $fallback_alt,
            )
            : array();
    }

    if (is_array($value)) {
        $attachment_id = isset($value['ID']) ? (int) $value['ID'] : (int) ($value['id'] ?? 0);
        $url = $value['sizes']['large'] ?? $value['url'] ?? ($attachment_id ? wp_get_attachment_image_url($attachment_id, 'large') : '');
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

$lower_text = static function (string $value): string {
    $value = wp_strip_all_tags($value);

    return function_exists('mb_strtolower') ? mb_strtolower($value, 'UTF-8') : strtolower($value);
};

$is_landing_project = static function ($project_post) use ($get_project_field, $normalize_project_tags, $lower_text): bool {
    $project_id = (int) $project_post->ID;
    $project_type = $lower_text((string) $get_project_field('project_type', $project_id));
    $project_stack = $lower_text(implode(' ', $normalize_project_tags($get_project_field('project_stack', $project_id))));
    $project_identity = $lower_text(
        (string) get_post_field('post_name', $project_id) . ' ' . get_the_title($project_post)
    );
    $landing_markers = array(
        'landing',
        'лендинг',
        'лендінг',
        'ai-skills',
        'flowmind',
        'flow mind',
        'contur',
        'контур',
        'aurel',
    );
    $haystack = $project_type . ' ' . $project_stack . ' ' . $project_identity;

    foreach ($landing_markers as $marker) {
        if (strpos($haystack, $marker) !== false) {
            return true;
        }
    }

    return false;
};

$automation_display_rank = static function ($project_post) use ($lower_text): int {
    $project_id = (int) $project_post->ID;
    $identity = $lower_text(
        (string) get_post_field('post_name', $project_id) . ' ' . get_the_title($project_post)
    );
    $rank_markers = array(
        10 => array('google-sheets', 'google sheets', 'пересч', 'перерах'),
        20 => array('crypto', 'крипто'),
        30 => array('content', 'контент'),
    );

    foreach ($rank_markers as $rank => $markers) {
        foreach ($markers as $marker) {
            if (strpos($identity, $marker) !== false) {
                return (int) $rank;
            }
        }
    }

    return 90;
};

$projects_query_args = array(
    'post_type' => 'project',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'no_found_rows' => true,
    'suppress_filters' => false,
);

if (function_exists('pll_current_language')) {
    // Query all translated Project posts, then filter manually by Polylang slug.
    $projects_query_args['lang'] = '';
}

$projects_query = new WP_Query($projects_query_args);
$portfolio_projects = array();

if ($projects_query->have_posts()) {
    foreach ($projects_query->posts as $project_post) {
        $project_id = (int) $project_post->ID;
        $project_lang = function_exists('pll_get_post_language')
            ? (string) pll_get_post_language($project_id, 'slug')
            : '';
        $normalized_project_lang = $normalize_lang_slug($project_lang);
        $show_on_home_raw = $get_project_field('project_show_on_home', $project_id);
        $order_value = $get_project_field('project_order', $project_id, PHP_INT_MAX);
        $project_lang_matches = $project_lang === '' || $normalized_project_lang === $normalized_lang;

        if (!$project_lang_matches) {
            continue;
        }

        if (!$is_enabled($show_on_home_raw)) {
            continue;
        }

        $portfolio_projects[] = array(
            'post' => $project_post,
            'order' => is_numeric($order_value) ? (int) $order_value : PHP_INT_MAX,
        );
    }

    usort(
        $portfolio_projects,
        static function (array $first_project, array $second_project): int {
            if ($first_project['order'] === $second_project['order']) {
                return strcasecmp(
                    get_the_title($first_project['post']),
                    get_the_title($second_project['post'])
                );
            }

            return $first_project['order'] <=> $second_project['order'];
        }
    );
}

wp_reset_postdata();

$portfolio_project_groups = array(
    'landing' => array(),
    'automation' => array(),
);

foreach ($portfolio_projects as $project_item) {
    $group_key = $is_landing_project($project_item['post']) ? 'landing' : 'automation';
    $portfolio_project_groups[$group_key][] = $project_item;
}

usort(
    $portfolio_project_groups['automation'],
    static function (array $first_project, array $second_project) use ($automation_display_rank): int {
        $rank_compare = $automation_display_rank($first_project['post']) <=> $automation_display_rank($second_project['post']);

        if ($rank_compare !== 0) {
            return $rank_compare;
        }

        if ($first_project['order'] === $second_project['order']) {
            return strcasecmp(get_the_title($first_project['post']), get_the_title($second_project['post']));
        }

        return $first_project['order'] <=> $second_project['order'];
    }
);
?>
      <section class="portfolio-section section-shell reveal-on-scroll" id="portfolio" aria-labelledby="portfolio-title">
        <style>
          @media (min-width: 900px) {
            #portfolio .portfolio-groups {
              display: grid !important;
              gap: 16px !important;
              margin-top: 34px !important;
            }

            #portfolio .portfolio-groups > .portfolio-grid {
              margin-top: 0 !important;
            }

            #portfolio .portfolio-groups > .portfolio-grid--landing {
              display: grid !important;
              grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
              grid-auto-rows: 1fr !important;
            }

            #portfolio .portfolio-groups > .portfolio-grid--automation {
              display: grid !important;
              grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
              grid-auto-rows: 1fr !important;
            }

            #portfolio .portfolio-groups > .portfolio-grid > .portfolio-card {
              grid-column: auto !important;
              width: auto !important;
              min-width: 0 !important;
            }

            #portfolio .portfolio-grid--landing .portfolio-card__link,
            #portfolio .portfolio-grid--automation .portfolio-card__link {
              display: grid !important;
              grid-template-rows: auto 1fr !important;
              height: 100% !important;
            }

            #portfolio .portfolio-grid--landing .portfolio-card__body {
              min-height: 318px !important;
            }

            #portfolio .portfolio-grid--automation .portfolio-card__body {
              min-height: 348px !important;
            }

            #portfolio .portfolio-grid--landing .portfolio-tags,
            #portfolio .portfolio-grid--automation .portfolio-tags,
            #portfolio .portfolio-grid--landing .portfolio-card__cta,
            #portfolio .portfolio-grid--automation .portfolio-card__cta {
              align-self: end !important;
            }
          }

          @media (max-width: 899px) {
            #portfolio .portfolio-groups > .portfolio-grid {
              grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            }

            #portfolio .portfolio-groups > .portfolio-grid > .portfolio-card {
              grid-column: auto !important;
            }
          }

          @media (max-width: 520px) {
            #portfolio .portfolio-groups > .portfolio-grid {
              grid-template-columns: 1fr !important;
            }
          }
        </style>
        <div class="section-heading">
          <p class="eyebrow"><?php echo esc_html($portfolio_label); ?></p>
          <h2 id="portfolio-title"><?php echo esc_html($portfolio_title); ?></h2>
          <p>
            <?php echo esc_html($portfolio_lead); ?>
          </p>
        </div>
        <?php if (!empty($portfolio_projects)) : ?>
          <div class="portfolio-groups" data-portfolio-source="cpt" data-portfolio-layout="grouped-v2">
            <?php foreach ($portfolio_project_groups as $group_key => $group_projects) : ?>
              <?php if (empty($group_projects)) { continue; } ?>

              <div class="portfolio-grid portfolio-grid--<?php echo esc_attr($group_key); ?>" data-portfolio-group="<?php echo esc_attr($group_key); ?>">
                <?php foreach ($group_projects as $project_item) : ?>
                  <?php
                  $project_post = $project_item['post'];
                  $project_id = (int) $project_post->ID;
                  $project_title = get_the_title($project_post);
                  $project_type = (string) $get_project_field('project_type', $project_id);
                  $card_summary = (string) $get_project_field('project_card_summary', $project_id);
                  $project_excerpt = trim((string) get_the_excerpt($project_post));
                  $project_description = $project_excerpt !== '' ? $project_excerpt : $card_summary;
                  $project_live_url = (string) $get_project_field('project_live_url', $project_id);
                  $project_tags = $normalize_project_tags($get_project_field('project_stack', $project_id));
                  $project_image = $normalize_project_image(
                      $get_project_field('project_preview_image', $project_id),
                      $project_id,
                      $project_title
                  );
                  ?>
                  <article
                    class="portfolio-card portfolio-card--<?php echo esc_attr($group_key); ?> <?php echo $project_live_url !== '' ? 'has-live' : ''; ?>"
                    data-portfolio-card-group="<?php echo esc_attr($group_key); ?>"
                    <?php echo $project_type !== '' ? 'data-category="' . esc_attr(sanitize_title($project_type)) . '"' : ''; ?>
                  >
                    <a
                      class="portfolio-card__link"
                      href="<?php echo esc_url(get_permalink($project_post)); ?>"
                      aria-label="<?php echo esc_attr($portfolio_text['cta'] . ': ' . $project_title); ?>"
                    >
                      <div class="portfolio-card__media">
                        <?php if (!empty($project_image['url'])) : ?>
                          <img
                            src="<?php echo esc_url($project_image['url']); ?>"
                            alt="<?php echo esc_attr($project_image['alt'] ?: $project_title); ?>"
                            loading="lazy"
                            decoding="async"
                          />
                        <?php endif; ?>

                        <?php if ($card_summary !== '') : ?>
                          <span class="portfolio-card__summary"><?php echo esc_html($card_summary); ?></span>
                        <?php endif; ?>
                      </div>

                      <div class="portfolio-card__body">
                        <?php if ($project_type !== '') : ?>
                          <div class="portfolio-card__meta">
                            <span class="portfolio-card__category"><?php echo esc_html($project_type); ?></span>
                          </div>
                        <?php endif; ?>

                        <h3><?php echo esc_html($project_title); ?></h3>

                        <?php if ($project_description !== '') : ?>
                          <p class="portfolio-card__text"><?php echo esc_html($project_description); ?></p>
                        <?php endif; ?>

                        <?php if (!empty($project_tags)) : ?>
                          <div class="portfolio-tags">
                            <?php foreach ($project_tags as $project_tag) : ?>
                              <span><?php echo esc_html($project_tag); ?></span>
                            <?php endforeach; ?>
                          </div>
                        <?php endif; ?>

                        <span class="portfolio-card__cta"><?php echo esc_html($portfolio_text['cta']); ?></span>
                      </div>
                    </a>

                    <?php if ($project_live_url !== '') : ?>
                      <a
                        class="portfolio-card__live"
                        href="<?php echo esc_url($project_live_url); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="<?php echo esc_attr($portfolio_text['live_cta'] . ': ' . $project_title); ?>"
                      >
                        <?php echo esc_html($portfolio_text['live_cta']); ?>
                      </a>
                    <?php endif; ?>
                  </article>
                <?php endforeach; ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else : ?>
          <div class="portfolio-grid" data-portfolio-grid aria-live="polite"></div>
        <?php endif; ?>
      </section>
