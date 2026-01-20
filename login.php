<?php
session_start();
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // check admin table
    $stmt = $pdo->prepare("SELECT id, password FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {

        $_SESSION['user_id']  = $admin['id'];
        $_SESSION['is_admin'] = true;

        header("Location: admin.php");
        exit;
    }

    // check users table
    $stmt = $pdo->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id']  = $user['id'];
        $_SESSION['is_admin'] = false;

        header("Location: login.php");
        exit;
    }

    $error = "Invalid email or password";
}
?>



<!DOCTYPE html>
<link rel="stylesheet" href="uon.css" />
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
</head>
<body>
    
<form method="post">
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Login</button>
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