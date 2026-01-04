<?php
require_once "../config.php";
require_once "../Model/db.php";
require_once "../Model/cartModel.php";
require_once "../Model/orderModel.php";

if(!isset($_SESSION['user_id'])){
    header("location: ".BASE_URL."View/auth/login.php");
    exit;
}

$userId = (int)$_SESSION['user_id'];

$action = $_POST['action'] ?? ($_GET['action'] ?? "");


if($action === "ajax_update"){
    header("Content-Type: application/json; charset=utf-8");

    $cartId = (int)($_POST['cart_id'] ?? 0);
    $qty    = (int)($_POST['qty'] ?? 1);

    if($cartId <= 0){
        echo json_encode(["ok" => false, "message" => "Invalid cart item."]);
        exit;
    }

    if($qty <= 0){
        echo json_encode(["ok" => false, "message" => "Quantity must be greater than 0."]);
        exit;
    }

    $ok = updateCartQty($cartId, $userId, $qty);
    if(!$ok){
        echo json_encode(["ok" => false, "message" => "Update failed."]);
        exit;
    }


    $lineSql = "
      SELECT c.id AS cart_id, c.qty, p.price
      FROM cart_items c
      JOIN products p ON p.id = c.product_id
      WHERE c.id = $cartId AND c.user_id = $userId
      LIMIT 1
    ";
    $lineRes = mysqli_query($conn, $lineSql);
    if(!$lineRes || mysqli_num_rows($lineRes) !== 1){
        echo json_encode(["ok" => false, "message" => "Cart item not found."]);
        exit;
    }

    $lineRow = mysqli_fetch_assoc($lineRes);
    $lineTotal = (float)$lineRow['qty'] * (float)$lineRow['price'];


    $grandSql = "
      SELECT IFNULL(SUM(c.qty * p.price), 0) AS grand_total
      FROM cart_items c
      JOIN products p ON p.id = c.product_id
      WHERE c.user_id = $userId
    ";
    $grandRes = mysqli_query($conn, $grandSql);
    $grandRow = mysqli_fetch_assoc($grandRes);
    $grandTotal = (float)$grandRow['grand_total'];

    echo json_encode([
        "ok" => true,
        "cart_id" => $cartId,
        "line_total" => number_format($lineTotal, 2),
        "grand_total" => number_format($grandTotal, 2)
    ]);
    exit;
}


if($action === "add"){
    $productId = (int)($_POST['product_id'] ?? ($_GET['id'] ?? 0));
    $qty = (int)($_POST['qty'] ?? 1);
    if($qty <= 0) $qty = 1;

    if($productId > 0){
        for($i=0; $i<$qty; $i++){
            addToCart($userId, $productId);
        }
    }

    header("location: ".BASE_URL."View/customer/cart.php");
    exit;
}


if($action === "remove"){
    $cartId = (int)($_GET['cart_id'] ?? ($_GET['id'] ?? 0));
    if($cartId > 0){
        removeFromCart($cartId, $userId);
    }
    header("location: ".BASE_URL."View/customer/cart.php");
    exit;
}


if($action === "update"){
    $cartId = (int)($_POST['cart_id'] ?? 0);
    $qty    = (int)($_POST['qty'] ?? 1);

    if($cartId > 0){
        updateCartQty($cartId, $userId, $qty);
    }

    header("location: ".BASE_URL."View/customer/cart.php");
    exit;
}


if($action === "clear"){
    clearCart($userId);
    header("location: ".BASE_URL."View/customer/cart.php?success=cart_cleared");
    exit;
}


if($action === "checkout"){
    mysqli_begin_transaction($conn);

    try {
        $orderId = createOrder($userId, "Pending");
        if(!$orderId){
            throw new Exception("order_create_failed");
        }

        $okItems = createOrderItemsFromCart($orderId, $userId);

        if($okItems === "OUT_OF_STOCK"){
            mysqli_rollback($conn);
            header("location: ".BASE_URL."View/customer/cart.php?error=out_of_stock");
            exit;
        }

        if($okItems !== true){
            throw new Exception("order_items_failed");
        }

        $okClear = clearCart($userId);
        if(!$okClear){
            throw new Exception("cart_clear_failed");
        }

        mysqli_commit($conn);

        header("location: ".BASE_URL."View/customer/orders.php?success=order_placed");
        exit;

    } catch (Exception $e){
        mysqli_rollback($conn);
        header("location: ".BASE_URL."View/customer/cart.php?error=".$e->getMessage());
        exit;
    }
}

header("location: ".BASE_URL."View/customer/cart.php");
exit;
