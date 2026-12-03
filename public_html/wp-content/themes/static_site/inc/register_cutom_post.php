<?php

register_post_type('site_sections', [
    'labels' => [
        'name' => 'Секции сайта',
        'singular_name' => 'Секция',
    ],

    'public' => false,
    'show_ui' => true,
    'show_in_rest' => false,
    'publicly_queryable' => false,
    'exclude_from_search' => true,
    'has_archive' => false,
    'rewrite' => false,

    'supports' => [
        'title',
        'thumbnail',
    ],
]);


