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
        </ul>
    <?php endif; ?>
</footer>