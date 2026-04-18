@extends('admin_layout/home')
@section('content')
<div class="content-wrapper">

	<!-- Page header -->
	<div class="page-header page-header-light">
		<div class="page-header-content header-elements-md-inline">
			<div class="page-title d-flex">
				<a href="index.php" class="breadcrumb-item"><i class="icon-home2 mr-2"></i>Admin Panel</a>
				<span class="breadcrumb-item active">Add Testimonial</span>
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
					<div class="row p-3">
						<div class="col-md-6">
							<h2 class="p-3">Add Testimonial</h2>
						</div>
					</div>

					<div class="row m-2">
						<div class="col-md-12">
							<form method="POST" action="{{route('storetestimonial')}}" enctype="multipart/form-data">
								@csrf
								<label>Name</label>
								<input type="text" class="form-control" placeholder="Enter Your Name" name="heading">
								@error('heading')
									<span class="text-danger">{{$message}}</span>
								@enderror<br><br>
								<label class="mt-3">Description</label>
								<textarea class="form-control" name="dcp"></textarea>
								@error('dcp')
									<span class="text-danger">{{$message}}</span>
								@enderror<br><br>
								<label class="mt-3">Image</label>
								<input type="file" class="form-control"  name="image" required>

								<div class="row mt-3">
									<div class="col-md-3 mx-auto">
										<button type="submit" class="btn btn-outline-success w-100" name="add_testimonial">Submit</button>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
				<!-- /support tickets -->
			</div>
		</div>
	</div>
<script src="//cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>
<script>
	CKEDITOR.replace( 'dcp' );
</script>
@endsection