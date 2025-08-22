<?php
    include "C://xampp//htdocs//sem_1//config//conn.php";
    session_start();
    if(!isset($_SESSION['uname'])) {
        header("Location: login.php");
        exit();
    }
    $username = $_SESSION['uname'];
    $query = "SELECT names, uname, pass FROM users WHERE uname='$username'";
    $result = mysqli_query($con, $query);
    if($result) {
        $user = mysqli_fetch_assoc($result);
    } else {
        echo "Error fetching user data!";
    }
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = mysqli_real_escape_string($con, $_POST['name']);
        $uname = mysqli_real_escape_string($con, $_POST['uname']);
        $pass = mysqli_real_escape_string($con, $_POST['pass']);
        $updateQuery = "UPDATE users SET names='$name', uname='$uname', pass='$pass' WHERE uname='$username'";
        if(mysqli_query($con, $updateQuery)) {
            echo "Profile updated successfully!";
            $_SESSION['uname'] = $uname;
        } else {
            echo "Error updating profile!";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <?php include_once('header.php'); ?>
    </header>
    <div class="profile-container">
        <h2>My Profile</h2>
        <form method="POST" action="">
            <label for="name">Name:</label><br>
            <input type="text" id="name" name="name" value="<?php echo $user['names']; ?>" required><br><br>
            <label for="uname">Username:</label><br>
            <input type="text" id="uname" name="uname" value="<?php echo $user['uname']; ?>" required><br><br>
            <label for="pass">Password:</label><br>
            <input type="password" id="pass" name="pass" value="<?php echo $user['pass']; ?>" required><br><br>
            <input type="submit" value="Update Profile">
        </form>
    </div>
    <center><footer>
        <?php include_once('admin_panel/footer.php'); ?>
    </footer></center>
</body>
</html>
<style>
    .profile-container {
        width: 50%;
        margin: 50px auto;
        background-color: #f9f9f9;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
    }
    h2 {
        text-align: center;
        font-family: Arial, sans-serif;
    }
    form {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    label, input {
        font-size: 18px;
        margin-bottom: 10px;
    }
    input[type="text"], input[type="password"] {
        width: 80%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    input[type="submit"] {
        width: 50%;
        padding: 10px;
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin-top: 20px;
    }
    input[type="submit"]:hover {
        background-color: #45a049;
    }
    footer{
            background-color: white;
            width: 99.40%;
            position: absolute;
            bottom: 7px;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
            font-size: 18px;
    }
</style>