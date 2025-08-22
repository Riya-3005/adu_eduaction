<?php
    include "C://xampp//htdocs//sem_1//config//conn.php";
    session_start();
    if (!isset($_SESSION['uname'])) {
        header("Location: login.php");
        exit();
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
    </style>
</head>
<body>
    <header>
        <?php include_once('header.php'); ?>
    </header><br/><br/><br/><br/><br/><br/>
    <nav>
        <?php include_once('sidebarfors.php'); ?>
    </nav>
    <div class="main">
        <h2>Manage Notices</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Notice Title</th>
                <th>Notice For</th>
                <th>Notice Message</th>
                <th>Date Added</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['notice_title']; ?></td>
                    <td><?php echo $row['notice_for']; ?></td>
                    <td><?php echo $row['notice_message']; ?></td>
                    <td><?php echo $row['add_date']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
    <footer>
        <center><b><?php include_once('admin_panel/footer.php'); ?></b></center>
    </footer>
</body>
</html>