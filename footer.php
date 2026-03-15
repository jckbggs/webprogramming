<?php

$allSubjects = $pdo->query("SELECT * FROM subjects ORDER BY subject_name")->fetchAll();
?>
<header>
    <img src="logo.jpg" alt="logo" />
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="course_search.php">Course Search</a></li>
            <?php foreach ($allSubjects as $s): ?>
                <li>
                    <a href="subject.php?id=<?= $s['subject_id'] ?>">
                        <?= htmlspecialchars($s['subject_name']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>