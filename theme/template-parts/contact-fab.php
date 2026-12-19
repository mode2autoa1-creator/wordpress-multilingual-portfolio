<?php
/**
 * Fixed contact speed dial.
 */

if (!defined('ABSPATH')) {
    exit;
}

$contact_fab_lang = function_exists('solution_studio_current_language_slug')
    ? solution_studio_current_language_slug()
    : (function_exists('pll_current_language') ? pll_current_language('slug') : 'ru');

if ($contact_fab_lang === 'uk') {
    $contact_fab_lang = 'ua';
}

$contact_fab_texts = array(
    'ru' => array(
        'nav_label' => 'Быстрые способы связи',
        'open_label' => 'Открыть способы связи',
        'telegram_label' => 'Написать в Telegram',
        'whatsapp_label' => 'Написать в WhatsApp',
        'email_label' => 'Написать на email',
        'telegram' => 'Telegram',
        'whatsapp' => 'WhatsApp',
        'email' => 'Email',
    ),
    'ua' => array(
        'nav_label' => 'Швидкі способи зв’язку',
        'open_label' => 'Відкрити способи зв’язку',
        'telegram_label' => 'Написати в Telegram',
        'whatsapp_label' => 'Написати в WhatsApp',
        'email_label' => 'Написати на email',
        'telegram' => 'Telegram',
        'whatsapp' => 'WhatsApp',
        'email' => 'Email',
    ),
    'en' => array(
        'nav_label' => 'Quick contact channels',
        'open_label' => 'Open contact channels',
        'telegram_label' => 'Message on Telegram',
        'whatsapp_label' => 'Message on WhatsApp',
        'email_label' => 'Send an email',
        'telegram' => 'Telegram',
        'whatsapp' => 'WhatsApp',
        'email' => 'Email',
    ),
);

