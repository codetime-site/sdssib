<?php
function get_last_modified_time_shortcode()
{
    // Получаем дату и время последнего обновления текущей страницы/записи
    $date = get_the_modified_date('d.m.Y');
    $time = get_the_modified_time('H:i');

    return esc_html($date) . ' в ' . esc_html($time);
}

add_shortcode('last_updated', 'get_last_modified_time_shortcode');

function ct_get_create_doc(){

    $date = get_the_date('d.m.Y'); 
    $time = get_the_time('H:i');

    if ( ! $date ) {
        return '';
    }

     return esc_html($date) . ' в ' . esc_html($time);

}

add_shortcode('date_create', 'ct_get_create_doc');