<?php get_header(); ?>
<main style="padding: 4rem 2rem; max-width: 900px; margin: 0 auto;">
    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article style="margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid rgba(255,255,255,0.07);">
                <h2 style="color: white; font-size: 1.5rem; font-weight: 700; margin-bottom: 0.75rem;">
                    <a href="<?php the_permalink(); ?>" style="color: white; text-decoration: none;"><?php the_title(); ?></a>
                </h2>
                <div style="color: rgba(255,255,255,0.5); font-size: 14px; line-height: 1.8;">
                    <?php the_excerpt(); ?>
                </div>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <p style="color: rgba(255,255,255,0.4);">No hay contenido disponible.</p>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
