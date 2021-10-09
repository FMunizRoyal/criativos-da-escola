<?php
/* Template Name: Sobre o Desafio */
get_header();
?>

<?php include(locate_template('/inc/components/internal-banner.php'));?>

<main class="about-desafio">
  <div class="container">
    <section class="about-desafio__content">
      <div class="about-desafio__content__text">
        <?= get_field('p_conteudo') ?>
      </div>      
      <div class="about-desafio__content__title">
        <?php if(!empty(get_field('p_botao'))): ?>
          <h2><?= get_field('p_titulo') ?></h2>
          <a href="<?= get_field('p_link_botao') ?>" target="_blank" class="btn btn--secondary"><?= get_field('p_botao') ?></a>
        <?php else: ?>
          <h2></h2>
        <?php endif; ?>
      </div>
    </section>

    <section class="about-desafio__participate">
      <h2><?= get_field('qp_titulo') ?></h2>
      <?= get_field('qp_conteudo') ?>
    </section>

    <?php if( have_rows('premios')): ?>
      <section class="about-desafio__awards">
        <h2>
          <i class="icon-premios"></i>
          Prêmios
        </h2>
        <div class="about-desafio__awards__carrossel">
          <?php  while (have_rows('premios') ) : the_row(); ?>
            <section class="about-desafio__awards__carrossel__item">
              <figure>
                  <?php $image = get_sub_field('foto') ?>
                  <img src="<?= $image['sizes']['large'] ?>" alt="<?= $image['alt'] ?>" >
              </figure>
              <h4><?= get_sub_field('titulo') ?></h4>
            </section>
          <?php endwhile; ?>
        </div>
      </section>
    <?php endif; ?>

    <?php if( have_rows('c_conteudo')): ?>
      <div class="about-desafio__list">
        <?php  while (have_rows('c_conteudo') ) : the_row(); ?>
          <section class="about-desafio__list__item">
            <h3><?= get_sub_field('titulo') ?></h3>
            <div>
              <?= get_sub_field('texto') ?>
            </div>
          </section>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>

    <div class="about-desafio__links">
      <section class="about-desafio__links__item">
        <span>
          <img src="<?= get_template_directory_uri(); ?>/assets/img/elements/sobre-desafio/regulamento.svg" alt="">
          <h4>Regulamento</h4>
        </span>
        <a href="<?= home_url(); ?>/desafio/regulamento/" class="btn btn--primary btn--full">Ler Regulamento</a>
      </section>
      <section class="about-desafio__links__item">
        <span>
          <img src="<?= get_template_directory_uri(); ?>/assets/img/elements/sobre-desafio/edicoes.svg" alt="">
          <h4>Últimas Edições</h4>
        </span>
        <a href="<?= home_url(); ?>/desafio/edicoes-anteriores/" class="btn btn--primary btn--full">Acessar Últimas Edições</a>
      </section>
      <section class="about-desafio__links__item">
        <span>
          <img src="<?= get_template_directory_uri(); ?>/assets/img/elements/sobre-desafio/faq.svg" alt="">
          <h4>Dúvidas sobre o Desafio</h4>
        </span>
        <a href="<?= home_url(); ?>/desafio/duvidas-sobre-o-desafio/" class="btn btn--primary btn--full">Ver Perguntas Frequentes</a>
      </section>
    </div>
  </div>
</main>

<?php get_footer(); ?>