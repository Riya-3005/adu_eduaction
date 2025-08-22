<?php
	include "C://xampp//htdocs//sem_1//config//conn.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <nav>
        &nbsp;&nbsp;
        <img src="css/images/1.png" style="width: 300px;">&nbsp;&nbsp;&nbsp;
        <?php echo $_SESSION['uname']." Welcome to Edu Authorities !"; ?>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        &nbsp;&nbsp;&nbsp;
        <img src="css/images/2.png" style="width: 50px; margin-top: 8px; cursor: pointer;" onclick="toggelmenu()">
        <div class="sub-menu-wrap" id="submenu">
            <div class="sub-menu">
                <div class="user-info">
                    <img src="css/images/2.png">
                    <?php echo $_SESSION['uname']; ?>
                </div>
                <hr>
                <a href="myprofile.php" class="sub-menu-list">
                    <img src="css/images/feeling.png">
                    <p>My Profile</p><span>></span>
                </a>
                <a href="admin_panel/logout.php" class="sub-menu-list">
                    <img src="css/images/logout.png">
                    <p>Logout</p><span>></span>
                </a>
            </div>
        </div>
    </nav>
</body>
</html>
<script>
    let submenu = document.getElementById("submenu");
    function toggelmenu(){
        submenu.classList.toggle("open-menu");
    }
</script>
<style>
    .sub-menu-wrap{
        position: absolute;
        margin-left: 95%;
        right: 3%;  
        width: 400px;
        max-height: 0px;
        overflow: hidden;
        transition: max-height 0.5s;
        z-index: 1000; 
    }
    .sub-menu-wrap.open-menu{
        max-height: 400px;
    }
    .sub-menu{
        background: #fff;
        padding: 20px;
        margin: 10px;
        z-index: 1001; 
    }
    .user-info{
        display: flex;
        align-items: center;
    }
    .user-info img{
        width: 40px;
        margin: 10px;
    }
    .sub-menu hr{
        border: 0;
        height: 1px;
        width: 100%;
        background: #ccc;
        margin: 15px 0 10px;
    }
    .sub-menu-list{
        display: flex;
        align-items: center;
        text-decoration: none;
        margin: 12px 0;
        color: black;
    }
    .sub-menu-list p{
        width: 100%;
    }
    .sub-menu-list img{
        width: 40px;
        margin: 10px;
    }
    .sub-menu-list span{
        font-size: 22px;
        transition: transform 0.5s;
    }
    .sub-menu-list:hover span{
        transform: translatex(5px);
        color: chartreuse;
    }
    .sub-menu-list:hover p{
        font-weight: 1000;
        color: chartreuse;
    }
    .main {
        position: fixed; 
        z-index: 1; 
        background-color: white;
        left: 390px;
        overflow-x: hidden;
        padding: 20px;
        border-radius: 20px;
    }
</style>