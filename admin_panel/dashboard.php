<?php
	include "C://xampp//htdocs//sem_1//config//conn.php";
	session_start();
	if (!isset($_SESSION['uname'])) {
		header("Location: login.php");
		exit();
	}
	$classQuery = "SELECT COUNT(*) as total_classes FROM class";
	$classResult = mysqli_query($con, $classQuery);
	$classData = mysqli_fetch_assoc($classResult);
	$total_classes = $classData['total_classes'];
	$studentQuery = "SELECT COUNT(*) as total_students FROM student";
	$studentResult = mysqli_query($con, $studentQuery);
	$studentData = mysqli_fetch_assoc($studentResult);
	$total_students = $studentData['total_students'];
	$noticeQuery = "SELECT COUNT(*) as total_notices FROM notice";
	$noticeResult = mysqli_query($con, $noticeQuery);
	$noticeData = mysqli_fetch_assoc($noticeResult);
	$total_notices = $noticeData['total_notices'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>eduAuthorities Dashboard</title>
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">
	<style>
		body{
			background-color: rgb(236, 235, 235);
		}
		header, footer{
			font-family: Verdana, Geneva, Tahoma, sans-serif;
			font-size: 18px;
			position: absolute;
		}
		footer{
			background-color: white;
			width: 99.40%;
			position: absolute;
			bottom: 7px;
		}
		.main{
			height: auto; 
			width: 1070px; 
			position: fixed; 
			z-index: 1; 
			background-color: white;
			left: 390px;
			overflow-x: hidden;
			padding: 20px;
			border-radius: 20px;
		}
		.dashboard-card {
			width: 30%;
			display: inline-block;
			background-color: #f9f9f9;
			border: 1px solid #ddd;
			border-radius: 10px;
			padding: 20px;
			margin: 10px;
			text-align: center;
			font-family: Arial, sans-serif;
		}
		.dashboard-card a {
			text-decoration: none;
			color: #333;
			font-weight: bold;
		}
	</style>
</head>
<body>
	<header>
		<?php include_once('header.php'); ?>
	</header><br/><br/><br/><br/><br/><br/>
	<nav>
		<?php include_once('sidebar.php'); ?>
	</nav>
	<div class="main">
		<h2>Dashboard</h2>

		<div class="dashboard-card">
			<h3>Total Classes</h3>
			<p><?php echo $total_classes; ?></p>
			<a href="manageclass.php">View Classes</a>
		</div>

		<div class="dashboard-card">
			<h3>Total Students</h3>
			<p><?php echo $total_students; ?></p>
			<a href="managestudents.php">View Students</a>
		</div>

		<div class="dashboard-card">
			<h3>Total Notices</h3>
			<p><?php echo $total_notices; ?></p>
			<a href="managenotice.php">View Notices</a>
		</div>

	</div>
	<footer>
		<center><b><?php include_once('footer.php'); ?></b></center>
	</footer>
</body>
</html>