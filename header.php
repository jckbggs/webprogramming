<?php

$nav_subjects = $pdo->query("SELECT * FROM subjects ORDER BY subject_name")->fetchAll();
?>
<header>
    <img src="logo.jpg" alt="logo" />
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="course_search.php">Course Search</a></li>
            <?php foreach ($nav_subjects as $ns): ?>
                <li>
                    <a href="subject.php?id=<?= $ns['subject_id'] ?>">
                        <?= htmlspecialchars($ns['subject_name']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>