<?php
@ob_start();
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Neelam</title>
        <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Open+Sans" />
		<link href="https://fonts.googleapis.com/css?family=Acme" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="assets/style.css" />
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    </head>
   
    <body>
        <?php include("navbar.php"); ?>
        
        
        
        
        
        
        
        
        
        
	<!--Body content-->
		<div class="usercard">
			<h1 style="text-align:center;"><?php echo $_SESSION["name"];?></h1>
			<br>
			<p><strong>Contact Number: </strong> <?php echo $_SESSION["contact"];?> </p>
			<p><strong>Address: </strong><?php echo $_SESSION["address"];?></p>
			<p><strong>Email: </strong><?php echo $_SESSION["email"];?></p>
			<br>
		</div>
		<div class="action" style="position: relative; margin: auto auto auto 10px">
			<button class="btn btn-primary" type="button" onclick="location.href='editprofile.php'" style="padding: 1.2em 1.5em; font-weight: bold; ">Edit Profile</button>
			<button class="btn btn-primary" type="button" onclick="location.href='additem.php'" style="padding: 1.2em 1.5em; font-weight: bold; ">Add New Item</button>
			<a class="btn btn-primary" style="padding: 1.2em 1.5em; font-weight: bold; " href="viewitem.php">View Cart</a>
			<button class="btn btn-primary" type="button" style="padding: 1.2em 1.5em; "><a href="index.php" style=" color: white; font-weight: bold;
			">Bid on Item</a></button>

		</div>
	<!-- Footer-->
		<div  id="footerSection" style="margin-top:29vh;">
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