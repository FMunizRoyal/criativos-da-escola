<?php
/* Template Name: Apoio Educativo */
get_header();

$verbos = get_terms(
  array(
      'taxonomy'   => 'verbos',
      'hide_empty' => false,
  )
);

$principios = get_terms(
  array(
      'taxonomy'   => 'principios',
      'hide_empty' => false,
  )
);

$materiais = get_terms(
  array(
      'taxonomy'   => 'tipo_indicacao',
      'hide_empty' => false,
  )
);

$etapaEnsino = get_terms(
  array(
      'taxonomy'   => 'etapa_ensino',
      'hide_empty' => false,
  )
);
?>

<?php include(locate_template('/inc/components/internal-banner.php'));?>

<main class="educational-support">
  <div class="container">
    <div class="educational-support__content">
      <?php 
        if (have_posts()): 
            while (have_posts()):
                the_post();
                the_content();
            endwhile;
        endif; 
      ?>
    </div>

    <?php include(locate_template('/inc/components/comment.php'));?>

    <section class="educational-support__verbs" id="verbos">
      <div class="educational-support__verbs__wrapper">
        <div class="educational-support__verbs__text">
          <h2><?= get_field('v_titulo'); ?></h2>
          <div class="hide-desk">
            <?php $image = get_field('v_destaque'); ?>
            <img src="<?= $image['sizes']['large'] ?>" alt="<?= $image['alt'] ?>" >
          </div>
          <p><?= get_field('v_descricao'); ?></p>
        </div>
        <figure class="educational-support__verbs__image hide-mobile">
          <?php $image = get_field('v_destaque'); ?>
          <img src="<?= $image['sizes']['large'] ?>" alt="<?= $image['alt'] ?>" >
        </figure>
      </div>
      <?php if( have_rows('v_verbos')): ?>
        <div class="educational-support__verbs__list">
          <?php  while (have_rows('v_verbos') ) : the_row(); ?>
            <section class="educational-support__verbs__list__item" data-item="<?= strtolower(get_sub_field('titulo')) ?>">
              <div class="educational-support__verbs__list__item__head">
                <?php $image = get_sub_field('icone'); ?>
                <img src="<?= $image['sizes']['medium'] ?>" alt="<?= $image['alt'] ?>" >
                <h3><?= get_sub_field('titulo') ?></h3>
              </div>
              <?= get_sub_field('texto') ?>
              <a href="<?= get_sub_field('link') ?>" class="btn btn--outline-primary"><?= get_sub_field('botao') ?></a>
            </section>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>
    </section>

    <section class="educational-support__materials">
      <div class="educational-support__materials__wrapper">
        <h2><?= get_field('ma_titulo'); ?></h2>
        <?php if( have_rows('materiais')): ?>
          <div class="educational-support__materials__list">
            <?php  while (have_rows('materiais') ) : the_row(); ?>
              <section class="educational-support__materials__list__item">
                <figure>
                  <?php $image = get_sub_field('imagem'); ?>
                  <img src="<?= $image['sizes']['medium'] ?>" alt="<?= $image['alt'] ?>" >
                </figure>
                <div class="educational-support__materials__list__item__content">
                  <h3><?= get_sub_field('titulo') ?></h3>
                  <p><?= get_sub_field('texto') ?></p>
                  <a href="<?= get_sub_field('link') ?>" class="btn btn--primary"><?= get_sub_field('botao') ?></a>
                </div>
              </section>
            <?php endwhile; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
  </div>

  <section class="educational-support__indicate">
    <div class="container">
      <div class="educational-support__indicate__head">
        <h2><?= get_field('ci_titulo'); ?></h2>
        <?= get_field('ci_descricao'); ?>
      </div>
    </div>
    <div class="filter">
      <div class="container">
      <form action="" class="filter__wrapper educational-support__filter">
        <label class="dropdown">
          <select name="" class="select2" data-filter="principios" data-placeholder="Principios">
            <option selected class="placeholdered" value=""></option>
            <!-- <option value="all">TODOS</option> -->
            <?php foreach($principios as $principio): ?>
              <option value="<?=$principio->slug ?>"><?=$principio->name ?></option>
            <?php endforeach ?>
          </select>
        </label>
        <span class="filter__button hide-desk"></span>
        <label>
          <select name="" class="select2" data-filter="verbos" data-placeholder="Verbos">
            <option selected class="placeholdered" value=""></option>
            <!-- <option value="all">TODOS</option> -->
            <?php foreach($verbos as $verbo): ?>
              <option value="<?=$verbo->slug ?>"><?=$verbo->name ?></option>
            <?php endforeach ?>
          </select>
        </label>
        <label>
          <select name="" class="select2" data-filter="tipo_indicacao" data-placeholder="Tipo de Material">
            <option selected class="placeholdered" value=""></option>
            <!-- <option value="">TODOS</option> -->
            <?php foreach($materiais as $material): ?>
              <option value="<?=$material->slug ?>"><?=$material->name ?></option>
            <?php endforeach ?>
          </select>
        </label>
        <label class="dropdown">
          <select name="all" class="select2" data-filter="etapa_ensino" data-placeholder="Etapa de Ensino">
            <option value="" selected class="placeholdered"></option>
            <!-- <option value="">TODOS</option> -->
            <?php foreach($etapaEnsino as $etapa): ?>
              <option value="<?=$etapa->slug ?>"><?=$etapa->name ?></option>
            <?php endforeach ?>
          </select>
        </label>
        <div class="filter__clear" data-clear>
          <p>Limpar filtro</p>
        </div>
      </form>
      </div>
    </div>
    <div class="container">
      <div class="educational-support__indicate__posts">
        <?php
          $allPosts = get_posts(array(
              'post_type' => 'criativos-indica',
              'order' => 'DESC',
          ));
          $posts = get_posts(array(
              'post_type' => 'criativos-indica',
              'order' => 'DESC',
              'posts_per_page' => 3
          ));
          foreach($posts as $post): 
            setup_postdata($post);
            include(locate_template('/inc/components/post-indicate.php'));
          endforeach; 
        ?>
      </div>
      <?php if(count($allPosts) > 3): ?>
        <div class="educational-support__indicate__loadmore">
          <a href="" class="btn btn--primary btn--center" data-loadmore="indicate">Ver mais indicações</a>
        </div>
      <?php endif; ?>
    </div>
  </section>

</main>

<?php get_footer(); ?>