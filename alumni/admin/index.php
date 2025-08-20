<!DOCTYPE html>
<html lang="en">
<?php 
    session_start(); 
    if(!isset($_SESSION['login_id'])) {
        header('location:login.php');
        exit();
    }
    include 'db_connect.php';
?>
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Admin Panel | <?php echo $_SESSION['system']['name'] ?></title>
  
  <?php include './header.php'; ?>
</head>
<style>
    .avatar-sm {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        border: 2px solid #e9ecef;
        object-fit: cover; /* This works perfectly for real photos */
    }
    /* This new rule is specifically for the default logo */
    .avatar-sm.is-logo {
        object-fit: contain; /* This scales the logo down to fit */
        padding: 5px; /* Adds some nice spacing around the logo */
        background: #f8f9fa; /* Adds a light grey background */
    }

    /* Add all the dashboard styles here */
    body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; }
    /* ... etc ... */
</style>
<body>
    <?php include 'navbar.php' ?>
    <div class="main-content">
        <?php include 'topbar.php' ?>
        <main id="view-panel">
            <?php 
                $page = isset($_GET['page']) ? $_GET['page'] : 'home'; 
                include $page.'.php';
            ?>
        </main>
    </div>

    <div class="modal fade" id="confirm_modal" role='dialog'>
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Confirmation</h5></div>
                <div class="modal-body"><div id="delete_content"></div></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id='confirm' onclick="">Continue</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="uni_modal" role='dialog'>
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id='submit' onclick="$('#uni_modal form').submit()">Save</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="viewer_modal" role='dialog'>
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                 <button type="button" class="close" data-dismiss="modal"><span class="fa fa-times"></span></button>
                 <img src="" alt="">
            </div>
        </div>
    </div>
</body>
<script>
	// This function shows the loading spinner
	window.start_load = function(){
		$('body').prepend('<div id="preloader2"></div>')
	}
	// This function hides the loading spinner
	window.end_load = function(){
		$('#preloader2').fadeOut('fast', function() {
			$(this).remove();
		})
	}
	// This function handles the image/video viewer modal
	window.viewer_modal = function($src = ''){
		start_load()
		var t = $src.split('.')
		t = t[1]
		if(t =='mp4'){
			var view = $("<video src='"+$src+"' controls autoplay></video>")
		}else{
			var view = $("<img src='"+$src+"' />")
		}
		$('#viewer_modal .modal-content video,#viewer_modal .modal-content img').remove()
		$('#viewer_modal .modal-content').append(view)
		$('#viewer_modal').modal({
			show:true,
			backdrop:'static',
			keyboard:false,
			focus:true
		})
		end_load()
	}
	// This is the main function for loading content into a modal
	window.uni_modal = function($title = '' , $url='',$size=""){
		start_load()
		$.ajax({
			url:$url,
			error:err=>{
				console.log(err)
				alert("An error occured")
			},
			success:function(resp){
				if(resp){
					$('#uni_modal .modal-title').html($title)
					$('#uni_modal .modal-body').html(resp)
					if($size != ''){
						$('#uni_modal .modal-dialog').addClass($size)
					}else{
						$('#uni_modal .modal-dialog').removeAttr("class").addClass("modal-dialog modal-md")
					}
					$('#uni_modal').modal('show')
					end_load()
				}
			}
		})
	}
	// This function handles the confirmation modal (e.g., for deleting)
	window._conf = function($msg='',$func='',$params = []){
		$('#confirm_modal #confirm').attr('onclick',$func+"("+$params.join(',')+")")
		$('#confirm_modal .modal-body').html($msg)
		$('#confirm_modal').modal('show')
	}
	// This function shows the small notification toasts
	window.alert_toast= function($msg = 'TEST',$bg = 'success'){
		$('#alert_toast').removeClass('bg-success bg-danger bg-info bg-warning')
		if($bg == 'success')
			$('#alert_toast').addClass('bg-success')
		if($bg == 'danger')
			$('#alert_toast').addClass('bg-danger')
		if($bg == 'info')
			$('#alert_toast').addClass('bg-info')
		if($bg == 'warning')
			$('#alert_toast').addClass('bg-warning')
		$('#alert_toast .toast-body').html($msg)
		$('#alert_toast').toast({delay:3000}).toast('show');
	}
	// This handles the initial page preloader
	$(document).ready(function(){
		$('#preloader').fadeOut('fast', function() {
			$(this).remove();
		})
	})
</script>  
</html>