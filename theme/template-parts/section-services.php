<?php
/**
 * Services section.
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

$services_label = $get_home_field('services_label', 'Services');
$services_title = $get_home_field('services_title', 'С какими задачами я помогаю');
$services_lead = $get_home_field(
    'services_lead',
    'Помогаю собрать понятную систему: от первого клика по рекламе до заявки, обработки данных и дальнейшего развития сайта.'
);
$services_more_label = $get_home_field('services_more_label', 'Что это?');

$services_cards = [
    [
        'icon' => 'landing',
        'title' => $get_home_field('service_1_title', 'Лендинги под заявки'),
        'text' => $get_home_field('service_1_text', 'Посадочные страницы для рекламы, теста идеи, услуги или продукта.'),
        'explain' => $get_home_field(
            'service_1_explain',
            'Одностраничные сайты для рекламы, продажи услуги, теста идеи или личного портфолио.'
        ),
    ],
    [
        'icon' => 'automation',
        'title' => $get_home_field('service_2_title', 'AI-автоматизация'),
        'text' => $get_home_field('service_2_text', 'Workflow через n8n / Make для рутины, уведомлений, заявок и данных.'),
        'explain' => $get_home_field(
            'service_2_explain',
            'Сценарии, которые берут рутинные действия на себя.'
        ),
    ],
    [
        'icon' => 'integrations',
        'title' => $get_home_field('service_3_title', 'Интеграции сервисов'),
        'text' => $get_home_field('service_3_text', 'Telegram, WhatsApp, CRM, Google Sheets и Notion в одной логике.'),
        'explain' => $get_home_field(
            'service_3_explain',
            'Соединяю инструменты в одну понятную систему, чтобы данные не терялись.'
        ),
    ],
    [
        'icon' => 'api',
        'title' => $get_home_field('service_4_title', 'API-связки'),
        'text' => $get_home_field('service_4_text', 'Соединяю инструменты, когда стандартной интеграции уже недостаточно.'),
        'explain' => $get_home_field(
            'service_4_explain',
            'API помогает разным сервисам обмениваться данными.'
        ),
    ],
    [
        'icon' => 'data',
        'title' => $get_home_field('service_5_title', 'Данные и таблицы'),
        'text' => $get_home_field('service_5_text', 'Сбор, распределение, подсчеты и контроль данных в таблицах и базах.'),
        'explain' => $get_home_field(
            'service_5_explain',
            'Настраиваю сбор, распределение и обработку данных в таблицах или базах.'
        ),
    ],
    [
        'icon' => 'wp',
        'title' => $get_home_field('service_6_title', 'WordPress-ready'),
        'text' => $get_home_field('service_6_text', 'Структура секций и контента, которую проще перенести в тему WordPress.'),
        'explain' => $get_home_field(
            'service_6_explain',
            'Строю структуру сайта так, чтобы позже её было проще перенести в WordPress.'
        ),
    ],
];
?>
      <section class="services-section section-shell reveal-on-scroll" id="services" aria-labelledby="services-title">
        <div class="section-heading">
          <p class="eyebrow"><?php echo esc_html($services_label); ?></p>
          <h2 id="services-title"><?php echo esc_html($services_title); ?></h2>
          <p>
            <?php echo esc_html($services_lead); ?>
          </p>
        </div>

        <div class="service-grid">
          <?php foreach ($services_cards as $service_card) : ?>
            <article class="service-card" data-tooltip="<?php echo esc_attr($service_card['explain']); ?>">
              <span class="service-icon service-icon--<?php echo esc_attr($service_card['icon']); ?>" aria-hidden="true"></span>
              <h3><?php echo esc_html($service_card['title']); ?></h3>
              <p><?php echo esc_html($service_card['text']); ?></p>
              <button class="service-more" type="button" data-tooltip-toggle aria-expanded="false">
                <?php echo esc_html($services_more_label); ?>
              </button>
              <p class="service-explain">
                <?php echo esc_html($service_card['explain']); ?>
              </p>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
