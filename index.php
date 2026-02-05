<?php
@ob_start();
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Home | Neelam</title>
		<link href="https://fonts.googleapis.com/css?family=Acme" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="assets/style.css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    </head>  
    <body>
	
		





		<?php include("navbar.php"); ?>
		<!-- homepage content-->
		<div id="home" class="section intro-page">
            <div class="introductory-text">
                <img class="top-logo" src="assets/logo.svg" alt="Neelam" style="padding-top: 120px;"/>
                <br>
                <h1 class="big-title" style="font-size: 60px; font-weight: normal">Your Thing Deserves a Better Hand <span>Just Neelam it.</span></h1>
            </div>
		</div>
		
	








		<!-- Product Grid-->
		<div  class="section">
			<div style="padding: 50px 15px;">
				<?php
				require("dbMainConnection.php");
				$neelam = database_connection();
				$result = mysqli_query($neelam , "SELECT * FROM items LIMIT 9");

				if (!empty($result) && mysqli_num_rows($result) > 0){
					while($item = mysqli_fetch_assoc($result)){
				?>
				<div class="col-sm-6 col-md-4">
					<div class="thumbnail">
						<a href="product.php?p=<?=$item['PID']?>">
							<img src="assets/items/<?=$item['IMAGE']?>" alt="<?=$item['ITEM']?>" width="250px" height="250px">
						</a>
						<div class="caption">
							<h3><a href="product.php?p=<?=$item['PID']?>"><?=$item['ITEM']?></a></h3>
							<p><?=$item['DESCRIPTION']?></p>
							<p>
								<a href="product.php?p=<?=$item['PID']?>" class="btn btn-success" role="button">Bid</a>
							</p>
							<h2 style="margin-top: 0px; padding-top: 1px;"><span class="label label-info" id="price-tag" style="padding: 8px 10px 5px;">BDT <?=$item['PRICE']?></span></h2>
						</div>
					</div>
				</div>
				<?php
					}
				}else{
					echo "<div style='text-align:center; font-size: 20px; padding: 30px;'>No items found.</div>";
				}
				?>

				<div style="clear:both;"></div>
			</div>
		</div>
		








		<!--Categories-->
		<div id="category" class="section" style="background-color: cadetblue;">
			<h1 style="font-size: 60px;color: white;text-align: center;padding: 50px 0 50px; margin: 0;">Categories</h1>
			
			<style type="text/css">
				.category-name{
					position: absolute;
					top: 50%;
					left: 50%;
					transform: translate(-50%, -50%);
					color: #f9d874;
					font-size: 50px;
					font-family: 'Acme', sans-serif;
				}
				a.thumbnail:hover{
					background-color: rgba(0,0,0,.5);
				}
			</style>

			<div style="padding: 0 15px 50px;">
				<div class="col-xs-6 col-md-3">
					<a href="category.php?c=Gadgets" class="thumbnail">
						<img src="assets/gadget.jpg" alt="Gadgets">
						<div class="category-name">Gadgets</div>
					</a>
				</div>
				<div class="col-xs-6 col-md-3">
					<a href="category.php?c=Autos" class="thumbnail">
						<img src="assets/cars.jpg" alt="Autos">
						<div class="category-name">Autos</div>
					</a>
				</div>
				<div class="col-xs-6 col-md-3">
					<a href="category.php?c=Bikes" class="thumbnail">
						<img src="assets/bikes.jpg" alt="Bikes">
						<div class="category-name">Bikes</div>
					</a>
				</div>
				<div class="col-xs-6 col-md-3">
					<a href="category.php?c=Furnitures" class="thumbnail">
						<img src="assets/furnitures.jpg" alt="Furnitures">
						<div class="category-name">Furnitures</div>
					</a>
				</div>
				<div class="col-xs-6 col-md-3">
					<a href="category.php?c=Glasswares" class="thumbnail">
						<img src="assets/glass.jpg" alt="Glasswares">
						<div class="category-name">Glasswares</div>
					</a>
				</div>
				<div class="col-xs-6 col-md-3">
					<a href="category.php?c=Accessories" class="thumbnail">
						<img src="assets/accessories.jpg" alt="Accessories">
						<div class="category-name">Accessories</div>
					</a>
				</div>
				<div class="col-xs-6 col-md-3">
					<a href="category.php?c=Hardwares" class="thumbnail">
						<img src="assets/tools.jpg" alt="Hardwares">
						<div class="category-name">Hardwares</div>
					</a>
				</div>
				<div class="col-xs-6 col-md-3">
					<a href="category.php?c=Sports" class="thumbnail">
						<img src="assets/sports.jpg" alt="Sports">
						<div class="category-name">Sports</div>
					</a>
				</div>
			
				<div style="clear:both;"></div>	
			</div>
		</div>
		








		<!-- Footer-->
		<div  id="footerSection">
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