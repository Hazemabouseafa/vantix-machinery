<?php
/**
 * Template Name: About Us Page
 */
get_header();
$pid = get_queried_object_id();

$hero_title = vx_meta($pid, '_vx_hero_title', vx_t('About VANTIX MACHINERY', 'عن شركة VANTIX MACHINERY'));
$hero_sub   = vx_meta($pid, '_vx_hero_sub', vx_t('A Trusted Partner in Industrial Solutions', 'شريك موثوق في الحلول الصناعية والدوائية'));
$hero_img   = vx_meta($pid, '_vx_hero_img', vx_asset_url('images/hero-pharma.jpg'));

$s1_kicker  = vx_meta($pid, '_vx_sec1_kicker', vx_t('OUR STORY', 'قصتنا'));
$s1_title   = vx_meta($pid, '_vx_sec1_title', vx_t('Dependable Equipment & Industrial Sourcing', 'توريد معدات موثوقة وشراكات صناعية مستدامة'));
$s1_body    = vx_meta($pid, '_vx_sec1_body', '');
$s1_img     = vx_meta($pid, '_vx_sec1_img', vx_asset_url('images/about-facility.jpg'));

$s2_title   = vx_meta($pid, '_vx_sec2_title', vx_t('Our Vision', 'رؤيتنا'));
$s2_body    = vx_meta($pid, '_vx_sec2_body', '');
$s2_img     = vx_meta($pid, '_vx_sec2_img', vx_asset_url('images/hero-pharma.jpg'));

$cta_sub    = vx_meta($pid, '_vx_cta_sub', vx_t('OUR MISSION', 'رسالتنا'));
$cta_title  = vx_meta($pid, '_vx_cta_title', '');
$cta_btn    = vx_meta($pid, '_vx_cta_btn', vx_t('Explore Our Products', 'استكشف منتجاتنا'));

vx_render_subpage_banner($hero_title, $hero_sub, $hero_img);
?>

<section class="vx-section">
    <div class="vx-container vx-split-2">
        <div class="vx-split-media" data-reveal="media">
            <img src="<?php echo esc_url($s1_img); ?>" alt="<?php echo esc_attr($s1_title); ?>" loading="lazy">
        </div>
        <div class="vx-split-copy" data-reveal="block">
            <span class="vx-kicker"><?php echo esc_html($s1_kicker); ?></span>
            <h2 class="vx-h2"><?php echo esc_html($s1_title); ?></h2>
            <div class="vx-prose"><?php echo wpautop(esc_html($s1_body)); ?></div>
            <a class="vx-btn vx-btn-navy" href="#vx-mission">
                <span><?php echo esc_html(vx_t('Our Mission', 'رسالتنا')); ?></span>
                <?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-sm'); ?>
            </a>
        </div>
    </div>
</section>

<!-- 3 Core Pillars matching Concept -->
<section class="vx-section vx-surface-band">
    <div class="vx-container vx-pillars-3" data-stagger="cards">
        <div class="vx-pillar-card">
            <div class="vx-ico-badge vx-ico-badge-lg"><?php echo vantix_icon('trophy', 'vx-ico vx-ico-xl'); ?></div>
            <h3><?php echo esc_html(vx_t('Engineering Excellence', 'التميز الهندسي')); ?></h3>
            <p><?php echo esc_html(vx_t('High standards in equipment selection, GMP validation, and mechanical reliability.', 'معايير هندسية عالية في اختيار المعدات والتوافق مع اشتراطات GMP.')); ?></p>
        </div>
        <div class="vx-pillar-card">
            <div class="vx-ico-badge vx-ico-badge-lg"><?php echo vantix_icon('handshake', 'vx-ico vx-ico-xl'); ?></div>
            <h3><?php echo esc_html(vx_t('Long-Term Partnership', 'شراكة طويلة الأمد')); ?></h3>
            <p><?php echo esc_html(vx_t('Built on clear communication, integrity, and dependable commercial follow-through.', 'مبنية على التواصل الواضح والالتزام والدعم المستمر بعد التسليم.')); ?></p>
        </div>
        <div class="vx-pillar-card">
            <div class="vx-ico-badge vx-ico-badge-lg"><?php echo vantix_icon('target', 'vx-ico vx-ico-xl'); ?></div>
            <h3><?php echo esc_html(vx_t('Customer Focus', 'التركيز على العميل')); ?></h3>
            <p><?php echo esc_html(vx_t('Every supply recommendation starts by understanding your factory line and priorities.', 'كل ترشيح لمعدة أو مورد يبدأ بفهم احتياجات خط إنتاجك وأولوياتك.')); ?></p>
        </div>
    </div>
</section>

