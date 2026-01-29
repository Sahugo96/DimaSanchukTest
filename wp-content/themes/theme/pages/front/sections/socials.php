<?php defined('ABSPATH') || exit; ?>
<section class="socials section">
  <div class="container">
    <div class="socials__top section-top">
      <h2 class="socials__title h2"><?= get_field('socials_title'); ?></h2>
    </div>

    <ul class="socials__items">
      <?php
      $list = get_field('socials_items');

      foreach ($list as $elem) {
        $image = $elem['image'];
        $image = Image::get_image_attrs($image);
        $image_mob = $elem['image_mob'];
        $image_mob = Image::get_image_attrs($image_mob);
      ?>
        <li class="socials__item">
          <div class="socials__item-image">
            <img class="desk lazyload--js" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?= $image['url']; ?>" data-srcset="<?= $image['srcset']; ?>" alt="<?= $image['alt']; ?>" data-sizes="<?= $image['sizes']; ?>">
            <img class="mob lazyload--js" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?= $image_mob['url']; ?>" data-srcset="<?= $image_mob['srcset']; ?>" alt="<?= $image_mob['alt']; ?>" data-sizes="<?= $image_mob['sizes']; ?>">
          </div>

          <a class="socials__item-link default-btn default-btn--white" href="<?= $elem['link']['url']; ?>">
            <span><?= $elem['link']['title']; ?></span>

            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 9 16" fill="none">
              <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
              <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
              <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
            </svg>
          </a>
        </li>
      <?php
      }
      ?>
    </ul>

  </div>
</section>