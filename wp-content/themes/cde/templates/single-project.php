<?php
  /* Template Name: Single Projeto */
  get_header();
  $response = file_get_contents('https://inscricoes.criativosdaescola.com.br/api/projects/'.$_GET['code']);
  $response = json_decode($response);
  $post = $response->data;
?>
<meta property="og:title" content="<?= $post->title; ?>">

<section class="banner-project"  id="a11y_contedoPrincipal">
  <div class="banner-project__svg">
    <svg width="422px" height="427px" viewBox="0 0 422 427" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
      <g id="Desktop" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
        <g id="02---O-Criativos" transform="translate(-206.000000, -198.000000)" fill="#FF8328">
          <g id="Banner-principal" transform="translate(134.000000, 117.000000)">
            <path d="M361.55667,85.687031 C254.428063,136.755861 85.0541186,70.6704734 62.4922006,193.729859 C46.3909437,281.550885 97.4450085,474.23718 214.475553,499.188647 C349.685448,528.016038 528.395658,435.965559 528.395658,435.965559 C528.395658,435.965559 454.6845,110.825835 453.710743,104.432309 C446.893515,59.6715518 441.114053,47.7615637 361.55667,85.687031 Z" id="Path" transform="translate(293.995239, 283.889334) scale(-1, 1) rotate(-435.000000) translate(-293.995239, -283.889334) "></path>
          </g>
        </g>
      </g>
    </svg>
  </div>
  <div class="banner-project__text">
    <div class="container">
      <div class="banner-project__text__wrapper">
        <h1><?= $post->title; ?></h1>
        <div class="banner-project__text__grid">
          <div class="banner-project__text__grid__content">
            <p class="hide-mobile title"><strong><?= $post->city; ?></strong></p>
            <p class="hide-desk"><?= $post->city; ?></p>
            <p class="year"><strong>Ano de Inscrição: </strong><?= $post->year; ?></p>
          </div>
          <div class="banner-project__text__grid__themes">
            <p><strong>Temas</strong></p>
            <p><?= $post->subject_themes; ?></p>
          </div>
          <?php if($post->situation === 4): ?>
            <div></div>
          <?php else: ?>
            <div class="banner-project__text__grid__status  <?= checkSituation($post->situation) !== ''? 'banner-project__text__grid__status--'.checkSituation($post->situation) : '' ;?>">
              <p><span>status</span> <strong></strong></p>
            </div>
          <?php endif; ?>
          <?php if(count($post->ods)): ?>
            <div class="banner-project__text__grid__ods">
              <p><strong>ODS</strong></p>
              <ul>
                <?php for($j=0; $j < count(array_slice($post->ods, 0 ,3)); $j++): ?>
                  <li>
                    <a href="http://www.agenda2030.com.br/ods/<?= $post->ods[$j]->index; ?>/" target="_blank"> 
                  <img src="<?= get_template_directory_uri(); ?>/assets/img/ods/ods<?= $post->ods[$j]->index; ?>.png" alt="">
                  </a> 
                </li>
                <?php endfor; ?>
              </ul>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="container hide-desk">
  <?php include(locate_template('/inc/parts/like-project.php'));?>
</div>

<?php include(locate_template('/inc/components/breadcumb.php'));?>

<main class="single-project">
  <div class="container">
    <div class="single-project__grid">
      <div class="single-project__grid__text">
        <p><?= $post->comments; ?></p>
        <p><strong>Escola(s) participante(s): </strong> <?= $post->schools; ?></p>
        <?php $schools_types = array_unique(explode(", ", $post->schools_types)); ?>
        <p class="border"><strong>Tipo da(s) escola(s):  </strong><?= implode(",",$schools_types); ?></p>
        <div class="single-project__grid__text__share">
          <p>Compartilhe essa publicação:</p>
          <ul>
            <li><a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo rawurlencode(home_url().'historias/banco-de-projetos/projeto/?code='.$post->id); ?>&quote=<?= rawurlencode($post->title) ?>" target="_blank" rel="noopener noreferrer"><i class="icon-facebook"></i></a></li>
            <li><a href="https://wa.me/?text=<?= rawurlencode($post->title) ?> <?= rawurlencode(home_url().'historias/banco-de-projetos/projeto/?code='.$post->id)?>" target="_blank" rel="noopener noreferrer"><i class="icon-whatsapp"></i></a></li>
            <li><a href="https://twitter.com/share?url=<?= rawurlencode(home_url().'historias/banco-de-projetos/projeto/?code='.$post->id); ?>&text=<?= rawurlencode($post->title) ?>" target="_blank" rel="noopener noreferrer"><i class="icon-twitter"></i></a></li>
          </ul>
        </div>
      </div>
      <div class="single-project__grid__like hide-mobile">
        <h3>Gostou do projeto ?</h3>
        <p><strong>Clique abaixo e entre em contato com o grupo</strong></p>
        <a href="" class="btn btn--primary" data-modal="connect" data-code="<?= $post->id ?>">Conecte-se com o projeto</a>
      </div>
    </div>
    <?php if(count($post->videos)): ?>           
      <section class="single-project__video">
        <h2><i class="icon-video"></i> Vídeo</h2>
        <div class="single-project__video__list">
          <?php for($i = 0; $i < count($post->videos); $i++): ?>
            <div class="single-project__video__list__embed">
              <div class="wrapper">
                <a href="https://www.youtube.com/watch?v=<?= $post->videos[$i] ?>" class="owl-video"></a>
              </div>
            </div>
          <?php endfor; ?>
        </div>
      </section>
    <?php endif; ?>
  </div>
  
  <?php if(count($post->images)): ?>
    <section class="single-project__gallery">
      <h2><i class="icon-foto"></i> Galeria de fotos</h2>
      <div class="single-project__gallery__list">
        <?php for($i = 0; $i < count(array_slice($post->images, 0, 5)); $i++): ?>
          <img src="<?= $post->images[$i]->path ?>" alt="<?= $post->images[$i]->name ?>">
        <?php endfor; ?>
      </div>
    </section>
  <?php endif; ?>
</main>

<?php get_footer(); ?>