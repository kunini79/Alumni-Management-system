<style>
    /* New styles for a modern topbar */
    #topbar {
        background-color: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.08);
        padding: 0 1.5rem;
        height: 70px;
    }

    #topbar .navbar-brand {
        display: none; /* Hide brand on topbar for a cleaner look */
    }

    /* Style for the sidebar toggle button */
    #sidebarToggle {
        color: #6c757d;
    }

    /* User dropdown styling */
    #account_settings {
        display: flex;
        align-items: center;
        color: #495057; /* Darker text for better readability */
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        margin-left: 10px;
        object-fit: cover;
    }

    .dropdown-menu {
        border: none;
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
        border-radius: 0.5rem;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-light fixed-top" id="topbar">
    <div class="container-fluid">
        <button id="sidebarToggle" class="btn btn-link d-md-none rounded-circle mr-3">
            <i class="fa fa-bars"></i>
        </button>

        <div class="ml-auto">
            <div class="dropdown">
                <a href="#" class="dropdown-toggle" id="account_settings" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="d-none d-lg-inline"><?php echo $_SESSION['login_name'] ?></span>
                    <img src="../assets/img/placeholder.jpg" alt="User Avatar" class="user-avatar">
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="account_settings">
                    <a class="dropdown-item" href="javascript:void(0)" id="manage_my_account"><i class="fa fa-cog mr-2"></i>Manage Account</a>
                    <a class="dropdown-item" href="ajax.php?action=logout"><i class="fa fa-power-off mr-2"></i>Logout</a>
                </div>
            </div>
        </div>
    </div>
</nav>

<script>
    // This script opens the "Manage Account" modal
    $('#manage_my_account').click(function(){
        uni_modal("Manage Account", "manage_user.php?id=<?php echo $_SESSION['login_id'] ?>&mtype=own");
    });

    // This script is for the sidebar toggle button (optional but recommended)
    $('#sidebarToggle').on('click', function(e) {
        e.preventDefault();
        // This will add a 'toggled' class to your sidebar to hide/show it.
        // We will style the sidebar in the next step.
        $('body').toggleClass('sidebar-toggled');
        $('#sidebar').toggleClass('toggled');
    });
</script>