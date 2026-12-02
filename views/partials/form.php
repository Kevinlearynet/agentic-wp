<?php
/**
 * Front-end form markup.
 *
 * Included by Kevinlearynet_Forms::render() with $slug, $form, $submitted,
 * $errors and $values in scope.
 */
?>
<div class="form" id="form">
  <?php if ($submitted) : ?>
  <div class="form__notice form__notice--success" role="status">
    <p><strong><?php echo esc_html($form['success']); ?></strong></p>
  </div>
  <?php endif; ?>

  <?php if ($errors) : ?>
  <div class="form__notice form__notice--error" role="alert">
    <p><strong>Please check the form below.</strong></p>
    <ul>
      <?php foreach (array_unique($errors) as $error) : ?>
      <li><?php echo esc_html($error); ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php endif; ?>

  <form class="form__form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
    <input type="hidden" name="action" value="<?php echo esc_attr(Kevinlearynet_Forms::ACTION); ?>">
    <input type="hidden" name="form" value="<?php echo esc_attr($slug); ?>">
    <input type="hidden" name="page_url" value="<?php echo esc_url(home_url(add_query_arg([], $GLOBALS['wp']->request))); ?>">
    <?php wp_nonce_field(Kevinlearynet_Forms::ACTION, 'agenticwp_form_nonce'); ?>

    <?php /* Honeypot: hidden from people, tempting to bots. */ ?>
    <div class="form__hp" aria-hidden="true">
      <label for="agenticwp-company-website">Company website</label>
      <input type="text" id="agenticwp-company-website" name="company_website" tabindex="-1" autocomplete="off" value="">
    </div>

    <div class="form__grid">
      <?php foreach ($form['fields'] as $name => $field) : ?>
        <?php
        $id = 'agenticwp-' . str_replace('_', '-', $name);
        $value = isset($values[$name]) ? $values[$name] : '';
        $wide = !empty($field['wide']) || $field['type'] === 'textarea';
        ?>
      <div class="form__field<?php echo $wide ? ' form__field--wide' : ''; ?>">
        <label class="form__label" for="<?php echo esc_attr($id); ?>">
          <?php echo esc_html($field['label']); ?>
          <?php if (!empty($field['required'])) : ?><span class="form__required" aria-hidden="true">*</span><?php endif; ?>
        </label>

        <?php if ($field['type'] === 'select') : ?>
        <select class="form__input form__select" id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>" <?php echo !empty($field['required']) ? 'required' : ''; ?>>
          <option value="">Select one</option>
          <?php foreach ($field['options'] as $option) : ?>
          <option value="<?php echo esc_attr($option); ?>" <?php selected($value, $option); ?>><?php echo esc_html($option); ?></option>
          <?php endforeach; ?>
        </select>

        <?php elseif ($field['type'] === 'textarea') : ?>
        <textarea class="form__input form__textarea" id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>" rows="6" <?php echo !empty($field['required']) ? 'required' : ''; ?>><?php echo esc_textarea($value); ?></textarea>

        <?php else : ?>
        <input
          class="form__input"
          type="<?php echo esc_attr($field['type']); ?>"
          id="<?php echo esc_attr($id); ?>"
          name="<?php echo esc_attr($name); ?>"
          value="<?php echo esc_attr($value); ?>"
          <?php echo !empty($field['autocomplete']) ? 'autocomplete="' . esc_attr($field['autocomplete']) . '"' : ''; ?>
          <?php echo !empty($field['required']) ? 'required' : ''; ?>
        >
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>

    <button type="submit" class="form__submit button"><?php echo esc_html($form['button']); ?></button>
  </form>
</div>
