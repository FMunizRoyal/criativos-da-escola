<?php
/* Template Name: Sobre o Criativos */
get_header();
?>

<?php include(locate_template('/inc/components/internal-banner.php'));?>

<main class="about-cde">
  <section class="about-cde__content">
    <div class="container">
      <div class="about-cde__content__wrapper">
        <?php 
          if (have_posts()): 
              while (have_posts()):
                  the_post();
                  the_content();
              endwhile;
          endif; 
        ?>
      </div>
    </div>
  </section>

  <?php if( have_rows('n_itens')): ?>
    <section class="about-cde__numbers">
      <?php  while (have_rows('n_itens') ) : the_row(); ?>
        <div class="about-cde__numbers__item">
          <p><strong><?= get_sub_field('numero') ?></strong> <?= get_sub_field('texto') ?></p>
        </div>
      <?php endwhile; ?>
    </section>
  <?php endif; ?>

  <section class="about-cde__partners">
    <div class="container">
      <div class="about-cde__partners__grid">
        <div class="about-cde__partners__grid__title">
          <h2><?= get_field('p_titulo') ?></h2>
        </div>
        <div class="about-cde__partners__grid__content">
          <p><?= get_field('texto') ?> </p>
          <div class="about-cde__partners__grid__content__list">
            <div class="about-cde__partners__grid__content__list__item">
              <p>Institucional</p>
              <ul>
                <li>
                  <?php $image = get_field('p_institucional'); ?>
                  <img src="<?= $image['sizes']['thumbnail'] ?>" alt="<?= $image['alt'] ?>" >
                </li>
              </ul>
            </div>
            <?php if( have_rows('rede_de_ensino')): ?>
              <div class="about-cde__partners__grid__content__list__item">
                <p>Rede de Ensino</p>
                <ul>
                  <?php  while (have_rows('rede_de_ensino') ) : the_row(); ?>
                    <li>
                      <?php $image = get_sub_field('logo') ?>
                      <img src="<?= $image['sizes']['thumbnail'] ?>" alt="<?= $image['alt'] ?>" >
                    </li>
                  <?php endwhile; ?>
                </ul>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="about-cde__alana">
    <div class="container">
      <div class="about-cde__alana__grid">
        <div class="about-cde__alana__grid__text">
          <?= get_field('p_conteudo') ?>
        </div>
        <div class="about-cde__alana__grid__visit">
          <h2><?= get_field('ia_titulo') ?></h2>
          <?php if(!empty(get_field('legenda_botao'))): ?>
            <a href="<?= get_field('link_botao') ?>" target="_blank" class="btn btn--primary hide-mobile"><?= get_field('legenda_botao') ?></a>
          <?php endif; ?>
          <div class="about-cde__alana__grid__visit__alana hide-desk">
            <img src="<?= get_template_directory_uri(); ?>/assets/img/logo-alana-black.svg" alt="Logo Instituto Alana">
          </div>
        </div>

        <div class="about-cde__alana__grid__link hide-desk">
          <?php if(!empty(get_field('legenda_botao'))): ?>
            <a href="<?= get_field('link_botao') ?>" target="_blank" class="btn btn--primary"><?= get_field('legenda_botao') ?></a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
  
  <?php if(!empty(get_field('foto_equipe'))): ?>
  <section class="about-cde__team">
    <div class="container">
      <div class="about-cde__team__wrapper">
        <h2>Equipe</h2>
        <figure>
          <?php $image = get_field('foto_equipe') ?>
          <img src="<?= $image['sizes']['large'] ?>" alt="<?= $image['alt'] ?>" >
          <figcaption><?= get_field('legenda_da_foto') ?></figcaption>
        </figure>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <section class="about-cde__faq <?= empty(get_field('foto_equipe')) ?'about-cde__faq--margin' : ''; ?>">
    <div class="container">
      <div class="about-cde__faq__wrapper">
        <h2>Perguntas Frequentes</h2>
        <p>Possui alguma dúvida? Acesse semper ex in varius consectetur.</p>
        <a href="<?= home_url(); ?>/o-criativos/perguntas-frequentes/" class="btn btn--primary">Ir para Perguntas Frequentes</a>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>