<?php
/* Template Name: Junte-se a Nós */
get_header();
?>

<?php include(locate_template('/inc/components/internal-banner.php'));?>

<main class="join">
  <div class="container">
    <div class="join__grid">
      <?php  while (have_rows('j_itens') ) : the_row(); ?>
        <section class="join__grid__item">
          <div class="join__grid__item__title">
            <h3><?= get_sub_field('titulo') ?></h3>
          </div>
          <div class="join__grid__item__image">
            <?php $image = get_sub_field('imagem') ?>
            <img src="<?= $image['sizes']['medium'] ?>" alt="<?= $image['alt'] ?>" >
          </div>
          <div class="join__grid__item__content">
            <?= get_sub_field('texto') ?>
            <a href="<?= get_sub_field('link') ?>" class="btn btn--primary"><?= get_sub_field('botao') ?></a>
          </div>
        </section>
      <?php endwhile; ?>
    </div>

    <div class="join__contact">
      <h2>Entre em contato!</h2>
      <p>Clique abaixo e entre em contato conosco</p>
      <a href="/contato/" class="btn btn--primary">Conversar com o Criativos</a>
    </div>
  </div>

</main>

<?php get_footer(); ?>