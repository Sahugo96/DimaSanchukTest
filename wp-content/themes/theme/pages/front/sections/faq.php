<?php defined('ABSPATH') || exit; ?>
<section class="faq section load-on-vissible--js anim-section" data-module="./modules/faq.js,./modules/animSection.js" id="faq">
  <div class="container">
    <div class="faq__top section-top">
      <h2 class="faq__title h2"><?= get_field('faq_title'); ?></h2>
    </div>

    <ul class="faq__items">
      <?php
      $list = get_field('faq_items');

      foreach ($list as $elem) {
      ?>
        <li class="faq__item">
          <div class="faq__item-top">
            <span class="faq__item-question"><?= $elem['question']; ?></span>

            <span class="faq__item-btn">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 9 16" fill="none">
                <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
                <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
                <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
              </svg>
            </span>
          </div>

          <span class="faq__item-answer"><?= $elem['answer']; ?></span>
        </li>
      <?php
      }
      ?>
    </ul>

  </div>
</section>