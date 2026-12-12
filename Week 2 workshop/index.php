<?php
require_once 'functions.php';
require_once 'functions.php'; // Demonstrates that require_once includes the file only once.

$featuredCourses = [
    [
        "title" => "Computer Science",
        "description" => "Learn programming, computer systems, and technology fundamentals.",
        "image" => "https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=700&q=80",
        "alt" => "Electronic components on a computer circuit board",
        "category" => ["Name" => "TECHNOLOGY", "Level" => "Beginner", "Length" => "4 weeks"]
    ],
    [
        "title" => "Web Development",
        "description" => "Discover HTML, CSS, web layouts, and website design.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=700&q=80",
        "alt" => "Laptop displaying a programming workspace",
        "category" => ["Name" => "DEVELOPMENT", "Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
        "title" => "Programming",
        "description" => "Practice programming logic, problem solving, and coding skills.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=700&q=80",
        "alt" => "Code displayed on a computer screen",
        "category" => ["Name" => "PROGRAMMING", "Level" => "Intermediate", "Length" => "9 weeks"]
    ],
    [
        "title" => "Study Skills",
        "description" => "Improve note-taking, revision, time management, and study habits.",
        "image" => "https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=700&q=80",
        "alt" => "Notebook and study materials organized on a desk",
        "category" => ["Name" => "ACADEMIC", "Level" => "Beginner", "Length" => "1 week"]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learnora | Student Learning Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- HEADER -->
    <header class="header">
        <div class="logo">Learn<span>ora.</span></div>

        <nav class="navigation">
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>
        </nav>

        <a href="#courses" class="header-btn">Start Learning</a>
    </header>

    <!-- MAIN -->
    <main>

        <!-- HERO SECTION -->
        <section class="hero" id="home">
            <div class="hero-text">
                <p class="small-title">YOUR LEARNING JOURNEY STARTS HERE</p>

                <h1>Learn something<br>
                    <span>new every day.</span>
                </h1>

                <p class="hero-description">
                    Explore useful study materials, discover new skills,
                    and make learning easier with your personal learning hub.
                </p>

                <div class="hero-buttons">
                    <a href="#courses" class="primary-btn">Explore Courses</a>
                    <a href="#resources" class="secondary-btn">Browse Resources</a>
                </div>

                <div class="hero-info">
                    <div>
                        <h3>4+</h3>
                        <p>Learning Categories</p>
                    </div>
                    <div>
                        <h3>Free</h3>
                        <p>Learning Materials</p>
                    </div>
                    <div>
                        <h3>24/7</h3>
                        <p>Learn Anytime</p>
                    </div>
                </div>
            </div>

            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1000&q=85"
                     alt="Students studying together around a table with laptops and books">
            </div>
        </section>

        <!-- COURSES SECTION -->
        <section class="courses section" id="courses">

            <div class="section-heading">
                <div>
                    <p class="small-title">LEARN & IMPROVE</p>
                    <h2>Explore Learning Categories</h2>
                    <p>Choose a subject and start building your knowledge.</p>
                </div>

                <a href="#resources" class="view-link">View all resources →</a>
            </div>

            <div class="course-grid">

                <?php foreach ($featuredCourses as $course): ?>
                    <article class="course-card">
                        <img src="<?php echo htmlspecialchars($course['image']); ?>"
                             alt="<?php echo htmlspecialchars($course['alt']); ?>">
                        <div class="course-content">
                            <span class="course-tag"><?php echo htmlspecialchars($course['category']['Name']); ?></span>
                            <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                            <p><?php echo htmlspecialchars($course['description']); ?></p>
                            <p class="course-meta"><?php echo htmlspecialchars($course['category']['Level']); ?> · <?php echo htmlspecialchars($course['category']['Length']); ?></p>
                            <a href="#resources">Explore materials →</a>
                        </div>
                    </article>
                <?php endforeach; ?>

            </div>
        </section>

        <!-- BEGINNER COURSES: array_filter() -->
        <section class="section extra-course-section" id="beginner-courses">
            <div class="section-heading">
                <div>
                    <p class="small-title">START HERE</p>
                    <h2>Beginner Courses</h2>
                    <p>Courses selected for learners who are just getting started.</p>
                </div>
            </div>
            <div class="course-grid">
                <?php foreach ($beginnerCourses as $course): ?>
                    <article class="course-card">
                        <img src="<?php echo htmlspecialchars($course['image']); ?>"
                             alt="<?php echo htmlspecialchars($course['alt']); ?>">
                        <div class="course-content">
                            <span class="course-tag"><?php echo htmlspecialchars($course['category']['Name']); ?></span>
                            <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                            <p><?php echo htmlspecialchars($course['description']); ?></p>
                            <p class="course-meta"><?php echo htmlspecialchars($course['category']['Length']); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- COURSE SUMMARIES: array_map() AND TOTAL: array_reduce() -->
        <section class="section course-overview">
            <div class="section-heading">
                <div>
                    <p class="small-title">YOUR STUDY PLAN</p>
                    <h2>Course at a Glance</h2>
                    <p>A quick overview of every course and its study duration.</p>
                </div>
            </div>
            <div class="overview-panel">
                <ul class="summary-list">
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?php echo htmlspecialchars($summary); ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="total-weeks">Total study time: <strong><?php echo $totalWeeks; ?> weeks</strong></p>
            </div>
        </section>

        <!-- RESOURCE AND SIDEBAR LAYOUT -->
        <section class="learning-layout section" id="resources">

            <div class="resources-main">

                <div class="section-heading">
                    <div>
                        <p class="small-title">STUDY LIBRARY</p>
                        <h2>Learning Resources</h2>
                        <p>Useful materials to support your academic journey.</p>
                    </div>
                </div>

                <article class="resource-item">
                    <div class="resource-icon">📘</div>
                    <div class="resource-description">
                        <h3>Study Notes</h3>
                        <p>Quick notes, summaries, and important concepts.</p>
                    </div>
                    <a href="https://www.w3schools.com/" target="_blank">Read →</a>
                </article>

                <article class="resource-item">
                    <div class="resource-icon">💻</div>
                    <div class="resource-description">
                        <h3>Online Tutorials</h3>
                        <p>Step-by-step tutorials for beginners and students.</p>
                    </div>
            <a href="https://developer.mozilla.org/en-US/" target="_blank">Learn →</a>
                </article>

                <article class="resource-item">
                    <div class="resource-icon">📝</div>
                    <div class="resource-description">
                        <h3>Practice & Exercises</h3>
                        <p>Test your understanding through practice activities.</p>
                    </div>
            <a href="https://www.freecodecamp.org/" target="_blank">Practice →</a>
                </article>

                <article class="resource-item">
                    <div class="resource-icon">🎓</div>
                    <div class="resource-description">
                        <h3>Career Guidance</h3>
                        <p>Discover skills, career paths, and opportunities.</p>
                    </div>
            <a href="https://roadmap.sh/" target="_blank">Explore →</a>
                </article>

            <!-- FIGURE -->
                <figure class="study-figure">
                    <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1000&q=85"
                         alt="A laptop showing a programming project on a desk">
                    <figcaption>
                        Consistent practice and curiosity are important parts of learning new skills.
                    </figcaption>
                </figure>

            </div>

            <!-- SIDEBAR -->
            <aside class="sidebar">

                <div class="announcement">
                    <p class="small-title">NOTICE BOARD</p>
                    <h3>Learning Tip of the Week</h3>
                    <p>Study for 25 minutes, then take a 5-minute break. Repeat to stay focused.</p>
                </div>

                <div class="sidebar-box">
                    <h3>Weekly Study Goals</h3>
                    <ul>
                        <li>Read one new topic</li>
                        <li>Practice coding</li>
                        <li>Review class notes</li>
                        <li>Learn one new skill</li>
                    </ul>
                </div>

                <div class="sidebar-box">
                    <h3>Useful Websites</h3>
                    <ul class="website-list">
                        <li><a href="https://www.w3schools.com/" target="_blank">W3Schools</a></li>
                        <li><a href="https://developer.mozilla.org/" target="_blank">MDN Web Docs</a></li>
                        <li><a href="https://www.khanacademy.org/" target="_blank">Khan Academy</a></li>
                        <li><a href="https://www.coursera.org/" target="_blank">Coursera</a></li>
                    </ul>
                </div>

            </aside>

        </section>

        <!-- MULTIMEDIA SECTION -->
        <section class="media-section section" id="media">

            <div class="section-heading">
                <div>
                    <p class="small-title">WATCH & LISTEN</p>
                    <h2>Multimedia Learning</h2>
                    <p>Learn through video and audio content.</p>
                </div>
            </div>

            <div class="media-grid">

                <article class="media-card">
                    <h3>Video Learning</h3>
                    <p>Watch a video to understand how websites are created.</p>

                    <video controls poster="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=900&q=80">
                        <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
                        Your browser does not support the video element.
                    </video>

                    <p class="media-caption">Video demonstration using the HTML5 video element.</p>
                </article>

                <article class="media-card audio-card">
                    <h3>Audio Learning</h3>
                    <p>Listen to audio content while relaxing or reviewing.</p>

                    <audio controls>
                        <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
                        Your browser does not support the audio element.
                    </audio>

                    <div class="audio-note">
                        <span class="audio-symbol">♫</span>
                        <div>
                            <h4>Study Audio</h4>
                            <p>Audio resource · Listen and learn</p>
                        </div>
                    </div>
                </article>

            </div>

        </section>

        <!-- ABOUT SECTION -->
        <section class="about-section section" id="about">
            <div class="about-content">
                <p class="small-title">ABOUT LEARNORA</p>
                <h2>Knowledge grows when it is shared.</h2>
                <p>
                    Learnora is a student-focused learning platform designed to make
                    educational resources easy to discover and access. It brings
                    together useful learning materials, tutorials, study tips,
                    and multimedia content in one place.
                </p>
                <a href="#home" class="primary-btn">Back to Top ↑</a>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-top">
            <div>
                <h2 class="logo footer-logo">Learn<span>ora.</span></h2>
                <p>Your space to learn, explore, and grow.</p>
            </div>

            <div class="footer-links">
                <a href="#home">Home</a>
                <a href="#courses">Courses</a>
                <a href="#resources">Resources</a>
                <a href="#media">Media</a>
                <a href="#about">About</a>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© 2026 Learnora Student Learning Hub. All rights reserved.</p>
            <p>Designed for students, built for learning.</p>
        </div>
    </footer>

</body>
</html>
