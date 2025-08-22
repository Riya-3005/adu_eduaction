<?php
    include "C://xampp//htdocs//sem_1//config//conn.php";
    session_start();
    if(!isset($_SESSION['uname'])) {
        header("Location: login.php");
        exit();
    }
    $success_message = '';
    $error_message = '';
    if (isset($_GET['delete_id'])) {
        $delete_id = $_GET['delete_id'];
        $deleteQuery = "DELETE FROM notice WHERE id = ?";
        $stmt = mysqli_prepare($con, $deleteQuery);
        mysqli_stmt_bind_param($stmt, "i", $delete_id);
        if (mysqli_stmt_execute($stmt)) {
            $success_message = "Notice deleted successfully!";
        } else {
            $error_message = "Error deleting notice: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    }
    $query = "SELECT * FROM notice";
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
    <title>eduAuthorities - Manage Notice</title>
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
        <h2>Manage Notices</h2>
        <?php if ($error_message): ?>
            <div class="message" style="color: red;"><?php echo $error_message; ?></div>
        <?php endif; ?>
        <?php if ($success_message): ?>
            <div class="success" style="color: green;"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Notice Title</th>
                <th>Notice For</th>
                <th>Notice Message</th>
                <th>Date Added</th>
                <th>Action</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['notice_title']; ?></td>
                    <td><?php echo $row['notice_for']; ?></td>
                    <td><?php echo $row['notice_message']; ?></td>
                    <td><?php echo $row['add_date']; ?></td>
                    <td>
                        <a href="?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this notice?');">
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