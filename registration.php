<?php
session_start();
require 'db_connect.php';

// admin check
if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}

// handle registration form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Email and password are required.";
    } else {

        // password hash
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
        
        try {
            $stmt->execute([$email, $hashedPassword]);
            $success = "User registered successfully!";
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="uon.css" />
    <title>Add User</title>
</head>
<body>

<h2>Register New User</h2>

<?php if (!empty($error)): ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <p style="color:green;"><?php echo $success; ?></p>
<?php endif; ?>

<form method="POST">
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Register User</button>
</form>

</form>



</html>    <?php if (empty($_SESSION['user_id'])): ?>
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


</body> <!-- i had an error with end body tag being before on serveral pages, coderabbit caught it -->
</html>
