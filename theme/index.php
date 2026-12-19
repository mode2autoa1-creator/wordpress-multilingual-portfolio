<?php
/**
 * Fallback template.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

    <main class="section-shell">
      <section class="privacy-hero">
        <h1><?php esc_html_e('Solution studio', 'solution-studio'); ?></h1>
      </section>
    </main>

<?php
get_footer();
