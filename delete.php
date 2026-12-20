<?php
require __DIR__ . '/connect.php';
require 'session_config.php';

$id = $_GET['id'] ?? '';

if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
    exit('Invalid course ID.');
}

$stmt = $pdo->prepare(
    'SELECT * FROM Courses WHERE course_id = :id'
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare(
        'DELETE FROM Courses WHERE course_id = :id'
    );

    $stmt->execute(['id' => $id]);

    // Delete uploaded image
    if (!empty($course['image_url'])) {

        $path = __DIR__ . '/uploads/'
              . basename($course['image_url']);

        if (is_file($path)) {
            unlink($path);
        }
    }

    header('Location: index.php');
    exit;
}
?>

<h1>Delete Course</h1>

<p>Are you sure you want to delete
    <?= htmlspecialchars($course['title']) ?>?
</p>

<form method="POST" action="delete.php?id=<?= (int)$id ?>">
    <button type="submit">Yes, Delete Course</button>
</form>

<a href="index.php">Cancel</a>
