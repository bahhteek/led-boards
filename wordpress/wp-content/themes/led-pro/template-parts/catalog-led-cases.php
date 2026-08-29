<?php
/**
 * Вёрстка раздела «Кейсы» без выборок из БД.
 * Поля ACF / динамику можно подставить вручную в этом файле или вынести в части шаблона.
 *
 * Используется архивом led_case и страницей с шаблоном «Каталог кейсов».
 */

$solutions_catalog_url = function_exists('led_pro_led_solution_catalog_url') ? led_pro_led_solution_catalog_url() : '#';

$catalog_page_id = function_exists('led_pro_led_case_catalog_page_id') ? (int) led_pro_led_case_catalog_page_id() : 0;
$firstSectionRaw = ($catalog_page_id > 0 && function_exists('get_field')) ? get_field('первая_секция', $catalog_page_id) : null;
$firstSection = is_array($firstSectionRaw) ? $firstSectionRaw : [];
$btnsGroup = $firstSection['кнопки'] ?? null;
$firstSectionBtns = is_array($btnsGroup) ? $btnsGroup : [];

$acf_text = static function ($value): string {
    if (is_string($value)) {
        return trim($value);
    }
    if (is_numeric($value)) {
        return trim((string) $value);
    }

    return '';
};

$heroEyebrow = $acf_text($firstSection['надзаголовок'] ?? null);
$heroTitle = $acf_text($firstSection['заголовок'] ?? null);
$heroText = $acf_text($firstSection['текст'] ?? null);
if ($heroEyebrow === '') {
    $heroEyebrow = 'Projects';
}
if ($heroTitle === '') {
    $heroTitle = 'Кейсы LED проектов по отраслям';
}
if ($heroText === '') {
    $heroText = 'Показываем решения через реальные сценарии: задача клиента, тип экрана, площадь, отрасль, монтажные условия и результат для бизнеса.';
}

$btnPrimary = is_array($firstSectionBtns['кнопка_1'] ?? null) ? $firstSectionBtns['кнопка_1'] : [];
$btnSecondary = is_array($firstSectionBtns['кнопка_2'] ?? null) ? $firstSectionBtns['кнопка_2'] : [];
$btn1Href = $acf_text($btnPrimary['ссылка'] ?? null);
$btn1Label = $acf_text($btnPrimary['текст'] ?? null);
$btn2Href = $acf_text($btnSecondary['ссылка'] ?? null);
$btn2Label = $acf_text($btnSecondary['текст'] ?? null);
$hasAcfHeroButtons = ($btn1Href !== '' && $btn1Label !== '') || ($btn2Href !== '' && $btn2Label !== '');

$case_post_ids = get_posts([
    'post_type' => 'led_case',
    'post_status' => ['publish', 'future'],
    'posts_per_page' => -1,
    'fields' => 'ids',
    'no_found_rows' => true,
]);
$case_post_ids = is_array($case_post_ids) ? array_map('intval', $case_post_ids) : [];

$case_market_terms = [];
if ($case_post_ids !== []) {
    $terms_for_cases = get_terms([
        'taxonomy' => 'led_market',
        'object_ids' => $case_post_ids,
        'hide_empty' => true,
    ]);
    if (is_array($terms_for_cases) && !is_wp_error($terms_for_cases)) {
        $case_market_terms = $terms_for_cases;
    }
}
if ($case_market_terms === []) {
    $all_markets = get_terms([
        'taxonomy' => 'led_market',
        'hide_empty' => false,
    ]);
    $case_market_terms = (is_array($all_markets) && !is_wp_error($all_markets)) ? $all_markets : [];
}
$cases = led_pro_front_page_case_cards();
$caseStructureRaw = ($catalog_page_id > 0 && function_exists('get_field')) ? get_field('структура_кейса', $catalog_page_id) : null;
$caseStructure = is_array($caseStructureRaw) ? $caseStructureRaw : [];
$stepsRaw = $caseStructure['этапы'] ?? null;
$caseStructureSteps = is_array($stepsRaw) ? $stepsRaw : [];

$projectSelectionRaw = ($catalog_page_id > 0 && function_exists('get_field')) ? get_field('подборка_проектов', $catalog_page_id) : null;
$projectSelection = is_array($projectSelectionRaw) ? $projectSelectionRaw : [];

$byIndustryRaw = ($catalog_page_id > 0 && function_exists('get_field')) ? get_field('по_отраслям', $catalog_page_id) : null;
$byIndustry = is_array($byIndustryRaw) ? $byIndustryRaw : [];

