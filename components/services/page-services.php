<?php
/**
 * Template Name: Services (Послуги / Услуги)
 *
 * Full services page. Content comes from template-parts/services-data.php.
 * Styled with the same case-* classes as the project pages.
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once get_stylesheet_directory() . '/template-parts/services-data.php';

$ss_lang = ss_services_lang();
$ss_ui = ss_services_ui($ss_lang);
$ss_groups = ss_services_catalog($ss_lang);
$ss_home = ss_services_home_url($ss_lang);

get_header();
?>

<main class="case-page ss-services-page" id="top">
  <style>
    .ss-services-page .case-hero__grid { grid-template-columns: 1fr; }
    .ss-services-page .case-hero__lead { max-width: 62ch; }
    .ss-services-page .ss-service { padding: 18px 0; border-top: 1px solid var(--v2-line, #e4dfd3); scroll-margin-top: 110px; }
    .ss-services-page .ss-service:first-of-type { margin-top: 14px; }
    .ss-services-page .ss-service h3 { margin: 0; font-size: 1.12rem; font-weight: 800; line-height: 1.25; }
    .ss-services-page .ss-service > p { margin: 6px 0 0; color: var(--color-muted, #5f5f5f); line-height: 1.5; }
    .ss-services-page .ss-service__label { margin: 14px 0 6px; color: var(--color-muted, #5f5f5f); font-size: 0.76rem; font-weight: 800; letter-spacing: 0.06em; text-transform: uppercase; }
    .ss-services-page .ss-service ul { display: grid; gap: 6px; margin: 0; padding: 0; list-style: none; }
    .ss-services-page .ss-service li { position: relative; padding-left: 20px; line-height: 1.5; }
    .ss-services-page .ss-service li::before { position: absolute; top: 0.62em; left: 2px; width: 7px; height: 7px; border-radius: 50%; background: var(--color-yellow, #ffd84d); content: ""; }
    .ss-services-page .ss-service__go { display: inline-flex; margin-top: 14px; color: var(--color-text, #111); font-weight: 700; text-decoration: underline; text-underline-offset: 4px; }
    .ss-services-page .ss-service:target h3 { background: linear-gradient(transparent 62%, rgba(255, 216, 77, 0.55) 62%); display: inline; }
    .ss-services-page .case-section { align-self: start; }
  </style>

  <section class="case-hero section-shell">
    <a class="case-back" href="<?php echo esc_url($ss_home . '#services'); ?>"><?php echo esc_html($ss_ui['back']); ?></a>
    <div class="case-hero__grid">
      <div class="case-hero__text">
        <p class="eyebrow"><?php echo esc_html($ss_ui['page_eyebrow']); ?></p>
        <h1><?php echo esc_html($ss_ui['page_title']); ?></h1>
        <p class="case-hero__lead"><?php echo esc_html($ss_ui['page_lead']); ?></p>
      </div>
    </div>
  </section>

  <section class="case-content section-shell">
    <?php foreach ($ss_groups as $ss_group) : ?>
      <section class="case-section case-info-card" id="group-<?php echo esc_attr($ss_group['key']); ?>">
        <p class="case-section__label"><?php echo esc_html($ss_group['title']); ?></p>
        <p class="case-section__text"><?php echo esc_html($ss_group['lead']); ?></p>

        <?php foreach ($ss_group['items'] as $ss_item) : ?>
          <article class="ss-service" id="<?php echo esc_attr($ss_item['slug']); ?>">
            <h3><?php echo esc_html($ss_item['title']); ?></h3>
            <p><?php echo esc_html($ss_item['text']); ?></p>
            <p class="ss-service__label"><?php echo esc_html($ss_ui['includes']); ?></p>
            <ul>
              <?php foreach ($ss_item['bullets'] as $ss_bullet) : ?>
                <li><?php echo esc_html($ss_bullet); ?></li>
              <?php endforeach; ?>
            </ul>
            <a class="ss-service__go" href="<?php echo esc_url($ss_home . '#contacts'); ?>"><?php echo esc_html($ss_ui['discuss']); ?> →</a>
          </article>
        <?php endforeach; ?>
      </section>
    <?php endforeach; ?>

    <section class="case-cta">
      <h2><?php echo esc_html($ss_ui['cta_title']); ?></h2>
      <p><?php echo esc_html($ss_ui['cta_text']); ?></p>
      <div class="case-cta__actions">
        <div class="case-contact-links">
          <a href="https://t.me/your_handle" target="_blank" rel="noopener">Telegram</a>
          <a href="https://wa.me/<WHATSAPP_NUMBER>" target="_blank" rel="noopener">WhatsApp</a>
          <a href="mailto:hello@example.com">Email</a>
        </div>
      </div>
    </section>
  </section>
</main>

<?php get_footer(); ?>
