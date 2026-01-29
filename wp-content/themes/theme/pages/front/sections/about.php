<?php defined('ABSPATH') || exit; ?>
<?php
$image = get_field('about_image');
$image = Image::get_image_attrs($image);
?>
<section class="about section load-on-vissible--js anim-section" data-module="./modules/animSection.js" id="about">
  <div class="container">
    <div class="about__top section-top">
      <h2 class="about__title h2"><?= get_field('about_title'); ?></h2>
    </div>

    <div class="about__inner">
      <div class="about__image">
        <img class="lazyload--js" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?= $image['url']; ?>" data-srcset="<?= $image['srcset']; ?>" alt="<?= $image['alt']; ?>" data-sizes="<?= $image['sizes']; ?>">
      </div>
      
      <div class="about__wrapper">
        <h3 class="about__subtitle h3"><?= get_field('about_subtitle'); ?></h3>
        <div class="about__text t3"><?= get_field('about_text'); ?></div>
      </div>
    </div>

  </div>
</section>