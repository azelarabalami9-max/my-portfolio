
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Az El Arab | Portfolio</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <nav>
            <h2 class="logo">Az<span>.</span></h2>

            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main>

        <section class="hero" id="home">
            <div class="hero-content">
                <h1>Hi, I'm <span>Az El Arab</span></h1>
                <h2>Web Development Student</h2>
                <p>I love creating websites and learning new things.</p>
                <a href="#projects" class="btn">View My Projects</a>
            </div>
        </section>

        <section class="section" id="about">
            <h2 class="section-title">About <span>Me</span></h2>

            <div class="about-content">
                <p>
                    I'm a web development student at Solicode.
                    I'm learning HTML, CSS and JavaScript.
                </p>
            </div>
        </section>

        <section class="section" id="skills">
            <h2 class="section-title">My <span>Skills</span></h2>

            <div class="skills-container">

                <div class="skill-card">
                    <h3>HTML</h3>
                    <p>Building web pages.</p>
                </div>

                <div class="skill-card">
                    <h3>CSS</h3>
                    <p>Designing websites.</p>
                </div>

                <div class="skill-card">
                    <h3>JavaScript</h3>
                    <p>Learning programming.</p>
                </div>

            </div>
        </section>

        <section class="section" id="projects">
            <h2 class="section-title">My <span>Projects</span></h2>

            <div class="projects-container">

                <?php foreach ($projets as $projet): ?>

                    <div class="project-card">

                        <h3>
                            <?php echo htmlspecialchars($projet["titre"]); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($projet["description"]); ?>
                        </p>

                        <?php if ($projet["lien"] != "#"): ?>

                            <a href="<?php echo htmlspecialchars($projet["lien"]); ?>">
                                View Project
                            </a>

                        <?php else: ?>

                            <span class="coming-soon">Coming Soon</span>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            </div>
        </section>

        <section class="section" id="contact">
            <h2 class="section-title">Contact <span>Me</span></h2>

            <div class="contact-content">
                <p>You can contact me by email.</p>
                <a href="mailto:example@email.com">Send Email</a>
            </div>
        </section>

    </main>

    <footer>
        <p>Copyright 2026 - Az El Arab</p>
    </footer>

</body>
</html>
