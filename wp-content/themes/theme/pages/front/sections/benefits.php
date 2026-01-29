<section class="benefits section" id="benefits">
  <div class="container">
    <ul class="benefits__items">
      <?php
      $list = get_field('benefits_items');

      foreach ($list as $elem) {
          $image = $elem['image'];
          $image = Image::get_image_attrs($image);
      ?>
        <li class="benefits__item">
          <div class="benefits__item-wrapper">
            <span class="benefits__item-title"><?= $elem['title']; ?></span>

          <span class="benefits__item-text"><?= $elem['text']; ?></span>
          </div>

          <img class="benefits__item-img lazyload--js" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" data-src="<?= $image['url']; ?>" data-srcset="<?= $image['srcset']; ?>" alt="<?= $image['alt']; ?>" data-sizes="<?= $image['sizes']; ?>">
        </li>
      <?php
      }
      ?>
    </ul>

    
  <?php
  //Форма
  // get_template_part('modules/forms/formUG'); 
  ?>
  </div>
</section>