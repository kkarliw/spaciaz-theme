<?php

/**
 * Producta_Control control.
 *
 */
class Spaciaz_Query_Control extends \Elementor\Control_Select2 {

    public function get_type() {
        return 'spaciaz_query';
    }

    public function enqueue() {

        wp_enqueue_script('elementor-spaciaz-query-control', get_theme_file_uri('/inc/elementor/elementor-control/select2.js'), ['jquery'], SPACIAZ_VERSION, true);
    }
}
