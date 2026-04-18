@extends('admin_layout/home')
@section('content')
<!-- Main content -->
<div class="content-wrapper">
<!-- Page header -->
	<div class="page-header page-header-light">
		<div class="page-header-content header-elements-md-inline">
			<div class="page-title d-flex">
				<a href="index.php" class="breadcrumb-item"><i class="icon-home2 mr-2"></i>Admin Panel</a>
				<span class="breadcrumb-item active">Boat Services</span>
			</div>

			<div class="header-elements d-none">

			</div>
		</div>
	</div>
<div class="content">
		<div class="row">
			<div class="col-xl-12">
				<div class="">
					@if(Session::has('msg2'))
						<span class="alert alert-success">{{Session::get('msg2')}}</span>
					@endif
					<div class="row p-3">
						<div class="col-md-6">
							<h2 class="p-3">Boat Services</h2>
						</div>
						<div class="col-md-6 text-right">
							<a href="{{route('addboat')}}" class="btn btn-outline-success">Add Boat Service</a>
						</div>
					</div>

					<div class="card">
						<div class="card-body">
							<div class="row">
								@if($boats)
									@foreach($boats as $boat)
										<div class="col-md-4">
											<div class="card main_card">
												<div class="card-body">
													<img src="{{asset('admin/uploads/'.$boat->image)}}" style="width:100%">
													<h1 class="mt-3"><?php  echo $boat['heading'] ?></h1>
													<p> <?php  echo $boat['description'] ?></p>

													<div class="row">
														<div class="col-md-6 mb-2">
															<a href="{{route('editboat',['id'=>$boat->id])}}" class="btn btn-outline-primary w-100">Edit</a>
														</div>
														<div class="col-md-6 mb-2">
															<a href="{{route('deleteboat',['id'=>$boat->id])}}" class="btn btn-outline-danger w-100">Trash</a>
														</div>
														<div class="col-md-6 mb-2">
															<a href="{{route('boatdetail',['id'=>$boat->id])}}" class="btn btn-outline-danger w-100">View Detail</a>
														</div>
													</div>
												</div>
											</div>
										</div>
									@endforeach
								@endif
							</div>
						</div>
					</div>
				</div>
				<!-- /support tickets -->
			</div>
		</div>
	</div>
	<script>
		function deleteit(){
			return(confirm("The record will be deleted permanently. Do you really want to continue?"));
		}
		function editit(){
			return(confirm("Do you want to edit?"));
		}
	</script>
	<script src="//cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>
	<script>
		CKEDITOR.replace( 'dcp' );
	</script>
@endsection