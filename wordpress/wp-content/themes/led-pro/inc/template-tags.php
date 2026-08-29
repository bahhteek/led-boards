<?php
/**
 * Template helpers.
 */

if (!defined('ABSPATH')) {
    exit;
}

function led_pro_meta(string $name, $default = null, ?int $post_id = null)
{
    $post_id = $post_id ?: (get_the_ID() ?: (int) get_option('page_on_front'));

    if ($post_id) {
        $value = get_post_meta($post_id, $name, true);

        if ($value !== null && $value !== false && $value !== '') {
            return $value;
        }
    }

    return $default;
}

function led_pro_field(string $name, $default = null)
{
    return led_pro_meta($name, $default);
}

/**
 * Контакты и глобальные поля с главной страницы (доступны в шапке/подвале на всех экранах).
 */
function led_pro_site_meta(string $name, $default = null)
{
    $front_id = (int) get_option('page_on_front');

    if ($front_id > 0) {
        return led_pro_meta($name, $default, $front_id);
    }

    return $default;
}

function led_pro_rows(string $name, array $default = []): array
{
    $rows = led_pro_field($name, $default);

    return is_array($rows) ? $rows : $default;
}

/**
 * ID статической главной (Настройки → Чтение).
 */
function led_pro_front_page_id(): int
{
    return (int) get_option('page_on_front');
}

/**
 * @param array<string, mixed> $row
 */
function led_pro_acf_first_string_in_row(array $row, array $keys): string
{
    foreach ($keys as $key) {
        if (!isset($row[$key]) || !is_string($row[$key])) {
            continue;
        }
        $t = trim($row[$key]);
        if ($t !== '') {
            return $t;
        }
    }

    return '';
}

/**
 * @param array<string, mixed> $row
 */
function led_pro_acf_first_text_in_row(array $row, array $keys): string
{
    foreach ($keys as $key) {
        if (!array_key_exists($key, $row)) {
            continue;
        }
        $v = $row[$key];
        if (is_string($v)) {
            return $v;
        }
    }

    return '';
}

/**
 * @param array<string, mixed> $row
 * @return mixed|null
 */
function led_pro_acf_first_value_in_row(array $row, array $keys)
{
    foreach ($keys as $key) {
        if (array_key_exists($key, $row)) {
            return $row[$key];
        }
    }

    return null;
}

/**
 * @param array|int|string|null $img_raw
 */
function led_pro_acf_image_field_to_url($img_raw): string
{
    if (is_array($img_raw)) {
        if (!empty($img_raw['url']) && is_string($img_raw['url'])) {
            return $img_raw['url'];
        }
        if (!empty($img_raw['ID'])) {
            $u = wp_get_attachment_image_url((int) $img_raw['ID'], 'large');

            return $u ? (string) $u : '';
        }
    } elseif (is_numeric($img_raw)) {
        $u = wp_get_attachment_image_url((int) $img_raw, 'large');

        return $u ? (string) $u : '';
    } elseif (is_string($img_raw)) {
        return trim($img_raw);
    }

    return '';
}

/**
 * Карточка категории каталога: ACF на термине led_product_category (category-card-*).
 *
 * @return array{tag: string, title: string, text: string, image_url: string}
 */
function led_pro_led_product_category_catalog_acf(WP_Term $term): array
{
    $tag = '';
    $title = '';
    $text = '';
    $image_url = '';

    $tid = (int) $term->term_id;
    $ctx = $tid > 0 ? 'led_product_category_' . $tid : '';

    if ($ctx !== '' && function_exists('get_field')) {
        $raw = get_field('category-card-tag', $ctx);
        if (is_string($raw)) {
            $tag = trim($raw);
        }
        $raw = get_field('category-card-title', $ctx);
        if (is_string($raw)) {
            $title = trim($raw);
        }
        $raw = get_field('category-card-text', $ctx);
        if (is_string($raw)) {
            $text = trim($raw);
        }
        $image_url = led_pro_acf_image_field_to_url(get_field('category-card-image', $ctx));
    }

    if ($title === '') {
        $title = $term->name;
    }
    if ($text === '') {
        $text = (string) $term->description;
    }
    if ($tag === '' && $tid > 0) {
        $tag = (string) led_pro_term_meta($tid, 'hero_eyebrow', $term->slug);
    }
    if ($image_url === '') {
        $fallback = $tid > 0 ? led_pro_term_meta($tid, 'image_url', 'assets/outdoor-led-product-card.png') : 'assets/outdoor-led-product-card.png';
        $image_url = led_pro_asset_url(is_string($fallback) && $fallback !== '' ? $fallback : 'assets/outdoor-led-product-card.png');
    } elseif (!str_starts_with($image_url, 'http://') && !str_starts_with($image_url, 'https://')) {
        $image_url = led_pro_asset_url($image_url);
    }

    return [
        'tag' => $tag,
        'title' => $title,
        'text' => $text,
        'image_url' => $image_url,
    ];
}

/**
 * Значение поля ACF (термин / id): превратить в термин led_product_category.
 */
