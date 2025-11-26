<div class="project-item project-style-5">
    <div class="project-post-thumbnail">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('spaciaz-project'); ?>
        <?php endif; ?>
    </div><!-- .post-thumbnail -->
    <div class="project-content">
        <?php echo get_the_term_list(get_the_ID(), 'project_location', '<div class="project-location"><i class="spaciaz-icon-marker"></i>', ' ', '</div>'); ?>
        <h4 class="project-title delta"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
        <div class="project-button-wrap">
            <a class="project-button" href="<?php the_permalink() ?>">
                <span class="project-button-text">
                   <?php echo esc_html__('explore project', 'spaciaz'); ?>
                </span>
                <span class="project-button-icon">
                    <span class="btn-icon-wrap">
                        <span class="btn-icon"><i class="spaciaz-icon-arrow-long-right"></i></span>
                        <span class="btn-icon-hover"><i class="spaciaz-icon-arrow-long-right"></i></span>
                    </span>
                </span>
            </a>
        </div>
    </div>
</div>
