<?php

function get_options_once($opt = 'options')
{
    static $cached_opt = array();

    if (!isset($cached_opt[$opt])) {
        $opts = get_fields($opt);

        if (isset($opts)) {
            $cached_opt[$opt] = $opts;
        } else {
            $cached_opt = array();
        }
    }

    return $cached_opt[$opt];
}




function test_short_code($atts)
{

    $atts = shortcode_atts(['field' => ''], $atts);

    if (empty($atts['field']) || !function_exists('get_options_once')) {
        return '';
    }

    $get_info = get_options_once();

    if (!is_array($get_info) || !isset($get_info['contacts'][$atts['field']])) {
        return '';
    }

    $value = $get_info['contacts'][$atts['field']];

    if (is_array($value)) {
        return '';
    }

    if ( $atts['field'] == 'phone_info' && function_exists( 'formatPhone' ) ) {
        return esc_html( formatPhone( $value ) );
    }

    return esc_html($value);

}


add_shortcode("get_info", 'test_short_code');



