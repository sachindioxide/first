<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class EP_Frontend {

    public static function init() {
        add_action( 'wp_enqueue_scripts',    [ __CLASS__, 'enqueue' ] );
        add_filter( 'template_include',      [ __CLASS__, 'load_templates' ] );
        add_filter( 'pre_get_posts',         [ __CLASS__, 'archive_query' ] );
        add_shortcode( 'exam_papers',        [ __CLASS__, 'shortcode_archive' ] );
        add_shortcode( 'exam_categories',    [ __CLASS__, 'shortcode_categories' ] );
        add_action( 'wp_footer',             [ __CLASS__, 'footer_scripts' ] );
    }

    public static function enqueue() {
        wp_enqueue_style(
            'ep-styles',
            EP_PLUGIN_URL . 'public/css/exam-papers.css',
            [],
            EP_VERSION
        );
        wp_enqueue_script(
            'ep-scripts',
            EP_PLUGIN_URL . 'public/js/exam-papers.js',
            [ 'jquery' ],
            EP_VERSION,
            true
        );
    }

    public static function load_templates() {
        if ( is_singular( 'exam_paper' ) ) {
            $tpl = EP_PLUGIN_DIR . 'templates/single-exam_paper.php';
            if ( file_exists( $tpl ) ) return $tpl;
        }

        if ( is_post_type_archive( 'exam_paper' ) ) {
            $tpl = EP_PLUGIN_DIR . 'templates/archive-exam_paper.php';
            if ( file_exists( $tpl ) ) return $tpl;
        }

        if ( is_tax( 'exam_category' ) || is_tax( 'exam_tag' ) ) {
            $tpl = EP_PLUGIN_DIR . 'templates/taxonomy-exam_category.php';
            if ( file_exists( $tpl ) ) return $tpl;
        }

        return $template ?? get_template_directory() . '/index.php';
    }

    public static function archive_query( $query ) {
        if ( is_admin() ) return;
        if ( $query->is_main_query() && ( $query->is_post_type_archive( 'exam_paper' ) || $query->is_tax( [ 'exam_category', 'exam_tag' ] ) ) ) {
            $per_page = absint( get_option( 'ep_papers_per_page', 12 ) );
            $query->set( 'posts_per_page', $per_page );
            // Default order: newest exam year first
            $query->set( 'meta_key', '_ep_year' );
            $query->set( 'orderby', 'meta_value_num' );
            $query->set( 'order', 'DESC' );
        }
    }

    // ── Shortcodes ─────────────────────────────────────────────────────────────

    public static function shortcode_archive( $atts ) {
        $atts = shortcode_atts( [
            'category' => '',
            'tag'      => '',
            'per_page' => get_option( 'ep_papers_per_page', 12 ),
            'orderby'  => 'meta_value_num',
            'order'    => 'DESC',
        ], $atts, 'exam_papers' );

        $args = [
            'post_type'      => 'exam_paper',
            'posts_per_page' => absint( $atts['per_page'] ),
            'meta_key'       => '_ep_year',
            'orderby'        => sanitize_key( $atts['orderby'] ),
            'order'          => in_array( strtoupper( $atts['order'] ), [ 'ASC', 'DESC' ] ) ? strtoupper( $atts['order'] ) : 'DESC',
        ];

        if ( $atts['category'] ) {
            $args['tax_query'][] = [
                'taxonomy' => 'exam_category',
                'field'    => is_numeric( $atts['category'] ) ? 'term_id' : 'slug',
                'terms'    => $atts['category'],
            ];
        }
        if ( $atts['tag'] ) {
            $args['tax_query'][] = [
                'taxonomy' => 'exam_tag',
                'field'    => is_numeric( $atts['tag'] ) ? 'term_id' : 'slug',
                'terms'    => $atts['tag'],
            ];
        }

        $query = new WP_Query( $args );
        ob_start();
        if ( $query->have_posts() ) {
            echo '<div class="ep-papers-grid">';
            while ( $query->have_posts() ) {
                $query->the_post();
                include EP_PLUGIN_DIR . 'templates/parts/paper-card.php';
            }
            echo '</div>';
            wp_reset_postdata();
        } else {
            echo '<p>' . esc_html__( 'No exam papers found.', 'exam-papers' ) . '</p>';
        }
        return ob_get_clean();
    }

    public static function shortcode_categories( $atts ) {
        $atts = shortcode_atts( [
            'parent' => 0,
            'depth'  => 3,
        ], $atts, 'exam_categories' );

        $terms = get_terms( [
            'taxonomy'   => 'exam_category',
            'hide_empty' => false,
            'parent'     => absint( $atts['parent'] ),
        ] );

        if ( empty( $terms ) || is_wp_error( $terms ) ) {
            return '<p>' . esc_html__( 'No exam categories found.', 'exam-papers' ) . '</p>';
        }

        ob_start();
        echo '<div class="ep-category-grid">';
        foreach ( $terms as $term ) {
            $count = $term->count;
            echo '<a class="ep-category-card" href="' . esc_url( get_term_link( $term ) ) . '">';
            echo '<span class="ep-cat-name">' . esc_html( $term->name ) . '</span>';
            echo '<span class="ep-cat-count">' . sprintf( _n( '%d paper', '%d papers', $count, 'exam-papers' ), $count ) . '</span>';
            echo '</a>';
        }
        echo '</div>';
        return ob_get_clean();
    }

    public static function footer_scripts() {
        // Prevent right-click and keyboard download shortcuts globally on exam pages
        if ( is_singular( 'exam_paper' ) || is_post_type_archive( 'exam_paper' ) || is_tax( 'exam_category' ) || is_tax( 'exam_tag' ) ) :
            ?>
            <script>
            (function(){
                // Disable right-click
                document.addEventListener('contextmenu', function(e){
                    if (e.target.closest('#ep-pdf-container, .ep-pdf-canvas')) {
                        e.preventDefault();
                    }
                });
                // Disable Ctrl+S / Cmd+S (save/download)
                document.addEventListener('keydown', function(e){
                    var key = e.key || e.keyCode;
                    if ((e.ctrlKey || e.metaKey) && (key === 's' || key === 83 || key === 'p' || key === 80)) {
                        e.preventDefault();
                    }
                });
            })();
            </script>
            <?php
        endif;
    }
}
