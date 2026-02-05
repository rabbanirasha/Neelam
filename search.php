<?php
@ob_start();
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <title><?=!empty($_GET['q'])? "Search - " . $_GET['q'] : "Search"?> | Neelam</title>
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






    	<div id="category" class="section" style="">
			<h1 style="font-size: 40px;color: #f9d874; font-family: 'Acme', sans-serif;text-align: center;padding: 90px 0 50px; margin: 0;">Search result for - <?=!empty($_GET['q'])? $_GET['q'] : ""?></h1>
			
			<div style="padding: 0 15px 50px;">
				<?php
				require("dbMainConnection.php");
				$neelam = database_connection();
				$search = !empty($_GET['q'])? addslashes($_GET['q']) : "";
				if(!empty($search)) $result = mysqli_query($neelam , "SELECT * FROM items WHERE (CATEGORY LIKE '%" . $search . "%' OR ITEM LIKE '%" . $search ."%' OR DESCRIPTION LIKE '%" . $search . "')");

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