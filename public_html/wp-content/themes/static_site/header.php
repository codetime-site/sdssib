<!DOCTYPE html>
<html lang="ru">

<?php $info = get_site_info(); ?>
<meta charset="<?= $info["charset"]; ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= $info["description"]; ?>">
<meta name="keywords" content="<?php the_field('keyword', 'option'); ?>">
<meta name="author" content="halil aliyew">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:title" content="<?= $info["name"]; ?>>
    <meta property=" og:description" content="<?= $info["description"]; ?>">

<?php locate_template("inc/immidietly.php", true, true); ?>
<!-- Google Fonts -->

<title><?= $info["name"]; ?> </title>
<?php wp_head(); ?>
<style>
    a.logo>img {
        width: 50px;
        height: 50px;
    }
</style>
</head>

<body>
    <header class="header" id="header">
        <div class="container">
            <div class="header__top">
                <div class="header__inner">

                    <?php get_template_part('part/brand', null, "header__logo"); //header logo ?>

                    <?php get_template_part('part/menu', null, 'header_menu');  // header menu ?>

                    <div class="header__actions">
                        <?php $opts = get_options_once();
                        $opt = $opts['contacts'];
                        ?>
                        <a href="tel:<?= formatPhone($opt['phone_info']); ?>" class="header__phone">
                            <?= formatPhone($opt['phone_info']); ?>
                        </a>
                        <button class="btn btn-primary btn-sm" data-modal="callback">Заказать звонок</button>
                    </div>

                    <button class="header__burger" aria-label="Открыть меню" aria-expanded="false">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
            <div class="header__btm"></div>

        </div>
    </header>