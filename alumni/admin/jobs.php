<?php include('db_connect.php');?>

<div class="container-fluid">
	<div class="row">
        <div class="col-lg-12">
            <h3>Jobs List</h3>
            <hr>
        </div>
    </div>
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header d-flex justify-content-between align-items-center">
					<b>List of Available Job Openings</b>
					<button class="btn btn-primary btn-sm" type="button" id="new_career">
						<i class="fa fa-plus"></i> New Job Post
                    </button>
				</div>
				<div class="card-body">
					<table class="table table-hover">
						<thead>
							<tr>
								<th class="text-center">#</th>
								<th>Company</th>
								<th>Job Title</th>
								<th>Posted By</th>
								<th class="text-center">Action</th>
							</tr>
						</thead>
						<tbody>
							<?php 
							$i = 1;
							$jobs = $conn->query("SELECT c.*,u.name from careers c inner join users u on u.id = c.user_id order by id desc");
							while($row=$jobs->fetch_assoc()):
							?>
							<tr>
								<td class="text-center"><?php echo $i++ ?></td>
								<td><p><b><?php echo ucwords($row['company']) ?></b></p></td>
								<td><p><b><?php echo ucwords($row['job_title']) ?></b></p></td>
								<td><p><b><?php echo ucwords($row['name']) ?></b></p></td>
								<td class="text-center">
                                    <button class="btn btn-sm btn-outline-info view_career" type="button" data-id="<?php echo $row['id'] ?>" title="View Job"><i class="fa fa-eye"></i></button>
									<button class="btn btn-sm btn-outline-primary edit_career" type="button" data-id="<?php echo $row['id'] ?>" title="Edit Job"><i class="fa fa-edit"></i></button>
									<button class="btn btn-sm btn-outline-danger delete_career" type="button" data-id="<?php echo $row['id'] ?>" title="Delete Job"><i class="fa fa-trash"></i></button>
								</td>
							</tr>
							<?php endwhile; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	// This function is called by the confirmation modal.
	function delete_career($id){
		start_load();
		$.ajax({
			url:'ajax.php?action=delete_career',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success');
					setTimeout(function(){
						location.reload();
					},1500);
				}
			}
		});
	}

	$(document).ready(function(){
		// Initialize DataTables using the modern syntax
		var table = $('table').DataTable();

		// Click handler for the 'New' button
		$('#new_career').click(function(){
			uni_modal("New Job Post", "manage_career.php", 'mid-large');
		});

		// Use the DataTables API for event handling on dynamic buttons
		table.on('click', '.view_career', function(){
			var id = $(this).attr('data-id');
			uni_modal("Job Opportunity", "view_jobs.php?id=" + id, 'mid-large');
		});

		table.on('click', '.edit_career', function(){
			var id = $(this).attr('data-id');
			uni_modal("Manage Job Post", "manage_career.php?id=" + id, 'mid-large');
		});

		table.on('click', '.delete_career', function(){
			var id = $(this).attr('data-id');
			_conf("Are you sure you want to delete this job post?", "delete_career", [id]);
		});
	});
</script>