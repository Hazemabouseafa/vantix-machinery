<?php
/**
 * VANTIX MACHINERY - Bilingual (EN / AR) Demo & Catalog Seeder
 */
if (!defined('ABSPATH')) exit;

function vx_sideload_local_image($abs_path, $title = '') {
    if (!file_exists($abs_path)) return 0;
    $existing = get_posts([
        'post_type'      => 'attachment',
        'post_status'    => 'inherit',
        'meta_key'       => '_vx_source_basename',
        'meta_value'     => basename($abs_path),
        'posts_per_page' => 1,
        'fields'         => 'ids',
    ]);
    if (!empty($existing)) return (int) $existing[0];

    require_once ABSPATH . 'wp-admin/includes/image.php';
    $upload = wp_upload_dir();
    $dest_dir = trailingslashit($upload['path']);
    wp_mkdir_p($dest_dir);
    $fname = wp_unique_filename($dest_dir, basename($abs_path));
    $dest_file = $dest_dir . $fname;
    if (!@copy($abs_path, $dest_file)) return 0;

    $ftype = wp_check_filetype($fname, null);
    $attach_id = wp_insert_attachment([
        'post_mime_type' => $ftype['type'] ?: 'image/jpeg',
        'post_title'     => $title ?: pathinfo($fname, PATHINFO_FILENAME),
        'post_content'   => '',
        'post_status'    => 'inherit',
    ], $dest_file);

    if (!is_wp_error($attach_id)) {
        $meta = wp_generate_attachment_metadata($attach_id, $dest_file);
        wp_update_attachment_metadata($attach_id, $meta);
        update_post_meta($attach_id, '_vx_source_basename', basename($abs_path));
        return (int) $attach_id;
    }
    return 0;
}

function vx_ensure_polylang_languages() {
    if (!function_exists('PLL')) return;
    $model = PLL()->model;
    $langs = $model->get_languages_list();
    $slugs = wp_list_pluck($langs, 'slug');

    if (!in_array('en', $slugs, true)) {
        $model->add_language([
            'name'       => 'English',
            'slug'       => 'en',
            'locale'     => 'en_US',
            'rtl'        => 0,
            'term_group' => 1,
            'flag'       => 'us',
        ]);
    }
    if (!in_array('ar', $slugs, true)) {
        $model->add_language([
            'name'       => 'العربية',
            'slug'       => 'ar',
            'locale'     => 'ar',
            'rtl'        => 1,
            'term_group' => 2,
            'flag'       => 'eg',
        ]);
    }
    $options = get_option('polylang', []);
    $options['default_lang'] = 'en';
    $options['hide_default'] = 1;
    $options['force_lang'] = 1;
    $options['post_types'] = ['vantix_product', 'vantix_service', 'vantix_part', 'vantix_project'];
    $options['taxonomies'] = ['vantix_category', 'vantix_supplier'];
    update_option('polylang', $options);
}

function vx_seed_linked_post($type, $en_args, $ar_args, $meta_en = [], $meta_ar = [], $thumb_id = 0, $terms = []) {
    $en_existing = get_posts([
        'post_type'      => $type,
        'name'           => $en_args['post_name'],
        'post_status'    => 'any',
        'posts_per_page' => 1,
        'fields'         => 'ids',
    ]);
    $en_id = !empty($en_existing) ? (int)$en_existing[0] : wp_insert_post(array_merge([
        'post_type'   => $type,
        'post_status' => 'publish',
    ], $en_args));

    $ar_existing = get_posts([
        'post_type'      => $type,
        'name'           => $ar_args['post_name'],
        'post_status'    => 'any',
        'posts_per_page' => 1,
        'fields'         => 'ids',
    ]);
    $ar_id = !empty($ar_existing) ? (int)$ar_existing[0] : wp_insert_post(array_merge([
        'post_type'   => $type,
        'post_status' => 'publish',
    ], $ar_args));

    if (function_exists('pll_set_post_language') && function_exists('pll_save_post_translations')) {
        pll_set_post_language($en_id, 'en');
        pll_set_post_language($ar_id, 'ar');
        pll_save_post_translations(['en' => $en_id, 'ar' => $ar_id]);
    }

    foreach ($meta_en as $k => $v) update_post_meta($en_id, $k, $v);
    foreach ($meta_ar as $k => $v) update_post_meta($ar_id, $k, $v);

    if ($thumb_id) {
        set_post_thumbnail($en_id, $thumb_id);
        set_post_thumbnail($ar_id, $thumb_id);
    }

    foreach ($terms as $tax => $pair) {
        if (!empty($pair['en'])) wp_set_object_terms($en_id, [(int)$pair['en']], $tax);
        if (!empty($pair['ar'])) wp_set_object_terms($ar_id, [(int)$pair['ar']], $tax);
    }

    return [$en_id, $ar_id];
}

function vx_seed_linked_term($tax, $slug_en, $name_en, $slug_ar, $name_ar) {
    $t_en = term_exists($slug_en, $tax);
    if (!$t_en) $t_en = wp_insert_term($name_en, $tax, ['slug' => $slug_en]);
    $id_en = is_array($t_en) ? (int)$t_en['term_id'] : (int)$t_en;

    $t_ar = term_exists($slug_ar, $tax);
    if (!$t_ar) $t_ar = wp_insert_term($name_ar, $tax, ['slug' => $slug_ar]);
    $id_ar = is_array($t_ar) ? (int)$t_ar['term_id'] : (int)$t_ar;

    if (function_exists('pll_set_term_language') && function_exists('pll_save_term_translations')) {
        pll_set_term_language($id_en, 'en');
        pll_set_term_language($id_ar, 'ar');
        pll_save_term_translations(['en' => $id_en, 'ar' => $id_ar]);
    }
    return ['en' => $id_en, 'ar' => $id_ar];
}

