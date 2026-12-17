<?php
/**
 * VANTIX MACHINERY - Bilingual (EN / AR) & Polylang Helpers
 */
if (!defined('ABSPATH')) exit;

function vx_lang() {
    if (function_exists('pll_current_language')) {
        $lang = pll_current_language('slug');
        if ($lang) return $lang;
    }
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ar'], true)) {
        return sanitize_key($_GET['lang']);
    }
    return is_rtl() ? 'ar' : 'en';
}

function vx_is_rtl() {
    return vx_lang() === 'ar' || is_rtl();
}

function vx_t($en, $ar) {
    return vx_is_rtl() ? $ar : $en;
}

function vx_opt($key, $default = '') {
    $opts = get_option('vantix_settings', []);
    $is_ar = vx_is_rtl();
    if ($is_ar && !empty($opts[$key . '_ar'])) {
        return $opts[$key . '_ar'];
    }
    if (!empty($opts[$key])) {
        return $opts[$key];
    }
    return $default;
}

function vx_clean_email($raw) {
    $clean = preg_replace('/^mailto:\s*/i', '', trim((string) $raw));
    $san   = sanitize_email($clean);
    return $san !== '' ? $san : $clean;
}

function vx_mailto_attrs($raw) {
    $addr  = vx_clean_email($raw);
    $parts = explode('@', $addr, 2);
    $u     = $parts[0] ?? '';
    $d     = $parts[1] ?? '';
    return sprintf(
        'href="mailto:%s" data-eu="%s" data-ed="%s" dir="ltr"',
        esc_attr($addr),
        esc_attr($u),
        esc_attr($d)
    );
}

function vx_meta($post_id, $key, $default = '') {
    $val = get_post_meta($post_id, $key, true);
    if ($val === '' || $val === null) return $default;
    if (is_string($val) && strpos($val, '/wp-content/') === 0) {
        return home_url($val);
    }
    return $val;
}

function vx_lines_list($raw, $defaults = []) {
    $lines = array_values(array_filter(array_map('trim', explode("\n", (string)$raw)), function ($v) {
        return $v !== '';
    }));
    return !empty($lines) ? $lines : $defaults;
}

function vx_lines_pairs($raw, $defaults = []) {
    $lines = vx_lines_list($raw, []);
    if (empty($lines)) return $defaults;
    $out = [];
    foreach ($lines as $i => $line) {
        $parts = array_map('trim', explode('|', $line, 3));
        $def = $defaults[$i] ?? ['', '', ''];
        $out[] = [
            $parts[0] !== '' ? $parts[0] : ($def[0] ?? ''),
            isset($parts[1]) && $parts[1] !== '' ? $parts[1] : ($def[1] ?? ''),
            isset($parts[2]) && $parts[2] !== '' ? $parts[2] : ($def[2] ?? ''),
        ];
    }
    return $out;
}

// Keep Polylang language URLs synced with current HTTP_HOST (localhost / Coolify)
add_filter('pll_the_language_link', function ($url) {
    if (!$url || !defined('WP_HOME')) return $url;
    $curr = wp_parse_url(WP_HOME);
    $tgt  = wp_parse_url($url);
    if (!empty($curr['host']) && !empty($tgt['host']) && ($tgt['host'] !== $curr['host'] || ($tgt['port'] ?? null) !== ($curr['port'] ?? null))) {
        $scheme = $curr['scheme'] ?? 'http';
        $port   = !empty($curr['port']) ? ':' . $curr['port'] : '';
        $path   = ($tgt['path'] ?? '/') . (!empty($tgt['query']) ? '?' . $tgt['query'] : '');
        return $scheme . '://' . $curr['host'] . $port . $path;
    }
    return $url;
});

function vx_page_url($slug_en) {
    $page = get_page_by_path($slug_en);
    if (!$page && $slug_en === 'home') {
        $front_id = (int) get_option('page_on_front');
        if ($front_id) $page = get_post($front_id);
    }
    if ($page) {
        $target_id = $page->ID;
        if (function_exists('pll_get_post')) {
            $tr = pll_get_post($page->ID, vx_lang());
            if ($tr) $target_id = $tr;
        }
        return get_permalink($target_id);
    }
    return home_url('/' . ($slug_en === 'home' ? '' : $slug_en . '/'));
}

function vx_asset_url($rel_path) {
    return get_template_directory_uri() . '/assets/' . ltrim($rel_path, '/');
}

function vx_upload_url($rel_path) {
    $upload = wp_upload_dir();
    return trailingslashit($upload['baseurl']) . 'vantix-assets/' . ltrim($rel_path, '/');
}

function vx_lang_switcher() {
    if (function_exists('pll_the_languages')) {
        $langs = pll_the_languages(['raw' => 1]);
        if (!empty($langs) && is_array($langs)) {
            $out = '<div class="vx-lang-switch" role="group" aria-label="' . esc_attr(vx_t('Language switcher', 'تبديل اللغة')) . '">';
            foreach ($langs as $slug => $info) {
                $active = !empty($info['current_lang']) ? ' is-active' : '';
                $label  = ($slug === 'ar') ? 'العربية' : 'EN';
                $out .= sprintf(
                    '<a href="%s" class="vx-lang-pill%s" hreflang="%s">%s</a>',
                    esc_url($info['url']),
                    $active,
                    esc_attr($info['locale'] ?? $slug),
                    esc_html($label)
                );
            }
            $out .= '</div>';
            return $out;
        }
    }
    $curr = vx_lang();
    return '<div class="vx-lang-switch" role="group" aria-label="Language">'
        . '<a href="' . esc_url(home_url('/')) . '" class="vx-lang-pill' . ($curr === 'en' ? ' is-active' : '') . '">EN</a>'
        . '<a href="' . esc_url(home_url('/ar/')) . '" class="vx-lang-pill' . ($curr === 'ar' ? ' is-active' : '') . '">العربية</a>'
        . '</div>';
}

function vx_menu_fallback() {
    $items = [
        ['home',        vx_t('Home', 'الرئيسية')],
        ['about-us',    vx_t('About Us', 'من نحن')],
        ['products',    vx_t('Products', 'المنتجات')],
        ['services',    vx_t('Services', 'الخدمات')],
        ['spare-parts', vx_t('Spare Parts', 'قطع الغيار')],
        ['contact-us',  vx_t('Contact Us', 'تواصل معنا')],
    ];
    $current_id = get_queried_object_id();
    foreach ($items as [$slug, $label]) {
        $url = vx_page_url($slug);
        $page = get_page_by_path($slug);
        $tr_id = ($page && function_exists('pll_get_post')) ? (int)pll_get_post($page->ID, vx_lang()) : ($page ? $page->ID : 0);
        $is_curr = ($slug === 'home' && is_front_page()) || ($tr_id && $tr_id === $current_id);
        printf(
            '<li><a href="%s"%s>%s</a></li>',
            esc_url($url),
            $is_curr ? ' aria-current="page"' : '',
            esc_html($label)
        );
    }
}

// Register Polylang translation support for CPTs & Taxonomies cleanly
add_filter('pll_get_post_types', function ($types, $is_settings) {
    $types['vantix_product'] = 'vantix_product';
    $types['vantix_service'] = 'vantix_service';
    $types['vantix_part']    = 'vantix_part';
    $types['vantix_project'] = 'vantix_project';
    return $types;
}, 10, 2);

add_filter('pll_get_taxonomies', function ($taxs, $is_settings) {
    $taxs['vantix_category'] = 'vantix_category';
    $taxs['vantix_supplier'] = 'vantix_supplier';
    return $taxs;
}, 10, 2);
