<?php

$current_id = get_queried_object_id();
$current_class = $current_id == get_the_ID() ? 'current_post' : '';
?>
<div <?php post_class('service-item service-style_list ' . $current_class); ?>>
    <div class="service-inner">
        <div class="service-title">
            <a href="<?php the_permalink(); ?>"><span><?php the_title(); ?></span><i class="spaciaz-icon-chevron-right"></i></a>

        </div>
    </div>
</div>
