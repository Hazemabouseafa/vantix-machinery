<?php
get_header();
$pid = get_queried_object_id();

$hero_title = vx_meta($pid, '_vx_hero_title', vx_t('Innovative Machinery for a *Healthier* Tomorrow', 'ماكينات مبتكرة لمستقبل *أكثر صحة*'));
$hero_sub   = vx_meta($pid, '_vx_hero_sub', vx_t('Your Partner in Industrial Solutions', 'شريكك الموثوق في الحلول الصناعية'));
$hero_cta1  = vx_meta($pid, '_vx_hero_cta1', vx_t('Explore Our Products', 'استكشف منتجاتنا'));
$hero_cta2  = vx_meta($pid, '_vx_hero_cta2', vx_t('Contact Us', 'تواصل معنا'));
$hero_img   = vx_meta($pid, '_vx_hero_img', vx_asset_url('images/hero-pharma.jpg'));

$s1_kicker  = vx_meta($pid, '_vx_sec1_kicker', vx_t('ABOUT VANTIX MACHINERY', 'عن فانتيكس للماكينات'));
$s1_title   = vx_meta($pid, '_vx_sec1_title', vx_t('Engineering Excellence for the Pharmaceutical Industry', 'التميز الهندسي لقطاع الصناعات الدوائية'));
$s1_body    = vx_meta($pid, '_vx_sec1_body', vx_t('VANTIX MACHINERY is a trusted supply partner delivering pharmaceutical machinery, industrial equipment, spare parts, and dedicated support in Egypt.', 'تعد فانتيكس للماكينات شريكاً موثوقاً لتوريد ماكينات الأدوية والمعدات الصناعية وقطع الغيار والدعم الفني في مصر.'));
$s1_img     = vx_meta($pid, '_vx_sec1_img', vx_asset_url('images/about-facility.jpg'));

$s2_title   = vx_meta($pid, '_vx_sec2_title', vx_t('Comprehensive Range of Machinery', 'مجموعة شاملة من الماكينات الصناعية'));
$s2_body    = vx_meta($pid, '_vx_sec2_body', vx_t('From installation to ongoing support, we are committed to keeping your operations running at peak performance.', 'من التركيب والتشغيل إلى الدعم الفني المستمر، نلتزم باستمرار خطوط إنتاجك بأعلى كفاءة.'));
$s2_img     = vx_meta($pid, '_vx_sec2_img', vx_asset_url('images/services-technician.jpg'));

$cta_sub    = vx_meta($pid, '_vx_cta_sub', vx_t('WHY CHOOSE VANTIX', 'لماذا تختار VANTIX'));
$cta_title  = vx_meta($pid, '_vx_cta_title', vx_t('Your Success Is Our Priority', 'نجاح مصنعك هو أولويتنا'));
$cta_btn    = vx_meta($pid, '_vx_cta_btn', vx_t('Get in Touch', 'تواصل معنا'));

$upload_prod = vx_upload_url('products/');
$hero_slides = [
    $hero_img,
    $upload_prod . 'sinagel-gelatin-cip.jpg',
    $upload_prod . 'biodeconta-isolator-gloves.jpg',
];
?>

