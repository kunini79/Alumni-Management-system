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

    /* Styles for the gallery grid and cards */
    .gallery-card {
        border: none;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        height: 100%; /* Ensures all cards in a row are the same height */
    }

    .gallery-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.15);
    }

    /* This container ensures all images are the same size and don't stretch */
    .gallery-img-container {
        height: 250px; /* Fixed height for a uniform look */
        overflow: hidden; /* Hides parts of the image that overflow */
        background-color: #f8f9fa; /* Light grey background for missing images */
    }

    .gallery-img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* This crops the image to fit without stretching */
        cursor: pointer;
    }

    .gallery-card .card-body {
        padding: 1.25rem;
    }

    .gallery-card .card-text {
        font-size: 0.9rem;
    }
</style>

<header class="masthead">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center text-center">
            <div class="col-lg-8 align-self-end mb-4 page-title">
                <h1 class="text-white font-weight-bold">Our Gallery</h1>
                <hr class="divider my-4" />
            </div>
        </div>
    </div>
</header>

<section class="page-section bg-light">
    <div class="container">
        <div class="row">
            <?php
            // PHP logic to fetch images and gallery data
            $img = array();
            $fpath = 'admin/assets/uploads/gallery';
            $files = is_dir($fpath) ? scandir($fpath) : array();
            foreach($files as $val){
                if(!in_array($val, array('.','..'))){
                    $n = explode('_',$val);
                    $img[$n[0]] = $val;
                }
            }
            $gallery = $conn->query("SELECT * from gallery order by id desc");
            while($row = $gallery->fetch_assoc()):
            ?>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card gallery-card">
                    <div class="gallery-img-container">
                        <?php 
                            // Check if an image exists, otherwise show nothing
                            $image_path = isset($img[$row['id']]) && is_file($fpath.'/'.$img[$row['id']]) ? $fpath.'/'.$img[$row['id']] : '';
                        ?>
                        <img src="<?php echo $image_path ?>" alt="Gallery Image" class="card-img-top">
                    </div>
                    <div class="card-body">
                        <p class="card-text text-muted"><?php echo htmlspecialchars(ucwords($row['about'])) ?></p>
                    </div>
                </div>
            </div>

            <?php endwhile; ?>
        </div>
    </div>
</section>

<script>
    // Your original script for the image viewer modal works perfectly with the new structure.
    $('.gallery-img-container img').click(function(){
        // Check if the image source is not empty before showing the modal
        if ($(this).attr('src').trim() !== '') {
            viewer_modal($(this).attr('src'));
        }
    });
</script>