function led_pro_resolve_led_product_category_term($value): ?WP_Term
{
    $term_id = 0;

    if ($value instanceof WP_Term) {
        return $value->taxonomy === 'led_product_category' ? $value : null;
    }

    if (is_numeric($value)) {
        $term_id = (int) $value;
    } elseif (is_array($value)) {
        if (isset($value['term_id'])) {
            $term_id = (int) $value['term_id'];
        } elseif (isset($value['ID'])) {
            $term_id = (int) $value['ID'];
        }
    } elseif (is_object($value) && isset($value->term_id)) {
        $term_id = (int) $value->term_id;
    }

    if ($term_id <= 0) {
        return null;
    }

    $term = get_term($term_id, 'led_product_category');
    if (!$term instanceof WP_Term || is_wp_error($term)) {
        return null;
    }

    return $term;
}

/**
 * Репитер карточек «Отрасли» с главной (корень или внутри группы ACF).
 *
 * @return list<array<string, mixed>>
 */
function led_pro_acf_get_market_cards_repeater(int $front_id): array
{
    if ($front_id <= 0 || !function_exists('get_field')) {
        return [];
    }

    $repeater_names = [
        'карточки-отраслей',
        'карточки_отраслей',
        'отрасли',
        'market_cards',
        'markets_cards',
    ];
    $group_names = [
        'главная',
        'home',
        'main_page',
        'страница-главная',
    ];

    foreach ($repeater_names as $name) {
        $v = get_field($name, $front_id);
        if (is_array($v) && $v !== []) {
            return $v;
        }
    }

    foreach ($group_names as $group_key) {
        $group = get_field($group_key, $front_id);
        if (!is_array($group) || $group === []) {
            continue;
        }
        foreach ($repeater_names as $name) {
            if (!empty($group[$name]) && is_array($group[$name])) {
                return $group[$name];
            }
        }
    }

    return [];
}

/**
 * Картинка для карточки отрасли на главной: ACF «картинка_в_карточке», миниатюра, hero из меты.
 */
function led_pro_solution_market_card_image_url(int $post_id): string
{
    if ($post_id <= 0) {
        return '';
    }

    if (function_exists('get_field')) {
        $img_raw = get_field('картинка_в_карточке', $post_id);
        $from_acf = led_pro_acf_image_field_to_url($img_raw);
        if ($from_acf !== '') {
            return $from_acf;
        }
    }

    $thumb_id = (int) get_post_thumbnail_id($post_id);
    if ($thumb_id > 0) {
        $src = wp_get_attachment_image_url($thumb_id, 'large');
        if ($src) {
            return (string) $src;
        }
    }

    $hero_id = (int) get_post_meta($post_id, 'hero_image_id', true);
    if ($hero_id > 0) {
        $src = wp_get_attachment_image_url($hero_id, 'large');
        if ($src) {
            return (string) $src;
        }
    }

    $hero_url = get_post_meta($post_id, 'hero_image_url', true);
    if (is_string($hero_url) && $hero_url !== '') {
        return $hero_url;
    }

    return '';
}

/**
 * Текст карточки отрасли на главной: ACF «текст_в_карточке», иначе цитата или обрезка контента.
 */
function led_pro_solution_market_card_text(WP_Post $post): string
{
    $pid = (int) $post->ID;
    if ($pid > 0 && function_exists('get_field')) {
        $acf = get_field('текст_в_карточке', $pid);
        if (is_string($acf) && trim($acf) !== '') {
            return trim($acf);
        }
    }

    if ($post->post_excerpt !== '') {
        return wp_strip_all_tags($post->post_excerpt);
    }

    return wp_trim_words(wp_strip_all_tags((string) $post->post_content), 28, '…');
}

/**
 * Короткая подпись в карточке отрасли (led_solution): мета hero_eyebrow, иначе ярлык записи (post_name).
 */
function led_pro_led_solution_card_eyebrow(WP_Post $post): string
{
    $pid = (int) $post->ID;
    $from_meta = led_pro_meta('hero_eyebrow', '', $pid);
    if (is_string($from_meta)) {
        $from_meta = trim($from_meta);
        if ($from_meta !== '') {
            return $from_meta;
        }
    }

    $slug = $post->post_name;
    if ($slug !== '' && preg_match('/^[a-z][a-z0-9-]*$/i', $slug)) {
        return ucwords(str_replace('-', ' ', $slug));
    }

    return $slug !== '' ? $slug : get_the_title($post);
}

/**
 * Карточки «Отрасли» с архива записей led_solution (порядок: меню, заголовок).
 *
 * @return list<array{label: string, title: string, text: string, class: string, image_url: string, url: string}>
 */
