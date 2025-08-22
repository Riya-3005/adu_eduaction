<?php
include "C://xampp//htdocs//sem_1//config//conn.php";
session_start();
if (!isset($_SESSION['uname'])) {
	header("Location:login.php");
	exit();
}

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$sname = $_POST['sname'];
	$class = $_POST['class'];
	$uname = $_POST['uname'];
	$pass = $_POST['pass'];
	$classCheckQuery = "SELECT * FROM class WHERE class_name = ?";
	$classStmt = mysqli_prepare($con, $classCheckQuery);
	mysqli_stmt_bind_param($classStmt, "s", $class);
	mysqli_stmt_execute($classStmt);
	$classResult = mysqli_stmt_get_result($classStmt);
	if (mysqli_num_rows($classResult) == 0) {
		$error_message = "Error: Class '$class' does not exist in the class table.";
	} else {
		$checkQuery = "SELECT * FROM student WHERE uname = ?";
		$stmt = mysqli_prepare($con, $checkQuery);
		mysqli_stmt_bind_param($stmt, "s", $uname);
		mysqli_stmt_execute($stmt);
		$result = mysqli_stmt_get_result($stmt);
		if (mysqli_num_rows($result) > 0) {
			$error_message = "Student with this username already exists!";
		} else {
			$insertStudent = "INSERT INTO student (sname, class, uname, pass) VALUES (?, ?, ?, ?)";
			$stmt = mysqli_prepare($con, $insertStudent);
			mysqli_stmt_bind_param($stmt, "ssss", $sname, $class, $uname, $pass);
			if (mysqli_stmt_execute($stmt)) {
				$insertUser = "INSERT INTO users (names, uname, pass, cat) VALUES (?, ?, ?, 'user')";
				$stmt = mysqli_prepare($con, $insertUser);
				mysqli_stmt_bind_param($stmt, "sss", $sname, $uname, $pass);
				if (mysqli_stmt_execute($stmt)) {
					$success_message = "Student added successfully!";
				} else {
					$error_message = "Error adding student to users: " . mysqli_stmt_error($stmt);
				}
			} else {
				$error_message = "Error adding student: " . mysqli_stmt_error($stmt);
			}
		}
		mysqli_stmt_close($stmt);
	}
	mysqli_stmt_close($classStmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>eduAuthorities - Add Student</title>
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">
	<style>
		body {
			background-color: rgb(236, 235, 235);
		}
		header, footer {
			font-family: Verdana, Geneva, Tahoma, sans-serif;
    		font-size: 18px;
			position: absolute;
		}
		footer {
			background-color: white;
			width: 99.40%;
			position: absolute;
			bottom: 7px;
		}
		.main {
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
		<h2>Add Student</h2>
		<?php if (isset($error_message)): ?>
			<div style="color: red;"><?php echo $error_message; ?></div>
		<?php endif; ?>
		<?php if (isset($success_message)): ?>
			<div style="color: green;"><?php echo $success_message; ?></div>
		<?php endif; ?>
		<form action="addstudent.php" method="POST">
			<label for="sname">Student Name:</label><br>
			<input type="text" id="sname" name="sname" required><br><br>

			<label for="class">Class:</label><br>
			<input type="text" id="class" name="class" required><br><br>

			<label for="uname">Username:</label><br>
			<input type="text" id="uname" name="uname" required><br><br>

			<label for="pass">Password:</label><br>
			<input type="password" id="pass" name="pass" required><br><br>

			<input type="submit" value="Add Student">
		</form>
	</div>
	<footer>
	<center><b><?php include_once('footer.php'); ?></b></center>
	</footer>
</body>
</html>