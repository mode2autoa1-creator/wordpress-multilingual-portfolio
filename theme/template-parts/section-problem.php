<?php
/**
 * Problem section.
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

$problem_label = $get_home_field('problem_label', 'Process leaks');
$problem_title = $get_home_field('problem_title', 'Где бизнес теряет заявки, время и деньги');
$problem_lead = $get_home_field(
    'problem_lead',
    'Часто проблема не в рекламе и не в продукте. Клиенты теряются между формой, мессенджерами, таблицами, менеджерами и ручными процессами.'
);
$problem_summary = $get_home_field(
    'problem_summary',
    'Первый шаг — разобрать путь клиента: от клика по рекламе до заявки, ответа менеджера, CRM, повторного касания и финального результата.'
);
$problem_cta_text = $get_home_field('problem_cta_text', 'Разобрать мой процесс');
$problem_cta_link = $get_home_field('problem_cta_link', '#contacts');

$problem_cards = [
    [
        'title' => $get_home_field('problem_1_title', 'Заявки теряются'),
        'text' => $get_home_field(
            'problem_1_text',
            'Клиент оставил заявку, но менеджер ответил поздно или забыл вернуться. Без системы часть обращений просто исчезает.'
        ),
    ],
    [
        'title' => $get_home_field('problem_2_title', 'Медленная реакция'),
        'text' => $get_home_field(
            'problem_2_text',
            'Если клиент долго ждёт ответа, он уходит к конкуренту. Скорость первого контакта напрямую влияет на шанс закрыть сделку.'
        ),
    ],
    [
        'title' => $get_home_field('problem_3_title', 'Хаос в мессенджерах'),
        'text' => $get_home_field(
            'problem_3_text',
            'Переписки ведутся в личных Telegram или WhatsApp. При смене менеджера теряется история общения и клиентская база.'
        ),
    ],
    [
        'title' => $get_home_field('problem_4_title', 'Нет повторных касаний'),
        'text' => $get_home_field(
            'problem_4_text',
            'Клиент сказал “я подумаю” — и сделка зависла. Без задач и напоминаний тёплые заявки не доводятся до результата.'
        ),
    ],
    [
        'title' => $get_home_field('problem_5_title', 'Ручная работа забирает часы'),
        'text' => $get_home_field(
            'problem_5_text',
            'Данные переносятся из чатов в таблицы, из таблиц в CRM, из CRM в отчёты. Это долго и часто приводит к ошибкам.'
        ),
    ],
    [
        'title' => $get_home_field('problem_6_title', 'Деньги утекают незаметно'),
        'text' => $get_home_field(
            'problem_6_text',
            'Реклама работает, заявки идут, но из-за слабой обработки, хаоса в учёте и лишних сервисов бизнес не видит реальную картину.'
        ),
    ],
];
?>
      <section class="pain-section section-shell reveal-on-scroll" aria-labelledby="pain-title">
        <div class="pain-panel">
          <div class="section-heading section-heading--dark">
            <p class="eyebrow"><?php echo esc_html($problem_label); ?></p>
            <h2 id="pain-title"><?php echo esc_html($problem_title); ?></h2>
            <p>
              <?php echo esc_html($problem_lead); ?>
            </p>
          </div>

          <div class="pain-grid">
            <?php foreach ($problem_cards as $problem_card) : ?>
              <article class="pain-card">
                <h3><?php echo esc_html($problem_card['title']); ?></h3>
                <p><?php echo esc_html($problem_card['text']); ?></p>
              </article>
            <?php endforeach; ?>
          </div>

          <div class="pain-summary">
            <p>
              <?php echo esc_html($problem_summary); ?>
            </p>
            <a class="button button--primary" href="<?php echo esc_url($problem_cta_link); ?>">
              <?php echo esc_html($problem_cta_text); ?>
            </a>
          </div>
        </div>
      </section>
