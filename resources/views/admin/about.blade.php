@extends('admin_layout/home')
@section('content')
<div class="content-wrapper">

	<!-- Page header -->
	<div class="page-header page-header-light">
		<div class="page-header-content header-elements-md-inline">
			<div class="page-title d-flex">
				<a href="index.php" class="breadcrumb-item"><i class="icon-home2 mr-2"></i>Admin Panel</a>
				<span class="breadcrumb-item active">Update About</span>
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
					@if(Session::has('msg2'))
						<div class="row p-3">
							<div class="col-md-12">
								<p class="text-center alert alert-success">{{Session::get('msg2')}}</p>
							</div>
						</div>
					@endif
					<div class="row">
						<div class="col-md-6">
							<h2 class="p-3">Update About</h2>
						</div>
					</div>
					<div class="row m-2">
						<div class="col-md-12">
							<form method="POST" action="{{route('updateabout')}}" enctype="multipart/form-data">
								@csrf
								<input type="hidden" name="id" value="{{$about->id}}">
								<label>Heading</label>
								<input type="text" name="heading" class="form-control" placeholder="Heading" style="height: 50px;"  value="{{$about->heading}}" required>

								<label class="mt-3">Description</label>
								<textarea class="form-control" name="dcp" required>{{$about->description}}</textarea>

								<label class="mt-3">Image</label>
								<input type="file" class="form-control" name="image">

								<div style="text-align:center;">
									<button  class="btn btn-success mt-3" type="submit" name="update_about" >Update</button>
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