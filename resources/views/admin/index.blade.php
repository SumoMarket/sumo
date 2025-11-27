<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
	<title>Login</title>
	<link href="admin/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
	<link href="admin/css/bootstrap-theme.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
	<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.15.4/css/all.css">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/css/intlTelInput.css" rel="stylesheet" media="screen">
	<link href="admin/css/animation.css" rel="stylesheet" type="text/css">
	<link href="admin/font/stylesheet.css" rel="stylesheet" type="text/css" />
	<link href="admin/css/custom.css" rel="stylesheet" type="text/css" />
	<link href="admin/css/style.css" rel="stylesheet" type="text/css" />
	<link href="admin/css/responsive.css" rel="stylesheet" type="text/css" />
	<script src="admin/js/jquery.js" type="text/javascript"></script>
	<script src="admin/js/bootstrap.min.js" type="text/javascript"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/intlTelInput.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/utils.js"></script>
	<script src="admin/js/custom.js" type="text/javascript"></script>
	<script src="admin/js/animation.js" type="text/javascript"></script>
</head>

<body>
	<div class="login-wrap">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-9 col-md-10">
					<div class="login-in">
						<div class="login-logo">
							<div class="logo">
								<img src="admin/images/sumo-logo.png">
							</div>
						</div>
						<div class="login-form">
							<form method="POST" action="{{url('admin_login')}}">
								@csrf
								<h1>Admin Sign In</h1>
								@if ($message = Session::get('error'))
								<div class="alert alert-danger">
									<strong>{{ $message }}</strong>
								</div>
								@endif
								<label class="login-lbl">
									<img src="admin/images/login-icons/1.png" alt="">
									<input type="text" class="login-txt" name="email" value="{{ isset($_COOKIE['_email']) ? $_COOKIE['_email'] : '' }}" placeholder="Email" required>
								</label>
								<label class="login-lbl">
									<img src="admin/images/login-icons/2.png" alt="">
									<input type="password" class="login-txt" id="password" name="password" value="{{ isset($_COOKIE['_password']) ? base64_decode($_COOKIE['_password']) : '' }}" required placeholder="Password">
									<div class="password-eye"><i class="fas fa-eye-slash" id="eye"></i></div>
								</label>
								<label for="remember" class="login-labl">
									<input type="checkbox" class="login-rmb" id="remember" name="remember" {{ isset($_COOKIE['_email']) ? 'checked' : '' }} value="remember">Remember me</label>
								<button type="submit" class="login-btn">Submit</button>
								<!-- <button type="submit" class="login-btn" data-toggle="modal" data-target="#login-succ">Submit</button> -->
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- LOGGED-SUCCESSFULLY -->
	<div class="modal fade" id="login-succ" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<div class="modal-dialog modal-dialog-edit" role="document">
			<div class="modal-content clearfix">
				<div class="modal-heading">
					<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
					<h1>You have logged in successfully</h1>
					<h3>Welcome to Sumo</h3>
				</div>
				<div class="modal-body">
					<div class="edit-in">
						<form method="POST" action="{{url('admin_login')}}">
							@csrf
							<input class="login-btn edit-in_btn" type="submit" value="Ok">
						</form>
					</div>
				</div>
			</div>
			</ div>
		</div>
		<!-- LOGGED-SUCCESSFULLY -->
</body>

</html>
