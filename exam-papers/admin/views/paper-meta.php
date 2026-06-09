<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<style>
.ep-meta-table { width:100%; border-collapse:collapse; }
.ep-meta-table th { width:180px; text-align:left; padding:8px 4px; font-weight:600; vertical-align:top; }
.ep-meta-table td { padding:6px 4px; }
.ep-meta-table input[type=text],
.ep-meta-table select { width:100%; max-width:400px; }
#ep_pdf_preview { margin-top:6px; font-style:italic; color:#555; }
</style>

<table class="ep-meta-table">
    <tr>
        <th><label for="ep_pdf_url"><?php esc_html_e( 'PDF File', 'exam-papers' ); ?></label></th>
        <td>
            <input type="hidden" name="ep_pdf_id"  id="ep_pdf_id"  value="<?php echo esc_attr( $pdf_id ); ?>">
            <input type="text"   name="ep_pdf_url" id="ep_pdf_url" value="<?php echo esc_url( $pdf_url ); ?>" readonly>
            <button type="button" class="button" id="ep_upload_pdf_btn">
                <?php esc_html_e( 'Upload / Select PDF', 'exam-papers' ); ?>
            </button>
            <?php if ( $pdf_url ) : ?>
                <p id="ep_pdf_preview"><a href="<?php echo esc_url( $pdf_url ); ?>" target="_blank"><?php esc_html_e( 'View current PDF', 'exam-papers' ); ?></a></p>
            <?php endif; ?>
        </td>
    </tr>
    <tr>
        <th><label for="ep_year"><?php esc_html_e( 'Exam Year', 'exam-papers' ); ?></label></th>
        <td><input type="text" name="ep_year" id="ep_year" value="<?php echo esc_attr( $year ); ?>" placeholder="e.g. 2023"></td>
    </tr>
    <tr>
        <th><label for="ep_paper_type"><?php esc_html_e( 'Paper Type', 'exam-papers' ); ?></label></th>
        <td>
            <select name="ep_paper_type" id="ep_paper_type">
                <?php
                $types = [ '' => '— Select —', 'pre' => 'Pre / Prelims', 'mains' => 'Mains', 'objective' => 'Objective', 'subjective' => 'Subjective', 'written' => 'Written', 'practical' => 'Practical', 'interview' => 'Interview' ];
                foreach ( $types as $val => $label ) {
                    printf(
                        '<option value="%s"%s>%s</option>',
                        esc_attr( $val ),
                        selected( $paper_type, $val, false ),
                        esc_html( $label )
                    );
                }
                ?>
            </select>
        </td>
    </tr>
    <tr>
        <th><?php esc_html_e( 'Demo (Free Access)', 'exam-papers' ); ?></th>
        <td>
            <label>
                <input type="checkbox" name="ep_is_demo" value="1" <?php checked( $is_demo, '1' ); ?>>
                <?php esc_html_e( 'Make this paper freely accessible (no login required)', 'exam-papers' ); ?>
            </label>
        </td>
    </tr>
</table>

<script>
jQuery(function($){
    var frame;
    $('#ep_upload_pdf_btn').on('click', function(e){
        e.preventDefault();
        if ( frame ) { frame.open(); return; }
        frame = wp.media({
            title: '<?php echo esc_js( __( 'Select PDF', 'exam-papers' ) ); ?>',
            button: { text: '<?php echo esc_js( __( 'Use this PDF', 'exam-papers' ) ); ?>' },
            library: { type: 'application/pdf' },
            multiple: false
        });
        frame.on('select', function(){
            var attachment = frame.state().get('selection').first().toJSON();
            $('#ep_pdf_id').val( attachment.id );
            $('#ep_pdf_url').val( attachment.url );
            $('#ep_pdf_preview').html('<a href="' + attachment.url + '" target="_blank"><?php echo esc_js( __( 'View current PDF', 'exam-papers' ) ); ?></a>');
        });
        frame.open();
    });
});
</script>
