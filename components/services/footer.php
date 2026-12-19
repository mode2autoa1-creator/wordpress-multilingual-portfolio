<?php
/**
 * Site footer: photo, name, three contact buttons, navigation, cookie settings link.
 */

if (!defined('ABSPATH')) {
    exit;
}

$footer_lang = function_exists('solution_studio_current_language_slug') ? solution_studio_current_language_slug() : 'ru';
$footer_lang = $footer_lang === 'uk' ? 'ua' : $footer_lang;
$footer_lang = in_array($footer_lang, array('ua', 'ru', 'en'), true) ? $footer_lang : 'ru';

$footer_texts = array(
    'ru' => array(
        'name' => 'Павел',
        'note' => 'Solution Studio · лендинги, AI-автоматизация и бизнес-процессы',
        'privacy' => 'Политика конфиденциальности',
        'cookies' => 'Настройки cookie',
        'up' => 'Наверх',
        'nav' => array('services' => 'Услуги', 'work-process' => 'Этапы', 'portfolio' => 'Портфолио', 'about' => 'Обо мне'),
    ),
    'ua' => array(
        'name' => 'Павло',
        'note' => 'Solution Studio · аналіз і автоматизація бізнес-процесів',
        'privacy' => 'Політика конфіденційності',
        'cookies' => 'Налаштування cookie',
        'up' => 'Нагору',
        'nav' => array('services' => 'Послуги', 'work-process' => 'Як працюю', 'portfolio' => 'Портфоліо', 'about' => 'Про мене'),
    ),
    'en' => array(
        'name' => 'Pavel',
        'note' => 'Solution Studio · landing pages, AI automation and business processes',
        'privacy' => 'Privacy Policy',
        'cookies' => 'Cookie settings',
        'up' => 'Back to top',
        'nav' => array('services' => 'Services', 'work-process' => 'Process', 'portfolio' => 'Portfolio', 'about' => 'About'),
    ),
);
$footer_text = $footer_texts[$footer_lang] ?? $footer_texts['ru'];
$privacy_url = function_exists('solution_studio_localized_privacy_url')
    ? solution_studio_localized_privacy_url()
    : home_url('/privacy/');
