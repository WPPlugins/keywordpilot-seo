<?php
class KeywordPilot_SEO_Admin_Interface {
    public static function init() {
        add_action('admin_enqueue_scripts', [__CLASS__, 'enqueue_assets']);
        add_action('add_meta_boxes', [__CLASS__, 'add_meta_box']);
    }
    
    public static function enqueue_assets() {
        $screen = get_current_screen();
        if ($screen->base === 'post') {
            wp_enqueue_style(
                'keywordpilot-seo-admin',
                KEYWORDPILOT_SEO_URL . 'assets/css/admin.css',
                [],
                KEYWORDPILOT_SEO_VERSION
            );
            
            wp_enqueue_script(
                'keywordpilot-seo-admin',
                KEYWORDPILOT_SEO_URL . 'assets/js/admin.js',
                ['jquery'],
                KEYWORDPILOT_SEO_VERSION,
                true
            );
        }
    }
    
    public static function add_meta_box() {
        $post_types = get_post_types(['public' => true]);
        
        foreach ($post_types as $post_type) {
            add_meta_box(
                'keywordpilot-seo-meta-box',
                esc_html__('KeywordPilot SEO', 'keywordpilot-seo'),
                [__CLASS__, 'render_meta_box'],
                $post_type,
                'normal',
                'high'
            );
        }
    }
    
    public static function render_meta_box($post) {
        $keywords = KeywordPilot_SEO_Meta_Handler::get_keywords($post->ID);
        wp_nonce_field('keywordpilot_seo_nonce', 'keywordpilot_seo_nonce');
        ?>
        <div class="keywordpilot-seo-container">
            <label for="keywordpilot_seo_keywords">
                <?php esc_html_e('Target Keywords (comma separated)', 'keywordpilot-seo'); ?>
            </label>
            <input type="text" 
                   id="keywordpilot_seo_keywords" 
                   name="keywordpilot_seo_keywords" 
                   value="<?php echo esc_attr($keywords); ?>" 
                   class="keywordpilot-seo-input" 
                   placeholder="<?php esc_attr_e('e.g., wordpress plugin, seo optimization, keyword research', 'keywordpilot-seo'); ?>">
            <p class="description">
                <?php esc_html_e('Enter all relevant keywords for this content, separated by commas.', 'keywordpilot-seo'); ?>
            </p>
        </div>
        <?php
    }
}