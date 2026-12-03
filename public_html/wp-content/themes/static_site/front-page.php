<?php get_header(); ?>


<main role="main" id="main">
    <?php if (get_the_content()): ?>
        <section class="herosadasd" id="hero">

            <div> <?php the_title(); ?> </div>
            <div> <?php the_content(); ?> </div>
        </section>
    <?php endif; ?>

    <?php if (have_rows("flex_page")): ?>
        <?php get_template_part("templates/flex/flex"); ?>
    <?php endif; ?>
</main>

<?php get_footer(); ?>