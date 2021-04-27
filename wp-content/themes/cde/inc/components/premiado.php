<section class="awarded__content">
  <div class="container">
    <div class="awarded__content__wrapper"> 
      <div class="awarded__content__text">
        <?php 
          $content = $post->post_content;
          $content = apply_filters('the_content', $content);
          $content = str_replace(']]>', ']]&gt;', $content);
          echo $content;
        ?>
      </div>
      <figure class="awarded__content__image">
        <img src="<?= get_the_post_thumbnail_url($post->ID); ?>" alt="">
      </figure>
    </div>
  </div>
</section>

<?php $groups = get_field('grupos', $post->ID); ?>
<?php if( $groups): ?>
  <section class="awarded__list">
    <div class="container">
      <h2 class="title">Premiados</h2>
      <div class="awarded__list__wrapper">
        <?php if($groups): ?>
          <div class="dropdown hide-desk">
            <p class="dropdown__selected"><?= $groups[0]['g_itens'][0]['cidade_uf']; ?></p>
            <ul class="dropdown__list">
              <?php foreach ($groups as $key => $group ) : ?>
                <?php if($group['g_titulo']): ?>
                  <li><p><?= $group['g_titulo']; ?></p></li>
                <?php endif; ?>
                <?php $itens = $groups[$key]['g_itens'];  ?>
                <?php if($itens):?>
                  <?php  foreach ($itens as $id => $item) :  ?>
                    <li class="<?= $i == 0 ? 'active' : ''?>" data-award="<?= $group['g_titulo'].'-'.$id.'-'.$item['cidade_uf']; ?>"><?= $item['cidade_uf']; ?></li>
                  <?php endforeach; ?>
                <?php endif; ?>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>
        <div class="awarded__list__carrossel">
          <div class="awarded__list__carrossel__nav">
            <span class="prev"></span>
            <span class="next"></span>
          </div>
          <aside class="awarded__list__nav hide-mobile">
            <div class="awarded__list__nav__wrapper">
            <?php  $i = 0; foreach ($groups as $key=> $group ) : ?>
              <div class="awarded__list__nav__item ">
                <?php if($group['g_titulo']): ?>
                  <p><?= $group['g_titulo']; ?></p>
                <?php endif; ?>
                <?php $itens = $groups[$key]['g_itens']; ?>
                <?php if($itens): ?>
                  <ul>
                    <?php  foreach ($itens as $id => $item) :?>
                      <li class="<?= $i == 0 ? 'active' : ''?>" data-award="<?= $group['g_titulo'].'-'.$id.'-'.$item['cidade_uf']; ?>"><?= $item['cidade_uf']; ?></li>
                    <?php $i++; endforeach; ?>
                  </ul>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
            </div>
          </aside>
        </div>
        <section class="awarded__list__content">
          <?php  $j = 0;  foreach ($groups as $key=> $group ) : the_row();?>
            <?php $itens = $groups[$key]['g_itens']; ?>
            <?php  foreach ($itens as $id => $item) : the_row(); ?>
              <article class="awarded__list__content__item <?= $j == 0 ? 'active' : ''?>" data-award-content="<?= $group['g_titulo'].'-'.$id.'-'.$item['cidade_uf']; ?>">
                <figure>
                  <?php $image = $item['g_imagem'] ?>
                  <img src="<?= $image['sizes']['large'] ?>" alt="<?= $image['alt'] ?>" >
                </figure>
                <?= $item['g_conteudo']; ?>
                <?php if($item['link_do_projeto']): ?>
                  <a href="<?= $item['link_do_projeto']?>" target="_blank" class="btn btn--primary">Veja mais sobre o projeto</a>
                <?php endif ?>
              </article>
            <?php $j++; endforeach; ?>
          <?php endforeach; ?>
        </section>
      </div>
    </div>
  </section>
<?php endif; ?>