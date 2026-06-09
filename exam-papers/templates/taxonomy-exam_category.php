<?php
/**
 * Taxonomy archive: exam_category and exam_tag.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

$term     = get_queried_object();
$taxonomy = $term->taxonomy;
$ancestors = array_reverse( get_ancestors( $term->term_id, $taxonomy ) );
?>

<div class="ep-wrap" style="max-width:1200px;margin:0 auto;padding:20px;">

    <?php echo EP_AdSense::top_banner(); ?>

    <div class="ep-layout" style="display:flex;gap:30px;align-items:flex-start;">

        <main class="ep-main" style="flex:1;min-width:0;">

            <!-- Breadcrumbs -->
            <nav class="ep-breadcrumbs">
                <span><a href="<?php echo esc_url( get_post_type_archive_link( 'exam_paper' ) ); ?>"><?php esc_html_e( 'All Papers', 'exam-papers' ); ?></a></span>
                <?php foreach ( $ancestors as $ancestor_id ) :
                    $ancestor = get_term( $ancestor_id, $taxonomy ); ?>
                    <span><a href="<?php echo esc_url( get_term_link( $ancestor ) ); ?>"><?php echo esc_html( $ancestor->name ); ?></a></span>
                <?php endforeach; ?>
                <span><?php echo esc_html( $term->name ); ?></span>
            </nav>

            <div class="ep-archive-header">
                <h1><?php echo esc_html( $term->name ); ?></h1>
                <?php if ( $term->description ) : ?>
                    <p class="ep-archive-desc"><?php echo esc_html( $term->description ); ?></p>
                <?php endif; ?>
            </div>

            <!-- Sub-categories -->
            <?php
            $children = get_terms( [ 'taxonomy' => $taxonomy, 'parent' => $term->term_id, 'hide_empty' => true ] );
            if ( $children && ! is_wp_error( $children ) ) :
            ?>
            <h2 style="font-size:1.1rem;margin-bottom:10px;"><?php esc_html_e( 'Sub-categories', 'exam-papers' ); ?></h2>
            <div class="ep-category-grid" style="margin-bottom:30px;">
                <?php foreach ( $children as $child ) : ?>
                    <a class="ep-category-card ep-visible" href="<?php echo esc_url( get_term_link( $child ) ); ?>">
                        <span class="ep-cat-name"><?php echo esc_html( $child->name ); ?></span>
                        <span class="ep-cat-count"><?php printf( _n( '%d paper', '%d papers', $child->count, 'exam-papers' ), $child->count ); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Papers in this category -->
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
                <p><?php esc_html_e( 'No papers in this category yet.', 'exam-papers' ); ?></p>
            <?php endif; ?>

        </main>

        <!-- Sidebar -->
        <aside class="ep-sidebar" style="width:300px;flex-shrink:0;">
            <?php echo EP_AdSense::sidebar_ad(); ?>
            <?php if ( is_active_sidebar( 'ep-sidebar' ) ) dynamic_sidebar( 'ep-sidebar' ); ?>
        </aside>

    </div>

    <?php echo EP_AdSense::bottom_banner(); ?>

</div>

<?php get_footer(); ?>
