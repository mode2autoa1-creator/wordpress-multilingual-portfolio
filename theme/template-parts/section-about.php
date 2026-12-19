<?php
/**
 * About and skills section.
 *
 * Editable via SCF fields on translated Home pages.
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

$get_home_field_raw = static function ($field_name, $fallback = '') use ($page_id) {
    if (!function_exists('get_field')) {
        return $fallback;
    }

    $value = get_field($field_name, $page_id);

    if ($value === null || $value === false || $value === '') {
        return $fallback;
    }

    return $value;
};

$normalize_image = static function ($value, string $fallback_alt): array {
    if (empty($value)) {
        return array();
    }

    if (is_numeric($value)) {
        $attachment_id = (int) $value;
        $url = wp_get_attachment_image_url($attachment_id, 'full');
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
        $url = $value['url'] ?? ($attachment_id ? wp_get_attachment_image_url($attachment_id, 'full') : '');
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

$split_lines = static function (string $value): array {
    return array_values(
        array_filter(
            array_map(
                'trim',
                preg_split('/\r\n|\r|\n/', $value)
            )
        )
    );
};

$about_label = $get_home_field('about_label', 'ABOUT / ОБО МНЕ');
$about_title = $get_home_field('about_title', 'Я соединяю лендинги, автоматизацию и бизнес-логику');
$about_texts = array(
    $get_home_field(
        'about_text_1',
        'Я смотрю на сайт не только как на визуальный экран, а как на путь клиента: от первого касания и оффера до заявки, обработки обращения и следующего шага.'
    ),
    $get_home_field(
        'about_text_2',
        'Опыт в продажах помогает видеть, где человек сомневается, что мешает оставить заявку и какие блоки должны работать на доверие, CTA и понятную структуру предложения.'
    ),
    $get_home_field(
        'about_text_3',
        'А автоматизация через n8n, Make, Telegram, CRM, Google Sheets, API и базы данных помогает убрать ручную рутину: заявки быстрее попадают в работу, данные не теряются, а процессы становятся прозрачнее.'
    ),
);

$about_image_alt = $get_home_field(
    'about_image_alt',
    'Павло, специалист по лендингам, бизнес-процессам и AI-автоматизации'
);
$about_image = $normalize_image($get_home_field_raw('about_image'), $about_image_alt);

$about_cards = array(
    array(
        'title' => $get_home_field('about_card_1_title', 'Sales mindset'),
        'text' => $get_home_field(
            'about_card_1_text',
            'Собираю структуру вокруг оффера, возражений, CTA и пути клиента.'
        ),
    ),
    array(
        'title' => $get_home_field('about_card_2_title', 'Automation logic'),
        'text' => $get_home_field(
            'about_card_2_text',
            'Продумываю, куда попадает заявка, кто её обрабатывает и какие данные нужно передать дальше.'
        ),
    ),
    array(
        'title' => $get_home_field('about_card_3_title', 'WordPress-ready structure'),
        'text' => $get_home_field(
            'about_card_3_text',
            'Делаю секции и тексты так, чтобы сайт было проще перенести и редактировать дальше.'
        ),
    ),
);

$about_skills_title = $get_home_field('about_skills_title', 'Skills');
$about_skills_text = $get_home_field(
    'about_skills_text',
    'Основной фокус — лендинги, заявки, автоматизация и рабочие процессы. HTML / CSS / JavaScript использую как техническую основу для реализации.'
);
$about_skills_list = $split_lines(
    $get_home_field(
        'about_skills_list',
        "Landing page strategy\nWordPress-ready structure\nn8n\nMake\nTelegram bots\nAPI integrations\nGoogle Sheets\nNotion\nCRM integrations\nDatabases\nAI automation\nCodex\nClaude Code\nHTML / CSS / JavaScript"
    )
);
?>
      <section class="about-section section-shell reveal-on-scroll" id="about" aria-labelledby="about-title">
        <div class="about-layout">
          <div class="about-copy">
            <div class="section-heading">
              <p class="eyebrow"><?php echo esc_html($about_label); ?></p>
              <h2 id="about-title">
                <?php echo esc_html($about_title); ?>
              </h2>
            </div>

            <div class="about-text">
              <?php foreach ($about_texts as $about_text) : ?>
                <?php if (trim($about_text) !== '') : ?>
                  <p><?php echo esc_html($about_text); ?></p>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>

            <div class="about-trust-grid" aria-label="Trust markers">
              <?php foreach ($about_cards as $about_card) : ?>
                <article class="about-trust-card">
                  <span class="about-trust-card__mark" aria-hidden="true"></span>
                  <h3><?php echo esc_html($about_card['title']); ?></h3>
                  <p>
                    <?php echo esc_html($about_card['text']); ?>
                  </p>
                </article>
              <?php endforeach; ?>
            </div>
          </div>

          <aside class="about-visual" aria-label="<?php echo esc_attr($about_image_alt); ?>">
            <div class="about-photo-frame">
              <?php if (!empty($about_image['url'])) : ?>
                <img
                  src="<?php echo esc_url($about_image['url']); ?>"
                  alt="<?php echo esc_attr($about_image['alt'] ?: $about_image_alt); ?>"
                  width="1122"
                  height="1402"
                  loading="lazy"
                  decoding="async"
                />
              <?php else : ?>
                <picture>
                  <source srcset="<?php echo esc_url(solution_studio_image_uri('optimized/personal-photo-about.jpg')); ?>" type="image/jpeg" />
                  <img
                    src="<?php echo esc_url(solution_studio_image_uri('personal-photo-about.png')); ?>"
                    alt="<?php echo esc_attr($about_image_alt); ?>"
                    width="1122"
                    height="1402"
                    loading="lazy"
                    decoding="async"
                  />
                </picture>
              <?php endif; ?>
            </div>
            <div class="about-floating-card about-floating-card--top floating-card">
              <span class="card-node" aria-hidden="true"></span>
              <strong>Lead path</strong>
              <small>Оффер → заявка</small>
            </div>
            <div class="about-floating-card about-floating-card--bottom floating-card">
              <span class="card-node" aria-hidden="true"></span>
              <strong>AI flow</strong>
              <small>n8n · Make · API</small>
            </div>
          </aside>
        </div>

        <div class="skills-panel" aria-labelledby="skills-title">
          <div class="skills-heading">
            <h3 id="skills-title"><?php echo esc_html($about_skills_title); ?></h3>
            <p>
              <?php echo esc_html($about_skills_text); ?>
            </p>
          </div>

          <div class="skills-grid" aria-label="Skills list">
            <?php foreach ($about_skills_list as $skill_item) : ?>
              <?php
              $skill_class = trim($skill_item) === 'HTML / CSS / JavaScript'
                  ? 'skill-chip skill-chip--foundation'
                  : 'skill-chip';
              ?>
              <span class="<?php echo esc_attr($skill_class); ?>"><?php echo esc_html($skill_item); ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
