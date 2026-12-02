<?php
/**
 * Enqueue theme CSS and JS.
 *
 * To add an asset, add one row to $frontend or $backend. Files are
 * cache-busted with filemtime() and skipped when missing.
 */
class Kevinlearynet_Enqueue {
  /**
   * Front end assets: handle => path relative to the theme root.
   *
   * @var array
   */
  private $frontend = [
    'agenticwp-theme-css' => '/assets/dist/theme.css',
    'agenticwp-theme-js' => '/assets/js/theme.js',
  ];

  /**
   * Admin and block editor assets: handle => path relative to the theme root.
   *
   * @var array
   */
  private $backend = [
    'agenticwp-editor-css' => '/assets/dist/editor.css',
    'agenticwp-admin-css' => '/assets/dist/admin.css',
    'agenticwp-admin-js' => '/assets/js/admin.js',
  ];

  /**
   * Hook the enqueue callbacks.
   */
  public function __construct() {
    add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_assets']);
    add_action('admin_enqueue_scripts', [$this, 'enqueue_backend_assets']);
  }

  /**
   * Enqueue front end CSS and JS.
   */
  public function enqueue_frontend_assets() {
    $this->enqueue($this->frontend);
  }

  /**
   * Enqueue admin and editor CSS and JS.
   */
  public function enqueue_backend_assets() {
    $this->enqueue($this->backend);
  }

  /**
   * Enqueue each existing file as a style (.css) or footer script (.js, depends on jQuery).
   *
   * @param array $assets handle => path relative to the theme root
   */
  private function enqueue($assets) {
    $theme_dir = get_stylesheet_directory();
    $theme_uri = get_stylesheet_directory_uri();

    foreach ($assets as $handle => $path) {
      if (!file_exists($theme_dir . $path)) {
        continue;
      }

      $version = filemtime($theme_dir . $path);

      if (str_ends_with($path, '.css')) {
        wp_enqueue_style($handle, $theme_uri . $path, [], $version);
      } else {
        wp_enqueue_script($handle, $theme_uri . $path, ['jquery'], $version, true);
      }
    }
  }
}

new Kevinlearynet_Enqueue();
