<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CFM_Mailer {

    /**
     * Hook PHPMailer to use SMTP when credentials are configured,
     * then dispatch both emails, then unhook.
     */
    public static function send_both( array $data ) {
        $from_email = get_option( 'cfm_from_email', get_option( 'admin_email' ) );
        $from_name  = get_option( 'cfm_from_name',  get_bloginfo( 'name' ) );
        $admin_to   = get_option( 'cfm_admin_email', get_option( 'admin_email' ) );
        $site_name  = get_bloginfo( 'name' );

        // Apply From overrides.
        add_filter( 'wp_mail_from',      array( __CLASS__, 'filter_from_email' ) );
        add_filter( 'wp_mail_from_name', array( __CLASS__, 'filter_from_name'  ) );

        // Apply SMTP only when the host is configured.
        if ( get_option( 'cfm_smtp_host' ) ) {
            add_action( 'phpmailer_init', array( __CLASS__, 'configure_smtp' ) );
        }

        $admin_result   = self::send_admin( $data, $admin_to, $site_name );
        $visitor_result = self::send_visitor( $data, $site_name );

        // Clean up – always remove even on failure.
        remove_filter( 'wp_mail_from',      array( __CLASS__, 'filter_from_email' ) );
        remove_filter( 'wp_mail_from_name', array( __CLASS__, 'filter_from_name'  ) );
        remove_action( 'phpmailer_init',    array( __CLASS__, 'configure_smtp'    ) );

        return array(
            'admin'   => $admin_result,
            'visitor' => $visitor_result,
        );
    }

    /* ── Filter callbacks (named so they can be removed cleanly) ── */

    public static function filter_from_email() {
        return get_option( 'cfm_from_email', get_option( 'admin_email' ) );
    }

    public static function filter_from_name() {
        return get_option( 'cfm_from_name', get_bloginfo( 'name' ) );
    }

    /**
     * Configures PHPMailer to use SMTP.
     * Called via the phpmailer_init action.
     *
     * @param PHPMailer\PHPMailer\PHPMailer $phpmailer
     */
    public static function configure_smtp( $phpmailer ) {
        $phpmailer->isSMTP();
        $phpmailer->Host       = get_option( 'cfm_smtp_host' );
        $phpmailer->Port       = (int) get_option( 'cfm_smtp_port', 587 );
        $phpmailer->SMTPSecure = get_option( 'cfm_smtp_encryption', 'tls' ); // tls | ssl | (empty)
        $phpmailer->SMTPAuth   = (bool) get_option( 'cfm_smtp_auth', 1 );

        if ( $phpmailer->SMTPAuth ) {
            $phpmailer->Username = get_option( 'cfm_smtp_user' );
            $phpmailer->Password = get_option( 'cfm_smtp_pass' ); // stored encrypted below
        }
    }

    /* ── Individual email senders ── */

    private static function send_admin( array $data, $admin_to, $site_name ) {
        $subject = "[{$site_name}] New Contact Form Submission";

        $body  = "You have received a new contact form submission.\n\n";
        $body .= "Name    : {$data['name']}\n";
        $body .= "Email   : {$data['email']}\n";
        $body .= "Phone   : {$data['phone']}\n";
        $body .= "Message :\n{$data['message']}\n\n";
        $body .= "Submitted at: " . current_time( 'Y-m-d H:i:s' ) . "\n";

        return wp_mail( $admin_to, $subject, $body );
    }

    private static function send_visitor( array $data, $site_name ) {
        $subject = "Thank you for contacting {$site_name}";

        $body  = "Dear {$data['name']},\n\n";
        $body .= "Thank you for reaching out to us. We have received your message and will get back to you as soon as possible.\n\n";
        $body .= "Here is a copy of what you submitted:\n";
        $body .= "-------------------------------------------\n";
        $body .= "Name    : {$data['name']}\n";
        $body .= "Email   : {$data['email']}\n";
        $body .= "Phone   : {$data['phone']}\n";
        $body .= "Message :\n{$data['message']}\n";
        $body .= "-------------------------------------------\n\n";
        $body .= "Warm regards,\n{$site_name}";

        return wp_mail( $data['email'], $subject, $body );
    }

    /* ── Test email (called from admin settings page) ── */

    public static function send_test( $to ) {
        $site = get_bloginfo( 'name' );

        add_filter( 'wp_mail_from',      array( __CLASS__, 'filter_from_email' ) );
        add_filter( 'wp_mail_from_name', array( __CLASS__, 'filter_from_name'  ) );
        if ( get_option( 'cfm_smtp_host' ) ) {
            add_action( 'phpmailer_init', array( __CLASS__, 'configure_smtp' ) );
        }

        $result = wp_mail(
            $to,
            "[{$site}] CFM Test Email",
            "This is a test email from Contact Form Manager.\n\nIf you received this, your email settings are working correctly."
        );

        remove_filter( 'wp_mail_from',      array( __CLASS__, 'filter_from_email' ) );
        remove_filter( 'wp_mail_from_name', array( __CLASS__, 'filter_from_name'  ) );
        remove_action( 'phpmailer_init',    array( __CLASS__, 'configure_smtp'    ) );

        return $result;
    }

    /* ── Simple reversible obfuscation for stored SMTP password ── */

    public static function encrypt_pass( $pass ) {
        return base64_encode( $pass );
    }

    public static function decrypt_pass( $encoded ) {
        return base64_decode( $encoded );
    }
}
