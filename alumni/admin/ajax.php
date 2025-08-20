<?php
ob_start();
$action = $_GET['action'];
include 'admin_class.php';
$crud = new Action();

switch ($action) {
    case 'login':
        $login = $crud->login();
        if($login) echo $login;
        break;
    case 'login2':
        $login = $crud->login2();
        if($login) echo $login;
        break;
    case 'logout':
        $logout = $crud->logout();
        if($logout) echo $logout;
        break;
    case 'logout2':
        $logout = $crud->logout2();
        if($logout) echo $logout;
        break;
    case 'save_user':
        $save = $crud->save_user();
        if($save) echo $save;
        break;
    case 'delete_user':
        $save = $crud->delete_user();
        if($save) echo $save;
        break;
    case 'signup':
        $save = $crud->signup();
        if($save) echo $save;
        break;
    case 'update_account':
        $save = $crud->update_account();
        if($save) echo $save;
        break;
    case 'save_settings':
        $save = $crud->save_settings();
        if($save) echo $save;
        break;
    case 'save_course':
        $save = $crud->save_course();
        if($save) echo $save;
        break;
    case 'delete_course':
        $delete = $crud->delete_course();
        if($delete) echo $delete;
        break;
    case 'save_alumni': // I noticed this was missing and added it for you
        $save = $crud->save_alumni();
        if($save) echo $save;
        break;
    case 'delete_alumni': // This is the action we needed to add
        $save = $crud->delete_alumni();
        if($save) echo $save;
        break;
    case 'update_alumni_acc':
        $save = $crud->update_alumni_acc();
        if($save) echo $save;
        break;
    case 'save_gallery':
        $save = $crud->save_gallery();
        if($save) echo $save;
        break;
    case 'delete_gallery':
        $save = $crud->delete_gallery();
        if($save) echo $save;
        break;
    case 'save_career':
        $save = $crud->save_career();
        if($save) echo $save;
        break;
    case 'delete_career':
        $save = $crud->delete_career();
        if($save) echo $save;
        break;
    case 'save_forum':
        $save = $crud->save_forum();
        if($save) echo $save;
        break;
    case 'delete_forum':
        $save = $crud->delete_forum();
        if($save) echo $save;
        break;
    case 'save_comment':
        $save = $crud->save_comment();
        if($save) echo $save;
        break;
    case 'delete_comment':
        $save = $crud->delete_comment();
        if($save) echo $save;
        break;
    case 'save_event':
        $save = $crud->save_event();
        if($save) echo $save;
        break;
    case 'delete_event':
        $save = $crud->delete_event();
        if($save) echo $save;
        break;
    case 'verify_alumni':
        $save = $crud->verify_alumni();
        if($save) echo $save;
        break;
    case 'participate':
        $save = $crud->participate();
        if($save) echo $save;
        break;
    // Add other cases from your original file if they were missed
    default:
        // You can add a default case to handle unknown actions if you want
        break;
}

ob_end_flush();
?>