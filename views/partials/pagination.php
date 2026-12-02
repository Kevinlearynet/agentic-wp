<?php
/**
 * Numbered pagination. Expects $pagination (array of link markup).
 */
if (empty($pagination)) {
  return;
} ?>
<nav class="pagination" aria-label="Pagination">
  <?php foreach ($pagination as $link) : ?>
    <?php echo wp_kses_post($link); ?>
  <?php endforeach; ?>
</nav>
