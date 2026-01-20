<?php
session_start();
require 'db_connect.php';
?>

<!doctype html>
<html>
	<head>
		<title>University of Northampton - Dissertation</title>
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
			<h1>CSY4010 Dissertation</h1>

<p>The final year computing project double module provides the opportunity for the student to undertake the research and self-management of a Computing related problem that permits the integration of the main areas of study in the student’s study programme. The module also permits the development of higher order intellectual skills, a professional approach and appropriate personal qualities that are required for independent working in a research or development environment. It is considered important that the project should not merely be a direct application of existing knowledge but that it should also encompass, at least in part, the need to acquire and apply development techniques hitherto unknown to the student.</p>

<p>An essential outcome for this module is that the student project deliverable includes the design and development of a system, a software application or a novel functional approach that relates to the main areas of student study, and that can be used, applied or demonstrated in some way. Students enrolled on the BSc Business Computing may engage on a research centred project resulting in a report of analysis of an appropriate topic. </p>
		</main>

		<aside>

			<ul>
				<li>Year 3

					<ul>
						<li><a href="csy3010.html">CSY3010 Media Technology</a></li>
						<li><a href="csy3013.html">CSY3013 Software Engineering 3</a></li>
						<li><a href="csy3015.html">CSY3015 Real Time and and Embedded Systems</a></li>
						<li><a href="csy4010.html">CSY4010 Computing dissertation</a></li>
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
