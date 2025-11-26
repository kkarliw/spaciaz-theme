<?php
if (is_post_type_archive('spaciaz_project')) {
    get_template_part('template-parts/archive-project');
}else{
    get_template_part('template-parts/archive-post');
}
