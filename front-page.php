
<?php
/**
 * Team G Portfolio Homepage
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
    <a class="portfolio-logo" href="<?php echo esc_url(home_url('/')); ?>">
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


<main class="portfolio-home">

    <section class="portfolio-hero">
        <p class="portfolio-eyebrow">WELCOME TO OUR PORTFOLIO</p>

        <h1>WE ARE <span>TEAMGENE.</span></h1>

        <p class="portfolio-description">
            Four creative minds working together to build
            innovative digital experiences.
        </p>

        <div class="portfolio-actions">
            <a class="portfolio-btn primary"
               href="<?php echo esc_url(home_url('/team/')); ?>">
                Meet Our Team
            </a>

            <a class="portfolio-btn secondary"
               href="<?php echo esc_url(home_url('/projects/')); ?>">
                Explore Projects
            </a>
        </div>
    </section>

    <section class="portfolio-sections">

        <a class="portfolio-section-card"
           href="<?php echo esc_url(home_url('/about/')); ?>">
            <span>01 / ABOUT</span>
            <h2>Who We Are</h2>
            <p>Discover our story, goals and passion.</p>
        </a>

        <a class="portfolio-section-card"
           href="<?php echo esc_url(home_url('/team/')); ?>">
            <span>02 / TEAM</span>
            <h2>Meet the Members</h2>
            <p>Get to know the people behind Team G.</p>
        </a>

        <a class="portfolio-section-card"
           href="<?php echo esc_url(home_url('/projects/')); ?>">
            <span>03 / PROJECTS</span>
            <h2>Our Work</h2>
            <p>Explore our projects and creative solutions.</p>
        </a>

    </section>
    
    

    <!-- =========================================
     TEAMGENE ANIMATED STATISTICS
========================================= -->

<section class="tg-home-statistics">

    <div class="tg-home-statistics-grid">

        <div class="tg-home-stat-card">
            <strong class="tg-home-counter" data-target="4">
                04
            </strong>
            <span>Team Members</span>
        </div>

        <div class="tg-home-stat-card">
            <strong class="tg-home-counter" data-target="4">
                04
            </strong>
            <span>Specialised Roles</span>
        </div>

        <div class="tg-home-stat-card">
            <strong class="tg-home-counter" data-target="6">
                06
            </strong>
            <span>Technologies</span>
        </div>

        <div class="tg-home-stat-card">
            <strong class="tg-home-counter" data-target="1">
                01
            </strong>
            <span>Shared Vision</span>
        </div>


        <script>

/* =========================================
   TEAMGENE DIGITAL ROLLING COUNTER
========================================= */

(function () {

    const section = document.querySelector(
        '.tg-home-statistics'
    );

    if (!section) return;

    const counters = section.querySelectorAll(
        '.tg-home-counter'
    );

    const reduceMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    let hasAnimated = false;
    let animationFrame;


    /* CREATE ROLLING DIGITS */

    function animateNumbers() {

        if (hasAnimated) return;

        hasAnimated = true;

        const tracks = [];

        counters.forEach(function(counter) {

            const target = String(
                counter.dataset.target
            ).padStart(2, '0');


            /* ACCESSIBILITY */

            counter.setAttribute(
                'aria-label',
                target
            );


            /* REDUCED MOTION FALLBACK */

            if (reduceMotion.matches) {

                counter.textContent = target;

                return;

            }

            counter.innerHTML = '';


            /* SPLIT TARGET INTO INDIVIDUAL DIGITS */

            target.split('').forEach(
                function(digit, index) {

                    const numberWindow =
                        document.createElement('span');

                    numberWindow.className =
                        'tg-number-window';

                    numberWindow.setAttribute(
                        'aria-hidden',
                        'true'
                    );


                    const track =
                        document.createElement('span');

                    track.className =
                        'tg-number-track';


                    /* COMPLETE ROTATIONS */

                    const rounds = index + 1;

                    const steps =
                        rounds * 10 + Number(digit);


                    /* GENERATE NUMBERS */

                    for (let i = 0; i <= steps; i++) {

                        const number =
                            document.createElement('span');

                        number.className =
                            'tg-number-digit';

                        number.textContent = i % 10;

                        track.appendChild(number);

                    }


                    numberWindow.appendChild(track);

                    counter.appendChild(numberWindow);


                    tracks.push({
                        element: track,
                        steps: steps
                    });

                }
            );

        });


        /* START THE ROLLING ANIMATION */

        animationFrame = requestAnimationFrame(
            function () {

                animationFrame = requestAnimationFrame(
                    function () {

                        tracks.forEach(function(item) {

                            item.element.style.transform =
                                'translateY(-' +
                                (item.steps * 1.1) +
                                'em)';

                        });

                    }
                );

            }
        );

    }


    /* RESET WHEN SECTION LEAVES THE SCREEN */

    function resetNumbers() {

        cancelAnimationFrame(animationFrame);

        hasAnimated = false;

        counters.forEach(function(counter) {

            counter.textContent = String(
                counter.dataset.target
            ).padStart(2, '0');

        });

    }


    /* ANIMATE WHEN VISIBLE */

    if ('IntersectionObserver' in window) {

        const observer = new IntersectionObserver(

            function(entries) {

                entries.forEach(function(entry) {

                    if (
                        entry.isIntersecting &&
                        entry.intersectionRatio >= 0.2
                    ) {

                        animateNumbers();

                    } else if (!entry.isIntersecting) {

                        resetNumbers();

                    }

                });

            },

            {
                threshold: [0, 0.2]
            }

        );

        observer.observe(section);


        /* RESTART WHEN RETURNING TO THE PAGE */

        window.addEventListener('pageshow', function(event) {

            if (event.persisted) {

                resetNumbers();

                observer.unobserve(section);

                observer.observe(section);

            }

        });

    } else {

        animateNumbers();

    }

})();

