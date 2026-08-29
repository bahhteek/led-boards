<?php
/**
 * Пресеты полей карточки категории на главной (ACF на термине led_product_category).
 * Минимальный набор для одной демо-категории (slug outdoor).
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Поля category-card-title, category-card-tag, category-card-text, category-card-image по slug термина.
 *
 * @return array<string, array<string, string>>
 */
function led_pro_product_category_home_acf_presets(): array
{
    return [
        'outdoor' => [
            'category-card-title' => 'Уличные LED экраны',
            'category-card-tag' => 'OUTDOOR',
            'category-card-text' => 'Для фасадов, медиаэкранов, цифровых билбордов и городских объектов. Высокая яркость, защита от влаги и стабильная работа на улице.',
            'category-card-image' => 'https://www.usabsen.com/wp-content/uploads/2025/03/a25-series-355-355.png',
        ],
    ];
}

/**
 * Записывает пресеты в ACF для корневых категорий продуктов.
 *
 * @return int Количество записанных значений полей (счётчик update_field).
 */
function led_pro_apply_product_category_home_acf_presets(bool $overwrite = false): int
{
    if (!function_exists('get_field') || !function_exists('update_field')) {
        return 0;
    }

    $written = 0;

    foreach (led_pro_product_category_home_acf_presets() as $slug => $fields) {
        $term = get_term_by('slug', $slug, 'led_product_category');
        if (!$term || is_wp_error($term)) {
            continue;
        }

        $ctx = 'led_product_category_' . (int) $term->term_id;

        foreach ($fields as $name => $value) {
            if ($value === '') {
                continue;
            }

            if (!$overwrite) {
                $cur = get_field($name, $ctx);
                $empty = $cur === null || $cur === false || $cur === '';
                if (is_array($cur) && $cur === []) {
                    $empty = true;
                }
                if (!$empty) {
                    continue;
                }
            }

            update_field($name, $value, $ctx);
            $written++;
        }
    }

    return $written;
}
