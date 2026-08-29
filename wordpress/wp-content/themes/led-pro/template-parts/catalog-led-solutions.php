<?php
/**
 * Общий блок «Отрасли»: архив led_solution и страница с шаблоном каталога решений.
 */

$acf_text = static function ($value): string {
    if (is_string($value)) {
        return trim($value);
    }
    if (is_numeric($value)) {
        return trim((string) $value);
    }

    return '';
};

$catalog_page_id = function_exists('led_pro_led_solution_catalog_page_id') ? (int) led_pro_led_solution_catalog_page_id() : 0;

$firstSectionRaw = ($catalog_page_id > 0 && function_exists('get_field')) ? get_field('первая_секция', $catalog_page_id) : null;
$firstSection = is_array($firstSectionRaw) ? $firstSectionRaw : [];
$btnsRaw = $firstSection['кнопки'] ?? null;
$firstSectionBtns = is_array($btnsRaw) ? $btnsRaw : [];

$selectionLogicRaw = ($catalog_page_id > 0 && function_exists('get_field')) ? get_field('логика_подбора', $catalog_page_id) : null;
$selectionLogic = is_array($selectionLogicRaw) ? $selectionLogicRaw : [];
$selectionStepsRaw = $selectionLogic['этапы'] ?? null;
$selectionSteps = is_array($selectionStepsRaw) ? $selectionStepsRaw : [];

$industryRaw = ($catalog_page_id > 0 && function_exists('get_field')) ? get_field('решения_по_отраслям', $catalog_page_id) : null;
$industrySolutions = is_array($industryRaw) ? $industryRaw : [];

$approachRaw = ($catalog_page_id > 0 && function_exists('get_field')) ? get_field('подход', $catalog_page_id) : null;
$approach = is_array($approachRaw) ? $approachRaw : [];
$approachStepsRaw = $approach['этапы'] ?? null;
$approachSteps = is_array($approachStepsRaw) ? $approachStepsRaw : [];

$selectionStepsFilled = array_values(array_filter(
    $selectionSteps,
    static function ($step) use ($acf_text) {
        if (!is_array($step)) {
            return false;
        }

        return $acf_text($step['заголовок'] ?? null) !== '' || $acf_text($step['текст'] ?? null) !== '';
    }
));
$approachStepsFilled = array_values(array_filter(
    $approachSteps,
    static function ($step) use ($acf_text) {
        if (!is_array($step)) {
            return false;
        }

        return $acf_text($step['заголовок'] ?? null) !== '' || $acf_text($step['текст'] ?? null) !== '';
    }
));

$solution_query = led_pro_get_posts('led_solution', -1);
$solution_posts = is_array($solution_query->posts ?? null) ? $solution_query->posts : [];
$heroEyebrowDefault = 'Markets';
$heroTitleDefault = 'LED решения под отрасли и сценарии';
$heroTextDefault = 'Страница повторяет подход Absen: клиент выбирает сферу применения — наружная реклама, ритейл, спорт, сцена, бизнес или образование — а затем получает подходящие типы экранов, кейсы и следующий шаг по расчету.';

$heroEyebrow = $acf_text($firstSection['надзаголовок'] ?? null);
$heroTitle = $acf_text($firstSection['заголовок'] ?? null);
$heroText = $acf_text($firstSection['текст'] ?? null);
if ($heroEyebrow === '') {
    $heroEyebrow = $heroEyebrowDefault;
}
if ($heroTitle === '') {
    $heroTitle = $heroTitleDefault;
}
if ($heroText === '') {
    $heroText = $heroTextDefault;
}

$btnPrimary = is_array($firstSectionBtns['кнопка_1'] ?? null) ? $firstSectionBtns['кнопка_1'] : [];
$btnSecondary = is_array($firstSectionBtns['кнопка_2'] ?? null) ? $firstSectionBtns['кнопка_2'] : [];
$btn1Href = $acf_text($btnPrimary['ссылка'] ?? null);
$btn1Label = $acf_text($btnPrimary['текст'] ?? null);
$btn2Href = $acf_text($btnSecondary['ссылка'] ?? null);
$btn2Label = $acf_text($btnSecondary['текст'] ?? null);
$hasHeroButtons = ($btn1Href !== '' && $btn1Label !== '') || ($btn2Href !== '' && $btn2Label !== '');

$selectionEyebrow = $acf_text($selectionLogic['надзаголовок'] ?? null);
$selectionTitle = $acf_text($selectionLogic['заголовок'] ?? null);
$selectionText = $acf_text($selectionLogic['текст'] ?? null);
$hasSelectionHead = $selectionEyebrow !== '' || $selectionTitle !== '' || $selectionText !== '';
$hasSelectionSection = $hasSelectionHead || $selectionStepsFilled !== [];

$industryEyebrow = $acf_text($industrySolutions['надзаголовок'] ?? null);
$industryTitle = $acf_text($industrySolutions['заголовок'] ?? null);
$industryText = $acf_text($industrySolutions['текст'] ?? null);
$hasIndustryHead = $industryEyebrow !== '' || $industryTitle !== '' || $industryText !== '';

