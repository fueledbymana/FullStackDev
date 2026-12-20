
<?php
require __DIR__ . '/connect.php';
require 'session_config.php';

$errors = [];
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

$title = $course['title'];
$description = $course['description'];
$image_url = $course['image_url'];
$image_alt = $course['image_alt'];
$duration_weeks = $course['duration_weeks'];
$category_id = $course['category_id'];
$level_id = $course['level_id'];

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

    // Update course
    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'UPDATE Courses SET
                    title = :title,
                    description = :description,
                    image_url = COALESCE(:image_url, image_url),
                    image_alt = :image_alt,
                    duration_weeks = :duration_weeks,
                    category_id = :category_id,
                    level_id = :level_id
                WHERE course_id = :id'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image_url' => $imageFile,
                'image_alt' => $image_alt,
                'duration_weeks' => $duration_weeks,
                'category_id' => $category_id,
                'level_id' => $level_id,
                'id' => $id
            ]);

            // Remove old image if a new image was uploaded
            if ($imageFile !== null && !empty($course['image_url'])) {

                $oldPath = __DIR__ . '/uploads/'
                         . basename($course['image_url']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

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

$categories = $pdo->query('SELECT * FROM Categories')->fetchAll();
$levels = $pdo->query('SELECT * FROM Levels')->fetchAll();

?>

<h1>Edit Course</h1>

<?php foreach ($errors as $error): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endforeach; ?>

<form method="POST" action="edit.php?id=<?= (int)$id ?>" enctype="multipart/form-data">

    <label>Course Title:</label>
    <input type="text" name="title"
        value="<?= htmlspecialchars($title) ?>" required>

    <br><br>

    <label>Description:</label>
    <textarea name="description"><?= htmlspecialchars($description ?? '') ?></textarea>

    <br><br>

    <label>Image Alt Text:</label>
    <input type="text" name="image_alt"
        value="<?= htmlspecialchars($image_alt ?? '') ?>">

    <br><br>

    <label>Duration (weeks):</label>
    <input type="number" name="duration_weeks"
        value="<?= htmlspecialchars((string)$duration_weeks) ?>" required>

    <br><br>

    <label>Category:</label>
    <select name="category_id" required>
        <?php foreach ($categories as $category): ?>
            <option value="<?= $category['category_id'] ?>"
                <?= $category_id == $category['category_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($category['category_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <label>Level:</label>
    <select name="level_id" required>
        <?php foreach ($levels as $level): ?>
            <option value="<?= $level['level_id'] ?>"
                <?= $level_id == $level['level_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($level['level_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <label for="file">Course Image (JPG, PNG or WEBP, maximum 2 MB)</label>

    <input type="file" id="file" name="file"
        accept="image/jpeg,image/png,image/webp">

    <br><br>

    <button type="submit">Update Course</button>

</form>

<a href="index.php">Back to Courses</a>
