<?php
/**
 * Public single PropertyConnect property page.
 */
get_header();
?>
<main class="section pc-single-property">
    <div class="container">
        <?php while (have_posts()) : the_post();
            $property_id = get_the_ID();
            $type = get_post_meta($property_id, 'pc_property_type', true);
            $location = get_post_meta($property_id, 'pc_property_location', true);
            $price = get_post_meta($property_id, 'pc_property_price', true);
            $gallery_ids = get_post_meta($property_id, 'pc_property_gallery', true);
            if (!is_array($gallery_ids)) { $gallery_ids = array(); }
        ?>
            <article <?php post_class('pc-property-detail'); ?>>
                <header class="pc-property-detail-header">
                    <p class="pc-breadcrumb"><a href="<?php echo esc_url(get_post_type_archive_link('pc_property')); ?>">All properties</a></p>
                    <h1><?php the_title(); ?></h1>
                    <div class="pc-property-summary">
                        <?php if ($type) : ?><span><?php echo esc_html($type); ?></span><?php endif; ?>
                        <?php if ($location) : ?><span><?php echo esc_html($location); ?></span><?php endif; ?>
                        <?php if ($price !== '') : ?><strong><?php echo esc_html($price); ?></strong><?php endif; ?>
                    </div>
                </header>

                <?php if (has_post_thumbnail() || !empty($gallery_ids)) : ?>
                    <div class="pc-property-gallery">
                        <?php if (has_post_thumbnail()) : ?>
                            <a class="pc-property-main-image" href="<?php echo esc_url(get_the_post_thumbnail_url($property_id, 'full')); ?>">
                                <?php the_post_thumbnail('large'); ?>
                            </a>
                        <?php endif; ?>
                        <?php foreach ($gallery_ids as $attachment_id) :
                            $attachment_id = absint($attachment_id);
                            if (!$attachment_id || (int) get_post_field('post_parent', $attachment_id) !== (int) $property_id) { continue; }
                            $image_url = wp_get_attachment_image_url($attachment_id, 'full');
                            $image_html = wp_get_attachment_image($attachment_id, 'medium');
                            if (!$image_url || !$image_html) { continue; }
                        ?>
                            <a class="pc-property-gallery-item" href="<?php echo esc_url($image_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo $image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <section class="pc-property-description">
                    <h2>Property Description</h2>
                    <?php the_content(); ?>
                </section>
            </article>
        <?php endwhile; ?>
    </div>
</main>
<?php get_footer(); ?>
