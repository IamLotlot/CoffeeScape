<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<link rel="stylesheet" href="css/nav.css"/>
	<link rel="stylesheet" href="css/transition.css"/>
    <!-- <link rel="stylesheet" href="css/menu.css"/> -->
	<link rel="icon" type="image/x-icon" href="css/images/CoffeeScape2.ico">
	<script src="https://kit.fontawesome.com/8ef5e4d9da.js"></script>
	<script src="https://code.jquery.com/jquery-3.6.1.js"></script>
	<title>CoffeeScape | Home Page</title>
    <!--
      CSS
    -->
	<style>
		*{
	font-family: Garamond, serif;
	padding: 0;
	margin: 0;
	box-sizing: border-box;
	scroll-behavior: smooth;
}
body{
	background-color: #221717;
	overflow-x: hidden;
}
#preloader{
	height: 100vh;
	width: 100%;
	background: #211717 url(css/gif/CoffeeCup.gif) no-repeat center center;
	position: fixed;
	z-index: 1999;
}
.ewan{
	display: none;
}
.arrow-thingy{
	display: none;
}
/*


HOME PAGE


/*
SECTION 1
*/
#hero{
	background: linear-gradient( rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5) ), url("css/images/Background1.png");
	height: 90vh;
	width: 100%;
	background-size: cover;
	padding: 0 80px;
	display: flex;
}
#hero h1{
	color: #fff;
	font-size: 40px;
	margin-top: 300px;
	margin-right: 30px;
	margin-bottom: 10px;
	font-stretch:  semi-condensed;
	transition: 0.5s ease;
}
#hero h2{
	color: #fff;
	font-size: 17px;
	margin-bottom: 5px;
}
#hero h3{
	color: #fff;
	font-size: 25px;
	margin-bottom: 20px;
	font-stretch: condensed;
}
#hero button{
	height: 40px;
	width: 200px;
	font-size: 18px;
	border-radius: 4px;
  background-color: #E1C9A9;
  border: none;
  color: #432D2D;
  text-align: center;
  transition: all 0.5s;
  cursor: pointer;
  text-decoration: none;
}
#hero button span {
  cursor: pointer;
  display: inline-block;
  position: relative;
  transition: 0.5s;
}
#hero button span:after {
  content: '\00bb';
  position: absolute;
  opacity: 0;
  top: 0;
  right: -20px;
  transition: 0.5s;
}
#hero button:hover span {
  padding-right: 25px;
}
#hero button:hover span:after {
  opacity: 1;
  right: 0;
}
.image img{
	height: 520px;
	width: 520px;
	position: relative;
	top: 100px;
	transition: 0.5s;
}
.image img:hover{
	transform: scale(1.05);
	transition: 0.5s;
}
/*
SECTION 2
*/
#best-seller{
	height: 100vh;
	padding: 0 80px;
	display: flex;
}
.slider{
	background: linear-gradient( rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5) ), url("css/images/Background1.png");
	height: 600px;
	width: 90%;
	margin: auto;
	border: solid #E1C9A9 3px;
	border-radius: 20%;
	position: relative;
	display: grid;
	place-items: center;
	overflow: hidden;
}
.slider-label{
	font-size: 50px;
	color: #fff;
	position: absolute;
	top: 30px;
	place-items: center;
}
.slider-track{
	display: flex;
	width: calc(250px * 10);
	animation: scroll 40s linear infinite;
}
.slider-track:hover{
	animation-play-state: paused;
}
@keyframes scroll {
	0%{
		transform: translateX(0);
	}
	100%{
		transform: translateX(calc(-350px * 5));
	}
}
.slide{
	height: 293px;
	width: 100%;
	display: flex;
	padding: 15px;
	perspective: 100px;
	cursor: pointer;
}
.slide .image_overlay{
	height: 25%;
	width: 110%;
	position: absolute;
	color: #fff;
	bottom: 0;
	left: -12.7px;
	padding: 15px;
	display: flex;
	align-items: center;
	justify-content: center;
	opacity: 0;
	font-size: 20px;
	transition: 0.2s ease-in-out;
}
.slide:hover .image_overlay{
	background: rgba(0, 0, 0, 0.4);
	opacity: 1;
	transition: 0.8s ease-in-out;
}
.slider-track img{
	position: relative;
	width: 100%;
	filter: saturate(10%);
	transition: 0.5s ease-in-out;
	border-radius: 5%;
}
.slider-track img:hover{
	transform: translateZ(20px);
	filter: saturate(100%);
	transition: 0.5s ease-in-out;
}
.slider::before,
.slider::after{
	height: 1000px;
	width: 15%;
	background: linear-gradient(to right, #211717 0%, rgba(255, 255, 255, 0) 100%);
	content: "";
	position: absolute;
	z-index: 2;
}
.slider::before{
	left: 0;
}
.slider::after{
	right: 0;
	transform: rotateZ(180deg);
}
/*
SECTION 3
*/
.service-container{
	width: 100%;
	text-align: center;
}
.service-container h1{
	font-size: 70px;
	color: #fff;
}
.service-container h2{
	font-size: 20px;
	color: #fff;
	text-align: center;
	margin-bottom: 80px;
}
.service-wrapper{
	display: flex;
	justify-content: center;
	flex-wrap: wrap;
}
.service-wrapper .service{
	height: 300px;
	width: 250px;
	border: solid #E1C9A9 2px;
	background: #E1C9A9;
	color: #432D2D;
	margin: 30px;
	padding: 40px 20px 30px 20px;
	border-radius: 20px;
	transition: 1s ease-out;
}
.service-wrapper .service:hover{
	background: linear-gradient( rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5) ), url("css/images/Background1.png");
	background-size: auto;
	color: #E1C9A9;
	transition: 1s ease-out;
}
.service i{
	font-size: 50px;
	margin-bottom: 30px;
}
.service h3{
	font-size: 25px;
	margin-bottom: 20px;
	
}
.service h4{
	font-size: 15px;
	
}



