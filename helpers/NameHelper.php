<?php

namespace app\helpers;

class NameHelper
{
    /**
     * Converts camel case name to other case using specified join string
     *
     * @param string $input camel case name
     * @param string $glue string to join camel-parts
     *
     * @return string transformed name
     */
    public static function fromCamelCase($input, $glue = '-')
    {
        preg_match_all('!([A-Z][A-Z0-9]*(?=$|[A-Z][a-z0-9])|[A-Za-z][a-z0-9]+)!', $input, $matches);
        $ret = $matches[0];
        foreach ($ret as &$match) {
            $match = $match == strtoupper($match) ? strtolower($match) : lcfirst($match);
        }
        return implode('-', $ret);
    }
}