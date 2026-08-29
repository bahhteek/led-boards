<?php
/**
 * Front page template.
 */

get_header();

$front_id = led_pro_front_page_id();

$acf_str = static function (string $key) use ($front_id): string {
    if (!function_exists('get_field') || $front_id <= 0) {
        return '';
    }
    $v = get_field($key, $front_id);

    return is_string($v) ? trim($v) : '';
};

$acf_group = static function (string $key) use ($front_id): array {
    if (!function_exists('get_field') || $front_id <= 0) {
        return [];
    }
    $v = get_field($key, $front_id);

    return is_array($v) ? $v : [];
};

$acf_rows = static function (string $key) use ($front_id): array {
    if (!function_exists('get_field') || $front_id <= 0) {
        return [];
    }
    $v = get_field($key, $front_id);

    return is_array($v) ? $v : [];
};

$fp_str = static function (string $name): string {
    $v = led_pro_front_field($name, '');
    if (is_string($v)) {
        return trim($v);
    }

    return is_scalar($v) ? trim((string) $v) : '';
};

$home_product_categories = led_pro_home_product_category_cards();

$selector_tab_keys_default = ['outdoor', 'indoor', 'stage'];
$selector_tabs = [];
if ($front_id > 0 && function_exists('get_field')) {
    $raw_examples = get_field('примеры-подбор-решения', $front_id);
    if (is_array($raw_examples) && $raw_examples !== []) {
        $used_keys = array_fill_keys($selector_tab_keys_default, true);
        foreach ($raw_examples as $i => $row) {
            if (!is_array($row)) {
                continue;
            }
            $label = isset($row['название']) && is_string($row['название']) ? trim($row['название']) : '';
            $title = isset($row['заголовок']) && is_string($row['заголовок']) ? trim($row['заголовок']) : '';
            $sub_raw = isset($row['подзаголовок']) ? $row['подзаголовок'] : '';
            $text = is_string($sub_raw) ? trim($sub_raw) : '';
            $points = [];
            if (!empty($row['пункты']) && is_array($row['пункты'])) {
                foreach ($row['пункты'] as $prow) {
                    if (!is_array($prow)) {
                        continue;
                    }
                    $p = isset($prow['пункт']) && is_string($prow['пункт']) ? trim($prow['пункт']) : '';
                    if ($p !== '') {
                        $points[] = $p;
                    }
                }
            }
            if (isset($selector_tab_keys_default[$i])) {
                $key = $selector_tab_keys_default[$i];
            } else {
                $base_key = $label !== '' ? sanitize_title($label) : '';
                if ($base_key === '') {
                    $base_key = 'primer-' . $i;
                }
                $key = $base_key;
                $n = 0;
                while (isset($used_keys[$key])) {
                    $n++;
                    $key = $base_key . '-' . $n;
                }
                $used_keys[$key] = true;
            }
            $tab_label = $label !== '' ? $label : $title;
            if ($tab_label === '' && $text === '' && $points === []) {
                continue;
            }
            $selector_tabs[] = [
                'key' => $key,
                'label' => $tab_label,
                'title' => $title,
                'text' => $text,
                'points' => $points,
            ];
        }
    }
}

$markets = led_pro_front_page_market_cards();

$case_post_ids_for_filters = get_posts([
    'post_type' => 'led_case',
    'post_status' => ['publish', 'future'],
    'posts_per_page' => -1,
    'fields' => 'ids',
    'no_found_rows' => true,
]);
$case_post_ids_for_filters = is_array($case_post_ids_for_filters) ? array_map('intval', $case_post_ids_for_filters) : [];

$case_market_terms = [];
if ($case_post_ids_for_filters !== []) {
    $terms_for_cases = get_terms([
        'taxonomy' => 'led_market',
        'object_ids' => $case_post_ids_for_filters,
        'hide_empty' => true,
    ]);
    if (is_array($terms_for_cases) && !is_wp_error($terms_for_cases)) {
        $case_market_terms = $terms_for_cases;
    }
}
if ($case_market_terms === []) {
    $_case_market_terms = get_terms([
        'taxonomy' => 'led_market',
        'hide_empty' => false,
    ]);
    $case_market_terms = is_wp_error($_case_market_terms) ? [] : $_case_market_terms;
}