/*
CHANGES WHEN RESIZING FOR RESPONSIVENESS
*/
@media (max-width: 1300px){
	#hero h1{
		margin-top: 200px;
		transition: 0.5s ease;
	}
	.image img{
		height: 460px;
		width: 460px;
	}
}
@media (max-width: 1100px){
	.image img{
		height: 420px;
		width: 420px;
	}
}
@media (max-width: 930px){
	#hero h1{
		font-size: 30px;
		margin-top: 200px;
		margin-right: 30px;
		margin-bottom: 10px;
		transition: 0.5s ease;
	}
	#hero h2{
		font-size: 12px;
		margin-bottom: 5px;
		transition: 0.5s ease;
	}
	#hero h3{
		font-size: 17px;
		margin-bottom: 5px;
		transition: 0.5s ease;
	}
}
@media (max-width: 830px){
	.image img{
		height: 320px;
		width: 320px;
		top: 150px;
	}
}
@media (max-width: 700px){
	.image img{
		height: 320px;
		width: 320px;
		top: 200px;
	}
}

	</style>
</head>
<body>
	<!--<div id="preloader"></div>
	<div class="ewan">
		<iframe width="560" height="315" src="https://www.youtube.com/embed/RInypZYiiDM" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
	</div>-->
	<div class="full-page" id="full-page-section">
		<nav id="nav-menu">
			<div class="logo-border">
				<div class="logo">
					<a href="Home.php"><img id="nav-logo" src="css/images/Logo1.png"></img></a>
				</div>
			</div>
			<ul class="ul-left" id="nav-bar-left">
				<li class="menu" id="menu-title"><a href="Menu.php">Menu</a>
					<div class="sub-menu">
						<ul>
							<li><a href="Menu.php#appertizers-section">Appetizers</a></li>
							<li><a href="Menu.php#pas-section">Pasta & Sandwiches</a></li>
							<li><a href="Menu.php#mains-section">Mains</a></li>
							<li><a href="Menu.php#desserts-section">Desserts</a></li>
							<li><a href="Menu.php#coffee-section">Coffee</a></li>
							<li><a href="Menu.php#non-coffee-section">Tea</a></li>
						</ul>
					</div>
				</li>
				<li class="order" id="order-title"><a href="Order.php">Order</a></li>
				<li class="history" id="history-title"><a href="History.php">History</a></li>
			</ul>
			<ul class="ul-right" id="nav-bar-right">
				<li class="login" id="login-title"><a href="login.php">Login</a></li>
				<li class="username-title" id="username-title"><a href="#">Username</a></li>
				<li class="creators" id="creators-title"><a href="Creators.html">Creators</a></li>
			</ul>
	  <div class="arrow-thingy"></div>
	  <div class="animation start-menu"></div>
			<div class="nav-bar-toggle" id="menu-bar">
				<span class="bar"></span>
				<span class="bar"></span>
				<span class="bar"></span>
			</div>
			<button onclick="topFunction()" id="myBtn" title="Scroll to top"><i class="fa-solid fa-arrow-up"></i></button>
		</nav>
		<div class="first-section" id="first-section">
			<section id="hero">
				<div class="description">
					<h1>Our coffee is hotter than Angelina Jolie</h1>
					<h2>This website is for educational purposes only. Most of the information<br>
						 here is fictional or based on another shop entitled "The Coffee Affair Bistro" </h2>
					<h3>Sitio 4 Barangay Bagumbayan 4009 Santa Cruz, Philippines</h3>
					<form action="https://www.google.com/maps/dir/14.289688,121.4113302/14.267133,121.397438/@14.2784048,121.3969361,15z/data=!3m1!4b1!4m4!4m3!1m1!4e1!1m0">
						<button type="submit" name="location" onclick="return confirm('You are being redirect to a different website! (Google Map)')"><span>Google Map</span></button>
					</form>
				</div>
				<div class="image">
					<img src="css/images/Image1.png"></img>
				</div>
			</section>
		</div>
		<div class="second-section" id="second-section">
			<section class="best-seller" id="best-seller">
				<div class="slider">
					<a class="slider-label">Best Sellers</a>
					<div class="slider-track">
						<div class="slide">
							<img src="css/images/BestSeller/BestSeller1.jpg" class="img" id="img1"
							 onmouseover="showHoverFunction()" onmouseout="" onclick="topFunction()">
							<div class="image_overlay">
								<a class="image_title">Product1</a>
							</div>
						</div>
						<div class="slide">
							<img src="css/images/BestSeller/BestSeller1.jpg" class="img" id="img1"
							 onmouseover="showHoverFunction()" onmouseout="" onclick="javascript:location.href='Menu.php#Caramel Mocchiato'"></img>
							<div class="image_overlay">
								<a class="image_title">Caramel Mocchiato</a>
							</div>
						</div>
						<div class="slide">
							<img src="css/images/BestSeller/BestSeller2.jpg" class="img" id="img2" onclick="javascript:location.href='Menu.php#Brownie ala Mode'"></img>
							<div class="image_overlay">
								<a class="image_title">Brownie ala Mode</a>
							</div>
						</div>
						<div class="slide">
							<img src="css/images/BestSeller/BestSeller3.jpg" class="img3" id="img3" onclick="javascript:location.href='Menu.php#Mix Berry Smoothie'"></img>
							<div class="image_overlay">Mix Berry Smoothie</div>
						</div>
						<div class="slide">
							<img src="css/images/BestSeller/BestSeller4.jpg" class="img" id="img4" onclick="javascript:location.href='Menu.php#Pork Silog'"></img>
							<div class="image_overlay">
								<a class="image_title">Pork Silog</a>
							</div>
						</div>
						<div class="slide">
							<img src="css/images/BestSeller/BestSeller5.jpg" class="img" id="img5" onclick="javascript:location.href='Menu.php#Mocha'"></img>
							<div class="image_overlay">
								<a class="image_title">Mocha</a>
							</div>
						</div>
						<div class="slide">
							<img src="css/images/BestSeller/BestSeller1.jpg" class="img" id="img1"
							 onmouseover="showHoverFunction()" onmouseout="" onclick="topFunction()">
							<div class="image_overlay">
								<a class="image_title">Product1</a>
							</div>
						</div>
						<div class="slide">
							<img src="css/images/BestSeller/BestSeller1.jpg" class="img" id="img1"
							 onmouseover="showHoverFunction()" onmouseout="" onclick="javascript:location.href='Menu.php#Caramel Mocchiato'"></img>
							<div class="image_overlay">
								<a class="image_title">Caramel Mocchiato</a>
							</div>
						</div>
						<div class="slide">
							<img src="css/images/BestSeller/BestSeller2.jpg" class="img" id="img2" onclick="javascript:location.href='Menu.php#Brownie ala Mode'"></img>
							<div class="image_overlay">
								<a class="image_title">Brownie ala Mode</a>
							</div>
						</div>
						<div class="slide">
							<img src="css/images/BestSeller/BestSeller3.jpg" class="img3" id="img3" onclick="javascript:location.href='Menu.php#Mix Berry Smoothie'"></img>
							<div class="image_overlay">Mix Berry Smoothie</div>
						</div>
						<div class="slide">
							<img src="css/images/BestSeller/BestSeller4.jpg" class="img" id="img4" onclick="javascript:location.href='Menu.php#Pork Silog'"></img>
							<div class="image_overlay">
								<a class="image_title">Pork Silog</a>
							</div>
						</div>
						<div class="slide">
							<img src="css/images/BestSeller/BestSeller5.jpg" class="img" id="img5" onclick="javascript:location.href='Menu.php#Mocha'"></img>
							<div class="image_overlay">
								<a class="image_title">Mocha</a>
							</div>
						</div>
					</div>
				</div>
			</section>
		</div>
		<div class="third-section" id="third-section">
			<section class="service-section" id="service-section">
				<div class="service-container">
					<h1>Services</h1>
					<h2>WHAT WE OFFER</h2>
					<div class="service-wrapper">
						<div class="service">
							<i class="fa-solid fa-bell-concierge dine-in"></i>
							<h3>Dine-in</h3>
							<h4>Able to provide the highest level of service, food, and atmosphere.</h4>
						</div>
						<div class="service">
							<i class="fa-solid fa-chair outdoor-seating"></i>
							<h3>Outdoor Seating</h3>
							<h4>Enjoy a nice meal or drink with an outdoor ambiance and fresh air.</h4>
						</div>
						<div class="service">
							<i class="fa-solid fa-hand-holding curbside-pickup"></i>
							<h3>Curbside Pickup</h3>
							<h4>Order what they want, when they want it, and how they wish to get it.</h4>
						</div>
						<div class="service">
							<i class="fa-solid fa-truck-pickup deliver"></i>
							<h3>Deliver</h3>
							<h4>Presents a hassle-free and more cost-effective option.</h4>
						</div>
					</div>
				</div>
			</section>
		</div>
	<script src="js/main.js"></script>
</body>
</html>
