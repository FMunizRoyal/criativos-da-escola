<?php 
    $status = get_term_by('id', get_field('project_status', get_the_ID()), 'histories_status'); 

    // echo var_dump($status);
?>

<section class="post-history">
    <a href="<?= get_permalink($post->ID); ?>">
        <figure>
            <img src="<?= get_the_post_thumbnail_url($post->ID); ?>" alt="">
            <?php if(!empty($status) && $status->name != "Inscrito" && !is_front_page()): ?>
            <figcaption>
                <?php $icone = get_field('icone', $status->taxonomy . '_' . $status->term_id); ?>
                <img src="<?= $icone['url'] ?>" alt="<?= $status->name; ?>">
                <p><?= $status->name; ?></p>
            </figcaption>
            <?php endif; ?>
        </figure>
        <div>
            <?php 
                $themes =  get_the_terms($post->ID, 'histories_themes');
            ?>
            <?php if(!empty($themes) && !is_front_page()): ?>
            <h4>
                <?php for($i = 0; $i < count($themes); $i++): ?>
                    <?= $themes[$i]->name; ?>
                    <?= ($i !== (count($themes) - 1)) ? ', ':'' ?>
                <?php endfor; ?>
            </h4>
            <?php endif; ?>
            <h3><?= $post->post_title; ?></h3>
        </div>
        <!-- <p class="date">SP, 28/02/2020</p> -->
    </a>
</section>