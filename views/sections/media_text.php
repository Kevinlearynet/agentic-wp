<?php
/**
 * Section: Media + text
 */
$link = AgenticWP\link_parts($section['link'] ?? null);
$position = $section['media_position'] ?? 'left';
$image = $section['image'] ?? null; ?>
<section class="section section--media-text section--media-<?php echo esc_attr($position); ?>" id="section-<?php echo esc_attr($index); ?>">
  <div class="section__inner section--media-text__grid">
    <?php if ($image) : ?>
    <figure class="section--media-text__media">
      <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" loading="lazy">
    </figure>
    <?php endif; ?>
    <div class="section--media-text__body">
      <?php if (!empty($section['eyebrow'])) : ?>
      <p class="section__eyebrow"><?php echo esc_html($section['eyebrow']); ?></p>
      <?php endif; ?>
      <?php if (!empty($section['heading'])) : ?>
      <h2 class="section__heading"><?php echo esc_html($section['heading']); ?></h2>
      <?php endif; ?>
      <div class="section__richtext"><?php echo wp_kses_post($section['text'] ?? ''); ?></div>
      <?php if ($link) : ?>
      <a class="button" href="<?php echo esc_url($link['url']); ?>" target="<?php echo esc_attr($link['target']); ?>"><?php echo esc_html($link['title']); ?></a>
      <?php endif; ?>
    </div>
  </div>
</section>
