<?php
/**
 * =================================================
 * Hook spaciaz_page
 * =================================================
 */
add_action('spaciaz_page', 'spaciaz_page_header', 10);
add_action('spaciaz_page', 'spaciaz_page_content', 20);

/**
 * =================================================
 * Hook spaciaz_single_post
 * =================================================
 */
add_action('spaciaz_single_post', 'spaciaz_post_header', 5);
add_action('spaciaz_single_post', 'spaciaz_post_thumbnail', 10);
add_action('spaciaz_single_post', 'spaciaz_post_content', 30);

/**
 * =================================================
 * Hook spaciaz_single_post_bottom
 * =================================================
 */
add_action('spaciaz_single_post_bottom', 'spaciaz_post_taxonomy', 5);
add_action('spaciaz_single_post_bottom', 'spaciaz_single_author', 10);
add_action('spaciaz_single_post_bottom', 'spaciaz_post_nav', 15);
add_action('spaciaz_single_post_bottom', 'spaciaz_display_comments', 20);

/**
 * =================================================
 * Hook spaciaz_loop_post
 * =================================================
 */
add_action('spaciaz_loop_post', 'spaciaz_post_header', 15);
add_action('spaciaz_loop_post', 'spaciaz_post_content', 30);

/**
 * =================================================
 * Hook spaciaz_footer
 * =================================================
 */
add_action('spaciaz_footer', 'spaciaz_footer_default', 20);

/**
 * =================================================
 * Hook spaciaz_after_footer
 * =================================================
 */

/**
 * =================================================
 * Hook wp_footer
 * =================================================
 */
add_action('wp_footer', 'spaciaz_template_account_dropdown', 1);
add_action('wp_footer', 'spaciaz_mobile_nav', 1);
add_action('wp_footer', 'render_html_back_to_top', 1);

/**
 * =================================================
 * Hook wp_head
 * =================================================
 */
add_action('wp_head', 'spaciaz_pingback_header', 1);

/**
 * =================================================
 * Hook spaciaz_before_header
 * =================================================
 */

/**
 * =================================================
 * Hook spaciaz_before_content
 * =================================================
 */

/**
 * =================================================
 * Hook spaciaz_content_top
 * =================================================
 */

/**
 * =================================================
 * Hook spaciaz_post_content_before
 * =================================================
 */

/**
 * =================================================
 * Hook spaciaz_post_content_after
 * =================================================
 */

/**
 * =================================================
 * Hook spaciaz_sidebar
 * =================================================
 */
add_action('spaciaz_sidebar', 'spaciaz_get_sidebar', 10);

/**
 * =================================================
 * Hook spaciaz_loop_after
 * =================================================
 */
add_action('spaciaz_loop_after', 'spaciaz_paging_nav', 10);

/**
 * =================================================
 * Hook spaciaz_page_after
 * =================================================
 */
add_action('spaciaz_page_after', 'spaciaz_display_comments', 10);
