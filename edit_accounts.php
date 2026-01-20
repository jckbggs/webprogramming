<?php
session_start();
require 'db_connect.php';

// admin check
if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid user ID.");
}

$user_id = (int) $_GET['id'];

// fetch data from users table
// as admins and users are in different tables it will be impossible to change an admin account this way
$stmt = $pdo->prepare("SELECT id, email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}

// form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // delete
    if (isset($_POST['delete'])) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        header("Location: user_list.php"); // redirect
        exit;
    }

    // update
    if (isset($_POST['update'])) {
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        if (empty($email)) {
            $error = "Email is required.";
        } else {
            try {
                if (!empty($password)) {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare(
                        "UPDATE users SET email = ?, password = ? WHERE id = ?"
                    );
                    $stmt->execute([$email, $hashedPassword, $user_id]);
                } else {
                    $stmt = $pdo->prepare(
                        "UPDATE users SET email = ? WHERE id = ?"
                    );
                    $stmt->execute([$email, $user_id]);
                }
                $success = "User updated successfully!";
            } catch (PDOException $e) {
                $error = "Error: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="uon.css" />
    <title>Edit User Account</title>
</head>
<body>

<h2>Edit User Account</h2>

<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<?php if (!empty($success)) echo "<p style='color:green;'>$success</p>"; ?>

<form method="post">
    <label>Email:</label><br>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br><br>

    <label>New Password (leave blank to keep current):</label><br>
    <input type="password" name="password"><br><br>

    <button type="submit" name="update">Update User</button>
</form>

<br>

<form method="post" onsubmit="return confirm('Are you sure you want to delete this user?');">
    <button type="submit" name="delete">Delete User</button>
</form>

<br>

<p><a href="user_list.php">← Back to User List</a></p>

</body>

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
        <li><a href="user_list.php">Edit Accounts</a></li>        
        <li><a href="registration.php">Manage Users</a></li>
        <li><a href="view_enquiries.php">View Enquiries</a></li>
        <li><a href="edit_courses.php">Edit Courses</a></li>
    </ul>
    <?php endif; ?>
</footer>

</html>
