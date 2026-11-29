
<?php
/**
 * Load Team G Portfolio stylesheet
 */

function teamgportfolio_enqueue_styles() {

    wp_enqueue_style(
        'teamgportfolio-style',
        get_stylesheet_uri(),
        array(),
        filemtime(
            get_stylesheet_directory() . '/style.css'
        )
    );

}

add_action(
    'wp_enqueue_scripts',
    'teamgportfolio_enqueue_styles'
);
