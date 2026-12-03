<?php get_header(); ?>


<main role="main" id="main">
    <?php if (have_rows("flex_page")): ?>
        <?php get_template_part("templates/flex/flex"); ?>
    <?php endif; ?>
</main>

<?php get_footer(); ?>