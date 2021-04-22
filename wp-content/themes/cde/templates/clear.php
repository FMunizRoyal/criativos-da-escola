<?php
/* Template Name: WPBakery */
get_header();
?>

<?php include(locate_template('/inc/components/internal-banner.php'));?>

<main>
  <?php 
    if (have_posts()): 
        while (have_posts()):
            the_post();
            the_content();
        endwhile;
    endif; 
  ?>
</main>