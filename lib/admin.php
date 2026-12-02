<?php
/**
 * Admin-only behavior: tags removal, settings screens, list ordering,
 * dashboard widgets and the "Sane Defaults" widget.
 */

/**
 * Remove tags entirely
 */
function remove_tags_entirely() {
  unregister_taxonomy_for_object_type('post_tag', 'post');

  add_action('admin_menu', function () {
    remove_submenu_page('edit.php', 'edit-tags.php?taxonomy=post_tag');
  });

  add_action('admin_init', function () {
    global $pagenow;
    if ($pagenow === 'edit-tags.php' && isset($_GET['taxonomy']) && $_GET['taxonomy'] === 'post_tag') {
      wp_redirect(admin_url());
      exit;
    }
  });
}
add_action('init', 'remove_tags_entirely');

/**
 * Disable post by email
 */
function disable_post_by_email() {
  add_filter('enable_post_by_email_configuration', '__return_false');
}
add_action('init', 'disable_post_by_email');

/**
 * Remove Settings > Writing
 */
function remove_writing_settings() {
  add_action('admin_menu', function () {
    remove_submenu_page('options-general.php', 'options-writing.php');
  }, 999);

  add_action('admin_init', function () {
    global $pagenow;
    if ($pagenow === 'options-writing.php') {
      wp_redirect(admin_url('options-general.php'));
      exit;
    }
  });
}
add_action('init', 'remove_writing_settings');

/**
 * Order admin lists by last modified in reverse chronological order
 */
function order_admin_lists_by_modified($query) {
  if (!is_admin() || !$query->is_main_query()) {
    return;
  }

  $screen = get_current_screen();

  if ($screen && $screen->base === 'edit') {
    $query->set('orderby', 'modified');
    $query->set('order', 'DESC');
  }
}
add_action('pre_get_posts', 'order_admin_lists_by_modified');

/**
 * Set user language to English
 */
function set_user_language_english($user_id) {
  update_user_meta($user_id, 'locale', 'en_US');
}
add_action('user_register', 'set_user_language_english');
add_action('profile_update', 'set_user_language_english');

/**
 * Disable application passwords
 */
function disable_application_passwords() {
  add_filter('wp_is_application_passwords_available', '__return_false');
}
add_action('init', 'disable_application_passwords');

/**
 * Remove default dashboard widgets
 */
function remove_default_dashboard_widgets() {
  remove_meta_box('dashboard_site_health', 'dashboard', 'normal');
  remove_meta_box('dashboard_quick_press', 'dashboard', 'side');
  remove_meta_box('dashboard_right_now', 'dashboard', 'normal');
  remove_meta_box('dashboard_activity', 'dashboard', 'normal');
  remove_meta_box('dashboard_primary', 'dashboard', 'side');
  remove_meta_box('pending_updates_overview_widget', 'dashboard', 'normal');
}
add_action('wp_dashboard_setup', 'remove_default_dashboard_widgets', 999);

/**
 * Add sane defaults dashboard widget
 */
function add_sane_defaults_widget() {
  wp_add_dashboard_widget(
    'sane_defaults_widget',
    'Sane Defaults',
    'render_sane_defaults_widget'
  );
}
add_action('wp_dashboard_setup', 'add_sane_defaults_widget');

/**
 * Filter menu quick search to only search post titles
 */
function filter_menu_quick_search($args) {
  if (isset($_POST['action']) && $_POST['action'] === 'menu-quick-search') {
    add_filter('posts_search', function ($search, $query) {
      global $wpdb;

      if (!empty($search) && isset($query->query_vars['s'])) {
        $search = $wpdb->prepare(" AND {$wpdb->posts}.post_title LIKE %s ", '%' . $wpdb->esc_like($query->query_vars['s']) . '%');
      }

      return $search;
    }, 10, 2);
  }

  return $args;
}
add_action('wp_ajax_menu-quick-search', 'filter_menu_quick_search', 1);

/**
 * Close comments, pingbacks and trackbacks in Settings > Discussion.
 */
function apply_discussion_defaults() {
  update_option('default_pingback_flag', 0);
  update_option('default_ping_status', 'closed');
  update_option('default_comment_status', 'closed');
  update_option('comment_registration', 1);
  update_option('close_comments_for_old_posts', 1);
  update_option('close_comments_days_old', 0);
  update_option('thread_comments', 0);
  update_option('comment_moderation', 1);
}

/**
 * Apply the discussion defaults once, the first time wp-admin loads.
 */
function set_discussion_settings() {
  if (get_option('default_pingback_flag') !== '0') {
    apply_discussion_defaults();
  }
}
add_action('admin_init', 'set_discussion_settings');

/**
 * Render sane defaults widget
 */
function render_sane_defaults_widget() {
  $nonce = wp_create_nonce('sane_defaults_nonce');
  $updated = get_transient('sane_defaults_updated');

  if ($updated) {
    echo '<div class="notice notice-success inline"><p>Settings updated successfully!</p></div>';
    delete_transient('sane_defaults_updated');
  }

  echo '<p>Click the button below to configure WordPress with sensible defaults:</p>';
  echo '<ul style="list-style: disc; padding-left: 20px;">';
  echo '<li>Disable comments system entirely</li>';
  echo '<li>Disable pingbacks and trackbacks</li>';
  echo '<li>Set all image sizes to 9999px (effectively disable resizing)</li>';
  echo '<li>Disable organized uploads into month/year folders</li>';
  echo '<li>Set permalink structure to Post name</li>';
  echo '<li>Set timezone to America/New_York</li>';
  echo '</ul>';
  echo '<form method="post" action="' . admin_url('admin-post.php') . '">';
  echo '<input type="hidden" name="action" value="update_sane_defaults">';
  echo '<input type="hidden" name="sane_defaults_nonce" value="' . $nonce . '">';
  echo '<button type="submit" class="button button-primary">Update Settings</button>';
  echo '</form>';
}

/**
 * Handle sane defaults update
 */
function handle_sane_defaults_update() {
  if (!isset($_POST['sane_defaults_nonce']) || !wp_verify_nonce($_POST['sane_defaults_nonce'], 'sane_defaults_nonce')) {
    wp_die('Security check failed');
  }

  if (!current_user_can('manage_options')) {
    wp_die('Unauthorized');
  }

  apply_discussion_defaults();

  update_option('thumbnail_size_w', 9999);
  update_option('thumbnail_size_h', 9999);
  update_option('thumbnail_crop', 0);
  update_option('medium_size_w', 9999);
  update_option('medium_size_h', 9999);
  update_option('large_size_w', 9999);
  update_option('large_size_h', 9999);
  update_option('uploads_use_yearmonth_folders', 0);

  update_option('permalink_structure', '/%postname%/');
  update_option('timezone_string', 'America/New_York');

  flush_rewrite_rules();

  set_transient('sane_defaults_updated', true, 30);

  wp_redirect(admin_url('index.php'));
  exit;
}
add_action('admin_post_update_sane_defaults', 'handle_sane_defaults_update');
