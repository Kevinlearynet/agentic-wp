<?php
/**
 * Form submissions list table.
 *
 * Uses core's WP_List_Table so the screen behaves like the Posts list:
 * sortable columns, row actions, bulk actions, search and pagination.
 *
 * Columns are read out of each row's JSON, so a form can gain or lose fields
 * without touching this class.
 */
if (!class_exists('WP_List_Table')) {
  require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

class Kevinlearynet_Forms_List_Table extends WP_List_Table {
  public function __construct() {
    parent::__construct([
      'singular' => 'submission',
      'plural' => 'submissions',
      'ajax' => false,
    ]);
  }

  public function get_columns() {
    return [
      'cb' => '<input type="checkbox" />',
      'name' => 'Name',
      'email' => 'Email',
      'company' => 'Company',
      'interest' => 'Interest',
      'form' => 'Form',
      'created_at' => 'Submitted',
    ];
  }

  public function get_sortable_columns() {
    return [
      'form' => ['form', false],
      'created_at' => ['created_at', true],
    ];
  }

  public function no_items() {
    echo 'No form submissions yet.';
  }

  public function get_bulk_actions() {
    return ['delete' => 'Delete'];
  }

  /**
   * "All (n)" plus one link per registered form.
   */
  protected function get_views() {
    global $wpdb;

    $table = Kevinlearynet_Forms::table();
    $current = isset($_REQUEST['form']) ? sanitize_key(wp_unslash($_REQUEST['form'])) : '';
    $base = admin_url('admin.php?page=' . Kevinlearynet_Forms::MENU_SLUG);
    $total = (int) $wpdb->get_var("SELECT COUNT(*) FROM $table");

    $views = [
      'all' => sprintf(
        '<a href="%s"%s>All <span class="count">(%d)</span></a>',
        esc_url($base),
        $current === '' ? ' class="current"' : '',
        $total
      ),
    ];

    foreach (Kevinlearynet_Forms::forms() as $slug => $form) {
      $count = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $table WHERE form = %s", $slug));

      $views[$slug] = sprintf(
        '<a href="%s"%s>%s <span class="count">(%d)</span></a>',
        esc_url(add_query_arg('form', $slug, $base)),
        $current === $slug ? ' class="current"' : '',
        esc_html($form['title']),
        $count
      );
    }

    return $views;
  }

  /**
   * Query rows, honouring the form filter, search, ordering and paging.
   */
  public function prepare_items() {
    global $wpdb;

    $table = Kevinlearynet_Forms::table();
    $per_page = Kevinlearynet_Forms::PER_PAGE;
    $offset = ($this->get_pagenum() - 1) * $per_page;

    $where = [];
    $params = [];

    $form = isset($_REQUEST['form']) ? sanitize_key(wp_unslash($_REQUEST['form'])) : '';
    if ($form !== '') {
      $where[] = 'form = %s';
      $params[] = $form;
    }

    $search = isset($_REQUEST['s']) ? trim(wp_unslash($_REQUEST['s'])) : '';
    if ($search !== '') {
      // The answers are JSON text, so a LIKE across the column covers every field.
      $where[] = 'fields LIKE %s';
      $params[] = '%' . $wpdb->esc_like($search) . '%';
    }

    $where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $allowed_orderby = ['form', 'created_at', 'id'];
    $orderby = isset($_REQUEST['orderby']) && in_array($_REQUEST['orderby'], $allowed_orderby, true)
      ? $_REQUEST['orderby']
      : 'created_at';
    $order = isset($_REQUEST['order']) && strtolower($_REQUEST['order']) === 'asc' ? 'ASC' : 'DESC';

    $count_sql = "SELECT COUNT(*) FROM $table $where_sql";
    $total_items = (int) ($params
      ? $wpdb->get_var($wpdb->prepare($count_sql, $params))
      : $wpdb->get_var($count_sql));

    $sql = "SELECT * FROM $table $where_sql ORDER BY $orderby $order LIMIT %d OFFSET %d";
    $this->items = $wpdb->get_results(
      $wpdb->prepare($sql, array_merge($params, [$per_page, $offset])),
      ARRAY_A
    );

    $this->set_pagination_args([
      'total_items' => $total_items,
      'per_page' => $per_page,
      'total_pages' => (int) ceil($total_items / $per_page),
    ]);

    $this->_column_headers = [$this->get_columns(), [], $this->get_sortable_columns()];
  }

  public function column_cb($item) {
    return sprintf('<input type="checkbox" name="submissions[]" value="%d" />', (int) $item['id']);
  }

  /**
   * Name column carries the row actions, like post titles do.
   */
  public function column_name($item) {
    $values = Kevinlearynet_Forms::values($item);
    $name = isset($values['name']) ? $values['name'] : '';

    $view_url = admin_url('admin.php?page=' . Kevinlearynet_Forms::MENU_SLUG . '&submission=' . (int) $item['id']);
    $delete_url = wp_nonce_url(
      admin_url('admin.php?page=' . Kevinlearynet_Forms::MENU_SLUG . '&action=delete&submission=' . (int) $item['id']),
      'agenticwp_delete_submission'
    );

    $unread = $item['status'] === 'unread'
      ? ' <span class="agenticwp-unread" style="display:inline-block;margin-left:6px;padding:1px 7px;border-radius:9px;background:#d63638;color:#fff;font-size:10px;font-weight:600;letter-spacing:.04em;text-transform:uppercase;vertical-align:middle">Unread</span>'
      : '';

    $actions = [
      'view' => sprintf('<a href="%s">View</a>', esc_url($view_url)),
      'delete' => sprintf(
        '<a href="%s" class="submitdelete" onclick="return confirm(\'Delete this submission?\')">Delete</a>',
        esc_url($delete_url)
      ),
    ];

    return sprintf(
      '<strong><a class="row-title" href="%s">%s</a></strong>%s%s',
      esc_url($view_url),
      esc_html($name !== '' ? $name : '(no name)'),
      $unread,
      $this->row_actions($actions)
    );
  }

  public function column_email($item) {
    $values = Kevinlearynet_Forms::values($item);
    $email = isset($values['email']) ? $values['email'] : '';

    return $email
      ? sprintf('<a href="mailto:%1$s">%1$s</a>', esc_attr($email))
      : '&mdash;';
  }

  public function column_form($item) {
    $form = Kevinlearynet_Forms::form($item['form']);

    return esc_html($form ? $form['title'] : $item['form']);
  }

  public function column_created_at($item) {
    return esc_html(date_i18n(
      get_option('date_format') . ' g:i a',
      strtotime($item['created_at'])
    ));
  }

  /**
   * Everything else comes out of the JSON by column name.
   */
  public function column_default($item, $column_name) {
    $values = Kevinlearynet_Forms::values($item);

    return isset($values[$column_name]) && $values[$column_name] !== ''
      ? esc_html($values[$column_name])
      : '&mdash;';
  }
}
