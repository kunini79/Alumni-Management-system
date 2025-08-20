<?php include('db_connect.php'); ?>

<style>
    /* These styles are consistent with the other admin pages */
    .table thead th {
        background-color: #f8f9fa;
        color: #495057;
        font-weight: 600;
        border-bottom: 2px solid #dee2e6;
        vertical-align: middle;
    }

    .table td,
    .table th {
        vertical-align: middle;
        padding: 0.85rem;
    }

    .table tbody tr:hover {
        background-color: #f1f1f1;
    }

    /* Modern badges for user types */
    .badge {
        padding: 0.5em 0.85em;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .badge-danger { background-color: #f8d7da; color: #721c24; }
    .badge-primary { background-color: #cce5ff; color: #004085; }
    .badge-success { background-color: #d4edda; color: #155724; }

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
            <h3>Manage Users</h3>
            <hr>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <b>List of Users</b>
                    <button class="btn btn-primary btn-sm" id="new_user"><i class="fa fa-plus"></i> New User</button>
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Name</th>
                                <th>Username</th>
                                <th class="text-center">Type</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $type = array("", "Admin", "Staff", "Alumnus/Alumna");
                            $users = $conn->query("SELECT * FROM users order by name asc");
                            $i = 1;
                            while ($row = $users->fetch_assoc()):
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $i++ ?></td>
                                    <td>
                                        <p><b><?php echo ucwords($row['name']) ?></b></p>
                                    </td>
                                    <td>
                                        <p><?php echo $row['username'] ?></p>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                            // Assign a specific badge color to each user type
                                            $badge_class = 'badge-secondary';
                                            if ($row['type'] == 1) $badge_class = 'badge-danger';   // Admin
                                            if ($row['type'] == 2) $badge_class = 'badge-primary'; // Staff
                                            if ($row['type'] == 3) $badge_class = 'badge-success';  // Alumnus
                                        ?>
                                        <span class="badge <?php echo $badge_class ?> rounded-pill"><?php echo $type[$row['type']] ?></span>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary edit_user" type="button" data-id="<?php echo $row['id'] ?>" title="Edit User"><i class="fa fa-edit"></i></button>
                                        <button class="btn btn-sm btn-outline-danger delete_user" type="button" data-id="<?php echo $row['id'] ?>" title="Delete User"><i class="fa fa-trash"></i></button>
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
    $(document).ready(function() {
        $('table').dataTable();
    });

    $('#new_user').click(function() {
        uni_modal('New User', 'manage_user.php');
    });

    $('.edit_user').click(function() {
        uni_modal('Edit User', 'manage_user.php?id=' + $(this).attr('data-id'));
    });

    $('.delete_user').click(function() {
        _conf("Are you sure you want to delete this user?", "delete_user", [$(this).attr('data-id')]);
    });

    function delete_user($id) {
        start_load();
        $.ajax({
            url: 'ajax.php?action=delete_user',
            method: 'POST',
            data: { id: $id },
            success: function(resp) {
                if (resp == 1) {
                    alert_toast("Data successfully deleted", 'success');
                    setTimeout(function() {
                        location.reload();
                    }, 1500);
                }
            }
        });
    }
</script>