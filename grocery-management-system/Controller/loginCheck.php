<?php
require_once "../config.php";
require_once "../Model/db.php";

if(isset($_POST['submit'])){

    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";

    if($email == "" || $password == ""){
        header("location: ".BASE_URL."View/auth/login.php?error=1");
        exit;
    }

    $sql = "SELECT id, name, email, password_hash, role, status 
            FROM users 
            WHERE email = ? 
            LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if(!$user){
        header("location: ".BASE_URL."View/auth/login.php?error=1");
        exit;
    }

    if((int)$user['status'] !== 1){
        header("location: ".BASE_URL."View/auth/login.php?error=1");
        exit;
    }

    if(!password_verify($password, $user['password_hash'])){
        header("location: ".BASE_URL."View/auth/login.php?error=1");
        exit;
    }

    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['name'] = $user['name'];
    $_SESSION['role'] = $user['role'];

    if(isset($_POST['remember_me'])){
        setcookie("gms_remember_email", $user['email'], time() + (7 * 24 * 60 * 60), "/");
    }else{
        if(isset($_COOKIE['gms_remember_email'])){
            setcookie("gms_remember_email", "", time() - 3600, "/");
        }
    }

    if($user['role'] === "admin"){
        header("location: ".BASE_URL."View/admin/dashboard.php");
        exit;
    }
    if($user['role'] === "staff"){
        header("location: ".BASE_URL."View/staff/dashboard.php");
        exit;
    }

    header("location: ".BASE_URL."View/customer/home.php");
    exit;
}

header("location: ".BASE_URL."View/auth/login.php");
exit;
