<?php
/**
 * Contacts page.
 */

get_header();

$page_id = (int) get_queried_object_id();
if ($page_id <= 0) {
    $page_id = (int) get_the_ID();
}

$acf_str = static function (string $key) use ($page_id): string {
    if (!function_exists('get_field') || $page_id <= 0) {
        return '';
    }
    $v = get_field($key, $page_id);

    return is_string($v) ? trim($v) : '';
};

$acf_group = static function (string $key) use ($page_id): array {
    if (!function_exists('get_field') || $page_id <= 0) {
        return [];
    }
    $v = get_field($key, $page_id);

    return is_array($v) ? $v : [];
};

$acf_rows = static function (string $key) use ($page_id): array {
    if (!function_exists('get_field') || $page_id <= 0) {
        return [];
    }
    $v = get_field($key, $page_id);

    return is_array($v) ? $v : [];
};

$form = $acf_group('форма');
$form_intro = [
    'intro_eyebrow' => isset($form['надзаголовок']) && is_string($form['надзаголовок']) ? trim($form['надзаголовок']) : '',
    'intro_title' => isset($form['заголовок']) && is_string($form['заголовок']) ? trim($form['заголовок']) : '',
    'intro_text' => isset($form['текст']) && is_string($form['текст']) ? trim($form['текст']) : '',
];
$form_button_raw = isset($form['текст_кнопки']) && is_string($form['текст_кнопки']) ? trim($form['текст_кнопки']) : '';
$form_button = $form_button_raw !== '' ? $form_button_raw : __('Отправить заявку', 'led-pro');

$hero_eyebrow = $acf_str('надзаголовок-первой-секции');
$hero_title = $acf_str('заголовок-первой-секции');
$hero_text = $acf_str('текст-первой-секции');

$btns = $acf_group('кнопки-первой-секции');
$btn1_text = isset($btns['текст-первой-кнопки']) && is_string($btns['текст-первой-кнопки']) ? trim($btns['текст-первой-кнопки']) : '';
$btn1_url = isset($btns['ссылка-первой-кнопки']) && is_string($btns['ссылка-первой-кнопки']) ? trim($btns['ссылка-первой-кнопки']) : '';
$btn2_text = isset($btns['текст-второй-кнопки']) && is_string($btns['текст-второй-кнопки']) ? trim($btns['текст-второй-кнопки']) : '';
$btn2_url = isset($btns['ссылка-второй-кнопки']) && is_string($btns['ссылка-второй-кнопки']) ? trim($btns['ссылка-второй-кнопки']) : '';

$right = $acf_group('блок-справа-первой-секции');
$right_label = isset($right['надзаголовок']) && is_string($right['надзаголовок']) ? trim($right['надзаголовок']) : '';
$right_phone = isset($right['телефон']) && is_string($right['телефон']) ? trim($right['телефон']) : '';
$right_mail = isset($right['почта']) && is_string($right['почта']) ? trim($right['почта']) : '';
$right_text = isset($right['текст']) && is_string($right['текст']) ? trim($right['текст']) : '';

$etapy_raw = $acf_rows('этапы');
$etapy_prepared = [];
foreach ($etapy_raw as $block) {
    if (!is_array($block)) {
        continue;
    }
    $card_eyebrow = isset($block['надзаголовок']) && is_string($block['надзаголовок']) ? trim($block['надзаголовок']) : '';
    $card_title = isset($block['заголовок']) && is_string($block['заголовок']) ? trim($block['заголовок']) : '';
    $card_text = isset($block['текст']) && is_string($block['текст']) ? trim($block['текст']) : '';
    $btn_inner = isset($block['кнопка']) && is_array($block['кнопка']) ? $block['кнопка'] : [];
    $link_url = isset($btn_inner['ссылка']) && is_string($btn_inner['ссылка']) ? trim($btn_inner['ссылка']) : '';
    $link_text = isset($btn_inner['текст']) && is_string($btn_inner['текст']) ? trim($btn_inner['текст']) : '';
    if ($card_eyebrow === '' && $card_title === '' && $card_text === '' && ($link_url === '' || $link_text === '')) {
        continue;
    }
    $etapy_prepared[] = [
        'eyebrow' => $card_eyebrow,
        'title' => $card_title,
        'text' => $card_text,
        'link_url' => $link_url,
        'link_text' => $link_text,
    ];
}

$form_eyebrow = $acf_str('надзаголовок-сеции-с-формой');
$form_section_title = $acf_str('заголовок-сеции-с-формой');
$prep_lines = [];
foreach ($acf_rows('что_подготовить') as $prep_row) {
    if (!is_array($prep_row)) {
        continue;
    }
    $line = isset($prep_row['текст']) && is_string($prep_row['текст']) ? trim($prep_row['текст']) : '';
    if ($line !== '') {
        $prep_lines[] = $line;
    }
}

