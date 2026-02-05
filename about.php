<?php
@ob_start();
session_start();
?>
<!DOCTYPE html>
	<head>
		<title>About | Neelam</title>
		<link href="https://fonts.googleapis.com/css?family=Acme" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="assets/style.css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
		<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAvybibU7s23-D58Z4_4basp0_C24KIHXc&callback=initMap"></script>
	</head>
	<body>
		<?php include("navbar.php");?>
		<!--texts-->
		<div class="text-pad" style="padding-top: 170px; font-family: 'Acme', sans-serif; margin: auto auto auto; width: 90vw; position: relative;">
			<h2 style="text-align:center;">About Neelam</h2>
			<p style="text-align:justify;">Auction sites, for example, eBay, are extremely popular around the world as it allows to sell huge varieties of products at a cheap price because it creates opportunities for negotiation among bidders. Unlike the traditional process of auctioning, an auction site does not require bidders to be physically present at an auction site and bid their prices to buy a property or item. However, it is different from a regular online shopping website like Amazon that it makes items available for a limited time in which a base price is set for the item and interested buyers place bids. After the time is over only the person who placed the highest bid could buy the item. 
			Our auction site Neelam.com is aimed to be as intuitive and minimalistic as possible so that everyone will be able to use it to find items quickly. It will maintain an account system for users and a review system for the items. Users will be able to both buy and sell items. 
			</p>
			<p>I also share ideas and techniques from my personal experience of getting in shape and doing it God's way. Dashing Dish is created to inspire you to get fit and healthy for life, all while enjoying the journey!</p>
			<h2 style="text-align:center;">Help and Instructions</h2>
			<p style="text-align:justify;">The website is divided into three activities: User activities, Messaging activities and Administration activities. 
			The first activity represents user (buyer/seller), for example, to sign up and log in to homepage, search for items that lands to the item’s page, and place bid for that item, after which counting down a given time will be started. After the time will be over, the person who made the highest bid only can purchase the item. In addition, each user may also have their own profile page and can also add their items up for auction that will be shown on the page. 
			The second activity represents sending and receiving chats and text messages between users. Exchanging pictures in addition to chat messages can also be possible. There will be two panes of a user’s messaging page (each user will have its own messaging page) – the left and right pane will display recent conversation threads and the messages of selected thread respectively. 
			The third activity represents managing the website from administrator page i.e. dashboard that can be accessed only if username and password of an administrator is entered on the sign-in page. Managing website includes deleting user accounts, item pages and resetting passwords on demand.
			</p>
			<p>Users can add item to cart and bid on them. Also they can add particular items to the site they want to sell.</p>
		</div>
		<!--location-->
		<hr>
		<br>
		<div class="parentlocation">
			<div class="leftlocation" style="font-family: 'Acme', sans-serif; margin: auto auto auto; width: calc(100% - 240px);">
				<h2 style="text-align: left;">Our Location</h2>
				<p>North South University<br>Plot 15, Block B, Bashundhara, Dhaka 1229</p>
			</div>
			<div id="map" style="height: 300px; width: calc(100% - 1000px); float:right; margin-right: 120px;"></div>
			<script>
				function initMap() {
					var uluru = {lat: 23.815091, lng: 90.425636};
					var map = new google.maps.Map(
					document.getElementById('map'), {zoom: 4, center: uluru});
					var marker = new google.maps.Marker({position: uluru, map: map});
				}
			</script>
		</div>
		<script async defer
		src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAvybibU7s23-D58Z4_4basp0_C24KIHXc&callback=initMap">
		</script>
		
	</body>
</html>