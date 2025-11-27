<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
	<link rel="icon" type="image/png" href="{{asset('frontend/images/favi-icon.png')}}">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<!-- <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet"> -->
	<link href="{{asset('user/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{asset('user/css/bootstrap-theme.min.css')}}" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.15.4/css/all.css">
	<link href="{{asset('user/css/animation.css')}}" rel="stylesheet" type="text/css">
	<link href="{{asset('user/font/stylesheet.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{asset('user/css/custom.css')}}" rel="stylesheet" type="text/css" />
	<link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
	<link href="{{asset('user/css/style.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{asset('user/css/responsive.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{asset('dist/toast/toastr.css')}}" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" href="{{asset('dist/build/css/intlTelInput.css')}}" />
	<link rel="stylesheet" href="{{asset('dist/build/css/demo.css')}}" />
	<script src="{{asset('user/js/jquery.js')}}" type="text/javascript"></script>
	<script src="{{asset('dist/build/js/intlTelInput.js')}}"></script>
	@yield('metas')

	<!-- CSS -->
</head>

<body>
	<!-- SIDEBAR -->
	@include('user.layouts.sidebar')
	@include('user.layouts.tost')
	@include('user.layouts.loding')

	<!-- SIDEBAR -->
	<!-- CONTENT -->
	<section id="content">
		<!-- NAVBAR -->
		@include('user.layouts.header')
		<!-- NAVBAR -->
		<!-- MAIN -->
		@yield('containt')


		<!-- MAIN -->
	</section>
	<!-- CONTENT -->
	@include('user.layouts.footer')

	<!-- JS -->

	<script src="{{asset('user/js/bootstrap.min.js')}}" type="text/javascript"></script>
	<script src="{{asset('user/js/datepicker.js')}}" type="text/javascript"></script>
	<script src="{{asset('user/js/custom.js')}}" type="text/javascript"></script>
	<script src="{{asset('user/js/animation.js')}}" type="text/javascript"></script>
	<!-- <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script> -->
	<script src="{{asset('dist/toast/toastr.js')}}" type="text/javascript"></script>



</body>

</html>