<?php
/**
 * Main Index Fallback Template
 */
get_header();
?>
<section class="vx-section">
    <div class="vx-container">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <article class="vx-prose">
                <h1><?php the_title(); ?></h1>
                <?php the_content(); ?>
            </article>
        <?php endwhile; else : ?>
            <p><?php echo esc_html(vx_t('No content found.', 'لم يتم العثور على محتوى.')); ?></p>
        <?php endif; ?>
    </div>
</section>
<?php get_footer(); ?>
