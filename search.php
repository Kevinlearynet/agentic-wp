<?php
/**
 * Search results
 */

namespace AgenticWP;

get_header();

render_view('search', [
  'search_query' => get_search_query(),
  'posts' => post_summaries(),
  'pagination' => pagination_links(),
  'total' => $GLOBALS['wp_query']->found_posts,
]);
get_footer();
