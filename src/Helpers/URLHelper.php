<?php

namespace App\Helpers;

class URLHelper {

    public static function getURL($data, $p)
    {
        $req = http_build_query(array_merge($data, ['p' => $p]));
        return '?'.$req;
    }
}
?> 