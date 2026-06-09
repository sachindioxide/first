<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class EP_Post_Types {

    public static function init() {
        add_action( 'init', [ __CLASS__, 'register' ] );
    }

    public static function register() {
        $labels = [
            'name'               => __( 'Exam Papers', 'exam-papers' ),
            'singular_name'      => __( 'Exam Paper', 'exam-papers' ),
            'add_new'            => __( 'Add New Paper', 'exam-papers' ),
            'add_new_item'       => __( 'Add New Exam Paper', 'exam-papers' ),
            'edit_item'          => __( 'Edit Exam Paper', 'exam-papers' ),
            'new_item'           => __( 'New Exam Paper', 'exam-papers' ),
            'view_item'          => __( 'View Exam Paper', 'exam-papers' ),
            'search_items'       => __( 'Search Exam Papers', 'exam-papers' ),
            'not_found'          => __( 'No exam papers found', 'exam-papers' ),
            'not_found_in_trash' => __( 'No exam papers in trash', 'exam-papers' ),
            'menu_name'          => __( 'Exam Papers', 'exam-papers' ),
        ];

        register_post_type( 'exam_paper', [
            'labels'             => $labels,
            'public'             => true,
            'has_archive'        => true,
            'rewrite'            => [ 'slug' => 'exam-papers' ],
            'supports'           => [ 'title', 'thumbnail', 'excerpt' ],
            'menu_icon'          => 'dashicons-media-document',
            'show_in_rest'       => true,
            'capability_type'    => 'post',
        ] );
    }
}
