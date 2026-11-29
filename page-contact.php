
<?php
/**
 * Template Name: TeamGene Contact Page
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

<body <?php body_class('teamgene-contact-page'); ?>>
<?php wp_body_open(); ?>

<!-- NAVIGATION HEADER -->

<header class="portfolio-header">

    <a class="portfolio-logo"
       href="<?php echo esc_url(home_url('/')); ?>">
        TEAM<span>GENE</span>
    </a>

    <nav class="portfolio-nav" aria-label="Main navigation">

        <a href="<?php echo esc_url(home_url('/')); ?>">
            Home
        </a>

        <a href="<?php echo esc_url(home_url('/about/')); ?>">
            About
        </a>

        <a href="<?php echo esc_url(home_url('/team/')); ?>">
            Team
        </a>

        <a href="<?php echo esc_url(home_url('/projects/')); ?>">
            Projects
        </a>

        <a class="active" aria-current="page"
           href="<?php echo esc_url(home_url('/contact/')); ?>">
            Contact
        </a>

    </nav>

</header>


<main class="tg-contact">

    <!-- HERO SECTION -->

    <section class="tg-contact-hero">

        <p class="tg-contact-eyebrow">
            GET IN TOUCH
        </p>

        <h1>
            LET'S BUILD SOMETHING<br>
            <span>TOGETHER.</span>
        </h1>

        <p class="tg-contact-subtitle">
            Great ideas begin with a conversation.
        </p>

    </section>


    <!-- CONTACT SECTION -->

    <section class="tg-contact-content">

        <!-- CONTACT INFORMATION -->

        <div class="tg-contact-info">

            <p class="tg-contact-eyebrow">
                CONNECT WITH US
            </p>

            <h2>
                LET'S <span>TALK.</span>
            </h2>

            <p class="tg-contact-description">
                Have a question, project or idea in mind?
                We'd love to hear from you. Reach out to
                our team and let's explore what we can
                create together.
            </p>


            <div class="tg-contact-details">

                <article class="tg-contact-card">

                    <div class="tg-contact-icon">
                        &#9993;
                    </div>

                    <div>
                        <h3>EMAIL</h3>

                        <a href="mailto:teamgene@example.com">
                            teamgene@example.com
                        </a>
                    </div>

                </article>


                <article class="tg-contact-card">

                    <div class="tg-contact-icon">
                        &#9678;
                    </div>

                    <div>
                        <h3>LOCATION</h3>
                        <p>Philippines</p>
                    </div>

                </article>


                <article class="tg-contact-card">

                    <div class="tg-contact-icon">
                        &lt;/&gt;
                    </div>

                    <div>
                        <h3>GITHUB</h3>

                        <a href="https://github.com/"
                           target="_blank"
                           rel="noopener noreferrer">
                            Explore our repository &rarr;
                        </a>
                    </div>

                </article>

            </div>

        </div>


        <!-- CONTACT FORM -->

        <div class="tg-contact-form-wrapper">

            <h2>Send us a message</h2>

            <p class="tg-contact-form-description">
                Fill out the form below to connect with our team.
            </p>

            <form class="tg-contact-form"
                  id="tg-contact-form">

                <div class="tg-contact-form-row">

                    <div class="tg-contact-field">

                        <label for="contact-name">
                            Your Name
                        </label>

                        <input type="text"
                               id="contact-name"
                               name="name"
                               placeholder="Enter your name"
                               required>

                    </div>

                    <div class="tg-contact-field">

                        <label for="contact-email">
                            Email Address
                        </label>

                        <input type="email"
                               id="contact-email"
                               name="email"
                               placeholder="Enter your email"
                               required>

                    </div>

                </div>


                <div class="tg-contact-field">

                    <label for="contact-subject">
                        Subject
                    </label>

                    <input type="text"
                           id="contact-subject"
                           name="subject"
                           placeholder="What is your message about?"
                           required>

                </div>


                <div class="tg-contact-field">

                    <label for="contact-message">
                        Your Message
                    </label>

                    <textarea id="contact-message"
                              name="message"
                              rows="6"
                              placeholder="Tell us what's on your mind..."
                              required></textarea>

                </div>


                <button type="submit"
                        class="tg-contact-submit">
                    Send Message &rarr;
                </button>

                <p id="tg-contact-status"
                   role="status"
                   aria-live="polite"></p>

            </form>

        </div>

    </section>


    <!-- BOTTOM CALL TO ACTION -->

    <section class="tg-contact-cta">

        <p class="tg-contact-eyebrow">
            DISCOVER MORE ABOUT US
        </p>

        <h2>
            GOOD IDEAS.<br>
            <span>GREAT COLLABORATIONS.</span>
        </h2>

        <p>
  Thank you for reaching out to TeamGene. We appreciate your interest and look forward to connecting, collaborating and bringing new ideas to life.
        </p>

        <div class="tg-contact-buttons">

         <a class="tg-contact-btn primary"
       href="<?php echo esc_url(home_url('/')); ?>">
        &larr; Back to Home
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


<!-- DEMO FORM SCRIPT -->

<script>
document.getElementById('tg-contact-form')
    .addEventListener('submit', function(event) {

        event.preventDefault();

        document.getElementById('tg-contact-status')
            .textContent =
            'This is a demo form. Email delivery is not yet connected.';

    });
</script>

<?php wp_footer(); ?>

</body>
</html>
