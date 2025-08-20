<?php include('db_connect.php');?>

<style>
    /* The styles for the table and its components are the same as the admin/alumni.php page.
    This ensures a consistent look and feel across your admin panel.
    */
    .table thead th {
        background-color: #f8f9fa;
        color: #495057;
        font-weight: 600;
        border-bottom: 2px solid #dee2e6;
        vertical-align: middle;
    }

    .table td, .table th {
        vertical-align: middle;
        padding: 0.85rem;
    }

    .table tbody tr:hover {
        background-color: #f1f1f1;
    }

    /* Styling for the DataTables plugin controls */
    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .dataTables_length select {
        border-radius: 0.5rem;
        padding: 0.375rem 0.75rem;
        border: 1px solid #ced4da;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 50% !important; margin: 0 5px;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #0b6b3a !important; border-color: #0b6b3a !important; color: #fff !important;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <h3>Manage Courses</h3>
            <hr>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <form action="" id="manage-course">
                <div class="card">
                    <div class="card-header">
                        <b>Course Form</b>
                    </div>
                    <div class="card-body">
                        <input type="hidden" name="id">
                        <div class="form-group">
                            <label class="control-label" for="course-input">Course Name</label>
                            <input type="text" class="form-control" id="course-input" name="course" required>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end">
                        <button class="btn btn-primary" type="submit">Save</button>
                        <button class="btn btn-secondary ml-2" type="button" onclick="$('#manage-course').get(0).reset(); $('#manage-course [name=\'id\']').val('')">Cancel</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <b>List of Courses</b>
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Course</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $i = 1;
                            $course = $conn->query("SELECT * FROM courses order by course asc");
                            while($row=$course->fetch_assoc()):
                            ?>
                            <tr>
                                <td class="text-center"><?php echo $i++ ?></td>
                                <td>
                                    <p><b><?php echo $row['course'] ?></b></p>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary edit_course" type="button" data-id="<?php echo $row['id'] ?>" data-course="<?php echo $row['course'] ?>" title="Edit Course"><i class="fa fa-edit"></i></button>
                                    <button class="btn btn-sm btn-outline-danger delete_course" type="button" data-id="<?php echo $row['id'] ?>" title="Delete Course"><i class="fa fa-trash"></i></button>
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
    // Your original JavaScript functionality remains the same.
    $(document).ready(function(){
        $('table').dataTable();
    });

    // Reset the ID field when the form is reset
    function resetForm() {
        $('#manage-course').get(0).reset();
        $('#manage-course [name="id"]').val('');
    }

    $('#manage-course').submit(function(e){
        e.preventDefault();
        start_load();
        $.ajax({
            url:'ajax.php?action=save_course',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            success:function(resp){
                if(resp == 1){
                    alert_toast("Data successfully added", 'success');
                } else if(resp == 2){
                    alert_toast("Data successfully updated", 'success');
                }
                setTimeout(function(){
                    location.reload();
                }, 1500);
            }
        });
    });

    $('.edit_course').click(function(){
        start_load();
        var form = $('#manage-course');
        form.get(0).reset();
        form.find("[name='id']").val($(this).data('id'));
        form.find("[name='course']").val($(this).data('course'));
        end_load();
    });

    $('.delete_course').click(function(){
        _conf("Are you sure you want to delete this course?", "delete_course", [$(this).data('id')]);
    });

    function delete_course($id){
        start_load();
        $.ajax({
            url:'ajax.php?action=delete_course',
            method:'POST',
            data:{id: $id},
            success:function(resp){
                if(resp == 1){
                    alert_toast("Data successfully deleted", 'success');
                    setTimeout(function(){
                        location.reload();
                    }, 1500);
                }
            }
        });
    }
</script>