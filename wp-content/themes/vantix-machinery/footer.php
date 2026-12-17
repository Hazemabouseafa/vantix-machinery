<?php
if (!defined('ABSPATH')) exit;
$email    = vx_clean_email(vx_opt('contact_email', 'sales@vantixmachinery.com'));
$phone    = vx_opt('contact_phone', '+20 100 123 4567');
$address  = vx_opt('address', vx_t('Industrial Zone, Cairo, Egypt', 'المنطقة الصناعية، القاهرة، مصر'));
$linkedin = vx_opt('linkedin_url', 'https://www.linkedin.com');
$youtube  = vx_opt('youtube_url', 'https://www.youtube.com');
$wa       = vx_opt('whatsapp', '201001234567');
?>
</main>

<footer class="vx-footer" id="vx-footer">
    <div class="vx-container vx-footer-grid">
        <div class="vx-footer-brand">
            <a href="<?php echo esc_url(vx_page_url('home')); ?>" aria-label="VANTIX MACHINERY">
                <?php echo vantix_logo_markup('light', 'vx-footer-logo'); ?>
            </a>
            <p class="vx-footer-tagline"><?php echo esc_html(vx_opt('tagline', vx_t('Your Partner in Industrial Solutions', 'شريكك في الحلول الصناعية'))); ?></p>
            <p class="vx-footer-acro"><?php echo esc_html(vx_opt('footer_acro', 'VALUE • ADVANCED • NETWORK • TECHNOLOGY • INDUSTRIAL • EXCELLENCE')); ?></p>
        </div>

        <div class="vx-footer-col">
            <h3><?php echo esc_html(vx_opt('footer_contact_title', vx_t('Contact Us', 'تواصل معنا'))); ?></h3>
            <ul class="vx-footer-contact">
                <li>
                    <?php echo vantix_icon('pin', 'vx-ico vx-ico-orange'); ?>
                    <span><?php echo esc_html($address); ?></span>
                </li>
                <li>
                    <?php echo vantix_icon('phone', 'vx-ico vx-ico-orange'); ?>
                    <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $phone)); ?>" class="vx-num" dir="ltr"><?php echo esc_html($phone); ?></a>
                </li>
                <li>
                    <!--email_off-->
                    <a class="vx-mailto" <?php echo vx_mailto_attrs($email); ?> style="display:inline-flex;align-items:flex-start;gap:0.55rem">
                        <?php echo vantix_icon('envelope', 'vx-ico vx-ico-orange'); ?>
                        <span class="vx-mailto-text"><?php echo esc_html($email); ?></span>
                    </a>
                    <!--/email_off-->
                </li>
            </ul>
        </div>

        <div class="vx-footer-col">
            <h3><?php echo esc_html(vx_opt('footer_links_title', vx_t('Quick Links', 'روابط سريعة'))); ?></h3>
            <ul class="vx-footer-links">
                <?php
                $f_menu = vx_is_rtl() ? 'Primary AR' : 'Primary EN';
                $f_items = wp_get_nav_menu_items($f_menu);
                if (!empty($f_items)) :
                    foreach ($f_items as $fi) :
                        if ((int)$fi->menu_item_parent !== 0) continue; ?>
                        <li><a href="<?php echo esc_url($fi->url); ?>"><?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-xs vx-ico-orange'); ?><span><?php echo esc_html($fi->title); ?></span></a></li>
                <?php endforeach; else : ?>
                    <li><a href="<?php echo esc_url(vx_page_url('about-us')); ?>"><?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-xs vx-ico-orange'); ?><span><?php echo esc_html(vx_t('About Us', 'من نحن')); ?></span></a></li>
                    <li><a href="<?php echo esc_url(vx_page_url('products')); ?>"><?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-xs vx-ico-orange'); ?><span><?php echo esc_html(vx_t('Products', 'المنتجات')); ?></span></a></li>
                    <li><a href="<?php echo esc_url(vx_page_url('services')); ?>"><?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-xs vx-ico-orange'); ?><span><?php echo esc_html(vx_t('Services', 'الخدمات')); ?></span></a></li>
                    <li><a href="<?php echo esc_url(vx_page_url('spare-parts')); ?>"><?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-xs vx-ico-orange'); ?><span><?php echo esc_html(vx_t('Spare Parts', 'قطع الغيار')); ?></span></a></li>
                    <li><a href="<?php echo esc_url(vx_page_url('contact-us')); ?>"><?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-xs vx-ico-orange'); ?><span><?php echo esc_html(vx_t('Contact Us', 'تواصل معنا')); ?></span></a></li>
                <?php endif; ?>
            </ul>
        </div>

        <div class="vx-footer-col">
            <h3><?php echo esc_html(vx_opt('newsletter_title', vx_t('Subscribe to Our Newsletter', 'اشترك في نشرتنا البريدية'))); ?></h3>
            <p class="vx-footer-sub"><?php echo esc_html(vx_opt('newsletter_sub', vx_t('Stay updated with our latest machinery and industrial news.', 'تابع أحدث الماكينات والحلول الدوائية لدينا.'))); ?></p>
            <form class="vx-news-form" id="vx-newsletter-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" novalidate>
                <input type="hidden" name="action" value="vx_news_post">
                <?php wp_nonce_field('vx_news_action', 'vx_news_nonce'); ?>
                <input type="text" name="vx_hp_field" class="vx-hp" tabindex="-1" aria-hidden="true" autocomplete="off">
                <label class="vx-visually-hidden" for="vx-news-email"><?php echo esc_html(vx_t('Email address', 'البريد الإلكتروني')); ?></label>
                <div class="vx-news-group">
                    <input type="email" id="vx-news-email" name="newsletter_email" required autocomplete="email" placeholder="<?php echo esc_attr(vx_t('Your Email Address', 'بريدك الإلكتروني')); ?>">
                    <button type="submit" class="vx-news-submit" aria-label="<?php echo esc_attr(vx_t('Subscribe', 'اشتراك')); ?>">
                        <?php echo vantix_icon('arrow-right', 'vx-ico vx-ico-sm'); ?>
                    </button>
                </div>
                <div class="vx-form-status" id="vx-news-status" role="status" aria-live="polite">
                    <?php if (isset($_GET['vx_news']) && $_GET['vx_news'] === 'ok') echo esc_html(vx_t('Subscribed successfully.', 'تم الاشتراك بنجاح.')); ?>
                </div>
            </form>
        </div>
    </div>

    <div class="vx-footer-bottom">
        <div class="vx-container vx-footer-bottom-inner">
            <p><?php echo esc_html(vx_opt('copyright', vx_t('© 2026 VANTIX MACHINERY. All Rights Reserved.', '© 2026 فانتيكس للماكينات. جميع الحقوق محفوظة.'))); ?></p>
            <div class="vx-social-row">
                <?php if ($linkedin) : ?>
                    <a href="<?php echo esc_url($linkedin); ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><?php echo vantix_icon('linkedin', 'vx-ico vx-ico-sm'); ?></a>
                <?php endif; ?>
                <?php if ($youtube) : ?>
                    <a href="<?php echo esc_url($youtube); ?>" target="_blank" rel="noopener" aria-label="YouTube"><?php echo vantix_icon('youtube', 'vx-ico vx-ico-sm'); ?></a>
                <?php endif; ?>
                <?php
                $wa_digits = $wa ? preg_replace('/\D+/', '', (string) $wa) : '';
                if ($wa_digits !== '') :
                ?>
                    <a href="https://wa.me/<?php echo esc_attr($wa_digits); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php echo vantix_icon('whatsapp', 'vx-ico vx-ico-sm'); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</footer>

<?php if ($wa_digits !== '') : ?>
<a class="vx-wa-float"
   href="https://wa.me/<?php echo esc_attr($wa_digits); ?>"
   target="_blank"
   rel="noopener"
   aria-label="<?php echo esc_attr(vx_t('Chat on WhatsApp', 'تواصل معنا عبر واتساب')); ?>">
    <?php echo vantix_icon('whatsapp', 'vx-ico vx-ico-wa'); ?>
    <span class="vx-wa-label"><?php echo esc_html(vx_t('WhatsApp', 'واتساب')); ?></span>
</a>
<?php endif; ?>

<!-- Reusable Accessible Product Details & Video Modal -->
<dialog class="vx-modal" id="vx-product-modal" aria-labelledby="vx-modal-title">
    <div class="vx-modal-box">
        <button type="button" class="vx-modal-close" id="vx-modal-close" aria-label="<?php echo esc_attr(vx_t('Close modal', 'إغلاق')); ?>">
            <?php echo vantix_icon('close', 'vx-ico'); ?>
        </button>
        <div id="vx-modal-content"></div>
    </div>
</dialog>

<?php wp_footer(); ?>
</body>
</html>
