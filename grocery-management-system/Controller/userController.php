<?php
require_once "../config.php";
require_once "../Model/userModel.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("location: ".BASE_URL."View/auth/login.php");
    exit;
}

if(isset($_POST['action']) && $_POST['action'] === 'delete'){
    $user_id = $_POST['user_id'] ?? '';

    if($user_id === ''){
        header("location: ".BASE_URL."View/admin/users/userList.php?msg=invalid");
        exit;
    }

    $ok = hardDeleteUser($user_id, $_SESSION['user_id']);

    if($ok){
        header("location: ".BASE_URL."View/admin/users/userList.php?msg=deleted");
        exit;
    }else{
        header("location: ".BASE_URL."View/admin/users/userList.php?msg=failed");
        exit;
    }
}

header("location: ".BASE_URL."View/admin/users/userList.php");
exit;
