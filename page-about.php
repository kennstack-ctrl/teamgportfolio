<?php
/**
 * Template Name: TeamGene About Page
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

<body <?php body_class('teamgene-about-page'); ?>>
<?php wp_body_open(); ?>

<!-- NAVIGATION HEADER -->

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

<main class="tg-about">

    <!-- HERO SECTION -->

    <section class="tg-about-hero">

        <p class="tg-about-eyebrow">
            GET TO KNOW US
        </p>

        <h1>
            BEHIND THE CODE.<br>
            <span>BEYOND THE IDEAS.</span>
        </h1>

        <p class="tg-about-subtitle">
            Different minds. Shared vision. One team.
        </p>

    </section>


    <!-- ABOUT INTRODUCTION -->

    <section class="tg-about-intro">

        <div class="tg-about-intro-heading">

            <p class="tg-about-eyebrow">OUR IDENTITY</p>

            <h2>
                WHO WE<br>
                <span>ARE.</span>
            </h2>

        </div>

        <div class="tg-about-intro-text">

            <p>
                TeamGene is a group of students brought together by a shared passion for innovation, creativity and problem-solving. We believe that technology is more than just writing code — it is about creating meaningful experiences, addressing real-world challenges and turning ideas into practical solutions.
            </p>

            <p>
                With skills, perspectives and individual strengths, we work collaboratively to develop functional, reliable and user-focused digital solutions. We value open communication, teamwork and creative thinking, recognising that great ideas often come from combining different perspectives, each member plays an important role in achieving our shared goals.
            </p>
           
            <p>
               As aspiring technology professionals, we are committed to continuous learning, exploring emerging technologies and improving our technical and creative abilities. We embrace challenges as opportunities to discover new possibilities, strengthen our skills and grow both individually and as a team.
            </p>
  
        </div>

    </section>


    <!-- TEAM PHOTO GALLERY -->

<section class="tg-about-gallery">

    <div class="tg-about-section-heading">

        <p class="tg-about-eyebrow">
            BEHIND THE SCENES
        </p>

        <h2>
            MORE THAN <span>JUST CODE.</span>
        </h2>

        <p class="tg-gallery-description">
            A glimpse into our journey, collaboration
            and creativity.
        </p>

    </div>
<div class="tg-photo-gallery">

    <!-- LEFT COLUMN -->
    <div class="tg-gallery-column">

        <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/pic1.jpg'); ?>" 
             alt="TeamGene">

        <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/pic2.jpg'); ?>" 
             alt="TeamGene">

    </div>

    <!-- CENTER COLUMN -->
    <div class="tg-gallery-column tg-gallery-center">

        <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/pic3.jpg'); ?>" 
             alt="TeamGene">

    </div>

    <!-- RIGHT COLUMN -->
    <div class="tg-gallery-column">

        <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/pic4.jpg'); ?>" 
             alt="TeamGene">

        <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/pic5.jpg'); ?>" 
             alt="TeamGene">

    </div>

</div>
</div>

</section>

    <!-- MISSION AND VISION -->

    <section class="tg-about-purpose">

        <div class="tg-about-section-heading">

            <p class="tg-about-eyebrow">WHAT DRIVES US</p>

            <h2>OUR <span>PURPOSE.</span></h2>

        </div>

        <div class="tg-about-purpose-grid">

            <article class="tg-about-card">

                <span class="tg-about-number">01</span>

                <h3>OUR MISSION</h3>

                <p>
                    To create innovative, practical and reliable
                    digital solutions through collaboration,
                    technical knowledge and continuous learning.
                </p>

            </article>

            <article class="tg-about-card">

                <span class="tg-about-number">02</span>

                <h3>OUR VISION</h3>

                <p>
                    To become a forward-thinking team that
                    embraces technological advancements and
                    develops meaningful solutions that make
                    a positive impact.
                </p>

            </article>

        </div>

    </section>


    <!-- CORE VALUES -->

    <section class="tg-about-values">

        <div class="tg-about-section-heading">

            <p class="tg-about-eyebrow">WHAT WE BELIEVE IN</p>

            <h2>OUR CORE <span>VALUES.</span></h2>

        </div>

        <div class="tg-about-values-grid">

            <article class="tg-about-card">

                <span class="tg-about-number">01</span>

                <h3>COLLABORATION</h3>

                <p>
                    We combine our individual strengths
                    to achieve shared goals.
                </p>

            </article>

            <article class="tg-about-card">

                <span class="tg-about-number">02</span>

                <h3>INNOVATION</h3>

                <p>
                    We embrace new ideas and creative
                    approaches to solving problems.
                </p>

            </article>

            <article class="tg-about-card">

                <span class="tg-about-number">03</span>

                <h3>INTEGRITY</h3>

                <p>
                    We value honesty, accountability
                    and responsibility in everything we do.
                </p>

            </article>

            <article class="tg-about-card">

                <span class="tg-about-number">04</span>

                <h3>CONTINUOUS LEARNING</h3>

                <p>
                    We believe every challenge is an
                    opportunity to grow and improve.
                </p>

            </article>

        </div>

    </section>


    <!-- WHAT WE DO -->

    <section class="tg-about-expertise">

        <div class="tg-about-section-heading">

            <p class="tg-about-eyebrow">OUR CAPABILITIES</p>

            <h2>WHAT WE <span>DO.</span></h2>

        </div>

        <div class="tg-about-expertise-list">

            <div class="tg-about-expertise-item">
                <span>01</span>
                <h3>Project Planning and Management</h3>
                <span aria-hidden="true">&rarr;</span>
            </div>

            <div class="tg-about-expertise-item">
                <span>02</span>
                <h3>System Analysis and Design</h3>
                <span aria-hidden="true">&rarr;</span>
            </div>

            <div class="tg-about-expertise-item">
                <span>03</span>
                <h3>Technical Research and Documentation</h3>
                <span aria-hidden="true">&rarr;</span>
            </div>

            <div class="tg-about-expertise-item">
                <span>04</span>
                <h3>Software and Web Development</h3>
                <span aria-hidden="true">&rarr;</span>
            </div>

        </div>

    </section>


    <!-- CALL TO ACTION -->

    <section class="tg-about-cta">

        <p class="tg-about-eyebrow">THE PEOPLE BEHIND THE WORK</p>

     
        <p>
            Behind every project is a team committed to turning
            ideas into reality. Together, we learn, create and
            build towards a better digital future.
        </p>

        <div class="tg-about-buttons">

            <a class="tg-about-btn primary"
               href="<?php echo esc_url(home_url('/team/')); ?>">
                Meet Our Team &rarr;
            </a>

            <a class="tg-about-btn secondary"
               href="<?php echo esc_url(home_url('/projects/')); ?>">
                Explore Projects
            </a>

        </div>

    </section>

</main>


<!-- FOOTER -->

<footer class="portfolio-footer">

    <p>
        &copy; <?php echo esc_html(date('Y')); ?>
        TeamGene Portfolio. All rights reserved.
    </p>

</footer>

<?php wp_footer(); ?>

</body>
</html>
