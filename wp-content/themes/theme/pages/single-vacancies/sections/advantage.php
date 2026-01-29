<?php defined('ABSPATH') || exit; ?>
<section class="advantage section">
  <div class="container">
    <div class="advantage__top section-top">
      <h2 class="advantage__title h2"><?= get_field('advantage_title'); ?></h2>
    </div>

    <ul class="advantage__items">
      <?php
      $list = get_field('advantage_items');

      foreach ($list as $elem) {
      ?>
        <li class="advantage__item">
          <span class="advantage__item-num"></span>
          <span class="advantage__item-title"><?= $elem['title']; ?></span>

          <span class="advantage__item-text"><?= $elem['text']; ?></span>
        </li>
      <?php
      }
      ?>
    </ul>

  </div>
</section>