
<?php
/**
 * Template Name: TeamGene Contact Page
 * Template Post Type: page
 */

$contact_status = '';
$contact_success = false;

$tg_contact_name = '';
$tg_contact_email = '';
$tg_contact_subject = '';
$tg_contact_message = '';

if (
    $_SERVER['REQUEST_METHOD'] === 'GET' &&
    isset($_GET['tg_sent']) &&
    $_GET['tg_sent'] === 'success'
) {
    $contact_success = true;

    $contact_status = 'Thank you! Your message has been sent successfully.';
}

/* =========================================
   CONTACT FORM PROCESSING
========================================= */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['tg_contact_submit'])
) {

    $nonce = sanitize_text_field(
        wp_unslash($_POST['tg_contact_nonce'] ?? '')
    );

    if (!wp_verify_nonce($nonce, 'tg_contact_action')) {

        $contact_status = 'Security verification failed. Please refresh the page and try again.';

    } else {

        $name = sanitize_text_field(
            wp_unslash($_POST['tg_name'] ?? '')
        );

        $email = sanitize_email(
            wp_unslash($_POST['tg_email'] ?? '')
        );

        $subject = sanitize_text_field(
            wp_unslash($_POST['tg_subject'] ?? '')
        );

        $message = sanitize_textarea_field(
            wp_unslash($_POST['tg_message'] ?? '')
        );

        $website = sanitize_text_field(
            wp_unslash($_POST['tg_website'] ?? '')
        );

        if (!empty($website)) {

            $contact_status = 'Unable to submit your message.';

        } elseif (
            empty($name) ||
            empty($email) ||
            empty($subject) ||
            empty($message)
        ) {

            $contact_status = 'Please complete all required fields.';

        } elseif (!is_email($email)) {

            $contact_status = 'Please enter a valid email address.';

        } elseif (
            strlen($name) > 100 ||
            strlen($email) > 254 ||
            strlen($subject) > 200 ||
            strlen($message) > 5000
        ) {

            $contact_status = 'Your message exceeds the allowed length.';

        } else {

            /* RECIPIENT EMAIL */

            $to = 'kentzy09@gmail.com';

            $email_subject = 'TeamGene Contact: ' . $subject;

            $email_body =
                "New message from TeamGene Portfolio\n\n" .
                "Name: " . $name . "\n" .
                "Email: " . $email . "\n" .
                "Subject: " . $subject . "\n\n" .
                "Message:\n" . $message;

            $headers = array(
                'Content-Type: text/plain; charset=UTF-8',
                'From: TeamGene Portfolio <kentzy09@gmail.com>',
                'Reply-To: ' . $email
            );

            /* SEND EMAIL USING WP MAIL SMTP */

            $sent = wp_mail(
                $to,
                $email_subject,
                $email_body,
                $headers
            );

           if ($sent) {

    wp_safe_redirect(
        add_query_arg(
            'tg_sent',
            'success',
            get_permalink()
        ) . '#tg-contact-form',
        303
    );

    exit;

} else {

    $contact_status = 'Unable to send your message. Please try again later.';

}

        }

    }

}
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

    <meta charset="<?php bloginfo('charset'); ?>">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <?php wp_head(); ?>

</head>

<body <?php body_class('teamgene-contact-page'); ?>>

<?php wp_body_open(); ?>


<!-- =========================================
     NAVIGATION HEADER
========================================= -->

<header class="portfolio-header">

    <a class="portfolio-logo"
       href="<?php echo esc_url(home_url('/')); ?>">

        TEAM<span>GENE</span>

    </a>

    <nav class="portfolio-nav"
         aria-label="Main navigation">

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

        <a class="active"
           aria-current="page"
           href="<?php echo esc_url(home_url('/contact/')); ?>">
            Contact
        </a>

    </nav>

</header>


