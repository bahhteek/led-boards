<?php
/**
 * Страница «О нас» — поля ACF с безопасным доступом и экранированием.
 *
 * Template Name: О нас — LED Pro
 */

$page_id = (int) get_queried_object_id();
if ($page_id <= 0) {
    $page_id = (int) get_the_ID();
}

$gf = static function (string $key) use ($page_id) {
    if (!function_exists('get_field') || $page_id <= 0) {
        return null;
    }

    return get_field($key, $page_id);
};

$s = static function ($v): string {
    if ($v === null || $v === false) {
        return '';
    }
    if (is_string($v)) {
        return trim($v);
    }
    if (is_numeric($v)) {
        return (string) $v;
    }

    return '';
};

$a = static function ($v): array {
    return is_array($v) ? $v : [];
};

$pick_link = static function (array $from, string $key) use ($s): string {
    $raw = $from[$key] ?? null;
    if (is_string($raw)) {
        return $s($raw);
    }
    if (is_array($raw) && isset($raw['url']) && is_string($raw['url'])) {
        return $s($raw['url']);
    }

    return '';
};

$firstSection = $a($gf('первая_секция'));
$firstBtns = $a($firstSection['кнопки'] ?? []);
$firstBtn1 = $a($firstBtns['кнопка_1'] ?? []);
$firstBtn2 = $a($firstBtns['кнопка_2'] ?? []);
$firstRight = $a($firstSection['блок_справа'] ?? []);
$imgRaw = $firstRight['картинка'] ?? null;
$firstImage = is_array($imgRaw) ? $imgRaw : [];
$keyInformation = $a($firstSection['ключевая_информация'] ?? []);

$b1Text = $s($firstBtn1['текст'] ?? '');
$b1Url = $pick_link($firstBtn1, 'ссылка');
$b2Text = $s($firstBtn2['текст'] ?? '');
$b2Url = $pick_link($firstBtn2, 'ссылка');

$approach = $a($gf('подход'));
$approachSteps = $a($approach['этапы'] ?? []);

$competencies = $a($gf('компетенции'));
$competencyItems = $a($competencies['компетенции'] ?? []);

$process = $a($gf('процесс'));
$processSteps = $a($process['этапы'] ?? []);

$imgUrl = $s($firstImage['url'] ?? '');
if ($imgUrl === '' && isset($firstImage['ID']) && is_numeric($firstImage['ID'])) {
    $att = wp_get_attachment_image_url((int) $firstImage['ID'], 'large');
    $imgUrl = is_string($att) ? $att : '';
}
if ($imgUrl === '' && is_numeric($imgRaw)) {
    $att = wp_get_attachment_image_url((int) $imgRaw, 'large');
    $imgUrl = is_string($att) ? $att : '';
}
$imgAlt = $s($firstImage['alt'] ?? '');
if ($imgAlt === '' && isset($firstImage['title']) && is_string($firstImage['title'])) {
    $imgAlt = trim($firstImage['title']);
}

$heroEyebrow = $s($firstSection['надзаголовок'] ?? '');
$heroTitle = $s($firstSection['заголовок'] ?? '');
$heroText = $s($firstSection['текст'] ?? '');
$cardLabel = $s($firstRight['надзаголовок'] ?? '');
$cardTitle = $s($firstRight['заголовок'] ?? '');

$hasHeroCopy = $heroEyebrow !== '' || $heroTitle !== '' || $heroText !== ''
    || ($b1Text !== '' && $b1Url !== '')
    || ($b2Text !== '' && $b2Url !== '');
$hasHeroVisual = $imgUrl !== '' || $cardLabel !== '' || $cardTitle !== '';

$cleanRepeater = static function (array $rows): array {
    $out = [];
    foreach ($rows as $row) {
        if (is_array($row)) {
            $out[] = $row;
        }
    }

    return $out;
};

$keyInformation = $cleanRepeater($keyInformation);
$approachSteps = $cleanRepeater($approachSteps);
$competencyItems = $cleanRepeater($competencyItems);
$processSteps = $cleanRepeater($processSteps);

$row_has = static function (array $item, array $keys) use ($s): bool {
    foreach ($keys as $k) {
        if ($s($item[$k] ?? '') !== '') {
            return true;
        }
    }

    return false;
};

$keyInformation = array_values(array_filter($keyInformation, static function (array $item) use ($row_has): bool {
    return $row_has($item, ['заголовок', 'подзаголовок', 'текст']);
}));
$approachSteps = array_values(array_filter($approachSteps, static function (array $item) use ($row_has): bool {
    return $row_has($item, ['номер', 'заголовок', 'текст']);
}));
$competencyItems = array_values(array_filter($competencyItems, static function (array $item) use ($row_has, $pick_link): bool {
    if ($row_has($item, ['надзаголовок', 'заголовок', 'текст'])) {
        return true;
    }

    return $pick_link($item, 'ссылка') !== '';
}));
$processSteps = array_values(array_filter($processSteps, static function (array $item) use ($row_has): bool {
    return $row_has($item, ['номер', 'заголовок', 'текст']);
}));