function led_pro_market_cards_from_solutions(): array
{
    $posts = get_posts([
        'post_type' => 'led_solution',
        'post_status' => ['publish', 'future'],
        'posts_per_page' => -1,
        'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'],
        'no_found_rows' => true,
    ]);

    if ($posts === []) {
        return [];
    }

    $out = [];
    foreach ($posts as $post) {
        if (!$post instanceof WP_Post) {
            continue;
        }

        $pid = (int) $post->ID;
        $url = (string) get_permalink($post);
        if ($url === '') {
            continue;
        }

        $label = led_pro_badge_terms($pid, 'led_market');
        $title = get_the_title($post);
        $text = led_pro_solution_market_card_text($post);
        $slug = $post->post_name !== '' ? sanitize_title($post->post_name) : 'solution-' . $pid;
        $class = 'market-' . $slug;

        $out[] = [
            'label' => $label,
            'title' => $title,
            'text' => $text,
            'class' => $class,
            'image_url' => led_pro_solution_market_card_image_url($pid),
            'url' => $url,
        ];
    }

    return $out;
}

/**
 * Карточки блока «Отрасли» на главной: записи led_solution → ACF на главной → запасной набор.
 *
 * @return list<array{label: string, title: string, text: string, class: string, image_url: string, url: string}>
 */
function led_pro_front_page_market_cards(): array
{
    $from_cpt = led_pro_market_cards_from_solutions();
    if ($from_cpt !== []) {
        return $from_cpt;
    }

    $front_id = led_pro_front_page_id();
    $out = [];
    $raw = led_pro_acf_get_market_cards_repeater($front_id);

    if ($raw !== []) {
        foreach ($raw as $row) {
            if (!is_array($row)) {
                continue;
            }
            $label = led_pro_acf_first_string_in_row($row, ['метка', 'label']);
            $title = led_pro_acf_first_string_in_row($row, ['заголовок', 'title']);
            $text = led_pro_acf_first_text_in_row($row, ['текст_в_карточке', 'текст', 'text', 'описание', 'description']);
            $class = led_pro_acf_first_string_in_row($row, ['css-класс', 'class', 'css_class']);
            $img_raw = led_pro_acf_first_value_in_row($row, ['картинка_в_карточке', 'картинка', 'image', 'изображение']);
            $image_url = led_pro_acf_image_field_to_url($img_raw);
            $url = led_pro_acf_first_string_in_row($row, ['ссылка', 'link', 'link_url', 'url']);

            if ($label === '' && $title === '' && $text === '' && $image_url === '') {
                continue;
            }

            $out[] = [
                'label' => $label,
                'title' => $title,
                'text' => $text,
                'class' => $class,
                'image_url' => $image_url,
                'url' => $url,
            ];
        }
    }

    if ($out !== []) {
        return $out;
    }

    return led_pro_front_page_market_cards_default();
}

/**
 * Запасные карточки «Отрасли» (как в index.html).
 *
 * @return list<array{label: string, title: string, text: string, class: string, image_url: string, url: string}>
 */
function led_pro_front_page_market_cards_default(): array
{
    $archive = led_pro_led_solution_catalog_url();

    return [
        ['label' => 'Реклама', 'title' => 'Наружная реклама', 'text' => 'Медиафасады, билборды, цифровые вывески и экраны для городского трафика.', 'class' => 'market-dooh', 'image_url' => '', 'url' => $archive],
        ['label' => 'Ритейл', 'title' => 'Ритейл и ТРЦ', 'text' => 'Витрины, промо-зоны, фудкорты, навигация и рекламные поверхности в торговых пространствах.', 'class' => 'market-retail', 'image_url' => '', 'url' => $archive],
        ['label' => 'Коммерция', 'title' => 'Коммерческие пространства', 'text' => 'Холлы, шоурумы, бизнес-центры, банки, отели и презентационные зоны.', 'class' => 'market-commercial', 'image_url' => '', 'url' => $archive],
        ['label' => 'Бизнес', 'title' => 'Корпоративные залы', 'text' => 'Переговорные, конференц-залы, видеостены, обучение и совместная работа.', 'class' => 'market-enterprise', 'image_url' => '', 'url' => $archive],
        ['label' => 'Гос. сектор', 'title' => 'Гос. объекты', 'text' => 'Ситуационные центры, диспетчерские, информационные панели и визуализация данных.', 'class' => 'market-government', 'image_url' => '', 'url' => $archive],
        ['label' => 'Трансляции', 'title' => 'Студии и трансляции', 'text' => 'Фоны для эфиров, виртуальные студии, презентации и LED поверхности для съемки.', 'class' => 'market-broadcast', 'image_url' => '', 'url' => $archive],
        ['label' => 'Образование', 'title' => 'Образование', 'text' => 'Аудитории, актовые залы, конференции, лекции и интерактивная подача материалов.', 'class' => 'market-education', 'image_url' => '', 'url' => $archive],
        ['label' => 'Прокат', 'title' => 'Сцена и прокат', 'text' => 'Быстрый монтаж, модульность, надежная работа на концертах, форумах и выставках.', 'class' => 'market-stage', 'image_url' => '', 'url' => $archive],
        ['label' => 'Спорт', 'title' => 'Спортивные объекты', 'text' => 'Табло, периметры, медиакубы, фан-зоны и информационные экраны для арен.', 'class' => 'market-sport', 'image_url' => '', 'url' => $archive],
        ['label' => 'Залы', 'title' => 'Залы и религиозные объекты', 'text' => 'Большие экраны для трансляций, навигации, мероприятий и работы с аудиторией.', 'class' => 'market-hall', 'image_url' => '', 'url' => $archive],
    ];
}

