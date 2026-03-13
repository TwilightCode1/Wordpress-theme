<?php get_header(); ?>

<main>

<h2>Arhivă postări</h2>

<?php
if (have_posts()) :
    while (have_posts()) : the_post();
?>

<article>
    <h3>
        <a href="<?php the_permalink(); ?>">
            <?php the_title(); ?>
        </a>
    </h3>

    <?php the_excerpt(); ?>
</article>

<?php
    endwhile;
else :
?>

<p>Nu există postări.</p>

<?php endif; ?>

</main>

<?php get_sidebar(); ?>
<?php get_footer(); ?>