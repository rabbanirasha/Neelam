<?php
require("dbMainConnection.php");
$connection = database_connection();
session_start();
if(empty($_SESSION)){
    header("Location: login.php");
    die();
}
$check = "SELECT * FROM users WHERE EMAIL = '" . $_SESSION['email'] . "'";
$result = mysqli_query($connection, $check);
if(!empty($result) && mysqli_num_rows($result) > 0){
    $user = mysqli_fetch_assoc($result);
}else{
    header("Location: login.php");
    die();
}
$error = ""; $message = "";
if (isset($_POST['submit'])){
    $pass = $_POST['pass'];
    $cpass = $_POST['cpass'];
    if(!empty($pass) || !empty($cpass)){
        if($pass == $cpass){
            $pass = md5($pass);
        }else{
            $error = "Passwords don't match";
        }
    }else{
        $pass = $user['PASSWORD'];
    }

    if(empty($error)){
        $name = $_POST['name'];
        $contact = $_POST['contact'];
        $address = $_POST['address'];



        $sql = "UPDATE users SET NAME = '" . $name . "', CONTACT = '" . $contact . "', ADDRESS = '" . $address . "', PASSWORD = '" . $pass . "' WHERE EMAIL = '" . $user['EMAIL'] . "'";
        $done = mysqli_query($connection, $sql);
        if (!$done) {
            $error = "Connection error. Please try again";
        } else {
            $_SESSION["name"] = $name;
            $_SESSION["contact"] = $contact;
            $_SESSION["address"] = $address;
            $message = "Information update was successful!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Edit Profile | Neelam</title>
        <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Open+Sans" />
        <link rel="stylesheet" type="text/css" href="assets/style.css" />
        <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>
   
    <body>

        <div class="container signup">
            <div class="body-content" style="margin-top:50px;">
                <div class="heading">EDIT YOUR PROFILE</div>
                <div style="color: red; font-size: 14px;"><?php echo $error; ?></div>
                <div class="form-elements">
                    <form class="data-form" action="" method="post">
                        <input class="form-control" type="text" placeholder="NAME" name="name" value="<?=$_SESSION["name"]?>" required>
						<input class="form-control" type="text" placeholder="ADDRESS" name="address" value="<?=$_SESSION['address']?>" required>
                        <input class="form-control" type="text" placeholder="CONTACT NO." name="contact" value="<?= $_SESSION["contact"]?>" required>

                        Enter new password below if you want to change.
                        <input class="form-control" type="password" placeholder="NEW PASSWORD" name="pass">
                        <input class="form-control" type="password" autocomplete="off" placeholder="CONFIRM NEW PASSWORD" name="cpass">
						
                        <button type="submit" class="submit" value="submit" name="submit">UPDATE</button>
                        <a class="forgot" href="user.php">Back to profile</a>
                    </form>
                </div>
            </div>
            <div class="footer-content">
                &copy; 2018 <a href="index.php">Neelam.xyz</a> - All rights reserved.
            </div>
        </div>
    </body>
</html>