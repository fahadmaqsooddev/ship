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
				<div class="card main_card">
					<div class="row p-3">
						<div class="col-md-6">
							<h2 class="p-3">Add Boat</h2>
						</div>
					</div>
					<div class="row m-2">
						<div class="col-md-12">
							<form method="POST" action="{{route('storeboat')}}" enctype="multipart/form-data">
								@csrf
								<div class="row">
									<div class="col-md-6">
										<label>Boat Heading/Title </label>
										<input type="text" class="form-control" placeholder="Boat Title" name="heading" value="{{old('heading')}}">
										@error('heading')
											<span class="text-danger">{{$message}}</span>
										@enderror
									</div>
									<div class="col-md-6">
										<label>Price Per Day ($)</label>
										<input type="number" class="form-control" placeholder="Boat Price Per Day" name="price" value="{{old('price')}}">
										@error('price')
											<span class="text-danger">{{$message}}</span>
										@enderror
									</div>
								</div>
								<div class="row mt-3">
									<div class="col-md-6">
										<label>Capacity (No of Passengers) </label>
										<input type="number" class="form-control" placeholder="Enter Capacity" name="capacity" value="{{old('capacity')}}">
										@error('capacity')
											<span class="text-danger">{{$message}}</span>
										@enderror
									</div>
									<div class="col-md-6">
										<label>Length (m)</label>
										<input type="number" class="form-control" placeholder="Enter Length" name="length" value="{{old('length')}}">
										@error('length')
											<span class="text-danger">{{$message}}</span>
										@enderror
									</div>
								</div>
								<div class="row mt-3">
									<div class="col-md-6">
										<label>Power (HP)</label>
										<input type="text" class="form-control" placeholder="Enter Boat Power" name="power" value="{{old('power')}}">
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
										<textarea class="form-control dcp" name="dcp" placeholder="Enter Description" value="{{old('dcp')}}"></textarea>
										@error('dcp')
											<span class="text-danger">{{$message}}</span>
										@enderror
									</div>
								</div>
								<div class="row mt-3">
									<div class="col-md-12">
										<label>Multiple Images</label>
										<input type="file" name="images[]" placeholder="Multiple Images" multiple>
										@error('images')
											<span class="text-danger">{{$message}}</span>
										@enderror
									</div>
								</div>
								<div class="row mt-3">
                                    <div class="col-md-6">
                                    	<label><b>Features</b></label>
                                    </div>
                                    <div class="col-md-6">
                                        <button id="add-input-button" type="button" class="btn btn-primary float-right">Add Feature</button>
                                    </div>
                                </div>
                                <div class="row" id="input-container">
                                   
                                </div>
								<div class="row mt-3">
									<div class="col-md-2">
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