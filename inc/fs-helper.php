<?php

if( ! defined("ABSPATH")) exit;

class FS_Helper {
    
    protected static function capture_file($path) {
        ob_start();
        include $path;
        return ob_get_clean();
    }
    
    public static function capture_tmp($path) {
        return self::capture_file(SPA_TMP . $path);
    }
}