/**
 * Карточки кейсов на главной из записей led_case и ACF полей карточки.
 *
 * @return list<array{post_id: int, eyebrow: string, title: string, text: string, image_url: string, url: string, market_slugs: string, gradient: string, main: bool}>
 */
function led_pro_front_page_case_cards(): array
{
    $posts = get_posts([
        'post_type' => 'led_case',
        'post_status' => ['publish', 'future'],
        'posts_per_page' => -1,
        'orderby' => ['date' => 'DESC'],
        'no_found_rows' => true,
    ]);

    if ($posts === []) {
        return led_pro_front_page_case_cards_default();
    }

    $out = [];
    foreach ($posts as $index => $post) {
        if (!$post instanceof WP_Post) {
            continue;
        }

        $pid = (int) $post->ID;
        $eyebrow = '';
        if (function_exists('get_field')) {
            foreach (['назаголовок_в_карточке', 'надзаголовок_в_карточке'] as $acf_eyebrow_key) {
                $v = get_field($acf_eyebrow_key, $pid);
                if (is_string($v) && trim($v) !== '') {
                    $eyebrow = trim($v);
                    break;
                }
            }
        }
        if ($eyebrow === '') {
            $eyebrow = led_pro_badge_terms($pid, 'led_market');
        }

        $title = get_the_title($post);
        if (function_exists('get_field')) {
            $t = get_field('заголовок_в_карточке', $pid);
            if (is_string($t) && trim($t) !== '') {
                $title = trim($t);
            }
        }

        $text = '';
        if (function_exists('get_field')) {
            $tx = get_field('текст_в_карточке', $pid);
            if (is_string($tx) && trim($tx) !== '') {
                $text = trim($tx);
            }
        }
        if ($text === '' && $post->post_excerpt !== '') {
            $text = wp_strip_all_tags($post->post_excerpt);
        }
        if ($text === '') {
            $text = wp_trim_words(wp_strip_all_tags((string) $post->post_content), 24, '…');
        }

        $image_url = '';
        if (function_exists('get_field')) {
            $image_url = led_pro_acf_image_field_to_url(get_field('картинка_в_карточке', $pid));
        }

        $term_slugs = wp_get_post_terms($pid, 'led_market', ['fields' => 'slugs']);
        $market_slugs = '';
        if (!is_wp_error($term_slugs) && is_array($term_slugs)) {
            $market_slugs = implode(' ', array_map('sanitize_title', $term_slugs));
        }

        $url = (string) get_permalink($post);
        $gradients = ['gradient-one', 'gradient-two', 'gradient-three'];
        $gradient = $gradients[$index % count($gradients)];

        $out[] = [
            'post_id' => $pid,
            'eyebrow' => $eyebrow,
            'title' => $title,
            'text' => $text,
            'image_url' => $image_url,
            'url' => $url,
            'market_slugs' => $market_slugs,
            'gradient' => $gradient,
            'main' => $index === 0,
        ];
    }

    return $out;
}

/**
 * Запасной набор карточек кейсов (нет записей led_case).
 *
 * @return list<array{post_id: int, eyebrow: string, title: string, text: string, image_url: string, url: string, market_slugs: string, gradient: string, main: bool}>
 */
function led_pro_front_page_case_cards_default(): array
{
    return [
        [
            'post_id' => 0,
            'eyebrow' => 'Ритейл / DOOH / 550 м²',
            'title' => 'Медиафасад торгового центра',
            'text' => 'Фасадный LED экран как рекламная поверхность и визуальная доминанта объекта.',
            'image_url' => '',
            'url' => '',
            'market_slugs' => 'retail dooh',
            'gradient' => 'gradient-one',
            'main' => true,
        ],
    ];
}

/**
 * Поле главной: post meta (так же пишет ACF) и при необходимости get_field.
 *
 * Раньше опирались только на get_field: при пустой строке или false код падал на старый meta/дефолт,
 * и правки в ACF могли не отображаться. Если ключ meta для поля есть — отдаём сохранённое значение как есть.
 */
function led_pro_front_field(string $name, $default = null)
{
    $fid = led_pro_front_page_id();
    if ($fid <= 0) {
        return $default;
    }

    if (metadata_exists('post', $fid, $name)) {
        $raw = get_post_meta($fid, $name, true);

        return $raw === false ? $default : $raw;
    }

    if (function_exists('get_field')) {
        $v = get_field($name, $fid);
        if ($v !== null && $v !== false && $v !== '') {
            return $v;
        }
    }

    return led_pro_meta($name, $default, $fid);
}

/**
 * Повторитель/группа главной: ACF или сериализованные строки CMB.
 */
