<!DOCTYPE html>
<html lang="en">
<?php 
session_start();
include('./db_connect.php');
ob_start();
// Fetch system settings if not already in session
if(!isset($_SESSION['system'])){
    $system = $conn->query("SELECT * FROM system_settings limit 1")->fetch_array();
    foreach($system as $k => $v){
        $_SESSION['system'][$k] = $v;
    }
}
ob_end_flush();

// Redirect to admin home if already logged in
if(isset($_SESSION['login_id'])) {
    header("location:index.php?page=home");
    exit();
}
?>
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Admin Login | <?php echo $_SESSION['system']['name'] ?></title>
  
  <?php include('./header.php'); ?>
</head>

<style>
    /* New styles for a modern, centered login page */
    body {
        height: 100vh;
        width: 100vw;
        display: flex;
        align-items: center;
        justify-content: center;
        /* Background image with a dark overlay for readability */
        background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url(assets/uploads/<?php echo $_SESSION['system']['cover_img'] ?>);
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }

    main#main {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
    }

    .login-card {
        background: #fff;
        border: none;
        border-radius: 0.75rem;
        box-shadow: 0 0.5rem 1.5rem rgba(0,0,0,0.1);
        width: 100%;
    }

    .login-card .card-body {
        padding: 2.5rem;
    }

    .brand-logo {
        height: 60px;
        width: auto;
        margin-bottom: 1.5rem;
    }

    .form-control {
        border-radius: 0.5rem;
        padding: 1.5rem 1rem;
    }
    
    .btn-primary {
        background-color: #0b6b3a;
        border-color: #0b6b3a;
        padding: 0.75rem;
        font-weight: 600;
        border-radius: 0.5rem;
    }
    .btn-primary:hover {
        background-color: #09552e;
        border-color: #09552e;
    }
</style>

<body>

  <main id="main">
    <div class="col-md-5 col-lg-4">
        <div class="card login-card">
            <div class="card-body">
                <div class="text-center mb-4">
                    <img src="../assets/img/logo.png" alt="Logo" class="brand-logo">
                    <h4 class="font-weight-bold">Admin Panel Login</h4>
                </div>
                
                <form id="login-form">
                    <div class="form-group mb-3">
                        <label for="username" class="control-label mb-2">Username</label>
                        <input type="text" id="username" name="username" class="form-control form-control-lg" required>
                    </div>
                    <div class="form-group mb-4">
                        <label for="password" class="control-label mb-2">Password</label>
                        <input type="password" id="password" name="password" class="form-control form-control-lg" required>
                    </div>
                    <div class="d-grid">
                      <button type="submit" class="btn btn-primary btn-lg">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
  </main>

  <a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>

</body>

<script>
    $('#login-form').submit(function(e){
        e.preventDefault();
        var loginButton = $('#login-form button[type="submit"]');
        
        loginButton.attr('disabled', true).html('Logging in...');

        // Remove previous error messages
        $(this).find('.alert').remove();

        $.ajax({
            url: 'ajax.php?action=login',
            method: 'POST',
            data: $(this).serialize(),
            error: function(err){
                console.log(err);
                loginButton.removeAttr('disabled').html('Login');
                // Optional: Show a generic error
                $('#login-form').prepend('<div class="alert alert-danger mt-3">An error occurred. Please try again.</div>');
            },
            success: function(resp){
                if(resp == 1){
                    location.href = 'index.php?page=home';
                } else {
                    // Prepend a Bootstrap error alert
                    $('#login-form').prepend('<div class="alert alert-danger mt-3">Username or password is incorrect.</div>');
                    loginButton.removeAttr('disabled').html('Login');
                }
            }
        });
    });
</script>   
</html>