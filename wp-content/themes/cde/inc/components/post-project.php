<section class="post-project <?= checkSituation($posts[$i]->situation) !== ''? 'post-project--'.checkSituation($posts[$i]->situation) : '' ;?>">
    <div class="post-project__content">
      <div class="post-project__content__data">
        <h3><?= $posts[$i]->title ?></h3>
        <p><strong><?= $posts[$i]->city ?></strong></p>
        <p><?= $posts[$i]->schools ?></p>
        <hr>
        <h4>Temas</h4>
        <p class="themes"><?= $posts[$i]->subject_themes ?></p>
        <p class="status">
        </p>
      </div>
      <div class="post-project__links">
        <a href="<?= home_url() ?>/historia/banco-de-projetos/projeto?code=<?= $posts[$i]->id ?>" class="btn btn--white">Saiba mais</a>
        <a href="" class="btn btn--white" data-modal="connect" data-code="<?= $posts[$i]->id ?>">Conecte-se ao projeto</a>
      </div>
    </div>
    <div class="post-project__svg">
      <svg width="350px" height="117px" viewBox="0 0 350 117" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
        <g id="Desktop" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
            <g id="08---Banco-de-Projetos" transform="translate(-177.000000, -1713.000000)" class="color">
                <g id="Group-8" transform="translate(177.000000, 1437.000000)">
                    <g id="Path" transform="translate(0.910772, 0.588889)">
                        <path d="M513.839921,801.501853 C481.137484,889.921297 298.564179,1131.51799 80.9549979,1032.34561 C-136.654183,933.17323 -84.2812284,773.920723 -104.04376,671.811175 C-123.806291,569.701627 -181.668969,506.737076 -171.255488,345.681994 C-160.354675,177.23389 167.642952,111.567171 405.969973,262.466552 C644.296993,413.365933 559.373254,678.457588 513.839921,801.501853 Z" transform="translate(197.015471, 616.902069) rotate(-264.000000) translate(-197.015471, -616.902069) "></path>
                    </g>
                </g>
            </g>
        </g>
    </svg>
    </div>
</section>