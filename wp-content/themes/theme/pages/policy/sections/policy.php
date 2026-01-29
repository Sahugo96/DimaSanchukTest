<section class="policy section">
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

    <div class="policy__body">
      <h1 class="policy__title h1"><?= the_title(); ?></h1>

      <div class="policy__redactor redactor">
        <?= get_field('policy_content'); ?>
      </div>
    </div>

  </div>
</section>