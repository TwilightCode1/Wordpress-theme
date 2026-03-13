<div id="comments">

<?php
if (have_comments()) :
?>

<h3>Comentarii</h3>

<ul>
    <?php wp_list_comments(); ?>
</ul>

<?php
endif;

comment_form();
?>

</div>