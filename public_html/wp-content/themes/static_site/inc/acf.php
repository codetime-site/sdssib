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