$industry_solution_posts = get_posts([
    'post_type' => 'led_solution',
    'post_status' => ['publish', 'future'],
    'posts_per_page' => 4,
    'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'],
    'no_found_rows' => true,
]);
$industry_solution_posts = is_array($industry_solution_posts) ? $industry_solution_posts : [];

$resolve_hero_case_post_id = static function ($value): int {
    if ($value instanceof WP_Post) {
        return (int) $value->ID;
    }
    if (is_object($value) && isset($value->ID)) {
        return (int) $value->ID;
    }
    if (is_array($value)) {
        if (isset($value['ID'])) {
            return (int) $value['ID'];
        }
        if (isset($value['id'])) {
            return (int) $value['id'];
        }
    }
    if (is_numeric($value)) {
        return (int) $value;
    }

    return 0;
};

$hero_case_fallback_slots = [
    'кейс_1' => [
        'img' => 'https://www.usabsen.com/wp-content/uploads/2026/03/cocor-shopping-mall-media-facade-romania-443-249.jpg',
        'span' => 'Retail / DOOH',
    ],
    'кейс_2' => [
        'img' => 'https://www.usabsen.com/wp-content/uploads/2026/03/cloud-11-bangkok-thailand-443-249.jpg',
        'span' => 'DOOH',
    ],
    'кейс_3' => [
        'img' => 'https://daktronics-www.azureedge.net/fa4l13kc/video-displays_miami-heat.jpg',
        'span' => 'Sports',
    ],
];

