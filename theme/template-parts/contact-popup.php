<?php
/**
 * Contact popup.
 *
 * Editable via SCF fields on translated Home pages.
 */

if (!defined('ABSPATH')) {
    exit;
}

$current_lang_slug = function_exists('pll_current_language') ? pll_current_language('slug') : '';
$page_id = get_queried_object_id();

// The popup is global, so non-home templates read fields from the translated Home page.
if (!is_front_page()) {
    $page_id = 0;
}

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

$popup_static_lang = $current_lang_slug === 'uk' ? 'ua' : $current_lang_slug;
$popup_static_texts = array(
    'ru' => array(
        'close' => 'Закрыть форму',
        'options' => array(
            'landing' => 'Лендинг',
            'automation' => 'Автоматизация',
            'integration' => 'Интеграция сервисов',
            'consultation' => 'Консультация',
            'other' => 'Другое',
        ),
        'privacy_link' => 'политикой конфиденциальности.',
        'description_label' => 'Краткое описание задачи — необязательно',
        'success' => 'Спасибо! Ваша заявка отправлена. Скоро я свяжусь с вами.',
        'error' => 'Не удалось отправить заявку. Напишите мне напрямую в Telegram, WhatsApp или на email.',
    ),
    'ua' => array(
        'close' => 'Закрити форму',
        'options' => array(
            'landing' => 'Лендінг',
            'automation' => 'Автоматизація',
            'integration' => 'Інтеграція сервісів',
            'consultation' => 'Консультація',
            'other' => 'Інше',
        ),
        'privacy_link' => 'політикою конфіденційності.',
        'description_label' => 'Короткий опис задачі — необов’язково',
        'success' => 'Дякую! Вашу заявку надіслано. Я скоро зв’яжуся з вами.',
        'error' => 'Не вдалося надіслати заявку. Напишіть мені напряму в Telegram, WhatsApp або на email.',
    ),
    'en' => array(
        'close' => 'Close form',
        'options' => array(
            'landing' => 'Landing',
            'automation' => 'Automation',
            'integration' => 'Service integration',
            'consultation' => 'Consultation',
            'other' => 'Other',
        ),
        'privacy_link' => 'Privacy Policy.',
        'description_label' => 'Brief project description — optional',
        'success' => 'Thank you! Your request has been sent. I’ll contact you soon.',
        'error' => 'The request could not be sent. Message me directly on Telegram, WhatsApp or by email.',
    ),
);

$popup_static = $popup_static_texts[$popup_static_lang] ?? $popup_static_texts['ru'];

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

$popup_label = $get_home_field('popup_label', 'CONTACT / СВЯЗЬ');
$popup_title = wp_strip_all_tags((string) $get_home_field('popup_title', 'Обсудить проект'));
$popup_title_lines = $split_lines($popup_title);

if (empty($popup_title_lines)) {
    $popup_title_lines = array('Обсудить проект');
}

$popup_name_label = $get_home_field('popup_name_label', 'Имя');
$popup_contact_label = $get_home_field('popup_contact_label', 'Email или Telegram');
$popup_task_label = $get_home_field('popup_task_label', 'Что нужно сделать?');
$popup_select_placeholder = $get_home_field('popup_select_placeholder', 'Выберите вариант');
$popup_message_label = $get_home_field('popup_description_label', $popup_static['description_label']);
$popup_privacy_text = $get_home_field(
    'popup_privacy_text',
    'Я согласен с обработкой данных и политикой конфиденциальности.'
);
$popup_submit_text = $get_home_field('popup_submit_text', 'Отправить заявку');
$privacy_url = function_exists('solution_studio_localized_privacy_url')
    ? solution_studio_localized_privacy_url()
    : home_url('/privacy/');

