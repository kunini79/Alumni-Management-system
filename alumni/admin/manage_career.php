<?php include('db_connect.php');?>

<div class="container-fluid">
	<div class="row">
        <div class="col-lg-12">
            <h3>Manage Job Openings</h3>
            <hr>
        </div>
    </div>
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header d-flex justify-content-between align-items-center">
					<b>List of Job Openings</b>
                    <a class="btn btn-primary btn-sm" href="index.php?page=manage_career" id="new_career">
						<i class="fa fa-plus"></i> New Job Post
					</a>
				</div>
				<div class="card-body">
					<table class="table table-hover">
						<thead>
							<tr>
								<th class="text-center">#</th>
								<th>Company</th>
								<th>Job Title</th>
								<th>Location</th>
								<th class="text-center">Action</th>
							</tr>
						</thead>
						<tbody>
							<?php 
							$i = 1;
							$careers = $conn->query("SELECT * FROM careers order by id desc");
							while($row=$careers->fetch_assoc()):
							?>
							<tr>
								<td class="text-center"><?php echo $i++ ?></td>
								<td><p><b><?php echo ucwords($row['company']) ?></b></p></td>
								<td><p><b><?php echo ucwords($row['job_title']) ?></b></p></td>
								<td><p><?php echo $row['location'] ?></p></td>
								<td class="text-center">
									<a class="btn btn-sm btn-outline-primary" href="index.php?page=manage_career&id=<?php echo $row['id'] ?>" title="Edit Job"><i class="fa fa-edit"></i></a>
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
		$('table').DataTable();

		$('.delete_career').click(function(){
			_conf("Are you sure you want to delete this job post?","delete_career",[$(this).attr('data-id')]);
		});
	});
</script>