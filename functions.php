<?php

function tema_mea_load_styles() {
    wp_enqueue_style(
        'tema-mea-style',
        get_stylesheet_uri()
    );
}

add_action('wp_enqueue_scripts', 'tema_mea_load_styles');

?>