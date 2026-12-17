<?php
/**
 * VANTIX MACHINERY - Complete Tabbed Site Settings & Template-Specific Page Editors
 */
if (!defined('ABSPATH')) exit;

function vx_is_structured_page($post) {
    if (!$post || $post->post_type !== 'page') return false;
    $tpl = get_page_template_slug($post->ID);
    if (in_array($tpl, ['page-about.php', 'page-products.php', 'page-services.php', 'page-spare-parts.php', 'page-contact.php'], true)) {
        return true;
    }
    if ((int) $post->ID === (int) get_option('page_on_front') || in_array($post->post_name, ['home', 'home-ar'], true)) {
        return true;
    }
    if (in_array($post->post_name, ['about-us', 'about-us-ar', 'products', 'products-ar', 'services', 'services-ar', 'spare-parts', 'spare-parts-ar', 'contact-us', 'contact-us-ar'], true)) {
        return true;
    }
    return false;
}

function vx_detect_page_kind($post) {
    $tpl = get_page_template_slug($post->ID);
    $map = [
        'page-about.php'       => 'about',
        'page-products.php'    => 'products',
        'page-services.php'    => 'services',
        'page-spare-parts.php' => 'spare-parts',
        'page-contact.php'     => 'contact',
    ];
    if (isset($map[$tpl])) return $map[$tpl];
    $slug = $post->post_name;
    if ((int) $post->ID === (int) get_option('page_on_front') || strpos($slug, 'home') === 0) return 'home';
    if (strpos($slug, 'about') === 0) return 'about';
    if (strpos($slug, 'product') === 0) return 'products';
    if (strpos($slug, 'service') === 0) return 'services';
    if (strpos($slug, 'spare') === 0) return 'spare-parts';
    if (strpos($slug, 'contact') === 0) return 'contact';
    return 'generic';
}

// Hide blank Gutenberg canvas on the 6 structured VANTIX pages so client goes straight to visual section fields
add_filter('use_block_editor_for_post', function ($use, $post) {
    return vx_is_structured_page($post) ? false : $use;
}, 10, 2);

