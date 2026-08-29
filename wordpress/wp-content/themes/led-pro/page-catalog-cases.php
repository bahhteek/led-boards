<?php
/**
 * Страница с тем же видом, что архив «Кейсы».
 *
 * Template Name: Каталог кейсов
 *
 * Создайте страницу «Кейсы», назначьте этот шаблон. Ярлык лучше не делать
 * «cases» — он может совпадать с rewrite архива led_case; используйте например kejsy.
 */

get_header();
get_template_part('template-parts/catalog', 'led-cases');
get_footer();
