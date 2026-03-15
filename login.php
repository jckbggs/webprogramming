<?php
session_start();
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    $email    = $_POST['email']    ?? '';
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


        header("Location: index.php");
        exit;
    }

    $error = "Invalid email or password";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="uon.css" />
    <title>User Login</title>
</head>
<body>


<?php require 'header.php'; ?>

<h2>Login</h2>

<?php if (!empty($error)): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>


<form method="post">
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Login</button>
</form>

<?php require 'footer.php'; ?>

</body>
</html>
