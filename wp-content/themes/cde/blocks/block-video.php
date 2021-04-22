<?php
    $legenda = block_field( 'legenda', $echo = false);
    $imagem = block_field('imagem', $echo = false);
?>

<section class="video">
  <button class="video__play">
    <svg width="34px" height="38px" viewBox="0 0 34 38" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
        <title>play</title>
        <g id="Desktop" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
            <g id="03.1---Projetos-Pelo-Mundo" transform="translate(-523.000000, -2795.000000)" fill="#882D8E" fill-rule="nonzero">
                <g id="Vídeo" transform="translate(178.000000, 2614.000000)">
                    <g id="Play" transform="translate(313.000000, 156.000000)">
                        <path d="M64.2098262,40.9317397 L37.494796,25.4874449 C35.3241998,24.2331989 32,25.450337 32,28.5525548 L32,59.4337229 C32,62.216813 35.0889254,63.8940887 37.494796,62.4988328 L64.2098262,47.0619596 C66.5929283,45.6889684 66.6005178,42.3047308 64.2098262,40.9317397 Z" id="play"></path>
                    </g>
                </g>
            </g>
        </g>
    </svg>
  </button>
  <figure>
    <img src="<?php block_field('imagem'); ?>" alt="<?php block_field('legenda'); ?>">
    <figcaption><?php block_field('legenda'); ?></figcaption>
  </figure>
</section>