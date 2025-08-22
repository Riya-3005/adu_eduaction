<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eduAuthorities</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
		footer{
			margin-left: 0;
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
    <center><form>
        <img src="css//images//1.png"><br><br><br>
        <input type="text" name="uname" placeholder="Enter Your User Name"><br><br>
        <input type="password" name="pass" placeholder="Enter Your New Password"><br><br>
        <input type="password" name="pass" placeholder="Conform Your New Password"><br><br>
        <input type="submit" value="Change Password" name="save"><br><br>
    </form>
    <footer><b><?php include_once('admin_panel/footer.php');?></b></footer></center>
</body>
</html>