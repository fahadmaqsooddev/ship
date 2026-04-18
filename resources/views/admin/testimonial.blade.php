@extends('admin_layout/home')
@section('content')
<!-- Main content -->
<div class="content-wrapper">

	<!-- Page header -->
	<div class="page-header page-header-light">
		<div class="page-header-content header-elements-md-inline">
			<div class="page-title d-flex">
				<a href="index.php" class="breadcrumb-item"><i class="icon-home2 mr-2"></i>Admin Panel</a>
				<span class="breadcrumb-item active">Testimonial</span>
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

				<div class="">
					<div class="row">
						<div class="col-md-12">
							@if(Session::has('msg'))
								<p class="alert alert-success">{{Session::get('msg')}}</p>
							@endif
						</div>
					</div>
					<div class="row p-3">
						<div class="col-md-6">
							<h2 class="p-3">Testimonial</h2>
						</div>
						<div class="col-md-6 text-right">
							<a href="{{route('addtestimonial')}}" class="btn btn-outline-success">Add Testimonial</a>
						</div>
					</div>

					<div class="row m-2">

						
						@if($testimonials)
							@foreach($testimonials as $test)
								<div class="col-md-4">
									<div class="card main_card">
										<div class="card-body">
											<img src="{{asset('admin/uploads/'.$test->image)}}" style="width:100%">
											<h3 class="mt-3">{{$test->heading}}</h3>
											<p>{!!$test->description!!}</p>
											<div class="row">
												<div class="col-md-6">
													<a href="{{route('edittestimonial',['id'=>$test->id])}}" class="btn btn-outline-primary w-100">Edit</a>
												</div>
												<div class="col-md-6">
													<a href="{{route('deletetestimonial',['id'=>$test->id])}}" class="btn btn-outline-danger w-100">Trash</a>
												</div>
											</div>
										</div>
									</div>
								</div>
							@endforeach
						@endif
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