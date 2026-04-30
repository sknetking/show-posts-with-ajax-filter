<?php
/**
 * Plugin Name: Recent Posts with Cache
 * Plugin URI: https://yourwebsite.com/
 * Description: Display recent posts with WordPress transients cache and automatic cache clearing // Basic usage [recent_posts_cache] // Custom posts per page [recent_posts_cache posts_per_page="10"] // With all options [recent_posts_cache posts_per_page="6" show_excerpt="yes" show_image="yes" image_size="large" excerpt_length="30" show_date="yes" show_author="yes"]
 * Version: 1.0.0
 * Author: Your Name
 * License: GPL v2 or later
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('RPC_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('RPC_PLUGIN_URL', plugin_dir_url(__FILE__));
define('RPC_CACHE_PREFIX', 'rpc_recent_posts_');
define('RPC_CACHE_EXPIRATION', 3600); // 1 hour default

// Enqueue styles
add_action('wp_enqueue_scripts', 'rpc_enqueue_assets');
function rpc_enqueue_assets() {
    wp_enqueue_style('rpc-style', RPC_PLUGIN_URL . 'assets/style.css', array(), '1.0.0');
}

// Initialize plugin
add_action('init', 'rpc_init');
function rpc_init() {
    // Add cache clearing functionality to admin
    if (is_admin()) {
        add_action('admin_menu', 'rpc_add_admin_menu');
        add_action('admin_init', 'rpc_handle_cache_clear');
    }
    
    // Hook into post save/update/delete to clear cache
    add_action('save_post', 'rpc_clear_recent_posts_cache', 10, 3);
    add_action('delete_post', 'rpc_clear_recent_posts_cache_on_delete');
    add_action('wp_trash_post', 'rpc_clear_recent_posts_cache_on_delete');
    add_action('publish_post', 'rpc_clear_recent_posts_cache');
    add_action('edit_post', 'rpc_clear_recent_posts_cache');
}

// Add admin menu item
function rpc_add_admin_menu() {
    add_submenu_page(
        'tools.php',
        'Recent Posts Cache',
        'Clear Post Cache',
        'manage_options',
        'rpc-clear-cache',
        'rpc_cache_admin_page'
    );
}

// Admin page callback
function rpc_cache_admin_page() {
    ?>
    <div class="wrap">
        <h1>Recent Posts Cache Management</h1>
        
        <div class="rpc-admin-container">
            <div class="rpc-cache-info">
                <h2>Cache Information</h2>
                <?php
                // Get cache statistics
                $cache_stats = rpc_get_cache_statistics();
                ?>
                <table class="widefat fixed striped">
                    <tbody>
                        <tr>
                            <td><strong>Cache Status:</strong></td>
                            <td>
                                <?php 
                                if ($cache_stats['total_caches'] > 0) {
                                    echo '<span style="color: green;">Active</span>';
                                } else {
                                    echo '<span style="color: orange;">No active caches found</span>';
                                }
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Total Cache Entries:</strong></td>
                            <td><?php echo esc_html($cache_stats['total_caches']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Cache Expiration:</strong></td>
                            <td><?php echo esc_html($cache_stats['expiration_time']); ?> seconds (<?php echo round($cache_stats['expiration_time'] / 60, 1); ?> minutes)</td>
                        </tr>
                        <?php if (!empty($cache_stats['cache_sizes'])) : ?>
                            <tr>
                                <td><strong>Active Cache Keys:</strong></td>
                                <td>
                                    <ul>
                                        <?php foreach ($cache_stats['cache_sizes'] as $key => $size) : ?>
                                            <li><?php echo esc_html($key); ?> - Size: <?php echo esc_html($size); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="rpc-clear-action">
                <h2>Clear Cache</h2>
                <p>Clear all cached recent posts data. This will force the plugin to regenerate the cache on the next page load.</p>
                
                <form method="post" action="">
                    <?php wp_nonce_field('rpc_clear_cache_action', 'rpc_clear_cache_nonce'); ?>
                    <input type="hidden" name="rpc_clear_cache" value="1">
                    <button type="submit" class="button button-primary button-large" onclick="return confirm('Are you sure you want to clear all recent posts cache?');">
                        Clear All Cache
                    </button>
                </form>
            </div>
            
            <div class="rpc-shortcode-info">
                <h2>Shortcode Usage</h2>
                <p>Use the following shortcode to display recent posts with caching:</p>
                <code>[recent_posts_cache posts_per_page="5" show_excerpt="yes" show_image="yes"]</code>
                
                <h3>Available Parameters:</h3>
                <ul>
                    <li><strong>posts_per_page</strong> - Number of posts to display (default: 5)</li>
                    <li><strong>show_excerpt</strong> - Show post excerpt (yes/no, default: yes)</li>
                    <li><strong>show_image</strong> - Show featured image (yes/no, default: yes)</li>
                    <li><strong>image_size</strong> - Featured image size (thumbnail/medium/large/full, default: medium)</li>
                    <li><strong>excerpt_length</strong> - Excerpt word count (default: 20)</li>
                    <li><strong>show_date</strong> - Show post date (yes/no, default: yes)</li>
                    <li><strong>show_author</strong> - Show post author (yes/no, default: yes)</li>
                </ul>
            </div>
        </div>
    </div>
    
    <style>
        .rpc-admin-container {
            max-width: 800px;
            margin-top: 20px;
        }
        .rpc-cache-info, .rpc-clear-action, .rpc-shortcode-info {
            background: #fff;
            border: 1px solid #ccd0d4;
            border-radius: 4px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .rpc-cache-info h2, .rpc-clear-action h2, .rpc-shortcode-info h2 {
            margin-top: 0;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .rpc-shortcode-info code {
            background: #f1f1f1;
            padding: 10px;
            display: inline-block;
            margin: 10px 0;
        }
        .rpc-shortcode-info ul {
            list-style: disc;
            margin-left: 20px;
        }
        .rpc-shortcode-info li {
            margin: 5px 0;
        }
    </style>
    <?php
}

// Handle cache clear request
function rpc_handle_cache_clear() {
    if (isset($_POST['rpc_clear_cache']) && isset($_POST['rpc_clear_cache_nonce'])) {
        if (!wp_verify_nonce($_POST['rpc_clear_cache_nonce'], 'rpc_clear_cache_action')) {
            wp_die('Security check failed');
        }
        
        if (!current_user_can('manage_options')) {
            wp_die('You do not have permission to perform this action');
        }
        
        $cleared = rpc_clear_all_caches();
        
        if ($cleared) {
            add_settings_error(
                'rpc_cache_messages',
                'rpc_cache_cleared',
                __('All recent posts cache has been cleared successfully!', 'recent-posts-cache'),
                'success'
            );
        } else {
            add_settings_error(
                'rpc_cache_messages',
                'rpc_cache_error',
                __('Error clearing cache or no cache found.', 'recent-posts-cache'),
                'error'
            );
        }
        
        // Display admin notice
        add_action('admin_notices', function() {
            settings_errors('rpc_cache_messages');
        });
    }
}

// Shortcode handler
add_shortcode('recent_posts_cache', 'rpc_recent_posts_shortcode');
function rpc_recent_posts_shortcode($atts) {
    // Parse shortcode attributes
    $atts = shortcode_atts(array(
        'posts_per_page' => 5,
        'show_excerpt' => 'yes',
        'show_image' => 'yes',
        'image_size' => 'medium',
        'excerpt_length' => 20,
        'show_date' => 'yes',
        'show_author' => 'yes',
        'cache_duration' => RPC_CACHE_EXPIRATION
    ), $atts);
    
    // Sanitize attributes
    $atts['posts_per_page'] = intval($atts['posts_per_page']);
    $atts['excerpt_length'] = intval($atts['excerpt_length']);
    $atts['show_excerpt'] = filter_var($atts['show_excerpt'], FILTER_VALIDATE_BOOLEAN);
    $atts['show_image'] = filter_var($atts['show_image'], FILTER_VALIDATE_BOOLEAN);
    $atts['show_date'] = filter_var($atts['show_date'], FILTER_VALIDATE_BOOLEAN);
    $atts['show_author'] = filter_var($atts['show_author'], FILTER_VALIDATE_BOOLEAN);
    
    // Create unique cache key based on attributes
    $cache_key = rpc_generate_cache_key($atts);
    
    // Try to get cached data
    $cached_data = get_transient($cache_key);
    
    if ($cached_data !== false) {
        // Return cached data
        return $cached_data;
    }
    
    // Fetch recent posts
    $posts = rpc_get_recent_posts($atts);
    
    if (empty($posts)) {
        return '<div class="rpc-no-posts">No recent posts found.</div>';
    }
    
    // Start output buffering
    ob_start();
    
    // Include template
    include RPC_PLUGIN_PATH . 'templates/recent-posts-template.php';
    
    $output = ob_get_clean();
    
    // Store in cache
    set_transient($cache_key, $output, intval($atts['cache_duration']));
    
    return $output;
}

// Generate cache key based on attributes
function rpc_generate_cache_key($atts) {
    $key_data = array(
        'posts_per_page' => $atts['posts_per_page'],
        'show_excerpt' => $atts['show_excerpt'],
        'show_image' => $atts['show_image'],
        'image_size' => $atts['image_size'],
        'excerpt_length' => $atts['excerpt_length'],
        'show_date' => $atts['show_date'],
        'show_author' => $atts['show_author']
    );
    
    $json_data = json_encode($key_data);
    return RPC_CACHE_PREFIX . md5($json_data);
}

// Get recent posts
function rpc_get_recent_posts($atts) {
    $args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => $atts['posts_per_page'],
        'orderby' => 'date',
        'order' => 'DESC',
        'ignore_sticky_posts' => 1
    );
    
    $query = new WP_Query($args);
    
    $posts = array();
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $post_data = array(
                'id' => get_the_ID(),
                'title' => get_the_title(),
                'permalink' => get_permalink(),
                'excerpt' => get_the_excerpt(),
                'content' => get_the_content(),
                'date' => get_the_date(),
                'date_time' => get_the_time('U'),
                'author' => get_the_author(),
                'author_link' => get_author_posts_url(get_the_author_meta('ID')),
                'categories' => get_the_category(),
                'tags' => get_the_tags(),
                'comment_count' => get_comments_number()
            );
            
            // Get featured image
            if ($atts['show_image'] && has_post_thumbnail()) {
                $post_data['thumbnail'] = get_the_post_thumbnail_url(get_the_ID(), $atts['image_size']);
                $post_data['thumbnail_html'] = get_the_post_thumbnail(get_the_ID(), $atts['image_size']);
            } else {
                $post_data['thumbnail'] = '';
                $post_data['thumbnail_html'] = '';
            }
            
            // Custom excerpt
            if ($atts['excerpt_length'] != 20) {
                $post_data['excerpt'] = wp_trim_words($post_data['excerpt'], $atts['excerpt_length'], '...');
            }
            
            $posts[] = $post_data;
        }
        wp_reset_postdata();
    }
    
    return $posts;
}

// Clear cache for specific attributes
function rpc_clear_recent_posts_cache($post_id, $post, $update) {
    // Don't clear cache for autosaves or revisions
    if (wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)) {
        return;
    }
    
    // Only clear for published posts
    if ($post->post_status !== 'publish') {
        return;
    }
    
    rpc_clear_all_caches();
}

// Clear cache on post delete/trash
function rpc_clear_recent_posts_cache_on_delete($post_id) {
    $post = get_post($post_id);
    if ($post && $post->post_status === 'publish') {
        rpc_clear_all_caches();
    }
}

// Clear all caches with prefix
function rpc_clear_all_caches() {
    global $wpdb;
    
    // Pattern to match our cache keys
    $pattern = '_transient_' . RPC_CACHE_PREFIX . '%';
    $pattern_timeout = '_transient_timeout_' . RPC_CACHE_PREFIX . '%';
    
    // Delete all transients with our prefix
    $wpdb->query($wpdb->prepare(
        "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
        $pattern,
        $pattern_timeout
    ));
    
    // Also clear object cache if needed
    wp_cache_flush();
    
    return true;
}

// Get cache statistics
function rpc_get_cache_statistics() {
    global $wpdb;
    
    $pattern = '_transient_' . RPC_CACHE_PREFIX . '%';
    $results = $wpdb->get_results($wpdb->prepare(
        "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE %s",
        $pattern
    ));
    
    $cache_sizes = array();
    foreach ($results as $row) {
        $key = str_replace('_transient_', '', $row->option_name);
        $size = strlen($row->option_value);
        $cache_sizes[$key] = size_format($size, 2);
    }
    
    return array(
        'total_caches' => count($results),
        'expiration_time' => RPC_CACHE_EXPIRATION,
        'cache_sizes' => $cache_sizes
    );
}

// Manual cache clear function (can be called by other plugins/themes)
function rpc_manual_clear_cache() {
    return rpc_clear_all_caches();
}

// Add action for external cache clearing
add_action('rpc_clear_cache', 'rpc_clear_all_caches');

// Optional: Add cache clear button to admin bar
add_action('admin_bar_menu', 'rpc_add_admin_bar_button', 999);
function rpc_add_admin_bar_button($wp_admin_bar) {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    $wp_admin_bar->add_node(array(
        'id' => 'rpc-clear-cache',
        'title' => 'Clear Post Cache',
        'href' => admin_url('tools.php?page=rpc-clear-cache'),
        'meta' => array(
            'title' => 'Clear Recent Posts Cache'
        )
    ));
}

// Register activation hook
register_activation_hook(__FILE__, 'rpc_activate');
function rpc_activate() {
    // Clear any existing caches on activation
    rpc_clear_all_caches();
}

// Register deactivation hook
register_deactivation_hook(__FILE__, 'rpc_deactivate');
function rpc_deactivate() {
    // Clear all caches on deactivation
    rpc_clear_all_caches();
}