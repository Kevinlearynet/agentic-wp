<?php
/**
 * Remove WordPress cruft. Every removal lives in this one file:
 * check here first before adding or debugging a removal.
 *
 * Sections: front end <head>, emoji, images, XML-RPC, customizer,
 * site editor, tools menu, comments.
 */

/**
 * Strip block styles and unused tags from the front end <head>.
 *
 * Note: wp_print_styles and wp_print_head_scripts are unhooked from wp_head
 * on purpose, so enqueued styles and head scripts print in the footer.
 */
function agenticwp_cleanup_head() {
  wp_dequeue_style('wp-block-library');
  wp_dequeue_style('wp-block-library-theme');
  wp_dequeue_style('global-styles');
  remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles', 1);
  remove_action('wp_enqueue_scripts', 'wp_enqueue_classic_theme_styles', 1);
  remove_action('wp_head', 'wp_print_styles', 8);
  remove_action('wp_head', 'wp_print_head_scripts', 9);
  remove_action('wp_head', 'wp_generator');
  remove_action('wp_head', 'rsd_link');
  remove_action('wp_head', 'wlwmanifest_link');
  remove_action('wp_head', 'wp_shortlink_wp_head');
  remove_action('wp_head', 'rest_output_link_wp_head');
  remove_action('wp_head', 'wp_oembed_add_discovery_links');
  remove_action('wp_head', 'rel_canonical');
  remove_action('wp_head', 'wp_resource_hints', 2);
}
add_action('init', 'agenticwp_cleanup_head', 100);

/**
 * Disable emoji scripts, styles and filters.
 */
function agenticwp_disable_emoji() {
  remove_action('wp_head', 'print_emoji_detection_script', 7);
  remove_action('wp_print_styles', 'print_emoji_styles');
  remove_action('admin_print_styles', 'print_emoji_styles');
  remove_action('admin_print_scripts', 'print_emoji_detection_script');
  remove_filter('the_content_feed', 'wp_staticize_emoji');
  remove_filter('comment_text_rss', 'wp_staticize_emoji');
  remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}
add_action('init', 'agenticwp_disable_emoji');

// Images: no injected width/height attributes, no sizes="auto".
add_filter('wp_img_tag_add_width_and_height_attr', '__return_false');
add_filter('wp_img_tag_add_auto_sizes', '__return_false');

// XML-RPC off.
add_filter('xmlrpc_enabled', '__return_false');

/**
 * Remove the customizer: menu item, admin bar node, direct access, capability.
 */
function agenticwp_remove_customizer() {
  remove_theme_support('customize-selective-refresh-widgets');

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
add_action('init', 'agenticwp_remove_customizer');

/**
 * Remove admin menu items: Appearance > Editor, Tools > Available Tools,
 * and the personal data export/erase screens.
 */
function agenticwp_remove_admin_menus() {
  remove_submenu_page('themes.php', 'site-editor.php');
  remove_submenu_page('tools.php', 'tools.php');
  remove_submenu_page('tools.php', 'export-personal-data.php');
  remove_submenu_page('tools.php', 'erase-personal-data.php');
}
add_action('admin_menu', 'agenticwp_remove_admin_menus', 999);

/**
 * Remove the comments system: post type support, front end output, admin UI.
 */
function agenticwp_remove_comments() {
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
}
add_action('init', 'agenticwp_remove_comments');
