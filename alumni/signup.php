<?php include 'admin/db_connect.php'; ?>
<style>
    .masthead { min-height: 23vh !important; height: 23vh !important; }
    .masthead:before { min-height: 23vh !important; height: 23vh !important; }
    #cimg { max-height: 15vh; max-width: 15vh; object-fit: cover; border-radius: 50%; }
</style>

<header class="masthead">
    <div class="container-fluid h-100">
        <div class="row h-100 align-items-center justify-content-center text-center">
            <div class="col-lg-8 align-self-end mb-4 page-title">
                <h3 class="text-white">Create Account</h3>
                <hr class="divider my-4" />
            </div>
        </div>
    </div>
</header>

<div class="container mt-3 pt-2">
    <div class="col-lg-12">
        <div class="card mb-4">
            <div class="card-body">
                <form action="" id="create_account">
                    <h4>Personal Information</h4>
                    <hr>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="firstname" class="control-label">First Name</label>
                            <input type="text" class="form-control" name="firstname" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="middlename" class="control-label">Middle Name</label>
                            <input type="text" class="form-control" name="middlename">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="lastname" class="control-label">Last Name</label>
                            <input type="text" class="form-control" name="lastname" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="gender" class="control-label">Gender</label>
                            <select class="custom-select" name="gender" required>
                                <option>Male</option>
                                <option>Female</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="batch" class="control-label">Batch (Year)</label>
                            <input type="text" class="form-control" name="batch" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="course_id" class="control-label">Course Graduated</label>
                            <select class="custom-select select2" name="course_id" required>
                                <option value=""></option>
                                <?php 
                                $course = $conn->query("SELECT * FROM courses order by course asc");
                                while($row=$course->fetch_assoc()):
                                ?>
                                <option value="<?php echo $row['id'] ?>"><?php echo $row['course'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="connected_to" class="control-label">Current Work / Status (e.g., "Software Engineer at Google")</label>
                        <textarea name="connected_to" id="connected_to" cols="30" rows="3" class="form-control"></textarea>
                    </div>

                    <h4 class="mt-4">Account Credentials</h4>
                    <hr>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="email" class="control-label">Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="password" class="control-label">Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                    </div>

                    <div class="form-group d-flex justify-content-center">
                        <div>
                            <label for="img" class="control-label">Avatar</label>
                            <input type="file" class="form-control-file" name="img" onchange="displayImg(this,$(this))">
                            <img src="" alt="" id="cimg" class="mt-2">
                        </div>
                    </div>

                    <div id="msg" class="mt-3"></div>
                    <hr class="divider">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <button class="btn btn-primary">Create Account</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $('.select2').select2({
        placeholder:"Please Select Here",
        width:"100%"
    });
    function displayImg(input,_this) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#cimg').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    $('#create_account').submit(function(e){
        e.preventDefault();
        start_load();
        $('#msg').html('');
        $.ajax({
            url:'admin/ajax.php?action=signup',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            success:function(resp){
                if(resp == 1){
                    location.replace('index.php');
                } else if(resp == 2){
                    $('#msg').html('<div class="alert alert-danger">Email already exists.</div>');
                    end_load();
                } else {
                    $('#msg').html('<div class="alert alert-danger">' + resp + '</div>');
                    end_load();
                }
            }
        });
    });
</script>