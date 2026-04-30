<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

if (empty($posts)) {
    echo '<div class="rpc-no-posts">No recent posts found.</div>';
    return;
}
?>

<div class="rpc-recent-posts">
    <div class="rpc-posts-grid">
        <?php foreach ($posts as $post) : ?>
            <article class="rpc-post-item">
                <?php if ($atts['show_image'] && !empty($post['thumbnail_html'])) : ?>
                    <div class="rpc-post-thumbnail">
                        <a href="<?php echo esc_url($post['permalink']); ?>">
                            <?php echo $post['thumbnail_html']; ?>
                        </a>
                    </div>
                <?php endif; ?>
                
                <div class="rpc-post-content">
                    <h3 class="rpc-post-title">
                        <a href="<?php echo esc_url($post['permalink']); ?>">
                            <?php echo esc_html($post['title']); ?>
                        </a>
                    </h3>
                    
                    <div class="rpc-post-meta">
                        <?php if ($atts['show_date']) : ?>
                            <span class="rpc-post-date">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                <?php echo esc_html($post['date']); ?>
                            </span>
                        <?php endif; ?>
                        
                        <?php if ($atts['show_author']) : ?>
                            <span class="rpc-post-author">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <a href="<?php echo esc_url($post['author_link']); ?>">
                                    <?php echo esc_html($post['author']); ?>
                                </a>
                            </span>
                        <?php endif; ?>
                        
                        <?php if ($post['comment_count'] > 0) : ?>
                            <span class="rpc-post-comments">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg>
                                <?php echo esc_html($post['comment_count']); ?> comments
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (!empty($post['categories'])) : ?>
                        <div class="rpc-post-categories">
                            <strong>Categories:</strong>
                            <?php 
                            $cat_links = array();
                            foreach ($post['categories'] as $category) {
                                $cat_links[] = '<a href="' . esc_url(get_category_link($category->term_id)) . '">' . esc_html($category->name) . '</a>';
                            }
                            echo implode(', ', $cat_links);
                            ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($atts['show_excerpt'] && !empty($post['excerpt'])) : ?>
                        <div class="rpc-post-excerpt">
                            <?php echo wp_kses_post($post['excerpt']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <a href="<?php echo esc_url($post['permalink']); ?>" class="rpc-read-more">
                        Read More →
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    
    <?php if (count($posts) >= $atts['posts_per_page']) : ?>
        <div class="rpc-view-all">
            <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="rpc-view-all-btn">
                View All Posts →
            </a>
        </div>
    <?php endif; ?>
</div>