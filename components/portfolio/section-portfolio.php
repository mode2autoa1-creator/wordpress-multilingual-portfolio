<?php
/**
 * Portfolio preview.
 *
 * Heading is editable via SCF fields on translated Home pages.
 * Project cards are rendered from CPT when available, with JS fallback.
 *
 * three groups (business automation, landings, monitoring systems),
 * placeholder card for the next case, accordion «show more» for landings beyond the first two.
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
        'group_automation' => 'Автоматизация для бизнеса',
        'group_landing' => 'Лендинги',
        'group_monitoring' => 'Системы мониторинга и подсчёта',
        'tab_all' => 'Все',
        'tab_automation' => 'Автоматизация',
        'tab_landing' => 'Лендинги',
        'tab_monitoring' => 'Системы мониторинга',
        'tabs_label' => 'Разделы портфолио',
        'more' => 'Показать ещё',
        'less' => 'Скрыть',
        'soon' => 'Следующий кейс скоро',
    ),
    'ua' => array(
        'cta' => 'Дивитися проєкт',
        'live_cta' => 'Відкрити сайт',
        'group_automation' => 'Автоматизація для бізнесу',
        'group_landing' => 'Лендінги',
        'group_monitoring' => 'Системи моніторингу та підрахунку',
        'tab_all' => 'Усі',
        'tab_automation' => 'Автоматизація',
        'tab_landing' => 'Лендінги',
        'tab_monitoring' => 'Системи моніторингу',
        'tabs_label' => 'Розділи портфоліо',
        'more' => 'Показати більше',
        'less' => 'Сховати',
        'soon' => 'Наступний кейс скоро',
    ),
    'en' => array(
        'cta' => 'View project',
        'live_cta' => 'Open website',
        'group_automation' => 'Business automation',
        'group_landing' => 'Landing pages',
        'group_monitoring' => 'Monitoring and calculation systems',
        'tab_all' => 'All',
        'tab_automation' => 'Automation',
        'tab_landing' => 'Landing pages',
        'tab_monitoring' => 'Monitoring systems',
        'tabs_label' => 'Portfolio sections',
        'more' => 'Show more',
        'less' => 'Hide',
        'soon' => 'Next case coming soon',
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

// Display rank inside non-landing groups: lower comes first. 5 = queue case,
// 20 and 30 = monitoring systems (shown last), 90 = everything else.
$automation_display_rank = static function ($project_post) use ($lower_text): int {
    $project_id = (int) $project_post->ID;
    $identity = $lower_text(
        (string) get_post_field('post_name', $project_id) . ' ' . get_the_title($project_post)
    );
    $rank_markers = array(
        5 => array('lead-queue', 'lead queue', 'черга заявок', 'очередь заявок', 'жодна заявка', 'ни одна заявка'),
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

// Page order of the groups: business automation, landings, monitoring systems.
$portfolio_project_groups = array(
    'automation' => array(),
    'landing' => array(),
    'monitoring' => array(),
);

foreach ($portfolio_projects as $project_item) {
    if ($is_landing_project($project_item['post'])) {
        $group_key = 'landing';
    } else {
        $item_rank = $automation_display_rank($project_item['post']);
        $group_key = ($item_rank >= 20 && $item_rank <= 30) ? 'monitoring' : 'automation';
    }

    $portfolio_project_groups[$group_key][] = $project_item;
}

foreach (array('automation', 'monitoring') as $ranked_group_key) {
    usort(
        $portfolio_project_groups[$ranked_group_key],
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
}

// Landings: the first two are always visible, the rest sit in the «show more» accordion.
$landing_visible_count = 2;
$tab_icons = array(
    'all' => '<rect x="3.5" y="3.5" width="7" height="7" rx="1.6"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.6"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.6"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.6"/>',
    'automation' => '<circle cx="6" cy="6" r="2.4"/><circle cx="18" cy="12" r="2.4"/><circle cx="6" cy="18" r="2.4"/><path d="M8.3 7l7.4 4M8.3 17l7.4-4"/>',
    'landing' => '<rect x="3.5" y="4.5" width="17" height="15" rx="2.2"/><path d="M3.5 9h17M8 13.2h8M8 16h5"/>',
    'monitoring' => '<path d="M3 12h3.6l2.4-6 4 12 2.4-6H21"/>',
);
?>
    <section class="portfolio-section section-shell reveal-on-scroll" id="portfolio" aria-labelledby="portfolio-title">
      <style>
        @media (min-width: 900px) {
          #portfolio .portfolio-groups {
            display: grid !important;
            gap: 44px !important;
            margin-top: 28px !important;
          }

          #portfolio .portfolio-group > .portfolio-grid {
            margin-top: 0 !important;
          }

          #portfolio .portfolio-group > .portfolio-grid--landing,
          #portfolio .portfolio-group > .portfolio-grid--automation,
          #portfolio .portfolio-more .portfolio-grid--landing {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            grid-auto-rows: 1fr !important;
          }

          #portfolio .portfolio-group > .portfolio-grid > .portfolio-card,
          #portfolio .portfolio-more .portfolio-grid > .portfolio-card {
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
          #portfolio .portfolio-group > .portfolio-grid,
          #portfolio .portfolio-more .portfolio-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
          }

          #portfolio .portfolio-group > .portfolio-grid > .portfolio-card,
          #portfolio .portfolio-more .portfolio-grid > .portfolio-card {
            grid-column: auto !important;
          }
        }

        @media (max-width: 520px) {
          #portfolio .portfolio-group > .portfolio-grid,
          #portfolio .portfolio-more .portfolio-grid {
            grid-template-columns: 1fr !important;
            grid-auto-rows: auto !important;
          }

          /* Phone: the placeholder is a compact strip, not a full-height card */
          #portfolio .portfolio-card--placeholder {
            min-height: 0 !important;
          }

          #portfolio .portfolio-card__placeholder {
            min-height: 0 !important;
            padding: 22px 18px !important;
            grid-template-columns: auto 1fr !important;
            justify-items: start !important;
            align-items: center !important;
            text-align: left !important;
            gap: 14px !important;
          }
        }

        /* Group titles */
        #portfolio .portfolio-group__title {
          margin: 28px 0 0;
          color: var(--color-text);
          font-size: 1.12rem;
          font-weight: 840;
          line-height: 1.2;
        }

        #portfolio .portfolio-group__title:first-child {
          margin-top: 0;
        }

        /* Placeholder for the next case: same footprint as a normal card, no link */
        #portfolio .portfolio-card--placeholder {
          display: grid;
          min-height: 100%;
        }

        #portfolio .portfolio-card__placeholder {
          display: grid;
          align-content: center;
          justify-items: center;
          gap: 12px;
          height: 100%;
          min-height: 220px;
          padding: 28px 22px;
          border: 1.5px dashed rgba(17, 19, 24, 0.3);
          border-radius: 12px;
          color: var(--color-muted);
          background: transparent;
          text-align: center;
        }

        #portfolio .portfolio-card__placeholder-mark {
          display: inline-grid;
          width: 40px;
          height: 40px;
          place-items: center;
          border: 1.5px dashed rgba(17, 19, 24, 0.3);
          border-radius: 50%;
          font-size: 1.3rem;
          line-height: 1;
        }

        #portfolio .portfolio-card__placeholder-text {
          margin: 0;
          font-size: 1.05rem;
          font-weight: 760;
        }

        /* Accordion for landings beyond the first two */
        #portfolio .portfolio-more {
          display: grid;
          grid-template-rows: 0fr;
          margin-top: -16px;
          transition: grid-template-rows 520ms var(--ease, cubic-bezier(0.22, 1, 0.36, 1));
        }

        #portfolio .portfolio-more.is-open {
          grid-template-rows: 1fr;
        }

        #portfolio .portfolio-more__inner {
          min-height: 0;
          overflow: hidden;
          padding-top: 16px;
          visibility: hidden;
          transition: visibility 0s linear 520ms;
        }

        #portfolio .portfolio-more.is-open .portfolio-more__inner {
          visibility: visible;
          transition-delay: 0s;
        }

        #portfolio .portfolio-more__actions {
          display: flex;
          justify-content: center;
        }

        #portfolio .portfolio-more__toggle {
          cursor: pointer;
        }

        #portfolio .portfolio-more__toggle::after {
          display: inline-block;
          margin-left: 10px;
          content: "↓";
          transition: transform 320ms var(--ease, ease);
        }

        #portfolio .portfolio-more__toggle[aria-expanded="true"]::after {
          transform: rotate(180deg);
        }

        @media (prefers-reduced-motion: reduce) {
          #portfolio .portfolio-more,
          #portfolio .portfolio-more__inner,
          #portfolio .portfolio-more__toggle::after {
            transition: none;
          }
        }

        /* Group wrappers */
        #portfolio .portfolio-group {
          display: grid;
          gap: 16px;
          min-width: 0;
        }

        #portfolio .portfolio-group[hidden] {
          display: none !important;
        }

        #portfolio .portfolio-group__title {
          margin: 0;
        }

        #portfolio .portfolio-groups {
          display: grid;
          gap: 36px;
          margin-top: 24px;
        }

        /* Single-tab mode: the tab already names the group */
        #portfolio .portfolio-groups[data-active]:not([data-active="all"]) .portfolio-group__title {
          display: none;
        }

        #portfolio .portfolio-groups[data-active="landing"] .portfolio-more {
          grid-template-rows: 1fr;
        }

        #portfolio .portfolio-groups[data-active="landing"] .portfolio-more__inner {
          visibility: visible;
        }

        #portfolio .portfolio-groups[data-active="landing"] .portfolio-more__actions {
          display: none;
        }

        /* Tabs */
        #portfolio .portfolio-tabs {
          display: none;
          margin-top: 30px;
        }

        #portfolio.has-js .portfolio-tabs {
          display: block;
        }

        #portfolio .portfolio-tabs__list {
          position: relative;
          display: flex;
          gap: 10px;
          padding: 2px;
          overflow-x: auto;
          scroll-snap-type: x proximity;
          scrollbar-width: none;
          -webkit-overflow-scrolling: touch;
        }

        #portfolio .portfolio-tabs__list::-webkit-scrollbar {
          display: none;
        }

        #portfolio .portfolio-tabs__thumb {
          position: absolute;
          top: 2px;
          left: 0;
          z-index: 0;
          height: calc(100% - 4px);
          width: 0;
          border-radius: 999px;
          background: var(--v2-dark, #14161a);
          box-shadow: 0 10px 24px rgba(17, 19, 24, 0.22);
          pointer-events: none;
          transition:
            transform 460ms var(--ease, cubic-bezier(0.22, 1, 0.36, 1)),
            width 460ms var(--ease, cubic-bezier(0.22, 1, 0.36, 1));
        }

        #portfolio .portfolio-tab {
          position: relative;
          z-index: 1;
          display: inline-flex;
          flex: 0 0 auto;
          align-items: center;
          gap: 10px;
          min-height: 52px;
          padding: 0 20px 0 14px;
          border: 1.5px solid var(--v2-dark, #14161a);
          border-radius: 999px;
          color: var(--v2-dark, #14161a);
          background: var(--color-white, #fff);
          font: inherit;
          font-size: 1rem;
          font-weight: 720;
          line-height: 1;
          white-space: nowrap;
          cursor: pointer;
          scroll-snap-align: center;
          transition:
            color 260ms ease,
            border-color 260ms ease,
            background-color 260ms ease,
            transform 200ms ease;
        }

        #portfolio .portfolio-tab--plain {
          padding: 0 22px;
        }

        #portfolio .portfolio-tab:hover {
          transform: translateY(-2px);
        }

        #portfolio .portfolio-tab:focus-visible {
          outline: 3px solid var(--color-yellow, #ffd84d);
          outline-offset: 3px;
        }

        #portfolio .portfolio-tab__icon {
          display: inline-grid;
          width: 30px;
          height: 30px;
          flex: 0 0 auto;
          place-items: center;
          border-radius: 50%;
          background: var(--color-bg, #f7f5ef);
          transition:
            background-color 260ms ease,
            color 260ms ease,
            transform 360ms var(--ease, cubic-bezier(0.22, 1, 0.36, 1));
        }

        #portfolio .portfolio-tab__icon svg {
          width: 17px;
          height: 17px;
          fill: none;
          stroke: currentColor;
          stroke-width: 1.8;
          stroke-linecap: round;
          stroke-linejoin: round;
        }


        #portfolio .portfolio-tab[aria-selected="true"] {
          border-color: var(--v2-dark, #14161a);
          color: #fff;
          background: transparent;
        }

        #portfolio .portfolio-tab[aria-selected="true"] .portfolio-tab__icon {
          color: var(--v2-dark, #14161a);
          background: var(--color-yellow, #ffd84d);
          transform: rotate(-8deg) scale(1.06);
        }


        /* Without a thumb (no JS measurement yet) the active tab still reads as active */
        #portfolio .portfolio-tabs__list:not(.is-ready) .portfolio-tab[aria-selected="true"] {
          background: var(--v2-dark, #14161a);
        }

        @media (max-width: 899px) {
          #portfolio .portfolio-tab {
            min-height: 48px;
            font-size: 0.95rem;
          }

          #portfolio .portfolio-groups {
            gap: 30px;
          }
        }

        @media (prefers-reduced-motion: reduce) {
          #portfolio .portfolio-tabs__thumb,
          #portfolio .portfolio-tab,
          #portfolio .portfolio-tab__icon {
            transition: none;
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
        <div class="portfolio-tabs">
          <div class="portfolio-tabs__list" role="tablist" aria-label="<?php echo esc_attr($portfolio_text['tabs_label']); ?>">
            <span class="portfolio-tabs__thumb" aria-hidden="true"></span>
            <button type="button" class="portfolio-tab" role="tab" id="portfolio-tab-all" aria-selected="true" aria-controls="portfolio-panels" data-tab="all">
              <span class="portfolio-tab__icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><?php echo $tab_icons['all']; ?></svg></span>
              <span class="portfolio-tab__label"><?php echo esc_html($portfolio_text['tab_all']); ?></span>
            </button>
            <?php foreach ($portfolio_project_groups as $tab_key => $tab_projects) : ?>
              <?php if (empty($tab_projects)) { continue; } ?>
              <button type="button" class="portfolio-tab portfolio-tab--plain" role="tab" id="portfolio-tab-<?php echo esc_attr($tab_key); ?>" aria-selected="false" tabindex="-1" aria-controls="portfolio-panels" data-tab="<?php echo esc_attr($tab_key); ?>">
                <span class="portfolio-tab__label"><?php echo esc_html($portfolio_text['tab_' . $tab_key]); ?></span>
              </button>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="portfolio-groups" id="portfolio-panels" role="tabpanel" data-active="all" data-portfolio-source="cpt" data-portfolio-layout="grouped-v4">
          <?php foreach ($portfolio_project_groups as $group_key => $group_projects) : ?>
            <?php
            if (empty($group_projects)) {
                continue;
            }

            $is_landing_group = $group_key === 'landing';
            $has_more = $is_landing_group && count($group_projects) > $landing_visible_count;
            $card_index = 0;
            // Monitoring systems reuse the automation card and grid styles.
            $style_group = $group_key === 'monitoring' ? 'automation' : $group_key;
            $grid_classes = 'portfolio-grid portfolio-grid--' . $style_group . ($group_key === 'monitoring' ? ' portfolio-grid--monitoring' : '');
            ?>
            <div class="portfolio-group portfolio-group--<?php echo esc_attr($group_key); ?>" data-portfolio-panel="<?php echo esc_attr($group_key); ?>">
            <h3 class="portfolio-group__title"><?php echo esc_html($portfolio_text['group_' . $group_key]); ?></h3>
            <div class="<?php echo esc_attr($grid_classes); ?>" data-portfolio-group="<?php echo esc_attr($group_key); ?>">
              <?php foreach ($group_projects as $project_item) : ?>
                <?php
                if ($has_more && $card_index === $landing_visible_count) :
                    ?>
            </div>
            <div class="portfolio-more" id="portfolio-more-<?php echo esc_attr($group_key); ?>" inert>
              <div class="portfolio-more__inner">
                <div class="<?php echo esc_attr($grid_classes); ?>" data-portfolio-group="<?php echo esc_attr($group_key); ?>">
                    <?php
                endif;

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
                $card_index++;
                ?>
                <article
                  class="portfolio-card portfolio-card--<?php echo esc_attr($style_group); ?> <?php echo $project_live_url !== '' ? 'has-live' : ''; ?>"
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

              <?php if ($group_key === 'automation' && count($group_projects) < 2) : ?>
                <article class="portfolio-card portfolio-card--automation portfolio-card--placeholder" data-portfolio-card-group="automation">
                  <div class="portfolio-card__placeholder">
                    <span class="portfolio-card__placeholder-mark" aria-hidden="true">+</span>
                    <p class="portfolio-card__placeholder-text"><?php echo esc_html($portfolio_text['soon']); ?></p>
                  </div>
                </article>
              <?php endif; ?>
            </div>
            <?php if ($has_more) : ?>
              </div>
            </div>
            <div class="portfolio-more__actions">
              <button
                type="button"
                class="button button--ghost portfolio-more__toggle"
                aria-expanded="false"
                aria-controls="portfolio-more-<?php echo esc_attr($group_key); ?>"
                data-label-more="<?php echo esc_attr($portfolio_text['more']); ?>"
                data-label-less="<?php echo esc_attr($portfolio_text['less']); ?>"
              >
                <span class="portfolio-more__label"><?php echo esc_html($portfolio_text['more']); ?></span>
              </button>
            </div>
            <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
        <script>
          (function () {
            var root = document.getElementById('portfolio');

            if (!root) {
              return;
            }

            root.classList.add('has-js');

            var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // Accordion for landings beyond the first two
            var toggles = root.querySelectorAll('.portfolio-more__toggle');

            Array.prototype.forEach.call(toggles, function (toggle) {
              var panel = document.getElementById(toggle.getAttribute('aria-controls'));
              var label = toggle.querySelector('.portfolio-more__label');

              if (!panel || !label) {
                return;
              }

              toggle.addEventListener('click', function () {
                var willOpen = toggle.getAttribute('aria-expanded') !== 'true';

                toggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                panel.classList.toggle('is-open', willOpen);

                if (willOpen) {
                  panel.removeAttribute('inert');
                } else {
                  panel.setAttribute('inert', '');
                }

                label.textContent = willOpen ? toggle.getAttribute('data-label-less') : toggle.getAttribute('data-label-more');
              });
            });

            // Tabs: all / automation / landings / monitoring
            var list = root.querySelector('.portfolio-tabs__list');
            var thumb = root.querySelector('.portfolio-tabs__thumb');
            var groupsBox = root.querySelector('.portfolio-groups');
            var tabs = root.querySelectorAll('.portfolio-tab');
            var groups = root.querySelectorAll('.portfolio-group');

            if (!list || !thumb || !groupsBox || !tabs.length) {
              return;
            }

            function placeThumb(tab) {
              thumb.style.width = tab.offsetWidth + 'px';
              thumb.style.transform = 'translateX(' + tab.offsetLeft + 'px)';
              list.classList.add('is-ready');
            }

            function syncMore(key) {
              Array.prototype.forEach.call(root.querySelectorAll('.portfolio-more'), function (more) {
                var forcedOpen = key === 'landing';

                if (forcedOpen || more.classList.contains('is-open')) {
                  more.removeAttribute('inert');
                } else {
                  more.setAttribute('inert', '');
                }
              });
            }

            function select(key, animate) {
              var active = null;

              Array.prototype.forEach.call(tabs, function (tab) {
                var on = tab.getAttribute('data-tab') === key;

                tab.setAttribute('aria-selected', on ? 'true' : 'false');
                tab.tabIndex = on ? 0 : -1;

                if (on) {
                  active = tab;
                }
              });

              if (!active) {
                return;
              }

              placeThumb(active);
              groupsBox.setAttribute('data-active', key);
              groupsBox.setAttribute('aria-labelledby', active.id);

              Array.prototype.forEach.call(groups, function (group) {
                var show = key === 'all' || group.getAttribute('data-portfolio-panel') === key;

                group.hidden = !show;

                if (show && animate && !reduceMotion && group.animate) {
                  group.animate(
                    [{ opacity: 0, transform: 'translateY(14px)' }, { opacity: 1, transform: 'none' }],
                    { duration: 420, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' }
                  );
                }
              });

              syncMore(key);

              if (animate && active.scrollIntoView) {
                active.scrollIntoView({ inline: 'center', block: 'nearest', behavior: reduceMotion ? 'auto' : 'smooth' });
              }
            }

            Array.prototype.forEach.call(tabs, function (tab, index) {
              tab.addEventListener('click', function () {
                select(tab.getAttribute('data-tab'), true);
              });

              tab.addEventListener('keydown', function (event) {
                var next = null;

                if (event.key === 'ArrowRight') {
                  next = tabs[(index + 1) % tabs.length];
                } else if (event.key === 'ArrowLeft') {
                  next = tabs[(index - 1 + tabs.length) % tabs.length];
                } else if (event.key === 'Home') {
                  next = tabs[0];
                } else if (event.key === 'End') {
                  next = tabs[tabs.length - 1];
                }

                if (next) {
                  event.preventDefault();
                  next.focus();
                  select(next.getAttribute('data-tab'), true);
                }
              });
            });

            function currentTab() {
              return list.querySelector('.portfolio-tab[aria-selected="true"]');
            }

            window.addEventListener('resize', function () {
              var tab = currentTab();

              if (tab) {
                placeThumb(tab);
              }
            });

            if (document.fonts && document.fonts.ready) {
              document.fonts.ready.then(function () {
                var tab = currentTab();

                if (tab) {
                  placeThumb(tab);
                }
              });
            }

            select('all', false);
          })();
        </script>
      <?php else : ?>
        <div class="portfolio-grid" data-portfolio-grid aria-live="polite"></div>
      <?php endif; ?>
    </section>
