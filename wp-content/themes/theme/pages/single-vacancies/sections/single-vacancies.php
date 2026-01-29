<?php
$vacancies_id = 48;
?>
<section class="single-vacancies section">
  <div class="container">
    <div class="breadcrumbs">
      <ol class="breadcrumbs__list">
        <li class="breadcrumbs__list-item">
          <a class="breadcrumbs__list-link" href="<?= home_url(); ?>">Главная</a>
        </li>
        <li class="breadcrumbs__list-item">
          <a class="breadcrumbs__list-link" href="<?= get_permalink($vacancies_id); ?>">Все вакансии</a>
        </li>
        <li class="breadcrumbs__list-item">
          <span class="breadcrumbs__list-current"><?php the_title(); ?></span>
        </li>
      </ol>
    </div>

    <div class="single-vacancies__inner">
      <div class="single-vacancies__top">
        <h2 class="single-vacancies__title h2"><?= the_title(); ?></h2>

        <div class="single-vacancies__cost t1"><?= get_field('vacance_cost'); ?></div>
      </div>

      <ul class="single-vacancies__list">
        <?php
        $list = get_field('vacance_items');

        foreach ($list as $elem) {
          $icon = $elem['icon'];
          $icon = Image::get_image_attrs($icon);
        ?>
          <li class="single-vacancies__list-elem">
            <img src="<?= $icon['url']; ?>" alt="<?= $icon['alt']; ?>">

            <span><?= $elem['text']; ?></span>
          </li>
        <?php
        }
        ?>
      </ul>

      <?php
      if (has_post_thumbnail()) {
        $thumbnail_id = get_post_thumbnail_id();
        $thumbnail_url = wp_get_attachment_image_url($thumbnail_id, 'full');
        $thumbnail_srcset = wp_get_attachment_image_srcset($thumbnail_id, 'full');
      ?>
        <div class="single-vacancies__images">
          <div class="single-vacancies__images-thumbnail">
            <img class="lazyload--js" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?= esc_url($thumbnail_url); ?>" data-srcset="<?= esc_attr($thumbnail_srcset); ?>" alt="<?= the_title(); ?>">
          </div>


          <div class="single-vacancies__images-wrapper">
            <?php
            $images = get_field('vacance_images');

            foreach ($images as $elem) {
              $image = $elem['image'];
              $image = Image::get_image_attrs($image);
            ?>
              <div class="single-vacancies__images-img">
                <img class="lazyload--js" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?= $image['url']; ?>" data-srcset="<?= $image['srcset']; ?>" alt="<?= $image['alt']; ?>" data-sizes="<?= $image['sizes']; ?>">
              </div>
            <?php
            }
            ?>

          </div>
        </div>
      <?php
      }
      ?>

      <div class="single-vacancies__bottom">
        <div class="single-vacancies__about">
          <div class="single-vacancies__bottom-title t1">Описание</div>

          <div class="redactor">
            <?= get_field('vacance_about'); ?>
          </div>
        </div>

        <div class="single-vacancies__condition">
          <div class="single-vacancies__bottom-title t1">Условия</div>

          <div class="redactor">
            <?= get_field('vacance_сondition'); ?>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>