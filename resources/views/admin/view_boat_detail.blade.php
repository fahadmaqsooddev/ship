@extends('admin_layout/home')
@section('content')
<div class="content-wrapper">

	<!-- Page header -->
	<div class="page-header page-header-light">
		<div class="page-header-content header-elements-md-inline">
			<div class="page-title d-flex">
				<a href="index.php" class="breadcrumb-item"><i class="icon-home2 mr-2"></i>Admin Panel</a>
				<span class="breadcrumb-item active">Add Boat</span>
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
				<div class="card main_card p-3">
					<div class="row ">
						<div class="col-md-6 col-12">
							<h3>Boat Detail</h3>
						</div>
					</div>
					<div class="row">
						<div class="col-md-3">
						</div>
						<div class="col-md-6">
							<img src="{{asset('admin/uploads/'.$data->image)}}" style="width:100%;height:300px">
						</div>
						<div class="col-md-3">
						</div>
					</div>
					<div class="row mt-5 p-3">
						<div class="col-md-6">
							<h5>Capacity (Number of Passengers) : {{$data->capacity}}</h5>
							<h5>Power : {{$data->power}} (HP)</h5>
						</div>
						<div class="col-md-6">
							<h5>Length : {{$data->length}} (m)</h5>
							<h5>Price Per Day : {{$data->price}} $</h5>
						</div>
					</div>
					@if($recs)
						<h3>Boat Images</h3>
						<div class="row">
							@foreach($recs as $rec)
								<div class="col-md-4 col-12 mt-3">
									<img src="{{asset('admin/uploads/'.$rec->image)}}" style="width:100%;height:150px">
									<a href="{{ route('deleteimage', ['id' => $rec->id]) }}" class="btn btn-outline-success mt-2 btn-sm">Delete</a>
								</div>
							@endforeach
						</div>
					@endif
					@if($recs2 && $recs2!="")
						<h3 class="mt-3">Boat Features</h3>
						<table class="table table-hover table-striped table-bordered">
							<tr>
								<td>#</td>
								<td>Feature</td>
								<td>Action</td>
							</tr>
							@foreach($recs2 as $key=>$rec2)
								<tr>
									<td>{{$key+1}}</td>
									<td>{{$rec2->name}}</td>
									<td><a href="{{ route('deletefeature', ['id' => $rec2->id]) }}" class="btn btn-outline-success mt-2 btn-sm">Delete</td>
								</tr>
							@endforeach
						</table>
					@endif
				</div>
				<!-- /support tickets -->
			</div>
		</div>
	</div>	
<script src="//cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>
<script>
    jQuery(document).ready(function($) {
        var i = 1; // Initialize i outside the click event handler

        $("#add-input-button").click(function() {
            // Create a new HTML element using a template string
            var newInput = `
                <div class='col-md-6' style='margin-top:20px' id="box_${i}">
                    <input type='text' name="features[]" class='form-control' placeholder='Feature' required>
                    <button class='btn btn-primary mt-2' type='button' onclick="remove(${i})">Remove</button>
                </div>
            `;
            // Convert the HTML string into a jQuery object
            var newInputElem = $(newInput);
            // Append the input and remove button to the container
            $("#input-container").append(newInputElem);

            i = i + 1; // Increment i
        });
    });
</script>
<script>
    function remove(id){
        $("#box_"+id).remove();
    }
</script>
	<script>
		CKEDITOR.replace( 'dcp');
	</script>
@endsection