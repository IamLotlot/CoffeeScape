<?php 
	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\Exception;
	
	$email = f_sanitize($_POST['email']);
	$password = f_sanitize($_POST['pass']);
	$code = rand(10000,99999);
	
	require_once 'jsonDB.class.php'; 
	$db = new Json(); 
	
	$userInfo = array(
				'email' => $email,
				'password' => $password,
				'level' => 2,
				'code' => $code,
				'status' => 'pending',
			);
			
	if($db->isEmailExist($email, "approved")){
		echo "Email ".$email." already exist";
	}else{
		if($db->isEmailExist($email, "pending")){
			$insert = $db->update($userInfo, $email); 
		}else{
			$insert = $db->insert($userInfo); 
		}
		require 'PHPMailer-master/src/Exception.php';
		require 'PHPMailer-master/src/PHPMailer.php';
		require 'PHPMailer-master/src/SMTP.php';

		$mail = new PHPMailer;
		$mail->isSMTP(); 
		$mail->SMTPDebug = 0; // 0 = off (for production use) - 1 = client messages - 2 = client and server messages
		$mail->Host = 'SMTP.gmail.com'; // use $mail->Host = gethostbyname('smtp.gmail.com'); // if your network does not support SMTP over IPv6
		$mail->Port = 587; // TLS only
		$mail->SMTPSecure = 'tls'; // ssl is depracated
		$mail->SMTPAuth = true;
		$mail->Username = "vgary0620@gmail.com";
		$mail->Password = "jgbzirgsfbwjszut";
		$mail->setFrom("CoffeeScape@no-reply.com","CoffeeScape");
		$mail->addAddress($email);
		$mail->Subject = 'CoffeeScape Sign Up confirmation';
		$mail->msgHTML("Thank you for Signing Up to CoffeeScape Here is your CODE : ".$code); 
		$mail->send();
		
		
		
	}
	
	function f_sanitize($data){
		$data = trim($data);
		$data = stripcslashes($data);
		$data = htmlspecialchars($data);
		return $data;
	}
?>