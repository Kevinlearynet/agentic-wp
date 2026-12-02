<section class="container">
  <div class="post-list">
    <header class="archive__header">
      <h1 class="post-list__h1"><?php echo esc_html(wp_strip_all_tags($heading)); ?></h1>
      <?php if ($description) : ?>
      <div class="archive__description"><?php echo wp_kses_post($description); ?></div>
      <?php endif; ?>
      <p class="archive__count"><?php echo esc_html(sprintf('%d %s', $total, _n('entry', 'entries', $total))); ?></p>
    </header>
    <?php if ($posts) : ?>
      <?php include __DIR__ . '/partials/post-list.php'; ?>
      <?php include __DIR__ . '/partials/pagination.php'; ?>
    <?php else : ?>
      <div class="no-posts">
        <h2 class="no-posts__title">Nothing in this archive</h2>
        <p class="no-posts__desc">Try another category or head back to the <a href="<?php echo esc_url($site_url); ?>">homepage</a>.</p>
      </div>
    <?php endif; ?>
  </div>
</section>
