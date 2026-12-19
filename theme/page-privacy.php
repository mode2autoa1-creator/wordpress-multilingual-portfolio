<?php
/**
 * Static privacy policy page.
 *
 * Template Name: Privacy Policy
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$lang = function_exists('solution_studio_current_language_slug')
    ? solution_studio_current_language_slug()
    : 'ru';

$route_lang = function_exists('get_query_var') ? (string) get_query_var('solution_studio_privacy_lang') : '';
if ($route_lang !== '' && function_exists('solution_studio_normalize_language_slug')) {
    $lang = solution_studio_normalize_language_slug($route_lang) ?: $lang;
}

$home_url = function_exists('solution_studio_localized_home_url')
    ? solution_studio_localized_home_url()
    : trailingslashit(home_url('/'));

if ($route_lang !== '') {
    $home_url = trailingslashit(home_url($lang === 'ru' ? '/' : '/' . $lang . '/'));
}

$privacy_pages = array(
    'ru' => array(
        'back' => 'Вернуться к сайту',
        'eyebrow' => 'PRIVACY POLICY',
        'title' => 'Политика конфиденциальности',
        'lead' => 'Эта политика объясняет, какие данные могут передаваться через сайт Solution studio, формы обратной связи и прямые каналы коммуникации.',
        'content_label' => 'Содержание политики конфиденциальности',
        'sections' => array(
            array(
                'title' => 'Какие данные могут собираться',
                'text' => array(
                    'При обращении через форму или прямые каналы связи вы можете передать имя, email, Telegram, тип задачи и короткое описание проекта.',
                    'Также могут обрабатываться сообщения, которые вы отправляете для обсуждения лендинга, автоматизации, интеграции сервисов или консультации.',
                ),
            ),
            array(
                'title' => 'Для чего используются данные',
                'text' => array(
                    'Данные используются, чтобы ответить на запрос, уточнить задачу, предложить следующий шаг и подготовить обсуждение проекта.',
                    'Информация помогает понять контекст: какой нужен лендинг, какая автоматизация требуется, какие сервисы участвуют в процессе и как лучше организовать работу.',
                ),
            ),
            array(
                'title' => 'Передача данных третьим лицам',
                'text' => array(
                    'Данные не продаются и не передаются третьим лицам для рекламной рассылки.',
                    'Если вы выбираете Telegram, WhatsApp или email, часть коммуникации проходит через соответствующие сервисы, и на них распространяются их собственные правила обработки данных.',
                ),
            ),
            array(
                'title' => 'Безопасность данных',
                'text' => array(
                    'К переданной информации применяется разумная осторожность: доступ к переписке и заявкам ограничивается задачей обработки вашего обращения.',
                    'При этом ни один способ передачи данных через интернет не может быть полностью защищён, поэтому не стоит отправлять через форму пароли, платёжные данные или другую чувствительную информацию.',
                ),
            ),
            array(
                'title' => 'Cookies и аналитика',
                'text' => array(
                    'Сайт может использовать технические cookies для корректной работы интерфейса, языковой версии и удобства навигации.',
                    'Аналитика, если она используется, помогает понимать посещаемость страниц и улучшать структуру сайта без цели идентифицировать пользователя лично.',
                ),
            ),
            array(
                'title' => 'Связь с владельцем сайта',
                'text' => array(
                    'По вопросам обработки данных можно написать напрямую через Telegram, WhatsApp или на email.',
                ),
                'links' => true,
            ),
            array(
                'title' => 'Права пользователя',
                'text' => array(
                    'Вы можете попросить уточнить, исправить или удалить информацию, которую передали через сайт или прямую переписку.',
                    'Для такого запроса используйте email: hello@example.com.',
                ),
            ),
            array(
                'title' => 'Обновление политики',
                'text' => array(
                    'Политика может обновляться, если меняется структура сайта, способы связи или подход к обработке заявок.',
                    'Актуальная версия всегда размещается на этой странице. Последнее обновление: 1 июня 2026.',
                ),
            ),
        ),
    ),
    'ua' => array(
        'back' => 'Повернутися до сайту',
        'eyebrow' => 'PRIVACY POLICY',
        'title' => 'Політика конфіденційності',
        'lead' => 'Ця політика пояснює, які дані можуть передаватися через сайт Solution studio, форми зворотного зв’язку та прямі канали комунікації.',
        'content_label' => 'Зміст політики конфіденційності',
        'sections' => array(
            array(
                'title' => 'Які дані можуть збиратися',
                'text' => array(
                    'Під час звернення через форму або прямі канали зв’язку ви можете передати ім’я, email, Telegram, тип задачі та короткий опис проєкту.',
                    'Також можуть оброблятися повідомлення, які ви надсилаєте для обговорення лендінгу, автоматизації, інтеграції сервісів або консультації.',
                ),
            ),
            array(
                'title' => 'Для чого використовуються дані',
                'text' => array(
                    'Дані використовуються, щоб відповісти на запит, уточнити задачу, запропонувати наступний крок і підготувати обговорення проєкту.',
                    'Інформація допомагає зрозуміти контекст: який потрібен лендінг, яка автоматизація потрібна, які сервіси беруть участь у процесі та як краще організувати роботу.',
                ),
            ),
            array(
                'title' => 'Передача даних третім особам',
                'text' => array(
                    'Дані не продаються і не передаються третім особам для рекламних розсилок.',
                    'Якщо ви обираєте Telegram, WhatsApp або email, частина комунікації проходить через відповідні сервіси, і на них поширюються їхні власні правила обробки даних.',
                ),
            ),
            array(
                'title' => 'Безпека даних',
                'text' => array(
                    'До переданої інформації застосовується розумна обережність: доступ до листування та заявок обмежується задачею обробки вашого звернення.',
                    'Водночас жоден спосіб передачі даних через інтернет не може бути повністю захищеним, тому не варто надсилати через форму паролі, платіжні дані або іншу чутливу інформацію.',
                ),
            ),
            array(
                'title' => 'Cookies та аналітика',
                'text' => array(
                    'Сайт може використовувати технічні cookies для коректної роботи інтерфейсу, мовної версії та зручної навігації.',
                    'Аналітика, якщо вона використовується, допомагає розуміти відвідуваність сторінок і покращувати структуру сайту без мети ідентифікувати користувача особисто.',
                ),
            ),
            array(
                'title' => 'Зв’язок із власником сайту',
                'text' => array(
                    'З питань обробки даних можна написати напряму через Telegram, WhatsApp або на email.',
                ),
                'links' => true,
            ),
            array(
                'title' => 'Права користувача',
                'text' => array(
                    'Ви можете попросити уточнити, виправити або видалити інформацію, яку передали через сайт або пряме листування.',
                    'Для такого запиту використовуйте email: hello@example.com.',
                ),
            ),
            array(
                'title' => 'Оновлення політики',
                'text' => array(
                    'Політика може оновлюватися, якщо змінюється структура сайту, способи зв’язку або підхід до обробки заявок.',
                    'Актуальна версія завжди розміщується на цій сторінці. Останнє оновлення: 1 червня 2026.',
                ),
            ),
        ),
    ),
    'en' => array(
        'back' => 'Back to site',
        'eyebrow' => 'PRIVACY POLICY',
        'title' => 'Privacy Policy',
        'lead' => 'This policy explains what data may be shared through the Solution studio website, contact forms and direct communication channels.',
        'content_label' => 'Privacy Policy content',
        'sections' => array(
            array(
                'title' => 'What data may be collected',
                'text' => array(
                    'When you contact me through a form or direct communication channel, you may share your name, email, Telegram, task type and a short project description.',
                    'Messages sent to discuss a landing page, automation, service integration or consultation may also be processed.',
                ),
            ),
            array(
                'title' => 'How the data is used',
                'text' => array(
                    'The data is used to reply to your request, clarify the task, suggest the next step and prepare a project discussion.',
                    'This information helps understand the context: what landing page is needed, what automation is required, which services are involved and how the workflow should be organized.',
                ),
            ),
            array(
                'title' => 'Sharing data with third parties',
                'text' => array(
                    'Data is not sold or shared with third parties for advertising mailings.',
                    'If you choose Telegram, WhatsApp or email, part of the communication happens through those services, and their own data processing rules apply.',
                ),
            ),
            array(
                'title' => 'Data security',
                'text' => array(
                    'Reasonable care is applied to submitted information: access to messages and requests is limited to handling your inquiry.',
                    'However, no internet data transfer method can be fully secure, so please do not send passwords, payment details or other sensitive information through the form.',
                ),
            ),
            array(
                'title' => 'Cookies and analytics',
                'text' => array(
                    'The website may use technical cookies for the interface, language version and navigation to work correctly.',
                    'Analytics, when used, helps understand page visits and improve the website structure without aiming to personally identify the user.',
                ),
            ),
            array(
                'title' => 'Contacting the website owner',
                'text' => array(
                    'For questions about data processing, you can contact me directly through Telegram, WhatsApp or email.',
                ),
                'links' => true,
            ),
            array(
                'title' => 'User rights',
                'text' => array(
                    'You can ask to clarify, correct or delete information that you shared through the website or direct messages.',
                    'For this request, use email: hello@example.com.',
                ),
            ),
            array(
                'title' => 'Policy updates',
                'text' => array(
                    'This policy may be updated if the website structure, contact methods or approach to request processing changes.',
                    'The current version is always published on this page. Last updated: June 1, 2026.',
                ),
            ),
        ),
    ),
);

$privacy_page = $privacy_pages[$lang] ?? $privacy_pages['ru'];
?>

    <main class="privacy-page">
      <section class="privacy-hero section-shell">
        <a class="case-back" href="<?php echo esc_url($home_url . '#contacts'); ?>"><?php echo esc_html($privacy_page['back']); ?></a>
        <p class="eyebrow"><?php echo esc_html($privacy_page['eyebrow']); ?></p>
        <h1><?php echo esc_html($privacy_page['title']); ?></h1>
        <p><?php echo esc_html($privacy_page['lead']); ?></p>
      </section>

      <section class="privacy-content section-shell" aria-label="<?php echo esc_attr($privacy_page['content_label']); ?>">
        <?php foreach ($privacy_page['sections'] as $section) : ?>
          <article class="privacy-card">
            <h2><?php echo esc_html($section['title']); ?></h2>

            <?php foreach ($section['text'] as $paragraph) : ?>
              <p><?php echo esc_html($paragraph); ?></p>
            <?php endforeach; ?>

            <?php if (!empty($section['links'])) : ?>
              <div class="privacy-links">
                <a href="https://t.me/your_handle" target="_blank" rel="noopener">Telegram: @your_handle</a>
                <a href="https://wa.me/<WHATSAPP_NUMBER>" target="_blank" rel="noopener">WhatsApp: <WHATSAPP_NUMBER></a>
                <a href="mailto:hello@example.com">Email: hello@example.com</a>
              </div>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </section>
    </main>

<?php
get_footer();
