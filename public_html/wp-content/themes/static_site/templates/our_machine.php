<?php
$var = codetime_get_variables(['title', 'backgroud_clr']);
$theme = ($var['backgroud_clr'] == 'bg-dark') ? "bg-light" : "";

?>
<section class="equipment section <?= esc_attr($var['backgroud_clr']); ?>" id="equipment">
    <div class="container" theme_dark="<?= esc_attr($theme); ?>">

        <?php get_template_part('part/title', null, [
            'title' => $var['title'],
            'class' => ['section-title', 'text-white']
        ]); ?>

        <div class="equipment__grid">
            <?php if (have_rows("win")): ?>
                <?php get_template_part('/part/repeater', null, [ 'repeater' => 'win' ]); ?>
            <?php endif; ?>
        </div>

    </div>
</section>