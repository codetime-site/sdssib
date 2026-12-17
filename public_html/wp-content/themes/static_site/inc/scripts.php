<?php
wp_enqueue_script("my_mai", get_template_directory_uri() . "/assets/js/main.js", array(), "1.0", true);
wp_enqueue_script("animation", get_template_directory_uri() . "/assets/js/animations.js", array(), "1.0", true);
wp_enqueue_script("slid", get_template_directory_uri() . "/assets/js/slider.js", array(), "1.0", true);
wp_enqueue_script("fa", get_template_directory_uri() . "/assets/js/faq.js", array(), "1.0", true);
wp_enqueue_script("accordion", get_template_directory_uri() . "/assets/js/accordion.js", array(), "1.0", true);