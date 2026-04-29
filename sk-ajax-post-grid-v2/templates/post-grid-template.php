<?php if ( $query->have_posts() ) : ?>

<div class="sk-grid">

    <?php while ( $query->have_posts() ) : $query->the_post(); ?>

        <div class="sk-post-item">

            <?php if ( has_post_thumbnail() ) : ?>
                <div class="sk-thumb">
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('medium'); ?>
                    </a>
                </div>
            <?php endif; ?>

            <h3>
                <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a>
            </h3>

            <p><?php echo wp_trim_words( get_the_excerpt(), 18 ); ?></p>
			
        </div>

    <?php endwhile; ?>

</div>

<?php wp_reset_postdata(); ?>

<?php else : ?>

<p>No posts found.</p>

<?php endif; ?>