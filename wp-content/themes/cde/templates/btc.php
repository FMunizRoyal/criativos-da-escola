<?php
/* Template Name: Be To Change */
get_header();

$paises = get_terms(
  array(
      'taxonomy'   => 'paises',
      'hide_empty' => false,
  )
);

$ods = get_terms(
  array(
      'taxonomy'   => 'ods',
      'hide_empty' => false,
  )
);

?>

<?php include(locate_template('/inc/components/internal-banner.php'));?>

<main class="btc <?= ICL_LANGUAGE_CODE !== 'pt-br' ? 'btc-margin' : ''?>">

  <div class="container">
    <section class="btc-nav">
      <p class="title">Idioma / Language</strong></p>
      <!-- <p class="title"><strong><?= __('Selecione o idioma desejado', 'criativos') ?></strong></p> -->
      <div class="dropdown">
        <p class="dropdown__selected">
          <?= getLang(ICL_LANGUAGE_CODE) ?>
        </p>
        <ul class="dropdown__list">
          <?php if(ICL_LANGUAGE_CODE !== 'pt-br'): ?>
            <li>
              <a href="<?= 'http://' . $_SERVER['HTTP_HOST'] . $uri_parts[0]; ?>/o-criativos/design-for-change/be-the-change/">
                Português
              </a>  
          </li>
          <?php endif; ?>
          <?php if(ICL_LANGUAGE_CODE !== 'en'): ?>
            <li>
              <a href="<?= 'http://' . $_SERVER['HTTP_HOST'] . $uri_parts[0]; ?>/o-criativos/design-for-change/be-the-change/?lang=en">
                English
              </a>  
          </li>
          <?php endif; ?>
          <?php if(ICL_LANGUAGE_CODE !== 'es'): ?>
            <li>
              <a href="<?= 'http://' . $_SERVER['HTTP_HOST'] . $uri_parts[0]; ?>/o-criativos/design-for-change/be-the-change/?lang=es">
                Español
              </a>  
          </li>
          <?php endif; ?>
        </ul>
      </div>
    </section>
  </div>

  <section class="btc-content">
    <div class="container">
      <div class="btc-content__wrapper">
        <div class="btc-content__text">
          <?= get_field('texto'); ?>
        </div>
        <figure class="btc-content__image">
          <?php $image = get_field('logo') ?>
          <img src="<?= $image['url']?>" alt="<?= $image['alt'] ?>" >
        </figure>
      </div>
    </div>
  </section>

  <section class="btc-numbers">
    <div class="container">
      <div class="btc-numbers__wrapper">
        <h2 class="title"><?= __('Destaques', 'criativos') ?></h2>
        <div class="btc-numbers__numbers">
            <?php while (have_rows('destaques') ) : the_row(); ?>
              <div class="btc-numbers__numbers__item">
                <p>
                  <?php if(get_sub_field('numero')): ?>
                    <strong><?= get_sub_field('numero'); ?></strong>
                  <?php endif; ?>
                  <?= get_sub_field('texto'); ?>
                </p>
              </div>
            <?php endwhile; ?>
        </div>
      </div>
    </div>
  </section>

  <?php if( have_rows('atracoes')): ?>
    <div class="btc-featured-title">
      <div class="container">
        <h2 class="title"><?= __('Confira as atrações!', 'criativos') ?></h2>
      </div>
    </div>
    <div class="btc-featured">
      <div class="container">
        <div class="btc-featured__list">
          <?php  while (have_rows('atracoes') ) : the_row(); ?>
            <section class="btc-featured__list__item">
              <div class="btc-featured__list__item__content">
                <div>
                  <h3><?= get_sub_field('titulo'); ?></h3>
                  <?php if(get_sub_field('descricao')): ?>
                    <p><?= get_sub_field('descricao'); ?></p>
                  <?php endif; ?>
                </div>
              </div>
              <figure class="btc-featured__list__item__image">
                <?php $image = get_sub_field('imagem') ?>
                <img src="<?= $image['sizes']['large'] ?>" alt="<?= $image['alt'] ?>" >
              </figure>
            </section>
          <?php endwhile; ?>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <section class="btc-posts">
    <div class="container">
      <div class="btc-posts__head">
        <h2 class="title"><?= get_field('titulo'); ?></h2>
        <p><?= get_field('subtitulo'); ?></p>
      </div>
    </div>

    <div class="filter">
      <div class="container">
        <p class="title"><?= __('Para cada nova busca, clique na opção', 'criativos') ?> <strong>"<?= __('Limpar Filtro', 'criativos') ?>"</strong></p>
        <form action="" class="filter__wrapper btc-filter">
          <label>
            <input type="text" placeholder="<?= __('Nome do projeto', 'criativos') ?>" id="search">
            <button type="submit"><i class="icon-search"></i></button>
          </label>
          <span class="filter__button hide-desk"></span>
          <label class="dropdown">
            <select name="" class="select2" data-filter="pais"  data-placeholder="<?= __('País', 'criativos') ?>">
              <option selected class="placeholdered" value=""></option>
              <?php foreach($paises as $pais): ?>
                <option value="<?=$pais->term_id ?>"><?=$pais->name ?></option>
              <?php endforeach ?>
            </select>
          </label>
          <label class="dropdown">
            <select name="" class="select2" data-filter="ods"  data-placeholder="ODS">
              <option selected class="placeholdered" value=""></option>
              <?php foreach($ods as $ods): ?>
                <option value="<?=$ods->term_id ?>"><?=$ods->name ?></option>
              <?php endforeach ?>
            </select>
          </label>
          <div class="filter__clear" data-clear>
            <p><?= __('Limpar Filtro', 'criativos') ?></p>
          </div>
        </form>
      </div>
    </div>
    
    <div class="container">
      <div class="btc-posts__grid">
        <?php
          $allPosts = get_posts(array(
              'post_type' => 'btc',
              'suppress_filters' => false,
              'orderby' => 'date',
              'order' => 'DESC',
              'post_status' => 'publish',
          ));
          $paises = get_posts(array(
            'paged' => 0,
            'suppress_filters' => false,
              'post_type' => 'btc',
              'posts_per_page' => 4,
              'orderby' => 'date',
              'order' => 'DESC',
              'post_status' => 'publish',
          ));
          foreach($paises as $post): 
            setup_postdata($post);
            include(locate_template('/inc/components/post-btc.php'));
          endforeach; 
        ?>
      </div>
      <?php if(count($allPosts) > 3): ?>
        <div class="btc-posts__loadmore">
          <a href="" class="btn btn--primary" data-loadmore="histories"><?= __('Carregar mais', 'criativos') ?></a>
        </div>
      <?php endif; ?>
    </div>

  </section>
</main>

<?php get_footer(); ?>