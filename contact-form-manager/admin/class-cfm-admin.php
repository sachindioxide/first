<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CFM_Admin {

    public static function init() {
        add_action( 'admin_menu',            array( __CLASS__, 'register_menu' ) );
        add_action( 'admin_init',            array( __CLASS__, 'register_settings' ) );
        add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
        add_action( 'wp_ajax_cfm_export_csv', array( __CLASS__, 'export_csv' ) );
    }

    public static function register_menu() {
        add_menu_page(
            __( 'Contact Form Manager', 'cfm' ),
            __( 'CFM', 'cfm' ),
            'manage_options',
            'cfm-submissions',
            array( __CLASS__, 'page_submissions' ),
            'dashicons-email-alt',
            30
        );

        add_submenu_page(
            'cfm-submissions',
            __( 'Submissions', 'cfm' ),
            __( 'Submissions', 'cfm' ),
            'manage_options',
            'cfm-submissions',
            array( __CLASS__, 'page_submissions' )
        );

        add_submenu_page(
            'cfm-submissions',
            __( 'Settings', 'cfm' ),
            __( 'Settings', 'cfm' ),
            'manage_options',
            'cfm-settings',
            array( __CLASS__, 'page_settings' )
        );
    }

    public static function register_settings() {
        register_setting( 'cfm_settings_group', 'cfm_from_email',  array( 'sanitize_callback' => 'sanitize_email' ) );
        register_setting( 'cfm_settings_group', 'cfm_from_name',   array( 'sanitize_callback' => 'sanitize_text_field' ) );
        register_setting( 'cfm_settings_group', 'cfm_admin_email', array( 'sanitize_callback' => 'sanitize_email' ) );
    }

    public static function enqueue_assets( $hook ) {
        if ( strpos( $hook, 'cfm' ) === false ) return;

        wp_enqueue_style(
            'cfm-admin',
            CFM_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            CFM_VERSION
        );
        wp_enqueue_script(
            'cfm-admin',
            CFM_PLUGIN_URL . 'assets/js/admin.js',
            array( 'jquery' ),
            CFM_VERSION,
            true
        );
        wp_localize_script( 'cfm-admin', 'cfmAdmin', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'cfm_export_csv' ),
        ) );
    }

    /* ------------------------------------------------------------------ */
    /*  Submissions Report Page                                             */
    /* ------------------------------------------------------------------ */

    public static function page_submissions() {
        if ( ! current_user_can( 'manage_options' ) ) return;

        $orderby = isset( $_GET['orderby'] ) ? sanitize_key( $_GET['orderby'] ) : 'submitted_at';
        $order   = isset( $_GET['order'] )   ? sanitize_key( $_GET['order'] )   : 'DESC';
        $search  = isset( $_GET['cfm_search'] ) ? sanitize_text_field( wp_unslash( $_GET['cfm_search'] ) ) : '';

        $rows = CFM_DB::get_all( $orderby, $order, $search );

        $flip_order = ( $order === 'ASC' ) ? 'DESC' : 'ASC';

        $base_url = admin_url( 'admin.php?page=cfm-submissions' );

        function cfm_sort_url( $base, $col, $current_col, $flip ) {
            $o = ( $col === $current_col ) ? $flip : 'ASC';
            return add_query_arg( array( 'orderby' => $col, 'order' => $o ), $base );
        }

        function cfm_sort_arrow( $col, $current_col, $order ) {
            if ( $col !== $current_col ) return '';
            return $order === 'ASC' ? ' ▲' : ' ▼';
        }
        ?>
        <div class="wrap cfm-wrap">
            <h1><?php esc_html_e( 'Contact Form Submissions', 'cfm' ); ?></h1>

            <div class="cfm-toolbar">
                <form method="get" action="<?php echo esc_url( $base_url ); ?>" class="cfm-search-form">
                    <input type="hidden" name="page" value="cfm-submissions" />
                    <input type="text" name="cfm_search" value="<?php echo esc_attr( $search ); ?>"
                           placeholder="<?php esc_attr_e( 'Search by name, email, phone or message…', 'cfm' ); ?>" class="cfm-search-input" />
                    <button type="submit" class="button"><?php esc_html_e( 'Search', 'cfm' ); ?></button>
                    <?php if ( $search ) : ?>
                        <a href="<?php echo esc_url( $base_url ); ?>" class="button"><?php esc_html_e( 'Clear', 'cfm' ); ?></a>
                    <?php endif; ?>
                </form>

                <button id="cfm-export-btn" class="button button-primary">
                    <?php esc_html_e( 'Export CSV', 'cfm' ); ?>
                </button>
            </div>

            <p class="cfm-count">
                <?php printf(
                    esc_html( _n( '%s submission found.', '%s submissions found.', count( $rows ), 'cfm' ) ),
                    '<strong>' . count( $rows ) . '</strong>'
                ); ?>
            </p>

            <?php if ( empty( $rows ) ) : ?>
                <p><?php esc_html_e( 'No submissions found.', 'cfm' ); ?></p>
            <?php else : ?>
                <div class="cfm-table-wrap">
                    <table class="wp-list-table widefat fixed striped cfm-report-table" id="cfm-report-table">
                        <thead>
                            <tr>
                                <th><a href="<?php echo esc_url( cfm_sort_url( $base_url, 'id', $orderby, $flip_order ) ); ?>">#<?php echo cfm_sort_arrow( 'id', $orderby, $order ); ?></a></th>
                                <th><a href="<?php echo esc_url( cfm_sort_url( $base_url, 'name', $orderby, $flip_order ) ); ?>"><?php esc_html_e( 'Name', 'cfm' ); ?><?php echo cfm_sort_arrow( 'name', $orderby, $order ); ?></a></th>
                                <th><a href="<?php echo esc_url( cfm_sort_url( $base_url, 'email', $orderby, $flip_order ) ); ?>"><?php esc_html_e( 'Email', 'cfm' ); ?><?php echo cfm_sort_arrow( 'email', $orderby, $order ); ?></a></th>
                                <th><a href="<?php echo esc_url( cfm_sort_url( $base_url, 'phone', $orderby, $flip_order ) ); ?>"><?php esc_html_e( 'Phone', 'cfm' ); ?><?php echo cfm_sort_arrow( 'phone', $orderby, $order ); ?></a></th>
                                <th><?php esc_html_e( 'Message', 'cfm' ); ?></th>
                                <th><a href="<?php echo esc_url( cfm_sort_url( $base_url, 'submitted_at', $orderby, $flip_order ) ); ?>"><?php esc_html_e( 'Date', 'cfm' ); ?><?php echo cfm_sort_arrow( 'submitted_at', $orderby, $order ); ?></a></th>
                                <th><?php esc_html_e( 'IP Address', 'cfm' ); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ( $rows as $row ) : ?>
                                <tr>
                                    <td><?php echo esc_html( $row['id'] ); ?></td>
                                    <td><?php echo esc_html( $row['name'] ); ?></td>
                                    <td><a href="mailto:<?php echo esc_attr( $row['email'] ); ?>"><?php echo esc_html( $row['email'] ); ?></a></td>
                                    <td><?php echo esc_html( $row['phone'] ); ?></td>
                                    <td class="cfm-msg-cell">
                                        <span class="cfm-msg-short"><?php echo esc_html( wp_trim_words( $row['message'], 12, '…' ) ); ?></span>
                                        <span class="cfm-msg-full" style="display:none;"><?php echo esc_html( $row['message'] ); ?></span>
                                        <?php if ( str_word_count( $row['message'] ) > 12 ) : ?>
                                            <a href="#" class="cfm-toggle-msg"><?php esc_html_e( 'more', 'cfm' ); ?></a>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo esc_html( date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $row['submitted_at'] ) ) ); ?></td>
                                    <td><?php echo esc_html( $row['ip_address'] ); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Hidden data for CSV export -->
                <script id="cfm-csv-data" type="application/json">
                    <?php echo wp_json_encode( $rows ); ?>
                </script>
            <?php endif; ?>
        </div>
        <?php
    }

    /* ------------------------------------------------------------------ */
    /*  Settings Page                                                       */
    /* ------------------------------------------------------------------ */

    public static function page_settings() {
        if ( ! current_user_can( 'manage_options' ) ) return;
        ?>
        <div class="wrap cfm-wrap">
            <h1><?php esc_html_e( 'Contact Form Manager – Settings', 'cfm' ); ?></h1>

            <?php settings_errors( 'cfm_settings_group' ); ?>

            <form method="post" action="options.php">
                <?php settings_fields( 'cfm_settings_group' ); ?>

                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row">
                            <label for="cfm_from_email"><?php esc_html_e( 'From Email Address', 'cfm' ); ?></label>
                        </th>
                        <td>
                            <input type="email" id="cfm_from_email" name="cfm_from_email"
                                   value="<?php echo esc_attr( get_option( 'cfm_from_email', get_option( 'admin_email' ) ) ); ?>"
                                   class="regular-text" required />
                            <p class="description"><?php esc_html_e( 'Both notification emails (admin & visitor) are sent from this address.', 'cfm' ); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="cfm_from_name"><?php esc_html_e( 'From Name', 'cfm' ); ?></label>
                        </th>
                        <td>
                            <input type="text" id="cfm_from_name" name="cfm_from_name"
                                   value="<?php echo esc_attr( get_option( 'cfm_from_name', get_bloginfo( 'name' ) ) ); ?>"
                                   class="regular-text" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="cfm_admin_email"><?php esc_html_e( 'Administrator Notification Email', 'cfm' ); ?></label>
                        </th>
                        <td>
                            <input type="email" id="cfm_admin_email" name="cfm_admin_email"
                                   value="<?php echo esc_attr( get_option( 'cfm_admin_email', get_option( 'admin_email' ) ) ); ?>"
                                   class="regular-text" required />
                            <p class="description"><?php esc_html_e( 'Every new submission is forwarded to this address.', 'cfm' ); ?></p>
                        </td>
                    </tr>
                </table>

                <hr />
                <h2><?php esc_html_e( 'How to add the form to a page', 'cfm' ); ?></h2>
                <p><?php esc_html_e( 'Place the shortcode below anywhere on a page or post:', 'cfm' ); ?></p>
                <code style="font-size:1.1em;">[contact_form_manager]</code>
                <p><?php esc_html_e( 'In Elementor, drop a "Shortcode" widget onto the canvas and paste the code above.', 'cfm' ); ?></p>

                <?php submit_button( __( 'Save Settings', 'cfm' ) ); ?>
            </form>
        </div>
        <?php
    }

    /* ------------------------------------------------------------------ */
    /*  CSV Export (server-side fallback — primary export is JS-side)      */
    /* ------------------------------------------------------------------ */

    public static function export_csv() {
        check_ajax_referer( 'cfm_export_csv', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Forbidden' );

        $rows = CFM_DB::get_all();

        header( 'Content-Type: text/csv; charset=utf-8' );
        header( 'Content-Disposition: attachment; filename="cfm-submissions-' . date( 'Y-m-d' ) . '.csv"' );

        $out = fopen( 'php://output', 'w' );
        fputcsv( $out, array( 'ID', 'Name', 'Email', 'Phone', 'Message', 'Date', 'IP Address' ) );

        foreach ( $rows as $row ) {
            fputcsv( $out, array(
                $row['id'],
                $row['name'],
                $row['email'],
                $row['phone'],
                $row['message'],
                $row['submitted_at'],
                $row['ip_address'],
            ) );
        }
        fclose( $out );
        exit;
    }
}
