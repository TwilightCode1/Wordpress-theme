<?php get_header(); ?>

<h2>Ultimele postări</h2>

<?php
$query = new WP_Query(array(
    'posts_per_page' => 5
));

if ($query->have_posts()) :
    while ($query->have_posts()) : $query->the_post();
?>

<article>
    <h3><?php the_title(); ?></h3>
    <p><?php the_excerpt(); ?></p>
</article>

<?php
    endwhile;
    wp_reset_postdata();
else :
?>

<p>Nu există postări.</p>

<?php endif; ?>

<?php get_footer(); ?>