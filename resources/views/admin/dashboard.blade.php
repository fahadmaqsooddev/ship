@extends('admin_layout/home')
@section('content')
<!-- Main content -->
<div class="content-wrapper">

	<!-- Page header -->
	<div class="page-header page-header-light">
		<div class="page-header-content header-elements-md-inline">
			<div class="page-title d-flex">
				<a href="index.php" class="breadcrumb-item"><i class="icon-home2 mr-2"></i> Home</a>
				<span class="breadcrumb-item active">Dashboard</span>
			</div>

			<div class="header-elements d-none">
				<div class="d-flex justify-content-center">

				</div>
			</div>
		</div>


	</div>
	<!-- /page header -->


	<!-- Content area -->
	<div class="content">

		<div class="row">
			<div class="col-md-6">
				<div class="card main_card" >
					<div class="card-body text-center">
						<a href="boat.php" style="color:black">
							<i class="fas fa-ship fa-2x">{{$count}}</i>
							<h1>Boats</h1>
						</a>
					</div>
				</div>
			</div>

			<!--<div class="col-md-6">
				<div class="card main_card" style="background: linear-gradient(-102deg, #fab10a  0%, #77d7e3 100%) !important;;border: none;">
					<div class="card-body text-center">
						<a href="seller.php" style="color:black">
							<i class="fas fa-id-card-alt fa-2x">9</i>
							<h1 style="margin-top: 12px;">  Sellers</h1>
						</a>
					</div>
				</div>
			</div>

			<div class="col-md-6">
				<div class="card main_card" style="background: linear-gradient(-102deg, #fab10a  0%, #77d7e3 100%) !important;border: none;">
					<div class="card-body text-center">
						<a href="bookings.php" style="color:black;">
							<i class="icon-home4 fa-2x">4</i>
							<h1 style="margin-top: 12px;">  Bookings</h1>
						</a>
					</div>
				</div>
			</div>-->
		</div>
	</div>
@endsection