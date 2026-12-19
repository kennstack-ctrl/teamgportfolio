
<?php
/**
 * Template Name: TeamGene Showcase
 * TeamGene Portfolio - Team Page
 */

$members = [
    [
        'name' => 'Rayver Jay Jamis',
        'role' => 'Project Manager',
        'image' => 'm1.png',
        'slug' => 'member-one',
        'color' => '#1684C7',
        'dark_color' => '#1684C7'
    ],
    [
        'name' => 'Clint Raven Tayanes',
        'role' => 'Technical Writer',
        'image' => 'm2.png',
        'slug' => 'member-two',
        'color' => '#1684C7',
        'dark_color' => '#1684C7'
    ],
    [
        'name' => 'Kenan Bokingo',
        'role' => 'System Analyst',
        'image' => 'm3.png',
        'slug' => 'member-three',
        'color' => '#1684C7',
        'dark_color' => '#1684C7'
    ],
    [
        'name' => 'Jose Gabriel Bonalos',
        'role' => 'Programmer',
        'image' => 'm4.png',
        'slug' => 'member-four',
        'color' => '#1684C7',
        'dark_color' => '#1684C7'
    ]
];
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

<main class="team-showcase">

    <div class="team-heading">
        <p>THE PEOPLE BEHIND THE PROJECT</p>
        <h1>MEET THE FOUR <span class="tg-blue">HORSEMEN.</span></h1>
    </div>

    <div class="team-cards">

        <?php foreach ($members as $member) : ?>

            <a
                class="team-card"
                href="<?php echo esc_url(
                    home_url('/' . $member['slug'] . '/')
                ); ?>"
                style="
                    --card-color: <?php echo esc_attr($member['color']); ?>;
                    --card-dark: <?php echo esc_attr($member['dark_color']); ?>;
                "
            >

                <div class="team-photo">
                    <img
                        src="<?php echo esc_url(
                            get_stylesheet_directory_uri()
                            . '/assets/images/'
                            . $member['image']
                        ); ?>"
                        alt="<?php echo esc_attr($member['name']); ?>"
                    >
                </div>

                <div class="team-info">
                    <h3><?php echo esc_html($member['name']); ?></h3>
                    <p><?php echo esc_html($member['role']); ?></p>
                    <span>VIEW PROFILE →</span>
                </div>

            </a>

        <?php endforeach; ?>

    </div>

</main>

 <!-- INFINITE SCROLLING TEXT -->

<section class="tg-marquee" aria-label="Create, innovate, collaborate and develop">

    <div class="tg-marquee-track" aria-hidden="true">

        <div class="tg-marquee-group">
            <span>CREATE</span>
            <span class="tg-marquee-star">✦</span>
            <span>INNOVATE</span>
            <span class="tg-marquee-star">✦</span>
            <span>COLLABORATE</span>
            <span class="tg-marquee-star">✦</span>
            <span>DEVELOP</span>
            <span class="tg-marquee-star">✦</span>
        </div>

        <div class="tg-marquee-group">
            <span>CREATE</span>
            <span class="tg-marquee-star">✦</span>
            <span>INNOVATE</span>
            <span class="tg-marquee-star">✦</span>
            <span>COLLABORATE</span>
            <span class="tg-marquee-star">✦</span>
            <span>DEVELOP</span>
            <span class="tg-marquee-star">✦</span>
        </div>

    </div>

</section>


<footer class="portfolio-footer">
    <p>
        &copy; <?php echo esc_html(date('Y')); ?>
        TeamGene Portfolio. All rights reserved.
    </p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
