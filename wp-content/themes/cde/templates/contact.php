<?php
/* Template Name: Contato */
get_header();
?>

<?php include(locate_template('/inc/components/internal-banner.php'));?>

<main class="contact">
  <div class="container">
    <div class="contact__wrapper">
      <div class="contact__form">
        <?= do_shortcode('[contact-form-7 id="15065" title="Página de contato"]'); ?>
      </div>
      <aside class="contact__aside">
        <section class="contact__aside__item">
          <h3><?= get_field('ew_titulo'); ?></h3>
          <p><a href="mailto: <?= get_field('ew_titulo'); ?>"><?= get_field('ew_email'); ?></a></p>
          <p><strong>
            <i class="icon-whatsapp"></i> <a href="tel:<?= trim(get_field('ew_ddd').str_replace('-','', get_field('ew_telefone'))); ?>"> <small><?= get_field('ew_ddd'); ?></small> <?= get_field('ew_telefone'); ?></a>
          </strong></p>
        </section>
        <section class="contact__aside__item">
          <h3><?= get_field('i_titulo'); ?></h3>
          <?= get_field('i_texto'); ?>
        </section>
      </aside>
    </div>
  </div>
</main>

<?php get_footer(); ?>