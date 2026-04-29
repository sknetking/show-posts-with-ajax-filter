<?php
/*
Plugin Name: SK Post Likes
Description: Instagram style AJAX like button for posts.
Version: 1.0
Author: SK NETKING
*/

if ( ! defined( 'ABSPATH' ) ) exit;

/*
|--------------------------------------------------------------------------
| Enqueue Assets
|--------------------------------------------------------------------------
*/

function skpl_enqueue_assets() {

    wp_enqueue_style(
        'skpl-style',
        plugin_dir_url(__FILE__) . 'assets/css/style.css',
        array(),
        '1.0'
    );

    wp_enqueue_script(
        'skpl-script',
        plugin_dir_url(__FILE__) . 'assets/js/script.js',
        array('jquery'),
        '1.0',
        true
    );

    wp_localize_script( 'skpl-script', 'skpl_obj', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('skpl_nonce'),
        'logged_in' => is_user_logged_in(),
    ));
}

add_action( 'wp_enqueue_scripts', 'skpl_enqueue_assets' );


/*
|--------------------------------------------------------------------------
| Get Like HTML
|--------------------------------------------------------------------------
*/

function skpl_get_like_button( $post_id ) {

    $user_id = get_current_user_id();

    $liked_users = get_post_meta( $post_id, '_skpl_liked_users', true );

    if ( ! is_array( $liked_users ) ) {
        $liked_users = array();
    }

    $liked = in_array( $user_id, $liked_users );

    $count = count( $liked_users );

    ob_start();

    include plugin_dir_path(__FILE__) . 'templates/like-button.php';

    return ob_get_clean();
}


/*
|--------------------------------------------------------------------------
| Shortcode
|--------------------------------------------------------------------------
*/

function skpl_like_shortcode() {

    if ( ! is_singular('post') ) {
        return '';
    }

    global $post;

    return skpl_get_like_button( $post->ID );
}

add_shortcode( 'sk_post_like', 'skpl_like_shortcode' );


/*
|--------------------------------------------------------------------------
| Auto Add Below Content
|--------------------------------------------------------------------------
*/

function skpl_add_like_to_content( $content ) {

    if ( is_single() && is_main_query() ) {

        global $post;

        $content .= skpl_get_like_button( $post->ID );
    }

    return $content;
}

add_filter( 'the_content', 'skpl_add_like_to_content' );


/*
|--------------------------------------------------------------------------
| AJAX Like Handler
|--------------------------------------------------------------------------
*/

function skpl_toggle_like() {

    check_ajax_referer( 'skpl_nonce', 'nonce' );

    if ( ! is_user_logged_in() ) {

        wp_send_json(array(
            'status' => 'error',
            'message' => 'Login required'
        ));
    }

    $post_id = intval( $_POST['post_id'] );
    $user_id = get_current_user_id();

    $liked_users = get_post_meta( $post_id, '_skpl_liked_users', true );

    if ( ! is_array( $liked_users ) ) {
        $liked_users = array();
    }

    if ( in_array( $user_id, $liked_users ) ) {

        $liked_users = array_diff( $liked_users, array( $user_id ) );

        $liked = false;

    } else {

        $liked_users[] = $user_id;

        $liked = true;
    }

    update_post_meta( $post_id, '_skpl_liked_users', $liked_users );

    wp_send_json(array(
        'status' => 'success',
        'liked'  => $liked,
        'count'  => count( $liked_users ),
    ));
}

add_action( 'wp_ajax_skpl_toggle_like', 'skpl_toggle_like' );


/*
|--------------------------------------------------------------------------
| Admin Post Column
|--------------------------------------------------------------------------
*/

function skpl_add_like_column( $columns ) {

    $columns['skpl_likes'] = 'Post Likes';

    return $columns;
}

add_filter( 'manage_posts_columns', 'skpl_add_like_column' );


function skpl_show_like_column( $column, $post_id ) {

    if ( $column === 'skpl_likes' ) {

        $liked_users = get_post_meta( $post_id, '_skpl_liked_users', true );

        if ( ! is_array( $liked_users ) ) {
            $liked_users = array();
        }

        echo count( $liked_users );
    }
}

add_action( 'manage_posts_custom_column', 'skpl_show_like_column', 10, 2 );
