<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access.");
}


$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    if (empty($_POST['req_details'])) {
        $error = "Request details cannot be empty.";
    } elseif (strlen(trim($_POST['req_details'])) < 10) {
        $error = "Request is too short - please give us a bit more detail.";
    } else {
        $req_details = trim($_POST['req_details']);


        // Prepared statement
        $stmt = $pdo->prepare(
            "INSERT INTO user_requests (user_id, req_details, answered)
             VALUES (:user_id, :req_details, 'n')"
        );
        $stmt->execute([
            ':user_id'     => $user_id,
            ':req_details' => $req_details
        ]);


        $success = "Enquiry submitted successfully.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="uon.css" />
    <title>Submit Request</title>
</head>
<body>

<?php require 'header.php'; ?>


<h2>Submit a Request to Admin</h2>


<?php if (!empty($error)): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<?php if (!empty($success)): ?><p style="color:green;"><?= htmlspecialchars($success) ?></p><?php endif; ?>

<?php if (!$user_id): ?>
    <p>You need to <a href="login.php">log in</a> before you can send an enquiry.</p>
<?php else: ?>
    <form method="post" action="enquiries.php">
        <label for="req_details">Request Details:</label><br><br>
        <textarea name="req_details" id="req_details" rows="6" cols="50" required></textarea><br><br>


        <button type="submit">Submit Request</button>
    </form>
<?php endif; ?>

<?php require 'footer.php'; ?>


</body>
</html>
