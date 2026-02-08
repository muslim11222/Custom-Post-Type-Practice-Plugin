<?php
/**
 * Plugin Name: My CPT Display Plugin
 * Description: Custom Post Type তৈরি করে, সেটার পোস্ট একটি shortcode দিয়ে দেখায় (image সহ)।
 * Version: 1.1
 * Author: Your Name
 */

if (!defined('ABSPATH')) exit;

class My_CPT_Plugin {

    public function __construct() {
        add_action('init', array($this, 'register_custom_post_type'));
        add_shortcode('show_my_cpt', array($this, 'display_cpt_posts'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_styles'));
    }

    // CPT registration
    public function register_custom_post_type() {
        $labels = array(
            'name' => 'My Items',
            'singular_name' => 'My Item',
            'add_new' => 'Add New Item',
            'add_new_item' => 'Add New Item',
            'edit_item' => 'Edit Item',
            'new_item' => 'New Item',
            'all_items' => 'All Items',
            'view_item' => 'View Item',
            'search_items' => 'Search Items',
            'not_found' => 'No Items found',
            'not_found_in_trash' => 'No Items found in Trash',
            'menu_name' => 'My Items'
        );

        $args = array(
            'labels' => $labels,
            'public' => true,
            'has_archive' => true,
            'supports' => array('title', 'editor', 'thumbnail'),
            'menu_position' => 5,
            'show_in_rest' => true,
        );

        register_post_type('my_item', $args);
    }

    // Enqueue CSS for card layout
    public function enqueue_styles() {
        wp_enqueue_style('my-cpt-plugin-style', plugin_dir_url(__FILE__) . 'style.css');
    }

    // Shortcode function
    public function display_cpt_posts($atts) {
        $atts = shortcode_atts(array(
            'number' => 5
        ), $atts, 'show_my_cpt');

        $query = new WP_Query(array(
            'post_type' => 'my_item',
            'posts_per_page' => intval($atts['number']),
        ));

        if (!$query->have_posts()) return '<p>No items found.</p>';

        $output = '<div class="my-cpt-items">';
        while ($query->have_posts()) {
            $query->the_post();

            $output .= '<div class="my-cpt-item">';
            if (has_post_thumbnail()) {
                $output .= '<div class="my-cpt-image">' . get_the_post_thumbnail(get_the_ID(), 'medium') . '</div>';
            }
            $output .= '<h3>' . get_the_title() . '</h3>';
            $output .= '<div class="my-cpt-content">' . get_the_content() . '</div>';
            $output .= '</div>';
        }
        $output .= '</div>';

        wp_reset_postdata();
        return $output;
    }
}

// Initialize plugin
new My_CPT_Plugin();
