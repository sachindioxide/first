<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CFM_Mailer {

    public static function send_both( array $data ) {
        $from_email = get_option( 'cfm_from_email', get_option( 'admin_email' ) );
        $from_name  = get_option( 'cfm_from_name',  get_bloginfo( 'name' ) );
        $admin_to   = get_option( 'cfm_admin_email', get_option( 'admin_email' ) );
        $site_name  = get_bloginfo( 'name' );

        // Override WP's default From header for both emails.
        $set_from = function( $headers ) use ( $from_email, $from_name ) {
            return "From: {$from_name} <{$from_email}>\r\n";
        };
        add_filter( 'wp_mail_from',      function() use ( $from_email ) { return $from_email; } );
        add_filter( 'wp_mail_from_name', function() use ( $from_name )  { return $from_name;  } );

        self::send_admin( $data, $admin_to, $site_name );
        self::send_visitor( $data, $site_name );
    }

    private static function send_admin( array $data, $admin_to, $site_name ) {
        $subject = "[{$site_name}] New Contact Form Submission";

        $body  = "You have received a new contact form submission.\n\n";
        $body .= "Name    : {$data['name']}\n";
        $body .= "Email   : {$data['email']}\n";
        $body .= "Phone   : {$data['phone']}\n";
        $body .= "Message :\n{$data['message']}\n\n";
        $body .= "Submitted at: " . current_time( 'Y-m-d H:i:s' ) . "\n";

        wp_mail( $admin_to, $subject, $body );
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

        wp_mail( $data['email'], $subject, $body );
    }
}
