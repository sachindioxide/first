<?php
/**
 * Archive template for exam_paper CPT.
 * Falls back to active theme's header/footer.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>

<div class="ep-wrap" style="max-width:1200px;margin:0 auto;padding:20px;">

    <?php echo EP_AdSense::top_banner(); ?>

    <div class="ep-layout" style="display:flex;gap:30px;align-items:flex-start;">

        <!-- Main content -->
        <main class="ep-main" style="flex:1;min-width:0;">

            <div class="ep-archive-header">
                <h1><?php post_type_archive_title(); ?></h1>
                <p class="ep-archive-desc">
                    <?php esc_html_e( 'Browse unsolved question papers by exam. Sign in for full access.', 'exam-papers' ); ?>
                </p>
            </div>

            <!-- Category quick-nav -->
            <?php
            $top_cats = get_terms( [ 'taxonomy' => 'exam_category', 'parent' => 0, 'hide_empty' => true ] );
            if ( $top_cats && ! is_wp_error( $top_cats ) ) :
            ?>
            <div class="ep-category-grid" style="margin-bottom:30px;">
                <?php foreach ( $top_cats as $cat ) : ?>
                    <a class="ep-category-card ep-visible" href="<?php echo esc_url( get_term_link( $cat ) ); ?>">
                        <span class="ep-cat-name"><?php echo esc_html( $cat->name ); ?></span>
                        <span class="ep-cat-count"><?php printf( _n( '%d paper', '%d papers', $cat->count, 'exam-papers' ), $cat->count ); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if ( have_posts() ) : ?>
                <div class="ep-papers-grid">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <?php include EP_PLUGIN_DIR . 'templates/parts/paper-card.php'; ?>
                    <?php endwhile; ?>
                </div>

                <div class="ep-pagination" style="margin:30px 0;text-align:center;">
                    <?php the_posts_pagination( [
                        'mid_size'  => 2,
                        'prev_text' => __( '&laquo; Previous', 'exam-papers' ),
                        'next_text' => __( 'Next &raquo;', 'exam-papers' ),
                    ] ); ?>
                </div>
            <?php else : ?>
                <p><?php esc_html_e( 'No exam papers found.', 'exam-papers' ); ?></p>
            <?php endif; ?>

        </main>

        <!-- Sidebar -->
        <aside class="ep-sidebar" style="width:300px;flex-shrink:0;">
            <?php echo EP_AdSense::sidebar_ad(); ?>
            <?php if ( is_active_sidebar( 'ep-sidebar' ) ) dynamic_sidebar( 'ep-sidebar' ); ?>
        </aside>

    </div><!-- .ep-layout -->

    <?php echo EP_AdSense::bottom_banner(); ?>

</div><!-- .ep-wrap -->

<?php get_footer(); ?>
