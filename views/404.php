<section class="lost">
  <div class="lost__scene" aria-hidden="true">
    <svg class="lost__svg" viewBox="0 0 640 360" role="img" preserveAspectRatio="xMidYMid meet">
      <defs>
        <linearGradient id="lost-sweep" x1="0" y1="0" x2="1" y2="0">
          <stop offset="0%" stop-color="#0000ff" />
          <stop offset="50%" stop-color="#00c07a" />
          <stop offset="100%" stop-color="#0000ff" />
        </linearGradient>
        <radialGradient id="lost-glow" cx="50%" cy="50%" r="50%">
          <stop offset="0%" stop-color="#00c07a" stop-opacity=".55" />
          <stop offset="100%" stop-color="#00c07a" stop-opacity="0" />
        </radialGradient>
      </defs>

      <!-- drifting starfield -->
      <g class="lost__stars">
        <circle cx="70" cy="60" r="2.5" /><circle cx="150" cy="120" r="1.5" />
        <circle cx="245" cy="45" r="2" /><circle cx="400" cy="80" r="1.5" />
        <circle cx="520" cy="55" r="2.5" /><circle cx="590" cy="130" r="2" />
        <circle cx="95" cy="280" r="2" /><circle cx="215" cy="325" r="1.5" />
        <circle cx="430" cy="300" r="2.5" /><circle cx="560" cy="265" r="1.5" />
      </g>

      <!-- glow behind the digits -->
      <circle class="lost__glow" cx="320" cy="180" r="150" fill="url(#lost-glow)" />

      <!-- the lost satellite, orbiting the zero -->
      <g class="lost__orbit">
        <g class="lost__satellite" transform="translate(320 62)">
          <rect x="-9" y="-9" width="18" height="18" rx="3" />
          <rect x="-26" y="-4" width="14" height="8" rx="2" />
          <rect x="12" y="-4" width="14" height="8" rx="2" />
          <line x1="0" y1="-9" x2="0" y2="-20" />
          <circle class="lost__satellite-ping" cx="0" cy="-22" r="3" />
        </g>
      </g>

      <!-- 404 -->
      <text class="lost__digits" x="320" y="215" text-anchor="middle">404</text>

      <!-- lost-signal wave -->
      <path class="lost__wave" d="M60 300 q40 -34 80 0 t80 0 t80 0 t80 0 t80 0 t80 0" fill="none" />
    </svg>
  </div>

  <div class="lost__copy">
    <h1 class="lost__title">Signal lost</h1>
    <p class="lost__text">
      The page you're after drifted out of orbit &mdash; moved, renamed, or never existed.
    </p>
    <div class="lost__actions">
      <a class="lost__button" href="<?php echo esc_url($site_url); ?>">Back to home base</a>
      <?php get_search_form(); ?>
    </div>
  </div>
</section>
