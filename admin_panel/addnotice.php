<?php
    include "C://xampp//htdocs//sem_1//config//conn.php";
    session_start();
    if(!isset($_SESSION['uname'])) {
        header("Location: login.php");
        exit();
    }

    $error_message = '';
    $success_message = '';
    if (isset($_POST['submit'])) {
        $notice_title = mysqli_real_escape_string($con, $_POST['notice_title']);
        $notice_for = mysqli_real_escape_string($con, $_POST['notice_for']);
        $notice_message = mysqli_real_escape_string($con, $_POST['notice_message']);
        if (empty($notice_title) || empty($notice_for) || empty($notice_message)) {
            $error_message = "All fields are required.";
        } else {
            $query = "INSERT INTO notice (notice_title, notice_for, notice_message) VALUES ('$notice_title', '$notice_for', '$notice_message')";
            if (mysqli_query($con, $query)) {
                $success_message = "Notice added successfully!";
            } else {
                $error_message = "Error adding notice: " . mysqli_error($con);
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eduAuthorities - Add Notice</title>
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
            padding: 20px;
            border-radius: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            font-size: 18px;
            margin-bottom: 5px;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px;
            font-size: 16px;
        }
        .form-group textarea {
            resize: none;
        }
        .submit-btn {
            background-color: green;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            font-size: 18px;
            border-radius: 5px;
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
        <h2>Add Notice</h2>
        <?php if ($error_message): ?>
            <div class="message" style="color: red;"><?php echo $error_message; ?></div>
        <?php endif; ?>
        <?php if ($success_message): ?>
            <div class="success" style="color: green;"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="form-group">
                <label for="notice_title">Notice Title</label>
                <input type="text" id="notice_title" name="notice_title" required>
            </div>
            <div class="form-group">
                <label for="notice_for">Notice For</label>
                <input type="text" id="notice_for" name="notice_for" required>
            </div>
            <div class="form-group">
                <label for="notice_message">Notice Message</label>
                <textarea id="notice_message" name="notice_message" rows="6" required></textarea>
            </div>
            <button type="submit" name="submit" class="submit-btn">Add Notice</button>
        </form>
    </div>
    <footer>
        <center><b><?php include_once('footer.php'); ?></b></center>
    </footer>
</body>
</html>