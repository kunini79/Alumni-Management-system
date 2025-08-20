<?php
include('db_connect.php');

// --- 1. Fetch Live Data from the Database ---

// Get total number of alumni
$alumni_count = $conn->query("SELECT COUNT(id) as count FROM alumnus_bio")->fetch_assoc()['count'];

// Get total number of forum topics
$forum_count = $conn->query("SELECT COUNT(id) as count FROM forum_topics")->fetch_assoc()['count'];

// Get total number of job postings
$job_count = $conn->query("SELECT COUNT(id) as count FROM careers")->fetch_assoc()['count'];

// Get total number of UPCOMING events (schedule is in the future)
$event_count = $conn->query("SELECT COUNT(id) as count FROM events WHERE schedule >= NOW()")->fetch_assoc()['count'];

// Get the count and list of alumni pending verification (status = 0)
$pending_count = $conn->query("SELECT COUNT(id) as count FROM alumnus_bio WHERE status = 0")->fetch_assoc()['count'];
$pending_list = $conn->query("SELECT *, CONCAT(lastname,', ',firstname,' ',middlename) as name FROM alumnus_bio WHERE status = 0 ORDER BY date_created DESC LIMIT 5");

?>

<style>
    .stat-card {
        border-radius: 0.75rem;
        border: 1px solid #e9ecef;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 2rem rgba(0,0,0,0.08) !important;
    }
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
    }
    .stat-icon.bg-light-primary { background-color: #e7f0ff; color: #0b6b3a; }
    .stat-icon.bg-light-success { background-color: #e5f7f0; color: #28a745; }
    .stat-icon.bg-light-info { background-color: #e4f6f8; color: #17a2b8; }
    .stat-icon.bg-light-warning { background-color: #fff8e5; color: #ffc107; }
    .stat-icon.bg-light-danger { background-color: #ffe7e8; color: #dc3545; }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <h3>Welcome, <?php echo $_SESSION['login_name']; ?>!</h3>
            <p class="text-muted">Here is a summary of your alumni community.</p>
            <hr>
        </div>
    </div>

    <div class="row">
        <div class="col-xl col-md-6 mb-4">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-light-primary mr-3"><i class="fa fa-users"></i></div>
                    <div>
                        <h3 class="font-weight-bold mb-0"><?php echo $alumni_count; ?></h3>
                        <p class="text-muted mb-0">Total Alumni</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl col-md-6 mb-4">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-light-info mr-3"><i class="fa fa-comments"></i></div>
                    <div>
                        <h3 class="font-weight-bold mb-0"><?php echo $forum_count; ?></h3>
                        <p class="text-muted mb-0">Forum Discussions</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl col-md-6 mb-4">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-light-success mr-3"><i class="fa fa-briefcase"></i></div>
                    <div>
                        <h3 class="font-weight-bold mb-0"><?php echo $job_count; ?></h3>
                        <p class="text-muted mb-0">Posted Jobs</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl col-md-6 mb-4">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-light-warning mr-3"><i class="fa fa-calendar-alt"></i></div>
                    <div>
                        <h3 class="font-weight-bold mb-0"><?php echo $event_count; ?></h3>
                        <p class="text-muted mb-0">Upcoming Events</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl col-md-6 mb-4">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-light-danger mr-3"><i class="fa fa-user-clock"></i></div>
                    <div>
                        <h3 class="font-weight-bold mb-0"><?php echo $pending_count; ?></h3>
                        <p class="text-muted mb-0">Pending Verifications</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <b>New Alumni Awaiting Verification</b>
                    <span class="badge badge-danger badge-pill p-2"><?php echo $pending_count ?> Pending</span>
                </div>
                <div class="card-body">
                    <?php if($pending_list->num_rows > 0): ?>
                    <table class="table table-hover">
                        <thead><tr><th>Name</th><th>Email</th><th>Date Registered</th><th class="text-center">Action</th></tr></thead>
                        <tbody>
                            <?php while($row = $pending_list->fetch_assoc()): ?>
                            <tr>
                                <td><b><?php echo ucwords($row['name']) ?></b></td>
                                <td><?php echo $row['email'] ?></td>
                                <td><?php echo date("F d, Y", strtotime($row['date_created'])) ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary view_alumni" type="button" data-id="<?php echo $row['id'] ?>">View & Verify</button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                        <p class="text-center text-muted mt-3">No new users are currently awaiting verification. Great job!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // This script makes the "View & Verify" buttons in the new panel work
    $('.view_alumni').click(function(){
        uni_modal("Alumni Bio", "view_alumni.php?id=" + $(this).attr('data-id'), 'mid-large');
    });
</script>