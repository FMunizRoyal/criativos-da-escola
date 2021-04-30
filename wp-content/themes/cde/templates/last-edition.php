<?php
/* Template Name: Edições anteriores */
get_header();

$idsEditions = get_field('edicoes');
$editions = get_posts(array(
  'post_type' => 'edicoes-anteriores',
  'include' => $idsEditions,
));

$firstColor = get_field('cor_do_ano', $editions[0]->ID);
if($_GET['ano']){
  $getArgs = array(
    'post_type' => 'edicoes-anteriores',
    'posts_per_page' => 1,     
    'meta_key'		=> 'ea_legenda',
    'meta_value'	=> $_GET['ano']
  );
  $getPost = get_posts($getArgs);
  $firstColor = get_field('cor_do_ano', $getPost[0]->ID);
}
?>

<?php include(locate_template('/inc/components/internal-banner.php'));?>

<main class="last-editions">
  <div class="last-editions__svg hide-mobile">
    <svg width="422" height="415" xmlns="http://www.w3.org/2000/svg"><path d="M417.174 409.926C242.476 242.599 23.6 234.786 1.644 129.712-18.91 31.34 194.82 75.494 364.982 15.128S741.88 51.79 844.055 208.327c102.173 156.536 23.903 404.291-161.682 371.86-113.58-19.845-193.495-101.587-265.2-170.261z" fill="<?= $firstColor; ?>" fill-rule="evenodd"/></svg>
  </div>
  <div class="container">
    <section class="last-editions__nav-mobile hide-desk">
      <p class="title"><strong>Selecione o ano abaixo</strong></p>
      <div class="dropdown">
        <p class="dropdown__selected">
          <?= 
            $_GET['ano'] ? get_field('ea_legenda', $getPost[0]->ID): get_field('ea_legenda', $editions[0]->ID)
          ?>
        </p>
        <ul class="dropdown__list">
          <?php  
            $i = 0;
            foreach($editions as $post): 
              setup_postdata($post);
          ?>
            <li data-cor="<?= get_field('cor_do_ano') ?>" data-edition="<?=  $post->ID ?>">
            <?= get_field('ea_legenda'); ?>
          </li>
          <?php 
            $i++;
            endforeach;
          ?>
        </ul>
      </div>
    </section>
    <section class="last-editions__nav hide-mobile">
      <p><strong>Selecione o ano abaixo</strong></p>
      <ul>
        <?php 
          $i=0;
          foreach($editions as $post): 
            setup_postdata($post);
            $cor = get_field('cor_do_ano', $post->ID);
        ?>
        <li class="<?= $_GET['ano'] ? $post->ID === $getPost[0]->ID : $i === 0 ? 'active' : '' ;?>" data-cor="<?= $cor ?>" data-edition="<?=  $post->ID ?>">
          <button><figure style="border-color: <?= $cor ?>" >
            <img src="<?= get_the_post_thumbnail_url($post->ID); ?>" alt="">
          </figure></button>
          <span style="background-color: <?= $cor ?>; border-color:  <?= $cor ?>"></span>
        </li>
        <?php $i++; endforeach; ?>
      </ul>
    </section>
  </div>

  <div class="last-editions__content">
    <?php 
      $args = array(
        'post_type' => 'edicoes-anteriores',
        'posts_per_page' => 1,     
      );
      $posts = $_GET['ano'] ? $getPost : get_posts($args);
      foreach($posts as $post):
        setup_postdata($post);
      ?>
      <?php include(locate_template('/inc/parts/lastEdition-content.php')); ?>
    <?php
     endforeach;
    ?>
  </div>
</main>


<?php get_footer(); ?>