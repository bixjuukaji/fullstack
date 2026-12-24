<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

// Which course? The id comes from the address: edit.php?id=3
$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM Courses WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
    header('Location: index.php');
    exit;
}

// Get the levels for the dropdown
$levels = $pdo->query('SELECT LevelID, LevelName FROM CourseLevel ORDER BY LevelID')->fetchAll();

$errors = [];
// Fill the form with the saved values
$name = $course['CourseName'];
$description = $course['Description'] ?? '';
$weeks = $course['DurationWeeks'];
$levelId = $course['LevelID'];

// Runs only after the Save button is pressed
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $weeks = trim($_POST['weeks'] ?? '');
    $levelId = $_POST['level'] ?? '';

    // Check what was typed
    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Course name is required (100 characters or fewer).';
    }
    if ($description === '') {
        $errors[] = 'Description is required.';
    }
    if (filter_var($weeks, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
        $errors[] = 'Duration must be a whole number of 1 or more.';
    }
    if (!in_array($levelId, array_column($levels, 'LevelID'))) {
        $errors[] = 'Please choose a level.';
    }

    // Check the image (it is optional)
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $imageFile = null;
    $file = $_FILES['file'] ?? null;
    $mime = null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Use an image of 2 MB or less.';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            // Look inside the file, not just at its name
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
            }
        }
    }

    // Move the image into uploads/ under a random name
    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $imageFile)) {
            $errors[] = 'The image could not be saved.';
        }
    }

    // No errors: save and go back to the list
    if (!$errors) try{
        $stmt = $pdo->prepare(
            'UPDATE Courses
             SET CourseName = :name, Description = :description,
                 DurationWeeks = :weeks, LevelID = :level,
                 ImagePath = COALESCE(:image, ImagePath)
             WHERE CourseID = :id'
        );
        $stmt->execute([
            'name' => $name,
            'description' => $description,
            'weeks' => $weeks,
            'level' => $levelId,
            'image' => $imageFile,
            'id' => $id
        ]);
        // Remove the old uploaded image if it was replaced
        if ($imageFile !== null && !empty($course['ImagePath'])) {
            $old = __DIR__ . '/uploads/' . basename($course['ImagePath']);
            if (is_file($old)) {
                unlink($old);
            }
        }
        header('Location: index.php');
        exit;
                } catch (PDOException $e) {
            if ($imageFile !== null) {
                unlink(__DIR__ . '/uploads/' . $imageFile);
            }
            error_log($e->getMessage());
            $errors[] = $e->getCode() === '23000'
                ? 'A course with that name already exists.'
                : 'The course could not be saved.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Course - Khururu Learn</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h2>Khururu</h2>
        <nav>
            <a href="index.php">Home</a>
        </nav>
    </header>

    <section id="courses">
        <h2>Edit Course</h2>

        <?php if ($errors): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <p>
                <label for="name">Course name</label><br>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>">
            </p>
            <p>
                <label for="description">Description</label><br>
                <textarea id="description" name="description" rows="4" cols="40"><?= htmlspecialchars($description) ?></textarea>
            </p>
            <p>
                <label for="weeks">Duration (weeks)</label><br>
                <input type="number" id="weeks" name="weeks" min="1" value="<?= htmlspecialchars($weeks) ?>">
            </p>
            <p>
                <label for="level">Level</label><br>
                <select id="level" name="level">
                    <option value="">Choose a level</option>
                    <?php foreach ($levels as $level): ?>
                    <option value="<?= (int) $level['LevelID'] ?>" <?= $levelId == $level['LevelID'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($level['LevelName']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </p>
            <p>
                <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label><br>
                <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
            </p>
            <button type="submit">Save</button>
        </form>
    </section>

</body>
</html>