<?php
/**
 * Front-end Forms
 *
 * Submissions are stored in {$wpdb->prefix}form_submissions and emailed to the
 * site admin. Every submitted field lives in a single JSON column, so changing
 * a form's fields — or adding a second form — never means a schema change.
 *
 * Add a form by adding a key to self::forms(). Render it with the shortcode
 * [agenticwp_form form="contact"] or the "Form" flexible content section.
 */
class Kevinlearynet_Forms {
  const DB_VERSION = '1.0.0';

  const DB_VERSION_OPTION = 'agenticwp_forms_db_version';

  const ACTION = 'agenticwp_form';

  const MENU_SLUG = 'agenticwp-forms';

  const PER_PAGE = 20;

  /**
   * Submissions allowed per IP per hour.
   */
  const THROTTLE = 5;

  public function __construct() {
    add_action('after_setup_theme', [__CLASS__, 'install']);
    add_action('admin_post_' . self::ACTION, [__CLASS__, 'handle']);
    add_action('admin_post_nopriv_' . self::ACTION, [__CLASS__, 'handle']);
    add_action('admin_menu', [__CLASS__, 'menu']);
    add_action('admin_init', [__CLASS__, 'handle_delete']);
    add_shortcode('agenticwp_form', [__CLASS__, 'shortcode']);
    add_shortcode('contact_form', [__CLASS__, 'shortcode']);
  }

  /**
   * Table name.
   */
  public static function table() {
    global $wpdb;

    return $wpdb->prefix . 'form_submissions';
  }

  /**
   * Create or upgrade the submissions table.
   *
   * Only id, the form slug, the timestamp and delivery metadata are columns.
   * The answers themselves go into `fields` as JSON.
   */
  public static function install() {
    if (get_option(self::DB_VERSION_OPTION) === self::DB_VERSION) {
      return;
    }

    global $wpdb;

    $table = self::table();
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table (
      id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
      form varchar(50) NOT NULL DEFAULT 'contact',
      created_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
      status varchar(20) NOT NULL DEFAULT 'unread',
      fields json NOT NULL,
      ip varchar(45) NOT NULL DEFAULT '',
      user_agent varchar(255) NOT NULL DEFAULT '',
      page_url varchar(255) NOT NULL DEFAULT '',
      PRIMARY KEY  (id),
      KEY form_created (form, created_at),
      KEY status (status)
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);

    update_option(self::DB_VERSION_OPTION, self::DB_VERSION);
  }

  /**
   * Every form on the site, keyed by slug.
   *
   * Field types: text, email, tel, url, select, textarea. Add or remove fields
   * freely — nothing downstream is tied to a column.
   */
  public static function forms() {
    $forms = [
      'contact' => [
        'title' => 'Contact',
        'button' => 'Send message',
        'success' => 'Thanks — your message is in. We\'ll get back to you shortly.',
        'fields' => [
          'name' => ['label' => 'Name', 'type' => 'text', 'required' => true, 'autocomplete' => 'name'],
          'email' => ['label' => 'Email', 'type' => 'email', 'required' => true, 'autocomplete' => 'email'],
          'phone' => ['label' => 'Phone', 'type' => 'tel', 'required' => false, 'autocomplete' => 'tel'],
          'url' => ['label' => 'Website / URL', 'type' => 'url', 'required' => false, 'autocomplete' => 'url'],
          'company' => ['label' => 'Company', 'type' => 'text', 'required' => false, 'autocomplete' => 'organization'],
          'interest' => [
            'label' => 'Interest',
            'type' => 'select',
            'required' => true,
            'wide' => true,
            'options' => [
              'New project',
              'Existing site support',
              'Performance or SEO audit',
              'Ongoing maintenance',
              'Something else',
            ],
          ],
          'message' => ['label' => 'Message', 'type' => 'textarea', 'required' => true, 'wide' => true],
        ],
      ],
    ];

    /**
     * Filter the registered forms.
     *
     * @param array $forms
     */
    return apply_filters('agenticwp_forms', $forms);
  }

  /**
   * One form's definition, or null.
   *
   * @param string $slug
   */
  public static function form($slug) {
    $forms = self::forms();

    return isset($forms[$slug]) ? $forms[$slug] : null;
  }

  /**
   * Shortcode: [agenticwp_form form="contact"]
   *
   * @param array $atts
   */
  public static function shortcode($atts) {
    $atts = shortcode_atts(['form' => 'contact'], $atts, 'agenticwp_form');

    ob_start();
    self::render($atts['form']);

    return ob_get_clean();
  }

