<?php
session_start();
require 'db_connect.php';

// create subjecct
if (isset($_POST['create_subject'])) {
    $stmt = $pdo->prepare(
        "INSERT INTO subjects (subject_name, subject_description)
         VALUES (:name, :description)"
    );

    $stmt->execute([
        ':name' => $_POST['subject_name'],
        ':description' => $_POST['subject_description']
    ]);
}

// edit subject
if (isset($_POST['edit_subject'])) {
    $stmt = $pdo->prepare(
        "UPDATE subjects
         SET subject_name = :name,
             subject_description = :description
         WHERE subject_id = :id"
    );

    $stmt->execute([
        ':name' => $_POST['subject_name'],
        ':description' => $_POST['subject_description'],
        ':id' => $_POST['subject_id']
    ]);
}

$subjects = $pdo->query("SELECT * FROM subjects ORDER BY subject_name")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Subjects</title>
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

<h2>Manage Subjects</h2>

<script>
        function toggleForm() {
            const choice = document.getElementById("formChoice").value;
            document.getElementById("createForm").style.display =
                choice === "create" ? "block" : "none";
            document.getElementById("editForm").style.display =
                choice === "edit" ? "block" : "none";
        }
</script>

<!-- FORM SELECTOR -->
<label for="formChoice">Choose action:</label>
<select id="formChoice" onchange="toggleForm()">
    <option value="">-- Select --</option>
    <option value="create">Create New Subject</option>
    <option value="edit">Edit Existing Subject</option>
</select>

<hr>

<!-- CREATE SUBJECT FORM -->
<div id="createForm" style="display:none;">
    <h3>Create Subject</h3>
    <form method="post">
        <label>Subject Name</label><br>
        <input type="text" name="subject_name" required><br><br>

        <label>Description</label><br>
        <textarea name="subject_description" required></textarea><br><br>

        <button type="submit" name="create_subject">Create</button>
    </form>
</div>

<!-- EDIT SUBJECT FORM -->
<div id="editForm" style="display:none;">
    <h3>Edit Subject</h3>
    <form method="post">
        <label>Select Subject</label><br>
        <select name="subject_id" required>
            <?php foreach ($subjects as $subject): ?>
                <option value="<?= $subject['subject_id'] ?>">
                    <?= htmlspecialchars($subject['subject_name']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>New Subject Name</label><br>
        <input type="text" name="subject_name" required><br><br>

        <label>New Description</label><br>
        <textarea name="subject_description" required></textarea><br><br>

        <button type="submit" name="edit_subject">Update</button>
    </form>
</div>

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
