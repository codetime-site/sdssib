<?php

register_post_type('services', [
    'labels' => [
        'name' => 'Услуги',
        'singular_name' => 'Услуга',
        'add_new' => 'Добавить услугу',
        'add_new_item' => 'Добавить новую услугу',
    ],
    'public' => true,
    'has_archive' => true, // автоматически создаст страницу со всеми услугами по адресу /services/
    'menu_icon' => 'dashicons-hammer', // иконка в админке
    'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
    'rewrite' => ['slug' => 'services'],
]);