  /**
   * Render a form, with any success notice or validation errors from the
   * previous submission.
   *
   * @param string $slug
   */
  public static function render($slug = 'contact') {
    $form = self::form($slug);

    if (!$form) {
      return;
    }

    $submitted = isset($_GET['submitted']) && $_GET['submitted'] === '1';
    $errors = get_transient(self::error_key());
    $values = get_transient(self::values_key());

    if ($errors) {
      delete_transient(self::error_key());
    }

    if ($values) {
      delete_transient(self::values_key());
    }

    $errors = is_array($errors) ? $errors : [];
    $values = is_array($values) ? $values : [];

    include get_stylesheet_directory() . '/views/partials/form.php';
  }

  /**
   * Handle a submission: validate, store, notify, redirect back.
   */
  public static function handle() {
    $referer = wp_get_referer() ? wp_get_referer() : home_url('/');
    $slug = isset($_POST['form']) ? sanitize_key(wp_unslash($_POST['form'])) : 'contact';
    $form = self::form($slug);

    if (!$form || !isset($_POST['agenticwp_form_nonce']) || !wp_verify_nonce($_POST['agenticwp_form_nonce'], self::ACTION)) {
      self::fail($referer, ['That submission expired. Please try again.']);
    }

    // Honeypot: accept silently so bots see a success page.
    if (!empty($_POST['company_website'])) {
      wp_safe_redirect(add_query_arg('submitted', '1', $referer));
      exit;
    }

    $throttle_key = 'agenticwp_form_throttle_' . md5(self::ip());
    $attempts = (int) get_transient($throttle_key);

    if ($attempts >= self::THROTTLE) {
      self::fail($referer, ['Too many submissions from this connection. Please try again later.']);
    }

    set_transient($throttle_key, $attempts + 1, HOUR_IN_SECONDS);

    $values = [];
    $errors = [];

    foreach ($form['fields'] as $name => $field) {
      $raw = isset($_POST[$name]) ? wp_unslash($_POST[$name]) : '';

      switch ($field['type']) {
        case 'email':
          $value = sanitize_email($raw);
          break;
        case 'url':
          $value = esc_url_raw(trim($raw));
          break;
        case 'textarea':
          $value = sanitize_textarea_field($raw);
          break;
        default:
          $value = sanitize_text_field($raw);
      }

      // A malformed address survives as raw text but not as a sanitized one,
      // so check the raw value before calling the field empty.
      if ($field['type'] === 'email' && trim($raw) !== '' && !is_email($value)) {
        $errors[] = 'Please provide a valid email address.';
      } elseif ($field['type'] === 'url' && trim($raw) !== '' && $value === '') {
        $errors[] = 'Please provide a valid website address.';
      } elseif (!empty($field['required']) && $value === '') {
        $errors[] = $field['label'] . ' is required.';
      }

      if ($field['type'] === 'select' && $value !== '' && !in_array($value, $field['options'], true)) {
        $errors[] = 'Please choose a valid ' . strtolower($field['label']) . '.';
      }

      $values[$name] = $value;
    }

    if ($errors) {
      self::fail($referer, $errors, $values);
    }

    global $wpdb;

    $row = [
      'form' => $slug,
      'created_at' => current_time('mysql'),
      'status' => 'unread',
      'fields' => wp_json_encode($values),
      'ip' => self::ip(),
      'user_agent' => isset($_SERVER['HTTP_USER_AGENT'])
        ? substr(sanitize_text_field(wp_unslash($_SERVER['HTTP_USER_AGENT'])), 0, 255)
        : '',
      'page_url' => isset($_POST['page_url']) ? esc_url_raw(wp_unslash($_POST['page_url'])) : '',
    ];

    $inserted = $wpdb->insert(self::table(), $row);

    if ($inserted === false) {
      trigger_error('Form insert failed: ' . $wpdb->last_error);
      self::fail($referer, ['Something went wrong saving your message. Please try again.'], $values);
    }

    $row['id'] = $wpdb->insert_id;
    self::notify($row, $values, $form);

    wp_safe_redirect(add_query_arg('submitted', '1', $referer) . '#form');
    exit;
  }

  /**
   * Stash errors and values for the redirect back to the form, then bail.
   *
   * @param string $referer
   * @param array  $errors
   * @param array  $values
   */
  private static function fail($referer, $errors, $values = []) {
    set_transient(self::error_key(), $errors, 10 * MINUTE_IN_SECONDS);

    if ($values) {
      set_transient(self::values_key(), $values, 10 * MINUTE_IN_SECONDS);
    }

    wp_safe_redirect($referer . '#form');
    exit;
  }

