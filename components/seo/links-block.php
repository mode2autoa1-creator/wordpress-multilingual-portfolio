
/* Internal links between services and cases. Disabled by default: set SOLUTION_STUDIO_V2_LINKS_LIVE to true to enable (a logged-in admin can preview at ?ss_preview=links). */
const SOLUTION_STUDIO_V2_LINKS_LIVE = false;

function solution_studio_v2_links_data(string $lang): array
{
    $ua = ($lang === 'ua');

    return array(
        'services_url' => $ua ? 'https://example.com/ua/poslugy/' : 'https://example.com/uslugi/',
        'portfolio_url' => $ua ? 'https://example.com/ua/#portfolio' : 'https://example.com/#portfolio',
        'label' => $ua ? 'Приклади робіт' : 'Примеры работ',
        'lead' => $ua ? 'Проєкти з портфоліо: задача, рішення та як це влаштовано.' : 'Проекты из портфолио: задача, решение и как это устроено.',
        'all' => $ua ? 'Усі проєкти →' : 'Все проекты →',
        'more' => $ua ? 'Докладніше про послуги →' : 'Подробнее об услугах →',
        'groups' => $ua
            ? array(
                'Автоматизація та Telegram' => array(
                    array('Автоматизація обробки заявок у Telegram', 'https://example.com/ua/portfolio/lead-queue-ua/'),
                    array('Telegram Mini App для запису клієнтів', 'https://example.com/ua/portfolio/telegram-booking-ua/'),
                    array('AI-моніторинг контенту й підготовка постів', 'https://example.com/ua/portfolio/content-monitoring-system-ua/'),
                ),
                'Лендінги' => array(
                    array('AI Skills: лендінг онлайн-курсу з ШІ', 'https://example.com/ua/portfolio/ai-skills-ua/'),
                    array('FlowMind AI: лендінг AI-автоматизації', 'https://example.com/ua/portfolio/flowmind-ai-ua/'),
                    array('Aurel Estate: лендінг підбору нерухомості', 'https://example.com/ua/portfolio/aurel-estate-landing-ua/'),
                    array('Contur: лендінг для стельових систем', 'https://example.com/ua/portfolio/contur-steli-landing/'),
                ),
            )
            : array(
                'Автоматизация и Telegram' => array(
                    array('Автоматизация обработки заявок в Telegram', 'https://example.com/portfolio/lead-queue/'),
                    array('Telegram Mini App для записи клиентов', 'https://example.com/portfolio/telegram-booking/'),
                    array('AI-мониторинг контента и подготовка постов', 'https://example.com/portfolio/content-monitoring-system/'),
                ),
                'Лендинги' => array(
                    array('AI Skills: лендинг онлайн-курса по ИИ', 'https://example.com/portfolio/ai-skills/'),
                    array('FlowMind AI: лендинг AI-автоматизации', 'https://example.com/portfolio/flowmind-ai/'),
                    array('Aurel Estate: лендинг подбора недвижимости', 'https://example.com/portfolio/aurel-estate-landing/'),
                    array('Contur: лендинг для потолочных систем', 'https://example.com/portfolio/contur-ceilings-landing/'),
                ),
            ),
    );
}

function solution_studio_v2_links_inject(string $html, string $mode, string $lang): string
{
    $d = solution_studio_v2_links_data($lang);
    $style = '<style>.ss-examples__group{margin:18px 0 6px;font-weight:600}.ss-examples__list{list-style:none;margin:0 0 8px;padding:0}.ss-examples__list li{margin:6px 0}.ss-examples__list a,.ss-case-more a{color:inherit;font-weight:600;text-decoration:underline;text-underline-offset:3px}.ss-examples{grid-column:1/-1}.ss-examples__cols{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 40px}@media(max-width:760px){.ss-examples__cols{grid-template-columns:1fr}}.ss-case-more{margin:14px 0 0}.ss-case-more--standalone{max-width:1120px;margin:0 auto;padding:24px 20px;text-align:center}</style>';

    if ($mode === 'services') {
        $marker = '<section class="case-cta">';
        $pos = strpos($html, $marker);

        if ($pos === false) {
            return $html;
        }

        $block = $style . '<section class="case-section case-info-card ss-examples">';
        $block .= '<p class="case-section__label">' . esc_html($d['label']) . '</p>';
        $block .= '<p class="case-section__text">' . esc_html($d['lead']) . '</p>';

        $block .= '<div class="ss-examples__cols">';

        foreach ($d['groups'] as $group => $items) {
            $block .= '<div><p class="ss-examples__group">' . esc_html($group) . '</p><ul class="ss-examples__list">';

            foreach ($items as $item) {
                $block .= '<li><a href="' . esc_url($item[1]) . '">' . esc_html($item[0]) . '</a></li>';
            }

            $block .= '</ul></div>';
        }

        $block .= '</div><a class="ss-service__go" href="' . esc_url($d['portfolio_url']) . '">' . esc_html($d['all']) . '</a></section>';

        return substr($html, 0, $pos) . $block . substr($html, $pos);
    }

    $anchor = '<a href="' . esc_url($d['services_url']) . '">' . esc_html($d['more']) . '</a>';
    $marker = '<section class="case-cta">';
    $pos = strpos($html, $marker);

    if ($pos !== false) {
        $end = strpos($html, '</p>', $pos);

        if ($end !== false) {
            $end += 4;

            return substr($html, 0, $end) . $style . '<p class="ss-case-more">' . $anchor . '</p>' . substr($html, $end);
        }
    }

    $main_end = strpos($html, '</main>');

    if ($main_end === false) {
        return $html;
    }

    return substr($html, 0, $main_end) . $style . '<div class="ss-case-more ss-case-more--standalone">' . $anchor . '</div>' . substr($html, $main_end);
}

function solution_studio_v2_links_start(): void
{
    $preview = is_user_logged_in()
        && current_user_can('manage_options')
        && isset($_GET['ss_preview'])
        && sanitize_text_field(wp_unslash((string) $_GET['ss_preview'])) === 'links';

    if (!SOLUTION_STUDIO_V2_LINKS_LIVE && !$preview) {
        return;
    }

    if (is_page_template('page-services.php')) {
        $mode = 'services';
    } elseif (function_exists('solution_studio_is_project_singular') && solution_studio_is_project_singular()) {
        $mode = 'case';
    } else {
        return;
    }

    $lang = function_exists('solution_studio_current_language_slug') ? solution_studio_current_language_slug() : 'ru';

    ob_start(static function ($html) use ($mode, $lang) {
        return solution_studio_v2_links_inject((string) $html, $mode, $lang);
    });
}
add_action('template_redirect', 'solution_studio_v2_links_start', 12);
/* end internal links */
