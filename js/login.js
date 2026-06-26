

function sendCode(){
	var email = $("#s_email").val();
	var pass = $("#s_pass").val();
	var re_pass = $("#re_pass").val();
	if(email == "" || pass==""){
		$(".error_signup p").remove();
		$(".error_signup").append("<p>Please Fill up all the fields</p>");
		return false;
	}
	if(pass != re_pass){
		$(".error_signup p").remove();
		$(".error_signup").append("<p>Password does not match</p>");
		return false;
	}else{
		$(".error_signup p").remove();
	}
	
	$.ajax({
		method: "POST",
		url: "php/sendCode.php",
		data: { email: email, pass: pass }
	})
	.done(function( msg ) {
		if(msg !=''){
			$(".error_signup p").remove();
			$(".error_signup").append("<p>"+msg+"</p>");
		}else{
			 $('#staticBackdrop').modal('show');
			 $(".error_code p").remove();
		}
	});
}

function checkCode(){
	var code = $("#code").val();
	var email = $("#s_email").val();
	var pass = $("#s_pass").val();
	$.ajax({
		method: "POST",
		url: "php/confirmCode.php",
		data: { email: email, pass: pass, code:code }
	})
	.done(function( msg ) {
		if(msg == true){
			alert("Register Succesful");
			window.location.href = "login.php";
		}else{
			$(".error_code p").remove();
			$(".error_code").append("<p>Invalid Code</p>");
		}
	});
}