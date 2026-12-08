<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio | Laravel</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            color: #24134f;
            background: #ffffff;
        }

        /* NAVBAR */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 8%;
            background: #faf7ff;
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
            color: #7028d9;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 35px;
        }

        nav a {
            text-decoration: none;
            color: #24134f;
            font-weight: bold;
        }

        nav a:hover {
            color: #7028d9;
        }

        /* HERO */
        .hero {
            min-height: 430px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 60px 10%;
            background: linear-gradient(120deg, #f8f3ff, #e9d9ff);
        }

        .hero-text {
            max-width: 600px;
        }

        .hero h1 {
            font-size: 55px;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: #7028d9;
        }

        .hero p {
            font-size: 19px;
            margin-bottom: 30px;
        }

        .hero-image {
            font-size: 130px;
            background: #ffffff;
            border-radius: 50%;
            padding: 45px;
            box-shadow: 0 10px 35px #c8a8f5;
        }

        .btn {
            display: inline-block;
            padding: 14px 25px;
            border-radius: 30px;
            background: #7028d9;
            color: white;
            text-decoration: none;
            margin-right: 10px;
            font-weight: bold;
        }

        .btn:hover {
            background: #4d159e;
        }

        /* ABOUT */
        .about {
            padding: 70px 10%;
            display: flex;
            align-items: center;
            gap: 60px;
        }

        .about-icon {
            min-width: 220px;
            height: 220px;
            border-radius: 25px;
            background: #eee2ff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 90px;
        }

        .about-content h2,
        .skills h2 {
            font-size: 32px;
            margin-bottom: 20px;
            color: #7028d9;
        }

        .about-content p {
            line-height: 1.8;
            color: #555;
        }

        /* SKILLS */
        .skills {
            padding: 30px 10% 70px;
            text-align: center;
            background: #faf7ff;
        }

        .skill-list {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-top: 30px;
        }

        .skill-item {
            background: white;
            padding: 20px 35px;
            border-radius: 15px;
            box-shadow: 0 4px 15px #e6d9f7;
            font-weight: bold;
            color: #7028d9;
        }

        /* CONTACT */
        .contact {
            margin: 50px 10%;
            padding: 35px;
            border-radius: 20px;
            background: #eee2ff;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .contact h2 {
            margin-bottom: 10px;
        }

        footer {
            text-align: center;
            padding: 25px;
            background: #24134f;
            color: white;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 20px;
            }

            nav ul {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero {
                flex-direction: column;
                text-align: center;
                gap: 40px;
            }

            .hero h1 {
                font-size: 38px;
            }

            .hero-image {
                font-size: 80px;
            }

            .about {
                flex-direction: column;
                text-align: center;
            }

            .contact {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav>
        <div class="logo">MyPortfolio.</div>

        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

    <!-- HERO -->
    <section class="hero" id="home">
        <div class="hero-text">
            <h1>
                Hello, I'm <br>
                <span>Web Developer!</span>
            </h1>

            <p>
                Welcome to my personal portfolio website.
                Let's create something amazing together! ✨
            </p>

            <a href="#about" class="btn">Explore More</a>
            <a href="#contact" class="btn">Contact Me</a>
        </div>

        <div class="hero-image">
            👩🏻‍💻
        </div>
    </section>

    <!-- ABOUT -->
    <section class="about" id="about">

        <div class="about-icon">
            💻
        </div>

        <div class="about-content">
            <h2>About Me</h2>

            <p>
                Halo! Saya adalah seorang mahasiswa yang tertarik
                dengan dunia teknologi dan pengembangan website.
                Saya senang mempelajari hal baru, terutama HTML,
                CSS, PHP, dan Laravel. Melalui website ini, saya
                ingin memperkenalkan diri serta kemampuan yang
                sedang saya kembangkan.
            </p>

            <br>

            <a href="#skills" class="btn">Learn More</a>
        </div>

    </section>

    <!-- SKILLS -->
    <section class="skills" id="skills">

        <h2>My Skills</h2>

        <p>Beberapa teknologi yang sedang saya pelajari.</p>

        <div class="skill-list">
            <div class="skill-item">🌐 HTML</div>
            <div class="skill-item">🎨 CSS</div>
            <div class="skill-item">⚡ JavaScript</div>
            <div class="skill-item">🐘 PHP</div>
            <div class="skill-item">🚀 Laravel</div>
            <div class="skill-item">🗄️ MySQL</div>
        </div>

    </section>

    <!-- CONTACT -->
    <section class="contact" id="contact">

        <div>
            <h2>Let's Work Together!</h2>
            <p>Have a project or just want to say hi? Feel free to contact me!</p>
        </div>

        <a href="mailto:emailkamu@example.com" class="btn">
            Contact Me →
        </a>

    </section>

    <!-- FOOTER -->
    <footer>
        <p>© 2026 MyPortfolio. Created with Laravel 11.</p>
    </footer>

</body>
</html>

