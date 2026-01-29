<?php

$call_img = get_field('call_img', 26);
$call_img = Image::get_image_attrs($call_img);



$tel = 'Телефон';
$socials = 'Соцсети';
?>
<section class="call section">
  <div class="container">
    <div class="call__inner">
      <div class="call__left">
        <h2 class="call__title h2"><?= get_field('call_title', 26); ?></h2>

        <div class="call__text t1"><?= get_field('call_text', 26); ?></div>

        <?php
        get_template_part('modules/forms/form');
        ?>
      </div>



      <img class="call__img lazyload--js" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?= $call_img['url']; ?>" data-srcset="<?= $call_img['srcset']; ?>" alt="<?= $call_img['alt']; ?>" data-sizes="<?= $call_img['sizes']; ?>">
    </div>
  </div>

</section>