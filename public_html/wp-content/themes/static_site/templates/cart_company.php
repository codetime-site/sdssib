<?php $var = codetime_get_variables(['title', 'sub_title', 'rec', 'rec_title', 'rec_sub_title', 'btn_title', 'btn_link','backgroud_clr']); 
$theme = ($var['backgroud_clr'] == 'bg-dark') ? "bg-light" : "bg";
?>
<section class="company_card section <?= esc_attr($var['backgroud_clr']);?>">
    <div class="container" theme_dark="<?= esc_attr($theme);?>">
        <div class="company_card__header">

            <?php if ($var["rec"]): ?>
                <span class="company_card__badge"><?= esc_html($var['rec']); ?></span>
            <?php endif; ?>

            <?php if ($var["title"]): ?>
                <h2 class="company_card__title"><?= esc_html($var['title']); ?></h2>
            <?php endif; ?>

            <?php if ($var["sub_title"]): ?>
                <p class="company_card__subtitle"><?= esc_html($var['sub_title']); ?></p>
            <?php endif; ?>

        </div>

        <div class="company_card__grid">
            <?php get_template_part('part/repeater', null, 'info_company'); ?>
        </div>


        <div class="company_card__activity">
            <?php get_template_part('part/repeater', null, 'way_company'); ?>
        </div>

        <div class="company_card__footer">

            <?php if ($var["rec_title"] && $var["rec_sub_title"]): ?>
                <div class="company_card__coop">

                    <?php if ($var['rec_title']): ?>
                        <strong class="company_card__coop_title">
                            <?= esc_html($var['rec_title']) ?>
                        </strong>
                    <?php endif; ?>

                    <?php if ($var['rec_sub_title']): ?>
                        <span class="company_card__coop_desc">
                            <?= esc_html($var['rec_sub_title']) ?>
                        </span>
                    <?php endif; ?>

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





<script>
    const items = document.querySelectorAll(".accordion button");

    function toggleAccordion() {
        const itemToggle = this.getAttribute('aria-expanded');

        for (i = 0; i < items.length; i++) {
            items[i].setAttribute('aria-expanded', 'false');
        }

        if (itemToggle == 'false') {
            this.setAttribute('aria-expanded', 'true');
        }
    }

    items.forEach(item => item.addEventListener('click', toggleAccordion));
</script>