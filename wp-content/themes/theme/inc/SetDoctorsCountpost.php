<?php

defined('ABSPATH') || exit;


function set_doctors_archive_posts_per_page($query) {
    if (!is_admin() && $query->is_main_query()) {
        if (is_post_type_archive('doctors')) {
            $query->set('posts_per_page', 9);
        }
    }
}
add_action('pre_get_posts', 'set_doctors_archive_posts_per_page');


