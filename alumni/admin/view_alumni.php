<?php 
include 'db_connect.php'; 
// Check if the ID is set in the URL
if(isset($_GET['id'])){
    // Fetch data for the specific alumnus, joining with the courses table to get the course name
    $qry = $conn->query("SELECT a.*, c.course, CONCAT(a.lastname,', ',a.firstname,' ',a.middlename) as name 
                         FROM alumnus_bio a 
                         INNER JOIN courses c ON c.id = a.course_id 
                         WHERE a.id= ".$_GET['id']);
    // Convert the query result into an associative array
    foreach($qry->fetch_array() as $k => $val){
        $$k = $val;
    }
}
?>

<style>
    /* Styles for a clean, readable details view */
    .alumni-details {
        padding: 1rem;
    }
    .alumni-avatar {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #dee2e6;
    }
    dl dt {
        font-weight: 600;
        color: #495057;
    }
    dl dd {
        margin-bottom: 0.75rem;
        color: #6c757d;
    }
</style>

<div class="container-fluid alumni-details">
    <div class="row">
        <div class="col-md-4 text-center">
            <?php
                // Fallback logic for missing avatars
                $avatar_path = 'assets/uploads/'.$avatar;
                $logo_path = '../assets/img/logo.png';
                $image_to_display = $logo_path;
                if (!empty($avatar) && file_exists($avatar_path)) {
                    $image_to_display = $avatar_path;
                }
            ?>
            <img src="<?php echo $image_to_display ?>" class="alumni-avatar" alt="Avatar">
        </div>
        <div class="col-md-8">
            <dl>
                <dt>Name:</dt>
                <dd><?php echo ucwords($name) ?></dd>
                <dt>Course:</dt>
                <dd><?php echo $course ?></dd>
                <dt>Batch:</dt>
                <dd><?php echo $batch ?></dd>
                <dt>Email:</dt>
                <dd><?php echo $email ?></dd>
                <dt>Current Status / Connected To:</dt>
                <dd><?php echo html_entity_decode($connected_to) ?></dd>
            </dl>
        </div>
    </div>
    <hr>
    <div class="row">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <strong>Verification Status:</strong> 
                <?php if($status == 1): ?>
                    <span class="badge badge-success">Verified</span>
                <?php else: ?>
                    <span class="badge badge-secondary">Not Verified</span>
                <?php endif; ?>
            </div>
            <?php if($status == 0): ?>
                <button type="button" class="btn btn-primary" id="verify_alumni">Verify Alumnus</button>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="modal-footer display-_nenone">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
</div>

<script>
    // Handle the click event for the verify button
    $('#verify_alumni').click(function(){
        _conf("Are you sure you want to verify this alumnus?", "verify", ["<?php echo $id ?>"]);
    });

    // This function will be called if you confirm the action
    function verify($id){
        start_load();
        $.ajax({
            url: 'ajax.php?action=verify_alumni',
            method: 'POST',
            data: {id: $id},
            success: function(resp){
                if(resp == 1){
                    alert_toast("Alumnus successfully verified.", 'success');
                    setTimeout(function(){
                        location.reload();
                    }, 1500);
                }
            }
        });
    }
</script>