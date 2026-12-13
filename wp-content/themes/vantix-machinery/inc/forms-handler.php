<?php
/**
 * VANTIX MACHINERY - Accessible Forms (Quote Request + Newsletter)
 */
if (!defined('ABSPATH')) exit;

function vx_process_quote_submission() {
    if (!isset($_POST['vx_quote_nonce']) || !wp_verify_nonce(sanitize_text_field($_POST['vx_quote_nonce']), 'vx_quote_action')) {
        return ['ok' => false, 'message' => vx_t('Security check failed. Please reload and try again.', 'فشل التحقق الأمني. يرجى تحديث الصفحة والمحاولة مرة أخرى.')];
    }
    if (!empty($_POST['vx_hp_url'])) {
        return ['ok' => true, 'message' => vx_t('Thank you. Your request has been received.', 'شكراً لك، تم استلام طلبك بنجاح.')];
    }

    $name    = sanitize_text_field($_POST['full_name'] ?? '');
    $company = sanitize_text_field($_POST['company'] ?? '');
    $email   = sanitize_email($_POST['email'] ?? '');
    $phone   = sanitize_text_field($_POST['phone'] ?? '');
    $product = sanitize_text_field($_POST['product'] ?? '');
    $message = sanitize_textarea_field($_POST['message'] ?? '');

    if (empty($name) || !is_email($email) || empty($message)) {
        return ['ok' => false, 'message' => vx_t('Please provide your full name, a valid email address, and your inquiry message.', 'يرجى إدخال الاسم بالكامل وبريد إلكتروني صحيح وتفاصيل الرسالة.')];
    }

    $title = $name . ($company ? " ({$company})" : '');
    $post_id = wp_insert_post([
        'post_type'    => 'vantix_quote',
        'post_status'  => 'publish',
        'post_title'   => $title,
        'post_content' => $message,
    ]);

    if (!is_wp_error($post_id)) {
        update_post_meta($post_id, '_vx_q_email', $email);
        update_post_meta($post_id, '_vx_q_phone', $phone);
        update_post_meta($post_id, '_vx_q_company', $company);
        update_post_meta($post_id, '_vx_q_product', $product);

        $to = vx_opt('contact_email', 'sales@vantixmachinery.com');
        $subject = '[VANTIX Inquiry] ' . $title . ($product ? ' — ' . $product : '');
        $body = "Name: {$name}\nCompany: {$company}\nEmail: {$email}\nPhone: {$phone}\nProduct/Topic: {$product}\n\nMessage:\n{$message}";
        @wp_mail($to, $subject, $body, ['Reply-To: ' . $email]);

        return ['ok' => true, 'message' => vx_t('Your inquiry has been received. Our engineering sales team will respond shortly.', 'تم استلام طلبك بنجاح. سيتواصل معك فريق المبيعات الهندسية قريباً.')];
    }

    return ['ok' => false, 'message' => vx_t('Unable to save your request right now. Please email us directly.', 'تعذر حفظ الطلب حالياً. يرجى مراسلتنا عبر البريد الإلكتروني.')];
}

function vx_process_newsletter_submission() {
    if (!isset($_POST['vx_news_nonce']) || !wp_verify_nonce(sanitize_text_field($_POST['vx_news_nonce']), 'vx_news_action')) {
        return ['ok' => false, 'message' => vx_t('Security verification failed.', 'فشل التحقق الأمني.')];
    }
    if (!empty($_POST['vx_hp_field'])) {
        return ['ok' => true, 'message' => vx_t('Subscribed successfully.', 'تم الاشتراك بنجاح.')];
    }
    $email = sanitize_email($_POST['newsletter_email'] ?? '');
    if (!is_email($email)) {
        return ['ok' => false, 'message' => vx_t('Please enter a valid email address.', 'يرجى إدخال بريد إلكتروني صحيح.')];
    }
    $existing = get_posts([
        'post_type'  => 'vantix_subscriber',
        'title'      => $email,
        'posts_per_page' => 1,
        'fields'     => 'ids',
    ]);
    if (empty($existing)) {
        wp_insert_post([
            'post_type'   => 'vantix_subscriber',
            'post_status' => 'publish',
            'post_title'  => $email,
        ]);
    }
    return ['ok' => true, 'message' => vx_t('Thank you for subscribing to VANTIX MACHINERY updates.', 'شكراً لاشتراكك في نشرة VANTIX MACHINERY.')];
}

// AJAX endpoints
add_action('wp_ajax_vx_submit_quote', 'vx_ajax_quote');
add_action('wp_ajax_nopriv_vx_submit_quote', 'vx_ajax_quote');
function vx_ajax_quote() {
    wp_send_json(vx_process_quote_submission());
}

add_action('wp_ajax_vx_subscribe_newsletter', 'vx_ajax_newsletter');
add_action('wp_ajax_nopriv_vx_subscribe_newsletter', 'vx_ajax_newsletter');
function vx_ajax_newsletter() {
    wp_send_json(vx_process_newsletter_submission());
}

// Non-JS POST fallbacks
add_action('admin_post_vx_quote_post', 'vx_handle_quote_post');
add_action('admin_post_nopriv_vx_quote_post', 'vx_handle_quote_post');
function vx_handle_quote_post() {
    $res = vx_process_quote_submission();
    $ref = wp_get_referer() ?: home_url('/');
    wp_safe_redirect(add_query_arg('vx_status', $res['ok'] ? 'sent' : 'err', $ref) . '#contact-form-box');
    exit;
}

add_action('admin_post_vx_news_post', 'vx_handle_news_post');
add_action('admin_post_nopriv_vx_news_post', 'vx_handle_news_post');
function vx_handle_news_post() {
    $res = vx_process_newsletter_submission();
    $ref = wp_get_referer() ?: home_url('/');
    wp_safe_redirect(add_query_arg('vx_news', $res['ok'] ? 'ok' : 'err', $ref) . '#vx-footer');
    exit;
}
