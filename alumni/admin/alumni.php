<?php include('db_connect.php');?>
<div class="container-fluid">
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header d-flex justify-content-between align-items-center">
					<b>List of Alumni</b>
					<a class="btn btn-primary btn-sm" href="index.php?page=manage_alumni" id="new_alumni">
						<i class="fa fa-plus"></i> New Entry
					</a>
				</div>
				<div class="card-body">
					<table class="table table-hover">
						<thead>
							<tr>
								<th class="text-center">#</th>
								<th class="text-center">Avatar</th>
								<th>Name</th>
								<th>Course Graduated</th>
								<th class="text-center">Status</th>
								<th class="text-center">Action</th>
							</tr>
						</thead>
                        
                        <tbody>
    <?php 
    $i = 1;
    $alumni = $conn->query("SELECT a.*,c.course,Concat(a.lastname,', ',a.firstname,' ',a.middlename) as name from alumnus_bio a inner join courses c on c.id = a.course_id order by Concat(a.lastname,', ',a.firstname,' ',a.middlename) asc");
    while($row=$alumni->fetch_assoc()):
        
        // This logic now includes a class variable
        $avatar_path = 'assets/uploads/'.$row['avatar'];
        $logo_path = '../assets/img/logo.png';
        $image_to_display = $logo_path;
        $image_class = 'is-logo'; // Default to the logo class

        if (!empty($row['avatar']) && file_exists($avatar_path)) {
            $image_to_display = $avatar_path;
            $image_class = ''; // Use no extra class for real photos
        }
    ?>
    <tr>
        <td class="text-center"><?php echo $i++ ?></td>
        <td class="text-center">
            <img src="<?php echo $image_to_display ?>" class="avatar-sm <?php echo $image_class ?>" alt="Avatar">
        </td>
        <td><p><b><?php echo ucwords($row['name']) ?></b></p></td>
        <td><p><b><?php echo $row['course'] ?></b></p></td>
        <td class="text-center">
            <?php if($row['status'] == 1): ?>
                <span class="badge badge-success rounded-pill">Verified</span>
            <?php else: ?>
                <span class="badge badge-secondary rounded-pill">Not Verified</span>
            <?php endif; ?>
        </td>
        <td class="text-center">
            <button class="btn btn-sm btn-outline-primary view_alumni" type="button" data-id="<?php echo $row['id'] ?>" title="View Details"><i class="fa fa-eye"></i></button>
            <button class="btn btn-sm btn-outline-danger delete_alumni" type="button" data-id="<?php echo $row['id'] ?>" title="Delete Record"><i class="fa fa-trash"></i></button>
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
	function delete_alumni($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_alumni',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){ location.reload() },1500)
				}
			}
		})
	}
	$(document).ready(function(){
		var table = $('table').DataTable();
		table.on('click', '.view_alumni', function () {
			var id = $(this).attr('data-id');
			uni_modal("Alumni Bio", "view_alumni.php?id=" + id, 'mid-large');
		});
		table.on('click', '.delete_alumni', function () {
			var id = $(this).attr('data-id');
			_conf("Are you sure you want to delete this alumni record?", "delete_alumni", [id]);
		});
	});
</script>