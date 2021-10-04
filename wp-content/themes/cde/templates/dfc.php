<?php
/* Template Name: Design for Change */
get_header();
?>

<?php include(locate_template('/inc/components/internal-banner.php'));?>

<main class="dfc">
  <section class="dfc__content">
    <div class="container">
      <div class="dfc__content__wrapper">
        <div class="dfc__content__text">
          <?php 
            if (have_posts()): 
                while (have_posts()):
                    the_post();
                    the_content();
                endwhile;
            endif; 
          ?>
        </div>
        <div class="dfc__content__button">
            <figure>
              <?php $image = get_field('btc_logo') ?>
              <img src="<?= $image['url']?>" alt="<?= $image['alt'] ?>" >
            </figure>
            <?php if(get_field('btc_link')):?>
              <a href="<?= get_field('btc_link')['url']; ?>" class="btn btn--secondary"><?= get_field('btc_link')['title']; ?></a>
            <?php endif ?>
        </div>
      </div>
    </div>
    <?php if(get_field('dfc_texto')): ?>
      <div class="container">
        <?= get_field('dfc_texto'); ?>
      </div>
    <?php endif; ?>
  </section>

  <?php if( have_rows('v_itens')): ?>
    <section class="dfc__verbs">
      <div class="container">
        <div class="dfc__verbs__wrapper">
          <div class="container2">
            <ul>
              <?php  while (have_rows('v_itens') ) : the_row(); ?>
                <li>
                  <a href="/apoio-educativo/?data=<?= 
strtolower(get_sub_field('titulo')); ?>">
                    <?php $image = get_sub_field('imagem') ?>
                    <img src="<?= $image['url']?>" alt="<?= $image['alt'] ?>" >
                    <p><?= get_sub_field('titulo') ?></p>
                  </a>
                </li>
              <?php endwhile; ?>
            </ul>
          </div>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <section class="dfc__ods">
    <div class="container">
      <div class="dfc__ods__grid">
        <div class="dfc__ods__grid__text">
          <div class="dfc__ods__grid__text__wrapper">
            <?= get_field('ods_texto'); ?>
          </div>
        </div>
        <div class="dfc__ods__grid__list">
          <div class="dfc__ods__grid__list__wrapper">
            <?php $image = get_field('logo_ods'); ?>
            <img src="<?= $image['sizes']['medium'] ?>" alt="<?= $image['alt'] ?>" >
            <ul>
              <?php 
                $ods = get_field('ods_itens');
                foreach($ods as $ods):
                  $current_term =  get_term_by('id', $ods, 'ods');
              ?>
                <li>
                  <a href="<?= get_field('link',$current_term->taxonomy.'_'.$current_term->term_id); ?>" target="_blank">
                    <?php $image = get_field('imagem',$current_term->taxonomy.'_'.$current_term->term_id); ?>
                    <img src="<?= $image['sizes']['medium'] ?>" alt="<?= $image['alt'] ?>" >
                  </a>
                </li>
              <?php endforeach; ?>
              <?php if(get_field('logo_ods_item')): ?>
                <li><a href="<?= get_field('link_ods'); ?>" target="_blank">
                  <?php $image = get_field('logo_ods_item'); ?>
                  <img src="<?= $image['sizes']['medium'] ?>" alt="<?= $image['alt'] ?>" >
              </a></li>
              <?php endif; ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="dfc__origin">
    <div class="container">
      <div class="dfc__origin__head">
        <div class="dfc__origin__head__text">
          <h2><?= get_field('a_titulo'); ?></h2>
        </div>
        <div class="dfc__origin__head__frame">
          <div class="dfc__origin__head__frame__container">
            <?= get_field('embed'); ?>
          </div>
        </div>
      </div>
    </div>
    <div class="dfc__origin__content">
      <div class="container2">
        <?= get_field('a_conteudo'); ?>
      </div>
    </div>
  </section>

  <section class="dfc__world">
    <div class="container">
      <div class="dfc__world__title">
        <h2><?= get_field('w_titulo'); ?></h2>
      </div>
      <div class="dfc__world__grid">
        <?php
          $ids_worlds = get_field('h_posts');
          $posts = get_posts(array(
              'post_type' => 'projetos-pelo-mundo',
              'include' => $ids_worlds,
              'order' => 'DESC'
          ));
          foreach($posts as $post): setup_postdata($post) ?>
              <?php include(locate_template('/inc/components/post-world.php'));?>
          <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>