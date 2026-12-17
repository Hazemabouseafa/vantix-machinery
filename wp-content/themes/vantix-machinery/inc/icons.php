<?php
/**
 * VANTIX MACHINERY - Brand Marks & Technical Line Icon System
 */
if (!defined('ABSPATH')) exit;

function vantix_logo_markup($variant = 'dark', $class = '') {
    $opts = get_option('vantix_settings', []);
    $custom_id = ($variant === 'light') ? ($opts['logo_footer_id'] ?? 0) : ($opts['logo_header_id'] ?? 0);
    if ($custom_id) {
        $url = wp_get_attachment_image_url((int)$custom_id, 'full');
        if ($url) {
            return sprintf(
                '<img src="%s" alt="VANTIX MACHINERY" class="vx-logo-img %s" width="176" height="46">',
                esc_url($url),
                esc_attr($class)
            );
        }
    }
    $text_color = ($variant === 'light') ? '#FFFFFF' : 'var(--vx-navy, #0B2545)';
    $sub_color  = ($variant === 'light') ? 'rgba(255,255,255,0.92)' : 'var(--vx-navy, #0B2545)';
    $orange     = 'var(--vx-orange, #EC6E1D)';
    ob_start();
    ?>
    <svg class="vx-brand-svg <?php echo esc_attr($class); ?>" viewBox="10 18 382 134" width="166" height="58" direction="ltr" style="direction:ltr;unicode-bidi:bidi-override;" role="img" aria-label="VANTIX MACHINERY">
        <!-- V Left Diagonal Arm -->
        <polygon points="14,58 39,58 63,101 50,124" fill="<?php echo esc_attr($text_color); ?>"/>
        <!-- V Right Diagonal Arm (rounded top-left corner, crisp parallel gap, flat base) -->
        <path d="M93,65 C97,59 102,58 109,58 L116,58 L78,130 L52,130 L85,78 Z" fill="<?php echo esc_attr($text_color); ?>"/>
        <!-- Dynamic Orange Crescent Swoosh arching from inside V over A-N -->
        <path d="M66,93 C58,76 74,56 104,40 C135,24 168,20 194,23 C170,23 140,29 114,44 C90,58 75,75 66,93 Z" fill="<?php echo esc_attr($orange); ?>"/>
        <!-- A -->
        <path d="M137,58 L153,58 L178,113 L161,113 L156,100 L132,100 L127,113 L110,113 Z M145,73 L137,90 L152,90 Z" fill-rule="evenodd" fill="<?php echo esc_attr($text_color); ?>"/>
        <!-- N -->
        <polygon points="185,58 198,58 228,96 228,58 241,58 241,113 228,113 198,75 198,113 185,113" fill="<?php echo esc_attr($text_color); ?>"/>
        <!-- T -->
        <polygon points="249,58 299,58 299,69 281,69 281,113 267,113 267,69 249,69" fill="<?php echo esc_attr($text_color); ?>"/>
        <!-- I -->
        <rect x="306" y="58" width="14" height="55" fill="<?php echo esc_attr($text_color); ?>"/>
        <!-- X (Collinear Navy \ + Bottom-Left / + Orange Top-Right / overlapping cleanly at intersection) -->
        <polygon points="328,58 345,58 387,113 370,113" fill="<?php echo esc_attr($text_color); ?>"/>
        <polygon points="327,113 344,113 363,87 353,75" fill="<?php echo esc_attr($text_color); ?>"/>
        <polygon points="347,86 368,58 385,58 361,91" fill="<?php echo esc_attr($orange); ?>" fill-opacity="0.9"/>
        <!-- MACHINERY Subtitle -->
        <text x="244" y="146" text-anchor="middle" direction="ltr" fill="<?php echo esc_attr($sub_color); ?>" font-family="Barlow, sans-serif" font-weight="700" font-size="22.5" letter-spacing="13.8">MACHINERY</text>
    </svg>
    <?php
    return trim(ob_get_clean());
}

