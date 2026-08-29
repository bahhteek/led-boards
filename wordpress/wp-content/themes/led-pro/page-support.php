<?php
/**
 * Страница «Сервис» — статическая вёрстка.
 */
$firstSection = get_field('первая_секция');
$firstSectionBtns = $firstSection["кнопки"];
$firstSectionBtn1 = $firstSectionBtns["кнопка_1"];
$firstSectionBtn2 = $firstSectionBtns["кнопка_2"];
$firstSectionRightBlock = $firstSection["блок_справа"];
$service_model = get_field("service_model");
$service_steps = $service_model["этапы"];
$supportCenter = get_field("support_center");
$supportCenterAppeals = $supportCenter["обращения"];
$supportCenterRightItems = $supportCenter["элементы_справа"];
$sla = get_field("sla_и_коммуникация");
$faq = get_field("faq");
get_header();
?>

<main>
    <?php if ($firstSection["надзаголовок"] !== '' || $firstSection["заголовок"] !== '' || $firstSection["текст"] !== '' || $firstSectionBtn1["ссылка"] !== '' || $firstSectionBtn1["текст"] !== '' || $firstSectionBtn2["ссылка"] !== '' || $firstSectionBtn2["текст"] !== '') : ?>
    <section class="product-hero section-dark">
        <div class="container product-hero-grid">
            <div class="product-hero-copy">
                <span class="eyebrow"><?=$firstSection["надзаголовок"]?></span>
                <h1><?=$firstSection["заголовок"]?></h1>
                <p><?=$firstSection["текст"]?></p>
                <?php if ($firstSectionBtn1["ссылка"] !== '' || $firstSectionBtn1["текст"] !== '' || $firstSectionBtn2["ссылка"] !== '' || $firstSectionBtn2["текст"] !== '') : ?>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="<?=$firstSectionBtn1["ссылка"]?>"><?=$firstSectionBtn1["текст"]?></a>
                    <a class="btn btn-secondary" href="<?=$firstSectionBtn2["ссылка"]?>"><?=$firstSectionBtn2["текст"]?></a>
                </div>
                <?php endif; ?>
            </div>
            <?php if ($firstSectionRightBlock) : ?>
            <div class="support-hero-panel">
                <div class="support-pulse">
                    <span></span>
                    <strong>24/7</strong>
                </div>
                <div class="support-hero-stats">
                    <article>
                        <span>Response</span>
                        <strong>до 24 часов</strong>
                        <p>Первичный ответ по сервисному обращению.</p>
                    </article>
                    <article>
                        <span>Cycle</span>
                        <strong>360°</strong>
                        <p>Подбор, проектирование, монтаж и сопровождение.</p>
                    </article>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($service_model["надзаголовок"] !== '' || $service_model["заголовок"] !== '' || $service_model["текст"] !== '' || $service_steps !== []) : ?>
    <section class="section section-muted">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow"><?=$service_model["надзаголовок"]?>Service model</span>
                <h2><?=$service_model["заголовок"]?></h2>
                <p><?=$service_model["текст"]?></p>
            </div>
            <?php if ($service_steps) : ?>
            <div class="support-step-grid">
                <?php
                $service_steps = is_array($service_steps ?? null) ? $service_steps : [];
                foreach ($service_steps as $idx => $item) :
                    $item = is_array($item) ? $item : [];
                    $numRaw = $item['номер'] ?? null;
                    $stepNum = '';
                    if (is_string($numRaw) && trim($numRaw) !== '') {
                        $t = trim($numRaw);
                        $stepNum = is_numeric($t) ? sprintf('%02d', (int) $t) : $t;
                    } elseif (is_numeric($numRaw)) {
                        $stepNum = sprintf('%02d', (int) $numRaw);
                    } else {
                        $stepNum = sprintf('%02d', (int) $idx + 1);
                    }
                    ?>
                    <article>
                        <span><?php echo esc_html($stepNum); ?></span>
                        <h3><?php echo esc_html($item['заголовок'] ?? ''); ?></h3>
                        <p><?php echo esc_html($item['текст'] ?? ''); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>  
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($supportCenter["надзаголовок"] !== '' || $supportCenter["заголовок"] !== '' || $supportCenter["текст"] !== '' || $supportCenterAppeals !== []) : ?>
    <section class="section" id="support-services">
        <div class="container detail-layout">
            <?php if ($supportCenter["надзаголовок"] !== '' || $supportCenter["заголовок"] !== '' || $supportCenter["текст"] !== '' || $supportCenterAppeals !== []) : ?>
            <aside class="detail-aside">
                <span class="eyebrow"><?=$supportCenter["надзаголовок"]?></span>
                <h2><?=$supportCenter["заголовок"]?></h2>
                <p><?=$supportCenter["текст"]?></p>
                <ul class="simple-list">
                    <?php foreach ($supportCenterAppeals as $item) : ?>
                        <li><?=$item["обращение"]?></li>
                    <?php endforeach; ?>
                </ul>
            </aside>
            <?php endif; ?>
            <?php if ($supportCenterRightItems) : ?>
            <div class="support-service-grid">
                <?php foreach ($supportCenterRightItems as $item) : ?>
                    <article>
                        <span><?=$item["надзаголовок"]?></span>
                        <h3><?=$item["заголовок"]?></h3>
                        <p><?=$item["текст"]?></p>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($sla["надзаголовок"] !== '' || $sla["заголовок"] !== '' || $sla["текст"] !== '' || $sla["этапы"]) : ?>
    <section class="section section-dark">
        <div class="container">
            <div class="section-head light">
                <span class="eyebrow"><?=$sla["надзаголовок"]?></span>
                <h2><?=$sla["заголовок"]?></h2>
                <p><?=$sla["текст"]?></p>
            </div>
            <?php if ($sla["этапы"]) : ?>
            <div class="support-route">
                <?php
                $sla_steps = is_array($sla['этапы'] ?? null) ? $sla['этапы'] : [];
                foreach ($sla_steps as $idx => $item) :
                    $item = is_array($item) ? $item : [];
                    $numRaw = $item['номер'] ?? null;
                    $stepNum = '';
                    if (is_string($numRaw) && trim($numRaw) !== '') {
                        $t = trim($numRaw);
                        $stepNum = is_numeric($t) ? sprintf('%02d', (int) $t) : $t;
                    } elseif (is_numeric($numRaw)) {
                        $stepNum = sprintf('%02d', (int) $numRaw);
                    } else {
                        $stepNum = sprintf('%02d', (int) $idx + 1);
                    }
                    ?>
                    <article>
                        <span><?php echo esc_html($stepNum); ?></span>
                        <h3><?php echo esc_html($item['заголовок'] ?? ''); ?></h3>
                        <p><?php echo esc_html($item['текст'] ?? ''); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <?php if ($faq["надзаголовок"] !== '' || $faq["заголовок"] !== '' || $faq["текст"] !== '' || $faq["вопросы"]) : ?>
    <section class="section section-muted">
        <div class="container faq-layout">
            <div class="section-copy">
                <span class="eyebrow"><?=$faq["надзаголовок"]?></span>
                <h2><?=$faq["заголовок"]?></h2>
                <p><?=$faq["текст"]?></p>
            </div>
            <?php if ($faq["вопросы"]) : ?>
            <div class="faq-list">
                <?php
                $faq_items = is_array($faq['вопросы'] ?? null) ? $faq['вопросы'] : [];
                foreach ($faq_items as $faq_idx => $item) :
                    $item = is_array($item) ? $item : [];
                    ?>
                    <details<?php echo $faq_idx === 0 ? ' open' : ''; ?>>
                        <summary><?php echo esc_html($item['вопрос'] ?? ''); ?></summary>
                        <p><?php echo esc_html($item['ответ'] ?? ''); ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
    <section class="request-section" id="support-request">
        <div class="container request-card">
            <div>
                <span class="eyebrow">Сервисная консультация</span>
                <h2>Нужна помощь с проектом или обслуживанием?</h2>
                <p>Опишите задачу: подбор, монтаж, настройка, гарантия или сервис. Специалист подскажет дальнейшие шаги.</p>
            </div>
            <?php
            led_pro_render_request_form([
                'id' => 'support',
                'button' => __('Получить консультацию', 'led-pro'),
                'task_label' => __('Вопрос', 'led-pro'),
                'tasks' => [
                    __('Подбор', 'led-pro'),
                    __('Проектирование', 'led-pro'),
                    __('Монтаж', 'led-pro'),
                    __('Сервис', 'led-pro'),
                    __('Гарантия', 'led-pro'),
                ],
            ]);
            ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
