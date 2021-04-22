<?php
/* Template Name: Regulamento */
get_header();
?>

<?php include(locate_template('/inc/components/internal-banner.php'));?>

<main class="single regulation">
  <div class="container">
    <div class="single__body">
      <div class="single__body__wrapper">
        <article>
          <?php include(locate_template('/inc/parts/single-body-head.php'));?>
          
          <?php 
            if (have_posts()): 
                while (have_posts()):
                    the_post();
                    the_content();
                endwhile;
            endif; 
          ?>


        </article>
        <aside class="aside">
          <?php include(locate_template('/inc/parts/aside-desafio.php'));?>
          <section class="aside__item aside__item--lasts-edition">
            <h3>Edições <strong>Anteriores</strong></h3>
            <div class="aside__item__wrapper">
              <?php 
                $idsEditions = get_field('edicoes');
                $editions = get_posts(array(
                  'post_type' => 'edicoes-anteriores',
                  'include' => $idsEditions,
                ));
                foreach($editions as $post){
                  setup_postdata($post);
                  $cor = get_field('cor_do_ano', $post->ID);
                  include(locate_template('/inc/components/aside-thumb.php'));
                }
              ?>
            </div>
          </section>
        </aside>
      </div>
    </div>
  </div>
</main>

<?php get_footer(); ?>