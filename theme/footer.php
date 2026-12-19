<?php
/**
 * Site footer.
 */

if (!defined('ABSPATH')) {
    exit;
}

$footer_lang = function_exists('solution_studio_current_language_slug') ? solution_studio_current_language_slug() : 'ru';
$footer_texts = array(
    'ru' => array(
        'note' => 'Solution studio — лендинги, AI-автоматизация и бизнес-процессы.',
        'privacy' => 'Политика конфиденциальности',
    ),
    'ua' => array(
        'note' => 'Solution studio — лендінги, AI-автоматизація та бізнес-процеси.',
        'privacy' => 'Політика конфіденційності',
    ),
    'en' => array(
        'note' => 'Solution studio — landing pages, AI automation and business processes.',
        'privacy' => 'Privacy Policy',
    ),
);
$footer_text = $footer_texts[$footer_lang] ?? $footer_texts['ru'];
$privacy_url = function_exists('solution_studio_localized_privacy_url')
    ? solution_studio_localized_privacy_url()
    : home_url('/privacy/');
?>
    <footer class="site-footer section-shell">
      <p><?php echo esc_html($footer_text['note']); ?></p>
      <a href="<?php echo esc_url($privacy_url); ?>"><?php echo esc_html($footer_text['privacy']); ?></a>
    </footer>

    <?php get_template_part('template-parts/contact-popup'); ?>
    <?php get_template_part('template-parts/contact-fab'); ?>

    <?php wp_footer(); ?>
  </body>
</html>
