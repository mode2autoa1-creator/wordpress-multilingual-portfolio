<?php
/**
 * Plugin Name: Solution Studio Cookie Consent
 * Description: Cookie banner (UA / RU / EN) with Google Consent Mode v2 defaults. Must-use plugin, no theme files are edited.
 * Version: 1.0.0
 *
 * How it works
 * - The Google tag (GTM / gtag) is hardcoded at the very top of <head>, before wp_head(), so the consent
 *   defaults are injected by an output-buffer filter right after the opening <head> tag.
 * - Analytics storage stays denied until the visitor accepts. Ads storage is always denied (no ads on the site).
 * - The choice is remembered in the first-party cookie ss_consent ("all" or "necessary") for 180 days.
 */

if (!defined('ABSPATH')) {
    exit;
}

function ss_cc_lang(): string
{
    $slug = function_exists('pll_current_language') ? (string) pll_current_language('slug') : '';

    if ($slug === '') {
        $locale = strtolower(substr((string) get_locale(), 0, 2));
        $slug = $locale === 'uk' ? 'ua' : $locale;
    }

    $slug = $slug === 'uk' ? 'ua' : $slug;

    return in_array($slug, array('ua', 'ru', 'en'), true) ? $slug : 'ru';
}

function ss_cc_strings(string $lang): array
{
    $all = array(
        'ua' => array(
            'region' => 'Налаштування cookie',
            'title' => 'Файли cookie',
            'text' => 'Необхідні cookie потрібні для роботи сайту. Аналітичні (Google Analytics) вмикаємо лише з вашої згоди.',
            'privacy' => 'Політика конфіденційності',
            'accept' => 'Прийняти все',
            'reject' => 'Лише необхідні',
            'settings' => 'Налаштувати',
            'save' => 'Зберегти вибір',
            'necessary_title' => 'Необхідні',
            'necessary_text' => 'Мова сайту та запам’ятовування вашого вибору щодо cookie. Вимкнути не можна.',
            'analytics_title' => 'Аналітика',
            'analytics_text' => 'Google Analytics: анонімна статистика відвідувань. Вмикається лише після згоди.',
            'reopen' => 'Налаштування cookie',
        ),
        'ru' => array(
            'region' => 'Настройки cookie',
            'title' => 'Файлы cookie',
            'text' => 'Необходимые cookie нужны для работы сайта. Аналитические (Google Analytics) включаем только с вашего согласия.',
            'privacy' => 'Политика конфиденциальности',
            'accept' => 'Принять все',
            'reject' => 'Только необходимые',
            'settings' => 'Настроить',
            'save' => 'Сохранить выбор',
            'necessary_title' => 'Необходимые',
            'necessary_text' => 'Язык сайта и запоминание вашего выбора по cookie. Отключить нельзя.',
            'analytics_title' => 'Аналитика',
            'analytics_text' => 'Google Analytics: анонимная статистика посещений. Включается только после согласия.',
            'reopen' => 'Настройки cookie',
        ),
        'en' => array(
            'region' => 'Cookie settings',
            'title' => 'Cookies',
            'text' => 'Necessary cookies keep the site working. Analytics (Google Analytics) is turned on only with your consent.',
            'privacy' => 'Privacy policy',
            'accept' => 'Accept all',
            'reject' => 'Necessary only',
            'settings' => 'Customize',
            'save' => 'Save choice',
            'necessary_title' => 'Necessary',
            'necessary_text' => 'Site language and remembering your cookie choice. Cannot be turned off.',
            'analytics_title' => 'Analytics',
            'analytics_text' => 'Google Analytics: anonymous visit statistics. Turned on only after you consent.',
            'reopen' => 'Cookie settings',
        ),
    );

    return $all[$lang] ?? $all['ru'];
}

function ss_cc_privacy_url(string $lang): string
{
    $paths = array(
        'ua' => '/ua/privacy/',
        'ru' => '/privacy/',
        'en' => '/en/privacy/',
    );

    return home_url($paths[$lang] ?? '/privacy/');
}

