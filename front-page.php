<?php get_header(); ?>

<main id="landing">
    <?php 
    while (have_posts()) : the_post();
        the_content(); // Aquí caen todos tus bloques: Hero, Features, Footer, etc.
    endwhile; 
    ?>
</main>

<?php get_footer(); ?>