<?php
/**
 * Blog posts list
 */

namespace AgenticWP;

get_header();

render_view('index', [
  'heading' => 'Latest Posts',
  'posts' => post_summaries(),
  'pagination' => pagination_links(),
]);
get_footer();
