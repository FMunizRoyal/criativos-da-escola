<?php if(is_singular('post')){
  $page = get_page_by_path('o-criativos/noticias');
  $color = get_field('b_cor_destaque', $page->ID);
}else if(is_singular('historia')){
  $page = get_page_by_path('historias');
  $color = get_field('b_cor_destaque', $page->ID);
}
?>

<section class="internal-banner"  id="a11y_contedoPrincipal">
    <div class="internal-banner__svg <?= is_page_template('templates/join.php') ? 'internal-banner__svg--red' : ''?>">
      <svg width="422px" height="427px" viewBox="0 0 422 427" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
        <g id="Desktop" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
          <g id="02---O-Criativos" transform="translate(-206.000000, -198.000000)" fill="<?= is_singular('historia') || is_singular('post') ? $color : get_field('b_cor_destaque'); ?>">
            <g id="Banner-principal" transform="translate(134.000000, 117.000000)">
              <path d="M361.55667,85.687031 C254.428063,136.755861 85.0541186,70.6704734 62.4922006,193.729859 C46.3909437,281.550885 97.4450085,474.23718 214.475553,499.188647 C349.685448,528.016038 528.395658,435.965559 528.395658,435.965559 C528.395658,435.965559 454.6845,110.825835 453.710743,104.432309 C446.893515,59.6715518 441.114053,47.7615637 361.55667,85.687031 Z" id="Path" transform="translate(293.995239, 283.889334) scale(-1, 1) rotate(-435.000000) translate(-293.995239, -283.889334) "></path>
            </g>
          </g>
        </g>
      </svg>
    </div>
  <div class="internal-banner__text <?= is_single() || is_page_template('templates/awarded.php') ? 'internal-banner__text--small' : ''?>">
    <div class="container">
      <div class="internal-banner__text__wrapper">
        <?php if(is_single() && get_field('b_pais')): ?>
          <h3><?= get_field('b_pais'); ?></h3>
        <?php endif; ?>
        <h1 class="<?= (is_single()) ? 'small' : ''?>">
          <?= (is_single()) ? get_the_title() : get_field('b_titulo'); ?>
        </h1>
        <?php if(get_field('b_subtitulo')): ?>
          <p class="subtitle"><?= get_field('b_subtitulo'); ?></p>
        <?php endif; ?>
        <?php if(is_singular('projetos-pelo-mundo') || is_singular('historia')): ?>
          <?php 
              $themes = get_the_terms(get_the_ID(), 'histories_themes'); 
              if(!empty($themes)):
          ?>
          <div class="internal-banner__text__tags">
            <h4>Temas </h4>
            <ul>
              <?php foreach($themes as $theme):  ?>
                <li><?= $theme-> name; ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; endif;?>
      </div>
    </div>
  </div>
  <div class="internal-banner__bg">
    <?php 
      $internalBanner = (is_singular('post') || is_singular('historia')) && get_field('b_singleImagem', $page->ID) ? get_field('b_singleImagem',$page->ID) : get_field('b_imagem');
    ?>
    <img src="<?= $internalBanner['url'] ?>" alt="<?= $internalBanner['alt'] ?>" >
  </div>
</section>

<?php include(locate_template('/inc/components/breadcumb.php'));?>