<?php 
  get_header();
  $noticias = get_posts(array(
    's' => $_GET['s'],
    'post_type' => 'post',
    'order' => 'DESC',
    'posts_per_page' => -1
  ));

  $historias = get_posts(array(
    's' => $_GET['s'],
    'post_type' => 'historia',
    'order' => 'DESC',
    'posts_per_page' => -1
  ));

  $url = 'https://inscricoes.criativosdaescola.com.br/api/projects/list?search='.$_GET['s'];
  $response = file_get_contents($url);
  $response = json_decode($response);
  $posts = $response->data;

  $idsNoticias = getIDS($noticias);
  $idsHistorias = getIDS($historias);
  $arrIds = array_merge($idsNoticias, $idsHistorias);

  $others = get_posts(array(
    's' => $_GET['s'],
    'post_type' => array('criativos-indica', 'projetos-pelo-mundo', 'page'),
    'order' => 'DESC',
    'posts_per_page' => -1
  ));  

  $total = count($arrIds) + count($posts) + count($others);

?>

<section class="banner-search">
    <div class="banner-search__svg">
      <svg width="422px" height="427px" viewBox="0 0 422 427" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
        <g id="Desktop" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
          <g id="02---O-Criativos" transform="translate(-206.000000, -198.000000)" fill="#EC4359">
            <g id="Banner-principal" transform="translate(134.000000, 117.000000)">
              <path d="M361.55667,85.687031 C254.428063,136.755861 85.0541186,70.6704734 62.4922006,193.729859 C46.3909437,281.550885 97.4450085,474.23718 214.475553,499.188647 C349.685448,528.016038 528.395658,435.965559 528.395658,435.965559 C528.395658,435.965559 454.6845,110.825835 453.710743,104.432309 C446.893515,59.6715518 441.114053,47.7615637 361.55667,85.687031 Z" id="Path" transform="translate(293.995239, 283.889334) scale(-1, 1) rotate(-435.000000) translate(-293.995239, -283.889334) "></path>
            </g>
          </g>
        </g>
      </svg>
    </div>
    <div class="banner-search__text">
      <div class="banner-search__text__wrapper">
        <h1>Foram encontrados <?= $total ?> resultados para: <strong><?= $_GET['s'] ?></strong> </h1>
        <div>
          <?php include(locate_template('/inc/components/search-button.php'));?>
        </div>
      </div>
    </div>
</section>

<?php include(locate_template('/inc/components/breadcumb.php'));?>

<main class="search">
  <div class="container">
    <section class="search__block">
      <h2>Notícias</h2>
      <p class="search__block__title">
        <strong>
          <?= count($noticias) > 1 ? count($noticias).' resultados' : count($noticias).' resultado'; ?>
        </strong> <?= count($noticias) > 1 ? ' encontrados' : ' encontrado'; ?>
      </p>
      <div class="search__block__grid">
        <?php 
          foreach($noticias as $post){
            setup_postdata($post);
            include(locate_template('/inc/components/post-news.php'));
          } 
        ?>
      </div>
    </section>
    <section class="search__block">
      <h2>Histórias</h2>
      <p>
        <strong>
          <?= count($historias) > 1 ? count($historias).' resultados' : count($historias).' resultado'; ?>
        </strong> <?= count($historias) > 1 ? ' encontrados' : ' encontrado'; ?>
      </p>
      <div class="search__block__grid">
        <?php 
          foreach($historias as $post){
            setup_postdata($post);
            include(locate_template('/inc/components/post-history.php'));
          } 
        ?>
      </div>
    </section>
    <section class="search__block">
      <h2>Projetos</h2>
      <p><strong>
          <?= count($posts) > 1 ? count($posts).' resultados' : count($posts).' resultado'; ?>
        </strong> <?= count($posts) > 1 ? ' encontrados' : ' encontrado'; ?></p>
      <div class="search__block__grid">
        <?php 
          for($i=0; $i < count($posts); $i++){
            include(locate_template('/inc/components/post-project.php'));
          }
        ?>
      </div>
    </section>
    <section class="search__block">
      <h2>Outros</h2>
      <p><strong>
          <?= count($others) > 1 ? count($others).' resultados' : count($others).' resultado'; ?>
        </strong> <?= count($others) > 1 ? ' encontrados' : ' encontrado'; ?>
      </p>
      <div class="search__block__grid">

      <?php 
          foreach($others as $post){
            setup_postdata($post);
            if(get_post_type() === 'criativos_indica'){
              include(locate_template('/inc/components/post-indicate.php'));
            }else if(get_post_type() === 'projetos-pelo-mundo'){
              include(locate_template('/inc/components/post-world.php'));
            }else if(get_post_type() === 'page'){
              include(locate_template('/inc/components/post-page.php'));
            }
          } 
        ?>
      </div>
    </section>

  </div>

</main>


<?php get_footer(); ?>