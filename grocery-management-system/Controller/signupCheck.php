<?php
require_once "../config.php";
require_once "../Model/db.php";

if(isset($_POST['submit'])){

    $name = $_REQUEST['name'];
    $email = $_REQUEST['email'];
    $password = $_REQUEST['password'];
    $confirm_password = $_REQUEST['confirm_password'];

    if($name == "" || $email == "" || $password == "" || $confirm_password == ""){
        header("location: ../View/auth/signup.php?error=null_submission");
        exit;
    }

    if($password != $confirm_password){
        header("location: ../View/auth/signup.php?error=password_not_match");
        exit;
    }

    $name = mysqli_real_escape_string($conn, $name);
    $email = mysqli_real_escape_string($conn, $email);

    $check_sql = "SELECT id FROM users WHERE email='$email' LIMIT 1";
    $check_result = mysqli_query($conn, $check_sql);

    if($check_result && mysqli_num_rows($check_result) == 1){
        header("location: ../View/auth/signup.php?error=email_exists");
        exit;
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password_hash, role, status)
            VALUES ('$name', '$email', '$password_hash', 'customer', 1)";

    $status = mysqli_query($conn, $sql);

    if($status){
        header("location: ../View/auth/login.php?success=account_created");
        exit;
    }else{
        header("location: ../View/auth/signup.php?error=signup_failed");
        exit;
    }

}else{
    header("location: ../View/auth/signup.php");
    exit;
}
