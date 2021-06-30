<?php
/* Template Name: Premiados */
get_header();

$idsAwardeds = get_field('premiados');
$awardeds = get_posts(array(
  'post_type' => 'premiado',
  'include' => $idsAwardeds,
));


if($_GET['ano']){
  $getArgs = array(
    'post_type' => 'premiado',
    'posts_per_page' => 1,     
    'meta_key'		=> 'p_ano',
    'meta_value'	=> $_GET['ano']
  );
  $getPost = get_posts($getArgs);
  $firstAwarded =  $getPost[0]->ID;
}else{
  $firstAwarded =  $awardeds[0]->ID;
}

?>

<?php include(locate_template('/inc/components/internal-banner.php'));?>

<main class="awarded">
  
  <div class="container">
    <section class="awarded__nav">
      <p class="title"><strong>Selecione o ano desejado</strong></p>
      <div class="dropdown">
        <p class="dropdown__selected">
          <?= $_GET['ano'] ? get_field('p_ano', $getPost[0]->ID)  : get_field('p_ano', $firstAwarded ); ?>
        </p>
        <ul class="dropdown__list">
          <?php  
            $i = 0;
            foreach($awardeds as $post): 
              setup_postdata($post);
          ?>
            <li data-awarded="<?=  $post->ID ?>" data-year="<?=get_field('p_ano', $post->ID  ); ?>">
            <?= get_field('p_ano'); ?>
          </li>
          <?php 
            $i++;
            endforeach;
          ?>
        </ul>
      </div>
    </section>
  </div>
  
  <div class="awarded__html">
    <?php 
      $args = array(
        'post_type' => 'premiado',
        'include' => $awardeds[0]->ID,
        'posts_per_page' => 1,    
      );
      $posts = $_GET['ano'] ? $getPost : get_posts($args);
      foreach($posts as $post):
        setup_postdata($post);
    ?>
      <?php include(locate_template('/inc/components/premiado.php'));?>

    <?php endforeach; ?>
  </div>

  <section class="awarded__panel awarded__panel--finalistas">
    <div class="container">
      <div class="awarded__panel__head">
        <h2>Finalistas</h2>
        <button class="btn btn--secondary"></button>
      </div>
      <div class="awarded__panel__content">
      </div>
    </div>               
  </section>

  <section class="awarded__panel awarded__panel--mencoes">
    <div class="container">
      <div class="awarded__panel__head">
        <h2>Menção Honrosa</h2>
        <button class="btn btn--secondary"></button>
      </div>
      <div class="awarded__panel__content">
      </div>
    </div>               
  </section>

</main>

<?php get_footer(); ?>