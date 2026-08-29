<?php
/**
 * Header template.
 */

if (!defined('ABSPATH')) {
    exit;
}

$phone = led_pro_site_meta('site_phone', '+7 700 000 00 00');
$phone_href = preg_replace('/\D+/', '', $phone);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('LED Pro главная', 'led-pro'); ?>">
            <span class="logo-mark"></span>
            <span><?php bloginfo('name'); ?></span>
        </a>

        <button class="menu-toggle" type="button" aria-label="<?php esc_attr_e('Открыть меню', 'led-pro'); ?>" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="main-nav" aria-label="<?php esc_attr_e('Основная навигация', 'led-pro'); ?>">
            <a href="<?php echo esc_url(led_pro_led_product_catalog_url()); ?>"><?php esc_html_e('Продукция', 'led-pro'); ?></a>
            <a href="<?php echo esc_url(led_pro_led_solution_catalog_url()); ?>"><?php esc_html_e('Отрасли', 'led-pro'); ?></a>
            <a href="<?php echo esc_url(is_front_page() ? '#selector' : home_url('/#selector')); ?>"><?php esc_html_e('Подбор', 'led-pro'); ?></a>
            <a href="<?php echo esc_url(led_pro_led_case_catalog_url()); ?>"><?php esc_html_e('Кейсы', 'led-pro'); ?></a>
            <a href="<?php echo esc_url(home_url('/support/')); ?>"><?php esc_html_e('Сервис', 'led-pro'); ?></a>
            <a href="<?php echo esc_url(home_url('/about/')); ?>"><?php esc_html_e('О нас', 'led-pro'); ?></a>
            <a href="<?php echo esc_url(home_url('/contacts/')); ?>"><?php esc_html_e('Контакты', 'led-pro'); ?></a>
        </nav>

        <a class="header-phone" href="tel:<?php echo esc_attr($phone_href); ?>"><?php echo esc_html($phone); ?></a>
    </div>
</header>
