<?php
/**
 * Product category archive.
 */

get_header();

$term = get_queried_object();
if (!$term instanceof WP_Term || $term->taxonomy !== 'led_product_category') {
    get_footer();

    return;
}

$term_acf_ctx = 'led_product_category_' . (int) $term->term_id;
$firstSectionRaw = function_exists('get_field') ? get_field('первая_секция', $term_acf_ctx) : null;
$firstSection = is_array($firstSectionRaw) ? $firstSectionRaw : [];
$rightRaw = $firstSection['блок_справа'] ?? null;
$firstSectionRight = is_array($rightRaw) ? $rightRaw : [];
$hero_card_label_acf = isset($firstSectionRight['заголовок']) && is_string($firstSectionRight['заголовок']) ? trim($firstSectionRight['заголовок']) : '';
$hero_card_text_acf = isset($firstSectionRight['текст']) && is_string($firstSectionRight['текст']) ? trim($firstSectionRight['текст']) : '';

$pickRaw = function_exists('get_field') ? get_field('подбор', $term_acf_ctx) : null;
$pick = is_array($pickRaw) ? $pickRaw : [];
$pick_eyebrow = isset($pick['надзаголовок']) && is_string($pick['надзаголовок']) ? trim($pick['надзаголовок']) : '';
$pick_title = isset($pick['заголовок']) && is_string($pick['заголовок']) ? trim($pick['заголовок']) : '';
$pick_text = isset($pick['текст']) && is_string($pick['текст']) ? trim($pick['текст']) : '';
$pick_btn_raw = $pick['кнопка'] ?? null;
$pick_btn = is_array($pick_btn_raw) ? $pick_btn_raw : [];
$pick_btn_text = isset($pick_btn['текст']) && is_string($pick_btn['текст']) ? trim($pick_btn['текст']) : '';
$pick_btn_url = isset($pick_btn['ссылка']) && is_string($pick_btn['ссылка']) ? trim($pick_btn['ссылка']) : '';

if ($pick_eyebrow === '') {
    $pick_eyebrow = 'Подбор';
}
if ($pick_title === '') {
    $pick_title = 'Что уточняем перед расчетом';
}
if ($pick_text === '') {
    $pick_text = 'Площадку, расстояние просмотра, сторону света, требования к яркости, монтажную конструкцию и режим работы.';
}
if ($pick_btn_text === '') {
    $pick_btn_text = 'Получить расчет';
}
if ($pick_btn_url === '') {
    $pick_btn_url = (string) home_url('/contacts/');
}

$seriesRaw = function_exists('get_field') ? get_field('серии', $term_acf_ctx) : null;
$series = is_array($seriesRaw) ? $seriesRaw : [];
$series_eyebrow = isset($series['надзаголовок']) && is_string($series['надзаголовок']) ? trim($series['надзаголовок']) : '';
$series_title = isset($series['заголовок']) && is_string($series['заголовок']) ? trim($series['заголовок']) : '';
$series_text = isset($series['текст']) && is_string($series['текст']) ? trim($series['текст']) : '';

if ($series_eyebrow === '') {
    $series_eyebrow = 'Серии';
}
if ($series_title === '') {
    $series_title = 'Примеры карточек товаров';
}
if ($series_text === '') {
    $series_text = 'На WordPress здесь будет список товаров, который менеджер заполнит вручную. Ниже два варианта карточки: обычная и с маркетинговой пометкой.';
}

$term_product_card_raw = function_exists('get_field') ? get_field('карточка_товара', $term_acf_ctx) : null;
$term_product_card = is_array($term_product_card_raw) ? $term_product_card_raw : [];
$term_pc_info = [];
$term_pc_info_raw = $term_product_card['информация'] ?? null;
if (is_array($term_pc_info_raw)) {
    foreach ($term_pc_info_raw as $info_row) {
        if (!is_array($info_row)) {
            continue;
        }
        $ch = isset($info_row['характеристика']) && is_string($info_row['характеристика']) ? trim($info_row['характеристика']) : '';
        $tx = isset($info_row['текст']) && is_string($info_row['текст']) ? trim($info_row['текст']) : '';
        if ($ch !== '' || $tx !== '') {
            $term_pc_info[] = ['характеристика' => $ch, 'текст' => $tx];
        }
    }
}

