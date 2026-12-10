
  <?php

// Include functions.php
require_once 'functions.php';

// Course information stored in a PHP array
$featuredCourses = [

    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS, JavaScript, and modern web technologies.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600",
        "alt" => "Computer programming on a laptop",
        "category" => [
            "Name" => "Technology",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "url" => "https://developer.mozilla.org/en-US/docs/Learn_web_development"
    ],

    [
        "title" => "Mathematics",
        "description" => "Explore algebra, calculus, statistics, and problem solving.",
        "image" => "https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=600",
        "alt" => "Mathematical equations",
        "category" => [
            "Name" => "Science",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ],
        "url" => "https://www.khanacademy.org/math"
    ],

    [
        "title" => "English Learning",
        "description" => "Improve grammar, vocabulary, writing, and communication.",
        "image" => "https://images.unsplash.com/photo-1455390582262-044cdead277a?w=600",
        "alt" => "Notebook and pen for English study",
        "category" => [
            "Name" => "Language",
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ],
        "url" => "https://www.bbc.co.uk/learningenglish"
    ],

    [
        "title" => "PHP Development",
        "description" => "Learn server-side programming and build dynamic websites.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600",
        "alt" => "Laptop showing a programming workspace",
        "category" => [
            "Name" => "Technology",
            "Level" => "Intermediate",
            "Length" => "4 weeks"
        ],
        "url" => "https://www.php.net/manual/en/"
    ]

];

// Filter beginner courses
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

// Create course summaries
$courseSummaries = getCourseSummaries($featuredCourses);

