<article class="entry container">
  <header class="entry__header">
    <?php if (!empty($summary['category']['name'])) : ?>
    <a class="entry__category" href="<?php echo esc_url($summary['category']['url']); ?>"><?php echo esc_html($summary['category']['name']); ?></a>
    <?php endif; ?>
    <h1 class="entry__title"><?php echo esc_html($title); ?></h1>
    <div class="entry__byline">
      <span class="entry__author"><?php echo esc_html($summary['author']['name']); ?></span>
      <span class="entry__date"><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html($date); ?></time></span>
      <span class="entry__reading-time"><?php echo esc_html($reading_time); ?> min read</span>
    </div>
  </header>

  <?php if ($thumbnail) : ?>
  <figure class="entry__media"><?php echo $thumbnail; ?></figure>
  <?php endif; ?>

  <div class="entry__content"><?php echo $content; ?></div>

  <?php if ($previous || $next) : ?>
  <nav class="entry__nav" aria-label="Post navigation">
    <?php if ($previous) : ?>
    <a class="entry__nav-link entry__nav-link--prev" href="<?php echo esc_url($previous['url']); ?>">
      <span class="entry__nav-label">Previous</span>
      <span class="entry__nav-title"><?php echo esc_html($previous['title']); ?></span>
    </a>
    <?php endif; ?>
    <?php if ($next) : ?>
    <a class="entry__nav-link entry__nav-link--next" href="<?php echo esc_url($next['url']); ?>">
      <span class="entry__nav-label">Next</span>
      <span class="entry__nav-title"><?php echo esc_html($next['title']); ?></span>
    </a>
    <?php endif; ?>
  </nav>
  <?php endif; ?>
</article>
