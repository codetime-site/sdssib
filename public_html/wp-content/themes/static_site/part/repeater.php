<?php

$repeater = $args['repeater'] ?? '';
$part = $args['part'] ?? ' ';

if (!$repeater) {
    return;
}


while (have_rows($repeater)): the_row();
    $win_title = esc_html(get_sub_field("title") ?? "Заголовок не добавлен.");
    $win_sub_title = wp_kses_post(get_sub_field("sub_title") ?? "Под заголовок не добавлен.");
    $rep_icon = get_sub_field("icon");
    $win_img = get_sub_field("img") ? esc_url(get_sub_field("img")) : get_template_directory_uri() . "/assets/img/about-cnc.jpg";
    $win_btn = esc_html(get_sub_field("btn"));
    $win_link = get_sub_field('link');
    $win_clr = get_sub_field('clrs');
    $icons = get_sub_field("icon_materials");
    $icons_title = get_sub_field("title_materials");

    ?>

    <?php if ($repeater === "win_btns"): ?>

        <div class="equipment__material">
            <?php if ($icons): ?>
                <span class="equipment__material-icon"> <?= $icons; ?> </span>
            <?php endif; ?>
            <?php if ($icons_title): ?>
                <span class="equipment__material-name"> <?= $icons_title; ?> </span>
            <?php endif; ?>
        </div>

    <?php elseif ($repeater === 'btns' && $part === 'hero'): ?>
        <?php $win_clr = $win_clr ? "outline" : "primary"; ?>

        <a href="<?= esc_url($win_link); ?>" class="btn btn-lg btn-<?= esc_attr($win_clr); ?> ">
            <?= $win_btn; ?>
        </a>

    <?php elseif ($repeater === 'win_rep' && $part === 'possible'): ?>
        <?php if ($win_title || $win_sub_title): ?>
            <div class="industry-card">
                <h3 class="card-title"><?= esc_html($win_title); ?></h3>
                <p class="card-text"><?= wp_kses_post($win_sub_title) ?> </p>
            </div>
        <?php endif; ?>

    <?php elseif ($repeater === 'win'): ?>
        <div class="equipment__card">

            <?php if ($win_img): ?>
                <div class="equipment__card-image">
                    <img src="<?= $win_img; ?>" alt="<?= $win_title; ?>" loading="lazy">

                    <?php if ($win_btn): ?>
                        <button class="equipment__card-overlay">
                            <span class="equipment__card-badge"><?= $win_btn; ?></span>
                        </button>
                    <?php endif; ?>

                </div>
            <?php endif; ?>

            <div class="equipment__card-content">
                <?php if ($win_title): ?>
                    <h3 class="equipment__card-title"> <?= $win_title; ?></h3>
                <?php endif; ?>

                <?php if ($win_sub_title): ?>
                    <p class="equipment__card__sub_title"><?= $win_sub_title; ?></p>
                <?php endif; ?>
            </div>
        </div>

    <?php elseif ($repeater === 'Features' && $part === 'about_Features'): ?>
        <div class="about__feature">

            <?php if ($rep_icon): ?>
                <div class="about__feature-icon">
                    <?= esc_html($rep_icon); ?>
                </div>
            <?php endif; ?>

            <div class="about__feature-content">

                <?php if ($win_title): ?>
                    <h4 class="about__feature-title"> <?= $win_title; ?> </h4>
                <?php endif; ?>

                <?php if ($win_sub_title): ?>
                    <p class="about__feature-desc"> <?= nl2br($win_sub_title); ?> </p>
                <?php endif; ?>

            </div>
        </div>

    <?php elseif ($repeater === 'Features' && $part === 'hero_Features'): ?>
        <div class="hero__feature">
            <div class="hero__feature-text">

                <?php if ($win_title): ?>
                    <div class="hero__feature-title"> <?= wp_kses_post($win_title) ?> </div>
                <?php endif; ?>

                <?php if ($win_sub_title): ?>
                    <div class="hero__feature-desc"> <?= wp_kses_post($win_sub_title); ?> </div>
                <?php endif; ?>

            </div>
        </div>

    <?php elseif ($repeater === 'info_company'): ?>
        <div class="company_card__item">

            <?php if ($win_title): ?>
                <span class="company_card__label"><?= esc_html($win_title) ?></span>
            <?php endif; ?>

            <?php if ($win_sub_title): ?>
                <span class="company_card__value"><?= esc_html($win_sub_title) ?></span>
            <?php endif; ?>

        </div>

    <?php elseif ($repeater === 'way_company'): ?>

        <?php if ($win_title): ?>
            <span class="company_card__label"> <?= esc_html($win_title) ?> </span>
        <?php endif; ?>

        <?php if ($win_sub_title): ?>
            <p class="company_card__text"> <?= esc_html($win_sub_title) ?> </p>
        <?php endif; ?>

    <?php endif; ?>
<?php endwhile; ?>