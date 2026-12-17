<?php
$var = codetime_get_variables(['title', 'backgroud_clr']); 
$theme = ($var['backgroud_clr'] == 'bg-dark') ? "bg-light" : "";
    
?>
<section class="equipment section <?= esc_attr($var['backgroud_clr']); ?>" id="equipment"> 
    <div class="container" theme_dark="<?= esc_attr($theme);?>"> 
        <?php if ($var['title']): ?>
            <h2 class="section-title text-white"> <?= esc_html($var['title']); ?> </h2>
        <?php endif; ?>
        <div class="equipment__grid">
            <?php if (have_rows("win")): ?>
                <?php get_template_part('/part/repeater', null, 'win'); ?>
            <?php endif; ?>
        </div>
    </div>
</section>

