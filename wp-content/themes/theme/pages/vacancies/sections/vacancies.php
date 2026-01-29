<?php defined('ABSPATH') || exit; ?>
<?php
$vacancies_id = 48;

$more = 'Подробнее';
?>
<section class="vacancies vacancies--vacancies section">
  <div class="container">

    <div class="breadcrumbs">
      <ol class="breadcrumbs__list">
        <li class="breadcrumbs__list-item">
          <a class="breadcrumbs__list-link" href="<?= home_url(); ?>">Главная</a>
        </li>
        <li class="breadcrumbs__list-item">
          <span class="breadcrumbs__list-current"><?php the_title(); ?></span>
        </li>
      </ol>
    </div>

    <div class="vacancies__items items">
      

      <?php
      $paged = get_query_var('paged') ? absint(get_query_var('paged')) : 1;

      $args = [
        'order' => 'DESC',
        'category_name' => 'vacancies', // Указываем слаг рубрики
        'posts_per_page' => -1,    // Получить все записи
        'paged' => $paged // Добавлен параметр пагинации
      ];

      $query = new WP_Query($args);

      // Проверяем, есть ли записи
      if ($query->have_posts()) {
        while ($query->have_posts()) {
          $query->the_post();

          if (has_post_thumbnail()) {
            $thumbnail_id = get_post_thumbnail_id();

            $thumbnail_url = wp_get_attachment_image_url($thumbnail_id, 'full');
            $thumbnail_srcset = wp_get_attachment_image_srcset($thumbnail_id, 'full');
          }
      ?>

          <a class="vacancies__item" href="<?= get_permalink(get_the_ID()); ?>">
            <div class="vacancies__item-wrapper">
              <div class="vacancies__item-title">
                <?= the_title(); ?>
              </div>
              
              <div class="vacancies__item-cost"><?= get_field('vacance_cost'); ?></div>
            
              <div class="vacancies__item-text">
                <?= the_content(); ?>
              </div>

              <ul class="vacancies__item-list">
                <?php
                $list = get_field('vacance_items');

                foreach ($list as $elem) {
                  $icon = $elem['icon'];
                  $icon = Image::get_image_attrs($icon);
                  $icon_white = $elem['icon_white'];
                  $icon_white = Image::get_image_attrs($icon_white);
                ?>
                  <li class="vacancies__item-elem">
                    <img class="icon" src="<?= $icon['url']; ?>" alt="<?= $icon['alt']; ?>">
                    <img class="icon icon_white" src="<?= $icon_white['url']; ?>" alt="<?= $icon_white['alt']; ?>">

                    <span><?= $elem['text']; ?></span>
                  </li>
                <?php
                }
                ?>
              </ul>

              <div class="vacancies__item-more default-btn default-btn--white">
                <span><?= $more; ?></span>

                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 9 16" fill="none">
                  <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
                  <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
                  <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
                </svg>
              </div>
            </div>
            
            <div class="vacancies__item-image">

              <img class="lazyload--js" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?= esc_url($thumbnail_url); ?>" data-srcset="<?= esc_attr($thumbnail_srcset); ?>" alt="<?= the_title(); ?>">
            </div>
          </a>
      <?php
        }
        wp_reset_postdata(); // Восстанавливаем глобальные данные запроса
      }
      ?>
    </div>

    

      <div class="vacancies__more more load-on-vissible--js" data-module="./modules/moreBtn.js">
        <span>Показать еще</span>  
        
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 9 16" fill="none">
          <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
          <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
          <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
        </svg>
    </div>

  </div>
</section>