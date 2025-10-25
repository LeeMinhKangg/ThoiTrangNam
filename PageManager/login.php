<!DOCTYPE html>
<html lang="en">
<head>
	<title>Login</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- <link rel="icon" type="image/png" href="login-property/images/icons/favicon.ico"/> -->
	<link rel="icon" type="image/png" href="./images/icon-shop.png"/>
	<link rel="stylesheet" type="text/css" href="login-property/vendor/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="login-property/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="login-property/fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
	<link rel="stylesheet" type="text/css" href="login-property/vendor/animate/animate.css">
	<link rel="stylesheet" type="text/css" href="login-property/vendor/css-hamburgers/hamburgers.min.css">
	<link rel="stylesheet" type="text/css" href="login-property/vendor/animsition/css/animsition.min.css">
	<link rel="stylesheet" type="text/css" href="login-property/vendor/select2/select2.min.css">
	<link rel="stylesheet" type="text/css" href="login-property/vendor/daterangepicker/daterangepicker.css">
	<link rel="stylesheet" type="text/css" href="login-property/css/util.css">
	<link rel="stylesheet" type="text/css" href="login-property/css/main.css">
</head>
<body>
	<div class="limiter">
		<div class="container-login100" style="background-image: url('./images/background-login.jpg');">
			<div class="wrap-login100 p-t-30 p-b-50">
				<span class="login100-form-title p-b-41">
					ACCOUNT LOGIN
				</span>
				<form class="login100-form validate-form p-b-33 p-t-5" name="form-classification" method="post" enctype="multipart/form-data" 
				action="./process/dangnhap/dangnhapAct.php?reqact=checkLogin">
					<div class="wrap-input100 validate-input" data-validate = "Enter username">
						<input class="input100" type="text" name="username" placeholder="User name">
						<span class="focus-input100" data-placeholder="&#xe82a;"></span>
					</div>

					<div class="wrap-input100 validate-input" data-validate="Enter password">
						<input class="input100" type="password" name="pass" placeholder="Password">
						<span class="focus-input100" data-placeholder="&#xe80f;"></span>
					</div>

					<div class="container-login100-form-btn m-t-32">
						<button class="login100-form-btn">
							LOGIN
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<div id="dropDownSelect1"></div>
	<script src="login-property/vendor/jquery/jquery-3.2.1.min.js"></script>
	<script src="login-property/vendor/animsition/js/animsition.min.js"></script>
	<script src="login-property/vendor/bootstrap/js/popper.js"></script>
	<script src="login-property/vendor/bootstrap/js/bootstrap.min.js"></script>
	<script src="login-property/vendor/select2/select2.min.js"></script>
	<script src="login-property/vendor/daterangepicker/moment.min.js"></script>
	<script src="login-property/vendor/daterangepicker/daterangepicker.js"></script>
	<script src="login-property/vendor/countdowntime/countdowntime.js"></script>
	<script src="login-property/js/main.js"></script>
	<script>
	</script>
</body>
</html>