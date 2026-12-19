<?php
/**
 * Services section four groups, every service is an in-place accordion row
 * (description, «what is included», tool logos only). No navigation to another page.
 * Group order (2 columns): analysis | design, sites | telegram.
 * Heading texts stay editable through SCF fields on the translated Home pages.
 * The services themselves live in template-parts/services-data.php.
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once get_stylesheet_directory() . '/template-parts/services-data.php';

$page_id = get_queried_object_id();

if (!$page_id && function_exists('pll_get_post')) {
    $front_page_id = (int) get_option('page_on_front');
    $translated_front_page_id = pll_get_post($front_page_id);

    if ($translated_front_page_id) {
        $page_id = (int) $translated_front_page_id;
    }
}

if (!$page_id) {
    $page_id = (int) get_option('page_on_front');
}

$get_home_field = static function ($field_name, $fallback = '') use ($page_id) {
    if (!function_exists('get_field')) {
        return $fallback;
    }

    $value = get_field($field_name, $page_id);

    if ($value === null || $value === false || $value === '' || is_array($value)) {
        return $fallback;
    }

    return $value;
};

$services_label = $get_home_field('services_label', 'Services');
$services_title = $get_home_field('services_title', 'С какими задачами я помогаю');
$services_lead = $get_home_field(
    'services_lead',
    'Помогаю собрать понятную систему: от первого клика по рекламе до заявки, обработки данных и дальнейшего развития сайта.'
);

$ss_lang = ss_services_lang();
$ss_ui = ss_services_ui($ss_lang);
$ss_groups = ss_services_catalog($ss_lang);
$ss_order = array('automation' => 0, 'design' => 1, 'sites' => 2, 'telegram' => 3);
usort($ss_groups, static function ($a, $b) use ($ss_order) {
    return ($ss_order[$a['key']] ?? 9) <=> ($ss_order[$b['key']] ?? 9);
});
$ss_tool_defs = array(
    'sheets' => array('Google Sheets', '#34A853', 'M11.318 12.545H7.91v-1.909h3.41v1.91zM14.728 0v6h6l-6-6zm1.363 10.636h-3.41v1.91h3.41v-1.91zm0 3.273h-3.41v1.91h3.41v-1.91zM20.727 6.5v15.864c0 .904-.732 1.636-1.636 1.636H4.909a1.636 1.636 0 0 1-1.636-1.636V1.636C3.273.732 4.005 0 4.909 0h9.318v6.5h6.5zm-3.273 2.773H6.545v7.909h10.91v-7.91zm-6.136 4.636H7.91v1.91h3.41v-1.91z'),
    'notion' => array('Notion', '#000000', 'M4.459 4.208c.746.606 1.026.56 2.428.466l13.215-.793c.28 0 .047-.28-.046-.326L17.86 1.968c-.42-.326-.981-.7-2.055-.607L3.01 2.295c-.466.046-.56.28-.374.466zm.793 3.08v13.904c0 .747.373 1.027 1.214.98l14.523-.84c.841-.046.935-.56.935-1.167V6.354c0-.606-.233-.933-.748-.887l-15.177.887c-.56.047-.747.327-.747.933zm14.337.745c.093.42 0 .84-.42.888l-.7.14v10.264c-.608.327-1.168.514-1.635.514-.748 0-.935-.234-1.495-.933l-4.577-7.186v6.952L12.21 19s0 .84-1.168.84l-3.222.186c-.093-.186 0-.653.327-.746l.84-.233V9.854L7.822 9.76c-.094-.42.14-1.026.793-1.073l3.456-.233 4.764 7.279v-6.44l-1.215-.139c-.093-.514.28-.887.747-.933zM1.936 1.035l13.31-.98c1.634-.14 2.055-.047 3.082.7l4.249 2.986c.7.513.934.653.934 1.213v16.378c0 1.026-.373 1.634-1.68 1.726l-15.458.934c-.98.047-1.448-.093-1.962-.747l-3.129-4.06c-.56-.747-.793-1.306-.793-1.96V2.667c0-.839.374-1.54 1.447-1.632z'),
    'miro' => array('Miro', '#050038', 'M17.392 0H13.9L17 4.808 10.444 0H6.949l3.102 6.3L3.494 0H0l3.05 8.131L0 24h3.494L10.05 6.985 6.949 24h3.494L17 5.494 13.899 24h3.493L24 3.672 17.392 0z'),
    'n8n' => array('n8n', '#FF91AC', 'M4.8 16.8c.45 0 .6-.15.6-.6V15c0-1.8.6-2.4 2.4-2.4H9c1.8 0 2.4.6 2.4 2.4v1.2c0 .45.15.6.6.6s.6-.15.6-.6V15c0-1.8.6-2.4 2.4-2.4h1.2c1.8 0 2.4.6 2.4 2.4v1.2c0 .45.15.6.6.6s.6-.15.6-.6V15c0-1.8.6-2.4 2.4-2.4h1.2c.45 0 .6-.15.6-.6s-.15-.6-.6-.6h-1.2c-1.8 0-2.4-.6-2.4-2.4V7.8c0-.45-.15-.6-.6-.6s-.6.15-.6.6V9c0 1.8-.6 2.4-2.4 2.4H15c-1.8 0-2.4-.6-2.4-2.4V7.8c0-.45-.15-.6-.6-.6s-.6.15-.6.6V9c0 1.8-.6 2.4-2.4 2.4H7.8c-1.8 0-2.4-.6-2.4-2.4V7.8c0-.45-.15-.6-.6-.6s-.6.15-.6.6V9c0 1.8-.6 2.4-2.4 2.4H.6c-.45 0-.6.15-.6.6s.15.6.6.6h1.2c1.8 0 2.4.6 2.4 2.4v1.2c0 .45.15.6.6.6'),
    'make' => array('Make', '#6D00CC', 'M13.38 3.498c-.27 0-.511.19-.566.465L9.85 18.986a.578.578 0 0 0 .453.678l4.095.826a.58.58 0 0 0 .682-.455l2.963-15.021a.578.578 0 0 0-.453-.678l-4.096-.826a.589.589 0 0 0-.113-.012zm-5.876.098a.576.576 0 0 0-.516.318L.062 17.697a.575.575 0 0 0 .256.774l3.733 1.877a.578.578 0 0 0 .775-.258l6.926-13.781a.577.577 0 0 0-.256-.776L7.762 3.658a.571.571 0 0 0-.258-.062zm11.74.115a.576.576 0 0 0-.576.576v15.426c0 .318.258.578.576.578h4.178a.58.58 0 0 0 .578-.578V4.287a.578.578 0 0 0-.578-.576Z'),
    'hubspot' => array('HubSpot', '#FF7A59', 'M18.164 7.93V5.084a2.198 2.198 0 001.267-1.978v-.067A2.2 2.2 0 0017.238.845h-.067a2.2 2.2 0 00-2.193 2.193v.067a2.196 2.196 0 001.252 1.973l.013.006v2.852a6.22 6.22 0 00-2.969 1.31l.012-.01-7.828-6.095A2.497 2.497 0 104.3 4.656l-.012.006 7.697 5.991a6.176 6.176 0 00-1.038 3.446c0 1.343.425 2.588 1.147 3.607l-.013-.02-2.342 2.343a1.968 1.968 0 00-.58-.095h-.002a2.033 2.033 0 102.033 2.033 1.978 1.978 0 00-.1-.595l.005.014 2.317-2.317a6.247 6.247 0 104.782-11.134l-.036-.005zm-.964 9.378a3.206 3.206 0 113.215-3.207v.002a3.206 3.206 0 01-3.207 3.207z'),
    'telegram' => array('Telegram', '#26A5E4', 'M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z'),
    'claude' => array('Claude', '#D97757', 'm4.7144 15.9555 4.7174-2.6471.079-.2307-.079-.1275h-.2307l-.7893-.0486-2.6956-.0729-2.3375-.0971-2.2646-.1214-.5707-.1215-.5343-.7042.0546-.3522.4797-.3218.686.0608 1.5179.1032 2.2767.1578 1.6514.0972 2.4468.255h.3886l.0546-.1579-.1336-.0971-.1032-.0972L6.973 9.8356l-2.55-1.6879-1.3356-.9714-.7225-.4918-.3643-.4614-.1578-1.0078.6557-.7225.8803.0607.2246.0607.8925.686 1.9064 1.4754 2.4893 1.8336.3643.3035.1457-.1032.0182-.0728-.164-.2733-1.3539-2.4467-1.445-2.4893-.6435-1.032-.17-.6194c-.0607-.255-.1032-.4674-.1032-.7285L6.287.1335 6.6997 0l.9957.1336.419.3642.6192 1.4147 1.0018 2.2282 1.5543 3.0296.4553.8985.2429.8318.091.255h.1579v-.1457l.1275-1.706.2368-2.0947.2307-2.6957.0789-.7589.3764-.9107.7468-.4918.5828.2793.4797.686-.0668.4433-.2853 1.8517-.5586 2.9021-.3643 1.9429h.2125l.2429-.2429.9835-1.3053 1.6514-2.0643.7286-.8196.85-.9046.5464-.4311h1.0321l.759 1.1293-.34 1.1657-1.0625 1.3478-.8804 1.1414-1.2628 1.7-.7893 1.36.0729.1093.1882-.0183 2.8535-.607 1.5421-.2794 1.8396-.3157.8318.3886.091.3946-.3278.8075-1.967.4857-2.3072.4614-3.4364.8136-.0425.0304.0486.0607 1.5482.1457.6618.0364h1.621l3.0175.2247.7892.522.4736.6376-.079.4857-1.2142.6193-1.6393-.3886-3.825-.9107-1.3113-.3279h-.1822v.1093l1.0929 1.0686 2.0035 1.8092 2.5075 2.3314.1275.5768-.3218.4554-.34-.0486-2.2039-1.6575-.85-.7468-1.9246-1.621h-.1275v.17l.4432.6496 2.3436 3.5214.1214 1.0807-.17.3521-.6071.2125-.6679-.1214-1.3721-1.9246L14.38 17.959l-1.1414-1.9428-.1397.079-.674 7.2552-.3156.3703-.7286.2793-.6071-.4614-.3218-.7468.3218-1.4753.3886-1.9246.3157-1.53.2853-1.9004.17-.6314-.0121-.0425-.1397.0182-1.4328 1.9672-2.1796 2.9446-1.7243 1.8456-.4128.164-.7164-.3704.0667-.6618.4008-.5889 2.386-3.0357 1.4389-1.882.929-1.0868-.0062-.1579h-.0546l-6.3385 4.1164-1.1293.1457-.4857-.4554.0608-.7467.2307-.2429 1.9064-1.3114Z'),
    'react' => array('React', '#61DAFB', 'M14.23 12.004a2.236 2.236 0 0 1-2.235 2.236 2.236 2.236 0 0 1-2.236-2.236 2.236 2.236 0 0 1 2.235-2.236 2.236 2.236 0 0 1 2.236 2.236zm2.648-10.69c-1.346 0-3.107.96-4.888 2.622-1.78-1.653-3.542-2.602-4.887-2.602-.41 0-.783.093-1.106.278-1.375.793-1.683 3.264-.973 6.365C1.98 8.917 0 10.42 0 12.004c0 1.59 1.99 3.097 5.043 4.03-.704 3.113-.39 5.588.988 6.38.32.187.69.275 1.102.275 1.345 0 3.107-.96 4.888-2.624 1.78 1.654 3.542 2.603 4.887 2.603.41 0 .783-.09 1.106-.275 1.374-.792 1.683-3.263.973-6.365C22.02 15.096 24 13.59 24 12.004c0-1.59-1.99-3.097-5.043-4.032.704-3.11.39-5.587-.988-6.38-.318-.184-.688-.277-1.092-.278zm-.005 1.09v.006c.225 0 .406.044.558.127.666.382.955 1.835.73 3.704-.054.46-.142.945-.25 1.44-.96-.236-2.006-.417-3.107-.534-.66-.905-1.345-1.727-2.035-2.447 1.592-1.48 3.087-2.292 4.105-2.295zm-9.77.02c1.012 0 2.514.808 4.11 2.28-.686.72-1.37 1.537-2.02 2.442-1.107.117-2.154.298-3.113.538-.112-.49-.195-.964-.254-1.42-.23-1.868.054-3.32.714-3.707.19-.09.4-.127.563-.132zm4.882 3.05c.455.468.91.992 1.36 1.564-.44-.02-.89-.034-1.345-.034-.46 0-.915.01-1.36.034.44-.572.895-1.096 1.345-1.565zM12 8.1c.74 0 1.477.034 2.202.093.406.582.802 1.203 1.183 1.86.372.64.71 1.29 1.018 1.946-.308.655-.646 1.31-1.013 1.95-.38.66-.773 1.288-1.18 1.87-.728.063-1.466.098-2.21.098-.74 0-1.477-.035-2.202-.093-.406-.582-.802-1.204-1.183-1.86-.372-.64-.71-1.29-1.018-1.946.303-.657.646-1.313 1.013-1.954.38-.66.773-1.286 1.18-1.868.728-.064 1.466-.098 2.21-.098zm-3.635.254c-.24.377-.48.763-.704 1.16-.225.39-.435.782-.635 1.174-.265-.656-.49-1.31-.676-1.947.64-.15 1.315-.283 2.015-.386zm7.26 0c.695.103 1.365.23 2.006.387-.18.632-.405 1.282-.66 1.933-.2-.39-.41-.783-.64-1.174-.225-.392-.465-.774-.705-1.146zm3.063.675c.484.15.944.317 1.375.498 1.732.74 2.852 1.708 2.852 2.476-.005.768-1.125 1.74-2.857 2.475-.42.18-.88.342-1.355.493-.28-.958-.646-1.956-1.1-2.98.45-1.017.81-2.01 1.085-2.964zm-13.395.004c.278.96.645 1.957 1.1 2.98-.45 1.017-.812 2.01-1.086 2.964-.484-.15-.944-.318-1.37-.5-1.732-.737-2.852-1.706-2.852-2.474 0-.768 1.12-1.742 2.852-2.476.42-.18.88-.342 1.356-.494zm11.678 4.28c.265.657.49 1.312.676 1.948-.64.157-1.316.29-2.016.39.24-.375.48-.762.705-1.158.225-.39.435-.788.636-1.18zm-9.945.02c.2.392.41.783.64 1.175.23.39.465.772.705 1.143-.695-.102-1.365-.23-2.006-.386.18-.63.406-1.282.66-1.933zM17.92 16.32c.112.493.2.968.254 1.423.23 1.868-.054 3.32-.714 3.708-.147.09-.338.128-.563.128-1.012 0-2.514-.807-4.11-2.28.686-.72 1.37-1.536 2.02-2.44 1.107-.118 2.154-.3 3.113-.54zm-11.83.01c.96.234 2.006.415 3.107.532.66.905 1.345 1.727 2.035 2.446-1.595 1.483-3.092 2.295-4.11 2.295-.22-.005-.406-.05-.553-.132-.666-.38-.955-1.834-.73-3.703.054-.46.142-.944.25-1.438zm4.56.64c.44.02.89.034 1.345.034.46 0 .915-.01 1.36-.034-.44.572-.895 1.095-1.345 1.565-.455-.47-.91-.993-1.36-1.565z'),
    'node' => array('Node.js', '#5FA04E', 'M11.998,24c-0.321,0-0.641-0.084-0.922-0.247l-2.936-1.737c-0.438-0.245-0.224-0.332-0.08-0.383 c0.585-0.203,0.703-0.25,1.328-0.604c0.065-0.037,0.151-0.023,0.218,0.017l2.256,1.339c0.082,0.045,0.197,0.045,0.272,0l8.795-5.076 c0.082-0.047,0.134-0.141,0.134-0.238V6.921c0-0.099-0.053-0.192-0.137-0.242l-8.791-5.072c-0.081-0.047-0.189-0.047-0.271,0 L3.075,6.68C2.99,6.729,2.936,6.825,2.936,6.921v10.15c0,0.097,0.054,0.189,0.139,0.235l2.409,1.392 c1.307,0.654,2.108-0.116,2.108-0.89V7.787c0-0.142,0.114-0.253,0.256-0.253h1.115c0.139,0,0.255,0.112,0.255,0.253v10.021 c0,1.745-0.95,2.745-2.604,2.745c-0.508,0-0.909,0-2.026-0.551L2.28,18.675c-0.57-0.329-0.922-0.945-0.922-1.604V6.921 c0-0.659,0.353-1.275,0.922-1.603l8.795-5.082c0.557-0.315,1.296-0.315,1.848,0l8.794,5.082c0.57,0.329,0.924,0.944,0.924,1.603 v10.15c0,0.659-0.354,1.273-0.924,1.604l-8.794,5.078C12.643,23.916,12.324,24,11.998,24z M19.099,13.993 c0-1.9-1.284-2.406-3.987-2.763c-2.731-0.361-3.009-0.548-3.009-1.187c0-0.528,0.235-1.233,2.258-1.233 c1.807,0,2.473,0.389,2.747,1.607c0.024,0.115,0.129,0.199,0.247,0.199h1.141c0.071,0,0.138-0.031,0.186-0.081 c0.048-0.054,0.074-0.123,0.067-0.196c-0.177-2.098-1.571-3.076-4.388-3.076c-2.508,0-4.004,1.058-4.004,2.833 c0,1.925,1.488,2.457,3.895,2.695c2.88,0.282,3.103,0.703,3.103,1.269c0,0.983-0.789,1.402-2.642,1.402 c-2.327,0-2.839-0.584-3.011-1.742c-0.02-0.124-0.126-0.215-0.253-0.215h-1.137c-0.141,0-0.254,0.112-0.254,0.253 c0,1.482,0.806,3.248,4.655,3.248C17.501,17.007,19.099,15.91,19.099,13.993z'),
    'wordpress' => array('WordPress', '#21759B', 'M21.469 6.825c.84 1.537 1.318 3.3 1.318 5.175 0 3.979-2.156 7.456-5.363 9.325l3.295-9.527c.615-1.54.82-2.771.82-3.864 0-.405-.026-.78-.07-1.11m-7.981.105c.647-.03 1.232-.105 1.232-.105.582-.075.514-.93-.067-.899 0 0-1.755.135-2.88.135-1.064 0-2.85-.15-2.85-.15-.585-.03-.661.855-.075.885 0 0 .54.061 1.125.09l1.68 4.605-2.37 7.08L5.354 6.9c.649-.03 1.234-.1 1.234-.1.585-.075.516-.93-.065-.896 0 0-1.746.138-2.874.138-.2 0-.438-.008-.69-.015C4.911 3.15 8.235 1.215 12 1.215c2.809 0 5.365 1.072 7.286 2.833-.046-.003-.091-.009-.141-.009-1.06 0-1.812.923-1.812 1.914 0 .89.513 1.643 1.06 2.531.411.72.89 1.643.89 2.977 0 .915-.354 1.994-.821 3.479l-1.075 3.585-3.9-11.61.001.014zM12 22.784c-1.059 0-2.081-.153-3.048-.437l3.237-9.406 3.315 9.087c.024.053.05.101.078.149-1.12.393-2.325.609-3.582.609M1.211 12c0-1.564.336-3.05.935-4.39L7.29 21.709C3.694 19.96 1.212 16.271 1.211 12M12 0C5.385 0 0 5.385 0 12s5.385 12 12 12 12-5.385 12-12S18.615 0 12 0'),
    'php' => array('PHP', '#777BB4', 'M7.01 10.207h-.944l-.515 2.648h.838c.556 0 .97-.105 1.242-.314.272-.21.455-.559.55-1.049.092-.47.05-.802-.124-.995-.175-.193-.523-.29-1.047-.29zM12 5.688C5.373 5.688 0 8.514 0 12s5.373 6.313 12 6.313S24 15.486 24 12c0-3.486-5.373-6.312-12-6.312zm-3.26 7.451c-.261.25-.575.438-.917.551-.336.108-.765.164-1.285.164H5.357l-.327 1.681H3.652l1.23-6.326h2.65c.797 0 1.378.209 1.744.628.366.418.476 1.002.33 1.752a2.836 2.836 0 0 1-.305.847c-.143.255-.33.49-.561.703zm4.024.715l.543-2.799c.063-.318.039-.536-.068-.651-.107-.116-.336-.174-.687-.174H11.46l-.704 3.625H9.388l1.23-6.327h1.367l-.327 1.682h1.218c.767 0 1.295.134 1.586.401s.378.7.263 1.299l-.572 2.944h-1.389zm7.597-2.265a2.782 2.782 0 0 1-.305.847c-.143.255-.33.49-.561.703a2.44 2.44 0 0 1-.917.551c-.336.108-.765.164-1.286.164h-1.18l-.327 1.682h-1.378l1.23-6.326h2.649c.797 0 1.378.209 1.744.628.366.417.477 1.001.331 1.751zM17.766 10.207h-.943l-.516 2.648h.838c.557 0 .971-.105 1.242-.314.272-.21.455-.559.551-1.049.092-.47.049-.802-.125-.995s-.524-.29-1.047-.29z'),
    'js' => array('JavaScript', '#F7DF1E', 'M0 0h24v24H0V0zm22.034 18.276c-.175-1.095-.888-2.015-3.003-2.873-.736-.345-1.554-.585-1.797-1.14-.091-.33-.105-.51-.046-.705.15-.646.915-.84 1.515-.66.39.12.75.42.976.9 1.034-.676 1.034-.676 1.755-1.125-.27-.42-.404-.601-.586-.78-.63-.705-1.469-1.065-2.834-1.034l-.705.089c-.676.165-1.32.525-1.71 1.005-1.14 1.291-.811 3.541.569 4.471 1.365 1.02 3.361 1.244 3.616 2.205.24 1.17-.87 1.545-1.966 1.41-.811-.18-1.26-.586-1.755-1.336l-1.83 1.051c.21.48.45.689.81 1.109 1.74 1.756 6.09 1.666 6.871-1.004.029-.09.24-.705.074-1.65l.046.067zm-8.983-7.245h-2.248c0 1.938-.009 3.864-.009 5.805 0 1.232.063 2.363-.138 2.711-.33.689-1.18.601-1.566.48-.396-.196-.597-.466-.83-.855-.063-.105-.11-.196-.127-.196l-1.825 1.125c.305.63.75 1.172 1.324 1.517.855.51 2.004.675 3.207.405.783-.226 1.458-.691 1.811-1.411.51-.93.402-2.07.397-3.346.012-2.054 0-4.109 0-6.179l.004-.056z'),
    'html' => array('HTML5', '#E34F26', 'M1.5 0h21l-1.91 21.563L11.977 24l-8.564-2.438L1.5 0zm7.031 9.75l-.232-2.718 10.059.003.23-2.622L5.412 4.41l.698 8.01h9.126l-.326 3.426-2.91.804-2.955-.81-.188-2.11H6.248l.33 4.171L12 19.351l5.379-1.443.744-8.157H8.531z'),
    'css' => array('CSS', '#663399', 'M0 0v20.16A3.84 3.84 0 0 0 3.84 24h16.32A3.84 3.84 0 0 0 24 20.16V3.84A3.84 3.84 0 0 0 20.16 0Zm14.256 13.08c1.56 0 2.28 1.08 2.304 2.64h-1.608c.024-.288-.048-.6-.144-.84-.096-.192-.288-.264-.552-.264-.456 0-.696.264-.696.84-.024.576.288.888.768 1.08.72.288 1.608.744 1.92 1.296q.432.648.432 1.656c0 1.608-.912 2.592-2.496 2.592-1.656 0-2.4-1.032-2.424-2.688h1.68c0 .792.264 1.176.792 1.176.264 0 .456-.072.552-.24.192-.312.24-1.176-.048-1.512-.312-.408-.912-.6-1.32-.816q-.828-.396-1.224-.936c-.24-.36-.36-.888-.36-1.536 0-1.44.936-2.472 2.424-2.448m5.4 0c1.584 0 2.304 1.08 2.328 2.64h-1.608c0-.288-.048-.6-.168-.84-.096-.192-.264-.264-.528-.264-.48 0-.72.264-.72.84s.288.888.792 1.08c.696.288 1.608.744 1.92 1.296.264.432.408.984.408 1.656.024 1.608-.888 2.592-2.472 2.592-1.68 0-2.424-1.056-2.448-2.688h1.68c0 .744.264 1.176.792 1.176.264 0 .456-.072.552-.24.216-.312.264-1.176-.048-1.512-.288-.408-.888-.6-1.32-.816-.552-.264-.96-.576-1.2-.936s-.36-.888-.36-1.536c-.024-1.44.912-2.472 2.4-2.448m-11.031.018c.711-.006 1.419.198 1.839.63.432.432.672 1.128.648 1.992H9.336c.024-.456-.096-.792-.432-.96-.312-.144-.768-.048-.888.24-.12.264-.192.576-.168.864v3.504c0 .744.264 1.128.768 1.128a.65.65 0 0 0 .552-.264c.168-.24.192-.552.168-.84h1.776c.096 1.632-.984 2.712-2.568 2.688-1.536 0-2.496-.864-2.472-2.472v-4.032c0-.816.24-1.44.696-1.848.432-.408 1.146-.624 1.857-.63'),
    'figma' => array('Figma', '#F24E1E', 'M15.852 8.981h-4.588V0h4.588c2.476 0 4.49 2.014 4.49 4.49s-2.014 4.491-4.49 4.491zM12.735 7.51h3.117c1.665 0 3.019-1.355 3.019-3.019s-1.355-3.019-3.019-3.019h-3.117V7.51zm0 1.471H8.148c-2.476 0-4.49-2.014-4.49-4.49S5.672 0 8.148 0h4.588v8.981zm-4.587-7.51c-1.665 0-3.019 1.355-3.019 3.019s1.354 3.02 3.019 3.02h3.117V1.471H8.148zm4.587 15.019H8.148c-2.476 0-4.49-2.014-4.49-4.49s2.014-4.49 4.49-4.49h4.588v8.98zM8.148 8.981c-1.665 0-3.019 1.355-3.019 3.019s1.355 3.019 3.019 3.019h3.117V8.981H8.148zM8.172 24c-2.489 0-4.515-2.014-4.515-4.49s2.014-4.49 4.49-4.49h4.588v4.441c0 2.503-2.047 4.539-4.563 4.539zm-.024-7.51a3.023 3.023 0 0 0-3.019 3.019c0 1.665 1.365 3.019 3.044 3.019 1.705 0 3.093-1.376 3.093-3.068v-2.97H8.148zm7.704 0h-.098c-2.476 0-4.49-2.014-4.49-4.49s2.014-4.49 4.49-4.49h.098c2.476 0 4.49 2.014 4.49 4.49s-2.014 4.49-4.49 4.49zm-.097-7.509c-1.665 0-3.019 1.355-3.019 3.019s1.355 3.019 3.019 3.019h.098c1.665 0 3.019-1.355 3.019-3.019s-1.355-3.019-3.019-3.019h-.098z'),
    'gtm' => array('Tag Manager', '#246FDB', 'M12.003 0a3 3 0 0 0-2.121 5.121l6.865 6.865-4.446 4.541 1.745 1.836a3.432 3.432 0 0 1 .7.739l.012.011-.001.002a3.432 3.432 0 0 1 .609 1.953 3.432 3.432 0 0 1-.09.78l7.75-7.647c.031-.029.067-.05.098-.08.023-.023.038-.052.06-.076a2.994 2.994 0 0 0-.06-4.166l-9-9A2.99 2.99 0 0 0 12.003 0zM8.63 2.133L.88 9.809a2.998 2.998 0 0 0 0 4.238l7.7 7.75a3.432 3.432 0 0 1-.077-.729 3.432 3.432 0 0 1 3.431-3.431 3.432 3.432 0 0 1 .826.101l-5.523-5.81 4.371-4.373-2.08-2.08c-.903-.904-1.193-2.183-.898-3.342zm3.304 16.004a2.932 2.932 0 0 0-2.931 2.931A2.932 2.932 0 0 0 11.934 24a2.932 2.932 0 0 0 2.932-2.932 2.932 2.932 0 0 0-2.932-2.931z'),
    'ga' => array('Analytics', '#E37400', 'M22.84 2.9982v17.9987c.0086 1.6473-1.3197 2.9897-2.967 2.9984a2.9808 2.9808 0 01-.3677-.0208c-1.528-.226-2.6477-1.5558-2.6105-3.1V3.1204c-.0369-1.5458 1.0856-2.8762 2.6157-3.1 1.6361-.1915 3.1178.9796 3.3093 2.6158.014.1201.0208.241.0202.3619zM4.1326 18.0548c-1.6417 0-2.9726 1.331-2.9726 2.9726C1.16 22.6691 2.4909 24 4.1326 24s2.9726-1.3309 2.9726-2.9726-1.331-2.9726-2.9726-2.9726zm7.8728-9.0098c-.0171 0-.0342 0-.0513.0003-1.6495.0904-2.9293 1.474-2.891 3.1256v7.9846c0 2.167.9535 3.4825 2.3505 3.763 1.6118.3266 3.1832-.7152 3.5098-2.327.04-.1974.06-.3983.0593-.5998v-8.9585c.003-1.6474-1.33-2.9852-2.9773-2.9882z'),
    'gsc' => array('Search Console', '#458CF5', 'M8.548 1.156L6.832 2.872v1.682h1.716zm0 3.398v.035H6.832v-.035H3.386L0 7.844v3.577h2.826V8.94c0-.525.429-.954.954-.954h16.476c.525 0 .954.43.954.954v2.48h2.754V7.844l-3.386-3.29H17.3v.035h-1.717v-.035zm7.035 0H17.3V2.872l-1.717-1.716zM8.679 1.188V2.84h6.773V1.188zm11.471 7.07a.834.834 0 00-.132.01l-.543.002c-5.216.014-10.432-.008-15.648.01-.435-.063-.794.436-.716.883v2.264h17.812c-.016-.888.045-1.782-.034-2.666-.104-.342-.427-.502-.739-.502zm-15.422.634a.689.698 0 01.689.698.689.698 0 01-.689.697.689.698 0 01-.688-.697.689.698 0 01.688-.698zm2.134 0a.689.698 0 01.689.698.689.698 0 01-.689.697.689.698 0 01-.688-.697.689.698 0 01.688-.698zM.036 11.645v9.156c0 1.05.858 1.908 1.907 1.908h.883V11.645zm21.174 0v11.064h.882c1.05 0 1.908-.858 1.908-1.908v-9.156zM4.057 13.133v6.85h6.137v-6.85zm13.243.021v3.777l-1.708.977-1.708-.977v-3.758a4.006 4.006 0 000 7.23v2.441h3.457v-2.442a4.006 4.006 0 00-.041-7.248zm-13.243 8.26v1.43h7.925v-1.43z'),
    'framer' => array('Framer', '#0055FF', 'M4 0h16v8h-8zM4 8h8l8 8H4zM4 16h8v8z'),
    'cf' => array('Cloudflare', '#F38020', 'M16.5088 16.8447c.1475-.5068.0908-.9707-.1553-1.3154-.2246-.3164-.6045-.499-1.0615-.5205l-8.6592-.1123a.1559.1559 0 0 1-.1333-.0713c-.0283-.042-.0351-.0986-.021-.1553.0278-.084.1123-.1484.2036-.1562l8.7359-.1123c1.0351-.0489 2.1601-.8868 2.5537-1.9136l.499-1.3013c.0215-.0561.0293-.1128.0147-.168-.5625-2.5463-2.835-4.4453-5.5499-4.4453-2.5039 0-4.6284 1.6177-5.3876 3.8614-.4927-.3658-1.1187-.5625-1.794-.499-1.2026.119-2.1665 1.083-2.2861 2.2856-.0283.31-.0069.6128.0635.894C1.5683 13.171 0 14.7754 0 16.752c0 .1748.0142.3515.0352.5273.0141.083.0844.1475.1689.1475h15.9814c.0909 0 .1758-.0645.2032-.1553l.12-.4268zm2.7568-5.5634c-.0771 0-.1611 0-.2383.0112-.0566 0-.1054.0415-.127.0976l-.3378 1.1744c-.1475.5068-.0918.9707.1543 1.3164.2256.3164.6055.498 1.0625.5195l1.8437.1133c.0557 0 .1055.0263.1329.0703.0283.043.0351.1074.0214.1562-.0283.084-.1132.1485-.204.1553l-1.921.1123c-1.041.0488-2.1582.8867-2.5527 1.914l-.1406.3585c-.0283.0713.0215.1416.0986.1416h6.5977c.0771 0 .1474-.0489.169-.126.1122-.4082.1757-.837.1757-1.2803 0-2.6025-2.125-4.727-4.7344-4.727'),
);
$ss_tool_sets = array(
    'audit' => array('sheets', 'notion', 'miro'),
    'crm-forms' => array('n8n', 'make', 'hubspot', 'sheets', 'telegram'),
    'ai-agents' => array('claude', 'n8n', 'telegram', 'sheets'),
    'telegram-bots' => array('telegram', 'n8n', 'sheets', 'claude'),
    'telegram-mini-apps' => array('telegram', 'react', 'node', 'sheets'),
    'web-development' => array('wordpress', 'php', 'js', 'html', 'css'),
    'landing-pages' => array('wordpress', 'figma', 'gtm', 'ga'),
    'site-strategy' => array('notion', 'miro', 'ga', 'gsc'),
    'ui-ux' => array('figma', 'framer', 'miro'),
    'site-support' => array('wordpress', 'cf', 'ga', 'gsc'),
);
$ss_plus = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 6v12M6 12h12"/></svg>';
?>
    <section class="services-section section-shell reveal-on-scroll" id="services" aria-labelledby="services-title">
      <style>
        #services .sv { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; align-items: start; margin-top: 30px; }
        #services .sv-group { border: 1px solid rgba(20, 22, 26, 0.2); border-radius: 18px; background: var(--color-white, #fff); box-shadow: 0 1px 0 rgba(20, 22, 26, 0.05), 0 14px 30px -18px rgba(20, 22, 26, 0.35); overflow: hidden; }
        #services .sv-group summary { display: flex; align-items: flex-start; justify-content: space-between; gap: 14px; padding: 22px 22px 14px; list-style: none; cursor: pointer; }
        #services .sv-group summary::-webkit-details-marker { display: none; }
        #services .sv-group summary strong { display: block; font-size: 1.3rem; font-weight: 800; line-height: 1.15; color: var(--color-text, #111); }
        #services .sv-group summary em { display: block; margin-top: 6px; color: var(--color-muted, #5f5f5f); font-style: normal; font-size: 0.92rem; line-height: 1.45; }
        #services .sv-group summary i { position: relative; display: none; flex: 0 0 auto; width: 28px; height: 28px; margin-top: 2px; border: 1px solid rgba(20, 22, 26, 0.25); border-radius: 50%; }
        #services .sv-group summary i::before,
        #services .sv-group summary i::after { position: absolute; top: 50%; left: 50%; width: 10px; height: 1.5px; background: var(--v2-dark, #14161a); content: ""; transform: translate(-50%, -50%); transition: transform 0.25s ease; }
        #services .sv-group summary i::after { transform: translate(-50%, -50%) rotate(90deg); }
        #services .sv-group[open] summary i::after { transform: translate(-50%, -50%) rotate(0); }
        #services .sv-list { display: grid; gap: 10px; margin: 0; padding: 4px 14px 16px; list-style: none; }

        #services .sv-item { border: 1px solid rgba(20, 22, 26, 0.14); border-radius: 14px; background: #faf8f1; transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.25s ease; }
        #services .sv-item:hover { border-color: rgba(20, 22, 26, 0.34); box-shadow: 0 8px 18px -12px rgba(20, 22, 26, 0.4); }
        #services .sv-item.is-open { border-color: var(--v2-dark, #14161a); background: var(--color-white, #fff); box-shadow: 0 12px 26px -14px rgba(20, 22, 26, 0.45); }
        #services .sv-row { -webkit-tap-highlight-color: transparent; display: flex; align-items: center; justify-content: space-between; gap: 14px; width: 100%; margin: 0; padding: 14px 14px 14px 16px; border: 0; border-radius: 14px; background: none; color: inherit; font: inherit; text-align: left; cursor: pointer; }
        #services .sv-row:focus { outline: none; }
        #services .sv-item:not(.is-open) .sv-row:focus-visible { outline: 2px solid var(--v2-dark, #14161a); outline-offset: -2px; }
        #services .sv-row__txt { min-width: 0; }
        #services .sv-row__txt strong { display: block; font-size: 1rem; font-weight: 700; line-height: 1.3; color: var(--color-text, #111); }
        #services .sv-row__txt span { display: block; margin-top: 3px; color: var(--color-muted, #5f5f5f); font-size: 0.88rem; line-height: 1.4; }
        #services .sv-row__go { display: inline-grid; width: 32px; height: 32px; flex: 0 0 auto; place-items: center; border: 1px solid rgba(20, 22, 26, 0.16); border-radius: 50%; background: var(--color-white, #fff); transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.3s ease; }
        #services .sv-row__go svg { width: 16px; height: 16px; fill: none; stroke: var(--v2-dark, #14161a); stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        #services .sv-item:hover .sv-row__go { background: var(--color-yellow, #ffd84d); border-color: transparent; }
        #services .sv-item.is-open .sv-row__go { background: var(--color-yellow, #ffd84d); border-color: transparent; transform: rotate(45deg); }

        #services .sv-panel { display: grid; grid-template-rows: 0fr; visibility: hidden; transition: grid-template-rows 0.3s ease, visibility 0s linear 0.3s; }
        #services .sv-item.is-open .sv-panel { grid-template-rows: 1fr; visibility: visible; transition: grid-template-rows 0.3s ease, visibility 0s; }
        #services .sv-panel__in { min-height: 0; overflow: hidden; }
        #services .sv-panel__body { margin: 0 16px; padding: 14px 0 16px; border-top: 1px solid rgba(20, 22, 26, 0.12); }
        #services .sv-panel__label { margin: 0 0 8px; color: var(--color-muted, #5f5f5f); font-size: 0.74rem; font-weight: 800; letter-spacing: 0.06em; text-transform: uppercase; }
        #services .sv-panel ul { display: grid; gap: 7px; margin: 0; padding: 0; list-style: none; }
        #services .sv-panel li { position: relative; padding-left: 20px; font-size: 0.94rem; line-height: 1.45; color: var(--color-text, #111); }
        #services .sv-panel li::before { position: absolute; top: 0.55em; left: 2px; width: 7px; height: 7px; border-radius: 50%; background: var(--color-yellow, #ffd84d); box-shadow: 0 0 0 1px rgba(20, 22, 26, 0.2); content: ""; }
        #services .sv-panel ul.sv-tools { display: flex; flex-wrap: wrap; gap: 10px; margin: 16px 0 0; padding: 0; list-style: none; }
        #services .sv-panel ul.sv-tools li { display: inline-grid; width: 42px; height: 42px; padding: 0; place-items: center; border: 1px solid rgba(20, 22, 26, 0.16); border-radius: 12px; background: var(--color-white, #fff); box-shadow: 0 1px 0 rgba(20, 22, 26, 0.04); transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease; }
        #services .sv-panel ul.sv-tools li::before { display: none; }
        #services .sv-panel ul.sv-tools li:hover { transform: translateY(-2px); border-color: rgba(20, 22, 26, 0.34); box-shadow: 0 8px 14px -8px rgba(20, 22, 26, 0.45); }
        #services .sv-tools svg { width: 22px; height: 22px; }

        #services .sv-undecided { grid-column: 1 / -1; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px 24px; padding: 20px 22px; border: 1px dashed rgba(20, 22, 26, 0.4); border-radius: 18px; }
        #services .sv-undecided strong { display: block; font-size: 1.05rem; color: var(--color-text, #111); }
        #services .sv-undecided span { display: block; margin-top: 2px; color: var(--color-muted, #5f5f5f); font-size: 0.92rem; }
        @media (max-width: 899px) {
          #services .sv { grid-template-columns: 1fr; }
          #services .sv-group summary { padding: 18px 16px 12px; }
          #services .sv-group summary i { display: block; }
          #services .sv-list { padding: 4px 10px 12px; }
        }
        @media (prefers-reduced-motion: reduce) {
          #services .sv-item, #services .sv-row__go, #services .sv-panel, #services .sv-group summary i::before, #services .sv-group summary i::after { transition: none; }
        }
      </style>
      <div class="section-heading">
        <p class="eyebrow"><?php echo esc_html($services_label); ?></p>
        <h2 id="services-title"><?php echo esc_html($services_title); ?></h2>
        <p>
          <?php echo esc_html($services_lead); ?>
        </p>
      </div>

      <div class="sv" id="services-groups">
        <?php foreach ($ss_groups as $ss_group) : ?>
          <details class="sv-group" open>
            <summary>
              <span>
                <strong><?php echo esc_html($ss_group['title']); ?></strong>
                <em><?php echo esc_html($ss_group['lead']); ?></em>
              </span>
              <i aria-hidden="true"></i>
            </summary>
            <ul class="sv-list">
              <?php foreach ($ss_group['items'] as $ss_item) : ?>
                <?php $ss_pid = 'sv-panel-' . $ss_item['slug']; ?>
                <li class="sv-item" id="svc-<?php echo esc_attr($ss_item['slug']); ?>" data-slug="<?php echo esc_attr($ss_item['slug']); ?>">
                  <button class="sv-row" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr($ss_pid); ?>">
                    <span class="sv-row__txt">
                      <strong><?php echo esc_html($ss_item['title']); ?></strong>
                      <span><?php echo esc_html($ss_item['text']); ?></span>
                    </span>
                    <span class="sv-row__go" aria-hidden="true"><?php echo $ss_plus; ?></span>
                  </button>
                  <div class="sv-panel" id="<?php echo esc_attr($ss_pid); ?>" role="region" aria-label="<?php echo esc_attr($ss_item['title']); ?>">
                    <div class="sv-panel__in">
                      <div class="sv-panel__body">
                        <p class="sv-panel__label"><?php echo esc_html($ss_ui['includes']); ?></p>
                        <ul>
                          <?php foreach ($ss_item['bullets'] as $ss_bullet) : ?>
                            <li><?php echo esc_html($ss_bullet); ?></li>
                          <?php endforeach; ?>
                        </ul>
                        <?php if (!empty($ss_tool_sets[$ss_item['slug']])) : ?>
                          <ul class="sv-tools">
                            <?php foreach ($ss_tool_sets[$ss_item['slug']] as $ss_tool_id) : ?>
                              <?php if (isset($ss_tool_defs[$ss_tool_id])) : ?>
                                <?php list($ss_tool_name, $ss_tool_color, $ss_tool_path) = $ss_tool_defs[$ss_tool_id]; ?>
                                <li title="<?php echo esc_attr($ss_tool_name); ?>"><svg viewBox="0 0 24 24" role="img" aria-label="<?php echo esc_attr($ss_tool_name); ?>" focusable="false"><path fill="<?php echo esc_attr($ss_tool_color); ?>" d="<?php echo esc_attr($ss_tool_path); ?>"/></svg></li>
                              <?php endif; ?>
                            <?php endforeach; ?>
                          </ul>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          </details>
        <?php endforeach; ?>

        <div class="sv-undecided">
          <div>
            <strong><?php echo esc_html($ss_ui['undecided_title']); ?></strong>
            <span><?php echo esc_html($ss_ui['undecided_text']); ?></span>
          </div>
          <a class="button button--primary" href="#contacts"><?php echo esc_html($ss_ui['discuss']); ?></a>
        </div>
      </div>
      <script>
        (function () {
          var box = document.getElementById('services-groups');

          if (!box) {
            return;
          }

          /* groups: all open on desktop, first one open on phones */
          var groups = box.querySelectorAll('details.sv-group');
          var wide = null;

          function fit() {
            var nowWide = window.innerWidth >= 900;

            if (nowWide === wide) {
              return;
            }

            wide = nowWide;

            Array.prototype.forEach.call(groups, function (group, index) {
              group.open = nowWide || index === 0;
              group.querySelector('summary').style.pointerEvents = nowWide ? 'none' : '';
            });
          }

          fit();
          window.addEventListener('resize', fit);

          /* services: one open row per group, in place */
          function setOpen(item, open) {
            item.classList.toggle('is-open', open);
            item.querySelector('.sv-row').setAttribute('aria-expanded', open ? 'true' : 'false');
          }

          Array.prototype.forEach.call(box.querySelectorAll('.sv-item'), function (item) {
            item.querySelector('.sv-row').addEventListener('click', function () {
              var willOpen = !item.classList.contains('is-open');

              Array.prototype.forEach.call(item.parentNode.children, function (other) {
                if (other !== item) {
                  setOpen(other, false);
                }
              });

              setOpen(item, willOpen);
            });
          });

          /* link from other places: #svc-<slug> opens that row */
          function openFromHash() {
            var match = /^#svc-([a-z0-9-]+)$/.exec(window.location.hash);
            var target = match ? document.getElementById('svc-' + match[1]) : null;

            if (!target || !box.contains(target)) {
              return;
            }

            var group = target.closest('details');

            if (group) {
              group.open = true;
            }

            Array.prototype.forEach.call(target.parentNode.children, function (other) {
              setOpen(other, other === target);
            });
            target.scrollIntoView({ block: 'center' });
          }

          openFromHash();
          window.addEventListener('hashchange', openFromHash);
        })();
      </script>
    </section>
