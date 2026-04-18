<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>Login/Register</title>

	<!-- Global stylesheets -->
	<link href="https://fonts.googleapis.com/css?family=Roboto:400,300,100,500,700,900" rel="stylesheet" type="text/css">
	<link href="{{asset('admin/global_assets/css/icons/icomoon/styles.min.css')}}" rel="stylesheet" type="text/css">
	<link href="{{asset('admin/assets/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css">
	<link href="{{asset('admin/assets/css/bootstrap_limitless.min.css')}}" rel="stylesheet" type="text/css">
	<link href="{{asset('admin/assets/css/bootstrap_limitless.min.css')}}assets/css/layout.min.css" rel="stylesheet" type="text/css">
	<link href="{{asset('admin/assets/css/components.min.css')}}" rel="stylesheet" type="text/css">
	<link href="{{asset('admin/assets/css/colors.min.css')}}" rel="stylesheet" type="text/css">
	<!-- /global stylesheets -->

	<!-- Core JS files -->
	<script src="{{asset('admin/global_assets/js/main/jquery.min.js')}}"></script>
	<script src="{{asset('admin/global_assets/js/main/bootstrap.bundle.min.js')}}"></script>
	<script src="{{asset('admin/global_assets/js/plugins/loaders/blockui.min.js')}}"></script>
	<!-- /core JS files -->

	<!-- Theme JS files -->
	<script src="{{asset('admin/global_assets/js/plugins/forms/styling/uniform.min.js')}}"></script>

	<script src="{{asset('admin/assets/js/app.js')}}"></script>
	<script src="{{asset('admin/global_assets/js/demo_pages/login.js')}}"></script>
	<!-- /theme JS files -->

</head>
<style>
	body{
		font-family: 'Poppins', sans-serif;
		background: linear-gradient(-102deg, #fab10a  0%, #77d7e3 100%) !important;
	}
	.form-control {
		height: 60px !important;
		margin-top: 20px;
	}
	.wmin-sm-400 {
		min-width: 500px !important;
	}
	.btn-primary{
		margin-top: 20px;
		width: 100% !important;
		color: black !important;
		background: #fab10a !important;
		font-size: 15px !important;
		padding: 15px !IMPORTANT;
	}

</style>

<body  style="background-image: url(<?php echo asset('admin/image/back.png') ?>); background-position: center;
background-repeat: no-repeat;
background-size: cover;" >

<!-- Page content -->
<div class="page-content login-cover mt-5">

	<!-- Main content -->
	<div class="content-wrapper mt-5">

		<!-- Content area -->
		<div class="content d-flex justify-content-center align-items-center">

			<!-- Login form -->
			<div class="login-form wmin-sm-400 mt-5" >
				<div class="card mb-0" style="border-radius:20px">
					<div class="tab-content card-body">
						<div class="tab-pane fade show active" id="login-tab1">
							<div class="text-center mb-3">
								<h3>Admin panel</h3>
							</div>
							@if(Session::has('msg'))
								<div class="row">
									<div class="col-12">
										<center><span class="alert alert-danger">{{Session::get('msg')}}</span></center>
									</div>
								</div>
							@endif
							<form action="{{route('adminlogin')}}" method="post">
								@csrf
								<input type="text" name="email" class="form-control" placeholder="Email">
								<input type="password" name="password" class="form-control" placeholder="Password">
								
								<div class="form-group">
									<input type="submit" name="login" class="btn btn-primary btn-block">
								</div>
							</form>
						</div>


					</div>
				</div>
			</div>
			<!-- /login form -->

		</div>
		<!-- /content area -->

	</div>
	<!-- /main content -->

</div>
<!-- /page content -->

</body>

</html>
