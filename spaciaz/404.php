<?php
get_header(); ?>
    <div id="primary" class="content">
        <main id="main" class="site-main">
            <div class="error-404 not-found">
                <div class="page-content">
                    <div class="error-content">
                        <div class="text-404"><?php esc_html_e('404', 'spaciaz'); ?></div>
                        <h2 class="error-title"><?php esc_html_e('We can’t find the page your are looking for ', 'spaciaz'); ?></h2>
                        <div class="button-error  elementor-button-outline enable-style-icon-yes">
                            <a href="javascript: history.go(-1)" class="elementor-button">
                                <span class="elementor-button-content-wrapper">
                                    <span class="elementor-button-text">back to home</span>
                                    <span class="elementor-button-icon"><span class="btn-icon-wrap">
                                            <span class="btn-icon">
                                                <i class="spaciaz-icon- spaciaz-icon-arrow-long-right"></i>
                                            </span>
                                            <span class="btn-icon-hover">
                                                <i class="spaciaz-icon- spaciaz-icon-arrow-long-right"></i>
                                            </span>
                                        </span>
                                    </span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div><!-- .page-content -->
            </div><!-- .error-404 -->
        </main><!-- #main -->
    </div><!-- #primary -->
<?php

get_footer();
