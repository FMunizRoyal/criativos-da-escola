<?php
/* Template Name: Histórias */
get_header();

$themes = get_terms(
  array(
      'taxonomy'   => 'histories_themes',
      'hide_empty' => false,
  )
);

$ods = get_terms(
  array(
      'taxonomy'   => 'ods',
      'hide_empty' => false,
  )
);

$etapa_de_ensino = get_terms(
  array(
      'taxonomy'   => 'etapa_ensino',
      'hide_empty' => false,
  )
);

?>

<?php include(locate_template('/inc/components/internal-banner.php'));?>

<main class="histories">
  <?php if(!empty(get_field('h_destaque'))): ?>
    <div class="histories__featured">
      <div class="container">
        <div class="histories__featured__list">
          <?php
            $ids = get_field('h_destaque');
            if(count($ids) < 5){
                $morePosts = get_posts(array(
                  'numberposts' => 5 - count($ids) ,
                  'post_type' => 'historia',
                  'fields' => 'ids',
                  'exclude' => $ids,
                  'order' => 'DESC'
                ));
                $ids = array_merge($ids, $morePosts);
            };
            $posts = get_posts(array(
                'post_type' => 'historia',
                'include' => $ids,
                'order' => 'DESC'
            ));
            foreach($posts as $post): 
              setup_postdata($post) 
          ?>
            <section class="histories__featured__list__item">
              <div class="histories__featured__list__item__content">
                <div>
                  <h3><?= $post->post_title; ?></h3>
                  <?php if(get_field('resumo', $post->ID)): ?>
                    <p><?= get_field('resumo', $post->ID)?></p>
                  <?php endif; ?>
                </div>
                <a href="<?= get_permalink($post->ID); ?>" class="btn btn--white">Ler sobre</a>
              </div>
              <figure class="histories__featured__list__item__image">
                <?php $image = get_field('s_destaque', $post->ID) ?>
                <img src="<?= $image['sizes']['large'] ?>" alt="<?= $image['alt'] ?>" >
              </figure>
            </section>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <section class="histories__posts">
    <div class="container">
      <h2>Conheça mais histórias</h2>
    </div>
    <div class="filter">
      <div class="container">
        <form action="" class="filter__wrapper histories__filter">
          <label>
            <input type="text" placeholder="Nome da história" id="search">
            <button type="submit"><i class="icon-search"></i></button>
          </label>
          <span class="filter__button hide-desk"></span>
          <!-- <label class="dropdown">
            <select name="" class="select2-course_years">
              <option></option>
            </select>
          </label> -->

          <label class="dropdown">
            <select name="" class="select2" data-filter="course_years"  data-placeholder="Etapa de Ensino">
              <option selected class="placeholdered" value=""></option>
              <?php foreach($etapa_de_ensino as $etapa_de_ensino): ?>
                <option value="<?=$etapa_de_ensino->slug ?>"><?=$etapa_de_ensino->name ?></option>
              <?php endforeach ?>
            </select>
          </label>
          <label class="dropdown">
            <select name="" class="select2-schools">
              <option></option>
            </select>
          </label>
          <label class="dropdown">
            <select name="" class="select2-uf">
              <option></option>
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
          <label class="dropdown">
            <select name="" class="select2" data-filter="themes"  data-placeholder="Temas">
              <option selected class="placeholdered" value=""></option>
              <?php foreach($themes as $theme): ?>
                <option value="<?=$theme->slug ?>"><?=$theme->name ?></option>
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
      <div class="histories__posts__grid">
        <?php
          $allPosts = get_posts(array(
              'post_type' => 'historia',
              'order' => 'DESC',
          ));
          $ids_histories = get_field('h_posts');
          $histories = get_posts(array(
              'post_type' => 'historia',
              'order' => 'DESC',
              'posts_per_page' => 3,
          ));
          foreach($histories as $post): 
            setup_postdata($post);
            include(locate_template('/inc/components/post-history.php'));
          endforeach; 
        ?>
      </div>
      <?php if(count($allPosts) > 3): ?>
        <div class="histories__posts__loadmore">
          <a href="" class="btn btn--primary" data-loadmore="histories">Carregar mais histórias</a>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>