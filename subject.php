<?php
session_start();
require 'db_connect.php';


$sid = (isset($_GET['id']) && is_numeric($_GET['id'])) ? (int)$_GET['id'] : 0;


$stmt = $pdo->prepare("SELECT * FROM subjects WHERE subject_id = ?");
$stmt->execute([$sid]);
$subject = $stmt->fetch();


if (!$subject) {
    die("Subject not found.");
}


// pagination
$limit  = 10;
$page   = (isset($_GET['page']) && is_numeric($_GET['page'])) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;


$countStmt = $pdo->prepare("SELECT COUNT(*) FROM courses WHERE course_subject = ?");
$countStmt->execute([$subject['subject_name']]);
$total      = $countStmt->fetchColumn();
$totalPages = ceil($total / $limit);


$stmt = $pdo->prepare(
    "SELECT * FROM courses WHERE course_subject = ? LIMIT :limit OFFSET :offset"
);
$stmt->bindValue(1, $subject['subject_name']);
$stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($subject['subject_name']) ?></title>
    <link rel="stylesheet" href="uon.css" />
</head>
<body>

<?php require 'header.php'; ?>

<main>
    <h1><?= htmlspecialchars($subject['subject_name']) ?></h1>
    <p><?= htmlspecialchars($subject['subject_description']) ?></p>


    <h2>Available Courses</h2>


    <?php if (empty($courses)): ?>
        <p>No courses listed for this subject yet.</p>
    <?php else: ?>
        <?php foreach ($courses as $course): ?>
            <div>
                <strong><?= htmlspecialchars($course['course_description']) ?></strong><br>
                Type: <?= htmlspecialchars($course['course_type']) ?><br>
                Duration: <?= htmlspecialchars($course['course_duration']) ?> years<br>
                <?php if (isset($course['part_time'])): ?>
                    <?= $course['part_time'] ? 'Part Time' : 'Full Time' ?>
                <?php endif; ?>
            </div>
            <hr>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- pagination -->
    <?php if ($totalPages > 1): ?>
        <div>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?id=<?= $sid ?>&page=<?= $i ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</main>


<?php require 'footer.php'; ?>

</body>
</html>
