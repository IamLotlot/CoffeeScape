<?php include "db_conn.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
  	<link rel="stylesheet" href="css/nav.css"/>
  	<link rel="stylesheet" href="css/transition.css"/>
    <!-- <link rel="stylesheet" href="css/order.css"/> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"/>
  	<link rel="icon" type="image/x-icon" href="css/images/CoffeeScape2.ico"/>
  	<script src="https://kit.fontawesome.com/8ef5e4d9da.js"></script>
  	<script src="https://code.jquery.com/jquery-3.6.1.js"></script>
    <title>CoffeeScape | Order Page</title>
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
        }
        .arrow-thingy{
            width: 0; 
            height: 0; 
            bottom: 0;
            left: 175px;
            border-left: 30px solid transparent;
            border-right: 30px solid transparent;
            border-bottom: 25px solid #221717;
            position: absolute;
        }
        .orders-section{
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .order-box{
            border: solid #E1C9A9;
            margin-top: 100px;
            display: grid;
            grid-column: 2;
            grid-row: auto;
            padding: 30px;
            border-radius: 25px;
        }
        .image-box{
            width: 300px;
            margin-top: 100px;
        }
        img{
            height: 350px;
            width: 300px;
            border: solid #E1C9A9;
            border-radius: 25px;
        }
        .label-box{
            width: 350px;
            color: #E1C9A9;
            font-size: 20px;
            padding: 20px;
            display: grid;
            grid-column: 2;
            grid-row: auto;
            margin-left: 20px;
            margin-top: 100px;
        }
        .button-box{
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            align-items: center;
        }
        button{
            height: 50px;
            width: 50px;
            border-radius: 50%;
            font-size: 25px;
        }
        button:hover{
            background: #E1C9A9;
        }
        .acceptBtn{
            background: limegreen;
        }
        .denyBtn{
            background: crimson;
        }
    </style>
    <!--
    CSS
    -->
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
                <li class="register" id="register-title"><a href="login.php#s_email">Register</a></li>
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
            <section class="orders-section" id="orders-section">
                <div class="order-box">
                    <?php
                    $sql = "SELECT * FROM orders";
                    $res = mysqli_query($conn, $sql);
                    
                    if (mysqli_num_rows($res) > 0) {
                        while ($images = mysqli_fetch_assoc($res)) { ?>
                            <div class="image-box">
                                <img src="css/images/uploads/<?=$images['image']?>"></img>
                            </div>
                            <div class="label-box">
                                <span>Username: <?=$images['username']?></span>
                                <span>Fullname: <?=$images['fullname']?></span>
                                <span>Email: <?=$images['email']?></span>
                                <span>Contact: <?=$images['contact']?></span>
                                <span>Address: <?=$images['address']?></span>
                                <span>Total: <?=$images['total']?></span>
                                <span>Status: <?=$images['status']?></span>
                                <div class="button-box">
                                    <button class="acceptBtn" id="acceptBtn"><i class="fa-solid fa-check"></i></button>
                                    <button class="denyBtn" id="denyBtn"><i class="fa-solid fa-x"></i></button>
                                </div>
                            </div>
                    <?php } }?>
                </div>
            </section>
        </div>
    </div>
	<script src="js/main.js"></script>
</body>
</html>