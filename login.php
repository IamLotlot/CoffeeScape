<?php 	session_start();  ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CoffeeScape | Login</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
	<script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI=" crossorigin="anonymous"></script>
	<link rel="stylesheet" href="css/logIn.css">
	<link rel="stylesheet" href="css/nav.css"/>
	<link rel="stylesheet" href="css/transition.css"/>	
	<link rel="icon" type="image/x-icon" href="css/images/CoffeeScape2.ico"/>
	<style>
	.arrow-thingy{
		width: 0; 
		height: 0; 
		bottom: 0;
		left: 1265px;
		border-left: 30px solid transparent;
		border-right: 30px solid transparent;
		border-bottom: 25px solid #221717;
		position: absolute;
	}
	</style>
</head>
<body>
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
		<div class="first-section">
			<div class="login-wrap">
				<div class="login-html mt-3">
					<input id="tab-1" type="radio" name="tab" class="sign-in" checked><label for="tab-1" class="tab">Sign In</label>
					<input id="tab-2" type="radio" name="tab" class="sign-up"><label for="tab-2" class="tab">Sign Up</label>
					<div class="login-form">
						<form action="php/login.php" method="post" id="logIn">
							<div class="sign-in-htm" id="login-form"> 
								<div class="group">
									<label for="email" class="label">Email</label>
									<input name="email" id="email" type="text" class="input">
								</div>
								<div class="group">
									<label for="password" class="label">Password</label>
									<input name="password" id="password" type="password" class="input" data-type="password">
								</div>
								<div class="group">
									<input type="submit"  form="logIn" class="button" value="Sign In">
								</div>
								<?php 
								if(isset($_SESSION['error_login'])){
									echo "<div class='group danger text-center error'>
											<p>".$_SESSION['error_login']."</p>
										</div>";
								}
								
								?>
								
								<div class="hr"></div>
								
							</div>
						</form>
						<div class="sign-up-htm" id="signup-form">
							<div class="group">
								<label for="s_email" class="label">Email</label>
								<input id="s_email" type="text" class="input">
							</div>
							<div class="group">
								<label for="s_pass" class="label">Password</label>
								<input id="s_pass" type="password" class="input" data-type="password">
							</div>
							<div class="group">
								<label for="re_pass" class="label">Re-enter Password</label>
								<input id="re_pass" type="password" class="input" data-type="password">
							</div>
							<div class='group text-center error error_signup'>
								
							</div>
							<div class="group">
								<input id="confirm" onClick="sendCode()" type="button" class="button"  data-bs-target="#staticBackdrop" value="Sign Up">
							</div>
							<div class="hr"></div>
							<div class="foot-lnk">
								<label for="tab-1">Already Member?</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Code has been send to your Email</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <label for="code" class="label">Enter Code:</label>
		<input id="code" type="text" class="input" >
		<label class="error_code"></label>		
      </div>
      <div class="modal-footer">
        <button onClick="checkCode()" type="button" class="btn btn-primary">Sign-Up</button>
      </div>
    </div>
  </div>
</div>
</body>
	<script src="js/main.js"></script>
	<script src="js/login.js"></script>
</html>

<?php 
unset($_SESSION['error_login']);
?>
