<?php
/**
 * VANTIX MACHINERY - Custom Post Types & Taxonomies
 */
if (!defined('ABSPATH')) exit;

add_action('init', function () {
    // 1. Products & Machinery
    register_post_type('vantix_product', [
        'labels' => [
            'name'          => __('Products & Machinery', 'vantix-machinery'),
            'singular_name' => __('Product', 'vantix-machinery'),
            'add_new_item'  => __('Add New Machine / Product', 'vantix-machinery'),
            'edit_item'     => __('Edit Machine / Product', 'vantix-machinery'),
        ],
        'public'             => true,
        'has_archive'        => false,
        'menu_icon'          => 'dashicons-admin-tools',
        'menu_position'      => 21,
        'supports'           => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'],
        'show_in_rest'       => true,
        'rewrite'            => ['slug' => 'machinery'],
    ]);

    register_taxonomy('vantix_category', ['vantix_product'], [
        'labels' => [
            'name'          => __('Machine Categories', 'vantix-machinery'),
            'singular_name' => __('Machine Category', 'vantix-machinery'),
        ],
        'public'       => true,
        'hierarchical' => true,
        'show_in_rest' => true,
        'show_admin_column' => true,
    ]);

    register_taxonomy('vantix_supplier', ['vantix_product'], [
        'labels' => [
            'name'          => __('Suppliers & Brands', 'vantix-machinery'),
            'singular_name' => __('Supplier', 'vantix-machinery'),
        ],
        'public'       => true,
        'hierarchical' => false,
        'show_in_rest' => true,
        'show_admin_column' => true,
    ]);

    // 2. Engineering Services
    register_post_type('vantix_service', [
        'labels' => [
            'name'          => __('Services', 'vantix-machinery'),
            'singular_name' => __('Service', 'vantix-machinery'),
        ],
        'public'        => true,
        'has_archive'   => false,
        'menu_icon'     => 'dashicons-hammer',
        'menu_position' => 22,
        'supports'      => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'],
        'show_in_rest'  => true,
    ]);

    // 3. Spare Parts
    register_post_type('vantix_part', [
        'labels' => [
            'name'          => __('Spare Parts', 'vantix-machinery'),
            'singular_name' => __('Spare Part', 'vantix-machinery'),
        ],
        'public'        => true,
        'has_archive'   => false,
        'menu_icon'     => 'dashicons-admin-generic',
        'menu_position' => 23,
        'supports'      => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'],
        'show_in_rest'  => true,
    ]);

    // 4. Customer Installations & Videos (e.g. EVA Pharma)
    register_post_type('vantix_project', [
        'labels' => [
            'name'          => __('Client Installations & Videos', 'vantix-machinery'),
            'singular_name' => __('Installation', 'vantix-machinery'),
        ],
        'public'        => true,
        'has_archive'   => false,
        'menu_icon'     => 'dashicons-video-alt3',
        'menu_position' => 24,
        'supports'      => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'],
        'show_in_rest'  => true,
    ]);

    // 5. Quote Requests Inbox (Admin only)
    register_post_type('vantix_quote', [
        'labels' => [
            'name'          => __('Quote Requests', 'vantix-machinery'),
            'singular_name' => __('Quote Request', 'vantix-machinery'),
        ],
        'public'       => false,
        'show_ui'      => true,
        'menu_icon'    => 'dashicons-email-alt',
        'menu_position'=> 25,
        'supports'     => ['title', 'editor'],
    ]);

    // 6. Newsletter Subscribers (Admin only)
    register_post_type('vantix_subscriber', [
        'labels' => [
            'name'          => __('Newsletter Subscribers', 'vantix-machinery'),
            'singular_name' => __('Subscriber', 'vantix-machinery'),
        ],
        'public'       => false,
        'show_ui'      => true,
        'menu_icon'    => 'dashicons-megaphone',
        'menu_position'=> 26,
        'supports'     => ['title'],
    ]);
});

// Admin Columns for Quote Requests
add_filter('manage_vantix_quote_posts_columns', function ($cols) {
    return [
        'cb'        => $cols['cb'],
        'title'     => __('Sender / Company', 'vantix-machinery'),
        'vx_email'  => __('Email', 'vantix-machinery'),
        'vx_phone'  => __('Phone', 'vantix-machinery'),
        'vx_item'   => __('Requested Item', 'vantix-machinery'),
        'date'      => $cols['date'],
    ];
});
add_action('manage_vantix_quote_posts_custom_column', function ($col, $post_id) {
    if ($col === 'vx_email') echo esc_html(get_post_meta($post_id, '_vx_q_email', true));
    if ($col === 'vx_phone') echo esc_html(get_post_meta($post_id, '_vx_q_phone', true));
    if ($col === 'vx_item')  echo esc_html(get_post_meta($post_id, '_vx_q_product', true) ?: '—');
}, 10, 2);
