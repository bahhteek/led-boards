<?php
/**
 * CMB2 field registration.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('cmb2_admin_init', function () {
    if (!function_exists('new_cmb2_box')) {
        return;
    }

    led_pro_register_page_fields();
    led_pro_register_lead_fields();
    led_pro_register_term_fields();
});

function led_pro_register_page_fields(): void
{
    $box = new_cmb2_box([
        'id' => 'led_pro_page_fields',
        'title' => 'LED Pro: поля страницы',
        'object_types' => ['page'],
        'context' => 'normal',
        'priority' => 'high',
        'show_names' => true,
    ]);

    $seo_hero_pages = ['show_on_cb' => 'led_pro_cmb_show_seo_hero_fields'];
    led_pro_add_seo_fields($box, $seo_hero_pages);
    led_pro_add_hero_fields($box, $seo_hero_pages);

    $on_global = ['show_on_cb' => 'led_pro_cmb_show_global_site_meta'];
    $box->add_field(array_merge([
        'name' => 'Глобальные данные',
        'desc' => 'Телефон, email и текст в подвале используются на всём сайте (шапка, контакты, футер). Редактируйте на странице, назначенной главной.',
        'id' => 'led_pro_global_title',
        'type' => 'title',
    ], $on_global));
    $box->add_field(array_merge([
        'name' => 'Телефон',
        'id' => 'site_phone',
        'type' => 'text',
        'default' => '+7 700 000 00 00',
    ], $on_global));
    $box->add_field(array_merge([
        'name' => 'Email',
        'id' => 'site_email',
        'type' => 'text_email',
        'default' => 'info@example.com',
    ], $on_global));
    $box->add_field(array_merge([
        'name' => 'Текст в футере',
        'id' => 'footer_text',
        'type' => 'textarea_small',
    ], $on_global));
}

/**
 * Показывать «главные» секционные поля только при редактировании страницы, назначенной главной.
 */
function led_pro_cmb_show_on_front_page($cmb): bool
{
    $front_id = (int) get_option('page_on_front');

    if ($front_id <= 0) {
        return false;
    }

    $object_id = led_pro_cmb_current_page_id($cmb);

    return $object_id > 0 && $object_id === $front_id;
}

/**
 * SEO и Hero: не главная, не «Контакты», не «О нас» (ACF), не «Сервис» (шаблон со значениями по умолчанию).
 */
function led_pro_cmb_show_seo_hero_fields($cmb): bool
{
    if (led_pro_cmb_show_on_front_page($cmb)) {
        return false;
    }

    return !led_pro_cmb_page_slugs_match($cmb, ['contacts', 'about', 'support']);
}

/**
 * Поля страницы, перенесённые в ACF для главной — скрываем дубли в CMB2.
 */
function led_pro_cmb_current_page_id($cmb): int
{
    if (!empty($cmb->object_id)) {
        return (int) $cmb->object_id;
    }
    if (isset($_GET['post'])) {
        return (int) $_GET['post'];
    }
    if (isset($_POST['post_ID'])) {
        return (int) $_POST['post_ID'];
    }

    return 0;
}

function led_pro_cmb_page_slug($cmb): string
{
    $id = led_pro_cmb_current_page_id($cmb);
    if ($id <= 0) {
        return '';
    }
    $post = get_post($id);
    if (!$post || $post->post_type !== 'page') {
        return '';
    }

    return (string) $post->post_name;
}

function led_pro_cmb_page_slugs_match($cmb, array $slugs): bool
{
    $slug = led_pro_cmb_page_slug($cmb);

    return $slug !== '' && in_array($slug, $slugs, true);
}

function led_pro_cmb_show_global_site_meta($cmb): bool
{
    return led_pro_cmb_show_on_front_page($cmb);
}

function led_pro_register_lead_fields(): void
{
    $box = new_cmb2_box([
        'id' => 'led_pro_lead_fields',
        'title' => 'Данные заявки',
        'object_types' => ['led_lead'],
    ]);

    foreach ([
        'lead_name' => 'Имя',
        'lead_phone' => 'Телефон',
        'lead_email' => 'Email',
        'lead_task' => 'Задача',
        'lead_message' => 'Комментарий',
        'lead_source' => 'Источник',
        'lead_form_id' => 'Форма',
    ] as $id => $name) {
        $box->add_field(['name' => $name, 'id' => $id, 'type' => $id === 'lead_message' ? 'textarea_small' : 'text']);
    }
}

