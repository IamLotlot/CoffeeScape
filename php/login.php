<?php 
	session_start(); 
	
	$email = f_sanitize($_POST['email']);
	$password = f_sanitize($_POST['password']);
	
	require_once 'jsonDB.class.php'; 
	$db = new Json(); 
		
	$loginIfo = $db->logIn($_POST['email'],$_POST['password']); 	
	$sessData = $loginIfo;
	$_SESSION['sessData'] = $sessData; 
	
	if(!$_SESSION['sessData']){
		$_SESSION['error_login'] = "Invalid Email or Password";
		header("Location: /CoffeeScape/login.php");
	}else{
		header("Location: /CoffeeScape/Menu.php");
	}
	
	function f_sanitize($data){
		$data = trim($data);
		$data = stripcslashes($data);
		$data = htmlspecialchars($data);
		return $data;
	}
	
	// header("Location: /CoffeeScape");
?>