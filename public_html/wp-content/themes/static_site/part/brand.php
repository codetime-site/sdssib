<?php
if ($args == 'footer__logo' || $args == 'header__logo'): ?>
    <div class="<?= $args ?>">
        <a href="#" class="logo">
            <img src="<?= get_logo_url(); ?>" alt="logo">
        </a>
    </div>

<?php elseif ($args == 'footer__description'): ?>
    <p class="footer__description">
        <?= get_site_info_args('description'); ?>
    </p>
<?php endif; ?>