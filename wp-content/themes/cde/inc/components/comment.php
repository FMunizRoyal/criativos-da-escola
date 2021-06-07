
<div class="comment__carrossel">
  <?php if( have_rows('ap_comentarios')): ?>
    <section class="comment comment--<?= get_field('c_lado'); ?>">
      <div class="comment__svgs">
        <svg width="619" height="297" xmlns="http://www.w3.org/2000/svg"><path d="M313.095 235.025C176.344 164.346 32.917 185.355 4.109 130.848-22.86 79.818 122.246 79.131 224.565 26.732c102.32-52.4 250.187-23.577 338.28 49.611 88.092 73.188 71.445 216.71-53.735 220.514-76.61 2.33-139.886-32.825-196.015-61.832z" fill="<?= get_field('cor_destaque') ? get_field('cor_destaque') : 'transparent' ?>" fill-rule="evenodd"/></svg>
        <svg width="430" height="268" xmlns="http://www.w3.org/2000/svg"><path d="M232.931 96.174c79.785 80.752 185.166 98.68 192.936 143.494 7.274 41.956-94.649 9.384-178.36 22.85-83.712 13.466-180.84-40.445-225.927-111.874-45.087-71.43-.674-168.36 87.986-142.514 54.26 15.816 90.618 54.9 123.365 88.044z" stroke="<?= get_field('cor_linha_destaque') ?>" stroke-width="6" fill="none"/></svg>
      </div>
      <div class="comment__list">
        <?php  while (have_rows('ap_comentarios')): the_row(); ?>
          <section class="comment__list__item comment__list__item--<?= get_sub_field('c_tipo'); ?>">
            <div class="comment__list__item__text">
            <span class="comment__list__item__text__aspas" style="color: <?= get_field('cor_aspas')?>">
            “
            </span>
              <p class="content"><?= get_sub_field('texto') ?></p>
              <p  class="author"><small><?= get_sub_field('autor') ?></small></p>
            </div>
            <?php if(get_sub_field('c_tipo') === 'image'): ?>
              <figure class="comment__list__item__photo">
                <?php $image = get_sub_field('imagem'); ?>
                <img src="<?= $image['sizes']['medium'] ?>" alt="<?= $image['alt'] ?>" >
              </figure>
            <?php endif; ?>

            <?php if(get_sub_field('c_tipo') === 'video'): ?>
              <div class="comment__list__item__video">
                <iframe width="560" height="315" src="<?= youtubeEmbed(get_sub_field('video')); ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                
              </div>
            <?php endif; ?>
          </section>
        <?php endwhile; ?>
      </div>
    </section>
  <?php endif; ?>
</div>