function led_pro_front_rows(string $name, array $default = []): array
{
    $fid = led_pro_front_page_id();
    if ($fid <= 0) {
        return $default;
    }
    if (function_exists('get_field')) {
        $v = get_field($name, $fid);
        if (is_array($v) && $v !== []) {
            return led_pro_normalize_front_repeater($name, $v);
        }
    }
    $rows = led_pro_meta($name, null, $fid);
    if (is_array($rows) && $rows !== []) {
        return led_pro_normalize_front_repeater($name, $rows);
    }

    return $default;
}

/**
 * @param array<int, array<string, mixed>> $rows
 * @return array<int, array<string, mixed>>
 */
function led_pro_normalize_front_repeater(string $name, array $rows): array
{
    if ($name !== 'products') {
        return $rows;
    }
    foreach ($rows as &$row) {
        if (!is_array($row)) {
            continue;
        }
        $url = isset($row['link_url']) ? (string) $row['link_url'] : '';
        $title = isset($row['link_title']) ? (string) $row['link_title'] : '';
        if ($url !== '' || $title !== '') {
            $row['link'] = ['url' => $url, 'title' => $title];
        }
        if (array_key_exists('large', $row)) {
            $row['large'] = (bool) $row['large'];
        }
    }

    return $rows;
}

function led_pro_link_url($link, string $fallback = '#'): string
{
    if (is_array($link) && !empty($link['url'])) {
        return (string) $link['url'];
    }

    return $fallback;
}

function led_pro_link_title($link, string $fallback): string
{
    if (is_array($link) && !empty($link['title'])) {
        return (string) $link['title'];
    }

    return $fallback;
}

function led_pro_nav_url(string $path): string
{
    if (str_starts_with($path, '#')) {
        return is_front_page() ? $path : home_url('/' . $path);
    }

    return home_url('/' . ltrim($path, '/'));
}

function led_pro_term_meta(int $term_id, string $name, $default = null)
{
    $value = get_term_meta($term_id, $name, true);

    if ($value !== null && $value !== false && $value !== '') {
        return $value;
    }

    return $default;
}

/**
 * Корневые категории продуктов для сетки на главной.
 *
 * Поля home_card_* из ACF; если заголовок или подпись ссылки пусты, подставляются название термина и «Подробнее».
 * На главной поверх этого можно задать category-card-* в шаблоне front-page.php.
 *
 * Имена полей ACF (привязка: таксономия = Категории продуктов):
 * — home_card_label, home_card_title, home_card_text;
 * — home_card_link, home_card_link_text;
 * — home_card_css_class (если пусто — класс product-{slug}), home_card_large.
 *
 * @return list<array{label: string, title: string, text: string, link_href: string, link_text: string, class: string, large: bool, term: WP_Term}>
 */
function led_pro_home_product_category_cards(): array
{
    $terms = get_terms([
        'taxonomy' => 'led_product_category',
        'hide_empty' => false,
        'parent' => 0,
        'orderby' => 'name',
        'order' => 'ASC',
    ]);

    if (is_wp_error($terms) || !is_array($terms) || $terms === []) {
        return [];
    }

    $cards = [];

    foreach ($terms as $term) {
        if (!$term instanceof WP_Term) {
            continue;
        }

        $tid = (int) $term->term_id;
        $ctx = 'led_product_category_' . $tid;

        $acf_raw = static function (string $name) use ($ctx) {
            if (!function_exists('get_field')) {
                return null;
            }

            return get_field($name, $ctx);
        };

        $acf_str = static function (string $name) use ($acf_raw): ?string {
            $v = $acf_raw($name);
            if ($v === null || $v === false) {
                return null;
            }
            if (is_string($v)) {
                return $v === '' ? null : $v;
            }

            return null;
        };

        $label = $acf_str('home_card_label') ?? '';

        $title = $acf_str('home_card_title') ?? '';
        if ($title === '') {
            $title = $term->name;
        }

        $text = $acf_str('home_card_text') ?? '';

        $link_href = null;
        $link_field = $acf_raw('home_card_link');
        if (is_array($link_field) && !empty($link_field['url'])) {
            $link_href = (string) $link_field['url'];
        } elseif (is_string($link_field) && $link_field !== '') {
            $link_href = $link_field;
        }
        if ($link_href === null) {
            $tlink = get_term_link($term);
            $link_href = is_wp_error($tlink) ? '#' : $tlink;
        }

        $link_text = $acf_str('home_card_link_text') ?? '';
        if ($link_text === '') {
            $link_text = __('Подробнее', 'led-pro');
        }

        $css = $acf_str('home_card_css_class');
        if ($css === null || $css === '') {
            $css = 'product-' . sanitize_html_class($term->slug);
        }

        $large_field = $acf_raw('home_card_large');
        $large = $large_field !== null && $large_field !== false && $large_field !== '' && (bool) $large_field;

        $cards[] = [
            'label' => $label,
            'title' => $title,
            'text' => $text,
            'link_href' => $link_href,
            'link_text' => $link_text,
            'class' => $css,
            'large' => $large,
            'term' => $term,
        ];
    }

    return $cards;
}

function led_pro_asset_url(string $path): string
{
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }

    return home_url('/' . ltrim($path, '/'));
}