add_action('edit_form_after_title', function ($post) {
    if (vx_is_structured_page($post)) {
        remove_post_type_support('page', 'editor');
        echo '<div style="margin:10px 0 6px;padding:10px 14px;background:#F4F7FA;border:1px solid #DCE4EE;border-left:4px solid #EC6E1D;border-radius:4px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">';
        echo '<span><strong>VANTIX Structured Editor</strong> — Edit every headline, text, image, pillar, and button below, then click <strong>Update</strong> on the right.</span>';
        echo '<a class="button" href="'.esc_url(admin_url('index.php')).'">&larr; Back to VANTIX Overview</a>';
        echo '</div>';
    }
});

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
                var frame = wp.media({ title: 'Select File / Image', multiple: false, library: { type: mode === 'all' ? '' : mode } });
                frame.on('select', function(){
                    var att = frame.state().get('selection').first().toJSON();
                    target.val(mode === 'url' ? att.url : att.id);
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
        'footer_tagline', 'footer_tagline_ar', 'whatsapp',
        'footer_acro', 'footer_acro_ar', 'footer_contact_title', 'footer_contact_title_ar',
        'footer_links_title', 'footer_links_title_ar'
    ];
    foreach ($text_keys as $k) {
        $out[$k] = isset($in[$k]) ? sanitize_text_field($in[$k]) : '';
    }
    $raw_email = isset($in['contact_email']) ? preg_replace('/^mailto:\s*/i', '', trim((string) $in['contact_email'])) : '';
    $out['contact_email'] = $raw_email !== '' ? sanitize_email($raw_email) : 'sales@vantixmachinery.com';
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
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:10px">
            <div>
                <h1 style="margin:0">VANTIX MACHINERY — Global Settings (EN &amp; العربية)</h1>
                <p class="description" style="margin:4px 0 0">Edit logo, colors, contact details, header/footer labels, and social links.</p>
            </div>
            <a class="button button-secondary" href="<?php echo esc_url(admin_url('index.php')); ?>">&larr; Back to VANTIX Control Hub</a>
        </div>

        <nav class="nav-tab-wrapper" style="margin-bottom:16px">
            <a href="#tab-brand" class="nav-tab nav-tab-active" data-vxtab="tab-brand"><span class="dashicons dashicons-art" style="vertical-align:text-bottom"></span> Brand Logo &amp; Colors</a>
            <a href="#tab-contact" class="nav-tab" data-vxtab="tab-contact"><span class="dashicons dashicons-phone" style="vertical-align:text-bottom"></span> Contact Info &amp; Social</a>
            <a href="#tab-copy" class="nav-tab" data-vxtab="tab-copy"><span class="dashicons dashicons-text-page" style="vertical-align:text-bottom"></span> Header, Footer &amp; Buttons</a>
        </nav>

        <form method="post" action="options.php">
            <?php settings_fields('vantix_settings_group'); ?>
            <style>
                .vx-adm-card{background:#fff;border:1px solid #d0d7de;border-radius:8px;padding:20px 24px;max-width:860px;margin-bottom:18px}
                .vx-adm-card h2{margin-top:0;border-bottom:1px solid #eef2f6;padding-bottom:10px;font-size:16px;color:#0B2545}
                .vx-fld-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
                .vx-fld{margin-bottom:14px}
                .vx-fld label{display:block;font-weight:600;margin-bottom:4px;color:#132238}
                .vx-fld input[type=text],.vx-fld input[type=email],.vx-fld input[type=url]{width:100%}
                @media(max-width:780px){.vx-fld-row{grid-template-columns:1fr}}
            </style>

            <div class="vx-adm-card vx-tab-pane" id="tab-brand">
                <h2>Brand Identity &amp; Theme Colors (الشعار والألوان)</h2>
                <div class="vx-fld-row">
                    <div class="vx-fld">
                        <label>Custom Header Logo (optional — empty uses official vector VANTIX logo)</label>
                        <input type="hidden" id="vx_logo_h" name="vantix_settings[logo_header_id]" value="<?php echo esc_attr($o['logo_header_id'] ?? 0); ?>">
                        <button type="button" class="button vx-media-btn" data-target="vx_logo_h" data-preview="vx_logo_h_prev" data-type="image">Choose Logo</button>
                        <button type="button" class="button vx-media-clear" data-target="vx_logo_h" data-preview="vx_logo_h_prev">Reset to Vector Logo</button>
                        <div id="vx_logo_h_prev" style="margin-top:8px">
                            <?php if (!empty($o['logo_header_id'])) echo wp_get_attachment_image((int)$o['logo_header_id'], 'medium', false, ['style'=>'max-height:48px']); ?>
                        </div>
                    </div>
                    <div class="vx-fld">
                        <label>Custom Footer Logo (White / Dark bg)</label>
                        <input type="hidden" id="vx_logo_f" name="vantix_settings[logo_footer_id]" value="<?php echo esc_attr($o['logo_footer_id'] ?? 0); ?>">
                        <button type="button" class="button vx-media-btn" data-target="vx_logo_f" data-preview="vx_logo_f_prev" data-type="image">Choose Logo</button>
                        <button type="button" class="button vx-media-clear" data-target="vx_logo_f" data-preview="vx_logo_f_prev">Reset</button>
                        <div id="vx_logo_f_prev" style="margin-top:8px;background:#0B2545;padding:6px;display:inline-block;border-radius:4px">
                            <?php if (!empty($o['logo_footer_id'])) echo wp_get_attachment_image((int)$o['logo_footer_id'], 'medium', false, ['style'=>'max-height:48px']); ?>
                        </div>
                    </div>
                </div>
                <div class="vx-fld-row">
                    <div class="vx-fld"><label>Primary Navy</label><input type="text" class="vx-color-field" name="vantix_settings[color_navy]" value="<?php echo esc_attr($o['color_navy'] ?? '#0B2545'); ?>"></div>
                    <div class="vx-fld"><label>Deep Navy (Dark Bands / Topbar)</label><input type="text" class="vx-color-field" name="vantix_settings[color_navy_dark]" value="<?php echo esc_attr($o['color_navy_dark'] ?? '#071A33'); ?>"></div>
                    <div class="vx-fld"><label>Accent Orange</label><input type="text" class="vx-color-field" name="vantix_settings[color_orange]" value="<?php echo esc_attr($o['color_orange'] ?? '#EC6E1D'); ?>"></div>
                    <div class="vx-fld"><label>Light Section Surface</label><input type="text" class="vx-color-field" name="vantix_settings[color_surface]" value="<?php echo esc_attr($o['color_surface'] ?? '#F4F7FA'); ?>"></div>
                </div>
            </div>

            <div class="vx-adm-card vx-tab-pane" id="tab-contact">
                <h2>Contact Info &amp; Social Channels (بيانات التواصل والسوشيال)</h2>
                <div class="vx-fld-row">
                    <div class="vx-fld"><label>Email</label><input type="email" name="vantix_settings[contact_email]" value="<?php echo esc_attr($o['contact_email'] ?? 'sales@vantixmachinery.com'); ?>"></div>
                    <div class="vx-fld"><label>Telephone</label><input type="text" name="vantix_settings[contact_phone]" value="<?php echo esc_attr($o['contact_phone'] ?? '+20 100 123 4567'); ?>"></div>
                    <div class="vx-fld"><label>Address (English)</label><input type="text" name="vantix_settings[address]" value="<?php echo esc_attr($o['address'] ?? 'Industrial Zone, Cairo, Egypt'); ?>"></div>
                    <div class="vx-fld"><label>العنوان (Arabic)</label><input type="text" dir="rtl" name="vantix_settings[address_ar]" value="<?php echo esc_attr($o['address_ar'] ?? 'المنطقة الصناعية، القاهرة، مصر'); ?>"></div>
                    <div class="vx-fld"><label>WhatsApp Number (digits with country code)</label><input type="text" name="vantix_settings[whatsapp]" value="<?php echo esc_attr($o['whatsapp'] ?? '201001234567'); ?>"></div>
                    <div class="vx-fld"><label>LinkedIn URL</label><input type="url" name="vantix_settings[linkedin_url]" value="<?php echo esc_attr($o['linkedin_url'] ?? 'https://www.linkedin.com'); ?>"></div>
                    <div class="vx-fld"><label>YouTube URL</label><input type="url" name="vantix_settings[youtube_url]" value="<?php echo esc_attr($o['youtube_url'] ?? 'https://www.youtube.com'); ?>"></div>
                </div>
            </div>

            <div class="vx-adm-card vx-tab-pane" id="tab-copy">
                <h2>Header, Footer &amp; Global Bilingual Texts (النصوص الثابتة والفوتر)</h2>
                <div class="vx-fld-row">
                    <div class="vx-fld"><label>Topbar &amp; Footer Tagline (EN)</label><input type="text" name="vantix_settings[tagline]" value="<?php echo esc_attr($o['tagline'] ?? 'Your Partner in Industrial Solutions'); ?>"></div>
                    <div class="vx-fld"><label>الشعار النصي للشركة (AR)</label><input type="text" dir="rtl" name="vantix_settings[tagline_ar]" value="<?php echo esc_attr($o['tagline_ar'] ?? 'شريكك في الحلول الصناعية'); ?>"></div>
                    <div class="vx-fld"><label>Header CTA Button (EN)</label><input type="text" name="vantix_settings[quote_btn]" value="<?php echo esc_attr($o['quote_btn'] ?? 'Request a Quote'); ?>"></div>
                    <div class="vx-fld"><label>زر طلب عرض سعر (AR)</label><input type="text" dir="rtl" name="vantix_settings[quote_btn_ar]" value="<?php echo esc_attr($o['quote_btn_ar'] ?? 'اطلب عرض سعر'); ?>"></div>
                    <div class="vx-fld"><label>Footer Values Bar (EN)</label><input type="text" name="vantix_settings[footer_acro]" value="<?php echo esc_attr($o['footer_acro'] ?? 'VALUE • ADVANCED • NETWORK • TECHNOLOGY • INDUSTRIAL • EXCELLENCE'); ?>"></div>
                    <div class="vx-fld"><label>شريط القيم بالفوتر (AR)</label><input type="text" dir="rtl" name="vantix_settings[footer_acro_ar]" value="<?php echo esc_attr($o['footer_acro_ar'] ?? 'VALUE • ADVANCED • NETWORK • TECHNOLOGY • INDUSTRIAL • EXCELLENCE'); ?>"></div>
                    <div class="vx-fld"><label>Footer Contact Heading (EN)</label><input type="text" name="vantix_settings[footer_contact_title]" value="<?php echo esc_attr($o['footer_contact_title'] ?? 'Contact Us'); ?>"></div>
                    <div class="vx-fld"><label>عنوان عمود التواصل (AR)</label><input type="text" dir="rtl" name="vantix_settings[footer_contact_title_ar]" value="<?php echo esc_attr($o['footer_contact_title_ar'] ?? 'تواصل معنا'); ?>"></div>
                    <div class="vx-fld"><label>Footer Quick Links Heading (EN)</label><input type="text" name="vantix_settings[footer_links_title]" value="<?php echo esc_attr($o['footer_links_title'] ?? 'Quick Links'); ?>"></div>
                    <div class="vx-fld"><label>عنوان الروابط السريعة (AR)</label><input type="text" dir="rtl" name="vantix_settings[footer_links_title_ar]" value="<?php echo esc_attr($o['footer_links_title_ar'] ?? 'روابط سريعة'); ?>"></div>
                    <div class="vx-fld"><label>Newsletter Title (EN)</label><input type="text" name="vantix_settings[newsletter_title]" value="<?php echo esc_attr($o['newsletter_title'] ?? 'Subscribe to Our Newsletter'); ?>"></div>
                    <div class="vx-fld"><label>عنوان النشرة البريدية (AR)</label><input type="text" dir="rtl" name="vantix_settings[newsletter_title_ar]" value="<?php echo esc_attr($o['newsletter_title_ar'] ?? 'اشترك في نشرتنا البريدية'); ?>"></div>
                    <div class="vx-fld"><label>Newsletter Subtext (EN)</label><input type="text" name="vantix_settings[newsletter_sub]" value="<?php echo esc_attr($o['newsletter_sub'] ?? 'Stay updated with our latest machinery and industrial news.'); ?>"></div>
                    <div class="vx-fld"><label>وصف النشرة البريدية (AR)</label><input type="text" dir="rtl" name="vantix_settings[newsletter_sub_ar]" value="<?php echo esc_attr($o['newsletter_sub_ar'] ?? 'تابع أحدث الماكينات والحلول الدوائية لدينا.'); ?>"></div>
                    <div class="vx-fld"><label>Copyright (EN)</label><input type="text" name="vantix_settings[copyright]" value="<?php echo esc_attr($o['copyright'] ?? '© 2026 VANTIX MACHINERY. All Rights Reserved.'); ?>"></div>
                    <div class="vx-fld"><label>حقوق النشر (AR)</label><input type="text" dir="rtl" name="vantix_settings[copyright_ar]" value="<?php echo esc_attr($o['copyright_ar'] ?? '© 2026 فانتيكس للماكينات. جميع الحقوق محفوظة.'); ?>"></div>
                </div>
            </div>

            <?php submit_button('Save All VANTIX Settings'); ?>
        </form>
        <script>
        (function(){
            var tabs = document.querySelectorAll('.nav-tab[data-vxtab]');
            var panes = document.querySelectorAll('.vx-tab-pane');
            function showTab(id){
                if(!document.getElementById(id)) return;
                panes.forEach(function(p){ p.style.display = (p.id === id) ? 'block' : 'none'; });
                tabs.forEach(function(t){ t.classList.toggle('nav-tab-active', t.getAttribute('data-vxtab') === id); });
            }
            tabs.forEach(function(t){
                t.addEventListener('click', function(e){
                    e.preventDefault();
                    var id = t.getAttribute('data-vxtab');
                    history.replaceState(null, '', '#' + id);
                    showTab(id);
                });
            });
            var initHash = location.hash ? location.hash.slice(1) : 'tab-brand';
            showTab(document.getElementById(initHash) ? initHash : 'tab-brand');
        })();
        </script>
    </div>
    <?php
}

// 2. Meta Boxes for Pages, Products, Services, Spare Parts, Projects
add_action('add_meta_boxes', function () {
    add_meta_box('vx_page_sections', 'VANTIX Page Sections & Content (تعديل أقسام الصفحة)', 'vx_render_page_metabox', 'page', 'normal', 'high');
    add_meta_box('vx_product_specs', 'Machine Specifications, Supplier & PDFs', 'vx_render_product_metabox', 'vantix_product', 'normal', 'high');
    add_meta_box('vx_project_media', 'Installation Video & Client Details', 'vx_render_project_metabox', 'vantix_project', 'normal', 'high');
    add_meta_box('vx_item_icon', 'Icon Selection', 'vx_render_icon_metabox', ['vantix_service', 'vantix_part'], 'side', 'default');
});

function vx_field_input($id, $label, $val, $type = 'text') {
    echo '<div style="margin-bottom:11px"><label style="display:block;font-weight:600;margin-bottom:4px;color:#132238" for="'.esc_attr($id).'">'.esc_html($label).'</label>';
    if ($type === 'textarea') {
        echo '<textarea id="'.esc_attr($id).'" name="vx_meta['.esc_attr($id).']" rows="3" style="width:100%">'.esc_textarea($val).'</textarea>';
    } elseif ($type === 'url_media') {
        echo '<div style="display:flex;gap:8px;align-items:center">';
        echo '<input type="text" id="'.esc_attr($id).'" name="vx_meta['.esc_attr($id).']" value="'.esc_attr($val).'" style="flex:1">';
        echo '<button type="button" class="button vx-media-btn" data-target="'.esc_attr($id).'" data-type="url">Choose Image / File</button>';
        echo '</div>';
    } else {
        echo '<input type="text" id="'.esc_attr($id).'" name="vx_meta['.esc_attr($id).']" value="'.esc_attr($val).'" style="width:100%">';
    }
    echo '</div>';
}

function vx_render_pair_rows($key, $raw_val, $defaults, $col1 = 'Title', $col2 = 'Description', $col3 = '') {
    $rows = vx_lines_pairs($raw_val, $defaults);
    $count = max(count($rows), count($defaults));
    echo '<div style="display:grid;gap:8px;margin-top:6px">';
    for ($i = 0; $i < $count; $i++) {
        $r = $rows[$i] ?? ($defaults[$i] ?? ['', '', '']);
        $cols = $col3 ? '80px 1fr 2fr' : ($col2 ? '1fr 1.6fr' : '1fr');
        echo '<div style="display:grid;grid-template-columns:'.$cols.';gap:8px;align-items:center;background:#F8FAFC;padding:8px;border:1px solid #E2E8F0;border-radius:5px">';
        echo '<input type="text" name="vx_rows['.esc_attr($key).']['.$i.'][0]" value="'.esc_attr($r[0] ?? '').'" placeholder="'.esc_attr($col1).'" style="width:100%">';
        if ($col2) echo '<input type="text" name="vx_rows['.esc_attr($key).']['.$i.'][1]" value="'.esc_attr($r[1] ?? '').'" placeholder="'.esc_attr($col2).'" style="width:100%">';
        if ($col3) echo '<input type="text" name="vx_rows['.esc_attr($key).']['.$i.'][2]" value="'.esc_attr($r[2] ?? '').'" placeholder="'.esc_attr($col3).'" style="width:100%">';
        echo '</div>';
    }
    echo '</div>';
}

function vx_sec_box($title, $cb) {
    echo '<div style="background:#fff;border:1px solid #DCE4EE;border-radius:6px;padding:14px 16px;margin-bottom:14px">';
    echo '<h3 style="margin:0 0 12px;padding-bottom:8px;border-bottom:1px solid #EEF2F6;color:#0B2545;font-size:14.5px">'.esc_html($title).'</h3>';
    $cb();
    echo '</div>';
}

function vx_render_page_metabox($post) {
    wp_nonce_field('vx_save_meta', 'vx_meta_nonce');
    $kind = vx_detect_page_kind($post);
    $is_ar = (strpos($post->post_name, '-ar') !== false) || (function_exists('pll_get_post_language') && pll_get_post_language($post->ID) === 'ar');
    $m = function ($k, $def = '') use ($post) {
        $v = get_post_meta($post->ID, $k, true);
        return ($v !== '' && $v !== null) ? $v : $def;
    };

    if ($kind === 'home') {
        vx_sec_box('1. Hero Banner & 3 Background Slides (القسم الرئيسي والصور المنزلقة)', function () use ($m) {
            echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">';
            vx_field_input('_vx_hero_title', 'Hero Title (wrap highlight word in *asterisks*)', $m('_vx_hero_title'));
            vx_field_input('_vx_hero_sub', 'Hero Subtitle', $m('_vx_hero_sub'));
            vx_field_input('_vx_hero_cta1', 'Primary Button Text', $m('_vx_hero_cta1'));
            vx_field_input('_vx_hero_cta2', 'Secondary Button Text', $m('_vx_hero_cta2'));
            echo '</div>';
            vx_field_input('_vx_hero_img', 'Hero Slide 1 Image URL', $m('_vx_hero_img'), 'url_media');
            vx_field_input('_vx_hero_slide_2', 'Hero Slide 2 Image URL (optional)', $m('_vx_hero_slide_2', '/wp-content/uploads/vantix-assets/products/sinagel-gelatin-cip.jpg'), 'url_media');
            vx_field_input('_vx_hero_slide_3', 'Hero Slide 3 Image URL (optional)', $m('_vx_hero_slide_3', '/wp-content/uploads/vantix-assets/products/biodeconta-isolator-gloves.jpg'), 'url_media');
        });

        vx_sec_box('2. About Overview & 3 Pillars (نبذة عن الشركة والركائز الثلاث)', function () use ($m, $is_ar) {
            echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">';
            vx_field_input('_vx_sec1_kicker', 'Section Kicker', $m('_vx_sec1_kicker'));
            vx_field_input('_vx_sec1_title', 'Section Heading', $m('_vx_sec1_title'));
            echo '</div>';
            vx_field_input('_vx_sec1_body', 'About Paragraph', $m('_vx_sec1_body'), 'textarea');
            echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">';
            vx_field_input('_vx_sec1_btn', 'Button Text (e.g., Learn More)', $m('_vx_sec1_btn', $is_ar ? 'اعرف المزيد' : 'Learn More'));
            vx_field_input('_vx_sec1_img', 'Facility Photo URL', $m('_vx_sec1_img'), 'url_media');
            echo '</div>';
            echo '<strong style="display:block;margin-top:8px">3 Right-Side Pillars (Title | Description)</strong>';
            $def_p = $is_ar ? [
                ['تكنولوجيا متطورة', 'أتمتة PLC ودقة سيرفو وتوافق مع معايير GMP.'],
                ['شراكة موثوقة', 'توريد شفاف وعلاقات عمل طويلة الأمد مع المصانع.'],
                ['دعم فني متخصص', 'دعم هندسي سريع وتوفير قطع الغيار والمستلزمات.'],
            ] : [
                ['Advanced Technology', 'PLC automation, servo precision, and GMP compliance.'],
                ['Reliable Partnership', 'Transparent sourcing and long-term factory support.'],
                ['Dedicated Support', 'Responsive technical guidance and spare parts supply.'],
            ];
            vx_render_pair_rows('_vx_home_pillars', $m('_vx_home_pillars'), $def_p, 'Pillar Title', 'Short Description');
        });

        vx_sec_box('3. Featured Machinery Showcase (قسم المنتجات والماكينات)', function () use ($m, $is_ar) {
            echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">';
            vx_field_input('_vx_prod_kicker', 'Products Kicker', $m('_vx_prod_kicker', $is_ar ? 'منتجاتنا' : 'OUR PRODUCTS'));
            vx_field_input('_vx_sec2_title', 'Products Heading', $m('_vx_sec2_title'));
            echo '</div>';
        });

        vx_sec_box('4. Services Split & 4 Mini Capabilities (قسم الخدمات المختصر)', function () use ($m, $is_ar) {
            echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">';
            vx_field_input('_vx_svc_kicker', 'Services Kicker', $m('_vx_svc_kicker', $is_ar ? 'خدماتنا' : 'OUR SERVICES'));
            vx_field_input('_vx_svc_title', 'Services Heading', $m('_vx_svc_title', $is_ar ? 'دعم متكامل طوال رحلتك الإنتاجية' : 'Complete Support Throughout Your Journey'));
            echo '</div>';
            vx_field_input('_vx_sec2_body', 'Services Description', $m('_vx_sec2_body'), 'textarea');
            echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">';
            vx_field_input('_vx_svc_btn', 'Services Button Text', $m('_vx_svc_btn', $is_ar ? 'كل الخدمات' : 'Our Services'));
            vx_field_input('_vx_sec2_img', 'Engineer Photo URL', $m('_vx_sec2_img'), 'url_media');
            echo '</div>';
            echo '<strong style="display:block;margin-top:8px">4 Service Highlight Icons Labels</strong>';
            $def_s = $is_ar ? [
                ['التركيب والتشغيل'], ['الدعم الفني'], ['برامج التدريب'], ['توريد قطع الغيار']
            ] : [
                ['Installation & Commissioning'], ['Technical Support'], ['Training Programs'], ['Spare Parts Supply']
            ];
            vx_render_pair_rows('_vx_home_svcs', $m('_vx_home_svcs'), $def_s, 'Service Label', '');
        });

        vx_sec_box('5. Field Projects Section & Why Choose VANTIX Band (توريدات العملاء + لماذا VANTIX)', function () use ($m, $is_ar) {
            echo '<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px">';
            vx_field_input('_vx_proj_kicker', 'Projects Kicker', $m('_vx_proj_kicker', $is_ar ? 'مشاريع وتركيبات فعلية' : 'PROVEN IN THE FIELD'));
            vx_field_input('_vx_proj_title', 'Projects Heading', $m('_vx_proj_title', $is_ar ? 'توريدات العملاء ولقطات التشغيل' : 'Customer Installations & Operation Reels'));
            vx_field_input('_vx_proj_btn', 'Projects Button Text', $m('_vx_proj_btn', $is_ar ? 'استعراض كل المعدات' : 'Browse All Equipment'));
            echo '</div><hr>';
            echo '<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px">';
            vx_field_input('_vx_cta_sub', 'Why Choose Kicker', $m('_vx_cta_sub'));
            vx_field_input('_vx_cta_title', 'Why Choose Heading', $m('_vx_cta_title'));
            vx_field_input('_vx_cta_btn', 'Why Choose Button Text', $m('_vx_cta_btn'));
            echo '</div>';
            echo '<strong style="display:block;margin-top:8px">4 Why Choose VANTIX Badges</strong>';
            $def_w = $is_ar ? [
                ['الجودة والموثوقية'], ['حلول عملية مبتكرة'], ['فريق هندسي خبير'], ['شراكات توريد عالمية']
            ] : [
                ['Quality & Reliability'], ['Innovative Solutions'], ['Expert Team'], ['Global Presence']
            ];
            vx_render_pair_rows('_vx_home_why', $m('_vx_home_why'), $def_w, 'Badge Label', '');
        });
        return;
    }

    vx_sec_box('1. Top Page Banner (بانر الصفحة العلوي)', function () use ($m) {
        echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">';
        vx_field_input('_vx_hero_title', 'Page Banner Title', $m('_vx_hero_title'));
        vx_field_input('_vx_hero_sub', 'Page Banner Subtitle', $m('_vx_hero_sub'));
        echo '</div>';
        vx_field_input('_vx_hero_img', 'Banner Background Image URL', $m('_vx_hero_img'), 'url_media');
    });

    if ($kind === 'about') {
        vx_sec_box('2. Our Story & 3 Core Pillars (قصتنا والركائز الأساسية)', function () use ($m, $is_ar) {
            echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">';
            vx_field_input('_vx_sec1_kicker', 'Story Kicker', $m('_vx_sec1_kicker'));
            vx_field_input('_vx_sec1_title', 'Story Heading', $m('_vx_sec1_title'));
            echo '</div>';
            vx_field_input('_vx_sec1_body', 'Story Copy', $m('_vx_sec1_body'), 'textarea');
            echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">';
            vx_field_input('_vx_sec1_btn', 'Button Text (scrolls to Mission)', $m('_vx_sec1_btn', $is_ar ? 'رسالتنا' : 'Our Mission'));
            vx_field_input('_vx_sec1_img', 'Facility Photo URL', $m('_vx_sec1_img'), 'url_media');
            echo '</div>';
            echo '<strong style="display:block;margin-top:8px">3 Core Pillars (Title | Description)</strong>';
            $def_ap = $is_ar ? [
                ['التميز الهندسي', 'معايير هندسية عالية في اختيار المعدات والتوافق مع اشتراطات GMP.'],
                ['شراكة طويلة الأمد', 'مبنية على التواصل الواضح والالتزام والدعم المستمر بعد التسليم.'],
                ['التركيز على العميل', 'كل ترشيح لمعدة أو مورد يبدأ بفهم احتياجات خط إنتاجك وأولوياتك.'],
            ] : [
                ['Engineering Excellence', 'High standards in equipment selection, GMP validation, and mechanical reliability.'],
                ['Long-Term Partnership', 'Built on clear communication, integrity, and dependable commercial follow-through.'],
                ['Customer Focus', 'Every supply recommendation starts by understanding your factory line and priorities.'],
            ];
            vx_render_pair_rows('_vx_about_pillars', $m('_vx_about_pillars'), $def_ap, 'Pillar Title', 'Description');
        });

        vx_sec_box('3. Our Vision & V-A-N-T-I-X 6 Values (الرؤية وقيم VANTIX الست)', function () use ($m, $is_ar) {
            echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">';
            vx_field_input('_vx_vision_kicker', 'Vision Kicker', $m('_vx_vision_kicker', $is_ar ? 'نظرتنا للمستقبل' : 'LOOKING AHEAD'));
            vx_field_input('_vx_sec2_title', 'Vision Heading', $m('_vx_sec2_title'));
            echo '</div>';
            vx_field_input('_vx_sec2_body', 'Vision Statement', $m('_vx_sec2_body'), 'textarea');
            vx_field_input('_vx_sec2_img', 'Vision Right-Side Image URL', $m('_vx_sec2_img'), 'url_media');
            echo '<hr><div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">';
            vx_field_input('_vx_values_kicker', 'Values Kicker', $m('_vx_values_kicker', $is_ar ? 'معنى اسم VANTIX' : 'THE MEANING BEHIND VANTIX'));
            vx_field_input('_vx_values_title', 'Values Heading', $m('_vx_values_title', $is_ar ? 'قيمنا المؤسسية' : 'Our Values'));
            echo '</div><strong>V-A-N-T-I-X 6 Values Cards (Letter | Value Word | Description)</strong>';
            $def_v = $is_ar ? [
                ['V', 'القيمة (VALUE)', 'خلق قيمة حقيقية من خلال منتجات مناسبة وحلول عملية تضع العميل أولاً.'],
                ['A', 'التطور (ADVANCED)', 'تشجيع التطور والتفكير الحديث والتحسين المستمر في الأداء.'],
                ['N', 'الشبكة (NETWORK)', 'بناء شبكة علاقات قوية مع العملاء والموردين العالميين والشركاء.'],
                ['T', 'التكنولوجيا (TECHNOLOGY)', 'توظيف الأتمتة والتكنولوجيا الحديثة لرفع كفاءة التشغيل الصناعي.'],
                ['I', 'الصناعة (INDUSTRIAL)', 'فهم عميق لتحديات ومتطلبات بيئات التصنيع الدوائي والصناعي.'],
                ['X', 'التميز (EXCELLENCE)', 'الالتزام بأعلى معايير الجودة والوضوح والاحترافية في كل تعامل.'],
            ] : [
                ['V', 'VALUE', 'Creating meaningful value through suitable products, practical solutions, and a customer-focused approach.'],
                ['A', 'ADVANCED', 'Encouraging progress, modern thinking, and continuous operational improvement.'],
                ['N', 'NETWORK', 'Building strong business connections with customers, international suppliers, and partners.'],
                ['T', 'TECHNOLOGY', 'Recognizing the role of modern automation and PLC technology in improving industrial operations.'],
                ['I', 'INDUSTRIAL', 'Understanding the technical needs and real-world challenges of manufacturing environments.'],
                ['X', 'EXCELLENCE', 'Striving for high standards in equipment quality, communication, and professional conduct.'],
            ];
            vx_render_pair_rows('_vx_about_values', $m('_vx_about_values'), $def_v, 'Letter', 'Word', 'Description');
        });

        vx_sec_box('4. Mission & Industries We Serve (الرسالة والقطاعات المستهدفة)', function () use ($m, $is_ar) {
            echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">';
            vx_field_input('_vx_cta_sub', 'Mission Kicker', $m('_vx_cta_sub'));
            vx_field_input('_vx_mission_head', 'Mission Heading', $m('_vx_mission_head', $is_ar ? 'توريد متمركز حول العميل وثقة مستدامة' : 'Customer-Focused Sourcing & Lasting Trust'));
            echo '</div>';
            vx_field_input('_vx_cta_title', 'Mission Statement', $m('_vx_cta_title'), 'textarea');
            echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">';
            vx_field_input('_vx_cta_btn', 'Button Text', $m('_vx_cta_btn'));
            vx_field_input('_vx_ind_title', 'Industries Box Heading', $m('_vx_ind_title', $is_ar ? 'القطاعات التي نخدمها' : 'Industries We Serve'));
            echo '</div>';
            $def_ind = $is_ar
                ? "مصانع الأدوية وإنتاج الكبسولات الجيلاتينية\nعمليات العزل المعقمة والغرف النظيفة\nمنشآت الإنتاج والتجهيز الصناعي\nالمصانع التي تتطلب قطع غيار ومستلزمات تشغيل أصلية"
                : "Pharmaceutical & Softgel Manufacturing\nSterile Isolator & Cleanroom Operations\nIndustrial Production & Processing Facilities\nManufacturing Plants Requiring Spare Parts & Supplies";
            vx_field_input('_vx_extra_bullets', 'Industries We Serve Checklist (one per line)', $m('_vx_extra_bullets', $def_ind), 'textarea');
        });
    } elseif ($kind === 'products') {
        vx_sec_box('2. Catalog Filter & Bottom Custom Solution CTA', function () use ($m, $is_ar) {
            echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">';
            vx_field_input('_vx_sec1_btn', '"All Machinery" Filter Label', $m('_vx_sec1_btn', $is_ar ? 'جميع الماكينات' : 'All Machinery'));
            vx_field_input('_vx_sec1_kicker', 'Search Box Placeholder', $m('_vx_sec1_kicker', $is_ar ? 'ابحث بالموديل أو الفئة أو المورد...' : 'Search model, category, or supplier...'));
            echo '</div><hr>';
            vx_field_input('_vx_cta_title', 'Bottom Banner Heading', $m('_vx_cta_title'));
            vx_field_input('_vx_cta_sub', 'Bottom Banner Subtext', $m('_vx_cta_sub'));
            vx_field_input('_vx_cta_btn', 'Bottom Banner Button Text', $m('_vx_cta_btn'));
            echo '<p class="description">To edit individual machines, specs, and PDFs, go to <strong>Products &amp; Machinery</strong> in the left menu.</p>';
        });
    } elseif ($kind === 'services') {
        vx_sec_box('2. Engineer Photo & Bottom Partner CTA', function () use ($m) {
            vx_field_input('_vx_sec1_img', 'Right-Side Engineer Image URL', $m('_vx_sec1_img'), 'url_media');
            echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">';
            vx_field_input('_vx_cta_title', 'Bottom Banner Text', $m('_vx_cta_title'));
            vx_field_input('_vx_cta_btn', 'Bottom Button Text', $m('_vx_cta_btn'));
            echo '</div><p class="description">To edit the 6 Service cards, go to <strong>Services</strong> in the left menu.</p>';
        });
    } elseif ($kind === 'spare-parts') {
        vx_sec_box('2. Original Spare Parts Content & Checklist', function () use ($m, $is_ar) {
            echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">';
            vx_field_input('_vx_sec1_kicker', 'Section Kicker', $m('_vx_sec1_kicker', $is_ar ? 'مكونات أصلية مضمونة' : 'GENUINE COMPONENTS'));
            vx_field_input('_vx_sec1_title', 'Main Heading', $m('_vx_sec1_title'));
            echo '</div>';
            vx_field_input('_vx_sec1_body', 'Main Description', $m('_vx_sec1_body'), 'textarea');
            vx_field_input('_vx_sec1_img', 'Spare Parts Studio Photo URL', $m('_vx_sec1_img'), 'url_media');
            vx_field_input('_vx_extra_bullets', 'Checkmark Highlights (one per line)', $m('_vx_extra_bullets'), 'textarea');
            echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">';
            vx_field_input('_vx_cta_btn', 'Request Quote Button Text', $m('_vx_cta_btn'));
            vx_field_input('_vx_sec2_title', 'Bottom Categories Heading', $m('_vx_sec2_title', $is_ar ? 'أبرز فئات قطع الغيار والمستلزمات' : 'Key Spare Parts & Consumable Categories'));
            echo '</div>';
        });
    } elseif ($kind === 'contact') {
        vx_sec_box('2. Contact Details Intro & Form Headings', function () use ($m, $is_ar) {
            vx_field_input('_vx_sec1_title', 'Left Column Heading (Get in Touch)', $m('_vx_sec1_title'));
            vx_field_input('_vx_sec1_body', 'Left Column Intro Copy', $m('_vx_sec1_body'), 'textarea');
            echo '<div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">';
            vx_field_input('_vx_sec2_title', 'Form Heading', $m('_vx_sec2_title'));
            vx_field_input('_vx_cta_btn', 'Submit Button Text', $m('_vx_cta_btn', $is_ar ? 'إرسال الرسالة' : 'Send Message'));
            echo '</div><p class="description">Email, Phone, Address &amp; Social links are managed globally in <strong>VANTIX Settings &rarr; Contact Info</strong>.</p>';
        });
    } else {
        vx_sec_box('Page Extra Copy', function () use ($m) {
            vx_field_input('_vx_sec1_title', 'Section Heading', $m('_vx_sec1_title'));
            vx_field_input('_vx_sec1_body', 'Section Body', $m('_vx_sec1_body'), 'textarea');
        });
    }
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

    if (!empty($_POST['vx_rows']) && is_array($_POST['vx_rows'])) {
        foreach ($_POST['vx_rows'] as $k => $items) {
            $key = sanitize_key($k);
            $lines = [];
            if (is_array($items)) {
                foreach ($items as $cols) {
                    if (!is_array($cols)) continue;
                    $clean_cols = array_map(function ($c) { return str_replace('|', '/', sanitize_text_field($c)); }, $cols);
                    if (implode('', $clean_cols) !== '') {
                        $lines[] = implode(' | ', $clean_cols);
                    }
                }
            }
            update_post_meta($post_id, $key, implode("\n", $lines));
        }
    }

    if (!empty($_POST['vx_meta']) && is_array($_POST['vx_meta'])) {
        $textarea_keys = ['_vx_sec1_body', '_vx_sec2_body', '_vx_extra_bullets', '_vx_specs', '_vx_docs', '_vx_cta_title'];
        foreach ($_POST['vx_meta'] as $k => $v) {
            if ($k === '_vx_featured') continue;
            $key = sanitize_key($k);
            if (in_array($key, $textarea_keys, true)) {
                update_post_meta($post_id, $key, sanitize_textarea_field($v));
            } elseif (strpos($key, '_img') !== false || strpos($key, '_url') !== false || strpos($key, '_slide_') !== false) {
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