$footer_home = $footer_lang === 'ua' ? home_url('/ua/') : home_url('/');
$footer_avatar = get_stylesheet_directory_uri() . '/assets/pavlo-avatar.jpg';
?>
    <footer class="site-footer ss-footer section-shell">
      <style>
        #contacts.contact-section { padding-bottom: 24px; }
        .site-footer.ss-footer.section-shell { display: block; margin-top: 0; padding: 0 0 24px; border-top: 0; }
        .ss-footer__card { position: relative; width: 100%; overflow: hidden; padding: 30px clamp(20px, 4vw, 40px) 22px; border-radius: 28px; color: #f7f5ef; background: radial-gradient(circle at 92% -20%, rgba(255, 216, 77, 0.22), transparent 38%), radial-gradient(rgba(247, 245, 239, 0.07) 1px, transparent 1.3px) 0 0 / 14px 14px, #14161a; }
        .ss-footer__top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 18px; }
        .ss-footer__brand { display: flex; align-items: center; gap: 14px; min-width: 0; }
        .ss-footer__brand img { width: 52px; height: 52px; flex: 0 0 auto; border-radius: 14px; object-fit: cover; }
        .ss-footer__brand strong { display: block; font-size: 1.12rem; font-weight: 800; line-height: 1.2; }
        .ss-footer__brand span { display: block; margin-top: 2px; color: rgba(247, 245, 239, 0.62); font-size: 0.86rem; line-height: 1.35; }
        .ss-footer__social { display: flex; gap: 10px; }
        .ss-footer__social a { display: inline-grid; width: 46px; height: 46px; place-items: center; border: 1px solid rgba(247, 245, 239, 0.22); border-radius: 50%; color: #f7f5ef; transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease, border-color 0.2s ease; }
        .ss-footer__social a:hover,
        .ss-footer__social a:focus-visible { border-color: transparent; color: #14161a; background: #ffd84d; transform: translateY(-2px); }
        .ss-footer__social svg { width: 21px; height: 21px; fill: none; stroke: currentColor; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
        .ss-footer__line { height: 1px; margin: 24px 0 18px; background: rgba(247, 245, 239, 0.16); }
        .ss-footer__bottom { display: grid; grid-template-columns: auto 1fr auto; align-items: center; gap: 14px 24px; font-size: 0.88rem; }
        .ss-footer__bottom nav { display: flex; flex-wrap: wrap; justify-content: center; gap: 6px 22px; }
        .ss-footer__bottom a,
        .ss-footer__bottom button { padding: 0; border: 0; color: #f7f5ef; background: none; font: inherit; text-decoration: none; cursor: pointer; }
        .ss-footer__bottom nav a:hover,
        .ss-footer__bottom nav button:hover { text-decoration: underline; text-underline-offset: 4px; }
        .ss-footer__up { display: inline-flex; align-items: center; gap: 8px; }
        @media (max-width: 800px) {
          .ss-footer__bottom { grid-template-columns: 1fr; justify-items: start; }
          .ss-footer__bottom nav { justify-content: flex-start; }
        }
      </style>
      <div class="ss-footer__card">
        <div class="ss-footer__top">
          <div class="ss-footer__brand">
            <img src="<?php echo esc_url($footer_avatar); ?>" alt="<?php echo esc_attr($footer_text['name']); ?>" width="52" height="52" loading="lazy" decoding="async" />
            <div>
              <strong><?php echo esc_html($footer_text['name']); ?></strong>
              <span><?php echo esc_html($footer_text['note']); ?></span>
            </div>
          </div>
          <div class="ss-footer__social">
            <a href="https://t.me/your_handle" target="_blank" rel="noopener" aria-label="Telegram" data-contact-channel="telegram" data-contact-placement="footer">
              <svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M21.6 4.2 18.4 19c-.2.9-.8 1.1-1.6.7l-4.9-3.6-2.4 2.3c-.3.3-.5.5-1 .5l.4-5 9.2-8.3c.4-.4-.1-.6-.6-.3L6.1 12.4l-4.9-1.5c-1.1-.3-1.1-1.1.2-1.6L20.5 2c.9-.3 1.7.2 1.1 2.2Z" /></svg>
            </a>
            <a href="https://wa.me/<WHATSAPP_NUMBER>" target="_blank" rel="noopener" aria-label="WhatsApp" data-contact-channel="whatsapp" data-contact-placement="footer">
              <svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><path d="M4 20l1.2-4.1A8 8 0 1 1 8.2 19L4 20Z" /><path d="M9 8.8c.3 2.6 2.6 5 5.4 5.6l1-1.2-1.9-1-.8.6a4 4 0 0 1-1.9-1.9l.6-.8-1-1.9L9 8.8Z" /></svg>
            </a>
            <a href="mailto:hello@example.com" aria-label="Email" data-contact-channel="email" data-contact-placement="footer">
              <svg viewBox="0 0 24 24" focusable="false" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2.5" /><path d="m4 7 8 6 8-6" /></svg>
            </a>
          </div>
        </div>
        <div class="ss-footer__line"></div>
        <div class="ss-footer__bottom">
          <span>© <?php echo esc_html(gmdate('Y')); ?> Solution Studio</span>
          <nav aria-label="<?php echo esc_attr($footer_text['name']); ?>">
            <?php foreach ($footer_text['nav'] as $nav_anchor => $nav_label) : ?>
              <a href="<?php echo esc_url($footer_home . '#' . $nav_anchor); ?>"><?php echo esc_html($nav_label); ?></a>
            <?php endforeach; ?>
            <a href="<?php echo esc_url($privacy_url); ?>"><?php echo esc_html($footer_text['privacy']); ?></a>
            <button type="button" data-ss-cc-open><?php echo esc_html($footer_text['cookies']); ?></button>
          </nav>
          <a class="ss-footer__up" href="#top"><?php echo esc_html($footer_text['up']); ?> <span aria-hidden="true">↑</span></a>
        </div>
      </div>
    </footer>

    <?php get_template_part('template-parts/contact-popup'); ?>
    <?php get_template_part('template-parts/contact-fab'); ?>

    <?php wp_footer(); ?>
  </body>
</html>
