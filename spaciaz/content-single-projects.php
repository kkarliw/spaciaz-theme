<?php
$project_id = get_the_ID();
?>
<div class="single-projects-header col-full">
    <?php echo
    get_the_term_list($project_id, 'project_location', '<div class="project-location"><i class="spaciaz-icon-marker"></i> ', ' ', '</div>');
    the_title('<h2 class="beta entry-title">', '</h2>');
    ?>

</div>

<div class="single-project-content col-full">
    <?php the_content(); ?>
</div>