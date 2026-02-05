<?php
@ob_start();
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Signup | Neelam</title>
        <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Open+Sans" />
        <link rel="stylesheet" type="text/css" href="assets/style.css" />
        <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>
   
    <body>
    <?php
        if(!empty($_SESSION)){
            header("Location: login.php");
            die();
        }
        require("dbMainConnection.php");
        $error = "";

        if (isset($_POST['submit'])){
            $connection = database_connection();
            $result = mysqli_query($connection, "SELECT * FROM users WHERE EMAIL = '" . $_POST['email'] . "'");
            if(!empty($result) && mysqli_num_rows($result) > 0) $error = "This Email is already in use.";
            else{
                $pass = $_POST['pass'];
                $cpass = $_POST['cpass'];
                
                if($pass == $cpass){
                    $name = $_POST['name'];            
                    $email = $_POST['email'];
                    $contact = $_POST['contact'];
                    $address = $_POST['address'];
                    $pass = md5($pass);            
                    $sql = "INSERT INTO users (NAME, CONTACT, ADDRESS, EMAIL, PASSWORD) values('$name', '$contact', '$address', '$email', '$pass')";
                    

                    $done = mysqli_query($connection , $sql);
                    if (!$done) {
                        $error = "Connection error. Please try again";
                    } else {
                        $_SESSION["name"] = $name;
                        $_SESSION["email"] = $email;
                        $_SESSION["contact"] = $contact;
                        $_SESSION["address"] = $address;                    
                        header("Location: index.php");
                     }
                }
                else{
                    $error = "Password did not match. Please try again.";
                }
            }

        }
        ?>
            <div class="container signup">
                <div class="body-content" style="margin-top:50px;">
                    <div class="heading">CREATE YOUR NEELAM ACCOUNT</div>
                    <div style="color: red; font-size: 14px;"><?php echo $error; ?></div>
                    <div class="form-elements">
                        <form class="data-form" action="signup.php" method="post">
                            <input class="form-control" type="text"  placeholder="FULL NAME" name="name" required>
                            <input class="form-control" type="text"  placeholder="CONTACT NO." name="contact" required>
                            <input class="form-control" type="text"  placeholder="ADDRESS" name="address" required>
                            <input class="form-control" type="email"  placeholder="EMAIL" name="email" required>
                            <input class="form-control" type="password"  placeholder="PASSWORD" name="pass" required>
                            <input class="form-control" type="password"  placeholder="CONFIRM PASSWORD" name="cpass" required>
    						
                            <button type="submit" class="submit" name="submit" value="submit">REGISTER</button>
                            <a class="forgot" href="login.php">LOGIN INSTEAD</a>
                        </form>
                    </div>
                </div>
                <div class="footer-content">
                    &copy; 2018 <a href="index.php">Neelam.xyz</a> - All rights reserved.
                </div>
            </div>
    </body>
</html>