function led_pro_image_url(?int $image_id, string $fallback = ''): string
{
    if ($image_id) {
        $src = wp_get_attachment_image_url($image_id, 'large');

        if ($src) {
            return $src;
        }
    }

    return led_pro_asset_url($fallback);
}

/**
 * Разбить многострочное поле в список непустых строк.
 *
 * @return list<string>
 */
function led_pro_lines(string $value): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $value))));
}

/**
 * Hero для страниц support / about / contacts (вариант правой колонки).
 */
function led_pro_page_hero(string $variant, array $defaults): void
{
    ?>
    <section class="product-hero section-dark">
        <div class="container product-hero-grid">
            <div class="product-hero-copy">
                <span class="eyebrow"><?php echo esc_html(led_pro_meta('hero_eyebrow', $defaults['eyebrow'])); ?></span>
                <h1><?php echo esc_html(led_pro_meta('hero_title', $defaults['title'])); ?></h1>
                <p><?php echo esc_html(led_pro_meta('hero_text', $defaults['text'])); ?></p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="<?php echo esc_url(led_pro_meta('hero_primary_url', $defaults['primary_url'])); ?>"><?php echo esc_html(led_pro_meta('hero_primary_title', $defaults['primary_title'])); ?></a>
                    <a class="btn btn-secondary" href="<?php echo esc_url(led_pro_meta('hero_secondary_url', $defaults['secondary_url'])); ?>"><?php echo esc_html(led_pro_meta('hero_secondary_title', $defaults['secondary_title'])); ?></a>
                </div>
            </div>

            <?php if ($variant === 'support') : ?>
                <div class="support-hero-panel">
                    <div class="support-pulse"><span></span><strong><?php echo esc_html(led_pro_meta('hero_card_label', '24/7')); ?></strong></div>
                    <div class="support-hero-stats">
                        <?php foreach (led_pro_rows('hero_stats', $defaults['stats']) as $stat) : ?>
                            <article><span><?php echo esc_html($stat['label'] ?? ''); ?></span><strong><?php echo esc_html($stat['value'] ?? ''); ?></strong><p><?php echo esc_html($stat['text'] ?? ''); ?></p></article>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php elseif ($variant === 'about') : ?>
                <div class="about-hero-visual">
                    <img src="<?php echo esc_url(led_pro_hero_image_url_for_post()); ?>" alt="<?php echo esc_attr(led_pro_meta('hero_title', $defaults['title'])); ?>">
                    <div class="about-hero-card"><span><?php echo esc_html(led_pro_meta('hero_card_label', 'Full-cycle')); ?></span><strong><?php echo esc_html(led_pro_meta('hero_card_text', 'Подбор, проектирование, монтаж и сервис')); ?></strong></div>
                </div>
            <?php else : ?>
                <div class="contact-hero-card">
                    <span><?php echo esc_html(led_pro_meta('hero_card_label', 'Быстрая связь')); ?></span>
                    <a href="tel:<?php echo esc_attr(preg_replace('/\D+/', '', led_pro_site_meta('site_phone', '+7 700 000 00 00'))); ?>"><?php echo esc_html(led_pro_site_meta('site_phone', '+7 700 000 00 00')); ?></a>
                    <a href="mailto:<?php echo esc_attr(led_pro_site_meta('site_email', 'info@example.com')); ?>"><?php echo esc_html(led_pro_site_meta('site_email', 'info@example.com')); ?></a>
                    <p><?php echo esc_html(led_pro_meta('hero_card_text', 'Ответим на вопросы по подбору, проектированию, монтажу, сервису и гарантийному сопровождению.')); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

/**
 * URL картинки hero для записи: вложение из медиатеки (hero_image_id) или запасной путь/URL (hero_image_url / $default_fallback).
 */
function led_pro_hero_image_url_for_post(?int $post_id = null, string $default_fallback = 'assets/outdoor-led-product-card.png'): string
{
    $post_id = $post_id ?: (int) get_the_ID();

    if ($post_id <= 0) {
        return led_pro_asset_url($default_fallback);
    }

    $image_id = (int) get_post_meta($post_id, 'hero_image_id', true);
    $stored_url = get_post_meta($post_id, 'hero_image_url', true);
    $fallback = is_string($stored_url) && $stored_url !== '' ? $stored_url : $default_fallback;

    return led_pro_image_url($image_id > 0 ? $image_id : null, $fallback);
}

/**
 * URL фона «экрана» в hero главной: только явно заданное изображение, без запасного ассета.
 */
function led_pro_hero_screen_image_url(?int $post_id = null): ?string
{
    if ($post_id === null || $post_id <= 0) {
        $post_id = (int) get_the_ID();
        if ($post_id <= 0 && function_exists('is_front_page') && is_front_page()) {
            $post_id = led_pro_front_page_id();
        }
    }

    if ($post_id <= 0) {
        return null;
    }

    $home_visual_id = (int) get_post_meta($post_id, 'home_hero_visual_image_id', true);
    if ($home_visual_id > 0) {
        $src = wp_get_attachment_image_url($home_visual_id, 'large');
        if ($src) {
            return $src;
        }
    }

    $image_id = (int) get_post_meta($post_id, 'hero_image_id', true);
    if ($image_id > 0) {
        $src = wp_get_attachment_image_url($image_id, 'large');
        if ($src) {
            return $src;
        }
    }

    $stored_url = get_post_meta($post_id, 'hero_image_url', true);
    if (is_string($stored_url) && $stored_url !== '') {
        return str_starts_with($stored_url, 'http://') || str_starts_with($stored_url, 'https://')
            ? $stored_url
            : led_pro_asset_url($stored_url);
    }

    return null;
}

function led_pro_archive_url(string $post_type): string
{
    $url = get_post_type_archive_link($post_type);

    return $url ?: home_url('/');
}

/**
 * ID страницы с шаблоном «Каталог продуктов» (для ACF и ссылок). На архиве /products/ текущая запись — не эта страница.
 */
function led_pro_led_product_catalog_page_id(): int
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $cached = 0;

    if (is_singular('page')) {
        $id = (int) get_queried_object_id();
        if ($id > 0 && get_page_template_slug($id) === 'page-catalog-products.php') {
            $cached = $id;

            return $cached;
        }
    }

    $pages = get_posts([
        'post_type' => 'page',
        'post_status' => 'publish',
        'meta_key' => '_wp_page_template',
        'meta_value' => 'page-catalog-products.php',
        'posts_per_page' => 1,
        'orderby' => 'date',
        'order' => 'ASC',
        'no_found_rows' => true,
    ]);

    if (isset($pages[0]) && $pages[0] instanceof WP_Post) {
        $cached = (int) $pages[0]->ID;
    }

    return $cached;
}

