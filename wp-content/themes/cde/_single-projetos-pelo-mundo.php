<?php get_header(); ?>

<?php include(locate_template('/inc/components/internal-banner.php'));?>

<main class="single single--world">
  <div class="container">
    <div class="single__head">
      <figure>
        <img src="" alt="">
      </figure>
      <div class="single__head__content">
        <h3>EMEF Maria Emília de Paula</h3>
        <p><small>Escola Pública Municipal</small></p>
        <p>Sapiranga - RS</p>
        <p><strong>Ano de Inscrição: </strong>2019</p>
        <div class="single__head__content__status">
          <i class="icon-crow"></i>
          <p>status <strong>Premiado</strong></p>
        </div>
        <div class="single__head__content__ods">
          <p><strong>ODS</strong></p>
          <ul>
            <li><img src="" alt=""></li>
            <li><img src="" alt=""></li>
            <li><img src="" alt=""></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="single__body">
      <article>
        <?php include(locate_template('/inc/parts/single-body-head.php'));?>
        <p>A importância da coletividade na transformação do mundo foi ressaltada no discurso do Papa Francisco, durante a cerimônia de encerramento da Conferência de Crianças e Jovens <strong>“Eu Posso”</strong>, que aconteceu no último sábado, dia 30 de novembro, no Vaticano, na Itália. O evento reuniu estudantes de mais de 40 países para trocar experiências de vida e mostrar como cada um deles vem modificando suas realidades e, assim, transformando o mundo em um espaço melhor. A delegação brasileira foi composta por sete grupos, com representantes dos estados do Amazonas, Bahia, Ceará, Minas Gerais, Pernambuco, Rio Grande do Norte e Rio Grande do Sul, premiados no <strong>Desafio Criativos da Escola</strong>, de 2019.</p>
        <figure>
          <img src="" alt="">
          <figcaption>Representantes da Missão Galo apresentam o projeto para estudantes e educadores de vários países / Alícia Peres</figcaption>
        </figure>
        <section class="single__comment">
          <div class="single__comment__svgs">
          </div>
          <p>“As crianças, juntamente com os professores, foram chamadas para construir uma aldeia global da educação, onde existe uma rede de relações humanas, que é o melhor remédio contra todas as formas de discriminação, violência e bullying”</p>
          <p><small>ressaltou o Papa</small></p>
        </section>
        <p>O Papa também destacou que os adultos podem aprender com jovens que estão na vanguarda da conservação da natureza.</p>
        <p>“A conferência foi um convite para toda a sociedade olhar para essas ações e criar redes que garantam sua existência e continuidade. Foram cerca de dois mil estudantes de mais de 40 países que realizam projetos de mudança em suas escolas e comunidades. Permanecemos apostando no protagonismo dos estudantes e aprendendo ainda mais com esses meninos e meninas, além de sempre nos inspirarmos com suas ações nas mais diferentes realidades de todo o mundo”, aponta Angélica Gonçalves, coordenadora do Criativos da Escola.</p>
        <section class="single__movie">
          <figure>
            <img src="" alt="">
            <figcaption>Criativos da Escola se divertem no Coliseu / Alícia Peres</figcaption>
          </figure>
        </section>

        <?php include(locate_template('/inc/parts/single-like.php'));?>

      </article>
      <aside class="aside">
        <?php include(locate_template('/inc/parts/aside-desafio.php'));?>
        <section class="aside__lasts">
          <h3>últimas <strong>Histórias</strong></h3>
          <?php include(locate_template('/inc/components/aside-post.php'));?>
        </section>
        <section class="aside__like">
          <h3>últimas <strong>Histórias</strong></h3>
          <?php include(locate_template('/inc/components/aside-post.php'));?>
        </section>
      </aside>
    </div>
  </div>
</main>

<?php get_footer(); ?>