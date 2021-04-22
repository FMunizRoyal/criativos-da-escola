<footer class="footer">
    <a href="<?= home_url(); ?>" class="footer__logo">
		<img src="<?= get_template_directory_uri(); ?>/assets/img/logo-cde-footer.svg" class="hide-mobile" alt="Logo Criativos da Escola">
        <img src="<?= get_template_directory_uri(); ?>/assets/img/logo-cde.svg" class="hide-desk" alt="Logo Criativos da Escola">
    </a>
    <div class="container">
        <div class="footer__wrapper">
            <nav class="footer__menu">
                <?php include(locate_template('/inc/parts/menu.php'));?>

                <div class="footer__cc hide-mobile">
                    <a href="https://creativecommons.org/licenses/by-nc-sa/4.0/" target="_blank">
                        <img src="<?= get_template_directory_uri(); ?>/assets/img/cc.svg" alt="">
                    </a>
                </div>
            </nav>
            <div class="footer__social">
                <p>Siga o Criativos da Escola</p>
                <ul>
                    <?php include(locate_template('/inc/parts/social.php'));?>
                </ul>
                <div class="footer__social__like">
                <div class="fb-like" data-href="https://www.facebook.com/criativosdaescola/" data-layout="button_count" data-width="100" ></div>
                </div>

                <div class="footer__initiative hide-mobile">
                    <p>Iniciativa</p>
                    <ul>
                        <li><img src="<?= get_template_directory_uri(); ?>/assets/img/logo-alana.svg" alt=""></li>
                    </ul>
                </div>
            </div>
            <div class="footer__cc hide-desk">
                <a href="https://creativecommons.org/licenses/by-nc-sa/4.0/" target="_blank">
                    <img src="<?= get_template_directory_uri(); ?>/assets/img/cc.svg" alt="">
                </a>
            </div>
            <div class="footer__initiative hide-desk">
                <p>Iniciativa</p>
                <ul>
                    <li><img src="<?= get_template_directory_uri(); ?>/assets/img/logo-alana.svg" alt=""></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="footer__scrollTop hide-mobile">
        <figure>
            <img src="<?= get_template_directory_uri(); ?>/assets/img/elements/footer/back-top.svg" alt="voltar para o topo">
        </figure>
    </div>
</footer>

<?php include(locate_template('/inc/components/modal-msg.php'));?>
<?php include(locate_template('/inc/components/modal-project.php'));?>


<?php include(locate_template('/inc/components/cookies.php'));?>

<script>$(document).ready(init);function init(){acessibleAssets.acessibilize(true,'body',1);acessibleAssets.scrollToTopPage(true)}</script>