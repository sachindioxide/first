<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class EP_User_Access {

    public static function init() {
        add_filter( 'template_redirect', [ __CLASS__, 'gate_single_paper' ] );
        add_shortcode( 'ep_login_form',    [ __CLASS__, 'login_form_shortcode' ] );
        add_shortcode( 'ep_register_form', [ __CLASS__, 'register_form_shortcode' ] );
    }

    /**
     * For single exam_paper pages: if not demo and not logged in, redirect to login.
     * Shared-link viewers land here too; redirect preserves the ?ep_redirect param.
     */
    public static function gate_single_paper() {
        if ( ! is_singular( 'exam_paper' ) ) return;

        $post_id = get_the_ID();
        $is_demo = get_post_meta( $post_id, '_ep_is_demo', true );

        if ( $is_demo ) return; // Free access

        if ( ! is_user_logged_in() ) {
            $login_url = self::get_login_url( get_permalink( $post_id ) );
            wp_safe_redirect( $login_url );
            exit;
        }
    }

    public static function get_login_url( $redirect_to = '' ) {
        $page_id = get_option( 'ep_login_page_id', 0 );
        if ( $page_id ) {
            $url = get_permalink( $page_id );
            if ( $redirect_to ) {
                $url = add_query_arg( 'ep_redirect', urlencode( $redirect_to ), $url );
            }
            return $url;
        }
        return wp_login_url( $redirect_to );
    }

    public static function get_register_url( $redirect_to = '' ) {
        $page_id = get_option( 'ep_register_page_id', 0 );
        if ( $page_id ) {
            $url = get_permalink( $page_id );
            if ( $redirect_to ) {
                $url = add_query_arg( 'ep_redirect', urlencode( $redirect_to ), $url );
            }
            return $url;
        }
        return wp_registration_url();
    }

    // ── Shortcodes ─────────────────────────────────────────────────────────────

    public static function login_form_shortcode( $atts ) {
        if ( is_user_logged_in() ) {
            $redirect = isset( $_GET['ep_redirect'] ) ? esc_url_raw( urldecode( $_GET['ep_redirect'] ) ) : home_url();
            return '<p>' . sprintf(
                __( 'You are already logged in. <a href="%s">Continue</a>.', 'exam-papers' ),
                esc_url( $redirect )
            ) . '</p>';
        }

        $redirect = isset( $_GET['ep_redirect'] ) ? esc_url_raw( urldecode( $_GET['ep_redirect'] ) ) : home_url();

        ob_start();
        wp_login_form( [
            'redirect'       => $redirect,
            'label_username' => __( 'Username or Email', 'exam-papers' ),
            'label_password' => __( 'Password', 'exam-papers' ),
            'label_remember' => __( 'Remember Me', 'exam-papers' ),
            'label_log_in'   => __( 'Log In', 'exam-papers' ),
            'remember'       => true,
        ] );
        echo '<p class="ep-register-link">' .
            sprintf(
                __( 'New here? <a href="%s">Create an account</a>', 'exam-papers' ),
                esc_url( self::get_register_url( $redirect ) )
            ) .
        '</p>';
        return ob_get_clean();
    }

    public static function register_form_shortcode( $atts ) {
        if ( is_user_logged_in() ) {
            return '<p>' . __( 'You are already registered and logged in.', 'exam-papers' ) . '</p>';
        }
        ob_start();
        ?>
        <div class="ep-register-form">
            <p><?php esc_html_e( 'Fill in the form below to create your free account.', 'exam-papers' ); ?></p>
            <p>
                <?php
                printf(
                    __( 'Already have an account? <a href="%s">Log in</a>', 'exam-papers' ),
                    esc_url( self::get_login_url() )
                );
                ?>
            </p>
            <?php
            // Use default WP registration or direct to wp-register.php
            $reg_url = site_url( 'wp-login.php?action=register' );
            printf( '<p><a href="%s" class="ep-btn ep-btn-primary">%s</a></p>',
                esc_url( $reg_url ),
                esc_html__( 'Register via WordPress', 'exam-papers' )
            );
            ?>
        </div>
        <?php
        return ob_get_clean();
    }
}
