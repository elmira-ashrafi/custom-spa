<?php

class Template_loader {
    
    public function load() {
        
        add_action('template_redirect', array(__CLASS__, 'handle_fragment_request'));
    }
    
    public static function handle_fragment_request() {

        if( ! Request_helper::is_fragment_request() ) return;

        ob_start(array(__CLASS__, 'transform_fragment_output'));
    }
    
    protected static function transform_fragment_output($html) {
        
        $assets = DOM_Helper::extract_assets($html);
        
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=' . get_option('blog_charset'));
        }
        
        return wp_json_encode([
            'title' => wp_get_document_title(),
            'content'=> DOM_Helper::extract_main($html),
            'body_class'=> get_body_class(),
            'style_tags'=> $assets['style_tags'],
            'script_tags'=> $assets['script_tags'],
            'status'=> is_404() ? "404" : "200"
        ]);
    }
}