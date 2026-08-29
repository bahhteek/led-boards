<?php
/**
 * Single case. Structure follows case-cocor.html.
 */

get_header();
$firstSection = get_field('первая_секция', get_the_ID());
$review = get_field('обзор', get_the_ID());
$visual = get_field('visual', get_the_ID());
$recommendedRaw = get_field('recommended', get_the_ID());
$recommended = is_array($recommendedRaw) ? $recommendedRaw : [];
$case_recommended_terms = [];
foreach (is_array($recommended['подходящие_категории'] ?? null) ? $recommended['подходящие_категории'] : [] as $cat_ref) {
    $t = led_pro_resolve_led_product_category_term($cat_ref);
    if ($t instanceof WP_Term) {
        $case_recommended_terms[] = $t;
    }
}
$rec_section_eyebrow = is_string($recommended['надзаголовок'] ?? null) ? trim($recommended['надзаголовок']) : '';
$rec_section_title = is_string($recommended['заголовок'] ?? null) ? trim($recommended['заголовок']) : '';
$similar = get_field('похожие', get_the_ID());
?>

<main>
    <?php if ($firstSection["картинка"] !== '' && $firstSection["надзаголовок"] !== '' && $firstSection["заголовок"] !== '' && $firstSection["текст"] !== '') : ?>
    <section class="case-detail-hero section-dark">
        <div class="container">
            <div class="case-detail-hero-copy">
                <span class="eyebrow"><?=$firstSection["надзаголовок"];?></span>
                <h1><?=$firstSection["заголовок"];?></h1>
                <p><?=$firstSection['текст']; ?></p>
            </div>
            <?php if ($firstSection["картинка"]) : ?>
            <div class="case-detail-hero-image">
                <img src="<?=$firstSection["картинка"]["url"];?>" alt="<?php the_title_attribute(); ?>">
                <div class="case-hero-badge"><span><?=$firstSection["надзаголовок_в_картинке"];?></span><strong><?=$firstSection["заголовок_в_картинке"];?></strong></div>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($firstSection["блоки_снизу"]) : ?>
    <section class="section section-muted">
        <div class="container">
            <div class="case-fact-grid">
                <?php foreach ($firstSection["блоки_снизу"] as $fact) : ?>
                    <article><span><?=$fact["надзаголовок"]; ?></span><strong><?=$fact["заголовок"]; ?></strong><p><?=$fact["текст"]; ?></p></article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($review["надзаголовок"] !== '' || $review["заголовок"] !== '' || $review["текст"] !== '' || $review["элементы_под_текстом"] || $review["блоки_справа"]) : ?>
    <section class="section">
        <div class="container detail-layout">
            <?php if ($review["надзаголовок"] !== '' || $review["заголовок"] !== '' || $review["текст"] !== '' || $review["элементы_под_текстом"]) : ?>
            <aside class="detail-aside">
                <span class="eyebrow"><?=$review["надзаголовок"];?></span>
                <h2><?=$review["заголовок"];?></h2>
                <p><?=$review["текст"];?></p>
                <?php if ($review["элементы_под_текстом"]) : ?>
                <ul class="simple-list">
                    <?php foreach ($review["элементы_под_текстом"] as $item) : ?>
                        <li><?=$item["текст"];?></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </aside>
            <?php endif; ?>
            <?php if ($review["блоки_справа"]) : ?>
            <div class="case-story-grid">
                <?php
                $story_blocks = is_array($review['блоки_справа'] ?? null) ? $review['блоки_справа'] : [];
                $story_display_n = 0;
                foreach ($story_blocks as $item) :
                    if (!is_array($item)) {
                        continue;
                    }
                    $story_h = is_string($item['заголовок'] ?? null) ? trim($item['заголовок']) : '';
                    $story_p = is_string($item['текст'] ?? null) ? trim($item['текст']) : '';
                    if ($story_h === '' && $story_p === '') {
                        continue;
                    }
                    ++$story_display_n;
                    ?>
                    <article>
                        <span><?php echo esc_html(sprintf('%02d', $story_display_n)); ?></span>
                        <?php if ($story_h !== '') : ?><h3><?php echo esc_html($story_h); ?></h3><?php endif; ?>
                        <?php if ($story_p !== '') : ?><p><?php echo esc_html($story_p); ?></p><?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($visual["надзаголовок"] !== '' || $visual["заголовок"] !== '' || $visual["текст"] !== '' || $visual["картинка"] || $visual["этапы"]) : ?>
    <section class="section section-dark">
        <div class="container">
            <div class="section-head light">
                <span class="eyebrow"><?=$visual["надзаголовок"];?></span>
                <h2><?=$visual["заголовок"];?></h2>
                <p><?=$visual["текст"];?></p>
            </div>
            <div class="case-visual-layout">
                <?php if ($visual["картинка"]) : ?>
                <div class="case-visual-main"><img src="<?=$visual["картинка"]["url"];?>" alt="<?php the_title_attribute(); ?>"></div>
                <?php endif; ?>
                <?php if ($visual["этапы"]) : ?>
                <div class="case-visual-notes">
                    <?php
                    $visual_stages = (is_array($visual) && is_array($visual['этапы'] ?? null)) ? $visual['этапы'] : [];
                    $visual_note_n = 0;
                    foreach ($visual_stages as $note) :
                        if (!is_array($note)) {
                            continue;
                        }
                        $vn_h = is_string($note['заголовок'] ?? null) ? trim($note['заголовок']) : '';
                        $vn_p = is_string($note['текст'] ?? null) ? trim($note['текст']) : '';
                        if ($vn_h === '' && $vn_p === '') {
                            continue;
                        }
                        ++$visual_note_n;
                        ?>
                        <article>
                            <span><?php echo esc_html(sprintf('%02d', $visual_note_n)); ?></span>
                            <?php if ($vn_h !== '') : ?><h3><?php echo esc_html($vn_h); ?></h3><?php endif; ?>
                            <?php if ($vn_p !== '') : ?><p><?php echo esc_html($vn_p); ?></p><?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($case_recommended_terms !== [] && $rec_section_eyebrow !== '' && $rec_section_title !== '') : ?>
    <section class="section section-muted">
        <div class="container">
            <?php if ($rec_section_eyebrow !== '' || $rec_section_title !== '') : ?>
            <div class="section-head">
                <?php if ($rec_section_eyebrow !== '') : ?><span class="eyebrow"><?php echo esc_html($rec_section_eyebrow); ?></span><?php endif; ?>
                <?php if ($rec_section_title !== '') : ?><h2><?php echo esc_html($rec_section_title); ?></h2><?php endif; ?>
            </div>
            <?php endif; ?>
            <div class="retail-product-grid case-product-links">
                <?php foreach ($case_recommended_terms as $cat_term) : ?>
                    <?php
                    $cat_card = led_pro_led_product_category_catalog_acf($cat_term);
                    $cat_link = get_term_link($cat_term);
                    if (is_wp_error($cat_link)) {
                        $cat_link = led_pro_led_product_catalog_url();
                    }
                    ?>
                    <a href="<?php echo esc_url($cat_link); ?>"><span><?php echo esc_html($cat_card['tag']); ?></span><h3><?php echo esc_html($cat_card['title']); ?></h3><p><?php echo esc_html($cat_card['text']); ?></p></a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($similar["кейсы"] !== [] && is_array($similar["кейсы"]) && $similar["надзаголовок"] !== '' && $similar["заголовок"] !== '') : ?>
    <section class="section">
        <div class="container">
            <div class="section-head"><span class="eyebrow"><?=$similar["надзаголовок"];?></span><h2><?=$similar["заголовок"];?></h2></div>
            <div class="case-showcase-grid">
                <?php foreach ($similar["кейсы"] as $item) : ?>
                    <article class="case-showcase-card">
                        <img src="<?php echo get_field('картинка_в_карточке', $item)['url']; ?>" alt="<?php echo get_field('картинка_в_карточке', $card)['alt']; ?>">
                        <div>
                            <span><?php echo esc_html(get_field('назаголовок_в_карточке', $item) ?? ''); ?></span>
                            <h3><?php echo esc_html(get_field('заголовок_в_карточке', $item) ?? ''); ?></h3>
                            <p><?php echo esc_html(get_field('текст_в_карточке', $item)); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="request-section" id="case-request">
        <div class="container request-card">
            <div><span class="eyebrow">Медиафасад</span><h2>Рассчитать похожий проект?</h2><p>Оставьте контакты, и мы оценим подходящий тип экрана, требования к яркости, конструкцию и этапы внедрения.</p></div>
            <?php led_pro_render_request_form(['id' => 'case', 'button' => 'Запросить расчет', 'task_label' => 'Объект', 'tasks' => ['Торговый центр', 'Бизнес-центр', 'Фасад здания', 'Уличная реклама']]); ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
