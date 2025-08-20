<?php 
include 'admin/db_connect.php'; 
?>

<style>
    /* Consistent header for internal pages */
    header.masthead {
        height: 30vh;
        min-height: 20rem;
        background-color: #343a40; /* Fallback color */
        background-image: linear-gradient(to bottom, rgba(33, 37, 41, 0.7), rgba(33, 37, 41, 0.7)), url(admin/assets/uploads/<?php echo $_SESSION['system']['cover_img'] ?>);
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }

    /* Search bar styling */
    .search-bar {
        margin-bottom: 2rem;
        box-shadow: 0 0.5rem 1.5rem rgba(0,0,0,0.07);
        border-radius: 0.75rem;
    }

    /* Styles for the new job cards */
    .job-card {
        border: none;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        border-radius: 0.75rem;
        height: 100%;
        display: flex;
        flex-direction: column; /* Allows footer to stick to the bottom */
    }

    .job-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.1);
    }

    .job-card .card-body {
        flex-grow: 1; /* Allows body to take up available space */
    }
    
    .job-card .card-title {
        font-weight: 700;
    }

    .job-card .card-subtitle {
        font-size: 0.95rem;
        color: #6c757d;
    }

    .job-card .card-text.truncate {
        font-size: 0.9rem;
        color: #495057;
        /* Limits the description to 3 lines */
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }

    .job-card .card-footer {
        background-color: #fff;
        border-top: 1px solid #f1f1f1;
        padding: 0.75rem 1.25rem;
        align-items: center;
    }
</style>

<header class="masthead">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center text-center">
            <div class="col-lg-8 align-self-end mb-4 page-title">
                <h1 class="text-white font-weight-bold">Career Opportunities</h1>
                <hr class="divider my-4" />
                <button class="btn btn-success btn-lg rounded-pill" type="button" id="new_career"><i class="fa fa-plus"></i> Post a Job Opportunity</button>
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
                                <input type="text" class="form-control form-control-lg" id="filter" placeholder="Filter by title, company, or location...">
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
            $event = $conn->query("SELECT c.*,u.name from careers c inner join users u on u.id = c.user_id order by id desc");
            while($row = $event->fetch_assoc()):
                $trans = get_html_translation_table(HTML_ENTITIES,ENT_QUOTES);
                unset($trans["\""], $trans["<"], $trans[">"], $trans["<h2"]);
                $desc = strtr(html_entity_decode($row['description']),$trans);
                $desc = str_replace(array("<li>","</li>"), array("",", "), $desc);
            ?>
            <div class="col-lg-6 mb-4 job-list">
                <div class="card job-card">
                    <div class="card-body">
                        <h5 class="card-title filter-txt"><?php echo ucwords($row['job_title']) ?></h5>
                        <h6 class="card-subtitle mb-3 text-muted">
                            <span class="filter-txt"><i class="fa fa-building mr-2"></i><?php echo ucwords($row['company']) ?></span> &bull;
                            <span class="filter-txt"><i class="fa fa-map-marker-alt ml-2 mr-2"></i><?php echo ucwords($row['location']) ?></span>
                        </h6>
                        <p class="card-text truncate filter-txt"><?php echo strip_tags($desc) ?></p>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <small class="text-muted align-self-center">Posted by: <?php echo $row['name'] ?></small>
                        <button class="btn btn-sm btn-outline-primary read_more" data-id="<?php echo $row['id'] ?>">Read More</button>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<script>
    // Your original script works well with the new structure.
    $('#new_career').click(function(){
        uni_modal("New Job Hiring", "manage_career.php", 'mid-large');
    });

    $('.read_more').click(function(){
        uni_modal("Career Opportunity", "view_jobs.php?id=" + $(this).attr('data-id'), 'mid-large');
    });

    $('#filter').keypress(function(e){
        if(e.which == 13)
            $('#search').trigger('click');
    });

    $('#search').click(function(){
        var txt = $('#filter').val().toLowerCase();
        start_load();
        if(txt == ''){
            $('.job-list').show();
            end_load();
            return false;
        }
        $('.job-list').each(function(){
            var content = "";
            $(this).find(".filter-txt").each(function(){
                content += ' ' + $(this).text().toLowerCase();
            });
            if(content.includes(txt)){
                $(this).show();
            } else {
                $(this).hide();
            }
        });
        end_load();
    });
</script>