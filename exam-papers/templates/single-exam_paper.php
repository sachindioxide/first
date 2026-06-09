<?php
/**
 * Single exam_paper template.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

while ( have_posts() ) : the_post();
    $post_id   = get_the_ID();
    $ancestors = get_the_terms( $post_id, 'exam_category' );
?>

<div class="ep-wrap" style="max-width:1200px;margin:0 auto;padding:20px;">

    <div class="ep-layout" style="display:flex;gap:30px;align-items:flex-start;">

        <main class="ep-main" style="flex:1;min-width:0;">

            <!-- Breadcrumbs -->
            <nav class="ep-breadcrumbs">
                <span><a href="<?php echo esc_url( get_post_type_archive_link( 'exam_paper' ) ); ?>"><?php esc_html_e( 'All Papers', 'exam-papers' ); ?></a></span>
                <?php if ( $ancestors && ! is_wp_error( $ancestors ) ) :
                    // Show deepest category path
                    $cat = $ancestors[0];
                    $path = array_reverse( get_ancestors( $cat->term_id, 'exam_category' ) );
                    foreach ( $path as $ancestor_id ) :
                        $anc = get_term( $ancestor_id, 'exam_category' );
                    ?>
                        <span><a href="<?php echo esc_url( get_term_link( $anc ) ); ?>"><?php echo esc_html( $anc->name ); ?></a></span>
                    <?php endforeach; ?>
                    <span><a href="<?php echo esc_url( get_term_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a></span>
                <?php endif; ?>
                <span><?php the_title(); ?></span>
            </nav>

            <h1 style="margin-bottom:8px;"><?php the_title(); ?></h1>

            <?php if ( get_the_excerpt() ) : ?>
                <p class="ep-archive-desc" style="margin-bottom:16px;"><?php the_excerpt(); ?></p>
            <?php endif; ?>

            <?php the_content(); /* EP_PDF_Viewer appends the viewer here */ ?>

        </main>

        <!-- Sidebar -->
        <aside class="ep-sidebar" style="width:300px;flex-shrink:0;">
            <?php echo EP_AdSense::sidebar_ad(); ?>
            <?php if ( is_active_sidebar( 'ep-sidebar' ) ) dynamic_sidebar( 'ep-sidebar' ); ?>

            <!-- Related papers -->
            <?php
            $related_args = [
                'post_type'      => 'exam_paper',
                'posts_per_page' => 5,
                'post__not_in'   => [ $post_id ],
                'orderby'        => 'rand',
            ];
            if ( $ancestors && ! is_wp_error( $ancestors ) ) {
                $related_args['tax_query'] = [ [
                    'taxonomy' => 'exam_category',
                    'field'    => 'term_id',
                    'terms'    => wp_list_pluck( $ancestors, 'term_id' ),
                ] ];
            }
            $related = new WP_Query( $related_args );
            if ( $related->have_posts() ) :
            ?>
            <div class="ep-related-papers" style="margin-top:24px;">
                <h3 style="font-size:1rem;margin-bottom:12px;"><?php esc_html_e( 'Related Papers', 'exam-papers' ); ?></h3>
                <ul style="list-style:none;padding:0;margin:0;">
                    <?php while ( $related->have_posts() ) : $related->the_post(); ?>
                        <li style="margin-bottom:8px;font-size:.9rem;">
                            <a href="<?php the_permalink(); ?>" style="color:#1a73e8;text-decoration:none;">
                                <?php the_title(); ?>
                                <?php $ry = get_post_meta( get_the_ID(), '_ep_year', true ); if ( $ry ) echo ' <small style="color:#888;">(' . esc_html( $ry ) . ')</small>'; ?>
                            </a>
                        </li>
                    <?php endwhile; wp_reset_postdata(); ?>
                </ul>
            </div>
            <?php endif; ?>
        </aside>

    </div>

</div>

<?php endwhile; get_footer(); ?>
