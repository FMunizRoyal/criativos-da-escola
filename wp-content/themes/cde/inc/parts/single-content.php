<?php 
  $postID = $post->ID;

  $argsDesafio = array(
    'post_type' => 'opcoes',
    'name'        => 'desafio',
    'post_status' => 'publish',
    'numberposts' => 1
  );
  $optionsDesafio = get_posts($argsDesafio);
  $idDesafio = $optionsDesafio[0]->ID;
?>
<section class="single">
  <div class="container">
    <?php if(is_singular('projetos-pelo-mundo') || is_singular('historia')): ?>
      <div class="single__head-world">
        <figure>
          <?php $image = get_field('s_destaque'); ?>
          <img src="<?= $image['sizes']['large'] ?>" alt="<?= $image['alt'] ?>" >
        </figure>
        <div class="single__head-world__content">
        <?php if(is_singular('projetos-pelo-mundo') ): ?>
          <h3><?= get_field('b_pais') ?></h3>
          <?php endif; ?>
          <?php if(is_singular('projetos-pelo-mundo')): ?>
            <?php  
              foreach (array_slice(get_field('cidades'), 0, 3) as $cidades):
            ?>
              <p><small>
                <?=  $cidades['cidade']; ?>
              </small></p>
            <?php endforeach; ?>
          <?php else: ?>
            <?php  
              $estados = array();
              $cidades = array();
              foreach (get_field('escolas') as $escolas){
                if(!in_array($escolas['cidade'], $cidades)){
                  array_push($cidades, $escolas['cidade']);
                  array_push($estados, $escolas['estado']);
                }
              }
              for($i=0; $i < 3; $i++):
            ?>
              <p><small>
                <?= $cidades[$i] && $estados[$i] ? $cidades[$i].' - '.$estados[$i]: $estados[$i]||$cidades[$i]; ?>
              </small></p>
            <?php  endfor; ?>
          <?php endif; ?>
          <!-- <?php if(is_singular('historia')): ?>
          <p><?= get_field('cidade'); ?> - <?= get_field('estado'); ?></p>
          <?php else: ?>
            <?php 
              $themes = get_the_terms(get_the_ID(), 'histories_themes'); 
              if(!empty($themes)):
            ?>
          <div class="tags">
            <p><strong>Temas</strong>: </p>
              <?php foreach($themes as $theme):  ?>
                <span><?= $theme-> name; ?></span>
              <?php endforeach; ?>
          </div>

          <?php  endif; endif; ?> -->
          <?php if(is_singular('historia')): ?>
            <p class="year"><strong>Ano de Inscrição: </strong><?= get_field('ano'); ?> </p>
          <?php endif; ?>

          <?php
            $status = get_terms(array(
              'taxonomy' => 'histories_status'
            )); 
            if(!empty(get_field('project_status'))): 
              $current_term =  get_term_by('id', get_field('project_status'), 'histories_status'); 
              if(strtolower($current_term->name) !== 'inscrito'):
            ?>

            <div class="single__head-world__content__status">
              <figure>
                <?php 
                  $image = get_field('icone',$current_term->taxonomy.'_'.$current_term->term_id);
                ?>
                  <img src="<?= $image['sizes']['medium'] ?>" alt="<?= $image['alt'] ?>" >
              </figure>
              <p><span>status</span> <strong><?= $current_term->name?></strong></p>
            </div>
          <?php endif; endif; ?>
          
          
          <?php 
              $postOds = get_the_terms(get_the_ID(), 'ods'); 
              if(!empty($postOds)):
          ?>
          <div class="single__head-world__content__ods">
            <p><strong>ODS</strong></p>
            <ul>
              <?php 
                foreach(array_slice($postOds, 0, 3) as $ods):
                $current_term =  get_term_by('id', $ods->term_id, 'ods'); 
              ?>
                <li>
                  <a href="<?= get_field('link',$current_term->taxonomy.'_'.$current_term->term_id); ?>" target="_blank">
                    <?php $image = get_field('imagem',$current_term->taxonomy.'_'.$current_term->term_id); ?>
                    <img src="<?= $image['sizes']['medium'] ?>" alt="<?= $image['alt'] ?>" >
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
          <?php endif; ?>
        </div>
      </div>
    <?php else: ?>
      <div class="single__head">
        <?php $image = get_field('s_destaque', $post->ID) ?>
        <figure>
            <img src="<?= $image['sizes']['large'] ?>" alt="<?= $image['alt'] ?>" >
        </figure>
        <?php if(!is_singular('projetos-pelo-mundo') && !is_singular('historia')): ?>
          <div class="hide-mobile">
            <?php include(locate_template('/inc/parts/aside-desafio.php'));?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
    <div class="single__body">
      <div class="single__body__wrapper">
        <article>
        <?php if(is_singular('projetos-pelo-mundo') || is_singular('historia')): ?>
            <?php if(get_field('project_id')): ?>
              <div class="hide-desk">
                <?php include(locate_template('/inc/parts/like-project.php'));?>
              </div>
            <?php endif; ?>
          <?php endif; ?>
          <?php include(locate_template('/inc/parts/single-body-head.php'));?>
          <?php 
            $content = $post->post_content;
            $content = apply_filters('the_content', $content);
            $content = str_replace(']]>', ']]&gt;', $content);
            echo $content;
          ?>
          
          <?php if(false): ?>
        
            <section class="single__gallery">
              <figure>
                <img src="" alt="">
                <figcaption>Criativos da Escola conhecem jovens transformadores da Dinamarca. Troca entre Brasil e Dinamarca.</figcaption>
              </figure>
              <figure>
                <img src="" alt="">
                <figcaption>Criativos da Escola conhecem jovens transformadores da Dinamarca. Troca entre Brasil e Dinamarca.</figcaption>
              </figure>
            </section>
          <?php endif; ?>

        </article>
        <aside class="aside <?= !get_field('od_ativo', $idDesafio) && !is_singular('projetos-pelo-mundo') && !is_singular('historia') ? 'aside--single': ''?>">
          <?php if(is_singular('projetos-pelo-mundo') || is_singular('historia')): ?>
            <?php if(get_field('project_id')): ?>
              <div class="aside__item aside__item--desafio hide-mobile">
                <?php include(locate_template('/inc/parts/like-project.php'));?>
              </div>
            <?php endif; ?>
          <?php endif; ?>
          <?php if(!is_singular('projetos-pelo-mundo') && !is_singular('historia')): ?>
            <section class="aside__item <?= !is_singular('historia') ? 'hide-desk' : ''?>">
              <?php include(locate_template('/inc/parts/aside-desafio.php'));?>
            </section>
          <?php endif; ?>
          <section class="aside__item aside__item--yellow">
            <?php if(is_singular('projetos-pelo-mundo')): ?>
              <?php 
                $args = array(
                  'post_type' => 'historia',
                  'posts_per_page' => 3,
                  'exclude' => $postID,
                  'order' => 'DESC'
                );
                $posts = get_posts($args);
              ?>
              <h3>Últimas <strong>Histórias</strong></h3>
            <?php else: ?>
              <h3>Últimas <strong>Notícias</strong></h3>
              <?php 
                $args = array(
                  'post_type' => 'post',
                  'posts_per_page' => 3,
                  'exclude' => $postID,
                  'order' => 'DESC'
                );
                $posts = get_posts($args);
              ?>
            <?php endif; ?>
            <div class="wrapper">
              <?php 
                foreach($posts as $post){
                  setup_postdata($post);
                  include(locate_template('/inc/components/aside-post.php'));
                }
              ?>
            </div>
            
          </section>
          <?php if(!is_page_template('last-edition.php')): ?>
            <section class="aside__item aside__item--purple">
              <?php if(is_singular('projetos-pelo-mundo')): ?>
                <h3>Você vai <strong>Gostar</strong></h3>
                <?php 
                  $args = array(
                    'post_type' => 'post',
                    'posts_per_page' => 2,
                    'exclude' => $postID,
                    'order' => 'DESC'
                  );
                  $posts = get_posts($args);
                ?>
              <?php else:?>
                <h3>Você vai <strong>Gostar</strong></h3>
                <?php 
                  $args = array(
                    'post_type' => 'historia',
                    'posts_per_page' => 3,
                    'exclude' => $postID,
                    'order' => 'DESC'
                  );
                  $posts = get_posts($args);
                ?>
              <?php endif; ?>
              <div class="wrapper">
                <?php 
                  foreach($posts as $post){
                    setup_postdata($post);
                    include(locate_template('/inc/components/aside-post.php'));
                  }
                ?>
              </div>
            </section>
          <?php endif; ?>
        </aside>
      </div>
    </div>
  </div>
</section>