<?php 
  $argsDesafio = array(
    'post_type' => 'opcoes',
    'name'        => 'desafio',
    'post_status' => 'publish',
    'numberposts' => 1
  );
  $optionsDesafio = get_posts($argsDesafio);
  $idDesafio = $optionsDesafio[0]->ID;
  $image = get_field('od_imagem', $idDesafio)
?>

<?php if(get_field('od_ativo', $idDesafio)): ?>
  <section class="aside__desafio <?= (is_singular('projetos-pelo-mundo') || is_singular('historia')) ? 'aside__desafio--margin' : ''?>">
  <img src="<?= $image['sizes']['medium'] ?>" alt="<?= $image['alt'] ?>" alt="Logo Desafio" >
  <p><?= get_field('od_texto', $idDesafio) ?></p>
  <a href="<?= esc_url(get_field('od_link', $idDesafio)) ?>" target="_blank" rel="noopener noreferrer" class="btn btn--secondary"><?= get_field('od_legenda_botao', $idDesafio) ?></a>
</section>
<?php endif; ?>