<main class="tg-contact">


    <!-- =========================================
         HERO SECTION
    ========================================= -->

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


    <!-- =========================================
         CONTACT SECTION
    ========================================= -->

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


            <!-- CONTACT CARDS -->

            <div class="tg-contact-details">


                <!-- EMAIL -->

                <a class="tg-contact-card"
                   href="mailto:kentzy09@gmail.com">

                    <div class="tg-contact-icon">
                        &#9993;
                    </div>

                    <div>

                        <h3>EMAIL</h3>

                        <span>kentzy09@gmail.com</span>

                    </div>

                </a>


               <!-- LOCATION -->
                <a class="tg-contact-card"
                   href="https://www.google.com/maps/search/?api=1&amp;query=Opol+Misamis+Oriental+Philippines"
                   target="_blank"
                   rel="noopener noreferrer">

                    <div class="tg-contact-icon">
                            &#9678;
                    </div>

                    <div>
                    <h3>LOCATION</h3>
                    <span>Opol, Misamis Oriental, Philippines</span>
                    </div>

                </a>

                <!-- GITHUB -->

                <a class="tg-contact-card"
                   href="https://github.com/kennstack-ctrl/teamgportfolio"
                   target="_blank"
                   rel="noopener noreferrer">

                    <div class="tg-contact-icon">
                        &lt;/&gt;
                    </div>

                    <div>

                        <h3>GITHUB</h3>

                        <span>
                            Explore our repository &rarr;
                        </span>

                    </div>

                </a>

            </div>

        </div>


        <!-- =========================================
             FUNCTIONAL CONTACT FORM
        ========================================= -->

        <div class="tg-contact-form-wrapper">

            <h2>Send us a message</h2>

            <p class="tg-contact-form-description">

                Fill out the form below to connect
                with our team.

            </p>


            <form class="tg-contact-form"
                  id="tg-contact-form"
                  method="POST"
                  action="<?php echo esc_url(get_permalink()); ?>#tg-contact-form">


                <!-- SECURITY VERIFICATION -->

                <?php wp_nonce_field(
                    'tg_contact_action',
                    'tg_contact_nonce'
                ); ?>

                <input type="hidden"
                       name="tg_contact_submit"
                       value="1">


                <!-- BASIC SPAM PROTECTION -->

                <div hidden aria-hidden="true">

                    <label for="contact-website">
                        Leave this field empty
                    </label>

                    <input type="text"
                           id="contact-website"
                           name="tg_website"
                           tabindex="-1"
                           autocomplete="off">

                </div>


                <!-- NAME AND EMAIL ROW -->

                <div class="tg-contact-form-row">


                    <!-- YOUR NAME -->

                    <div class="tg-contact-field">

                        <label for="contact-name">
                            Your Name
                        </label>
                    <input type="text"
                        id="contact-name"
                        name="tg_name"
                        placeholder="Enter your name"
                        value="<?php echo esc_attr($tg_contact_name); ?>"
                        autocomplete="name"
                        maxlength="100"
                        required>

                    </div>


                    <!-- EMAIL ADDRESS -->

                    <div class="tg-contact-field">

                        <label for="contact-email">
                            Email Address
                        </label>

                        <input type="email"
                               id="contact-email"
                               name="tg_email"
                               placeholder="Enter your email"
                               value="<?php echo esc_attr($tg_contact_email ?? ''); ?>"
                               autocomplete="email"
                               maxlength="254"
                               required>

                    </div>

                </div>


                <!-- SUBJECT -->

                <div class="tg-contact-field">

                    <label for="contact-subject">
                        Subject
                    </label>

                    <input type="text"
                           id="contact-subject"
                           name="tg_subject"
                           placeholder="What is your message about?"
                           value="<?php echo esc_attr($subject ?? ''); ?>"
                           maxlength="200"
                           required>

                </div>


                <!-- YOUR MESSAGE -->

                <div class="tg-contact-field">

                    <label for="contact-message">
                        Your Message
                    </label>

                    <textarea id="contact-message"
                              name="tg_message"
                              rows="6"
                              maxlength="5000"
                              placeholder="Tell us what's on your mind..."
                              required><?php echo esc_textarea($message ?? ''); ?></textarea>

                </div>


                <!-- SEND MESSAGE BUTTON -->

                <button type="submit"
                        class="tg-contact-submit">

                    Send Message &rarr;

                </button>


                <!-- SUCCESS OR ERROR NOTIFICATION -->

                <?php if (!empty($contact_status)) : ?>

                    <p id="tg-contact-status"
                       class="<?php echo $contact_success
                           ? 'tg-contact-success'
                           : 'tg-contact-error'; ?>"
                       role="status"
                       aria-live="polite">

                        <?php echo esc_html($contact_status); ?>

                    </p>

                <?php endif; ?>


            </form>

        </div>

    </section>


    <!-- =========================================
         BOTTOM CALL TO ACTION
    ========================================= -->

    <section class="tg-contact-cta">

        <p class="tg-contact-eyebrow">
            DISCOVER MORE ABOUT US
        </p>

        <h2>
            GOOD IDEAS.<br>
            <span>GREAT COLLABORATIONS.</span>
        </h2>

        <p>

            Thank you for reaching out to TeamGene.
            We appreciate your interest and look forward
            to connecting, collaborating and bringing
            new ideas to life.

        </p>

        <div class="tg-contact-buttons">

            <a class="tg-contact-btn primary"
               href="<?php echo esc_url(home_url('/')); ?>">

                &larr; Back to Home

            </a>

        </div>

    </section>

</main>


<!-- =========================================
     FOOTER
========================================= -->

<footer class="portfolio-footer">

    <p>

        &copy; <?php echo esc_html(date('Y')); ?>
        TeamGene Portfolio. All rights reserved.

    </p>

</footer>


<!-- =========================================
     CONTACT FORM LOADING EFFECT
========================================= -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('tg-contact-form');

    if (!form) return;

    const submitButton = form.querySelector('.tg-contact-submit');

    form.addEventListener('submit', function () {

        submitButton.disabled = true;

        submitButton.innerHTML = `
            <span class="tg-contact-spinner"></span>
            Sending Message...
        `;

    });

    window.addEventListener('pageshow', function () {

        submitButton.disabled = false;

        submitButton.innerHTML = 'Send Message &rarr;';

    });

});

</script>


<?php wp_footer(); ?>

</body>
</html>
