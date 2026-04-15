<?php
namespace app\helpers;

class ArrayHelper
{
    public static function transposeArray(array $array)
    {
        $transposed = array();
        foreach ($array as $key=>$params)
            if (is_array($params))
                foreach ($params as $num=>$val)
                    $transposed[$num][$key] = $val;

        return $transposed;
    }
}