<!--Navbar-->
		<nav class="navbar navbar-default navbar-fixed-top">
			<div class="container-fluid">
				<div>
					<div class="col-sm-4">
						<a href="index.php" style="float: left;padding: 5px 15px 0 0;">
							<object data="assets/logo.svg" type="image/svg+xml" style="width: 40px;">
								<span>Your browser doesn't support SVG images</span>
							</object>
						</a>
						<ul class="nav navbar-nav">
							<li><a href="#">Deals</a></li>
							<li><a href="#">Help</a></li>
							<li><a href="about.php">About</a></li>
						</ul>
					</div>
					<div class="col-sm-4" style="text-align: center;">
						<div class="search-container" style="display: inline-block;">
							<form action="search.php" method="get">
								<input type="text" placeholder="Search.." style="padding: 5px 12px;margin-top: 8px;font-size: 17px;border: 1px solid #eee; float: left;">
								<button type="submit" style="float: left; padding: 6px 10px; margin-top: 8px;margin-right: 16px;background: #d7d7d7;font-size: 17px;border: none;cursor: pointer;"><i class="fa fa-search"></i>
								</button>
							</form>
						</div>
					</div>
					<div class="col-sm-4">
						<?php
						if (!empty($_SESSION["name"])){
						?>
						<ul class="nav navbar-nav" style="float: right;">
							<li><a href="user.php"><i class="fa fa-user-o"></i>  
								<?php echo $_SESSION["name"];?></a></li>
							<li><a href="logout.php">Log out</a></li>
							<li><a href="cart.php"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS1fA70MA9WqnKIlAkZkx8RVT83JCrIdMUqADV9fPDax5ZGl9aMCg" style="width: 30px;"></a></li>
						</ul>
						<?php }else{?>
							<a class="signup-link" href="login.php" style="margin-top: 5px;">LOGIN</a>
							<a class="signup-link" href="signup.php" style="margin-top: 5px;">SIGN UP</a>
						<?php } ?>
						
					</div>
					<div style="clear: both;"></div>
				</div>
			</div>
		</nav>