<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class EP_Admin {

    public static function init() {
        add_action( 'add_meta_boxes',        [ __CLASS__, 'add_meta_boxes' ] );
        add_action( 'save_post_exam_paper',  [ __CLASS__, 'save_meta' ], 10, 2 );
        add_action( 'admin_menu',            [ __CLASS__, 'add_settings_page' ] );
        add_action( 'admin_init',            [ __CLASS__, 'register_settings' ] );
        add_action( 'admin_enqueue_scripts', [ __CLASS__, 'admin_scripts' ] );
    }

    // ── Meta Boxes ─────────────────────────────────────────────────────────────

    public static function add_meta_boxes() {
        add_meta_box(
            'ep_paper_details',
            __( 'Paper Details', 'exam-papers' ),
            [ __CLASS__, 'render_meta_box' ],
            'exam_paper',
            'normal',
            'high'
        );
    }

    public static function render_meta_box( $post ) {
        wp_nonce_field( 'ep_save_meta', 'ep_meta_nonce' );
        $pdf_url    = get_post_meta( $post->ID, '_ep_pdf_url',    true );
        $pdf_id     = get_post_meta( $post->ID, '_ep_pdf_id',     true );
        $year       = get_post_meta( $post->ID, '_ep_year',       true );
        $is_demo    = get_post_meta( $post->ID, '_ep_is_demo',    true );
        $paper_type = get_post_meta( $post->ID, '_ep_paper_type', true );
        include EP_PLUGIN_DIR . 'admin/views/paper-meta.php';
    }

    public static function save_meta( $post_id, $post ) {
        if ( ! isset( $_POST['ep_meta_nonce'] ) ||
             ! wp_verify_nonce( $_POST['ep_meta_nonce'], 'ep_save_meta' ) ) {
            return;
        }
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
        if ( ! current_user_can( 'edit_post', $post_id ) ) return;

        $fields = [
            '_ep_pdf_url'    => 'esc_url_raw',
            '_ep_pdf_id'     => 'absint',
            '_ep_year'       => 'sanitize_text_field',
            '_ep_paper_type' => 'sanitize_text_field',
        ];

        foreach ( $fields as $key => $sanitizer ) {
            $input_key = ltrim( $key, '_' );
            if ( isset( $_POST[ $input_key ] ) ) {
                update_post_meta( $post_id, $key, $sanitizer( $_POST[ $input_key ] ) );
            }
        }

        $is_demo = isset( $_POST['ep_is_demo'] ) ? '1' : '0';
        update_post_meta( $post_id, '_ep_is_demo', $is_demo );
    }

    // ── Settings Page ──────────────────────────────────────────────────────────

    public static function add_settings_page() {
        add_submenu_page(
            'edit.php?post_type=exam_paper',
            __( 'Exam Papers Settings', 'exam-papers' ),
            __( 'Settings', 'exam-papers' ),
            'manage_options',
            'exam-papers-settings',
            [ __CLASS__, 'render_settings_page' ]
        );
    }

    public static function render_settings_page() {
        include EP_PLUGIN_DIR . 'admin/views/settings.php';
    }

    public static function register_settings() {
        // AdSense
        register_setting( 'ep_settings_group', 'ep_adsense_publisher_id',  'sanitize_text_field' );
        register_setting( 'ep_settings_group', 'ep_adsense_banner_top',    'sanitize_text_field' );
        register_setting( 'ep_settings_group', 'ep_adsense_banner_bottom', 'sanitize_text_field' );
        register_setting( 'ep_settings_group', 'ep_adsense_sidebar',       'sanitize_text_field' );
        register_setting( 'ep_settings_group', 'ep_adsense_video_slot',    'sanitize_text_field' );
        register_setting( 'ep_settings_group', 'ep_adsense_enabled',       'absint' );

        // Access
        register_setting( 'ep_settings_group', 'ep_login_page_id',         'absint' );
        register_setting( 'ep_settings_group', 'ep_register_page_id',      'absint' );
        register_setting( 'ep_settings_group', 'ep_papers_per_page',       'absint' );

        // Video ad interval (seconds)
        register_setting( 'ep_settings_group', 'ep_video_ad_interval',     'absint' );
    }

    public static function admin_scripts( $hook ) {
        global $post_type;
        if ( $post_type === 'exam_paper' || strpos( $hook, 'exam-papers' ) !== false ) {
            wp_enqueue_media();
        }
    }
}
