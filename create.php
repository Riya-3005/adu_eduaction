<?php
    include "config/conn.php";
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eduAuthorities - Create Account</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        footer {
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
    <center>
        <form method="POST" action="create.php">
            <img src="css/images/1.png"><br><br><br><br>
            <input type="text" name="name" placeholder="Enter Your Full Name" required><br><br>
            <input type="text" name="uname" placeholder="Choose a Username" required><br><br>
            <input type="password" name="pass" placeholder="Choose a Password" required><br><br>
            <input type="submit" value="Create Account" name="register"><br><br>
            <a href="login.php">Log in</a>
        </form>
        <footer><b><?php include_once('admin_panel/footer.php'); ?></b></footer>
    </center>
</body>
</html>
<?php
    if (isset($_POST['register'])) {
        $name = $_POST['name'];
        $uname = $_POST['uname'];
        $pass = $_POST['pass'];
        $cat = "user";
        if ($name != "" && $uname != "" && $pass != "") {
            // Check if the username already exists
            $checkQuery = "SELECT * FROM users WHERE uname = ?";
            $stmt = mysqli_prepare($con, $checkQuery);
            mysqli_stmt_bind_param($stmt, "s", $uname);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            if (mysqli_num_rows($result) > 0) {
                echo "<script>alert('Username already exists. Please choose a different username.');</script>";
            } else {
                // Insert new user into database
                $insertQuery = "INSERT INTO users (names, uname, pass, cat) VALUES (?, ?, ?, ?)";
                $stmt = mysqli_prepare($con, $insertQuery);
                mysqli_stmt_bind_param($stmt, "ssss", $name, $uname, $pass, $cat);

                if (mysqli_stmt_execute($stmt)) {
                    echo "<script>alert('Account created successfully!');</script>";
                    header("Location: login.php");
                    exit();
                } else {
                    echo "<script>alert('Error creating account. Please try again.');</script>";
                }
            }
            mysqli_stmt_close($stmt);
        } else {
            echo "<script>alert('All fields are required.');</script>";
        }
    }
?>