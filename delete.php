<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT CourseName, ImagePath FROM Courses WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
    header('Location: index.php');
    exit;
}

// Delete only after the "Yes, delete" button is pressed
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM Courses WHERE CourseID = :id');
    $stmt->execute(['id' => $id]);
    // Remove its uploaded image too
    if (!empty($course['ImagePath'])) {
        $path = __DIR__ . '/uploads/' . basename($course['ImagePath']);
        if (is_file($path)) {
            unlink($path);
        }
    }
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Course - Khururu Learn</title>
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
        <h2>Delete Course</h2>
        <p>Delete <?= htmlspecialchars($course['CourseName']) ?>?</p>
        <form method="post">
            <button type="submit">Yes, delete</button>
            <a href="index.php">Cancel</a>
        </form>
    </section>

</body>
</html>