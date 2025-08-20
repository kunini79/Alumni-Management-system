<!DOCTYPE html>
<html lang="en">

<?php
    session_start();
    include('admin/db_connect.php');
    ob_start();
    $query = $conn->query("SELECT * FROM system_settings limit 1")->fetch_array();
    foreach ($query as $key => $value) {
      if (!is_numeric($key))
        $_SESSION['system'][$key] = $value;
    }
    ob_end_flush();
    include('header.php');
?>

<style>
    /* --- General Styles --- */
    body {
        font-family: 'Merriweather', 'Helvetica Neue', Arial, sans-serif;
        background-color: #fff;
    }

    /* --- Navigation Bar --- */
    #mainNav {
        box-shadow: none;
        background-color: transparent;
        transition: background-color 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    }

    #mainNav .navbar-brand {
        font-weight: 700;
        color: #fff;
    }

    #mainNav .navbar-nav .nav-item .nav-link {
        color: rgba(255, 255, 255, 0.8);
        font-weight: 600;
        padding: 0.75rem 1rem;
        transition: color 0.2s;
    }

    #mainNav .navbar-nav .nav-item .nav-link:hover {
        color: #fff;
    }

    /* Style for when navbar is NOT at the top */
    #mainNav.navbar-scrolled {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        background-color: #fff;
    }

    #mainNav.navbar-scrolled .navbar-brand {
        color: #212529;
    }

    #mainNav.navbar-scrolled .navbar-nav .nav-item .nav-link {
        color: #212529;
    }

    #mainNav.navbar-scrolled .navbar-nav .nav-item .nav-link:hover {
        color: #0b6b3a; /* AUN Green */
    }
    
    /* Make the login button stand out */
    #mainNav .nav-item .btn-success {
        background-color: #0b6b3a;
        border-color: #0b6b3a;
        color: #fff;
    }
    #mainNav.navbar-scrolled .nav-item .btn-success {
        color: #fff; /* Keep text white on scroll */
    }


    /* --- Masthead (Hero Section) --- */
    header.masthead {
        padding-top: 10rem;
        padding-bottom: calc(10rem - 10rem);
        /* The linear-gradient adds a dark overlay so text is readable */
        background: linear-gradient(to bottom, rgba(255, 255, 255, 0), rgba(33, 37, 41, 0)), url(admin/assets/uploads/<?php echo $_SESSION['system']['cover_img'] ?>);
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: scroll;
        background-size: cover;
        height: 100vh;
        min-height: 40rem;
    }

    header.masthead h1 {
        font-size: 2.5rem;
    }

    header.masthead p {
        font-size: 1.15rem;
    }

    @media (min-width: 992px) {
        header.masthead h1 {
            font-size: 3.5rem;
        }
    }

    /* --- General Components --- */
    .page-section {
        padding: 8rem 0;
    }

    .btn-success {
        background-color: #0b6b3a; /* AUN Green */
        border-color: #0b6b3a;
    }
    .btn-success:hover {
        background-color: #09552e;
        border-color: #09552e;
    }
    .text-success {
        color: #0b6b3a !important;
    }

    .divider {
        height: 0.2rem;
        max-width: 3.25rem;
        margin: 1.5rem auto;
        background-color: #0b6b3a;
        opacity: 1;
    }
    header.masthead .divider {
        background-color: #fff;
    }
    .text-white-75 {
        color: rgba(255, 255, 255, 0.75);
    }
    
    /* --- Modal Styles (from your original code) --- */
    #viewer_modal .btn-close{
        position: absolute;
        z-index: 999999;
        background: unset;
        color: white;
        border: unset;
        font-size: 27px;
        top: 0;
    }
    #viewer_modal .modal-dialog{
        width: 80%;
        max-width: unset;
        height: calc(90%);
        max-height: unset;
    }
    #viewer_modal .modal-content{
        background: black;
        border: unset;
        height: calc(100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    #viewer_modal img, #viewer_modal video{
        max-height: calc(100%);
        max-width: calc(100%);
    }

    /* --- Footer --- */
    footer.bg-light {
        background-color: #f8f9fa !important;
    }
    footer a {
        color: #6c757d;
        transition: color 0.2s;
    }
    footer a:hover {
        color: #0b6b3a;
        text-decoration: none;
    }

</style>

