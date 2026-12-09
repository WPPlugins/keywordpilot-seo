<?php
class KeywordPilot_SEO_Meta_Handler {
    private static $meta_key = '_keywordpilot_seo_keywords';
    
    public static function init() {
        add_action('save_post', [__CLASS__, 'save_keywords']);
    }
    
    public static function save_keywords($post_id) {
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        if (!current_user_can('edit_post', $post_id)) return;
        
        if (!isset($_POST['keywordpilot_seo_nonce']) || !wp_verify_nonce($_POST['keywordpilot_seo_nonce'], 'keywordpilot_seo_nonce')) {
            return;
        }
        
        if (isset($_POST['keywordpilot_seo_keywords'])) {
            $keywords = sanitize_text_field($_POST['keywordpilot_seo_keywords']);
            update_post_meta($post_id, self::$meta_key, $keywords);
        }
    }
    
    public static function get_keywords($post_id) {
        return get_post_meta($post_id, self::$meta_key, true);
    }
}