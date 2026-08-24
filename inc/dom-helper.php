<?php 

if( ! defined("ABSPATH") ) exit;

class DOM_Helper { 
    public static function extract_assets($html): array { 
        
        if(trim($html) === '') return []; 
        
        libxml_use_internal_errors(true); 
        
        $dom = self::validateDom($html);
        if($dom === false) return []; 
        
        $linkTags = self::extract_tag($dom, '//link[@rel="stylesheet"]');
        $inlineStyleTags = self::extract_tag($dom, '//style');
        
        $styleTags = array_merge($linkTags, $inlineStyleTags);
        $scriptTags = self::extract_tag($dom, '//script'); 
        
        libxml_clear_errors(); 
        
        return array( 
            'style_tags' => $styleTags, 
            'script_tags'=> $scriptTags 
        ); 
    }
    
    public static function extract_main($html) {
        if(trim($html) === '') return []; 
        
        libxml_use_internal_errors(true); 
        
        $dom = self::validateDom($html);
        if($dom === false) return []; 
        
        $styleTags = self::extract_tag($dom, '//*[@id="spa-content"]'); 
        
        libxml_clear_errors();
        
        return $styleTags;
    }
    
    protected static function validateDom($html) { 
        
        $dom = new DOMDocument(); 
        
        $loaded = $dom->loadHTML( '<!DOCTYPE html><html><head><meta charset="utf-8"></head><body>' . $html . '</body></html>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD ); 
        if(!$loaded) { 
            libxml_clear_errors(); 
            return false; 
            
        } 
        
        return $dom; 
    } 
    
    protected static function validateTags($tags) { 
        return array_values(array_unique(array_filter($tags))); 
    } 
    
    protected static function extract_tag($dom, $query) { 
        
        $tags = array(); 
        
        $xpath = new DOMXPath($dom); 
        
        $linkNodes = $xpath->query($query); 
        if($linkNodes instanceof DOMNodeList) { 
            forEach($linkNodes as $node) { 
                $tags[] = trim($dom->saveHTML($node)); 
                
            } 
        }
        
        return self::validateTags($tags); 
    }
}