<!-- 1. Diagonal Split Hero -->
<section class="vx-hero" data-intro>
    <div class="vx-hero-slides" aria-hidden="true">
        <?php foreach ($hero_slides as $idx => $surl) : ?>
            <img src="<?php echo esc_url($surl); ?>" alt="" class="vx-hero-slide<?php echo $idx === 0 ? ' is-active' : ''; ?>" data-slide="<?php echo esc_attr($idx); ?>" loading="<?php echo $idx === 0 ? 'eager' : 'lazy'; ?>" <?php echo $idx === 0 ? 'fetchpriority="high"' : ''; ?>>
        <?php endforeach; ?>
    </div>
    <div class="vx-hero-wing" aria-hidden="true"></div>
    <div class="vx-hero-ribbons" aria-hidden="true">
        <span class="vx-ribbon vx-ribbon-navy"></span>
        <span class="vx-ribbon vx-ribbon-orange"></span>
    </div>

    <div class="vx-container vx-hero-inner">
        <div class="vx-hero-content">
            <h1 class="vx-hero-title" data-split-hero><?php echo wp_kses_post(vx_format_title_html($hero_title)); ?></h1>
            <p class="vx-hero-sub" data-intro-meta><?php echo esc_html($hero_sub); ?></p>
            <div class="vx-hero-actions" data-intro-meta>
                <a class="vx-btn vx-btn-orange" href="<?php echo esc_url(vx_page_url('products')); ?>">
                    <span><?php echo esc_html($hero_cta1); ?></span>
                    <?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-sm'); ?>
                </a>
                <a class="vx-btn vx-btn-outline" href="<?php echo esc_url(vx_page_url('contact-us')); ?>">
                    <span><?php echo esc_html($hero_cta2); ?></span>
                    <?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-sm'); ?>
                </a>
            </div>
            <div class="vx-hero-dots" role="tablist" aria-label="<?php echo esc_attr(vx_t('Hero slides', 'شرائح العرض')); ?>">
                <?php foreach ($hero_slides as $idx => $_u) : ?>
                    <button type="button" class="vx-dot<?php echo $idx === 0 ? ' is-active' : ''; ?>" data-dot="<?php echo esc_attr($idx); ?>" aria-label="<?php echo esc_attr(sprintf(vx_t('Slide %d', 'الشريحة %d'), $idx + 1)); ?>" aria-selected="<?php echo $idx === 0 ? 'true' : 'false'; ?>"></button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- 2. About VANTIX Overview + 3 Pillars -->
<section class="vx-section vx-about-band">
    <div class="vx-container vx-about-home-grid">
        <div class="vx-about-home-media" data-reveal="media">
            <img src="<?php echo esc_url($s1_img); ?>" alt="<?php echo esc_attr($s1_title); ?>" loading="eager">
        </div>
        <div class="vx-about-home-copy" data-reveal="block">
            <span class="vx-kicker"><?php echo esc_html($s1_kicker); ?></span>
            <h2 class="vx-h2"><?php echo esc_html($s1_title); ?></h2>
            <p class="vx-lead"><?php echo esc_html($s1_body); ?></p>
            <a class="vx-btn vx-btn-navy" href="<?php echo esc_url(vx_page_url('about-us')); ?>">
                <span><?php echo esc_html(vx_t('Learn More', 'اعرف المزيد')); ?></span>
                <?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-sm'); ?>
            </a>
        </div>
        <div class="vx-about-pillars" data-stagger="cards">
            <div class="vx-pillar-row">
                <div class="vx-ico-badge"><?php echo vantix_icon('chip', 'vx-ico vx-ico-lg'); ?></div>
                <div>
                    <h3><?php echo esc_html(vx_t('Advanced Technology', 'تكنولوجيا متطورة')); ?></h3>
                    <p><?php echo esc_html(vx_t('PLC automation, servo precision, and GMP compliance.', 'أتمتة PLC ودقة سيرفو وتوافق مع معايير GMP.')); ?></p>
                </div>
            </div>
            <div class="vx-pillar-row">
                <div class="vx-ico-badge"><?php echo vantix_icon('handshake', 'vx-ico vx-ico-lg'); ?></div>
                <div>
                    <h3><?php echo esc_html(vx_t('Reliable Partnership', 'شراكة موثوقة')); ?></h3>
                    <p><?php echo esc_html(vx_t('Transparent sourcing and long-term factory support.', 'توريد شفاف وعلاقات عمل طويلة الأمد مع المصانع.')); ?></p>
                </div>
            </div>
            <div class="vx-pillar-row">
                <div class="vx-ico-badge"><?php echo vantix_icon('headset', 'vx-ico vx-ico-lg'); ?></div>
                <div>
                    <h3><?php echo esc_html(vx_t('Dedicated Support', 'دعم فني متخصص')); ?></h3>
                    <p><?php echo esc_html(vx_t('Responsive technical guidance and spare parts supply.', 'دعم هندسي سريع وتوفير قطع الغيار والمستلزمات.')); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Comprehensive Range of Machinery (5-Column Showcase matching Concept) -->
