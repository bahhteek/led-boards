<?php
get_header();
?>
<main>
    <section class="page-hero section-dark">
        <div class="container page-hero-grid">
            <div><span class="eyebrow">404</span><h1>Страница не найдена</h1><p>Такой страницы нет или ее адрес изменился.</p></div>
            <div class="page-hero-card"><span>Навигация</span><strong>Вернитесь на главную или откройте каталог LED экранов</strong></div>
        </div>
    </section>
    <section class="section"><div class="container"><a class="btn btn-dark" href="<?php echo esc_url(home_url('/')); ?>">На главную</a> <a class="btn btn-primary" href="<?php echo esc_url(led_pro_led_product_catalog_url()); ?>">В каталог</a></div></section>
</main>
<?php get_footer(); ?>
