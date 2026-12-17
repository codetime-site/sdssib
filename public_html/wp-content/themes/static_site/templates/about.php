<?php $var = codetime_get_variables(['title', 'sub_title', 'sub_subs', 'img', 'img_title', 'backgroud_clr']);
$theme = ($var['backgroud_clr'] == 'bg-dark') ? "bg-light" : "";
?>

<section class="about section" id="about">
    <div class="container" theme_dark="<?= esc_attr($theme); ?>">

        <?php get_template_part('part/title', null, ['title' => $var['title']]); ?>
       
        <div class="about__content">

            <?php if ($var['img']): ?>
                <div class="about__image">
                    <img src="<?= $var['img'] ?>" alt="CNC оборудование" loading="lazy"> <?= $var['img_title']; ?>
                </div>
            <?php endif; ?>

            <div class="about__text">

                <?php get_template_part('part/title', null, [
                    'title' => $var['sub_title'],
                    'tag => h3',
                    'class' => ['about__sub', 'sub_title']
                ]); ?>


                <?php get_template_part('part/sub_title', null, [
                    'sub_title' => $var['sub_subs'],
                    'tag' => 'p',
                    'class' => ['about__description', 'about__description']
                ]); ?>

                <div class="about__features">

                    <?php if (have_rows("Features")): ?>

                        <?php get_template_part("/part/repeater", null, [
                            "repeater" => "Features",
                            'part' => "about_Features"
                        ]); ?>
                    <?php endif; ?>
                </div>

                <div class="about__actions">
                    <?php if (have_rows("btns")): ?>
                        <?php while (have_rows("btns")): the_row();
                            $btn_vars = codetime_get_variables(['btn_title', 'btn_link', 'clrs']);
                            $btn_vars['clrs'] = $btn_vars['clrs'] ? "outline" : "primary"; ?>
                            <a href="<?= esc_url($btn_vars['btn_link']); ?>"
                                class="btn btn-<?= esc_attr($btn_vars['clrs']); ?>"><?= esc_html($btn_vars['btn_title']); ?>
                            </a>
                        <?php endwhile;
                    endif; ?>

                </div>
            </div>
        </div>
    </div>
</section>