<?php
/**
 * Section-by-section page built from the ACF flexible content field.
 *
 * Falls back to the editor content when no sections have been added yet.
 */
if (function_exists('have_rows') && have_rows('sections')) {
  AgenticWP\render_sections('sections');

  return;
} ?>
<section class="entry container">
  <h1 class="entry__title"><?php echo esc_html($title); ?></h1>
  <div class="entry__content"><?php echo $content; ?></div>
  <p class="section-empty">No sections yet &mdash; add them under <strong>Page Sections</strong> in the editor sidebar.</p>
</section>