<section class="vx-section vx-surface-band">
    <div class="vx-container">
        <div class="vx-section-head vx-center">
            <div class="vx-kicker-line"><span><?php echo esc_html(vx_t('OUR PRODUCTS', 'منتجاتنا')); ?></span></div>
            <h2 class="vx-h2" data-reveal="lines"><?php echo esc_html($s2_title); ?></h2>
        </div>

        <div class="vx-home-prod-grid" data-stagger="cards">
            <?php
            $q = new WP_Query([
                'post_type'      => 'vantix_product',
                'posts_per_page' => 5,
                'meta_key'       => '_vx_featured',
                'meta_value'     => '1',
                'orderby'        => 'menu_order',
                'order'          => 'ASC',
                'lang'           => vx_lang(),
            ]);
            if (!$q->have_posts()) {
                $q = new WP_Query([
                    'post_type'      => 'vantix_product',
                    'posts_per_page' => 5,
                    'orderby'        => 'menu_order',
                    'order'          => 'ASC',
                    'lang'           => vx_lang(),
                ]);
            }
            while ($q->have_posts()) : $q->the_post();
                get_template_part('template-parts/product-card', null, ['post_id' => get_the_ID(), 'compact' => true]);
            endwhile;
            wp_reset_postdata();
            ?>
        </div>

        <!-- All 9 Categories Quick Chips -->
        <div class="vx-cat-chips" data-reveal="block">
            <?php
            $cats = get_terms(['taxonomy' => 'vantix_category', 'hide_empty' => false, 'lang' => vx_lang()]);
            if ($cats && !is_wp_error($cats)) :
                foreach ($cats as $cat) : ?>
                    <a class="vx-cat-chip" href="<?php echo esc_url(add_query_arg('cat', $cat->slug, vx_page_url('products'))); ?>">
                        <?php echo esc_html($cat->name); ?>
                    </a>
                <?php endforeach;
            endif; ?>
        </div>
    </div>
</section>

<!-- 4. Our Services Split + Technician Image -->
<section class="vx-section vx-services-split">
    <div class="vx-container vx-services-home-grid">
        <div class="vx-services-home-left" data-reveal="block">
            <span class="vx-kicker"><?php echo esc_html(vx_t('OUR SERVICES', 'خدماتنا')); ?></span>
            <h2 class="vx-h2"><?php echo esc_html(vx_t('Complete Support Throughout Your Journey', 'دعم متكامل طوال رحلتك الإنتاجية')); ?></h2>
            <p class="vx-lead"><?php echo esc_html($s2_body); ?></p>
            <a class="vx-btn vx-btn-navy" href="<?php echo esc_url(vx_page_url('services')); ?>">
                <span><?php echo esc_html(vx_t('Our Services', 'كل الخدمات')); ?></span>
                <?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-sm'); ?>
            </a>
        </div>

        <div class="vx-services-mini-4" data-stagger="cards">
            <?php
            $svc_items = [
                ['tools', vx_t('Installation & Commissioning', 'التركيب والتشغيل')],
                ['headset', vx_t('Technical Support', 'الدعم الفني')],
                ['training', vx_t('Training Programs', 'برامج التدريب')],
                ['gears', vx_t('Spare Parts Supply', 'توريد قطع الغيار')],
            ];
            foreach ($svc_items as [$ico, $lbl]) : ?>
                <div class="vx-mini-svc">
                    <div class="vx-ico-badge"><?php echo vantix_icon($ico, 'vx-ico vx-ico-lg'); ?></div>
                    <span><?php echo esc_html($lbl); ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="vx-services-home-media" data-reveal="media">
            <div class="vx-diag-frame">
                <img src="<?php echo esc_url($s2_img); ?>" alt="<?php echo esc_attr(vx_t('VANTIX Field Service Engineer', 'مهندس الخدمة الميدانية')); ?>" loading="eager">
            </div>
        </div>
    </div>
</section>

