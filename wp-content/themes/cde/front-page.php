<?php get_header(); ?>

<main class="home" id="a11y_contedoPrincipal">
    <div class="home__banner">
        <?php  
            while (have_rows('featured_posts', get_option('page_on_front')) ) : the_row(); 
            $featured = get_post(get_sub_field('post'));
        ?>
            <section class="home__banner__item <?= get_sub_field('posicao_da_imagem') ?>">
                <div class="home__banner__item__text">
                    <div class="home__banner__item__text__wrapper">
                        <h2><?= get_sub_field('tipo') === 'internal' ? $featured->post_title : get_sub_field('b_titulo'); ?></h2>
                        <?php if(get_sub_field('tipo') === 'internal'): ?>
                            <?php if(!empty($featured->post_excerpt) && get_post_type($featured->ID) !== 'historia'): ?>
                                <p><?= $featured->post_excerpt; ?></p>
                            <?php elseif(get_post_type($featured->ID) === 'historia' && !empty(get_field('resumo', $featured->ID))): ?>
                                <p><?= get_field('resumo', $featured->ID); ?></p>
                            <?php endif; ?>
                            <a href="<?= get_permalink($featured->ID)?>" class="btn btn--white">Ver mais</a>
                        <?php else: ?>
                            <p><?= get_sub_field('b_descricao'); ?></p>
                            <?php if(!empty(get_sub_field('b_botao'))): ?>
                                <a href="<?= get_sub_field('b_link') ?>" target="_blank" class="btn btn--white"><?= get_sub_field('b_botao') ?></a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <figure class="home__banner__item__image">
                    <?php $image = get_sub_field('tipo') === 'internal' ? get_field('s_destaque', $featured->ID) : get_sub_field('b_imagem')  ?>
                    <?php if(empty(get_sub_field('video'))): ?>
                        <?php if(get_sub_field('tipo') === 'internal') : ?>
                            <a href="<?= get_permalink($featured->ID)?>">
                                <img src="<?= $image['sizes']['large'] ?>" alt="<?= $image['alt'] ?>" >
                            </a>
                        <?php else: ?>
                            <a href="<?= get_sub_field('b_link')?>" target="_blank">
                                <img src="<?= $image['sizes']['large'] ?>" alt="<?= $image['alt'] ?>" >
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <!-- <div class="home__banner__item__image__video" data-video="<?= get_sub_field('video'); ?>">
                            <button class="home__banner__item__image__video__play" >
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
                            <img src="<?= $image['sizes']['large'] ?>" alt="<?= $image['alt'] ?>" >
                        </div> -->
                        <div class="home__banner__item__image__video">
                            <iframe width="560" height="315" src="<?= youtubeEmbed(get_sub_field('video')); ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                    <?php endif; ?>
                </figure>
            </section>
        <?php endwhile; ?>
    </div>

    <section class="home__histories">
        <div class="container">
            <h2>Histórias em destaque</h2>
            <div class="home__histories__grid">
                <?php
                $ids_histories = get_field('h_posts');
                if(count($ids_histories) < 5){
                    $morePosts = get_posts(array(
                      'numberposts' => 5 - count($ids_histories) ,
                      'post_type' => 'historia',
                      'fields' => 'ids',
                      'exclude' => $ids_histories,
                      'order' => 'DESC'
                    ));
                    $ids_histories = array_merge($ids_histories, $morePosts);
                };
                $histories = get_posts(array(
                    'post_type' => 'historia',
                    'include' => $ids_histories,
                    'order' => 'DESC'
                ));
                foreach($histories as $post): setup_postdata($post) ?>
                    <?php include(locate_template('/inc/components/post-history.php'));?>
                <?php endforeach; ?>
                <?php if(count($histories) > 3): ?>
                    <section class="post-history post-history--center">
                        <a href="<?= home_url(); ?>/historia/" class="btn btn--primary">
                            Ver mais histórias
                        </a>
                    </section>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php if( have_rows('ap_itens', get_option('page_on_front'))): ?>
        <section class="home__support">
            <div class="container">
                <h2>Apoio Educativo</h2>
                <div class="home__support__gallery">
                    <?php  while (have_rows('ap_itens', get_option('page_on_front')) ) : the_row(); ?>
                    <section class="home__support__gallery__item">
                        <?php $image = get_sub_field('ap_imagem') ?>
                        <figure>
                            <img src="<?= $image['sizes']['large'] ?>" alt="<?= $image['alt'] ?>" >
                        </figure>
                        <div>
                            <h3> <?= get_sub_field('ap_titulo') ?> </h3>
                            <?php if(!empty(get_sub_field('ap_link')) && !empty(get_sub_field('ap_legenda_botao'))): ?>
                                <a href="<?= get_sub_field('ap_link') ?>" class="btn btn--primary"><?= get_sub_field('ap_legenda_botao') ?></a>
                        </div>
                        <?php endif; ?>
                    </section>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="newsletter">
        <div class="container">
            <div class="newsletter__grid">
                <div class="newsletter__grid__text">
                    <h2>Fique por dentro</h2>
                    <p>Cadastre-se para receber nosso boletim por e-mail.</p>
                </div>
                <div class="newsletter__grid__form">
                    <?= do_shortcode('[mc4wp_form id="454"]') ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>