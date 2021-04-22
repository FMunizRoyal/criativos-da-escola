<?php
    $type = block_field( 'type', $echo = false);
?>

<?php if( have_rows('s_galeria')): ?>
  <section class="gallery <?= $type; ?>">
    <?php  while (have_rows('s_galeria') ) : the_row(); ?>
      <?php $image = get_sub_field('foto') ?>
      <figure>
          <img src="<?= $image['sizes']['large'] ?>" alt="<?= $image['alt'] ?>" >
          <?php if(!empty(get_sub_field('legenda_da_foto'))): ?>
            <figcaption><?= get_sub_field('legenda_da_foto'); ?></figcaption>
          <?php endif; ?>
      </figure>
    <?php endwhile; ?>
  </section>
<?php endif; ?>