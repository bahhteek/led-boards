<?php
/**
 * Админка: заполнение ACF полей карточки категории на главной.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('admin_menu', static function () {
    add_submenu_page(
        'edit.php?post_type=led_product',
        __('Карточки категорий на главной', 'led-pro'),
        __('Заполнить карточки главной', 'led-pro'),
        'manage_options',
        'led-pro-seed-category-acf',
        'led_pro_render_seed_category_acf_admin_page'
    );
});

add_action('admin_post_led_pro_seed_product_category_acf', static function () {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('Недостаточно прав.', 'led-pro'));
    }

    check_admin_referer('led_pro_seed_product_category_acf');

    $overwrite = !empty($_POST['led_pro_overwrite_acf']);

    $redirect_base = admin_url('edit.php?post_type=led_product&page=led-pro-seed-category-acf');

    if (!function_exists('update_field')) {
        wp_safe_redirect(add_query_arg('led_pro_acf', 'inactive', $redirect_base));
        exit;
    }

    $count = led_pro_apply_product_category_home_acf_presets($overwrite);

    wp_safe_redirect(add_query_arg(
        [
            'led_pro_acf' => 'done',
            'fields' => (string) $count,
            'overwrite' => $overwrite ? '1' : '0',
        ],
        $redirect_base
    ));
    exit;
});

function led_pro_render_seed_category_acf_admin_page(): void
{
    if (!current_user_can('manage_options')) {
        return;
    }

    $presets = led_pro_product_category_home_acf_presets();

    if (!empty($_GET['led_pro_acf']) && $_GET['led_pro_acf'] === 'inactive') {
        echo '<div class="notice notice-error"><p>';
        esc_html_e('ACF не активен или функция update_field недоступна. Активируйте плагин Advanced Custom Fields.', 'led-pro');
        echo '</p></div>';
    }

    if (!empty($_GET['led_pro_acf']) && $_GET['led_pro_acf'] === 'done') {
        $n = isset($_GET['fields']) ? (int) $_GET['fields'] : 0;
        $class = $n > 0 ? 'notice-success' : 'notice-warning';
        echo '<div class="notice ' . esc_attr($class) . ' is-dismissible"><p>';
        if ($n > 0) {
            printf(
                /* translators: %d: number of field values written */
                esc_html__('Записано значений полей: %d. Откройте любую категорию продуктов — поля должны быть заполнены.', 'led-pro'),
                $n
            );
        } else {
            esc_html_e('Ничего не записано: проверьте, что есть термины с нужными slug (outdoor, indoor, …) и что при режиме «только пустые» поля ещё не заполнены.', 'led-pro');
        }
        echo '</p></div>';
    }

    echo '<div class="wrap">';
    echo '<h1>' . esc_html__('Карточки категорий на главной', 'led-pro') . '</h1>';
    echo '<p>' . esc_html__('Записывает в ACF поля category-card-title, category-card-tag, category-card-text и category-card-image для корневых категорий продуктов (по slug). После этого значения видны при редактировании рубрики в разделе Продукты → Категории.', 'led-pro') . '</p>';

    echo '<h2>' . esc_html__('Ожидаемые slug', 'led-pro') . '</h2>';
    echo '<p><code>' . esc_html(implode(', ', array_keys($presets))) . '</code></p>';

    echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">';
    wp_nonce_field('led_pro_seed_product_category_acf');
    echo '<input type="hidden" name="action" value="led_pro_seed_product_category_acf" />';

    echo '<p><label><input type="checkbox" name="led_pro_overwrite_acf" value="1" /> ';
    esc_html_e('Перезаписать уже заполненные поля (иначе заполняются только пустые).', 'led-pro');
    echo '</label></p>';

    submit_button(__('Заполнить поля ACF', 'led-pro'));
    echo '</form>';

    echo '</div>';
}
