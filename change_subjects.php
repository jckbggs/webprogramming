<?php
session_start();
require 'db_connect.php';

// admin check
if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}

$msg = '';


// create subject
if (isset($_POST['create_subject'])) {
    $subject_name = trim($_POST['sname']);
    $subject_description = trim($_POST['sdesc']);


    if ($subject_name === '') {
        $msg = '<p style="color:red;">Subject name cannot be blank.</p>';
    } else {
        $stmt = $pdo->prepare("INSERT INTO subjects (subject_name, subject_description) VALUES (:name, :description)");
        $stmt->execute([':name' => $subject_name, ':description' => $subject_description]);
        $msg = '<p style="color:green;">Subject added.</p>';
    }
}

// edit subject
if (isset($_POST['edit_subject'])) {
    $subject_id          = (int)$_POST['sid'];
    $subject_name        = trim($_POST['sname']);
    $subject_description = trim($_POST['sdesc']);

    if (!$subject_id) {
        $msg = '<p style="color:red;">No subject selected.</p>';
    } elseif ($subject_name === '') {
        $msg = '<p style="color:red;">Name is required.</p>';
    } else {
        $stmt = $pdo->prepare(
            "UPDATE subjects SET subject_name = :name, subject_description = :description WHERE subject_id = :id"
        );
        $stmt->execute([':name' => $subject_name, ':description' => $subject_description, ':id' => $subject_id]);
        $msg = '<p style="color:green;">Subject updated.</p>';
    }
}

// remove subject
if (isset($_POST['delete_subject'])) {
    $subject_id = (int)$_POST['sid'];
    if ($subject_id) {
        $stmt = $pdo->prepare("DELETE FROM subjects WHERE subject_id = :id");
        $stmt->execute([':id' => $subject_id]);
        $msg = '<p style="color:green;">Subject removed.</p>';
    }
}

$subjects = $pdo->query("SELECT * FROM subjects ORDER BY subject_name")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="uon.css" />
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


<?php require 'header.php'; ?>


<h2>Change Subjects</h2>

<?= $msg ?>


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
        <input type="text" name="sname" required><br><br>


        <label>Description</label><br>
        <textarea name="sdesc"></textarea><br><br>


        <button type="submit" name="create_subject">Create</button>
    </form>
</div>


<!-- EDIT SUBJECT FORM -->
<div id="editForm" style="display:none;">
    <h3>Edit Subject</h3>
    <form method="post" onsubmit="return confirm('Sure about this?');">
        <label>Select Subject</label><br>
        <select name="sid" required>
            <?php foreach ($subjects as $subject): ?>
                <option value="<?= $subject['subject_id'] ?>">
                    <?= htmlspecialchars($subject['subject_name']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>


        <label>New Subject Name</label><br>
        <input type="text" name="sname" required><br><br>


        <label>New Description</label><br>
        <textarea name="sdesc"></textarea><br><br>


        <button type="submit" name="edit_subject">Update</button>
        &nbsp;
        <button type="submit" name="delete_subject" style="background:#c00;color:#fff;">Delete</button>
    </form>
</div>


<?php require 'footer.php'; ?>
</body>
</html>