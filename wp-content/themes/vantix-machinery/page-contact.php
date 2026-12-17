<?php
/**
 * Template Name: Contact Us Page
 */
get_header();
$pid = get_queried_object_id();

$hero_title = vx_meta($pid, '_vx_hero_title', vx_t('Contact Us', 'تواصل معنا'));
$hero_sub   = vx_meta($pid, '_vx_hero_sub', vx_t("We're Here to Help", 'نحن هنا لمساعدتك'));
$hero_img   = vx_meta($pid, '_vx_hero_img', vx_asset_url('images/contact-support.jpg'));

$s1_title   = vx_meta($pid, '_vx_sec1_title', vx_t('Get in Touch', 'تواصل معنا مباشرة'));
$s1_body    = vx_meta($pid, '_vx_sec1_body', '');
$form_title = vx_meta($pid, '_vx_sec2_title', vx_t('Send Us a Message', 'أرسل لنا رسالة'));
$submit_lbl = vx_meta($pid, '_vx_cta_btn', vx_t('Send Message', 'إرسال الرسالة'));

$email   = vx_clean_email(vx_opt('contact_email', 'sales@vantixmachinery.com'));
$phone   = vx_opt('contact_phone', '+20 100 123 4567');
$address = vx_opt('address', vx_t('Industrial Zone, Cairo, Egypt', 'المنطقة الصناعية، القاهرة، مصر'));
$linkedin = vx_opt('linkedin_url', 'https://www.linkedin.com');
$youtube  = vx_opt('youtube_url', 'https://www.youtube.com');
$prefill_machine = isset($_GET['machine']) ? sanitize_text_field(wp_unslash($_GET['machine'])) : '';

vx_render_subpage_banner($hero_title, $hero_sub, $hero_img);
?>

<section class="vx-section vx-surface-band" id="contact-form-box">
    <div class="vx-container vx-contact-grid">
        <div class="vx-contact-info" data-reveal="block">
            <h2 class="vx-h2"><?php echo esc_html($s1_title); ?></h2>
            <p class="vx-lead"><?php echo esc_html($s1_body); ?></p>

            <ul class="vx-contact-list">
                <li>
                    <span class="vx-ico-circle"><?php echo vantix_icon('pin', 'vx-ico'); ?></span>
                    <div>
                        <strong><?php echo esc_html(vx_t('Address', 'العنوان')); ?></strong>
                        <span><?php echo esc_html($address); ?></span>
                    </div>
                </li>
                <li>
                    <span class="vx-ico-circle"><?php echo vantix_icon('phone', 'vx-ico'); ?></span>
                    <div>
                        <strong><?php echo esc_html(vx_t('Telephone', 'الهاتف')); ?></strong>
                        <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $phone)); ?>" class="vx-num" dir="ltr"><?php echo esc_html($phone); ?></a>
                    </div>
                </li>
                <li>
                    <!--email_off-->
                    <a class="vx-ico-circle vx-mailto" <?php echo vx_mailto_attrs($email); ?> aria-label="<?php echo esc_attr($email); ?>"><?php echo vantix_icon('envelope', 'vx-ico'); ?></a>
                    <div>
                        <strong><?php echo esc_html(vx_t('Email', 'البريد الإلكتروني')); ?></strong>
                        <a class="vx-mailto" <?php echo vx_mailto_attrs($email); ?>><span class="vx-mailto-text"><?php echo esc_html($email); ?></span></a>
                    </div>
                    <!--/email_off-->
                </li>
            </ul>

            <div class="vx-contact-social">
                <?php if ($linkedin) : ?><a href="<?php echo esc_url($linkedin); ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><?php echo vantix_icon('linkedin', 'vx-ico'); ?></a><?php endif; ?>
                <?php if ($youtube) : ?><a href="<?php echo esc_url($youtube); ?>" target="_blank" rel="noopener" aria-label="YouTube"><?php echo vantix_icon('youtube', 'vx-ico'); ?></a><?php endif; ?>
            </div>
        </div>

        <div class="vx-contact-card" data-reveal="block">
            <h2 class="vx-h3"><?php echo esc_html($form_title); ?></h2>
            <form id="vx-quote-form" class="vx-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" novalidate>
                <input type="hidden" name="action" value="vx_quote_post">
                <?php wp_nonce_field('vx_quote_action', 'vx_quote_nonce'); ?>
                <input type="text" name="vx_hp_url" class="vx-hp" tabindex="-1" aria-hidden="true" autocomplete="off">

                <div class="vx-field-row">
                    <div class="vx-field">
                        <label for="vx-name"><?php echo esc_html(vx_t('Full Name', 'الاسم بالكامل')); ?> <span aria-hidden="true">*</span></label>
                        <input type="text" id="vx-name" name="full_name" required autocomplete="name" enterkeyhint="next" aria-describedby="vx-name-err">
                        <span class="vx-field-err" id="vx-name-err" role="alert"></span>
                    </div>
                    <div class="vx-field">
                        <label for="vx-company"><?php echo esc_html(vx_t('Company / Factory', 'اسم الشركة / المصنع')); ?></label>
                        <input type="text" id="vx-company" name="company" autocomplete="organization" enterkeyhint="next">
                    </div>
                </div>

                <div class="vx-field-row">
                    <div class="vx-field">
                        <label for="vx-email"><?php echo esc_html(vx_t('Email Address', 'البريد الإلكتروني')); ?> <span aria-hidden="true">*</span></label>
                        <input type="email" id="vx-email" name="email" required autocomplete="email" autocorrect="off" autocapitalize="none" spellcheck="false" enterkeyhint="next" aria-describedby="vx-email-err">
                        <span class="vx-field-err" id="vx-email-err" role="alert"></span>
                    </div>
                    <div class="vx-field">
                        <label for="vx-phone"><?php echo esc_html(vx_t('Phone Number', 'رقم الهاتف')); ?></label>
                        <input type="tel" id="vx-phone" name="phone" autocomplete="tel" inputmode="tel" enterkeyhint="next">
                    </div>
                </div>

                <div class="vx-field">
                    <label for="vx-product"><?php echo esc_html(vx_t('Machine / Inquiry Topic', 'الماكينة أو موضوع الطلب')); ?></label>
                    <input type="text" id="vx-product" name="product" value="<?php echo esc_attr($prefill_machine); ?>" placeholder="<?php echo esc_attr(vx_t('e.g., Softgel Encapsulator, GISTOOL-100, Spare Parts', 'مثال: خط كبسولات جيلاتينية، GISTOOL-100، قطع غيار')); ?>">
                </div>

                <div class="vx-field">
                    <label for="vx-msg"><?php echo esc_html(vx_t('Your Message', 'تفاصيل الرسالة')); ?> <span aria-hidden="true">*</span></label>
                    <textarea id="vx-msg" name="message" rows="4" required enterkeyhint="done" aria-describedby="vx-msg-err"></textarea>
                    <span class="vx-field-err" id="vx-msg-err" role="alert"></span>
                </div>

                <button type="submit" class="vx-btn vx-btn-orange vx-btn-full">
                    <span><?php echo esc_html($submit_lbl); ?></span>
                    <?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-sm'); ?>
                </button>

                <div class="vx-form-status" id="vx-quote-status" role="status" aria-live="polite">
                    <?php if (isset($_GET['vx_status']) && $_GET['vx_status'] === 'sent') : ?>
                        <span class="is-ok"><?php echo esc_html(vx_t('Your inquiry has been received. Our team will respond shortly.', 'تم استلام طلبك بنجاح وسيتواصل معك فريقنا قريباً.')); ?></span>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</section>

<?php get_footer(); ?>
