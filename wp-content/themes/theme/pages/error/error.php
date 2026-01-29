<?php defined('ABSPATH') || exit; ?>
<section class="error section">
  <div class="container">
    <div class="error__body">
      <div class="error__num">404</div>
  
      <div class="error__title h3"><?= get_field('error_title', 26); ?></div>
  
      <div class="error__text"><?= get_field('error_text', 26); ?></div>
  
      <a class="error__link default-btn" href="<?= esc_url(home_url()); ?>">
        <span><?= get_field('error_text_btn', 26); ?></span>
  
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 9 16" fill="none">
          <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
          <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
          <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
        </svg>
      </a>
    </div>
  </div>
</section>