<?php
/* Template Name: Perguntas Frequentes */
get_header();
?>

<?php include(locate_template('/inc/components/internal-banner.php'));?>

<main class="faq">
  <div class="container">
    <div class="dropdown hide-desk">
      <p class="dropdown__selected"><?= get_field('faq_item')[0]['titulo']?></p>
      <ul class="dropdown__list">
        <?php  
          $i = 0;
          while (have_rows('faq_item')): 
            the_row(); 
        ?>
          <li data-faq="item<?= $i?>" class="<?= (!$i) ? 'active' : '' ?>"><?= get_sub_field('titulo'); ?></li>
        <?php 
          $i++;
          endwhile;
        ?>
      </ul>
    </div>
    <ul class="faq__nav hide-mobile">
      <?php  
        $i = 0;
        while (have_rows('faq_item')): 
          the_row(); 
      ?>
        <li data-faq="item<?= $i?>" class="<?= (!$i) ? 'active' : '' ?>"><button><?= get_sub_field('titulo'); ?></button></li>
      <?php 
        $i++;
        endwhile;
      ?>
    </ul>
    <div class="faq__wrapper">
      <?php  
        $j = 0;
        while (have_rows('faq_item')): 
          the_row(); 
      ?>
      <div class="faq__list <?= (!$j) ? 'active' : '' ?>" id="item<?= $j?>">
        <?php 
          $x = 0; 
          while (have_rows('perguntas')):  
            the_row(); 
        ?>
          <section class="faq__list__item <?= (!$x) ? 'active' : '' ?>">
            <div class="faq__list__item__head">
              <h3><?= get_sub_field('titulo') ?> </h3>
              <button>
                <i class="icon-arrow-faq"></i>
              </button>
            </div>
            <div class="faq__list__item__body">
              <?= get_sub_field('resposta') ?>
            </div>
          </section>
        <?php $x++; endwhile; ?>
      </div>
        <?php 
          $j++;
          endwhile;
        ?>
    </div>
  </div>
</main>

<?php get_footer(); ?>