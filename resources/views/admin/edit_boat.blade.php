@extends('admin_layout/home')
@section('content')
<div class="content-wrapper">

	<!-- Page header -->
	<div class="page-header page-header-light">
		<div class="page-header-content header-elements-md-inline">
			<div class="page-title d-flex">
				<a href="index.php" class="breadcrumb-item"><i class="icon-home2 mr-2"></i>Admin Panel</a>
				<span class="breadcrumb-item active">Edit Boat</span>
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
							<h2 class="p-3">Edit Boat</h2>
						</div>
					</div>
					<div class="row m-2">
						<div class="col-md-12">
							<form method="POST" action="{{route('updateboat')}}" enctype="multipart/form-data">
								@csrf
								<input type="hidden" name="id" value="{{$data->id}}">
								<div class="row">
									<div class="col-md-6">
										<label>Boat Heading/Title </label>
										<input type="text" class="form-control" placeholder="Boat Title" name="heading" value="{{$data->heading}}">
										@error('heading')
											<span class="text-danger">{{$message}}</span>
										@enderror
									</div>
									<div class="col-md-6">
										<label>Price Per Day ($)</label>
										<input type="number" class="form-control" placeholder="Boat Price Per Day" name="price" value="{{$data->price}}">
										@error('price')
											<span class="text-danger">{{$message}}</span>
										@enderror
									</div>
								</div>
								<div class="row mt-3">
									<div class="col-md-6">
										<label>Capacity (No of Passengers) </label>
										<input type="number" class="form-control" placeholder="Enter Capacity" name="capacity" value="{{$data->capacity}}">
										@error('capacity')
											<span class="text-danger">{{$message}}</span>
										@enderror
									</div>
									<div class="col-md-6">
										<label>Length (m)</label>
										<input type="number" class="form-control" placeholder="Enter Length" name="length" value="{{$data->length}}">
										@error('length')
											<span class="text-danger">{{$message}}</span>
										@enderror
									</div>
								</div>
								<div class="row mt-3">
									<div class="col-md-6">
										<label>Power (HP)</label>
										<input type="text" class="form-control" placeholder="Enter Boat Power" name="power" value="{{$data->power}}">
										@error('power')
											<span class="text-danger">{{$message}}</span>
										@enderror
									</div>
									<div class="col-md-6">
										<label>Image</label>
										<input type="file" class="form-control" name="file">
										@error('file')
											<span class="text-danger">{{$message}}</span>
										@enderror
									</div>
								</div>
								<div class="row mt-3">
									<div class="col-md-12">
										<label>Boat Description</label>
										<textarea class="form-control dcp" name="dcp" placeholder="Enter Description">{{$data->description}}</textarea>
										@error('dcp')
											<span class="text-danger">{{$message}}</span>
										@enderror
									</div>
								</div>
								<div class="row mt-3">
									<div class="col-md-12 mx-auto">
										<button type="submit" class="btn btn-outline-success w-100" name="add_boat">Submit</button>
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
		CKEDITOR.replace( 'dcp');
	</script>
@endsection