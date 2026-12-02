<?php

/**
 * Navigation
 */
function after_setup_theme() {
  add_theme_support('title-tag');
  add_theme_support('menus');
  add_theme_support('editor-styles');
  add_theme_support('post-thumbnails');
  remove_theme_support('customize-selective-refresh-widgets');
}
add_action('after_setup_theme', __NAMESPACE__ . '\\after_setup_theme');

/**
 * Remove tools menu items
 */
function remove_tools_menu_items() {
  add_action('admin_menu', function () {
    remove_submenu_page('tools.php', 'tools.php');
    remove_submenu_page('tools.php', 'export-personal-data.php');
    remove_submenu_page('tools.php', 'erase-personal-data.php');
  }, 999);
}
add_action('init', 'remove_tools_menu_items');

/**
 * Excerpt
 */
add_filter('excerpt_more', function () {
  return '&hellip;';
});

/**
 * Set discussion settings
 */
function set_discussion_settings() {
  if (get_option('default_pingback_flag') !== '0') {
    update_option('default_pingback_flag', 0);
    update_option('default_ping_status', 'closed');
    update_option('default_comment_status', 'closed');
    update_option('comment_registration', 1);
    update_option('close_comments_for_old_posts', 1);
    update_option('close_comments_days_old', 0);
    update_option('thread_comments', 0);
    update_option('comment_moderation', 1);
  }
}
add_action('admin_init', 'set_discussion_settings');

/**
 * Remove appearance > design menu
 */
function remove_design_menu() {
  add_action('admin_menu', function () {
    remove_submenu_page('themes.php', 'site-editor.php');
  }, 999);
}
add_action('init', 'remove_design_menu');

/**
 * Remove customizer entirely
 */
function remove_customizer() {
  add_action('admin_menu', function () {
    global $submenu;
    if (isset($submenu['themes.php'])) {
      foreach ($submenu['themes.php'] as $index => $item) {
        if (in_array('customize', $item)) {
          unset($submenu['themes.php'][$index]);
        }
      }
    }
  }, 999);

  add_action('admin_bar_menu', function ($wp_admin_bar) {
    $wp_admin_bar->remove_node('customize');
  }, 999);

  add_action('admin_init', function () {
    global $pagenow;
    if ($pagenow === 'customize.php') {
      wp_redirect(admin_url());
      exit;
    }
  });

  add_filter('map_meta_cap', function ($caps, $cap) {
    if ($cap === 'customize') {
      return ['do_not_allow'];
    }

    return $caps;
  }, 10, 2);
}
add_action('init', 'remove_customizer');

/**
 * Remove commenting system entirely
 */
function remove_comments_system() {
  remove_post_type_support('post', 'comments');
  remove_post_type_support('page', 'comments');

  add_filter('comments_open', '__return_false', 20, 2);
  add_filter('pings_open', '__return_false', 20, 2);
  add_filter('comments_array', '__return_empty_array', 10, 2);

  add_action('admin_menu', function () {
    remove_menu_page('edit-comments.php');
  });

  add_action('admin_bar_menu', function ($wp_admin_bar) {
    $wp_admin_bar->remove_node('comments');
  }, 999);

  add_action('admin_init', function () {
    global $pagenow;
    if ($pagenow === 'edit-comments.php') {
      wp_redirect(admin_url());
      exit;
    }
    remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');
  });

  add_action('wp_before_admin_bar_render', function () {
    global $wp_admin_bar;
    $wp_admin_bar->remove_menu('comments');
  });
}
add_action('init', 'remove_comments_system');

/**
 * Disable Emoji's
 */
function init() {
  remove_action('wp_head', 'print_emoji_detection_script', 7);
  remove_action('wp_print_styles', 'print_emoji_styles');
  remove_action('admin_print_styles', 'print_emoji_styles');
  remove_action('admin_print_scripts', 'print_emoji_detection_script');
  remove_filter('the_content_feed', 'wp_staticize_emoji');
  remove_filter('comment_text_rss', 'wp_staticize_emoji');
  remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
  wp_dequeue_style('wp-block-library'); // Core block styles
  wp_dequeue_style('wp-block-library-theme'); // Block theme styles
  wp_dequeue_style('global-styles'); // Global styles
  remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles', 1);
  remove_action('wp_enqueue_scripts', 'wp_enqueue_classic_theme_styles', 1);
  remove_action('wp_head', 'wp_print_styles', 8);
  remove_action('wp_head', 'wp_print_head_scripts', 9);
  remove_action('wp_head', 'wp_generator'); // WordPress version
  remove_action('wp_head', 'rsd_link'); // RSD link
  remove_action('wp_head', 'wlwmanifest_link'); // Windows Live Writer
  remove_action('wp_head', 'wp_shortlink_wp_head'); // Shortlink
  remove_action('wp_head', 'rest_output_link_wp_head'); // REST API link
  remove_action('wp_head', 'wp_oembed_add_discovery_links'); // oEmbed discovery links
  remove_action('wp_head', 'rel_canonical'); // Canonical URL
  remove_action('wp_head', 'wp_resource_hints', 2); // DNS Prefetch
  add_filter('wp_img_tag_add_width_and_height_attr', '__return_false'); // Disable intrinsic image size

  register_nav_menus([
    'header' => 'Header Menu',
    'footer' => 'Footer Menu',
  ]);
}
add_action('init', __NAMESPACE__ . '\\init', 100);

/**
 * Avoiding Assumptions
 */
add_filter('wp_img_tag_add_auto_sizes', '__return_false');
