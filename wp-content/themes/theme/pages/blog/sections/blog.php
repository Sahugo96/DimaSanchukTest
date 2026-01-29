<?php defined('ABSPATH') || exit; ?>
<?php
$blog_id = 48;

$more = 'Подробнее';
?>
<section class="blog blog--blog section">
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

    <div class="blog__items items">


      <?php
      $paged = get_query_var('paged') ? absint(get_query_var('paged')) : 1;

      $args = [
        'order' => 'DESC',
        'category_name' => 'blog', // Указываем слаг рубрики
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

          <a class="blog__item" href="<?= get_permalink(get_the_ID()); ?>">
            <div class="blog__item-image">
              <img class="lazyload--js" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?= esc_url($thumbnail_url); ?>" data-srcset="<?= esc_attr($thumbnail_srcset); ?>" alt="<?= the_title(); ?>">
            </div>

            <div class="blog__item-wrapper">
              <span class="blog__item-date">
                <?php
                $custom_date = get_the_date('m');
                $months_ru = array(
                  '01' => 'Январь',
                  '02' => 'Февраль',
                  '03' => 'Март',
                  '04' => 'Апрель',
                  '05' => 'Май',
                  '06' => 'Июнь',
                  '07' => 'Июль',
                  '08' => 'Август',
                  '09' => 'Сентябрь',
                  '10' => 'Октябрь',
                  '11' => 'Ноябрь',
                  '12' => 'Декабрь'
                );

                // Заменяем месяц на русский вариант
                $custom_date = strtr($custom_date, $months_ru);
                echo $custom_date . ' ' . get_the_date('d, Y');
                ?>
              </span>

              <div class="blog__item-title t1">
                <?= the_title(); ?>
              </div>

              <div class="blog__item-text t3">
                <?= get_field('single-news_pretext'); ?>
              </div>

              <div class="blog__item-more default-btn default-btn--white">
                <span><?= $more; ?></span>

                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 9 16" fill="none">
                  <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
                  <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
                  <path d="M1.33203 0.834961L7.25021 7.82551L1.33203 14.8161" stroke-width="1.49853" />
                </svg>
              </div>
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