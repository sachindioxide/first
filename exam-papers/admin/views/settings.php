<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap">
    <h1><?php esc_html_e( 'Exam Papers – Settings', 'exam-papers' ); ?></h1>

    <?php if ( isset( $_GET['settings-updated'] ) ) : ?>
        <div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'exam-papers' ); ?></p></div>
    <?php endif; ?>

    <form method="post" action="options.php">
        <?php settings_fields( 'ep_settings_group' ); ?>

        <!-- ── AdSense ───────────────────────────────────────────────────── -->
        <h2 class="title"><?php esc_html_e( 'Google AdSense', 'exam-papers' ); ?></h2>
        <table class="form-table">
            <tr>
                <th><?php esc_html_e( 'Enable AdSense Ads', 'exam-papers' ); ?></th>
                <td>
                    <label>
                        <input type="checkbox" name="ep_adsense_enabled" value="1"
                            <?php checked( get_option( 'ep_adsense_enabled', 0 ), 1 ); ?>>
                        <?php esc_html_e( 'Activate all ad placements', 'exam-papers' ); ?>
                    </label>
                </td>
            </tr>
            <tr>
                <th><label for="ep_adsense_publisher_id"><?php esc_html_e( 'Publisher ID', 'exam-papers' ); ?></label></th>
                <td>
                    <input type="text" id="ep_adsense_publisher_id" name="ep_adsense_publisher_id"
                        value="<?php echo esc_attr( get_option( 'ep_adsense_publisher_id' ) ); ?>"
                        placeholder="ca-pub-XXXXXXXXXXXXXXXXX" class="regular-text">
                    <p class="description"><?php esc_html_e( 'Enter your AdSense publisher ID (ca-pub-…). All ad units below will use this ID.', 'exam-papers' ); ?></p>
                </td>
            </tr>
            <tr>
                <th><label for="ep_adsense_banner_top"><?php esc_html_e( 'Top Banner Ad Slot', 'exam-papers' ); ?></label></th>
                <td>
                    <input type="text" id="ep_adsense_banner_top" name="ep_adsense_banner_top"
                        value="<?php echo esc_attr( get_option( 'ep_adsense_banner_top' ) ); ?>"
                        placeholder="1234567890" class="regular-text">
                    <p class="description"><?php esc_html_e( 'Ad slot ID for the horizontal banner displayed at the top of pages.', 'exam-papers' ); ?></p>
                </td>
            </tr>
            <tr>
                <th><label for="ep_adsense_banner_bottom"><?php esc_html_e( 'Bottom Banner Ad Slot', 'exam-papers' ); ?></label></th>
                <td>
                    <input type="text" id="ep_adsense_banner_bottom" name="ep_adsense_banner_bottom"
                        value="<?php echo esc_attr( get_option( 'ep_adsense_banner_bottom' ) ); ?>"
                        placeholder="1234567890" class="regular-text">
                    <p class="description"><?php esc_html_e( 'Ad slot ID for the horizontal banner displayed at the bottom of pages.', 'exam-papers' ); ?></p>
                </td>
            </tr>
            <tr>
                <th><label for="ep_adsense_sidebar"><?php esc_html_e( 'Sidebar Banner Ad Slot', 'exam-papers' ); ?></label></th>
                <td>
                    <input type="text" id="ep_adsense_sidebar" name="ep_adsense_sidebar"
                        value="<?php echo esc_attr( get_option( 'ep_adsense_sidebar' ) ); ?>"
                        placeholder="1234567890" class="regular-text">
                    <p class="description"><?php esc_html_e( 'Ad slot ID for sidebar banner ads.', 'exam-papers' ); ?></p>
                </td>
            </tr>
            <tr>
                <th><label for="ep_adsense_video_slot"><?php esc_html_e( 'Video / Interstitial Ad Slot', 'exam-papers' ); ?></label></th>
                <td>
                    <input type="text" id="ep_adsense_video_slot" name="ep_adsense_video_slot"
                        value="<?php echo esc_attr( get_option( 'ep_adsense_video_slot' ) ); ?>"
                        placeholder="1234567890" class="regular-text">
                    <p class="description"><?php esc_html_e( 'Ad slot ID shown as a video/interstitial overlay before PDF opens.', 'exam-papers' ); ?></p>
                </td>
            </tr>
            <tr>
                <th><label for="ep_video_ad_interval"><?php esc_html_e( 'Video Ad Re-show Interval (seconds)', 'exam-papers' ); ?></label></th>
                <td>
                    <input type="number" id="ep_video_ad_interval" name="ep_video_ad_interval"
                        value="<?php echo absint( get_option( 'ep_video_ad_interval', 60 ) ); ?>"
                        min="10" max="3600" class="small-text">
                    <p class="description"><?php esc_html_e( 'After this many seconds of reading, the user is shown the video ad again to continue. Default: 60.', 'exam-papers' ); ?></p>
                </td>
            </tr>
        </table>

        <!-- ── Access / Pages ────────────────────────────────────────────── -->
        <h2 class="title"><?php esc_html_e( 'Access Control', 'exam-papers' ); ?></h2>
        <table class="form-table">
            <tr>
                <th><label for="ep_login_page_id"><?php esc_html_e( 'Login Page', 'exam-papers' ); ?></label></th>
                <td>
                    <?php
                    wp_dropdown_pages( [
                        'name'              => 'ep_login_page_id',
                        'id'                => 'ep_login_page_id',
                        'selected'          => get_option( 'ep_login_page_id', 0 ),
                        'show_option_none'  => __( '— Use default WordPress login —', 'exam-papers' ),
                        'option_none_value' => 0,
                    ] );
                    ?>
                </td>
            </tr>
            <tr>
                <th><label for="ep_register_page_id"><?php esc_html_e( 'Register Page', 'exam-papers' ); ?></label></th>
                <td>
                    <?php
                    wp_dropdown_pages( [
                        'name'              => 'ep_register_page_id',
                        'id'                => 'ep_register_page_id',
                        'selected'          => get_option( 'ep_register_page_id', 0 ),
                        'show_option_none'  => __( '— Use default WordPress register —', 'exam-papers' ),
                        'option_none_value' => 0,
                    ] );
                    ?>
                </td>
            </tr>
            <tr>
                <th><label for="ep_papers_per_page"><?php esc_html_e( 'Papers Per Page (Archive)', 'exam-papers' ); ?></label></th>
                <td>
                    <input type="number" id="ep_papers_per_page" name="ep_papers_per_page"
                        value="<?php echo absint( get_option( 'ep_papers_per_page', 12 ) ); ?>"
                        min="1" max="100" class="small-text">
                </td>
            </tr>
        </table>

        <?php submit_button(); ?>
    </form>
</div>