$route_head_eyebrow = $acf_str('надзаголовок-маршрут-обращения');
$route_head_title = $acf_str('заголовок-маршрут-обращения');
$route_prepared = [];
foreach ($acf_rows('этапы-маршрут-обращения') as $block) {
    if (!is_array($block)) {
        continue;
    }
    $step_title = isset($block['заголовок']) && is_string($block['заголовок']) ? trim($block['заголовок']) : '';
    $step_text = isset($block['текст']) && is_string($block['текст']) ? trim($block['текст']) : '';
    if ($step_title === '' && $step_text === '') {
        continue;
    }
    $route_prepared[] = ['title' => $step_title, 'text' => $step_text];
}
?>
<main>
    <section class="product-hero section-dark">
        <div class="container product-hero-grid">
            <div class="product-hero-copy">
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
            </div>
            <?php if ($right_label !== '' || $right_phone !== '' || $right_mail !== '' || $right_text !== '') : ?>
                <div class="contact-hero-card">
                    <?php if ($right_label !== '') : ?>
                        <span><?php echo esc_html($right_label); ?></span>
                    <?php endif; ?>
                    <?php if ($right_phone !== '') : ?>
                        <a href="tel:<?php echo esc_attr(preg_replace('/[^\d+]/', '', $right_phone)); ?>"><?php echo esc_html($right_phone); ?></a>
                    <?php endif; ?>
                    <?php if ($right_mail !== '') : ?>
                        <a href="mailto:<?php echo esc_attr($right_mail); ?>"><?php echo esc_html($right_mail); ?></a>
                    <?php endif; ?>
                    <?php if ($right_text !== '') : ?>
                        <p><?php echo esc_html($right_text); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php if ($etapy_prepared !== []) : ?>
        <section class="section section-muted">
            <div class="container">
                <div class="contact-card-grid">
                    <?php foreach ($etapy_prepared as $card) : ?>
                        <article>
                            <?php if ($card['eyebrow'] !== '') : ?>
                                <span><?php echo esc_html($card['eyebrow']); ?></span>
                            <?php endif; ?>
                            <?php if ($card['title'] !== '') : ?>
                                <h3><?php echo esc_html($card['title']); ?></h3>
                            <?php endif; ?>
                            <?php if ($card['text'] !== '') : ?>
                                <p><?php echo esc_html($card['text']); ?></p>
                            <?php endif; ?>
                            <?php if ($card['link_url'] !== '' && $card['link_text'] !== '') : ?>
                                <a href="<?php echo esc_url($card['link_url']); ?>"><?php echo esc_html($card['link_text']); ?></a>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="section" id="contact-form">
        <div class="container contact-layout">
            <?php if ($form_eyebrow !== '' || $form_section_title !== '' || $prep_lines !== []) : ?>
                <div class="contact-info-panel">
                    <?php if ($form_eyebrow !== '') : ?>
                        <span class="eyebrow"><?php echo esc_html($form_eyebrow); ?></span>
                    <?php endif; ?>
                    <?php if ($form_section_title !== '') : ?>
                        <h2><?php echo esc_html($form_section_title); ?></h2>
                    <?php endif; ?>
                    <?php if ($prep_lines !== []) : ?>
                        <ul class="simple-list">
                            <?php foreach ($prep_lines as $line) : ?>
                                <li><?php echo esc_html($line); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <?php
            led_pro_render_request_form(array_merge(
                [
                    'id' => 'contacts',
                    'button' => $form_button,
                    'email' => true,
                    'message' => true,
                    'class' => 'contact-form',
                    'task_label' => __('Задача', 'led-pro'),
                    'tasks' => [
                        __('Уличный экран', 'led-pro'),
                        __('Интерьерный экран', 'led-pro'),
                        __('Экран для сцены', 'led-pro'),
                        __('Micro LED / All-in-One', 'led-pro'),
                        __('Сервисный вопрос', 'led-pro'),
                        __('Нужна консультация', 'led-pro'),
                    ],
                ],
                $form_intro
            ));
            ?>
        </div>
    </section>

    <?php if ($route_head_eyebrow !== '' || $route_head_title !== '' || $route_prepared !== []) : ?>
        <section class="section section-dark">
            <div class="container">
                <?php if ($route_head_eyebrow !== '' || $route_head_title !== '') : ?>
                    <div class="section-head light">
                        <?php if ($route_head_eyebrow !== '') : ?>
                            <span class="eyebrow"><?php echo esc_html($route_head_eyebrow); ?></span>
                        <?php endif; ?>
                        <?php if ($route_head_title !== '') : ?>
                            <h2><?php echo esc_html($route_head_title); ?></h2>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if ($route_prepared !== []) : ?>
                    <div class="support-route">
                        <?php foreach ($route_prepared as $route_index => $step) : ?>
                            <article>
                                <span><?php echo esc_html(sprintf('%02d', $route_index + 1)); ?></span>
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
</main>
<?php get_footer(); ?>
