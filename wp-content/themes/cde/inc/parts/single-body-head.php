<?php setup_postdata($post); ?>
<div class="single__body__head">
  <?php if(!is_page_template('templates/regulation.php')): ?>
    <p><?= get_the_modified_time('d/m/Y', $post->ID); ?> - Por <?= get_the_author() ?></p>
  <?php endif; ?> 
  <div class="single__body__head__share">
    <p>Compartilhe esta publicação:</p>
    <ul>
      <li><a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo rawurlencode(the_permalink()); ?>" target="_blank" rel="noopener noreferrer"><i class="icon-facebook"></i></a></li>
      <li><a href="https://wa.me/?text=<?= rawurlencode(the_title()) ?> <?= rawurlencode(the_permalink())?>" target="_blank" rel="noopener noreferrer"><i class="icon-whatsapp"></i></a></li>
      <li><a href="https://twitter.com/share?url=<?= rawurlencode(the_permalink()); ?>&text=<?= rawurlencode(the_title()) ?>" target="_blank" rel="noopener noreferrer"><i class="icon-twitter"></i></a></li>
    </ul>
  </div>
</div>
<div>