$contact_first_texts = array(
    'ru' => array(
        'close' => 'Закрыть окно',
        'title' => 'Как удобнее связаться?',
        'description' => 'Выберите удобный канал — отвечу лично.',
        'telegram_note' => 'Быстрый вопрос',
        'whatsapp_note' => 'Сообщение или голосовой',
        'email_note' => 'Подробное описание',
        'telegram_aria' => 'Открыть Telegram — быстрый вопрос',
        'whatsapp_aria' => 'Открыть WhatsApp — сообщение или голосовой',
        'email_aria' => 'Написать на email — подробное описание',
    ),
    'ua' => array(
        'close' => 'Закрити вікно',
        'title' => 'Як зручніше зв’язатися?',
        'description' => 'Оберіть зручний канал — відповім особисто.',
        'telegram_note' => 'Швидке запитання',
        'whatsapp_note' => 'Повідомлення або голосове',
        'email_note' => 'Детальний опис',
        'telegram_aria' => 'Відкрити Telegram — швидке запитання',
        'whatsapp_aria' => 'Відкрити WhatsApp — повідомлення або голосове',
        'email_aria' => 'Написати на email — детальний опис',
    ),
    'en' => array(
        'close' => 'Close window',
        'title' => 'How would you like to connect?',
        'description' => 'Choose the channel that works best — I’ll reply personally.',
        'telegram_note' => 'Quick question',
        'whatsapp_note' => 'Message or voice note',
        'email_note' => 'Detailed brief',
        'telegram_aria' => 'Open Telegram — quick question',
        'whatsapp_aria' => 'Open WhatsApp — message or voice note',
        'email_aria' => 'Send an email — detailed brief',
    ),
);
$contact_first_text = $contact_first_texts[$popup_static_lang] ?? $contact_first_texts['ru'];
?>
    <div class="contact-modal contact-choice-modal" data-header-contact-modal hidden>
      <button
        class="contact-modal__overlay"
        type="button"
        data-header-contact-modal-close
        aria-label="<?php echo esc_attr($contact_first_text['close']); ?>"
      ></button>

      <div
        class="contact-modal__dialog contact-choice-modal__dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="header-contact-modal-title"
        aria-describedby="header-contact-modal-description"
      >
        <div class="contact-modal__top">
          <p class="eyebrow"><?php echo esc_html($popup_label); ?></p>
          <button
            class="contact-modal__close"
            type="button"
            data-header-contact-modal-close
            aria-label="<?php echo esc_attr($contact_first_text['close']); ?>"
          >×</button>
        </div>

        <div class="contact-modal__copy contact-choice-modal__copy">
          <h2 id="header-contact-modal-title"><?php echo esc_html($contact_first_text['title']); ?></h2>
          <p id="header-contact-modal-description"><?php echo esc_html($contact_first_text['description']); ?></p>
        </div>

        <div class="contact-choice-grid">
          <a
            class="contact-choice-card contact-choice-card--telegram"
            href="https://t.me/your_handle"
            target="_blank"
            rel="noopener"
            data-header-contact-card
            data-contact-channel="telegram"
            data-contact-placement="header-popup"
            aria-label="<?php echo esc_attr($contact_first_text['telegram_aria']); ?>"
          >
            <span class="contact-choice-card__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" focusable="false">
                <path d="M21.6 4.2 18.4 19c-.2.9-.8 1.1-1.6.7l-4.9-3.6-2.4 2.3c-.3.3-.5.5-1 .5l.4-5 9.2-8.3c.4-.4-.1-.6-.6-.3L6.1 12.4l-4.9-1.5c-1.1-.3-1.1-1.1.2-1.6L20.5 2c.9-.3 1.7.2 1.1 2.2Z" />
              </svg>
            </span>
            <span class="contact-choice-card__content">
              <strong>Telegram</strong>
              <span><?php echo esc_html($contact_first_text['telegram_note']); ?></span>
            </span>
            <span class="contact-choice-card__arrow" aria-hidden="true">↗</span>
          </a>

          <a
            class="contact-choice-card contact-choice-card--whatsapp"
            href="https://wa.me/<WHATSAPP_NUMBER>"
            target="_blank"
            rel="noopener"
            data-header-contact-card
            data-contact-channel="whatsapp"
            data-contact-placement="header-popup"
            aria-label="<?php echo esc_attr($contact_first_text['whatsapp_aria']); ?>"
          >
            <span class="contact-choice-card__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" focusable="false">
                <path d="M12 2.3a9.5 9.5 0 0 0-8.1 14.4L2.8 21l4.4-1.1A9.5 9.5 0 1 0 12 2.3Zm0 17.3a7.8 7.8 0 0 1-4-1.1l-.3-.2-2.6.7.7-2.5-.2-.3a7.8 7.8 0 1 1 6.4 3.4Zm4.3-5.8c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.6.1-.2.3-.7.8-.8 1-.1.1-.3.2-.5.1a6.4 6.4 0 0 1-3.2-2.8c-.2-.3 0-.4.1-.6l.4-.5c.1-.2.1-.3.2-.5 0-.2 0-.3-.1-.5l-.7-1.6c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.2.3-.9.9-.9 2.1 0 1.3.9 2.5 1 2.7.1.2 1.8 2.8 4.5 3.9.6.3 1.1.4 1.5.5.6.2 1.2.2 1.7.1.5-.1 1.4-.6 1.6-1.1.2-.5.2-1 .1-1.1 0-.1-.2-.2-.4-.3Z" />
              </svg>
            </span>
            <span class="contact-choice-card__content">
              <strong>WhatsApp</strong>
              <span><?php echo esc_html($contact_first_text['whatsapp_note']); ?></span>
            </span>
            <span class="contact-choice-card__arrow" aria-hidden="true">↗</span>
          </a>

          <a
            class="contact-choice-card contact-choice-card--email"
            href="mailto:hello@example.com"
            data-header-contact-card
            data-contact-channel="email"
            data-contact-placement="header-popup"
            aria-label="<?php echo esc_attr($contact_first_text['email_aria']); ?>"
          >
            <span class="contact-choice-card__icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" focusable="false">
                <path d="M4.5 5.5h15A2.5 2.5 0 0 1 22 8v8a2.5 2.5 0 0 1-2.5 2.5h-15A2.5 2.5 0 0 1 2 16V8a2.5 2.5 0 0 1 2.5-2.5Zm0 2 7.5 5 7.5-5h-15Zm15 9V9.9l-7 4.7a1 1 0 0 1-1.1 0l-6.9-4.7v6.6h15Z" />
              </svg>
            </span>
            <span class="contact-choice-card__content">
              <strong>Email</strong>
              <span><?php echo esc_html($contact_first_text['email_note']); ?></span>
            </span>
            <span class="contact-choice-card__arrow" aria-hidden="true">↗</span>
          </a>
        </div>
      </div>
    </div>

    <div class="contact-modal" data-contact-modal hidden>
      <button
        class="contact-modal__overlay"
        type="button"
        data-contact-modal-close
        aria-label="<?php echo esc_attr($popup_static['close']); ?>"
      ></button>

      <div class="contact-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="contact-modal-title">
        <div class="contact-modal__top">
          <p class="eyebrow"><?php echo esc_html($popup_label); ?></p>
          <button
            class="contact-modal__close"
            type="button"
            data-contact-modal-close
            aria-label="<?php echo esc_attr($popup_static['close']); ?>"
          >×</button>
        </div>

        <div class="contact-modal__copy">
          <h2 id="contact-modal-title">
            <?php foreach ($popup_title_lines as $popup_title_line) : ?>
              <span class="title-line"><?php echo esc_html($popup_title_line); ?></span>
            <?php endforeach; ?>
          </h2>
        </div>

        <form class="contact-form contact-form--modal" data-contact-form data-form-type="popup" method="post">
          <div class="form-grid">
            <label class="form-field">
              <span><?php echo esc_html($popup_name_label); ?></span>
              <input type="text" name="your-name" autocomplete="name" required placeholder="" />
            </label>

            <label class="form-field">
              <span><?php echo esc_html($popup_contact_label); ?></span>
              <input type="text" name="your-contact" autocomplete="email" required placeholder="" />
            </label>
          </div>

          <label class="form-field">
            <span><?php echo esc_html($popup_task_label); ?></span>
            <select name="your-service" required>
              <option value=""><?php echo esc_html($popup_select_placeholder); ?></option>
              <option value="landing"><?php echo esc_html($popup_static['options']['landing']); ?></option>
              <option value="automation"><?php echo esc_html($popup_static['options']['automation']); ?></option>
              <option value="integration"><?php echo esc_html($popup_static['options']['integration']); ?></option>
              <option value="consultation"><?php echo esc_html($popup_static['options']['consultation']); ?></option>
              <option value="other"><?php echo esc_html($popup_static['options']['other']); ?></option>
            </select>
          </label>

          <label class="form-field">
            <span><?php echo esc_html($popup_message_label); ?></span>
            <textarea name="your-message" rows="4" placeholder=""></textarea>
          </label>

          <label class="privacy-check">
            <input type="checkbox" name="privacy-consent" value="1" required />
            <span>
              <?php echo $render_privacy_text($popup_privacy_text, $privacy_url, $popup_static['privacy_link']); ?>
            </span>
          </label>

          <button class="button button--primary contact-submit" type="submit">
            <?php echo esc_html($popup_submit_text); ?>
          </button>

          <p
            class="contact-form__status"
            data-contact-status
            data-success-text="<?php echo esc_attr($popup_static['success']); ?>"
            data-error-text="<?php echo esc_attr($popup_static['error']); ?>"
            hidden
          >
            <?php echo esc_html($popup_static['success']); ?>
          </p>
        </form>
      </div>
    </div>
