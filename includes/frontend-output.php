<?php
class KeywordPilot_SEO_Frontend_Output {
    public static function init() {
        add_action('wp_head', [__CLASS__, 'output_keywords_meta_tag']);
    }
    
    public static function output_keywords_meta_tag() {
        if (is_singular()) {
            $post_id = get_queried_object_id();
            $keywords = KeywordPilot_SEO_Meta_Handler::get_keywords($post_id);
            
            if (!empty($keywords)) {
                echo '<meta name="keywords" content="' . esc_attr($keywords) . '">' . "\n";
            }
        }
    }
}