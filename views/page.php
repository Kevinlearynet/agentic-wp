<article class="entry entry--page container">
  <header class="entry__header">
    <h1 class="entry__title"><?php echo esc_html($title); ?></h1>
  </header>

  <?php if ($thumbnail) : ?>
  <figure class="entry__media"><?php echo $thumbnail; ?></figure>
  <?php endif; ?>

  <div class="entry__content"><?php echo $content; ?></div>
</article>
