<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div class="single-content">
        <?php
        /**
         * Functions hooked in to spaciaz_single_post_top action
         *
         * */
        do_action('spaciaz_single_post_top');

        /**
         * Functions hooked in to spaciaz_single_post action
         * @see spaciaz_post_header         - 5
         * @see spaciaz_post_thumbnail      - 10
         * @see spaciaz_post_content        - 30
         */
        do_action('spaciaz_single_post');

        /**
         * Functions hooked in to spaciaz_single_post_bottom action
         *
         * @see spaciaz_post_taxonomy      - 5
         * @see spaciaz_single_author      - 10
         * @see spaciaz_post_nav            - 15
         * @see spaciaz_display_comments    - 20
         */
        do_action('spaciaz_single_post_bottom');
        ?>

    </div>

</article><!-- #post-## -->
