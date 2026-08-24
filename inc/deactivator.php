<?php

if( ! defined("ABSPATH") ) exit;

class Spa_deactivator {
    public static function deactivate() {
        update_option('spa_rendering', 0);
        
        flush_rewrite_rules();
    }
}