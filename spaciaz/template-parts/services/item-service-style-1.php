<div class="service-inner service-style-inner">
    <div class="service-content">
        <div class="service-post-thumbnail">
            <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('large'); ?>
            <?php endif; ?>
        </div><!-- .post-thumbnail -->
        <div class="service-button-wrap">
            <a class="service-button" href="<?php the_permalink() ?>">
                <span class="btn-icon-wrap">
                    <span class="btn-icon"><i class="spaciaz-icon-arrow-long-right"></i></span>
                    <span class="btn-icon-hover"><i class="spaciaz-icon-arrow-long-right"></i></span>
                </span>
            </a>
            <div class="decor-border"> </div>
        </div>
    </div>
    <div class="service-info">
        <h4 class="service-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
        <div class="description"><?php the_excerpt(); ?></div>
    </div>
</div>
