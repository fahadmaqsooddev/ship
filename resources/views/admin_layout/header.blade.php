<?php
	use App\Models\Logo;
	$logo=Logo::first();
?>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>Boat</title>
	<!-- Global stylesheets -->
	<link href="https://fonts.googleapis.com/css?family=Roboto:400,300,100,500,700,900" rel="stylesheet" type="text/css">
	<link href="global_assets/css/icons/icomoon/styles.min.css" rel="stylesheet" type="text/css">
	<link href="{{asset('admin/assets/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css">
	<link href="{{asset('admin/assets/css/bootstrap_limitless.min.css')}}" rel="stylesheet" type="text/css">
	<link href="{{asset('admin/assets/css/layout.min.css')}}" rel="stylesheet" type="text/css">
	<link href="{{asset('admin/assets/css/components.min.css')}}" rel="stylesheet" type="text/css">
	<link href="{{asset('admin/assets/css/colors.min.css')}}" rel="stylesheet" type="text/css">
	<link href="https://fonts.googleapis.com/css2?family=Poppins:ital@0;1&display=swap" rel="stylesheet">
	<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
	<link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
	<!-- /global stylesheets -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
	<!-- Core JS files -->
	<script src="{{asset('admin/global_assets/js/main/jquery.min.js')}}"></script>
	<script src="{{asset('admin/global_assets/js/main/bootstrap.bundle.min.js')}}"></script>
	<script src="{{asset('admin/global_assets/js/plugins/loaders/blockui.min.js')}}"></script>
	<!-- /core JS files -->
	<!-- Theme JS files -->
	<script src="{{asset('admin/global_assets/js/plugins/visualization/d3/d3.min.js')}}"></script>
	<script src="{{asset('admin/global_assets/js/plugins/visualization/d3/d3_tooltip.js')}}"></script>
	<script src="{{asset('admin/global_assets/js/plugins/forms/styling/switchery.min.js')}}"></script>
	<script src="{{asset('admin/global_assets/js/plugins/forms/selects/bootstrap_multiselect.js')}}"></script>
	<script src="{{asset('admin/global_assets/js/plugins/ui/moment/moment.min.js')}}"></script>
	<script src="{{asset('admin/global_assets/js/plugins/pickers/daterangepicker.js')}}"></script>

	<script src="{{asset('admin/assets/js/app.js')}}"></script>
	<script src="{{asset('admin/global_assets/js/demo_pages/dashboard.js')}}"></script>
	<!-- /theme JS files -->
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">


	<!-- Theme JS files -->
	<script src="{{asset('admin/global_assets/js/plugins/forms/styling/uniform.min.js')}}"></script>

	<script src="{{asset('admin/global_assets/js/plugins/forms/inputs/touchspin.min.js')}}"></script>

	<script src="{{asset('admin/global_assets/js/demo_pages/form_input_groups.js')}}"></script>
	<!-- /theme JS files -->



	<!-- Theme JS files -->
	<script src="{{asset('admin/global_assets/js/plugins/tables/datatables/datatables.min.js')}}"></script>
	<script src="{{asset('admin/global_assets/js/plugins/forms/selects/select2.min.js')}}"></script>
	<script src="{{asset('admin/global_assets/js/demo_pages/datatables_basic.js')}}"></script>

	<!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->
	<!-- <script src="https://code.jquery.com/jquery-2.1.3.min.js"></script> -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
	<!-- Font Awesome -->
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css">
	<!-- Toggle Files -->
	<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
	<link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
	<style>
		<style>
		@font-face 
		{
			font-family: 'Poppins', sans-serif;
			src: url(assets/css/font2/trebuc.ttf);
		}
		body{
			font-family: 'Poppins', sans-serif;
		}
		.myinput
		{
			border-radius: 20px;

		}

		th{
			font-size: 15px;
			text-transform: capitalize;
		}

		td{
			font-size: 16px;
			text-transform: capitalize;    
		}

		.form-control
		{
			height: 50px !important;

		}

		.black{color: black;}
		.navbar-right__menu .nav-flag-select .dropdown-wrapper{
			padding: 5px 0;
		}
		.navbar-right__menu>li{
			padding: 20px 12.5px
		}
		.navbar-expand-md{
			background: linear-gradient(-102deg, #fab10a  0%, #77d7e3 100%) !important;
		}
		.sidebar-main{
			background: linear-gradient(-102deg, #fab10a  0%, #77d7e3 100%) !important;       
		}
		.navbar-light{
			background: linear-gradient(-102deg, #77d7e3  0%, #fab10a 100%) !important; 
		}
		.main_button{
			background: #86d2c9 !important;
			border-radius: 10px !important;
			color: black !important;
		}
		.bg-success{
			background: #97cdad !IMPORTANT;
			color: #97cdad !IMPORTANT;
		}
		.main_card{
			box-shadow: 0px 0px 20px 0px #eab625;
			border: none ;
			border-radius: 20px;
		}
		.btn-outline-success{
			background: linear-gradient(-102deg, #77d7e3  0%, #fab10a 100%) !important; 
			color: white !important;
			border:none;
			padding: 10px;
		}
		.btn-outline-danger{
			background: linear-gradient(-102deg, #f44336  0%, #f44336 100%) !important; 
			color: white !important;
			border:none;
			padding: 10px;
		}
		.btn-secondary{
			background: linear-gradient(-102deg, #77d7e3  0%, #fab10a 100%) !important; 
			color: white !important;
			border:none;
			padding: 10px;
		}
		.btn-primary{
			background: linear-gradient(-102deg, #77d7e3  0%, #fab10a 100%) !important; 
			color: white !important;
			border:none;
			padding: 10px;
		}
		.btn-outline-primary{
			background: linear-gradient(-102deg, #77d7e3  0%, #fab10a 100%) !important; 
			color: white !important;
			border:none;
			padding: 10px;
		}
		@media (min-width: 320px) and (max-width: 414px) {
			.main_image{
				height: 55px !important;

			}
		}
		.sidebar-dark .nav-sidebar .nav-link{
			color: black !important;
		}
		.btn-success{
			background: linear-gradient(-102deg, #77d7e3  0%, #fab10a 100%) !important; 
			color: white !important;
			border:none;
			padding: 10px;
		}
		.sidebar-mobile-toggler{
			background: linear-gradient(-102deg, #fab10a 0%, #77d7e3 100%) !important; 
		}
	</style>

	<script>




		$(document).ready(function() {
			var maxLength = 50;
			$('textarea').keyup(function() {
				var textlen = maxLength - $(this).val().length;
				$('#rchars').text(textlen);
			});

			$('#txtDate1').change(function() {  
				if($('#txtDate').val()!=""&&$('#txtDate1').val()!="")
				{
					if($('#txtDate').val()==$('#txtDate1').val())
					{
						alert("Dates can't be same");
					}
				}
			});

		});


	</script>


</head>

<body>

	<!-- Main navbar -->
	<div class="navbar navbar-expand-md navbar-dark">
		<div class="navbar-brand" style="padding:0px;">
			<a href="dashboard.php" class="d-inline-block">
				<img class="main_image" src="{{asset('admin/uploads/'.$logo->image)}}" style="width:100%;height: 100px;">
			</a>
		</div>

		<div class="d-md-none">
			<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-mobile">
				<i class="icon-tree5"></i>
			</button>
			<button class="navbar-toggler sidebar-mobile-main-toggle" type="button">
				<i class="icon-paragraph-justify3"></i>
			</button>
		</div>

		<div class="collapse navbar-collapse" id="navbar-mobile">
			<ul class="navbar-nav">
				<li class="nav-item">
					<a href="#" class="navbar-nav-link sidebar-control sidebar-main-toggle d-none d-md-block">
						<i class="icon-paragraph-justify3"></i>
					</a>
				</li>

				
			</ul>

			<span class="badge bg-success ml-md-3 mr-md-auto">Online</span>

			<ul class="navbar-nav">

				<li class="nav-item dropdown dropdown-user">
					<a href="#" class="navbar-nav-link d-flex align-items-center dropdown-toggle" data-toggle="dropdown">
						<span>Admin
						</span>
					</a>
					<div class="dropdown-menu dropdown-menu-right">
						<a href="" class="dropdown-item"><i class="icon-switch2"></i> Logout</a>
					</div>
				</li>
			</ul>
		</div>
	</div>
	<!-- /main navbar -->

