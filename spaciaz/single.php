<?php

get_header(); ?>

	<div id="primary" class="content-area">
		<main id="main" class="site-main">

		<?php
		while ( have_posts() ) :
			the_post();

			do_action( 'spaciaz_single_post_before' );
            if ( get_post_type() === 'spaciaz_project' ) {
                get_template_part( 'content', 'single-projects' );
            }else{
                get_template_part( 'content', 'single' );
            }


			do_action( 'spaciaz_single_post_after' );

		endwhile; // End of the loop.
		?>

		</main><!-- #main -->
	</div><!-- #primary -->

<?php
do_action( 'spaciaz_sidebar' );
get_footer();
