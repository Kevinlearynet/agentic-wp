<?php
/**
 * Single Pages
 */

namespace AgenticWP;

get_header();
the_post();
render_view('page', []);
get_footer();
