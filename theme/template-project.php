<?php
/**
 * Static project detail template.
 *
 * Template Name: Project Detail
 *
 * First WP stage keeps project data in assets/js/script.js. Later this can be
 * replaced with a Portfolio CPT and a real single-project.php template.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

    <main class="case-page" data-project-detail>
      <section class="case-hero section-shell">
        <a class="case-back" href="<?php echo esc_url(home_url('/#portfolio')); ?>">Назад к портфолио</a>
        <p class="hero__lead">Загрузка проекта...</p>
      </section>
    </main>

<?php
get_footer();
