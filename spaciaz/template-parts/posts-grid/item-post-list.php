<article id="post-<?php the_ID(); ?>" <?php post_class('article-default'); ?>>
    <div class="post-inner blog-list">
        <div class="post-content">
            <?php if (has_post_thumbnail()) { ?>
                <div class="post-left">
                    <?php spaciaz_post_thumbnail('large'); ?>
                </div>
            <?php } ?>
            <div class="post-right">
                <div class="entry-meta">
                    <div class="entry-meta-inner">
                        <?php spaciaz_post_meta(['show_cat' => true, 'show_date' => true, 'show_author' => false, 'show_comment' => false]); ?>
                    </div>
                </div>
                <?php
                the_title('<h3 class="delta entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h3>');
                ?>
                <div class="entry-excerpt"><?php the_excerpt(); ?></div>
                <div class="more-link-wrap">
                    <?php echo '<a class="more-link" href="' . get_permalink() . '">' . esc_html__('Continue Reading', 'spaciaz') . '</a>'; ?>
                </div>
            </div>
        </div>
    </div>
</article><!-- #post-## -->