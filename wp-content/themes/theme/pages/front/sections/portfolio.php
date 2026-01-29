<?php defined('ABSPATH') || exit; ?>

<script src="<?= THEME_PATH; ?>/assets/js/libs/swiper.min.js"></script>


<section class="portfolio section splide load-on-vissible--js"
  aria-label="Splide portfolio"
  data-module="./modules/splideInitPortfolio.js?version=1.31"
  data-css="<?= THEME_PATH; ?>/assets/css/libs/swiper.min.css" id="portfolio">

  <div class="container load-on-vissible--js" data-module="" data-css="<?= THEME_PATH; ?>/assets/css/libs/fancybox.css">
    <div class="portfolio__top section-top">
      <h2 class="portfolio__title h2"><?= get_field('portfolio_title'); ?></h2>

      <div class="portfolio__arrows arrows splide__arrows">
        <button class="arrows__arrow arrows__arrow--prev swiper-button-prev">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 9 16" fill="none">
            <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
            <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
            <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
          </svg>
        </button>

        <button class="arrows__arrow arrows__arrow--next swiper-button-next">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 9 16" fill="none">
            <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
            <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
            <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
          </svg>
        </button>
      </div>
    </div>
  </div>

  <div class="portfolio__swiper swiper">
    <ul class="portfolio__items swiper-wrapper">
      <?php
      $list = get_field('portfolio_items');

      foreach ($list as $elem) {
        $image = $elem['image'];
        $image = Image::get_image_attrs($image);
      ?>
        <li class="portfolio__item swiper-slide">
          <div class="portfolio__item-image">
            <!-- <img class="lazyload--js" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?= $image['url']; ?>" data-srcset="<?= $image['srcset']; ?>" alt="<?= $image['alt']; ?>" data-sizes="<?= $image['sizes']; ?>"> -->
            <img src="<?= $image['url']; ?>" alt="<?= $image['alt']; ?>" data-fancybox="portfolio">
          </div>

          <div class="portfolio__item-title"><?= $elem['title']; ?></div>
        </li>
      <?php
      }
      ?>
    </ul>
  </div>
</section>