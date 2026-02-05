<?php
@ob_start();
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Login | Neelam</title>
        <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Open+Sans" />
        <link rel="stylesheet" type="text/css" href="assets/style.css" />
        <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>
   
    <body>
        <?php
            if(!empty($_SESSION)){
                header("Location: index.php");
                die();
            }
            require("dbMainConnection.php");
            $connection = database_connection();
            $error = "";
            if (!empty($_POST['submit'])) { 

                $email = $_POST['email'];
                $password = $_POST['password'];
                $password = md5($password);            
                $check = "SELECT * FROM users WHERE EMAIL = '" . $email . "' AND PASSWORD = '" . $password . "'";
                $result = mysqli_query($connection, $check);
                
                if (!empty($result) && mysqli_num_rows($result) > 0){
                    $user = mysqli_fetch_assoc($result);
                    $_SESSION["name"] = $user['NAME'];
                    $_SESSION["email"] = $user['EMAIL'];
                    $_SESSION["contact"] = $user['CONTACT'];
                    $_SESSION["address"] = $user['ADDRESS'];
                    header("Location: index.php");
                }else $error = "The email or password that you've entered is incorrect.";
            }?>
            <div class="container login">
                <div class="logo">
    				<a href="index.php">
    					<object data="assets/logo.svg" type="image/svg+xml">
    						<span>Your browser doesn't support SVG images</span>
    					</object>
    				</a>
    			</div>
                
                <div class="body-content">
                    <div class="heading" style="text-align:center">Sign In</div>
                    <div style="color: red; font-size: 14px;"><?php echo $error; ?></div>
                    <div class="form-elements">
                        <form class="data-form" action="" method="post">
                            <input class="form-control" type="email" placeholder="EMAIL" name="email" required>
                            <input class="form-control" type="password" placeholder="PASSWORD" name="password" required>
                            <button class="submit" type="submit" value="submit" name="submit" placeholder="SUBMIT">LOGIN</button>
                            <a class="forgot" href="#">FORGOT PASSWORD?</a>
                        </form>
                    </div>
                    <div class="create-account">
                        <div class="direction">DON'T HAVE AN ACCOUNT YET?</div>
                        <a class="signup-login" href="signup.php">SIGN UP</a>
                    </div>
                </div>
                <div class="footer-content">
                    &copy; 2018 <a href="index.php">Neelam.xyz</a> - All rights reserved.
                </div>
            </div>
    </body>
</html>