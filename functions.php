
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

/* =========================================
   TEAMGENE GLOBAL ANIMATED PARTICLES
========================================= */

function teamgene_global_particles() {
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {

        // Prevent duplicate particles on member pages
        if (document.querySelector('.tg-member-particles')) {
            return;
        }

        const container = document.createElement('div');

        container.className = 'tg-global-particles';
        container.setAttribute('aria-hidden', 'true');

        document.body.appendChild(container);

        for (let i = 0; i < 40; i++) {

            const particle = document.createElement('span');

            particle.className = 'tg-global-particle';

            const size = Math.random() * 5 + 2;

            particle.style.width = size + 'px';
            particle.style.height = size + 'px';
            particle.style.left = Math.random() * 100 + '%';

            particle.style.animationDuration =
                (Math.random() * 15 + 10) + 's';

            particle.style.animationDelay =
                -(Math.random() * 20) + 's';

            container.appendChild(particle);

        }

    });
    </script>
    <?php
}

add_action('wp_footer', 'teamgene_global_particles');
