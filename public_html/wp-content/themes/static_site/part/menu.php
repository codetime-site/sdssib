<?php

// $menu_items = get_cached_menu_items('main');

// get_type($args);
// var_dump($args);

switch ($args) {
    case 'header_menu':
        $menu_items = get_cached_menu_items('main');
        break;
    case 'footer_menu':
        $menu_items = get_cached_menu_items('footer');
        break;
    default:
        $menu_items = get_cached_menu_items('main');
}

?>

<?php if ($menu_items): ?>

    <?php if ($args == 'header_menu'): ?>
        <nav class="header__nav">
            <ul class="nav-menu">
                <?php foreach ($menu_items as $item): ?>
                    <li class="nav-menu__item">
                        <a href="<?php echo esc_url($item->url); ?>" class="nav-menu__link">
                            <?php echo esc_html($item->title); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

    <?php elseif ($args == 'footer_menu'): ?>
        <div class="footer__column">
            <h4 class="footer__title">Навигация</h4>
            <ul class="footer__menu">
                <?php foreach ($menu_items as $item): ?>
                    <li>
                        <a href="<?php echo esc_url($item->url); ?>">
                            <?php echo esc_html($item->title); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

<?php endif; ?>