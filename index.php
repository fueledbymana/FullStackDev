<?php

require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 3;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'Courses.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'Courses.category_id = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';


$fromSql = '
    FROM Courses
    LEFT JOIN Categories
        ON Courses.category_id = Categories.category_id
    LEFT JOIN Levels
        ON Courses.level_id = Levels.level_id
';


$count = $pdo->prepare(
    'SELECT COUNT(*)' . $fromSql . $whereSql
);

$count->execute($params);

$totalRecords = (int)$count->fetchColumn();

$totalPages = max(1, (int)ceil($totalRecords / $perPage));

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;


$sql = '
    SELECT
        Courses.*,
        Categories.category_name,
        Levels.level_name
    ' . $fromSql . $whereSql . '
    ORDER BY Courses.course_id DESC
    LIMIT :limit OFFSET :offset
';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$resources = $stmt->fetchAll();

$allCoursesStmt = $pdo->prepare("
    SELECT
        Courses.*,
        Categories.category_name,
        Levels.level_name
    FROM Courses
    LEFT JOIN Categories
        ON Courses.category_id = Categories.category_id
    LEFT JOIN Levels
        ON Courses.level_id = Levels.level_id
");

$allCoursesStmt->execute();

$allCourses = $allCoursesStmt->fetchAll();

$beginnerCourses = getCoursesByLevel($allCourses, 'Beginner');

$courseList = getCourseSummaries($allCourses);
$totalWeeks = getTotalWeeks($allCourses);

$categories = $pdo->query(
    'SELECT * FROM Categories'
)->fetchAll();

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
            <div class="userlogs">
                <a href="register.php" class="nav-btn">Register</a>
                <a href="login.php" class="nav-btn">Login</a>
            </div>
        </nav>
    </header>
    <main>
        <section class="hero">
            <div class="hero-text">
            <h1>Welcome to</h1>
            <h2>Pasang's Learning Website</h2>
            <a class="btn" href="#courses">Join a Course</a>
            <a class="btn" href="add.php">Add a Course</a>
            </div>
            <div class="hero-image">
                <img src="https://i.pinimg.com/736x/77/4f/eb/774feb5f288a559520b23122f22b20ff.jpg" alt="Learning Image">
            </div>
        </section>

        <section class= "searchbar">
        <form method="GET" action="index.php">

            <input
                type="search"
                name="q"
                placeholder="Search courses..."
                value="<?= htmlspecialchars($search) ?>"
            >

            <select name="filter">

                <option value="">All Categories</option>

                <?php foreach ($categories as $category): ?>

                    <option
                        value="<?= $category['category_id'] ?>"
                        <?= $filter == $category['category_id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($category['category_name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">Search</button>

            <a href="index.php">Reset</a>

        </form>
        </section>
                
        <section id="courses">
            <h2>Available Courses</h2>
            <?php if (!$resources): ?>
                <p>No records found.</p>
            <?php endif; ?>

            <div class="courses-container">

                <?php foreach ($resources as $resource): ?>

                    <article class="card">

                        
                    <?php if (!empty($resource['image_url'])): ?>

                        <?php
                        $imageSrc = filter_var($resource['image_url'], FILTER_VALIDATE_URL)
                            ? $resource['image_url']
                            : 'uploads/' . basename($resource['image_url']);
                        ?>

                        <img
                            src="<?= htmlspecialchars($imageSrc) ?>"
                            alt="<?= htmlspecialchars($resource['image_alt'] ?? '') ?>"
                            class="card-image"
                        >

                    <?php endif; ?>


                        <h3><?= htmlspecialchars($resource["title"]) ?></h3>

                        <p><?= htmlspecialchars($resource["description"] ?? "") ?></p>

                        <div class="card-footer">

                            <span class="card-btn">
                                <?= htmlspecialchars($resource["category_name"] ?? "Uncategorised") ?>
                            </span>

                            <span class="card-btn">
                                <?= htmlspecialchars($resource["level_name"] ?? "Not specified") ?>
                            </span>

                            <span class="card-btn">
                                <?= formatDuration($resource["duration_weeks"]) ?>
                            </span> 
                        </div>
                        <div class="card-footer">
                        <span class="card-btn2" >
                                <a href="edit.php?id=<?= (int)$resource['course_id'] ?>">Edit</a>
                        </span>
                            <span class="card-btn2">
                                <a href="delete.php?id=<?= (int)$resource['course_id'] ?>">Delete</a>
                        </span>
                        </div>
                </article>
                <?php endforeach; ?>
            </div>
            <div class="pageno">
            <?php

            for ($i = 1; $i <= $totalPages; $i++) {

                $linkParams = ['page' => $i];

                if ($search !== '') {
                    $linkParams['q'] = $search;
                }

                if ($filter !== '') {
                    $linkParams['filter'] = $filter;
                }

                $url = 'index.php?' . http_build_query($linkParams);

                echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
            }

            ?>
            </div>

        </section>
         
        <section id="beginnercourses">
            <h2>Beginner Courses</h2>

            <div class="courses-container">

                <?php foreach ($beginnerCourses as $beginnercourse): ?>

                    <article class="card">

                        
                        <?php if (!empty($beginnercourse['image_url'])): ?>

                            <?php
                            $imageSrc = filter_var($beginnercourse['image_url'], FILTER_VALIDATE_URL)
                                ? $beginnercourse['image_url']
                                : 'uploads/' . basename($beginnercourse['image_url']);
                            ?>

                            <img
                                src="<?= htmlspecialchars($imageSrc) ?>"
                                alt="<?= htmlspecialchars($beginnercourse['image_alt'] ?? '') ?>"
                                class="card-image"
                            >

                        <?php endif; ?>


                        <h3><?= htmlspecialchars($beginnercourse["title"]) ?></h3>

                        <p><?= htmlspecialchars($beginnercourse["description"] ?? "") ?></p>

                        <div class="card-footer">

                            <span class="card-btn">
                                <?= htmlspecialchars($beginnercourse["category_name"] ?? "Uncategorised") ?>
                            </span>

                            <span class="card-btn">
                                <?= htmlspecialchars($beginnercourse["level_name"] ?? "Not specified") ?>
                            </span>

                            <span class="card-btn">
                                <?= formatDuration($beginnercourse["duration_weeks"]) ?>
                            </span>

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
                    <li class="cag-card">
                        <?= htmlspecialchars($course) ?>
                    </li>
                <?php endforeach; ?>
                <li class="totaltime">
                    <p>Total study time: <?= (int)$totalWeeks ?> weeks</p>
                </li>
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

