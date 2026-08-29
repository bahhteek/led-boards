<?php
/**
 * Страница с тем же содержимым, что архив «Продукты» (/products/).
 *
 * Template Name: Каталог продуктов
 *
 * Создайте страницу «Продукция», назначьте этот шаблон. Ярлык лучше не делать
 * «products» — он зарезервирован под архив типа записей; используйте например produkciya.
 */

get_header();
get_template_part('template-parts/catalog', 'led-products');
get_footer();
