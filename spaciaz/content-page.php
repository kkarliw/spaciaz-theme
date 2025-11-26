<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<?php
	/**
	 * Functions hooked in to spaciaz_page action
	 *
	 * @see spaciaz_page_header          - 10
	 * @see spaciaz_page_content         - 20
	 *
	 */
	do_action( 'spaciaz_page' );
	?>
</article><!-- #post-## -->
