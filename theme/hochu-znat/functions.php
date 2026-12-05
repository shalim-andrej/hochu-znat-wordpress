<?php
if (!defined('ABSPATH')) { exit; }
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('html5', array('style', 'script'));
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('hz-studio', get_stylesheet_uri(), array(), '1.1.0');
    wp_enqueue_script('hz-studio', get_template_directory_uri() . '/assets/site.js', array(), '1.1.0', true);
});
add_filter('pre_get_document_title', function () {
    return 'Хочу Знать — школа маленьких открытий';
});
function hz_sanitize_max_url($value) {
    $url = esc_url_raw($value, array('https'));
    $host = strtolower((string) wp_parse_url($url, PHP_URL_HOST));
    return ($host === 'max.ru' || $host === 'www.max.ru') ? $url : 'https://max.ru/id591002056026_biz';
}
add_action('customize_register', function ($customizer) {
    $customizer->add_section('hz_contacts', array('title' => 'Хочу Знать: MAX', 'priority' => 30));
    $customizer->add_setting('hz_max_url', array('default' => 'https://max.ru/id591002056026_biz', 'sanitize_callback' => 'hz_sanitize_max_url'));
    $customizer->add_control('hz_max_url', array('label' => 'HTTPS-ссылка на канал max.ru', 'description' => 'Ссылка используется во всех кнопках записи и перехода в канал.', 'section' => 'hz_contacts', 'type' => 'url'));
});
