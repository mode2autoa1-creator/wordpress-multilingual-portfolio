<?php
/**
 * Contact section.
 *
 * Sends requests through the theme AJAX handler, which uses wp_mail().
 */

if (!defined('ABSPATH')) {
    exit;
}

$page_id = get_queried_object_id();
$current_lang_slug = function_exists('pll_current_language') ? pll_current_language('slug') : '';

if (!$page_id && function_exists('pll_get_post')) {
    $front_page_id = (int) get_option('page_on_front');

    if ($front_page_id && $current_lang_slug) {
        $translated_front_page_id = pll_get_post($front_page_id, $current_lang_slug);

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

    if ($value === null || $value === false || $value === '' || is_array($value)) {
        return $fallback;
    }

    return $value;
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

$contact_static_lang = $current_lang_slug === 'uk' ? 'ua' : $current_lang_slug;
$contact_static_texts = array(
    'ru' => array(
        'options' => array(
            'landing' => 'Лендинг',
            'automation' => 'Автоматизация',
            'integration' => 'Интеграция сервисов',
            'consultation' => 'Консультация',
            'other' => 'Другое',
        ),
        'privacy_link' => 'политикой конфиденциальности.',
        'success' => 'Спасибо! Ваша заявка отправлена. Скоро я свяжусь с вами.',
        'error' => 'Не удалось отправить заявку. Напишите мне напрямую в Telegram, WhatsApp или на email.',
    ),
    'ua' => array(
        'options' => array(
            'landing' => 'Лендінг',
            'automation' => 'Автоматизація',
            'integration' => 'Інтеграція сервісів',
            'consultation' => 'Консультація',
            'other' => 'Інше',
        ),
        'privacy_link' => 'політикою конфіденційності.',
        'success' => 'Дякую! Вашу заявку надіслано. Я скоро зв’яжуся з вами.',
        'error' => 'Не вдалося надіслати заявку. Напишіть мені напряму в Telegram, WhatsApp або на email.',
    ),
    'en' => array(
        'options' => array(
            'landing' => 'Landing',
            'automation' => 'Automation',
            'integration' => 'Service integration',
            'consultation' => 'Consultation',
            'other' => 'Other',
        ),
        'privacy_link' => 'Privacy Policy.',
        'success' => 'Thank you! Your request has been sent. I’ll contact you soon.',
        'error' => 'The request could not be sent. Message me directly on Telegram, WhatsApp or by email.',
    ),
);

$contact_static = $contact_static_texts[$contact_static_lang] ?? $contact_static_texts['ru'];

$render_text_with_breaks = static function ($value): string {
    return nl2br(esc_html(wp_strip_all_tags((string) $value)), false);
};

$render_privacy_text = static function ($value, $privacy_url, $fallback_link_text): string {
    $privacy_text = trim(wp_strip_all_tags((string) $value));
    $privacy_text = str_replace(array('&nbsp;', "\xc2\xa0"), ' ', $privacy_text);
    $phrases = array(
        'политикой конфиденциальности.',
        'политикой конфиденциальности',
        'Политикой конфиденциальности.',
        'Политикой конфиденциальности',
        'політикою конфіденційності.',
        'політикою конфіденційності',
        'Політикою конфіденційності.',
        'Політикою конфіденційності',
        'Privacy Policy.',
        'Privacy Policy',
    );

    foreach ($phrases as $phrase) {
        $position = strpos($privacy_text, $phrase);

        if ($position === false) {
            continue;
        }

        $before = substr($privacy_text, 0, $position);
        $matched = substr($privacy_text, $position, strlen($phrase));
        $after = substr($privacy_text, $position + strlen($phrase));

        return esc_html($before)
            . '<a href="' . esc_url($privacy_url) . '">'
            . str_replace(' ', '&nbsp;', esc_html($matched))
            . '</a>'
            . esc_html($after);
    }

    return esc_html($privacy_text)
        . ' <a href="' . esc_url($privacy_url) . '">'
        . str_replace(' ', '&nbsp;', esc_html($fallback_link_text))
        . '</a>';
};

$contact_label = $get_home_field('contact_label', 'CONTACT / СВЯЗЬ');
$contact_title = wp_strip_all_tags(
    (string) $get_home_field('contact_title', 'Есть задача? Давайте разберём, как её лучше решить')
);
$contact_title_lines = $split_lines($contact_title);

if (empty($contact_title_lines)) {
    $contact_title_lines = array('Есть задача? Давайте разберём, как её лучше решить');
}

$contact_lead = $get_home_field(
    'contact_lead',
    'Опишите коротко, что нужно: лендинг, автоматизация, интеграция сервисов или улучшение текущего процесса. Я посмотрю задачу и предложу понятный следующий шаг.'
);
$contact_direct_text = $get_home_field(
    'contact_direct_text',
    'Можно не заполнять форму — просто напишите мне напрямую.'
);
$contact_telegram_text = $get_home_field('contact_telegram_text', 'Написать в Telegram');
$contact_whatsapp_text = $get_home_field('contact_whatsapp_text', 'Написать в WhatsApp');
$contact_email_text = $get_home_field('contact_email_text', 'Email');

$contact_name_label = $get_home_field('contact_name_label', 'Имя');
$contact_contact_label = $get_home_field('contact_contact_label', 'Email или Telegram');
$contact_task_label = $get_home_field('contact_task_label', 'Что нужно сделать?');
$contact_select_placeholder = $get_home_field('contact_select_placeholder', 'Выберите вариант');
$contact_privacy_text = $get_home_field(
    'contact_privacy_text',
    'Я согласен с обработкой данных и политикой конфиденциальности.'
);
$contact_submit_text = $get_home_field('contact_submit_text', 'Отправить заявку');
$privacy_url = function_exists('solution_studio_localized_privacy_url')
    ? solution_studio_localized_privacy_url()
    : home_url('/privacy/');
?>
      <section class="contact-section section-shell reveal-on-scroll" id="contacts" aria-labelledby="contact-title">
        <div class="contact-panel">
          <div class="contact-copy">
            <p class="eyebrow"><?php echo esc_html($contact_label); ?></p>
            <h2 id="contact-title">
              <?php foreach ($contact_title_lines as $contact_title_line) : ?>
                <span class="title-line"><?php echo esc_html($contact_title_line); ?></span>
              <?php endforeach; ?>
            </h2>
            <p>
              <?php echo $render_text_with_breaks($contact_lead); ?>
            </p>
          </div>

          <form class="contact-form" id="contact-form" data-contact-form data-form-type="footer" method="post">
            <div class="form-grid">
              <label class="form-field">
                <span><?php echo esc_html($contact_name_label); ?></span>
                <input
                  type="text"
                  name="your-name"
                  autocomplete="name"
                  required
                  placeholder=""
                />
              </label>

              <label class="form-field">
                <span><?php echo esc_html($contact_contact_label); ?></span>
                <input
                  type="text"
                  name="your-contact"
                  autocomplete="email"
                  required
                  placeholder=""
                />
              </label>
            </div>

            <label class="form-field">
              <span><?php echo esc_html($contact_task_label); ?></span>
              <select name="your-service" required>
                <option value=""><?php echo esc_html($contact_select_placeholder); ?></option>
                <option value="landing"><?php echo esc_html($contact_static['options']['landing']); ?></option>
                <option value="automation"><?php echo esc_html($contact_static['options']['automation']); ?></option>
                <option value="integration"><?php echo esc_html($contact_static['options']['integration']); ?></option>
                <option value="consultation"><?php echo esc_html($contact_static['options']['consultation']); ?></option>
                <option value="other"><?php echo esc_html($contact_static['options']['other']); ?></option>
              </select>
            </label>

            <label class="privacy-check">
              <input type="checkbox" name="privacy-consent" value="1" required />
              <span>
                <?php echo $render_privacy_text($contact_privacy_text, $privacy_url, $contact_static['privacy_link']); ?>
              </span>
            </label>

            <button class="button button--primary contact-submit" type="submit">
              <?php echo esc_html($contact_submit_text); ?>
            </button>

            <p
              class="contact-form__status"
              data-contact-status
              data-success-text="<?php echo esc_attr($contact_static['success']); ?>"
              data-error-text="<?php echo esc_attr($contact_static['error']); ?>"
              hidden
            >
              <?php echo esc_html($contact_static['success']); ?>
            </p>
          </form>

          <div class="contact-direct">
            <p><?php echo $render_text_with_breaks($contact_direct_text); ?></p>
            <div class="contact-buttons">
              <a
                class="contact-link"
                href="https://t.me/your_handle"
                target="_blank"
                rel="noopener"
                data-contact-channel="telegram"
                data-contact-placement="footer"
              >
                <?php echo esc_html($contact_telegram_text); ?>
              </a>
              <a
                class="contact-link"
                href="https://wa.me/<WHATSAPP_NUMBER>"
                target="_blank"
                rel="noopener"
                data-contact-channel="whatsapp"
                data-contact-placement="footer"
              >
                <?php echo esc_html($contact_whatsapp_text); ?>
              </a>
              <a
                class="contact-link"
                href="mailto:hello@example.com"
                data-contact-channel="email"
                data-contact-placement="footer"
              ><?php echo esc_html($contact_email_text); ?></a>
            </div>
          </div>
        </div>
      </section>
