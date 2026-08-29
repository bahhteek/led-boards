<?php
/**
 * Single solution. Structure follows solution-retail.html.
 */

get_header();
$solution_title = get_the_title();
$firstSection = get_field('первая_секция', get_the_ID());
$firstSectionBtns = $firstSection['кнопки'];
$firstSectionLeft = $firstSection['блок_справа'];
$tasks = get_field("задачи", get_the_ID());
$suitable = get_field("подходящие", get_the_ID());
$recommended = get_field("recommended", get_the_ID());
$scenario = get_field("сценарий", get_the_ID());
$cases = get_field("примеры", get_the_ID());
?>

<main>
    <?php if ($firstSection["надзаголовок"] !== '' || $firstSection["заголовок"] !== '' || $firstSection["текст"] !== '' || $firstSectionBtns["кнопка_1"]["ссылка"] && $firstSectionBtns["кнопка_1"]["текст"] || $firstSectionBtns["кнопка_2"]["ссылка"] && $firstSectionBtns["кнопка_2"]["текст"] || $firstSectionLeft["картинка"]) : ?>
    <section class="product-hero section-dark">
        <div class="container product-hero-grid">
            <div class="product-hero-copy">
                <span class="eyebrow"><?=$firstSection["надзаголовок"]; ?></span>
                <h1><?=$firstSection["заголовок"]; ?></h1>
                <p><?=$firstSection["текст"]; ?></p>
                <div class="hero-actions">  
                    <?php if ($firstSectionBtns["кнопка_1"]["ссылка"] && $firstSectionBtns["кнопка_1"]["текст"]): ?>
                        <a class="btn btn-primary" href="<?php echo $firstSectionBtns["кнопка_1"]["ссылка"]; ?>"><?php echo $firstSectionBtns["кнопка_1"]["текст"]; ?></a>
                    <?php endif; ?>
                    <?php if ($firstSectionBtns["кнопка_2"]["ссылка"] && $firstSectionBtns["кнопка_2"]["текст"]): ?>
                        <a class="btn btn-secondary" href="<?php echo $firstSectionBtns["кнопка_2"]["ссылка"]; ?>"><?php echo $firstSectionBtns["кнопка_2"]["текст"]; ?></a>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if ($firstSectionLeft["картинка"]) : ?>
            <div class="retail-hero-visual" aria-label="LED экраны в ритейле">
                <img src="<?=$firstSectionLeft["картинка"]["url"]?>" alt="<?php the_title_attribute(); ?>">
                <?php if ($firstSectionLeft["надзаголовок"] !== '' && $firstSectionLeft["заголовок"] !== '') : ?>
                <div class="retail-hero-panel">
                    <span><?=$firstSectionLeft["надзаголовок"]?></span>
                    <strong><?=$firstSectionLeft["заголовок"]?></strong>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($tasks["надзаголовок"] !== '' || $tasks["заголовок"] !== '' || $tasks["текст"] !== '' || $tasks["блоки"]) : ?>
    <section class="section section-muted">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow"><?=$tasks["надзаголовок"]?></span>
                <h2><?=$tasks["заголовок"]?></h2>
                <p><?=$tasks["текст"]?></p>
            </div>
            <?php if ($tasks["блоки"]) : ?>
            <div class="retail-value-grid">
                <?php foreach ($tasks["блоки"] as $item) : ?>
                        <article><span><?=$item["надзаголовок"];?></span><h3><?=$item["заголовок"];?></h3><p><?=$item["текст"];?></p></article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($suitable["надзаголовок"] !== '' || $suitable["заголовок"] !== '' || $suitable["текст"] !== '' || $suitable["подходящие_экраны"] || $suitable["блоки_справа"]) : ?>
    <section class="section" id="retail-applications">
        <div class="container detail-layout">
            <aside class="detail-aside">
                <span class="eyebrow"><?=$suitable["надзаголовок"]?></span>
                <h2><?=$suitable["заголовок"]?></h2>
                <p><?=$suitable["текст"]?></p>
                <ul class="simple-list">
                    <?php foreach ($suitable["подходящие_экраны"] as $item) : ?>
                        <li><?=$item["текст"]?></li>
                    <?php endforeach; ?>
                </ul>
            </aside>
            <?php if ($suitable["блоки_справа"]) : ?>
            <div class="retail-application-grid">
                <?php foreach ($suitable["блоки_справа"] as $item) : ?>
                    <?php $image = !empty($item['image_url']) ? $item['image_url'] : led_pro_image_url((int) ($item['image_id'] ?? 0), 'assets/outdoor-led-product-card.png'); ?>
                    <article>
                        <img src="<?=$item["картинка"]["url"]?>">
                        <div>
                            <span><?=$item["надзаголовок"]?></span>
                            <h3><?=$item["заголовок"]?></h3>
                            <p><?=$item["текст"]?></p>
                        </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($recommended["надзаголовок"] !== '' || $recommended["заголовок"] !== '' || $recommended["текст"] !== '' || $recommended["подходящие_категории"]) : ?>
    <section class="section section-dark">
        <div class="container">
            <div class="section-head light">
                <span class="eyebrow"><?=$recommended["надзаголовок"]?></span>
                <h2><?=$recommended["заголовок"]?></h2>
                <p><?=$recommended["текст"]?></p>
            </div>
            <?php if ($recommended["подходящие_категории"]) : ?>
            <div class="retail-product-grid">
                <?php
                $recommended_categories = $recommended['подходящие_категории'] ?? null;
                $recommended_categories = is_array($recommended_categories) ? $recommended_categories : [];
                foreach ($recommended_categories as $cat_ref) :
                    $cat_term = led_pro_resolve_led_product_category_term($cat_ref);
                    if (!$cat_term instanceof WP_Term) {
                        continue;
                    }
                    $cat_card = led_pro_led_product_category_catalog_acf($cat_term);
                    $cat_link = get_term_link($cat_term);
                    if (is_wp_error($cat_link)) {
                        $cat_link = led_pro_led_product_catalog_url();
                    }
                    ?>
                    <a href="<?php echo esc_url($cat_link); ?>"><span><?php echo esc_html($cat_card['tag']); ?></span><h3><?php echo esc_html($cat_card['title']); ?></h3><p><?php echo esc_html($cat_card['text']); ?></p></a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($scenario["надзаголовок"] !== '' || $scenario["заголовок"] !== '' || $scenario["этапы"]) : ?>
    <section class="section section-muted">
        <div class="container">
            <div class="section-head"><span class="eyebrow"><?=$scenario["надзаголовок"];?></span><h2><?=$scenario["заголовок"];?></h2></div>
            <?php if ($scenario["этапы"]) : ?>
            <div class="solution-flow">
                <?php foreach ($scenario['этапы'] as $scenario_step_index => $item) : ?>
                    <article>
                        <span><?php echo esc_html(sprintf('%02d', $scenario_step_index + 1)); ?></span>
                        <h3><?php echo esc_html($item['заголовок'] ?? ''); ?></h3>
                        <p><?php echo esc_html($item['текст'] ?? ''); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($cases["надзаголовок"] !== '' || $cases["заголовок"] !== '' || $cases["примеры"]) : ?>
    <section class="section">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow"><?=$cases["надзаголовок"]?></span>
                <h2><?=$cases["заголовок"]; ?></h2>
            </div>
            <?php if ($cases["примеры"]) : ?>
            <div class="case-grid product-case-grid">
                <?php $i = 0; foreach ($cases["примеры"] as $card) : ?>
                    <article class="case-card <?php echo $i === 0 ? 'case-main' : ''; ?>">
                        <div class="case-image">
                            <img style="position: absolute; inset: 0;" src="<?php echo get_field('картинка_в_карточке', $card)['url']; ?>" alt="<?php echo get_field('картинка_в_карточке', $card)['alt']; ?>">
                        </div>
                        <div>
                            <span><?php echo esc_html(get_field('назаголовок_в_карточке', $card) ?? ''); ?></span>
                            <h3><?php echo esc_html(get_field('заголовок_в_карточке', $card) ?? ''); ?></h3>
                            <?php if (!empty(get_field('текст_в_карточке', $card)) && $i === 0) : ?><p><?php echo esc_html(get_field('текст_в_карточке', $card)); ?></p><?php endif; ?>
                        </div>
                    </article>
                <?php $i++; endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <section class="request-section" id="retail-request">
        <div class="container request-card">
            <div><span class="eyebrow"><?php echo esc_html(led_pro_meta('request_eyebrow', $solution_title)); ?></span><h2><?php echo esc_html(led_pro_meta('request_title', 'Подберем LED решение для торгового пространства')); ?></h2><p><?php echo esc_html(led_pro_meta('request_text', 'Опишите объект, поток посетителей и зону размещения. Предложим сценарии, тип экрана и ориентировочные параметры.')); ?></p></div>
            <?php led_pro_render_request_form(['id' => 'solution', 'button' => 'Обсудить проект', 'task_label' => 'Зона', 'tasks' => ['Витрина', 'Атриум', 'Фудкорт', 'Навигация', 'Промо-зона']]); ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
