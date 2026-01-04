<?php
require_once "../config.php";
require_once "../Model/orderModel.php";

if(!isset($_SESSION['user_id'])){
    header("location: ".BASE_URL."View/auth/login.php");
    exit;
}

$action = isset($_GET['action']) ? $_GET['action'] : "";

if($action == "updateStatus"){
    if($_SESSION['role'] != "staff"){
        header("location: ".BASE_URL."View/auth/login.php");
        exit;
    }

    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $status = isset($_GET['status']) ? $_GET['status'] : "";

    if($id <= 0 || $status == ""){
        header("location: ".BASE_URL."View/staff/dashboard.php?error=invalid_request");
        exit;
    }

    $ok = updateOrderStatus($id, $status);

    if($ok){
        header("location: ".BASE_URL."View/staff/dashboard.php?success=status_updated");
    }else{
        header("location: ".BASE_URL."View/staff/dashboard.php?error=failed_to_update");
    }
    exit;
}

header("location: ".BASE_URL);
exit;
