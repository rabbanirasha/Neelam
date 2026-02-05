<?php
@ob_start();
session_start();
if(empty($_SESSION)){
    header("Location: login.php");
    die();
}
require("dbMainConnection.php");
$connection = database_connection();
$result = mysqli_query($connection, "SELECT * FROM users WHERE EMAIL = '" . $_SESSION['email'] . "'");
if(!empty($_POST['bid'])){
    $item = mysqli_query($connection, "SELECT * FROM items WHERE PID = '" . $_POST['pid'] . "'");
}

if(!empty($result) && mysqli_num_rows($result) > 0 && !empty($item) && mysqli_num_rows($item) > 0){
    $user = mysqli_fetch_assoc($result);
    $cart_number = empty($user['CART_1'])? 'CART_1' : (empty($user['CART_2'])? 'CART_2' : (empty($user['CART_3'])? 'CART_3' : 'CART_4'));
    $update_user = mysqli_query($connection, "UPDATE users SET " . $cart_number . " = '" . $_POST['pid'] . "' WHERE CID = '" . $user['CID'] . "'");
    $update_item = mysqli_query($connection, "UPDATE items SET ADDER = '" . $user['CID'] . "', PRICE = '" . $_POST['new_price'] . "'");
    header("Location: viewitem.php");
}


?>
