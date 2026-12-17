<?php
// get_template_part('inc/variables');
$var = codetime_get_variables(['title', 'sub_title', "backgroud_clr"]);
$theme = ($var['backgroud_clr'] == 'bg-dark') ? "bg-light" : "";
?>

<section class="hero" id="hero">
    <div class="hero__overlay"></div>
    <div class="hero__background"> </div>

    <div class="container">
        <div class="hero__content">

            <?php get_template_part('part/title', null, [
                'title' => $var['title'],
                'tag' => 'h1',
                'class' => 'hero__title'
            ]); ?>

            <?php get_template_part('part/sub_title', null, [
                'sub_title' => $var['sub_title'],
                'tag' => 'p',
                'class' => ['hero__subtitle']
            ]); ?>

            <div class="hero__actions">
                <?php if (have_rows('btns')): ?>
                    <?php get_template_part("/part/repeater", null, [
                        "repeater" => "btns",
                        'part' => "hero"
                    ]); ?>
                <?php endif; ?>
            </div>

            <div class="hero__features">
                <?php if (have_rows('Features')): ?>
                    <?php get_template_part("/part/repeater", null, [
                        "repeater" => "Features",
                        'part' => "hero_Features"
                    ]); ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>