
/* Serves /llms.txt: a plain-text summary of the site for AI assistants. */
function solution_studio_v2_llms_txt(): void
{
    $path = isset($_SERVER['REQUEST_URI']) ? (string) wp_parse_url((string) wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_PATH) : '';

    if ($path !== '/llms.txt') {
        return;
    }

    $lines = array(
        '# Solution Studio',
        '',
        '> Павло, бизнес-аналитик. Помогает малому бизнесу и экспертам не терять заявки и время: анализ и аудит процессов, автоматизация и интеграции (CRM, Google Sheets, API, n8n, AI), Telegram-боты и AI-ассистенты, лендинги под ключ. Первая консультация бесплатная. Сайт на украинском и русском языках.',
        '',
        '## Услуги',
        '- [Услуги (RU)](https://example.com/uslugi/): анализ и аудит процессов, автоматизация и интеграции, Telegram-решения, лендинги',
        '- [Послуги (UA)](https://example.com/ua/poslugy/): аналіз і аудит процесів, автоматизація й інтеграції, Telegram-рішення, лендінги',
        '',
        '## Портфолио (RU)',
        '- [Автоматизация обработки заявок в Telegram](https://example.com/portfolio/lead-queue/)',
        '- [Telegram Mini App для записи клиентов](https://example.com/portfolio/telegram-booking/)',
        '- [AI-мониторинг контента и подготовка постов](https://example.com/portfolio/content-monitoring-system/)',
        '- [AI Skills: лендинг онлайн-курса по ИИ](https://example.com/portfolio/ai-skills/)',
        '- [FlowMind AI: лендинг AI-автоматизации](https://example.com/portfolio/flowmind-ai/)',
        '- [Aurel Estate: лендинг подбора недвижимости](https://example.com/portfolio/aurel-estate-landing/)',
        '- [Contur: лендинг для потолочных систем](https://example.com/portfolio/contur-ceilings-landing/)',
        '',
        '## Портфоліо (UA)',
        '- [Автоматизація обробки заявок у Telegram](https://example.com/ua/portfolio/lead-queue-ua/)',
        '- [Telegram Mini App для запису клієнтів](https://example.com/ua/portfolio/telegram-booking-ua/)',
        '- [AI-моніторинг контенту й підготовка постів](https://example.com/ua/portfolio/content-monitoring-system-ua/)',
        '- [AI Skills: лендінг онлайн-курсу з ШІ](https://example.com/ua/portfolio/ai-skills-ua/)',
        '- [FlowMind AI: лендінг AI-автоматизації](https://example.com/ua/portfolio/flowmind-ai-ua/)',
        '- [Aurel Estate: лендінг підбору нерухомості](https://example.com/ua/portfolio/aurel-estate-landing-ua/)',
        '- [Contur: лендінг для стельових систем](https://example.com/ua/portfolio/contur-steli-landing/)',
        '',
        '## Контакты',
        '- Telegram: https://t.me/your_handle',
        '- Instagram: https://www.instagram.com/your_handle/',
        '- Email: hello@example.com',
        '- Форма заявки: https://example.com/#contacts',
        '',
        '## Документы',
        '- [Политика конфиденциальности (RU)](https://example.com/privacy/)',
        '- [Політика конфіденційності (UA)](https://example.com/ua/privacy/)',
        '',
        '## Примечание',
        'Цены на сайте не публикуются. Оговорки о данных и результатах каждого проекта указаны на его странице.',
    );

    status_header(200);
    header('Content-Type: text/plain; charset=utf-8');
    header('Cache-Control: public, max-age=3600');
    echo implode("\n", $lines) . "\n";
    exit;
}
add_action('template_redirect', 'solution_studio_v2_llms_txt', 1);
/* end llms.txt */
