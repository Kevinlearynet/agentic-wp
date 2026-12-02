<?php
/**
 * Theme setup: supports, nav menus, small content filters.
 *
 * Anything that REMOVES WordPress behavior belongs in lib/cleanup.php.
 */

/**
 * Register theme supports and nav menu locations.
 */
function agenticwp_setup() {
  add_theme_support('title-tag');
  add_theme_support('menus');
  add_theme_support('editor-styles');
  add_theme_support('post-thumbnails');

  register_nav_menus([
    'header' => 'Header Menu',
    'footer' => 'Footer Menu',
  ]);
}
add_action('after_setup_theme', 'agenticwp_setup');

/**
 * End excerpts with an ellipsis instead of "[...]".
 */
function agenticwp_excerpt_more() {
  return '&hellip;';
}
add_filter('excerpt_more', 'agenticwp_excerpt_more');
