<?php
require_once "../config.php";
require_once "../Model/productModel.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("location: ../View/auth/login.php");
    exit;
}

$action = "";
if(isset($_REQUEST['action'])){
    $action = $_REQUEST['action'];
}

if($action == "add"){

    $name = $_REQUEST['name'];
    $category = $_REQUEST['category'];
    $price = $_REQUEST['price'];
    $quantity = $_REQUEST['quantity'];
    

    if($name == "" || $category == "" || $price == "" || $quantity == ""){
        header("location: ../View/admin/products/addProduct.php?error=null_submission");
        exit;
    }

    if(!is_numeric($price) || !is_numeric($quantity)){
        header("location: ../View/admin/products/addProduct.php?error=invalid_number");
        exit;
    }

    $imageName = "";

    if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
        $imageName = time() . "_" . $_FILES['image']['name'];
        $target = "../assets/images/products/" . $imageName;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    $status = addProduct($name, $category, $price, $quantity, $imageName);


    if($status){
        header("location: ../View/admin/products/productList.php?success=added");
        exit;
    }else{
        header("location: ../View/admin/products/addProduct.php?error=failed");
        exit;
    }
}


elseif($action == "editForm"){

    $id = $_REQUEST['id'];
    header("location: ../View/admin/products/editProduct.php?id=".$id);
    exit;
}

elseif($action == "update"){

    $id = $_REQUEST['id'];
    $name = $_REQUEST['name'];
    $price = $_REQUEST['price'];
    $quantity = $_REQUEST['quantity'];

    if($id == "" || $name == "" || $price == "" || $quantity == ""){
        header("location: ../View/admin/products/editProduct.php?id=".$id."&error=null_submission");
        exit;
    }

    if(!is_numeric($price) || !is_numeric($quantity)){
        header("location: ../View/admin/products/editProduct.php?id=".$id."&error=invalid_number");
        exit;
    }

    $status = updateProduct($id, $name, $price, $quantity);

    if($status){
        header("location: ../View/admin/products/productList.php?success=updated");
        exit;
    }else{
        header("location: ../View/admin/products/editProduct.php?id=".$id."&error=failed");
        exit;
    }
}


elseif($action == "delete"){

    $id = $_REQUEST['id'];

    if($id == ""){
        header("location: ../View/admin/products/productList.php?error=invalid_request");
        exit;
    }

    $status = deleteProduct($id);

    if($status){
        header("location: ../View/admin/products/productList.php?success=deleted");
        exit;
    }else{
        header("location: ../View/admin/products/productList.php?error=failed");
        exit;
    }
}

else{
    header("location: ../View/admin/products/productList.php");
    exit;
}
