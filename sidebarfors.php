<?php
	include "C://xampp//htdocs//sem_1//config//conn.php";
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
		.sidenav{
 			height: 500px; 
  			width: 300px; 
			position: fixed; 
  			z-index: 1; 
  			background-color: white;
			left: 30px;
  			overflow-x: hidden;
			padding: 20px;
			border-radius: 20px;
		}
		.sidenav a {
  			padding: 6px 8px 6px 16px;
  			text-decoration: none;
  			font-size: 25px;
  			color: #818181;
  			display: block;
		}
		.sidenav a:hover {
  			color: chartreuse;
		}
	</style>
</head>
<body>
	<div class="sidenav">
  		<ul>
            <a href="showclass.php" class="active">
                <span class="icon"><i class="fas fa-database"></i></span>&nbsp;
                <span class="item">class</span>
                 </a>
		</ul>
		<ul>
            <a href="shownotice.php" class="active">
                <span class="icon"><i class="fas fa-bell"></i></span>&nbsp;
                <span class="item">Notice</span>
                 </a>
		</ul>
	</div>
</body>
</html>