
<?php
/**
 * Template Name: TeamGene Projects
 * Template Post Type: page
 */





?>


<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="portfolio-header">
    <a class="portfolio-logo"
       href="<?php echo esc_url(home_url('/')); ?>">
        TEAM<span>GENE</span>
    </a>

    <nav class="portfolio-nav" aria-label="Main navigation">

    <a class="<?php echo is_front_page() ? 'active' : ''; ?>"
       href="<?php echo esc_url(home_url('/')); ?>">
        Home
    </a>

    <a class="<?php echo is_page('about') ? 'active' : ''; ?>"
       href="<?php echo esc_url(home_url('/about/')); ?>">
        About
    </a>

    <a class="<?php echo is_page('team') ? 'active' : ''; ?>"
       href="<?php echo esc_url(home_url('/team/')); ?>">
        Team
    </a>

    <a class="<?php echo is_page('projects') ? 'active' : ''; ?>"
       href="<?php echo esc_url(home_url('/projects/')); ?>">
        Projects
    </a>

    <a class="<?php echo is_page('contact') ? 'active' : ''; ?>"
       href="<?php echo esc_url(home_url('/contact/')); ?>">
        Contact
    </a>

</nav>
</header>


<main class="teamgene-projects">

    <!-- HERO SECTION -->
    <section class="projects-hero">
        <div class="projects-container">

            <p class="projects-eyebrow">
                WELCOME TO OUR WORK
            </p>

            <h1>
                OUR <span>PROJECTS.</span>
            </h1>

            <p class="projects-intro">
                Explore the projects we've worked on as a team.
                From creative concepts to functional digital solutions,
                every project reflects our passion for technology,
                collaboration and innovation.
            </p>

        </div>
    </section>

 <!-- FEATURED WORK -->
<section class="tg-featured-work">

    <h2>Featured Work</h2>

    <p class="tg-featured-caption">
        Explore our collaborative projects that showcase our
        technical knowledge, creativity, teamwork and commitment
        to continuous learning.
    </p>

    <?php
    $featured_projects = [
        [
            'number' => '01',
            'title' => 'Project One',
            'category' => 'Capstone Project',

           'images' => [
                '/assets/images/project-4.png',
                '/assets/images/project-5.jpg',
                '/assets/images/project-6.png'
            ],

            'description' => 'Logistics Management System, Real-Time Truck Monitoring; GPS Tracking, Cargo Monitoring,  Payroll Management, and Delivery',

            'details' => 'The Logistics Management System is a web-based application designed to streamline deliveries, shipment tracking, inventory and transportation management while improving operational efficiency and decision-making.',

            'technologies' => [
            'HTML5',
            'CSS3',
            'JavaScript',
            'PHP',
            'MySQL',
            'Bootstrap',
            'AJAX',
            'Chart.js',
            'Visual Studio Code',
            'Git',
            'GitHub',
            'Laragon',
            'phpMyAdmin'
        ]
        ],
        [
            'number' => '02',
            'title' => 'Project Two',
            'category' => 'Portfolio Project',

            'images' => [
                '/assets/images/project-1.png',
                '/assets/images/project-2.png',
                '/assets/images/project-3.png'
            ],

            'description' => 'The TeamGene Portfolio is a collaborative website showcasing our teams identity, individual skills, achievements and completed projects through a modern and interactive digital platform.',

            'details' => 'Built with WordPress and modern web technologies, the portfolio features responsive layouts, member profiles, animations and interactive galleries, deployed through GitHub and Render.',

            'technologies' => [
                'HTML5',
                'CSS3',
                'JavaScript',
                'PHP',
                'MySQL',
                'WordPress',
                'Visual Studio Code',
                'Laragon',
                'HeidiSQL',
                'Git',
                'GitHub',
                'Simply Static',
                'Render'
            ]
        ]
    ];
    ?>


    <!-- FEATURED PROJECT CARDS -->

    <div class="tg-featured-grid">

        <?php foreach ($featured_projects as $project) : ?>

            <button
                type="button"
                class="tg-work-card"
                data-tg-open="tg-project-<?php echo esc_attr($project['number']); ?>"
                aria-haspopup="dialog"
            >

                <span class="tg-work-cover">

                    <span class="tg-work-brand">
                        TEAMGENE
                    </span>

                    <span class="tg-work-number">

                        <?php echo esc_html($project['number']); ?>

                    </span>

                </span>

                <span class="tg-work-content">

                    <span class="tg-work-meta">

                        <span>

                            <?php echo esc_html($project['number']); ?>

                        </span>

                        <span>

                            <?php echo esc_html($project['category']); ?>

                        </span>

                    </span>

                    <span class="tg-work-title">

                        <?php echo esc_html($project['title']); ?>

                    </span>

                    <span class="tg-work-description">

                        <?php echo esc_html($project['description']); ?>

                    </span>

                    <span class="tg-work-preview">

                        Project Preview ↗

                    </span>

                </span>

            </button>

        <?php endforeach; ?>

    </div>

