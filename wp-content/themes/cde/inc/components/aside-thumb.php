<a href="<?= home_url(); ?>/desafio/edicoes-anteriores/?year=<?= get_field('ea_legenda', $post->ID)?>">
  <figure class="aside-thumb">
    <img src="<?= get_the_post_thumbnail_url($post->ID); ?>" alt="">
  </figure>
</a>