<?php
$var = codetime_get_variables(['title', 'maps_title1', 'maps_title2', 'maps_sub_title1', 'maps_sub_title2', 'icon_1', 'icon_2', 'maps1', 'maps2', 'backgroud_clr']);
$theme = ($var['backgroud_clr'] == 'bg-dark') ? "bg-light" : "";
?>

<section class="maps section <?= esc_attr($var['backgroud_clr'] ?? ''); ?>">
    <div class="container" theme_dark="<?= esc_attr($theme); ?>">

        <?php get_template_part('part/title', null, [
            'title' => $var['title'],
            'class' => 'maps__title'
        ]); ?>

        <div class="maps__grid">
            <div class="maps__card">
                <div class="maps__header">

                    <?php if ($var['icon_1']): ?>
                        <i class="<?= $var['icon_1']; ?>"></i>
                    <?php endif; ?>

                    <?php get_template_part('part/title', null, [
                        'title' => $var['maps_title1'],
                        'tag' => 'h3',
                        'class' => 'maps__title'
                    ]); ?>

                    <?php get_template_part('part/sub_title', null, [
                        'sub_title' => $var['maps_sub_title1'],
                        'tag' => 'p',
                        'class' => 'maps__subtitle'
                    ]); ?>

                </div>
                <?php if ($var['maps1']): ?>
                    <div class="maps__box">
                        <script type="text/javascript" charset="utf-8" async src="<?= $var['maps1']; ?>"></script>
                    </div>
                <?php endif; ?>

            </div>
            <div class="maps__card">
                <div class="maps__header">

                    <?php if ($var['icon_2']): ?>
                        <i class="<?= $var['icon_2']; ?>"></i>
                    <?php endif; ?>

                    <?php get_template_part('part/title', null, [
                        'title' => $var['maps_title2'],
                        'tag' => 'h3',
                        'class' => 'maps__title'
                    ]); ?>

                    <?php get_template_part('part/sub_title', null, [
                        'sub_title' => $var['maps_sub_title2'],
                        'tag' => 'p',
                        'class' => 'maps__subtitle'
                    ]); ?>

                </div>

                <?php if ($var['maps2']): ?>
                    <div class="maps__box">
                        <script type="text/javascript" charset="utf-8" async src="<?= $var['maps2']; ?>"></script>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>