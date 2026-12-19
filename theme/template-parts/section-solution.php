<?php
/**
 * Solution flow section.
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

$solution_label = $get_home_field('solution_label', 'Flow');
$solution_title = $get_home_field('solution_title', 'Как я это решаю');
$solution_lead = $get_home_field(
    'solution_lead',
    'Выстраиваю путь заявки так, чтобы клиент не терялся, данные попадали в нужные сервисы, а команда видела понятный процесс.'
);
$solution_hint = $get_home_field('solution_hint', 'листайте →');
$solution_summary = $get_home_field('solution_summary', 'Так заявка не просто приходит — она попадает в систему.');

$solution_steps = [
    [
        'title' => $get_home_field('solution_step_1_title', 'Реклама'),
        'text' => $get_home_field('solution_step_1_text', 'Приводим целевой трафик на понятный оффер.'),
        'accent' => false,
    ],
    [
        'title' => $get_home_field('solution_step_2_title', 'Лендинг'),
        'text' => $get_home_field('solution_step_2_text', 'Объясняем услугу, снимаем сомнения и ведём к заявке.'),
        'accent' => false,
    ],
    [
        'title' => $get_home_field('solution_step_3_title', 'Форма'),
        'text' => $get_home_field('solution_step_3_text', 'Собираем контакт и ключевые данные без лишних шагов.'),
        'accent' => false,
    ],
    [
        'title' => $get_home_field('solution_step_4_title', 'Telegram / CRM / Google Sheets'),
        'text' => $get_home_field('solution_step_4_text', 'Передаём заявку туда, где с ней удобно работать.'),
        'accent' => false,
    ],
    [
        'title' => $get_home_field('solution_step_5_title', 'Обработка заявки'),
        'text' => $get_home_field('solution_step_5_text', 'Менеджер получает контекст, напоминания и следующий шаг.'),
        'accent' => true,
    ],
];
?>
      <section class="flow-section section-shell reveal-on-scroll" id="process" aria-labelledby="flow-title">
        <div class="section-heading">
          <p class="eyebrow"><?php echo esc_html($solution_label); ?></p>
          <h2 id="flow-title"><?php echo esc_html($solution_title); ?></h2>
          <p>
            <?php echo esc_html($solution_lead); ?>
          </p>
        </div>

        <p class="flow-hint"><?php echo esc_html($solution_hint); ?></p>
        <div class="flow-map" aria-label="Lead processing flow">
          <?php foreach ($solution_steps as $solution_step) : ?>
            <article class="flow-node<?php echo $solution_step['accent'] ? ' flow-node--accent' : ''; ?>">
              <h3><?php echo esc_html($solution_step['title']); ?></h3>
              <p><?php echo esc_html($solution_step['text']); ?></p>
            </article>
          <?php endforeach; ?>
        </div>

        <p class="flow-summary"><?php echo esc_html($solution_summary); ?></p>
      </section>
