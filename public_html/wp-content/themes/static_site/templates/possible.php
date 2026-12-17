<?php $var = codetime_get_variables(['title', 'sub_title', 'img', 'way_img', 'backgroud_clr']);
$theme = ($var['backgroud_clr'] == 'bg-dark') ? "bg-light" : "";
$without_way = $var['way_img'] === "img_right" ? "img_left" : " ";
?>

<section class="industries-section <?= $var['way_img'] . " " . $var['backgroud_clr']; ?>">
    <div class="container" theme_dark="<?= esc_attr($theme); ?>">
        <div class="industries-top">
            <div class="industries-header <?= esc_attr($without_way); ?>">

                <?php get_template_part('part/title', null, [
                    'title' => $var['title'],
                    'class' => 'industries-title'
                ]); ?>

                <?php get_template_part('part/sub_title', null, [
                    'sub_title' => $var['sub_title'],
                    'tag' => 'p',
                    'class' => 'industries-subtitle'
                ]); ?>

            </div>
            <?php if ($var['img']): ?>
                <div class="industries-image">
                    <img src="<?= esc_url($var['img']) ?>" alt="Производство и технологии">
                </div>
            <?php endif; ?>
        </div>

        <?php if (have_rows('win_rep')): ?>

            <div class="industries-grid <?= esc_attr($without_way); ?>">
                <?php get_template_part('part/repeater', null, [
                    'repeater' => 'win_rep',
                    'part' => 'possible'
                ]); ?>
            </div>
        <?php endif; ?>
    </div>
</section>