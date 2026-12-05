
<?php
/**
 * TeamGene Individual Member Portfolio
 */

$members = [

    'member-one' => [
        'name' => 'Rayver Jay Jamis',
        'role' => 'Project Manager',
        'image' => 'jamis.png',
        'color' => '#1684C7',
        'dark_color' => '#0B344F',

        'about' => "I'm an Information Technology student with a strong interest in project planning, organisation and team management. As TeamGene's Project Manager, I help organise tasks, track project progress, coordinate with team members and ensure that project requirements are met on time. I'm responsible, organised and eager to learn while contributing to the project's success.",

        'email' => 'occ.jamis.rayverjay@gmail.com',
        'phone' => '0912 135 2561',
        'location' => 'Opol, Misamis Oriental',

        'education' => [
            [
                '2023 – Present',
                'Tertiary Education',
                'Opol Community College',
                'BS Information Technology'
            ],
            [
                '2021 – 2023',
                'Senior High School',
                'Opol National Secondary Technical School',
                ''
            ],
            [
                '2017 – 2021',
                'Junior High School',
                'Opol National Secondary Technical School',
                ''
            ],
            [
                '2012 – 2017',
                'Elementary Education',
                'Opol Central School',
                ''
            ]
        ],

        'skills' => [
            'Task and Schedule Management',
            'Communication Skills',
            'Progress Monitoring',
            'Decision-Making',
            'Team Leadership',
            'Project Planning and Coordination'
        ]
    ],

    'member-two' => [
        'name' => 'Clint Raven Tayanes',
        'role' => 'Technical Writer',
        'image' => 'tayanes.png',
        'color' => '#1684C7',
        'dark_color' => '#0B344F',

        'about' => "I'm an Information Technology student with a strong interest in technology, system development and technical documentation. I'm eager to learn new technologies, improve my skills and contribute meaningfully to team projects. As TeamGene's Technical Writer, I focus on creating clear, organised and accessible documentation.",

        'email' => 'occ.tayanes.clintraven@gmail.com',
        'phone' => '0975 0821 7658',
        'location' => 'El Salvador City, Misamis Oriental',

        'education' => [
            [
                '2023 – Present',
                'Tertiary Education',
                'Opol Community College',
                'BS Information Technology'
            ],
            [
                '2021 – 2023',
                'Senior High School',
                'Cagayan National High School',
                ''
            ],
            [
                '2017 – 2021',
                'Junior High School',
                'Cagayan National High School',
                ''
            ],
            [
                '2012 – 2017',
                'Elementary Education',
                'Baluarte Elementary School',
                ''
            ]
        ],

        'skills' => [
            'Time Management',
            'Teamwork and Collaboration',
            'Microsoft Office Applications',
            'Research and Report Writing',
            'Technical Writing and Documentation',
            'System Documentation',
            'Problem-Solving'
        ]
    ],

    'member-three' => [
        'name' => 'Kenan Bokingo',
        'role' => 'System Analyst',
        'image' => 'bokingo.png',
        'color' => '#1684C7',
        'dark_color' => '#0B344F',

        'about' => "I'm an Information Technology student with a strong interest in analysing system requirements, business processes and user needs. As TeamGene's System Analyst, I help identify problems, organise system requirements and translate user needs into clear system functions and processes. I'm detail-oriented, analytical and eager to learn.",

        'email' => 'occ.bokingo.kenan11@gmail.com',
        'phone' => '0965 042 5032',
        'location' => 'Opol, Misamis Oriental',

        'education' => [
            [
                '2023 – Present',
                'Tertiary Education',
                'Opol Community College',
                'BS Information Technology'
            ],
            [
                '2021 – 2023',
                'Senior High School',
                'Opol National Secondary Technical School',
                ''
            ],
            [
                '2017 – 2021',
                'Junior High School',
                'Opol National Secondary Technical School',
                ''
            ],
            [
                '2012 – 2017',
                'Elementary Education',
                'Opol Central School',
                ''
            ]
        ],

        'skills' => [
            'Systems Analysis',
            'Process Analysis',
            'Data Flow Diagramming',
            'Problem-Solving',
            'Critical and Analytical Thinking',
            'Database and ERD Analysis',
            'Problem-Solving and Logical Thinking'
        ]
    ],

    'member-four' => [
        'name' => 'Jose Gabriel Bonalos',
        'role' => 'Programmer',
        'image' => 'bonalos.png',
        'color' => '#1684C7',
        'dark_color' => '#0B344F',

        'about' => "I'm an Information Technology student with a strong interest in programming and system development. I enjoy creating functional applications, solving technical problems and improving system features through coding. As TeamGene's Programmer, I'm committed to learning new technologies and continuously developing my programming skills.",

        'email' => 'occ.bonalos.josegabriel21@gmail.com',
        'phone' => '0936 258 5643',
        'location' => 'Opol, Misamis Oriental',

        'education' => [
            [
                '2023 – Present',
                'Tertiary Education',
                'Opol Community College',
                'BS Information Technology'
            ],
            [
                '2021 – 2023',
                'Senior High School',
                'Opol National Secondary Technical School',
                ''
            ],
            [
                '2017 – 2021',
                'Junior High School',
                'Opol National Secondary Technical School',
                ''
            ],
            [
                '2012 – 2017',
                'Elementary Education',
                'SDA Elementary School',
                ''
            ]
        ],

        'skills' => [
            'Programming and System Development',
            'Web Development',
            'Mobile Application Development',
            'Database Design and Management',
            'Software Testing',
            'Debugging and Troubleshooting',
            'Problem-Solving and Logical Thinking'
        ]
    ]
];


