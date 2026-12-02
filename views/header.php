<header class="site-header">
  <a href="<?php echo esc_url($site_url); ?>" class="site-header__logo">
    <img src="<?php echo esc_url($theme_url . '/assets/img/logo.svg'); ?>" alt="<?php echo esc_attr($site_name); ?>" />
  </a>
  <?php if ($primary_nav) : ?>
  <nav class="site-header__nav">
    <ul class="site-header__nav-list">
      <?php foreach ($primary_nav as $item) : ?>
        <?php if ($item->menu_item_parent !== '0') {
          continue;
        } ?>
        <li class="site-header__nav-item <?php echo esc_attr(implode(' ', $item->classes)); ?>">
          <a href="<?php echo esc_url($item->url); ?>" class="site-header__nav-link">
            <?php echo esc_html($item->title); ?>
          </a>
          <?php $children = array_filter($primary_nav, function ($child) use ($item) {
            return $child->menu_item_parent == $item->db_id;
          }); ?>
          <?php if ($children) : ?>
            <ul class="site-header__nav-submenu">
              <?php foreach ($children as $child) : ?>
                <li class="site-header__nav-submenu-item <?php echo esc_attr(implode(' ', $child->classes)); ?>">
                  <a href="<?php echo esc_url($child->url); ?>" class="site-header__nav-submenu-link">
                    <?php echo esc_html($child->title); ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </nav>
  <?php endif; ?>
</header>
