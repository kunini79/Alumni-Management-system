<?php
include 'db_connect.php';
// This PHP block checks if an ID is in the URL to pre-fill the form for editing.
if(isset($_GET['id'])){
    $qry = $conn->query("SELECT * FROM alumnus_bio where id= ".$_GET['id']);
    foreach($qry->fetch_array() as $k => $val){
        $$k=$val;
    }
}
?>
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <b><?php echo isset($id) ? "Edit Alumnus" : "New Alumnus Entry" ?></b>
        </div>
        <div class="card-body">
            <form action="" id="manage-alumni">
                <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="lastname" class="control-label">Last Name</label>
                            <input type="text" class="form-control" id="lastname" name="lastname" value="<?php echo isset($lastname) ? $lastname:'' ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="firstname" class="control-label">First Name</label>
                            <input type="text" class="form-control" id="firstname" name="firstname" value="<?php echo isset($firstname) ? $firstname:'' ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="middlename" class="control-label">Middle Name</label>
                            <input type="text" class="form-control" id="middlename" name="middlename" value="<?php echo isset($middlename) ? $middlename:'' ?>">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="gender" class="control-label">Gender</label>
                            <select name="gender" id="gender" class="custom-select">
                                <option <?php echo isset($gender) && $gender == 'Male' ? 'selected' : '' ?>>Male</option>
                                <option <?php echo isset($gender) && $gender == 'Female' ? 'selected' : '' ?>>Female</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="batch" class="control-label">Batch (Year)</label>
                            <input type="text" class="form-control" id="batch" name="batch" value="<?php echo isset($batch) ? $batch:'' ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="course_id" class="control-label">Course Graduated</label>
                            <select name="course_id" id="course_id" class="custom-select select2">
                                <option value=""></option>
                                <?php 
                                $course = $conn->query("SELECT * FROM courses order by course asc");
                                while($row=$course->fetch_assoc()):
                                ?>
                                <option value="<?php echo $row['id'] ?>" <?php echo isset($course_id) && $course_id == $row['id'] ? 'selected' : '' ?>><?php echo $row['course'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label" for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($email) ? $email:'' ?>" required>
                        </div>
                    </div>
                     <div class="col-md-6">
                        <div class="form-group">
                            <label for="connected_to" class="control-label">Current Work/Status</label>
                            <textarea name="connected_to" id="connected_to" cols="30" rows="3" class="form-control"><?php echo isset($connected_to) ? $connected_to : '' ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="customFile" class="control-label">Avatar</label>
                            <div class="custom-file">
                              <input type="file" class="custom-file-input" id="customFile" name="img" onchange="displayImg(this,$(this))">
                              <label class="custom-file-label" for="customFile">Choose file</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group d-flex justify-content-center">
                            <img src="<?php echo isset($avatar) ? 'assets/uploads/'.$avatar :'' ?>" alt="" id="cimg" class="img-fluid img-thumbnail">
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="card-footer">
            <div class="row">
                <div class="col-md-12">
                    <button class="btn btn-primary" form="manage-alumni">Save</button>
                    <button class="btn btn-secondary" type="button" onclick="location.href = 'index.php?page=alumni'">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Initialize the select2 plugin for the courses dropdown
    $('.select2').select2({
        placeholder: "Please select here",
        width: "100%"
    });

    // This function displays the image preview when you select a file
    function displayImg(input, _this) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#cimg').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // This script handles the form submission
    $('#manage-alumni').submit(function(e) {
        e.preventDefault();
        start_load();
        $.ajax({
            url: 'ajax.php?action=save_alumni',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            success: function(resp) {
                if (resp == 1) {
                    alert_toast("Data successfully saved.", 'success');
                    setTimeout(function() {
                        location.href = 'index.php?page=alumni';
                    }, 1500);
                }
            },
            error: function(err) {
                console.log(err);
                alert_toast("An error occurred.", 'danger');
                end_load();
            }
        });
    });
</script>