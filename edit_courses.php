<?php
session_start();
require 'db_connect.php';

// admin check
if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}

// add course
if (isset($_POST['create_course'])) {
    $stmt = $pdo->prepare(
        "INSERT INTO courses
         (course_description, course_type, course_duration, course_subject)
         VALUES (:description, :type, :duration, :subject)"
    );

    $stmt->execute([
        ':description' => $_POST['course_description'],
        ':type'        => $_POST['course_type'],
        ':duration'    => $_POST['course_duration'],
        ':subject'     => $_POST['course_subject']
    ]);
}

// edit course
if (isset($_POST['edit_course'])) {


    $stmt = $pdo->prepare(
        "UPDATE courses
         SET course_description = :description,
             course_type = :type,
             course_duration = :duration,
             course_subject = :subject
         WHERE course_id = :id"
    );

    $stmt->execute([
        ':description' => $_POST['course_description'],
        ':type'        => $_POST['course_type'],
        ':duration'    => $_POST['course_duration'],
        ':subject'     => $_POST['course_subject'],
        ':id'          => $_POST['course_id']
    ]);
}

// delete
if (isset($_POST['delete_course'])) {
    $stmt = $pdo->prepare("DELETE FROM courses WHERE course_id = :id");
    $stmt->execute([
        ':id' => $_POST['course_id']
    ]);
}

// fetch
$courses = $pdo->query(
    "SELECT * FROM courses ORDER BY course_description"
)->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="uon.css" />
    <title>Manage Courses</title>

    <script>
        function toggleForm() {
            const choice = document.getElementById("formChoice").value;
            document.getElementById("createForm").style.display =
                choice === "create" ? "block" : "none";
            document.getElementById("editForm").style.display =
                choice === "edit" ? "block" : "none";
        }
    </script>
</head>
<body>

<h2>Manage Courses</h2>

<!-- form selector -->
<label for="formChoice">Choose action:</label>
<select id="formChoice" onchange="toggleForm()">
    <option value="">-- Select --</option>
    <option value="create">Add New Course</option>
    <option value="edit">Edit / Delete Course</option>
</select>

<hr>

<!-- create form -->
<div id="createForm" style="display:none;">
    <h3>Add Course</h3>
    <form method="post">
        <label>Description</label><br>
        <input type="text" name="course_description" required><br><br>

        <label>Course Type</label><br>
        <input type="text" name="course_type" required><br><br>

        <label>Course Duration</label><br>
        <input type="text" name="course_duration" required><br><br>

        <label>Course Subject</label><br>
        <input type="text" name="course_subject" required><br><br>

        <button type="submit" name="create_course">Add Course</button>
    </form>
</div>

<!-- edit or delete form -->
<div id="editForm" style="display:none;">
    <h3>Edit or Delete Course</h3>
    <form method="post"
          onsubmit="return confirm('Are you sure you want to perform this action?');">

        <label>Select Course</label><br>
        <select name="course_id" required>
            <?php foreach ($courses as $course): ?>
                <option value="<?= $course['course_id'] ?>">
                    <?= htmlspecialchars($course['course_description']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>New Description</label><br>
        <input type="text" name="course_description" required><br><br>

        <label>New Course Type</label><br>
        <input type="text" name="course_type" required><br><br>

        <label>New Duration</label><br>
        <input type="text" name="course_duration" required><br><br>

        <label>New Subject</label><br>
        <input type="text" name="course_subject" required><br><br>

        <button type="submit" name="edit_course">Update Course</button>
        <br><br>
        <button type="submit" name="delete_course"
                style="background-color:#c00;color:#fff;">
            Delete Course
        </button>
    </form>
</div>


<footer>
<?php if (empty($_SESSION['user_id'])): ?>
    <a href="login.php">Login</a>
<?php else: ?>
    <a href="logout.php">Logout</a>
<?php endif; ?>

<a href="course_search.php">Course Search</a>
<a href="enquiries.php">Make an Enquiry</a>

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
