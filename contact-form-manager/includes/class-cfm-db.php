<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CFM_DB {

    public static function create_table() {
        global $wpdb;

        $table   = $wpdb->prefix . CFM_TABLE_NAME;
        $charset = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE IF NOT EXISTS {$table} (
            id          BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            name        VARCHAR(100)        NOT NULL,
            email       VARCHAR(150)        NOT NULL,
            phone       VARCHAR(30)         NOT NULL DEFAULT '',
            message     TEXT                NOT NULL,
            submitted_at DATETIME           NOT NULL DEFAULT CURRENT_TIMESTAMP,
            ip_address  VARCHAR(45)         NOT NULL DEFAULT '',
            PRIMARY KEY (id)
        ) {$charset};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );

        update_option( 'cfm_db_version', CFM_VERSION );
    }

    public static function insert( array $data ) {
        global $wpdb;
        $table = $wpdb->prefix . CFM_TABLE_NAME;

        $wpdb->insert(
            $table,
            array(
                'name'         => sanitize_text_field( $data['name'] ),
                'email'        => sanitize_email( $data['email'] ),
                'phone'        => sanitize_text_field( $data['phone'] ),
                'message'      => sanitize_textarea_field( $data['message'] ),
                'submitted_at' => current_time( 'mysql' ),
                'ip_address'   => self::get_ip(),
            ),
            array( '%s', '%s', '%s', '%s', '%s', '%s' )
        );

        return $wpdb->insert_id;
    }

    public static function get_all( $orderby = 'submitted_at', $order = 'DESC', $search = '' ) {
        global $wpdb;
        $table = $wpdb->prefix . CFM_TABLE_NAME;

        $allowed_cols  = array( 'id', 'name', 'email', 'phone', 'submitted_at' );
        $allowed_order = array( 'ASC', 'DESC' );

        $orderby = in_array( $orderby, $allowed_cols,  true ) ? $orderby : 'submitted_at';
        $order   = in_array( strtoupper( $order ), $allowed_order, true ) ? strtoupper( $order ) : 'DESC';

        if ( $search !== '' ) {
            $like = '%' . $wpdb->esc_like( $search ) . '%';
            $sql  = $wpdb->prepare(
                "SELECT * FROM {$table}
                  WHERE name LIKE %s OR email LIKE %s OR phone LIKE %s OR message LIKE %s
                  ORDER BY {$orderby} {$order}",
                $like, $like, $like, $like
            );
        } else {
            $sql = "SELECT * FROM {$table} ORDER BY {$orderby} {$order}";
        }

        return $wpdb->get_results( $sql, ARRAY_A );
    }

    private static function get_ip() {
        $keys = array( 'HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR' );
        foreach ( $keys as $key ) {
            if ( ! empty( $_SERVER[ $key ] ) ) {
                $ip = trim( explode( ',', $_SERVER[ $key ] )[0] );
                if ( filter_var( $ip, FILTER_VALIDATE_IP ) ) {
                    return $ip;
                }
            }
        }
        return '';
    }
}
