<?php
/* Template Name: Politica Privacidade */
get_header();
?>

<?php include(locate_template('/inc/components/internal-banner.php'));?>

<main class="privacy">
  <div class="container2">
    <div class="privacy__content">
      <?php 
        if (have_posts()): 
            while (have_posts()):
                the_post();
                the_content();
            endwhile;
        endif; 
      ?>
    </div>
  </div>
</main>