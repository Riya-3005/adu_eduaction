<?php
	include "C://xampp//htdocs//sem_1//config//conn.php";
	session_start();
	if(!isset($_SESSION['uname']))
		header("Location:login.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>eduAuthorities</title>
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">
	<style>
		body{
			background-color: rgb(236, 235, 235);
		}
		header,footer{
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
 			height: 500px; 
  			width: 1070px; 
			position: fixed; 
  			z-index: 1; 
  			background-color: white;
			left: 390px;
  			overflow-x: hidden;
			padding: 20px;
			border-radius: 20px;
		}
		form {
            margin: 20px;
        }
        input[type="text"] {
            padding: 10px;
            width: 300px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            padding: 10px 15px;
            background-color: chartreuse;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: lightgreen;
        }
        .message {
            color: red; /* Error message color */
            margin: 10px 0;
        }
        .success {
            color: green; /* Success message color */
            margin: 10px 0;
        }
	</style>
</head>
<body>
	<header>
	<?php include_once('header.php');?>
	</header><br/><br/><br/><br/><br/><br/>
	<nav>
	<?php include_once('sidebar.php');?>
	</nav>
	<div class="main">
	<h2>Add Class</h2>
        <?php if (isset($error_message)): ?>
            <div class="message"><?php echo $error_message; ?></div>
        <?php endif; ?>
        <?php if (isset($success_message)): ?>
            <div class="success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <label for="class_name">Class Name:</label><br>
            <input type="text" id="class_name" name="class_name" required><br>
            <label for="price">Price:</label><br>
            <input type="text" id="price" name="price" required><br>
            <input type="submit" value="Add Class">
        </form>
	</div>
	<footer>
	<center><b><?php include_once('footer.php');?></b></center>
	</footer>
</body>
</html>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $class_name = $_POST['class_name'];
    $price = $_POST['price']; 
    $checkQuery = "SELECT * FROM class WHERE class_name = ?";
$stmt = mysqli_prepare($con, $checkQuery);
mysqli_stmt_bind_param($stmt, "s", $class_name);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    $error_message = "Error: Class '$class_name' already exists!";
} else {
    $insertQuery = "INSERT INTO class (class_name, price) VALUES (?, ?)";
    $insertStmt = mysqli_prepare($con, $insertQuery);
    mysqli_stmt_bind_param($insertStmt, "sd", $class_name, $price);
    
    if (mysqli_stmt_execute($insertStmt)) {
        $success_message = "New class added successfully!";
    } else {
        $error_message = "Error: " . mysqli_stmt_error($insertStmt);
    }
    mysqli_stmt_close($insertStmt);
}}
mysqli_close($con);
?>