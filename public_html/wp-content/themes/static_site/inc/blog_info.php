<?php

// Эта функция собирает основные настройки сайта WordPress в один массив 
// при первом вызове и сохраняет его в памяти (кэширует), чтобы при следующих
//  вызовах на этой же странице не запускать цикл заново.
function get_site_info()
{
    // static запоминает результат после первого вызова
    static $ct_bloginfo = null;

    // Если функция вызывается впервые — собираем массив
    if ($ct_bloginfo === null) {
        $names = array('name', 'description', 'charset', 'html_type', 'language', 'template_directory');
        $ct_bloginfo = array();

        foreach ($names as $name) {
            $ct_bloginfo[$name] = get_bloginfo($name);
        }
    }

    // При повторных вызовах сразу отдаем готовый массив
    return $ct_bloginfo;
}

function get_site_info_args($args)
{
    $info = get_site_info();
    return $info[$args];
}
