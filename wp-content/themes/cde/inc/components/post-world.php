<section class="post-world">
  <div>
    <h4><?= get_field('b_pais', $post->ID)?></h4>
    <figure>
      <a href="<?= get_permalink($post->ID); ?>">
      <img src="<?= get_the_post_thumbnail_url($post->ID); ?>" alt="">
  </a>
    </figure>
    <h3><?= $post->post_title; ?></h3>
    <?php 
      $postOds = get_the_terms($post->ID, 'ods'); 
      if(!empty($postOds)):
    ?>
    <div class="post-world__ods">
      <p>ODS:</p>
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
  </div>
  <div class="post-world__link">
    <a href="<?= get_permalink($post->ID); ?>" class="btn btn--primary">Ver mais</a>
  </div>
</section>