<section class="container">
  <div class="post-list">
    <header class="archive__header">
      <h1 class="post-list__h1">Search results for &ldquo;<?php echo esc_html($search_query); ?>&rdquo;</h1>
      <p class="archive__count"><?php echo esc_html(sprintf('%d %s', $total, _n('match', 'matches', $total))); ?></p>
      <?php get_search_form(); ?>
    </header>
    <?php if ($posts) : ?>
      <?php include __DIR__ . '/partials/post-list.php'; ?>
      <?php include __DIR__ . '/partials/pagination.php'; ?>
    <?php else : ?>
      <div class="no-posts">
        <h2 class="no-posts__title">No matches</h2>
        <p class="no-posts__desc">Nothing turned up for that search. Try a different phrase.</p>
      </div>
    <?php endif; ?>
  </div>
</section>
