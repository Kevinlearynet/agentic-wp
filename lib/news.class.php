<?php
/**
 * News Post Type
 *
 * Third-party coverage. Items usually point at an article on the publication's
 * own site: when the External URL field is set, both the archive link and the
 * single URL send visitors there instead of rendering a local copy.
 *
 * The News archive at /news-press/ lists News and Press together.
 */
class Kevinlearynet_News {
  const ARCHIVE_SLUG = 'news-press';

  public function __construct() {
    add_action('init', [$this, 'register_post_type']);
    add_action('template_redirect', [$this, 'redirect_external']);
  }

  public function register_post_type() {
    register_post_type('news', [
      'labels' => [
        'name' => 'News',
        'singular_name' => 'News Item',
        'menu_name' => 'News',
        'name_admin_bar' => 'News Item',
        'add_new' => 'New News Item',
        'add_new_item' => 'New News Item',
        'edit_item' => 'Edit News Item',
        'new_item' => 'New News Item',
        'view_item' => 'View News Item',
        'search_items' => 'Search News',
        'not_found' => 'No news found',
        'not_found_in_trash' => 'No news found in Trash',
      ],
      'public' => true,
      'has_archive' => self::ARCHIVE_SLUG,
      'rewrite' => ['slug' => 'news', 'with_front' => false],
      'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields'],
      'menu_position' => 21,
      'menu_icon' => 'dashicons-rss',
      'show_in_rest' => true,
    ]);
  }

  /**
   * News and Press, newest first, for the /news-press/ archive.
   *
   * Run as a secondary query rather than through pre_get_posts: swapping
   * post_type on the main query empties the queried object, which drops
   * WordPress off archive-news.php and onto the generic archive template.
   *
   * @param int $paged current page number
   */
  public static function archive_query($paged = 1) {
    return new WP_Query([
      'post_type' => ['news', 'press'],
      'post_status' => 'publish',
      'posts_per_page' => (int) get_option('posts_per_page'),
      'paged' => max(1, (int) $paged),
      'orderby' => 'date',
      'order' => 'DESC',
      'ignore_sticky_posts' => true,
    ]);
  }

  /**
   * Send single News items to their External URL when one is set.
   */
  public function redirect_external() {
    if (!is_singular('news')) {
      return;
    }

    $url = self::external_url(get_the_ID());

    if ($url) {
      wp_redirect(esc_url_raw($url), 302);
      exit;
    }
  }

  /**
   * The External URL for a News item, or an empty string.
   *
   * @param int $post_id
   */
  public static function external_url($post_id) {
    if (get_post_type($post_id) !== 'news') {
      return '';
    }

    $url = function_exists('get_field')
      ? get_field('external_url', $post_id)
      : get_post_meta($post_id, 'external_url', true);

    return $url ? $url : '';
  }
}

new Kevinlearynet_News();
