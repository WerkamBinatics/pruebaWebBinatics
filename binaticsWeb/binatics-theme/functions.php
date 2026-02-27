<?php
if (!defined('ABSPATH')) {
    exit;
}

function binatics_theme_setup(): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'primary' => __('Primary Menu', 'binatics'),
        'footer' => __('Footer Menu', 'binatics'),
    ]);
}
add_action('after_setup_theme', 'binatics_theme_setup');

function binatics_enqueue_assets(): void {
    wp_enqueue_style(
        'binatics-fonts',
        'https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&family=JetBrains+Mono:wght@400;500&display=swap',
        [],
        null
    );

    wp_enqueue_style('binatics-main', get_template_directory_uri() . '/assets/css/main.css', ['binatics-fonts'], filemtime(get_template_directory() . '/assets/css/main.css'));
    wp_enqueue_style('binatics-style', get_stylesheet_uri(), ['binatics-main'], filemtime(get_template_directory() . '/style.css'));

    wp_enqueue_script('binatics-main', get_template_directory_uri() . '/assets/js/main.js', [], filemtime(get_template_directory() . '/assets/js/main.js'), true);
}
add_action('wp_enqueue_scripts', 'binatics_enqueue_assets');
