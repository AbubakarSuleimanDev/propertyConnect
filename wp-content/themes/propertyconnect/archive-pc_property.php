<?php
/**
 * Public PropertyConnect property directory.
 */
get_header();

$selected_type = isset($_GET['pc_type'])
    ? sanitize_text_field(wp_unslash($_GET['pc_type']))
    : '';
$location_search = isset($_GET['pc_location'])
    ? sanitize_text_field(wp_unslash($_GET['pc_location']))
    : '';
$allowed_types = array('Residential', 'Commercial', 'Land', 'Industrial', 'Mixed Use', 'Other');

$meta_query = array('relation' => 'AND');
if ($selected_type !== '' && in_array($selected_type, $allowed_types, true)) {
    $meta_query[] = array(
        'key' => 'pc_property_type',
        'value' => $selected_type,
        'compare' => '='
    );
}
if ($location_search !== '') {
    $meta_query[] = array(
        'key' => 'pc_property_location',
        'value' => $location_search,
        'compare' => 'LIKE'
    );
}

$paged = max(1, absint(get_query_var('paged')));
$properties = new WP_Query(array(
    'post_type' => 'pc_property',
    'post_status' => 'publish',
    'posts_per_page' => 12,
    'paged' => $paged,
    'meta_query' => count($meta_query) > 1 ? $meta_query : array(),
    'ignore_sticky_posts' => true
));
?>
<main class="section pc-property-archive">
    <div class="container">
        <header class="section-heading">
            <h1>Property Listings</h1>
            <p>Browse properties published by approved PropertyConnect members.</p>
        </header>

        <form class="pc-property-filters" method="get" action="<?php echo esc_url(get_post_type_archive_link('pc_property')); ?>">
            <label>Property type
                <select name="pc_type">
                    <option value="">All property types</option>
                    <?php foreach ($allowed_types as $type) : ?>
                        <option value="<?php echo esc_attr($type); ?>" <?php selected($selected_type, $type); ?>><?php echo esc_html($type); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Location
                <input type="search" name="pc_location" value="<?php echo esc_attr($location_search); ?>" placeholder="Enter a city or area">
            </label>
            <button class="button" type="submit">Search properties</button>
            <?php if ($selected_type !== '' || $location_search !== '') : ?>
                <a class="pc-clear-filters" href="<?php echo esc_url(get_post_type_archive_link('pc_property')); ?>">Clear filters</a>
            <?php endif; ?>
        </form>

        <div class="pc-property-grid">
            <?php if ($properties->have_posts()) : ?>
                <?php while ($properties->have_posts()) : $properties->the_post();
                    $property_id = get_the_ID();
                    $type = get_post_meta($property_id, 'pc_property_type', true);
                    $location = get_post_meta($property_id, 'pc_property_location', true);
                    $price = get_post_meta($property_id, 'pc_property_price', true);
                ?>
                    <article class="pc-property-card">
                        <a class="pc-property-card-image" href="<?php the_permalink(); ?>">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('large'); ?>
                            <?php else : ?>
                                <span class="pc-property-no-image">Property image unavailable</span>
                            <?php endif; ?>
                        </a>
                        <div class="pc-property-card-body">
                            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                            <?php if ($type) : ?><p><strong>Type:</strong> <?php echo esc_html($type); ?></p><?php endif; ?>
                            <?php if ($location) : ?><p><strong>Location:</strong> <?php echo esc_html($location); ?></p><?php endif; ?>
                            <?php if ($price !== '') : ?><p><strong>Asking price:</strong> <?php echo esc_html($price); ?></p><?php endif; ?>
                            <a class="pc-property-link" href="<?php the_permalink(); ?>">View property</a>
                        </div>
                    </article>
                <?php endwhile; ?>
            <?php else : ?>
                <p class="pc-empty-state">No published properties match those filters.</p>
            <?php endif; ?>
        </div>

        <?php
        $pagination = paginate_links(array(
            'total' => $properties->max_num_pages,
            'current' => $paged,
            'type' => 'list',
            'add_args' => array_filter(array(
                'pc_type' => $selected_type,
                'pc_location' => $location_search
            ))
        ));
        if ($pagination) { echo '<nav class="pc-pagination" aria-label="Property pages">' . wp_kses_post($pagination) . '</nav>'; }
        wp_reset_postdata();
        ?>
    </div>
</main>
<?php get_footer(); ?>