</section>


<!-- PROJECT MODALS -->

<?php foreach ($featured_projects as $project) : ?>

    <dialog
        class="tg-work-modal"
        id="tg-project-<?php echo esc_attr($project['number']); ?>"
        aria-labelledby="tg-title-<?php echo esc_attr($project['number']); ?>"
    >

        <div class="tg-modal-body">

            <!-- CLOSE BUTTON -->

            <button
                type="button"
                class="tg-modal-close"
                aria-label="Close project preview"
            >
                &times;
            </button>


            <!-- THREE PHOTO GALLERY -->

            <div class="tg-project-gallery">

                <?php foreach ($project['images'] as $index => $image) : ?>

                    <button
                        type="button"
                        class="tg-project-photo"
                        aria-haspopup="dialog"
                        aria-label="Enlarge photo <?php echo esc_attr($index + 1); ?>"
                    >

                        <img
                            src="<?php echo esc_url(get_stylesheet_directory_uri() . $image); ?>"
                            alt="<?php echo esc_attr($project['title'] . ' screenshot ' . ($index + 1)); ?>"
                        >

                        <span class="tg-photo-expand" aria-hidden="true">

                            ＋

                        </span>

                    </button>

                <?php endforeach; ?>

            </div>


            <!-- PROJECT DETAILS -->

            <div class="tg-modal-content">

                <span class="tg-modal-category">

                    <?php echo esc_html($project['category']); ?>

                </span>

                <h2 id="tg-title-<?php echo esc_attr($project['number']); ?>">

                    <?php echo esc_html($project['title']); ?>

                </h2>

                <h3>Project Overview</h3>

                <p>

                    <?php echo esc_html($project['description']); ?>

                </p>

                <h3>Project Details</h3>

                <p>

                    <?php echo esc_html($project['details']); ?>

                </p>

                <h3>Technologies Used</h3>

                <div class="tg-modal-technologies">

                    <?php foreach ($project['technologies'] as $technology) : ?>

                        <span>

                            <?php echo esc_html($technology); ?>

                        </span>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

    </dialog>

<?php endforeach; ?>


<!-- EXPANDED IMAGE LIGHTBOX -->

<dialog
    id="tg-project-lightbox"
    class="tg-project-lightbox"
    aria-label="Expanded project picture"
>

    <button
        type="button"
        class="tg-lightbox-close"
        aria-label="Close expanded picture"
        autofocus
    >
        &times;
    </button>

    <img
        id="tg-lightbox-image"
        alt="Expanded project picture"
    >

</dialog>


<!-- PROJECT MODAL AND IMAGE LIGHTBOX JAVASCRIPT -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    const projectCards = document.querySelectorAll('.tg-work-card');
    const projectModals = document.querySelectorAll('.tg-work-modal');
    const projectPhotos = document.querySelectorAll('.tg-project-photo');

    const lightbox = document.getElementById('tg-project-lightbox');
    const lightboxImage = document.getElementById('tg-lightbox-image');
    const lightboxClose = lightbox.querySelector('.tg-lightbox-close');

    let selectedPhoto = null;


    // OPEN PROJECT MODAL

    projectCards.forEach(function (card) {

        card.addEventListener('click', function () {

            const modalId = card.dataset.tgOpen;
            const modal = document.getElementById(modalId);

            if (modal && !modal.open) {

                modal.showModal();

            }

        });

    });


    // CLOSE PROJECT MODAL

    projectModals.forEach(function (modal) {

        const closeButton = modal.querySelector('.tg-modal-close');

        closeButton.addEventListener('click', function () {

            modal.close();

        });

        modal.addEventListener('click', function (event) {

            if (event.target === modal) {

                modal.close();

            }

        });

    });


    // EXPAND PROJECT PICTURES

    projectPhotos.forEach(function (photo) {

        photo.addEventListener('click', function (event) {

            event.preventDefault();
            event.stopPropagation();

            const image = photo.querySelector('img');

            selectedPhoto = photo;

            lightboxImage.src = image.currentSrc || image.src;
            lightboxImage.alt = image.alt;

            if (!lightbox.open) {

                lightbox.showModal();

            }

        });

    });


    // CLOSE EXPANDED IMAGE

    lightboxClose.addEventListener('click', function () {

        lightbox.close();

    });


    // CLICK OUTSIDE TO CLOSE LIGHTBOX

    lightbox.addEventListener('click', function (event) {

        const rect = lightbox.getBoundingClientRect();

        if (
            event.clientX < rect.left ||
            event.clientX > rect.right ||
            event.clientY < rect.top ||
            event.clientY > rect.bottom
        ) {

            lightbox.close();

        }

    });


    // PREVENT ESCAPE FROM CLOSING BOTH MODALS

    lightbox.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            event.stopPropagation();

        }

    });


    // RETURN TO ORIGINAL PROJECT MODAL

    lightbox.addEventListener('close', function () {

        lightboxImage.removeAttribute('src');

        if (selectedPhoto) {

            selectedPhoto.focus();

        }

    });

});
</script>


