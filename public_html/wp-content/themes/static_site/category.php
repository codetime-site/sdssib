<?php get_header(); ?>
<main role="main">
    <section>
        <?php
        $children = get_categories([
            'parent' => get_queried_object_id(),
            'hide_empty' => false,
        ]);

        foreach ($children as $child):
            ?>

            <div>
                <a href="<?php echo get_category_link($child->term_id); ?>">
                    <?php echo esc_html($child->name); ?>
                </a>
            </div>

        <?php endforeach; ?>
    </section>

</main>

<?php get_footer(); ?>