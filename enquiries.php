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
        error_log("Database error in enquiries.php: " . $e->getMessage());
        die("An error occurred while submitting your request. Please try again later.");
    }}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="uon.css" />
    <title>Submit Request</title>
</head>
<body>

<h2>Submit a Request to Admin</h2>

<form method="post" action="enquiries.php">    
    <label for="req_details">Request Details:</label><br><br>
    <textarea name="req_details" id="req_details" rows="6" cols="50" required></textarea><br><br>

    <button type="submit">Submit Request</button>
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
