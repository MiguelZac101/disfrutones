<?php get_header(); ?>

<main id="content" class="site-main">
    <div class="container" style="max-width: 1140px; margin: 80px auto; padding: 0 15px;">
        <?php if (have_posts()) : ?>
            
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="margin-bottom: 40px;">
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <div class="entry-content">
                        <?php the_excerpt(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
            
            <?php the_posts_navigation(); ?>
            
        <?php else : ?>
            <p>No se encontró contenido.</p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>