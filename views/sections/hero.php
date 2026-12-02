<?php
/**
 * Section: Hero
 */
$link = AgenticWP\link_parts($section['link'] ?? null);
$align = $section['alignment'] ?? 'left';
$image = $section['image'] ?? null; ?>
<section class="section section--hero section--<?php echo esc_attr($align); ?>" id="section-<?php echo esc_attr($index); ?>">
  <?php if ($image) : ?>
  <div class="section--hero__bg">
    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
  </div>
  <?php endif; ?>
  <div class="section__inner">
    <?php if (!empty($section['eyebrow'])) : ?>
    <p class="section__eyebrow"><?php echo esc_html($section['eyebrow']); ?></p>
    <?php endif; ?>
    <h1 class="section--hero__title"><?php echo esc_html($section['title'] ?? ''); ?></h1>
    <?php if (!empty($section['lead_in'])) : ?>
    <p class="section--hero__lead"><?php echo esc_html($section['lead_in']); ?></p>
    <?php endif; ?>
    <?php if ($link) : ?>
    <a class="button" href="<?php echo esc_url($link['url']); ?>" target="<?php echo esc_attr($link['target']); ?>"><?php echo esc_html($link['title']); ?></a>
    <?php endif; ?>
  </div>
</section>
