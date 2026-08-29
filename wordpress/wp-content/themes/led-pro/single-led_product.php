<?php
/**
 * Single product. Structure follows product-a25.html.
 */

get_header();
$firstSection = get_field('первая_секция');
$firstSectionRight = $firstSection['блок_справа'];
$firstSectionBtns = $firstSection['кнопки'];
$keyOffer = get_field('ключевой_оффер');
$logic = get_field('логика');
$advantages = get_field('преимущества');
$parameters = get_field('параметры');
$scenario = get_field('сценарии');
$cases = get_field('кейсы');
?>
<style>
    .product-price{
        color: #fff!important;
        font-size: 28px!important;
        font-weight: bold;
    }
</style>
<main>
    <?php if ($firstSection["надзаголовок"] !== '' || $firstSection["заголовок"] !== '' || $firstSection["текст"] !== '' || $firstSectionBtns["кнопка_1"]["ссылка"] && $firstSectionBtns["кнопка_1"]["текст"] || $firstSectionBtns["кнопка_2"]["ссылка"] && $firstSectionBtns["кнопка_2"]["текст"] || $firstSectionRight["картинка"]) : ?>
    <section class="product-hero section-dark">
        <div class="container product-hero-grid">
            <div class="product-hero-copy">
                <span class="eyebrow"><?php echo $firstSection['надзаголовок']?></span>
                <h1><?php echo $firstSection['заголовок']?></h1>
                <p><?php echo $firstSection['текст']?></p>
                <?php if ($firstSectionBtns["кнопка_1"]["ссылка"] && $firstSectionBtns["кнопка_1"]["текст"] || $firstSectionBtns["кнопка_2"]["ссылка"] && $firstSectionBtns["кнопка_2"]["текст"]) : ?>
                <?php if (get_field('цена')) : ?>
                    <p class="product-price">Цена: <?php echo number_format_i18n( get_field('цена')) . " ₽";?></p>
                <?php endif; ?>
                <div class="hero-actions">
                    <?php if ($firstSectionBtns["кнопка_1"]["ссылка"] && $firstSectionBtns["кнопка_1"]["текст"]): ?>
                        <a class="btn btn-primary" href="<?php echo $firstSectionBtns["кнопка_1"]["ссылка"]; ?>"><?php echo $firstSectionBtns["кнопка_1"]["текст"]; ?></a>
                    <?php endif; ?>
                    <?php if ($firstSectionBtns["кнопка_2"]["ссылка"] && $firstSectionBtns["кнопка_2"]["текст"]): ?>
                        <a class="btn btn-secondary" href="<?php echo $firstSectionBtns["кнопка_2"]["ссылка"]; ?>"><?php echo $firstSectionBtns["кнопка_2"]["текст"]; ?></a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>

            <?php if ($firstSectionRight["картинка"]) : ?>
            <div class="product-hero-visual">
                <img src="<?=get_field('карточка_товара')['картинка']['url']?>" alt="<?=get_the_title()?>">
                <div class="product-hero-note">
                    <span><?=$firstSectionRight['надзаголовок']?></span>
                    <strong><?=$firstSectionRight['заголовок']?></strong>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($keyOffer["надзаголовок"] !== '' || $keyOffer["заголовок"] !== '' || $keyOffer["текст"] !== '' || $keyOffer["блоки"]) : ?>
    <section class="section section-muted">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow"><?=$keyOffer['надзаголовок']?></span>
                <h2><?=$keyOffer['заголовок']?></h2>
                <p><?=$keyOffer['текст']?></p>
            </div>

            <?php if ($keyOffer["блоки"]) : ?>
            <div class="metric-grid">
                <?php $i = 0; foreach ($keyOffer["блоки"] as $block) : ?>
                    <article class="metric-card <?php echo $i === 0 ? 'metric-card-accent' : ''; ?>">
                        <span><?php echo esc_html($block['надзаголовок'] ?? ''); ?></span>
                        <strong><?php echo esc_html($block['заголовок'] ?? ''); ?></strong>
                        <p><?php echo esc_html($block['текст'] ?? ''); ?></p>
                    </article>
                <?php $i++; endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($logic["надзаголовок"] !== '' || $logic["заголовок"] !== '' || $logic["текст"] !== '' || $logic["преимущества"] || $logic["блок_справа"]) : ?>
    <section class="section">
        <div class="container detail-layout">
            <?php if ($logic["надзаголовок"] !== '' || $logic["заголовок"] !== '' || $logic["текст"] !== '' || $logic["преимущества"]) : ?>
            <aside class="detail-aside">
                <span class="eyebrow"><?=$logic['надзаголовок']?></span>
                <h2><?=$logic['заголовок']?></h2>
                <p><?=$logic['текст']?></p>
                <?php if ($logic["преимущества"]) : ?>
                <ul class="simple-list">
                    <?php foreach ($logic["преимущества"] as $block) : ?>
                        <li><?=$block['преимущество']?></li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </aside>
            <?php endif; ?>
            <?php if ($logic["блок_справа"]) : ?>
            <div class="product-diagram">
                <div class="diagram-screen">
                    <img src="<?=$logic['блок_справа']['картинка']['url']?>" alt="<?=$logic['блок_справа']['картинка']['alt']; ?>">
                    <span class="diagram-pixel"></span>
                    <span class="diagram-pixel"></span>
                    <span class="diagram-pixel"></span>
                </div>
                <div class="diagram-callout diagram-callout-one"><strong><?=$logic['блок_справа']["блок_1"]['заголовок'];?></strong><span><?=$logic['блок_справа']["блок_1"]['текст'];?></span></div>
                <div class="diagram-callout diagram-callout-two"><strong><?=$logic['блок_справа']["блок_2"]['заголовок'];?></strong><span><?=$logic['блок_справа']["блок_2"]['текст'];?></span></div>
                <div class="diagram-callout diagram-callout-three"><strong><?=$logic['блок_справа']["блок_3"]['заголовок'];?></strong><span><?=$logic['блок_справа']["блок_3"]['текст'];?></span></div>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($advantages["надзаголовок"] !== '' || $advantages["заголовок"] !== '' || $advantages["текст"] !== '' || $advantages["преимущества"]) : ?>
    <section class="section section-dark">
        <div class="container">
            <div class="section-head light">
                <span class="eyebrow"><?=$advantages['надзаголовок']?></span>
                <h2><?=$advantages['заголовок']?></h2>
                <p><?=$advantages['текст']?></p>
            </div>
            <?php if ($advantages["преимущества"]) : ?>
            <div class="benefit-strip">
                <?php foreach ($advantages["преимущества"] as $block) : ?>
                    <article>
                        <span>01</span>
                        <h3><?=$block['заголовок']?></h3>
                        <p><?=$block['текст']?></p>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($parameters["надзаголовок"] !== '' || $parameters["заголовок"] !== '' || $parameters["блоки"]) : ?>
    <section class="section" id="a25-specs">
        <div class="container">
            <div class="section-head"><span class="eyebrow"><?=$parameters['надзаголовок'];?></span><h2><?=$parameters['заголовок'];?></h2></div>
            <?php if ($parameters["блоки"]) : ?>
            <div class="spec-grid">
                <?php foreach ($parameters['блоки'] as $spec) : ?>
                    <article class="spec-card">
                        <span><?php echo esc_html($spec['надзаголовок'] ?? ''); ?></span>
                        <h3><?php echo esc_html($spec['заголовок'] ?? ''); ?></h3>
                        <p><?php echo esc_html($spec['текст'] ?? ''); ?></p>
                    </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($scenario["надзаголовок"] !== '' || $scenario["заголовок"] !== '' || $scenario["блоки"]) : ?>
    <section class="section section-muted">
        <div class="container">
            <div class="section-head"><span class="eyebrow"><?=$scenario["надзаголовок"]?></span><h2><?=$scenario["заголовок"]?></h2></div>
            <?php if ($scenario["блоки"]) : ?>
            <div class="application-grid">
                <?php foreach ($scenario['блоки'] as $scenario_block_index => $item) : ?>
                    <article><span><?php echo esc_html(sprintf('%02d', $scenario_block_index + 1)); ?></span><h3><?php echo esc_html($item['заголовок'] ?? ''); ?></h3><p><?php echo esc_html($item['текст'] ?? ''); ?></p></article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($cases["надзаголовок"] !== '' || $cases["заголовок"] !== '' || $cases["примеры"]) : ?>
    <section class="section">
        <div class="container">
            <div class="section-head"><span class="eyebrow"><?=$cases["надзаголовок"]?></span><h2><?=$cases["заголовок"]?></h2></div>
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
    <section class="request-section" id="request-a25">
        <div class="container request-card">
            <div>
                <span class="eyebrow">Карточка продукта</span>
                <h2>Нужна стоимость <?php the_title(); ?>?</h2>
                <p>Оставьте контакты, и специалист рассчитает конфигурацию по площади, шагу пикселя, яркости и условиям монтажа.</p>
            </div>
            <?php led_pro_render_request_form(['id' => 'product', 'tasks' => ['Рассчитать ' . get_the_title(), 'Сравнить с другой серией', 'Нужна консультация']]); ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
