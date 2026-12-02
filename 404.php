<?php
/**
 * Page Not Found
 */

namespace AgenticWP;

get_header();
render_view('404', ['main_class' => 'main--lost']);
get_footer();
