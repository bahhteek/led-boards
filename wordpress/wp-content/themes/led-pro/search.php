<?php
get_header();
?>
<main>
    <section class="page-hero section-dark">
        <div class="container page-hero-grid">
            <div><span class="eyebrow">Search</span><h1>Поиск по сайту</h1><p>Результаты по запросу: <?php echo esc_html(get_search_query()); ?></p></div>
            <div class="page-hero-card"><span>LED Pro</span><strong>Продукты, отрасли, кейсы и страницы</strong></div>
        </div>
    </section>
    <section class="section"><div class="container"><div class="content-grid">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <a class="content-card" href="<?php the_permalink(); ?>"><span><?php echo esc_html(get_post_type_object(get_post_type())->labels->singular_name ?? 'Страница'); ?></span><h3><?php the_title(); ?></h3><p><?php echo esc_html(get_the_excerpt()); ?></p></a>
        <?php endwhile; else : ?>
            <article class="content-card"><span>Ничего не найдено</span><h3>Попробуйте другой запрос</h3><p>Или перейдите в каталог LED экранов.</p></article>
        <?php endif; ?>
    </div></div></section>
</main>
<?php get_footer(); ?>
