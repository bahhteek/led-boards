<?php
/**
 * Footer template.
 */

if (!defined('ABSPATH')) {
    exit;
}

$email = led_pro_site_meta('site_email', 'info@example.com');
?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a class="logo" href="<?php echo esc_url(home_url('/')); ?>">
                <span class="logo-mark"></span>
                <span><?php bloginfo('name'); ?></span>
            </a>
            <p><?php echo esc_html(led_pro_site_meta('footer_text', 'Проектирование и поставка LED экранов для бизнеса, рекламы, спорта, ритейла и событий.')); ?></p>
						<a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>"><?php esc_html_e('Политика конфиденциальности', 'led-pro'); ?></a>
			<a href="<?php echo esc_url(home_url('/polzovatelskoe-soglashenie/')); ?>"><?php esc_html_e('Пользовательское соглашение', 'led-pro'); ?></a>
			<a href="<?php echo esc_url(home_url('/publichnaya-oferta/')); ?>"><?php esc_html_e('Публичная оферта', 'led-pro'); ?></a>
        </div>

        <div>
            <h3><?php esc_html_e('Продукция', 'led-pro'); ?></h3>
            <a href="<?php echo esc_url(led_pro_led_product_catalog_url()); ?>"><?php esc_html_e('Каталог', 'led-pro'); ?></a>
        </div>

        <div>
            <h3><?php esc_html_e('Отрасли', 'led-pro'); ?></h3>
            <a href="<?php echo esc_url(led_pro_led_solution_catalog_url()); ?>"><?php esc_html_e('Все решения', 'led-pro'); ?></a>
            <a href="<?php echo esc_url(led_pro_led_case_catalog_url()); ?>"><?php esc_html_e('Кейсы', 'led-pro'); ?></a>
        </div>

        <div>
            <h3><?php esc_html_e('Сервис', 'led-pro'); ?></h3>
            <a href="<?php echo esc_url(home_url('/support/')); ?>"><?php esc_html_e('Поддержка', 'led-pro'); ?></a>
            <a href="<?php echo esc_url(home_url('/about/')); ?>"><?php esc_html_e('О компании', 'led-pro'); ?></a>
            <a href="<?php echo esc_url(home_url('/contacts/')); ?>"><?php esc_html_e('Контакты', 'led-pro'); ?></a>
            <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
