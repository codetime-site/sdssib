<?php

$opts = get_options_once();
$opt = $opts['contacts'];


if ($args == 'footer_contacts_soc'): ?>
    <div class="footer__social">
        <?php if (have_rows('social', 'options')): ?>
            <?php while (have_rows('social', 'options')):
                the_row(); ?>
                <a href="<?php the_sub_field('social_link'); ?>" class="footer__social-link <?php the_sub_field('social_icon'); ?>">
                </a>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>

    <?php
elseif ($args == 'footer_contacts'): ?>
    <div class="footer__column">
        <h4 class="footer__title">Контакты</h4>
        <ul class="footer__contacts">
            <li>
                <i class="<?= $opt['phone_icon'] ?>"></i>
                <a href="tel:<?= formatPhone($opt['phone_info']) ?>">
                    <?= formatPhone($opt['phone_info']) ?>
                </a>
            </li>
            <li>

                <i class="<?= $opt['email_icon'] ?>"></i>
                <a href="mailto:<?= esc_attr($opt['email_info']); ?>">
                    <?= esc_html($opt['email_info']); ?>
                </a>
            </li>
            <li>
                <i class="<?= $opt['adress_icon'] ?>"></i>
                <span>
                    <?= wp_kses_post($opt['adress_info']); ?>
                </span>
            </li>
        </ul>
    </div>
<?php endif; ?>