<?php 
  $tipo = get_the_terms($post->ID, 'tipo_indicacao'); 
  $current_term =  get_term_by('id', $tipo[0]->term_id, 'tipo_indicacao'); 

  $principios = get_the_terms($post->ID, 'principios'); 
  $verbos = get_the_terms($post->ID, 'verbos'); 
  $etapas = get_the_terms($post->ID, 'etapa_ensino'); 
?>

<section class="post-indicate post-indicate--<?= $current_term->slug ?>">
  <div class="post-indicate__content">
    <h4><?= $current_term->name ?></h4>
    <h3><?= $post->post_title; ?></h3>
    <hr>
    <div class="post-indicate__content__grid">
      <section class="post-indicate__content__grid__item">
        <h5>PRINCÍPIOS</h5>
        <p>
          <?php 
            if($principios):
              foreach($principios as $principio):
          ?>
            <span><?= $principio->name; ?></span>
          <?php  
              endforeach;
            else:
          ?>
            -
          <?php endif; ?>
        </p>
      </section>
      <section class="post-indicate__content__grid__item">
        <h5>VERBOS</h5>
        <p>
          <?php 
            if($verbos):
              foreach($verbos as $verbo):
          ?>
            <span><?= $verbo->name; ?></span>
          <?php  
              endforeach;
            else:
          ?>
            -
          <?php endif; ?>
        </p>
      </section>
      <section class="post-indicate__content__grid__item">
        <h5>ETAPA DE ENSINO</h5>
        <p>
          <?php 
            if($etapas):
              foreach($etapas as $etapa):
          ?>
            <span><?= $etapa->name; ?></span>
          <?php  
              endforeach;
            else:
          ?>
            -
          <?php endif; ?>
        </p>
      </section>
    </div>
  </div>
  <a href="<?= get_field('link', $post->ID)?>" target="_blank" class="btn btn--white">Saiba mais</a>
  <div class="post-indicate__bg">
    <svg width="202" height="127" xmlns="http://www.w3.org/2000/svg"><path d="M98.53 245.874C65.405 235.254-26.28 172.701 7.68 93.143c33.96-79.559 93.542-62.777 131.075-71.205 37.532-8.428 60.102-30.056 119.824-28.39 62.462 1.744 90.88 118.88 38.04 206.56-52.839 87.678-151.99 60.555-198.088 45.766z" fill-rule="evenodd"/></svg>
  </div>
</section>