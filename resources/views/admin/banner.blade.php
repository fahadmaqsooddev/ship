@extends('admin_layout/home')
@section('content')
<!-- Main content -->
<div class="content-wrapper">

	<!-- Page header -->
	<div class="page-header page-header-light">
		<div class="page-header-content header-elements-md-inline">
			<div class="page-title d-flex">
				<a href="index.php" class="breadcrumb-item"><i class="icon-home2 mr-2"></i>Admin Panel</a>
				<span class="breadcrumb-item active">Update Banner</span>
			</div>

			<div class="header-elements d-none">

			</div>
		</div>


	</div>
	<!-- /page header -->

	<!-- Content area -->
	<div class="content">

		<div class="row">
			<div class="col-xl-12">

				<div class="card main_card">
					<div class="row">
						<div class="col-md-6">
							<h2 class="p-3">Update Banner</h2>
						</div>
					</div>
					@if(Session::has('msg2'))
						<div class="row">
							<div class="col-md-12">
								<center><span class="alert alert-success">{{Session::get('msg2')}}</span></center>
							</div>
						</div>
					@endif
					<div class="row m-2">
						<div class="col-md-12">
							<form method="POST" action="{{route('updatebanner')}}" enctype="multipart/form-data">
								@csrf
								<label>Banner Heading</label>
								<input type="text" name="heading" class="form-control" placeholder="Heading" style="height: 50px;" value="{{$data->name}}">
								<label class="mt-3">Banner Video</label>
								<input type="file" class="form-control" name="video">
								<div style="text-align:center;">
									<button  class="btn btn-success mt-3" type="submit" name="update_banner" >Update</button>
								</div>
							</form>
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