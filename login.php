<?php
	include "config/conn.php";
	session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eduAuthorities</title>
    <link rel="stylesheet" href="css/style.css">
	<style>
		footer{
			background-color: white;
			width: 99.40%;
			position: absolute;
			bottom: 7px;
			font-family: Verdana, Geneva, Tahoma, sans-serif;
    		font-size: 18px;
		}
	</style>
</head>
<body class="in">
    <center><form method="POST" action="login.php">
        <img src="css//images//1.png"><br><br><br><br>
        <input type="text" name="uname" placeholder="Enter Your User Name"><br><br>
        <input type="password" name="pass" placeholder="Enter Your Password"><br><br>
        <input type="submit" value="Log in" name="check"><br><br>
        <a href="fpass.php">Forgot Password</a>
    </form>
	<footer><b><?php include_once('admin_panel/footer.php');?></b></footer></center>
</body>
</html>
<?php
	if (isset($_POST['check'])) 
	{
		$uname = $_POST['uname'];
		$pass = $_POST['pass'];
		
		echo $uname;
		echo $pass;

		if($uname!="" && $pass!="")
		{
			$query = "SELECT uname,pass,cat FROM users WHERE uname='$uname'";
			$result = mysqli_query($con, $query);
	
			if ($result && mysqli_num_rows($result) > 0) 
			{
				$row = mysqli_fetch_assoc($result);
				
				if ($pass === $row['pass']) 
				{
					session_start();
					$_SESSION['uname'] = $uname;
					if ($row['cat'] === 'user') 
					{
						header("Location: showclass.php");
						exit();
					} 
					if ($row['cat'] === 'admin')  
					{
						header("Location: admin_panel/dashboard.php");
						exit();
					}
					exit();
				} 
				else 
				{
					echo "<script>alert('Invalid username or password.');</script>";
				}
			} 
			else 
			{
				echo "<script>alert('Sorry username is required.');</script>";
			}
		}
		else
		{
			echo "<script>alert('Sorry username is required.');</script>";
		}	
	}
?>