$cases = led_pro_front_page_case_cards();

/* Hero */
$hero_eyebrow = $acf_str('main-1-sec-suptitle');
$hero_title = $acf_str('main-1-sec-title');
$hero_text = $acf_str('main-1-sec-text');

$btns = $acf_group('main-1-sec-buttons');
$btn1_text = isset($btns['button-1-text']) && is_string($btns['button-1-text']) ? trim($btns['button-1-text']) : '';
$btn1_url = isset($btns['button-1-url']) && is_string($btns['button-1-url']) ? trim($btns['button-1-url']) : '';
$btn2_text = isset($btns['button-2-text']) && is_string($btns['button-2-text']) ? trim($btns['button-2-text']) : '';
$btn2_url = isset($btns['button-2-url']) && is_string($btns['button-2-url']) ? trim($btns['button-2-url']) : '';
if ($btn2_url === '') {
    $btn2_url = isset($btns['button-1-url']) && is_string($btns['button-1-url']) ? trim($btns['button-1-url']) : '';
}

$hero_stats_prepared = [];
foreach ($acf_rows('main-1-sec-underbuttons-blocks') as $block) {
    if (!is_array($block)) {
        continue;
    }
    $st = isset($block['title']) && is_string($block['title']) ? trim($block['title']) : '';
    $sx = isset($block['text']) && is_string($block['text']) ? trim($block['text']) : '';
    if ($st === '' && $sx === '') {
        continue;
    }
    $hero_stats_prepared[] = ['title' => $st, 'text' => $sx];
}

$trust_lines = [];
foreach ($acf_rows('main-1-sec-clients') as $block) {
    if (!is_array($block)) {
        continue;
    }
    $t = isset($block['text']) && is_string($block['text']) ? trim($block['text']) : '';
    if ($t !== '') {
        $trust_lines[] = $t;
    }
}

$right = $acf_group('main-1-sec-right-block');
$led_bg_url = '';
if (isset($right['image']) && is_array($right['image']) && !empty($right['image']['url']) && is_string($right['image']['url'])) {
    $led_bg_url = trim($right['image']['url']);
}
$right_locations = isset($right['locations']) && is_string($right['locations']) ? trim($right['locations']) : '';
$right_led_title = isset($right['title']) && is_string($right['title']) ? trim($right['title']) : '';
$right_clarity = isset($right['screen-clarity']) && is_string($right['screen-clarity']) ? trim($right['screen-clarity']) : '';
$right_scenarios = isset($right['scenarios']) && is_string($right['scenarios']) ? trim($right['scenarios']) : '';

$support_prepared = [];
foreach (led_pro_front_rows('этапы-поддержка-и-сервис', []) as $block) {
    if (!is_array($block)) {
        continue;
    }
    $st = isset($block['заголовок']) && is_string($block['заголовок']) ? trim($block['заголовок']) : '';
    $sx = isset($block['текст']) && is_string($block['текст']) ? trim($block['текст']) : '';
    if ($st === '' && $sx === '') {
        continue;
    }
    $support_prepared[] = ['title' => $st, 'text' => $sx];
}

$why_prepared = [];
$why_accent_pending = true;
foreach (led_pro_front_rows('причины_почему_выбирают_нас', []) as $block) {
    if (!is_array($block)) {
        continue;
    }
    $w0 = isset($block['заголовок']) && is_string($block['заголовок']) ? trim($block['заголовок']) : '';
    $w1 = isset($block['подзаголовок']) && is_string($block['подзаголовок']) ? trim($block['подзаголовок']) : '';
    $w2 = isset($block['текст']) && is_string($block['текст']) ? trim($block['текст']) : '';
    if ($w0 === '' && $w1 === '' && $w2 === '') {
        continue;
    }
    $classes = 'why-card';
    if ($why_accent_pending) {
        $classes .= ' accent-card';
        $why_accent_pending = false;
    }
    $why_prepared[] = ['classes' => $classes, 'line1' => $w0, 'line2' => $w1, 'line3' => $w2];
}

