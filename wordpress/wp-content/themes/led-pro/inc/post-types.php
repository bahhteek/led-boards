<?php
/**
 * Custom post types and taxonomies.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('init', function () {
    register_post_type('led_product', [
        'labels' => [
            'name' => 'Продукты',
            'singular_name' => 'Продукт',
            'add_new_item' => 'Добавить продукт',
            'edit_item' => 'Редактировать продукт',
        ],
        'public' => true,
        'menu_icon' => 'dashicons-screenoptions',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
        'has_archive' => 'products',
        'rewrite' => ['slug' => 'products'],
        'show_in_rest' => true,
    ]);

    register_post_type('led_solution', [
        'labels' => [
            'name' => 'Отрасли',
            'singular_name' => 'Отрасль',
            'add_new_item' => 'Добавить отрасль',
            'edit_item' => 'Редактировать отрасль',
        ],
        'public' => true,
        'menu_icon' => 'dashicons-lightbulb',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
        'has_archive' => 'solutions',
        'rewrite' => ['slug' => 'solutions'],
        'show_in_rest' => true,
    ]);

    register_post_type('led_case', [
        'labels' => [
            'name' => 'Кейсы',
            'singular_name' => 'Кейс',
            'add_new_item' => 'Добавить кейс',
            'edit_item' => 'Редактировать кейс',
        ],
        'public' => true,
        'menu_icon' => 'dashicons-portfolio',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
        'has_archive' => 'cases',
        'rewrite' => ['slug' => 'cases'],
        'show_in_rest' => true,
    ]);

    register_post_type('led_lead', [
        'labels' => [
            'name' => 'Заявки',
            'singular_name' => 'Заявка',
            'edit_item' => 'Просмотр заявки',
        ],
        'public' => false,
        'show_ui' => true,
        'menu_icon' => 'dashicons-email-alt2',
        'supports' => ['title', 'custom-fields'],
        'capability_type' => 'post',
    ]);

    register_taxonomy('led_product_category', ['led_product'], [
        'labels' => [
            'name' => 'Категории продуктов',
            'singular_name' => 'Категория продукта',
        ],
        'public' => true,
        'hierarchical' => true,
        'rewrite' => ['slug' => 'product-category'],
        'show_admin_column' => true,
        'show_in_rest' => true,
    ]);

    register_taxonomy('led_market', ['led_product', 'led_solution', 'led_case'], [
        'labels' => [
            'name' => 'Рынки',
            'singular_name' => 'Рынок',
        ],
        'public' => true,
        'hierarchical' => true,
        'rewrite' => ['slug' => 'markets'],
        'show_admin_column' => true,
        'show_in_rest' => true,
    ]);
});
