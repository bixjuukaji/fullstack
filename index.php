<?php
  require __DIR__ . '/session_config.php';
  require_once 'functions.php';
  require __DIR__ . '/connect.php';

  // Read the courses from the database (JOIN gets the level name)
  $stmt = $pdo->prepare(
    'SELECT c.CourseID, c.CourseName, c.Description, c.ImagePath,
            c.DurationWeeks, l.LevelName
     FROM Courses c
     INNER JOIN CourseLevel l ON c.LevelID = l.LevelID
     ORDER BY c.CourseID'
  );
  $stmt->execute();
  $rows = $stmt->fetchAll();

  // Put each row in the same shape your Week 2 functions expect
  $featuredCourses = array_map(fn($row) => [
    "title"       => $row["CourseName"],
    "id"          => $row["CourseID"],
    "description" => $row["Description"] ?? "",
    "image"       => $row["ImagePath"] ?? "",
    "alt"         => $row["CourseName"],
    "category"    => ["Level" => $row["LevelName"], "Length" => (int) $row["DurationWeeks"]]
  ], $rows);

  // Search, filter and pagination for the main list
  $search = trim($_GET['q'] ?? '');
  $filter = trim($_GET['filter'] ?? '');
  $page = max(1, (int) ($_GET['page'] ?? 1));
  $perPage = 10;
  $where = [];
  $params = [];
  if ($search !== '') {
    $where[] = 'c.CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
  }
  if ($filter !== '') {
    $where[] = 'c.LevelID = :filter';
    $params['filter'] = $filter;
  }
  $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
  $fromSql = ' FROM Courses c INNER JOIN CourseLevel l ON c.LevelID = l.LevelID';

  $count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
  $count->execute($params);
  $totalPages = max(1, (int) ceil($count->fetchColumn() / $perPage));
  $page = min($page, $totalPages);
  $offset = ($page - 1) * $perPage;

  $stmt = $pdo->prepare('SELECT c.CourseID' . $fromSql . $whereSql
    . ' ORDER BY c.CourseID LIMIT :limit OFFSET :offset');
  foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
  }
  $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
  $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
  $stmt->execute();
  $pageIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
  $listCourses = array_filter($featuredCourses, fn($c) => in_array($c["id"], $pageIds));
  $levels = $pdo->query('SELECT LevelID, LevelName FROM CourseLevel ORDER BY LevelID')->fetchAll();
  $loggedIn = isset($_SESSION['user_id']);

  // Function calls (same as Week 2)
  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Khururu Learn</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navigation -->
    <header>
        <h2>Khururu</h2>
        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#about">About us</a>
            <a href="#contact">Contact</a>
            <?php if ($loggedIn): ?>
            <a href="add.php">Add Course</a>
            <a href="logout.php">Logout</a>
            <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- Welcome section -->
    <section id="home" class="welcome">
        <div class="welcome-text">
            <h1>Hey! Want to learn something new?</h1>
            <p>
                Welcome to Khururu Learn. This website has different
                courses about computers and technology for people
                who are just starting out. You can explore the topics
                and learn a few new things along the way.
            </p>
            <button>Let's Get Started!</button>
        </div>
        <div class="welcome-image">
            <img src="1.jpg" alt="studying stuff">
        </div>
    </section>

    <!-- Courses (cards printed with foreach) -->
    <section id="courses">
        <h2>Things You Can Learn</h2>
        <p class="intro">Take a look at some of the topics we have.</p>
        <form method="get" action="index.php#courses" class="search">
            <input type="search" name="q" placeholder="Search" value="<?= htmlspecialchars($search) ?>">
            <select name="filter">
                <option value="">All levels</option>
                <?php foreach ($levels as $level): ?>
                <option value="<?= (int) $level['LevelID'] ?>" <?= $filter == $level['LevelID'] ? 'selected' : '' ?>><?= htmlspecialchars($level['LevelName']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Search</button>
            <a href="index.php#courses">Reset</a>
        </form>
        <div class="course-list">
            <?php if (!$listCourses): ?>
                <p>No records found.</p>
            <?php endif; ?>
            <?php foreach ($listCourses as $course): ?>
            <div class="course">
                <?php if (!empty($course["image"])): ?>
                <img src="<?= is_file(__DIR__ . '/uploads/' . $course["image"]) ? 'uploads/' : '' ?><?= rawurlencode($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
                <?php endif; ?>
                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                <p><?= htmlspecialchars($course["description"]) ?></p>
                <span><?= htmlspecialchars($course["category"]["Level"]) ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></span>
                <br>
                <a href="#">Learn more</a>
                <?php if ($loggedIn): ?>
                <a href="edit.php?id=<?= (int) $course["id"] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $course["id"] ?>">Delete</a>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <p class="pages">
            <?php for ($i = 1; $i <= $totalPages; $i++):
                $link = array_filter(['q' => $search, 'filter' => $filter, 'page' => $i], fn($v) => $v !== ''); ?>
            <a href="<?= htmlspecialchars('index.php?' . http_build_query($link)) ?>#courses"><?= $i ?></a>
            <?php endfor; ?>
        </p>
    </section>

    <!-- Beginner courses (array_filter) -->
    <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="course-list">
            <?php if (!$beginnerCourses): ?>
                <p>No records found.</p>
            <?php endif; ?>
            <?php foreach ($beginnerCourses as $course): ?>
            <div class="course">
                <?php if (!empty($course["image"])): ?>
                <img src="<?= is_file(__DIR__ . '/uploads/' . $course["image"]) ? 'uploads/' : '' ?><?= rawurlencode($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
                <?php endif; ?>
                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                <p><?= htmlspecialchars($course["description"]) ?></p>
                <span><?= htmlspecialchars($course["category"]["Level"]) ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></span>
                <br>
                <a href="#">Learn more</a>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Course at a glance (array_map) + total (array_reduce) -->
    <section id="glance">
        <h2>Course at a glance</h2>
        <ul>
            <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
            <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
    </section>

    <!-- About -->
    <section id="about">
        <div class="about-text">
            <h2>About Khururu</h2>
            <p>
                Khururu was started in 2027. We intended to make a website
                where students can quickly learn about technology without
                making it too complicated. Our website provides some
                basic courses which are useful for beginners.
            </p>
        </div>
        <div class="about-media">
            <video controls>
                <source src="video.mp4" type="video/mp4">
                Your browser didn't support video.
            </video>
            <audio controls>
                <source src="audio.mp3" type="audio/mpeg">
                Your browser didn't support the audio.
            </audio>
        </div>
    </section>

    <!-- Student feedback -->
    <section id="feedback">
        <h2>What students say</h2>
        <div class="feedback-list">
            <div class="comment">
                <h3>Supriya</h3>
                <p>I started learning Python from here and it was quite helpful. The lessons were simple and easy to follow. ToT</p>
            </div>
            <div class="comment">
                <h3>Ami</h3>
                <p>It's only been a week and now i can build professional website on my own now!!!</p>
            </div>
            <div class="comment">
                <h3>Shakshi</h3>
                <p>Im amazed how quickly ive learned so much about all these coding languages. Might drop out because of this :D :)</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <h2>Contact Us</h2>
        <p>Email: mochimanz69@gmail.com</p>
        <p>Phone: 9700000000</p>
        <p class="copyright">&copy; 2026 Khururu Learn</p>
    </footer>
</body>
</html>