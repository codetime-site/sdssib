<?php
/*
Template Name: Все категории
*/

get_header();

$categories = get_categories([
    'hide_empty' => false,
]);

foreach ($categories as $category):
?>

    <h2>
        <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>">
            <?php echo esc_html($category->name); ?>
        </a>
    </h2>

<?php endforeach; ?>

<?php get_footer(); ?>