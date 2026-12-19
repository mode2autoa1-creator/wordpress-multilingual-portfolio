<?php
/**
 * Work process section.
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

$process_label = $get_home_field('process_label', 'PROCESS / ЭТАПЫ РАБОТЫ');
$process_title = $get_home_field('process_title', 'От идеи до готового решения — по понятным этапам');
$process_lead = $get_home_field(
    'process_lead',
    'Я не начинаю с хаотичной разработки. Сначала разбираю задачу, выстраиваю логику, потом собираю сайт, автоматизацию или связку инструментов под конкретный бизнес-процесс.'
);

$process_steps = array(
    array(
        'number' => '01',
        'title' => $get_home_field('process_step_1_title', 'Разбор задачи'),
        'text' => $get_home_field(
            'process_step_1_text',
            'Понимаем, что нужно бизнесу: лендинг, автоматизация, связка сервисов или улучшение текущего процесса.'
        ),
        'accent' => false,
    ),
    array(
        'number' => '02',
        'title' => $get_home_field('process_step_2_title', 'Структура и логика'),
        'text' => $get_home_field(
            'process_step_2_text',
            'Определяем путь клиента, ключевые блоки, CTA, данные, сервисы и точки автоматизации.'
        ),
        'accent' => false,
    ),
    array(
        'number' => '03',
        'title' => $get_home_field('process_step_3_title', 'Прототип / дизайн-направление'),
        'text' => $get_home_field(
            'process_step_3_text',
            'Фиксируем визуальный стиль, структуру секций, референсы и удобство для desktop/mobile.'
        ),
        'accent' => false,
    ),
    array(
        'number' => '04',
        'title' => $get_home_field('process_step_4_title', 'Разработка'),
        'text' => $get_home_field(
            'process_step_4_text',
            'Собираю сайт или workflow аккуратно, с чистой структурой, адаптивом и будущей возможностью переноса в WordPress.'
        ),
        'accent' => false,
    ),
    array(
        'number' => '05',
        'title' => $get_home_field('process_step_5_title', 'Интеграции и автоматизация'),
        'text' => $get_home_field(
            'process_step_5_text',
            'Подключаю формы, Telegram, Google Sheets, CRM, API, n8n / Make или другие нужные сервисы.'
        ),
        'accent' => false,
    ),
    array(
        'number' => '06',
        'title' => $get_home_field('process_step_6_title', 'Тестирование и запуск'),
        'text' => $get_home_field(
            'process_step_6_text',
            'Проверяем мобильную версию, формы, скорость, сценарии заявок и готовность к рекламе.'
        ),
        'accent' => true,
    ),
);
?>
      <section class="work-process-section section-shell reveal-on-scroll" id="work-process" aria-labelledby="work-process-title">
        <div class="work-process-layout">
          <div class="work-process-intro">
            <div class="section-heading">
              <p class="eyebrow"><?php echo esc_html($process_label); ?></p>
              <h2 id="work-process-title">
                <?php echo esc_html($process_title); ?>
              </h2>
              <p>
                <?php echo esc_html($process_lead); ?>
              </p>
            </div>

            <div class="process-signal" aria-hidden="true">
              <span></span>
              <span></span>
              <span></span>
            </div>
          </div>

          <div class="work-process-timeline" aria-label="Project process steps">
            <?php foreach ($process_steps as $process_step) : ?>
              <article class="process-step<?php echo !empty($process_step['accent']) ? ' process-step--accent' : ''; ?>">
                <span class="process-step__number"><?php echo esc_html($process_step['number']); ?></span>
                <div class="process-step__body">
                  <h3><?php echo esc_html($process_step['title']); ?></h3>
                  <p>
                    <?php echo esc_html($process_step['text']); ?>
                  </p>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
