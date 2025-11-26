<?php
get_header();
?>
    <div id="primary" class="content-area">
        <main id="main" class="site-main">
            <?php
            $project_id = get_the_ID();
            while (have_posts()) :
                the_post();
            ?>
            <div class="single-projects-header">
                <?php

                the_title('<h1 class="beta entry-title">', '</h1>');
                echo get_the_term_list($project_id, 'project_status', '<div class="project-status"> <i class="spaciaz-icon-marker"></i>', ' ', '</div>');
                echo get_the_term_list($project_id, 'project_location', '<div class="project-location"> <i class="spaciaz-icon-marker"></i>', ' ', '</div>');
                echo get_the_term_list($project_id, 'project_type', '<div class="project-type"> <i class="spaciaz-icon-marker"></i>', ' ', '</div>');
                echo get_the_term_list($project_id, 'project_budget', '<div class="project-budget"> <i class="spaciaz-icon-marker"></i>', ' ', '</div>');

                ?>
            </div>
            <?php
                the_content();
            endwhile; // End of the loop.
            ?>
        </main><!-- #main -->
    </div><!-- #primary -->
<?php
get_footer();
