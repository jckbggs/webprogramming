<?php
session_start();
require 'db_connect.php';
?>

<!doctype html>
<html>
	<head>
		<title>University of Northampton - Group Project</title>
		<link rel="stylesheet" href="uon.css" />
	</head>

	<body>
		<header>
			<img src="logo.jpg" alt="logo" />
			<ul>
				<li>Year 1
					<ul>
						<li><a href="csy1014.html">CSY1014 Computer Systems</a></li>
						<li><a href="csy1017.html">CSY1017 Computer Communications</a></li>
						<li><a href="csy1018.html">CSY1018 Internet Technology</a></li>
						<li><a href="csy1019.html">CSY1019 Software Engineering 1</a></li>
					</ul>
				</li>
				<li>Year 2
					<ul>
						<li><a href="csy2001.html">CSY2001 Computer Networks</a></li>
						<li><a href="csy2002.html">CSY2002 Operating Systems</a></li>
						<li><a href="csy2006.html">CSY2006 Software Engineering 2</a></li>
						<li><a href="csy2027.html">CSY2027 Group Project</a></li>
					</ul>
				</li>
				<li>Year 3

					<ul>
						<li><a href="csy3010.html">CSY3010 Media Technology</a></li>
						<li><a href="csy3013.html">CSY3013 Software Engineering 3</a></li>
						<li><a href="csy3015.html">CSY3015 Real Time and and Embedded Systems</a></li>
						<li><a href="csy4010.html">CSY4010 Computing dissertation</a></li>
					</ul>
				</li>
			</ul>
		</header>
		<section></section>
		<main>
			<h1>CSY2027 Group Project</h1>

<p>The Group Project integrates and draws together the various technical and applied aspects of the programme gained during study at level 1. The module is designed specifically to develop creative design, teamwork and presentation skills within the context of a substantial computing team project. </p>

<p>
The module is designed to develop higher order intellectual skills (problem solving) and appropriate personal qualities including team working. Each group will develop and document effective, robust and high quality computing systems to a professional standard in response to a supplied specification of requirements. Each student's contribution to the team effort will be the subject of peer assessment moderation.</p>
		</main>

		<aside>

			<ul>

				<li>Year 2
					<ul>
						<li><a href="csy2001.html">CSY2001 Computer Networks</a></li>
						<li><a href="csy2002.html">CSY2002 Operating Systems</a></li>
						<li><a href="csy2006.html">CSY2006 Software Engineering 2</a></li>
						<li><a href="csy2027.html">CSY2027 Group Project</a></li>
					</ul>
				</li>

			</ul>

		</aside>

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
				<li><a href="edit_courses.php">Edit Courses</a></li>
        	</ul>
    		<?php endif; ?>
		</footer>

	</body>

</html>
