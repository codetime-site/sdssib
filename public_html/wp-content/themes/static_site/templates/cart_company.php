<?php $var = codetime_get_variables(['title', 'sub_title', 'rec', 'rec_title', 'rec_sub_title', 'btn_title', 'btn_link', 'backgroud_clr']);
$theme = ($var['backgroud_clr'] == 'bg-dark') ? "bg-light" : "bg";
?>
<section class="company_card section <?= esc_attr($var['backgroud_clr']); ?>">
    <div class="container" theme_dark="<?= esc_attr($theme); ?>">
        <div class="company_card__header">

            <?php get_template_part('part/sub_title', null, [
                'sub_title' => $var['rec'],
                'tag' => 'span',
                'class' => 'company_card__badge'
            ]); ?>

            <?php get_template_part('part/title', null, [
                'title' => $var['title'],
                'class' => 'company_card__title'
            ]); ?>

            <?php get_template_part('part/sub_title', null, [
                'sub_title' => $var['sub_title'],
                'tag' => 'p',
                'class' => 'company_card__subtitle'
            ]); ?>

        </div>


        <div class="company_card__grid">
            <?php get_template_part('part/repeater', null, [
                'repeater' => 'info_company'
            ]); ?>
        </div>

        <div class="company_card__activity">
            <?php get_template_part('part/repeater', null, [
                'repeater' => 'way_company'
            ]); ?>
        </div>

        <div class="company_card__footer">

            <?php if ($var["rec_title"] && $var["rec_sub_title"]): ?>
                <div class="company_card__coop">

                    <?php get_template_part('part/sub_title', null, [
                        'sub_title' => $var['rec_title'],
                        'tag' => 'strong',
                        'class' => 'company_card__coop_title'
                    ]); ?>

                    <?php get_template_part('part/sub_title', null, [
                        'sub_title' => $var['rec_sub_title'],
                        'tag' => 'span',
                        'class' => 'company_card__coop_desc'
                    ]); ?>

                </div>
            <?php endif; ?>

            <?php if ($var["btn_title"]): ?>
                <a href="<?= esc_url($var["btn_link"]); ?>" target="_blank" rel="noopener noreferrer"
                    class="company_card__btn company_card__btn_theme_primary">
                    <?= esc_html($var["btn_title"]); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>
