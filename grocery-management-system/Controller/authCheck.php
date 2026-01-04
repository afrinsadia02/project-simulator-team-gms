<?php
require_once "../config.php";

if(!isset($_SESSION['user_id'])){
    header("location: ../View/auth/login.php?error=please_login_first");
    exit;
}
