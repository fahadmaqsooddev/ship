<?php
include('database.php');
include("header.php");
include("sidebar.php");
$query="SELECT * from booking";
$recs=db::getRecords($query);
?>
<html>
<head>
	<style>
		.dtHorizontalExampleWrapper {
			max-width: 600px;
			margin: 0 auto;
		}
		#dtHorizontalExample th, td {
			white-space: nowrap;
		}
		table.dataTable thead .sorting:after,
		table.dataTable thead .sorting:before,
		table.dataTable thead .sorting_asc:after,
		table.dataTable thead .sorting_asc:before,
		table.dataTable thead .sorting_asc_disabled:after,
		table.dataTable thead .sorting_asc_disabled:before,
		table.dataTable thead .sorting_desc:after,
		table.dataTable thead .sorting_desc:before,
		table.dataTable thead .sorting_desc_disabled:after,
		table.dataTable thead .sorting_desc_disabled:before {
			bottom: .5em;
		}
		.text{
			color: white
		}
	</style>

	<script>
		$(document).ready(function () {
			$('#dtHorizontalExample').DataTable({
				"scrollX": true
			});
			$('.dataTables_length').addClass('bs-select');
		});
	</script>

</head>
</html>
<!-- Main content -->
<div class="content-wrapper">
	<!-- Page header -->
	<div class="page-header page-header-light">
		<div class="page-header-content header-elements-md-inline">
			<div class="page-title d-flex">
				<a href="dashboard.php" class="breadcrumb-item"><i class="icon-home2 mr-2"></i>Admin Panel</a>
				<span class="breadcrumb-item active">Bookings</span>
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
							<h2 class="p-3">Bookings</h2>
						</div>
						<div class="col-md-6 mt-2">
							<a href="completed_orders.php" class="btn btn-primary float-right">Completed Bookings</a>
						</div>
					</div>
					<div class="table-responsive">
						<table id="dtHorizontalExample" class="table table-striped table-bordered table-sm text-center" cellspacing="0" width="100%">
							<thead>
								<tr>
								    <th>#</th>
									<th>Customer Name</th>
									<th>Customer Email</th>
									<th>Phone Number</th>
									<th>Duration</th>
									<th>Location</th>
									<th>Price</th>
								</tr>
							</thead>
							<tbody>
								<?php
								if($recs)
								{
								    $i=1;
									foreach($recs as $rec)
									{ ?>
									   
										<tr>
										    <td>
										        <?php echo $i; ?>
										    </td>
											<td>
											    <?php  
											        echo $rec['username']; 
											    ?>
											</td>
											<td>
											    <?php  
											        echo $rec['email']; 
											    ?>
											</td>
											<td>
											    <?php  
											        echo $rec['address'];
											    ?>
											</td>
											<td>
											    <?php  
											        $dateParts = explode(" - ", $rec['date']);
													if (count($dateParts) === 2) {
													    $startDate = date_create_from_format("m/d/Y", $dateParts[0]);
													    $endDate = date_create_from_format("m/d/Y", $dateParts[1]);

													    if ($startDate !== false && $endDate !== false) {
													        $formattedStartDate = $startDate->format("d F Y");
													        $formattedEndDate = $endDate->format("d F Y");

													        $formattedDateRange = $formattedStartDate . " - " . $formattedEndDate;
													        echo $formattedDateRange; // Output: 24 August 2023 - 30 August 2023
													    } 
													}
											    ?>
											</td>
											<td>
											    <?php  
											        echo $rec['location']; 
											    ?>
											</td>
											<td>
												$
											    <?php  
											        echo $rec['price']; 
											    ?>
											</td>
										</tr>
											<?php
											$i++;
										}
									}
									?>
								</tbody>
							</table>
						</div>
					</div>
					<!-- /support tickets -->
				</div>
			</div>
		</div>
		<script type="text/javascript">
			$('.common').bootstrapToggle({
				on: 'Active',
				off: 'Deactive',
				onstyle: 'success',
				offstyle: 'danger'
			});
			function hello(sid){
				$(document).ready(function(){
					if($("#status_"+sid).prop('checked'))
					{
						$(".hidden_status").val('1');
						var w=$(".hidden_status").val();
					}
					else
					{
						$('.hidden_status').val('0');
						var w=$(".hidden_status").val();
					}
					$.ajax({
						url:'user_status.php',
						type:'POST',
						data: {status:w,id:sid},
						success:function(data){
							console.log(data);
						}
					});
				});
			}
		</script>
		<script>
			function deleteit(){
				return(confirm("The record will be deleted permanently. Do you really want to continue?"));
			}
			function editit(){
				return(confirm("Do you want to edit?"));
			}
		</script>
		<?php
		include("footer.php");            
	?>