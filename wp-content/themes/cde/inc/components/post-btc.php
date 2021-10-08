
<section class="post-btc">
  <div class="post-btc__wrapper">
    <div class="post-btc__head">
      <?php 
        $country = wp_get_object_terms( $post->ID, 'paises', array( 'fields' => 'names' ) );
      ?>
      <h2><?= $country[0]; ?></h2>
    </div>
    <div class="post-btc__body">
      <h3><?= get_the_title(); ?></h3>
      <figure>
        <img src="<?= get_the_post_thumbnail_url($post->ID); ?>" alt="">
      </figure>
      <p><?= get_the_content(); ?></p>
      <?php 
        $postOds = get_the_terms($post->ID, 'ods'); 
        if(!empty($postOds)):
      ?>
        <div class="post-btc__body__ods">
          <p><strong>ODS:</strong></p>
          <ul>
            <?php 
              foreach(array_slice($postOds, 0, 3) as $ods):
                $current_term =  get_term_by('id', $ods->term_id, 'ods');
            ?>
              <li>
                <?php $image = get_field('imagem',$current_term->taxonomy.'_'.$current_term->term_id); ?>
                <a href="<?= get_field('link',$current_term->taxonomy.'_'.$current_term->term_id); ?>" target="_blank">
                  <img src="<?= $image['sizes']['medium'] ?>" alt="<?= $image['alt'] ?>" >
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
      <div class="post-btc__body__content">
        <a href="<?= get_field('link_externo'); ?>" class="btn btn--primary" target="_blank"><?= __('Saiba mais', 'criativos') ?></a>
        <p><small><?= __('Este link leva para conteúdo em', 'criativos') ?> <?= get_field('materia_em'); ?></small></p>
      </div>
    </div>
  </div>
  <div class="post-btc__footer">
    <div class="post-btc__footer__like">
      <figure class="btn-like" data-id="<?= $post->ID; ?>">
        <img src="<?= get_template_directory_uri(); ?>/assets/img/icons/like.svg" alt="">
      </figure>
      <p>0</p>
    </div>
    <?php
      $link = rawurlencode(get_field('link_externo'));
      $text = rawurlencode(get_the_title());
    ?>
    <ul class="post-btc__footer__share">
        <li><a href="https://www.facebook.com/sharer/sharer.php?u=<?= $link; ?>&t=<?= $text; ?>"  target="_blank"><i class="icon-facebook"></i></a></li>
        <li><a href="https://twitter.com/intent/tweet?url=<?= $link; ?>&text=<?= $text; ?>" target="_blank"><i class="icon-twitter"></i></a></li>
        <li><a href="https://api.whatsapp.com/send?text=<?= rawurlencode($name.' -  Vote em nosso grupo no Desafio Criativos da Escola '.home_url().'/mural/grupo?code='.$id) ?>" target="_blank"><i class="icon-whatsapp"></i></a></li>
    </ul>
  </div>
</section>