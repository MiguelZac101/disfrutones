<?php get_header(); ?>

<main>
    <?php 
    while (have_posts()) : the_post();
        the_content(); // Aquí se imprime tu bloque Hero Home
    endwhile; 
    ?>
</main>

<?php get_footer(); ?>