// Calculate total study weeks
$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="LearnHub Student Learning Resource Platform">

    <title>LearnHub | Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header class="header">

        <div class="container navbar">

            <a href="#home" class="logo">Learn<span>Hub.</span></a>

            <nav>
                <ul class="nav-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#resources">Resources</a></li>
                    <li><a href="#media">Media</a></li>
                    <li><a href="#about">About</a></li>
                </ul>
            </nav>

            <a href="#courses" class="nav-btn">Explore Learning</a>

        </div>

    </header>


    <main>

        <!-- HERO SECTION -->
        <section class="hero" id="home">

            <div class="container hero-content">

                <div class="hero-text">

                    <span class="tag">YOUR DIGITAL LEARNING SPACE</span>

                    <h1>
                        Learn Today,
                        <br>
                        <span>Lead Tomorrow.</span>
                    </h1>

                    <p>
                        Welcome to LearnHub! Discover quality learning
                        materials, educational videos, tutorials, and
                        resources to help you achieve academic success.
                    </p>

                    <div class="hero-buttons">

                        <a href="#courses" class="btn-primary">
                            Explore Courses →
                        </a>

                        <a href="#resources" class="btn-secondary">
                            View Resources
                        </a>

                    </div>

                    <div class="hero-stats">

                        <div>
                            <h3>50+</h3>
                            <p>Study Resources</p>
                        </div>

                        <div>
                            <h3>20+</h3>
                            <p>Learning Topics</p>
                        </div>

                        <div>
                            <h3>100%</h3>
                            <p>Learning Focus</p>
                        </div>

                    </div>

                </div>


                <!-- HERO IMAGE -->
                <figure class="hero-image">

                    <img
                        src="library.jpeg"
                        alt="Students studying in a library">

                    <figcaption>
                        Learn together, grow together.
                    </figcaption>

                </figure>

            </div>

        </section>


        <!-- MAIN LAYOUT -->
        <div class="container main-layout">

            <div class="main-content">


                <!-- COURSES SECTION -->
                <section class="section" id="courses">

                    <div class="section-heading">

                        <div>
                            <span class="tag">WHAT YOU CAN LEARN</span>

                            <h2>Explore Learning Categories</h2>

                            <p>
                                Choose a subject and start building your knowledge.
                            </p>
                        </div>

                        <a href="#resources" class="view-link">
                            View all →
                        </a>

                    </div>


                    <div class="course-grid">


                        <!-- COURSE 1 -->
                        <article class="course-card">

                            <img
                                src="https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600"
                                alt="Computer programming on a laptop">

                            <div class="card-body">

                                <span class="category">TECHNOLOGY</span>

                                <h3>Web Development</h3>

                                <p>
                                    Learn HTML, CSS, JavaScript, and modern
                                    web technologies.
                                </p>

                                <a href="https://developer.mozilla.org/en-US/docs/Learn_web_development"
                                   target="_blank">
                                    Start Learning →
                                </a>

                            </div>

                        </article>


                        <!-- COURSE 2 -->
                        <article class="course-card">

                            <img
                                src="https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=600"
                                alt="Mathematical equations">

                            <div class="card-body">

                                <span class="category">SCIENCE</span>

                                <h3>Mathematics</h3>

                                <p>
                                    Explore algebra, calculus, statistics,
                                    and problem solving.
                                </p>

                                <a href="https://www.khanacademy.org/math"
                                   target="_blank">
                                    Start Learning →
                                </a>

                            </div>

                        </article>


                        <!-- COURSE 3 -->
                        <article class="course-card">

                            <img
                                src="https://images.unsplash.com/photo-1455390582262-044cdead277a?w=600"
                                alt="Notebook and pen">

                            <div class="card-body">

                                <span class="category">LANGUAGE</span>

                                <h3>English Learning</h3>

                                <p>
                                    Improve grammar, vocabulary, writing,
                                    and communication.
                                </p>

                                <a href="https://www.bbc.co.uk/learningenglish"
                                   target="_blank">
                                    Start Learning →
                                </a>

                            </div>

                        </article>

                    </div>

                </section>



                <!-- RESOURCES SECTION -->
                <section class="section" id="resources">

                    <div class="section-heading">

                        <div>

                            <span class="tag">STUDY SMARTER</span>

                            <h2>Learning Resources</h2>

                            <p>
                                Useful materials to support your academic journey.
                            </p>

                        </div>

                    </div>


                    <div class="resource-grid">


                        <article class="resource-card">

                            <div class="resource-icon">📚</div>

                            <h3>Study Notes</h3>

                            <p>
                                Organized notes and important concepts
                                for different subjects.
                            </p>

                            <a href="https://openstax.org/" target="_blank">
                                Explore Notes →
                            </a>

                        </article>


                        <article class="resource-card">

                            <div class="resource-icon">📝</div>

                            <h3>Practice Exercises</h3>

                            <p>
                                Test your understanding through practice
                                questions and exercises.
                            </p>

                            <a href="https://www.khanacademy.org/" target="_blank">
                                Practice Now →
                            </a>

                        </article>


                        <article class="resource-card">

                            <div class="resource-icon">💻</div>

                            <h3>Online Tutorials</h3>

                            <p>
                                Access step-by-step tutorials and practical
                                learning guides.
                            </p>

                            <a href="https://www.w3schools.com/" target="_blank">
                                View Tutorials →
                            </a>

                        </article>


                        <article class="resource-card">

                            <div class="resource-icon">📖</div>

                            <h3>Digital Library</h3>

                            <p>
                                Discover free textbooks and educational
                                reading materials.
                            </p>

                            <a href="https://openlibrary.org/" target="_blank">
                                Visit Library →
                            </a>

                        </article>

                    </div>

                </section>



                <!-- MULTIMEDIA SECTION -->
                <section class="section" id="media">

                    <div class="section-heading">

                        <div>

                            <span class="tag">LEARN THROUGH MEDIA</span>

                            <h2>Multimedia Learning</h2>

                            <p>
                                Learn through educational videos and audio lessons.
                            </p>

                        </div>

                    </div>


                    <!-- VIDEO -->
                    <div class="media-card">

                        <h3>🎬 Featured Video Lesson</h3>

                        <p>
                            Introduction to learning and technology.
                        </p>

                        <video controls width="100%">

                            <source src="lesson.mp4" type="video/mp4">

                            Your browser does not support video.

                        </video>

                    </div>


                    <!-- AUDIO -->
                    <div class="media-card audio-card">

                        <h3>🎧 Audio Learning Session</h3>

                        <p>
                            Listen to an audio sample while studying.
                        </p>

                        <audio controls>

                            <source
                                src="https://www.w3schools.com/html/horse.mp3"
                                type="audio/mpeg">

                            Your browser does not support audio.

                        </audio>

                        <p class="small-note">
                            Sample audio provided for demonstrating the audio player.
                        </p>

                    </div>

                </section>



                <!-- STUDY TIPS -->
                <section class="section" id="about">

                    <div class="section-heading">

                        <div>

                            <span class="tag">STUDENT SUCCESS</span>

                            <h2>Effective Study Tips</h2>

                        </div>

                    </div>


                    <div class="tips-box">


                        <article>

                            <h3>01. Create a Study Schedule</h3>

                            <p>
                                Organize your daily activities and dedicate
                                time to each subject.
                            </p>

                        </article>


                        <article>

                            <h3>02. Practice Regularly</h3>

                            <p>
                                Review lessons and solve exercises to
                                strengthen your understanding.
                            </p>

                        </article>


                        <article>

                            <h3>03. Take Regular Breaks</h3>

                            <p>
                                Give your mind time to rest and maintain
                                your concentration.
                            </p>

                        </article>

                    </div>

                </section>


            </div>



            <!-- SIDEBAR -->
            <aside class="sidebar">


                <div class="sidebar-card welcome-card">

                    <h3>👋 Welcome Student!</h3>

                    <p>
                        Your learning journey starts here.
                        Explore resources and discover new knowledge every day.
                    </p>

                    <a href="#courses" class="btn-primary">
                        Start Exploring
                    </a>

                </div>



                <div class="sidebar-card">

                    <h3>📢 Latest Announcements</h3>


                    <div class="announcement">

                        <span>DEC 01, 2026</span>

                        <h4>Welcome to LearnHub</h4>

                        <p>
                            Explore our educational resources and begin learning.
                        </p>

                    </div>


                    <div class="announcement">

                        <span>STUDY UPDATE</span>

                        <h4>New Study Materials</h4>

                        <p>
                            Discover additional resources for your academic subjects.
                        </p>

                    </div>

                </div>



                <div class="sidebar-card">

                    <h3>📌 Quick Links</h3>

                    <ul class="quick-links">

                        <li>
                            <a href="https://scholar.google.com/" target="_blank">
                                Google Scholar ↗
                            </a>
                        </li>

                        <li>
                            <a href="https://www.wikipedia.org/" target="_blank">
                                Wikipedia ↗
                            </a>
                        </li>

                        <li>
                            <a href="https://www.coursera.org/" target="_blank">
                                Coursera ↗
                            </a>
                        </li>

                        <li>
                            <a href="https://www.edx.org/" target="_blank">
                                edX ↗
                            </a>
                        </li>

                    </ul>

                </div>



                <div class="sidebar-card quote-card">

                    <span>💡 DAILY MOTIVATION</span>

                    <h3>
                        "Education is the most powerful weapon
                        which you can use to change the world."
                    </h3>

                    <p>— Nelson Mandela</p>

                </div>


            </aside>

        </div>



        <!-- CALL TO ACTION -->
        <section class="cta-section">

            <div class="container">

                <h2>Keep Learning. Keep Growing.</h2>

                <p>
                    Every day is another opportunity to learn something new.
                </p>

                <a href="#home" class="btn-light">
                    Back to Top ↑
                </a>

            </div>

        </section>


    </main>



    <!-- FOOTER -->
    <footer class="footer">

        <div class="container footer-grid">


            <div>

                <a href="#home" class="logo footer-logo">
                    Learn<span>Hub.</span>
                </a>

                <p>
                    Your digital companion for knowledge,
                    creativity, and academic success.
                </p>

            </div>



            <div>

                <h3>Quick Navigation</h3>

                <ul>

                    <li><a href="#home">Home</a></li>

                    <li><a href="#courses">Courses</a></li>

                    <li><a href="#resources">Resources</a></li>

                    <li><a href="#media">Media</a></li>

                </ul>

            </div>



            <div>

                <h3>Learning Websites</h3>

                <ul>

                    <li>
                        <a href="https://www.w3schools.com/" target="_blank">
                            W3Schools
                        </a>
                    </li>

                    <li>
                        <a href="https://www.khanacademy.org/" target="_blank">
                            Khan Academy
                        </a>
                    </li>

                    <li>
                        <a href="https://www.coursera.org/" target="_blank">
                            Coursera
                        </a>
                    </li>

                    <li>
                        <a href="https://developer.mozilla.org/" target="_blank">
                            MDN Web Docs
                        </a>
                    </li>

                </ul>

            </div>


        </div>


        <div class="copyright">

            <p>
                © 2026 LearnHub. All Rights Reserved.
                | Student Learning Resource Platform
            </p>

        </div>

    </footer>


</body>
</html>