<?php function codetime_get_variables($fields)
{
    $variables = [];
    foreach ($fields as $key) {
        $variables[$key] = get_sub_field($key);
    }
    return $variables;
}


function codetime_esc_attr($field_name)
{
    return esc_attr($field_name ?: "Значение не добавлено");
}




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
    // if($params == !null){ 
        // return $cached_opt[$opt][$params];
    // }else{
        return $cached_opt[$opt];
    // }
}