$slug = get_post_field(
    'post_name',
    get_queried_object_id()
);

$member = $members[$slug] ?? null;

if (!$member) {

    status_header(404);
    nocache_headers();

    $template = get_404_template();

    if ($template) {
        include $template;
    }

    return;
}

$photo = get_stylesheet_directory_uri()
    . '/assets/images/'
    . $member['image'];

?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

    <meta charset="<?php bloginfo('charset'); ?>">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <?php wp_head(); ?>

    <style>

    /* =========================================
       TEAMGENE COLLAGE HERO
    ========================================= */

    .tg-collage-hero {
        position: relative;

        width: 100vw;
        max-width: none;

        margin-left: calc(50% - 50vw);
        margin-right: calc(50% - 50vw);

        height: 85vh;
        min-height: 650px;

        padding: 0;

        overflow: hidden;
        isolation: isolate;

        background: #090c12;

        container-type: inline-size;
        box-sizing: border-box;
    }


    /* BACKGROUND GRID */

    .tg-collage-grid {
        position: absolute;
        inset: 0;

        display: grid;
        grid-template-columns: repeat(4, 1fr);
        grid-template-rows: repeat(3, 1fr);

        gap: 10px;
        padding: 10px;

        z-index: 0;
    }

    body:has(.tg-collage-hero) {
        overflow-x: hidden;
    }

    .member-portfolio:has(.tg-collage-hero) {
        max-width: none;
        padding-left: 0;
        padding-right: 0;
    }

    .tg-collage-hero .tg-collage-grid {
        padding: 0;
    }


    /* BACKGROUND PANELS */

    .tg-collage-panel {
        position: relative;
        padding: 25px;
        overflow: hidden;

        background: #102332;
        border: 1px solid rgba(255,255,255,0.03);
    }

    .tg-collage-panel:nth-child(even) {
        background: #191d26;
    }

    .tg-collage-panel:nth-child(3n) {
        background: #142c3c;
    }

    .tg-collage-panel span {
        display: block;

        font-family: Arial, sans-serif;
        font-size: 11px;
        font-weight: 500;
        letter-spacing: 3px;

        color: #1684c7;
        opacity: 0.65;
    }


    /* DECORATIVE PANEL LINES */

    .tg-panel-lines {
        margin-top: 25px;
    }

    .tg-panel-lines i {
        display: block;
        height: 3px;
        margin-bottom: 12px;

        background: rgba(160,190,210,0.09);
    }

    .tg-panel-lines i:nth-child(1) {
        width: 90%;
    }

    .tg-panel-lines i:nth-child(2) {
        width: 75%;
    }

    .tg-panel-lines i:nth-child(3) {
        width: 85%;
    }

    .tg-panel-lines i:nth-child(4) {
        width: 55%;
    }


    /* DARK OVERLAY */

    .tg-collage-grid::after {
        content: "";
        position: absolute;
        inset: 0;

        background: rgba(0,0,0,0.25);

        pointer-events: none;
    }


    /* CENTRE PORTRAIT */

    .tg-collage-portrait {
        position: absolute;

        top: 50%;
        left: 50%;

        transform: translate(-50%, -50%);

        width: 49%;
        height: 75%;

        overflow: hidden;

        background: linear-gradient(
            110deg,
            #11131a,
            #0b344f
        );

        box-shadow: 0 15px 60px rgba(0,0,0,0.35);

        z-index: 2;
    }


    /* MEMBER IMAGE */

    .tg-collage-portrait img {
        display: block;

        width: 100%;
        height: 100%;

        max-width: none;
        max-height: none;

        object-fit: cover;
        object-position: center;

        margin: 0;
        padding: 0;
        border: none;
        border-radius: 0;

        transition: transform 0.6s ease;
    }


    /* LARGE MEMBER NAME */

    .tg-collage-hero .tg-collage-name {
        position: absolute;

        top: 54%;
        left: 50%;

        transform: translate(-50%, -50%);

        width: max-content;
        max-width: none;

        margin: 0;
        padding: 0;

        font-family: Arial, Helvetica, sans-serif;

        font-size: clamp(24px, 6.5vw, 120px);
        font-size: clamp(18px, 6.5cqw, 120px);

        font-weight: 900;
        line-height: 1;
        letter-spacing: -4px;

        text-align: center;
        text-transform: uppercase;
        white-space: nowrap;

        pointer-events: none;
    }


    /* SOLID WHITE NAME */

    .tg-collage-hero .tg-collage-solid {
        color: #ffffff;
        z-index: 1;
    }


    /* OUTLINED NAME */

    .tg-collage-hero .tg-collage-outline {
        color: transparent;
        -webkit-text-stroke: 1.5px #ffffff;
        z-index: 3;
    }


    /* =========================================
       EDUCATIONAL BACKGROUND
    ========================================= */

    .tg-cv-timeline {
        list-style: none;

        margin: 28px 0 0;
        padding: 0 0 0 24px;

        border-left: 1px solid rgba(22,132,199,0.55);
    }

    .tg-cv-timeline li {
        position: relative;
        padding: 0 0 28px 12px;
    }

    .tg-cv-timeline li:last-child {
        padding-bottom: 0;
    }

    .tg-cv-timeline li::before {
        content: "";

        position: absolute;
        left: -30px;
        top: 7px;

        width: 11px;
        height: 11px;

        border-radius: 50%;
        background: #1684C7;

        box-shadow: 0 0 12px rgba(22,132,199,0.5);
    }

    .tg-cv-year {
        color: #68b9ef;

        font-size: 13px;
        letter-spacing: 1px;
    }

    .tg-cv-timeline h3 {
        color: #ffffff;

        font-size: 20px;
        margin: 6px 0;
    }

    .tg-cv-timeline p {
        margin: 4px 0;
    }


    /* =========================================
       CONTACT INFORMATION
    ========================================= */

    .tg-cv-contact {
        display: grid;

        grid-template-columns:
            repeat(auto-fit, minmax(min(100%, 240px), 1fr));

        gap: 14px;
        margin-top: 24px;
    }

    .tg-cv-card {
        padding: 20px;

        border: 1px solid rgba(22,132,199,0.35);
        background: rgba(17,19,26,0.45);

        border-radius: 8px;

        overflow-wrap: anywhere;
    }

    .tg-cv-card strong {
        display: block;

        color: #68b9ef;

        font-size: 12px;
        letter-spacing: 2px;

        margin-bottom: 8px;
    }

    .tg-cv-card a {
        color: #ffffff;
        text-decoration: none;
    }

    .tg-cv-card a:hover {
        text-decoration: underline;
    }


    /* =========================================
       TABLET RESPONSIVE
    ========================================= */

    @media (max-width: 1024px) {

        .tg-collage-hero {
            height: 75vh;
            min-height: 550px;
        }

        .tg-collage-portrait {
            width: 55%;
        }

        .tg-collage-hero .tg-collage-name {
            letter-spacing: -2px;
        }

        .tg-collage-panel {
            padding: 15px;
        }
    }


    /* =========================================
       MOBILE RESPONSIVE
    ========================================= */

    @media (max-width: 600px) {

        .tg-collage-hero {
            height: 65vh;
            min-height: 420px;
        }

        .tg-collage-grid {
            gap: 5px;
            padding: 5px;
        }

        .tg-collage-portrait {
            width: 65%;
            height: 75%;
        }

        .tg-collage-hero .tg-collage-name {
            letter-spacing: -1px;
        }

        .tg-collage-hero .tg-collage-outline {
            -webkit-text-stroke: 0.8px #ffffff;
        }

        .tg-collage-panel {
            padding: 8px;
        }

        .tg-collage-panel span {
            font-size: 6px;
            letter-spacing: 1px;
        }

        .tg-panel-lines {
            margin-top: 15px;
        }

        .tg-panel-lines i {
            height: 2px;
            margin-bottom: 7px;
        }
    }


    /* REDUCED MOTION */

    @media (prefers-reduced-motion: reduce) {

        .tg-collage-portrait img {
            transition: none;
        }

        .tg-collage-portrait:hover img {
            transform: none;
        }
    }

    </style>

