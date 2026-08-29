<?php
/**
 * Общая разметка каталога LED-продуктов (категории + форма).
 *
 * Используется архивом CPT и страницей с шаблоном «Каталог продуктов».
 */

$catalog_acf_text = static function ($value): string {
    if (is_string($value)) {
        return trim($value);
    }
    if (is_numeric($value)) {
        return trim((string) $value);
    }

    return '';
};

$catalog_page_id = function_exists('led_pro_led_product_catalog_page_id') ? (int) led_pro_led_product_catalog_page_id() : 0;

$firstSectionRaw = ($catalog_page_id > 0 && function_exists('get_field')) ? get_field('первая_секция', $catalog_page_id) : null;
$firstSection = is_array($firstSectionRaw) ? $firstSectionRaw : [];
$rightRaw = $firstSection['блок_справа'] ?? null;
$firstSectionRight = is_array($rightRaw) ? $rightRaw : [];

$categories = get_terms([
    'taxonomy' => 'led_product_category',
    'hide_empty' => false,
]);
if (!is_array($categories) || is_wp_error($categories)) {
    $categories = [];
}

$heroEyebrow = $catalog_acf_text($firstSection['надзаголовок'] ?? null);
$heroTitle = $catalog_acf_text($firstSection['заголовок'] ?? null);
$heroText = $catalog_acf_text($firstSection['текст'] ?? null);
$cardTitle = $catalog_acf_text($firstSectionRight['заголовок'] ?? null);
$cardText = $catalog_acf_text($firstSectionRight['текст'] ?? null);

$categoriesSectionRaw = ($catalog_page_id > 0 && function_exists('get_field')) ? get_field('категории', $catalog_page_id) : null;
$categoriesSection = is_array($categoriesSectionRaw) ? $categoriesSectionRaw : [];
$categoriesEyebrow = $catalog_acf_text($categoriesSection['надзаголовок'] ?? null);
$categoriesTitle = $catalog_acf_text($categoriesSection['заголовок'] ?? null);

$heroAllEmpty = $heroEyebrow === '' && $heroTitle === '' && $heroText === '' && $cardTitle === '' && $cardText === '';
if ($heroAllEmpty) {
    $heroEyebrow = 'Продукция';
    $heroTitle = 'Каталог LED-экранов';
    $heroText = 'Выберите категорию: уличные и интерьерные решения, аренда, Micro LED и другие линейки. При необходимости специалист подберёт оборудование под задачу.';
}

$hasHeroLeft = $heroEyebrow !== '' || $heroTitle !== '' || $heroText !== '';
$hasHeroCard = $cardTitle !== '' || $cardText !== '';
$hasCategoriesHead = $categoriesEyebrow !== '' || $categoriesTitle !== '';

$defaultCardImage = led_pro_asset_url('assets/outdoor-led-product-card.png');
?>
<main>
    <?php if ($hasHeroLeft || $hasHeroCard) : ?>
    <section class="page-hero section-dark">
        <div class="container page-hero-grid">
            <?php if ($hasHeroLeft) : ?>
            <div>
                <?php if ($heroEyebrow !== '') : ?>
                    <span class="eyebrow"><?php echo esc_html($heroEyebrow); ?></span>
                <?php endif; ?>
                <?php if ($heroTitle !== '') : ?>
                    <h1><?php echo esc_html($heroTitle); ?></h1>
                <?php endif; ?>
                <?php if ($heroText !== '') : ?>
                    <p><?php echo esc_html($heroText); ?></p>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <?php if ($hasHeroCard) : ?>
            <div class="page-hero-card">
                <?php if ($cardTitle !== '') : ?>
                    <span><?php echo esc_html($cardTitle); ?></span>
                <?php endif; ?>
                <?php if ($cardText !== '') : ?>
                    <strong><?php echo esc_html($cardText); ?></strong>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($categories !== []) : ?>
    <section class="section">
        <div class="container">
            <?php if ($hasCategoriesHead) : ?>
            <div class="section-head">
                <?php if ($categoriesEyebrow !== '') : ?>
                    <span class="eyebrow"><?php echo esc_html($categoriesEyebrow); ?></span>
                <?php endif; ?>
                <?php if ($categoriesTitle !== '') : ?>
                    <h2><?php echo esc_html($categoriesTitle); ?></h2>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <div class="content-grid">
                <?php foreach ($categories as $category) : ?>
                    <?php
                    if (!$category instanceof WP_Term) {
                        continue;
                    }
                    $term_link = get_term_link($category);
                    if (is_wp_error($term_link)) {
                        continue;
                    }
                    if (function_exists('led_pro_led_product_category_catalog_acf')) {
                        $card = led_pro_led_product_category_catalog_acf($category);
                    } else {
                        $card = [
                            'tag' => '',
                            'title' => (string) $category->name,
                            'text' => (string) $category->description,
                            'image_url' => $defaultCardImage,
                        ];
                    }
                    $cardTag = $catalog_acf_text($card['tag'] ?? null);
                    $cardTitleOut = $catalog_acf_text($card['title'] ?? null);
                    if ($cardTitleOut === '') {
                        $cardTitleOut = (string) $category->name;
                    }
                    $cardTextOut = $catalog_acf_text($card['text'] ?? null);
                    $cardImage = $catalog_acf_text($card['image_url'] ?? null);
                    if ($cardImage === '') {
                        $cardImage = $defaultCardImage;
                    }
                    ?>
                    <a class="content-card category-card" href="<?php echo esc_url($term_link); ?>">
                        <img src="<?php echo esc_url($cardImage); ?>" alt="<?php echo esc_attr($cardTitleOut); ?>">
                        <div class="category-card-body">
                            <?php if ($cardTag !== '') : ?>
                                <span class="card-label"><?php echo urldecode(esc_html($cardTag)); ?></span>
                            <?php endif; ?>
                            <h3><?php echo esc_html($cardTitleOut); ?></h3>
                            <?php if ($cardTextOut !== '') : ?>
                                <p><?php echo esc_html($cardTextOut); ?></p>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="request-section">
        <div class="container request-card">
            <div><span class="eyebrow">Подбор оборудования</span><h2>Поможем выбрать категорию LED экрана</h2><p>Опишите задачу, площадку и желаемый размер. Специалист подскажет подходящий тип экрана и ориентировочные параметры.</p></div>
            <?php led_pro_render_request_form(['id' => 'products', 'button' => 'Отправить заявку']); ?>
        </div>
    </section>
</main>
