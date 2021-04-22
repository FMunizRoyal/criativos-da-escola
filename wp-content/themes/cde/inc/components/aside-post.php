<section class="aside-post">
  <a href="<?= get_permalink($post->ID); ?>">
    <figure>
      <img src="<?= get_the_post_thumbnail_url($post->ID); ?>" alt="">
    </figure>
    <h4><?= $post->post_title; ?></h4>
  </a>
</section>