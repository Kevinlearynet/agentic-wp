<?php
/**
 * Archives: categories, authors, dates, and custom post types
 */

namespace AgenticWP;

get_header();

render_view('archive', [
  'heading' => get_the_archive_title(),
  'description' => get_the_archive_description(),
  'posts' => post_summaries(),
  'pagination' => pagination_links(),
  'total' => $GLOBALS['wp_query']->found_posts,
]);
get_footer();
