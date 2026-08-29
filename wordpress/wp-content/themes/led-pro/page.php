<?php
/**
 * Запасной шаблон страниц: support и contacts (если нет своих page-support / page-contacts).
 * Страница «О нас» — в page-about.php.
 */

get_header();

$slug = get_post_field('post_name', get_the_ID());

?>
<main>
<?php if ($slug === 'support') : ?>
    <?php
    led_pro_page_hero('support', [
        'eyebrow' => 'Support',
        'title' => 'Поддержка LED проектов от подбора до сервиса',
        'text' => 'Помогаем на всех этапах: аудит задачи, проектирование, поставка, монтаж, настройка, обучение, гарантия и обслуживание LED экранов после запуска.',
        'primary_title' => 'Получить консультацию',
        'primary_url' => '#support-request',
        'secondary_title' => 'Сервисные направления',
        'secondary_url' => '#support-services',
        'stats' => [
            ['label' => 'Response', 'value' => 'до 24 часов', 'text' => 'Первичный ответ по сервисному обращению.'],
            ['label' => 'Cycle', 'value' => '360°', 'text' => 'Подбор, проектирование, монтаж и сопровождение.'],
        ],
    ]);
    $steps = led_pro_rows('services', [
        ['number' => '01', 'title' => 'Аудит задачи', 'text' => 'Уточняем площадку, сценарий, дистанцию просмотра, яркость, контент, бюджет и сроки.'],
        ['number' => '02', 'title' => 'Проектирование', 'text' => 'Готовим схему размещения, требования к питанию, конструкции, вентиляции и сервисному доступу.'],
        ['number' => '03', 'title' => 'Поставка и монтаж', 'text' => 'Организуем поставку, сборку, подключение, первичную настройку и запуск LED системы.'],
        ['number' => '04', 'title' => 'Обучение и запуск', 'text' => 'Объясняем управление контентом, расписания, базовую диагностику и правила эксплуатации.'],
        ['number' => '05', 'title' => 'Гарантия', 'text' => 'Фиксируем условия гарантии, запасные модули, регламент обслуживания и порядок обращений.'],
        ['number' => '06', 'title' => 'Сервис', 'text' => 'Диагностика, ремонт, замена модулей, настройка и сопровождение объекта после запуска.'],
    ]);
    $cards = led_pro_rows('page_cards', [
        ['label' => 'Customer service', 'title' => 'Консультации и сопровождение', 'text' => 'Помогаем с подбором, документацией, эксплуатацией и первичными вопросами по проекту.'],
        ['label' => 'Maintenance', 'title' => 'Плановое обслуживание', 'text' => 'Проверки, профилактика, замена модулей, диагностика и поддержание стабильной работы.'],
        ['label' => 'Engineering', 'title' => 'Инженерная поддержка', 'text' => 'Требования к креплениям, питанию, вентиляции, доступу к модулям и монтажным условиям.'],
        ['label' => 'Troubleshooting', 'title' => 'Диагностика неисправностей', 'text' => 'Разбор симптомов, удаленная консультация, рекомендации по проверке и следующий шаг по ремонту.'],
        ['label' => 'Training', 'title' => 'Обучение работе с экраном', 'text' => 'Контент, расписания, контроллеры, базовая эксплуатация и действия при типовых ситуациях.'],
        ['label' => 'Warranty', 'title' => 'Гарантия и запасные части', 'text' => 'Условия гарантии, запасные модули, порядок обращения и сервисные регламенты.'],
    ]);
    $route = led_pro_rows('page_steps', [
        ['number' => '01', 'title' => 'Заявка', 'text' => 'Клиент описывает объект, модель экрана, симптомы или задачу.'],
        ['number' => '02', 'title' => 'Первичный ответ', 'text' => 'Специалист уточняет детали и определяет тип обращения.'],
        ['number' => '03', 'title' => 'План действий', 'text' => 'Удаленная проверка, выезд, запасные части или настройка.'],
        ['number' => '04', 'title' => 'Результат', 'text' => 'Фиксируем выполненные работы и рекомендации по эксплуатации.'],
    ]);
    $faq = led_pro_rows('faq', [
        ['question' => 'Что входит в гарантийное обслуживание?', 'answer' => 'Условия зависят от проекта и оборудования. Обычно фиксируются сроки гарантии, порядок диагностики, запасные модули и регламент обращения.'],
        ['question' => 'Можно ли обслуживать экран после запуска?', 'answer' => 'Да, для LED экранов важно плановое обслуживание: проверка модулей, питания, соединений, контроллеров и условий эксплуатации.'],
        ['question' => 'Нужно ли обучать сотрудников?', 'answer' => 'Да, базовое обучение помогает корректно загружать контент, управлять расписанием и понимать предупреждения.'],
        ['question' => 'Что делать при неисправности?', 'answer' => 'Зафиксировать симптомы, фото/видео, модель оборудования и условия появления проблемы.'],
    ]);
    ?>
    <section class="section section-muted">
        <div class="container">
            <div class="section-head"><span class="eyebrow"><?php echo esc_html(led_pro_meta('section_eyebrow', 'Service model')); ?></span><h2><?php echo esc_html(led_pro_meta('section_title', 'Как устроена поддержка проекта')); ?></h2><p><?php echo esc_html(led_pro_meta('section_text', 'Страница закрывает сомнения клиента: кто поможет выбрать экран, кто спроектирует размещение, кто установит, кто будет отвечать за настройку и обслуживание после запуска.')); ?></p></div>
            <div class="support-step-grid"><?php foreach ($steps as $item) : ?><article><span><?php echo esc_html($item['number'] ?? ''); ?></span><h3><?php echo esc_html($item['title'] ?? ''); ?></h3><p><?php echo esc_html($item['text'] ?? ''); ?></p></article><?php endforeach; ?></div>
        </div>
    </section>
    <section class="section" id="support-services">
        <div class="container detail-layout">
            <aside class="detail-aside"><span class="eyebrow"><?php echo esc_html(led_pro_meta('aside_eyebrow', 'Support center')); ?></span><h2><?php echo esc_html(led_pro_meta('aside_title', 'Какие обращения закрываем')); ?></h2><p><?php echo esc_html(led_pro_meta('aside_text', 'По логике Absen Support выделяем отдельные направления: customer service, maintenance, engineering, troubleshooting, training и warranty.')); ?></p><ul class="simple-list"><?php foreach (led_pro_lines(led_pro_meta('aside_list', "Техническая консультация\nСервисное обслуживание\nГарантийный вопрос\nОбучение эксплуатации")) as $line) : ?><li><?php echo esc_html($line); ?></li><?php endforeach; ?></ul></aside>
            <div class="support-service-grid"><?php foreach ($cards as $item) : ?><article><span><?php echo esc_html($item['label'] ?? ''); ?></span><h3><?php echo esc_html($item['title'] ?? ''); ?></h3><p><?php echo esc_html($item['text'] ?? ''); ?></p></article><?php endforeach; ?></div>
        </div>
    </section>
    <section class="section section-dark"><div class="container"><div class="section-head light"><span class="eyebrow"><?php echo esc_html(led_pro_meta('dark_eyebrow', 'SLA и коммуникация')); ?></span><h2><?php echo esc_html(led_pro_meta('dark_title', 'Понятный маршрут обращения')); ?></h2><p><?php echo esc_html(led_pro_meta('dark_text', 'Для MVP фиксируем простую модель: заявка, первичная диагностика, план работ, выполнение и контроль результата.')); ?></p></div><div class="support-route"><?php foreach ($route as $item) : ?><article><span><?php echo esc_html($item['number'] ?? ''); ?></span><h3><?php echo esc_html($item['title'] ?? ''); ?></h3><p><?php echo esc_html($item['text'] ?? ''); ?></p></article><?php endforeach; ?></div></div></section>
    <section class="section section-muted"><div class="container faq-layout"><div class="section-copy"><span class="eyebrow"><?php echo esc_html(led_pro_meta('faq_eyebrow', 'FAQ')); ?></span><h2><?php echo esc_html(led_pro_meta('faq_title', 'Частые вопросы по сервису')); ?></h2><p><?php echo esc_html(led_pro_meta('faq_text', 'Этот блок пригодится и для SEO, и для снижения тревожности перед заявкой.')); ?></p></div><div class="faq-list"><?php foreach ($faq as $index => $item) : ?><details <?php echo $index === 0 ? 'open' : ''; ?>><summary><?php echo esc_html($item['question'] ?? ''); ?></summary><p><?php echo esc_html($item['answer'] ?? ''); ?></p></details><?php endforeach; ?></div></div></section>
    <section class="request-section" id="support-request"><div class="container request-card"><div><span class="eyebrow"><?php echo esc_html(led_pro_meta('request_eyebrow', 'Сервисная консультация')); ?></span><h2><?php echo esc_html(led_pro_meta('request_title', 'Нужна помощь с проектом или обслуживанием?')); ?></h2><p><?php echo esc_html(led_pro_meta('request_text', 'Опишите задачу: подбор, монтаж, настройка, гарантия или сервис. Специалист подскажет дальнейшие шаги.')); ?></p></div><?php led_pro_render_request_form(['id' => 'support', 'button' => 'Получить консультацию', 'task_label' => 'Вопрос', 'tasks' => ['Подбор', 'Проектирование', 'Монтаж', 'Сервис', 'Гарантия']]); ?></div></section>

