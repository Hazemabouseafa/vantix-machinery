<?php
/**
 * Reusable Machinery / Product Card Template Part
 * Expects $post global or $args['post_id']
 */
if (!defined('ABSPATH')) exit;
$pid       = $args['post_id'] ?? get_the_ID();
$compact   = !empty($args['compact']);
$title     = get_the_title($pid);
$code      = vx_meta($pid, '_vx_model_code');
$short     = vx_meta($pid, '_vx_short_desc', get_the_excerpt($pid));
$specs_raw = vx_meta($pid, '_vx_specs');
$docs_raw  = vx_meta($pid, '_vx_docs');
$vid_url   = vx_meta($pid, '_vx_video_url');
$img_url   = get_the_post_thumbnail_url($pid, 'large') ?: vx_asset_url('images/hero-pharma.jpg');
$cats      = get_the_terms($pid, 'vantix_category');
$sups      = get_the_terms($pid, 'vantix_supplier');
$cat_slugs = ($cats && !is_wp_error($cats)) ? implode(' ', wp_list_pluck($cats, 'slug')) : '';
$sup_slugs = ($sups && !is_wp_error($sups)) ? implode(' ', wp_list_pluck($sups, 'slug')) : '';
$cat_name  = ($cats && !is_wp_error($cats)) ? $cats[0]->name : '';
$sup_name  = ($sups && !is_wp_error($sups)) ? $sups[0]->name : '';

// Parse specs & docs for JSON payload used by Quick Spec Modal
$specs = [];
foreach (array_filter(array_map('trim', explode("\n", $specs_raw))) as $line) {
    $parts = array_map('trim', explode('|', $line, 2));
    if (count($parts) === 2) $specs[] = ['k' => $parts[0], 'v' => $parts[1]];
}
$docs = [];
foreach (array_filter(array_map('trim', explode("\n", $docs_raw))) as $line) {
    $parts = array_map('trim', explode('|', $line, 2));
    if (count($parts) === 2) {
        $doc_u = (strpos($parts[1], '/wp-content/') === 0) ? home_url($parts[1]) : $parts[1];
        $docs[] = ['label' => $parts[0], 'url' => esc_url($doc_u)];
    }
}
$payload = wp_json_encode([
    'title'    => $title,
    'code'     => $code,
    'category' => $cat_name,
    'supplier' => $sup_name,
    'img'      => $img_url,
    'summary'  => $short,
    'specs'    => $specs,
    'docs'     => $docs,
    'video'    => $vid_url,
    'url'      => get_permalink($pid),
    'quoteUrl' => add_query_arg('machine', rawurlencode($title), vx_page_url('contact-us')) . '#contact-form-box',
]);
?>
<article class="vx-prod-card<?php echo $compact ? ' is-compact' : ''; ?>"
         data-cats="<?php echo esc_attr($cat_slugs); ?>"
         data-sups="<?php echo esc_attr($sup_slugs); ?>"
         data-search="<?php echo esc_attr(strtolower($title . ' ' . $code . ' ' . $cat_name . ' ' . $sup_name)); ?>">
    <div class="vx-prod-media">
        <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($title); ?>" loading="<?php echo $compact ? 'eager' : 'lazy'; ?>">
        <?php if ($sup_name && !$compact) : ?>
            <span class="vx-prod-badge"><?php echo esc_html($sup_name); ?></span>
        <?php endif; ?>
    </div>
    <div class="vx-prod-body">
        <?php if ($compact) : ?>
            <div class="vx-prod-compact-row">
                <h3 class="vx-prod-title"><a href="<?php echo esc_url(get_permalink($pid)); ?>"><?php echo esc_html($title); ?></a></h3>
                <button type="button" class="vx-circle-arrow vx-open-spec" data-product="<?php echo esc_attr($payload); ?>" aria-label="<?php echo esc_attr(sprintf(vx_t('View %s details', 'عرض تفاصيل %s'), $title)); ?>">
                    <?php echo vantix_icon('arrow-right', 'vx-ico vx-ico-xs'); ?>
                </button>
            </div>
        <?php else : ?>
            <?php if ($code) : ?><span class="vx-prod-code"><?php echo esc_html($code); ?></span><?php endif; ?>
            <h3 class="vx-prod-title"><a href="<?php echo esc_url(get_permalink($pid)); ?>"><?php echo esc_html($title); ?></a></h3>
            <p class="vx-prod-desc"><?php echo esc_html($short); ?></p>
            <div class="vx-prod-foot">
                <button type="button" class="vx-btn vx-btn-navy vx-btn-sm vx-open-spec" data-product="<?php echo esc_attr($payload); ?>">
                    <span><?php echo esc_html(vx_t('Learn More', 'التفاصيل والمواصفات')); ?></span>
                    <?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-xs'); ?>
                </button>
                <?php if (!empty($docs)) : ?>
                    <a class="vx-pdf-link" href="<?php echo esc_url($docs[0]['url']); ?>" target="_blank" rel="noopener" title="<?php echo esc_attr($docs[0]['label']); ?>">
                        <?php echo vantix_icon('download', 'vx-ico vx-ico-xs'); ?>
                        <span>PDF</span>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</article>
