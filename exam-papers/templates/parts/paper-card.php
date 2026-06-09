<?php
/**
 * Template part: single paper card for grids.
 * Expects: current WP_Query loop post.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$post_id    = get_the_ID();
$is_demo    = get_post_meta( $post_id, '_ep_is_demo',    true );
$year       = get_post_meta( $post_id, '_ep_year',       true );
$paper_type = get_post_meta( $post_id, '_ep_paper_type', true );
$categories = get_the_terms( $post_id, 'exam_category' );
?>
<a class="ep-paper-card" href="<?php the_permalink(); ?>">
    <div class="ep-card-thumb">
        <?php if ( has_post_thumbnail() ) : ?>
            <?php the_post_thumbnail( 'medium', [ 'alt' => get_the_title() ] ); ?>
        <?php else : ?>
            <div class="ep-thumb-placeholder">&#128196;</div>
        <?php endif; ?>
    </div>
    <div class="ep-card-body">
        <h3 class="ep-card-title"><?php the_title(); ?></h3>

        <?php if ( $categories && ! is_wp_error( $categories ) ) : ?>
            <div class="ep-card-year">
                <?php echo esc_html( $categories[0]->name ); ?>
                <?php if ( count( $categories ) > 1 ) echo ' +' . ( count( $categories ) - 1 ); ?>
            </div>
        <?php endif; ?>

        <div class="ep-card-tags">
            <?php if ( $year ) : ?>
                <span class="ep-meta-badge ep-year-badge"><?php echo esc_html( $year ); ?></span>
            <?php endif; ?>
            <?php if ( $paper_type ) : ?>
                <span class="ep-meta-badge ep-type-badge"><?php echo esc_html( ucfirst( $paper_type ) ); ?></span>
            <?php endif; ?>
            <?php if ( $is_demo ) : ?>
                <span class="ep-meta-badge ep-demo-badge"><?php esc_html_e( 'Free', 'exam-papers' ); ?></span>
            <?php else : ?>
                <span class="ep-meta-badge" style="background:#e8f0fe;color:#1a73e8;"><?php esc_html_e( 'Members', 'exam-papers' ); ?></span>
            <?php endif; ?>
        </div>
    </div>
</a>