$faq_prepared = [];
$faq_open_first = true;
foreach (led_pro_front_rows('вопросы_faq_и_полезные_материалы', []) as $block) {
    if (!is_array($block)) {
        continue;
    }
    $q = isset($block['вопрос']) && is_string($block['вопрос']) ? trim($block['вопрос']) : '';
    $a = isset($block['ответ']) && is_string($block['ответ']) ? trim($block['ответ']) : '';
    if ($q === '') {
        continue;
    }
    $faq_prepared[] = [
        'open' => $faq_open_first,
        'question' => $q,
        'answer' => $a,
    ];
    $faq_open_first = false;
}

$about_eyebrow = $acf_str('надзаголовок_почему_выбирают_нас');
$about_title = $acf_str('заголовок_почему_выбирают_нас');
if ($about_title === '') {
    $about_title = $about_eyebrow;
}

$products_eyebrow = $acf_str('main-products-suptitle');
$products_title = $acf_str('main-products-title');
$products_text = $acf_str('main-products-text');

$selector_eyebrow = $acf_str('надзаголовок-подбор-решения');
$selector_title = $acf_str('заголовок-подбор-решения');
$selector_text = $acf_str('текст-подбор-решения');
$selector_btn = $acf_group('кнопка-подбор-решения');
$selector_btn_url = isset($selector_btn['ссылка']) && is_string($selector_btn['ссылка']) ? trim($selector_btn['ссылка']) : '';
$selector_btn_text = isset($selector_btn['текст']) && is_string($selector_btn['текст']) ? trim($selector_btn['текст']) : '';

$markets_eyebrow = $acf_str('надзаголовок-отрасли');
$markets_title = $acf_str('заголовок-отрасли');
$markets_text = $acf_str('текст-отрасли');

$projects_eyebrow = $acf_str('надзаголовок-проекты-и-кейсы');
$projects_title = $acf_str('заголовок-проекты-и-кейсы');
$projects_text = $acf_str('текст-проекты-и-кейсы');

$support_eyebrow = $acf_str('надзаголовок-поддержка-и-сервис');
$support_title = $acf_str('заголовок-поддержка-и-сервис');
$support_text = $acf_str('текст-поддержка-и-сервис');
if ($support_text === '') {
    $support_text = $acf_str('тест-поддержка-и-сервис');
}

$faq_eyebrow = $acf_str('надзаголовок_faq_и_полезные_материалы');
$faq_title = $acf_str('заголовок_faq_и_полезные_материалы');
$faq_text = $acf_str('текст_faq_и_полезные_материалы');

$req_eyebrow = $fp_str('request_eyebrow');
$req_title = $fp_str('request_title');
$req_text = $fp_str('request_text');
?>