$hero_card_label = $hero_card_label_acf !== ''
    ? $hero_card_label_acf
    : (string) led_pro_term_meta($term->term_id, 'hero_card_label', 'Ключевые параметры');
$hero_card_text = $hero_card_text_acf !== ''
    ? $hero_card_text_acf
    : (string) led_pro_term_meta($term->term_id, 'hero_card_text', 'Яркость, IP-защита, шаг пикселя, конструкция');

$cards_above_raw = function_exists('get_field') ? get_field('карточки_над_серией', $term_acf_ctx) : null;
$cards_above_series = [];
if (is_array($cards_above_raw)) {
    foreach ($cards_above_raw as $cae_row) {
        if (!is_array($cae_row)) {
            continue;
        }
        $cae_h = isset($cae_row['заголовок']) && is_string($cae_row['заголовок']) ? trim($cae_row['заголовок']) : '';
        $cae_e = isset($cae_row['надзаголовок']) && is_string($cae_row['надзаголовок']) ? trim($cae_row['надзаголовок']) : '';
        $cae_t = isset($cae_row['текст']) && is_string($cae_row['текст']) ? trim($cae_row['текст']) : '';
        if ($cae_h !== '' || $cae_e !== '' || $cae_t !== '') {
            $cards_above_series[] = [
                'заголовок' => $cae_h,
                'надзаголовок' => $cae_e,
                'текст' => $cae_t,
            ];
        }
    }
}
if ($cards_above_series === []) {
    $fallback_cards = led_pro_term_meta($term->term_id, 'term_cards', [
        ['label' => 'DOOH', 'title' => 'Реклама и медиафасады', 'text' => 'Высокая яркость и читаемость изображения при дневном свете.'],
        ['label' => 'City', 'title' => 'Городская навигация', 'text' => 'Информационные панели, транспортные узлы и цифровые вывески.'],
        ['label' => 'Sport', 'title' => 'Спортивные объекты', 'text' => 'Периметры, табло, фан-зоны и наружные экраны для арен.'],
    ]);
    foreach ((array) $fallback_cards as $fc) {
        if (!is_array($fc)) {
            continue;
        }
        $cards_above_series[] = [
            'надзаголовок' => (string) ($fc['label'] ?? ''),
            'заголовок' => (string) ($fc['title'] ?? ''),
            'текст' => (string) ($fc['text'] ?? ''),
        ];
    }
}
?>
<style>
    .card-price{
        font-size: 20px;
        margin-bottom: 10px!important;
        font-weight: bold;
        color: #121722!important;
    }
