<?php
require_once "../config.php";

session_unset();
session_destroy();

if(isset($_COOKIE['gms_remember_email'])){
    setcookie("gms_remember_email", "", time() - 3600, "/");
}

header("location: ".BASE_URL."View/auth/login.php");
exit;
