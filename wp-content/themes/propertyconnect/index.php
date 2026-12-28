
<?php get_header(); ?>

<main class="section">

    <div class="container">

        <?php if (have_posts()) : ?>

            <?php while (have_posts()) : the_post(); ?>

                <article class="post-card">

                    <h1>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h1>

                    <div>
                        <?php the_content(); ?>
                    </div>

                </article>

            <?php endwhile; ?>

            <?php the_posts_pagination(); ?>

        <?php else : ?>

            <h2>No content found.</h2>

        <?php endif; ?>

    </div>

</main>

<?php get_footer(); ?>