function led_pro_register_term_fields(): void
{
    $box = new_cmb2_box([
        'id' => 'led_pro_term_fields',
        'title' => 'LED Pro: поля термина (рынки)',
        'object_types' => ['term'],
        'taxonomies' => ['led_market'],
    ]);

    $box->add_field(['name' => 'SEO description', 'id' => 'seo_description', 'type' => 'textarea_small']);
    $box->add_field(['name' => 'Надзаголовок', 'id' => 'hero_eyebrow', 'type' => 'text']);
    $box->add_field(['name' => 'Заголовок', 'id' => 'hero_title', 'type' => 'text']);
    $box->add_field(['name' => 'Описание', 'id' => 'hero_text', 'type' => 'textarea_small']);
    $box->add_field(['name' => 'Карточка hero: метка', 'id' => 'hero_card_label', 'type' => 'text']);
    $box->add_field(['name' => 'Карточка hero: текст', 'id' => 'hero_card_text', 'type' => 'text']);
    $box->add_field(['name' => 'URL изображения для карточки', 'id' => 'image_url', 'type' => 'text']);
    led_pro_add_card_group($box, 'term_cards', 'Карточки', false, false);
}

function led_pro_add_seo_fields($box, array $field_merge = []): void
{
    $box->add_field(array_merge(['name' => 'SEO', 'id' => 'led_pro_seo_title', 'type' => 'title'], $field_merge));
    $box->add_field(array_merge(['name' => 'Meta description', 'id' => 'seo_description', 'type' => 'textarea_small'], $field_merge));
}

function led_pro_add_hero_fields($box, array $field_merge = []): void
{
    $box->add_field(array_merge(['name' => 'Hero', 'id' => 'led_pro_hero_separator', 'type' => 'title'], $field_merge));
    $box->add_field(array_merge(['name' => 'Надзаголовок', 'id' => 'hero_eyebrow', 'type' => 'text'], $field_merge));
    $box->add_field(array_merge(['name' => 'Заголовок', 'id' => 'hero_title', 'type' => 'text'], $field_merge));
    $box->add_field(array_merge(['name' => 'Описание', 'id' => 'hero_text', 'type' => 'textarea_small'], $field_merge));
    $box->add_field(array_merge(['name' => 'Основная кнопка: текст', 'id' => 'hero_primary_title', 'type' => 'text'], $field_merge));
    $box->add_field(array_merge(['name' => 'Основная кнопка: ссылка', 'id' => 'hero_primary_url', 'type' => 'text'], $field_merge));
    $box->add_field(array_merge(['name' => 'Вторая кнопка: текст', 'id' => 'hero_secondary_title', 'type' => 'text'], $field_merge));
    $box->add_field(array_merge(['name' => 'Вторая кнопка: ссылка', 'id' => 'hero_secondary_url', 'type' => 'text'], $field_merge));
}

function led_pro_add_group($box, string $id, string $name, array $fields, array $group_merge = []): string
{
    $group = $box->add_field(array_merge([
        'id' => $id,
        'type' => 'group',
        'name' => $name,
        'options' => [
            'group_title' => 'Элемент {#}',
            'add_button' => 'Добавить',
            'remove_button' => 'Удалить',
            'sortable' => true,
        ],
    ], $group_merge));

    foreach ($fields as $field) {
        [$field_id, $field_name, $type] = $field;
        $box->add_group_field($group, ['name' => $field_name, 'id' => $field_id, 'type' => $type]);
    }

    return $group;
}

function led_pro_add_card_group($box, string $id, string $name, bool $with_link = false, bool $with_large = false, bool $with_class = false, bool $with_image = false, array $group_merge = []): string
{
    $fields = [
        ['label', 'Метка', 'text'],
        ['title', 'Заголовок', 'text'],
        ['text', 'Описание', 'textarea_small'],
    ];

    if ($with_link) {
        $fields[] = ['link_title', 'Текст ссылки', 'text'];
        $fields[] = ['link_url', 'URL ссылки', 'text'];
    }

    if ($with_image) {
        $fields[] = ['image_id', 'Изображение', 'file'];
        $fields[] = ['image_url', 'URL изображения', 'text'];
    }

    if ($with_class) {
        $fields[] = ['class', 'CSS-класс', 'text'];
    }

    if ($with_large) {
        $fields[] = ['large', 'Большая карточка', 'checkbox'];
    }

    return led_pro_add_group($box, $id, $name, $fields, $group_merge);
}

