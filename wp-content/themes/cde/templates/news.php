<?php
/* Template Name: Notícias */
get_header();
?>

<?php include(locate_template('/inc/components/internal-banner.php'));?>

<main class="news">
  <div class="container">
    <div class="news__featured">
      <?php
        $ids_posts = get_field('d_posts');
        if(count($ids_posts) < 5){
            $morePosts = get_posts(array(
              'numberposts' => 5 - count($ids_posts) ,
              'post_type' => 'post',
              'fields' => 'ids',
              'exclude' => $ids_posts,
              'order' => 'DESC'
            ));
            $ids_posts = array_merge($ids_posts, $morePosts);
        };
        $posts = get_posts(array(
            'post_type' => 'post',
            'include' => $ids_posts,
            'order' => 'DESC'
        ));
        foreach($posts as $post): 
          setup_postdata($post) 
      ?>
        <section class="news__featured__item">
          <div class="news__featured__item__content">
            <div>
              <h2><?= $post->post_title; ?></h2>
                <?php if(has_excerpt()): ?>
                <p><?= get_the_excerpt(); ?></p>
              <?php endif; ?>
            </div>
            <a href="<?= get_permalink($post->ID); ?>" class="btn btn--white">Ver mais</a>
          </div>
          <figure class="news__featured__item__image">
            <?php $image = get_field('s_destaque', $post->ID) ?>
              <img src="<?= $image['sizes']['large'] ?>" alt="<?= $image['alt'] ?>" >
          </figure>
        </section>
      <?php endforeach; ?>
    </div>

    <div class="news__grid">
      <?php
        $allPosts = get_posts(array(
            'post_type' => 'post',
            'order' => 'DESC',
        ));
        $posts = get_posts(array(
            'post_type' => 'post',
            'order' => 'DESC',
            'posts_per_page' => 3
        ));
        foreach($posts as $post): 
          setup_postdata($post) 
      ?>
        <?php include(locate_template('/inc/components/post-news.php'));?>
      <?php endforeach; ?>
    </div>
    <?php if(count($allPosts) > 3): ?>
      <div class="news__loadmore">
        <a href="" class="btn btn--primary" data-loadmore="news">Carregar mais notícias</a>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>