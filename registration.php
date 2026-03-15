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


    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');


    if (empty($email) || empty($password)) {
        $error = "Email and password are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "That email address doesn't look right.";
    } elseif (strlen($password) < 6) {
        $error = "Password should be at least 6 characters.";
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

<?php require 'header.php'; ?>

<h2>Register New User</h2>


<?php if (!empty($error)): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>


<?php if (!empty($success)): ?>
    <p style="color:green;"><?php echo htmlspecialchars($success); ?></p>
<?php endif; ?>


<form method="POST">
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>


    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>


    <button type="submit">Register User</button>
</form>

<?php require 'footer.php'; ?>

</body>
</html>
