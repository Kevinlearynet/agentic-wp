<?php
/**
 * News & Press archive
 *
 * Registered as the News archive at /news-press/, but lists News and Press
 * together via Kevinlearynet_News::archive_query().
 */

namespace AgenticWP;

get_header();

$paged = max(1, (int) get_query_var('paged'));
$query = \Kevinlearynet_News::archive_query($paged);

$items = [];

foreach ($query->posts as $post) {
  $external = \Kevinlearynet_News::external_url($post->ID);

  $items[] = [
    'title' => get_the_title($post),
    'url' => $external ? $external : get_permalink($post),
    'external' => (bool) $external,
    'type' => $post->post_type === 'news' ? 'News' : 'Press',
    'type_slug' => $post->post_type,
    'publication' => function_exists('get_field') ? (get_field('publication', $post->ID) ?: '') : '',
    'date' => get_the_date('M j, Y', $post),
    'datetime' => get_the_date('c', $post),
    'excerpt' => has_excerpt($post) ? wp_strip_all_tags(get_the_excerpt($post), true) : '',
  ];
}

render_view('news_press', [
  'heading' => 'News &amp; Press',
  'lead_in' => 'Coverage, announcements, and press releases.',
  'items' => $items,
  'pagination' => pagination_links($query->max_num_pages, $paged),
]);
get_footer();
