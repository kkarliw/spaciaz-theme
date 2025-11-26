<div class="service-inner service-style-inner">
    <div class="service-thumbnail-wrap">
        <?php if (has_post_thumbnail()) : ?>
            <div class="service-post-thumbnail">
                <?php the_post_thumbnail('medium_large'); ?>
            </div>
        <?php endif; ?>
    </div>
    <div class="service-content">
        <h3 class="service-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <div class="description">
            <?php echo get_the_excerpt(); ?>
        </div>
        <a class="service-button" href="<?php the_permalink() ?>">
            <span class="btn-icon-wrap">
                <span class="btn-icon"><i class="spaciaz-icon-arrow-long-right"></i></span>
                <span class="btn-icon-hover"><i class="spaciaz-icon-arrow-long-right"></i></span>
            </span>
        </a>
    </div>
</div>
