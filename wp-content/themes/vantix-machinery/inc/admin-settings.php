<?php
/**
 * VANTIX MACHINERY - Admin Settings & Structured Page/Product Meta Boxes
 */
if (!defined('ABSPATH')) exit;

// Enqueue Media Uploader & Color Picker in Admin
add_action('admin_enqueue_scripts', function () {
    wp_enqueue_media();
    wp_enqueue_style('wp-color-picker');
    wp_enqueue_script('wp-color-picker');
    wp_add_inline_script('wp-color-picker', "
        jQuery(function($){
            $('.vx-color-field').wpColorPicker();
            $(document).on('click', '.vx-media-btn', function(e){
                e.preventDefault();
                var target = $('#' + $(this).data('target'));
                var preview = $('#' + $(this).data('preview'));
                var mode = $(this).data('type') || 'image';
                var frame = wp.media({ title: 'Select File', multiple: false, library: { type: mode === 'all' ? '' : mode } });
                frame.on('select', function(){
                    var att = frame.state().get('selection').first().toJSON();
                    if (mode === 'url') {
                        target.val(att.url);
                    } else {
                        target.val(att.id);
                    }
                    if (preview.length && att.url) {
                        if (att.type === 'image') preview.html('<img src=\"'+att.url+'\" style=\"max-height:56px;border-radius:6px;border:1px solid #d0d7de\">');
                        else preview.text(att.filename || att.url);
                    }
                });
                frame.open();
            });
            $(document).on('click', '.vx-media-clear', function(e){
                e.preventDefault();
                $('#' + $(this).data('target')).val('');
                $('#' + $(this).data('preview')).empty();
            });
        });
    ");
});

// 1. Top-level VANTIX Settings Admin Page
add_action('admin_menu', function () {
    add_menu_page(
        'VANTIX Settings',
        'VANTIX Settings',
        'manage_options',
        'vantix-settings',
        'vx_render_settings_page',
        'dashicons-admin-customizer',
        20
    );
});

add_action('admin_init', function () {
    register_setting('vantix_settings_group', 'vantix_settings', [
        'sanitize_callback' => 'vx_sanitize_settings',
    ]);
});

function vx_sanitize_settings($in) {
    $out = [];
    $text_keys = [
        'tagline', 'tagline_ar', 'contact_phone', 'address', 'address_ar',
        'quote_btn', 'quote_btn_ar', 'newsletter_title', 'newsletter_title_ar',
        'newsletter_sub', 'newsletter_sub_ar', 'copyright', 'copyright_ar',
        'footer_tagline', 'footer_tagline_ar', 'whatsapp'
    ];
    foreach ($text_keys as $k) {
        $out[$k] = isset($in[$k]) ? sanitize_text_field($in[$k]) : '';
    }
    $out['contact_email'] = isset($in['contact_email']) ? sanitize_email($in['contact_email']) : 'sales@vantixmachinery.com';
    foreach (['linkedin_url', 'youtube_url'] as $u) {
        $out[$u] = isset($in[$u]) ? esc_url_raw($in[$u]) : '';
    }
    foreach (['logo_header_id', 'logo_footer_id'] as $id) {
        $out[$id] = isset($in[$id]) ? absint($in[$id]) : 0;
    }
    $colors = ['color_navy' => '#0B2545', 'color_navy_dark' => '#071A33', 'color_orange' => '#EC6E1D', 'color_surface' => '#F4F7FA'];
    foreach ($colors as $ck => $def) {
        $val = isset($in[$ck]) ? sanitize_hex_color($in[$ck]) : '';
        $out[$ck] = $val ?: $def;
    }
    return $out;
}

function vx_render_settings_page() {
    $o = get_option('vantix_settings', []);
    ?>
    <div class="wrap">
        <h1>VANTIX MACHINERY — Site Settings (English &amp; العربية)</h1>
        <p class="description">Edit your brand logo, colors, contact details, header/footer labels, and social links in one place.</p>
        <form method="post" action="options.php">
            <?php settings_fields('vantix_settings_group'); ?>
            <style>
                .vx-adm-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(360px,1fr));gap:20px;margin-top:16px}
                .vx-adm-card{background:#fff;border:1px solid #d0d7de;border-radius:8px;padding:18px 20px}
                .vx-adm-card h2{margin-top:0;border-bottom:1px solid #eef2f6;padding-bottom:10px;font-size:16px}
                .vx-fld{margin-bottom:14px}
                .vx-fld label{display:block;font-weight:600;margin-bottom:4px}
                .vx-fld input[type=text],.vx-fld input[type=email],.vx-fld input[type=url]{width:100%;max-width:520px}
            </style>
            <div class="vx-adm-grid">
                <div class="vx-adm-card">
                    <h2>Brand Identity &amp; Colors</h2>
                    <div class="vx-fld">
                        <label>Custom Header Logo (optional — leave empty to use crisp vector VANTIX logo)</label>
                        <input type="hidden" id="vx_logo_h" name="vantix_settings[logo_header_id]" value="<?php echo esc_attr($o['logo_header_id'] ?? 0); ?>">
                        <button type="button" class="button vx-media-btn" data-target="vx_logo_h" data-preview="vx_logo_h_prev" data-type="image">Choose Logo</button>
                        <button type="button" class="button vx-media-clear" data-target="vx_logo_h" data-preview="vx_logo_h_prev">Reset to Vector Logo</button>
                        <div id="vx_logo_h_prev" style="margin-top:6px">
                            <?php if (!empty($o['logo_header_id'])) echo wp_get_attachment_image((int)$o['logo_header_id'], 'medium', false, ['style'=>'max-height:48px']); ?>
                        </div>
                    </div>
                    <div class="vx-fld">
                        <label>Custom Footer Logo (White / Dark bg)</label>
                        <input type="hidden" id="vx_logo_f" name="vantix_settings[logo_footer_id]" value="<?php echo esc_attr($o['logo_footer_id'] ?? 0); ?>">
                        <button type="button" class="button vx-media-btn" data-target="vx_logo_f" data-preview="vx_logo_f_prev" data-type="image">Choose Logo</button>
                        <button type="button" class="button vx-media-clear" data-target="vx_logo_f" data-preview="vx_logo_f_prev">Reset</button>
                        <div id="vx_logo_f_prev" style="margin-top:6px;background:#0B2545;padding:6px;display:inline-block;border-radius:4px">
                            <?php if (!empty($o['logo_footer_id'])) echo wp_get_attachment_image((int)$o['logo_footer_id'], 'medium', false, ['style'=>'max-height:48px']); ?>
                        </div>
                    </div>
                    <div class="vx-fld"><label>Primary Navy</label><input type="text" class="vx-color-field" name="vantix_settings[color_navy]" value="<?php echo esc_attr($o['color_navy'] ?? '#0B2545'); ?>"></div>
                    <div class="vx-fld"><label>Deep Navy (Dark Bands / Footer)</label><input type="text" class="vx-color-field" name="vantix_settings[color_navy_dark]" value="<?php echo esc_attr($o['color_navy_dark'] ?? '#071A33'); ?>"></div>
                    <div class="vx-fld"><label>Accent Orange</label><input type="text" class="vx-color-field" name="vantix_settings[color_orange]" value="<?php echo esc_attr($o['color_orange'] ?? '#EC6E1D'); ?>"></div>
                    <div class="vx-fld"><label>Light Section Surface</label><input type="text" class="vx-color-field" name="vantix_settings[color_surface]" value="<?php echo esc_attr($o['color_surface'] ?? '#F4F7FA'); ?>"></div>
                </div>

                <div class="vx-adm-card">
                    <h2>Contact Info &amp; Social Links</h2>
                    <div class="vx-fld"><label>Email</label><input type="email" name="vantix_settings[contact_email]" value="<?php echo esc_attr($o['contact_email'] ?? 'sales@vantixmachinery.com'); ?>"></div>
                    <div class="vx-fld"><label>Telephone</label><input type="text" name="vantix_settings[contact_phone]" value="<?php echo esc_attr($o['contact_phone'] ?? '+20 100 123 4567'); ?>"></div>
                    <div class="vx-fld"><label>WhatsApp Number (digits with country code)</label><input type="text" name="vantix_settings[whatsapp]" value="<?php echo esc_attr($o['whatsapp'] ?? '201001234567'); ?>"></div>
                    <div class="vx-fld"><label>Address (English)</label><input type="text" name="vantix_settings[address]" value="<?php echo esc_attr($o['address'] ?? 'Industrial Zone, Cairo, Egypt'); ?>"></div>
                    <div class="vx-fld"><label>العنوان (Arabic)</label><input type="text" dir="rtl" name="vantix_settings[address_ar]" value="<?php echo esc_attr($o['address_ar'] ?? 'المنطقة الصناعية، القاهرة، مصر'); ?>"></div>
                    <div class="vx-fld"><label>LinkedIn URL</label><input type="url" name="vantix_settings[linkedin_url]" value="<?php echo esc_attr($o['linkedin_url'] ?? 'https://www.linkedin.com'); ?>"></div>
                    <div class="vx-fld"><label>YouTube URL</label><input type="url" name="vantix_settings[youtube_url]" value="<?php echo esc_attr($o['youtube_url'] ?? 'https://www.youtube.com'); ?>"></div>
                </div>

                <div class="vx-adm-card">
                    <h2>Header, Footer &amp; Bilingual Copy</h2>
                    <div class="vx-fld"><label>Topbar Tagline (EN)</label><input type="text" name="vantix_settings[tagline]" value="<?php echo esc_attr($o['tagline'] ?? 'Your Partner in Industrial Solutions'); ?>"></div>
                    <div class="vx-fld"><label>نص الشريط العلوي (AR)</label><input type="text" dir="rtl" name="vantix_settings[tagline_ar]" value="<?php echo esc_attr($o['tagline_ar'] ?? 'شريكك الموثوق في الحلول الصناعية'); ?>"></div>
                    <div class="vx-fld"><label>Header CTA Button (EN)</label><input type="text" name="vantix_settings[quote_btn]" value="<?php echo esc_attr($o['quote_btn'] ?? 'Request a Quote'); ?>"></div>
                    <div class="vx-fld"><label>زر طلب عرض سعر (AR)</label><input type="text" dir="rtl" name="vantix_settings[quote_btn_ar]" value="<?php echo esc_attr($o['quote_btn_ar'] ?? 'اطلب عرض سعر'); ?>"></div>
                    <div class="vx-fld"><label>Newsletter Title (EN)</label><input type="text" name="vantix_settings[newsletter_title]" value="<?php echo esc_attr($o['newsletter_title'] ?? 'Subscribe to Our Newsletter'); ?>"></div>
                    <div class="vx-fld"><label>عنوان النشرة البريدية (AR)</label><input type="text" dir="rtl" name="vantix_settings[newsletter_title_ar]" value="<?php echo esc_attr($o['newsletter_title_ar'] ?? 'اشترك في نشرتنا البريدية'); ?>"></div>
                    <div class="vx-fld"><label>Newsletter Subtext (EN)</label><input type="text" name="vantix_settings[newsletter_sub]" value="<?php echo esc_attr($o['newsletter_sub'] ?? 'Stay updated with our latest machinery and industrial solutions.'); ?>"></div>
                    <div class="vx-fld"><label>وصف النشرة البريدية (AR)</label><input type="text" dir="rtl" name="vantix_settings[newsletter_sub_ar]" value="<?php echo esc_attr($o['newsletter_sub_ar'] ?? 'تابع أحدث الماكينات والحلول الصناعية لدينا.'); ?>"></div>
                    <div class="vx-fld"><label>Copyright (EN)</label><input type="text" name="vantix_settings[copyright]" value="<?php echo esc_attr($o['copyright'] ?? '© 2026 VANTIX MACHINERY. All Rights Reserved.'); ?>"></div>
                    <div class="vx-fld"><label>حقوق النشر (AR)</label><input type="text" dir="rtl" name="vantix_settings[copyright_ar]" value="<?php echo esc_attr($o['copyright_ar'] ?? '© 2026 فانتيكس للماكينات. جميع الحقوق محفوظة.'); ?>"></div>
                </div>
            </div>
            <?php submit_button('Save VANTIX Settings'); ?>
        </form>
    </div>
    <?php
}

// 2. Meta Boxes for Pages, Products, Services, Spare Parts, Projects
add_action('add_meta_boxes', function () {
    add_meta_box('vx_page_sections', 'VANTIX Page Content & Visuals (Editable)', 'vx_render_page_metabox', 'page', 'normal', 'high');
    add_meta_box('vx_product_specs', 'Machine Specifications, Supplier & PDFs', 'vx_render_product_metabox', 'vantix_product', 'normal', 'high');
    add_meta_box('vx_project_media', 'Installation Video & Client Details', 'vx_render_project_metabox', 'vantix_project', 'normal', 'high');
    add_meta_box('vx_item_icon', 'Icon Selection', 'vx_render_icon_metabox', ['vantix_service', 'vantix_part'], 'side', 'default');
});

function vx_field_input($id, $label, $val, $type = 'text') {
    echo '<div style="margin-bottom:12px"><label style="display:block;font-weight:600;margin-bottom:4px" for="'.esc_attr($id).'">'.esc_html($label).'</label>';
    if ($type === 'textarea') {
        echo '<textarea id="'.esc_attr($id).'" name="vx_meta['.esc_attr($id).']" rows="3" style="width:100%">'.esc_textarea($val).'</textarea>';
    } elseif ($type === 'url_media') {
        echo '<div style="display:flex;gap:8px;align-items:center">';
        echo '<input type="text" id="'.esc_attr($id).'" name="vx_meta['.esc_attr($id).']" value="'.esc_attr($val).'" style="flex:1">';
        echo '<button type="button" class="button vx-media-btn" data-target="'.esc_attr($id).'" data-type="url">Choose File / Image</button>';
        echo '</div>';
    } else {
        echo '<input type="text" id="'.esc_attr($id).'" name="vx_meta['.esc_attr($id).']" value="'.esc_attr($val).'" style="width:100%">';
    }
    echo '</div>';
}

function vx_render_page_metabox($post) {
    wp_nonce_field('vx_save_meta', 'vx_meta_nonce');
    $tpl = get_page_template_slug($post->ID);
    $m = function ($k) use ($post) { return get_post_meta($post->ID, $k, true); };
    echo '<p class="description">Edit any headline, subtitle, CTA label, image URL, or structured items for this page. Leave empty to use the built-in default copy.</p>';
    echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">';
    echo '<div>';
    vx_field_input('_vx_hero_title', 'Hero Title (wrap highlight word in *asterisks* e.g. *Healthier*)', $m('_vx_hero_title'));
    vx_field_input('_vx_hero_sub', 'Hero Subtitle / Tagline', $m('_vx_hero_sub'));
    vx_field_input('_vx_hero_cta1', 'Primary CTA Label', $m('_vx_hero_cta1'));
    vx_field_input('_vx_hero_cta2', 'Secondary CTA Label', $m('_vx_hero_cta2'));
    vx_field_input('_vx_hero_img', 'Hero Banner Image URL', $m('_vx_hero_img'), 'url_media');
    echo '</div><div>';
    vx_field_input('_vx_sec1_kicker', 'Section 1 Kicker / Eyebrow', $m('_vx_sec1_kicker'));
    vx_field_input('_vx_sec1_title', 'Section 1 Heading', $m('_vx_sec1_title'));
    vx_field_input('_vx_sec1_body', 'Section 1 Body Copy', $m('_vx_sec1_body'), 'textarea');
    vx_field_input('_vx_sec1_img', 'Section 1 Image URL', $m('_vx_sec1_img'), 'url_media');
    echo '</div></div><hr>';
    echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">';
    echo '<div>';
    vx_field_input('_vx_sec2_title', 'Section 2 Heading (Products / Vision / Features)', $m('_vx_sec2_title'));
    vx_field_input('_vx_sec2_body', 'Section 2 Description / Vision Text', $m('_vx_sec2_body'), 'textarea');
    vx_field_input('_vx_sec2_img', 'Section 2 Image URL', $m('_vx_sec2_img'), 'url_media');
    echo '</div><div>';
    vx_field_input('_vx_cta_title', 'Bottom Banner Heading (Why Choose / CTA)', $m('_vx_cta_title'));
    vx_field_input('_vx_cta_sub', 'Bottom Banner Subtitle / Kicker', $m('_vx_cta_sub'));
    vx_field_input('_vx_cta_btn', 'Bottom Banner Button Label', $m('_vx_cta_btn'));
    vx_field_input('_vx_extra_bullets', 'Extra Highlights / Checkmarks (one per line)', $m('_vx_extra_bullets'), 'textarea');
    echo '</div></div>';
}

function vx_render_product_metabox($post) {
    wp_nonce_field('vx_save_meta', 'vx_meta_nonce');
    $m = function ($k) use ($post) { return get_post_meta($post->ID, $k, true); };
    vx_field_input('_vx_model_code', 'Model / Series Code (e.g., YWJ250-IIIA, GISTOOL-100)', $m('_vx_model_code'));
    vx_field_input('_vx_short_desc', 'Short Card Summary (1-2 lines)', $m('_vx_short_desc'));
    vx_field_input('_vx_specs', 'Technical Specifications (Format: Parameter | Value — one per line)', $m('_vx_specs'), 'textarea');
    vx_field_input('_vx_docs', 'Attached PDF Catalogs / Certificates (Format: Label | URL — one per line)', $m('_vx_docs'), 'textarea');
    vx_field_input('_vx_video_url', 'Optional Product Video URL (.mp4)', $m('_vx_video_url'), 'url_media');
    $feat = $m('_vx_featured');
    echo '<label><input type="checkbox" name="vx_meta[_vx_featured]" value="1" '.checked($feat, '1', false).'> Show on Home Page Machinery Showcase</label>';
}

function vx_render_project_metabox($post) {
    wp_nonce_field('vx_save_meta', 'vx_meta_nonce');
    $m = function ($k) use ($post) { return get_post_meta($post->ID, $k, true); };
    vx_field_input('_vx_client_name', 'Client Name (e.g., EVA Pharma)', $m('_vx_client_name'));
    vx_field_input('_vx_client_loc', 'Location (e.g., Cairo, Egypt)', $m('_vx_client_loc'));
    vx_field_input('_vx_video_url', 'Installation Video (.mp4 URL)', $m('_vx_video_url'), 'url_media');
}

function vx_render_icon_metabox($post) {
    wp_nonce_field('vx_save_meta', 'vx_meta_nonce');
    $curr = get_post_meta($post->ID, '_vx_icon', true) ?: 'tools';
    $icons = ['tools', 'headset', 'training', 'gears', 'shield', 'bulb', 'chip', 'handshake', 'diamond', 'team', 'globe', 'network'];
    echo '<label for="_vx_icon" style="display:block;margin-bottom:6px;font-weight:600">Select Line Icon</label>';
    echo '<select id="_vx_icon" name="vx_meta[_vx_icon]" style="width:100%">';
    foreach ($icons as $ic) {
        echo '<option value="'.esc_attr($ic).'" '.selected($curr, $ic, false).'>'.esc_html(ucfirst($ic)).'</option>';
    }
    echo '</select>';
}

add_action('save_post', function ($post_id) {
    if (!isset($_POST['vx_meta_nonce']) || !wp_verify_nonce(sanitize_text_field($_POST['vx_meta_nonce']), 'vx_save_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $post_type = get_post_type($post_id);
    if ($post_type === 'vantix_product') {
        $feat = !empty($_POST['vx_meta']['_vx_featured']) ? '1' : '0';
        update_post_meta($post_id, '_vx_featured', $feat);
    }
    if (!empty($_POST['vx_meta']) && is_array($_POST['vx_meta'])) {
        foreach ($_POST['vx_meta'] as $k => $v) {
            if ($k === '_vx_featured') continue;
            $key = sanitize_key($k);
            if (in_array($key, ['_vx_sec1_body', '_vx_sec2_body', '_vx_extra_bullets', '_vx_specs', '_vx_docs'], true)) {
                update_post_meta($post_id, $key, sanitize_textarea_field($v));
            } elseif (strpos($key, '_img') !== false || strpos($key, '_url') !== false) {
                $clean = trim($v);
                if (strpos($clean, '/wp-content/') === 0) {
                    update_post_meta($post_id, $key, sanitize_text_field($clean));
                } else {
                    update_post_meta($post_id, $key, esc_url_raw($clean));
                }
            } else {
                update_post_meta($post_id, $key, sanitize_text_field($v));
            }
        }
    }
});