$hasHero = $hasHeroCopy || $hasHeroVisual;

get_header();
?>

<main>
    <?php if ($hasHero) : ?>
    <section class="product-hero section-dark">
        <div class="container product-hero-grid">
            <?php if ($hasHeroCopy) : ?>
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
                    <?php if (($b1Text !== '' && $b1Url !== '') || ($b2Text !== '' && $b2Url !== '')) : ?>
                        <div class="hero-actions">
                            <?php if ($b1Text !== '' && $b1Url !== '') : ?>
                                <a class="btn btn-primary" href="<?php echo esc_url($b1Url); ?>"><?php echo esc_html($b1Text); ?></a>
                            <?php endif; ?>
                            <?php if ($b2Text !== '' && $b2Url !== '') : ?>
                                <a class="btn btn-secondary" href="<?php echo esc_url($b2Url); ?>"><?php echo esc_html($b2Text); ?></a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <?php if ($hasHeroVisual) : ?>
                <div class="about-hero-visual">
                    <?php if ($imgUrl !== '') : ?>
                        <img src="<?php echo esc_url($imgUrl); ?>" alt="<?php echo esc_attr($imgAlt !== '' ? $imgAlt : $heroTitle); ?>" loading="lazy" decoding="async">
                    <?php endif; ?>
                    <?php if ($cardLabel !== '' || $cardTitle !== '') : ?>
                        <div class="about-hero-card">
                            <?php if ($cardLabel !== '') : ?>
                                <span><?php echo esc_html($cardLabel); ?></span>
                            <?php endif; ?>
                            <?php if ($cardTitle !== '') : ?>
                                <strong><?php echo esc_html($cardTitle); ?></strong>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($keyInformation !== []) : ?>
        <section class="section section-muted">
            <div class="container">
                <div class="about-stats-grid">
                    <?php foreach ($keyInformation as $item) : ?>
                        <?php
                        $ik0 = $s($item['заголовок'] ?? '');
                        $ik1 = $s($item['подзаголовок'] ?? '');
                        $ik2 = $s($item['текст'] ?? '');
                        if ($ik0 === '' && $ik1 === '' && $ik2 === '') {
                            continue;
                        }
                        ?>
                        <article>
                            <?php if ($ik0 !== '') : ?>
                                <span><?php echo esc_html($ik0); ?></span>
                            <?php endif; ?>
                            <?php if ($ik1 !== '') : ?>
                                <h3><?php echo esc_html($ik1); ?></h3>
                            <?php endif; ?>
                            <?php if ($ik2 !== '') : ?>
                                <p><?php echo esc_html($ik2); ?></p>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php
    $apEyebrow = $s($approach['надзаголовок'] ?? '');
    $apTitle = $s($approach['заголовок'] ?? '');
    $apText = $s($approach['текст'] ?? '');
    $hasAside = $apEyebrow !== '' || $apTitle !== '' || $apText !== '';
    $hasApproach = $hasAside || $approachSteps !== [];
    ?>
    <?php if ($hasApproach) : ?>
        <section class="section" id="about-approach">
            <div class="container detail-layout">
                <?php if ($hasAside) : ?>
                    <aside class="detail-aside">
                        <?php if ($apEyebrow !== '') : ?>
                            <span class="eyebrow"><?php echo esc_html($apEyebrow); ?></span>
                        <?php endif; ?>
                        <?php if ($apTitle !== '') : ?>
                            <h2><?php echo esc_html($apTitle); ?></h2>
                        <?php endif; ?>
                        <?php if ($apText !== '') : ?>
                            <p><?php echo esc_html($apText); ?></p>
                        <?php endif; ?>
                    </aside>
                <?php endif; ?>
                <?php if ($approachSteps !== []) : ?>
                    <div class="about-principles-grid">
                        <?php foreach ($approachSteps as $idx => $item) : ?>
                            <?php
                            $numRaw = $item['номер'] ?? null;
                            $num = $s(is_string($numRaw) ? $numRaw : '');
                            if ($num === '' && is_numeric($numRaw)) {
                                $num = sprintf('%02d', (int) $numRaw);
                            }
                            if ($num === '') {
                                $num = sprintf('%02d', $idx + 1);
                            }
                            $it = $s($item['заголовок'] ?? '');
                            $ix = $s($item['текст'] ?? '');
                            if ($it === '' && $ix === '') {
                                continue;
                            }
                            ?>
                            <article>
                                <span><?php echo esc_html($num); ?></span>
                                <?php if ($it !== '') : ?>
                                    <h3><?php echo esc_html($it); ?></h3>
                                <?php endif; ?>
                                <?php if ($ix !== '') : ?>
                                    <p><?php echo esc_html($ix); ?></p>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php
    $ce = $s($competencies['надзаголовок'] ?? '');
    $ct = $s($competencies['заголовок'] ?? '');
    $cx = $s($competencies['текст'] ?? '');
    $hasCompHead = $ce !== '' || $ct !== '' || $cx !== '';
    $compLink = static function (array $item) use ($pick_link): string {
        return $pick_link($item, 'ссылка');
    };
    ?>
    <?php if ($hasCompHead || $competencyItems !== []) : ?>
        <section class="section section-dark">
            <div class="container">
                <?php if ($hasCompHead) : ?>
                    <div class="section-head light">
                        <?php if ($ce !== '') : ?>
                            <span class="eyebrow"><?php echo esc_html($ce); ?></span>
                        <?php endif; ?>
                        <?php if ($ct !== '') : ?>
                            <h2><?php echo esc_html($ct); ?></h2>
                        <?php endif; ?>
                        <?php if ($cx !== '') : ?>
                            <p><?php echo esc_html($cx); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if ($competencyItems !== []) : ?>
                    <div class="about-capability-grid">
                        <?php foreach ($competencyItems as $item) : ?>
                            <?php
                            $href = $compLink($item);
                            $lbl = $s($item['надзаголовок'] ?? '');
                            $tit = $s($item['заголовок'] ?? '');
                            $txt = $s($item['текст'] ?? '');
                            if ($lbl === '' && $tit === '' && $txt === '') {
                                continue;
                            }
                            ?>
                            <?php if ($href !== '') : ?>
                                <a href="<?php echo esc_url($href); ?>">
                                    <?php if ($lbl !== '') : ?>
                                        <span><?php echo esc_html($lbl); ?></span>
                                    <?php endif; ?>
                                    <?php if ($tit !== '') : ?>
                                        <h3><?php echo esc_html($tit); ?></h3>
                                    <?php endif; ?>
                                    <?php if ($txt !== '') : ?>
                                        <p><?php echo esc_html($txt); ?></p>
                                    <?php endif; ?>
                                </a>
                            <?php else : ?>
                                <div>
                                    <?php if ($lbl !== '') : ?>
                                        <span><?php echo esc_html($lbl); ?></span>
                                    <?php endif; ?>
                                    <?php if ($tit !== '') : ?>
                                        <h3><?php echo esc_html($tit); ?></h3>
                                    <?php endif; ?>
                                    <?php if ($txt !== '') : ?>
                                        <p><?php echo esc_html($txt); ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php
    $pe = $s($process['надзаголовок'] ?? '');
    $pt = $s($process['заголовок'] ?? '');
    $hasProcessHead = $pe !== '' || $pt !== '';
    $hasProcess = $hasProcessHead || $processSteps !== [];
    ?>
    <?php if ($hasProcess) : ?>
        <section class="section section-muted">
            <div class="container">
                <?php if ($hasProcessHead) : ?>
                    <div class="section-head">
                        <?php if ($pe !== '') : ?>
                            <span class="eyebrow"><?php echo esc_html($pe); ?></span>
                        <?php endif; ?>
                        <?php if ($pt !== '') : ?>
                            <h2><?php echo esc_html($pt); ?></h2>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if ($processSteps !== []) : ?>
                    <div class="support-route about-route">
                        <?php foreach ($processSteps as $idx => $item) : ?>
                            <?php
                            $numRaw = $item['номер'] ?? null;
                            $num = $s(is_string($numRaw) ? $numRaw : '');
                            if ($num === '' && is_numeric($numRaw)) {
                                $num = sprintf('%02d', (int) $numRaw);
                            }
                            if ($num === '') {
                                $num = sprintf('%02d', $idx + 1);
                            }
                            $st = $s($item['заголовок'] ?? '');
                            $sx = $s($item['текст'] ?? '');
                            if ($st === '' && $sx === '') {
                                continue;
                            }
                            ?>
                            <article>
                                <span><?php echo esc_html($num); ?></span>
                                <?php if ($st !== '') : ?>
                                    <h3><?php echo esc_html($st); ?></h3>
                                <?php endif; ?>
                                <?php if ($sx !== '') : ?>
                                    <p><?php echo esc_html($sx); ?></p>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <section class="request-section" id="request">
        <div class="container request-card">
            <div>
                <span class="eyebrow">Обсудить проект</span>
                <h2>Расскажите, какой LED проект планируете</h2>
                <p>Мы поможем определить подходящий формат экрана, этапы запуска и ориентировочные параметры для вашей площадки.</p>
            </div>
            <?php
            led_pro_render_request_form([
                'id' => 'about',
                'button' => __('Отправить заявку', 'led-pro'),
                'task_label' => __('Задача', 'led-pro'),
            ]);
            ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
