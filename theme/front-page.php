<?php
/**
 * Front page template.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

    <main id="top">
      <?php
      get_template_part('template-parts/section', 'hero');
      get_template_part('template-parts/section', 'services');
      get_template_part('template-parts/section', 'problem');
      get_template_part('template-parts/section', 'solution');
      get_template_part('template-parts/section', 'portfolio');
      get_template_part('template-parts/section', 'about');
      get_template_part('template-parts/section', 'process');
      get_template_part('template-parts/section', 'contact');
      ?>
    </main>

<?php
get_footer();