<?php elseif ($slug === 'contacts') : ?>
    <?php
    led_pro_page_hero('contacts', [
        'eyebrow' => 'Contact us',
        'title' => 'Обсудим LED проект и подготовим расчет',
        'text' => 'Расскажите о площадке, задаче и желаемом формате экрана. Специалист поможет определить тип решения, ключевые параметры и следующий шаг по проекту.',
        'primary_title' => 'Оставить заявку',
        'primary_url' => '#contact-form',
        'secondary_title' => 'Позвонить',
        'secondary_url' => 'tel:+77000000000',
    ]);
    $cards = led_pro_rows('page_cards', [
        ['label' => 'Sales', 'title' => 'Подбор и расчет', 'text' => 'Поможем выбрать категорию экрана, размер, шаг пикселя и базовую конфигурацию.', 'link_url' => '#contact-form', 'link_title' => 'Оставить заявку'],
        ['label' => 'Project', 'title' => 'Проектирование', 'text' => 'Обсудим площадку, крепления, питание, доступ к сервису и требования к монтажу.', 'link_url' => home_url('/support/'), 'link_title' => 'Смотреть сервис'],
        ['label' => 'Support', 'title' => 'Сервисный вопрос', 'text' => 'Диагностика, гарантия, настройка, обучение и обслуживание LED объекта.', 'link_url' => 'mailto:info@example.com', 'link_title' => 'Написать на почту'],
    ]);
    $route = led_pro_rows('page_steps', [
        ['number' => '01', 'title' => 'Связь', 'text' => 'Уточняем задачу, площадку, сроки и контактные данные.'],
        ['number' => '02', 'title' => 'Подбор', 'text' => 'Предлагаем тип экрана, параметры и ориентировочную конфигурацию.'],
        ['number' => '03', 'title' => 'Расчет', 'text' => 'Готовим предварительную стоимость, этапы и требования к внедрению.'],
        ['number' => '04', 'title' => 'Следующий шаг', 'text' => 'Переходим к проектированию, коммерческому предложению или сервисному плану.'],
    ]);
    ?>
    <section class="section section-muted"><div class="container"><div class="contact-card-grid"><?php foreach ($cards as $item) : ?><article><span><?php echo esc_html($item['label'] ?? ''); ?></span><h3><?php echo esc_html($item['title'] ?? ''); ?></h3><p><?php echo esc_html($item['text'] ?? ''); ?></p><a href="<?php echo esc_url($item['link_url'] ?? '#contact-form'); ?>"><?php echo esc_html($item['link_title'] ?? 'Подробнее'); ?></a></article><?php endforeach; ?></div></div></section>
    <section class="section" id="contact-form">
        <div class="container contact-layout">
            <div class="contact-info-panel"><span class="eyebrow"><?php echo esc_html(led_pro_meta('aside_eyebrow', 'Что подготовить')); ?></span><h2><?php echo esc_html(led_pro_meta('aside_title', 'Так мы быстрее подготовим расчет')); ?></h2><ul class="simple-list"><?php foreach (led_pro_lines(led_pro_meta('aside_list', "Где будет установлен экран: улица или помещение\nПримерный размер или площадь экрана\nДистанция просмотра и сценарий контента\nФото/схема площадки, если уже есть")) as $line) : ?><li><?php echo esc_html($line); ?></li><?php endforeach; ?></ul></div>
            <form class="contact-form request-form" data-form-id="contacts">
                <input type="hidden" name="source" value="<?php echo esc_url(get_permalink() ?: home_url('/contacts/')); ?>">
                <input type="hidden" name="form_id" value="contacts">
                <div class="contact-form-head"><span class="eyebrow">Заявка</span><h2>Поможем выбрать LED экран под вашу площадку</h2><p>Оставьте контакты, и специалист подготовит предварительный расчет по размеру, шагу пикселя, яркости и условиям монтажа.</p></div>
                <label><span>Имя</span><input type="text" name="name" placeholder="Как к вам обращаться" required></label>
                <label><span>Телефон</span><input type="tel" name="phone" placeholder="+7 ___ ___ __ __" required></label>
                <label><span>Email</span><input type="email" name="email" placeholder="info@example.com"></label>
                <label><span>Задача</span><select name="task"><option>Уличный экран</option><option>Интерьерный экран</option><option>Экран для сцены</option><option>Micro LED / All-in-One</option><option>Сервисный вопрос</option><option>Нужна консультация</option></select></label>
                <label class="contact-form-wide"><span>Комментарий</span><textarea name="message" placeholder="Опишите площадку, размер, задачу или вопрос"></textarea></label>
                <button class="btn btn-primary" type="submit">Отправить заявку</button>
                <p class="form-status" aria-live="polite"></p>
            </form>
        </div>
    </section>
    <section class="section section-dark"><div class="container"><div class="section-head light"><span class="eyebrow"><?php echo esc_html(led_pro_meta('dark_eyebrow', 'Маршрут обращения')); ?></span><h2><?php echo esc_html(led_pro_meta('dark_title', 'Что происходит после заявки')); ?></h2></div><div class="support-route"><?php foreach ($route as $item) : ?><article><span><?php echo esc_html($item['number'] ?? ''); ?></span><h3><?php echo esc_html($item['title'] ?? ''); ?></h3><p><?php echo esc_html($item['text'] ?? ''); ?></p></article><?php endforeach; ?></div></div></section>

<?php else : ?>
    <section class="page-hero section-dark"><div class="container page-hero-grid"><div><span class="eyebrow">LED Pro</span><h1><?php the_title(); ?></h1></div><div class="page-hero-card"><span>WordPress</span><strong>Эту страницу можно заполнить в админке</strong></div></div></section>
    <section class="section"><div class="container"><?php while (have_posts()) : the_post(); the_content(); endwhile; ?></div></section>
<?php endif; ?>
</main>

<?php get_footer(); ?>