  /**
   * Email the site admin.
   *
   * @param array $row    the stored row
   * @param array $values submitted field values
   * @param array $form   the form definition
   */
  public static function notify($row, $values, $form) {
    $recipient = get_option('admin_email');
    $name = isset($values['name']) ? $values['name'] : 'someone';

    $subject = sprintf('[%s] New %s submission from %s', get_bloginfo('name'), strtolower($form['title']), $name);

    $lines = [
      sprintf('A new %s submission came in on %s.', strtolower($form['title']), home_url('/')),
      '',
    ];

    foreach ($form['fields'] as $key => $field) {
      $value = isset($values[$key]) ? $values[$key] : '';

      if ($field['type'] === 'textarea') {
        $lines[] = $field['label'] . ':';
        $lines[] = $value !== '' ? $value : '—';
        $lines[] = '';

        continue;
      }

      $lines[] = $field['label'] . ': ' . ($value !== '' ? $value : '—');
    }

    $lines[] = '';
    $lines[] = 'Submitted: ' . $row['created_at'];
    $lines[] = 'Page: ' . ($row['page_url'] ? $row['page_url'] : '—');
    $lines[] = 'IP: ' . ($row['ip'] ? $row['ip'] : '—');
    $lines[] = '';
    $lines[] = 'View this submission: ' . admin_url('admin.php?page=' . self::MENU_SLUG . '&submission=' . (int) $row['id']);

    $headers = ['Content-Type: text/plain; charset=UTF-8'];

    if (!empty($values['email']) && is_email($values['email'])) {
      $headers[] = 'Reply-To: ' . $name . ' <' . $values['email'] . '>';
    }

    return wp_mail($recipient, $subject, implode("\n", $lines), $headers);
  }

  /**
   * Transient keys, scoped per visitor so validation state survives the
   * redirect back from admin-post.php without leaking between people.
   */
  private static function error_key() {
    return 'agenticwp_form_errors_' . md5(self::ip() . wp_get_session_token());
  }

  private static function values_key() {
    return 'agenticwp_form_values_' . md5(self::ip() . wp_get_session_token());
  }

  /**
   * Best-effort client IP.
   */
  private static function ip() {
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $key) {
      if (!empty($_SERVER[$key])) {
        $ip = explode(',', sanitize_text_field(wp_unslash($_SERVER[$key])));

        return trim($ip[0]);
      }
    }

