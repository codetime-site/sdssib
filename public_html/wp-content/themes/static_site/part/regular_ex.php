<?php 
$phone = get_theme_mod('phone_number');
$phone_link = preg_replace('/[^0-9+]/', '', $phone);

