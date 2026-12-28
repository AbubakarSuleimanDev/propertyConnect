
<?php get_header(); ?>

<main>

    <section class="hero">

        <div class="container hero-content">

            <h1>
                Connect. Invest. Grow.
            </h1>

            <p>
                Discover opportunities, connect with property
                investors and become part of a growing investment
                community.
            </p>

            <a href="#membership" class="button">
                Become a Member
            </a>

            <a href="#about" class="button button-outline">
                Discover More
            </a>

        </div>

    </section>


    <section class="section" id="about">

        <div class="container">

            <div class="section-heading">

                <h2>A Community Built Around Property Investment</h2>

                <p>
                    PropertyConnect brings property investors
                    together through networking, knowledge sharing
                    and investment opportunities.
                </p>

            </div>

            <div class="feature-grid">

                <article class="feature-card">
                    <h3>Investor Network</h3>
                    <p>
                        Connect with investors and industry
                        professionals through our community.
                    </p>
                </article>

                <article class="feature-card">
                    <h3>Property Directory</h3>
                    <p>
                        Discover property professionals,
                        investment opportunities and listings.
                    </p>
                </article>

                <article class="feature-card">
                    <h3>Property Opportunities</h3>
                    <p>
                        Browse property listings shared by approved
                        members of the PropertyConnect community.
                    </p>
                </article>

            </div>

        </div>

    </section>


    <section class="section cta-section" id="membership">

        <div class="container">

            <h2>Become Part of Our Network</h2>

            <p>
                Join a community designed to connect
                property investors and professionals.
            </p>

            <br>

            <a href="<?php echo esc_url(home_url('/join-propertyconnect/')); ?>"
               class="button">
                Join Our Community
            </a>

        </div>

    </section>


    <section class="section">

        <div class="container">

            <div class="section-heading">
                <h2>Recent Property Listings</h2>
                <p>Explore properties submitted by our approved members.</p>
            </div>

            <div class="pc-property-grid">
                <?php
                $featured_properties = new WP_Query(array(
                    'post_type' => 'pc_property',
                    'post_status' => 'publish',
                    'posts_per_page' => 3,
                    'ignore_sticky_posts' => true
                ));

                if ($featured_properties->have_posts()) :
                    while ($featured_properties->have_posts()) :
                        $featured_properties->the_post();
                        $property_id = get_the_ID();
                        $property_type = get_post_meta($property_id, 'pc_property_type', true);
                        $property_location = get_post_meta($property_id, 'pc_property_location', true);
                        $property_price = get_post_meta($property_id, 'pc_property_price', true);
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
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <?php if ($property_type) : ?><p><strong>Type:</strong> <?php echo esc_html($property_type); ?></p><?php endif; ?>
                            <?php if ($property_location) : ?><p><strong>Location:</strong> <?php echo esc_html($property_location); ?></p><?php endif; ?>
                            <?php if ($property_price !== '') : ?><p><strong>Asking price:</strong> <?php echo esc_html($property_price); ?></p><?php endif; ?>
                            <a class="pc-property-link" href="<?php the_permalink(); ?>">View property</a>
                        </div>
                    </article>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p class="pc-empty-state">There are no published property listings yet.</p>';
                endif;
                ?>
            </div>

            <p class="pc-section-action"><a class="button" href="<?php echo esc_url(get_post_type_archive_link('pc_property')); ?>">Browse All Properties</a></p>

        </div>

    </section>

</main>

<?php get_footer(); ?>
