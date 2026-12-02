<?php

namespace AgenticWP;

/**
 * Render a PHP view within a WordPress template file.
 *
 * Views live in the /views directory and are plain PHP partials. Every view is
 * wrapped in views/layout.php, which pulls in the header and footer partials.
 * Context keys become local variables inside the view.
 *
 * @param string $template the view file (relative to the views directory, extension optional)
 * @param array  $context  variables to expose to the view
 */
function render_view($template, $context = []) {
  $views_dir = get_stylesheet_directory() . '/views';

  if (!str_ends_with($template, '.php')) {
    $template .= '.php';
  }

  $view_file = $views_dir . '/' . $template;
  if (!file_exists($view_file)) {
    return;
  }

  extract(array_merge(view_globals(), $context), EXTR_SKIP);

  include $views_dir . '/layout.php';
}

/**
 * Variables available to every view.
 */
function view_globals() {
  return [
    'site_name' => get_bloginfo('name'),
    'site_description' => get_bloginfo('description'),
    'site_url' => get_bloginfo('url'),
    'theme_dir' => get_stylesheet_directory(),
    'theme_url' => get_stylesheet_directory_uri(),
    'primary_nav' => wp_get_nav_menu_items('primary'),
    'title' => is_singular() ? get_the_title() : get_the_archive_title(),
    'thumbnail' => get_the_post_thumbnail(null, 'full'),
    'content' => apply_filters('the_content', get_the_content()),
    'date' => get_the_date(),
    'acf' => function_exists('get_fields') ? get_fields() : [],
    'main_class' => '',
  ];
}

/**
 * Flatten the current post into an array a view can loop over.
 *
 * @param int|null $post_id defaults to the current post in the loop
 */
function post_summary($post_id = null) {
  $post_id = $post_id ? $post_id : get_the_ID();

  $category = [];
  $terms = get_the_category($post_id);
  if ($terms && !is_wp_error($terms)) {
    $category = [
      'name' => $terms[0]->name,
      'slug' => $terms[0]->slug,
      'url' => get_category_link($terms[0]->term_id),
    ];
  }

  $thumbnail_id = get_post_thumbnail_id($post_id);
  $img_alt = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true);

  return [
    'id' => $post_id,
    'title' => get_the_title($post_id),
    'url' => get_permalink($post_id),
    'excerpt' => wp_strip_all_tags(get_the_excerpt($post_id), true),
    'img' => [
      'url' => get_the_post_thumbnail_url($post_id, 'full'),
      'alt' => $img_alt ? $img_alt : get_the_title($post_id),
    ],
    'author' => [
      'name' => get_the_author_meta('display_name', get_post_field('post_author', $post_id)),
      'url' => get_author_posts_url(get_post_field('post_author', $post_id)),
    ],
    'date' => [
      'published' => get_the_date('', $post_id),
      'modified' => get_the_modified_date('', $post_id),
    ],
    'category' => $category,
  ];
}

/**
 * Run the main loop and return a post_summary() for every post.
 */
function post_summaries() {
  $posts = [];

  if (have_posts()) {
    while (have_posts()) {
      the_post();
      $posts[] = post_summary();
    }
    rewind_posts();
  }

  return $posts;
}

/**
 * Numbered pagination links as an array of markup strings.
 *
 * @param int|null $total pages in a secondary query; defaults to the main query
 * @param int      $current current page number
 */
function pagination_links($total = null, $current = 1) {
  $args = [
    'type' => 'array',
    'prev_text' => '&larr; Previous',
    'next_text' => 'Next &rarr;',
    'mid_size' => 1,
  ];

  if ($total !== null) {
    $args['total'] = (int) $total;
    $args['current'] = max(1, (int) $current);
  }

  $links = paginate_links($args);

  return is_array($links) ? $links : [];
}

/**
 * Render an ACF flexible content field, one views/sections/{layout}.php per row.
 *
 * Each section partial receives $section (the row's formatted values), $layout
 * (the layout name) and $index (0-based row counter).
 *
 * @param string $field the flexible content field name
 */
function render_sections($field = 'sections') {
  if (!function_exists('have_rows') || !have_rows($field)) {
    return;
  }

  $sections_dir = get_stylesheet_directory() . '/views/sections';
  $index = 0;

  while (have_rows($field)) {
    the_row();

    $layout = get_row_layout();
    $partial = $sections_dir . '/' . $layout . '.php';
    $section = get_row(true);

    if (file_exists($partial)) {
      include $partial;
    }

    $index++;
  }
}

/**
 * Normalize an ACF link field into url/title/target, or null when empty.
 *
 * @param mixed $link an ACF link array, a URL string, or empty
 */
function link_parts($link) {
  if (empty($link)) {
    return null;
  }

  if (is_string($link)) {
    return ['url' => $link, 'title' => 'Learn more', 'target' => ''];
  }

  if (empty($link['url'])) {
    return null;
  }

  return [
    'url' => $link['url'],
    'title' => !empty($link['title']) ? $link['title'] : 'Learn more',
    'target' => !empty($link['target']) ? $link['target'] : '',
  ];
}

/**
 * Remove From Array by Value
 */
function remove_from_array($value, &$array) {
  if (($key = array_search($value, $array)) !== false) {
    unset($array[$key]);
  }
}
