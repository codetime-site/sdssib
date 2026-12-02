<?php 

function get_logo_url( ) {
    $logo_url = wp_get_attachment_image_url(get_theme_mod('custom_logo'), 'full');
    return $logo_url;
}