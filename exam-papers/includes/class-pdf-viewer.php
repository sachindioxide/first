<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class EP_PDF_Viewer {

    public static function init() {
        add_action( 'wp_enqueue_scripts', [ __CLASS__, 'enqueue_scripts' ] );
        add_filter( 'the_content',        [ __CLASS__, 'inject_viewer' ] );
    }

    public static function enqueue_scripts() {
        if ( ! is_singular( 'exam_paper' ) ) return;

        // PDF.js (Mozilla)
        wp_enqueue_script(
            'pdfjs',
            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js',
            [],
            '3.11.174',
            true
        );
        wp_enqueue_script(
            'pdfjs-worker',
            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js',
            [ 'pdfjs' ],
            '3.11.174',
            true
        );

        wp_enqueue_style(
            'ep-pdf-viewer',
            EP_PLUGIN_URL . 'public/css/pdf-viewer.css',
            [],
            EP_VERSION
        );
        wp_enqueue_script(
            'ep-pdf-viewer',
            EP_PLUGIN_URL . 'public/js/pdf-viewer.js',
            [ 'jquery', 'pdfjs' ],
            EP_VERSION,
            true
        );

        $post_id     = get_the_ID();
        $is_demo     = get_post_meta( $post_id, '_ep_is_demo', true );
        $pdf_url     = get_post_meta( $post_id, '_ep_pdf_url', true );
        $interval    = absint( get_option( 'ep_video_ad_interval', 60 ) );
        $is_shared   = isset( $_GET['ep_shared'] ) ? 1 : 0;
        $login_url   = EP_User_Access::get_login_url( get_permalink( $post_id ) );
        $register_url = EP_User_Access::get_register_url( get_permalink( $post_id ) );

        wp_localize_script( 'ep-pdf-viewer', 'epPdfData', [
            'pdfUrl'       => $pdf_url ? esc_url_raw( $pdf_url ) : '',
            'pdfId'        => $post_id,
            'isDemo'       => $is_demo ? 1 : 0,
            'isLoggedIn'   => is_user_logged_in() ? 1 : 0,
            'isShared'     => $is_shared,
            'adInterval'   => $interval,
            'adsEnabled'   => (int) get_option( 'ep_adsense_enabled', 0 ),
            'loginUrl'     => esc_url( $login_url ),
            'registerUrl'  => esc_url( $register_url ),
            'shareUrl'     => esc_url( add_query_arg( 'ep_shared', '1', get_permalink( $post_id ) ) ),
            'i18n'         => [
                'watchAd'       => __( 'Please watch the advertisement to continue.', 'exam-papers' ),
                'loginRequired' => __( 'Please log in or create a free account to view this paper.', 'exam-papers' ),
                'adSkipIn'      => __( 'Continue in', 'exam-papers' ),
                'seconds'       => __( 'seconds', 'exam-papers' ),
                'copyLink'      => __( 'Share link copied!', 'exam-papers' ),
            ],
        ] );
    }

    public static function inject_viewer( $content ) {
        if ( ! is_singular( 'exam_paper' ) || ! in_the_loop() || ! is_main_query() ) {
            return $content;
        }

        $post_id = get_the_ID();
        $pdf_url = get_post_meta( $post_id, '_ep_pdf_url', true );
        $is_demo = get_post_meta( $post_id, '_ep_is_demo', true );

        ob_start();

        // Top Banner Ad
        echo EP_AdSense::top_banner();

        // Paper meta info
        $year       = get_post_meta( $post_id, '_ep_year', true );
        $paper_type = get_post_meta( $post_id, '_ep_paper_type', true );
        $categories = get_the_terms( $post_id, 'exam_category' );
        $tags       = get_the_terms( $post_id, 'exam_tag' );

        echo '<div class="ep-paper-meta">';
        if ( $year )       echo '<span class="ep-meta-badge ep-year-badge">' . esc_html( $year ) . '</span>';
        if ( $paper_type ) echo '<span class="ep-meta-badge ep-type-badge">' . esc_html( ucfirst( $paper_type ) ) . '</span>';
        if ( $is_demo )    echo '<span class="ep-meta-badge ep-demo-badge">' . esc_html__( 'Free Demo', 'exam-papers' ) . '</span>';
        if ( $categories && ! is_wp_error( $categories ) ) {
            foreach ( $categories as $cat ) {
                echo '<span class="ep-meta-badge ep-cat-badge"><a href="' . esc_url( get_term_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a></span>';
            }
        }
        if ( $tags && ! is_wp_error( $tags ) ) {
            foreach ( $tags as $tag ) {
                echo '<span class="ep-meta-badge ep-tag-badge"><a href="' . esc_url( get_term_link( $tag ) ) . '">' . esc_html( $tag->name ) . '</a></span>';
            }
        }
        echo '</div>';

        // Action buttons (zoom, share)
        echo '<div class="ep-viewer-toolbar">';
        echo '<button class="ep-btn ep-btn-icon" id="ep-zoom-in"  title="' . esc_attr__( 'Zoom In', 'exam-papers' ) . '">＋</button>';
        echo '<button class="ep-btn ep-btn-icon" id="ep-zoom-out" title="' . esc_attr__( 'Zoom Out', 'exam-papers' ) . '">－</button>';
        echo '<button class="ep-btn ep-btn-icon" id="ep-share-btn" title="' . esc_attr__( 'Share', 'exam-papers' ) . '">&#128279;</button>';
        echo '<span id="ep-share-msg" style="display:none;margin-left:8px;color:green;"></span>';
        echo '</div>';

        // PDF Canvas container
        if ( $pdf_url ) {
            echo '<div id="ep-pdf-container" class="ep-pdf-container">';
            echo '<div id="ep-pdf-loading" class="ep-pdf-loading">' . esc_html__( 'Loading PDF…', 'exam-papers' ) . '</div>';
            echo '<canvas id="ep-pdf-canvas" class="ep-pdf-canvas"></canvas>';
            echo '<div class="ep-pdf-nav">';
            echo '<button class="ep-btn" id="ep-prev-page">&laquo; ' . esc_html__( 'Previous', 'exam-papers' ) . '</button>';
            echo '<span id="ep-page-info"></span>';
            echo '<button class="ep-btn" id="ep-next-page">' . esc_html__( 'Next', 'exam-papers' ) . ' &raquo;</button>';
            echo '</div>';
            echo '</div>';
        } else {
            echo '<p class="ep-no-pdf">' . esc_html__( 'No PDF attached to this paper yet.', 'exam-papers' ) . '</p>';
        }

        // Ad overlay (hidden; shown by JS)
        echo EP_AdSense::video_ad_overlay();

        // Login/register overlay
        echo '<div id="ep-auth-overlay" class="ep-ad-overlay" style="display:none;">';
        echo '<div class="ep-ad-overlay-inner ep-auth-box">';
        echo '<h2>' . esc_html__( 'Access Required', 'exam-papers' ) . '</h2>';
        echo '<p>' . esc_html__( 'Please log in or create a free account to view this question paper.', 'exam-papers' ) . '</p>';
        echo '<a href="' . esc_url( EP_User_Access::get_login_url( get_permalink( $post_id ) ) ) . '" class="ep-btn ep-btn-primary">' . esc_html__( 'Log In', 'exam-papers' ) . '</a>';
        echo '&nbsp;<a href="' . esc_url( EP_User_Access::get_register_url( get_permalink( $post_id ) ) ) . '" class="ep-btn">' . esc_html__( 'Register Free', 'exam-papers' ) . '</a>';
        echo '</div>';
        echo '</div>';

        // Bottom Banner Ad
        echo EP_AdSense::bottom_banner();

        $viewer = ob_get_clean();

        return $content . $viewer;
    }
}