<main>
    <section class="hero section-dark">
        <div class="container hero-grid">
            <div class="hero-content">
                <?php if ($hero_eyebrow !== '') : ?>
                    <span class="eyebrow"><?php echo esc_html($hero_eyebrow); ?></span>
                <?php endif; ?>
                <?php if ($hero_title !== '') : ?>
                    <h1><?php echo esc_html($hero_title); ?></h1>
                <?php endif; ?>
                <?php if ($hero_text !== '') : ?>
                    <p><?php echo esc_html($hero_text); ?></p>
                <?php endif; ?>
                <?php if (($btn1_text !== '' && $btn1_url !== '') || ($btn2_text !== '' && $btn2_url !== '')) : ?>
                    <div class="hero-actions">
                        <?php if ($btn1_text !== '' && $btn1_url !== '') : ?>
                            <a class="btn btn-primary" href="<?php echo esc_url($btn1_url); ?>"><?php echo esc_html($btn1_text); ?></a>
                        <?php endif; ?>
                        <?php if ($btn2_text !== '' && $btn2_url !== '') : ?>
                            <a class="btn btn-secondary" href="<?php echo esc_url($btn2_url); ?>"><?php echo esc_html($btn2_text); ?></a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if ($hero_stats_prepared !== []) : ?>
                    <div class="hero-stats" aria-label="<?php esc_attr_e('Ключевые преимущества', 'led-pro'); ?>">
                        <?php foreach ($hero_stats_prepared as $row) : ?>
                            <div>
                                <?php if ($row['title'] !== '') : ?>
                                    <strong><?php echo esc_html($row['title']); ?></strong>
                                <?php endif; ?>
                                <?php if ($row['text'] !== '') : ?>
                                    <span><?php echo esc_html($row['text']); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="hero-visual" aria-label="<?php esc_attr_e('Пример LED экрана', 'led-pro'); ?>">
                <div class="screen-card">
                    <div class="screen-toolbar"><span></span><span></span><span></span></div>
                    <?php
                    $led_style = $led_bg_url !== ''
                        ? sprintf("background-image: url('%s');", esc_url($led_bg_url))
                        : '';
                    ?>
                    <div class="led-screen"<?php echo $led_style !== '' ? ' style="' . esc_attr($led_style) . '"' : ''; ?>>
                        <div class="pixel-grid"></div>
                        <div class="screen-scene"><span class="scene-tile scene-tile-wide"></span><span class="scene-tile"></span><span class="scene-tile scene-tile-tall"></span></div>
                        <?php if ($right_locations !== '' || $right_led_title !== '') : ?>
                            <div class="screen-copy">
                                <?php if ($right_locations !== '') : ?>
                                    <span><?php echo esc_html($right_locations); ?></span>
                                <?php endif; ?>
                                <?php if ($right_led_title !== '') : ?>
                                    <strong><?php echo esc_html($right_led_title); ?></strong>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if ($right_clarity !== '') : ?>
                    <div class="floating-card floating-card-top">
                        <span><?php echo esc_html__('Четкость экрана', 'led-pro'); ?></span>
                        <strong><?php echo esc_html($right_clarity); ?></strong>
                    </div>
                <?php endif; ?>
                <?php if ($right_scenarios !== '') : ?>
                    <div class="floating-card floating-card-bottom">
                        <span><?php echo esc_html__('Сценарии', 'led-pro'); ?></span>
                        <strong><?php echo esc_html($right_scenarios); ?></strong>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php if ($trust_lines !== []) : ?>
        <section class="trust-bar">
            <div class="container trust-inner">
                <?php foreach ($trust_lines as $line) : ?>
                    <span><?php echo esc_html($line); ?></span>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <section class="section" id="products">
        <div class="container">
            <?php if ($products_eyebrow !== '' || $products_title !== '' || $products_text !== '') : ?>
                <div class="section-head">
                    <?php if ($products_eyebrow !== '') : ?>
                        <span class="eyebrow"><?php echo esc_html($products_eyebrow); ?></span>
                    <?php endif; ?>
                    <?php if ($products_title !== '') : ?>
                        <h2><?php echo esc_html($products_title); ?></h2>
                    <?php endif; ?>
                    <?php if ($products_text !== '') : ?>
                        <p><?php echo esc_html($products_text); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="product-grid product-grid-expanded">
                <?php foreach ($home_product_categories as $product) : ?>
                    <?php
                    $classes = trim(
                        'product-card product-visual '
                        . $product['class']
                        . (!empty($product['large']) ? ' large-card' : '')
                    );
                    $term_id = isset($product['term']) ? (int) $product['term']->term_id : 0;
                    $term_ctx = $term_id ? 'led_product_category_' . $term_id : '';
                    $category_tag = '';
                    $category_card_title = '';
                    $category_card_text = '';
                    $category_card_image_url = '';
                    if ($term_ctx !== '' && function_exists('get_field')) {
                        $raw_tag = get_field('category-card-tag', $term_ctx);
                        $category_tag = is_string($raw_tag) ? $raw_tag : '';

                        $raw_card_title = get_field('category-card-title', $term_ctx);
                        if (is_string($raw_card_title) && $raw_card_title !== '') {
                            $category_card_title = $raw_card_title;
                        }

                        $raw_text = get_field('category-card-text', $term_ctx);
                        if (is_string($raw_text) && $raw_text !== '') {
                            $category_card_text = $raw_text;
                        }

                        $raw_img = get_field('category-card-image', $term_ctx);
                        if (is_array($raw_img) && !empty($raw_img['url'])) {
                            $category_card_image_url = (string) $raw_img['url'];
                        } elseif (is_numeric($raw_img)) {
                            $att = wp_get_attachment_image_url((int) $raw_img, 'large');
                            $category_card_image_url = $att ? $att : '';
                        } elseif (is_string($raw_img) && $raw_img !== '') {
                            $category_card_image_url = $raw_img;
                        }
                    }
                    $card_label = $category_tag;
                    $term_for_card = isset($product['term']) && $product['term'] instanceof WP_Term ? $product['term'] : null;
                    $card_heading = $category_card_title;
                    if ($card_heading === '') {
                        $card_heading = $product['title'];
                    }
                    if ($card_heading === '' && $term_for_card) {
                        $card_heading = $term_for_card->name;
                    }
                    $card_text = $category_card_text;
                    $card_link_text = $product['link_text'] !== ''
                        ? $product['link_text']
                        : __('Подробнее', 'led-pro');
                    $custom_bg_style = '';
                    if ($category_card_image_url !== '') {
                        $u = esc_url_raw($category_card_image_url);
                        if ($u !== '') {
                            $classes .= ' has-term-image';
                            $custom_bg_style = sprintf(
                                'display:block;position:absolute;left:0;top:0;width:100%%;height:100%%;box-sizing:border-box;border-radius:inherit;pointer-events:none;z-index:0;background-image:linear-gradient(180deg, rgba(7, 17, 31, 0.08), rgba(7, 17, 31, 0.9)), url(%1$s);background-size:cover, cover;background-position:center, center;background-repeat:no-repeat;',
                                wp_json_encode($u, JSON_UNESCAPED_SLASHES)
                            );
                        }
                    }
                    ?>
                    <article class="<?php echo esc_attr(trim($classes)); ?>">
                        <?php if ($custom_bg_style !== '') : ?>
                            <div class="product-visual-custom-bg" style="<?php echo esc_attr($custom_bg_style); ?>" aria-hidden="true"></div>
                        <?php endif; ?>
                        <?php if ($card_label !== '') : ?>
                            <span class="card-label"><?php echo esc_html($card_label); ?></span>
                        <?php endif; ?>
                        <?php if ($card_heading !== '') : ?>
                            <h3><?php echo esc_html($card_heading); ?></h3>
                        <?php endif; ?>
                        <?php if ($card_text !== '') : ?>
                            <p><?php echo wp_kses_post($card_text); ?></p>
                        <?php endif; ?>
                        <?php if ($product['link_href'] !== '' && $card_link_text !== '') : ?>
                            <a href="<?php echo esc_url($product['link_href']); ?>"><?php echo esc_html($card_link_text); ?></a>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php if ($selector_tabs !== [] || $selector_eyebrow !== '' || $selector_title !== '' || $selector_text !== '' || ($selector_btn_text !== '' && $selector_btn_url !== '')) : ?>
        <section class="section section-muted" id="selector">
            <div class="container selector-layout">
                <div class="section-copy">
                    <?php if ($selector_eyebrow !== '') : ?>
                        <span class="eyebrow"><?php echo esc_html($selector_eyebrow); ?></span>
                    <?php endif; ?>
                    <?php if ($selector_title !== '') : ?>
                        <h2><?php echo esc_html($selector_title); ?></h2>
                    <?php endif; ?>
                    <?php if ($selector_text !== '') : ?>
                        <p><?php echo esc_html($selector_text); ?></p>
                    <?php endif; ?>
                    <?php if ($selector_btn_text !== '' && $selector_btn_url !== '') : ?>
                        <a class="btn btn-dark" href="<?php echo esc_url($selector_btn_url); ?>"><?php echo esc_html($selector_btn_text); ?></a>
                    <?php endif; ?>
                </div>
                <?php if ($selector_tabs !== []) : ?>
                    <div class="selector-panel">
                        <div class="selector-tabs" role="tablist" aria-label="<?php esc_attr_e('Сценарии подбора', 'led-pro'); ?>">
                            <?php foreach ($selector_tabs as $index => $tab) : ?>
                                <button class="selector-tab <?php echo $index === 0 ? 'active' : ''; ?>" type="button" data-target="<?php echo esc_attr($tab['key']); ?>"><?php echo esc_html($tab['label']); ?></button>
                            <?php endforeach; ?>
                        </div>
                        <?php foreach ($selector_tabs as $index => $tab) : ?>
                            <div class="selector-content <?php echo $index === 0 ? 'active' : ''; ?>" data-panel="<?php echo esc_attr($tab['key']); ?>">
                                <?php if ($tab['title'] !== '') : ?>
                                    <h3><?php echo esc_html($tab['title']); ?></h3>
                                <?php endif; ?>
                                <?php if ($tab['text'] !== '') : ?>
                                    <p><?php echo wp_kses_post($tab['text']); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($tab['points'])) : ?>
                                    <ul>
                                        <?php foreach ($tab['points'] as $point) : ?>
                                            <li><?php echo esc_html($point); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($markets !== []) : ?>
        <section class="section" id="markets">
            <div class="container">
                <?php if ($markets_eyebrow !== '' || $markets_title !== '' || $markets_text !== '') : ?>
                    <div class="section-head">
                        <?php if ($markets_eyebrow !== '') : ?>
                            <span class="eyebrow"><?php echo esc_html($markets_eyebrow); ?></span>
                        <?php endif; ?>
                        <?php if ($markets_title !== '') : ?>
                            <h2><?php echo esc_html($markets_title); ?></h2>
                        <?php endif; ?>
                        <?php if ($markets_text !== '') : ?>
                            <p><?php echo esc_html($markets_text); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <div class="market-grid">
                    <?php foreach ($markets as $market) : ?>
                        <?php
                        $market_url = isset($market['url']) ? (string) $market['url'] : '';
                        $image_url = isset($market['image_url']) ? trim((string) $market['image_url']) : '';
                        $has_img = $image_url !== '';
                        $card_title = (string) ($market['title'] ?? '');
                        $card_open = $market_url !== '';
                        $market_text = (string) ($market['text'] ?? '');
                        ?>
                        <?php if ($card_open) : ?>
                            <a class="market-grid-card" href="<?php echo esc_url($market_url); ?>">
                        <?php endif; ?>
                        <article class="market-visual <?php echo esc_attr($market['class'] ?? ''); ?>">
                            <div class="market-visual-media">
                                <?php if ($has_img) : ?>
                                    <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($card_title); ?>" loading="lazy" decoding="async">
                                <?php endif; ?>
                            </div>
                            <?php if (($market['label'] ?? '') !== '') : ?>
                                <span><?php echo esc_html($market['label']); ?></span>
                            <?php endif; ?>
                            <?php if ($card_title !== '') : ?>
                                <h3><?php echo esc_html($card_title); ?></h3>
                            <?php endif; ?>
                            <?php if ($market_text !== '') : ?>
                                <p><?php echo nl2br(esc_html($market_text), false); ?></p>
                            <?php endif; ?>
                        </article>
                        <?php if ($card_open) : ?>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($cases !== []) : ?>
        <section class="section section-dark" id="projects">
            <div class="container">
                <?php if ($projects_eyebrow !== '' || $projects_title !== '' || $projects_text !== '') : ?>
                    <div class="section-head light">
                        <?php if ($projects_eyebrow !== '') : ?>
                            <span class="eyebrow"><?php echo esc_html($projects_eyebrow); ?></span>
                        <?php endif; ?>
                        <?php if ($projects_title !== '') : ?>
                            <h2><?php echo esc_html($projects_title); ?></h2>
                        <?php endif; ?>
                        <?php if ($projects_text !== '') : ?>
                            <p><?php echo esc_html($projects_text); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <div class="case-filters" aria-label="<?php esc_attr_e('Фильтры кейсов', 'led-pro'); ?>">
                    <button class="case-filter active" type="button"><?php esc_html_e('Все', 'led-pro'); ?></button>
                    <?php foreach ($case_market_terms as $case_market_term) : ?>
                        <?php
                        if (!$case_market_term instanceof WP_Term) {
                            continue;
                        }
                        $case_filter_label = function_exists('led_pro_led_market_term_slug_label')
                            ? led_pro_led_market_term_slug_label($case_market_term)
                            : $case_market_term->name;
                        ?>
                        <button class="case-filter" type="button" data-led-market="<?php echo esc_attr($case_market_term->slug); ?>"><?php echo esc_html($case_filter_label); ?></button>
                    <?php endforeach; ?>
                </div>
                <div class="case-grid">
                    <?php $i = 0; foreach ($cases as $case) : ?>
                        <?php
                        $case_url = isset($case['url']) ? (string) $case['url'] : '';
                        $case_has_url = $case_url !== '';
                        $img_url = isset($case['image_url']) ? trim((string) $case['image_url']) : '';
                        $case_has_img = $img_url !== '';
                        $eyebrow = isset($case['eyebrow']) ? (string) $case['eyebrow'] : (string) ($case['meta'] ?? '');
                        $case_title = isset($case['title']) ? (string) $case['title'] : '';
                        $case_text = isset($case['text']) ? (string) $case['text'] : '';
                        $grad_cls = isset($case['gradient']) ? trim((string) $case['gradient']) : 'gradient-one';
                        $m_slugs = isset($case['market_slugs']) ? trim((string) $case['market_slugs']) : '';
                        $card_post_id = (int) ($case['post_id'] ?? 0);
                        if ($card_post_id > 0 && function_exists('led_pro_post_led_market_slug_labels_line')) {
                            $slug_eyebrow = trim(led_pro_post_led_market_slug_labels_line($card_post_id));
                            if ($slug_eyebrow !== '') {
                                $eyebrow = $slug_eyebrow;
                            }
                        }
                        ?>
                        <?php if ($case_has_url) : ?>
                            <a class="case-grid-card-link" href="<?php echo esc_url($case_url); ?>">
                        <?php endif; ?>
                        <article
                            class="case-card <?php echo !empty($case['main']) ? 'case-main' : ''; ?>"
                            <?php echo $m_slugs !== '' ? ' data-led-market="' . esc_attr($m_slugs) . '"' : ''; ?>
                        >
                            <div class="case-image <?php echo $case_has_img ? 'case-image--has-img' : ''; ?> <?php echo $case_has_img ? '' : esc_attr($grad_cls); ?>">
                                <?php if ($case_has_img) : ?>
                                    <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($case_title); ?>" loading="lazy" decoding="async">
                                <?php endif; ?>
                            </div>
                            <div>
                                <?php if ($eyebrow !== '') : ?>
                                    <span><?php echo esc_html($eyebrow); ?></span>
                                <?php endif; ?>
                                <?php if ($case_title !== '') : ?>
                                    <h3><?php echo esc_html($case_title); ?></h3>
                                <?php endif; ?>
                                <?php if ($case_text !== '' && $i === 0) : ?>
                                    <p><?php echo nl2br(esc_html($case_text), false); ?></p>
                                <?php endif; ?>
                            </div>
                        </article>
                        <?php if ($case_has_url) : ?>
                            </a>
                        <?php endif; ?>
                    <?php $i++; endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($support_eyebrow !== '' || $support_title !== '' || $support_text !== '' || $support_prepared !== []) : ?>
        <section class="section" id="support">
            <div class="container service-layout">
                <?php if ($support_eyebrow !== '' || $support_title !== '' || $support_text !== '') : ?>
                    <div class="section-copy">
                        <?php if ($support_eyebrow !== '') : ?>
                            <span class="eyebrow"><?php echo esc_html($support_eyebrow); ?></span>
                        <?php endif; ?>
                        <?php if ($support_title !== '') : ?>
                            <h2><?php echo esc_html($support_title); ?></h2>
                        <?php endif; ?>
                        <?php if ($support_text !== '') : ?>
                            <p><?php echo esc_html($support_text); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if ($support_prepared !== []) : ?>
                    <div class="service-steps">
                        <?php foreach ($support_prepared as $support_index => $step) : ?>
                            <article>
                                <span><?php echo esc_html(sprintf('%02d', $support_index + 1)); ?></span>
                                <?php if ($step['title'] !== '') : ?>
                                    <h3><?php echo esc_html($step['title']); ?></h3>
                                <?php endif; ?>
                                <?php if ($step['text'] !== '') : ?>
                                    <p><?php echo esc_html($step['text']); ?></p>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($about_eyebrow !== '' || $about_title !== '' || $why_prepared !== []) : ?>
        <section class="section section-muted" id="about">
            <div class="container">
                <?php if ($about_eyebrow !== '' || $about_title !== '') : ?>
                    <div class="section-head">
                        <?php if ($about_eyebrow !== '') : ?>
                            <span class="eyebrow"><?php echo esc_html($about_eyebrow); ?></span>
                        <?php endif; ?>
                        <?php if ($about_title !== '') : ?>
                            <h2><?php echo esc_html($about_title); ?></h2>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if ($why_prepared !== []) : ?>
                    <div class="why-grid">
                        <?php foreach ($why_prepared as $w) : ?>
                            <article class="<?php echo esc_attr($w['classes']); ?>">
                                <?php if ($w['line1'] !== '') : ?>
                                    <strong><?php echo esc_html($w['line1']); ?></strong>
                                <?php endif; ?>
                                <?php if ($w['line2'] !== '') : ?>
                                    <h3><?php echo esc_html($w['line2']); ?></h3>
                                <?php endif; ?>
                                <?php if ($w['line3'] !== '') : ?>
                                    <p><?php echo esc_html($w['line3']); ?></p>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($faq_eyebrow !== '' || $faq_title !== '' || $faq_text !== '' || $faq_prepared !== []) : ?>
        <section class="section">
            <div class="container faq-layout">
                <?php if ($faq_eyebrow !== '' || $faq_title !== '' || $faq_text !== '') : ?>
                    <div class="section-copy">
                        <?php if ($faq_eyebrow !== '') : ?>
                            <span class="eyebrow"><?php echo esc_html($faq_eyebrow); ?></span>
                        <?php endif; ?>
                        <?php if ($faq_title !== '') : ?>
                            <h2><?php echo esc_html($faq_title); ?></h2>
                        <?php endif; ?>
                        <?php if ($faq_text !== '') : ?>
                            <p><?php echo esc_html($faq_text); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if ($faq_prepared !== []) : ?>
                    <div class="faq-list">
                        <?php foreach ($faq_prepared as $faq_item) : ?>
                            <details<?php echo !empty($faq_item['open']) ? ' open' : ''; ?>>
                                <summary><?php echo esc_html($faq_item['question']); ?></summary>
                                <?php if ($faq_item['answer'] !== '') : ?>
                                    <p><?php echo esc_html($faq_item['answer']); ?></p>
                                <?php endif; ?>
                            </details>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <section class="request-section" id="request">
        <div class="container request-card">
            <?php if ($req_eyebrow !== '' || $req_title !== '' || $req_text !== '') : ?>
                <div>
                    <?php if ($req_eyebrow !== '') : ?>
                        <span class="eyebrow"><?php echo esc_html($req_eyebrow); ?></span>
                    <?php endif; ?>
                    <?php if ($req_title !== '') : ?>
                        <h2><?php echo esc_html($req_title); ?></h2>
                    <?php endif; ?>
                    <?php if ($req_text !== '') : ?>
                        <p><?php echo esc_html($req_text); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <?php
            led_pro_render_request_form([
                'id' => 'home',
                'button' => __('Отправить заявку', 'led-pro'),
                'task_label' => __('Задача', 'led-pro'),
            ]);
            ?>
        </div>
    </section>
</main>

<?php
get_footer();
