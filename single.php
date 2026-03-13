<?php get_header(); ?>

<main>

<?php
if (have_posts()) :
    while (have_posts()) : the_post();
?>

<article>
    <h1><?php the_title(); ?></h1>
    <p><?php the_content(); ?></p>
</article>

<?php comments_template(); ?>

<?php
    endwhile;
endif;
?>

</main>

<?php get_sidebar(); ?>
<?php get_footer(); ?>