<!-- 5. Customer Installations & Field Reels (EVA Pharma) -->
<?php
$proj_q = new WP_Query([
    'post_type'      => 'vantix_project',
    'posts_per_page' => 3,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
    'lang'           => vx_lang(),
]);
if ($proj_q->have_posts()) : ?>
<section class="vx-section vx-surface-band vx-projects-band">
    <div class="vx-container">
        <div class="vx-section-head">
            <div>
                <span class="vx-kicker"><?php echo esc_html(vx_t('PROVEN IN THE FIELD', 'مشاريع وتركيبات فعلية')); ?></span>
                <h2 class="vx-h2"><?php echo esc_html(vx_t('Customer Installations & Operation Reels', 'توريدات العملاء ولقطات التشغيل')); ?></h2>
            </div>
            <a class="vx-btn vx-btn-outline-dark" href="<?php echo esc_url(vx_page_url('products')); ?>">
                <span><?php echo esc_html(vx_t('Browse All Equipment', 'استعراض كل المعدات')); ?></span>
                <?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-sm'); ?>
            </a>
        </div>
        <div class="vx-projects-grid" data-stagger="cards">
            <?php while ($proj_q->have_posts()) : $proj_q->the_post();
                $pimg = get_the_post_thumbnail_url(get_the_ID(), 'large') ?: vx_asset_url('images/hero-pharma.jpg');
                $pvid = vx_meta(get_the_ID(), '_vx_video_url');
                $pcli = vx_meta(get_the_ID(), '_vx_client_name');
                $ploc = vx_meta(get_the_ID(), '_vx_client_loc');
                $vpayload = wp_json_encode([
                    'title'   => get_the_title(),
                    'client'  => $pcli,
                    'loc'     => $ploc,
                    'video'   => $pvid,
                    'summary' => wp_strip_all_tags(get_the_content()),
                    'img'     => $pimg,
                ]);
            ?>
            <article class="vx-proj-card">
                <div class="vx-proj-thumb">
                    <img src="<?php echo esc_url($pimg); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="eager">
                    <?php if ($pvid) : ?>
                        <button type="button" class="vx-play-btn vx-open-video" data-video="<?php echo esc_attr($vpayload); ?>" aria-label="<?php echo esc_attr(vx_t('Play video', 'تشغيل الفيديو')); ?>">
                            <?php echo vantix_icon('play', 'vx-ico'); ?>
                        </button>
                    <?php endif; ?>
                    <?php if ($pcli) : ?><span class="vx-proj-client"><?php echo esc_html($pcli); ?></span><?php endif; ?>
                </div>
                <div class="vx-proj-body">
                    <h3><?php echo esc_html(get_the_title()); ?></h3>
                    <p><?php echo esc_html(wp_strip_all_tags(get_the_content())); ?></p>
                </div>
            </article>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 6. Why Choose VANTIX Dark Navy Band -->
<section class="vx-why-band">
    <div class="vx-container vx-why-grid">
        <div class="vx-why-head" data-reveal="block">
            <span class="vx-kicker vx-kicker-orange"><?php echo esc_html($cta_sub); ?></span>
            <h2 class="vx-h2 vx-text-white"><?php echo esc_html($cta_title); ?></h2>
        </div>

        <div class="vx-why-pillars" data-stagger="cards">
            <div class="vx-why-item">
                <?php echo vantix_icon('diamond', 'vx-ico vx-ico-xl vx-ico-orange'); ?>
                <span><?php echo esc_html(vx_t('Quality & Reliability', 'الجودة والموثوقية')); ?></span>
            </div>
            <div class="vx-why-item">
                <?php echo vantix_icon('bulb', 'vx-ico vx-ico-xl vx-ico-orange'); ?>
                <span><?php echo esc_html(vx_t('Innovative Solutions', 'حلول عملية مبتكرة')); ?></span>
            </div>
            <div class="vx-why-item">
                <?php echo vantix_icon('team', 'vx-ico vx-ico-xl vx-ico-orange'); ?>
                <span><?php echo esc_html(vx_t('Expert Team', 'فريق هندسي خبير')); ?></span>
            </div>
            <div class="vx-why-item">
                <?php echo vantix_icon('globe', 'vx-ico vx-ico-xl vx-ico-orange'); ?>
                <span><?php echo esc_html(vx_t('Global Presence', 'شراكات توريد عالمية')); ?></span>
            </div>
        </div>

        <div class="vx-why-cta">
            <a class="vx-btn vx-btn-white" href="<?php echo esc_url(vx_page_url('contact-us')); ?>">
                <span><?php echo esc_html($cta_btn); ?></span>
                <?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-sm vx-ico-orange'); ?>
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