function vantix_icon($name, $class = 'vx-ico') {
    $paths = [
        'chevron-right' => '<path d="M9 6l6 6-6 6"/>',
        'arrow-right'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'chevron-down'  => '<path d="M6 9l6 6 6-6"/>',
        'envelope'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
        'phone'         => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.8a2 2 0 0 1-.4 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
        'pin'           => '<path d="M12 21s-6-5.4-6-10.5a6 6 0 1 1 12 0C18 15.6 12 21 12 21z"/><circle cx="12" cy="10.5" r="2.2"/>',
        'chip'          => '<rect x="7" y="7" width="10" height="10" rx="1.5"/><path d="M9 1v3M15 1v3M9 20v3M15 20v3M1 9h3M1 15h3M20 9h3M20 15h3M10 10h4v4h-4z"/>',
        'handshake'     => '<path d="M11 17l-4-4a2.5 2.5 0 0 1 0-3.5l2.5-2.5a2 2 0 0 1 2.8 0L14 8.7l1.7-1.7a2 2 0 0 1 2.8 0l2.5 2.5a2.5 2.5 0 0 1 0 3.5l-5.5 5.5a2 2 0 0 1-2.8 0"/><path d="M3 10l4-4 3 3M21 10l-4-4"/>',
        'headset'       => '<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="2" y="13" width="4" height="6" rx="1.5"/><rect x="18" y="13" width="4" height="6" rx="1.5"/><path d="M20 19v1a2 2 0 0 1-2 2h-4"/>',
        'tools'         => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.8-3.8a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9z"/>',
        'training'      => '<rect x="3" y="4" width="18" height="12" rx="1.5"/><path d="M12 16v4M8 20h8M7 10l3-2 3 2 4-3"/>',
        'gears'         => '<circle cx="9" cy="9" r="3"/><path d="M9 3v1.5M9 13.5V15M3 9h1.5M13.5 9H15M4.8 4.8l1 1M12.2 12.2l1 1M13.2 4.8l-1 1M5.8 12.2l-1 1"/><circle cx="16.5" cy="16.5" r="2.5"/><path d="M16.5 12v1.5M16.5 19.5V21M12 16.5h1.5M19.5 16.5H21"/>',
        'diamond'       => '<path d="M6 3h12l4 6-10 12L2 9l4-6z"/><path d="M2 9h20M12 21L8 9l4-6 4 6-4 12z"/>',
        'bulb'          => '<path d="M9 18h6M10 21h4M12 2a7 7 0 0 0-4 12.7c.7.6 1 1.4 1 2.3h6c0-.9.3-1.7 1-2.3A7 7 0 0 0 12 2z"/>',
        'team'          => '<circle cx="9" cy="8" r="3"/><path d="M3 19c0-3 2.7-5 6-5s6 2 6 5"/><circle cx="17" cy="9" r="2.2"/><path d="M16.5 14.5c2.5.4 4.5 2 4.5 4.5"/>',
        'globe'         => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
        'shield'        => '<path d="M12 2l8 3v6c0 5.5-3.4 9.7-8 11-4.6-1.3-8-5.5-8-11V5l8-3z"/><path d="M9 12l2 2 4-4"/>',
        'check'         => '<path d="M20 6L9 17l-5-5"/>',
        'download'      => '<path d="M12 3v12M7 10l5 5 5-5M4 20h16"/>',
        'play'          => '<polygon points="7,5 19,12 7,19" fill="currentColor" stroke="none"/>',
        'search'        => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>',
        'menu'          => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close'         => '<path d="M6 6l12 12M18 6L6 18"/>',
        'trophy'        => '<path d="M8 21h8M12 17v4M7 4h10v6a5 5 0 0 1-10 0V4zM7 6H4v2a3 3 0 0 0 3 3M17 6h3v2a3 3 0 0 1-3 3"/>',
        'target'        => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/>',
        'linkedin'      => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 11v5M8 8v.1M12 16v-5M12 12.5c0-1.1.9-1.5 2-1.5s2 .6 2 2v3"/>',
        'youtube'       => '<rect x="2" y="5" width="20" height="14" rx="4"/><polygon points="10,9 16,12 10,15" fill="currentColor" stroke="none"/>',
        'network'       => '<circle cx="12" cy="5" r="2.5"/><circle cx="5" cy="18" r="2.5"/><circle cx="19" cy="18" r="2.5"/><path d="M10.8 7.2L6.2 15.8M13.2 7.2l4.6 8.6M7.5 18h9"/>',
        'whatsapp'      => '<path d="M20 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20l1.2-4.2A8.5 8.5 0 1 1 20 11.5z"/><path d="M9.3 8.8c.2-.4.4-.4.7-.4h.6c.2 0 .4.1.5.4l.7 1.6c.1.2 0 .4-.1.6l-.5.6c-.1.1-.2.3-.1.5.3.6.9 1.3 1.5 1.8.6.5 1.2.8 1.6 1 .2.1.4 0 .5-.1l.7-.8c.2-.2.4-.2.6-.1l1.5.7c.2.1.4.3.4.5v.6c0 .4-.2.8-.6 1-.5.3-1.2.4-2 .2-1.5-.3-3.1-1.3-4.3-2.6-1.2-1.3-2-2.8-2.2-4.1-.1-.7 0-1.3.4-1.7l.6-.6z"/>',
    ];
    $d = $paths[$name] ?? $paths['chevron-right'];
    $flip = in_array($name, ['chevron-right', 'arrow-right'], true) ? ' vx-ico-dir' : '';
    return sprintf(
        '<svg class="%s%s" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%s</svg>',
        esc_attr($class),
        $flip,
        $d
    );
}
