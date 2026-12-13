<?php
/**
 * Default Generic Page Template & Index Fallback
 */
get_header();
while (have_posts()) : the_post();
    vx_render_subpage_banner(get_the_title(), '', vx_asset_url('images/hero-pharma.jpg'));
?>
<section class="vx-section">
    <div class="vx-container vx-prose">
        <?php the_content(); ?>
    </div>
</section>
<?php endwhile; get_footer(); ?>
