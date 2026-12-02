<?php
/**
 * Section: Rich text
 */
$width = $section['width'] ?? 'narrow'; ?>
<section class="section section--richtext" id="section-<?php echo esc_attr($index); ?>">
  <div class="section__inner section__inner--<?php echo esc_attr($width); ?>">
    <?php if (!empty($section['heading'])) : ?>
    <h2 class="section__heading"><?php echo esc_html($section['heading']); ?></h2>
    <?php endif; ?>
    <div class="section__richtext"><?php echo wp_kses_post($section['content'] ?? ''); ?></div>
  </div>
</section>
