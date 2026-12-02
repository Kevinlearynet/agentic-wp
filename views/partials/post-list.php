<?php
/**
 * Grid of post summaries. Expects $posts (array of AgenticWP\post_summary()).
 */
?>
<div class="post-list__posts">
  <?php foreach ($posts as $item) : ?>
  <a href="<?php echo esc_url($item['url']); ?>" class="post-list__item">
    <?php if ($item['img']['url']) : ?>
    <figure class="post-list__img">
      <img src="<?php echo esc_url($item['img']['url']); ?>" alt="<?php echo esc_attr($item['img']['alt']); ?>" loading="lazy">
    </figure>
    <?php endif; ?>
    <div class="post-list__details">
      <?php if (!empty($item['category']['name'])) : ?>
      <h3 class="post-list__category"><?php echo esc_html($item['category']['name']); ?></h3>
      <?php endif; ?>
      <h2 class="post-list__title"><?php echo esc_html($item['title']); ?></h2>
      <?php if ($item['excerpt']) : ?>
      <p class="post-list__excerpt"><?php echo esc_html(wp_trim_words($item['excerpt'], 24)); ?></p>
      <?php endif; ?>
      <div class="post-list__byline">
        <span class="post-list__author"><?php echo esc_html($item['author']['name']); ?></span>
        <span class="post-list__date"><?php echo esc_html($item['date']['published']); ?></span>
      </div>
    </div>
  </a>
  <?php endforeach; ?>
</div>
