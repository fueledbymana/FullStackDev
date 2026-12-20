<?php
require __DIR__ . '/connect.php';
require 'session_config.php';

$errors = [];
$title = '';
$description = '';
$image_alt = '';
$duration_weeks = '';
$category_id = '';
$level_id = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $image_alt = trim($_POST['image_alt'] ?? '');
    $duration_weeks = trim($_POST['duration_weeks'] ?? '');
    $category_id = trim($_POST['category_id'] ?? '');
    $level_id = trim($_POST['level_id'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must fit the title column.';
    }

    if ($duration_weeks === '' || !filter_var($duration_weeks, FILTER_VALIDATE_INT) || $duration_weeks < 1) {
        $errors[] = 'Duration must be a positive whole number.';
    }

    // Validate uploaded image
    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';

        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';

        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // Move uploaded image
    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    // Insert course
    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'INSERT INTO Courses
                (title, description, image_url, image_alt, duration_weeks, category_id, level_id)
                VALUES
                (:title, :description, :image_url, :image_alt, :duration_weeks, :category_id, :level_id)'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image_url' => $imageFile,
                'image_alt' => $image_alt,
                'duration_weeks' => $duration_weeks,
                'category_id' => $category_id,
                'level_id' => $level_id
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());

            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}

?>

<section class="addcourse">

    <h1>Add New Course</h1>

    <?php foreach ($errors as $error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Course Title:</label>
        <input type="text" name="title"
            value="<?= htmlspecialchars($title) ?>" required>

        <br><br>

        <label>Description:</label>
        <textarea name="description"><?= htmlspecialchars($description) ?></textarea>

        <br><br>

        <label>Image Alt Text:</label>
        <input type="text" name="image_alt"
            value="<?= htmlspecialchars($image_alt) ?>">

        <br><br>

        <label>Duration (weeks):</label>
        <input type="number" name="duration_weeks"
            value="<?= htmlspecialchars($duration_weeks) ?>" required>

        <br><br>

        <label>Category ID:</label>
        <input type="number" name="category_id"
            value="<?= htmlspecialchars($category_id) ?>" required>

        <br><br>

        <label>Level ID:</label>
        <input type="number" name="level_id"
            value="<?= htmlspecialchars($level_id) ?>" required>

        <br><br>

        <label for="file">Course Image (JPG, PNG or WEBP, maximum 2 MB)</label>

        <input type="file" id="file" name="file"
            accept="image/jpeg,image/png,image/webp">

        <br><br>

        <button type="submit">Add Course</button>

    </form>

</section>
