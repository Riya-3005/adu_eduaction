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
            <a href="dashboard.php" class="active">
                <span class="icon"><i class="fas fa-desktop"></i></span>&nbsp;
                <span class="item">Dashboard</span>
                 </a>
		</ul>
		<ul>
			<a href="javascript:void(0);" onclick="toggleClass()">
			<span class="icon"><i class="fas fa-database"></i></span>&nbsp;
			<span class="item">Class</span></a>
			<ul id="class-links" style="display: none;">
				<li type="none"><a href="addclass.php" class="active1">Add Class</a></li>
				<li type="none"><a href="manageclass.php" class="active1">Manage Class</a></li>
			</ul>
		</ul>
		<ul>
			<a href="javascript:void(0);" onclick="toggleStudent()">
			<span class="icon"><i class="fas fa-user-friends"></i></span>&nbsp;
			<span class="item">Student</span></a>
			<ul id="student-links" style="display: none;">
				<li type="none"><a href="addstudent.php" class="active1">Add Student</a></li>
				<li type="none"><a href="managestudent.php" class="active1">Manage Student</a></li>
			</ul>
		</ul>
		<ul>
    		<a href="javascript:void(0);" onclick="toggleNotice()">
        	<span class="icon"><i class="fas fa-bell"></i></span>&nbsp;
        	<span class="item">Notice</span></a>
    		<ul id="notice-links" style="display: none;">
        		<li type="none"><a href="addnotice.php" class="active1">Add Notice</a></li>
        		<li type="none"><a href="managenotice.php" class="active1">Manage Notice</a></li>
    		</ul>
		</ul>
	</div>
</body>
</html>
<script>
    function toggleClass() {
    	var classLinks = document.getElementById('class-links');
    	if (classLinks.style.display === "none" || classLinks.style.display === "") {
    	    classLinks.style.display = "block";  
    	} else {
       		classLinks.style.display = "none";  
    	}
	}
	function toggleStudent() {
    	var studentLinks = document.getElementById('student-links');
    	if (studentLinks.style.display === "none" || studentLinks.style.display === "") {
    	    studentLinks.style.display = "block"; 
    	} else {
    	    studentLinks.style.display = "none";  
    	}
	}
	function toggleNotice() {
    var noticeLinks = document.getElementById('notice-links');
    if (noticeLinks.style.display === "none" || noticeLinks.style.display === "") {
        noticeLinks.style.display = "block";
    } else {
        noticeLinks.style.display = "none";
    }
}
</script>