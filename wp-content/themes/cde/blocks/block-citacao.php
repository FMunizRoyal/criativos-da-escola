<?php
    $tipo = block_field( 'tipo', $echo = false);
    $texto = block_field( 'texto', $echo = false);
    $autor = block_field('autor', $echo = false);
    $imagem = block_field('imagem', $echo = false);
    $video = block_field('video', $echo = false);
    $lado = block_field('lado', $echo = false);
    $cor = empty( block_field('cor-destaque', $echo = false)) ? 'transparent' : block_field('cor-destaque', $echo = false);
    $aspas = empty(block_field('cor-aspas', $echo = false)) ? 'transparent' : block_field('cor-aspas', $echo = false);
    $linha = empty( block_field('cor-linha-destaque', $echo = false)) ? 'transparent' : block_field('cor-linha-destaque', $echo = false);
?>

<section class="comment comment--<?= $lado; ?>">
  <div class="comment__svgs">
    <svg width="619" height="297" xmlns="http://www.w3.org/2000/svg"><path d="M313.095 235.025C176.344 164.346 32.917 185.355 4.109 130.848-22.86 79.818 122.246 79.131 224.565 26.732c102.32-52.4 250.187-23.577 338.28 49.611 88.092 73.188 71.445 216.71-53.735 220.514-76.61 2.33-139.886-32.825-196.015-61.832z" fill="<?= $cor ?>" fill-rule="evenodd"/></svg>
    <svg width="430" height="268" xmlns="http://www.w3.org/2000/svg"><path d="M232.931 96.174c79.785 80.752 185.166 98.68 192.936 143.494 7.274 41.956-94.649 9.384-178.36 22.85-83.712 13.466-180.84-40.445-225.927-111.874-45.087-71.43-.674-168.36 87.986-142.514 54.26 15.816 90.618 54.9 123.365 88.044z" stroke="<?= $linha  ?>" stroke-width="6" fill="none"/></svg>
  </div>
  <div class="comment__list comment--<?= $type; ?>">
    <section class="comment__list__item">
      <div class="comment__list__item__text">
      <span class="comment__list__item__text__aspas" style="color: <?= $aspas ?>">
      “
            </span>
        <p class="content"><?php block_field('texto'); ?></p>
        <p  class="author"><small><?php block_field('autor'); ?></small></p>
      </div>
      <?php if(!empty($imagem) && $tipo == 'image'): ?>
        <figure class="comment__list__item__photo">
          <img src="<?php block_field('imagem'); ?>" alt="">
        </figure>
      <?php endif; ?>
      <?php if(!empty($video) && $tipo == 'video'): ?>
        <div class="comment__list__item__video">
        <iframe width="560" height="315" src="<?= youtubeEmbed($video); ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
      <?php endif; ?>
    </section>
  </div>
</section>