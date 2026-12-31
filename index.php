<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
$search = trim($_GET['q'] ?? '');
$courseId = filter_var($_GET['course'] ?? '', FILTER_VALIDATE_INT);
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;
$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'r.resource_title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($courseId !== false && $courseId > 0) {
    $where[] = 'r.course_id = :course';
    $params['course'] = $courseId;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM resources r
             INNER JOIN courses c ON r.course_id = c.course_id
             INNER JOIN levels l ON c.level_id = l.level_id';
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;
$sql = 'SELECT r.resource_id, r.resource_title, r.resource_type, r.resource_url,
               r.thumbnail_file, c.title AS course_title, l.level_name'
     . $fromSql . $whereSql
     . ' ORDER BY r.resource_id DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$resources = $stmt->fetchAll();
$courses = $pdo->query('SELECT course_id, title FROM courses ORDER BY title')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NextLevel Learning - Student Resource Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="brand">
            <h1>NextLevel Learning</h1>
            <p>5CS045 Full Stack Web Development</p>
        </div>
        <nav>
            <a href="index.php">Home</a>
            <a href="add.php">Add Resource</a>
            <a href="#media">Media</a>
            <a href="#calendar">Calendar</a>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <span><?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></span>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <div class="page-layout">
        <main id="home">
            <section class="intro">
                <h2>Welcome to Week 4</h2>
                <p>Connected to MySQL with PDO! All learning resources below are loaded live from the database.</p>
            </section>

            <section id="resources">
                <h2>Learning Resources</h2>
                <form method="get" action="index.php" class="search-form">
                    <input type="search" name="q" placeholder="Search resources" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
                    <select name="course">
                        <option value="">All courses</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= (int) $c['course_id'] ?>" <?= $courseId !== false && (int) $c['course_id'] === $courseId ? 'selected' : '' ?>><?= htmlspecialchars($c['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit">Search</button>
                    <a href="index.php">Reset</a>
                </form>
                <div class="resource-grid">
                    <?php if (!$resources): ?>
                        <p>No records found.</p>
                    <?php endif; ?>

                    <?php foreach ($resources as $row): ?>
                        <article class="card">
                            <?php if (!empty($row['thumbnail_file'])): ?>
                                <img src="uploads/<?= rawurlencode($row['thumbnail_file']) ?>" alt="<?= htmlspecialchars($row['resource_title']) ?>" class="card-img">
                            <?php else: ?>
                                <img src="https://placehold.co/400x200/0f172a/ffffff?text=<?= urlencode($row['course_title']) ?>" alt="<?= htmlspecialchars($row['resource_title']) ?>" class="card-img">
                            <?php endif; ?>

                            <span class="badge"><?= htmlspecialchars($row['level_name']) ?> &bull; <?= htmlspecialchars($row['resource_type']) ?></span>
                            <h3><?= htmlspecialchars($row['resource_title']) ?></h3>
                            <p><strong>Course:</strong> <?= htmlspecialchars($row['course_title']) ?></p>

                            <div class="card-actions">
                                <a href="<?= htmlspecialchars($row['resource_url']) ?>" target="_blank">Open</a>
                                <a href="edit.php?id=<?= (int) $row['resource_id'] ?>">Edit</a>
                                <a href="delete.php?id=<?= (int) $row['resource_id'] ?>" class="delete-link">Delete</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="media">
                <h2>Multimedia Study Area</h2>
                <div class="media-flex">
                    <div class="media-box">
                        <h3>Lecture Video Clip</h3>
                        <video controls width="100%">
                            <source src="lecture.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="media-box">
                        <h3>Audio Recap</h3>
                        <audio controls>
                            <source src="recap.mp3" type="audio/mpeg">
                            Your browser does not support the audio tag.
                        </audio>
                    </div>
                </div>
            </section>

            <section id="calendar">
                <h2>Module Overview</h2>
                <ul>
                    <li><strong>Week 1:</strong> Module Introduction &amp; Advanced Frontend</li>
                    <li><strong>Week 2:</strong> Advanced PHP</li>
                    <li><strong>Week 3:</strong> Advanced Database</li>
                    <li><strong>Week 4:</strong> Database Interaction &amp; Interactivity</li>
                </ul>
            </section>
        </main>

        <aside>
            <section>
                <h3>Announcements</h3>
                <p>Week 4 Part 1 adds PDO connection and full CRUD (Create, Read, Update, Delete).</p>
            </section>
            <section>
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="add.php">Add New Resource</a></li>
                    <li><a href="https://developer.mozilla.org/" target="_blank">MDN Web Docs</a></li>
                    <li><a href="https://www.php.net/manual/en/" target="_blank">PHP Manual</a></li>
                </ul>
            </section>
        </aside>
    </div>

    <footer>
        <p>&copy; 2026 NextLevel Learning | Made with Love ❤️ Kamal Yadav</p>
    </footer>

</body>
</html>