<!-- Our Vision Diagonal Dark Band -->
<section class="vx-vision-band">
    <div class="vx-vision-media" aria-hidden="true">
        <img src="<?php echo esc_url($s2_img); ?>" alt="" loading="lazy">
    </div>
    <div class="vx-vision-slash" aria-hidden="true"></div>
    <div class="vx-container vx-vision-inner" data-reveal="block">
        <div class="vx-vision-copy">
            <span class="vx-kicker vx-kicker-orange"><?php echo esc_html(vx_t('LOOKING AHEAD', 'نظرتنا للمستقبل')); ?></span>
            <h2 class="vx-h2 vx-text-white"><?php echo esc_html($s2_title); ?></h2>
            <p class="vx-lead vx-text-white-muted"><?php echo esc_html($s2_body); ?></p>
        </div>
    </div>
</section>

<!-- Our Values: V-A-N-T-I-X from Company Profile -->
<section class="vx-section">
    <div class="vx-container">
        <div class="vx-section-head vx-center">
            <div class="vx-kicker-line"><span><?php echo esc_html(vx_t('THE MEANING BEHIND VANTIX', 'معنى اسم VANTIX')); ?></span></div>
            <h2 class="vx-h2"><?php echo esc_html(vx_t('Our Values', 'قيمنا المؤسسية')); ?></h2>
        </div>

        <div class="vx-values-grid" data-stagger="cards">
            <?php
            $vals = [
                ['V', vx_t('VALUE', 'القيمة'), vx_t('Creating meaningful value through suitable products, practical solutions, and a customer-focused approach.', 'خلق قيمة حقيقية من خلال منتجات مناسبة وحلول عملية تضع العميل أولاً.')],
                ['A', vx_t('ADVANCED', 'التطور'), vx_t('Encouraging progress, modern thinking, and continuous operational improvement.', 'تشجيع التطور والتفكير الحديث والتحسين المستمر في الأداء.')],
                ['N', vx_t('NETWORK', 'الشبكة'), vx_t('Building strong business connections with customers, international suppliers, and partners.', 'بناء شبكة علاقات قوية مع العملاء والموردين العالميين والشركاء.')],
                ['T', vx_t('TECHNOLOGY', 'التكنولوجيا'), vx_t('Recognizing the role of modern automation and PLC technology in improving industrial operations.', 'توظيف الأتمتة والتكنولوجيا الحديثة لرفع كفاءة التشغيل الصناعي.')],
                ['I', vx_t('INDUSTRIAL', 'الصناعة'), vx_t('Understanding the technical needs and real-world challenges of manufacturing environments.', 'فهم عميق لتحديات ومتطلبات بيئات التصنيع الدوائي والصناعي.')],
                ['X', vx_t('EXCELLENCE', 'التميز'), vx_t('Striving for high standards in equipment quality, communication, and professional conduct.', 'الالتزام بأعلى معايير الجودة والوضوح والاحترافية في كل تعامل.')],
            ];
            foreach ($vals as [$letter, $word, $desc]) : ?>
                <article class="vx-value-card">
                    <div class="vx-value-letter"><?php echo esc_html($letter); ?></div>
                    <h3><?php echo esc_html($word); ?></h3>
                    <p><?php echo esc_html($desc); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Mission & Industries We Serve -->
<section class="vx-section vx-surface-band" id="vx-mission">
    <div class="vx-container vx-mission-grid">
        <div class="vx-mission-box" data-reveal="block">
            <span class="vx-kicker"><?php echo esc_html($cta_sub); ?></span>
            <h2 class="vx-h2"><?php echo esc_html(vx_t('Customer-Focused Sourcing & Lasting Trust', 'توريد متمركز حول العميل وثقة مستدامة')); ?></h2>
            <p class="vx-lead"><?php echo esc_html($cta_title); ?></p>
            <a class="vx-btn vx-btn-orange" href="<?php echo esc_url(vx_page_url('products')); ?>">
                <span><?php echo esc_html($cta_btn); ?></span>
                <?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-sm'); ?>
            </a>
        </div>
        <div class="vx-industries-box" data-reveal="block">
            <h3><?php echo esc_html(vx_t('Industries We Serve', 'القطاعات التي نخدمها')); ?></h3>
            <ul class="vx-check-list">
                <li><?php echo vantix_icon('check', 'vx-ico vx-ico-orange'); ?><span><?php echo esc_html(vx_t('Pharmaceutical & Softgel Manufacturing', 'مصانع الأدوية وإنتاج الكبسولات الجيلاتينية')); ?></span></li>
                <li><?php echo vantix_icon('check', 'vx-ico vx-ico-orange'); ?><span><?php echo esc_html(vx_t('Sterile Isolator & Cleanroom Operations', 'عمليات العزل المعقمة والغرف النظيفة')); ?></span></li>
                <li><?php echo vantix_icon('check', 'vx-ico vx-ico-orange'); ?><span><?php echo esc_html(vx_t('Industrial Production & Processing Facilities', 'منشآت الإنتاج والتجهيز الصناعي')); ?></span></li>
                <li><?php echo vantix_icon('check', 'vx-ico vx-ico-orange'); ?><span><?php echo esc_html(vx_t('Manufacturing Plants Requiring Spare Parts & Supplies', 'المصانع التي تتطلب قطع غيار ومستلزمات تشغيل أصلية')); ?></span></li>
            </ul>
        </div>
    </div>
</section>

<?php get_footer(); ?>