$approachEyebrow = $acf_text($approach['надзаголовок'] ?? null);
$approachTitle = $acf_text($approach['заголовок'] ?? null);
$approachText = $acf_text($approach['текст'] ?? null);
$hasApproachAside = $approachEyebrow !== '' || $approachTitle !== '' || $approachText !== '';
$hasApproachSection = $hasApproachAside || $approachStepsFilled !== [];

$defaultHeroThumb = 'https://www.usabsen.com/wp-content/uploads/2024/12/retail-600x600jpg-retail-600x600jpg.jpg';
?>

<main>
    <?php if ($heroEyebrow !== '' || $heroTitle !== '' || $heroText !== '' || $hasHeroButtons) : ?>
    <section class="product-hero section-dark">
        <div class="container product-hero-grid">
            <div class="product-hero-copy">
                <?php if ($heroEyebrow !== '') : ?>
                    <span class="eyebrow"><?php echo esc_html($heroEyebrow); ?></span>
                <?php endif; ?>
                <?php if ($heroTitle !== '') : ?>
                    <h1><?php echo esc_html($heroTitle); ?></h1>
                <?php endif; ?>
                <?php if ($heroText !== '') : ?>
                    <p><?php echo esc_html($heroText); ?></p>
                <?php endif; ?>
                <?php if ($hasHeroButtons) : ?>
                <div class="hero-actions">
                    <?php if ($btn1Href !== '' && $btn1Label !== '') : ?>
                    <a class="btn btn-primary" href="<?php echo esc_url($btn1Href); ?>"><?php echo esc_html($btn1Label); ?></a>
                    <?php endif; ?>
                    <?php if ($btn2Href !== '' && $btn2Label !== '') : ?>
                    <a class="btn btn-secondary" href="<?php echo esc_url($btn2Href); ?>"><?php echo esc_html($btn2Label); ?></a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="markets-hero-visual" aria-label="LED решения по отраслям">
                <?php if ($solution_posts !== []) : ?>
                    <?php foreach (array_slice($solution_posts, 0, 3) as $index => $solution_post) : ?>
                        <?php
                        if (!$solution_post instanceof WP_Post) {
                            continue;
                        }
                        $hero_pid = (int) $solution_post->ID;
                        $image = function_exists('led_pro_solution_market_card_image_url') ? led_pro_solution_market_card_image_url($hero_pid) : '';
                        if ($image === '') {
                            $image = led_pro_image_url((int) led_pro_meta('hero_image_id', 0, $hero_pid), led_pro_meta('hero_image_url', $defaultHeroThumb, $hero_pid));
                        }
                        $marketLine = (string) led_pro_meta('hero_eyebrow', led_pro_badge_terms($hero_pid, 'led_market'), $hero_pid);
                        ?>
                        <div class="markets-visual-card <?php echo $index === 0 ? 'markets-visual-main' : ''; ?>">
                            <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr(get_the_title($solution_post)); ?>">
                            <?php if ($marketLine !== '') : ?>
                                <span><?php echo esc_html($marketLine); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <div class="markets-visual-card markets-visual-main"><img src="https://www.usabsen.com/wp-content/uploads/2024/12/dooh-new-600x600-dooh-new-600x600-1.jpg" alt="LED экран для наружной рекламы"><span>DOOH</span></div>
                    <div class="markets-visual-card"><img src="https://www.usabsen.com/wp-content/uploads/2024/12/retail-600x600jpg-retail-600x600jpg.jpg" alt="LED экран для ритейла"><span>Retail</span></div>
                    <div class="markets-visual-card"><img src="https://www.usabsen.com/wp-content/uploads/2024/12/sports-600x600-sports-600x600-1.jpg" alt="LED экран для спорта"><span>Sports</span></div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($hasSelectionSection) : ?>
    <section class="section section-muted" id="solution-flow">
        <div class="container">
            <?php if ($hasSelectionHead) : ?>
            <div class="section-head">
                <?php if ($selectionEyebrow !== '') : ?>
                    <span class="eyebrow"><?php echo esc_html($selectionEyebrow); ?></span>
                <?php endif; ?>
                <?php if ($selectionTitle !== '') : ?>
                    <h2><?php echo esc_html($selectionTitle); ?></h2>
                <?php endif; ?>
                <?php if ($selectionText !== '') : ?>
                    <p><?php echo esc_html($selectionText); ?></p>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <?php if ($selectionStepsFilled !== []) : ?>
            <div class="solution-flow">
                <?php foreach ($selectionStepsFilled as $stepIndex => $step) : ?>
                    <?php
                    $stepTitle = $acf_text($step['заголовок'] ?? null);
                    $stepText = $acf_text($step['текст'] ?? null);
                    ?>
                    <article>
                        <span><?php echo esc_html(sprintf('%02d', (int) $stepIndex + 1)); ?></span>
                        <?php if ($stepTitle !== '') : ?>
                            <h3><?php echo esc_html($stepTitle); ?></h3>
                        <?php endif; ?>
                        <?php if ($stepText !== '') : ?>
                            <p><?php echo esc_html($stepText); ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($hasIndustryHead || $solution_posts !== []) : ?>
    <section class="section" id="markets-list">
        <div class="container">
            <?php if ($hasIndustryHead) : ?>
            <div class="section-head">
                <?php if ($industryEyebrow !== '') : ?>
                    <span class="eyebrow"><?php echo esc_html($industryEyebrow); ?></span>
                <?php endif; ?>
                <?php if ($industryTitle !== '') : ?>
                    <h2><?php echo esc_html($industryTitle); ?></h2>
                <?php endif; ?>
                <?php if ($industryText !== '') : ?>
                    <p><?php echo esc_html($industryText); ?></p>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <div class="market-showcase-grid">
                <?php if ($solution_posts !== []) : ?>
                    <?php foreach ($solution_posts as $index => $solution_post) : ?>
                        <?php
                        if (!$solution_post instanceof WP_Post) {
                            continue;
                        }
                        $showcase_pid = (int) $solution_post->ID;
                        $image = function_exists('led_pro_solution_market_card_image_url') ? led_pro_solution_market_card_image_url($showcase_pid) : '';
                        if ($image === '') {
                            $image = led_pro_image_url((int) led_pro_meta('hero_image_id', 0, $showcase_pid), led_pro_meta('hero_image_url', $defaultHeroThumb, $showcase_pid));
                        }
                        $marketLabel = (string) led_pro_meta('hero_eyebrow', led_pro_badge_terms($showcase_pid, 'led_market'), $showcase_pid);
                        $cardText = '';
                        if ($showcase_pid > 0 && function_exists('get_field')) {
                            $acfCardText = get_field('текст_в_карточке', $showcase_pid);
                            if (is_string($acfCardText) && trim($acfCardText) !== '') {
                                $cardText = trim($acfCardText);
                            }
                        }
                        if ($cardText === '') {
                            $cardText = get_the_excerpt($solution_post);
                            if (!is_string($cardText)) {
                                $cardText = '';
                            } else {
                                $cardText = trim($cardText);
                            }
                        }
                        $permalink = get_permalink($solution_post);
                        if (!is_string($permalink) || $permalink === '') {
                            continue;
                        }
                        ?>
                        <a class="market-showcase-card <?php echo $index === 0 || led_pro_meta('featured', '', $showcase_pid) ? 'market-showcase-large' : ''; ?>" href="<?php echo esc_url($permalink); ?>">
                            <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr(get_the_title($solution_post)); ?>">
                            <div>
                                <?php if ($marketLabel !== '') : ?>
                                    <span><?php echo esc_html($marketLabel); ?></span>
                                <?php endif; ?>
                                <h3><?php echo esc_html(get_the_title($solution_post)); ?></h3>
                                <?php if ($cardText !== '') : ?>
                                    <p><?php echo esc_html($cardText); ?></p>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($hasApproachSection) : ?>
    <section class="section section-dark">
        <div class="container detail-layout">
            <?php if ($hasApproachAside) : ?>
            <aside class="detail-aside">
                <?php if ($approachEyebrow !== '') : ?>
                    <span class="eyebrow"><?php echo esc_html($approachEyebrow); ?></span>
                <?php endif; ?>
                <?php if ($approachTitle !== '') : ?>
                    <h2><?php echo esc_html($approachTitle); ?></h2>
                <?php endif; ?>
                <?php if ($approachText !== '') : ?>
                    <p><?php echo esc_html($approachText); ?></p>
                <?php endif; ?>
            </aside>
            <?php endif; ?>
            <?php if ($approachStepsFilled !== []) : ?>
            <div class="solution-insight-grid">
                <?php foreach ($approachStepsFilled as $stepIndex => $step) : ?>
                    <?php
                    $stepTitle = $acf_text($step['заголовок'] ?? null);
                    $stepText = $acf_text($step['текст'] ?? null);
                    ?>
                    <article>
                        <strong><?php echo esc_html(sprintf('%02d', (int) $stepIndex + 1)); ?></strong>
                        <?php if ($stepTitle !== '') : ?>
                            <h3><?php echo esc_html($stepTitle); ?></h3>
                        <?php endif; ?>
                        <?php if ($stepText !== '') : ?>
                            <p><?php echo esc_html($stepText); ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

    <section class="request-section">
        <div class="container request-card">
            <div><span class="eyebrow">Подбор по отрасли</span><h2>Не знаете, какое решение подойдет?</h2><p>Опишите отрасль и задачу. Мы предложим подходящие типы LED экранов, сценарии применения и следующий шаг по расчету.</p></div>
            <?php led_pro_render_request_form(['id' => 'solutions', 'button' => 'Получить консультацию', 'task_label' => 'Отрасль', 'tasks' => ['Ритейл и ТРЦ', 'Наружная реклама', 'Спорт', 'Бизнес', 'Сцена и прокат']]); ?>
        </div>
    </section>
</main>