/**
 * URL каталога продуктов: опубликованная страница с шаблоном «Каталог продуктов», иначе архив CPT.
 */
function led_pro_led_product_catalog_url(): string
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $pid = led_pro_led_product_catalog_page_id();
    if ($pid > 0) {
        $link = get_permalink($pid);
        if (is_string($link) && $link !== '') {
            $cached = $link;

            return $cached;
        }
    }

    $cached = led_pro_archive_url('led_product');

    return $cached;
}

/**
 * ACF «первая_секция» для товара: поле на записи led_product, иначе у первого термина led_product_category (как в сиде категорий).
 */
function led_pro_led_product_first_section_acf(?int $post_id = null): array
{
    if (!function_exists('get_field')) {
        return [];
    }

    $post_id = $post_id ?: (int) get_queried_object_id();
    if ($post_id <= 0 || get_post_type($post_id) !== 'led_product') {
        return [];
    }

    $from_post = get_field('первая_секция', $post_id);
    if (is_array($from_post) && $from_post !== []) {
        return $from_post;
    }

    $terms = get_the_terms($post_id, 'led_product_category');
    if (empty($terms) || is_wp_error($terms)) {
        return [];
    }

    $term = $terms[0];
    if (!$term instanceof WP_Term) {
        return [];
    }

    $ctx = 'led_product_category_' . (int) $term->term_id;
    $from_term = get_field('первая_секция', $ctx);

    return is_array($from_term) ? $from_term : [];
}

/**
 * ID страницы с шаблоном «Отрасли (каталог решений)» (для ACF и ссылок). На архиве /solutions/ текущая запись — не эта страница.
 */
function led_pro_led_solution_catalog_page_id(): int
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $cached = 0;

    if (is_singular('page')) {
        $id = (int) get_queried_object_id();
        if ($id > 0 && get_page_template_slug($id) === 'page-catalog-solutions.php') {
            $cached = $id;

            return $cached;
        }
    }

    $pages = get_posts([
        'post_type' => 'page',
        'post_status' => 'publish',
        'meta_key' => '_wp_page_template',
        'meta_value' => 'page-catalog-solutions.php',
        'posts_per_page' => 1,
        'orderby' => 'date',
        'order' => 'ASC',
        'no_found_rows' => true,
    ]);

    if (isset($pages[0]) && $pages[0] instanceof WP_Post) {
        $cached = (int) $pages[0]->ID;
    }

    return $cached;
}

/**
 * URL раздела отраслей: опубликованная страница с шаблоном каталога решений, иначе архив CPT.
 */
function led_pro_led_solution_catalog_url(): string
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $pid = led_pro_led_solution_catalog_page_id();
    if ($pid > 0) {
        $link = get_permalink($pid);
        if (is_string($link) && $link !== '') {
            $cached = $link;

            return $cached;
        }
    }

    $cached = led_pro_archive_url('led_solution');

    return $cached;
}

/**
 * ID страницы с шаблоном «Каталог кейсов» (для ACF и ссылок).
 */
function led_pro_led_case_catalog_page_id(): int
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $cached = 0;

    if (is_singular('page')) {
        $id = (int) get_queried_object_id();
        if ($id > 0 && get_page_template_slug($id) === 'page-catalog-cases.php') {
            $cached = $id;

            return $cached;
        }
    }

    $pages = get_posts([
        'post_type' => 'page',
        'post_status' => 'publish',
        'meta_key' => '_wp_page_template',
        'meta_value' => 'page-catalog-cases.php',
        'posts_per_page' => 1,
        'orderby' => 'date',
        'order' => 'ASC',
        'no_found_rows' => true,
    ]);

    if (isset($pages[0]) && $pages[0] instanceof WP_Post) {
        $cached = (int) $pages[0]->ID;
    }

    return $cached;
}

