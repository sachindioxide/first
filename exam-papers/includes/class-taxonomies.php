<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class EP_Taxonomies {

    public static function init() {
        add_action( 'init', [ __CLASS__, 'register' ] );
    }

    public static function register() {
        // Hierarchical taxonomy: Exam Category (Bank Exams > SBI > PO, Clerk …)
        register_taxonomy( 'exam_category', 'exam_paper', [
            'labels'            => [
                'name'              => __( 'Exam Categories', 'exam-papers' ),
                'singular_name'     => __( 'Exam Category', 'exam-papers' ),
                'search_items'      => __( 'Search Categories', 'exam-papers' ),
                'all_items'         => __( 'All Categories', 'exam-papers' ),
                'parent_item'       => __( 'Parent Category', 'exam-papers' ),
                'parent_item_colon' => __( 'Parent Category:', 'exam-papers' ),
                'edit_item'         => __( 'Edit Category', 'exam-papers' ),
                'update_item'       => __( 'Update Category', 'exam-papers' ),
                'add_new_item'      => __( 'Add New Category', 'exam-papers' ),
                'new_item_name'     => __( 'New Category Name', 'exam-papers' ),
                'menu_name'         => __( 'Exam Categories', 'exam-papers' ),
            ],
            'hierarchical'      => true,
            'public'            => true,
            'show_in_rest'      => true,
            'rewrite'           => [ 'slug' => 'exam-category' ],
            'show_admin_column' => true,
        ] );

        // Flat tag taxonomy: year, pre, mains, objective, subjective, written, practical …
        register_taxonomy( 'exam_tag', 'exam_paper', [
            'labels'            => [
                'name'          => __( 'Exam Tags', 'exam-papers' ),
                'singular_name' => __( 'Exam Tag', 'exam-papers' ),
                'search_items'  => __( 'Search Tags', 'exam-papers' ),
                'all_items'     => __( 'All Tags', 'exam-papers' ),
                'edit_item'     => __( 'Edit Tag', 'exam-papers' ),
                'update_item'   => __( 'Update Tag', 'exam-papers' ),
                'add_new_item'  => __( 'Add New Tag', 'exam-papers' ),
                'new_item_name' => __( 'New Tag Name', 'exam-papers' ),
                'menu_name'     => __( 'Exam Tags', 'exam-papers' ),
            ],
            'hierarchical'      => false,
            'public'            => true,
            'show_in_rest'      => true,
            'rewrite'           => [ 'slug' => 'exam-tag' ],
            'show_admin_column' => true,
        ] );
    }
}
