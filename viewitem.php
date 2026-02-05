<?php
@ob_start();
session_start();
?>
<!DOCTYPE HTML>
	<head>
		<title>Your Items | Neelam</title>
		<link href="//netdna.bootstrapcdn.com/bootstrap/3.1.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
		<script src="//netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>
		<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
		<link rel="stylesheet" type="text/css" href="assets/style.css" />
		<meta name="viewport" content="width=device-width, initial-scale=1">
	</head>
	<body>
	    <?php include("navbar.php"); ?>
	    
		<div class="containerr">
			<?php 
				require("dbMainConnection.php");
				$connection = database_connection();
				$email = $_SESSION['email'];
				$name = $_SESSION['name'];
				$check = "SELECT * FROM users WHERE EMAIL = '" . $email . "'";
	            $result = mysqli_query($connection, $check);
	            $pid = mysqli_fetch_array($result);	     
	            if(empty($result)){
            	echo "No Item.";
	            }else {

            	$result = mysqli_query($connection, "SELECT * FROM items WHERE PID = '" . $pid['CART_1'] . "'");
				if(!empty($result) && mysqli_num_rows($result) > 0){
				$item = mysqli_fetch_assoc($result);
			?>
			<div class="row">
				<div class="well" style="padding-top:50px;">
				<h1 class="text-center catg" style="padding-top: 20px">Item From Cart 1</h1>
				<div class="list-group">

				<!--items-->
				 	<a href="#" class="list-group-item">
						<div class="media col-md-3">
							<figure class="pull-left">
								<img src="assets/items/<?=$item['IMAGE']?>" style="max-height: 200px;">
							</figure>
						</div>
						<div class="col-md-6">
							<h4 class="list-group-item-heading"><?=$item['ITEM']?></h4>
							<p class="list-group-item-text"><?=$item['DESCRIPTION']?></p>
						</div>
						<div class="col-md-3 text-center">
							<h2>Your Bid : $<?=$item['PRICE']?></h2>
							<div onclick="location.href='product.php'" type="button" class="btn btn-primary btn-lg btn-block" > Bid </div>
						</div>
				 	</a>				  
				</div>
				</div>
			</div>
		<?php } else { echo "No item in Cart";}?>
		</div>
			<?php 
		        $result = mysqli_query($connection, "SELECT * FROM items WHERE PID = '" . $pid['CART_2'] . "'");
				if(!empty($result) && mysqli_num_rows($result) > 0){
				$item = mysqli_fetch_assoc($result);
			?>

			<div class="row">
				<div class="well" style="padding-top:50px;">
				<h1 class="text-center catg" style="padding-top: 20px">Item From Cart 2</h1>
				<div class="list-group">

				<!--items-->
				 	<a href="#" class="list-group-item">
						<div class="media col-md-3">
							<figure class="pull-left">
								<img src="assets/items/<?=$item['IMAGE']?>" style="max-height: 200px;">
							</figure>
						</div>
						<div class="col-md-6">
							<h4 class="list-group-item-heading"><?=$item['ITEM']?></h4>
							<p class="list-group-item-text"><?=$item['DESCRIPTION']?></p>
						</div>
						<div class="col-md-3 text-center">
							<h2>Your Bid : $<?=$item['PRICE']?></h2>
							<div onclick="location.href='product.php'" type="button" class="btn btn-primary btn-lg btn-block" > Bid </div>
						</div>
				 	</a>
				  
				</div>
				</div>
			</div>
		<?php } 
		?>
		</div>
	<?php 
		        $result = mysqli_query($connection, "SELECT * FROM items WHERE PID = '" . $pid['CART_3'] . "'");
				if(!empty($result) && mysqli_num_rows($result) > 0){
				$item = mysqli_fetch_assoc($result);
			?>

			<div class="row">
				<div class="well" style="padding-top:50px;">
				<h1 class="text-center catg" style="padding-top: 20px">Item From Cart 3</h1>
				<div class="list-group">

				<!--items-->
				 	<a href="#" class="list-group-item">
						<div class="media col-md-3">
							<figure class="pull-left">
								<img src="assets/items/<?=$item['IMAGE']?>" style="max-height: 200px;">
							</figure>
						</div>
						<div class="col-md-6">
							<h4 class="list-group-item-heading"><?=$item['ITEM']?></h4>
							<p class="list-group-item-text"><?=$item['DESCRIPTION']?></p>
						</div>
						<div class="col-md-3 text-center">
							<h2>Your Bid : $<?=$item['PRICE']?></h2>
							<div onclick="location.href='product.php'" type="button" class="btn btn-primary btn-lg btn-block" > Bid </div>
						</div>
				 	</a>
				  
				</div>
				</div>
			</div>
		<?php }
		?>
		</div>
		<?php 
		        $result = mysqli_query($connection, "SELECT * FROM items WHERE PID = '" . $pid['CART_4'] . "'");
				if(!empty($result) && mysqli_num_rows($result) > 0){
				$item = mysqli_fetch_assoc($result);
			?>

			<div class="row">
				<div class="well" style="padding-top:50px;">
				<h1 class="text-center catg" style="padding-top: 20px">Item From Cart 4</h1>
				<div class="list-group">

				<!--items-->
				 	<a href="#" class="list-group-item">
						<div class="media col-md-3">
							<figure class="pull-left">
								<img src="assets/items/<?=$item['IMAGE']?>" style="max-height: 200px;">
							</figure>
						</div>
						<div class="col-md-6">
							<h4 class="list-group-item-heading"><?=$item['ITEM']?></h4>
							<p class="list-group-item-text"><?=$item['DESCRIPTION']?></p>
						</div>
						<div class="col-md-3 text-center">
							<h2>Your Bid : $<?=$item['PRICE']?></h2>
							<div onclick="location.href='product.php'" type="button" class="btn btn-primary btn-lg btn-block" > Bid </div>
						</div>
				 	</a>
				  
				</div>
				</div>
			</div>
		<?php } ?>
		</div>
		<?php } ?>

        
        
        
        
        <?php
				$r = mysqli_query($connection, "SELECT * FROM items WHERE CID = '" . $pid['CID'] . "'");

				if (!empty($r) && mysqli_num_rows($r) > 0){
				    ?>
        
        <div class="section">
            <h2 style="padding: 50px; text-align: center; font-size: 40px;">MY Items</h2>
            <div class="items">
                <?php
					while($item = mysqli_fetch_assoc($r)){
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
				}
				?>

				<div style="clear:both;"></div>
            </div>
        </div>
		<!-- Footer-->
		<div  id="footerSection" style="margin-top:33vh;">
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