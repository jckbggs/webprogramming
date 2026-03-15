<?php
session_start();
require 'db_connect.php';

// admin check
if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}


// pagination
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;
// filters
$subject   = $_GET['subject']        ?? '';
$type      = $_GET['type']           ?? '';
$min_year  = $_GET['min_year']       ?? '';
$max_year  = $_GET['max_year']       ?? '';
$part_time = $_GET['part_time_only'] ?? '';


$where  = [];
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


if ($part_time === '1') {
    $where[] = "part_time = 1";
}


$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';


$countStmt = $pdo->prepare("SELECT COUNT(*) FROM courses $whereSQL");
$countStmt->execute($params);
$total = $countStmt->fetchColumn();
$totalPages = ceil($total / $limit);


$sql = "SELECT course_subject, course_type, course_duration, course_description, part_time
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


$allSubjects = $pdo->query("SELECT * FROM subjects ORDER BY subject_name")->fetchAll();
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

<?php require 'header.php'; ?>


<h2>Course Search</h2>


<form method="get">
    <label>Subject:</label><br>
    <select name="subject">
        <option value="">-- All Subjects --</option>
        <?php foreach ($allSubjects as $s): ?>
            <option value="<?= htmlspecialchars($s['subject_name']) ?>"
                <?= $subject === $s['subject_name'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($s['subject_name']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>


    Type:
    <input type="text" name="type" value="<?= htmlspecialchars($type) ?>"><br><br>


    Duration (years):
    <input type="number" name="min_year" placeholder="Min" value="<?= htmlspecialchars($min_year) ?>">
    <input type="number" name="max_year" placeholder="Max" value="<?= htmlspecialchars($max_year) ?>"><br><br>


    <label>
        <input type="checkbox" name="part_time_only" value="1" <?= $part_time === '1' ? 'checked' : '' ?>>
        Part time only
    </label><br><br>


    <button type="submit">Search</button>
    <a href="course_search.php">Clear Filters</a>
</form>

<hr>


<p>
    <?= $total ?> course<?= $total !== 1 ? 's' : '' ?> found
    <?php if ($totalPages > 1): ?>
        &mdash; page <?= $page ?> of <?= $totalPages ?>
    <?php endif; ?>
</p>

<?php if (!$courses): ?>
    <p>No courses found.</p>
<?php else: ?>
    <?php foreach ($courses as $course): ?>
        <div style="margin-bottom:10px; padding:8px; border:1px solid #ccc;">
            <strong><?= htmlspecialchars($course['course_subject']) ?></strong> |
            <?= htmlspecialchars($course['course_type']) ?> |
            <?= htmlspecialchars($course['course_duration']) ?> year<?= $course['course_duration'] != 1 ? 's' : '' ?> |
            <?= $course['part_time'] ? '<em>Part Time</em>' : 'Full Time' ?>
            <br>
            <a href="#" onclick="showDesc('<?= htmlspecialchars($course['course_description'], ENT_QUOTES) ?>'); return false;">
                View description
            </a>
        </div>
    <?php endforeach; ?>
<?php endif; ?>


<hr>


<!-- pagination -->
<?php if ($totalPages > 1): ?>
    <div style="margin-top:15px;">
        <?php if ($page > 1): ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">« Prev</a>
        <?php endif; ?>


        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php if ($i == $page): ?>
                <strong><?= $i ?></strong>
            <?php else: ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>


        <?php if ($page < $totalPages): ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">Next »</a>
        <?php endif; ?>
    </div>
<?php endif; ?>


<!-- popup -->
<div id="overlay" onclick="closePopup()"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5);"></div>
<div id="popup"
     style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%,-50%);
            background:#fff; padding:20px; max-width:400px; width:90%; z-index:999;">
    <p id="descText"></p>
    <button onclick="closePopup()">Close</button>
</div>


<?php require 'footer.php'; ?>
</body>
</html>