function vx_run_full_seed() {
    vx_ensure_polylang_languages();

    // Default VANTIX Settings
    if (!get_option('vantix_settings')) {
        update_option('vantix_settings', [
            'color_navy'         => '#0B2545',
            'color_navy_dark'    => '#071A33',
            'color_orange'       => '#EC6E1D',
            'color_surface'      => '#F4F7FA',
            'contact_email'      => 'sales@vantixmachinery.com',
            'contact_phone'      => '+20 100 123 4567',
            'whatsapp'           => '201001234567',
            'address'            => 'Industrial Zone, Cairo, Egypt',
            'address_ar'         => 'المنطقة الصناعية، القاهرة، مصر',
            'tagline'            => 'Your Partner in Industrial Solutions',
            'tagline_ar'         => 'شريكك في الحلول الصناعية',
            'quote_btn'          => 'Request a Quote',
            'quote_btn_ar'       => 'اطلب عرض سعر',
            'newsletter_title'   => 'Subscribe to Our Newsletter',
            'newsletter_title_ar'=> 'اشترك في نشرتنا البريدية',
            'newsletter_sub'     => 'Stay updated with our latest machinery and industrial news.',
            'newsletter_sub_ar'  => 'تابع أحدث أخبار الماكينات والحلول الدوائية لدينا.',
            'copyright'          => '© 2026 VANTIX MACHINERY. All Rights Reserved.',
            'copyright_ar'       => '© 2026 فانتيكس للماكينات. جميع الحقوق محفوظة.',
            'linkedin_url'       => 'https://www.linkedin.com',
            'youtube_url'        => 'https://www.youtube.com',
        ]);
    }

    $theme_imgs = get_template_directory() . '/assets/images/';
    $upload_dir = wp_upload_dir()['basedir'] . '/vantix-assets/';
    $docs_url   = '/wp-content/uploads/vantix-assets/docs/';
    $vids_url   = '/wp-content/uploads/vantix-assets/videos/';
    $prod_dir   = $upload_dir . 'products/';

    // Sideload core visuals into WP Media Library so admin sees them natively
    $img_hero    = vx_sideload_local_image($theme_imgs . 'hero-pharma.jpg', 'VANTIX Pharma Vial Filling Line');
    $img_about   = vx_sideload_local_image($theme_imgs . 'about-facility.jpg', 'VANTIX Headquarters Facility');
    $img_tech    = vx_sideload_local_image($theme_imgs . 'services-technician.jpg', 'VANTIX Field Service Engineer');
    $img_parts   = vx_sideload_local_image($theme_imgs . 'spare-parts-studio.jpg', 'VANTIX Original Spare Parts');
    $img_contact = vx_sideload_local_image($theme_imgs . 'contact-support.jpg', 'VANTIX Support Specialist');

    $p_ywj250a   = vx_sideload_local_image($prod_dir . 'sinagel-ywj250-iiia.jpg', 'SINAGEL YWJ250-IIIA Servo Encapsulator');
    $p_ywj120    = vx_sideload_local_image($prod_dir . 'sinagel-ywj120-iii.jpg', 'SINAGEL YWJ120-III Servo Encapsulator');
    $p_ywj100    = vx_sideload_local_image($prod_dir . 'sinagel-ywj100-ii.jpg', 'SINAGEL YWJ100-II Lab-Scale Encapsulator');
    $p_dryer_de  = vx_sideload_local_image($prod_dir . 'sinagel-tumble-dehumidifier.jpg', 'Intelligent Tumble Dryer with Dehumidifier');
    $p_dryer_sgj = vx_sideload_local_image($prod_dir . 'sinagel-sgj-dryer.jpg', 'SGJ-I Double-Floor Drying Tumbler');
    $p_inspector = vx_sideload_local_image($prod_dir . 'sinagel-optical-inspector.jpg', 'Auto Optical Softgel Inspector');
    $p_gelatin   = vx_sideload_local_image($prod_dir . 'sinagel-gelatin-cip.jpg', 'ZHJG-600 Automatic Gelatin Melting CIP');
    $p_gloves    = vx_sideload_local_image($prod_dir . 'biodeconta-isolator-gloves.jpg', 'Biodeconta Isolator Gloves & GISTOOL Testing');
    $p_vessel    = vx_sideload_local_image($prod_dir . 'vessel-platform.jpg', 'Stainless Steel Process Vessel Platform');
    $p_cip       = vx_sideload_local_image($prod_dir . 'cip-tank-plc.jpg', 'PLC Controlled Mixing Tank');
    $p_mixer     = vx_sideload_local_image($prod_dir . 'jacketed-mixer.jpg', 'Pharmaceutical Jacketed Preparation Tank');
    $p_chiller   = vx_sideload_local_image($prod_dir . 'eva-pharma-chiller.jpg', 'EVA Pharma Industrial Chiller Installation');

    $theme_img_uri = '/wp-content/themes/vantix-machinery/assets/images/';

    // 1. Seed Pages (Home, About Us, Products, Services, Spare Parts, Contact Us)
    [$home_en, $home_ar] = vx_seed_linked_post('page', [
        'post_title' => 'Home',
        'post_name'  => 'home',
        'menu_order' => 1,
    ], [
        'post_title' => 'الرئيسية',
        'post_name'  => 'home-ar',
        'menu_order' => 1,
    ], [
        '_vx_hero_title' => 'Innovative Machinery for a *Healthier* Tomorrow',
        '_vx_hero_sub'   => 'Your Partner in Industrial Solutions',
        '_vx_hero_cta1'  => 'Explore Our Products',
        '_vx_hero_cta2'  => 'Contact Us',
        '_vx_hero_img'   => $theme_img_uri . 'hero-pharma.jpg',
        '_vx_sec1_kicker'=> 'ABOUT VANTIX MACHINERY',
        '_vx_sec1_title' => 'Engineering Excellence for the Pharmaceutical Industry',
        '_vx_sec1_body'  => 'VANTIX MACHINERY is a focused supply partner of pharmaceutical machinery, industrial equipment, spare parts, and manufacturing supplies in Egypt. We connect manufacturers with reliable products, responsive service, and practical sourcing solutions aligned with operational needs.',
        '_vx_sec1_img'   => $theme_img_uri . 'about-facility.jpg',
        '_vx_sec2_title' => 'Comprehensive Range of Machinery',
        '_vx_sec2_body'  => 'Complete Support Throughout Your Journey — From installation to ongoing technical support, spare parts supply, and operator training.',
        '_vx_sec2_img'   => $theme_img_uri . 'services-technician.jpg',
        '_vx_cta_sub'    => 'WHY CHOOSE VANTIX',
        '_vx_cta_title'  => 'Your Success Is Our Priority',
        '_vx_cta_btn'    => 'Get in Touch',
    ], [
        '_vx_hero_title' => 'ماكينات مبتكرة لمستقبل *أكثر صحة*',
        '_vx_hero_sub'   => 'شريكك الموثوق في الحلول الصناعية والدوائية',
        '_vx_hero_cta1'  => 'استكشف منتجاتنا',
        '_vx_hero_cta2'  => 'تواصل معنا',
        '_vx_hero_img'   => $theme_img_uri . 'hero-pharma.jpg',
        '_vx_sec1_kicker'=> 'عن شركة فانتيكس للماكينات',
        '_vx_sec1_title' => 'التميز الهندسي لقطاع الصناعات الدوائية',
        '_vx_sec1_body'  => 'تُعد VANTIX MACHINERY شريكاً متخصصاً في توريد ماكينات تصنيع الأدوية والمعدات الصناعية وقطع الغيار الأصلية ومستلزمات التشغيل في مصر. نربط المصانع بأفضل الموردين العالميين وحلول التوريد العملية والخدمة الفنية السريعة.',
        '_vx_sec1_img'   => $theme_img_uri . 'about-facility.jpg',
        '_vx_sec2_title' => 'مجموعة شاملة من الماكينات الصناعية',
        '_vx_sec2_body'  => 'دعم متكامل طوال رحلتك الإنتاجية — من التركيب والتشغيل إلى الدعم الفني وتدريب الكوادر وتوفير قطع الغيار.',
        '_vx_sec2_img'   => $theme_img_uri . 'services-technician.jpg',
        '_vx_cta_sub'    => 'لماذا تختار VANTIX',
        '_vx_cta_title'  => 'نجاح مصنعك هو أولويتنا',
        '_vx_cta_btn'    => 'تواصل معنا الآن',
    ], $img_hero);

    update_option('show_on_front', 'page');
    update_option('page_on_front', $home_en);

    vx_seed_linked_post('page', [
        'post_title' => 'About Us',
        'post_name'  => 'about-us',
        'menu_order' => 2,
    ], [
        'post_title' => 'من نحن',
        'post_name'  => 'about-us-ar',
        'menu_order' => 2,
    ], [
        '_wp_page_template' => 'page-about.php',
        '_vx_hero_title' => 'About VANTIX MACHINERY',
        '_vx_hero_sub'   => 'A Focused Supply Partner for Pharmaceutical and Industrial Manufacturers',
        '_vx_hero_img'   => $theme_img_uri . 'hero-pharma.jpg',
        '_vx_sec1_kicker'=> 'OUR STORY',
        '_vx_sec1_title' => 'Dependable Equipment & Industrial Sourcing',
        '_vx_sec1_body'  => "VANTIX MACHINERY works with businesses in the pharmaceutical and wider industrial sectors to support their equipment and supply requirements across Egypt and the region.\n\nWe believe effective supply is about more than providing a product — it requires listening to customers, understanding each application, identifying appropriate solutions, and maintaining clear communication throughout every stage.",
        '_vx_sec1_img'   => $theme_img_uri . 'about-facility.jpg',
        '_vx_sec2_title' => 'Our Vision',
        '_vx_sec2_body'  => 'To become a trusted and recognized partner in the pharmaceutical and industrial sectors, providing dependable machinery and supply solutions while building lasting partnerships and contributing to the progress of manufacturing.',
        '_vx_sec2_img'   => $theme_img_uri . 'hero-pharma.jpg',
        '_vx_cta_sub'    => 'OUR MISSION & COMMITMENT',
        '_vx_cta_title'  => 'To connect pharmaceutical manufacturers with suitable machinery, equipment, spare parts, and supplies through customer-focused sourcing and professional relationships.',
        '_vx_cta_btn'    => 'Explore Our Products',
    ], [
        '_wp_page_template' => 'page-about.php',
        '_vx_hero_title' => 'عن شركة VANTIX MACHINERY',
        '_vx_hero_sub'   => 'شريك توريد متخصص لمصانع الأدوية والمنشآت الصناعية في مصر والمنطقة',
        '_vx_hero_img'   => $theme_img_uri . 'hero-pharma.jpg',
        '_vx_sec1_kicker'=> 'قصتنا ومنهجيتنا',
        '_vx_sec1_title' => 'توريد معدات موثوقة وشراكات صناعية مستدامة',
        '_vx_sec1_body'  => "تعمل شركة VANTIX MACHINERY مع مصانع الأدوية والقطاعات الصناعية المختلفة لتلبية احتياجاتها من الماكينات والمعدات الإنتاجية وقطع الغيار والمستلزمات التشغيلية.\n\nنؤمن بأن التوريد الفعّال يتجاوز مجرد تسليم معدة؛ بل يبدأ بالاستماع الدقيق لمتطلبات العميل، وفهم طبيعة التطبيق الصناعي، وتقديم البديل العملي الأنسب مع تواصل واضح ومستمر.",
        '_vx_sec1_img'   => $theme_img_uri . 'about-facility.jpg',
        '_vx_sec2_title' => 'رؤيتنا',
        '_vx_sec2_body'  => 'أن نصبح شريكاً موثوقاً ورائداً في قطاعي الصناعات الدوائية والصناعية عبر توفير ماكينات وحلول توريد يعتمد عليها وبناء شراكات طويلة الأمد تسهم في تطوير التصنيع.',
        '_vx_sec2_img'   => $theme_img_uri . 'hero-pharma.jpg',
        '_vx_cta_sub'    => 'رسالتنا والتزامنا',
        '_vx_cta_title'  => 'ربط مصانع الأدوية بأفضل الماكينات والمعدات وقطع الغيار عبر توريد احترافي يتمحور حول احتياجات العميل.',
        '_vx_cta_btn'    => 'استكشف منتجاتنا',
    ], $img_about);

    vx_seed_linked_post('page', [
        'post_title' => 'Products',
        'post_name'  => 'products',
        'menu_order' => 3,
    ], [
        'post_title' => 'المنتجات',
        'post_name'  => 'products-ar',
        'menu_order' => 3,
    ], [
        '_wp_page_template' => 'page-products.php',
        '_vx_hero_title' => 'Our Products',
        '_vx_hero_sub'   => 'Innovative Solutions for Pharmaceutical Production & Industrial Operations',
        '_vx_hero_img'   => $theme_img_uri . 'hero-pharma.jpg',
        '_vx_cta_title'  => 'Need a Customized Solution?',
        '_vx_cta_sub'    => 'Our engineering sourcing team helps you select the exact line capacity, compliance certificates, and supplier configuration for your facility.',
        '_vx_cta_btn'    => 'Contact Us',
    ], [
        '_wp_page_template' => 'page-products.php',
        '_vx_hero_title' => 'منتجاتنا وماكيناتنا',
        '_vx_hero_sub'   => 'حلول متكاملة لخطوط الإنتاج الدوائي والتجهيزات الصناعية',
        '_vx_hero_img'   => $theme_img_uri . 'hero-pharma.jpg',
        '_vx_cta_title'  => 'هل تحتاج إلى حل مخصص لخط إنتاجك؟',
        '_vx_cta_sub'    => 'فريقنا الهندسي يساعدك في اختيار الطاقة الإنتاجية والموديل والشهادات المطابقة لمتطلبات مصنعك.',
        '_vx_cta_btn'    => 'تواصل معنا',
    ], $img_hero);

    vx_seed_linked_post('page', [
        'post_title' => 'Services',
        'post_name'  => 'services',
        'menu_order' => 4,
    ], [
        'post_title' => 'الخدمات',
        'post_name'  => 'services-ar',
        'menu_order' => 4,
    ], [
        '_wp_page_template' => 'page-services.php',
        '_vx_hero_title' => 'Our Services',
        '_vx_hero_sub'   => 'Comprehensive Support for Your Operational Success',
        '_vx_hero_img'   => $theme_img_uri . 'hero-pharma.jpg',
        '_vx_sec1_img'   => $theme_img_uri . 'services-technician.jpg',
        '_vx_cta_title'  => 'Partner with VANTIX for reliable support at every step of your journey.',
        '_vx_cta_btn'    => 'Get in Touch',
    ], [
        '_wp_page_template' => 'page-services.php',
        '_vx_hero_title' => 'خدماتنا الهندسية',
        '_vx_hero_sub'   => 'دعم فني وهندسي شامل لاستمرارية وكفاءة خطوطك الإنتاجية',
        '_vx_hero_img'   => $theme_img_uri . 'hero-pharma.jpg',
        '_vx_sec1_img'   => $theme_img_uri . 'services-technician.jpg',
        '_vx_cta_title'  => 'شارك VANTIX للحصول على دعم موثوق في كل خطوة من خطوات الإنتاج.',
        '_vx_cta_btn'    => 'تواصل معنا',
    ], $img_tech);

    vx_seed_linked_post('page', [
        'post_title' => 'Spare Parts',
        'post_name'  => 'spare-parts',
        'menu_order' => 5,
    ], [
        'post_title' => 'قطع الغيار',
        'post_name'  => 'spare-parts-ar',
        'menu_order' => 5,
    ], [
        '_wp_page_template' => 'page-spare-parts.php',
        '_vx_hero_title' => 'Spare Parts & Supplies',
        '_vx_hero_sub'   => 'Keep Your Operations Running Smoothly with Original Components',
        '_vx_hero_img'   => $theme_img_uri . 'hero-pharma.jpg',
        '_vx_sec1_title' => 'Original Spare Parts',
        '_vx_sec1_body'  => 'We supply genuine replacement parts, precision CNC moulds, isolator gloves, and essential manufacturing supplies to ensure maximum uptime, longer equipment lifespan, and uninterrupted GMP compliance.',
        '_vx_sec1_img'   => $theme_img_uri . 'spare-parts-studio.jpg',
        '_vx_extra_bullets'=> "High Quality & GMP-Compliant Materials\nFast Sourcing & Reliable Delivery\nCompetitive Commercial Terms\nCustom Die Rollers, Seals & Isolator Gloves",
        '_vx_cta_btn'    => 'Request a Quote',
    ], [
        '_wp_page_template' => 'page-spare-parts.php',
        '_vx_hero_title' => 'قطع الغيار والمستلزمات',
        '_vx_hero_sub'   => 'حافظ على استمرارية خطوط إنتاجك بأعلى كفاءة عبر قطع غيار أصلية',
        '_vx_hero_img'   => $theme_img_uri . 'hero-pharma.jpg',
        '_vx_sec1_title' => 'قطع غيار أصلية ومكونات معتمدة',
        '_vx_sec1_body'  => 'نوفر قطع الغيار الأصلية، قوالب التشكيل الدقيقة، قفازات العزل، والمستلزمات الصناعية لضمان أعلى وقت تشغيل وعمر أطول للماكينات وتوافق كامل مع معايير التصنيع الدوائي GMP.',
        '_vx_sec1_img'   => $theme_img_uri . 'spare-parts-studio.jpg',
        '_vx_extra_bullets'=> "جودة عالية ومواد مطابقة لمعايير GMP وFDA\nسرعة التوريد والتسليم الموثوق\nأسعار وشروط تجارية تنافسية\nقوالب CNC وأختام وقفازات عزل مخصصة",
        '_vx_cta_btn'    => 'اطلب عرض سعر',
    ], $img_parts);

    vx_seed_linked_post('page', [
        'post_title' => 'Contact Us',
        'post_name'  => 'contact-us',
        'menu_order' => 6,
    ], [
        'post_title' => 'تواصل معنا',
        'post_name'  => 'contact-us-ar',
        'menu_order' => 6,
    ], [
        '_wp_page_template' => 'page-contact.php',
        '_vx_hero_title' => 'Contact Us',
        '_vx_hero_sub'   => "We're Here to Help — Let's Discuss Your Machinery & Supply Requirements",
        '_vx_hero_img'   => $theme_img_uri . 'contact-support.jpg',
        '_vx_sec1_title' => 'Get in Touch',
        '_vx_sec1_body'  => 'For machinery inquiries, technical specifications, spare parts sourcing, or quotation requests, please contact us via the form or our details below.',
        '_vx_sec2_title' => 'Send Us a Message',
    ], [
        '_wp_page_template' => 'page-contact.php',
        '_vx_hero_title' => 'تواصل معنا',
        '_vx_hero_sub'   => 'نحن هنا لمساعدتك — دعنا نناقش احتياجات مصنعك من الماكينات وقطع الغيار',
        '_vx_hero_img'   => $theme_img_uri . 'contact-support.jpg',
        '_vx_sec1_title' => 'بيانات التواصل',
        '_vx_sec1_body'  => 'للاستفسار عن الماكينات، المواصفات الفنية، قطع الغيار، أو طلب عروض الأسعار، يرجى مراسلتنا عبر النموذج أو القنوات المباشرة التالية.',
        '_vx_sec2_title' => 'أرسل لنا رسالة أو طلب عرض سعر',
    ], $img_contact);

    // 2. Seed Taxonomies: All 9 Excel Categories + Suppliers
    $cats = [
        'softgel-encapsulation' => ['Softgel & Encapsulation Lines', 'softgel-encapsulation-ar', 'خطوط الكبسولات الجيلاتينية'],
        'inspection-machines'   => ['Inspection Machines', 'inspection-machines-ar', 'ماكينات الفحص البصري'],
        'check-weigher'         => ['Check Weighers', 'check-weigher-ar', 'موازين الفرز والتحقق'],
        'blistering-lines'      => ['Blistering & Packaging Lines', 'blistering-lines-ar', 'خطوط البليستر والتغليف'],
        'tube-filling'          => ['Tube Filling Machines', 'tube-filling-ar', 'ماكينات تعبئة الأنابيب'],
        'sieves-russell'        => ['Sieves & Russell Sifters', 'sieves-russell-ar', 'مناخل الفرز والغربلة'],
        'labelling-machine'     => ['Labelling Machines', 'labelling-machine-ar', 'ماكينات اللصق والليبل'],
        'metal-detectors'       => ['Metal Detectors', 'metal-detectors-ar', 'أجهزة كشف المعادن'],
        'compression-machines'  => ['Compression Machines', 'compression-machines-ar', 'ماكينات كبس الأقراص'],
        'lab-scale-machines'    => ['Lab-Scale & Testing Systems', 'lab-scale-machines-ar', 'معدات المعمل والاختبار'],
    ];
    $cat_map = [];
    foreach ($cats as $slug => [$en_n, $slug_ar, $ar_n]) {
        $cat_map[$slug] = vx_seed_linked_term('vantix_category', $slug, $en_n, $slug_ar, $ar_n);
    }

    $sup_sinagel    = vx_seed_linked_term('vantix_supplier', 'sinagel', 'SINAGEL', 'sinagel-ar', 'سيناجيل (SINAGEL)');
    $sup_biodeconta = vx_seed_linked_term('vantix_supplier', 'biodeconta', 'Biodeconta', 'biodeconta-ar', 'بيوديكونتا (Biodeconta)');
    $sup_vantix     = vx_seed_linked_term('vantix_supplier', 'vantix-sourcing', 'VANTIX Sourcing', 'vantix-sourcing-ar', 'توريد VANTIX');

    // 3. Seed All Real Products (Supplier Catalogs + 9 Excel Categories)
    $products = [
        [
            'slug' => 'sinagel-ywj250-iiia-servo',
            'title_en' => 'YWJ250-IIIA (SERVO) Softgel Encapsulator',
            'title_ar' => 'ماكينة تغليف الكبسولات الجيلاتينية YWJ250-IIIA (سيرفو)',
            'code' => 'SINAGEL YWJ250-IIIA',
            'cat'  => 'softgel-encapsulation',
            'sup'  => $sup_sinagel,
            'img'  => $p_ywj250a,
            'feat' => '1',
            'short_en' => 'High-speed servo-driven softgel encapsulation machine with Siemens PLC and automatic die alignment.',
            'short_ar' => 'ماكينة عالية السرعة لإنتاج الكبسولات الرخوة بنظام سيرفو وتحكم Siemens PLC وضبط تلقائي للقوالب.',
            'specs_en' => "Dimension (L×W×H) | 2350 × 1200 × 2100 mm\nWeight | 1500 kg\nPower | 12 kW, 380V / 3Ph\nPlunger Quantity | 20 plungers\nFilling Volume | 0 – 2 ml\nFilling Precision | ±0.5% (Oil) / ±1.5% (Suspension)\nDie Roll Size | φ150 × 250 mm\nControl System | Siemens PLC Touchscreen",
            'specs_ar' => "الأبعاد | 2350 × 1200 × 2100 مم\nالوزن | 1500 كجم\nالقدرة الكهربائية | 12 كيلو وات / 3 فاز\nعدد المكابس | 20 مكبس\nحجم التعبئة | 0 – 2 مل\nدقة التعبئة | ±0.5% للزيوت / ±1.5% للمعلقات\nمقاس القالب | φ150 × 250 مم\nنظام التحكم | شاشة لمس Siemens PLC",
            'docs' => "SINAGEL Full Equipment Catalogue (PDF) | " . $docs_url . "sinagel-equipment-catalogue.pdf",
            'vid'  => $vids_url . 'machine-07.mp4',
        ],
        [
            'slug' => 'biodeconta-gistool-50-100-150',
            'title_en' => 'Biodeconta GISTOOL-50/100/150 Glove Integrity Tester',
            'title_ar' => 'جهاز اختبار سلامة القفازات GISTOOL-50/100/150 من Biodeconta',
            'code' => 'GISTOOL-50 / 100 / 150',
            'cat'  => 'lab-scale-machines',
            'sup'  => $sup_biodeconta,
            'img'  => $p_gloves,
            'feat' => '1',
            'short_en' => 'Wireless GMP & ISO 14644-7 glove integrity testing system using pressure decay detection down to 100 μm.',
            'short_ar' => 'نظام لاسلكي لاختبار سلامة قفازات العزل وفق معايير GMP وISO 14644-7 بدقة كشف حتى 100 ميكرون.',
            'specs_en' => "Compliance | GMP, ISO 14644-7 Appendix E.5, 21 CFR Part 11\nMinimum Pore Detection | 100 μm\nTest Pressure Range | 0 – 2500 Pa (0.1 Pa resolution)\nAccuracy | 0.2% F.S.\nGroup Control | Up to ≥200 devices via WiFi / LoRa\nRFID & Audit Trail | Built-in RFID & multi-level permissions\nValidation | IOQ & PQ capable",
            'specs_ar' => "الاعتمادية | GMP، ISO 14644-7، 21 CFR Part 11\nأصغر ثقب قابل للكشف | 100 ميكرون\nنطاق ضغط الاختبار | 0 – 2500 باسكال (دقة 0.1 باسكال)\nنسبة الدقة | 0.2% F.S.\nالتحكم الجماعي | يدعم ≥200 جهاز عبر WiFi / LoRa\nتتبع التدقيق | RFID وسجلات تدقيق متعددة المستويات\nالتأهيل | يدعم اختبارات IOQ و PQ",
            'docs' => "Biodeconta GISTOOL Catalogue (PDF) | " . $docs_url . "biodeconta-gistool.pdf",
            'vid'  => '',
        ],
        [
            'slug' => 'sinagel-optical-softgel-inspector',
            'title_en' => 'Auto Optical Softgel Inspection Machine',
            'title_ar' => 'ماكينة الفحص البصري الأوتوماتيكي للكبسولات',
            'code' => 'SINAGEL OPTICAL',
            'cat'  => 'inspection-machines',
            'sup'  => $sup_sinagel,
            'img'  => $p_inspector,
            'feat' => '1',
            'short_en' => 'High-throughput PC-controlled optical inspector sorting 80,000–150,000 pcs/h for size, area, black spots & bubbles.',
            'short_ar' => 'ماكينة فحص بصري بالكمبيوتر بقدرة 80,000 – 150,000 كبسولة/ساعة لكشف العيوب والحجم والفقاعات.',
            'specs_en' => "Yield | 80,000 – 150,000 pcs/h\nInspection Targets | Size, Area, Black Spots, Bubbles\nChain Speed | 0.3 – 0.5 m/s\nDimension | 4750 × 850 × 1350 mm\nPower | 800 W\nControl | Industrial PC Vision Interface",
            'specs_ar' => "الإنتاجية | 80,000 – 150,000 كبسولة/ساعة\nنقاط الفحص | الحجم، المساحة، البقع السوداء، الفقاعات\nسرعة السير | 0.3 – 0.5 م/ث\nالأبعاد | 4750 × 850 × 1350 مم\nالقدرة | 800 وات\nالتحكم | كمبيوتر صناعي ورؤية آلية",
            'docs' => "SINAGEL Equipment Catalogue (PDF) | " . $docs_url . "sinagel-equipment-catalogue.pdf",
            'vid'  => '',
        ],
        [
            'slug' => 'sinagel-intelligent-tumble-dryer',
            'title_en' => 'Intelligent Tumble Dryer with Dehumidifier',
            'title_ar' => 'مجفف الكبسولات الذكي المزود بوحدة إزالة الرطوبة',
            'code' => 'GL75-I / GL100-II / SGL70-I',
            'cat'  => 'softgel-encapsulation',
            'sup'  => $sup_sinagel,
            'img'  => $p_dryer_de,
            'feat' => '1',
            'short_en' => 'Closed-loop dehumidifying tumble dryer cutting drying time to ~15 hours without requiring a separate drying room or trays.',
            'short_ar' => 'مجفف ذكي مزود بوحدة إزالة رطوبة يقلص زمن التجفيف إلى 15 ساعة دون الحاجة لغرفة تجفيف أو صواني.',
            'specs_en' => "Models | GL75-I (90kg) / GL100-II (130kg) / SGL70-I (4-tumbler)\nDrying Cycle | ~15 hours (touchscreen humidity & temp)\nRotating Rate | 0 – 20 RPM\nContact Material | GMP & FDA 316L Stainless Steel\nFan Output | 3120 – 6240 CBM/h",
            'specs_ar' => "الموديلات | GL75-I / GL100-II / SGL70-I\nزمن التجفيف | حوالي 15 ساعة عبر شاشة اللمس\nسرعة الدوران | 0 – 20 لفة/دقيقة\nالمعدن الملامس | ستانلس ستيل مطابق لـ GMP وFDA\nتدفق الهواء | 3120 – 6240 م³/ساعة",
            'docs' => "Drying Ways Comparison (PDF) | " . $docs_url . "sinagel-drying-ways.pdf\nSINAGEL Catalogue (PDF) | " . $docs_url . "sinagel-equipment-catalogue.pdf",
            'vid'  => '',
        ],
        [
            'slug' => 'sinagel-gelatin-melting-cip',
            'title_en' => 'Automatic Gelatin Melting System with CIP',
            'title_ar' => 'نظام إذابة الجيلاتين الأوتوماتيكي المزود بنظام غسيل CIP',
            'code' => 'ZHJG-600 CIP',
            'cat'  => 'softgel-encapsulation',
            'sup'  => $sup_sinagel,
            'img'  => $p_gelatin,
            'feat' => '1',
            'short_en' => 'Fully automated feeding, weighing, vacuum extraction, heating, and Clean-In-Place (CIP) recipe-driven system.',
            'short_ar' => 'نظام أوتوماتيكي متكامل للوزن والخلط والتسخين وسحب الهواء والغسيل الذاتي CIP بتحكم PLC.',
            'specs_en' => "Capacity | 600 L (300L–1000L HJG series available)\nVacuum Degree | 0.02 – 0.09 MPa\nTemperature Range | 50 – 100 °C\nPower / Weight | 24.5 kW / 1410 kg\nAutomation | Siemens PLC Recipe Storage + CIP",
            'specs_ar' => "السعة | 600 لتر (متاح حتى 1000 لتر)\nدرجة التفريغ | 0.02 – 0.09 ميجاباسكال\nدرجة الحرارة | 50 – 100 درجة مئوية\nالقدرة والوزن | 24.5 كيلو وات / 1410 كجم\nالأتمتة | حفظ الوصفات بشاشة Siemens PLC + غسيل CIP",
            'docs' => "SINAGEL Equipment Catalogue (PDF) | " . $docs_url . "sinagel-equipment-catalogue.pdf",
            'vid'  => $vids_url . 'machine-08.mp4',
        ],
        [
            'slug' => 'biodeconta-isolator-gloves',
            'title_en' => 'Biodeconta One-Piece Die-Cast Isolator Gloves',
            'title_ar' => 'قفازات العزل المعقمة بتقنية الصب المتكامل من Biodeconta',
            'code' => 'L / F / S SERIES',
            'cat'  => 'lab-scale-machines',
            'sup'  => $sup_biodeconta,
            'img'  => $p_gloves,
            'feat' => '0',
            'short_en' => 'Seamless injection-molded Butyl, EPDM, CSM, Neoprene & Nitrile isolator gloves certified to FDA, EN ISO 374 & SGS standards.',
            'short_ar' => 'قفازات عزل خالية من اللحامات من خامات EPDM وButyl وCSM والنيتريل معتمدة من FDA وSGS وEN ISO.',
            'specs_en' => "Materials | EPDM, Butyl, CSM (Hypalon), IIR/FKM, Neoprene, Nitrile\nSeries | L Series (800mm Long), F Series (Sleeves), S Series (Short)\nPort Sizes | 7\", 8\", 9\", 10\", 12\" or Custom\nThickness | 0.45 mm / 0.80 mm\nCertifications | FDA, CE 0598, EN 388, EN ISO 374-1, EN ISO 21420, Ozone & SGS",
            'specs_ar' => "الخامات | EPDM، Butyl، CSM، نيوبيرين، نيتريل\nالفئات | L Series (طويل)، F Series (أكمام)، S Series (قصير)\nمقاسات البورت | 7، 8، 9، 10، 12 بوصة أو مخصص\nالسُمك | 0.45 مم / 0.80 مم\nالشهادات | FDA، CE 0598، EN 388، SGS، مقاومة الأوزون",
            'docs' => "Biodeconta Gloves 2026 Catalog (PDF) | " . $docs_url . "biodeconta-gloves-2026.pdf\nEPDM Certificate (PDF) | " . $docs_url . "biodeconta-epdm-certificate.pdf\nEPDM FDA Test Report (PDF) | " . $docs_url . "biodeconta-epdm-fda.pdf\nEPDM Ozone Resistance (PDF) | " . $docs_url . "biodeconta-epdm-ozone.pdf\nEPDM SGS Test Report (PDF) | " . $docs_url . "biodeconta-epdm-sgs.pdf",
            'vid'  => '',
        ],
        [
            'slug' => 'sinagel-ywj100-ii-lab-scale',
            'title_en' => 'YWJ100-II Lab-Scale & Pilot Softgel Machine',
            'title_ar' => 'ماكينة المعمل والإنتاج التجريبي YWJ100-II',
            'code' => 'SINAGEL YWJ100-II',
            'cat'  => 'lab-scale-machines',
            'sup'  => $sup_sinagel,
            'img'  => $p_ywj100,
            'feat' => '0',
            'short_en' => 'Compact footprint 6-plunger R&D and small-batch production machine with Siemens touchscreen interface.',
            'short_ar' => 'ماكينة مدمجة للأبحاث والتطوير والدفعات الصغيرة بـ 6 مكابس وشاشة لمس Siemens.',
            'specs_en' => "Application | Pharmaceutical R&D Labs & Pilot Batches\nDimension | 1440 × 660 × 1350 mm\nWeight / Power | 400 kg / 5 kW\nPlungers / Volume | 6 plungers / 0 – 1.5 ml\nDie Roll Size | φ80 × 100 mm",
            'specs_ar' => "الاستخدام | معامل الأبحاث والتطوير والإنتاج التجريبي\nالأبعاد | 1440 × 660 × 1350 مم\nالوزن والقدرة | 400 كجم / 5 كيلو وات\nالمكابس والحجم | 6 مكابس / 0 – 1.5 مل\nمقاس القالب | φ80 × 100 مم",
            'docs' => "SINAGEL Equipment Catalogue (PDF) | " . $docs_url . "sinagel-equipment-catalogue.pdf",
            'vid'  => '',
        ],
        [
            'slug' => 'blistering-cartoning-line',
            'title_en' => 'High-Speed Blistering & Cartoning Production Line',
            'title_ar' => 'خطوط التغليف البليستر والتعبئة الكرتونية',
            'code' => 'VX-BLISTER LINE',
            'cat'  => 'blistering-lines',
            'sup'  => $sup_vantix,
            'img'  => $img_tech,
            'feat' => '0',
            'short_en' => 'Alu-PVC & Alu-Alu pharmaceutical blister forming, sealing, vision verification, and automated cartoning integration.',
            'short_ar' => 'خطوط تشكيل ولحام شرائط البليستر الدوائية Alu-PVC وAlu-Alu مع التكامل الآلي للتعبئة في الكرتون.',
            'specs_en' => "Formats | Alu-PVC, Alu-Alu, Tropical Blister\nMaterial Construction | GMP 316L/304 Stainless Steel\nIntegration | Camera inspection, leaflet folder, batch coding\nCompliance | cGMP & CE certified electrical controls",
            'specs_ar' => "أنماط التغليف | Alu-PVC وAlu-Alu\nالتصنيع | ستانلس ستيل دوائي مطابق لـ cGMP\nالتكامل | كاميرات فحص، طي النشرة الداخلية، طباعة التشغيلات\nالاعتمادية | متوافق مع cGMP و CE",
            'docs' => '',
            'vid'  => '',
        ],
        [
            'slug' => 'pharmaceutical-check-weigher',
            'title_en' => 'Dynamic Inline Pharmaceutical Check Weigher',
            'title_ar' => 'ميزان التحقق الديناميكي لخطوط الإنتاج الدوائية',
            'code' => 'VX-CW SERIES',
            'cat'  => 'check-weigher',
            'sup'  => $sup_vantix,
            'img'  => $p_inspector,
            'feat' => '0',
            'short_en' => 'High-precision dynamic load-cell check weigher with pneumatic rejector for cartons, bottles, blisters, and sachets.',
            'short_ar' => 'ميزان تدقيق ديناميكي عالي الحساسية مع ذراع استبعاد هوائي للعلب والزجاجات والشرائط.',
            'specs_en' => "Accuracy | High-resolution strain-gauge load cell (±0.05g – ±0.2g)\nThroughput | Up to 300 packs/min\nReject Mechanism | Pneumatic air-blast / pusher arm with bin full sensor\nAudit Compliance | 21 CFR Part 11 batch log export",
            'specs_ar' => "الدقة | خلايا وزن فائقة الدقة (±0.05 – ±0.2 جم)\nالسرعة | حتى 300 عبوة/دقيقة\nنظام الاستبعاد | دفع هوائي أوتوماتيكي للعبوات المخالفة\nالتوثيق | سجل تشغيلات متوافق مع 21 CFR Part 11",
            'docs' => '',
            'vid'  => '',
        ],
        [
            'slug' => 'inline-metal-detector',
            'title_en' => 'Pharmaceutical Tablet & Foil Metal Detector',
            'title_ar' => 'جهاز كشف المعادن الدوائي للأقراص والعبوات',
            'code' => 'VX-MD SERIES',
            'cat'  => 'metal-detectors',
            'sup'  => $sup_vantix,
            'img'  => $p_ywj120,
            'feat' => '0',
            'short_en' => 'Multi-frequency stainless-steel metal detection for ferrous, non-ferrous, and 316L stainless contaminants.',
            'short_ar' => 'جهاز كشف معادن متعدد الترددات لاكتشاف الشوائب الحديدية وغير الحديدية والستانلس 316L بدقة فائقة.',
            'specs_en' => "Detection Sensitivity | Fe ≥0.3mm, Non-Fe ≥0.4mm, SS316 ≥0.6mm\nConfigurations | Deduster-infeed tablet chute or conveyor tunnel\nValidation | Certified test wands & auto reject verification",
            'specs_ar' => "حساسية الكشف | حديد ≥0.3 مم، معادن غير حديدية ≥0.4 مم، ستانلس ≥0.6 مم\nالتجهيزات | يتكامل مع ماكينات الكبس أو السيور الناقلة\nالتأهيل | عينات اختبار معايرة ونظام استبعاد فوري",
            'docs' => '',
            'vid'  => '',
        ],
        [
            'slug' => 'rotary-tablet-compression',
            'title_en' => 'High-Speed Rotary Tablet Compression Machine',
            'title_ar' => 'ماكينة كبس الأقراص الدوارة عالية السرعة',
            'code' => 'VX-PRESS SERIES',
            'cat'  => 'compression-machines',
            'sup'  => $sup_vantix,
            'img'  => $p_vessel,
            'feat' => '0',
            'short_en' => 'Double-sided and single-sided rotary tablet presses with pre-compression, force monitoring, and auto weight control.',
            'short_ar' => 'مكابس أقراص دوارة بمراقبة قوة الكبس والضغط المسبق وضبط الوزن الأوتوماتيكي.',
            'specs_en' => "Tooling Standard | EU-B / EU-D / TSM interchangeable turrets\nCompression Force | Up to 100 kN main + pre-compression\nDust Control | Isolated compression zone with dust extraction ports",
            'specs_ar' => "معيار القوالب | EU-B / EU-D / TSM\nقوة الكبس | حتى 100 كيلونيوتن مع مرحلة كبس مسبق\nمنع التلوث | غرفة كبس معزولة ومزودة بشفط للبودرة",
            'docs' => '',
            'vid'  => '',
        ],
        [
            'slug' => 'automatic-tube-filling',
            'title_en' => 'Automatic Tube Filling & Sealing Machine',
            'title_ar' => 'ماكينة تعبئة ولحام الأنابيب الأوتوماتيكية',
            'code' => 'VX-TUBE SERIES',
            'cat'  => 'tube-filling',
            'sup'  => $sup_vantix,
            'img'  => $p_cip,
            'feat' => '0',
            'short_en' => 'Precision ointment, gel, and cream tube filler supporting both laminated/plastic hot-air sealing and aluminum folding.',
            'short_ar' => 'ماكينة دقيقة لتعبئة المراهم والجل والكريمات في الأنابيب البلاستيكية والألمنيوم.',
            'specs_en' => "Tube Types | Aluminum, Laminate (ABL/PBL), Plastic\nDosing System | Positive displacement volumetric piston (±0.5%)\nFeatures | Orientation sensor, bottom-up fill, hot-air / crimping seal & batch embossing",
            'specs_ar' => "أنواع الأنابيب | ألمنيوم، بلاستيك، لامينيت\nدقة التعبئة | مكبس حجمي بدقة ±0.5%\nالمميزات | حساس توجيه، تعبئة من القاع، طباعة رقم التشغيلة",
            'docs' => '',
            'vid'  => '',
        ],
        [
            'slug' => 'automatic-labelling-machine',
            'title_en' => 'High-Speed Pharmaceutical Labelling & Serialization',
            'title_ar' => 'ماكينات اللصق والتتبع التسلسلي للعبوات الدوائية',
            'code' => 'VX-LABEL SERIES',
            'cat'  => 'labelling-machine',
            'sup'  => $sup_vantix,
            'img'  => $p_mixer,
            'feat' => '0',
            'short_en' => 'Wrap-around vial/bottle labellers and carton tamper-evident / Track & Trace serialization applicators.',
            'short_ar' => 'ماكينات لصق الزجاجات والأمبولات وأنظمة التتبع الدوائي والأختام ضد العبث للكرتون.',
            'specs_en' => "Applications | Round vials, ampoules, flat bottles, carton top/corner tamper labels\nOptions | Thermal transfer / Inkjet printing + OCR/Barcode camera verify\nSpeed | Up to 250 – 400 containers/min",
            'specs_ar' => "التطبيقات | الفايلات، الأمبولات، الزجاجات، أختام أمان الكرتون\nالإضافات | طابعات باركود وكاميرات تحقق بصرية\nالسرعة | حتى 250 – 400 عبوة/دقيقة",
            'docs' => '',
            'vid'  => '',
        ],
        [
            'slug' => 'vibro-sieves-russell-sifter',
            'title_en' => 'Pharmaceutical Vibro Sieves & Russell Sifter Systems',
            'title_ar' => 'مناخل الاهتزاز والغربلة الدوائية (Russell Sifter)',
            'code' => 'VX-SIEVE SERIES',
            'cat'  => 'sieves-russell',
            'sup'  => $sup_vantix,
            'img'  => $p_dryer_sgj,
            'feat' => '0',
            'short_en' => 'Sanitary ultrasonic and rotary vibro-sifters for API powder screening, de-lumping, and vacuum conveying.',
            'short_ar' => 'مناخل اهتزازية وفوق صوتية صحية لفرز وتنخيل البودرة والمواد الفعالة وفق معايير GMP.',
            'specs_en' => "Mesh Sizes | 20 – 500 mesh 316L stainless screen\nDesign | Tool-free quick-release clamps for rapid cleaning\nOptional | Ultrasonic deblinding & closed vacuum transfer",
            'specs_ar' => "مقاسات الشبكة | 20 – 500 مش ستانلس 316L\nالتصميم | فك وتركيب سريع بدون أدوات لسهولة التنظيف\nخيارات | وحدة أمواج فوق صوتية لمنع الانسداد",
            'docs' => '',
            'vid'  => '',
        ],
    ];

    foreach ($products as $i => $pr) {
        $cat_pair = $cat_map[$pr['cat']] ?? ['en' => 0, 'ar' => 0];
        $terms = [
            'vantix_category' => $cat_pair,
            'vantix_supplier' => $pr['sup'],
        ];
        vx_seed_linked_post('vantix_product', [
            'post_title'   => $pr['title_en'],
            'post_name'    => $pr['slug'],
            'post_content' => $pr['short_en'],
            'menu_order'   => $i + 1,
        ], [
            'post_title'   => $pr['title_ar'],
            'post_name'    => $pr['slug'] . '-ar',
            'post_content' => $pr['short_ar'],
            'menu_order'   => $i + 1,
        ], [
            '_vx_model_code' => $pr['code'],
            '_vx_short_desc' => $pr['short_en'],
            '_vx_specs'      => $pr['specs_en'],
            '_vx_docs'       => $pr['docs'],
            '_vx_video_url'  => $pr['vid'],
            '_vx_featured'   => $pr['feat'],
        ], [
            '_vx_model_code' => $pr['code'],
            '_vx_short_desc' => $pr['short_ar'],
            '_vx_specs'      => $pr['specs_ar'],
            '_vx_docs'       => $pr['docs'],
            '_vx_video_url'  => $pr['vid'],
            '_vx_featured'   => $pr['feat'],
        ], $pr['img'], $terms);
    }

    // 4. Seed Services (6 Services from Concept)
    $services = [
        ['installation', 'Installation & Commissioning', 'التركيب والتشغيل الأولي', 'tools', 'End-to-end mechanical placement, utility hookup, IQ/OQ coordination, and smooth line startup.', 'الإشراف الكامل على التركيب الميكانيكي والربط الكهربائي والتشغيل التجريبي والتأهيل الأولي.'],
        ['technical-support', 'Technical Support', 'الدعم الفني المتخصص', 'headset', 'Responsive diagnostic engineering assistance whenever your production team needs rapid troubleshooting.', 'استجابة هندسية سريعة ودعم فني مستمر لحل أي أعطال وضمان استقرار التشغيل.'],
        ['training-programs', 'Training Programs', 'برامج تدريب المشغلين', 'training', 'Hands-on operator and maintenance engineer training for PLC HMIs, changeover, and GMP hygiene.', 'تدريب عملي لمهندسي الصيانة والمشغلين على شاشات PLC وتغيير القوالب وإجراءات النظافة.'],
        ['spare-parts-supply', 'Spare Parts Supply', 'توريد قطع الغيار الأصلية', 'gears', 'Genuine replacement components, seals, bearings, CNC moulds, and wear parts for maximum uptime.', 'توفير قطع الغيار الأصلية والقوالب والأختام لتقليل فترات التوقف لأقصى حد.'],
        ['maintenance-services', 'Maintenance Services', 'خدمات الصيانة الوقائية', 'shield', 'Scheduled preventive maintenance audits and calibration keeping machinery running at peak output.', 'خطط صيانة وقائية دورية ومعايرة دقيقة للحفاظ على الماكينات بأعلى كفاءة إنتاجية.'],
        ['sourcing-consultancy', 'Sourcing & Supply Solutions', 'حلول التوريد والاستشارات', 'bulb', 'Practical equipment sourcing aligned with your specifications, cleanroom footprint, and budget.', 'دعم متكامل في اختيار ومطابقة المعدات والموردين وفق المواصفات الفنية والميزانية.'],
    ];
    foreach ($services as $idx => [$slug, $ten, $tar, $ico, $den, $dar]) {
        vx_seed_linked_post('vantix_service', [
            'post_title' => $ten, 'post_name' => 'svc-' . $slug, 'post_content' => $den, 'menu_order' => $idx + 1,
        ], [
            'post_title' => $tar, 'post_name' => 'svc-' . $slug . '-ar', 'post_content' => $dar, 'menu_order' => $idx + 1,
        ], ['_vx_icon' => $ico], ['_vx_icon' => $ico]);
    }

    // 5. Seed Spare Parts Categories
    $parts = [
        ['precision-moulds', 'CNC Die Rollers & Moulds', 'قوالب وبكرات التشكيل CNC', 'gears', '4-axis precision CNC die rollers, injectors, time gears, and distribution plates tailored to capsule shapes.', 'قوالب وبكرات تشكيل دقيقة ومكونات حقن مصنعة بتقنية CNC حسب المقاسات المطلوبة.'],
        ['isolator-gloves-seals', 'Isolator Gloves & EPDM Rings', 'قفازات العزل وحلقات EPDM', 'shield', 'Biodeconta one-piece die-cast Butyl, EPDM, CSM & Nitrile gloves with quick-release cuff flanges.', 'قفازات عزل Biodeconta خالية من اللحامات ومعتمدة من FDA مع حلقات تثبيت سريعة الفك.'],
        ['bearings-pneumatics', 'Bearings, Shafts & Pneumatics', 'رولمان بلي ومكونات هوائية', 'tools', 'Sanitary stainless ball bearings, precision ground shafts, cylinders, and check valves.', 'رولمان بلي صناعي ومجاري حركة وأسطوانات هوائية وصمامات ستانلس ستيل.'],
        ['plc-sensors', 'PLC Controls, HMI & Sensors', 'وحدات PLC وحساسات قياس', 'chip', 'Siemens HMI touchscreens, servo drives, pressure decay sensors, load cells, and photoelectric triggers.', 'شاشات Siemens HMI، محركات سيرفو، حساسات ضغط، وخلايا وزن عالية الحساسية.'],
    ];
    foreach ($parts as $idx => [$slug, $ten, $tar, $ico, $den, $dar]) {
        vx_seed_linked_post('vantix_part', [
            'post_title' => $ten, 'post_name' => 'part-' . $slug, 'post_content' => $den, 'menu_order' => $idx + 1,
        ], [
            'post_title' => $tar, 'post_name' => 'part-' . $slug . '-ar', 'post_content' => $dar, 'menu_order' => $idx + 1,
        ], ['_vx_icon' => $ico], ['_vx_icon' => $ico], $img_parts);
    }

    // 6. Seed Real Customer Installations & Operation Videos (EVA Pharma + Machinery Reels)
    $projects = [
        [
            'slug' => 'eva-pharma-chiller-utility',
            'title_en' => 'EVA Pharma — Industrial Chiller & Facility Rigging',
            'title_ar' => 'إيفا فارما — توريد ورفع وحدات التبريد الصناعية',
            'client' => 'EVA Pharma',
            'loc_en' => 'Egypt',
            'loc_ar' => 'مصر',
            'img' => $p_chiller,
            'vid' => $vids_url . 'eva-04.mp4',
            'desc_en' => 'Heavy crane rigging and rooftop commissioning of dual industrial cooling units at EVA Pharma.',
            'desc_ar' => 'أعمال الرفع والتركيب والتشغيل لوحدات التبريد الصناعية في مصنع إيفا فارما.',
        ],
        [
            'slug' => 'eva-pharma-cleanroom-line',
            'title_en' => 'EVA Pharma — Cleanroom Machinery Commissioning',
            'title_ar' => 'إيفا فارما — تشغيل خطوط الإنتاج داخل الغرف النظيفة',
            'client' => 'EVA Pharma',
            'loc_en' => 'Egypt',
            'loc_ar' => 'مصر',
            'img' => $p_vessel,
            'vid' => $vids_url . 'eva-05.mp4',
            'desc_en' => 'Automated pharmaceutical line integration, HMI control verification, and production run validation.',
            'desc_ar' => 'تكامل وتشغيل خطوط الإنتاج الدوائية والتحقق من شاشات التحكم داخل المناطق المعقمة.',
        ],
        [
            'slug' => 'cip-vessel-operation-reel',
            'title_en' => 'Stainless Steel CIP Mixing & Vessel Operation',
            'title_ar' => 'تشغيل خزانات التحضير والخلط المزودة بنظام CIP',
            'client' => 'VANTIX Field Showcase',
            'loc_en' => 'Pharmaceutical Plant, Egypt',
            'loc_ar' => 'مصنع أدوية، مصر',
            'img' => $p_cip,
            'vid' => $vids_url . 'machine-08.mp4',
            'desc_en' => 'Live cleanroom footage of PLC-controlled jacketed preparation vessels and sanitary piping.',
            'desc_ar' => 'لقطات تشغيل حية لخزانات التحضير الدوائية وتوصيلات الستانلس المعقمة بنظام تحكم PLC.',
        ],
    ];
    foreach ($projects as $idx => $pj) {
        vx_seed_linked_post('vantix_project', [
            'post_title' => $pj['title_en'], 'post_name' => $pj['slug'], 'post_content' => $pj['desc_en'], 'menu_order' => $idx + 1,
        ], [
            'post_title' => $pj['title_ar'], 'post_name' => $pj['slug'] . '-ar', 'post_content' => $pj['desc_ar'], 'menu_order' => $idx + 1,
        ], [
            '_vx_client_name' => $pj['client'], '_vx_client_loc' => $pj['loc_en'], '_vx_video_url' => $pj['vid'],
        ], [
            '_vx_client_name' => $pj['client'], '_vx_client_loc' => $pj['loc_ar'], '_vx_video_url' => $pj['vid'],
        ], $pj['img']);
    }

    // 7. Create Polylang-aware Navigation Menus for EN & AR
    $menu_slugs = ['home', 'about-us', 'products', 'services', 'spare-parts', 'contact-us'];
    foreach (['en' => 'Primary EN', 'ar' => 'Primary AR'] as $lang => $mname) {
        if (!wp_get_nav_menu_object($mname)) {
            $menu_id = wp_create_nav_menu($mname);
            foreach ($menu_slugs as $pos => $slug) {
                $p = get_page_by_path($slug);
                if (!$p) continue;
                $pid = function_exists('pll_get_post') ? (pll_get_post($p->ID, $lang) ?: $p->ID) : $p->ID;
                wp_update_nav_menu_item($menu_id, 0, [
                    'menu-item-object-id' => $pid,
                    'menu-item-object'    => 'page',
                    'menu-item-type'      => 'post_type',
                    'menu-item-status'    => 'publish',
                    'menu-item-position'  => $pos + 1,
                ]);
            }
            $locs = get_theme_mod('nav_menu_locations', []);
            $locs['primary'] = $menu_id;
            set_theme_mod('nav_menu_locations', $locs);
            $pll_opts = get_option('polylang', []);
            $theme_slug = get_stylesheet();
            $pll_opts['nav_menus'][$theme_slug]['primary'][$lang] = $menu_id;
            update_option('polylang', $pll_opts);
        }
    }

    update_option('vantix_seeded_v1', 1);
}

add_action('after_switch_theme', function () {
    if (!get_option('vantix_seeded_v1')) {
        vx_run_full_seed();
    }
});
