<?php
/**
 * Custom Post Types & Taxonomies
 */
class Kevinlearynet_Team {
  public function __construct() {
    add_action('init', [$this, 'register_post_type']);
  }

  public function register_post_type() {
    register_post_type('team', [
      'labels' => [
        'name' => 'Team',
        'singular_name' => 'Team Member',
        'menu_name' => 'Team',
        'name_admin_bar' => 'Team Member',
        'add_new' => 'New Team Member',
        'add_new_item' => 'New Team Member',
        'edit_item' => 'Edit Team Member',
        'new_item' => 'New Team Member',
        'view_item' => 'View Team Member',
        'search_items' => 'Search Team Members',
        'not_found' => 'No team members found',
        'not_found_in_trash' => 'No team members found in Trash',
      ],
      'public' => true,
      'has_archive' => true,
      'rewrite' => ['slug' => 'team'],
      'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields'],
      'menu_position' => 20,
      'menu_icon' => 'dashicons-groups',
      'show_in_rest' => true,
    ]);
  }
}

new Kevinlearynet_Team();
