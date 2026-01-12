<?php
//Start session
session_start();

//include config
include('config/config.php');

//include models
include(ROOT_PATH . '/models/person.php');
$person = new person();
$first_name = $person->getFirstName();
$last_name = $person->getLastName();
$full_name = $person->getFullName();
$email = $person->getEmail();
$location = $person->getLocation();
$skill = $person->getSkill();
$status = $person->getStatus();
$description = $person->getDescription();
$phone = $person->getPhone();


$personal = $person->get('personal');
$social = $person->get('social');
$skills = $person->get('skills');
$projects = $person->get('projects');

// $first_name = $person->get()


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ra Vattra | Portfolio</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="assets/image/fav-image.png">
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="#" class="logo"><?php echo $last_name ?><span><?php echo $first_name ?></span></a>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <h3 class="hero-subtitle">Hello, I'm</h3>
                <h1 class="hero-title"><?= $full_name ?></h1>
                <h2 class="hero-role"><?= $skill ?></h2>
                <p class="hero-description"><?= $description ?></p>
                <div class="hero-buttons">
                    <a href="#projects" class="btn btn-primary">View My Work</a>
                    <a href="#contact" class="btn btn-secondary">Contact Me</a>
                </div>
            </div>
            <!-- <div class="hero-image">
                <div class="image-placeholder">
                    <div class="image-shape"></div>
                    <div class="floating-elements">
                        <div class="floating-element el1"><i class="fas fa-code"></i></div>
                        <div class="floating-element el2"><i class="fas fa-palette"></i></div>
                        <div class="floating-element el3"><i class="fas fa-mobile-alt"></i></div>
                    </div>
                </div>
            </div> -->

            <!-- My profile picture -->
            <div class="hero-image">
                <div class="image-container">
                    <img src="assets/image/vattra_profile.png" alt="Your Name" class="profile-photo"
                        style="width: 100%; height: auto; object-fit: cover;">
                    <div class="floating-elements">
                        <div class="floating-element el1"><i class="fas fa-code"></i></div>
                        <div class="floating-element el2"><i class="fas fa-palette"></i></div>
                        <div class="floating-element el3"><i class="fas fa-mobile-alt"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="scroll-indicator">
            <a href="#about"><i class="fas fa-chevron-down"></i></a>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="container">
            <h2 class="section-title">About <span>Me</span></h2>
            <div class="about-content">
                <div class="about-image">
                    <div class="image-frame">
                        <img src="assets/image/vattra_profile.png" alt="Your Name" class="about-photo">
                    </div>
                </div>
                <div class="about-text">
                    <h3>Turning Ideas into Practical Digital Solutions</h3>
                    <p>
                        I'm a Computer Science student and junior full-stack developer who enjoys building real-world
                        web
                        applications that solve everyday problems. I work with HTML, CSS, JavaScript, PHP, MySQL,
                        and Java Spring Boot, and I'm also exploring Flutter for mobile apps.
                    </p>
                    <p>
                        I've built practical systems such as invoice due-date tracking with Telegram bot alerts,
                        small business management tools, and academic projects. My approach focuses on clean logic,
                        usability, and continuous self-learning to improve both technical and problem-solving skills.
                    </p>

                    <div class="about-info">
                        <div class="info-item">
                            <span class="info-label">Name:</span>
                            <span class="info-value"><?php echo $full_name ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email:</span>
                            <span class="info-value"><?php echo $email ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Location:</span>
                            <span class="info-value"><?= $location ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Freelance:</span>
                            <span class="info-value available"
                                style="color: <?= $status == 'Busy' ? 'red' : '' ?>"><?= $status ?></span>
                        </div>
                    </div>
                    <a href="assets\sources\Ra_Vattra-Resume-Junior_Web_Developer.pdf" class="btn btn-primary">
                        <i class="fas fa-download"></i>
                            Downlaod CV
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section class="skills" id="skills">
        <div class="container">
            <h2 class="section-title">My <span>Skills</span></h2>
            <div class="skills-grid">

                <?php foreach ($skills as $skill): ?>
                    <div class="skill-card">
                        <div class="skill-icon">
                            <i class="<?= $skill['icon'] ?>"></i>
                        </div>
                        <h3><?= $skill['name'] ?></h3>
                        <p><?= $skill['description'] ?></p>
                        <div class="skill-level">
                            <div class="level-bar" data-level="<?= $skill['percentage'] ?>"></div>
                            <span><?= $skill['percentage'] ?>%</span>
                        </div>
                    </div>
                <?php endforeach ?>


            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section class="projects" id="projects">
        <div class="container">
            <h2 class="section-title">My <span>Projects</span></h2>
            <div class="projects-filter">
                <button class="filter-btn active" data-filter="all">All</button>
                <button class="filter-btn" data-filter="web">Web Design</button>
                <button class="filter-btn" data-filter="app">Web App</button>
                <button class="filter-btn" data-filter="ui">UI/UX</button>
            </div>
            <div class="projects-grid">
                <?php foreach ($projects as $project): ?>
                    <!-- Project 1 -->
                    <div class="project-card" data-category="<?= $project['category'] ?>">
                        <div class="project-image">
                            <img src="<?= htmlspecialchars($project['image'] ?? 'assets/image/default.jpg') ?>"
                                class="project-photo">
                            <div class="project-overlay">
                                <a href="<?= $project['link'] ?>" class="project-link"><i
                                        class="fas fa-external-link-alt"></i></a>
                            </div>
                            <div class="project-category"><?= $project['category'] == "app" ? "Web App" : "" ?></div>
                        </div>
                        <div class="project-info">
                            <h3><?= $project['title'] ?></h3>
                            <p><?= $project['description'] ?></p>
                            <div class="project-tags">
                                <?php foreach ($project['tags'] as $tag): ?>
                                    <span><?= $tag ?></span>
                                <?php endforeach ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach ?>

            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container">
            <h2 class="section-title">Get In <span>Touch</span></h2>
            <div class="contact-content">
                <div class="contact-info">
                    <h3>Let's Work Together</h3>
                    <p>Feel free to reach out if you're looking for a developer, have a question, or just want to
                        connect.</p>
                    <div class="contact-details">
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <h4>Email</h4>
                                <p><?= $email ?></p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <h4>Phone</h4>
                                <?php foreach ($phone as $phone_number): ?>
                                    <p><?= trim($phone_number) ?></p>
                                <?php endforeach ?>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <h4>Location</h4>
                                <p><?= $location ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-github"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="contact-form">
                    <form id="contactForm">
                        <div class="form-group">
                            <input type="text" placeholder="Your Name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" placeholder="Your Email" required>
                        </div>
                        <div class="form-group">
                            <input type="text" placeholder="Subject" required>
                        </div>
                        <div class="form-group">
                            <textarea placeholder="Your Message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p class="text-center">This portfolio was built with PHP, MySQL, HTML, CSS, and JavaScript.</p>
            <p>&copy; 2025 Ra Vattra. All Rights Reserved.</p>
            <a href="#home" class="back-to-top">
                <i class="fas fa-chevron-up"></i>
            </a>
        </div>
    </footer>

    <script src="script.js"></script>
</body>

</html>