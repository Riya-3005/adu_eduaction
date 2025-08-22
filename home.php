<?php
    include "config/conn.php";
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eduAuthorities - Home</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: rgb(236, 235, 235);
            margin: 0;
            padding: 0;
        }
        .topnav {
            background-color: #333;
            overflow: hidden;
        }
        .topnav a {
            float: left;
            color: #f2f2f2;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
            font-size: 17px;
        }
        .topnav a:hover {
            background-color: #ddd;
            color: black;
        }
        .topnav a.active {
            background-color: #04AA6D;
            color: white;
        }
        .content {
            padding: 20px;
            text-align: center;
        }
        .content img {
            width: 300px;
            background: whites;
        }
        section {
            margin: 20px 0;
        }
        footer {
            background-color: white;
            width: 100%;
            padding: 10px;
            position: fixed;
            bottom: 0;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
            font-size: 18px;
            text-align: center;
        }
    </style>
</head>
<body class="in">
    <center><img src="css/images/1.png" style="width: 300px;"></center>
        <a href="create.php">Create Account</a>
    <div class="topnav">
        <a class="active" href="home.php">Home</a>
        <a href="#contact">Contact Us</a>
        <a href="#about">About Us</a>
    </div>
    <div class="content">
        <section id="home" style="padding-bottom: 600px;">
            <h2>Welcome to eduAuthorities</h2>
            <p>Your trusted source for educational management and resources. Explore our platform for managing students, classes, and more.<br>“For there is always light. If only we’re brave enough to see it. If only we’re brave enough to be it.” —Amanda Gorman<br>
“You learn something new every day if you pay attention.” —Ray LeBlond<br>
“The greatest danger for most of us is not that our aim is too high and we miss it. It’s that we aim too low and reach it.” —Michelangelo</p>
        </section>
        <section id="contact" style="padding-bottom: 600px;">
            <h2>Contact Us</h2>
            <p>Email: support@eduAuthorities.com</p>
            <p>Phone: (123) 456-7890</p>
            <p>Address: 123 Learning St, Knowledge City, EduLand</p>
        </section>
        <section id="about" style="padding-bottom: 600px;">
            <h2>About Us</h2>
            <p>eduAuthorities is committed to providing educational management solutions that simplify administration for educators and institutions worldwide.</p>
        </section>
    </div>
    <center><footer><b><?php include_once('admin_panel/footer.php'); ?></b></footer></center>
</body>
</html>