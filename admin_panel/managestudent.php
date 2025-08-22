<?php
	include "C://xampp//htdocs//sem_1//config//conn.php";
	session_start();
	if (!isset($_SESSION['uname'])) {
		header("Location: login.php");
		exit();
	}
	$success_message = '';
	$error_message = '';
	if (isset($_GET['delete_id'])) {
		$delete_id = $_GET['delete_id'];
		mysqli_begin_transaction($con);
		try {
			$fetchUnameQuery = "SELECT uname FROM student WHERE id = ?";
			$stmt = mysqli_prepare($con, $fetchUnameQuery);
			mysqli_stmt_bind_param($stmt, "i", $delete_id);
			mysqli_stmt_execute($stmt);
			$result = mysqli_stmt_get_result($stmt);
			$row = mysqli_fetch_assoc($result);
			$uname = $row['uname'];
			if (!$uname) {
				throw new Exception('Student not found.');
			}
			$deleteUserQuery = "DELETE FROM users WHERE uname = ?";
			$stmt = mysqli_prepare($con, $deleteUserQuery);
			mysqli_stmt_bind_param($stmt, "s", $uname);
			if (!mysqli_stmt_execute($stmt)) {
				throw new Exception('Error deleting user: ' . mysqli_stmt_error($stmt));
			}
			$deleteStudentQuery = "DELETE FROM student WHERE id = ?";
			$stmt = mysqli_prepare($con, $deleteStudentQuery);
			mysqli_stmt_bind_param($stmt, "i", $delete_id);
			if (!mysqli_stmt_execute($stmt)) {
				throw new Exception('Error deleting student: ' . mysqli_stmt_error($stmt));
			}
			mysqli_commit($con);
			$success_message = "Student and corresponding user deleted successfully!";
		} catch (Exception $e) {
			mysqli_rollback($con);
			$error_message = $e->getMessage();
		}
		mysqli_stmt_close($stmt);
	}
	$query = "SELECT * FROM student";
	$result = mysqli_query($con, $query);
	if (!$result) {
		die("Query failed: " . mysqli_error($con));
	}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>eduAuthorities - Manage Students</title>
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
		table {
			width: 100%;
			border-collapse: collapse;
		}
		th, td {
			border: 1px solid #ddd;
			padding: 8px;
			text-align: left;
		}
		th {
			background-color: #f2f2f2;
		}
		.delete-icon {
			color: red;
			cursor: pointer;
		}
		.delete-icon:hover {
			color: darkred;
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
		<h2>Manage Students</h2>
		<?php if ($error_message): ?>
			<div class="message" style="color: red;"><?php echo $error_message; ?></div>
		<?php endif; ?>
		<?php if ($success_message): ?>
			<div class="success" style="color: green;"><?php echo $success_message; ?></div>
		<?php endif; ?>
		<table>
			<tr>
				<th>ID</th>
				<th>Student Name</th>
				<th>Class</th>
				<th>Username</th>
				<th>Action</th>
			</tr>
			<?php while ($row = mysqli_fetch_assoc($result)): ?>
				<tr>
					<td><?php echo $row['id']; ?></td>
					<td><?php echo $row['sname']; ?></td>
					<td><?php echo $row['class']; ?></td>
					<td><?php echo $row['uname']; ?></td>
					<td>
						<a href="?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this student?');">
							<i class="fas fa-trash delete-icon"></i>
						</a>
					</td>
				</tr>
			<?php endwhile; ?>
		</table>
	</div>
	<footer>
		<center><b><?php include_once('footer.php'); ?></b></center>
	</footer>
</body>
</html>