</script>

    </div>

</section>


<!-- =========================================
     TEAMGENE DEVELOPMENT PROCESS
========================================= -->

<section class="tg-home-process">

    <div class="tg-home-process-heading">

        <p class="tg-home-feature-label">
            FROM CONCEPT TO CREATION
        </p>

        <h2>OUR DEVELOPMENT <span>PROCESS.</span></h2>

        <p class="tg-home-feature-description">
            How we transform ideas into meaningful
            and functional digital solutions.
        </p>

    </div>

    <div class="tg-home-process-container">

        <!-- DISCOVER -->

        <article class="tg-home-process-item">

            <div class="tg-home-process-icon"
                 aria-hidden="true">
                &#10023;
            </div>

            <div class="tg-home-process-text">

                <h3>Discover</h3>

                <p>
                    Understand the problem, identify user
                    needs and explore possible solutions.
                </p>

            </div>

        </article>


        <!-- PLAN -->

        <article class="tg-home-process-item">

            <div class="tg-home-process-icon"
                 aria-hidden="true">
                &#9776;
            </div>

            <div class="tg-home-process-text">

                <h3>Plan</h3>

                <p>
                    Organise ideas, define requirements
                    and create a structured development plan.
                </p>

            </div>

        </article>


        <!-- DEVELOP -->

        <article class="tg-home-process-item">

            <div class="tg-home-process-icon"
                 aria-hidden="true">
                &lt;/&gt;
            </div>

            <div class="tg-home-process-text">

                <h3>Develop</h3>

                <p>
                    Transform concepts into functional
                    solutions through design and programming.
                </p>

            </div>

        </article>


        <!-- REFINE -->

        <article class="tg-home-process-item">

            <div class="tg-home-process-icon"
                 aria-hidden="true">
                &#10003;
            </div>

            <div class="tg-home-process-text">

                <h3>Refine</h3>

                <p>
                    Test, improve and optimise our work
                    to deliver reliable digital experiences.
                </p>

            </div>

        </article>

    </div>

</section>


<!-- =========================================
     TEAMGENE ANIMATED TYPOGRAPHY
========================================= -->

<section class="tg-home-typography">

    <div class="tg-home-typography-container">

        <h2 aria-hidden="true">
            TOGETHER, WE
        </h2>

        <div class="tg-home-rotating-word"
             id="tg-home-rotating-word"
             aria-hidden="true">

            CREATE.

        </div>

        <span class="tg-home-sr-only">
            Together, we create, develop, innovate
            and collaborate.
        </span>

        <script>

/* =========================================
   TEAMGENE ROTATING TEXT ANIMATION
========================================= */

(function () {

    const rotatingWord = document.getElementById(
        'tg-home-rotating-word'
    );

    if (!rotatingWord) {
        return;
    }

    const words = [
        'CREATE.',
        'DEVELOP.',
        'INNOVATE.',
        'COLLABORATE.',
        'BUILD.'
    ];

    let index = 0;

    setInterval(function () {

        if (document.hidden) {
            return;
        }

        index = (index + 1) % words.length;

        rotatingWord.textContent = words[index];

        const reduceMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        if (
            !reduceMotion &&
            typeof rotatingWord.animate === 'function'
        ) {

            rotatingWord.animate([

                {
                    opacity: 0,
                    transform: 'translateY(15px)'
                },

                {
                    opacity: 1,
                    transform: 'translateY(0)'
                }

            ], {

                duration: 500,
                easing: 'ease-out'

            });

        }

    }, 2500);

})();

</script>

    </div>

</section>

</main>


 

<footer class="portfolio-footer">
    <p>&copy; <?php echo esc_html(date('Y')); ?> TeamGene Portfolio. All rights reserved.</p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