$hero_case_slot_post_id = static function ($slot_value) use ($resolve_hero_case_post_id): int {
    if (is_array($slot_value) && array_key_exists(0, $slot_value)) {
        return $resolve_hero_case_post_id($slot_value[0]);
    }

    return $resolve_hero_case_post_id($slot_value);
};
?>
<main>
    <?php if ($heroEyebrow !== '' || $heroTitle !== '' || $heroText !== '' || $hasAcfHeroButtons) : ?>
    <section class="product-hero section-dark">
        <div class="container product-hero-grid">
            <div class="product-hero-copy">
                <span class="eyebrow"><?php echo esc_html($heroEyebrow); ?></span>
                <h1><?php echo esc_html($heroTitle); ?></h1>
                <p><?php echo esc_html($heroText); ?></p>
                <?php if ($hasAcfHeroButtons) : ?>
                <div class="hero-actions">
                    <?php if ($hasAcfHeroButtons) : ?>
                        <?php if ($btn1Href !== '' && $btn1Label !== '') : ?>
                            <a class="btn btn-primary" href="<?php echo esc_url($btn1Href); ?>"><?php echo esc_html($btn1Label); ?></a>
                        <?php endif; ?>
                        <?php if ($btn2Href !== '' && $btn2Label !== '') : ?>
                            <a class="btn btn-secondary" href="<?php echo esc_url($btn2Href); ?>"><?php echo esc_html($btn2Label); ?></a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php if ($firstSection['кейсы'] !== []) : ?>
            <div class="cases-hero-visual" aria-label="<?php esc_attr_e('Примеры LED проектов', 'led-pro'); ?>">
                <?php $heroCasesGroup = is_array($firstSection['кейсы'] ?? null) ? $firstSection['кейсы'] : []; ?>
                <?php if ($hero_case_slot_post_id($heroCasesGroup['кейс_1'] ?? null) > 0) : ?>
                    <?php
                    $h1_pid = $hero_case_slot_post_id($heroCasesGroup['кейс_1'] ?? null);
                    $h1_terms_line = function_exists('led_pro_post_led_market_slug_labels_line') ? led_pro_post_led_market_slug_labels_line($h1_pid) : '';
                    $h1_image_raw = function_exists('get_field') ? get_field('картинка_в_карточке', $h1_pid) : null;
                    $h1_url = function_exists('led_pro_acf_image_field_to_url') ? led_pro_acf_image_field_to_url($h1_image_raw) : '';
                    if ($h1_url === '') {
                        $h1_url = led_pro_image_url((int) led_pro_meta('hero_image_id', 0, $h1_pid), led_pro_meta('hero_image_url', $hero_case_fallback_slots['кейс_1']['img'], $h1_pid));
                    }
                    $h1_alt = get_the_title($h1_pid);
                    if ($h1_terms_line === '') {
                        $h1_terms_line = $hero_case_fallback_slots['кейс_1']['span'];
                    }
                    ?>
                    <article>
                        <img src="<?php echo esc_url($h1_url); ?>" alt="<?php echo esc_attr($h1_alt); ?>">
                        <span><?php echo esc_html($h1_terms_line); ?></span>
                    </article>
                <?php endif; ?>
                <?php if ($hero_case_slot_post_id($heroCasesGroup['кейс_2'] ?? null) > 0) : ?>
                    <?php
                    $h2_pid = $hero_case_slot_post_id($heroCasesGroup['кейс_2'] ?? null);
                    $h2_terms_line = function_exists('led_pro_post_led_market_slug_labels_line') ? led_pro_post_led_market_slug_labels_line($h2_pid) : '';
                    $h2_image_raw = function_exists('get_field') ? get_field('картинка_в_карточке', $h2_pid) : null;
                    $h2_url = function_exists('led_pro_acf_image_field_to_url') ? led_pro_acf_image_field_to_url($h2_image_raw) : '';
                    if ($h2_url === '') {
                        $h2_url = led_pro_image_url((int) led_pro_meta('hero_image_id', 0, $h2_pid), led_pro_meta('hero_image_url', $hero_case_fallback_slots['кейс_2']['img'], $h2_pid));
                    }
                    $h2_alt = get_the_title($h2_pid);
                    if ($h2_terms_line === '') {
                        $h2_terms_line = $hero_case_fallback_slots['кейс_2']['span'];
                    }
                    ?>
                    <article>
                        <img src="<?php echo esc_url($h2_url); ?>" alt="<?php echo esc_attr($h2_alt); ?>">
                        <span><?php echo esc_html($h2_terms_line); ?></span>
                    </article>
                <?php endif; ?>
                <?php if ($hero_case_slot_post_id($heroCasesGroup['кейс_3'] ?? null) > 0) : ?>
                    <?php
                    $h3_pid = $hero_case_slot_post_id($heroCasesGroup['кейс_3'] ?? null);
                    $h3_terms_line = function_exists('led_pro_post_led_market_slug_labels_line') ? led_pro_post_led_market_slug_labels_line($h3_pid) : '';
                    $h3_image_raw = function_exists('get_field') ? get_field('картинка_в_карточке', $h3_pid) : null;
                    $h3_url = function_exists('led_pro_acf_image_field_to_url') ? led_pro_acf_image_field_to_url($h3_image_raw) : '';
                    if ($h3_url === '') {
                        $h3_url = led_pro_image_url((int) led_pro_meta('hero_image_id', 0, $h3_pid), led_pro_meta('hero_image_url', $hero_case_fallback_slots['кейс_3']['img'], $h3_pid));
                    }
                    $h3_alt = get_the_title($h3_pid);
                    if ($h3_terms_line === '') {
                        $h3_terms_line = $hero_case_fallback_slots['кейс_3']['span'];
                    }
                    ?>
                    <article>
                        <img src="<?php echo esc_url($h3_url); ?>" alt="<?php echo esc_attr($h3_alt); ?>">
                        <span><?php echo esc_html($h3_terms_line); ?></span>
                    </article>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($caseStructure['надзаголовок'] !== '' || $caseStructure['заголовок'] !== '' || $caseStructure['текст'] !== '' || $caseStructureSteps !== []) : ?>
    <section class="section section-muted" id="case-structure">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow"><?=$caseStructure['надзаголовок']?></span>
                <h2><?=$caseStructure['заголовок']?></h2>
                <p><?=$caseStructure['текст']?></p>
            </div>
            <?php if ($caseStructureSteps) : ?>
            <div class="case-structure-grid">
                <?php foreach ($caseStructureSteps as $stepIndex => $step) : ?>
                    <article>
                        <span><?php echo esc_html(sprintf('%02d', (int) $stepIndex + 1)); ?></span>
                        <h3><?=$step['заголовок']?></h3>
                        <p><?=$step['текст']?></p>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($projectSelection['надзаголовок'] !== '' || $projectSelection['заголовок'] !== '' || $cases !== []) : ?>
    <section class="section" id="case-list">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow"><?=$projectSelection['надзаголовок']?></span>
                <h2><?=$projectSelection['заголовок']?></h2>
            </div>
            <div class="case-filter-row" aria-label="<?php esc_attr_e('Фильтры кейсов', 'led-pro'); ?>">
                <button type="button" class="case-filter active"><?php esc_html_e('Все', 'led-pro'); ?></button>
                <?php foreach ($case_market_terms as $case_market_term) : ?>
                    <?php
                    if (!$case_market_term instanceof WP_Term) {
                        continue;
                    }
                    ?>
                    <button type="button" class="case-filter" data-led-market="<?php echo esc_attr($case_market_term->slug); ?>"><?php echo esc_html($case_market_term->name); ?></button>
                <?php endforeach; ?>
            </div>
            <?php if ($cases) : ?>
            <div class="case-showcase-grid">
                <?php foreach ($cases as $case) : ?>
                    <?php
                    if (!is_array($case)) {
                        continue;
                    }
                    $card_market_attr = isset($case['market_slugs']) && is_string($case['market_slugs']) && $case['market_slugs'] !== ''
                        ? ' data-led-market="' . esc_attr($case['market_slugs']) . '"'
                        : '';
                    $card_market_label = '';
                    $card_post_id = (int) ($case['post_id'] ?? 0);
                    if ($card_post_id > 0 && function_exists('led_pro_post_led_market_slug_labels_line')) {
                        $card_market_label = trim(led_pro_post_led_market_slug_labels_line($card_post_id));
                    }
                    if ($card_market_label === '' && isset($case['market_slugs']) && is_string($case['market_slugs']) && trim($case['market_slugs']) !== '') {
                        $card_market_label = str_replace(' ', ' / ', trim($case['market_slugs']));
                    }
                    if ($card_market_label === '' && isset($case['eyebrow']) && is_string($case['eyebrow'])) {
                        $eb = trim($case['eyebrow']);
                        $ttl = isset($case['title']) && is_string($case['title']) ? trim($case['title']) : '';
                        $eyebrow_is_title = $eb !== '' && $ttl !== '' && (
                            (function_exists('mb_strtolower') && mb_strtolower($eb, 'UTF-8') === mb_strtolower($ttl, 'UTF-8'))
                            || (!function_exists('mb_strtolower') && strtolower($eb) === strtolower($ttl))
                        );
                        if ($eb !== '' && !$eyebrow_is_title) {
                            $card_market_label = $eb;
                        }
                    }
                    if ($card_market_label !== '' && strpos($card_market_label, '550') === false && strpos($card_market_label, 'м²') === false) {
                        $card_market_label .= ' / 550 м²';
                    }
                    ?>
                    <a class="case-showcase-card case-showcase-large" href="<?php echo esc_url(isset($case['url']) ? (string) $case['url'] : '#'); ?>"<?php echo $card_market_attr; ?>>
                        <img src="<?php echo esc_url(isset($case['image_url']) ? (string) $case['image_url'] : ''); ?>" alt="<?php echo esc_attr(isset($case['title']) ? (string) $case['title'] : ''); ?>">
                        <div>
                            <span><?php echo esc_html($card_market_label); ?></span>
                            <h3><?php echo esc_html(isset($case['title']) ? (string) $case['title'] : ''); ?></h3><p><?php echo esc_html(isset($case['text']) ? (string) $case['text'] : ''); ?></p></div>
                    </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($byIndustry["надзаголовок"] !== '' || $byIndustry["заголовок"] !== '' || $byIndustry["текст"] !== '' || $industry_solution_posts !== []) : ?>
    <section class="section section-dark">
        <div class="container">
            <div class="section-head light">
                <span class="eyebrow"><?=$byIndustry["надзаголовок"];?></span>
                <h2><?=$byIndustry["заголовок"];?></h2>
                <p><?=$byIndustry["текст"];?></p>
            </div>
            <?php if ($industry_solution_posts) : ?>
            <div class="retail-product-grid">
                <?php foreach ($industry_solution_posts as $industry_post) : ?>
                    <?php
                    if (!$industry_post instanceof WP_Post) {
                        continue;
                    }
                    $industry_link = get_permalink($industry_post);
                    if (!is_string($industry_link) || $industry_link === '') {
                        $industry_link = $solutions_catalog_url;
                    }
                    $industry_span = function_exists('led_pro_led_solution_card_eyebrow')
                        ? led_pro_led_solution_card_eyebrow($industry_post)
                        : get_the_title($industry_post);
                    $industry_title = get_the_title($industry_post);
                    $industry_text = function_exists('led_pro_solution_market_card_text')
                        ? led_pro_solution_market_card_text($industry_post)
                        : '';
                    ?>
                    <a href="<?php echo esc_url($industry_link); ?>">
                        <span><?php echo esc_html($industry_span); ?></span>
                        <h3><?php echo esc_html($industry_title); ?></h3>
                        <p><?php echo esc_html($industry_text); ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <section class="request-section">
        <div class="container request-card">
            <div>
                <span class="eyebrow">Похожий проект</span>
                <h2>Хотите реализовать похожее LED решение?</h2>
                <p>Расскажите о площадке и задаче. Подберем релевантные примеры, тип экрана и предварительную конфигурацию.</p>
            </div>
            <?php led_pro_render_request_form(['id' => 'cases', 'button' => 'Получить подбор', 'task_label' => 'Тип проекта', 'tasks' => ['Ритейл', 'Наружная реклама', 'Спорт', 'Бизнес', 'Сцена']]); ?>
        </div>
    </section>
</main>
