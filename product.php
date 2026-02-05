<?php
@ob_start();
session_start();
?>

<?php 
require("dbMainConnection.php");
$connection = database_connection();
$pid = !empty($_GET['p'])? (int) $_GET['p'] : 0;
$result = mysqli_query($connection, "SELECT * FROM items WHERE PID = '" . $pid . "'");
if(!empty($result) && mysqli_num_rows($result) > 0){
	$item = mysqli_fetch_assoc($result);
}else{
	header("Location: index.php");
	die();
}
?>










<!DOCTYPE html>
<html lang="en">
	<head>
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Product</title>
		<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
		<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700" rel="stylesheet">
		<link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
		<link rel="stylesheet" type="text/css" href="assets/style.css" />
		<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
	</head>

	<body>
	<?php include("navbar.php"); ?>
	
	
	
	
	
	
		<!--content-->
		<div class="containerrr">
			<div class="card" style="background-color: rgba(255, 255, 255, 70%); border-radius: 20px; margin-top: 150px;">
				<div class="container-fluid">
					<div class="wrapper row">
						<div class="preview col-md-6">
							<div class="preview-pic tab-content">
							  	<div class="tab-pane active" id="pic-1">
							  		<img src="assets/items/<?=$item['IMAGE']?>" />
							  	</div>
							</div>
						</div>
						<div class="details col-md-6">
							<h3 class="product-title"><?=$item['ITEM']?></h3>
							<h3><span class="label label-info">Gadgets</span></h3>
							<p class="product-description" style="min-height: 100px"><?=$item['DESCRIPTION']?></p>
							<h4 class="price">current Bid: <span>BDT <?=$item['PRICE']?></span></h4>
							<div class="action">
								<form action="bid.php" method="post" style="padding-top: 10px ">
								    <input name="pid" type="hidden" value="<?=$item['PID']?>">
									<input name="new_price" type="number" min="<?=$item['PRICE']+1?>" value="<?=$item['PRICE']+1?>" class="form-control" style="padding:10px; font-weight: bold; ">
									<button name="bid" class="like btn btn-default" type="submit" value="bid">
										BID
									</button>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Footer-->
		<div  id="footerSection" style="margin-top:10vh;">
			<div class="row">
				<div class="span3">
					<h5>ACCOUNT</h5>
					<a href="login.php">YOUR ACCOUNT</a>
					<a href="login.php">PERSONAL INFORMATION</a> 
					<a href="login.php">ADDRESSES</a> 
					<a href="login.php">DISCOUNT</a>  
					<a href="login.php">ORDER HISTORY</a>
				</div>
				<div class="span3">
					<h5>INFORMATION</h5>
					<a href="about.php">CONTACT</a>  
					<a href="signup.php">REGISTRATION</a>  
					<a href="legal_notice.html">LEGAL NOTICE</a>  
					<a href="tac.html">TERMS AND CONDITIONS</a> 
					<a href="about.php">HELP</a>
				</div>
				<div class="span3">
					<h5>OUR OFFERS</h5>
					<a href="#">DEALS</a> 
					<a href="#">TOP SELLERS</a>    
					<a href="#">MANUFACTURERS</a> 
					<a href="#">SUPPLIERS</a> 
				</div>
			 </div>
		</div>
		<div class="footer-content" style="margin-top:0px;">
                &copy; 2018 <a href="index.php">Neelam.xyz</a> - All rights reserved.
        </div>
	</body>
</html>
