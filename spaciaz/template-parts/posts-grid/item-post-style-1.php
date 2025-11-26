<div class="post-inner blog-grid">
    <?php spaciaz_post_thumbnail('large'); ?>
    <div class="post-content">
        <div class="entry-meta">
            <div class="entry-meta-inner">
                <?php spaciaz_post_meta(['show_cat' => true, 'show_date' => true, 'show_author' => false, 'show_comment' => false]); ?>
            </div>
        </div>
        <?php the_title('<h3 class="omega entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h3>'); ?>
    </div>
</div>