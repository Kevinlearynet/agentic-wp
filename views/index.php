<section class="container">
  <div class="post-list">
    <h1 class="post-list__h1"><?php echo esc_html($heading); ?></h1>
    <?php if ($posts) : ?>
      <?php include __DIR__ . '/partials/post-list.php'; ?>
      <?php include __DIR__ . '/partials/pagination.php'; ?>
    <?php else : ?>
      <div class="no-posts">
        <h2 class="no-posts__title">Nothing here yet&hellip;</h2>
        <p class="no-posts__desc">No published posts found.</p>
      </div>
    <?php endif; ?>
  </div>
</section>
