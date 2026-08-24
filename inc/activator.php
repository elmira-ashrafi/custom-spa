<?php

if( ! defined("ABSPATH") ) exit;

class Spa_activator {
    public static function activate() {
        update_option('spa_rendering', 1);
        
        flush_rewrite_rules();
    }
}