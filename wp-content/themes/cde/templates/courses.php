<?php
/* Template Name: Cursos */
get_header();
?>

<?php include(locate_template('/inc/components/internal-banner.php'));?>

<main class="courses">
  <div class="container2">
    <div class="courses__content">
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

  <?php if( have_rows('n_numeros')): ?>
    <section class="courses__numbers">
      <div class="container">
        <h2><?= get_field('n_titulo')?></h2>
        <div class="courses__numbers__list">
          <?php  while (have_rows('n_numeros') ) : the_row(); ?>
            <section class="courses__numbers__list__item">
              <h3><?= get_sub_field('numero') ?></h3>
              <p><?= get_sub_field('texto') ?></p>
            </section>
          <?php endwhile; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <div class="container">
    <?php include(locate_template('/inc/components/comment.php'));?>
  </div>
  

    <section class="courses__completed">
      <div class="container">
        <div class="courses__completed__wrapper">
          <div class="courses__completed__list">
            <h2>Cursos já realizados</h2>
            <div class="courses__completed__list__wrapper">
            <?php  while (have_rows('cursos') ) : the_row(); ?>
                <section class="courses__completed__list__item">
                  <h3><?= get_sub_field('titulo') ?></h3>
                  <hr>
                  <p>Redes e/ou organizações que já realizaram o curso</p>
                  <div class="courses__completed__list__item__partners">
                    <ul>
                      <?php  while (have_rows('parceiros') ) : the_row(); ?>
                        <li>
                          <?php $image = get_sub_field('logo') ?>
                          <img src="<?= $image['sizes']['medium'] ?>" alt="<?= $image['alt'] ?>" >
                        </li>
                      <?php endwhile; ?>
                    </ul>
                  </div>
                </section>
              <?php endwhile; ?>
            </div>
          </div>
          <div class="courses__completed__take">
            <h3><?= get_field('qf_titulo'); ?></h3>
            <?= get_field('qf_texto'); ?>
            <a href="<?= get_field('qf_link'); ?>" class="btn btn--primary"><?= get_field('qf_botao'); ?></a>
          </div>
        </div>
      </div>
    </section>

  <?php if( have_rows('fotos')): ?>
    <section class="single-project__gallery">
      <h2><i class="icon-foto"></i> Galeria de imagens</h2>
      <div class="single-project__gallery__list">
        <?php  while (have_rows('fotos') ) : the_row(); ?>
          <figure>
            <?php $image = get_sub_field('foto'); ?>
            <img src="<?= $image['sizes']['large'] ?>" alt="<?= $image['alt'] ?>" >
            <?php if(!empty($image['caption'])): ?>
              <figcaption><?= $image['caption']; ?></figcaption>
          <?php endif; ?>
          </figure>
        <?php endwhile; ?>
      </div>
    </section>
  <?php endif; ?>

</main>

<?php get_footer(); ?>