<?php
/**
 * 404 template.
 */

if (!defined('ABSPATH')) {
    exit;
}

status_header(404);
nocache_headers();

$lang = function_exists('solution_studio_current_language_slug') ? solution_studio_current_language_slug() : 'ru';
$texts = array(
    'ru' => array(
        'eyebrow' => '404 / ошибка',
        'title' => 'Страница не найдена',
        'text' => 'Проверьте ссылку или вернитесь к проектам.',
        'home' => 'Вернуться на главную',
        'portfolio' => 'Посмотреть портфолио',
    ),
    'ua' => array(
        'eyebrow' => '404 / помилка',
        'title' => 'Сторінку не знайдено',
        'text' => 'Перевірте посилання або поверніться до проєктів.',
        'home' => 'Повернутися на головну',
        'portfolio' => 'Переглянути портфоліо',
    ),
    'en' => array(
        'eyebrow' => '404 / error',
        'title' => 'Page not found',
        'text' => 'Check the link or return to the projects.',
        'home' => 'Back to home',
        'portfolio' => 'View portfolio',
    ),
);
$text = $texts[$lang] ?? $texts['ru'];
$home_url = function_exists('solution_studio_localized_home_url')
    ? solution_studio_localized_home_url()
    : trailingslashit(home_url('/'));

get_header();
?>

    <main class="not-found-page section-shell">
      <section class="not-found-panel" aria-labelledby="not-found-title" aria-describedby="not-found-text">
        <p class="eyebrow not-found-eyebrow"><?php echo esc_html($text['eyebrow']); ?></p>
        <h1 id="not-found-title"><?php echo esc_html($text['title']); ?></h1>
        <p id="not-found-text"><?php echo esc_html($text['text']); ?></p>

        <div class="not-found-actions">
          <a class="button button--primary" href="<?php echo esc_url($home_url); ?>">
            <?php echo esc_html($text['home']); ?>
          </a>
          <a class="button button--ghost" href="<?php echo esc_url($home_url . '#portfolio'); ?>">
            <?php echo esc_html($text['portfolio']); ?>
          </a>
        </div>
      </section>
    </main>

<?php
get_footer();
