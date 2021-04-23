<?php
/* Template Name: Banco de Projetos */
get_header();
?>

<?php include(locate_template('/inc/components/internal-banner.php'));?>

<main class="base-projects">
  <figure class="base-projects__featured hide-desk">
    <?php $image = get_field('db_imagem_mobile') ?>
    <img src="<?= $image['sizes']['large'] ?>" alt="<?= $image['alt'] ?>" >
  </figure>
  <div class="base-projects__content">
    <div class="container">
      <?php $image = get_field('db_imagem_desk') ?>
      <img src="<?= $image['sizes']['large'] ?>" alt="<?= $image['alt'] ?>" class=" hide-mobile">
      <?php 
        if (have_posts()): 
            while (have_posts()):
                the_post();
                the_content();
            endwhile;
        endif; 
      ?>
    </div>
  </div>
  <div class="filter">
      <div class="container">
        <form action="" class="filter__wrapper base-projects__filter">
          <label>
            <input type="text" placeholder="Nome do Projeto" id="search">
            <button type="submit"><i class="icon-search"></i></button>
          </label>
          <span class="filter__button hide-desk"></span>
          <label class="dropdown">
            <select name="" class="select2-course_years">
              <option></option>
            </select>
          </label>
          <label class="dropdown">
            <select name="" class="select2-schools">
              <option></option>
            </select>
          </label>
          <label class="dropdown">
            <select name="" class="select2-uf">
              <option></option> 
            </select>
          </label>
          <label class="dropdown">
            <select name="" class="select2-years">
              <option></option>
            </select>
          </label>
          <label class="dropdown">
            <select name="" class="select2-situations">
              <option></option>
            </select>
          </label>
          <label class="dropdown">
            <select name="" class="select2-ods">
              <option></option>
            </select>
          </label>
          <label class="dropdown">
            <select name="" class="select2-themes">
              <option></option>
            </select>
          </label>
          <div class="filter__clear" data-clear>
            <p>Limpar filtro</p>
          </div>
        </form>
      </div>
    </div>

  <div class="base-projects__posts">
    <div class="container">
      <div class="base-projects__posts__grid">
      </div>
      <div class="base-projects__posts__grid__loadmore">
        <a href="" class="btn btn--primary" data-loadmore="project">Carregar mais projetos</a>
      </div>
    </div>
  </div>

</main>

<?php get_footer(); ?>