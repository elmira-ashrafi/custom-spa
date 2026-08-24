<?php

if( ! defined('ABSPATH') ) exit;

class SPA_PLUGIN {
    
    public const PERSISTENT_SCRIPTS_HANDLES = ['admin-bar', 'spa-styles', 'spa-scripts'];
    
    public static function run() {

        add_action('wp_enqueue_scripts', array(__class__, 'load_assets'));
        add_action('after_setup_theme', array(__class__, 'register_menu'));
        add_filter('document_title', array(__class__, 'customize_title'));
        add_filter('script_loader_tag', array(__class__, 'sign_scripts'), 10, 3);

        $tmp_loader = new Template_loader();
        $tmp_loader->load();
    }
    
    public static function load_assets() {

        $script_path = SPA_ASSETS_PATH . 'js/scripts.js';
        $style_path = SPA_ASSETS_PATH . 'css/styles.css';
        
        wp_enqueue_style('spa-styles', SPA_ASSETS_URL . 'css/styles.css', null, filemtime($style_path));
        wp_enqueue_script('spa-scripts', SPA_ASSETS_URL . 'js/scripts.js', null, filemtime($script_path), true);
    }
    
    public static function register_menu() {
        register_nav_menu("spa-menu", "SPA Menu");
    }
    
    public static function customize_title($title) {
        $decodedTitle = html_entity_decode($title);
        $titleParts = explode('–', $decodedTitle);
        $mainTitle = trim($titleParts[0]);
        return $mainTitle;
    }
    
    public static function sign_scripts($tag, $handle, $src) { 

        if(in_array($handle, self::PERSISTENT_SCRIPTS_HANDLES)) {
            return $tag;
        }
        
        if(stripos($tag, '<script ') === false || stripos($tag, 'data-spa-managed') !== false) {
            return $tag;
        }
        
        return str_replace("<script ", "<script data-spa-managed='true'", $tag);
    }
}