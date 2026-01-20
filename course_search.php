<?php
session_start();
require 'db_connect.php';

// pagination 
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;
// filters
$subject  = $_GET['subject']  ?? '';
$type     = $_GET['type']     ?? '';
$min_year = $_GET['min_year'] ?? '';
$max_year = $_GET['max_year'] ?? '';

$where = [];
$params = [];

// build filters
if ($subject !== '') {
    $where[] = "course_subject = :subject";
    $params[':subject'] = $subject;
}

if ($type !== '') {
    $where[] = "course_type = :type";
    $params[':type'] = $type;
}

if ($min_year !== '') {
    $where[] = "course_duration >= :min_year";
    $params[':min_year'] = (int)$min_year;
}

if ($max_year !== '') {
    $where[] = "course_duration <= :max_year";
    $params[':max_year'] = (int)$max_year;
}

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM courses $whereSQL");
$countStmt->execute($params);
$total = $countStmt->fetchColumn();
$totalPages = ceil($total / $limit);

$sql = "SELECT course_subject, course_type, course_duration, course_description
        FROM courses
        $whereSQL
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="uon.css" />
<meta charset="UTF-8">
<title>Course Search</title>

<script>
function showDesc(desc) {
    document.getElementById('descText').innerText = desc;
    document.getElementById('popup').style.display = 'block';
    document.getElementById('overlay').style.display = 'block';
}
function closePopup() {
    document.getElementById('popup').style.display = 'none';
    document.getElementById('overlay').style.display = 'none';
}
</script>
</head>

<body>

<h2>Course Search</h2>

<form method="get">
    Subject:
    <input type="text" name="subject" value="<?= htmlspecialchars($subject) ?>">

    Type:
    <input type="text" name="type" value="<?= htmlspecialchars($type) ?>">

    Duration (years):
    <input type="number" name="min_year" placeholder="Min" value="<?= htmlspecialchars($min_year) ?>">
    <input type="number" name="max_year" placeholder="Max" value="<?= htmlspecialchars($max_year) ?>">

    <button type="submit">Search</button>
</form>

<hr>

<?php if (!$courses): ?>
    <p>No courses found.</p>
<?php else: ?>
    <?php foreach ($courses as $course): ?>
        <div onclick="showDesc('<?= htmlspecialchars($course['course_description'], ENT_QUOTES) ?>')">
            <strong><?= htmlspecialchars($course['course_subject']) ?></strong> |
            <?= htmlspecialchars($course['course_type']) ?> |
            <?= htmlspecialchars($course['course_duration']) ?> years
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<hr>

<!-- pagination -->
<?php if ($totalPages > 1): ?>
    <div>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
<?php endif; ?>

<!-- popup -->
<div id="overlay" onclick="closePopup()"></div>
<div id="popup">
    <p id="descText"></p>
    <button onclick="closePopup()">Close</button>
</div>



<footer>
    <?php if (empty($_SESSION['user_id'])): ?>
        <a href="login.php">Login</a>
    <?php else: ?>
        <a href="logout.php">Logout</a>
    <?php endif; ?>

    <a href="course_search.php">Course Search</a>
    <a href="enquiries.php">Make an Enquiry</a>

    <!-- Only visible to admins -->
    <?php if (!empty($_SESSION['is_admin']) && $_SESSION['is_admin'] === true): ?>
        <hr>
        <p><strong>Admin Tools</strong></p>
        <ul>
            <li><a href="change_subjects.php">Subject Management</a></li>
            <li><a href="edit_accounts.php">Edit Accounts</a></li>
            <li><a href="registration.php">Manage Users</a></li>
            <li><a href="view_enquiries.php">View Enquiries</a></li>
            <li><a href="edit_courses.php">Edit Courses</a></li>
        </ul>
    <?php endif; ?>
</footer>
</body>

</html>