/** Consent defaults. Must run before the Google tag. */
function ss_cc_head_snippet(): string
{
    return '<script id="ss-consent-default">'
        . 'window.dataLayer=window.dataLayer||[];'
        . 'function gtag(){dataLayer.push(arguments);}'
        . '(function(){var m=document.cookie.match(/(?:^|; )ss_consent=([^;]*)/);var a=!!m&&m[1]==="all";'
        . 'gtag("consent","default",{ad_storage:"denied",ad_user_data:"denied",ad_personalization:"denied",'
        . 'analytics_storage:a?"granted":"denied",functionality_storage:"granted",security_storage:"granted",wait_for_update:500});'
        . 'gtag("set","ads_data_redaction",true);})();'
        . '</script>';
}

function ss_cc_banner_markup(): string
{
    $lang = ss_cc_lang();
    $t = ss_cc_strings($lang);
    $replace = array('{{privacy_url}}' => esc_url(ss_cc_privacy_url($lang)));

    // Strings are plain text without quotes or markup, so esc_attr is safe for attributes and text alike.
    foreach ($t as $key => $value) {
        $replace['{{' . $key . '}}'] = esc_attr($value);
    }

    // Nowdoc, not ob_start(): output buffering cannot be started inside an output-buffer callback.
    $template = <<<'SSCC'
<style id="ss-cc-style">
#ss-cc{font-family:inherit;color:#14161a;box-sizing:border-box}
#ss-cc *{box-sizing:border-box}
#ss-cc{position:fixed;left:16px;bottom:16px;z-index:99990;width:min(400px,calc(100vw - 32px));padding:18px 20px;border:1px solid rgba(20,22,26,.1);border-radius:14px;background:#fff;box-shadow:0 12px 40px rgba(17,19,24,.1);opacity:0;transform:translateY(12px);transition:opacity .3s ease,transform .4s cubic-bezier(.22,1,.36,1)}
#ss-cc[hidden]{display:none}
#ss-cc.is-visible{opacity:1;transform:none}
#ss-cc h2{margin:0 0 6px;font-size:.95rem;font-weight:650;line-height:1.25;color:#14161a}
#ss-cc p{margin:0;font-size:.84rem;line-height:1.5;color:#5a5a5a}
#ss-cc a{color:#14161a;font-weight:500;text-decoration:underline;text-decoration-thickness:1px;text-underline-offset:3px}
#ss-cc .ss-cc__actions{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-top:14px}
#ss-cc button{font:inherit;cursor:pointer}
#ss-cc .ss-cc__btn{min-height:38px;padding:0 16px;border:1px solid rgba(20,22,26,.22);border-radius:999px;font-size:.84rem;font-weight:550;line-height:1;transition:background-color .2s ease,border-color .2s ease,color .2s ease}
#ss-cc .ss-cc__btn:hover{border-color:#14161a}
#ss-cc .ss-cc__btn--primary{color:#fff;background:#14161a;border-color:#14161a}
#ss-cc .ss-cc__btn--primary:hover{background:#2a2d34}
#ss-cc .ss-cc__btn--ghost{color:#14161a;background:transparent}
#ss-cc .ss-cc__link{min-height:38px;padding:0 6px;border:0;color:#5a5a5a;background:none;font-size:.82rem;font-weight:500;text-decoration:underline;text-decoration-thickness:1px;text-underline-offset:3px}
#ss-cc .ss-cc__link:hover{color:#14161a}
#ss-cc :focus-visible{outline:2px solid #14161a;outline-offset:2px}
#ss-cc .ss-cc__panel{display:none;margin-top:14px;padding-top:12px;border-top:1px solid rgba(20,22,26,.08)}
#ss-cc.is-settings .ss-cc__panel{display:grid;gap:10px}
#ss-cc .ss-cc__row{display:flex;align-items:flex-start;justify-content:space-between;gap:14px}
#ss-cc .ss-cc__row strong{display:block;font-size:.84rem;font-weight:600;color:#14161a}
#ss-cc .ss-cc__row span.ss-cc__desc{display:block;margin-top:2px;font-size:.78rem;line-height:1.45;color:#6b6b6b}
#ss-cc .ss-cc__switch{position:relative;flex:0 0 auto;width:38px;height:22px;margin-top:2px}
#ss-cc .ss-cc__switch input{position:absolute;inset:0;z-index:2;width:100%;height:100%;margin:0;opacity:0;cursor:pointer}
#ss-cc .ss-cc__switch i{position:absolute;inset:0;border-radius:999px;background:#d9d5ca;transition:background-color .2s ease}
#ss-cc .ss-cc__switch i::after{position:absolute;top:3px;left:3px;width:16px;height:16px;border-radius:50%;background:#fff;content:"";transition:transform .25s cubic-bezier(.22,1,.36,1)}
#ss-cc .ss-cc__switch input:checked+i{background:#14161a}
#ss-cc .ss-cc__switch input:checked+i::after{transform:translateX(16px)}
#ss-cc .ss-cc__switch input:disabled{cursor:not-allowed}
#ss-cc .ss-cc__switch input:disabled+i{opacity:.5}
#ss-cc .ss-cc__switch input:focus-visible+i{outline:2px solid #14161a;outline-offset:2px}
@media (max-width:520px){
#ss-cc{left:10px;right:10px;bottom:10px;width:auto;padding:16px}
#ss-cc .ss-cc__actions{display:grid;grid-template-columns:1fr 1fr}
#ss-cc .ss-cc__btn{padding:0 10px}
#ss-cc .ss-cc__link{grid-column:1 / -1;justify-self:center;min-height:32px}
}
@media (prefers-reduced-motion:reduce){#ss-cc,#ss-cc .ss-cc__btn,#ss-cc .ss-cc__switch i,#ss-cc .ss-cc__switch i::after{transition:none}}
</style>
<div id="ss-cc" role="region" aria-label="{{region}}" hidden>
  <h2>{{title}}</h2>
  <p>{{text}} <a href="{{privacy_url}}">{{privacy}}</a></p>
  <div class="ss-cc__panel">
    <div class="ss-cc__row">
      <div><strong>{{necessary_title}}</strong><span class="ss-cc__desc">{{necessary_text}}</span></div>
      <label class="ss-cc__switch"><input type="checkbox" checked disabled aria-label="{{necessary_title}}"><i></i></label>
    </div>
    <div class="ss-cc__row">
      <div><strong>{{analytics_title}}</strong><span class="ss-cc__desc">{{analytics_text}}</span></div>
      <label class="ss-cc__switch"><input type="checkbox" id="ss-cc-analytics" aria-label="{{analytics_title}}"><i></i></label>
    </div>
  </div>
  <div class="ss-cc__actions">
    <button type="button" class="ss-cc__btn ss-cc__btn--primary" data-ss-cc="accept">{{accept}}</button>
    <button type="button" class="ss-cc__btn ss-cc__btn--ghost" data-ss-cc="reject">{{reject}}</button>
    <button type="button" class="ss-cc__link" data-ss-cc="settings" aria-expanded="false">{{settings}}</button>
    <button type="button" class="ss-cc__btn ss-cc__btn--ghost" data-ss-cc="save" hidden>{{save}}</button>
  </div>
</div>
<script id="ss-cc-script">
(function () {
  var COOKIE = 'ss_consent';
  var MAX_AGE = 15552000;
  var box = document.getElementById('ss-cc');
  var analytics = document.getElementById('ss-cc-analytics');

  if (!box || !analytics) { return; }

  function read() {
    var m = document.cookie.match(new RegExp('(?:^|; )' + COOKIE + '=([^;]*)'));
    return m ? decodeURIComponent(m[1]) : '';
  }

  function write(value) {
    var secure = location.protocol === 'https:' ? '; Secure' : '';
    document.cookie = COOKIE + '=' + encodeURIComponent(value) + '; Max-Age=' + MAX_AGE + '; Path=/; SameSite=Lax' + secure;
  }

  function clearAnalyticsCookies() {
    var host = location.hostname;
    var parts = host.split('.');
    var domains = ['', host, '.' + host];

    if (parts.length > 2) { domains.push('.' + parts.slice(-2).join('.')); }

    document.cookie.split(';').forEach(function (item) {
      var name = item.split('=')[0].trim();

      if (name === '_ga' || name.indexOf('_ga_') === 0 || name === '_gid' || name.indexOf('_gat') === 0) {
        domains.forEach(function (domain) {
          document.cookie = name + '=; Max-Age=0; Path=/' + (domain ? '; Domain=' + domain : '');
        });
      }
    });
  }

  function push(granted) {
    window.dataLayer = window.dataLayer || [];
    function gtag() { window.dataLayer.push(arguments); }
    gtag('consent', 'update', { analytics_storage: granted ? 'granted' : 'denied' });
    window.dataLayer.push({ event: 'cookie_consent_update', analytics_consent: granted ? 'granted' : 'denied' });
  }

  function setSettings(open) {
    box.classList.toggle('is-settings', open);
    box.querySelector('[data-ss-cc="settings"]').setAttribute('aria-expanded', open ? 'true' : 'false');
    box.querySelector('[data-ss-cc="save"]').hidden = !open;
    box.querySelector('[data-ss-cc="accept"]').hidden = open;
    box.querySelector('[data-ss-cc="reject"]').hidden = open;
  }

  function show() {
    analytics.checked = read() === 'all';
    box.hidden = false;
    window.requestAnimationFrame(function () { box.classList.add('is-visible'); });
  }

  function hide() {
    box.classList.remove('is-visible');
    window.setTimeout(function () { box.hidden = true; }, 380);
    setSettings(false);
  }

  function choose(all) {
    var previous = read();

    write(all ? 'all' : 'necessary');
    push(all);

    if (!all && previous === 'all') { clearAnalyticsCookies(); }

    hide();
  }

  box.addEventListener('click', function (event) {
    var button = event.target.closest('[data-ss-cc]');

    if (!button) { return; }

    var action = button.getAttribute('data-ss-cc');

    if (action === 'accept') { choose(true); }
    if (action === 'reject') { choose(false); }
    if (action === 'save') { choose(analytics.checked); }
    if (action === 'settings') { setSettings(!box.classList.contains('is-settings')); }
  });

  function openSettings() {
    setSettings(true);
    show();
  }

  // No floating icon: the choice can be changed from any element with data-ss-cc-open
  // (for example a footer link) or from the #cookie-settings address.
  document.addEventListener('click', function (event) {
    var trigger = event.target.closest ? event.target.closest('[data-ss-cc-open]') : null;

    if (trigger) {
      event.preventDefault();
      openSettings();
    }
  });

  window.ssCookieSettings = openSettings;

  if (read() === '') {
    show();
  } else if (location.hash === '#cookie-settings') {
    openSettings();
  }
})();
</script>
SSCC;

    return strtr($template, $replace);
}

function ss_cc_filter($html)
{
    if (!is_string($html) || stripos($html, '<head') === false || stripos($html, '</body>') === false) {
        return $html;
    }

    $head = ss_cc_head_snippet();
    $html = preg_replace_callback(
        '/<head[^>]*>/i',
        static function (array $match) use ($head): string {
            return $match[0] . $head;
        },
        $html,
        1
    );

    $position = strripos($html, '</body>');

    if ($position === false) {
        return $html;
    }

    return substr($html, 0, $position) . ss_cc_banner_markup() . substr($html, $position);
}

function ss_cc_start_buffer(): void
{
    if (
        is_admin()
        || is_feed()
        || is_embed()
        || is_robots()
        || is_customize_preview()
        || (function_exists('wp_doing_ajax') && wp_doing_ajax())
        || (defined('REST_REQUEST') && REST_REQUEST)
    ) {
        return;
    }

    ob_start('ss_cc_filter');
}

add_action('template_redirect', 'ss_cc_start_buffer', 0);
