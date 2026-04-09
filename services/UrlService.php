<?php

namespace app\services;

class UrlService {
    
    public static function isUrlAvailable($url): bool
    {
        $headers = @get_headers($url);
        return $headers && strpos($headers[0], '200') !== false;
    }
}