@extends('admin_layout/home')
@section('content')
<div class="content-wrapper">

	<!-- Page header -->
	<div class="page-header page-header-light">
		<div class="page-header-content header-elements-md-inline">
			<div class="page-title d-flex">
				<a href="dashboard.php" class="breadcrumb-item"><i class="icon-home2 mr-2"></i>Admin Panel</a>
				<span class="breadcrumb-item active">Contact</span>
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
					@if(Session::has('msg'))
						<div class="row p-3">
							<div class="col-md-12">
								<p class="alert alert-danger">{{Session::get('msg')}}</p>
							</div>
						</div>
					@endif
					<div class="row">
						<div class="col-md-6">
							<h2 class="p-3">Contact</h2>
							
						</div>
					</div>
					<div class="table-responsive">
						<table id="dtHorizontalExample" class="table table-striped table-bordered table-sm text-center" cellspacing="0" width="100%">
							<thead>

								<tr>
									<th>Id</th>
									<th>UserName</th>
									<th>Email</th>
									<th>Subject</th>
									<th>Message</th>
									<th>Delete</th>
								</tr>
							</thead>
							<tbody>
								@if($contact)
									@foreach($contact as $key=>$con)
										<tr>
											<td>{{$key+1}}</td>
											<td>{{$con->name}}</td>
											<td>{{$con->email}}</td>
											<td>{{$con->subject}}</td>
											<td>{{$con->message}}</td>
											<td><a href="{{route('delcontact',['id'=>$con->id])}}" class="btn btn-outline-danger"><i class="fas fa-trash"></i></a></td>	
										</tr>
									@endforeach
								@endif
							</tbody>
						</table>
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
</script>
@endsection

