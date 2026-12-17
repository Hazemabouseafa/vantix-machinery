<?php
/**
 * VANTIX MACHINERY - Visual Icon-Driven Admin Dashboard Overview
 * Gives the client 1-click access from wp-admin Overview to edit literally every part of the site.
 */
if (!defined('ABSPATH')) exit;

function vx_admin_get_page_pair($slug_en) {
    $p = get_page_by_path($slug_en);
    if (!$p && $slug_en === 'home') {
        $fid = (int) get_option('page_on_front');
        if ($fid) $p = get_post($fid);
    }
    if (!$p) return ['en' => 0, 'ar' => 0, 'en_url' => home_url('/'), 'ar_url' => home_url('/ar/')];
    $en_id = $p->ID;
    $ar_id = function_exists('pll_get_post') ? (int) pll_get_post($en_id, 'ar') : 0;
    if (!$ar_id) {
        $ar_p = get_page_by_path($slug_en . '-ar');
        if ($ar_p) $ar_id = $ar_p->ID;
    }
    return [
        'en'     => $en_id,
        'ar'     => $ar_id,
        'en_url' => get_permalink($en_id),
        'ar_url' => $ar_id ? get_permalink($ar_id) : home_url('/ar/'),
    ];
}

// Clean up default WordPress Dashboard clutter and force our VANTIX Overview Hub visible
add_action('wp_dashboard_setup', function () {
    remove_action('welcome_panel', 'wp_welcome_panel');
    remove_meta_box('dashboard_quick_press', 'dashboard', 'side');
    remove_meta_box('dashboard_primary', 'dashboard', 'side');
    remove_meta_box('dashboard_activity', 'dashboard', 'normal');
    remove_meta_box('dashboard_right_now', 'dashboard', 'normal');
    remove_meta_box('dashboard_site_health', 'dashboard', 'normal');
});

add_action('load-index.php', function () {
    $uid = get_current_user_id();
    if ($uid && (int) get_user_meta($uid, 'show_welcome_panel', true) !== 1) {
        update_user_meta($uid, 'show_welcome_panel', 1);
    }
});

// Top Admin Bar shortcut back to the Visual Overview
add_action('admin_bar_menu', function ($bar) {
    if (!current_user_can('edit_posts')) return;
    $bar->add_node([
        'id'    => 'vx-overview-shortcut',
        'title' => '<span class="ab-icon dashicons dashicons-screenoptions"></span> VANTIX Control Hub',
        'href'  => admin_url('index.php'),
    ]);
}, 40);

