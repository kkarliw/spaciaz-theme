<div class="project-item project-style-6">
    <div class="project-content">
        <?php echo get_the_term_list(get_the_ID(), 'project_location', '<div class="project-location"><i class="spaciaz-icon-marker"></i>', ' ', '</div>'); ?>
        <h4 class="project-title delta"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
    </div>
    <div class="project-post-thumbnail">
        <?php echo get_the_term_list(get_the_ID(), 'project_status', '<div class="project-status">', ' ', '</div>'); ?>
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('spaciaz-project'); ?>
        <?php endif; ?>
    </div><!-- .post-thumbnail -->

</div>
