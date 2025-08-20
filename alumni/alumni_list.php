<?php 
include 'admin/db_connect.php'; 
?>

<style>
    /* ... all previous styles like .masthead, .search-bar, etc. remain the same ... */
    header.masthead { height: 30vh; min-height: 20rem; background-color: #343a40; background-image: linear-gradient(to bottom, rgba(33, 37, 41, 0.7), rgba(33, 37, 41, 0.7)), url(admin/assets/uploads/<?php echo $_SESSION['system']['cover_img'] ?>); background-size: cover; background-position: center; background-repeat: no-repeat; }
    .search-bar { margin-bottom: 2rem; box-shadow: 0 0.5rem 1.5rem rgba(0,0,0,0.07); border-radius: 0.75rem; }
    .alumni-card { border: none; box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1); transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out; border-radius: 0.75rem; height: 100%; cursor: pointer; }
    .alumni-card:hover { transform: translateY(-5px); box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.1); }
    
    /* STYLING FOR THE AVATAR IS UPDATED HERE */
    .alumni-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        margin: -60px auto 0; /* Pulls the avatar up */
        border: 4px solid #fff;
        background-color: #fff;
        box-shadow: 0 0.25rem 0.5rem rgba(0,0,0,0.1);
        cursor: pointer;
    }

    /* This class is for actual photos, it will crop them to fit */
    .alumni-avatar.is-photo {
        object-fit: cover;
    }

    /* This new class is for the fallback logo */
    .alumni-avatar.is-logo {
        object-fit: contain; /* This fits the logo inside without cropping */
        padding: 10px; /* Adds some space around the logo */
        background-color: #f8f9fa; /* A light background for the logo circle */
    }
    
    .alumni-card .card-body { padding-top: 1rem; }
    .alumni-card .card-title { font-weight: 700; margin-top: 1rem; margin-bottom: 0.5rem; }
    .alumni-card .card-subtitle { font-size: 0.9rem; color: #6c757d; }
    .alumni-card .info-item { font-size: 0.9rem; }
</style>

<header class="masthead">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center text-center">
            <div class="col-lg-8 align-self-end mb-4 page-title">
                <h1 class="text-white font-weight-bold">Alumni Directory</h1>
                <hr class="divider my-4" />
            </div>
        </div>
    </div>
</header>

<section class="page-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card search-bar p-3">
                    <div class="card-body">
                         <div class="row">
                            <div class="col-md-9 mb-2 mb-md-0">
                                <input type="text" class="form-control form-control-lg" id="filter" placeholder="Search by name, course, batch, etc.">
                            </div>
                            <div class="col-md-3 d-grid">
                                <button class="btn btn-primary btn-lg" id="search">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <?php
            $fpath = 'admin/assets/uploads';
            $alumni = $conn->query("SELECT a.*,c.course,Concat(a.lastname,', ',a.firstname,' ',a.middlename) as name from alumnus_bio a inner join courses c on c.id = a.course_id order by Concat(a.lastname,', ',a.firstname,' ',a.middlename) asc");
            while($row = $alumni->fetch_assoc()):
                
                // **PHP LOGIC UPDATED HERE**
                // Define paths
                $avatar_path = $fpath.'/'.$row['avatar'];
                $logo_path = 'assets/img/logo.png'; // Path to your default logo
                
                // Set default values
                $image_to_display = $logo_path;
                $avatar_class = 'is-logo';

                // Check if a real avatar exists and is a valid file
                if (!empty($row['avatar']) && file_exists($avatar_path)) {
                    $image_to_display = $avatar_path;
                    $avatar_class = 'is-photo';
                }
            ?>
            <div class="col-lg-4 col-md-6 mb-5 item" data-id="<?php echo $row['id'] ?>">
                <div class="card alumni-card text-center h-100">
                    <img src="<?php echo $image_to_display ?>" class="alumni-avatar <?php echo $avatar_class ?>" alt="Avatar">
                    <div class="card-body">
                        <h5 class="card-title filter-txt"><?php echo $row['name'] ?></h5>
                        <h6 class="card-subtitle mb-2 text-muted filter-txt"><?php echo $row['course'] ?></h6>
                        <hr class="my-3">
                        <p class="card-text info-item filter-txt"><strong>Batch:</strong> <?php echo $row['batch'] ?></p>
                        <p class="card-text info-item filter-txt"><strong>Email:</strong> <?php echo $row['email'] ?></p>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<script>
    $('.alumni-card').click(function(){
        var alumniId = $(this).closest('.item').data('id');
        location.href = "index.php?page=view_alumni&id=" + alumniId;
    });
    $('.alumni-avatar').click(function(e){
        e.stopPropagation();
        viewer_modal($(this).attr('src'));
    });
    $('#filter').keypress(function(e){ if(e.which == 13) $('#search').trigger('click'); });
    $('#search').click(function(){
        var txt = $('#filter').val().toLowerCase();
        start_load();
        if(txt == ''){ $('.item').show(); end_load(); return false; }
        $('.item').each(function(){
            var content = "";
            $(this).find(".filter-txt").each(function(){ content += ' ' + $(this).text().toLowerCase(); });
            if(content.includes(txt)){ $(this).show(); } else { $(this).hide(); }
        });
        end_load();
    });
</script>