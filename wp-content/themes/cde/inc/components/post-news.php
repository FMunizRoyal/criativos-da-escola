<section class="post-news">
    <a href="<?= get_permalink($post->ID); ?>">
        <figure>
            <img src="<?= get_the_post_thumbnail_url($post->ID); ?>" alt="">
        </figure>
        <div>
            <?php 
                // $arr = [];
                $categories = get_the_category($post->ID);
                // foreach($categories as $category){
                //     array_push($arr, $category->name);
                // }
            ?>
            <?php if(!empty($categories)): ?>
                <h4>
                    <?php foreach($categories as $category): ?>
                        <span><?= $categories[0]->name ?></span>
                    <?php endforeach; ?>
                </h4>
            <?php endif; ?>
            <h3><?= $post->post_title; ?></h3>
        </div>
    </a>
</section>