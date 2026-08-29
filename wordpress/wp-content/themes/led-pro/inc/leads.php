<?php
/**
 * Lead form handling.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_ajax_led_pro_submit_lead', 'led_pro_submit_lead');
add_action('wp_ajax_nopriv_led_pro_submit_lead', 'led_pro_submit_lead');

function led_pro_submit_lead(): void
{
    check_ajax_referer('led_pro_lead', 'nonce');

    $name = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
    $phone = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $task = sanitize_text_field(wp_unslash($_POST['task'] ?? ''));
    $message = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));
    $source = esc_url_raw(wp_unslash($_POST['source'] ?? ''));
    $form_id = sanitize_key(wp_unslash($_POST['form_id'] ?? 'request'));

    if ($name === '' || $phone === '') {
        wp_send_json_error([
            'message' => 'Заполните имя и телефон.',
        ], 422);
    }

    $lead_id = wp_insert_post([
        'post_type' => 'led_lead',
        'post_status' => 'publish',
        'post_title' => sprintf('Заявка: %s, %s', $name, wp_date('d.m.Y H:i')),
    ], true);

    if (is_wp_error($lead_id)) {
        wp_send_json_error([
            'message' => 'Не удалось сохранить заявку. Попробуйте позже.',
        ], 500);
    }

    foreach ([
        'lead_name' => $name,
        'lead_phone' => $phone,
        'lead_email' => $email,
        'lead_task' => $task,
        'lead_message' => $message,
        'lead_source' => $source,
        'lead_form_id' => $form_id,
    ] as $key => $value) {
        update_post_meta($lead_id, $key, $value);
    }

    $admin_email = get_option('admin_email');
    $body = implode("\n", array_filter([
        'Новая заявка с сайта LED Pro',
        'Имя: ' . $name,
        'Телефон: ' . $phone,
        $email ? 'Email: ' . $email : '',
        $task ? 'Задача: ' . $task : '',
        $message ? 'Комментарий: ' . $message : '',
        $source ? 'Страница: ' . $source : '',
    ]));

    wp_mail($admin_email, 'Новая заявка LED Pro', $body);

    wp_send_json_success([
        'message' => 'Заявка отправлена',
        'lead_id' => $lead_id,
    ]);
}
