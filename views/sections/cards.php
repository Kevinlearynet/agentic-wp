<?php
/**
 * Section: Cards
 */
$cards = $section['cards'] ?? [];
$columns = (int) ($section['columns'] ?? 3); ?>
<section class="section section--cards" id="section-<?php echo esc_attr($index); ?>">
  <div class="section__inner">
    <?php if (!empty($section['heading'])) : ?>
    <h2 class="section__heading"><?php echo esc_html($section['heading']); ?></h2>
    <?php endif; ?>
    <?php if (!empty($section['lead_in'])) : ?>
    <p class="section__lead"><?php echo esc_html($section['lead_in']); ?></p>
    <?php endif; ?>
    <?php if ($cards) : ?>
    <div class="cards cards--<?php echo esc_attr($columns); ?>">
      <?php foreach ($cards as $card) : ?>
        <?php $card_link = AgenticWP\link_parts($card['link'] ?? null); ?>
        <?php $tag = $card_link ? 'a' : 'div'; ?>
        <<?php echo $tag; ?> class="card"<?php echo $card_link ? ' href="' . esc_url($card_link['url']) . '"' : ''; ?>>
          <?php if (!empty($card['image'])) : ?>
          <figure class="card__media">
            <img src="<?php echo esc_url($card['image']['url']); ?>" alt="<?php echo esc_attr($card['image']['alt']); ?>" loading="lazy">
          </figure>
          <?php endif; ?>
          <div class="card__body">
            <h3 class="card__title"><?php echo esc_html($card['title'] ?? ''); ?></h3>
            <?php if (!empty($card['text'])) : ?>
            <p class="card__text"><?php echo esc_html($card['text']); ?></p>
            <?php endif; ?>
            <?php if ($card_link) : ?>
            <span class="card__link"><?php echo esc_html($card_link['title']); ?> &rarr;</span>
            <?php endif; ?>
          </div>
        </<?php echo $tag; ?>>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
