<?php
/**
 * Plugin Name: Post Like Dislike
 * Description: Simple Like & Dislike system using AJAX
 * Version: 1.0
 */

if ( ! defined('ABSPATH') ) exit;

require_once dirname(__FILE__) . '/admin/db.php';
require_once dirname(__FILE__) . '/public/buttons.php';
register_activation_hook(__FILE__, 'pld_create_table');

function pld_enqueue_scripts() {
    wp_enqueue_script(
        'pld-like-dislike',
        plugin_dir_url(__FILE__) . 'simple-ajax.js',
        [],
        null,
        true
    );
    wp_localize_script('pld-like-dislike', 'pld_ajax', [
        'ajax_url' => admin_url('admin-ajax.php')
    ]);
}
add_action('wp_enqueue_scripts', 'pld_enqueue_scripts');


// login and non login
add_action('wp_ajax_pld_like_post', 'pld_like_post');
add_action('wp_ajax_nopriv_pld_like_post', 'pld_like_post');


function pld_like_post() {
global $wpdb;

$table_name = $wpdb->prefix . 'like_dislike';

$wpdb->insert(
    $table_name,
    array(
        'post_id'  => 1,
        'likes' => 2,
        'dislikes'   => 3
    ),
    array(
        '%s',
        '%s',
        '%d'
    )
);

}




