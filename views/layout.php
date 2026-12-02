<?php
/**
 * View wrapper: header, view, footer.
 *
 * $view_file is set by AgenticWP\render_view().
 */
include __DIR__ . '/header.php'; ?>
<main class="<?php echo esc_attr($main_class); ?>">
  <?php include $view_file; ?>
</main>
<?php include __DIR__ . '/footer.php';
