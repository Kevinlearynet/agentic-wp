<?php
/**
 * Section: Stats
 */
$stats = $section['stats'] ?? []; ?>
<section class="section section--stats" id="section-<?php echo esc_attr($index); ?>">
  <div class="section__inner">
    <?php if (!empty($section['heading'])) : ?>
    <h2 class="section__heading"><?php echo esc_html($section['heading']); ?></h2>
    <?php endif; ?>
    <?php if ($stats) : ?>
    <dl class="stats">
      <?php foreach ($stats as $stat) : ?>
      <div class="stats__item">
        <dt class="stats__value"><?php echo esc_html($stat['value'] ?? ''); ?></dt>
        <dd class="stats__label"><?php echo esc_html($stat['label'] ?? ''); ?></dd>
      </div>
      <?php endforeach; ?>
    </dl>
    <?php endif; ?>
  </div>
</section>
