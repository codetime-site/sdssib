<?php


$blog_info = get_site_info();

?>
<footer class="footer">
    <div class="container">
        <div class="footer__content">
            <div class="footer__column">
                <?php get_template_part('part/brand', null, "footer__logo"); ?>
                <?php get_template_part('part/brand', null, "footer__description"); ?>
                
                <?php get_template_part('part/contacts', null, "footer_contacts_soc"); ?>
                
            </div>

            <div class="footer__column">
                <h4 class="footer__title">Навигация</h4>

                <?php $menu_items = get_cached_menu_items('main'); ?>
                <?php if ($menu_items): ?>
                    <ul class="footer__menu">
                        <?php foreach ($menu_items as $item): ?>
                            <li>
                                <a href="<?php echo esc_url($item->url); ?>">
                                    <?php echo esc_html($item->title); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <div class="footer__column">
                <h4 class="footer__title">Услуги</h4>
                <?php get_template_part('part/menu', null, "footer_menu"); ?>
            </div>
            
            <?php get_template_part('part/contacts', null, 'footer_contacts'); ?>
        </div>

        <div class="footer__bottom">
            <p class="footer__copyright">
                © <?php echo date('Y'); ?> sdsib. Все права защищены.
            </p>


            <?php $menu_items = get_cached_menu_items('footer_under'); ?>
            <?php if ($menu_items): ?>
                <div class="footer__links">
                    <?php foreach ($menu_items as $item): ?>
                        <a href="<?php echo esc_url($item->url); ?>">
                            <?php echo esc_html($item->title); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>

</html>