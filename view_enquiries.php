<?php
session_start();
require 'db_connect.php';


if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}

//form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['answered'])) {


    $stmt = $pdo->prepare(
        "UPDATE user_requests
         SET answered = 'y'
         WHERE req_id = :req_id"
    );


    foreach ($_POST['answered'] as $req_id) {
        $stmt->execute([':req_id' => (int)$req_id]);
    }


    header("Location: view_enquiries.php");
    exit;
}

$filter = $_GET['filter'] ?? 'all';


if ($filter === 'pending') {
    $requests = $pdo->query("SELECT * FROM user_requests WHERE answered='n'")->fetchAll(PDO::FETCH_ASSOC);
} elseif ($filter === 'done') {
    $requests = $pdo->query("SELECT * FROM user_requests WHERE answered='y'")->fetchAll(PDO::FETCH_ASSOC);
} else {
    $requests = $pdo->query(
        "SELECT req_id, user_id, req_details, answered
         FROM user_requests"
    )->fetchAll(PDO::FETCH_ASSOC);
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


<?php require 'header.php'; ?>

<h2>User Requests</h2>

<p>
    <a href="?filter=all">All</a> |
    <a href="?filter=pending">Pending</a> |
    <a href="?filter=done">Responded</a>
</p>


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

<?php require 'footer.php'; ?>
</body>
</html>
