<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CFM_Form {

    public static function init() {
        add_shortcode( 'contact_form_manager', array( __CLASS__, 'render_shortcode' ) );
        add_action( 'wp_enqueue_scripts',      array( __CLASS__, 'enqueue_assets' ) );
        add_action( 'wp_ajax_cfm_submit',        array( __CLASS__, 'handle_ajax' ) );
        add_action( 'wp_ajax_nopriv_cfm_submit', array( __CLASS__, 'handle_ajax' ) );
    }

    public static function enqueue_assets() {
        wp_enqueue_style(
            'cfm-form',
            CFM_PLUGIN_URL . 'assets/css/form.css',
            array(),
            CFM_VERSION
        );
        wp_enqueue_script(
            'cfm-form',
            CFM_PLUGIN_URL . 'assets/js/form.js',
            array( 'jquery' ),
            CFM_VERSION,
            true
        );
        wp_localize_script( 'cfm-form', 'cfmAjax', array(
            'url'   => admin_url( 'admin-ajax.php' ),
            'nonce' => wp_create_nonce( 'cfm_submit' ),
        ) );
    }

    public static function render_shortcode( $atts ) {
        ob_start();
        ?>
        <div class="cfm-wrapper">
            <div class="cfm-message" style="display:none;"></div>
            <form id="cfm-contact-form" novalidate>
                <?php wp_nonce_field( 'cfm_submit', 'cfm_nonce' ); ?>

                <div class="cfm-field">
                    <label for="cfm_name"><?php esc_html_e( 'Full Name', 'cfm' ); ?> <span class="cfm-req">*</span></label>
                    <input type="text" id="cfm_name" name="cfm_name" placeholder="<?php esc_attr_e( 'Your full name', 'cfm' ); ?>" required />
                </div>

                <div class="cfm-field">
                    <label for="cfm_email"><?php esc_html_e( 'Email Address', 'cfm' ); ?> <span class="cfm-req">*</span></label>
                    <input type="email" id="cfm_email" name="cfm_email" placeholder="<?php esc_attr_e( 'your@email.com', 'cfm' ); ?>" required />
                </div>

                <div class="cfm-field">
                    <label for="cfm_phone"><?php esc_html_e( 'Phone Number', 'cfm' ); ?></label>
                    <input type="tel" id="cfm_phone" name="cfm_phone" placeholder="<?php esc_attr_e( '+1 234 567 8900', 'cfm' ); ?>" />
                </div>

                <div class="cfm-field">
                    <label for="cfm_message"><?php esc_html_e( 'Message', 'cfm' ); ?> <span class="cfm-req">*</span></label>
                    <textarea id="cfm_message" name="cfm_message" rows="6" placeholder="<?php esc_attr_e( 'Write your message here…', 'cfm' ); ?>" required></textarea>
                </div>

                <div class="cfm-field">
                    <button type="submit" class="cfm-btn"><?php esc_html_e( 'Send Message', 'cfm' ); ?></button>
                </div>
            </form>
        </div>
        <?php
        return ob_get_clean();
    }

    public static function handle_ajax() {
        check_ajax_referer( 'cfm_submit', 'nonce' );

        $name    = isset( $_POST['cfm_name'] )    ? trim( $_POST['cfm_name'] )    : '';
        $email   = isset( $_POST['cfm_email'] )   ? trim( $_POST['cfm_email'] )   : '';
        $phone   = isset( $_POST['cfm_phone'] )   ? trim( $_POST['cfm_phone'] )   : '';
        $message = isset( $_POST['cfm_message'] ) ? trim( $_POST['cfm_message'] ) : '';

        $errors = array();

        if ( $name === '' ) {
            $errors[] = __( 'Please enter your name.', 'cfm' );
        }
        if ( ! is_email( $email ) ) {
            $errors[] = __( 'Please enter a valid email address.', 'cfm' );
        }
        if ( $message === '' ) {
            $errors[] = __( 'Please enter a message.', 'cfm' );
        }

        if ( ! empty( $errors ) ) {
            wp_send_json_error( array( 'errors' => $errors ) );
        }

        $data = compact( 'name', 'email', 'phone', 'message' );

        CFM_DB::insert( $data );
        CFM_Mailer::send_both( $data );

        wp_send_json_success( array(
            'message' => __( 'Thank you! Your message has been sent. Please check your email for a confirmation.', 'cfm' ),
        ) );
    }
}