// Render the Icon-Driven Control Center in Dashboard Overview
add_action('welcome_panel', function () {
    $c_prod  = wp_count_posts('vantix_product')->publish ?? 0;
    $c_svc   = wp_count_posts('vantix_service')->publish ?? 0;
    $c_part  = wp_count_posts('vantix_part')->publish ?? 0;
    $c_proj  = wp_count_posts('vantix_project')->publish ?? 0;
    $c_quote = wp_count_posts('vantix_quote')->publish ?? 0;
    $c_news  = wp_count_posts('vantix_subscriber')->publish ?? 0;
    $c_cat   = wp_count_terms(['taxonomy' => 'vantix_category', 'hide_empty' => false]);
    $c_sup   = wp_count_terms(['taxonomy' => 'vantix_supplier', 'hide_empty' => false]);

    $pages = [
        ['home',        'Home Page',        'الصفحة الرئيسية',     'Hero slides, About summary, Featured machinery, Services & Why VANTIX', 'dashicons-admin-home'],
        ['about-us',    'About Us Page',    'صفحة من نحن',         'Story, 3 Core Pillars, Vision, V-A-N-T-I-X 6 Values, Mission & Sectors', 'dashicons-building'],
        ['products',    'Products Page',    'صفحة المنتجات',       'Banner, Filter controls, Search placeholder & Custom Solution CTA', 'dashicons-products'],
        ['services',    'Services Page',    'صفحة الخدمات',        'Banner, Engineer photo & Partner CTA banner', 'dashicons-hammer'],
        ['spare-parts', 'Spare Parts Page', 'صفحة قطع الغيار',     'Original Spare Parts copy, Studio image, Highlights & CTA', 'dashicons-admin-tools'],
        ['contact-us',  'Contact Us Page',  'صفحة تواصل معنا',     'Support banner, Get in Touch heading & Quote Form labels', 'dashicons-email-alt'],
    ];
    ?>
    <style>
        #welcome-panel.welcome-panel { background: transparent; border: 0; box-shadow: none; margin: 12px 0 24px; padding: 0; }
        #welcome-panel .welcome-panel-close, #dashboard-widgets-wrap { display: none !important; }
        .vx-hub { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; color: #132238; }
        .vx-hub-banner {
            background: linear-gradient(125deg, #0B2545 0%, #071A33 72%, #EC6E1D 170%);
            color: #fff; border-radius: 10px; padding: 24px 28px;
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 18px;
            box-shadow: 0 10px 28px rgba(11, 37, 69, 0.16); margin-bottom: 24px;
        }
        .vx-hub-banner h2 { color: #fff; margin: 0 0 6px; font-size: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px; }
        .vx-hub-banner p { color: rgba(255,255,255,0.85); margin: 0; font-size: 14px; }
        .vx-hub-banner-actions { display: flex; flex-wrap: wrap; gap: 10px; }
        .vx-hbtn {
            display: inline-flex; align-items: center; gap: 6px; padding: 9px 15px; border-radius: 6px;
            font-weight: 600; font-size: 13px; text-decoration: none; transition: transform 140ms ease, background 140ms ease;
        }
        .vx-hbtn:hover { transform: translateY(-1px); }
        .vx-hbtn-orange { background: #EC6E1D; color: #fff !important; }
        .vx-hbtn-orange:hover { background: #D45D11; }
        .vx-hbtn-light { background: rgba(255,255,255,0.14); color: #fff !important; border: 1px solid rgba(255,255,255,0.28); }
        .vx-hbtn-light:hover { background: rgba(255,255,255,0.24); }

        .vx-sec-title {
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;
            margin: 26px 0 12px; padding-bottom: 8px; border-bottom: 2px solid #DCE4EE;
        }
        .vx-sec-title h3 { margin: 0; font-size: 16px; font-weight: 700; color: #0B2545; display: flex; align-items: center; gap: 8px; }
        .vx-sec-title span.vx-ar { color: #EC6E1D; font-weight: 700; font-size: 14px; }

        .vx-icon-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(245px, 1fr)); gap: 14px; }
        .vx-icard {
            background: #fff; border: 1px solid #DCE4EE; border-radius: 10px; padding: 16px;
            display: flex; flex-direction: column; justify-content: space-between; gap: 12px;
            box-shadow: 0 3px 10px rgba(11, 37, 69, 0.04);
            transition: border-color 150ms ease, box-shadow 150ms ease, transform 150ms ease;
        }
        .vx-icard:hover { border-color: #EC6E1D; box-shadow: 0 10px 22px rgba(11, 37, 69, 0.09); transform: translateY(-2px); }
        .vx-icard-top { display: flex; align-items: flex-start; gap: 12px; }
        .vx-iicon {
            width: 46px; height: 46px; border-radius: 10px; background: #F4F7FA; color: #0B2545;
            border: 1px solid #DCE4EE; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .vx-icard:hover .vx-iicon { background: #EC6E1D; color: #fff; border-color: #EC6E1D; }
        .vx-iicon .dashicons { font-size: 23px; width: 23px; height: 23px; }
        .vx-ihead { flex: 1; min-width: 0; }
        .vx-ititle { font-weight: 700; font-size: 14.5px; color: #0B2545; display: flex; align-items: center; justify-content: space-between; gap: 6px; }
        .vx-iar { font-size: 12.5px; color: #EC6E1D; font-weight: 700; margin-top: 2px; display: block; }
        .vx-idesc { font-size: 12.5px; color: #52637A; margin: 5px 0 0; line-height: 1.45; }
        .vx-badge {
            background: #0B2545; color: #fff; font-size: 11px; font-weight: 700;
            padding: 2px 7px; border-radius: 99px; flex-shrink: 0;
        }
        .vx-badge-orange { background: #EC6E1D; }
        .vx-iactions { display: flex; flex-wrap: wrap; gap: 6px; padding-top: 10px; border-top: 1px solid #EEF2F6; }
        .vx-act {
            display: inline-flex; align-items: center; gap: 4px; padding: 5px 10px; border-radius: 5px;
            font-size: 12px; font-weight: 600; text-decoration: none;
            background: #F4F7FA; color: #0B2545; border: 1px solid #DCE4EE;
        }
        .vx-act:hover { background: #0B2545; color: #fff; border-color: #0B2545; }
        .vx-act-primary { background: #0B2545; color: #fff; border-color: #0B2545; }
        .vx-act-primary:hover { background: #EC6E1D; border-color: #EC6E1D; color: #fff; }
        .vx-act-orange { background: #FFF4EC; color: #B84D0B; border-color: #F7C7A3; }
        .vx-act-orange:hover { background: #EC6E1D; color: #fff; border-color: #EC6E1D; }
    </style>

    <div class="vx-hub">
        <div class="vx-hub-banner">
            <div>
                <h2><span class="dashicons dashicons-admin-generic"></span> VANTIX MACHINERY — Complete Site Control Center</h2>
                <p>Click any icon below to edit texts, images, logos, colors, machines, PDFs, services, videos, or view quote requests. / لوحة التحكم السريعة لتعديل كل أجزاء الموقع بضغطة واحدة</p>
            </div>
            <div class="vx-hub-banner-actions">
                <a class="vx-hbtn vx-hbtn-orange" href="<?php echo esc_url(admin_url('admin.php?page=vantix-settings')); ?>"><span class="dashicons dashicons-admin-customizer"></span> Site Settings</a>
                <a class="vx-hbtn vx-hbtn-light" href="<?php echo esc_url(home_url('/')); ?>" target="_blank"><span class="dashicons dashicons-external"></span> View EN Site</a>
                <a class="vx-hbtn vx-hbtn-light" href="<?php echo esc_url(home_url('/ar/')); ?>" target="_blank"><span class="dashicons dashicons-external"></span> معاينة الموقع عربي</a>
            </div>
        </div>

        <!-- 1. Brand Identity, Colors, Contact & Navigation -->
        <div class="vx-sec-title">
            <h3><span class="dashicons dashicons-admin-appearance"></span> 1. Brand, Colors, Contact &amp; Menus</h3>
            <span class="vx-ar">الهوية البصرية والألوان وبيانات التواصل والقوائم</span>
        </div>
        <div class="vx-icon-grid">
            <?php
            $global_cards = [
                ['Logo & Brand Colors', 'تغيير الشعار والألوان', 'Header/footer custom logos, Navy, Orange & background colors', 'dashicons-art', admin_url('admin.php?page=vantix-settings#tab-brand'), 'Edit Logo & Colors'],
                ['Contact Info & Social', 'بيانات التواصل والسوشيال', 'Email, phone, WhatsApp, Cairo address (EN/AR), LinkedIn & YouTube', 'dashicons-phone', admin_url('admin.php?page=vantix-settings#tab-contact'), 'Edit Contact Info'],
                ['Header, Footer & Copy', 'النصوص الثابتة والفوتر', 'Topbar tagline, Quote CTA button, Newsletter, Footer links & copyright', 'dashicons-text-page', admin_url('admin.php?page=vantix-settings#tab-copy'), 'Edit Global Texts'],
                ['Navigation Menus', 'تعديل القوائم والروابط', 'Add, rename, or reorder links in Primary EN & Primary AR menus', 'dashicons-menu', admin_url('nav-menus.php'), 'Manage Menus'],
            ];
            foreach ($global_cards as [$t, $ar, $d, $ico, $url, $btn]) : ?>
                <div class="vx-icard">
                    <div class="vx-icard-top">
                        <div class="vx-iicon"><span class="dashicons <?php echo esc_attr($ico); ?>"></span></div>
                        <div class="vx-ihead">
                            <div class="vx-ititle"><?php echo esc_html($t); ?></div>
                            <span class="vx-iar"><?php echo esc_html($ar); ?></span>
                            <p class="vx-idesc"><?php echo esc_html($d); ?></p>
                        </div>
                    </div>
                    <div class="vx-iactions">
                        <a class="vx-act vx-act-primary" href="<?php echo esc_url($url); ?>"><span class="dashicons dashicons-edit"></span> <?php echo esc_html($btn); ?></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- 2. Website Pages (EN + AR direct edit links) -->
        <div class="vx-sec-title">
            <h3><span class="dashicons dashicons-welcome-widgets-menus"></span> 2. Website Pages &amp; Sections (EN &amp; العربية)</h3>
            <span class="vx-ar">تعديل نصوص وصور وأقسام كل صفحة في الموقع</span>
        </div>
        <div class="vx-icon-grid">
            <?php foreach ($pages as [$slug, $t, $ar, $d, $ico]) :
                $pair = vx_admin_get_page_pair($slug);
                $edit_en = $pair['en'] ? admin_url('post.php?post=' . $pair['en'] . '&action=edit') : admin_url('edit.php?post_type=page');
                $edit_ar = $pair['ar'] ? admin_url('post.php?post=' . $pair['ar'] . '&action=edit') : admin_url('edit.php?post_type=page');
            ?>
                <div class="vx-icard">
                    <div class="vx-icard-top">
                        <div class="vx-iicon"><span class="dashicons <?php echo esc_attr($ico); ?>"></span></div>
                        <div class="vx-ihead">
                            <div class="vx-ititle"><?php echo esc_html($t); ?></div>
                            <span class="vx-iar"><?php echo esc_html($ar); ?></span>
                            <p class="vx-idesc"><?php echo esc_html($d); ?></p>
                        </div>
                    </div>
                    <div class="vx-iactions">
                        <a class="vx-act vx-act-primary" href="<?php echo esc_url($edit_en); ?>">Edit EN</a>
                        <a class="vx-act vx-act-orange" href="<?php echo esc_url($edit_ar); ?>">تعديل AR</a>
                        <a class="vx-act" href="<?php echo esc_url($pair['en_url']); ?>" target="_blank">View</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- 3. Machinery Catalog, Services, Parts & Videos -->
        <div class="vx-sec-title">
            <h3><span class="dashicons dashicons-category"></span> 3. Machinery, Services, Spare Parts &amp; Videos</h3>
            <span class="vx-ar">إدارة الماكينات والفئات والخدمات وقطع الغيار والفيديوهات</span>
        </div>
        <div class="vx-icon-grid">
            <?php
            $content_cards = [
                ['Machines & Products', 'الماكينات والمنتجات', 'Add/edit machines, spec tables, PDF brochures & videos', 'dashicons-admin-tools', $c_prod, admin_url('edit.php?post_type=vantix_product'), admin_url('post-new.php?post_type=vantix_product'), '+ Add Machine'],
                ['Machine Categories', 'فئات الماكينات الـ 9', 'Manage Check Weighers, Softgel, Blistering, Inspection, etc.', 'dashicons-tag', is_wp_error($c_cat) ? 0 : (int)$c_cat, admin_url('edit-tags.php?taxonomy=vantix_category&post_type=vantix_product'), '', ''],
                ['Suppliers & Brands', 'الموردون والوكالات', 'Manage SINAGEL, Biodeconta & VANTIX Sourcing tags', 'dashicons-networking', is_wp_error($c_sup) ? 0 : (int)$c_sup, admin_url('edit-tags.php?taxonomy=vantix_supplier&post_type=vantix_product'), '', ''],
                ['Services Cards', 'بطاقات الخدمات', 'Edit the 6 engineering services, icons & descriptions', 'dashicons-hammer', $c_svc, admin_url('edit.php?post_type=vantix_service'), admin_url('post-new.php?post_type=vantix_service'), '+ Add Service'],
                ['Spare Parts Items', 'بنود قطع الغيار', 'Manage spare parts & consumables categories and icons', 'dashicons-sos', $c_part, admin_url('edit.php?post_type=vantix_part'), admin_url('post-new.php?post_type=vantix_part'), '+ Add Part'],
                ['Client Videos (EVA Pharma)', 'فيديوهات ومشاريع العملاء', 'Upload installation reels, client names & thumbnails', 'dashicons-video-alt3', $c_proj, admin_url('edit.php?post_type=vantix_project'), admin_url('post-new.php?post_type=vantix_project'), '+ Add Video'],
            ];
            foreach ($content_cards as [$t, $ar, $d, $ico, $cnt, $url, $add_url, $add_lbl]) : ?>
                <div class="vx-icard">
                    <div class="vx-icard-top">
                        <div class="vx-iicon"><span class="dashicons <?php echo esc_attr($ico); ?>"></span></div>
                        <div class="vx-ihead">
                            <div class="vx-ititle">
                                <span><?php echo esc_html($t); ?></span>
                                <span class="vx-badge"><?php echo (int) $cnt; ?></span>
                            </div>
                            <span class="vx-iar"><?php echo esc_html($ar); ?></span>
                            <p class="vx-idesc"><?php echo esc_html($d); ?></p>
                        </div>
                    </div>
                    <div class="vx-iactions">
                        <a class="vx-act vx-act-primary" href="<?php echo esc_url($url); ?>">Manage All</a>
                        <?php if ($add_url) : ?>
                            <a class="vx-act vx-act-orange" href="<?php echo esc_url($add_url); ?>"><?php echo esc_html($add_lbl); ?></a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- 4. Leads, Media Library, Languages & Admin Users -->
        <div class="vx-sec-title">
            <h3><span class="dashicons dashicons-chart-bar"></span> 4. Inquiries, Media Files, Languages &amp; Account</h3>
            <span class="vx-ar">الطلبات الواردة ومكتبة الملفات واللغات وإعدادات الحساب</span>
        </div>
        <div class="vx-icon-grid">
            <?php
            $ops_cards = [
                ['Quote Requests Inbox', 'طلبات عروض الأسعار', 'View all customer messages & machinery quote inquiries', 'dashicons-email-alt', $c_quote, true, admin_url('edit.php?post_type=vantix_quote'), 'Open Inbox'],
                ['Newsletter Subscribers', 'مشتركو النشرة البريدية', 'View email addresses subscribed via website footer', 'dashicons-megaphone', $c_news, false, admin_url('edit.php?post_type=vantix_subscriber'), 'View List'],
                ['Media, PDFs & Videos', 'مكتبة الصور والكتالوجات', 'Upload machine photos, brochures (PDF) & MP4 videos', 'dashicons-admin-media', null, false, admin_url('upload.php'), 'Open Media Library'],
                ['Languages & Profile', 'إدارة اللغات وكلمة المرور', 'Configure Polylang EN/AR or update admin password', 'dashicons-translation', null, false, admin_url('admin.php?page=mlang'), 'Languages', admin_url('profile.php'), 'Admin Password'],
            ];
            foreach ($ops_cards as $card) :
                [$t, $ar, $d, $ico, $cnt, $hot, $url, $btn] = $card;
                $url2 = $card[8] ?? '';
                $btn2 = $card[9] ?? '';
            ?>
                <div class="vx-icard">
                    <div class="vx-icard-top">
                        <div class="vx-iicon"><span class="dashicons <?php echo esc_attr($ico); ?>"></span></div>
                        <div class="vx-ihead">
                            <div class="vx-ititle">
                                <span><?php echo esc_html($t); ?></span>
                                <?php if ($cnt !== null) : ?>
                                    <span class="vx-badge<?php echo ($hot && $cnt > 0) ? ' vx-badge-orange' : ''; ?>"><?php echo (int) $cnt; ?></span>
                                <?php endif; ?>
                            </div>
                            <span class="vx-iar"><?php echo esc_html($ar); ?></span>
                            <p class="vx-idesc"><?php echo esc_html($d); ?></p>
                        </div>
                    </div>
                    <div class="vx-iactions">
                        <a class="vx-act vx-act-primary" href="<?php echo esc_url($url); ?>"><?php echo esc_html($btn); ?></a>
                        <?php if ($url2) : ?>
                            <a class="vx-act" href="<?php echo esc_url($url2); ?>"><?php echo esc_html($btn2); ?></a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
});