    return '';
  }

  /**
   * Decode one row's JSON fields.
   *
   * @param array $row
   */
  public static function values($row) {
    $values = json_decode(isset($row['fields']) ? $row['fields'] : '', true);

    return is_array($values) ? $values : [];
  }

  /**
   * Count of unread submissions, for the menu bubble.
   */
  public static function unread_count() {
    global $wpdb;

    $table = self::table();

    return (int) $wpdb->get_var("SELECT COUNT(*) FROM $table WHERE status = 'unread'");
  }

  /**
   * Admin menu, with an unread bubble like Comments.
   */
  public static function menu() {
    $unread = self::unread_count();
    $label = 'Forms';

    if ($unread) {
      $label .= sprintf(
        ' <span class="awaiting-mod"><span class="pending-count">%d</span></span>',
        $unread
      );
    }

    add_menu_page(
      'Form Submissions',
      $label,
      'manage_options',
      self::MENU_SLUG,
      [__CLASS__, 'admin_page'],
      'dashicons-feedback',
      26
    );
  }

  /**
   * Delete one or many submissions, then bounce back to the list.
   */
  public static function handle_delete() {
    if (!isset($_REQUEST['page']) || $_REQUEST['page'] !== self::MENU_SLUG) {
      return;
    }

    $action = isset($_REQUEST['action']) ? sanitize_key($_REQUEST['action']) : '';
    $action2 = isset($_REQUEST['action2']) ? sanitize_key($_REQUEST['action2']) : '';

    if ($action !== 'delete' && $action2 !== 'delete') {
      return;
    }

    if (!current_user_can('manage_options')) {
      wp_die('You do not have permission to delete form submissions.');
    }

    global $wpdb;

    $table = self::table();
    $ids = [];

    if (!empty($_REQUEST['submission'])) {
      check_admin_referer('agenticwp_delete_submission');
      $ids = [(int) $_REQUEST['submission']];
    } elseif (!empty($_REQUEST['submissions'])) {
      check_admin_referer('bulk-submissions');
      $ids = array_map('intval', (array) $_REQUEST['submissions']);
    }

    $ids = array_filter($ids);

    if ($ids) {
      $placeholders = implode(',', array_fill(0, count($ids), '%d'));
      $wpdb->query($wpdb->prepare("DELETE FROM $table WHERE id IN ($placeholders)", $ids));
    }

    wp_safe_redirect(add_query_arg([
      'page' => self::MENU_SLUG,
      'deleted' => count($ids),
    ], admin_url('admin.php')));
    exit;
  }

  /**
   * Admin screen: the list, or a single submission.
   */
  public static function admin_page() {
    if (!current_user_can('manage_options')) {
      wp_die('You do not have permission to view form submissions.');
    }

    if (isset($_GET['submission'])) {
      self::admin_single((int) $_GET['submission']);

      return;
    }

    require_once __DIR__ . '/forms-list-table.class.php';

    $table = new Kevinlearynet_Forms_List_Table();
    $table->prepare_items();
    $deleted = isset($_GET['deleted']) ? (int) $_GET['deleted'] : 0;
    ?>
    <div class="wrap">
      <h1 class="wp-heading-inline">Form Submissions</h1>
      <hr class="wp-header-end">
      <?php if ($deleted) : ?>
      <div class="notice notice-success is-dismissible">
        <p><?php echo esc_html(sprintf('%d submission%s deleted.', $deleted, $deleted === 1 ? '' : 's')); ?></p>
      </div>
      <?php endif; ?>
      <?php $table->views(); ?>
      <form method="get">
        <input type="hidden" name="page" value="<?php echo esc_attr(self::MENU_SLUG); ?>">
        <?php if (!empty($_REQUEST['form'])) : ?>
        <input type="hidden" name="form" value="<?php echo esc_attr(sanitize_key(wp_unslash($_REQUEST['form']))); ?>">
        <?php endif; ?>
        <?php $table->search_box('Search submissions', 'agenticwp-forms'); ?>
        <?php $table->display(); ?>
      </form>
    </div>
    <?php
  }

  /**
   * Admin screen: one submission, marked read on view.
   *
   * @param int $id
   */
  private static function admin_single($id) {
    global $wpdb;

    $table = self::table();
    $row = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id = %d", $id), ARRAY_A);

    if (!$row) {
      echo '<div class="wrap"><h1>Submission not found</h1></div>';

      return;
    }

    if ($row['status'] === 'unread') {
      $wpdb->update($table, ['status' => 'read'], ['id' => $id]);
      $row['status'] = 'read';
    }

    $form = self::form($row['form']);
    $values = self::values($row);
    $labels = $form ? wp_list_pluck($form['fields'], 'label') : [];

    // Show fields in the order the form defines, then anything left over from
    // an older version of the form.
    if ($labels) {
      $ordered = [];

      foreach (array_keys($labels) as $key) {
        $ordered[$key] = isset($values[$key]) ? $values[$key] : '';
      }

      $values = $ordered + $values;
    }

    $delete_url = wp_nonce_url(
      admin_url('admin.php?page=' . self::MENU_SLUG . '&action=delete&submission=' . $id),
      'agenticwp_delete_submission'
    );
    ?>
    <div class="wrap">
      <h1 class="wp-heading-inline">Submission #<?php echo (int) $row['id']; ?></h1>
      <a href="<?php echo esc_url(admin_url('admin.php?page=' . self::MENU_SLUG)); ?>" class="page-title-action">Back to all</a>
      <a href="<?php echo esc_url($delete_url); ?>" class="page-title-action">Delete</a>
      <hr class="wp-header-end">

      <h2>Fields</h2>
      <table class="widefat striped" style="max-width:900px">
        <tbody>
          <?php foreach ($values as $key => $value) : ?>
          <tr>
            <th scope="row" style="width:220px">
              <?php echo esc_html(isset($labels[$key]) ? $labels[$key] : ucwords(str_replace('_', ' ', $key))); ?>
            </th>
            <td>
              <?php if ($key === 'email' && is_email($value)) : ?>
                <a href="mailto:<?php echo esc_attr($value); ?>"><?php echo esc_html($value); ?></a>
              <?php elseif (filter_var($value, FILTER_VALIDATE_URL)) : ?>
                <a href="<?php echo esc_url($value); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($value); ?></a>
              <?php else : ?>
                <?php echo $value !== '' ? nl2br(esc_html($value)) : '&mdash;'; ?>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <h2>Details</h2>
      <table class="widefat striped" style="max-width:900px">
        <tbody>
          <tr><th scope="row" style="width:220px">Form</th><td><?php echo esc_html($row['form']); ?></td></tr>
          <tr><th scope="row">Submitted</th><td><?php echo esc_html(date_i18n(get_option('date_format') . ' g:i a', strtotime($row['created_at']))); ?></td></tr>
          <tr><th scope="row">Page</th><td><?php echo $row['page_url'] ? '<a href="' . esc_url($row['page_url']) . '">' . esc_html($row['page_url']) . '</a>' : '&mdash;'; ?></td></tr>
          <tr><th scope="row">IP</th><td><?php echo esc_html($row['ip'] ? $row['ip'] : '—'); ?></td></tr>
          <tr><th scope="row">User agent</th><td><?php echo esc_html($row['user_agent'] ? $row['user_agent'] : '—'); ?></td></tr>
        </tbody>
      </table>

      <h2>Raw JSON</h2>
      <pre style="max-width:900px;overflow:auto;background:#fff;padding:14px;border:1px solid #c3c4c7"><?php
        echo esc_html(wp_json_encode(json_decode($row['fields'], true), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
      ?></pre>
    </div>
    <?php
  }
}

new Kevinlearynet_Forms();
