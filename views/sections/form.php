<?php
/**
 * Section: Form
 */
$form_slug = !empty($section['form']) ? $section['form'] : 'contact'; ?>
<section class="section section--form" id="section-<?php echo esc_attr($index); ?>">
  <div class="section__inner section__inner--narrow">
    <?php if (!empty($section['eyebrow'])) : ?>
    <p class="section__eyebrow"><?php echo esc_html($section['eyebrow']); ?></p>
    <?php endif; ?>
    <?php if (!empty($section['heading'])) : ?>
    <h2 class="section__heading"><?php echo esc_html($section['heading']); ?></h2>
    <?php endif; ?>
    <?php if (!empty($section['lead_in'])) : ?>
    <p class="section__lead"><?php echo esc_html($section['lead_in']); ?></p>
    <?php endif; ?>
    <?php Kevinlearynet_Forms::render($form_slug); ?>
  </div>
</section>
