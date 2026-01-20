<?php
session_start();
require 'db_connect';

if (empty($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    die("Access denied.");
}

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    //form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['answered'])) {

        $sql = "UPDATE user_requests 
                SET answered = 'y' 
                WHERE req_id = :req_id";

        $stmt = $pdo->prepare($sql);

        foreach ($_POST['answered'] as $req_id) {
            $stmt->execute([':req_id' => (int)$req_id]);
        }

        header("Location: view_enquiries.php");
        exit;
    }

    $stmt = $pdo->query(
        "SELECT req_id, user_id, req_details, answered
         FROM user_requests"
    );

    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Requests</title>
    <link rel="stylesheet" href="uon.css" />
</head>
<body>

<h2>User Requests</h2>

<form method="post" action="view_enquiries.php">
<table>
    <tr>
        <th>Answered</th>
        <th>Request ID</th>
        <th>User ID</th>
        <th>Request Details</th>
        <th>Status</th>
    </tr>

    <?php foreach ($requests as $req): ?>
        <tr>
            <td style="text-align:center;">
                <?php if ($req['answered'] === 'n'): ?>
                    <input type="checkbox" name="answered[]" value="<?= (int)$req['req_id'] ?>">
                <?php else: ?>
                    ✓
                <?php endif; ?>
            </td>

            <td><?= htmlspecialchars($req['req_id']) ?></td>
            <td><?= htmlspecialchars($req['user_id']) ?></td>
            <td><?= nl2br(htmlspecialchars($req['req_details'])) ?></td>
            <td><?= $req['answered'] === 'y' ? 'Answered' : 'Pending' ?></td>
        </tr>
    <?php endforeach; ?>

</table>

<br>

<button type="submit">Update Selected Requests</button>

</form>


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
