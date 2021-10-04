<?php global $post; ?>
<?php if(ICL_LANGUAGE_CODE == 'pt-br'): ?>
<div class="container">
  <ul class="breadcumb <?= is_page_template('templates/single-project.php') ? 'breadcumb--nomargin' : '' ?>">
    <li><a href="<?= home_url(); ?>">Home</a></li>
    <?php if(is_page()): ?>
      <?php 
        if($post->post_parent): 
          $anc = get_post_ancestors( $post->ID );
          foreach ($anc as $ancestor):
      ?>
          <li><a href="<?= get_permalink($ancestor)?>"><?= get_the_title($ancestor) ?></a></li>
        <?php endforeach; ?>
      <?php endif; ?>
    <?php elseif(is_singular('projetos-pelo-mundo')): ?>
      <li><a href="<?= home_url(); ?>/o-criativos/">O Criativos</a></li>
      <li><a href="<?= home_url(); ?>/o-criativos/design-for-change/">Design for Change</a></li>
    <?php elseif(is_singular('historia')): ?>
      <li><a href="<?= home_url(); ?>/historias/">Histórias</a></li>
    <?php elseif(is_single()): ?>
      <li><a href="<?= home_url(); ?>/o-criativos/">O Criativos</a></li>
      <li><a href="<?= home_url(); ?>/o-criativos/noticias/">Notícias</a></li>
      
    <?php elseif(is_search()): ?>
      <li><p>Busca</p></li>
    <?php endif; ?>
    
    <?php if(is_page_template('templates/single-project.php')): ?>
      <li><a href="<?= home_url(); ?>/historias/">Histórias</a></li>
      <li><a href="<?= home_url(); ?>/historias/banco-de-projetos/">Banco de projetos</a></li>
      <li><p><?= $post->title; ?></p></li>
    <?php endif; ?>

    <?php if(!is_search() && !is_page_template('templates/single-project.php')): ?>
      <li><p><?= get_the_title(); ?></p></li>
    <?php endif; ?>
  </ul>
</div>
<?php endif; ?>
