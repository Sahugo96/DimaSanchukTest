<?php defined('ABSPATH') || exit; ?>
<?php
$image_desk = get_field('banner__image_desk');
$image_desk = Image::get_image_attrs($image_desk);
$image = get_field('banner__image');
$image = Image::get_image_attrs($image);
$image_mob = get_field('banner__image_mob');
$image_mob = Image::get_image_attrs($image_mob);
$items = get_field('banner_items');
//ID страницы опций Темы
// $option_id = Get::option_id();
//Перевод
// $option_id = Get::lang_attr('English', 'Английский');
?>
<section class="banner section load-on-vissible--js anim-section" data-module="./modules/animSection.js">
   <div class="banner__body">

      <div class="banner__image">
         <!-- <img class="desk lazyload--js" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?= $image_desk['url']; ?>" data-srcset="<?= $image_desk['srcset']; ?>" alt="<?= $image_desk['alt']; ?>" data-sizes="<?= $image_desk['sizes']; ?>">
         <img class="tab lazyload--js" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?= $image['url']; ?>" data-srcset="<?= $image['srcset']; ?>" alt="<?= $image['alt']; ?>" data-sizes="<?= $image['sizes']; ?>">
         <img class="mob lazyload--js" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?= $image_mob['url']; ?>" data-srcset="<?= $image_mob['srcset']; ?>" alt="<?= $image_mob['alt']; ?>" data-sizes="<?= $image_mob['sizes']; ?>"> -->
         <img class="desk" src="<?= $image_desk['url']; ?>" alt="<?= $image_desk['alt']; ?>">
         <img class="tab" src="<?= $image['url']; ?>" alt="<?= $image['alt']; ?>">
         <img class="mob" src="<?= $image_mob['url']; ?>" alt="<?= $image_mob['alt']; ?>">
      </div>

      <div class="banner__wrapper">
         <h1 class="banner__title h1"><span><?= get_field('banner_title'); ?></span></h1>

         <div class="banner__text t1"><span><?= get_field('banner_text'); ?></span></div>

         <a href="<?= get_permalink(48); ?>" class="banner__link default-btn">
            <span><?= get_field('banner_text_btn'); ?></span>

            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 9 16" fill="none">
               <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
               <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
               <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
            </svg>
         </a>
      </div>

   </div>
   <?php
   if ($items) {
   ?>
      <div class="banner__bottom">
         <div class="banner__bottom-inner">
            <?php
            foreach ($items as $item) {
            ?>
               <span class="banner__bottom-item"><?= $item['text']; ?></span>
            <?php
            }
            ?>
            <?php
            foreach ($items as $item) {
            ?>
               <span class="banner__bottom-item"><?= $item['text']; ?></span>
            <?php
            }
            ?>
         </div>
      </div>
   <?php
   }
   ?>
</section>


<?php
//Слайдер
// get_template_part('modules/sliders/slider'); 
?>