<body id="page-top">
    <nav class="navbar navbar-expand-lg navbar-light fixed-top py-3" id="mainNav">
        <div class="container">
            <a class="navbar-brand js-scroll-trigger" href="./">
                <img src="assets/img/logo.png" alt="AUN Logo" style="height: 35px; vertical-align: middle; margin-right: 10px;">
                <?php echo $_SESSION['system']['name'] ?>
            </a>
            <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ml-auto my-2 my-lg-0 align-items-center">
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="index.php?page=home">Home</a></li>
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="index.php?page=alumni_list">Alumni</a></li>
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="index.php?page=gallery">Gallery</a></li>
                    <?php if(isset($_SESSION['login_id'])): ?>
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="index.php?page=careers">Jobs</a></li>
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="index.php?page=forum">Forums</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="index.php?page=about">About</a></li>
                    <?php if(!isset($_SESSION['login_id'])): ?>
                    <li class="nav-item ml-lg-3"><a class="btn btn-success rounded-pill px-4" href="#" id="login">Login</a></li>
                    <?php else: ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <?php echo $_SESSION['login_name'] ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="index.php?page=my_account" id="manage_my_account"><i class="fa fa-cog"></i> Manage Account</a>
                            <a class="dropdown-item" href="admin/ajax.php?action=logout2"><i class="fa fa-power-off"></i> Logout</a>
                        </div>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <?php
    $page = isset($_GET['page']) ? $_GET['page'] : "home";
    
    // To make this a single file, we check if the page is 'home' and include the content directly
    if ($page == 'home') {
    ?>
        <header class="masthead">
            <div class="container h-100">
                <div class="row h-100 align-items-center justify-content-center text-center">
                    <div class="col-lg-10 align-self-end">
                        <h1 class="text-uppercase text-white font-weight-bold">Welcome to the AUN Alumni Network</h1>
                        <hr class="divider my-4" />
                    </div>
                    <div class="col-lg-8 align-self-baseline">
                        <p class="text-white-75 font-weight-light mb-5">Reconnect with classmates, expand your professional network, and stay updated with the latest news and events from our community.</p>
                        <a class="btn btn-success btn-xl js-scroll-trigger rounded-pill" href="#" id="loginHome">Login to Connect</a>
                    </div>
                </div>
            </div>
        </header>

        <section class="page-section" id="features">
            <div class="container">
                <h2 class="text-center mt-0">At Your Service</h2>
                <hr class="divider my-4" />
                <div class="row">
                    <div class="col-lg-4 col-md-6 text-center">
                        <div class="mt-5">
                            <i class="fas fa-4x fa-users text-success mb-4"></i>
                            <h3 class="h4 mb-2">Alumni Directory</h3>
                            <p class="text-muted mb-0">Find and connect with fellow graduates from around the world.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 text-center">
                        <div class="mt-5">
                            <i class="fas fa-4x fa-briefcase text-success mb-4"></i>
                            <h3 class="h4 mb-2">Career Opportunities</h3>
                            <p class="text-muted mb-0">Explore exclusive job postings and career resources.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 text-center">
                        <div class="mt-5">
                            <i class="fas fa-4x fa-calendar-alt text-success mb-4"></i>
                            <h3 class="h4 mb-2">Events & Reunions</h3>
                            <p class="text-muted mb-0">Stay informed about upcoming events and reunions.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php
    } else {
        // If the page is not 'home', it will include the other files like before
        include $page . '.php';
    }
    ?>

    <div class="modal fade" id="confirm_modal" role='dialog'>
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content"><div class="modal-header"><h5 class="modal-title">Confirmation</h5></div><div class="modal-body"><div id="delete_content"></div></div><div class="modal-footer"><button type="button" class="btn btn-primary" id='confirm' onclick="">Continue</button><button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button></div></div>
        </div>
    </div>
    <div class="modal fade" id="uni_modal" role='dialog'>
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content"><div class="modal-header"><h5 class="modal-title"></h5></div><div class="modal-body"></div><div class="modal-footer"><button type="button" class="btn btn-primary" id='submit' onclick="$('#uni_modal form').submit()">Save</button><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button></div></div>
        </div>
    </div>
    <div class="modal fade" id="uni_modal_right" role='dialog'>
        <div class="modal-dialog modal-full-height modal-md" role="document">
            <div class="modal-content"><div class="modal-header"><h5 class="modal-title"></h5><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span class="fa fa-arrow-right"></span></button></div><div class="modal-body"></div></div>
        </div>
    </div>
    <div class="modal fade" id="viewer_modal" role='dialog'>
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content"><button type="button" class="btn-close" data-dismiss="modal"><span class="fa fa-times"></span></button><img src="" alt=""></div>
        </div>
    </div>

    <div id="preloader"></div>
    
    <footer class="bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 text-center text-lg-left mb-4 mb-lg-0">
                    <h5 class="text-uppercase mb-4 font-weight-bold">Contact Us</h5>
                    <p class="text-muted mb-1"><i class="fas fa-phone mr-2"></i><?php echo $_SESSION['system']['contact'] ?></p>
                    <p class="text-muted mb-0"><i class="fas fa-envelope mr-2"></i><a href="mailto:<?php echo $_SESSION['system']['email'] ?>"><?php echo $_SESSION['system']['email'] ?></a></p>
                </div>
                <div class="col-lg-4 text-center mb-4 mb-lg-0">
                    <h5 class="text-uppercase mb-4 font-weight-bold">Quick Links</h5>
                    <ul class="list-unstyled mb-0">
                        <li><a href="index.php?page=home" class="text-muted">Home</a></li>
                        <li><a href="index.php?page=alumni_list" class="text-muted">Alumni Directory</a></li>
                        <li><a href="index.php?page=gallery" class="text-muted">Gallery</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 text-center text-lg-right">
                    <h5 class="text-uppercase mb-4 font-weight-bold">Follow Us</h5>
                    <a href="#" class="text-muted mr-3"><i class="fab fa-facebook-f fa-2x"></i></a>
                    <a href="#" class="text-muted mr-3"><i class="fab fa-twitter fa-2x"></i></a>
                    <a href="#" class="text-muted"><i class="fab fa-linkedin-in fa-2x"></i></a>
                </div>
            </div>
            <hr class="my-4">
            <div class="small text-center text-muted">Copyright © <?php echo date("Y"); ?> - <?php echo $_SESSION['system']['name'] ?></div>
        </div>
    </footer>

    <?php include('footer.php') ?>
</body>

<script type="text/javascript">
    // Script for the main login button in the navbar
    $('#login').click(function(e) {
        e.preventDefault();
        uni_modal("Login", 'login.php');
    });

    // Script for the new button in the hero section
    $('#loginHome').click(function(e) {
        e.preventDefault();
        uni_modal("Login", 'login.php');
    });
</script>

<?php $conn->close() ?>

</html>