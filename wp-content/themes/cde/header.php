<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

	<?php if(is_single()): ?>
    <meta property="og:title" content="<?= get_the_title() ?>">
    <meta property="og:url" content="<?= get_permalink() ?>">
    <meta property="og:image" itemprop="image" content="<?php $image = get_field('s_destaque'); if(!empty($image)) { echo $image['url']; } else { get_the_post_thumbnail_url(); } ?>">
    <meta property="og:type" content="website">
    <meta property="og:description" content="<?= excerpt(1000); ?>">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= get_the_title() ?>">
    <meta name="twitter:site" content="<?= get_permalink() ?>">
    <meta name="twitter:description" content="<?= excerpt(1000); ?>">
    <meta name="twitter:image:src" content="<?= get_the_post_thumbnail_url() ?>">
	<?php elseif(is_page()): ?>
    <meta property="og:title" content="<?= get_the_title() ?>">
    <meta property="og:url" content="<?= get_permalink() ?>">
    <meta property="og:image" itemprop="image" content="<?= get_the_post_thumbnail_url() ?>">
    <meta property="og:type" content="website">
    <meta property="og:description" content="<?= excerpt(1000); ?>">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= get_the_title() ?>">
    <meta name="twitter:site" content="<?= get_permalink() ?>">
    <meta name="twitter:description" content="<?= excerpt(1000); ?>">
    <meta name="twitter:image:src" content="<?= get_the_post_thumbnail_url() ?>">
	<?php else: ?>
		<meta property="og:site_name" content="Criativos da Escola" />
		<meta property="og:title" content="Criativos da Escola" />
		<meta property="og:description" content="">
		<meta property="og:type" content="website" />
		<meta property="og:image" content="<?= get_template_directory_uri(); ?>/assets/img/share.jpg" />
		<meta name="twitter:title" content="Criativos da Escola" />
		<meta name="twitter:image" content="<?= get_template_directory_uri(); ?>/assets/img/share.jpg" />
		<meta name="twitter:card" content="summary" />
  	<?php endif; ?>

	<link rel="icon" href="<?= get_template_directory_uri(); ?>/assets/img/favicon.png" sizes="32x32" />
	<link rel="icon" href="<?= get_template_directory_uri(); ?>/assets/img/favicon.png" sizes="192x192" />
	<link rel="apple-touch-icon" href="<?= get_template_directory_uri(); ?>/assets/img/favicon.png" />
	<meta name="msapplication-TileImage" content="<?= get_template_directory_uri(); ?>/assets/img/favicon.png" />
	
	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&display=swap" rel="stylesheet">
 
	 <!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-RT1MZQELE0"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());
	  gtag('config', 'G-RT1MZQELE0');
	</script>

	<!-- Load Facebook SDK for JavaScript -->
	<div id="fb-root"></div>
	<script>(function(d, s, id) {
		var js, fjs = d.getElementsByTagName(s)[0];
		if (d.getElementById(id)) return;
		js = d.createElement(s); js.id = id;
		js.src = "//connect.facebook.net/en_US/sdk.js#xfbml=1&version=v2.6";
		fjs.parentNode.insertBefore(js, fjs);
	}(document, 'script', 'facebook-jssdk'));
	</script>
	<script>
		var baseUrl = '<?= get_template_directory_uri(); ?>';
		var baseAdmin = '<?= admin_url('admin-ajax.php '); ?>';
	</script>
	<title><?= is_front_page() ? "Criativos da Escola" : 'Criativos da Escola | '.get_the_title() ?></title>
	<?php wp_head(); ?>
</head>

<?php

$argsDesafio = array(
	'post_type' => 'opcoes',
	'name'        => 'desafio',
	'post_status' => 'publish',
	'numberposts' => 1
);
$optionsDesafio = get_posts($argsDesafio);
$idDesafio = $optionsDesafio[0]->ID;

?>

<body <?php body_class(); ?>>
	<header class="header" id="a11y_menuPrincipal">
		<a href="<?= home_url(); ?>" tabindex="1" class="header__logo">
			<img src="<?= get_template_directory_uri(); ?>/assets/img/logo-cde.svg" alt="Logo Criativos da Escola">
		</a>
		<section class="header__topbar <?= get_field('od_ativo', $idDesafio) ? '' : 'header__topbar--size' ?>">
			<div class="header__topbar__wrapper">
				<?php if(get_field('od_ativo', $idDesafio)): ?>
					<a href="" target="_blank"  tabindex="2" class="desafio btn btn--primary btn--small btn--uppercase">Ir para o desafio 2021</a>
				<?php endif; ?>
				<?php include(locate_template('/inc/components/search.php'));?>
				<ul class="header__topbar__social">
					<?php include(locate_template('/inc/parts/social.php'));?>
				</ul>
			</div>
		</section>
		<section class="header__mobile-bar">
			<a href="" class="header__mobile-bar__btn">
				<img src="<?= get_template_directory_uri(); ?>/assets/img/icons/menu.svg" alt="botão menu">
			</a>
		</section>
		<nav class="header__menu">
			<div class="header__menu__mobile-head hide-desk">
				<img src="<?= get_template_directory_uri(); ?>/assets/img/logo-cde-mobile.svg" alt="Logo Criativos da Escola" class="logo">
				<a href="" class="header__mobile-bar__btn">
					<img src="<?= get_template_directory_uri(); ?>/assets/img/icons/closem.svg" alt="botão fechar">
				</a>
			</div>
			<div class="header__menu__search hide-desk">
				<?php include(locate_template('/inc/components/search.php'));?>
			</div>
			<div class="header__menu__wrapper">
				<?php include(locate_template('/inc/parts/menu.php'));?>
				<a href="<?= home_url(); ?>/o-criativos/design-for-change/" target="_blank" class="header__menu__dfc">
					<img src="<?= get_template_directory_uri(); ?>/assets/img/logo-dfc.svg" alt="logo design for change" class="dfc"/>
				</a>
			</div>
		</nav>
	</header>
	