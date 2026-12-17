<?php
$var = codetime_get_variables(['title', 'maps_title1', 'maps_title2', 'maps_sub_title1', 'maps_sub_title2', 'icon_1', 'icon_2', 'maps1', 'maps2', 'backgroud_clr']);
$theme = ($var['backgroud_clr'] == 'bg-dark') ? "bg-light" : "";
?>

<section class="maps section <?= $var['backgroud_clr'] ?? '' ?>">
    <div class="container" theme_dark="<?= esc_attr($theme);?>">
        <?php if ($var['title']): ?>
            <h2 class="maps__title"><?= $var['title']; ?></h2>
        <?php endif; ?>

        <div class="maps__grid">

            <div class="maps__card">
                <div class="maps__header">
                    <?php if ($var['icon_1']): ?>
                        <i class="<?= $var['icon_1']; ?>"></i>
                    <?php endif; ?>
                    <?php if ($var['maps_title1']): ?>
                        <h3 class="maps__title"><?= $var['maps_title1']; ?></h3>
                    <?php endif; ?>
                    <?php if ($var['maps_sub_title1']): ?>
                        <p class="maps__subtitle"><?= $var['maps_sub_title1']; ?></p>
                    <?php endif; ?>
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
                    <?php if ($var['maps_title2']): ?>
                        <h3 class="maps__title"><?= $var['maps_title2']; ?></h3>
                    <?php endif; ?>
                    <?php if ($var['maps_sub_title2']): ?>
                        <p class="maps__subtitle"><?= $var['maps_sub_title2']; ?></p>
                    <?php endif; ?>
                </div>

                <?php if ($var['maps2']): ?>
                    <div class="maps__box">
                        <script type="text/javascript" charset="utf-8" async src="<?= $var['maps2']; ?>"></script>
                    </div>
                <?php endif; ?>
            </div>

        </div>

    </div>
    </div>

</section>