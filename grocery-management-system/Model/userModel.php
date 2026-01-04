<?php
require_once __DIR__ . "/db.php";


function getAllUsersForAdmin(){
    global $conn;

    $sql = "SELECT id, name, email, role
            FROM users
            WHERE role IN ('staff','customer')
            ORDER BY id DESC";

    return mysqli_query($conn, $sql);
}


function hardDeleteUser($userId, $currentAdminId){
    global $conn;

    $userId = (int)$userId;
    $currentAdminId = (int)$currentAdminId;

    if($userId === $currentAdminId){
        return false;
    }

    $sql = "DELETE FROM users
            WHERE id = $userId
              AND role IN ('staff','customer')
            LIMIT 1";

    return mysqli_query($conn, $sql);
}
