<?php
session_start();
require 'db_connect';

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access.");
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (empty($_POST['req_details'])) {
        die("Request details cannot be empty.");
    }

    $req_details = trim($_POST['req_details']);

    try {
        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        // Prepared statement
        $sql = "INSERT INTO user_requests (user_id, req_details, answered)
                VALUES (:user_id, :req_details, 'n')";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':user_id' => $user_id,
            ':req_details' => $req_details
        ]);

        echo "enquiry submitted successfully.";

    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Request</title>
</head>
<body>

<h2>Submit a Request to Admin</h2>

<form method="post" action="submit_request.php">
    <label for="req_details">Request Details:</label><br><br>
    <textarea name="req_details" id="req_details" rows="6" cols="50" required></textarea><br><br>

    <button type="submit">Submit Request</button>
</form>

</body>

<footer>
			<a href="login.php">login</a> 
			<a href="course_search.php">course search</a>
			<a href="enquiries.php">make an enquiry</a>
<!--  only visable to admins -->
			<?php if (!empty($_SESSION['is_admin']) && $_SESSION['is_admin'] === true): ?> 
				<hr>
				<p><strong>Admin Tools</strong></p>
				<ul>
					<li><a href="change_subjects.php">subject managent</a></li>
					<li><a href="edit_accounts.php">Edit Accounts</a></li>
					<li><a href="registration.php">manage users</a></li>
					<li><a href="view_enquiries.php">view enquireies</a></li>
				</ul>
			<?php endif; ?>
</footer>

</html>
