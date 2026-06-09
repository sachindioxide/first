<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class EP_AdSense {

    private static $pub_id  = '';
    private static $enabled = false;

    public static function init() {
        self::$pub_id  = get_option( 'ep_adsense_publisher_id', '' );
        self::$enabled = (bool) get_option( 'ep_adsense_enabled', 0 );

        if ( self::$enabled && self::$pub_id ) {
            add_action( 'wp_head', [ __CLASS__, 'inject_adsense_script' ] );
        }

        // Register widget for sidebar ads
        add_action( 'widgets_init', [ __CLASS__, 'register_widgets' ] );
    }

    public static function inject_adsense_script() {
        $pub = esc_attr( self::$pub_id );
        echo '<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . $pub . '" crossorigin="anonymous"></script>' . "\n";
    }

    /**
     * Render a standard display ad unit.
     *
     * @param string $slot_option  option name holding the slot ID
     * @param string $format       responsive | horizontal | rectangle
     */
    public static function render_ad( $slot_option, $format = 'auto', $wrapper_class = '' ) {
        if ( ! self::$enabled || ! self::$pub_id ) return '';
        $slot = get_option( $slot_option, '' );
        if ( ! $slot ) return '';

        $pub  = esc_attr( self::$pub_id );
        $slot = esc_attr( $slot );

        $html  = $wrapper_class ? '<div class="ep-ad-wrapper ' . esc_attr( $wrapper_class ) . '">' : '<div class="ep-ad-wrapper">';
        $html .= '<ins class="adsbygoogle"
                    style="display:block"
                    data-ad-client="' . $pub . '"
                    data-ad-slot="' . $slot . '"
                    data-ad-format="' . esc_attr( $format ) . '"
                    data-full-width-responsive="true"></ins>
                  <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>';
        $html .= '</div>';
        return $html;
    }

    public static function top_banner() {
        return self::render_ad( 'ep_adsense_banner_top', 'horizontal', 'ep-ad-top-banner' );
    }

    public static function bottom_banner() {
        return self::render_ad( 'ep_adsense_banner_bottom', 'horizontal', 'ep-ad-bottom-banner' );
    }

    public static function sidebar_ad() {
        return self::render_ad( 'ep_adsense_sidebar', 'rectangle', 'ep-ad-sidebar' );
    }

    /**
     * Return the overlay HTML for the video / interstitial ad.
     * JavaScript controls visibility; this just provides the markup.
     */
    public static function video_ad_overlay() {
        if ( ! self::$enabled || ! self::$pub_id ) {
            // Still return the overlay shell so JS can handle the countdown
            return self::overlay_shell( '' );
        }
        $slot = get_option( 'ep_adsense_video_slot', '' );
        if ( ! $slot ) return self::overlay_shell( '' );

        $pub  = esc_attr( self::$pub_id );
        $slot = esc_attr( $slot );

        $ad = '<ins class="adsbygoogle ep-video-ad-ins"
                    style="display:block"
                    data-ad-client="' . $pub . '"
                    data-ad-slot="' . $slot . '"
                    data-ad-format="video"
                    data-full-width-responsive="true"></ins>
               <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>';

        return self::overlay_shell( $ad );
    }

    private static function overlay_shell( $ad_markup ) {
        $interval = absint( get_option( 'ep_video_ad_interval', 60 ) );
        ob_start();
        ?>
        <div id="ep-ad-overlay" class="ep-ad-overlay" style="display:none;"
             data-interval="<?php echo $interval; ?>">
            <div class="ep-ad-overlay-inner">
                <div class="ep-ad-overlay-header">
                    <span><?php esc_html_e( 'Advertisement', 'exam-papers' ); ?></span>
                    <span id="ep-ad-countdown" class="ep-ad-countdown"></span>
                </div>
                <div class="ep-ad-content">
                    <?php echo $ad_markup; // already escaped above ?>
                    <?php if ( ! $ad_markup ) : ?>
                        <!-- Ad placeholder when no slot configured -->
                        <div class="ep-ad-placeholder">
                            <p><?php esc_html_e( 'Advertisement', 'exam-papers' ); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="ep-ad-overlay-footer">
                    <button id="ep-ad-skip-btn" class="ep-btn ep-btn-primary" disabled>
                        <?php esc_html_e( 'Continue to PDF', 'exam-papers' ); ?>
                        &nbsp;<span id="ep-ad-skip-counter"></span>
                    </button>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    // Register a sidebar widget that outputs an ad unit
    public static function register_widgets() {
        register_widget( 'EP_AdSense_Widget' );
    }
}

// ── Sidebar Widget ─────────────────────────────────────────────────────────────
class EP_AdSense_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'ep_adsense_widget',
            __( 'Exam Papers – AdSense Ad', 'exam-papers' ),
            [ 'description' => __( 'Displays the configured AdSense sidebar ad unit.', 'exam-papers' ) ]
        );
    }

    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        if ( ! empty( $instance['title'] ) ) {
            echo $args['before_title'] . esc_html( $instance['title'] ) . $args['after_title'];
        }
        echo EP_AdSense::sidebar_ad();
        echo $args['after_widget'];
    }

    public function form( $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : '';
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'exam-papers' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"
                   name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text"
                   value="<?php echo esc_attr( $title ); ?>">
        </p>
        <?php
    }

    public function update( $new_instance, $old_instance ) {
        return [ 'title' => sanitize_text_field( $new_instance['title'] ) ];
    }
}
