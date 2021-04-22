<?php
/* Template Name: Contato */
get_header();
?>

<?php include(locate_template('/inc/components/internal-banner.php'));?>

<main class="contact">
  <div class="container">
    <div class="contact__wrapper">
      <div class="contact__form">
        <form action="">
          <label>
            <p>Nome Completo</p>
            <input type="text">
          </label>
          <label>
            <p>E-mail</p>
            <input type="text">
          </label>
          <label>
            <p>Cidade</p>
            <input type="text">
          </label>
          <label>
            <p>Estado</p>
            <select name="" class="select2-uf"  data-placeholder="">
              <option></option>
            </select>
          </label>
          <label>
            <p>Assunto</p>
            <select name="" class="select2" data-placeholder="">
              <option></option>
              <option value="Premiação Desafio Criativos da Escola">Premiação Desafio Criativos da Escola</option>
              <option value="Dúvidas sobre um projeto/grupo de estudantes
">Dúvidas sobre um projeto/grupo de estudantes
</option>
              <option value="Materiais de apoio e ferramentas para desenvolvimento de projetos
">Materiais de apoio e ferramentas para desenvolvimento de projetos
</option>
              <option value="Cursos e formações para educadores(as)
">Cursos e formações para educadores(as)
</option>
              <option value="Parcerias institucionais
">Parcerias institucionais
</option>
              <option value="Outros">Outros</option>
            </select>
          </label>
          <label>
            <p>Mensagem</p>
            <textarea name=""></textarea>
          </label>
          <label class="checkbox">
            <input type="checkbox">
            <span></span>
            <p>Eu gostaria de receber por e-mail os conteúdos enviados pelo programa Criativos da Escola</p>
          </label>
          <button type="submit" class="btn btn--primary">Enviar Mensagem</button>
        </form>
      </div>
      <aside class="contact__aside">
        <section class="contact__aside__item">
          <h3><?= get_field('ew_titulo'); ?></h3>
          <p><a href="mailto: <?= get_field('ew_titulo'); ?>"><?= get_field('ew_email'); ?></a></p>
          <p><strong>
            <i class="icon-whatsapp"></i> <a href="tel:<?= trim(get_field('ew_ddd').str_replace('-','', get_field('ew_telefone'))); ?>"> <small><?= get_field('ew_ddd'); ?></small> <?= get_field('ew_telefone'); ?></a>
          </strong></p>
        </section>
        <section class="contact__aside__item">
          <h3><?= get_field('i_titulo'); ?></h3>
          <?= get_field('i_texto'); ?>
        </section>
      </aside>
    </div>
  </div>
</main>

<?php get_footer(); ?>