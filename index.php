<?php
    require_once 'functions.php';
  $resources = [
    [
      "title" => "Python Basics",
      "description" => "Learn the basic concepts of Python with problem solving exercises and lecture videos.",
      "image" => "https://4kwallpapers.com/images/wallpapers/python-logo-dark-2880x1800-16094.png",
      "alt" => "python logo",
      "category" => "Guide",
      "level" => "Beginner",
      "duration" => 4
    ],
    [
      "title" => "Web Development Basics",
      "description" => "Learn the basic concepts of web development with problem solving exercises and lecture videos.",
      "image" => "https://web.dev/images/social-wide.jpg",
      "alt" => "webdev logo",
      "category" => "Documentation",
      "level" => "Beginner",
      "duration" => 3
    ],
    [
      "title" => "Server Management",
      "description" => "Learn the basic concepts of server management with problem solving exercises and lecture videos.",
      "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQPnH5yAEnPFnpjkA2AYztxl1dyobZk1cdlp6EqazyVvxQAik4PxhOCu1c5&s=10",
      "alt" => "server management logo",
      "category" => "Practice",
      "level" => "Intermediate",
      "duration" => 8
    ],
    [
      "title" => "FullStack Web Development",
      "description" => "Learn more complicated concepts of Web Development with problem solving exercises and lecture videos.",
      "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRc2bbmNyT4ZD-o7Tp4VzowGLhnh5v4e8Dyc-EyNPgkm_cLpkDjE9QAKm4F&s=10",
      "alt" => "fullstack logo",
      "category" => "Practice",
      "level" => "Advanced",
      "duration" => 13
    ],
    [
      "title" => "Game Development",
      "description" => "Learn the basic concepts of game development with problem solving exercises and lecture videos.",
      "image" => "https://gamedevjs.com/wp-content/uploads/2026/11/saves-gamedevjs-banner-728x394.png",
      "alt" => "gamedev logo",
      "category" => "Guide",
      "level" => "Beginner",
      "duration" => 3
    ],
    [
      "title" => "Cyber Security Architecture",
      "description" => "Learn the basic concepts of cyber security architecture with problem solving exercises and lecture videos.",
      "image" => "https://media.bridewell.com/web/images/default-source/learn/cia-triad-thumbnail-(1)33861d20-908d-4cbf-8e71-cf02ecc27b61.jpg?sfvrsn=15d451b0_3",
      "alt" => "cyber security logo",
      "category" => "Documentation",
      "level" => "Intermediate",
      "duration" => 8
    ]
  ];
//   $beginnerCourses = array_filter(
//   $resources,
//   fn($course) => $course["level"] === "Beginner"
// );
// $courseList = array_map(
//   fn($course) => $course["title"] . " (" . $course["duration"] . ")",
//   $resources
// );
// $totalWeeks = array_reduce(
//   $resources,
//   fn($total, $course) => $total + (int) $course["duration"],
//   0);

//   $formatDuration = function($duration) {
//     if ($duration ==1) {
//         return $duration . "week";
//     } else {
//         return $duration . " weeks";
//     }
  // }

    $beginnerCourses = getCoursesByLevel($resources, "Beginner");
  $courseList = getCourseSummaries($resources);
  $totalWeeks = getTotalWeeks($resources);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Website</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik+Mono+One&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">    
</head>
<body>
    <header class="site-header">
        <nav class="nav">
            <div class="nav-logo">
                <img src="logo-removebg-preview.png" alt="Website Logo">
            </div>
            <ul class="nav-links">
                <li><a href="#">Home</a></li>
                <li><a href="#courses">Our Courses</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section class="hero">
            <div class="hero-text">
            <h1>Welcome to</h1>
            <h2>Pasang's Learning Website</h2>
            <a class="btn" href="#courses">Join a Course</a>
            </div>
            <div class="hero-image">
                <img src="https://i.pinimg.com/736x/77/4f/eb/774feb5f288a559520b23122f22b20ff.jpg" alt="Learning Image">
            </div>
        </section>

        <section id="courses">
            <h2>Available Courses</h2>  
            <div class="courses-container">
            <?php foreach ($resources as $resources): ?>
                <article class="card">
                    <img src="<?= $resources["image"] ?>" alt="<?= $resources["alt"] ?>" class="card-image">
                    <h3><?= $resources["title"] ?></h3>
                    <p><?= $resources["description"] ?></p>

                    <div class="card-footer">
                    <span class="card-btn"><?= $resources["category"] ?></span>
                    <span class="card-btn"><?= $resources["level"] ?></span>
                    <span class="card-btn"><?= formatDuration($resources["duration"]) ?></span>
                
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        </section>
         <section id="beginnercourses">
            <h2>Beginner Courses</h2>  
            <div class="courses-container">
            <?php foreach ($beginnerCourses as $beginnercourses): ?>
                <article class="card">
                    <img src="<?= $beginnercourses["image"] ?>" alt="<?= $beginnercourses["alt"] ?>" class="card-image">
                    <h3><?= $beginnercourses["title"] ?></h3>
                    <p><?= $beginnercourses["description"] ?></p>

                    <div class="card-footer">
                    <span class="card-btn"><?= $beginnercourses["category"] ?></span>
                    <span class="card-btn"><?= $beginnercourses["level"] ?></span>
                    <span class="card-btn"><?= formatDuration($beginnercourses["duration"])?></span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        </section>

        <div class="video-cag">
        <section class="video">
            <h2>Lecture Video</h2>
            <video controls width="600" height="400">
            <source src="video.mp4" type="video/mp4">
            Your browser does not support the video tag.
            </video>
        
        </section>
        <section class="cag">
            <h2>Course at a glance</h2>
            <div class="cag-container">
            <ul>
                <?php foreach ($courseList as $course): ?> 
                    <li class="cag-card"><?= $course ?></li>
                <?php endforeach; ?>
                <li class="totaltime"><?= "<p>Total study time: " . $totalWeeks . " weeks</p>" ?></li>
            </ul>
            </div>
        </section>
        </div>

        <section class="audio">
            <h2>Audio Lecture</h2>
            <audio controls>
            <source src="Rein me in.mp3" type="audio/mpeg">
            Your browser does not support the audio element.
            </audio>
        </section>

        <section id="about">
            <h2>About The Website</h2>
            <p>This is a mock website made by Pasang Nuru Sherpa for workshop one of Full Stack Development at Herald College Kathmandu.
                It is an educational website that has different courses such as Server Management, Web Development and Python Basics.
            </p>       
        </section>
    </main>
    <footer>
        <section id="contact">
            <h2>Contact Us</h2>
            <ul>
                <li><a href="mailto: pasang260560@herald.edu.np">Email: pasang260560@herald.edu.np</a></li>
                <li>Phone: 1234567890</li>
            </ul>
        </section> 
        <section id="quicklinks">
            <h2>Quick Links</h2>
            <ul>
                <li><a href="https://heraldcollege.edu.np/" target="_blank">College Website</a></li>
                <li><a href="https://archive.org/" target="_blank">College Library</a></li>
            </ul>
        </section>
        <p> Made by Pasang Nuru Sherpa 2026</p>
    </footer>
    
</body>
</html>

