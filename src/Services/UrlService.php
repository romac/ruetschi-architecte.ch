<?php

namespace App\Services;

class UrlService
{
    public static function encode(string $str): string
    {
        // Convert all applicable characters to HTML entities
        $str = htmlentities(strtolower($str), ENT_QUOTES, 'UTF-8');

        // Extras entities which needs to be convert
        $from = [
            ' ',       // -
            '&nbsp;',  // -
            '&aelig;', // oe
            '&AElig;', // AE
            '&szlig;', // ss
            '&times;', // x
        ];

        // Replacement characters
        $to = [
            '-',  //   (space)
            '-',  // &nbsp;
            'oe', // &aelig;
            'AE', // &AElig;
            'ss', // &szlig;
            'x'   // &times;
        ];

        // See above
        $str = str_replace($from, $to, $str);

        // Replaces multiple dashes by a single one
        $str = preg_replace('/[\-]+/', '-', $str);

        // Removes all accentued character
        $str = preg_replace('/&([a-zA-Z])(uml|acute|grave|circ|tilde|cedil|slash);/', '$1', $str);

        // Removes all entities left
        $str = preg_replace('/&[^;]+;/', '', $str);

        return strtolower(html_entity_decode($str));
    }
}
