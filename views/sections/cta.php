<?php
/**
 * Section: Call to action
 */
$link = AgenticWP\link_parts($section['link'] ?? null);
$style = $section['style'] ?? 'solid'; ?>
<section class="section section--cta section--cta-<?php echo esc_attr($style); ?>" id="section-<?php echo esc_attr($index); ?>">
  <div class="section__inner section--cta__inner">
    <div>
      <h2 class="section--cta__heading"><?php echo esc_html($section['heading'] ?? ''); ?></h2>
      <?php if (!empty($section['text'])) : ?>
      <p class="section--cta__text"><?php echo esc_html($section['text']); ?></p>
      <?php endif; ?>
    </div>
    <?php if ($link) : ?>
    <a class="button button--invert" href="<?php echo esc_url($link['url']); ?>" target="<?php echo esc_attr($link['target']); ?>"><?php echo esc_html($link['title']); ?></a>
    <?php endif; ?>
  </div>
</section>