<!-- PROJECT MODALS -->

<?php foreach ($featured_projects as $project) : ?>

    <dialog
        class="tg-work-modal"
        id="tg-project-<?php echo esc_attr($project['number']); ?>"
        aria-labelledby="tg-title-<?php echo esc_attr($project['number']); ?>"
    >

        <div class="tg-modal-body">

            <button
                type="button"
                class="tg-modal-close"
                aria-label="Close project preview"
            >
                &times;
            </button>


            <!-- PROJECT PHOTO GALLERY -->

            <div class="tg-project-gallery">

                <?php foreach ($project['images'] as $index => $image) : ?>

                    <button
                        type="button"
                        class="tg-project-photo"
                        aria-haspopup="dialog"
                        aria-label="Enlarge photo <?php echo esc_attr($index + 1); ?>"
                    >

                        <img
                            src="<?php echo esc_url(get_stylesheet_directory_uri() . '/images/' . $image); ?>"
                            alt="<?php echo esc_attr($project['title'] . ' screenshot ' . ($index + 1)); ?>"
                        >

                        <span class="tg-photo-expand" aria-hidden="true">
                            ＋
                        </span>

                    </button>

                <?php endforeach; ?>

            </div>


            <!-- PROJECT INFORMATION -->

            <div class="tg-modal-content">

                <span class="tg-modal-category">

                    <?php echo esc_html($project['category']); ?>

                </span>

                <h2 id="tg-title-<?php echo esc_attr($project['number']); ?>">

                    <?php echo esc_html($project['title']); ?>

                </h2>

                <h3>Project Overview</h3>

                <p>

                    <?php echo esc_html($project['description']); ?>

                </p>

                <h3>Project Details</h3>

                <p>

                    <?php echo esc_html($project['details']); ?>

                </p>

                <h3>Technologies Used</h3>

                <div class="tg-modal-technologies">

                    <?php foreach ($project['technologies'] as $technology) : ?>

                        <span>

                            <?php echo esc_html($technology); ?>

                        </span>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

    </dialog>

<?php endforeach; ?>


<!-- FULLSCREEN IMAGE LIGHTBOX -->

<dialog
    id="tg-project-lightbox"
    class="tg-project-lightbox"
    aria-label="Expanded project picture"
>

    <button
        type="button"
        class="tg-lightbox-close"
        aria-label="Close expanded picture"
        autofocus
    >
        &times;
    </button>

    <img
        id="tg-lightbox-image"
        alt="Expanded project picture"
    >

</dialog>


