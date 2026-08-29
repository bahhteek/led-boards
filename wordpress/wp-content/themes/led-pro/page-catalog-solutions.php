<?php
/**
 * Страница с тем же содержимым, что архив «Отрасли / решения».
 *
 * Template Name: Отрасли (каталог решений)
 *
 * Создайте страницу «Отрасли», назначьте этот шаблон. Ярлык лучше не делать
 * «solutions» — он может совпадать с rewrite архива led_solution; используйте например otrasli.
 */

get_header();
get_template_part('template-parts/catalog', 'led-solutions');
get_footer();
