<?php $var = codetime_get_variables(['title', 'sub_title', 'img', 'way_img', 'backgroud_clr']);
// $way = ( $var['way_img'] ?? '' ) === 'img_left'  ? 'ltr' :  'rtl';
// $without_way = ($way === 'rtl') ? 'ltr' : '';
$theme = ($var['backgroud_clr'] == 'bg-dark') ? "bg-light" : "";
$without_way = $var['way_img'] === "img_right" ? "img_left" : " ";
?>

<section class="industries-section <?= $var['way_img']. " " . $var['backgroud_clr'];?>">
    <div class="container" theme_dark="<?= esc_attr($theme);?>">
        <div class="industries-top">
            <div class="industries-header <?= esc_attr($without_way); ?>">
                <?php if ($var['title']): ?>
                    <h2 class="industries-title"><?= esc_html($var['title']); ?></h2>
                <?php endif; ?>
                <?php if ($var['sub_title']): ?>
                    <p class="industries-subtitle"> <?= wp_kses_post($var['sub_title']); ?> </p>
                <?php endif; ?>
            </div>
            <?php if ($var['img']): ?>
                <div class="industries-image">
                    <img src="<?= esc_url($var['img']) ?>" alt="Производство и технологии">
                </div>
            <?php endif; ?>
        </div>

        <?php if (have_rows('win_rep')): ?>
            <div class="industries-grid <?= esc_attr($without_way); ?>">
                <?php while (have_rows('win_rep')):
                    the_row();
                    $vars = codetime_get_variables(['title', 'sub_title']); ?>
                    <?php if ($vars['title'] || $vars['sub_title']): ?>
                        <div class="industry-card">
                            <h3 class="card-title"><?= esc_html($vars['title']); ?></h3>
                            <p class="card-text"><?= wp_kses_post($vars['sub_title']) ?> </p>
                        </div>
                    <?php endif; ?>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
