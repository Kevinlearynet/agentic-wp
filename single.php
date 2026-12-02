<?php
/**
 * Single Posts
 */

namespace AgenticWP;

get_header();
the_post();

$previous = get_previous_post();
$next = get_next_post();

render_view('single', [
  'summary' => post_summary(),
  'reading_time' => max(1, (int) ceil(str_word_count(wp_strip_all_tags(get_the_content())) / 200)),
  'previous' => $previous ? ['title' => get_the_title($previous), 'url' => get_permalink($previous)] : null,
  'next' => $next ? ['title' => get_the_title($next), 'url' => get_permalink($next)] : null,
]);
get_footer();