$contact_fab_text = $contact_fab_texts[$contact_fab_lang] ?? $contact_fab_texts['ru'];
?>
    <style id="solution-studio-contact-fab-pulse">
      @keyframes solution-studio-contact-fab-pulse {
        0% {
          opacity: 0.5;
          transform: scale(1);
          box-shadow: 0 0 0 0 rgba(77, 163, 255, 0.34);
        }

        70% {
          opacity: 0;
          transform: scale(1.34);
          box-shadow: 0 0 0 14px rgba(77, 163, 255, 0);
        }

        100% {
          opacity: 0;
          transform: scale(1.34);
          box-shadow: 0 0 0 14px rgba(77, 163, 255, 0);
        }
      }

      @keyframes solution-studio-contact-fab-trigger-pulse {
        0%,
        100% {
          filter: brightness(1);
          transform: scale(1);
        }

        42% {
          filter: brightness(1.08);
          transform: scale(1.07);
        }
      }

      .contact-fab__trigger {
        position: relative;
        isolation: isolate;
      }

      .contact-fab .contact-link.contact-fab__item {
        min-height: 0;
        justify-content: flex-start;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        font-size: inherit;
        font-weight: inherit;
      }

      .contact-fab .contact-link.contact-fab__item:hover {
        border-color: transparent;
        background: transparent;
      }

      .contact-fab__trigger::after {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
        border-radius: inherit;
        pointer-events: none;
      }

      .contact-fab:not(.is-open) .contact-fab__trigger::after {
        animation: solution-studio-contact-fab-pulse 2.8s ease-out infinite;
      }

      .contact-fab:not(.is-open) .contact-fab__trigger {
        animation: solution-studio-contact-fab-trigger-pulse 2.8s ease-in-out infinite;
      }

      @media (prefers-reduced-motion: reduce) {
        .contact-fab:not(.is-open) .contact-fab__trigger,
        .contact-fab__trigger::after {
          animation: none;
        }
      }
    </style>

    <nav class="contact-fab" data-contact-fab aria-label="<?php echo esc_attr($contact_fab_text['nav_label']); ?>">
      <div class="contact-fab__menu" id="contact-fab-menu" data-contact-fab-menu aria-hidden="true">
        <a
          class="contact-link contact-fab__item contact-fab__item--telegram"
          href="https://t.me/your_handle"
          target="_blank"
          rel="noopener"
          data-contact-channel="telegram"
          data-contact-placement="fab"
          aria-label="<?php echo esc_attr($contact_fab_text['telegram_label']); ?>"
        >
          <span class="contact-fab__label"><?php echo esc_html($contact_fab_text['telegram']); ?></span>
          <span class="contact-fab__action" aria-hidden="true">
            <svg viewBox="0 0 24 24" focusable="false">
              <path d="M21.6 4.2 18.4 19c-.2.9-.8 1.1-1.6.7l-4.9-3.6-2.4 2.3c-.3.3-.5.5-1 .5l.4-5 9.2-8.3c.4-.4-.1-.6-.6-.3L6.1 12.4l-4.9-1.5c-1.1-.3-1.1-1.1.2-1.6L20.5 2c.9-.3 1.7.2 1.1 2.2Z" />
            </svg>
          </span>
        </a>

        <a
          class="contact-link contact-fab__item contact-fab__item--whatsapp"
          href="https://wa.me/<WHATSAPP_NUMBER>"
          target="_blank"
          rel="noopener"
          data-contact-channel="whatsapp"
          data-contact-placement="fab"
          aria-label="<?php echo esc_attr($contact_fab_text['whatsapp_label']); ?>"
        >
          <span class="contact-fab__label"><?php echo esc_html($contact_fab_text['whatsapp']); ?></span>
          <span class="contact-fab__action" aria-hidden="true">
            <svg viewBox="0 0 24 24" focusable="false">
              <path d="M12 2.3a9.5 9.5 0 0 0-8.1 14.4L2.8 21l4.4-1.1A9.5 9.5 0 1 0 12 2.3Zm0 17.3a7.8 7.8 0 0 1-4-1.1l-.3-.2-2.6.7.7-2.5-.2-.3a7.8 7.8 0 1 1 6.4 3.4Zm4.3-5.8c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.6.1-.2.3-.7.8-.8 1-.1.1-.3.2-.5.1a6.4 6.4 0 0 1-3.2-2.8c-.2-.3 0-.4.1-.6l.4-.5c.1-.2.1-.3.2-.5 0-.2 0-.3-.1-.5l-.7-1.6c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.2.3-.9.9-.9 2.1 0 1.3.9 2.5 1 2.7.1.2 1.8 2.8 4.5 3.9.6.3 1.1.4 1.5.5.6.2 1.2.2 1.7.1.5-.1 1.4-.6 1.6-1.1.2-.5.2-1 .1-1.1 0-.1-.2-.2-.4-.3Z" />
            </svg>
          </span>
        </a>

        <a
          class="contact-link contact-fab__item contact-fab__item--email"
          href="#contact-form"
          data-contact-modal-trigger
          data-contact-channel="email"
          data-contact-placement="fab"
          aria-label="<?php echo esc_attr($contact_fab_text['email_label']); ?>"
        >
          <span class="contact-fab__label"><?php echo esc_html($contact_fab_text['email']); ?></span>
          <span class="contact-fab__action" aria-hidden="true">
            <svg viewBox="0 0 24 24" focusable="false">
              <path d="M4.5 5.5h15A2.5 2.5 0 0 1 22 8v8a2.5 2.5 0 0 1-2.5 2.5h-15A2.5 2.5 0 0 1 2 16V8a2.5 2.5 0 0 1 2.5-2.5Zm0 2 7.5 5 7.5-5h-15Zm15 9V9.9l-7 4.7a1 1 0 0 1-1.1 0l-6.9-4.7v6.6h15Z" />
            </svg>
          </span>
        </a>
      </div>

      <button
        class="contact-fab__trigger"
        type="button"
        data-contact-fab-toggle
        aria-controls="contact-fab-menu"
        aria-expanded="false"
        aria-label="<?php echo esc_attr($contact_fab_text['open_label']); ?>"
      >
        <span class="contact-fab__trigger-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" focusable="false">
            <path d="M7.1 17.7 3 19l1.3-3.4A7.3 7.3 0 0 1 3.2 12C3.2 7.8 7 4.4 11.6 4.4S20 7.8 20 12s-3.8 7.6-8.4 7.6a9 9 0 0 1-4.5-1.9Zm.2-8.4a1 1 0 1 0 0 2h8.5a1 1 0 1 0 0-2H7.3Zm0 3.7a1 1 0 1 0 0 2h5.8a1 1 0 1 0 0-2H7.3Z" />
          </svg>
        </span>
      </button>
    </nav>
