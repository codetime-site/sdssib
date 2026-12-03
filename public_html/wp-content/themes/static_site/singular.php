<?php get_header(); ?>

<main>

    <h1>Наш блог</h1>

    <?php while (have_posts()): the_post(); ?>

        <article>
            <h2><?php the_title(); ?></h2>

            <?php the_excerpt(); ?>

            <a href="<?php the_permalink(); ?>">
                Читать далее
            </a>
        </article>

    <?php endwhile; ?>

</main>
singular
<?php get_footer(); ?>