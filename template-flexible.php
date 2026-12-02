<?php
/**
 * Template Name: Flexible Sections
 *
 * Section-by-section page building with the ACF flexible content field
 * registered in config/group_page_sections.json.
 */

namespace AgenticWP;

get_header();
the_post();

render_view('flexible', [
  'main_class' => 'main--flush',
]);
get_footer();
