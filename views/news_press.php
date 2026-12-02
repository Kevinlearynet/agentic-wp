<section class="news-press container">
  <header class="news-press__head">
    <h1 class="news-press__title"><?php echo wp_kses_post($heading); ?></h1>
    <?php if ($lead_in) : ?>
    <p class="news-press__sub"><?php echo esc_html($lead_in); ?></p>
    <?php endif; ?>
  </header>

  <?php if ($items) : ?>
  <div class="news-press__list">
    <?php foreach ($items as $item) : ?>
    <article class="news-press__row news-press__row--<?php echo esc_attr($item['type_slug']); ?>">
      <div class="news-press__meta">
        <span class="news-press__type"><?php echo esc_html($item['type']); ?></span>
        <span class="news-press__date">
          <time datetime="<?php echo esc_attr($item['datetime']); ?>"><?php echo esc_html($item['date']); ?></time>
        </span>
      </div>
      <div class="news-press__body">
        <h2 class="news-press__headline">
          <a href="<?php echo esc_url($item['url']); ?>"<?php echo $item['external'] ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
            <?php echo esc_html($item['title']); ?>
            <?php if ($item['external']) : ?>
            <span class="news-press__external" aria-label="Opens on an external site">&#8599;</span>
            <?php endif; ?>
          </a>
        </h2>
        <?php if ($item['publication']) : ?>
        <p class="news-press__publication"><?php echo esc_html($item['publication']); ?></p>
        <?php endif; ?>
        <?php if ($item['excerpt']) : ?>
        <p class="news-press__excerpt"><?php echo esc_html($item['excerpt']); ?></p>
        <?php endif; ?>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
  <?php include __DIR__ . '/partials/pagination.php'; ?>
  <?php else : ?>
  <div class="no-posts">
    <h2 class="no-posts__title">Nothing published yet</h2>
    <p class="no-posts__desc">News coverage and press releases will appear here.</p>
  </div>
  <?php endif; ?>
</section>
