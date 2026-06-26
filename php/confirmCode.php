<?php 
	$email = f_sanitize($_POST['email']);
	$password = f_sanitize($_POST['pass']);
	$code = f_sanitize($_POST['code']);
	
	require_once 'jsonDB.class.php'; 
	$db = new Json(); 
	
	$signup = $db->checkCode($email, $password, $code);
	
	echo $signup;
	
	function f_sanitize($data){
		$data = trim($data);
		$data = stripcslashes($data);
		$data = htmlspecialchars($data);
		return $data;
	}
?>