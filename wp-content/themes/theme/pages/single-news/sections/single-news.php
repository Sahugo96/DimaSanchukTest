<?php
$blog_id = 50;
?>
<section class="single-news section">
  <div class="container">
    <div class="breadcrumbs">
      <ol class="breadcrumbs__list">
        <li class="breadcrumbs__list-item">
          <a class="breadcrumbs__list-link" href="<?= home_url(); ?>">Главная</a>
        </li>
        <li class="breadcrumbs__list-item">
          <a class="breadcrumbs__list-link" href="<?= get_permalink($blog_id); ?>">Все новости</a>
        </li>
        <li class="breadcrumbs__list-item">
          <span class="breadcrumbs__list-current"><?php the_title(); ?></span>
        </li>
      </ol>
    </div>

    <div class="single-news__content">
      <span class="single-news__date t3">
        
                <?php 
                  $custom_date = get_the_date('m');
                  $months_ru = array(
                      '01' => 'января',
                      '02' => 'февраля',
                      '03' => 'марта',
                      '04' => 'апреля',
                      '05' => 'мая',
                      '06' => 'июня',
                      '07' => 'июля',
                      '08' => 'августа',
                      '09' => 'сентября',
                      '10' => 'октября',
                      '11' => 'ноября',
                      '12' => 'декабря'
                  );

                  // Заменяем месяц на русский вариант
                  $custom_date = strtr($custom_date, $months_ru);
                  echo  get_the_date('d') . ' ' . $custom_date . ' ' . get_the_date('Y');
                ?>, <?= get_field('single-news_city'); ?></span>

      <h2 class="single-news__title h2"><?= the_title(); ?></h2>


      <?php
      $contents = get_field('single-news_content');


      if ($contents) {
        foreach ($contents as $content) {
          if ($content['acf_fc_layout'] == 'redactor') :
            $redactor = $content['redactor'];
      ?>
            <div class="single-news__content-block redactor">
              <?= $redactor; ?>
            </div>

          <?php
          elseif ($content['acf_fc_layout'] == 'img') :
            $image = $content['img'];
            $image = Image::get_image_attrs($image);
          ?>
            <div class="single-news__content-block">
              <img class="single-news__content-img lazyload--js" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?= $image['url']; ?>" data-srcset="<?= $image['srcset']; ?>" alt="<?= $image['alt']; ?>" data-sizes="<?= $image['sizes']; ?>">
            </div>

          <?php
          elseif ($content['acf_fc_layout'] == 'imgs') :
            $img_left = $content['img_left'];
            $img_left = Image::get_image_attrs($img_left);
            $img_right = $content['img_right'];
            $img_right = Image::get_image_attrs($img_right);
          ?>
            <div class="single-news__content-block">
              <div class="single-news__content-imgs">
                <img class="lazyload--js" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?= $img_left['url']; ?>" data-srcset="<?= $img_left['srcset']; ?>" alt="<?= $img_left['alt']; ?>" data-sizes="<?= $img_left['sizes']; ?>">

                <img class="lazyload--js" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?= $img_right['url']; ?>" data-srcset="<?= $img_right['srcset']; ?>" alt="<?= $img_right['alt']; ?>" data-sizes="<?= $img_right['sizes']; ?>">
              </div>
            </div>

          <?php
          elseif ($content['acf_fc_layout'] == 'video') :
            $preview = $content['preview'];
            $preview = Image::get_image_attrs($preview);
          ?>
            <div class="single-news__content-block">
              <div class="single-news__content-video video load-on-vissible--js" data-module="./modules/lazyLoad.js,./modules/video.js?version=1.0">
                <video class="video__iframe" src="<?= $content['video']['url']; ?>" loop playsinline controls></video>

                <img class="video__img lazyload--js" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?= $preview['url']; ?>" data-srcset="<?= $preview['srcset']; ?>" alt="<?= $preview['alt']; ?>" data-sizes="<?= $preview['sizes']; ?>">

                <svg class="video__btn" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="none">
                  <rect x="-0.825" y="0.825" width="62.35" height="62.35" rx="31.175" transform="matrix(-1 0 0 1 62.35 0)" stroke="white" stroke-width="1.65" />
                  <path d="M41.4496 32.0473C42.1829 32.4707 42.1829 33.5291 41.4496 33.9525L26.5996 42.5262C25.8663 42.9496 24.9496 42.4203 24.9496 41.5736L24.9496 24.4262C24.9496 23.5795 25.8663 23.0502 26.5996 23.4736L41.4496 32.0473Z" fill="white" />
                </svg>
              </div>
            </div>

          <?php
          elseif ($content['acf_fc_layout'] == 'blockquote') :
          ?>
            <div class="single-news__content-block">
              <blockquote class="single-news__content-blockquote" cite="<?= $content['blockquote_link']; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 79 63" fill="none">
                  <path d="M48.0753 63C47.5231 63 47.0753 62.5523 47.0753 62V41.7308C47.0753 32.7564 48.0673 24.9487 50.0514 18.3077C51.9875 11.8269 54.9543 5.85884 58.9517 0.403602C59.1383 0.148903 59.436 0 59.7518 0H76.9436C77.7778 0 78.2487 0.964087 77.749 1.63211C73.8354 6.86396 70.7353 12.243 68.4486 17.7692C66.0845 23.3147 64.827 28.5456 64.6763 33.4617C64.6594 34.0138 65.1087 34.4615 65.6609 34.4615H77.7294C78.2817 34.4615 78.7294 34.9092 78.7294 35.4615V62C78.7294 62.5523 78.2817 63 77.7294 63H48.0753ZM1 63C0.447715 63 0 62.5523 0 62V41.7308C0 32.9359 0.901827 25.2179 2.70548 18.5769C4.64165 11.9209 7.60845 5.86312 11.6059 0.403627C11.7924 0.14886 12.0901 0 12.4059 0H29.8682C30.7025 0 31.1733 0.964087 30.6736 1.63211C26.76 6.86396 23.6599 12.243 21.3733 17.7692C19.0091 23.3147 17.7517 28.5456 17.601 33.4617C17.5841 34.0138 18.0333 34.4615 18.5856 34.4615H30.6541C31.2064 34.4615 31.6541 34.9092 31.6541 35.4615V62C31.6541 62.5523 31.2064 63 30.6541 63H1Z" fill="#C19047" fill-opacity="0.1" />
                </svg>

                <p><cite><?= $content['blockquote_author']; ?></cite></p>

                <p>«<?= $content['blockquote_text']; ?>»</p>
              </blockquote>
            </div>

      <?php endif;
        }
      }
      ?>
    </div>

  </div>
</section>