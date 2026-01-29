<?php defined('ABSPATH') || exit; ?>
<section class="contacts section load-on-vissible--js anim-section" data-module="./modules/animSection.js" id="contacts">
  <div class="container">
    <div class="contacts__top section-top">
      <h2 class="contacts__title h2"><?= get_field('contacts_title'); ?></h2>
    </div>

    <div class="contacts__inner">
      <div class="contacts__wrapper">
        <div class="contacts__item">
          <div class="contacts__item-title">Телефон:</div>

          <a class="contacts__tel" href="tel:<?= str_replace(['+', ' ', '(', ')', '-'], '', get_field('contacts_tel')); ?>"><?= get_field('contacts_tel'); ?></a>
        </div>

        <div class="contacts__item">
          <div class="contacts__item-title">Адрес:</div>

          <address class="contacts__address"><?= get_field('contacts_address'); ?></address>
        </div>

        <div class="contacts__social">
          <div class="contacts__social-title">Ищите нас в социальных сетях:</div>

          <?php get_template_part('modules/social/social'); ?>
        </div>
      </div>


<iframe class="contacts__map"
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2513.168888573699!2d4.358337076612745!3d51.05967077171432!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47c3ee616503f5b1%3A0x440aaa8fe7250e3f!2sDokter%20Persoonslaan%2033%2C%202830%20Willebroek%2C%20Belgium!5e0!3m2!1sen!2sbe!4v1723984000000!5m2!1sen!2sbe"
    style="border:0;" allowfullscreen="" loading="lazy"
    referrerpolicy="no-referrer-when-downgrade">
</iframe>

    </div>

  </div>
</section>