</style>
<main>
    <section class="page-hero section-dark">
        <div class="container page-hero-grid">
            <div>
                <span class="eyebrow"><?php echo esc_html(led_pro_term_meta($term->term_id, 'hero_eyebrow', $term->slug)); ?></span>
                <h1><?php echo esc_html(led_pro_term_meta($term->term_id, 'hero_title', $term->name)); ?></h1>
                <p><?php echo esc_html(led_pro_term_meta($term->term_id, 'hero_text', $term->description)); ?></p>
            </div>
            <div class="page-hero-card">
                <span><?php echo esc_html($hero_card_label); ?></span>
                <strong><?php echo esc_html($hero_card_text); ?></strong>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container detail-layout">
            <aside class="detail-aside">
                <?php if ($pick_eyebrow !== '') : ?>
                    <span class="eyebrow"><?php echo esc_html($pick_eyebrow); ?></span>
                <?php endif; ?>
                <?php if ($pick_title !== '') : ?>
                    <h2><?php echo esc_html($pick_title); ?></h2>
                <?php endif; ?>
                <?php if ($pick_text !== '') : ?>
                    <p><?php echo esc_html($pick_text); ?></p>
                <?php endif; ?>
                <?php if ($pick_btn_url !== '' && $pick_btn_text !== '') : ?>
                    <a class="btn btn-primary" href="<?php echo esc_url($pick_btn_url); ?>"><?php echo esc_html($pick_btn_text); ?></a>
                <?php endif; ?>
            </aside>
            <div>
                <div class="content-grid">
                <?php foreach ($cards_above_series as $cae) :
                    $cae_e = $cae['надзаголовок'] ?? '';
                    $cae_h = $cae['заголовок'] ?? '';
                    $cae_t = $cae['текст'] ?? '';
                    ?>
                        <article class="content-card">
                            <?php if ($cae_e !== '') : ?>
                                <span><?php echo esc_html($cae_e); ?></span>
                            <?php endif; ?>
                            <?php if ($cae_h !== '') : ?>
                                <h3><?php echo esc_html($cae_h); ?></h3>
                            <?php endif; ?>
                            <?php if ($cae_t !== '') : ?>
                                <p><?php echo nl2br(esc_html($cae_t), false); ?></p>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
                <section class="section">
                    <div class="section-head">
                        <?php if ($series_eyebrow !== '') : ?>
                            <span class="eyebrow"><?php echo esc_html($series_eyebrow); ?></span>
                        <?php endif; ?>
                        <?php if ($series_title !== '') : ?>
                            <h2><?php echo esc_html($series_title); ?></h2>
                        <?php endif; ?>
                        <?php if ($series_text !== '') : ?>
                            <p><?php echo esc_html($series_text); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="series-grid">
                        <?php while (have_posts()) : the_post(); ?>
                            <?php
                            $is_featured = (bool) led_pro_meta('featured');
                            $listing_text = (string) led_pro_meta('listing_text', get_the_excerpt());
                            ?>
                            <a class="series-card <?php echo $is_featured ? 'series-card-featured' : ''; ?>" href="<?php the_permalink(); ?>">
                                <?php if (led_pro_meta('badge')) : ?><strong class="series-badge"><?php echo esc_html((string) led_pro_meta('badge')); ?></strong><?php endif; ?>
                                    <img src="<?php echo get_field('карточка_товара')['картинка']['url'] ?? ""; ?>" alt="<?php the_title_attribute(); ?>">
                                <div class="series-card-body">
                                    <?php if (get_field('цена')) :?>
                                        <p class="card-price"><?php echo number_format_i18n( get_field('цена')) . " ₽";?></p>
                                    <?php endif;?>
                                    <span class="card-label"><?php echo esc_html((string) led_pro_meta('hero_eyebrow', 'Series')); ?></span>
                                    <h3><?php echo esc_html((string) led_pro_meta('listing_title', get_the_title())); ?></h3>
                                    <?php if ($listing_text !== '') : ?>
                                        <p><?php echo get_field('карточка_товара')['текст_в_карточке'] ?? ""; ?></p>
                                    <?php endif; ?>
                                    <?php if (get_field('карточка_товара')['информация'] !== []) : ?>
                                        <dl>
                                            <?php foreach (get_field('карточка_товара')['информация'] as $info_row) :
                                                $ch = $info_row['характеристика'] ?? '';
                                                $tx = $info_row['текст'] ?? '';
                                                if ($ch === '' && $tx === '') {
                                                    continue;
                                                }
                                                ?>
                                                <div>
                                                    <?php if ($ch !== '') : ?><dt><?php echo esc_html($ch); ?></dt><?php endif; ?>
                                                    <?php if ($tx !== '') : ?><dd><?php echo esc_html($tx); ?></dd><?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>
                                        </dl>
                                    <?php endif; ?>
                                    <em><?php echo esc_html($is_featured ? 'Запросить расчет' : 'Открыть карточку'); ?></em>
                                </div>
                            </a>
                        <?php endwhile; ?>
                    </div>
                </section>
            </div>
        </div>
    </section>

    <section class="request-section" id="category-request">
        <div class="container request-card">
            <div><span class="eyebrow">Расчет уличного экрана</span><h2>Подберем серию под вашу площадку</h2><p>Расскажите, где будет установлен экран, какой нужен размер и расстояние просмотра. Подготовим предварительный подбор и параметры.</p></div>
            <?php led_pro_render_request_form(['id' => 'product-category', 'tasks' => ['Медиафасад', 'Билборд', 'Спортивный объект', 'Городская навигация', 'Нужна консультация']]); ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
