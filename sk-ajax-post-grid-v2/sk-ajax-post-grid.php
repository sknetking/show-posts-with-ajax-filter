<?php
/*
Plugin Name: SK AJAX Post Grid
Description: AJAX post grid with category/tag filters and load more button.
Version: 1.1
Author: SK NETKING
*/

if ( ! defined( 'ABSPATH' ) ) exit;

class SK_Ajax_Post_Grid {

    public function __construct() {

        add_shortcode( 'sk_post_grid', array( $this, 'render_shortcode' ) );

        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );

        add_action( 'wp_ajax_sk_load_posts', array( $this, 'ajax_load_posts' ) );
        add_action( 'wp_ajax_nopriv_sk_load_posts', array( $this, 'ajax_load_posts' ) );
    }

    public function enqueue_assets() {

        wp_enqueue_style(
            'sk-post-grid-style',
            plugin_dir_url( __FILE__ ) . 'assets/css/style.css',
            array(),
            '1.1'
        );

        wp_enqueue_script(
            'sk-post-grid-script',
            plugin_dir_url( __FILE__ ) . 'assets/js/script.js',
            array('jquery'),
            '1.1',
            true
        );

        wp_localize_script( 'sk-post-grid-script', 'sk_ajax_obj', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'sk_post_grid_nonce' ),
        ));
    }

    public function render_shortcode() {

        ob_start();

        $categories = get_terms(array(
            'taxonomy'   => 'category',
            'hide_empty' => true,
        ));

        $tags = get_terms(array(
            'taxonomy'   => 'post_tag',
            'hide_empty' => true,
        ));
        ?>

        <div class="sk-post-grid-wrapper">

            <div class="sk-filters">

                <select id="sk-category-filter">
                    <option value="">All Categories</option>

                    <?php foreach ( $categories as $category ) : ?>
                        <option value="<?php echo esc_attr( $category->term_id ); ?>">
                            <?php echo esc_html( $category->name ); ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <select id="sk-tag-filter">
                    <option value="">All Tags</option>

                    <?php foreach ( $tags as $tag ) : ?>
                        <option value="<?php echo esc_attr( $tag->term_id ); ?>">
                            <?php echo esc_html( $tag->name ); ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <button id="sk-clear-filters">Clear Filters</button>

            </div>

            <div id="sk-post-grid">
                <?php echo $this->get_posts_html(1, '', ''); ?>
            </div>

            <button id="sk-load-more" data-page="1">
                Load More
            </button>

        </div>

        <?php
        return ob_get_clean();
    }

    public function get_posts_html( $page = 1, $category = '', $tag = '' ) {

        $args = array(
            'post_type'      => 'post',
            'posts_per_page' => 6,
            'paged'          => $page,
        );

        $tax_query = array();

        if ( ! empty( $category ) ) {

            $tax_query[] = array(
                'taxonomy' => 'category',
                'field'    => 'term_id',
                'terms'    => intval( $category ),
            );
        }

        if ( ! empty( $tag ) ) {

            $tax_query[] = array(
                'taxonomy' => 'post_tag',
                'field'    => 'term_id',
                'terms'    => intval( $tag ),
            );
        }

        if ( ! empty( $tax_query ) ) {
            $tax_query['relation'] = 'AND';
            $args['tax_query'] = $tax_query;
        }

        $query = new WP_Query( $args );

        ob_start();

        include plugin_dir_path( __FILE__ ) . 'templates/post-grid-template.php';

        return ob_get_clean();
    }

    public function ajax_load_posts() {

        check_ajax_referer( 'sk_post_grid_nonce', 'nonce' );

        $page     = isset($_POST['page']) ? intval($_POST['page']) : 1;
        $category = isset($_POST['category']) ? sanitize_text_field($_POST['category']) : '';
        $tag      = isset($_POST['tag']) ? sanitize_text_field($_POST['tag']) : '';

        echo $this->get_posts_html( $page, $category, $tag );

        wp_die();
    }
}

new SK_Ajax_Post_Grid();
