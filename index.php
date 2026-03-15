<?php
session_start();
require 'db_connect.php';
?>

<!doctype html>
<html>
    <head>
        <title>University of Northampton - Computing</title>
        <link rel="stylesheet" href="uon.css" />
    </head>

    <body>

        <?php require 'header.php'; ?>

        <main>
            <h1>Computing at the University of Northampton</h1>

            <p>We offer a full range of flexible, part-time and full-time, undergraduate and postgraduate programmes to help you develop key computing skills.</p>

            <p>Our courses offer an excellent opportunity to gain employment or to develop skills essential for career enhancement and progression to ensure that you can excel in whichever career you choose to enter.</p>

            <p>We welcome all applicants to our courses, including international applications and applications from students with a range of non-traditional educational or professional qualifications.</p>
        </main>

        <?php require 'footer.php'; ?>

    </body>

</html>