/**
 * URL раздела кейсов: страница с шаблоном «Каталог кейсов», иначе архив CPT.
 */
function led_pro_led_case_catalog_url(): string
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $pid = led_pro_led_case_catalog_page_id();
    if ($pid > 0) {
        $link = get_permalink($pid);
        if (is_string($link) && $link !== '') {
            $cached = $link;

            return $cached;
        }
    }

    $cached = led_pro_archive_url('led_case');

    return $cached;
}

function led_pro_render_request_form(array $args = []): void
{
    $args = wp_parse_args($args, [
        'id' => 'request',
        'button' => 'Отправить заявку',
        'task_label' => 'Задача',
        'tasks' => ['Уличный экран', 'Интерьерный экран', 'Экран для сцены', 'Micro LED / All-in-One', 'Нужна консультация'],
        'email' => false,
        'message' => false,
        'class' => '',
        'intro_eyebrow' => '',
        'intro_title' => '',
        'intro_text' => '',
    ]);
    ?>
    <form class="request-form <?php echo esc_attr($args['class']); ?>" data-form-id="<?php echo esc_attr($args['id']); ?>">
        <input type="hidden" name="source" value="<?php echo esc_url(get_permalink() ?: home_url(add_query_arg([]))); ?>">
        <input type="hidden" name="form_id" value="<?php echo esc_attr($args['id']); ?>">
        <?php if ($args['intro_title'] !== '' || $args['intro_text'] !== '' || $args['intro_eyebrow'] !== '') : ?>
            <div class="contact-form-head">
                <?php if ($args['intro_eyebrow'] !== '') : ?><span class="eyebrow"><?php echo esc_html($args['intro_eyebrow']); ?></span><?php endif; ?>
                <?php if ($args['intro_title'] !== '') : ?><h2><?php echo esc_html($args['intro_title']); ?></h2><?php endif; ?>
                <?php if ($args['intro_text'] !== '') : ?><p><?php echo esc_html($args['intro_text']); ?></p><?php endif; ?>
            </div>
        <?php endif; ?>
        <label><span>Имя</span><input type="text" name="name" placeholder="Как к вам обращаться" required></label>
        <label><span>Телефон</span><input type="tel" name="phone" placeholder="+7 ___ ___ __ __" required></label>
        <?php if ($args['email']) : ?>
            <label><span>Email</span><input type="email" name="email" placeholder="info@example.com"></label>
        <?php endif; ?>
        <label>
            <span><?php echo esc_html($args['task_label']); ?></span>
            <select name="task">
                <?php foreach ($args['tasks'] as $task) : ?>
                    <option><?php echo esc_html($task); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <?php if ($args['message']) : ?>
            <label class="contact-form-wide"><span>Комментарий</span><textarea name="message" placeholder="Опишите площадку, размер, задачу или вопрос"></textarea></label>
        <?php endif; ?>
        <button class="btn btn-primary" type="submit"><?php echo esc_html($args['button']); ?></button>
        <p class="form-status" aria-live="polite"></p>
    </form>
    <?php
}

function led_pro_get_posts(string $post_type, int $limit = -1, array $tax_query = []): WP_Query
{
    return new WP_Query([
        'post_type' => $post_type,
        'posts_per_page' => $limit,
        'post_status' => 'publish',
        'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'],
        'tax_query' => $tax_query,
    ]);
}

function led_pro_badge_terms(int $post_id, string $taxonomy): string
{
    $terms = get_the_terms($post_id, $taxonomy);

    if (empty($terms) || is_wp_error($terms)) {
        return '';
    }

    return implode(' / ', wp_list_pluck($terms, 'name'));
}

/**
 * Подпись рынка в карточках по ярлыку термина (slug): retail → Retail, retail-dooh → Retail Dooh.
 */
function led_pro_led_market_term_slug_label(WP_Term $term): string
{
    $slug = $term->slug;
    if ($slug !== '' && preg_match('/^[a-z][a-z0-9-]*$/i', $slug)) {
        return ucwords(str_replace('-', ' ', $slug));
    }

    return $slug !== '' ? $slug : $term->name;
}

/**
 * Строка ярлыков рынков поста (slug терминов led_market), через « / ».
 */
function led_pro_post_led_market_slug_labels_line(int $post_id): string
{
    if ($post_id <= 0) {
        return '';
    }

    $terms = get_the_terms($post_id, 'led_market');
    if (empty($terms) || is_wp_error($terms)) {
        return '';
    }

    $parts = [];
    foreach ($terms as $term) {
        if ($term instanceof WP_Term) {
            $parts[] = led_pro_led_market_term_slug_label($term);
        }
    }
    $parts = array_filter($parts, static function (string $s): bool {
        return $s !== '';
    });

    return implode(' / ', $parts);
}
