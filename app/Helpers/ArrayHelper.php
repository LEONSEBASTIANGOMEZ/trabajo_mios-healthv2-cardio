<?php

namespace App\Helpers;

class ArrayHelper
{
    public static function replaceNullvalues($data)
    {
        if (is_object($data)) {
            return self::processObject($data);
        } elseif (is_array($data)) {
            return self::processArray($data);
        } elseif (is_null($data)) {
            return '0';
        }
        return $data;
    }

    private static function processObject($obj)
    {
        foreach ($obj as $key => $value) {
            $obj->$key = self::replaceNullvalues($value);
        }
        return $obj;
    }

    private static function processArray($arr)
    {
        return array_map([self::class, 'replaceNullvalues'], $arr);
    }
}