<!-- PROJECT MODAL AND LIGHTBOX SCRIPT -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    const projectCards = document.querySelectorAll('.tg-work-card');
    const projectModals = document.querySelectorAll('.tg-work-modal');
    const projectPhotos = document.querySelectorAll('.tg-project-photo');

    const lightbox = document.getElementById('tg-project-lightbox');
    const lightboxImage = document.getElementById('tg-lightbox-image');
    const lightboxClose = lightbox.querySelector('.tg-lightbox-close');

    let selectedPhoto = null;


    // OPEN PROJECT MODAL

    projectCards.forEach(function (card) {

        card.addEventListener('click', function () {

            const modalId = card.dataset.tgOpen;
            const modal = document.getElementById(modalId);

            if (modal && !modal.open) {
                modal.showModal();
            }

        });

    });


    // CLOSE PROJECT MODAL

    projectModals.forEach(function (modal) {

        const closeButton = modal.querySelector('.tg-modal-close');

        closeButton.addEventListener('click', function () {

            modal.close();

        });

        modal.addEventListener('click', function (event) {

            if (event.target === modal) {
                modal.close();
            }

        });

    });


    // EXPAND SELECTED PROJECT PHOTO

    projectPhotos.forEach(function (photo) {

        photo.addEventListener('click', function (event) {

            event.preventDefault();
            event.stopPropagation();

            const image = photo.querySelector('img');

            selectedPhoto = photo;

            lightboxImage.src = image.currentSrc || image.src;
            lightboxImage.alt = image.alt;

            if (!lightbox.open) {
                lightbox.showModal();
            }

        });

    });


    // CLOSE EXPANDED PHOTO

    lightboxClose.addEventListener('click', function () {

        lightbox.close();

    });


    // CLOSE LIGHTBOX WHEN CLICKING OUTSIDE

    lightbox.addEventListener('click', function (event) {

        const rect = lightbox.getBoundingClientRect();

        if (
            event.clientX < rect.left ||
            event.clientX > rect.right ||
            event.clientY < rect.top ||
            event.clientY > rect.bottom
        ) {

            lightbox.close();

        }

    });


    // PREVENT ESCAPE FROM CLOSING BOTH MODALS

    lightbox.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            event.stopPropagation();

        }

    });


    // RETURN TO ORIGINAL PROJECT MODAL

    lightbox.addEventListener('close', function () {

        lightboxImage.removeAttribute('src');

        if (selectedPhoto) {

            selectedPhoto.focus();

        }

    });

});
</script>

<!-- =========================================
     TECHNOLOGIES AND TOOLS
========================================= -->

<section class="tg-home-tools">

    <div class="tg-home-tools-heading">

        <p class="tg-home-tools-eyebrow">
            TECHNOLOGIES &amp; TOOLS
        </p>

        <h2>THE TOOLS BEHIND <span>OUR WORK.</span></h2>

        <p class="tg-home-tools-description">
            The technologies we use to turn ideas
            into meaningful digital experiences.
        </p>

    </div>

    <?php
    $tg_tools = array(
        array(
            'HTML',
            'html5/html5-original.svg',
            'https://developer.mozilla.org/en-US/docs/Web/HTML'
        ),
        array(
            'CSS',
            'css3/css3-original.svg',
            'https://developer.mozilla.org/en-US/docs/Web/CSS'
        ),
        array(
            'JavaScript',
            'javascript/javascript-original.svg',
            'https://developer.mozilla.org/en-US/docs/Web/JavaScript'
        ),
        array(
            'PHP',
            'php/php-original.svg',
            'https://www.php.net/'
        ),
        array(
            'WordPress',
            'wordpress/wordpress-original.svg',
            'https://wordpress.org/'
        ),
        array(
            'VS Code',
            'vscode/vscode-original.svg',
            'https://code.visualstudio.com/'
        )
    );
    ?>

    <div class="tg-tools-slider">

        <div class="tg-tools-track">

            <?php for ($i = 0; $i < 2; $i++) : ?>

                <div class="tg-tools-group"
                    <?php if ($i === 1) echo 'aria-hidden="true"'; ?>>

                    <?php foreach ($tg_tools as $tool) : ?>

                        <a class="tg-home-tool tg-tool-link"
                           href="<?php echo esc_url($tool[2]); ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           title="<?php echo esc_attr('Learn more about ' . $tool[0]); ?>"
                           <?php if ($i === 1) echo 'tabindex="-1"'; ?>>

                            <img
                                src="<?php echo esc_url(
                                    'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/' . $tool[1]
                                ); ?>"
                                alt=""
                            >

                            <span>
                                <?php echo esc_html($tool[0]); ?>
                            </span>

                        </a>

                    <?php endforeach; ?>

                </div>

            <?php endfor; ?>

        </div>

    </div>

</section>

</main>
<footer class="portfolio-footer">
    <p>
        &copy; <?php echo esc_html(date('Y')); ?>
        TeamGene Portfolio. All rights reserved.
    </p>
</footer>

<?php wp_footer(); ?>
</body>
</html>


