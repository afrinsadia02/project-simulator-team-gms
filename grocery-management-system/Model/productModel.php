<?php
require_once "db.php";

function addProduct($name, $category, $price, $quantity, $image){
    global $conn;

    $name = mysqli_real_escape_string($conn, $name);
    $category = mysqli_real_escape_string($conn, $category);

    $sql = "INSERT INTO products (name, category, price, quantity, image, status)
            VALUES ('$name', '$category', $price, $quantity, '$image', 1)";

    return mysqli_query($conn, $sql);
}



function getAllProducts(){
    global $conn;
    $sql = "SELECT * FROM products ORDER BY id DESC";
    return mysqli_query($conn, $sql);
}

function getProductById($id){
    global $conn;
    $id = (int)$id;
    $sql = "SELECT * FROM products WHERE id=$id LIMIT 1";
    return mysqli_query($conn, $sql);
}

function updateProduct($id, $name, $price, $quantity){
    global $conn;
    $id = (int)$id;
    $name = mysqli_real_escape_string($conn, $name);

    $sql = "UPDATE products
            SET name='$name', price=$price, quantity=$quantity
            WHERE id=$id";
    return mysqli_query($conn, $sql);
}

function deleteProduct($id){
    global $conn;
    $id = (int)$id;
    $sql = "DELETE FROM products WHERE id=$id";
    return mysqli_query($conn, $sql);
}

function getProductsByCategory($category){
    global $conn;

    if($category == "all"){
        $sql = "SELECT * FROM products ORDER BY id DESC";
    }else{
        $sql = "SELECT * FROM products WHERE category='$category' ORDER BY id DESC";
    }

    return mysqli_query($conn, $sql);
}


function getCustomerProducts($category, $search){
    global $conn;

    $category = mysqli_real_escape_string($conn, $category);
    $search   = mysqli_real_escape_string($conn, $search);

    $sql = "SELECT * FROM products WHERE status=1";

    if($category != "all"){
        $sql .= " AND category='$category'";
    }

    if($search != ""){
        $sql .= " AND name LIKE '%$search%'";
    }

    $sql .= " ORDER BY id DESC";
    return mysqli_query($conn, $sql);
}