</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>


<!-- NAVIGATION HEADER -->

<header class="portfolio-header">

    <a class="portfolio-logo"
       href="<?php echo esc_url(home_url('/')); ?>">

        TEAM<span>GENE</span>

    </a>

    <nav class="portfolio-nav"
         aria-label="Main navigation">

        
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <a class="active" aria-current="page"
           href="<?php echo esc_url(home_url('/about/')); ?>">About</a>
        <a href="<?php echo esc_url(home_url('/team/')); ?>">Team</a>
        <a href="<?php echo esc_url(home_url('/projects/')); ?>">Projects</a>
        <a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a>


    </nav>

</header>


<main
    class="member-portfolio"
    style="
        --member-color: <?php echo esc_attr($member['color']); ?>;
        --member-dark: <?php echo esc_attr($member['dark_color']); ?>;
    "
>

    <!-- COLLAGE HERO -->

    <section class="tg-collage-hero">

        <!-- BACKGROUND PANELS -->

        <div class="tg-collage-grid"
             aria-hidden="true">

            <?php

            $panel_titles = [
                'TEAMGENE',
                'INNOVATION',
                'DEVELOPMENT',
                'COLLABORATION'
            ];

            for ($i = 0; $i < 12; $i++) :

            ?>

                <div class="tg-collage-panel">

                    <span>
                        <?php echo esc_html(
                            $panel_titles[$i % 4]
                        ); ?>
                    </span>

                    <div class="tg-panel-lines">
                        <i></i>
                        <i></i>
                        <i></i>
                        <i></i>
                    </div>

                </div>

            <?php endfor; ?>

        </div>


        <!-- SOLID NAME BEHIND PORTRAIT -->

        <h1 class="tg-collage-name tg-collage-solid">

            <?php echo esc_html($member['name']); ?>

        </h1>


        <!-- CENTRE PORTRAIT -->

        <div class="tg-collage-portrait">

            <img
                src="<?php echo esc_url($photo); ?>"
                alt="<?php echo esc_attr($member['name']); ?>"
            >

        </div>


        <!-- OUTLINED NAME ABOVE PORTRAIT -->

        <div class="tg-collage-name tg-collage-outline"
             aria-hidden="true">

            <?php echo esc_html($member['name']); ?>

        </div>

    </section>


    <!-- MEMBER INFORMATION -->

    <div class="member-layout">


        <!-- ABOUT ME -->

        <section class="member-content-section"
                 id="about">

            <p class="member-section-label">
                GET TO KNOW ME
            </p>

            <h2>About <span>Me</span></h2>

            <p>
                <?php echo esc_html($member['about']); ?>
            </p>

        </section>


        <!-- EDUCATIONAL BACKGROUND -->

        <section class="member-content-section"
                 id="education">

            <p class="member-section-label">
                MY ACADEMIC JOURNEY
            </p>

            <h2>Educational <span>Background</span></h2>

            <ol class="tg-cv-timeline">

                <?php foreach ($member['education'] as $edu) : ?>

                    <li>

                        <span class="tg-cv-year">
                            <?php echo esc_html($edu[0]); ?>
                        </span>

                        <h3>
                            <?php echo esc_html($edu[1]); ?>
                        </h3>

                        <p>
                            <?php echo esc_html($edu[2]); ?>
                        </p>

                        <?php if ($edu[3] !== '') : ?>

                            <p>
                                <?php echo esc_html($edu[3]); ?>
                            </p>

                        <?php endif; ?>

                    </li>

                <?php endforeach; ?>

            </ol>

        </section>


        <!-- MEMBER SKILLS -->

        <section class="member-content-section"
                 id="skills">

            <p class="member-section-label">
                WHAT I DO
            </p>

            <h2>My <span>Skills</span></h2>

            <div class="member-skills">

                <?php foreach ($member['skills'] as $skill) : ?>

                    <span>

                        <?php echo esc_html($skill); ?>

                    </span>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- CONTACT INFORMATION -->

        <section class="member-content-section"
                 id="contact">

            <p class="member-section-label">
                LET'S CONNECT
            </p>

            <h2>Contact <span>Information</span></h2>

            <div class="tg-cv-contact">


                <!-- EMAIL -->

                <div class="tg-cv-card">

                    <strong>EMAIL ADDRESS</strong>

                    <a href="<?php echo esc_url(
                        'mailto:' . $member['email']
                    ); ?>">

                        <?php echo esc_html($member['email']); ?>

                    </a>

                </div>


                <!-- PHONE NUMBER -->

                <div class="tg-cv-card">

                    <strong>CONTACT NUMBER</strong>

                    <a href="<?php echo esc_url(
                        'tel:+63' . substr(
                            preg_replace('/\D/', '', $member['phone']),
                            1
                        ),
                        ['tel']
                    ); ?>">

                        <?php echo esc_html($member['phone']); ?>

                    </a>

                </div>


                <!-- LOCATION -->

                <div class="tg-cv-card">

                    <strong>LOCATION</strong>

                    <?php echo esc_html($member['location']); ?>

                </div>

            </div>

        </section>


        <!-- BACK TO TEAM -->

        <div class="member-return">

            <a href="<?php echo esc_url(home_url('/team/')); ?>"
               style="
                   display: inline-flex;
                   align-items: center;
                   gap: 10px;
                   background: #1684C7;
                   color: #ffffff;
                   padding: 14px 26px;
                   border-radius: 10px;
                   text-decoration: none;
                   font-size: 16px;
                   font-weight: 600;
                   transition: 0.3s ease;
               "
               onmouseover="this.style.background='#0d6396'"
               onmouseout="this.style.background='#1684C7'">

                &#8592; Back to TeamGene

            </a>

        </div>

    </div>

</main>


<!-- AUTOMATIC NAME SIZE -->

<script>

(function () {

    const hero = document.querySelector('.tg-collage-hero');

    if (!hero) return;

    const solid = hero.querySelector('.tg-collage-solid');
    const outline = hero.querySelector('.tg-collage-outline');

    if (!solid || !outline) return;

    function fitMemberName() {

        solid.style.fontSize = '';
        outline.style.fontSize = '';

        const availableWidth = hero.clientWidth * 0.94;
        const textWidth = solid.getBoundingClientRect().width;

        if (textWidth <= 0) return;

        const currentSize = parseFloat(
            window.getComputedStyle(solid).fontSize
        );

        const newSize = currentSize
            * availableWidth / textWidth;

        solid.style.fontSize = newSize + 'px';
        outline.style.fontSize = newSize + 'px';

    }

    fitMemberName();

    window.addEventListener('resize', fitMemberName);

    if (document.fonts) {
        document.fonts.ready.then(fitMemberName);
    }

    if ('ResizeObserver' in window) {
        const observer = new ResizeObserver(fitMemberName);
        observer.observe(hero);
    }

})();

</script>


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
