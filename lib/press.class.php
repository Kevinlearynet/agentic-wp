<?php
/**
 * Press Post Type
 *
 * First-party press releases. Single items live at /press/{slug}/ and are
 * listed alongside News on the /news-press/ archive.
 */
class Kevinlearynet_Press {
  public function __construct() {
    add_action('init', [$this, 'register_post_type']);
  }

  public function register_post_type() {
    register_post_type('press', [
      'labels' => [
        'name' => 'Press',
        'singular_name' => 'Press Release',
        'menu_name' => 'Press',
        'name_admin_bar' => 'Press Release',
        'add_new' => 'New Press Release',
        'add_new_item' => 'New Press Release',
        'edit_item' => 'Edit Press Release',
        'new_item' => 'New Press Release',
        'view_item' => 'View Press Release',
        'search_items' => 'Search Press',
        'not_found' => 'No press releases found',
        'not_found_in_trash' => 'No press releases found in Trash',
      ],
      'public' => true,
      'has_archive' => false,
      'rewrite' => ['slug' => 'press', 'with_front' => false],
      'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields'],
      'menu_position' => 22,
      'menu_icon' => 'dashicons-megaphone',
      'show_in_rest' => true,
    ]);
  }
}

new Kevinlearynet_Press();
