<?php 
    session_start();
    require("dbMainConnection.php");
    if(empty($_SESSION)){
        header("Location: login.php");
        die();
    }
    $name = $_SESSION['name'];
                $connection = database_connection();
                $check = "SELECT * FROM users WHERE name = '" . $name . "'";
                $result = mysqli_query($connection, $check);                
                if (!empty($result) && mysqli_num_rows($result) > 0){
                    $item = mysqli_fetch_assoc($result);
                    $cid = $item['CID'];
                }
    $message = "";

        if (!empty($_POST['submit'])){
            if(isset($_FILES['image']['tmp_name'])){
                $image_ext = explode(".", $_FILES["image"]["name"]);
                $image = round(microtime(true)) . '.' . end($image_ext);
                move_uploaded_file($_FILES["image"]["tmp_name"], "assets/items/" . $image);
                
                $item = $_POST['item'];
                $category = $_POST['category'];
                $description = $_POST['description'];
                $price = $_POST['price'];            
                $quantity = $_POST['quantity'];

                $sql = "INSERT INTO items (ITEM, CATEGORY, DESCRIPTION, PRICE, IMAGE, QUANTITY, CID) values('$item', '$category', '$description', '$price', '$image', '$quantity', '$cid')";
                $neelam = database_connection();
                $done = mysqli_query($neelam , $sql);
                if (!$done) {
                    $message = "Connection error. Please try again";
                }else{
                    $message = "Item was added successfully!";
                }
            }
        }
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Add Item | Neelam</title>
        <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Open+Sans" />
        <link rel="stylesheet" type="text/css" href="assets/style.css" />
        <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>
   
    <body>
        <div class="container" style="height: auto;">
            <div class="body-content" style="margin-top:50px; margin-bottom: 50px;">
                <div class="heading">ADD ITEM</div>
                <div style="color: green; font-size: 14px;"><?php echo $message; ?></div>
                <div class="form-elements">
                    <form class="data-form" action="" method="post" enctype="multipart/form-data">
                        <label for="price"><strong>ITEM:</strong></label>
                        <input class="form-control" type="text" name="item" required>
						<label for="price"><strong>CATEGORY:</strong></label>
                        <select class="form-control" name="category" style="width: 100%;">
                            <option value="Gadgets">Gadgets</option>
                            <option value="Autos">Autos</option>
                            <option value="Bikes">Bikes</option>
                            <option value="Furnitures">Furnitures</option>
                            <option value="Glasswares">Glasswares</option>
                            <option value="Books">Books</option>
                            <option value="Accessories">Accessories</option>
                            <option value="Hardwares">Hardwares</option>
                            <option value="Softwares">Softwares</option>
                            <option value="Sports">Sports</option>
                        </select>
                        <br><br>
						<label for="price"><strong>DESCRIPTION:</strong></label>
                        <textarea class="form-control" name="description" rows="4" required></textarea>
						<label for="price"><strong>PRICE:</strong></label>
                        <input class="form-control" type="number" min="1" step="any" name="price" required>
						<label for="price"><strong>QUANTITY:</strong></label>
                        <input class="form-control" type="number" min="1" name="quantity" required>
						<label for="price"><strong>IMAGE:</strong></label>
                        <input class="form-control" type="file" name="image" accept="image/*" required style="border: 1px solid #aaa;padding: 6px 11px; background: white;">
						
                        <button type="submit" class="submit" value="submit" name="submit">ADD</button>
                        <a href="user.php" style="float: right;">Back to profile.</a>
                    </form>
                </div>
            </div>
            <div class="footer-content">
                &copy; 2018 <a href="index.php">Neelam.xyz</a> - All rights reserved.
            </div>
        </div>
    </body>
</html>